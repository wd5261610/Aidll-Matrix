<?php

namespace app\admin\controller\bbfxshop\sale;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Coupon;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_coupon_set")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            // "status"=>intval($params['status']),
      	    "share_reward"=>iserializer($params['share_reward']),
      	    "consume_reward"=>iserializer($params['consume_reward']),
        );
        print_r($data);die;
    	if(!empty($config)){
          	$res = Db::name("bbfx_coupon_set")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_coupon_set")->insert($data);
        }
        
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_coupon_set");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }

    public function baseSet(){
        $params = $this->param();
        
        $config = Db::name("bbfx_coupon_set")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            "status"=>intval($params['status']),
            "is_crossline"=>intval($params['is_crossline']), 
      	    "transfer_status"=>intval($params['transfer_status']),
      	    "score_exchange"=>intval($params['score_exchange']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_coupon_set")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_coupon_set")->insert($data);
        }
        
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_coupon_set");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}