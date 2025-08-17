<?php
$host = 'localhost';       
$user = 'root';           
$pass = '';                
$db   = 'vitalize';

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['programs'])) $_SESSION['programs'] = [];
if (!isset($_SESSION['enrolments'])) $_SESSION['enrolments'] = [];
if (!isset($_SESSION['attendance'])) $_SESSION['attendance'] = [];
if (!isset($_SESSION['progress'])) $_SESSION['progress'] = [];

function list_programs() {
    return $_SESSION['programs'];
}

$program_options = [
    'Beginner Tumbling',
    'Intermediate Bars',
    'Advanced Floor Routine',
    'Youth Balance',
    'Jump Start Vault'
];
$coach_options = [
    ['name'=>'Samantha Lee', 'email'=>'samantha.lee@gymmail.com'],
    ['name'=>'Miguel Alvarez', 'email'=>'miguel.alvarez@gymmail.com'],
    ['name'=>'Heather Kim', 'email'=>'heather.kim@gymmail.com'],
    ['name'=>'Jordan Patel', 'email'=>'jordan.patel@gymmail.com'],
    ['name'=>'Riley Johnson', 'email'=>'riley.johnson@gymmail.com'],
];

// Prevent redeclaration error:
if (!function_exists('sanitize')) {
    function sanitize($data) { 
        return htmlspecialchars(trim($data)); 
    }
}

function validateProgram($data) {
    $errors = [];
    if (empty($data['name'])) $errors[] = "Program name is required.";
    if (empty($data['description'])) $errors[] = "Description required.";
    if (empty($data['coach'])) $errors[] = "Coach required.";
    if (!filter_var($data['contact'], FILTER_VALIDATE_EMAIL)) $errors[] = "Valid coach email required.";
    if (!is_numeric($data['duration']) || $data['duration'] < 1) $errors[] = "Duration must be a positive number.";
    if (!in_array($data['level'], ['Beginner', 'Intermediate', 'Advanced'])) $errors[] = "Skill level must be set.";
    return $errors;
}
function validateEnrolment($data) {
    $errors = [];
    if (empty($data['gymnast_name'])) $errors[] = "Name required.";
    if (!is_numeric($data['gymnast_age']) || $data['gymnast_age'] < 4 || $data['gymnast_age'] > 70) $errors[] = "Age must be 4–70.";
    if (!in_array($data['experience'], ['Beginner', 'Intermediate', 'Advanced'])) $errors[] = "Invalid experience level.";
    return $errors;
}
function set_message($key, $msg) {
    $_SESSION[$key] = $msg;
}
function get_message($key) {
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return '';
}
function delete_program($id) {
    unset($_SESSION['programs'][$id]);
    
    foreach ($_SESSION['enrolments'] as $eid => $enrol) {
        if ($enrol['program_id'] == $id) {
            unset($_SESSION['enrolments'][$eid]);
            unset($_SESSION['attendance'][$eid]);
            unset($_SESSION['progress'][$eid]);
        }
    }
}

?>