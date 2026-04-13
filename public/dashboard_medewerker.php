<?php
session_start();

require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'stagecoordinator' && $_SESSION['rol'] !== 'stagedocent') {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Medewerker Dashboard</title>
</head>
<body>
    <h1>Welkom <?= htmlspecialchars($_SESSION['naam']) ?></h1>
    <p>Rol: <?= htmlspecialchars($_SESSION['rol']) ?></p>

    <ul>
        <li><a href="stageaanvragen_overzicht.php">Stageaanvragen bekijken</a></li>
        <li><a href="logout.php">Uitloggen</a></li>
    </ul>
</body>
</html>