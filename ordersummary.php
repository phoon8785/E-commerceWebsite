<?php
require('config.php');
include('auth.php');
// Step 1: Query the database to retrieve product information
$sql = "SELECT * FROM cart";
$result = $conn->query($sql);

// Retrieve data from cart for order summary
$sql_select_order_summary = "SELECT c.product_id, p.name, p.image, c.qty, p.price
                                FROM cart c
                                INNER JOIN product p ON c.product_id = p.product_id";
$result_summary = $conn->query($sql_select_order_summary);

// Process form submission (assuming this code is part of a form submission handling block)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Insert data into the orderitem table
    do {
        $order_id = mt_rand(1000000, 9999999); // Generate a random 7-digit number
        // Check if the generated order_id already exists in the database
        $check_query = "SELECT * FROM orderlist WHERE order_id = '$order_id'";
        $check_result = mysqli_query($conn, $check_query);
    } while (mysqli_num_rows($check_result) > 0); // Repeat the loop if the order_id already exists
    
        $checkout_no =  mysqli_insert_id($conn);
    while ($row = $result_summary->fetch_assoc()) {
        $product_id = $row['product_id'];
        $name = $row['name'];
        $image = $row['image'];
        $qty = $row['qty'];
        $subtotal = $row['price']*$row['qty'];
        

        if (isset($_SESSION['user_id'])) {
            // Retrieve the user ID from the session
            $userId = $_SESSION['user_id'];
            // Now you can use $userId variable to access the user ID
        }

        // Here, you need to construct your INSERT query with appropriate column names and values
        
        $query1 = "INSERT INTO orderitem (orderitem_id,product_id,qty,order_id,subtotal, user_id) VALUES ('$checkout_no','$product_id','$qty','$order_id','$subtotal','$userId')";
        // Execute the INSERT query
        $result = mysqli_query($conn, $query1);
        
        // Check if the query was executed successfully
        if (!$result) {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Retrieve user information from the form
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $zipcode = mysqli_real_escape_string($conn, $_POST['zipcode']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $order_date = date('Y-m-d H:i:s'); // Get the current date and time
    
    // Calculate the total price
    $totalprice_query = "SELECT SUM(subtotal) AS total FROM orderitem WHERE order_id = '$order_id'";
    $totalprice_result = mysqli_query($conn, $totalprice_query);
    $totalprice_row = mysqli_fetch_assoc($totalprice_result);
    $totalprice = $totalprice_row['total'];
    
    // Set the status
    $status = "Preparing to ship";
    
    // Construct the query to insert data into the orderlist table
    $query = "INSERT INTO orderlist (order_id, fullname, phone, address, zipcode, state, city, payment_method, order_date, totalprice, status, user_id) 
              VALUES ('$order_id', '$fullname', '$phone', '$address', '$zipcode', '$state', '$city', '$payment_method', '$order_date', '$totalprice', '$status','$userId')";
    
    // Execute the query
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        // Handle the error if the query execution fails
        echo "Error: " . mysqli_error($conn);
    }
    // Redirect to payment completed page after processing form submission
    header("Location: payment_completed.php");
    exit(); // Ensure no further code execution after redirection
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="./css/checkout.css" rel="stylesheet"  /> <!-- Link to your CSS file -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body>

<div class="checkout-container">
    <div data-aos="flip-up" data-aos-duration="1000" class="user-information">
        <h1>Checkout</h1>
        <h2>Fill in your information:</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="fullname">Full Name:</label><br>
            <input type="text" id="fullname" name="fullname" required><br>
            
            <label for="phone">Phone:</label><br>
            <input type="text" id="phone" name="phone" required><br>
            
            <label for="address">Address:</label><br>
            <textarea id="address" name="address" required></textarea><br>
            
            <label for="zipcode">Zipcode:</label><br>
            <input type="text" id="zipcode" name="zipcode" required><br>
            
            <label for="city">City:</label><br>
            <input type="text" id="city" name="city" required><br>
            
            <label for="state">State:</label><br>
            <input type="text" id="state" name="state" required><br>
            
            <label for="payment_method">Payment Method:</label><br>
            <select id="payment_method" name="payment_method" required>
                <option value="touch_n_go">Touch 'n Go</option>
                <option value="debit_card">Debit Card</option>
                <option value="credit_card">Credit Card</option>
            </select><br>

            <div id="card_details" style="display: none;">
                <label for="card_number">Card Number:</label><br>
                <input type="text" id="card_number" name="card_number"><br>
                
                <label for="cardholder_name">Cardholder Name:</label><br>
                <input type="text" id="cardholder_name" name="cardholder_name"><br>
                
                <label for="expiry_month">Expiry Month:</label><br>
                <input type="text" id="expiry_month" name="expiry_month"><br>
                
                <label for="expiry_year">Expiry Year:</label><br>
                <input type="text" id="expiry_year" name="expiry_year"><br>
                
                <label for="cv_code">CV Code:</label><br>
                <input type="text" id="cv_code" name="cv_code"><br>
            </div>

            <div id="phone_number" style="display: none;">
                <label for="phone_number">Phone Number:</label><br>
                <input type="text" id="phone_number" name="phone_number"><br>
            </div>

            <input type="submit" value="Submit">
        </form>
    </div>

    <div class="order-summary">
    <h2>Order Summary:</h2>
    <div data-aos="flip-up" data-aos-duration="1000" class="summary">
        <?php
        $totalprice = 0; // Initialize total price
        
        // Check if there are any products in the order summary
        if ($result_summary && $result_summary->num_rows > 0) {
            // Output data of each row
            while ($row = $result_summary->fetch_assoc()) {
                echo "<div class='product-summary'>";
                echo "<img src='" . $row["image"] . "' alt='" . $row["name"] . "'>";
                echo "<p>Name: " . $row["name"] . "</p>";
                echo "<p>Quantity: " . $row["qty"] . "</p>";
                echo "<p>Price: $" . $row["price"] . "</p>";
                echo "</div>";
                
                // Calculate subtotal for each product and add it to total price
                $subtotal = $row['price'] * $row['qty'];
                $totalprice += $subtotal;
            }
            
            // Display total price
            echo "<p>Total Price: $" . $totalprice . "</p>";
        } else {
            // No products in the cart
            echo "No products in the cart";
        }
        ?>
    </div>
    <!-- Additional summary information like delivery fee and total price can be displayed here -->
</div>

</div>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
		<script>
		  AOS.init();
		</script>

</body>
</html>