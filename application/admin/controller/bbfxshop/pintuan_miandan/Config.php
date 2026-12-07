<?php

namespace app\admin\controller\bbfxshop\pintuan_miandan;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\PintuanMiandan;
    }

    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_pintuan_miandan")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status']
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_pintuan_miandan")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_pintuan_miandan")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_pintuan_miandan");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}