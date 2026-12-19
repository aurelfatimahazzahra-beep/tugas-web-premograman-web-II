<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Truffle Belly') ?> | Truffle Belly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root{--tb-gold:#ffbd24;--tb-gold-dark:#e9a400;--tb-brown:#583b20;--tb-cream:#fff8e9;--tb-ink:#332719;--tb-muted:#82786c;--tb-border:#eee4d4}
        body{background:#f8f7f3;color:var(--tb-ink);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.5}
        .container-fluid{max-width:1800px}.navbar-tb{box-shadow:0 2px 12px rgba(71,47,18,.035)}.nav-link{transition:background .18s ease,color .18s ease}.card{overflow:hidden}.table-responsive{border-radius:16px}.btn{font-weight:600;transition:transform .15s ease,box-shadow .15s ease}.btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(71,47,18,.09)}.page-title{line-height:1.2}.form-label{color:#514332}
        .action-icon{width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0}
        .modal-content{border:0;border-radius:18px;overflow:hidden;box-shadow:0 22px 70px rgba(38,28,15,.22)}.modal-header{background:#fffaf0;border-bottom:1px solid var(--tb-border)}.action-frame{display:block;width:100%;height:min(78vh,760px);border:0;background:#faf8f4}
        @media print{@page{size:A4 portrait;margin:14mm}body{background:#fff!important}.navbar-tb,footer,.no-print,.btn,form[method=get]{display:none!important}main.container-fluid{padding:0!important;max-width:none!important}.card{box-shadow:none!important;border:1px solid #ddd!important;break-inside:avoid}.table{font-size:10pt}.page-title{color:#000!important}canvas{max-height:260px}}
        .navbar-tb{background:#fff;border-bottom:1px solid var(--tb-border)}
        .brand-logo{width:40px;height:40px;object-fit:contain;background:#fff7e4;border-radius:12px;padding:3px}
        .brand-name{font-weight:850;letter-spacing:-.5px;color:var(--tb-brown)}
        .navbar .nav-link{color:#746454;font-weight:600;border-radius:10px;padding:.55rem .8rem;margin:0 .1rem}
        .navbar .nav-link:hover,.navbar .nav-link.active{background:#fff2ca;color:var(--tb-brown)}
        .btn-tb{background:var(--tb-gold);border-color:var(--tb-gold);color:#3d2b16;font-weight:700}
        .btn-tb:hover{background:var(--tb-gold-dark);border-color:var(--tb-gold-dark);color:#2f2113}
        .text-tb{color:var(--tb-brown)!important}.bg-tb-soft{background:var(--tb-cream)!important}
        .card{border:1px solid var(--tb-border);border-radius:16px;box-shadow:0 5px 20px rgba(71,47,18,.045)}
        .card-header{background:#fff;border-bottom:1px solid var(--tb-border);border-radius:16px 16px 0 0!important}
        .page-title{font-weight:850;letter-spacing:-.7px;color:var(--tb-brown)}
        .form-control,.form-select{border-color:#e5dccf;border-radius:10px;padding:.65rem .8rem}
        .form-control:focus,.form-select:focus{border-color:#f0bb37;box-shadow:0 0 0 .2rem rgba(255,189,36,.17)}
        .btn{border-radius:10px}.table thead th{font-size:.76rem;text-transform:uppercase;letter-spacing:.055em;color:#756958;white-space:nowrap;background:#fffaf0}
        .table>:not(caption)>*>*{padding:.85rem .8rem;border-bottom-color:#f0e9df}
        .badge-tb{background:#fff0c5;color:#73501a}.stat-card{background:linear-gradient(135deg,#fff7e2,#fff);border:1px solid #f2dfb5}
        .footer-tb{color:#9a8d7c;font-size:.85rem}
        .product-tile{height:100%;cursor:pointer;transition:transform .15s ease,box-shadow .15s ease}.product-tile:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(71,47,18,.1)}
        .product-icon{height:104px;background:#fff4d8;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#8a632b;font-size:2rem}
        .sticky-cart{position:sticky;top:90px}
        @media(max-width:991px){.sticky-cart{position:static}}
    
        body.inside-action-frame nav,body.inside-action-frame footer{display:none!important}body.inside-action-frame main{padding:18px!important}body.inside-action-frame main>.alert{margin-bottom:12px}
    </style>
</head>
<body>
<?php $loggedIn = session()->get('logged_in'); $role = session()->get('role'); $activeSegment = service('uri')->getSegment(1); ?>
<nav class="navbar navbar-expand-xl navbar-tb sticky-top">
    <div class="container-fluid px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
            <img class="brand-logo" src="<?= base_url('assets/img/logo-truffle-belly.png') ?>" alt="Logo Truffle Belly">
            <span class="brand-name">TRUFFLE BELLY</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tbNavbar" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="tbNavbar">
            <?php if ($loggedIn): ?>
            <ul class="navbar-nav ms-xl-4 me-auto my-2 my-xl-0">
                <li class="nav-item"><a class="nav-link <?= $activeSegment === 'pos' ? 'active' : '' ?>" href="<?= site_url('pos') ?>"><i class="fa-solid fa-cash-register me-1"></i> Kasir / POS</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeSegment === 'riwayat-transaksi' ? 'active' : '' ?>" href="<?= site_url('riwayat-transaksi') ?>"><i class="fa-solid fa-receipt me-1"></i> Riwayat Struk</a></li>
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'report' ? 'active' : '' ?>" href="<?= site_url('report') ?>"><i class="fa-solid fa-chart-line me-1"></i> Laporan</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'produk' ? 'active' : '' ?>" href="<?= site_url('produk') ?>"><i class="fa-solid fa-utensils me-1"></i> Menu</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'kategori' ? 'active' : '' ?>" href="<?= site_url('kategori') ?>"><i class="fa-solid fa-layer-group me-1"></i> Kategori</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'kasir' ? 'active' : '' ?>" href="<?= site_url('kasir') ?>"><i class="fa-solid fa-users me-1"></i> Kasir</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'promo' ? 'active' : '' ?>" href="<?= site_url('promo') ?>"><i class="fa-solid fa-percent me-1"></i> Promo</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activeSegment === 'metode-pembayaran' ? 'active' : '' ?>" href="<?= site_url('metode-pembayaran') ?>"><i class="fa-regular fa-credit-card me-1"></i> Pembayaran</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3 py-2 py-xl-0">
                <div class="text-end d-none d-sm-block"><div class="fw-bold small"><?= esc(session()->get('nama')) ?></div><div class="text-muted" style="font-size:.73rem"><?= $role === 'admin' ? 'Administrator' : 'Kasir' ?></div></div>
                <a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Keluar</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container-fluid px-lg-4 py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="fa-solid fa-circle-check me-2"></i><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0 mt-2"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="container-fluid px-lg-4 py-4 border-top footer-tb d-flex justify-content-between flex-wrap gap-2"><span>© <?= date('Y') ?> Truffle Belly · Sistem Kasir</span><span>Entrop, Jayapura</span></footer>
<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><div><div class="small text-muted">TRUFFLE BELLY</div><h5 class="modal-title fw-bold text-tb" id="actionModalTitle">Formulir</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body p-0"><iframe class="action-frame" id="actionFrame" title="Form tindakan"></iframe></div></div></div></div>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title fw-bold">Konfirmasi tindakan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="confirmMessage">Apakah Anda yakin?</div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-danger" id="confirmProceed">Ya, lanjutkan</button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  if (window.self !== window.top) { document.body.classList.add('inside-action-frame'); return; }
  const actionModalEl=document.getElementById('actionModal'), actionModal=new bootstrap.Modal(actionModalEl);
  const frame=document.getElementById('actionFrame'), title=document.getElementById('actionModalTitle');
  document.addEventListener('click', e => {
    const link=e.target.closest('a[href]'); if(!link || link.target==='_blank' || e.ctrlKey || e.metaKey) return;
    const url=new URL(link.href,location.href); if(url.origin!==location.origin) return;
    if(/\/(new|\d+\/edit)\/?$/.test(url.pathname)) {
      e.preventDefault(); title.textContent=link.textContent.trim() || 'Formulir'; url.searchParams.set('modal','1'); frame.src=url.toString(); actionModal.show();
    }
  });
  let modalFormOpened = false;
  let parentRefreshScheduled = false;
  frame.addEventListener('load', () => {
    try {
      const frameUrl = frame.contentWindow.location.href;
      if (!frameUrl || frameUrl === 'about:blank' || frame.src === 'about:blank') return;
      const path = frame.contentWindow.location.pathname;
      const isFormPage = /\/(new|\d+\/edit)\/?$/.test(path);
      if (isFormPage) {
        modalFormOpened = true;
        return;
      }
      // Hanya refresh halaman utama setelah formulir modal benar-benar selesai
      // dan iframe diarahkan kembali ke halaman daftar. Abaikan load awal iframe.
      if (modalFormOpened && !parentRefreshScheduled && !path.includes('/login')) {
        parentRefreshScheduled = true;
        actionModal.hide();
        frame.src = 'about:blank';
        window.setTimeout(() => window.location.reload(), 150);
      }
    } catch (_) {}
  });
  actionModalEl.addEventListener('hidden.bs.modal',()=>{frame.src='about:blank';});
  let pendingForm=null; const confirmEl=document.getElementById('confirmModal'), confirmModal=new bootstrap.Modal(confirmEl);
  document.addEventListener('submit',e=>{const form=e.target;if(form.matches('form[method="post"]') && form.querySelector('input[name="_method"][value="DELETE"]')){e.preventDefault();pendingForm=form;document.getElementById('confirmMessage').textContent=form.dataset.confirm || 'Data ini akan dihapus atau dinonaktifkan. Lanjutkan?';confirmModal.show();}});
  document.getElementById('confirmProceed').addEventListener('click',()=>{if(pendingForm){const form=pendingForm;pendingForm=null;confirmModal.hide();form.submit();}});
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
