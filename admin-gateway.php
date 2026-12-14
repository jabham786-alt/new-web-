<?php
declare(strict_types=1);

/* Private route dispatcher. Direct /admin/* access is denied by admin/.htaccess. */
require_once __DIR__ . '/app/admin_auth.php';

$expected = (string) app_config('admin.route_key', '');
$provided = (string) ($_GET['route'] ?? '');
if (strlen($expected) !== 48
    || !preg_match('/^[a-f0-9]{48}$/', $expected)
    || !hash_equals($expected, $provided)) {
    http_response_code(404);
    exit('Not found.');
}

$file = (string) ($_GET['file'] ?? 'index.php');
$allowed = ['index.php', 'login.php', 'logout.php', 'order.php', 'generate-reset-otp.php', 'setup.php'];
if (!in_array($file, $allowed, true)) {
    http_response_code(404);
    exit('Not found.');
}
require __DIR__ . '/admin/' . $file;
