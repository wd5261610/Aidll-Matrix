<?php
// decompiled from Jiandan.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\RepurchaseJiandan;use app\common\model\bbfxshop\FenxiaoUser;
class Jiandan extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A__A_A__AAA=$Yb1tIGA;
        if (empty($A__A_A__AAA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A_A__AAA=$Yb1tIGA;
        }
        if (!in_array('jiandan',(array)$A__A_A__AAA['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($A__A_A__AAA['fenxiao'] ?? null);
}public static function setJiandanCommission($A__A_A_AAA_,$A__A_A_AAAA,$A__A_AA____,$A__A_AA___A=0)
{
        $__xend_args=array($A__A_A_AAA_,$A__A_A_AAAA,$A__A_AA____,$A__A_AA___A)+func_get_args();
        $A__A_A_AAA_=$__xend_args[0];
        $A__A_A_AAAA=$__xend_args[1];
        $A__A_AA____=$__xend_args[2];
        $A__A_AA___A=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__A_A_A___=$Yb1tIGA;
        $Yb1GA=$A__A_A_A___['is_jiandan']!=1;
        if ($Yb1GA) {
            return false;
        }
        $Yb1GA=$A__A_AA___A==0;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=RepurchaseJiandan::checkRepurchaseGoods($A__A_A_AAAA['goods_id']);
            $A__A_A_A__A=$Yb1tIGA;
            if(!($A__A_A_A__A))goto L2142;
            return true;
        }
        L2142:
        $Yb1GA=$A__A_A_A___['jiandan']['relationship_type']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A__A_A_A___['jiandan']['reward_calculate']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A__A_A_AAAA['user_id']);
            $A__A_A_A_A_=$Yb1tIGA;
            $Yb1GA=$A__A_A_A___['is_selfbuy']==1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A__A_A_A_A_['is_distributor']==1;
                $Yb1GC=(bool)$Yb1GB;
            }
            $Yb1GE=(bool)$Yb1GC;
            if ($Yb1GE) {
                $Yb1GD=$A__A_A_A_A_['distributor_status']==1;
                $Yb1GE=(bool)$Yb1GD;
            }
            if ($Yb1GE) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_A_A_A_['id'];
                $A__A_A_AAA_=$Yb1tIGA;
                goto L3604;
            }
            $Yb1GA=$A__A_A_A_A_['first_sup_uid']>0;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_A_A_A_['first_sup_uid'];
                $A__A_A_AAA_=$Yb1tIGA;
                goto L3604;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A_A_A_A_['sup_uid'];
            $A__A_A_AAA_=$Yb1tIGA;
        }
        L3604:
        unset($Yb1tIGA);
        $Yb1tIGA=1;
        $A__A_A_A_AA=$Yb1tIGA;
        $Yb1GA=$A__A_A_A___['is_jiandan_interval']==1;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A__A_A_AAA_);
            $A__A_A_AA__=$Yb1tIGA;
            if (empty($A__A_A_AA__)) {
                return false;
            }
            $Yb1GA=$A__A_A_A___['jiandan']['relationship_type']==1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A__A_A_AA__['first_sup_uid']>0;
                $Yb1GC=(bool)$Yb1GB;
            }
            $Yb1GE=(bool)$Yb1GC;
            if ($Yb1GE) {
                $Yb1GD=$A__A_A_A___['jiandan']['reward_calculate']!=1;
                $Yb1GE=(bool)$Yb1GD;
            }
            if ($Yb1GE) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_A_AA__['first_sup_uid'];
                $A__A_A_AAA_=$Yb1tIGA;
                goto L4879;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A_A_AA__['sup_uid'];
            $A__A_A_AAA_=$Yb1tIGA;
            L4879:
            unset($Yb1tIGA);
            $Yb1tIGA=2;
            $A__A_A_A_AA=$Yb1tIGA;
        }
        $Yb1GA=$A__A_A_A___['jiandan']['reward_calculate']==1;
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGB=array();
            $Yb1GiWg=self::setJiandanAchievementRewardItem($A__A_A_AAA_,$Yb1zAvPGA,$A__A_A_AAAA,0,$Yb1zAvPGB,$A__A_AA___A);
            return $Yb1GiWg;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels(1);
        $A__A_A_AA_A=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1GiWg=self::setJiandanCommissionItem($A__A_A_AAA_,$Yb1zAvPGA,$A__A_A_AAAA,$A__A_AA____,0,$A__A_A_A_AA,$A__A_AA___A,$A__A_A_AA_A);
        return $Yb1GiWg;
}public static function setJiandanAchievementRewardItem($A__AA____A_,$A__AA____AA,$A__AA___A__,$A__AA___A_A=0,$A__AA___AA_=[],$A__AA___AAA=0)
{
        $__xend_args=array($A__AA____A_,$A__AA____AA,$A__AA___A__,$A__AA___A_A,$A__AA___AA_,$A__AA___AAA)+func_get_args();
        $A__AA____A_=$__xend_args[0];
        $A__AA____AA=$__xend_args[1];
        $A__AA___A__=$__xend_args[2];
        $A__AA___A_A=$__xend_args[3];
        $A__AA___AA_=$__xend_args[4];
        $A__AA___AAA=$__xend_args[5];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__A_AA__A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A__A_AA__A_['jiandan']['achievement_reward'];
        $A__A_AA__AA=$Yb1tIGA;
        $Yb1U=empty($A__A_AA__AA);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A__AA____A_);
        $A__A_AA_A__=$Yb1tIGA;
        $Yb1U=empty($A__A_AA_A__);
        if ($Yb1U) {
            return false;
        }
        $Yb1U=in_array($A__A_AA_A__['id'],$A__AA___AA_);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A__A_AA_A__['id'];
        $A__AA___AA_[]=$Yb1tIGA;
        $Yb1GA=$A__A_AA_A__['is_distributor']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A__A_AA_A__['distributor_status']==1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($A__A_AA_A__['id']);
            $A__A_AA_A_A=$Yb1tIGA;
            $Yb1GA=!empty($A__A_AA_A_A['ids']);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_AA_A_A['ids'];
                $A__A_AA_AA_=$Yb1tIGA;
                goto L8213;
            }
            $Yb1zAGA=array();
            $Yb1zAGA[]=-1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A__A_AA_AA_=$Yb1tIGA;
            L8213:
            $Yb1GA=$A__A_AA__A_['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_AA_A__['id'];
                $A__A_AA_AA_[]=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A__A_AA_AA_;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$A__A_AA_A__['id']);
            $A__A_AA_AAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=-1;
            $A__A_AAA___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A__A_AAA__A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A__A_AA__AA as $A__A_AAA_A_=>$A__A_AAA_AA){$Yb1Ec1[$A__A_AAA_A_]=$A__A_AAA_AA;};
            $Yb11i=0;
            L9032:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A__A_AAA_A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A_AAA_A_[$Yb11i];
                $A__A_AAA_A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A__A_AAA_A_];
                $A__A_AAA_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($A__A_AAA_AA['achievement'],2);
                $A__A_AAAA__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($A__A_AAA_AA['reward'],2);
                $A__A_AAAA_A=$Yb1tIGA;
                $Yb1GA=$A__A_AA_AAA>=$A__A_AAAA__;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__A_AAA_A_;
                    $A__A_AAA___=$Yb1tIGA;
                    $Yb1GA=$A__A_AAAA_A/100;
                    $Yb1GB=$Yb1GA*$A__AA___A__['price'];
                    unset($Yb1tIGC);
                    $Yb1tIGC=$Yb1GB;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGC;
                    $A__A_AAA__A=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L9032;
            }
            $Yb1GA=!in_array($A__A_AAA___,$A__AA____AA);
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A__A_AAA___!=-1;
                $Yb1GC=(bool)$Yb1GB;
            }
            if(!($Yb1GC))goto L14503;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A_AAA___;
            $A__AA____AA[]=$Yb1tIGA;
            $Yb1GA=$A__A_AAA__A-$A__AA___A_A;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A__A_AAAAA_=$Yb1tIGA;
            $Yb1GA=$A__A_AAAAA_>0;
            if(!($Yb1GA))goto L14503;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A_AAA__A;
            $A__AA___A_A=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A__A_AA_A__['id'];
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=$A__AA___A__['user_id'];
            $Yb1zAGA["money"]=$A__A_AAAAA_;
            $Yb1zAGA["type"]=5;
            $Yb1zAGA["order_type"]=$A__AA___AAA;
            $Yb1zAGA["level"]=$A__A_AA_A__['level'];
            $Yb1zAGA["extend"]=$A__A_AAA___;
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A__A_AAAAAA=$Yb1tIGA;
            $Yb1GA=$A__AA___AAA==2;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA___A__['id'];
                $A__A_AAAAAA['order_id']=$Yb1tIGA;
                goto L11886;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA___A__['order_id'];
            $A__A_AAAAAA['order_id']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA___A__['id'];
            $A__A_AAAAAA['og_id']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA___A__['goods_id'];
            $A__A_AAAAAA['goods_id']=$Yb1tIGA;
            L11886:
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=$A__A_AAAAAA['uniacid'];
            $Yb1zAvPGA['order_id']=$A__A_AAAAAA['order_id'];
            $Yb1zAvPGA['og_id']=$A__A_AAAAAA['og_id'];
            $Yb1zAvPGA['type']=$A__A_AAAAAA['type'];
            $Yb1zAvPGA['extend']=$A__A_AAAAAA['extend'];
            $Yb1zAvPGA['order_type']=$A__A_AAAAAA['order_type'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $A__AA______=$Yb1tIGA;
            $Yb1U=empty($A__AA______);
            if(!($Yb1U))goto L14503;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[108]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[108]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[108]=$Yb1tIGA;
                goto L13023;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[108]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[108]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[108]=$Yb1tIGA;
            L13023:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=108;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex33";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____0";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insert($A__A_AAAAAA);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[108];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[108];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[108];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx33);
            if ($Yb1U) {
                throw $Yb1Trx33;
            }
            $Yb1U=isset($Yb1Tex33);
            if(!($Yb1U))goto L14503;
            $Yb1Tex33x=1;
            throw $Yb1Tex33;
        }
        L14503:
        $Yb1GiWg=self::setJiandanAchievementRewardItem($A__A_AA_A__['sup_uid'],$A__AA____AA,$A__AA___A__,$A__AA___A_A,$A__AA___AA_,$A__AA___AAA);
        return $Yb1GiWg;
}public static function setJiandanCommissionItem($A__AA_AA___,$A__AA_AA__A,$A__AA_AA_A_,$A__AA_AA_AA,$A__AA_AAA__=0,$A__AA_AAA_A=1,$A__AA_AAAA_=0,$A__AA_AAAAA,$A__AAA_____=[])
{
        $__xend_args=array($A__AA_AA___,$A__AA_AA__A,$A__AA_AA_A_,$A__AA_AA_AA,$A__AA_AAA__,$A__AA_AAA_A,$A__AA_AAAA_,$A__AA_AAAAA,$A__AAA_____)+func_get_args();
        $A__AA_AA___=$__xend_args[0];
        $A__AA_AA__A=$__xend_args[1];
        $A__AA_AA_A_=$__xend_args[2];
        $A__AA_AA_AA=$__xend_args[3];
        $A__AA_AAA__=$__xend_args[4];
        $A__AA_AAA_A=$__xend_args[5];
        $A__AA_AAAA_=$__xend_args[6];
        $A__AA_AAAAA=$__xend_args[7];
        $A__AAA_____=$__xend_args[8];
        $Yb1BuEt102=array();
        $Yb1BuEt102[]=14;
        $Yb1BuEt102[]=8;
        $Yb1BuEt102[]=6;
        $Yb1BuEt102[]=14;
        $Yb1BuEt102[]=7;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__AA__A___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A__AA_AA___);
        $A__AA__A__A=$Yb1tIGA;
        $Yb1GB=(bool)empty($A__AA__A__A);
        $Yb1GC=!$Yb1GB;
        if ($Yb1GC) {
            $Yb1GA=$A__AA__A___['is_jiandan']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        if ($Yb1GB) {
            return false;
        }
        $Yb1U=in_array($A__AA__A__A['id'],$A__AAA_____);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AA__A__A['id'];
        $A__AAA_____[]=$Yb1tIGA;
        $Yb1OiRy77=2752;
        $Yb1GA=$A__AA__A___['jiandan']['relationship_type']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A__AA__A__A['first_sup_uid']>0;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            $Yb1OiRy77=$Yb1BuEt102[0]*$Yb1BuEt102[3];
            goto L16544;
        }
        $Yb1OiRy77=$Yb1BuEt102[0]*$Yb1BuEt102[3];
        $Yb1OiRy77=$Yb1OiRy77+1107;
        L16544:
        $Yb1GA=9*8;
        $Yb1GB=$Yb1GA+124;
        $Yb1GC=$Yb1OiRy77==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA__A__A['first_sup_uid'];
            $A__AA__A_A_=$Yb1tIGA;
            goto L16973;
        }
        $Yb1GA=3*7;
        $Yb1GB=$Yb1GA+1282;
        $Yb1GC=$Yb1OiRy77==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA__A__A['sup_uid'];
            $A__AA__A_A_=$Yb1tIGA;
        }
        L16973:
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AA_AA_AA[$A__AA__A__A['level']];
        $A__AA__A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AA_AA_A_['price'];
        $A__AA__AA__=$Yb1tIGA;
        $Yb1GA=(bool)empty($A__AA_AA__A);
        $Yb1GH=!$Yb1GA;
        if ($Yb1GH) {
            $Yb1GA=(bool)empty(in_array($A__AA__A__A['level'],$A__AA_AA__A));
        }
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A__AA__A_AA['is_jiandan']==1;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if ($Yb1GE) {
            $Yb1GD=$A__AA__A__A['is_distributor']==1;
            $Yb1GE=(bool)$Yb1GD;
        }
        $Yb1GG=(bool)$Yb1GE;
        if ($Yb1GG) {
            $Yb1GF=$A__AA__A__A['distributor_status']==1;
            $Yb1GG=(bool)$Yb1GF;
        }
        if ($Yb1GG) {
            unset($Yb1tIGA);
            $Yb1tIGA=floatval($A__AA__A_AA['jd_reward']);
            $A__AA__AA_A=$Yb1tIGA;
            $Yb1GA=$A__AA__A___['is_jiandan_jicha']==1;
            if ($Yb1GA) {
                $Yb1GA=$A__AA__AA_A>$A__AA_AAA__;
                if ($Yb1GA) {
                    $Yb1GA=$A__AA__AA_A-$A__AA_AAA__;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A__AA__AAA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AA__AA_A;
                    $A__AA_AAA__=$Yb1tIGA;
                    goto L18754;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $A__AA__AAA_=$Yb1tIGA;
                goto L18754;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA__AA_A;
            $A__AA__AAA_=$Yb1tIGA;
            L18754:
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA__A__A['level'];
            $A__AA_AA__A[]=$Yb1tIGA;
            $Yb1GA=$A__AA__AAA_>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A__AA__A__A['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=$A__AA_AA_A_['user_id'];
                $Yb1zAGA["money"]=$A__AA__AAA_;
                $Yb1zAGA["type"]=5;
                $Yb1zAGA["order_type"]=$A__AA_AAAA_;
                $Yb1zAGA["level"]=$A__AA__A__A['level'];
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AA__AAAA=$Yb1tIGA;
                $Yb1GA=$A__AA_AAAA_==2;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AA_AA_A_['id'];
                    $A__AA__AAAA['order_id']=$Yb1tIGA;
                    goto L19978;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA_AA_A_['order_id'];
                $A__AA__AAAA['order_id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA_AA_A_['id'];
                $A__AA__AAAA['og_id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA_AA_A_['goods_id'];
                $A__AA__AAAA['goods_id']=$Yb1tIGA;
                L19978:
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=$A__AA__AAAA['uniacid'];
                $Yb1zAvPGA['order_id']=$A__AA__AAAA['order_id'];
                $Yb1zAvPGA['og_id']=$A__AA__AAAA['og_id'];
                $Yb1zAvPGA['type']=$A__AA__AAAA['type'];
                $Yb1zAvPGA['level']=$A__AA__AAAA['level'];
                $Yb1zAvPGA['order_type']=$A__AA__AAAA['order_type'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $A__AA_A____=$Yb1tIGA;
                $Yb1U=empty($A__AA_A____);
                if(!($Yb1U))goto L23096;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[182]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[182]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[182]=$Yb1tIGA;
                    goto L21113;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[182]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[182]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[182]=$Yb1tIGA;
                L21113:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=182;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Tex57";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____1";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A__AA__AAAA);
                $A__AA_A___A=$Yb1tIGA;
                $Yb1GA=$A__AA_AAAA_!=2;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AA__AAAA;
                    $A__AA_A__A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AA_A___A;
                    $A__AA_A__A_['id']=$Yb1tIGA;
                    \app\common\model\bbfxshop\QueueAward::setQueueAward($A__AA_A__A_,$A__AA_AA_A_);
                    \app\common\model\bbfxshop\JiandanRecommend::setReward($A__AA_A__A_,$A__AA_AA_A_,$A__AA_AA_AA);
                }
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[182];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[182];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[182];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trx57);
                if ($Yb1U) {
                    throw $Yb1Trx57;
                }
                $Yb1U=isset($Yb1Tex57);
                if(!($Yb1U))goto L23096;
                $Yb1Tex57x=1;
                throw $Yb1Tex57;
            }
            L23096:
            self::setJiandanPingjiCommission($A__AA__A_A_,$A__AA__A_AA,$A__AA_AA_A_,$A__AA_AAAA_,$A__AA_AAAAA);
        }
        unset($Yb1tIGA);
        $Yb1tIGA=intval($A__AA__A___['jiandan_level']);
        $A__AA_A_A__=$Yb1tIGA;
        $Yb1GA=$A__AA_A_A__>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["type"]=5;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A__AA_A_A_A=$Yb1tIGA;
            $Yb1GA=$A__AA_AAAA_==2;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA_AA_A_['id'];
                $A__AA_A_A_A['order_id']=$Yb1tIGA;
                goto L24254;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA_AA_A_['order_id'];
            $A__AA_A_A_A['order_id']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA_AA_A_['id'];
            $A__AA_A_A_A['og_id']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AA_AA_A_['goods_id'];
            $A__AA_A_A_A['goods_id']=$Yb1tIGA;
            L24254:
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($A__AA_A_A_A)->count();
            $A__AA_A_AA_=$Yb1tIGA;
            $Yb1GA=$A__AA_A_A__<=$A__AA_A_AA_;
            if(!($Yb1GA))goto L24528;
            return false;
        }
        L24528:
        unset($Yb1tIGA);
        $Yb1tIGA=intval($A__AA__A___['jiandan_level']);
        $A__AA_A_AAA=$Yb1tIGA;
        $Yb1GA=!empty($A__AA__A_A_);
        $Yb1GB=(bool)$Yb1GA;
        if ($Yb1GB) {
            $Yb1GB=(bool)empty($A__AA__A_AA['maxLevel']);
        }
        $Yb1GH=(bool)$Yb1GB;
        if ($Yb1GH) {
            $Yb1GC=$A__AA_A_AAA<=0;
            $Yb1GG=(bool)$Yb1GC;
            if (!$Yb1GG) {
                $Yb1GD=$A__AA_A_AAA>0;
                $Yb1GF=(bool)$Yb1GD;
                if ($Yb1GF) {
                    $Yb1GE=$A__AA_A_AAA>$A__AA_AAA_A;
                    $Yb1GF=(bool)$Yb1GE;
                }
                $Yb1GG=(bool)$Yb1GF;
            }
            $Yb1GH=(bool)$Yb1GG;
        }
        if ($Yb1GH) {
            $Yb1oB9=$A__AA_AAA_A;
            $Yb1oB10=$A__AA_AAA_A+1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1oB10;
            $A__AA_AAA_A=$Yb1tIGA;
            self::setJiandanCommissionItem($A__AA__A_A_,$A__AA_AA__A,$A__AA_AA_A_,$A__AA_AA_AA,$A__AA_AAA__,$A__AA_AAA_A,$A__AA_AAAA_,$A__AA_AAAAA,$A__AAA_____);
        }
        return;
}public static function setJiandanPingjiCommission($A__AAA_A_A_,$A__AAA_A_AA,$A__AAA_AA__,$A__AAA_AA_A=0,$A__AAA_AAA_,$A__AAA_AAAA=[])
{
        $__xend_args=array($A__AAA_A_A_,$A__AAA_A_AA,$A__AAA_AA__,$A__AAA_AA_A,$A__AAA_AAA_,$A__AAA_AAAA)+func_get_args();
        $A__AAA_A_A_=$__xend_args[0];
        $A__AAA_A_AA=$__xend_args[1];
        $A__AAA_AA__=$__xend_args[2];
        $A__AAA_AA_A=$__xend_args[3];
        $A__AAA_AAA_=$__xend_args[4];
        $A__AAA_AAAA=$__xend_args[5];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__AAA____A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A__AAA_A_A_);
        $A__AAA___A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=round($A__AAA_A_AA['jd_pingji_reward'],2);
        $A__AAA___AA=$Yb1tIGA;
        $Yb1GB=(bool)empty($A__AAA___A_);
        if (!$Yb1GB) {
            $Yb1GA=$A__AAA____A['is_jiandan']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if (!$Yb1GD) {
            $Yb1GC=$A__AAA____A['is_jiandan_pingji']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        $Yb1GE=(bool)$Yb1GD;
        if (!$Yb1GE) {
            $Yb1GE=(bool)empty($A__AAA___AA);
        }
        $Yb1GG=(bool)$Yb1GE;
        if (!$Yb1GG) {
            $Yb1GF=$A__AAA___AA<=0;
            $Yb1GG=(bool)$Yb1GF;
        }
        if ($Yb1GG) {
            return false;
        }
        $Yb1U=in_array($A__AAA___A_['id'],$A__AAA_AAAA);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AAA___A_['id'];
        $A__AAA_AAAA[]=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AAA_AAA_[$A__AAA_A_AA['id']]['sort'];
        $A__AAA__A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A__AAA_AAA_[$A__AAA___A_['level']]['sort'];
        $A__AAA__A_A=$Yb1tIGA;
        $Yb1GA=$A__AAA___A_['is_distributor']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A__AAA___A_['distributor_status']==1;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if ($Yb1GE) {
            $Yb1GD=$A__AAA__A__==$A__AAA__A_A;
            $Yb1GE=(bool)$Yb1GD;
        }
        if ($Yb1GE) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AAA___AA;
            $A__AAA__AA_=$Yb1tIGA;
            $Yb1GA=$A__AAA__AA_>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A__AAA___A_['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=$A__AAA_AA__['user_id'];
                $Yb1zAGA["money"]=$A__AAA__AA_;
                $Yb1zAGA["type"]=53;
                $Yb1zAGA["order_type"]=$A__AAA_AA_A;
                $Yb1zAGA["level"]=$A__AAA___A_['level'];
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AAA__AAA=$Yb1tIGA;
                $Yb1GA=$A__AAA_AA_A==2;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AAA_AA__['id'];
                    $A__AAA__AAA['order_id']=$Yb1tIGA;
                    goto L29723;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA_AA__['order_id'];
                $A__AAA__AAA['order_id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA_AA__['id'];
                $A__AAA__AAA['og_id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA_AA__['goods_id'];
                $A__AAA__AAA['goods_id']=$Yb1tIGA;
                L29723:
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=$A__AAA__AAA['uniacid'];
                $Yb1zAvPGA['order_id']=$A__AAA__AAA['order_id'];
                $Yb1zAvPGA['og_id']=$A__AAA__AAA['og_id'];
                $Yb1zAvPGA['type']=$A__AAA__AAA['type'];
                $Yb1zAvPGA['level']=$A__AAA__AAA['level'];
                $Yb1zAvPGA['order_type']=$A__AAA__AAA['order_type'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->count();
                $A__AAA_A___=$Yb1tIGA;
                $Yb1GA=$A__AAA_A___<=1;
                if(!($Yb1GA))goto L32326;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[269]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[269]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[269]=$Yb1tIGA;
                    goto L30870;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[269]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[269]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[269]=$Yb1tIGA;
                L30870:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=269;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Tex7o";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____2";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                Db::name("bbfx_fenxiao_order")->insert($A__AAA__AAA);
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[269];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[269];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[269];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trx7o);
                if ($Yb1U) {
                    throw $Yb1Trx7o;
                }
                $Yb1U=isset($Yb1Tex7o);
                if(!($Yb1U))goto L32326;
                $Yb1Tex7ox=1;
                throw $Yb1Tex7o;
            }
            L32326:
            return false;
        }
        $Yb1GA=$A__AAA___A_['sup_uid']<=0;
        if ($Yb1GA) {
            return false;
        }
        $Yb1GiWg=self::setJiandanPingjiCommission($A__AAA___A_['sup_uid'],$A__AAA_A_AA,$A__AAA_AA__,$A__AAA_AA_A,$A__AAA_AAA_,$A__AAA_AAAA);
        return $Yb1GiWg;
}
}
