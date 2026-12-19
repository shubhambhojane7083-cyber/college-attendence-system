#!/bin/bash

# Backup script for Student Attendance Management System

# Set variables
BACKUP_DIR="./backups"
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="attendance_system_backup_$DATE.sql"
DB_NAME="attendance_system"

# Create backup directory if it doesn't exist
mkdir -p $BACKUP_DIR

# Check if running in Docker environment
if [ -f /.dockerenv ]; then
    # Running inside Docker container
    echo "Creating backup inside Docker container..."
    mysqldump -u root -p password $DB_NAME > $BACKUP_DIR/$BACKUP_FILE
else
    # Running on host system
    echo "Creating backup on host system..."
    # Check if Docker containers are running
    if docker-compose ps | grep -q "db.*Up"; then
        # Database is running in Docker
        docker-compose exec db mysqldump -u root -p password $DB_NAME > $BACKUP_DIR/$BACKUP_FILE
    else
        # Database is running locally
        echo "Please ensure the database is running before creating a backup."
        exit 1
    fi
fi

# Check if backup was successful
if [ $? -eq 0 ]; then
    echo "Backup created successfully: $BACKUP_DIR/$BACKUP_FILE"
else
    echo "Backup failed!"
    exit 1
fi