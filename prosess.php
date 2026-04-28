<?php

// connect to database mysl

$db_host = "localhost";
$db_user = "root";
$db_pass ="";
$db_name = "groom_rev";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn){
    echo "error";
} else {
    echo "aman";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nama_mhs1 = trim($_POST['nama_mhs1']);
$nim_mhs1 = trim($_POST['nim_mhs1']);
$nama_mhs2 = trim($_POST['nama_mhs2']);
$nim_mhs2 = trim($_POST['nim_mhs2']);
}



?>