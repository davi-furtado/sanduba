<?php

declare(strict_types=1);

/**
 * Conexão com o MySQL via PDO.
 * Padrão do XAMPP: usuário "root" sem senha, banco "sanduba" (banco/sanduba.sql).
 * Para outro usuário, senha ou porta, crie config/banco.local.php (fora do Git):
 *   <?php return ['usuario' => 'root', 'senha' => '123', 'porta' => 3306];
 */

/** Retorna a conexão PDO (criada uma única vez por requisição). */
function conexao(): PDO
{
  static $pdo = null;

  if ($pdo !== null) {
    return $pdo;
  }

  $dados = [
    'host' => '127.0.0.1',
    'porta' => 3306,
    'banco' => 'sanduba',
    'usuario' => 'root',
    'senha' => ''
  ];
  $local = __DIR__ . '/banco.local.php';
  if (is_file($local)) {
    $dados = array_merge($dados, require $local);
  }

  $dsn = "mysql:host={$dados['host']};port={$dados['porta']};dbname={$dados['banco']};charset=utf8mb4";

  try {
    $pdo = new PDO($dsn, $dados['usuario'], $dados['senha'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false
    ]);
  } catch (PDOException $erro) {
    error_log('Falha na conexão com o banco: ' . $erro->getMessage());
    http_response_code(503);
    exit('Não foi possível conectar ao banco de dados. Inicie o MySQL e importe banco/sanduba.sql (veja o README).');
  }

  return $pdo;
}
