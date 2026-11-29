<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_login();

$pageTitle = 'Gift Card List';
$currentPage = 'list';

$stmt = $pdo->query('SELECT cardId, cardName, cardType, cardValue, points FROM GIFTCARD ORDER BY cardId');
$cards = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Gift Card List</h1>
        <p>Browse available gift cards and redeem with your reward points.</p>

        <?php if (is_admin()): ?>
            <p class="mb-4">
                <a class="btn btn-primary me-2" href="card-add.php">Add Gift Card</a>
                <a class="btn btn-outline-primary" href="cust-add.php">Add Customer</a>
            </p>
        <?php endif; ?>

        <?php if (count($cards) === 0): ?>
            <p class="alert alert-info">No gift cards are available yet. Add a gift card to get started.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <caption>Available gift cards and points required</caption>
                    <thead>
                        <tr>
                            <th scope="col">Image</th>
                            <th scope="col">Card Name</th>
                            <th scope="col">Points Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cards as $card): ?>
                            <tr>
                                <td>
                                    <a href="card-details.php?card_id=<?php echo (int) $card['cardId']; ?>">
                                        <img class="gift-thumb img-thumbnail" src="images/gift-card.png" alt="<?php echo e($card['cardName']); ?>">
                                    </a>
                                </td>
                                <td>
                                    <a href="card-details.php?card_id=<?php echo (int) $card['cardId']; ?>">
                                        <?php echo e($card['cardName']); ?>
                                    </a>
                                </td>
                                <td><?php echo e(number_format((int) $card['points'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
