<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUser = $_SESSION['user_name'] ?? 'HR管理員';
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartHRM 智慧人力資源系統</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $basePath ?? '' ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="topbar">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-outline-secondary btn-sm mobile-menu" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </button>
    <div class="brand"><i class="bi bi-people-fill me-2"></i>SmartHRM</div>
  </div>
  <div class="dropdown">
    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
      <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($currentUser) ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="<?= $basePath ?? '' ?>dashboard.php">儀表板</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item text-danger" href="<?= $basePath ?? '' ?>logout.php">登出</a></li>
    </ul>
  </div>
</header>
<div class="layout">
