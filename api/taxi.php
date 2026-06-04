<?php
// api/taxi.php
require_once '../includes/db.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── GET : liste des guides disponibles ──
if ($method === 'GET' && $action === 'guides') {
    $stmt = $pdo->query("SELECT * FROM guides WHERE status='disponible' ORDER BY nom");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── POST : créer une réservation ──
if ($method === 'POST' && $action === 'reserver') {
    requireLogin();

    $type      = $_POST['type']          ?? 'taxi';
    $depart    = trim($_POST['depart']   ?? '');
    $dest      = trim($_POST['destination'] ?? '');
    $date      = $_POST['date']          ?? '';
    $heure     = $_POST['heure']         ?? '';
    $passagers = intval($_POST['passagers'] ?? 1);
    $notes     = trim($_POST['notes']    ?? '');
    $guide_id  = ($type === 'guide') ? intval($_POST['guide_id'] ?? 0) : null;

    if (!$depart || !$dest || !$date || !$heure) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs obligatoires.']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO reservations (user_id, type, guide_id, depart, destination, date_dep, heure_dep, passagers, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$_SESSION['user_id'], $type, $guide_id, $depart, $dest, $date, $heure, $passagers, $notes]);

    echo json_encode(['success' => true, 'message' => 'Réservation confirmée ! Vous serez contacté sous peu.']);
    exit;
}

// ── GET : mes réservations ──
if ($method === 'GET' && $action === 'mes_reservations') {
    requireLogin();
    $stmt = $pdo->prepare("
        SELECT r.*, g.nom as guide_nom FROM reservations r
        LEFT JOIN guides g ON r.guide_id = g.id
        WHERE r.user_id = ? ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── GET : toutes les réservations (admin) ──
if ($method === 'GET' && $action === 'admin_list') {
    requireAdmin();
    $stmt = $pdo->query("
        SELECT r.*, u.nom as client_nom, u.email as client_email, g.nom as guide_nom
        FROM reservations r
        JOIN users u ON r.user_id = u.id
        LEFT JOIN guides g ON r.guide_id = g.id
        ORDER BY r.created_at DESC
    ");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── POST : ajouter un guide (admin) ──
if ($method === 'POST' && $action === 'add_guide') {
    requireAdmin();
    $nom    = trim($_POST['nom']    ?? '');
    $langues= trim($_POST['langues']?? '');
    $region = trim($_POST['region'] ?? '');
    $tarif  = floatval($_POST['tarif'] ?? 0);

    if (!$nom) {
        echo json_encode(['success' => false, 'message' => 'Nom requis.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO guides (nom, langues, region, tarif, status) VALUES (?, ?, ?, ?, 'disponible')");
    $stmt->execute([$nom, $langues, $region, $tarif]);
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);