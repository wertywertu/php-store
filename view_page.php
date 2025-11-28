<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    if (empty($user_id)) {
        header('Location: login.php');
        exit;
    }

    $pid     = $_POST['pid']     ?? '';
    $p_name  = $_POST['p_name']  ?? '';
    $p_price = $_POST['p_price'] ?? '';
    $p_image = $_POST['p_image'] ?? '';
    $p_qty   = $_POST['p_qty']   ?? '1';

    $pid     = trim($pid);
    $p_name  = trim($p_name);
    $p_price = trim($p_price);
    $p_image = trim($p_image);
    $p_qty   = (int) $p_qty;

    if ($p_qty < 1) {
        $p_qty = 1;
    }

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);

    if ($check_cart_numbers->rowCount() > 0) {
        $message[] = 'already added to cart!';
    } else {
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
        $message[] = 'added to cart!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick View</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="quick-view-section">
   <h1 class="title">Quick View</h1>

   <?php
   if (!isset($_GET['pid'])) {
       echo '<p class="empty">No product selected!</p>';
   } else {
       $pid = $_GET['pid'];
       $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
       $select_products->execute([$pid]);

       if ($select_products->rowCount() > 0) {
           while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
               ?>
               <form action="" method="POST" class="quick-view-box">
                  <div class="image-wrapper">
                     <img src="uploaded_img/<?= htmlspecialchars($fetch_products['image'], ENT_QUOTES, 'UTF-8'); ?>" 
                          alt="<?= htmlspecialchars($fetch_products['name'], ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="quick-view-info">
                     <div class="name"><?= htmlspecialchars($fetch_products['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                     <div class="price">$<span><?= htmlspecialchars($fetch_products['price'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                     <div class="description">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                     </div>

                     <input type="hidden" name="pid" value="<?= (int)$fetch_products['id']; ?>">
                     <input type="hidden" name="p_name" value="<?= htmlspecialchars($fetch_products['name'], ENT_QUOTES, 'UTF-8'); ?>">
                     <input type="hidden" name="p_price" value="<?= htmlspecialchars($fetch_products['price'], ENT_QUOTES, 'UTF-8'); ?>">
                     <input type="hidden" name="p_image" value="<?= htmlspecialchars($fetch_products['image'], ENT_QUOTES, 'UTF-8'); ?>">

                     <input type="number" name="p_qty" min="1" value="1" class="qty">
                     <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
                  </div>
               </form>
               <?php
           }
       } else {
           echo '<p class="empty">No products found!</p>';
       }
   }
   ?>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
