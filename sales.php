<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
include __DIR__ . '/db.php';
include 'layout.php';
require_once __DIR__ . '/report_utils.php';
?>

<?php
function salesScalar($conn, string $sql, array $params = [], $default = 0)
{
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        return $default;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
    return $row[0] ?? $default;
}

$search = adventureworks_request_string('search');
$fromDate = adventureworks_request_date('from_date');
$toDate = adventureworks_request_date('to_date');
$minAmount = adventureworks_request_float('min_amount');
$sort = adventureworks_request_choice('sort', ['revenue_desc', 'revenue_asc', 'date_desc', 'date_asc'], 'revenue_desc');

$whereParts = ["(COALESCE(c.FirstName, '') + ' ' + COALESCE(c.LastName, '') LIKE ? OR p.EnglishProductName LIKE ?)"];
$whereParams = ['%' . $search . '%', '%' . $search . '%'];

if ($fromDate !== null) {
    $whereParts[] = 'CAST(s.OrderDate AS date) >= ?';
    $whereParams[] = $fromDate;
}

if ($toDate !== null) {
    $whereParts[] = 'CAST(s.OrderDate AS date) <= ?';
    $whereParams[] = $toDate;
}

if ($minAmount !== null) {
    $whereParts[] = 's.SalesAmount >= ?';
    $whereParams[] = $minAmount;
}

$whereSql = implode(' AND ', $whereParts);
$sortSqlMap = [
    'revenue_desc' => 'ORDER BY s.SalesAmount DESC, s.OrderDate DESC',
    'revenue_asc' => 'ORDER BY s.SalesAmount ASC, s.OrderDate DESC',
    'date_desc' => 'ORDER BY s.OrderDate DESC, s.SalesAmount DESC',
    'date_asc' => 'ORDER BY s.OrderDate ASC, s.SalesAmount DESC',
];

$metricsSql = "
SELECT
    COALESCE(SUM(s.SalesAmount), 0) AS TotalRevenue,
    COALESCE(AVG(s.SalesAmount), 0) AS AvgRevenue,
    COALESCE(MAX(s.SalesAmount), 0) AS LargestSale,
    COUNT(*) AS OrderCount
FROM FactInternetSales s
JOIN DimCustomer c ON s.CustomerKey = c.CustomerKey
JOIN DimProduct p ON s.ProductKey = p.ProductKey
WHERE {$whereSql}
";
$metricsStmt = sqlsrv_query($conn, $metricsSql, $whereParams);
$metricsRow = $metricsStmt !== false ? sqlsrv_fetch_array($metricsStmt, SQLSRV_FETCH_NUMERIC) : null;

$totalRevenue = (float) ($metricsRow[0] ?? 0);
$avgRevenue = (float) ($metricsRow[1] ?? 0);
$largestSale = (float) ($metricsRow[2] ?? 0);
$orderCount = (int) ($metricsRow[3] ?? 0);
$salesFiltersActive = $search !== '' || $fromDate !== null || $toDate !== null || $minAmount !== null || $sort !== 'revenue_desc';

$trendLabels = [];
$trendData = [];
$trendSql = "
SELECT TOP 6
    CONVERT(VARCHAR(7), s.OrderDate, 120) AS SaleMonth,
    SUM(s.SalesAmount) AS TotalSales
FROM FactInternetSales s
JOIN DimCustomer c ON s.CustomerKey = c.CustomerKey
JOIN DimProduct p ON s.ProductKey = p.ProductKey
WHERE {$whereSql}
GROUP BY CONVERT(VARCHAR(7), s.OrderDate, 120)
ORDER BY SaleMonth DESC
";
$trendStmt = sqlsrv_query($conn, $trendSql, $whereParams);

if ($trendStmt !== false) {
    while ($row = sqlsrv_fetch_array($trendStmt, SQLSRV_FETCH_ASSOC)) {
        $trendLabels[] = $row['SaleMonth'];
        $trendData[] = round((float) $row['TotalSales'], 2);
    }
    $trendLabels = array_reverse($trendLabels);
    $trendData = array_reverse($trendData);
}

$leaderSql = "
SELECT TOP 5
    p.EnglishProductName,
    SUM(s.SalesAmount) AS Revenue
FROM FactInternetSales s
JOIN DimProduct p ON s.ProductKey = p.ProductKey
JOIN DimCustomer c ON s.CustomerKey = c.CustomerKey
WHERE {$whereSql}
GROUP BY p.EnglishProductName
ORDER BY Revenue DESC
";
$leaderStmt = sqlsrv_query($conn, $leaderSql, $whereParams);
$leaderQueryFailed = $leaderStmt === false;

$tableSql = "
SELECT TOP 50
    CONVERT(VARCHAR(10), s.OrderDate, 120) AS OrderDate,
    c.FirstName,
    c.LastName,
    p.EnglishProductName,
    s.SalesAmount
FROM FactInternetSales s
JOIN DimCustomer c ON s.CustomerKey = c.CustomerKey
JOIN DimProduct p ON s.ProductKey = p.ProductKey
WHERE {$whereSql}
{$sortSqlMap[$sort]}
";
$tableStmt = sqlsrv_query($conn, $tableSql, $whereParams);
$tableQueryFailed = $tableStmt === false;
$salesExportLink = 'export.php?page=sales&' . adventureworks_query_string([
    'search' => $search,
    'from_date' => $fromDate,
    'to_date' => $toDate,
    'min_amount' => $minAmount,
    'sort' => $sort,
]);
?>
<div class="main-inner">
    <section class="page-hero">
        <div>
            <p class="eyebrow">Revenue Performance</p>
            <h2>Sales trends with clearer hierarchy</h2>
            <p class="page-copy">This page now surfaces revenue metrics first, then the trendline and highest-value transactions so it reads like an analytics dashboard instead of a raw sales list.</p>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong>₱<?php echo number_format($totalRevenue, 0); ?></strong>
                <label>Revenue in view</label>
            </div>
            <div class="hero-stat">
                <strong><?php echo number_format($orderCount); ?></strong>
                <label>Transactions in view</label>
            </div>
        </div>
    </section>

    <section class="metrics-grid">
        <article class="metric-card">
            <h3>Total revenue</h3>
            <strong>₱<?php echo number_format($totalRevenue, 2); ?></strong>
            <span>Overall sales value recorded in FactInternetSales.</span>
        </article>
        <article class="metric-card warm">
            <h3>Average sale</h3>
            <strong>₱<?php echo number_format($avgRevenue, 2); ?></strong>
            <span>Mean sales amount per line item.</span>
        </article>
        <article class="metric-card success">
            <h3>Largest sale</h3>
            <strong>₱<?php echo number_format($largestSale, 2); ?></strong>
            <span>Highest single sales amount in the dataset.</span>
        </article>
        <article class="metric-card danger">
            <h3>Transactions</h3>
            <strong><?php echo number_format($orderCount); ?></strong>
            <span>Total fact rows contributing to revenue.</span>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="panel">
            <div class="panel-header">
                <div>
                    <h3>Revenue trend</h3>
                    <p>Recent monthly sales totals for a quick directional read.</p>
                </div>
                <span class="badge">6-month view</span>
            </div>
            <p class="results-note"><?php echo number_format($orderCount); ?> matching transactions<?php echo $salesFiltersActive ? ' after filters.' : '.'; ?></p>
            <div class="chart-wrap">
                <canvas id="salesChart"></canvas>
            </div>
        </article>

        <aside class="panel">
            <div class="panel-header">
                <div>
                    <h3>Top earning products</h3>
                    <p>Highest revenue contributors across the sales fact table.</p>
                </div>
            </div>
            <div class="list-panel">
                <?php if (!$leaderQueryFailed) { ?>
                    <?php $hasLeaderRows = false; ?>
                    <?php while ($row = sqlsrv_fetch_array($leaderStmt, SQLSRV_FETCH_ASSOC)) { ?>
                        <?php $hasLeaderRows = true; ?>
                        <div class="list-item">
                            <div>
                                <strong><?php echo htmlspecialchars($row['EnglishProductName'] ?? 'Unknown product'); ?></strong>
                                <span>Revenue contribution</span>
                            </div>
                            <em>₱<?php echo number_format((float) ($row['Revenue'] ?? 0), 2); ?></em>
                        </div>
                    <?php } ?>
                    <?php if (empty($hasLeaderRows)) { ?>
                        <div class="empty-state">No revenue leaders matched the current filters.</div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="empty-state">Top products could not be loaded from the current connection.</div>
                <?php } ?>
            </div>
        </aside>
    </section>

    <section class="panel table-panel">
        <div class="toolbar report-toolbar">
            <div>
                <div class="panel-header">
                    <div>
                        <h3>Largest sales records</h3>
                        <p>Top 50 transactions, ordered by the selected priority so outliers stand out faster.</p>
                    </div>
                    <span class="badge">High-value focus</span>
                </div>
                <p class="results-note"><?php echo number_format($orderCount); ?> matching transactions in the current view.</p>
            </div>
            <div class="toolbar-actions">
                <a class="export-link" href="<?php echo htmlspecialchars($salesExportLink); ?>">Download CSV</a>
                <a class="export-link subtle" href="sales.php">Reset</a>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <label class="filter-field">
                <span>Search</span>
                <input class="search" name="search" placeholder="Search customer or product..." value="<?php echo htmlspecialchars($search); ?>">
            </label>
            <label class="filter-field">
                <span>From date</span>
                <input class="search" type="date" name="from_date" value="<?php echo htmlspecialchars((string) ($fromDate ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>To date</span>
                <input class="search" type="date" name="to_date" value="<?php echo htmlspecialchars((string) ($toDate ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>Min amount</span>
                <input class="search" type="number" name="min_amount" min="0" step="0.01" value="<?php echo htmlspecialchars((string) ($minAmount ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>Sort by</span>
                <select class="search" name="sort">
                    <option value="revenue_desc" <?php echo $sort === 'revenue_desc' ? 'selected' : ''; ?>>Highest value</option>
                    <option value="revenue_asc" <?php echo $sort === 'revenue_asc' ? 'selected' : ''; ?>>Lowest value</option>
                    <option value="date_desc" <?php echo $sort === 'date_desc' ? 'selected' : ''; ?>>Newest</option>
                    <option value="date_asc" <?php echo $sort === 'date_asc' ? 'selected' : ''; ?>>Oldest</option>
                </select>
            </label>
            <div class="filter-actions">
                <button class="btn" type="submit">Apply filters</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Sales</th>
                    <th>Tier</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$tableQueryFailed) { ?>
                    <?php $hasSalesRows = false; ?>
                    <?php while ($row = sqlsrv_fetch_array($tableStmt, SQLSRV_FETCH_ASSOC)) { ?>
                        <?php $hasSalesRows = true; ?>
                        <?php $amount = (float) ($row['SalesAmount'] ?? 0); ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['OrderDate'] ?? 'N/A'); ?></td>
                            <td class="name-cell">
                                <strong><?php echo htmlspecialchars(($row['FirstName'] ?? '') . ' ' . ($row['LastName'] ?? '')); ?></strong>
                                <span>Customer purchase</span>
                            </td>
                            <td><?php echo htmlspecialchars($row['EnglishProductName'] ?? 'Unknown product'); ?></td>
                            <td class="amount">₱<?php echo number_format($amount, 2); ?></td>
                            <td><span class="pill <?php echo $amount >= $avgRevenue ? 'good' : 'soft'; ?>"><?php echo $amount >= $avgRevenue ? 'Above avg' : 'Baseline'; ?></span></td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($hasSalesRows)) { ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">No sales records matched the current filters.</div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">Sales records could not be loaded from the current connection.</div>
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

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($trendLabels); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode($trendData); ?>,
            borderColor: '#44c7f4',
            backgroundColor: 'rgba(68, 199, 244, 0.18)',
            fill: true,
            tension: 0.35,
            borderWidth: 3,
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#ecf4ff'
                }
            }
        },
        scales: {
            x: {
                ticks: { color: '#8ea4bf' },
                grid: { color: 'rgba(255,255,255,0.06)' }
            },
            y: {
                ticks: { color: '#8ea4bf' },
                grid: { color: 'rgba(255,255,255,0.06)' }
            }
        }
    }
});
</script>

</main></div></body></html>
