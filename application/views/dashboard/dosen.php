<?php 
$this->load->view('layouts/header', ['title' => 'Dashboard Dosen']);
$this->load->view('layouts/sidebar', ['active' => 'dashboard']);
?>

<div class="content">
  <h3 class="mb-4">Selamat Datang, Dosen 👨‍🏫</h3>
  <div class="row">
    <div class="col-md-6 mb-3">
      <div class="card text-center p-4">
        <h5>Lihat Jadwal</h5>
        <p class="text-muted">Lihat daftar jadwal mengajar Anda</p>
        <a href="<?= site_url('nilai') ?>" class="btn btn-primary btn-sm">Lihat</a>
      </div>
    </div>
    <div class="col-md-6 mb-3">
      <div class="card text-center p-4">
        <h5>Input Nilai</h5>
        <p class="text-muted">Masukkan nilai mahasiswa</p>
        <a href="<?= site_url('nilai') ?>" class="btn btn-success btn-sm">Input</a>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
