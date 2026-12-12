<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 商品库插件模型（骨架）
 * 配置表：bbfx_glibrary
 */
class Glibrary extends Model
{
    /**
     * 读取当前站点配置
     */
    public static function getSet()
    {
        $config = Db::name("bbfx_glibrary")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return [
                "id" => 0,
                "uniacid" => UNIACID,
                "status" => 0,
                "rule" => [],
            ];
        }
        $config["rule"] = iunserializer($config["rule"]);
        return $config;
    }

    /**
     * 保存当前站点配置
     */
    public static function setSet($data)
    {
        $data["uniacid"] = UNIACID;
        $data["updatetime"] = time();

        $config = Db::name("bbfx_glibrary")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            $data["createtime"] = time();
            return Db::name("bbfx_glibrary")->insertGetId($data);
        }
        return Db::name("bbfx_glibrary")->where(["id" => $config["id"]])->update($data);
    }
}
