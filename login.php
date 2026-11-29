<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/auth.php';

start_app_session();

if (is_logged_in()) {
    header('Location: card-list.php');
    exit;
}

$pageTitle = 'Login';
$currentPage = 'login';
$errorMessage = null;

if (!empty($_GET['error'])) {
    $errorMessage = 'Invalid username or password.';
}
if (!empty($_GET['logged_out'])) {
    $infoMessage = 'You have been logged out.';
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Login</h1>
        <p>Sign in to manage or redeem AirAsia Rewards gift cards.</p>

        <?php if (!empty($infoMessage)): ?>
            <p class="alert alert-info"><?php echo e($infoMessage); ?></p>
        <?php endif; ?>

        <?php if ($errorMessage !== null): ?>
            <p class="alert alert-danger"><?php echo e($errorMessage); ?></p>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8 col-lg-6">
                <form action="authenticate.php" method="post">
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" type="text" id="username" name="username" required maxlength="100" autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
                    </div>

                    <button class="btn btn-primary" type="submit">Login</button>
                </form>
            </div>
        </div>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
