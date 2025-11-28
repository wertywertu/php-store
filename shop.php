<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (isset($_POST['add_to_cart'])) {

   if (empty($user_id)) {
      header('Location: login.php');
      exit;
   }

   $pid     = trim($_POST['pid'] ?? '');
   $p_name  = trim($_POST['p_name'] ?? '');
   $p_price = trim($_POST['p_price'] ?? '');
   $p_image = trim($_POST['p_image'] ?? '');
   $p_qty   = trim($_POST['p_qty'] ?? '1');

   $p_qty = (int)$p_qty;
   if ($p_qty < 1) {
      $p_qty = 1;
   }

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if ($check_cart_numbers->rowCount() > 0) {
      $message[] = 'Already added to cart!';
   } else {
      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'Added to cart!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="p-category">
   <a href="category.php?category=bricks">Bricks</a>
   <a href="category.php?category=blocks">Building blocks</a>
   <a href="category.php?category=plasterboard">Plasterboard</a>
   <a href="category.php?category=mixes">Building mixes</a>
</section>

<section class="products">

   <h1 class="title">Latest products</h1>

   <form action="" method="GET" class="products-filter">
      <label for="sort">Sort by price:</label>
      <select name="sort" id="sort" onchange="this.form.submit()">
         <option value="">Default</option>
         <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] === 'price_asc') ? 'selected' : '' ?>>
            Price: low to high
         </option>
         <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] === 'price_desc') ? 'selected' : '' ?>>
            Price: high to low
         </option>
      </select>
   </form>

   <div class="box-container">
      <?php
         $sort = $_GET['sort'] ?? '';
         $orderBy = '';

         if ($sort === 'price_asc') {
            $orderBy = ' ORDER BY price ASC';
         } elseif ($sort === 'price_desc') {
            $orderBy = ' ORDER BY price DESC';
         }

         $select_products = $conn->prepare("SELECT * FROM `products`" . $orderBy);
         $select_products->execute();

         if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
      ?>
      <form action="" class="box" method="POST">
         <div class="price"><span><?= htmlspecialchars($fetch_products['price'], ENT_QUOTES, 'UTF-8'); ?></span>$</div>
         <a href="view_page.php?pid=<?= (int)$fetch_products['id']; ?>" class="fas fa-eye"></a>
         <img src="uploaded_img/<?= htmlspecialchars($fetch_products['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
         <div class="name"><?= htmlspecialchars($fetch_products['name'], ENT_QUOTES, 'UTF-8'); ?></div>
         <input type="hidden" name="pid" value="<?= (int)$fetch_products['id']; ?>">
         <input type="hidden" name="p_name" value="<?= htmlspecialchars($fetch_products['name'], ENT_QUOTES, 'UTF-8'); ?>">
         <input type="hidden" name="p_price" value="<?= htmlspecialchars($fetch_products['price'], ENT_QUOTES, 'UTF-8'); ?>">
         <input type="hidden" name="p_image" value="<?= htmlspecialchars($fetch_products['image'], ENT_QUOTES, 'UTF-8'); ?>">
         <input type="number" min="1" value="1" name="p_qty" class="qty">
         <input type="submit" value="Add to cart" class="btn" name="add_to_cart">
      </form>
      <?php
            }
         } else {
            echo '<p class="empty">No products added yet!</p>';
         }
      ?>
   </div>

</section>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
