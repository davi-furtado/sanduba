-- Banco de dados do site Sanduba Lanches.
-- Importe no phpMyAdmin (aba "Importar") ou pelo terminal:
--   mysql -u root < banco/sanduba.sql

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS sanduba
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sanduba;

DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS usuarios;

-- Entidade central do negócio: os produtos do cardápio.
-- O preço fica em centavos (INT) para evitar problemas com números decimais.
CREATE TABLE produtos (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome      VARCHAR(100) NOT NULL,
  categoria VARCHAR(30)  NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  preco     INT UNSIGNED NOT NULL,
  imagem    VARCHAR(100) NULL,
  estoque   INT UNSIGNED NOT NULL DEFAULT 0,
  destaque  TINYINT(1)   NOT NULL DEFAULT 0,
  criado_em TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO produtos (nome, categoria, descricao, preco, imagem, estoque, destaque) VALUES
  ('X-Burger Especial', 'Lanches', 'Hambúrguer artesanal, queijo, bacon, alface, tomate e molho especial.', 2290, 'assets/x-burger.jxl', 15, 1),
  ('X-Salada', 'Lanches', 'Hambúrguer, queijo, presunto, alface, tomate e molho especial.', 1990, 'assets/x-salada.jxl', 8, 0),
  ('X-Bacon', 'Lanches', 'Hambúrguer, queijo cheddar, bacon crocante e molho especial.', 2490, 'assets/x-bacon.jxl', 0, 0),
  ('X-Egg', 'Lanches', 'Hambúrguer, ovo, queijo, alface e molho da casa no pão brioche.', 2190, 'assets/x-egg.jxl', 10, 0),
  ('Cachorro-quente Gigante', 'Lanches', 'Salsicha grande no pão macio, com molhos e batata palha.', 1690, 'assets/cachorro-quente.jxl', 12, 0),
  ('Batata Crocante', 'Porções', 'Porção de batatas fritas crocantes acompanhadas de molho especial.', 1490, 'assets/batata.jxl', 20, 1),
  ('Refrigerante', 'Bebidas', 'Refrigerante gelado de 350 ml.', 600, 'assets/refrigerante.jxl', 30, 1),
  ('Limonada Suíça', 'Bebidas', 'Limonada gelada feita na hora, com leite condensado. Jarra de 500 ml.', 900, 'assets/limonada.jxl', 14, 0),
  ('Milk-shake de Morango', 'Bebidas', 'Milk-shake cremoso de morango com chantilly. Copo de 400 ml.', 1500, 'assets/milkshake.jxl', 6, 0),
  ('Brownie de Chocolate', 'Sobremesas', 'Brownie macio de chocolate com cobertura e cereja.', 1200, 'assets/brownie.jxl', 9, 0);

-- Usuários que podem entrar na área de administração (login simples).
-- A senha é guardada como hash (password_hash do PHP), nunca em texto puro.
-- Conta de demonstração: usuário "admin", senha "sanduba123".
CREATE TABLE usuarios (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario   VARCHAR(50)  NOT NULL,
  senha     VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_usuarios_usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (usuario, senha) VALUES
  ('admin', '$2y$10$onrPu4v622iQREM/Cdxq7Ovaz49EM77NMooyvw/ETXiSQUE4KUuWK');
