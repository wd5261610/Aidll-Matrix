<?php

namespace app\api\controller;

use app\api\controller\Base;
use think\Db;
use think\Cache;

class Plugin extends Base
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function buy(){
        $idkey = $this->param("id/s");
        if(empty($idkey)){
            print_r("");die;
        }
        $id = intval(Cache::get($idkey));
        if($id <= 0){
            print_r("");die;
        }

        $result = \app\common\model\bbfxshop\Plugin::buyPlugin($id);
        if($result['code'] == 1){
            header("Location:".$result['data']['url']);die;
        }
        else{
            print_r($result['message']);die;
        }
    }
}