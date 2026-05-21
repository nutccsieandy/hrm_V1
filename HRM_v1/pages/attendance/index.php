<?php
$basePath = "../../";
$active = "attendance";
require_once "../../config/db.php";
include "../../includes/header.php";
include "../../includes/sidebar.php";

$rows = $pdo->query("
  SELECT a.*, e.employee_no, e.name, d.name AS department_name
  FROM attendance a
  JOIN employees e ON a.employee_id = e.id
  LEFT JOIN departments d ON e.department_id = d.id
  ORDER BY a.work_date DESC, a.id DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h2 class="page-title mb-1">考勤管理</h2>
    <div class="text-muted">查詢上下班、遲到、早退與缺勤紀錄</div>
  </div>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>日期</th><th>員工編號</th><th>姓名</th><th>部門</th><th>上班</th><th>下班</th><th>狀態</th><th>備註</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row["work_date"]) ?></td>
            <td><?= htmlspecialchars($row["employee_no"]) ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["department_name"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["check_in"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["check_out"] ?? "-") ?></td>
            <td>
              <?php
                $class = $row["status"] === "正常" ? "badge-soft-success" : ($row["status"] === "缺勤" ? "badge-soft-danger" : "badge-soft-warning");
              ?>
              <span class="badge <?= $class ?>"><?= htmlspecialchars($row["status"]) ?></span>
            </td>
            <td><?= htmlspecialchars($row["note"] ?? "") ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
