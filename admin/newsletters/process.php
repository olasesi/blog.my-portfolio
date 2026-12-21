<?php
require_once __DIR__ . '/../../config.load.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// This worker can be triggered by the admin button OR a cron job.
// Sends a bounded batch, then reports status â€” run repeatedly until done.
// When called via cron you must protect this endpoint. We allow it only
// if triggered with a valid admin session OR a configured cron secret.
session_start_safe();

$allowed = false;
if (!empty($_SESSION['admin_id'])) {
    $allowed = true;
} elseif (!empty($_GET['key']) && defined('CRON_SECRET') && hash_equals(CRON_SECRET, (string)$_GET['key'])) {
    $allowed = true;
}

if (!$allowed) {
    http_response_code(403);
    exit('Forbidden');
}

function pending_count($pdo, int $id): int {
    $s = $pdo->prepare("SELECT COUNT(*) FROM newsletter_recipients WHERE newsletter_id = ? AND status = 'pending'");
    $s->execute([$id]);
    return (int)$s->fetchColumn();
}

function json_out(array $data): void {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$pdo = db();
$id  = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM newsletters WHERE id = ?");
    $stmt->execute([$id]);
    $campaign = $stmt->fetch();
} else {
    $campaign = $pdo->query("
        SELECT * FROM newsletters
        WHERE status IN ('queued','sending')
        ORDER BY created_at ASC
        LIMIT 1
    ")->fetch();
}

if (!$campaign) {
    json_out(['ok' => false, 'error' => 'No active campaign']);
}

$id    = (int)$campaign['id'];
$batch = max(1, (int)$campaign['batch_size']);

$q = $pdo->prepare("
    SELECT id, email FROM newsletter_recipients
    WHERE newsletter_id = ? AND status = 'pending'
    ORDER BY id ASC
    LIMIT {$batch}
");
$q->execute([$id]);
$rows = $q->fetchAll();

if (empty($rows)) {
    $pdo->prepare("
        UPDATE newsletters SET status = 'sent', sent_at = NOW()
        WHERE id = ?
    ")->execute([$id]);
    json_out(['ok' => true, 'sent' => 0, 'failed' => 0, 'done' => true]);
}

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host       = SMTP_HOST;
$mail->SMTPAuth   = true;
$mail->Username   = SMTP_USERNAME;
$mail->Password   = SMTP_PASSWORD;
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = SMTP_PORT;
$mail->CharSet    = 'UTF-8';
$mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);

$mail->isHTML(true);
$mail->Subject = $campaign['subject'];
$footer = "\n<hr><p style='color:#888;font-size:12px;'>You're receiving this because you subscribed to the Ahmed Olusesi newsletter. To unsubscribe, <a href='mailto:" . SMTP_FROM . "?subject=Unsubscribe'>reply &amp; request removal</a>.</p>";
$mail->Body    = $campaign['body'] . $footer;
$mail->AltBody = strip_tags($campaign['body']);

$sent   = 0;
$failed = 0;

$upd  = $pdo->prepare("UPDATE newsletter_recipients SET status = 'sent', sent_at = NOW(), attempts = attempts + 1 WHERE id = ?");
$fail = $pdo->prepare("UPDATE newsletter_recipients SET status = 'failed', attempts = attempts + 1, error = ? WHERE id = ?");

foreach ($rows as $row) {
    try {
        $mail->clearAddresses();
        $mail->addAddress($row['email']);
        $mail->send();
        $upd->execute([$row['id']]);
        $sent++;
    } catch (Throwable $e) {
        $fail->execute([$mail->ErrorInfo, $row['id']]);
        $failed++;
    }
}

$pdo->prepare("
    UPDATE newsletters
    SET status = 'sending', sent = sent + ?, failed = failed + ?
    WHERE id = ?
")->execute([$sent, $failed, $id]);

json_out([
    'ok'        => true,
    'sent'      => $sent,
    'failed'    => $failed,
    'done'      => false,
    'remaining' => pending_count($pdo, $id),
]);
