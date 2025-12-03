<?php
include "db_connect.php";

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$mobile   = $_POST['mobile'];
$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (fullname, username, mobile, email, password)
        VALUES ('$fullname', '$username', '$mobile', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: login.html");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
