<?php

namespace app\admin\controller\bbfxshop\contribute_vadded;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\ContributeVadded;
    }

    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_contribute_vadded")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "rewards"=>iserializer($params['rewards']),
            "withdrawal"=>iserializer($params['withdrawal']),
            "reward_rate"=>intval($params['reward_rate']),
            "consume_rate"=>intval($params['consume_rate']),
            "fundpool_rate"=>intval($params['fundpool_rate']),
            // "current_contribute"=>max(0,round($params['current_contribute'],6)),
        ); 
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_contribute_vadded")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_contribute_vadded")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_contribute_vadded");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }

    public function setContribute(){
        $money = $this->param("money/f");
        if($money == 0){
            __error("请输入数据");
        }

        $result = $this->model->setContribute($money,0,0,'后台充值');
        __result($result);
    }

    public function getRewards(){
        $list = \app\common\model\bbfxshop\FenxiaoTongji::getRewards();
        __success("操作成功",$list);
    }

    public function getLatestData(){
        $result = $this->model->latestData();
        __success("操作成功",$result);
    }
}