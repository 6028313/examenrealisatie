<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Stageaanvraag.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'stagecoordinator') {
    header('Location: login.php');
    exit;
}

$aanvraagId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$status = $_GET['status'] ?? '';

$toegestaneStatussen = ['goedgekeurd', 'afgewezen'];

if ($aanvraagId <= 0 || !in_array($status, $toegestaneStatussen)) {
    header('Location: stageaanvragen_overzicht.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();
$stageaanvraag = new Stageaanvraag($pdo);

$stageaanvraag->wijzigStatus($aanvraagId, $status, $_SESSION['user_id']);

header('Location: stageaanvragen_overzicht.php');
exit;