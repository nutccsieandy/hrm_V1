<?php
session_start();
require_once "config/db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = $pdo->prepare("
      SELECT ea.*, e.name, e.employee_no, e.department_id, d.name AS department_name
      FROM employee_accounts ea
      JOIN employees e ON ea.employee_id = e.id
      LEFT JOIN departments d ON e.department_id = d.id
      WHERE ea.username = ?
    ");
    $stmt->execute([$username]);
    $account = $stmt->fetch();

    if ($account && $password === $account["password"]) {
        $_SESSION["employee_account_id"] = $account["id"];
        $_SESSION["employee_id"] = $account["employee_id"];
        $_SESSION["employee_no"] = $account["employee_no"];
        $_SESSION["employee_name"] = $account["name"];
        $_SESSION["department_name"] = $account["department_name"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "員工帳號或密碼錯誤";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>員工出勤請假系統登入</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-bg d-flex align-items-center justify-content-center">
  <div class="card login-card" style="margin-top:150px;">
    <div class="card-body p-4">
      <h3 class="text-center mb-1" style="color:#1f4e79;font-weight:800;">員工出勤請假系統</h3>
      <p class="text-muted text-center mb-4">Employee Attendance & Leave Portal</p>
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3"><label class="form-label">員工帳號</label><input type="text" name="username" class="form-control" value="E001" required></div>
        <div class="mb-3"><label class="form-label">密碼</label><input type="password" name="password" class="form-control" value="123456" required></div>
        <button class="btn btn-primary w-100" style="background:#1f4e79;border-color:#1f4e79;">登入</button>
      </form>
      <div class="small text-muted mt-3"></div>
    </div>
  </div>
</body>
</html>
