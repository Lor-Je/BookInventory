<?php
$conn = mysqli_connect("localhost", "root", "", "librarydb");

if (!$conn) {
    die("connection failed: " . mysqli_connect_error());
}
?>