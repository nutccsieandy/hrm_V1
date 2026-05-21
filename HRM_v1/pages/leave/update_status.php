<?php
require_once "../../config/db.php";
$id = (int)($_GET["id"] ?? 0);
$status = $_GET["status"] ?? "待審核";

if (in_array($status, ["待審核", "已核准", "已退回"], true)) {
    $stmt = $pdo->prepare("UPDATE leave_requests SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: index.php");
exit;
?>
