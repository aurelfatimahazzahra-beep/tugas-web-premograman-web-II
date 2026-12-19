<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<?php $editing = !empty($produk); ?>
<div class="mb-4"><a href="<?= site_url('produk') ?>" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke menu</a><h1 class="page-title h3 mt-2 mb-1"><?= esc($title) ?></h1><p class="text-muted mb-0">Isi informasi menu yang akan ditampilkan pada halaman kasir.</p></div>
<div class="row"><div class="col-xl-8"><div class="card"><div class="card-body p-4"><form action="<?= $editing ? site_url('produk/' . $produk['id_produk']) : site_url('produk') ?>" method="post" enctype="multipart/form-data">
<?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>
<div class="row g-3">
<div class="col-md-5"><label class="form-label fw-semibold">Kode Menu</label><input class="form-control" name="kode_produk" value="<?= esc(old('kode_produk', $produk['kode_produk'] ?? '')) ?>" placeholder="Kosongkan untuk kode otomatis"></div>
<div class="col-md-7"><label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label><input class="form-control" name="nama_produk" value="<?= esc(old('nama_produk', $produk['nama_produk'] ?? '')) ?>" required maxlength="120"></div>
<div class="col-md-6"><label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label><select class="form-select" name="id_kategori" required><option value="">Pilih kategori</option><?php foreach ($kategori as $cat): ?><option value="<?= $cat['id_kategori'] ?>" <?= (string)old('id_kategori', $produk['id_kategori'] ?? '') === (string)$cat['id_kategori'] ? 'selected' : '' ?>><?= esc($cat['nama_kategori']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label><input type="number" min="0" step="1" class="form-control" name="harga" value="<?= esc(old('harga', $produk['harga'] ?? '')) ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Stok</label><input type="number" min="0" step="1" class="form-control" name="stok" value="<?= esc(old('stok', $produk['stok'] ?? '')) ?>" placeholder="Kosongkan jika tidak dibatasi"><div class="form-text">Stok kosong berarti aplikasi tidak membatasi jumlah penjualan.</div></div>
<div class="col-md-6"><label class="form-label fw-semibold">Foto Menu</label><input type="file" class="form-control" name="gambar" accept="image/jpeg,image/png,image/webp"><div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 3 MB.</div></div>
<div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" <?= (int)old('is_active', $produk['is_active'] ?? 1) === 1 ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Menu aktif dan dapat dijual</label></div></div>
</div><div class="d-flex justify-content-end gap-2 mt-4"><a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary">Batal</a><button class="btn btn-tb" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Menu</button></div>
</form></div></div></div></div>
<?= $this->endSection() ?>
