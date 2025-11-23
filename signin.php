<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$errors = [];

// Handle Google login (mocked)
if (isset($_GET['google_login']) && $_GET['google_login'] === 'true') {
    // Simulate Google login - create a session for demo user
    $_SESSION['user_id'] = 999;
    $_SESSION['username'] = 'google_user';
    $_SESSION['email'] = 'google_user@example.com';
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_email = trim($_POST['username_email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($username_email)) {
        $errors['username_email'] = 'Enter your email or username';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Enter your password';
    }
    
    // Authenticate user
    if (empty($errors)) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_email, $username_email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $errors['general'] = 'Account not found. Please check your email or username.';
        } else {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                header('Location: dashboard.php');
                exit();
            } else {
                $errors['general'] = 'Wrong password. Please try again.';
            }
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Google Account</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <div class="logo">
                <svg width="75" height="24" viewBox="0 0 75 24" xmlns="http://www.w3.org/2000/svg">
                    <g fill="#4285F4">
                        <path d="M9.24 8.19v2.46h5.88c-.26 1.57-1.67 2.95-3.48 2.95-2.11 0-3.78-1.73-3.78-3.83s1.67-3.83 3.78-3.83c1.12 0 2.03.48 2.77 1.25l1.96-1.88C13.51 2.69 11.89 2 9.64 2 5.28 2 1.81 5.46 1.81 9.77s3.47 7.77 7.83 7.77c4.58 0 7.48-3.22 7.48-7.77 0-.52-.04-1.02-.13-1.48H9.24z"/>
                        <path d="M25.14 2c-3.21 0-5.83 2.44-5.83 5.7 0 3.26 2.62 5.7 5.83 5.7s5.83-2.44 5.83-5.7c0-3.26-2.62-5.7-5.83-5.7zm0 9.3c-1.76 0-3.28-1.45-3.28-3.6s1.52-3.6 3.28-3.6 3.28 1.45 3.28 3.6-1.52 3.6-3.28 3.6z"/>
                        <path d="M33.64 6.06h-2.09v10.67h2.09V6.06zm4.26 0h-2.09v10.67h2.09V6.06z"/>
                        <path d="M45.81 2c-3.21 0-5.83 2.44-5.83 5.7 0 3.26 2.62 5.7 5.83 5.7s5.83-2.44 5.83-5.7c0-3.26-2.62-5.7-5.83-5.7zm0 9.3c-1.76 0-3.28-1.45-3.28-3.6s1.52-3.6 3.28-3.6 3.28 1.45 3.28 3.6-1.52 3.6-3.28 3.6z"/>
                        <path d="M54.76 2c-3.21 0-5.83 2.44-5.83 5.7 0 3.26 2.62 5.7 5.83 5.7s5.83-2.44 5.83-5.7c0-3.26-2.62-5.7-5.83-5.7zm0 9.3c-1.76 0-3.28-1.45-3.28-3.6s1.52-3.6 3.28-3.6 3.28 1.45 3.28 3.6-1.52 3.6-3.28 3.6z"/>
                        <path d="M63.81 16.76c-1.68 0-3.07-.59-4.08-1.55l1.44-1.32c.71.65 1.78 1.05 2.64 1.05 2.01 0 3.5-1.22 3.5-2.95v-.45c-.48.33-1.27.55-2.01.55-3.21 0-5.83-2.44-5.83-5.7 0-3.26 2.62-5.7 5.83-5.7.74 0 1.53.22 2.01.55V6.06h2.09v7.45c0 2.22-1.5 3.25-3.59 3.25z"/>
                    </g>
                </svg>
            </div>
            
            <h1>Sign in</h1>
            <p class="subtitle">Use your Google Account</p>
            
            <?php if (isset($errors['general'])): ?>
                <div class="error-message"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <input type="text" 
                           name="username_email" 
                           id="username_email" 
                           class="form-input <?php echo isset($errors['username_email']) ? 'error' : ''; ?>"
                           placeholder="Email or username"
                           value="<?php echo htmlspecialchars($username_email ?? ''); ?>"
                           autofocus
                           required>
                    <?php if (isset($errors['username_email'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['username_email']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="form-input <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                           placeholder="Enter your password"
                           required>
                    <?php if (isset($errors['password'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['password']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <a href="signup.php" class="link-button">Create account</a>
                    <button type="submit" class="btn btn-primary">Next</button>
                </div>
            </form>
            
            <div class="divider">
                <span>or</span>
            </div>
            
            <a href="?google_login=true" class="btn btn-google">
                <svg width="18" height="18" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                    <g fill="#000" fill-rule="evenodd">
                        <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                        <path d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z" fill="#34A853"/>
                        <path d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707s.102-1.167.282-1.707V4.961H.957C.348 6.175 0 7.55 0 9s.348 2.825.957 4.039l3.007-2.332z" fill="#FBBC05"/>
                        <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.961L3.964 7.293C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
                    </g>
                </svg>
                Sign in with Google
            </a>
        </div>
    </div>
</body>
</html>

