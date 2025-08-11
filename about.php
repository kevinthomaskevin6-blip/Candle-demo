<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/home.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/about-img.svg" alt="">
      </div>

      <div class="content">
         <h3>About us</h3>
         <p> Light Up Life, we believe candles are more than just light—they’re a way to express yourself and add warmth to any moment.

Whether you prefer beautifully crafted pre-made candles or want to customize your own with colors, scents, and designs, we make it easy and fun. With real-time previews, secure shopping, and a focus on quality, we’re here to help you create something special.

Light up your life with us—one candle at a time.</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">
   
   <h1 class="heading">customer reviews</h1>

   <div class="swiper reviews-slider">

   <div class="swiper-wrapper">

      <div class="swiper-slide slide">
         <img src="images/r1.avif" alt="">
         <p>I ordered a customized candle as a gift, and it turned out even better than I imagined! The customization process was fun and easy, and the final product was stunning. My friend loved it!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Ihsan</h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/r2.jpg" alt="">
         <p>The pre-made candles I purchased were gorgeous and smelled amazing. They’ve added such a cozy vibe to my living room. I’m already planning my next order!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Maxwin</h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/r3.jpg" alt="">
         <p>*From browsing to checkout, the whole process was smooth and intuitive. I especially loved the real-time preview feature while designing my candle. Great job, Light Up Life!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Avain</h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/r4.jpg" alt="">
         <p>I wasn’t sure what to expect when customizing my candle, but the quality blew me away. It arrived exactly as I designed it, and the scent was divine. Highly recommend!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Godson</h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/r5.jpg" alt="">
         <p>I had a small issue with my order, but the customer support team resolved it quickly and professionally. Their care and attention made me a loyal customer. Thank you!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>john geo</h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/r6.jpg" alt="">
         <p>Designing my own candle was such a fun and creative experience! I loved being able to pick the colors and scents. It felt so personal, and the final product was exactly how I envisioned it.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Ashin</h3>
      </div>

   </div>

   <div class="swiper-pagination"></div>

   </div>

</section>









<?php include 'components/footer.php'; ?>

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
   loop:true,
   spaceBetween: 20,
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
   breakpoints: {
      0: {
        slidesPerView:1,
      },
      768: {
        slidesPerView: 2,
      },
      991: {
        slidesPerView: 3,
      },
   },
});

</script>

</body>
</html>