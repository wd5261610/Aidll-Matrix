<?php

namespace app\admin\controller\bbfxshop\repurchasegold;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Repurchasegold;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_fenxiao")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "is_repurchase_gold"=>intval($params['is_repurchase_gold']),
      	    "repurchase_gold"=>intval($params['repurchase_gold']),
        );
        
        if($data['is_repurchase_gold'] == 1 && ($data['repurchase_gold'] <= 0 || $data['repurchase_gold'] >= 100)){
            __error("请输入复购金比例");
        }
        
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