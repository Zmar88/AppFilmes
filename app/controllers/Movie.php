<?php
use app\core\Controller;
use app\services\UploaderService;


class Movie extends Controller {

    private $uploader;

    public function __construct()
    {
        $this->uploader = new UploaderService();
    }
    
  /**
  * Invocação da view index.php
  */
  public function index() {
    $Movies = $this->model('Movies'); // é retornado o model Movies()
    $data = $Movies::getAllMovies();
    /*
    $Movies = new Movies();
    $data = $Movies->getAllMovies();
    ------------------------------------------------------
    $Movies = "Movies";
    $data = $Movies::getAllMovies();
    */
    $this->view('movie/index', ['movies' => $data]);
  }

  /**
  * Invocação da view get.php
  *
  * @param  int   $id   Id. movie
  */
  public function get($id = null) {
    if (is_numeric($id)) {
      $Movies = $this->model('Movies');
      $data = $Movies::findMovieById($id);
      $this->view('movie/get', ['movies' => $data]);
    } else {
      $this->pageNotFound();
    }
  }

  /**
  * Invocação da view get.php
  *
  * @param  int   $id   Id. movie
  */
  public function getEdit($id = null) {
    if (is_numeric($id)) {
      $Movies = $this->model('Movies');
      $data = $Movies::findEditMovieById($id);
      $this->view('movie/editar', ['movies' => $data]);
    } else {
      $this->pageNotFound();
    }
  }

    /**
  * Invocação da view get.php
  *
  * @param  int   $id   Id. movie
  */
  public function delete($id = null) {
    if (is_numeric($id)) {
      $Movies = $this->model('Movies');
      $Movies::deleteMovieById($id);
      $this->view('movie/delete', );
    } else {
      $this->pageNotFound();
    }
  }

    /**
  * Invocação da view get.php
  *
  * @param  int   $id   Id. movie
  */
  public function create() {
     $this->uploader->upload($_FILES['files']);
      $Movies = $this->model('Movies');
      $Movies::createMovie();



      $data = $Movies::getAllMovies();
      $this->view('movie/index', ['movies' => $data]);
  }

    /**
  * Invocação da view get.php
  *
  * @param  int   $id   Id. movie
  */
  public function edit() {
      $this->uploader->upload($_FILES['files']);
      $Movies = $this->model('Movies');
      $Movies::editMovie();



      $data = $Movies::getAllMovies();
      $this->view('movie/index', ['movies' => $data]);
  }
}

// :: Scope Resolution Operator
// Utilizado para acesso às propriedades e métodos das classes
?>