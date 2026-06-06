<?php
require_once __DIR__ . '/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);

function navItem(string $href, string $label, string $eyebrow, string $currentPage): string
{
    $isActive = $currentPage === $href ? 'active' : '';
    return "<a class=\"nav-link {$isActive}\" href=\"{$href}\"><span>{$label}</span><small>{$eyebrow}</small></a>";
}

function adventureworks_page_meta(string $currentPage): array
{
    switch ($currentPage) {
        case 'products.php':
            return ['Products Intelligence', 'Catalog performance and pricing depth across the product dimension.'];
        case 'sales.php':
            return ['Revenue Performance', 'Transaction value, trend direction, and top earning products.'];
        case 'customers.php':
            return ['Customer Analytics', 'Profile coverage, audience scale, and high-value customers.'];
        default:
            return ['Executive Overview', 'A single workspace for products, sales, and customer reporting.'];
    }
}

[$workspaceTitle, $workspaceCopy] = adventureworks_page_meta($currentPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureWorks Analytics</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand-block">
            <p class="brand-kicker">Business Intelligence</p>
            <h1 class="brand-title">AdventureWorks</h1>
            <p class="brand-copy">A cleaner analytics workspace for products, revenue, and customer trends.</p>
        </div>

        <nav class="sidebar-nav">
            <?php echo navItem('index.php', 'Overview', 'Workspace', $currentPage); ?>
            <?php echo navItem('products.php', 'Products', 'Catalog health', $currentPage); ?>
            <?php echo navItem('sales.php', 'Sales', 'Revenue flow', $currentPage); ?>
            <?php echo navItem('customers.php', 'Customers', 'Audience view', $currentPage); ?>
        </nav>

        <div class="sidebar-note">
            <span class="status-dot"></span>
            <div class="sidebar-note-body">
                <div class="sidebar-note-top">
                    <strong><?php echo htmlspecialchars(adventureworks_current_user()); ?></strong>
                    <a class="sidebar-logout" href="logout.php">Log out</a>
                </div>
                <p>Signed in and ready to review the AdventureWorks reports.</p>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="workspace-header">
            <div>
                <p class="workspace-kicker">Corporate analytics portal</p>
                <h2><?php echo htmlspecialchars($workspaceTitle); ?></h2>
                <p class="workspace-copy"><?php echo htmlspecialchars($workspaceCopy); ?></p>
            </div>
            <div class="workspace-actions">
                <span class="workspace-chip">Live warehouse</span>
                <span class="workspace-chip subtle"><?php echo htmlspecialchars(adventureworks_current_user()); ?></span>
            </div>
        </header>
