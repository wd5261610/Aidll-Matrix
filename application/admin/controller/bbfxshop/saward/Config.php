<?php

namespace app\admin\controller\bbfxshop\saward;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Saward;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_saward")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            "status"=>intval($params['status']),
      	    "reward"=>iserializer($params['reward']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_saward")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_saward")->insert($data);
        }
        
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_saward");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}