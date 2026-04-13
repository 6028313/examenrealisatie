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

    // Ondertekent de POK op basis van de rol
    public function ondertekenen($pokId, $rol)
    {
        $kolom = '';

        if ($rol === 'student') {
            $kolom = 'ondertekend_student';
        } elseif ($rol === 'stagedocent') {
            $kolom = 'ondertekend_stagedocent';
        } elseif ($rol === 'bedrijfseigenaar') {
            $kolom = 'ondertekend_bedrijfseigenaar';
        }

        if (!$kolom) {
            return false;
        }

        $sql = "UPDATE pok SET $kolom = 1 WHERE pok_id = :pok_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pok_id' => $pokId]);

        // Controleer of alle partijen hebben ondertekend
        $checkSql = "SELECT 
                        ondertekend_student, 
                        ondertekend_stagedocent, 
                        ondertekend_bedrijfseigenaar
                     FROM pok
                     WHERE pok_id = :pok_id";
        $stmt = $this->pdo->prepare($checkSql);
        $stmt->execute([':pok_id' => $pokId]);

        $pok = $stmt->fetch();

        if (
            $pok['ondertekend_student'] &&
            $pok['ondertekend_stagedocent'] &&
            $pok['ondertekend_bedrijfseigenaar']
        ) {
            $updateStatus = "UPDATE pok SET status = 'definitief' WHERE pok_id = :pok_id";
            $stmt = $this->pdo->prepare($updateStatus);
            $stmt->execute([':pok_id' => $pokId]);
        }

        return true;
    }
}