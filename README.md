## Quick Start

### 📋 Requirements

- **Docker & Docker Compose** (only requirement)
- **Make** (available on most systems)
- **OpenAI API Key** (optional - has fallback)

---

## 🎮 Quick Start Guide

1. Clone Repository
```aiignore
git clone git@github.com:DarkSwister/evergrowth-tim.git evergrowth-contacts-api
cd evergrowth-contacts-api
```

## ⚙️ Configuration

### Set Your OpenAI API Key (Optional)
Edit .env and provide your real OpenAI API key:
```OPENAI_API_KEY=sk-your-real-key-here```

### 1. Setup (One Command)
Mostly everything is automated with this command if you have installed MAKE in your system

```make setup```

### 2. Get Your JWT Token
JWT keys are automatically generated during make setup.

Obtain access token by logging in:

```
curl -X POST http://localhost/api/login_check
-H "Content-Type: application/json"
-d '{"username": "admin@example.com", "password": "password"}'
```

The response includes:
```
{"token":"YOUR_JWT_TOKEN"}
```
Use this token in Authorization headers:
```aiignore
Authorization: Bearer YOUR_JWT_TOKEN
```

### 3. Database & Migrations
Database created and migrations run automatically via make setup.

To generate new migration (during development):
```
docker-compose exec app php bin/console make:migration
```
To run migrations manually:

```
docker-compose exec app php bin/console doctrine:migrations:migrate
```

### 4. Running the Worker
The async worker processes email generation messages:

### 5. Example API Requests
To import contact
```aiignore
curl -X POST http://localhost/api/import-contact \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "firstName": "Alice",
    "lastName": "Johnson",
    "emailAddress": "alice@acme.com",
    "companyInfo": {
      "name": "Acme Inc.",
      "department": "Sales"
    },
    "toneOfVoice": "friendly"
  }'
```
### 6. Access MailHog UI (Email Testing)
Open your browser to:

http://localhost:8025

### 7. How to Obtain Your OpenAI API Key

1. Go to [OpenAI’s API dashboard](https://platform.openai.com/signup) and log in or sign up.
2. Click your profile icon in the top right, then select **API Keys**.
3. Click **Create new secret key**.
4. Copy the generated key. Note: You’ll only see it once—save it securely!

**Example format for your `.env` file:**
```
OPENAI_API_KEY=sk-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```
Paste your key into `.env` and restart your containers with:
```
make restart
```

## API Testing with Postman

A ready-to-use Postman collection is included:

**File:**  
`Evergrowth-Sales-Intelligence-API.postman_collection.json`

You can import this collection directly into Postman.

The collection is named **Evergrowth Sales Intelligence API**.

It contains all main requests: login, contact import, list, get, and more.  

This makes manual testing and exploring the API extremely quick for any evaluator.

### How to Import

1. Open Postman.
2. Click **Import**.
3. Select `Evergrowth-Sales-Intelligence-API.postman_collection.json`.
4. All endpoints will appear in your Postman workspace, ready for use.
