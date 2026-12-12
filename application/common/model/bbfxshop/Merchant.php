<?php
// decompiled from Merchant.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Merchant extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Lb3tIGC);
        $Lb3tIGC=$_W['base'];
        $AA_AAA=$Lb3tIGC;
        if (empty($AA_AAA)) {
            unset($Lb3tIGC);
            $Lb3tIGC=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_AAA=$Lb3tIGC;
        }
        if (!in_array('merchant',(array)$AA_AAA['pay_plugin'])) {
            $Lb3zAGC=array();
            return $Lb3zAGC;
        }
        unset($Lb3tIGC);
        $Lb3tIGC=$AA_AAA['orderset'];
        $AA_AAA['merchant']['orderset']=$Lb3tIGC;
        return ($AA_AAA['merchant'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        $Lb3BuEt16=array();
        $Lb3BuEt16[]=17;
        $Lb3BuEt16[]=10;
        $Lb3BuEt16[]=17;
        $Lb3BuEt16[]=4;
        $Lb3BuEt16[]=2;
        unset($Lb3tIGC);
        $Lb3tIGC=self::getSet();
        $AAA___=$Lb3tIGC;
        $Lb3OiRy5=4927;
        $Lb3GC=$AAA___['daozhang_type']!=1;
        if ($Lb3GC) {
            $Lb3OiRy5=$Lb3BuEt16[0]*$Lb3BuEt16[2];
        }
        $Lb3GC=13*15;
        $Lb3GD=$Lb3GC+94;
        $Lb3GE=$Lb3OiRy5==$Lb3GD;
        unset($Lb3tIGC);
        $Lb3tIGC=max(0,$AAA___['orderset']['after_sales_day']);
        $AAA__A=$Lb3tIGC;
        $Lb3GC=$AAA__A*86400;
        $Lb3GD=time()-$Lb3GC;
        unset($Lb3tIGE);
        $Lb3tIGE=$Lb3GD;
        $AAA_A_=$Lb3tIGE;
        $Lb3GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Lb3GiWq)) {
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox6070"];
            $Ox4215[13]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox9250"];
            $Ox9591[13]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox9658"];
            $Ox3350[13]=$Lb3tIGC;
        } else {
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox4215[13]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox9591[13]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox3350[13]=$Lb3tIGC;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=13;
        $GLOBALS["Ox9250"]="Lb3Texd";
        $GLOBALS["Ox9658"]="0xT_____0";
        $Lb3OiRy7=4925;
        $Lb3GC=$AAA___['daozhang_type']==1;
        if ($Lb3GC) {
            $Lb3OiRy7=$Lb3BuEt16[0]*$Lb3BuEt16[3];
            goto L3032;
        }
        $Lb3OiRy7=$Lb3BuEt16[2]*$Lb3BuEt16[3];
        $Lb3OiRy7=$Lb3OiRy7+2911;
        L3032:
        $Lb3GC=1*13;
        $Lb3GD=$Lb3GC+55;
        $Lb3GE=$Lb3OiRy7==$Lb3GD;
        if ($Lb3GE) {
            $Lb3zAvPvPGC=array();
            $Lb3zAvPvPGC[]='>';
            $Lb3zAvPvPGC[]=0;
            $Lb3zAvPvPvPGD=array();
            $Lb3zAvPvPvPGD[]=0;
            $Lb3zAvPvPvPGD[]=1;
            $Lb3zAvPvPGE=array();
            $Lb3zAvPvPGE[]='in';
            $Lb3zAvPvPGE[]=$Lb3zAvPvPvPGD;
            $Lb3zAvPvPGF=array();
            $Lb3zAvPvPGF[]='<=';
            $Lb3zAvPvPGF[]=$AAA_A_;
            $Lb3zAvPGG=array();
            $Lb3zAvPGG['uniacid']=UNIACID;
            $Lb3zAvPGG['mid']=$Lb3zAvPvPGC;
            $Lb3zAvPGG['is_pay']=1;
            $Lb3zAvPGG['status']=3;
            $Lb3zAvPGG['jiesuan_status']=$Lb3zAvPvPGE;
            $Lb3zAvPGG['completetime']=$Lb3zAvPvPGF;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGG)->select();
            $AAA_AA=$Lb3tIGC;
            goto L4522;
        }
        $Lb3GC=17*5;
        $Lb3GD=$Lb3GC+2894;
        $Lb3GE=$Lb3OiRy7==$Lb3GD;
        if ($Lb3GE) {
            $Lb3zAvPvPGC=array();
            $Lb3zAvPvPGC[]='>';
            $Lb3zAvPvPGC[]=0;
            $Lb3zAvPvPvPGD=array();
            $Lb3zAvPvPvPGD[]=0;
            $Lb3zAvPvPvPGD[]=1;
            $Lb3zAvPvPGE=array();
            $Lb3zAvPvPGE[]='in';
            $Lb3zAvPvPGE[]=$Lb3zAvPvPvPGD;
            $Lb3zAvPGF=array();
            $Lb3zAvPGF['uniacid']=UNIACID;
            $Lb3zAvPGF['mid']=$Lb3zAvPvPGC;
            $Lb3zAvPGF['is_pay']=1;
            $Lb3zAvPGF['status']=3;
            $Lb3zAvPGF['jiesuan_status']=$Lb3zAvPvPGE;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGF)->select();
            $AAA_AA=$Lb3tIGC;
        }
        L4522:
        $Lb3GC=!empty($AAA_AA);
        if ($Lb3GC) {
            unset($Lb3Ec1);
            $Lb3Ec1=array();
            foreach($AAA_AA as $AAAA__=>$AAAA_A){$Lb3Ec1[$AAAA__]=$AAAA_A;};
            $Lb31i=0;
            L4905:
            $Lb3GC=$Lb31i<count($Lb3Ec1);
            if(!($Lb3GC))goto L5885;
            unset($Lb3tIGC);
            $Lb3tIGC=array_keys($Lb3Ec1);
            $AAAA__=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$AAAA__[$Lb31i];
            $AAAA__=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Lb3Ec1[$AAAA__];
            $AAAA_A=$Lb3tIGC;
            self::settlementOrder($AAAA_A);
            $Lb31i=$Lb31i+1;
            goto L4905;
        }
        L5885:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[13];
        $GLOBALS["Ox9250"]=$Ox9591[13];
        $GLOBALS["Ox9658"]=$Ox3350[13];
        $Lb3U=isset($Lb3Rtxdx);
        if ($Lb3U) {
            return $Lb3Rtxd;
        }
        $Lb3U=isset($Lb3Trxd);
        if ($Lb3U) {
            throw $Lb3Trxd;
        }
        $Lb3U=isset($Lb3Texd);
        if ($Lb3U) {
            $Lb3Texdx=1;
            throw $Lb3Texd;
        }
        return true;
}public static function checkApplyCondition($A_A___A)
{
        $__xend_args=array($A_A___A)+func_get_args();
        $A_A___A=$__xend_args[0];
        $Lb3BuEt17=array();
        $Lb3BuEt17[]=5;
        $Lb3BuEt17[]=5;
        $Lb3BuEt17[]=18;
        $Lb3BuEt17[]=14;
        $Lb3BuEt17[]=20;
        unset($Lb3tIGC);
        $Lb3tIGC=self::getSet();
        $AAAAAA=$Lb3tIGC;
        $Lb3GC=$AAAAAA['status']!=1;
        if ($Lb3GC) {
            return __json(0,'未开启商户功能');
        }
        unset($Lb3tIGC);
        $Lb3tIGC=$AAAAAA['apply_condition'];
        $A______=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=$AAAAAA['apply_condition_type'];
        $A_____A=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=User::getInfo($A_A___A);
        $A____A_=$Lb3tIGC;
        $Lb3U=empty($A____A_);
        if ($Lb3U) {
            return __json(0,'用户信息错误');
        }
        $Lb3OiRy59=8019;
        $Lb3GC=$A_____A==1;
        if ($Lb3GC) {
            $Lb3OiRy59=$Lb3BuEt17[4]*$Lb3BuEt17[2];
            goto L8336;
        }
        $Lb3GC=$A_____A==2;
        if ($Lb3GC) {
            $Lb3OiRy59=$Lb3BuEt17[3]*$Lb3BuEt17[1];
            goto L8336;
        }
        $Lb3GC=$A_____A==3;
        if ($Lb3GC) {
            $Lb3OiRy59=$Lb3BuEt17[1]*$Lb3BuEt17[3];
            $Lb3OiRy59=2239+$Lb3OiRy59;
            goto L8336;
        }
        $Lb3GC=$A_____A==4;
        if ($Lb3GC) {
            $Lb3OiRy59=$Lb3BuEt17[1]*$Lb3BuEt17[2];
            goto L8336;
        }
        $Lb3GC=$A_____A==5;
        if ($Lb3GC) {
            $Lb3OiRy59=$Lb3BuEt17[4]*$Lb3BuEt17[3];
        }
        L8336:
        $Lb3GC=12*7;
        $Lb3GD=$Lb3GC+196;
        $Lb3GE=$Lb3OiRy59==$Lb3GD;
        if ($Lb3GE) {
            unset($Lb3tIGC);
            $Lb3tIGC=intval($A______['consumption_amount']);
            $A__AAAA=$Lb3tIGC;
            $Lb3GC=$A__AAAA>0;
            if(!($Lb3GC))goto L14162;
            $Lb3zAvPvPvPGC=array();
            $Lb3zAvPvPvPGC[]=-1;
            $Lb3zAvPvPvPGC[]=2;
            $Lb3zAvPvPGD=array();
            $Lb3zAvPvPGD[]='in';
            $Lb3zAvPvPGD[]=$Lb3zAvPvPvPGC;
            $Lb3zAvPGE=array();
            $Lb3zAvPGE['uniacid']=UNIACID;
            $Lb3zAvPGE['is_pay']=1;
            $Lb3zAvPGE['user_id']=$A____A_['id'];
            $Lb3zAvPGE['refund_status']=$Lb3zAvPvPGD;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGE)->sum("price");
            $A_A____=$Lb3tIGC;
            $Lb3GC=$A_A____<$A__AAAA;
            if(!($Lb3GC))goto L14162;
            return __json(0,'未完成指定消费金额');
            goto L14162;
        }
        $Lb3GC=10*7;
        $Lb3GD=$Lb3GC-0;
        $Lb3GE=$Lb3OiRy59==$Lb3GD;
        if ($Lb3GE) {
            unset($Lb3tIGC);
            $Lb3tIGC=$A______['zhitui_level'];
            $A___A_A=$Lb3tIGC;
            $Lb3GC=!empty($A___A_A);
            if(!($Lb3GC))goto L14162;
            unset($Lb3tIGC);
            $Lb3tIGC=true;
            $A___AA_=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=FenxiaoLevel::getLevels();
            $A___AAA=$Lb3tIGC;
            unset($Lb3Ec1);
            $Lb3Ec1=array();
            foreach($A___AAA as $A__A___=>$A__A__A){$Lb3Ec1[$A__A___]=$A__A__A;};
            $Lb31i=0;
            L9882:
            $Lb3GC=$Lb31i<count($Lb3Ec1);
            if ($Lb3GC) {
                unset($Lb3tIGC);
                $Lb3tIGC=array_keys($Lb3Ec1);
                $A__A___=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$A__A___[$Lb31i];
                $A__A___=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$Lb3Ec1[$A__A___];
                $A__A__A=$Lb3tIGC;
                $Lb3vPvPGC='level' . $A__A__A['id'];
                unset($Lb3tIGD);
                $Lb3tIGD=intval($A___A_A[$Lb3vPvPGC]);
                unset($Lb3tIGC);
                $Lb3tIGC=$Lb3tIGD;
                $A__A_A_=$Lb3tIGC;
                $Lb3GC=$A__A_A_>0;
                if ($Lb3GC) {
                    $Lb3zAvPGC=array();
                    $Lb3zAvPGC['uniacid']=UNIACID;
                    $Lb3zAvPGC['sup_uid']=$A____A_['id'];
                    $Lb3zAvPGC['level']=$A__A__A['id'];
                    $Lb3zAvPGC['is_distributor']=1;
                    $Lb3zAvPGC['distributor_status']=1;
                    unset($Lb3tIGC);
                    $Lb3tIGC=Db::name("bbfx_user")->where($Lb3zAvPGC)->count();
                    $A__A_AA=$Lb3tIGC;
                    $Lb3GC=$A__A_AA<$A__A_A_;
                    if(!($Lb3GC))goto L11176;
                    unset($Lb3tIGC);
                    $Lb3tIGC=false;
                    $A___AA_=$Lb3tIGC;
                }
                L11176:
                $Lb3GC=!$A___AA_;
                if(!($Lb3GC))goto L11368;
                goto L11414;
                L11368:
                $Lb31i=$Lb31i+1;
                goto L9882;
            }
            L11414:
            $Lb3GC=!$A___AA_;
            if(!($Lb3GC))goto L14162;
            return __json(0,'未完成推荐指定等级用户');
            goto L14162;
        }
        $Lb3GC=1*11;
        $Lb3GD=$Lb3GC+349;
        $Lb3GE=$Lb3OiRy59==$Lb3GD;
        if ($Lb3GE) {
            $Lb3GC=!empty($A______['goods']);
            if(!($Lb3GC))goto L14162;
            unset($Lb3tIGC);
            $Lb3tIGC=explode(",",$A______['goods']);
            $A____AA=$Lb3tIGC;
            $Lb3zAvPvPvPGC=array();
            $Lb3zAvPvPvPGC[]=-1;
            $Lb3zAvPvPvPGC[]=2;
            $Lb3zAvPvPGD=array();
            $Lb3zAvPvPGD[]='in';
            $Lb3zAvPvPGD[]=$Lb3zAvPvPvPGC;
            $Lb3zAvPvPGE=array();
            $Lb3zAvPvPGE[]='in';
            $Lb3zAvPvPGE[]=$A____AA;
            $Lb3zAvPGF=array();
            $Lb3zAvPGF['o.uniacid']=UNIACID;
            $Lb3zAvPGF['o.is_pay']=1;
            $Lb3zAvPGF['o.user_id']=$A____A_['id'];
            $Lb3zAvPGF['o.refund_status']=$Lb3zAvPvPGD;
            $Lb3zAvPGF['og.goods_id']=$Lb3zAvPvPGE;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")->where($Lb3zAvPGF)->field("o.id")->find();
            $A___A__=$Lb3tIGC;
            $Lb3U=empty($A___A__);
            if(!($Lb3U))goto L14162;
            return __json(0,'未购买指定商品');
            goto L14162;
        }
        $Lb3GC=17*15;
        $Lb3GD=$Lb3GC+2054;
        $Lb3GE=$Lb3OiRy59==$Lb3GD;
        if ($Lb3GE) {
            unset($Lb3tIGC);
            $Lb3tIGC=intval($A______['zhitui_user']);
            $A__AA__=$Lb3tIGC;
            $Lb3GC=$A__AA__>0;
            if(!($Lb3GC))goto L14162;
            $Lb3zAvPGC=array();
            $Lb3zAvPGC['uniacid']=UNIACID;
            $Lb3zAvPGC['sup_uid']=$A____A_['id'];
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_user")->where($Lb3zAvPGC)->count();
            $A__A_AA=$Lb3tIGC;
            $Lb3GC=$A__A_AA<$A__AA__;
            if(!($Lb3GC))goto L14162;
            return __json(0,'未完成推荐指定数量用户');
            goto L14162;
        }
        $Lb3GC=11*3;
        $Lb3GD=$Lb3GC+57;
        $Lb3GE=$Lb3OiRy59==$Lb3GD;
        if ($Lb3GE) {
            unset($Lb3tIGC);
            $Lb3tIGC=intval($A______['team']);
            $A__AA_A=$Lb3tIGC;
            $Lb3GC=$A__AA_A>0;
            if(!($Lb3GC))goto L14162;
            unset($Lb3tIGC);
            $Lb3tIGC=FenxiaoUser::getAllDown($A____A_['id']);
            $A__AAA_=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=intval(count($A__AAA_['ids']));
            $A__A_AA=$Lb3tIGC;
            $Lb3GC=$A__A_AA<$A__AA_A;
            if(!($Lb3GC))goto L14162;
            return __json(0,'团队未达到指定人数');
        }
        L14162:
        return __json(1,'操作成功');
}public static function settlementOrder($A_AAA__)
{
        $__xend_args=array($A_AAA__)+func_get_args();
        $A_AAA__=$__xend_args[0];
        $Lb3BuEt18=array();
        $Lb3BuEt18[]=2;
        $Lb3BuEt18[]=20;
        $Lb3BuEt18[]=7;
        $Lb3BuEt18[]=14;
        $Lb3BuEt18[]=8;
        $Lb3U=is_array($A_AAA__);
        if ($Lb3U) {
            unset($Lb3tIGC);
            $Lb3tIGC=$A_AAA__;
            $A_A__A_=$Lb3tIGC;
        } else {
            $Lb3zAvPvPGC=array();
            $Lb3zAvPvPGC[]='>';
            $Lb3zAvPvPGC[]=0;
            $Lb3zAvPGD=array();
            $Lb3zAvPGD['id']=intval($A_AAA__);
            $Lb3zAvPGD['is_pay']=1;
            $Lb3zAvPGD['mid']=$Lb3zAvPvPGC;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGD)->find();
            $A_A__A_=$Lb3tIGC;
        }
        $Lb3U=empty($A_A__A_);
        if ($Lb3U) {
            return __json(0,'订单不存在');
        }
        $Lb3GC=$A_A__A_['status']!=3;
        if ($Lb3GC) {
            return __json(0,'订单未完成');
        }
        $Lb3GC=$A_A__A_['refund_status']==1;
        if ($Lb3GC) {
            return __json(0,'订单已退款，不能结算');
        }
        $Lb3GC=$A_A__A_['pintuan_miandan_status']==1;
        if ($Lb3GC) {
            return __json(0,'订单拼团拼中免单，不能结算');
        }
        unset($Lb3tIGC);
        $Lb3tIGC=self::getSet();
        $A_A__AA=$Lb3tIGC;
        $Lb3GC=$A_A__A_['jiesuan_status']==2;
        if ($Lb3GC) {
            return __json(0,'订单金额已到账');
        }
        unset($Lb3tIGC);
        $Lb3tIGC=self::getInfo($A_A__A_['mid']);
        $A_A_A__=$Lb3tIGC;
        $Lb3U=empty($A_A_A__);
        if ($Lb3U) {
            return __json(0,'商户信息错误');
        }
        unset($Lb3tIGC);
        $Lb3tIGC=$A_A_A__['commission_rate'];
        $A_A_A_A=$Lb3tIGC;
        $Lb3OiRy95=8014;
        $Lb3GC=$A_A__A_['jiesuan_status']==1;
        $Lb3GG=(bool)$Lb3GC;
        if (!$Lb3GG) {
            $Lb3GD=$A_A__A_['jiesuan_status']==0;
            $Lb3GF=(bool)$Lb3GD;
            if ($Lb3GF) {
                $Lb3GE=$A_A__AA['daozhang_type']==0;
                $Lb3GF=(bool)$Lb3GE;
            }
            $Lb3GG=(bool)$Lb3GF;
        }
        if ($Lb3GG) {
            $Lb3OiRy95=$Lb3BuEt18[4]*$Lb3BuEt18[1];
            goto L17939;
        }
        $Lb3OiRy95=$Lb3BuEt18[4]*$Lb3BuEt18[1];
        $Lb3OiRy95=5408+$Lb3OiRy95;
        L17939:
        $Lb3GC=19*9;
        $Lb3GD=$Lb3GC+5397;
        $Lb3GE=$Lb3OiRy95==$Lb3GD;
        if ($Lb3GE) {
            $Lb3zAvPGC=array();
            $Lb3zAvPGC['id']=$A_A__A_['id'];
            $Lb3zAvPGC['jiesuan_status']=0;
            $Lb3zAvPGD=array();
            $Lb3zAvPGD['jiesuan_status']=1;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGC)->update($Lb3zAvPGD);
            $A_A_AA_=$Lb3tIGC;
            if (empty($A_A_AA_)) {
                return __json(0,'订单结算失败');
            }
            return __json(1,'操作成功2');
        }
        $Lb3GC=3*8;
        $Lb3GD=$Lb3GC+136;
        $Lb3GE=$Lb3OiRy95==$Lb3GD;
        if ($Lb3GE) {
            if (isset($GLOBALS["Ox6070"])) {
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox6070"];
                $Ox4215[173]=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox9250"];
                $Ox9591[173]=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox9658"];
                $Ox3350[173]=$Lb3tIGC;
                goto L19235;
            }
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox4215[173]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox9591[173]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox3350[173]=$Lb3tIGC;
            L19235:
            unset($Lb3tIGC);
            $Lb3tIGC=1;
            $Ox5140=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=173;
            $GLOBALS["Ox6070"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC="Lb3Tex4x";
            $GLOBALS["Ox9250"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC="0xT_____1";
            $GLOBALS["Ox9658"]=$Lb3tIGC;
            Db::startTrans();
            $Lb3zAvPvPvPGC=array();
            $Lb3zAvPvPvPGC[]=0;
            $Lb3zAvPvPvPGC[]=1;
            $Lb3zAvPvPGD=array();
            $Lb3zAvPvPGD[]='in';
            $Lb3zAvPvPGD[]=$Lb3zAvPvPvPGC;
            $Lb3zAvPGE=array();
            $Lb3zAvPGE['id']=$A_A__A_['id'];
            $Lb3zAvPGE['jiesuan_status']=$Lb3zAvPvPGD;
            $Lb3zAvPGF=array();
            $Lb3zAvPGF['jiesuan_status']=2;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_order")->where($Lb3zAvPGE)->update($Lb3zAvPGF);
            $A_A_AA_=$Lb3tIGC;
            $Lb3U=empty($A_A_AA_);
            if ($Lb3U) {
                $Lb3GC=new \Exception("订单结算失败");
                $Lb3Tex4x=$Lb3GC;
                goto L21877;
            }
            unset($Lb3tIGC);
            $Lb3tIGC=round($A_A__A_['price'],2);
            $A_A_AAA=$Lb3tIGC;
            $Lb3zAvPvPGC=array();
            $Lb3zAvPvPGC[]='<>';
            $Lb3zAvPvPGC[]=46;
            $Lb3zAvPGD=array();
            $Lb3zAvPGD['order_id']=$A_A__A_['id'];
            $Lb3zAvPGD['status']=1;
            $Lb3zAvPGD['is_daozhang']=1;
            $Lb3zAvPGD['type']=$Lb3zAvPvPGC;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_fenxiao_order")->where($Lb3zAvPGD)->sum('money');
            $A_AA___=$Lb3tIGC;
            $Lb3GC=max(0,round($A_A_A__['pt_commission'],2))/100;
            $Lb3GD=$Lb3GC*$A_A__A_['price'];
            unset($Lb3tIGE);
            $Lb3tIGE=$Lb3GD;
            unset($Lb3tIGC);
            $Lb3tIGC=$Lb3tIGE;
            $A_AA__A=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$A_AA__A;
            $A_A__A_['pt_commission']=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$A_AA___;
            $A_A__A_['user_commission']=$Lb3tIGC;
            $Lb3GC=$A_AA___+$A_AA__A;
            $Lb3GC=$A_A_AAA-$Lb3GC;
            unset($Lb3tIGD);
            $Lb3tIGD=$Lb3GC;
            $A_A_AAA=$Lb3tIGD;
            $Lb3nWGD=$A_A_AAA;
            unset($Lb3tIGC);
            $Lb3tIGC=round($A_A_AAA,2);
            $A_A_AAA=$Lb3tIGC;
            $Lb3GC=$A_A_AAA>0;
            if ($Lb3GC) {
                unset($Lb3tIGC);
                $Lb3tIGC=self::setUserMoney($A_A__A_['mid'],$A_A_AAA,1,1,"订单结算",$A_A__A_);
                $A_A_AA_=$Lb3tIGC;
                $Lb3GC=$A_A_AA_['code']!=1;
                if(!($Lb3GC))goto L21759;
                $Lb3GC=new \Exception($A_A_AA_['message']);
                $Lb3Tex4x=$Lb3GC;
                goto L21877;
            }
            L21759:
            unset($Lb3tIGC);
            $Lb3tIGC=__json(1,"操作成功1");
            $A_AA_A_=$Lb3tIGC;
            Db::commit();
            goto L22501;
            L21877:
            unset($Ox5140);
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox4215[173];
            $GLOBALS["Ox6070"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox9591[173];
            $GLOBALS["Ox9250"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox3350[173];
            $GLOBALS["Ox9658"]=$Lb3tIGC;
            $Lb3GC=$Lb3Tex4x instanceof \Exception;
            if ($Lb3GC) {
                unset($Lb3tIGC);
                $Lb3tIGC=$Lb3Tex4x;
                $A_AA_AA=$Lb3tIGC;
                unset($Lb3Tex4x);
                Db::rollback();
                unset($Lb3tIGC);
                $Lb3tIGC=__json(0,$A_AA_AA->getMessage());
                $A_AA_A_=$Lb3tIGC;
            }
            L22501:
            unset($Ox5140);
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox4215[173];
            $GLOBALS["Ox6070"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox9591[173];
            $GLOBALS["Ox9250"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox3350[173];
            $GLOBALS["Ox9658"]=$Lb3tIGC;
            $Lb3U=isset($Lb3Rtx4xx);
            if ($Lb3U) {
                return $Lb3Rtx4x;
            }
            $Lb3U=isset($Lb3Trx4x);
            if ($Lb3U) {
                throw $Lb3Trx4x;
            }
            $Lb3U=isset($Lb3Tex4x);
            if ($Lb3U) {
                $Lb3Tex4xx=1;
                throw $Lb3Tex4x;
            }
            return $A_AA_A_;
        }
        return;
}public static function setSupCommission($AA__A__,$AA__A_A)
{
        $__xend_args=array($AA__A__,$AA__A_A)+func_get_args();
        $AA__A__=$__xend_args[0];
        $AA__A_A=$__xend_args[1];
        $Lb3GC=(bool)empty($AA__A__);
        if (!$Lb3GC) {
            $Lb3GC=(bool)empty($AA__A_A);
        }
        $Lb3GE=(bool)$Lb3GC;
        if (!$Lb3GE) {
            $Lb3GD=$AA__A__['mid']<=0;
            $Lb3GE=(bool)$Lb3GD;
        }
        if ($Lb3GE) {
            return false;
        }
        unset($Lb3tIGC);
        $Lb3tIGC=self::getInfo($AA__A__['mid']);
        $A_AAA_A=$Lb3tIGC;
        $Lb3U=empty($A_AAA_A);
        if ($Lb3U) {
            return false;
        }
        unset($Lb3tIGC);
        $Lb3tIGC=round($A_AAA_A['sup_commission'],2);
        $A_AAAA_=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=User::getInfo($A_AAA_A['sup_uid']);
        $A_AAAAA=$Lb3tIGC;
        $Lb3GD=(bool)empty($A_AAAAA);
        $Lb3GE=!$Lb3GD;
        if ($Lb3GE) {
            $Lb3GC=$A_AAAA_<=0;
            $Lb3GD=(bool)$Lb3GC;
        }
        if ($Lb3GD) {
            return false;
        }
        $Lb3GC=floatval($A_AAAA_)/100;
        $Lb3GD=$Lb3GC*$AA__A_A['real_price'];
        unset($Lb3tIGE);
        $Lb3tIGE=$Lb3GD;
        $AA_____=$Lb3tIGE;
        unset($Lb3tIGC);
        $Lb3tIGC=round($AA_____,2);
        $AA_____=$Lb3tIGC;
        $Lb3GC=$AA_____>0;
        if ($Lb3GC) {
            $Lb3zAGC=array();
            $Lb3zAGC["uniacid"]=UNIACID;
            $Lb3zAGC["user_id"]=$A_AAAAA['id'];
            $Lb3zAGC["order_id"]=$AA__A__['id'];
            $Lb3zAGC["og_id"]=$AA__A_A['id'];
            $Lb3zAGC["goods_id"]=$AA__A_A['goods_id'];
            $Lb3zAGC["xd_uid"]=$AA__A_A['user_id'];
            $Lb3zAGC["money"]=$AA_____;
            $Lb3zAGC["type"]=46;
            $Lb3zAGC["level"]=$A_AAAAA['level'];
            $Lb3zAGC["is_daozhang"]=0;
            $Lb3zAGC["createtime"]=time();
            unset($Lb3tIGC);
            $Lb3tIGC=$Lb3zAGC;
            $AA____A=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=Fenxiao::is_existenceCommission($AA____A['order_id'],$AA____A['og_id'],$AA____A['type'],$AA____A['user_id']);
            $AA___A_=$Lb3tIGC;
            $Lb3U=empty($AA___A_);
            if(!($Lb3U))goto L28224;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox6070"];
                $Ox4215[235]=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox9250"];
                $Ox9591[235]=$Lb3tIGC;
                unset($Lb3tIGC);
                $Lb3tIGC=$GLOBALS["Ox9658"];
                $Ox3350[235]=$Lb3tIGC;
                goto L26776;
            }
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox4215[235]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox9591[235]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox3350[235]=$Lb3tIGC;
            L26776:
            unset($Lb3tIGC);
            $Lb3tIGC=1;
            $Ox5140=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=235;
            $GLOBALS["Ox6070"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC="Lb3Tex6p";
            $GLOBALS["Ox9250"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC="0xT_____2";
            $GLOBALS["Ox9658"]=$Lb3tIGC;
            Db::name("bbfx_fenxiao_order")->insert($AA____A);
            unset($Ox5140);
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox4215[235];
            $GLOBALS["Ox6070"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox9591[235];
            $GLOBALS["Ox9250"]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$Ox3350[235];
            $GLOBALS["Ox9658"]=$Lb3tIGC;
            $Lb3U=isset($Lb3Trx6p);
            if ($Lb3U) {
                throw $Lb3Trx6p;
            }
            $Lb3U=isset($Lb3Tex6p);
            if(!($Lb3U))goto L28224;
            $Lb3Tex6px=1;
            throw $Lb3Tex6p;
        }
        L28224:
        return true;
}public static function getInfo($AA__AAA)
{
        $__xend_args=array($AA__AAA)+func_get_args();
        $AA__AAA=$__xend_args[0];
        $Lb3zAvPGC=array();
        $Lb3zAvPGC["id"]=$AA__AAA;
        unset($Lb3tIGC);
        $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->find();
        $AA__AA_=$Lb3tIGC;
        if (empty($AA__AA_)) {
            return false;
        }
        $Lb3zAGC=array();
        $Lb3zAGC[]=$AA__AA_['province'];
        $Lb3zAGC[]=$AA__AA_['city'];
        $Lb3zAGC[]=$AA__AA_['area'];
        unset($Lb3tIGC);
        $Lb3tIGC=$Lb3zAGC;
        $AA__AA_['region']=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=cdnurl($AA__AA_['logo']);
        $AA__AA_['logo']=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=cdnurls(iunserializer($AA__AA_['images']));
        $AA__AA_['images']=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=cdnurls(iunserializer($AA__AA_['detail_images']));
        $AA__AA_['detail_images']=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=deid($AA__AA_['category_id']);
        $AA__AA_['category_id']=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=deid($AA__AA_['hexiao_user_id']);
        $AA__AA_['hexiao_user_id']=$Lb3tIGC;
        return $AA__AA_;
}public static function syncMainStore($AA_A_AA)
{
        $__xend_args=array($AA_A_AA)+func_get_args();
        $AA_A_AA=$__xend_args[0];
        $Lb3zAvPGC=array();
        $Lb3zAvPGC["id"]=$AA_A_AA;
        unset($Lb3tIGC);
        $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->find();
        $AA_A___=$Lb3tIGC;
        $Lb3U=empty($AA_A___);
        if ($Lb3U) {
            return false;
        }
        $Lb3zAGC=array();
        $Lb3zAGC['uniacid']=$AA_A___['uniacid'];
        $Lb3zAGC['type']=1;
        $Lb3zAGC['mid']=$AA_A___['id'];
        $Lb3zAGC['main']=1;
        $Lb3zAGC['user_id']=$AA_A___['user_id'];
        $Lb3zAGC['category_id']=$AA_A___['category_id'];
        $Lb3zAGC['name']=$AA_A___['name'];
        $Lb3zAGC['logo']=$AA_A___['logo'];
        $Lb3zAGC['realname']=$AA_A___['realname'];
        $Lb3zAGC['mobile']=$AA_A___['mobile'];
        $Lb3zAGC['province']=$AA_A___['province'];
        $Lb3zAGC['city']=$AA_A___['city'];
        $Lb3zAGC['area']=$AA_A___['area'];
        $Lb3zAGC['address']=$AA_A___['address'];
        $Lb3zAGC['yy_time']=$AA_A___['yy_time'];
        $Lb3zAGC['score']=$AA_A___['score'];
        $Lb3zAGC['introduction']=$AA_A___['introduction'];
        $Lb3zAGC['content']=$AA_A___['content'];
        $Lb3zAGC['images']=$AA_A___['images'];
        $Lb3zAGC['status']=1;
        unset($Lb3tIGC);
        $Lb3tIGC=$Lb3zAGC;
        $AA_A__A=$Lb3tIGC;
        $Lb3zAvPGC=array();
        $Lb3zAvPGC["type"]=1;
        $Lb3zAvPGC['main']=1;
        $Lb3zAvPGC['mid']=$AA_A_AA;
        unset($Lb3tIGC);
        $Lb3tIGC=Db::name("bbfx_store")->where($Lb3zAvPGC)->find();
        $AA_A_A_=$Lb3tIGC;
        $Lb3U=empty($AA_A_A_);
        if (!($Lb3U)) {
            unset($Lb3tIGC);
            $Lb3tIGC=time();
            $AA_A__A['createtime']=$Lb3tIGC;
            Db::name("bbfx_store")->insert($AA_A__A);
        } else {
            $Lb3zAvPGC=array();
            $Lb3zAvPGC['id']=$AA_A_A_['id'];
            Db::name("bbfx_store")->where($Lb3zAvPGC)->update($AA_A__A);
        }
        return;
}public static function setUserMoney($AAA_AA_,$AAA_AAA,$AAAA___=0,$AAAA__A=0,$AAAA_A_="",$AAAA_AA=[],$AAAAA__=0)
{
        $__xend_args=array($AAA_AA_,$AAA_AAA,$AAAA___,$AAAA__A,$AAAA_A_,$AAAA_AA,$AAAAA__)+func_get_args();
        $AAA_AA_=$__xend_args[0];
        $AAA_AAA=$__xend_args[1];
        $AAAA___=$__xend_args[2];
        $AAAA__A=$__xend_args[3];
        $AAAA_A_=$__xend_args[4];
        $AAAA_AA=$__xend_args[5];
        $AAAAA__=$__xend_args[6];
        $Lb3BuEt22=array();
        $Lb3BuEt22[]=14;
        $Lb3BuEt22[]=6;
        $Lb3BuEt22[]=6;
        $Lb3BuEt22[]=5;
        $Lb3BuEt22[]=15;
        $Lb3zAvPGC=array();
        $Lb3zAvPGC['id']=$AAA_AA_;
        unset($Lb3tIGC);
        $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->find();
        $AA_AA__=$Lb3tIGC;
        $Lb3U=empty($AA_AA__);
        if ($Lb3U) {
            return __json(0,'商户信息错误');
        }
        unset($Lb3tIGC);
        $Lb3tIGC=floatval($AAA_AAA);
        $AAA_AAA=$Lb3tIGC;
        $Lb3GC=intval($AAAAA__)<=0;
        if ($Lb3GC) {
            unset($Lb3tIGC);
            $Lb3tIGC=time();
            $AAAAA__=$Lb3tIGC;
        }
        $Lb3GiWq=isset($GLOBALS["Ox6070"]);
        if ($Lb3GiWq) {
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox6070"];
            $Ox4215[277]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox9250"];
            $Ox9591[277]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$GLOBALS["Ox9658"];
            $Ox3350[277]=$Lb3tIGC;
        } else {
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox4215[277]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox9591[277]=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=null;
            $Ox3350[277]=$Lb3tIGC;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=277;
        $GLOBALS["Ox9250"]="Lb3Tex7w";
        $GLOBALS["Ox9658"]="0xT_____3";
        Db::startTrans();
        $Lb3OiRy136=3376;
        $Lb3GC=$AAAA___==1;
        if ($Lb3GC) {
            $Lb3OiRy136=$Lb3BuEt22[2]*$Lb3BuEt22[0];
            goto L34587;
        }
        $Lb3OiRy136=$Lb3BuEt22[3]*$Lb3BuEt22[2];
        L34587:
        $Lb3GC=12*17;
        $Lb3GD=$Lb3GC-174;
        $Lb3GE=$Lb3OiRy136==$Lb3GD;
        if ($Lb3GE) {
            $Lb3GC=new \Exception("类型错误");
            $Lb3Tex7w=$Lb3GC;
            goto L37605;
        }
        $Lb3GC=10*2;
        $Lb3GD=$Lb3GC+64;
        $Lb3GE=$Lb3OiRy136==$Lb3GD;
        if ($Lb3GE) {
            $Lb3GC=$AAA_AAA>0;
            if ($Lb3GC) {
                $Lb3zAvPGC=array();
                $Lb3zAvPGC['id']=$AAA_AA_;
                unset($Lb3tIGC);
                $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->setInc("balance",$AAA_AAA);
                $AA_AA_A=$Lb3tIGC;
                $Lb3zAvPGC=array();
                $Lb3zAvPGC[]=2;
                $Lb3zAvPGC[]=3;
                $Lb3GC=!in_array($AAAA__A,$Lb3zAvPGC);
                if(!($Lb3GC))goto L36012;
                $Lb3zAvPGC=array();
                $Lb3zAvPGC['id']=$AAA_AA_;
                Db::name("bbfx_merchant")->where($Lb3zAvPGC)->setInc("balance_total",$AAA_AAA);
                goto L36012;
            }
            unset($Lb3tIGC);
            $Lb3tIGC=abs($AAA_AAA);
            $AA_AAA_=$Lb3tIGC;
            $Lb3GC=$AA_AA__['balance']<$AA_AAA_;
            if ($Lb3GC) {
                $Lb3GC=new \Exception("余额不足");
                $Lb3Tex7w=$Lb3GC;
                goto L37605;
            }
            $Lb3zAvPGC=array();
            $Lb3zAvPGC['id']=$AAA_AA_;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->setDec("balance",$AA_AAA_);
            $AA_AA_A=$Lb3tIGC;
            L36012:
            if (empty($AA_AA_A)) {
                $Lb3GC=new \Exception("余额不足");
                $Lb3Tex7w=$Lb3GC;
                goto L37605;
            }
            $Lb3zAvPGC=array();
            $Lb3zAvPGC['id']=$AAA_AA_;
            unset($Lb3tIGC);
            $Lb3tIGC=Db::name("bbfx_merchant")->where($Lb3zAvPGC)->find();
            $AA_AAAA=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$AA_AA__['balance'];
            $AAA____=$Lb3tIGC;
            unset($Lb3tIGC);
            $Lb3tIGC=$AA_AAAA['balance'];
            $AAA___A=$Lb3tIGC;
        }
        $Lb3zAGC=array();
        $Lb3zAGC["uniacid"]=UNIACID;
        $Lb3zAGC["mid"]=$AAA_AA_;
        $Lb3zAGC["money"]=$AAA_AAA;
        $Lb3zAGC["befores"]=$AAA____;
        $Lb3zAGC["afters"]=$AAA___A;
        $Lb3zAGC["remarks"]=$AAAA_A_;
        $Lb3zAGC["info"]=iserializer($AAAA_AA);
        $Lb3zAGC["type"]=$AAAA___;
        $Lb3zAGC["item_type"]=$AAAA__A;
        $Lb3zAGC["createtime"]=$AAAAA__;
        unset($Lb3tIGC);
        $Lb3tIGC=$Lb3zAGC;
        $AAA__A_=$Lb3tIGC;
        $Lb3GC=!empty($AAAA_AA['id']);
        if ($Lb3GC) {
            unset($Lb3tIGC);
            $Lb3tIGC=$AAAA_AA['id'];
            $AAA__A_['item_id']=$Lb3tIGC;
        }
        unset($Lb3tIGC);
        $Lb3tIGC=Db::name("bbfx_merchant_money_log")->insertGetId($AAA__A_);
        $AAA__AA=$Lb3tIGC;
        unset($Lb3tIGC);
        $Lb3tIGC=__json(1,"操作成功",$AAA__AA);
        $AAA_A__=$Lb3tIGC;
        Db::commit();
        goto L38249;
        L37605:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[277];
        $GLOBALS["Ox9250"]=$Ox9591[277];
        $GLOBALS["Ox9658"]=$Ox3350[277];
        $Lb3GC=$Lb3Tex7w instanceof \Exception;
        if ($Lb3GC) {
            unset($Lb3tIGC);
            $Lb3tIGC=$Lb3Tex7w;
            $AAA_A_A=$Lb3tIGC;
            unset($Lb3Tex7w);
            Db::rollback();
            unset($Lb3tIGC);
            $Lb3tIGC=__json(0,$AAA_A_A->getMessage());
            $AAA_A__=$Lb3tIGC;
        }
        L38249:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[277];
        $GLOBALS["Ox9250"]=$Ox9591[277];
        $GLOBALS["Ox9658"]=$Ox3350[277];
        $Lb3U=isset($Lb3Rtx7wx);
        if ($Lb3U) {
            return $Lb3Rtx7w;
        }
        $Lb3U=isset($Lb3Trx7w);
        if ($Lb3U) {
            throw $Lb3Trx7w;
        }
        $Lb3U=isset($Lb3Tex7w);
        if ($Lb3U) {
            $Lb3Tex7wx=1;
            throw $Lb3Tex7w;
        }
        return $AAA_A__;
}
}
