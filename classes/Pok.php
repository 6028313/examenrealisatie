<?php

class Pok
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Maakt een nieuwe POK aan voor een stage
    public function aanmaken($stageId)
    {
        $sql = "INSERT INTO pok 
                (stage_id, datum_opgesteld, status, ondertekend_student, ondertekend_stagedocent, ondertekend_bedrijfseigenaar)
                VALUES
                (:stage_id, CURDATE(), 'concept', 0, 0, 0)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':stage_id' => $stageId
        ]);
    }

    // Controleert of er al een POK bestaat voor deze stage
    public function bestaatAl($stageId)
    {
        $sql = "SELECT pok_id FROM pok WHERE stage_id = :stage_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':stage_id' => $stageId]);

        return $stmt->fetch() ? true : false;
    }

    // Haalt een POK op via stage_id
    public function ophalenOpStageId($stageId)
    {
        $sql = "SELECT * FROM pok WHERE stage_id = :stage_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':stage_id' => $stageId]);

        return $stmt->fetch();
    }
}