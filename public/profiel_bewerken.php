<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Student.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'student') {
    header('Location: login.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();
$studentClass = new Student($pdo);

$student = $studentClass->ophalenOpId($_SESSION['user_id']);

if (!$student) {
    header('Location: dashboard_student.php');
    exit;
}

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voornaam = trim($_POST['voornaam'] ?? '');
    $achternaam = trim($_POST['achternaam'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $opleiding = trim($_POST['opleiding'] ?? '');

    if (empty($voornaam) || empty($achternaam) || empty($email) || empty($opleiding)) {
        $fout = 'Vul alle velden in.';
    } else {
        $gelukt = $studentClass->updateGegevens(
            $_SESSION['user_id'],
            $voornaam,
            $achternaam,
            $email,
            $opleiding
        );

        if ($gelukt) {
            $_SESSION['naam'] = $voornaam . ' ' . $achternaam;
            $succes = 'Gegevens succesvol bijgewerkt.';
            $student = $studentClass->ophalenOpId($_SESSION['user_id']);
        } else {
            $fout = 'Er is iets misgegaan bij het opslaan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Profiel bewerken</title>
</head>
<body>
    <h1>Profiel bewerken</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Voornaam</label><br>
        <input type="text" name="voornaam" value="<?= htmlspecialchars($student['voornaam']) ?>" required><br><br>

        <label>Achternaam</label><br>
        <input type="text" name="achternaam" value="<?= htmlspecialchars($student['achternaam']) ?>" required><br><br>

        <label>E-mail</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required><br><br>

        <label>Opleiding</label><br>
        <input type="text" name="opleiding" value="<?= htmlspecialchars($student['opleiding']) ?>" required><br><br>

        <button type="submit">Opslaan</button>
    </form>

    <br>
    <a href="dashboard_student.php">Terug naar dashboard</a>
</body>
</html>