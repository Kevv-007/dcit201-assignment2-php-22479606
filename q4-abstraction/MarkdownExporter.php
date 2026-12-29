<?php

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 4 - Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function export(array $data): string
    {
        return $this->formatReport($data);
    }

    protected function formatReport(array $data): string
    {
        if (empty($data)) {
            return "# " . $this->reportTitle . "\n\nNo data available.\n";
        }

        $output = "# " . $this->reportTitle . "\n\n";

        $headers = array_keys($data[0]);

        $output .= "| " . implode(" | ", $headers) . " |\n";

        $output .= "| " . implode(" | ", array_fill(0, count($headers), "---")) . " |\n";

        foreach ($data as $row) {
            $output .= "| " . implode(" | ", array_values($row)) . " |\n";
        }

        $output .= "\n**Exported on:** " . $this->getTimestamp() . "\n";

        return $output;
    }
}

