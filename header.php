<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="flex">

      <a href="home.php" class="logo">Constru<span>ction</span></a>

      <nav class="navbar">
         <a href="home.php">Home</a>
         <a href="shop.php">Shop</a>
         <a href="orders.php">Orders</a>
         <a href="about.php">About</a>
         <a href="contact.php">Contact</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <a href="search_page.php" class="fas fa-search"></a>
         <?php
            if(isset($user_id)){
               $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
               $count_cart_items->execute([$user_id]);
               ?>
               <a href="cart.php">
                  <i class="fas fa-shopping-cart"></i>
                  <span>(<?= $count_cart_items->rowCount(); ?>)</span>
               </a>
               <?php
            }
         ?>
      </div>

      <div class="profile">
         <?php if(isset($user_id)): ?>
            <?php
               $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
               $select_profile->execute([$user_id]);
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
            <p><?= htmlspecialchars($fetch_profile['name']); ?></p>
            <a href="user_profile_update.php" class="btn">Update profile</a>
            <a href="logout.php" class="delete-btn">Logout</a>
         <?php else: ?>
            <div class="flex-btn">
               <a href="login.php" class="option-btn">Login</a>
               <a href="register.php" class="option-btn">Register</a>
            </div>
         <?php endif; ?>
      </div>

   </div>

</header>
