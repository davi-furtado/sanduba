<?php

require __DIR__ . '/config/config.php';

$titulo = 'Cardápio';
$paginaAtiva = 'cardapio';
$descricao = 'Cardápio da ' . $nome . ': lanches, porções, bebidas e sobremesas com preços e disponibilidade.';

// Busca e filtros vêm da URL (GET), por isso o resultado pode ser compartilhado por link.
$filtros = filtros_da_busca($_GET);
$produtos = buscar_produtos($filtros);
$buscando = $filtros['q'] !== '' || $filtros['categoria'] !== '' || $filtros['disponiveis'];

require __DIR__ . '/includes/cabecalho.php';
?>

<main>
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h1 class="fw-bold">
          Nosso <span class="text-warning">Cardápio</span>
        </h1>

        <p class="text-body-secondary">
          Escolha seus favoritos e monte seu pedido.
        </p>
      </div>

      <!-- Busca e filtros (formulário GET) -->
      <form method="get" action="cardapio.php" class="card card-body mb-5" role="search">
        <div class="row g-3 align-items-end">
          <div class="col-lg-4">
            <label for="q" class="form-label">Buscar</label>
            <input
              type="search"
              class="form-control"
              id="q"
              name="q"
              value="<?= e($filtros['q']) ?>"
              maxlength="60"
              placeholder="Nome ou ingrediente" />
          </div>

          <div class="col-sm-6 col-lg-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-select" id="categoria" name="categoria">
              <option value="">Todas</option>
              <?php foreach (CATEGORIAS as $categoria): ?>
                <option value="<?= e($categoria) ?>" <?= $filtros['categoria'] === $categoria ? 'selected' : '' ?>>
                  <?= e($categoria) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-sm-6 col-lg-3">
            <label for="ordem" class="form-label">Ordenar por</label>
            <select class="form-select" id="ordem" name="ordem">
              <?php foreach (ORDENACOES as $chave => [$rotulo]): ?>
                <option value="<?= e($chave) ?>" <?= $filtros['ordem'] === $chave ? 'selected' : '' ?>>
                  <?= e($rotulo) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-bold flex-grow-1">
              <i class="bi bi-search" aria-hidden="true"></i> Buscar
            </button>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
          <div class="form-check mb-0">
            <input
              class="form-check-input"
              type="checkbox"
              id="disponiveis"
              name="disponiveis"
              value="1"
              <?= $filtros['disponiveis'] ? 'checked' : '' ?> />
            <label class="form-check-label" for="disponiveis">Mostrar só o que está em estoque</label>
          </div>

          <?php if ($buscando): ?>
            <a href="cardapio.php" class="btn btn-sm btn-outline-secondary">Limpar filtros</a>
          <?php endif; ?>
        </div>
      </form>

      <?php if ($buscando): ?>
        <p class="text-body-secondary" role="status">
          <?= count($produtos) ?> <?= count($produtos) === 1 ? 'produto encontrado' : 'produtos encontrados' ?>.
        </p>
      <?php endif; ?>

      <?php if ($produtos === []): ?>
        <div class="alert alert-secondary text-center" role="status">
          Nenhum produto encontrado. Tente outro termo ou <a href="cardapio.php" class="alert-link">veja o cardápio completo</a>.
        </div>
      <?php endif; ?>

      <?php foreach (agrupar_por_categoria($produtos) as $categoria => $grupo): ?>
        <h2 class="h3 border-bottom pb-2 mb-4"><?= e($categoria) ?></h2>

        <div class="row g-4 mb-5">
          <?php foreach ($grupo as $produto): ?>
            <div class="col-md-6 col-lg-4">
              <?php include __DIR__ . '/includes/card-produto.php'; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
