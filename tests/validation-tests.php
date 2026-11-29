<?php
/**
 * Validation test harness for HW3 Gift Card validation functions.
 * Does not insert, update, or delete database records.
 */

require_once __DIR__ . '/../includes/validation.php';

/**
 * @param string $name
 * @param bool $passed
 * @param string $detail
 */
function print_test_result(string $name, bool $passed, string $detail): void
{
    $status = $passed ? 'PASS' : 'FAIL';
    echo '<tr>';
    echo '<td>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td><strong>' . $status . '</strong></td>';
    echo '<td>' . htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') . '</td>';
    echo '</tr>';
}

$tests = [];

// Test 1: Valid Gift Card data
$validErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'Retail',
    'cardValue' => '25.00',
    'points' => '5000',
]);
$tests[] = [
    'name' => 'Valid Gift Card data',
    'passed' => count($validErrors) === 0,
    'detail' => count($validErrors) === 0
        ? 'validate_gift_card() returned no errors for complete valid input.'
        : 'Unexpected errors: ' . implode('; ', $validErrors),
];

// Test 2: Blank Card Name
$blankNameErrors = validate_gift_card([
    'cardName' => '   ',
    'cardType' => 'Retail',
    'cardValue' => '25.00',
    'points' => '5000',
]);
$tests[] = [
    'name' => 'Blank Card Name',
    'passed' => isset($blankNameErrors['cardName']),
    'detail' => isset($blankNameErrors['cardName'])
        ? 'Failed as expected: ' . $blankNameErrors['cardName']
        : 'Expected a cardName error, but validation passed.',
];

// Test 3: Altered or invalid Card Type
$invalidTypeErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'NotARealType',
    'cardValue' => '25.00',
    'points' => '5000',
]);
$tests[] = [
    'name' => 'Altered or invalid Card Type',
    'passed' => isset($invalidTypeErrors['cardType']),
    'detail' => isset($invalidTypeErrors['cardType'])
        ? 'Failed as expected: ' . $invalidTypeErrors['cardType']
        : 'Expected a cardType error, but validation passed.',
];

// Test 4: Zero or negative Card Value
$zeroValueErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'Retail',
    'cardValue' => '0',
    'points' => '5000',
]);
$negativeValueErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'Retail',
    'cardValue' => '-10',
    'points' => '5000',
]);
$tests[] = [
    'name' => 'Zero or negative Card Value',
    'passed' => isset($zeroValueErrors['cardValue']) && isset($negativeValueErrors['cardValue']),
    'detail' => (isset($zeroValueErrors['cardValue']) && isset($negativeValueErrors['cardValue']))
        ? 'Failed as expected for both 0 and -10 card values.'
        : 'Expected cardValue errors for zero and negative values.',
];

// Test 5: Invalid Points Required
$invalidPointsErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'Retail',
    'cardValue' => '25.00',
    'points' => '12.5',
]);
$zeroPointsErrors = validate_gift_card([
    'cardName' => 'Amazon $25 Gift Card',
    'cardType' => 'Retail',
    'cardValue' => '25.00',
    'points' => '0',
]);
$tests[] = [
    'name' => 'Invalid Points Required',
    'passed' => isset($invalidPointsErrors['points']) && isset($zeroPointsErrors['points']),
    'detail' => (isset($invalidPointsErrors['points']) && isset($zeroPointsErrors['points']))
        ? 'Failed as expected for decimal and zero points values.'
        : 'Expected points errors for invalid Points Required values.',
];

$passCount = 0;
foreach ($tests as $test) {
    if ($test['passed']) {
        $passCount++;
    }
}
$total = count($tests);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validation Tests | AirAsia Rewards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <main class="container py-4">
        <h1 class="mb-3">Gift Card Validation Test Harness</h1>
        <p>These tests call <code>validate_gift_card()</code> only. They do not change the database.</p>
        <p><strong>Summary:</strong> <?php echo (int) $passCount; ?> / <?php echo (int) $total; ?> tests passed.</p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th scope="col">Test</th>
                        <th scope="col">Result</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tests as $test): ?>
                        <?php print_test_result($test['name'], $test['passed'], $test['detail']); ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p><a href="../card-list.php">Return to Gift Card List</a></p>
    </main>
</body>
</html>
