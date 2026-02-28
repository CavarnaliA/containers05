FROM debian:latest

# volumes
VOLUME /var/lib/mysql
VOLUME /var/log

# install packages
RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server supervisor curl tar && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# download and unpack wordpress to /var/www/html/wordpress
RUN curl -L -o /tmp/latest.tar.gz https://wordpress.org/latest.tar.gz && \
    tar -xzf /tmp/latest.tar.gz -C /var/www/html/ && \
    rm /tmp/latest.tar.gz && \
    chown -R www-data:www-data /var/www/html/wordpress

# copy configs
COPY files/apache2/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY files/apache2/apache2.conf /etc/apache2/apache2.conf

COPY files/php/php.ini /etc/php/8.4/apache2/php.ini

COPY files/mariadb/50-server.cnf /etc/mysql/mariadb.conf.d/50-server.cnf

# wordpress config
COPY files/wp-config.php /var/www/html/wordpress/wp-config.php

# supervisor config
RUN mkdir -p /etc/supervisor/conf.d
COPY files/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# mysql socket dir
RUN mkdir -p /var/run/mysqld /var/log/mysql && \
    chown -R mysql:mysql /var/run/mysqld /var/log/mysql && \
    touch /var/log/mysql/error.log && \
    chown mysql:mysql /var/log/mysql/error.log

EXPOSE 80

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]