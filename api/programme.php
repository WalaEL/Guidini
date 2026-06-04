<?php
// api/programme.php
require_once '../includes/db.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── POST : sauvegarder un programme ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save') {
    requireLogin();

    $type_voyageur = $_POST['type_voyageur'] ?? '';
    $duree         = $_POST['duree']         ?? '';
    $interets      = $_POST['interets']      ?? '';
    $budget        = $_POST['budget']        ?? '';
    $region_pref   = $_POST['region_pref']   ?? '';
    $avec_guide    = intval($_POST['avec_guide'] ?? 1);

    $stmt = $pdo->prepare("
        INSERT INTO programmes (user_id, type_voyageur, duree, interets, budget, region_pref, avec_guide)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->execute([$_SESSION['user_id'], $type_voyageur, $duree, $interets, $budget, $region_pref, $avec_guide]);

    echo json_encode(['success' => true, 'message' => 'Programme sauvegardé !']);
    exit;
}

// ── GET : mon dernier programme ──
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'get') {
    if (!isLoggedIn()) { echo json_encode(['success' => false]); exit; }

    $stmt = $pdo->prepare("SELECT * FROM programmes WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $prog = $stmt->fetch();
    echo json_encode(['success' => true, 'data' => $prog ?: null]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);