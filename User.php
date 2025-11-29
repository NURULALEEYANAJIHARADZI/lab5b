<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getUsers() {
        $sql = "SELECT matric, name, role FROM users";
        return $this->conn->query($sql);
    }
}
?>
