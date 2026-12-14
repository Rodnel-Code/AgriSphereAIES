<?php
declare(strict_types=1);
ini_set('display_errors', '0');
$nonce = base64_encode(random_bytes(18));
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://lh3.googleusercontent.com https://www.gravatar.com; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");

// These keys also identify dashboard shortcuts and notifications.
$pages = [
    '01' => 'login.php',
    '01a' => 'forgot-password.php',
    '01b' => 'change-password.php',
    '01c' => 'verify-email.php',
    '01d' => 'recover.php',
    '01e' => 'account-help.php',
    '01f' => 'recovery-codes.php',
    '02' => 'register.php',
    '03' => 'dashboard.php',
    '04' => 'orders.php',
    '05' => 'repairs.php',
    '06' => 'scheduling.php',
    '07' => 'procurement.php',
    '08' => 'quality.php',
    '09' => 'maintenance.php',
    '10' => 'admin.php',
    '11' => 'expiry.php',
];

if (in_array($page, ['01','01a','01c','01d','01e','02'], true)) return;

require __DIR__.'/../config/database.php';
require __DIR__.'/core.php';
require __DIR__.'/auth.php';
require __DIR__.'/resources.php';

// Check access before sending any protected HTML.
try {
    $method = $_SERVER['REQUEST_METHOD'];
    $resource = 'session';
    check($method === 'GET', 'GET required', 405);
    $db = connect();
    $db->beginTransaction();
    authenticate();
    $level = $session['scope'];
    if ($page === '01b') {
        check(in_array($level, ['full','reset','temporary'], true), 'Password session required', 403);
    } elseif ($page === '01f') {
        check($level === 'setup', 'Setup session required', 403);
    } else {
        check($level === 'full', 'Sign in required', 403);
        if ($page !== '03') {
            permit([
                '04'=>'stock service overview', '05'=>'service manage field overview',
                '06'=>'manage hr field overview', '07'=>'buy warehouse inspect overview',
                '08'=>'inspect warehouse service overview', '09'=>'maintain overview',
                '10'=>'admin audit', '11'=>'inspect warehouse overview'
            ][$page] ?? 'none');
        }
    }
    $profile = $level === 'full' ? readResource('me', 0) : null;
    // Paint the navigation immediately while the larger dashboard bundle loads.
    if ($profile && $page >= '03') {
        $place = must('branches', $profile['scope_branch']);
        $headerData = [
            'branch' => array_intersect_key($place, array_flip(['id','code','name'])),
            'unread' => countRows('notifications', ['user_id'=>uid(),'read_at'=>null])
        ];
    }
    $db->commit();
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    $status = $error instanceof ApiError ? $error->getCode() : 500;
    http_response_code($status);
    if ($status === 401) exit('<a href="login.php">Sign in again</a>');
    if ($status === 403) exit('Page unavailable. <a href="login.php">Return to your account</a>');
    error_log('Page load failed: '.get_class($error).' at '.basename($error->getFile()).':'.$error->getLine());
    exit('Unable to load this page. Please refresh or <a href="login.php">return to sign in</a>.');
}
