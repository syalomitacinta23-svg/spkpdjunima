<?php
include "koneksi.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

$fakultas = [];
$res = mysqli_query($conn, "SELECT DISTINCT fakultas FROM admin WHERE fakultas IS NOT NULL AND fakultas <> '' ORDER BY fakultas");
while ($f = mysqli_fetch_assoc($res)) $fakultas[] = $f['fakultas'];

$spreadsheet = new Spreadsheet();

// Sheet 1: data pengguna
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Pengguna');
$sheet->fromArray(['NIP', 'Nama', 'Username', 'Password', 'Fakultas'], null, 'A1');

// Kolom NIP berformat teks agar tidak berubah jadi 1.98E+17
$sheet->getStyle('A2:A1000')->getNumberFormat()->setFormatCode('@');

// Contoh baris
$sheet->setCellValueExplicit('A2', '198001012005011001', DataType::TYPE_STRING);
$sheet->setCellValue('B2', 'Budi Santoso');
$sheet->setCellValue('C2', 'budi');
$sheet->setCellValue('D2', 'rahasia123');
$sheet->setCellValue('E2', $fakultas[0] ?? '');

$sheet->getStyle('A1:E1')->getFont()->setBold(true);
foreach (range('A', 'E') as $c) $sheet->getColumnDimension($c)->setAutoSize(true);

// Sheet 2: daftar fakultas valid
$ref = $spreadsheet->createSheet();
$ref->setTitle('Daftar Fakultas');
$ref->setCellValue('A1', 'Fakultas yang valid');
$ref->getStyle('A1')->getFont()->setBold(true);
foreach ($fakultas as $n => $f) $ref->setCellValue('A' . ($n + 2), $f);
$ref->getColumnDimension('A')->setAutoSize(true);

$spreadsheet->setActiveSheetIndex(0);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="template_pengguna.xlsx"');
(new Xlsx($spreadsheet))->save('php://output');
exit;