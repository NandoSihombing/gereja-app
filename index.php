<?php
session_start();

if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Dashboard Gereja 🙏</h1>

<a href="jemaat/tambah.php">Tambah Jemaat</a><br><br>
<a href="jemaat/tampil.php">Data Jemaat</a><br><br>

<a href="logout.php">Logout</a>