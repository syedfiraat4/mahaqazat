# Mahaqazat - Setup Guide

## Project Structure

```
Mahaqazat/
├── index.php                 # Main entry point
├── config/                   # Configuration files
│   └── database.php         # Database connection settings
├── includes/                # PHP classes and utilities
│   ├── Database.php         # Database abstraction layer
│   ├── Auth.php            # Authentication class
│   ├── Session.php         # Session management
│   └── helpers.php         # Helper functions
├── database/               # Database files
│   └── schema.sql          # Complete database schema
├── public/                 # Web accessible files
│   ├── login.php           # Login page
│   ├── logout.php          # Logout handler
│   ├── dashboard.php       # Main dashboard
│   ├── assets/             # CSS and JavaScript
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── main.js
│   ├── users/              # User management
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── kazis/              # Kazi management
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── view.php
│   │   └── card.php
│   ├── marriages/          # Marriage records
│   │   ├── index.php
│   │   ├── create.php
│   │   └── view.php
│   ├── booklets/           # Marriage booklet lifecycle
│   │   ├── index.php
│   │   ├── view.php
│   │   └── lifecycle.php
│   ├── certificates/       # Certificate management
│   │   ├── index.php
│   │   ├── view.php
│   │   └── verify.php
│   └── approvals/          # Approval workflows
│       └── index.php
├── templates/              # Reusable templates
│   ├── header.php
│   └── footer.php
└── README.md              # Project documentation
```

---

## Installation & Setup

### Step 1: Database Setup

1. **Open MySQL/MariaDB Command Line or phpMyAdmin**

2. **Create a new database:**
   ```sql
   CREATE DATABASE mahaqazat;
   USE mahaqazat;
   ```

3. **Import the SQL schema:**
   - File location: `database/schema.sql`
   - Copy the entire contents of `database/schema.sql`
   - Paste into your MySQL client and execute
   
   **OR** use command line:
   ```bash
   mysql -u root -p mahaqazat < database/schema.sql
   ```

### Step 2: Configure Database Connection

1. Open `config/database.php`
2. Update these variables:
   ```php
   define('DB_HOST', 'localhost');      // Your MySQL host
   define('DB_USER', 'root');           // Your MySQL username
   define('DB_PASS', '');               // Your MySQL password
   define('DB_NAME', 'mahaqazat');      // Database name
   ```

### Step 3: Set Up Web Server

**Option A: Using Apache/Nginx**
- Place the entire `Mahaqazat/` folder in your web root (`htdocs/` or `www/`)
- Access via: `http://localhost/Mahaqazat/`

**Option B: Using PHP Built-in Server**
```bash
cd /path/to/Mahaqazat
php -S localhost:8000
```
Then access: `http://localhost:8000`

### Step 4: Create First Admin User

1. Access `http://localhost/Mahaqazat/`
2. You'll be redirected to login page: `http://localhost/Mahaqazat/public/login.php`
3. Go to `http://localhost/Mahaqazat/public/users/create.php` to create first admin user
4. Login with credentials

---

## Default Admin Credentials

After running the schema.sql, a default admin user is created:

- **Email:** admin@msbw.gov.in
- **Password:** password

**⚠️ Change this immediately after first login!**

---

## Key Features & Navigation

### User Roles
- **Super Admin** - Full system access, user management
- **Admin** - Department level management
- **Kazi** - Marriage registration and record entry
- **Clerk** - Data entry and verification
- **Auditor** - Record auditing and approval

### Main Modules

| Module | URL | Purpose |
|--------|-----|---------|
| Dashboard | `/public/dashboard.php` | System overview & analytics |
| Users | `/public/users/` | Manage system users |
| Kazis | `/public/kazis/` | Manage Kazi profiles |
| Marriages | `/public/marriages/` | Record marriage entries |
| Booklets | `/public/booklets/` | Track marriage booklet lifecycle |
| Certificates | `/public/certificates/` | Generate & verify certificates |
| Approvals | `/public/approvals/` | Manage approval workflows |

---

## Database Tables

The schema includes 15+ tables:

- `users` - System users and their roles
- `kazis` - Kazi information and credentials
- `marriages` - Marriage record entries
- `marriage_booklets` - Physical booklet inventory
- `marriage_entries` - Individual marriage page entries
- `certificates` - Generated certificates
- `approvals` - Approval workflow records
- `approval_stages` - Approval stage definitions
- `audit_logs` - System activity logs
- And more...

---

## Security Notes

1. **Change Default Credentials** - Update admin password immediately
2. **Use HTTPS** - Deploy with SSL certificates in production
3. **Database Backups** - Regular backups recommended
4. **File Permissions** - Set proper directory permissions (755 for folders, 644 for files)
5. **Input Validation** - All forms have server-side validation

---

## Troubleshooting

### Issue: Database Connection Error
- **Solution:** Check `config/database.php` credentials
- Verify MySQL service is running
- Ensure database `mahaqazat` exists

### Issue: Blank Page or 500 Error
- **Solution:** Check PHP error logs
- Enable display_errors in php.ini for development
- Verify all files have correct permissions

### Issue: Login Not Working
- **Solution:** Ensure schema.sql was fully imported
- Check that users table has admin user
- Clear browser cookies and try again

---

## File Locations Reference

| What | Location |
|------|----------|
| **SQL File to Import** | `database/schema.sql` |
| **Main Entry Point** | `index.php` |
| **Login Page** | `public/login.php` |
| **Dashboard** | `public/dashboard.php` |
| **Config File** | `config/database.php` |
| **Styles** | `public/assets/css/style.css` |
| **JavaScript** | `public/assets/js/main.js` |

---

## Support & Documentation

- Full project documentation: `README.md`
- Database schema reference: `database/schema.sql`
- Each module has inline comments explaining functionality

---

**Version:** 1.0.0  
**Last Updated:** 2026  
**For:** Maharashtra State Board of Waqf (MSBW)
