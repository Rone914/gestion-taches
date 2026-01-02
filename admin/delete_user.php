<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_GET['id']]);
header("Location: users.php");
exit;
