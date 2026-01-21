<?php
$conn = new mysqli("localhost", "root", "", "airlygo_db");

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data) {
    foreach ($data as $row) {
        $h = $row['hotel_name'];
        $d = $row['booking_date'];
        $conn->query("INSERT INTO bookings (hotel_name, booking_date) VALUES ('$h', '$d')");
    }
    echo "Saved";
}
?>