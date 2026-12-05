<?php

require __DIR__ . '/config/config.php';

// Quem já entrou não precisa ver o formulário.
if (usuario_logado() !== null) {
  header('Location: ' . BASE_URL . 'admin/produtos.php');
  exit;
}

$erro = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = isset($_POST['usuario']) && is_string($_POST['usuario']) ? trim($_POST['usuario']) : '';
  $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';

  if ($usuario === '' || $senha === '') {
    $erro = 'Informe o usuário e a senha.';
  } elseif (fazer_login($usuario, $senha)) {
    // Volta para a página admin que o usuário tentou abrir (ou para a lista).
    $destino = $_SESSION['destino'] ?? BASE_URL . 'admin/produtos.php';
    unset($_SESSION['destino']);
    header('Location: ' . $destino);
    exit;
  } else {
    // Mensagem única: não diz se foi o usuário ou a senha que errou.
    $erro = 'Usuário ou senha incorretos.';
  }
}

$titulo = 'Entrar';
$descricao = 'Entre para gerenciar os produtos do cardápio da ' . $nome . '.';

require __DIR__ . '/includes/cabecalho.php';
?>

<main>
  <section class="py-5">
    <div class="container" style="max-width: 420px">
      <h1 class="fw-bold text-center mb-4">
        <span class="text-warning">Entrar</span>
      </h1>

      <?php if ($erro !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($erro) ?></div>
      <?php endif; ?>

      <form method="post" class="card card-body" novalidate>
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuário</label>
          <input
            type="text"
            class="form-control<?= $erro !== '' ? ' is-invalid' : '' ?>"
            id="usuario"
            name="usuario"
            value="<?= e($usuario) ?>"
            maxlength="50"
            autocomplete="username"
            autofocus
            required />
        </div>

        <div class="mb-3">
          <label for="senha" class="form-label">Senha</label>
          <input
            type="password"
            class="form-control<?= $erro !== '' ? ' is-invalid' : '' ?>"
            id="senha"
            name="senha"
            autocomplete="current-password"
            required />
        </div>

        <button type="submit" class="btn btn-warning fw-bold">Entrar</button>
      </form>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
