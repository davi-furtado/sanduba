<?php

declare(strict_types=1);

/** Escapa texto para exibir com segurança em HTML. */
function e(?string $texto): string
{
  return htmlspecialchars($texto ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Formata centavos como "R$ 22,90". */
function formatar_preco(int $centavos): string
{
  return 'R$ ' . number_format($centavos / 100, 2, ',', '.');
}

/**
 * Converte um valor digitado ("50", "50,5", "50.00") em centavos.
 * Retorna null se o texto não for um valor em reais válido.
 */
function valor_em_centavos(string $texto): ?int
{
  $texto = str_replace(',', '.', trim($texto));

  if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $texto)) {
    return null;
  }

  return (int) round((float) $texto * 100);
}

/** Classe do Bootstrap que marca o campo como inválido, se o servidor encontrou erro nele. */
function invalido(array $erros, string $campo): string
{
  return isset($erros[$campo]) ? ' is-invalid' : '';
}

/** Categorias do cardápio, na ordem em que aparecem na página. */
const CATEGORIAS = ['Lanches', 'Porções', 'Bebidas', 'Sobremesas'];

/** Opções de ordenação da busca: chave (vai na URL) => [rótulo, trecho do ORDER BY]. */
const ORDENACOES = [
  'cadastro' => ['Ordem do cardápio', 'id ASC'],
  'nome' => ['Nome (A-Z)', 'nome ASC'],
  'menor-preco' => ['Menor preço', 'preco ASC, nome ASC'],
  'maior-preco' => ['Maior preço', 'preco DESC, nome ASC']
];

/** Converte uma linha do banco para o formato usado nas páginas. */
function normalizar_produto(array $linha): array
{
  return [
    'id' => (string) $linha['id'],
    'nome' => $linha['nome'],
    'categoria' => $linha['categoria'],
    'descricao' => $linha['descricao'],
    'preco' => (int) $linha['preco'],
    'imagem' => $linha['imagem'],
    'estoque' => (int) $linha['estoque'],
    'destaque' => (bool) $linha['destaque']
  ];
}

/**
 * Lê os filtros da URL (GET) e devolve só valores válidos.
 * Chaves: q (texto), categoria, ordem, disponiveis (só produtos em estoque).
 */
function filtros_da_busca(array $get): array
{
  $q = isset($get['q']) && is_string($get['q']) ? trim($get['q']) : '';
  $categoria = isset($get['categoria']) && is_string($get['categoria']) ? $get['categoria'] : '';
  $ordem = isset($get['ordem']) && is_string($get['ordem']) ? $get['ordem'] : '';

  return [
    'q' => mb_substr($q, 0, 60),
    'categoria' => in_array($categoria, CATEGORIAS, true) ? $categoria : '',
    'ordem' => array_key_exists($ordem, ORDENACOES) ? $ordem : 'cadastro',
    'disponiveis' => isset($get['disponiveis'])
  ];
}

/**
 * Lista produtos do banco, com busca e filtros opcionais (ver filtros_da_busca).
 * Tudo vai por parâmetros do PDO (prepared statements), nunca concatenado no SQL.
 */
function buscar_produtos(array $filtros = []): array
{
  $condicoes = [];
  $parametros = [];

  $q = $filtros['q'] ?? '';
  if ($q !== '') {
    // Escapa % e _ para o texto digitado valer literalmente no LIKE.
    $termo = '%' . addcslashes($q, '%_\\') . '%';
    $condicoes[] = '(nome LIKE :q_nome OR descricao LIKE :q_descricao)';
    $parametros['q_nome'] = $termo;
    $parametros['q_descricao'] = $termo;
  }
  if (($filtros['categoria'] ?? '') !== '') {
    $condicoes[] = 'categoria = :categoria';
    $parametros['categoria'] = $filtros['categoria'];
  }
  if (!empty($filtros['disponiveis'])) {
    $condicoes[] = 'estoque > 0';
  }

  // O ORDER BY vem de uma lista fixa (ORDENACOES), então não aceita texto livre.
  $ordem = ORDENACOES[$filtros['ordem'] ?? 'cadastro'][1] ?? ORDENACOES['cadastro'][1];
  $sql = 'SELECT * FROM produtos'
    . ($condicoes ? ' WHERE ' . implode(' AND ', $condicoes) : '')
    . ' ORDER BY ' . $ordem;

  $consulta = conexao()->prepare($sql);
  $consulta->execute($parametros);

  return array_map('normalizar_produto', $consulta->fetchAll());
}

/** Busca um produto pelo id ou null se não existir. */
function buscar_produto(string $id): ?array
{
  if (!ctype_digit($id)) {
    return null;
  }

  $consulta = conexao()->prepare('SELECT * FROM produtos WHERE id = :id');
  $consulta->execute(['id' => (int) $id]);
  $linha = $consulta->fetch();

  return $linha === false ? null : normalizar_produto($linha);
}

/** Produtos em destaque. */
function produtos_destaque(): array
{
  $consulta = conexao()->query('SELECT * FROM produtos WHERE destaque = 1 ORDER BY id');

  return array_map('normalizar_produto', $consulta->fetchAll());
}

/** Agrupa uma lista de produtos por categoria, na ordem de CATEGORIAS. */
function agrupar_por_categoria(array $produtos): array
{
  $grupos = [];
  foreach (CATEGORIAS as $categoria) {
    foreach ($produtos as $produto) {
      if ($produto['categoria'] === $categoria) {
        $grupos[$categoria][] = $produto;
      }
    }
  }

  return $grupos;
}

/** Cadastra um produto e devolve o id gerado. $dados vem de validar_produto(). */
function criar_produto(array $dados): int
{
  $consulta = conexao()->prepare(
    'INSERT INTO produtos (nome, categoria, descricao, preco, imagem, estoque, destaque)
     VALUES (:nome, :categoria, :descricao, :preco, :imagem, :estoque, :destaque)'
  );
  $consulta->execute($dados);

  return (int) conexao()->lastInsertId();
}

/** Atualiza um produto existente. Retorna true se o produto existia. */
function atualizar_produto(int $id, array $dados): bool
{
  $consulta = conexao()->prepare(
    'UPDATE produtos
     SET nome = :nome, categoria = :categoria, descricao = :descricao,
         preco = :preco, imagem = :imagem, estoque = :estoque, destaque = :destaque
     WHERE id = :id'
  );
  $consulta->execute($dados + ['id' => $id]);

  // rowCount() é 0 quando nada mudou; por isso confere se o produto existe.
  return buscar_produto((string) $id) !== null;
}

/** Exclui um produto. Retorna true se alguma linha foi apagada. */
function excluir_produto(int $id): bool
{
  $consulta = conexao()->prepare('DELETE FROM produtos WHERE id = :id');
  $consulta->execute(['id' => $id]);

  return $consulta->rowCount() > 0;
}

/** Imagens .jxl da pasta assets/ que podem ser usadas em um produto (menos a do hero). */
function imagens_disponiveis(): array
{
  $imagens = [];
  foreach (glob(RAIZ . '/assets/*.jxl') ?: [] as $arquivo) {
    if (basename($arquivo) !== 'hero.jxl') {
      $imagens[] = 'assets/' . basename($arquivo);
    }
  }
  sort($imagens);

  return $imagens;
}

/**
 * Valida os dados do formulário de produto.
 * Retorna [$dados, $erros]: $dados já no formato do banco (preço em centavos) e
 * $erros com 'campo' => mensagem.
 */
function validar_produto(array $post): array
{
  $texto = fn(string $campo): string => isset($post[$campo]) && is_string($post[$campo]) ? trim($post[$campo]) : '';
  $erros = [];

  $nome = $texto('nome');
  if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
    $erros['nome'] = 'Informe o nome (de 2 a 100 caracteres).';
  }

  $categoria = $texto('categoria');
  if (!in_array($categoria, CATEGORIAS, true)) {
    $erros['categoria'] = 'Escolha uma categoria.';
  }

  $descricao = $texto('descricao');
  if (mb_strlen($descricao) < 5 || mb_strlen($descricao) > 255) {
    $erros['descricao'] = 'Informe a descrição (de 5 a 255 caracteres).';
  }

  $preco = valor_em_centavos($texto('preco'));
  if ($preco === null || $preco < 1) {
    $erros['preco'] = 'Informe um preço válido (ex.: 22,90).';
  }

  $estoque = filter_var($texto('estoque'), FILTER_VALIDATE_INT);
  if ($estoque === false || $estoque < 0 || $estoque > 9999) {
    $erros['estoque'] = 'Informe o estoque (número inteiro, de 0 a 9999).';
  }

  $imagem = $texto('imagem');
  if ($imagem !== '' && !in_array($imagem, imagens_disponiveis(), true)) {
    $erros['imagem'] = 'Escolha uma imagem da lista.';
  }

  $dados = [
    'nome' => $nome,
    'categoria' => $categoria,
    'descricao' => $descricao,
    'preco' => $preco ?? 0,
    'imagem' => $imagem === '' ? null : $imagem,
    'estoque' => $estoque === false ? 0 : $estoque,
    'destaque' => isset($post['destaque']) ? 1 : 0
  ];

  return [$dados, $erros];
}

/** Usuário logado (nome) ou null. */
function usuario_logado(): ?string
{
  return $_SESSION['usuario'] ?? null;
}

/**
 * Confere usuário e senha. Se estiverem certos, abre a sessão e retorna true.
 * A senha é comparada com o hash do banco (password_verify).
 */
function fazer_login(string $usuario, string $senha): bool
{
  $consulta = conexao()->prepare('SELECT usuario, senha FROM usuarios WHERE usuario = :usuario');
  $consulta->execute(['usuario' => $usuario]);
  $linha = $consulta->fetch();

  // Compara sempre com algum hash, para o tempo de resposta não revelar se o usuário existe.
  $hash = $linha['senha'] ?? '$2y$10$fEzv0bjnm033dTJefpacCuKqcMW6MyvnHI8gy2zTHEbT523usPdLa';
  if (!password_verify($senha, $hash) || $linha === false) {
    return false;
  }

  session_regenerate_id(true); // novo id de sessão após entrar (evita fixação de sessão)
  $_SESSION['usuario'] = $linha['usuario'];

  return true;
}

/** Sai da conta. O carrinho continua na sessão. */
function fazer_logout(): void
{
  unset($_SESSION['usuario'], $_SESSION['destino']);
  session_regenerate_id(true);
}

/**
 * Protege uma página: sem login, vai para login.php e volta para cá depois de entrar.
 * Só guarda o destino se for uma página da área admin (GET).
 */
function exigir_login(): void
{
  if (usuario_logado() !== null) {
    return;
  }

  $destino = $_SERVER['REQUEST_URI'] ?? '';
  if ($_SERVER['REQUEST_METHOD'] === 'GET' && str_starts_with($destino, BASE_URL . 'admin/')) {
    $_SESSION['destino'] = $destino;
  }

  definir_flash('warning', 'Entre para acessar a área de administração.');
  header('Location: ' . BASE_URL . 'login.php');
  exit;
}
