<?php
session_start();
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Demo 使用純文字密碼 admin123；正式系統應改 password_hash/password_verify。
    if ($user && $password === $user["password"]) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>登入 SmartHRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="card shadow-sm" style="width:380px;border-radius:14px;">
    <div class="card-body p-4">
      <h3 class="mb-1 text-center" style="color:#1f4e79;">SmartHRM</h3>
      <p class="text-muted text-center mb-4">智慧人力資源系統登入</p>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">帳號</label>
          <input type="text" name="username" class="form-control" value="admin" required>
        </div>
        <div class="mb-3">
          <label class="form-label">密碼</label>
          <input type="password" name="password" class="form-control" value="admin123" required>
        </div>
        <button class="btn btn-primary w-100" style="background:#1f4e79;border-color:#1f4e79;">登入</button>
      </form>
      <div class="text-muted small mt-3"></div>
    </div>
  </div>
</body>
</html>
