<?php
declare(strict_types=1);

// Keep the original API address working for existing clients.
if (isset($_GET['r'])) {
    require __DIR__.'/api.php';
    exit;
}
require __DIR__.'/login.php';
