# Bloom Constructions Web Application

A full-stack web application for Bloom Constructions built with PHP, MySQL, and TailwindCSS.

## Business Information
- **Company**: Bloom Constructions
- **Founder**: Subulakshmanan
- **Location**: Peravurani

## Tech Stack
- **Frontend**: HTML + TailwindCSS (CDN) + Vanilla JavaScript
- **Backend**: PHP 8+ with PDO and Sessions
- **Database**: MySQL (via XAMPP)
- **Email**: PHPMailer with SMTP
- **Server**: Apache (XAMPP)

## Features
- Modern responsive landing page
- Contact form with validation and CSRF protection
- Email notifications for new inquiries
- Secure admin panel with authentication
- Inquiries management system
- Rate limiting and security features

## Setup Instructions

### Prerequisites
- XAMPP with PHP 8+ and MySQL
- Composer (for PHPMailer)

### Installation Steps

1. **Clone/Copy Project**
   ```bash
   # Copy the bloom folder to your XAMPP htdocs directory
   # Final path should be: C:\xampp\htdocs\bloom\
   ```

2. **Start XAMPP Services**
   - Start Apache and MySQL in XAMPP Control Panel

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Run the SQL commands from `database.sql` to create the database and tables

4. **Install Dependencies**
   ```bash
   cd C:\xampp\htdocs\bloom
   composer require phpmailer/phpmailer
   ```

5. **Configure Environment**
   - Copy `.env.sample` to `.env`
   - Update database and SMTP settings in `.env`
   - For Gmail SMTP, use App Password (not regular password)

6. **Access Application**
   - **Public Site**: http://localhost/bloom/
   - **Admin Panel**: http://localhost/bloom/admin/login.php
   - **Default Admin**: username: `admin`, password: `admin123`

### Environment Configuration (.env)
```env
APP_ENV=local
BASE_URL=http://localhost/bloom

DB_HOST=127.0.0.1
DB_NAME=bloom_constructions
DB_USER=root
DB_PASS=

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=your_gmail_username@gmail.com
SMTP_PASS=your_app_password
SMTP_FROM=notifications@bloom.local
SMTP_FROM_NAME=Bloom Constructions
SMTP_TO=subulakshmanan@example.com
```

## Project Structure
```
/bloom
  /public         # Landing page and assets
  /admin          # Admin panel pages
  /app
    /config       # Configuration files
    /controllers  # Business logic
    /models       # Database models
    /views        # Template files
    /utils        # Utility functions
  /vendor         # Composer dependencies
  /.env.sample    # Environment template
  /database.sql   # Database schema
  /README.md      # This file
```

## Security Features
- CSRF token protection on all forms
- Prepared statements for database queries
- Password hashing with bcrypt
- Session security hardening
- Rate limiting on contact form
- Input validation and sanitization

## Testing
1. Submit contact form and verify:
   - Data saves to database
   - Email notification is sent
   - Email log entry is created
2. Test admin panel:
   - Login/logout functionality
   - View and manage inquiries
   - Dashboard metrics

## Support
For issues or questions, contact the development team.

---
© 2025 Bloom Constructions. All rights reserved.
