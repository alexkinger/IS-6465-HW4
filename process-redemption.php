<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_redemption_role();

$pageTitle = 'Redemption Confirmation';
$currentPage = 'redeem';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: redeem.php');
    exit;
}

$userId = current_user_id();
$cardId = validate_card_id($_POST['card_id'] ?? null);

if ($cardId === null) {
    header('Location: redeem.php?error=card');
    exit;
}

$accountStmt = $pdo->prepare(
    'SELECT accountId, points
     FROM ACCOUNT
     WHERE userId = :userId'
);
$accountStmt->execute([':userId' => $userId]);
$account = $accountStmt->fetch();

if ($account === false) {
    header('Location: redeem.php?error=1');
    exit;
}

$cardStmt = $pdo->prepare(
    'SELECT cardId, cardName, cardType, cardValue, points
     FROM GIFTCARD
     WHERE cardId = :cardId'
);
$cardStmt->execute([':cardId' => $cardId]);
$card = $cardStmt->fetch();

if ($card === false) {
    header('Location: redeem.php?error=card');
    exit;
}

$requiredPoints = (int) $card['points'];
$availablePoints = (int) $account['points'];

if ($availablePoints < $requiredPoints) {
    header('Location: redeem.php?card_id=' . $cardId . '&error=points');
    exit;
}

$updatedPoints = null;

try {
    $pdo->beginTransaction();

    // Re-read account points inside the transaction.
    $lockedAccountStmt = $pdo->prepare(
        'SELECT accountId, points
         FROM ACCOUNT
         WHERE userId = :userId'
    );
    $lockedAccountStmt->execute([':userId' => $userId]);
    $lockedAccount = $lockedAccountStmt->fetch();

    if ($lockedAccount === false || (int) $lockedAccount['points'] < $requiredPoints) {
        $pdo->rollBack();
        header('Location: redeem.php?card_id=' . $cardId . '&error=points');
        exit;
    }

    $insertRedeem = $pdo->prepare(
        'INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed)
         VALUES (:date, :accountId, :cardId, :pointsRedeemed)'
    );
    $insertRedeem->execute([
        ':date' => date('Y-m-d H:i:s'),
        ':accountId' => (int) $lockedAccount['accountId'],
        ':cardId' => (int) $card['cardId'],
        ':pointsRedeemed' => $requiredPoints,
    ]);

    $newPoints = (int) $lockedAccount['points'] - $requiredPoints;
    $updatePoints = $pdo->prepare(
        'UPDATE ACCOUNT
         SET points = :points
         WHERE accountId = :accountId'
    );
    $updatePoints->execute([
        ':points' => $newPoints,
        ':accountId' => (int) $lockedAccount['accountId'],
    ]);

    $pdo->commit();
    $updatedPoints = $newPoints;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: redeem.php?error=1');
    exit;
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Redemption Successful</h1>
        <p class="alert alert-success">Your gift card was redeemed and your points were updated.</p>

        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th scope="row">Gift Card</th>
                        <td><?php echo e($card['cardName']); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Card Value</th>
                        <td>$<?php echo e(number_format((float) $card['cardValue'], 2)); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Points Redeemed</th>
                        <td><?php echo e(number_format($requiredPoints)); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Updated Point Balance</th>
                        <td><?php echo e(number_format((int) $updatedPoints)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a class="btn btn-primary me-2" href="redeem.php">Redeem Another Gift Card</a>
        <?php if (is_customer()): ?>
            <a class="btn btn-outline-secondary me-2" href="customer-profile.php">View My Profile</a>
        <?php endif; ?>
        <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
