## Setup Instructions
1. Import `clinikdesk_db.sql` into MySQL
2. Configure `config/database.php` with your DB credentials
3. Place project in `htdocs/clinicdesk/`
4. Visit `http://localhost/clinicdesk`

## Default Admin Login
- Email: admin@clinic.local
- Password: Admin@1234

## Tech Stack
- PHP 8.x (OOP, MVC pattern)
- MySQL with prepared statements
- AdminLTE 3 (UI template)
- XAMPP (local server)

## Security Features
- CSRF protection on all forms
- Password hashing with bcrypt
- Role-based access control
- XSS prevention with htmlspecialchars
- Secure file serving for prescriptions
For GitHub Submission
Create clinicdesk/.gitignore:
config/database.php
public/uploads/avatars/*
public/uploads/doctor_photos/*
public/uploads/prescriptions/*
!public/uploads/avatars/index.php
!public/uploads/doctor_photos/index.php
!public/uploads/prescriptions/index.php
!public/uploads/prescriptions/.htaccess
