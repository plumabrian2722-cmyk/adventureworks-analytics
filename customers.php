<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
include __DIR__ . '/db.php';
include 'layout.php';
require_once __DIR__ . '/report_utils.php';
?>

<?php
function customerScalar($conn, string $sql, array $params = [], $default = 0)
{
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        return $default;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
    return $row[0] ?? $default;
}

$search = adventureworks_request_string('search');
$gender = adventureworks_request_choice('gender', ['', 'M', 'F'], '');
$minIncome = adventureworks_request_float('min_income');
$sort = adventureworks_request_choice('sort', ['income_desc', 'income_asc', 'name_asc'], 'income_desc');

$whereParts = ["(COALESCE(FirstName, '') + ' ' + COALESCE(LastName, '') LIKE ? OR COALESCE(EmailAddress, '') LIKE ?)"];
$whereParams = ['%' . $search . '%', '%' . $search . '%'];

if ($gender !== '') {
    $whereParts[] = 'Gender = ?';
    $whereParams[] = $gender;
}

if ($minIncome !== null) {
    $whereParts[] = 'YearlyIncome >= ?';
    $whereParams[] = $minIncome;
}

$whereSql = implode(' AND ', $whereParts);
$sortSqlMap = [
    'income_desc' => 'ORDER BY YearlyIncome DESC, LastName ASC',
    'income_asc' => 'ORDER BY YearlyIncome ASC, LastName ASC',
    'name_asc' => 'ORDER BY LastName ASC, FirstName ASC',
];

$totalCustomers = (int) customerScalar($conn, "SELECT COUNT(*) FROM DimCustomer");
$filteredCustomers = (int) customerScalar($conn, "SELECT COUNT(*) FROM DimCustomer WHERE {$whereSql}", $whereParams);
$emailCoverage = (int) customerScalar($conn, "SELECT COUNT(*) FROM DimCustomer WHERE EmailAddress IS NOT NULL");
$maleCustomers = (int) customerScalar($conn, "SELECT COUNT(*) FROM DimCustomer WHERE Gender = 'M'");
$femaleCustomers = (int) customerScalar($conn, "SELECT COUNT(*) FROM DimCustomer WHERE Gender = 'F'");

$topCustomerSql = "
SELECT TOP 5
    FirstName,
    LastName,
    YearlyIncome
FROM DimCustomer
WHERE {$whereSql}
ORDER BY YearlyIncome DESC
";
$topCustomerStmt = sqlsrv_query($conn, $topCustomerSql, $whereParams);

$customerTableSql = "
SELECT TOP 50
    FirstName,
    LastName,
    EmailAddress,
    Gender,
    YearlyIncome
FROM DimCustomer
WHERE {$whereSql}
{$sortSqlMap[$sort]}
";
$customerTableStmt = sqlsrv_query($conn, $customerTableSql, $whereParams);
$customerTableFailed = $customerTableStmt === false;

$coverageRate = $totalCustomers > 0 ? ($emailCoverage / $totalCustomers) * 100 : 0;
$customerFiltersActive = $search !== '' || $gender !== '' || $minIncome !== null || $sort !== 'income_desc';
$customerExportLink = 'export.php?page=customers&' . adventureworks_query_string([
    'search' => $search,
    'gender' => $gender,
    'min_income' => $minIncome,
    'sort' => $sort,
]);
?>
<div class="main-inner">
    <section class="page-hero">
        <div>
            <p class="eyebrow">Customer Analytics</p>
            <h2>Audience visibility with stronger context</h2>
            <p class="page-copy">The customer page now emphasizes profile coverage and high-value segments first, making it feel more like an executive view of your audience than a plain contact list.</p>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?php echo number_format($totalCustomers); ?></strong>
                <label>Customer records</label>
            </div>
            <div class="hero-stat">
                <strong><?php echo number_format($filteredCustomers); ?></strong>
                <label>Matching audience</label>
            </div>
        </div>
    </section>

    <section class="metrics-grid">
        <article class="metric-card">
            <h3>Total customers</h3>
            <strong><?php echo number_format($totalCustomers); ?></strong>
            <span>Total profiles available in the warehouse dimension.</span>
        </article>
        <article class="metric-card warm">
            <h3>Profiles with email</h3>
            <strong><?php echo number_format($emailCoverage); ?></strong>
            <span>Customers with contactable email addresses on record.</span>
        </article>
        <article class="metric-card success">
            <h3>Male customers</h3>
            <strong><?php echo number_format($maleCustomers); ?></strong>
            <span>Profiles marked with gender code M.</span>
        </article>
        <article class="metric-card danger">
            <h3>Female customers</h3>
            <strong><?php echo number_format($femaleCustomers); ?></strong>
            <span>Profiles marked with gender code F.</span>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="panel">
            <div class="panel-header">
                <div>
                    <h3>Top income customers</h3>
                    <p>A quick look at the highest yearly income values in the customer dimension.</p>
                </div>
                <span class="badge">Segment spotlight</span>
            </div>
            <p class="results-note"><?php echo number_format($filteredCustomers); ?> matching customers <?php echo $customerFiltersActive ? 'after filters.' : 'in the audience.'; ?></p>
            <div class="list-panel">
                <?php if ($topCustomerStmt !== false) { ?>
                    <?php $hasTopCustomers = false; ?>
                    <?php while ($row = sqlsrv_fetch_array($topCustomerStmt, SQLSRV_FETCH_ASSOC)) { ?>
                        <?php $hasTopCustomers = true; ?>
                        <div class="list-item">
                            <div>
                                <strong><?php echo htmlspecialchars(($row['FirstName'] ?? '') . ' ' . ($row['LastName'] ?? '')); ?></strong>
                                <span>Estimated yearly income</span>
                            </div>
                            <em>₱<?php echo number_format((float) ($row['YearlyIncome'] ?? 0), 2); ?></em>
                        </div>
                    <?php } ?>
                    <?php if (empty($hasTopCustomers)) { ?>
                        <div class="empty-state">No high-value customers matched the current filters.</div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="empty-state">Customer segment highlights could not be loaded from the current connection.</div>
                <?php } ?>
            </div>
        </article>

        <aside class="panel">
            <div class="panel-header">
                <div>
                    <h3>Coverage summary</h3>
                    <p>Simple ratio checks that help explain how complete the customer dimension is.</p>
                </div>
            </div>
            <div class="list-panel">
                <div class="list-item">
                    <div>
                        <strong>Email coverage</strong>
                        <span>Profiles with email addresses</span>
                    </div>
                    <em><?php echo number_format($coverageRate, 1); ?>%</em>
                </div>
                <div class="list-item">
                    <div>
                        <strong>Gender split</strong>
                        <span>Male vs female coded records</span>
                    </div>
                    <em><?php echo number_format($maleCustomers + $femaleCustomers); ?></em>
                </div>
                <div class="list-item">
                    <div>
                        <strong>Dimension scale</strong>
                        <span>Total addressable customer profiles</span>
                    </div>
                    <em><?php echo number_format($totalCustomers); ?></em>
                </div>
            </div>
        </aside>
    </section>

    <section class="panel table-panel">
        <div class="toolbar report-toolbar">
            <div>
                <div class="panel-header">
                    <div>
                        <h3>Customer directory</h3>
                        <p>Top 50 customers ranked by yearly income to keep higher-value records at the top of the view.</p>
                    </div>
                </div>
                <p class="results-note"><?php echo number_format($filteredCustomers); ?> matching customer profiles.</p>
            </div>
            <div class="toolbar-actions">
                <a class="export-link" href="<?php echo htmlspecialchars($customerExportLink); ?>">Download CSV</a>
                <a class="export-link subtle" href="customers.php">Reset</a>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <label class="filter-field">
                <span>Search</span>
                <input class="search" name="search" placeholder="Search name or email..." value="<?php echo htmlspecialchars($search); ?>">
            </label>
            <label class="filter-field">
                <span>Gender</span>
                <select class="search" name="gender">
                    <option value="" <?php echo $gender === '' ? 'selected' : ''; ?>>All</option>
                    <option value="M" <?php echo $gender === 'M' ? 'selected' : ''; ?>>Male</option>
                    <option value="F" <?php echo $gender === 'F' ? 'selected' : ''; ?>>Female</option>
                </select>
            </label>
            <label class="filter-field">
                <span>Min income</span>
                <input class="search" type="number" name="min_income" min="0" step="0.01" value="<?php echo htmlspecialchars((string) ($minIncome ?? '')); ?>">
            </label>
            <label class="filter-field">
                <span>Sort by</span>
                <select class="search" name="sort">
                    <option value="income_desc" <?php echo $sort === 'income_desc' ? 'selected' : ''; ?>>Highest income</option>
                    <option value="income_asc" <?php echo $sort === 'income_asc' ? 'selected' : ''; ?>>Lowest income</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Name</option>
                </select>
            </label>
            <div class="filter-actions">
                <button class="btn" type="submit">Apply filters</button>
            </div>
        </form>

        <div class="panel-header">
            <div>
                <h3>Priority profiles</h3>
                <p>Filtered customer records ready for review and follow-up.</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Income</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$customerTableFailed) { ?>
                    <?php while ($row = sqlsrv_fetch_array($customerTableStmt, SQLSRV_FETCH_ASSOC)) { ?>
                        <?php $income = (float) ($row['YearlyIncome'] ?? 0); ?>
                        <tr>
                            <td class="name-cell">
                                <strong><?php echo htmlspecialchars(($row['FirstName'] ?? '') . ' ' . ($row['LastName'] ?? '')); ?></strong>
                                <span>Customer profile</span>
                            </td>
                            <td><?php echo htmlspecialchars($row['EmailAddress'] ?: 'No email on file'); ?></td>
                            <td><?php echo htmlspecialchars($row['Gender'] ?: 'N/A'); ?></td>
                            <td class="amount">₱<?php echo number_format($income, 2); ?></td>
                            <td><span class="pill <?php echo $income >= 100000 ? 'good' : 'soft'; ?>"><?php echo $income >= 100000 ? 'High value' : 'Core segment'; ?></span></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">Customer directory could not be loaded from the current connection.</div>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (!$customerTableFailed && $filteredCustomers === 0) { ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">No customers matched the current filters.</div>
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
