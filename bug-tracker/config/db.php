<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bug_tracker');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Helper function to sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

// Helper function to get status badge class
function getStatusBadge($status) {
    switch($status) {
        case 'Open':
            return 'bg-primary';
        case 'In Progress':
            return 'bg-warning';
        case 'Resolved':
            return 'bg-success';
        case 'Closed':
            return 'bg-dark';
        default:
            return 'bg-secondary';
    }
}

// Helper function to get priority badge class
function getPriorityBadge($priority) {
    switch($priority) {
        case 'Critical':
            return 'bg-danger';
        case 'High':
            return 'bg-warning';
        case 'Medium':
            return 'bg-info';
        case 'Low':
            return 'bg-secondary';
        default:
            return 'bg-secondary';
    }
}
?>