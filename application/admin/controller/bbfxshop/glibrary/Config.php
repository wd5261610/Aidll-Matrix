<?php

namespace app\admin\controller\bbfxshop\glibrary;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Glibrary;

/**
 * 商品库插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Glibrary::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $data = [
            "status" => intval($params["status"]),
            "rule" => iserializer(isset($params["rule"]) ? $params["rule"] : []),
        ];

        $res = Glibrary::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_glibrary");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
