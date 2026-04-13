# 1. Imagem base: PHP 8.2 com servidor Apache embutido
FROM php:8.5-apache

# 2. Instala dependências do sistema que o Laravel exige
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl

# 3. Instala as extensões do PHP necessárias para o Laravel e banco de dados
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 4. Habilita o mod_rewrite do Apache (essencial para as rotas do Laravel funcionarem)
RUN a2enmod rewrite

# 5. Instala o Composer (gerenciador de pacotes do PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 6. Define a pasta de trabalho
WORKDIR /var/www/html

# 7. MUITO IMPORTANTE: Altera a raiz do Apache para a pasta /public do Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 8. Copia os arquivos do projeto para o container
COPY . .

# 9. Instala as dependências do Laravel
RUN composer install --no-interaction --optimize-autoloader

# 10. Dá as permissões corretas para o Laravel poder salvar arquivos (logs, cache, imagens)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache