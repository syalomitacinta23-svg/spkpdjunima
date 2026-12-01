<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "koneksi.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

// Aktifkan jika ingin membatasi hanya superadmin (sesuaikan nama session login Anda):
// if (($_SESSION['role'] ?? '') !== 'superadmin') { die('Akses ditolak.'); }

// Filter fakultas (opsional): export_pengguna.php?fakultas=Teknik
$filterFakultas = trim($_GET['fakultas'] ?? '');

if ($filterFakultas !== '') {
    $stmt = $conn->prepare("SELECT id_user, nip, nama, username, fakultas, role FROM pengguna WHERE fakultas = ? ORDER BY id_user ASC");
    $stmt->bind_param("s", $filterFakultas);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, "SELECT id_user, nip, nama, username, fakultas, role FROM pengguna ORDER BY id_user ASC");
}

$labelRole = [
    'superadmin'     => 'Admin Pusat',
    'admin_fakultas' => 'Admin Fakultas',
    'user'           => 'Dosen/Staf',
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Pengguna');

// Header
$headers = ['No', 'NIP', 'Nama', 'Username', 'Fakultas', 'Role'];
$sheet->fromArray($headers, null, 'A1');
$sheet->getStyle('A1:F1')->getFont()->setBold(true);
$sheet->getStyle('A1:F1')->getFill()
      ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
      ->getStartColor()->setRGB('D9E2F3');

// Kolom NIP berformat teks agar tidak jadi 1.98E+17
$sheet->getStyle('B:B')->getNumberFormat()->setFormatCode('@');

// Isi data. Semua teks ditulis eksplisit sebagai string
// supaya nilai berawalan = + - @ tidak dibaca Excel sebagai rumus.
$baris = 2;
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $role = $labelRole[$row['role'] ?? 'user'] ?? ($row['role'] ?? '');

    $sheet->setCellValue('A' . $baris, $no);
    $sheet->setCellValueExplicit('B' . $baris, (string)$row['nip'], DataType::TYPE_STRING);
    $sheet->setCellValueExplicit('C' . $baris, (string)($row['nama'] ?? ''), DataType::TYPE_STRING);
    $sheet->setCellValueExplicit('D' . $baris, (string)$row['username'], DataType::TYPE_STRING);
    $sheet->setCellValueExplicit('E' . $baris, (string)($row['fakultas'] ?? ''), DataType::TYPE_STRING);
    $sheet->setCellValueExplicit('F' . $baris, (string)$role, DataType::TYPE_STRING);

    $baris++;
    $no++;
}

foreach (range('A', 'F') as $c) $sheet->getColumnDimension($c)->setAutoSize(true);
$sheet->freezePane('A2');

// Nama file
$suffix = $filterFakultas !== '' ? '_' . preg_replace('/[^A-Za-z0-9]+/', '_', $filterFakultas) : '';
$namaFile = 'data_pengguna' . $suffix . '_' . date('Y-m-d') . '.xlsx';

// Pastikan tidak ada output lain sebelum file dikirim
if (ob_get_length()) ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');
(new Xlsx($spreadsheet))->save('php://output');
exit;