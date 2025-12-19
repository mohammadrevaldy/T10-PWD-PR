<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] != 1) {
    header("Location: loginForm.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Halaman User</h2>
    <p class="desc">Halo, <?= $_SESSION['username']; ?>! Ini halaman User.</p>

    <button onclick="window.location.href='logout.php'">Logout</button>
</div>
