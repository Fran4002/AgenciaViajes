<?php

namespace App\Support;

class SimplePdf
{
    /**
     * @param  array<int, string>  $lines
     */
    public static function fromLines(array $lines): string
    {
        $contentStream = self::buildContentStream($lines);

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            sprintf("5 0 obj\n<< /Length %d >>\nstream\n%s\nendstream\nendobj\n", strlen($contentStream), $contentStream),
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefStart = strlen($pdf);
        $pdf .= sprintf("xref\n0 %d\n", count($objects) + 1);
        $pdf .= "0000000000 65535 f \n";

        for ($index = 1; $index <= count($objects); $index++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$index]);
        }

        $pdf .= sprintf(
            "trailer\n<< /Size %d /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF",
            count($objects) + 1,
            $xrefStart
        );

        return $pdf;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private static function buildContentStream(array $lines): string
    {
        $stream = "BT\n/F1 12 Tf\n50 760 Td\n16 TL\n";

        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $stream .= "T*\n";
            }

            $stream .= sprintf('(%s) Tj', self::escapeLine($line))."\n";
        }

        $stream .= 'ET';

        return $stream;
    }

    private static function escapeLine(string $line): string
    {
        $sanitized = preg_replace('/[^\x20-\x7E]/', '?', $line) ?? '';

        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            $sanitized
        );
    }
}
