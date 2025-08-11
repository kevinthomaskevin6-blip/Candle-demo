<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
    exit();
}

// Initialize message as an array
$message = [];

if (isset($_POST['submit'])) {
    $name = $_POST['name'] ?? '';
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

    $update_profile_name = $conn->prepare("UPDATE `admins` SET name = ? WHERE id = ?");
    $update_profile_name->execute([$name, $admin_id]);

    $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709'; // Default empty password
    $prev_pass = $_POST['prev_pass'] ?? ''; // Handle potential undefined index
    $old_pass = sha1($_POST['old_pass'] ?? ''); // Ensure it's defined
    $old_pass = htmlspecialchars($old_pass, ENT_QUOTES, 'UTF-8');
    $new_pass = sha1($_POST['new_pass'] ?? '');
    $new_pass = htmlspecialchars($new_pass, ENT_QUOTES, 'UTF-8');
    $confirm_pass = sha1($_POST['confirm_pass'] ?? '');
    $confirm_pass = htmlspecialchars($confirm_pass, ENT_QUOTES, 'UTF-8');

    if ($old_pass === $empty_pass) {
        $message[] = 'Please enter old password!';
    } elseif ($old_pass !== $prev_pass) {
        $message[] = 'Old password not matched!';
    } elseif ($new_pass !== $confirm_pass) {
        $message[] = 'Confirm password not matched!';
    } else {
        if ($new_pass !== $empty_pass) {
            $update_admin_pass = $conn->prepare("UPDATE `admins` SET password = ? WHERE id = ?");
            $update_admin_pass->execute([$confirm_pass, $admin_id]);
            $message[] = 'Password updated successfully!';
        } else {
            $message[] = 'Please enter a new password!';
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
   <title>Update Profile</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="update.css">
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Update Profile</h3>
      <input type="hidden" name="prev_pass" value="<?= htmlspecialchars($fetch_profile['password'], ENT_QUOTES, 'UTF-8'); ?>">
      <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['name'], ENT_QUOTES, 'UTF-8'); ?>" required placeholder="Enter your username" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="old_pass" placeholder="Enter old password" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="new_pass" placeholder="Enter new password" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="confirm_pass" placeholder="Confirm new password" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="submit" value="Update Now" class="btn" name="submit">
   </form>

   <div class="messages">
       <?php
       // Display messages if any
       if (is_array($message) && !empty($message)) { // Ensure $message is an array and not empty
           foreach ($message as $msg) {
               echo '<div class="message">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
           }
       }
       ?>
   </div>

</section>

<script src="../js/admin_script.js"></script>
   
</body>
</html>
