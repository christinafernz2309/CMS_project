<?php
require 'db.php';

$id = intval($_POST['id'] ?? 0);

if (!$id) {
    header('Location: admin.php?error=Invalid+ID');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM appointments WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: admin.php?success=Appointment+deleted');
} catch (PDOException $e) {
    header('Location: admin.php?error=Failed+to+delete+appointment');
}
exit;
?>
