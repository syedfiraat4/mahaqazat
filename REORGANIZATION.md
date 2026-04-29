MAHAQAZAT - PHP PROJECT SETUP & FILE ORGANIZATION
================================================

## ✅ REORGANIZATION COMPLETE

The project has been reorganized as a proper traditional PHP project for XAMPP/Apache.

### Key Changes Made:

1. **Root index.php** - Now serves as the LOGIN page (main entry point)
2. **Root dashboard.php** - Main dashboard after authentication
3. **Root logout.php** - Logout functionality
4. **All subdirectories** - Properly organized with correct relative paths:
   - kazis/, marriages/, booklets/, certificates/, users/, approvals/

### Directory Structure:
```
Mahaqazat/ (in htdocs/)
├── index.php              ← LOGIN PAGE (start here)
├── dashboard.php          ← Dashboard  
├── logout.php             ← Logout
├── includes/              ← PHP Classes & Logic
├── config/                ← Configuration
├── templates/             ← HTML Templates
├── assets/                ← CSS, JS, Images
├── kazis/                 ← Kazi Management
├── marriages/             ← Marriage Records
├── booklets/              ← Booklet Management
├── certificates/          ← Certificates
├── users/                 ← User Management
├── approvals/             ← Approvals
├── database/              ← SQL Schema
└── docs/                  ← Documentation
```

### File Include Paths (IMPORTANT):

**Root level files (index.php, dashboard.php, logout.php):**
```php
require_once 'includes/Database.php';
require_once 'includes/helpers.php';
require_once 'templates/header.php';
```

**Subdirectory files (kazis/index.php, marriages/create.php, etc):**
```php
require_once '../includes/Database.php';
require_once '../templates/header.php';
```

### Step 1: Setup Database

Open phpMyAdmin (http://localhost/phpmyadmin) or MySQL command line:

```sql
CREATE DATABASE mahaqazat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mahaqazat;
-- Then import database/schema.sql
```

Or via command line:
```bash
mysql -u root -p < database/schema.sql
```

### Step 2: Configure Database Connection

File: `config/database.php`
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mahaqazat');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
```

### Step 3: Place in XAMPP

1. Extract to: `C:\Xampp\htdocs\Mahaqazat\`
2. Start Apache & MySQL
3. Visit: http://localhost/Mahaqazat/

### Step 4: Login

```
Email:    admin@msbw.gov.in
Password: password
```

Then you'll see the Dashboard with role-based options.

### File Paths Are Now Correct:

✅ Root index.php - uses `'includes/...'`
✅ Root dashboard.php - uses `'includes/...'` and `'templates/...'`
✅ Root logout.php - uses `'includes/...'`
✅ All subdirectory files - use `'../includes/...'` for parent includes
✅ All links use relative paths: `'kazis/'`, `'marriages/'`, etc.

### No More Errors!

All file references have been updated for proper PHP project organization. The "public/" directory structure has been flattened to work correctly with XAMPP.

Happy coding!
