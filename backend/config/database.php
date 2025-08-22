<?php
class Database
{
    private $host = "db"; // nome do serviço no docker-compose
    private $db_name = "gestao";
    private $username = "admin";
    private $password = "admin123";
    // private $host = getenv('DB_HOST') ?: 'db';
    // private $dbname = getenv('DB_NAME') ?: 'gestao';
    // private $user = getenv('DB_USER') ?: 'postgres';
    // private $pass = getenv('DB_PASSWORD') ?: 'password';
    public $conn;

    public function getConnection()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "pgsql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo json_encode(["erro" => "Conexão falhou: " . $exception->getMessage()]);
        }

        return $this->conn;
    }
}
