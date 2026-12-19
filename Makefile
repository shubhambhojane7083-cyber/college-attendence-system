# Makefile for Student Attendance Management System

# Variables
PROJECT_NAME = student-attendance-system
DOCKER_COMPOSE = docker-compose.yml

# Default target
.PHONY: help
help:
	@echo "Available targets:"
	@echo "  install     - Run the installation script"
	@echo "  start       - Start the application with Docker"
	@echo "  stop        - Stop the application"
	@echo "  restart     - Restart the application"
	@echo "  logs        - View application logs"
	@echo "  clean       - Remove all containers and volumes"
	@echo "  backup      - Create a database backup"
	@echo "  restore     - Restore database from backup"
	@echo "  test        - Run tests (if any)"
	@echo "  help        - Show this help message"

# Install the application
.PHONY: install
install:
	@echo "Running installation script..."
	php install.php

# Start the application
.PHONY: start
start:
	@echo "Starting $(PROJECT_NAME)..."
	docker-compose up -d

# Stop the application
.PHONY: stop
stop:
	@echo "Stopping $(PROJECT_NAME)..."
	docker-compose down

# Restart the application
.PHONY: restart
restart: stop start

# View logs
.PHONY: logs
logs:
	@echo "Viewing application logs..."
	docker-compose logs -f

# Clean up containers and volumes
.PHONY: clean
clean:
	@echo "Cleaning up containers and volumes..."
	docker-compose down -v --remove-orphans

# Create database backup
.PHONY: backup
backup:
	@echo "Creating database backup..."
	docker-compose exec db mysqldump -u root -p password attendance_system > backup.sql

# Restore database from backup
.PHONY: restore
restore:
	@echo "Restoring database from backup..."
	docker-compose exec -T db mysql -u root -p password attendance_system < backup.sql

# Run tests (placeholder)
.PHONY: test
test:
	@echo "Running tests..."
	@echo "No tests configured yet."

# Print project information
.PHONY: info
info:
	@echo "$(PROJECT_NAME) Makefile"
	@echo "========================"
	@echo "Project: $(PROJECT_NAME)"
	@echo "Docker Compose file: $(DOCKER_COMPOSE)"