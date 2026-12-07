<?php

namespace app\api\controller;

use app\api\controller\Base;
use think\Db;
use think\Cache;

class Preload extends Base
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function getData(){
        
    }
}