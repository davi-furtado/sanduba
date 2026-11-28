<?php

require __DIR__ . '/config/config.php';

$titulo = 'Carrinho';
$paginaAtiva = 'carrinho';

$itens = carrinho_itens();
$total = carrinho_total($itens);

require __DIR__ . '/includes/cabecalho.php';
?>

    <main>
      <section class="py-5">
        <div class="container">
          <div class="text-center mb-5">
            <h1 class="fw-bold">
              Seu <span class="text-warning">carrinho</span>
            </h1>
          </div>

          <?php if ($itens === []): ?>
            <div class="text-center py-5">
              <i class="bi bi-cart-x display-1 text-body-secondary" aria-hidden="true"></i>
              <p class="lead mt-3">Seu carrinho está vazio.</p>
              <a href="cardapio.php" class="btn btn-warning fw-bold">Ver cardápio</a>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Produto</th>
                    <th class="text-end">Preço</th>
                    <th style="width: 190px">Quantidade</th>
                    <th class="text-end">Subtotal</th>
                    <th><span class="visually-hidden">Remover</span></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($itens as $item): ?>
                    <?php $produto = $item['produto']; ?>
                    <tr data-produto="<?= e($produto['id']) ?>">
                      <td><?= e($produto['nome']) ?></td>
                      <td class="text-end"><?= formatar_preco($produto['preco']) ?></td>
                      <td>
                        <form action="carrinho_acao.php" method="post" class="d-flex gap-2" data-carrinho>
                          <input type="hidden" name="acao" value="atualizar" />
                          <input type="hidden" name="voltar" value="carrinho.php" />
                          <input type="hidden" name="produto" value="<?= e($produto['id']) ?>" />
                          <input
                            type="number"
                            name="quantidade"
                            class="form-control form-control-sm"
                            data-quantidade
                            min="1"
                            max="<?= quantidade_permitida($produto) ?>"
                            value="<?= $item['quantidade'] ?>"
                            aria-label="Quantidade de <?= e($produto['nome']) ?>"
                          />
                          <button type="submit" class="btn btn-sm btn-outline-warning" data-atualizar>
                            Atualizar
                          </button>
                        </form>
                      </td>
                      <td class="text-end fw-bold" data-subtotal><?= formatar_preco($item['subtotal']) ?></td>
                      <td class="text-end">
                        <form action="carrinho_acao.php" method="post" data-carrinho>
                          <input type="hidden" name="acao" value="remover" />
                          <input type="hidden" name="voltar" value="carrinho.php" />
                          <input type="hidden" name="produto" value="<?= e($produto['id']) ?>" />
                          <button
                            type="submit"
                            class="btn btn-sm btn-outline-danger"
                            aria-label="Remover <?= e($produto['nome']) ?>"
                          >
                            <i class="bi bi-trash" aria-hidden="true"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="3" class="text-end fs-5">Total</th>
                    <th class="text-end fs-5 text-warning" id="carrinho-total"><?= formatar_preco($total) ?></th>
                    <th></th>
                  </tr>
                </tfoot>
              </table>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-between mt-4">
              <div class="d-flex gap-2">
                <a href="cardapio.php" class="btn btn-outline-secondary">Continuar comprando</a>

                <form action="carrinho_acao.php" method="post" data-carrinho>
                  <input type="hidden" name="acao" value="limpar" />
                  <input type="hidden" name="voltar" value="carrinho.php" />
                  <button type="submit" class="btn btn-outline-danger">Esvaziar carrinho</button>
                </form>
              </div>

              <a href="pedido.php" class="btn btn-warning fw-bold">Finalizar pedido</a>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
