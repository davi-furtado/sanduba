<?php

/**
 * Card de produto.
 * Variável esperada: $produto (array).
 */

$disponivel = $produto['estoque'] > 0;

?>

<div class="card product-card h-100">
  <?php if ($produto['imagem'] !== null): ?>
    <img
      src="<?= BASE_URL . e($produto['imagem']) ?>"
      class="card-img-top"
      alt="<?= e($produto['nome']) ?>" />
  <?php else: ?>
    <div class="card-img-top card-sem-imagem d-flex align-items-center justify-content-center bg-body-secondary text-body-secondary">
      <i class="bi bi-image fs-1" aria-hidden="true"></i>
    </div>
  <?php endif; ?>

  <div class="card-body d-flex flex-column">
    <div class="d-flex justify-content-between align-items-start gap-2">
      <h3 class="h5 card-title"><?= e($produto['nome']) ?></h3>

      <?php if ($disponivel): ?>
        <span class="badge text-bg-success">Em estoque</span>
      <?php else: ?>
        <span class="badge text-bg-danger">Esgotado</span>
      <?php endif; ?>
    </div>

    <p class="card-text text-body-secondary"><?= e($produto['descricao']) ?></p>

    <div class="d-flex justify-content-between align-items-center mt-auto">
      <strong class="text-warning fs-5"><?= formatar_preco($produto['preco']) ?></strong>

      <?php if ($disponivel): ?>
        <form action="<?= BASE_URL ?>carrinho_acao.php" method="post" data-carrinho>
          <input type="hidden" name="acao" value="adicionar" />
          <input type="hidden" name="produto" value="<?= e($produto['id']) ?>" />
          <input type="hidden" name="quantidade" value="1" />
          <input type="hidden" name="voltar" value="<?= e(basename($_SERVER['SCRIPT_NAME'])) ?>" />
          <button type="submit" class="btn btn-sm btn-danger">
            <i class="bi bi-cart-plus" aria-hidden="true"></i> Adicionar
          </button>
        </form>
      <?php else: ?>
        <button type="button" class="btn btn-sm btn-secondary" disabled>Indisponível</button>
      <?php endif; ?>
    </div>
  </div>
</div>
