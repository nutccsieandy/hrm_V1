<?php
$basePath = "../../";
$active = "employees";
require_once "../../config/db.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die("找不到員工資料");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("
      UPDATE employees
      SET employee_no=?, name=?, gender=?, email=?, phone=?, department_id=?, position=?, hire_date=?, status=?
      WHERE id=?
    ");
    $stmt->execute([
      $_POST["employee_no"], $_POST["name"], $_POST["gender"], $_POST["email"], $_POST["phone"],
      $_POST["department_id"] ?: null, $_POST["position"], $_POST["hire_date"] ?: null, $_POST["status"], $id
    ]);
    header("Location: index.php");
    exit;
}

include "../../includes/header.php";
include "../../includes/sidebar.php";
?>
<h2 class="page-title mb-4">編輯員工</h2>
<div class="panel">
  <form method="post">
    <?php include "form.php"; ?>
  </form>
</div>
<?php include "../../includes/footer.php"; ?>
