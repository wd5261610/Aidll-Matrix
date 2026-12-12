<?php

namespace app\admin\controller\bbfxshop\paidan;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Paidan;

/**
 * 排单奖用户列表（骨架）
 */
class User extends Base
{
    public function getList()
    {
        $params = $this->param();
        $page = max(1, intval($params["page"]));
        $limit = intval($params["limit"]) ? intval($params["limit"]) : 10;

        $where = ["uniacid" => UNIACID];
        $user_id = intval($params["user_id"]);
        if ($user_id > 0) {
            $where["user_id"] = $user_id;
        }

        $result = Paidan::getUserList($where, $page, $limit);
        __success("操作成功", $result);
    }
}
