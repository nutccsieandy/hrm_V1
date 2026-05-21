<?php
$basePath = "../../";
$active = "employees";
require_once "../../config/db.php";
include "../../includes/header.php";
include "../../includes/sidebar.php";

$keyword = trim($_GET["keyword"] ?? "");
$sql = "
  SELECT e.*, d.name AS department_name
  FROM employees e
  LEFT JOIN departments d ON e.department_id = d.id
  WHERE e.employee_no LIKE ? OR e.name LIKE ? OR d.name LIKE ?
  ORDER BY e.id DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$keyword%", "%$keyword%", "%$keyword%"]);
$employees = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h2 class="page-title mb-1">員工資料管理</h2>
    <div class="text-muted">管理員工基本資料、部門、職稱與在職狀態</div>
  </div>
  <a href="create.php" class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;">新增員工</a>
</div>

<div class="panel">
  <form class="row g-2 mb-3" method="get">
    <div class="col-md-10">
      <input type="text" name="keyword" class="form-control" placeholder="搜尋員工編號、姓名或部門" value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-md-2 d-grid">
      <button class="btn btn-outline-primary">查詢</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>員工編號</th><th>姓名</th><th>部門</th><th>職稱</th><th>Email</th><th>到職日</th><th>狀態</th><th>操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($employees as $emp): ?>
          <tr>
            <td><?= htmlspecialchars($emp["employee_no"]) ?></td>
            <td><?= htmlspecialchars($emp["name"]) ?></td>
            <td><?= htmlspecialchars($emp["department_name"] ?? "-") ?></td>
            <td><?= htmlspecialchars($emp["position"] ?? "-") ?></td>
            <td><?= htmlspecialchars($emp["email"] ?? "-") ?></td>
            <td><?= htmlspecialchars($emp["hire_date"] ?? "-") ?></td>
            <td><span class="badge badge-soft-success"><?= htmlspecialchars($emp["status"]) ?></span></td>
            <td>
              <a href="edit.php?id=<?= $emp["id"] ?>" class="btn btn-sm btn-outline-primary">編輯</a>
              <a href="delete.php?id=<?= $emp["id"] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('確定刪除？')">刪除</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
