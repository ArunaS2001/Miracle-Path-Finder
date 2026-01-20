<?php
include 'config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

// Handle profile update
if (isset($_POST['update'])) {
    $id = $_SESSION['user_id']; // Do not trust user input for ID
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $address = trim($_POST['address']);

    // Update user details securely using prepared statements
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, number = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $number, $address, $id);

    if ($stmt->execute()) {
        // Destroy session to log out the user
        session_unset();
        session_destroy();
        echo "<script>alert('Profile updated successfully! Please log in again.'); window.location.href='login.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating profile!');</script>";
    }

    $stmt->close();
}

// Fetch logged-in user's data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$fetch_user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Profile</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>

        <?php include 'header.php'; ?>

    <section class="user-details">
        <h1 class="title">My Profile</h1>
        <div class="box-container">
            <div class="box">
                <!-- Form submits to the same page -->
                <form action="" method="POST">
                    <p>User ID: <span><?= htmlspecialchars($fetch_user['id']) ?></span></p>

                    <p><label>Username:</label><br>
                        <input type="text" name="name" value="<?= htmlspecialchars($fetch_user['name']) ?>" required>
                    </p>

                    <p><label>Email:</label><br>
                        <input type="email" name="email" value="<?= htmlspecialchars($fetch_user['email']) ?>" required>
                    </p>

                    <p><label>Number:</label><br>
                        <input type="text" name="number" value="<?= htmlspecialchars($fetch_user['number']) ?>">
                    </p>

                    <p><label>Address:</label><br>
                        <input type="text" name="address" value="<?= htmlspecialchars($fetch_user['address']) ?>">
                    </p>

                    <div style="margin-top: 10px;">
                        <button type="submit" name="update" class="btn">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

        <?php include 'footer.php'; ?>

    <script src="js/script.js"></script>
</body>

</html>