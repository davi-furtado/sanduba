<div align="center">

# Sanduba

_Site de uma lanchonete fictícia, com cardápio, carrinho e pedido online._

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-663399?style=for-the-badge&logo=css&logoColor=white)
[![Licença MIT](https://img.shields.io/badge/licen%C3%A7a-MIT-green?style=for-the-badge)](LICENSE)

🇧🇷 Português | [🇺🇸 English](en.md)

</div>

## Sobre

Site para a lanchonete fictícia **Sanduba Lanches**. Feito com HTML, CSS, JavaScript, Bootstrap, PHP e MySQL. Feito como trabalho para a disciplina de _Tecnologias para Desenvolvimento de Software I_.

**Tema:** lanchonete de bairro, com cardápio, carrinho de compras e pedido online (retirar no local ou entrega).

## Funcionalidades

- Páginas em PHP com os dados do negócio (nome, slogan, contato) em variáveis, definidas em `config/config.php`.
- Cardápio dinâmico: os produtos ficam no banco MySQL (tabela `produtos`) e são exibidos em cards com `foreach`. Um `if/else` mostra o badge **Em estoque** (verde) ou **Esgotado** (vermelho).
- Carrinho de compras guardado na sessão do servidor: adicionar, alterar quantidade, remover e esvaziar. Com JavaScript (`js/carrinho.js`, usando `fetch`), a tela atualiza sem recarregar a página; sem JavaScript, os formulários continuam funcionando normalmente.
- Formulário de pedido (método POST) com validação no servidor, mensagens de erro/sucesso e exibição dos dados recebidos. Recebimento por **retirada no local** ou **entrega** (o endereço só é exigido na entrega). No pagamento em **dinheiro**, o cliente pode informar com quanto vai pagar e o site calcula o **troco** (ou aceita o valor exato).
- **CRUD de produtos (E4)** em `admin/`: cadastrar, listar, editar (formulário já preenchido) e excluir (com tela de confirmação) os produtos do cardápio, usando MySQL via PDO. Com validação no servidor e erros por campo com Bootstrap.
- **Login simples** para a área `admin/`: página `login.php`, usuário e senha conferidos no banco (tabela `usuarios`, senha guardada com `password_hash`), botão **Sair** no menu e redirecionamento para o login quando a página é aberta sem entrar. Conta de demonstração: usuário `admin`, senha `sanduba123` (troque em um projeto real).
- **Recurso extra: busca e filtro** no cardápio ([veja a seção](#recurso-extra-busca-e-filtro)).

## Instalação

### Requisitos

- [Node.js](https://nodejs.org/) e npm
- [XAMPP](https://www.apachefriends.org/), com PHP e MySQL

### Passo a passo

```sh
git clone https://github.com/davi-furtado/sanduba.git
cd sanduba
```

1. Instale as dependências Node.js e gere os assets locais do Bootstrap e Bootstrap Icons:

   ```sh
   npm ci
   npm run prepare-assets
   ```

   Os arquivos gerados ficam em `src/` e não são versionados.

2. **Banco de dados:** no painel do XAMPP, inicie o **MySQL** (e o Apache). No phpMyAdmin (<http://localhost/phpmyadmin>), abra a aba **Importar**, escolha `banco/sanduba.sql` e execute. Isso cria o banco `sanduba` com as tabelas `produtos` (já com o cardápio) e `usuarios` (com a conta `admin`). A conexão (`config/conexao.php`) usa o padrão do XAMPP: usuário `root`, sem senha. Se o seu MySQL tiver senha ou outra porta, crie `config/banco.local.php` (não é versionado):

   ```php
   <?php return ['usuario' => 'root', 'senha' => 'sua-senha', 'porta' => 3306];
   ```

### Com Docker

Em vez dos passos acima, com o [Docker](https://docs.docker.com/get-started/get-docker/) instalado, rode na pasta do projeto:

```bash
docker compose up --build
```

Sobe o site e o banco, já com o `sanduba.sql` importado, sem precisar do XAMPP. Abra `http://localhost/`. A porta 80 precisa estar livre, então pare o Apache do XAMPP antes (ou troque `80:80` no `compose.yaml`). Para apagar o banco e começar de novo, use `docker compose down -v`.

## Como usar

Com os assets gerados e o banco importado, há dois jeitos de abrir:

- **XAMPP:** copie a pasta do projeto para `C:\xampp\htdocs\sanduba` e acesse <http://localhost/sanduba/>.
- **Alternativa (sem copiar para o htdocs):** na pasta do projeto, rode `php -S localhost:80` e acesse <http://localhost>. A porta 80 precisa estar livre, então pare o Apache do XAMPP antes (ou use outra porta, como `localhost:8000`).

Para a página 404 funcionar no Apache, adicione `ErrorDocument 404 /sanduba/404.php`.

Para gerenciar os produtos, entre em **Entrar** com a conta de demonstração: usuário `admin`, senha `sanduba123`.

## Recurso extra: busca e filtro

No cardápio (`cardapio.php`) o cliente pode **buscar** por nome ou ingrediente, **filtrar** por categoria, mostrar **só o que está em estoque** e **ordenar** (ordem do cardápio, nome, menor ou maior preço). A lista de produtos do `admin/` também tem busca por texto e categoria.

**Como funciona:**

- O formulário usa o método **GET**, então os filtros ficam na URL (`cardapio.php?q=bacon&categoria=Lanches`) e o resultado pode ser compartilhado por link. Funciona sem JavaScript.
- `filtros_da_busca()` (em `includes/funcoes.php`) lê o `$_GET` e só aceita valores válidos (categoria e ordenação da lista).
- `buscar_produtos()` monta o `WHERE` com `LIKE` e **prepared statements** do PDO: o texto digitado vai como parâmetro, nunca concatenado no SQL (evita SQL injection). Os caracteres `%` e `_` são escapados para valerem literalmente. O `ORDER BY` vem de uma lista fixa (`ORDENACOES`).
- A tabela usa a collation `utf8mb4_unicode_ci`, então a busca ignora maiúsculas e acentos: "porcao" encontra "Porção".

### Como pesquisamos

**Base: as aulas do IFF.** A maior parte do que usamos neste projeto (PHP, formulários com `GET` e `POST`, sessões, `includes`, conexão com o banco via PDO e o CRUD) aprendemos nas aulas de _Tecnologias para Desenvolvimento de Software I_, no IFF, com o professor Everaldo Júnior, e aplicamos nos exercícios e nos trabalhos E3 e E4. A sintaxe do SQL (`CREATE TABLE`, `INSERT`, `SELECT`, `WHERE`, `UPDATE`, `DELETE`) já tínhamos visto nas aulas de _Bancos de Dados_, no 1º ano. Como o recurso extra precisa ser algo que não vimos em aula, a busca e o filtro foram pesquisados à parte, a partir desse conhecimento: o que faltava era usar `LIKE` com segurança, ordenar sem abrir brecha de SQL injection e fazer a busca ignorar acentos.

**Ferramentas.** Para rodar o projeto, chegamos a testar o **Laragon**, mas o programa passou a exigir pagamento (licença) para continuar usando, então voltamos para o **XAMPP**, que é gratuito. Por isso o README ensina a abrir o projeto com o XAMPP (Apache e MySQL, com o phpMyAdmin para importar o `.sql`).

**Fontes.** A pesquisa teve o apoio do Claude (veja "Uso de IA"), que levantou páginas da documentação oficial e resumiu o que cada uma ensina; depois nós lemos, testamos no cardápio e passamos a explicar com as nossas palavras. O que ficou aplicado no código:

| Dúvida                                                      | Fonte                                                                                                                 | O que aprendemos                                                                                                                                                                                     | Onde está no código                                                         |
| ----------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
| Como colocar o texto digitado na consulta sem abrir brecha? | [PHP: Prepared statements (manual do PHP)](https://www.php.net/manual/en/pdo.prepared-statements.php)                 | Com _prepared statements_ o texto vai como parâmetro, separado do SQL, o que evita SQL injection. Só vale para dados: se qualquer pedaço do SQL for montado com texto do usuário, a brecha continua. | `buscar_produtos()`, com os parâmetros `:q_nome`, `:categoria`              |
| Como escolher a ordenação sem concatenar texto do usuário?  | [PHP: SQL Injection (manual do PHP)](https://www.php.net/manual/en/security.database.sql-injection.php)               | Parâmetros só servem para dados. Partes dinâmicas como o `ORDER BY` devem ser conferidas contra uma lista conhecida de valores permitidos.                                                           | A constante `ORDENACOES` e `filtros_da_busca()`                             |
| Como o `LIKE` encontra um pedaço do texto?                  | [MySQL: String Comparison Functions (LIKE)](https://dev.mysql.com/doc/refman/9.7/en/string-comparison-functions.html) | `%` casa qualquer quantidade de caracteres e `_` casa um só. Para buscar esses símbolos de verdade, é preciso escapá-los com a barra invertida (`\`).                                                | `'%' . addcslashes($q, '%_\\') . '%'` em `buscar_produtos()`                |
| Por que "porcao" encontra "Porção"?                         | [MySQL: Collation Naming Conventions](https://dev.mysql.com/doc/refman/8.4/en/charset-collation-names.html)           | O sufixo `_ci` da collation (`utf8mb4_unicode_ci`) faz o MySQL ignorar maiúsculas e também acentos nas comparações.                                                                                  | `COLLATE utf8mb4_unicode_ci` em `banco/sanduba.sql`                         |
| Como fazer a busca virar um link compartilhável?            | [MDN: Sending form data](https://developer.mozilla.org/en-US/docs/Learn/Forms/Sending_and_retrieving_form_data)       | Um formulário com `method="get"` coloca os campos na URL (`?q=bacon&categoria=Lanches`). O GET serve para consultar dados, sem efeitos colaterais, que é o caso da busca.                            | O `<form method="get">` de `cardapio.php` e `$_GET` em `filtros_da_busca()` |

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

Foi usado o Claude (Anthropic) como ferramenta de apoio, principalmente para sugerir a organização das pastas (`config/`, `includes/`), montar o carrinho e a validação do formulário, e buscar e converter as imagens. No E4, a IA ajudou a desenhar a tabela `produtos`, a conexão PDO, o CRUD em `admin/` e a busca e filtro do cardápio, e a testar o fluxo (cadastrar, editar, excluir e buscar) em um banco de teste. Os arquivos do Docker também foram feitos com ela. A dupla revisou o código gerado e é responsável por tudo o que foi entregue.

## Desenvolvimento

### Estrutura

Gerada com o [PyleTree](https://github.com/davi-furtado/pyletree) (`pyletree -git -d -n -i "assets/*"`); os comentários foram acrescentados à mão:

```text
sanduba/
├── .github/
│   └── workflows/
│       └── ci.yml        # confere o código a cada push e pull request
├── admin/                # CRUD de produtos (lista, formulário, salvar, excluir)
│   ├── produto_excluir.php
│   ├── produto_form.php
│   ├── produto_salvar.php
│   └── produtos.php
├── assets/               # imagens
├── banco/
│   └── sanduba.sql       # tabelas produtos (10 produtos iniciais) e usuarios
├── config/
│   ├── .htaccess
│   ├── conexao.php       # conexão com o MySQL via PDO
│   └── config.php        # nome, contato, redes sociais, menu, BASE_URL
├── css/
│   └── style.css
├── docker/
│   └── banco.local.php
├── includes/             # partes das páginas e funções
│   ├── .htaccess
│   ├── cabecalho.php
│   ├── card-produto.php
│   ├── carrinho-funcoes.php
│   ├── funcoes.php
│   └── rodape.php
├── js/
│   ├── carrinho.js
│   ├── pedido.js
│   └── theme.js
├── scripts/
│   └── copy-assets.js    # copia o Bootstrap para src/ (fora do Git)
├── .dockerignore
├── .editorconfig
├── .gitattributes
├── .gitignore
├── .htaccess
├── .prettierignore
├── .prettierrc.json
├── 404.php               # página de erro 404
├── cardapio.php
├── carrinho.php
├── carrinho_acao.php     # adiciona, atualiza e remove itens (POST)
├── compose.yaml          # site e banco no Docker
├── Dockerfile            # imagem Docker
├── en.md                 # este README em inglês
├── eslint.config.js
├── favicon.ico
├── index.php
├── LICENSE
├── login.php             # entrada na área admin
├── logout.php            # saída da área admin
├── package-lock.json
├── package.json
├── pedido.php
├── pedido_processar.php  # valida e exibe o pedido (POST)
└── README.md
```

As pastas `includes/` e `config/` têm um `.htaccess` que bloqueia o acesso direto pelo navegador (Apache).

## Histórico de versões

- **v2.0.1** (06/12/2026): ajuste visual nos cantos dos cartões.
- **v2.0.0** (05/12/2026): CRUD de produtos com MySQL, busca e filtro no cardápio e login.
- **v1.5.0 a v1.5.7** (28/11/2026): documentação, carrinho sem recarregar a página, troco e ajustes.
- **v1.1.0 a v1.4.0** (28/11/2026): PHP, carrinho, formulário de pedido e novos produtos.
- **v1.0.0 a v1.0.3** (28/11/2026): site estático e preparação para o PHP.

Os detalhes de cada versão estão em [releases](https://github.com/davi-furtado/sanduba/releases).

## Como contribuir

Encontrou um erro ou tem uma ideia? Abra uma [issue](https://github.com/davi-furtado/sanduba/issues). Para enviar uma mudança:

1. Faça um [fork](https://github.com/davi-furtado/sanduba/fork) do repositório.
2. Crie um branch: `git checkout -b minha-mudanca`.
3. Faça o commit: `git commit -m "Descreva a mudança"`.
4. Envie o branch: `git push origin minha-mudanca`.
5. Abra um pull request.

## Autores

- [Davi Reis Furtado](https://github.com/davi-furtado)
- Arthur Figueiredo Mozella

## Licença

Distribuído sob a licença MIT. Veja o arquivo [LICENSE](LICENSE).
