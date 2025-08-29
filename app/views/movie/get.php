<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo PROJECT_URL; ?>/app/views/movie/style/get_style.css">

<?php include('app/views/_Layout/header.php'); ?>

<body class ="body">
<div class="container">
  <img src="/PW/TrabPratico/app/assets/Poster_mesh.jpg" style="width:100%;">
  <div class="content">

<?php
echo "<ul>";
foreach ($data['movies'] as $movie) {

  if($movie['genres_id']==1)$genero="Comédia";
  if($movie['genres_id']==2)$genero="Fantasia";
  if($movie['genres_id']==3)$genero="Crime";
  if($movie['genres_id']==4)$genero="Drama";
  if($movie['genres_id']==5)$genero="Musica";
  if($movie['genres_id']==6)$genero="Aventura";
  if($movie['genres_id']==7)$genero="História";
  if($movie['genres_id']==8)$genero="Thriller";
  if($movie['genres_id']==9)$genero="Animação";
  if($movie['genres_id']==10)$genero="Familia";
  if($movie['genres_id']==11)$genero="Mistério";
  if($movie['genres_id']==12)$genero="Biografia";
  if($movie['genres_id']==13)$genero="Ação";
  if($movie['genres_id']==14)$genero="Filme-Noir";
  if($movie['genres_id']==15)$genero="Romance";
  if($movie['genres_id']==16)$genero="Sci-Fi";
  if($movie['genres_id']==17)$genero="Guerra";
  if($movie['genres_id']==18)$genero="Western";
  if($movie['genres_id']==19)$genero="Horror";
  if($movie['genres_id']==20)$genero="Musical";
  if($movie['genres_id']==21)$genero="Desporto";
  if($movie['genres_id']==null)$genero="Indefinido";


  echo '<h1  style="font-size: 50px;">' . $movie['title'] . '</h1><br>';
  echo '<p  style="font-size: 20px;"> Género: <b>' . $genero . '</b></p>';
  echo '<p  style="font-size: 20px;"> Este filme foi lançado em <b>' . $movie['release_year'] . '</b> e têm uma avaliação de <b>' . 
  $movie['imdb_rating'] . ' estrelas</b> atribuida pelo webstie IMDb.</p>';
$imagem =$movie['imagem'];
  if($movie['imagem']==null){
    echo'<img class="imgMovies" src="/PW/TrabPratico/app/assets/genericMovie.jpg" width="200" height="250" />';
  }else{
?>

<img class="imgMovies" src=" <?php echo PROJECT_URL. '/app/assets/Images_DB/'. $movie['imagem']; ?>" width="150" height="200" />
<?php
}
}
echo "<ul>";
?>
  </div>
</div>

</body>
