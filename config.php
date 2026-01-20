<?php

// Establish a connection to the MySQL database server
// Parameters: hostname, username, password, database name

$conn = mysqli_connect('localhost', 'root', '', 'mpf_db') or die('connection failed');

// If the connection fails, the script will terminate and display 'connection failed'
?>