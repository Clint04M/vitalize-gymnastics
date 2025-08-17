<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'vitalize';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die('DB connection error: ' . $conn->connect_error);

function sanitize($x) { return htmlspecialchars(trim($x)); }

// Always include logic AFTER setting $conn!
require_once __DIR__ . '/logic.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vitalize Gymnastics</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="header-main">
        <div>
            <span class="logo-left">Vitalize</span>
            <span class="logo-bottom">Gymnastics</span>
        </div>
        <div class="header-search">
            <input type="text" placeholder="Search by Keyword" style="width:220px;">
        </div>
    </div>
    <nav class="nav1">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="add_program.php">Add New Program</a></li>
            <li><a href="program_listing.php">Program Listing</a></li>
            <li><a href="enrol_gymnast.php">Enroll Gymnast</a></li>
            <li><a href="track_attendance.php">Track Attendance & Progress</a></li>
            <li><a href="rules.php">Rules & Policies</a></li>
        </ul>
    </nav>
    <div class="banner" id="home">
        <div class="banner-content">
            “Vitalize Your Potential.”<br>
            <small>Track, Grow, and Shine in Every Gymnastics Session</small>
        </div>
    </div>
    <div class="container">