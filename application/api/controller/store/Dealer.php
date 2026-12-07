<?php

namespace app\api\controller\store;

use app\api\controller\store\StoreBase;
use think\Db;


class Dealer extends StoreBase
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Store;
    }
    
    public function info(){
        
    }
    
    public function getStoreList(){
        if(empty($this->dealer_store)){
            __error("暂无代理门店");
        }
        
        $list = $this->dealer_store;
        
        foreach ($list as $key => &$val){
            $val['logo'] = cdnurl($val['logo']);
        }
        unset($val);
        
        __success("操作成功",$list);
    }
}