<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/scripts/auth.php';
ock_logout();
header('Location: login.php');
exit;
