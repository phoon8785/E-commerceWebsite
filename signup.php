<?php
require('database.php');

$errorMessage = ""; // Initialize error message variable

if ($_SERVER["REQUEST_METHOD"] == "POST"){
  $username = stripslashes($_POST['username']);
  $username = mysqli_real_escape_string($con, $username);

 // Check if the username already exists
 $query_check_username = "SELECT * FROM `user` WHERE username = '$username'";
 $result_check_username = mysqli_query($con, $query_check_username);
 if (mysqli_num_rows($result_check_username) > 0) {
   // Username already exists, set error message
   $errorMessage = "Username already exists.<br> Please choose a different username.";
 } else {
   // Username doesn't exist, proceed with registration
   $fullname = stripslashes($_POST['fullname']);
   $fullname = mysqli_real_escape_string($con, $fullname);
   $telno = stripslashes($_POST['telno']);
   $telno = mysqli_real_escape_string($con, $telno);
   $email = stripslashes($_POST['email']);
   $email = mysqli_real_escape_string($con, $email);
   $address = stripslashes($_POST['address']);
   $address = mysqli_real_escape_string($con, $address);
   $zipcode = stripslashes($_POST['zipcode']);
   $zipcode = mysqli_real_escape_string($con, $zipcode);
   $state = stripslashes($_POST['state']);
   $state = mysqli_real_escape_string($con, $state);
   $city = stripslashes($_POST['city']);
   $city = mysqli_real_escape_string($con, $city);
   $password = stripslashes($_POST['password']);
   $password = mysqli_real_escape_string($con, $password);

   $hashed_password = md5($password);

   $query = "INSERT INTO `user` (username, fullname, telno, email, address, zipcode, state, city, password) VALUES ('$username', '$fullname', '$telno', '$email', '$address', '$zipcode', '$state', '$city', '$hashed_password')";
   $result = mysqli_query($con, $query);

   if ($result) {
     header("Location: signin.php");
     exit();
   } else {
     echo "Error: " . mysqli_error($con);
   }
 }
}
?>

<!DOCTYPE html>

<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Electro | Smart Digital Electronics</title>
  <meta content="width=device-width, initial-scale=1" name="viewport" />

  <link href="./signup.css" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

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
      <div id="error"></div>
      <h2>Sign Up Here!</h2>
      <form method="post" onsubmit="">

        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='user'></box-icon>
          </span>
          <input type="text" id="username" name='username' required>
          <label>Username: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='user-circle'></box-icon>
          </span>
          <input type="text" id="name" name='fullname' required>
          <label>Fullname: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='phone'></box-icon>
          </span>
          <input type="tel" id="telno" name='telno' required>
          <label>Contact Number: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='envelope'></box-icon>
          </span>
          <input type="email" id="email" name='email' required>
          <label>Email: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='map'></box-icon>
          </span>
          <input type="text" id="address" name='address' required>
          <label>Address: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='map'></box-icon>
          </span>
          <input type="text" id="zipcode" name='zipcode' required>
          <label>ZIP Code: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='city'></box-icon>
          </span>
          <input type="text" id="city" name='city' required>
          <label>City: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='city'></box-icon>
          </span>
          <input type="text" id="state" name='state' required>
          <label>State: </label>
        </div>
        <div class="input-box">
          <span class="icon"><box-icon type='solid' name='key'></box-icon>
          </span>
          <input type="password" id="password" name='password' required>
          <label>Password: </label>
        </div>

        <button type="submit" class="btn">Sign Up</button>
        <div id="error"><?php if(!empty($errorMessage)) { echo "<h4>$errorMessage</h4>"; } ?></div>
      </form>
    </div>
  </div>


  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>

</body>

</html>
