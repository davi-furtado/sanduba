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

// O pedido vem do carrinho (sessão), não do formulário.
$itens = carrinho_itens();
if ($itens === []) {
    definir_flash('warning', 'Seu carrinho está vazio. Adicione produtos antes de finalizar o pedido.');
    header('Location: ' . BASE_URL . 'cardapio.php');
    exit;
}
$total = carrinho_total($itens);

// Valores como foram digitados (voltam para o formulário se houver erro).
$campos = ['nome', 'telefone', 'email', 'observacoes', 'recebimento', 'rua', 'numero',
    'bairro', 'complemento', 'pagamento', 'troco_para'];
$dados = [];
foreach ($campos as $nomeCampo) {
    $dados[$nomeCampo] = campo($nomeCampo);
}

// Erros por campo: 'nome-do-campo' => mensagem. Cada um vira uma indicação do
// Bootstrap (is-invalid + invalid-feedback) no campo correspondente.
$erros = [];

if (mb_strlen($dados['nome']) < 2) {
    $erros['nome'] = 'Informe seu nome completo.';
}
if (strlen(preg_replace('/\D/', '', $dados['telefone'])) < 8) {
    $erros['telefone'] = 'Informe um telefone válido.';
}
if ($dados['email'] !== '' && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
    $erros['email'] = 'Informe um e-mail válido.';
}
if (!in_array($dados['recebimento'], ['retirada', 'entrega'], true)) {
    $erros['recebimento'] = 'Selecione uma forma de recebimento.';
}
if ($dados['recebimento'] === 'entrega') {
    if ($dados['rua'] === '') {
        $erros['rua'] = 'Informe a rua.';
    }
    $numero = filter_var($dados['numero'], FILTER_VALIDATE_INT);
    if ($numero === false || $numero < 1) {
        $erros['numero'] = 'Informe só os dígitos do número (letras vão no complemento).';
    }
    if ($dados['bairro'] === '') {
        $erros['bairro'] = 'Informe o bairro.';
    }
}
if (!in_array($dados['pagamento'], ['pix', 'dinheiro', 'cartao'], true)) {
    $erros['pagamento'] = 'Selecione uma forma de pagamento.';
}

// Troco: só vale para pagamento em dinheiro e é opcional (vazio = valor exato).
$pagarCom = null; // valor da nota que o cliente vai entregar, em centavos
$troco = 0;
if ($dados['pagamento'] === 'dinheiro' && $dados['troco_para'] !== '') {
    $pagarCom = valor_em_centavos($dados['troco_para']);

    if ($pagarCom === null) {
        $erros['troco_para'] = 'Informe um valor válido (ex.: 100 ou 100,00).';
    } elseif ($pagarCom < $total) {
        $erros['troco_para'] = 'O valor deve ser igual ou maior que o total do pedido ('
            . formatar_preco($total) . ').';
    } else {
        $troco = $pagarCom - $total;
    }
}

if (campo('confirmacao') !== '1') {
    $erros['confirmacao'] = 'Confirme os dados do pedido.';
}

// Com erros, volta ao formulário (pedido.php) com os campos marcados e os
// valores digitados preservados.
if ($erros !== []) {
    $_SESSION['pedido_erros'] = $erros;
    $_SESSION['pedido_antigo'] = $dados;
    header('Location: ' . BASE_URL . 'pedido.php');
    exit;
}

$rotulosPagamento = ['pix' => 'Pix', 'dinheiro' => 'Dinheiro', 'cartao' => 'Cartão'];

// Quando o MySQL for colocado, o pedido será gravado aqui.
// Os preços vêm do catálogo (servidor), nunca do formulário.
carrinho_limpar(); // pedido concluído: esvazia o carrinho

$titulo = 'Resumo do pedido';
$paginaAtiva = 'pedido';

require __DIR__ . '/includes/cabecalho.php';
?>

    <main class="py-5">
      <div class="container" style="max-width: 720px">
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
                Entrega em <?= e($dados['rua']) ?>, <?= (int) $numero ?>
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
      </div>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
