<?php
  require_once "globals.php";
  require_once "db.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Filmes</title>
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cloudflare.com" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cloudflare.com" />
  <!-- CSS do Projeto -->
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <div class="container mt-5 text-center">
    <h1 class="text-success"><i class="fas fa-check-circle"></i> MovieStar • Conexão com MySQL Ativa!</h1>
    <p class="text-muted">Base URL: <?= $BASE_URL ?></p>
  </div>
</body>
</html>
