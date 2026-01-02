<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

if ($search) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
}

if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Mes tâches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h2 class="mb-3">Mes tâches</h2>

<!-- FILTRE / RECHERCHE -->
<form method="get" class="row mb-3">
<div class="col-md-4">
<input class="form-control" name="search" placeholder="Rechercher une tâche"
       value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-3">
<select class="form-control" name="status">
<option value="">Tous les statuts</option>
<option value="en_cours" <?= $status=='en_cours'?'selected':'' ?>>En cours</option>
<option value="terminee" <?= $status=='terminee'?'selected':'' ?>>Terminée</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">Filtrer</button>
</div>
</form>

<a href="add_task.php" class="btn btn-success mb-3">➕ Ajouter une tâche</a>

<!-- TABLE DES TÂCHES -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Tâche</th>
<th>Statut</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php if (count($tasks) == 0): ?>
<tr>
<td colspan="3" class="text-center text-muted">
Aucune tâche trouvée
</td>
</tr>
<?php endif; ?>

<?php foreach ($tasks as $t): ?>
<tr>
<td><?= htmlspecialchars($t['title']) ?></td>

<td>
<?php if ($t['status'] == 'terminee'): ?>
<span class="badge bg-success">Terminée</span>
<?php else: ?>
<span class="badge bg-warning text-dark">En cours</span>
<?php endif; ?>
</td>

<td>
<a class="btn btn-warning btn-sm"
   href="edit_task.php?id=<?= $t['id'] ?>">✏</a>

<?php if ($t['status'] == 'en_cours'): ?>
<a class="btn btn-success btn-sm"
   href="finish_task.php?id=<?= $t['id'] ?>">✔</a>
<?php endif; ?>

<a class="btn btn-danger btn-sm"
   onclick="return confirm('Supprimer cette tâche ?')"
   href="delete_task.php?id=<?= $t['id'] ?>">❌</a>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

<a href="../auth/logout.php" class="btn btn-seco
