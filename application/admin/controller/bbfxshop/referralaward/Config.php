<?php

namespace app\admin\controller\bbfxshop\referralaward;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Referralaward;

/**
 * 商品引荐奖插件后台配置（骨架）
 */
class Config extends Base
{
    public function get()
    {
        __success("操作成功", Referralaward::getSet());
    }

    public function set()
    {
        $params = $this->param();

        $data = [
            "status" => intval($params["status"]),
            "reward_rule" => iserializer(isset($params["reward_rule"]) ? $params["reward_rule"] : []),
        ];

        $res = Referralaward::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_referralaward");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }
}
