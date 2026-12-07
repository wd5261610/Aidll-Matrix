<?php

namespace app\admin\controller\bbfxshop\cashlottery;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Cashlottery;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_cashlottery")->where(["uniacid"=>UNIACID])->find();
        if(empty($params['lottery_method'])){
            $params['lottery_method'] = [];
        }
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status'],
            "everyday_lottery_incentivead"=>$params['everyday_lottery_incentivead'],
            'lottery_method'=>iserializer($params['lottery_method']),
            'lottery_consume_money'=>floatval($params['lottery_consume_money']),
        );

        if($config['status'] == 0 && $params['status'] == 1){
            $data['lottery_stime'] = time();
        }
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_cashlottery")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_cashlottery")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_cashlottery");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}