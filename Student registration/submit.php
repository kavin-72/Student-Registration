<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "student_db";

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect POST data
$name = $_POST['name'];
$age = $_POST['age'];
$dob = $_POST['dob'];
$bloodgroup = $_POST['bloodgroup'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Insert into table
$sql = "INSERT INTO students (name, age, dob, bloodgroup, email, phone)
        VALUES ('$name', '$age', '$dob', '$bloodgroup', '$email', '$phone')";

if ($conn->query($sql) === TRUE) {
  echo "<h2>Registration successful!</h2>";
  echo "<a href='index.html'>Back to form</a>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>