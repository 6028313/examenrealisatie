<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Student.php';

$database = new Database();
$pdo = $database->connect();

$student = new Student($pdo);

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentNummer = trim($_POST['student_nummer'] ?? '');
    $voornaam = trim($_POST['voornaam'] ?? '');
    $achternaam = trim($_POST['achternaam'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = trim($_POST['wachtwoord'] ?? '');
    $opleiding = trim($_POST['opleiding'] ?? '');

    if (
        empty($studentNummer) ||
        empty($voornaam) ||
        empty($achternaam) ||
        empty($email) ||
        empty($wachtwoord) ||
        empty($opleiding)
    ) {
        $fout = 'Vul alle velden in.';
    } else {
        $gelukt = $student->register(
            $studentNummer,
            $voornaam,
            $achternaam,
            $email,
            $wachtwoord,
            $opleiding
        );

        if ($gelukt) {
            $succes = 'Registratie gelukt. Je kunt nu inloggen.';
        } else {
            $fout = 'Registratie mislukt. E-mail bestaat mogelijk al.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren - StageFlow</title>
</head>
<body>
    <h1>Student registreren</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Studentnummer</label><br>
        <input type="text" name="student_nummer" required><br><br>

        <label>Voornaam</label><br>
        <input type="text" name="voornaam" required><br><br>

        <label>Achternaam</label><br>
        <input type="text" name="achternaam" required><br><br>

        <label>E-mail</label><br>
        <input type="email" name="email" required><br><br>

        <label>Wachtwoord</label><br>
        <input type="password" name="wachtwoord" required><br><br>

        <label>Opleiding</label><br>
        <input type="text" name="opleiding" required><br><br>

        <button type="submit">Registreren</button>
    </form>

    <br>
    <a href="login.php">Terug naar login</a>
</body>
</html>