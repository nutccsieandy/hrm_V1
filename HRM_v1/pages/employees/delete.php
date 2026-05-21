<?php
require_once "../../config/db.php";
$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
$stmt->execute([$id]);
header("Location: index.php");
exit;
?>
