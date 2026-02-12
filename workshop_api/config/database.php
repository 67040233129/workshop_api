<?php
$host = "localhost";
$user = "it67040233129";
$pass = "W9D9W7Y5";
$db   = "it67040233129";

$conn = new mysqli($host,$user,$pass,$db);

if ($conn->connect_error) {
    die("DB Error");
}

$conn->set_charset("utf8");
?>
