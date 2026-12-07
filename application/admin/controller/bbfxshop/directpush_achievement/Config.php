<?php

namespace app\admin\controller\bbfxshop\directpush_achievement;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\DirectpushAchievement;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_fenxiao")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            "is_directpush_achievement"=>intval($params['is_directpush_achievement']),
      	    "directpush_achievement"=>iserializer($params['directpush_achievement']),
      	    "directpush_achievement_level"=>iserializer($params['directpush_achievement_level']),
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