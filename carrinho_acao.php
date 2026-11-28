<?php

require __DIR__ . '/config/config.php';

// Só aceita POST (botões do carrinho).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'carrinho.php');
    exit;
}

$acao = (string) ($_POST['acao'] ?? '');
$id = (string) ($_POST['produto'] ?? '');
$quantidade = (int) ($_POST['quantidade'] ?? 1);

// Páginas para onde é permitido voltar (evita redirecionar para qualquer lugar).
$paginasPermitidas = ['index.php', 'cardapio.php', 'carrinho.php'];
$voltar = (string) ($_POST['voltar'] ?? '');
if (!in_array($voltar, $paginasPermitidas, true)) {
    $voltar = 'carrinho.php';
}

// Executa a ação e guarda o resultado: $tipo (success/danger) e $mensagem.
$tipo = 'success';

switch ($acao) {
    case 'adicionar':
        $erro = carrinho_adicionar($id, $quantidade);
        if ($erro !== null) {
            $tipo = 'danger';
            $mensagem = $erro;
        } else {
            $mensagem = buscar_produto($id)['nome'] . ' foi adicionado ao carrinho.';
        }
        break;

    case 'atualizar':
        carrinho_atualizar($id, $quantidade);
        $mensagem = 'Carrinho atualizado.';
        break;

    case 'remover':
        carrinho_remover($id);
        $mensagem = 'Item removido do carrinho.';
        break;

    case 'limpar':
        carrinho_limpar();
        $mensagem = 'Carrinho esvaziado.';
        break;

    default:
        $tipo = 'danger';
        $mensagem = 'Ação inválida.';
}

// O js/carrinho.js envia este cabeçalho e espera JSON, para atualizar a página
// sem recarregar. Sem JavaScript, o formulário funciona como antes (redireciona).
$viaFetch = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

if ($viaFetch) {
    $resumo = carrinho_resumo();

    // Carrinho vazio: o JS recarrega a página para mostrar o aviso de "vazio",
    // então a mensagem precisa esperar na sessão.
    if ($resumo['vazio']) {
        definir_flash($tipo, $mensagem);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['tipo' => $tipo, 'mensagem' => $mensagem] + $resumo, JSON_UNESCAPED_UNICODE);
    exit;
}

definir_flash($tipo, $mensagem);
header('Location: ' . BASE_URL . $voltar);
exit;
