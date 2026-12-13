<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';
foreach (['pdo_mysql', 'bcmath', 'mbstring', 'openssl'] as $extension) {
    if (!extension_loaded($extension)) throw new RuntimeException("Missing PHP extension: $extension");
}
if (PHP_VERSION_ID < 80200 || !in_array('argon2id', password_algos(), true)) {
    throw new RuntimeException('Requires PHP 8.2+, PDO MySQL and Argon2id');
}
if (!class_exists(PHPMailer\PHPMailer\PHPMailer::class)) throw new RuntimeException('Missing PHPMailer');
foreach (['database/columns.json', 'public/login.php', 'public/register.php', 'public/api.php', 'app/page.php',
          'public/index.php', 'app/ui.php', 'app/navigation.php', 'app/auth-form.php', 'public/dashboard.php', 'public/assets/images/image.png'] as $file) {
    if (!is_readable("$root/$file")) throw new RuntimeException("Missing application file: $file");
}
$ca = "$root/config/ca.pem";
if (!is_readable($ca) || !openssl_x509_read(file_get_contents($ca))) {
    throw new RuntimeException('Missing or invalid MySQL CA certificate');
}
echo "Runtime requirements satisfied.\n";
