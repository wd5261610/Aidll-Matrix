<?php

namespace app\admin\controller\bbfxshop\dynamic_redpacket;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\DynamicRedpacket;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_dynamic_redpacket")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID, 
            "status"=>intval($params['status']),
            "calculate_order_status"=>intval($params['calculate_order_status']),
            "rucang_redpacket_rate"=>intval($params['rucang_redpacket_rate']),
            "chucang_redpacket_price"=>intval($params['chucang_redpacket_price']),
            "rucang_money"=>intval($params['rucang_money']),
            "price_bridge"=>intval($params['price_bridge']),
            "redpacket_part"=>intval($params['redpacket_part']),
            "black_box"=>intval($params['black_box'])
        );
        
        if($data['chucang_redpacket_price'] <= 1){
            __error("红包出仓价格必须大于1");
        }
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_dynamic_redpacket")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_dynamic_redpacket")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_dynamic_redpacket");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}