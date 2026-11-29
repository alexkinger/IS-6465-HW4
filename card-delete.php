<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_admin();

$pageTitle = 'Delete Gift Card';
$currentPage = 'list';

$lookupError = null;
$card = null;

$cardId = validate_card_id($_GET['card_id'] ?? ($_POST['card_id'] ?? null));

if ($cardId === null) {
    $lookupError = 'Invalid gift card identifier.';
} else {
    $stmt = $pdo->prepare('SELECT cardId, cardName, cardType, cardValue, points FROM GIFTCARD WHERE cardId = :cardId');
    $stmt->execute([':cardId' => $cardId]);
    $card = $stmt->fetch();

    if ($card === false) {
        $lookupError = 'Gift card not found.';
        $card = null;
    }
}

if ($lookupError === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirm = $_POST['confirm_delete'] ?? '';
    if ($confirm === 'yes') {
        $deleteStmt = $pdo->prepare('DELETE FROM GIFTCARD WHERE cardId = :cardId');
        $deleteStmt->execute([':cardId' => $cardId]);
        header('Location: card-list.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Delete Gift Card</h1>

        <?php if ($lookupError !== null): ?>
            <p class="alert alert-warning"><?php echo e($lookupError); ?></p>
            <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
        <?php else: ?>
            <p class="alert alert-warning">Confirm that you want to permanently delete this gift card.</p>

            <div class="row align-items-start g-4 mb-4">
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

                    <form action="card-delete.php?card_id=<?php echo (int) $cardId; ?>" method="post" class="d-inline">
                        <input type="hidden" name="card_id" value="<?php echo (int) $cardId; ?>">
                        <input type="hidden" name="confirm_delete" value="yes">
                        <button class="btn btn-danger me-2" type="submit">Confirm Delete</button>
                    </form>
                    <a class="btn btn-outline-secondary" href="card-details.php?card_id=<?php echo (int) $cardId; ?>">Cancel</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
