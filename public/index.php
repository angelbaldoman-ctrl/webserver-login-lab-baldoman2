<?php
/**
 * Login Page
 * Simple Login System - public/index.php
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// If already logged in, skip straight to the dashboard.
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$usernameValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $usernameValue = trim($_POST['username'] ?? '');
    $password      = $_POST['password'] ?? '';

    // ---- Input validation --------------------------------------------
    if ($usernameValue === '') {
        $errors[] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $usernameValue)) {
        $errors[] = 'Username may only contain letters, numbers, and underscores (3-50 characters).';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    // ---- Authentication -------------------------------------------------
    if (empty($errors)) {
        try {
            $pdo = getDBConnection();

            // Parameterized query (prevents SQL injection)
            $stmt = $pdo->prepare(
                'SELECT id, username, password, fullname FROM users WHERE username = :username LIMIT 1'
            );
            $stmt->bindParam(':username', $usernameValue, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session ID on privilege change to prevent session fixation
                session_regenerate_id(true);

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['fullname'];

                header('Location: dashboard.php');
                exit;
            } else {
                // Generic message on purpose: don't reveal whether the
                // username or the password was the incorrect part.
                $errors[] = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            error_log('Login query failed: ' . $e->getMessage());
            $errors[] = 'A system error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Login System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>Simple Login System</h1>
        <p class="subtitle">System Integration and Architecture 1</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="index.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50"
                       value="<?php echo htmlspecialchars($usernameValue, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" maxlength="255" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="login" class="btn btn-primary">Login</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>

        <p class="hint">Test accounts: <code>admin</code> / <code>studentA</code> / <code>studentB</code></p>
    </div>
</body>
</html>
