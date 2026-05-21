<?php
$basePath = "../../";
$active = "leave";
require_once "../../config/db.php";
$employees = $pdo->query("SELECT id, employee_no, name FROM employees WHERE status='在職' ORDER BY employee_no")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("
      INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, reason, status, reviewer)
      VALUES (?, ?, ?, ?, ?, '待審核', '人資部')
    ");
    $stmt->execute([$_POST["employee_id"], $_POST["leave_type"], $_POST["start_date"], $_POST["end_date"], $_POST["reason"]]);
    header("Location: index.php");
    exit;
}

include "../../includes/header.php";
include "../../includes/sidebar.php";
?>
<h2 class="page-title mb-4">新增請假申請</h2>
<div class="panel">
  <form method="post">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">員工</label>
        <select name="employee_id" class="form-select" required>
          <?php foreach ($employees as $emp): ?>
            <option value="<?= $emp["id"] ?>"><?= htmlspecialchars($emp["employee_no"] . " - " . $emp["name"]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">假別</label>
        <select name="leave_type" class="form-select">
          <?php foreach (["事假","病假","特休","公假","喪假","其他"] as $type): ?>
            <option value="<?= $type ?>"><?= $type ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">開始日期</label>
        <input type="date" name="start_date" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">結束日期</label>
        <input type="date" name="end_date" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">原因</label>
        <textarea name="reason" class="form-control" rows="4"></textarea>
      </div>
    </div>
    <div class="mt-4">
      <button class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;">儲存</button>
      <a href="index.php" class="btn btn-outline-secondary">返回</a>
    </div>
  </form>
</div>
<?php include "../../includes/footer.php"; ?>
