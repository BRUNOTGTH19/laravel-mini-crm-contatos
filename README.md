# Mini CRM de Contatos

API REST para gerenciamento de contatos com processamento assíncrono de score e transmissão em tempo real via WebSockets.

Construída com **Laravel 13**, seguindo os princípios de **DDD (Domain-Driven Design)**, **Clean Architecture** e **TDD**.

---

## Arquitetura
app/
├── Application/          # Casos de Uso e DTOs
│   └── Contacts/
│       ├── DTOs/
│       ├── Exceptions/
│       └── UseCases/
├── Domain/               # Regras de negócio puras (agnósticas ao framework)
│   └── Contacts/
│       ├── Entities/
│       ├── Events/
│       ├── Repositories/
│       ├── Services/
│       │   └── Strategies/
│       └── ValueObjects/
└── Infrastructure/       # Implementações concretas (Laravel)
└── Contacts/
├── Events/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Jobs/
├── Listeners/
├── Models/
├── Observers/
└── Repositories/

---

## Requisitos

- PHP 8.2+
- Composer
- MySQL
- Redis

---

## Instalação

### 1. Clone o repositório

```bash
git clone <url-do-repositorio>
cd mini-crm
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Edite o `.env` com suas credenciais:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mini_crm
DB_USERNAME=root
DB_PASSWORD=

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

QUEUE_CONNECTION=redis
BROADCAST_CONNECTION=reverb
CACHE_STORE=redis

REVERB_APP_ID=123456
REVERB_APP_KEY=reverb-key
REVERB_APP_SECRET=reverb-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

### 4. Rode as migrations

```bash
php artisan migrate
```

---

## Subindo o ambiente

Abra **4 terminais** e rode cada comando em um:

**Terminal 1 — Servidor HTTP:**
```bash
php artisan serve
```

**Terminal 2 — WebSocket (Reverb):**
```bash
php artisan reverb:start
```

**Terminal 3 — Fila (Queue Worker):**
```bash
php artisan queue:work redis --tries=3
```

---

## Endpoints

| Método | Rota | Descrição |
|--------|------|-----------|
| `GET` | `/api/contacts` | Listar contatos (paginado) |
| `POST` | `/api/contacts` | Criar contato |
| `GET` | `/api/contacts/{id}` | Exibir contato |
| `PUT` | `/api/contacts/{id}` | Atualizar contato |
| `DELETE` | `/api/contacts/{id}` | Excluir contato (soft delete) |
| `POST` | `/api/contacts/{id}/process-score` | Disparar processamento de score |

### Exemplo — Criar contato

```bash
curl -X POST http://localhost:8000/api/contacts \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name": "Bruno Silva", "email": "bruno@empresa.com.br", "phone": "(11) 98765-4321"}'
```

### Exemplo — Disparar score

```bash
curl -X POST http://localhost:8000/api/contacts/1/process-score \
  -H "Accept: application/json"
```

---

## Fluxo de Processamento de Score

1. `POST /api/contacts/{id}/process-score` enfileira o job
2. O Job muda o status para `processing`
3. O score é calculado pelas seguintes regras (Strategy Pattern):
   - **+20** — e-mail com domínio corporativo (não gmail, hotmail, yahoo)
   - **+10** — e-mail terminado em `.br`
   - **+10** — nome completo (mais de uma palavra)
   - **+20** — telefone com DDD de SP (11–19)
   - **+10** — telefone com DDD de outros estados
4. Status atualizado para `active` (ou `failed` em caso de erro)
5. Evento `ContactScoreProcessed` disparado
6. Listener grava em `storage/logs/contact.log`
7. Broadcast via Reverb no canal `contacts.{id}`

---

## WebSocket — Teste em tempo real

Abra no navegador:
http://localhost:8000/websocket-test.html

1. Insira o ID do contato
2. Clique em **Conectar**
3. Dispare o `process-score` via API
4. O evento `ContactScoreUpdated` chegará em tempo real

---

## Rodando os testes

```bash
php artisan test
```

Apenas testes de unidade:

```bash
php artisan test --testsuite=Unit
```

Apenas testes de integração:

```bash
php artisan test --testsuite=Feature
```

---

## Logs

- **Laravel:** `storage/logs/laravel.log`
- **Score processado:** `storage/logs/contact.log`
