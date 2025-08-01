FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    sudo \
    libsqlite3-dev \
    mariadb-client \
    libsodium-dev \
    libc-client-dev \
    libkrb5-dev \
    libzip-dev \
    libpq-dev \
    nano \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install \
    sockets \
    sodium \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    soap \
    zip && \
    docker-php-ext-configure imap --with-kerberos --with-imap-ssl && \
    docker-php-ext-install imap

RUN docker-php-ext-install mysqli pdo_mysql

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN apt-get update && apt-get install -y nodejs
RUN apt-get update && apt-get install -y npm

