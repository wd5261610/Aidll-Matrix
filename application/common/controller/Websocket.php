<?php
/**
 * WebSocket 聊天服务器类
 * 
 * 功能说明：
 * 1. 处理用户在聊天列表页和聊天详情页的WebSocket连接
 * 2. 实现实时消息推送、消息撤回等功能
 * 3. 维护在线用户连接池
 */

namespace app\common\controller;

use think\Db;
use think\worker\Server;
use app\common\model\bbfxshop\Chat;

class Websocket extends Server
{
    // ============================================
    // 服务器管理命令说明
    // ============================================
    // 解除PHP禁用函数：pcntl_alarm、pcntl_fork、pcntl_wait、pcntl_signal、pcntl_signal_dispatch、exec
    // 检查端口是否被占用：netstat -tuln | grep 2000
    // 开启服务：php server.php start（当执行命令的php版本不是7.2版本时：sudo /www/server/php/72/bin/php server.php start）
    // 关闭服务：php server.php stop（当执行命令的php版本不是7.2版本时：sudo /www/server/php/72/bin/php server.php stop）

    // php server.php start    # 以 debug（调试）方式启动   
    // php server.php start -d # 以 daemon（守护进程）方式启动
  	// php server.php stop     # 停止
	// php server.php restart  # 重启
	// php server.php reload   # 平滑重启 (业务代码更改后)
	// php server.php status   # 查看状态


    public function __construct()
    {
        // 调用父类构造函数，启动服务器
        parent::__construct();
    }


}
