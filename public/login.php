<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Auth.php';

$database = new Database();
$pdo = $database->connect();
$auth = new Auth($pdo);

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = trim($_POST['wachtwoord'] ?? '');

    if (empty($email) || empty($wachtwoord)) {
        $fout = 'Vul alle velden in.';
    } else {
        if ($auth->login($email, $wachtwoord)) {
            if ($_SESSION['rol'] === 'student') {
                header('Location: dashboard_student.php');
                exit;
            }

            if ($_SESSION['rol'] === 'stagecoordinator' || $_SESSION['rol'] === 'stagedocent') {
                header('Location: dashboard_medewerker.php');
                exit;
            }
        } else {
            $fout = 'Onjuiste inloggegevens.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if (!empty($fout)): ?>
        <p style="color:red;"><?= htmlspecialchars($fout) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>E-mail</label><br>
        <input type="email" name="email" required><br><br>

        <label>Wachtwoord</label><br>
        <input type="password" name="wachtwoord" required><br><br>

        <button type="submit">Inloggen</button>
    </form>

    <p><a href="register.php">Registreren als student</a></p>
</body>
</html>