<?php
require_once __DIR__ . '/../../config.load.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $pdo = db();
    $pdo->prepare("UPDATE subscribers SET active = 0 WHERE id = ?")->execute([$id]);
}
header('Location: ' . ADMIN_URL . '/subscribers/index.php');
exit;

