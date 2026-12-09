FROM mcr.microsoft.com/devcontainers/php:8.5

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libicu-dev \
    && docker-php-ext-install pdo_pgsql intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*
