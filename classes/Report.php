<?php

class Report
{
    public function streamPdf(string $title, array $orders): void
    {
        $lines = [$title, ''];
        $total = 0;

        foreach ($orders as $order) {
            $line = sprintf(
                '%s | %s | %s | %s',
                $order['kode_pesanan'],
                $order['nama'] ?? 'Pelanggan',
                date('d-m-Y', strtotime($order['tanggal_pesanan'])),
                money((float) $order['total'])
            );
            $lines[] = $line;
            $total += (float) $order['total'];
        }

        $lines[] = '';
        $lines[] = 'Total Penjualan: ' . money($total);

        $content = "BT\n/F1 12 Tf\n14 TL\n50 780 Td\n";
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $content .= "T*\n";
            }
            $safe = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $content .= '(' . $safe . ") Tj\n";
        }
        $content .= "ET";

        $objects = [];
        $objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>";
        $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $objects[] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream";

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $objectNumber = $index + 1;
            $pdf .= $objectNumber . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="laporan-penjualan-sepatu-bunut.pdf"');
        echo $pdf;
        exit;
    }
}
