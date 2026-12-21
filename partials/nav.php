<?php
// Blog subdomain nav â€” links back to the main site for everything except Blog.
require_once __DIR__ . '/../config.load.php';
$current = basename( $_SERVER[ 'PHP_SELF' ] );
?>
<nav class = 'nav'>
<div class = 'nav-bar'>

<a href = '<?= SITE_URL ?>/' class = 'nav-logo'>
<div class = 'logo-mark'>AO</div>
Ahmed Olusesi
</a>

<ul class = 'nav-links'>
<li>
<a href = '<?= MAIN_SITE_URL ?>/'
class = "<?php echo $current === 'index.php' ? 'active' : ''; ?>">
Home
</a>
</li>
<li>
<a href = '<?= MAIN_SITE_URL ?>/about'
class = "<?php echo $current === 'about.php' ? 'active' : ''; ?>">
About
</a>
</li>
<li>
<a href = '<?= MAIN_SITE_URL ?>/portfolio'
class = "<?php echo $current === 'portfolio.php' ? 'active' : ''; ?>">
Portfolio
</a>
</li>
<li>
<a href = '<?= SITE_URL ?>/'
class = "active">
Blog
</a>
</li>
<li>
<a href = '<?= MAIN_SITE_URL ?>/contact'
class = "nav-cta <?php echo $current === 'contact.php' ? 'active' : ''; ?>">
Hire Me
</a>
</li>
</ul>

<button class = 'nav-mobile-btn' aria-label = 'Toggle menu'>
<span></span><span></span><span></span>
</button>

</div>
</nav>

