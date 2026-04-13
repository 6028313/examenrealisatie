<?php

class Stage
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Maakt een nieuwe stage aan op basis van een goedgekeurde aanvraag
    public function aanmaken($aanvraagId, $praktijkbegeleiderId, $stagedocentId, $startdatum, $einddatum, $aantalUren, $examen, $internationaal)
    {
        $sql = "INSERT INTO stage 
                (aanvraag_id, praktijkbegeleider_id, stagedocent_id, startdatum, einddatum, aantal_uren, examen, internationaal, status)
                VALUES
                (:aanvraag_id, :praktijkbegeleider_id, :stagedocent_id, :startdatum, :einddatum, :aantal_uren, :examen, :internationaal, 'actief')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':aanvraag_id' => $aanvraagId,
            ':praktijkbegeleider_id' => $praktijkbegeleiderId,
            ':stagedocent_id' => $stagedocentId,
            ':startdatum' => $startdatum,
            ':einddatum' => $einddatum,
            ':aantal_uren' => $aantalUren,
            ':examen' => $examen,
            ':internationaal' => $internationaal
        ]);
    }

    // Haalt alle stages op
public function ophalenAlle()
{
    $sql = "SELECT st.*, sa.student_id, b.bedrijfsnaam
            FROM stage st
            INNER JOIN stageaanvraag sa ON st.aanvraag_id = sa.aanvraag_id
            INNER JOIN bedrijf b ON sa.bedrijf_id = b.bedrijf_id
            ORDER BY st.stage_id DESC";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll();
}

// Haalt een stage op via id
public function ophalenOpId($stageId)
{
    $sql = "SELECT * FROM stage WHERE stage_id = :stage_id LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':stage_id' => $stageId]);

    return $stmt->fetch();
}
}