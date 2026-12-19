<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\MetodePembayaranModel;
use App\Models\ProdukModel;
use App\Models\PromoModel;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Pos extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();
        $kategoriModel = new KategoriModel();
        $promoModel = new PromoModel();
        $methodModel = new MetodePembayaranModel();

        return view('pos/index', [
            'title' => 'Kasir / Point of Sale',
            'products' => $produkModel->getProdukWithKategori(null, true),
            'categories' => $kategoriModel->orderBy('nama_kategori')->findAll(),
            'promos' => $promoModel->getActivePromos(),
            'methods' => $methodModel->where('status', 'aktif')->orderBy('nama_metode')->findAll(),
            'csrfName' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);
    }

    /**
     * Riwayat transaksi agar struk lama tetap dapat dibuka dan dicetak kembali.
     * Admin dapat melihat seluruh transaksi, sedangkan kasir hanya transaksi miliknya.
     */
    public function history()
    {
        $db = db_connect();
        $builder = $db->table('transaksi t')
            ->select('t.id_transaksi, t.no_struk, t.tanggal, t.waktu, t.nama_kasir_snapshot, t.order_type, t.no_antrean, t.total_akhir, mp.nama_metode')
            ->join('metode_pembayaran mp', 'mp.id_metode_pembayaran = t.id_metode_pembayaran', 'left')
            ->where('t.status', 'selesai');

        if (session()->get('role') !== 'admin') {
            $cashierId = (int) (session()->get('id_kasir') ?? 0);
            if ($cashierId < 1) {
                return view('pos/history', [
                    'title' => 'Riwayat Transaksi',
                    'transactions' => [],
                    'selectedDate' => '',
                ]);
            }
            $builder->where('t.id_kasir', $cashierId);
        }

        $selectedDate = trim((string) $this->request->getGet('date'));
        if ($selectedDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
            $parsed = \DateTime::createFromFormat('Y-m-d', $selectedDate);
            if ($parsed && $parsed->format('Y-m-d') === $selectedDate) {
                $builder->where('t.tanggal', $selectedDate);
            } else {
                $selectedDate = '';
            }
        } else {
            $selectedDate = '';
        }

        $transactions = $builder->orderBy('t.tanggal', 'DESC')
            ->orderBy('t.waktu', 'DESC')->limit(200)->get()->getResultArray();

        return view('pos/history', [
            'title' => 'Riwayat Transaksi',
            'transactions' => $transactions,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function checkout()
    {
        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)->setJSON(['status' => 'error', 'message' => 'Data transaksi tidak valid.']);
        }

        $items = $payload['items'] ?? [];
        $methodId = (int) ($payload['payment_method_id'] ?? 0);
        $promoId = !empty($payload['promo_id']) ? (int) $payload['promo_id'] : null;
        $orderType = ($payload['order_type'] ?? '') === 'Take Away' ? 'Take Away' : 'Dine In';
        $paidInput = (int) ($payload['paid_amount'] ?? 0);
        $note = trim((string) ($payload['note'] ?? ''));

        if (!is_array($items) || count($items) === 0) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Keranjang masih kosong.']);
        }
        if ($methodId < 1) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Pilih metode pembayaran.']);
        }

        $db = db_connect();
        $produkModel = new ProdukModel();
        $promoModel = new PromoModel();
        $methodModel = new MetodePembayaranModel();
        $transactionModel = new TransactionModel();
        $detailModel = new TransactionDetailModel();

        $method = $methodModel->where('id_metode_pembayaran', $methodId)->where('status', 'aktif')->first();
        if (!$method) return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Metode pembayaran tidak tersedia.']);

        $db->transBegin();
        try {
            $validatedItems = [];
            $subtotal = 0;
            foreach ($items as $row) {
                $productId = (int) ($row['id'] ?? 0);
                $qty = (int) ($row['qty'] ?? 0);
                if ($productId < 1 || $qty < 1 || $qty > 999) {
                    throw new \RuntimeException('Ada item dengan jumlah yang tidak valid.');
                }
                $product = $produkModel->getProdukWithKategori($productId, true);
                if (!$product) throw new \RuntimeException('Salah satu menu sudah tidak tersedia. Muat ulang halaman kasir.');
                if ($product['stok'] !== null && (int) $product['stok'] < $qty) {
                    throw new \RuntimeException('Stok ' . $product['nama_produk'] . ' tidak mencukupi.');
                }
                $lineTotal = (int) $product['harga'] * $qty;
                $subtotal += $lineTotal;
                $validatedItems[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = 0;
            if ($promoId) {
                $promo = $promoModel->where('id_promo', $promoId)->where('status', 'aktif')->first();
                if (!$promo) throw new \RuntimeException('Promo yang dipilih sudah tidak aktif.');
                $today = date('Y-m-d');
                if (!empty($promo['tanggal_mulai']) && $promo['tanggal_mulai'] > $today) throw new \RuntimeException('Promo belum mulai berlaku.');
                if (!empty($promo['tanggal_selesai']) && $promo['tanggal_selesai'] < $today) throw new \RuntimeException('Promo sudah berakhir.');
                if ($subtotal < (float) $promo['minimal_pembelian']) throw new \RuntimeException('Subtotal belum memenuhi minimum pembelian promo.');
                $discount = $promo['jenis_diskon'] === 'persen'
                    ? (int) round($subtotal * ((float) $promo['nilai_diskon'] / 100))
                    : (int) round((float) $promo['nilai_diskon']);
                $discount = min($discount, $subtotal);
            }

            $total = max(0, $subtotal - $discount);
            $isCash = (int) $method['is_cash'] === 1;
            $paid = $isCash ? $paidInput : $total;
            if ($isCash && $paid < $total) throw new \RuntimeException('Nominal uang diterima kurang dari total pembayaran.');
            $change = $isCash ? $paid - $total : 0;

            $date = date('Y-m-d');
            $time = date('H:i:s');
            $queue = (int) $db->table('transaksi')->where('tanggal', $date)->countAllResults() + 1;
            $invoice = $this->generateInvoiceNumber($transactionModel);
            $orderNo = strtoupper(substr(bin2hex(random_bytes(5)), 0, 7));
            $cashierName = (string) (session()->get('nama') ?: session()->get('username') ?: 'Kasir');

            $transactionId = $transactionModel->insert([
                'no_struk' => $invoice,
                'tanggal' => $date,
                'waktu' => $time,
                'order_no' => $orderNo,
                'order_type' => $orderType,
                'no_antrean' => $queue,
                'id_kasir' => session()->get('id_kasir') ?: null,
                'nama_kasir_snapshot' => $cashierName,
                'id_promo' => $promoId,
                'id_metode_pembayaran' => $methodId,
                'subtotal' => $subtotal,
                'diskon' => $discount,
                'total_akhir' => $total,
                'jumlah_bayar' => $paid,
                'kembalian' => $change,
                'catatan' => $note ?: null,
                'status' => 'selesai',
            ]);
            if (!$transactionId) throw new \RuntimeException('Transaksi gagal disimpan.');

            foreach ($validatedItems as $item) {
                $product = $item['product'];
                $detailModel->insert([
                    'id_transaksi' => $transactionId,
                    'id_produk' => $product['id_produk'],
                    'nama_produk_snapshot' => $product['nama_produk'],
                    'kategori_snapshot' => $product['nama_kategori'] ?? '',
                    'qty' => $item['qty'],
                    'harga_satuan' => $product['harga'],
                    'subtotal' => $item['subtotal'],
                ]);
                if ($product['stok'] !== null) {
                    $produkModel->update($product['id_produk'], ['stok' => (int) $product['stok'] - $item['qty']]);
                }
            }

            if ($db->transStatus() === false) throw new \RuntimeException('Terjadi kesalahan saat menyimpan detail transaksi.');
            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Transaksi berhasil disimpan.',
                'invoice' => $invoice,
                'receipt_url' => site_url('pos/receipt/' . $transactionId),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'change' => $change,
            ]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Truffle Belly checkout: ' . $e->getMessage());
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function receipt(int $id)
    {
        $db = db_connect();
        $transaction = $db->table('transaksi t')
            ->select('t.*, mp.nama_metode, p.nama_promo')
            ->join('metode_pembayaran mp', 'mp.id_metode_pembayaran = t.id_metode_pembayaran', 'left')
            ->join('promo p', 'p.id_promo = t.id_promo', 'left')
            ->where('t.id_transaksi', $id)->get()->getRowArray();
        if (!$transaction) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Struk transaksi tidak ditemukan.');
        $details = $db->table('detail_transaksi')->where('id_transaksi', $id)->orderBy('id_detail')->get()->getResultArray();
        return view('pos/receipt', ['transaction' => $transaction, 'details' => $details]);
    }

    private function generateInvoiceNumber(TransactionModel $model): string
    {
        $prefix = date('ym');
        for ($i = 0; $i < 20; $i++) {
            $candidate = $prefix . '-' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            if (!$model->where('no_struk', $candidate)->first()) return $candidate;
        }
        throw new \RuntimeException('Nomor struk tidak dapat dibuat. Silakan coba lagi.');
    }
}
