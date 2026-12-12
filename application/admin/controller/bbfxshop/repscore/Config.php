<?php

namespace app\admin\controller\bbfxshop\repscore;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Repscore;

/**
 * 复购积分插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Repscore::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $ratio = max(0, floatval($params["ratio"]));
        if ($ratio > 100) {
            __error("积分比例不得大于100%");
        }

        $data = [
            "status" => intval($params["status"]),
            "ratio" => $ratio,
            "rule" => iserializer(isset($params["rule"]) ? $params["rule"] : []),
        ];

        $res = Repscore::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_repscore");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
