<?php
putenv('APP_ENV=production');
putenv('CACHE_STORE=array');
putenv('CACHE_DRIVER=array');
putenv('SESSION_DRIVER=array');
putenv('QUEUE_CONNECTION=sync');
putenv('BROADCAST_CONNECTION=log');
putenv('BROADCAST_DRIVER=log');
putenv('FILESYSTEM_DISK=public');
putenv('LOG_CHANNEL=stderr');

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
return $app->handleRequest(Illuminate\Http\Request::capture());
