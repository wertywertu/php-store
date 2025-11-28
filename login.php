<?php
@include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

   $email = $_POST['email'] ?? '';
   $pass  = $_POST['pass']  ?? '';

   $email = trim($email);
   $pass  = trim($pass);

   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message[] = 'Invalid email format!';
   } else {
      $sql = "SELECT * FROM `users` WHERE email = ? LIMIT 1";
      $stmt = $conn->prepare($sql);
      $stmt->execute([$email]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($row && password_verify($pass, $row['password'])) {

         if ($row['user_type'] === 'admin') {
            $_SESSION['admin_id'] = $row['id'];
            header('Location: admin_page.php');
            exit;
         } elseif ($row['user_type'] === 'user') {
            $_SESSION['user_id'] = $row['id'];
            header('Location: home.php');
            exit;
         } else {
            $_SESSION['user_id'] = $row['id'];
            header('Location: home.php');
            exit;
         }

      } else {
         $message[] = 'Incorrect email or password!';
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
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

   <form action="" method="POST">
      <h3>Login now</h3>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="submit" value="Login now" class="btn" name="submit">
      <p>Don't have an account? <a href="register.php">Register now</a></p>
   </form>

</section>

</body>
</html>
