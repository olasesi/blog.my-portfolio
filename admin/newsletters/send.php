<?php
require_once __DIR__ . '/../../config.load.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$campaign = $pdo->prepare("SELECT * FROM newsletters WHERE id = ?");
$campaign->execute([$id]);
$campaign = $campaign->fetch();

if (!$campaign) {
    header('Location: index.php');
    exit;
}

$activeSubs = $pdo->prepare("SELECT id, email FROM subscribers WHERE active = 1");
$activeSubs->execute();
$emails = $activeSubs->fetchAll();

$total = count($emails);

if ($total > 0) {
    // Insert recipients in chunks of 500 to avoid hitting max packet size
    $stmt = $pdo->prepare("INSERT INTO newsletter_recipients (newsletter_id, email) VALUES (?, ?)");
    $pdo->beginTransaction();
    try {
        foreach ($emails as $row) {
            $stmt->execute([$id, $row['email']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
    }

    $pdo->prepare("
        UPDATE newsletters SET total = ?, status = 'queued', sent = 0, failed = 0, sent_at = NULL WHERE id = ?
    ")->execute([$total, $id]);
} else {
    $pdo->prepare("UPDATE newsletters SET total = 0, status = 'sent', sent = 0, failed = 0, sent_at = NOW() WHERE id = ?")
        ->execute([$id]);
}

header('Location: index.php');
exit;
