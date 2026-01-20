<?php

include 'config.php';

if (isset($_POST['submit'])) {


   // Sanitize and hash inputs
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
   $address = mysqli_real_escape_string($conn, $_POST['address']);
   $number = mysqli_real_escape_string($conn, $_POST['number']);
   $user_type = $_POST['user_type'];

   // Validation: Check if the user already exists by email only (not by email AND password)
   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if (mysqli_num_rows($select_users) > 0) {
      // Validation: If email exists, user already registered
      $message[] = 'user already exist!';
   } else {
      // Validation: Check if password and confirm password match

      if ($pass != $cpass) {
         $message[] = 'Confirm password is not matched!';
      } else {
         // Insert new user
         mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type, address, number) VALUES('$name', '$email', '$cpass', '$user_type', '$address', '$number' )") or die('query failed');
         $message[] = 'Registered Successfully!';
         header('location:login.php');
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<script>
   document.querySelector('form').addEventListener('submit', function (e) {
      const password = document.querySelector('input[name="password"]').value;
      const cpassword = document.querySelector('input[name="cpassword"]').value;

      // Check password length
      if (password.length < 6) {
         alert("Password must be at least 6 characters long.");
         e.preventDefault(); // Stop form submission
         return;
      }

      // Check password match
      if (password !== cpassword) {
         alert("Passwords do not match.");
         e.preventDefault(); // Stop form submission
      }
   });
</script>

<body>

   <?php
   // Display validation messages if any
   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>

   <div class="form-container">

      <form action="" method="post">
         <h3>Register Now...</h3>
         <input type="text" name="name" placeholder="enter your name" required class="box">
         <input type="email" name="email" placeholder="enter correct email" required class="box">
         <input type="password" name="password" placeholder="enter your password" required class="box">
         <input type="password" name="cpassword" placeholder="confirm your password" required class="box">
         <input type="address" name="address" placeholder="enter your address" required class="box">
         <input type="number" name="number" placeholder="enter your contact number" required class="box">
         <select name="user_type" class="box">
            <option value="user">Job Seeker</option>
            <option value="admin">Admin</option>
            <option value="recruiter">Recruiter</option>
            <option value="career counselor">Carrier Counselor</option>
         </select>
         <input type="submit" name="submit" value="register now" class="btn">
         <p>already have an account? <a href="login.php">login now</a></p>
      </form>

   </div>

</body>

</html>