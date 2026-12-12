<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 商品引荐奖插件模型（骨架）
 * 配置表：bbfx_referralaward
 */
class Referralaward extends Model
{
    /**
     * 读取当前站点配置
     */
    public static function getSet()
    {
        $config = Db::name("bbfx_referralaward")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return [
                "id" => 0,
                "uniacid" => UNIACID,
                "status" => 0,
                "reward_rule" => [],
            ];
        }
        $config["reward_rule"] = iunserializer($config["reward_rule"]);
        return $config;
    }

    /**
     * 保存当前站点配置
     */
    public static function setSet($data)
    {
        $data["uniacid"] = UNIACID;
        $data["updatetime"] = time();

        $config = Db::name("bbfx_referralaward")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            $data["createtime"] = time();
            return Db::name("bbfx_referralaward")->insertGetId($data);
        }
        return Db::name("bbfx_referralaward")->where(["id" => $config["id"]])->update($data);
    }
}
