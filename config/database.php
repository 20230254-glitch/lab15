<?php
// Database Configuration

class Database
{
    private $host = 'localhost';
    private $db_name = 'lab14_db';
    private $user = 'root';
    private $pass = '';
    private $port = 3306;
    private $conn;

    public function connect()
    {
        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->pass,
                $this->db_name,
                $this->port
            );

            // Set charset to utf8mb4
            if (!$this->conn->set_charset("utf8mb4")) {
                printf("Error loading character set utf8mb4: %s\n", $this->conn->error);
                return false;
            }

            return $this->conn;
        } catch (Exception $e) {
            echo "Connection Error: " . $e->getMessage();
            return false;
        }
    }

    public static function getInstance()
    {
        static $instance = null;
        if ($instance === null) {
            $db = new self();
            $instance = $db->connect();
        }
        return $instance;
    }
}
