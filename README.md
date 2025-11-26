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

### Tela inicial
![tela inicial do cadastro de categorias](images/tela_inicial.png)

### Tela do cadastro de categorias
![tela de cadastro de categorias](images/cadastro_categoria.png)

### Exibição de categorias cadastradas
![exibição de categorias cadastradas](images/exibicao_categorias_cadastradas.png)

### Tela de edição de categorias
![tela de edição de categorias](images/editar_categoria.png)

### Exibição de categorias após exclusão
![exibiçao de categorias após exclusão](images/categorias_apos_excluir.png)