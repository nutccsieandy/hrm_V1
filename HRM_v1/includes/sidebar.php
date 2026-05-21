<aside class="sidebar" id="sidebar">
  <div class="menu-title">主要功能</div>
  <a class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>dashboard.php">
    <i class="bi bi-speedometer2"></i> 儀表板
  </a>
  <a class="<?= ($active ?? '') === 'employees' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/employees/index.php">
    <i class="bi bi-person-lines-fill"></i> 員工資料管理
  </a>
  <a class="<?= ($active ?? '') === 'departments' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/departments/index.php">
    <i class="bi bi-diagram-3"></i> 部門管理
  </a>
  <a class="<?= ($active ?? '') === 'attendance' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/attendance/index.php">
    <i class="bi bi-clock-history"></i> 考勤管理
  </a>
  <a class="<?= ($active ?? '') === 'leave' ? 'active' : '' ?>" href="<?= $basePath ?? '' ?>pages/leave/index.php">
    <i class="bi bi-calendar-check"></i> 請假管理
  </a>

  <div class="menu-title">系統狀態</div>
  <div class="system-note">
    <div class="small"></div>
    <strong>HRM Basic v1.0</strong>
    <div class="small mt-2"></div>
  </div>
</aside>
<main class="main">
