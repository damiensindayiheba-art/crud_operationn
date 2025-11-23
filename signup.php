<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username)) {
        $errors['username'] = 'Username is required';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Username must be at least 3 characters';
    }
    
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }
    
    if (empty($confirm_password)) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    // Check if username or email already exists
    if (empty($errors)) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors['general'] = 'Username or email already exists';
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = true;
                // Auto login after signup
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;
                header('Location: dashboard.php');
                exit();
            } else {
                $errors['general'] = 'Registration failed. Please try again.';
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
    <title>Create your Google Account</title>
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
            
            <h1>Create your Google Account</h1>
            <p class="subtitle">to continue to Social Network</p>
            
            <?php if (isset($errors['general'])): ?>
                <div class="error-message"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <input type="text" 
                           name="username" 
                           id="username" 
                           class="form-input <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                           placeholder="Username"
                           value="<?php echo htmlspecialchars($username ?? ''); ?>"
                           required>
                    <?php if (isset($errors['username'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['username']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <input type="email" 
                           name="email" 
                           id="email" 
                           class="form-input <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                           placeholder="Email"
                           value="<?php echo htmlspecialchars($email ?? ''); ?>"
                           required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['email']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="form-input <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                           placeholder="Password"
                           required>
                    <?php if (isset($errors['password'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['password']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <input type="password" 
                           name="confirm_password" 
                           id="confirm_password" 
                           class="form-input <?php echo isset($errors['confirm_password']) ? 'error' : ''; ?>"
                           placeholder="Confirm Password"
                           required>
                    <?php if (isset($errors['confirm_password'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($errors['confirm_password']); ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <a href="signin.php" class="link-button">Sign in instead</a>
                    <button type="submit" class="btn btn-primary">Next</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

