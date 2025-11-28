<?php
@include 'config.php';
session_start();
$user_id = $_SESSION['user_id'] ?? null;

if (isset($_POST['order'])) {

   if (!$user_id) {
      header('Location: login.php');
      exit;
   }
   $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
   $number = htmlspecialchars($_POST['number'], ENT_QUOTES, 'UTF-8');
   $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
   $method = htmlspecialchars($_POST['method'], ENT_QUOTES, 'UTF-8');
   $address = htmlspecialchars($_POST['street'] . ' ' . $_POST['city'] . ' ' . $_POST['country'] . ' - ' . $_POST['code'], ENT_QUOTES, 'UTF-8');
   $placed_on = date('d-M-Y');

   $cart_total = 0.0;
   $cart_products = [];

   $cart_query = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
   $cart_query->execute([$user_id]);
   if ($cart_query->rowCount() > 0) {
      while ($cart_item = $cart_query->fetch(PDO::FETCH_ASSOC)) {

         $name = htmlspecialchars($cart_item['name'], ENT_QUOTES, 'UTF-8');
         $qty  = (float)$cart_item['quantity'];
         $price = (float)$cart_item['price'];

         $cart_products[] = $name . ' ( ' . $qty . ' )';
         $cart_total += $price * $qty;
      }
   }

   $cart_total = round($cart_total, 2);

   $total_products = implode(', ', $cart_products);

   $order_query = $conn->prepare("SELECT * FROM `orders` WHERE name = ? AND number = ? AND email = ? AND method = ? AND address = ? AND total_products = ? AND total_price = ?");
   $order_query->execute([$name, $number, $email, $method, $address, $total_products, $cart_total]);

   if ($cart_total <= 0) {
      $message[] = 'Your cart is empty';
   } elseif ($order_query->rowCount() > 0) {
      $message[] = 'Order placed already!';
   } else {
      $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES(?,?,?,?,?,?,?,?,?)");
      $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $cart_total, $placed_on]);
      $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
      $delete_cart->execute([$user_id]);
      $message[] = 'Order placed successfully!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'header.php'; ?>

   <section class="display-orders">

      <?php
      $cart_grand_total = 0.0;
      $select_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
      $select_cart_items->execute([$user_id]);
      if ($select_cart_items->rowCount() > 0) {
         while ($fetch_cart_items = $select_cart_items->fetch(PDO::FETCH_ASSOC)) {

            $price = (float)$fetch_cart_items['price'];
            $qty   = (float)$fetch_cart_items['quantity'];

            $cart_total_price = $price * $qty;
            $cart_grand_total += $cart_total_price;
      ?>

      <?php
         }
      } else {
         echo '<p class="empty">Your cart is empty!</p>';
      }

      $cart_grand_total = round($cart_grand_total, 2);
      ?>
      <div class="grand-total">Total : <span><?= number_format($cart_grand_total, 2); ?>$</span></div>

   </section>
   <section class="checkout-orders">
      <form action="" method="POST">
         <h3>Place your order</h3>

         <div class="flex">
            <div class="inputBox">
               <span>Your name</span>
               <input type="text" name="name" placeholder="Enter your name" class="box" required>
            </div>
            <div class="inputBox">
               <span>Your number</span>
               <input type="number" name="number" placeholder="+380123456789" class="box" required>
            </div>
            <div class="inputBox">
               <span>Your email</span>
               <input type="email" name="email" placeholder="Enter your email" class="box" required>
            </div>
            <div class="inputBox">
               <span>Payment method</span>
               <select name="method" class="box" required>
                  <option value="cash on delivery">Cash on delivery</option>
                  <option value="credit card">Credit card</option>
               </select>
            </div>
            <div class="inputBox">
               <span>Address</span>
               <input type="text" name="street" placeholder="Address" class="box" required>
            </div>
            <div class="inputBox">
               <span>City</span>
               <input type="text" name="city" placeholder="City" class="box" required>
            </div>
            <div class="inputBox">
               <span>Country</span>
               <input type="text" name="country" placeholder="Country" class="box" required>
            </div>
            <div class="inputBox">
               <span>Code</span>
               <input type="number" min="0" name="code" placeholder="123456" class="box" required>
            </div>
         </div>

         <input type="submit" name="order" class="btn <?= ($cart_grand_total > 0) ? '' : 'disabled'; ?>" value="place order">
      </form>
   </section>








   <?php include 'footer.php'; ?>

   <script src="js/script.js"></script>

</body>

</html>