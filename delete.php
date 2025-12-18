<?php
session_start();

if (!isset($_SESSION["admin_email"])) {
    header("Location: login.php");
    exit;
}

require "db.php";

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: dashboard.php");
exit;
?>
