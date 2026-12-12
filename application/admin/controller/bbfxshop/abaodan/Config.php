<?php

namespace app\admin\controller\bbfxshop\abaodan;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Abaodan;

/**
 * 自动报单插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Abaodan::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $data = [
            "status" => intval($params["status"]),
            "rule" => iserializer(isset($params["rule"]) ? $params["rule"] : []),
        ];

        $res = Abaodan::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_abaodan");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
