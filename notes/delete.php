<?php
// =============================================================
// notes/delete.php - Eliminar nota (CORREGIDO)
// =============================================================
require_once __DIR__ . '/../config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/notes/index.php');
}


if (empty($_POST['csrf_token'])) {
    echo "Token CSRF inválido.";
    exit;
}

$id = $_POST['id'] ?? 0;
$user_id = $_SESSION['user_id'];


$query = "DELETE FROM notes WHERE id = $1 AND user_id = $2";
pg_query_params($conn, $query, [$id, $user_id]);

redirect('/notes/index.php');