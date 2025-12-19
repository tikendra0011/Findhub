<?php
session_start();

//Checking for the erroe message during authentication 

if (isset($_GET['error'])) {
    $error_message = urldecode($_GET['error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="form.css">
    <title>Login Form</title>
</head>
<style>
        .status-message {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .status-blocked {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-inactive {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status-deleted {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
    </style>
</head>
<body>
    <div class="container" style="position: relative; padding-top: 20px;">

      <!-- For back Button -->
        <a href="http://localhost/Findhub/Frontend/index.html" style="text-decoration: none; color: red; position: absolute; top: 10px; left: 15px;">
                <h3>X</h3>
        </a>

        <form action="#" method="post">
            <div class="title">
                Login 
            </div>
            
            <!-- Display Status Messages -->
            <?php if (isset($error_message)): ?>
                <div class="status-message status-<?php echo (strpos($error_message, 'blocked') !== false) ? 'blocked' : 'inactive'; ?>">
                    ⚠️ <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
           

            <div class="form">
                <div class="input_field">
                    <label>Email</label>
                    <input type="email" name="email" class="input" placeholder="Email" required>
                </div>

                <div class="input_field">
                    <label>Password</label>
                    <input type="password" name="password" class="input" placeholder="Password" required>
                </div>

                <div class="input_field">
                    <input type="submit" value="Login" class="btn" name="login">
                </div>

                <div style="text-align: center; margin-top: 15px;">
                    New Member ? <a href="form.php" class="link">Sign Up Here</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
<body>

             

<?php
include("connection.php");

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // 1. Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!');</script>";
        exit;
    }

    // 2. Prepared statement to fetch user
    $stmt = $conn->prepare("SELECT password, role, status FROM register_account WHERE email = ?");
    if ($stmt === false) {
        echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 3. Check if user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hashedPassword = $row['password'];
        $role = $row['role'];
        $status = $row['status'] ?? 'active';


         // 4. Check user status BEFORE password verification
        if ($status == 'blocked') {
            echo "<script>
                alert(' Your account has been BLOCKED by administrator.\\nPlease contact support for assistance.');
                window.location.href = 'login.php?error=Account blocked by administrator';
            </script>";
            exit;
        }
        
        if ($status == 'inactive') {
            echo "<script>
                alert('Your account has been DEACTIVATED.\\nPlease contact administrator to reactivate your account.');
                window.location.href = 'login.php?error=Account deactivated';
            </script>";
            exit;
        }

        // 4. Verify password
        if (password_verify($pass, $hashedPassword)) {
        
            $_SESSION['e_mail'] = $email;
            $_SESSION['role']   = $role;
            $_SESSION['status'] = $status;


            // Role-based redirect
            
            if ($role === 'admin') {
                header("Location: display.php");
            } else {
                header("Location: user_dashboard.php");  // Redirect to dashboard
            }
            exit();

        } else {
            echo "<script>alert('Invalid email or password!');</script>";
        }
    } else {
        echo "<script>alert('Invalid email or password!');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>