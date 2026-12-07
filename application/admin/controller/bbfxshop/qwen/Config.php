<?php

namespace app\admin\controller\bbfxshop\qwen;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Qwen;
    }

    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_qwen")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "apikey"=>trim($params['apikey']),
            "model"=>trim($params['model']),
            "levels"=>iserializer($params['levels']),
            "ai_nickname"=>trim($params['ai_nickname']),
            "dialogue_title"=>trim($params['dialogue_title']),
            "dialogue_icon"=>trim($params['dialogue_icon']),
            "dialogue_tips"=>trim($params['dialogue_tips'])
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_qwen")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_qwen")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_qwen");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}