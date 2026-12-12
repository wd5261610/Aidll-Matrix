<?php
// decompiled from Sreturn.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use think\Cache;use app\common\model\bbfxshop\Signin;use app\common\model\bbfxshop\Order;
class Sreturn extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Fd1tII8);
        $Fd1tII8=$_W['base'];
        $A__A___A_=$Fd1tII8;
        if (empty($A__A___A_)) {
            unset($Fd1tII8);
            $Fd1tII8=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A___A_=$Fd1tII8;
        }
        if (!in_array('sreturn',(array)$A__A___A_['pay_plugin'])) {
            $Fd1zAI8=array();
            return $Fd1zAI8;
        }
        unset($Fd1tII8);
        $Fd1tII8=$A__A___A_;
        $A__A___A_['sreturn']['base']=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=$A__A___A_['fenxiao']['texts'];
        $A__A___A_['sreturn']['texts']=$Fd1tII8;
        return ($A__A___A_['sreturn'] ?? null);
}public static function settlement($A__A_A_AA,$A__A_AA__=1)
{
        $__xend_args=array($A__A_A_AA,$A__A_AA__)+func_get_args();
        $A__A_A_AA=$__xend_args[0];
        $A__A_AA__=$__xend_args[1];
        $Fd1BuEt29=array();
        $Fd1BuEt29[]=4;
        $Fd1BuEt29[]=19;
        $Fd1BuEt29[]=9;
        $Fd1BuEt29[]=18;
        $Fd1BuEt29[]=11;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A__A___AA=$Fd1tII8;
        $Fd1I8=$A__A___AA['status']!=1;
        if ($Fd1I8) {
            return __json(0,'未开启累计返还');
        }
        $Fd1I8=$A__A_AA__==8;
        if ($Fd1I8) {
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]='>';
            $Fd1zAvPvPI8[]=0;
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['uniacid']=UNIACID;
            $Fd1zAvPI9['is_pay']=1;
            $Fd1zAvPI9['baoming_fee']=$Fd1zAvPvPI8;
            $Fd1zAvPI9['id']=$A__A_A_AA;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_activity_baoming")->where($Fd1zAvPI9)->find();
            $A__A__A__=$Fd1tII8;
        } else {
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]='>';
            $Fd1zAvPvPI8[]=0;
            $Fd1zAvPvPvPI9=array();
            $Fd1zAvPvPvPI9[]=-1;
            $Fd1zAvPvPvPI9[]=2;
            $Fd1zAvPvPIA=array();
            $Fd1zAvPvPIA[]='in';
            $Fd1zAvPvPIA[]=$Fd1zAvPvPvPI9;
            $Fd1zAvPIB=array();
            $Fd1zAvPIB["id"]=$A__A_A_AA;
            $Fd1zAvPIB['status']=$Fd1zAvPvPI8;
            $Fd1zAvPIB['refund_status']=$Fd1zAvPvPIA;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_order")->where($Fd1zAvPIB)->find();
            $A__A__A__=$Fd1tII8;
        }
        if (empty($A__A__A__)) {
            return __json(0,'订单信息错误');
        }
        $Fd1OiRy35=6870;
        $Fd1I8=$A__A_AA__==8;
        if ($Fd1I8) {
            $Fd1OiRy35=$Fd1BuEt29[4]*$Fd1BuEt29[0];
            goto L3568;
        }
        $Fd1OiRy35=$Fd1BuEt29[4]*$Fd1BuEt29[3];
        L3568:
        $Fd1I8=20*9;
        $Fd1I9=$Fd1I8+18;
        $Fd1IA=$Fd1OiRy35==$Fd1I9;
        if ($Fd1IA) {
            $Fd1I8=$A__A___AA['settlement_status']==2;
            if ($Fd1I8) {
                $Fd1I8=$A__A__A__['status']!=3;
                if(!($Fd1I8))goto L3979;
                return __json(0,'不是订单结算状态');
            }
            L3979:
            $Fd1zAvPI8=array();
            $Fd1zAvPI8["uniacid"]=$A__A__A__['uniacid'];
            $Fd1zAvPI8["order_id"]=$A__A__A__['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_order_goods")->where($Fd1zAvPI8)->select();
            $A__A__A_A=$Fd1tII8;
            if (empty($A__A__A_A)) {
                return __json(0,'订单商品信息错误');
            }
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A__A__AA_=$Fd1tII8;
            $Fd1I8=$A__A__A__['mid']>0;
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A__A__A__['mid'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_merchant")->where($Fd1zAvPI8)->value('commission_rate');
                $A__A__AA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=round($A__A__AA_,2);
                $A__A__AA_=$Fd1tII8;
            }
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($A__A__A_A as $A__A__AAA=>$A__A_A___){$Fd1Ec1[$A__A__AAA]=$A__A_A___;};
            $Fd11i=0;
            L4989:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L7463;
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A__A__AAA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__A__AAA[$Fd11i];
            $A__A__AAA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A__A__AAA];
            $A__A_A___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A__A_A___['goods_info']);
            $A__A_A__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__A_A__A;
            $A__A_A___['goods_info']=$Fd1tII8;
            $Fd1I8=$A__A__A__['mid']>0;
            if ($Fd1I8) {
                $Fd1I8=$A__A__AA_>0;
                if ($Fd1I8) {
                    $Fd1I8=$A__A__AA_/100;
                    $Fd1I9=$A__A_A___['price']*$Fd1I8;
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $A__A_A___['price']=$Fd1tII8;
                    goto L6176;
                }
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A__A_A___['price']=$Fd1tII8;
            }
            L6176:
            unset($Fd1tII8);
            $Fd1tII8=self::setCumulativeFanhuan($A__A_AA__,$A__A__A__,$A__A_A___);
            $A__A_A_A_=$Fd1tII8;
            self::zhituiJiasuAccelerate($A__A_AA__,1,$A__A_A___);
            self::zhituiJiasuAccelerate($A__A_AA__,2,$A__A_A___);
            $Fd11i=$Fd11i+1;
            goto L4989;
        }
        $Fd1I8=7*10;
        $Fd1I9=$Fd1I8-26;
        $Fd1IA=$Fd1OiRy35==$Fd1I9;
        if ($Fd1IA) {
            $Fd1I8=$A__A___AA['settlement_status']==2;
            if ($Fd1I8) {
                $Fd1I8=$A__A__A__['jiesuan_status']!=1;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$A__A__A__['hexiao_status']!=1;
                    $Fd1IA=(bool)$Fd1I9;
                }
                if(!($Fd1IA))goto L7124;
                return __json(0,'不是订单结算状态');
            }
            L7124:
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A__A__A__['info']);
            $A__A__A__['info']=$Fd1tII8;
            self::setCumulativeFanhuan($A__A_AA__,$A__A__A__);
            self::zhituiJiasuAccelerate($A__A_AA__,1,$A__A__A__);
            self::zhituiJiasuAccelerate($A__A_AA__,2,$A__A__A__);
        }
        L7463:
        return __json(1,'操作成功');
}public static function setMoney($A__AA____,$A__AA___A,$A__AA__A_,$A__AA__AA=[])
{
        $__xend_args=array($A__AA____,$A__AA___A,$A__AA__A_,$A__AA__AA)+func_get_args();
        $A__AA____=$__xend_args[0];
        $A__AA___A=$__xend_args[1];
        $A__AA__A_=$__xend_args[2];
        $A__AA__AA=$__xend_args[3];
        unset($Fd1tII8);
        $Fd1tII8=self::getFanhuanUser($A__AA___A,$A__AA____);
        $A__A_AA_A=$Fd1tII8;
        $Fd1U=empty($A__A_AA_A);
        if ($Fd1U) {
            return __json(0,'用户信息错误');
        }
        $Fd1I8=$A__AA__A_==0;
        if ($Fd1I8) {
            return __json(1,'操作成功');
        }
        $Fd1I8=$A__AA__A_<0;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=abs($A__AA__A_);
            $A__A_AAA_=$Fd1tII8;
            $Fd1I8=$A__A_AAA_>$A__A_AA_A['surplus'];
            if(!($Fd1I8))goto L8998;
            return __json(1,'金额不足');
        }
        L8998:
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[94]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[94]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[94]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[94]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[94]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[94]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=94;
        $GLOBALS["Ox9250"]="Fd1Tex2o";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        $Fd1I8=$A__AA__A_>0;
        if (!($Fd1I8)) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A__A_AA_A['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc("surplus",$A__AA__A_);
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A__A_AA_A['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc("total",$A__AA__A_);
        } else {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A__A_AA_A['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setDec("surplus",$A__A_AAA_);
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A__A_AA_A['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setDec("total",$A__A_AAA_);
        }
        self::addReleaseLog($A__A_AA_A['user_id'],$A__AA__A_,$A__AA____,0,0,0,1,$A__AA__AA);
        Db::commit();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[94];
        $GLOBALS["Ox9250"]=$Ox9591[94];
        $GLOBALS["Ox9658"]=$Ox3350[94];
        $Fd1U=isset($Fd1Rtx2ox);
        if ($Fd1U) {
            return $Fd1Rtx2o;
        }
        $Fd1U=isset($Fd1Trx2o);
        if ($Fd1U) {
            throw $Fd1Trx2o;
        }
        $Fd1U=isset($Fd1Tex2o);
        if ($Fd1U) {
            $Fd1Tex2ox=1;
            throw $Fd1Tex2o;
        }
        return __json(1,'操作成功');
}public static function jisuan($A__AAAAA_,$A__AAAAAA,$A_A______)
{
        $__xend_args=array($A__AAAAA_,$A__AAAAAA,$A_A______)+func_get_args();
        $A__AAAAA_=$__xend_args[0];
        $A__AAAAAA=$__xend_args[1];
        $A_A______=$__xend_args[2];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A__AA_A__=$Fd1tII8;
        $Fd1I8=$A__AA_A__['status']!=1;
        if ($Fd1I8) {
            $Fd1zAI8=array();
            $Fd1zAI8['fanhuan_score']=0;
            $Fd1zAI8['fanhuan_balance']=0;
            return $Fd1zAI8;
        }
        $Fd1I8=$A__AAAAA_==8;
        if (!($Fd1I8)) {
            unset($Fd1tII8);
            $Fd1tII8=$A__AAAAAA['baoming_fee'];
            $A__AA_A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A__AAAAAA['plugin']);
            $A__AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__AA_AA_['sreturn']['status'];
            $A__AA_AAA=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=$A__AAAAAA['price'];
            $A__AA_A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A__AAAAAA['sreturn']);
            $A__AAA___=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A__AAAAAA['plugin']);
            $A__AA_AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__AA_AA_['sreturn']['status'];
            $A__AA_AAA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A__AA_AA_['sreturn'];
            $A__AAA___=$Fd1tII8;
        }
        $Fd1I8=$A__AA_AAA!=1;
        if ($Fd1I8) {
            $Fd1zAI8=array();
            $Fd1zAI8['fanhuan_score']=0;
            $Fd1zAI8['fanhuan_balance']=0;
            return $Fd1zAI8;
        }
        unset($Fd1tII8);
        $Fd1tII8=1;
        $A__AAA__A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $A__AAA_A_=$Fd1tII8;
        $Fd1I8=!empty($A_A______);
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$A_A______['is_distributor']==1;
            $Fd1IA=(bool)$Fd1I9;
        }
        $Fd1IC=(bool)$Fd1IA;
        if ($Fd1IC) {
            $Fd1IB=$A_A______['distributor_status']==1;
            $Fd1IC=(bool)$Fd1IB;
        }
        if ($Fd1IC) {
            unset($Fd1tII8);
            $Fd1tII8=$A_A______['level'];
            $A__AAA_A_=$Fd1tII8;
        }
        $Fd1I8=$A__AAAAA_==8;
        if (!($Fd1I8)) {
            $Fd1I8=intval($A__AA_A__['fanhuan_total'])/100;
            $Fd1I9=$Fd1I8*$A__AA_A_A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A__AAA_AA=$Fd1tII8;
            $Fd1I8=intval($A__AA_A__['fanhuan_score_total'])/100;
            $Fd1I9=$Fd1I8*$A__AA_A_A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A__AAAA__=$Fd1tII8;
        } else {
            $Fd1I8=$A__AAA___['sreturn_rule']==1;
            if ($Fd1I8) {
                $Fd1I8=intval($A__AAA___['rule']['money2'])*$A__AAA__A;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A__AAA_AA=$Fd1tII8;
                $Fd1I8=intval($A__AAA___['rule']['money1'])/100;
                $Fd1I9=$Fd1I8*$A__AA_A_A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A__AAAA_A=$Fd1tII8;
                $Fd1I8=$A__AAAA_A>0;
                if(!($Fd1I8))goto L17623;
                unset($Fd1tII8);
                $Fd1tII8=$A__AAAA_A;
                $A__AAA_AA=$Fd1tII8;
                goto L17623;
            }
            $Fd1I8=$A__AAA___['sreturn_rule']==2;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A__AAA_AA=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__AAA_A_;
                $Fd1I9=intval($A__AAA___['rule']['level'][$Fd1vPvPI8]['money2'])*$A__AAA__A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A__AAA_AA=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__AAA_A_;
                $Fd1I9=intval($A__AAA___['rule']['level'][$Fd1vPvPI8]['money1'])/100;
                $Fd1IA=$Fd1I9*$A__AA_A_A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A__AAAA_A=$Fd1tII8;
                $Fd1I8=$A__AAAA_A>0;
                if(!($Fd1I8))goto L17623;
                unset($Fd1tII8);
                $Fd1tII8=$A__AAAA_A;
                $A__AAA_AA=$Fd1tII8;
                goto L17623;
            }
            $Fd1I8=intval($A__AA_A__['fanhuan_total'])/100;
            $Fd1I9=$Fd1I8*$A__AA_A_A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A__AAA_AA=$Fd1tII8;
            L17623:
            $Fd1I8=$A__AAA___['sreturn_rule']==1;
            if ($Fd1I8) {
                $Fd1I8=intval($A__AAA___['score_rule']['money2'])*$A__AAA__A;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A__AAAA__=$Fd1tII8;
                $Fd1I8=intval($A__AAA___['score_rule']['money1'])/100;
                $Fd1I9=$Fd1I8*$A__AA_A_A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A__AAAA_A=$Fd1tII8;
                $Fd1I8=$A__AAAA_A>0;
                if(!($Fd1I8))goto L20274;
                unset($Fd1tII8);
                $Fd1tII8=$A__AAAA_A;
                $A__AAAA__=$Fd1tII8;
                goto L20274;
            }
            $Fd1I8=$A__AAA___['sreturn_rule']==2;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A__AAAA__=$Fd1tII8;
                $Fd1I8=$A_A______['is_distributor']==1;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$A_A______['distributor_status']==1;
                    $Fd1IA=(bool)$Fd1I9;
                }
                if(!($Fd1IA))goto L20274;
                $Fd1vPvPI8='level' . $A__AAA_A_;
                $Fd1I9=intval($A__AAA___['score_rule']['level'][$Fd1vPvPI8]['money2'])*$A__AAA__A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A__AAAA__=$Fd1tII8;
                $Fd1vPvPI8='level' . $A__AAA_A_;
                $Fd1I9=intval($A__AAA___['score_rule']['level'][$Fd1vPvPI8]['money1'])/100;
                $Fd1IA=$Fd1I9*$A__AA_A_A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A__AAAA_A=$Fd1tII8;
                $Fd1I8=$A__AAAA_A>0;
                if(!($Fd1I8))goto L20274;
                unset($Fd1tII8);
                $Fd1tII8=$A__AAAA_A;
                $A__AAAA__=$Fd1tII8;
                goto L20274;
            }
            $Fd1I8=intval($A__AA_A__['fanhuan_score_total'])/100;
            $Fd1I9=$Fd1I8*$A__AA_A_A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A__AAAA__=$Fd1tII8;
        }
        L20274:
        $Fd1zAI8=array();
        $Fd1zAI8['fanhuan_score']=round($A__AAAA__,2);
        $Fd1zAI8['fanhuan_balance']=round($A__AAA_AA,2);
        return $Fd1zAI8;
}public static function setCumulativeFanhuan($A_A_A_AAA,$A_A_AA___,$A_A_AA__A=[])
{
        $__xend_args=array($A_A_A_AAA,$A_A_AA___,$A_A_AA__A)+func_get_args();
        $A_A_A_AAA=$__xend_args[0];
        $A_A_AA___=$__xend_args[1];
        $A_A_AA__A=$__xend_args[2];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_A_____A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=$A_A_AA___['uniacid'];
        $A_A____A_=$Fd1tII8;
        $Fd1I8=$A_A_A_AAA==8;
        if ($Fd1I8) {
            if ($A_A_AA___['is_sreturn']==1) {
                return __json(0,'返还已完成');
            }
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A_A_AA___['info']['plugin']);
            $A_A____AA=$Fd1tII8;
            if (empty($A_A____AA)) {
                return __json(0,'未开启累计返还');
            }
            unset($Fd1tII8);
            $Fd1tII8=$A_A____AA['sreturn']['status'];
            $A_A___A__=$Fd1tII8;
        } else {
            if ($A_A_AA__A['is_sreturn']==1) {
                return __json(0,'返还已完成');
            }
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA__A['goods_info'];
            $A_A___A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A_A___A_A['sreturn']);
            $A_A___AA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=iunserializer($A_A___A_A['plugin']);
            $A_A____AA=$Fd1tII8;
            if (empty($A_A____AA['sreturn'])) {
                $Fd1zAI8=array();
                $Fd1zAI8['status']=$A_A___A_A['is_sreturn'];
                $Fd1zAI8['sreturn_rule']=$A_A___A_A['sreturn_rule'];
                $Fd1zAI8['rule']=$A_A___AA_;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1zAI8;
                $A_A____AA['sreturn']=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=$A_A____AA['sreturn']['status'];
            $A_A___A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A____AA['sreturn'];
            $A_A___AA_=$Fd1tII8;
        }
        $Fd1I8=$A_A___A__!=1;
        $Fd1IA=(bool)$Fd1I8;
        if (!$Fd1IA) {
            $Fd1I9=$A_A_____A['status']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启累计返还');
        }
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($A_A_AA___['user_id']);
        $A_A___AAA=$Fd1tII8;
        if (empty($A_A___AAA)) {
            return __json(0,'用户信息错误');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A_A_____A['rule_content'];
        $A_A__A___=$Fd1tII8;
        $Fd1I8=$A_A_A_AAA==8;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA___['baoming_fee'];
            $A_A__A__A=$Fd1tII8;
            $Fd1I8=$A_A_____A['rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A__A___['rewards'][$Fd1vPvPI8]['fanhuan_total'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__A_A_=$Fd1tII8;
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A__A___['rewards'][$Fd1vPvPI8]['fanhuan_score_total'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__A_AA=$Fd1tII8;
                goto L25222;
            }
            $Fd1I8=intval($A_A_____A['fanhuan_total'])/100;
            $Fd1I9=$Fd1I8*$A_A__A__A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A__A_A_=$Fd1tII8;
            $Fd1I8=intval($A_A_____A['fanhuan_score_total'])/100;
            $Fd1I9=$Fd1I8*$A_A__A__A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A__A_AA=$Fd1tII8;
            L25222:
            unset($Fd1tII8);
            $Fd1tII8=1;
            $A_A__AA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA___['id'];
            $A_A__AA_A=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA__A['price'];
            $A_A__A__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $A_A__AA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA__A['id'];
            $A_A__AA_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AA__A['total'];
            $A_A__AAA_=$Fd1tII8;
            $Fd1I8=$A_A___AA_['sreturn_rule']==1;
            if ($Fd1I8) {
                $Fd1I8=intval($A_A___AA_['rule']['money2'])*$A_A__AAA_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A__A_A_=$Fd1tII8;
                $Fd1I8=intval($A_A___AA_['rule']['money1'])/100;
                $Fd1I9=$Fd1I8*$A_A__A__A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A__AAAA=$Fd1tII8;
                $Fd1I8=$A_A__AAAA>0;
                if(!($Fd1I8))goto L28310;
                unset($Fd1tII8);
                $Fd1tII8=$A_A__AAAA;
                $A_A__A_A_=$Fd1tII8;
                goto L28310;
            }
            $Fd1I8=$A_A___AA_['sreturn_rule']==2;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A_A__A_A_=$Fd1tII8;
                $Fd1I8=$A_A___AAA['is_distributor']==1;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$A_A___AAA['distributor_status']==1;
                    $Fd1IA=(bool)$Fd1I9;
                }
                if(!($Fd1IA))goto L28310;
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A___AA_['rule']['level'][$Fd1vPvPI8]['money2'])*$A_A__AAA_;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A__A_A_=$Fd1tII8;
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A___AA_['rule']['level'][$Fd1vPvPI8]['money1'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__AAAA=$Fd1tII8;
                $Fd1I8=$A_A__AAAA>0;
                if(!($Fd1I8))goto L28310;
                unset($Fd1tII8);
                $Fd1tII8=$A_A__AAAA;
                $A_A__A_A_=$Fd1tII8;
                goto L28310;
            }
            $Fd1I8=$A_A_____A['rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A__A___['rewards'][$Fd1vPvPI8]['fanhuan_total'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__A_A_=$Fd1tII8;
                goto L28310;
            }
            $Fd1I8=intval($A_A_____A['fanhuan_total'])/100;
            $Fd1I9=$Fd1I8*$A_A_AA__A['price'];
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A__A_A_=$Fd1tII8;
            L28310:
            $Fd1I8=$A_A___AA_['sreturn_rule']==1;
            if ($Fd1I8) {
                $Fd1I8=intval($A_A___AA_['score_rule']['money2'])*$A_A__AAA_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A__A_AA=$Fd1tII8;
                $Fd1I8=intval($A_A___AA_['score_rule']['money1'])/100;
                $Fd1I9=$Fd1I8*$A_A__A__A;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A__AAAA=$Fd1tII8;
                $Fd1I8=$A_A__AAAA>0;
                if(!($Fd1I8))goto L30856;
                unset($Fd1tII8);
                $Fd1tII8=$A_A__AAAA;
                $A_A__A_AA=$Fd1tII8;
                goto L30856;
            }
            $Fd1I8=$A_A___AA_['sreturn_rule']==2;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=0;
                $A_A__A_AA=$Fd1tII8;
                $Fd1I8=$A_A___AAA['is_distributor']==1;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$A_A___AAA['distributor_status']==1;
                    $Fd1IA=(bool)$Fd1I9;
                }
                if(!($Fd1IA))goto L30856;
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A___AA_['score_rule']['level'][$Fd1vPvPI8]['money2'])*$A_A__AAA_;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $A_A__A_AA=$Fd1tII8;
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A___AA_['score_rule']['level'][$Fd1vPvPI8]['money1'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__AAAA=$Fd1tII8;
                $Fd1I8=$A_A__AAAA>0;
                if(!($Fd1I8))goto L30856;
                unset($Fd1tII8);
                $Fd1tII8=$A_A__AAAA;
                $A_A__A_AA=$Fd1tII8;
                goto L30856;
            }
            $Fd1I8=$A_A_____A['rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPvPI8='level' . $A_A___AAA['level'];
                $Fd1I9=intval($A_A__A___['rewards'][$Fd1vPvPI8]['fanhuan_score_total'])/100;
                $Fd1IA=$Fd1I9*$A_A__A__A;
                unset($Fd1tIIB);
                $Fd1tIIB=$Fd1IA;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIB;
                $A_A__A_AA=$Fd1tII8;
                goto L30856;
            }
            $Fd1I8=intval($A_A_____A['fanhuan_score_total'])/100;
            $Fd1I9=$Fd1I8*$A_A__A__A;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $A_A__A_AA=$Fd1tII8;
        }
        L30856:
        $Fd1I8=$A_A__A_A_>=0;
        if ($Fd1I8) {
            $Fd1I8=$A_A__A_A_>0;
            if ($Fd1I8) {
                self::addLog(1,$A_A__AA__,$A_A___AAA['id'],$A_A__A_A_,$A_A__AA_A);
            }
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=$A_A____A_;
            $Fd1zAvPI8['type']=1;
            $Fd1zAvPI8['user_id']=$A_A___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
            $A_A_A____=$Fd1tII8;
            $Fd1I8=!empty($A_A_A____);
            if ($Fd1I8) {
                $Fd1I8=$A_A_A____['surplus']+$A_A__A_A_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A_A___A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=_number($A_A_A___A,$A_A_____A['decimal_type']);
                $A_A_A___A=$Fd1tII8;
                $Fd1I8=$A_A_A____['total']+$A_A__A_A_;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A__AAA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=_number($A_A__AAA_,$A_A_____A['decimal_type']);
                $A_A__AAA_=$Fd1tII8;
                $Fd1zAI8=array();
                $Fd1zAI8["total"]=$A_A__AAA_;
                $Fd1zAI8["surplus"]=$A_A_A___A;
                $Fd1zAI8["sdate"]=date("Y-m-d");
                unset($Fd1tII8);
                $Fd1tII8=$Fd1zAI8;
                $A_A_A__A_=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_A_A____['id'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($A_A_A__A_);
                $A_A_A__AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A____['id'];
                $A_A_A_A__=$Fd1tII8;
                goto L33903;
            }
            unset($Fd1tII8);
            $Fd1tII8=_number($A_A__A_A_,$A_A_____A['decimal_type']);
            $A_A__A_A_=$Fd1tII8;
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=$A_A_AA___['uniacid'];
            $Fd1zAI8["user_id"]=$A_A___AAA['id'];
            $Fd1zAI8["total"]=$A_A__A_A_;
            $Fd1zAI8["surplus"]=$A_A__A_A_;
            $Fd1zAI8["sdate"]=date("Y-m-d");
            $Fd1zAI8["type"]=1;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_A_A__A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=$A_A____A_;
            $Fd1zAvPI8['type']=2;
            $Fd1zAvPI8['user_id']=$A_A___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
            $A_A_A_A_A=$Fd1tII8;
            $Fd1I8=!empty($A_A_A_A_A);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A_A_A['mode'];
                $A_A_A__A_['mode']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A_A_A['modetime'];
                $A_A_A__A_['modetime']=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->insertGetId($A_A_A__A_);
            $A_A_A_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_A_A__;
            $A_A_A__AA=$Fd1tII8;
        }
        L33903:
        $Fd1I8=$A_A__A_AA>=0;
        if ($Fd1I8) {
            $Fd1I8=$A_A__A_AA>0;
            if ($Fd1I8) {
                self::addLog(2,$A_A__AA__,$A_A___AAA['id'],$A_A__A_AA,$A_A__AA_A);
            }
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=$A_A____A_;
            $Fd1zAvPI8['type']=2;
            $Fd1zAvPI8['user_id']=$A_A___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
            $A_A_A____=$Fd1tII8;
            $Fd1I8=!empty($A_A_A____);
            if ($Fd1I8) {
                $Fd1I8=$A_A_A____['surplus']+$A_A__A_AA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A_A___A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=_number($A_A_A___A,$A_A_____A['decimal_type']);
                $A_A_A___A=$Fd1tII8;
                $Fd1I8=$A_A_A____['total']+$A_A__A_AA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_A__AAA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=_number($A_A__AAA_,$A_A_____A['decimal_type']);
                $A_A__AAA_=$Fd1tII8;
                $Fd1zAI8=array();
                $Fd1zAI8["total"]=$A_A__AAA_;
                $Fd1zAI8["surplus"]=$A_A_A___A;
                $Fd1zAI8["sdate"]=date("Y-m-d");
                unset($Fd1tII8);
                $Fd1tII8=$Fd1zAI8;
                $A_A_A__A_=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_A_A____['id'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($A_A_A__A_);
                $A_A_A__AA=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A____['id'];
                $A_A_A_A__=$Fd1tII8;
                goto L36951;
            }
            unset($Fd1tII8);
            $Fd1tII8=_number($A_A__A_AA,$A_A_____A['decimal_type']);
            $A_A__A_AA=$Fd1tII8;
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=$A_A_AA___['uniacid'];
            $Fd1zAI8["user_id"]=$A_A___AAA['id'];
            $Fd1zAI8["total"]=$A_A__A_AA;
            $Fd1zAI8["surplus"]=$A_A__A_AA;
            $Fd1zAI8["sdate"]=date("Y-m-d");
            $Fd1zAI8["type"]=2;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_A_A__A_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['uniacid']=$A_A____A_;
            $Fd1zAvPI8['type']=1;
            $Fd1zAvPI8['user_id']=$A_A___AAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
            $A_A_A_AA_=$Fd1tII8;
            $Fd1I8=!empty($A_A_A_AA_);
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A_AA_['mode'];
                $A_A_A__A_['mode']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$A_A_A_AA_['modetime'];
                $A_A_A__A_['modetime']=$Fd1tII8;
            }
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->insertGetId($A_A_A__A_);
            $A_A_A_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_A_A__;
            $A_A_A__AA=$Fd1tII8;
        }
        L36951:
        $Fd1I8=$A_A__A__A>0;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$A_A___AAA['sup_uid']>0;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            self::setShareReward($A_A___AAA['sup_uid'],$A_A__A__A,$A_A__AA__,$A_A__AA_A);
        }
        $Fd1I8=$A_A_A_AAA==8;
        if ($Fd1I8) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_A_AA___['id'];
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['is_sreturn']=1;
            Db::name("bbfx_activity_baoming")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
        } else {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_A_AA__A['id'];
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['is_sreturn']=1;
            Db::name("bbfx_order_goods")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
        }
        return __json(1,'操作成功');
}public static function getFanhuanUser($A_A_AAA_A,$A_A_AAAA_)
{
        $__xend_args=array($A_A_AAA_A,$A_A_AAAA_)+func_get_args();
        $A_A_AAA_A=$__xend_args[0];
        $A_A_AAAA_=$__xend_args[1];
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $A_A_AA_A_=$Fd1tII8;
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['uniacid']=$A_A_AA_A_;
        $Fd1zAvPI8['type']=$A_A_AAAA_;
        $Fd1zAvPI8['user_id']=$A_A_AAA_A;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
        $A_A_AA_AA=$Fd1tII8;
        if (empty($A_A_AA_AA)) {
            $Fd1zAI8=array();
            $Fd1zAI8["uniacid"]=$A_A_AA_A_;
            $Fd1zAI8["user_id"]=$A_A_AAA_A;
            $Fd1zAI8["type"]=$A_A_AAAA_;
            $Fd1zAI8["total"]=0;
            $Fd1zAI8["surplus"]=0;
            $Fd1zAI8["sdate"]=date("Y-m-d");
            $Fd1zAI8["mode"]=0;
            $Fd1zAI8["modetime"]=0;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $A_A_AA_AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->insertGetId($A_A_AA_AA);
            $A_A_AAA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_A_AAA__;
            $A_A_AA_AA['id']=$Fd1tII8;
        }
        return $A_A_AA_AA;
}public static function setShareReward($A_AA_A_A_,$A_AA_A_AA,$A_AA_AA__,$A_AA_AA_A)
{
        $__xend_args=array($A_AA_A_A_,$A_AA_A_AA,$A_AA_AA__,$A_AA_AA_A)+func_get_args();
        $A_AA_A_A_=$__xend_args[0];
        $A_AA_A_AA=$__xend_args[1];
        $A_AA_AA__=$__xend_args[2];
        $A_AA_AA_A=$__xend_args[3];
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $A_A_AAAAA=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_AA_____=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($A_AA_A_A_);
        $A_AA____A=$Fd1tII8;
        if (empty($A_AA____A)) {
            return __json(0,'用户不存在');
        }
        $Fd1I8=$A_AA_A_AA<=0;
        if ($Fd1I8) {
            return __json(0,'订单金额为0');
        }
        unset($Fd1tII8);
        $Fd1tII8=$A_AA_____['share_reward'];
        $A_AA___A_=$Fd1tII8;
        $Fd1I8=round($A_AA___A_['level1'],2)/100;
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $A_AA___AA=$Fd1tII9;
        $Fd1I8=round($A_AA___A_['level1_score'],2)/100;
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $A_AA__A__=$Fd1tII9;
        $Fd1I8=round($A_AA___A_['level2'],2)/100;
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $A_AA__A_A=$Fd1tII9;
        $Fd1I8=round($A_AA___A_['level2_score'],2)/100;
        unset($Fd1tII9);
        $Fd1tII9=$Fd1I8;
        $A_AA__AA_=$Fd1tII9;
        $Fd1I8=$A_AA___AA>0;
        if ($Fd1I8) {
            $Fd1I8=$A_AA___AA*$A_AA_A_AA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A_AA__AAA=$Fd1tII8;
            self::addLog(1,$A_AA_AA__,$A_AA____A['id'],$A_AA__AAA,$A_AA_AA_A);
            unset($Fd1tII8);
            $Fd1tII8=self::getFanhuanUser($A_AA____A['id'],1);
            $A_AA_A___=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('total',$A_AA__AAA);
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('surplus',$A_AA__AAA);
        }
        $Fd1I8=$A_AA__A__>0;
        if ($Fd1I8) {
            $Fd1I8=$A_AA__A__*$A_AA_A_AA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A_AA__AAA=$Fd1tII8;
            self::addLog(2,$A_AA_AA__,$A_AA____A['id'],$A_AA__AAA,$A_AA_AA_A);
            unset($Fd1tII8);
            $Fd1tII8=self::getFanhuanUser($A_AA____A['id'],2);
            $A_AA_A___=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('total',$A_AA__AAA);
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('surplus',$A_AA__AAA);
        }
        $Fd1I8=$A_AA____A['sup_uid']>0;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=User::getInfo($A_AA____A['sup_uid']);
            $A_AA_A__A=$Fd1tII8;
            $Fd1I8=!empty($A_AA_A__A);
            if(!($Fd1I8))goto L45266;
            $Fd1I8=$A_AA__A_A>0;
            if ($Fd1I8) {
                $Fd1I8=$A_AA__A_A*$A_AA_A_AA;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_AA__AAA=$Fd1tII8;
                self::addLog(1,$A_AA_AA__,$A_AA_A__A['id'],$A_AA__AAA,$A_AA_AA_A);
                unset($Fd1tII8);
                $Fd1tII8=self::getFanhuanUser($A_AA_A__A['id'],1);
                $A_AA_A___=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_AA_A___['id'];
                Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('total',$A_AA__AAA);
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_AA_A___['id'];
                Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('surplus',$A_AA__AAA);
            }
            $Fd1I8=$A_AA__AA_>0;
            if(!($Fd1I8))goto L45266;
            $Fd1I8=$A_AA__AA_*$A_AA_A_AA;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $A_AA__AAA=$Fd1tII8;
            self::addLog(2,$A_AA_AA__,$A_AA_A__A['id'],$A_AA__AAA,$A_AA_AA_A);
            unset($Fd1tII8);
            $Fd1tII8=self::getFanhuanUser($A_AA_A__A['id'],2);
            $A_AA_A___=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('total',$A_AA__AAA);
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$A_AA_A___['id'];
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc('surplus',$A_AA__AAA);
        }
        L45266:
        return __json(1,'操作成功');
}public static function task()
{
        $__xend_args=array()+func_get_args();
        $Fd1BuEt35=array();
        $Fd1BuEt35[]=15;
        $Fd1BuEt35[]=2;
        $Fd1BuEt35[]=9;
        $Fd1BuEt35[]=13;
        $Fd1BuEt35[]=11;
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $A_AA_AAA_=$Fd1tII8;
        $Fd1OiRy174=3387;
        if (isset($GLOBALS["Ox6070"])) {
            $Fd1OiRy174=$Fd1BuEt35[2]*$Fd1BuEt35[3];
            goto L45745;
        }
        $Fd1OiRy174=$Fd1BuEt35[3]*$Fd1BuEt35[2];
        $Fd1OiRy174=$Fd1OiRy174+16;
        L45745:
        $Fd1I8=20*6;
        $Fd1I9=$Fd1I8-3;
        $Fd1IA=$Fd1OiRy174==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[354]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[354]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[354]=$Fd1tII8;
            goto L46452;
        }
        $Fd1I8=20*3;
        $Fd1I9=$Fd1I8+73;
        $Fd1IA=$Fd1OiRy174==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[354]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[354]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[354]=$Fd1tII8;
        }
        L46452:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=354;
        $GLOBALS["Ox9250"]="Fd1Texa4";
        $GLOBALS["Ox9658"]="0xT_____1";
        self::jiesuan();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[354];
        $GLOBALS["Ox9250"]=$Ox9591[354];
        $GLOBALS["Ox9658"]=$Ox3350[354];
        $Fd1U=isset($Fd1Trxa4);
        if ($Fd1U) {
            throw $Fd1Trxa4;
        }
        $Fd1U=isset($Fd1Texa4);
        if ($Fd1U) {
            $Fd1Texa4x=1;
            throw $Fd1Texa4;
        }
        return;
}public static function initSurplus()
{
        $__xend_args=array()+func_get_args();
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $A_AAA___A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_AAA__A_=$Fd1tII8;
        $Fd1I8=$A_AAA__A_['status']!=1;
        if ($Fd1I8) {
            return __json(0,'未开启功能');
        }
        $Fd1vPvPI8="fhtime_" . $A_AAA___A;
        unset($Fd1tII9);
        $Fd1tII9=intval(Cache::get($Fd1vPvPI8));
        $A_AAA__AA=$Fd1tII9;
        $Fd1I8=$A_AAA__AA>strtotime(date("Y-m-d 00:00:00"));
        if ($Fd1I8) {
            return __json(0,'已初始化');
        }
        $Fd1vPI8="fhtime_" . $A_AAA___A;
        Cache::set($Fd1vPI8,time());
        $Fd1zAvPvPI8=array();
        $Fd1zAvPvPI8[]='>';
        $Fd1zAvPvPI8[]=0;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9['uniacid']=$A_AAA___A;
        $Fd1zAvPI9['surplus']=$Fd1zAvPvPI8;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->select();
        $A_AAA_A__=$Fd1tII8;
        $Fd1U=empty($A_AAA_A__);
        if ($Fd1U) {
            return __json(0,'没有用户');
        }
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[382]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[382]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[382]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[382]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[382]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[382]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=382;
        $GLOBALS["Ox9250"]="Fd1Texaw";
        $GLOBALS["Ox9658"]="0xT_____2";
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($A_AAA_A__ as $A_AAA_A_A=>$A_AAA_AA_){$Fd1Ec1[$A_AAA_A_A]=$A_AAA_AA_;};
        $Fd11i=0;
        L50760:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $A_AAA_A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$A_AAA_A_A[$Fd11i];
            $A_AAA_A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$A_AAA_A_A];
            $A_AAA_AA_=$Fd1tII8;
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]=65;
            $Fd1zAvPvPI8[]=66;
            $Fd1zAvPvPI8[]=67;
            $Fd1zAvPvPI8[]=68;
            $Fd1zAvPI9=array();
            $Fd1zAvPI9[]='in';
            $Fd1zAvPI9[]=$Fd1zAvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA[]='>';
            $Fd1zAvPIA[]=0;
            $Fd1zAIB=array();
            $Fd1zAIB['uniacid']=UNIACID;
            $Fd1zAIB['user_id']=$A_AAA_AA_['user_id'];
            $Fd1zAIB['type']=$A_AAA_AA_['type'];
            $Fd1zAIB['item_type']=$Fd1zAvPI9;
            $Fd1zAIB['money']=$Fd1zAvPIA;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAIB;
            $A_AAA_AAA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_money_log")->where($A_AAA_AAA)->sum("money");
            $A_AAAA___=$Fd1tII8;
            $Fd1I8=$A_AAAA___>0;
            if ($Fd1I8) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['uniacid']=UNIACID;
                $Fd1zAvPI8['user_id']=$A_AAA_AA_['user_id'];
                $Fd1zAvPI8['type']=$A_AAA_AA_['type'];
                $Fd1zAvPI8['itype']=0;
                $Fd1zAvPI8['mtype']=0;
                $Fd1zAvPI8['pid']=0;
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_sreturn_release_log")->where($Fd1zAvPI8)->sum('money');
                $A_AAAA__A=$Fd1tII8;
                $Fd1I8=$A_AAAA__A>0;
                if(!($Fd1I8))goto L53475;
                $Fd1vPI8=$A_AAA_AA_['total']-$A_AAAA___;
                unset($Fd1tII9);
                $Fd1tII9=max(0,$Fd1vPI8);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $A_AAAA_A_=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$A_AAA_AA_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['surplus']=$A_AAAA_A_;
                Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            }
            L53475:
            $Fd11i=$Fd11i+1;
            goto L50760;
        }
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[382];
        $GLOBALS["Ox9250"]=$Ox9591[382];
        $GLOBALS["Ox9658"]=$Ox3350[382];
        $Fd1U=isset($Fd1Rtxawx);
        if ($Fd1U) {
            return $Fd1Rtxaw;
        }
        $Fd1U=isset($Fd1Trxaw);
        if ($Fd1U) {
            throw $Fd1Trxaw;
        }
        $Fd1U=isset($Fd1Texaw);
        if ($Fd1U) {
            $Fd1Texawx=1;
            throw $Fd1Texaw;
        }
        return __json(1,'操作成功');
}public static function jiesuan()
{
        $__xend_args=array()+func_get_args();
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $A_AAAAA_A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $A_AAAAAA_=$Fd1tII8;
        $Fd1I8=$A_AAAAAA_['status']!=1;
        if ($Fd1I8) {
            return __json(0,'未开启功能');
        }
        $Fd1I8=$A_AAAAAA_['sign_release']>=1;
        if ($Fd1I8) {
            return __json(0,'签到释放或分享释放阻断');
        }
        $Fd1I8=$A_AAAAAA_['release_method']==3;
        if ($Fd1I8) {
            self::achievementRelease();
            return __json(1,'操作成功');
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8[]='>';
        $Fd1zAvPI8[]=0;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9[]='neq';
        $Fd1zAvPI9[]=date("Y-m-d");
        $Fd1zAIA=array();
        $Fd1zAIA['a.uniacid']=$A_AAAAA_A;
        $Fd1zAIA['a.surplus']=$Fd1zAvPI8;
        $Fd1zAIA['b.status']=1;
        $Fd1zAIA['a.sdate']=$Fd1zAvPI9;
        $Fd1zAIA['a.mode']=0;
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAIA;
        $A_AAAAAAA=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=500;
        $AA_______=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($A_AAAAAAA)->field("a.*")->limit(0,$AA_______)->select();
        $AA______A=$Fd1tII8;
        if (empty($AA______A)) {
            return __json(0,'没有可释放用户');
        }
        addFileLog("ljfh111","333");
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 00:01:00"));
        $AA_____A_=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($AA______A as $AA_____AA=>$AA____A__){$Fd1Ec1[$AA_____AA]=$AA____A__;};
        $Fd11i=0;
        L57576:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AA_____AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_____AA[$Fd11i];
            $AA_____AA=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AA_____AA];
            $AA____A__=$Fd1tII8;
            self::jisuanToday($AA____A__,date("Y-m-d"));
            $Fd11i=$Fd11i+1;
            goto L57576;
        }
        return __json(1,'操作成功');
}public static function achievementRelease()
{
        $__xend_args=array()+func_get_args();
        $Fd1BuEt38=array();
        $Fd1BuEt38[]=13;
        $Fd1BuEt38[]=13;
        $Fd1BuEt38[]=4;
        $Fd1BuEt38[]=3;
        $Fd1BuEt38[]=4;
        $Fd1OiRy263=2212;
        if (isset($GLOBALS["Ox6070"])) {
            $Fd1OiRy263=$Fd1BuEt38[3]*$Fd1BuEt38[2];
            goto L58609;
        }
        $Fd1OiRy263=$Fd1BuEt38[3]*$Fd1BuEt38[4];
        $Fd1OiRy263=$Fd1OiRy263+1722;
        L58609:
        $Fd1I8=4*1;
        $Fd1I9=$Fd1I8+8;
        $Fd1IA=$Fd1OiRy263==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[456]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[456]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[456]=$Fd1tII8;
            goto L59316;
        }
        $Fd1I8=6*8;
        $Fd1I9=$Fd1I8+1686;
        $Fd1IA=$Fd1OiRy263==$Fd1I9;
        if ($Fd1IA) {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[456]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[456]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[456]=$Fd1tII8;
        }
        L59316:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=456;
        $GLOBALS["Ox9250"]="Fd1Texd1";
        $GLOBALS["Ox9658"]="0xT_____3";
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $AA____A_A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA____AA_=$Fd1tII8;
        $Fd1I8=$AA____AA_['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        if (!$Fd1IA) {
            $Fd1I9=$AA____AA_['release_method']!=3;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            $Fd1I8=new \Exception("未开启功能");
            $Fd1Texd1=$Fd1I8;
            goto L67573;
        }
        $Fd1zAvPvPI8=array();
        $Fd1zAvPvPI8[]='>';
        $Fd1zAvPvPI8[]=0;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9['uniacid']=$AA____A_A;
        $Fd1zAvPI9['surplus']=$Fd1zAvPvPI8;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->field("id,user_id,type,total,surplus,sdate")->select();
        $AA____AAA=$Fd1tII8;
        $Fd1U=empty($AA____AAA);
        if ($Fd1U) {
            $Fd1I8=new \Exception("没有可释放用户");
            $Fd1Texd1=$Fd1I8;
            goto L67573;
        }
        $Fd1vPI8=date("Y-m-d 00:00:00") . " -1 day";
        unset($Fd1tII9);
        $Fd1tII9=strtotime($Fd1vPI8);
        $AA___A___=$Fd1tII9;
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 00:00:00"));
        $AA___A__A=$Fd1tII8;
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=$AA___A___;
        $Fd1zAvPvPvPI8[]=$AA___A__A;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='between';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['o.createtime']=$Fd1zAvPvPI9;
        unset($Fd1tII8);
        $Fd1tII8=Order::getAchievement($Fd1zAvPIA);
        $AA___A_A_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=date("Y-m-d");
        $AA___A_AA=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AA___AA__=$Fd1tII8;
        $Fd1zAI8=array();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $AA___AA_A=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($AA____AAA as $AA___AAA_=>$AA___AAAA){$Fd1Ec1[$AA___AAA_]=$AA___AAAA;};
        $Fd11i=0;
        L61831:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AA___AAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA___AAA_[$Fd11i];
            $AA___AAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AA___AAA_];
            $AA___AAAA=$Fd1tII8;
            $Fd1I8=$AA___AAAA['type']==1;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$AA___AAAA;
                $AA___AA__[]=$Fd1tII8;
            } else {
                unset($Fd1tII8);
                $Fd1tII8=$AA___AAAA;
                $AA___AA_A[]=$Fd1tII8;
            }
            $Fd11i=$Fd11i+1;
            goto L61831;
        }
        $Fd1I8=!empty($AA___AA__);
        if ($Fd1I8) {
            $Fd1I8=$AA____AA_['everyday_rate']/1000;
            $Fd1I9=$Fd1I8*$AA___A_A_;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $AA__A____=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=0;
            $AA__A___A=$Fd1tII8;
            $Fd1I8=$AA__A____>0;
            if ($Fd1I8) {
                $Fd1vPI8=$AA__A____/count($AA___AA__);
                unset($Fd1tII9);
                $Fd1tII9=round($Fd1vPI8,2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA__A___A=$Fd1tII8;
            }
            $Fd1I8=$AA__A____>0;
            if ($Fd1I8) {
                unset($Fd1Ec1);
                $Fd1Ec1=array();
                foreach($AA___AA__ as $AA___AAA_=>$AA___AAAA){$Fd1Ec1[$AA___AAA_]=$AA___AAAA;};
                $Fd11i=0;
                L64421:
                $Fd1I8=$Fd11i<count($Fd1Ec1);
                if(!($Fd1I8))goto L65467;
                unset($Fd1tII8);
                $Fd1tII8=array_keys($Fd1Ec1);
                $AA___AAA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA___AAA_[$Fd11i];
                $AA___AAA_=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1Ec1[$AA___AAA_];
                $AA___AAAA=$Fd1tII8;
                $Fd1I8=$AA___AAAA['sdate']!=$AA___A_AA;
                if ($Fd1I8) {
                    self::jisuanToday($AA___AAAA,$AA___A_AA,$AA__A___A);
                }
                $Fd11i=$Fd11i+1;
                goto L64421;
            }
            $Fd1zAvPvPI8=array();
            $Fd1zAvPvPI8[]='>';
            $Fd1zAvPvPI8[]=0;
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['uniacid']=$AA____A_A;
            $Fd1zAvPI9['type']=1;
            $Fd1zAvPI9['surplus']=$Fd1zAvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA['sdate']=$AA___A_AA;
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->update($Fd1zAvPIA);
        }
        L65467:
        $Fd1OiRy255=2199;
        $Fd1I8=!empty($AA___AA_A);
        if ($Fd1I8) {
            $Fd1OiRy255=$Fd1BuEt38[2]*$Fd1BuEt38[3];
        }
        $Fd1I8=17*6;
        $Fd1I9=$Fd1I8-90;
        $Fd1IA=$Fd1OiRy255==$Fd1I9;
        if(!($Fd1IA))goto L68258;
        $Fd1I8=$AA____AA_['everyday_score_rate']/1000;
        $Fd1I9=$Fd1I8*$AA___A_A_;
        unset($Fd1tIIA);
        $Fd1tIIA=$Fd1I9;
        unset($Fd1tII8);
        $Fd1tII8=$Fd1tIIA;
        $AA__A__A_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=0;
        $AA__A__AA=$Fd1tII8;
        $Fd1I8=$AA__A__A_>0;
        if ($Fd1I8) {
            $Fd1vPI8=$AA__A__A_/count($AA___AA_A);
            unset($Fd1tII9);
            $Fd1tII9=round($Fd1vPI8,2);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AA__A__AA=$Fd1tII8;
        }
        $Fd1I8=$AA___A_A_>0;
        if ($Fd1I8) {
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA___AA_A as $AA___AAA_=>$AA___AAAA){$Fd1Ec1[$AA___AAA_]=$AA___AAAA;};
            $Fd11i=0;
            L66515:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L68258;
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AA___AAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA___AAA_[$Fd11i];
            $AA___AAA_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AA___AAA_];
            $AA___AAAA=$Fd1tII8;
            $Fd1I8=$AA___AAAA['sdate']!=$AA___A_AA;
            if ($Fd1I8) {
                self::jisuanToday($AA___AAAA,$AA___A_AA,$AA__A__AA);
            }
            $Fd11i=$Fd11i+1;
            goto L66515;
        }
        $Fd1zAvPvPI8=array();
        $Fd1zAvPvPI8[]='>';
        $Fd1zAvPvPI8[]=0;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9['uniacid']=$AA____A_A;
        $Fd1zAvPI9['type']=2;
        $Fd1zAvPI9['surplus']=$Fd1zAvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['sdate']=$AA___A_AA;
        Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->update($Fd1zAvPIA);
        goto L68258;
        L67573:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[456];
        $GLOBALS["Ox9250"]=$Ox9591[456];
        $GLOBALS["Ox9658"]=$Ox3350[456];
        $Fd1I8=$Fd1Texd1 instanceof \Exception;
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Texd1;
            $AA__A_A__=$Fd1tII8;
            unset($Fd1Texd1);
            unset($Fd1tII8);
            $Fd1tII8=$AA__A_A__->getMessage();
            $AA__A_A_A=$Fd1tII8;
            $Fd1Rtxd1=__json(0,$AA__A_A_A);
            $Fd1Rtxd1x=1;
        }
        L68258:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[456];
        $GLOBALS["Ox9250"]=$Ox9591[456];
        $GLOBALS["Ox9658"]=$Ox3350[456];
        $Fd1U=isset($Fd1Rtxd1x);
        if ($Fd1U) {
            return $Fd1Rtxd1;
        }
        $Fd1U=isset($Fd1Trxd1);
        if ($Fd1U) {
            throw $Fd1Trxd1;
        }
        $Fd1U=isset($Fd1Texd1);
        if ($Fd1U) {
            $Fd1Texd1x=1;
            throw $Fd1Texd1;
        }
        return __json(1,'操作成功');
}public static function signRelease($AA__AA_AA,$AA__AAA__=1)
{
        $__xend_args=array($AA__AA_AA,$AA__AAA__)+func_get_args();
        $AA__AA_AA=$__xend_args[0];
        $AA__AAA__=$__xend_args[1];
        unset($Fd1tII8);
        $Fd1tII8=UNIACID;
        $AA__A_AA_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA__A_AAA=$Fd1tII8;
        addFileLog("ljfh222","111");
        $Fd1I8=$AA__A_AAA['status']!=1;
        $Fd1IA=(bool)$Fd1I8;
        if (!$Fd1IA) {
            $Fd1I9=$AA__A_AAA['sign_release']==0;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启功能');
        }
        $Fd1I8=$AA__AAA__==1;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$AA__A_AAA['sign_release']!=1;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启签到释放');
        }
        $Fd1I8=$AA__AAA__==2;
        $Fd1IA=(bool)$Fd1I8;
        if ($Fd1IA) {
            $Fd1I9=$AA__A_AAA['sign_release']!=2;
            $Fd1IA=(bool)$Fd1I9;
        }
        if ($Fd1IA) {
            return __json(0,'未开启分享释放');
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8[]='>';
        $Fd1zAvPI8[]=0;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9[]='neq';
        $Fd1zAvPI9[]=date("Y-m-d");
        $Fd1zAIA=array();
        $Fd1zAIA['a.uniacid']=$AA__A_AA_;
        $Fd1zAIA['a.surplus']=$Fd1zAvPI8;
        $Fd1zAIA['b.status']=1;
        $Fd1zAIA['a.sdate']=$Fd1zAvPI9;
        $Fd1zAIA['a.mode']=0;
        $Fd1zAIA['a.user_id']=$AA__AA_AA;
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAIA;
        $AA__AA___=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($AA__AA___)->field("a.*")->select();
        $AA__AA__A=$Fd1tII8;
        addFileLog("ljfh222",json_encode($AA__AA__A));
        $Fd1I8=!empty($AA__AA__A);
        if ($Fd1I8) {
            unset($Fd1Ec1);
            $Fd1Ec1=array();
            foreach($AA__AA__A as $AA__AA_A_){$Fd1Ec1[]=$AA__AA_A_;};
            $Fd11i=0;
            L71836:
            $Fd1I8=$Fd11i<count($Fd1Ec1);
            if(!($Fd1I8))goto L72216;
            $Fd11Key=array_keys($Fd1Ec1);
            $Fd11Key=$Fd11Key[$Fd11i];
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$Fd11Key];
            $AA__AA_A_=$Fd1tII8;
            self::jisuanToday($AA__AA_A_,date("Y-m-d"));
            $Fd11i=$Fd11i+1;
            goto L71836;
        }
        L72216:
        self::completeConditionRelease($AA__AA_AA);
        return __json(1,'操作成功');
}public static function completeConditionRelease($AA_A_AAA_)
{
        $__xend_args=array($AA_A_AAA_)+func_get_args();
        $AA_A_AAA_=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA__AAA_A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 00:00:00"));
        $AA__AAAA_=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=strtotime(date("Y-m-d 23:59:59"));
        $AA__AAAAA=$Fd1tII8;
        $Fd1zAvPvPvPI8=array();
        $Fd1zAvPvPvPI8[]=$AA__AAAA_;
        $Fd1zAvPvPvPI8[]=$AA__AAAAA;
        $Fd1zAvPvPI9=array();
        $Fd1zAvPvPI9[]='between';
        $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
        $Fd1zAvPIA=array();
        $Fd1zAvPIA['uniacid']=UNIACID;
        $Fd1zAvPIA['user_id']=$AA_A_AAA_;
        $Fd1zAvPIA['status']=0;
        $Fd1zAvPIA['createtime']=$Fd1zAvPvPI9;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_release_log")->where($Fd1zAvPIA)->select();
        $AA_A_____=$Fd1tII8;
        $Fd1U=empty($AA_A_____);
        if ($Fd1U) {
            return __json(0,'没有可释放记录');
        }
        $Fd1U=empty($AA_A_____);
        if ($Fd1U) {
            $Fd1zAI8=array();
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AA_A_____=$Fd1tII8;
        }
        unset($Fd1tII8);
        $Fd1tII8=array_column($AA_A_____,'user_id');
        $AA_A____A=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=User::getInfo($AA_A_AAA_);
        $AA_A___A_=$Fd1tII8;
        $Fd1zAvPvPI8=array();
        $Fd1zAvPvPI8[]='in';
        $Fd1zAvPvPI8[]=$AA_A____A;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9['uniacid']=UNIACID;
        $Fd1zAvPI9['user_id']=$Fd1zAvPvPI8;
        $Fd1zAvPI9['type']=1;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->find();
        $AA_A___AA=$Fd1tII8;
        $Fd1zAvPvPI8=array();
        $Fd1zAvPvPI8[]='in';
        $Fd1zAvPvPI8[]=$AA_A____A;
        $Fd1zAvPI9=array();
        $Fd1zAvPI9['uniacid']=UNIACID;
        $Fd1zAvPI9['user_id']=$Fd1zAvPvPI8;
        $Fd1zAvPI9['type']=2;
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI9)->find();
        $AA_A__A__=$Fd1tII8;
        unset($Fd1Ec1);
        $Fd1Ec1=array();
        foreach($AA_A_____ as $AA_A__A_A=>$AA_A__AA_){$Fd1Ec1[$AA_A__A_A]=$AA_A__AA_;};
        $Fd11i=0;
        L74769:
        $Fd1I8=$Fd11i<count($Fd1Ec1);
        if ($Fd1I8) {
            unset($Fd1tII8);
            $Fd1tII8=array_keys($Fd1Ec1);
            $AA_A__A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_A__A_A[$Fd11i];
            $AA_A__A_A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1Ec1[$AA_A__A_A];
            $AA_A__AA_=$Fd1tII8;
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA_A__AA_['id'];
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['status']=1;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_release_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            $AA_A__AAA=$Fd1tII8;
            if ($AA_A__AAA) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_A__AA_['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['dztime']=time();
                Db::name("bbfx_sreturn_release_log")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                unset($Fd1tII8);
                $Fd1tII8=$AA_A__AA_['money'];
                $AA_A_A___=$Fd1tII8;
                $Fd1I8=$AA_A__AA_['type']==1;
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_A___AA;
                    $AA_A_A__A=$Fd1tII8;
                    goto L76722;
                }
                unset($Fd1tII8);
                $Fd1tII8=$AA_A__A__;
                $AA_A_A__A=$Fd1tII8;
                L76722:
                $Fd1I8=$AA_A__AA_['itype']==1;
                if ($Fd1I8) {
                    $Fd1zAvPI8=array();
                    $Fd1zAvPI8['id']=$AA_A_A__A['id'];
                    Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc("surplus",$AA_A_A___);
                    $Fd1zAvPI8=array();
                    $Fd1zAvPI8['id']=$AA_A_A__A['id'];
                    Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->setInc("total",$AA_A_A___);
                    self::addLog($AA_A__AA_['type'],3,$AA_A_A__A['user_id'],$AA_A_A___,$AA_A__AA_['pid']);
                    goto L82139;
                }
                $Fd1I8=$AA_A_A___>$AA_A_A__A['surplus'];
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_A_A__A['surplus'];
                    $AA_A_A___=$Fd1tII8;
                    unset($Fd1tII8);
                    $Fd1tII8=0;
                    $AA_A_A_A_=$Fd1tII8;
                    goto L77955;
                }
                $Fd1I8=$AA_A_A__A['surplus']-$AA_A_A___;
                unset($Fd1tII9);
                $Fd1tII9=$Fd1I8;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA_A_A_A_=$Fd1tII8;
                L77955:
                unset($Fd1tII8);
                $Fd1tII8=round($AA_A_A_A_,2);
                $AA_A_A_A_=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_A__AA_['pid'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->find();
                $AA_A_A_AA=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_A_A_AA['id'];
                unset($Fd1tII8);
                $Fd1tII8=Db::name("bbfx_user")->where($Fd1zAvPI8)->value("mobile");
                $AA_A_A_AA['mobile']=$Fd1tII8;
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_A_A__A['id'];
                $Fd1zAvPI9=array();
                $Fd1zAvPI9['surplus']=$AA_A_A_A_;
                Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
                unset($Fd1tII8);
                $Fd1tII8=$AA__AAA_A['texts']['sreturn'];
                $AA_A_AA__=$Fd1tII8;
                if (empty($AA_A_AA__)) {
                    unset($Fd1tII8);
                    $Fd1tII8="返还";
                    $AA_A_AA__=$Fd1tII8;
                }
                $Fd1I8="加速（" . $AA_A_AA__;
                $Fd1I9=$Fd1I8 . "）";
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $AA_A_AA_A=$Fd1tII8;
                $Fd1I8=$AA_A__AA_['mtype']==66;
                if ($Fd1I8) {
                    $Fd1I8="直推加速（" . $AA_A_AA__;
                    $Fd1I9=$Fd1I8 . "）";
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $AA_A_AA_A=$Fd1tII8;
                    goto L80981;
                }
                $Fd1I8=$AA_A__AA_['mtype']==67;
                if ($Fd1I8) {
                    $Fd1I8="见单加速（" . $AA_A_AA__;
                    $Fd1I9=$Fd1I8 . "）";
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $AA_A_AA_A=$Fd1tII8;
                    goto L80981;
                }
                $Fd1I8=$AA_A__AA_['mtype']==68;
                if ($Fd1I8) {
                    $Fd1I8="平级加速（" . $AA_A_AA__;
                    $Fd1I9=$Fd1I8 . "）";
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $AA_A_AA_A=$Fd1tII8;
                    goto L80981;
                }
                $Fd1I8=$AA_A__AA_['mtype']==69;
                if ($Fd1I8) {
                    $Fd1I8="直推加速（" . $AA_A_AA__;
                    $Fd1I9=$Fd1I8 . "）";
                    unset($Fd1tIIA);
                    $Fd1tIIA=$Fd1I9;
                    unset($Fd1tII8);
                    $Fd1tII8=$Fd1tIIA;
                    $AA_A_AA_A=$Fd1tII8;
                }
                L80981:
                $Fd1I8=$AA_A_A___>0;
                if(!($Fd1I8))goto L82139;
                unset($Fd1tII8);
                $Fd1tII8=$AA_A_A_A_;
                $AA_A_A_AA['surplus']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=User::setUserMoney($AA_A__AA_['user_id'],$AA_A_A___,$AA_A__AA_['type'],$AA_A__AA_['mtype'],$AA_A_AA_A,$AA_A_A_AA);
                $AA_A__AAA=$Fd1tII8;
                if(!($AA_A__AAA))goto L82139;
                $Fd1I8=$AA_A__AA_['type']==1;
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=$AA_A_A_A_;
                    $AA_A___AA['surplus']=$Fd1tII8;
                    goto L82139;
                }
                unset($Fd1tII8);
                $Fd1tII8=$AA_A_A_A_;
                $AA_A__A__['surplus']=$Fd1tII8;
            }
            L82139:
            $Fd11i=$Fd11i+1;
            goto L74769;
        }
        return __json(1,'操作成功');
}public static function jisuanToday($AA_AAAAAA,$AAA______="",$AAA_____A=0)
{
        $__xend_args=array($AA_AAAAAA,$AAA______,$AAA_____A)+func_get_args();
        $AA_AAAAAA=$__xend_args[0];
        $AAA______=$__xend_args[1];
        $AAA_____A=$__xend_args[2];
        $Fd1BuEt41=array();
        $Fd1BuEt41[]=11;
        $Fd1BuEt41[]=15;
        $Fd1BuEt41[]=17;
        $Fd1BuEt41[]=18;
        $Fd1BuEt41[]=4;
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AA_A_AAAA=$Fd1tII8;
        $Fd1I8=$AA_A_AAAA['status']!=1;
        if ($Fd1I8) {
            return __json(0,'未开启功能');
        }
        $Fd1U=empty($AA_AAAAAA);
        if ($Fd1U) {
            return __json(0,'返还用户信息错误');
        }
        $Fd1U=empty($AAA______);
        if ($Fd1U) {
            unset($Fd1tII8);
            $Fd1tII8=date("Y-m-d");
            $AAA______=$Fd1tII8;
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['id']=$AA_AAAAAA['user_id'];
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_user")->where($Fd1zAvPI8)->value("level");
        $AA_AA____=$Fd1tII8;
        unset($Fd1tII8);
        $Fd1tII8=$AA_A_AAAA['rule_content'];
        $AA_AA___A=$Fd1tII8;
        $Fd1I8=$AA_AAAAAA['type']==1;
        if (!($Fd1I8)) {
            $Fd1I8=$AA_A_AAAA['rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPI8='level' . $AA_AA____;
                unset($Fd1tII9);
                $Fd1tII9=$AA_AA___A['rewards'][$Fd1vPI8]['everyday_rate'];
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA_AA__A_=$Fd1tII8;
                $Fd1vPvPI8='level' . $AA_AA____;
                unset($Fd1tII9);
                $Fd1tII9=round($AA_AA___A['rewards'][$Fd1vPvPI8]['everyday_fixed'],2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA_AA__AA=$Fd1tII8;
                goto L86731;
            }
            unset($Fd1tII8);
            $Fd1tII8=$AA_A_AAAA['everyday_rate'];
            $AA_AA__A_=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($AA_A_AAAA['everyday_fixed'],2);
            $AA_AA__AA=$Fd1tII8;
            L86731:
            $Fd1I8=$AA_A_AAAA['release_method']==3;
            if(!($Fd1I8))goto L86861;
            goto L87765;
            L86861:
            $Fd1I8=$AA_A_AAAA['release_method']==2;
            if ($Fd1I8) {
                $Fd1I8=$AA_AA__A_/1000;
                $Fd1I9=floatval($AA_AAAAAA['surplus'])*$Fd1I8;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $AAA_____A=$Fd1tII8;
                $Fd1I8=$AA_AA__AA>0;
                if(!($Fd1I8))goto L87765;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AA__AA;
                $AAA_____A=$Fd1tII8;
                goto L87765;
            }
            $Fd1I8=$AA_AA__A_/1000;
            $Fd1I9=floatval($AA_AAAAAA['total'])*$Fd1I8;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $AAA_____A=$Fd1tII8;
            $Fd1I8=$AA_AA__AA>0;
            if(!($Fd1I8))goto L87765;
            unset($Fd1tII8);
            $Fd1tII8=$AA_AA__AA;
            $AAA_____A=$Fd1tII8;
        } else {
            $Fd1I8=$AA_A_AAAA['rule_detailed']==1;
            if ($Fd1I8) {
                $Fd1vPI8='level' . $AA_AA____;
                unset($Fd1tII9);
                $Fd1tII9=$AA_AA___A['rewards'][$Fd1vPI8]['everyday_score_rate'];
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA_AA_A__=$Fd1tII8;
                $Fd1vPvPI8='level' . $AA_AA____;
                unset($Fd1tII9);
                $Fd1tII9=round($AA_AA___A['rewards'][$Fd1vPvPI8]['everyday_score_fixed'],2);
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tII9;
                $AA_AA_A_A=$Fd1tII8;
                goto L84863;
            }
            unset($Fd1tII8);
            $Fd1tII8=$AA_A_AAAA['everyday_score_rate'];
            $AA_AA_A__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=round($AA_A_AAAA['everyday_score_fixed'],2);
            $AA_AA_A_A=$Fd1tII8;
            L84863:
            $Fd1I8=$AA_A_AAAA['release_method']==3;
            if(!($Fd1I8))goto L84993;
            goto L87765;
            L84993:
            $Fd1I8=$AA_A_AAAA['release_method']==2;
            if ($Fd1I8) {
                $Fd1I8=$AA_AA_A__/1000;
                $Fd1I9=floatval($AA_AAAAAA['surplus'])*$Fd1I8;
                unset($Fd1tIIA);
                $Fd1tIIA=$Fd1I9;
                unset($Fd1tII8);
                $Fd1tII8=$Fd1tIIA;
                $AAA_____A=$Fd1tII8;
                $Fd1I8=$AA_AA_A_A>0;
                if(!($Fd1I8))goto L87765;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AA_A_A;
                $AAA_____A=$Fd1tII8;
                goto L87765;
            }
            $Fd1I8=$AA_AA_A__/1000;
            $Fd1I9=floatval($AA_AAAAAA['total'])*$Fd1I8;
            unset($Fd1tIIA);
            $Fd1tIIA=$Fd1I9;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tIIA;
            $AAA_____A=$Fd1tII8;
            $Fd1I8=$AA_AA_A_A>0;
            if(!($Fd1I8))goto L87765;
            unset($Fd1tII8);
            $Fd1tII8=$AA_AA_A_A;
            $AAA_____A=$Fd1tII8;
        }
        L87765:
        unset($Fd1tII8);
        $Fd1tII8=_number($AAA_____A,$AA_A_AAAA['decimal_type']);
        $AAA_____A=$Fd1tII8;
        $Fd1OiRy383=5842;
        $Fd1I8=$AAA_____A>0;
        if ($Fd1I8) {
            $Fd1OiRy383=$Fd1BuEt41[3]*$Fd1BuEt41[3];
            goto L88099;
        }
        $Fd1OiRy383=$Fd1BuEt41[3]*$Fd1BuEt41[3];
        $Fd1OiRy383=$Fd1OiRy383+228;
        L88099:
        $Fd1I8=6*13;
        $Fd1I9=$Fd1I8+474;
        $Fd1IA=$Fd1OiRy383==$Fd1I9;
        if ($Fd1IA) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA_AAAAAA['id'];
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['sdate']=$AAA______;
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
            goto L92803;
        }
        $Fd1I8=9*1;
        $Fd1I9=$Fd1I8+315;
        $Fd1IA=$Fd1OiRy383==$Fd1I9;
        if ($Fd1IA) {
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA_AAAAAA['id'];
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->value("surplus");
            $AA_AA_AA_=$Fd1tII8;
            $Fd1zAI8=array();
            $Fd1zAI8['sdate']=$AAA______;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1zAI8;
            $AA_AA_AAA=$Fd1tII8;
            $Fd1I8=$AAA_____A>$AA_AA_AA_;
            if ($Fd1I8) {
                unset($Fd1tII8);
                $Fd1tII8=$AA_AA_AA_;
                $AAA_____A=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AA_AA_;
                $AA_AA_AAA['surplus']=$Fd1tII8;
                goto L89302;
            }
            $Fd1I8=$AA_AA_AA_-$AAA_____A;
            unset($Fd1tII9);
            $Fd1tII9=$Fd1I8;
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AA_AA_AAA['surplus']=$Fd1tII8;
            L89302:
            unset($Fd1tII8);
            $Fd1tII8=round($AA_AA_AAA['surplus'],2);
            $AA_AA_AAA['surplus']=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_A_AAAA['texts']['sreturn'];
            $AA_AAA___=$Fd1tII8;
            $Fd1U=empty($AA_AAA___);
            if ($Fd1U) {
                unset($Fd1tII8);
                $Fd1tII8="返还";
                $AA_AAA___=$Fd1tII8;
            }
            $Fd1vPI8=$AAA______ . " 00:01:00";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AA_AAA__A=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=time();
            $AA_AAA__A=$Fd1tII8;
            $Fd1vPI8=$AAA______ . " 00:00:00";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AA_AAA_A_=$Fd1tII8;
            $Fd1vPI8=$AAA______ . " 23:59:59";
            unset($Fd1tII9);
            $Fd1tII9=strtotime($Fd1vPI8);
            unset($Fd1tII8);
            $Fd1tII8=$Fd1tII9;
            $AA_AAA_AA=$Fd1tII8;
            $Fd1zAvPvPvPI8=array();
            $Fd1zAvPvPvPI8[]=$AA_AAA_A_;
            $Fd1zAvPvPvPI8[]=$AA_AAA_AA;
            $Fd1zAvPvPI9=array();
            $Fd1zAvPvPI9[]='between';
            $Fd1zAvPvPI9[]=$Fd1zAvPvPvPI8;
            $Fd1zAvPIA=array();
            $Fd1zAvPIA['user_id']=$AA_AAAAAA['user_id'];
            $Fd1zAvPIA['item_type']=65;
            $Fd1zAvPIA['item_id']=$AA_AAAAAA['id'];
            $Fd1zAvPIA['createtime']=$Fd1zAvPvPI9;
            unset($Fd1tII8);
            $Fd1tII8=Db::name("bbfx_money_log")->where($Fd1zAvPIA)->find();
            $AA_AAAA__=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$AA_AA_AAA;
            $AA_AAAA_A=$Fd1tII8;
            $Fd1U=empty($AA_AAAA__);
            if ($Fd1U) {
                unset($Fd1tII8);
                $Fd1tII8=$AA_AAAAAA['id'];
                $AA_AA_AAA['id']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AAAAAA['user_id'];
                $AA_AA_AAA['user_id']=$Fd1tII8;
                unset($Fd1tII8);
                $Fd1tII8=$AA_AAAAAA['type'];
                $AA_AA_AAA['type']=$Fd1tII8;
                $Fd1I8=$AA_AAAAAA['type']==1;
                if ($Fd1I8) {
                    unset($Fd1tII8);
                    $Fd1tII8=User::setUserMoney($AA_AAAAAA['user_id'],$AAA_____A,1,65,$AA_AAA___,$AA_AA_AAA,$AA_AAA__A);
                    $AA_AAAAA_=$Fd1tII8;
                    goto L91647;
                }
                unset($Fd1tII8);
                $Fd1tII8=User::setUserMoney($AA_AAAAAA['user_id'],$AAA_____A,2,65,$AA_AAA___,$AA_AA_AAA,$AA_AAA__A);
                $AA_AAAAA_=$Fd1tII8;
                L91647:
                self::addReleaseLog($AA_AAAAAA['user_id'],$AAA_____A,$AA_AAAAAA['type'],0,65,$AA_AAAAAA['id'],1);
                $Fd1I8=$AAA_____A>0;
                $Fd1IA=(bool)$Fd1I8;
                if ($Fd1IA) {
                    $Fd1I9=$AA_A_AAAA['release_method']!=3;
                    $Fd1IA=(bool)$Fd1I9;
                }
                if(!($Fd1IA))goto L92360;
                unset($Fd1tII8);
                $Fd1tII8=$AAA______;
                $AA_AAAAAA['sdate']=$Fd1tII8;
                self::zhituiAccelerate($AA_AAAAAA,$AAA_____A);
                self::jiandanAccelerate($AA_AAAAAA,$AAA_____A);
                self::pingjiAccelerate($AA_AAAAAA,$AAA_____A);
            }
            L92360:
            if ($AA_AAAAA_) {
                $Fd1zAvPI8=array();
                $Fd1zAvPI8['id']=$AA_AAAAAA['id'];
                Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($AA_AAAA_A);
                goto L92803;
            }
            $Fd1zAvPI8=array();
            $Fd1zAvPI8['id']=$AA_AAAAAA['id'];
            $Fd1zAvPI9=array();
            $Fd1zAvPI9['sdate']=$AAA______;
            Db::name("bbfx_sreturn_user")->where($Fd1zAvPI8)->update($Fd1zAvPI9);
        }
        L92803:
        return;
}public static function isTodayComplete($AAA____AA)
{
        $__xend_args=array($AAA____AA)+func_get_args();
        $AAA____AA=$__xend_args[0];
        unset($Fd1tII8);
        $Fd1tII8=self::getSet();
        $AAA____A_=$Fd1tII8;
        $Fd1I8=$AAA____A_['sign_release']==0;
        if ($Fd1I8) {
            return true;
        }
        $Fd1I8=$AAA____A_['sign_release']==1;
        $Fd1I9=(bool)$Fd1I8;
        if ($Fd1I9) {
            $Fd1I9=(bool)Signin::isTodaySign($AAA____AA);
        }
        if ($Fd1I9) {
            return true;
        }
        $Fd1I8=$AAA____A_['sign_release']==2;
        $Fd1I9=(bool)$Fd1I8;
        if ($Fd1I9) {
            $Fd1I9=(bool)User::isTodayShare($AAA____AA);
        }
        if ($Fd1I9) {
            return true;
        }
        return false;
}public static function zhituiJiasuAccelerate($AAA_A_A__,$AAA_A_A_A,$AAA_A_AA_)
{
        $__xend_args=array($AAA_A_A__,$AAA_A_A_A,$AAA_A_AA_)+func_get_args();
        $AAA_A_A__=$__xend_args[0];
        $AAA_A_A_A=$__xend_args[1];
        $AAA_A_AA_=$__xend_args[2];
        return __json(0,'已废弃');
}public static function zhituiAccelerate($AAAA__AA_,$AAAA__AAA)
{
        $__xend_args=array($AAAA__AA_,$AAAA__AAA)+func_get_args();
        $AAAA__AA_=$__xend_args[0];
        $AAAA__AAA=$__xend_args[1];
        return __json(0,'已废弃');
}public static function jiandanAccelerate($AAAAA_AAA,$AAAAAA___,$AAAAAA__A=[],$AAAAAA_A_=[],$AAAAAA_AA=[],$AAAAAAA__=0)
{
        $__xend_args=array($AAAAA_AAA,$AAAAAA___,$AAAAAA__A,$AAAAAA_A_,$AAAAAA_AA,$AAAAAAA__)+func_get_args();
        $AAAAA_AAA=$__xend_args[0];
        $AAAAAA___=$__xend_args[1];
        $AAAAAA__A=$__xend_args[2];
        $AAAAAA_A_=$__xend_args[3];
        $AAAAAA_AA=$__xend_args[4];
        $AAAAAAA__=$__xend_args[5];
        return __json(0,'已废弃');
}public static function pingjiAccelerate($A_____AAA_,$A_____AAAA)
{
        $__xend_args=array($A_____AAA_,$A_____AAAA)+func_get_args();
        $A_____AAA_=$__xend_args[0];
        $A_____AAAA=$__xend_args[1];
        return __json(0,'已废弃');
}public static function addReleaseLog($A____A__AA,$A____A_A__,$A____A_A_A,$A____A_AA_,$A____A_AAA,$A____AA___,$A____AA__A=1,$A____AA_A_=[])
{
        $__xend_args=array($A____A__AA,$A____A_A__,$A____A_A_A,$A____A_AA_,$A____A_AAA,$A____AA___,$A____AA__A,$A____AA_A_)+func_get_args();
        $A____A__AA=$__xend_args[0];
        $A____A_A__=$__xend_args[1];
        $A____A_A_A=$__xend_args[2];
        $A____A_AA_=$__xend_args[3];
        $A____A_AAA=$__xend_args[4];
        $A____AA___=$__xend_args[5];
        $A____AA__A=$__xend_args[6];
        $A____AA_A_=$__xend_args[7];
        $Fd1zAI8=array();
        $Fd1zAI8['uniacid']=UNIACID;
        $Fd1zAI8['type']=$A____A_A_A;
        $Fd1zAI8['itype']=$A____A_AA_;
        $Fd1zAI8['mtype']=$A____A_AAA;
        $Fd1zAI8['user_id']=$A____A__AA;
        $Fd1zAI8['pid']=$A____AA___;
        $Fd1zAI8['money']=$A____A_A__;
        $Fd1zAI8['status']=$A____AA__A;
        $Fd1zAI8['info']=iserializer($A____AA_A_);
        $Fd1zAI8['createtime']=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A____A____=$Fd1tII8;
        if ($A____AA__A==1) {
            unset($Fd1tII8);
            $Fd1tII8=time();
            $A____A____['dztime']=$Fd1tII8;
        }
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[1270]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[1270]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[1270]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1270]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1270]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1270]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=1270;
        $GLOBALS["Ox9250"]="Fd1Tex11a";
        $GLOBALS["Ox9658"]="0xT_____4";
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_release_log")->insertGetId($A____A____);
        $A____A___A=$Fd1tII8;
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[1270];
        $GLOBALS["Ox9250"]=$Ox9591[1270];
        $GLOBALS["Ox9658"]=$Ox3350[1270];
        $Fd1U=isset($Fd1Rtx11ax);
        if ($Fd1U) {
            return $Fd1Rtx11a;
        }
        $Fd1U=isset($Fd1Trx11a);
        if ($Fd1U) {
            throw $Fd1Trx11a;
        }
        $Fd1U=isset($Fd1Tex11a);
        if ($Fd1U) {
            $Fd1Tex11ax=1;
            throw $Fd1Tex11a;
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['id']=$A____A___A;
        return __json(1,'操作成功',$Fd1zAvPI8);
}public static function addLog($A____AAAA_,$A____AAAAA,$A___A_____,$A___A____A,$A___A___A_)
{
        $__xend_args=array($A____AAAA_,$A____AAAAA,$A___A_____,$A___A____A,$A___A___A_)+func_get_args();
        $A____AAAA_=$__xend_args[0];
        $A____AAAAA=$__xend_args[1];
        $A___A_____=$__xend_args[2];
        $A___A____A=$__xend_args[3];
        $A___A___A_=$__xend_args[4];
        $Fd1zAI8=array();
        $Fd1zAI8['uniacid']=UNIACID;
        $Fd1zAI8['type']=$A____AAAA_;
        $Fd1zAI8['itype']=$A____AAAAA;
        $Fd1zAI8['user_id']=$A___A_____;
        $Fd1zAI8['pid']=$A___A___A_;
        $Fd1zAI8['money']=$A___A____A;
        $Fd1zAI8['createtime']=time();
        unset($Fd1tII8);
        $Fd1tII8=$Fd1zAI8;
        $A____AA_AA=$Fd1tII8;
        $Fd1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Fd1GiWq)) {
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox6070"];
            $Ox4215[1288]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9250"];
            $Ox9591[1288]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=$GLOBALS["Ox9658"];
            $Ox3350[1288]=$Fd1tII8;
        } else {
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox4215[1288]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox9591[1288]=$Fd1tII8;
            unset($Fd1tII8);
            $Fd1tII8=null;
            $Ox3350[1288]=$Fd1tII8;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=1288;
        $GLOBALS["Ox9250"]="Fd1Tex11s";
        $GLOBALS["Ox9658"]="0xT_____5";
        unset($Fd1tII8);
        $Fd1tII8=Db::name("bbfx_sreturn_log")->insertGetId($A____AA_AA);
        $A____AAA__=$Fd1tII8;
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[1288];
        $GLOBALS["Ox9250"]=$Ox9591[1288];
        $GLOBALS["Ox9658"]=$Ox3350[1288];
        $Fd1U=isset($Fd1Rtx11sx);
        if ($Fd1U) {
            return $Fd1Rtx11s;
        }
        $Fd1U=isset($Fd1Trx11s);
        if ($Fd1U) {
            throw $Fd1Trx11s;
        }
        $Fd1U=isset($Fd1Tex11s);
        if ($Fd1U) {
            $Fd1Tex11sx=1;
            throw $Fd1Tex11s;
        }
        $Fd1zAvPI8=array();
        $Fd1zAvPI8['id']=$A____AAA__;
        return __json(1,'操作成功',$Fd1zAvPI8);
}
}
