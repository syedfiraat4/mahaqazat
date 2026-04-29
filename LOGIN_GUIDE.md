# Mahaqazat Login Guide

## Authentication Method: Email & Password

The Mahaqazat system uses **Email and Password** for user authentication.

---

## Default Credentials

After importing the database schema (`database/schema.sql`), a default admin user is created:

| Field | Value |
|-------|-------|
| **Email** | `admin@msbw.gov.in` |
| **Password** | `password` |

⚠️ **IMPORTANT:** Change these credentials immediately after your first login!

---

## How to Login

1. **Navigate to Login Page:**
   - URL: `http://localhost/Mahaqazat/public/login.php`

2. **Enter Your Credentials:**
   - Email: Enter your registered email address
   - Password: Enter your password

3. **Click "Sign In"**

4. **You'll be redirected to Dashboard** upon successful login

---

## Features

- ✅ Email-based authentication (more secure than mobile)
- ✅ Password visibility toggle (eye icon)
- ✅ Failed login attempt protection (max 5 attempts in 15 minutes)
- ✅ Session management with automatic logout
- ✅ Security logging of all login/logout activities

---

## Password Requirements

When creating new users, passwords must be:
- At least 8 characters long
- Contain uppercase letters (A-Z)
- Contain lowercase letters (a-z)
- Contain numbers (0-9)
- Contain special characters (!@#$%^&*)

**Example:** `SecurePass123!@#`

---

## Create New Users

Super Admin can create new users at:
- URL: `http://localhost/Mahaqazat/public/users/create.php`

When creating a user, you specify:
- Full Name
- Email Address (must be unique)
- Mobile Number
- Password
- Post/Role
- Office
- Department (if applicable)

---

## Forgot Password

Currently, the system doesn't have a forgot password feature. Please contact your Super Admin to:
1. Reset your password
2. Create a new user account

---

## Security Tips

1. **Change Default Password** - Change admin password immediately after first login
2. **Use Strong Passwords** - Follow the password requirements
3. **Don't Share Credentials** - Each user should have unique login
4. **Logout When Done** - Always logout before leaving your workstation
5. **Report Suspicious Activity** - Inform your administrator immediately

---

## Troubleshooting

### "Invalid email or password" Error
- ✓ Check that email is entered correctly (case-insensitive)
- ✓ Verify CAPS LOCK is off
- ✓ Ensure password is correct
- ✓ Contact admin if you've forgotten your password

### "Too many failed attempts" Error
- ✓ Wait 15 minutes before trying again
- ✓ The system blocks access after 5 failed attempts
- ✓ Contact your administrator if the issue persists

### "User account is inactive"
- ✓ Your account has been suspended or deactivated
- ✓ Contact your administrator for account activation

### Login Page Not Loading
- ✓ Check your internet connection
- ✓ Verify URL is correct: `/Mahaqazat/public/login.php`
- ✓ Clear browser cache (Ctrl+Shift+Delete)
- ✓ Try a different browser

---

## Technical Details

**Login Process:**
1. User enters email and password
2. System validates input format
3. Database searches for user by email
4. Password verification using bcrypt hashing
5. Failed attempt recorded if unsuccessful
6. Session created upon successful login
7. CSRF token generated for security

**Session Details:**
- Session timeout: 30 minutes of inactivity
- Session storage: Server-side (more secure)
- Cookies: HTTP-only (prevents JavaScript access)

---

**For Support:** Contact your system administrator or IT department
