<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['submit'])) {
    // Sanitize inputs
    $name = filter_var($_POST['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL); // Validate email format

    if ($email === false) {
        $message[] = 'Invalid email format!';
    } else {
        // Update user profile
        $update_profile = $conn->prepare("UPDATE `users` SET name = ?, email = ? WHERE id = ?");
        $update_profile->execute([$name, $email, $user_id]);

        $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709'; // Default empty password
        $prev_pass = $_POST['prev_pass'] ?? ''; // Handle potential undefined index
        $old_pass = sha1($_POST['old_pass'] ?? '');
        $new_pass = sha1($_POST['new_pass'] ?? '');
        $cpass = sha1($_POST['cpass'] ?? '');

        if ($old_pass === $empty_pass) {
            $message[] = 'Please enter old password!';
        } elseif ($old_pass !== $prev_pass) {
            $message[] = 'Old password not matched!';
        } elseif ($new_pass !== $cpass) {
            $message[] = 'Confirm password not matched!';
        } else {
            if ($new_pass !== $empty_pass) {
                $update_admin_pass = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
                $update_admin_pass->execute([$cpass, $user_id]);
                $message[] = 'Password updated successfully!';
            } else {
                $message[] = 'Please enter a new password!';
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
   <title>Update Profile</title>
   
   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS File Link -->
   <link rel="stylesheet" href="css/home.css">
</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Update Now</h3>
      <input type="hidden" name="prev_pass" value="<?= htmlspecialchars($fetch_profile["password"], ENT_QUOTES, 'UTF-8'); ?>">
      <input type="text" name="name" required placeholder="Enter your username" maxlength="20" class="box" value="<?= htmlspecialchars($fetch_profile["name"], ENT_QUOTES, 'UTF-8'); ?>">
      <input type="email" name="email" required placeholder="Enter your email" maxlength="50" class="box" value="<?= htmlspecialchars($fetch_profile["email"], ENT_QUOTES, 'UTF-8'); ?>">
      <input type="password" name="old_pass" placeholder="Enter your old password" maxlength="20" class="box">
      <input type="password" name="new_pass" placeholder="Enter your new password" maxlength="20" class="box">
      <input type="password" name="cpass" placeholder="Confirm your new password" maxlength="20" class="box">
      <input type="submit" value="Update Now" class="btn" name="submit">
   </form>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
