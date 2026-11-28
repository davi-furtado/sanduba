<?php

require __DIR__ . '/config/config.php';

$titulo = 'Cardápio';
$paginaAtiva = 'cardapio';

require __DIR__ . '/includes/cabecalho.php';
?>

    <main>
      <section class="py-5">
        <div class="container">
          <div class="text-center mb-5">
            <h1 class="fw-bold">
              Nosso <span class="text-warning">Cardápio</span>
            </h1>

            <p class="text-body-secondary">
              Escolha seus favoritos e monte seu pedido.
            </p>
          </div>

          <?php foreach (produtos_por_categoria() as $categoria => $produtos): ?>
            <h2 class="h3 border-bottom pb-2 mb-4"><?= e($categoria) ?></h2>

            <div class="row g-4 mb-5">
              <?php foreach ($produtos as $produto): ?>
                <div class="col-md-6 col-lg-4">
                  <?php include __DIR__ . '/includes/card-produto.php'; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
