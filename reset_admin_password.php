<?php
require_once 'config/database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Database connection failed.\n");
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if (empty($username) || empty($new_password)) {
        $error = "Please fill in all fields.";
    } else {
        // Find user by username
        $query = "SELECT user_id, username, role FROM users WHERE username = ? AND role IN ('admin', 'manager')";
        $stmt = $db->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Update password
            $user_obj = new User($db);
            $user_obj->user_id = $user['user_id'];
            $user_obj->password = $new_password;
            
            if ($user_obj->changePassword()) {
                $success = "Password reset successfully for user: {$username}";
            } else {
                $error = "Failed to reset password.";
            }
        } else {
            $error = "Admin/Manager user not found: {$username}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Reset Admin/Manager Password</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Admin/Manager Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                                <div class="form-text">Enter the username of the admin or manager account</div>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Reset Password</button>
                            <a href="login.php" class="btn btn-secondary">Back to Login</a>
                        </form>
                        
                        <hr>
                        <h5>Available Admin Accounts:</h5>
                        <?php
                        $query = "SELECT username, email, role FROM users WHERE role IN ('admin', 'manager') ORDER BY username";
                        $stmt = $db->prepare($query);
                        $stmt->execute();
                        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                        <ul class="list-group">
                            <?php foreach ($admins as $admin): ?>
                                <li class="list-group-item">
                                    <strong><?php echo htmlspecialchars($admin['username']); ?></strong> 
                                    (<?php echo htmlspecialchars($admin['role']); ?>) - 
                                    <?php echo htmlspecialchars($admin['email']); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>