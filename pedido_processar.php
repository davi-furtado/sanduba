<?php

require __DIR__ . '/config/config.php';

// Só aceita envio do formulário (POST).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'pedido.php');
    exit;
}

/** Lê um campo de texto do POST, sem espaços nas pontas. */
function campo(string $nome): string
{
    $valor = $_POST[$nome] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

$dados = [
    'nome' => campo('nome'),
    'telefone' => campo('telefone'),
    'email' => campo('email'),
    'observacoes' => campo('observacoes'),
    'recebimento' => campo('recebimento'),
    'rua' => campo('rua'),
    'numero' => filter_var(campo('numero'), FILTER_VALIDATE_INT),
    'bairro' => campo('bairro'),
    'complemento' => campo('complemento'),
    'pagamento' => campo('pagamento'),
];

$erros = [];

if (mb_strlen($dados['nome']) < 2) {
    $erros[] = 'Informe seu nome completo.';
}
if (strlen(preg_replace('/\D/', '', $dados['telefone'])) < 8) {
    $erros[] = 'Informe um telefone válido.';
}
if ($dados['email'] !== '' && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Informe um e-mail válido.';
}

// O pedido vem do carrinho (sessão), não do formulário.
$itens = carrinho_itens();
if ($itens === []) {
    $erros[] = 'Seu carrinho está vazio.';
}
if (!in_array($dados['recebimento'], ['retirada', 'entrega'], true)) {
    $erros[] = 'Selecione uma forma de recebimento.';
}
if ($dados['recebimento'] === 'entrega') {
    if ($dados['rua'] === '' || $dados['bairro'] === '') {
        $erros[] = 'Informe rua e bairro para a entrega.';
    }
    if ($dados['numero'] === false || $dados['numero'] < 1) {
        $erros[] = 'Informe o número do endereço (apenas dígitos; use o complemento para letras).';
    }
}
if (!in_array($dados['pagamento'], ['pix', 'dinheiro', 'cartao'], true)) {
    $erros[] = 'Selecione uma forma de pagamento.';
}
if (campo('confirmacao') !== '1') {
    $erros[] = 'Confirme os dados do pedido.';
}

$rotulosPagamento = ['pix' => 'Pix', 'dinheiro' => 'Dinheiro', 'cartao' => 'Cartão'];

if ($erros === []) {
    // TODO (MySQL): gravar o pedido aqui com PDO e prepared statements.
    // Os preços vêm do catálogo (servidor), nunca do formulário.
    $total = carrinho_total($itens);
    carrinho_limpar(); // pedido concluído: esvazia o carrinho
    http_response_code(200);
} else {
    http_response_code(422);
}

$titulo = 'Resumo do pedido';
$paginaAtiva = 'pedido';

require __DIR__ . '/includes/cabecalho.php';
?>

    <main class="py-5">
      <div class="container" style="max-width: 720px">
        <?php if ($erros !== []): ?>
          <h1 class="fw-bold mb-3">Não foi possível enviar o pedido</h1>

          <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
              <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <a href="pedido.php" class="btn btn-warning fw-bold">Voltar ao formulário</a>
        <?php else: ?>
          <h1 class="fw-bold mb-3">
            Pedido <span class="text-warning">recebido!</span>
          </h1>

          <div class="card mb-4">
            <div class="card-body">
              <p class="mb-1"><strong>Cliente:</strong> <?= e($dados['nome']) ?></p>
              <p class="mb-1"><strong>Telefone:</strong> <?= e($dados['telefone']) ?></p>
              <?php if ($dados['email'] !== ''): ?>
                <p class="mb-1"><strong>E-mail:</strong> <?= e($dados['email']) ?></p>
              <?php endif; ?>
              <p class="mb-1"><strong>Itens:</strong></p>
              <ul>
                <?php foreach ($itens as $item): ?>
                  <li>
                    <?= $item['quantidade'] ?>x <?= e($item['produto']['nome']) ?>
                    - <?= formatar_preco($item['subtotal']) ?>
                  </li>
                <?php endforeach; ?>
              </ul>
              <?php if ($dados['observacoes'] !== ''): ?>
                <p class="mb-1"><strong>Observações:</strong> <?= e($dados['observacoes']) ?></p>
              <?php endif; ?>
              <p class="mb-1">
                <strong>Recebimento:</strong>
                <?php if ($dados['recebimento'] === 'entrega'): ?>
                  Entrega em <?= e($dados['rua']) ?>, <?= (int) $dados['numero'] ?>
                  <?= $dados['complemento'] !== '' ? '(' . e($dados['complemento']) . ')' : '' ?>
                  - <?= e($dados['bairro']) ?>
                <?php else: ?>
                  Retirar no local
                <?php endif; ?>
              </p>
              <p class="mb-1">
                <strong>Pagamento:</strong> <?= e($rotulosPagamento[$dados['pagamento']]) ?>
              </p>
              <p class="fs-5 mt-3 mb-0">
                <strong>Total:</strong>
                <span class="text-warning fw-bold"><?= formatar_preco($total) ?></span>
              </p>
            </div>
          </div>

          <a href="<?= BASE_URL ?>index.php" class="btn btn-warning fw-bold">Voltar ao início</a>
        <?php endif; ?>
      </div>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
