<?php
$basePath = "../";
$active = "clock";
$pageTitle = "上下班打卡";
require_once "../config/db.php";
require_once "../includes/auth.php";

$employeeId = $_SESSION["employee_id"];
$today = date("Y-m-d");
$now = date("H:i:s");
$message = "";
$error = "";

function decideStatus($checkIn) {
    return ($checkIn > "09:00:00") ? "遲到" : "正常";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?");
    $stmt->execute([$employeeId, $today]);
    $row = $stmt->fetch();

    if ($action === "check_in") {
        if ($row && $row["check_in"]) {
            $error = "你今天已經完成上班打卡。";
        } elseif ($row) {
            $status = decideStatus($now);
            $stmt = $pdo->prepare("UPDATE attendance SET check_in = ?, status = ? WHERE id = ?");
            $stmt->execute([$now, $status, $row["id"]]);
            $message = "上班打卡成功。";
        } else {
            $status = decideStatus($now);
            $stmt = $pdo->prepare("INSERT INTO attendance (employee_id, work_date, check_in, status, note) VALUES (?, ?, ?, ?, '')");
            $stmt->execute([$employeeId, $today, $now, $status]);
            $message = "上班打卡成功。";
        }
    }

    if ($action === "check_out") {
        if (!$row) {
            $error = "尚未上班打卡，無法下班打卡。";
        } elseif ($row["check_out"]) {
            $error = "你今天已經完成下班打卡。";
        } else {
            $status = $row["status"];
            if ($now < "18:00:00" && $status === "正常") $status = "早退";
            $stmt = $pdo->prepare("UPDATE attendance SET check_out = ?, status = ? WHERE id = ?");
            $stmt->execute([$now, $status, $row["id"]]);
            $message = "下班打卡成功。";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?");
$stmt->execute([$employeeId, $today]);
$todayAttendance = $stmt->fetch();

include "../includes/header.php";
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="mb-4"><h2 class="page-title mb-1">上下班打卡</h2><div class="text-muted">系統會記錄今日上班與下班時間。</div></div>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="portal-card clock-box mb-4">
      <div class="text-muted mb-2"><?= date("Y-m-d") ?></div>
      <div class="clock-time" id="nowTime">--:--:--</div>
      <div class="text-muted mt-2">目前時間</div>
      <form method="post" class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
        <button name="action" value="check_in" class="btn btn-primary btn-lg" style="background:#1f4e79;border-color:#1f4e79;"><i class="bi bi-box-arrow-in-right me-1"></i> 上班打卡</button>
        <button name="action" value="check_out" class="btn btn-outline-primary btn-lg"><i class="bi bi-box-arrow-right me-1"></i> 下班打卡</button>
      </form>
    </div>

    <div class="portal-card">
      <h5 class="fw-bold mb-3">今日打卡狀態</h5>
      <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
          <tr><th style="width:160px;">員工</th><td><?= htmlspecialchars($_SESSION["employee_no"] . " - " . $_SESSION["employee_name"]) ?></td></tr>
          <tr><th>上班時間</th><td><?= htmlspecialchars($todayAttendance["check_in"] ?? "-") ?></td></tr>
          <tr><th>下班時間</th><td><?= htmlspecialchars($todayAttendance["check_out"] ?? "-") ?></td></tr>
          <tr><th>出勤狀態</th><td>
            <?php if ($todayAttendance): ?>
              <?php $class = $todayAttendance["status"] === "正常" ? "badge-soft-success" : ($todayAttendance["status"] === "缺勤" ? "badge-soft-danger" : "badge-soft-warning"); ?>
              <span class="badge <?= $class ?>"><?= htmlspecialchars($todayAttendance["status"]) ?></span>
            <?php else: ?>
              <span class="badge badge-soft-warning">未打卡</span>
            <?php endif; ?>
          </td></tr>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include "../includes/footer.php"; ?>
