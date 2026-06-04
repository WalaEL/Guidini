<?php
// admin/get_users.php
require_once '../includes/session.php';
require_once '../includes/db.php';
requireAdmin();
 
header('Content-Type: application/json');
$stmt = $pdo->query("SELECT id, nom, email, role, type, status, created_at FROM users ORDER BY created_at DESC");
echo json_encode($stmt->fetchAll());