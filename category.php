<?php

@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (isset($_POST['add_to_cart'])) {

    if (!$user_id) {
        header('Location: login.php');
        exit;
    }

    $pid = $_POST['pid'];
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_image = $_POST['p_image'];
    $p_qty = $_POST['p_qty'];

    $pid = intval($pid);
    $p_name = htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8');
    $p_price = floatval($p_price);
    $p_image = htmlspecialchars($p_image, ENT_QUOTES, 'UTF-8');
    $p_qty = intval($p_qty);

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);

    if ($check_cart_numbers->rowCount() > 0) {
        $message[] = 'Already added to cart!';
    } else {
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'header.php'; ?>

   <section class="products">

      <?php
      $category_name = isset($_GET['category']) ? $_GET['category'] : '';
      ?>
      <h1 class="title">
         Category: <?= htmlspecialchars($category_name); ?>
      </h1>

      <form action="" method="GET" class="products-filter">
         <input type="hidden" name="category" value="<?= htmlspecialchars($category_name); ?>">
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
         $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
         $orderBy = '';

         if ($sort === 'price_asc') {
            $orderBy = ' ORDER BY price ASC';
         } elseif ($sort === 'price_desc') {
            $orderBy = ' ORDER BY price DESC';
         }

         $select_products = $conn->prepare("SELECT * FROM `products` WHERE category = ?" . $orderBy);
         $select_products->execute([$category_name]);

         if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <form action="" class="box" method="POST">
                  <div class="price"><span><?= $fetch_products['price']; ?></span>$</div>
                  <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
                  <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                  <div class="name"><?= $fetch_products['name']; ?></div>
                  <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                  <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
                  <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
                  <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
                  <input type="number" min="1" value="1" name="p_qty" class="qty">
                  <input type="submit" value="Add to cart" class="btn" name="add_to_cart">
               </form>
         <?php
            }
         } else {
            echo '<p class="empty">No products available!</p>';
         }
         ?>

      </div>

   </section>

   <?php include 'footer.php'; ?>

   <script src="js/script.js"></script>

</body>

</html>