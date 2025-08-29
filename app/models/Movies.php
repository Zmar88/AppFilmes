<?php

namespace app\models;

use app\core\Db;
class Movies {
  /**
  * Método para obtenção do dataset de todos os filmes
  *
  * @return   array
  */
  public static function getAllMovies() {
    $conn = new Db();
    $response = $conn->execQuery('SELECT id, title, imdb_rating, release_year,genres_id,imagem FROM movies');
    return $response;
  }

  /**
  * Método para a obtenção de um brawler pelo id correspondente
  * @param    int     $id   Id. do brawler
  *
  * @return   array
  */
  public static function findMovieById(int $id) {
    $conn = new Db();
    $response = $conn->execQuery('SELECT id, title, imdb_rating, release_year,genres_id,imagem FROM movies WHERE id = ?', array('i', array($id)));
    return $response;
  }

  public static function findEditMovieById(int $id) {
    $conn = new Db();
    $response = $conn->execQuery('SELECT id, title, imdb_rating, release_year,genres_id,imagem FROM movies WHERE id = ?', array('i', array($id)));
    return $response;
  }

   public static function deleteMovieById(int $id) {
    $conn = new Db();
    $response = $conn->execQuery('DELETE FROM movies WHERE id = ?', array('i', array($id)), true);
    return $response;
  }

     public static function createMovie() {
      $conn = new Db();
      $id = $_POST['id'];
      $img= $_FILES['files']['name'][0];
      $title = $_POST['nome'];
      $imdb_rating = $_POST['imdb_rating'];
      $release_year = $_POST['release_year'];
      $genres_id = $_POST['genres_id'];
      
    $response = $conn->execQuery("INSERT INTO movies (title,imdb_rating,release_year,genres_id,id,imagem) VALUES
    ('$title','$imdb_rating','$release_year','$genres_id','$id','$img')",[],true);
    return $response;
  }

      public static function editMovie() {
      $conn = new Db();
      $img= $_FILES['files']['name'][0];
      $title = $_POST['nome'];
      $id = $_POST['id'];
      $imdb_rating = $_POST['imdb_rating'];
      $release_year = $_POST['release_year'];
      $genres_id = $_POST['genres_id'];
 
    $response = $conn->execQuery("UPDATE movies SET title='$title',imdb_rating='$imdb_rating'
    ,release_year='$release_year',genres_id='$genres_id',imagem='$img' WHERE id='$id' ", [],true);
    return $response;
  }

}