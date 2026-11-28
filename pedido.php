<?php

require __DIR__ . '/config/config.php';

$titulo = 'Fazer pedido';
$paginaAtiva = 'pedido';
$scripts = ['js/pedido.js'];

// Sem itens no carrinho não há o que finalizar.
$itens = carrinho_itens();
if ($itens === []) {
    definir_flash('warning', 'Adicione produtos ao carrinho antes de finalizar o pedido.');
    header('Location: ' . BASE_URL . 'cardapio.php');
    exit;
}
$total = carrinho_total($itens);

// Erros e valores digitados devolvidos por pedido_processar.php (usados uma vez).
$erros = $_SESSION['pedido_erros'] ?? [];
$antigo = $_SESSION['pedido_antigo'] ?? [];
unset($_SESSION['pedido_erros'], $_SESSION['pedido_antigo']);

require __DIR__ . '/includes/cabecalho.php';
?>

    <main>
      <section class="py-5">
        <div class="container">
          <div class="text-center mb-5">
            <h1 class="fw-bold">
              Faça seu <span class="text-warning">pedido</span>
            </h1>

            <p class="text-body-secondary">
              Preencha os dados abaixo para montar seu pedido.
            </p>
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-8">
              <?php if ($erros !== []): ?>
                <div class="alert alert-danger" role="alert">
                  <strong>Não foi possível enviar o pedido.</strong>
                  Corrija os campos destacados:
                  <ul class="mb-0 mt-2">
                    <?php foreach ($erros as $erro): ?>
                      <li><?= e($erro) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <form
                id="order-form"
                class="needs-validation"
                action="pedido_processar.php"
                method="post"
                novalidate
              >
                <!-- Dados do cliente -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h2 class="h5 mb-0">Dados do cliente</h2>
                  </div>

                  <div class="card-body">
                    <div class="mb-3">
                      <label for="nome" class="form-label">Nome completo</label>

                      <input
                        type="text"
                        class="form-control<?= invalido($erros, 'nome') ?>"
                        id="nome"
                        name="nome"
                        value="<?= e($antigo['nome'] ?? '') ?>"
                        placeholder="Digite seu nome"
                        minlength="2"
                        autocomplete="name"
                        required
                      />
                      <div class="invalid-feedback"><?= e($erros['nome'] ?? 'Informe seu nome completo.') ?></div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="telefone" class="form-label">Telefone</label>

                        <input
                          type="tel"
                          class="form-control<?= invalido($erros, 'telefone') ?>"
                          id="telefone"
                          name="telefone"
                          value="<?= e($antigo['telefone'] ?? '') ?>"
                          placeholder="(00) 00000-0000"
                          pattern="[\d\s()+\-]{8,}"
                          autocomplete="tel"
                          required
                        />
                        <div class="invalid-feedback"><?= e($erros['telefone'] ?? 'Informe um telefone válido.') ?></div>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">E-mail</label>

                        <input
                          type="email"
                          class="form-control<?= invalido($erros, 'email') ?>"
                          id="email"
                          name="email"
                          value="<?= e($antigo['email'] ?? '') ?>"
                          placeholder="seu@email.com"
                          autocomplete="email"
                        />
                        <div class="invalid-feedback"><?= e($erros['email'] ?? 'Informe um e-mail válido.') ?></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Itens do carrinho -->
                <div class="card mb-4">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Seu pedido</h2>
                    <a href="carrinho.php" class="btn btn-sm btn-outline-warning">Editar carrinho</a>
                  </div>

                  <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                      <?php foreach ($itens as $item): ?>
                        <li class="list-group-item d-flex justify-content-between px-0">
                          <span><?= $item['quantidade'] ?>x <?= e($item['produto']['nome']) ?></span>
                          <span><?= formatar_preco($item['subtotal']) ?></span>
                        </li>
                      <?php endforeach; ?>
                      <li class="list-group-item d-flex justify-content-between px-0 fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-warning"><?= formatar_preco($total) ?></span>
                      </li>
                    </ul>

                    <div>
                      <label for="observacoes" class="form-label">Observações</label>

                      <textarea
                        class="form-control"
                        id="observacoes"
                        name="observacoes"
                        rows="3"
                        maxlength="500"
                        placeholder="Ex.: Sem cebola, pouco molho..."
                      ><?= e($antigo['observacoes'] ?? '') ?></textarea>
                    </div>
                  </div>
                </div>

                <!-- Recebimento -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h2 class="h5 mb-0">Como você quer receber?</h2>
                  </div>

                  <div class="card-body">
                    <div class="form-check mb-2">
                      <input
                        class="form-check-input<?= invalido($erros, 'recebimento') ?>"
                        type="radio"
                        name="recebimento"
                        id="retirada"
                        value="retirada"
                        <?= ($antigo['recebimento'] ?? '') === 'retirada' ? 'checked' : '' ?>
                        required
                      />
                      <label class="form-check-label" for="retirada">
                        Retirar no local
                      </label>
                    </div>

                    <div class="form-check">
                      <input
                        class="form-check-input<?= invalido($erros, 'recebimento') ?>"
                        type="radio"
                        name="recebimento"
                        id="entrega"
                        value="entrega"
                        <?= ($antigo['recebimento'] ?? '') === 'entrega' ? 'checked' : '' ?>
                      />
                      <label class="form-check-label" for="entrega">Entrega</label>
                    </div>

                    <div id="receiving-feedback" class="invalid-feedback<?= isset($erros['recebimento']) ? ' d-block' : '' ?>">
                      <?= e($erros['recebimento'] ?? 'Selecione uma forma de recebimento.') ?>
                    </div>
                  </div>
                </div>

                <!-- Endereço (obrigatório apenas para entrega) -->
                <div class="card mb-4" id="endereco-card">
                  <div class="card-header">
                    <h2 class="h5 mb-0">Endereço de entrega</h2>
                  </div>

                  <div class="card-body">
                    <p class="text-body-secondary small">
                      Obrigatório apenas se você escolher entrega.
                    </p>

                    <div class="row">
                      <div class="col-md-8 mb-3">
                        <label for="rua" class="form-label">Rua</label>
                        <input
                          type="text"
                          class="form-control<?= invalido($erros, 'rua') ?>"
                          id="rua"
                          name="rua"
                          value="<?= e($antigo['rua'] ?? '') ?>"
                          autocomplete="address-line1"
                        />
                        <div class="invalid-feedback"><?= e($erros['rua'] ?? 'Informe a rua.') ?></div>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label for="numero" class="form-label">Número</label>
                        <input
                          type="number"
                          class="form-control<?= invalido($erros, 'numero') ?>"
                          id="numero"
                          name="numero"
                          value="<?= e($antigo['numero'] ?? '') ?>"
                          min="1"
                          inputmode="numeric"
                        />
                        <div class="invalid-feedback"><?= e($erros['numero'] ?? 'Informe o número (só dígitos).') ?></div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label for="bairro" class="form-label">Bairro</label>
                        <input
                          type="text"
                          class="form-control<?= invalido($erros, 'bairro') ?>"
                          id="bairro"
                          name="bairro"
                          value="<?= e($antigo['bairro'] ?? '') ?>"
                        />
                        <div class="invalid-feedback"><?= e($erros['bairro'] ?? 'Informe o bairro.') ?></div>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label for="complemento" class="form-label">Complemento</label>
                        <input
                          type="text"
                          class="form-control"
                          id="complemento"
                          name="complemento"
                          value="<?= e($antigo['complemento'] ?? '') ?>"
                          placeholder="Ex.: apto 12, casa 12A"
                        />
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Pagamento -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h2 class="h5 mb-0">Forma de pagamento</h2>
                  </div>

                  <div class="card-body">
                    <div class="form-check mb-2">
                      <input
                        class="form-check-input<?= invalido($erros, 'pagamento') ?>"
                        type="radio"
                        name="pagamento"
                        id="pix"
                        value="pix"
                        <?= ($antigo['pagamento'] ?? '') === 'pix' ? 'checked' : '' ?>
                        required
                      />
                      <label class="form-check-label" for="pix">Pix</label>
                    </div>

                    <div class="form-check mb-2">
                      <input
                        class="form-check-input<?= invalido($erros, 'pagamento') ?>"
                        type="radio"
                        name="pagamento"
                        id="dinheiro"
                        value="dinheiro"
                        <?= ($antigo['pagamento'] ?? '') === 'dinheiro' ? 'checked' : '' ?>
                      />
                      <label class="form-check-label" for="dinheiro">Dinheiro</label>
                    </div>

                    <div class="form-check">
                      <input
                        class="form-check-input<?= invalido($erros, 'pagamento') ?>"
                        type="radio"
                        name="pagamento"
                        id="cartao"
                        value="cartao"
                        <?= ($antigo['pagamento'] ?? '') === 'cartao' ? 'checked' : '' ?>
                      />
                      <label class="form-check-label" for="cartao">Cartão</label>
                    </div>

                    <div id="payment-feedback" class="invalid-feedback<?= isset($erros['pagamento']) ? ' d-block' : '' ?>">
                      <?= e($erros['pagamento'] ?? 'Selecione uma forma de pagamento.') ?>
                    </div>

                    <!-- Troco (só aparece para pagamento em dinheiro) -->
                    <div id="troco-campo" class="mt-3">
                      <label for="troco_para" class="form-label">
                        Vai pagar com quanto?
                        <span class="text-body-secondary">(opcional, para calcular o troco)</span>
                      </label>

                      <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input
                          type="number"
                          class="form-control<?= invalido($erros, 'troco_para') ?>"
                          id="troco_para"
                          name="troco_para"
                          value="<?= e($antigo['troco_para'] ?? '') ?>"
                          min="<?= number_format($total / 100, 2, '.', '') ?>"
                          step="0.01"
                          placeholder="Ex.: 100,00"
                          data-total="<?= $total ?>"
                        />
                        <div class="invalid-feedback">
                          <?= e($erros['troco_para'] ?? 'O valor deve ser igual ou maior que o total do pedido (' . formatar_preco($total) . ').') ?>
                        </div>
                      </div>

                      <div id="troco-previa" class="form-text" aria-live="polite">
                        Deixe em branco se for pagar o valor exato.
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Confirmação -->
                <div class="form-check mb-4">
                  <input
                    class="form-check-input<?= invalido($erros, 'confirmacao') ?>"
                    type="checkbox"
                    id="confirmacao"
                    name="confirmacao"
                    value="1"
                    required
                  />
                  <label class="form-check-label" for="confirmacao">
                    Confirmo que os dados do pedido estão corretos.
                  </label>
                  <div class="invalid-feedback"><?= e($erros['confirmacao'] ?? 'Confirme os dados do pedido.') ?></div>
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-warning fw-bold">
                    Enviar pedido
                  </button>

                  <button type="reset" class="btn btn-outline-secondary">Limpar</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
