<?php
session_start();
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPFC</title>
    <link rel="icon" href="assets/img/icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="assets/css/datatables.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/all.css">
    <!-- Chosen -->
    <link rel="stylesheet" href="assets/css/bootstrap-chosen.css">

    <!-- ⭐ Custom Header & Footer CSS Kamu -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HEADER BARU -->
<header>
    <div class="judul">
        <img src="assets/img/logo.avif" alt="Logo">
        <h1>Klinik Mode Malam</h1>
    </div>

    <ul class="menu">
        <li><a href="index.php">Home</a></li>

        <?php if($_SESSION['role']=="Dokter"){ ?>
            <li><a href="?page=users">Users</a></li>
            <li><a href="?page=konsultasiadm">Konsultasi</a></li>
            <li><a href="?page=aturan">Basis Aturan</a></li>

        <?php } elseif($_SESSION['role']=="Admin"){ ?>
            <li><a href="?page=users">Users</a></li>
            <li><a href="?page=gejala">Gejala</a></li>
            <li><a href="?page=penyakit">Penyakit</a></li>
            <li><a href="?page=aturan">Basis Aturan</a></li>
            <li><a href="?page=konsultasiadm">Konsultasi</a></li>

        <?php } else { ?>
            <li><a href="?page=konsultasi">Konsultasi</a></li>
        <?php } ?>

        <li><a href="?page=logout">Logout</a></li>
    </ul>
</header>

<!-- HALAMAN -->
<div class="container mt-4 mb-4">
    <?php
        $page   = $_GET['page']   ?? "";
        $action = $_GET['action'] ?? "";

        if ($page=="") {
            include "welcome.php";

        } elseif ($page=="gejala") {
            if ($action=="") include "tampil_gejala.php";
            elseif ($action=="tambah") include "tambah_gejala.php";
            elseif ($action=="update") include "update_gejala.php";
            else include "hapus_gejala.php";

        } elseif ($page=="penyakit") {
            if ($action=="") include "tampil_penyakit.php";
            elseif ($action=="tambah") include "tambah_penyakit.php";
            elseif ($action=="update") include "update_penyakit.php";
            else include "hapus_penyakit.php";

        } elseif ($page=="aturan") {
            if ($action=="") include "tampil_aturan.php";
            elseif ($action=="tambah") include "tambah_aturan.php";
            elseif ($action=="detail") include "detail_aturan.php";
            elseif ($action=="update") include "update_aturan.php";
            elseif ($action=="hapus_gejala") include "hapus_detail_aturan.php";
            else include "hapus_aturan.php";

        } elseif ($page=="konsultasi") {
            if ($action=="") include "tampil_konsultasi.php";
            else include "hasil_konsultasi.php";

        } elseif ($page=="konsultasiadm") {
            if ($action=="") include "tampil_konsultasiadm.php";
            else include "detail_konsultasiadm.php";

        } elseif ($page=="users") {
            if ($action=="") include "tampil_users.php";
            elseif ($action=="tambah") include "tambah_users.php";
            elseif ($action=="update") include "update_users.php";
            else include "hapus_users.php";

        } else {
            include "logout.php";
        }
    ?>
</div>

<!-- FOOTER BARU -->
<footer class="footer">
    <div class="footer-container">

        <div class="footer-col">
            <h2>SPFC</h2>
            <p>Sistem Pakar Flu & Covid dengan metode Forward Chaining dan Certainty Factor.</p>
        </div>

        <div class="footer-col">
            <h3>Menu</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Bantuan</h3>
            <ul>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Sosial Media</h3>
            <div class="social-icons">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-whatsapp"></i>
            </div>
        </div>

    </div>

    <hr>

    <div class="footer-bottom">
        &copy; <?= date('Y'); ?> SPFC – All Rights Reserved
    </div>
</footer>

<!-- JS -->
<script src="assets/js/jquery-3.7.0.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/datatables.min.js"></script>
<script src="assets/js/all.js"></script>
<script src="assets/js/chosen.jquery.min.js"></script>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });

    $(function() {
        $('.chosen').chosen();
    });
</script>

</body>
</html>
