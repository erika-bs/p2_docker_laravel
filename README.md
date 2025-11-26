# Trabalho P2 – Laravel + Docker + MySQL

## Como rodar o projeto

### 1. Buildar as imagens
```bash
docker-compose build
```

### 2. Instalar as dependências do Laravel
```bash
docker compose run --rm app composer install
```
### 3. Subir os containers
```bash
docker-compose up
```
### 4. Rodar as migrations
```bash
docker compose exec app php artisan migrate
```

### A aplicação estará rodando em:
http://localhost:8000

