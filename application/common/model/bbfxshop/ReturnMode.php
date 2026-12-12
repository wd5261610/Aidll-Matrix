<?php
// decompiled from ReturnMode.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\Signin;use app\common\model\bbfxshop\Order;
class ReturnMode extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Fd1tII8);
        $Fd1tII8=$_W['base'];
        $AA_AA_=$Fd1tII8;
        if (empty($AA_AA_)) {
            unset($Fd1tII8);
            $Fd1tII8=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_AA_=$Fd1tII8;
        }
        if (!in_array('return',(array)$AA_AA_['pay_plugin'])) {
            $Fd1zAI8=array();
            return $Fd1zAI8;
        }
        unset($Fd1tII8);
        $Fd1tII8=$AA_AA_;
        $AA_AA_['return']['base']=$Fd1tII8;
        return ($AA_AA_['return'] ?? null);
}public static function settlement($AAAAAA)
{
        $__xend_args=array($AAAAAA)+func_get_args();
        $AAAAAA=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA_AAA=$Fd1tII8;
        $Fd1I8=$AA_AAA['status']==1;
        if ($Fd1I8) {
            $Fd1zAvPvPvPI8=array();
            $Fd1zAvPvPvPI8[]=1;
            $Fd1zAvPvPvPI8[]=2;
            $Fd1zAvPvPvPI8[]=3;
            $Fd1zAvPvPI9=array();
            $Fd1zAvPvPI9[]='in';
            $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA["uniacid"]=UNIACID;
            $Fd1zAvPIA["status"]=$Fd1zAvPvPI9;
            $Fd1zAvPIA["id"]=$AAAAAA;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_order")->where($Fd1zAvPIA)->find();
            $AAA___=$Fd1tII8;
            $Fd1I8=!empty($AAA___);
            if(!($Fd1I8))goto L6301;
            $Fd1I8=$AA_AAA['return_type']==1;
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8[]=1;
                $Fd1zAvPI8[]=2;
                $Fd1zAvPI8[]=3;
                $Fd1I8=!in_array($AAA___['status'],$Fd1zAvPI8);
                if(!($Fd1I8))goto L2734;
                return false;
                goto L2734;
            }
            $Fd1I8=$AAA___['status']!=3;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$AAA___['status']>0;
                $Fd1IA=(bool)$Fd1I9;
            }
            if ($Fd1IA) {
                return false;
            }
            L2734:
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($AAA___['user_id']);
            $AAA__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=FenxiaoLevel::getLevels(1);
            $AAA_A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8["uniacid"]=UNIACID;
            $Fd1zAvPI8["order_id"]=$AAA___['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_order_goods")->where($Fd1zAvPI8)->select();
            $AAA_AA=$Fd1tII8;
            $Fd1I8=$AA_AAA['type']==1;
            $Fd1IA=(bool)$Fd1I8;
            if (!$Fd1IA) {
                $Fd1I9=$AA_AAA['type']==2;
                $Fd1IA=(bool)$Fd1I9;
            }
            $Fd1IC=(bool)$Fd1IA;
            if (!$Fd1IC) {
                $Fd1IB=$AA_AAA['type']==5;
                $Fd1IC=(bool)$Fd1IB;
            }
            if ($Fd1IC) {
                $Fd1I8=$AA_AAA['return_rule']==2;
                if ($Fd1I8) {
                    self::setReturnOrder($AAA__A,$AAA___);
                    goto L5207;
                }
                $Fd1I8=$AA_AAA['return_rule']==1;
                if(!($Fd1I8))goto L5207;
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($AAA_AA as $AAAA__=>$AAAA_A){$Fd1Ec1[$AAAA__]=$AAAA_A;};
                $Fd11i=0;
                L4045:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L5207;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $AAAA__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AAAA__[$Fd11i];
                $AAAA__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$AAAA__];
                $AAAA_A=$Fd1tII8;
                self::setReturnGoods($AAA__A,$AAAA_A);
                $Fd11i=$Fd11i+1;
                goto L4045;
            }
            $Fd1I8=$AA_AAA['type']==4;
            if ($Fd1I8) {
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($AAA_AA as $AAAA__=>$AAAA_A){$Fd1Ec1[$AAAA__]=$AAAA_A;};
                $Fd11i=0;
                L4748:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L5207;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $AAAA__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AAAA__[$Fd11i];
                $AAAA__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$AAAA__];
                $AAAA_A=$Fd1tII8;
                self::setReturnGoods($AAA__A,$AAAA_A);
                $Fd11i=$Fd11i+1;
                goto L4748;
            }
            L5207:
            $Fd1I8=$AAA__A['sup_uid']>0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$AA_AAA['type']!=5;
                $Fd1IA=(bool)$Fd1I9;
            }
            if(!($Fd1IA))goto L6301;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AAA_AA as $AAAA__=>$AAAA_A){$Fd1Ec1[$AAAA__]=$AAAA_A;};
            $Fd11i=0;
            L5610:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L6301;
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AAAA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AAAA__[$Fd11i];
            $AAAA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AAAA__];
            $AAAA_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=self::zhituiJiasuAccelerate(1,$AAA__A['sup_uid'],$AAAA_A);
            $AAAAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=self::zhituiJiasuAccelerate(2,$AAA__A['sup_uid'],$AAAA_A);
            $AAAAA_=$Fd1tII8;
            $Fd11i=$Fd11i+1;
            goto L5610;
        }
        L6301:
        return;
}public static function autoTixian($A___AAA)
{
        $__xend_args=array($A___AAA)+func_get_args();
        $A___AAA=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A______=$Fd1tII8;
        $Fd1I8=$A______['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        if (!$Fd1IA) {
            $Fd1I9=$A______['auto_tixian']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启功能');
        }
        $Fd1I8=$A___AAA['type']!=1;
        if ($Fd1I8) {
            return __json(0,'不是余额返还');
        }
        $Fd1I8=$A___AAA['money']<=0;
        if ($Fd1I8) {
            return __json(0,'金额不能为0');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($A___AAA['user_id']);
        $A_____A=$Fd1tII8;
        $Fd1U=empty($A_____A);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        $Fd1I8=date('YmdHis') . random(8,true);
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $A____A_=$Fd1tII9;
        $Fd1zAI8=array();
        $Fd1zAI8['uniacid']=UNIACID;
        $Fd1zAI8['user_id']=$A_____A['id'];
        $Fd1zAI8['withdrawal_no']=$A____A_;
        $Fd1zAI8['money']=$A___AAA['money'];
        $Fd1zAI8['realmoney']=$A___AAA['money'];
        $Fd1zAI8['service_charge']=0;
        $Fd1zAI8['type']=2;
        $Fd1zAI8['withdrawal_type']=1;
        $Fd1zAI8['status']=0;
        $Fd1zAI8['is_auto_dakuan']=1;
        $Fd1zAI8['createtime']=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A____AA=$Fd1tII8;
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[102]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[102]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[102]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[102]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[102]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[102]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=102;
        $GLOBALS["Ox9250"]="Fd1Tex2w";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_withdrawal_log")->insertGetId($A____AA);
        $A___A__=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=$A___A__;
        $A____AA['id']=$Fd1tII8;
        $Fd1vPI8=0-$A___AAA['money'];
        unset($Fd1tII9);
        $Fd1tII9=User::setUserMoney($A_____A['id'],$Fd1vPI8,1,5,"余额提现",$A____AA);
        $A___A_A=$Fd1tII9;
        $Fd1U=empty($A___A_A);
        if ($Fd1U) {
            $Fd1I8=new \Exception("余额不足，提现失败");
            $Fd1Tex2w=$Fd1I8;
            goto L10462;
        }
        Db::commit();
        goto L11088;
        L10462:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[102];
        $GLOBALS["Ox9250"]=$Ox9591[102];
        $GLOBALS["Ox9658"]=$Ox3350[102];
        $Fd1I8=$Fd1Tex2w instanceof \Exception;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Tex2w;
            $A___AA_=$Fd1tII8;
            unset($Fd1Tex2w);
            Db::rollback();
            $Fd1Rtx2w=__json(0,$A___AA_->getMessage());
            $Fd1Rtx2wx=1;
        }
        L11088:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[102];
        $GLOBALS["Ox9250"]=$Ox9591[102];
        $GLOBALS["Ox9658"]=$Ox3350[102];
        $Fd1U=isset($Fd1Rtx2wx);
        if ($Fd1U) {
            return $Fd1Rtx2w;
        }
        $Fd1U=isset($Fd1Trx2w);
        if ($Fd1U) {
            throw $Fd1Trx2w;
        }
        $Fd1U=isset($Fd1Tex2w);
        if ($Fd1U) {
            $Fd1Tex2wx=1;
            throw $Fd1Tex2w;
        }
        return __json(1,'操作成功');
}public static function zhituiJiasuAccelerate($A_AA___,$A_AA__A,$A_AA_A_)
{
        $__xend_args=array($A_AA___,$A_AA__A,$A_AA_A_)+func_get_args();
        $A_AA___=$__xend_args[0];
        $A_AA__A=$__xend_args[1];
        $A_AA_A_=$__xend_args[2];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A__A___=$Fd1tII8;
        $Fd1I8=$A__A___['status']!=1;
        $Fd1IC=(bool)$Fd1I8;
        if (!$Fd1IC) {
            $Fd1I9=$A__A___['is_accelerate']!=1;
            $Fd1IB=(bool)$Fd1I9;
            if ($Fd1IB) {
                $Fd1IA=!in_array(3,$A__A___['release_method']);
                $Fd1IB=(bool)$Fd1IA;
            }
            $Fd1IC=(bool)$Fd1IB;
        }
        if ($Fd1IC) {
            return __json(0,'未开启功能');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A__A___['accelerate_rule'];
        $A__A__A=$Fd1tII8;
        $Fd1U=empty($A__A__A);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励1');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A__A__A['zhitui_jiasu_reward'];
        $A__A_A_=$Fd1tII8;
        $Fd1U=empty($A__A_A_);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励2');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($A_AA__A);
        $A__A_AA=$Fd1tII8;
        $Fd1U=empty($A__A_AA);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        $Fd1I8=$A__A_AA['is_distributor']!=1;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$A__A_AA['distributor_status']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['status']=0;
        $Fd1zAvPI8['user_id']=$A__A_AA['id'];
        $Fd1zAvPI8['type']=$A_AA___;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->select();
        $A__AA__=$Fd1tII8;
        $Fd1U=empty($A__AA__);
        if ($Fd1U) {
            return __json(0,'没有待返还记录');
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['user_id']=$A__A_AA['id'];
        $Fd1zAvPI8['type']=$A_AA___;
        $Fd1zAvPI8['item_type']=56;
        $Fd1zAvPI8['item_id']=$A_AA_A_['id'];
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->find();
        $A__AA_A=$Fd1tII8;
        $Fd1I8=!empty($A__AA_A);
        if ($Fd1I8) {
            return __json(0,'已记录');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A_AA_A_['price'];
        $A__AAA_=$Fd1tII8;
        $Fd1I8=$A__A__A['buy_sup_goods']==1;
        if ($Fd1I8) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['o.uniacid']=UNIACID;
            $Fd1zAvPI8['o.is_pay']=1;
            $Fd1zAvPI8['o.user_id']=$A__A_AA['id'];
            $Fd1zAvPI8['og.goods_id']=$A_AA_A_['goods_id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($Fd1zAvPI8)->order("og.id asc")->field("og.id,og.goods_id")->find();
            $A__AAAA=$Fd1tII8;
            $Fd1U=empty($A__AAAA);
            if(!($Fd1U))goto L16613;
            return __json(0,'不是推荐商品');
        }
        L16613:
        $Fd1I8=$A_AA___==2;
        if ($Fd1I8) {
            $Fd1vPvPI8="level" . $A__A_AA['level'];
            $Fd1I9=round($A__A_A_[$Fd1vPvPI8]['reward_rate_score'],2)/100;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A____=$Fd1tII8;
        } else {
            $Fd1vPvPI8="level" . $A__A_AA['level'];
            $Fd1I9=round($A__A_A_[$Fd1vPvPI8]['reward_rate'],2)/100;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A____=$Fd1tII8;
        }
        $Fd1vPI8=$A_A____*$A__AAA_;
        unset($Fd1tII9);
        $Fd1tII9=round($Fd1vPI8,2);
        $A_A___A=$Fd1tII9;
        $Fd1I8=$A_A___A<=0;
        if ($Fd1I8) {
            return __json(0,'未配置直推加速奖励3');
        }
        unset($Fd1tII8);
        $Fd1tII8=self::isTodayComplete($A__A_AA['id']);
        $A_A__A_=$Fd1tII8;
        $Fd1I8=!$A_A__A_;
        if ($Fd1I8) {
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$A__A_AA['id'];
            $Fd1zAI8["pid"]=0;
            $Fd1zAI8["sdate"]=date('Y-m-d');
            $Fd1zAI8["money"]=$A_A___A;
            $Fd1zAI8["type"]=$A_AA___;
            $Fd1zAI8["item_type"]=56;
            $Fd1zAI8["item_id"]=$A_AA_A_['id'];
            $Fd1zAI8["status"]=0;
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_A__AA=$Fd1tII8;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[177]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[177]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[177]=$Fd1tII8;
                goto L19350;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[177]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[177]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[177]=$Fd1tII8;
            L19350:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=177;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Tex52";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT_____1";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($A_A__AA);
            $A_A_A__=$Fd1tII8;
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[177];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[177];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[177];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trx52);
            if ($Fd1U) {
                throw $Fd1Trx52;
            }
            $Fd1U=isset($Fd1Tex52);
            if(!($Fd1U))goto L26205;
            $Fd1Tex52x=1;
            throw $Fd1Tex52;
        } else {
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A__AA__ as $A_A_AA_){$Fd1Ec1[]=$A_A_AA_;};
            $Fd11i=0;
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L26205;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $A_A_AA_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$A_A_AA_['user_id'];
            $Fd1zAvPI8['pid']=$A_A_AA_['id'];
            $Fd1zAvPI8['status']=1;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $A_A_AAA=$Fd1tII8;
            $Fd1I8=$A_A_AAA>=$A_A_AA_['total'];
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_A_AA_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L26147;
            }
            $Fd1I8=$A_A_AAA+$A_A___A;
            if ($Fd1I8>=$A_A_AA_['total']) {
                $Fd1I8=$A_A_AA_['total']-$A_A_AAA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A__AAA_=$Fd1tII8;
                $Fd1I8=$A_A___A-$A__AAA_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A___A=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_A_AA_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L22872;
            }
            unset($Fd1tII8);
            $Fd1tII8=$A_A___A;
            $A__AAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_A___A=$Fd1tII8;
            L22872:
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$A_A_AA_['user_id'];
            $Fd1zAI8["pid"]=$A_A_AA_['id'];
            $Fd1zAI8["sdate"]=date('Y-m-d');
            $Fd1zAI8["money"]=$A__AAA_;
            $Fd1zAI8["type"]=$A_A_AA_['type'];
            $Fd1zAI8["item_type"]=56;
            $Fd1zAI8["item_id"]=$A_AA_A_['id'];
            $Fd1zAI8["status"]=1;
            $Fd1zAI8["dztime"]=time();
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_A__AA=$Fd1tII8;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[190]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[190]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[190]=$Fd1tII8;
                goto L24022;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[190]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[190]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[190]=$Fd1tII8;
            L24022:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=190;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Tex5f";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT_____2";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($A_A__AA);
            $A_A_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_A__;
            $A_A__AA['id']=$Fd1tII8;
            User::setUserMoney($A_A__AA['user_id'],$A_A__AA['money'],$A_A_AA_['type'],56,'直推加速',$A_A__AA);
            self::autoTixian($A_A__AA);
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[190];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[190];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[190];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trx5f);
            if ($Fd1U) {
                throw $Fd1Trx5f;
            }
            $Fd1U=isset($Fd1Tex5f);
            if ($Fd1U) {
                $Fd1Tex5fx=1;
                throw $Fd1Tex5f;
            }
            $Fd1I8=$A_A___A<=0;
            if(!($Fd1I8))goto L26147;
            goto L26205;
            L26147:
            $Fd11i=$Fd11i+1;
        }
        L26205:
        return __json(1,'操作成功');
}public static function getReturnStatistics($A_AAAA_)
{
        $__xend_args=array($A_AAAA_)+func_get_args();
        $A_AAAA_=$__xend_args[0];
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['user_id']=$A_AAAA_;
        $Fd1zAvPI8['type']=1;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
        $A_AA_AA=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=round($A_AA_AA,2);
        $A_AA_AA=$Fd1tII8;
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['user_id']=$A_AAAA_;
        $Fd1zAvPI8['type']=2;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
        $A_AAA__=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=round($A_AAA__,2);
        $A_AAA__=$Fd1tII8;
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['user_id']=$A_AAAA_;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
        $A_AAA_A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=round($A_AAA_A,2);
        $A_AAA_A=$Fd1tII8;
        $Fd1zAI8=array();
        $Fd1zAI8["return_balance"]=$A_AA_AA;
        $Fd1zAI8["return_score"]=$A_AAA__;
        $Fd1zAI8["return_total"]=$A_AAA_A;
        return $Fd1zAI8;
}public static function setReturnOrder($AAAA___,$AAAA__A)
{
        $__xend_args=array($AAAA___,$AAAA__A)+func_get_args();
        $AAAA___=$__xend_args[0];
        $AAAA__A=$__xend_args[1];
        $Fd1BuEt14=array();
        $Fd1BuEt14[]=8;
        $Fd1BuEt14[]=17;
        $Fd1BuEt14[]=11;
        $Fd1BuEt14[]=2;
        $Fd1BuEt14[]=15;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_AAAAA=$Fd1tII8;
        $Fd1I8=$A_AAAAA['return_rule']!=2;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$A_AAAAA['type']!=4;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return false;
        }
        unset($Fd1tII8);
        $Fd1tII8=$A_AAAAA['rule_list'];
        $AA_____=$Fd1tII8;
        $Fd1U=empty($AA_____);
        if ($Fd1U) {
            return false;
        }
        $Fd1I8=floatval($AAAA__A['price'])-floatval($AAAA__A['express_fee']);
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $AA____A=$Fd1tII9;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $AA___A_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $AA___AA=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AA__A__=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AA__A_A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $AA__AA_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $AA__AAA=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($AA_____ as $AA_A___=>$AA_A__A){$Fd1Ec1[$AA_A___]=$AA_A__A;};
        $Fd11i=0;
        L29327:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AA_A___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_A___[$Fd11i];
            $AA_A___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AA_A___];
            $AA_A__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA_A__A['single_purchase_money']);
            $AA_A_A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA_A__A['return_rate']);
            $AA_A_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA_A__A['return_day']);
            $AA_AA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA_A__A['return_score_rate']);
            $AA_AA_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA_A__A['return_score_day']);
            $AA_AAA_=$Fd1tII8;
            $Fd1I8=$AA____A>=$AA_A_A_;
            if ($Fd1I8) {
                $Fd1I8=$AA_A_AA>0;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$AA_A_A_>0;
                    $Fd1IA=(bool)$Fd1I9;
                }
                $Fd1IC=(bool)$Fd1IA;
                if ($Fd1IC) {
                    $Fd1IB=$AA_AA__>0;
                    $Fd1IC=(bool)$Fd1IB;
                }
                if ($Fd1IC) {
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_A_AA;
                    $AA___A_=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_AA__;
                    $AA__AA_=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_A__A;
                    $AA__A__=$Fd1tII8;
                }
                $Fd1I8=$AA_AA_A>0;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$AA_A_A_>0;
                    $Fd1IA=(bool)$Fd1I9;
                }
                $Fd1IC=(bool)$Fd1IA;
                if ($Fd1IC) {
                    $Fd1IB=$AA_AAA_>0;
                    $Fd1IC=(bool)$Fd1IB;
                }
                if(!($Fd1IC))goto L32928;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AA_A;
                $AA___AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AAA_;
                $AA__AAA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA_A__A;
                $AA__A_A=$Fd1tII8;
            }
            L32928:
            $Fd11i=$Fd11i+1;
            goto L29327;
        }
        $Fd1I8=$AA___A_/100;
        $Fd1I9=$AA____A*$Fd1I8;
        unset($Fd1tIIA);
        $Fd1tIIA=$Fd1I9;
        $AA_AAAA=$Fd1tIIA;
        $Fd1I8=$AA___AA/100;
        $Fd1I9=$AA____A*$Fd1I8;
        unset($Fd1tIIA);
        $Fd1tIIA=$Fd1I9;
        $AAA____=$Fd1tIIA;
        $Fd1OiRy166=4925;
        $Fd1I8=$A_AAAAA['type']==1;
        if ($Fd1I8) {
            $Fd1OiRy166=$Fd1BuEt14[3]*$Fd1BuEt14[3];
            goto L33499;
        }
        $Fd1I8=$A_AAAAA['type']==5;
        if ($Fd1I8) {
            $Fd1OiRy166=$Fd1BuEt14[0]*$Fd1BuEt14[2];
        }
        L33499:
        $Fd1I8=11*20;
        $Fd1I9=$Fd1I8-216;
        $Fd1IA=$Fd1OiRy166==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=1;
            $AA__AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=1;
            $AA__AAA=$Fd1tII8;
            goto L34001;
        }
        $Fd1I8=14*14;
        $Fd1I9=$Fd1I8-108;
        $Fd1IA=$Fd1OiRy166==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AA__AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AA__AAA=$Fd1tII8;
        }
        L34001:
        $Fd1I8=$AA_AAAA<=0;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$AAA____<=0;
            $Fd1IA=(bool)$Fd1I9;
        }
        $Fd1IG=(bool)$Fd1IA;
        if (!$Fd1IG) {
            $Fd1IB=$AA__AA_<=0;
            $Fd1ID=(bool)$Fd1IB;
            if ($Fd1ID) {
                $Fd1IC=$AA__AAA<=0;
                $Fd1ID=(bool)$Fd1IC;
            }
            $Fd1IF=(bool)$Fd1ID;
            if ($Fd1IF) {
                $Fd1IE=$A_AAAAA['type']!=5;
                $Fd1IF=(bool)$Fd1IE;
            }
            $Fd1IG=(bool)$Fd1IF;
        }
        if ($Fd1IG) {
            return false;
        }
        $Fd1I8=$A_AAAAA['type']==5;
        if (!($Fd1I8)) {
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AAA___A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AAA__A_=$Fd1tII8;
        } else {
            $Fd1I8=$AA_AAAA/$AA__AA_;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA___A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($AAA___A,2);
            $AAA___A=$Fd1tII8;
            $Fd1I8=$AAA____/$AA__AAA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA__A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($AAA__A_,2);
            $AAA__A_=$Fd1tII8;
            $Fd1I8=$AAA___A<=0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$AAA__A_<=0;
                $Fd1IA=(bool)$Fd1I9;
            }
            if(!($Fd1IA))goto L36105;
            return false;
        }
        L36105:
        $Fd1zAI8=array();
        $Fd1zAI8["uniacid"]=UNIACID;
        $Fd1zAI8["user_id"]=$AAAA___['id'];
        $Fd1zAI8["daily"]=$AAA___A;
        $Fd1zAI8["total"]=$AA_AAAA;
        $Fd1zAI8["day"]=$AA__AA_;
        $Fd1zAI8["order_id"]=$AAAA__A['id'];
        $Fd1zAI8["order_goods_id"]=0;
        $Fd1zAI8["info"]=iserializer($AAAA__A);
        $Fd1zAI8["rule"]=iserializer($AA__A__);
        $Fd1zAI8["type"]=$A_AAAAA['currency'];
        $Fd1zAI8["return_type"]=1;
        $Fd1zAI8["itype"]=2;
        $Fd1zAI8["status"]=0;
        $Fd1zAI8["createtime"]=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AAA__AA=$Fd1tII8;
        $Fd1zAI8=array();
        $Fd1zAI8["uniacid"]=UNIACID;
        $Fd1zAI8["user_id"]=$AAAA___['id'];
        $Fd1zAI8["daily"]=$AAA___A;
        $Fd1zAI8["total"]=$AA_AAAA;
        $Fd1zAI8["day"]=$AA__AA_;
        $Fd1zAI8["order_id"]=$AAAA__A['id'];
        $Fd1zAI8["order_goods_id"]=0;
        $Fd1zAI8["info"]=iserializer($AAAA__A);
        $Fd1zAI8["rule"]=iserializer($AA__A__);
        $Fd1zAI8["type"]=2;
        $Fd1zAI8["return_type"]=$A_AAAAA['type'];
        $Fd1zAI8["itype"]=2;
        $Fd1zAI8["status"]=0;
        $Fd1zAI8["createtime"]=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AAA_A__=$Fd1tII8;
        $Fd1OiRy203=4918;
        if (isset($GLOBALS["Ox6070"])) {
            $Fd1OiRy203=$Fd1BuEt14[2]*$Fd1BuEt14[3];
            goto L37536;
        }
        $Fd1OiRy203=$Fd1BuEt14[2]*$Fd1BuEt14[3];
        $Fd1OiRy203=812+$Fd1OiRy203;
        L37536:
        $Fd1I8=17*7;
        $Fd1I9=$Fd1I8+715;
        $Fd1IA=$Fd1OiRy203==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[385]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[385]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[385]=$Fd1tII8;
            goto L38244;
        }
        $Fd1I8=6*9;
        $Fd1I9=$Fd1I8-32;
        $Fd1IA=$Fd1OiRy203==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[385]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[385]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[385]=$Fd1tII8;
        }
        L38244:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=385;
        $GLOBALS["Ox9250"]="Fd1Texbz";
        $GLOBALS["Ox9658"]="0xT_____3";
        unset($Fd1tII8);
        $Fd1tII8=false;
        $AAA_A_A=$Fd1tII8;
        $Fd1OiRy184=4917;
        $Fd1I8=$A_AAAAA['type']==2;
        if ($Fd1I8) {
            $Fd1OiRy184=$Fd1BuEt14[2]*$Fd1BuEt14[1];
            goto L38754;
        }
        $Fd1I8=$A_AAAAA['type']==5;
        if ($Fd1I8) {
            $Fd1OiRy184=$Fd1BuEt14[3]*$Fd1BuEt14[0];
            goto L38754;
        }
        $Fd1OiRy184=$Fd1BuEt14[1]*$Fd1BuEt14[3];
        L38754:
        $Fd1I8=3*2;
        $Fd1I9=$Fd1I8+28;
        $Fd1IA=$Fd1OiRy184==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=true;
            $AAA_A_A=$Fd1tII8;
            goto L40613;
        }
        $Fd1I8=1*6;
        $Fd1I9=$Fd1I8+181;
        $Fd1IA=$Fd1OiRy184==$Fd1I9;
        if ($Fd1IA) {
            if ($A_AAAAA['dt_release']==1) {
                if(!(isTodayComplete(($AAAA___['id'] ?? null),true)))goto L40613;
                unset($Fd1tII8);
                $Fd1tII8=true;
                $AAA_A_A=$Fd1tII8;
                goto L40613;
            }
            $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA__AA['ntime']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AAA__AA['sdate']=$Fd1tII8;
            $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA_A__['ntime']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AAA_A__['sdate']=$Fd1tII8;
            goto L40613;
        }
        $Fd1I8=16*1;
        $Fd1I9=$Fd1I8-0;
        $Fd1IA=$Fd1OiRy184==$Fd1I9;
        if ($Fd1IA) {
            $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA__AA['ntime']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AAA__AA['sdate']=$Fd1tII8;
            $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAA_A__['ntime']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AAA_A__['sdate']=$Fd1tII8;
        }
        L40613:
        $Fd1I8=$AAA__AA['total']>0;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->insertGetId($AAA__AA);
            $AAA_AA_=$Fd1tII8;
            if(!($AAA_AA_))goto L41228;
            if(!($AAA_A_A))goto L41228;
            self::setReturnToday($AAA_AA_);
        }
        L41228:
        $Fd1I8=$AAA_A__['total']>0;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->insertGetId($AAA_A__);
            $AAA_AA_=$Fd1tII8;
            if(!($AAA_AA_))goto L42380;
            if(!($AAA_A_A))goto L42380;
            self::setReturnToday($AAA_AA_);
        }
        L42380:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[385];
        $GLOBALS["Ox9250"]=$Ox9591[385];
        $GLOBALS["Ox9658"]=$Ox3350[385];
        $Fd1U=isset($Fd1Trxbz);
        if ($Fd1U) {
            throw $Fd1Trxbz;
        }
        $Fd1U=isset($Fd1Texbz);
        if ($Fd1U) {
            $Fd1Texbzx=1;
            throw $Fd1Texbz;
        }
        return;
}public static function setReturnGoods($A__A___A,$A__A__A_)
{
        $__xend_args=array($A__A___A,$A__A__A_)+func_get_args();
        $A__A___A=$__xend_args[0];
        $A__A__A_=$__xend_args[1];
        global $_W;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AAAA_A_=$Fd1tII8;
        $Fd1I8=$AAAA_A_['return_rule']!=1;
        if ($Fd1I8) {
            return false;
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['id']=$A__A__A_['goods_id'];
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_goods")->where($Fd1zAvPI8)->find();
        $AAAA_AA=$Fd1tII8;
        $Fd1I8=$AAAA_AA['is_return']!=1;
        if ($Fd1I8) {
            return false;
        }
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AAAAA__=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AAAAA_A=$Fd1tII8;
        $Fd1I8=$AAAA_AA['is_return_rule']==1;
        if (!($Fd1I8)) {
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($AAAA_AA['returns']);
            $AAAAAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=max(1,$A__A__A_['total']);
            $AAAAAAA=$Fd1tII8;
            $Fd1I8=$AAAA_A_['type']==4;
            if ($Fd1I8) {
                $Fd1I8=$AAAAAA_['type']==1;
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=0;
                    $A_______=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=0;
                    $A______A=$Fd1tII8;
                    $Fd1vPvPI8='level' . $A__A___A['level'];
                    if (!empty($AAAAAA_['month'][$Fd1vPvPI8])) {
                        unset($Fd1Ec1);
                        $Fd1Ec1=array();
                        foreach($AAAAAA_['month']['level' .$A__A___A['level']] as $A_____A_=>$A_____AA){$Fd1Ec1[$A_____A_]=$A_____AA;};
                        $Fd11i=0;
                        L50616:
                        $Fd1I8=$Fd11i<count($Fd1Ec1);
                        if(!($Fd1I8))goto L51791;
                        unset($Fd1tII8);
                        $Fd1tII8=array_keys($Fd1Ec1);
                        $A_____A_=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=$A_____A_[$Fd11i];
                        $A_____A_=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=$Fd1Ec1[$A_____A_];
                        $A_____AA=$Fd1tII8;
                        $Fd1I8=$A_____AA['money1']*$AAAAAAA;
                        $Fd1I8=$A_______+$Fd1I8;
                        unset($Fd1tII9);
                        $Fd1tII9=$Fd1I8;
                        unset($Fd1tII8);
                        $Fd1tII8=$Fd1tII9;
                        $A_______=$Fd1tII8;
                        $Fd1nWI9=$A_______;
                        $Fd1I8=$A_____AA['money2']*$AAAAAAA;
                        $Fd1I8=$A______A+$Fd1I8;
                        unset($Fd1tII9);
                        $Fd1tII9=$Fd1I8;
                        unset($Fd1tII8);
                        $Fd1tII8=$Fd1tII9;
                        $A______A=$Fd1tII8;
                        $Fd1nWI9=$A______A;
                        $Fd1vPI8=$A_____AA['money1']*$AAAAAAA;
                        unset($Fd1tII9);
                        $Fd1tII9=round($Fd1vPI8,2);
                        unset($Fd1tII8);
                        $Fd1tII8=$Fd1tII9;
                        $AAAAA__[]=$Fd1tII8;
                        $Fd1vPI8=$A_____AA['money2']*$AAAAAAA;
                        unset($Fd1tII9);
                        $Fd1tII9=round($Fd1vPI8,2);
                        unset($Fd1tII8);
                        $Fd1tII8=$Fd1tII9;
                        $AAAAA_A[]=$Fd1tII8;
                        $Fd11i=$Fd11i+1;
                        goto L50616;
                    }
                    L51791:
                    unset($Fd1tII8);
                    $Fd1tII8=round($A_______,2);
                    $A_______=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=round($A______A,2);
                    $A______A=$Fd1tII8;
                    goto L52297;
                }
                $Fd1I8=floatval($AAAAAA_['money1'])*$AAAAAAA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_______=$Fd1tII8;
                $Fd1I8=floatval($AAAAAA_['money2'])*$AAAAAAA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A______A=$Fd1tII8;
                L52297:
                $Fd1I8=$AAAA_A_['return_rule_detailed']==1;
                if ($Fd1I8) {
                    $Fd1vPvPI8='level' . $A__A___A['level'];
                    unset($Fd1tII9);
                    $Fd1tII9=intval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_day']);
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tII9;
                    $A____A__=$Fd1tII8;
                    goto L52744;
                }
                unset($Fd1tII8);
                $Fd1tII8=intval($AAAA_A_['return_day']);
                $A____A__=$Fd1tII8;
                L52744:
                unset($Fd1tII8);
                $Fd1tII8=$A_______;
                $A____A_A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A____A__;
                $A____AA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A____A_A;
                $A____AAA=$Fd1tII8;
                goto L56793;
            }
            $Fd1I8=$AAAAAA_['type']==1;
            if ($Fd1I8) {
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAAAA_['level'][$Fd1vPvPI8]['money1'])/100;
                $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A____A_A=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAAAA_['level'][$Fd1vPvPI8]['money2'])*$AAAAAAA;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A______A=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAAAA_['level'][$Fd1vPvPI8]['money1_score'])/100;
                $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A____AAA=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAAAA_['level'][$Fd1vPvPI8]['money2_score'])*$AAAAAAA;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A___A___=$Fd1tII8;
                goto L54886;
            }
            $Fd1I8=floatval($AAAAAA_['money1'])/100;
            $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A____A_A=$Fd1tII8;
            $Fd1I8=floatval($AAAAAA_['money2'])*$AAAAAAA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A______A=$Fd1tII8;
            $Fd1I8=floatval($AAAAAA_['money1_score'])/100;
            $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A____AAA=$Fd1tII8;
            $Fd1I8=floatval($AAAAAA_['money2_score'])*$AAAAAAA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A___=$Fd1tII8;
            L54886:
            $Fd1I8=$A____A_A<=0;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$A______A;
                $A____A_A=$Fd1tII8;
            }
            $Fd1I8=$A____AAA<=0;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$A___A___;
                $A____AAA=$Fd1tII8;
            }
            $Fd1I8=$AAAA_A_['type']==5;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A____A__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A___A__A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A____AA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A___A_A_=$Fd1tII8;
                goto L56793;
            }
            $Fd1I8=$AAAA_A_['type']==1;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=1;
                $A____A__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1;
                $A____AA_=$Fd1tII8;
                goto L56050;
            }
            unset($Fd1tII8);
            $Fd1tII8=intval($AAAAAA_['day']);
            $A____A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=intval($AAAAAA_['day_score']);
            $A____AA_=$Fd1tII8;
            L56050:
            $Fd1I8=$A____A_A/$A____A__;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($A___A__A,2);
            $A___A__A=$Fd1tII8;
            $Fd1I8=$A____AAA/$A____AA_;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A_A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($A___A_A_,2);
            $A___A_A_=$Fd1tII8;
            $Fd1I8=$A___A__A<=0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$A___A_A_<=0;
                $Fd1IA=(bool)$Fd1I9;
            }
            if ($Fd1IA) {
                return false;
            }
            L56793:
            $Fd1I8=$A____A__<=0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$A____AA_<=0;
                $Fd1IA=(bool)$Fd1I9;
            }
            $Fd1IC=(bool)$Fd1IA;
            if ($Fd1IC) {
                $Fd1IB=$AAAA_A_['type']!=5;
                $Fd1IC=(bool)$Fd1IB;
            }
            if(!($Fd1IC))goto L57260;
            return false;
        } else {
            $Fd1I8=$AAAA_A_['type']==4;
            if ($Fd1I8) {
                $Fd1I8=$AAAA_A_['return_rule_detailed']==1;
                if ($Fd1I8) {
                    $Fd1vPvPI8='level' . $A__A___A['level'];
                    unset($Fd1tII9);
                    $Fd1tII9=intval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_day']);
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tII9;
                    $A____A__=$Fd1tII8;
                    $Fd1vPvPI8='level' . $A__A___A['level'];
                    $Fd1I9=floatval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_total'])/100;
                    $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                    unset($Fd1tIIB);
                    $Fd1tIIB=$Fd1IA;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIB;
                    $A_______=$Fd1tII8;
                    $Fd1vPvPI8='level' . $A__A___A['level'];
                    $Fd1I9=floatval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_total_score'])/100;
                    $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                    unset($Fd1tIIB);
                    $Fd1tIIB=$Fd1IA;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIB;
                    $A______A=$Fd1tII8;
                    goto L46101;
                }
                unset($Fd1tII8);
                $Fd1tII8=intval($AAAA_A_['return_day']);
                $A____A__=$Fd1tII8;
                $Fd1I8=floatval($AAAA_A_['return_total'])/100;
                $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_______=$Fd1tII8;
                $Fd1I8=floatval($AAAA_A_['return_total_score'])/100;
                $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A______A=$Fd1tII8;
                L46101:
                unset($Fd1tII8);
                $Fd1tII8=$A_______;
                $A____A_A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A____A__;
                $A____AA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A____A_A;
                $A____AAA=$Fd1tII8;
                goto L48385;
            }
            $Fd1I8=$AAAA_A_['return_rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPvPI8='level' . $A__A___A['level'];
                unset($Fd1tII9);
                $Fd1tII9=intval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_day']);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A____A__=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_total'])/100;
                $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A____A_A=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                unset($Fd1tII9);
                $Fd1tII9=intval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_day_score']);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A____AA_=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__A___A['level'];
                $Fd1I9=floatval($AAAA_A_['return_rule_content'][$Fd1vPvPI8]['return_total_score'])/100;
                $Fd1IA=$Fd1I9*floatval($A__A__A_['price']);
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A____AAA=$Fd1tII8;
                goto L48385;
            }
            $Fd1I8=floatval($AAAA_A_['return_total'])/100;
            $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A____A_A=$Fd1tII8;
            $Fd1I8=floatval($AAAA_A_['return_total_score'])/100;
            $Fd1I9=$Fd1I8*floatval($A__A__A_['price']);
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A____AAA=$Fd1tII8;
            $Fd1I8=$AAAA_A_['type']==1;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=1;
                $A____A__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1;
                $A____AA_=$Fd1tII8;
                goto L48385;
            }
            unset($Fd1tII8);
            $Fd1tII8=intval($AAAA_A_['return_day']);
            $A____A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=intval($AAAA_A_['return_day_score']);
            $A____AA_=$Fd1tII8;
            L48385:
            $Fd1I8=$AAAA_A_['type']==5;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A____A__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A___A__A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A____AA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A___A_A_=$Fd1tII8;
                goto L57260;
            }
            $Fd1I8=$A____A__<=0;
            if ($Fd1I8) {
                return false;
            }
            $Fd1I8=$A____A_A/$A____A__;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($A___A__A,2);
            $A___A__A=$Fd1tII8;
            $Fd1I8=$A____AAA/$A____AA_;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A_A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($A___A_A_,2);
            $A___A_A_=$Fd1tII8;
            $Fd1I8=$A___A__A<=0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$A___A_A_<=0;
                $Fd1IA=(bool)$Fd1I9;
            }
            if(!($Fd1IA))goto L57260;
            return false;
        }
        L57260:
        $Fd1zAI8=array();
        $Fd1zAI8["uniacid"]=UNIACID;
        $Fd1zAI8["user_id"]=$A__A___A['id'];
        $Fd1zAI8["total"]=$A____A_A;
        $Fd1zAI8["day"]=$A____A__;
        $Fd1zAI8["order_id"]=$A__A__A_['order_id'];
        $Fd1zAI8["order_goods_id"]=$A__A__A_['id'];
        $Fd1zAI8["info"]=iserializer($A__A__A_);
        $Fd1zAI8["return_type"]=$AAAA_A_['type'];
        $Fd1zAI8["type"]=1;
        $Fd1zAI8["itype"]=1;
        $Fd1zAI8["status"]=0;
        $Fd1zAI8["createtime"]=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A___A_AA=$Fd1tII8;
        $Fd1zAI8=array();
        $Fd1zAI8["uniacid"]=UNIACID;
        $Fd1zAI8["user_id"]=$A__A___A['id'];
        $Fd1zAI8["total"]=$A____AAA;
        $Fd1zAI8["day"]=$A____AA_;
        $Fd1zAI8["order_id"]=$A__A__A_['order_id'];
        $Fd1zAI8["order_goods_id"]=$A__A__A_['id'];
        $Fd1zAI8["info"]=iserializer($A__A__A_);
        $Fd1zAI8["return_type"]=$AAAA_A_['type'];
        $Fd1zAI8["type"]=2;
        $Fd1zAI8["itype"]=1;
        $Fd1zAI8["status"]=0;
        $Fd1zAI8["createtime"]=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A___AA__=$Fd1tII8;
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[548]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[548]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[548]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[548]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[548]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[548]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=548;
        $GLOBALS["Ox9250"]="Fd1Texfn";
        $GLOBALS["Ox9658"]="0xT_____4";
        $Fd1I8=$AAAA_A_['type']==4;
        if (!($Fd1I8)) {
            $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A_AA['ntime']=$Fd1tII8;
            $Fd1I8=$A_______>0;
            if ($Fd1I8) {
                if (!empty($AAAAA__)) {
                    unset($Fd1tII8);
                    $Fd1tII8=$AAAAA__[0];
                    $A___A_AA['daily']=$Fd1tII8;
                    goto L64467;
                }
                $Fd1vPI8=$A_______/$A____A__;
                unset($Fd1tII9);
                $Fd1tII9=round($Fd1vPI8,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___A_AA['daily']=$Fd1tII8;
                L64467:
                unset($Fd1tII8);
                $Fd1tII8=$A_______;
                $A___A_AA['total']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1;
                $A___A_AA['type']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=iserializer($AAAAA__);
                $A___A_AA['rule']=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['uniacid']=UNIACID;
                $Fd1zAvPI8['order_id']=$A___A_AA['order_id'];
                $Fd1zAvPI8['order_goods_id']=$A__A__A_['id'];
                $Fd1zAvPI8['type']=1;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
                $A___AA_A=$Fd1tII8;
                $Fd1U=empty($A___AA_A);
                if(!($Fd1U))goto L65204;
                Db::name("bbfx_return_item")->insertGetId($A___A_AA);
            }
            L65204:
            $Fd1I8=$A______A>0;
            if(!($Fd1I8))goto L67043;
            $Fd1I8=!empty($AAAAA_A);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$AAAAA_A[0];
                $A___A_AA['daily']=$Fd1tII8;
                goto L65670;
            }
            $Fd1vPI8=$A______A/$A____A__;
            unset($Fd1tII9);
            $Fd1tII9=round($Fd1vPI8,2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A___A_AA['daily']=$Fd1tII8;
            L65670:
            unset($Fd1tII8);
            $Fd1tII8=$A______A;
            $A___A_AA['total']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=2;
            $A___A_AA['type']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iserializer($AAAAA_A);
            $A___A_AA['rule']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=time();
            $A___A_AA['createtime']=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['order_id']=$A___A_AA['order_id'];
            $Fd1zAvPI8['order_goods_id']=$A__A__A_['id'];
            $Fd1zAvPI8['type']=2;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
            $A___AA_A=$Fd1tII8;
            $Fd1U=empty($A___AA_A);
            if(!($Fd1U))goto L67043;
            Db::name("bbfx_return_item")->insertGetId($A___A_AA);
        } else {
            unset($Fd1tII8);
            $Fd1tII8=$A___A__A;
            $A___A_AA['daily']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A___A_A_;
            $A___AA__['daily']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=false;
            $A___AAA_=$Fd1tII8;
            $Fd1I8=$AAAA_A_['type']==2;
            if ($Fd1I8) {
                if ($AAAA_A_['dt_release']==1) {
                    if(!(isTodayComplete(($A__A___A['id'] ?? null),true)))goto L61655;
                    unset($Fd1tII8);
                    $Fd1tII8=true;
                    $A___AAA_=$Fd1tII8;
                    goto L61655;
                }
                $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
                unset($Fd1tII9);
                $Fd1tII9=strtotime($Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___A_AA['ntime']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=date("Y-m-d");
                $A___A_AA['sdate']=$Fd1tII8;
                $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
                unset($Fd1tII9);
                $Fd1tII9=strtotime($Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___AA__['ntime']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=date("Y-m-d");
                $A___AA__['sdate']=$Fd1tII8;
                goto L61655;
            }
            $Fd1I8=$AAAA_A_['type']==5;
            if ($Fd1I8) {
                $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
                unset($Fd1tII9);
                $Fd1tII9=strtotime($Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___A_AA['ntime']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=date("Y-m-d");
                $A___A_AA['sdate']=$Fd1tII8;
                $Fd1vPI8=date("Y-m-d 00:01:00") . " +1 day ";
                unset($Fd1tII9);
                $Fd1tII9=strtotime($Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___AA__['ntime']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=date("Y-m-d");
                $A___AA__['sdate']=$Fd1tII8;
                goto L61655;
            }
            unset($Fd1tII8);
            $Fd1tII8=true;
            $A___AAA_=$Fd1tII8;
            L61655:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['order_id']=$A___A_AA['order_id'];
            $Fd1zAvPI8['order_goods_id']=$A__A__A_['id'];
            $Fd1zAvPI8['type']=$A___A_AA['type'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
            $A___AA_A=$Fd1tII8;
            $Fd1I9=(bool)empty($A___AA_A);
            if ($Fd1I9) {
                $Fd1I8=$A___A_AA['total']>0;
                $Fd1I9=(bool)$Fd1I8;
            }
            if ($Fd1I9) {
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_item")->insertGetId($A___A_AA);
                $A___AAAA=$Fd1tII8;
                $Fd1I9=(bool)$A___AAA_;
                if ($Fd1I9) {
                    $Fd1I8=$AAAA_A_['type']!=5;
                    $Fd1I9=(bool)$Fd1I8;
                }
                if(!($Fd1I9))goto L62672;
                self::setReturnToday($A___AAAA);
            }
            L62672:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['order_id']=$A___AA__['order_id'];
            $Fd1zAvPI8['order_goods_id']=$A__A__A_['id'];
            $Fd1zAvPI8['type']=$A___AA__['type'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
            $A___AA_A=$Fd1tII8;
            $Fd1I9=(bool)empty($A___AA_A);
            if ($Fd1I9) {
                $Fd1I8=$A___AA__['total']>0;
                $Fd1I9=(bool)$Fd1I8;
            }
            if(!($Fd1I9))goto L67043;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->insertGetId($A___AA__);
            $A___AAAA=$Fd1tII8;
            $Fd1I9=(bool)$A___AAA_;
            if ($Fd1I9) {
                $Fd1I8=$AAAA_A_['type']!=5;
                $Fd1I9=(bool)$Fd1I8;
            }
            if(!($Fd1I9))goto L67043;
            self::setReturnToday($A___AAAA);
        }
        L67043:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[548];
        $GLOBALS["Ox9250"]=$Ox9591[548];
        $GLOBALS["Ox9658"]=$Ox3350[548];
        $Fd1U=isset($Fd1Trxfn);
        if ($Fd1U) {
            throw $Fd1Trxfn;
        }
        $Fd1U=isset($Fd1Texfn);
        if ($Fd1U) {
            $Fd1Texfnx=1;
            throw $Fd1Texfn;
        }
        return;
}public static function unifyReturn()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A__A__AA=$Fd1tII8;
        $Fd1I8=$A__A__AA['status']!=1;
        if ($Fd1I8) {
            return false;
        }
        $Fd1I8=!empty($A__A__AA['release_method']);
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=!in_array(0,$A__A__AA['release_method']);
            $Fd1IA=(bool)$Fd1I9;
        }
        $Fd1IC=(bool)$Fd1IA;
        if ($Fd1IC) {
            $Fd1IB=$A__A__AA['type']!=5;
            $Fd1IC=(bool)$Fd1IB;
        }
        if ($Fd1IC) {
            return false;
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return")->where($Fd1zAvPI8)->value("return_date");
        $A__A_A__=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=$A__A_A__;
        $A__A__AA['return_date']=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=true;
        $A__A_A_A=$Fd1tII8;
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[652]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[652]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[652]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[652]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[652]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[652]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=652;
        $GLOBALS["Ox9250"]="Fd1Texim";
        $GLOBALS["Ox9658"]="0xT_____5";
        $Fd1zAvPI8=array();
        $Fd1zAvPI8[]='neq';
        $Fd1zAvPI8[]=date("Y-m-d");
        $Fd1zAI9=array();
        $Fd1zAI9['uniacid']=UNIACID;
        $Fd1zAI9['return_type']=5;
        $Fd1zAI9['status']=0;
        $Fd1zAI9['sdate']=$Fd1zAvPI8;
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI9;
        $A__A_AA_=$Fd1tII8;
        $Fd1I8=$A__A__AA['achievement_return_stime']==1;
        if ($Fd1I8) {
            $Fd1vPvPI8=date('Y-m-d 00:00:00') . " -1 day";
            $Fd1zAI8=array();
            $Fd1zAI8[]='<';
            $Fd1zAI8[]=strtotime($Fd1vPvPI8);
            unset($Fd1tII9);
            $Fd1tII9=$Fd1zAI8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A__A_AA_['createtime']=$Fd1tII8;
        }
        unset($Fd1tII8);
        $Fd1tII8=500;
        $A__A_AAA=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_item")->where($A__A_AA_)->limit(0,$A__A_AAA)->select();
        $A__AA___=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A__AA__A=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A__AA_A_=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($A__AA___ as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
        $Fd11i=0;
        L71487:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A__AA_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__AA_AA[$Fd11i];
            $A__AA_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A__AA_AA];
            $A__AAA__=$Fd1tII8;
            $Fd1I8=$A__AAA__['type']==1;
            if (!($Fd1I8)) {
                unset($Fd1tII8);
                $Fd1tII8=$A__AAA__;
                $A__AA__A[]=$Fd1tII8;
            } else {
                unset($Fd1tII8);
                $Fd1tII8=$A__AAA__;
                $A__AA_A_[]=$Fd1tII8;
            }
            $Fd11i=$Fd11i+1;
            goto L71487;
        }
        unset($Fd1tII8);
        $Fd1tII8=0;
        $A__AAA_A=$Fd1tII8;
        $Fd1I8=!empty($A__AA___);
        if ($Fd1I8) {
            $Fd1vPI8=date("Y-m-d 00:00:00") . " -1 day";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A__AAAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=strtotime(date("Y-m-d 00:00:00"));
            $A__AAAAA=$Fd1tII8;
            $Fd1zAvPvPvPI8=array();
            $Fd1zAvPvPvPI8[]=$A__AAAA_;
            $Fd1zAvPvPvPI8[]=$A__AAAAA;
            $Fd1zAvPvPI9=array();
            $Fd1zAvPvPI9[]='between';
            $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA['o.createtime']=$Fd1zAvPvPI9;
            unset($Fd1tII8);
            $Fd1tII8=Order::getAchievement($Fd1zAvPIA);
            $A__AAA_A=$Fd1tII8;
        }
        unset($Fd1tII8);
        $Fd1tII8=date("Y-m-d");
        $A_A_____=$Fd1tII8;
        $Fd1I8=!empty($A__AA__A);
        if ($Fd1I8) {
            $Fd1vPI8=$A__A__AA['achievement_rate']/100;
            $Fd1vPI9=$A__AAA_A*$Fd1vPI8;
            unset($Fd1tIIA);
            $Fd1tIIA=round($Fd1vPI9,2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A____A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_A___A_=$Fd1tII8;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A__AA__A as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
            $Fd11i=0;
            L74741:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A__AA_AA[$Fd11i];
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$A__AA_AA];
                $A__AAA__=$Fd1tII8;
                $Fd1I8=$A_A___A_+$A__AAA__['total'];
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A___A_=$Fd1tII8;
                $Fd1nWI8=$A_A___A_;
                $Fd11i=$Fd11i+1;
                goto L74741;
            }
            $Fd1I8=$A__AAA_A>0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$A_A____A>0;
                $Fd1IA=(bool)$Fd1I9;
            }
            $Fd1IC=(bool)$Fd1IA;
            if ($Fd1IC) {
                $Fd1IB=$A_A___A_>0;
                $Fd1IC=(bool)$Fd1IB;
            }
            if ($Fd1IC) {
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($A__AA__A as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
                $Fd11i=0;
                L75879:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L77174;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A__AA_AA[$Fd11i];
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$A__AA_AA];
                $A__AAA__=$Fd1tII8;
                $Fd1vPI8=$A__AAA__['total']/$A_A___A_;
                $Fd1vPI9=$Fd1vPI8*$A_A____A;
                unset($Fd1tIIA);
                $Fd1tIIA=round($Fd1vPI9,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A___AA=$Fd1tII8;
                $Fd1I8=$A_A___AA>0;
                if ($Fd1I8) {
                    self::setReturnToday($A__AAA__,$A_A_____,$A_A___AA);
                }
                $Fd11i=$Fd11i+1;
                goto L75879;
            }
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]='neq';
            $Fd1zAvPvPI8[]=date("Y-m-d");
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['uniacid']=UNIACID;
            $Fd1zAvPI9['return_type']=5;
            $Fd1zAvPI9['type']=1;
            $Fd1zAvPI9['status']=0;
            $Fd1zAvPI9['sdate']=$Fd1zAvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA['sdate']=$A_A_____;
            Db::name("bbfx_return_item")->where($Fd1zAvPI9)->update($Fd1zAvPIA);
        }
        L77174:
        $Fd1I8=!empty($A__AA_A_);
        if ($Fd1I8) {
            $Fd1vPI8=$A__A__AA['achievement_rate']/100;
            $Fd1vPI9=$A__AAA_A*$Fd1vPI8;
            unset($Fd1tIIA);
            $Fd1tIIA=round($Fd1vPI9,2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A____A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_A___A_=$Fd1tII8;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A__AA_A_ as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
            $Fd11i=0;
            L77844:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A__AA_AA[$Fd11i];
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$A__AA_AA];
                $A__AAA__=$Fd1tII8;
                $Fd1I8=$A_A___A_+$A__AAA__['total'];
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A___A_=$Fd1tII8;
                $Fd1nWI8=$A_A___A_;
                $Fd11i=$Fd11i+1;
                goto L77844;
            }
            $Fd1I8=$A__AAA_A>0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$A_A____A>0;
                $Fd1IA=(bool)$Fd1I9;
            }
            $Fd1IC=(bool)$Fd1IA;
            if ($Fd1IC) {
                $Fd1IB=$A_A___A_>0;
                $Fd1IC=(bool)$Fd1IB;
            }
            if ($Fd1IC) {
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($A__AA_A_ as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
                $Fd11i=0;
                L78982:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L80277;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A__AA_AA[$Fd11i];
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$A__AA_AA];
                $A__AAA__=$Fd1tII8;
                $Fd1vPI8=$A__AAA__['total']/$A_A___A_;
                $Fd1vPI9=$Fd1vPI8*$A_A____A;
                unset($Fd1tIIA);
                $Fd1tIIA=round($Fd1vPI9,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A__A__=$Fd1tII8;
                $Fd1I8=$A_A__A__>0;
                if ($Fd1I8) {
                    self::setReturnToday($A__AAA__,$A_A_____,$A_A__A__);
                }
                $Fd11i=$Fd11i+1;
                goto L78982;
            }
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]='neq';
            $Fd1zAvPvPI8[]=date("Y-m-d");
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['uniacid']=UNIACID;
            $Fd1zAvPI9['return_type']=5;
            $Fd1zAvPI9['type']=2;
            $Fd1zAvPI9['status']=0;
            $Fd1zAvPI9['sdate']=$Fd1zAvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA['sdate']=$A_A_____;
            Db::name("bbfx_return_item")->where($Fd1zAvPI9)->update($Fd1zAvPIA);
        }
        L80277:
        $Fd1I8=(bool)empty($A__A__AA['release_method']);
        $Fd1I9=!$Fd1I8;
        if ($Fd1I9) {
            $Fd1I8=(bool)in_array(0,$A__A__AA['release_method']);
        }
        if ($Fd1I8) {
            $Fd1zAvPvPvPI8=array();
            $Fd1zAvPvPvPI8[]=1;
            $Fd1zAvPvPvPI8[]=2;
            $Fd1zAvPvPI9=array();
            $Fd1zAvPvPI9[]='in';
            $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
            $Fd1zAvPvPIA=array();
            $Fd1zAvPvPIA[]='neq';
            $Fd1zAvPvPIA[]=date("Y-m-d");
            $Fd1zAvPIB=array();
            $Fd1zAvPIB['uniacid']=UNIACID;
            $Fd1zAvPIB['return_type']=$Fd1zAvPvPI9;
            $Fd1zAvPIB['status']=0;
            $Fd1zAvPIB['sdate']=$Fd1zAvPvPIA;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPIB)->limit(0,$A__A_AAA)->select();
            $A__AA___=$Fd1tII8;
            $Fd1I8=!empty($A__AA___);
            if ($Fd1I8) {
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($A__AA___ as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
                $Fd11i=0;
                L81503:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L81980;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A__AA_AA[$Fd11i];
                $A__AA_AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$A__AA_AA];
                $A__AAA__=$Fd1tII8;
                self::setReturnToday($A__AAA__,date("Y-m-d"));
                $Fd11i=$Fd11i+1;
                goto L81503;
            }
            L81980:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8[]='<';
            $Fd1zAvPI8[]=time();
            $Fd1zAI9=array();
            $Fd1zAI9['uniacid']=UNIACID;
            $Fd1zAI9['return_type']=4;
            $Fd1zAI9['status']=0;
            $Fd1zAI9['ntime']=$Fd1zAvPI8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI9;
            $A__A_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($A__A_AA_)->order("ntime asc")->limit(0,$A__A_AAA)->select();
            $A__AA___=$Fd1tII8;
            $Fd1I8=!empty($A__AA___);
            if(!($Fd1I8))goto L83761;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A__AA___ as $A__AA_AA=>$A__AAA__){$Fd1Ec1[$A__AA_AA]=$A__AAA__;};
            $Fd11i=0;
            L82677:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L83761;
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A__AA_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__AA_AA[$Fd11i];
            $A__AA_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A__AA_AA];
            $A__AAA__=$Fd1tII8;
            self::setReturnToday($A__AAA__);
            $Fd11i=$Fd11i+1;
            goto L82677;
        }
        L83761:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[652];
        $GLOBALS["Ox9250"]=$Ox9591[652];
        $GLOBALS["Ox9658"]=$Ox3350[652];
        $Fd1U=isset($Fd1Rtximx);
        if ($Fd1U) {
            return $Fd1Rtxim;
        }
        $Fd1U=isset($Fd1Trxim);
        if ($Fd1U) {
            throw $Fd1Trxim;
        }
        $Fd1U=isset($Fd1Texim);
        if ($Fd1U) {
            $Fd1Teximx=1;
            throw $Fd1Texim;
        }
        return $A__A_A_A;
}public static function signRelease($A_A_A_A_,$A_A_A_AA=1)
{
        $__xend_args=array($A_A_A_A_,$A_A_A_AA)+func_get_args();
        $A_A_A_A_=$__xend_args[0];
        $A_A_A_AA=$__xend_args[1];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_A__AA_=$Fd1tII8;
        $Fd1I8=$A_A__AA_['status']!=1;
        $Fd1I9=(bool)$Fd1I8;
        if (!$Fd1I9) {
            $Fd1I9=(bool)empty($A_A__AA_['release_method']);
        }
        $Fd1IA=(bool)$Fd1I9;
        if (!$Fd1IA) {
            $Fd1IA=(bool)in_array(0,$A_A__AA_['release_method']);
        }
        $Fd1IB=(bool)$Fd1IA;
        if (!$Fd1IB) {
            $Fd1IB=(bool)in_array(3,$A_A__AA_['release_method']);
        }
        if ($Fd1IB) {
            return __json(0,'未开启功能');
        }
        $Fd1I8=$A_A_A_AA==1;
        if ($Fd1I8) {
            $Fd1I8=!in_array(1,$A_A__AA_['release_method']);
            if(!($Fd1I8))goto L85958;
            return __json(0,'未开启签到释放');
        }
        L85958:
        $Fd1I8=$A_A_A_AA==2;
        if ($Fd1I8) {
            $Fd1I8=!in_array(2,$A_A__AA_['release_method']);
            if(!($Fd1I8))goto L86408;
            return __json(0,'未开启分享释放');
        }
        L86408:
        $Fd1I8=$A_A_A_AA==4;
        if ($Fd1I8) {
            $Fd1I8=!in_array(4,$A_A__AA_['release_method']);
            if(!($Fd1I8))goto L86861;
            return __json(0,'未开启看视频释放');
        }
        L86861:
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=2;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='in';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['uniacid']=UNIACID;
        $Fd1zAvPIA['return_type']=$Fd1zAvPvPI9;
        $Fd1zAvPIA['user_id']=$A_A_A_A_;
        $Fd1zAvPIA['status']=0;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPIA)->where(function($A_A_AA__){$Fd1BuEt18=array();$Fd1BuEt18[]=12;$Fd1BuEt18[]=17;$Fd1BuEt18[]=14;$Fd1BuEt18[]=10;$Fd1BuEt18[]=12;$A_A_AA__->where('sdate','<>',date("Y-m-d"))->whereOr('sdate','NULL');})->select();
        $A_A__AAA=$Fd1tII8;
        $Fd1I8=!empty($A_A__AAA);
        if ($Fd1I8) {
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A_A__AAA as $A_A_A___=>$A_A_A__A){$Fd1Ec1[$A_A_A___]=$A_A_A__A;};
            $Fd11i=0;
            L87893:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L88356;
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A_A_A___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_A___[$Fd11i];
            $A_A_A___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A_A_A___];
            $A_A_A__A=$Fd1tII8;
            self::setReturnToday($A_A_A__A);
            $Fd11i=$Fd11i+1;
            goto L87893;
        }
        L88356:
        self::completeConditionRelease($A_A_A_A_);
        return __json(1,'操作成功');
}public static function checkRelease($A_A_AAA_)
{
        $__xend_args=array($A_A_AAA_)+func_get_args();
        $A_A_AAA_=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_A_AA_A=$Fd1tII8;
        $Fd1I8=$A_A_AA_A['status']!=1;
        $Fd1I9=(bool)$Fd1I8;
        if (!$Fd1I9) {
            $Fd1I9=(bool)empty($A_A_AA_A['release_method']);
        }
        $Fd1IA=(bool)$Fd1I9;
        if (!$Fd1IA) {
            $Fd1IA=(bool)in_array(0,$A_A_AA_A['release_method']);
        }
        if ($Fd1IA) {
            return true;
        }
        $Fd1U=in_array(1,$A_A_AA_A['release_method']);
        if ($Fd1U) {
            $Fd1U=Signin::isSign($A_A_AAA_);
            if(!($Fd1U))goto L89727;
            return true;
        }
        L89727:
        $Fd1U=in_array(2,$A_A_AA_A['release_method']);
        if ($Fd1U) {
            $Fd1U=User::isTodayShare($A_A_AAA_);
            if(!($Fd1U))goto L90157;
            return true;
        }
        L90157:
        $Fd1U=in_array(4,$A_A_AA_A['release_method']);
        if ($Fd1U) {
            $Fd1U=User::isTodaySeeVideo($A_A_AAA_);
            if(!($Fd1U))goto L90587;
            return true;
        }
        L90587:
        return false;
}public static function setReturnToday($AA___AAA,$AA__A___="",$AA__A__A=0)
{
        $__xend_args=array($AA___AAA,$AA__A___,$AA__A__A)+func_get_args();
        $AA___AAA=$__xend_args[0];
        $AA__A___=$__xend_args[1];
        $AA__A__A=$__xend_args[2];
        $Fd1BuEt20=array();
        $Fd1BuEt20[]=12;
        $Fd1BuEt20[]=9;
        $Fd1BuEt20[]=18;
        $Fd1BuEt20[]=7;
        $Fd1BuEt20[]=14;
        global $_W;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_A_AAAA=$Fd1tII8;
        $Fd1I8=!is_array($AA___AAA);
        if (!($Fd1I8)) {
            unset($Fd1tII8);
            $Fd1tII8=intval($AA___AAA);
            $A_AA____=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['status']=0;
            $Fd1zAvPI8['id']=$A_AA____;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
            $AA___AAA=$Fd1tII8;
        } else {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->value("status");
            $AA___AAA['status']=$Fd1tII8;
        }
        $Fd1I9=(bool)empty($AA___AAA);
        if (!$Fd1I9) {
            $Fd1I8=$AA___AAA['status']==1;
            $Fd1I9=(bool)$Fd1I8;
        }
        $Fd1ID=(bool)$Fd1I9;
        if (!$Fd1ID) {
            $Fd1IA=!self::isTodayComplete($AA___AAA['user_id'],true);
            $Fd1IC=(bool)$Fd1IA;
            if ($Fd1IC) {
                $Fd1IB=$AA___AAA['return_type']!=5;
                $Fd1IC=(bool)$Fd1IB;
            }
            $Fd1ID=(bool)$Fd1IC;
        }
        if ($Fd1ID) {
            return false;
        }
        unset($Fd1tII8);
        $Fd1tII8=intval($AA___AAA['day']);
        $A_AA___A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=iunserializer($AA___AAA['rule']);
        $A_AA__A_=$Fd1tII8;
        $Fd1OiRy436=5851;
        $Fd1I8=$AA___AAA['return_type']==4;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=!empty($A_AA__A_);
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            $Fd1OiRy436=$Fd1BuEt20[2]*$Fd1BuEt20[1];
            goto L93324;
        }
        $Fd1I8=$AA___AAA['return_type']==5;
        if ($Fd1I8) {
            $Fd1OiRy436=$Fd1BuEt20[2]*$Fd1BuEt20[0];
            goto L93324;
        }
        $Fd1OiRy436=$Fd1BuEt20[3]*$Fd1BuEt20[1];
        L93324:
        $Fd1I8=16*8;
        $Fd1I9=$Fd1I8+34;
        $Fd1IA=$Fd1OiRy436==$Fd1I9;
        if ($Fd1IA) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            $Fd1zAvPI8['item_type']=1;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->count();
            $A_AA__AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=intval($A_AA__AA);
            $A_AA__AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_AA_A__=$Fd1tII8;
            $Fd1I8=$A_AA__AA<$A_AA___A;
            if(!($Fd1I8))goto L97814;
            $Fd1I8=$A_AA__AA>0;
            if ($Fd1I8) {
                $Fd1I8=$A_AA__AA-1;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_AA_A_A=$Fd1tII8;
                goto L94250;
            }
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_AA_A_A=$Fd1tII8;
            L94250:
            $Fd1I8=!empty($A_AA__A_[$A_AA_A_A]);
            if(!($Fd1I8))goto L97814;
            unset($Fd1tII8);
            $Fd1tII8=round($A_AA__A_[$A_AA_A_A],2);
            $A_AA_A__=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$AA___AAA['user_id'];
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $A_AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($A_AA_AA_);
            $A_AA_AA_=$Fd1tII8;
            $Fd1I8=$A_AA_AA_+$A_AA_A__;
            $Fd1I9=$Fd1I8>$AA___AAA['total'];
            if(!($Fd1I9))goto L97814;
            $Fd1I8=$AA___AAA['total']-$A_AA_AA_;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A_AA_A__=$Fd1tII8;
            goto L97814;
        }
        $Fd1I8=17*3;
        $Fd1I9=$Fd1I8+165;
        $Fd1IA=$Fd1OiRy436==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=$AA__A__A;
            $A_AA_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=intval($A_A_AAAA['achievement_return_limit']);
            $A_AA_AAA=$Fd1tII8;
            $Fd1I8=$A_AA_AAA>0;
            if ($Fd1I8) {
                $Fd1vPI8=$A_AA_AAA/100;
                $Fd1vPI9=$AA__A__A*$Fd1vPI8;
                unset($Fd1tIIA);
                $Fd1tIIA=round($Fd1vPI9,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_AAA___=$Fd1tII8;
                $Fd1I8=$A_AA_A__>$A_AAA___;
                if(!($Fd1I8))goto L95943;
                unset($Fd1tII8);
                $Fd1tII8=$A_AAA___;
                $A_AA_A__=$Fd1tII8;
            }
            L95943:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$AA___AAA['user_id'];
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $A_AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($A_AA_AA_);
            $A_AA_AA_=$Fd1tII8;
            $Fd1I8=$A_AA_AA_+$A_AA_A__;
            if ($Fd1I8>$AA___AAA['total']) {
                $Fd1I8=$AA___AAA['total']-$A_AA_AA_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_AA_A__=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=round($A_AA_A__,2);
            $A_AA_A__=$Fd1tII8;
            goto L97814;
        }
        $Fd1I8=1*10;
        $Fd1I9=$Fd1I8+53;
        $Fd1IA=$Fd1OiRy436==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA___AAA['total']);
            $A_AAA__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($AA___AAA['daily']);
            $A_AAA_A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$AA___AAA['user_id'];
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $A_AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=floatval($A_AA_AA_);
            $A_AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_AAA_A_;
            $A_AA_A__=$Fd1tII8;
            $Fd1I8=$A_AA_AA_+$A_AAA_A_;
            if ($Fd1I8>$A_AAA__A) {
                $Fd1I8=$A_AAA__A-$A_AA_AA_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_AA_A__=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=round($A_AA_A__,2);
            $A_AA_A__=$Fd1tII8;
        }
        L97814:
        unset($Fd1tII8);
        $Fd1tII8=time();
        $A_AAA_AA=$Fd1tII8;
        $Fd1OiRy438=5850;
        $Fd1I8=!empty($AA__A___);
        if ($Fd1I8) {
            $Fd1OiRy438=$Fd1BuEt20[2]*$Fd1BuEt20[2];
            goto L98078;
        }
        $Fd1OiRy438=$Fd1BuEt20[0]*$Fd1BuEt20[0];
        L98078:
        $Fd1I8=13*8;
        $Fd1I9=$Fd1I8+40;
        $Fd1IA=$Fd1OiRy438==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AA__A___=$Fd1tII8;
            goto L98401;
        }
        $Fd1I8=10*3;
        $Fd1I9=$Fd1I8+294;
        $Fd1IA=$Fd1OiRy438==$Fd1I9;
        L98401:
        $Fd1zAvPI8=array();
        $Fd1zAvPI8["uniacid"]=UNIACID;
        $Fd1zAvPI8["pid"]=$AA___AAA['id'];
        $Fd1zAvPI8["sdate"]=$AA__A___;
        $Fd1zAvPI8["type"]=$AA___AAA['type'];
        $Fd1zAvPI8["item_type"]=1;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->find();
        $A_AAAA__=$Fd1tII8;
        $Fd1I8=!empty($A_AAAA__);
        if ($Fd1I8) {
            return false;
        }
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[954]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[954]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[954]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[954]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[954]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[954]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=954;
        $GLOBALS["Ox9250"]="Fd1Texr9";
        $GLOBALS["Ox9658"]="0xT_____7";
        Db::startTrans();
        $Fd1zAI8=array();
        $Fd1zAI8["uniacid"]=UNIACID;
        $Fd1zAI8["user_id"]=$AA___AAA['user_id'];
        $Fd1zAI8["pid"]=$AA___AAA['id'];
        $Fd1zAI8["sdate"]=$AA__A___;
        $Fd1zAI8["money"]=$A_AA_A__;
        $Fd1zAI8["type"]=$AA___AAA['type'];
        $Fd1zAI8["item_type"]=1;
        $Fd1zAI8["status"]=1;
        $Fd1zAI8["dztime"]=$A_AAA_AA;
        $Fd1zAI8["createtime"]=$A_AAA_AA;
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A_AAAA_A=$Fd1tII8;
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[955]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[955]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[955]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[955]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[955]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[955]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=955;
        $GLOBALS["Ox9250"]="Fd1Texra";
        $GLOBALS["Ox9658"]="0xT_____6";
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($A_AAAA_A);
        $A_AA____=$Fd1tII8;
        if ($A_AA____) {
            $Fd1zAI8=array();
            $Fd1zAI8['sdate']=$AA__A___;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_AAAAA_=$Fd1tII8;
            $Fd1I8=$AA___AAA['return_type']==4;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=intval(date("m",$AA___AAA['ntime']));
                $A_AAAAAA=$Fd1tII8;
                $Fd1vPI8=date("Y-m-d H:i:s",$AA___AAA['ntime']) . " +1 month";
                unset($Fd1tII9);
                $Fd1tII9=strtotime($Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA______=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=intval(date("m",$AA______));
                $AA_____A=$Fd1tII8;
                $Fd1I8=$AA_____A-$A_AAAAAA;
                if ($Fd1I8>1) {
                    $Fd1vPI8=date("Y-m-01 00:01:00",$AA______) . " -1 day";
                    unset($Fd1tII9);
                    $Fd1tII9=strtotime($Fd1vPI8);
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tII9;
                    $AA______=$Fd1tII8;
                }
                unset($Fd1tII8);
                $Fd1tII8=$AA______;
                $A_AAAAA_['ntime']=$Fd1tII8;
                goto L103133;
            }
            $Fd1vPI8=date("Y-m-d H:i:s") . " +1 day";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A_AAAAA_['ntime']=$Fd1tII8;
            L103133:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA___AAA['id'];
            Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($A_AAAAA_);
            unset($Fd1tII8);
            $Fd1tII8=$A_AA____;
            $A_AAAA_A['id']=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum('money');
            $AA____A_=$Fd1tII8;
            $Fd1I8=$AA___AAA['return_type']==5;
            if ($Fd1I8) {
                $Fd1I8=$AA____A_>=$AA___AAA['total'];
                if(!($Fd1I8))goto L104861;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA___AAA['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L104861;
            }
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['pid']=$AA___AAA['id'];
            $Fd1zAvPI8['item_type']=1;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->count();
            $A_AA__AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=intval($A_AA__AA);
            $A_AA__AA=$Fd1tII8;
            $Fd1I8=$A_AA__AA>=$A_AA___A;
            $Fd1IA=(bool)$Fd1I8;
            if (!$Fd1IA) {
                $Fd1I9=$AA____A_>=$AA___AAA['total'];
                $Fd1IA=(bool)$Fd1I9;
            }
            if ($Fd1IA) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA___AAA['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            }
            L104861:
            $Fd1I8=$A_AAAA_A['type']==1;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$A_A_AAAA['base']['texts']['balance'];
                $AA____AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1;
                $AA___A__=$Fd1tII8;
                goto L105306;
            }
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AAAA['base']['texts']['score'];
            $AA____AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=2;
            $AA___A__=$Fd1tII8;
            L105306:
            $Fd1I8=$A_AAAA_A['money']>0;
            if(!($Fd1I8))goto L106790;
            User::setUserMoney($A_AAAA_A['user_id'],$A_AAAA_A['money'],$AA___A__,10,$AA____AA,$A_AAAA_A);
            self::autoTixian($A_AAAA_A);
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($A_AAAA_A['user_id']);
            $AA___A_A=$Fd1tII8;
            $Fd1I8=$AA___A_A['sup_uid']>0;
            $Fd1IA=(bool)$Fd1I8;
            if ($Fd1IA) {
                $Fd1I9=$AA___AAA['return_type']!=5;
                $Fd1IA=(bool)$Fd1I9;
            }
            if(!($Fd1IA))goto L106790;
            self::setTeamRewardLayer($AA___A_A['sup_uid'],$A_AAAA_A['money'],$A_AAAA_A);
            self::zhituiAccelerate($A_AAAA_A);
            self::jiandanAccelerate($A_AAAA_A);
            self::pingjiAccelerate($A_AAAA_A);
        }
        L106790:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[955];
        $GLOBALS["Ox9250"]=$Ox9591[955];
        $GLOBALS["Ox9658"]=$Ox3350[955];
        $Fd1U=isset($Fd1Trxra);
        if ($Fd1U) {
            $Fd1Texr9=$Fd1Trxra;
            goto L107419;
        }
        $Fd1U=isset($Fd1Texra);
        if ($Fd1U) {
            $Fd1Texrax=1;
            $Fd1Texr9=$Fd1Texra;
            goto L107419;
        }
        Db::commit();
        goto L107968;
        L107419:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[954];
        $GLOBALS["Ox9250"]=$Ox9591[954];
        $GLOBALS["Ox9658"]=$Ox3350[954];
        $Fd1I8=$Fd1Texr9 instanceof \Exception;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Texr9;
            $AA___AA_=$Fd1tII8;
            unset($Fd1Texr9);
            Db::rollback();
        }
        L107968:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[954];
        $GLOBALS["Ox9250"]=$Ox9591[954];
        $GLOBALS["Ox9658"]=$Ox3350[954];
        $Fd1U=isset($Fd1Trxr9);
        if ($Fd1U) {
            throw $Fd1Trxr9;
        }
        $Fd1U=isset($Fd1Texr9);
        if ($Fd1U) {
            $Fd1Texr9x=1;
            throw $Fd1Texr9;
        }
        return;
}public static function setTeamRewardLayer($AA_A__A_,$AA_A__AA,$AA_A_A__,$AA_A_A_A=1)
{
        $__xend_args=array($AA_A__A_,$AA_A__AA,$AA_A_A__,$AA_A_A_A)+func_get_args();
        $AA_A__A_=$__xend_args[0];
        $AA_A__AA=$__xend_args[1];
        $AA_A_A__=$__xend_args[2];
        $AA_A_A_A=$__xend_args[3];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA__A_A_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=intval($AA__A_A_['team_reward_layer']);
        $AA__A_AA=$Fd1tII8;
        $Fd1I8=$AA__A_A_['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        if (!$Fd1IA) {
            $Fd1I9=$AA__A_AA<=0;
            $Fd1IA=(bool)$Fd1I9;
        }
        $Fd1IC=(bool)$Fd1IA;
        if (!$Fd1IC) {
            $Fd1IB=$AA__A_A_['type']!=2;
            $Fd1IC=(bool)$Fd1IB;
        }
        if ($Fd1IC) {
            return __json(0,'未开启功能');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($AA_A__A_);
        $AA__AA__=$Fd1tII8;
        $Fd1U=empty($AA__AA__);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        $Fd1I8=$AA__AA__['is_distributor']==1;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$AA__AA__['distributor_status']==1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['return_type']=2;
            $Fd1zAvPI8['user_id']=$AA__AA__['id'];
            $Fd1zAvPI8['status']=0;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->find();
            $AA__AA_A=$Fd1tII8;
            $Fd1I8=!empty($AA__AA_A);
            if(!($Fd1I8))goto L114062;
            unset($Fd1tII8);
            $Fd1tII8=self::isTodayComplete($AA__AA__['id']);
            $AA__AAA_=$Fd1tII8;
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$AA__AA__['id'];
            $Fd1zAI8["pid"]=$AA__AA_A['id'];
            $Fd1zAI8["sdate"]=$AA_A_A__['sdate'];
            $Fd1zAI8["money"]=$AA_A__AA;
            $Fd1zAI8["type"]=$AA__AA_A['type'];
            $Fd1zAI8["item_type"]=3;
            $Fd1zAI8["item_id"]=$AA_A_A__['id'];
            $Fd1zAI8["status"]=0;
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AA__AAAA=$Fd1tII8;
            if ($AA__AAA_) {
                unset($Fd1tII8);
                $Fd1tII8=1;
                $AA__AAAA['status']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=time();
                $AA__AAAA['dztime']=$Fd1tII8;
            }
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[1050]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[1050]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[1050]=$Fd1tII8;
                goto L112218;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1050]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1050]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1050]=$Fd1tII8;
            L112218:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=1050;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Texuz";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT_____8";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($AA__AAAA);
            $AA_A____=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_A____;
            $AA__AAAA['id']=$Fd1tII8;
            if ($AA__AAA_) {
                User::setUserMoney($AA__AAAA['user_id'],$AA__AAAA['money'],$AA__AA_A['type'],55,'团队层数',$AA__AAAA);
                self::autoTixian($AA__AAAA);
            }
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[1050];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[1050];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[1050];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trxuz);
            if ($Fd1U) {
                throw $Fd1Trxuz;
            }
            $Fd1U=isset($Fd1Texuz);
            if(!($Fd1U))goto L114062;
            $Fd1Texuzx=1;
            throw $Fd1Texuz;
        }
        L114062:
        $Fd1oB4=$AA_A_A_A;
        $Fd1oB5=$AA_A_A_A+1;
        $AA_A_A_A=$Fd1oB5;
        $Fd1I8=$AA__A_AA>$AA_A_A_A;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$AA__AA__['sup_uid']>0;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            $Fd1GiWg=self::setTeamRewardLayer($AA__AA__['sup_uid'],$AA_A__AA,$AA_A_A__,$AA_A_A_A);
            return $Fd1GiWg;
        }
        return __json(1,'操作成功');
}public static function isTodayComplete($AA_A_AAA,$AA_AA___=false)
{
        $__xend_args=array($AA_A_AAA,$AA_AA___)+func_get_args();
        $AA_A_AAA=$__xend_args[0];
        $AA_AA___=$__xend_args[1];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA_A_AA_=$Fd1tII8;
        $Fd1I8=(bool)empty($AA_A_AA_['release_method']);
        $Fd1I9=!$Fd1I8;
        if ($Fd1I9) {
            $Fd1I8=(bool)in_array(0,$AA_A_AA_['release_method']);
        }
        if ($Fd1I8) {
            return true;
        }
        $Fd1I8=(bool)in_array(1,$AA_A_AA_['release_method']);
        if ($Fd1I8) {
            $Fd1I8=(bool)Signin::isTodaySign($AA_A_AAA);
        }
        if ($Fd1I8) {
            return true;
        }
        $Fd1I8=(bool)in_array(2,$AA_A_AA_['release_method']);
        if ($Fd1I8) {
            $Fd1I8=(bool)User::isTodayShare($AA_A_AAA);
        }
        if ($Fd1I8) {
            return true;
        }
        $Fd1I9=(bool)in_array(3,$AA_A_AA_['release_method']);
        if ($Fd1I9) {
            $Fd1I8=!$AA_AA___;
            $Fd1I9=(bool)$Fd1I8;
        }
        if ($Fd1I9) {
            return true;
        }
        $Fd1I8=(bool)in_array(4,$AA_A_AA_['release_method']);
        if ($Fd1I8) {
            $Fd1I8=(bool)User::isTodaySeeVideo($AA_A_AAA);
        }
        if ($Fd1I8) {
            return true;
        }
        return false;
}public static function completeConditionRelease($AAA__A_A)
{
        $__xend_args=array($AAA__A_A)+func_get_args();
        $AAA__A_A=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 00:00:00"));
        $AA_AA__A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 23:59:59"));
        $AA_AA_A_=$Fd1tII8;
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=$AA_AA__A;
        $Fd1zAvPvPvPI8[]=$AA_AA_A_;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='between';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['uniacid']=UNIACID;
        $Fd1zAvPIA['user_id']=$AAA__A_A;
        $Fd1zAvPIA['type']=1;
        $Fd1zAvPIA['status']=0;
        $Fd1zAvPIA['createtime']=$Fd1zAvPvPI9;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPIA)->select();
        $AA_AA_AA=$Fd1tII8;
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=$AA_AA__A;
        $Fd1zAvPvPvPI8[]=$AA_AA_A_;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='between';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['uniacid']=UNIACID;
        $Fd1zAvPIA['user_id']=$AAA__A_A;
        $Fd1zAvPIA['type']=2;
        $Fd1zAvPIA['status']=0;
        $Fd1zAvPIA['createtime']=$Fd1zAvPvPI9;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPIA)->select();
        $AA_AAA__=$Fd1tII8;
        $Fd1I8=!empty($AA_AA_AA);
        if ($Fd1I8) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['type']=1;
            $Fd1zAvPI8['user_id']=$AAA__A_A;
            $Fd1zAvPI8['status']=0;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->field("id,type,user_id,total")->select();
            $AA_AAA_A=$Fd1tII8;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA_AAA_A as $AA_AAAA_){$Fd1Ec1[]=$AA_AAAA_;};
            $Fd11i=0;
            L119156:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if ($Fd1I8) {
                $Fd11Key=array_keys($Fd1Ec1);
                $Fd11Key=$Fd11Key[$Fd11i];
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$Fd11Key];
                $AA_AAAA_=$Fd1tII8;
                unset($Fd1Ec2);
                $Fd1Ec2=array();
                foreach($AA_AA_AA as &$AA_AAAAA){$Fd1Ec2[]=&$AA_AAAAA;};
                if (is_array($AA_AA_AA)) {
                    unset($Fd1tII8);
                    $Fd1tII8=&$Fd1Ec2;
                    $AA_AA_AA=&$Fd1tII8;
                }
                $Fd12i=0;
                L119790:
                $Fd1I8=$Fd12i<count($Fd1Ec2);
                if ($Fd1I8) {
                    $Fd12Key=array_keys($Fd1Ec2);
                    $Fd12Key=$Fd12Key[$Fd12i];
                    unset($Fd1tII8);
                    $Fd1tII8=&$Fd1Ec2[$Fd12Key];
                    $AA_AAAAA=&$Fd1tII8;
                    $Fd1I8=$AA_AAAAA['status']==1;
                    if ($Fd1I8) {
                        unset($Fd1tII8);
                        $Fd1tII8="加速奖";
                        $AAA_____=$Fd1tII8;
                        $Fd1I8=$AA_AAAAA['item_type']==52;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="直推加速";
                            $AAA_____=$Fd1tII8;
                            goto L121508;
                        }
                        $Fd1I8=$AA_AAAAA['item_type']==53;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="见单加速";
                            $AAA_____=$Fd1tII8;
                            goto L121508;
                        }
                        $Fd1I8=$AA_AAAAA['item_type']==54;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="平级加速";
                            $AAA_____=$Fd1tII8;
                        }
                        L121508:
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['uniacid']=UNIACID;
                        $Fd1zAvPI8['user_id']=$AA_AAAA_['user_id'];
                        $Fd1zAvPI8['pid']=$AA_AAAA_['id'];
                        $Fd1zAvPI8['status']=1;
                        unset($Fd1tII8);
                        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
                        $AAA____A=$Fd1tII8;
                        $Fd1I8=$AAA____A>=$AA_AAAA_['total'];
                        if ($Fd1I8) {
                            $Fd1zAvPI8=array();
                            $Fd1zAvPI8['id']=$AA_AAAA_['id'];
                            $Fd1zAvPI9=array();
                            $Fd1zAvPI9['status']=1;
                            Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                            goto L124156;
                        }
                        unset($Fd1tII8);
                        $Fd1tII8=$AA_AAAAA['money'];
                        $AAA___A_=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=0;
                        $AAA___AA=$Fd1tII8;
                        $Fd1I8=$AAA____A+$AAA___A_;
                        if ($Fd1I8>=$AA_AAAA_['total']) {
                            $Fd1I8=$AA_AAAA_['total']-$AAA____A;
                            unset($Fd1tII9);
                            $Fd1tII9=$Fd1I8;
                            unset($Fd1tII8);
                            $Fd1tII8=$Fd1tII9;
                            $AAA__A__=$Fd1tII8;
                            unset($Fd1tII8);
                            $Fd1tII8=1;
                            $AAA___AA=$Fd1tII8;
                            goto L123026;
                        }
                        unset($Fd1tII8);
                        $Fd1tII8=$AAA___A_;
                        $AAA__A__=$Fd1tII8;
                        L123026:
                        unset($Fd1tII8);
                        $Fd1tII8=1;
                        $AA_AAAAA['status']=$Fd1tII8;
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['id']=$AA_AAAAA['id'];
                        $Fd1zAvPI9=array();
                        $Fd1zAvPI9['status']=1;
                        $Fd1zAvPI9['dztime']=time();
                        $Fd1zAvPI9['money']=$AAA__A__;
                        $Fd1zAvPI9['pid']=$AA_AAAA_['id'];
                        Db::name("bbfx_return_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                        User::setUserMoney($AA_AAAA_['user_id'],$AAA__A__,$AA_AAAA_['type'],$AA_AAAAA['item_type'],$AAA_____,$AA_AAAAA);
                        unset($Fd1tII8);
                        $Fd1tII8=$AAA__A__;
                        $AA_AAAAA['money']=$Fd1tII8;
                        self::autoTixian($AA_AAAAA);
                        $Fd1I8=$AAA___AA==1;
                        if(!($Fd1I8))goto L124110;
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['id']=$AA_AAAA_['id'];
                        $Fd1zAvPI9=array();
                        $Fd1zAvPI9['status']=1;
                        Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                        goto L124156;
                    }
                    L124110:
                    $Fd12i=$Fd12i+1;
                    goto L119790;
                }
                L124156:
                unset($AA_AAAAA);
                $Fd11i=$Fd11i+1;
                goto L119156;
            }
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA_AA_AA as $AA_AAAAA){$Fd1Ec1[]=$AA_AAAAA;};
            $Fd11i=0;
            L124342:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L125073;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $AA_AAAAA=$Fd1tII8;
            $Fd1I8=$AA_AAAAA['status']!=1;
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_AAAAA['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                $Fd1zAvPI9['dztime']=time();
                Db::name("bbfx_return_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            }
            $Fd11i=$Fd11i+1;
            goto L124342;
        }
        L125073:
        $Fd1I8=!empty($AA_AAA__);
        if ($Fd1I8) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['type']=2;
            $Fd1zAvPI8['user_id']=$AAA__A_A;
            $Fd1zAvPI8['status']=0;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->field("id,type,user_id,total")->select();
            $AA_AAA_A=$Fd1tII8;
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA_AAA_A as $AA_AAAA_){$Fd1Ec1[]=$AA_AAAA_;};
            $Fd11i=0;
            L125777:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if ($Fd1I8) {
                $Fd11Key=array_keys($Fd1Ec1);
                $Fd11Key=$Fd11Key[$Fd11i];
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$Fd11Key];
                $AA_AAAA_=$Fd1tII8;
                unset($Fd1Ec2);
                $Fd1Ec2=array();
                foreach($AA_AAA__ as &$AA_AAAAA){$Fd1Ec2[]=&$AA_AAAAA;};
                if (is_array($AA_AAA__)) {
                    unset($Fd1tII8);
                    $Fd1tII8=&$Fd1Ec2;
                    $AA_AAA__=&$Fd1tII8;
                }
                $Fd12i=0;
                L126411:
                $Fd1I8=$Fd12i<count($Fd1Ec2);
                if ($Fd1I8) {
                    $Fd12Key=array_keys($Fd1Ec2);
                    $Fd12Key=$Fd12Key[$Fd12i];
                    unset($Fd1tII8);
                    $Fd1tII8=&$Fd1Ec2[$Fd12Key];
                    $AA_AAAAA=&$Fd1tII8;
                    $Fd1I8=$AA_AAAAA['status']==1;
                    if ($Fd1I8) {
                        unset($Fd1tII8);
                        $Fd1tII8="加速奖";
                        $AAA_____=$Fd1tII8;
                        $Fd1I8=$AA_AAAAA['item_type']==52;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="直推加速";
                            $AAA_____=$Fd1tII8;
                            goto L128129;
                        }
                        $Fd1I8=$AA_AAAAA['item_type']==53;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="见单加速";
                            $AAA_____=$Fd1tII8;
                            goto L128129;
                        }
                        $Fd1I8=$AA_AAAAA['item_type']==54;
                        if ($Fd1I8) {
                            unset($Fd1tII8);
                            $Fd1tII8="平级加速";
                            $AAA_____=$Fd1tII8;
                        }
                        L128129:
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['uniacid']=UNIACID;
                        $Fd1zAvPI8['user_id']=$AA_AAAA_['user_id'];
                        $Fd1zAvPI8['pid']=$AA_AAAA_['id'];
                        $Fd1zAvPI8['status']=1;
                        unset($Fd1tII8);
                        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
                        $AAA____A=$Fd1tII8;
                        $Fd1I8=$AAA____A>=$AA_AAAA_['total'];
                        if ($Fd1I8) {
                            $Fd1zAvPI8=array();
                            $Fd1zAvPI8['id']=$AA_AAAA_['id'];
                            $Fd1zAvPI9=array();
                            $Fd1zAvPI9['status']=1;
                            Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                            goto L130646;
                        }
                        unset($Fd1tII8);
                        $Fd1tII8=$AA_AAAAA['money'];
                        $AAA___A_=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=0;
                        $AAA___AA=$Fd1tII8;
                        $Fd1I8=$AAA____A+$AAA___A_;
                        if ($Fd1I8>=$AA_AAAA_['total']) {
                            $Fd1I8=$AA_AAAA_['total']-$AAA____A;
                            unset($Fd1tII9);
                            $Fd1tII9=$Fd1I8;
                            unset($Fd1tII8);
                            $Fd1tII8=$Fd1tII9;
                            $AAA__A__=$Fd1tII8;
                            unset($Fd1tII8);
                            $Fd1tII8=1;
                            $AAA___AA=$Fd1tII8;
                            goto L129647;
                        }
                        unset($Fd1tII8);
                        $Fd1tII8=$AAA___A_;
                        $AAA__A__=$Fd1tII8;
                        L129647:
                        unset($Fd1tII8);
                        $Fd1tII8=1;
                        $AA_AAAAA['status']=$Fd1tII8;
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['id']=$AA_AAAAA['id'];
                        $Fd1zAvPI9=array();
                        $Fd1zAvPI9['status']=1;
                        $Fd1zAvPI9['dztime']=time();
                        $Fd1zAvPI9['money']=$AAA__A__;
                        $Fd1zAvPI9['pid']=$AA_AAAA_['id'];
                        Db::name("bbfx_return_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                        User::setUserMoney($AA_AAAA_['user_id'],$AAA__A__,$AA_AAAA_['type'],$AA_AAAAA['item_type'],$AAA_____,$AA_AAAAA);
                        $Fd1I8=$AAA___AA==1;
                        if(!($Fd1I8))goto L130600;
                        $Fd1zAvPI8=array();
                        $Fd1zAvPI8['id']=$AA_AAAA_['id'];
                        $Fd1zAvPI9=array();
                        $Fd1zAvPI9['status']=1;
                        Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                        goto L130646;
                    }
                    L130600:
                    $Fd12i=$Fd12i+1;
                    goto L126411;
                }
                L130646:
                unset($AA_AAAAA);
                $Fd11i=$Fd11i+1;
                goto L125777;
            }
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA_AAA__ as $AA_AAAAA){$Fd1Ec1[]=$AA_AAAAA;};
            $Fd11i=0;
            L130832:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L131563;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $AA_AAAAA=$Fd1tII8;
            $Fd1I8=$AA_AAAAA['status']!=1;
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_AAAAA['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                $Fd1zAvPI9['dztime']=time();
                Db::name("bbfx_return_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            }
            $Fd11i=$Fd11i+1;
            goto L130832;
        }
        L131563:
        return __json(1,'操作成功');
}public static function zhituiAccelerate($AAAA_A_A)
{
        $__xend_args=array($AAAA_A_A)+func_get_args();
        $AAAA_A_A=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AAA__AA_=$Fd1tII8;
        $Fd1I8=$AAA__AA_['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$AAA__AA_['is_accelerate']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启功能');
        }
        unset($Fd1tII8);
        $Fd1tII8=$AAA__AA_['accelerate_rule'];
        $AAA__AAA=$Fd1tII8;
        $Fd1U=empty($AAA__AAA);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($Fd1tII8);
        $Fd1tII8=$AAA__AAA['zhitui_reward'];
        $AAA_A___=$Fd1tII8;
        $Fd1U=empty($AAA_A___);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($AAAA_A_A['user_id']);
        $AAA_A__A=$Fd1tII8;
        $Fd1U=empty($AAA_A__A);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($AAA_A__A['sup_uid']);
        $AAA_A_A_=$Fd1tII8;
        $Fd1U=empty($AAA_A_A_);
        if ($Fd1U) {
            return __json(0,'推荐人用户信息错误');
        }
        $Fd1I8=$AAA_A_A_['is_distributor']!=1;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$AAA_A_A_['distributor_status']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $Fd1I8=$AAAA_A_A['type']==2;
        if (!($Fd1I8)) {
            $Fd1vPvPI8="level" . $AAA_A_A_['level'];
            $Fd1I9=round($AAA_A___[$Fd1vPvPI8]['reward_rate_score'],2)/100;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $AAA_A_AA=$Fd1tII8;
        } else {
            $Fd1vPvPI8="level" . $AAA_A_A_['level'];
            $Fd1I9=round($AAA_A___[$Fd1vPvPI8]['reward_rate'],2)/100;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $AAA_A_AA=$Fd1tII8;
        }
        $Fd1I8=$AAA_A_AA*$AAAA_A_A['money'];
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $AAA_AA__=$Fd1tII9;
        $Fd1I8=$AAA_AA__<=0;
        if ($Fd1I8) {
            return __json(0,'未配置直推加速奖励');
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=UNIACID;
        $Fd1zAvPI8['type']=$AAAA_A_A['type'];
        $Fd1zAvPI8['user_id']=$AAA_A_A_['id'];
        $Fd1zAvPI8['status']=0;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->field("id,type,user_id,total")->select();
        $AAA_AA_A=$Fd1tII8;
        $Fd1U=empty($AAA_AA_A);
        if ($Fd1U) {
            return __json(0,'没有返还记录');
        }
        unset($Fd1tII8);
        $Fd1tII8=self::isTodayComplete($AAA_A_A_['id']);
        $AAA_AAA_=$Fd1tII8;
        $Fd1I8=!$AAA_AAA_;
        if ($Fd1I8) {
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$AAA_A_A_['id'];
            $Fd1zAI8["pid"]=0;
            $Fd1zAI8["sdate"]=$AAAA_A_A['sdate'];
            $Fd1zAI8["money"]=$AAA_AA__;
            $Fd1zAI8["type"]=$AAAA_A_A['type'];
            $Fd1zAI8["item_type"]=52;
            $Fd1zAI8["item_id"]=$AAAA_A_A['id'];
            $Fd1zAI8["status"]=0;
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AAA_AAAA=$Fd1tII8;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[1410]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[1410]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[1410]=$Fd1tII8;
                goto L137938;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1410]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1410]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1410]=$Fd1tII8;
            L137938:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=1410;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Tex15a";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT_____9";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($AAA_AAAA);
            $AAAA____=$Fd1tII8;
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[1410];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[1410];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[1410];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trx15a);
            if ($Fd1U) {
                throw $Fd1Trx15a;
            }
            $Fd1U=isset($Fd1Tex15a);
            if(!($Fd1U))goto L144879;
            $Fd1Tex15ax=1;
            throw $Fd1Tex15a;
        } else {
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AAA_AA_A as $AAAA__A_){$Fd1Ec1[]=$AAAA__A_;};
            $Fd11i=0;
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L144879;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $AAAA__A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$AAAA__A_['user_id'];
            $Fd1zAvPI8['pid']=$AAAA__A_['id'];
            $Fd1zAvPI8['status']=1;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $AAAA__AA=$Fd1tII8;
            $Fd1I8=$AAAA__AA>=$AAAA__A_['total'];
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AAAA__A_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L144821;
            }
            $Fd1I8=$AAAA__AA+$AAA_AA__;
            if ($Fd1I8>=$AAAA__A_['total']) {
                $Fd1I8=$AAAA__A_['total']-$AAAA__AA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AAAA_A__=$Fd1tII8;
                $Fd1I8=$AAA_AA__-$AAAA_A__;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AAA_AA__=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AAAA__A_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L141502;
            }
            unset($Fd1tII8);
            $Fd1tII8=$AAA_AA__;
            $AAAA_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AAA_AA__=$Fd1tII8;
            L141502:
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$AAAA__A_['user_id'];
            $Fd1zAI8["pid"]=$AAAA__A_['id'];
            $Fd1zAI8["sdate"]=$AAAA_A_A['sdate'];
            $Fd1zAI8["money"]=$AAAA_A__;
            $Fd1zAI8["type"]=$AAAA__A_['type'];
            $Fd1zAI8["item_type"]=52;
            $Fd1zAI8["item_id"]=$AAAA_A_A['id'];
            $Fd1zAI8["status"]=1;
            $Fd1zAI8["dztime"]=time();
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AAA_AAAA=$Fd1tII8;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[1423]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[1423]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[1423]=$Fd1tII8;
                goto L142669;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1423]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1423]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1423]=$Fd1tII8;
            L142669:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=1423;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Tex15n";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT____10";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($AAA_AAAA);
            $AAAA____=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AAAA____;
            $AAA_AAAA['id']=$Fd1tII8;
            User::setUserMoney($AAA_AAAA['user_id'],$AAA_AAAA['money'],$AAAA__A_['type'],52,'直推加速',$AAA_AAAA);
            self::autoTixian($AAA_AAAA);
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[1423];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[1423];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[1423];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trx15n);
            if ($Fd1U) {
                throw $Fd1Trx15n;
            }
            $Fd1U=isset($Fd1Tex15n);
            if ($Fd1U) {
                $Fd1Tex15nx=1;
                throw $Fd1Tex15n;
            }
            $Fd1I8=$AAA_AA__<=0;
            if(!($Fd1I8))goto L144821;
            goto L144879;
            L144821:
            $Fd11i=$Fd11i+1;
        }
        L144879:
        return __json(1,'操作成功');
}public static function jiandanAccelerate($A_____A_A,$A_____AA_=[],$A_____AAA=[],$A____A___=[],$A____A__A=0)
{
        $__xend_args=array($A_____A_A,$A_____AA_,$A_____AAA,$A____A___,$A____A__A)+func_get_args();
        $A_____A_A=$__xend_args[0];
        $A_____AA_=$__xend_args[1];
        $A_____AAA=$__xend_args[2];
        $A____A___=$__xend_args[3];
        $A____A__A=$__xend_args[4];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AAAA_AA_=$Fd1tII8;
        $Fd1I8=$AAAA_AA_['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$AAAA_AA_['is_accelerate']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启功能');
        }
        unset($Fd1tII8);
        $Fd1tII8=$AAAA_AA_['accelerate_rule'];
        $AAAA_AAA=$Fd1tII8;
        $Fd1U=empty($AAAA_AAA);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($Fd1tII8);
        $Fd1tII8=$AAAA_AAA['jiandan_reward'];
        $AAAAA___=$Fd1tII8;
        $Fd1U=empty($AAAAA___);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        $Fd1U=empty($A_____AA_);
        if ($Fd1U) {
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($A_____A_A['user_id']);
            $AAAAA__A=$Fd1tII8;
            $Fd1U=empty($AAAAA__A);
            if ($Fd1U) {
                return __json(0,'用户信息错误');
            }
            unset($Fd1tII8);
            $Fd1tII8=$AAAAA__A['id'];
            $A_____AAA[]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($AAAAA__A['sup_uid']);
            $A_____AA_=$Fd1tII8;
            $Fd1U=empty($A_____AA_);
            if(!($Fd1U))goto L147733;
            return __json(0,'推荐人用户信息错误');
        } else {
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($A_____AA_['sup_uid']);
            $A_____AA_=$Fd1tII8;
        }
        L147733:
        $Fd1U=in_array($A_____AA_['id'],$A_____AAA);
        if ($Fd1U) {
            return __json(0,'出现死循环');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A_____AA_['id'];
        $A_____AAA[]=$Fd1tII8;
        $Fd1I8=$A_____AA_['is_distributor']==1;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$A_____AA_['distributor_status']==1;
            $Fd1IA=(bool)$Fd1I9;
        }
        $Fd1IC=(bool)$Fd1IA;
        if ($Fd1IC) {
            $Fd1IB=!in_array($A_____AA_['level'],$A____A___);
            $Fd1IC=(bool)$Fd1IB;
        }
        if ($Fd1IC) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['type']=$A_____A_A['type'];
            $Fd1zAvPI8['user_id']=$A_____AA_['id'];
            $Fd1zAvPI8['status']=0;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->field("id,type,user_id,total")->select();
            $AAAAA_A_=$Fd1tII8;
            $Fd1I8=!empty($AAAAA_A_);
            if(!($Fd1I8))goto L158803;
            unset($Fd1tII8);
            $Fd1tII8=$A_____AA_['level'];
            $A____A___[]=$Fd1tII8;
            $Fd1I8=$A_____A_A['type']==2;
            if ($Fd1I8) {
                $Fd1vPvPI8="level" . $A_____AA_['level'];
                unset($Fd1tII9);
                $Fd1tII9=round($AAAAA___[$Fd1vPvPI8]['reward_rate_score'],2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AAAAA_AA=$Fd1tII8;
                goto L149787;
            }
            $Fd1vPvPI8="level" . $A_____AA_['level'];
            unset($Fd1tII9);
            $Fd1tII9=round($AAAAA___[$Fd1vPvPI8]['reward_rate'],2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAAAA_AA=$Fd1tII8;
            L149787:
            $Fd1I8=$AAAA_AAA['jiandan_jicha']==1;
            if ($Fd1I8) {
                $Fd1I8=$A____A__A>=$AAAAA_AA;
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=0;
                    $AAAAAA__=$Fd1tII8;
                    goto L150344;
                }
                $Fd1I8=$AAAAA_AA-$A____A__A;
                $Fd1I9=$Fd1I8/100;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $AAAAAA__=$Fd1tII8;
                goto L150344;
            }
            unset($Fd1tII8);
            $Fd1tII8=$AAAAA_AA;
            $AAAAAA__=$Fd1tII8;
            L150344:
            $Fd1vPI8=$AAAAAA__*$A_____A_A['money'];
            unset($Fd1tII9);
            $Fd1tII9=round($Fd1vPI8,2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AAAAAA_A=$Fd1tII8;
            $Fd1I8=$AAAAAA_A>0;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$AAAAA_AA;
                $A____A__A=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=self::isTodayComplete($A_____AA_['id']);
            $AAAAAAA_=$Fd1tII8;
            $Fd1I8=!$AAAAAAA_;
            if ($Fd1I8) {
                $Fd1zAI8=array();
                $Fd1zAI8["uniacid"]=UNIACID;
                $Fd1zAI8["user_id"]=$A_____AA_['id'];
                $Fd1zAI8["pid"]=0;
                $Fd1zAI8["sdate"]=$A_____A_A['sdate'];
                $Fd1zAI8["money"]=$AAAAAA_A;
                $Fd1zAI8["type"]=$A_____A_A['type'];
                $Fd1zAI8["item_type"]=53;
                $Fd1zAI8["item_id"]=$A_____A_A['id'];
                $Fd1zAI8["status"]=0;
                $Fd1zAI8["createtime"]=time();
                unset($Fd1tII8);
                $Fd1tII8=$Fd1zAI8;
                $AAAAAAAA=$Fd1tII8;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox6070"];
                    $Ox4215[1543]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox9250"];
                    $Ox9591[1543]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox9658"];
                    $Ox3350[1543]=$Fd1tII8;
                    goto L151961;
                }
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox4215[1543]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox9591[1543]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox3350[1543]=$Fd1tII8;
                L151961:
                unset($Fd1tII8);
                $Fd1tII8=1;
                $Ox5140=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1543;
                $GLOBALS["Ox6070"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8="Fd1Tex193";
                $GLOBALS["Ox9250"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8="0xT____11";
                $GLOBALS["Ox9658"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($AAAAAAAA);
                $A________=$Fd1tII8;
                unset($Ox5140);
                unset($Fd1tII8);
                $Fd1tII8=$Ox4215[1543];
                $GLOBALS["Ox6070"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Ox9591[1543];
                $GLOBALS["Ox9250"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Ox3350[1543];
                $GLOBALS["Ox9658"]=$Fd1tII8;
                $Fd1U=isset($Fd1Trx193);
                if ($Fd1U) {
                    throw $Fd1Trx193;
                }
                $Fd1U=isset($Fd1Tex193);
                if(!($Fd1U))goto L158803;
                $Fd1Tex193x=1;
                throw $Fd1Tex193;
                goto L158803;
            }
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AAAAA_A_ as $A______A_){$Fd1Ec1[]=$A______A_;};
            $Fd11i=0;
            L153594:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L158803;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $A______A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=UNIACID;
            $Fd1zAvPI8['user_id']=$A______A_['user_id'];
            $Fd1zAvPI8['pid']=$A______A_['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
            $A______AA=$Fd1tII8;
            $Fd1I8=$A______AA>=$A______A_['total'];
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A______A_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L158733;
            }
            $Fd1I8=$A______AA+$AAAAAA_A;
            $Fd1I9=$Fd1I8>=$A______A_['total'];
            if ($Fd1I9) {
                $Fd1I8=$A______A_['total']-$A______AA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_____A__=$Fd1tII8;
                $Fd1I8=$AAAAAA_A-$A_____A__;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AAAAAA_A=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A______A_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['status']=1;
                Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                goto L155404;
            }
            unset($Fd1tII8);
            $Fd1tII8=$AAAAAA_A;
            $A_____A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AAAAAA_A=$Fd1tII8;
            L155404:
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=UNIACID;
            $Fd1zAI8["user_id"]=$A______A_['user_id'];
            $Fd1zAI8["pid"]=$A______A_['id'];
            $Fd1zAI8["sdate"]=$A_____A_A['sdate'];
            $Fd1zAI8["money"]=$A_____A__;
            $Fd1zAI8["type"]=$A______A_['type'];
            $Fd1zAI8["item_type"]=53;
            $Fd1zAI8["item_id"]=$A_____A_A['id'];
            $Fd1zAI8["status"]=1;
            $Fd1zAI8["dztime"]=time();
            $Fd1zAI8["createtime"]=time();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AAAAAAAA=$Fd1tII8;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox6070"];
                $Ox4215[1556]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9250"];
                $Ox9591[1556]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$GLOBALS["Ox9658"];
                $Ox3350[1556]=$Fd1tII8;
                goto L156577;
            }
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1556]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1556]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1556]=$Fd1tII8;
            L156577:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $Ox5140=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=1556;
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="Fd1Tex19g";
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8="0xT____12";
            $GLOBALS["Ox9658"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($AAAAAAAA);
            $A________=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A________;
            $AAAAAAAA['id']=$Fd1tII8;
            User::setUserMoney($AAAAAAAA['user_id'],$AAAAAAAA['money'],$A______A_['type'],53,'见单加速',$AAAAAAAA);
            self::autoTixian($AAAAAAAA);
            unset($Ox5140);
            unset($Fd1tII8);
            $Fd1tII8=$Ox4215[1556];
            $GLOBALS["Ox6070"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox9591[1556];
            $GLOBALS["Ox9250"]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Ox3350[1556];
            $GLOBALS["Ox9658"]=$Fd1tII8;
            $Fd1U=isset($Fd1Trx19g);
            if ($Fd1U) {
                throw $Fd1Trx19g;
            }
            $Fd1U=isset($Fd1Tex19g);
            if ($Fd1U) {
                $Fd1Tex19gx=1;
                throw $Fd1Tex19g;
            }
            $Fd1I8=$AAAAAA_A<=0;
            if(!($Fd1I8))goto L158733;
            goto L158803;
            L158733:
            $Fd11i=$Fd11i+1;
            goto L153594;
        }
        L158803:
        $Fd1I8=!empty($A_____AA_['sup_uid']);
        if ($Fd1I8) {
            $Fd1GiWg=self::jiandanAccelerate($A_____A_A,$A_____AA_,$A_____AAA,$A____A___,$A____A__A);
            return $Fd1GiWg;
        }
        return __json(1,'操作成功');
}public static function pingjiAccelerate($A__A____A)
{
        $__xend_args=array($A__A____A)+func_get_args();
        $A__A____A=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A____A_A_=$Fd1tII8;
        $Fd1I8=$A____A_A_['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        $Fd1IB=!$Fd1IA;
        if ($Fd1IB) {
            $Fd1I9=$A____A_A_['is_accelerate']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启功能');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A____A_A_['accelerate_rule'];
        $A____A_AA=$Fd1tII8;
        $Fd1U=empty($A____A_AA);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A____A_AA['pingji_reward'];
        $A____AA__=$Fd1tII8;
        $Fd1U=empty($A____AA__);
        if ($Fd1U) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($A__A____A['user_id']);
        $A____AA_A=$Fd1tII8;
        $Fd1U=empty($A____AA_A);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        $Fd1vPI8=$A__A____A['sdate'] . " 00:00:00";
        unset($Fd1tII9);
        $Fd1tII9=strtotime($Fd1vPI8);
        $A____AAA_=$Fd1tII9;
        $Fd1vPI8=$A__A____A['sdate'] . " 23:59:59";
        unset($Fd1tII9);
        $Fd1tII9=strtotime($Fd1vPI8);
        $A____AAAA=$Fd1tII9;
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=52;
        $Fd1zAvPvPvPI8[]=53;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='in';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPvPvPIA=array();
        $Fd1zAvPvPvPIA[]=$A____AAA_;
        $Fd1zAvPvPvPIA[]=$A____AAAA;
        $Fd1zAvPvPIB=array();
        $Fd1zAvPvPIB[]='between';
        $Fd1zAvPvPIB[]=$Fd1zAvPvPvPIA;
        $Fd1zAvPIC=array();
        $Fd1zAvPIC['uniacid']=UNIACID;
        $Fd1zAvPIC['item_type']=$Fd1zAvPvPI9;
        $Fd1zAvPIC['item_id']=$A__A____A['id'];
        $Fd1zAvPIC['createtime']=$Fd1zAvPvPIB;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPIC)->field("id,user_id")->group("user_id")->select();
        $A___A____=$Fd1tII8;
        $Fd1U=empty($A___A____);
        if ($Fd1U) {
            return __json(0,'没有加速释放数据');
        }
        unset($Fd1tII8);
        $Fd1tII8=FenxiaoLevel::getLevels(1);
        $A___A___A=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($A___A____ as $A___A__A_=>$A___A__AA){$Fd1Ec1[$A___A__A_]=$A___A__AA;};
        $Fd11i=0;
        L162751:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A___A__A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A___A__A_[$Fd11i];
            $A___A__A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A___A__A_];
            $A___A__AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($A___A__AA['user_id']);
            $A____AA_A=$Fd1tII8;
            $Fd1I8=!empty($A____AA_A);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=User::getInfo($A____AA_A['sup_uid']);
                $A___A_A__=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A___A___A[$A____AA_A['level']]['sort'];
                $A___A_A_A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A___A___A[$A___A_A__['level']]['sort'];
                $A___A_AA_=$Fd1tII8;
                $Fd1I8=!empty($A___A_A__);
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$A___A_A_A==$A___A_AA_;
                    $Fd1IA=(bool)$Fd1I9;
                }
                $Fd1IC=(bool)$Fd1IA;
                if ($Fd1IC) {
                    $Fd1IB=$A___A_A__['is_distributor']==1;
                    $Fd1IC=(bool)$Fd1IB;
                }
                $Fd1IE=(bool)$Fd1IC;
                if ($Fd1IE) {
                    $Fd1ID=$A___A_A__['distributor_status']==1;
                    $Fd1IE=(bool)$Fd1ID;
                }
                $Fd1IG=(bool)$Fd1IE;
                if ($Fd1IG) {
                    $Fd1IF=$A____AA_A['is_distributor']==1;
                    $Fd1IG=(bool)$Fd1IF;
                }
                $Fd1II=(bool)$Fd1IG;
                if ($Fd1II) {
                    $Fd1IH=$A____AA_A['distributor_status']==1;
                    $Fd1II=(bool)$Fd1IH;
                }
                if(!($Fd1II))goto L178021;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['uniacid']=UNIACID;
                $Fd1zAvPI8['type']=$A__A____A['type'];
                $Fd1zAvPI8['user_id']=$A___A_A__['id'];
                $Fd1zAvPI8['status']=0;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_item")->where($Fd1zAvPI8)->order("id asc")->field("id,type,user_id,total")->select();
                $A___A_AAA=$Fd1tII8;
                $Fd1I8=!empty($A___A_AAA);
                if(!($Fd1I8))goto L178021;
                $Fd1zAvPvPvPI8=array();
                $Fd1zAvPvPvPI8[]=52;
                $Fd1zAvPvPvPI8[]=53;
                $Fd1zAvPvPI9=array();
                $Fd1zAvPvPI9[]='in';
                $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
                $Fd1zAvPvPvPIA=array();
                $Fd1zAvPvPvPIA[]=$A____AAA_;
                $Fd1zAvPvPvPIA[]=$A____AAAA;
                $Fd1zAvPvPIB=array();
                $Fd1zAvPvPIB[]='between';
                $Fd1zAvPvPIB[]=$Fd1zAvPvPvPIA;
                $Fd1zAvPIC=array();
                $Fd1zAvPIC['uniacid']=UNIACID;
                $Fd1zAvPIC['user_id']=$A__A____A['user_id'];
                $Fd1zAvPIC['item_type']=$Fd1zAvPvPI9;
                $Fd1zAvPIC['item_id']=$A__A____A['id'];
                $Fd1zAvPIC['createtime']=$Fd1zAvPvPIB;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPIC)->sum("money");
                $A___AA___=$Fd1tII8;
                $Fd1I8=$A__A____A['type']==2;
                if ($Fd1I8) {
                    $Fd1vPvPI8="level" . $A___A_A__['level'];
                    $Fd1I9=round($A____AA__[$Fd1vPvPI8]['reward_rate_score'],2)/100;
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $A___AA__A=$Fd1tII8;
                    goto L168018;
                }
                $Fd1vPvPI8="level" . $A___A_A__['level'];
                $Fd1I9=round($A____AA__[$Fd1vPvPI8]['reward_rate'],2)/100;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A___AA__A=$Fd1tII8;
                L168018:
                $Fd1vPI8=$A___AA__A*$A___AA___;
                unset($Fd1tII9);
                $Fd1tII9=round($Fd1vPI8,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A___AA_A_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=self::isTodayComplete($A___A_A__['id']);
                $A___AA_AA=$Fd1tII8;
                $Fd1I8=!$A___AA_AA;
                if ($Fd1I8) {
                    $Fd1zAI8=array();
                    $Fd1zAI8["uniacid"]=UNIACID;
                    $Fd1zAI8["user_id"]=$A___A_A__['id'];
                    $Fd1zAI8["pid"]=0;
                    $Fd1zAI8["sdate"]=$A__A____A['sdate'];
                    $Fd1zAI8["money"]=$A___AA_A_;
                    $Fd1zAI8["type"]=$A__A____A['type'];
                    $Fd1zAI8["item_type"]=54;
                    $Fd1zAI8["item_id"]=$A__A____A['id'];
                    $Fd1zAI8["status"]=0;
                    $Fd1zAI8["createtime"]=time();
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1zAI8;
                    $A___AAA__=$Fd1tII8;
                    $Fd1GiWq=isset($GLOBALS["Ox6070"]);
                    if ($Fd1GiWq) {
                        unset($Fd1tII8);
                        $Fd1tII8=$GLOBALS["Ox6070"];
                        $Ox4215[1684]=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=$GLOBALS["Ox9250"];
                        $Ox9591[1684]=$Fd1tII8;
                        unset($Fd1tII8);
                        $Fd1tII8=$GLOBALS["Ox9658"];
                        $Ox3350[1684]=$Fd1tII8;
                        goto L169711;
                    }
                    unset($Fd1tII8);
                    $Fd1tII8=null;
                    $Ox4215[1684]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=null;
                    $Ox9591[1684]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=null;
                    $Ox3350[1684]=$Fd1tII8;
                    L169711:
                    unset($Fd1tII8);
                    $Fd1tII8=1;
                    $Ox5140=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=1684;
                    $GLOBALS["Ox6070"]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8="Fd1Tex1d4";
                    $GLOBALS["Ox9250"]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8="0xT____13";
                    $GLOBALS["Ox9658"]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($A___AAA__);
                    $A___AAA_A=$Fd1tII8;
                    unset($Ox5140);
                    unset($Fd1tII8);
                    $Fd1tII8=$Ox4215[1684];
                    $GLOBALS["Ox6070"]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$Ox9591[1684];
                    $GLOBALS["Ox9250"]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$Ox3350[1684];
                    $GLOBALS["Ox9658"]=$Fd1tII8;
                    $Fd1U=isset($Fd1Trx1d4);
                    if ($Fd1U) {
                        throw $Fd1Trx1d4;
                    }
                    $Fd1U=isset($Fd1Tex1d4);
                    if(!($Fd1U))goto L178021;
                    $Fd1Tex1d4x=1;
                    throw $Fd1Tex1d4;
                    goto L178021;
                }
                unset($Fd1Ec2);
                $Fd1Ec2=array();
                foreach($A___A_AAA as $A___AAAAA){$Fd1Ec2[]=$A___AAAAA;};
                $Fd12i=0;
                L171739:
                $Fd1I8=$Fd12i<count($Fd1Ec2);
                if(!($Fd1I8))goto L178021;
                $Fd12Key=array_keys($Fd1Ec2);
                $Fd12Key=$Fd12Key[$Fd12i];
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec2[$Fd12Key];
                $A___AAAAA=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['uniacid']=UNIACID;
                $Fd1zAvPI8['user_id']=$A___AAAAA['user_id'];
                $Fd1zAvPI8['pid']=$A___AAAAA['id'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_log")->where($Fd1zAvPI8)->sum("money");
                $A__A_____=$Fd1tII8;
                $Fd1I8=$A__A_____>=$A___AAAAA['total'];
                if ($Fd1I8) {
                    $Fd1zAvPI8=array();
                    $Fd1zAvPI8['id']=$A___AAAAA['id'];
                    $Fd1zAvPI9=array();
                    $Fd1zAvPI9['status']=1;
                    Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                    goto L177939;
                }
                $Fd1I8=$A__A_____+$A___AA_A_;
                $Fd1I9=$Fd1I8>=$A___AAAAA['total'];
                if ($Fd1I9) {
                    $Fd1I8=$A___AAAAA['total']-$A__A_____;
                    unset($Fd1tII9);
                    $Fd1tII9=$Fd1I8;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tII9;
                    $A___AA___=$Fd1tII8;
                    $Fd1I8=$A___AA_A_-$A___AA___;
                    unset($Fd1tII9);
                    $Fd1tII9=$Fd1I8;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tII9;
                    $A___AA_A_=$Fd1tII8;
                    $Fd1zAvPI8=array();
                    $Fd1zAvPI8['id']=$A___AAAAA['id'];
                    $Fd1zAvPI9=array();
                    $Fd1zAvPI9['status']=1;
                    Db::name("bbfx_return_item")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                    goto L173947;
                }
                unset($Fd1tII8);
                $Fd1tII8=$A___AA_A_;
                $A___AA___=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A___AA_A_=$Fd1tII8;
                L173947:
                $Fd1zAI8=array();
                $Fd1zAI8["uniacid"]=UNIACID;
                $Fd1zAI8["user_id"]=$A___AAAAA['user_id'];
                $Fd1zAI8["pid"]=$A___AAAAA['id'];
                $Fd1zAI8["sdate"]=$A__A____A['sdate'];
                $Fd1zAI8["money"]=$A___AA___;
                $Fd1zAI8["type"]=$A___AAAAA['type'];
                $Fd1zAI8["item_type"]=54;
                $Fd1zAI8["item_id"]=$A__A____A['id'];
                $Fd1zAI8["status"]=1;
                $Fd1zAI8["dztime"]=time();
                $Fd1zAI8["createtime"]=time();
                unset($Fd1tII8);
                $Fd1tII8=$Fd1zAI8;
                $A___AAA__=$Fd1tII8;
                $Fd1GiWq=isset($GLOBALS["Ox6070"]);
                if ($Fd1GiWq) {
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox6070"];
                    $Ox4215[1697]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox9250"];
                    $Ox9591[1697]=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=$GLOBALS["Ox9658"];
                    $Ox3350[1697]=$Fd1tII8;
                    goto L175252;
                }
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox4215[1697]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox9591[1697]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=null;
                $Ox3350[1697]=$Fd1tII8;
                L175252:
                unset($Fd1tII8);
                $Fd1tII8=1;
                $Ox5140=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=1697;
                $GLOBALS["Ox6070"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8="Fd1Tex1dh";
                $GLOBALS["Ox9250"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8="0xT____14";
                $GLOBALS["Ox9658"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_return_log")->insertGetId($A___AAA__);
                $A___AAA_A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A___AAA_A;
                $A___AAA__['id']=$Fd1tII8;
                User::setUserMoney($A___AAA__['user_id'],$A___AAA__['money'],$A___AAAAA['type'],54,'平级加速',$A___AAA__);
                self::autoTixian($A___AAA__);
                unset($Ox5140);
                unset($Fd1tII8);
                $Fd1tII8=$Ox4215[1697];
                $GLOBALS["Ox6070"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Ox9591[1697];
                $GLOBALS["Ox9250"]=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Ox3350[1697];
                $GLOBALS["Ox9658"]=$Fd1tII8;
                $Fd1U=isset($Fd1Trx1dh);
                if ($Fd1U) {
                    throw $Fd1Trx1dh;
                }
                $Fd1U=isset($Fd1Tex1dh);
                if ($Fd1U) {
                    $Fd1Tex1dhx=1;
                    throw $Fd1Tex1dh;
                }
                $Fd1I8=$A___AA_A_<=0;
                if(!($Fd1I8))goto L177939;
                goto L178021;
                L177939:
                $Fd12i=$Fd12i+1;
                goto L171739;
            }
            L178021:
            $Fd11i=$Fd11i+1;
            goto L162751;
        }
        return __json(1,'操作成功');
}
}
