<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 排单奖插件模型（骨架）
 * 配置表：bbfx_paidan；用户数据表：bbfx_paidan_user
 */
class Paidan extends Model
{
    /**
     * 读取当前站点配置
     */
    public static function getSet()
    {
        $config = Db::name("bbfx_paidan")->where(["uniacid" => UNIACID])->find();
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

        $config = Db::name("bbfx_paidan")->where(["uniacid" => UNIACID])->find();
        if (empty($config)) {
            return Db::name("bbfx_paidan")->insertGetId($data);
        }
        return Db::name("bbfx_paidan")->where(["id" => $config["id"]])->update($data);
    }

    /**
     * 分页读取排单用户
     */
    public static function getUserList($where, $page, $limit)
    {
        $total = Db::name("bbfx_paidan_user")->where($where)->count();
        $list = Db::name("bbfx_paidan_user")
            ->where($where)
            ->order("id desc")
            ->page($page, $limit)
            ->select();
        return ["total" => $total, "list" => $list];
    }
}
