<?php

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 4 - Abstraction

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $reportTitle;

    public function __construct(string $reportTitle)
    {
        $this->reportTitle = $reportTitle;
    }

    abstract protected function formatReport(array $data): string;

    final public function getReportTitle(): string
    {
        return $this->reportTitle;
    }

    public function saveReport(string $filename, array $data): bool
    {
        $content = $this->export($data);

        return file_put_contents($filename, $content) !== false;
    }
}
