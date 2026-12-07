<?php 
use \Workerman\Worker;
use \GatewayWorker\Register;

require_once __DIR__ . '/../../vendor/autoload.php';

// register服务必须是text协议，监听地址请用内网ip或者127.0.0.1
// 为了安全，register不能监听0.0.0.0，也就是register服务不能暴露给外网（多个站点开启需修改端口）
$register = new Register('text://127.0.0.1:1236');

// 如果不是在根目录启动，则运行runAll方法
if(!defined('GLOBAL_START'))
{
    Worker::runAll();
}

