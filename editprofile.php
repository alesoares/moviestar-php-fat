<?php

  require_once "templates/header.php";
  require_once "models/User.php";
  require_once "dao/UserDAO.php";

  $user = new User();
  $userDao = new UserDAO($conn, $BASE_URL);

  // Exige autenticação
  $userData = $userDao->verifyToken(true);
  $fullName = $user->getFullName($userData);

?>

  <div id="main-container" class="container">
    <div id="auth-row">
      <!-- Coluna 1: Dados Cadastrais -->
      <div id="login-container">
        <h2>Meu Perfil</h2>
        <p class="section-description" style="text-align: center;"><?= $fullName ?></p>
        <form action="<?= $BASE_URL ?>user_process.php" method="POST">
          <input type="hidden" name="type" value="update">
          <div class="form-group">
            <label for="name">Nome:</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= $userData->name ?>">
          </div>
          <div class="form-group">
            <label for="lastname">Sobrenome:</label>
            <input type="text" class="form-control" id="lastname" name="lastname" value="<?= $userData->lastname ?>">
          </div>
          <div class="form-group">
            <label for="email">E-mail (somente leitura):</label>
            <input type="email" readonly class="form-control" id="email" name="email" value="<?= $userData->email ?>" style="background-color: #CCC; cursor: not-allowed;">
          </div>
          <div class="form-group">
            <label for="bio">Sobre você (Bio):</label>
            <textarea class="form-control" name="bio" id="bio" rows="4" placeholder="Conte um pouco sobre seus gostos cinematográficos..."><?= $userData->bio ?></textarea>
          </div>
          <input type="submit" class="card-btn" value="Salvar Alterações">
        </form>
      </div>

      <!-- Coluna 2: Alterar Senha -->
      <div id="register-container">
        <h2>Alterar Senha</h2>
        <p class="section-description" style="text-align: center;">Digite a nova senha para atualizar</p>
        <form action="<?= $BASE_URL ?>user_process.php" method="POST">
          <input type="hidden" name="type" value="changepassword">
          <div class="form-group">
            <label for="password">Nova Senha:</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Digite sua nova senha">
          </div>
          <div class="form-group">
            <label for="confirmpassword">Confirme a Nova Senha:</label>
            <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirme sua nova senha">
          </div>
          <input type="submit" class="card-btn" value="Atualizar Senha">
        </form>
      </div>
    </div>
  </div>

<?php

  require_once "templates/footer.php";
  
?>
