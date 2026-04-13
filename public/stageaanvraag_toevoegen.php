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

$database = new Database();
$pdo = $database->connect();
$stageaanvraag = new Stageaanvraag($pdo);

$stmt = $pdo->query("SELECT bedrijf_id, bedrijfsnaam FROM bedrijf");
$bedrijven = $stmt->fetchAll();

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_SESSION['user_id'];
    $bedrijfId = trim($_POST['bedrijf_id'] ?? '');
    $startdatum = trim($_POST['startdatum'] ?? '');
    $einddatum = trim($_POST['einddatum'] ?? '');
    $aantalUren = trim($_POST['aantal_uren'] ?? '');
    $examen = isset($_POST['examen']) ? 1 : 0;
    $motivatie = trim($_POST['motivatie'] ?? '');

    if (empty($bedrijfId) || empty($startdatum) || empty($einddatum) || empty($aantalUren) || empty($motivatie)) {
        $fout = 'Vul alle velden in.';
    } else {
        $gelukt = $stageaanvraag->indienen(
            $studentId,
            $bedrijfId,
            $startdatum,
            $einddatum,
            $aantalUren,
            $examen,
            $motivatie
        );

        if ($gelukt) {
            $succes = 'Stageaanvraag succesvol ingediend.';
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
    <title>Stageaanvraag indienen</title>
</head>
<body>
    <h1>Stageaanvraag indienen</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Bedrijf</label><br>
        <select name="bedrijf_id" required>
            <option value="">-- Kies een bedrijf --</option>
            <?php foreach ($bedrijven as $bedrijf): ?>
                <option value="<?= $bedrijf['bedrijf_id'] ?>">
                    <?= htmlspecialchars($bedrijf['bedrijfsnaam']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Startdatum</label><br>
        <input type="date" name="startdatum" required><br><br>

        <label>Einddatum</label><br>
        <input type="date" name="einddatum" required><br><br>

        <label>Aantal uren</label><br>
        <input type="number" name="aantal_uren" required><br><br>

        <label>Examenstage</label>
        <input type="checkbox" name="examen" value="1"><br><br>

        <label>Motivatie</label><br>
        <textarea name="motivatie" required></textarea><br><br>

        <button type="submit">Indienen</button>
    </form>

    <br>
    <a href="dashboard_student.php">Terug naar dashboard</a>
</body>
</html> 