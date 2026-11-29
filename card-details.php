<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_login();

$pageTitle = 'Gift Card Details';
$currentPage = 'list';

$cardId = validate_card_id($_GET['card_id'] ?? null);
$card = null;
$errorMessage = null;

if ($cardId === null) {
    $errorMessage = 'Invalid gift card identifier.';
} else {
    $stmt = $pdo->prepare('SELECT cardId, cardName, cardType, cardValue, points FROM GIFTCARD WHERE cardId = :cardId');
    $stmt->execute([':cardId' => $cardId]);
    $card = $stmt->fetch();

    if ($card === false) {
        $errorMessage = 'Gift card not found.';
        $card = null;
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Gift Card Details</h1>

        <?php if ($errorMessage !== null): ?>
            <p class="alert alert-warning"><?php echo e($errorMessage); ?></p>
            <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
        <?php else: ?>
            <p>Review this gift card before updating, deleting, or redeeming it.</p>

            <div class="row align-items-start g-4">
                <div class="col-md-4">
                    <img class="img-fluid img-thumbnail" src="images/gift-card.png" alt="<?php echo e($card['cardName']); ?>">
                </div>
                <div class="col-md-8">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th scope="row">Card ID</th>
                                    <td><?php echo (int) $card['cardId']; ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Card Name</th>
                                    <td><?php echo e($card['cardName']); ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Card Type</th>
                                    <td><?php echo e($card['cardType']); ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Card Value</th>
                                    <td>$<?php echo e(number_format((float) $card['cardValue'], 2)); ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Points Required</th>
                                    <td><?php echo e(number_format((int) $card['points'])); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <?php if (is_admin()): ?>
                        <a class="btn btn-primary me-2" href="card-update.php?card_id=<?php echo (int) $card['cardId']; ?>">Update Gift Card</a>
                        <a class="btn btn-danger me-2" href="card-delete.php?card_id=<?php echo (int) $card['cardId']; ?>">Delete Gift Card</a>
                    <?php endif; ?>
                    <?php if (is_customer() || is_admin()): ?>
                        <a class="btn btn-success me-2" href="redeem.php?card_id=<?php echo (int) $card['cardId']; ?>">Redeem Gift Card</a>
                    <?php endif; ?>
                    <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
