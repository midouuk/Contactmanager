<?php
class Database {
    private $connection;
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $database = DB_NAME;

    public function connect() {
        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->database);

        if ($this->connection->connect_error) {
            die(json_encode(['success' => false, 'message' => 'Erreur de connexion: ' . $this->connection->connect_error]));
        }

        $this->connection->set_charset('utf8mb4');
        return $this->connection;
    }

    public function getConnection() {
        return $this->connection;
    }
}
?>
