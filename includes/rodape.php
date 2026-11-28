<?php
/**
 * Rodapé + scripts compartilhados.
 * Variável opcional: $scripts - JS extras da página (ex.: ['js/pedido.js']).
 */
$scripts ??= [];
?>
    <footer class="py-4">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6 text-center text-md-start">
            <strong><?= e($nome) ?></strong>

            <p class="text-body-secondary mb-0 mt-1"><?= e($slogan) ?></p>
          </div>

          <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
            <a href="<?= e($instagram) ?>" class="social-link me-3">
              <i class="bi bi-instagram" aria-hidden="true"></i>
              Instagram
            </a>

            <a href="<?= e($whatsapp) ?>" class="social-link">
              <i class="bi bi-whatsapp" aria-hidden="true"></i>
              WhatsApp
            </a>
          </div>
        </div>

        <hr />

        <p class="text-center text-body-secondary mb-0">
          &copy; <?= date('Y') ?> <?= e($nome) ?>. Todos os direitos reservados.
        </p>
      </div>
    </footer>

    <script src="<?= BASE_URL ?>src/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>js/carrinho.js"></script>
    <?php foreach ($scripts as $script): ?>
      <script src="<?= BASE_URL . e($script) ?>"></script>
    <?php endforeach; ?>
  </body>
</html>
