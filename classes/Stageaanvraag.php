<?php

class Stageaanvraag
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Slaat een nieuwe stageaanvraag op in de database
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

    // Haalt alle stageaanvragen op van één student
    public function ophalenVanStudent($studentId)
    {
        $sql = "SELECT 
                    sa.*,
                    b.bedrijfsnaam,
                    m.voornaam AS docent_voornaam,
                    m.achternaam AS docent_achternaam,
                    cp.naam AS begeleider_naam,
                    p.pok_id,
                    p.status AS pok_status,
                    p.ondertekend_student,
                    p.ondertekend_stagedocent,
                    p.ondertekend_bedrijfseigenaar
                FROM stageaanvraag sa
                INNER JOIN bedrijf b ON sa.bedrijf_id = b.bedrijf_id
                LEFT JOIN stage st ON sa.aanvraag_id = st.aanvraag_id
                LEFT JOIN medewerker m ON st.stagedocent_id = m.medewerker_id
                LEFT JOIN contactpersoon cp ON st.praktijkbegeleider_id = cp.contactpersoon_id
                LEFT JOIN pok p ON st.stage_id = p.stage_id
                WHERE sa.student_id = :student_id
                ORDER BY sa.aanvraag_datum DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    // Haalt alle stageaanvragen op (voor medewerker overzicht)
    public function ophalenAlle()
    {
        $sql = "SELECT 
                    sa.*, 
                    s.voornaam, 
                    s.achternaam, 
                    b.bedrijfsnaam, 
                    b.geaccrediteerd,
                    b.bedrijf_id
                FROM stageaanvraag sa
                INNER JOIN student s ON sa.student_id = s.student_id
                INNER JOIN bedrijf b ON sa.bedrijf_id = b.bedrijf_id
                ORDER BY sa.aanvraag_datum DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Wijzigt de status van een stageaanvraag en slaat controlegegevens op
    public function wijzigStatus($aanvraagId, $status, $medewerkerId)
    {
        $sql = "UPDATE stageaanvraag
                SET status = :status,
                    gecontroleerd_door_medewerker_id = :medewerker_id,
                    controle_datum = CURDATE()
                WHERE aanvraag_id = :aanvraag_id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':medewerker_id' => $medewerkerId,
            ':aanvraag_id' => $aanvraagId
        ]);
    }

    // Haalt één specifieke stageaanvraag op
    public function ophalenOpId($aanvraagId)
    {
        $sql = "SELECT *
                FROM stageaanvraag
                WHERE aanvraag_id = :aanvraag_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':aanvraag_id' => $aanvraagId]);

        return $stmt->fetch();
    }

    // Trekt een stageaanvraag in als deze nog niet definitief is goedgekeurd
    public function intrekken($aanvraagId, $studentId)
    {
        $sql = "UPDATE stageaanvraag
                SET status = 'ingetrokken'
                WHERE aanvraag_id = :aanvraag_id
                  AND student_id = :student_id
                  AND status IN ('ingediend', 'gecontroleerd')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':aanvraag_id' => $aanvraagId,
            ':student_id' => $studentId
        ]);
    }

    // Werkt een stageaanvraag bij zolang deze nog niet definitief is goedgekeurd
    public function wijzigen($aanvraagId, $studentId, $startdatum, $einddatum, $aantalUren, $examen, $motivatie)
    {
        $sql = "UPDATE stageaanvraag
                SET startdatum = :startdatum,
                    einddatum = :einddatum,
                    aantal_uren = :aantal_uren,
                    examen = :examen,
                    motivatie = :motivatie
                WHERE aanvraag_id = :aanvraag_id
                  AND student_id = :student_id
                  AND status IN ('ingediend', 'gecontroleerd')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':startdatum' => $startdatum,
            ':einddatum' => $einddatum,
            ':aantal_uren' => $aantalUren,
            ':examen' => $examen,
            ':motivatie' => $motivatie,
            ':aanvraag_id' => $aanvraagId,
            ':student_id' => $studentId
        ]);
    }
}