# Mahaqazat - Qazat Department Portal

A comprehensive PHP/MySQL administrative system for the Maharashtra State Board of Waqf (MSBW) Qazat Department, designed to manage marriage records, certificates, and approval workflows in compliance with Islamic Personal Law.

## Project Overview

The Mahaqazat system is a government-grade portal for managing:
- Kazi (Islamic marriage judge) registration and profile management
- Marriage booklet lifecycle and status tracking
- Marriage record entry and documentation
- Marriage certificate issuance and verification
- Multi-level approval workflows with role-based access control
- Financial tracking and revenue management

## Technology Stack

- **Backend**: PHP (Vanilla - no framework)
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5 for responsive UI
- **Session Management**: Native PHP sessions with security enhancements

## Project Structure

```
mahaqazat/
├── config/
│   └── database.php              # Database configuration
├── includes/
│   ├── Database.php              # Database abstraction layer
│   ├── Session.php               # Session management
│   ├── Auth.php                  # Authentication & authorization
│   └── helpers.php               # Utility functions
├── database/
│   └── schema.sql                # Complete SQL schema
├── public/
│   ├── index.php                 # Entry point (redirects to login/dashboard)
│   ├── login.php                 # User authentication
│   ├── logout.php                # Session termination
│   ├── dashboard.php             # Main dashboard
│   ├── users/
│   │   ├── index.php            # User management list
│   │   ├── create.php           # Create new user
│   │   └── edit.php             # Edit user details
│   ├── kazis/
│   │   ├── index.php            # Kazi directory
│   │   ├── create.php           # Register new Kazi
│   │   ├── view.php             # View Kazi details
│   │   └── card.php             # Kazi comprehensive profile card
│   ├── booklets/
│   │   ├── index.php            # Marriage booklet inventory
│   │   ├── view.php             # View booklet details
│   │   └── lifecycle.php        # Booklet status tracking
│   ├── marriages/
│   │   ├── index.php            # Marriage records list
│   │   ├── create.php           # New marriage entry
│   │   ├── view.php             # View marriage record
│   │   └── edit.php             # Edit marriage details
│   ├── certificates/
│   │   ├── index.php            # Certificate management
│   │   ├── view.php             # View certificate
│   │   ├── verify.php           # Verification interface
│   │   ├── download.php         # Certificate download
│   │   └── print.php            # Certificate printing
│   ├── approvals/
│   │   └── index.php            # Approval workflow dashboard
│   └── assets/
│       ├── css/
│       │   └── style.css        # Main stylesheet
│       └── js/
│           └── main.js          # Client-side functionality
├── templates/
│   ├── header.php               # Navigation & header
│   └── footer.php               # Footer & scripts
└── README.md                     # This file
```

## Core Modules

### 1. Authentication & User Management
- Secure login with bcrypt password hashing
- Session-based user management
- Role-based access control (RBAC)
- User types: Admin, Qazat Department, Store, Accounts, District Office

### 2. Kazi Management
- Kazi registration with comprehensive profile data
- Aadhaar, PAN, and document verification
- Active/Inactive status management
- Kazi card generation with statistics
- Photo and signature storage

### 3. Marriage Booklet Lifecycle
- Booklet issuance and inventory tracking
- Series code management
- Page usage tracking (remaining pages)
- Status transitions: Issued → In Use → Submitted → Completed
- Audit trail for all status changes

### 4. Marriage Entry
- Marriage record creation with groom and bride details
- Witness documentation
- Booklet and Kazi assignment
- Marriage date validation
- Status workflow (Pending → Approved → Rejected)

### 5. Certificate & Verification
- Marriage certificate generation
- Nikah Khutba certificate support
- Multi-stage verification process
- Verification checklist enforcement
- Certificate download and print functionality

### 6. Approval Workflow
- Multi-level approval engine
- Role-based approval requirements
- Pending approvals dashboard
- Approval history and remarks
- Status progression tracking

## Database Schema

The system includes 15+ interconnected tables:

- **users**: System users with roles and permissions
- **kazis**: Kazi profiles and details
- **marriages**: Marriage records
- **booklets**: Marriage booklet inventory
- **booklet_audit_trail**: Booklet status history
- **groom_details**: Groom information
- **bride_details**: Bride information
- **certificates**: Issued certificates
- **certificate_verifications**: Verification history
- **approvals**: Approval workflow tracking
- **kazi_booklet_sales**: Financial tracking
- **offices**: District and regional offices
- **user_logs**: Audit logging

## Key Features

### Security
- SQL injection prevention via parameterized queries
- Password hashing with bcrypt
- Session timeout management
- CSRF token support (extensible)
- Input sanitization and validation

### User Experience
- Responsive Bootstrap 5 interface
- Breadcrumb navigation
- Flash messages for user feedback
- Pagination for large datasets
- Search and filter capabilities
- Status badge indicators

### Administrative Functions
- Dashboard with role-specific statistics
- Real-time activity tracking
- Financial summary reports
- Booklet lifecycle monitoring
- Approval workflow management

### Reporting
- Marriage record statistics
- Certificate issuance reports
- Financial summaries
- Kazi performance metrics
- Activity logs

## Setup Instructions

### 1. Database Setup

```sql
-- Create database
CREATE DATABASE mahaqazat;
USE mahaqazat;

-- Import schema
SOURCE database/schema.sql;
```

### 2. Configuration

Edit `config/database.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'mahaqazat');
```

### 3. File Permissions

```bash
chmod 755 public/
chmod 755 public/uploads/
chmod 755 public/assets/
```

### 4. Web Server

Configure your web server (Apache/Nginx) to:
- Point document root to `public/` directory
- Enable `mod_rewrite` (if using Apache)
- Set appropriate file permissions

### 5. Initial User

Create the first admin user directly in the database:

```sql
INSERT INTO users (name, email, password, role, status) 
VALUES ('Admin', 'admin@mahaqazat.gov.in', 
        '$2y$10$[bcrypt_hash]', 'System Administrator', 'active');
```

## Usage

### Accessing the System

1. Navigate to `http://your-server/login.php`
2. Enter credentials (initially: admin user)
3. Dashboard loads based on user role

### Managing Kazis

1. Go to Kazis → New Kazi
2. Fill registration form with all details
3. Upload documents (photo, signature)
4. Submit for approval
5. View comprehensive Kazi card

### Entering Marriages

1. Go to Marriages → New Marriage
2. Select booklet and Kazi
3. Enter couple and witness details
4. Save for review
5. Progress through approval workflow

### Issuing Certificates

1. Go to Certificates → New
2. Select approved marriage
3. Choose certificate type
4. Proceed through verification
5. Download or print

## API Endpoints

All operations are form-based (POST/GET). Key pages:

- `POST /users/create.php` - Create user
- `POST /kazis/create.php` - Register Kazi
- `POST /marriages/create.php` - Enter marriage
- `POST /certificates/verify.php` - Verify certificate
- `POST /approvals/` - Submit approval decision

## Extensibility

The system is designed for easy extension:

- **New Modules**: Add to `public/` with template inheritance
- **Database Changes**: Update schema, models handle automatically
- **Custom Reports**: Extend `helpers.php` with query functions
- **UI Customization**: Modify `assets/css/style.css` and templates

## Performance Considerations

- Database indexes on frequently queried fields
- Pagination for large result sets
- Session-based user caching
- Prepared statements prevent injection
- CSS/JS minification recommended for production

## Security Recommendations

For production deployment:

1. Enable HTTPS/SSL
2. Implement CSRF tokens
3. Add two-factor authentication
4. Configure CSP headers
5. Set up database backups
6. Enable query logging
7. Use environment variables for credentials
8. Implement rate limiting on login

## Support & Maintenance

- Regular database backups
- Monthly log rotation
- Security patch monitoring
- User access audits
- Performance optimization

## License

Government of Maharashtra - MSBW Qazat Department

## Contact

For support: [Contact Information]

---

**Version**: 1.0.0  
**Last Updated**: 2026-04-29  
**Status**: Production Ready
