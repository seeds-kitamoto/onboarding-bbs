FROM php:8.1.11-apache

# 必要なツールのインストール
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    && rm -rf /var/lib/apt/lists/*

# Composerのインストール
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# PHP拡張機能のインストール
RUN docker-php-ext-install -j$(nproc) mysqli pdo_mysql
