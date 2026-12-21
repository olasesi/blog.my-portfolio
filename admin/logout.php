<?php
require_once __DIR__ . '/../config.load.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

logout_admin();
redirect(ADMIN_URL . '/login.php');

