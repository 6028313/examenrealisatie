<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../includes/auth_check.php';

// Alleen stagecoordinator mag dit doen
if ($_SESSION['rol'] !== 'stagecoordinator') {
    header('Location: login.php');
    exit;
}

// ID veilig ophalen
$bedrijfId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Controle: geldig ID?
if ($bedrijfId <= 0) {
    header('Location: stageaanvragen_overzicht.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();

// Bedrijf accrediteren
$sql = "UPDATE bedrijf 
        SET geaccrediteerd = 1 
        WHERE bedrijf_id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $bedrijfId]);

// Terug naar overzicht
header('Location: stageaanvragen_overzicht.php');
exit;