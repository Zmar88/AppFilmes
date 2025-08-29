<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

<link rel="stylesheet" href="<?php echo PROJECT_URL; ?>/app/views/movie/style/index_style.css">
<?php include('app/views/_Layout/header.php'); ?>

<body class ="body">
<div class="container">
  <img src="/PW/TrabPratico/app/assets/Poster_mesh.jpg" style="width:100%;">
  <div class="content">
<a class="link Filtro rounded"href="#insere"> Inserir um novo Filme</a>
</p>
    <label class="Filtro"><n>Filtrar por Género:</n></label>
    <form action="<?php echo PROJECT_URL; ?>/movie/" method="post">
      <select class="form-select btn btn-light" name="genero" id="genero">
        <option value="0">Qualquer</option>
        <option value="1">Comédia</option>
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
        <button class="btn escolha" type="submit" name="submit">Confirmar</button>
</form>
      <p>
<?php
    //Atribuir a $genero o valor proveniente do select do filtro
    if(isset($_POST['submit'])){
    if(!empty($_POST['genero'])) {
        $genero = $_POST['genero'];//$genero=Filtro
    } else {
      //$genero será igual a 0 quando "não houver filtro ativo" (Qualquer)
        $genero=0;
    }
    }

    echo '<ul class="list-group-flush">';
    echo '<div class="row">';
    foreach ($data['movies'] as $movie) {
      $isTouch = isset($genero);
      if($isTouch==false)$genero=0;//caso $genero nao esteja definido
      if($genero==0){//Qualquer genero
        echo'<div class="col-sm-3"> <div class="card text-white bg-dark mb-3">
             <p> <h5 class=" TitulosFilmes"> '. $movie['title'] .' </h5>';
              $imagem =$movie['imagem'];
              if($movie['imagem']==null){
              echo'<img class="imgMovies" src="/PW/TrabPratico/app/assets/genericMovie.jpg" width="150" height="200" />';
              }else{
              ?>
              <img class="imgMovies" src=" <?php echo PROJECT_URL. '/app/assets/Images_DB/'. $movie['imagem']; ?>" width="150" height="200" />
              <?php } 
             echo'  <div class="card-body">';
              echo '<a class="badge badge-primary badge-pill" 
              href="'.PROJECT_URL.'/movie/get/' . $movie['id']  . '">Ver +</a>';
              echo ' <a href="'.PROJECT_URL.'/movie/getEdit/' . $movie['id']  . '" 
              class="badge badge-warning badge-pill">Editar</a>';
              echo ' <a href="'.PROJECT_URL.'/movie/delete/' . $movie['id']  . '
              " class="badge badge-danger badge-pill">Eliminar</a>';
              echo' </div></div></div><p>';
    }else if($movie['genres_id']==$genero){//Apenas mostra os filmes com genero igual ao do Filtro
      echo'<div class="col-sm-3"> <div class="card text-white bg-dark mb-3">
             <p> <h5 class=" TitulosFilmes"> '. $movie['title'] .' </h5>';
              $imagem =$movie['imagem'];
              if($movie['imagem']==null){
              echo'<img class="imgMovies" src="/PW/TrabPratico/app/assets/genericMovie.jpg" width="150" height="200" />';
              }else{
              ?>
              <img class="imgMovies" src=" <?php echo PROJECT_URL. '/app/assets/Images_DB/'. $movie['imagem']; ?>" width="150" height="200" />
              <?php } 
             echo'  <div class="card-body">';
              echo '<a class="badge badge-primary badge-pill" 
              href="'.PROJECT_URL.'/movie/get/' . $movie['id']  . '">Ver +</a>';
              echo ' <a href="'.PROJECT_URL.'/movie/getEdit/' . $movie['id']  . '" 
              class="badge badge-warning badge-pill">Editar</a>';
              echo ' <a href="'.PROJECT_URL.'/movie/delete/' . $movie['id']  . '
              " class="badge badge-danger badge-pill">Eliminar</a>';
              echo' </div></div></div><p>';
    }}
    echo "</div><ul></p>";
?>

<section id="insere">
<p class="d-flex justify-content-center">
<button class="btn btn-outline-dark-success" name="insertButton" onclick="myFunction()">Inserir um novo Filme</button>
</p>
                <div class="card text-white bg-dark mb-3" id="Form">
                <div class="container my-5" >
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-white" style="text-align:left">
                        <h3><b>Inserir um novo Filme:</b></h3>
                    <p></p>
                    <div class="card-body">
        <form action="<?php PROJECT_URL ?>./create/" method="POST" enctype="multipart/form-data" >
         <div class="form-group">
             <label>Nome:</label>
             <input type="text" name="nome" classe="form-control" >
        </div>
        </br>
        <div class="form-group">
             <label>ID:</label>
             <input type="number" name="id" classe="form-control" >
        </div>
        </br>
        <div class="form-group">
             <label>Classificação:</label>
             <input type="number"  name="imdb_rating" classe="form-control" >
        </div>
        </br>
        <div class="form-group">
             <label>Ano de Lançamento:</label>
             <input type="number" name="release_year" classe="form-control" >
        </div>
        </br>
        <div class="form-group">
             <label>Género:</label>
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
          <label class="form-label">Imagem:</label>
          <input type="file" id="myFiles" name="files[]" multiple class="form-control"/>
          </div>
        <div class="form-group">
             <button type="submit" class="btn btn-success" name="save">Guardar</button>
        </div>
        </form>
  </div>
  </div>
  </div>
  </div>
</div>
</body>

<script>
  var x = document.getElementById("Form");
  x.style.display = "none";
  function myFunction() {
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}
</script>

