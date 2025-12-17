<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - Sistem Akademik Kuliah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #00aaff 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            max-width: 380px;
            width: 100%;
        }
        .btn-primary {
            border-radius: 25px;
        }
        .logo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="card p-4 text-center bg-white">
    <!-- (Opsional) Tambahkan logo kampus -->
    <!-- <img src="<?= base_url('assets/logo.png') ?>" class="logo" alt="Logo"> -->

    <h4 class="mb-3 font-weight-bold text-primary">Sistem Akademik Kuliah</h4>
    <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('auth/login_aksi') ?>">
        <div class="form-group text-left">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="form-group text-left">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-3">Login</button>

        <div class="mt-3 text-center">
            <a href="<?= site_url('auth/lupa_password') ?>">Lupa password?</a>
        </div>
    </form>

    <hr>
    <p class="text-muted mb-0" style="font-size: 13px;">
        &copy; <?= date('Y') ?> Sistem Akademik Kuliah<br>
        <small>Dikembangkan untuk Praktikum Pemrograman Web</small>
    </p>
</div>
</body>
</html>
