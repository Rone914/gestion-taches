<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: tasks/tasks.php");
    }
    exit;
}

header("Location: auth/login.php");
exit;
