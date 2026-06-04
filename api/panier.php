<?php
// ============================================
// CE FICHIER VA DANS : guidini/api/panier.php
// (API JSON — dossier api/)
// ============================================
require_once '../includes/db.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ── GET : contenu du panier ──
if ($method === 'GET' && $action === 'get') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'data' => [], 'total' => 0, 'count' => 0]);
        exit;
    }
    $stmt = $pdo->prepare("
        SELECT p.id, p.quantite, o.nom, o.prix, o.unite, o.region, o.emoji
        FROM panier p
        JOIN offres o ON p.offre_id = o.id
        WHERE p.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll();
    $total = array_sum(array_map(fn($i) => $i['prix'] * $i['quantite'], $items));
    $count = array_sum(array_column($items, 'quantite'));
    echo json_encode(['success' => true, 'data' => $items, 'total' => $total, 'count' => $count]);
    exit;
}

// ── POST : ajouter au panier ──
if ($method === 'POST' && $action === 'add') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Connexion requise.']);
        exit;
    }
    $offre_id = intval($_POST['offre_id'] ?? 0);
    if (!$offre_id) {
        echo json_encode(['success' => false, 'message' => 'Offre invalide.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM panier WHERE user_id = ? AND offre_id = ?");
    $stmt->execute([$_SESSION['user_id'], $offre_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $pdo->prepare("UPDATE panier SET quantite = quantite + 1 WHERE id = ?")
            ->execute([$existing['id']]);
    } else {
        $pdo->prepare("INSERT INTO panier (user_id, offre_id, quantite) VALUES (?, ?, 1)")
            ->execute([$_SESSION['user_id'], $offre_id]);
    }

    $countStmt = $pdo->prepare("SELECT SUM(quantite) FROM panier WHERE user_id = ?");
    $countStmt->execute([$_SESSION['user_id']]);
    $count = (int)$countStmt->fetchColumn();

    echo json_encode(['success' => true, 'count' => $count]);
    exit;
}

// ── POST : retirer un article ──
if ($method === 'POST' && $action === 'remove') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Connexion requise.']);
        exit;
    }
    $id = intval($_POST['id'] ?? 0);
    $pdo->prepare("DELETE FROM panier WHERE id = ? AND user_id = ?")
        ->execute([$id, $_SESSION['user_id']]);
    echo json_encode(['success' => true]);
    exit;
}

// ── POST : vider le panier ──
if ($method === 'POST' && $action === 'clear') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Connexion requise.']);
        exit;
    }
    $pdo->prepare("DELETE FROM panier WHERE user_id = ?")
        ->execute([$_SESSION['user_id']]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);