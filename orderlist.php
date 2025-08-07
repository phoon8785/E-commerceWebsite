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
   <title>Electro | Order List</title>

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

   <h1 class="heading">Order List</h1>

   <table data-aos = "zoom-in" data-aos-duration=1000 >

      <thead >
         <th>Order ID</th>
         <th>Order Date</th>
         <th>Total Price</th>
         <th>Status</th>
         <th></th>
      </thead>

      <tbody>

         <?php 
         if (isset($_SESSION['user_id'])) {
            // Retrieve the user ID from the session
            $userId = $_SESSION['user_id'];
            // Now you can use $userId variable to access the user ID
        }

         $order_list = mysqli_query($con, "SELECT *  FROM `orderlist` WHERE user_id = '$userId'");
         if(mysqli_num_rows($order_list) > 0){
            while($orderlist = mysqli_fetch_assoc($order_list)){
         ?>

         <tr>
            <td><?php echo $orderlist['order_id']; ?></td>
            <td><?php echo $orderlist['order_date']; ?></td>
            <td>$<?php echo number_format($orderlist['totalprice']); ?></td>
            <td><?php echo $orderlist['status']; ?></td>
            <td>
            <button onclick="location.href='orderitem.php?order_id=<?php echo $orderlist['order_id']; ?>'" class="viewbtn">View</button>
           </td>

         </tr>
         <?php
            };
         };
        ?>
        

      </tbody>

   </table>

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