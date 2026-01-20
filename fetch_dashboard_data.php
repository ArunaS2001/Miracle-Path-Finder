<?php
include 'config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Prepare response data
$data = [];

// Total pending payments
$data['pending_total'] = 0;
$pending_result = mysqli_query($conn, "SELECT total_price FROM `orders` WHERE payment_status = 'pending'");
while ($row = mysqli_fetch_assoc($pending_result)) {
    $data['pending_total'] += (int) $row['total_price'];
}

// Total completed payments
$data['completed_total'] = 0;
$completed_result = mysqli_query($conn, "SELECT total_price FROM `orders` WHERE payment_status = 'completed'");
while ($row = mysqli_fetch_assoc($completed_result)) {
    $data['completed_total'] += (int) $row['total_price'];
}

// User count by role
$data['user_counts'] = [
    'admin' => 0,
    'user' => 0,
    'career_counselor' => 0,
    'recruiter' => 0
];
$user_result = mysqli_query($conn, "SELECT user_type FROM `users`");
while ($row = mysqli_fetch_assoc($user_result)) {
    $type = $row['user_type'];
    if (isset($data['user_counts'][$type])) {
        $data['user_counts'][$type]++;
    }
}


// Orders count
$order_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `orders`");
$data['orders_count'] = mysqli_fetch_assoc($order_result)['count'];

// Products count
$product_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `products`");
$data['products_count'] = mysqli_fetch_assoc($product_result)['count'];

// Messages count
$message_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `message`");
$data['messages_count'] = mysqli_fetch_assoc($message_result)['count'];

// Appointments count
$app_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `carrier_guidence_appoinment`");
$data['appointments_count'] = mysqli_fetch_assoc($app_result)['count'];

// Job type breakdown
$full_time_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM job_post WHERE type = 'full time'");
$data['full_time_count'] = mysqli_fetch_assoc($full_time_result)['count'];

$part_time_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM job_post WHERE type = 'part time'");
$data['part_time_count'] = mysqli_fetch_assoc($part_time_result)['count'];

// Return as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>