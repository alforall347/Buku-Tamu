<?php
include_once('function.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['export'])) {
    header("Location: laporan.php");
    exit;
}

$tanggal_awal  = mysqli_real_escape_string($koneksi, $_POST['tanggal_awal']);
$tanggal_akhir = mysqli_real_escape_string($koneksi, $_POST['tanggal_akhir']);
$tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tanggal ASC, id_tamu ASC");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// header kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Tamu');
$sheet->setCellValue('D1', 'Alamat');
$sheet->setCellValue('E1', 'No. Telp/HP');
$sheet->setCellValue('F1', 'Bertemu Dengan');
$sheet->setCellValue('G1', 'Kepentingan');

// isi data
$no  = 1;
$row = 2;
foreach ($tamu as $t) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $t['tanggal']);
    $sheet->setCellValue('C' . $row, $t['nama_tamu']);
    $sheet->setCellValue('D' . $row, $t['alamat']);
    $sheet->setCellValueExplicit('E' . $row, $t['no_hp'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
    $sheet->setCellValue('F' . $row, $t['bertemu']);
    $sheet->setCellValue('G' . $row, $t['kepentingan']);
    $row++;
}

$namaFile = 'laporan-tamu-' . $tanggal_awal . '-sd-' . $tanggal_akhir . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
