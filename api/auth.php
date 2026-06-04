<?php
// api/auth.php
require_once '../includes/db.php';
require_once '../includes/session.php';

// Logout peut être appelé en GET (lien direct)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: /guidini/index.php');
    exit;
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ── CONNEXION ──
    case 'login':
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'actif'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect.']);
            exit;
        }

        setSession($user);
        $redirect = $user['role'] === 'admin' ? '/guidini/admin/dashboard.php' : '/guidini/menu.php';
        echo json_encode(['success' => true, 'role' => $user['role'], 'redirect' => $redirect]);
        break;

    // ── INSCRIPTION ──
    case 'register':
        $nom      = trim($_POST['nom']      ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';
        $type     = $_POST['type']     ?? 'local';

        if (!$nom || !$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Email invalide.']);
            exit;
        }
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Mot de passe trop court (min 6 caractères).']);
            exit;
        }

        // Vérifier si email déjà utilisé
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, role, type, status) VALUES (?, ?, ?, 'client', ?, 'actif')");
        $stmt->execute([$nom, $email, $hash, $type]);

        $newId = $pdo->lastInsertId();
        $newUser = ['id' => $newId, 'nom' => $nom, 'email' => $email, 'role' => 'client'];
        setSession($newUser);
        echo json_encode(['success' => true, 'redirect' => '/guidini/menu.php']);
        break;

    // ── DÉCONNEXION ──
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true, 'redirect' => '/guidini/index.php']);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action inconnue.']);
}