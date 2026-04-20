<?php
/**
 * Global Excel Import Helper
 * File: functions/import_excel.php
 */

require_once __DIR__ . '/../lib/simplexlsx/src/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;

/**
 * Import data from Excel
 *
 * @param string        $filePath
 * @param array         $columns   ['Nama Kolom Excel' => 'field_db']
 * @param callable|null $validator
 * @param callable|null $processor
 * @return array
 */
function importFromExcel(string $filePath, array $columns, $validator = null, $processor = null): array
{
    $result = [
        'success'  => false,
        'imported' => 0,
        'failed'   => 0,
        'errors'   => [],
        'data'     => [],
    ];

    try {
        if (!file_exists($filePath)) {
            $result['errors'][] = 'File tidak ditemukan';
            return $result;
        }

        /* ===== LOAD EXCEL ===== */
        if (!$xlsx = SimpleXLSX::parse($filePath)) {
            $result['errors'][] = SimpleXLSX::parseError();
            return $result;
        }

        $rows = $xlsx->rows();

        if (empty($rows) || count($rows) < 2) {
            $result['errors'][] = 'File Excel kosong atau tidak valid';
            return $result;
        }

        /* ===== HEADER ===== */
        $headers = array_map('trim', array_shift($rows));

        /* ===== PROCESS ROWS ===== */
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            // Skip empty row
            if (empty(array_filter($row, fn($v) => trim($v) !== ''))) {
                continue;
            }

            /* ===== MAP COLUMNS ===== */
            $mappedData = [];

            foreach ($columns as $excelHeader => $dbField) {
                $colIndex = array_search($excelHeader, $headers, true);
                $mappedData[$dbField] = ($colIndex !== false && isset($row[$colIndex]))
                    ? trim($row[$colIndex])
                    : '';
            }

            /* ===== VALIDATION ===== */
            if ($validator && is_callable($validator)) {
                $validation = $validator($mappedData, $rowNumber);
                if ($validation !== true) {
                    $result['failed']++;
                    $result['errors'][] = "Baris {$rowNumber}: {$validation}";
                    continue;
                }
            }

            /* ===== PROCESS ===== */
            if ($processor && is_callable($processor)) {
                $process = $processor($mappedData, $rowNumber);
                if ($process !== true) {
                    $result['failed']++;
                    $result['errors'][] = "Baris {$rowNumber}: {$process}";
                    continue;
                }
            }

            $result['imported']++;
            $result['data'][] = $mappedData;
        }

        $result['success'] = $result['imported'] > 0;

    } catch (Throwable $e) {
        error_log('Excel Import Error: ' . $e->getMessage());
        $result['errors'][] = $e->getMessage();
    }

    return $result;
}

/* ================= VALIDATORS ================= */

function validateRequired(array $data, array $requiredFields, array $labels = [])
{
    $errors = [];

    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            $label = $labels[$field] ?? $field;
            $errors[] = "{$label} tidak boleh kosong";
        }
    }

    return empty($errors) ? true : implode(', ', $errors);
}

function validateNumeric($value, string $fieldName)
{
    if ($value !== '' && !is_numeric($value)) {
        return "{$fieldName} harus berupa angka";
    }
    return true;
}

function validateEmail($email, string $fieldName = 'Email')
{
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "{$fieldName} tidak valid";
    }
    return true;
}

function cleanNumeric($value)
{
    if ($value === null) return '';
    $value = preg_replace('/[^\d,.-]/', '', $value);
    return str_replace(',', '.', $value);
}
