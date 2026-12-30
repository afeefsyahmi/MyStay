<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if ($loggedInUser = currentUser()) {
    if (($loggedInUser['role'] ?? '') === 'Property Owner') {
        header('Location: owner-dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$error = '';
$selectedRole = $_POST['role'] ?? ($_GET['role'] ?? 'Student');
if ($selectedRole !== 'Property Owner') {
    $selectedRole = 'Student';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['role'] !== $selectedRole) {
            $error = 'This account is registered as a ' . $user['role'] . '. Please switch the role selector above to sign in.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['full_name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'role' => $user['role'],
            ];
            if ($user['role'] === 'Property Owner') {
                header('Location: owner-dashboard.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        }
    } else {
        $error = 'Invalid email address or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyStay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=4">
</head>

<body class="auth-page">
    <header class="auth-topbar">
        <div class="container auth-topbar-inner">
            <a href="index.php" class="logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                MyStay
            </a>
            <a href="index.php" class="back-link">&larr; Back to home</a>
        </div>
    </header>
    <main class="auth-wrapper">
        <aside class="auth-left-panel">
            <div>
                <h1 class="auth-panel-title">A better place to begin.</h1>
                <p class="auth-panel-subtitle">Your university journey deserves a place that feels like home.</p>
            </div>
            <div class="auth-panel-image">
                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" alt="Student Bedroom">
            </div>
            <div class="auth-panel-footer">
                <h3>Find. Compare. Move in.</h3>
                <p>Student-friendly homes. Transparent move-in costs.</p>
            </div>
        </aside>
        <section class="auth-right-panel">
            <div class="auth-form-box">
                <h2 class="auth-heading">Welcome back</h2>
                <p class="auth-subheading">Sign in to access your MyStay workspace.</p>
                <?php if ($error !== ''): ?><p class="auth-error-msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                <form method="POST">
                    <div class="auth-field">
                        <label>Sign in as</label>
                        <div class="role-selector">
                            <label class="role-option <?= $selectedRole === 'Student' ? 'active' : '' ?>" id="loginRoleStudent">
                                <input type="radio" name="role" value="Student" <?= $selectedRole === 'Student' ? 'checked' : '' ?>>
                                <span>Student</span>
                            </label>
                            <label class="role-option <?= $selectedRole === 'Property Owner' ? 'active' : '' ?>" id="loginRoleOwner">
                                <input type="radio" name="role" value="Property Owner" <?= $selectedRole === 'Property Owner' ? 'checked' : '' ?>>
                                <span>Property Owner</span>
                            </label>
                        </div>
                    </div>
                    <div class="auth-field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="auth-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary auth-submit-btn">Login</button>
                </form>
                <p class="auth-switch-text">Don't have an account? <a href="register.php" class="auth-inline-link">Register account</a></p>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('input[name="role"]').forEach(r => {
            r.addEventListener('change', () => {
                document.getElementById('loginRoleStudent').classList.toggle('active', r.value === 'Student' && r.checked);
                document.getElementById('loginRoleOwner').classList.toggle('active', r.value === 'Property Owner' && r.checked);
            });
        });
    </script>
</body>

</html>