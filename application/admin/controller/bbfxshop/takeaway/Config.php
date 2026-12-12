<?php

namespace app\admin\controller\bbfxshop\takeaway;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Takeaway;

/**
 * 外卖配送插件后台配置（骨架）
 * 密钥字段读取时脱敏，提交值为 ****** 时保留原值。
 */
class Config extends Base
{
    public function get()
    {
        $config = Takeaway::getSet();
        foreach (["ps_secret", "ps_cs_secret"] as $field) {
            if (!empty($config[$field])) {
                $config[$field] = "******";
            }
        }
        __success("操作成功", $config);
    }

    public function set()
    {
        $params = $this->param();
        $old = Takeaway::getSet();

        $data = [
            "status" => intval($params["status"]),
            "ps_ceshi" => intval($params["ps_ceshi"]),
            "ps_cs_appId" => trim($params["ps_cs_appId"]),
            "ps_cs_agentMobile" => trim($params["ps_cs_agentMobile"]),
            "ps_appId" => trim($params["ps_appId"]),
            "ps_agentMobile" => trim($params["ps_agentMobile"]),
            "delivery_rule" => iserializer(isset($params["delivery_rule"]) ? $params["delivery_rule"] : []),
        ];

        $data["ps_cs_secret"] = $this->secret($params, "ps_cs_secret", $old);
        $data["ps_secret"] = $this->secret($params, "ps_secret", $old);

        $res = Takeaway::setSet($data);
        if ($res !== false) {
            \app\admin\model\AdminLog::record("", "", $data, "bbfx_takeaway");
            __success("编辑成功", $data);
        }
        __error("操作失败");
    }

    /**
     * 密钥字段：未提交或仍是脱敏值时沿用旧值
     */
    private function secret($params, $field, $old)
    {
        $value = isset($params[$field]) ? trim($params[$field]) : "";
        if ($value === "" || $value === "******") {
            return isset($old[$field]) ? $old[$field] : "";
        }
        return $value;
    }
}
