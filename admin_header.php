<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
   session_start();
}
?>

<!-- Display messages if any -->
<?php
if (isset($message)) {
   foreach ($message as $message) {
      echo '
      <div class="message">
         <span>' . htmlspecialchars($message) . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="flex">

      <!-- Logo -->
      <a href="admin_page.php" class="logo">Admin<span>Panel</span></a>

      <!-- Navigation links -->
      <nav class="navbar">
         <a href="admin_page.php">home</a>
         <a href="admin_products.php">products</a>
         <a href="admin_orders.php">orders</a>
         <a href="admin_users.php">users</a>
         <a href="admin_contacts.php">messages</a>
         <a href="career_guidence.php">Career Guidance</a>
         <a href="applications.php">Job Posts</a>
      </nav>

      <!-- Right-side icons -->
      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <!-- Account dropdown -->
      <div class="account-box">
         <p>Username :
            <span><?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : ''; ?></span>
         </p>
         <p>Email :
            <span><?php echo isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : ''; ?></span>
         </p>
         <a href="logout.php" class="delete-btn">Logout</a>
         <div>New <a href="login.php">Login</a> | <a href="register.php">Register</a></div>
      </div>

   </div>

</header>

<!-- CSS -->
<style>
   .header {
      position: relative;
      width: 100%;
      background: #fff;
      padding: 15px 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, .1);
      z-index: 1000;
   }

   .header .flex {
      display: flex;
      align-items: center;
      justify-content: space-between;
   }

   .header .logo {
      font-size: 24px;
      font-weight: bold;
      color: #333;
      text-decoration: none;
   }

   .header .logo span {
      color: #ff7a00;
   }

   .navbar {
      display: flex;
      gap: 20px;
   }

   .navbar a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: 0.3s;
   }

   .navbar a:hover {
      color: #ff7a00;
   }

   .icons {
      display: flex;
      align-items: center;
      gap: 15px;
      cursor: pointer;
   }

   #menu-btn,
   #user-btn {
      font-size: 22px;
      color: #333;
   }

   .account-box {
      position: absolute;
      top: 70px;
      right: 20px;
      background: #fff;
      padding: 15px;
      width: 220px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
      display: none;
      border-radius: 8px;
   }

   .account-box.active {
      display: block;
   }

   .account-box p {
      margin: 8px 0;
      font-size: 14px;
   }

   .account-box .delete-btn {
      display: block;
      text-align: center;
      margin: 10px 0;
      padding: 8px 0;
      background: #dc3545;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
   }

   @media (max-width: 768px) {
      .navbar {
         position: absolute;
         top: 70px;
         right: -100%;
         width: 250px;
         background: #fff;
         flex-direction: column;
         gap: 0;
         box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
         transition: 0.3s ease;
      }

      .navbar.active {
         right: 0;
      }

      .navbar a {
         padding: 15px;
         border-bottom: 1px solid #eee;
      }
   }
</style>

<!-- JavaScript -->
<script>
   let menuBtn = document.querySelector('#menu-btn');
   let navbar = document.querySelector('.navbar');
   let userBtn = document.querySelector('#user-btn');
   let accountBox = document.querySelector('.account-box');

   menuBtn.onclick = () => {
      navbar.classList.toggle('active');
      accountBox.classList.remove('active');
   };

   userBtn.onclick = () => {
      accountBox.classList.toggle('active');
      navbar.classList.remove('active');
   };

   // Close menu and account box on scroll
   window.onscroll = () => {
      navbar.classList.remove('active');
      accountBox.classList.remove('active');
   };
</script>