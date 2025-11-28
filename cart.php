<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (isset($_GET['delete'])) {
   $delete_id = intval($_GET['delete']);
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
   $delete_cart_item->execute([$delete_id]);
   header('Location: cart.php');
   exit;
}

if (isset($_GET['delete_all'])) {
   if ($user_id) {
      $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
      $delete_cart_item->execute([$user_id]);
   }
   header('Location: cart.php');
   exit;
}

if (isset($_POST['update_qty'])) {
   $cart_id = intval($_POST['cart_id'] ?? 0);
   $p_qty = max(1, intval($_POST['p_qty'] ?? 1));
   $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
   $update_qty->execute([$p_qty, $cart_id]);

   header('Location: cart.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width,initial-scale=1">
   <title>Shopping cart</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

   <?php include 'header.php'; ?>

   <section class="shopping-cart">

      <h1 class="title">Shopping cart</h1>

      <?php
      $grand_total = 0.0;
      $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
      $select_cart->execute([$user_id]);
      $has_items = $select_cart->rowCount() > 0;
      ?>

      <div class="cart-layout">

         <div class="box-container">
            <?php
            if ($has_items) {
               while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                  $price = isset($fetch_cart['price']) ? (float)$fetch_cart['price'] : 0.0;
                  $qty   = isset($fetch_cart['quantity']) ? (int)$fetch_cart['quantity'] : 1;

                  $sub_total = $price * $qty;
                  $grand_total += $sub_total;
            ?>
                  <form action="" method="POST" class="box">
                     <a
                        href="cart.php?delete=<?= intval($fetch_cart['id']); ?>"
                        class="fas fa-times"
                        onclick="return confirm('delete this from cart?');">
                     </a>

                     <div class="cart-item-main">
                        <div class="cart-item-info">
                           <?php
                           $imgPath = 'uploaded_img/' . ($fetch_cart['image'] ?? '');
                           if ($fetch_cart['image'] && file_exists($imgPath)):
                           ?>
                              <img src="<?= htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>" alt="">
                           <?php else: ?>
                              <img src="images/no-image.png" alt="">
                           <?php endif; ?>
                           <div class="text">
                              <div class="name"><?= htmlspecialchars($fetch_cart['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                              <div class="price">$<?= number_format($price, 2); ?></div>
                           </div>
                        </div>

                        <div class="cart-item-actions">
                           <input type="hidden" name="cart_id" value="<?= intval($fetch_cart['id']); ?>">
                           <div class="flex-btn">
                              <input type="number" min="1" value="<?= $qty; ?>" class="qty" name="p_qty">
                              <input type="submit" value="update" name="update_qty" class="option-btn">
                           </div>
                           <div class="sub-total">
                              Subtotal: <span><?= number_format($sub_total, 2); ?>$</span>
                           </div>
                        </div>
                     </div>
                  </form>
            <?php
               }
            } else {
               echo '<p class="empty">Your cart is empty</p>';
            }
            ?>
         </div>

         <div class="cart-total">
            <p>Total: <span><?= number_format($grand_total, 2); ?>$</span></p>
            <a href="cart.php?delete_all" class="delete-btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>">Delete all</a>
            <a href="checkout.php" class="btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>">Proceed to checkout</a>
         </div>

      </div>

   </section>

   <?php include 'footer.php'; ?>

   <script src="js/script.js"></script>

</body>

</html>