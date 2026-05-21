<?php
$basePath = "../../";
$active = "departments";
require_once "../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
    $stmt->execute([$_POST["name"], $_POST["description"]]);
    header("Location: index.php");
    exit;
}

include "../../includes/header.php";
include "../../includes/sidebar.php";

$rows = $pdo->query("SELECT d.*, COUNT(e.id) AS employee_count FROM departments d LEFT JOIN employees e ON d.id = e.department_id GROUP BY d.id ORDER BY d.id")->fetchAll();
?>

<h2 class="page-title mb-4">部門管理</h2>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="panel">
      <h5 class="panel-title">新增部門</h5>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">部門名稱</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">說明</label>
          <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;">新增</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="panel">
      <h5 class="panel-title">部門列表</h5>
      <table class="table table-hover align-middle">
        <thead><tr><th>部門</th><th>說明</th><th class="text-end">人數</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row["name"]) ?></td>
              <td><?= htmlspecialchars($row["description"] ?? "") ?></td>
              <td class="text-end fw-bold"><?= $row["employee_count"] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
