<?php

//Name: Kevin Asare Sintim
//Student ID: 22479606
//Question: 4 - Abstraction


interface Exportable
{
    public function export(array $data): string;

    public function saveReport(string $filename, array $data): bool;
}
