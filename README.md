# Sanduba

Site para a lanchonete fictícia **Sanduba Lanches**. Feito com HTML, CSS, JavaScript, Bootstrap, PHP e (em breve) MySQL. Feito como trabalho para a disciplina de _Tecnologias para Desenvolvimento de Software I_.

**Tema:** lanchonete de bairro, com cardápio, carrinho de compras e pedido online (retirar no local ou entrega).

## Autores

- Davi Reis Furtado
- Arthur Figueiredo Mozella

## Funcionalidades

- Páginas em PHP com os dados do negócio (nome, slogan, contato) em variáveis, definidas em `config/config.php`.
- Cardápio dinâmico: os produtos ficam em um array (`data/produtos.php`) e são exibidos em cards com `foreach`. Um `if/else` mostra o badge **Em estoque** (verde) ou **Esgotado** (vermelho).
- Carrinho de compras guardado na sessão do servidor: adicionar, alterar quantidade, remover e esvaziar. Com JavaScript (`js/carrinho.js`, usando `fetch`), a tela atualiza sem recarregar a página; sem JavaScript, os formulários continuam funcionando normalmente.
- Formulário de pedido (método POST) com validação no servidor, mensagens de erro/sucesso e exibição dos dados recebidos. Recebimento por **retirada no local** ou **entrega** (o endereço só é exigido na entrega). No pagamento em **dinheiro**, o cliente pode informar com quanto vai pagar e o site calcula o **troco** (ou aceita o valor exato).

## Estrutura

```
sanduba/
├── index.php, cardapio.php, carrinho.php, pedido.php   páginas
├── carrinho_acao.php                    adiciona/atualiza/remove itens (POST)
├── pedido_processar.php                 valida e exibe o pedido (POST)
├── 404.php                              página de erro 404
├── includes/                            cabecalho, rodape, card-produto, funcoes
├── config/config.php                    nome, contato, redes sociais, menu, BASE_URL
├── data/produtos.php                    catálogo temporário (será substituído pelo MySQL)
├── css/  js/  assets/                   estilos, scripts e imagens
└── src/                                 Bootstrap gerado (não versionado)
```

As pastas `includes/`, `config/` e `data/` têm um `.htaccess` que bloqueia o acesso direto pelo navegador (Apache).

## Como abrir o projeto

1. Instale as dependências Node.js e gere os assets locais do Bootstrap e Bootstrap Icons:

   ```sh
   npm ci
   npm run prepare-assets
   ```

   Os arquivos gerados ficam em `src/` e não são versionados.

2. **XAMPP:** copie a pasta do projeto para `C:\xampp\htdocs\sanduba`, inicie o **Apache** no painel do XAMPP e acesse <http://localhost/sanduba/>.

3. **Alternativa (sem XAMPP):** na pasta do projeto, rode `php -S localhost:80` e acesse <http://localhost>. A porta 80 precisa estar livre, então pare o Apache do XAMPP antes (ou use outra porta, como `localhost:8000`).

Para a página 404 funcionar no Apache, adicione `ErrorDocument 404 /sanduba/404.php`.

## Imagens

As imagens ficam em `assets/` no formato **JPEG XL (.jxl)**. Para ver as imagens é preciso um navegador com suporte a JXL (Safari, ou Chrome/Firefox em versões recentes com suporte ativado). Todas as fotos são de domínio público (CC0), obtidas no Wikimedia Commons e convertidas com ImageMagick (`magick foto.jpg -define jxl:effort=7 -quality 80 foto.jxl`).

| Arquivo                   | Origem (Wikimedia Commons)                                                                                                                         | Licença |
| ------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | ------- |
| `x-burger.jxl`            | [Cheeseburger 2.jpg](https://commons.wikimedia.org/wiki/File:Cheeseburger_2.jpg)                                                                   | CC0     |
| `x-salada.jxl`            | [Food burger 004 homemade with cheddar and bacon.jpg](https://commons.wikimedia.org/wiki/File:Food_burger_004_homemade_with_cheddar_and_bacon.jpg) | CC0     |
| `x-bacon.jxl`, `hero.jxl` | [Food burger 002 beef with cheddar and bacon.jpg](https://commons.wikimedia.org/wiki/File:Food_burger_002_beef_with_cheddar_and_bacon.jpg)         | CC0     |
| `x-egg.jxl`               | [Food burger 001 beef with fried egg and bacon.jpg](https://commons.wikimedia.org/wiki/File:Food_burger_001_beef_with_fried_egg_and_bacon.jpg)     | CC0     |
| `cachorro-quente.jxl`     | [Dunkin' Donuts Park - foot long hot dog.jpg](https://commons.wikimedia.org/wiki/File:Dunkin%27_Donuts_Park_-_foot_long_hot_dog.jpg)               | CC0     |
| `batata.jxl`              | [Fries on a tray.jpg](https://commons.wikimedia.org/wiki/File:Fries_on_a_tray.jpg)                                                                 | CC0     |
| `refrigerante.jxl`        | [Soda Cans Pexels Breakingpic 3008.jpg](https://commons.wikimedia.org/wiki/File:Soda_Cans_Pexels_Breakingpic_3008.jpg)                             | CC0     |
| `limonada.jxl`            | [Lemonade pitcher and glass.jpg](https://commons.wikimedia.org/wiki/File:Lemonade_pitcher_and_glass.jpg)                                           | CC0     |
| `milkshake.jxl`           | [Strawberry milk shake in cola glass.jpg](https://commons.wikimedia.org/wiki/File:Strawberry_milk_shake_in_cola_glass.jpg)                         | CC0     |
| `brownie.jxl`             | [Chocolate Brownie Decorated.jpg](https://commons.wikimedia.org/wiki/File:Chocolate_Brownie_Decorated.jpg)                                         | CC0     |

## Uso de IA

Foi usado o Claude (Anthropic) como ferramenta de apoio, principalmente para sugerir a organização das pastas (`config/`, `includes/`, `data/`), montar o carrinho e a validação do formulário, e buscar e converter as imagens. A dupla revisou o código gerado e é responsável por tudo o que foi entregue.

## Licença

Este projeto está sob a licença _MIT_. Consulte o arquivo [LICENSE](LICENSE) para mais informações.
