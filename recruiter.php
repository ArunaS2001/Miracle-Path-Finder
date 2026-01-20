<?php
// Include database configuration
include 'config.php';

// Start session and enable error reporting
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if recruiter is logged in
$rec_id = $_SESSION['rec_id'] ?? null;
if (!$rec_id) {
    header('location:login.php'); // Redirect to login if not logged in
    exit();
}

// Handle deletion of a job post
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM job_post WHERE PID = $delete_id") or die('Delete failed');
    header('location:recruiter.php'); // Refresh the page
    exit();
}

// Handle job post submission
if (isset($_POST['submit'])) {
    // Sanitize user inputs
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $com_name = mysqli_real_escape_string($conn, $_POST['com_name']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $email = mysqli_real_escape_string($conn, $_POST['email_address']);
    $no_vacancies = (int) $_POST['no_vacancies'];
    $deadline = $_POST['deadline'];
    $post_date = date('Y-m-d');
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Use current recruiter ID as foreign key
    $fk_rec_id = $rec_id;
    $fk_cat_id = 1; // Replace this with dynamic value if needed

    // Insert job post
    $insert_query = "INSERT INTO job_post 
        (type, position, com_name, contact_no, email, no_vacancies, deadline, post_date, description, fk_rec_id, fk_cat_id) 
        VALUES 
        ('$type', '$position', '$com_name', '$contact_no', '$email', $no_vacancies, '$deadline', '$post_date', '$description', $fk_rec_id, $fk_cat_id)";

    if (mysqli_query($conn, $insert_query)) {
        $message = 'Job post added successfully!';
    } else {
        $message = 'Failed to add job post: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Post Panel</title>
    <link rel="stylesheet" href="css/admin_style.css">
    <style>
        .date-box {
            background-color: #ffeb3b;
            color: #333;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            width: 100px;
            margin: 10px auto;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            font-size: 1.2em;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 12px;
            display: inline-block;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>

<body>

    <!-- Recruiter Header -->
    <?php if (file_exists('recruiter_header.php'))
        include 'recruiter_header.php'; ?>

    <!-- Job Post Form -->
    <section class="add-products">
        <h1 class="title">Add Job Post</h1>

        <?php if (isset($message))
            echo '<p style="color:green">' . $message . '</p>'; ?>

        <form action="" method="post">
            <select name="type" required class="box">
                <option value="">Select job type</option>
                <option value="Full Time">Full Time</option>
                <option value="Part Time">Part Time</option>
            </select>
            <input type="text" name="position" required placeholder="Enter position" class="box" />
            <input type="text" name="com_name" required placeholder="Enter company name" class="box" />
            <input type="text" name="contact_number" required placeholder="Enter contact number" class="box" />
            <input type="email" name="email_address" required placeholder="Enter email address" class="box" />
            <input type="number" name="no_vacancies" required placeholder="Enter number of vacancies" class="box" />
            <input type="date" name="deadline" required class="box" />
            <textarea name="description" class="box" placeholder="Enter job description" required></textarea>
            <input type="submit" value="Add Job Post" name="submit" class="btn" />
        </form>
    </section>

    <!-- Job Posts Listing -->
    <section class="show-products">
        <h1 class="title">Posted Jobs</h1>

        <div class="box-container">
            <?php
            // Only show jobs posted by this recruiter
            $select_posts = mysqli_query($conn, "SELECT * FROM job_post WHERE fk_rec_id = $rec_id") or die('Query failed');
            if (mysqli_num_rows($select_posts) > 0) {
                while ($post = mysqli_fetch_assoc($select_posts)) {
                    ?>
                    <div class="box">
                        <h3><?php echo htmlspecialchars($post['position']); ?></h3>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($post['type']); ?></p>
                        <p><strong>Company:</strong> <?php echo htmlspecialchars($post['com_name']); ?></p>
                        <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($post['contact_no']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($post['email']); ?></p>
                        <p><strong>Vacancies:</strong> <?php echo $post['no_vacancies']; ?></p>
                        <div class="date-box">Deadline: <?php echo date('d M', strtotime($post['deadline'])); ?></div>
                        <div class="date-box">Posted: <?php echo date('d M', strtotime($post['post_date'])); ?></div>
                        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($post['description'])); ?></p>
                        <a href="recruiter.php?delete=<?php echo $post['PID']; ?>"
                            onclick="return confirm('Are you sure you want to delete this job post?');"
                            class="btn delete-btn">Delete</a>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">No job posts found!</p>';
            }
            ?>
        </div>
    </section>

</body>

</html>