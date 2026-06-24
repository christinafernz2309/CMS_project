<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name             = trim($_POST['name'] ?? '');
$email            = trim($_POST['email'] ?? '');
$service          = trim($_POST['service'] ?? '');
$appointment_time = trim($_POST['appointment_time'] ?? '');

// Server-side validation
if (!$name || !$email || !$service || !$appointment_time) {
    header('Location: index.php?error=All+fields+are+required');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=Invalid+email+address');
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO appointments (name, email, service, appointment_time) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $service, $appointment_time]);
    header('Location: index.php?success=1');
} catch (PDOException $e) {
    header('Location: index.php?error=Failed+to+save+appointment');
}
exit;
?>
