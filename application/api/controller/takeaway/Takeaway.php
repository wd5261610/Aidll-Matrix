<?php

namespace app\api\controller\takeaway;

use app\api\controller\Base;
use app\common\model\bbfxshop\Takeaway as TakeawayModel;

/**
 * 外卖配送插件接口（骨架）
 * 仅返回业务配置，不返回配送平台密钥。
 */
class Takeaway extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = TakeawayModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }

        unset($config["ps_secret"], $config["ps_cs_secret"]);

        __success("操作成功", $config);
    }
}
