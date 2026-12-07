<?php

namespace app\admin\controller\bbfxshop\order;

use app\admin\controller\bbfxshop\order\Order as OrderController;
use think\Db;
use think\Cache;

class Service extends OrderController 
{
    protected $order_type = 0;
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->order_type = 3;
    }

}