<div class="sidebar">
  <h4><i class="fa-solid fa-graduation-cap mr-2"></i> Akademik</h4>
  <?php $role = $this->session->userdata('role'); ?>

  <!-- ================= ADMIN ================= -->
  <?php if ($role == 'admin'): ?>
    <a href="<?= site_url('dashboard') ?>" class="<?= ($active=='dashboard')?'active':'' ?>">
      <i class="fa-solid fa-house mr-2"></i> Dashboard
    </a>
    <a href="<?= site_url('mahasiswa') ?>" class="<?= ($active=='mahasiswa')?'active':'' ?>">
      <i class="fa-solid fa-user-graduate mr-2"></i> Mahasiswa
    </a>
    <a href="<?= site_url('dosen') ?>" class="<?= ($active=='dosen')?'active':'' ?>">
      <i class="fa-solid fa-chalkboard-teacher mr-2"></i> Dosen
    </a>
    <a href="<?= site_url('ruangan') ?>" class="<?= ($active=='ruangan')?'active':'' ?>">
      <i class="fa-solid fa-door-open mr-2"></i> Ruangan
    </a>
    <a href="<?= site_url('jadwal') ?>" class="<?= ($active=='jadwal')?'active':'' ?>">
      <i class="fa-solid fa-calendar-days mr-2"></i> Jadwal
    </a>

  <!-- ================= DOSEN ================= -->
  <?php elseif ($role == 'dosen'): ?>
    <a href="<?= site_url('dashboard') ?>" class="<?= ($active=='dashboard')?'active':'' ?>">
      <i class="fa-solid fa-house mr-2"></i> Dashboard
    </a>
    <a href="<?= site_url('nilai') ?>" class="<?= ($active=='nilai')?'active':'' ?>">
      <i class="fa-solid fa-calendar-days mr-2"></i> Jadwal Mengajar
    </a>

  <!-- ================= MAHASISWA ================= -->
  <?php elseif ($role == 'mahasiswa'): ?>
    <a href="<?= site_url('dashboard') ?>" class="<?= ($active=='dashboard')?'active':'' ?>">
      <i class="fa-solid fa-house mr-2"></i> Dashboard
    </a>
    <a href="<?= site_url('rencana_studi') ?>" class="<?= ($active=='rencana_studi')?'active':'' ?>">
      <i class="fa-solid fa-book-open mr-2"></i> Rencana Studi
    </a>
    <a href="<?= site_url('hasil_studi') ?>" class="<?= ($active=='hasil_studi')?'active':'' ?>">
      <i class="fa-solid fa-file-lines mr-2"></i> Hasil Studi
    </a>
  <?php endif; ?>

  <!-- ================= COMMON ================= -->
  <hr style="border-color: rgba(255,255,255,0.3);">
  <a href="<?= site_url('auth/ubah_password') ?>" class="<?= ($active=='ubah_password')?'active':'' ?>">
    <i class="fa-solid fa-key mr-2"></i> Ubah Password
  </a>
  <a href="<?= site_url('auth/logout') ?>">
    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
  </a>
</div>
