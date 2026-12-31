<?php

// Ensure writable /tmp directories exist on Vercel's read-only serverless filesystem
$dirs = [
    '/tmp/storage/app/private/avatars',
    '/tmp/storage/app/private/workspace',
    '/tmp/storage/app/private/assistant',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
