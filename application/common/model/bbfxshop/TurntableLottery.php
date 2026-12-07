<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;
use app\common\model\bbfxshop\Order;


class TurntableLottery extends Model
{
    public static function getSet(){
        global $_W;
        $base = $_W['base'];
        if(empty($base)){
            $base = \app\common\model\bbfxshop\Common::getConfig(true);
        }
        return $base['turntable_lottery'];
    }
    
    public static function luckdraw($user_id){
        
        $config = self::getSet();
        
        if($config['status'] != 1){
            return __json(0,"未开启抽奖活动");
        }
        
        $starttime = strtotime($config['starttime']);
        $endtime = strtotime($config['endtime']);
        if($starttime > time() || $endtime < time()){
            return __json(0,"未到抽奖时间");
        }
        
        $user = User::getInfo($user_id);
        if(empty($user)){
            return __json(0,"用户不存在");
        }
        
        $isMeetconditions = self::isMeetconditions($user_id);
        if(!$isMeetconditions){
            return __json(0,"未满足抽奖条件");
        }
        
        $record = Db::name("bbfx_turntable_lottery_activity_record")->where(['uniacid'=>UNIACID,'user_id'=>$user['id'],'createtime'=>['>',strtotime(date("Y-m-d 00:00:00"))]])->find();
        if(!empty($record)){
            return __json(0,"今日已抽奖");
        }
        
        $prize = $config['prize'];
        $prize_type = $config['prize_type'];
        if(empty($prize)){
            return __json(0,"未配置奖品");
        }
        
        if($prize_type == 1 || empty($prize_type)){
            
            $sales_amount = $prize['sales_amount'];
            if(empty($sales_amount) || empty($sales_amount['list'])){
                return __json(0,"未配置奖品");
            }
            
            $start_time = strtotime(date("Y-m-d 00:00:00")." -1 day");
            $end_time = strtotime(date("Y-m-d 00:00:00"));
            
            
            $today_price = Order::getAchievement(['o.uniacid'=>UNIACID,'o.createtime'=>['>',$start_time]],['o.createtime'=>['<',$end_time]]);
            
            $today_money = ($sales_amount['money'] / 100) * $today_price;
            if($today_money < 0){
                $today_money = 0;
            }
            
            $list = $sales_amount['list'];
            
            $reward_list = [];
            foreach ($list as $key => $val){
                $probability = round($val['probability'],2) * 100;
                for($i = 0;$i < $probability;$i++){
                    $reward_list[] = $key;
                }
            }
            
            if(empty($reward_list)){
                return __json(0,"未配置奖品");
            }
            
            shuffle($reward_list);
            
            $min = 0; 
            $max = count($reward_list); // 范围最大值
            $randomNumber = mt_rand($min, $max);
            
            $rewardIndex = $reward_list[$randomNumber];
            
            $money = (floatval($list[$rewardIndex]['reward']) / 100) * $today_money;
            $money = round($money,2);
            $reward_prize = ['today_money'=>$today_money,'today_price'=>$today_price,'money'=>$money,'reward'=>$list[$rewardIndex]];
            $data = array(
                "uniacid"=>UNIACID,
                "user_id"=>$user['id'],
                "pid"=>$config['id'],
                "prize_type"=>1,
                "prize"=>iserializer($reward_prize),
                "prize_title"=>$list[$rewardIndex]['title'],
                "status"=>0,
                "info"=>iserializer($config),
                "createtime"=>time()
            );
            
            if($money <= 0){
                $data['status'] = 1;
            }
            
            $record_id = Db::name("bbfx_turntable_lottery_activity_record")->insertGetId($data);
            if(empty($record_id)){
                return __json(0,"抽奖失败");
            }
            
            if($money > 0){
                $data['id'] = $record_id;
                $res = User::setUserMoney($user['id'],$money,1,29,"轮盘抽奖",$data);
            }
            
            return __json(1,"抽奖成功",$rewardIndex);
        }
        else{
            return __json(0,"抽奖类型错误");
        }
    }
    
    public static function isMeetconditions($user_id){
        $config = self::getSet();
        
        if($config['status'] != 1){
            return false;
        }
        if($config['condition_type'] == 1 || empty($config['condition_type'])){
            $order = Db::name("bbfx_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'is_pay'=>1,'refund_status'=>['in',[-1,2]],'createtime'=>['>',strtotime(date("Y-m-d 00:00:00"))]])->count();
            if(empty($order)){
                $order = Db::name("bbfx_adopt_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>['>',0],'createtime'=>['>',strtotime(date("Y-m-d 00:00:00"))]])->count();
                if(empty($order)){
                    $order = Db::name("bbfx_land_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>['>',0],'createtime'=>['>',strtotime(date("Y-m-d 00:00:00"))]])->count();
                    if(empty($order)){
                        return false;
                    }
                }
            }
            return true;
        }
        else{
            return false;
        }
    }
}