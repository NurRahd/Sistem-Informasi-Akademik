<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 360px;">
    <h4 class="text-center mb-3">Reset Password</h4>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

    <form method="post" action="<?= site_url('auth/reset_password/'.$token) ?>">
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" class="form-control" required>
      </div>
      <button class="btn btn-success w-100">Ubah Password</button>
      <div class="mt-3 text-center">
        <a href="<?= site_url('auth') ?>">Kembali ke Login</a>
      </div>
    </form>
  </div>
</body>
</html>
