<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
   exit; // It's good practice to exit after a redirect.
}

if (isset($_POST['update'])) {
   $pid = $_POST['pid'] ?? null; // Handle potential undefined index
   $name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
   $price = htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES, 'UTF-8');
   $details = htmlspecialchars($_POST['details'] ?? '', ENT_QUOTES, 'UTF-8');
   $category = htmlspecialchars($_POST['category'] ?? '', ENT_QUOTES, 'UTF-8'); // Capture selected category

   $update_product = $conn->prepare("UPDATE `products` SET name = ?, price = ?, details = ?, category = ? WHERE id = ?");
   $update_product->execute([$name, $price, $details, $category, $pid]);

   $message[] = 'Product updated successfully!';

   // Handle image updates for three images
   for ($i = 1; $i <= 3; $i++) {
       $old_image = $_POST["old_image_0$i"];
       $image = htmlspecialchars($_FILES["image_0$i"]['name'] ?? '', ENT_QUOTES, 'UTF-8');
       $image_size = $_FILES["image_0$i"]['size'];
       $image_tmp_name = $_FILES["image_0$i"]['tmp_name'];
       $image_folder = '../uploaded_img/' . $image;

       if (!empty($image)) {
           if ($image_size > 2000000) {
               $message[] = "Image $i size is too large!";
           } else {
               $update_image = $conn->prepare("UPDATE `products` SET image_0$i = ? WHERE id = ?");
               $update_image->execute([$image, $pid]);
               move_uploaded_file($image_tmp_name, $image_folder);
               unlink('../uploaded_img/' . $old_image);
               $message[] = "Image $i updated successfully!";
           }
       }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="update-product">

   <h1 class="heading">Update Product</h1>

   <?php
      $update_id = $_GET['update'] ?? null; // Handle potential undefined index
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $select_products->execute([$update_id]);
      if ($select_products->rowCount() > 0) {
         while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
      <input type="hidden" name="old_image_01" value="<?= $fetch_products['image_01']; ?>">
      <input type="hidden" name="old_image_02" value="<?= $fetch_products['image_02']; ?>">
      <input type="hidden" name="old_image_03" value="<?= $fetch_products['image_03']; ?>">
      
      <div class="image-container">
         <div class="main-image">
            <img src="../uploaded_img/<?= $fetch_products['image_01']; ?>" alt="">
         </div>
         <div class="sub-image">
            <img src="../uploaded_img/<?= $fetch_products['image_01']; ?>" alt="">
            <img src="../uploaded_img/<?= $fetch_products['image_02']; ?>" alt="">
            <img src="../uploaded_img/<?= $fetch_products['image_03']; ?>" alt="">
         </div>
      </div>

      <span>Update Name</span>
      <input type="text" name="name" required class="box" maxlength="100" placeholder="Enter product name" value="<?= $fetch_products['name']; ?>">

      <span>Update Price</span>
      <input type="number" name="price" required class="box" min="0" max="9999999999" placeholder="Enter product price" onkeypress="if(this.value.length == 10) return false;" value="<?= $fetch_products['price']; ?>">

      <span>Update Details</span>
      <textarea name="details" class="box" required cols="30" rows="10"><?= $fetch_products['details']; ?></textarea>

      <span>Update Category</span>
      <select name="category" class="box" required>
         <option value="Shapes" <?= $fetch_products['category'] == 'Shapes' ? 'selected' : ''; ?>>Shapes</option>
         <option value="Color" <?= $fetch_products['category'] == 'Color' ? 'selected' : ''; ?>>Color</option>
         <option value="Scent" <?= $fetch_products['category'] == 'Scent' ? 'selected' : ''; ?>>Scent</option>
         <option value="Durability" <?= $fetch_products['category'] == 'Durability' ? 'selected' : ''; ?>>Durability</option>
         <option value="Size" <?= $fetch_products['category'] == 'Size' ? 'selected' : ''; ?>>Size</option>
      </select>

      <span>Update Image 01</span>
      <input type="file" name="image_01" accept="image/jpg, image/jpeg, image/png, image/webp" class="box">
      
      <span>Update Image 02</span>
      <input type="file" name="image_02" accept="image/jpg, image/jpeg, image/png, image/webp" class="box">
      
      <span>Update Image 03</span>
      <input type="file" name="image_03" accept="image/jpg, image/jpeg, image/png, image/webp" class="box">
      
      <div class="flex-btn">
         <input type="submit" name="update" class="btn" value="Update">
         <a href="products.php" class="option-btn">Go Back</a>
      </div>
   </form>
   
   <?php
         }
      } else {
         echo '<p class="empty">No product found!</p>';
      }
   ?>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
