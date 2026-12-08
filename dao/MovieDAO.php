<?php

  require_once "models/Movie.php";
  require_once "models/Message.php";

  class MovieDAO implements MovieDAOInterface {

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
      $this->conn = $conn;
      $this->url = $url;
      $this->message = new Message($url);
    }

    public function buildMovie($data) {
      $movie = new Movie();

      $movie->id = $data["id"];
      $movie->title = $data["title"];
      $movie->description = $data["description"];
      $movie->image = $data["image"];
      $movie->trailer = $data["trailer"];
      $movie->category = $data["category"];
      $movie->length = $data["length"];
      $movie->users_id = $data["users_id"];
      $movie->available = $data["available"];
      $movie->watched = $data["watched"];

      return $movie;
    }

    public function findAll() {
      $movies = [];
      $stmt = $this->conn->query("SELECT * FROM movies ORDER BY id DESC");
      $data = $stmt->fetchAll();

      foreach($data as $movie) {
        $movies[] = $this->buildMovie($movie);
      }

      return $movies;
    }

    public function getLatestMovies() {
      $movies = [];
      $stmt = $this->conn->query("SELECT * FROM movies ORDER BY id DESC");
      $data = $stmt->fetchAll();

      foreach($data as $movie) {
        $movies[] = $this->buildMovie($movie);
      }

      return $movies;
    }

    public function getMoviesByCategory($category) {
      $movies = [];
      $stmt = $this->conn->prepare("SELECT * FROM movies WHERE category = :category ORDER BY id DESC");
      $stmt->bindParam(":category", $category);
      $stmt->execute();

      if($stmt->rowCount() > 0) {
        $moviesArray = $stmt->fetchAll();
        foreach($moviesArray as $movie) {
          $movies[] = $this->buildMovie($movie);
        }
      }

      return $movies;
    }

    public function getMoviesByUserId($id) {
      $movies = [];
      $stmt = $this->conn->prepare("SELECT * FROM movies WHERE users_id = :users_id ORDER BY id DESC");
      $stmt->bindParam(":users_id", $id);
      $stmt->execute();

      if($stmt->rowCount() > 0) {
        $moviesArray = $stmt->fetchAll();
        foreach($moviesArray as $movie) {
          $movies[] = $this->buildMovie($movie);
        }
      }

      return $movies;
    }

    public function findById($id) {
      $stmt = $this->conn->prepare("SELECT * FROM movies WHERE id = :id");
      $stmt->bindParam(":id", $id);
      $stmt->execute();

      if($stmt->rowCount() > 0) {
        $movieData = $stmt->fetch();
        return $this->buildMovie($movieData);
      }

      return false;
    }

    public function findByTitle($title) {
      $movies = [];
      $stmt = $this->conn->prepare("SELECT * FROM movies WHERE title LIKE :title ORDER BY id DESC");
      $search = "%" . $title . "%";
      $stmt->bindParam(":title", $search);
      $stmt->execute();

      if($stmt->rowCount() > 0) {
        $moviesArray = $stmt->fetchAll();
        foreach($moviesArray as $movie) {
          $movies[] = $this->buildMovie($movie);
        }
      }

      return $movies;
    }

    public function create(Movie $movie) {
      $stmt = $this->conn->prepare("INSERT INTO movies (
        title, description, image, trailer, category, length, users_id, available, watched
      ) VALUES (
        :title, :description, :image, :trailer, :category, :length, :users_id, :available, :watched
      )");

      $stmt->bindParam(":title", $movie->title);
      $stmt->bindParam(":description", $movie->description);
      $stmt->bindParam(":image", $movie->image);
      $stmt->bindParam(":trailer", $movie->trailer);
      $stmt->bindParam(":category", $movie->category);
      $stmt->bindParam(":length", $movie->length);
      $stmt->bindParam(":users_id", $movie->users_id);
      $stmt->bindParam(":available", $movie->available);
      $stmt->bindParam(":watched", $movie->watched);

      $stmt->execute();

      $this->message->setMessage("Filme adicionado com sucesso!", "success", "dashboard.php");
    }

    public function update(Movie $movie) {
      $stmt = $this->conn->prepare("UPDATE movies SET
        title = :title,
        description = :description,
        image = :image,
        category = :category,
        trailer = :trailer,
        length = :length,
        available = :available,
        watched = :watched
        WHERE id = :id
      ");

      $stmt->bindParam(":title", $movie->title);
      $stmt->bindParam(":description", $movie->description);
      $stmt->bindParam(":image", $movie->image);
      $stmt->bindParam(":category", $movie->category);
      $stmt->bindParam(":trailer", $movie->trailer);
      $stmt->bindParam(":length", $movie->length);
      $stmt->bindParam(":available", $movie->available);
      $stmt->bindParam(":watched", $movie->watched);
      $stmt->bindParam(":id", $movie->id);

      $stmt->execute();

      $this->message->setMessage("Filme atualizado com sucesso!", "success", "dashboard.php");
    }

    // Alterna rapidamente o status de "Já Assisti" garantindo que o filme pertence ao usuário
    public function toggleWatched($id, $watched, $userId) {
      $stmt = $this->conn->prepare("UPDATE movies SET watched = :watched WHERE id = :id AND users_id = :users_id");
      $stmt->bindParam(":watched", $watched);
      $stmt->bindParam(":id", $id);
      $stmt->bindParam(":users_id", $userId);
      $stmt->execute();

      $statusMsg = $watched ? "Marcado como já assistido!" : "Marcado como não assistido!";
      $this->message->setMessage($statusMsg, "success", "dashboard.php");
    }

    public function destroy($id) {
      $stmt = $this->conn->prepare("DELETE FROM movies WHERE id = :id");
      $stmt->bindParam(":id", $id);
      $stmt->execute();

      $this->message->setMessage("Filme removido com sucesso!", "success", "dashboard.php");
    }

  }

