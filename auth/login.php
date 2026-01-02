<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login=? AND password=?");
    $stmt->execute([$_POST['login'], sha1($_POST['password'])]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: ../index.php");
        exit;
    }
    $error = "Login ou mot de passe incorrect";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Connexion</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="col-md-4 mx-auto card p-4 shadow">
<h3 class="text-center">Connexion</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post">
<input class="form-control mb-2" name="login" placeholder="Login" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Mot de passe" required>
<button class="btn btn-primary w-100">Se connecter</button>
</form>
</div>
</div>

</body>
</html>
