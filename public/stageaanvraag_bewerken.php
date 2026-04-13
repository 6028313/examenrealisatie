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

$aanvraag = $stageaanvraag->ophalenOpId($aanvraagId);

if (
    !$aanvraag ||
    $aanvraag['student_id'] != $_SESSION['user_id'] ||
    !in_array($aanvraag['status'], ['ingediend', 'gecontroleerd'])
) {
    header('Location: mijn_stageaanvragen.php');
    exit;
}

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startdatum = trim($_POST['startdatum'] ?? '');
    $einddatum = trim($_POST['einddatum'] ?? '');
    $aantalUren = trim($_POST['aantal_uren'] ?? '');
    $examen = isset($_POST['examen']) ? 1 : 0;
    $motivatie = trim($_POST['motivatie'] ?? '');

    if (empty($startdatum) || empty($einddatum) || empty($aantalUren) || empty($motivatie)) {
        $fout = 'Vul alle velden in.';
    } else {
        $gelukt = $stageaanvraag->wijzigen(
            $aanvraagId,
            $_SESSION['user_id'],
            $startdatum,
            $einddatum,
            $aantalUren,
            $examen,
            $motivatie
        );

        if ($gelukt) {
            $succes = 'Stageaanvraag succesvol gewijzigd.';
            $aanvraag = $stageaanvraag->ophalenOpId($aanvraagId);
        } else {
            $fout = 'Wijzigen is niet gelukt.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Stageaanvraag bewerken</title>
</head>
<body>
    <h1>Stageaanvraag bewerken</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Startdatum</label><br>
        <input type="date" name="startdatum" value="<?= htmlspecialchars($aanvraag['startdatum']) ?>" required><br><br>

        <label>Einddatum</label><br>
        <input type="date" name="einddatum" value="<?= htmlspecialchars($aanvraag['einddatum']) ?>" required><br><br>

        <label>Aantal uren</label><br>
        <input type="number" name="aantal_uren" value="<?= htmlspecialchars($aanvraag['aantal_uren']) ?>" required><br><br>

        <label>Examenstage</label>
        <input type="checkbox" name="examen" value="1" <?= $aanvraag['examen'] ? 'checked' : '' ?>><br><br>

        <label>Motivatie</label><br>
        <textarea name="motivatie" required><?= htmlspecialchars($aanvraag['motivatie']) ?></textarea><br><br>

        <button type="submit">Opslaan</button>
    </form>

    <br>
    <a href="mijn_stageaanvragen.php">Terug naar overzicht</a>
</body>
</html>