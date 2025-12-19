<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 0) {
    header("Location: loginForm.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Halaman Admin</h2>
    <p class="desc">Halo Admin, <?= $_SESSION['username']; ?>!</p>

    <button onclick="window.location.href='logout.php'">Logout</button>
</div>