<?php
$basePath = "../";
$active = "leave_records";
$pageTitle = "我的請假紀錄";
require_once "../config/db.php";
require_once "../includes/auth.php";

$employeeId = $_SESSION["employee_id"];
$status = $_GET["status"] ?? "";

$sql = "SELECT * FROM leave_requests WHERE employee_id = ?";
$params = [$employeeId];

if ($status && in_array($status, ["待審核","已核准","已退回"], true)) {
    $sql .= " AND status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div><h2 class="page-title mb-1">我的請假紀錄</h2><div class="text-muted">查詢個人請假申請與審核狀態</div></div>
  <a href="apply.php" class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;"><i class="bi bi-plus-circle me-1"></i> 新增申請</a>
</div>

<div class="portal-card">
  <form method="get" class="row g-2 mb-3">
    <div class="col-md-10"><select name="status" class="form-select"><option value="">全部狀態</option><?php foreach (["待審核","已核准","已退回"] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? "selected" : "" ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">查詢</button></div>
  </form>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>假別</th><th>開始日期</th><th>結束日期</th><th>原因</th><th>審核狀態</th><th>建立時間</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row["leave_type"]) ?></td>
            <td><?= htmlspecialchars($row["start_date"]) ?></td>
            <td><?= htmlspecialchars($row["end_date"]) ?></td>
            <td><?= htmlspecialchars($row["reason"] ?? "") ?></td>
            <td><?php $class = $row["status"] === "已核准" ? "badge-soft-success" : ($row["status"] === "已退回" ? "badge-soft-danger" : "badge-soft-warning"); ?><span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span></td>
            <td><?= htmlspecialchars($row["created_at"]) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($rows) === 0): ?><tr><td colspan="6" class="text-center text-muted py-4">查無請假紀錄</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include "../includes/footer.php"; ?>
