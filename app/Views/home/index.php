<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-12">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
            <div class="container-fluid py-3">
                <h1 class="display-5 fw-bold text-primary">Selamat Datang di CodeIgniter 4</h1>
                <p class="col-md-8 fs-4 text-secondary">Tampilan antarmuka ini sudah ditenagai oleh Bootstrap 5 yang responsif dan elegan.</p>
                <hr class="my-4">
                <p>Mulai kembangkan fitur aplikasi Anda menggunakan struktur MVC yang rapi.</p>
                <button class="btn btn-primary btn-lg" type="button">Jelajahi Fitur</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>