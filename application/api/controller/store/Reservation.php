<?php

namespace app\api\controller\store;

use app\api\controller\store\StoreBase;
use think\Db;


class Reservation extends StoreBase
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Store;
    }
    
    public function getList(){
        $page = $this->param("page/d");
        $page = max(1,$page);
        $limit = 10;
        
        $list = Db::name("bbfx_store_reservation")->where(['uniacid'=>UNIACID,'store_id'=>$this->store['id']])->order("reservation_time desc")->limit(($page-1)*$limit,$page)->select();
        $total = Db::name("bbfx_store_reservation")->where(['uniacid'=>UNIACID,'store_id'=>$this->user['id']])->count();
        
        foreach ($list as $key => &$val){
            $val['reservation_time'] = date("Y-m-d H:i",$val['reservation_time']);
        }
        unset($val);
        
        __success("操作成功",['list'=>$list,'total'=>$total]);
    }
}