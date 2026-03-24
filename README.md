# MensalPay

Sistema web para gerenciamento de mensalidades e cobranças, construído com Laravel (API) e Vue 3 (SPA).

## Tecnologias

- PHP 8.2+
- Laravel 12
- Laravel Sanctum (autenticação)
- Spatie Laravel Permission (papéis e permissões)
- Laravel Telescope
- Vue 3 + Vue Router + Pinia
- Vite + Tailwind CSS

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js 20+ e npm
- Banco de dados compatível com Laravel (MySQL/MariaDB recomendado)

## Instalação

1. Clone o repositório e acesse a pasta do projeto.
2. Instale dependências PHP:

```bash
composer install
```

3. Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

4. Configure as variáveis do `.env` (principalmente banco e APP_URL).
5. Gere a chave da aplicação:

```bash
php artisan key:generate
```

6. Execute as migrations e seeders (se necessário):

```bash
php artisan migrate
php artisan db:seed
```

7. Instale dependências front-end:

```bash
npm install
```

## Executando em desenvolvimento

Forma recomendada (sube API, fila, logs e Vite juntos):

```bash
composer run dev
```

Alternativa manual:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

## Build para produção

```bash
npm run build
```

## Testes

```bash
composer test
```

ou

```bash
php artisan test
```

## Arquitetura

O projeto segue uma organização em camadas:

- `app/Http/Controllers`: entrada HTTP (API)
- `app/Services`: regras de negócio
- `app/Repositories`: acesso a dados
- `app/Models`: entidades Eloquent

Também utiliza helpers em `app/Support/helpers.php` e enumerações em `app/Enum`.

## Módulos principais

- Autenticação (`/api/login`, `/api/logout`, `/api/user`)
- Parceiros (`/api/partners`)
- Cobranças (`/api/charges`)
- Configurações (`/api/settings`)
- Usuários e papéis (`/api/users`, `/api/roles`)

As rotas protegidas usam `auth:sanctum`.

## Rotas

- API: `routes/api.php`
- Front-end SPA (fallback): `routes/web.php`

## Comandos úteis

```bash
php artisan migrate:fresh --seed
php artisan config:clear
php artisan route:list
php artisan telescope:install
```

## Observações

- O front-end roda como SPA com fallback para a view `vue-app`.
- Verifique permissões de escrita nas pastas `storage` e `bootstrap/cache` em ambiente Linux.

## Licença

Este projeto é privado (uso interno). Defina a licença conforme a política do time.
