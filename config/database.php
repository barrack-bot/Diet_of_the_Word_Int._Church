<?php
class Database {
    private $host = 'sql301.byetcluster.com';
    private $db_name = 'if0_39482155_dietchurch';
    private $username = 'if0_39482155';
    private $password = 'axAWXJ1Sjd'; // Provided InfinityFree password
    public $conn;

    // Get the database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8mb4");
        } catch(PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            throw $exception;
        }

        return $this->conn;
    }
}

// For backward compatibility
$database = new Database();
try {
    $conn = $database->getConnection();
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
