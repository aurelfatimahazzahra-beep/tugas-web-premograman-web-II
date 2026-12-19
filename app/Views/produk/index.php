<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div><p class="text-uppercase small fw-bold text-muted mb-1">Master Data</p><h1 class="page-title h3 mb-1">Menu & Produk</h1><p class="text-muted mb-0">Kelola menu restoran, harga, kategori, dan ketersediaan stok.</p></div>
    <a href="<?= site_url('produk/new') ?>" class="btn btn-tb"><i class="fa-solid fa-plus me-2"></i>Tambah Menu</a>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th class="ps-4">Kode</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end pe-4">Aksi</th></tr></thead>
<tbody>
<?php if (empty($produk)): ?><tr><td colspan="7" class="text-center text-muted py-5">Belum ada data menu.</td></tr><?php else: foreach ($produk as $row): ?>
<tr><td class="ps-4 fw-semibold"><?= esc($row['kode_produk']) ?></td><td><div class="d-flex align-items-center gap-3"><?php if (!empty($row['gambar'])): ?><img src="<?= base_url('uploads/menus/' . $row['gambar']) ?>" alt="" width="42" height="42" class="rounded-3" style="object-fit:cover"><?php else: ?><div class="rounded-3 bg-tb-soft d-flex align-items-center justify-content-center" style="width:42px;height:42px;color:#86612b"><i class="fa-solid fa-bowl-food"></i></div><?php endif; ?><span class="fw-semibold"><?= esc($row['nama_produk']) ?></span></div></td><td><?= esc($row['nama_kategori'] ?? '-') ?></td><td class="fw-semibold">Rp <?= number_format((float)$row['harga'],0,',','.') ?></td><td><?= $row['stok'] === null ? '<span class="text-muted">Tidak dibatasi</span>' : number_format((int)$row['stok']) ?></td><td><?= (int)$row['is_active'] === 1 ? '<span class="badge rounded-pill text-bg-success">Aktif</span>' : '<span class="badge rounded-pill text-bg-secondary">Nonaktif</span>' ?></td><td class="text-end pe-4"><a title="Edit data" class="btn btn-sm btn-outline-secondary action-icon" href="<?= site_url('produk/' . $row['id_produk'] . '/edit') ?>"><i class="fa-regular fa-pen-to-square"></i></a> <form class="d-inline" data-confirm="Yakin ingin menghapus atau menonaktifkan data ini?" action="<?= site_url('produk/' . $row['id_produk']) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button title="Hapus data" class="btn btn-sm btn-outline-danger action-icon"><i class="fa-regular fa-trash-can"></i></button></form></td></tr>
<?php endforeach; endif; ?>
</tbody></table></div></div></div>
<?= $this->endSection() ?>
