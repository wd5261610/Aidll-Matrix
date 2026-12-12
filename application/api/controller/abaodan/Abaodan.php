<?php

namespace app\api\controller\abaodan;

use app\api\controller\Base;
use app\common\model\bbfxshop\Abaodan as AbaodanModel;

/**
 * 自动报单插件接口（骨架）
 */
class Abaodan extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = AbaodanModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }
        __success("操作成功", $config);
    }
}
