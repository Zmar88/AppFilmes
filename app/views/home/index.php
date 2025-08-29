<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo PROJECT_URL; ?>/app/views/home/style/index_style.css">
<body class ="body">

<?php include('app/views/_Layout/header.php'); ?>

<p></p>
<div class="slideshow-container">

<div class="mySlides fade">
  <a  href="http://localhost/PW/TrabPratico/movie/get/2"><img src="/PW/TrabPratico/app/assets/1.jpg" style="width:100%"></a>
</div>

<div class="mySlides fade">
<a   href="http://localhost/PW/TrabPratico/movie/get/9"><img src="/PW/TrabPratico/app/assets/2.jpg" style="width:100%"></a>
</div>

<div class="mySlides fade">
<a   href="http://localhost/PW/TrabPratico/movie/get/3"><img src="/PW/TrabPratico/app/assets/3.jpg" style="width:100%"></a>
</div>

</div>
<br>

<div class="container" style="text-align:center;">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>


  <div class="container">
  <div class="row">
    <div class="column">
    <img src="/PW/TrabPratico/app/assets/4.jpg" style="border-radius: 50%">
    <p></p>
    <figcaption> Leonardo Andrade - 23415</figcaption>
     </div>
   <div class="column">
   <img src="/PW/TrabPratico/app/assets/5.jpg" style="border-radius: 50%; width: 100px; height: 100px">
   <p></p>
   <figcaption> João Miranda - 23416</figcaption>

   </div>
</div>

<div class="container">
<img src="">
<img src="">
<img src="">

</div>


<script>
var slideIndex = 0;
showSlides();

function showSlides() {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
  setTimeout(showSlides, 4000); // Change image every 2 seconds
}
</script>

<?php include('app/views/_Layout/footer.php'); ?>

  </body>

</html>