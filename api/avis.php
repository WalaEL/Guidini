<?php
// avis.php — à la RACINE du projet (pas dans api/)
require_once 'includes/db.php';
require_once 'includes/session.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ── GET : liste des avis ──
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
    $stmt = $pdo->query("SELECT * FROM avis ORDER BY created_at DESC LIMIT 20");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// ── POST : soumettre un avis ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'submit') {
    $nom         = trim($_POST['nom']   ?? '');
    $commentaire = trim($_POST['texte'] ?? '');
    $note        = intval($_POST['note'] ?? 5);
    $pays        = trim($_POST['pays']  ?? 'Tunisie 🇹🇳');

    if ($note < 1 || $note > 5) $note = 5;

    if (!$nom || !$commentaire) {
        echo json_encode(['success' => false, 'message' => 'Nom et commentaire requis.']);
        exit;
    }

    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;

    $stmt = $pdo->prepare("INSERT INTO avis (user_id, nom, pays, note, commentaire) VALUES (?,?,?,?,?)");
    $stmt->execute([$user_id, $nom, $pays, $note, $commentaire]);

    $id   = $pdo->lastInsertId();
    $avis = $pdo->prepare("SELECT * FROM avis WHERE id=?");
    $avis->execute([$id]);
    echo json_encode(['success' => true, 'data' => $avis->fetch()]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);