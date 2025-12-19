<?php
session_start();
include('connection.php');

// Check if admin is logged in
if (!isset($_SESSION['e_mail']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if email is provided
if (!isset($_GET['em'])) {
    header("Location: display.php");
    exit();
}

$email = mysqli_real_escape_string($conn, $_GET['em']);

// Get user details
$user_query = "SELECT * FROM register_account WHERE email = '$email'";
$user_result = mysqli_query($conn, $user_query);

if (mysqli_num_rows($user_result) != 1) {
    header("Location: display.php?error=User not found");
    exit();
}

$user = mysqli_fetch_assoc($user_result);

// Get user's reported items count
$items_query = "SELECT COUNT(*) as item_count FROM items WHERE user_email = '$email'";
$items_result = mysqli_query($conn, $items_query);
$items_data = mysqli_fetch_assoc($items_result);
$item_count = $items_data['item_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - Find-Hub</title>
    <link rel="stylesheet" type="text/css" href="../Frontend/view_user.css">
</head>
<body>
    <div class="user-container">
        <!-- User Header -->
        <div class="user-header">
            <div class="user-avatar">
                <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
            </div>
            <h1 class="user-name"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h1>
            <p class="user-email"><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        
        <!-- User Information -->
        <div class="user-content">
            <div class="info-grid">
                <div class="info-card">
                    <span class="info-label">Phone Number</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['phone_number'] ?? 'Not provided'); ?></span>
                </div>
                
                <div class="info-card">
                    <span class="info-label">Role</span>
                    <span class="badge role-<?php echo $user['role']; ?>">
                        <?php echo ucfirst($user['role']); ?>
                    </span>
                </div>
                
                <div class="info-card">
                    <span class="info-label">Status</span>
                    <span class="badge status-<?php echo $user['status']; ?>">
                        <?php echo ucfirst($user['status']); ?>
                    </span>
                </div>
                
                <div class="info-card">
                    <span class="info-label">Member Since</span>
                    <span class="info-value">
                        <?php echo isset($user['created_at']) ? date('F j, Y', strtotime($user['created_at'])) : 'N/A'; ?>
                    </span>
                </div>
            </div>
            
            <!-- User Statistics -->
            <div class="stats-section">
                <h3 style="color: rgb(2, 132, 89); margin-bottom: 20px; text-align: center;">User Activity</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $item_count; ?></div>
                        <div class="stat-label">Items Reported</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">
                            <?php 
                            // Get active items count
                            $active_items_query = "SELECT COUNT(*) as active_count FROM items 
                                                   WHERE user_email = '$email' AND status = 'open'";
                            $active_items_result = mysqli_query($conn, $active_items_query);
                            $active_items = mysqli_fetch_assoc($active_items_result);
                            echo $active_items['active_count'];
                            ?>
                        </div>
                        <div class="stat-label">Active Items</div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="display.php" class="btn btn-back">← Back to Users</a>
                
                <?php if ($user['role'] != 'admin'): ?>
                    <a href="update_form.php?em=<?php echo urlencode($user['email']); ?>" 
                       class="btn btn-edit">✏️ Edit User</a>
                    
                    <?php if ($user['status'] == 'active'): ?>
                        <a href="block_user.php?em=<?php echo urlencode($user['email']); ?>&action=block" 
                           class="btn btn-block"
                           onclick="return confirm('Are you sure you want to BLOCK this user?')">🚫 Block User</a>
                    <?php elseif ($user['status'] == 'blocked'): ?>
                        <a href="block_user.php?em=<?php echo urlencode($user['email']); ?>&action=unblock" 
                           class="btn btn-unblock"
                           onclick="return confirm('Are you sure you want to UNBLOCK this user?')">✅ Unblock User</a>
                    <?php elseif ($user['status'] == 'inactive'): ?>
                        <a href="block_user.php?em=<?php echo urlencode($user['email']); ?>&action=activate" 
                           class="btn btn-unblock"
                           onclick="return confirm('Are you sure you want to ACTIVATE this user?')">▶️ Activate User</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Confirm before blocking/unblocking
        document.querySelectorAll('.btn-block, .btn-unblock').forEach(button => {
            button.addEventListener('click', function(e) {
                const action = this.classList.contains('btn-block') ? 'block' : 
                             this.classList.contains('btn-unblock') ? 'unblock/activate' : '';
                
                if (!confirm(`Are you sure you want to ${action} this user?`)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>