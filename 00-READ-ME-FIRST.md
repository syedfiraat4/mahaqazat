# Clean Mahaqazat PHP Project - Complete Setup Guide

## Project Structure
```
mahaqazat/
├── index.php (LOGIN PAGE)
├── dashboard.php
├── logout.php
├── config/
│   └── config.php
├── includes/
│   ├── Database.php
│   ├── Auth.php
│   └── helpers.php
├── templates/
│   ├── header.php
│   ├── footer.php
│   └── nav.php
├── public/
│   ├── users/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── kazis/
│   │   ├── index.php
│   │   └── create.php
│   ├── marriages/
│   │   ├── index.php
│   │   └── create.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           └── main.js
├── database/
│   ├── schema.sql
│   └── seed.sql
└── README.md
```

## Installation Steps

### 1. Download Project
- Download/Extract to: `C:\xampp\htdocs\mahaqazat\`

### 2. Import Database
```sql
-- Open phpMyAdmin: http://localhost/phpmyadmin
-- Create database: mahaqazat
-- Import: database/schema.sql
```

### 3. Configure Database
Edit `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mahaqazat');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password
```

### 4. Start Project
Visit: http://localhost/mahaqazat/

### 5. Login
- Email: `admin@msbw.gov.in`
- Password: `password`

## File Descriptions

**index.php** - Login/Entry page
**dashboard.php** - Main dashboard (requires login)
**logout.php** - Logout handler
**includes/Database.php** - MySQL connection class
**includes/Auth.php** - Authentication class
**includes/helpers.php** - Utility functions
**templates/header.php** - HTML header with navigation
**templates/footer.php** - HTML footer with scripts
**public/users/** - User management module
**public/kazis/** - Kazi management module
**public/marriages/** - Marriage records module
**database/schema.sql** - Database tables and structure

## Key Features

✓ User Authentication (Email & Password)
✓ Role-Based Access Control (RBAC)
✓ Kazi Management
✓ Marriage Records
✓ User Management
✓ Responsive Bootstrap UI
✓ Secure Database Connections
✓ Activity Logging
✓ Session Management

## Important Notes

- Change admin password after first login
- All files use relative paths (works anywhere)
- Database must be created before accessing
- Clear browser cache if styles don't load
- Check browser console (F12) for JavaScript errors

## Troubleshooting

**White Screen of Death:**
- Check database connection in `config/config.php`
- Check error logs in `php_error.log`
- Verify database exists and is imported

**Login Not Working:**
- Verify `admin@msbw.gov.in / password` credentials
- Check database users table: `SELECT * FROM users;`
- Clear browser cookies and try again

**Links Not Working:**
- Ensure project is in `htdocs/mahaqazat/` folder
- Access via: `http://localhost/mahaqazat/`
- NOT: `http://localhost/` directly

**Styles/JS Not Loading:**
- Check Network tab (F12 -> Network)
- Ensure `assets/css/` and `assets/js/` folders exist
- Clear browser cache (Ctrl+Shift+Delete)

## Support Files

- `README.md` - Project overview
- `database/schema.sql` - Complete database schema
- `database/seed.sql` - Sample data (optional)
