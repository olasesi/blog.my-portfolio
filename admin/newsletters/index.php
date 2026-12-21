<?php
require_once __DIR__ . '/../../config.load.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();

$pdo = db();

$campaigns = $pdo->query("
    SELECT * FROM newsletters ORDER BY created_at DESC
")->fetchAll();

$activeSubs = (int)$pdo->query("SELECT COUNT(*) FROM subscribers WHERE active = 1")->fetchColumn();

$page_title = 'Newsletters';
require_once __DIR__ . '/../layout.php';
layout_head($page_title);
?>

<div class="topbar">
  <div class="topbar-title">Newsletters</div>
  <div class="topbar-right">
    <span style="font-size:0.82rem;color:var(--slate);"><?= $activeSubs ?> active subscribers</span>
    <a href="create.php" class="tb-btn tb-btn-primary">+ New Campaign</a>
  </div>
</div>

<div class="content">
  <?php if (empty($campaigns)): ?>
    <div class="empty">
      <div class="empty-icon">ðŸ“£</div>
      <div class="empty-title">No campaigns yet</div>
      <p>Create a newsletter to send to your subscribers.</p>
      <a href="create.php" class="tb-btn tb-btn-primary" style="display:inline-flex;margin-top:1.25rem;">+ New Campaign</a>
    </div>
  <?php else: ?>
    <div class="card">
      <div class="card-body" style="padding:0;overflow-x:auto;">
        <table class="tbl">
          <thead>
            <tr>
              <th>Subject</th>
              <th>Status</th>
              <th>Progress</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($campaigns as $c):
              $pct = $c['total'] > 0 ? round(($c['sent'] + $c['failed']) / $c['total'] * 100) : 0;
              $isSending = in_array($c['status'], ['queued', 'sending']);
            ?>
              <tr>
                <td style="font-weight:600;color:var(--white);max-width:280px;">
                  <?= e($c['subject']) ?>
                </td>
                <td>
                  <span class="badge badge-<?= $c['status'] === 'sent' ? 'published' : 'draft' ?>">
                    <?= e(ucfirst($c['status'])) ?>
                  </span>
                </td>
                <td style="min-width:180px;">
                  <div style="display:flex;align-items:center;gap:0.6rem;">
                    <div style="flex:1;height:6px;background:var(--borderl);border-radius:100px;overflow:hidden;">
                      <div style="width:<?= $pct ?>%;height:100%;background:var(--teal);border-radius:100px;"></div>
                    </div>
                    <span style="font-size:0.75rem;color:var(--slate);white-space:nowrap;">
                      <?= $c['sent'] ?> / <?= $c['total'] ?>
                    </span>
                  </div>
                </td>
                <td style="white-space:nowrap;"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                <td>
                  <div class="actions">
                    <?php if ($c['status'] === 'draft'): ?>
                      <a href="send.php?id=<?= $c['id'] ?>" class="act-btn" style="color:var(--teal);border-color:var(--teal);"
                        onclick="return confirm('Queue this campaign to all active subscribers?')">
                        Start Sending
                      </a>
                    <?php elseif ($isSending): ?>
                      <a href="process.php?id=<?= $c['id'] ?>" class="act-btn" style="color:var(--teal);border-color:var(--teal);">
                        Send next batch (<?= (int)$c['batch_size'] ?>)
                      </a>
                    <?php else: ?>
                      <span style="font-size:0.75rem;color:var(--slate);">â€”</span>
                    <?php endif; ?>
                    <form method="POST" action="delete.php" class="confirm-form" onsubmit="return confirm('Delete this campaign and its queue?')">
                      <input type="hidden" name="id" value="<?= $c['id'] ?>">
                      <button type="submit" class="act-btn act-btn-danger">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php layout_foot(); ?>
