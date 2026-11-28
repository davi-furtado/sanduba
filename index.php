<?php

require __DIR__ . '/config/config.php';

$paginaAtiva = 'index';

require __DIR__ . '/includes/cabecalho.php';
?>

    <!-- Hero -->
    <header class="hero">
      <div class="container">
        <div class="row">
          <div class="col-lg-7">
            <span class="badge text-bg-danger mb-3"> Sabor de verdade! </span>

            <h1 class="display-3 fw-bold">
              Seu lanche favorito,
              <span class="text-warning">do seu jeito.</span>
            </h1>

            <p class="lead mt-3">
              Hambúrgueres artesanais, porções crocantes e bebidas geladas
              preparados especialmente para você.
            </p>

            <div class="d-flex gap-2 flex-wrap mt-4">
              <a href="cardapio.php" class="btn btn-warning btn-lg fw-bold">
                Ver cardápio
              </a>

              <a href="carrinho.php" class="btn btn-danger btn-lg fw-bold">
                Ver carrinho
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main>
      <!-- Destaques -->
      <section class="py-5">
        <div class="container">
          <div class="text-center mb-5">
            <h2 class="fw-bold">Nossos destaques</h2>

            <p class="text-body-secondary">
              Alguns dos favoritos dos nossos clientes.
            </p>
          </div>

          <div class="row g-4">
            <?php foreach (produtos_destaque() as $produto): ?>
              <div class="col-md-4">
                <?php include __DIR__ . '/includes/card-produto.php'; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="text-center mt-5">
            <a href="cardapio.php" class="btn btn-outline-warning">
              Ver cardápio completo
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </section>

      <!-- Informações -->
      <section class="py-5 bg-body-tertiary">
        <div class="container">
          <div class="row g-4 text-center">
            <div class="col-md-4">
              <i class="bi bi-clock fs-1 text-warning" aria-hidden="true"></i>

              <h3 class="h5 mt-3">Horário de funcionamento</h3>

              <p class="text-body-secondary mb-0">
                <?= e($horario[0]) ?><br />
                <?= e($horario[1]) ?>
              </p>
            </div>

            <div class="col-md-4">
              <i class="bi bi-geo-alt fs-1 text-warning" aria-hidden="true"></i>

              <h3 class="h5 mt-3">Onde estamos</h3>

              <p class="text-body-secondary mb-0">
                <?= e($endereco[0]) ?><br />
                <?= e($endereco[1]) ?>
              </p>
            </div>

            <div class="col-md-4">
              <i class="bi bi-telephone fs-1 text-warning" aria-hidden="true"></i>

              <h3 class="h5 mt-3">Fale conosco</h3>

              <p class="text-body-secondary mb-0">
                <?= e($telefone) ?><br />
                <?= e($email) ?>
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
