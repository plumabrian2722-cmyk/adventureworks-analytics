<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/report_utils.php';

function export_scalar($conn, string $sql, array $params = [], $default = 0)
{
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        return $default;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
    return $row[0] ?? $default;
}

$page = adventureworks_request_choice('page', ['products', 'customers', 'sales'], '');

if ($page === '') {
    http_response_code(404);
    echo 'Unknown export target.';
    exit;
}

switch ($page) {
    case 'products':
        $search = adventureworks_request_string('search');
        $minPrice = adventureworks_request_float('min_price');
        $maxPrice = adventureworks_request_float('max_price');
        $sort = adventureworks_request_choice('sort', ['price_desc', 'price_asc', 'name_asc'], 'price_desc');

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

        $sortSqlMap = [
            'price_desc' => 'ORDER BY ListPrice DESC, EnglishProductName ASC',
            'price_asc' => 'ORDER BY ListPrice ASC, EnglishProductName ASC',
            'name_asc' => 'ORDER BY EnglishProductName ASC',
        ];

        $sql = "
            SELECT TOP 50 EnglishProductName, Color, ListPrice
            FROM DimProduct
            WHERE " . implode(' AND ', $whereParts) . "
            {$sortSqlMap[$sort]}
        ";
        $stmt = sqlsrv_query($conn, $sql, $whereParams);
        if ($stmt === false) {
            http_response_code(500);
            echo 'Unable to export products.';
            exit;
        }

        $rows = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $rows[] = [
                $row['EnglishProductName'] ?? '',
                $row['Color'] ?? '',
                $row['ListPrice'] ?? 0,
            ];
        }

        adventureworks_csv_send('adventureworks-products.csv', ['Product', 'Color', 'List Price'], $rows);
        break;

    case 'customers':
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

        $sortSqlMap = [
            'income_desc' => 'ORDER BY YearlyIncome DESC, LastName ASC',
            'income_asc' => 'ORDER BY YearlyIncome ASC, LastName ASC',
            'name_asc' => 'ORDER BY LastName ASC, FirstName ASC',
        ];

        $sql = "
            SELECT TOP 50 FirstName, LastName, EmailAddress, Gender, YearlyIncome
            FROM DimCustomer
            WHERE " . implode(' AND ', $whereParts) . "
            {$sortSqlMap[$sort]}
        ";
        $stmt = sqlsrv_query($conn, $sql, $whereParams);
        if ($stmt === false) {
            http_response_code(500);
            echo 'Unable to export customers.';
            exit;
        }

        $rows = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $rows[] = [
                $row['FirstName'] ?? '',
                $row['LastName'] ?? '',
                $row['EmailAddress'] ?? '',
                $row['Gender'] ?? '',
                $row['YearlyIncome'] ?? 0,
            ];
        }

        adventureworks_csv_send('adventureworks-customers.csv', ['First Name', 'Last Name', 'Email', 'Gender', 'Yearly Income'], $rows);
        break;

    case 'sales':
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

        $sortSqlMap = [
            'revenue_desc' => 'ORDER BY s.SalesAmount DESC, s.OrderDate DESC',
            'revenue_asc' => 'ORDER BY s.SalesAmount ASC, s.OrderDate DESC',
            'date_desc' => 'ORDER BY s.OrderDate DESC, s.SalesAmount DESC',
            'date_asc' => 'ORDER BY s.OrderDate ASC, s.SalesAmount DESC',
        ];

        $sql = "
            SELECT TOP 50
                CONVERT(VARCHAR(10), s.OrderDate, 120) AS OrderDate,
                c.FirstName,
                c.LastName,
                p.EnglishProductName,
                s.SalesAmount
            FROM FactInternetSales s
            JOIN DimCustomer c ON s.CustomerKey = c.CustomerKey
            JOIN DimProduct p ON s.ProductKey = p.ProductKey
            WHERE " . implode(' AND ', $whereParts) . "
            {$sortSqlMap[$sort]}
        ";
        $stmt = sqlsrv_query($conn, $sql, $whereParams);
        if ($stmt === false) {
            http_response_code(500);
            echo 'Unable to export sales.';
            exit;
        }

        $rows = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $rows[] = [
                $row['OrderDate'] ?? '',
                trim(($row['FirstName'] ?? '') . ' ' . ($row['LastName'] ?? '')),
                $row['EnglishProductName'] ?? '',
                $row['SalesAmount'] ?? 0,
            ];
        }

        adventureworks_csv_send('adventureworks-sales.csv', ['Order Date', 'Customer', 'Product', 'Sales Amount'], $rows);
        break;
}
