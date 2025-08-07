<!-- <header class="header">

   <div class="flex">

      <a href="#" class="logo">foodies</a>

      <nav class="navbar">
         <a href="admin.php">add products</a>
         <a href="products.php">view products</a>
      </nav>

      

      <div id="menu-btn" class="fas fa-bars"></div>

   </div>

</header>! -->



<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Electro | Smart Digital Electronics</title>
    <meta content="width=device-width, initial-scale=1" name="viewport" />

    <link href="./css/headerfooter.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link
      href="https://fonts.gstatic.com"
      rel="preconnect"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script
      src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js"
      type="text/javascript"
    ></script>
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
    <link
      href=""
      rel="shortcut icon"
      type="image/x-icon"
    />
    <link href="./images/electro logo.png" rel="apple-touch-icon" />
  </head>
  <body class="body header">
    <div id="fb-root"></div>
    <script
      async
      defer
      crossorigin="anonymous"
      src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0"
      nonce="aneCCZRQ"
    ></script>
    <div
      data-animation="default"
      data-collapse="medium"
      data-duration="400"
      data-easing="ease"
      data-easing2="ease"
      role="banner"
      class="navbar w-nav"
    >
      <div class="w-container">
        <a href="#" class="w-nav-brand"
          ><img
            src="Images/electro logo.png"
            loading="lazy"
            width="97"
            alt="PetPal logo"
            class="image-7"
        /></a>
        <nav role="navigation" class="w-nav-menu">
          <a
            href="home.php"
            aria-current="page"
            class="nav-link w-nav-link w--current"
            >Home</a
          >
          <a href="products.php" class="nav-link w-nav-link">Products</a>
          <a href="orderlist.php" class="nav-link w-nav-link">Orders</a>
          <a href="profile.php" class="nav-link w-nav-link">Profile</a>
          <a href="logout.php" class="nav-link w-nav-link">Logout</a>
          <a href="cart.php" class="header-cart-link nav-link w-nav-link">
            <img 
              src="./Images/cart.png"
              loading="lazy"
              alt="cart png"
              class="header-cart-icon" />
          </a>
          <span class="header-cart-span">0</span>
          

          <?php

          @include 'config.php';

      
         $select_rows = mysqli_query($conn, "SELECT * FROM `cart`") or die('query failed');
         $row_count = mysqli_num_rows($select_rows);

         ?>

      <a href="cart.php" class="header-cart-span"> <span><?php echo $row_count; ?></span> </a>

          <div class="cartTab">
            <h1>Shopping Cart</h1>
            <div class="listCart">
                
            </div>
            <div class="btn">
                <button class="close">CLOSE</button>
                <button class="checkOut">Check Out</button>
            </div>
        </div>

        </nav>
        <div class="w-nav-button"><div class="w-icon-nav-menu"></div></div>
      </div>
    </div>


  
    </body>

    </html>