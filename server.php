<?php
error_reporting(0);
define('APP_PATH', __DIR__ . '/application/');
define('ROOT_PATH', __DIR__ . '/');
define('BIND_MODULE', 'common/Websocket'); // 加载框架引导文件
require __DIR__ . '/thinkphp/start.php';
// 解除禁用函数：pcntl_alarm、pcntl_fork、pcntl_wait、pcntl_signal、pcntl_signal_dispatch

// 执行命令：php server.php start。（当执行命令的php版本不是7.2版本时：sudo /www/server/php/72/bin/php server.php start）

