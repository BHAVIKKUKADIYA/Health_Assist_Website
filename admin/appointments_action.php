<?php
include 'includes/auth.php';
include 'includes/db.php';

$id = $_GET['id'];
$action = $_GET['action'];

$status = $action === 'approve' ? 'Approved' : 'Rejected';
$stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: appointments.php");
