# Social Network Login System - Google Inspired

A simplified social network login system inspired by Google's design, featuring sign-up, sign-in, mocked Google login, and a CRUD system for posts.

## Project Overview

This project implements a complete authentication system with:
- User registration (Sign Up)
- User authentication (Sign In)
- Mocked Google login
- Posts CRUD (Create, Read, Update, Delete) system
- Google-inspired UI design

## Platform Chosen

**Google** - The interface design, colors, and layout are inspired by Google's account management pages.

## Features Implemented

### 1. Sign Up Page
- Username field
- Email field with validation
- Password field (minimum 6 characters)
- Confirm Password field
- Complete form validation with error messages
- Auto-login after successful registration

### 2. Sign In Page
- Username/Email login
- Password authentication
- Error handling for:
  - Wrong password
  - Account not found
  - Empty fields
- "Login with Google" button (mocked)

### 3. Google Login (Mocked)
- Simulated Google login button
- Creates a demo session without real API integration
- Redirects to dashboard after "login"

### 4. Dashboard/CRUD System
- Create new posts
- View all posts
- Edit existing posts
- Delete posts
- User-specific posts (users can only see/edit/delete their own posts)

### 5. UI Design
- Google-inspired color scheme (#4285F4 blue, #EA4335 red, etc.)
- Clean, minimal layout
- Responsive design
- Proper error message styling
- Google logo SVG

## Database Structure

### Users Table
- `id` - Primary key
- `username` - Unique username
- `email` - Unique email
- `password` - Hashed password
- `created_at` - Timestamp

### Posts Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `title` - Post title
- `content` - Post content
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

## Installation & Setup

1. **Database Setup**
   - Import `database/social_network_db.sql` into your MySQL database
   - Update database credentials in `config/database.php` if needed

2. **Server Requirements**
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache/Nginx web server
   - XAMPP/WAMP/LAMP (for local development)

3. **Configuration**
   - Place project files in your web server directory (e.g., `htdocs/exam/`)
   - Ensure PHP sessions are enabled
   - Update database connection in `config/database.php`:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'social_network_db');
     ```

4. **Access the Application**
   - Navigate to `http://localhost/exam/signin.php`
   - Or `http://localhost/exam/` (redirects to sign in)

## File Structure

```
exam/
├── assets/
│   └── css/
│       ├── style.css          # Main styles (Google-inspired)
│       └── dashboard.css      # Dashboard-specific styles
├── config/
│   └── database.php           # Database configuration
├── database/
│   └── social_network_db.sql  # Database schema
├── includes/
│   └── auth.php               # Authentication functions
├── signup.php                 # Registration page
├── signin.php                 # Login page
├── dashboard.php              # Main dashboard with CRUD
├── logout.php                 # Logout handler
├── index.php                  # Redirect to sign in
└── README.md                  # This file
```

## Test Credentials

A test user is included in the database:
- **Username:** testuser
- **Email:** test@example.com
- **Password:** test123

## Security Features

- Password hashing using PHP's `password_hash()` and `password_verify()`
- SQL injection prevention using prepared statements
- XSS protection using `htmlspecialchars()`
- Session management for authentication
- User-specific data access (users can only manage their own posts)

## Challenges Faced

1. **Design Consistency**: Matching Google's exact design aesthetic while maintaining originality
2. **Form Validation**: Implementing comprehensive client and server-side validation
3. **Session Management**: Properly handling user sessions across pages
4. **CRUD Operations**: Ensuring users can only access their own data
5. **Responsive Design**: Making the interface work well on different screen sizes

## Screenshots

Screenshots should be added to demonstrate:
- Sign Up page
- Sign In page
- Dashboard/CRUD interface
- Error messages
- Success messages

## Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3
- **Security:** Password hashing, prepared statements, XSS protection

## Future Enhancements

- Real Google OAuth integration
- Password reset functionality
- Email verification
- Profile management
- Post sharing features
- Search functionality

## Author

Developed as part of RP Tumba College assignment - Module: Develop backend using PHP, Level 6, Year 2, Learning Unit 3.

## License

This project is for educational purposes only.

