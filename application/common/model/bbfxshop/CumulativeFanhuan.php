<?php
// decompiled from CumulativeFanhuan.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use think\Cache;use app\common\model\bbfxshop\Signin;use app\common\model\bbfxshop\Order;
class CumulativeFanhuan extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($VcjtIHR);
        $VcjtIHR=$_W['base'];
        $A_A_AA____=$VcjtIHR;
        if (empty($A_A_AA____)) {
            unset($VcjtIHR);
            $VcjtIHR=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A_AA____=$VcjtIHR;
        }
        if (!in_array('cumulative_fanhuan',$A_A_AA____['pay_plugin'])) {
            $VcjzAHR=array();
            return $VcjzAHR;
        }
        unset($VcjtIHR);
        $VcjtIHR=$A_A_AA____;
        $A_A_AA____['cumulative_fanhuan']['base']=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=$A_A_AA____['fenxiao']['texts'];
        $A_A_AA____['cumulative_fanhuan']['texts']=$VcjtIHR;
        return ($A_A_AA____['cumulative_fanhuan'] ?? null);
}public static function settlement($A_A_AAA__A,$A_A_AAA_A_=1)
{
        $__xend_args=array($A_A_AAA__A,$A_A_AAA_A_)+func_get_args();
        $A_A_AAA__A=$__xend_args[0];
        $A_A_AAA_A_=$__xend_args[1];
        $VcjBuEt100=array();
        $VcjBuEt100[]=12;
        $VcjBuEt100[]=8;
        $VcjBuEt100[]=8;
        $VcjBuEt100[]=3;
        $VcjBuEt100[]=3;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $A_A_AA___A=$VcjtIHR;
        $VcjHR=$A_A_AA___A['status']!=1;
        if ($VcjHR) {
            return __json(0,'未开启累计返还');
        }
        $VcjHR=$A_A_AAA_A_==8;
        if (!($VcjHR)) {
            $VcjzAvPvPHR=array();
            $VcjzAvPvPHR[]='>';
            $VcjzAvPvPHR[]=0;
            $VcjzAvPHS=array();
            $VcjzAvPHS['uniacid']=UNIACID;
            $VcjzAvPHS['is_pay']=1;
            $VcjzAvPHS['baoming_fee']=$VcjzAvPvPHR;
            $VcjzAvPHS['id']=$A_A_AAA__A;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_activity_baoming")->where($VcjzAvPHS)->find();
            $A_A_AA__A_=$VcjtIHR;
        } else {
            $VcjzAvPvPHR=array();
            $VcjzAvPvPHR[]='>';
            $VcjzAvPvPHR[]=0;
            $VcjzAvPvPvPHS=array();
            $VcjzAvPvPvPHS[]=-1;
            $VcjzAvPvPvPHS[]=2;
            $VcjzAvPvPHT=array();
            $VcjzAvPvPHT[]='in';
            $VcjzAvPvPHT[]=$VcjzAvPvPvPHS;
            $VcjzAvPHU=array();
            $VcjzAvPHU["id"]=$A_A_AAA__A;
            $VcjzAvPHU['status']=$VcjzAvPvPHR;
            $VcjzAvPHU['refund_status']=$VcjzAvPvPHT;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_order")->where($VcjzAvPHU)->find();
            $A_A_AA__A_=$VcjtIHR;
        }
        if (empty($A_A_AA__A_)) {
            return __json(0,'订单信息错误');
        }
        $VcjOiRy35=1729;
        $VcjHR=$A_A_AAA_A_==8;
        if ($VcjHR) {
            $VcjOiRy35=$VcjBuEt100[1]*$VcjBuEt100[2];
            goto L3654;
        }
        $VcjOiRy35=$VcjBuEt100[0]*$VcjBuEt100[1];
        L3654:
        $VcjHR=3*13;
        $VcjHS=$VcjHR+57;
        $VcjHT=$VcjOiRy35==$VcjHS;
        if ($VcjHT) {
            $VcjHR=$A_A_AA___A['settlement_status']==2;
            if ($VcjHR) {
                $VcjHR=$A_A_AA__A_['status']!=3;
                if(!($VcjHR))goto L4067;
                return __json(0,'不是订单结算状态');
            }
            L4067:
            $VcjzAvPHR=array();
            $VcjzAvPHR["uniacid"]=$A_A_AA__A_['uniacid'];
            $VcjzAvPHR["order_id"]=$A_A_AA__A_['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_order_goods")->where($VcjzAvPHR)->select();
            $A_A_AA__AA=$VcjtIHR;
            if (empty($A_A_AA__AA)) {
                return __json(0,'订单商品信息错误');
            }
            unset($VcjtIHR);
            $VcjtIHR=0;
            $A_A_AA_A__=$VcjtIHR;
            $VcjHR=$A_A_AA__A_['mid']>0;
            if ($VcjHR) {
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$A_A_AA__A_['mid'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_merchant")->where($VcjzAvPHR)->value('commission_rate');
                $A_A_AA_A__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=round($A_A_AA_A__,2);
                $A_A_AA_A__=$VcjtIHR;
            }
            unset($VcjEc1);
            $VcjEc1=array();
            foreach($A_A_AA__AA as $A_A_AA_A_A=>$A_A_AA_AA_){$VcjEc1[$A_A_AA_A_A]=$A_A_AA_AA_;};
            $Vcj1i=0;
            L5092:
            $VcjHR=$Vcj1i<count($VcjEc1);
            if(!($VcjHR))goto L7600;
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $A_A_AA_A_A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_A_AA_A_A[$Vcj1i];
            $A_A_AA_A_A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$A_A_AA_A_A];
            $A_A_AA_AA_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_A_AA_AA_['goods_info']);
            $A_A_AA_AAA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_A_AA_AAA;
            $A_A_AA_AA_['goods_info']=$VcjtIHR;
            $VcjHR=$A_A_AA__A_['mid']>0;
            if ($VcjHR) {
                $VcjHR=$A_A_AA_A__>0;
                if ($VcjHR) {
                    $VcjHR=$A_A_AA_A__/100;
                    $VcjHS=$A_A_AA_AA_['price']*$VcjHR;
                    unset($VcjtIHT);
                    $VcjtIHT=$VcjHS;
                    unset($VcjtIHR);
                    $VcjtIHR=$VcjtIHT;
                    $A_A_AA_AA_['price']=$VcjtIHR;
                    goto L6294;
                }
                unset($VcjtIHR);
                $VcjtIHR=0;
                $A_A_AA_AA_['price']=$VcjtIHR;
            }
            L6294:
            unset($VcjtIHR);
            $VcjtIHR=self::setCumulativeFanhuan($A_A_AAA_A_,$A_A_AA__A_,$A_A_AA_AA_);
            $A_A_AAA___=$VcjtIHR;
            self::zhituiJiasuAccelerate($A_A_AAA_A_,1,$A_A_AA_AA_);
            self::zhituiJiasuAccelerate($A_A_AAA_A_,2,$A_A_AA_AA_);
            $Vcj1i=$Vcj1i+1;
            goto L5092;
        }
        $VcjHR=11*1;
        $VcjHS=$VcjHR+53;
        $VcjHT=$VcjOiRy35==$VcjHS;
        if ($VcjHT) {
            $VcjHR=$A_A_AA___A['settlement_status']==2;
            if ($VcjHR) {
                $VcjHR=$A_A_AA__A_['jiesuan_status']!=1;
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$A_A_AA__A_['hexiao_status']!=1;
                    $VcjHT=(bool)$VcjHS;
                }
                if(!($VcjHT))goto L7253;
                return __json(0,'不是订单结算状态');
            }
            L7253:
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_A_AA__A_['info']);
            $A_A_AA__A_['info']=$VcjtIHR;
            self::setCumulativeFanhuan($A_A_AAA_A_,$A_A_AA__A_);
            self::zhituiJiasuAccelerate($A_A_AAA_A_,1,$A_A_AA__A_);
            self::zhituiJiasuAccelerate($A_A_AAA_A_,2,$A_A_AA__A_);
        }
        L7600:
        return __json(1,'操作成功');
}public static function setMoney($A_A_AAAAA_,$A_A_AAAAAA,$A_AA______,$A_AA_____A=[])
{
        $__xend_args=array($A_A_AAAAA_,$A_A_AAAAAA,$A_AA______,$A_AA_____A)+func_get_args();
        $A_A_AAAAA_=$__xend_args[0];
        $A_A_AAAAAA=$__xend_args[1];
        $A_AA______=$__xend_args[2];
        $A_AA_____A=$__xend_args[3];
        unset($VcjtIHR);
        $VcjtIHR=self::getFanhuanUser($A_A_AAAAAA,$A_A_AAAAA_);
        $A_A_AAA_AA=$VcjtIHR;
        $VcjU=empty($A_A_AAA_AA);
        if ($VcjU) {
            return __json(0,'用户信息错误');
        }
        $VcjHR=$A_AA______==0;
        if ($VcjHR) {
            return __json(1,'操作成功');
        }
        $VcjHR=$A_AA______<0;
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=abs($A_AA______);
            $A_A_AAAA__=$VcjtIHR;
            $VcjHR=$A_A_AAAA__>$A_A_AAA_AA['surplus'];
            if(!($VcjHR))goto L9165;
            return __json(1,'金额不足');
        }
        L9165:
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if (!($VcjGiWq)) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[94]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[94]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[94]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[94]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[94]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[94]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=94;
        $GLOBALS["Ox9250"]="VcjTex2o";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        $VcjHR=$A_AA______>0;
        if (!($VcjHR)) {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_A_AAA_AA['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("surplus",$A_AA______);
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_A_AAA_AA['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("total",$A_AA______);
        } else {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_A_AAA_AA['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setDec("surplus",$A_A_AAAA__);
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_A_AAA_AA['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setDec("total",$A_A_AAAA__);
        }
        self::addReleaseLog($A_A_AAA_AA['user_id'],$A_AA______,$A_A_AAAAA_,0,0,0,1,$A_AA_____A);
        Db::commit();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[94];
        $GLOBALS["Ox9250"]=$Ox9591[94];
        $GLOBALS["Ox9658"]=$Ox3350[94];
        $VcjU=isset($VcjRtx2ox);
        if ($VcjU) {
            return $VcjRtx2o;
        }
        $VcjU=isset($VcjTrx2o);
        if ($VcjU) {
            throw $VcjTrx2o;
        }
        $VcjU=isset($VcjTex2o);
        if ($VcjU) {
            $VcjTex2ox=1;
            throw $VcjTex2o;
        }
        return __json(1,'操作成功');
}public static function jisuan($A_AA__AA__,$A_AA__AA_A,$A_AA__AAA_)
{
        $__xend_args=array($A_AA__AA__,$A_AA__AA_A,$A_AA__AAA_)+func_get_args();
        $A_AA__AA__=$__xend_args[0];
        $A_AA__AA_A=$__xend_args[1];
        $A_AA__AAA_=$__xend_args[2];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $A_AA____A_=$VcjtIHR;
        $VcjHR=$A_AA____A_['status']!=1;
        if ($VcjHR) {
            $VcjzAHR=array();
            $VcjzAHR['fanhuan_score']=0;
            $VcjzAHR['fanhuan_balance']=0;
            return $VcjzAHR;
        }
        $VcjHR=$A_AA__AA__==8;
        if (!($VcjHR)) {
            unset($VcjtIHR);
            $VcjtIHR=$A_AA__AA_A['baoming_fee'];
            $A_AA____AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AA__AA_A['plugin']);
            $A_AA___A__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AA___A__['cumulative_fanhuan']['status'];
            $A_AA___A_A=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=$A_AA__AA_A['price'];
            $A_AA____AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AA__AA_A['cumulative_fanhuan']);
            $A_AA___AA_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AA__AA_A['plugin']);
            $A_AA___A__=$VcjtIHR;
            if (empty($A_AA___A__['cumulative_fanhuan'])) {
                $VcjzAHR=array();
                $VcjzAHR['status']=$A_AA__AA_A['is_cumulative_fanhuan'];
                $VcjzAHR['cumulative_fanhuan_rule']=$A_AA__AA_A['cumulative_fanhuan_rule'];
                $VcjzAHR['rule']=$A_AA___AA_;
                unset($VcjtIHR);
                $VcjtIHR=$VcjzAHR;
                $A_AA___A__['cumulative_fanhuan']=$VcjtIHR;
            }
            unset($VcjtIHR);
            $VcjtIHR=$A_AA___A__['cumulative_fanhuan']['status'];
            $A_AA___A_A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AA___A__['cumulative_fanhuan'];
            $A_AA___AA_=$VcjtIHR;
        }
        $VcjHR=$A_AA___A_A!=1;
        if ($VcjHR) {
            $VcjzAHR=array();
            $VcjzAHR['fanhuan_score']=0;
            $VcjzAHR['fanhuan_balance']=0;
            return $VcjzAHR;
        }
        unset($VcjtIHR);
        $VcjtIHR=1;
        $A_AA___AAA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=0;
        $A_AA__A___=$VcjtIHR;
        $VcjHR=!empty($A_AA__AAA_);
        $VcjHT=(bool)$VcjHR;
        if ($VcjHT) {
            $VcjHS=$A_AA__AAA_['is_distributor']==1;
            $VcjHT=(bool)$VcjHS;
        }
        $VcjHV=(bool)$VcjHT;
        if ($VcjHV) {
            $VcjHU=$A_AA__AAA_['distributor_status']==1;
            $VcjHV=(bool)$VcjHU;
        }
        if ($VcjHV) {
            unset($VcjtIHR);
            $VcjtIHR=$A_AA__AAA_['level'];
            $A_AA__A___=$VcjtIHR;
        }
        $VcjHR=$A_AA__AA__==8;
        if ($VcjHR) {
            $VcjHR=intval($A_AA____A_['fanhuan_total'])/100;
            $VcjHS=$VcjHR*$A_AA____AA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA__A__A=$VcjtIHR;
            $VcjHR=intval($A_AA____A_['fanhuan_score_total'])/100;
            $VcjHS=$VcjHR*$A_AA____AA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA__A_A_=$VcjtIHR;
        } else {
            $VcjHR=$A_AA___AA_['cumulative_fanhuan_rule']==1;
            if ($VcjHR) {
                $VcjHR=intval($A_AA___AA_['rule']['money2'])*$A_AA___AAA;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA__A__A=$VcjtIHR;
                $VcjHR=intval($A_AA___AA_['rule']['money1'])/100;
                $VcjHS=$VcjHR*$A_AA____AA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA__A_AA=$VcjtIHR;
                $VcjHR=$A_AA__A_AA>0;
                if(!($VcjHR))goto L18979;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA__A_AA;
                $A_AA__A__A=$VcjtIHR;
                goto L18979;
            }
            $VcjHR=$A_AA___AA_['cumulative_fanhuan_rule']==2;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=0;
                $A_AA__A__A=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA__A___;
                $VcjHS=intval($A_AA___AA_['rule']['level'][$VcjvPvPHR]['money2'])*$A_AA___AAA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA__A__A=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA__A___;
                $VcjHS=intval($A_AA___AA_['rule']['level'][$VcjvPvPHR]['money1'])/100;
                $VcjHT=$VcjHS*$A_AA____AA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA__A_AA=$VcjtIHR;
                $VcjHR=$A_AA__A_AA>0;
                if(!($VcjHR))goto L18979;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA__A_AA;
                $A_AA__A__A=$VcjtIHR;
                goto L18979;
            }
            $VcjHR=intval($A_AA____A_['fanhuan_total'])/100;
            $VcjHS=$VcjHR*$A_AA____AA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA__A__A=$VcjtIHR;
            L18979:
            $VcjHR=$A_AA___AA_['cumulative_fanhuan_rule']==1;
            if ($VcjHR) {
                $VcjHR=intval($A_AA___AA_['score_rule']['money2'])*$A_AA___AAA;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA__A_A_=$VcjtIHR;
                $VcjHR=intval($A_AA___AA_['score_rule']['money1'])/100;
                $VcjHS=$VcjHR*$A_AA____AA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA__A_AA=$VcjtIHR;
                $VcjHR=$A_AA__A_AA>0;
                if(!($VcjHR))goto L21152;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA__A_AA;
                $A_AA__A_A_=$VcjtIHR;
                goto L21152;
            }
            $VcjHR=$A_AA___AA_['cumulative_fanhuan_rule']==2;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=0;
                $A_AA__A_A_=$VcjtIHR;
                $VcjHR=$A_AA__AAA_['is_distributor']==1;
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$A_AA__AAA_['distributor_status']==1;
                    $VcjHT=(bool)$VcjHS;
                }
                if(!($VcjHT))goto L21152;
                $VcjvPvPHR='level' . $A_AA__A___;
                $VcjHS=intval($A_AA___AA_['score_rule']['level'][$VcjvPvPHR]['money2'])*$A_AA___AAA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA__A_A_=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA__A___;
                $VcjHS=intval($A_AA___AA_['score_rule']['level'][$VcjvPvPHR]['money1'])/100;
                $VcjHT=$VcjHS*$A_AA____AA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA__A_AA=$VcjtIHR;
                $VcjHR=$A_AA__A_AA>0;
                if(!($VcjHR))goto L21152;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA__A_AA;
                $A_AA__A_A_=$VcjtIHR;
                goto L21152;
            }
            $VcjHR=intval($A_AA____A_['fanhuan_score_total'])/100;
            $VcjHS=$VcjHR*$A_AA____AA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA__A_A_=$VcjtIHR;
        }
        L21152:
        $VcjzAHR=array();
        $VcjzAHR['fanhuan_score']=round($A_AA__A_A_,2);
        $VcjzAHR['fanhuan_balance']=round($A_AA__A__A,2);
        return $VcjzAHR;
}public static function setCumulativeFanhuan($A_AAA__A_A,$A_AAA__AA_,$A_AAA__AAA=[])
{
        $__xend_args=array($A_AAA__A_A,$A_AAA__AA_,$A_AAA__AAA)+func_get_args();
        $A_AAA__A_A=$__xend_args[0];
        $A_AAA__AA_=$__xend_args[1];
        $A_AAA__AAA=$__xend_args[2];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $A_AA__AAAA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=$A_AAA__AA_['uniacid'];
        $A_AA_A____=$VcjtIHR;
        $VcjHR=$A_AAA__A_A==8;
        if (!($VcjHR)) {
            if ($A_AAA__AA_['is_cumulative_fanhuan']==1) {
                return __json(0,'返还已完成');
            }
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AAA__AA_['info']['plugin']);
            $A_AA_A___A=$VcjtIHR;
            if (empty($A_AA_A___A)) {
                return __json(0,'未开启累计返还');
            }
            unset($VcjtIHR);
            $VcjtIHR=$A_AA_A___A['cumulative_fanhuan']['status'];
            $A_AA_A__A_=$VcjtIHR;
        } else {
            if ($A_AAA__AAA['is_cumulative_fanhuan']==1) {
                return __json(0,'返还已完成');
            }
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AAA['goods_info'];
            $A_AA_A__AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AA_A__AA['cumulative_fanhuan']);
            $A_AA_A_A__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=iunserializer($A_AA_A__AA['plugin']);
            $A_AA_A___A=$VcjtIHR;
            if (empty($A_AA_A___A['cumulative_fanhuan'])) {
                $VcjzAHR=array();
                $VcjzAHR['status']=$A_AA_A__AA['is_cumulative_fanhuan'];
                $VcjzAHR['cumulative_fanhuan_rule']=$A_AA_A__AA['cumulative_fanhuan_rule'];
                $VcjzAHR['rule']=$A_AA_A_A__;
                unset($VcjtIHR);
                $VcjtIHR=$VcjzAHR;
                $A_AA_A___A['cumulative_fanhuan']=$VcjtIHR;
            }
            unset($VcjtIHR);
            $VcjtIHR=$A_AA_A___A['cumulative_fanhuan']['status'];
            $A_AA_A__A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AA_A___A['cumulative_fanhuan'];
            $A_AA_A_A__=$VcjtIHR;
        }
        $VcjHR=$A_AA_A__A_!=1;
        $VcjHT=(bool)$VcjHR;
        if (!$VcjHT) {
            $VcjHS=$A_AA__AAAA['status']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启累计返还');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($A_AAA__AA_['user_id']);
        $A_AA_A_A_A=$VcjtIHR;
        if (empty($A_AA_A_A_A)) {
            return __json(0,'用户信息错误');
        }
        unset($VcjtIHR);
        $VcjtIHR=$A_AA__AAAA['rule_content'];
        $A_AA_A_AA_=$VcjtIHR;
        $VcjHR=$A_AAA__A_A==8;
        if (!($VcjHR)) {
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AA_['baoming_fee'];
            $A_AA_A_AAA=$VcjtIHR;
            $VcjHR=$A_AA__AAAA['rule_detailed']==1;
            if ($VcjHR) {
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_AA_['rewards'][$VcjvPvPHR]['fanhuan_total'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AA___=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_AA_['rewards'][$VcjvPvPHR]['fanhuan_score_total'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AA__A=$VcjtIHR;
                goto L31894;
            }
            $VcjHR=intval($A_AA__AAAA['fanhuan_total'])/100;
            $VcjHS=$VcjHR*$A_AA_A_AAA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA_AA___=$VcjtIHR;
            $VcjHR=intval($A_AA__AAAA['fanhuan_score_total'])/100;
            $VcjHS=$VcjHR*$A_AA_A_AAA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA_AA__A=$VcjtIHR;
            L31894:
            unset($VcjtIHR);
            $VcjtIHR=1;
            $A_AA_AA_A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AA_['id'];
            $A_AA_AA_AA=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AAA['price'];
            $A_AA_A_AAA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=0;
            $A_AA_AA_A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AAA['id'];
            $A_AA_AA_AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA__AAA['total'];
            $A_AA_AAA__=$VcjtIHR;
            $VcjHR=$A_AA_A_A__['cumulative_fanhuan_rule']==1;
            if ($VcjHR) {
                $VcjHR=intval($A_AA_A_A__['rule']['money2'])*$A_AA_AAA__;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AA___=$VcjtIHR;
                $VcjHR=intval($A_AA_A_A__['rule']['money1'])/100;
                $VcjHS=$VcjHR*$A_AA_A_AAA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA_AAA_A=$VcjtIHR;
                $VcjHR=$A_AA_AAA_A>0;
                if(!($VcjHR))goto L27993;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAA_A;
                $A_AA_AA___=$VcjtIHR;
                goto L27993;
            }
            $VcjHR=$A_AA_A_A__['cumulative_fanhuan_rule']==2;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=0;
                $A_AA_AA___=$VcjtIHR;
                $VcjHR=$A_AA_A_A_A['is_distributor']==1;
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$A_AA_A_A_A['distributor_status']==1;
                    $VcjHT=(bool)$VcjHS;
                }
                if(!($VcjHT))goto L27993;
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_A__['rule']['level'][$VcjvPvPHR]['money2'])*$A_AA_AAA__;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA_AA___=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_A__['rule']['level'][$VcjvPvPHR]['money1'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AAA_A=$VcjtIHR;
                $VcjHR=$A_AA_AAA_A>0;
                if(!($VcjHR))goto L27993;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAA_A;
                $A_AA_AA___=$VcjtIHR;
                goto L27993;
            }
            $VcjHR=$A_AA__AAAA['rule_detailed']==1;
            if ($VcjHR) {
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_AA_['rewards'][$VcjvPvPHR]['fanhuan_total'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AA___=$VcjtIHR;
                goto L27993;
            }
            $VcjHR=intval($A_AA__AAAA['fanhuan_total'])/100;
            $VcjHS=$VcjHR*$A_AAA__AAA['price'];
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA_AA___=$VcjtIHR;
            L27993:
            $VcjHR=$A_AA_A_A__['cumulative_fanhuan_rule']==1;
            if ($VcjHR) {
                $VcjHR=intval($A_AA_A_A__['score_rule']['money2'])*$A_AA_AAA__;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AA__A=$VcjtIHR;
                $VcjHR=intval($A_AA_A_A__['score_rule']['money1'])/100;
                $VcjHS=$VcjHR*$A_AA_A_AAA;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA_AAA_A=$VcjtIHR;
                $VcjHR=$A_AA_AAA_A>0;
                if(!($VcjHR))goto L32054;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAA_A;
                $A_AA_AA__A=$VcjtIHR;
                goto L32054;
            }
            $VcjHR=$A_AA_A_A__['cumulative_fanhuan_rule']==2;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=0;
                $A_AA_AA__A=$VcjtIHR;
                $VcjHR=$A_AA_A_A_A['is_distributor']==1;
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$A_AA_A_A_A['distributor_status']==1;
                    $VcjHT=(bool)$VcjHS;
                }
                if(!($VcjHT))goto L32054;
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_A__['score_rule']['level'][$VcjvPvPHR]['money2'])*$A_AA_AAA__;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $A_AA_AA__A=$VcjtIHR;
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_A__['score_rule']['level'][$VcjvPvPHR]['money1'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AAA_A=$VcjtIHR;
                $VcjHR=$A_AA_AAA_A>0;
                if(!($VcjHR))goto L32054;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAA_A;
                $A_AA_AA__A=$VcjtIHR;
                goto L32054;
            }
            $VcjHR=$A_AA__AAAA['rule_detailed']==1;
            if ($VcjHR) {
                $VcjvPvPHR='level' . $A_AA_A_A_A['level'];
                $VcjHS=intval($A_AA_A_AA_['rewards'][$VcjvPvPHR]['fanhuan_score_total'])/100;
                $VcjHT=$VcjHS*$A_AA_A_AAA;
                unset($VcjtIHU);
                $VcjtIHU=$VcjHT;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHU;
                $A_AA_AA__A=$VcjtIHR;
                goto L32054;
            }
            $VcjHR=intval($A_AA__AAAA['fanhuan_score_total'])/100;
            $VcjHS=$VcjHR*$A_AA_A_AAA;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $A_AA_AA__A=$VcjtIHR;
        }
        L32054:
        $VcjHR=$A_AA_AA___>=0;
        if ($VcjHR) {
            $VcjHR=$A_AA_AA___>0;
            if ($VcjHR) {
                self::addLog(1,$A_AA_AA_A_,$A_AA_A_A_A['id'],$A_AA_AA___,$A_AA_AA_AA);
            }
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=$A_AA_A____;
            $VcjzAvPHR['type']=1;
            $VcjzAvPHR['user_id']=$A_AA_A_A_A['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
            $A_AA_AAAA_=$VcjtIHR;
            $VcjHR=!empty($A_AA_AAAA_);
            if ($VcjHR) {
                $VcjHR=$A_AA_AAAA_['surplus']+$A_AA_AA___;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AAAAA=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=_number($A_AA_AAAAA,$A_AA__AAAA['decimal_type']);
                $A_AA_AAAAA=$VcjtIHR;
                $VcjHR=$A_AA_AAAA_['total']+$A_AA_AA___;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AAA__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=_number($A_AA_AAA__,$A_AA__AAAA['decimal_type']);
                $A_AA_AAA__=$VcjtIHR;
                $VcjzAHR=array();
                $VcjzAHR["total"]=$A_AA_AAA__;
                $VcjzAHR["surplus"]=$A_AA_AAAAA;
                $VcjzAHR["sdate"]=date("Y-m-d");
                unset($VcjtIHR);
                $VcjtIHR=$VcjzAHR;
                $A_AAA_____=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$A_AA_AAAA_['id'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($A_AAA_____);
                $A_AAA____A=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAAA_['id'];
                $A_AAA___A_=$VcjtIHR;
                goto L35199;
            }
            unset($VcjtIHR);
            $VcjtIHR=_number($A_AA_AA___,$A_AA__AAAA['decimal_type']);
            $A_AA_AA___=$VcjtIHR;
            $VcjzAHR=array();
            $VcjzAHR["uniacid"]=$A_AAA__AA_['uniacid'];
            $VcjzAHR["user_id"]=$A_AA_A_A_A['id'];
            $VcjzAHR["total"]=$A_AA_AA___;
            $VcjzAHR["surplus"]=$A_AA_AA___;
            $VcjzAHR["sdate"]=date("Y-m-d");
            $VcjzAHR["type"]=1;
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHR;
            $A_AAA_____=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=$A_AA_A____;
            $VcjzAvPHR['type']=2;
            $VcjzAvPHR['user_id']=$A_AA_A_A_A['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
            $A_AAA___AA=$VcjtIHR;
            $VcjHR=!empty($A_AAA___AA);
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$A_AAA___AA['mode'];
                $A_AAA_____['mode']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$A_AAA___AA['modetime'];
                $A_AAA_____['modetime']=$VcjtIHR;
            }
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->insertGetId($A_AAA_____);
            $A_AAA___A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA___A_;
            $A_AAA____A=$VcjtIHR;
        }
        L35199:
        $VcjHR=$A_AA_AA__A>=0;
        if ($VcjHR) {
            $VcjHR=$A_AA_AA__A>0;
            if ($VcjHR) {
                self::addLog(2,$A_AA_AA_A_,$A_AA_A_A_A['id'],$A_AA_AA__A,$A_AA_AA_AA);
            }
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=$A_AA_A____;
            $VcjzAvPHR['type']=2;
            $VcjzAvPHR['user_id']=$A_AA_A_A_A['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
            $A_AA_AAAA_=$VcjtIHR;
            $VcjHR=!empty($A_AA_AAAA_);
            if ($VcjHR) {
                $VcjHR=$A_AA_AAAA_['surplus']+$A_AA_AA__A;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AAAAA=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=_number($A_AA_AAAAA,$A_AA__AAAA['decimal_type']);
                $A_AA_AAAAA=$VcjtIHR;
                $VcjHR=$A_AA_AAAA_['total']+$A_AA_AA__A;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AA_AAA__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=_number($A_AA_AAA__,$A_AA__AAAA['decimal_type']);
                $A_AA_AAA__=$VcjtIHR;
                $VcjzAHR=array();
                $VcjzAHR["total"]=$A_AA_AAA__;
                $VcjzAHR["surplus"]=$A_AA_AAAAA;
                $VcjzAHR["sdate"]=date("Y-m-d");
                unset($VcjtIHR);
                $VcjtIHR=$VcjzAHR;
                $A_AAA_____=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$A_AA_AAAA_['id'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($A_AAA_____);
                $A_AAA____A=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$A_AA_AAAA_['id'];
                $A_AAA___A_=$VcjtIHR;
                goto L38343;
            }
            unset($VcjtIHR);
            $VcjtIHR=_number($A_AA_AA__A,$A_AA__AAAA['decimal_type']);
            $A_AA_AA__A=$VcjtIHR;
            $VcjzAHR=array();
            $VcjzAHR["uniacid"]=$A_AAA__AA_['uniacid'];
            $VcjzAHR["user_id"]=$A_AA_A_A_A['id'];
            $VcjzAHR["total"]=$A_AA_AA__A;
            $VcjzAHR["surplus"]=$A_AA_AA__A;
            $VcjzAHR["sdate"]=date("Y-m-d");
            $VcjzAHR["type"]=2;
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHR;
            $A_AAA_____=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=$A_AA_A____;
            $VcjzAvPHR['type']=1;
            $VcjzAvPHR['user_id']=$A_AA_A_A_A['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
            $A_AAA__A__=$VcjtIHR;
            $VcjHR=!empty($A_AAA__A__);
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$A_AAA__A__['mode'];
                $A_AAA_____['mode']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$A_AAA__A__['modetime'];
                $A_AAA_____['modetime']=$VcjtIHR;
            }
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->insertGetId($A_AAA_____);
            $A_AAA___A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA___A_;
            $A_AAA____A=$VcjtIHR;
        }
        L38343:
        $VcjHR=$A_AA_A_AAA>0;
        $VcjHT=(bool)$VcjHR;
        if ($VcjHT) {
            $VcjHS=$A_AA_A_A_A['sup_uid']>0;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            self::setShareReward($A_AA_A_A_A['sup_uid'],$A_AA_A_AAA,$A_AA_AA_A_,$A_AA_AA_AA);
        }
        $VcjHR=$A_AAA__A_A==8;
        if ($VcjHR) {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAA__AA_['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['is_cumulative_fanhuan']=1;
            Db::name("bbfx_activity_baoming")->where($VcjzAvPHR)->update($VcjzAvPHS);
        } else {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAA__AAA['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['is_cumulative_fanhuan']=1;
            Db::name("bbfx_order_goods")->where($VcjzAvPHR)->update($VcjzAvPHS);
        }
        return __json(1,'操作成功');
}public static function getFanhuanUser($A_AAA_A_AA,$A_AAA_AA__)
{
        $__xend_args=array($A_AAA_A_AA,$A_AAA_AA__)+func_get_args();
        $A_AAA_A_AA=$__xend_args[0];
        $A_AAA_AA__=$__xend_args[1];
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $A_AAA_A___=$VcjtIHR;
        $VcjzAvPHR=array();
        $VcjzAvPHR['uniacid']=$A_AAA_A___;
        $VcjzAvPHR['type']=$A_AAA_AA__;
        $VcjzAvPHR['user_id']=$A_AAA_A_AA;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
        $A_AAA_A__A=$VcjtIHR;
        if (empty($A_AAA_A__A)) {
            $VcjzAHR=array();
            $VcjzAHR["uniacid"]=$A_AAA_A___;
            $VcjzAHR["user_id"]=$A_AAA_A_AA;
            $VcjzAHR["type"]=$A_AAA_AA__;
            $VcjzAHR["total"]=0;
            $VcjzAHR["surplus"]=0;
            $VcjzAHR["sdate"]=date("Y-m-d");
            $VcjzAHR["mode"]=0;
            $VcjzAHR["modetime"]=0;
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHR;
            $A_AAA_A__A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->insertGetId($A_AAA_A__A);
            $A_AAA_A_A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$A_AAA_A_A_;
            $A_AAA_A__A['id']=$VcjtIHR;
        }
        return $A_AAA_A__A;
}public static function setShareReward($A_AAAAA___,$A_AAAAA__A,$A_AAAAA_A_,$A_AAAAA_AA)
{
        $__xend_args=array($A_AAAAA___,$A_AAAAA__A,$A_AAAAA_A_,$A_AAAAA_AA)+func_get_args();
        $A_AAAAA___=$__xend_args[0];
        $A_AAAAA__A=$__xend_args[1];
        $A_AAAAA_A_=$__xend_args[2];
        $A_AAAAA_AA=$__xend_args[3];
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $A_AAA_AA_A=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $A_AAA_AAA_=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($A_AAAAA___);
        $A_AAA_AAAA=$VcjtIHR;
        if (empty($A_AAA_AAAA)) {
            return __json(0,'用户不存在');
        }
        $VcjHR=$A_AAAAA__A<=0;
        if ($VcjHR) {
            return __json(0,'订单金额为0');
        }
        unset($VcjtIHR);
        $VcjtIHR=$A_AAA_AAA_['share_reward'];
        $A_AAAA____=$VcjtIHR;
        $VcjHR=round($A_AAAA____['level1'],2)/100;
        unset($VcjtIHS);
        $VcjtIHS=$VcjHR;
        $A_AAAA___A=$VcjtIHS;
        $VcjHR=round($A_AAAA____['level1_score'],2)/100;
        unset($VcjtIHS);
        $VcjtIHS=$VcjHR;
        $A_AAAA__A_=$VcjtIHS;
        $VcjHR=round($A_AAAA____['level2'],2)/100;
        unset($VcjtIHS);
        $VcjtIHS=$VcjHR;
        $A_AAAA__AA=$VcjtIHS;
        $VcjHR=round($A_AAAA____['level2_score'],2)/100;
        unset($VcjtIHS);
        $VcjtIHS=$VcjHR;
        $A_AAAA_A__=$VcjtIHS;
        $VcjHR=$A_AAAA___A>0;
        if ($VcjHR) {
            $VcjHR=$A_AAAA___A*$A_AAAAA__A;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $A_AAAA_A_A=$VcjtIHR;
            self::addLog(1,$A_AAAAA_A_,$A_AAA_AAAA['id'],$A_AAAA_A_A,$A_AAAAA_AA);
            unset($VcjtIHR);
            $VcjtIHR=self::getFanhuanUser($A_AAA_AAAA['id'],1);
            $A_AAAA_AA_=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('total',$A_AAAA_A_A);
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('surplus',$A_AAAA_A_A);
        }
        $VcjHR=$A_AAAA__A_>0;
        if ($VcjHR) {
            $VcjHR=$A_AAAA__A_*$A_AAAAA__A;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $A_AAAA_A_A=$VcjtIHR;
            self::addLog(2,$A_AAAAA_A_,$A_AAA_AAAA['id'],$A_AAAA_A_A,$A_AAAAA_AA);
            unset($VcjtIHR);
            $VcjtIHR=self::getFanhuanUser($A_AAA_AAAA['id'],2);
            $A_AAAA_AA_=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('total',$A_AAAA_A_A);
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('surplus',$A_AAAA_A_A);
        }
        $VcjHR=$A_AAA_AAAA['sup_uid']>0;
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=User::getInfo($A_AAA_AAAA['sup_uid']);
            $A_AAAA_AAA=$VcjtIHR;
            $VcjHR=!empty($A_AAAA_AAA);
            if(!($VcjHR))goto L46934;
            $VcjHR=$A_AAAA__AA>0;
            if ($VcjHR) {
                $VcjHR=$A_AAAA__AA*$A_AAAAA__A;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $A_AAAA_A_A=$VcjtIHR;
                self::addLog(1,$A_AAAAA_A_,$A_AAAA_AAA['id'],$A_AAAA_A_A,$A_AAAAA_AA);
                unset($VcjtIHR);
                $VcjtIHR=self::getFanhuanUser($A_AAAA_AAA['id'],1);
                $A_AAAA_AA_=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('total',$A_AAAA_A_A);
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('surplus',$A_AAAA_A_A);
            }
            $VcjHR=$A_AAAA_A__>0;
            if(!($VcjHR))goto L46934;
            $VcjHR=$A_AAAA_A__*$A_AAAAA__A;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $A_AAAA_A_A=$VcjtIHR;
            self::addLog(2,$A_AAAAA_A_,$A_AAAA_AAA['id'],$A_AAAA_A_A,$A_AAAAA_AA);
            unset($VcjtIHR);
            $VcjtIHR=self::getFanhuanUser($A_AAAA_AAA['id'],2);
            $A_AAAA_AA_=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('total',$A_AAAA_A_A);
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$A_AAAA_AA_['id'];
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc('surplus',$A_AAAA_A_A);
        }
        L46934:
        return __json(1,'操作成功');
}public static function task()
{
        $__xend_args=array()+func_get_args();
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $A_AAAAAA__=$VcjtIHR;
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if ($VcjGiWq) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[358]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[358]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[358]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[358]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[358]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[358]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=358;
        $GLOBALS["Ox9250"]="VcjTexa8";
        $GLOBALS["Ox9658"]="0xT_____1";
        self::jiesuan();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[358];
        $GLOBALS["Ox9250"]=$Ox9591[358];
        $GLOBALS["Ox9658"]=$Ox3350[358];
        $VcjU=isset($VcjTrxa8);
        if ($VcjU) {
            throw $VcjTrxa8;
        }
        $VcjU=isset($VcjTexa8);
        if ($VcjU) {
            $VcjTexa8x=1;
            throw $VcjTexa8;
        }
        return;
}public static function initSurplus()
{
        $__xend_args=array()+func_get_args();
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $A_AAAAAAAA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA________=$VcjtIHR;
        $VcjHR=$AA________['status']!=1;
        if ($VcjHR) {
            return __json(0,'未开启功能');
        }
        $VcjvPvPHR="fhtime_" . $A_AAAAAAAA;
        unset($VcjtIHS);
        $VcjtIHS=intval(Cache::get($VcjvPvPHR));
        $AA_______A=$VcjtIHS;
        $VcjHR=$AA_______A>strtotime(date("Y-m-d 00:00:00"));
        if ($VcjHR) {
            return __json(0,'已初始化');
        }
        $VcjvPHR="fhtime_" . $A_AAAAAAAA;
        Cache::set($VcjvPHR,time());
        $VcjzAvPvPHR=array();
        $VcjzAvPvPHR[]='>';
        $VcjzAvPvPHR[]=0;
        $VcjzAvPHS=array();
        $VcjzAvPHS['uniacid']=$A_AAAAAAAA;
        $VcjzAvPHS['surplus']=$VcjzAvPvPHR;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->select();
        $AA______A_=$VcjtIHR;
        $VcjU=empty($AA______A_);
        if ($VcjU) {
            return __json(0,'没有用户');
        }
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if (!($VcjGiWq)) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[386]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[386]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[386]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[386]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[386]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[386]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=386;
        $GLOBALS["Ox9250"]="VcjTexb1";
        $GLOBALS["Ox9658"]="0xT_____2";
        unset($VcjEc1);
        $VcjEc1=array();
        foreach($AA______A_ as $AA______AA=>$AA_____A__){$VcjEc1[$AA______AA]=$AA_____A__;};
        $Vcj1i=0;
        L52468:
        $VcjHR=$Vcj1i<count($VcjEc1);
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AA______AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA______AA[$Vcj1i];
            $AA______AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AA______AA];
            $AA_____A__=$VcjtIHR;
            $VcjzAvPvPHR=array();
            $VcjzAvPvPHR[]=26;
            $VcjzAvPvPHR[]=52;
            $VcjzAvPvPHR[]=53;
            $VcjzAvPvPHR[]=54;
            $VcjzAvPHS=array();
            $VcjzAvPHS[]='in';
            $VcjzAvPHS[]=$VcjzAvPvPHR;
            $VcjzAvPHT=array();
            $VcjzAvPHT[]='>';
            $VcjzAvPHT[]=0;
            $VcjzAHU=array();
            $VcjzAHU['uniacid']=UNIACID;
            $VcjzAHU['user_id']=$AA_____A__['user_id'];
            $VcjzAHU['type']=$AA_____A__['type'];
            $VcjzAHU['item_type']=$VcjzAvPHS;
            $VcjzAHU['money']=$VcjzAvPHT;
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHU;
            $AA_____A_A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_money_log")->where($AA_____A_A)->sum("money");
            $AA_____AA_=$VcjtIHR;
            $VcjHR=$AA_____AA_>0;
            if ($VcjHR) {
                $VcjzAvPHR=array();
                $VcjzAvPHR['uniacid']=UNIACID;
                $VcjzAvPHR['user_id']=$AA_____A__['user_id'];
                $VcjzAvPHR['type']=$AA_____A__['type'];
                $VcjzAvPHR['itype']=0;
                $VcjzAvPHR['mtype']=0;
                $VcjzAvPHR['pid']=0;
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHR)->sum('money');
                $AA_____AAA=$VcjtIHR;
                $VcjHR=$AA_____AAA>0;
                if(!($VcjHR))goto L55231;
                $VcjvPHR=$AA_____A__['total']-$AA_____AA_;
                unset($VcjtIHS);
                $VcjtIHS=max(0,$VcjvPHR);
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AA____A___=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_____A__['id'];
                $VcjzAvPHS=array();
                $VcjzAvPHS['surplus']=$AA____A___;
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
            }
            L55231:
            $Vcj1i=$Vcj1i+1;
            goto L52468;
        }
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[386];
        $GLOBALS["Ox9250"]=$Ox9591[386];
        $GLOBALS["Ox9658"]=$Ox3350[386];
        $VcjU=isset($VcjRtxb1x);
        if ($VcjU) {
            return $VcjRtxb1;
        }
        $VcjU=isset($VcjTrxb1);
        if ($VcjU) {
            throw $VcjTrxb1;
        }
        $VcjU=isset($VcjTexb1);
        if ($VcjU) {
            $VcjTexb1x=1;
            throw $VcjTexb1;
        }
        return __json(1,'操作成功');
}public static function jiesuan()
{
        $__xend_args=array()+func_get_args();
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $AA____A_AA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA____AA__=$VcjtIHR;
        $VcjHR=$AA____AA__['status']!=1;
        if ($VcjHR) {
            return __json(0,'未开启功能');
        }
        $VcjHR=$AA____AA__['sign_release']>=1;
        if ($VcjHR) {
            return __json(0,'签到释放或分享释放阻断');
        }
        $VcjHR=$AA____AA__['release_method']==3;
        if ($VcjHR) {
            self::achievementRelease();
            return __json(1,'操作成功');
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR[]='>';
        $VcjzAvPHR[]=0;
        $VcjzAvPHS=array();
        $VcjzAvPHS[]='neq';
        $VcjzAvPHS[]=date("Y-m-d");
        $VcjzAHT=array();
        $VcjzAHT['a.uniacid']=$AA____A_AA;
        $VcjzAHT['a.surplus']=$VcjzAvPHR;
        $VcjzAHT['b.status']=1;
        $VcjzAHT['a.sdate']=$VcjzAvPHS;
        $VcjzAHT['a.mode']=0;
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHT;
        $AA____AA_A=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=500;
        $AA____AAA_=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($AA____AA_A)->field("a.*")->limit(0,$AA____AAA_)->select();
        $AA____AAAA=$VcjtIHR;
        if (empty($AA____AAAA)) {
            return __json(0,'没有可释放用户');
        }
        file_put_contents("ljfh111.txt","333");
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date("Y-m-d 00:01:00"));
        $AA___A____=$VcjtIHR;
        unset($VcjEc1);
        $VcjEc1=array();
        foreach($AA____AAAA as $AA___A___A=>$AA___A__A_){$VcjEc1[$AA___A___A]=$AA___A__A_;};
        $Vcj1i=0;
        L59395:
        $VcjHR=$Vcj1i<count($VcjEc1);
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AA___A___A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA___A___A[$Vcj1i];
            $AA___A___A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AA___A___A];
            $AA___A__A_=$VcjtIHR;
            self::jisuanToday($AA___A__A_,date("Y-m-d"));
            $Vcj1i=$Vcj1i+1;
            goto L59395;
        }
        return __json(1,'操作成功');
}public static function achievementRelease()
{
        $__xend_args=array()+func_get_args();
        $VcjBuEt109=array();
        $VcjBuEt109[]=11;
        $VcjBuEt109[]=20;
        $VcjBuEt109[]=7;
        $VcjBuEt109[]=10;
        $VcjBuEt109[]=3;
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if ($VcjGiWq) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[460]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[460]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[460]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[460]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[460]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[460]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=460;
        $GLOBALS["Ox9250"]="VcjTexd5";
        $GLOBALS["Ox9658"]="0xT_____3";
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $AA___A__AA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA___A_A__=$VcjtIHR;
        $VcjHR=$AA___A_A__['status']!=1;
        $VcjHT=(bool)$VcjHR;
        if (!$VcjHT) {
            $VcjHS=$AA___A_A__['release_method']!=3;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            $VcjHR=new \Exception("未开启功能");
            $VcjTexd5=$VcjHR;
            goto L69513;
        }
        $VcjzAvPvPHR=array();
        $VcjzAvPvPHR[]='>';
        $VcjzAvPvPHR[]=0;
        $VcjzAvPHS=array();
        $VcjzAvPHS['uniacid']=$AA___A__AA;
        $VcjzAvPHS['surplus']=$VcjzAvPvPHR;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->field("id,user_id,type,total,surplus,sdate")->select();
        $AA___A_A_A=$VcjtIHR;
        $VcjU=empty($AA___A_A_A);
        if ($VcjU) {
            $VcjHR=new \Exception("没有可释放用户");
            $VcjTexd5=$VcjHR;
            goto L69513;
        }
        $VcjvPHR=date("Y-m-d 00:00:00") . " -1 day";
        unset($VcjtIHS);
        $VcjtIHS=strtotime($VcjvPHR);
        $AA___A_AA_=$VcjtIHS;
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date("Y-m-d 00:00:00"));
        $AA___A_AAA=$VcjtIHR;
        $VcjzAvPvPvPHR=array();
        $VcjzAvPvPvPHR[]=$AA___A_AA_;
        $VcjzAvPvPvPHR[]=$AA___A_AAA;
        $VcjzAvPvPHS=array();
        $VcjzAvPvPHS[]='between';
        $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
        $VcjzAvPHT=array();
        $VcjzAvPHT['o.createtime']=$VcjzAvPvPHS;
        unset($VcjtIHR);
        $VcjtIHR=Order::getAchievement($VcjzAvPHT);
        $AA___AA___=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=date("Y-m-d");
        $AA___AA__A=$VcjtIHR;
        $VcjzAHR=array();
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHR;
        $AA___AA_A_=$VcjtIHR;
        $VcjzAHR=array();
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHR;
        $AA___AA_AA=$VcjtIHR;
        unset($VcjEc1);
        $VcjEc1=array();
        foreach($AA___A_A_A as $AA___AAA__=>$AA___AAA_A){$VcjEc1[$AA___AAA__]=$AA___AAA_A;};
        $Vcj1i=0;
        L63673:
        $VcjHR=$Vcj1i<count($VcjEc1);
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AA___AAA__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA___AAA__[$Vcj1i];
            $AA___AAA__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AA___AAA__];
            $AA___AAA_A=$VcjtIHR;
            $VcjHR=$AA___AAA_A['type']==1;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$AA___AAA_A;
                $AA___AA_A_[]=$VcjtIHR;
            } else {
                unset($VcjtIHR);
                $VcjtIHR=$AA___AAA_A;
                $AA___AA_AA[]=$VcjtIHR;
            }
            $Vcj1i=$Vcj1i+1;
            goto L63673;
        }
        $VcjHR=!empty($AA___AA_A_);
        if ($VcjHR) {
            $VcjHR=$AA___A_A__['everyday_rate']/1000;
            $VcjHS=$VcjHR*$AA___AA___;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $AA___AAAA_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=0;
            $AA___AAAAA=$VcjtIHR;
            $VcjHR=$AA___AAAA_>0;
            if ($VcjHR) {
                $VcjvPHR=$AA___AAAA_/count($AA___AA_A_);
                unset($VcjtIHS);
                $VcjtIHS=round($VcjvPHR,2);
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AA___AAAAA=$VcjtIHR;
            }
            $VcjHR=$AA___AAAA_>0;
            if ($VcjHR) {
                unset($VcjEc1);
                $VcjEc1=array();
                foreach($AA___AA_A_ as $AA___AAA__=>$AA___AAA_A){$VcjEc1[$AA___AAA__]=$AA___AAA_A;};
                $Vcj1i=0;
                L66296:
                $VcjHR=$Vcj1i<count($VcjEc1);
                if(!($VcjHR))goto L67366;
                unset($VcjtIHR);
                $VcjtIHR=array_keys($VcjEc1);
                $AA___AAA__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AA___AAA__[$Vcj1i];
                $AA___AAA__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjEc1[$AA___AAA__];
                $AA___AAA_A=$VcjtIHR;
                $VcjHR=$AA___AAA_A['sdate']!=$AA___AA__A;
                if ($VcjHR) {
                    self::jisuanToday($AA___AAA_A,$AA___AA__A,$AA___AAAAA);
                }
                $Vcj1i=$Vcj1i+1;
                goto L66296;
            }
            $VcjzAvPvPHR=array();
            $VcjzAvPvPHR[]='>';
            $VcjzAvPvPHR[]=0;
            $VcjzAvPHS=array();
            $VcjzAvPHS['uniacid']=$AA___A__AA;
            $VcjzAvPHS['type']=1;
            $VcjzAvPHS['surplus']=$VcjzAvPvPHR;
            $VcjzAvPHT=array();
            $VcjzAvPHT['sdate']=$AA___AA__A;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->update($VcjzAvPHT);
        }
        L67366:
        $VcjOiRy257=8003;
        $VcjHR=!empty($AA___AA_AA);
        if ($VcjHR) {
            $VcjOiRy257=$VcjBuEt109[2]*$VcjBuEt109[1];
        }
        $VcjHR=13*6;
        $VcjHS=$VcjHR+62;
        $VcjHT=$VcjOiRy257==$VcjHS;
        if(!($VcjHT))goto L70206;
        $VcjHR=$AA___A_A__['everyday_score_rate']/1000;
        $VcjHS=$VcjHR*$AA___AA___;
        unset($VcjtIHT);
        $VcjtIHT=$VcjHS;
        unset($VcjtIHR);
        $VcjtIHR=$VcjtIHT;
        $AA__A_____=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=0;
        $AA__A____A=$VcjtIHR;
        $VcjHR=$AA__A_____>0;
        if ($VcjHR) {
            $VcjvPHR=$AA__A_____/count($AA___AA_AA);
            unset($VcjtIHS);
            $VcjtIHS=round($VcjvPHR,2);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA__A____A=$VcjtIHR;
        }
        $VcjHR=$AA___AA___>0;
        if ($VcjHR) {
            unset($VcjEc1);
            $VcjEc1=array();
            foreach($AA___AA_AA as $AA___AAA__=>$AA___AAA_A){$VcjEc1[$AA___AAA__]=$AA___AAA_A;};
            $Vcj1i=0;
            L68431:
            $VcjHR=$Vcj1i<count($VcjEc1);
            if(!($VcjHR))goto L70206;
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AA___AAA__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA___AAA__[$Vcj1i];
            $AA___AAA__=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AA___AAA__];
            $AA___AAA_A=$VcjtIHR;
            $VcjHR=$AA___AAA_A['sdate']!=$AA___AA__A;
            if ($VcjHR) {
                self::jisuanToday($AA___AAA_A,$AA___AA__A,$AA__A____A);
            }
            $Vcj1i=$Vcj1i+1;
            goto L68431;
        }
        $VcjzAvPvPHR=array();
        $VcjzAvPvPHR[]='>';
        $VcjzAvPvPHR[]=0;
        $VcjzAvPHS=array();
        $VcjzAvPHS['uniacid']=$AA___A__AA;
        $VcjzAvPHS['type']=2;
        $VcjzAvPHS['surplus']=$VcjzAvPvPHR;
        $VcjzAvPHT=array();
        $VcjzAvPHT['sdate']=$AA___AA__A;
        Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->update($VcjzAvPHT);
        goto L70206;
        L69513:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[460];
        $GLOBALS["Ox9250"]=$Ox9591[460];
        $GLOBALS["Ox9658"]=$Ox3350[460];
        $VcjHR=$VcjTexd5 instanceof \Exception;
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=$VcjTexd5;
            $AA__A___A_=$VcjtIHR;
            unset($VcjTexd5);
            unset($VcjtIHR);
            $VcjtIHR=$AA__A___A_->getMessage();
            $AA__A___AA=$VcjtIHR;
            $VcjRtxd5=__json(0,$AA__A___AA);
            $VcjRtxd5x=1;
        }
        L70206:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[460];
        $GLOBALS["Ox9250"]=$Ox9591[460];
        $GLOBALS["Ox9658"]=$Ox3350[460];
        $VcjU=isset($VcjRtxd5x);
        if ($VcjU) {
            return $VcjRtxd5;
        }
        $VcjU=isset($VcjTrxd5);
        if ($VcjU) {
            throw $VcjTrxd5;
        }
        $VcjU=isset($VcjTexd5);
        if ($VcjU) {
            $VcjTexd5x=1;
            throw $VcjTexd5;
        }
        return __json(1,'操作成功');
}public static function signRelease($AA__A_A__A,$AA__A_A_A_=1)
{
        $__xend_args=array($AA__A_A__A,$AA__A_A_A_)+func_get_args();
        $AA__A_A__A=$__xend_args[0];
        $AA__A_A_A_=$__xend_args[1];
        unset($VcjtIHR);
        $VcjtIHR=UNIACID;
        $AA__A__A__=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA__A__A_A=$VcjtIHR;
        file_put_contents("ljfh222.txt","111");
        $VcjHR=$AA__A__A_A['status']!=1;
        $VcjHT=(bool)$VcjHR;
        if (!$VcjHT) {
            $VcjHS=$AA__A__A_A['sign_release']==0;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启功能');
        }
        $VcjHR=$AA__A_A_A_==1;
        $VcjHT=(bool)$VcjHR;
        if ($VcjHT) {
            $VcjHS=$AA__A__A_A['sign_release']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启签到释放');
        }
        $VcjHR=$AA__A_A_A_==2;
        $VcjHT=(bool)$VcjHR;
        if ($VcjHT) {
            $VcjHS=$AA__A__A_A['sign_release']!=2;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启分享释放');
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR[]='>';
        $VcjzAvPHR[]=0;
        $VcjzAvPHS=array();
        $VcjzAvPHS[]='neq';
        $VcjzAvPHS[]=date("Y-m-d");
        $VcjzAHT=array();
        $VcjzAHT['a.uniacid']=$AA__A__A__;
        $VcjzAHT['a.surplus']=$VcjzAvPHR;
        $VcjzAHT['b.status']=1;
        $VcjzAHT['a.sdate']=$VcjzAvPHS;
        $VcjzAHT['a.mode']=0;
        $VcjzAHT['a.user_id']=$AA__A_A__A;
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHT;
        $AA__A__AA_=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($AA__A__AA_)->field("a.*")->select();
        $AA__A__AAA=$VcjtIHR;
        file_put_contents("ljfh222.txt",json_encode($AA__A__AAA));
        $VcjHR=!empty($AA__A__AAA);
        if ($VcjHR) {
            unset($VcjEc1);
            $VcjEc1=array();
            foreach($AA__A__AAA as $AA__A_A___){$VcjEc1[]=$AA__A_A___;};
            $Vcj1i=0;
            L73850:
            $VcjHR=$Vcj1i<count($VcjEc1);
            if(!($VcjHR))goto L74233;
            $Vcj1Key=array_keys($VcjEc1);
            $Vcj1Key=$Vcj1Key[$Vcj1i];
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$Vcj1Key];
            $AA__A_A___=$VcjtIHR;
            self::jisuanToday($AA__A_A___,date("Y-m-d"));
            $Vcj1i=$Vcj1i+1;
            goto L73850;
        }
        L74233:
        self::completeConditionRelease($AA__A_A__A);
        return __json(1,'操作成功');
}public static function completeConditionRelease($AA__AAAA__)
{
        $__xend_args=array($AA__AAAA__)+func_get_args();
        $AA__AAAA__=$__xend_args[0];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA__A_A_AA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date("Y-m-d 00:00:00"));
        $AA__A_AA__=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date("Y-m-d 23:59:59"));
        $AA__A_AA_A=$VcjtIHR;
        $VcjzAvPvPvPHR=array();
        $VcjzAvPvPvPHR[]=$AA__A_AA__;
        $VcjzAvPvPvPHR[]=$AA__A_AA_A;
        $VcjzAvPvPHS=array();
        $VcjzAvPvPHS[]='between';
        $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
        $VcjzAvPHT=array();
        $VcjzAvPHT['uniacid']=UNIACID;
        $VcjzAvPHT['user_id']=$AA__AAAA__;
        $VcjzAvPHT['status']=0;
        $VcjzAvPHT['createtime']=$VcjzAvPvPHS;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHT)->select();
        $AA__A_AAA_=$VcjtIHR;
        $VcjU=empty($AA__A_AAA_);
        if ($VcjU) {
            return __json(0,'没有可释放记录');
        }
        $VcjU=empty($AA__A_AAA_);
        if ($VcjU) {
            $VcjzAHR=array();
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHR;
            $AA__A_AAA_=$VcjtIHR;
        }
        unset($VcjtIHR);
        $VcjtIHR=array_column($AA__A_AAA_,'user_id');
        $AA__A_AAAA=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AA__AAAA__);
        $AA__AA____=$VcjtIHR;
        $VcjzAvPvPHR=array();
        $VcjzAvPvPHR[]='in';
        $VcjzAvPvPHR[]=$AA__A_AAAA;
        $VcjzAvPHS=array();
        $VcjzAvPHS['uniacid']=UNIACID;
        $VcjzAvPHS['user_id']=$VcjzAvPvPHR;
        $VcjzAvPHS['type']=1;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->find();
        $AA__AA___A=$VcjtIHR;
        $VcjzAvPvPHR=array();
        $VcjzAvPvPHR[]='in';
        $VcjzAvPvPHR[]=$AA__A_AAAA;
        $VcjzAvPHS=array();
        $VcjzAvPHS['uniacid']=UNIACID;
        $VcjzAvPHS['user_id']=$VcjzAvPvPHR;
        $VcjzAvPHS['type']=2;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHS)->find();
        $AA__AA__A_=$VcjtIHR;
        unset($VcjEc1);
        $VcjEc1=array();
        foreach($AA__A_AAA_ as $AA__AA__AA=>$AA__AA_A__){$VcjEc1[$AA__AA__AA]=$AA__AA_A__;};
        $Vcj1i=0;
        L76855:
        $VcjHR=$Vcj1i<count($VcjEc1);
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AA__AA__AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA__AA__AA[$Vcj1i];
            $AA__AA__AA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AA__AA__AA];
            $AA__AA_A__=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA__AA_A__['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['status']=1;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHR)->update($VcjzAvPHS);
            $AA__AA_A_A=$VcjtIHR;
            if ($AA__AA_A_A) {
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA__AA_A__['id'];
                $VcjzAvPHS=array();
                $VcjzAvPHS['dztime']=time();
                Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHR)->update($VcjzAvPHS);
                unset($VcjtIHR);
                $VcjtIHR=$AA__AA_A__['money'];
                $AA__AA_AA_=$VcjtIHR;
                $VcjHR=$AA__AA_A__['type']==1;
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=$AA__AA___A;
                    $AA__AA_AAA=$VcjtIHR;
                    goto L78851;
                }
                unset($VcjtIHR);
                $VcjtIHR=$AA__AA__A_;
                $AA__AA_AAA=$VcjtIHR;
                L78851:
                $VcjHR=$AA__AA_A__['itype']==1;
                if ($VcjHR) {
                    $VcjzAvPHR=array();
                    $VcjzAvPHR['id']=$AA__AA_AAA['id'];
                    Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("surplus",$AA__AA_AA_);
                    $VcjzAvPHR=array();
                    $VcjzAvPHR['id']=$AA__AA_AAA['id'];
                    Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("total",$AA__AA_AA_);
                    self::addLog($AA__AA_A__['type'],3,$AA__AA_AAA['user_id'],$AA__AA_AA_,$AA__AA_A__['pid']);
                    goto L84384;
                }
                $VcjHR=$AA__AA_AA_>$AA__AA_AAA['surplus'];
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=$AA__AA_AAA['surplus'];
                    $AA__AA_AA_=$VcjtIHR;
                    unset($VcjtIHR);
                    $VcjtIHR=0;
                    $AA__AAA___=$VcjtIHR;
                    goto L80124;
                }
                $VcjHR=$AA__AA_AAA['surplus']-$AA__AA_AA_;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AA__AAA___=$VcjtIHR;
                L80124:
                unset($VcjtIHR);
                $VcjtIHR=round($AA__AAA___,2);
                $AA__AAA___=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA__AA_A__['pid'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
                $AA__AAA__A=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA__AAA__A['id'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_user")->where($VcjzAvPHR)->value("mobile");
                $AA__AAA__A['mobile']=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA__AA_AAA['id'];
                $VcjzAvPHS=array();
                $VcjzAvPHS['surplus']=$AA__AAA___;
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
                unset($VcjtIHR);
                $VcjtIHR=$AA__A_A_AA['texts']['cumulative_fanhuan'];
                $AA__AAA_A_=$VcjtIHR;
                if (empty($AA__AAA_A_)) {
                    unset($VcjtIHR);
                    $VcjtIHR="返还";
                    $AA__AAA_A_=$VcjtIHR;
                }
                $VcjHR="加速（" . $AA__AAA_A_;
                $VcjHS=$VcjHR . "）";
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $AA__AAA_AA=$VcjtIHR;
                $VcjHR=$AA__AA_A__['mtype']==52;
                if ($VcjHR) {
                    $VcjHR="直推加速（" . $AA__AAA_A_;
                    $VcjHS=$VcjHR . "）";
                    unset($VcjtIHT);
                    $VcjtIHT=$VcjHS;
                    unset($VcjtIHR);
                    $VcjtIHR=$VcjtIHT;
                    $AA__AAA_AA=$VcjtIHR;
                    goto L83209;
                }
                $VcjHR=$AA__AA_A__['mtype']==53;
                if ($VcjHR) {
                    $VcjHR="见单加速（" . $AA__AAA_A_;
                    $VcjHS=$VcjHR . "）";
                    unset($VcjtIHT);
                    $VcjtIHT=$VcjHS;
                    unset($VcjtIHR);
                    $VcjtIHR=$VcjtIHT;
                    $AA__AAA_AA=$VcjtIHR;
                    goto L83209;
                }
                $VcjHR=$AA__AA_A__['mtype']==54;
                if ($VcjHR) {
                    $VcjHR="平级加速（" . $AA__AAA_A_;
                    $VcjHS=$VcjHR . "）";
                    unset($VcjtIHT);
                    $VcjtIHT=$VcjHS;
                    unset($VcjtIHR);
                    $VcjtIHR=$VcjtIHT;
                    $AA__AAA_AA=$VcjtIHR;
                    goto L83209;
                }
                $VcjHR=$AA__AA_A__['mtype']==56;
                if ($VcjHR) {
                    $VcjHR="直推加速（" . $AA__AAA_A_;
                    $VcjHS=$VcjHR . "）";
                    unset($VcjtIHT);
                    $VcjtIHT=$VcjHS;
                    unset($VcjtIHR);
                    $VcjtIHR=$VcjtIHT;
                    $AA__AAA_AA=$VcjtIHR;
                }
                L83209:
                $VcjHR=$AA__AA_AA_>0;
                if(!($VcjHR))goto L84384;
                unset($VcjtIHR);
                $VcjtIHR=$AA__AAA___;
                $AA__AAA__A['surplus']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=User::setUserMoney($AA__AA_A__['user_id'],$AA__AA_AA_,$AA__AA_A__['type'],$AA__AA_A__['mtype'],$AA__AAA_AA,$AA__AAA__A);
                $AA__AA_A_A=$VcjtIHR;
                if(!($AA__AA_A_A))goto L84384;
                $VcjHR=$AA__AA_A__['type']==1;
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=$AA__AAA___;
                    $AA__AA___A['surplus']=$VcjtIHR;
                    goto L84384;
                }
                unset($VcjtIHR);
                $VcjtIHR=$AA__AAA___;
                $AA__AA__A_['surplus']=$VcjtIHR;
            }
            L84384:
            $Vcj1i=$Vcj1i+1;
            goto L76855;
        }
        return __json(1,'操作成功');
}public static function jisuanToday($AA_A__A_A_,$AA_A__A_AA="",$AA_A__AA__=0)
{
        $__xend_args=array($AA_A__A_A_,$AA_A__A_AA,$AA_A__AA__)+func_get_args();
        $AA_A__A_A_=$__xend_args[0];
        $AA_A__A_AA=$__xend_args[1];
        $AA_A__AA__=$__xend_args[2];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA__AAAA_A=$VcjtIHR;
        $VcjHR=$AA__AAAA_A['status']!=1;
        if ($VcjHR) {
            return __json(0,'未开启功能');
        }
        $VcjU=empty($AA_A__A_A_);
        if ($VcjU) {
            return __json(0,'返还用户信息错误');
        }
        $VcjU=empty($AA_A__A_AA);
        if ($VcjU) {
            unset($VcjtIHR);
            $VcjtIHR=date("Y-m-d");
            $AA_A__A_AA=$VcjtIHR;
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR['id']=$AA_A__A_A_['user_id'];
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_user")->where($VcjzAvPHR)->value("level");
        $AA__AAAAA_=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=$AA__AAAA_A['rule_content'];
        $AA__AAAAAA=$VcjtIHR;
        $VcjHR=$AA_A__A_A_['type']==1;
        if ($VcjHR) {
            $VcjHR=$AA__AAAA_A['rule_detailed']==1;
            if ($VcjHR) {
                $VcjvPHR='level' . $AA__AAAAA_;
                unset($VcjtIHS);
                $VcjtIHS=$AA__AAAAAA['rewards'][$VcjvPHR]['everyday_rate'];
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AA_A______=$VcjtIHR;
                goto L86809;
            }
            unset($VcjtIHR);
            $VcjtIHR=$AA__AAAA_A['everyday_rate'];
            $AA_A______=$VcjtIHR;
            L86809:
            $VcjHR=$AA__AAAA_A['release_method']==3;
            if(!($VcjHR))goto L86940;
            goto L88695;
            L86940:
            $VcjHR=$AA__AAAA_A['release_method']==2;
            if ($VcjHR) {
                $VcjHR=$AA_A______/1000;
                $VcjHS=floatval($AA_A__A_A_['surplus'])*$VcjHR;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $AA_A__AA__=$VcjtIHR;
                goto L88695;
            }
            $VcjHR=$AA_A______/1000;
            $VcjHS=floatval($AA_A__A_A_['total'])*$VcjHR;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $AA_A__AA__=$VcjtIHR;
        } else {
            $VcjHR=$AA__AAAA_A['rule_detailed']==1;
            if ($VcjHR) {
                $VcjvPHR='level' . $AA__AAAAA_;
                unset($VcjtIHS);
                $VcjtIHS=$AA__AAAAAA['rewards'][$VcjvPHR]['everyday_score_rate'];
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AA_A_____A=$VcjtIHR;
                goto L88023;
            }
            unset($VcjtIHR);
            $VcjtIHR=$AA__AAAA_A['everyday_score_rate'];
            $AA_A_____A=$VcjtIHR;
            L88023:
            $VcjHR=$AA__AAAA_A['release_method']==3;
            if(!($VcjHR))goto L88154;
            goto L88695;
            L88154:
            $VcjHR=$AA__AAAA_A['release_method']==2;
            if ($VcjHR) {
                $VcjHR=$AA_A_____A/1000;
                $VcjHS=floatval($AA_A__A_A_['surplus'])*$VcjHR;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $AA_A__AA__=$VcjtIHR;
                goto L88695;
            }
            $VcjHR=$AA_A_____A/1000;
            $VcjHS=floatval($AA_A__A_A_['total'])*$VcjHR;
            unset($VcjtIHT);
            $VcjtIHT=$VcjHS;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHT;
            $AA_A__AA__=$VcjtIHR;
        }
        L88695:
        unset($VcjtIHR);
        $VcjtIHR=_number($AA_A__AA__,$AA__AAAA_A['decimal_type']);
        $AA_A__AA__=$VcjtIHR;
        $VcjHR=$AA_A__AA__>0;
        if (!($VcjHR)) {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_A__A_A_['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->value("surplus");
            $AA_A____A_=$VcjtIHR;
            $VcjzAHR=array();
            $VcjzAHR['sdate']=$AA_A__A_AA;
            unset($VcjtIHR);
            $VcjtIHR=$VcjzAHR;
            $AA_A____AA=$VcjtIHR;
            $VcjHR=$AA_A__AA__>$AA_A____A_;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_A____A_;
                $AA_A__AA__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AA_A____A_;
                $AA_A____AA['surplus']=$VcjtIHR;
                goto L90241;
            }
            $VcjHR=$AA_A____A_-$AA_A__AA__;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_A____AA['surplus']=$VcjtIHR;
            L90241:
            unset($VcjtIHR);
            $VcjtIHR=round($AA_A____AA['surplus'],2);
            $AA_A____AA['surplus']=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA__AAAA_A['texts']['cumulative_fanhuan'];
            $AA_A___A__=$VcjtIHR;
            $VcjU=empty($AA_A___A__);
            if ($VcjU) {
                unset($VcjtIHR);
                $VcjtIHR="返还";
                $AA_A___A__=$VcjtIHR;
            }
            $VcjvPHR=$AA_A__A_AA . " 00:01:00";
            unset($VcjtIHS);
            $VcjtIHS=strtotime($VcjvPHR);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_A___A_A=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=time();
            $AA_A___A_A=$VcjtIHR;
            $VcjvPHR=$AA_A__A_AA . " 00:00:00";
            unset($VcjtIHS);
            $VcjtIHS=strtotime($VcjvPHR);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_A___AA_=$VcjtIHR;
            $VcjvPHR=$AA_A__A_AA . " 23:59:59";
            unset($VcjtIHS);
            $VcjtIHS=strtotime($VcjvPHR);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_A___AAA=$VcjtIHR;
            $VcjzAvPvPvPHR=array();
            $VcjzAvPvPvPHR[]=$AA_A___AA_;
            $VcjzAvPvPvPHR[]=$AA_A___AAA;
            $VcjzAvPvPHS=array();
            $VcjzAvPvPHS[]='between';
            $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
            $VcjzAvPHT=array();
            $VcjzAvPHT['user_id']=$AA_A__A_A_['user_id'];
            $VcjzAvPHT['item_type']=26;
            $VcjzAvPHT['item_id']=$AA_A__A_A_['id'];
            $VcjzAvPHT['createtime']=$VcjzAvPvPHS;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_money_log")->where($VcjzAvPHT)->find();
            $AA_A__A___=$VcjtIHR;
            $VcjU=empty($AA_A__A___);
            if ($VcjU) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_A__A_A_['id'];
                $AA_A____AA['id']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AA_A__A_A_['user_id'];
                $AA_A____AA['user_id']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AA_A__A_A_['type'];
                $AA_A____AA['type']=$VcjtIHR;
                $VcjHR=$AA_A__A_A_['type']==1;
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=User::setUserMoney($AA_A__A_A_['user_id'],$AA_A__AA__,1,26,$AA_A___A__,$AA_A____AA,$AA_A___A_A);
                    $AA_A__A__A=$VcjtIHR;
                    goto L92561;
                }
                unset($VcjtIHR);
                $VcjtIHR=User::setUserMoney($AA_A__A_A_['user_id'],$AA_A__AA__,2,26,$AA_A___A__,$AA_A____AA,$AA_A___A_A);
                $AA_A__A__A=$VcjtIHR;
                L92561:
                self::addReleaseLog($AA_A__A_A_['user_id'],$AA_A__AA__,$AA_A__A_A_['type'],0,26,$AA_A__A_A_['id'],1);
                $VcjHR=$AA_A__AA__>0;
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$AA__AAAA_A['release_method']!=3;
                    $VcjHT=(bool)$VcjHS;
                }
                if(!($VcjHT))goto L93292;
                unset($VcjtIHR);
                $VcjtIHR=$AA_A__A_AA;
                $AA_A__A_A_['sdate']=$VcjtIHR;
                self::zhituiAccelerate($AA_A__A_A_,$AA_A__AA__);
                self::jiandanAccelerate($AA_A__A_A_,$AA_A__AA__);
                self::pingjiAccelerate($AA_A__A_A_,$AA_A__AA__);
            }
            L93292:
            if ($AA_A__A__A) {
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_A__A_A_['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($AA_A____AA);
                goto L93763;
            }
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_A__A_A_['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['sdate']=$AA_A__A_AA;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
        } else {
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_A__A_A_['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['sdate']=$AA_A__A_AA;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
        }
        L93763:
        return;
}public static function isTodayComplete($AA_A__AAA_)
{
        $__xend_args=array($AA_A__AAA_)+func_get_args();
        $AA_A__AAA_=$__xend_args[0];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA_A__AA_A=$VcjtIHR;
        $VcjHR=$AA_A__AA_A['sign_release']==0;
        if ($VcjHR) {
            return true;
        }
        $VcjHR=$AA_A__AA_A['sign_release']==1;
        $VcjHS=(bool)$VcjHR;
        if ($VcjHS) {
            $VcjHS=(bool)Signin::isTodaySign($AA_A__AAA_);
        }
        if ($VcjHS) {
            return true;
        }
        $VcjHR=$AA_A__AA_A['sign_release']==2;
        $VcjHS=(bool)$VcjHR;
        if ($VcjHS) {
            $VcjHS=(bool)User::isTodayShare($AA_A__AAA_);
        }
        if ($VcjHS) {
            return true;
        }
        return false;
}public static function zhituiJiasuAccelerate($AA_A_AAAAA,$AA_AA_____,$AA_AA____A)
{
        $__xend_args=array($AA_A_AAAAA,$AA_AA_____,$AA_AA____A)+func_get_args();
        $AA_A_AAAAA=$__xend_args[0];
        $AA_AA_____=$__xend_args[1];
        $AA_AA____A=$__xend_args[2];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA_A__AAAA=$VcjtIHR;
        $VcjHR=$AA_A__AAAA['status']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AA_A__AAAA['is_accelerate']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启功能');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_A__AAAA['accelerate_rule'];
        $AA_A_A____=$VcjtIHR;
        $VcjU=empty($AA_A_A____);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_A_A____['zhitui_jiasu_reward'];
        $AA_A_A___A=$VcjtIHR;
        $VcjU=empty($AA_A_A___A);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AA_AA____A['user_id']);
        $AA_A_A__A_=$VcjtIHR;
        $VcjU=empty($AA_A_A__A_);
        if ($VcjU) {
            return __json(0,'用户信息错误');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AA_A_A__A_['sup_uid']);
        $AA_A_A__AA=$VcjtIHR;
        $VcjU=empty($AA_A_A__AA);
        if ($VcjU) {
            return __json(0,'推荐人用户信息错误');
        }
        $VcjHR=$AA_A_A__AA['is_distributor']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AA_A_A__AA['distributor_status']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR['uniacid']=UNIACID;
        $VcjzAvPHR['user_id']=$AA_A_A__AA['id'];
        $VcjzAvPHR['type']=$AA_AA_____;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
        $AA_A_A_A__=$VcjtIHR;
        $VcjU=empty($AA_A_A_A__);
        if ($VcjU) {
            return __json(0,'推荐人用户还不是返还用户');
        }
        $VcjHR=$AA_A_A_A__['surplus']<=0;
        if ($VcjHR) {
            return __json(0,'推荐人用户没有剩余待返还');
        }
        $VcjHR=$AA_A_AAAAA==8;
        if (!($VcjHR)) {
            unset($VcjtIHR);
            $VcjtIHR=$AA_AA____A['baoming_fee'];
            $AA_A_A_A_A=$VcjtIHR;
            $VcjHR=$AA_A_A____['buy_sup_goods']==1;
            if(!($VcjHR))goto L101111;
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=UNIACID;
            $VcjzAvPHR['user_id']=$AA_A_A__AA['id'];
            $VcjzAvPHR['activity_id']=$AA_AA____A['activity_id'];
            $VcjzAvPHR['is_pay']=1;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_activity_baoming")->where($VcjzAvPHR)->order("id asc")->find();
            $AA_A_A_AA_=$VcjtIHR;
            $VcjU=empty($AA_A_A_AA_);
            if(!($VcjU))goto L101111;
            return __json(0,'不是推荐活动');
        } else {
            unset($VcjtIHR);
            $VcjtIHR=$AA_AA____A['price'];
            $AA_A_A_A_A=$VcjtIHR;
            $VcjHR=$AA_A_A____['buy_sup_goods']==1;
            if(!($VcjHR))goto L101111;
            $VcjzAvPHR=array();
            $VcjzAvPHR['o.uniacid']=UNIACID;
            $VcjzAvPHR['o.is_pay']=1;
            $VcjzAvPHR['o.user_id']=$AA_A_A__AA['id'];
            $VcjzAvPHR['og.goods_id']=$AA_AA____A['goods_id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($VcjzAvPHR)->order("og.id asc")->field("og.id,og.goods_id")->find();
            $AA_A_A_AA_=$VcjtIHR;
            $VcjU=empty($AA_A_A_AA_);
            if(!($VcjU))goto L101111;
            return __json(0,'不是推荐商品');
        }
        L101111:
        $VcjvPvPHR="level" . $AA_A_A__AA['level'];
        $VcjHS=round($AA_A_A___A[$VcjvPvPHR]['reward_rate'],2)/100;
        unset($VcjtIHT);
        $VcjtIHT=$VcjHS;
        $AA_A_A_AAA=$VcjtIHT;
        $VcjvPHR=$AA_A_A_AAA*$AA_A_A_A_A;
        unset($VcjtIHS);
        $VcjtIHS=round($VcjvPHR,2);
        $AA_A_AA___=$VcjtIHS;
        $VcjHR=$AA_A_AA___<=0;
        if ($VcjHR) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_A_A_A__['type'];
        $AA_AA_____=$VcjtIHR;
        $VcjHR=$AA_A_A_A__['mode']==1;
        if (!($VcjHR)) {
            unset($VcjtIHR);
            $VcjtIHR=1;
            $AA_A_AA__A=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=0;
            $AA_A_AA__A=$VcjtIHR;
        }
        unset($VcjtIHR);
        $VcjtIHR=0;
        $AA_A_AA__A=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date('Y-m-d 00:00:00'));
        $AA_A_AA_A_=$VcjtIHR;
        unset($VcjtIHR);
        $VcjtIHR=strtotime(date('Y-m-d 23:59:59'));
        $AA_A_AA_AA=$VcjtIHR;
        $VcjzAvPHR=array();
        $VcjzAvPHR['uniacid']=UNIACID;
        $VcjzAvPHR['user_id']=$AA_A_A_A__['user_id'];
        $VcjzAvPHR['type']=$AA_AA_____;
        $VcjzAvPHR['itype']=$AA_A_AA__A;
        $VcjzAvPHR['mtype']=56;
        $VcjzAvPHR['pid']=$AA_AA____A['id'];
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHR)->find();
        $AA_A_AAA__=$VcjtIHR;
        $VcjHR=!empty($AA_A_AAA__);
        if ($VcjHR) {
            return __json(0,'直推加速奖励已发放');
        }
        $VcjHR=!self::isTodayComplete($AA_A_A_A__['user_id']);
        if ($VcjHR) {
            self::addReleaseLog($AA_A_A_A__['user_id'],$AA_A_AA___,$AA_AA_____,$AA_A_AA__A,56,$AA_AA____A['id'],0);
        } else {
            self::addReleaseLog($AA_A_A_A__['user_id'],$AA_A_AA___,$AA_AA_____,$AA_A_AA__A,56,$AA_AA____A['id'],1);
            $VcjHR=$AA_A_AA___>$AA_A_A_A__['surplus'];
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_A_A_A__['surplus'];
                $AA_A_AA___=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=0;
                $AA_A_AAA_A=$VcjtIHR;
                goto L104577;
            }
            $VcjHR=$AA_A_A_A__['surplus']-$AA_A_AA___;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_A_AAA_A=$VcjtIHR;
            L104577:
            unset($VcjtIHR);
            $VcjtIHR=$AA_A_A__A_['mobile'];
            $AA_AA____A['mobile']=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA_A_AAA_A;
            $AA_AA____A['surplus']=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_A_A_A__['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['surplus']=$AA_A_AAA_A;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
            unset($VcjtIHR);
            $VcjtIHR=$AA_A__AAAA['texts']['cumulative_fanhuan'];
            $AA_A_AAAA_=$VcjtIHR;
            if (empty($AA_A_AAAA_)) {
                unset($VcjtIHR);
                $VcjtIHR="返还";
                $AA_A_AAAA_=$VcjtIHR;
            }
            $VcjvPHR="直推加速（" . $AA_A_AAAA_;
            $VcjvPHS=$VcjvPHR . "）";
            User::setUserMoney($AA_A_A__AA['id'],$AA_A_AA___,$AA_AA_____,56,$VcjvPHS,$AA_AA____A);
        }
        return __json(1,'操作成功');
}public static function zhituiAccelerate($AA_AAA___A,$AA_AAA__A_)
{
        $__xend_args=array($AA_AAA___A,$AA_AAA__A_)+func_get_args();
        $AA_AAA___A=$__xend_args[0];
        $AA_AAA__A_=$__xend_args[1];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA_AA___A_=$VcjtIHR;
        $VcjHR=$AA_AA___A_['status']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AA_AA___A_['is_accelerate']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启功能');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_AA___A_['accelerate_rule'];
        $AA_AA___AA=$VcjtIHR;
        $VcjU=empty($AA_AA___AA);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_AA___AA['zhitui_reward'];
        $AA_AA__A__=$VcjtIHR;
        $VcjU=empty($AA_AA__A__);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AA_AAA___A['user_id']);
        $AA_AA__A_A=$VcjtIHR;
        $VcjU=empty($AA_AA__A_A);
        if ($VcjU) {
            return __json(0,'用户信息错误');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AA_AA__A_A['sup_uid']);
        $AA_AA__AA_=$VcjtIHR;
        $VcjU=empty($AA_AA__AA_);
        if ($VcjU) {
            return __json(0,'推荐人用户信息错误');
        }
        $VcjHR=$AA_AA__AA_['is_distributor']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AA_AA__AA_['distributor_status']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'推荐人用户还不是分销商');
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR['uniacid']=UNIACID;
        $VcjzAvPHR['user_id']=$AA_AA__AA_['id'];
        $VcjzAvPHR['type']=$AA_AAA___A['type'];
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
        $AA_AA__AAA=$VcjtIHR;
        $VcjU=empty($AA_AA__AAA);
        if ($VcjU) {
            return __json(0,'推荐人用户还不是返还用户');
        }
        $VcjHR=$AA_AA__AAA['surplus']<=0;
        if ($VcjHR) {
            return __json(0,'推荐人用户没有剩余待返还');
        }
        $VcjvPvPHR="level" . $AA_AA__AA_['level'];
        $VcjHS=round($AA_AA__A__[$VcjvPvPHR]['reward_rate'],2)/100;
        unset($VcjtIHT);
        $VcjtIHT=$VcjHS;
        $AA_AA_A___=$VcjtIHT;
        $VcjvPHR=$AA_AA_A___*$AA_AAA__A_;
        unset($VcjtIHS);
        $VcjtIHS=round($VcjvPHR,2);
        $AA_AA_A__A=$VcjtIHS;
        $VcjHR=$AA_AA_A__A<=0;
        if ($VcjHR) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_AA__AAA['type'];
        $AA_AA_A_A_=$VcjtIHR;
        $VcjHR=$AA_AA__AAA['mode']==1;
        if (!($VcjHR)) {
            unset($VcjtIHR);
            $VcjtIHR=1;
            $AA_AA_A_AA=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=0;
            $AA_AA_A_AA=$VcjtIHR;
        }
        $VcjvPHR=$AA_AAA___A['sdate'] . " 00:00:00";
        unset($VcjtIHS);
        $VcjtIHS=strtotime($VcjvPHR);
        $AA_AA_AA__=$VcjtIHS;
        $VcjvPHR=$AA_AAA___A['sdate'] . " 23:59:59";
        unset($VcjtIHS);
        $VcjtIHS=strtotime($VcjvPHR);
        $AA_AA_AA_A=$VcjtIHS;
        $VcjzAvPvPvPHR=array();
        $VcjzAvPvPvPHR[]=$AA_AA_AA__;
        $VcjzAvPvPvPHR[]=$AA_AA_AA_A;
        $VcjzAvPvPHS=array();
        $VcjzAvPvPHS[]='between';
        $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
        $VcjzAvPHT=array();
        $VcjzAvPHT['uniacid']=UNIACID;
        $VcjzAvPHT['user_id']=$AA_AA__AAA['user_id'];
        $VcjzAvPHT['type']=$AA_AA_A_A_;
        $VcjzAvPHT['itype']=$AA_AA_A_AA;
        $VcjzAvPHT['mtype']=52;
        $VcjzAvPHT['pid']=$AA_AAA___A['id'];
        $VcjzAvPHT['createtime']=$VcjzAvPvPHS;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHT)->find();
        $AA_AA_AAA_=$VcjtIHR;
        $VcjHR=!empty($AA_AA_AAA_);
        if ($VcjHR) {
            return __json(0,'直推加速奖励已发放');
        }
        $VcjHR=!self::isTodayComplete($AA_AA__AAA['user_id']);
        if (!($VcjHR)) {
            self::addReleaseLog($AA_AA__AAA['user_id'],$AA_AA_A__A,$AA_AA_A_A_,$AA_AA_A_AA,52,$AA_AAA___A['id'],0);
        } else {
            self::addReleaseLog($AA_AA__AAA['user_id'],$AA_AA_A__A,$AA_AA_A_A_,$AA_AA_A_AA,52,$AA_AAA___A['id'],1);
            $VcjHR=$AA_AA__AAA['mode']==1;
            if ($VcjHR) {
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_AA__AAA['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("surplus",$AA_AA_A__A);
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_AA__AAA['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("total",$AA_AA_A__A);
                self::addLog($AA_AA_A_A_,3,$AA_AA__AAA['user_id'],$AA_AA_A__A,$AA_AAA___A['id']);
                goto L114546;
            }
            $VcjHR=$AA_AA_A__A>$AA_AA__AAA['surplus'];
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_AA__AAA['surplus'];
                $AA_AA_A__A=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=0;
                $AA_AA_AAAA=$VcjtIHR;
                goto L113418;
            }
            $VcjHR=$AA_AA__AAA['surplus']-$AA_AA_A__A;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_AA_AAAA=$VcjtIHR;
            L113418:
            unset($VcjtIHR);
            $VcjtIHR=$AA_AA__A_A['mobile'];
            $AA_AAA___A['mobile']=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA_AA_AAAA;
            $AA_AAA___A['surplus']=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_AA__AAA['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['surplus']=$AA_AA_AAAA;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
            unset($VcjtIHR);
            $VcjtIHR=$AA_AA___A_['texts']['cumulative_fanhuan'];
            $AA_AAA____=$VcjtIHR;
            if (empty($AA_AAA____)) {
                unset($VcjtIHR);
                $VcjtIHR="返还";
                $AA_AAA____=$VcjtIHR;
            }
            $VcjvPHR="直推加速（" . $AA_AAA____;
            $VcjvPHS=$VcjvPHR . "）";
            User::setUserMoney($AA_AA__AA_['id'],$AA_AA_A__A,$AA_AA_A_A_,52,$VcjvPHS,$AA_AAA___A);
        }
        L114546:
        return __json(1,'操作成功');
}public static function jiandanAccelerate($AAA_____A_,$AAA_____AA,$AAA____A__=[],$AAA____A_A=[],$AAA____AA_=[],$AAA____AAA=0)
{
        $__xend_args=array($AAA_____A_,$AAA_____AA,$AAA____A__,$AAA____A_A,$AAA____AA_,$AAA____AAA)+func_get_args();
        $AAA_____A_=$__xend_args[0];
        $AAA_____AA=$__xend_args[1];
        $AAA____A__=$__xend_args[2];
        $AAA____A_A=$__xend_args[3];
        $AAA____AA_=$__xend_args[4];
        $AAA____AAA=$__xend_args[5];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AA_AAA__AA=$VcjtIHR;
        $VcjHR=$AA_AAA__AA['status']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AA_AAA__AA['is_accelerate']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启功能');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_AAA__AA['accelerate_rule'];
        $AA_AAA_A__=$VcjtIHR;
        $VcjU=empty($AA_AAA_A__);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AA_AAA_A__['jiandan_reward'];
        $AA_AAA_A_A=$VcjtIHR;
        $VcjU=empty($AA_AAA_A_A);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        $VcjU=empty($AAA____A__);
        if ($VcjU) {
            unset($VcjtIHR);
            $VcjtIHR=User::getInfo($AAA_____A_['user_id']);
            $AA_AAA_AA_=$VcjtIHR;
            $VcjU=empty($AA_AAA_AA_);
            if ($VcjU) {
                return __json(0,'用户信息错误');
            }
            unset($VcjtIHR);
            $VcjtIHR=$AA_AAA_AA_['id'];
            $AAA____A_A[]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=User::getInfo($AA_AAA_AA_['sup_uid']);
            $AAA____A__=$VcjtIHR;
            $VcjU=empty($AAA____A__);
            if(!($VcjU))goto L117493;
            return __json(0,'推荐人用户信息错误');
        } else {
            unset($VcjtIHR);
            $VcjtIHR=User::getInfo($AAA____A__['sup_uid']);
            $AAA____A__=$VcjtIHR;
        }
        L117493:
        $VcjU=in_array($AAA____A__['id'],$AAA____A_A);
        if ($VcjU) {
            return __json(0,'出现死循环');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AAA____A__['id'];
        $AAA____A_A[]=$VcjtIHR;
        $VcjHR=$AAA____A__['is_distributor']==1;
        $VcjHT=(bool)$VcjHR;
        if ($VcjHT) {
            $VcjHS=$AAA____A__['distributor_status']==1;
            $VcjHT=(bool)$VcjHS;
        }
        $VcjHV=(bool)$VcjHT;
        if ($VcjHV) {
            $VcjHU=!in_array($AAA____A__['level'],$AAA____AA_);
            $VcjHV=(bool)$VcjHU;
        }
        if ($VcjHV) {
            $VcjzAvPHR=array();
            $VcjzAvPHR['uniacid']=UNIACID;
            $VcjzAvPHR['user_id']=$AAA____A__['id'];
            $VcjzAvPHR['type']=$AAA_____A_['type'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
            $AA_AAA_AAA=$VcjtIHR;
            $VcjHR=!empty($AA_AAA_AAA);
            if(!($VcjHR))goto L124612;
            unset($VcjtIHR);
            $VcjtIHR=$AAA____A__['level'];
            $AAA____AA_[]=$VcjtIHR;
            $VcjvPvPHR="level" . $AAA____A__['level'];
            unset($VcjtIHS);
            $VcjtIHS=round($AA_AAA_A_A[$VcjvPvPHR]['reward_rate'],2);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_AAAA___=$VcjtIHR;
            $VcjHR=$AA_AAA_A__['jiandan_jicha']==1;
            if ($VcjHR) {
                $VcjHR=$AAA____AAA>=$AA_AAAA___;
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=0;
                    $AA_AAAA__A=$VcjtIHR;
                    goto L119754;
                }
                $VcjHR=$AA_AAAA___-$AAA____AAA;
                $VcjHS=$VcjHR/100;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $AA_AAAA__A=$VcjtIHR;
                goto L119754;
            }
            unset($VcjtIHR);
            $VcjtIHR=$AA_AAAA___;
            $AA_AAAA__A=$VcjtIHR;
            L119754:
            $VcjvPHR=$AA_AAAA__A*$AAA_____AA;
            unset($VcjtIHS);
            $VcjtIHS=round($VcjvPHR,2);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_AAAA_A_=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AA_AAA_AAA['type'];
            $AA_AAAA_AA=$VcjtIHR;
            $VcjHR=$AA_AAA_AAA['mode']==1;
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=1;
                $AA_AAAAA__=$VcjtIHR;
                goto L120258;
            }
            unset($VcjtIHR);
            $VcjtIHR=0;
            $AA_AAAAA__=$VcjtIHR;
            L120258:
            $VcjHR=$AA_AAA_AAA['mode']==1;
            $VcjHV=(bool)$VcjHR;
            if (!$VcjHV) {
                $VcjHS=$AA_AAA_AAA['mode']!=1;
                $VcjHU=(bool)$VcjHS;
                if (!$VcjHU) {
                    $VcjHT=$AA_AAA_AAA['surplus']>0;
                    $VcjHU=(bool)$VcjHT;
                }
                $VcjHV=(bool)$VcjHU;
            }
            if ($VcjHV) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_AAAA___;
                $AAA____AAA=$VcjtIHR;
            }
            $VcjvPHR=$AAA_____A_['sdate'] . " 00:00:00";
            unset($VcjtIHS);
            $VcjtIHS=strtotime($VcjvPHR);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_AAAAA_A=$VcjtIHR;
            $VcjvPHR=$AAA_____A_['sdate'] . " 23:59:59";
            unset($VcjtIHS);
            $VcjtIHS=strtotime($VcjvPHR);
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AA_AAAAAA_=$VcjtIHR;
            $VcjzAvPvPvPHR=array();
            $VcjzAvPvPvPHR[]=$AA_AAAAA_A;
            $VcjzAvPvPvPHR[]=$AA_AAAAAA_;
            $VcjzAvPvPHS=array();
            $VcjzAvPvPHS[]='between';
            $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
            $VcjzAvPHT=array();
            $VcjzAvPHT['uniacid']=UNIACID;
            $VcjzAvPHT['user_id']=$AA_AAA_AAA['user_id'];
            $VcjzAvPHT['type']=$AA_AAAA_AA;
            $VcjzAvPHT['itype']=$AA_AAAAA__;
            $VcjzAvPHT['mtype']=53;
            $VcjzAvPHT['pid']=$AAA_____A_['id'];
            $VcjzAvPHT['createtime']=$VcjzAvPvPHS;
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHT)->find();
            $AA_AAAAAAA=$VcjtIHR;
            $VcjU=empty($AA_AAAAAAA);
            if(!($VcjU))goto L124612;
            $VcjHR=!self::isTodayComplete($AA_AAA_AAA['user_id']);
            if ($VcjHR) {
                self::addReleaseLog($AA_AAA_AAA['user_id'],$AA_AAAA_A_,$AA_AAAA_AA,$AA_AAAAA__,53,$AAA_____A_['id'],0);
                goto L124612;
            }
            $VcjHR=$AA_AAA_AAA['mode']==1;
            if ($VcjHR) {
                self::addReleaseLog($AA_AAA_AAA['user_id'],$AA_AAAA_A_,$AA_AAAA_AA,$AA_AAAAA__,53,$AAA_____A_['id'],1);
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_AAA_AAA['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("surplus",$AA_AAAA_A_);
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AA_AAA_AAA['id'];
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("total",$AA_AAAA_A_);
                self::addLog($AA_AAAA_AA,3,$AA_AAA_AAA['user_id'],$AA_AAAA_A_,$AAA_____A_['id']);
                goto L124612;
            }
            $VcjHR=$AA_AAA_AAA['surplus']>0;
            if(!($VcjHR))goto L124612;
            self::addReleaseLog($AA_AAA_AAA['user_id'],$AA_AAAA_A_,$AA_AAAA_AA,$AA_AAAAA__,53,$AAA_____A_['id'],1);
            $VcjHR=$AA_AAAA_A_>$AA_AAA_AAA['surplus'];
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=$AA_AAA_AAA['surplus'];
                $AA_AAAA_A_=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=0;
                $AAA_______=$VcjtIHR;
                goto L123596;
            }
            $VcjHR=$AA_AAA_AAA['surplus']-$AA_AAAA_A_;
            unset($VcjtIHS);
            $VcjtIHS=$VcjHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjtIHS;
            $AAA_______=$VcjtIHR;
            L123596:
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_AAA_AAA['id'];
            unset($VcjtIHR);
            $VcjtIHR=Db::name("bbfx_user")->where($VcjzAvPHR)->value("mobile");
            $AA_AAA_AAA['mobile']=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AAA_______;
            $AA_AAA_AAA['surplus']=$VcjtIHR;
            $VcjzAvPHR=array();
            $VcjzAvPHR['id']=$AA_AAA_AAA['id'];
            $VcjzAvPHS=array();
            $VcjzAvPHS['surplus']=$AAA_______;
            Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
            unset($VcjtIHR);
            $VcjtIHR=$AA_AAA__AA['texts']['cumulative_fanhuan'];
            $AAA______A=$VcjtIHR;
            $VcjU=empty($AAA______A);
            if ($VcjU) {
                unset($VcjtIHR);
                $VcjtIHR="返还";
                $AAA______A=$VcjtIHR;
            }
            $VcjvPHR="见单加速（" . $AAA______A;
            $VcjvPHS=$VcjvPHR . "）";
            User::setUserMoney($AAA____A__['id'],$AA_AAAA_A_,$AA_AAAA_AA,53,$VcjvPHS,$AA_AAA_AAA);
        }
        L124612:
        $VcjHR=!empty($AAA____A__['sup_uid']);
        if ($VcjHR) {
            $VcjGiWg=self::jiandanAccelerate($AAA_____A_,$AAA_____AA,$AAA____A__,$AAA____A_A,$AAA____AA_,$AAA____AAA);
            return $VcjGiWg;
        }
        return __json(1,'操作成功');
}public static function pingjiAccelerate($AAA__AA__A,$AAA__AA_A_)
{
        $__xend_args=array($AAA__AA__A,$AAA__AA_A_)+func_get_args();
        $AAA__AA__A=$__xend_args[0];
        $AAA__AA_A_=$__xend_args[1];
        unset($VcjtIHR);
        $VcjtIHR=self::getSet();
        $AAA___A___=$VcjtIHR;
        $VcjHR=$AAA___A___['status']!=1;
        $VcjHT=(bool)$VcjHR;
        $VcjHU=!$VcjHT;
        if ($VcjHU) {
            $VcjHS=$AAA___A___['is_accelerate']!=1;
            $VcjHT=(bool)$VcjHS;
        }
        if ($VcjHT) {
            return __json(0,'未开启功能');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AAA___A___['accelerate_rule'];
        $AAA___A__A=$VcjtIHR;
        $VcjU=empty($AAA___A__A);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=$AAA___A__A['pingji_reward'];
        $AAA___A_A_=$VcjtIHR;
        $VcjU=empty($AAA___A_A_);
        if ($VcjU) {
            return __json(0,'未配置直推加速奖励');
        }
        unset($VcjtIHR);
        $VcjtIHR=User::getInfo($AAA__AA__A['user_id']);
        $AAA___A_AA=$VcjtIHR;
        $VcjU=empty($AAA___A_AA);
        if ($VcjU) {
            return __json(0,'用户信息错误');
        }
        $VcjvPHR=$AAA__AA__A['sdate'] . " 00:00:00";
        unset($VcjtIHS);
        $VcjtIHS=strtotime($VcjvPHR);
        $AAA___AA__=$VcjtIHS;
        $VcjvPHR=$AAA__AA__A['sdate'] . " 23:59:59";
        unset($VcjtIHS);
        $VcjtIHS=strtotime($VcjvPHR);
        $AAA___AA_A=$VcjtIHS;
        $VcjzAvPvPvPHR=array();
        $VcjzAvPvPvPHR[]=52;
        $VcjzAvPvPvPHR[]=53;
        $VcjzAvPvPHS=array();
        $VcjzAvPvPHS[]='in';
        $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
        $VcjzAvPvPvPHT=array();
        $VcjzAvPvPvPHT[]=$AAA___AA__;
        $VcjzAvPvPvPHT[]=$AAA___AA_A;
        $VcjzAvPvPHU=array();
        $VcjzAvPvPHU[]='between';
        $VcjzAvPvPHU[]=$VcjzAvPvPvPHT;
        $VcjzAvPHV=array();
        $VcjzAvPHV['uniacid']=UNIACID;
        $VcjzAvPHV['type']=$AAA__AA__A['type'];
        $VcjzAvPHV['mtype']=$VcjzAvPvPHS;
        $VcjzAvPHV['pid']=$AAA__AA__A['id'];
        $VcjzAvPHV['createtime']=$VcjzAvPvPHU;
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHV)->field("id,user_id")->group("user_id")->select();
        $AAA___AAA_=$VcjtIHR;
        $VcjU=empty($AAA___AAA_);
        if ($VcjU) {
            return __json(0,'没有加速释放数据');
        }
        unset($VcjEc1);
        $VcjEc1=array();
        foreach($AAA___AAA_ as $AAA___AAAA=>$AAA__A____){$VcjEc1[$AAA___AAAA]=$AAA__A____;};
        $Vcj1i=0;
        L128622:
        $VcjHR=$Vcj1i<count($VcjEc1);
        if ($VcjHR) {
            unset($VcjtIHR);
            $VcjtIHR=array_keys($VcjEc1);
            $AAA___AAAA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$AAA___AAAA[$Vcj1i];
            $AAA___AAAA=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$VcjEc1[$AAA___AAAA];
            $AAA__A____=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=User::getInfo($AAA__A____['user_id']);
            $AAA___A_AA=$VcjtIHR;
            $VcjHR=!empty($AAA___A_AA);
            if ($VcjHR) {
                unset($VcjtIHR);
                $VcjtIHR=User::getInfo($AAA___A_AA['sup_uid']);
                $AAA__A___A=$VcjtIHR;
                $VcjHR=!empty($AAA__A___A);
                $VcjHT=(bool)$VcjHR;
                if ($VcjHT) {
                    $VcjHS=$AAA___A_AA['level']==$AAA__A___A['level'];
                    $VcjHT=(bool)$VcjHS;
                }
                $VcjHV=(bool)$VcjHT;
                if ($VcjHV) {
                    $VcjHU=$AAA__A___A['is_distributor']==1;
                    $VcjHV=(bool)$VcjHU;
                }
                $VcjHX=(bool)$VcjHV;
                if ($VcjHX) {
                    $VcjHW=$AAA__A___A['distributor_status']==1;
                    $VcjHX=(bool)$VcjHW;
                }
                $VcjHZ=(bool)$VcjHX;
                if ($VcjHZ) {
                    $VcjHY=$AAA___A_AA['is_distributor']==1;
                    $VcjHZ=(bool)$VcjHY;
                }
                $VcjI1=(bool)$VcjHZ;
                if ($VcjI1) {
                    $VcjI0=$AAA___A_AA['distributor_status']==1;
                    $VcjI1=(bool)$VcjI0;
                }
                if(!($VcjI1))goto L138208;
                $VcjzAvPHR=array();
                $VcjzAvPHR['uniacid']=UNIACID;
                $VcjzAvPHR['user_id']=$AAA__A___A['id'];
                $VcjzAvPHR['type']=$AAA__AA__A['type'];
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->find();
                $AAA__A__A_=$VcjtIHR;
                $VcjHR=!empty($AAA__A__A_);
                if(!($VcjHR))goto L138208;
                $VcjzAvPvPvPHR=array();
                $VcjzAvPvPvPHR[]=52;
                $VcjzAvPvPvPHR[]=53;
                $VcjzAvPvPHS=array();
                $VcjzAvPvPHS[]='in';
                $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
                $VcjzAvPvPvPHT=array();
                $VcjzAvPvPvPHT[]=$AAA___AA__;
                $VcjzAvPvPvPHT[]=$AAA___AA_A;
                $VcjzAvPvPHU=array();
                $VcjzAvPvPHU[]='between';
                $VcjzAvPvPHU[]=$VcjzAvPvPvPHT;
                $VcjzAvPHV=array();
                $VcjzAvPHV['uniacid']=UNIACID;
                $VcjzAvPHV['user_id']=$AAA__A____['user_id'];
                $VcjzAvPHV['type']=$AAA__AA__A['type'];
                $VcjzAvPHV['mtype']=$VcjzAvPvPHS;
                $VcjzAvPHV['pid']=$AAA__AA__A['id'];
                $VcjzAvPHV['createtime']=$VcjzAvPvPHU;
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHV)->sum("money");
                $AAA__AA_A_=$VcjtIHR;
                $VcjvPvPHR="level" . $AAA__A___A['level'];
                $VcjHS=round($AAA___A_A_[$VcjvPvPHR]['reward_rate'],2)/100;
                unset($VcjtIHT);
                $VcjtIHT=$VcjHS;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHT;
                $AAA__A__AA=$VcjtIHR;
                $VcjvPHR=$AAA__A__AA*$AAA__AA_A_;
                unset($VcjtIHS);
                $VcjtIHS=round($VcjvPHR,2);
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AAA__A_A__=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AAA__A__A_['type'];
                $AAA__A_A_A=$VcjtIHR;
                $VcjHR=$AAA__A__A_['mode']==1;
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=1;
                    $AAA__A_AA_=$VcjtIHR;
                    goto L133872;
                }
                unset($VcjtIHR);
                $VcjtIHR=0;
                $AAA__A_AA_=$VcjtIHR;
                L133872:
                $VcjvPHR=$AAA__AA__A['sdate'] . " 00:00:00";
                unset($VcjtIHS);
                $VcjtIHS=strtotime($VcjvPHR);
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AAA___AA__=$VcjtIHR;
                $VcjvPHR=$AAA__AA__A['sdate'] . " 23:59:59";
                unset($VcjtIHS);
                $VcjtIHS=strtotime($VcjvPHR);
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AAA___AA_A=$VcjtIHR;
                $VcjzAvPvPvPHR=array();
                $VcjzAvPvPvPHR[]=$AAA___AA__;
                $VcjzAvPvPvPHR[]=$AAA___AA_A;
                $VcjzAvPvPHS=array();
                $VcjzAvPvPHS[]='between';
                $VcjzAvPvPHS[]=$VcjzAvPvPvPHR;
                $VcjzAvPHT=array();
                $VcjzAvPHT['uniacid']=UNIACID;
                $VcjzAvPHT['user_id']=$AAA__A__A_['user_id'];
                $VcjzAvPHT['type']=$AAA__A_A_A;
                $VcjzAvPHT['itype']=$AAA__A_AA_;
                $VcjzAvPHT['mtype']=54;
                $VcjzAvPHT['pid']=$AAA__AA__A['id'];
                $VcjzAvPHT['createtime']=$VcjzAvPvPHS;
                unset($VcjtIHR);
                $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->where($VcjzAvPHT)->find();
                $AAA__A____=$VcjtIHR;
                $VcjU=empty($AAA__A____);
                if(!($VcjU))goto L138208;
                $VcjHR=!self::isTodayComplete($AAA__A__A_['user_id']);
                if ($VcjHR) {
                    self::addReleaseLog($AAA__A__A_['user_id'],$AAA__A_A__,$AAA__A_A_A,$AAA__A_AA_,54,$AAA__AA__A['id'],0);
                    goto L138208;
                }
                self::addReleaseLog($AAA__A__A_['user_id'],$AAA__A_A__,$AAA__A_A_A,$AAA__A_AA_,54,$AAA__AA__A['id'],1);
                $VcjHR=$AAA__A__A_['mode']==1;
                if ($VcjHR) {
                    $VcjzAvPHR=array();
                    $VcjzAvPHR['id']=$AAA__A__A_['id'];
                    Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("surplus",$AAA__A_A__);
                    $VcjzAvPHR=array();
                    $VcjzAvPHR['id']=$AAA__A__A_['id'];
                    Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->setInc("total",$AAA__A_A__);
                    self::addLog($AAA__A_A_A,3,$AAA__A__A_['user_id'],$AAA__A_A__,$AAA__AA__A['id']);
                    goto L138208;
                }
                $VcjHR=$AAA__A__A_['surplus']>0;
                if(!($VcjHR))goto L138208;
                $VcjHR=$AAA__A_A__>$AAA__A__A_['surplus'];
                if ($VcjHR) {
                    unset($VcjtIHR);
                    $VcjtIHR=$AAA__A__A_['surplus'];
                    $AAA__A_A__=$VcjtIHR;
                    unset($VcjtIHR);
                    $VcjtIHR=0;
                    $AAA__A_AAA=$VcjtIHR;
                    goto L137151;
                }
                $VcjHR=$AAA__A__A_['surplus']-$AAA__A_A__;
                unset($VcjtIHS);
                $VcjtIHS=$VcjHR;
                unset($VcjtIHR);
                $VcjtIHR=$VcjtIHS;
                $AAA__A_AAA=$VcjtIHR;
                L137151:
                unset($VcjtIHR);
                $VcjtIHR=$AAA__A___A['mobile'];
                $AAA__A__A_['mobile']=$VcjtIHR;
                unset($VcjtIHR);
                $VcjtIHR=$AAA__A_AAA;
                $AAA__A__A_['surplus']=$VcjtIHR;
                $VcjzAvPHR=array();
                $VcjzAvPHR['id']=$AAA__A__A_['id'];
                $VcjzAvPHS=array();
                $VcjzAvPHS['surplus']=$AAA__A_AAA;
                Db::name("bbfx_cumulative_fanhuan_user")->where($VcjzAvPHR)->update($VcjzAvPHS);
                unset($VcjtIHR);
                $VcjtIHR=$AAA___A___['texts']['cumulative_fanhuan'];
                $AAA__AA___=$VcjtIHR;
                $VcjU=empty($AAA__AA___);
                if ($VcjU) {
                    unset($VcjtIHR);
                    $VcjtIHR="返还";
                    $AAA__AA___=$VcjtIHR;
                }
                $VcjvPHR="平级加速（" . $AAA__AA___;
                $VcjvPHS=$VcjvPHR . "）";
                User::setUserMoney($AAA__A___A['id'],$AAA__A_A__,$AAA__A_A_A,54,$VcjvPHS,$AAA__A__A_);
            }
            L138208:
            $Vcj1i=$Vcj1i+1;
            goto L128622;
        }
        return __json(1,'操作成功');
}public static function addReleaseLog($AAA__AAAA_,$AAA__AAAAA,$AAA_A_____,$AAA_A____A,$AAA_A___A_,$AAA_A___AA,$AAA_A__A__=1,$AAA_A__A_A=[])
{
        $__xend_args=array($AAA__AAAA_,$AAA__AAAAA,$AAA_A_____,$AAA_A____A,$AAA_A___A_,$AAA_A___AA,$AAA_A__A__,$AAA_A__A_A)+func_get_args();
        $AAA__AAAA_=$__xend_args[0];
        $AAA__AAAAA=$__xend_args[1];
        $AAA_A_____=$__xend_args[2];
        $AAA_A____A=$__xend_args[3];
        $AAA_A___A_=$__xend_args[4];
        $AAA_A___AA=$__xend_args[5];
        $AAA_A__A__=$__xend_args[6];
        $AAA_A__A_A=$__xend_args[7];
        $VcjzAHR=array();
        $VcjzAHR['uniacid']=UNIACID;
        $VcjzAHR['type']=$AAA_A_____;
        $VcjzAHR['itype']=$AAA_A____A;
        $VcjzAHR['mtype']=$AAA_A___A_;
        $VcjzAHR['user_id']=$AAA__AAAA_;
        $VcjzAHR['pid']=$AAA_A___AA;
        $VcjzAHR['money']=$AAA__AAAAA;
        $VcjzAHR['status']=$AAA_A__A__;
        $VcjzAHR['info']=iserializer($AAA_A__A_A);
        $VcjzAHR['createtime']=time();
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHR;
        $AAA__AA_AA=$VcjtIHR;
        if ($AAA_A__A__==1) {
            unset($VcjtIHR);
            $VcjtIHR=time();
            $AAA__AA_AA['dztime']=$VcjtIHR;
        }
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if ($VcjGiWq) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[1258]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[1258]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[1258]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[1258]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[1258]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[1258]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=1258;
        $GLOBALS["Ox9250"]="VcjTexzx";
        $GLOBALS["Ox9658"]="0xT_____4";
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_release_log")->insertGetId($AAA__AA_AA);
        $AAA__AAA__=$VcjtIHR;
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[1258];
        $GLOBALS["Ox9250"]=$Ox9591[1258];
        $GLOBALS["Ox9658"]=$Ox3350[1258];
        $VcjU=isset($VcjRtxzxx);
        if ($VcjU) {
            return $VcjRtxzx;
        }
        $VcjU=isset($VcjTrxzx);
        if ($VcjU) {
            throw $VcjTrxzx;
        }
        $VcjU=isset($VcjTexzx);
        if ($VcjU) {
            $VcjTexzxx=1;
            throw $VcjTexzx;
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR['id']=$AAA__AAA__;
        return __json(1,'操作成功',$VcjzAvPHR);
}public static function addLog($AAA_A_A__A,$AAA_A_A_A_,$AAA_A_A_AA,$AAA_A_AA__,$AAA_A_AA_A)
{
        $__xend_args=array($AAA_A_A__A,$AAA_A_A_A_,$AAA_A_A_AA,$AAA_A_AA__,$AAA_A_AA_A)+func_get_args();
        $AAA_A_A__A=$__xend_args[0];
        $AAA_A_A_A_=$__xend_args[1];
        $AAA_A_A_AA=$__xend_args[2];
        $AAA_A_AA__=$__xend_args[3];
        $AAA_A_AA_A=$__xend_args[4];
        $VcjzAHR=array();
        $VcjzAHR['uniacid']=UNIACID;
        $VcjzAHR['type']=$AAA_A_A__A;
        $VcjzAHR['itype']=$AAA_A_A_A_;
        $VcjzAHR['user_id']=$AAA_A_A_AA;
        $VcjzAHR['pid']=$AAA_A_AA_A;
        $VcjzAHR['money']=$AAA_A_AA__;
        $VcjzAHR['createtime']=time();
        unset($VcjtIHR);
        $VcjtIHR=$VcjzAHR;
        $AAA_A__AA_=$VcjtIHR;
        $VcjGiWq=isset($GLOBALS["Ox6070"]);
        if (!($VcjGiWq)) {
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox6070"];
            $Ox4215[1276]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9250"];
            $Ox9591[1276]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=$GLOBALS["Ox9658"];
            $Ox3350[1276]=$VcjtIHR;
        } else {
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox4215[1276]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox9591[1276]=$VcjtIHR;
            unset($VcjtIHR);
            $VcjtIHR=null;
            $Ox3350[1276]=$VcjtIHR;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=1276;
        $GLOBALS["Ox9250"]="VcjTex11g";
        $GLOBALS["Ox9658"]="0xT_____5";
        unset($VcjtIHR);
        $VcjtIHR=Db::name("bbfx_cumulative_fanhuan_log")->insertGetId($AAA_A__AA_);
        $AAA_A__AAA=$VcjtIHR;
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[1276];
        $GLOBALS["Ox9250"]=$Ox9591[1276];
        $GLOBALS["Ox9658"]=$Ox3350[1276];
        $VcjU=isset($VcjRtx11gx);
        if ($VcjU) {
            return $VcjRtx11g;
        }
        $VcjU=isset($VcjTrx11g);
        if ($VcjU) {
            throw $VcjTrx11g;
        }
        $VcjU=isset($VcjTex11g);
        if ($VcjU) {
            $VcjTex11gx=1;
            throw $VcjTex11g;
        }
        $VcjzAvPHR=array();
        $VcjzAvPHR['id']=$AAA_A__AAA;
        return __json(1,'操作成功',$VcjzAvPHR);
}
}
