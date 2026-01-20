<?php
include 'config.php';
session_start();

// Check if the login form is submitted
if (isset($_POST['submit'])) {

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if (mysqli_num_rows($select_users) > 0) {
      $row = mysqli_fetch_assoc($select_users);

      if ($row['user_type'] == 'admin') {
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
         exit;

      } elseif ($row['user_type'] == 'user') {
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
         exit;

      } elseif ($row['user_type'] == 'career counselor') {
         $_SESSION['cc_name'] = $row['name'];
         $_SESSION['cc_email'] = $row['email'];
         $_SESSION['cc_id'] = $row['id'];
         header('location:career_guidence.php');
         exit;

      } elseif ($row['user_type'] == 'recruiter') {
         $_SESSION['rec_name'] = $row['name'];
         $_SESSION['rec_email'] = $row['email'];
         $_SESSION['rec_id'] = $row['id'];
         header('location:recruiter.php');
         exit;
      }

   } else {
      $message[] = 'Incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      form {
         background: rgba(255, 255, 255, 0.15);
         backdrop-filter: blur(12px);
         padding: 30px;
         width: 350px;
         border-radius: 12px;
         text-align: center;
         color: #fff;
      }
   </style>
</head>

<body>

   <!-- Background Video -->
   <video autoplay muted loop style="
       position: fixed;
       top: 0;
       left: 0;
       min-width: 100%;
       min-height: 100%;
       width: auto;
       height: auto;
       z-index: -1;
       object-fit: cover;
       filter: brightness(1);
   ">
      <source src="videos/background.mp4" type="video/mp4">
      Your browser does not support HTML5 video.
   </video>

   <?php
   // Display login error messages if any
   if (isset($message)) {
      foreach ($message as $msg) {
         echo '
      <div class="message">
         <span>' . $msg . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>';
      }
   }
   ?>

   <div class="form-container" style="position: relative; z-index: 1;">
      <form action="" method="post">
         <h3>Login Now</h3>
         <input type="email" name="email" placeholder="Enter your email" required class="box">
         <input type="password" name="password" placeholder="Enter your password" required class="box">
         <input type="submit" name="submit" value="Login Now" class="btn">
         <p>Don't have an account? <a href="register.php">Register Now</a></p>
      </form>
   </div>

</body>

</html>