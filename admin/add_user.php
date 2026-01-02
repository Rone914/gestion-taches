<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_POST) {
    $pdo->prepare(
        "INSERT INTO users (login,password,role) VALUES (?,?,?)"
    )->execute([
        $_POST['login'],
        sha1($_POST['password']),
        $_POST['role']
    ]);
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Ajouter utilisateur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4 col-md-4">
<h3>Ajouter utilisateur</h3>

<form method="post">
<input class="form-control mb-2" name="login" placeholder="Login" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Mot de passe" required>
<select class="form-control mb-3" name="role">
<option value="user">Utilisateur</option>
<option value="admin">Admin</option>
</select>
<button class="btn btn-success w-100">Ajouter</button>
</form>
</div>

</body>
</html>
