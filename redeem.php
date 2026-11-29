<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_redemption_role();

$pageTitle = 'Redeem Gift Card';
$currentPage = 'redeem';

$userId = current_user_id();

$accountStmt = $pdo->prepare(
    'SELECT accountId, points
     FROM ACCOUNT
     WHERE userId = :userId'
);
$accountStmt->execute([':userId' => $userId]);
$account = $accountStmt->fetch();

$errorMessage = null;
if (!empty($_GET['error'])) {
    if ($_GET['error'] === 'points') {
        $errorMessage = 'You do not have enough available points to redeem that gift card. No redemption was created and your points were not changed.';
    } elseif ($_GET['error'] === 'card') {
        $errorMessage = 'The selected gift card could not be found.';
    } else {
        $errorMessage = 'The redemption could not be completed. Please try again.';
    }
}

$selectedCard = null;
$cardId = validate_card_id($_GET['card_id'] ?? null);
if ($cardId !== null) {
    $cardStmt = $pdo->prepare(
        'SELECT cardId, cardName, cardType, cardValue, points
         FROM GIFTCARD
         WHERE cardId = :cardId'
    );
    $cardStmt->execute([':cardId' => $cardId]);
    $selectedCard = $cardStmt->fetch();
    if ($selectedCard === false) {
        $selectedCard = null;
        $errorMessage = 'The selected gift card could not be found.';
    }
}

$cards = [];
if ($selectedCard === null) {
    $listStmt = $pdo->query(
        'SELECT cardId, cardName, cardType, cardValue, points
         FROM GIFTCARD
         ORDER BY cardId'
    );
    $cards = $listStmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Redeem Gift Card</h1>

        <?php if ($account === false): ?>
            <p class="alert alert-warning">No reward account was found for your user.</p>
        <?php else: ?>
            <p>Available reward points: <strong><?php echo e(number_format((int) $account['points'])); ?></strong></p>

            <?php if ($errorMessage !== null): ?>
                <p class="alert alert-danger"><?php echo e($errorMessage); ?></p>
            <?php endif; ?>

            <?php if ($selectedCard !== null): ?>
                <h2 class="h4 mb-3">Confirm Redemption</h2>
                <p>Review the gift card details, then confirm to redeem.</p>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th scope="row">Card Name</th>
                                <td><?php echo e($selectedCard['cardName']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Card Value</th>
                                <td>$<?php echo e(number_format((float) $selectedCard['cardValue'], 2)); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Points Required</th>
                                <td><?php echo e(number_format((int) $selectedCard['points'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Your Available Points</th>
                                <td><?php echo e(number_format((int) $account['points'])); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if ((int) $account['points'] < (int) $selectedCard['points']): ?>
                    <p class="alert alert-warning">You do not have enough points for this gift card.</p>
                    <a class="btn btn-outline-secondary" href="redeem.php">Choose another gift card</a>
                <?php else: ?>
                    <form action="process-redemption.php" method="post">
                        <input type="hidden" name="card_id" value="<?php echo (int) $selectedCard['cardId']; ?>">
                        <button class="btn btn-primary me-2" type="submit">Confirm Redemption</button>
                        <a class="btn btn-outline-secondary" href="redeem.php">Cancel</a>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <p>Select a gift card to redeem with your reward points.</p>

                <?php if (count($cards) === 0): ?>
                    <p class="alert alert-info">No gift cards are available to redeem.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <caption>Available gift cards</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Card Name</th>
                                    <th scope="col">Card Value</th>
                                    <th scope="col">Points Required</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cards as $card): ?>
                                    <tr>
                                        <td><?php echo e($card['cardName']); ?></td>
                                        <td>$<?php echo e(number_format((float) $card['cardValue'], 2)); ?></td>
                                        <td><?php echo e(number_format((int) $card['points'])); ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-primary" href="redeem.php?card_id=<?php echo (int) $card['cardId']; ?>">Redeem</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
