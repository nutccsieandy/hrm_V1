<?php
$basePath = "../";
$active = "attendance_records";
$pageTitle = "我的打卡紀錄";
require_once "../config/db.php";
require_once "../includes/auth.php";

$employeeId = $_SESSION["employee_id"];
$status = $_GET["status"] ?? "";
$date = $_GET["work_date"] ?? "";

$sql = "SELECT * FROM attendance WHERE employee_id = ?";
$params = [$employeeId];

if ($status && in_array($status, ["正常","遲到","早退","缺勤"], true)) {
    $sql .= " AND status = ?";
    $params[] = $status;
}
if ($date) {
    $sql .= " AND work_date = ?";
    $params[] = $date;
}
$sql .= " ORDER BY work_date DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div><h2 class="page-title mb-1">我的打卡紀錄</h2><div class="text-muted">查詢個人上下班與出勤狀態紀錄</div></div>
  <a href="clock.php" class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;"><i class="bi bi-clock me-1"></i> 前往打卡</a>
</div>

<div class="portal-card">
  <form method="get" class="row g-2 mb-3">
    <div class="col-md-5"><input type="date" name="work_date" class="form-control" value="<?= htmlspecialchars($date) ?>"></div>
    <div class="col-md-5"><select name="status" class="form-select"><option value="">全部狀態</option><?php foreach (["正常","遲到","早退","缺勤"] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? "selected" : "" ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">查詢</button></div>
  </form>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>日期</th><th>上班時間</th><th>下班時間</th><th>狀態</th><th>備註</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row["work_date"]) ?></td>
            <td><?= htmlspecialchars($row["check_in"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["check_out"] ?? "-") ?></td>
            <td><?php $class = $row["status"] === "正常" ? "badge-soft-success" : ($row["status"] === "缺勤" ? "badge-soft-danger" : "badge-soft-warning"); ?><span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span></td>
            <td><?= htmlspecialchars($row["note"] ?? "") ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($rows) === 0): ?><tr><td colspan="5" class="text-center text-muted py-4">查無打卡紀錄</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include "../includes/footer.php"; ?>
