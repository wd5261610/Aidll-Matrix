<?php

namespace app\admin\controller\bbfxshop\incentivead;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class User extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Incentivead;
    }

    public function getViewLogList(){
        $page = max(1,$this->param("page/d"));
        $limit = max(10,$this->param("limit/d"));
        $where = ['a.uniacid'=>UNIACID];
        $result = $this->model->getViewLogList($where,$page,$limit);
        __result($result);
    }
}