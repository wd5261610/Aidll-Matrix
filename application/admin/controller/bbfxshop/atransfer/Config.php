<?php

namespace app\admin\controller\bbfxshop\atransfer;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Atransfer;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_atransfer")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            "status"=>intval($params['status']),
            "zhitui_user_atransfer"=>intval($params['zhitui_user_atransfer']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_atransfer")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_atransfer")->insert($data);
        }
        
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_atransfer");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}