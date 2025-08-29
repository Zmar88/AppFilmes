<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="<?php echo PROJECT_URL; ?>/app/views/movie/style/delete_style.css">
<head>
<link rel="icon" href="http://example.com/favicon.png">

    <nav class="navbar navbar-expand-lg navbar-dark " class="navbar">
  <a class="navbar-brand" href="/PW/TrabPratico/home">Os meus Filmes</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
    <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
      <li class="nav-item ">
        <a class="nav-link" href="/PW/TrabPratico/home">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/PW/TrabPratico/movie/index">Lista de Filmes</a>
      </li>
  </div>
</nav>
</head>

<body class ="body">
<div class="container">
  <img src="/PW/TrabPratico/app/assets/Poster_mesh.jpg" style="width:100%;">
  <div class="content">

    <p  style="font-size: 50px;">Filme Eliminado</p>
    <a href="/PW/TrabPratico/movie/index"  style="font-size: 20px;"><b>Voltar para a Lista de Filmes</b></a>
  </div>
</div>  

<!--http://localhost/PW/TrabPratico/movie/delete/123213123-->

  </div>
</div>
<?php include('app/views/_Layout/footer.php'); ?>

</body>

