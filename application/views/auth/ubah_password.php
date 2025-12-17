<?php $this->load->view('layouts/header', ['title' => 'Ubah Password']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'ubah_password']); ?>

<div class="content">
  <h3 class="mb-4">Ubah Password</h3>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

  <div class="card p-3">
    <form method="post" action="<?= site_url('auth/ubah_password') ?>">
      <div class="form-group">
        <label>Password Lama</label>
        <input type="password" name="password_lama" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password_baru" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="konfirmasi_password" class="form-control" required>
      </div>
      <button class="btn btn-primary">Ubah Password</button>
      <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
