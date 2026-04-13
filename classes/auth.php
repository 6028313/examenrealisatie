<?php

class Auth
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function login(string $email, string $wachtwoord): bool
    {
        $sqlStudent = "SELECT student_id AS id, voornaam, achternaam, email, wachtwoord, 'student' AS rol
                       FROM student
                       WHERE email = :email
                       LIMIT 1";

        $stmtStudent = $this->pdo->prepare($sqlStudent);
        $stmtStudent->execute([':email' => $email]);
        $student = $stmtStudent->fetch();

        if ($student && password_verify($wachtwoord, $student['wachtwoord'])) {
            $_SESSION['user_id'] = $student['id'];
            $_SESSION['naam'] = $student['voornaam'] . ' ' . $student['achternaam'];
            $_SESSION['rol'] = $student['rol'];
            return true;
        }

        $sqlMedewerker = "SELECT medewerker_id AS id, voornaam, achternaam, email, wachtwoord, rol
                          FROM medewerker
                          WHERE email = :email
                          LIMIT 1";

        $stmtMedewerker = $this->pdo->prepare($sqlMedewerker);
        $stmtMedewerker->execute([':email' => $email]);
        $medewerker = $stmtMedewerker->fetch();

        if ($medewerker && password_verify($wachtwoord, $medewerker['wachtwoord'])) {
            $_SESSION['user_id'] = $medewerker['id'];
            $_SESSION['naam'] = $medewerker['voornaam'] . ' ' . $medewerker['achternaam'];
            $_SESSION['rol'] = $medewerker['rol'];
            return true;
        }

        return false;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }
}