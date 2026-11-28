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
$total = carrinho_total($itens);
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

// Troco: só vale para pagamento em dinheiro e é opcional (vazio = valor exato).
$pagarCom = null; // valor da nota que o cliente vai entregar, em centavos
$troco = 0;
if ($dados['pagamento'] === 'dinheiro' && campo('troco_para') !== '') {
    $pagarCom = valor_em_centavos(campo('troco_para'));

    if ($pagarCom === null) {
        $erros[] = 'Informe um valor válido para o troco (ex.: 100 ou 100,00).';
    } elseif ($pagarCom < $total) {
        $erros[] = 'O valor para pagamento (' . formatar_preco($pagarCom)
            . ') é menor que o total do pedido (' . formatar_preco($total) . ').';
    } else {
        $troco = $pagarCom - $total;
    }
}

if (campo('confirmacao') !== '1') {
    $erros[] = 'Confirme os dados do pedido.';
}

$rotulosPagamento = ['pix' => 'Pix', 'dinheiro' => 'Dinheiro', 'cartao' => 'Cartão'];

if ($erros === []) {
    // Quando o MySQL for colocado, o pedido será gravado aqui.
    // Os preços vêm do catálogo (servidor), nunca do formulário.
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
                <?php if ($dados['pagamento'] === 'dinheiro'): ?>
                  <?php if ($pagarCom === null || $troco === 0): ?>
                    (valor exato, sem troco)
                  <?php else: ?>
                    (pagar com <?= formatar_preco($pagarCom) ?>)
                  <?php endif; ?>
                <?php endif; ?>
              </p>
              <p class="fs-5 mt-3 mb-0">
                <strong>Total:</strong>
                <span class="text-warning fw-bold"><?= formatar_preco($total) ?></span>
              </p>
              <?php if ($troco > 0): ?>
                <p class="fs-5 mb-0">
                  <strong>Troco:</strong>
                  <span class="text-warning fw-bold"><?= formatar_preco($troco) ?></span>
                </p>
              <?php endif; ?>
            </div>
          </div>

          <a href="<?= BASE_URL ?>index.php" class="btn btn-warning fw-bold">Voltar ao início</a>
        <?php endif; ?>
      </div>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
