<?php
/**
 * Dashboard Page
 * Simple Login System - public/dashboard.php
 */

session_start();

// Protect this page: redirect unauthenticated users back to login.
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$fullname = htmlspecialchars($_SESSION['fullname'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Simple Login System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, <?php echo $username; ?></h1>
        <p class="subtitle">Simple Login System</p>
        <p class="subtitle">System Integration and Architecture 1</p>

        <div class="user-card">
            <p><strong>Full Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>Username:</strong> <?php echo $username; ?></p>
        </div>

        <form action="logout.php" method="POST">
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</body>
</html>
