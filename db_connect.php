<?php
$username = "redacted";
$password = "redacted";
$servername = "redacted";
$dbname = "redacted";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
