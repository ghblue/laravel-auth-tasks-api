# Laravel Auth Tasks API

API REST desenvolvida em PHP Laravel com autenticação por token usando Laravel Sanctum.

O projeto permite cadastro de usuários, login, logout e gerenciamento de tarefas. Cada usuário autenticado pode criar, listar, visualizar, atualizar e deletar apenas as suas próprias tarefas.

## Tecnologias utilizadas

- PHP
- Laravel
- Laravel Sanctum
- SQLite
- Composer
- Git

## Funcionalidades

- Cadastro de usuário
- Login com geração de token
- Logout com invalidação do token atual
- Rota para visualizar usuário autenticado
- CRUD de tarefas
- Proteção de rotas com `auth:sanctum`
- Relacionamento entre usuários e tarefas
- Validação de dados nas requisições
- Respostas em JSON

## Requisitos

Antes de rodar o projeto, é necessário ter instalado:

- PHP
- Composer
- SQLite
- Git

## Como rodar o projeto

Clone o repositório:

```bash
git clone URL_DO_REPOSITORIO
```

Entre na pasta do projeto:

```bash
cd laravel-auth-tasks-api
```

Instale as dependências:

```bash
composer install
```

Crie o arquivo `.env`:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure o banco SQLite:

```bash
touch database/database.sqlite
```

No arquivo `.env`, configure:

```env
DB_CONNECTION=sqlite
```

Rode as migrations:

```bash
php artisan migrate
```

Inicie o servidor:

```bash
php artisan serve
```

A API ficará disponível em:

```txt
http://127.0.0.1:8000
```

## Rotas da API

### Autenticação

| Método | Rota            | Descrição               | Protegida |
| ------ | --------------- | ----------------------- | --------- |
| POST   | `/api/register` | Cadastrar usuário       | Não       |
| POST   | `/api/login`    | Fazer login             | Não       |
| POST   | `/api/logout`   | Fazer logout            | Sim       |
| GET    | `/api/user`     | Ver usuário autenticado | Sim       |

### Tarefas

| Método    | Rota                | Descrição                    | Protegida |
| --------- | ------------------- | ---------------------------- | --------- |
| GET       | `/api/tasks`        | Listar tarefas do usuário    | Sim       |
| POST      | `/api/tasks`        | Criar tarefa                 | Sim       |
| GET       | `/api/tasks/{task}` | Visualizar tarefa específica | Sim       |
| PUT/PATCH | `/api/tasks/{task}` | Atualizar tarefa             | Sim       |
| DELETE    | `/api/tasks/{task}` | Deletar tarefa               | Sim       |

## Exemplos de uso

### Cadastro

```bash
curl -X POST http://127.0.0.1:8000/api/register \
-H "Accept: application/json" \
-H "Content-Type: application/json" \
-d '{
  "name": "Gabriel",
  "email": "gabriel@test.com",
  "password": "12345678",
  "password_confirmation": "12345678"
}'
```

### Login

```bash
curl -X POST http://127.0.0.1:8000/api/login \
-H "Accept: application/json" \
-H "Content-Type: application/json" \
-d '{
  "email": "gabriel@test.com",
  "password": "12345678"
}'
```

A resposta do login retorna um token. Esse token deve ser usado nas rotas protegidas:

```txt
Authorization: Bearer SEU_TOKEN_AQUI
```

### Visualizar usuário autenticado

```bash
curl -X GET http://127.0.0.1:8000/api/user \
-H "Accept: application/json" \
-H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### Criar tarefa

```bash
curl -X POST http://127.0.0.1:8000/api/tasks \
-H "Accept: application/json" \
-H "Content-Type: application/json" \
-H "Authorization: Bearer SEU_TOKEN_AQUI" \
-d '{
  "title": "Estudar Laravel",
  "description": "Praticar API, autenticação e CRUD"
}'
```

### Listar tarefas

```bash
curl -X GET http://127.0.0.1:8000/api/tasks \
-H "Accept: application/json" \
-H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### Atualizar tarefa

```bash
curl -X PUT http://127.0.0.1:8000/api/tasks/1 \
-H "Accept: application/json" \
-H "Content-Type: application/json" \
-H "Authorization: Bearer SEU_TOKEN_AQUI" \
-d '{
  "title": "Estudar Laravel Sanctum",
  "completed": true
}'
```

### Deletar tarefa

```bash
curl -X DELETE http://127.0.0.1:8000/api/tasks/1 \
-H "Accept: application/json" \
-H "Authorization: Bearer SEU_TOKEN_AQUI"
```

## Estrutura principal do projeto

```txt
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php
│       └── TaskController.php
├── Models/
│   ├── User.php
│   └── Task.php

database/
└── migrations/
    └── create_tasks_table.php

routes/
└── api.php
```

## Principais conceitos aplicados

### Migration

As migrations foram usadas para criar a estrutura das tabelas no banco de dados.

A tabela `tasks` possui os campos:

- `id`
- `user_id`
- `title`
- `description`
- `completed`
- `created_at`
- `updated_at`

### Model

Os models representam as entidades principais do sistema:

- `User`
- `Task`

O relacionamento usado foi:

```php
User hasMany Task
Task belongsTo User
```

Ou seja, um usuário pode ter várias tarefas, e cada tarefa pertence a um usuário.

### Controller

Os controllers organizam a lógica da aplicação:

- `AuthController`: cadastro, login, logout e usuário autenticado.
- `TaskController`: CRUD de tarefas.

### Autenticação

A autenticação foi feita com Laravel Sanctum.

Após o login, a API gera um token. Esse token deve ser enviado no header `Authorization` para acessar rotas protegidas.

Exemplo:

```txt
Authorization: Bearer SEU_TOKEN_AQUI
```

### Segurança das tarefas

Cada tarefa possui um `user_id`.

Antes de visualizar, atualizar ou deletar uma tarefa, a API verifica se a tarefa pertence ao usuário autenticado.

Assim, um usuário não consegue acessar tarefas de outro usuário.
