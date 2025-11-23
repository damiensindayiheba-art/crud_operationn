<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();

// Handle CRUD operations
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $conn = getDBConnection();
        
        switch ($_POST['action']) {
            case 'create':
                $title = trim($_POST['title'] ?? '');
                $content = trim($_POST['content'] ?? '');
                
                if (!empty($title) && !empty($content)) {
                    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
                    $stmt->bind_param("iss", $user_id, $title, $content);
                    if ($stmt->execute()) {
                        $message = 'Post created successfully!';
                        $message_type = 'success';
                    } else {
                        $message = 'Error creating post.';
                        $message_type = 'error';
                    }
                    $stmt->close();
                } else {
                    $message = 'Title and content are required.';
                    $message_type = 'error';
                }
                break;
                
            case 'update':
                $post_id = intval($_POST['post_id'] ?? 0);
                $title = trim($_POST['title'] ?? '');
                $content = trim($_POST['content'] ?? '');
                
                if ($post_id > 0 && !empty($title) && !empty($content)) {
                    $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?");
                    $stmt->bind_param("ssii", $title, $content, $post_id, $user_id);
                    if ($stmt->execute()) {
                        $message = 'Post updated successfully!';
                        $message_type = 'success';
                    } else {
                        $message = 'Error updating post.';
                        $message_type = 'error';
                    }
                    $stmt->close();
                } else {
                    $message = 'Invalid data provided.';
                    $message_type = 'error';
                }
                break;
                
            case 'delete':
                $post_id = intval($_POST['post_id'] ?? 0);
                
                if ($post_id > 0) {
                    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
                    $stmt->bind_param("ii", $post_id, $user_id);
                    if ($stmt->execute()) {
                        $message = 'Post deleted successfully!';
                        $message_type = 'success';
                    } else {
                        $message = 'Error deleting post.';
                        $message_type = 'error';
                    }
                    $stmt->close();
                }
                break;
        }
        
        $conn->close();
    }
}

// Get all posts for current user
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, title, content, created_at, updated_at FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$posts = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Get post for editing
$edit_post = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    foreach ($posts as $post) {
        if ($post['id'] == $edit_id) {
            $edit_post = $post;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Social Network</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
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
            <div class="nav-user">
                <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="dashboard-container">
        <div class="dashboard-content">
            <h1>My Posts</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Create/Edit Form -->
            <div class="card">
                <h2><?php echo $edit_post ? 'Edit Post' : 'Create New Post'; ?></h2>
                <form method="POST" action="" class="post-form">
                    <input type="hidden" name="action" value="<?php echo $edit_post ? 'update' : 'create'; ?>">
                    <?php if ($edit_post): ?>
                        <input type="hidden" name="post_id" value="<?php echo $edit_post['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <input type="text" 
                               name="title" 
                               class="form-input" 
                               placeholder="Post Title"
                               value="<?php echo htmlspecialchars($edit_post['title'] ?? ''); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="content" 
                                  class="form-textarea" 
                                  placeholder="Post Content"
                                  rows="5"
                                  required><?php echo htmlspecialchars($edit_post['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <?php if ($edit_post): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_post ? 'Update Post' : 'Create Post'; ?>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Posts List -->
            <div class="posts-section">
                <h2>Your Posts (<?php echo count($posts); ?>)</h2>
                
                <?php if (empty($posts)): ?>
                    <div class="card">
                        <p class="empty-state">No posts yet. Create your first post above!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="card post-card">
                            <div class="post-header">
                                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                                <div class="post-actions">
                                    <a href="?edit=<?php echo $post['id']; ?>" class="btn btn-small btn-primary">Edit</a>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                            <p class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                            <div class="post-meta">
                                <small>Created: <?php echo date('F j, Y g:i A', strtotime($post['created_at'])); ?></small>
                                <?php if ($post['updated_at'] != $post['created_at']): ?>
                                    <small>Updated: <?php echo date('F j, Y g:i A', strtotime($post['updated_at'])); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

