<?php 
$this->load->view('layouts/header', ['title' => 'Dashboard Mahasiswa']);
$this->load->view('layouts/sidebar', ['active' => 'dashboard']);
?>

<div class="content">
  <h3 class="mb-4">Selamat Datang, <?= $this->session->userdata('nama_user') ?> 🎓</h3>

  <?php
  // ambil data nilai mahasiswa
  $nim = $this->session->userdata('kode_peran');
  $query = $this->db->query("
      SELECT SUM(mk.sks) AS total_sks, SUM(mk.sks * nm.nilai_mutu) AS total_mutu
      FROM rencana_studi rs
      JOIN jadwal j ON rs.id_jadwal = j.id
      JOIN mata_kuliah mk ON j.id_mata_kuliah = mk.id_mata_kuliah
      JOIN nilai_mutu nm ON rs.nilai_huruf = nm.nilai_huruf
      WHERE rs.nim = '$nim'
  ")->row();
  $total_sks = $query->total_sks ?? 0;
  $total_mutu = $query->total_mutu ?? 0;
  $ipk = ($total_sks > 0) ? ($total_mutu / $total_sks) : 0;
  ?>

  <div class="row mt-4">
    <div class="col-md-6 mb-3">
      <div class="card text-center p-4">
        <h5>Progress SKS</h5>
        <p class="display-4 text-primary font-weight-bold"><?= $total_sks ?></p>
        <p class="text-muted">Total SKS yang telah diambil</p>
      </div>
    </div>
    <div class="col-md-6 mb-3">
      <div class="card text-center p-4">
        <h5>Indeks Prestasi Kumulatif (IPK)</h5>
        <p class="display-4 text-success font-weight-bold"><?= number_format($ipk, 2) ?></p>
        <p class="text-muted">IPK Semester Saat Ini</p>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
