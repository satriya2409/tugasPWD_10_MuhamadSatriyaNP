<?php
require_once "Database.php";

class User extends Database {

    public function login($username, $password) {
        $username = $this->conn->real_escape_string($username);
        $password = md5($password);

        $query = "SELECT * FROM users 
                  WHERE username='$username' 
                  AND password='$password'";
        
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }
}
