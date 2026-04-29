MAHAQAZAT - PHP PROJECT STRUCTURE
==================================

## Correct Directory Structure for PHP/XAMPP

```
Mahaqazat/                              (Project Root - Place in htdocs/)
│
├── index.php                           (LOGIN - Main Entry Point)
├── dashboard.php                       (Dashboard after login)
├── logout.php
│
├── includes/                           (PHP Logic & Classes)
│   ├── Database.php                    (Database connection class)
│   ├── Auth.php                        (Authentication class)
│   ├── Session.php                     (Session management)
│   └── helpers.php                     (Helper functions)
│
├── config/                             (Configuration Files)
│   └── database.php                    (Database credentials)
│
├── templates/                          (Reusable HTML Templates)
│   ├── header.php                      (Navigation & header)
│   └── footer.php                      (Footer)
│
├── kazis/                              (Kazi Management)
│   ├── index.php                       (List all kazis)
│   ├── create.php                      (Add new kazi)
│   ├── view.php                        (View kazi details)
│   └── card.php                        (Kazi ID card)
│
├── marriages/                          (Marriage Records)
│   ├── index.php                       (List marriages)
│   ├── create.php                      (Register marriage)
│   └── view.php                        (View marriage details)
│
├── booklets/                           (Marriage Booklet Management)
│   ├── index.php                       (Booklet inventory)
│   ├── view.php                        (Booklet details)
│   └── lifecycle.php                   (Booklet status tracking)
│
├── certificates/                       (Certificates & Verification)
│   ├── index.php                       (List certificates)
│   ├── view.php                        (Certificate details)
│   └── verify.php                      (Verification process)
│
├── users/                              (User Management)
│   ├── index.php                       (List users)
│   ├── create.php                      (Add new user)
│   └── edit.php                        (Edit user)
│
├── approvals/                          (Workflow & Approvals)
│   └── index.php                       (Approval dashboard)
│
├── assets/                             (Static Files)
│   ├── css/
│   │   └── style.css                   (Main stylesheet)
│   ├── js/
│   │   └── main.js                     (JavaScript utilities)
│   └── images/                         (Images & logos)
│
├── database/                           (Database)
│   ├── schema.sql                      (Table definitions - import this)
│   └── data/                           (Backup/seed data)
│
└── docs/                               (Documentation)
    ├── README.md
    ├── SETUP.md
    └── LOGIN_GUIDE.md
```

## Access URLs from XAMPP:

```
http://localhost/Mahaqazat/                    → Login page (index.php)
http://localhost/Mahaqazat/dashboard.php       → Dashboard
http://localhost/Mahaqazat/kazis/              → Kazi list
http://localhost/Mahaqazat/marriages/          → Marriages list
http://localhost/Mahaqazat/certificates/       → Certificates list
http://localhost/Mahaqazat/users/              → Users list
```

## File Include Paths (from root level):

```php
// ✅ CORRECT for files in root directory
require_once 'includes/Database.php';
require_once 'includes/helpers.php';

// ✅ CORRECT for files in subdirectories (e.g., kazis/index.php)
require_once '../includes/Database.php';
require_once '../templates/header.php';

// ❌ WRONG - using public directory paths
// require_once __DIR__ . '/../public/...';
```

## Import Database:

```sql
1. Open phpMyAdmin
2. Create database: CREATE DATABASE mahaqazat;
3. Select mahaqazat database
4. Go to "Import" tab
5. Select database/schema.sql file
6. Click Import
```

All files are now organized and ready to run on XAMPP!
