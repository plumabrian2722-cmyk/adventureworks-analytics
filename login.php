<?php
require __DIR__ . '/auth.php';

if (adventureworks_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (adventureworks_attempt_login($username, $password)) {
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | AdventureWorks Analytics</title>
    <link rel="stylesheet" href="style.css?v=2">
    <style>
        .auth-shell {
            display: grid !important;
        }

        .auth-metrics {
            display: grid !important;
        }
    </style>
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-panel auth-hero">
            <div class="brand-block auth-brand">
                <p class="brand-kicker">Secure Access</p>
                <h1 class="auth-brand-title">AdventureWorks</h1>
                <p class="brand-copy">A cleaner analytics workspace for products, revenue, and customer trends.</p>
                <div class="auth-badges" aria-label="Login highlights">
                    <span class="auth-badge">Internal portal</span>
                    <span class="auth-badge">Secure session</span>
                    <span class="auth-badge">Read-only reports</span>
                </div>
            </div>

            <div class="auth-metrics">
                <article class="auth-metric">
                    <span>Products</span>
                    <strong>Catalog</strong>
                    <p>Browse product performance in a focused layout.</p>
                </article>
                <article class="auth-metric warm">
                    <span>Sales</span>
                    <strong>Revenue</strong>
                    <p>Review the highest-value records and trends.</p>
                </article>
                <article class="auth-metric success">
                    <span>Customers</span>
                    <strong>Audience</strong>
                    <p>Check customer coverage and value segments.</p>
                </article>
            </div>

            <div class="sidebar-note auth-note">
                <span class="status-dot"></span>
                <div>
                    <strong>Protected workspace</strong>
                    <p>Use the dashboard account to access all reports.</p>
                </div>
            </div>
        </section>

        <section class="auth-card auth-form-card">
            <div class="auth-form-header">
                <p class="eyebrow">Sign In</p>
                <h2>Welcome back</h2>
                <p class="auth-copy">Enter your dashboard credentials to continue into the AdventureWorks analytics workspace.</p>
            </div>

            <?php if ($error !== '') { ?>
                <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="POST" class="auth-form">
                <label>
                    <span>Username</span>
                    <input type="text" name="username" autocomplete="username" placeholder="admin" required>
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="current-password" placeholder="adventureworks" required>
                </label>
                <button type="submit" class="auth-button">Sign in</button>
            </form>

            <div class="auth-hint">
                Demo login: <strong>admin</strong> / <strong>adventureworks</strong>
            </div>
        </section>
    </main>
</body>
</html>
