<?php
  require_once "globals.php";
  require_once "db.php";
  require_once "dao/UserDAO.php";
  require_once "models/Message.php";

  $message = new Message($BASE_URL);
  $flassMessage = $message->getMessage();

  if(!empty($flassMessage["msg"])) {
    $message->clearMessage();
  }

  $userDao = new UserDAO($conn, $BASE_URL);
  $userData = $userDao->verifyToken(false);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MovieStar</title>
  <!-- CSS do Projeto -->
  <link rel="stylesheet" href="<?= $BASE_URL ?>css/styles.css?v=3">
</head>
<body>
  <header>
    <nav id="main-navbar" class="navbar navbar-expand-lg">
      <div class="container">
        <a href="<?= $BASE_URL ?>" class="navbar-brand">
          <span id="moviestar-title">MovieStar</span>
        </a>
        <form action="<?= $BASE_URL ?>search.php" method="GET" id="search-form">
          <input type="text" name="q" id="search" class="form-control" type="search" placeholder="Buscar Filmes" aria-label="Search">
          <button type="submit"></button>
        </form>
        <div id="navbar">
          <ul class="navbar-nav" style="display: flex; align-items: center; gap: 20px;">
            <li class="nav-item">
              <a href="<?= $BASE_URL ?>" class="nav-link">Catálogo</a>
            </li>
            <?php if($userData): ?>
              <li class="nav-item">
                <a href="<?= $BASE_URL ?>newmovie.php" class="nav-link">+ Incluir Filme</a>
              </li>
              <li class="nav-item">
                <a href="<?= $BASE_URL ?>dashboard.php" class="nav-link">Meus Filmes</a>
              </li>
              <li class="nav-item dropdown-user">
                <span class="nav-link bold"><?= $userData->name ?> ▾</span>
                <ul class="dropdown-menu-user">
                  <li><a href="<?= $BASE_URL ?>editprofile.php">Meu Perfil</a></li>
                  <li><a href="<?= $BASE_URL ?>logout.php">Sair</a></li>
                </ul>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a href="<?= $BASE_URL ?>auth.php" class="nav-link">Entrar / Cadastrar</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <?php if(!empty($flassMessage["msg"])): ?>
    <div class="msg-container">
      <p class="msg <?= $flassMessage["type"] ?>"><?= $flassMessage["msg"] ?></p>
    </div>
  <?php endif; ?>
