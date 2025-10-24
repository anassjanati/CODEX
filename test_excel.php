<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create new Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Add some data
$sheet->setCellValue('A1', 'Hello');
$sheet->setCellValue('B1', 'World!');

// Save file
$writer = new Xlsx($spreadsheet);
$writer->save(__DIR__ . '/Public/uploads/test.xlsx');

echo "✅ Excel file created successfully!";
