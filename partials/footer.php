<?php
// Footer â€” content driven by admin Settings (shared with the main site)
require_once __DIR__ . '/../config.load.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/settings.php';

$siteName   = get_setting('site_name', 'Ahmed Olusesi');
$siteBlurb  = get_setting('site_footer_blurb', 'Full-stack software developer based in Lagos, Nigeria.');
$contactMail = get_setting('contact_email', 'hello@ahmed-olusesi.com');
$phone1     = get_setting('contact_phone1', '+234 906 193 7121');
$phone2     = get_setting('contact_phone2', '+234 807 457 4512');
$address    = get_setting('contact_address', 'Ikeja, Lagos â€” Nigeria');
$socials    = social_links();
?>
<footer>
  <div class="footer-inner">

    <div class="footer-top">

      <!-- BRAND -->
      <div class="footer-brand">
        <a href="<?= MAIN_SITE_URL ?>/" class="footer-logo">
          <div class="logo-mark">AO</div>
          <?= e($siteName) ?>
        </a>
        <p class="footer-brand-desc">
          <?= e($siteBlurb) ?>
        </p>
        <!-- Social icons -->
        <div class="footer-socials">
          <?php foreach ($socials as $id => $s): ?>
            <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener"
               aria-label="<?= e($s['label']) ?>" class="footer-social-link">
              <?= social_icon_svg($id) ?>
            </a>
          <?php endforeach; ?>
          <a href="mailto:<?= e($contactMail) ?>" aria-label="Email" class="footer-social-link">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- NAVIGATION -->
      <div class="footer-col">
        <h4>Navigation</h4>
        <div class="footer-col-links">
          <a href="<?= MAIN_SITE_URL ?>/">Home</a>
          <a href="<?= MAIN_SITE_URL ?>/about">About</a>
          <a href="<?= MAIN_SITE_URL ?>/portfolio">Portfolio</a>
          <a href="<?= SITE_URL ?>/">Blog</a>
          <a href="<?= MAIN_SITE_URL ?>/contact">Contact</a>
        </div>
      </div>

      <!-- SERVICES -->
      <div class="footer-col">
        <h4>Services</h4>
        <div class="footer-col-links">
          <a href="<?= MAIN_SITE_URL ?>/contact">Web Development</a>
          <a href="<?= MAIN_SITE_URL ?>/contact">Mobile Apps</a>
          <a href="<?= MAIN_SITE_URL ?>/contact">API Development</a>
          <a href="<?= MAIN_SITE_URL ?>/contact">UI/UX to Code</a>
          <a href="<?= MAIN_SITE_URL ?>/contact">DevOps / Deployment</a>
        </div>
      </div>

      <!-- CONTACT -->
      <div class="footer-col">
        <h4>Get In Touch</h4>
        <div class="footer-col-links">
          <a href="mailto:<?= e($contactMail) ?>"><?= e($contactMail) ?></a>
          <?php if ($phone1): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone1)) ?>"><?= e($phone1) ?></a><?php endif; ?>
          <?php if ($phone2): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone2)) ?>"><?= e($phone2) ?></a><?php endif; ?>
          <?php if ($address): ?>
            <span style="color: var(--slate); font-size: 0.8rem; line-height:1.6">
              <?= nl2br(e($address)) ?>
            </span>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /.footer-top -->

    <div class="footer-bottom">
      <a href="<?= MAIN_SITE_URL ?>/" class="footer-logo" style="font-size: 0.85rem">
        <div class="logo-mark" style="width: 24px; height: 24px; font-size: 0.6rem">AO</div>
        <?= e($siteName) ?>
      </a>
      <p>
        &copy; <?php echo date('Y'); ?> <?= e($siteName) ?> Oladipupo. All rights reserved.
      </p>
    </div>

  </div>
</footer>
</body>
</html>


