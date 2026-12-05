<?php

require __DIR__ . '/config/config.php';

// Só sai por POST (botão "Sair" do menu), para um link de fora não deslogar o usuário.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  fazer_logout();
  definir_flash('success', 'Você saiu da sua conta.');
}

header('Location: ' . BASE_URL . 'index.php');
exit;
