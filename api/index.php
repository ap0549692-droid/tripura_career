<?php
$tmp = '/tmp';
foreach (['framework/cache','framework/sessions','framework/views','logs','framework/cache/data'] as $d) {
    @mkdir($tmp.'/'.$d, 0777, true);
}
$_ENV['VIEW_COMPILED_PATH'] = $tmp.'/framework/views';
$_SERVER['VIEW_COMPILED_PATH'] = $tmp.'/framework/views';
putenv('VIEW_COMPILED_PATH='.$tmp.'/framework/views');
putenv('SESSION_DRIVER=array');
putenv('CACHE_STORE=array');
putenv('LOG_CHANNEL=stderr');

require __DIR__ . '/../public/index.php';