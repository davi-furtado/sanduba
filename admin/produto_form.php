<?php

require __DIR__ . '/../config/config.php';
exigir_login();

// Com ?id= é edição (o formulário já vem preenchido); sem id é cadastro.
$id = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$produtoAtual = null;

if ($id !== '') {
  $produtoAtual = buscar_produto($id);

  if ($produtoAtual === null) {
    definir_flash('danger', 'Produto não encontrado.');
    header('Location: ' . BASE_URL . 'admin/produtos.php');
    exit;
  }
}

// Erros e valores digitados devolvidos por produto_salvar.php (usados uma vez).
$erros = $_SESSION['produto_erros'] ?? [];
$antigo = $_SESSION['produto_antigo'] ?? [];
unset($_SESSION['produto_erros'], $_SESSION['produto_antigo']);

// Valores do formulário: o que foi digitado (se houve erro), senão o produto do banco.
$valores = $antigo !== [] ? $antigo : [
  'nome' => $produtoAtual['nome'] ?? '',
  'categoria' => $produtoAtual['categoria'] ?? '',
  'descricao' => $produtoAtual['descricao'] ?? '',
  'preco' => $produtoAtual !== null ? number_format($produtoAtual['preco'] / 100, 2, ',', '') : '',
  'imagem' => $produtoAtual['imagem'] ?? '',
  'estoque' => (string) ($produtoAtual['estoque'] ?? '10'),
  'destaque' => $produtoAtual['destaque'] ?? false
];
$destaque = $antigo !== [] ? isset($antigo['destaque']) : (bool) $valores['destaque'];

$editando = $produtoAtual !== null;
$titulo = $editando ? 'Editar produto' : 'Novo produto';
$paginaAtiva = 'admin';
$descricao = 'Formulário de cadastro e edição de produtos do cardápio da ' . $nome . '.';

require __DIR__ . '/../includes/cabecalho.php';
?>

<main>
  <section class="py-5">
    <div class="container" style="max-width: 720px">
      <h1 class="fw-bold mb-4">
        <?= $editando ? 'Editar' : 'Novo' ?> <span class="text-warning">produto</span>
      </h1>

      <?php if ($erros !== []): ?>
        <div class="alert alert-danger" role="alert">
          <strong>Não foi possível salvar.</strong> Corrija os campos destacados:
          <ul class="mb-0 mt-2">
            <?php foreach ($erros as $erro): ?>
              <li><?= e($erro) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>admin/produto_salvar.php" method="post" novalidate>
        <?php if ($editando): ?>
          <input type="hidden" name="id" value="<?= e($produtoAtual['id']) ?>" />
        <?php endif; ?>

        <div class="mb-3">
          <label for="nome" class="form-label">Nome</label>
          <input
            type="text"
            class="form-control<?= invalido($erros, 'nome') ?>"
            id="nome"
            name="nome"
            value="<?= e($valores['nome']) ?>"
            maxlength="100"
            required />
          <div class="invalid-feedback"><?= e($erros['nome'] ?? '') ?></div>
        </div>

        <div class="mb-3">
          <label for="categoria" class="form-label">Categoria</label>
          <select class="form-select<?= invalido($erros, 'categoria') ?>" id="categoria" name="categoria" required>
            <option value="">Escolha...</option>
            <?php foreach (CATEGORIAS as $categoria): ?>
              <option value="<?= e($categoria) ?>" <?= $valores['categoria'] === $categoria ? 'selected' : '' ?>>
                <?= e($categoria) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($erros['categoria'] ?? '') ?></div>
        </div>

        <div class="mb-3">
          <label for="descricao" class="form-label">Descrição</label>
          <textarea
            class="form-control<?= invalido($erros, 'descricao') ?>"
            id="descricao"
            name="descricao"
            rows="3"
            maxlength="255"
            required><?= e($valores['descricao']) ?></textarea>
          <div class="invalid-feedback"><?= e($erros['descricao'] ?? '') ?></div>
        </div>

        <div class="row">
          <div class="col-sm-6 mb-3">
            <label for="preco" class="form-label">Preço (R$)</label>
            <input
              type="text"
              inputmode="decimal"
              class="form-control<?= invalido($erros, 'preco') ?>"
              id="preco"
              name="preco"
              value="<?= e($valores['preco']) ?>"
              placeholder="22,90"
              required />
            <div class="invalid-feedback"><?= e($erros['preco'] ?? '') ?></div>
          </div>

          <div class="col-sm-6 mb-3">
            <label for="estoque" class="form-label">Estoque</label>
            <input
              type="number"
              class="form-control<?= invalido($erros, 'estoque') ?>"
              id="estoque"
              name="estoque"
              value="<?= e($valores['estoque']) ?>"
              min="0"
              max="9999"
              required />
            <div class="invalid-feedback"><?= e($erros['estoque'] ?? '') ?></div>
          </div>
        </div>

        <div class="mb-3">
          <label for="imagem" class="form-label">Imagem</label>
          <select class="form-select<?= invalido($erros, 'imagem') ?>" id="imagem" name="imagem">
            <option value="">Sem imagem</option>
            <?php foreach (imagens_disponiveis() as $imagem): ?>
              <option value="<?= e($imagem) ?>" <?= $valores['imagem'] === $imagem ? 'selected' : '' ?>>
                <?= e(basename($imagem)) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($erros['imagem'] ?? '') ?></div>
          <div class="form-text">Imagens da pasta <code>assets/</code> (formato .jxl).</div>
        </div>

        <div class="form-check mb-4">
          <input
            class="form-check-input"
            type="checkbox"
            id="destaque"
            name="destaque"
            value="1"
            <?= $destaque ? 'checked' : '' ?> />
          <label class="form-check-label" for="destaque">Mostrar nos destaques da página inicial</label>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-warning fw-bold">
            <?= $editando ? 'Salvar alterações' : 'Cadastrar produto' ?>
          </button>
          <a href="<?= BASE_URL ?>admin/produtos.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
