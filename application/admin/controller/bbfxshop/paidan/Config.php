<?php

namespace app\admin\controller\bbfxshop\paidan;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Paidan;

/**
 * 排单奖插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Paidan::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $data = [
            "status" => intval($params["status"]),
            "rule" => iserializer(isset($params["rule"]) ? $params["rule"] : []),
        ];

        $res = Paidan::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_paidan");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
