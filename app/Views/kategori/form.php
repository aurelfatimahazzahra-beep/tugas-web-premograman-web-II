<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<?php $editing = !empty($kategori); ?>
<div class="mb-4"><a href="<?= site_url('kategori') ?>" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a><h1 class="page-title h3 mt-2"><?= esc($title) ?></h1></div>
<div class="row"><div class="col-lg-6"><div class="card"><div class="card-body p-4"><form method="post" action="<?= $editing ? site_url('kategori/' . $kategori['id_kategori']) : site_url('kategori') ?>"><?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?><label class="form-label fw-semibold">Nama Kategori</label><input class="form-control" name="nama_kategori" maxlength="60" value="<?= esc(old('nama_kategori', $kategori['nama_kategori'] ?? '')) ?>" required placeholder="Contoh: Menu Utama"><div class="d-flex justify-content-end gap-2 mt-4"><a href="<?= site_url('kategori') ?>" class="btn btn-outline-secondary">Batal</a><button class="btn btn-tb">Simpan</button></div></form></div></div></div></div>
<?= $this->endSection() ?>
