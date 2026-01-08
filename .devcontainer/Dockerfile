FROM mcr.microsoft.com/devcontainers/php:8.2

# Exemplos de pacotes extras
RUN apt-get update && \
    apt-get install -y git unzip && \
    rm -rf /var/lib/apt/lists/*

# Diretório de trabalho
# RUN git config --global --add safe.directory /var/www/html
WORKDIR /var/www/html
RUN mkdir -p public
