<?php
  require_once "templates/header.php";
  require_once "dao/MovieDAO.php";

  $movieDao = new MovieDAO($conn, $BASE_URL);
  $latestMovies = $movieDao->getLatestMovies();
?>
  <div id="main-container" class="container">
    <h2 class="section-title">Catálogo de Filmes</h2>
    <p class="section-description">Confira os títulos disponíveis e os próximos lançamentos do catálogo</p>

    <div class="movies-grid">
      <?php if(count($latestMovies) > 0): ?>
        <?php foreach($latestMovies as $movie): ?>
          <div class="movie-card <?= !$movie->available ? 'card-unavailable' : '' ?>">
            <div class="card-img-wrapper">
              <img src="<?= $BASE_URL ?>img/movies/<?= !empty($movie->image) ? $movie->image : 'movie_cover.jpg' ?>" alt="<?= $movie->title ?>">
              <span class="catalog-badge <?= $movie->available ? 'available' : 'unavailable' ?>">
                <?= $movie->available ? 'Disponível' : 'Indisponível' ?>
              </span>
            </div>
            <div class="card-body">
              <span class="movie-category"><?= $movie->category ?> • <?= $movie->length ?: 'N/A' ?></span>
              <h3 class="movie-title"><?= $movie->title ?></h3>
              <p class="movie-desc"><?= mb_strimwidth($movie->description, 0, 95, "...") ?></p>
              <?php if(!empty($movie->trailer)): ?>
                <a href="<?= $movie->trailer ?>" target="_blank" class="card-btn" style="display: block; text-align: center; text-decoration: none; font-size: 14px; padding: 8px;">Assistir Trailer</a>
              <?php endif; ?>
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
