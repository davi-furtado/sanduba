<?php

/**
 * Cabeçalho + navbar compartilhados.
 * Variáveis opcionais (definidas antes do include):
 *   $titulo       - título da página
 *   $descricao    - descrição da página (meta description); sem ela, usa o slogan
 *   $paginaAtiva  - chave de MENU para destacar o link
 */

$titulo = isset($titulo) ? $titulo . ' | ' . $nome : $nome;
$descricao ??= $slogan;
$paginaAtiva ??= '';

?>

<!doctype html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?= e($titulo) ?></title>
  <meta name="description" content="<?= e($descricao) ?>" />

  <link rel="icon" href="<?= BASE_URL ?>favicon.ico" />
  <link rel="stylesheet" href="<?= BASE_URL ?>src/css/bootstrap.min.css" />
  <link rel="stylesheet" href="<?= BASE_URL ?>src/css/bootstrap-icons.css" />
  <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css" />

  <!-- Aplica o tema salvo antes da página renderizar (evita "piscar") -->
  <script src="<?= BASE_URL ?>js/theme.js"></script>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php">
        <span class="text-warning">Sanduba</span> Lanches
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarPrincipal"
        aria-controls="navbarPrincipal"
        aria-expanded="false"
        aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarPrincipal">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach (MENU as $chave => [$arquivo, $rotulo]): ?>
            <?php if ($chave === 'admin' && usuario_logado() === null) {
              continue; // o link da área admin só aparece para quem entrou
            } ?>
            <li class="nav-item">
              <a
                class="nav-link<?= $chave === $paginaAtiva ? ' active' : '' ?>"
                <?= $chave === $paginaAtiva ? 'aria-current="page"' : '' ?>
                href="<?= BASE_URL . e($arquivo) ?>"><?= e($rotulo) ?></a>
            </li>
          <?php endforeach; ?>

          <li class="nav-item">
            <a
              class="nav-link<?= $paginaAtiva === 'carrinho' ? ' active' : '' ?>"
              href="<?= BASE_URL ?>carrinho.php">
              <i class="bi bi-cart3" aria-hidden="true"></i> Carrinho
              <span class="badge text-bg-warning" id="carrinho-contador"><?= carrinho_quantidade() ?></span>
            </a>
          </li>

          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <?php if (usuario_logado() !== null): ?>
              <form action="<?= BASE_URL ?>logout.php" method="post" class="d-inline">
                <button type="submit" class="btn btn-outline-secondary">
                  <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair (<?= e(usuario_logado()) ?>)
                </button>
              </form>
            <?php else: ?>
              <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>login.php">
                <i class="bi bi-person" aria-hidden="true"></i> Entrar
              </a>
            <?php endif; ?>
          </li>

          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <button
              id="themeToggle"
              class="btn btn-outline-warning"
              type="button"
              aria-label="Alternar tema">
              <i class="bi bi-sun-fill" aria-hidden="true"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Mensagens (o js/carrinho.js também coloca alertas aqui) -->
  <div class="container mt-3" id="mensagens" aria-live="polite">
    <?php if ($flash = obter_flash()): ?>
      <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show mb-0" role="alert">
        <?= e($flash['mensagem']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
      </div>
    <?php endif; ?>
  </div>
