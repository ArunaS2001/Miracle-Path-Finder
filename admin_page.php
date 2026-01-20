<?php
include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if (!isset($admin_id)) {
   header('location:login.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Admin Panel</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
   <link rel="stylesheet" href="css/admin_style.css" />

   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

   <style>
      /* Reduced chart container width to ~35% for smaller charts */
      .chart-container {
         width: 35%;
         margin: 0 auto 30px;
      }

      /* Make sure canvas fills container */
      canvas {
         width: 100% !important;
         height: auto !important;
      }

      /* Flex container for charts to align nicely */
      #chartsWrapper {
         display: flex;
         flex-wrap: wrap;
         justify-content: space-around;
         max-width: 1200px;
         margin: 0 auto;
         padding: 20px;
      }
   </style>
</head>

<body>

   <?php include 'admin_header.php'; ?>

   <section class="dashboard">
      <h1 class="title">Dashboard</h1>

      <section class="dashboard">
         <div class="box-container">
            <!-- Example stat boxes: You can keep your original or add these -->
            <div class="box">
               <?php
               $select_ftjob_post = mysqli_query($conn, "SELECT * FROM `job_post` WHERE type = 'full time'") or die('query failed');
               $number_of_ftjobpost = mysqli_num_rows($select_ftjob_post);
               ?>
               <h3><?php echo $number_of_ftjobpost; ?></h3>
               <p>Full Time Job Posts</p>
            </div>

            <div class="box">
               <?php
               $select_ptjob_post = mysqli_query($conn, "SELECT * FROM `job_post` WHERE type = 'part time'") or die('query failed');
               $number_of_ptjobpost = mysqli_num_rows($select_ptjob_post);
               ?>
               <h3><?php echo $number_of_ptjobpost; ?></h3>
               <p>Part time Job Posts</p>
            </div>

            <div class="box">
               <?php
               $select_job_post = mysqli_query($conn, "SELECT * FROM `job_post`") or die('query failed');
               $number_of_jobpost = mysqli_num_rows($select_job_post);
               ?>
               <h3><?php echo $number_of_jobpost; ?></h3>
               <p>Added Job Posts</p>
            </div>


            <div class="box">
               <?php
               $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
               $number_of_orders = mysqli_num_rows($select_orders);
               ?>
               <h3><?php echo $number_of_orders; ?></h3>
               <p>Order Placed</p>
            </div>

            <div class="box">
               <?php
               $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
               $number_of_products = mysqli_num_rows($select_products);
               ?>
               <h3><?php echo $number_of_products; ?></h3>
               <p>Products Added</p>
            </div>

            <div class="box">
               <?php
               $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'user'") or die('query failed');
               $number_of_users = mysqli_num_rows($select_users);
               ?>
               <h3><?php echo $number_of_users; ?></h3>
               <p>Normal Users</p>
            </div>

            <div class="box">
               <?php
               $select_admins = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'") or die('query failed');
               $number_of_admins = mysqli_num_rows($select_admins);
               ?>
               <h3><?php echo $number_of_admins; ?></h3>
               <p>Admin Users</p>
            </div>

            <div class="box">
               <?php
               $select_counselors = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'career counselor'") or die('query failed');
               $number_of_counselors = mysqli_num_rows($select_counselors);
               ?>
               <h3><?php echo $number_of_counselors; ?></h3>
               <p>Career Counselors</p>
            </div>

            <div class="box">
               <?php
               $select_account = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
               $number_of_account = mysqli_num_rows($select_account);
               ?>
               <h3><?php echo $number_of_account; ?></h3>
               <p>Total Accounts</p>
            </div>

            <div class="box">
               <?php
               $select_messages = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
               $number_of_messages = mysqli_num_rows($select_messages);
               ?>
               <h3><?php echo $number_of_messages; ?></h3>
               <p>New Messages</p>
            </div>

            <div class="box">
               <?php
               $select_messages = mysqli_query($conn, "SELECT * FROM `carrier_guidence_appoinment`") or die('query failed');
               $number_of_messages = mysqli_num_rows($select_messages);
               ?>
               <h3><?php echo $number_of_messages; ?></h3>
               <p>New Appoinments</p>
            </div>

            <div class="box">
               <?php
               $total_completed = 0;
               $select_completed = mysqli_query($conn, "SELECT total_price FROM `orders` WHERE payment_status = 'completed'") or die('query failed');
               if (mysqli_num_rows($select_completed) > 0) {
                  while ($fetch_completed = mysqli_fetch_assoc($select_completed)) {
                     $total_price = $fetch_completed['total_price'];
                     $total_completed += $total_price;
                  }
                  ;
               }
               ;
               ?>
               <h3>Rs<?php echo $total_completed; ?>/-</h3>
               <p>Completed Payments</p>
            </div>

            <div class="box">
               <?php
               $total_pendings = 0;
               $select_pending = mysqli_query($conn, "SELECT total_price FROM `orders` WHERE payment_status = 'pending'") or die('query failed');
               if (mysqli_num_rows($select_pending) > 0) {
                  while ($fetch_pendings = mysqli_fetch_assoc($select_pending)) {
                     $total_price = $fetch_pendings['total_price'];
                     $total_pendings += $total_price;
                  }
                  ;
               }
               ;
               ?>
               <h3>Rs<?php echo $total_pendings; ?>/-</h3>
               <p>Total Pendings</p>
            </div>


         </div>

         </div>
      </section>

      <h1 style="text-align: center; color: maroon; margin-top: 50px; font-size: 48px;">Analytics Overview</h1>

      <div id="chartsWrapper">
         <div class="chart-container"><canvas id="jobTypeChart"></canvas></div>
         <div class="chart-container"><canvas id="paymentChart"></canvas></div>
         <div class="chart-container"><canvas id="userTypeChart"></canvas></div>
         <div class="chart-container"><canvas id="orderProductChart"></canvas></div>
         <div class="chart-container"><canvas id="messageAppChart"></canvas></div>
      </div>
   </section>

   <script>
      let paymentChart, userTypeChart, orderProductChart, messageAppChart, jobTypeChart;

      function fetchAndRenderCharts() {
         $.ajax({
            url: 'fetch_dashboard_data.php',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
               // Destroy previous charts if they exist
               if (paymentChart) paymentChart.destroy();
               if (userTypeChart) userTypeChart.destroy();
               if (orderProductChart) orderProductChart.destroy();
               if (messageAppChart) messageAppChart.destroy();
               if (jobTypeChart) jobTypeChart.destroy();

               // Job Type Pie Chart
               const jobTypeCtx = document.getElementById('jobTypeChart').getContext('2d');
               jobTypeChart = new Chart(jobTypeCtx, {
                  type: 'pie',
                  data: {
                     labels: ['Full-Time', 'Part-Time'],
                     datasets: [{
                        label: 'Job Type Count',
                        data: [data.full_time_count, data.part_time_count],
                        backgroundColor: ['#3498db', '#9b59b6']
                     }]
                  },
                  options: {
                     responsive: true,
                     plugins: {
                        legend: { position: 'bottom' },
                        title: {
                           display: true,
                           text: 'Full-Time vs Part-Time Jobs'
                        }
                     }
                  }
               });

               // Payment Pie Chart
               const paymentCtx = document.getElementById('paymentChart').getContext('2d');
               paymentChart = new Chart(paymentCtx, {
                  type: 'pie',
                  data: {
                     labels: ['Pending', 'Completed'],
                     datasets: [{
                        label: 'Payments',
                        data: [data.pending_total, data.completed_total],
                        backgroundColor: ['#f39c12', '#27ae60']
                     }]
                  },
                  options: {
                     responsive: true,
                     plugins: {
                        legend: { position: 'bottom' },
                        title: {
                           display: true,
                           text: 'Payment Status'
                        }
                     }
                  }
               });

               // User Type Pie Chart
               const userTypeCtx = document.getElementById('userTypeChart').getContext('2d');
               userTypeChart = new Chart(userTypeCtx, {
                  type: 'pie',
                  data: {
                     labels: ['Admins', 'Users', 'Counselors', 'Recruiters'],
                     datasets: [{
                        label: 'User Roles',
                        data: [
                           data.user_counts.admin,
                           data.user_counts.user,
                           data.user_counts['career_counselor'],
                           data.user_counts.recruiter
                        ],
                        backgroundColor: ['#2980b9', '#8e44ad', '#16a085', '#ee8701']
                     }]
                  },
                  options: {
                     responsive: true,
                     plugins: {
                        legend: { position: 'bottom' },
                        title: {
                           display: true,
                           text: 'User Role Distribution'
                        }
                     }
                  }
               });

               // Orders vs Products Pie Chart
               const orderProductCtx = document.getElementById('orderProductChart').getContext('2d');
               orderProductChart = new Chart(orderProductCtx, {
                  type: 'pie',
                  data: {
                     labels: ['Orders', 'Products'],
                     datasets: [{
                        label: 'Count',
                        data: [data.orders_count, data.products_count],
                        backgroundColor: ['#c0392b', '#f1c40f']
                     }]
                  },
                  options: {
                     responsive: true,
                     plugins: {
                        legend: { position: 'bottom' },
                        title: {
                           display: true,
                           text: 'Orders vs Products'
                        }
                     }
                  }
               });

               // Messages vs Appointments Pie Chart
               const msgAppCtx = document.getElementById('messageAppChart').getContext('2d');
               messageAppChart = new Chart(msgAppCtx, {
                  type: 'pie',
                  data: {
                     labels: ['Messages', 'Appointments'],
                     datasets: [{
                        label: 'Count',
                        data: [data.messages_count, data.appointments_count],
                        backgroundColor: ['#34495e', '#2ecc71']
                     }]
                  },
                  options: {
                     responsive: true,
                     plugins: {
                        legend: { position: 'bottom' },
                        title: {
                           display: true,
                           text: 'Messages vs Appointments'
                        }
                     }
                  }
               });
            },
            error: function (xhr, status, error) {
               console.error('Error fetching data:', status, error);
               alert('Error loading dashboard data. Please try again later.');
            }
         });
      }

      fetchAndRenderCharts(); // Load on page
      setInterval(fetchAndRenderCharts, 10000); // Refresh every 10 seconds (adjust as needed)
   </script>

   <div style="text-align:center; margin: 50px 0;">
      <a href="download_analytics_report.php" class="btn" style="
      padding: 15px 30px;
      background: maroon;
      color: white;
      text-decoration: none;
      font-size: 18px;
      border-radius: 5px;
   ">
         <i class="fas fa-download"></i> Download Analytical Report
      </a>
   </div>



</body>

</html>