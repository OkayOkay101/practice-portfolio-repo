<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user information from session
$username = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logged In</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f5f5f5;
            padding: 50px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .welcome {
            font-size: 1.2em;
            margin-bottom: 30px;
        }
        .logout-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #d32f2f;
        }
        .links {
            margin-top: 30px;
        }
        .links a {
            display: inline-block;
            margin: 0 10px;
            color: #2196F3;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✓ Successfully Logged In</h1>
        
        <div class="welcome">
            Welcome back, <strong><?= htmlspecialchars($username) ?></strong>!
        </div>
        
        <form method="post">
            <button type="submit" name="logout" class="logout-btn">Log Out</button>
        </form>
        
        <div class="links">
            <a href="dashboard.php">Go to Dashboard</a>
            <a href="index.php">Visit Homepage</a>
        </div>
    </div>
    
    <?php
    // Handle logout
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: login.php?loggedout=1");
        exit();
    }
    ?>
</body>
</html>