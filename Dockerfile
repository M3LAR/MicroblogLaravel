# syntax=docker/dockerfile:1.7

FROM php:8.4-fpm

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

ARG VERSION=dev
ARG REVISION=unknown

LABEL org.opencontainers.image.title="Microblog Laravel PHP-FPM" \
      org.opencontainers.image.description="Runtime PHP-FPM de la aplicacion Microblog Laravel" \
      org.opencontainers.image.version="${VERSION}" \
      org.opencontainers.image.revision="${REVISION}"

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libonig-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring intl bcmath opcache pcntl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /srv/apps/microblog-laravel/current

EXPOSE 9001
