<?php

namespace app\admin\controller\bbfxshop\rebate_pintuan;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\RebatePintuan;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_rebate_pintuan")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status'],
            "daozhang_type"=>$params['daozhang_type'],
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_rebate_pintuan")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_rebate_pintuan")->insert($data);
        }
        
        if($res){
            
            Db::name("bbfx_pintuan")->where(["uniacid"=>UNIACID])->update(['status'=>1]);
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_rebate_pintuan");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}