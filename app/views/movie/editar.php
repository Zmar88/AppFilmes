<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo PROJECT_URL; ?>/app/views/movie/style/editar_style.css">
<?php include('app/views/_Layout/header.php'); ?>

<body class ="body">
<div class="container">
  <img src="/PW/TrabPratico/app/assets/Poster_mesh.jpg" style="width:100%;">
  <div class="content">

<?php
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

?>

<p></p>  
                <div class="card text-white bg-dark mb-3">
                <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-white" style="text-align:left">
                        <h2><b>Editar as definições deste Filme:</b></h2>
                    <p></p>
        <form action="../edit/" method="POST" enctype="multipart/form-data">
         <div class="form-group">
              <p></p>
             <label>Nome:</label>
             <input type="text" name="nome" classe="form-control" placeholder="Insere o nome" 
             value="<?php echo $movie['title']?>">
        </div>
        </br>
          <!-- <div class="form-group">
          <label>ID:</label> -->
          <input type="hidden" name="id" classe="form-control" placeholder="Insere o ID"
           value="<?php echo $movie['id']?>">
        <!-- </div> -->
        <div class="form-group" >
             <label>Classificação:</label>
             <input type="number" name="imdb_rating" classe="form-control" placeholder="Insere a classificação" 
             value="<?php echo $movie['imdb_rating']?>">
        </div>
        </br>
        <div class="form-group">
             <label>Ano de Lançamento:</label>
             <input type="number" name="release_year" classe="form-control" placeholder="Insere o ano"
             value="<?php echo $movie['release_year']?>">
        </div>
        </br>
        <div class="form-group">
             <label>Género: (<?php echo $genero?>)</label>
<select class="form-select btn btn-light" name="genres_id" classe="form-control">
        <option value="1" >Comédia</option>
        <option value="2">Fantasia</option>
        <option value="3">Crime</option>
        <option value="4">Drama</option>
        <option value="5">Musica</option>
        <option value="6">Aventura</option>
        <option value="7">História</option>
        <option value="8">Thriller</option>
        <option value="9">Animação</option>
        <option value="10">Familia</option>
        <option value="11">Mistério</option>
        <option value="12">Biografia</option>
        <option value="13">Ação</option>
        <option value="14">Filme-Noir</option>
        <option value="15">Romance</option>
        <option value="16">Sci-Fi</option>
        <option value="17">Guerra</option>
        <option value="18">Western</option>
        <option value="19">Horror</option>
        <option value="20">Musical</option>
        <option value="21">Desporto</option>
</select>
        </div>
        </br>
         <div class="mb-3">
          <label class="form-label">Imagem Nova:</label>
          <input type="file" id="myFiles" name="files[]" multiple class="form-control"/>
          </div>
        <div class="form-group">
             <button type="submit" class="btn btn-success" name="save">Editar</button>
        </div>
        </form>
         <p></p>
<?php           
}
?>

  </div>
</div>
</div>
</body>

