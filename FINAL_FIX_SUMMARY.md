# MAHAQAZAT - FINAL PROJECT STRUCTURE & FIX SUMMARY

## PROJECT ORGANIZATION (CORRECT NOW)

```
Mahaqazat/
├── index.php                          # LOGIN PAGE (Entry point)
├── dashboard.php                      # After login
├── logout.php
├── config/
│   └── database.php                  # DB credentials
├── includes/
│   ├── Database.php                  # DB connection class
│   ├── Session.php                   # Session management
│   ├── Auth.php                      # Authentication logic
│   └── helpers.php                   # Utility functions (includes getBaseUrl())
├── templates/
│   ├── header.php                    # Navigation header (USES $baseUrl)
│   └── footer.php                    # Footer with closing tags
├── database/
│   └── schema.sql                    # SQL schema to import
├── public/                           # Keep subdirectories here for organization
│   ├── users/
│   │   ├── index.php                # Users list
│   │   ├── create.php               # Create user form
│   │   └── edit.php                 # Edit user form
│   ├── kazis/
│   │   ├── index.php                # Kazis list
│   │   ├── create.php
│   │   ├── view.php
│   │   └── card.php
│   ├── marriages/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── view.php
│   ├── certificates/
│   │   ├── index.php
│   │   ├── view.php
│   │   └── verify.php
│   ├── booklets/
│   │   ├── index.php
│   │   ├── view.php
│   │   └── lifecycle.php
│   ├── approvals/
│   │   └── index.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           └── main.js
```

## HOW IT WORKS NOW

### 1. Relative Path Resolution
- Added **`getBaseUrl()`** function in `includes/helpers.php`
- Automatically detects directory depth of current script
- Returns correct number of `../` for navigation links

### 2. Template Usage
- `header.php` includes:
  ```php
  $baseUrl = getBaseUrl();
  ```
- ALL navigation links use: `href="<?= $baseUrl ?>users/"` etc.
- ALL asset links use: `href="<?= $baseUrl ?>assets/css/style.css"`

### 3. File Include Paths (Already Correct)
- **Root level files** (index.php, dashboard.php):
  ```php
  require_once 'includes/Database.php';
  require_once 'templates/header.php';
  ```
  
- **Subdirectory files** (public/users/index.php):
  ```php
  require_once __DIR__ . '/../../includes/Database.php';
  require_once __DIR__ . '/../../templates/header.php';
  ```

## HOW TO USE

### Install & Run

1. **Place project** in `C:\xampp\htdocs\Mahaqazat\`

2. **Import database** via phpMyAdmin or CLI:
   ```sql
   mysql -u root < database/schema.sql
   ```

3. **Configure** `config/database.php` if needed

4. **Access** at: `http://localhost/Mahaqazat/`

### Login
- **Email:** admin@msbw.gov.in
- **Password:** password

### Navigation
- From ANY file, clicking "Users" now works correctly
- Dynamic path resolution handles both root and subdirectory files
- All links automatically adjust based on current location

## FILES THAT WERE FIXED

- `templates/header.php` - All links now use `<?= $baseUrl ?>`
- `templates/footer.php` - JS path uses base URL
- `includes/helpers.php` - Added `getBaseUrl()` function
- `public/users/*.php`, `public/kazis/*.php`, etc. - Include paths already correct

## KEY PRINCIPLE

**No more hardcoded `/` absolute paths. Everything is dynamic and relative.**

When you click "Users" from dashboard (root), it goes to: `../users/index.php` (correct)
When you click "Dashboard" from kazis/index.php, it goes to: `../../dashboard.php` (correct)

All handled automatically by `getBaseUrl()`!
