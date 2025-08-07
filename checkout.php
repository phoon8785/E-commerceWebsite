<?php

@include 'config.php';


// When the user clicks the submit button to checkout
if(isset($_POST['checkout']) && isset($_POST['delete_all'])){
   // Query to delete all items from the cart
   $clear_cart_query = "DELETE FROM `cart`"; // Replace with your session or user identifier
   mysqli_query($conn, $clear_cart_query);

   // Redirect to the checkout page or a thank-you page
   header('location:payment_completed.php'); // Or wherever you want to redirect
   exit; // Don't forget to exit after redirection
}
// ... Rest of your checkout logic ...
?>



<!DOCTYPE html> 
<html> 
<head> 
    <title>Checkout</title> 
    <link rel="stylesheet" href="./css/checkout.css"> 
</head> 
<body> 
    <header>
        <?php include 'header.php'; ?> 
    </header>
    <?php include 'ordersummary.php'; ?> 
    <footer>
        <?php include 'footer.php'; ?> 
    </footer>
</body> 
</html> 