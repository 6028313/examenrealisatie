<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Bedrijf.php';
require_once __DIR__ . '/../classes/Contactpersoon.php';
require_once __DIR__ . '/../classes/Stageaanvraag.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SESSION['rol'] !== 'student') {
    header('Location: login.php');
    exit;
}

$database = new Database();
$pdo = $database->connect();

$bedrijfClass = new Bedrijf($pdo);
$contactpersoonClass = new Contactpersoon($pdo);
$stageaanvraagClass = new Stageaanvraag($pdo);

// Bestaande bedrijven + contactpersonen ophalen
$stmt = $pdo->query("
    SELECT 
        b.bedrijf_id,
        b.bedrijfsnaam,
        b.straat,
        b.huisnummer,
        b.postcode,
        b.plaats,
        b.land,
        b.telefoon,
        b.email,
        b.utc_offset,
        c.naam,
        c.email AS contact_email,
        c.telefoon AS contact_telefoon,
        c.is_eigenaar,
        c.is_praktijkbegeleider
    FROM bedrijf b
    LEFT JOIN contactpersoon c ON b.bedrijf_id = c.bedrijf_id
    ORDER BY b.bedrijfsnaam ASC
");
$rows = $stmt->fetchAll();

$bedrijvenData = [];

foreach ($rows as $row) {
    $id = $row['bedrijf_id'];

    if (!isset($bedrijvenData[$id])) {
        $bedrijvenData[$id] = [
            'bedrijf_id' => $row['bedrijf_id'],
            'bedrijfsnaam' => $row['bedrijfsnaam'],
            'straat' => $row['straat'],
            'huisnummer' => $row['huisnummer'],
            'postcode' => $row['postcode'],
            'plaats' => $row['plaats'],
            'land' => $row['land'],
            'telefoon' => $row['telefoon'],
            'email' => $row['email'],
            'utc_offset' => $row['utc_offset'],
            'eigenaar' => [
                'naam' => '',
                'email' => '',
                'telefoon' => ''
            ],
            'begeleider' => [
                'naam' => '',
                'email' => '',
                'telefoon' => ''
            ]
        ];
    }

    if (!empty($row['naam'])) {
        if ((int)$row['is_eigenaar'] === 1) {
            $bedrijvenData[$id]['eigenaar'] = [
                'naam' => $row['naam'],
                'email' => $row['contact_email'],
                'telefoon' => $row['contact_telefoon']
            ];
        }

        if ((int)$row['is_praktijkbegeleider'] === 1) {
            $bedrijvenData[$id]['begeleider'] = [
                'naam' => $row['naam'],
                'email' => $row['contact_email'],
                'telefoon' => $row['contact_telefoon']
            ];
        }
    }
}

$bedrijven = array_values($bedrijvenData);

$fout = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_SESSION['user_id'];

    $bestaandBedrijfId = trim($_POST['bestaand_bedrijf_id'] ?? '');

    // Bedrijf
    $bedrijfsnaam = trim($_POST['bedrijfsnaam'] ?? '');
    $straat = trim($_POST['straat'] ?? '');
    $huisnummer = trim($_POST['huisnummer'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    $plaats = trim($_POST['plaats'] ?? '');
    $land = trim($_POST['land'] ?? '');
    $bedrijfTelefoon = trim($_POST['bedrijf_telefoon'] ?? '');
    $bedrijfEmail = trim($_POST['bedrijf_email'] ?? '');
    $utcOffset = trim($_POST['utc_offset'] ?? '+01:00');

    // Eigenaar
    $eigenaarNaam = trim($_POST['eigenaar_naam'] ?? '');
    $eigenaarEmail = trim($_POST['eigenaar_email'] ?? '');
    $eigenaarTelefoon = trim($_POST['eigenaar_telefoon'] ?? '');

    // Praktijkbegeleider
    $begeleiderNaam = trim($_POST['begeleider_naam'] ?? '');
    $begeleiderEmail = trim($_POST['begeleider_email'] ?? '');
    $begeleiderTelefoon = trim($_POST['begeleider_telefoon'] ?? '');

    // Stageaanvraag
    $startdatum = trim($_POST['startdatum'] ?? '');
    $einddatum = trim($_POST['einddatum'] ?? '');
    $aantalUren = trim($_POST['aantal_uren'] ?? '');
    $examen = isset($_POST['examen']) ? 1 : 0;
    $motivatie = trim($_POST['motivatie'] ?? '');

    if (empty($startdatum) || empty($einddatum) || empty($aantalUren) || empty($motivatie)) {
        $fout = 'Vul alle stageaanvraag velden in.';
    } else {
        try {
            $pdo->beginTransaction();

            if (!empty($bestaandBedrijfId)) {
                $bedrijfId = $bestaandBedrijfId;
            } else {
                if (
                    empty($bedrijfsnaam) || empty($straat) || empty($huisnummer) || empty($postcode) ||
                    empty($plaats) || empty($land) || empty($bedrijfTelefoon) || empty($bedrijfEmail) ||
                    empty($eigenaarNaam) || empty($eigenaarEmail) || empty($eigenaarTelefoon) ||
                    empty($begeleiderNaam) || empty($begeleiderEmail) || empty($begeleiderTelefoon)
                ) {
                    throw new Exception('Vul alle bedrijfs-, eigenaar- en praktijkbegeleidergegevens in of kies een bestaand bedrijf.');
                }

                $bedrijfId = $bedrijfClass->aanmaken(
                    $bedrijfsnaam,
                    $straat,
                    $huisnummer,
                    $postcode,
                    $plaats,
                    $land,
                    $bedrijfTelefoon,
                    $bedrijfEmail,
                    $utcOffset,
                    0
                );

                $contactpersoonClass->aanmaken(
                    $bedrijfId,
                    $eigenaarNaam,
                    $eigenaarEmail,
                    $eigenaarTelefoon,
                    1,
                    0
                );

                $contactpersoonClass->aanmaken(
                    $bedrijfId,
                    $begeleiderNaam,
                    $begeleiderEmail,
                    $begeleiderTelefoon,
                    0,
                    1
                );
            }

            $stageaanvraagClass->indienen(
                $studentId,
                $bedrijfId,
                $startdatum,
                $einddatum,
                $aantalUren,
                $examen,
                $motivatie
            );

            $pdo->commit();
            $succes = 'Stageaanvraag succesvol ingediend.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $fout = $e->getMessage();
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
        <h2>Bedrijfsgegevens</h2>

        <label>Bestaand bedrijf</label><br>
        <select name="bestaand_bedrijf_id" id="bestaand_bedrijf_id">
            <option value="">-- Nieuw bedrijf invoeren --</option>
            <?php foreach ($bedrijven as $bedrijf): ?>
                <option value="<?= $bedrijf['bedrijf_id'] ?>">
                    <?= htmlspecialchars($bedrijf['bedrijfsnaam']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Bedrijfsnaam</label><br>
        <input type="text" name="bedrijfsnaam" id="bedrijfsnaam"><br><br>

        <label>Straat</label><br>
        <input type="text" name="straat" id="straat"><br><br>

        <label>Huisnummer</label><br>
        <input type="text" name="huisnummer" id="huisnummer"><br><br>

        <label>Postcode</label><br>
        <input type="text" name="postcode" id="postcode"><br><br>

        <label>Plaats</label><br>
        <input type="text" name="plaats" id="plaats"><br><br>

        <label>Land</label><br>
        <input type="text" name="land" id="land"><br><br>

        <label>Telefoon</label><br>
        <input type="text" name="bedrijf_telefoon" id="bedrijf_telefoon"><br><br>

        <label>E-mail</label><br>
        <input type="email" name="bedrijf_email" id="bedrijf_email"><br><br>

        <label>UTC Offset</label><br>
        <input type="text" name="utc_offset" id="utc_offset" value="+01:00"><br><br>

        <h2>Bedrijfseigenaar</h2>

        <label>Naam</label><br>
        <input type="text" name="eigenaar_naam" id="eigenaar_naam"><br><br>

        <label>E-mail</label><br>
        <input type="email" name="eigenaar_email" id="eigenaar_email"><br><br>

        <label>Telefoon</label><br>
        <input type="text" name="eigenaar_telefoon" id="eigenaar_telefoon"><br><br>

        <h2>Praktijkbegeleider</h2>

        <label>Naam</label><br>
        <input type="text" name="begeleider_naam" id="begeleider_naam"><br><br>

        <label>E-mail</label><br>
        <input type="email" name="begeleider_email" id="begeleider_email"><br><br>

        <label>Telefoon</label><br>
        <input type="text" name="begeleider_telefoon" id="begeleider_telefoon"><br><br>

        <h2>Stageaanvraag</h2>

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

        <button type="submit">Stageaanvraag indienen</button>
    </form>

    <br>
    <a href="dashboard_student.php">Terug naar dashboard</a>

    <script>
        const bedrijven = <?= json_encode($bedrijven, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const selectBedrijf = document.getElementById('bestaand_bedrijf_id');

        function vulBedrijfGegevensIn(bedrijfId) {
            const bedrijf = bedrijven.find(item => String(item.bedrijf_id) === String(bedrijfId));

            if (!bedrijf) {
                document.getElementById('bedrijfsnaam').value = '';
                document.getElementById('straat').value = '';
                document.getElementById('huisnummer').value = '';
                document.getElementById('postcode').value = '';
                document.getElementById('plaats').value = '';
                document.getElementById('land').value = '';
                document.getElementById('bedrijf_telefoon').value = '';
                document.getElementById('bedrijf_email').value = '';
                document.getElementById('utc_offset').value = '+01:00';

                document.getElementById('eigenaar_naam').value = '';
                document.getElementById('eigenaar_email').value = '';
                document.getElementById('eigenaar_telefoon').value = '';

                document.getElementById('begeleider_naam').value = '';
                document.getElementById('begeleider_email').value = '';
                document.getElementById('begeleider_telefoon').value = '';
                return;
            }

            document.getElementById('bedrijfsnaam').value = bedrijf.bedrijfsnaam || '';
            document.getElementById('straat').value = bedrijf.straat || '';
            document.getElementById('huisnummer').value = bedrijf.huisnummer || '';
            document.getElementById('postcode').value = bedrijf.postcode || '';
            document.getElementById('plaats').value = bedrijf.plaats || '';
            document.getElementById('land').value = bedrijf.land || '';
            document.getElementById('bedrijf_telefoon').value = bedrijf.telefoon || '';
            document.getElementById('bedrijf_email').value = bedrijf.email || '';
            document.getElementById('utc_offset').value = bedrijf.utc_offset || '+01:00';

            document.getElementById('eigenaar_naam').value = bedrijf.eigenaar ? (bedrijf.eigenaar.naam || '') : '';
            document.getElementById('eigenaar_email').value = bedrijf.eigenaar ? (bedrijf.eigenaar.email || '') : '';
            document.getElementById('eigenaar_telefoon').value = bedrijf.eigenaar ? (bedrijf.eigenaar.telefoon || '') : '';

            document.getElementById('begeleider_naam').value = bedrijf.begeleider ? (bedrijf.begeleider.naam || '') : '';
            document.getElementById('begeleider_email').value = bedrijf.begeleider ? (bedrijf.begeleider.email || '') : '';
            document.getElementById('begeleider_telefoon').value = bedrijf.begeleider ? (bedrijf.begeleider.telefoon || '') : '';
        }

        selectBedrijf.addEventListener('change', function () {
            vulBedrijfGegevensIn(this.value);
        });
    </script>
</body>
</html>