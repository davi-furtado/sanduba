# Gera os arquivos do Bootstrap com o Node.js e serve o site com PHP e Apache.
# O banco sobe junto pelo compose.yaml: docker compose up --build

FROM node:26-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY scripts ./scripts
RUN npm run prepare-assets

FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql \
  && echo 'ErrorDocument 404 /404.php' > /etc/apache2/conf-enabled/sanduba.conf
COPY *.php favicon.ico ./
COPY admin ./admin
COPY assets ./assets
COPY config ./config
COPY css ./css
COPY includes ./includes
COPY js ./js
COPY docker/banco.local.php ./config/banco.local.php
COPY --from=assets /app/src ./src
