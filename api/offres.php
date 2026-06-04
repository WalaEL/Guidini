<?php
// api/offres.php
require_once '../includes/db.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ── GET : liste des offres publiques ──
if ($method === 'GET' && $action === 'list') {
    $region = $_GET['region'] ?? '';
    $type   = $_GET['type']   ?? '';

    $sql    = "SELECT * FROM offres WHERE status = 'actif'";
    $params = [];
    if ($region) { $sql .= " AND region = ?"; $params[] = $region; }
    if ($type)   { $sql .= " AND type = ?";   $params[] = $type; }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── GET : liste admin ──
if ($action === 'admin_list') {
    requireAdmin();
    $stmt = $pdo->query("SELECT * FROM offres ORDER BY created_at DESC");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── POST : ajouter offre (admin) ──
if ($method === 'POST' && $action === 'add') {
    requireAdmin();
    $nom    = trim($_POST['nom']         ?? '');
    $type   = $_POST['type']        ?? 'hotel';
    $region = $_POST['region']      ?? 'sousse';
    $prix   = floatval($_POST['prix']    ?? 0);
    $unite  = $_POST['unite']       ?? 'nuit';
    $desc   = trim($_POST['description'] ?? '');
    $badge  = trim($_POST['badge']       ?? '') ?: null;
    $emoji  = $_POST['emoji']       ?? '🏨';

    if (!$nom || $prix <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nom et prix requis.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO offres (nom,type,region,prix,unite,description,badge,emoji) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$nom, $type, $region, $prix, $unite, $desc, $badge, $emoji]);
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

// ── POST : modifier offre (admin) ──
if ($method === 'POST' && $action === 'edit') {
    requireAdmin();
    $id     = intval($_POST['id']        ?? 0);
    $nom    = trim($_POST['nom']         ?? '');
    $type   = $_POST['type']        ?? 'hotel';
    $region = $_POST['region']      ?? 'sousse';
    $prix   = floatval($_POST['prix']    ?? 0);
    $unite  = $_POST['unite']       ?? 'nuit';
    $desc   = trim($_POST['description'] ?? '');
    $badge  = trim($_POST['badge']       ?? '') ?: null;
    $emoji  = $_POST['emoji']       ?? '🏨';

    if (!$id || !$nom || $prix <= 0) {
        echo json_encode(['success' => false, 'message' => 'Données invalides.']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE offres SET nom=?,type=?,region=?,prix=?,unite=?,description=?,badge=?,emoji=? WHERE id=?");
    $stmt->execute([$nom, $type, $region, $prix, $unite, $desc, $badge, $emoji, $id]);
    echo json_encode(['success' => true]);
    exit;
}

// ── POST : supprimer offre (admin) ──
if ($method === 'POST' && $action === 'delete') {
    requireAdmin();
    $id = intval($_POST['id'] ?? 0);
    if (!$id) { echo json_encode(['success' => false, 'message' => 'ID invalide.']); exit; }
    $pdo->prepare("DELETE FROM offres WHERE id=?")->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);