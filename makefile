.PHONY: setup start stop restart clean test logs api-test

# One-click setup
setup:
	@echo "🚀 Setting up Evergrowth Contacts API..."
	cp .env.example .env || echo ".env already exists"
	chmod +x scripts/*.sh || echo "No scripts to make executable"
	docker-compose up -d --build
	@echo "✅ Setup complete! Waiting for services..."
	sleep 20
	@echo "🧪 Running API tests..."
	make api-test
	@echo ""
	@echo "🎉 SUCCESS! Your API is ready at:"
	@echo "   API: http://localhost/api"
	@echo "   Docs: http://localhost/api/docs"
	@echo "   MailHog: http://localhost:8025"
	@echo ""
	@echo "📝 Test credentials:"
	@echo "   Email: admin@example.com"
	@echo "   Password: password"

start:
	docker-compose up -d

stop:
	docker-compose down

restart:
	docker-compose restart

clean:
	docker-compose down -v
	docker system prune -f

logs:
	docker-compose logs -f

# Use bash to run script (avoids permission issues)
api-test:
	@echo "🧪 Testing API endpoints..."
	bash scripts/test-api.sh

test-openai:
	docker-compose exec app php bin/console app:test-openai

shell:
	docker-compose exec app bash
