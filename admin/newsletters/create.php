<?php
require_once __DIR__ . '/../../config.load.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();

$pdo = db();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $subject = trim($_POST['subject'] ?? '');
    $body    = trim($_POST['body'] ?? '');
    $batch   = max(1, (int)($_POST['batch_size'] ?? 20));

    if (!$subject) $errors[] = 'Subject is required.';
    if (!$body)    $errors[] = 'Message body is required.';

    if (empty($errors)) {
        $pdo->prepare("
            INSERT INTO newsletters (subject, body, status, batch_size)
            VALUES (?, ?, 'draft', ?)
        ")->execute([$subject, $body, $batch]);
        $id = (int)$pdo->lastInsertId();

        header('Location: index.php?created=' . $id);
        exit;
    }
}

$page_title = 'New Newsletter';
require_once __DIR__ . '/../layout.php';
layout_head($page_title);
?>

<div class="topbar">
  <div class="topbar-title">New Newsletter Campaign</div>
  <div class="topbar-right">
    <a href="index.php" class="tb-btn tb-btn-ghost">â† Back</a>
  </div>
</div>

<div class="content">
  <?php if ($errors): ?>
    <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:1rem;margin-bottom:1.5rem;">
      <?php foreach ($errors as $e): ?>
        <div style="font-size:0.85rem;color:#FCA5A5;">â€¢ <?= e($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="POST">
    <?= csrf_field() ?>
    <div class="card">
      <div class="card-header"><div class="card-title">Campaign Details</div></div>
      <div class="card-body">
        <div class="fg">
          <label class="fl">Subject *</label>
          <input type="text" name="subject" class="fc" required value="<?= e($_POST['subject'] ?? '') ?>" placeholder="e.g. This month in full-stack engineering">
        </div>
        <div class="fg">
          <label class="fl">Message Body *</label>
          <textarea name="body" id="body" required><?= e($_POST['body'] ?? '') ?></textarea>
          <div class="form-hint">Write your newsletter with the editor. Emails will be sent as HTML â€” keep it simple and test before sending.</div>
        </div>
        <div class="fg" style="max-width:280px;">
          <label class="fl">Emails per batch</label>
          <input type="number" name="batch_size" class="fc" min="1" max="100" value="<?= (int)($_POST['batch_size'] ?? 20) ?>">
          <div class="form-hint">How many emails to send per "process batch" run. Lower = safer for your SMTP limits.</div>
        </div>
      </div>
    </div>

    <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
      <button type="submit" class="btn-submit">Create Campaign</button>
      <a href="index.php" class="btn-cancel">Cancel</a>
    </div>
  </form>
</div>

<!-- TinyMCE 8 -->
<script src="https://cdn.tiny.cloud/1/<?= TINYMCE_API_KEY ?>/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
tinymce.init({
  selector: '#body',
  height: 480,
  plugins: 'anchor autolink charmap code emoticons link lists media searchreplace table visualblocks wordcount',
  toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | code | fullscreen',
  promotion: false,
  branding: false,
  content_style: `
    body { font-family: 'Segoe UI', sans-serif; font-size: 16px; color: #cdd6f4; background: #1e1e2e; line-height: 1.8; padding: 1rem; }
    a { color: #00C9AE; }
  `,
});
</script>

<?php layout_foot(); ?>
