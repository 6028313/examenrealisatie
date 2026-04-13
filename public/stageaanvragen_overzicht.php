<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Stageaanvraag.php';
require_once __DIR__ . '/../includes/auth_check.php';

// Alleen stagecoordinator mag dit zien
if ($_SESSION['rol'] !== 'stagecoordinator') {
    header('Location: login.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();
$stageaanvraag = new Stageaanvraag($pdo);

// haal alle aanvragen op
$aanvragen = $stageaanvraag->ophalenAlle();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Stageaanvragen overzicht</title>
</head>
<body>

<h1>Stageaanvragen overzicht</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Bedrijf</th>
        <th>Startdatum</th>
        <th>Einddatum</th>
        <th>Status</th>
        <th>Accreditatie</th>
        <th>Actie</th>
    </tr>

    <?php foreach ($aanvragen as $aanvraag): ?>
        <tr>
            <td><?= htmlspecialchars($aanvraag['aanvraag_id']) ?></td>
            <td><?= htmlspecialchars($aanvraag['voornaam'] . ' ' . $aanvraag['achternaam']) ?></td>
            <td><?= htmlspecialchars($aanvraag['bedrijfsnaam']) ?></td>
            <td><?= htmlspecialchars($aanvraag['startdatum']) ?></td>
            <td><?= htmlspecialchars($aanvraag['einddatum']) ?></td>
            <td><?= htmlspecialchars($aanvraag['status']) ?></td>

            <td>
                <?= $aanvraag['geaccrediteerd'] ? 'Ja' : 'Nee' ?>

                <?php if (!$aanvraag['geaccrediteerd']): ?>
                    <br>
                    <a href="bedrijf_accrediteren.php?id=<?= $aanvraag['bedrijf_id'] ?>">
                        Accrediteren
                    </a>
                <?php endif; ?>
            </td>

            <td>
                <?php if ($aanvraag['status'] === 'ingediend'): ?>
                    <a href="stageaanvraag_beoordelen.php?id=<?= $aanvraag['aanvraag_id'] ?>&status=goedgekeurd">Goedkeuren</a>
                    |
                    <a href="stageaanvraag_beoordelen.php?id=<?= $aanvraag['aanvraag_id'] ?>&status=afgewezen">Afwijzen</a>

                <?php elseif ($aanvraag['status'] === 'goedgekeurd'): ?>
                    <a href="stage_maken.php?id=<?= $aanvraag['aanvraag_id'] ?>">Stage maken</a>

                <?php else: ?>
                    Klaar
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="dashboard_medewerker.php">Terug</a>

</body>
</html>