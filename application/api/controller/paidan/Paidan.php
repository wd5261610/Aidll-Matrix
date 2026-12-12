<?php

namespace app\api\controller\paidan;

use app\api\controller\Base;
use app\common\model\bbfxshop\Paidan as PaidanModel;
use think\Db;

/**
 * 排单奖插件接口（骨架）
 */
class Paidan extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ["*"];

    public function index()
    {
        $config = PaidanModel::getSet();
        if (empty($config["status"])) {
            __error("未开启功能");
        }

        $list = Db::name("bbfx_paidan_user")
            ->where(["uniacid" => UNIACID, "user_id" => $this->user["id"]])
            ->order("id desc")
            ->select();

        __success("操作成功", ["config" => $config, "list" => $list]);
    }
}
