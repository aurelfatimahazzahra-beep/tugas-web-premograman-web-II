<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Truffle Belly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root{--gold:#ffbd24;--brown:#583b20}body{min-height:100vh;background:radial-gradient(circle at 10% 15%,#fff0c3,transparent 32%),linear-gradient(140deg,#fffaf0,#f4ead8);display:flex;align-items:center;color:#382919}
        .login-card{max-width:440px;width:100%;border:1px solid #f0dfbc;border-radius:24px;box-shadow:0 22px 70px rgba(77,49,16,.12);background:#fff;padding:36px}
        .login-logo{width:142px;height:150px;object-fit:contain;margin:0 auto 14px;display:block}.form-control{border-radius:11px;padding:12px 14px;border-color:#e7ddce}.btn-login{background:var(--gold);border:0;border-radius:11px;padding:12px;font-weight:800;color:#442e16}.btn-login:hover{background:#edaa12;color:#442e16}
    </style>
</head>
<body>
<div class="container py-5"><div class="d-flex justify-content-center"><div class="login-card">
    <img src="<?= base_url('assets/img/logo-truffle-belly.png') ?>" alt="Truffle Belly" class="login-logo">
    <div class="text-center mb-4"><h2 class="fw-bold mb-1" style="color:#583b20">Selamat Datang</h2><p class="text-muted mb-0">Masuk ke sistem kasir Truffle Belly</p></div>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label fw-semibold" for="username">Username</label><input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus></div>
        <div class="mb-4"><label class="form-label fw-semibold" for="password">Password</label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div>
        <button class="btn btn-login w-100" type="submit">Masuk <i class="fa-solid fa-arrow-right ms-1"></i></button>
    </form>
    <p class="text-center text-muted small mt-4 mb-0">Truffle Belly · Entrop, Jayapura</p>
</div></div></div>
</body>
</html>
