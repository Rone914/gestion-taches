<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

$pdo->prepare(
    "UPDATE tasks 
     SET status = 'terminee' 
     WHERE id = ? AND user_id = ?"
)->execute([$id, $user_id]);

header("Location: tasks.php");
exit;
