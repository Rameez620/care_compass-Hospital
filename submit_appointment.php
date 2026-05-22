<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "care_compass";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$patient_name = $_POST['patient_name'];
$patient_email = $_POST['patient_email'];
$doctor_name = $_POST['doctor_name'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$message = $_POST['message'];

// Insert data into database
$sql = "INSERT INTO appointments (patient_name, patient_email, doctor_name, appointment_date, appointment_time, message)
VALUES ('$patient_name', '$patient_email', '$doctor_name', '$appointment_date', '$appointment_time', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>