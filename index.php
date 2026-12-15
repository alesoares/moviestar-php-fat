<?php
  require_once "templates/header.php";
  require_once "dao/MovieDAO.php";
  require_once "dao/ReviewDAO.php";

  $movieDao = new MovieDAO($conn, $BASE_URL);
  $reviewDao = new ReviewDAO($conn, $BASE_URL);
  $latestMovies = $movieDao->getLatestMovies();

?>

  <div id="main-container" class="container">
    <h2 class="section-title">Catálogo de Filmes</h2>
    <p class="section-description">Confira os títulos disponíveis e os próximos lançamentos do catálogo</p>

    <div class="movies-grid">
      <?php if(count($latestMovies) > 0): ?>
        <?php foreach($latestMovies as $movie): ?>
          <?php $rating = $reviewDao->getRatings($movie->id); ?>
          <div class="movie-card <?= !$movie->available ? 'card-unavailable' : '' ?>">
            <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="card-img-wrapper">
              <img src="<?= $BASE_URL ?>img/movies/<?= !empty($movie->image) ? rawurlencode($movie->image) : 'movie_cover.jpg' ?>" alt="<?= $movie->title ?>">
              <span class="catalog-badge <?= $movie->available ? 'available' : 'unavailable' ?>">
                <?= $movie->available ? 'Disponível' : 'Indisponível' ?>
              </span>
            </a>

            <div class="card-body">
              <div class="card-meta-row">
                <span class="movie-category"><?= $movie->category ?> • <?= $movie->length ?: 'N/A' ?></span>
                <span class="movie-rating">★ <?= is_numeric($rating) ? $rating : 'S/N' ?></span>
              </div>

              <h3 class="movie-title">
                <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>"><?= $movie->title ?></a>
              </h3>

              <p class="movie-desc"><?= mb_strimwidth($movie->description, 0, 90, "...") ?></p>

              <div class="card-footer-actions">
                <?php if(!empty($movie->trailer)): ?>
                  <a href="<?= $movie->trailer ?>" target="_blank" class="card-btn card-btn-sm">▶ Assistir Trailer</a>
                <?php else: ?>
                  <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="card-btn card-btn-sm">Ver Detalhes</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="section-description">Ainda não há filmes cadastrados no catálogo!</p>
      <?php endif; ?>
    </div>
  </div>
  
<?php
  require_once "templates/footer.php";
?>
