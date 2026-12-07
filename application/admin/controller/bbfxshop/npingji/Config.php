<?php

namespace app\admin\controller\bbfxshop\npingji;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Npingji;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_npingji")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status'],
            "deduct_direction"=>$params['deduct_direction'],
            "reward_calculate"=>$params['reward_calculate'],
            "layer"=>max(1,intval($params['layer'])),
        );

        if(!empty($params['deduct_item'])){
            $data['deduct_item'] = implode(",",$params['deduct_item']);
        }
        else{
            $data['deduct_item'] = '1';
        }
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_npingji")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_npingji")->insert($data);
        }
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_npingji");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}