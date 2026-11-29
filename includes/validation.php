<?php
/**
 * Reusable server-side validation for Gift Card data.
 * Allowed card types are defined for this assignment because the
 * requirements document lists cardType as required but does not
 * publish an official enum.
 */

/**
 * Allowed Gift Card type values.
 *
 * @return array<int, string>
 */
function get_allowed_card_types(): array
{
    return ['Retail', 'Dining', 'Travel', 'Entertainment'];
}

/**
 * Validate a Gift Card identifier from a GET or POST value.
 *
 * @return int|null Positive integer card id, or null when invalid.
 */
function validate_card_id(mixed $value): ?int
{
    if ($value === null || $value === '') {
        return null;
    }

    if (is_string($value) && !ctype_digit(trim($value))) {
        return null;
    }

    $cardId = filter_var($value, FILTER_VALIDATE_INT);
    if ($cardId === false || $cardId < 1) {
        return null;
    }

    return $cardId;
}

/**
 * Validate Gift Card form fields before insert or update.
 *
 * @param array<string, mixed> $data Form data with cardName, cardType, cardValue, points.
 * @return array<string, string> Field name => error message. Empty array means valid.
 */
function validate_gift_card(array $data): array
{
    $errors = [];

    $cardName = isset($data['cardName']) ? trim((string) $data['cardName']) : '';
    if ($cardName === '') {
        $errors['cardName'] = 'Card Name is required.';
    } elseif (mb_strlen($cardName) > 100) {
        $errors['cardName'] = 'Card Name must be 100 characters or fewer.';
    }

    $cardType = isset($data['cardType']) ? trim((string) $data['cardType']) : '';
    if ($cardType === '') {
        $errors['cardType'] = 'Card Type is required.';
    } elseif (!in_array($cardType, get_allowed_card_types(), true)) {
        $errors['cardType'] = 'Card Type must be one of: ' . implode(', ', get_allowed_card_types()) . '.';
    }

    $cardValueRaw = isset($data['cardValue']) ? trim((string) $data['cardValue']) : '';
    if ($cardValueRaw === '') {
        $errors['cardValue'] = 'Card Value is required.';
    } elseif (!is_numeric($cardValueRaw)) {
        $errors['cardValue'] = 'Card Value must be a number.';
    } elseif ((float) $cardValueRaw <= 0) {
        $errors['cardValue'] = 'Card Value must be a positive number.';
    }

    $pointsRaw = isset($data['points']) ? trim((string) $data['points']) : '';
    if ($pointsRaw === '') {
        $errors['points'] = 'Points Required is required.';
    } elseif (!preg_match('/^\d+$/', $pointsRaw) || (int) $pointsRaw < 1) {
        $errors['points'] = 'Points Required must be a positive whole number.';
    }

    return $errors;
}

/**
 * Validate customer registration fields for cust-add.php.
 *
 * @param array<string, mixed> $data
 * @return array<string, string>
 */
function validate_customer(array $data): array
{
    $errors = [];

    $userName = isset($data['userName']) ? trim((string) $data['userName']) : '';
    if ($userName === '') {
        $errors['userName'] = 'Username is required.';
    } elseif (mb_strlen($userName) > 100) {
        $errors['userName'] = 'Username must be 100 characters or fewer.';
    } elseif (!preg_match('/^[A-Za-z0-9._-]+$/', $userName)) {
        $errors['userName'] = 'Username may contain letters, numbers, dots, underscores, and hyphens only.';
    }

    $password = isset($data['password']) ? (string) $data['password'] : '';
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (mb_strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    } elseif (mb_strlen($password) > 72) {
        $errors['password'] = 'Password must be 72 characters or fewer.';
    }

    $firstName = isset($data['firstName']) ? trim((string) $data['firstName']) : '';
    if ($firstName === '') {
        $errors['firstName'] = 'First Name is required.';
    } elseif (mb_strlen($firstName) > 100) {
        $errors['firstName'] = 'First Name must be 100 characters or fewer.';
    }

    $lastName = isset($data['lastName']) ? trim((string) $data['lastName']) : '';
    if ($lastName === '') {
        $errors['lastName'] = 'Last Name is required.';
    } elseif (mb_strlen($lastName) > 100) {
        $errors['lastName'] = 'Last Name must be 100 characters or fewer.';
    }

    return $errors;
}

/**
 * Escape a value for safe HTML output.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
