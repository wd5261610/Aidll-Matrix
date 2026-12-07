<?php

namespace app\admin\controller\bbfxshop\goods;

use app\admin\controller\bbfxshop\goods\Goods as GoodsController;
use think\Db;


class Service extends GoodsController
{

    public function _initialize(){
        parent::_initialize();
        $this->goods_type = 3;
    }

}