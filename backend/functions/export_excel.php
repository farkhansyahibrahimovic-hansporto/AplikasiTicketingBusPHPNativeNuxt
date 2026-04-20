<?php
/**
 * Global Excel Export Helper
 * File: functions/export_excel.php
 */

require_once __DIR__ . '/../lib/simplexlsxgen/src/SimpleXLSXGen.php';

use Shuchkin\SimpleXLSXGen;

/**
 * Export data to Excel
 */
function exportToExcel(array $data, array $columns, string $filename): bool
{
    try {
        $rows = [];

        /* ===== HEADER ===== */
        $header = [];
        foreach ($columns as $col) {
            $header[] = $col['header'];
        }
        $rows[] = $header;

        /* ===== DATA ===== */
        foreach ($data as $row) {
            $rowData = [];

            foreach ($columns as $col) {
                $value = '';

                // Nested key support
                if (strpos($col['key'], '.') !== false) {
                    $keys = explode('.', $col['key']);
                    $value = $row;
                    foreach ($keys as $key) {
                        $value = is_array($value) && isset($value[$key])
                            ? $value[$key]
                            : '';
                    }
                } else {
                    $value = $row[$col['key']] ?? '';
                }

                // Formatter
                if (isset($col['formatter']) && is_callable($col['formatter'])) {
                    $value = $col['formatter']($value, $row);
                }

                $rowData[] = $value;
            }

            $rows[] = $rowData;
        }

        /* ===== EXPORT ===== */
        SimpleXLSXGen::fromArray($rows)
            ->downloadAs($filename . '.xlsx');

        return true;

    } catch (Throwable $e) {
        error_log('Excel Export Error: ' . $e->getMessage());
        return false;
    }
}

/* ================= FORMATTERS ================= */

function formatRupiahExcel($amount): string
{
    if ($amount === null || $amount === '') return '';
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function formatDateExcel($date, string $format = 'd/m/Y'): string
{
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

function formatDateTimeExcel($datetime, string $format = 'd/m/Y H:i'): string
{
    if (empty($datetime)) return '';
    return date($format, strtotime($datetime));
}
