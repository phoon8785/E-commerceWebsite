<?php 
include('auth.php');
require('database.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Electro | View Order</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link
			href="https://fonts.gstatic.com"
			rel="preconnect"
			crossorigin="anonymous"
		/>
   <!-- custom css file link  -->
   <link rel="stylesheet" href="orderitem.css">
   <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

</head>
<body>

<?php include 'header.php'; ?>


<div class="container">

<section class="shopping-cart">

   <h1 class="heading">View Order</h1>

   <table data-aos = "zoom-in" data-aos-duration=1000 >

      <thead >
         <th>Product</th>
         <th>Name</th>
         <th>Quantity</th>
         <th>Price</th>
         <th>Subtotal</th>
      </thead>

      <tbody>

         <?php 
       

         $order_id = $_GET['order_id']; // Retrieve the order_id from the URL

         // Use the retrieved order_id in your SQL query to fetch order items
         $order_item = mysqli_query($con, "SELECT *, o.qty AS qty FROM `orderitem` o JOIN `product` p ON o.product_id = p.product_id JOIN `orderlist` l ON o.order_id = l.order_id WHERE o.order_id = '$order_id'");

         if(mysqli_num_rows($order_item) > 0){
            while($orderitem = mysqli_fetch_assoc($order_item)){
         ?>

         <tr>
            <td><img src="uploaded_img/<?php echo $orderitem['image']; ?>" height="100" width="200" alt=""></td>
            <td><?php echo $orderitem['name']; ?></td>
            <td><?php echo $orderitem['qty']; ?></td>
            <td>$<?php echo number_format($orderitem['price']); ?></td>
            <td>$<?php echo number_format($orderitem['subtotal']); ?></td>
         </tr>
         <?php
           $back = 1;
            };
         };
        ?>
        

      </tbody>

   </table>

  
   <button class="backbtn" onclick="location.href='orderlist.php'">Back</button>


</section>

</div>

<?php include 'footer.php'; ?>
   
<!-- custom js file link  -->
<script src="js/script.js"></script>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>

</body>
</html>