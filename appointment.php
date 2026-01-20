<?php
include 'config.php';
session_start();

/* ---------------------------
   Check user login
---------------------------- */
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

/* ---------------------------
   Handle form submission
---------------------------- */
if (isset($_POST['submit'])) {

    $name = trim($_POST['app_name']);
    $whats_app_contact = trim($_POST['whats_app_contact']);
    $email = trim($_POST['email']);
    $description = trim($_POST['description']);
    $cga_date = date('Y-m-d');

    // Prepared INSERT (ONLY existing columns)
    $stmt = $conn->prepare("
        INSERT INTO carrier_guidence_appoinment
        (name, whats_app_contact, email, description, cga_date, fk_user_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssi",
        $name,
        $whats_app_contact,
        $email,
        $description,
        $cga_date,
        $user_id
    );

    if ($stmt->execute()) {
        $message = "✅ Appointment submitted successfully. Please wait for counselor response.";
    } else {
        $message = "❌ Failed to submit appointment.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Career Guidance Appointment</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f4f6f8;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .message {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-size: 16px;
        }

        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>

<body>

        <?php include 'header.php'; ?>

    <div class="container">
        <h2>Career Guidance Appointment</h2>

            <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

        <form method="POST">

            <input type="text" name="app_name" class="form-control" placeholder="Applicant Name" required>

            <input type="text" name="whats_app_contact" class="form-control" placeholder="WhatsApp Contact Number"
                required>

            <input type="email" name="email" class="form-control" placeholder="Email Address" required>

            <textarea name="description" class="form-control" placeholder="Describe your career guidance requirement"
                required></textarea>

            <button type="submit" name="submit" class="btn">
                Submit Appointment
            </button>

        </form>
    </div>

        <?php include 'footer.php'; ?>

</body>

</html>