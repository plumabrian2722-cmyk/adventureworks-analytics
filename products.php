<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
include __DIR__ . '/db.php';
include 'layout.php';
require_once __DIR__ . '/report_utils.php';
?>

<?php
$search = adventureworks_request_string('search');
$minPrice = adventureworks_request_float('min_price');
$maxPrice = adventureworks_request_float('max_price');
$sort = adventureworks_request_choice('sort', ['price_desc', 'price_asc', 'name_asc'], 'price_desc');

function scalarValue($conn, string $sql, array $params = [], $default = 0)
{
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        return $default;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
    return $row[0] ?? $default;
}

$whereParts = ["EnglishProductName LIKE ?"];
$whereParams = ['%' . $search . '%'];

if ($minPrice !== null) {
    $whereParts[] = 'ListPrice >= ?';
    $whereParams[] = $minPrice;
}

if ($maxPrice !== null) {
    $whereParts[] = 'ListPrice <= ?';
    $whereParams[] = $maxPrice;
}

$whereSql = implode(' AND ', $whereParts);
$sortSqlMap = [
    'price_desc' => 'ORDER BY ListPrice DESC, EnglishProductName ASC',
    'price_asc' => 'ORDER BY ListPrice ASC, EnglishProductName ASC',
    'name_asc' => 'ORDER BY EnglishProductName ASC',
];

$filteredProducts = (int) scalarValue($conn, "SELECT COUNT(*) FROM DimProduct WHERE {$whereSql}", $whereParams);
$totalProducts = (int) scalarValue($conn, "SELECT COUNT(*) FROM DimProduct");
$avgPrice = (float) scalarValue($conn, "SELECT AVG(ListPrice) FROM DimProduct WHERE ListPrice IS NOT NULL", [], 0);
$coloredProducts = (int) scalarValue($conn, "SELECT COUNT(*) FROM DimProduct WHERE Color IS NOT NULL");
$premiumProducts = (int) scalarValue($conn, "SELECT COUNT(*) FROM DimProduct WHERE ListPrice >= 1000");

$productSql = "
SELECT TOP 50 EnglishProductName, Color, ListPrice
FROM DimProduct
WHERE {$whereSql}
{$sortSqlMap[$sort]}
";
$productStmt = sqlsrv_query($conn, $productSql, $whereParams);
$productQueryFailed = $productStmt === false;
$productFiltersActive = $search !== '' || $minPrice !== null || $maxPrice !== null || $sort !== 'price_desc';
$productExportLink = 'export.php?page=products&' . adventureworks_query_string([
    'search' => $search,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'sort' => $sort,
]);
?>
<div class="main-inner">
    <section class="page-hero">
        <div>
            <p class="eyebrow">Product Intelligence</p>
            <h2>Catalog performance at a glance</h2>
            <p class="page-copy">Track assortment size, pricing depth, and premium inventory in a layout that feels closer to a real BI dashboard than a basic report table.</p>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?php echo number_format($totalProducts); ?></strong>
                <label>Total SKUs</label>
            </div>
            <div class="hero-stat">
                <strong><?php echo number_format($filteredProducts); ?></strong>
                <label>Matching products</label>
            </div>
        </div>
    </section>

    <section class="metrics-grid">
        <article class="metric-card">
            <h3>Total products</h3>
            <strong><?php echo number_format($totalProducts); ?></strong>
            <span>Visible inventory records in the product dimension.</span>
        </article>
        <article class="metric-card warm">
            <h3>Average list price</h3>
            <strong>₱<?php echo number_format($avgPrice, 2); ?></strong>
            <span>A quick pulse check on catalog pricing level.</span>
        </article>
        <article class="metric-card success">
            <h3>Color-coded products</h3>
            <strong><?php echo number_format($coloredProducts); ?></strong>
            <span>Products carrying a visible color attribute.</span>
        </article>
        <article class="metric-card danger">
            <h3>Premium range</h3>
            <strong><?php echo number_format($premiumProducts); ?></strong>
            <span>Items priced at 1,000 and above.</span>
        </article>
    </section>

    <section class="panel table-panel">
        <div class="toolbar report-toolbar">
            <div>
                <div class="panel-header">
                    <div>
                        <h3>Product catalog explorer</h3>
                        <p>Browse the most valuable products first and filter by name when you need a faster lookup.</p>
                    </div>
                </div>
                <p class="results-note"><?php echo number_format($filteredProducts); ?> matching products <?php echo $productFiltersActive ? 'after filters.' : 'in the catalog.'; ?></p>
            </div>
            <div class="toolbar-actions">
                <a class="export-link" href="<?php echo htmlspecialchars($productExportLink); ?>">Download CSV</a>
                <a class="export-link subtle" href="products.php">Reset</a>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <label class="filter-field">
                <span>Search</span>
                <input class="search" name="search" placeholder="Search product, bike, helmet..." value="<?php echo htmlspecialchars($search); ?>">
            </label>
            <label class="filter-field">
                <span>Min price</span>
                <input class="search" type="number" name="min_price" min="0" step="0.01" value="<?php echo htmlspecialchars((string) ($minPrice ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>Max price</span>
                <input class="search" type="number" name="max_price" min="0" step="0.01" value="<?php echo htmlspecialchars((string) ($maxPrice ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>Sort by</span>
                <select class="search" name="sort">
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Highest price</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Lowest price</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Product name</option>
                </select>
            </label>
            <div class="filter-actions">
                <button class="btn" type="submit">Apply filters</button>
            </div>
        </form>

        <p class="table-caption">Showing up to 50 products, sorted to keep the selected priority at the top.</p>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Color</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Mode</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$productQueryFailed) { ?>
                    <?php while ($row = sqlsrv_fetch_array($productStmt, SQLSRV_FETCH_ASSOC)) { ?>
                        <?php
                        $price = (float) ($row['ListPrice'] ?? 0);
                        $statusClass = $price >= 1000 ? 'warn' : 'soft';
                        $statusLabel = $price >= 1000 ? 'Premium' : 'Standard';
                        ?>
                        <tr>
                            <td class="name-cell">
                                <strong><?php echo htmlspecialchars($row['EnglishProductName'] ?? 'Unknown product'); ?></strong>
                                <span>AdventureWorks catalog item</span>
                            </td>
                            <td><?php echo htmlspecialchars($row['Color'] ?: 'Not assigned'); ?></td>
                            <td class="amount">₱<?php echo number_format($price, 2); ?></td>
                            <td><span class="pill <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                            <td><span class="pill soft">Read only</span></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">Product catalog could not be loaded from the current connection.</div>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (!$productQueryFailed && $filteredProducts === 0) { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">No products matched the current filters.</div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <footer class="workspace-footer">
        <div>
            <strong>AdventureWorks Analytics Portal</strong>
            <span>Internal reporting workspace for business review and decision support.</span>
        </div>
        <div>
            <span>Support: BI Operations Team</span>
            <span>Data source: AdventureWorksDW2012</span>
        </div>
    </footer>
</div>

</main></div></body></html>
