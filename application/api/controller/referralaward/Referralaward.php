<?php

namespace app\api\controller\referralaward;

use app\api\controller\Base;
use app\common\model\bbfxshop\Referralaward as ReferralawardModel;

/**
 * 商品引荐奖插件接口（骨架）
 */
class Referralaward extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = ReferralawardModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }
        __success("操作成功", $config);
    }
}
