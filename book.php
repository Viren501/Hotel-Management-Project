<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "hotel_booking");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$hotel = $_POST['hotel'];
$check_in = $_POST['check-in'];
$check_out = $_POST['check-out'];
$guests = $_POST['guests'];
$room_type = $_POST['room-type'];
$special_requests = $_POST['special-requests'];

$sql = "INSERT INTO bookings (user_id, hotel, check_in, check_out, guests, room_type, special_requests)
        VALUES ('$user_id', '$hotel', '$check_in', '$check_out', '$guests', '$room_type', '$special_requests')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking successful!'); window.location.href='index.html';</script>";
} else {
    echo "<script>alert('Booking failed: " . $conn->error . "'); window.history.back();</script>";
}

echo "<script>alert('Booking successful!'); window.location.href='index.html';</script>";

$conn->close();
?>
