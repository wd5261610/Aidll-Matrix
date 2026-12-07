<?php

namespace app\api\controller\aabonus;

use app\api\controller\Base;
use think\Db;

class Aabonus extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Aabonus;
    }

    public function index(){
        $config = $this->model->getSet();

        if($config['status'] != 1){
            __error("未开启功能");
        }

        $confirm_user = [];
        $jiesuan_date = date("Y-m-d",strtotime(date('Y-m-').$config['jiesuan_date']));
        if($config['jiesuan_confirm'] == 1 && !empty($config['jiesuan_confirm_user'])){
            $confirm_user = Db::name("bbfx_user")->where(['uniacid'=>UNIACID,'id'=>['in',$config['jiesuan_confirm_user']]])->field("id,nickname,avatar")->select();
            $confirm_user_record = Db::name("bbfx_aabonus_confirm_record")->where(['uniacid'=>UNIACID,'sdate'=>$jiesuan_date])->field("id,user_id")->select();
            if(!empty($confirm_user_record)){
                $confirm_user_record = array_skey($confirm_user_record,"user_id");
            }
            else{
                $confirm_user_record = [];
            }
            
            foreach($confirm_user as $key => &$val){
                $val['is_confirm'] = 0;
                if(!empty($confirm_user_record[$val['id']])){
                    $val['is_confirm'] = 1;
                }
            }
            unset($val);
        }

        $fenxiao_order = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'type'=>54,'extend'=>"aabonus_".$jiesuan_date])->find();
        if(!empty($fenxiao_order)){
            $abonus_money = $fenxiao_order['abonus_money'];
        }
        else{
            $reward_rate = max(0,round($config['reward_rate'],2));
            if($reward_rate > 100){
                $reward_rate = 100;
            }
            $capitalpool = \app\common\model\bbfxshop\Capitalpool::getSet();
            $abonus_money = round($capitalpool['abonus_money'],2) * (round($reward_rate,2) / 100);
        }

        $result = [
            'abonus_money'=>$abonus_money,
            'jiesuan_date'=>$jiesuan_date,
            'confirm_user'=>$confirm_user
        ];

        __success("操作成功",$result);
    }

    public function confirm(){
        $config = $this->model->getSet();
        if($config['status'] != 1){
            __error("未开启功能");
        }
        if($config['jiesuan_confirm'] != 1){
            __error("未开启确认发放");
        }
        if(empty($config['jiesuan_confirm_user'])){
            __error("未配置确认用户");
        }
        $jiesuan_confirm_user = explode(",",$config['jiesuan_confirm_user']);
        if(!in_array($this->user['id'],$jiesuan_confirm_user)){
            __error("您没有权限确认");
        }
        $jiesuan_date = date("Y-m-d",strtotime(date('Y-m-').$config['jiesuan_date']));
        if(strtotime(date('Y-m-d 00:00:00')) < strtotime($jiesuan_date." 00:00:00")){
            __error('未到指定发放日期');
        }
        $confirm_user_record = Db::name("bbfx_aabonus_confirm_record")->where(['uniacid'=>UNIACID,'sdate'=>$jiesuan_date,'user_id'=>$this->user['id']])->field("id,user_id")->find();
        if(!empty($confirm_user_record)){
            __error("您已确认发放");
        }

        $data = [
            'uniacid'=>UNIACID,
            'sdate'=>$jiesuan_date,
            'user_id'=>$this->user['id'],
            'createtime'=>time()
        ];

        Db::name("bbfx_aabonus_confirm_record")->insert($data);

        __success("操作成功");
    }
}