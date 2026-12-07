<?php

namespace app\admin\controller\bbfxshop\yabonus;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Yabonus;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_yabonus")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "abonus_rate"=>max(0,round($params['abonus_rate'],2)),
            "level"=>iserializer($params['level']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_yabonus")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_yabonus")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_yabonus");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}