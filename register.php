<?php
@include 'config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

   $name  = $_POST['name']  ?? '';
   $email = $_POST['email'] ?? '';
   $pass  = $_POST['pass']  ?? '';
   $cpass = $_POST['cpass'] ?? '';

   $name  = trim($name);
   $email = trim($email);
   $pass  = trim($pass);
   $cpass = trim($cpass);

   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message[] = 'Invalid email address!';
   } elseif ($pass !== $cpass) {
      $message[] = 'Confirm password not matched!';
   } else {

      $select = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
      $select->execute([$email]);

      if ($select->rowCount() > 0) {
         $message[] = 'User email already exist!';
      } else {

         $password_hash = password_hash($pass, PASSWORD_DEFAULT);

         $insert = $conn->prepare("INSERT INTO `users`(name, email, password, user_type) VALUES(?,?,?,?)");
         $user_type = 'user';
         $insert->execute([$name, $email, $password_hash, $user_type]);

         $message[] = 'Registration successful! You can now login.';
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
if (isset($message)) {
   foreach ($message as $msg) {
      echo '
      <div class="message">
         <span>'.htmlspecialchars($msg, ENT_QUOTES, 'UTF-8').'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<section class="form-container">

   <form action="" enctype="multipart/form-data" method="POST">
      <h3>Register now</h3>
      <input type="text" name="name" class="box" placeholder="Enter your name" required>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="password" name="cpass" class="box" placeholder="Confirm your password" required>
      <input type="submit" value="Register now" class="btn" name="submit">
      <p>Already have an account? <a href="login.php">Login now</a></p>
   </form>

</section>

</body>
</html>
