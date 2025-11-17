<?php
$host = "localhost";
$user = "root";
$pass = "mysql";
$db = "jobstreet";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if(!$koneksi){
    die("Fail to connect");
}
