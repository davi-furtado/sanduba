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

/** Retorna todos os produtos (hoje de data/produtos.php; depois, do MySQL). */
function buscar_produtos(): array
{
    static $produtos = null;
    $produtos ??= require RAIZ . '/data/produtos.php';

    return $produtos;
}

/** Busca um produto pelo id ou null se não existir. */
function buscar_produto(string $id): ?array
{
    foreach (buscar_produtos() as $produto) {
        if ($produto['id'] === $id) {
            return $produto;
        }
    }

    return null;
}

/** Produtos em destaque. */
function produtos_destaque(): array
{
    return array_values(array_filter(buscar_produtos(), fn (array $p): bool => $p['destaque']));
}

/** Produtos agrupados por categoria, mantendo a ordem de cadastro. */
function produtos_por_categoria(): array
{
    $grupos = [];
    foreach (buscar_produtos() as $produto) {
        $grupos[$produto['categoria']][] = $produto;
    }

    return $grupos;
}
