<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iforum";
$conn = mysqli_connect("localhost", "root", "", "iforum");

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL! Please contact the admin.";
    return;
}
