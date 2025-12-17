<?php 
$this->load->view('layouts/header', ['title' => 'Dashboard Admin']);
$this->load->view('layouts/sidebar', ['active' => 'dashboard']);
?>

<div class="content">
  <h3 class="mb-4">Selamat Datang, Admin 👨‍💼</h3>
  <p class="text-muted">Kelola seluruh data akademik seperti mahasiswa, dosen, ruangan, dan jadwal perkuliahan.</p>

  <div class="row">
    <div class="col-md-3 mb-3">
      <div class="card text-center p-4">
        <div class="mb-2"><i class="fa-solid fa-user-graduate fa-2x text-primary"></i></div>
        <h5>Data Mahasiswa</h5>
        <p class="text-muted small">Tambah, ubah, atau hapus data mahasiswa.</p>
        <a href="<?= site_url('mahasiswa') ?>" class="btn btn-primary btn-sm">Kelola</a>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card text-center p-4">
        <div class="mb-2"><i class="fa-solid fa-chalkboard-teacher fa-2x text-primary"></i></div>
        <h5>Data Dosen</h5>
        <p class="text-muted small">Kelola data dosen dan pengajar aktif.</p>
        <a href="<?= site_url('dosen') ?>" class="btn btn-primary btn-sm">Kelola</a>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card text-center p-4">
        <div class="mb-2"><i class="fa-solid fa-door-open fa-2x text-primary"></i></div>
        <h5>Data Ruangan</h5>
        <p class="text-muted small">Atur daftar ruangan perkuliahan.</p>
        <a href="<?= site_url('ruangan') ?>" class="btn btn-primary btn-sm">Kelola</a>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card text-center p-4">
        <div class="mb-2"><i class="fa-solid fa-calendar-days fa-2x text-primary"></i></div>
        <h5>Data Jadwal</h5>
        <p class="text-muted small">Atur jadwal kuliah untuk setiap mata kuliah.</p>
        <a href="<?= site_url('jadwal') ?>" class="btn btn-primary btn-sm">Kelola</a>
      </div>
    </div>
  </div>

  <hr class="my-4">

  <div class="card p-4 shadow-sm border-0">
    <h5 class="text-primary mb-3"><i class="fa-solid fa-circle-info mr-2"></i>Informasi Singkat</h5>
    <ul class="mb-0">
      <li>Total Data Mahasiswa, Dosen, Ruangan, dan Jadwal dapat dikelola penuh oleh Admin.</li>
      <li>Gunakan menu di sidebar untuk navigasi antar halaman.</li>
      <li>Perubahan data langsung tersimpan ke database sistem akademik.</li>
    </ul>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
