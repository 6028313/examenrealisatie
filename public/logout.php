<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';

$database = new Database();
$pdo = $database->connect();
$auth = new Auth($pdo);

$auth->logout();

header('Location: login.php');
exit;