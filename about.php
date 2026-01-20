<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'header.php'; ?>

   <div class="heading">
      <h3>about us</h3>
      <p> <a href="home.php">home</a> / about </p>
   </div>

   <section class="about">

      <div class="flex">

         <div class="image">
            <img src="images/image_mpf01.jpg" alt="">
         </div>

         <div class="content">
            <h3>Why People Choose Miracle Path Finder?</h3><br>
            <p>Miracle Path Finder is your trusted companion in navigating the complex journey of
               career development and job hunting. Our platform is designed to empower job seekers by
               providing a comprehensive suite of tools and resources that simplify and enhance the
               job search experience.
            </p>
            <p>Focusing on personalized career guidance, Miracle Path Finder offers features such as
               self-assessment tools, personalized job recommendations, AI-powered mock interviews, and
               expert tips on personal branding. Our goal is to help you discover your strengths, improve
               your skills, and confidently present yourself to potential employers.
            </p>
            <p>
               We are committed to delivering a seamless, user-friendly experience backed by innovative
               technology and real-world insights. By joining our community, you gain access to valuable
               career resources, ongoing support, and exclusive rewards that recognize your growth and dedication.
            </p>
            <p>
               At Miracle Path Finder, we believe every job seeker deserves the right tools to succeed and we’re
               here to guide you every step of the way.
            </p>
            <a href="contact.php" class="btn">contact us</a>
         </div>

      </div>

   </section>

   <section class="products">

      <h1 class="title">We Provide You To...</h1>

      <div class="box-container">

         <div class="box">
            <h3> Full Time Job Opportunities</h3>



         </div>

         <div class="box">
            <h3>Part Time Job Opportunities</h3>



         </div>

         <div class="box">
            <h3>Resume Creation</h3>


         </div>

      </div>

   </section>



   <?php include 'footer.php'; ?>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

</body>

</html>