<?php
/**
 * SILAKER - Authentication Functions
 */

require_once __DIR__ . '/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require login - redirect to login page if not logged in
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit();
    }
}

/**
 * Require admin role
 */
function requireAdmin()
{
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: ' . BASE_URL . '/pages/dashboard.php?error=unauthorized');
        exit();
    }
}

/**
 * Login user
 */
function login($email, $password)
{
    $db = db();

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] !== 'active') {
            return ['success' => false, 'message' => 'Akun Anda belum diaktifkan oleh Admin'];
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nama_lengkap'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_instansi'] = $user['instansi'];
        $_SESSION['user_foto'] = $user['foto_profil'] ?? null;

        return ['success' => true];
    }

    return ['success' => false, 'message' => 'Email atau password salah'];
}

/**
 * Register new user
 */
function register($data)
{
    $db = db();

    // Check if email already exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email sudah terdaftar'];
    }

    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $db->prepare("
        INSERT INTO users (nama_lengkap, email, password, no_telepon, instansi, role, status) 
        VALUES (?, ?, ?, ?, ?, 'operator', 'inactive')
    ");

    try {
        $stmt->execute([
            $data['nama_lengkap'],
            $data['email'],
            $hashedPassword,
            $data['no_telepon'] ?? null,
            $data['instansi'] ?? null
        ]);

        return ['success' => true, 'message' => 'Registrasi berhasil'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Gagal registrasi: ' . $e->getMessage()];
    }
}

/**
 * Logout user
 */
function logout()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}

/**
 * Get current user data
 */
function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role'],
        'instansi' => $_SESSION['user_instansi'] ?? '',
        'foto' => $_SESSION['user_foto'] ?? null
    ];
}

/**
 * Check if current user is admin
 */
function isAdmin()
{
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

/**
 * CSRF Token Generation
 */
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input
 */
function sanitize($input)
{
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
