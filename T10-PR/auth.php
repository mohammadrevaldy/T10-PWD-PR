<?php
require_once "database.php";

class Auth extends Database {

    // 🔹 REGISTER
    public function register($username, $password, $level = 'user')
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password, level)
                VALUES ('$username', '$hash', '$level')";

        return $this->conn->query($sql);
    }

    // 🔹 LOGIN
    public function login($username, $password)
    {
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $this->conn->query($sql);

        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }

        return false;
    }
}
