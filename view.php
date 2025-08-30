<?php
session_start();

$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><link rel='stylesheet' href='style.css'><title>No Membership</title></head>
        <body class='content'><section class='card'>
        <h2>No Membership Found</h2>
        <p class='note'>Please register first.</p>
        <a class='btn-primary' href='index.html'>Go to Registration</a>
        </section></body></html>";
  exit;
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "ulab_clubs";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT name, student_id, club FROM members WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$stmt->bind_result($name, $sid, $club);
$found = $stmt->fetch();
$stmt->close();
$conn->close();

if (!$found) {
  echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><link rel='stylesheet' href='style.css'><title>No Membership</title></head>
        <body class='content'><section class='card'>
        <h2>No Membership Found</h2>
        <p class='note'>We couldn't find any membership for Student ID <strong>$student_id</strong>.</p>
        <a class='btn-primary' href='index.html'>Register Now</a>
        </section></body></html>";
  exit;
}

echo "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8' />
  <title>My Membership</title>
  <meta name='viewport' content='width=device-width, initial-scale=1' />
  <link rel='stylesheet' href='style.css' />
</head>
<body>
  <header class='app-header'>
    <div class='container'>
      <h1>ULAB Club Membership</h1>
      <a class='view-link' href='index.html'>Register Another</a>
    </div>
  </header>

  <div class='layout'>
    <aside class='sidebar'>
      <h2>Your Club</h2>
      <ul class='club-list'>
        <li>$club</li>
      </ul>
    </aside>

    <main class='content'>
      <section class='card'>
        <h2>Membership Details</h2>
        <div class='form-row'><label>Name</label><input value='".htmlspecialchars($name, ENT_QUOTES)."' disabled /></div>
        <div class='form-row'><label>Student ID</label><input value='".htmlspecialchars($sid, ENT_QUOTES)."' disabled /></div>
        <div class='form-row'><label>Club</label><input value='".htmlspecialchars($club, ENT_QUOTES)."' disabled /></div>
        <p class='note'>Keep this page as proof of registration.</p>
      </section>
    </main>
  </div>

  <footer class='app-footer'>
    <div class='container'><small>&copy; <span id='year'></span> University of Liberal Arts Bangladesh (ULAB)</small></div>
  </footer>
  <script src='script.js'></script>
</body>
</html>";
