<?php
// backend/process_appointment.php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $service = $conn->real_escape_string($_POST['service']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);

    $sql = "INSERT INTO appointments (name, email, service, appointment_date, appointment_time) VALUES ('$name', '$email', '$service', '$date', '$time')";

    if ($conn->query($sql) === TRUE) {
        echo "<h1>Appointment Booked!</h1>";
        echo "<p>Thank you, $name. Your appointment for $service on $date at $time has been confirmed.</p>";
        echo "<a href='../index.php'>Go to Homepage</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>