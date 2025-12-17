<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= isset($title) ? $title : 'Dashboard' ?> - Sistem Akademik Kuliah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if (isset($_SESSION) && isset($_SESSION['api_token'])): ?>
    <meta name="api-token" content="<?= $_SESSION['api_token'] ?>">
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    html, body {
  height: 100%;
  margin: 0;
}

.wrapper {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  width: 100%;
}

.content {
  margin-left: 250px;
  padding: 30px;
  flex: 1; /* biar area konten fleksibel */
}

footer {
  background-color: #f8fafc;
  text-align: center;
  padding: 12px;
  color: #555;
  font-size: 14px;
  border-top: 1px solid #e3e3e3;
}

    body {
      background-color: #f8fafc;
      display: flex;
    }
    .sidebar {
      width: 240px;
      height: 100vh;
      background: linear-gradient(180deg, #007bff, #0099ff);
      color: white;
      position: fixed;
      left: 0;
      top: 0;
      padding: 20px 10px;
    }
    .sidebar h4 {
      text-align: center;
      font-weight: bold;
      color: #fff;
      margin-bottom: 25px;
    }
    .sidebar a {
      display: block;
      padding: 10px 15px;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 8px;
      font-weight: 500;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: rgba(255, 255, 255, 0.2);
    }
    .content {
      margin-left: 250px;
      padding: 30px;
      flex: 1;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    footer {
      text-align: center;
      padding: 15px;
      margin-top: 30px;
      color: #555;
    }
  </style>
</head>
<body>
<div class="wrapper">