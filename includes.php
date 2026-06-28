<?php
session_start();
require_once __DIR__ . '/config/db.php';
function checkRole($role) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header('Location: /assignpro/login.php');
        exit;
    }
}
function e($value) { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function notifyUser($conn, $userId, $message, $type='info') {
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $message, $type);
    $stmt->execute();
}
?>
