<?php

declare(strict_types=1);

/**
 * Catálogo temporário de produtos.
 * Quando o MySQL for adicionado, troque o conteúdo de buscar_produtos()
 * (includes/funcoes.php) por uma consulta; o restante do site não muda.
 *
 * Preço em centavos, para evitar problemas com float.
 * Estoque 0 = produto esgotado (aparece com badge vermelho e sem botão de compra).
 * As imagens são .jxl (JPEG XL); os créditos estão no README.
 */
return [
    ['id' => 'x-burger', 'nome' => 'X-Burger Especial', 'categoria' => 'Lanches', 'descricao' => 'Hambúrguer artesanal, queijo, bacon, alface, tomate e molho especial.', 'preco' => 2290, 'imagem' => 'assets/x-burger.jxl', 'estoque' => 15, 'destaque' => true],
    ['id' => 'x-salada', 'nome' => 'X-Salada', 'categoria' => 'Lanches', 'descricao' => 'Hambúrguer, queijo, alface, tomate e molho especial.', 'preco' => 1990, 'imagem' => 'assets/x-salada.jxl', 'estoque' => 8, 'destaque' => false],
    ['id' => 'x-bacon', 'nome' => 'X-Bacon', 'categoria' => 'Lanches', 'descricao' => 'Hambúrguer, queijo cheddar, bacon crocante e molho especial.', 'preco' => 2490, 'imagem' => 'assets/x-bacon.jxl', 'estoque' => 0, 'destaque' => false],
    ['id' => 'x-egg', 'nome' => 'X-Egg', 'categoria' => 'Lanches', 'descricao' => 'Hambúrguer, ovo, queijo, alface e molho da casa no pão brioche.', 'preco' => 2190, 'imagem' => 'assets/x-egg.jxl', 'estoque' => 10, 'destaque' => false],
    ['id' => 'cachorro-quente', 'nome' => 'Cachorro-quente Gigante', 'categoria' => 'Lanches', 'descricao' => 'Salsicha grande no pão macio, com molhos e batata palha.', 'preco' => 1690, 'imagem' => 'assets/cachorro-quente.jxl', 'estoque' => 12, 'destaque' => false],
    ['id' => 'batata', 'nome' => 'Batata Crocante', 'categoria' => 'Porções', 'descricao' => 'Porção de batatas fritas crocantes acompanhadas de molho especial.', 'preco' => 1490, 'imagem' => 'assets/batata.jxl', 'estoque' => 20, 'destaque' => true],
    ['id' => 'refrigerante', 'nome' => 'Refrigerante', 'categoria' => 'Bebidas', 'descricao' => 'Refrigerante gelado de 350 ml.', 'preco' => 600, 'imagem' => 'assets/refrigerante.jxl', 'estoque' => 30, 'destaque' => true],
    ['id' => 'limonada', 'nome' => 'Limonada Suíça', 'categoria' => 'Bebidas', 'descricao' => 'Limonada gelada feita na hora, com leite condensado. Jarra de 500 ml.', 'preco' => 900, 'imagem' => 'assets/limonada.jxl', 'estoque' => 14, 'destaque' => false],
    ['id' => 'milkshake', 'nome' => 'Milk-shake de Morango', 'categoria' => 'Bebidas', 'descricao' => 'Milk-shake cremoso de morango com chantilly. Copo de 400 ml.', 'preco' => 1500, 'imagem' => 'assets/milkshake.jxl', 'estoque' => 6, 'destaque' => false],
    ['id' => 'brownie', 'nome' => 'Brownie de Chocolate', 'categoria' => 'Sobremesas', 'descricao' => 'Brownie macio de chocolate com cobertura e cereja.', 'preco' => 1200, 'imagem' => 'assets/brownie.jxl', 'estoque' => 9, 'destaque' => false],
];
