<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$employeeName = $_SESSION["employee_name"] ?? "員工";
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pageTitle ?? "員工出勤請假系統" ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $basePath ?? '' ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg app-navbar">
  <div class="container">
    <a class="navbar-brand" href="<?= $basePath ?? '' ?>dashboard.php">
      <i class="bi bi-clock-history me-2"></i>員工出勤請假系統
    </a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>dashboard.php">首頁</a></li>
        <li class="nav-item"><a class="nav-link <?= ($active ?? '') === 'clock' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>attendance/clock.php">上下班打卡</a></li>
        <li class="nav-item"><a class="nav-link <?= ($active ?? '') === 'attendance_records' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>attendance/records.php">打卡紀錄</a></li>
        <li class="nav-item"><a class="nav-link <?= ($active ?? '') === 'leave_apply' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>leave/apply.php">請假申請</a></li>
        <li class="nav-item"><a class="nav-link <?= ($active ?? '') === 'leave_records' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>leave/records.php">請假紀錄</a></li>
        <li class="nav-item ms-lg-3"><span class="employee-chip"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($employeeName) ?></span></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm" href="<?= $basePath ?? '' ?>logout.php">登出</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
