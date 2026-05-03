<?php
include('../includes/db_connect.php'); // Ensure DB connection and session start

// Check if user is logged in and is labour
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'labour') {
    header("Location: /e-labour/login.php");
    exit();
}

if (!isset($_GET['booking_id']) || !isset($_GET['action']) || !is_numeric($_GET['booking_id'])) {
    header("Location: dashboard.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);
$action = mysqli_real_escape_string($db, $_GET['action']);
$labour_id = $_SESSION['user_id'];

$status_map = [
    'accept' => 'accepted',
    'reject' => 'cancelled',
    'start' => 'in_progress',
    'complete' => 'completed'
];

if (!array_key_exists($action, $status_map)) {
    header("Location: dashboard.php");
    exit();
}

$new_status = $status_map[$action];

// Verify the booking belongs to the labour
$query = "SELECT booking_id FROM bookings WHERE booking_id = $booking_id AND labour_id = $labour_id";
$result = mysqli_query($db, $query);

if (mysqli_num_rows($result) == 1) {
    $new_status_escaped = mysqli_real_escape_string($db, $new_status);
    $update_query = "UPDATE bookings SET status = '$new_status_escaped' WHERE booking_id = $booking_id";
    mysqli_query($db, $update_query);
}

header("Location: dashboard.php");
exit();
?>