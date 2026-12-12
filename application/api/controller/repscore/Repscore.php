<?php

namespace app\api\controller\repscore;

use app\api\controller\Base;
use app\common\model\bbfxshop\Repscore as RepscoreModel;

/**
 * 复购积分插件接口（骨架）
 */
class Repscore extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = RepscoreModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }
        __success("操作成功", $config);
    }
}
