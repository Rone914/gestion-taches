<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Utilisateurs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h2>Utilisateurs</h2>
<a class="btn btn-success mb-3" href="add_user.php">➕ Ajouter</a>

<table class="table table-bordered">
<tr><th>Login</th><th>Rôle</th><th>Action</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['login'] ?></td>
<td><?= $u['role'] ?></td>
<td><a class="btn btn-danger btn-sm" href="delete_user.php?id=<?= $u['id'] ?>">❌</a></td>
</tr>
<?php endforeach; ?>
</table>

<a class="btn btn-secondary" href="dashboard.php">⬅ Retour</a>
</div>

</body>
</html>
