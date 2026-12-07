<?php

namespace app\api\controller\sverify;

use app\api\controller\Base;
use think\Db;


class Sverify extends Base
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    
    public function query(){
        $params = $this->param(["pid/s","code/s"]);
        $result = \app\common\model\bbfxshop\Sverify::query($params['pid'],$params['code']);
        __result($result);
    }
}