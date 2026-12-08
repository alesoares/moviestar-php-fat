<?php
  require_once "templates/header.php";
  require_once "dao/MovieDAO.php";

  $movieDao = new MovieDAO($conn, $BASE_URL);
  $q = filter_input(INPUT_GET, "q");
  $movies = $movieDao->findByTitle($q);
?>
  <div id="main-container" class="container">
    <h2 class="section-title">Você está buscando por: <span style="color: #F5C518;"><?= htmlspecialchars($q) ?></span></h2>
    <p class="section-description">Resultados encontrados no catálogo</p>

    <div class="movies-grid">
      <?php if(count($movies) > 0): ?>
        <?php foreach($movies as $movie): ?>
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
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="section-description">Nenhum filme encontrado com esse título. <a href="<?= $BASE_URL ?>" style="color: #F5C518;">Voltar ao catálogo</a>.</p>
      <?php endif; ?>
    </div>
  </div>
<?php
  require_once "templates/footer.php";
?>
