<?php
/**
 * Global PDF Export Helper
 * File: functions/export_pdf.php
 */

require_once __DIR__ . '/../lib/tcpdf/tcpdf.php';

/**
 * Export data to PDF
 * 
 * @param array  $data      Data yang akan di-export
 * @param array  $columns   Konfigurasi kolom
 * @param string $title     Judul dokumen
 * @param string $filename  Nama file download
 * @param array  $options   Opsi tambahan (orientation, paper_size, margins)
 * @return bool
 */
function exportToPDF(
    array $data, 
    array $columns, 
    string $title, 
    string $filename,
    array $options = []
): bool {
    try {
        // Default options
        $orientation = $options['orientation'] ?? 'P'; // P=Portrait, L=Landscape
        $paperSize = $options['paper_size'] ?? 'A4';
        $margins = $options['margins'] ?? [15, 15, 15, 15]; // [top, right, bottom, left]
        
        /* ===== CREATE PDF ===== */
        $pdf = new TCPDF($orientation, PDF_UNIT, $paperSize, true, 'UTF-8', false);
        
        /* ===== DOCUMENT INFO ===== */
        $pdf->SetCreator('Bispro System');
        $pdf->SetAuthor('Bispro Admin');
        $pdf->SetTitle($title);
        $pdf->SetSubject($title);
        
        /* ===== HEADER & FOOTER ===== */
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        
        // Custom footer
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
        $pdf->setFooterMargin(10);
        
        /* ===== MARGINS ===== */
        $pdf->SetMargins($margins[3], $margins[0], $margins[1]);
        $pdf->SetAutoPageBreak(true, $margins[2]);
        
        /* ===== FONT ===== */
        $pdf->SetFont('helvetica', '', 10);
        
        /* ===== ADD PAGE ===== */
        $pdf->AddPage();
        
        /* ===== TITLE ===== */
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, $title, 0, 1, 'C');
        $pdf->Ln(5);
        
        /* ===== METADATA ===== */
        if (isset($options['metadata'])) {
            $pdf->SetFont('helvetica', '', 9);
            foreach ($options['metadata'] as $meta) {
                $pdf->Cell(0, 5, $meta, 0, 1, 'L');
            }
            $pdf->Ln(3);
        }
        
        /* ===== TABLE ===== */
        $pdf->SetFont('helvetica', '', 9);
        
        // Calculate column widths
        $pageWidth = $pdf->getPageWidth() - $margins[1] - $margins[3];
        $colCount = count($columns);
        
        $colWidths = [];
        $totalFixedWidth = 0;
        $flexColumns = 0;
        
        foreach ($columns as $col) {
            if (isset($col['width'])) {
                $colWidths[] = $col['width'];
                $totalFixedWidth += $col['width'];
            } else {
                $flexColumns++;
                $colWidths[] = null;
            }
        }
        
        // Distribute remaining width to flex columns
        if ($flexColumns > 0) {
            $flexWidth = ($pageWidth - $totalFixedWidth) / $flexColumns;
            foreach ($colWidths as &$width) {
                if ($width === null) {
                    $width = $flexWidth;
                }
            }
        }
        
        /* ===== TABLE HEADER ===== */
        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 9);
        
        foreach ($columns as $i => $col) {
            $pdf->Cell(
                $colWidths[$i], 
                7, 
                $col['header'], 
                1, 
                0, 
                $col['align'] ?? 'L', 
                true
            );
        }
        $pdf->Ln();
        
        /* ===== TABLE DATA ===== */
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', '', 8);
        
        $fill = false;
        foreach ($data as $row) {
            // Check if we need a new page
            if ($pdf->GetY() > $pdf->getPageHeight() - 30) {
                $pdf->AddPage();
                
                // Reprint header on new page
                $pdf->SetFont('helvetica', 'B', 9);
                $pdf->SetFillColor(220, 220, 220);
                foreach ($columns as $i => $col) {
                    $pdf->Cell(
                        $colWidths[$i], 
                        7, 
                        $col['header'], 
                        1, 
                        0, 
                        $col['align'] ?? 'L', 
                        true
                    );
                }
                $pdf->Ln();
                $pdf->SetFont('helvetica', '', 8);
                $pdf->SetFillColor(255, 255, 255);
            }
            
            foreach ($columns as $i => $col) {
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
                
                $pdf->Cell(
                    $colWidths[$i], 
                    6, 
                    $value, 
                    1, 
                    0, 
                    $col['align'] ?? 'L',
                    $fill
                );
            }
            $pdf->Ln();
            $fill = !$fill;
        }
        
        /* ===== SUMMARY ===== */
        if (isset($options['summary'])) {
            $pdf->Ln(5);
            $pdf->SetFont('helvetica', 'B', 9);
            foreach ($options['summary'] as $sum) {
                $pdf->Cell(0, 6, $sum, 0, 1, 'R');
            }
        }
        
        /* ===== OUTPUT ===== */
        $pdf->Output($filename . '.pdf', 'D'); // D=Download, I=Inline view
        
        return true;
        
    } catch (Throwable $e) {
        error_log('PDF Export Error: ' . $e->getMessage());
        return false;
    }
}

/* ================= FORMATTERS FOR PDF ================= */

function formatRupiahPDF($amount): string
{
    if ($amount === null || $amount === '') return '';
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function formatDatePDF($date, string $format = 'd/m/Y'): string
{
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

function formatDateTimePDF($datetime, string $format = 'd/m/Y H:i'): string
{
    if (empty($datetime)) return '';
    return date($format, strtotime($datetime));
}

function formatNumberPDF($number, int $decimals = 0): string
{
    if ($number === null || $number === '') return '';
    return number_format((float)$number, $decimals, ',', '.');
}