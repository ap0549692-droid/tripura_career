<?php
foreach (['/tmp/framework/views','/tmp/framework/cache','/tmp/framework/sessions','/tmp/storage/app','/tmp/framework/cache/data'] as $d) @mkdir($d,0777,true);
require __DIR__ . '/../public/index.php';