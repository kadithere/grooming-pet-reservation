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







?>