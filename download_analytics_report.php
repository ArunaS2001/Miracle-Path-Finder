<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

// Set CSV headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="analytics_report.csv"');

$output = fopen("php://output", "w");

// Report title
fputcsv($output, ["Miracle Path Finder - Analytics Report"]);
fputcsv($output, ["Generated On:", date("Y-m-d H:i:s")]);
fputcsv($output, []);

// JOB POSTS  summary
$fullTime = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_post WHERE type='full time'"));
$partTime = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_post WHERE type='part time'"));

fputcsv($output, ["Job Post Summary"]);
fputcsv($output, ["Full Time Jobs", $fullTime]);
fputcsv($output, ["Part Time Jobs", $partTime]);
fputcsv($output, []);

// USERS summary
$admins = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE user_type='admin'"));
$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE user_type='user'"));
$counselors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE user_type='career counselor'"));
$recruiters = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE user_type='recruiter'"));


fputcsv($output, ["User Summary"]);
fputcsv($output, ["Admins", $admins]);
fputcsv($output, ["Users", $users]);
fputcsv($output, ["Career Counselors", $counselors]);
fputcsv($output, fields: ["Recruiters", $recruiters]);
fputcsv($output, fields: []);


//  ORDERS summary
$totalOrders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));

$completedTotal = 0;
$pendingTotal = 0;

$resCompleted = mysqli_query($conn, "SELECT total_price FROM orders WHERE payment_status='completed'");
while ($row = mysqli_fetch_assoc($resCompleted)) {
    $completedTotal += $row['total_price'];
}

$resPending = mysqli_query($conn, "SELECT total_price FROM orders WHERE payment_status='pending'");
while ($row = mysqli_fetch_assoc($resPending)) {
    $pendingTotal += $row['total_price'];
}

fputcsv($output, ["Order & Payment Summary"]);
fputcsv($output, ["Total Orders", $totalOrders]);
fputcsv($output, ["Completed Payments (Rs)", $completedTotal]);
fputcsv($output, ["Pending Payments (Rs)", $pendingTotal]);

fclose($output);
exit;
