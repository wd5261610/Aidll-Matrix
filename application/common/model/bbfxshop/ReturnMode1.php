<?php
// decompiled from ReturnMode1.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\Signin;use app\common\model\bbfxshop\Order;
class ReturnMode extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($FbutIH3);
        $FbutIH3=$_W['base'];
        $AAAA_A__A=$FbutIH3;
        if (empty($AAAA_A__A)) {
            unset($FbutIH3);
            $FbutIH3=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAAA_A__A=$FbutIH3;
        }
        if (!in_array('return',$AAAA_A__A['pay_plugin'])) {
            $FbuzAH3=array();
            return $FbuzAH3;
        }
        unset($FbutIH3);
        $FbutIH3=$AAAA_A__A;
        $AAAA_A__A['return']['base']=$FbutIH3;
        return ($AAAA_A__A['return'] ?? null);
}public static function settlement($AAAAA__A_)
{
        $__xend_args=array($AAAAA__A_)+func_get_args();
        $AAAAA__A_=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AAAA_A_A_=$FbutIH3;
        $FbuH3=$AAAA_A_A_['status']==1;
        if ($FbuH3) {
            $FbuzAvPvPvPH3=array();
            $FbuzAvPvPvPH3[]=1;
            $FbuzAvPvPvPH3[]=2;
            $FbuzAvPvPvPH3[]=3;
            $FbuzAvPvPH4=array();
            $FbuzAvPvPH4[]='in';
            $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
            $FbuzAvPH5=array();
            $FbuzAvPH5["uniacid"]=UNIACID;
            $FbuzAvPH5["status"]=$FbuzAvPvPH4;
            $FbuzAvPH5["id"]=$AAAAA__A_;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_order")->where($FbuzAvPH5)->find();
            $AAAA_A_AA=$FbutIH3;
            $FbuH3=!empty($AAAA_A_AA);
            if(!($FbuH3))goto L6520;
            $FbuH3=$AAAA_A_A_['return_type']==1;
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3[]=1;
                $FbuzAvPH3[]=2;
                $FbuzAvPH3[]=3;
                $FbuH3=!in_array($AAAA_A_AA['status'],$FbuzAvPH3);
                if(!($FbuH3))goto L2793;
                return false;
                goto L2793;
            }
            $FbuH3=$AAAA_A_AA['status']!=3;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$AAAA_A_AA['status']>0;
                $FbuH5=(bool)$FbuH4;
            }
            if ($FbuH5) {
                return false;
            }
            L2793:
            unset($FbutIH3);
            $FbutIH3=User::getInfo($AAAA_A_AA['user_id']);
            $AAAA_AA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=FenxiaoLevel::getLevels(1);
            $AAAA_AA_A=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3["uniacid"]=UNIACID;
            $FbuzAvPH3["order_id"]=$AAAA_A_AA['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_order_goods")->where($FbuzAvPH3)->select();
            $AAAA_AAA_=$FbutIH3;
            $FbuH3=$AAAA_A_A_['type']==1;
            $FbuH5=(bool)$FbuH3;
            if (!$FbuH5) {
                $FbuH4=$AAAA_A_A_['type']==2;
                $FbuH5=(bool)$FbuH4;
            }
            $FbuH7=(bool)$FbuH5;
            if (!$FbuH7) {
                $FbuH6=$AAAA_A_A_['type']==5;
                $FbuH7=(bool)$FbuH6;
            }
            if ($FbuH7) {
                $FbuH3=$AAAA_A_A_['return_rule']==2;
                if ($FbuH3) {
                    self::setReturnOrder($AAAA_AA__,$AAAA_A_AA);
                    goto L5374;
                }
                $FbuH3=$AAAA_A_A_['return_rule']==1;
                if(!($FbuH3))goto L5374;
                unset($FbuEc1);
                $FbuEc1=array();
                foreach($AAAA_AAA_ as $AAAA_AAAA=>$AAAAA____){$FbuEc1[$AAAA_AAAA]=$AAAAA____;};
                $Fbu1i=0;
                L4154:
                $FbuH3=$Fbu1i<count($FbuEc1);
                if(!($FbuH3))goto L5374;
                unset($FbutIH3);
                $FbutIH3=array_keys($FbuEc1);
                $AAAA_AAAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$AAAA_AAAA[$Fbu1i];
                $AAAA_AAAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$AAAA_AAAA];
                $AAAAA____=$FbutIH3;
                self::setReturnGoods($AAAA_AA__,$AAAAA____);
                $Fbu1i=$Fbu1i+1;
                goto L4154;
            }
            $FbuH3=$AAAA_A_A_['type']==4;
            if ($FbuH3) {
                unset($FbuEc1);
                $FbuEc1=array();
                foreach($AAAA_AAA_ as $AAAA_AAAA=>$AAAAA____){$FbuEc1[$AAAA_AAAA]=$AAAAA____;};
                $Fbu1i=0;
                L4895:
                $FbuH3=$Fbu1i<count($FbuEc1);
                if(!($FbuH3))goto L5374;
                unset($FbutIH3);
                $FbutIH3=array_keys($FbuEc1);
                $AAAA_AAAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$AAAA_AAAA[$Fbu1i];
                $AAAA_AAAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$AAAA_AAAA];
                $AAAAA____=$FbutIH3;
                self::setReturnGoods($AAAA_AA__,$AAAAA____);
                $Fbu1i=$Fbu1i+1;
                goto L4895;
            }
            L5374:
            $FbuH3=$AAAA_AA__['sup_uid']>0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$AAAA_A_A_['type']!=5;
                $FbuH5=(bool)$FbuH4;
            }
            if(!($FbuH5))goto L6520;
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($AAAA_AAA_ as $AAAA_AAAA=>$AAAAA____){$FbuEc1[$AAAA_AAAA]=$AAAAA____;};
            $Fbu1i=0;
            L5798:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L6520;
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $AAAA_AAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$AAAA_AAAA[$Fbu1i];
            $AAAA_AAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$AAAA_AAAA];
            $AAAAA____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=self::zhituiJiasuAccelerate(1,$AAAA_AA__['sup_uid'],$AAAAA____);
            $AAAAA___A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=self::zhituiJiasuAccelerate(2,$AAAA_AA__['sup_uid'],$AAAAA____);
            $AAAAA___A=$FbutIH3;
            $Fbu1i=$Fbu1i+1;
            goto L5798;
        }
        L6520:
        return;
}public static function autoTixian($AAAAAA_A_)
{
        $__xend_args=array($AAAAAA_A_)+func_get_args();
        $AAAAAA_A_=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AAAAA__AA=$FbutIH3;
        $FbuH3=$AAAAA__AA['status']!=1;
        $FbuH5=(bool)$FbuH3;
        if (!$FbuH5) {
            $FbuH4=$AAAAA__AA['auto_tixian']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启功能');
        }
        $FbuH3=$AAAAAA_A_['type']!=1;
        if ($FbuH3) {
            return __json(0,'不是余额返还');
        }
        $FbuH3=$AAAAAA_A_['money']<=0;
        if ($FbuH3) {
            return __json(0,'金额不能为0');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($AAAAAA_A_['user_id']);
        $AAAAA_A__=$FbutIH3;
        $FbuU=empty($AAAAA_A__);
        if ($FbuU) {
            return __json(0,'用户信息错误');
        }
        $FbuH3=date('YmdHis') . random(8,true);
        unset($FbutIH4);
        $FbutIH4=$FbuH3;
        $AAAAA_A_A=$FbutIH4;
        $FbuzAH3=array();
        $FbuzAH3['uniacid']=UNIACID;
        $FbuzAH3['user_id']=$AAAAA_A__['id'];
        $FbuzAH3['withdrawal_no']=$AAAAA_A_A;
        $FbuzAH3['money']=$AAAAAA_A_['money'];
        $FbuzAH3['realmoney']=$AAAAAA_A_['money'];
        $FbuzAH3['service_charge']=0;
        $FbuzAH3['type']=2;
        $FbuzAH3['withdrawal_type']=1;
        $FbuzAH3['status']=0;
        $FbuzAH3['is_auto_dakuan']=1;
        $FbuzAH3['createtime']=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $AAAAA_AA_=$FbutIH3;
        $FbuGiWq=isset($GLOBALS["Ox6070"]);
        if (!($FbuGiWq)) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[102]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[102]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[102]=$FbutIH3;
        } else {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[102]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[102]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[102]=$FbutIH3;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=102;
        $GLOBALS["Ox9250"]="FbuTex2w";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_withdrawal_log")->insertGetId($AAAAA_AA_);
        $AAAAA_AAA=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=$AAAAA_AAA;
        $AAAAA_AA_['id']=$FbutIH3;
        $FbuvPH3=0-$AAAAAA_A_['money'];
        unset($FbutIH4);
        $FbutIH4=User::setUserMoney($AAAAA_A__['id'],$FbuvPH3,1,5,"余额提现",$AAAAA_AA_);
        $AAAAAA___=$FbutIH4;
        $FbuU=empty($AAAAAA___);
        if ($FbuU) {
            $FbuH3=new \Exception("余额不足，提现失败");
            $FbuTex2w=$FbuH3;
            goto L10724;
        }
        Db::commit();
        goto L11355;
        L10724:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[102];
        $GLOBALS["Ox9250"]=$Ox9591[102];
        $GLOBALS["Ox9658"]=$Ox3350[102];
        $FbuH3=$FbuTex2w instanceof \Exception;
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=$FbuTex2w;
            $AAAAAA__A=$FbutIH3;
            unset($FbuTex2w);
            Db::rollback();
            $FbuRtx2w=__json(0,$AAAAAA__A->getMessage());
            $FbuRtx2wx=1;
        }
        L11355:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[102];
        $GLOBALS["Ox9250"]=$Ox9591[102];
        $GLOBALS["Ox9658"]=$Ox3350[102];
        $FbuU=isset($FbuRtx2wx);
        if ($FbuU) {
            return $FbuRtx2w;
        }
        $FbuU=isset($FbuTrx2w);
        if ($FbuU) {
            throw $FbuTrx2w;
        }
        $FbuU=isset($FbuTex2w);
        if ($FbuU) {
            $FbuTex2wx=1;
            throw $FbuTex2w;
        }
        return __json(1,'操作成功');
}public static function zhituiJiasuAccelerate($A_____A_AA,$A_____AA__,$A_____AA_A)
{
        $__xend_args=array($A_____A_AA,$A_____AA__,$A_____AA_A)+func_get_args();
        $A_____A_AA=$__xend_args[0];
        $A_____AA__=$__xend_args[1];
        $A_____AA_A=$__xend_args[2];
        $FbuBuEt40=array();
        $FbuBuEt40[]=15;
        $FbuBuEt40[]=20;
        $FbuBuEt40[]=20;
        $FbuBuEt40[]=20;
        $FbuBuEt40[]=5;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AAAAAA_AA=$FbutIH3;
        $FbuH3=$AAAAAA_AA['status']!=1;
        $FbuH7=(bool)$FbuH3;
        if (!$FbuH7) {
            $FbuH4=$AAAAAA_AA['is_accelerate']!=1;
            $FbuH6=(bool)$FbuH4;
            if ($FbuH6) {
                $FbuH5=$AAAAAA_AA['sign_release']!=3;
                $FbuH6=(bool)$FbuH5;
            }
            $FbuH7=(bool)$FbuH6;
        }
        if ($FbuH7) {
            return __json(0,'未开启功能');
        }
        unset($FbutIH3);
        $FbutIH3=$AAAAAA_AA['accelerate_rule'];
        $AAAAAAA__=$FbutIH3;
        $FbuU=empty($AAAAAAA__);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励1');
        }
        unset($FbutIH3);
        $FbutIH3=$AAAAAAA__['zhitui_jiasu_reward'];
        $AAAAAAA_A=$FbutIH3;
        $FbuU=empty($AAAAAAA_A);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励2');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($A_____AA__);
        $AAAAAAAA_=$FbutIH3;
        $FbuU=empty($AAAAAAAA_);
        if ($FbuU) {
            return __json(0,'用户信息错误');
        }
        $FbuH3=$AAAAAAAA_['is_distributor']!=1;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$AAAAAAAA_['distributor_status']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['status']=0;
        $FbuzAvPH3['user_id']=$AAAAAAAA_['id'];
        $FbuzAvPH3['type']=$A_____A_AA;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->select();
        $AAAAAAAAA=$FbutIH3;
        $FbuU=empty($AAAAAAAAA);
        if ($FbuU) {
            return __json(0,'没有待返还记录');
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['user_id']=$AAAAAAAA_['id'];
        $FbuzAvPH3['type']=$A_____A_AA;
        $FbuzAvPH3['item_type']=56;
        $FbuzAvPH3['item_id']=$A_____AA_A['id'];
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->find();
        $A_________=$FbutIH3;
        $FbuH3=!empty($A_________);
        if ($FbuH3) {
            return __json(0,'已记录');
        }
        unset($FbutIH3);
        $FbutIH3=$A_____AA_A['price'];
        $A________A=$FbutIH3;
        $FbuH3=$AAAAAAA__['buy_sup_goods']==1;
        if ($FbuH3) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['o.uniacid']=UNIACID;
            $FbuzAvPH3['o.is_pay']=1;
            $FbuzAvPH3['o.user_id']=$AAAAAAAA_['id'];
            $FbuzAvPH3['og.goods_id']=$A_____AA_A['goods_id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($FbuzAvPH3)->order("og.id asc")->field("og.id,og.goods_id")->find();
            $A_______A_=$FbutIH3;
            $FbuU=empty($A_______A_);
            if(!($FbuU))goto L16953;
            return __json(0,'不是推荐商品');
        }
        L16953:
        $FbuOiRy77=8016;
        $FbuH3=$A_____A_AA==2;
        if ($FbuH3) {
            $FbuOiRy77=$FbuBuEt40[1]*$FbuBuEt40[4];
            goto L17175;
        }
        $FbuOiRy77=$FbuBuEt40[4]*$FbuBuEt40[3];
        $FbuOiRy77=$FbuOiRy77+3650;
        L17175:
        $FbuH3=7*11;
        $FbuH4=$FbuH3+23;
        $FbuH5=$FbuOiRy77==$FbuH4;
        if ($FbuH5) {
            $FbuvPvPH3="level" . $AAAAAAAA_['level'];
            $FbuH4=round($AAAAAAA_A[$FbuvPvPH3]['reward_rate_score'],2)/100;
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A_______AA=$FbutIH3;
            goto L17883;
        }
        $FbuH3=8*17;
        $FbuH4=$FbuH3+3614;
        $FbuH5=$FbuOiRy77==$FbuH4;
        if ($FbuH5) {
            $FbuvPvPH3="level" . $AAAAAAAA_['level'];
            $FbuH4=round($AAAAAAA_A[$FbuvPvPH3]['reward_rate'],2)/100;
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A_______AA=$FbutIH3;
        }
        L17883:
        $FbuvPH3=$A_______AA*$A________A;
        unset($FbutIH4);
        $FbutIH4=round($FbuvPH3,2);
        $A______A__=$FbutIH4;
        $FbuH3=$A______A__<=0;
        if ($FbuH3) {
            return __json(0,'未配置直推加速奖励3');
        }
        unset($FbutIH3);
        $FbutIH3=self::isTodayComplete($AAAAAAAA_['id']);
        $A______A_A=$FbutIH3;
        $FbuH3=!$A______A_A;
        if ($FbuH3) {
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$AAAAAAAA_['id'];
            $FbuzAH3["pid"]=0;
            $FbuzAH3["sdate"]=date('Y-m-d');
            $FbuzAH3["money"]=$A______A__;
            $FbuzAH3["type"]=$A_____A_AA;
            $FbuzAH3["item_type"]=56;
            $FbuzAH3["item_id"]=$A_____AA_A['id'];
            $FbuzAH3["status"]=0;
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A______AA_=$FbutIH3;
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[177]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[177]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[177]=$FbutIH3;
                goto L19775;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[177]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[177]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[177]=$FbutIH3;
            L19775:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=177;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTex52";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT_____1";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A______AA_);
            $A______AAA=$FbutIH3;
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[177];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[177];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[177];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrx52);
            if ($FbuU) {
                throw $FbuTrx52;
            }
            $FbuU=isset($FbuTex52);
            if(!($FbuU))goto L26758;
            $FbuTex52x=1;
            throw $FbuTex52;
        } else {
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($AAAAAAAAA as $A_____A__A){$FbuEc1[]=$A_____A__A;};
            $Fbu1i=0;
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L26758;
            $Fbu1Key=array_keys($FbuEc1);
            $Fbu1Key=$Fbu1Key[$Fbu1i];
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$Fbu1Key];
            $A_____A__A=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A_____A__A['user_id'];
            $FbuzAvPH3['pid']=$A_____A__A['id'];
            $FbuzAvPH3['status']=1;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A_____A_A_=$FbutIH3;
            $FbuH3=$A_____A_A_>=$A_____A__A['total'];
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_____A__A['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L26700;
            }
            $FbuH3=$A_____A_A_+$A______A__;
            if ($FbuH3>=$A_____A__A['total']) {
                $FbuH3=$A_____A__A['total']-$A_____A_A_;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A________A=$FbutIH3;
                $FbuH3=$A______A__-$A________A;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A______A__=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_____A__A['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L23375;
            }
            unset($FbutIH3);
            $FbutIH3=$A______A__;
            $A________A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A______A__=$FbutIH3;
            L23375:
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$A_____A__A['user_id'];
            $FbuzAH3["pid"]=$A_____A__A['id'];
            $FbuzAH3["sdate"]=date('Y-m-d');
            $FbuzAH3["money"]=$A________A;
            $FbuzAH3["type"]=$A_____A__A['type'];
            $FbuzAH3["item_type"]=56;
            $FbuzAH3["item_id"]=$A_____AA_A['id'];
            $FbuzAH3["status"]=1;
            $FbuzAH3["dztime"]=time();
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A______AA_=$FbutIH3;
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[190]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[190]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[190]=$FbutIH3;
                goto L24543;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[190]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[190]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[190]=$FbutIH3;
            L24543:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=190;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTex5f";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT_____2";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A______AA_);
            $A______AAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A______AAA;
            $A______AA_['id']=$FbutIH3;
            User::setUserMoney($A______AA_['user_id'],$A______AA_['money'],$A_____A__A['type'],56,'直推加速',$A______AA_);
            self::autoTixian($A______AA_);
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[190];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[190];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[190];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrx5f);
            if ($FbuU) {
                throw $FbuTrx5f;
            }
            $FbuU=isset($FbuTex5f);
            if ($FbuU) {
                $FbuTex5fx=1;
                throw $FbuTex5f;
            }
            $FbuH3=$A______A__<=0;
            if(!($FbuH3))goto L26700;
            goto L26758;
            L26700:
            $Fbu1i=$Fbu1i+1;
        }
        L26758:
        return __json(1,'操作成功');
}public static function getReturnStatistics($A____A___A)
{
        $__xend_args=array($A____A___A)+func_get_args();
        $A____A___A=$__xend_args[0];
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['user_id']=$A____A___A;
        $FbuzAvPH3['type']=1;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
        $A_____AAA_=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=round($A_____AAA_,2);
        $A_____AAA_=$FbutIH3;
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['user_id']=$A____A___A;
        $FbuzAvPH3['type']=2;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
        $A_____AAAA=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=round($A_____AAAA,2);
        $A_____AAAA=$FbutIH3;
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['user_id']=$A____A___A;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
        $A____A____=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=round($A____A____,2);
        $A____A____=$FbutIH3;
        $FbuzAH3=array();
        $FbuzAH3["return_balance"]=$A_____AAA_;
        $FbuzAH3["return_score"]=$A_____AAAA;
        $FbuzAH3["return_total"]=$A____A____;
        return $FbuzAH3;
}public static function setReturnOrder($A___A_A_AA,$A___A_AA__)
{
        $__xend_args=array($A___A_A_AA,$A___A_AA__)+func_get_args();
        $A___A_A_AA=$__xend_args[0];
        $A___A_AA__=$__xend_args[1];
        $FbuBuEt42=array();
        $FbuBuEt42[]=12;
        $FbuBuEt42[]=19;
        $FbuBuEt42[]=13;
        $FbuBuEt42[]=4;
        $FbuBuEt42[]=17;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A____A__A_=$FbutIH3;
        $FbuH3=$A____A__A_['return_rule']!=2;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$A____A__A_['type']!=4;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return false;
        }
        unset($FbutIH3);
        $FbutIH3=$A____A__A_['rule_list'];
        $A____A__AA=$FbutIH3;
        $FbuU=empty($A____A__AA);
        if ($FbuU) {
            return false;
        }
        $FbuH3=floatval($A___A_AA__['price'])-floatval($A___A_AA__['express_fee']);
        unset($FbutIH4);
        $FbutIH4=$FbuH3;
        $A____A_A__=$FbutIH4;
        unset($FbutIH3);
        $FbutIH3=0;
        $A____A_A_A=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $A____A_AA_=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A____A_AAA=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A____AA___=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $A____AA__A=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $A____AA_A_=$FbutIH3;
        unset($FbuEc1);
        $FbuEc1=array();
        foreach($A____A__AA as $A____AA_AA=>$A____AAA__){$FbuEc1[$A____AA_AA]=$A____AAA__;};
        $Fbu1i=0;
        L29992:
        $FbuH3=$Fbu1i<count($FbuEc1);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $A____AA_AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A____AA_AA[$Fbu1i];
            $A____AA_AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$A____AA_AA];
            $A____AAA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A____AAA__['single_purchase_money']);
            $A____AAA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A____AAA__['return_rate']);
            $A____AAAA_=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A____AAA__['return_day']);
            $A____AAAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A____AAA__['return_score_rate']);
            $A___A_____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A____AAA__['return_score_day']);
            $A___A____A=$FbutIH3;
            $FbuH3=$A____A_A__>=$A____AAA_A;
            if ($FbuH3) {
                $FbuH3=$A____AAAA_>0;
                $FbuH5=(bool)$FbuH3;
                if ($FbuH5) {
                    $FbuH4=$A____AAA_A>0;
                    $FbuH5=(bool)$FbuH4;
                }
                $FbuH7=(bool)$FbuH5;
                if ($FbuH7) {
                    $FbuH6=$A____AAAAA>0;
                    $FbuH7=(bool)$FbuH6;
                }
                if ($FbuH7) {
                    unset($FbutIH3);
                    $FbutIH3=$A____AAAA_;
                    $A____A_A_A=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$A____AAAAA;
                    $A____AA__A=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$A____AAA__;
                    $A____A_AAA=$FbutIH3;
                }
                $FbuH3=$A___A_____>0;
                $FbuH5=(bool)$FbuH3;
                if ($FbuH5) {
                    $FbuH4=$A____AAA_A>0;
                    $FbuH5=(bool)$FbuH4;
                }
                $FbuH7=(bool)$FbuH5;
                if ($FbuH7) {
                    $FbuH6=$A___A____A>0;
                    $FbuH7=(bool)$FbuH6;
                }
                if(!($FbuH7))goto L33696;
                unset($FbutIH3);
                $FbutIH3=$A___A_____;
                $A____A_AA_=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A___A____A;
                $A____AA_A_=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A____AAA__;
                $A____AA___=$FbutIH3;
            }
            L33696:
            $Fbu1i=$Fbu1i+1;
            goto L29992;
        }
        $FbuH3=$A____A_A_A/100;
        $FbuH4=$A____A_A__*$FbuH3;
        unset($FbutIH5);
        $FbutIH5=$FbuH4;
        $A___A___A_=$FbutIH5;
        $FbuH3=$A____A_AA_/100;
        $FbuH4=$A____A_A__*$FbuH3;
        unset($FbutIH5);
        $FbutIH5=$FbuH4;
        $A___A___AA=$FbutIH5;
        $FbuOiRy166=6868;
        $FbuH3=$A____A__A_['type']==1;
        if ($FbuH3) {
            $FbuOiRy166=$FbuBuEt42[0]*$FbuBuEt42[2];
            goto L34291;
        }
        $FbuH3=$A____A__A_['type']==5;
        if ($FbuH3) {
            $FbuOiRy166=$FbuBuEt42[0]*$FbuBuEt42[3];
        }
        L34291:
        $FbuH3=1*16;
        $FbuH4=$FbuH3+140;
        $FbuH5=$FbuOiRy166==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=1;
            $A____AA__A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=1;
            $A____AA_A_=$FbutIH3;
            goto L34802;
        }
        $FbuH3=17*5;
        $FbuH4=$FbuH3-37;
        $FbuH5=$FbuOiRy166==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=0;
            $A____AA__A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A____AA_A_=$FbutIH3;
        }
        L34802:
        $FbuH3=$A___A___A_<=0;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A___A___AA<=0;
            $FbuH5=(bool)$FbuH4;
        }
        $FbuHB=(bool)$FbuH5;
        if (!$FbuHB) {
            $FbuH6=$A____AA__A<=0;
            $FbuH8=(bool)$FbuH6;
            if ($FbuH8) {
                $FbuH7=$A____AA_A_<=0;
                $FbuH8=(bool)$FbuH7;
            }
            $FbuHA=(bool)$FbuH8;
            if ($FbuHA) {
                $FbuH9=$A____A__A_['type']!=5;
                $FbuHA=(bool)$FbuH9;
            }
            $FbuHB=(bool)$FbuHA;
        }
        if ($FbuHB) {
            return false;
        }
        $FbuH3=$A____A__A_['type']==5;
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=0;
            $A___A__A__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A___A__A_A=$FbutIH3;
        } else {
            $FbuH3=$A___A___A_/$A____AA__A;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__A__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___A__A__,2);
            $A___A__A__=$FbutIH3;
            $FbuH3=$A___A___AA/$A____AA_A_;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__A_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___A__A_A,2);
            $A___A__A_A=$FbutIH3;
            $FbuH3=$A___A__A__<=0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A___A__A_A<=0;
                $FbuH5=(bool)$FbuH4;
            }
            if(!($FbuH5))goto L36972;
            return false;
        }
        L36972:
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$A___A_A_AA['id'];
        $FbuzAH3["daily"]=$A___A__A__;
        $FbuzAH3["total"]=$A___A___A_;
        $FbuzAH3["day"]=$A____AA__A;
        $FbuzAH3["order_id"]=$A___A_AA__['id'];
        $FbuzAH3["order_goods_id"]=0;
        $FbuzAH3["info"]=iserializer($A___A_AA__);
        $FbuzAH3["rule"]=iserializer($A____A_AAA);
        $FbuzAH3["type"]=$A____A__A_['currency'];
        $FbuzAH3["return_type"]=1;
        $FbuzAH3["itype"]=2;
        $FbuzAH3["status"]=0;
        $FbuzAH3["createtime"]=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___A__AA_=$FbutIH3;
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$A___A_A_AA['id'];
        $FbuzAH3["daily"]=$A___A__A__;
        $FbuzAH3["total"]=$A___A___A_;
        $FbuzAH3["day"]=$A____AA__A;
        $FbuzAH3["order_id"]=$A___A_AA__['id'];
        $FbuzAH3["order_goods_id"]=0;
        $FbuzAH3["info"]=iserializer($A___A_AA__);
        $FbuzAH3["rule"]=iserializer($A____A_AAA);
        $FbuzAH3["type"]=2;
        $FbuzAH3["return_type"]=$A____A__A_['type'];
        $FbuzAH3["itype"]=2;
        $FbuzAH3["status"]=0;
        $FbuzAH3["createtime"]=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___A__AAA=$FbutIH3;
        $FbuGiWq=isset($GLOBALS["Ox6070"]);
        if (!($FbuGiWq)) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[385]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[385]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[385]=$FbutIH3;
        } else {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[385]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[385]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[385]=$FbutIH3;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=385;
        $GLOBALS["Ox9250"]="FbuTexbz";
        $GLOBALS["Ox9658"]="0xT_____3";
        unset($FbutIH3);
        $FbutIH3=false;
        $A___A_A___=$FbutIH3;
        $FbuOiRy186=6867;
        $FbuH3=$A____A__A_['type']==2;
        if ($FbuH3) {
            $FbuOiRy186=$FbuBuEt42[1]*$FbuBuEt42[3];
            goto L39685;
        }
        $FbuH3=$A____A__A_['type']==5;
        if ($FbuH3) {
            $FbuOiRy186=$FbuBuEt42[4]*$FbuBuEt42[3];
            goto L39685;
        }
        $FbuOiRy186=$FbuBuEt42[3]*$FbuBuEt42[4];
        $FbuOiRy186=$FbuOiRy186+4554;
        L39685:
        $FbuH3=7*5;
        $FbuH4=$FbuH3+4587;
        $FbuH5=$FbuOiRy186==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=true;
            $A___A_A___=$FbutIH3;
            goto L41698;
        }
        $FbuH3=1*2;
        $FbuH4=$FbuH3+74;
        $FbuH5=$FbuOiRy186==$FbuH4;
        if ($FbuH5) {
            $FbuH3=$A____A__A_['dt_release']==1;
            if ($FbuH3) {
                $FbuH3=$A____A__A_['sign_release']==1;
                if(!($FbuH3))goto L41698;
                $FbuU=Signin::isTodaySign($A___A__AA_['user_id']);
                if(!($FbuU))goto L41698;
                unset($FbutIH3);
                $FbutIH3=true;
                $A___A_A___=$FbutIH3;
                goto L41698;
            }
            $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__AA_['ntime']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=date("Y-m-d");
            $A___A__AA_['sdate']=$FbutIH3;
            $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__AAA['ntime']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=date("Y-m-d");
            $A___A__AAA['sdate']=$FbutIH3;
            goto L41698;
        }
        $FbuH3=16*16;
        $FbuH4=$FbuH3-188;
        $FbuH5=$FbuOiRy186==$FbuH4;
        if ($FbuH5) {
            $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__AA_['ntime']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=date("Y-m-d");
            $A___A__AA_['sdate']=$FbutIH3;
            $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___A__AAA['ntime']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=date("Y-m-d");
            $A___A__AAA['sdate']=$FbutIH3;
        }
        L41698:
        $FbuH3=$A___A__AA_['total']>0;
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->insertGetId($A___A__AA_);
            $A___A_A__A=$FbutIH3;
            if(!($A___A_A__A))goto L42330;
            if(!($A___A_A___))goto L42330;
            self::setReturnToday($A___A_A__A);
        }
        L42330:
        $FbuH3=$A___A__AAA['total']>0;
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->insertGetId($A___A__AAA);
            $A___A_A__A=$FbutIH3;
            if(!($A___A_A__A))goto L43506;
            if(!($A___A_A___))goto L43506;
            self::setReturnToday($A___A_A__A);
        }
        L43506:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[385];
        $GLOBALS["Ox9250"]=$Ox9591[385];
        $GLOBALS["Ox9658"]=$Ox3350[385];
        $FbuU=isset($FbuTrxbz);
        if ($FbuU) {
            throw $FbuTrxbz;
        }
        $FbuU=isset($FbuTexbz);
        if ($FbuU) {
            $FbuTexbzx=1;
            throw $FbuTexbz;
        }
        return;
}public static function setReturnGoods($A__A___A__,$A__A___A_A)
{
        $__xend_args=array($A__A___A__,$A__A___A_A)+func_get_args();
        $A__A___A__=$__xend_args[0];
        $A__A___A_A=$__xend_args[1];
        $FbuBuEt43=array();
        $FbuBuEt43[]=13;
        $FbuBuEt43[]=8;
        $FbuBuEt43[]=3;
        $FbuBuEt43[]=17;
        $FbuBuEt43[]=17;
        global $_W;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A___A_AA_A=$FbutIH3;
        $FbuH3=$A___A_AA_A['return_rule']!=1;
        if ($FbuH3) {
            return false;
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['id']=$A__A___A_A['goods_id'];
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_goods")->where($FbuzAvPH3)->find();
        $A___A_AAA_=$FbutIH3;
        $FbuH3=$A___A_AAA_['is_return']!=1;
        if ($FbuH3) {
            return false;
        }
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___A_AAAA=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___AA____=$FbutIH3;
        $FbuH3=$A___A_AAA_['is_return_rule']==1;
        if (!($FbuH3)) {
            unset($FbutIH3);
            $FbutIH3=iunserializer($A___A_AAA_['returns']);
            $A___AA___A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=max(1,$A__A___A_A['total']);
            $A___AA__A_=$FbutIH3;
            $FbuH3=$A___A_AA_A['type']==4;
            if ($FbuH3) {
                $FbuH3=$A___AA___A['type']==1;
                if ($FbuH3) {
                    unset($FbutIH3);
                    $FbutIH3=0;
                    $A___AA__AA=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=0;
                    $A___AA_A__=$FbutIH3;
                    $FbuvPvPH3='level' . $A__A___A__['level'];
                    if (!empty($A___AA___A['month'][$FbuvPvPH3])) {
                        unset($FbuEc1);
                        $FbuEc1=array();
                        foreach($A___AA___A['month']['level' .$A__A___A__['level']] as $A___AA_A_A=>$A___AA_AA_){$FbuEc1[$A___AA_A_A]=$A___AA_AA_;};
                        $Fbu1i=0;
                        L51970:
                        $FbuH3=$Fbu1i<count($FbuEc1);
                        if(!($FbuH3))goto L53193;
                        unset($FbutIH3);
                        $FbutIH3=array_keys($FbuEc1);
                        $A___AA_A_A=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=$A___AA_A_A[$Fbu1i];
                        $A___AA_A_A=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=$FbuEc1[$A___AA_A_A];
                        $A___AA_AA_=$FbutIH3;
                        $FbuH3=$A___AA_AA_['money1']*$A___AA__A_;
                        $FbuH3=$A___AA__AA+$FbuH3;
                        unset($FbutIH4);
                        $FbutIH4=$FbuH3;
                        unset($FbutIH3);
                        $FbutIH3=$FbutIH4;
                        $A___AA__AA=$FbutIH3;
                        $FbunWH4=$A___AA__AA;
                        $FbuH3=$A___AA_AA_['money2']*$A___AA__A_;
                        $FbuH3=$A___AA_A__+$FbuH3;
                        unset($FbutIH4);
                        $FbutIH4=$FbuH3;
                        unset($FbutIH3);
                        $FbutIH3=$FbutIH4;
                        $A___AA_A__=$FbutIH3;
                        $FbunWH4=$A___AA_A__;
                        $FbuvPH3=$A___AA_AA_['money1']*$A___AA__A_;
                        unset($FbutIH4);
                        $FbutIH4=round($FbuvPH3,2);
                        unset($FbutIH3);
                        $FbutIH3=$FbutIH4;
                        $A___A_AAAA[]=$FbutIH3;
                        $FbuvPH3=$A___AA_AA_['money2']*$A___AA__A_;
                        unset($FbutIH4);
                        $FbutIH4=round($FbuvPH3,2);
                        unset($FbutIH3);
                        $FbutIH3=$FbutIH4;
                        $A___AA____[]=$FbutIH3;
                        $Fbu1i=$Fbu1i+1;
                        goto L51970;
                    }
                    L53193:
                    unset($FbutIH3);
                    $FbutIH3=round($A___AA__AA,2);
                    $A___AA__AA=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=round($A___AA_A__,2);
                    $A___AA_A__=$FbutIH3;
                    goto L53723;
                }
                $FbuH3=floatval($A___AA___A['money1'])*$A___AA__A_;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AA__AA=$FbutIH3;
                $FbuH3=floatval($A___AA___A['money2'])*$A___AA__A_;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AA_A__=$FbutIH3;
                L53723:
                $FbuH3=$A___A_AA_A['return_rule_detailed']==1;
                if ($FbuH3) {
                    $FbuvPvPH3='level' . $A__A___A__['level'];
                    unset($FbutIH4);
                    $FbutIH4=intval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_day']);
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $A___AA_AAA=$FbutIH3;
                    goto L54185;
                }
                unset($FbutIH3);
                $FbutIH3=intval($A___A_AA_A['return_day']);
                $A___AA_AAA=$FbutIH3;
                L54185:
                unset($FbutIH3);
                $FbutIH3=$A___AA__AA;
                $A___AAA___=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A___AA_AAA;
                $A___AAA__A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A___AAA___;
                $A___AAA_A_=$FbutIH3;
                goto L58381;
            }
            $FbuH3=$A___AA___A['type']==1;
            if ($FbuH3) {
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___AA___A['level'][$FbuvPvPH3]['money1'])/100;
                $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                unset($FbutIH6);
                $FbutIH6=$FbuH5;
                unset($FbutIH3);
                $FbutIH3=$FbutIH6;
                $A___AAA___=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___AA___A['level'][$FbuvPvPH3]['money2'])*$A___AA__A_;
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A___AA_A__=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___AA___A['level'][$FbuvPvPH3]['money1_score'])/100;
                $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                unset($FbutIH6);
                $FbutIH6=$FbuH5;
                unset($FbutIH3);
                $FbutIH3=$FbutIH6;
                $A___AAA_A_=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___AA___A['level'][$FbuvPvPH3]['money2_score'])*$A___AA__A_;
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A___AAA_AA=$FbutIH3;
                goto L56410;
            }
            $FbuH3=floatval($A___AA___A['money1'])/100;
            $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A___AAA___=$FbutIH3;
            $FbuH3=floatval($A___AA___A['money2'])*$A___AA__A_;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AA_A__=$FbutIH3;
            $FbuH3=floatval($A___AA___A['money1_score'])/100;
            $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A___AAA_A_=$FbutIH3;
            $FbuH3=floatval($A___AA___A['money2_score'])*$A___AA__A_;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAA_AA=$FbutIH3;
            L56410:
            $FbuH3=$A___AAA___<=0;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A___AA_A__;
                $A___AAA___=$FbutIH3;
            }
            $FbuH3=$A___AAA_A_<=0;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A___AAA_AA;
                $A___AAA_A_=$FbutIH3;
            }
            $FbuH3=$A___A_AA_A['type']==5;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AA_AAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAAA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAA__A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAAA_A=$FbutIH3;
                goto L58381;
            }
            $FbuH3=$A___A_AA_A['type']==1;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=1;
                $A___AA_AAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1;
                $A___AAA__A=$FbutIH3;
                goto L57614;
            }
            unset($FbutIH3);
            $FbutIH3=intval($A___AA___A['day']);
            $A___AA_AAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=intval($A___AA___A['day_score']);
            $A___AAA__A=$FbutIH3;
            L57614:
            $FbuH3=$A___AAA___/$A___AA_AAA;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___AAAA__,2);
            $A___AAAA__=$FbutIH3;
            $FbuH3=$A___AAA_A_/$A___AAA__A;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___AAAA_A,2);
            $A___AAAA_A=$FbutIH3;
            $FbuH3=$A___AAAA__<=0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A___AAAA_A<=0;
                $FbuH5=(bool)$FbuH4;
            }
            if ($FbuH5) {
                return false;
            }
            L58381:
            $FbuH3=$A___AA_AAA<=0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A___AAA__A<=0;
                $FbuH5=(bool)$FbuH4;
            }
            $FbuH7=(bool)$FbuH5;
            if ($FbuH7) {
                $FbuH6=$A___A_AA_A['type']!=5;
                $FbuH7=(bool)$FbuH6;
            }
            if(!($FbuH7))goto L58855;
            return false;
        } else {
            $FbuH3=$A___A_AA_A['type']==4;
            if ($FbuH3) {
                $FbuH3=$A___A_AA_A['return_rule_detailed']==1;
                if ($FbuH3) {
                    $FbuvPvPH3='level' . $A__A___A__['level'];
                    unset($FbutIH4);
                    $FbutIH4=intval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_day']);
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $A___AA_AAA=$FbutIH3;
                    $FbuvPvPH3='level' . $A__A___A__['level'];
                    $FbuH4=floatval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_total'])/100;
                    $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                    unset($FbutIH6);
                    $FbutIH6=$FbuH5;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH6;
                    $A___AA__AA=$FbutIH3;
                    $FbuvPvPH3='level' . $A__A___A__['level'];
                    $FbuH4=floatval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_total_score'])/100;
                    $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                    unset($FbutIH6);
                    $FbutIH6=$FbuH5;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH6;
                    $A___AA_A__=$FbutIH3;
                    goto L47302;
                }
                unset($FbutIH3);
                $FbutIH3=intval($A___A_AA_A['return_day']);
                $A___AA_AAA=$FbutIH3;
                $FbuH3=floatval($A___A_AA_A['return_total'])/100;
                $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A___AA__AA=$FbutIH3;
                $FbuH3=floatval($A___A_AA_A['return_total_score'])/100;
                $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A___AA_A__=$FbutIH3;
                L47302:
                unset($FbutIH3);
                $FbutIH3=$A___AA__AA;
                $A___AAA___=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A___AA_AAA;
                $A___AAA__A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A___AAA___;
                $A___AAA_A_=$FbutIH3;
                goto L49664;
            }
            $FbuH3=$A___A_AA_A['return_rule_detailed']==1;
            if ($FbuH3) {
                $FbuvPvPH3='level' . $A__A___A__['level'];
                unset($FbutIH4);
                $FbutIH4=intval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_day']);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AA_AAA=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_total'])/100;
                $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                unset($FbutIH6);
                $FbutIH6=$FbuH5;
                unset($FbutIH3);
                $FbutIH3=$FbutIH6;
                $A___AAA___=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                unset($FbutIH4);
                $FbutIH4=intval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_day_score']);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAA__A=$FbutIH3;
                $FbuvPvPH3='level' . $A__A___A__['level'];
                $FbuH4=floatval($A___A_AA_A['return_rule_content'][$FbuvPvPH3]['return_total_score'])/100;
                $FbuH5=$FbuH4*floatval($A__A___A_A['price']);
                unset($FbutIH6);
                $FbutIH6=$FbuH5;
                unset($FbutIH3);
                $FbutIH3=$FbutIH6;
                $A___AAA_A_=$FbutIH3;
                goto L49664;
            }
            $FbuH3=floatval($A___A_AA_A['return_total'])/100;
            $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A___AAA___=$FbutIH3;
            $FbuH3=floatval($A___A_AA_A['return_total_score'])/100;
            $FbuH4=$FbuH3*floatval($A__A___A_A['price']);
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A___AAA_A_=$FbutIH3;
            $FbuH3=$A___A_AA_A['type']==1;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=1;
                $A___AA_AAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1;
                $A___AAA__A=$FbutIH3;
                goto L49664;
            }
            unset($FbutIH3);
            $FbutIH3=intval($A___A_AA_A['return_day']);
            $A___AA_AAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=intval($A___A_AA_A['return_day_score']);
            $A___AAA__A=$FbutIH3;
            L49664:
            $FbuH3=$A___A_AA_A['type']==5;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AA_AAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAAA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAA__A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A___AAAA_A=$FbutIH3;
                goto L58855;
            }
            $FbuH3=$A___AA_AAA<=0;
            if ($FbuH3) {
                return false;
            }
            $FbuH3=$A___AAA___/$A___AA_AAA;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___AAAA__,2);
            $A___AAAA__=$FbutIH3;
            $FbuH3=$A___AAA_A_/$A___AAA__A;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($A___AAAA_A,2);
            $A___AAAA_A=$FbutIH3;
            $FbuH3=$A___AAAA__<=0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A___AAAA_A<=0;
                $FbuH5=(bool)$FbuH4;
            }
            if(!($FbuH5))goto L58855;
            return false;
        }
        L58855:
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$A__A___A__['id'];
        $FbuzAH3["total"]=$A___AAA___;
        $FbuzAH3["day"]=$A___AA_AAA;
        $FbuzAH3["order_id"]=$A__A___A_A['order_id'];
        $FbuzAH3["order_goods_id"]=$A__A___A_A['id'];
        $FbuzAH3["info"]=iserializer($A__A___A_A);
        $FbuzAH3["return_type"]=$A___A_AA_A['type'];
        $FbuzAH3["type"]=1;
        $FbuzAH3["itype"]=1;
        $FbuzAH3["status"]=0;
        $FbuzAH3["createtime"]=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___AAAAA_=$FbutIH3;
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$A__A___A__['id'];
        $FbuzAH3["total"]=$A___AAA_A_;
        $FbuzAH3["day"]=$A___AAA__A;
        $FbuzAH3["order_id"]=$A__A___A_A['order_id'];
        $FbuzAH3["order_goods_id"]=$A__A___A_A['id'];
        $FbuzAH3["info"]=iserializer($A__A___A_A);
        $FbuzAH3["return_type"]=$A___A_AA_A['type'];
        $FbuzAH3["type"]=2;
        $FbuzAH3["itype"]=1;
        $FbuzAH3["status"]=0;
        $FbuzAH3["createtime"]=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A___AAAAAA=$FbutIH3;
        $FbuOiRy301=4926;
        if (isset($GLOBALS["Ox6070"])) {
            $FbuOiRy301=$FbuBuEt43[0]*$FbuBuEt43[4];
            goto L60213;
        }
        $FbuOiRy301=$FbuBuEt43[4]*$FbuBuEt43[0];
        $FbuOiRy301=$FbuOiRy301+1656;
        L60213:
        $FbuH3=1*1;
        $FbuH4=$FbuH3+1876;
        $FbuH5=$FbuOiRy301==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[552]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[552]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[552]=$FbutIH3;
            goto L60923;
        }
        $FbuH3=2*18;
        $FbuH4=$FbuH3+185;
        $FbuH5=$FbuOiRy301==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[552]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[552]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[552]=$FbutIH3;
        }
        L60923:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=552;
        $GLOBALS["Ox9250"]="FbuTexfr";
        $GLOBALS["Ox9658"]="0xT_____4";
        $FbuH3=$A___A_AA_A['type']==4;
        if ($FbuH3) {
            $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAAA_['ntime']=$FbutIH3;
            $FbuH3=$A___AA__AA>0;
            if ($FbuH3) {
                if (!empty($A___A_AAAA)) {
                    unset($FbutIH3);
                    $FbutIH3=$A___A_AAAA[0];
                    $A___AAAAA_['daily']=$FbutIH3;
                    goto L62024;
                }
                $FbuvPH3=$A___AA__AA/$A___AA_AAA;
                unset($FbutIH4);
                $FbutIH4=round($FbuvPH3,2);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAAAA_['daily']=$FbutIH3;
                L62024:
                unset($FbutIH3);
                $FbutIH3=$A___AA__AA;
                $A___AAAAA_['total']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1;
                $A___AAAAA_['type']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=iserializer($A___A_AAAA);
                $A___AAAAA_['rule']=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                $FbuzAvPH3['order_id']=$A___AAAAA_['order_id'];
                $FbuzAvPH3['order_goods_id']=$A__A___A_A['id'];
                $FbuzAvPH3['type']=1;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
                $A__A______=$FbutIH3;
                $FbuU=empty($A__A______);
                if(!($FbuU))goto L62782;
                Db::name("bbfx_return_item")->insertGetId($A___AAAAA_);
            }
            L62782:
            $FbuH3=$A___AA_A__>0;
            if(!($FbuH3))goto L68873;
            $FbuH3=!empty($A___AA____);
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A___AA____[0];
                $A___AAAAA_['daily']=$FbutIH3;
                goto L63264;
            }
            $FbuvPH3=$A___AA_A__/$A___AA_AAA;
            unset($FbutIH4);
            $FbutIH4=round($FbuvPH3,2);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A___AAAAA_['daily']=$FbutIH3;
            L63264:
            unset($FbutIH3);
            $FbutIH3=$A___AA_A__;
            $A___AAAAA_['total']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=2;
            $A___AAAAA_['type']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=iserializer($A___AA____);
            $A___AAAAA_['rule']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=time();
            $A___AAAAA_['createtime']=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['order_id']=$A___AAAAA_['order_id'];
            $FbuzAvPH3['order_goods_id']=$A__A___A_A['id'];
            $FbuzAvPH3['type']=2;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
            $A__A______=$FbutIH3;
            $FbuU=empty($A__A______);
            if(!($FbuU))goto L68873;
            Db::name("bbfx_return_item")->insertGetId($A___AAAAA_);
        } else {
            unset($FbutIH3);
            $FbutIH3=$A___AAAA__;
            $A___AAAAA_['daily']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A___AAAA_A;
            $A___AAAAAA['daily']=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=false;
            $A__A_____A=$FbutIH3;
            $FbuH3=$A___A_AA_A['type']==2;
            if ($FbuH3) {
                if ($A___A_AA_A['dt_release']==1) {
                    if(!(isTodayComplete(($A__A___A__['id'] ?? null),true)))goto L66242;
                    unset($FbutIH3);
                    $FbutIH3=true;
                    $A__A_____A=$FbutIH3;
                    goto L66242;
                }
                $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
                unset($FbutIH4);
                $FbutIH4=strtotime($FbuvPH3);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAAAA_['ntime']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=date("Y-m-d");
                $A___AAAAA_['sdate']=$FbutIH3;
                $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
                unset($FbutIH4);
                $FbutIH4=strtotime($FbuvPH3);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAAAAA['ntime']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=date("Y-m-d");
                $A___AAAAAA['sdate']=$FbutIH3;
                goto L66242;
            }
            $FbuH3=$A___A_AA_A['type']==5;
            if ($FbuH3) {
                $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
                unset($FbutIH4);
                $FbutIH4=strtotime($FbuvPH3);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAAAA_['ntime']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=date("Y-m-d");
                $A___AAAAA_['sdate']=$FbutIH3;
                $FbuvPH3=date("Y-m-d 00:01:00") . " +1 day ";
                unset($FbutIH4);
                $FbutIH4=strtotime($FbuvPH3);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A___AAAAAA['ntime']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=date("Y-m-d");
                $A___AAAAAA['sdate']=$FbutIH3;
                goto L66242;
            }
            unset($FbutIH3);
            $FbutIH3=true;
            $A__A_____A=$FbutIH3;
            L66242:
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['order_id']=$A___AAAAA_['order_id'];
            $FbuzAvPH3['order_goods_id']=$A__A___A_A['id'];
            $FbuzAvPH3['type']=$A___AAAAA_['type'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
            $A__A______=$FbutIH3;
            $FbuH4=(bool)empty($A__A______);
            if ($FbuH4) {
                $FbuH3=$A___AAAAA_['total']>0;
                $FbuH4=(bool)$FbuH3;
            }
            if ($FbuH4) {
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_item")->insertGetId($A___AAAAA_);
                $A__A____A_=$FbutIH3;
                $FbuH4=(bool)$A__A_____A;
                if ($FbuH4) {
                    $FbuH3=$A___A_AA_A['type']!=5;
                    $FbuH4=(bool)$FbuH3;
                }
                if(!($FbuH4))goto L67281;
                self::setReturnToday($A__A____A_);
            }
            L67281:
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['order_id']=$A___AAAAAA['order_id'];
            $FbuzAvPH3['order_goods_id']=$A__A___A_A['id'];
            $FbuzAvPH3['type']=$A___AAAAAA['type'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
            $A__A______=$FbutIH3;
            $FbuH4=(bool)empty($A__A______);
            if ($FbuH4) {
                $FbuH3=$A___AAAAAA['total']>0;
                $FbuH4=(bool)$FbuH3;
            }
            if(!($FbuH4))goto L68873;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->insertGetId($A___AAAAAA);
            $A__A____A_=$FbutIH3;
            $FbuH4=(bool)$A__A_____A;
            if ($FbuH4) {
                $FbuH3=$A___A_AA_A['type']!=5;
                $FbuH4=(bool)$FbuH3;
            }
            if(!($FbuH4))goto L68873;
            self::setReturnToday($A__A____A_);
        }
        L68873:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[552];
        $GLOBALS["Ox9250"]=$Ox9591[552];
        $GLOBALS["Ox9658"]=$Ox3350[552];
        $FbuU=isset($FbuTrxfr);
        if ($FbuU) {
            throw $FbuTrxfr;
        }
        $FbuU=isset($FbuTexfr);
        if ($FbuU) {
            $FbuTexfrx=1;
            throw $FbuTexfr;
        }
        return;
}public static function unifyReturn()
{
        $__xend_args=array()+func_get_args();
        $FbuBuEt44=array();
        $FbuBuEt44[]=6;
        $FbuBuEt44[]=4;
        $FbuBuEt44[]=16;
        $FbuBuEt44[]=2;
        $FbuBuEt44[]=5;
        global $_W;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A__A___AA_=$FbutIH3;
        $FbuH3=$A__A___AA_['status']!=1;
        if ($FbuH3) {
            return false;
        }
        $FbuH3=$A__A___AA_['sign_release']>=1;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A__A___AA_['type']!=5;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return false;
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return")->where($FbuzAvPH3)->value("return_date");
        $A__A___AAA=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=$A__A___AAA;
        $A__A___AA_['return_date']=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=true;
        $A__A__A___=$FbutIH3;
        $FbuOiRy355=4099;
        if (isset($GLOBALS["Ox6070"])) {
            $FbuOiRy355=$FbuBuEt44[3]*$FbuBuEt44[4];
            goto L70983;
        }
        $FbuOiRy355=$FbuBuEt44[3]*$FbuBuEt44[4];
        $FbuOiRy355=$FbuOiRy355+3818;
        L70983:
        $FbuH3=19*2;
        $FbuH4=$FbuH3+3790;
        $FbuH5=$FbuOiRy355==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[654]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[654]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[654]=$FbutIH3;
            goto L71695;
        }
        $FbuH3=16*19;
        $FbuH4=$FbuH3-294;
        $FbuH5=$FbuOiRy355==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[654]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[654]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[654]=$FbutIH3;
        }
        L71695:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=654;
        $GLOBALS["Ox9250"]="FbuTexio";
        $GLOBALS["Ox9658"]="0xT_____5";
        $FbuzAvPvPH3=array();
        $FbuzAvPvPH3[]='neq';
        $FbuzAvPvPH3[]=date("Y-m-d");
        $FbuzAvPH4=array();
        $FbuzAvPH4['uniacid']=UNIACID;
        $FbuzAvPH4['return_type']=5;
        $FbuzAvPH4['status']=0;
        $FbuzAvPH4['sdate']=$FbuzAvPvPH3;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH4)->select();
        $A__A__A__A=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A__A__A_A_=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A__A__A_AA=$FbutIH3;
        unset($FbuEc1);
        $FbuEc1=array();
        foreach($A__A__A__A as $A__A__AA__=>$A__A__AA_A){$FbuEc1[$A__A__AA__]=$A__A__AA_A;};
        $Fbu1i=0;
        L72526:
        $FbuH3=$Fbu1i<count($FbuEc1);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $A__A__AA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A__A__AA__[$Fbu1i];
            $A__A__AA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$A__A__AA__];
            $A__A__AA_A=$FbutIH3;
            $FbuH3=$A__A__AA_A['type']==1;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A__A__AA_A;
                $A__A__A_A_[]=$FbutIH3;
            } else {
                unset($FbutIH3);
                $FbutIH3=$A__A__AA_A;
                $A__A__A_AA[]=$FbutIH3;
            }
            $Fbu1i=$Fbu1i+1;
            goto L72526;
        }
        unset($FbutIH3);
        $FbutIH3=0;
        $A__A__AAA_=$FbutIH3;
        $FbuH3=!empty($A__A__A__A);
        if ($FbuH3) {
            $FbuvPH3=date("Y-m-d 00:00:00") . " -1 day";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A__A__AAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=strtotime(date("Y-m-d 00:00:00"));
            $A__A_A____=$FbutIH3;
            $FbuzAvPvPvPH3=array();
            $FbuzAvPvPvPH3[]=$A__A__AAAA;
            $FbuzAvPvPvPH3[]=$A__A_A____;
            $FbuzAvPvPH4=array();
            $FbuzAvPvPH4[]='between';
            $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
            $FbuzAvPH5=array();
            $FbuzAvPH5['o.createtime']=$FbuzAvPvPH4;
            unset($FbutIH3);
            $FbutIH3=Order::getAchievement($FbuzAvPH5);
            $A__A__AAA_=$FbutIH3;
        }
        unset($FbutIH3);
        $FbutIH3=date("Y-m-d");
        $A__A_A___A=$FbutIH3;
        $FbuH3=!empty($A__A__A_A_);
        if ($FbuH3) {
            $FbuvPH3=$A__A___AA_['achievement_rate']/100;
            $FbuvPH4=$A__A__AAA_*$FbuvPH3;
            $FbuvPH5=$FbuvPH4/count($A__A__A_A_);
            unset($FbutIH6);
            $FbutIH6=round($FbuvPH5,2);
            unset($FbutIH3);
            $FbutIH3=$FbutIH6;
            $A__A_A__A_=$FbutIH3;
            $FbuH3=$A__A__AAA_>0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A__A_A__A_>0;
                $FbuH5=(bool)$FbuH4;
            }
            if ($FbuH5) {
                unset($FbuEc1);
                $FbuEc1=array();
                foreach($A__A__A_A_ as $A__A__AA__=>$A__A__AA_A){$FbuEc1[$A__A__AA__]=$A__A__AA_A;};
                $Fbu1i=0;
                L76072:
                $FbuH3=$Fbu1i<count($FbuEc1);
                if(!($FbuH3))goto L76998;
                unset($FbutIH3);
                $FbutIH3=array_keys($FbuEc1);
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A__A__AA__[$Fbu1i];
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$A__A__AA__];
                $A__A__AA_A=$FbutIH3;
                self::setReturnToday($A__A__AA_A,$A__A_A___A,$A__A_A__A_);
                $Fbu1i=$Fbu1i+1;
                goto L76072;
            }
            $FbuzAvPvPH3=array();
            $FbuzAvPvPH3[]='neq';
            $FbuzAvPvPH3[]=date("Y-m-d");
            $FbuzAvPH4=array();
            $FbuzAvPH4['uniacid']=UNIACID;
            $FbuzAvPH4['return_type']=5;
            $FbuzAvPH4['type']=1;
            $FbuzAvPH4['status']=0;
            $FbuzAvPH4['sdate']=$FbuzAvPvPH3;
            $FbuzAvPH5=array();
            $FbuzAvPH5['sdate']=$A__A_A___A;
            Db::name("bbfx_return_item")->where($FbuzAvPH4)->update($FbuzAvPH5);
        }
        L76998:
        $FbuH3=!empty($A__A__A_AA);
        if ($FbuH3) {
            $FbuvPH3=$A__A___AA_['achievement_rate']/100;
            $FbuvPH4=$A__A__AAA_*$FbuvPH3;
            $FbuvPH5=$FbuvPH4/count($A__A__A_AA);
            unset($FbutIH6);
            $FbutIH6=round($FbuvPH5,2);
            unset($FbutIH3);
            $FbutIH3=$FbutIH6;
            $A__A_A__AA=$FbutIH3;
            $FbuH3=$A__A__AAA_>0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A__A_A__AA>0;
                $FbuH5=(bool)$FbuH4;
            }
            if ($FbuH5) {
                unset($FbuEc1);
                $FbuEc1=array();
                foreach($A__A__A_AA as $A__A__AA__=>$A__A__AA_A){$FbuEc1[$A__A__AA__]=$A__A__AA_A;};
                $Fbu1i=0;
                L77928:
                $FbuH3=$Fbu1i<count($FbuEc1);
                if(!($FbuH3))goto L78854;
                unset($FbutIH3);
                $FbutIH3=array_keys($FbuEc1);
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A__A__AA__[$Fbu1i];
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$A__A__AA__];
                $A__A__AA_A=$FbutIH3;
                self::setReturnToday($A__A__AA_A,$A__A_A___A,$A__A_A__AA);
                $Fbu1i=$Fbu1i+1;
                goto L77928;
            }
            $FbuzAvPvPH3=array();
            $FbuzAvPvPH3[]='neq';
            $FbuzAvPvPH3[]=date("Y-m-d");
            $FbuzAvPH4=array();
            $FbuzAvPH4['uniacid']=UNIACID;
            $FbuzAvPH4['return_type']=5;
            $FbuzAvPH4['type']=2;
            $FbuzAvPH4['status']=0;
            $FbuzAvPH4['sdate']=$FbuzAvPvPH3;
            $FbuzAvPH5=array();
            $FbuzAvPH5['sdate']=$A__A_A___A;
            Db::name("bbfx_return_item")->where($FbuzAvPH4)->update($FbuzAvPH5);
        }
        L78854:
        $FbuH3=$A__A___AA_['sign_release']<=0;
        if ($FbuH3) {
            $FbuzAvPvPvPH3=array();
            $FbuzAvPvPvPH3[]=1;
            $FbuzAvPvPvPH3[]=2;
            $FbuzAvPvPH4=array();
            $FbuzAvPvPH4[]='in';
            $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
            $FbuzAvPvPH5=array();
            $FbuzAvPvPH5[]='neq';
            $FbuzAvPvPH5[]=date("Y-m-d");
            $FbuzAvPH6=array();
            $FbuzAvPH6['uniacid']=UNIACID;
            $FbuzAvPH6['return_type']=$FbuzAvPvPH4;
            $FbuzAvPH6['status']=0;
            $FbuzAvPH6['sdate']=$FbuzAvPvPH5;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH6)->select();
            $A__A__A__A=$FbutIH3;
            $FbuH3=!empty($A__A__A__A);
            if ($FbuH3) {
                unset($FbuEc1);
                $FbuEc1=array();
                foreach($A__A__A__A as $A__A__AA__=>$A__A__AA_A){$FbuEc1[$A__A__AA__]=$A__A__AA_A;};
                $Fbu1i=0;
                L79933:
                $FbuH3=$Fbu1i<count($FbuEc1);
                if(!($FbuH3))goto L80421;
                unset($FbutIH3);
                $FbutIH3=array_keys($FbuEc1);
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A__A__AA__[$Fbu1i];
                $A__A__AA__=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$A__A__AA__];
                $A__A__AA_A=$FbutIH3;
                self::setReturnToday($A__A__AA_A,date("Y-m-d"));
                $Fbu1i=$Fbu1i+1;
                goto L79933;
            }
            L80421:
            $FbuzAvPH3=array();
            $FbuzAvPH3[]='<';
            $FbuzAvPH3[]=time();
            $FbuzAH4=array();
            $FbuzAH4['uniacid']=UNIACID;
            $FbuzAH4['return_type']=4;
            $FbuzAH4['status']=0;
            $FbuzAH4['ntime']=$FbuzAvPH3;
            unset($FbutIH3);
            $FbutIH3=$FbuzAH4;
            $A__A_A_A__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($A__A_A_A__)->order("ntime asc")->select();
            $A__A__A__A=$FbutIH3;
            $FbuH3=!empty($A__A__A__A);
            if(!($FbuH3))goto L82214;
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A__A__A__A as $A__A__AA__=>$A__A__AA_A){$FbuEc1[$A__A__AA__]=$A__A__AA_A;};
            $Fbu1i=0;
            L81115:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L82214;
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $A__A__AA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A__A__AA__[$Fbu1i];
            $A__A__AA__=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$A__A__AA__];
            $A__A__AA_A=$FbutIH3;
            self::setReturnToday($A__A__AA_A);
            $Fbu1i=$Fbu1i+1;
            goto L81115;
        }
        L82214:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[654];
        $GLOBALS["Ox9250"]=$Ox9591[654];
        $GLOBALS["Ox9658"]=$Ox3350[654];
        $FbuU=isset($FbuRtxiox);
        if ($FbuU) {
            return $FbuRtxio;
        }
        $FbuU=isset($FbuTrxio);
        if ($FbuU) {
            throw $FbuTrxio;
        }
        $FbuU=isset($FbuTexio);
        if ($FbuU) {
            $FbuTexiox=1;
            throw $FbuTexio;
        }
        return $A__A__A___;
}public static function signRelease($A__A_AA_A_,$A__A_AA_AA=1)
{
        $__xend_args=array($A__A_AA_A_,$A__A_AA_AA)+func_get_args();
        $A__A_AA_A_=$__xend_args[0];
        $A__A_AA_AA=$__xend_args[1];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A__A_A_AA_=$FbutIH3;
        $FbuH3=$A__A_A_AA_['status']!=1;
        $FbuH5=(bool)$FbuH3;
        if (!$FbuH5) {
            $FbuH4=$A__A_A_AA_['sign_release']==0;
            $FbuH5=(bool)$FbuH4;
        }
        $FbuH7=(bool)$FbuH5;
        if (!$FbuH7) {
            $FbuH6=$A__A_A_AA_['sign_release']==3;
            $FbuH7=(bool)$FbuH6;
        }
        if ($FbuH7) {
            return __json(0,'未开启功能');
        }
        $FbuH3=$A__A_AA_AA==1;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A__A_A_AA_['sign_release']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启签到释放');
        }
        $FbuH3=$A__A_AA_AA==2;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A__A_A_AA_['sign_release']!=2;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启分享释放');
        }
        $FbuzAvPvPvPH3=array();
        $FbuzAvPvPvPH3[]=2;
        $FbuzAvPvPH4=array();
        $FbuzAvPvPH4[]='in';
        $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
        $FbuzAvPvPH5=array();
        $FbuzAvPvPH5[]='neq';
        $FbuzAvPvPH5[]=date("Y-m-d");
        $FbuzAvPH6=array();
        $FbuzAvPH6['uniacid']=UNIACID;
        $FbuzAvPH6['return_type']=$FbuzAvPvPH4;
        $FbuzAvPH6['user_id']=$A__A_AA_A_;
        $FbuzAvPH6['status']=0;
        $FbuzAvPH6['sdate']=$FbuzAvPvPH5;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH6)->select();
        $A__A_A_AAA=$FbutIH3;
        $FbuH3=!empty($A__A_A_AAA);
        if ($FbuH3) {
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A__A_A_AAA as $A__A_AA___=>$A__A_AA__A){$FbuEc1[$A__A_AA___]=$A__A_AA__A;};
            $Fbu1i=0;
            L85736:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L86210;
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $A__A_AA___=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A__A_AA___[$Fbu1i];
            $A__A_AA___=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$A__A_AA___];
            $A__A_AA__A=$FbutIH3;
            self::setReturnToday($A__A_AA__A);
            $Fbu1i=$Fbu1i+1;
            goto L85736;
        }
        L86210:
        self::completeConditionRelease($A__A_AA_A_);
        return __json(1,'操作成功');
}public static function setReturnToday($A__AAA_A__,$A__AAA_A_A="",$A__AAA_AA_=0)
{
        $__xend_args=array($A__AAA_A__,$A__AAA_A_A,$A__AAA_AA_)+func_get_args();
        $A__AAA_A__=$__xend_args[0];
        $A__AAA_A_A=$__xend_args[1];
        $A__AAA_AA_=$__xend_args[2];
        $FbuBuEt46=array();
        $FbuBuEt46[]=19;
        $FbuBuEt46[]=18;
        $FbuBuEt46[]=12;
        $FbuBuEt46[]=2;
        $FbuBuEt46[]=4;
        global $_W;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A__A_AAA__=$FbutIH3;
        $FbuH3=!is_array($A__AAA_A__);
        if (!($FbuH3)) {
            unset($FbutIH3);
            $FbutIH3=intval($A__AAA_A__);
            $A__A_AAA_A=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['status']=0;
            $FbuzAvPH3['id']=$A__A_AAA_A;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
            $A__AAA_A__=$FbutIH3;
        } else {
            $FbuzAvPH3=array();
            $FbuzAvPH3['id']=$A__AAA_A__['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->value("status");
            $A__AAA_A__['status']=$FbutIH3;
        }
        $FbuH4=(bool)empty($A__AAA_A__);
        if (!$FbuH4) {
            $FbuH3=$A__AAA_A__['status']==1;
            $FbuH4=(bool)$FbuH3;
        }
        $FbuH8=(bool)$FbuH4;
        if (!$FbuH8) {
            $FbuH5=!self::isTodayComplete($A__AAA_A__['user_id'],true);
            $FbuH7=(bool)$FbuH5;
            if ($FbuH7) {
                $FbuH6=$A__AAA_A__['return_type']!=5;
                $FbuH7=(bool)$FbuH6;
            }
            $FbuH8=(bool)$FbuH7;
        }
        if ($FbuH8) {
            return false;
        }
        unset($FbutIH3);
        $FbutIH3=intval($A__AAA_A__['day']);
        $A__A_AAAA_=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=iunserializer($A__AAA_A__['rule']);
        $A__A_AAAAA=$FbutIH3;
        $FbuOiRy395=6872;
        $FbuH3=$A__AAA_A__['return_type']==4;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=!empty($A__A_AAAAA);
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            $FbuOiRy395=$FbuBuEt46[3]*$FbuBuEt46[2];
            goto L89077;
        }
        $FbuH3=$A__AAA_A__['return_type']==5;
        if ($FbuH3) {
            $FbuOiRy395=$FbuBuEt46[3]*$FbuBuEt46[4];
            goto L89077;
        }
        $FbuOiRy395=$FbuBuEt46[2]*$FbuBuEt46[4];
        L89077:
        $FbuH3=15*4;
        $FbuH4=$FbuH3-12;
        $FbuH5=$FbuOiRy395==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=floatval($A__AAA_A__['total']);
            $A__AA__AA_=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A__AAA_A__['daily']);
            $A__AA__AAA=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A__AAA_A__['user_id'];
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A__AA___AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A__AA___AA);
            $A__AA___AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A__AA__AAA;
            $A__AA____A=$FbutIH3;
            $FbuH3=$A__AA___AA+$A__AA__AAA;
            if ($FbuH3>$A__AA__AA_) {
                $FbuH3=$A__AA__AA_-$A__AA___AA;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A__AA____A=$FbutIH3;
            }
            unset($FbutIH3);
            $FbutIH3=round($A__AA____A,2);
            $A__AA____A=$FbutIH3;
            goto L93708;
        }
        $FbuH3=7*4;
        $FbuH4=$FbuH3-4;
        $FbuH5=$FbuOiRy395==$FbuH4;
        if ($FbuH5) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            $FbuzAvPH3['item_type']=1;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->count();
            $A__AA_____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=intval($A__AA_____);
            $A__AA_____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A__AA____A=$FbutIH3;
            $FbuH3=$A__AA_____<$A__A_AAAA_;
            if(!($FbuH3))goto L93708;
            $FbuH3=$A__AA_____>0;
            if ($FbuH3) {
                $FbuH3=$A__AA_____-1;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A__AA___A_=$FbutIH3;
                goto L91170;
            }
            unset($FbutIH3);
            $FbutIH3=0;
            $A__AA___A_=$FbutIH3;
            L91170:
            $FbuH3=!empty($A__A_AAAAA[$A__AA___A_]);
            if(!($FbuH3))goto L93708;
            unset($FbutIH3);
            $FbutIH3=round($A__A_AAAAA[$A__AA___A_],2);
            $A__AA____A=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A__AAA_A__['user_id'];
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A__AA___AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A__AA___AA);
            $A__AA___AA=$FbutIH3;
            $FbuH3=$A__AA___AA+$A__AA____A;
            $FbuH4=$FbuH3>$A__AAA_A__['total'];
            if(!($FbuH4))goto L93708;
            $FbuH3=$A__AAA_A__['total']-$A__AA___AA;
            unset($FbutIH4);
            $FbutIH4=$FbuH3;
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A__AA____A=$FbutIH3;
            goto L93708;
        }
        $FbuH3=13*16;
        $FbuH4=$FbuH3-200;
        $FbuH5=$FbuOiRy395==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=$A__AAA_AA_;
            $A__AA____A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=intval($A__A_AAA__['achievement_return_limit']);
            $A__AA__A__=$FbutIH3;
            $FbuH3=$A__AA__A__>0;
            if ($FbuH3) {
                $FbuvPH3=$A__AA__A__/100;
                $FbuvPH4=$A__AAA_AA_*$FbuvPH3;
                unset($FbutIH5);
                $FbutIH5=round($FbuvPH4,2);
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A__AA__A_A=$FbutIH3;
                $FbuH3=$A__AA____A>$A__AA__A_A;
                if(!($FbuH3))goto L92920;
                unset($FbutIH3);
                $FbutIH3=$A__AA__A_A;
                $A__AA____A=$FbutIH3;
            }
            L92920:
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A__AAA_A__['user_id'];
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A__AA___AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($A__AA___AA);
            $A__AA___AA=$FbutIH3;
            $FbuH3=$A__AA___AA+$A__AA____A;
            if ($FbuH3>$A__AAA_A__['total']) {
                $FbuH3=$A__AAA_A__['total']-$A__AA___AA;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A__AA____A=$FbutIH3;
            }
            unset($FbutIH3);
            $FbutIH3=round($A__AA____A,2);
            $A__AA____A=$FbutIH3;
        }
        L93708:
        unset($FbutIH3);
        $FbutIH3=time();
        $A__AA_A___=$FbutIH3;
        $FbuOiRy397=6874;
        $FbuH3=!empty($A__AAA_A_A);
        if ($FbuH3) {
            $FbuOiRy397=$FbuBuEt46[0]*$FbuBuEt46[3];
            goto L93976;
        }
        $FbuOiRy397=$FbuBuEt46[0]*$FbuBuEt46[2];
        L93976:
        $FbuH3=15*9;
        $FbuH4=$FbuH3+93;
        $FbuH5=$FbuOiRy397==$FbuH4;
        if ($FbuH5) {
            unset($FbutIH3);
            $FbutIH3=date("Y-m-d");
            $A__AAA_A_A=$FbutIH3;
            goto L94302;
        }
        $FbuH3=18*17;
        $FbuH4=$FbuH3-268;
        $FbuH5=$FbuOiRy397==$FbuH4;
        L94302:
        $FbuzAvPH3=array();
        $FbuzAvPH3["uniacid"]=UNIACID;
        $FbuzAvPH3["pid"]=$A__AAA_A__['id'];
        $FbuzAvPH3["sdate"]=$A__AAA_A_A;
        $FbuzAvPH3["type"]=$A__AAA_A__['type'];
        $FbuzAvPH3["item_type"]=1;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->find();
        $A__AA_A__A=$FbutIH3;
        $FbuH3=!empty($A__AA_A__A);
        if ($FbuH3) {
            return false;
        }
        $FbuGiWq=isset($GLOBALS["Ox6070"]);
        if ($FbuGiWq) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[866]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[866]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[866]=$FbutIH3;
        } else {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[866]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[866]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[866]=$FbutIH3;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=866;
        $GLOBALS["Ox9250"]="FbuTexoq";
        $GLOBALS["Ox9658"]="0xT_____7";
        Db::startTrans();
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$A__AAA_A__['user_id'];
        $FbuzAH3["pid"]=$A__AAA_A__['id'];
        $FbuzAH3["sdate"]=$A__AAA_A_A;
        $FbuzAH3["money"]=$A__AA____A;
        $FbuzAH3["type"]=$A__AAA_A__['type'];
        $FbuzAH3["item_type"]=1;
        $FbuzAH3["status"]=1;
        $FbuzAH3["dztime"]=$A__AA_A___;
        $FbuzAH3["createtime"]=$A__AA_A___;
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $A__AA_A_A_=$FbutIH3;
        $FbuGiWq=isset($GLOBALS["Ox6070"]);
        if ($FbuGiWq) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[867]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[867]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[867]=$FbutIH3;
        } else {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[867]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[867]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[867]=$FbutIH3;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=867;
        $GLOBALS["Ox9250"]="FbuTexor";
        $GLOBALS["Ox9658"]="0xT_____6";
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A__AA_A_A_);
        $A__A_AAA_A=$FbutIH3;
        if ($A__A_AAA_A) {
            $FbuzAH3=array();
            $FbuzAH3['sdate']=$A__AAA_A_A;
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A__AA_A_AA=$FbutIH3;
            $FbuH3=$A__AAA_A__['return_type']==4;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=intval(date("m",$A__AAA_A__['ntime']));
                $A__AA_AA__=$FbutIH3;
                $FbuvPH3=date("Y-m-d H:i:s",$A__AAA_A__['ntime']) . " +1 month";
                unset($FbutIH4);
                $FbutIH4=strtotime($FbuvPH3);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A__AA_AA_A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=intval(date("m",$A__AA_AA_A));
                $A__AA_AAA_=$FbutIH3;
                $FbuH3=$A__AA_AAA_-$A__AA_AA__;
                if ($FbuH3>1) {
                    $FbuvPH3=date("Y-m-01 00:01:00",$A__AA_AA_A) . " -1 day";
                    unset($FbutIH4);
                    $FbutIH4=strtotime($FbuvPH3);
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $A__AA_AA_A=$FbutIH3;
                }
                unset($FbutIH3);
                $FbutIH3=$A__AA_AA_A;
                $A__AA_A_AA['ntime']=$FbutIH3;
                goto L99103;
            }
            $FbuvPH3=date("Y-m-d H:i:s") . " +1 day";
            unset($FbutIH4);
            $FbutIH4=strtotime($FbuvPH3);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A__AA_A_AA['ntime']=$FbutIH3;
            L99103:
            $FbuzAvPH3=array();
            $FbuzAvPH3['id']=$A__AAA_A__['id'];
            Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($A__AA_A_AA);
            unset($FbutIH3);
            $FbutIH3=$A__A_AAA_A;
            $A__AA_A_A_['id']=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum('money');
            $A__AA_AAAA=$FbutIH3;
            $FbuH3=$A__AAA_A__['return_type']==5;
            if ($FbuH3) {
                $FbuH3=$A__AA_AAAA>=$A__AAA_A__['total'];
                if(!($FbuH3))goto L100869;
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A__AAA_A__['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L100869;
            }
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['pid']=$A__AAA_A__['id'];
            $FbuzAvPH3['item_type']=1;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->count();
            $A__AA_____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=intval($A__AA_____);
            $A__AA_____=$FbutIH3;
            $FbuH3=$A__AA_____>=$A__A_AAAA_;
            $FbuH5=(bool)$FbuH3;
            if (!$FbuH5) {
                $FbuH4=$A__AA_AAAA>=$A__AAA_A__['total'];
                $FbuH5=(bool)$FbuH4;
            }
            if ($FbuH5) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A__AAA_A__['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
            }
            L100869:
            $FbuH3=$A__AA_A_A_['type']==1;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A__A_AAA__['base']['texts']['balance'];
                $A__AAA____=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1;
                $A__AAA___A=$FbutIH3;
                goto L101328;
            }
            unset($FbutIH3);
            $FbutIH3=$A__A_AAA__['base']['texts']['score'];
            $A__AAA____=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=2;
            $A__AAA___A=$FbutIH3;
            L101328:
            $FbuH3=$A__AA_A_A_['money']>0;
            if(!($FbuH3))goto L102844;
            User::setUserMoney($A__AA_A_A_['user_id'],$A__AA_A_A_['money'],$A__AAA___A,10,$A__AAA____,$A__AA_A_A_);
            self::autoTixian($A__AA_A_A_);
            unset($FbutIH3);
            $FbutIH3=User::getInfo($A__AA_A_A_['user_id']);
            $A__AAA__A_=$FbutIH3;
            $FbuH3=$A__AAA__A_['sup_uid']>0;
            $FbuH5=(bool)$FbuH3;
            if ($FbuH5) {
                $FbuH4=$A__AAA_A__['return_type']!=5;
                $FbuH5=(bool)$FbuH4;
            }
            if(!($FbuH5))goto L102844;
            self::setTeamRewardLayer($A__AAA__A_['sup_uid'],$A__AA_A_A_['money'],$A__AA_A_A_);
            self::zhituiAccelerate($A__AA_A_A_);
            self::jiandanAccelerate($A__AA_A_A_);
            self::pingjiAccelerate($A__AA_A_A_);
        }
        L102844:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[867];
        $GLOBALS["Ox9250"]=$Ox9591[867];
        $GLOBALS["Ox9658"]=$Ox3350[867];
        $FbuU=isset($FbuTrxor);
        if ($FbuU) {
            $FbuTexoq=$FbuTrxor;
            goto L103475;
        }
        $FbuU=isset($FbuTexor);
        if ($FbuU) {
            $FbuTexorx=1;
            $FbuTexoq=$FbuTexor;
            goto L103475;
        }
        Db::commit();
        goto L104024;
        L103475:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[866];
        $GLOBALS["Ox9250"]=$Ox9591[866];
        $GLOBALS["Ox9658"]=$Ox3350[866];
        $FbuH3=$FbuTexoq instanceof \Exception;
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=$FbuTexoq;
            $A__AAA__AA=$FbutIH3;
            unset($FbuTexoq);
            Db::rollback();
        }
        L104024:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[866];
        $GLOBALS["Ox9250"]=$Ox9591[866];
        $GLOBALS["Ox9658"]=$Ox3350[866];
        $FbuU=isset($FbuTrxoq);
        if ($FbuU) {
            throw $FbuTrxoq;
        }
        $FbuU=isset($FbuTexoq);
        if ($FbuU) {
            $FbuTexoqx=1;
            throw $FbuTexoq;
        }
        return;
}public static function setTeamRewardLayer($A__AAAAAAA,$A_A_______,$A_A______A,$A_A_____A_=1)
{
        $__xend_args=array($A__AAAAAAA,$A_A_______,$A_A______A,$A_A_____A_)+func_get_args();
        $A__AAAAAAA=$__xend_args[0];
        $A_A_______=$__xend_args[1];
        $A_A______A=$__xend_args[2];
        $A_A_____A_=$__xend_args[3];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A__AAA_AAA=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=intval($A__AAA_AAA['team_reward_layer']);
        $A__AAAA___=$FbutIH3;
        $FbuH3=$A__AAA_AAA['status']!=1;
        $FbuH5=(bool)$FbuH3;
        if (!$FbuH5) {
            $FbuH4=$A__AAAA___<=0;
            $FbuH5=(bool)$FbuH4;
        }
        $FbuH7=(bool)$FbuH5;
        if (!$FbuH7) {
            $FbuH6=$A__AAA_AAA['type']!=2;
            $FbuH7=(bool)$FbuH6;
        }
        if ($FbuH7) {
            return __json(0,'未开启功能');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($A__AAAAAAA);
        $A__AAAA__A=$FbutIH3;
        $FbuU=empty($A__AAAA__A);
        if ($FbuU) {
            return __json(0,'用户信息错误');
        }
        $FbuH3=$A__AAAA__A['is_distributor']==1;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A__AAAA__A['distributor_status']==1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['return_type']=2;
            $FbuzAvPH3['user_id']=$A__AAAA__A['id'];
            $FbuzAvPH3['status']=0;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->find();
            $A__AAAA_A_=$FbutIH3;
            $FbuH3=!empty($A__AAAA_A_);
            if(!($FbuH3))goto L110188;
            unset($FbutIH3);
            $FbutIH3=self::isTodayComplete($A__AAAA__A['id']);
            $A__AAAA_AA=$FbutIH3;
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$A__AAAA__A['id'];
            $FbuzAH3["pid"]=$A__AAAA_A_['id'];
            $FbuzAH3["sdate"]=$A_A______A['sdate'];
            $FbuzAH3["money"]=$A_A_______;
            $FbuzAH3["type"]=$A__AAAA_A_['type'];
            $FbuzAH3["item_type"]=3;
            $FbuzAH3["item_id"]=$A_A______A['id'];
            $FbuzAH3["status"]=0;
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A__AAAAA__=$FbutIH3;
            if ($A__AAAA_AA) {
                unset($FbutIH3);
                $FbutIH3=1;
                $A__AAAAA__['status']=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=time();
                $A__AAAAA__['dztime']=$FbutIH3;
            }
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[962]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[962]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[962]=$FbutIH3;
                goto L108328;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[962]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[962]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[962]=$FbutIH3;
            L108328:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=962;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTexrh";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT_____8";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A__AAAAA__);
            $A__AAAAA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A__AAAAA_A;
            $A__AAAAA__['id']=$FbutIH3;
            if ($A__AAAA_AA) {
                User::setUserMoney($A__AAAAA__['user_id'],$A__AAAAA__['money'],$A__AAAA_A_['type'],55,'团队层数',$A__AAAAA__);
                self::autoTixian($A__AAAAA__);
            }
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[962];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[962];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[962];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrxrh);
            if ($FbuU) {
                throw $FbuTrxrh;
            }
            $FbuU=isset($FbuTexrh);
            if(!($FbuU))goto L110188;
            $FbuTexrhx=1;
            throw $FbuTexrh;
        }
        L110188:
        $FbuoB6=$A_A_____A_;
        $FbuoB7=$A_A_____A_+1;
        $A_A_____A_=$FbuoB7;
        $FbuH3=$A__AAAA___>$A_A_____A_;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A__AAAA__A['sup_uid']>0;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            $FbuGiWg=self::setTeamRewardLayer($A__AAAA__A['sup_uid'],$A_A_______,$A_A______A,$A_A_____A_);
            return $FbuGiWg;
        }
        return __json(1,'操作成功');
}public static function isTodayComplete($A_A____A__,$A_A____A_A=false)
{
        $__xend_args=array($A_A____A__,$A_A____A_A)+func_get_args();
        $A_A____A__=$__xend_args[0];
        $A_A____A_A=$__xend_args[1];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A_A_____AA=$FbutIH3;
        $FbuH3=$A_A_____AA['sign_release']==0;
        if ($FbuH3) {
            return true;
        }
        $FbuH3=$A_A_____AA['sign_release']==1;
        $FbuH4=(bool)$FbuH3;
        if ($FbuH4) {
            $FbuH4=(bool)Signin::isTodaySign($A_A____A__);
        }
        if ($FbuH4) {
            return true;
        }
        $FbuH3=$A_A_____AA['sign_release']==2;
        $FbuH4=(bool)$FbuH3;
        if ($FbuH4) {
            $FbuH4=(bool)User::isTodayShare($A_A____A__);
        }
        if ($FbuH4) {
            return true;
        }
        $FbuH3=$A_A_____AA['sign_release']==3;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=!$A_A____A_A;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return true;
        }
        return false;
}public static function completeConditionRelease($A_A__A__A_)
{
        $__xend_args=array($A_A__A__A_)+func_get_args();
        $A_A__A__A_=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=strtotime(date("Y-m-d 00:00:00"));
        $A_A____AA_=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=strtotime(date("Y-m-d 23:59:59"));
        $A_A____AAA=$FbutIH3;
        $FbuzAvPvPvPH3=array();
        $FbuzAvPvPvPH3[]=$A_A____AA_;
        $FbuzAvPvPvPH3[]=$A_A____AAA;
        $FbuzAvPvPH4=array();
        $FbuzAvPvPH4[]='between';
        $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
        $FbuzAvPH5=array();
        $FbuzAvPH5['uniacid']=UNIACID;
        $FbuzAvPH5['user_id']=$A_A__A__A_;
        $FbuzAvPH5['type']=1;
        $FbuzAvPH5['status']=0;
        $FbuzAvPH5['createtime']=$FbuzAvPvPH4;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH5)->select();
        $A_A___A___=$FbutIH3;
        $FbuzAvPvPvPH3=array();
        $FbuzAvPvPvPH3[]=$A_A____AA_;
        $FbuzAvPvPvPH3[]=$A_A____AAA;
        $FbuzAvPvPH4=array();
        $FbuzAvPvPH4[]='between';
        $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
        $FbuzAvPH5=array();
        $FbuzAvPH5['uniacid']=UNIACID;
        $FbuzAvPH5['user_id']=$A_A__A__A_;
        $FbuzAvPH5['type']=2;
        $FbuzAvPH5['status']=0;
        $FbuzAvPH5['createtime']=$FbuzAvPvPH4;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH5)->select();
        $A_A___A__A=$FbutIH3;
        $FbuH3=!empty($A_A___A___);
        if ($FbuH3) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['type']=1;
            $FbuzAvPH3['user_id']=$A_A__A__A_;
            $FbuzAvPH3['status']=0;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->field("id,type,user_id,total")->select();
            $A_A___A_A_=$FbutIH3;
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A___A_A_ as $A_A___A_AA){$FbuEc1[]=$A_A___A_AA;};
            $Fbu1i=0;
            L114828:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if ($FbuH3) {
                $Fbu1Key=array_keys($FbuEc1);
                $Fbu1Key=$Fbu1Key[$Fbu1i];
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$Fbu1Key];
                $A_A___A_AA=$FbutIH3;
                unset($FbuEc2);
                $FbuEc2=array();
                foreach($A_A___A___ as &$A_A___AA__){$FbuEc2[]=&$A_A___AA__;};
                if (is_array($A_A___A___)) {
                    unset($FbutIH3);
                    $FbutIH3=&$FbuEc2;
                    $A_A___A___=&$FbutIH3;
                }
                $Fbu2i=0;
                L115474:
                $FbuH3=$Fbu2i<count($FbuEc2);
                if ($FbuH3) {
                    $Fbu2Key=array_keys($FbuEc2);
                    $Fbu2Key=$Fbu2Key[$Fbu2i];
                    unset($FbutIH3);
                    $FbutIH3=&$FbuEc2[$Fbu2Key];
                    $A_A___AA__=&$FbutIH3;
                    $FbuH3=$A_A___AA__['status']==1;
                    if ($FbuH3) {
                        unset($FbutIH3);
                        $FbutIH3="加速奖";
                        $A_A___AA_A=$FbutIH3;
                        $FbuH3=$A_A___AA__['item_type']==52;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="直推加速";
                            $A_A___AA_A=$FbutIH3;
                            goto L117210;
                        }
                        $FbuH3=$A_A___AA__['item_type']==53;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="见单加速";
                            $A_A___AA_A=$FbutIH3;
                            goto L117210;
                        }
                        $FbuH3=$A_A___AA__['item_type']==54;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="平级加速";
                            $A_A___AA_A=$FbutIH3;
                        }
                        L117210:
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['uniacid']=UNIACID;
                        $FbuzAvPH3['user_id']=$A_A___A_AA['user_id'];
                        $FbuzAvPH3['pid']=$A_A___A_AA['id'];
                        $FbuzAvPH3['status']=1;
                        unset($FbutIH3);
                        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
                        $A_A___AAA_=$FbutIH3;
                        $FbuH3=$A_A___AAA_>=$A_A___A_AA['total'];
                        if ($FbuH3) {
                            $FbuzAvPH3=array();
                            $FbuzAvPH3['id']=$A_A___A_AA['id'];
                            $FbuzAvPH4=array();
                            $FbuzAvPH4['status']=1;
                            Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                            goto L119924;
                        }
                        unset($FbutIH3);
                        $FbutIH3=$A_A___AA__['money'];
                        $A_A___AAAA=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=0;
                        $A_A__A____=$FbutIH3;
                        $FbuH3=$A_A___AAA_+$A_A___AAAA;
                        if ($FbuH3>=$A_A___A_AA['total']) {
                            $FbuH3=$A_A___A_AA['total']-$A_A___AAA_;
                            unset($FbutIH4);
                            $FbutIH4=$FbuH3;
                            unset($FbutIH3);
                            $FbutIH3=$FbutIH4;
                            $A_A__A___A=$FbutIH3;
                            unset($FbutIH3);
                            $FbutIH3=1;
                            $A_A__A____=$FbutIH3;
                            goto L118764;
                        }
                        unset($FbutIH3);
                        $FbutIH3=$A_A___AAAA;
                        $A_A__A___A=$FbutIH3;
                        L118764:
                        unset($FbutIH3);
                        $FbutIH3=1;
                        $A_A___AA__['status']=$FbutIH3;
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['id']=$A_A___AA__['id'];
                        $FbuzAvPH4=array();
                        $FbuzAvPH4['status']=1;
                        $FbuzAvPH4['dztime']=time();
                        $FbuzAvPH4['money']=$A_A__A___A;
                        $FbuzAvPH4['pid']=$A_A___A_AA['id'];
                        Db::name("bbfx_return_log")->where($FbuzAvPH3)->update($FbuzAvPH4);
                        User::setUserMoney($A_A___A_AA['user_id'],$A_A__A___A,$A_A___A_AA['type'],$A_A___AA__['item_type'],$A_A___AA_A,$A_A___AA__);
                        unset($FbutIH3);
                        $FbutIH3=$A_A__A___A;
                        $A_A___AA__['money']=$FbutIH3;
                        self::autoTixian($A_A___AA__);
                        $FbuH3=$A_A__A____==1;
                        if(!($FbuH3))goto L119878;
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['id']=$A_A___A_AA['id'];
                        $FbuzAvPH4=array();
                        $FbuzAvPH4['status']=1;
                        Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                        goto L119924;
                    }
                    L119878:
                    $Fbu2i=$Fbu2i+1;
                    goto L115474;
                }
                L119924:
                unset($A_A___AA__);
                $Fbu1i=$Fbu1i+1;
                goto L114828;
            }
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A___A___ as $A_A___AA__){$FbuEc1[]=$A_A___AA__;};
            $Fbu1i=0;
            L120118:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L120855;
            $Fbu1Key=array_keys($FbuEc1);
            $Fbu1Key=$Fbu1Key[$Fbu1i];
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$Fbu1Key];
            $A_A___AA__=$FbutIH3;
            $FbuH3=$A_A___AA__['status']!=1;
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A___AA__['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                $FbuzAvPH4['dztime']=time();
                Db::name("bbfx_return_log")->where($FbuzAvPH3)->update($FbuzAvPH4);
            }
            $Fbu1i=$Fbu1i+1;
            goto L120118;
        }
        L120855:
        $FbuH3=!empty($A_A___A__A);
        if ($FbuH3) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['type']=2;
            $FbuzAvPH3['user_id']=$A_A__A__A_;
            $FbuzAvPH3['status']=0;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->field("id,type,user_id,total")->select();
            $A_A___A_A_=$FbutIH3;
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A___A_A_ as $A_A___A_AA){$FbuEc1[]=$A_A___A_AA;};
            $Fbu1i=0;
            L121570:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if ($FbuH3) {
                $Fbu1Key=array_keys($FbuEc1);
                $Fbu1Key=$Fbu1Key[$Fbu1i];
                unset($FbutIH3);
                $FbutIH3=$FbuEc1[$Fbu1Key];
                $A_A___A_AA=$FbutIH3;
                unset($FbuEc2);
                $FbuEc2=array();
                foreach($A_A___A__A as &$A_A___AA__){$FbuEc2[]=&$A_A___AA__;};
                if (is_array($A_A___A__A)) {
                    unset($FbutIH3);
                    $FbutIH3=&$FbuEc2;
                    $A_A___A__A=&$FbutIH3;
                }
                $Fbu2i=0;
                L122216:
                $FbuH3=$Fbu2i<count($FbuEc2);
                if ($FbuH3) {
                    $Fbu2Key=array_keys($FbuEc2);
                    $Fbu2Key=$Fbu2Key[$Fbu2i];
                    unset($FbutIH3);
                    $FbutIH3=&$FbuEc2[$Fbu2Key];
                    $A_A___AA__=&$FbutIH3;
                    $FbuH3=$A_A___AA__['status']==1;
                    if ($FbuH3) {
                        unset($FbutIH3);
                        $FbutIH3="加速奖";
                        $A_A___AA_A=$FbutIH3;
                        $FbuH3=$A_A___AA__['item_type']==52;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="直推加速";
                            $A_A___AA_A=$FbutIH3;
                            goto L123952;
                        }
                        $FbuH3=$A_A___AA__['item_type']==53;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="见单加速";
                            $A_A___AA_A=$FbutIH3;
                            goto L123952;
                        }
                        $FbuH3=$A_A___AA__['item_type']==54;
                        if ($FbuH3) {
                            unset($FbutIH3);
                            $FbutIH3="平级加速";
                            $A_A___AA_A=$FbutIH3;
                        }
                        L123952:
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['uniacid']=UNIACID;
                        $FbuzAvPH3['user_id']=$A_A___A_AA['user_id'];
                        $FbuzAvPH3['pid']=$A_A___A_AA['id'];
                        $FbuzAvPH3['status']=1;
                        unset($FbutIH3);
                        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
                        $A_A___AAA_=$FbutIH3;
                        $FbuH3=$A_A___AAA_>=$A_A___A_AA['total'];
                        if ($FbuH3) {
                            $FbuzAvPH3=array();
                            $FbuzAvPH3['id']=$A_A___A_AA['id'];
                            $FbuzAvPH4=array();
                            $FbuzAvPH4['status']=1;
                            Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                            goto L126529;
                        }
                        unset($FbutIH3);
                        $FbutIH3=$A_A___AA__['money'];
                        $A_A___AAAA=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=0;
                        $A_A__A____=$FbutIH3;
                        $FbuH3=$A_A___AAA_+$A_A___AAAA;
                        if ($FbuH3>=$A_A___A_AA['total']) {
                            $FbuH3=$A_A___A_AA['total']-$A_A___AAA_;
                            unset($FbutIH4);
                            $FbutIH4=$FbuH3;
                            unset($FbutIH3);
                            $FbutIH3=$FbutIH4;
                            $A_A__A___A=$FbutIH3;
                            unset($FbutIH3);
                            $FbutIH3=1;
                            $A_A__A____=$FbutIH3;
                            goto L125506;
                        }
                        unset($FbutIH3);
                        $FbutIH3=$A_A___AAAA;
                        $A_A__A___A=$FbutIH3;
                        L125506:
                        unset($FbutIH3);
                        $FbutIH3=1;
                        $A_A___AA__['status']=$FbutIH3;
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['id']=$A_A___AA__['id'];
                        $FbuzAvPH4=array();
                        $FbuzAvPH4['status']=1;
                        $FbuzAvPH4['dztime']=time();
                        $FbuzAvPH4['money']=$A_A__A___A;
                        $FbuzAvPH4['pid']=$A_A___A_AA['id'];
                        Db::name("bbfx_return_log")->where($FbuzAvPH3)->update($FbuzAvPH4);
                        User::setUserMoney($A_A___A_AA['user_id'],$A_A__A___A,$A_A___A_AA['type'],$A_A___AA__['item_type'],$A_A___AA_A,$A_A___AA__);
                        $FbuH3=$A_A__A____==1;
                        if(!($FbuH3))goto L126483;
                        $FbuzAvPH3=array();
                        $FbuzAvPH3['id']=$A_A___A_AA['id'];
                        $FbuzAvPH4=array();
                        $FbuzAvPH4['status']=1;
                        Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                        goto L126529;
                    }
                    L126483:
                    $Fbu2i=$Fbu2i+1;
                    goto L122216;
                }
                L126529:
                unset($A_A___AA__);
                $Fbu1i=$Fbu1i+1;
                goto L121570;
            }
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A___A__A as $A_A___AA__){$FbuEc1[]=$A_A___AA__;};
            $Fbu1i=0;
            L126723:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L127460;
            $Fbu1Key=array_keys($FbuEc1);
            $Fbu1Key=$Fbu1Key[$Fbu1i];
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$Fbu1Key];
            $A_A___AA__=$FbutIH3;
            $FbuH3=$A_A___AA__['status']!=1;
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A___AA__['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                $FbuzAvPH4['dztime']=time();
                Db::name("bbfx_return_log")->where($FbuzAvPH3)->update($FbuzAvPH4);
            }
            $Fbu1i=$Fbu1i+1;
            goto L126723;
        }
        L127460:
        return __json(1,'操作成功');
}public static function zhituiAccelerate($A_A_A___A_)
{
        $__xend_args=array($A_A_A___A_)+func_get_args();
        $A_A_A___A_=$__xend_args[0];
        $FbuBuEt50=array();
        $FbuBuEt50[]=4;
        $FbuBuEt50[]=7;
        $FbuBuEt50[]=12;
        $FbuBuEt50[]=12;
        $FbuBuEt50[]=13;
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A_A__A__AA=$FbutIH3;
        $FbuH3=$A_A__A__AA['status']!=1;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$A_A__A__AA['is_accelerate']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启功能');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A__A__AA['accelerate_rule'];
        $A_A__A_A__=$FbutIH3;
        $FbuU=empty($A_A__A_A__);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A__A_A__['zhitui_reward'];
        $A_A__A_A_A=$FbutIH3;
        $FbuU=empty($A_A__A_A_A);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($A_A_A___A_['user_id']);
        $A_A__A_AA_=$FbutIH3;
        $FbuU=empty($A_A__A_AA_);
        if ($FbuU) {
            return __json(0,'用户信息错误');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($A_A__A_AA_['sup_uid']);
        $A_A__A_AAA=$FbutIH3;
        $FbuU=empty($A_A__A_AAA);
        if ($FbuU) {
            return __json(0,'推荐人用户信息错误');
        }
        $FbuH3=$A_A__A_AAA['is_distributor']!=1;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$A_A__A_AAA['distributor_status']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $FbuOiRy604=2212;
        $FbuH3=$A_A_A___A_['type']==2;
        if ($FbuH3) {
            $FbuOiRy604=$FbuBuEt50[2]*$FbuBuEt50[0];
            goto L130657;
        }
        $FbuOiRy604=$FbuBuEt50[2]*$FbuBuEt50[0];
        $FbuOiRy604=$FbuOiRy604+958;
        L130657:
        $FbuH3=15*6;
        $FbuH4=$FbuH3+916;
        $FbuH5=$FbuOiRy604==$FbuH4;
        if ($FbuH5) {
            $FbuvPvPH3="level" . $A_A__A_AAA['level'];
            $FbuH4=round($A_A__A_A_A[$FbuvPvPH3]['reward_rate'],2)/100;
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A_A__AA___=$FbutIH3;
            goto L131370;
        }
        $FbuH3=18*4;
        $FbuH4=$FbuH3-24;
        $FbuH5=$FbuOiRy604==$FbuH4;
        if ($FbuH5) {
            $FbuvPvPH3="level" . $A_A__A_AAA['level'];
            $FbuH4=round($A_A__A_A_A[$FbuvPvPH3]['reward_rate_score'],2)/100;
            unset($FbutIH5);
            $FbutIH5=$FbuH4;
            unset($FbutIH3);
            $FbutIH3=$FbutIH5;
            $A_A__AA___=$FbutIH3;
        }
        L131370:
        $FbuH3=$A_A__AA___*$A_A_A___A_['money'];
        unset($FbutIH4);
        $FbutIH4=$FbuH3;
        $A_A__AA__A=$FbutIH4;
        $FbuH3=$A_A__AA__A<=0;
        if ($FbuH3) {
            return __json(0,'未配置直推加速奖励');
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['type']=$A_A_A___A_['type'];
        $FbuzAvPH3['user_id']=$A_A__A_AAA['id'];
        $FbuzAvPH3['status']=0;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->field("id,type,user_id,total")->select();
        $A_A__AA_A_=$FbutIH3;
        $FbuU=empty($A_A__AA_A_);
        if ($FbuU) {
            return __json(0,'没有返还记录');
        }
        unset($FbutIH3);
        $FbutIH3=self::isTodayComplete($A_A__A_AAA['id']);
        $A_A__AA_AA=$FbutIH3;
        $FbuH3=!$A_A__AA_AA;
        if ($FbuH3) {
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$A_A__A_AAA['id'];
            $FbuzAH3["pid"]=0;
            $FbuzAH3["sdate"]=$A_A_A___A_['sdate'];
            $FbuzAH3["money"]=$A_A__AA__A;
            $FbuzAH3["type"]=$A_A_A___A_['type'];
            $FbuzAH3["item_type"]=52;
            $FbuzAH3["item_id"]=$A_A_A___A_['id'];
            $FbuzAH3["status"]=0;
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A_A__AAA__=$FbutIH3;
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[1314]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[1314]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[1314]=$FbutIH3;
                goto L133951;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[1314]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[1314]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[1314]=$FbutIH3;
            L133951:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=1314;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTex12j";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT_____9";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_A__AAA__);
            $A_A__AAA_A=$FbutIH3;
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[1314];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[1314];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[1314];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrx12j);
            if ($FbuU) {
                throw $FbuTrx12j;
            }
            $FbuU=isset($FbuTex12j);
            if(!($FbuU))goto L140981;
            $FbuTex12jx=1;
            throw $FbuTex12j;
        } else {
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A__AA_A_ as $A_A__AAAAA){$FbuEc1[]=$A_A__AAAAA;};
            $Fbu1i=0;
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L140981;
            $Fbu1Key=array_keys($FbuEc1);
            $Fbu1Key=$Fbu1Key[$Fbu1i];
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$Fbu1Key];
            $A_A__AAAAA=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A_A__AAAAA['user_id'];
            $FbuzAvPH3['pid']=$A_A__AAAAA['id'];
            $FbuzAvPH3['status']=1;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A_A_A_____=$FbutIH3;
            $FbuH3=$A_A_A_____>=$A_A__AAAAA['total'];
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A__AAAAA['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L140923;
            }
            $FbuH3=$A_A_A_____+$A_A__AA__A;
            if ($FbuH3>=$A_A__AAAAA['total']) {
                $FbuH3=$A_A__AAAAA['total']-$A_A_A_____;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_A_A____A=$FbutIH3;
                $FbuH3=$A_A__AA__A-$A_A_A____A;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_A__AA__A=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A__AAAAA['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L137568;
            }
            unset($FbutIH3);
            $FbutIH3=$A_A__AA__A;
            $A_A_A____A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A_A__AA__A=$FbutIH3;
            L137568:
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$A_A__AAAAA['user_id'];
            $FbuzAH3["pid"]=$A_A__AAAAA['id'];
            $FbuzAH3["sdate"]=$A_A_A___A_['sdate'];
            $FbuzAH3["money"]=$A_A_A____A;
            $FbuzAH3["type"]=$A_A__AAAAA['type'];
            $FbuzAH3["item_type"]=52;
            $FbuzAH3["item_id"]=$A_A_A___A_['id'];
            $FbuzAH3["status"]=1;
            $FbuzAH3["dztime"]=time();
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A_A__AAA__=$FbutIH3;
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[1327]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[1327]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[1327]=$FbutIH3;
                goto L138749;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[1327]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[1327]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[1327]=$FbutIH3;
            L138749:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=1327;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTex12w";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT____10";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_A__AAA__);
            $A_A__AAA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A_A__AAA_A;
            $A_A__AAA__['id']=$FbutIH3;
            User::setUserMoney($A_A__AAA__['user_id'],$A_A__AAA__['money'],$A_A__AAAAA['type'],52,'直推加速',$A_A__AAA__);
            self::autoTixian($A_A__AAA__);
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[1327];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[1327];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[1327];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrx12w);
            if ($FbuU) {
                throw $FbuTrx12w;
            }
            $FbuU=isset($FbuTex12w);
            if ($FbuU) {
                $FbuTex12wx=1;
                throw $FbuTex12w;
            }
            $FbuH3=$A_A__AA__A<=0;
            if(!($FbuH3))goto L140923;
            goto L140981;
            L140923:
            $Fbu1i=$Fbu1i+1;
        }
        L140981:
        return __json(1,'操作成功');
}public static function jiandanAccelerate($A_A_AA__A_,$A_A_AA__AA=[],$A_A_AA_A__=[],$A_A_AA_A_A=[],$A_A_AA_AA_=0)
{
        $__xend_args=array($A_A_AA__A_,$A_A_AA__AA,$A_A_AA_A__,$A_A_AA_A_A,$A_A_AA_AA_)+func_get_args();
        $A_A_AA__A_=$__xend_args[0];
        $A_A_AA__AA=$__xend_args[1];
        $A_A_AA_A__=$__xend_args[2];
        $A_A_AA_A_A=$__xend_args[3];
        $A_A_AA_AA_=$__xend_args[4];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A_A_A___AA=$FbutIH3;
        $FbuH3=$A_A_A___AA['status']!=1;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$A_A_A___AA['is_accelerate']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启功能');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A_A___AA['accelerate_rule'];
        $A_A_A__A__=$FbutIH3;
        $FbuU=empty($A_A_A__A__);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A_A__A__['jiandan_reward'];
        $A_A_A__A_A=$FbutIH3;
        $FbuU=empty($A_A_A__A_A);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        $FbuU=empty($A_A_AA__AA);
        if (!($FbuU)) {
            unset($FbutIH3);
            $FbutIH3=User::getInfo($A_A_AA__A_['user_id']);
            $A_A_A__AA_=$FbutIH3;
            $FbuU=empty($A_A_A__AA_);
            if ($FbuU) {
                return __json(0,'用户信息错误');
            }
            unset($FbutIH3);
            $FbutIH3=$A_A_A__AA_['id'];
            $A_A_AA_A__[]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=User::getInfo($A_A_A__AA_['sup_uid']);
            $A_A_AA__AA=$FbutIH3;
            $FbuU=empty($A_A_AA__AA);
            if(!($FbuU))goto L143881;
            return __json(0,'推荐人用户信息错误');
        } else {
            unset($FbutIH3);
            $FbutIH3=User::getInfo($A_A_AA__AA['sup_uid']);
            $A_A_AA__AA=$FbutIH3;
        }
        L143881:
        $FbuU=in_array($A_A_AA__AA['id'],$A_A_AA_A__);
        if ($FbuU) {
            return __json(0,'出现死循环');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A_AA__AA['id'];
        $A_A_AA_A__[]=$FbutIH3;
        $FbuH3=$A_A_AA__AA['is_distributor']==1;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$A_A_AA__AA['distributor_status']==1;
            $FbuH5=(bool)$FbuH4;
        }
        $FbuH7=(bool)$FbuH5;
        if ($FbuH7) {
            $FbuH6=!in_array($A_A_AA__AA['level'],$A_A_AA_A_A);
            $FbuH7=(bool)$FbuH6;
        }
        if ($FbuH7) {
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['type']=$A_A_AA__A_['type'];
            $FbuzAvPH3['user_id']=$A_A_AA__AA['id'];
            $FbuzAvPH3['status']=0;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->field("id,type,user_id,total")->select();
            $A_A_A__AAA=$FbutIH3;
            $FbuH3=!empty($A_A_A__AAA);
            if(!($FbuH3))goto L155079;
            unset($FbutIH3);
            $FbutIH3=$A_A_AA__AA['level'];
            $A_A_AA_A_A[]=$FbutIH3;
            $FbuH3=$A_A_AA__A_['type']==2;
            if ($FbuH3) {
                $FbuvPvPH3="level" . $A_A_AA__AA['level'];
                unset($FbutIH4);
                $FbutIH4=round($A_A_A__A_A[$FbuvPvPH3]['reward_rate_score'],2);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_A_A_A___=$FbutIH3;
                goto L145965;
            }
            $FbuvPvPH3="level" . $A_A_AA__AA['level'];
            unset($FbutIH4);
            $FbutIH4=round($A_A_A__A_A[$FbuvPvPH3]['reward_rate'],2);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A_A_A_A___=$FbutIH3;
            L145965:
            $FbuH3=$A_A_A__A__['jiandan_jicha']==1;
            if ($FbuH3) {
                $FbuH3=$A_A_AA_AA_>=$A_A_A_A___;
                if ($FbuH3) {
                    unset($FbutIH3);
                    $FbutIH3=0;
                    $A_A_A_A__A=$FbutIH3;
                    goto L146538;
                }
                $FbuH3=$A_A_A_A___-$A_A_AA_AA_;
                $FbuH4=$FbuH3/100;
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A_A_A_A__A=$FbutIH3;
                goto L146538;
            }
            unset($FbutIH3);
            $FbutIH3=$A_A_A_A___;
            $A_A_A_A__A=$FbutIH3;
            L146538:
            $FbuvPH3=$A_A_A_A__A*$A_A_AA__A_['money'];
            unset($FbutIH4);
            $FbutIH4=round($FbuvPH3,2);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $A_A_A_A_A_=$FbutIH3;
            $FbuH3=$A_A_A_A_A_>0;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$A_A_A_A___;
                $A_A_AA_AA_=$FbutIH3;
            }
            unset($FbutIH3);
            $FbutIH3=self::isTodayComplete($A_A_AA__AA['id']);
            $A_A_A_A_AA=$FbutIH3;
            $FbuH3=!$A_A_A_A_AA;
            if ($FbuH3) {
                $FbuzAH3=array();
                $FbuzAH3["uniacid"]=UNIACID;
                $FbuzAH3["user_id"]=$A_A_AA__AA['id'];
                $FbuzAH3["pid"]=0;
                $FbuzAH3["sdate"]=$A_A_AA__A_['sdate'];
                $FbuzAH3["money"]=$A_A_A_A_A_;
                $FbuzAH3["type"]=$A_A_AA__A_['type'];
                $FbuzAH3["item_type"]=53;
                $FbuzAH3["item_id"]=$A_A_AA__A_['id'];
                $FbuzAH3["status"]=0;
                $FbuzAH3["createtime"]=time();
                unset($FbutIH3);
                $FbutIH3=$FbuzAH3;
                $A_A_A_AA__=$FbutIH3;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox6070"];
                    $Ox4215[1447]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9250"];
                    $Ox9591[1447]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9658"];
                    $Ox3350[1447]=$FbutIH3;
                    goto L148178;
                }
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox4215[1447]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox9591[1447]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox3350[1447]=$FbutIH3;
                L148178:
                unset($FbutIH3);
                $FbutIH3=1;
                $Ox5140=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1447;
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="FbuTex16c";
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="0xT____11";
                $GLOBALS["Ox9658"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_A_A_AA__);
                $A_A_A_AA_A=$FbutIH3;
                unset($Ox5140);
                unset($FbutIH3);
                $FbutIH3=$Ox4215[1447];
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox9591[1447];
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox3350[1447];
                $GLOBALS["Ox9658"]=$FbutIH3;
                $FbuU=isset($FbuTrx16c);
                if ($FbuU) {
                    throw $FbuTrx16c;
                }
                $FbuU=isset($FbuTex16c);
                if(!($FbuU))goto L155079;
                $FbuTex16cx=1;
                throw $FbuTex16c;
                goto L155079;
            }
            unset($FbuEc1);
            $FbuEc1=array();
            foreach($A_A_A__AAA as $A_A_A_AAAA){$FbuEc1[]=$A_A_A_AAAA;};
            $Fbu1i=0;
            L149819:
            $FbuH3=$Fbu1i<count($FbuEc1);
            if(!($FbuH3))goto L155079;
            $Fbu1Key=array_keys($FbuEc1);
            $Fbu1Key=$Fbu1Key[$Fbu1i];
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$Fbu1Key];
            $A_A_A_AAAA=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            $FbuzAvPH3['user_id']=$A_A_A_AAAA['user_id'];
            $FbuzAvPH3['pid']=$A_A_A_AAAA['id'];
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
            $A_A_AA____=$FbutIH3;
            $FbuH3=$A_A_AA____>=$A_A_A_AAAA['total'];
            if ($FbuH3) {
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A_A_AAAA['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L155009;
            }
            $FbuH3=$A_A_AA____+$A_A_A_A_A_;
            $FbuH4=$FbuH3>=$A_A_A_AAAA['total'];
            if ($FbuH4) {
                $FbuH3=$A_A_A_AAAA['total']-$A_A_AA____;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_A_AA___A=$FbutIH3;
                $FbuH3=$A_A_A_A_A_-$A_A_AA___A;
                unset($FbutIH4);
                $FbutIH4=$FbuH3;
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_A_A_A_A_=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$A_A_A_AAAA['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['status']=1;
                Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                goto L151654;
            }
            unset($FbutIH3);
            $FbutIH3=$A_A_A_A_A_;
            $A_A_AA___A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=0;
            $A_A_A_A_A_=$FbutIH3;
            L151654:
            $FbuzAH3=array();
            $FbuzAH3["uniacid"]=UNIACID;
            $FbuzAH3["user_id"]=$A_A_A_AAAA['user_id'];
            $FbuzAH3["pid"]=$A_A_A_AAAA['id'];
            $FbuzAH3["sdate"]=$A_A_AA__A_['sdate'];
            $FbuzAH3["money"]=$A_A_AA___A;
            $FbuzAH3["type"]=$A_A_A_AAAA['type'];
            $FbuzAH3["item_type"]=53;
            $FbuzAH3["item_id"]=$A_A_AA__A_['id'];
            $FbuzAH3["status"]=1;
            $FbuzAH3["dztime"]=time();
            $FbuzAH3["createtime"]=time();
            unset($FbutIH3);
            $FbutIH3=$FbuzAH3;
            $A_A_A_AA__=$FbutIH3;
            if (isset($GLOBALS["Ox6070"])) {
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox6070"];
                $Ox4215[1460]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9250"];
                $Ox9591[1460]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$GLOBALS["Ox9658"];
                $Ox3350[1460]=$FbutIH3;
                goto L152835;
            }
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[1460]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[1460]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[1460]=$FbutIH3;
            L152835:
            unset($FbutIH3);
            $FbutIH3=1;
            $Ox5140=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=1460;
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="FbuTex16p";
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3="0xT____12";
            $GLOBALS["Ox9658"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_A_A_AA__);
            $A_A_A_AA_A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A_A_A_AA_A;
            $A_A_A_AA__['id']=$FbutIH3;
            User::setUserMoney($A_A_A_AA__['user_id'],$A_A_A_AA__['money'],$A_A_A_AAAA['type'],53,'见单加速',$A_A_A_AA__);
            self::autoTixian($A_A_A_AA__);
            unset($Ox5140);
            unset($FbutIH3);
            $FbutIH3=$Ox4215[1460];
            $GLOBALS["Ox6070"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox9591[1460];
            $GLOBALS["Ox9250"]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$Ox3350[1460];
            $GLOBALS["Ox9658"]=$FbutIH3;
            $FbuU=isset($FbuTrx16p);
            if ($FbuU) {
                throw $FbuTrx16p;
            }
            $FbuU=isset($FbuTex16p);
            if ($FbuU) {
                $FbuTex16px=1;
                throw $FbuTex16p;
            }
            $FbuH3=$A_A_A_A_A_<=0;
            if(!($FbuH3))goto L155009;
            goto L155079;
            L155009:
            $Fbu1i=$Fbu1i+1;
            goto L149819;
        }
        L155079:
        $FbuH3=!empty($A_A_AA__AA['sup_uid']);
        if ($FbuH3) {
            $FbuGiWg=self::jiandanAccelerate($A_A_AA__A_,$A_A_AA__AA,$A_A_AA_A__,$A_A_AA_A_A,$A_A_AA_AA_);
            return $FbuGiWg;
        }
        return __json(1,'操作成功');
}public static function pingjiAccelerate($A_AA__AAA_)
{
        $__xend_args=array($A_AA__AAA_)+func_get_args();
        $A_AA__AAA_=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $A_A_AA_AAA=$FbutIH3;
        $FbuH3=$A_A_AA_AAA['status']!=1;
        $FbuH5=(bool)$FbuH3;
        $FbuH6=!$FbuH5;
        if ($FbuH6) {
            $FbuH4=$A_A_AA_AAA['is_accelerate']!=1;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未开启功能');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A_AA_AAA['accelerate_rule'];
        $A_A_AAA___=$FbutIH3;
        $FbuU=empty($A_A_AAA___);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($FbutIH3);
        $FbutIH3=$A_A_AAA___['pingji_reward'];
        $A_A_AAA__A=$FbutIH3;
        $FbuU=empty($A_A_AAA__A);
        if ($FbuU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($FbutIH3);
        $FbutIH3=User::getInfo($A_AA__AAA_['user_id']);
        $A_A_AAA_A_=$FbutIH3;
        $FbuU=empty($A_A_AAA_A_);
        if ($FbuU) {
            return __json(0,'用户信息错误');
        }
        $FbuvPH3=$A_AA__AAA_['sdate'] . " 00:00:00";
        unset($FbutIH4);
        $FbutIH4=strtotime($FbuvPH3);
        $A_A_AAA_AA=$FbutIH4;
        $FbuvPH3=$A_AA__AAA_['sdate'] . " 23:59:59";
        unset($FbutIH4);
        $FbutIH4=strtotime($FbuvPH3);
        $A_A_AAAA__=$FbutIH4;
        $FbuzAvPvPvPH3=array();
        $FbuzAvPvPvPH3[]=52;
        $FbuzAvPvPvPH3[]=53;
        $FbuzAvPvPH4=array();
        $FbuzAvPvPH4[]='in';
        $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
        $FbuzAvPvPvPH5=array();
        $FbuzAvPvPvPH5[]=$A_A_AAA_AA;
        $FbuzAvPvPvPH5[]=$A_A_AAAA__;
        $FbuzAvPvPH6=array();
        $FbuzAvPvPH6[]='between';
        $FbuzAvPvPH6[]=$FbuzAvPvPvPH5;
        $FbuzAvPH7=array();
        $FbuzAvPH7['uniacid']=UNIACID;
        $FbuzAvPH7['item_type']=$FbuzAvPvPH4;
        $FbuzAvPH7['item_id']=$A_AA__AAA_['id'];
        $FbuzAvPH7['createtime']=$FbuzAvPvPH6;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH7)->field("id,user_id")->group("user_id")->select();
        $A_A_AAAA_A=$FbutIH3;
        $FbuU=empty($A_A_AAAA_A);
        if ($FbuU) {
            return __json(0,'没有加速释放数据');
        }
        unset($FbutIH3);
        $FbutIH3=FenxiaoLevel::getLevels(1);
        $A_A_AAAAA_=$FbutIH3;
        unset($FbuEc1);
        $FbuEc1=array();
        foreach($A_A_AAAA_A as $A_A_AAAAAA=>$A_AA______){$FbuEc1[$A_A_AAAAAA]=$A_AA______;};
        $Fbu1i=0;
        L159060:
        $FbuH3=$Fbu1i<count($FbuEc1);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $A_A_AAAAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$A_A_AAAAAA[$Fbu1i];
            $A_A_AAAAAA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$A_A_AAAAAA];
            $A_AA______=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=User::getInfo($A_AA______['user_id']);
            $A_A_AAA_A_=$FbutIH3;
            $FbuH3=!empty($A_A_AAA_A_);
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=User::getInfo($A_A_AAA_A_['sup_uid']);
                $A_AA_____A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A_A_AAAAA_[$A_A_AAA_A_['level']]['sort'];
                $A_AA____A_=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A_A_AAAAA_[$A_AA_____A['level']]['sort'];
                $A_AA____AA=$FbutIH3;
                $FbuH3=!empty($A_AA_____A);
                $FbuH5=(bool)$FbuH3;
                if ($FbuH5) {
                    $FbuH4=$A_AA____A_==$A_AA____AA;
                    $FbuH5=(bool)$FbuH4;
                }
                $FbuH7=(bool)$FbuH5;
                if ($FbuH7) {
                    $FbuH6=$A_AA_____A['is_distributor']==1;
                    $FbuH7=(bool)$FbuH6;
                }
                $FbuH9=(bool)$FbuH7;
                if ($FbuH9) {
                    $FbuH8=$A_AA_____A['distributor_status']==1;
                    $FbuH9=(bool)$FbuH8;
                }
                $FbuHB=(bool)$FbuH9;
                if ($FbuHB) {
                    $FbuHA=$A_A_AAA_A_['is_distributor']==1;
                    $FbuHB=(bool)$FbuHA;
                }
                $FbuHD=(bool)$FbuHB;
                if ($FbuHD) {
                    $FbuHC=$A_A_AAA_A_['distributor_status']==1;
                    $FbuHD=(bool)$FbuHC;
                }
                if(!($FbuHD))goto L174425;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                $FbuzAvPH3['type']=$A_AA__AAA_['type'];
                $FbuzAvPH3['user_id']=$A_AA_____A['id'];
                $FbuzAvPH3['status']=0;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_item")->where($FbuzAvPH3)->order("id asc")->field("id,type,user_id,total")->select();
                $A_AA___A__=$FbutIH3;
                $FbuH3=!empty($A_AA___A__);
                if(!($FbuH3))goto L174425;
                $FbuzAvPvPvPH3=array();
                $FbuzAvPvPvPH3[]=52;
                $FbuzAvPvPvPH3[]=53;
                $FbuzAvPvPH4=array();
                $FbuzAvPvPH4[]='in';
                $FbuzAvPvPH4[]=$FbuzAvPvPvPH3;
                $FbuzAvPvPvPH5=array();
                $FbuzAvPvPvPH5[]=$A_A_AAA_AA;
                $FbuzAvPvPvPH5[]=$A_A_AAAA__;
                $FbuzAvPvPH6=array();
                $FbuzAvPvPH6[]='between';
                $FbuzAvPvPH6[]=$FbuzAvPvPvPH5;
                $FbuzAvPH7=array();
                $FbuzAvPH7['uniacid']=UNIACID;
                $FbuzAvPH7['user_id']=$A_AA__AAA_['user_id'];
                $FbuzAvPH7['item_type']=$FbuzAvPvPH4;
                $FbuzAvPH7['item_id']=$A_AA__AAA_['id'];
                $FbuzAvPH7['createtime']=$FbuzAvPvPH6;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH7)->sum("money");
                $A_AA___A_A=$FbutIH3;
                $FbuH3=$A_AA__AAA_['type']==2;
                if ($FbuH3) {
                    $FbuvPvPH3="level" . $A_AA_____A['level'];
                    $FbuH4=round($A_A_AAA__A[$FbuvPvPH3]['reward_rate_score'],2)/100;
                    unset($FbutIH5);
                    $FbutIH5=$FbuH4;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH5;
                    $A_AA___AA_=$FbutIH3;
                    goto L164366;
                }
                $FbuvPvPH3="level" . $A_AA_____A['level'];
                $FbuH4=round($A_A_AAA__A[$FbuvPvPH3]['reward_rate'],2)/100;
                unset($FbutIH5);
                $FbutIH5=$FbuH4;
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $A_AA___AA_=$FbutIH3;
                L164366:
                $FbuvPH3=$A_AA___AA_*$A_AA___A_A;
                unset($FbutIH4);
                $FbutIH4=round($FbuvPH3,2);
                unset($FbutIH3);
                $FbutIH3=$FbutIH4;
                $A_AA___AAA=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=self::isTodayComplete($A_AA_____A['id']);
                $A_AA__A___=$FbutIH3;
                $FbuH3=!$A_AA__A___;
                if ($FbuH3) {
                    $FbuzAH3=array();
                    $FbuzAH3["uniacid"]=UNIACID;
                    $FbuzAH3["user_id"]=$A_AA_____A['id'];
                    $FbuzAH3["pid"]=0;
                    $FbuzAH3["sdate"]=$A_AA__AAA_['sdate'];
                    $FbuzAH3["money"]=$A_AA___AAA;
                    $FbuzAH3["type"]=$A_AA__AAA_['type'];
                    $FbuzAH3["item_type"]=54;
                    $FbuzAH3["item_id"]=$A_AA__AAA_['id'];
                    $FbuzAH3["status"]=0;
                    $FbuzAH3["createtime"]=time();
                    unset($FbutIH3);
                    $FbutIH3=$FbuzAH3;
                    $A_AA__A__A=$FbutIH3;
                    $FbuGiWq=isset($GLOBALS["Ox6070"]);
                    if ($FbuGiWq) {
                        unset($FbutIH3);
                        $FbutIH3=$GLOBALS["Ox6070"];
                        $Ox4215[1588]=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=$GLOBALS["Ox9250"];
                        $Ox9591[1588]=$FbutIH3;
                        unset($FbutIH3);
                        $FbutIH3=$GLOBALS["Ox9658"];
                        $Ox3350[1588]=$FbutIH3;
                        goto L166071;
                    }
                    unset($FbutIH3);
                    $FbutIH3=null;
                    $Ox4215[1588]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=null;
                    $Ox9591[1588]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=null;
                    $Ox3350[1588]=$FbutIH3;
                    L166071:
                    unset($FbutIH3);
                    $FbutIH3=1;
                    $Ox5140=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=1588;
                    $GLOBALS["Ox6070"]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3="FbuTex1ad";
                    $GLOBALS["Ox9250"]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3="0xT____13";
                    $GLOBALS["Ox9658"]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_AA__A__A);
                    $A_AA__A_A_=$FbutIH3;
                    unset($Ox5140);
                    unset($FbutIH3);
                    $FbutIH3=$Ox4215[1588];
                    $GLOBALS["Ox6070"]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$Ox9591[1588];
                    $GLOBALS["Ox9250"]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$Ox3350[1588];
                    $GLOBALS["Ox9658"]=$FbutIH3;
                    $FbuU=isset($FbuTrx1ad);
                    if ($FbuU) {
                        throw $FbuTrx1ad;
                    }
                    $FbuU=isset($FbuTex1ad);
                    if(!($FbuU))goto L174425;
                    $FbuTex1adx=1;
                    throw $FbuTex1ad;
                    goto L174425;
                }
                unset($FbuEc2);
                $FbuEc2=array();
                foreach($A_AA___A__ as $A_AA__AA__){$FbuEc2[]=$A_AA__AA__;};
                $Fbu2i=0;
                L168105:
                $FbuH3=$Fbu2i<count($FbuEc2);
                if(!($FbuH3))goto L174425;
                $Fbu2Key=array_keys($FbuEc2);
                $Fbu2Key=$Fbu2Key[$Fbu2i];
                unset($FbutIH3);
                $FbutIH3=$FbuEc2[$Fbu2Key];
                $A_AA__AA__=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                $FbuzAvPH3['user_id']=$A_AA__AA__['user_id'];
                $FbuzAvPH3['pid']=$A_AA__AA__['id'];
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_log")->where($FbuzAvPH3)->sum("money");
                $A_AA__AA_A=$FbutIH3;
                $FbuH3=$A_AA__AA_A>=$A_AA__AA__['total'];
                if ($FbuH3) {
                    $FbuzAvPH3=array();
                    $FbuzAvPH3['id']=$A_AA__AA__['id'];
                    $FbuzAvPH4=array();
                    $FbuzAvPH4['status']=1;
                    Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                    goto L174343;
                }
                $FbuH3=$A_AA__AA_A+$A_AA___AAA;
                $FbuH4=$FbuH3>=$A_AA__AA__['total'];
                if ($FbuH4) {
                    $FbuH3=$A_AA__AA__['total']-$A_AA__AA_A;
                    unset($FbutIH4);
                    $FbutIH4=$FbuH3;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $A_AA___A_A=$FbutIH3;
                    $FbuH3=$A_AA___AAA-$A_AA___A_A;
                    unset($FbutIH4);
                    $FbutIH4=$FbuH3;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $A_AA___AAA=$FbutIH3;
                    $FbuzAvPH3=array();
                    $FbuzAvPH3['id']=$A_AA__AA__['id'];
                    $FbuzAvPH4=array();
                    $FbuzAvPH4['status']=1;
                    Db::name("bbfx_return_item")->where($FbuzAvPH3)->update($FbuzAvPH4);
                    goto L170333;
                }
                unset($FbutIH3);
                $FbutIH3=$A_AA___AAA;
                $A_AA___A_A=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=0;
                $A_AA___AAA=$FbutIH3;
                L170333:
                $FbuzAH3=array();
                $FbuzAH3["uniacid"]=UNIACID;
                $FbuzAH3["user_id"]=$A_AA__AA__['user_id'];
                $FbuzAH3["pid"]=$A_AA__AA__['id'];
                $FbuzAH3["sdate"]=$A_AA__AAA_['sdate'];
                $FbuzAH3["money"]=$A_AA___A_A;
                $FbuzAH3["type"]=$A_AA__AA__['type'];
                $FbuzAH3["item_type"]=54;
                $FbuzAH3["item_id"]=$A_AA__AAA_['id'];
                $FbuzAH3["status"]=1;
                $FbuzAH3["dztime"]=time();
                $FbuzAH3["createtime"]=time();
                unset($FbutIH3);
                $FbutIH3=$FbuzAH3;
                $A_AA__A__A=$FbutIH3;
                $FbuGiWq=isset($GLOBALS["Ox6070"]);
                if ($FbuGiWq) {
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox6070"];
                    $Ox4215[1601]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9250"];
                    $Ox9591[1601]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9658"];
                    $Ox3350[1601]=$FbutIH3;
                    goto L171645;
                }
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox4215[1601]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox9591[1601]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox3350[1601]=$FbutIH3;
                L171645:
                unset($FbutIH3);
                $FbutIH3=1;
                $Ox5140=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=1601;
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="FbuTex1aq";
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="0xT____14";
                $GLOBALS["Ox9658"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_return_log")->insertGetId($A_AA__A__A);
                $A_AA__A_A_=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$A_AA__A_A_;
                $A_AA__A__A['id']=$FbutIH3;
                User::setUserMoney($A_AA__A__A['user_id'],$A_AA__A__A['money'],$A_AA__AA__['type'],54,'平级加速',$A_AA__A__A);
                self::autoTixian($A_AA__A__A);
                unset($Ox5140);
                unset($FbutIH3);
                $FbutIH3=$Ox4215[1601];
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox9591[1601];
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox3350[1601];
                $GLOBALS["Ox9658"]=$FbutIH3;
                $FbuU=isset($FbuTrx1aq);
                if ($FbuU) {
                    throw $FbuTrx1aq;
                }
                $FbuU=isset($FbuTex1aq);
                if ($FbuU) {
                    $FbuTex1aqx=1;
                    throw $FbuTex1aq;
                }
                $FbuH3=$A_AA___AAA<=0;
                if(!($FbuH3))goto L174343;
                goto L174425;
                L174343:
                $Fbu2i=$Fbu2i+1;
                goto L168105;
            }
            L174425:
            $Fbu1i=$Fbu1i+1;
            goto L159060;
        }
        return __json(1,'操作成功');
}
}
