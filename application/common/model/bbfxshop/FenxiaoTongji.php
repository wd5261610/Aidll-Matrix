<?php

namespace app\common\model\bbfxshop;

use app\common\model\bbfxshop\User;
use think\Db;
use app\common\model\bbfxshop\FenxiaoUser;

class FenxiaoTongji
{
    public static function getRewardList($user_id=0,$queryAll=false,$alldown = [],$fenxiao_datas=[]){
        $icoUrl = request()->domain()."/assets/images/";

        $list = self::getRewardTypeList();
        $RewardType = [];
        foreach ($list as $val){
            if($val['show'] == 1){
                $RewardType[$val['type']] = true;
            }
        }

        if(is_array($user_id)){
            $user = $user_id;
            $user_id = $user_id['id'];
        }
        else{
            $user_id = intval($user_id);
            $user = User::getInfo($user_id);
        }

        if(empty($alldown) && !empty($user)){
            $alldown = FenxiaoUser::getAllDown($user['id']);
        }
        
        
        $fenxiao_datas = self::getRewardData($user_id,$alldown,$fenxiao_datas,$RewardType);
        foreach($list as $key => &$val){
            $val['icon'] = $icoUrl."reward/reward_{$val['type']}.png";
            $val['icon1'] = $icoUrl."reward/reward_{$val['type']}.png";

            if($val['show'] != 1 && !$queryAll){
                continue;
            }

            $value = $fenxiao_datas[$val['type']];
            if($val['type'] == -14){
                $val['show'] = 1;
                if($value <= 0){
                    $val['show'] = 0;
                }
            }

            $val['value'] = round($value,2);
        }
        unset($val);
        
        return $list;
    }

    public static function getRewardData($user_id,$alldown=[],$fenxiao_datas=[],$RewardType=[]){
        global $_W;
        $set = $_W['base'];
        $fenxiao = $set['fenxiao'];
        
        if(is_array($user_id)){
            if(!empty($user_id['id'])){
                $user = $user_id;
                $user_id = $user['id'];
            }
        }
        else{
            if($user_id > 0){
                $user = User::getInfo($user_id);
            }
        }
        
        if($user_id > 0 && empty($alldown)){
            $alldown = FenxiaoUser::getAllDown($user_id);
        }

        $xiaoshichang = 0;
        $user_id = intval($user_id);
        
        if(empty($fenxiao_datas)){
            $common_where = ['a.uniacid'=>UNIACID,'a.status'=>1,'b.id'=>['>',0],'a.money_type'=>['in',[1,3]]];
            if($user_id > 0){
                $common_where['a.user_id'] = $user_id;
            }
            $fenxiao_order_all = Db::name("bbfx_fenxiao_order")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($common_where)->group("a.type")->field("a.type,sum(a.money) as money")->select();
            $commission_total = 0;
            
            foreach ($fenxiao_order_all as $val){
                $commission_total += $val['money'];
                $fenxiao_datas[$val['type']] = $val['money'];
            }

            $fenxiao_datas[-1] = $commission_total;
        }

        $fenxiao_datas[7] = round($fenxiao_datas[7],2);
        $fenxiao_datas[7] += $fenxiao_datas[10] + $fenxiao_datas[12];

        $fenxiao_datas[-2] = round($fenxiao_datas[1],2) + round($fenxiao_datas[2],2) + round($fenxiao_datas[3],2);
        $fenxiao_datas[-3] = 0;
        $fenxiao_datas[-4] = 0;
        $fenxiao_datas[-5] = 0;
        $fenxiao_datas[-6] = 0;
        $fenxiao_datas[-7] = 0;
        $fenxiao_datas[-8] = 0;
        $fenxiao_datas[-9] = 0;
        $fenxiao_datas[-10] = 0;
        $fenxiao_datas[-11] = 0;
        $fenxiao_datas[-12] = 0;
        $fenxiao_datas[-13] = 0;
        $fenxiao_datas[-14] = 0;

        if($user_id > 0){

            $fenxiao_datas[15] += \app\common\model\bbfxshop\Management::getMonthManagementCommission($user_id);
            $fenxiao_datas[55] += \app\common\model\bbfxshop\Apabonus::getWaitIncome($user_id);
            $fenxiao_datas[42] += \app\common\model\bbfxshop\Laddermanage::getMonthManageCommission($user_id);

            if($RewardType[-3]){
                if(is_null($fenxiao_datas[-3])){
                    $fenxiao_datas[-3] = Db::name("bbfx_withdrawal_log")->where(['uniacid'=>UNIACID,'withdrawal_type'=>2,'user_id'=>$user_id])->count();
                }
            }
            if($RewardType[-4]){
                $fenxiao_datas[-4] = \app\common\model\bbfxshop\Sabonus::getUserAbonusPart($user_id);
                
            }
            if($RewardType[-5]){
                if($set['pyramid']['status'] == 1){
                    $level1_where = function($query) use($user_id){
                        $query->whereOr(function($query) use($user_id){
                            $query->where(['first_sup_uid'=>0,'sup_uid'=>$user_id]);
                        });
                        $query->whereOr(function($query) use($user_id){
                            $query->where(['first_sup_uid'=>$user_id]);
                        });
                    };
                    $level1_team_where = ['uniacid'=>UNIACID];
                    if($fenxiao['team_tongji'] == 1){
                        $level1_team_where['is_distributor'] = 1;
                        $level1_team_where['distributor_status'] = 1;
                    }
                    $level1_team_user = Db::name("bbfx_user")->where($level1_team_where)->where($level1_where)->count();
                    $level1_team_user = intval($level1_team_user);
                }
                else{
                    $level1_team_where = ['uniacid'=>UNIACID,'sup_uid'=>$user_id];
                    if($fenxiao['team_tongji'] == 1){
                        $level1_team_where['is_distributor'] = 1;
                        $level1_team_where['distributor_status'] = 1;
                    }
                    $level1_team_user = Db::name("bbfx_user")->where($level1_team_where)->count();
                    $level1_team_user = intval($level1_team_user);
                }
                $fenxiao_datas[-5] = $level1_team_user;
            }
            if($RewardType[-6]){
                $fenxiao_datas[-6] = $user['repurchase_currency'];
            }
            if($RewardType[-7]){
                $where = ['o.uniacid'=>UNIACID,'o.user_id'=>$user_id,'o.status'=>['in',[1,2,3]],'o.refund_status'=>['in',[-1,2]]];
                $zs_upgrade_score_total = Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($where)->sum("og.upgrade_score");
                $where = ['uniacid'=>UNIACID];
                $where['id'] = $user_id;
                $upgrade_score = $user['upgrade_score'];
                $fenxiao_datas[-7] = $zs_upgrade_score_total + $upgrade_score;
            }
            if($RewardType[-8]){
                if(is_null($fenxiao_datas[-8])){
                    if(empty($alldown)){
                        $alldown = FenxiaoUser::getAllDown($user_id);
                    }
                    
                    $uids = [];
                    if(!empty($alldown['ids'])){
                        $uids = $alldown['ids'];
                    }

                    if($fenxiao['selfbuy_achievement'] == 1){
                        $uids[] = $user_id;
                    }
                    $where = ['o.uniacid'=>UNIACID,'o.user_id'=>['in',$uids],'o.status'=>['in',[1,2,3]],'o.refund_status'=>['in',[-1,2]]];
                    $zs_team_upgrade_score_total = Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($where)->sum("og.upgrade_score");
                    $zs_team_upgrade_score_total = intval($zs_team_upgrade_score_total);

                    $where = ['uniacid'=>UNIACID];
                    $where['id'] = $user_id;
                    $team_upgrade_score = $user['team_upgrade_score'];
                    
                    $fenxiao_datas[-8] = $team_upgrade_score + $zs_team_upgrade_score_total;
                }
            }
            if($RewardType[-9]){
                $level1_user = Db::name("bbfx_user")->where(['uniacid'=>UNIACID,'sup_uid'=>$user_id])->field(['id'])->select();
                foreach ($level1_user as $k => $v){
                    $level1alldown = FenxiaoUser::getAllDown($v['id'],[],'id');
                    $num = 1;
                    if(!empty($level1alldown['users'])){
                        $num += count($level1alldown['users']);
                    }
                    if($num > $dashichang){
                        $dashichang = $num;
                    }
                }

                $team_user = 0;
                if(!empty($alldown['users'])){
                    $team_user = count($alldown['users']);
                }
                
                $fenxiao_datas[-9] = $dashichang;
                $xiaoshichang =  $team_user - $dashichang;
            }
            if($RewardType[-10]){
                $fenxiao_datas[-10] = $xiaoshichang;
            }
            if($RewardType[-11]){
                $fenxiao_datas[-11] = Db::name("bbfx_return_log")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'type'=>2])->sum("money");
                
            }
            if($RewardType[-12]){
                $fenxiao_datas[-12] = Db::name("bbfx_return_log")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'type'=>1])->sum("money");
            }
            if($RewardType[-13]){
                $fenxiao_datas[-13] = Db::name("bbfx_cloud_warehouse_goods")->where(['uniacid'=>UNIACID,'user_id'=>$user_id])->sum("stock");
            }
            if($RewardType[-14]){
                $user = Db::name("bbfx_user")->where(['id'=>$user_id,'is_distributor'=>1,'distributor_status'=>1])->field("id,level")->find();
                if($user['is_distributor'] == 1 && $user['distributor_status'] == 1){
                    $user_apply = 0;
                    $user_shenhe_apply = 0;
                    $levels = \app\common\model\bbfxshop\FenxiaoLevel::getLevels(1);
                    $up_type = $fenxiao['up_type'];
                    
                    if(in_array(14,$up_type) && $set['fenxiao']['user_shenhe_apply'] == 1){
                        if($levels[$user['level']]['user_shenhe_apply'] == 1){
                            $user_shenhe_apply = 1;
                            $sort = $levels[$user['level']]['sort'];
                            $level_ids = [];
                            foreach ($levels as $key => $val){
                                if($sort > $val['sort']){
                                    $level_ids[] = $val['id'];
                                }
                            }
                            
                            $level_user1 = Db::name("bbfx_user")->where(['uniacid'=>UNIACID,'sup_uid'=>$user['id']])->field("id")->select();
                            
                            if(!empty($level_user1)){
                                $uids = array_column($level_user1, 'id');
                                $user_apply = Db::name("bbfx_fenxiao_apply")->where(['uniacid'=>UNIACID,'user_id'=>['in',$uids],'status'=>0,'level'=>['in',$level_ids]])->count();
                            }
                            
                            
                        }
                    }
                    
                    $fenxiao_datas[-14] = $user_apply;
                }
            }
        }
        
        return $fenxiao_datas;
    }

    public static function getRewardTypeList(){
        global $_W;
        $set = $_W['base'];
        $fenxiao = $set['fenxiao'];
        $texts = $fenxiao['texts'];
        $icoUrl = request()->domain()."/assets/images/";

        $is_upgrade_score = 0;
        $is_team_upgrade_score = 0;
        $up_type = $fenxiao['up_type'];
        if(in_array(10,$up_type)){
            $is_upgrade_score = 1;
        }

        if(in_array(27,$up_type)){
            $is_team_upgrade_score = 1;
        }

        $list = [
            [
                'title' => $texts['commission_total'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/z-yj.png',
                'icon1' => $icoUrl.'commission_total.png',
                'type'=>-1,
                'a_link' => '/fenxiao/order?type=-1',
                'link' => '/fenxiao/order?type=-1',
                'unit' => $texts['yuan'],
                'show'=>1
            ],
            [
                'title' => $texts['commission_order'],
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/fx-order.png',
                'icon1' => $icoUrl.'commission_order.png',
                'type'=>-2,
                'a_link' => '/fenxiao/order',
                'link' => '/fenxiao/order',
                'unit' => '笔',
                'show'=>1
            ],
            [
                'title' => $texts['withdrawal_log'],
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/tx.png',
                'icon1' => $icoUrl.'withdrawal_log.png',
                'type'=>-3,
                'a_link' => '/finance/withdrawal/commission',
                'link' => '/fenxiao/withdrawal/list',
                'unit' => '笔',
                'show'=>1
            ],
            [
                'title' => $texts['level1_team'],
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/xx.png',
                'icon1' => $icoUrl.'level1_team.png',
                'type'=>-5,
                'a_link' => '/user/team?level=1',
                'link' => '/fenxiao/down?level=1',
                'unit' => '人',
                'show'=>1
            ],
            [
                'title' => $texts['goods_unit_total'],
                'value' => 0,
                'icon' => $icoUrl.'fenxiao/z-yj.png',
                'icon1' => $icoUrl.'commission_total.png',
                'type'=>-7,
                'a_link' => '',
                'link' => '',
                'unit' => $texts['goods_unit'],
                'show'=>$is_upgrade_score
            ],
            [
                'title' => $texts['team_goods_unit_total'] ?: '团队商品单位',
                'value' => 0,
                'icon' => $icoUrl.'fenxiao/z-yj.png',
                'icon1' => $icoUrl.'commission_total.png',
                'type'=>-8,
                'a_link' => '',
                'link' => '',
                'unit' => $texts['goods_unit'],
                'show'=>$is_team_upgrade_score
            ],
            [
                'title' => '大市场团队',
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/gl.png',
                'icon1' => $icoUrl.'dashichang.png',
                'type'=>-9,
                'a_link' => '',
                'link' => '',
                'unit' => '人',
                'show'=>$fenxiao['is_market']
            ],
            [
                'title' => '小市场团队',
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/gl.png',
                'icon1' => $icoUrl.'xiaoshichang.png',
                'type'=>-10,
                'a_link' => '',
                'link' => '',
                'unit' => '人',
                'show'=>$fenxiao['is_market']
            ],
            [
                'title' => $set['texts']['score'].$texts['cumulative_fanhuan'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/fh.png',
                'icon1' => $icoUrl.'fenxiao/style1/fanhuanyue.png',
                'type'=>-11,
                'a_link'=> '/return/log',
                'link' => '/plugin/return/list?type=2',
                'unit' => $set['texts']['score_unit'],
                'show'=>$set['return']['status']==1&&$set['return']['currency']==2?1:0
            ],
            [
                'title' => $set['texts']['balance'].$texts['cumulative_fanhuan'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/fh.png',
                'icon1' => $icoUrl.'fenxiao/style1/fanhuanyue.png',
                'type'=>-12,
                'a_link'=> '/return/log',
                'link' => '/plugin/return/list?type=1',
                'unit' => $set['texts']['balance_unit'],
                'show'=>$set['return']['status']==1&&$set['return']['currency']==1?1:0
            ],
            [
                'title' => $texts['cloud_warehouse_stock'] ?: '云仓库存',
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/yuncangkucun.png',
                'icon1' => $icoUrl.'fenxiao/style1/yuncangkucun.png',
                'type'=>-13,
                'a_link' => '',
                'link' => '',
                'unit' => ' ',
                'show'=>$set['cloud_warehouse']['status']
            ],
            [
                'title' => $texts['user_shenhe_apply'],
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/xx.png',
                'icon1' => $icoUrl.'fenxiao/xx.png',
                'type'=>-14,
                'a_link' => '',
                'link' => '/fenxiao/applyList',
                'unit' => '人',
                'show'=>0
            ],
            [
                'title' => $texts['commission1'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/z-yj.png',
                'icon1' => $icoUrl.'commission_total.png',
                'type'=>1,
                'a_link' => '/fenxiao/order?type=1',
                'link' => '/fenxiao/order?type=1',
                'unit' => $texts['yuan'],
                'show'=>1
            ],
            [
                'title' => $texts['commission2'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/z-yj.png',
                'icon1' => $icoUrl.'commission_total.png',
                'type'=>2,
                'a_link' => '/fenxiao/order?type=2',
                'link' => '/fenxiao/order?type=2',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['level']>1?1:0
            ],
            [
                'title' => $texts['jc_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/jcj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>4,
                'a_link' => '/fenxiao/order?type=4',
                'link' => '/fenxiao/order?type=4',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_jicha']
            ],
            [
                'title' => $texts['jd_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/jdj.png',
                'icon1' => $icoUrl.'jd_reward.png',
                'type'=>5,
                'a_link' => '/fenxiao/order?type=5',
                'link' => '/fenxiao/order?type=5',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_jiandan']
            ],
            [
                'title' => $texts['pj_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/pjj.png',
                'icon1' => $icoUrl.'pj_reward.png',
                'type'=>6,
                'a_link' => '/fenxiao/order?type=6',
                'link' => '/fenxiao/order?type=6',
                'unit' => $texts['yuan'],
                'show'=>$set['pingji']['status']
            ],
            [
                'title' => $texts['repurchase_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/fugoujiang.png',
                'icon1' => $icoUrl.'fenxiao/style1/fugoujiang.png',
                'type'=>17,
                'a_link' => '/fenxiao/order?type=17',
                'link' => '/fenxiao/order?type=17',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_repurchase']
            ],
            [
                'title' => $texts['repurchase_pingji_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/fgj.png',
                'icon1' => $icoUrl.'pj_reward.png',
                'type'=>16,
                'a_link' => '/fenxiao/order?type=16',
                'link' => '/fenxiao/order?type=16',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_repurchase_pingji']
            ],
            [
                'title' => $texts['ab_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/jiaquanfenhong.png',
                'icon1' => $icoUrl.'ab_reward.png',
                'type'=>7,
                'a_link' => '/fenxiao/order?type=7',
                'link' => '/fenxiao/order?type=7',
                'unit' => $texts['yuan'],
                'show'=>$set['abonus']['status']
            ],
            [
                'title' => $texts['ladderabonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/jietifenhong.png',
                'icon1' => $icoUrl.'fenxiao/style1/jietifenhong.png',
                'type'=>19,
                'a_link' => '/fenxiao/order?type=19',
                'link' => '/fenxiao/order?type=19',
                'unit' => $texts['yuan'],
                'show'=>$set['ladderabonus']['status']
            ],
            [
                'title' => $texts['cloud_warehouse_fanhuan_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/yuncangjinhuojiangli.png',
                'icon1' => $icoUrl.'fenxiao/style1/yuncangjinhuo.png',
                'type'=>20,
                'a_link' => '/fenxiao/order?type=20',
                'link' => '/fenxiao/order?type=20',
                'unit' => $texts['yuan'],
                'show'=>$set['cloud_warehouse']['status']
            ],
            [
                'title' => $texts['cloud_warehouse_chuhuo_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/yuncangchuhuojiangli.png',
                'icon1' => $icoUrl.'fenxiao/style1/yuncangchuhuo.png',
                'type'=>21,
                'a_link' => '/fenxiao/order?type=21',
                'link' => '/fenxiao/order?type=21',
                'unit' => $texts['yuan'],
                'show'=>$set['cloud_warehouse']['status']
            ],
            [
                'title' => $texts['appoint_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/zhiding.png',
                'icon1' => $icoUrl.'fenxiao/style1/zhiding.png',
                'type'=>22,
                'a_link' => '/fenxiao/order?type=22',
                'link' => '/fenxiao/order?type=22',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_appoint']
            ],
            [
                'title' => $texts['directpush_achievement_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/zhituiyeji.png',
                'icon1' => $icoUrl.'fenxiao/style1/zhituiyeji.png',
                'type'=>23,
                'a_link' => '/fenxiao/order?type=23',
                'link' => '/fenxiao/order?type=23',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_directpush_achievement']
            ],
            [
                'title' => $texts['directpush_jiandan_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/zhituijiandan.png',
                'icon1' => $icoUrl.'fenxiao/style1/zhituijiandan.png',
                'type'=>24,
                'a_link' => '/fenxiao/order?type=24',
                'link' => '/fenxiao/order?type=24',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_directpush_jiandan']
            ],
            [
                'title' => $texts['below_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/xiaerdaijiang.png',
                'icon1' => $icoUrl.'fenxiao/style1/xiaerdaijiang.png',
                'type'=>27,
                'a_link' => '/fenxiao/order?type=27',
                'link' => '/fenxiao/order?type=27',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_below']
            ],
            [
                'title' => $texts['team_building_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/tuanjianjiang.png',
                'icon1' => $icoUrl.'fenxiao/style1/tuanjianjiang.png',
                'type'=>28,
                'a_link' => '/fenxiao/order?type=28',
                'link' => '/fenxiao/order?type=28',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_team_building']
            ],
            [
                'title' => $texts['agent_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'fenxiao/style1/dailiyongjin.png',
                'type'=>11,
                'a_link' => '/fenxiao/order?type=11',
                'link' => '/fenxiao/order?type=11',
                'unit' => $texts['yuan'],
                'show'=>$set['agent']['status']
            ],
            [
                'title' => $texts['agent_develop_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'fenxiao/style1/dailiyongjin.png',
                'type'=>50,
                'a_link' => '/fenxiao/order?type=50',
                'link' => '/fenxiao/order?type=50',
                'unit' => $texts['yuan'],
                'show'=>$set['agent']['status']
            ],
            [
                'title' => $texts['sgmanagement_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/tuanduiguanli.png',
                'icon1' => $icoUrl.'fenxiao/style1/guanlijiang.png',
                'type'=>14,
                'a_link' => '/fenxiao/order?type=14',
                'link' => '/fenxiao/order?type=14',
                'unit' => $texts['yuan'],
                'show'=>$set['double_track']['status']
            ],
            [
                'title' => $texts['management_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/tuanduiguanli.png',
                'icon1' => $icoUrl.'fenxiao/style1/guanlijiang.png',
                'type'=>15,
                'a_link' => '/fenxiao/order?type=15',
                'link' => '/fenxiao/order?type=15',
                'unit' => $texts['yuan'],
                'show'=>$set['management']['status']
            ],
            [
                'title' => $texts['management_assistant_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/tuanduiguanli.png',
                'icon1' => $icoUrl.'fenxiao/style1/guanlijiang.png',
                'type'=>32,
                'a_link' => '/fenxiao/order?type=32',
                'link' => '/fenxiao/order?type=32',
                'unit' => $texts['yuan'],
                'show'=>$set['management']['status']==1&&$set['management']['is_management_assistant_reward']==1?1:0
            ],
            [
                'title' => $texts['directpush_team_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/zhituituandui.png',
                'icon1' => $icoUrl.'fenxiao/style1/zhituituandui.png',
                'type'=>29,
                'a_link' => '/fenxiao/order?type=29',
                'link' => '/fenxiao/order?type=29',
                'unit' => $texts['yuan'],
                'show'=>$set['directpush_team']['status']
            ],
            [
                'title' => $texts['sabonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/gufenjiaquanfenhong.png',
                'icon1' => $icoUrl.'fenxiao/style1/gufenjiaquanfenhong.png',
                'type'=>30,
                'a_link' => '/fenxiao/order?type=30',
                'link' => '/fenxiao/order?type=30',
                'unit' => $texts['yuan'],
                'show'=>$set['sabonus']['status']
            ],
            [
                'title' => $texts['sabonus_part'],
                'value' => '0',
                'icon' => $icoUrl.'fenxiao/gufenjiaquanfenhong.png',
                'icon1' => $icoUrl.'fenxiao/style1/gufenjiaquanfenhong.png',
                'type'=>-4,
                'a_link' => '',
                'link' => '',
                'unit' => '',
                'show'=>$set['sabonus']['status']
            ],
            [
                'title' => $texts['repurchase_currency'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/fugoujin.png',
                'icon1' => $icoUrl.'fenxiao/style1/fugoujin.png',
                'type'=>-6,
                'a_link' => '',
                'link' => '',
                'unit' => $texts['yuan'],
                'show'=>$fenxiao['is_repurchase_gold']
            ],
            [
                'title' => $texts['contribute_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/gl.png',
                'icon1' => $icoUrl.'contribute_reward.png',
                'type'=>12,
                'a_link' => '/fenxiao/order?type=12',
                'link' => '/fenxiao/order?type=12',
                'unit' => $texts['yuan'],
                'show'=>$set['abonus']['status']==1&&$set['abonus']['abonus_rule']==3&&$set['abonus']['abonus']['contribute_status']==1?1:0
            ],
            [
                'title' => $texts['chaoyue_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>31,
                'a_link' => '/fenxiao/order?type=31',
                'link' => '/fenxiao/order?type=31',
                'unit' => $texts['yuan'],
                'show'=>$set['chaoyue']['status']
            ],
            [
                'title' => $texts['ladderpingji_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>33,
                'a_link' => '/fenxiao/order?type=33',
                'link' => '/fenxiao/order?type=33',
                'unit' => $texts['yuan'],
                'show'=>$set['ladderpingji']['status']
            ],
            [
                'title' => $texts['crazy_abonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>34,
                'a_link' => '/fenxiao/order?type=34',
                'link' => '/fenxiao/order?type=34',
                'unit' => $texts['yuan'],
                'show'=>$set['crazy']['status']
            ],
            [
                'title' => $texts['npingji_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>35,
                'a_link' => '/fenxiao/order?type=35',
                'link' => '/fenxiao/order?type=35',
                'unit' => $texts['yuan'],
                'show'=>$set['npingji']['status']
            ],
            [
                'title' => $texts['achievement_subsidy_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>36,
                'a_link' => '/fenxiao/order?type=36',
                'link' => '/fenxiao/order?type=36',
                'unit' => $texts['yuan'],
                'show'=>$set['agent']['achievement_subsidy']['status']
            ],
            [
                'title' => $texts['tixian_abonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>37,
                'a_link' => '/fenxiao/order?type=37',
                'link' => '/fenxiao/order?type=37',
                'unit' => $texts['yuan'],
                'show'=>$set['txabonus']['status']
            ],
            [
                'title' => $texts['paihangbang_abonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>38,
                'a_link' => '/fenxiao/order?type=38',
                'link' => '/fenxiao/order?type=38',
                'unit' => $texts['yuan'],
                'show'=>$set['paihangbang']['status']
            ],
            [
                'title' => $texts['super_maihuo_abonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>39,
                'a_link' => '/fenxiao/order?type=39',
                'link' => '/fenxiao/order?type=39',
                'unit' => $texts['yuan'],
                'show'=>$set['super_maihuo']['status']
            ],
            [
                'title' => $texts['ladderabonus_pingji_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>40,
                'a_link' => '/fenxiao/order?type=40',
                'link' => '/fenxiao/order?type=40',
                'unit' => $texts['yuan'],
                'show'=>$set['ladderabonus']['status']==1&&$set['ladderabonus']['is_ladder_abonus_pingji']==1?1:0
            ],
            [
                'title' => $texts['super_maihuo_sup_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>41,
                'a_link' => '/fenxiao/order?type=41',
                'link' => '/fenxiao/order?type=41',
                'unit' => $texts['yuan'],
                'show'=>$set['super_maihuo']['status']
            ],
            [
                'title' => $texts['laddermanage_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>42,
                'a_link' => '/fenxiao/order?type=42',
                'link' => '/fenxiao/order?type=42',
                'unit' => $texts['yuan'],
                'show'=>$set['laddermanage']['status']
            ],
            [
                'title' => $texts['laddermanage_assistant_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>43,
                'a_link' => '/fenxiao/order?type=43',
                'link' => '/fenxiao/order?type=43',
                'unit' => $texts['yuan'],
                'show'=>($set['laddermanage']['status']==1&&$set['laddermanage']['is_manage_assistant_reward']==1)?1:0
            ],
            [
                'title' => $texts['below_welfare_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>44,
                'a_link' => '/fenxiao/order?type=44',
                'link' => '/fenxiao/order?type=44',
                'unit' => $texts['yuan'],
                'show'=>$set['below_welfare']['status']
            ],
            [
                'title' => $texts['saward_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>45,
                'a_link' => '/fenxiao/order?type=45',
                'link' => '/fenxiao/order?type=45',
                'unit' => $texts['yuan'],
                'show'=>$set['saward']['status']
            ],
            [
                'title' => $texts['queue_award'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>51,
                'a_link' => '/fenxiao/order?type=51',
                'link' => '/fenxiao/order?type=51',
                'unit' => $texts['yuan'],
                'show'=>$set['queue_award']['status']
            ],
            [
                'title' => $texts['jiandan_recommend_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>52,
                'a_link' => '/fenxiao/order?type=52',
                'link' => '/fenxiao/order?type=52',
                'unit' => $texts['yuan'],
                'show'=>$set['jiandan_recommend']['status']
            ],
            [
                'title' => $texts['jd_pingji_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>53,
                'a_link' => '/fenxiao/order?type=53',
                'link' => '/fenxiao/order?type=53',
                'unit' => $texts['yuan'],
                'show'=>$set['fenxiao']['is_jiandan_pingji']==1&&$set['fenxiao']['is_jiandan']==1?1:0
            ],
            [
                'title' => $texts['aabonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>54,
                'a_link' => '/fenxiao/order?type=54',
                'link' => '/fenxiao/order?type=54',
                'unit' => $texts['yuan'],
                'show'=>$set['aabonus']['status']
            ],
            [
                'title' => $texts['apabonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>55,
                'a_link' => '/fenxiao/order?type=55',
                'link' => '/fenxiao/order?type=55',
                'unit' => $texts['yuan'],
                'show'=>$set['apabonus']['status']
            ],
            [
                'title' => $texts['manabonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>56,
                'a_link' => '/fenxiao/order?type=56',
                'link' => '/fenxiao/order?type=56',
                'unit' => $texts['yuan'],
                'show'=>$set['manabonus']['status']
            ],
            [
                'title' => $texts['salequota_chuhuo_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>57,
                'a_link' => '/fenxiao/order?type=57',
                'link' => '/fenxiao/order?type=57',
                'unit' => $texts['yuan'],
                'show'=>$set['salequota']['status']
            ] ,
            [
                'title' => $texts['manual_abonus_reward'],
                'value' => '0.00',
                'icon' => $icoUrl.'fenxiao/dlyj.png',
                'icon1' => $icoUrl.'jc_reward.png',
                'type'=>58,
                'a_link' => '/fenxiao/order?type=58',
                'link' => '/fenxiao/order?type=58',
                'unit' => $texts['yuan'],
                'show'=>$set['capitalpool']['status']
            ]
        ];

        return $list;
    }

    public static function getCommissionStatistics($user_id,$alldown=[]){
        global $_W;
        $base = $_W['base'];

        $config = $base['fenxiao'];
        
        if(is_array($user_id)){
            $user = $user_id;
        }
        else{
            $user = User::getUser($user_id);
        }
        
        $commission_total = round($user['commission_total'],2);
        $commission_ok = round($user['commission_ok'],2);
        $commission_today = 0;
        $commission_wait = 0;
        $commission1 = 0;
        $commission2 = 0;
        $commission3 = 0;
        $totay_team_user = 0;
        $month_team_user = 0;
        $team_user = 0;
        $commission_order = 0;
        $withdrawal_num = 0;
        $level1_team_user = 0;
        $dashichang = 0;
        $xiaoshichang = 0;
        $achievement_total = 0;
        $achievement_month = 0;
        $achievement_today = 0;
        $jd_reward = 0;
        $ab_reward = 0;
        $pj_reward = 0;
        $jc_reward = 0;
        $agent_reward = 0;
        $sgmanagement_reward = 0;
        $management_reward = 0;
        $repurchase_pingji_reward = 0;
        $repurchase_reward = 0;
        $abonus_level = "";
        $ladderabonus_reward = 0;
        $appoint_reward = 0;
        $directpush_achievement_reward = 0;
        $directpush_jiandan_reward = 0;
        $store_reward = 0;
        $dealer_reward = 0;
        $below_reward = 0;
        $team_building_reward = 0;
        $directpush_team_reward = 0;
        $sabonus_reward = 0;
        $chaoyue_reward = 0;
        $management_assistant_reward = 0;
        $management_pingji_reward = 0;
        $ladderpingji_reward = 0;
        $crazy_abonus_reward = 0;
        $npingji_reward = 0;
        $achievement_subsidy_reward = 0;
        $tixian_abonus_reward = 0;
        $paihangbang_abonus_reward = 0;
        $super_maihuo_abonus_reward = 0;
        $ladderabonus_pingji_reward = 0;
        $super_maihuo_sup_reward = 0;
        $laddermanage_reward = 0;
        $laddermanage_assistant_reward = 0;
        $below_welfare_reward = 0;
        $saward_reward = 0;
        $merchant_sup_commission = 0;
        $cloud_warehouse_capital = 0;
        $yabonus_reward = 0;
        $agent_develop_reward = 0;
        $queue_award = 0;
        $jiandan_recommend_reward = 0;
        $jd_pingji_reward = 0;
        $aabonus_reward = 0;

        $cloud_warehouse_fanhuan_reward = 0;
        $cloud_warehouse_chuhuo_reward = 0;
        
        $commission_month = 0;
        $commission_smonth = 0;
        $achievement_smonth = 0;
        $smonth_team_user = 0;
        $sabonus_part = 0;
        $fenxiao_datas = [];
        
        $user_id = $user['id'];
        
        if(!empty($user)){
            
            $today_start_time = strtotime(date("Y-m-d 00:00:00"));
            $month_start_time = strtotime(date("Y-m-01 00:00:00"));
            $smonth_start_time = strtotime(date("Y-m-01 00:00:00")." -1 month");
            
            $commission_today = 0;
            $commission_month = 0;
            $commission_smonth = 0;
            $commission_order = 0;
            $commission_wait = 0;
            $commission_total = 0;
            $RewardType = self::getRewardTypeList();
            $reward_types = [];
            $sum_sql = "";
            foreach ($RewardType as $val){
                if($val['type'] > 0 && $val['show'] == 1){
                    $sum_sql .= ",
                        SUM(CASE WHEN type = {$val['type']} THEN money ELSE 0 END) AS type_{$val['type']}";
                }
            }
            $fenxiao_orders = Db::name("bbfx_fenxiao_order")
                ->where([
                    'uniacid'    => UNIACID,
                    'user_id'    => $user_id,
                    'status'     => 1,
                    'money_type' => 3
                ])
                ->field("
                    COUNT(*) AS commission_order,
                    SUM(money) AS commission_total,
                    SUM(CASE WHEN DATE(FROM_UNIXTIME(createtime)) = CURDATE() THEN money ELSE 0 END) AS commission_today,
                    SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(createtime),'%Y%m') = DATE_FORMAT(NOW(),'%Y%m') THEN money ELSE 0 END) AS commission_month,
                    SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(createtime),'%Y%m') = DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 1 MONTH),'%Y%m') THEN money ELSE 0 END) AS commission_smonth,
                    SUM(CASE WHEN is_daozhang = 0 THEN money ELSE 0 END) AS commission_wait
                    {$sum_sql}
                ")
                ->find();
            
            $commission_today = $fenxiao_orders['commission_today'];
            $commission_month = $fenxiao_orders['commission_month'];
            $commission_smonth = $fenxiao_orders['commission_smonth'];
            $commission_total = $fenxiao_orders['commission_total'];
            $commission_wait = $fenxiao_orders['commission_wait'];
            $commission_order = $fenxiao_orders['commission_order'];
            foreach ($RewardType as $val){
                if($val['type'] > 0 && $val['show'] == 1){
                    $fenxiao_datas[$val['type']] = round($fenxiao_orders['type_'.$val['type']],2);
                }
            }
            $fenxiao_datas[-1] = $commission_total;

            // $commission_today = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>1,'money_type'=>3,'createtime'=>['>',$today_start_time]])->sum("money");
            $commission_today = round($commission_today,2);
            
            // $commission_month = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>1,'money_type'=>3,'createtime'=>['>',$month_start_time]])->sum("money");
            $commission_month = round($commission_month,2);
            
            // $commission_smonth = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>1,'money_type'=>3,'createtime'=>['between',[$smonth_start_time,$month_start_time]]])->sum("money");
            $commission_smonth = round($commission_smonth,2);
            
            // $commission_total = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>1,'money_type'=>3])->sum("money");
            $commission_total = round($commission_total,2);
            
            // $commission_wait = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'status'=>1,'is_daozhang'=>0,'money_type'=>3])->sum("money");
            $commission_wait = round($commission_wait,2);

            if(empty($alldown)){
                $alldown = FenxiaoUser::getAllDown($user_id);
            }
            $down_users = $alldown['users'];
            $down_user_ids = [];
            if(!empty($down_users)){
                
                foreach ($down_users as $key => $val){
                    if($val['createtime'] >= $today_start_time){
                        $totay_team_user++;
                    }
                    if($val['createtime'] >= $month_start_time){
                        $month_team_user++;
                    }
                    if($val['createtime'] >= $smonth_start_time && $val['createtime'] <= $month_start_time){
                        $smonth_team_user++;
                    }
                }
                
                $team_user = count($down_users);
                
                $down_user_ids = $alldown['ids'];
                
            }
            
            
            if($config['selfbuy_achievement'] == 1){
                $down_user_ids[] = $user['id'];
            }
            // $achievement_total = Order::getAchievement(['o.user_id'=>['in',$down_user_ids]],[],$user_id);
            // $achievement_month = Order::getAchievement(['o.user_id'=>['in',$down_user_ids],'o.createtime'=>['>=',$month_start_time]],[],$user_id);
            // $achievement_smonth = Order::getAchievement(['o.user_id'=>['in',$down_user_ids],'o.createtime'=>['between',[$smonth_start_time,$month_start_time]]],[],$user_id);
            // $achievement_today = Order::getAchievement(['o.user_id'=>['in',$down_user_ids],'o.createtime'=>['>=',$today_start_time]],[],$user_id);
            
            $orderWhere = ['o.uniacid'=>UNIACID,'o.is_pay'=>1,'o.user_id'=>['in',$down_user_ids],'o.refund_status'=>['in',[-1,2]]];
            $order_achievement = Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")
            ->where($orderWhere)
            // ->whereIn('o.user_id',function($query) use($user_id,$config){
            //     $like_data = "%-".$user_id."-%";
            //     if($config['selfbuy_achievement'] == 1){
            //         $like_data = "%-".$user_id."%";
            //     }
            //     $query->name('bbfx_user')->where(['sup_path' => ['like',$like_data]])->field('id');
            // })
            ->field("
                SUM(og.upgrade_score) AS team_upgrade_score,
                SUM(og.price) AS achievement_total,
                SUM(CASE WHEN DATE(FROM_UNIXTIME(o.createtime)) = CURDATE() THEN og.price ELSE 0 END) AS achievement_today,
                SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(o.createtime),'%Y%m') = DATE_FORMAT(NOW(),'%Y%m') THEN og.price ELSE 0 END) AS achievement_month,
                SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(o.createtime),'%Y%m') = DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 1 MONTH),'%Y%m') THEN og.price ELSE 0 END) AS achievement_smonth
            ")
            ->find();
            // echo "<pre>";
            // print_r($order_achievement);die;
            $achievement_total = $order_achievement['achievement_total'];
            $achievement_today = $order_achievement['achievement_today'];
            $achievement_month = $order_achievement['achievement_month'];
            $achievement_smonth = $order_achievement['achievement_smonth'];
            $fenxiao_datas[-8] = $order_achievement['team_upgrade_score'] + $user['team_upgrade_score'];


            $card_achievement_where = ['o.uniacid'=>UNIACID,'o.user_id'=>['in',$down_user_ids],'o.status'=>1];
            // $card_achievement_total = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($card_achievement_where)->sum("o.price");        
            // $card_achievement_month = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($card_achievement_where)->where(['o.createtime'=>['>=',$month_start_time]])->sum("o.price");
            // $card_achievement_smonth = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($card_achievement_where)->where(['o.createtime'=>['between',[$smonth_start_time,$month_start_time]]])->sum("o.price");
            // $card_achievement_today = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($card_achievement_where)->where(['o.createtime'=>['>=',$today_start_time]])->sum("o.price");
            
            $card_achievement = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")
            ->where($card_achievement_where)
            // ->whereIn('o.user_id',function($query) use($user_id,$config){
            //     $like_data = "%-".$user_id."-%";
            //     if($config['selfbuy_achievement'] == 1){
            //         $like_data = "%-".$user_id."%";
            //     }
            //     $query->name('bbfx_user')->where(['sup_path' => ['like',$like_data]])->field('id');
            // })
            ->field("
                SUM(o.price) AS total,
                SUM(CASE WHEN DATE(FROM_UNIXTIME(o.createtime)) = CURDATE() THEN o.price ELSE 0 END) AS today,
                SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(o.createtime),'%Y%m') = DATE_FORMAT(NOW(),'%Y%m') THEN o.price ELSE 0 END) AS month,
                SUM(CASE WHEN DATE_FORMAT(FROM_UNIXTIME(o.createtime),'%Y%m') = DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 1 MONTH),'%Y%m') THEN o.price ELSE 0 END) AS smonth
            ")
            ->find();
            $card_achievement_total = $order_achievement['total'];
            $card_achievement_month = $order_achievement['month'];
            $card_achievement_smonth = $order_achievement['smonth'];
            $card_achievement_today = $order_achievement['today'];


            $achievement_total = floatval($achievement_total) + floatval($card_achievement_total);
            $achievement_month = floatval($achievement_month) + floatval($card_achievement_month);
            $achievement_today = floatval($achievement_today) + floatval($card_achievement_today);
            $achievement_smonth = floatval($achievement_smonth) + floatval($card_achievement_smonth);

            // $commission_order = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$user_id])->count();
            $withdrawal_num = Db::name("bbfx_withdrawal_log")->where(['uniacid'=>UNIACID,'user_id'=>$user_id,'withdrawal_type'=>2])->count();
            $fenxiao_datas[-3] = $withdrawal_num;
            
            if($config['abonus_rule'] == 2){
                $rule = Db::name("bbfx_fenxiao_abonus_item")->alias("a")->join("bbfx_fenxiao_abonus_rule b","a.rule_id = b.id")->where(['a.uniacid'=>UNIACID,'a.user_id'=>$user_id,'a.status'=>0])->field(["b.*"])->group("a.rule_id")->order("b.single_purchase_money")->find();
                if(!empty($rule)){
                    $abonus_level = $rule['name'];
                }
            }
            
        }
        
        // 区域代理
        $agent = $config['agent'];
        $agent_level = 0;
        $agent_region = "";
        $agent_regions = [];
        if($agent['status'] == 1 && $agent['level'] >= 1){
            $agent_level = intval($user['agent_level']);
            if($agent_level >= 1 && !empty($user['agent_province'])){
                $agent_region .= $user['agent_province'];
                if($agent_level >= 2){
                    $agent_region .= "-".$user['agent_city'];
                }
                if($agent_level >= 3){
                    $agent_region .= "-".$user['agent_area'];
                }
                if($agent_level >= 4){
                    $agent_region .= "-".$user['agent_street'];
                }
            }
            
            $agent_log = Db::name("bbfx_agent_log")->where(['uniacid'=>UNIACID,'user_id'=>$user['id']])->select();
            
            foreach ($agent_log as $key => $val){
                if($agent_level >= 1 && !empty($val['province'])){
                    $region = "";
                    $region .= $val['province'];
                    if($agent_level >= 2){
                        $region .= "-".$val['city'];
                    }
                    if($agent_level >= 3){
                        $region .= "-".$val['area'];
                    }
                    if($agent_level >= 4){
                        $region .= "-".$val['street'];
                    }
                    $agent_regions[] = $region;
                }
            }
            
        }
        
        $result = array(
            "commission_ok"=>round($commission_ok,2),
            "commission_total"=>round($commission_total,2),
            "commission_today"=>round($commission_today,2),
            "commission_month"=>round($commission_month,2),
            "achievement_total"=>round($achievement_total,2),
            "achievement_today"=>round($achievement_today,2),
            "achievement_month"=>round($achievement_month,2),
            "commission_wait"=>round($commission_wait,2),
            "totay_team_user"=>$totay_team_user,
            "month_team_user"=>$month_team_user,
            "team_user"=>$team_user,
            "commission_order"=>$commission_order,
            "withdrawal_num"=>$withdrawal_num,
            "level1_team_user"=>$level1_team_user,
            "dashichang"=>$dashichang,
            "xiaoshichang"=>$xiaoshichang,
            "ab_reward"=>$ab_reward,
            "jd_reward"=>$jd_reward,
            "jc_reward"=>$jc_reward,
            "pj_reward"=>$pj_reward,
            "sgmanagement_reward"=>$sgmanagement_reward,
            "management_reward"=>$management_reward,
            "repurchase_pingji_reward"=>$repurchase_pingji_reward,
            "repurchase_reward"=>$repurchase_reward,
            "agent_reward"=>$agent_reward,
            "abonus_level"=>$abonus_level,
            "agent_level"=>$agent_level,
            "agent_region"=>$agent_region,
            "agent_regions"=>$agent_regions,
            "ladderabonus_reward"=>$ladderabonus_reward,
            "cloud_warehouse_fanhuan_reward"=>$cloud_warehouse_fanhuan_reward,
            "cloud_warehouse_chuhuo_reward"=>$cloud_warehouse_chuhuo_reward,
            "appoint_reward"=>$appoint_reward,
            "directpush_achievement_reward"=>$directpush_achievement_reward,
            "directpush_jiandan_reward"=>$directpush_jiandan_reward,
            "store_reward"=>$store_reward,
            "dealer_reward"=>$dealer_reward,
            "below_reward"=>$below_reward,
            "team_building_reward"=>$team_building_reward,
            "directpush_team_reward"=>$directpush_team_reward,
            "commission1"=>$commission1,
            "commission2"=>$commission2,
            "commission3"=>$commission3,
            "sabonus_reward"=>$sabonus_reward,
            "chaoyue_reward"=>$chaoyue_reward,
            "management_assistant_reward"=>$management_assistant_reward,
            "management_pingji_reward"=>$management_pingji_reward,
            "commission_smonth"=>round($commission_smonth,2),
            "achievement_smonth"=>round($achievement_smonth,2),
            "smonth_team_user"=>$smonth_team_user,
            "ladderpingji_reward"=>$ladderpingji_reward,
            "crazy_abonus_reward"=>$crazy_abonus_reward,
            "npingji_reward"=>$npingji_reward,
            "achievement_subsidy_reward"=>$achievement_subsidy_reward,
            "tixian_abonus_reward"=>$tixian_abonus_reward,
            "paihangbang_abonus_reward"=>$paihangbang_abonus_reward,
            "ladderabonus_pingji_reward"=>$ladderabonus_pingji_reward,
            "super_maihuo_abonus_reward"=>$super_maihuo_abonus_reward,
            "super_maihuo_sup_reward"=>$super_maihuo_sup_reward,
            "laddermanage_reward"=>$laddermanage_reward,
            "laddermanage_assistant_reward"=>$laddermanage_assistant_reward,
            "below_welfare_reward"=>$below_welfare_reward,
            "saward_reward"=>$saward_reward,
            "merchant_sup_commission"=>$merchant_sup_commission,
            "cloud_warehouse_capital"=>$cloud_warehouse_capital,
            "yabonus_reward"=>$yabonus_reward,
            "agent_develop_reward"=>$agent_develop_reward,
            "sabonus_part"=>$sabonus_part,
            "queue_award"=>$queue_award,
            "jiandan_recommend_reward"=>$jiandan_recommend_reward,
            "jd_pingji_reward"=>$jd_pingji_reward,
            "aabonus_reward"=>$aabonus_reward,
            'fenxiao_datas'=>$fenxiao_datas
        );
        
        return $result;
    }

    public static function getRewards(){
        global $_W;
        $set = $_W['base'];
        $fenxiao = $_W['base']['fenxiao'];
        $texts = $fenxiao['texts'];

        $list = [
            [
                'title' => $texts['commission1'],
                'type'=>1,
                'show'=>1
            ],
            [
                'title' => $texts['commission2'],
                'type'=>2,
                'show'=>$fenxiao['level']>1?1:0
            ],
            [
                'title' => $texts['jc_reward'],
                'type'=>4,
                'show'=>$fenxiao['is_jicha']
            ],
            [
                'title' => $texts['jd_reward'],
                'type'=>5,
                'show'=>$fenxiao['is_jiandan']
            ],
            [
                'title' => $texts['pj_reward'],
                'type'=>6,
                'show'=>$set['pingji']['status']
            ],
            [
                'title' => $texts['ab_reward'],
                'type'=>7,
                'show'=>$set['abonus']['status']
            ],
            [
                'title' => $texts['agent_reward'],
                'type'=>11,
                'show'=>$set['agent']['status']
            ],
            [
                'title' => $texts['contribute_reward'],
                'type'=>12,
                'show'=>$set['abonus']['status']==1&&$set['abonus']['abonus_rule']==3&&$set['abonus']['abonus']['contribute_status']==1?1:0
            ],
            [
                'title' => $texts['sgmanagement_reward'],
                'type'=>14,
                'show'=>$set['double_track']['status']
            ],
            [
                'title' => $texts['management_reward'],
                'type'=>15,
                'show'=>$set['management']['status']
            ],
            [
                'title' => $texts['repurchase_pingji_reward'],
                'type'=>16,
                'show'=>$fenxiao['is_repurchase_pingji']
            ],
            [
                'title' => $texts['repurchase_reward'],
                'type'=>17,
                'show'=>$fenxiao['is_repurchase']
            ],
            [
                'title' => $texts['ladderabonus_reward'],
                'type'=>19,
                'show'=>$set['ladderabonus']['status']
            ],
            [
                'title' => $texts['cloud_warehouse_fanhuan_reward'],
                'type'=>20,
                'show'=>$set['cloud_warehouse']['status']
            ],
            [
                'title' => $texts['cloud_warehouse_chuhuo_reward'],
                'type'=>21,
                'show'=>$set['cloud_warehouse']['status']
            ],
            [
                'title' => $texts['directpush_jiandan_reward'],
                'type'=>24,
                'show'=>$fenxiao['is_directpush_jiandan']
            ],
            [
                'title' => $texts['below_reward'],
                'type'=>27,
                'show'=>$fenxiao['is_below']
            ],
            [
                'title' => $texts['team_building_reward'],
                'type'=>28,
                'show'=>$fenxiao['is_team_building']
            ],
            [
                'title' => $texts['chaoyue_reward'],
                'type'=>31,
                'show'=>$set['chaoyue']['status']
            ],
            [
                'title' => $texts['management_assistant_reward'],
                'type'=>32,
                'show'=>$set['management']['status']==1&&$set['management']['is_management_assistant_reward']==1?1:0
            ],
            [
                'title' => $texts['ladderpingji_reward'],
                'type'=>33,
                'show'=>$set['ladderpingji']['status']
            ],
            [
                'title' => $texts['crazy_abonus_reward'],
                'type'=>34,
                'show'=>$set['crazy']['status']
            ],
            [
                'title' => $texts['npingji_reward'],
                'type'=>35,
                'show'=>$set['npingji']['status']
            ],
            [
                'title' => $texts['ladderabonus_pingji_reward'],
                'type'=>40,
                'show'=>$set['ladderabonus']['status']==1&&$set['ladderabonus']['is_ladder_abonus_pingji']==1?1:0
            ],
            [
                'title' => $texts['below_welfare_reward'],
                'type'=>44,
                'show'=>$set['below_welfare']['status']
            ],
            [
                'title' => $texts['agent_develop_reward'],
                'type'=>50,
                'show'=>$set['agent']['status']
            ],
            [
                'title' => $texts['queue_award'],
                'type'=>51,
                'show'=>$set['queue_award']['status']
            ],
            [
                'title' => $texts['jiandan_recommend_reward'],
                'type'=>52,
                'show'=>$set['jiandan_recommend']['status']
            ],
            [
                'title' => $texts['salequota_chuhuo_reward'],
                'type'=>57,
                'show'=>$set['salequota']['status']
            ]
        ];
        return $list;
    }
}