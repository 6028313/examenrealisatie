<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Stage.php';
require_once __DIR__ . '/../classes/Stageaanvraag.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'stagecoordinator') {
    header('Location: login.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();

$stageClass = new Stage($pdo);
$stageaanvraagClass = new Stageaanvraag($pdo);

$aanvraagId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aanvraag = $stageaanvraagClass->ophalenOpId($aanvraagId);

if (!$aanvraag || $aanvraag['status'] !== 'goedgekeurd') {
    header('Location: stageaanvragen_overzicht.php');
    exit;
}

$fout = '';
$succes = '';

// stagedocenten ophalen
$stmtDocenten = $pdo->query("SELECT medewerker_id, voornaam, achternaam 
                             FROM medewerker 
                             WHERE rol = 'stagedocent'");
$docenten = $stmtDocenten->fetchAll();

// praktijkbegeleiders ophalen
$stmtBegeleiders = $pdo->query("SELECT contactpersoon_id, naam FROM contactpersoon WHERE is_praktijkbegeleider = 1");
$begeleiders = $stmtBegeleiders->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $praktijkbegeleiderId = (int)($_POST['praktijkbegeleider_id'] ?? 0);
    $stagedocentId = (int)($_POST['stagedocent_id'] ?? 0);
    $internationaal = isset($_POST['internationaal']) ? 1 : 0;

    if ($praktijkbegeleiderId <= 0 || $stagedocentId <= 0) {
        $fout = 'Kies een praktijkbegeleider en stagedocent.';
    } else {
        $gelukt = $stageClass->aanmaken(
            $aanvraag['aanvraag_id'],
            $praktijkbegeleiderId,
            $stagedocentId,
            $aanvraag['startdatum'],
            $aanvraag['einddatum'],
            $aanvraag['aantal_uren'],
            $aanvraag['examen'],
            $internationaal
        );

        if ($gelukt) {
            $succes = 'Stage succesvol aangemaakt.';
        } else {
            $fout = 'Er ging iets mis bij het aanmaken van de stage.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Stage maken</title>
</head>
<body>
    <h1>Stage maken</h1>

    <p>Aanvraag ID: <?= htmlspecialchars($aanvraag['aanvraag_id']) ?></p>
    <p>Periode: <?= htmlspecialchars($aanvraag['startdatum']) ?> t/m <?= htmlspecialchars($aanvraag['einddatum']) ?></p>
    <p>Aantal uren: <?= htmlspecialchars($aanvraag['aantal_uren']) ?></p>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
        <p style="color:green;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Praktijkbegeleider</label><br>
        <select name="praktijkbegeleider_id" required>
            <option value="">-- Kies praktijkbegeleider --</option>
            <?php foreach ($begeleiders as $begeleider): ?>
                <option value="<?= $begeleider['contactpersoon_id'] ?>">
                    <?= htmlspecialchars($begeleider['naam']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Stagedocent</label><br>
        <select name="stagedocent_id" required>
            <option value="">-- Kies stagedocent --</option>
            <?php foreach ($docenten as $docent): ?>
                <option value="<?= $docent['medewerker_id'] ?>">
                    <?= htmlspecialchars($docent['voornaam'] . ' ' . $docent['achternaam']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Internationale stage</label>
        <input type="checkbox" name="internationaal" value="1"><br><br>

        <button type="submit">Stage aanmaken</button>
    </form>

    <br>
    <a href="stageaanvragen_overzicht.php">Terug naar overzicht</a>
</body>
</html>