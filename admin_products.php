<?php

@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;

if(isset($_POST['add_product'])){

    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $price = floatval($_POST['price']);
    $price = number_format($price, 2, '.', '');
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES, 'UTF-8');

    $image = $_FILES['image']['name'] ?? '';
    $image_size = $_FILES['image']['size'] ?? 0;
    $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';
    $image_folder = 'uploaded_img/' . $image;

    $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
    $select_products->execute([$name]);

    if($select_products->rowCount() > 0){
        $message[] = 'Product name already exists!';
    } else {
        $insert_products = $conn->prepare("INSERT INTO `products`(name, category, price, image) VALUES(?,?,?,?)");
        $insert_products->execute([$name, $category, $price, $image]);

        if($insert_products && $image_size <= 2000000){
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    }
}

if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $select_delete_image = $conn->prepare("SELECT image FROM `products` WHERE id = ?");
    $select_delete_image->execute([$delete_id]);
    $fetch_delete_image = $select_delete_image->fetch(PDO::FETCH_ASSOC);

    if(!empty($fetch_delete_image['image']) && file_exists('uploaded_img/' . $fetch_delete_image['image'])){
        unlink('uploaded_img/' . $fetch_delete_image['image']);
    }

    $delete_products = $conn->prepare("DELETE FROM `products` WHERE id = ?");
    $delete_products->execute([$delete_id]);

    $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
    $delete_cart->execute([$delete_id]);

    header('location:admin_products.php');
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">

</head>

<body>

   <?php include 'admin_header.php'; ?>

   <section class="add-products">

      <h1 class="title">Add new product</h1>

      <form action="" method="POST" enctype="multipart/form-data">
         <div class="flex">
            <div class="inputBox">
               <input type="text" name="name" class="box" required placeholder="Enter product name">
               <select name="category" class="box" required>
                  <option value="" selected disabled>Select category</option>
                  <option value="blocks">Building blocks</option>
                  <option value="mixes">Building mixes</option>
                  <option value="bricks">Bricks</option>
                  <option value="plasterboard">Plasterboard</option>
               </select>
            </div>
            <div class="inputBox">
               <input type="number" min="0" step="0.01" name="price" class="box" required placeholder="Enter product price">
               <input type="file" name="image" required class="box" accept="image/jpg, image/jpeg, image/png">
            </div>
         </div>
         <input type="submit" class="btn" value="Add product" name="add_product">
      </form>

   </section>

   <section class="show-products">

      <h1 class="title">Products added</h1>

      <div class="box-container">

         <?php
         $show_products = $conn->prepare("SELECT * FROM `products`");
         $show_products->execute();
         if ($show_products->rowCount() > 0) {
            while ($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <div class="box">
                  <div class="price"><?= $fetch_products['price']; ?>$</div>
                  <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                  <div class="name"><?= $fetch_products['name']; ?></div>
                  <div class="cat"><?= $fetch_products['category']; ?></div>
                  <div class="flex-btn">
                     <a href="admin_update_product.php?update=<?= $fetch_products['id']; ?>" class="option-btn">Update</a>
                     <a href="admin_products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
                  </div>
               </div>
         <?php
            }
         } else {
            echo '<p class="empty">No products added yet!</p>';
         }
         ?>

      </div>

   </section>

   <script src="js/script.js"></script>

</body>

</html>