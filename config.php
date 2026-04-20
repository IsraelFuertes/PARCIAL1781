<?php
// =============================================================
// config.php - Configuración de la aplicación (CORREGIDO)
// =============================================================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Credenciales de base de datos ---
$db_host = 'localhost';
$db_port = '5432';
$db_name = 'examen_insecure_notes';
$db_user = 'postgres';
$db_pass = 'postgres';

// --- Conexión ---
$conn = pg_connect("host=$db_host port=$db_port dbname=$db_name user=$db_user password=$db_pass");

if (!$conn) {
    die("Error de conexión a la base de datos: " . pg_last_error());
}

// ✅ CONFIGURACIÓN SEGURA DE SESIONES (ANTES de session_start)
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_secure', 0); // localhost

session_start();

// --- Helper redirect ---
function redirect($url) {
    header("Location: $url");
    exit;
}

// --- Helper auth ---
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect('/login.php');
    }
}

// --- Helper XSS ---
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// ✅ CSRF TOKEN
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// ✅ VALIDACIÓN CSRF
function csrf_check() {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        exit('Token CSRF inválido.');
    }
}