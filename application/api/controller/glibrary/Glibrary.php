<?php

namespace app\api\controller\glibrary;

use app\api\controller\Base;
use app\common\model\bbfxshop\Glibrary as GlibraryModel;

/**
 * 商品库插件接口（骨架）
 */
class Glibrary extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = GlibraryModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }
        __success("操作成功", $config);
    }
}
