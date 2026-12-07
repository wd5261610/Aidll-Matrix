<?php

namespace app\admin\controller\bbfxshop\repurchasepingji;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Repurchasepingji;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_fenxiao")->where(["uniacid"=>UNIACID])->find();
        $repurchase_pingji_layer = (int)$params['repurchase_pingji_layer'];
        $repurchase_pingji_layer = max(1,$repurchase_pingji_layer);
        $data = array(
            "uniacid"=>UNIACID,
            "is_repurchase_pingji"=>intval($params['is_repurchase_pingji']),
            "repurchase_pingji_layer"=>$repurchase_pingji_layer
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_fenxiao")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_fenxiao")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_fenxiao");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}