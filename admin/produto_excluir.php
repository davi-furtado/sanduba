<?php

require __DIR__ . '/../config/config.php';
exigir_login();

$id = (string) ($_POST['id'] ?? $_GET['id'] ?? '');
$produto = buscar_produto($id);

if ($produto === null) {
  definir_flash('danger', 'Produto não encontrado.');
  header('Location: ' . BASE_URL . 'admin/produtos.php');
  exit;
}

// POST: o cliente confirmou, então exclui. GET: mostra a tela de confirmação.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  excluir_produto((int) $id);
  definir_flash('success', $produto['nome'] . ' foi excluído.');
  header('Location: ' . BASE_URL . 'admin/produtos.php');
  exit;
}

$titulo = 'Excluir produto';
$paginaAtiva = 'admin';
$descricao = 'Confirmação para excluir um produto do cardápio da ' . $nome . '.';

require __DIR__ . '/../includes/cabecalho.php';
?>

<main>
  <section class="py-5">
    <div class="container" style="max-width: 560px">
      <h1 class="fw-bold mb-4">
        Excluir <span class="text-danger">produto</span>
      </h1>

      <div class="card mb-4">
        <div class="card-body">
          <p class="mb-2">Tem certeza que deseja excluir este produto? Essa ação não pode ser desfeita.</p>
          <p class="mb-0">
            <strong><?= e($produto['nome']) ?></strong>
            (<?= e($produto['categoria']) ?>, <?= formatar_preco($produto['preco']) ?>)
          </p>
        </div>
      </div>

      <form method="post" class="d-flex gap-2">
        <input type="hidden" name="id" value="<?= e($produto['id']) ?>" />
        <button type="submit" class="btn btn-danger fw-bold">Sim, excluir</button>
        <a href="<?= BASE_URL ?>admin/produtos.php" class="btn btn-outline-secondary">Cancelar</a>
      </form>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
