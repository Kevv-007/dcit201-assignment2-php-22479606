<?php

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 4 - Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Sample report data
$data = [
    ["name" => "Laptop", "price" => 5000, "quantity" => 5],
    ["name" => "Mouse", "price" => 150, "quantity" => 20],
    ["name" => "Keyboard", "price" => 300, "quantity" => 10]
];

echo "===== REPORT EXPORT SYSTEM =====\n\n";

// Create CSV exporter
$csvExporter = new CsvExporter("Product Report");

echo "----- CSV EXPORT -----\n";
echo $csvExporter->export($data);

if ($csvExporter->saveReport("output/products.csv", $data)) {
    echo "\nCSV report saved successfully.\n";
}

// Create Markdown exporter
$markdownExporter = new MarkdownExporter("Product Report");

echo "\n----- MARKDOWN EXPORT -----\n";
echo $markdownExporter->export($data);

if ($markdownExporter->saveReport("output/products.md", $data)) {
    echo "\nMarkdown report saved successfully.\n";
}

// Demonstrate final method
echo "\n----- FINAL METHOD -----\n";
echo "Report Title: " . $csvExporter->getReportTitle() . "\n";

// Display export timestamps
echo "\n----- TIMESTAMPS -----\n";
echo "CSV Exporter: " . $csvExporter->getTimestamp() . "\n";
echo "Markdown Exporter: " . $markdownExporter->getTimestamp() . "\n";

// Demonstrate abstraction
echo "\n----- ABSTRACTION -----\n";
echo "ReportExporter is an abstract class and cannot be instantiated directly.\n";
