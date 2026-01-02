<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_POST) {
    $pdo->prepare(
        "INSERT INTO tasks (title,user_id) VALUES (?,?)"
    )->execute([$_POST['title'], $_SESSION['user']['id']]);
    header("Location: tasks.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Ajouter tâche</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4 col-md-4">
<h3>Ajouter tâche</h3>
<form method="post">
<input class="form-control mb-3" name="title" placeholder="Tâche" required>
<button class="btn btn-success w-100">Ajouter</button>
</form>
</div>

</body>
</html>
