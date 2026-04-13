<?php

class Database {

    private $host = '127.0.0.1';
    private $dbname = 'stageflow';
    private $username = 'root';
    private $password = '';
    private $connection = null;

    public function connect() {
        if ($this->connection === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
                $this->connection = new PDO($dsn, $this->username, $this->password);

                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                die("Database connectie mislukt: " . $e->getMessage());
            }
        }

        return $this->connection;
    }
}