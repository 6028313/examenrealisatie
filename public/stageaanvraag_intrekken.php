<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Stageaanvraag.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'student') {
    header('Location: login.php');
    exit;
}

$aanvraagId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($aanvraagId <= 0) {
    header('Location: mijn_stageaanvragen.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();
$stageaanvraag = new Stageaanvraag($pdo);

$stageaanvraag->intrekken($aanvraagId, $_SESSION['user_id']);

header('Location: mijn_stageaanvragen.php');
exit;