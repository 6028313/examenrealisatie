<?php

class Contactpersoon
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function aanmaken($bedrijfId, $naam, $email, $telefoon, $isEigenaar, $isPraktijkbegeleider)
    {
        $sql = "INSERT INTO contactpersoon
                (bedrijf_id, naam, email, telefoon, is_eigenaar, is_praktijkbegeleider)
                VALUES
                (:bedrijf_id, :naam, :email, :telefoon, :is_eigenaar, :is_praktijkbegeleider)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bedrijf_id' => $bedrijfId,
            ':naam' => $naam,
            ':email' => $email,
            ':telefoon' => $telefoon,
            ':is_eigenaar' => $isEigenaar,
            ':is_praktijkbegeleider' => $isPraktijkbegeleider
        ]);

        return $this->pdo->lastInsertId();
    }
}