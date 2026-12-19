<?php $t = $transaction; ?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Struk <?= esc($t['no_struk']) ?> - Truffle Belly</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;color:#211b15;background:#f3f3f3;margin:0;padding:24px}.receipt{width:80mm;max-width:100%;margin:0 auto;background:#fff;padding:18px 14px;box-shadow:0 4px 24px rgba(0,0,0,.1);font-size:12px}.center{text-align:center}.logo{width:70px;height:78px;object-fit:contain}.brand{font-size:18px;font-weight:900;letter-spacing:.5px;margin:4px 0}.muted{color:#777}.line{border-top:1px dashed #777;margin:10px 0}.row{display:flex;justify-content:space-between;gap:8px;margin:4px 0}.item{margin:7px 0}.item-name{font-weight:700}.item-sub{display:flex;justify-content:space-between;color:#555;margin-top:2px}.total{font-weight:800;font-size:14px}.actions{max-width:80mm;margin:12px auto;text-align:center}.actions button,.actions a{border:0;border-radius:7px;padding:9px 15px;background:#583b20;color:white;text-decoration:none;cursor:pointer;margin:3px}@media print{body{background:white;padding:0}.receipt{box-shadow:none;margin:0 auto;width:80mm;padding:5mm 3mm}.actions{display:none}@page{margin:0;size:80mm auto}}
</style></head><body>
<div class="receipt">
    <div class="center"><img src="<?= base_url('assets/img/logo-truffle-belly.png') ?>" class="logo" alt="Truffle Belly"><div class="brand">TRUFFLE BELLY</div><div class="muted">Entrop · Jayapura</div><div class="muted">Terima kasih telah berkunjung</div></div>
    <div class="line"></div>
    <div class="row"><span>No. Struk</span><strong><?= esc($t['no_struk']) ?></strong></div>
    <div class="row"><span>Tanggal</span><span><?= date('d/m/Y', strtotime($t['tanggal'])) ?> <?= esc(substr($t['waktu'],0,5)) ?> WIT</span></div>
    <div class="row"><span>No. Pesanan</span><span><?= esc($t['order_no']) ?></span></div>
    <div class="row"><span>Antrean</span><span><?= esc($t['no_antrean']) ?></span></div>
    <div class="row"><span>Pesanan</span><span><?= esc($t['order_type']) ?></span></div>
    <div class="row"><span>Kasir</span><span><?= esc($t['nama_kasir_snapshot']) ?></span></div>
    <div class="line"></div>
    <?php foreach ($details as $item): ?><div class="item"><div class="item-name"><?= esc($item['nama_produk_snapshot']) ?></div><div class="item-sub"><span><?= (int)$item['qty'] ?> × Rp <?= number_format((float)$item['harga_satuan'],0,',','.') ?></span><strong>Rp <?= number_format((float)$item['subtotal'],0,',','.') ?></strong></div></div><?php endforeach; ?>
    <div class="line"></div>
    <div class="row"><span>Subtotal</span><span>Rp <?= number_format((float)$t['subtotal'],0,',','.') ?></span></div>
    <div class="row"><span>Diskon<?= !empty($t['nama_promo']) ? ' · ' . esc($t['nama_promo']) : '' ?></span><span>- Rp <?= number_format((float)$t['diskon'],0,',','.') ?></span></div>
    <div class="row total"><span>TOTAL</span><span>Rp <?= number_format((float)$t['total_akhir'],0,',','.') ?></span></div>
    <div class="line"></div>
    <div class="row"><span>Metode</span><span><?= esc($t['nama_metode'] ?? '-') ?></span></div>
    <?php if ($t['jumlah_bayar'] !== null): ?><div class="row"><span>Dibayar</span><span>Rp <?= number_format((float)$t['jumlah_bayar'],0,',','.') ?></span></div><?php endif; ?>
    <?php if ($t['kembalian'] !== null): ?><div class="row"><span>Kembalian</span><span>Rp <?= number_format((float)$t['kembalian'],0,',','.') ?></span></div><?php endif; ?>
    <?php if (!empty($t['catatan'])): ?><div class="line"></div><div><strong>Catatan:</strong> <?= esc($t['catatan']) ?></div><?php endif; ?>
    <div class="line"></div><div class="center"><strong>Selamat menikmati!</strong><div class="muted" style="margin-top:4px">Simpan struk ini sebagai bukti transaksi.</div></div>
</div>
<div class="actions"><button onclick="window.print()">Cetak Struk</button><a href="<?= site_url('pos') ?>">Transaksi Baru</a></div>
</body></html>
