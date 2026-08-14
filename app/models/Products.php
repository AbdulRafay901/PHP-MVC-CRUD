<?php
class Products {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    // Create
    public function create($name, $email, $number) {
        $stmt = $this->db->prepare("INSERT INTO mvc (Name, Email, Number) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $number]);
    }

    // Read
    public function read() {
        $stmt = $this->db->prepare("SELECT * FROM mvc");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($name, $email, $number, $id) {
        $stmt = $this->db->prepare("UPDATE mvc SET Name=?, Email=?, Number=? WHERE id=?");
        $stmt->execute([$name, $email, $number, $id]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM mvc WHERE id=?");
        $stmt->execute([$id]);
    }
}
