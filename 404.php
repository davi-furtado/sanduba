<?php

require __DIR__ . '/config/config.php';

http_response_code(404);

$titulo = 'Página não encontrada';
$descricao = 'A página que você procura não existe na ' . $nome . '. Volte ao início ou veja o cardápio.';

require __DIR__ . '/includes/cabecalho.php';
?>

<main class="py-5">
  <div class="container text-center py-5">
    <div class="display-1 fw-bold text-warning">404</div>

    <h1 class="fw-bold mt-3">Página não encontrada</h1>

    <p class="lead text-body-secondary">
      Parece que esse lanche foi parar no lugar errado.
    </p>

    <a href="<?= BASE_URL ?>index.php" class="btn btn-warning fw-bold mt-3">
      Voltar para o início
    </a>
  </div>
</main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
