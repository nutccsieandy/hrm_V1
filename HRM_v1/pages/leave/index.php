<?php
$basePath = "../../";
$active = "leave";
require_once "../../config/db.php";
include "../../includes/header.php";
include "../../includes/sidebar.php";

$rows = $pdo->query("
  SELECT l.*, e.employee_no, e.name, d.name AS department_name
  FROM leave_requests l
  JOIN employees e ON l.employee_id = e.id
  LEFT JOIN departments d ON e.department_id = d.id
  ORDER BY l.created_at DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h2 class="page-title mb-1">請假管理</h2>
    <div class="text-muted">管理員工請假申請與審核狀態</div>
  </div>
  <a href="create.php" class="btn btn-primary" style="background:#1f4e79;border-color:#1f4e79;">新增請假</a>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>員工</th><th>部門</th><th>假別</th><th>開始</th><th>結束</th><th>原因</th><th>狀態</th><th>操作</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["department_name"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["leave_type"]) ?></td>
            <td><?= htmlspecialchars($row["start_date"]) ?></td>
            <td><?= htmlspecialchars($row["end_date"]) ?></td>
            <td><?= htmlspecialchars($row["reason"] ?? "") ?></td>
            <td>
              <?php
                $class = $row["status"] === "已核准" ? "badge-soft-success" : ($row["status"] === "已退回" ? "badge-soft-danger" : "badge-soft-warning");
              ?>
              <span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span>
            </td>
            <td>
              <a href="update_status.php?id=<?= $row["id"] ?>&status=已核准" class="btn btn-sm btn-outline-success">核准</a>
              <a href="update_status.php?id=<?= $row["id"] ?>&status=已退回" class="btn btn-sm btn-outline-danger">退回</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
