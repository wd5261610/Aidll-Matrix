<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

class Skqrcode extends Model
{
    public static function getSet(){
        global $_W;
        $base = $_W['base'];
        if(empty($base)){
            $base = \app\common\model\bbfxshop\Common::getConfig(true);
        }
        
        return $base['skqrcode'];
    }

    public static function payResult($order_no,$paytype=0){
        $order = Db::name("bbfx_skqrcode_order")->where(['uniacid'=>UNIACID,'order_no'=>$order_no])->find();
        if(empty($order)){
            return __json(0,"订单不存在");
        }
        
        $res = Db::name("bbfx_skqrcode_order")->where(['id'=>$order['id']])->update(['status'=>1]);
        if(empty($res)){
            return __json(0,"订单不存在");
        }
        
        $odata = ['paytype'=>$paytype,'paytime'=>time()];
        
        Db::name("bbfx_skqrcode_order")->where(['id'=>$order['id']])->update($odata);
        
        $log = Db::name("bbfx_money_log")->where(['uniacid'=>$order['uniacid'],'type'=>9,'item_type'=>45,'item_id'=>$order['id']])->find();
        if(empty($log)){
            self::setUserMoney($order['user_id'],$order['price'],9,45,"扫码支付结算",$order);
        }
        
        return __json(1,"操作成功");
    }

    public static function jiesuan(){
        $list = Db::name("bbfx_skqrcode_order")->where(['uniacid'=>UNIACID,'status'=>1,'jiesuan_status'=>0]);
    }
}