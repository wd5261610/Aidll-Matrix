<?php

namespace app\admin\controller\bbfxshop\jiandan;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Jiandan;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_fenxiao")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "is_jiandan"=>intval($params['is_jiandan']),
            "jiandan_num"=>intval($params['jiandan_num']),
            "is_jiandan_jicha"=>intval($params['is_jiandan_jicha']),
            "is_jiandan_pingji"=>intval($params['is_jiandan_pingji']),
            "is_jiandan_interval"=>intval($params['is_jiandan_interval']),
            "jiandan_level"=>intval($params['jiandan_level']),
            "jiandan"=>iserializer($params['jiandan'])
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