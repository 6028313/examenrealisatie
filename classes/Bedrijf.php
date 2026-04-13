<?php

class Bedrijf
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function aanmaken($bedrijfsnaam, $straat, $huisnummer, $postcode, $plaats, $land, $telefoon, $email, $utcOffset, $geaccrediteerd = 0)
    {
        $sql = "INSERT INTO bedrijf
                (bedrijfsnaam, straat, huisnummer, postcode, plaats, land, telefoon, email, utc_offset, geaccrediteerd)
                VALUES
                (:bedrijfsnaam, :straat, :huisnummer, :postcode, :plaats, :land, :telefoon, :email, :utc_offset, :geaccrediteerd)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bedrijfsnaam' => $bedrijfsnaam,
            ':straat' => $straat,
            ':huisnummer' => $huisnummer,
            ':postcode' => $postcode,
            ':plaats' => $plaats,
            ':land' => $land,
            ':telefoon' => $telefoon,
            ':email' => $email,
            ':utc_offset' => $utcOffset,
            ':geaccrediteerd' => $geaccrediteerd
        ]);

        return $this->pdo->lastInsertId();
    }
}