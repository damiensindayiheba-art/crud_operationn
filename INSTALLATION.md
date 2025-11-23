# Installation Guide

## Quick Start

### Step 1: Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database file:
   - Navigate to: `database/social_network_db.sql`
   - Import it into your MySQL database
   - Or run: `mysql -u root -p < database/social_network_db.sql`

### Step 2: Configure Database Connection

1. Open `config/database.php`
2. Update these values if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Your MySQL password
   define('DB_NAME', 'social_network_db');
   ```

### Step 3: Place Files in Web Server

**For XAMPP:**
- Copy the entire `exam` folder to `C:\xampp\htdocs\`
- Access via: `http://localhost/exam/signin.php`

**For WAMP:**
- Copy to `C:\wamp64\www\`
- Access via: `http://localhost/exam/signin.php`

**For LAMP (Linux):**
- Copy to `/var/www/html/`
- Access via: `http://localhost/exam/signin.php`

### Step 4: Test the Application

1. Open your browser
2. Navigate to: `http://localhost/exam/`
3. You should see the sign-in page

### Step 5: Test Credentials

A test user is already in the database:
- **Username:** testuser
- **Email:** test@example.com
- **Password:** test123

Or create a new account using the Sign Up page.

---

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `config/database.php`
- Ensure database `social_network_db` exists

### Session Errors
- Check if PHP sessions are enabled
- Verify `session_start()` is called in auth files
- Check folder permissions

### Page Not Found
- Verify files are in correct directory
- Check web server is running
- Verify URL path is correct

### Styling Not Loading
- Check `assets/css/` folder exists
- Verify file paths in HTML
- Clear browser cache

---

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for .htaccess)

---

## File Permissions (Linux)

If on Linux, set proper permissions:
```bash
chmod 755 -R exam/
chmod 644 exam/*.php
```

---

## Next Steps

1. Test all features (sign up, sign in, CRUD)
2. Take screenshots for documentation
3. Customize if needed
4. Push to GitHub as required

---

## Support

For issues or questions, refer to:
- `README.md` - Project overview
- `ASSIGNMENT_REPORT.md` - Detailed report
- Code comments in PHP files

