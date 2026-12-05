<?php

declare(strict_types=1);

/**
 * Configurações gerais do site, carregadas no topo de cada página.
 */

define('RAIZ', dirname(__DIR__));

// Caminho base do site (ex.: "/" ou "/sanduba/"), calculado a partir da pasta
// do projeto. Funciona em qualquer subpasta e também na página 404.
$raizReal = str_replace('\\', '/', (string) realpath(RAIZ));
$docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$base = ($docRoot !== '' && str_starts_with($raizReal, $docRoot))
  ? substr($raizReal, strlen($docRoot))
  : '';
define('BASE_URL', rtrim($base, '/') . '/');

// Dados do negócio: usados nas páginas com o echo curto do PHP (nome, slogan, contato...).
$nome = 'Sanduba Lanches';
$slogan = 'Sabor que dá vontade de repetir.';
$horario = ['Quarta a domingo', '18h às 23h'];
$endereco = ['Rua dos Sabores, 6767', 'Centro'];
$telefone = '(22) 99999-9999';
$email = 'contato@sanduba.lanchonete';
// A lanchonete é fictícia: as redes sociais apontam para o repositório.
$instagram = 'https://github.com/davi-furtado/sanduba';
$whatsapp = 'https://github.com/davi-furtado/sanduba';

// Páginas do menu: chave => [arquivo, rótulo]
// O pedido não fica aqui: ele só faz sentido com itens no carrinho, então é
// alcançado por "Finalizar pedido" em carrinho.php (o link do carrinho é
// montado à parte em includes/cabecalho.php).
const MENU = [
  'index' => ['index.php', 'Início'],
  'cardapio' => ['cardapio.php', 'Cardápio'],
  'admin' => ['admin/produtos.php', 'Gerenciar produtos']
];

// A sessão guarda o carrinho e o usuário logado. O cookie não fica acessível ao JavaScript
// e não é enviado em requisições vindas de outros sites (SameSite).
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/carrinho-funcoes.php';
