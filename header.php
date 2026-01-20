<?php
// Check if $message exists and is an array before using foreach
if (isset($message) && is_array($message)) {
   foreach ($message as $msg) { // Use a different variable inside the loop
      echo '
        <div class="message">
            <span>' . $msg . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
   }
}
?>

<header class="header">

   <div class="header-1">
      <div class="flex">

         <p>

         </p>
         <p>
         </p>
         <p>
            MIRACLE PATH FINDER
         </p>
         <p>
            New <a href="login.php">Login</a> | <a href="register.php">Register</a> </p>


      </div>
   </div>

   <div class="header-2">
      <div class="flex">
         <a href="home.php" class="logo">Miracle Path Finder</a>

         <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="fulltime.php">Full time</a>
            <a href="parttime.php">Part time</a>
            <a href="contact.php">Contact</a>
            <a href="resume.php">Resume Creation</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fi fi-rr-user"></div>
            <a href="search_page.php" class="fas fa-search"></a>
            <a href="user_profile.php" class="fas fa-user"></a>
            <a href="logout.php" class="fas fa-sign-out-alt"></a>
            <?php
            $select_cart_number = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
            $cart_rows_number = mysqli_num_rows($select_cart_number);
            ?>
            <a href="cart.php"> <i class="fas fa-shopping-cart"></i> <span>(<?php echo $cart_rows_number; ?>)</span>
            </a>
         </div>

         <div class="user-box">
            <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
         </div>
      </div>
   </div>

</header>