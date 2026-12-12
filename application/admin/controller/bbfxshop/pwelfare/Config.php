<?php

namespace app\admin\controller\bbfxshop\pwelfare;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Pwelfare;

/**
 * 平级福利奖插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Pwelfare::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $data = [
            "status" => intval($params["status"]),
            "reward" => iserializer(isset($params["reward"]) ? $params["reward"] : []),
        ];

        $res = Pwelfare::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_below_welfare");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
