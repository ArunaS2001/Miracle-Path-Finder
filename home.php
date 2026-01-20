<?php

// Include the configuration file
include 'config.php';

// Start a session to manage user sessions
session_start();

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Redirect to login page if the user is not logged in
if (!isset($user_id)) {
   header('location:login.php');
}

// Check if the form to add a product to the cart is submitted
if (isset($_POST['add_to_cart'])) {

   // Get product details from the form
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   // Check if the product is already in the cart for the specific user
   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   // If the product is already in the cart, display a message
   if (mysqli_num_rows($check_cart_numbers) > 0) {
      $message[] = 'already added to cart!';
   } else {
      // If the product is not in the cart, insert it into the cart table
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, quantity, image) VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
      $message[] = 'product added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <!-- Font Awesome CDN link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'header.php'; ?>

   <section class="home">

      <div class="content">
         <h3>MIRACLE PATH FINDER</h3>
         <p>"Welcome to Miracle Path Finder — your gateway to career breakthroughs.<br />
            We connect ambitious individuals with opportunities that match their unique potential. Whether you're a job
            seeker ready to level up or an employer seeking top talent, our platform is designed to streamline the
            journey. From smart search tools to real-time inquiries and feedback, we make finding the right path simple
            and impactful. Ditch the hassle, embrace your future. Discover your next move with Miracle Path Finder."</p>
         <a href="about.php" class="white-btn">discover more</a>
      </div>

   </section>

   <section class="products">
      <h1 class="title">Latest Job Posts</h1>

      <div class="box-container">
         <?php
         // Retrieve and display the latest 6 job posts
         $select_jobs = mysqli_query($conn, "SELECT * FROM `job_post` ORDER BY post_date DESC LIMIT 6") or die('query failed');
         if (mysqli_num_rows($select_jobs) > 0) {
            while ($fetch_job = mysqli_fetch_assoc($select_jobs)) {
               ?>
               <div class="box">
                  <h3><?php echo $fetch_job['position']; ?> (<?php echo ucfirst($fetch_job['type']); ?>)</h3>
                  <p><strong>Company:</strong> <?php echo $fetch_job['com_name']; ?></p>
                  <p><strong>Vacancies:</strong> <?php echo $fetch_job['no_vacancies']; ?></p>
                  <p><strong>Deadline:</strong> <?php echo $fetch_job['deadline']; ?></p>
                  <p><strong>Posted on:</strong> <?php echo $fetch_job['post_date']; ?></p>
                  <p><?php echo $fetch_job['description']; ?></p>

               </div>
               <?php
            }
         } else {
            echo '<p class="empty">No job vacancies available at the moment. Please stay tuned!</p>';
         }
         ?>
      </div>


   </section>

   <section class="products">

      <h1 class="title">New Arrivals</h1>

      <div class="box-container">

         <?php
         // Retrieve and display the latest 6 products
         $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 6") or die('query failed');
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
            echo '<p class="empty">No vacancies added yet! Please stay with us...</p>';
         }
         ?>
      </div>



   </section>

   <section class="about">

      <div class="flex">

         <div class="image">
            <img src="images/image_mpf07.jpg" alt="">
         </div>

         <div class="content">
            <h3>about us</h3>
            <p>Miracle Path Finder is your trusted companion in navigating the complex journey of career
               development and job hunting. Our platform is designed to empower job seekers by providing a
               comprehensive suite of tools and resources that simplify and enhance the job search experience.
            </p>
            <a href="about.php" class="btn">read more</a>
         </div>

      </div>

   </section>

   <section class="home-contact">

      <div class="content">
         <h3>Feedback and Inquiries</h3>
         <p>
            Drop us a message now if you have any inquiry or if you
            satisfied with our service please left a valuable feedback.
         </p>
         <a href="contact.php" class="white-btn">contact us</a>
      </div>

   </section>

   <?php include 'footer.php'; ?>

   <!-- Custom JS file link  -->
   <script src="js/script.js"></script>

   <!-- Chat Button -->
<button id="chatBtn" class="chat-btn">💬</button>

<!-- Chat Popup -->
<div id="chatPopup" class="chat-popup">
    <div class="chat-header">AI Chatbot</div>
    <div id="chatMessages" class="chat-messages"></div>
    <div class="chat-input-container">
        <input id="chatInput" type="text" placeholder="Type a message..." />
        <button id="sendBtn">Send</button>
    </div>
</div>

<!-- Chatbot Styles -->
<style>
.chat-btn {
    position: fixed; bottom: 20px; right: 20px; z-index:1000;
    width: 60px; height: 60px; border-radius:50%; border:none;
    background:#f39c12; color:white; font-size:28px; cursor:pointer;
}
.chat-popup {
    display:none; position: fixed; bottom: 90px; right: 20px;
    width: 350px; height: 450px; background:white; border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.3); flex-direction: column;
    display:flex; flex-direction: column; overflow:hidden;
}
.chat-header {
    background:#f39c12; color:white; padding:10px; font-weight:bold;
}
.chat-messages {
    flex:1; padding:10px; overflow-y:auto; font-size:14px;
}
.chat-input-container { display:flex; padding:10px; }
#chatInput { flex:1; padding:8px; border:1px solid #ccc; border-radius:5px; }
#sendBtn { margin-left:5px; padding:8px 12px; background:#f39c12; border:none; color:white; border-radius:5px; cursor:pointer; }
.bot-typing { font-style: italic; color: gray; margin:5px 0; }
</style>

<!-- Chatbot JS -->
<script>
const chatBtn = document.getElementById('chatBtn');
const chatPopup = document.getElementById('chatPopup');
const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');
const sendBtn = document.getElementById('sendBtn');

function addMessage(content, sender='user') {
    const div = document.createElement('div');
    div.innerHTML = `<b>${sender === 'user' ? 'You' : 'Bot'}:</b> ${content}`;
    if(sender === 'bot') div.classList.add('bot-message');
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function sendMessage(msg){
    if(!msg.trim()) return;
    addMessage(msg, 'user');
    chatInput.value = '';

    // Show typing animation
    const typingDiv = document.createElement('div');
    typingDiv.classList.add('bot-typing');
    typingDiv.textContent = 'Bot is typing...';
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Send message to PHP
    fetch('chat_api.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({message: msg})
    })
    .then(res => res.json())
    .then(data => {
        typingDiv.remove();
        addMessage(data.reply, 'bot');
    })
    .catch(err => {
        typingDiv.remove();
        addMessage('Error contacting server.', 'bot');
    });
}

// Toggle chat popup
chatBtn.addEventListener('click', () => {
    chatPopup.style.display = chatPopup.style.display === 'none' ? 'flex' : 'none';

    // Send initial greeting if chat is empty
    if(chatMessages.innerHTML.trim() === ''){
        sendMessage(''); // empty triggers default greeting from PHP
    }
});

// Send on button click
sendBtn.addEventListener('click', () => sendMessage(chatInput.value));
// Send on Enter
chatInput.addEventListener('keypress', e => { if(e.key==='Enter') sendMessage(chatInput.value); });
</script>

</body>

</html>