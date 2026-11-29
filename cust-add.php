<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_admin();

$pageTitle = 'Add Customer';
$currentPage = 'cust-add';

$errors = [];
$successUser = null;
$formData = [
    'userName' => '',
    'firstName' => '',
    'lastName' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'userName' => trim((string) ($_POST['userName'] ?? '')),
        'password' => (string) ($_POST['password'] ?? ''),
        'firstName' => trim((string) ($_POST['firstName'] ?? '')),
        'lastName' => trim((string) ($_POST['lastName'] ?? '')),
    ];

    $errors = validate_customer($formData);

    if (count($errors) === 0) {
        $checkStmt = $pdo->prepare('SELECT userId FROM USER WHERE userName = :userName');
        $checkStmt->execute([':userName' => $formData['userName']]);
        if ($checkStmt->fetch() !== false) {
            $errors['userName'] = 'That username is already in use.';
        }
    }

    if (count($errors) === 0) {
        $passwordHash = password_hash($formData['password'], PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $insertUser = $pdo->prepare(
                'INSERT INTO USER (userName, password, firstName, lastName, role)
                 VALUES (:userName, :password, :firstName, :lastName, :role)'
            );
            $insertUser->execute([
                ':userName' => $formData['userName'],
                ':password' => $passwordHash,
                ':firstName' => $formData['firstName'],
                ':lastName' => $formData['lastName'],
                ':role' => 'Customer',
            ]);

            $newUserId = (int) $pdo->lastInsertId();

            $insertAccount = $pdo->prepare(
                'INSERT INTO ACCOUNT (userId, accountType, points)
                 VALUES (:userId, :accountType, :points)'
            );
            $insertAccount->execute([
                ':userId' => $newUserId,
                ':accountType' => 'Miles',
                ':points' => 0,
            ]);

            $pdo->commit();

            $successUser = [
                'userId' => $newUserId,
                'userName' => $formData['userName'],
                'firstName' => $formData['firstName'],
                'lastName' => $formData['lastName'],
                'role' => 'Customer',
                'points' => 0,
            ];

            $formData = [
                'userName' => '',
                'firstName' => '',
                'lastName' => '',
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['form'] = 'Unable to create the customer right now. Please try again.';
        }
    }

    // Never keep the submitted password in form state.
    unset($formData['password']);
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Add Customer</h1>
        <p>Create a new Customer user and linked Miles account.</p>

        <?php if ($successUser !== null): ?>
            <div class="alert alert-success" role="alert">
                <p class="mb-2">Customer created successfully. The password was stored as a hash and is not shown here.</p>
                <ul class="mb-0">
                    <li>User ID: <?php echo (int) $successUser['userId']; ?></li>
                    <li>Username: <?php echo e($successUser['userName']); ?></li>
                    <li>Name: <?php echo e($successUser['firstName'] . ' ' . $successUser['lastName']); ?></li>
                    <li>Role: <?php echo e($successUser['role']); ?></li>
                    <li>Starting points: <?php echo e(number_format((int) $successUser['points'])); ?></li>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger" role="alert">
                <p class="mb-2">Please correct the following errors:</p>
                <ul class="mb-0">
                    <?php foreach ($errors as $message): ?>
                        <li><?php echo e($message); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8 col-lg-6">
                <form action="cust-add.php" method="post" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label" for="userName">Username</label>
                        <input class="form-control<?php echo isset($errors['userName']) ? ' is-invalid' : ''; ?>"
                               type="text" id="userName" name="userName" required maxlength="100"
                               value="<?php echo e($formData['userName']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control<?php echo isset($errors['password']) ? ' is-invalid' : ''; ?>"
                               type="password" id="password" name="password" required minlength="6" maxlength="72"
                               autocomplete="new-password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="firstName">First Name</label>
                        <input class="form-control<?php echo isset($errors['firstName']) ? ' is-invalid' : ''; ?>"
                               type="text" id="firstName" name="firstName" required maxlength="100"
                               value="<?php echo e($formData['firstName']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="lastName">Last Name</label>
                        <input class="form-control<?php echo isset($errors['lastName']) ? ' is-invalid' : ''; ?>"
                               type="text" id="lastName" name="lastName" required maxlength="100"
                               value="<?php echo e($formData['lastName']); ?>">
                    </div>

                    <button class="btn btn-primary me-2" type="submit">Add Customer</button>
                    <a class="btn btn-outline-secondary" href="card-list.php">Cancel</a>
                </form>
            </div>
        </div>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
