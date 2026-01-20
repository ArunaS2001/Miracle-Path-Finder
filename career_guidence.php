<?php
include 'config.php';

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get logged-in user IDs
$cc_id = $_SESSION['cc_id'] ?? null;
$admin_id = $_SESSION['admin_id'] ?? null;

// Redirect to login if neither admin nor counselor
if (!$cc_id && !$admin_id) {
    header('location:login.php');
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $cga_id = (int) $_POST['cga_id'];
    $cga_status = $_POST['cga_status'];

    $stmt = $conn->prepare(
        "UPDATE carrier_guidence_appoinment SET cga_status = ? WHERE cga_id = ?"
    );
    $stmt->bind_param("si", $cga_status, $cga_id);
    $stmt->execute();
    $stmt->close();

    header("Location: career_guidence.php");
    exit();
}

// Handle delete appointment
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM carrier_guidence_appoinment WHERE cga_id = ?"
    );
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: career_guidence.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Career Guidance Appointments</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/admin_style.css">

    <style>
        /* Box container */
        .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }

        .box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        .box p {
            margin: 6px 0;
            font-size: 14px;
        }

        /* Status update */
        .status-box {
            margin-top: 10px;
            padding: 10px;
            background: #f4f6f8;
            border-radius: 6px;
        }

        .status-box label {
            margin-right: 10px;
            font-weight: bold;
        }

        /* Buttons */
        .btn {
            margin-top: 10px;
            padding: 8px 14px;
            background: #27ae60;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn:hover {
            background: #219150;
        }

        .delete-btn {
            display: inline-block;
            margin-top: 10px;
            background: #e74c3c;
            color: #fff;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .empty {
            text-align: center;
            color: #888;
            font-size: 16px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <?php
    // Include admin or counselor header with logout button
    if ($admin_id) {
        include 'admin_header.php';
    } else {
        include 'counselor_header.php';
    }
    ?>

    <section class="messages">
        <h1 class="title">Career Guidance Appointments</h1>

        <div class="box-container">

            <?php
            $result = $conn->query(
                "SELECT * FROM carrier_guidence_appoinment ORDER BY cga_date DESC"
            );

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>

                    <div class="box">
                        <p><strong>ID:</strong> <?= htmlspecialchars($row['cga_id']) ?></p>
                        <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
                        <p><strong>WhatsApp:</strong> <?= htmlspecialchars($row['whats_app_contact']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($row['cga_date']) ?></p>
                        <p><strong>Description:</strong><br>
                            <?= htmlspecialchars($row['description']) ?>
                        </p>

                        <!-- Status Update -->
                        <form method="POST" class="status-box">
                            <input type="hidden" name="cga_id" value="<?= $row['cga_id'] ?>">

                            <label>
                                <input type="radio" name="cga_status" value="Approved" <?= ($row['cga_status'] == 'Approved') ? 'checked' : '' ?>>
                                Approved
                            </label>

                            <label>
                                <input type="radio" name="cga_status" value="Rejected" <?= ($row['cga_status'] == 'Rejected') ? 'checked' : '' ?>>
                                Rejected
                            </label>

                            <label>
                                <input type="radio" name="cga_status" value="Pending" <?= ($row['cga_status'] == 'Pending' || $row['cga_status'] == NULL) ? 'checked' : '' ?>>
                                Pending
                            </label>

                            <br>
                            <button type="submit" name="update_status" class="btn">
                                Update Status
                            </button>
                        </form>

                        <!-- Delete -->
                        <a href="career_guidence.php?delete=<?= $row['cga_id'] ?>"
                            onclick="return confirm('Delete this appointment?');" class="delete-btn">
                            Delete
                        </a>
                    </div>

                    <?php
                }
            } else {
                echo "<p class='empty'>No appointments found</p>";
            }
            ?>

        </div>
    </section>

</body>

</html>