<?php
session_start();
require('database.php');

if (isset($_POST['username'])){
  $username = stripslashes($_REQUEST['username']);
  $username = mysqli_real_escape_string($con,$username);
  $password = stripslashes($_REQUEST['password']);
  $password = mysqli_real_escape_string($con,$password);

  $query = "SELECT * FROM `user` WHERE username ='$username' AND password='".md5($password)."'";
  $result = mysqli_query($con,$query) or die(mysqli_error($con));
  $rows = mysqli_num_rows($result);

  if ($rows == 1) {
    // Fetch the user data
    $userData = mysqli_fetch_assoc($result);
    
    // Store user ID and username in session
    $_SESSION['user_id'] = $userData['user_id'];
    $_SESSION['username'] = $username;
    
    // Redirect to home page
    header("Location: home.php");
    exit();
} else {
    $errorMessage = "Username/password is incorrect.<br> Please try again.";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Electro | Smart Digital Electronics</title>
<meta content="width=device-width, initial-scale=1" name="viewport">
<link href="./signin.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">

<link href="https://fonts.googleapis.com" rel="preconnect" />
    <link
      href="https://fonts.gstatic.com"
      rel="preconnect"
      crossorigin="anonymous"
    />
    <script
      src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js"
      type="text/javascript"
    ></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script type="text/javascript">
      WebFont.load({
        google: {
          families: [
            "Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic",
            "Inter:regular",
          ],
        },
      });
    </script>
</head>
<body class="body">
<img src="./electro logo.png" alt="Logo" class="logo">
<div class="wrapper" data-aos="flip-up" data-aos-duration="1000">
  <div class="form-box login">
    <h2>Welcome to <span class="store-name">Electro</span>!</h2>
    <form method="post">
      <div class="input-box">
        <span class="icon"><box-icon type='solid' name='user'></box-icon></span>
        <input type="text" id="username" name='username' required>
        <label>Username:</label>
      </div>
      <div class="input-box">
        <span class="icon"><box-icon type='solid' name='key'></box-icon></span>
        <input type="password" id="password" name='password' required>
        <label>Password:</label>
      </div>
      <button type="submit" class="btn" name="signin">Sign In</button>
      <button type="submit" class="btn2" name="signup" onclick="location.href='signup.php'">Create An Account</button>
      <div id="error"><?php if(isset($errorMessage)) { echo "<h4>$errorMessage</h4>"; } ?></div>
    </form>
  </div>
</div>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>
