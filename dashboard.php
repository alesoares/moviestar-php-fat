<?php
  require_once "templates/header.php";
  require_once "models/User.php";
  require_once "dao/UserDAO.php";
  require_once "dao/MovieDAO.php";

  $user = new User();
  $userDao = new UserDAO($conn, $BASE_URL);
  $movieDao = new MovieDAO($conn, $BASE_URL);

  // Protege a rota
  $userData = $userDao->verifyToken(true);
  $userMovies = $movieDao->getMoviesByUserId($userData->id);
?>
  <div id="main-container" class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <div>
        <h2 class="section-title">Meus Filmes</h2>
        <p class="section-description" style="margin-bottom: 0;">Gerencie sua lista pessoal e marque os que você já assistiu</p>
      </div>
      <a href="<?= $BASE_URL ?>newmovie.php" class="card-btn" style="width: auto; padding: 10px 20px; text-decoration: none;">+ Adicionar Filme</a>
    </div>

    <?php if(count($userMovies) > 0): ?>
      <table class="movies-table">
        <thead>
          <tr>
            <th>Capa</th>
            <th>Título</th>
            <th>Categoria</th>
            <th>Catálogo</th>
            <th>Meu Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($userMovies as $movie): ?>
            <tr>
              <td>
                <img src="<?= $BASE_URL ?>img/movies/<?= !empty($movie->image) ? rawurlencode($movie->image) : 'movie_cover.jpg' ?>" alt="<?= $movie->title ?>" class="table-cover">
              </td>
              <td><strong><?= $movie->title ?></strong></td>
              <td><?= $movie->category ?></td>
              <td>
                <?php if($movie->available): ?>
                  <span class="badge-status available">Disponível</span>
                <?php else: ?>
                  <span class="badge-status unavailable">Indisponível</span>
                <?php endif; ?>
              </td>
              <td>
                <!-- Botão de clique rápido para alternar "Já Assisti" -->
                <form action="<?= $BASE_URL ?>movie_process.php" method="POST" style="display: inline;">
                  <input type="hidden" name="type" value="toggle_watched">
                  <input type="hidden" name="id" value="<?= $movie->id ?>">
                  <input type="hidden" name="watched" value="<?= $movie->watched ? 0 : 1 ?>">
                  <button type="submit" class="btn-watched <?= $movie->watched ? 'is-watched' : 'not-watched' ?>">
                    <?= $movie->watched ? '✔ Já Assisti' : '⏳ Não Assisti' ?>
                  </button>
                </form>
              </td>
              <td class="actions-column">
                <a href="<?= $BASE_URL ?>editmovie.php?id=<?= $movie->id ?>" class="btn-action edit">Editar</a>
                <form action="<?= $BASE_URL ?>movie_process.php" method="POST" style="display: inline;">
                  <input type="hidden" name="type" value="delete">
                  <input type="hidden" name="id" value="<?= $movie->id ?>">
                  <button type="submit" class="btn-action delete" onclick="return confirm('Tem certeza que deseja excluir este filme?')">Excluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="section-description">Você ainda não cadastrou nenhum filme. Clique no botão acima para começar!</p>
    <?php endif; ?>
  </div>
<?php
  require_once "templates/footer.php";
?>
