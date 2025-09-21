<?php
$conn = new mysqli("localhost", "root", "", "hotel_booking");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$gender = $_POST['gender'];
$phone_no = $_POST['Phone_No'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, gender, phone_no, email, password)
        VALUES ('$name', '$gender', '$phone_no', '$email', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registered successfully!'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Error: $conn->error'); window.history.back();</script>";
}

$conn->close();
?>
