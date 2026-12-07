<?php
namespace app\common\command;

use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\Cache;

class TaskRun extends Command
{
    protected function configure()
    {
        // 任务命令：# * * * * * php think task:run
        // 不是72版本php时，sudo /www/server/php/72/bin/php
        // * * * * * php /www/wwwroot/站点目录/think task:run >> /www/wwwroot/站点目录/runtime/crontab.log 2>&1
        // php /www/wwwroot/站点目录/think task:run >> /www/wwwroot/站点目录/runtime/crontab.log 2>&1
        // 宝塔计划任务(Shell脚本)：php /www/wwwroot/站点目录/think task:run >> /www/wwwroot/站点目录/runtime/crontab.log 2>&1
        $this->setName('task:run')->setDescription('执行百变分销定时任务');
    }
 
    protected function execute(Input $input, Output $output)
    {
        $list = [
            ['name' => '关闭订单', 'command' => 'closeOrder'],
        ];

        foreach ($list as $item) {
            $this->execTask($output, $item['name'], $item['command']);
        }
    }

    
    protected function execTask($output, $name, $command)
    {
        try {
            // $this->{$command}();
            // \app\common\model\bbfxshop\TaskExecute::run1();
            $domain = Cache::get("bbfx_domain");
            if(!empty($domain)){
                $result = ihttp_get("http://".$domain."/api/task/index?task=2&i=1&t=".time());
                if(empty($result['content'])){
                    $result = ihttp_get("https://".$domain."/api/task/index?task=2&i=1&t=".time());
                }
                Cache::set("bbfx_task_time",time());
            }
            $output->writeln(" → 成功");
        } catch (\Exception $e) {
            $output->writeln(" → 失败：" . $e->getMessage());
        }
    }

    
}