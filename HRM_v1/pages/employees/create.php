<?php
$basePath = "../../";
$active = "employees";
require_once "../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("
      INSERT INTO employees (employee_no, name, gender, email, phone, department_id, position, hire_date, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
      $_POST["employee_no"], $_POST["name"], $_POST["gender"], $_POST["email"], $_POST["phone"],
      $_POST["department_id"] ?: null, $_POST["position"], $_POST["hire_date"] ?: null, $_POST["status"]
    ]);
    header("Location: index.php");
    exit;
}

$data = [];
include "../../includes/header.php";
include "../../includes/sidebar.php";
?>
<h2 class="page-title mb-4">新增員工</h2>
<div class="panel">
  <form method="post">
    <?php include "form.php"; ?>
  </form>
</div>
<?php include "../../includes/footer.php"; ?>
