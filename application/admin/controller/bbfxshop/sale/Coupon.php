<?php

namespace app\admin\controller\bbfxshop\sale;

use app\admin\controller\bbfxshop\Base;
use think\Db;

use app\common\model\bbfxshop\Fenxiao;
use app\common\model\bbfxshop\User;


class Coupon extends Base
{
    public function _initialize(){
        parent::_initialize();
    }
    
    public function getList(){
        $params = $this->param();
        
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = array("uniacid"=>UNIACID);
        
        $list = Db::name("bbfx_coupon")->where($where)->order('createtime desc')->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_coupon")->where($where)->count();
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
    
    public function getUserCouponList(){
        $params = $this->param();
        
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = ["a.uniacid"=>UNIACID];
        $keyword = $this->param("keyword/s");
        $type = $this->param("type/d");
        if(!empty($keyword)){
            if($type == 1){
                $where['a.user_id'] = intval($keyword);
            }
            else if($type == 2){
                $where['b.nickname'] = ['like','%'.$keyword.'%'];
            }
        }
        
        $list = Db::name("bbfx_user_coupon")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->order('a.createtime desc')->field("a.*,b.nickname,b.avatar")->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_user_coupon")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->count();
        foreach($list as $key => &$val){
            $val['createtime'] = date('Y-m-d H:i:s',$val['createtime']);
            $val['avatar'] = cdnurl($val['avatar']);
            if($val['endtime'] > 0){
                $val['endtime'] = date('Y-m-d H:i:s',$val['endtime']);
            }
            else{
                $val['endtime'] = "长期有效";
            }
        }
        unset($val);
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
    
    public function sendCoupon(){
        $params = $this->param();
        
        $coupon = Db::name("bbfx_coupon")->where("id",$params['coupon_id'])->where("status",1)->find();
        
        if(empty($coupon)){
            __error("请选择优惠券");
        }
        $total = intval($params['total']);
        if($total <= 0){
            __error("请输入发放数量");
        }
        
        if($params['type'] == 1){
            $user_list = Db::name("bbfx_user")->where(["status"=>1,'id'=>['in',explode(",",$params['user_ids'])]])->field("id")->select();
        }
        else{
            $user_list = Db::name("bbfx_user")->where(["status"=>1,'uniacid'=>UNIACID])->field("id")->select();
        }
        
        if(empty($user_list)){
            __error("未查询到用户");
        }
        
        $endtime = 0;
        if($coupon['validitytime'] > 0){
            $endtime = time() + $coupon['validitytime'] * 86400;
        }
        $user_ids = [];
        foreach ($user_list as $key => $val){
            $user_ids[] = $val['id'];
        }
        
        \app\common\model\bbfxshop\Coupon::receive($coupon,$user_ids,0,$total);
        
        \app\admin\model\AdminLog::record("","",['user_id'=>implode(",",$user_ids),'coupon_id'=>$coupon['id']],"bbfx_user_coupon");
        
        __success("发送成功");
    }
    
    public function all(){
        $list = Db::name("bbfx_coupon")->where(["uniacid"=>UNIACID,'status'=>1])->order('createtime desc')->select();
        
        if(empty($list)){
            __error("没有优惠券");
        }
        
        foreach ($list as $key => &$val){
            $val['money'] = floatval($val['money']);
            $val['mj_money'] = floatval($val['mj_money']);
        }
        unset($val);
        
        __success("操作成功",$list);
    }
    
    public function status(){
        $params = $this->param();
        
        $res = Db::name("bbfx_coupon")->where("id",$params['id'])->update(['status'=>$params['status']]);
        if($res){
            \app\admin\model\AdminLog::record("","",["id"=>$params['id'],'status'=>$params['status']],"bbfx_coupon");
            __success("操作成功");
        }
        else{
            __success("操作成功");
        }
    }
    
    public function detail(){
        $params = $this->param();
        
        $coupon = Db::name("bbfx_coupon")->where("id",$params['id'])->find();
        
        if(empty($coupon)){
            __error("优惠券不存在");
        }
        
        __success('操作成功',$coupon);
    }
    
    public function post(){
        $params = $this->param();
        $data = array(
            "uniacid"=>UNIACID,
            "type"=>intval($params['type']),
            "name"=>$params['name'],
            "money"=>floatval($params['money']),
            "max_money"=>intval($params['max_money']),
            "mj_money"=>floatval($params['mj_money']),
            "status"=>intval($params['status']),
            "total"=>intval($params['total']),
            "condition_type"=>intval($params['condition_type']),
            "validitytime"=>intval($params['validitytime']),
            "obtain_method"=>intval($params['obtain_method']),
            "dh_score"=>max(0,intval($params['dh_score'])),
            "goods_ids"=>$params['goods_ids']
        );

        if($data['obtain_method'] == 2 && $data['dh_score'] <= 0){
            __error("请输入优惠券兑换所需积分");
        }
        
        if($params['id']){
            $res = Db::name("bbfx_coupon")->where("id",$params['id'])->update($data);
            $data['id'] = $params['id'];
        }
        else{
            $data['createtime'] = time();
            $res = Db::name("bbfx_coupon")->insertGetId($data);
            $data['id'] = $res;
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_coupon");
            __success("编辑成功");
        }
        else{
            __success("操作成功");
        }
    }
    
    public function delete(){
        $this->commonDelete("bbfx_coupon");
    }

    public function deleteUserCoupon(){
        $this->commonDelete("bbfx_user_coupon");
    }
}