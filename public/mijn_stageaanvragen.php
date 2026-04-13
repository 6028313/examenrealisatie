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

$aanvragen = $stageaanvraag->ophalenVanStudent($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn stageaanvragen</title>
</head>
<body>
    <h1>Mijn stageaanvragen</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Bedrijf</th>
            <th>Startdatum</th>
            <th>Einddatum</th>
            <th>Uren</th>
            <th>Status</th>
            <th>Acties</th>
            <th>Docent</th>
            <th>Praktijkbegeleider</th>
            <th>POK</th>
        </tr>

        <?php foreach ($aanvragen as $aanvraag): ?>
            <tr>
                <td><?= htmlspecialchars($aanvraag['aanvraag_id']) ?></td>
                <td><?= htmlspecialchars($aanvraag['bedrijfsnaam']) ?></td>
                <td><?= htmlspecialchars($aanvraag['startdatum']) ?></td>
                <td><?= htmlspecialchars($aanvraag['einddatum']) ?></td>
                <td><?= htmlspecialchars($aanvraag['aantal_uren']) ?></td>
                <td><?= htmlspecialchars($aanvraag['status']) ?></td>

                <!-- ACTIES -->
                <td>
                    <?php if (in_array($aanvraag['status'], ['ingediend', 'gecontroleerd'])): ?>
                        <a href="stageaanvraag_bewerken.php?id=<?= $aanvraag['aanvraag_id'] ?>">Wijzigen</a>
                        |
                        <a href="stageaanvraag_intrekken.php?id=<?= $aanvraag['aanvraag_id'] ?>" onclick="return confirm('Weet je zeker dat je deze aanvraag wilt intrekken?');">Intrekken</a>
                    <?php else: ?>
                        Niet mogelijk
                    <?php endif; ?>
                </td>

                <!-- DOCENT -->
                <td>
                    <?= htmlspecialchars(
                        ($aanvraag['docent_voornaam'] ?? '') . ' ' . ($aanvraag['docent_achternaam'] ?? '')
                    ) ?>
                </td>

                <!-- BEGELEIDER -->
                <td><?= htmlspecialchars($aanvraag['begeleider_naam'] ?? 'Nog niet gekoppeld') ?></td>

                <!-- POK -->
                <td>
                    <?= htmlspecialchars($aanvraag['pok_status'] ?? 'Geen POK') ?><br>

                    <?php if (!empty($aanvraag['pok_id'])): ?>
                        Student: <?= $aanvraag['ondertekend_student'] ? '✔️' : '❌' ?><br>
                        Docent: <?= $aanvraag['ondertekend_stagedocent'] ? '✔️' : '❌' ?><br>
                        Bedrijf: <?= $aanvraag['ondertekend_bedrijfseigenaar'] ? '✔️' : '❌' ?><br>

                        <?php if ($aanvraag['pok_status'] !== 'definitief'): ?>
                            <a href="pok_ondertekenen.php?id=<?= $aanvraag['pok_id'] ?>">
                                Ondertekenen
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="dashboard_student.php">Terug naar dashboard</a>
</body>
</html>