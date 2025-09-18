## Quick Start

### 📋 Requirements

- **Docker & Docker Compose** (only requirement)
- **Make** (available on most systems)
- **OpenAI API Key** (optional - has fallback)

---

## 🎮 Quick Start Guide

## ⚙️ Configuration

### Set Your OpenAI API Key (Optional)
Edit .env file
```OPENAI_API_KEY=sk-your-real-key-here```

Restart to apply changes

```make restart```
### 1. Setup (One Command)

```make setup```

### 2. Get Your JWT Token

curl -X POST http://localhost/auth/login
-H "Content-Type: application/json"
-d '{"email": "admin@example.com", "password": "password"}'

### 3. Import a Contact
