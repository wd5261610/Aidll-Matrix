<?php

namespace app\admin\controller\bbfxshop\sinterest;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Sinterest;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_sinterest")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "settlement_type"=>$params['settlement_type'],
            "settlement_balance_rate"=>$params['settlement_balance_rate'],
            // "settlement_score_rate"=>$params['settlement_score_rate'],
            // "settlement_currency"=>iserializer($params['settlement_currency']),
        );
        
        if($config['status'] != 1 && $data['status'] == 1){
            $data['sdate'] = date('Y-m-d');
        }
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_sinterest")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_sinterest")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_sinterest");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}