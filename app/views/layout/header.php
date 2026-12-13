<?php $appName = (require __DIR__ . '/../../config/config.php')['app_name']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Directory') ?> - <?= e($appName) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --p:#6825B5; --d:#431078; --l:#F1E8FC; }
    body { background:#F8F5FC !important; color:#292035; font-family:"Segoe UI",sans-serif; }
    .navbar { background:linear-gradient(110deg,var(--d),var(--p),#8246D3)!important; padding:15px 0; box-shadow:0 5px 20px #43107840; }
    .navbar-brand { font-size:21px; font-weight:800; }
    .nav-link { color:white!important; font-weight:600; border-radius:8px; transition:.2s; }
    .nav-link:hover { background:#ffffff25; transform:translateY(-2px); }
    .dropdown-menu { border:1px solid #e4d5f5; border-radius:12px; box-shadow:0 8px 25px #43107820; }
    .dropdown-item:hover { background:var(--l); color:var(--p); }
    main.container { min-height:75vh; padding-top:25px; padding-bottom:35px; }
    h1,h2,h3,h4,h5 { color:var(--d); font-weight:750; }
    .card { background:white; border:1px solid #e7dcf4; border-radius:16px; box-shadow:0 6px 20px #6825B510; transition:.2s; }
    .card:hover { box-shadow:0 10px 28px #6825B525; transform:translateY(-3px); }
    .card-header { background:var(--l); color:var(--d); font-weight:700; }
    .btn { border-radius:9px; font-weight:650; transition:.2s; }
    .btn-primary { background:var(--p); border-color:var(--p); }
    .btn-primary:hover { background:var(--d); border-color:var(--d); transform:translateY(-2px); }
    .btn-outline-primary { color:var(--p); border-color:var(--p); }
    .btn-outline-primary:hover { background:var(--p); border-color:var(--p); }
    .form-control,.form-select { border:1px solid #d9c8ed; border-radius:9px; padding:10px 12px; }
    .form-control:focus,.form-select:focus { border-color:var(--p); box-shadow:0 0 0 .2rem #6825B525; }
    .form-label { color:var(--d); font-weight:650; }
    .table { --bs-table-hover-bg:#f5effc; --bs-table-striped-bg:#faf7fd; }
    .table thead th { background:var(--p); color:white; border-color:#8246D3; padding:13px; }
    .table td { vertical-align:middle; padding:12px; }
    .badge.bg-primary { background:var(--p)!important; }
    .alert { border-radius:12px; }
    .alert-info { background:var(--l); border-color:#d8c2f1; color:var(--d); }
    footer { background:white; color:#756582!important; border-color:#e7dcf4!important; }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= e(url('directory/home')) ?>"><?= e($appName) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
            aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= e(url('directory/home')) ?>">Universities</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('directory/faculty')) ?>">Faculty</a></li>
        <?php if (Auth::check()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Manage</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= e(url('university/index')) ?>">Universities</a></li>
              <li><a class="dropdown-item" href="<?= e(url('department/index')) ?>">Departments</a></li>
              <li><a class="dropdown-item" href="<?= e(url('faculty/index')) ?>">Faculty members</a></li>
              <li><a class="dropdown-item" href="<?= e(url('course/index')) ?>">Courses</a></li>
              <li><a class="dropdown-item" href="<?= e(url('catalog/index', ['type' => 'expertise'])) ?>">Expertise areas</a></li>
              <li><a class="dropdown-item" href="<?= e(url('catalog/index', ['type' => 'interest'])) ?>">Professional interests</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (Auth::check()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('dashboard/index')) ?>">Dashboard (<?= e(Auth::name()) ?>)</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('auth/logout')) ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('auth/login')) ?>">Admin login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-4">
<?php if (!empty($_SESSION['flash'])): $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>