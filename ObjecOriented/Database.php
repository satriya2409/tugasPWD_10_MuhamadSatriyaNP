<?php
class Database {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_login");
        if ($this->conn->connect_error) {
            die("Koneksi gagal");
        }
    }
}
