<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<?php $editing = !empty($kasir); ?>
<div class="mb-4"><a href="<?= site_url('kasir') ?>" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke kasir</a><h1 class="page-title h3 mt-2 mb-1"><?= esc($title) ?></h1><p class="text-muted mb-0">Akun login bersifat opsional, tetapi diperlukan agar staf dapat masuk ke halaman POS.</p></div>
<div class="row"><div class="col-xl-8"><div class="card"><div class="card-body p-4"><form method="post" action="<?= $editing ? site_url('kasir/' . $kasir['id_kasir']) : site_url('kasir') ?>"><?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?><div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nama Kasir *</label><input class="form-control" name="nama_kasir" value="<?= esc(old('nama_kasir', $kasir['nama_kasir'] ?? '')) ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Nomor HP</label><input class="form-control" name="no_hp" value="<?= esc(old('no_hp', $kasir['no_hp'] ?? '')) ?>"></div>
<div class="col-12"><hr><h6 class="fw-bold text-tb mb-0">Akun Login Kasir</h6><small class="text-muted">Kosongkan username jika staf tidak memerlukan akun POS.</small></div>
<div class="col-md-6"><label class="form-label fw-semibold">Username</label><input class="form-control" name="username" value="<?= esc(old('username', $username ?? '')) ?>" autocomplete="off"></div>
<div class="col-md-6"><label class="form-label fw-semibold">Password <?= $editing ? '(isi hanya jika ingin mengganti)' : '' ?></label><input class="form-control" type="password" name="password" autocomplete="new-password" <?= $editing ? '' : '' ?>><div class="form-text">Minimal 6 karakter saat membuat atau mengganti password.</div></div>
<?php if ($editing): ?><div class="col-md-6"><label class="form-label fw-semibold">Status</label><select class="form-select" name="status"><option value="aktif" <?= $kasir['status']==='aktif'?'selected':'' ?>>Aktif</option><option value="nonaktif" <?= $kasir['status']==='nonaktif'?'selected':'' ?>>Nonaktif</option></select></div><?php endif; ?>
</div><div class="d-flex justify-content-end gap-2 mt-4"><a href="<?= site_url('kasir') ?>" class="btn btn-outline-secondary">Batal</a><button class="btn btn-tb">Simpan Kasir</button></div></form></div></div></div></div>
<?= $this->endSection() ?>
