<?php
require_once('auth_check.php'); 
//session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['e_mail'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['e_mail'];

// Get user information
$user_query = "SELECT * FROM register_account WHERE email = '$user_email'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get user's reported items using email
$items_query = "SELECT * FROM items WHERE user_email = '$user_email' ORDER BY date_reported DESC";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Find-Hub</title>
    <link rel="stylesheet" type="text/css" href="form.css">
   <link rel="stylesheet" type="text/css" href="../Frontend/user_dashboard.css">

    </head>
<body>
    <div class="dashboard-wrapper">
        <!-- Header -->
        <div class="header-bar">
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>!</h1>
                <p>Email: <?php echo htmlspecialchars($user_email); ?></p>
                <p>Manage your reported lost and found items</p>
            </div>
            <div class="action-buttons">
                <a href="report_item.php" class="btn-action btn-report">+ Report New Item</a>
                <a href="http://localhost/Findhub/crud/browse_items.php" class="btn-action btn-report">Browse Items</a>
                <a href="logout.php" class="btn-action btn-logout">Logout</a>                
            </div>
        </div>
        
        <!-- My Items Section -->
        <h2 class="section-title">My Reported Items</h2>
        
        <?php if (mysqli_num_rows($items_result) > 0): ?>
            <div class="items-container">
                <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                    <div class="item-card">
                        <!-- Item Image -->
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="../Uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 class="item-image">
                        <?php else: ?>
                            <div class="no-image">
                                <span>No Image Available</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="item-content">
                            <!-- Item Header -->
                            <div class="item-header">
                                <h3 class="item-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <div>
                                    <span class="badge badge-<?php echo $item['item_type']; ?>">
                                        <?php echo ucfirst($item['item_type']); ?>
                                    </span>
                                    <span class="badge badge-<?php echo $item['status']; ?>" style="margin-left: 5px;">
                                        <?php echo ucfirst($item['status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Item Details -->
                            <div class="item-details">
                                <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                                <p><strong>📞 Contact:</strong> <?php echo htmlspecialchars($item['contact_info']); ?></p>
                                
                                <div class="description-text">
                                    <strong>📝 Description:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                                </div>
                                
                                <div class="date-info">
                                    Reported on: <?php echo date('F j, Y', strtotime($item['date_reported'])); ?>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="item-actions">
                                <a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn-small btn-edit">Edit</a>
                                <a href="delete_item.php?id=<?php echo $item['id']; ?>" 
                                   class="btn-small btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No Items Reported Yet</h3>
                <p>You haven't reported any lost or found items yet. Start by reporting your first item!</p>
                <a href="report_item.php" class="btn-action btn-report">Report Your First Item</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>