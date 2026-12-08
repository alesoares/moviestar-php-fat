<?php
  require_once "templates/header.php";
  require_once "models/User.php";
  require_once "dao/UserDAO.php";

  $userDao = new UserDAO($conn, $BASE_URL);
  $userData = $userDao->verifyToken(true);
?>
  <div id="main-container" class="container">
    <div class="movie-form-wrapper">
      <h2 class="section-title">Adicionar Filme</h2>
      <p class="section-description">Preencha os dados e configure a disponibilidade no catálogo</p>
      
      <form action="<?= $BASE_URL ?>movie_process.php" id="add-movie-form" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="create">
        
        <div class="movie-form-grid">
          <!-- Coluna Esquerda (5 inputs) -->
          <div class="movie-form-col">
            <div class="form-group">
              <label for="title">Título:</label>
              <input type="text" class="form-control" id="title" name="title" placeholder="Digite o título do filme" required>
            </div>

            <div class="form-group">
              <label for="category">Categoria:</label>
              <select name="category" id="category" class="form-control" required>
                <option value="">Selecione</option>
                <option value="Ação">Ação</option>
                <option value="Drama">Drama</option>
                <option value="Comédia">Comédia</option>
                <option value="Fantasia / Ficção">Fantasia / Ficção</option>
                <option value="Romance">Romance</option>
                <option value="Suspense / Terror">Suspense / Terror</option>
              </select>
            </div>

            <div class="form-group">
              <label for="length">Duração:</label>
              <input type="text" class="form-control" id="length" name="length" placeholder="Ex: 2h 15m">
            </div>

            <div class="form-group">
              <label for="trailer">Trailer (Link do YouTube):</label>
              <input type="text" class="form-control" id="trailer" name="trailer" placeholder="Insira o link do trailer">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
              <label for="image">Capa do Filme (JPG/PNG):</label>
              <input type="file" class="form-control" name="image" id="image" accept="image/jpeg, image/png">
            </div>
          </div>

          <!-- Coluna Direita (2 selects + Sinopse Fixa + Botão alinhado na base) -->
          <div class="movie-form-col">
            <div>
              <div class="form-group">
                <label for="available">Disponibilidade no Catálogo:</label>
                <select name="available" id="available" class="form-control">
                  <option value="1" selected>Disponível para assistir</option>
                  <option value="0">Indisponível (Em breve / Fora de catálogo)</option>
                </select>
              </div>

              <div class="form-group">
                <label for="watched">Status Pessoal:</label>
                <select name="watched" id="watched" class="form-control">
                  <option value="0" selected>Ainda não assisti (Quero ver)</option>
                  <option value="1">Já assisti</option>
                </select>
              </div>

              <div class="form-group">
                <label for="description">Descrição / Sinopse:</label>
                <textarea name="description" id="description" class="form-control" placeholder="Breve resumo do filme..."></textarea>
              </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
              <input type="submit" class="card-btn" style="margin-top: 0;" value="Adicionar Filme">
              </div>
          </div>
        </div>

      </form>
    </div>
  </div>

<?php
  require_once "templates/footer.php";
?>
