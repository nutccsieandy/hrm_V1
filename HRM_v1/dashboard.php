<?php
$basePath = "";
$active = "dashboard";
require_once "config/db.php";
include "includes/header.php";
include "includes/sidebar.php";

$employeeCount = $pdo->query("SELECT COUNT(*) FROM employees WHERE status='在職'")->fetchColumn();
$deptCount = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
$todayAttendance = $pdo->query("SELECT COUNT(*) FROM attendance WHERE work_date = CURDATE() AND status <> '缺勤'")->fetchColumn();
$pendingLeave = $pdo->query("SELECT COUNT(*) FROM leave_requests WHERE status='待審核'")->fetchColumn();

$deptRows = $pdo->query("
  SELECT d.name, COUNT(e.id) AS total 
  FROM departments d
  LEFT JOIN employees e ON d.id = e.department_id AND e.status='在職'
  GROUP BY d.id
  ORDER BY d.id
")->fetchAll();

$attendanceRows = $pdo->query("
  SELECT a.*, e.name, e.employee_no, d.name AS department_name
  FROM attendance a
  JOIN employees e ON a.employee_id = e.id
  LEFT JOIN departments d ON e.department_id = d.id
  WHERE a.work_date = CURDATE()
  ORDER BY a.id DESC
  LIMIT 6
")->fetchAll();

$leaveRows = $pdo->query("
  SELECT l.*, e.name, d.name AS department_name
  FROM leave_requests l
  JOIN employees e ON l.employee_id = e.id
  LEFT JOIN departments d ON e.department_id = d.id
  ORDER BY l.created_at DESC
  LIMIT 5
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h2 class="page-title mb-1">HRM 管理儀表板</h2>
    <div class="text-muted">員工資料、部門、考勤與請假流程管理總覽</div>
  </div>
  <div class="d-flex gap-2">
    <a href="pages/employees/create.php" class="btn btn-primary app-btn">
      <i class="bi bi-person-plus me-1"></i> 新增員工
    </a>
    <a href="pages/leave/create.php" class="btn btn-outline-primary">
      <i class="bi bi-calendar-plus me-1"></i> 新增請假
    </a>
  </div>
</div>

<section class="row g-3 mb-4">
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-label">在職員工</div>
      <div class="stat-value"><?= $employeeCount ?></div>
      <small class="text-muted">目前仍在職的人員數</small>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-label">部門數量</div>
      <div class="stat-value"><?= $deptCount ?></div>
      <small class="text-muted">已建立的組織部門</small>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-label">今日出勤</div>
      <div class="stat-value"><?= $todayAttendance ?></div>
      <small class="text-muted">今日已建立考勤紀錄</small>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-label">待審核請假</div>
      <div class="stat-value"><?= $pendingLeave ?></div>
      <small class="text-muted">需主管或人資處理</small>
    </div>
  </div>
</section>

<section class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="panel h-100">
      <h5 class="panel-title"><i class="bi bi-diagram-3 me-2"></i>部門人數統計</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr><th>部門</th><th class="text-end">在職人數</th></tr>
          </thead>
          <tbody>
            <?php foreach ($deptRows as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td class="text-end fw-bold"><?= $row["total"] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="panel h-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="panel-title mb-0"><i class="bi bi-clock-history me-2"></i>今日考勤摘要</h5>
        <a href="pages/attendance/index.php" class="btn btn-outline-secondary btn-sm">查看全部</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr><th>員工</th><th>部門</th><th>上班</th><th>下班</th><th>狀態</th></tr>
          </thead>
          <tbody>
            <?php foreach ($attendanceRows as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row["employee_no"] . " " . $row["name"]) ?></td>
                <td><?= htmlspecialchars($row["department_name"] ?? "-") ?></td>
                <td><?= htmlspecialchars($row["check_in"] ?? "-") ?></td>
                <td><?= htmlspecialchars($row["check_out"] ?? "-") ?></td>
                <td>
                  <?php
                    $class = $row["status"] === "正常" ? "badge-soft-success" : ($row["status"] === "缺勤" ? "badge-soft-danger" : "badge-soft-warning");
                  ?>
                  <span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<section class="row g-4">
  <div class="col-12">
    <div class="panel">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="panel-title mb-0"><i class="bi bi-calendar-check me-2"></i>近期請假申請</h5>
        <a href="pages/leave/index.php" class="btn btn-outline-secondary btn-sm">查看全部</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr><th>申請人</th><th>部門</th><th>假別</th><th>開始日期</th><th>結束日期</th><th>狀態</th></tr>
          </thead>
          <tbody>
            <?php foreach ($leaveRows as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= htmlspecialchars($row["department_name"] ?? "-") ?></td>
                <td><?= htmlspecialchars($row["leave_type"]) ?></td>
                <td><?= htmlspecialchars($row["start_date"]) ?></td>
                <td><?= htmlspecialchars($row["end_date"]) ?></td>
                <td>
                  <?php
                    $class = $row["status"] === "已核准" ? "badge-soft-success" : ($row["status"] === "已退回" ? "badge-soft-danger" : "badge-soft-warning");
                  ?>
                  <span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
