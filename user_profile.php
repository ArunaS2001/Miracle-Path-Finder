<?php
include 'config.php';
session_start();

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];

   // Prepare the SQL statement to fetch user profile
   $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
   $stmt->bind_param("i", $user_id);
   $stmt->execute();
   $result = $stmt->get_result();

   // Fetch profile or create an empty one
   if ($result->num_rows > 0) {
      $fetch_profile = $result->fetch_assoc();
   } else {
      // If user not found, create empty data
      $fetch_profile = [
         'name' => '',
         'number' => '',
         'email' => '',
         'address' => '',
         'user_type' => '',
      ];
   }

   $stmt->close();
} else {
   // Redirect to login if not logged in
   header('Location: login.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>User Profile</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css" />

   <style>
      /* User details section */

      .user-details {
         display: flex;
         justify-content: center;
         margin: 30px 0;
      }

      .user-details .box {
         width: 100%;
         max-width: 600px;
         background: #ffffff;
         padding: 25px 30px;
         border-radius: 12px;
         box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      }

      .user-details .box p {
         display: flex;
         justify-content: space-between;
         align-items: center;
         padding: 12px 0;
         margin: 0;
         border-bottom: 1px solid #eaeaea;
         font-size: 15px;
         color: #333;
      }

      .user-details .box p:last-of-type {
         border-bottom: none;
      }

      .user-details .box p span {
         font-weight: 600;
         color: #555;
         text-align: right;
         max-width: 60%;
         word-break: break-word;
      }

      /* Buttons */
      .user-details .box .btn {
         display: block;
         width: 100%;
         margin-top: 20px;
         text-align: center;
         padding: 12px;
         border-radius: 8px;
         font-size: 15px;
      }

      /* Second section spacing */
      .user-details+.user-details {
         margin-top: 10px;
      }
   </style>


</head>

<body>

   <!-- include header if it's user-specific -->
   <?php include 'header.php'; ?>

   <section class="user-details">
      <div class="box">
         <p> User name : <span><?php echo htmlspecialchars($fetch_profile['name']); ?></span> </p>
         <p> User contact number : <span><?php echo htmlspecialchars($fetch_profile['number']); ?></span> </p>
         <p> Email : <span><?php echo htmlspecialchars($fetch_profile['email']); ?></span> </p>
         <p> Address : <span><?php echo htmlspecialchars($fetch_profile['address']); ?></span> </p>
         <p> User type : <span
               style="color:<?php echo ($fetch_profile['user_type'] == 'admin') ? 'var(--orange)' : 'inherit'; ?>">
               <?php echo htmlspecialchars($fetch_profile['user_type']); ?>
            </span></p>
         <a href="update_profile.php" class="btn">Update Info</a>
      </div>
   </section>

   <section class="user-details">
      <div class="box">

         <a href="appointment.php" class="btn">Career Guidence Appointment</a>
      </div>
   </section>

   <?php include 'footer.php'; ?>

   <!-- custom js file -->
   <script src="js/script.js"></script>

</body>

</html>