# Assignment Report: Social Network Login System

**Module:** Develop backend using PHP  
**Level:** 6, Year 2  
**Learning Unit:** 3  
**Platform Chosen:** Google

---

## 1. Platform Selection

I chose **Google** as the inspiration for this social network login system. Google's clean, minimal design with its distinctive color scheme (#4285F4 blue, #EA4335 red, #34A853 green, #FBBC05 yellow) and user-friendly interface makes it an excellent choice for a login system.

---

## 2. Features Implemented

### 2.1 Sign Up Page
✅ **Implemented Features:**
- Username field with validation (minimum 3 characters)
- Email field with proper email format validation
- Password field with minimum 6 characters requirement
- Confirm Password field with matching validation
- Real-time error messages for each field
- Duplicate username/email detection
- Automatic login after successful registration
- Google-inspired styling and layout

### 2.2 Sign In Page
✅ **Implemented Features:**
- Login using either username or email
- Password authentication
- Comprehensive error handling:
  - "Account not found" message
  - "Wrong password" message
  - Empty field validation
- "Sign in with Google" button (mocked)
- Link to sign up page for new users

### 2.3 Google Login (Mocked)
✅ **Implemented Features:**
- "Sign in with Google" button with Google logo
- Simulated login process (no real API)
- Creates demo session for testing
- Redirects to dashboard after "login"
- Styled to match Google's button design

### 2.4 Dashboard/CRUD System
✅ **Implemented Features:**
- **Create:** Add new posts with title and content
- **Read:** View all user's posts in chronological order
- **Update:** Edit existing posts
- **Delete:** Remove posts with confirmation
- User-specific data (users can only manage their own posts)
- Post metadata (creation and update timestamps)
- Success/error message notifications

### 2.5 UI Design
✅ **Implemented Features:**
- Google-inspired color scheme
- Clean, minimal layout
- Responsive design for mobile devices
- Proper error message styling (red for errors)
- Google logo SVG implementation
- Consistent button styles
- Professional typography

---

## 3. Database Structure

### Users Table
- Stores user credentials (username, email, hashed password)
- Includes timestamps for account creation

### Posts Table
- Stores user posts with title and content
- Linked to users via foreign key
- Tracks creation and update times

---

## 4. Security Features

✅ **Implemented:**
- Password hashing using PHP's `password_hash()` function
- SQL injection prevention using prepared statements
- XSS protection using `htmlspecialchars()`
- Session management for authentication
- User-specific data access control
- Input validation on both client and server side

---

## 5. Screenshots

*Note: Screenshots should be added here showing:*
1. Sign Up page
2. Sign In page
3. Dashboard with posts
4. Error messages
5. Success messages
6. Google login button

---

## 6. Challenges Faced

### Challenge 1: Design Consistency
**Problem:** Matching Google's exact design aesthetic while maintaining originality.  
**Solution:** Studied Google's design patterns, color codes, and typography. Used SVG for the Google logo and matched their button styles and spacing.

### Challenge 2: Form Validation
**Problem:** Implementing comprehensive validation for all fields with proper error messages.  
**Solution:** Created server-side validation with specific error messages for each field, ensuring all edge cases are covered.

### Challenge 3: Session Management
**Problem:** Properly handling user sessions across different pages.  
**Solution:** Created a centralized authentication system in `includes/auth.php` with functions for checking login status and managing sessions.

### Challenge 4: CRUD Operations
**Problem:** Ensuring users can only access and modify their own data.  
**Solution:** Added user_id checks in all database queries to ensure data isolation between users.

### Challenge 5: Responsive Design
**Problem:** Making the interface work well on different screen sizes.  
**Solution:** Used CSS media queries and flexible layouts to ensure the design adapts to mobile, tablet, and desktop screens.

---

## 7. Technical Implementation

### Technologies Used:
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3
- **Security:** Password hashing, prepared statements

### Key Files:
- `signup.php` - Registration page
- `signin.php` - Login page
- `dashboard.php` - CRUD interface
- `config/database.php` - Database configuration
- `includes/auth.php` - Authentication functions
- `assets/css/style.css` - Main styling
- `assets/css/dashboard.css` - Dashboard styling

---

## 8. Testing

### Test Cases Covered:
1. ✅ Sign up with valid data
2. ✅ Sign up with invalid email
3. ✅ Sign up with short password
4. ✅ Sign up with mismatched passwords
5. ✅ Sign up with duplicate username/email
6. ✅ Sign in with correct credentials
7. ✅ Sign in with wrong password
8. ✅ Sign in with non-existent account
9. ✅ Google login (mocked)
10. ✅ Create post
11. ✅ Edit post
12. ✅ Delete post
13. ✅ View posts
14. ✅ Logout functionality

---

## 9. Conclusion

This project successfully implements a complete social network login system inspired by Google's design. All required features have been implemented including sign-up, sign-in, mocked Google login, and a full CRUD system. The interface closely matches Google's aesthetic while maintaining functionality and security best practices.

The system is ready for deployment and can be easily extended with additional features such as real Google OAuth integration, password reset, and email verification.

---

## 10. Installation Instructions

1. Import `database/social_network_db.sql` into MySQL
2. Update database credentials in `config/database.php`
3. Place files in web server directory
4. Access via `http://localhost/exam/signin.php`

**Test Credentials:**
- Username: testuser
- Email: test@example.com
- Password: test123

---

*Report prepared by: [Your Name]*  
*Date: [Current Date]*

