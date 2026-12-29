<?php

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 4 - Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function export(array $data): string
    {
        return $this->formatReport($data);
    }

    protected function formatReport(array $data): string
    {
        if (empty($data)) {
            return "No data available.\n";
        }

        $output = fopen('php://temp', 'r+');

        fputcsv($output, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return $csvContent;
    }
}
