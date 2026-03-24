<?php
session_start();
require_once '../api/config.php';
require_once '../api/AppointmentManager.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = getDBConnection();
$manager = new AppointmentManager($pdo);
$appointments = $manager->getAllAppointments('');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=appointments_export_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

// Header row
if (!empty($appointments)) {
    fputcsv($output, array_keys($appointments[0]));
    
    foreach ($appointments as $row) {
        fputcsv($output, $row);
    }
} else {
    fputcsv($output, ['No records found']);
}

fclose($output);
exit;
