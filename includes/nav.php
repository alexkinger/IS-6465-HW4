<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/authorization.php';

$currentPage = $currentPage ?? '';
$loggedIn = is_logged_in();
$role = current_role();
?>
    <nav class="site-nav border-bottom bg-white">
        <div class="container d-flex align-items-center justify-content-between py-3">
            <a class="site-brand" href="<?php echo $loggedIn ? 'card-list.php' : 'login.php'; ?>">AirAsia Rewards</a>
            <div class="site-links">
                <?php if (!$loggedIn): ?>
                    <a class="<?php echo $currentPage === 'login' ? 'active' : ''; ?>" href="login.php"<?php echo $currentPage === 'login' ? ' aria-current="page"' : ''; ?>>Login</a>
                <?php else: ?>
                    <a class="<?php echo $currentPage === 'list' ? 'active' : ''; ?>" href="card-list.php"<?php echo $currentPage === 'list' ? ' aria-current="page"' : ''; ?>>Gift Card List</a>
                    <?php if (is_admin()): ?>
                        <a class="<?php echo $currentPage === 'add' ? 'active' : ''; ?>" href="card-add.php"<?php echo $currentPage === 'add' ? ' aria-current="page"' : ''; ?>>Add Gift Card</a>
                        <a class="<?php echo $currentPage === 'cust-add' ? 'active' : ''; ?>" href="cust-add.php"<?php echo $currentPage === 'cust-add' ? ' aria-current="page"' : ''; ?>>Add Customer</a>
                    <?php endif; ?>
                    <?php if (is_customer()): ?>
                        <a class="<?php echo $currentPage === 'profile' ? 'active' : ''; ?>" href="customer-profile.php"<?php echo $currentPage === 'profile' ? ' aria-current="page"' : ''; ?>>My Profile</a>
                    <?php endif; ?>
                    <?php if (is_customer() || is_admin()): ?>
                        <a class="<?php echo $currentPage === 'redeem' ? 'active' : ''; ?>" href="redeem.php"<?php echo $currentPage === 'redeem' ? ' aria-current="page"' : ''; ?>>Redeem</a>
                    <?php endif; ?>
                    <span class="text-muted small">Signed in as <?php echo htmlspecialchars(current_username(), ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>)</span>
                    <a href="logout.php">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
