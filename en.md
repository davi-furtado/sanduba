<div align="center">

# Sanduba

_Website of a fictional snack bar, with menu, cart and online ordering._

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-663399?style=for-the-badge&logo=css&logoColor=white)
[![License MIT](https://img.shields.io/badge/license-MIT-green?style=for-the-badge)](LICENSE)

[🇧🇷 Português](README.md) | 🇺🇸 English

</div>

## About

A website for the fictional snack bar **Sanduba Lanches**, made with HTML, CSS, JavaScript, Bootstrap, PHP and MySQL as an assignment for the course _Technologies for Software Development I_. The interface is in Portuguese.

**Theme:** a neighborhood snack bar, with a menu, shopping cart and online ordering (pickup or delivery).

## Features

- PHP pages with the business data (name, slogan, contact) in variables, defined in `config/config.php`.
- Dynamic menu: the products are stored in MySQL and shown in cards, with an in-stock or sold-out badge.
- Shopping cart kept in the server session. With JavaScript, the screen updates without reloading; without it, the forms still work.
- Order form with server-side validation, pickup or delivery, and change calculation for cash payments.
- Product CRUD in `admin/`, using MySQL through PDO, with validation and per-field errors.
- Simple login for the `admin/` area, with the password stored using `password_hash`.
- Menu search and filters by text, category and stock, with sorting.

## Installation

### Requirements

- [Node.js](https://nodejs.org/) and npm
- [XAMPP](https://www.apachefriends.org/), with PHP and MySQL

### Steps

1. Clone the repository and generate the local Bootstrap assets, which go to `src/`:

   ```sh
   git clone https://github.com/davi-furtado/sanduba.git
   cd sanduba
   npm ci
   npm run prepare-assets
   ```

2. In the XAMPP panel, start **MySQL** (and Apache). In phpMyAdmin (<http://localhost/phpmyadmin>), open the **Import** tab, choose `banco/sanduba.sql` and run it. The connection uses the XAMPP default: user `root`, no password. If yours is different, create `config/banco.local.php` (not versioned):

   ```php
   <?php return ['usuario' => 'root', 'senha' => 'your-password', 'porta' => 3306];
   ```

### With Docker

Instead of the steps above, with [Docker](https://docs.docker.com/get-started/get-docker/) installed, run this in the project folder:

```bash
docker compose up --build
```

This starts the website and the database, with `sanduba.sql` already imported, so XAMPP is not needed. Open `http://localhost/`. Port 80 must be free, so stop XAMPP's Apache first (or change `80:80` in `compose.yaml`). To erase the database and start over, use `docker compose down -v`.

## Usage

There are two ways to open it:

- **XAMPP:** copy the project folder to `C:\xampp\htdocs\sanduba` and go to <http://localhost/sanduba/>.
- **Without copying to htdocs:** in the project folder, run `php -S localhost:80` and go to <http://localhost>. Port 80 must be free, so stop XAMPP's Apache first (or use another port, such as `localhost:8000`).

For the 404 page to work on Apache, add `ErrorDocument 404 /sanduba/404.php`.

To manage the products, log in with the demo account: user `admin`, password `sanduba123` (change it in a real project).

## Extra feature: search and filter

On the menu page, customers can search by name or ingredient, filter by category, show only what is in stock and sort the results. The form uses **GET**, so the filters stay in the URL and can be shared. The query uses PDO **prepared statements** with `LIKE`, and the sorting comes from a fixed list, which prevents SQL injection. The database collation makes the search ignore case and accents.

The research behind it, with the sources, is in the [Portuguese README](README.md#como-pesquisamos).

## Images

The images are in `assets/`, in **JPEG XL (.jxl)** format, so a browser with JXL support is needed. All photos are in the public domain (CC0), from Wikimedia Commons. The origin of each one is in the [Portuguese README](README.md#imagens).

## Use of AI

Claude (Anthropic) was used as a support tool, mainly to suggest the folder organization, build the cart and form validation, and find and convert the images. In the second stage, it helped design the products table, the PDO connection, the CRUD and the menu search, and test the flow. The pair reviewed the generated code and is responsible for everything delivered.

## Development

### Structure

Generated with [PyleTree](https://github.com/davi-furtado/pyletree) (`pyletree -git -d -n -i "assets/*"`); the comments were added by hand:

```text
sanduba/
├── .github/
│   └── workflows/
│       └── ci.yml        # checks the code on every push and pull request
├── admin/                # product CRUD (list, form, save, delete)
│   ├── produto_excluir.php
│   ├── produto_form.php
│   ├── produto_salvar.php
│   └── produtos.php
├── assets/               # images
├── banco/
│   └── sanduba.sql       # produtos (10 initial products) and usuarios tables
├── config/
│   ├── .htaccess
│   ├── conexao.php       # MySQL connection through PDO
│   └── config.php        # name, contact, social networks, menu, BASE_URL
├── css/
│   └── style.css
├── docker/
│   └── banco.local.php
├── includes/             # page parts and functions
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
│   └── copy-assets.js    # copies Bootstrap to src/ (not in Git)
├── .dockerignore
├── .editorconfig
├── .gitattributes
├── .gitignore
├── .htaccess
├── .prettierignore
├── .prettierrc.json
├── 404.php               # 404 error page
├── cardapio.php
├── carrinho.php
├── carrinho_acao.php     # adds, updates and removes items (POST)
├── compose.yaml          # website and database in Docker
├── Dockerfile            # Docker image
├── en.md
├── eslint.config.js
├── favicon.ico
├── index.php
├── LICENSE
├── login.php             # admin sign-in
├── logout.php            # admin sign-out
├── package-lock.json
├── package.json
├── pedido.php
├── pedido_processar.php  # validates and shows the order (POST)
└── README.md             # this README in Portuguese
```

The `includes/` and `config/` folders have an `.htaccess` file that blocks direct access from the browser (Apache).

## Release history

- **v2.0.1** (2026-12-06): visual adjustment of the card corners.
- **v2.0.0** (2026-12-05): product CRUD with MySQL, menu search and filter, and login.
- **v1.5.0 to v1.5.7** (2026-11-28): documentation, cart without page reload, change calculation and fixes.
- **v1.1.0 to v1.4.0** (2026-11-28): PHP, cart, order form and new products.
- **v1.0.0 to v1.0.3** (2026-11-28): static site and preparation for PHP.

The details of each version are in [releases](https://github.com/davi-furtado/sanduba/releases) (in Portuguese).

## Contributing

Found a bug or have an idea? Open an [issue](https://github.com/davi-furtado/sanduba/issues). To send a change:

1. [Fork](https://github.com/davi-furtado/sanduba/fork) the repository.
2. Create a branch: `git checkout -b my-change`.
3. Commit your change: `git commit -m "Describe the change"`.
4. Push the branch: `git push origin my-change`.
5. Open a pull request.

## Authors

- [Davi Reis Furtado](https://github.com/davi-furtado)
- Arthur Figueiredo Mozella

## License

Distributed under the MIT license. See the [LICENSE](LICENSE) file.
