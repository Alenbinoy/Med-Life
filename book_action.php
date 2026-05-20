<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$stmt = $pdo->prepare("INSERT INTO appointments (user_id, hospital_id, appt_date, reason, status) VALUES (?, ?, ?, ?, 'Pending')");
$stmt->execute([
    $_SESSION['user_id'],
    $_POST['hospital_id'],
    $_POST['date'],
    $_POST['reason']
]);

header("Location: appointments.php?success=1");
exit();
?>
