<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Stage.php';
require_once __DIR__ . '/../classes/Pok.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'stagecoordinator') {
    header('Location: login.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();

$stageClass = new Stage($pdo);
$pokClass = new Pok($pdo);

$stageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stage = $stageClass->ophalenOpId($stageId);

if (!$stage) {
    header('Location: dashboard_medewerker.php');
    exit;
}

$fout = '';
$succes = '';

if ($pokClass->bestaatAl($stageId)) {
    $fout = 'Voor deze stage bestaat al een POK.';
} else {
    $gelukt = $pokClass->aanmaken($stageId);

    if ($gelukt) {
        $succes = 'POK succesvol aangemaakt.';
    } else {
        $fout = 'Er ging iets mis bij het aanmaken van de POK.';
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>POK maken</title>
</head>
<body>
    <h1>POK maken</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <p>Stage ID: <?= htmlspecialchars($stage['stage_id']) ?></p>

    <br>
    <a href="dashboard_medewerker.php">Terug naar dashboard</a>
</body>
</html>