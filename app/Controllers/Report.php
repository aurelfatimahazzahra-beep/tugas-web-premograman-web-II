<?php

namespace App\Controllers;

class Report extends BaseController
{
    public function index()
    {
        $selectedDate = $this->validDate($this->request->getGet('date'));
        $db = db_connect();

        $transactions = $db->table('transaksi t')
            ->select('t.*, mp.nama_metode')
            ->join('metode_pembayaran mp', 'mp.id_metode_pembayaran = t.id_metode_pembayaran', 'left')
            ->where('t.tanggal', $selectedDate)
            ->orderBy('t.waktu', 'DESC')->get()->getResultArray();

        $summary = $db->table('transaksi')
            ->select('COALESCE(SUM(total_akhir),0) AS omzet, COUNT(*) AS jumlah_transaksi, COALESCE(SUM(diskon),0) AS total_diskon')
            ->where('tanggal', $selectedDate)->where('status', 'selesai')->get()->getRowArray();

        $topItems = $db->table('detail_transaksi d')
            ->select('d.nama_produk_snapshot AS nama_produk, SUM(d.qty) AS qty_terjual, SUM(d.subtotal) AS omzet')
            ->join('transaksi t', 't.id_transaksi = d.id_transaksi')
            ->where('t.tanggal', $selectedDate)->where('t.status', 'selesai')
            ->groupBy('d.nama_produk_snapshot')->orderBy('qty_terjual', 'DESC')->limit(5)->get()->getResultArray();

        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime($selectedDate . ' -' . $i . ' days'));
            $row = $db->table('transaksi')->select('COALESCE(SUM(total_akhir),0) AS omzet')
                ->where('tanggal', $day)->where('status', 'selesai')->get()->getRowArray();
            $last7Days[] = ['label' => date('d/m', strtotime($day)), 'omzet' => (int) ($row['omzet'] ?? 0)];
        }

        return view('report/index', [
            'title' => 'Laporan Penjualan',
            'selectedDate' => $selectedDate,
            'transactions' => $transactions,
            'summary' => $summary ?: ['omzet' => 0, 'jumlah_transaksi' => 0, 'total_diskon' => 0],
            'topItems' => $topItems,
            'chartLabels' => json_encode(array_column($last7Days, 'label'), JSON_UNESCAPED_UNICODE),
            'chartData' => json_encode(array_column($last7Days, 'omzet')),
        ]);
    }

    public function exportCsv()
    {
        $date = $this->validDate($this->request->getGet('date'));
        $rows = db_connect()->table('transaksi t')
            ->select('t.no_struk,t.tanggal,t.waktu,t.order_no,t.order_type,t.nama_kasir_snapshot,t.subtotal,t.diskon,t.total_akhir,t.jumlah_bayar,t.kembalian,mp.nama_metode')
            ->join('metode_pembayaran mp', 'mp.id_metode_pembayaran = t.id_metode_pembayaran', 'left')
            ->where('t.tanggal', $date)->orderBy('t.waktu')->get()->getResultArray();

        $filename = 'Laporan_Truffle_Belly_' . $date . '.csv';
        $response = $this->response;
        $response->setHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $output = fopen('php://temp', 'r+');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['No. Struk', 'Tanggal', 'Waktu', 'Order No', 'Jenis Pesanan', 'Kasir', 'Metode', 'Subtotal', 'Diskon', 'Total', 'Dibayar', 'Kembalian'], ',', '"', '\\');
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['no_struk'], $row['tanggal'], $row['waktu'], $row['order_no'], $row['order_type'],
                $row['nama_kasir_snapshot'], $row['nama_metode'], $row['subtotal'], $row['diskon'],
                $row['total_akhir'], $row['jumlah_bayar'], $row['kembalian'],
            ], ',', '"', '\\');
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return $response->setBody($csv);
    }

    private function validDate(?string $date): string
    {
        if ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $parsed = \DateTime::createFromFormat('Y-m-d', $date);
            if ($parsed && $parsed->format('Y-m-d') === $date) return $date;
        }
        return date('Y-m-d');
    }
}
