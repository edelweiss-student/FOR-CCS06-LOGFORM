<?php

$server = "localhost";
$userid = "root";
$pwd = "";
$dbname = "ellie";

$conn = mysqli_connect($server, $userid, $pwd, $dbname);

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
