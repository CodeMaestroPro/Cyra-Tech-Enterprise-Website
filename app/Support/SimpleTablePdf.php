<?php

namespace App\Support;

use Illuminate\Http\Response;

class SimpleTablePdf
{
    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string>>  $rows
     */
    public function download(string $filename, string $title, string $subtitle, array $headers, array $rows): Response
    {
        return response($this->build($title, $subtitle, $headers, $rows), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string>>  $rows
     */
    public function build(string $title, string $subtitle, array $headers, array $rows): string
    {
        $pageWidth = 842.0;
        $pageHeight = 595.0;
        $margin = 36.0;
        $headerHeight = 58.0;
        $rowHeight = 16.0;
        $usableWidth = $pageWidth - ($margin * 2);
        $columnCount = max(count($headers), 1);
        $columnWidth = $usableWidth / $columnCount;
        $rowsPerPage = max(1, (int) floor(($pageHeight - $margin - $headerHeight - $margin) / $rowHeight) - 1);
        $chunks = $rows === [] ? [[]] : array_chunk($rows, $rowsPerPage);
        $objects = [];
        $pageIds = [];

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';
        $nextId = 5;

        foreach ($chunks as $pageIndex => $pageRows) {
            $content = $this->pageContent(
                $title,
                $subtitle,
                $headers,
                $pageRows,
                $pageIndex + 1,
                count($chunks),
                $pageWidth,
                $pageHeight,
                $margin,
                $headerHeight,
                $rowHeight,
                $columnWidth,
            );

            $contentId = $nextId++;
            $pageId = $nextId++;
            $objects[$contentId] = '<< /Length '.strlen($content)." >>\nstream\n".$content."\nendstream";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Contents %d 0 R /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> >>',
                $pageWidth,
                $pageHeight,
                $contentId,
            );
            $pageIds[] = $pageId;
        }

        $objects[2] = sprintf(
            '<< /Type /Pages /Kids [%s] /Count %d >>',
            collect($pageIds)->map(fn (int $id) => $id.' 0 R')->implode(' '),
            count($pageIds),
        );

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$body."\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= 'xref
0 '.($maxId + 1)."
0000000000 65535 f \n";

        for ($id = 1; $id <= $maxId; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id] ?? 0);
        }

        $pdf .= 'trailer
<< /Size '.($maxId + 1).' /Root 1 0 R >>
startxref
'.$xrefPosition.'
%%EOF';

        return $pdf;
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string>>  $rows
     */
    private function pageContent(
        string $title,
        string $subtitle,
        array $headers,
        array $rows,
        int $pageNumber,
        int $pageCount,
        float $pageWidth,
        float $pageHeight,
        float $margin,
        float $headerHeight,
        float $rowHeight,
        float $columnWidth,
    ): string {
        $commands = [];
        $top = $pageHeight - $margin;

        $commands[] = $this->text(2, 16, $margin, $top - 14, $title);
        $commands[] = $this->text(1, 9, $margin, $top - 28, $subtitle);
        $commands[] = $this->text(1, 8, $pageWidth - $margin - 80, $top - 14, 'Page '.$pageNumber.' of '.$pageCount);

        $tableTop = $top - $headerHeight;
        $commands[] = $this->rect($margin, $tableTop - $rowHeight, $pageWidth - ($margin * 2), $rowHeight, '0.85 0.90 0.97');
        $x = $margin;

        foreach ($headers as $header) {
            $commands[] = $this->text(2, 8, $x + 3, $tableTop - 12, $header, (int) $columnWidth - 6);
            $x += $columnWidth;
        }

        $y = $tableTop - $rowHeight;

        if ($rows === []) {
            $commands[] = $this->text(1, 9, $margin + 3, $y - 14, 'No applications in this selection.');
        }

        foreach ($rows as $index => $row) {
            $y -= $rowHeight;

            if ($index % 2 === 1) {
                $commands[] = $this->rect($margin, $y, $pageWidth - ($margin * 2), $rowHeight, '0.96 0.97 0.99');
            }

            $x = $margin;

            foreach (array_values($row) as $cell) {
                $commands[] = $this->text(1, 8, $x + 3, $y + 5, (string) $cell, (int) $columnWidth - 6);
                $x += $columnWidth;
            }
        }

        return implode("\n", array_filter($commands));
    }

    private function text(int $font, float $size, float $x, float $y, string $value, int $maxChars = 0): string
    {
        $text = $this->pdfText($value, $maxChars);

        return sprintf(
            'BT /F%d %.2F Tf %.2F %.2F Td (%s) Tj ET',
            $font,
            $size,
            $x,
            $y,
            $text,
        );
    }

    private function rect(float $x, float $y, float $width, float $height, string $color): string
    {
        return sprintf(
            '%s rg %.2F %.2F %.2F %.2F re f 0 0 0 rg',
            $color,
            $x,
            $y,
            $width,
            $height,
        );
    }

    private function pdfText(string $value, int $maxChars = 0): string
    {
        $text = iconv('UTF-8', 'Windows-1252//TRANSLIT', $value);

        if ($text === false) {
            $text = $value;
        }

        $text = preg_replace('/[\x00-\x1F]/', ' ', $text) ?? $text;

        if ($maxChars > 0 && strlen($text) > $maxChars) {
            $text = rtrim(substr($text, 0, max(1, $maxChars - 3))).'...';
        }

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
