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
    <link href="Images/electrox logo.png" rel="apple-touch-icon" />
  </head>
  <body class="body">

     <?php include 'header.php'; ?>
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
      
    </div>
    <div class="w-layout w-container">


      <div class="columns w-row">
        <div class="column-4 w-col" >
          <img data-aos="fade-right" data-aos-duration=1000 data-aos-once="false"
            src="./images/headphone.png"
            loading="lazy"
            width="356"
            sizes="(max-width: 479px) 88vw, (max-width: 991px) 45vw, (max-width: 1439px) 400px, 450px"
            alt="main dog hero banner picture"
            srcset="./Images/WELCOME (3).png 500w"
            class="image-8"
          />
        </div>
        <div class="column w-col">
          <div class="text-block" data-aos="fade-left" data-aos-duration=1000>
            <span class="text-span-2">ELECTRO: </span>Trusted<br> Electronics
          </div>
          <a href="products.php" class="button w-button"
            ><strong class="bold-text-2">Browse Our Products!</strong></a
          >
        </div>
      </div>
      <section class="service-circles">
        <div class="container-2">
          <h2 class="centered-heading" data-aos="fade-left">
            Our Most&nbsp;<span class="text-span-9">Popular</span>&nbsp;Products
          </h2>
          <p class="centered-subheading">
            Here at Electro we will fulfill all your electronic accessories needs. Here are some of
            our most popular products:
          </p>
          <div class="service-grid" >
            <div
              id="service-node-1"
              class="service-card"
              data-aos="zoom-in" data-aos-duration="1000"
              data-aos-delay="0"
            >
              <img 
                src="./images/apple airpods max.png"
                loading="lazy"
                sizes="(max-width: 767px) 190px, (max-width: 991px) 25vw, 250.6666717529297px"
                srcset= ""
                alt="dog groomer picture"
                class="service-member-image"
              />
              <div class="service-member-name">Headphones</div>
            </div>
            <div
              id="service-node-2"
              class="service-card"
              data-aos="zoom-in" data-aos-duration="1000"
              data-aos-delay="100"
              
            >
              <img vice
                src="./images/apple iphone 15 silicone case.png"
                loading="lazy"
                sizes="(max-width: 767px) 190px, (max-width: 991px) 25vw, 250.6666717529297px"
                srcset=""
                alt="dog training picture"
                class="service-member-image"
              />
              <div class="service-member-name">Casings</div>
            </div>
            <div
              id="service-node-3"
              class="service-card"
              data-aos="zoom-in" data-aos-duration="1000"
              data-aos-delay="100"
            >
              <img
                src="./images/huawei freebuds 2.png"
                loading="lazy"
                sizes="(max-width: 767px) 190px, (max-width: 991px) 25vw, 250.6666717529297px"
                srcset=""
                alt="dog photography picture"
                class="service-member-image"
              />
              <div class="service-member-name">Earbuds</div>
            </div>
          </div>
        </div>
        <a href="products.php" class="button w-button"
          ><span class="button-text"
            ><strong>Browse Our Products</strong></span
          ></a
        >
    </section>

    

    <?php include 'footer.php'; ?>
    <script
      src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=64ffde8a4b092703d8e6dac4"
      type="text/javascript"
      integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      if (typeof Storage !== "undefined") {
        var name = sessionStorage.getItem("Name");
        var pet = sessionStorage.getItem("Pet");
      }

      const nameAndpet = document.getElementById("name-and-pet");

      nameAndpet.innerHTML = 'Welcome to <span class="text-span-2">PetPal</span>, '  + name + "!";

      if (pet.toLowerCase() == "dog") {
        nameAndpet.innerHTML += '<img src="./Images/dog.jpg" alt="Dog Image">';
      } else if (pet.toLowerCase() == "cat") {
        nameAndpet.innerHTML += '<img src="./Images/cat.jpg" alt="Cat Image">';
      } else if (pet.toLowerCase() == "rabbit") {
        nameAndpet.innerHTML +=
          '<img src="./Images/rabbit.jpg" alt="Rabbit Image">';
      } else if (pet.toLowerCase() == "hamster") {
        nameAndpet.innerHTML +=
          '<img src="./Images/hamster.jpg" alt="Hamster Image">';
      } else if (pet.toLowerCase() == "others") {
        nameAndpet.innerHTML +=
          '<img src="./Images/others.jpg" alt="Others Image">';
      }
    </script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>
  </body>
</html>
