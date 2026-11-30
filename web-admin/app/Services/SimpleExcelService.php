<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class SimpleExcelService
{
    /**
     * Generate dan download file Microsoft Excel (.xlsx) dengan styling tabel mewah.
     *
     * @param string $filename Nama file yang didownload (misal: cika_logs.xlsx)
     * @param string $sheetTitle Nama tab sheet
     * @param array $headers Daftar judul kolom ['ID', 'Waktu', ...]
     * @param array $widths Lebar kolom dalam karakter Excel [8, 20, 35, ...]
     * @param iterable $rows Generator / Array baris data
     * @param int $rowHeight Tinggi setiap baris data dalam point Excel (default: 300)
     * @return BinaryFileResponse
     */
    public static function download(string $filename, string $sheetTitle, array $headers, array $widths, iterable $rows, int $rowHeight = 300): BinaryFileResponse
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'cika_xlsx_');
        $zip = new ZipArchive();
        $zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $safeTitle = htmlspecialchars(mb_substr($sheetTitle, 0, 31), ENT_XML1);
        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="' . $safeTitle . '" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        // 5. xl/styles.xml (Palet Warna Modern: Header Navy Blue #1E3A8A, Zebra Row #F8FAFC, Thin Border #CBD5E1)
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="2">
        <font><sz val="10"/><color theme="1"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10.5"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
    </fonts>
    <fills count="4">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>
    </fills>
    <borders count="2">
        <border><left/><right/><top/><bottom/><diagonal/></border>
        <border>
            <left style="thin"><color rgb="FFCBD5E1"/></left>
            <right style="thin"><color rgb="FFCBD5E1"/></right>
            <top style="thin"><color rgb="FFCBD5E1"/></top>
            <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>
        </border>
    </borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="4">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
        <!-- s="1": Header Cell (Navy Blue, Bold White Text, Thin Border, Center) -->
        <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">
            <alignment horizontal="center" vertical="center" wrapText="1"/>
        </xf>
        <!-- s="2": Normal Data Cell (Regular Text, Thin Border, Top-Align, Auto-Wrap) -->
        <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1">
            <alignment vertical="top" wrapText="1"/>
        </xf>
        <!-- s="3": Alternating Data Cell (Soft Gray #F8FAFC, Thin Border, Top-Align, Auto-Wrap) -->
        <xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">
            <alignment vertical="top" wrapText="1"/>
        </xf>
    </cellXfs>
</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml
        $sheetXml = self::buildSheetXml($headers, $widths, $rows, $rowHeight);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ])->deleteFileAfterSend(true);
    }

    private static function buildSheetXml(array $headers, array $widths, iterable $rows, int $rowHeight = 300): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n";

        // Lebar Kolom
        $xml .= "    <cols>\n";
        foreach ($widths as $idx => $w) {
            $colNum = $idx + 1;
            $xml .= "        <col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$w}\" customWidth=\"1\"/>\n";
        }
        $xml .= "    </cols>\n";

        $xml .= "    <sheetData>\n";

        // Row 1: Header
        $xml .= "        <row r=\"1\" ht=\"28\" customHeight=\"1\">\n";
        foreach ($headers as $colIdx => $hText) {
            $cellRef = self::colLetter($colIdx) . '1';
            $escaped = htmlspecialchars((string) $hText, ENT_XML1, 'UTF-8');
            $xml .= "            <c r=\"{$cellRef}\" s=\"1\" t=\"inlineStr\"><is><t>{$escaped}</t></is></c>\n";
        }
        $xml .= "        </row>\n";

        // Data Rows (Tinggi baris diseragamkan sesuai permintaan user, misal: 300pt)
        $rowNum = 2;
        foreach ($rows as $row) {
            $styleId = ($rowNum % 2 === 0) ? '2' : '3';
            $xml .= "        <row r=\"{$rowNum}\" ht=\"{$rowHeight}\" customHeight=\"1\">\n";

            foreach (array_values($row) as $colIdx => $val) {
                $cellRef = self::colLetter($colIdx) . $rowNum;
                $cleanVal = str_replace(["\r\n", "\r"], "\n", (string) $val);
                $escaped = htmlspecialchars($cleanVal, ENT_XML1, 'UTF-8');
                $xml .= "            <c r=\"{$cellRef}\" s=\"{$styleId}\" t=\"inlineStr\"><is><t xml:space=\"preserve\">{$escaped}</t></is></c>\n";
            }

            $xml .= "        </row>\n";
            $rowNum++;
        }

        $xml .= "    </sheetData>\n";
        $xml .= "</worksheet>";

        return $xml;
    }

    private static function colLetter(int $i): string
    {
        $letters = '';
        while ($i >= 0) {
            $letters = chr($i % 26 + 65) . $letters;
            $i = intdiv($i, 26) - 1;
        }
        return $letters;
    }
}
