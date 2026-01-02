<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare(
    "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    die("Accès interdit");
}

if ($_POST) {
    $pdo->prepare(
        "UPDATE tasks SET title = ? WHERE id = ? AND user_id = ?"
    )->execute([
        $_POST['title'],
        $id,
        $user_id
    ]);

    header("Location: tasks.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Modifier tâche</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 col-md-4 card p-4 shadow">
<h4 class="text-center mb-3">Modifier la tâche</h4>

<form method="post">
<input class="form-control mb-3"
       name="title"
       value="<?= htmlspecialchars($task['title']) ?>"
       required>
<button class="btn btn-warning w-100">Modifier</button>
</form>

<a href="tasks.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
</div>

</body>
</html>
