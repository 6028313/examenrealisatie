<?php

class Stageaanvraag
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function indienen($studentId, $bedrijfId, $startdatum, $einddatum, $aantalUren, $examen, $motivatie)
    {
        $sql = "INSERT INTO stageaanvraag 
                (student_id, bedrijf_id, aanvraag_datum, startdatum, einddatum, aantal_uren, examen, motivatie, status)
                VALUES
                (:student_id, :bedrijf_id, CURDATE(), :startdatum, :einddatum, :aantal_uren, :examen, :motivatie, 'ingediend')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':student_id' => $studentId,
            ':bedrijf_id' => $bedrijfId,
            ':startdatum' => $startdatum,
            ':einddatum' => $einddatum,
            ':aantal_uren' => $aantalUren,
            ':examen' => $examen,
            ':motivatie' => $motivatie
        ]);
    }

    public function ophalenVanStudent($studentId)
    {
        $sql = "SELECT sa.*, b.bedrijfsnaam
                FROM stageaanvraag sa
                INNER JOIN bedrijf b ON sa.bedrijf_id = b.bedrijf_id
                WHERE sa.student_id = :student_id
                ORDER BY sa.aanvraag_datum DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    public function ophalenAlle()
{
    $sql = "SELECT sa.*, s.voornaam, s.achternaam, b.bedrijfsnaam
            FROM stageaanvraag sa
            INNER JOIN student s ON sa.student_id = s.student_id
            INNER JOIN bedrijf b ON sa.bedrijf_id = b.bedrijf_id
            ORDER BY sa.aanvraag_datum DESC";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll();
}
}