<?php

require __DIR__ . '/../config/config.php';
exigir_login();

// Só aceita o envio do formulário (POST).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . BASE_URL . 'admin/produtos.php');
  exit;
}

$id = isset($_POST['id']) && is_string($_POST['id']) ? $_POST['id'] : '';
[$dados, $erros] = validar_produto($_POST);

// Na edição, o produto precisa existir.
if ($id !== '' && buscar_produto($id) === null) {
  definir_flash('danger', 'Produto não encontrado.');
  header('Location: ' . BASE_URL . 'admin/produtos.php');
  exit;
}

// Com erros, volta ao formulário com os campos marcados e os valores digitados.
if ($erros !== []) {
  $_SESSION['produto_erros'] = $erros;
  $_SESSION['produto_antigo'] = array_map(
    fn($valor) => is_string($valor) ? $valor : '',
    $_POST
  );
  $volta = 'admin/produto_form.php' . ($id !== '' ? '?id=' . urlencode($id) : '');
  header('Location: ' . BASE_URL . $volta);
  exit;
}

if ($id === '') {
  criar_produto($dados);
  definir_flash('success', $dados['nome'] . ' foi cadastrado.');
} else {
  atualizar_produto((int) $id, $dados);
  definir_flash('success', $dados['nome'] . ' foi atualizado.');
}

header('Location: ' . BASE_URL . 'admin/produtos.php');
exit;
