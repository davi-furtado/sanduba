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
