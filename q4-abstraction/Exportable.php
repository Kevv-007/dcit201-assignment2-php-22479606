
<?php

interface Exportable
{
    public function export(array $data): string;

    public function saveReport(string $filename, array $data): bool;
}
