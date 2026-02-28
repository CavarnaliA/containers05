# Лабораторная работа №5: Запуск сайта в контейнере

**Каварналы Анастасия, IA2403** 

**Дата:** 28.02.2026

## Цель работы

Подготовить образ контейнера для запуска веб-сайта на базе Apache HTTP Server + PHP (mod_php) + MariaDB

## Задание

- Создать Dockerfile для сборки образа контейнера, который будет содержать веб-сайт на базе Apache HTTP Server + PHP (mod_php) + MariaDB. База данных MariaDB должна храниться в монтируемом томе. Сервер должен быть доступен по порту 8000

- Установить сайт WordPress. Проверить работоспособность сайта

## Подготовка

Для выполнения данной работы необходимо иметь установленный на компьютере Docker

- Для подтверждения корректной установки и работы Docker выполнены команды

```powershell
docker --version 
docker version
docker ps
```

![](images/docker.png)

## Ход работы

### 1) Создание проекта и структуры каталогов
Рабочая папка проекта:  
`C:\Users\naste\OneDrive\Документы\Контейнеризация и виртуализация\containers05`

Создана структура каталогов для конфигурационных файлов:
- `files/apache2` - для файлов конфигурации apache2
- `files/php` - для файлов конфигурации php
- `files/mariadb` - для файлов конфигурации mariadb
- `files/supervisor` - конфиг supervisord

```powershell
mkdir files -Force
mkdir files\apache2 -Force
mkdir files\php -Force
mkdir files\mariadb -Force
mkdir files\supervisor -Force
```

### 2) Извлечение конфигурационных файлов из контейнера
1. Собран базовый образ (Debian + Apache + PHP + MariaDB).
2. Запущен временный контейнер.
3. Конфигурационные файлы скопированы на компьютер командами:

```powershell
docker build -t apache2-php-mariadb .
```
```powershell
docker run -dit --name apache2-php-mariadb apache2-php-mariadb bash 
```
```powershell
docker cp apache2-php-mariadb:/etc/apache2/sites-available/000-default.conf files/apache2/

docker cp apache2-php-mariadb:/etc/apache2/apache2.conf files/apache2/

docker cp apache2-php-mariadb:/etc/php/8.4/apache2/php.ini files/php/

docker cp apache2-php-mariadb:/etc/mysql/mariadb.conf.d/50-server.cnf files/mariadb/
```

![](images/конфигурации1.png)
![](images/конфигурации2.png)

**Примечание:** в контейнере установлена версия PHP **8.4**, поэтому путь `/etc/php/8.2/apache2/php.ini` отсутствует.  
Конфигурационный файл PHP был скопирован из `/etc/php/8.4/apache2/php.ini`. Версию узнала через команду 

```powershell
docker exec -it apache2-php-mariadb bash -lc "ls /etc/php"
```

![](images/ошибкаверсии.png)
![](images/версия.png)

После копирования проверено наличие файлов в папке files/. Временный контейнер остановлен и удален

```powershell
dir files\apache2
dir files\php
dir files\mariadb
dir files\supervisor
```

![](images/проверкафайлов1.png)
![](images/проверкафайлов2.png)
```powershell
docker stop apache2-php-mariadb
docker rm apache2-php-mariadb
```

![](images/проверкаконфигурации.png)
![](images/проверкаконфигурации2.png)
![](images/удалениеконтейнера.png)

### 3) Настройка конфигурационных файлов

#### 3.1 Apache: `files/apache2/000-default.conf`

**Внесены изменения:**

- `#ServerName www.example.com` -> заменила на: ServerName localhost

- `ServerAdmin webmaster@localhost` ->  ServerAdmin nastea_kavarnali@mail.ru (поменяла на свой email)

- После строки `DocumentRoot /var/www/html` добавила `DirectoryIndex index.php index.html`

#### 3.2 Apache: `files/apache2/apache2.conf`

**В конец файла добавлено:**

- `ServerName localhost`

#### 3.3 PHP: `files/php/php.ini`

**Внесены изменения:**

- `;error_log = php_errors.log` -> заменила на: `error_log = /var/log/php_errors.log`

**Установлены параметры:**

- `memory_limit` = 128M

- `upload_max_filesize` = 128M

- `post_max_size` = 128M

- `max_execution_time` = 120

#### 3.4 MariaDB: `files/mariadb/50-server.cnf`

**Раскомментирован параметр логирования ошибок:**

`#log_error = /var/log/mysql/error.log` -> убрала #  `log_error = /var/log/mysql/error.log`

### 4) Создание конфигурации supervisord

Создан файл: `files/supervisor/supervisord.conf` со следующим содержимым:

```ini
[supervisord]
nodaemon=true
logfile=/dev/null
user=root

# apache2
[program:apache2]
command=/usr/sbin/apache2ctl -D FOREGROUND
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=root

# mariadb
[program:mariadb]
command=/usr/sbin/mariadbd --user=mysql
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=mysql
```

### 5) Создание итогового Dockerfile

Создан Dockerfile, который:

- Использует debian:latest

- Подключает тома:

  - /var/lib/mysql — данные БД

  - /var/log — логи
- Устанавливает пакеты: Apache, PHP (mod_php), MariaDB, supervisor

- Скачивает и распаковывает WordPress в /var/www/html/wordpress

- Копирует конфиги Apache/PHP/MariaDB и конфиг supervisor

- Создает директории /var/run/mysqld и /var/log/mysql и задает права

- Открывает порт 80

- Запускает supervisord

```dockerfile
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
```

### 6) Сборка образа и запуск контейнера

Собран образ:

```powershell
docker build -t apache2-php-mariadb .
```
![](images/Пересобробраз1.png)

Созданы тома:

```powershell
docker volume create mariadb_data
docker volume create logs_data
```

Запущен контейнер с пробросом порта 8000:

```powershell
docker run -d --name apache2-php-mariadb -p 8000:80 -v mariadb_data:/var/lib/mysql -v logs_data:/var/log apache2-php-mariadb
```

Проверка статуса:

```powershell
docker ps
docker logs apache2-php-mariadb
```
![](images/Пересобробраз2.png)
![](images/Пересобобраз3.png)

### 7) Создание базы данных и пользователя

Подключение к MariaDB внутри контейнера:

```powershell
docker exec -it apache2-php-mariadb mysql
```

Создание базы данных и пользователя:

```sql
CREATE DATABASE wordpress;
CREATE USER 'wordpress'@'localhost' IDENTIFIED BY 'wordpress';
GRANT ALL PRIVILEGES ON wordpress.* TO 'wordpress'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

![](images/бд.png)

### 8) Установка WordPress через браузер

Открыт сайт:

`http://localhost:8000/wordpress/`

Введены параметры подключения к базе:

- Имя базы данных : wordpress

- Имя пользователя : wordpress

- Пароль : wordpress

- Сервер базы данных : localhost

- Префикс таблиц : wp_

![](images/сайт1.png)
![](images/сайт2.png)
![](images/сайт3.png)

### 9) Сохранение wp-config.php и пересборка образа

После настройки подключения WordPress к базе данных файл `wp-config.php` был скопирован из контейнера на компьютер:

```powershell
docker cp apache2-php-mariadb:/var/www/html/wordpress/wp-config.php files/wp-config.php
```

![](images/wp-config.php.png)
![](images/wp-config.php2.png)

В Dockerfile добавлена строка:

```dockerfile
COPY files/wp-config.php /var/www/html/wordpress/wp-config.php
```

Далее образ пересобран и контейнер перезапущен:

```powershell
docker build -t apache2-php-mariadb .
docker rm -f apache2-php-mariadb
docker run -d --name apache2-php-mariadb -p 8000:80 -v mariadb_data:/var/lib/mysql -v logs_data:/var/log apache2-php-mariadb
```

Проверка запуска:

```powershell
docker ps
```

Проверка работоспособности сайта:
`http://localhost:8000/wordpress/`

## Ответы на вопросы

### 1) Какие файлы конфигурации были изменены?

- `files/apache2/000-default.conf`
- `files/apache2/apache2.conf`
- `files/php/php.ini`
- `files/mariadb/50-server.cnf`
- `files/supervisor/supervisord.conf`
- `files/wp-config.php`

### 2) За что отвечает инструкция `DirectoryIndex` в файле конфигурации `apache2`?

`DirectoryIndex` указывает, какой файл `Apache` открывает первым по умолчанию в папке (например, сначала `index.php`, потом `index.html`).

### 3) Зачем нужен файл wp-config.php?

`wp-config.php` содержит основные настройки WordPress, включая параметры подключения к базе данных и префикс таблиц. Без него WordPress не сможет подключиться к MariaDB и работать

### 4) За что отвечает параметр post_max_size в файле конфигурации php?

`post_max_size` ограничивает максимальный размер данных, отправляемых в POST-запросе (включая загрузку файлов). Если значение меньше нужного, загрузка файлов и отправка форм могут не работать

### 5) Укажите, на ваш взгляд, какие недостатки есть в созданном образе контейнера?

- Обычно делают отдельно: один контейнер для сайта, другой для базы. Так проще управлять и чинить
- Если нужно поменять — приходится снова править файлы и пересобирать контейнер.
- Используется `debian:latest` — версия со временем обновляется, поэтому при новой сборке результат может отличаться.
- Если вдруг нет интернета или сайт WordPress не открывается, образ не соберётся
- Иногда нужные папки для логов надо создавать вручную, иначе база может не запуститься

## Вывод

В ходе работы подготовлен Docker-образ с Apache + PHP (mod_php) + MariaDB и установлен WordPress. Настроены конфигурационные файлы Apache, PHP и MariaDB, подключены тома для хранения данных базы и логов, контейнер запущен с доступом через localhost:8000. Работоспособность сайта WordPress подтверждена в браузере

## Библиография

1. Debian Official Image — Docker Hub  
   [https://hub.docker.com/_/debian](https://hub.docker.com/_/debian)
2.  Apache mod_dir — DirectoryIndex (документация Apache)  
   [https://httpd.apache.org/docs/current/mod/mod_dir.html](https://httpd.apache.org/docs/current/mod/mod_dir.html)
   5. PHP Manual — post_max_size / upload_max_filesize  
   [https://www.php.net/manual/en/features.file-upload.common-pitfalls.php](https://www.php.net/manual/en/features.file-upload.common-pitfalls.php)
3. MariaDB — Error Log (документация)  
   [https://mariadb.com/docs/server/server-management/server-monitoring-logs/error-log](https://mariadb.com/docs/server/server-management/server-monitoring-logs/error-log)
4. WordPress — установка (официальная документация)  
   [https://developer.wordpress.org/advanced-administration/before-install/howto-install/](https://developer.wordpress.org/advanced-administration/before-install/howto-install/)
5. WordPress — wp-config.php (официальная документация)  
   [https://developer.wordpress.org/advanced-administration/wordpress/wp-config/](https://developer.wordpress.org/advanced-administration/wordpress/wp-config/)
6. Supervisor — configuration file (supervisord.conf)  
   [https://supervisord.org/configuration.html](https://supervisord.org/configuration.html)
7. ChatGPT  
   [https://chatgpt.com/](https://chatgpt.com/)