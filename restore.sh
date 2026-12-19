#!/bin/bash

# Restore script for Student Attendance Management System

# Check if backup file is provided
if [ $# -eq 0 ]; then
    echo "Usage: $0 <backup_file>"
    echo "Example: $0 backups/attendance_system_backup_20251202_120000.sql"
    exit 1
fi

BACKUP_FILE=$1
DB_NAME="attendance_system"

# Check if backup file exists
if [ ! -f "$BACKUP_FILE" ]; then
    echo "Backup file not found: $BACKUP_FILE"
    exit 1
fi

# Check if running in Docker environment
if [ -f /.dockerenv ]; then
    # Running inside Docker container
    echo "Restoring backup inside Docker container..."
    mysql -u root -p password $DB_NAME < $BACKUP_FILE
else
    # Running on host system
    echo "Restoring backup on host system..."
    # Check if Docker containers are running
    if docker-compose ps | grep -q "db.*Up"; then
        # Database is running in Docker
        docker-compose exec -T db mysql -u root -p password $DB_NAME < $BACKUP_FILE
    else
        # Database is running locally
        echo "Please ensure the database is running before restoring a backup."
        exit 1
    fi
fi

# Check if restore was successful
if [ $? -eq 0 ]; then
    echo "Backup restored successfully from: $BACKUP_FILE"
else
    echo "Restore failed!"
    exit 1
fi