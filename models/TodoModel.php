<?php
require_once(__DIR__ . '/../config.php');

class TodoModel {
    private $conn;

    public function __construct() {
        try {
            $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
            $this->conn = new PDO($dsn, DB_USER, DB_PASSWORD);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    public function getAllTodos($filter = 'all', $search = '') {
        $params = [];
        $query = "SELECT * FROM todo WHERE 1=1";

        if ($filter === 'finished') {
            $query .= " AND is_finished = TRUE";
        } elseif ($filter === 'unfinished') {
            $query .= " AND is_finished = FALSE";
        }

        if (!empty($search)) {
            $query .= " AND (title ILIKE ? OR description ILIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $query .= " ORDER BY sort_order ASC, created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function createTodo($title, $description) {
        try {
            // Validasi unik (case-insensitive)
            $check = $this->conn->prepare("SELECT id FROM todo WHERE LOWER(title) = LOWER(?)");
            $check->execute([$title]);
            if ($check->rowCount() > 0) return false;

            $query = "INSERT INTO todo (title, description, is_finished, sort_order)
                      VALUES (?, ?, FALSE, (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM todo))";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$title, $description]);
        } catch (PDOException $e) {
            error_log("Error creating todo: " . $e->getMessage());
            return false;
        }
    }

    public function updateTodo($id, $title, $description, $is_finished) {
        try {
            $query = "UPDATE todo SET title = ?, description = ?, is_finished = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            // Konversi ke boolean string untuk PostgreSQL
            $boolValue = ($is_finished == 1 || $is_finished === true || $is_finished === 't' || $is_finished === 'true') ? 'true' : 'false';
            return $stmt->execute([$title, $description, $boolValue, $id]);
        } catch (PDOException $e) {
            error_log("Error updating todo: " . $e->getMessage());
            return false;
        }
    }

    public function updateStatus($id, $is_finished) {
        try {
            $query = "UPDATE todo SET is_finished = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            // Konversi ke boolean string untuk PostgreSQL
            $boolValue = ($is_finished == 1 || $is_finished === true || $is_finished === 't' || $is_finished === 'true') ? 'true' : 'false';
            return $stmt->execute([$boolValue, $id]);
        } catch (PDOException $e) {
            error_log("Error updating status: " . $e->getMessage());
            return false;
        }
    }

    public function deleteTodo($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM todo WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error deleting todo: " . $e->getMessage());
            return false;
        }
    }

    public function getTodoById($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM todo WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting todo by id: " . $e->getMessage());
            return null;
        }
    }

    public function updateOrder($id, $order) {
        try {
            $stmt = $this->conn->prepare("UPDATE todo SET sort_order = ? WHERE id = ?");
            return $stmt->execute([$order, $id]);
        } catch (PDOException $e) {
            error_log("Error updating order: " . $e->getMessage());
            return false;
        }
    }
}