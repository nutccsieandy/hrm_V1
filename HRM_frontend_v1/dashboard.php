<?php
$basePath = "";
$active = "dashboard";
$pageTitle = "員工首頁";
require_once "config/db.php";
require_once "includes/auth.php";

$employeeId = $_SESSION["employee_id"];
$today = date("Y-m-d");

$stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?");
$stmt->execute([$employeeId, $today]);
$todayAttendance = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM leave_requests WHERE employee_id = ? AND status = '待審核'");
$stmt->execute([$employeeId]);
$pendingLeave = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT * FROM leave_requests WHERE employee_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$employeeId]);
$recentLeaves = $stmt->fetchAll();

include "includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h2 class="page-title mb-1">員工首頁</h2>
    <div class="text-muted"><?= htmlspecialchars($_SESSION["employee_no"]) ?>｜<?= htmlspecialchars($_SESSION["employee_name"]) ?>｜<?= htmlspecialchars($_SESSION["department_name"] ?? "未設定部門") ?></div>
  </div>
  <a href="attendance/clock.php" class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;"><i class="bi bi-clock me-1"></i> 前往打卡</a>
</div>

<section class="row g-3 mb-4">
  <div class="col-lg-3 col-md-6"><div class="portal-card stat-card"><div class="stat-label">今日狀態</div><div class="stat-value" style="font-size:24px;"><?= $todayAttendance ? htmlspecialchars($todayAttendance["status"]) : "未打卡" ?></div><small class="text-muted">今日出勤狀態</small></div></div>
  <div class="col-lg-3 col-md-6"><div class="portal-card stat-card"><div class="stat-label">上班時間</div><div class="stat-value" style="font-size:24px;"><?= htmlspecialchars($todayAttendance["check_in"] ?? "-") ?></div><small class="text-muted">今日上班打卡</small></div></div>
  <div class="col-lg-3 col-md-6"><div class="portal-card stat-card"><div class="stat-label">下班時間</div><div class="stat-value" style="font-size:24px;"><?= htmlspecialchars($todayAttendance["check_out"] ?? "-") ?></div><small class="text-muted">今日下班打卡</small></div></div>
  <div class="col-lg-3 col-md-6"><div class="portal-card stat-card"><div class="stat-label">待審核請假</div><div class="stat-value"><?= $pendingLeave ?></div><small class="text-muted">等待審核中</small></div></div>
</section>

<section class="row g-4 mb-4">
  <div class="col-md-6"><a href="attendance/clock.php" class="text-decoration-none text-dark"><div class="portal-card action-card"><div class="action-icon"><i class="bi bi-clock-history"></i></div><h5 class="fw-bold">上下班打卡</h5><p class="text-muted mb-0">員工可進行上班打卡與下班打卡，系統會自動記錄日期與時間。</p></div></a></div>
  <div class="col-md-6"><a href="leave/apply.php" class="text-decoration-none text-dark"><div class="portal-card action-card"><div class="action-icon"><i class="bi bi-calendar-plus"></i></div><h5 class="fw-bold">請假申請</h5><p class="text-muted mb-0">填寫假別、日期與請假原因，送出後等待後台審核。</p></div></a></div>
</section>

<section class="portal-card">
  <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2"></i>近期請假紀錄</h5><a href="leave/records.php" class="btn btn-outline-secondary btn-sm">全部查看</a></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>假別</th><th>開始日期</th><th>結束日期</th><th>原因</th><th>狀態</th></tr></thead>
      <tbody>
        <?php foreach ($recentLeaves as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row["leave_type"]) ?></td>
            <td><?= htmlspecialchars($row["start_date"]) ?></td>
            <td><?= htmlspecialchars($row["end_date"]) ?></td>
            <td><?= htmlspecialchars($row["reason"] ?? "") ?></td>
            <td><?php $class = $row["status"] === "已核准" ? "badge-soft-success" : ($row["status"] === "已退回" ? "badge-soft-danger" : "badge-soft-warning"); ?><span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($recentLeaves) === 0): ?><tr><td colspan="5" class="text-center text-muted py-4">目前沒有請假紀錄</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include "includes/footer.php"; ?>
