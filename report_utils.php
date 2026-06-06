<?php
function adventureworks_request_string(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function adventureworks_request_float(string $key): ?float
{
    $value = $_GET[$key] ?? '';
    if ($value === '' || $value === null) {
        return null;
    }

    return is_numeric($value) ? (float) $value : null;
}

function adventureworks_request_date(string $key): ?string
{
    $value = $_GET[$key] ?? '';
    if (!is_string($value) || $value === '') {
        return null;
    }

    $dateTime = DateTime::createFromFormat('Y-m-d', $value);
    return $dateTime && $dateTime->format('Y-m-d') === $value ? $value : null;
}

function adventureworks_request_choice(string $key, array $allowed, string $default): string
{
    $value = $_GET[$key] ?? $default;
    return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
}

function adventureworks_query_string(array $params = []): string
{
    $clean = [];
    foreach ($params as $key => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $clean[$key] = $value;
    }

    return http_build_query($clean);
}

function adventureworks_csv_send(string $filename, array $headers, array $rows): void
{
    if (!headers_sent()) {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
    }

    $output = fopen('php://output', 'w');
    if ($output === false) {
        return;
    }

    fputcsv($output, $headers);

    foreach ($rows as $row) {
        fputcsv($output, $row);
    }

    fclose($output);
}
