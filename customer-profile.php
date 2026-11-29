<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_customer();

$pageTitle = 'My Profile';
$currentPage = 'profile';

// Always use the logged-in session user. Ignore any URL user parameters.
$userId = current_user_id();

$stmt = $pdo->prepare(
    'SELECT u.userId, u.userName, u.firstName, u.lastName, u.role,
            a.accountId, a.accountType, a.points
     FROM USER u
     INNER JOIN ACCOUNT a ON a.userId = u.userId
     WHERE u.userId = :userId'
);
$stmt->execute([':userId' => $userId]);
$profile = $stmt->fetch();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">My Profile</h1>
        <p>Your account information is shown below. This page is read only.</p>

        <?php if ($profile === false): ?>
            <p class="alert alert-warning">No account record was found for your user.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row">Username</th>
                            <td><?php echo e($profile['userName']); ?></td>
                        </tr>
                        <tr>
                            <th scope="row">First Name</th>
                            <td><?php echo e($profile['firstName']); ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Last Name</th>
                            <td><?php echo e($profile['lastName']); ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Role</th>
                            <td><?php echo e($profile['role']); ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Account Type</th>
                            <td><?php echo e($profile['accountType']); ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Available Reward Points</th>
                            <td><?php echo e(number_format((int) $profile['points'])); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
