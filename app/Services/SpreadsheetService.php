<?php

namespace App\Services;

use ZipArchive;

class SpreadsheetService
{
    /**
     * Read rows from an uploaded .xlsx or .csv/.txt spreadsheet into [headers, associative rows].
     *
     * @return array{headers: array<int, string>, rows: array<int, array<string, mixed>>}
     */
    public static function readSpreadsheet(string $filePath, ?string $extension = null): array
    {
        $ext = strtolower($extension ?: pathinfo($filePath, PATHINFO_EXTENSION));
        if (in_array($ext, ['csv', 'txt'], true)) {
            return self::readCsv($filePath);
        }
        if ($ext === 'xlsx') {
            return self::readXlsx($filePath);
        }

        throw new \InvalidArgumentException("Unsupported spreadsheet format '.{$ext}'. Please upload .xlsx or .csv.");
    }

    /**
     * Read CSV into normalized headers + rows.
     */
    protected static function readCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Unable to open uploaded CSV file.');
        }

        $rawRows = [];
        while (($row = fgetcsv($handle)) !== false) {
            // Strip UTF-8 BOM on first cell if present
            if (empty($rawRows) && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $row[0]);
            }
            $rawRows[] = $row;
        }
        fclose($handle);

        return self::mapRowsWithHeaders($rawRows);
    }

    /**
     * Read Excel OpenXML (.xlsx) using PHP's native ZipArchive & DOMDocument.
     */
    protected static function readXlsx(string $filePath): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new \RuntimeException('PHP ZipArchive extension is required to read .xlsx files.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Unable to open .xlsx archive. Make sure the file is a valid Excel workbook.');
        }

        try {
            // 1. Parse shared strings table (handles both plain <t> and rich-text <r><t>)
            $sharedStrings = [];
            $ssXmlStr = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXmlStr !== false) {
                $ssDom = new \DOMDocument();
                if (@$ssDom->loadXML($ssXmlStr)) {
                    foreach ($ssDom->getElementsByTagName('si') as $siNode) {
                        $buf = '';
                        foreach ($siNode->getElementsByTagName('t') as $tNode) {
                            $buf .= $tNode->textContent;
                        }
                        $sharedStrings[] = $buf;
                    }
                }
            }

            // 2. Locate first worksheet XML
            $sheetXmlStr = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXmlStr === false) {
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    if (is_string($name) && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                        $sheetXmlStr = $zip->getFromName($name);
                        break;
                    }
                }
            }
            if ($sheetXmlStr === false) {
                throw new \RuntimeException('No worksheet found inside .xlsx file.');
            }

            $sheetDom = new \DOMDocument();
            if (!@$sheetDom->loadXML($sheetXmlStr)) {
                throw new \RuntimeException('Worksheet XML inside .xlsx could not be parsed.');
            }

            $rawRows = [];
            foreach ($sheetDom->getElementsByTagName('row') as $rowNode) {
                $rowCells = [];
                $maxCol = -1;
                $fallbackCol = 0;

                foreach ($rowNode->getElementsByTagName('c') as $cell) {
                    $ref = $cell->getAttribute('r');
                    if ($ref !== '' && preg_match('/^([A-Z]+)\d+$/i', $ref, $m)) {
                        $colIdx = self::columnLettersToIndex($m[1]);
                    } else {
                        $colIdx = $fallbackCol;
                    }
                    $fallbackCol = $colIdx + 1;
                    if ($colIdx > $maxCol) {
                        $maxCol = $colIdx;
                    }

                    $type = $cell->getAttribute('t');
                    $val = '';
                    if ($type === 's') {
                        $vText = $cell->getElementsByTagName('v')->item(0)?->textContent ?? '0';
                        $val = $sharedStrings[(int) $vText] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $buf = '';
                        foreach ($cell->getElementsByTagName('t') as $tNode) {
                            $buf .= $tNode->textContent;
                        }
                        $val = $buf;
                    } elseif ($type === 'b') {
                        $vText = $cell->getElementsByTagName('v')->item(0)?->textContent ?? '0';
                        $val = $vText === '1' ? '1' : '0';
                    } else {
                        $val = $cell->getElementsByTagName('v')->item(0)?->textContent ?? '';
                    }

                    $rowCells[$colIdx] = trim($val);
                }

                if ($maxCol >= 0) {
                    $denseRow = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $denseRow[] = $rowCells[$c] ?? '';
                    }
                    $rawRows[] = $denseRow;
                }
            }

            return self::mapRowsWithHeaders($rawRows);
        } finally {
            $zip->close();
        }
    }

    /**
     * Write headers & tabular rows to a clean, Excel-compatible .xlsx file.
     *
     * @param array<int, string> $headers
     * @param array<int, array<int, mixed>> $rows
     */
    public static function writeXlsx(string $outputPath, array $headers, array $rows, string $sheetTitle = 'Products'): bool
    {
        if (!class_exists(ZipArchive::class)) {
            throw new \RuntimeException('PHP ZipArchive extension is required to export .xlsx files.');
        }

        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $safeSheetTitle = htmlspecialchars(substr(preg_replace('/[\\\\\\/\\?\\*\\[\\]:]/', '', $sheetTitle) ?: 'Products', 0, 31), ENT_XML1);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $safeSheetTitle . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        // Style 0 = regular, Style 1 = bold dark header with warm yellow fill
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1F2937"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEF08A"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetData>';

        $allRows = array_merge([$headers], $rows);
        foreach ($allRows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $styleAttr = $rIdx === 0 ? ' s="1"' : '';
            $sheetXml .= '<row r="' . $rowNum . '">';
            foreach (array_values($row) as $cIdx => $cellValue) {
                $colRef = self::indexToColumnLetters($cIdx) . $rowNum;
                if ($rIdx > 0 && (is_int($cellValue) || is_float($cellValue))) {
                    $sheetXml .= '<c r="' . $colRef . '"><v>' . $cellValue . '</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $cellValue, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $escaped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $escaped);
                    $sheetXml .= '<c r="' . $colRef . '"' . $styleAttr . ' t="inlineStr"><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return true;
    }

    /**
     * Map raw indexed rows into snake_case associative arrays using row 0 as headers.
     */
    protected static function mapRowsWithHeaders(array $rawRows): array
    {
        if (empty($rawRows)) {
            return ['headers' => [], 'rows' => []];
        }

        // Find first non-empty row as header
        $headerIdx = null;
        foreach ($rawRows as $idx => $r) {
            if (!empty(array_filter($r, fn ($v) => trim((string) $v) !== ''))) {
                $headerIdx = $idx;
                break;
            }
        }
        if ($headerIdx === null) {
            return ['headers' => [], 'rows' => []];
        }

        $headers = array_map(function ($h) {
            $norm = strtolower(trim((string) $h));
            $norm = preg_replace('/[^a-z0-9]+/', '_', $norm);
            return trim((string) $norm, '_');
        }, $rawRows[$headerIdx]);

        $mapped = [];
        for ($i = $headerIdx + 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            if (empty(array_filter($row, fn ($v) => trim((string) $v) !== ''))) {
                continue;
            }
            $assoc = ['_row_number' => $i + 1];
            foreach ($headers as $cIdx => $key) {
                if ($key !== '') {
                    $assoc[$key] = trim((string) ($row[$cIdx] ?? ''));
                }
            }
            $mapped[] = $assoc;
        }

        return ['headers' => array_values(array_filter($headers)), 'rows' => $mapped];
    }

    protected static function columnLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }

    protected static function indexToColumnLetters(int $index): string
    {
        $letters = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letters = chr(ord('A') + $rem) . $letters;
            $n = intdiv($n - 1, 26);
        }
        return $letters;
    }
}
