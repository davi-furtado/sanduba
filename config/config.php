<?php

declare(strict_types=1);

/**
 * Configurações gerais do site.
 * Carregue no topo de cada página: require __DIR__ . '/config/config.php';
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
$horario = ['Segunda a domingo', '18h às 23h'];
$endereco = ['Rua dos Sabores, 123', 'Centro'];
$telefone = '(22) 99999-9999';
$email = 'contato@sandubalanches.com';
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
];

session_start(); // o carrinho fica na sessão

require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/carrinho-funcoes.php';
