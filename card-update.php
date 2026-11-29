<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/authorization.php';

require_admin();

$pageTitle = 'Update Gift Card';
$currentPage = 'list';

$allowedTypes = get_allowed_card_types();
$errors = [];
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

$formData = [
    'cardName' => $card['cardName'] ?? '',
    'cardType' => $card['cardType'] ?? '',
    'cardValue' => $card !== null ? (string) $card['cardValue'] : '',
    'points' => $card !== null ? (string) $card['points'] : '',
];

if ($lookupError === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'cardName' => trim((string) ($_POST['cardName'] ?? '')),
        'cardType' => trim((string) ($_POST['cardType'] ?? '')),
        'cardValue' => trim((string) ($_POST['cardValue'] ?? '')),
        'points' => trim((string) ($_POST['points'] ?? '')),
    ];

    $errors = validate_gift_card($formData);

    if (count($errors) === 0) {
        $updateStmt = $pdo->prepare(
            'UPDATE GIFTCARD
             SET cardName = :cardName, cardType = :cardType, cardValue = :cardValue, points = :points
             WHERE cardId = :cardId'
        );
        $updateStmt->execute([
            ':cardName' => $formData['cardName'],
            ':cardType' => $formData['cardType'],
            ':cardValue' => (float) $formData['cardValue'],
            ':points' => (int) $formData['points'],
            ':cardId' => $cardId,
        ]);

        header('Location: card-details.php?card_id=' . $cardId);
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>

    <main class="container py-4">
        <h1 class="mb-3">Update Gift Card</h1>

        <?php if ($lookupError !== null): ?>
            <p class="alert alert-warning"><?php echo e($lookupError); ?></p>
            <a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>
        <?php else: ?>
            <p>Edit the selected gift card. Card ID is not editable.</p>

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
                    <form action="card-update.php?card_id=<?php echo (int) $cardId; ?>" method="post">
                        <input type="hidden" name="card_id" value="<?php echo (int) $cardId; ?>">

                        <div class="mb-3">
                            <label class="form-label" for="cardIdDisplay">Card ID</label>
                            <input class="form-control" type="text" id="cardIdDisplay" value="<?php echo (int) $cardId; ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="cardName">Card Name</label>
                            <input class="form-control<?php echo isset($errors['cardName']) ? ' is-invalid' : ''; ?>"
                                   type="text" id="cardName" name="cardName" required maxlength="100"
                                   value="<?php echo e($formData['cardName']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="cardType">Card Type</label>
                            <select class="form-select<?php echo isset($errors['cardType']) ? ' is-invalid' : ''; ?>"
                                    id="cardType" name="cardType" required>
                                <option value="">Select a card type</option>
                                <?php foreach ($allowedTypes as $type): ?>
                                    <option value="<?php echo e($type); ?>"<?php echo $formData['cardType'] === $type ? ' selected' : ''; ?>>
                                        <?php echo e($type); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="cardValue">Card Value</label>
                            <input class="form-control<?php echo isset($errors['cardValue']) ? ' is-invalid' : ''; ?>"
                                   type="number" id="cardValue" name="cardValue" required min="0.01" step="0.01"
                                   value="<?php echo e($formData['cardValue']); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="points">Points Required</label>
                            <input class="form-control<?php echo isset($errors['points']) ? ' is-invalid' : ''; ?>"
                                   type="number" id="points" name="points" required min="1" step="1"
                                   value="<?php echo e($formData['points']); ?>">
                        </div>

                        <button class="btn btn-primary me-2" type="submit">Submit</button>
                        <a class="btn btn-outline-secondary" href="card-details.php?card_id=<?php echo (int) $cardId; ?>">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
