<?php
/**
 * Role-based authorization helpers for AirAsia Rewards HW4.
 * Roles and permissions follow the AirAsia Requirements Document.
 */

require_once __DIR__ . '/auth.php';

function require_role(array $allowedRoles): void
{
    require_login();

    $role = current_role();
    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        $pageTitle = 'Access Denied';
        require_once __DIR__ . '/validation.php';
        require_once __DIR__ . '/header.php';
        require_once __DIR__ . '/nav.php';
        echo '<main class="container py-4">';
        echo '<h1 class="mb-3">Access Denied</h1>';
        echo '<p class="alert alert-danger">You are not authorized to view this page.</p>';
        echo '<a class="btn btn-outline-secondary" href="card-list.php">Return to Gift Card List</a>';
        echo '</main>';
        require_once __DIR__ . '/footer.php';
        exit;
    }
}

function require_admin(): void
{
    require_role(['Admin']);
}

function require_customer(): void
{
    require_role(['Customer']);
}

/**
 * Redeem is allowed for Customer and Admin per the requirements document.
 */
function require_redemption_role(): void
{
    require_role(['Customer', 'Admin']);
}

function is_admin(): bool
{
    return current_role() === 'Admin';
}

function is_customer(): bool
{
    return current_role() === 'Customer';
}
