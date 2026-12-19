# Student Attendance Management System

A comprehensive web application for managing student attendance with role-based access for Admin, Teacher, and Student users.

## 🎯 Features

### User Roles
- **Admin**: Full system control
- **Teacher**: Attendance marking and reporting
- **Student**: Personal attendance viewing

### Authentication System
- Secure login for all user roles
- Password encryption
- Forgot password functionality
- Role-based dashboard redirection

### Dashboards

#### Admin Dashboard
- Add/Edit/Delete Teachers
- Add/Edit/Delete Students
- Create Classes & Subjects
- Assign teachers to subjects
- View Overall Attendance Reports
- Monthly & Daily attendance insights

#### Teacher Dashboard
- Mark attendance (Present/Absent)
- View past attendance history
- Download attendance reports (Excel/PDF)
- Notifications for incomplete attendance

#### Student Dashboard
- View personal attendance report
- See total % attendance per subject
- Get alerts if attendance is low

### Attendance Features
- Date-wise attendance marking
- Auto disable for future dates
- Bulk marking option
- Attendance filters (By date/month/class/subject)
- Export data to Excel & PDF

### UI/UX
- Modern & Responsive Design
- Sidebar Menu + Header Profile section
- Interactive charts using Chart.js
- Attractive cards displaying statistics
- Clean and professional color theme (Blue & White)

## 🗄 Database Structure

### Tables
- `admins` - Admin user information
- `teachers` - Teacher information
- `students` - Student information
- `classes` - Class information
- `subjects` - Subject information
- `attendance` - Attendance records (date, status, teacher_id, student_id, subject_id)

## 🚀 Extra Features
- Dark Mode Toggle
- Search Filters
- Profile Update Page
- Admin can reset passwords
- Session handling & security

## 📁 Project Structure
```
student-attendance-system/
├── frontend/
│   ├── index.html              # Homepage
│   ├── login.html              # Login page
│   ├── forgot_password.html    # Forgot password page
│   ├── reset_password.html     # Reset password page
│   ├── admin_dashboard.html    # Admin dashboard
│   ├── teacher_dashboard.html  # Teacher dashboard
│   ├── student_dashboard.html  # Student dashboard
│   ├── teachers_management.html # Teachers management
│   ├── students_management.html # Students management
│   ├── classes_subjects.html   # Classes & subjects management
│   ├── mark_attendance.html    # Attendance marking page
│   ├── reports.html            # Reports page
│   ├── profile.html            # Profile page
│   ├── about.html              # About page
│   ├── contact.html            # Contact page
│   ├── help.html               # Help page
│   ├── 404.html                # 404 error page
│   ├── css/
│   │   ├── styles.css          # Main stylesheet
│   │   └── dark-theme.css      # Dark theme stylesheet
│   └── js/
│       ├── main.js             # Main JavaScript file
│       ├── attendance.js       # Attendance functionality
│       ├── reports.js          # Reports functionality
│       ├── student_report.js   # Student report functionality
│       ├── profile.js          # Profile functionality
│       └── charts.js           # Chart functionality
├── backend/
│   ├── db_connect.php          # Database connection
│   ├── login_process.php       # Login processing
│   ├── logout.php              # Logout functionality
│   ├── session_check.php       # Session checking
│   ├── get_attendance.php      # Get attendance data
│   ├── save_attendance.php     # Save attendance data
│   ├── student_report.php      # Student report data
│   ├── admin_report.php        # Admin report data
│   ├── export_report.php       # Export reports
│   ├── update_profile.php      # Update profile
│   ├── forgot_password.php     # Forgot password processing
│   ├── reset_password.php      # Reset password processing
│   └── contact.php             # Contact form processing
└── database/
    └── attendance_system.sql   # Database schema
```

## 🛠 Setup Instructions

### Server Requirements

- Apache web server with mod_rewrite enabled
- PHP 7.0 or higher
- MySQL 5.0 or higher
- URL rewriting support

### Prerequisites
- Web server (Apache, Nginx, etc.)
- PHP 7.0 or higher
- MySQL 5.0 or higher

### Optional (for containerized deployment)
- Docker
- Docker Compose

### Environment Variables

The application uses environment variables for configuration. Copy `.env.example` to `.env` and update the values as needed.

### Installation Steps

You can either use the automated installation script or manually set up the system:

#### Option 1: Automated Installation (Recommended)

1. **Run the Installation Script**
   - Open your terminal/command prompt
   - Navigate to the project directory
   - Run: `php install.php`
   - Follow the prompts to configure your database

#### Option 2: Manual Installation

1. **Clone or Download the Project**
   ```
   git clone <repository-url>
   ```
   Or download the ZIP file and extract it to your web server directory.

2. **Database Setup**
   - Open PHPMyAdmin or your preferred MySQL client
   - Create a new database named `attendance_system`
   - Import the `database/attendance_system.sql` file into your newly created database

3. **Configure Database Connection**
   - Copy `.env.example` to `.env`
   - Update the database credentials in `.env`:
   ```env
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=
   DB_NAME=attendance_system
   ```
   - Alternatively, open `backend/db_connect.php` and update the database credentials:
   ```php
   $servername = "localhost";  // Your server name
   $username = "root";         // Your database username
   $password = "";             // Your database password
   $dbname = "attendance_system"; // Your database name
   ```

4. **Deploy Files**
   - Place the `frontend` folder contents in your web server's root directory
   - Place the `backend` folder in your web server's root directory
   - Ensure the `database` folder is not accessible publicly for security

5. **Access the Application**
   - Open your web browser
   - Navigate to `http://localhost/student-attendance-system/`
   - Use the following default credentials:
     - Admin: username: `admin`, password: `password`
     - Teacher: username: `T001`, password: `password`
     - Student: username: `S001`, password: `password`

### Docker Deployment (Alternative)

1. **Build and Run with Docker Compose**
   ```bash
   docker-compose up -d
   ```

2. **Access the Application**
   - Open your web browser
   - Navigate to `http://localhost:8080/`
   - Use the same default credentials as above

3. **Stop the Application**
   ```bash
   docker-compose down
   ```

### Using Makefile (Recommended for Docker)

For easier management, you can use the provided Makefile:

```bash
# Start the application
make start

# Stop the application
make stop

# View logs
make logs

# Restart the application
make restart

# Clean up
make clean

# Create database backup
make backup

# Restore database from backup
make restore
```

## 🔐 Security Notes
- Change default passwords after first login
- Ensure `database` folder is not publicly accessible
- Use HTTPS in production environments
- Regularly backup your database

## 🔄 Backup and Restore

The system includes backup and restore scripts for database management:

- `backup.sh` - Creates a backup of the database
- `restore.sh` - Restores the database from a backup

### Creating a Backup

```bash
./backup.sh
```

### Restoring from a Backup

```bash
./restore.sh backups/attendance_system_backup_20251202_120000.sql
```

## 📱 Responsiveness
The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile devices

## 🎨 Technologies Used
- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Charts**: Chart.js
- **Icons**: Font Awesome

## 🤝 Support
For issues, suggestions, or contributions, please contact the development team.

## 📜 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📝 Changelog

See [CHANGELOG.md](CHANGELOG.md) for details about releases and changes.

---
**Note**: This is a college project demonstration. For production use, additional security measures and error handling should be implemented.
- **Icons**: Font Awesome

## 🤝 Support
For issues, suggestions, or contributions, please contact the development team.

---
**Note**: This is a college project demonstration. For production use, additional security measures and error handling should be implemented.#   c o l l e g e - a t t e n d e n c e - s y s t e m  
 #   c o l l e g e - a t t e n d e n c e - s y s t e m  
 # college-attendence-system
#   c o l l e g e - a t t e n d e n c e - s y s t e m  
 