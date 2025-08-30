<?php
session_start();

/**
 * DB CONFIG
 */
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "ulab_clubs";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

/**
 * Basic server-side validation
 */
$name       = trim($_POST['name'] ?? '');
$student_id = trim($_POST['student_id'] ?? '');
$club       = trim($_POST['club'] ?? '');

if ($name === '' || $student_id === '' || $club === '') {
  http_response_code(400);
  echo "<p style='color:#ff5a5f;font-family:Arial'>All fields are required. <a href='index.html'>Back</a></p>";
  exit;
}

/**
 * Insert using prepared statement to avoid SQL injection
 * Also enforce the “one membership per student” rule via UNIQUE(student_id)
 */
$stmt = $conn->prepare("INSERT INTO members (name, student_id, club) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $student_id, $club);

if ($stmt->execute()) {
  $_SESSION['student_id'] = $student_id;
  header("Location: view.php");
  exit;
} else {
  // Handle duplicate or other DB errors gracefully
  $msg = $conn->errno === 1062
    ? "You already registered a club with this Student ID."
    : "Database error: " . htmlspecialchars($conn->error);
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><link rel='stylesheet' href='style.css'><title>Registration Error</title></head>
        <body class='content'><section class='card'>
        <h2>Registration Error</h2><p class='note' style='color:#ffb3b6'>$msg</p>
        <a class='btn-primary' href='index.html'>Go Back</a></section></body></html>";
}

$stmt->close();
$conn->close();
