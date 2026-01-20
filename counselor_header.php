<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Example message display, if $message array exists
if (isset($message) && is_array($message)) {
    foreach ($message as $msg) {
        echo '
        <div class="message">
            <span>' . htmlspecialchars($msg) . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">

    <div class="flex">

        <a href="career_guidence.php" class="logo">Counselor Panel</a>

        <nav class="navbar">
            <a href="career_guidence.php">Appointments</a>
            <!-- Add other counselor nav links here -->
        </nav>

        <nav class="navbar">
            <a href="login.php">Logout</a>

        </nav>

        <!-- Right-side icons -->
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
        </div>

        <!-- Account dropdown -->
        <div class="account-box">
            <p>Username :
                <span><?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : ''; ?>
                </span>
            </p>
            <p>Email :
                <span>
                    <?php echo isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : ''; ?>
                </span>
            </p>
            <a href="logout.php" class="delete-btn">Logout</a>
            <div>New <a href="login.php">Login</a> | <a href="register.php">Register</a></div>

        </div>
    </div>

    </div>

</header>