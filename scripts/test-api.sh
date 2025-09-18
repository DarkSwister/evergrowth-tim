#!/bin/bash
set -e

API_BASE="http://localhost"
EMAIL="admin@example.com"
PASSWORD="password"

TIMESTAMP=$(date +%s)
UNIQUE_EMAIL="alice+${TIMESTAMP}@acme.com"

echo "🧪 Testing Evergrowth Contacts API..."

# Test 1: Login and get JWT token
echo "1️⃣ Testing login..."
LOGIN_RESPONSE=$(curl -s -X POST "$API_BASE/api/login_check" \
  -H "Content-Type: application/json" \
  -d "{\"username\":\"$EMAIL\",\"password\":\"$PASSWORD\"}")

TOKEN=$(echo $LOGIN_RESPONSE | grep -o '"token":"[^"]*' | cut -d'"' -f4)

if [ -z "$TOKEN" ]; then
    echo "❌ Login failed"
    echo "Response: $LOGIN_RESPONSE"
    exit 1
fi

echo "✅ Login successful"

# Test 2: Import contact
echo "2️⃣ Testing contact import..."
IMPORT_RESPONSE=$(curl -s -X POST "$API_BASE/api/import-contact" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"firstName\": \"Alice\",
    \"lastName\": \"Johnson\",
    \"emailAddress\": \"$UNIQUE_EMAIL\",
    \"companyInfo\": {
      \"name\": \"Acme Inc.\",
      \"department\": \"Sales\"
    },
    \"toneOfVoice\": \"friendly\"
  }")

CONTACT_ID=$(echo $IMPORT_RESPONSE | grep -o '"id":[0-9]*' | cut -d':' -f2)

if [ -z "$CONTACT_ID" ]; then
    echo "❌ Contact import failed"
    echo "Response: $IMPORT_RESPONSE"
    exit 1
fi

echo "✅ Contact imported (ID: $CONTACT_ID)"

# Test 3: List contacts
echo "3️⃣ Testing contact list..."
LIST_RESPONSE=$(curl -s -X GET "$API_BASE/api/contacts" \
  -H "Authorization: Bearer $TOKEN")

if [[ $LIST_RESPONSE == *"member"* ]]; then
    echo "✅ Contact list retrieved"
else
    echo "❌ Contact list failed"
    echo "Response: $LIST_RESPONSE"
    exit 1
fi

echo ""
echo "🎉 All tests passed!"
echo ""
echo "📧 Check MailHog at http://localhost:8025 for emails"
echo "📖 API Documentation at http://localhost/api/docs"
