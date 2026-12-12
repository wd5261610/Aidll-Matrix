<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 平级福利奖插件模型（骨架）
 * 配置表：bbfx_below_welfare（沿用已有表结构）
 */
class Pwelfare extends Model
{
    /**
     * 读取当前站点配置
     */
    public static function getSet()
    {
        $config = Db::name("bbfx_below_welfare")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return [
                "id" => 0,
                "uniacid" => UNIACID,
                "status" => 0,
                "reward" => [],
            ];
        }
        $config["reward"] = iunserializer($config["reward"]);
        return $config;
    }

    /**
     * 保存当前站点配置
     */
    public static function setSet($data)
    {
        $data["uniacid"] = UNIACID;

        $config = Db::name("bbfx_below_welfare")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return Db::name("bbfx_below_welfare")->insertGetId($data);
        }
        return Db::name("bbfx_below_welfare")->where(["id" => $config["id"]])->update($data);
    }
}
