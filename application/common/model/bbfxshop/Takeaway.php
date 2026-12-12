<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 外卖配送插件模型（骨架）
 * 配置表：bbfx_takeaway（沿用已有表结构）
 */
class Takeaway extends Model
{
    /**
     * 读取当前站点配置
     */
    public static function getSet()
    {
        $config = Db::name("bbfx_takeaway")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return [
                "id" => 0,
                "uniacid" => UNIACID,
                "status" => 0,
                "ps_ceshi" => 0,
                "ps_cs_appId" => "",
                "ps_cs_secret" => "",
                "ps_cs_agentMobile" => "",
                "ps_appId" => "",
                "ps_secret" => "",
                "ps_agentMobile" => "",
                "delivery_rule" => [],
            ];
        }
        $config["delivery_rule"] = iunserializer($config["delivery_rule"]);
        return $config;
    }

    /**
     * 保存当前站点配置
     */
    public static function setSet($data)
    {
        $data["uniacid"] = UNIACID;

        $config = Db::name("bbfx_takeaway")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return Db::name("bbfx_takeaway")->insertGetId($data);
        }
        return Db::name("bbfx_takeaway")->where(["id" => $config["id"]])->update($data);
    }
}
