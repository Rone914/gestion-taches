<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$tasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$done  = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='terminee'")
             ->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h2>Dashboard Admin</h2>

<div class="row text-center">
<div class="col-md-4"><div class="card p-3 shadow"><h3><?= $users ?></h3>Utilisateurs</div></div>
<div class="col-md-4"><div class="card p-3 shadow"><h3><?= $tasks ?></h3>Tâches</div></div>
<div class="col-md-4"><div class="card p-3 shadow"><h3><?= $done ?></h3>Terminées</div></div>
</div>

<a class="btn btn-dark mt-4" href="users.php">Gestion utilisateurs</a>
<a class="btn btn-danger mt-4" href="../auth/logout.php">Déconnexion</a>
</div>

</body>
</html>
