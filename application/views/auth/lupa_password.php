<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Lupa Password</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 360px;">
    <h4 class="text-center mb-3">Lupa Password</h4>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

    <form method="post" action="<?= site_url('auth/lupa_password') ?>">
      <div class="form-group">
        <label>Masukkan Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Kirim</button>
      <div class="mt-3 text-center">
        <a href="<?= site_url('auth') ?>">Kembali ke Login</a>
      </div>
    </form>
  </div>
</body>
</html>
