<?php

namespace app\api\controller;

use app\common\controller\Api;
use think\Db;


class Base extends Api
{

    protected $model = null;

    public function _initialize()
    {
        $this->initConfig();
        parent::_initialize();
        
    }
    
    public function initConfig(){
        \app\common\model\bbfxshop\Common::initConfig();
        \app\common\model\bbfxshop\Task::init();
    }
}