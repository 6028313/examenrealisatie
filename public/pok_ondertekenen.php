<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Pok.php';
require_once __DIR__ . '/../includes/auth_check.php';

$pokId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($pokId <= 0) {
    header('Location: dashboard_student.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();
$pokClass = new Pok($pdo);

// rol bepalen
$rol = $_SESSION['rol'];

// uitvoeren
$pokClass->ondertekenen($pokId, $rol);


header('Location: dashboard_student.php');
exit;