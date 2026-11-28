<?php

declare(strict_types=1);

/**
 * Carrinho de compras guardado na sessão.
 * Formato: $_SESSION['carrinho'] = ['id-do-produto' => quantidade, ...]
 */

const QUANTIDADE_MAXIMA = 20; // por item

/** Quantidade máxima que o cliente pode ter de um produto (limite fixo ou estoque). */
function quantidade_permitida(array $produto): int
{
    return min(QUANTIDADE_MAXIMA, $produto['estoque']);
}

/** Adiciona um produto ao carrinho. Retorna uma mensagem de erro ou null se deu certo. */
function carrinho_adicionar(string $id, int $quantidade): ?string
{
    $produto = buscar_produto($id);

    if ($produto === null) {
        return 'Produto não encontrado.';
    }
    if ($produto['estoque'] <= 0) {
        return $produto['nome'] . ' está esgotado.';
    }
    if ($quantidade < 1) {
        return 'Quantidade inválida.';
    }

    $atual = $_SESSION['carrinho'][$id] ?? 0;
    $_SESSION['carrinho'][$id] = min($atual + $quantidade, quantidade_permitida($produto));

    return null;
}

/** Altera a quantidade de um item (0 ou menos remove o item). */
function carrinho_atualizar(string $id, int $quantidade): void
{
    $produto = buscar_produto($id);

    if ($produto === null || !isset($_SESSION['carrinho'][$id])) {
        return;
    }
    if ($quantidade < 1) {
        unset($_SESSION['carrinho'][$id]);

        return;
    }

    $_SESSION['carrinho'][$id] = min($quantidade, quantidade_permitida($produto));
}

function carrinho_remover(string $id): void
{
    unset($_SESSION['carrinho'][$id]);
}

function carrinho_limpar(): void
{
    unset($_SESSION['carrinho']);
}

/**
 * Itens do carrinho já com os dados do produto e o subtotal.
 * Os preços vêm do catálogo (servidor), nunca de um formulário.
 */
function carrinho_itens(): array
{
    $itens = [];

    foreach ($_SESSION['carrinho'] ?? [] as $id => $quantidade) {
        $produto = buscar_produto((string) $id);

        // Ignora produtos que sumiram do catálogo ou esgotaram.
        if ($produto === null || $produto['estoque'] <= 0) {
            continue;
        }

        $quantidade = min((int) $quantidade, quantidade_permitida($produto));
        $itens[] = [
            'produto' => $produto,
            'quantidade' => $quantidade,
            'subtotal' => $produto['preco'] * $quantidade,
        ];
    }

    return $itens;
}

/** Soma dos subtotais (em centavos). */
function carrinho_total(array $itens): int
{
    return array_sum(array_column($itens, 'subtotal'));
}

/** Total de unidades no carrinho (para o contador do menu). */
function carrinho_quantidade(): int
{
    return array_sum(array_column(carrinho_itens(), 'quantidade'));
}

/**
 * Estado atual do carrinho, pronto para virar JSON (usado pelo js/carrinho.js).
 * Os valores em dinheiro já vão formatados ("R$ 22,90").
 */
function carrinho_resumo(): array
{
    $itens = carrinho_itens();
    $linhas = [];

    foreach ($itens as $item) {
        $linhas[$item['produto']['id']] = [
            'quantidade' => $item['quantidade'],
            'subtotal' => formatar_preco($item['subtotal']),
        ];
    }

    return [
        'itens' => $linhas,
        'total' => formatar_preco(carrinho_total($itens)),
        'quantidade' => array_sum(array_column($itens, 'quantidade')),
        'vazio' => $itens === [],
    ];
}

/** Guarda uma mensagem para ser exibida na próxima página. */
function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

/** Lê e apaga a mensagem guardada (ou null). */
function obter_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}
