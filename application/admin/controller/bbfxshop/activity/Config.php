<?php

namespace app\admin\controller\bbfxshop\activity;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Activity;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_activity")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
      	    "status"=>intval($params['status']),
      	    "is_shenhe"=>intval($params['is_shenhe']),
      	    "edit_shenhe"=>intval($params['edit_shenhe']),
        );
        
        
    	if(!empty($config)){
    	    $res = Db::name("bbfx_activity")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_activity")->insert($data);
        }
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_activity");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}