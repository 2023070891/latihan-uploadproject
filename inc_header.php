<?php
include_once("inc/inc_koneksi.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>JobStreet.</title>

        <!-- Bootstrap CSS (CDN) -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

        <!-- custom stylesheet (keep after Bootstrap so it can override) -->
        <link rel="stylesheet" href="/Akhir%20tugas/css/style.css"> <!-- gunakan path absolut -->

        <style>
            /* fallback / helper styles for admin table */
            .admin-container { padding: 24px; }
            table.table { width: 100%; border-collapse: collapse; }
            table.table th, table.table td { vertical-align: middle; }
            .page-footer-spacer { margin-top: 40px; }
        </style>
    </head>

<body>
    <nav>
        <div class="wrapper">
            <div class="logo"><a href='index.php'>JobStreet.</a></div>
            <div class="menu">
                <ul>
                    <!-- Home now links back to the homepage (index.php) -->
                    <li><a href="index.php">Home</a></li>
                    <li><a href="halaman_input.php">Job search</a></li>
                    <li><a href="#founder">Founder</a></li>
                    <li><a href="#partners">Partners</a></li>
                    <li><a href="#moreinfo">More info</a></li>
                    <?php
                    if (isset($_SESSION['username']) && $_SESSION['username'] != '') {
                        $safeName = htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username']);
                        
                        echo "<li><a href=\"logout.php\" class=\"tbl-biru\">Logout</a></li>";
                    } else {
                        // changed Sign Up to Login as requested
                        echo "<li><a href=\"login.php\" class=\"tbl-biru\">Login</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="wrapper"></div>