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

switch ($acao) {
    case 'adicionar':
        $erro = carrinho_adicionar($id, $quantidade);
        if ($erro !== null) {
            definir_flash('danger', $erro);
        } else {
            definir_flash('success', buscar_produto($id)['nome'] . ' foi adicionado ao carrinho.');
        }
        break;

    case 'atualizar':
        carrinho_atualizar($id, $quantidade);
        definir_flash('success', 'Carrinho atualizado.');
        break;

    case 'remover':
        carrinho_remover($id);
        definir_flash('success', 'Item removido do carrinho.');
        break;

    case 'limpar':
        carrinho_limpar();
        definir_flash('success', 'Carrinho esvaziado.');
        break;

    default:
        definir_flash('danger', 'Ação inválida.');
}

header('Location: ' . BASE_URL . $voltar);
exit;
