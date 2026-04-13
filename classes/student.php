<?php

class Student
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Registreren van een nieuwe student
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

    // Haalt student op via ID
    public function ophalenOpId($studentId)
    {
        $sql = "SELECT * FROM student WHERE student_id = :student_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetch();
    }

    // Werkt studentgegevens bij
    public function updateGegevens($studentId, $voornaam, $achternaam, $email, $opleiding)
    {
        $sql = "UPDATE student
                SET voornaam = :voornaam,
                    achternaam = :achternaam,
                    email = :email,
                    opleiding = :opleiding
                WHERE student_id = :student_id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':voornaam' => $voornaam,
            ':achternaam' => $achternaam,
            ':email' => $email,
            ':opleiding' => $opleiding,
            ':student_id' => $studentId
        ]);
    }
}