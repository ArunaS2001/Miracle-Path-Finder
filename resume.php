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
   <title>Resume</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      .canva-box {
         background: #f8f8f8;
         padding: 30px;
         margin: 30px auto;
         max-width: 900px;
         text-align: center;
         border-left: 6px solid #6a0dad;
         border-radius: 6px;
      }

      .canva-box h2 {
         color: #6a0dad;
         margin-bottom: 10px;
      }

      .canva-box p {
         font-size: 16px;
         margin-bottom: 20px;
      }

      .canva-btn {
         display: inline-block;
         padding: 12px 25px;
         background-color: #6a0dad;
         color: #fff;
         text-decoration: none;
         border-radius: 5px;
         font-weight: bold;
      }

      .canva-btn:hover {
         background-color: #5a0099;
      }
   </style>
</head>

<body>

   <?php include 'header.php'; ?>

   <div class="heading">
      <h3>Resume Templates</h3>
      <p><a href="home.php">home</a></p>
   </div>

   <!-- ✅ NEW CANVA RESUME SECTION -->
   <section class="products">

      <div class="canva-box">
         <h2>🎨 Create Your Resume with Canva</h2>
         <p>
            Build a professional resume using Canva’s free resume builder.
            Choose from modern templates and download your CV easily.
         </p>

         <a href="https://www.canva.com/create/resumes/" target="_blank" class="canva-btn">
            Create Resume using Canva
         </a>
      </div>

   </section>

   <!-- EXISTING RESUME TEMPLATES / PRODUCTS -->
   <section class="products">

      <h1 class="title">Available Resume Templates</h1>

      <div class="box-container">

         <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');

         if (mysqli_num_rows($select_products) > 0) {
            while ($fetch_products = mysqli_fetch_assoc($select_products)) {
               ?>
               <form action="" method="post" class="box">
                  <img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
                  <div class="name"><?php echo $fetch_products['name']; ?></div>
                  <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>

                  <input type="number" min="1" name="product_quantity" value="1" class="qty">
                  <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
                  <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
                  <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">

                  <input type="submit" value="add to cart" name="add_to_cart" class="btn">
               </form>
               <?php
            }
         } else {
            echo '<p class="empty">No resume templates added yet!</p>';
         }
         ?>
      </div>

   </section>

   <?php include 'footer.php'; ?>

   <script src="js/script.js"></script>

</body>

</html>