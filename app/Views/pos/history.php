<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="text-uppercase small fw-bold text-muted mb-1">Arsip Penjualan</p>
        <h1 class="page-title h3 mb-1">Riwayat Struk</h1>
        <p class="text-muted mb-0">Buka kembali transaksi lama untuk melihat atau mencetak ulang struk.</p>
    </div>
    <a href="<?= site_url('pos') ?>" class="btn btn-tb"><i class="fa-solid fa-cash-register me-1"></i> Transaksi Baru</a>
</div>

<div class="card">
    <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="fw-bold text-tb mb-0">Daftar Transaksi</h5>
        <span class="badge badge-tb"><?= count($transactions) ?> transaksi ditampilkan</span>
    </div>
    <div class="card-body border-bottom">
        <form method="get" action="<?= site_url('riwayat-transaksi') ?>" class="d-flex flex-wrap gap-2 align-items-center">
            <label for="historyDate" class="form-label mb-0 fw-semibold">Filter tanggal</label>
            <input id="historyDate" type="date" name="date" class="form-control" style="max-width:210px" value="<?= esc($selectedDate) ?>">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-filter me-1"></i> Tampilkan</button>
            <a class="btn btn-light border" href="<?= site_url('riwayat-transaksi') ?>">Reset</a>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr>
                    <th class="ps-4">No. Struk</th><th>Tanggal & Waktu</th><th>Kasir</th>
                    <th>Pesanan</th><th>Metode</th><th>Total</th><th class="text-center pe-4">Aksi</th>
                </tr></thead>
                <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada transaksi yang dapat ditampilkan.</td></tr>
                <?php else: foreach ($transactions as $trx): ?>
                    <tr>
                        <td class="ps-4"><div class="fw-bold text-tb"><?= esc($trx['no_struk']) ?></div><small class="text-muted">Antrean <?= esc($trx['no_antrean']) ?></small></td>
                        <td><?= date('d/m/Y', strtotime($trx['tanggal'])) ?><div class="small text-muted"><?= esc(substr($trx['waktu'], 0, 5)) ?> WIT</div></td>
                        <td><?= esc($trx['nama_kasir_snapshot']) ?></td>
                        <td><?= esc($trx['order_type']) ?></td>
                        <td><?= esc($trx['nama_metode'] ?? '-') ?></td>
                        <td class="fw-bold">Rp <?= number_format((float)$trx['total_akhir'], 0, ',', '.') ?></td>
                        <td class="text-center pe-4">
                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('pos/receipt/' . $trx['id_transaksi']) ?>" target="_blank" rel="noopener">
                                <i class="fa-solid fa-eye me-1"></i> Lihat / Cetak
                            </a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white text-muted small">Maksimal 200 transaksi terbaru ditampilkan. Pilih tanggal untuk mencari transaksi tertentu.</div>
</div>
<?= $this->endSection() ?>
