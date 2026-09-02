<?php
class Database {
    private $conn;

    public function getConnection() {
        $this->conn = null;

        $host     = getenv('DB_HOST') ?: 'localhost';
        $db_name  = getenv('DB_NAME') ?: 'miapp_db';
        $username = getenv('DB_USER') ?: 'miapp';
        $password = getenv('DB_PASS') ?: '123';

        try {
            $this->conn = new PDO(
                "mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8mb4",
                $username,
                $password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
            exit;
        }

        return $this->conn;
    }
}