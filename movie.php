<?php
  require_once "templates/header.php";
  require_once "models/Movie.php";
  require_once "dao/MovieDAO.php";
  require_once "dao/ReviewDAO.php";

  $id = filter_input(INPUT_GET, "id");
  $movieDao = new MovieDAO($conn, $BASE_URL);
  $reviewDao = new ReviewDAO($conn, $BASE_URL);

  if(empty($id)) {
    $message->setMessage("O filme não foi encontrado!", "error", "index.php");
    exit;
  }

  $movie = $movieDao->findById($id);

  // Se o visitante não estiver logado, redireciona para login/cadastro ao clicar no filme
  if(empty($userData)) {
    $message->setMessage("Faça login ou crie sua conta para acessar os detalhes e avaliar!", "error", "auth.php");
    exit;
  }

  if(!$movie) {
    $message->setMessage("O filme não foi encontrado!", "error", "index.php");
    exit;
  }

  // Verifica se o filme pertence ao usuário logado ou se ele já avaliou
  $userOwnsMovie = false;
  $alreadyReviewed = false;

  if(!empty($userData)) {
    if($userData->id === $movie->users_id) {
      $userOwnsMovie = true;
    }
    $alreadyReviewed = $reviewDao->hasAlreadyReviewed($id, $userData->id);
  }

  $movieReviews = $reviewDao->getMoviesReview($id);
  $rating = $reviewDao->getRatings($id);
?>
  <div id="main-container" class="container">
    <div class="movie-detail-grid">
      <!-- Capa -->
      <div>
        <img src="<?= $BASE_URL ?>img/movies/<?= !empty($movie->image) ? rawurlencode($movie->image) : 'movie_cover.jpg' ?>" alt="<?= $movie->title ?>" style="width: 100%; border-radius: 8px; border: 1px solid #333;">
      </div>

      <!-- Informações e Avaliações -->
      <div>
        <h1 class="section-title" style="margin-top: 0;"><?= $movie->title ?></h1>
        <p class="movie-category" style="font-size: 14px; margin-bottom: 15px;">
          <?= $movie->category ?> • Duração: <?= $movie->length ?: 'N/A' ?> • 
          <strong>⭐ Nota: <?= $rating ?></strong>
        </p>
        <p style="color: #DDD; line-height: 1.6; margin-bottom: 20px;"><?= $movie->description ?></p>

        <?php if(!empty($movie->trailer)): ?>
          <a href="<?= $movie->trailer ?>" target="_blank" class="card-btn" style="display: inline-block; width: auto; padding: 10px 24px; text-decoration: none; margin-bottom: 30px;">▶ Assistir Trailer no YouTube</a>
        <?php endif; ?>

        <!-- Formulário de Crítica -->
        <?php if(!empty($userData) && !$alreadyReviewed): ?>
          <div style="background-color: #121212; padding: 20px; border-radius: 8px; border: 1px solid #222; margin-bottom: 30px;">
            <h3 style="margin-bottom: 10px; font-size: 18px;">Envie sua avaliação</h3>
            <form action="<?= $BASE_URL ?>review_process.php" method="POST">
              <input type="hidden" name="type" value="create">
              <input type="hidden" name="movies_id" value="<?= $movie->id ?>">
              <div class="form-group">
                <label for="rating">Nota (1 a 5 estrelas):</label>
                <select name="rating" id="rating" class="form-control" required>
                  <option value="">Selecione a nota</option>
                  <option value="5">⭐⭐⭐⭐⭐ (5 - Excelente)</option>
                  <option value="4">⭐⭐⭐⭐ (4 - Muito Bom)</option>
                  <option value="3">⭐⭐⭐ (3 - Bom)</option>
                  <option value="2">⭐⭐ (2 - Regular)</option>
                  <option value="1">⭐ (1 - Fraco)</option>
                </select>
              </div>
              <div class="form-group">
                <label for="review">Seu comentário:</label>
                <textarea name="review" id="review" rows="3" class="form-control" placeholder="O que você achou do filme?" required></textarea>
              </div>
              <input type="submit" class="card-btn" value="Enviar Crítica">
            </form>
          </div>
        <?php endif; ?>

        <!-- Lista de Críticas -->
        <h3 class="section-title" style="font-size: 20px;">Críticas dos Usuários (<?= count($movieReviews) ?>)</h3>
        <?php if(count($movieReviews) > 0): ?>
          <?php foreach($movieReviews as $review): ?>
            <div style="background-color: #121212; padding: 15px; border-radius: 8px; border: 1px solid #222; margin-bottom: 12px;">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <strong style="color: #F5C518;"><?= $review->user->name ?> <?= $review->user->lastname ?></strong>
                <span>⭐ <?= $review->rating ?> / 5</span>
              </div>
              <p style="color: #CCC; font-size: 14px;"><?= $review->review ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="section-description">Ainda não há críticas para este filme.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php
  require_once "templates/footer.php";
?>
