<?php

require __DIR__ . '/../config/config.php';
exigir_login();

$titulo = 'Gerenciar produtos';
$paginaAtiva = 'admin';
$descricao = 'Área para cadastrar, editar e excluir os produtos do cardápio da ' . $nome . '.';

// Mesma busca do cardápio: texto (q) e categoria pela URL.
$filtros = filtros_da_busca($_GET);
$produtos = buscar_produtos($filtros);
$buscando = $filtros['q'] !== '' || $filtros['categoria'] !== '';

require __DIR__ . '/../includes/cabecalho.php';
?>

<main>
  <section class="py-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="fw-bold mb-0">
          Gerenciar <span class="text-warning">produtos</span>
        </h1>

        <a href="<?= BASE_URL ?>admin/produto_form.php" class="btn btn-warning fw-bold">
          <i class="bi bi-plus-lg" aria-hidden="true"></i> Novo produto
        </a>
      </div>

      <form method="get" class="row g-2 mb-4" role="search">
        <div class="col-md-5">
          <label for="q" class="visually-hidden">Buscar</label>
          <input
            type="search"
            class="form-control"
            id="q"
            name="q"
            value="<?= e($filtros['q']) ?>"
            maxlength="60"
            placeholder="Buscar por nome ou descrição" />
        </div>

        <div class="col-md-3">
          <label for="categoria" class="visually-hidden">Categoria</label>
          <select class="form-select" id="categoria" name="categoria">
            <option value="">Todas as categorias</option>
            <?php foreach (CATEGORIAS as $categoria): ?>
              <option value="<?= e($categoria) ?>" <?= $filtros['categoria'] === $categoria ? 'selected' : '' ?>>
                <?= e($categoria) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 d-flex gap-2">
          <button type="submit" class="btn btn-outline-warning">Filtrar</button>
          <?php if ($buscando): ?>
            <a href="<?= BASE_URL ?>admin/produtos.php" class="btn btn-outline-secondary">Limpar</a>
          <?php endif; ?>
        </div>
      </form>

      <?php if ($produtos === []): ?>
        <div class="alert alert-secondary" role="status">Nenhum produto encontrado.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Produto</th>
                <th scope="col">Categoria</th>
                <th scope="col" class="text-end">Preço</th>
                <th scope="col" class="text-end">Estoque</th>
                <th scope="col" class="text-center">Destaque</th>
                <th scope="col" class="text-end">Ações</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($produtos as $produto): ?>
                <tr>
                  <td><?= e($produto['id']) ?></td>
                  <td><?= e($produto['nome']) ?></td>
                  <td><?= e($produto['categoria']) ?></td>
                  <td class="text-end"><?= formatar_preco($produto['preco']) ?></td>
                  <td class="text-end">
                    <?php if ($produto['estoque'] > 0): ?>
                      <?= $produto['estoque'] ?>
                    <?php else: ?>
                      <span class="badge text-bg-danger">Esgotado</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <?= $produto['destaque'] ? '<i class="bi bi-star-fill text-warning" aria-label="Sim"></i>' : '<span class="text-body-secondary">-</span>' ?>
                  </td>
                  <td class="text-end text-nowrap">
                    <a
                      href="<?= BASE_URL ?>admin/produto_form.php?id=<?= e($produto['id']) ?>"
                      class="btn btn-sm btn-outline-warning">
                      <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                    </a>
                    <a
                      href="<?= BASE_URL ?>admin/produto_excluir.php?id=<?= e($produto['id']) ?>"
                      class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <p class="text-body-secondary"><?= count($produtos) ?> <?= count($produtos) === 1 ? 'produto' : 'produtos' ?>.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
