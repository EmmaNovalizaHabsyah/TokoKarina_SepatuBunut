<?php
require_once __DIR__ . '/../config/app.php';
require_admin();

// Paksa browser untuk tidak menyimpan cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$period = clean_input($_GET['period'] ?? 'bulanan');

$orderModel = new Order();
$report = new Report();

// Ambil data terbaru berdasarkan periode yang dikirim via URL
$orders = $orderModel->reportByPeriod($period);

// Generate PDF
$report->streamPdf('Laporan Penjualan - ' . ucfirst($period), $orders);
exit;