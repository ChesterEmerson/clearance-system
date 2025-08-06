<?php
include 'includes/session.php';
include 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: residents.php");
    exit();
}

$resident_id = $_GET['id'];

// Check if resident exists
$check = $conn->query("SELECT id FROM residents WHERE id = $resident_id");
if ($check->num_rows == 0) {
    $_SESSION['error'] = 'Resident not found';
    header("Location: residents.php");
    exit();
}

// Check if resident has associated records
$has_clearances = $conn->query("SELECT id FROM clearances WHERE resident_id = $resident_id")->num_rows > 0;
$has_certificates = $conn->query("SELECT id FROM certificates WHERE resident_id = $resident_id")->num_rows > 0;

if ($has_clearances || $has_certificates) {
    $_SESSION['error'] = 'Cannot delete resident with associated records';
    header("Location: residents.php");
    exit();
}

// Delete resident
if ($conn->query("DELETE FROM residents WHERE id = $resident_id")) {
    $_SESSION['success'] = 'Resident deleted successfully';
} else {
    $_SESSION['error'] = 'Error deleting resident: ' . $conn->error;
}

header("Location: residents.php");
exit();
?>