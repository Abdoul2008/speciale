<?php

namespace App\Traits;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait ExportableTrait
{
    /**
     * Convertit un index numérique en lettre de colonne Excel
     * 0 => A, 1 => B, 25 => Z, 26 => AA, 27 => AB, etc.
     */
    public function getColumnLetter($index)
    {
        $letters = '';
        while ($index >= 0) {
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = intval($index / 26) - 1;
        }
        return $letters;
    }

    /**
     * Exporte les données en Excel
     */
    public function exportToExcel($data, $filename, $headers)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Ajouter les headers
        foreach ($headers as $index => $header) {
            $colLetter = $this->getColumnLetter($index);
            $sheet->setCellValue($colLetter . '1', $header);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // Ajouter les données
        $row = 2;
        foreach ($data as $item) {
            foreach ($headers as $index => $header) {
                $colLetter = $this->getColumnLetter($index);
                $value = $item->{$header} ?? '';
                $sheet->setCellValue($colLetter . $row, $value);
            }
            $row++;
        }

        // Créer le writer et retourner le fichier
        $writer = new Xlsx($spreadsheet);
        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="' . $filename . '.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }

    /**
     * Exporte les données en TXT (format tab-separated)
     */
    public function exportToTxt($data, $filename, $headers)
    {
        $content = implode("\t", $headers) . "\n";

        foreach ($data as $item) {
            $values = [];
            foreach ($headers as $header) {
                $values[] = $item->{$header} ?? '';
            }
            $content .= implode("\t", $values) . "\n";
        }

        $response = new StreamedResponse(function () use ($content) {
            echo $content;
        });
        $response->headers->set('Content-Type', 'text/plain; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment;filename="' . $filename . '.txt"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
