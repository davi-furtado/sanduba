<?php

// Usado só na imagem Docker: lê a conexão das variáveis definidas no compose.yaml.
return [
  'host' => getenv('DB_HOST'),
  'usuario' => getenv('DB_USUARIO'),
  'senha' => getenv('DB_SENHA')
];
