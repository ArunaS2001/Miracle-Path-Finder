<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Time Job Post</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        .apply-btn {
            margin-top: 10px;
            padding: 8px 15px;
            background-color: maroon;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .apply-btn:hover {
            background-color: darkred;
        }

        .apply-details {
            margin-top: 10px;
            padding: 10px;
            background: #f8f8f8;
            border-left: 4px solid maroon;
            display: none;
        }

        .apply-details p {
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="heading">
        <h3>Full Time Job Opportunities</h3>
        <p><a href="home.php">home</a></p>
    </div>

    <section class="products">

        <h1 class="title">Latest Opportunities</h1>

        <div class="box-container">
            <?php
            // Retrieve and display all full-time job posts
            $select_jobs = mysqli_query(
                $conn,
                "SELECT * FROM job_post WHERE type = 'Full Time' ORDER BY post_date DESC"
            ) or die('query failed');

            if (mysqli_num_rows($select_jobs) > 0) {
                $i = 0;
                while ($fetch_job = mysqli_fetch_assoc($select_jobs)) {
                    $i++;
                    ?>
                    <div class="box">
                        <h3>
                            <?php echo $fetch_job['position']; ?>
                            (<?php echo ucfirst($fetch_job['type']); ?>)
                        </h3>

                        <p><strong>Company:</strong> <?php echo $fetch_job['com_name']; ?></p>
                        <p><strong>Vacancies:</strong> <?php echo $fetch_job['no_vacancies']; ?></p>
                        <p><strong>Deadline:</strong> <?php echo $fetch_job['deadline']; ?></p>
                        <p><strong>Posted on:</strong> <?php echo $fetch_job['post_date']; ?></p>
                        <p><?php echo $fetch_job['description']; ?></p>

                        <!-- Apply Button -->
                        <button class="apply-btn" onclick="toggleApply(<?php echo $i; ?>)">
                            Apply Now
                        </button>

                        <!-- Hidden Apply Details -->
                        <div class="apply-details" id="apply-<?php echo $i; ?>">
                            <p>
                                <strong>📧 Email:</strong>
                                <a href="mailto:<?php echo $fetch_job['email']; ?>">
                                    <?php echo $fetch_job['email']; ?>
                                </a>
                            </p>

                            <p>
                                <strong>📞 Contact:</strong>
                                <a href="tel:<?php echo $fetch_job['contact_no']; ?>">
                                    <?php echo $fetch_job['contact_no']; ?>
                                </a>
                            </p>

                            <p style="color: green; font-weight: bold;">
                                Send your CV to us
                            </p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">No job vacancies available at the moment. Please stay tuned!</p>';
            }
            ?>
        </div>

    </section>

    <?php include 'footer.php'; ?>

    <script>
        function toggleApply(id) {
            const box = document.getElementById('apply-' + id);
            box.style.display = (box.style.display === 'block') ? 'none' : 'block';
        }
    </script>

    <script src="js/script.js"></script>

</body>

</html>