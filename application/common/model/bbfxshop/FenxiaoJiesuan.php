<?php
// decompiled from FenxiaoJiesuan.php.decrypted.php
namespace app\common\model\bbfxshop;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Wxpay;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\Dougong;use think\Db;use think\Cache;
class FenxiaoJiesuan{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($VbktIGT);
        $VbktIGT=$_W['base'];
        $A__A_____=$VbktIGT;
        if (empty($A__A_____)) {
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A_____=$VbktIGT;
        }
        if (!in_array('fenxiao',(array)$A__A_____['pay_plugin'])) {
            $VbkzAGT=array();
            return $VbkzAGT;
        }
        unset($VbktIGT);
        $VbktIGT=$A__A_____['agent'];
        $A__A_____['fenxiao']['agent']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['chaoyue'];
        $A__A_____['fenxiao']['chaoyue']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['npingji'];
        $A__A_____['fenxiao']['npingji']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['pyramid'];
        $A__A_____['fenxiao']['pyramid']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['leveljicha'];
        $A__A_____['fenxiao']['leveljicha']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['scorereward'];
        $A__A_____['fenxiao']['scorereward']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['merchant'];
        $A__A_____['fenxiao']['merchant']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['merchant'];
        $A__A_____['fenxiao']['merchant']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['abonus'];
        $A__A_____['fenxiao']['abonus']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____['pingji'];
        $A__A_____['fenxiao']['pingji']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A_____;
        $A__A_____['fenxiao']['base']=$VbktIGT;
        return ($A__A_____['fenxiao'] ?? null);
}public static function jiesuanDelayedCommission()
{
        $__xend_args=array()+func_get_args();
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='<';
        $VbkzAvPvPGT[]=time();
        $VbkzAvPGU=array();
        $VbkzAvPGU['uniacid']=UNIACID;
        $VbkzAvPGU['status']=1;
        $VbkzAvPGU['is_daozhang']=0;
        $VbkzAvPGU['dztime']=$VbkzAvPvPGT;
        $VbkzAvPvPGV=array();
        $VbkzAvPvPGV[]='>';
        $VbkzAvPvPGV[]=1;
        $VbkzAvPGW=array();
        $VbkzAvPGW['dztime']=$VbkzAvPvPGV;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGU)->where($VbkzAvPGW)->select();
        $A__A____A=$VbktIGT;
        $VbkU=empty($A__A____A);
        if ($VbkU) {
            return false;
        }
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($A__A____A as $A__A___A_=>$A__A___AA){$VbkEc1[$A__A___A_]=$A__A___AA;};
        $Vbk1i=0;
        L3215:
        if ($Vbk1i<count($VbkEc1)) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A__A___A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A__A___A_[$Vbk1i];
            $A__A___A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A__A___A_];
            $A__A___AA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=Fenxiao::getTypeText($A__A___AA['type']);
            $A__A__A__=$VbktIGT;
            $VbkU=empty($A__A__A__);
            if ($VbkU) {
                unset($VbktIGT);
                $VbktIGT="佣金结算";
                $A__A__A__=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=self::setUserCommission($A__A___AA['user_id'],$A__A___AA['money'],$A__A___AA['type'],$A__A__A__,$A__A___AA,$A__A___AA['dztime']);
            $A__A__A_A=$VbktIGT;
            if ($A__A__A_A) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A__A___AA['id'];
                $VbkzAvPGU=array();
                $VbkzAvPGU['is_daozhang']=1;
                Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
            }
            $Vbk1i=$Vbk1i+1;
            goto L3215;
        }
        return;
}public static function setUserCommission($A_A____A_,$A_A____AA,$A_A___A__=0,$A_A___A_A="",$A_A___AA_=[],$A_A___AAA=0)
{
        $__xend_args=array($A_A____A_,$A_A____AA,$A_A___A__,$A_A___A_A,$A_A___AA_,$A_A___AAA)+func_get_args();
        $A_A____A_=$__xend_args[0];
        $A_A____AA=$__xend_args[1];
        $A_A___A__=$__xend_args[2];
        $A_A___A_A=$__xend_args[3];
        $A_A___AA_=$__xend_args[4];
        $A_A___AAA=$__xend_args[5];
        $VbkBuEt24=array();
        $VbkBuEt24[]=6;
        $VbkBuEt24[]=20;
        $VbkBuEt24[]=12;
        $VbkBuEt24[]=8;
        $VbkBuEt24[]=10;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A__A__AA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=User::getInfo($A_A____A_);
        $A__A__AAA=$VbktIGT;
        $VbkU=empty($A__A__AAA);
        if ($VbkU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=floatval($A_A____AA);
        $A_A____AA=$VbktIGT;
        $VbkGT=$A_A____AA===0;
        if ($VbkGT) {
            return false;
        }
        $VbkGT=intval($A_A___AAA)<=0;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=time();
            $A_A___AAA=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=true;
        $A__A_A___=$VbktIGT;
        $VbkGiWq=isset($GLOBALS["Ox6070"]);
        if (!($VbkGiWq)) {
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox6070"];
            $Ox4215[64]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox9250"];
            $Ox9591[64]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox9658"];
            $Ox3350[64]=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox4215[64]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox9591[64]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox3350[64]=$VbktIGT;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=64;
        $GLOBALS["Ox9250"]="VbkTex1t";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        unset($VbktIGT);
        $VbktIGT=3;
        $A__A_A__A=$VbktIGT;
        $VbkOiRy112=8003;
        $VbkGT=$A_A____AA>0;
        if ($VbkGT) {
            $VbkOiRy112=$VbkBuEt24[1]*$VbkBuEt24[3];
            goto L8255;
        }
        $VbkOiRy112=$VbkBuEt24[3]*$VbkBuEt24[3];
        L8255:
        $VbkGT=1*11;
        $VbkGU=$VbkGT+53;
        $VbkGV=$VbkOiRy112==$VbkGU;
        if ($VbkGV) {
            unset($VbktIGT);
            $VbktIGT=abs($A_A____AA);
            $A__AA_AAA=$VbktIGT;
            $VbkGT=$A__A__AAA['commission_ok']<$A__AA_AAA;
            if ($VbkGT) {
                $VbkGT=new \Exception("佣金不足");
                $VbkTex1t=$VbkGT;
                goto L20051;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A__A__AAA['id'];
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->setDec("commission_ok",$A__AA_AAA);
            $A__A_AAA_=$VbktIGT;
            $VbkU=empty($A__A_AAA_);
            if(!($VbkU))goto L19140;
            $VbkGT=new \Exception("佣金不足");
            $VbkTex1t=$VbkGT;
            goto L20051;
        }
        $VbkGT=18*5;
        $VbkGU=$VbkGT+70;
        $VbkGV=$VbkOiRy112==$VbkGU;
        if ($VbkGV) {
            $VbkGT=$A__A__AA_['settlement_type']==2;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=1;
                $A__A_A__A=$VbktIGT;
                goto L9574;
            }
            $VbkGT=$A__A__AA_['settlement_type']==3;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A_A__A=$VbktIGT;
            }
            L9574:
            unset($VbktIGT);
            $VbktIGT=$A_A____AA;
            $A__A_A_A_=$VbktIGT;
            $VbkGT=$A_A___A__==21;
            $VbkGV=(bool)$VbkGT;
            $VbkGZ=!$VbkGV;
            if ($VbkGZ) {
                $VbkGU=$A_A___A__==23;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            $VbkGY=!$VbkGX;
            if ($VbkGY) {
                $VbkGW=$A_A___A__==0;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                unset($VbktIGT);
                $VbktIGT=3;
                $A__A_A__A=$VbktIGT;
            }
            $VbkGT=$A_A____AA>0;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=0;
                $A__A_A_AA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=Fenxiao::getFreezeMoneyAuth($A__A__AAA,$A_A___A__);
                if ($VbktIGT) {
                    unset($VbktIGT);
                    $VbktIGT=floatval($A__A__AA_['freeze_money']);
                    $A__A_AA_A=$VbktIGT;
                    $VbkGT=$A__A_AA_A/100;
                    $VbkGU=$VbkGT*$A__A_A_A_;
                    unset($VbktIGV);
                    $VbktIGV=$VbkGU;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A__A_A_AA=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=round($A__A_A_AA,2);
                    $A__A_A_AA=$VbktIGT;
                    $VbkGT=$A_A____AA-$A__A_A_AA;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A_A____AA=$VbktIGT;
                    $VbkGT=$A__A_A_AA>0;
                    if(!($VbkGT))goto L11537;
                    unset($VbktIGT);
                    $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A__A_A_AA,3,22,"冻结创业基金",$A_A___AA_);
                    $A__A_AAA_=$VbktIGT;
                    $VbkU=empty($A__A_AAA_);
                    if(!($VbkU))goto L11537;
                    $VbkGT=new \Exception("冻结创业基金失败");
                    $VbkTex1t=$VbkGT;
                    goto L20051;
                }
                L11537:
                unset($VbktIGT);
                $VbktIGT=Fenxiao::getFundMoneyAuth($A__A__AAA,$A_A___A__);
                $A__A_AAAA=$VbktIGT;
                if(!($A__A_AAAA))goto L12979;
                unset($VbktIGT);
                $VbktIGT=floatval($A__A__AA_['fund_money']);
                $A__AA____=$VbktIGT;
                $VbkGT=$A__AA____/100;
                $VbkGU=$VbkGT*$A__A_A_A_;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A__AA___A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=round($A__AA___A,2);
                $A__AA___A=$VbktIGT;
                $VbkGT=$A_A____AA-$A__AA___A;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A_A____AA=$VbktIGT;
                $VbkGT=$A_A____AA+$A__AA___A;
                $VbkGU=$VbkGT+$A__A_A_AA;
                $VbkGV=$VbkGU==$A__A_A_A_;
                $VbkGX=(bool)$VbkGV;
                if (!$VbkGX) {
                    $VbkGW=$A__A_A_AA==0;
                    $VbkGX=(bool)$VbkGW;
                }
                if(!($VbkGX))goto L12979;
                unset($VbktIGT);
                $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A__AA___A,10,22,"冻结发展基金",$A_A___AA_);
                $A__A_AAA_=$VbktIGT;
                $VbkU=empty($A__A_AAA_);
                if(!($VbkU))goto L12979;
                $VbkGT=new \Exception("冻结发展基金失败");
                $VbkTex1t=$VbkGT;
                goto L20051;
            }
            L12979:
            unset($VbktIGT);
            $VbktIGT=intval($A__A__AA_['scorereward']['reward_rate']);
            $A__AA__A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=0;
            $A__AA__AA=$VbktIGT;
            $VbkGT=$A__A__AA_['scorereward']['status']==1;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__AA__A_>0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A_A___A__!=0;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                $VbkGT=$A_A___A__!=21;
                $VbkGV=(bool)$VbkGT;
                if ($VbkGV) {
                    $VbkGU=$A_A___A__!=23;
                    $VbkGV=(bool)$VbkGU;
                }
                if(!($VbkGV))goto L14090;
                $VbkvPGT=$A__AA__A_/100;
                $VbkvPGU=$A_A____AA*$VbkvPGT;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A__AA__AA=$VbktIGT;
            }
            L14090:
            unset($VbktIGT);
            $VbktIGT=intval($A__A__AA_['repurchase_gold']);
            $A__AA_A__=$VbktIGT;
            $VbkGT=$A__A__AA_['is_repurchase_gold']==1;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__AA_A__>0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A_A___A__!=0;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                $VbkGT=$A_A___A__!=21;
                $VbkGV=(bool)$VbkGT;
                if ($VbkGV) {
                    $VbkGU=$A_A___A__!=23;
                    $VbkGV=(bool)$VbkGU;
                }
                if(!($VbkGV))goto L15347;
                unset($VbktIGT);
                $VbktIGT=$A_A____AA;
                $A__AA_A_A=$VbktIGT;
                $VbkvPGT=$A__AA_A__/100;
                $VbkvPGU=$A__AA_A_A*$VbkvPGT;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A__AA_AA_=$VbktIGT;
                $VbkGT=$A__AA_A_A-$A__AA_AA_;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A_A____AA=$VbktIGT;
            }
            L15347:
            $VbkGT=$A__A_A__A==3;
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A__A__AAA['id'];
                Db::name("bbfx_user")->where($VbkzAvPGT)->setInc("commission_ok",$A_A____AA);
                $VbkGT=$A_A___A__!=21;
                $VbkGV=(bool)$VbkGT;
                if ($VbkGV) {
                    $VbkGU=$A_A___A__!=23;
                    $VbkGV=(bool)$VbkGU;
                }
                if(!($VbkGV))goto L17196;
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A__A__AAA['id'];
                Db::name("bbfx_user")->where($VbkzAvPGT)->setInc("commission_total",$A__A_A_A_);
                goto L17196;
            }
            $VbkGT=$A__A_A__A==2;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A_A____AA,2,11,$A_A___A_A,$A_A___AA_,$A_A___AAA);
                if ($VbktIGT) {
                    $VbkzAvPGT=array();
                    $VbkzAvPGT['id']=$A__A__AAA['id'];
                    Db::name("bbfx_user")->where($VbkzAvPGT)->setInc("commission_total",$A__A_A_A_);
                    goto L17196;
                }
                $VbkGT=new \Exception("结算失败");
                $VbkTex1t=$VbkGT;
                goto L20051;
            }
            $VbkGT=$A__A_A__A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A_A____AA,1,11,$A_A___A_A,$A_A___AA_,$A_A___AAA);
                if ($VbktIGT) {
                    $VbkzAvPGT=array();
                    $VbkzAvPGT['id']=$A__A__AAA['id'];
                    Db::name("bbfx_user")->where($VbkzAvPGT)->setInc("commission_total",$A__A_A_A_);
                    goto L17196;
                }
                $VbkGT=new \Exception("结算失败");
                $VbkTex1t=$VbkGT;
                goto L20051;
            }
            L17196:
            $VbkGT=$A__AA__AA>0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A_A___A__!=0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGZ=(bool)$VbkGV;
            if ($VbkGZ) {
                $VbkGW=$A__A_A__A==3;
                $VbkGY=(bool)$VbkGW;
                if (!$VbkGY) {
                    $VbkGX=$A__A_A__A==1;
                    $VbkGY=(bool)$VbkGX;
                }
                $VbkGZ=(bool)$VbkGY;
            }
            if ($VbkGZ) {
                unset($VbktIGT);
                $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A__AA__AA,2,37,$A_A___A_A,$A_A___AA_,$A_A___AAA);
                $A__A_AAA_=$VbktIGT;
                $VbkU=empty($A__A_AAA_);
                if(!($VbkU))goto L18162;
                $VbkGT=new \Exception("结算失败");
                $VbkTex1t=$VbkGT;
                goto L20051;
            }
            L18162:
            $VbkGT=$A__AA_AA_>0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A_A___A__!=0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGZ=(bool)$VbkGV;
            if ($VbkGZ) {
                $VbkGW=$A__A_A__A==3;
                $VbkGY=(bool)$VbkGW;
                if (!$VbkGY) {
                    $VbkGX=$A__A_A__A==1;
                    $VbkGY=(bool)$VbkGX;
                }
                $VbkGZ=(bool)$VbkGY;
            }
            if(!($VbkGZ))goto L19140;
            unset($VbktIGT);
            $VbktIGT=User::setUserMoney($A__A__AAA['id'],$A__AA_AA_,4,11,$A_A___A_A,$A_A___AA_,$A_A___AAA);
            $A__A_AAA_=$VbktIGT;
            $VbkU=empty($A__A_AAA_);
            if(!($VbkU))goto L19140;
            $VbkGT=new \Exception("结算失败");
            $VbkTex1t=$VbkGT;
            goto L20051;
        }
        L19140:
        unset($VbktIGT);
        $VbktIGT=User::getInfo($A__A__AAA['id']);
        $A__AAA___=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A__AAA['commission_ok'];
        $A__AAA__A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__AAA___['commission_ok'];
        $A__AAA_A_=$VbktIGT;
        $VbkzAGT=array();
        $VbkzAGT["uniacid"]=UNIACID;
        $VbkzAGT["user_id"]=$A_A____A_;
        $VbkzAGT["money"]=$A_A____AA;
        $VbkzAGT["befores"]=$A__AAA__A;
        $VbkzAGT["afters"]=$A__AAA_A_;
        $VbkzAGT["remarks"]=$A_A___A_A;
        $VbkzAGT["info"]=iserializer($A_A___AA_);
        $VbkzAGT["type"]=$A_A___A__;
        $VbkzAGT["pid"]=intval($A_A___AA_['id']);
        $VbkzAGT["createtime"]=$A_A___AAA;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A__AAA_AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_commission")->insertGetId($A__AAA_AA);
        $A__AAAA__=$VbktIGT;
        Db::commit();
        goto L20668;
        L20051:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[64];
        $GLOBALS["Ox9250"]=$Ox9591[64];
        $GLOBALS["Ox9658"]=$Ox3350[64];
        $VbkGT=$VbkTex1t instanceof \Exception;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$VbkTex1t;
            $A__AAAA_A=$VbktIGT;
            unset($VbkTex1t);
            Db::rollback();
            unset($VbktIGT);
            $VbktIGT=false;
            $A__A_A___=$VbktIGT;
        }
        L20668:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[64];
        $GLOBALS["Ox9250"]=$Ox9591[64];
        $GLOBALS["Ox9658"]=$Ox3350[64];
        $VbkU=isset($VbkRtx1tx);
        if ($VbkU) {
            return $VbkRtx1t;
        }
        $VbkU=isset($VbkTrx1t);
        if ($VbkU) {
            throw $VbkTrx1t;
        }
        $VbkU=isset($VbkTex1t);
        if ($VbkU) {
            $VbkTex1tx=1;
            throw $VbkTex1t;
        }
        $VbkU=empty($A__A_A___);
        if ($VbkU) {
            return $A__A_A___;
        }
        $VbkGT=$A__A_A__A==3;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$A__AAAA__;
            $A__AAA_AA['id']=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A__AAA_AA;
            $A__AAAAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_A___A_A;
            $A__AAAAAA=$VbktIGT;
            $VbkGT=$A_A____AA>0;
            if ($VbkGT) {
                $VbkGT="增加" . $A_A____AA;
                $VbkGU=$VbkGT . "元。";
                $VbkGT=$A__AAAAAA . $VbkGU;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                $A__AAAAAA=$VbktIGU;
                $VbknWGV=$A__AAAAAA;
                goto L22606;
            }
            $VbkGT="减少" . abs($A_A____AA);
            $VbkGU=$VbkGT . "元。";
            $VbkGT=$A__AAAAAA . $VbkGU;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            $A__AAAAAA=$VbktIGU;
            $VbknWGV=$A__AAAAAA;
            L22606:
            $VbkzAGT=array();
            $VbkzAGT['type']=4;
            $VbkzAGT['itype']=4;
            $VbkzAGT['user_id']=$A_A____A_;
            $VbkzAGT['title']='佣金变动通知';
            $VbkzAGT['content']=$A__AAAAAA;
            $VbkzAGT['extend']=$A__AAAAA_;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A_A______=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\Notice::send($A_A______);
            $A_A_____A=$VbktIGT;
        }
        return $A__AAAA__;
}public static function setJiesuanStatus($A_A_A___A,$A_A_A__A_=0)
{
        $__xend_args=array($A_A_A___A,$A_A_A__A_)+func_get_args();
        $A_A_A___A=$__xend_args[0];
        $A_A_A__A_=$__xend_args[1];
        $VbkBuEt25=array();
        $VbkBuEt25[]=8;
        $VbkBuEt25[]=19;
        $VbkBuEt25[]=13;
        $VbkBuEt25[]=2;
        $VbkBuEt25[]=7;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A_A__A___=$VbktIGT;
        $VbkGT=$A_A__A___['status']!=1;
        if ($VbkGT) {
            return false;
        }
        $VbkOiRy138=6860;
        $VbkGT=$A_A_A__A_==1;
        if ($VbkGT) {
            $VbkOiRy138=$VbkBuEt25[3]*$VbkBuEt25[3];
            goto L24065;
        }
        $VbkGT=$A_A_A__A_==2;
        if ($VbkGT) {
            $VbkOiRy138=$VbkBuEt25[1]*$VbkBuEt25[3];
            goto L24065;
        }
        $VbkGT=$A_A_A__A_==3;
        if ($VbkGT) {
            $VbkOiRy138=$VbkBuEt25[0]*$VbkBuEt25[1];
            goto L24065;
        }
        $VbkOiRy138=$VbkBuEt25[3]*$VbkBuEt25[4];
        L24065:
        $VbkGT=5*3;
        $VbkGU=$VbkGT+137;
        $VbkGV=$VbkOiRy138==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPvPvPGT=array();
            $VbkzAvPvPvPGT[]=1;
            $VbkzAvPvPvPGT[]=2;
            $VbkzAvPvPvPGT[]=3;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]='in';
            $VbkzAvPvPGU[]=$VbkzAvPvPvPGT;
            $VbkzAvPGV=array();
            $VbkzAvPGV['id']=$A_A_A___A;
            $VbkzAvPGV['status']=$VbkzAvPvPGU;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_scoreshop_order")->where($VbkzAvPGV)->find();
            $A_A__A__A=$VbktIGT;
            $VbkU=empty($A_A__A__A);
            if(!($VbkU))goto L26466;
            return false;
            goto L26466;
        }
        $VbkGT=17*1;
        $VbkGU=$VbkGT+21;
        $VbkGV=$VbkOiRy138==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A_A_A___A;
            $VbkzAvPGT['status']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_deposit_release_order")->where($VbkzAvPGT)->find();
            $A_A__A__A=$VbktIGT;
            if (empty($A_A__A__A)) {
                return false;
            }
            unset($VbktIGT);
            $VbktIGT=$A_A__A__A['money'];
            $A_A__A__A['price']=$VbktIGT;
            goto L26466;
        }
        $VbkGT=13*12;
        $VbkGU=$VbkGT-152;
        $VbkGV=$VbkOiRy138==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A_A_A___A;
            $VbkzAvPGT['status']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_member_card_order")->where($VbkzAvPGT)->find();
            $A_A__A__A=$VbktIGT;
            $VbkU=empty($A_A__A__A);
            if(!($VbkU))goto L26466;
            return false;
            goto L26466;
        }
        $VbkGT=14*8;
        $VbkGU=$VbkGT-98;
        $VbkGV=$VbkOiRy138==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPvPvPGT=array();
            $VbkzAvPvPvPGT[]=1;
            $VbkzAvPvPvPGT[]=2;
            $VbkzAvPvPvPGT[]=3;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]='in';
            $VbkzAvPvPGU[]=$VbkzAvPvPvPGT;
            $VbkzAvPGV=array();
            $VbkzAvPGV['id']=$A_A_A___A;
            $VbkzAvPGV['status']=$VbkzAvPvPGU;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGV)->find();
            $A_A__A__A=$VbktIGT;
            if (empty($A_A__A__A)) {
                return false;
            }
            unset($VbktIGT);
            $VbktIGT=0;
            $A_A_A__A_=$VbktIGT;
        }
        L26466:
        $VbkzAGT=array();
        $VbkzAGT['uniacid']=UNIACID;
        $VbkzAGT['order_type']=$A_A_A__A_;
        $VbkzAGT['order_id']=$A_A__A__A['id'];
        $VbkzAGT['status']=0;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_A__A_A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($A_A__A_A_)->select();
        $A_A__A_AA=$VbktIGT;
        $VbkU=empty($A_A__A_AA);
        if ($VbkU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=false;
        $A_A__AA__=$VbktIGT;
        $VbkGT=$A_A__A__A['mid']>0;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=0;
            $A_A__AA_A=$VbktIGT;
            unset($VbkEc1);
            $VbkEc1=array();
            foreach($A_A__A_AA as $A_A__AAA_=>$A_A__AAAA){$VbkEc1[$A_A__AAA_]=$A_A__AAAA;};
            $Vbk1i=0;
            L27651:
            $VbkGT=$Vbk1i<count($VbkEc1);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc1);
                $A_A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_A__AAA_[$Vbk1i];
                $A_A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc1[$A_A__AAA_];
                $A_A__AAAA=$VbktIGT;
                $VbkGT=$A_A__AA_A+$A_A__AAAA['money'];
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A_A__AA_A=$VbktIGT;
                $VbknWGT=$A_A__AA_A;
                $Vbk1i=$Vbk1i+1;
                goto L27651;
            }
            $VbkGT=$A_A__A__A['price']<=$A_A__AA_A;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=true;
                $A_A__AA__=$VbktIGT;
            }
            $VbkGT=!$A_A__AA__;
            if(!($VbkGT))goto L29600;
            unset($VbkEc1);
            $VbkEc1=array();
            foreach($A_A__A_AA as $A_A__AAA_=>$A_A__AAAA){$VbkEc1[$A_A__AAA_]=$A_A__AAAA;};
            $Vbk1i=0;
            L28677:
            $VbkGT=$Vbk1i<count($VbkEc1);
            if(!($VbkGT))goto L29600;
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A_A__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_A__AAA_[$Vbk1i];
            $A_A__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A_A__AAA_];
            $A_A__AAAA=$VbktIGT;
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A_A__AAAA['og_id'];
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_order_goods")->where($VbkzAvPGT)->field("id,price")->find();
            $A_A_A____=$VbktIGT;
            $VbkGT=$A_A_A____['price']<=$A_A__AAAA['money'];
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=true;
                $A_A__AA__=$VbktIGT;
                goto L29600;
            }
            $Vbk1i=$Vbk1i+1;
            goto L28677;
        }
        L29600:
        $VbkOiRy157=6862;
        $VbkGT=$A_A__A__A['paytype']==3;
        $VbkGU=(bool)$VbkGT;
        $VbkGV=!$VbkGU;
        if ($VbkGV) {
            $VbkGU=(bool)$A_A__AA__;
        }
        if ($VbkGU) {
            $VbkOiRy157=$VbkBuEt25[0]*$VbkBuEt25[2];
            goto L29963;
        }
        $VbkOiRy157=$VbkBuEt25[0]*$VbkBuEt25[2];
        $VbkOiRy157=$VbkOiRy157+2820;
        L29963:
        $VbkGT=17*6;
        $VbkGU=$VbkGT+2822;
        $VbkGV=$VbkOiRy157==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['status']=1;
            Db::name("bbfx_fenxiao_order")->where($A_A__A_A_)->update($VbkzAvPGT);
            goto L30472;
        }
        $VbkGT=2*16;
        $VbkGU=$VbkGT+72;
        $VbkGV=$VbkOiRy157==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['status']=-1;
            Db::name("bbfx_fenxiao_order")->where($A_A__A_A_)->update($VbkzAvPGT);
        }
        L30472:
        return;
}public static function setRefundInvalidCommission($A_A_A_AA_,$A_A_A_AAA=0)
{
        $__xend_args=array($A_A_A_AA_,$A_A_A_AAA)+func_get_args();
        $A_A_A_AA_=$__xend_args[0];
        $A_A_A_AAA=$__xend_args[1];
        $VbkzAvPvPvPGT=array();
        $VbkzAvPvPvPGT[]=1;
        $VbkzAvPvPvPGT[]=2;
        $VbkzAvPvPvPGT[]=3;
        $VbkzAvPvPGU=array();
        $VbkzAvPvPGU[]='in';
        $VbkzAvPvPGU[]=$VbkzAvPvPvPGT;
        $VbkzAvPGV=array();
        $VbkzAvPGV['id']=$A_A_A_AA_;
        $VbkzAvPGV['status']=$VbkzAvPvPGU;
        $VbkzAvPGV['refund_status']=1;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGV)->find();
        $A_A_A__AA=$VbktIGT;
        $VbkU=empty($A_A_A__AA);
        if ($VbkU) {
            return false;
        }
        $VbkzAGT=array();
        $VbkzAGT['uniacid']=UNIACID;
        $VbkzAGT['order_type']=0;
        $VbkzAGT['order_id']=$A_A_A__AA['id'];
        $VbkzAGT['status']=1;
        $VbkzAGT['is_daozhang']=0;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_A_A_A__=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($A_A_A_A__)->select();
        $A_A_A_A_A=$VbktIGT;
        $VbkU=empty($A_A_A_A_A);
        if ($VbkU) {
            return false;
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT['status']=-1;
        Db::name("bbfx_fenxiao_order")->where($A_A_A_A__)->update($VbkzAvPGT);
        return;
}public static function jiesuanFenzhang()
{
        $__xend_args=array()+func_get_args();
        $VbkBuEt27=array();
        $VbkBuEt27[]=10;
        $VbkBuEt27[]=12;
        $VbkBuEt27[]=7;
        $VbkBuEt27[]=20;
        $VbkBuEt27[]=9;
        $VbkGT=time()-300;
        unset($VbktIGU);
        $VbktIGU=$VbkGT;
        $A_A_AA___=$VbktIGU;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='<';
        $VbkzAvPvPGT[]=$A_A_AA___;
        $VbkzAvPGU=array();
        $VbkzAvPGU['uniacid']=UNIACID;
        $VbkzAvPGU['third_party']=0;
        $VbkzAvPGU['fenzhang_status']=0;
        $VbkzAvPGU['paytype']=1;
        $VbkzAvPGU['is_pay']=1;
        $VbkzAvPGU['paytime']=$VbkzAvPvPGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_pay_order")->where($VbkzAvPGU)->field("id,order_id,paytime")->select();
        $A_A_AA__A=$VbktIGT;
        $VbkU=empty($A_A_AA__A);
        if ($VbkU) {
            return __json(0,'没有可分账订单');
        }
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($A_A_AA__A as $A_A_AA_A_=>$A_A_AA_AA){$VbkEc1[$A_A_AA_A_]=$A_A_AA_AA;};
        $Vbk1i=0;
        L33341:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A_A_AA_A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_A_AA_A_[$Vbk1i];
            $A_A_AA_A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A_A_AA_A_];
            $A_A_AA_AA=$VbktIGT;
            $VbkGiWq=isset($GLOBALS["Ox6070"]);
            if ($VbkGiWq) {
                unset($VbktIGT);
                $VbktIGT=$GLOBALS["Ox6070"];
                $Ox4215[350]=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$GLOBALS["Ox9250"];
                $Ox9591[350]=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$GLOBALS["Ox9658"];
                $Ox3350[350]=$VbktIGT;
            } else {
                unset($VbktIGT);
                $VbktIGT=null;
                $Ox4215[350]=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=null;
                $Ox9591[350]=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=null;
                $Ox3350[350]=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=1;
            $Ox5140=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=350;
            $GLOBALS["Ox6070"]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT="VbkTexaz";
            $GLOBALS["Ox9250"]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT="0xT_____1";
            $GLOBALS["Ox9658"]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=0;
            $A_A_AAA__=$VbktIGT;
            $VbkOiRy165=8006;
            $VbkGT=$A_A_AA_AA['order_type']==3;
            if ($VbkGT) {
                $VbkOiRy165=$VbkBuEt27[2]*$VbkBuEt27[3];
                goto L36390;
            }
            $VbkGT=$A_A_AA_AA['order_type']==4;
            if ($VbkGT) {
                $VbkOiRy165=$VbkBuEt27[1]*$VbkBuEt27[0];
                goto L36390;
            }
            $VbkGT=$A_A_AA_AA['order_type']==6;
            if ($VbkGT) {
                $VbkOiRy165=$VbkBuEt27[1]*$VbkBuEt27[0];
                $VbkOiRy165=$VbkOiRy165+2495;
            }
            L36390:
            $VbkGT=2*7;
            $VbkGU=$VbkGT+126;
            $VbkGV=$VbkOiRy165==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=1;
                $A_A_AAA__=$VbktIGT;
                goto L37350;
            }
            $VbkGT=2*3;
            $VbkGU=$VbkGT+114;
            $VbkGV=$VbkOiRy165==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=2;
                $A_A_AAA__=$VbktIGT;
                goto L37350;
            }
            $VbkGT=19*12;
            $VbkGU=$VbkGT+2387;
            $VbkGV=$VbkOiRy165==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=3;
                $A_A_AAA__=$VbktIGT;
            }
            L37350:
            unset($VbktIvPGT);
            $VbktIvPGT=0;
            unset($VbktIGT);
            $VbktIGT=$VbktIvPGT;
            $A_A_AAA__=$VbktIGT;
            self::setJiesuanCommission($A_A_AA_AA['order_id'],$VbktIvPGT);
            unset($Ox5140);
            unset($VbktIGT);
            $VbktIGT=$Ox4215[350];
            $GLOBALS["Ox6070"]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$Ox9591[350];
            $GLOBALS["Ox9250"]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$Ox3350[350];
            $GLOBALS["Ox9658"]=$VbktIGT;
            $VbkU=isset($VbkTrxaz);
            if ($VbkU) {
                throw $VbkTrxaz;
            }
            $VbkU=isset($VbkTexaz);
            if ($VbkU) {
                $VbkTexazx=1;
                throw $VbkTexaz;
            }
            $Vbk1i=$Vbk1i+1;
            goto L33341;
        }
        return __json(1,'操作成功');
}public static function setJiesuanCommission($AA___AAAA,$AA__A____=0)
{
        $__xend_args=array($AA___AAAA,$AA__A____)+func_get_args();
        $AA___AAAA=$__xend_args[0];
        $AA__A____=$__xend_args[1];
        $VbkBuEt28=array();
        $VbkBuEt28[]=11;
        $VbkBuEt28[]=15;
        $VbkBuEt28[]=14;
        $VbkBuEt28[]=15;
        $VbkBuEt28[]=8;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A_A_AAAA_=$VbktIGT;
        $VbkGT=$A_A_AAAA_['status']!=1;
        if ($VbkGT) {
            return false;
        }
        $VbkOiRy246=3388;
        $VbkGT=$AA__A____==1;
        if ($VbkGT) {
            $VbkOiRy246=$VbkBuEt28[4]*$VbkBuEt28[0];
            goto L40672;
        }
        $VbkGT=$AA__A____==2;
        if ($VbkGT) {
            $VbkOiRy246=$VbkBuEt28[1]*$VbkBuEt28[4];
            goto L40672;
        }
        $VbkGT=$AA__A____==3;
        if ($VbkGT) {
            $VbkOiRy246=$VbkBuEt28[4]*$VbkBuEt28[4];
            goto L40672;
        }
        $VbkOiRy246=$VbkBuEt28[3]*$VbkBuEt28[3];
        L40672:
        $VbkGT=12*1;
        $VbkGU=$VbkGT+213;
        $VbkGV=$VbkOiRy246==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPvPvPGT=array();
            $VbkzAvPvPvPGT[]=-1;
            $VbkzAvPvPvPGT[]=2;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]='in';
            $VbkzAvPvPGU[]=$VbkzAvPvPvPGT;
            $VbkzAvPGV=array();
            $VbkzAvPGV['id']=$AA___AAAA;
            $VbkzAvPGV['refund_status']=$VbkzAvPvPGU;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGV)->find();
            $A_A_AAAAA=$VbktIGT;
            $VbkGT=$A_A_AAAA_['commission_received_type']==1;
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT[]=1;
                $VbkzAvPGT[]=2;
                $VbkzAvPGT[]=3;
                $VbkGT=!in_array($A_A_AAAAA['status'],$VbkzAvPGT);
                if(!($VbkGT))goto L42160;
                return false;
                goto L42160;
            }
            $VbkGT=$A_A_AAAA_['commission_received_type']==2;
            if ($VbkGT) {
                $VbkGT=$A_A_AAAAA['status']!=3;
                if(!($VbkGT))goto L42160;
                return false;
                goto L42160;
            }
            $VbkGT=$A_A_AAAAA['status']!=3;
            $VbkGV=(bool)$VbkGT;
            if (!$VbkGV) {
                $VbkGU=$A_A_AAAAA['is_asales_end']!=1;
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                return false;
            }
            L42160:
            $VbkzAvPGT=array();
            $VbkzAvPGT[]='>';
            $VbkzAvPGT[]=0;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]=11;
            $VbkzAvPvPGU[]=50;
            $VbkzAvPGV=array();
            $VbkzAvPGV[]='not in';
            $VbkzAvPGV[]=$VbkzAvPvPGU;
            $VbkzAGW=array();
            $VbkzAGW['uniacid']=UNIACID;
            $VbkzAGW['order_type']=0;
            $VbkzAGW['user_id']=$VbkzAvPGT;
            $VbkzAGW['type']=$VbkzAvPGV;
            $VbkzAGW['order_id']=$A_A_AAAAA['id'];
            $VbkzAGW['status']=1;
            $VbkzAGW['is_daozhang']=0;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGW;
            $A_AA_____=$VbktIGT;
            $VbkGT=$A_A_AAAAA['status']!=3;
            if(!($VbkGT))goto L46859;
            $VbkzAvPGT=array();
            $VbkzAvPGT[]=11;
            $VbkzAvPGT[]=50;
            $VbkzAvPGT[]=25;
            $VbkzAvPGT[]=26;
            $VbkzAGU=array();
            $VbkzAGU[]='not in';
            $VbkzAGU[]=$VbkzAvPGT;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGU;
            $A_AA_____['type']=$VbktIGT;
            goto L46859;
        }
        $VbkGT=5*20;
        $VbkGU=$VbkGT-36;
        $VbkGV=$VbkOiRy246==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPvPvPGT=array();
            $VbkzAvPvPvPGT[]=-1;
            $VbkzAvPvPvPGT[]=2;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]='in';
            $VbkzAvPvPGU[]=$VbkzAvPvPvPGT;
            $VbkzAvPGV=array();
            $VbkzAvPGV['id']=$AA___AAAA;
            $VbkzAvPGV['refund_status']=$VbkzAvPvPGU;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_scoreshop_order")->where($VbkzAvPGV)->find();
            $A_A_AAAAA=$VbktIGT;
            $VbkGT=$A_A_AAAA_['commission_received_type']==1;
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT[]=1;
                $VbkzAvPGT[]=2;
                $VbkzAvPGT[]=3;
                $VbkGT=!in_array($A_A_AAAAA['status'],$VbkzAvPGT);
                if(!($VbkGT))goto L44422;
                return false;
                goto L44422;
            }
            $VbkGT=$A_A_AAAA_['commission_received_type']==2;
            if ($VbkGT) {
                $VbkGT=$A_A_AAAAA['status']!=3;
                if(!($VbkGT))goto L44422;
                return false;
                goto L44422;
            }
            $VbkGT=$A_A_AAAAA['status']!=3;
            if ($VbkGT) {
                return false;
            }
            L44422:
            $VbkzAvPGT=array();
            $VbkzAvPGT[]='>';
            $VbkzAvPGT[]=0;
            $VbkzAGU=array();
            $VbkzAGU['uniacid']=UNIACID;
            $VbkzAGU['order_type']=3;
            $VbkzAGU['user_id']=$VbkzAvPGT;
            $VbkzAGU['order_id']=$A_A_AAAAA['id'];
            $VbkzAGU['status']=1;
            $VbkzAGU['is_daozhang']=0;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGU;
            $A_AA_____=$VbktIGT;
            goto L46859;
        }
        $VbkGT=14*16;
        $VbkGU=$VbkGT-104;
        $VbkGV=$VbkOiRy246==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$AA___AAAA;
            $VbkzAvPGT['status']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_deposit_release_order")->where($VbkzAvPGT)->find();
            $A_A_AAAAA=$VbktIGT;
            if (empty($A_A_AAAAA)) {
                return false;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT[]='>';
            $VbkzAvPGT[]=0;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]=11;
            $VbkzAvPvPGU[]=50;
            $VbkzAvPGV=array();
            $VbkzAvPGV[]='not in';
            $VbkzAvPGV[]=$VbkzAvPvPGU;
            $VbkzAGW=array();
            $VbkzAGW['uniacid']=UNIACID;
            $VbkzAGW['order_type']=2;
            $VbkzAGW['user_id']=$VbkzAvPGT;
            $VbkzAGW['type']=$VbkzAvPGV;
            $VbkzAGW['order_id']=$A_A_AAAAA['id'];
            $VbkzAGW['status']=1;
            $VbkzAGW['is_daozhang']=0;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGW;
            $A_AA_____=$VbktIGT;
            goto L46859;
        }
        $VbkGT=11*19;
        $VbkGU=$VbkGT-121;
        $VbkGV=$VbkOiRy246==$VbkGU;
        if ($VbkGV) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$AA___AAAA;
            $VbkzAvPGT['status']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_member_card_order")->where($VbkzAvPGT)->find();
            $A_A_AAAAA=$VbktIGT;
            if (empty($A_A_AAAAA)) {
                return false;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT[]='>';
            $VbkzAvPGT[]=0;
            $VbkzAvPvPGU=array();
            $VbkzAvPvPGU[]=11;
            $VbkzAvPvPGU[]=50;
            $VbkzAvPGV=array();
            $VbkzAvPGV[]='not in';
            $VbkzAvPGV[]=$VbkzAvPvPGU;
            $VbkzAGW=array();
            $VbkzAGW['uniacid']=UNIACID;
            $VbkzAGW['order_type']=1;
            $VbkzAGW['user_id']=$VbkzAvPGT;
            $VbkzAGW['type']=$VbkzAvPGV;
            $VbkzAGW['order_id']=$A_A_AAAAA['id'];
            $VbkzAGW['status']=1;
            $VbkzAGW['is_daozhang']=0;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGW;
            $A_AA_____=$VbktIGT;
        }
        L46859:
        $VbkzAGT=array();
        $VbkzAGT[]='<';
        $VbkzAGT[]=time();
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_AA_____['dztime']=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($A_AA_____)->select();
        $A_AA____A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_A_AAAA_['strikeout_rewards'];
        $A_AA___A_=$VbktIGT;
        $VbkU=empty($A_AA___A_);
        if ($VbkU) {
            $VbkzAGT=array();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A_AA___A_=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=$A_A_AAAA_['strikeout_goods'];
        $A_AA___AA=$VbktIGT;
        $VbkU=empty($A_AA___AA);
        if ($VbkU) {
            $VbkzAGT=array();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A_AA___AA=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=-1;
        $A_AA__A__=$VbktIGT;
        $VbkU=empty($A_AA____A);
        if ($VbkU) {
            $VbkvPvPvPGT=time()-300;
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]='<';
            $VbkzAvPvPGT[]=$VbkvPvPvPGT;
            $VbkzAvPGU=array();
            $VbkzAvPGU['uniacid']=UNIACID;
            $VbkzAvPGU['third_party']=0;
            $VbkzAvPGU['fenzhang_status']=0;
            $VbkzAvPGU['paytype']=1;
            $VbkzAvPGU['order_no']=$A_A_AAAAA['order_no'];
            $VbkzAvPGU['is_pay']=1;
            $VbkzAvPGU['paytime']=$VbkzAvPvPGT;
            unset($VbktIGU);
            $VbktIGU=Db::name("bbfx_pay_order")->where($VbkzAvPGU)->find();
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A_AA__A_A=$VbktIGT;
            $VbkGT=!empty($A_AA__A_A);
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=!empty($A_AA__A_A['transaction_id']);
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=$A_AA__A_A['transaction_id'];
                $A_AA__AA_=$VbktIGT;
                $VbkGT=date("YmdHis") . random(8,true);
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A_AA__AAA=$VbktIGT;
                $VbkzAGT=array();
                $VbkzAGT["type"]=$A_A_AAAAA['platform'];
                $VbkzAGT["level"]=$A_AA__A_A['payroute_level'];
                $VbkzAGT["out_order_no"]=$A_AA__AAA;
                $VbkzAGT["transaction_id"]=$A_AA__AA_;
                $VbkzAGT["description"]='分账已完成';
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $A_AA_A___=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=Wxpay::profitsharingfinish($A_AA_A___);
                $A_AA_A__A=$VbktIGT;
                $VbkGT=$A_AA_A__A['code']==1;
                if(!($VbkGT))goto L50383;
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A_AA__A_A['id'];
                $VbkzAvPGU=array();
                $VbkzAvPGU['fenzhang_status']=1;
                $VbkzAvPGU['fenzhang_time']=time();
                $VbkzAvPGU['fenzhang_order_no']=$A_AA__AAA;
                Db::name("bbfx_pay_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
            }
            L50383:
            return false;
        } else {
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['order_no']=$A_A_AAAAA['order_no'];
            $VbkzAvPGT['is_pay']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_pay_order")->where($VbkzAvPGT)->find();
            $A_AA__A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_AA__A_A['payroute_level'];
            $A_AA__A__=$VbktIGT;
        }
        $VbkGT=$AA__A____==0;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\ContributeVadded::jiesuanCommission($A_AA____A);
            $A_AA_A__A=$VbktIGT;
            $VbkGT=$A_AA_A__A['code']==1;
            if(!($VbkGT))goto L51613;
            unset($VbktIGT);
            $VbktIGT=$A_AA_A__A['data'];
            $A_AA____A=$VbktIGT;
            $VbkU=empty($A_AA____A);
            if(!($VbkU))goto L51613;
            return false;
        }
        L51613:
        $VbkzAGT=array();
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_AA_A_A_=$VbktIGT;
        $VbkzAGT=array();
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_AA_A_AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $A_AA_AA__=$VbktIGT;
        $VbkGT=new Dougong();
        unset($VbktIGU);
        $VbktIGU=$VbkGT;
        $A_AA_AA_A=$VbktIGU;
        unset($VbktIGT);
        $VbktIGT=$A_AA_AA_A->getSet();
        $A_AA_AAA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0.3;
        $A_AA_AAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $A_AAA____=$VbktIGT;
        $VbkGT=$A_A_AAAAA['third_party']==1;
        if ($VbkGT) {
            $VbkGT=$A_AA_AAA_['dg_fenzhang']==1;
            $VbkGX=(bool)$VbkGT;
            if ($VbkGX) {
                $VbkGU=$A_A_AAAAA['paytype']==1;
                $VbkGW=(bool)$VbkGU;
                if (!$VbkGW) {
                    $VbkGV=$A_A_AAAAA['paytype']==5;
                    $VbkGW=(bool)$VbkGV;
                }
                $VbkGX=(bool)$VbkGW;
            }
            if(!($VbkGX))goto L55088;
            $VbkvPGT=$A_AA_AAA_['dg_fenzhang_rate']/100;
            unset($VbktIGU);
            $VbktIGU=max(0,$VbkvPGT);
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A_AA_AAAA=$VbktIGT;
            $VbkGT=$A_AA_AAAA>0;
            if(!($VbkGT))goto L55088;
            unset($VbktIGT);
            $VbktIGT=2;
            $A_AAA____=$VbktIGT;
        } else {
            $VbkGT=$A_A_AAAA_['fenzhang_rate']/100;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A_AA_AAAA=$VbktIGT;
            $VbkGT=$A_AA_AAAA>0.3;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=0.3;
                $A_AA_AAAA=$VbktIGT;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['third_party']=0;
            $VbkzAvPGT['fenzhang_status']=0;
            $VbkzAvPGT['paytype']=1;
            $VbkzAvPGT['order_no']=$A_A_AAAAA['order_no'];
            $VbkzAvPGT['is_pay']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_pay_order")->where($VbkzAvPGT)->find();
            $A_AA__A_A=$VbktIGT;
            $VbkGT=$A_AA_AAAA>0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A_A_AAAA_['fenzhang_status']==1;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A_A_AAAAA['paytype']==1;
                $VbkGX=(bool)$VbkGW;
            }
            $VbkGZ=(bool)$VbkGX;
            if ($VbkGZ) {
                $VbkGY=$A_A_AAAAA['order_source']!=7;
                $VbkGZ=(bool)$VbkGY;
            }
            $VbkH1=(bool)$VbkGZ;
            if ($VbkH1) {
                $VbkH0=!empty($A_AA__A_A['transaction_id']);
                $VbkH1=(bool)$VbkH0;
            }
            if(!($VbkH1))goto L55088;
            unset($VbktIGT);
            $VbktIGT=1;
            $A_AAA____=$VbktIGT;
        }
        L55088:
        $VbkvPGT=$A_A_AAAAA['price']*$A_AA_AAAA;
        $VbkvPGU=$VbkvPGT*100;
        $VbkGV=intval($VbkvPGU)/100;
        unset($VbktIGW);
        $VbktIGW=$VbkGV;
        $A_AAA___A=$VbktIGW;
        unset($VbktIGT);
        $VbktIGT=0;
        $A_AAA__A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=FenxiaoLevel::getLevels(1);
        $A_AAA__AA=$VbktIGT;
        $VbkzAGT=array();
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_AAA_A__=$VbktIGT;
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($A_AA____A as $A_AAA_A_A=>$A_AAA_AA_){$VbkEc1[$A_AAA_A_A]=$A_AAA_AA_;};
        $Vbk1i=0;
        L55658:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A_AAA_A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_AAA_A_A[$Vbk1i];
            $A_AAA_A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A_AAA_A_A];
            $A_AAA_AA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=intval($A_AAA_AA_['type']);
            $A_AAA_AAA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=Fenxiao::getTypeText($A_AAA_AA_['type'],$A_AAA_AA_['money_type']);
            $A_AAAA___=$VbktIGT;
            $VbkU=empty($A_AAAA___);
            if ($VbkU) {
                unset($VbktIGT);
                $VbktIGT="佣金结算";
                $A_AAAA___=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=floatval($A_AAA_AA_['money']);
            $A_AAAA__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=false;
            $A_AAAA_A_=$VbktIGT;
            $VbkGT=$A_A_AAAA_['is_strikeout']==1;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A_AAA_AA_['money_type']!=2;
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                $VbkzAvPGT=array();
                $VbkzAvPGT["id"]=$A_AAA_AA_['user_id'];
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->field("id,level,strikeout_multiple")->find();
                $A_AAAA_AA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AAAA_AA['level'];
                $A_AAAAA__=$VbktIGT;
                $VbkGT=$A_AAAA_AA['strikeout_multiple']<=-1;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=round($A_AAA__AA[$A_AAAAA__]['strikeout_multiple'],2);
                    $A_AAAAA_A=$VbktIGT;
                    goto L58761;
                }
                unset($VbktIGT);
                $VbktIGT=round($A_AAAA_AA['strikeout_multiple'],2);
                $A_AAAAA_A=$VbktIGT;
                L58761:
                $VbkGT=$A_AAAAA_A>0;
                $VbkGX=(bool)$VbkGT;
                if ($VbkGX) {
                    $VbkGW=(bool)empty($A_AA___A_);
                    $VbkGY=!$VbkGW;
                    if ($VbkGY) {
                        $VbkGU=!empty($A_AA___A_);
                        $VbkGV=(bool)$VbkGU;
                        if ($VbkGV) {
                            $VbkGV=(bool)in_array($A_AAA_AA_['type'],$A_AA___A_);
                        }
                        $VbkGW=(bool)$VbkGV;
                    }
                    $VbkGX=(bool)$VbkGW;
                }
                if(!($VbkGX))goto L62572;
                $VbkGT=!empty($A_AAA_A__[$A_AAA_AA_['user_id']]);
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=$A_AAA_A__[$A_AAA_AA_['user_id']]['commission_total'];
                    $A_AAAAAA_=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$A_AAA_A__[$A_AAA_AA_['user_id']]['order_price'];
                    $A_AAAAAAA=$VbktIGT;
                    goto L61026;
                }
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A_AAA_AA_['user_id'];
                unset($VbktIGT);
                $VbktIGT=Db::name('bbfx_user')->where($VbkzAvPGT)->value("commission_total");
                $A_AAAAAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=\app\common\model\bbfxshop\Strikeout::getStrikeoutMultipleMoney($A_AAA_AA_['user_id']);
                $A_AAAAAAA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=round($A_AAAAAA_,2);
                $A_AAA_A__[$A_AAA_AA_['user_id']]['commission_total']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=round($A_AAAAAAA,2);
                $A_AAA_A__[$A_AAA_AA_['user_id']]['order_price']=$VbktIGT;
                L61026:
                $VbkGT=$A_AAAAAA_+$A_AAAA__A;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $AA_______=$VbktIGT;
                $VbkGT=$A_AAAAA_A*$A_AAAAAAA;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $AA______A=$VbktIGT;
                $VbkGT=$A_AAAAAA_>=$AA______A;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=true;
                    $A_AAAA_A_=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=User::setUserMoney($A_AAA_AA_['user_id'],$A_AAAA__A,7,11,$A_AAAA___,$A_AAA_AA_);
                    $AA_____A_=$VbktIGT;
                    goto L62572;
                }
                $VbkGT=$AA_______>$AA______A;
                if(!($VbkGT))goto L62572;
                $VbkvPGT=$AA______A-$A_AAAAAA_;
                $VbkvPGU=$A_AAAA__A-$VbkvPGT;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $AA_____AA=$VbktIGT;
                $VbkvPGT=$AA______A-$A_AAAAAA_;
                unset($VbktIGU);
                $VbktIGU=round($VbkvPGT,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A_AAAA__A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=User::setUserMoney($A_AAA_AA_['user_id'],$AA_____AA,7,11,$A_AAAA___,$A_AAA_AA_);
                $AA_____A_=$VbktIGT;
            }
            L62572:
            $VbkOiRy329=3378;
            $VbkGT=!$A_AAAA_A_;
            if ($VbkGT) {
                $VbkOiRy329=$VbkBuEt28[2]*$VbkBuEt28[1];
                goto L62926;
            }
            $VbkOiRy329=$VbkBuEt28[2]*$VbkBuEt28[1];
            $VbkOiRy329=350+$VbkOiRy329;
            L62926:
            $VbkGT=2*18;
            $VbkGU=$VbkGT+174;
            $VbkGV=$VbkOiRy329==$VbkGU;
            if ($VbkGV) {
                $VbkGT=$A_AAA_AA_['money_type']==1;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=User::setUserMoney($A_AAA_AA_['user_id'],$A_AAAA__A,1,11,$A_AAAA___,$A_AAA_AA_);
                    $AA____A__=$VbktIGT;
                    goto L69780;
                }
                $VbkGT=$A_AAA_AA_['money_type']==2;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=User::setUserMoney($A_AAA_AA_['user_id'],$A_AAAA__A,2,11,$A_AAAA___,$A_AAA_AA_);
                    $AA____A__=$VbktIGT;
                    goto L69780;
                }
                $VbkGT=$A_AAA____>=1;
                $VbkGW=(bool)$VbkGT;
                if ($VbkGW) {
                    $VbkGU=$A_AA_AA__+$A_AAAA__A;
                    $VbkGV=$VbkGU<=$A_AAA___A;
                    $VbkGW=(bool)$VbkGV;
                }
                $VbkGY=(bool)$VbkGW;
                if ($VbkGY) {
                    $VbkGX=$A_AAA__A_<50;
                    $VbkGY=(bool)$VbkGX;
                }
                if ($VbkGY) {
                    if (empty($A_AA_A_A_[$A_AAA_AA_['user_id']])) {
                        unset($VbktIGT);
                        $VbktIGT=false;
                        $AA____A_A=$VbktIGT;
                        $VbkGT=$A_AAA____==2;
                        if ($VbkGT) {
                            $VbkzAvPGT=array();
                            $VbkzAvPGT['uniacid']=UNIACID;
                            $VbkzAvPGT['dg_huifu_id']=$A_AA_AAA_['dg_huifu_id'];
                            $VbkzAvPGT['user_id']=$A_AAA_AA_['user_id'];
                            $VbkzAvPGT['kh_status']=1;
                            $VbkzAvPGT['rz_status']=1;
                            unset($VbktIGT);
                            $VbktIGT=Db::name("bbfx_user_txaccount")->where($VbkzAvPGT)->find();
                            $AA____AA_=$VbktIGT;
                            $VbkGT=!empty($AA____AA_);
                            if(!($VbkGT))goto L68292;
                            $VbkzAvPGT=array();
                            $VbkzAvPGT[]=$A_AAA_AA_;
                            $VbkzAGU=array();
                            $VbkzAGU['receiver']=$AA____AA_;
                            $VbkzAGU['items']=$VbkzAvPGT;
                            unset($VbktIGT);
                            $VbktIGT=$VbkzAGU;
                            $A_AA_A_A_[$A_AAA_AA_['user_id']]=$VbktIGT;
                            unset($VbktIGT);
                            $VbktIGT=$A_AAAA__A;
                            $A_AA_A_AA[$A_AAA_AA_['user_id']]=$VbktIGT;
                            $VbkGT=$A_AA_AA__+$A_AAAA__A;
                            unset($VbktIGU);
                            $VbktIGU=$VbkGT;
                            unset($VbktIGT);
                            $VbktIGT=$VbktIGU;
                            $A_AA_AA__=$VbktIGT;
                            $VbknWGT=$A_AA_AA__;
                            $VbkoB4=$A_AAA__A_;
                            $VbkoB5=$A_AAA__A_+1;
                            unset($VbktIGT);
                            $VbktIGT=$VbkoB5;
                            $A_AAA__A_=$VbktIGT;
                            unset($VbktIGT);
                            $VbktIGT=true;
                            $AA____A_A=$VbktIGT;
                            goto L68292;
                        }
                        unset($VbktIGT);
                        $VbktIGT=Db::name("bbfx_user")->where('id',$A_AAA_AA_['user_id'])->value("openid");
                        $AA____AAA=$VbktIGT;
                        $VbkzAvPGT=array();
                        $VbkzAvPGT["type"]="PERSONAL_OPENID";
                        $VbkzAvPGT["account"]=$AA____AAA;
                        $VbkzAvPGT["relation_type"]="USER";
                        $VbkzAGU=array();
                        $VbkzAGU["level"]=$A_AA__A__;
                        $VbkzAGU["type"]=$A_A_AAAAA['platform'];
                        $VbkzAGU["receiver"]=$VbkzAvPGT;
                        unset($VbktIGT);
                        $VbktIGT=$VbkzAGU;
                        $A_AA_A___=$VbktIGT;
                        unset($VbktIGT);
                        $VbktIGT=Wxpay::profitsharingaddreceiver($A_AA_A___);
                        $A_AA_A__A=$VbktIGT;
                        $VbkGT=$A_AA_A__A['code']==1;
                        if ($VbkGT) {
                            $VbkzAvPGT=array();
                            $VbkzAvPGT[]=$A_AAA_AA_;
                            $VbkzAGU=array();
                            $VbkzAGU['receiver']=$A_AA_A___['receiver'];
                            $VbkzAGU['items']=$VbkzAvPGT;
                            unset($VbktIGT);
                            $VbktIGT=$VbkzAGU;
                            $A_AA_A_A_[$A_AAA_AA_['user_id']]=$VbktIGT;
                            unset($VbktIGT);
                            $VbktIGT=$A_AAAA__A;
                            $A_AA_A_AA[$A_AAA_AA_['user_id']]=$VbktIGT;
                            $VbkGT=$A_AA_AA__+$A_AAAA__A;
                            unset($VbktIGU);
                            $VbktIGU=$VbkGT;
                            unset($VbktIGT);
                            $VbktIGT=$VbktIGU;
                            $A_AA_AA__=$VbktIGT;
                            $VbknWGT=$A_AA_AA__;
                            $VbkoB5=$A_AAA__A_;
                            $VbkoB6=$A_AAA__A_+1;
                            unset($VbktIGT);
                            $VbktIGT=$VbkoB6;
                            $A_AAA__A_=$VbktIGT;
                            unset($VbktIGT);
                            $VbktIGT=true;
                            $AA____A_A=$VbktIGT;
                        }
                        L68292:
                        $VbkGT=!$AA____A_A;
                        if(!($VbkGT))goto L69780;
                        unset($VbktIGT);
                        $VbktIGT=self::setUserCommission($A_AAA_AA_['user_id'],$A_AAAA__A,$A_AAA_AA_['type'],$A_AAAA___,$A_AAA_AA_);
                        $AA____A__=$VbktIGT;
                        goto L69780;
                    }
                    unset($VbktIGT);
                    $VbktIGT=$A_AAA_AA_;
                    $A_AA_A_A_[$A_AAA_AA_['user_id']]['items'][]=$VbktIGT;
                    $VbkGT=$A_AA_A_AA[$A_AAA_AA_['user_id']]+$A_AAAA__A;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A_AA_A_AA[$A_AAA_AA_['user_id']]=$VbktIGT;
                    $VbknWGT=$A_AA_A_AA[$A_AAA_AA_['user_id']];
                    $VbkGT=$A_AA_AA__+$A_AAAA__A;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A_AA_AA__=$VbktIGT;
                    $VbknWGT=$A_AA_AA__;
                    goto L69780;
                }
                unset($VbktIGT);
                $VbktIGT=self::setUserCommission($A_AAA_AA_['user_id'],$A_AAAA__A,$A_AAA_AA_['type'],$A_AAAA___,$A_AAA_AA_);
                $AA____A__=$VbktIGT;
                goto L69780;
            }
            $VbkGT=10*20;
            $VbkGU=$VbkGT+360;
            $VbkGV=$VbkOiRy329==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=true;
                $AA____A__=$VbktIGT;
            }
            L69780:
            $VbkGT=!empty($AA____A__);
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A_AAA_AA_['id'];
                $VbkzAvPGU=array();
                $VbkzAvPGU['is_daozhang']=1;
                $VbkzAvPGU['dztime']=time();
                Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
            }
            $Vbk1i=$Vbk1i+1;
            goto L55658;
        }
        unset($VbktIGT);
        $VbktIGT=Order::getOrderTradeNo($A_A_AAAAA['order_no']);
        $AA___A___=$VbktIGT;
        $VbkGT=date('YmdHis') . random(8,true);
        unset($VbktIGU);
        $VbktIGU=$VbkGT;
        $A_AA__AAA=$VbktIGU;
        $VbkGT=!empty($A_AA_A_A_);
        if ($VbkGT) {
            $VbkzAGT=array();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AA___A__A=$VbktIGT;
            unset($VbkEc1);
            $VbkEc1=array();
            foreach($A_AA_A_A_ as $A_AAA_A_A=>$A_AAA_AA_){$VbkEc1[$A_AAA_A_A]=$A_AAA_AA_;};
            $Vbk1i=0;
            L71321:
            $VbkGT=$Vbk1i<count($VbkEc1);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc1);
                $A_AAA_A_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AAA_A_A[$Vbk1i];
                $A_AAA_A_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc1[$A_AAA_A_A];
                $A_AAA_AA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AAA_AA_['receiver'];
                $AA___A_A_=$VbktIGT;
                if ($A_AAA____==2) {
                    $VbkzAGT=array();
                    $VbkzAGT["div_amt"]=$A_AA_AA_A->number($A_AA_A_AA[$A_AAA_A_A]);
                    $VbkzAGT["huifu_id"]=$AA___A_A_['huifu_id'];
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGT;
                    $AA___A__A[]=$VbktIGT;
                    goto L72538;
                }
                $VbkvPvPGT=round($A_AA_A_AA[$A_AAA_A_A],2)*100;
                $VbkzAGT=array();
                $VbkzAGT["type"]=$AA___A_A_['type'];
                $VbkzAGT["account"]=$AA___A_A_['account'];
                $VbkzAGT["amount"]=intval($VbkvPvPGT);
                $VbkzAGT["description"]="佣金结算";
                unset($VbktIGU);
                $VbktIGU=$VbkzAGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $AA___A__A[]=$VbktIGT;
                L72538:
                $Vbk1i=$Vbk1i+1;
                goto L71321;
            }
            unset($VbktIGT);
            $VbktIGT=false;
            $AA___A_AA=$VbktIGT;
            $VbkGT=$A_AAA____==2;
            if ($VbkGT) {
                $VbkzAGT=array();
                $VbkzAGT['order_trade_no']=$AA___A___;
                $VbkzAGT['req_seq_id']=$A_AA__AAA;
                $VbkzAGT['org_req_date']=date('Ymd',$A_A_AAAAA['createtime']);
                $VbkzAGT['acct_infos']=$AA___A__A;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $A_AA_A___=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AA_AA_A->fenzhang($A_AA_A___);
                $A_AA_A__A=$VbktIGT;
                $VbkGT=$A_AA_A__A['code']==1;
                if(!($VbkGT))goto L74760;
                unset($VbktIGT);
                $VbktIGT=true;
                $AA___A_AA=$VbktIGT;
                $VbkzAvPGT=array();
                $VbkzAvPGT['uniacid']=UNIACID;
                $VbkzAvPGT['order_no']=$A_A_AAAAA['order_no'];
                $VbkzAvPGT['is_pay']=1;
                $VbkzAvPGU=array();
                $VbkzAvPGU['fenzhang_order_no']=$A_AA__AAA;
                $VbkzAvPGU['fenzhang_status']=1;
                Db::name("bbfx_pay_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
                goto L74760;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['order_no']=$A_A_AAAAA['order_no'];
            $VbkzAvPGT['is_pay']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_pay_order")->where($VbkzAvPGT)->find();
            $A_AA__A_A=$VbktIGT;
            $VbkGT=time()-$A_AA__A_A['paytime'];
            $VbkGU=$VbkGT<300;
            if ($VbkGU) {
                return false;
            }
            unset($VbktIGT);
            $VbktIGT=$A_AA__A_A['transaction_id'];
            $A_AA__AA_=$VbktIGT;
            $VbkzAGT=array();
            $VbkzAGT["level"]=$A_AA__A__;
            $VbkzAGT["type"]=$A_A_AAAAA['platform'];
            $VbkzAGT["out_order_no"]=$A_AA__AAA;
            $VbkzAGT["transaction_id"]=$A_AA__AA_;
            $VbkzAGT["receivers"]=$AA___A__A;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A_AA_A___=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=Wxpay::profitsharing($A_AA_A___);
            $A_AA_A__A=$VbktIGT;
            $VbkGT=$A_AA_A__A['code']==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=true;
                $AA___A_AA=$VbktIGT;
            }
            L74760:
            if ($AA___A_AA) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['uniacid']=UNIACID;
                $VbkzAvPGT['order_trade_no']=$AA___A___;
                $VbkzAvPGU=array();
                $VbkzAvPGU['fenzhang_order_no']=$A_AA__AAA;
                $VbkzAvPGU['fenzhang_status']=1;
                $VbkzAvPGU['fenzhang_time']=time();
                Db::name("bbfx_pay_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
                unset($VbkEc1);
                $VbkEc1=array();
                foreach($A_AA_A_A_ as $A_AAA_A_A=>$A_AAA_AA_){$VbkEc1[$A_AAA_A_A]=$A_AAA_AA_;};
                $Vbk1i=0;
                L75311:
                $VbkGT=$Vbk1i<count($VbkEc1);
                if(!($VbkGT))goto L80045;
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc1);
                $A_AAA_A_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AAA_A_A[$Vbk1i];
                $A_AAA_A_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc1[$A_AAA_A_A];
                $A_AAA_AA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A_AAA_AA_['items'];
                $AA___AA__=$VbktIGT;
                unset($VbkEc2);
                $VbkEc2=array();
                foreach($AA___AA__ as $AA___AA_A=>$AA___AAA_){$VbkEc2[$AA___AA_A]=$AA___AAA_;};
                $Vbk2i=0;
                L75892:
                $VbkGT=$Vbk2i<count($VbkEc2);
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=array_keys($VbkEc2);
                    $AA___AA_A=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$AA___AA_A[$Vbk2i];
                    $AA___AA_A=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbkEc2[$AA___AA_A];
                    $AA___AAA_=$VbktIGT;
                    $VbkzAvPGT=array();
                    $VbkzAvPGT['id']=$AA___AAA_['id'];
                    $VbkzAvPGU=array();
                    $VbkzAvPGU['is_daozhang']=1;
                    $VbkzAvPGU['dztime']=time();
                    Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
                    $VbkGT=$AA___AAA_['user_id']>0;
                    $VbkGV=(bool)$VbkGT;
                    if ($VbkGV) {
                        $VbkGU=$AA___AAA_['money']>0;
                        $VbkGV=(bool)$VbkGU;
                    }
                    if ($VbkGV) {
                        $VbkzAvPGT=array();
                        $VbkzAvPGT['id']=$AA___AAA_['user_id'];
                        Db::name("bbfx_user")->where($VbkzAvPGT)->setInc("commission_total",$AA___AAA_['money']);
                    }
                    $Vbk2i=$Vbk2i+1;
                    goto L75892;
                }
                $Vbk1i=$Vbk1i+1;
                goto L75311;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['order_trade_no']=$AA___A___;
            $VbkzAvPGU=array();
            $VbkzAvPGU['fenzhang_order_no']=$A_AA__AAA;
            $VbkzAvPGU['fenzhang_status']=2;
            Db::name("bbfx_pay_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
            unset($VbkEc1);
            $VbkEc1=array();
            foreach($A_AA_A_A_ as $A_AAA_A_A=>$A_AAA_AA_){$VbkEc1[$A_AAA_A_A]=$A_AAA_AA_;};
            $Vbk1i=0;
            L77838:
            $VbkGT=$Vbk1i<count($VbkEc1);
            if(!($VbkGT))goto L80045;
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A_AAA_A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_AAA_A_A[$Vbk1i];
            $A_AAA_A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A_AAA_A_A];
            $A_AAA_AA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A_AAA_AA_['items'];
            $AA___AA__=$VbktIGT;
            unset($VbkEc2);
            $VbkEc2=array();
            foreach($AA___AA__ as $AA___AA_A=>$AA___AAA_){$VbkEc2[$AA___AA_A]=$AA___AAA_;};
            $Vbk2i=0;
            L78419:
            $VbkGT=$Vbk2i<count($VbkEc2);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc2);
                $AA___AA_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$AA___AA_A[$Vbk2i];
                $AA___AA_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc2[$AA___AA_A];
                $AA___AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=Fenxiao::getTypeText($AA___AAA_['type']);
                $A_AAAA___=$VbktIGT;
                if (empty($A_AAAA___)) {
                    unset($VbktIGT);
                    $VbktIGT="佣金结算";
                    $A_AAAA___=$VbktIGT;
                }
                unset($VbktIGT);
                $VbktIGT=self::setUserCommission($AA___AAA_['user_id'],$AA___AAA_['money'],$AA___AAA_['type'],$A_AAAA___,$AA___AAA_);
                if ($VbktIGT) {
                    $VbkzAvPGT=array();
                    $VbkzAvPGT['id']=$AA___AAA_['id'];
                    $VbkzAvPGU=array();
                    $VbkzAvPGU['is_daozhang']=1;
                    $VbkzAvPGU['dztime']=time();
                    Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
                }
                $Vbk2i=$Vbk2i+1;
                goto L78419;
            }
            $Vbk1i=$Vbk1i+1;
            goto L77838;
        }
        L80045:
        $VbkGT=$A_AAA____==1;
        if ($VbkGT) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['order_no']=$A_A_AAAAA['order_no'];
            $VbkzAvPGT['is_pay']=1;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_pay_order")->where($VbkzAvPGT)->value("transaction_id");
            $A_AA__AA_=$VbktIGT;
            $VbkGT=date('YmdHis') . random(8,true);
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A_AA__AAA=$VbktIGT;
            $VbkzAGT=array();
            $VbkzAGT["level"]=$A_AA__A__;
            $VbkzAGT["type"]=$A_A_AAAAA['platform'];
            $VbkzAGT["out_order_no"]=$A_AA__AAA;
            $VbkzAGT["transaction_id"]=$A_AA__AA_;
            $VbkzAGT["description"]='分账已完成';
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A_AA_A___=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=Wxpay::profitsharingfinish($A_AA_A___);
            $A_AA_A__A=$VbktIGT;
        }
        return true;
}
}
