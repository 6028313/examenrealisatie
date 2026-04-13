<?php

class Student
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function register($studentNummer, $voornaam, $achternaam, $email, $wachtwoord, $opleiding)
    {
        $checkSql = "SELECT student_id FROM student WHERE email = :email LIMIT 1";
        $checkStmt = $this->pdo->prepare($checkSql);
        $checkStmt->execute([':email' => $email]);

        if ($checkStmt->fetch()) {
            return false;
        }

        $hashedPassword = password_hash($wachtwoord, PASSWORD_DEFAULT);

        $sql = "INSERT INTO student (student_nummer, voornaam, achternaam, email, wachtwoord, opleiding)
                VALUES (:student_nummer, :voornaam, :achternaam, :email, :wachtwoord, :opleiding)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':student_nummer' => $studentNummer,
            ':voornaam' => $voornaam,
            ':achternaam' => $achternaam,
            ':email' => $email,
            ':wachtwoord' => $hashedPassword,
            ':opleiding' => $opleiding
        ]);
    }
}