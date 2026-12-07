<?php

namespace app\admin\controller\bbfxshop\crazy;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Crazy;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_crazy")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "daozhang_type"=>intval($params['daozhang_type']),
            "repurchase_goods"=>intval($params['repurchase_goods']),
            "abonus_num"=>intval($params['abonus_num']),
            "abonus_money"=>round($params['abonus_money'],2),
        );
        
        if($data['status'] == 1){
            if($data['abonus_num'] <= 0){
                __error("请输入分红次数");
            }
            if($data['abonus_money'] <= 0){
                __error("请输入分红金额");
            }
            $repurchase_goods = Db::name("bbfx_goods")->where(['uniacid'=>UNIACID,'status'=>1,'id'=>$data['repurchase_goods']])->find();
            if(empty($repurchase_goods)){
                __error("请选择复购商品");
            }
            $plugin = iunserializer($repurchase_goods['plugin']);
            $crazy = $plugin['crazy'];
            if($crazy['status'] != 1 || intval($crazy['crazy_portion']) <= 0){
                // __error("复购商品未开启疯狂卖货模式");
            }
        }
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_crazy")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_crazy")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_crazy");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}