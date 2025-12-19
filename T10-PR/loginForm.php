<?php
session_start();
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $auth = new Auth();
    $username = $_POST['username'];
    $password = $_POST['password'];

    $login = $auth->login($username, $password);

    if ($login) {
        $_SESSION['username'] = $login['username'];
        $_SESSION['level'] = $login['level'];

        if ($login['level'] == 0) {
            header("Location: index_admin.php"); // Halaman A
        } else {
            header("Location: index_user.php"); // Halaman B
        }

        exit;
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Login</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

        <p>Belum punya akun? <a href="registerForm.php">Register</a></p>
    </form>
</div>