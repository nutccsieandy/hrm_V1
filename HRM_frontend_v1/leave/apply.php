<?php
$basePath = "../";
$active = "leave_apply";
$pageTitle = "申請請假";
require_once "../config/db.php";
require_once "../includes/auth.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employeeId = $_SESSION["employee_id"];
    $leaveType = $_POST["leave_type"] ?? "";
    $startDate = $_POST["start_date"] ?? "";
    $endDate = $_POST["end_date"] ?? "";
    $reason = trim($_POST["reason"] ?? "");

    if (!$leaveType || !$startDate || !$endDate) {
        $error = "請填寫假別、開始日期與結束日期。";
    } elseif ($endDate < $startDate) {
        $error = "結束日期不可早於開始日期。";
    } else {
        $stmt = $pdo->prepare("INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, reason, status, reviewer) VALUES (?, ?, ?, ?, ?, '待審核', '人資部')");
        $stmt->execute([$employeeId, $leaveType, $startDate, $endDate, $reason]);
        $success = "請假申請已送出，請等待後台審核。";
    }
}
include "../includes/header.php";
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="mb-4"><h2 class="page-title mb-1">請假申請</h2><div class="text-muted">填寫請假資訊，送出後由後台人資或主管審核。</div></div>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="portal-card">
      <form method="post">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">申請人</label><input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION["employee_no"] . ' - ' . $_SESSION["employee_name"]) ?>" disabled></div>
          <div class="col-md-6"><label class="form-label">部門</label><input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION["department_name"] ?? '未設定部門') ?>" disabled></div>
          <div class="col-md-6"><label class="form-label">假別</label><select name="leave_type" class="form-select" required><option value="">請選擇</option><?php foreach (["事假","病假","特休","公假","喪假","其他"] as $type): ?><option value="<?= $type ?>"><?= $type ?></option><?php endforeach; ?></select></div>
          <div class="col-md-6"><label class="form-label">請假天數</label><input type="text" id="leaveDays" class="form-control" value="0" disabled></div>
          <div class="col-md-6"><label class="form-label">開始日期</label><input type="date" name="start_date" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">結束日期</label><input type="date" name="end_date" class="form-control" required></div>
          <div class="col-12"><label class="form-label">請假原因</label><textarea name="reason" class="form-control" rows="5" placeholder="請簡要說明請假原因"></textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;"><i class="bi bi-send me-1"></i> 送出申請</button><a href="records.php" class="btn btn-outline-secondary">查看紀錄</a></div>
      </form>
    </div>
  </div>
</div>
<?php include "../includes/footer.php"; ?>
