<?php
class AuthSystem {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all users
    public function getUsers() {
        try {
            $stmt = $this->conn->prepare("SELECT id, name, email, role FROM users ORDER BY created_at DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error loading users: " . $e->getMessage());
        }
    }

    // Add a new user
    public function addUser($name, $email, $password, $role) {
        try {
            // Check if email already exists
            $check = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                throw new Exception("Email already exists");
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$name, $email, $hashedPassword, $role]);
        } catch (PDOException $e) {
            throw new Exception("Error adding user: " . $e->getMessage());
        }
    }

    // Delete user
    public function deleteUser($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting user: " . $e->getMessage());
        }
    }

    // Update user
    public function updateUser($id, $name, $email, $role) {
        try {
            $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
            return $stmt->execute([$name, $email, $role, $id]);
        } catch (PDOException $e) {
            throw new Exception("Error updating user: " . $e->getMessage());
        }
    }

    // Get single user by ID (for editing)
    public function getUserById($id) {
        try {
            $stmt = $this->conn->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching user: " . $e->getMessage());
        }
    }
}
?>
