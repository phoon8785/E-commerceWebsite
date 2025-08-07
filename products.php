<?php
include('auth.php');
function get_cart_id_from_session() {
    if (!isset($_SESSION['cart_id'])) {
        // Generate a new cart ID (this could be auto-incremented in the database)
        $cart_id = uniqid('cart_'); // You need to implement this function
        $_SESSION['cart_id'] = $cart_id;
    }
    return $_SESSION['cart_id'];
}
@include 'config.php';

// Query to fetch products
$sql = "SELECT * FROM product WHERE category_id = ?"; // Assuming you have a category_id to differentiate between dogs, cats, and others

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare($sql);


// For dog products (assuming category_id is 1 for dogs)
$stmt->bind_param("i", $categoryId);
$categoryId = 30;
$stmt->execute();
$resultSamsung = $stmt->get_result();

// For cat products (assuming category_id is 2 for cats)
$categoryId = 40;
$stmt->execute();
$resultApple = $stmt->get_result();

// For other products (assuming category_id is 3 for others)
$categoryId = 50;
$stmt->execute();
$resultHuawei = $stmt->get_result();

$stmt->close();





if(isset($_POST['add_to_cart'])){

	
	$cartId = get_cart_id_from_session();
	$user_id = $_SESSION['user_id'];


	$product_id = $_POST['product_id'];
	$product_name = $_POST['product_name'];
	$product_price = $_POST['product_price'];
	$product_image = $_POST['product_image'];
	$product_quantity = 1;
 
	$select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE product_id = '$product_id'");


	// Insert the item into the cart with the current cart ID
    

	if(mysqli_num_rows($select_cart) > 0){
        $message[] = 'product already added to cart!';
    }else{
		$insert_product = mysqli_query($conn, "INSERT INTO `cart`(cart_id, product_id, qty, user_id) VALUES('$cartId', '$product_id', '$product_quantity', '$user_id')");
        $message[] = 'product added to cart succesfully!';
    }
 
 
 }

 
?>



<!DOCTYPE html>

<html>
	<head>
		<meta charset="utf-8" />
		<title>Products</title>
	
		<link
			href="./css/headerfooter.css"
			rel="stylesheet"
			type="text/css"
		/>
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
						'Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic',
						'Inter:regular',
					],
				},
			});
		</script>
		<script type="text/javascript">
			!(function (o, c) {
				var n = c.documentElement,
					t = ' w-mod-';
				(n.className += t + 'js'),
					('ontouchstart' in o ||
						(o.DocumentTouch && c instanceof DocumentTouch)) &&
						(n.className += t + 'touch');
			})(window, document);
		</script>
	
	</head>
	<body>

		<?php include 'header.php'; ?>

		<?php

			if(isset($message)){
			foreach($message as $message){
				echo '<div data-aos="fade-in" class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
			};
			};

		?>


			 <aside id="Home" class="section-2"> 
			
			<img
				data-aos="zoom-in" data-aos-duration="1000" data-aos-mirror="true"
				src="./images/Big Sale.png"
				sizes="(max-width: 100%) 100vw, (max-width: 767px) 80vw, (max-width: 1439px) 60vw, 1000px"
				srcset="
				"
				alt="product page photo of bunny and dog"
				class="image-10"
			/> 
		
		
			<div class="w-layout container-7 w-container">
				<div class="text-block-7" data-aos="flip-up" data-aos-duration="500">
					Browse Our <span class="text-span-8" >AMAZING</span> collection below!
				</div>
				<div
					data-current="Tab 3"
					data-easing="ease"
					data-duration-in="300"
					data-duration-out="100"
					class="tabs w-tabs"
				>
					<div class="tabs-menu w-tab-menu">
						<a
							data-w-tab="Tab 1"
							class="tab-link w-inline-block w-tab-link"
							onclick="triggerTab(event, 'dog-content')"
							data-tab-id="dog-content"
							><div class="tab-text">Samsung</div></a
						><a
							data-w-tab="Tab 2"
							class="tab-link  w-inline-block w-tab-link"
							onclick="triggerTab(event, 'cat-content')"
							data-tab-id="cat-content"
							><div class="tab-text">Apple</div></a
						><a
							data-w-tab="Tab 3"
							class="tab-link w-inline-block w-tab-link"
							onclick="triggerTab(event, 'others-content')"
							data-tab-id="others-content"
							><div class="tab-text">Huawei</div></a
						>
					</div>
					<div class="tabs-content w-tab-content" data-aos="fade-up" data-aos-duration="1500">
						<div class="content"></div>

						<div id="dog-content" data-w-tab="Tab 1" class="tab-content tab-pane-tab-1 w-tab-pane" data-aos="fade-up" data-aos-duration="1500">
							<div class="w-row" >

								<!-- Inside the while loop where you fetch and display products -->
								<?php while($row = $resultSamsung->fetch_assoc()): ?>
									<div class="w-col w-col-6">
										<div class="w-layout container-8 w-container">
											<img src="uploaded_img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="image-14">
											<div class="text-block-6"><?php echo htmlspecialchars($row['name']); ?></div>
						
											<div class="text-block-8">
												<?php 
												// Show a portion of the description
												echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; 
												?>
												
											</div>
											<a href="javascript:void(0);" class="read-more" onclick="toggleDescription(this);">Read More</a>
											<!-- Hidden full description container -->
											<div class="full-description" style="display:none;">
												<?php echo htmlspecialchars($row['description']); ?>
											</div>
											<div class="price-text">$<?php echo number_format($row['price'], 2); ?></div>
											<!-- Start of the add to cart form -->
											<form action="" method="post">
												<input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
												<input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
												<input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>">
												<input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"> <!-- Assuming 'id' is the identifier in your database -->
												<input type="submit" class="button-3 w-button" value="Add To Cart" name="add_to_cart">
											</form>
											<!-- End of the add to cart form -->
										</div>
									</div>
								<?php endwhile; ?>

								
							</div>
						</div>

						<div id="cat-content" data-w-tab="Tab 2" class="tab-content tab-pane-tab-1 w-tab-pane" data-aos="fade-up" data-aos-duration="1500">
							<div class="w-row" >

								<!-- Inside the while loop where you fetch and display products -->
								<?php while($row = $resultApple->fetch_assoc()): ?>
									<div class="w-col w-col-6">
										<div class="w-layout container-8 w-container">
											<img src="uploaded_img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="image-14">
											<div class="text-block-6"><?php echo htmlspecialchars($row['name']); ?></div>
											<div class="text-block-8">
												<?php 
												// Show a portion of the description
												echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; 
												?>
												
											</div>
											<a href="javascript:void(0);" class="read-more" onclick="toggleDescription(this);">Read More</a>
											<!-- Hidden full description container -->
											<div class="full-description" style="display:none;">
												<?php echo htmlspecialchars($row['description']); ?>
											</div>
											<div class="price-text">$<?php echo number_format($row['price'], 2); ?></div>
											<!-- Start of the add to cart form -->
											<form action="" method="post">
												<input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
												<input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
												<input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>">
												<input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"> <!-- Assuming 'id' is the identifier in your database -->
												<input type="submit" class="button-3 w-button" value="Add To Cart" name="add_to_cart">
											</form>
											<!-- End of the add to cart form -->
										</div>
									</div>
								<?php endwhile; ?>

								
							</div>
						</div>

						<div id="others-content" data-w-tab="Tab 3" class="tab-content tab-pane-tab-1 w-tab-pane" data-aos="fade-up" data-aos-duration="1500">
							<div class="w-row" >

								<!-- Inside the while loop where you fetch and display products -->
								<?php while($row = $resultHuawei->fetch_assoc()): ?>
									<div class="w-col w-col-6">
										<div class="w-layout container-8 w-container">
											<img src="uploaded_img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="image-14">
											<div class="text-block-6"><?php echo htmlspecialchars($row['name']); ?></div>
											<div class="text-block-8">
												<?php 
												// Show a portion of the description
												echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; 
												?>
												
											</div>
											<a href="javascript:void(0);" class="read-more" onclick="toggleDescription(this);">Read More</a>
											<!-- Hidden full description container -->
											<div class="full-description" style="display:none;">
												<?php echo htmlspecialchars($row['description']); ?>
											</div>
											<div class="price-text">$<?php echo number_format($row['price'], 2); ?></div>
											<!-- Start of the add to cart form -->
											<form action="" method="post">
												<input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
												<input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
												<input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>">
												<input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"> <!-- Assuming 'id' is the identifier in your database -->
												<input type="submit" class="button-3 w-button" value="Add To Cart" name="add_to_cart">
											</form>
											<!-- End of the add to cart form -->
										</div>
									</div>
								<?php endwhile; ?>

								
							</div>
						</div>
					</div>
				</div>
			</div>
		</aside>
		<?php include 'footer.php'; ?>
		<script
			src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=64ffde8a4b092703d8e6dac4"
			type="text/javascript"
			integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
			crossorigin="anonymous"
		></script>
		<script type="text/javascript">
			function triggerTab(event, contentType) {
				event.preventDefault();

				let tabContent = document.getElementsByClassName('tab-content');
				for (i = 0; i < tabContent.length; i++) {
					tabContent[i].style.display = 'none';
				}

				let tabLinks = document.getElementsByClassName('tab-link');
				for (i = 0; i < tabLinks.length; i++) {
					tabLinks[i].className = tabLinks[i].className.replace(
						' active',
						''
					);

				}

				document.getElementById(contentType).style.display = 'block';
			
				// Save the last opened tab to sessionStorage
				sessionStorage.setItem('lastOpenedTab', contentType);
			}


				document.addEventListener('DOMContentLoaded', function() {
				// Check if there was a tab opened last time
				let lastOpenedTab = sessionStorage.getItem('lastOpenedTab');
				if (lastOpenedTab) {
					triggerTab(event, lastOpenedTab);
				} else {
					// If no tab was previously opened, open the first tab by default or keep it as is
					triggerTab(event, 'dog-content'); // or whichever is the first tab
				}
				});

		
			function toggleDescription(element) {
				// Find the next sibling element with the class 'full-description'
				var fullDescription = element.parentNode.querySelector('.full-description');
				if (fullDescription.style.display === 'none') {
					fullDescription.style.display = 'block'; // Show it
					element.textContent = 'Read Less'; // Change the link text
				} else {
					fullDescription.style.display = 'none'; // Hide it
					element.textContent = 'Read More'; // Change the link text back
				}
			}


		</script>
		<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
		<script>
		  AOS.init();
		</script>
	</body>
</html>
