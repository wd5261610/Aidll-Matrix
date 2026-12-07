<?php

namespace app\api\controller\returns;

use app\api\controller\Base;
use think\Db;
use app\common\model\bbfxshop\User;


class Index extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\ReturnMode;
    }
    
    public function index(){

        $money_total = Db::name("bbfx_return_item")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id']])->sum("total");
        $money_total = round($money_total,2);
        $money_ok = Db::name("bbfx_return_log")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id']])->sum("money");
        $money_ok = round($money_ok,2);
        $money_wait = max(0,round($money_total - $money_ok,2));

        $result = [
            'money_total'=>$money_total,
            'money_ok'=>$money_ok,
            'money_wait'=>$money_wait,
        ];

        __success("操作成功",$result);
    }
    
    public function getList(){
        global $_W;
        $params = $this->param();
        
        
        $type = intval($params['type']);
        $where = ['uniacid'=>UNIACID,'user_id'=>$this->user['id']];
        if($type){
            $where['type'] = $type;
        }
        
        $list = Db::name("bbfx_return_item")->where($where)->order("createtime desc")->select();
        if(empty($list)){
            $list = [];
        }
        
        foreach ($list as $key => &$val){
            $info = iunserializer($val['info']);
            $goods = iunserializer($info['goods_info']);
            $goods['thumb'] = cdnurl($goods['thumb']);
            $val['goods'] = $goods;
            $val['info'] = $info;
            $order_no = Db::name("bbfx_order")->where(['id'=>$val['order_id']])->value("order_no");
            $val['order_no'] = $order_no;
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
            $val['statusText'] = $_W['base']['texts']['cumulative_fanhuan']."中";
            if($val['status'] == 1){
    	        $val['statusText'] = "已完成";
    	        $total_ok = $val['total'];
    	    }
    	    else{
                $total_ok = Db::name("bbfx_return_log")->where(['uniacid'=>UNIACID,'user_id'=>$val['user_id'],'pid'=>$val['id']])->sum('money');
    	        $total_ok = round($total_ok,2);
    	    }
    	    $val['total_ok'] = $total_ok;
        }
        unset($val);
        
        __success("操作成功",$list);
    }
    
    public function getLog(){
        $params = $this->param();
        $page = max(1,intval($params['page']));
        $limit = 20;
        $pid = intval($params['pid']);

        $where = ['uniacid'=>UNIACID,'user_id'=>$this->user['id']];
        if($pid > 0){
            $where['pid'] = $pid;
        }
        
        $list = Db::name("bbfx_return_log")->where($where)->order("id desc")->limit(($page-1)*$limit,$limit)->select();
        if(empty($list)){
            $list = [];
        }
        
        foreach ($list as $key => &$val){
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        unset($val);
        
        __success("操作成功",$list);
    }
}