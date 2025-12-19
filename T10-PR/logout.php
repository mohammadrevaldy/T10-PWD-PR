<?php
session_start();

// HAPUS SEMUA SESSION
session_unset();
session_destroy();

// BALIK KE LOGIN
header("Location: loginForm.php");
exit;
