<?php
session_start();

// If user is still logged in, log them out
if (isset($_SESSION['e_mail'])) {
    session_unset();
    session_destroy();
}

// Get error message from URL if any
$error_type = isset($_GET['type']) ? $_GET['type'] : 'blocked';
$messages = [
    'blocked' => [
        'title' => 'Account Blocked',
        'message' => 'Your account has been BLOCKED by the administrator.',
        'icon' => '🚫',
        'details' => 'You cannot access any features of Find-Hub.'
    ],
    'inactive' => [
        'title' => 'Account Deactivated',
        'message' => 'Your account has been DEACTIVATED.',
        'icon' => '⏸️',
        'details' => 'Your account is no longer active.'
    ],
    'deleted' => [
        'title' => 'Account Not Found',
        'message' => 'Your account could not be found.',
        'icon' => '❓',
        'details' => 'The account may have been removed.'
    ]
];

$page_info = $messages[$error_type] ?? $messages['blocked'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Restricted - Find-Hub</title>
    <link rel="stylesheet" type="text/css" href="form.css">
    <style>
        body {
            background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .blocked-container {
            background: white;
            max-width: 500px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            text-align: center;
        }
        
        .blocked-header {
            background: #ff6b6b;
            color: white;
            padding: 40px 20px;
        }
        
        .blocked-icon {
            font-size: 5em;
            margin-bottom: 20px;
        }
        
        .blocked-title {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .blocked-content {
            padding: 40px;
        }
        
        .message-box {
            background: #fff5f5;
            border-left: 5px solid #ff6b6b;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
            border-radius: 5px;
        }
        
        .message-box h3 {
            color: #c92a2a;
            margin-bottom: 10px;
        }
        
        .actions {
            margin-top: 30px;
        }
        
        .action-btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-contact {
            background: #ff6b6b;
            color: white;
        }
        
        .btn-home {
            background: #3aaf9f;
            color: white;
        }
        
        .btn-contact:hover, .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .admin-contact {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 0.9em;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="blocked-container">
        <div class="blocked-header">
            <div class="blocked-icon"><?php echo $page_info['icon']; ?></div>
            <h1 class="blocked-title"><?php echo $page_info['title']; ?></h1>
        </div>
        
        <div class="blocked-content">
            <div class="message-box">
                <h3><?php echo $page_info['message']; ?></h3>
                <p><?php echo $page_info['details']; ?></p>
                
                <?php if ($error_type == 'blocked'): ?>
                    <p><strong>Reason for blocking:</strong> Violation of terms of service or suspicious activity.</p>
                <?php elseif ($error_type == 'inactive'): ?>
                    <p><strong>Possible reasons:</strong>  prolonged inactivity.</p>
                <?php endif; ?>
            </div>
            
            <div class="actions">
                <a href="mailto:admin@findhub.com" class="action-btn btn-contact">✉️ Contact Administrator</a>
                <a href="../Frontend/index.html" class="action-btn btn-home">🏠 Go to Homepage</a>
            </div>
            
            <div class="admin-contact">
                <p><strong>Administrator Contact:</strong> admin@findhub.com</p>
                <p><strong>Support Hours:</strong> Monday-Friday, 9 AM - 5 PM</p>
            </div>
        </div>
    </div>
</body>
</html>