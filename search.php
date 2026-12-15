<?php
  require_once "templates/header.php";
  require_once "dao/MovieDAO.php";
  require_once "dao/ReviewDAO.php";

  $movieDao = new MovieDAO($conn, $BASE_URL);
  $reviewDao = new ReviewDAO($conn, $BASE_URL);

  $q = filter_input(INPUT_GET, "q");
  $movies = $movieDao->findByTitle($q);

  // Se encontrar exatamente 1 filme, leva direto para a ficha completa dele
  if(count($movies) === 1) {
    header("Location: " . $BASE_URL . "movie.php?id=" . $movies[0]->id);
    exit;
  }

?>

  <div id="main-container" class="container">
    <h2 class="section-title">Resultados para: <span style="color: #F5C518;"><?= htmlspecialchars($q) ?></span></h2>
    <p class="section-description"><?= count($movies) ?> título(s) encontrado(s)</p>

    <div class="search-results-list">
      <?php if(count($movies) > 0): ?>
        <?php foreach($movies as $movie): ?>
          <?php $rating = $reviewDao->getRatings($movie->id); ?>
          <div class="search-detail-row">
            <img src="<?= $BASE_URL ?>img/movies/<?= !empty($movie->image) ? rawurlencode($movie->image) : 'movie_cover.jpg' ?>" alt="<?= $movie->title ?>" class="search-row-cover">
            <div class="search-row-info">
              <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px; flex-wrap: wrap;">
                <h3 style="font-size: 20px; margin: 0;"><?= $movie->title ?></h3>
                <span class="badge-status <?= $movie->available ? 'available' : 'unavailable' ?>">
                  <?= $movie->available ? 'Disponível' : 'Indisponível' ?>
                </span>
                <span class="movie-rating">★ <?= is_numeric($rating) ? $rating : 'S/N' ?></span>
              </div>

              <p class="movie-category" style="margin-bottom: 10px;"><?= $movie->category ?> • Duração: <?= $movie->length ?: 'N/A' ?></p>
              <p style="color: #CCC; font-size: 14px; line-height: 1.5; margin-bottom: 16px;"><?= $movie->description ?></p>

              <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="card-btn" style="width: auto; padding: 8px 18px; margin-top: 0; text-decoration: none; font-size: 14px;">Ver Ficha e Críticas</a>
                <?php if(!empty($movie->trailer)): ?>
                  <a href="<?= $movie->trailer ?>" target="_blank" class="btn-action" style="background-color: #222; color: #FFF; padding: 8px 18px; display: inline-flex; align-items: center;">▶ Assistir Trailer</a>
                <?php endif; ?>
              </div>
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
