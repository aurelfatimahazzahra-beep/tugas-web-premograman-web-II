<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><p class="text-uppercase small fw-bold text-muted mb-1">Analitik Penjualan</p><h1 class="page-title h3 mb-1">Laporan Penjualan</h1><p class="text-muted mb-0">Ringkasan transaksi dan omzet Truffle Belly · <?= date('d/m/Y', strtotime($selectedDate)) ?></p></div><div class="d-flex flex-wrap gap-2 no-print"><form method="get" action="<?= site_url('report') ?>" class="d-flex gap-2"><input type="date" name="date" class="form-control" value="<?= esc($selectedDate) ?>"><button class="btn btn-outline-secondary">Tampilkan</button></form><button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Cetak Laporan</button><a class="btn btn-tb" href="<?= site_url('report/export?date=' . esc($selectedDate)) ?>"><i class="fa-solid fa-file-csv me-1"></i> Export CSV</a></div></div>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="card stat-card h-100"><div class="card-body p-4"><div class="text-muted small fw-semibold text-uppercase mb-2">Omzet <?= date('d M Y', strtotime($selectedDate)) ?></div><div class="h3 fw-bold text-tb mb-0">Rp <?= number_format((float)$summary['omzet'],0,',','.') ?></div></div></div></div><div class="col-md-4"><div class="card h-100"><div class="card-body p-4"><div class="text-muted small fw-semibold text-uppercase mb-2">Jumlah Transaksi</div><div class="h3 fw-bold mb-0"><?= number_format((int)$summary['jumlah_transaksi']) ?> <span class="fs-6 fw-normal text-muted">struk</span></div></div></div></div><div class="col-md-4"><div class="card h-100"><div class="card-body p-4"><div class="text-muted small fw-semibold text-uppercase mb-2">Total Diskon</div><div class="h3 fw-bold mb-0">Rp <?= number_format((float)$summary['total_diskon'],0,',','.') ?></div></div></div></div></div>
<div class="row g-4 mb-4"><div class="col-xl-8"><div class="card h-100"><div class="card-body p-4"><h5 class="fw-bold text-tb mb-3">Tren Omzet 7 Hari</h5><div style="position:relative;height:280px;width:100%"><canvas id="salesChart" role="img" aria-label="Grafik tren omzet tujuh hari terakhir"></canvas></div></div></div></div><div class="col-xl-4"><div class="card h-100"><div class="card-body p-4"><h5 class="fw-bold text-tb mb-3">Menu Terlaris</h5><?php if (empty($topItems)): ?><div class="text-muted text-center py-4">Belum ada data item pada tanggal ini.</div><?php else: ?><?php foreach ($topItems as $index=>$item): ?><div class="d-flex justify-content-between align-items-center py-2 border-bottom"><div class="me-2"><span class="badge badge-tb me-2">#<?= $index+1 ?></span><span class="fw-semibold small"><?= esc($item['nama_produk']) ?></span></div><div class="text-end"><div class="fw-bold small"><?= (int)$item['qty_terjual'] ?> pcs</div><div class="text-muted" style="font-size:.72rem">Rp <?= number_format((float)$item['omzet'],0,',','.') ?></div></div></div><?php endforeach; ?><?php endif; ?></div></div></div></div>
<div class="card mb-4"><div class="card-header px-4 py-3 d-flex justify-content-between align-items-center"><h5 class="fw-bold text-tb mb-0">Riwayat Transaksi</h5><button type="button" class="btn btn-sm btn-outline-secondary no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i>Cetak</button><span class="badge badge-tb"><?= count($transactions) ?> transaksi</span></div><div class="card-body p-0"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-4">No. Struk</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th>Subtotal</th><th>Diskon</th><th>Total</th></tr></thead><tbody>
<?php if (empty($transactions)): ?><tr><td colspan="7" class="text-center text-muted py-5">Tidak ada transaksi pada tanggal ini.</td></tr><?php else: foreach ($transactions as $trx): ?><tr><td class="ps-4 fw-bold text-tb"><a class="text-decoration-none text-tb" href="<?= site_url('pos/receipt/' . $trx['id_transaksi']) ?>" target="_blank"><?= esc($trx['no_struk']) ?></a><div class="text-muted fw-normal small"><?= esc($trx['order_type']) ?> · Antrean <?= esc($trx['no_antrean']) ?></div></td><td><?= esc(substr($trx['waktu'],0,5)) ?> WIT</td><td><?= esc($trx['nama_kasir_snapshot']) ?></td><td><?= esc($trx['nama_metode'] ?? '-') ?></td><td>Rp <?= number_format((float)$trx['subtotal'],0,',','.') ?></td><td class="text-success">Rp <?= number_format((float)$trx['diskon'],0,',','.') ?></td><td class="fw-bold">Rp <?= number_format((float)$trx['total_akhir'],0,',','.') ?></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const canvas = document.getElementById('salesChart');
    if (!canvas || !window.Chart) return;

    // Pastikan tidak ada instance Chart.js lama yang terus berjalan pada canvas yang sama.
    const previousChart = Chart.getChart(canvas);
    if (previousChart) previousChart.destroy();

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: <?= $chartLabels ?>,
            datasets: [{
                label: 'Omzet (Rp)',
                data: <?= $chartData ?>,
                borderColor: '#b7831c',
                backgroundColor: 'rgba(255,189,36,.14)',
                borderWidth: 2,
                fill: true,
                tension: 0.2,
                pointRadius: 3,
                pointHoverRadius: 4,
                pointHitRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            devicePixelRatio: 1,
            normalized: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: context => 'Rp ' + Number(context.parsed.y || 0).toLocaleString('id-ID')
                    }
                }
            },
            interaction: { mode: 'nearest', intersect: false },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: { callback: value => 'Rp ' + Number(value).toLocaleString('id-ID') }
                }
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
