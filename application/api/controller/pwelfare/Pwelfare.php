<?php

namespace app\api\controller\pwelfare;

use app\api\controller\Base;
use app\common\model\bbfxshop\Pwelfare as PwelfareModel;

/**
 * 平级福利奖插件接口（骨架）
 */
class Pwelfare extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = PwelfareModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }
        __success("操作成功", $config);
    }
}
