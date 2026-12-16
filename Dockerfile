# Imagen para publicar la aplicación (Railway, Render o cualquier servidor con Docker)
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

# La carpeta pública es la raíz del sitio
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY . /var/www/html/
COPY docker/iniciar.sh /usr/local/bin/iniciar.sh
RUN sed -i 's/\r$//' /usr/local/bin/iniciar.sh \
 && chmod +x /usr/local/bin/iniciar.sh \
 && chown -R www-data:www-data /var/www/html

CMD ["/usr/local/bin/iniciar.sh"]
