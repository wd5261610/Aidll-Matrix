<?php

namespace app\admin\controller\bbfxshop\sachievement;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Sachievement;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_sachievement")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_sachievement")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_sachievement")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_sachievement");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}