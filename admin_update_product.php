<?php

@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'] ?? null;

if(isset($_POST['update_product'])){

    $pid = intval($_POST['pid']);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $price = floatval($_POST['price']);
    $price = number_format($price, 2, '.', '');
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES, 'UTF-8');

    $image = $_FILES['image']['name'] ?? '';
    $image_size = $_FILES['image']['size'] ?? 0;
    $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';
    $image_folder = 'uploaded_img/' . $image;
    $old_image = $_POST['old_image'] ?? '';

    $update_product = $conn->prepare("UPDATE `products` SET name = ?, category = ?, price = ? WHERE id = ?");
    $update_product->execute([$name, $category, $price, $pid]);

    if(!empty($image)){
        if($image_size <= 2000000){
            $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
            $update_image->execute([$image, $pid]);

            if($update_image){
                move_uploaded_file($image_tmp_name, $image_folder);
                if(!empty($old_image) && file_exists('uploaded_img/' . $old_image)){
                    unlink('uploaded_img/' . $old_image);
                }
            }
        }
    }

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">

</head>

<body>

   <?php include 'admin_header.php'; ?>

   <section class="update-product">

      <h1 class="title">Update product</h1>

      <?php
      $update_id = $_GET['update'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $select_products->execute([$update_id]);
      if ($select_products->rowCount() > 0) {
         while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
      ?>
            <form action="" method="post" enctype="multipart/form-data">
               <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
               <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
               <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
               <input type="text" name="name" placeholder="enter product name" required class="box" value="<?= $fetch_products['name']; ?>">
               <input type="number" name="price" min="0" step="0.01" placeholder="enter product price" required class="box" value="<?= $fetch_products['price']; ?>">
               <select name="category" class="box" required>
                  <option selected><?= $fetch_products['category']; ?></option>
                  <option value="blocks">Building blocks</option>
                  <option value="mixes">Building mixes</option>
                  <option value="bricks">Bricks</option>
                  <option value="plasterboard">Plasterboard</option>
               </select>
               <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
               <div class="flex-btn">
                  <input type="submit" class="btn" value="Update product" name="update_product">
                  <a href="admin_products.php" class="option-btn">Go back</a>
               </div>
            </form>
      <?php
         }
      } else {
         echo '<p class="empty">no products found!</p>';
      }
      ?>

   </section>

   <script src="js/script.js"></script>

</body>

</html>