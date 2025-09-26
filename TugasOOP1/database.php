<?php
class Database {
    public $conn;
    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "cafe_db");
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}
?>