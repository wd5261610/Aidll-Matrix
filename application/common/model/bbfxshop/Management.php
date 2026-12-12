<?php
// decompiled from Management.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use think\Cache;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Management extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A_A_____AA=$Yb1tIGA;
        if (empty($A_A_____AA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A_____AA=$Yb1tIGA;
        }
        if (!in_array('management',(array)$A_A_____AA['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_A_____AA['fenxiao']['is_selfbuy'];
        $A_A_____AA['management']['is_selfbuy']=$Yb1tIGA;
        return ($A_A_____AA['management'] ?? null);
}public static function setManagementRewardCommission($A_A___A__A,$A_A___A_A_,$A_A___A_AA,$A_A___AA__)
{
        $__xend_args=array($A_A___A__A,$A_A___A_A_,$A_A___A_AA,$A_A___AA__)+func_get_args();
        $A_A___A__A=$__xend_args[0];
        $A_A___A_A_=$__xend_args[1];
        $A_A___A_AA=$__xend_args[2];
        $A_A___AA__=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_A____A__=$Yb1tIGA;
        $Yb1GA=$A_A____A__['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_A____A__['management_type']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        $Yb1GA=$A_A____A__['repurchase_xd_calculate']==1;
        if (!($Yb1GA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A___A_AA['user_id']);
            $A_A____AA_=$Yb1tIGA;
            $A_A____A_A=$Yb1tIGA;
        } else {
            if (is_array($A_A___A__A)) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_A___A__A;
                $A_A____A_A=$Yb1tIGA;
                goto L2531;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A___A__A);
            $A_A____A_A=$Yb1tIGA;
            L2531:
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A___A_AA['user_id']);
            $A_A____AAA=$Yb1tIGA;
            $Yb1GA=$A_A____A__['is_selfbuy']==1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A_A____AAA['is_distributor']==1;
                $Yb1GC=(bool)$Yb1GB;
            }
            $Yb1GE=(bool)$Yb1GC;
            if ($Yb1GE) {
                $Yb1GD=$A_A____AAA['distributor_status']==1;
                $Yb1GE=(bool)$Yb1GD;
            }
            if ($Yb1GE) {
                $Yb1GA=$A_A____A__['relationship_type']==1;
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$A_A____AAA['first_sup_uid']>0;
                    $Yb1GC=(bool)$Yb1GB;
                }
                if(!($Yb1GC))goto L4117;
                goto L4117;
            }
            $Yb1GA=$A_A____A__['relationship_type']==1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A_A____AAA['first_sup_uid']>0;
                $Yb1GC=(bool)$Yb1GB;
            }
            if(!($Yb1GC))goto L4117;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A____AAA['first_sup_uid'];
            $A_A____A_A=$Yb1tIGA;
        }
        L4117:
        $Yb1zAvPGA=array();
        unset($Yb1tIvPGA);
        $Yb1tIvPGA=$Yb1zAvPGA;
        $A_A___A___=$Yb1tIvPGA;
        $Yb1GiWg=self::setManagementRewardCommissionLayer($A_A____A_A,$A_A___A_A_,$A_A___A_AA,$A_A___AA__,$Yb1tIvPGA);
        return $Yb1GiWg;
}public static function setManagementRewardCommissionLayer($A_A__A_AAA,$A_A__AA___,$A_A__AA__A,$A_A__AA_A_,$A_A__AA_AA=[])
{
        $__xend_args=array($A_A__A_AAA,$A_A__AA___,$A_A__AA__A,$A_A__AA_A_,$A_A__AA_AA)+func_get_args();
        $A_A__A_AAA=$__xend_args[0];
        $A_A__AA___=$__xend_args[1];
        $A_A__AA__A=$__xend_args[2];
        $A_A__AA_A_=$__xend_args[3];
        $A_A__AA_AA=$__xend_args[4];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_A___AA_A=$Yb1tIGA;
        $Yb1U=is_array($A_A__A_AAA);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A__A_AAA;
            $A_A___AAA_=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A__A_AAA);
            $A_A___AAA_=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($A_A___AAA_);
        if (!$Yb1GB) {
            $Yb1GA=$A_A___AA_A['status']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        $Yb1GG=!$Yb1GD;
        if ($Yb1GG) {
            $Yb1GC=$A_A___AA_A['management_type']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        $Yb1GE=(bool)$Yb1GD;
        $Yb1GF=!$Yb1GE;
        if ($Yb1GF) {
            $Yb1GE=(bool)in_array($A_A___AAA_['id'],$A_A__AA_AA);
        }
        if ($Yb1GE) {
            return false;
        }
        $Yb1GA=$A_A___AA_A['relationship_type']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A_A___AAA_['first_sup_uid']>0;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A___AAA_['first_sup_uid'];
            $A_A___AAAA=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A___AAA_['sup_uid'];
            $A_A___AAAA=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_A___AAA_['id'];
        $A_A__AA_AA[]=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=iunserializer($A_A__AA__A['goods_info']);
        $A_A__A____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=iunserializer($A_A__A____['plugin']);
        $A_A__A___A=$Yb1tIGA;
        $Yb1GA=!empty($A_A__A___A['management']);
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A_A__A___A['management']['status']===0;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_A__AA_A_[$A_A___AAA_['level']];
        $A_A__A__A_=$Yb1tIGA;
        $Yb1GA=floatval($A_A__A__A_['management_reward'])-$A_A__AA___;
        unset($Yb1tIGB);
        $Yb1tIGB=$Yb1GA;
        $A_A__A__AA=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=round($A_A__A__AA,2);
        $A_A__A__AA=$Yb1tIGA;
        $Yb1GA=$A_A__A__AA>0;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A_A__A__A_['is_management']==1;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if ($Yb1GE) {
            $Yb1GD=$A_A___AAA_['is_distributor']==1;
            $Yb1GE=(bool)$Yb1GD;
        }
        $Yb1GG=(bool)$Yb1GE;
        if ($Yb1GG) {
            $Yb1GF=$A_A___AAA_['distributor_status']==1;
            $Yb1GG=(bool)$Yb1GF;
        }
        if ($Yb1GG) {
            unset($Yb1tIGA);
            $Yb1tIGA=floatval($A_A__A__A_['management_reward']);
            $A_A__AA___=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A_A___AAA_['id'];
            $Yb1zAGA["order_id"]=$A_A__AA__A['order_id'];
            $Yb1zAGA["og_id"]=$A_A__AA__A['id'];
            $Yb1zAGA["goods_id"]=$A_A__AA__A['goods_id'];
            $Yb1zAGA["xd_uid"]=$A_A__AA__A['user_id'];
            $Yb1zAGA["money"]=$A_A__A__AA;
            $Yb1zAGA["type"]=15;
            $Yb1zAGA["level"]=$A_A___AAA_['level'];
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_A__A_A__=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['order_id']=$A_A__A_A__['order_id'];
            $Yb1zAvPGA['og_id']=$A_A__A_A__['og_id'];
            $Yb1zAvPGA['type']=$A_A__A_A__['type'];
            $Yb1zAvPGA['level']=$A_A__A_A__['level'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $A_A__A_A_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=false;
            $A_A__A_A_A=$Yb1tIGA;
            $Yb1U=empty($A_A__A_A_A);
            if(!($Yb1U))goto L12194;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[90]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[90]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[90]=$Yb1tIGA;
                goto L10380;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[90]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[90]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[90]=$Yb1tIGA;
            L10380:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=90;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex2k";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____0";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_A__A_A__);
            if ($A_A___AAAA>0) {
                self::setManagementAssistantRewardCommission($A_A___AAAA,$A_A__A__AA,$A_A__AA__A,$A_A__AA_A_);
                self::setManagementPingjiRewardCommission($A_A___AAAA,$A_A__A__AA,$A_A___AAA_['level'],$A_A__AA__A,$A_A__AA_A_);
            }
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[90];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[90];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[90];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx2k);
            if ($Yb1U) {
                throw $Yb1Trx2k;
            }
            $Yb1U=isset($Yb1Tex2k);
            if(!($Yb1U))goto L12194;
            $Yb1Tex2kx=1;
            throw $Yb1Tex2k;
        }
        L12194:
        $Yb1GA=$A_A___AAAA>0;
        $Yb1GB=(bool)$Yb1GA;
        if ($Yb1GB) {
            $Yb1GB=(bool)empty($A_A__A__A_['maxLevel']);
        }
        if ($Yb1GB) {
            $Yb1GiWg=self::setManagementRewardCommissionLayer($A_A___AAAA,$A_A__AA___,$A_A__AA__A,$A_A__AA_A_,$A_A__AA_AA);
            return $Yb1GiWg;
        }
        return;
}public static function setManagementPingjiRewardCommission($A_A_A__A__,$A_A_A__A_A,$A_A_A__AA_,$A_A_A__AAA,$A_A_A_A___)
{
        $__xend_args=array($A_A_A__A__,$A_A_A__A_A,$A_A_A__AA_,$A_A_A__AAA,$A_A_A_A___)+func_get_args();
        $A_A_A__A__=$__xend_args[0];
        $A_A_A__A_A=$__xend_args[1];
        $A_A_A__AA_=$__xend_args[2];
        $A_A_A__AAA=$__xend_args[3];
        $A_A_A_A___=$__xend_args[4];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_A__AAA__=$Yb1tIGA;
        $Yb1GA=$A_A__AAA__['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        $Yb1U=is_array($A_A_A__A__);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A_A__A__;
            $A_A__AAA_A=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A_A__A__);
            $A_A__AAA_A=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($A_A__AAA_A);
        if (!$Yb1GB) {
            $Yb1GA=$A_A__AAA_A['is_distributor']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if (!$Yb1GD) {
            $Yb1GC=$A_A__AAA_A['distributor_status']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            return false;
        }
        $Yb1GA=$A_A_A__AA_!=$A_A__AAA_A['level'];
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_A_A_A___[$A_A__AAA_A['level']];
        $A_A__AAAA_=$Yb1tIGA;
        $Yb1GA=$A_A__AAAA_['is_management']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($A_A__AAAA_['management_pingji_reward'],2);
        $A_A__AAAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $A_A_A_____=$Yb1tIGA;
        $Yb1GA=$A_A__AAAAA>0;
        if ($Yb1GA) {
            $Yb1GA=$A_A__AAAAA/1000;
            $Yb1GB=$Yb1GA*$A_A_A__AAA['price'];
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A_A_A_____=$Yb1tIGA;
        }
        $Yb1GA=$A_A_A_____>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A_A__AAA_A['id'];
            $Yb1zAGA["order_id"]=$A_A_A__AAA['order_id'];
            $Yb1zAGA["og_id"]=$A_A_A__AAA['id'];
            $Yb1zAGA["goods_id"]=$A_A_A__AAA['goods_id'];
            $Yb1zAGA["xd_uid"]=$A_A_A__AAA['user_id'];
            $Yb1zAGA["money"]=$A_A_A_____;
            $Yb1zAGA["type"]=49;
            $Yb1zAGA["level"]=$A_A__AAA_A['level'];
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_A_A____A=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['order_id']=$A_A_A____A['order_id'];
            $Yb1zAvPGA['og_id']=$A_A_A____A['og_id'];
            $Yb1zAvPGA['type']=$A_A_A____A['type'];
            $Yb1zAvPGA['level']=$A_A_A____A['level'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $A_A_A___A_=$Yb1tIGA;
            $Yb1U=empty($A_A_A___A_);
            if(!($Yb1U))goto L19210;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[154]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[154]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[154]=$Yb1tIGA;
                goto L17751;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[154]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[154]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[154]=$Yb1tIGA;
            L17751:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=154;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex4e";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____1";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_A_A____A);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[154];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[154];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[154];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx4e);
            if ($Yb1U) {
                throw $Yb1Trx4e;
            }
            $Yb1U=isset($Yb1Tex4e);
            if(!($Yb1U))goto L19210;
            $Yb1Tex4ex=1;
            throw $Yb1Tex4e;
        }
        L19210:
        return;
}public static function setManagementAssistantRewardCommission($A_A_AA___A,$A_A_AA__A_,$A_A_AA__AA,$A_A_AA_A__)
{
        $__xend_args=array($A_A_AA___A,$A_A_AA__A_,$A_A_AA__AA,$A_A_AA_A__)+func_get_args();
        $A_A_AA___A=$__xend_args[0];
        $A_A_AA__A_=$__xend_args[1];
        $A_A_AA__AA=$__xend_args[2];
        $A_A_AA_A__=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_A_A_A__A=$Yb1tIGA;
        $Yb1GA=$A_A_A_A__A['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_A_A_A__A['is_management_assistant_reward']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        $Yb1U=is_array($A_A_AA___A);
        if (!($Yb1U)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A_AA___A;
            $A_A_A_A_A_=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_A_AA___A);
            $A_A_A_A_A_=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($A_A_A_A_A_);
        if (!$Yb1GB) {
            $Yb1GA=$A_A_A_A_A_['is_distributor']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if (!$Yb1GD) {
            $Yb1GC=$A_A_A_A_A_['distributor_status']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_A_AA_A__[$A_A_A_A_A_['level']];
        $A_A_A_A_AA=$Yb1tIGA;
        $Yb1GA=$A_A_A_A_AA['is_management']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($A_A_A_A_AA['management_assistant_reward'],2);
        $A_A_A_AA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $A_A_A_AA_A=$Yb1tIGA;
        $Yb1GA=$A_A_A_AA__>0;
        if ($Yb1GA) {
            $Yb1GA=$A_A_A_AA__/100;
            $Yb1GB=$Yb1GA*$A_A_AA__A_;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A_A_A_AA_A=$Yb1tIGA;
        }
        $Yb1GA=$A_A_A_AA_A>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A_A_A_A_A_['id'];
            $Yb1zAGA["order_id"]=$A_A_AA__AA['order_id'];
            $Yb1zAGA["og_id"]=$A_A_AA__AA['id'];
            $Yb1zAGA["goods_id"]=$A_A_AA__AA['goods_id'];
            $Yb1zAGA["xd_uid"]=$A_A_AA__AA['user_id'];
            $Yb1zAGA["money"]=$A_A_A_AA_A;
            $Yb1zAGA["type"]=32;
            $Yb1zAGA["level"]=$A_A_A_A_A_['level'];
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_A_A_AAA_=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['order_id']=$A_A_A_AAA_['order_id'];
            $Yb1zAvPGA['og_id']=$A_A_A_AAA_['og_id'];
            $Yb1zAvPGA['type']=$A_A_A_AAA_['type'];
            $Yb1zAvPGA['level']=$A_A_A_AAA_['level'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $A_A_A_AAAA=$Yb1tIGA;
            $Yb1U=empty($A_A_A_AAAA);
            if(!($Yb1U))goto L25548;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[206]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[206]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[206]=$Yb1tIGA;
                goto L24089;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[206]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[206]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[206]=$Yb1tIGA;
            L24089:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=206;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex5v";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____2";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_A_A_AAA_);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[206];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[206];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[206];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx5v);
            if ($Yb1U) {
                throw $Yb1Trx5v;
            }
            $Yb1U=isset($Yb1Tex5v);
            if(!($Yb1U))goto L25548;
            $Yb1Tex5vx=1;
            throw $Yb1Tex5v;
        }
        L25548:
        return;
}public static function setManagementAloneAssistantRewardCommission($A_AA______,$A_AA_____A,$A_AA____A_,$A_AA____AA=[])
{
        $__xend_args=array($A_AA______,$A_AA_____A,$A_AA____A_,$A_AA____AA)+func_get_args();
        $A_AA______=$__xend_args[0];
        $A_AA_____A=$__xend_args[1];
        $A_AA____A_=$__xend_args[2];
        $A_AA____AA=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_A_AA_A_A=$Yb1tIGA;
        $Yb1GA=$A_A_AA_A_A['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_A_AA_A_A['is_management_assistant_reward']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        $Yb1U=is_array($A_AA______);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA______;
            $A_A_AA_AA_=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($A_AA______);
            $A_A_AA_AA_=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($A_A_AA_AA_);
        if (!$Yb1GB) {
            $Yb1GA=$A_A_AA_AA_['is_distributor']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if (!$Yb1GD) {
            $Yb1GC=$A_A_AA_AA_['distributor_status']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            return false;
        }
        $Yb1U=empty($A_AA____AA);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoLevel::getLevels(1);
            $A_AA____AA=$Yb1tIGA;
        }
        $Yb1GA=$A_AA____AA[$A_A_AA_AA_['level']]['is_management']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($A_AA____AA[$A_A_AA_AA_['level']]['management_assistant_reward'],2);
        $A_A_AA_AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $A_A_AAA___=$Yb1tIGA;
        $Yb1GA=$A_A_AA_AAA>0;
        if ($Yb1GA) {
            $Yb1GA=$A_A_AA_AAA/100;
            $Yb1GB=$Yb1GA*$A_AA_____A;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A_A_AAA___=$Yb1tIGA;
        }
        $Yb1GA=$A_A_AAA___>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A_A_AA_AA_['id'];
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=0;
            $Yb1zAGA["money"]=$A_A_AAA___;
            $Yb1zAGA["type"]=32;
            $Yb1zAGA["level"]=$A_A_AA_AA_['level'];
            $Yb1zAGA["is_daozhang"]=1;
            $Yb1zAGA["dztime"]=time();
            $Yb1zAGA["extend"]=$A_AA____A_;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_A_AAA__A=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=$A_A_AAA__A['uniacid'];
            $Yb1zAvPGA['type']=$A_A_AAA__A['type'];
            $Yb1zAvPGA['extend']=$A_A_AAA__A['extend'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $A_A_AAA_A_=$Yb1tIGA;
            $Yb1U=empty($A_A_AAA_A_);
            if(!($Yb1U))goto L32978;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[262]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[262]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[262]=$Yb1tIGA;
                goto L30697;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[262]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[262]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[262]=$Yb1tIGA;
            L30697:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=262;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex7h";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____3";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A_A_AAA__A);
            $A_A_AAA_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_A_AAA__A;
            $A_A_AAAA__=$Yb1tIGA;
            if ($A_A_AAA_AA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_A_AAA_AA;
                $A_A_AAAA__['id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::getTypeText($A_A_AAAA__['type']);
                $A_A_AAAA_A=$Yb1tIGA;
                if (empty($A_A_AAAA_A)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA="佣金结算";
                    $A_A_AAAA_A=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_AAAA__['user_id'],$A_A_AAAA__['money'],$A_A_AAAA__['type'],$A_A_AAAA_A,$A_A_AAAA__);
                $A_A_AAAAA_=$Yb1tIGA;
            }
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[262];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[262];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[262];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx7h);
            if ($Yb1U) {
                throw $Yb1Trx7h;
            }
            $Yb1U=isset($Yb1Tex7h);
            if(!($Yb1U))goto L32978;
            $Yb1Tex7hx=1;
            throw $Yb1Tex7h;
        }
        L32978:
        return;
}public static function setManagementCommission()
{
        $__xend_args=array()+func_get_args();
        $Yb1BuEt66=array();
        $Yb1BuEt66[]=13;
        $Yb1BuEt66[]=3;
        $Yb1BuEt66[]=20;
        $Yb1BuEt66[]=13;
        $Yb1BuEt66[]=2;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AA___A__=$Yb1tIGA;
        $Yb1GA=$A_AA___A__['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$A_AA___A__['management_type']!=2;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Fenxiao::getSet();
        $A_AA___A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AA___A__['management_reward'];
        $A_AA___AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AA___A__['management_remove_daqu'];
        $A_AA___AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AA___A__['year_month_jisuan'];
        $A_AA__A___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(1,intval($A_AA___A__['management_jiesuan_day']));
        $A_AA__A__A=$Yb1tIGA;
        $Yb1U=empty($A_AA___AA_);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=intval(date("d"));
        $A_AA__A_A_=$Yb1tIGA;
        $Yb1GA=$A_AA__A_A_>$A_AA__A__A;
        if ($Yb1GA) {
            return false;
        }
        $Yb1GA=$A_AA__A_A_<$A_AA__A__A;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=date("m");
            $A_AA__A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=date("m",strtotime("+1 day"));
            $A_AA__AA__=$Yb1tIGA;
            $Yb1GA=$A_AA__A_AA==$A_AA__AA__;
            if(!($Yb1GA))goto L35394;
            return false;
        }
        L35394:
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $A_AA__AA_A=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$A_AA__AA_A;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=15;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $A_AA__AAA_=$Yb1tIGA;
        $Yb1GA=!empty($A_AA__AAA_);
        if ($Yb1GA) {
            return false;
        }
        $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $A_AA__AAAA=$Yb1tIGB;
        $Yb1vPGA=date("Y-m-01 00:00:00",$A_AA__AAAA) . " +1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $A_AA_A____=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime("-1 year");
        $A_AA_A___A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=time();
        $A_AA_A__A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels();
        $A_AA_A__AA=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AA_A_A__=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AA_A_A_A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A_AA_A__AA as $A_AA_A_AA_=>$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=$A_AA_A_AAA;};
        $Yb11i=0;
        L36990:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A_AA_A_AA_];
            $A_AA_A_AAA=$Yb1tIGA;
            $Yb1GA=$A_AA_A_AAA['is_management']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=intval($A_AA_A_AAA['id']);
                $A_AA_A_A__[]=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_A_AAA;
            $A_AA_A_A_A[$A_AA_A_AAA['id']]=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L36990;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='in';
        $Yb1zAvPvPGA[]=$A_AA_A_A__;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
        $Yb1zAvPGB['status']=1;
        $Yb1zAvPGB['is_distributor']=1;
        $Yb1zAvPGB['distributor_status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
        $A_AA_AA___=$Yb1tIGA;
        $Yb1U=empty($A_AA_AA___);
        if ($Yb1U) {
            return false;
        }
        $Yb1OiRy390=8010;
        $Yb1GA=$A_AA___A__['management_jisuan']==2;
        if ($Yb1GA) {
            $Yb1OiRy390=$Yb1BuEt66[2]*$Yb1BuEt66[3];
            goto L39298;
        }
        $Yb1OiRy390=$Yb1BuEt66[2]*$Yb1BuEt66[3];
        $Yb1OiRy390=6670+$Yb1OiRy390;
        L39298:
        $Yb1GA=12*10;
        $Yb1GB=$Yb1GA+6810;
        $Yb1GC=$Yb1OiRy390==$Yb1GB;
        if ($Yb1GC) {
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AAAA__AA=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_AA___ as $A_AA_A_AA_=>$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=$A_AA_A_AAA;};
            $Yb11i=0;
            L39655:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A_AA_A_AA_];
                $A_AA_A_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AAA['id'];
                $A_AAAA__AA[]=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L39655;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AAAA_A__=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_AA___ as $A_AA_A_AA_=>$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=$A_AA_A_AAA;};
            $Yb11i=0;
            L40389:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A_AA_A_AA_];
                $A_AA_A_AAA=$Yb1tIGA;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$A_AAAA__AA;
                $Yb1vPvPvPGA="%-" . $A_AA_A_AAA['id'];
                $Yb1vPvPvPGB=$Yb1vPvPvPGA . "-%";
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='like';
                $Yb1zAvPvPGB[]=$Yb1vPvPvPGB;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['uniacid']=UNIACID;
                $Yb1zAvPGC['id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['sup_path']=$Yb1zAvPvPGB;
                $Yb1zAvPGC['status']=1;
                unset($Yb1tIGC);
                $Yb1tIGC=Db::name("bbfx_user")->where($Yb1zAvPGC)->count();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $A_AAAA_A_A=$Yb1tIGA;
                if ($A_AAAA_A_A==0) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_AAA;
                    $A_AAAA_A__[]=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L40389;
            }
            $Yb1U=empty($A_AAAA_A__);
            if ($Yb1U) {
                return false;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AAAA_AA_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AAAA_A__ as $A_AA_A_AA_=>$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=$A_AA_A_AAA;};
            $Yb11i=0;
            L42014:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
                $A_AA_A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A_AA_A_AA_];
                $A_AA_A_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=self::getManagementCommissionItemData($A_AA_A_AAA,$A_AA__AAAA,$A_AA_A____,$A_AA_A_A__);
                $A_AAAA_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=array_merge($A_AAAA_AA_,$A_AAAA_AAA);
                $A_AAAA_AA_=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L42014;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoLevel::getLevels(1);
            $A_AAAAA___=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_AA___ as $A_AA_A_AA_=>$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=$A_AA_A_AAA;};
            $Yb11i=0;
            L42927:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L70181;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A_AA_A_AA_];
            $A_AA_A_AAA=$Yb1tIGA;
            $Yb1vPGA='u' . $A_AA_A_AAA['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$A_AAAA_AA_[$Yb1vPGA];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A_AAAA_AAA=$Yb1tIGA;
            $Yb1GA=(float)$A_AAAA_AAA['reward_money'];
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A_AAAAA__A=$Yb1tIGA;
            $Yb1GA=(float)$A_AAAA_AAA['reward'];
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A_AAA_AA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=self::getManagementCommissionItemMoney($A_AA_A_AAA,$A_AAAAA__A,$A_AAA_AA__,$A_AAAA_AA_);
            $A_AAA_AA_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AAA_AA_A;
            $A_AAAA_AAA['money']=$Yb1tIGA;
            $Yb1vPGA='u' . $A_AA_A_AAA['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$A_AAAA_AAA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A_AAAA_AA_[$Yb1vPGA]=$Yb1tIGA;
            $Yb1GA=$A_AAA_AA_A>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A_AA_A_AAA['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=0;
                $Yb1zAGA["money"]=$A_AAA_AA_A;
                $Yb1zAGA["type"]=15;
                $Yb1zAGA["level"]=0;
                $Yb1zAGA["status"]=1;
                $Yb1zAGA["is_daozhang"]=1;
                $Yb1zAGA["dztime"]=time();
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_AAA_AAA_=$Yb1tIGA;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='>';
                $Yb1zAvPvPGA[]=$A_AA_A____;
                $Yb1zAvPGB=array();
                $Yb1zAvPGB['uniacid']=$A_AAA_AAA_['uniacid'];
                $Yb1zAvPGB["user_id"]=$A_AAA_AAA_['user_id'];
                $Yb1zAvPGB['type']=$A_AAA_AAA_['type'];
                $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
                $A_AA__AAA_=$Yb1tIGA;
                $Yb1U=empty($A_AA__AAA_);
                if(!($Yb1U))goto L48912;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[673]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[673]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[673]=$Yb1tIGA;
                    goto L46139;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[673]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[673]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[673]=$Yb1tIGA;
                L46139:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=673;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Texj8";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____5";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A_AAA_AAA_);
                $A_AAA_AAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AAA_AAA_;
                $A_AA__AAA_=$Yb1tIGA;
                if ($A_AAA_AAAA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA_AAAA;
                    $A_AA__AAA_['id']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Fenxiao::getTypeText($A_AA__AAA_['type']);
                    $A_AAAA____=$Yb1tIGA;
                    if (empty($A_AAAA____)) {
                        unset($Yb1tIGA);
                        $Yb1tIGA="佣金结算";
                        $A_AAAA____=$Yb1tIGA;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AA__AAA_['user_id'],$A_AA__AAA_['money'],$A_AA__AAA_['type'],$A_AAAA____,$A_AA__AAA_);
                    $A_AAAA___A=$Yb1tIGA;
                    self::setManagementAloneAssistantRewardCommission($A_AA_A_AAA['sup_uid'],$A_AAA_AA_A,$A_AAA_AAAA,$A_AA_A_A_A);
                }
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[673];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[673];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[673];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trxj8);
                if ($Yb1U) {
                    throw $Yb1Trxj8;
                }
                $Yb1U=isset($Yb1Texj8);
                if(!($Yb1U))goto L48912;
                $Yb1Texj8x=1;
                throw $Yb1Texj8;
            }
            L48912:
            $Yb11i=$Yb11i+1;
            goto L42927;
        }
        $Yb1GA=13*15;
        $Yb1GB=$Yb1GA+65;
        $Yb1GC=$Yb1OiRy390==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_AA___ as $A_AA_A_AA_=>&$A_AA_A_AAA){$Yb1Ec1[$A_AA_A_AA_]=&$A_AA_A_AAA;};
            $Yb1U=is_array($A_AA_AA___);
            if ($Yb1U) {
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1;
                $A_AA_AA___=&$Yb1tIGA;
            }
            $Yb11i=0;
            L49423:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L70181;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_A_AA_[$Yb11i];
            $A_AA_A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=&$Yb1Ec1[$A_AA_A_AA_];
            $A_AA_A_AAA=&$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($A_AA_A_AAA['id']);
            $A_AA_AA__A=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA[]=-1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AA_AA_A_=$Yb1tIGA;
            $Yb1GA=!empty($A_AA_AA__A);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_AA__A['ids'];
                $A_AA_AA_A_=$Yb1tIGA;
            }
            $Yb1GA=$A_AA___A_A['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AAA['id'];
                $A_AA_AA_A_[]=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A_AA_AA_A_;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>';
            $Yb1zAvPvPGB[]=$A_AA__AAAA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPvPGD=array();
            $Yb1zAvPvPGD[]='<';
            $Yb1zAvPvPGD[]=$A_AA_A____;
            $Yb1zAvPGE=array();
            $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$A_AA_A_AAA['id']);
            $A_AA_AA_AA=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A_AA_AA_A_;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$A_AA_A_AAA['id']);
            $A_AA_AAA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A_AA_AAA_A=$Yb1tIGA;
            $Yb1GA=$A_AA__A___==1;
            if ($Yb1GA) {
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$A_AA_AA_A_;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='>';
                $Yb1zAvPvPGB[]=$A_AA_A___A;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                $Yb1zAvPvPGD=array();
                $Yb1zAvPvPGD[]='<';
                $Yb1zAvPvPGD[]=$A_AA_A__A_;
                $Yb1zAvPGE=array();
                $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$A_AA_A_AAA['id']);
                $A_AA_AAA_A=$Yb1tIGA;
            }
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['sup_uid']=$A_AA_A_AAA['id'];
            $Yb1zAvPGA['status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
            $A_AA_AAAA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A_AA_AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A_AAA_____=$Yb1tIGA;
            $Yb1GA=!empty($A_AA_AAAA_);
            if ($Yb1GA) {
                unset($Yb1Ec2);
                $Yb1Ec2=array();
                foreach($A_AA_AAAA_ as $A_AAA____A=>&$A_AAA___A_){$Yb1Ec2[$A_AAA____A]=&$A_AAA___A_;};
                if (is_array($A_AA_AAAA_)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=&$Yb1Ec2;
                    $A_AA_AAAA_=&$Yb1tIGA;
                }
                $Yb12i=0;
                L53254:
                $Yb1GA=$Yb12i<count($Yb1Ec2);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec2);
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA____A[$Yb12i];
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=&$Yb1Ec2[$A_AAA____A];
                    $A_AAA___A_=&$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($A_AAA___A_['id']);
                    $A_AA_AA__A=$Yb1tIGA;
                    $Yb1zAGA=array();
                    $Yb1zAGA[]=-1;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A_AA_AA_A_=$Yb1tIGA;
                    $Yb1GA=!empty($A_AA_AA__A);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_AA_AA__A['ids'];
                        $A_AA_AA_A_=$Yb1tIGA;
                    }
                    $Yb1GA=$A_AA___A_A['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_AAA___A_['id'];
                        $A_AA_AA_A_[]=$Yb1tIGA;
                    }
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A_AA_AA_A_;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='>';
                    $Yb1zAvPvPGB[]=$A_AA__AAAA;
                    $Yb1zAvPGC=array();
                    $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                    $Yb1zAvPvPGD=array();
                    $Yb1zAvPvPGD[]='<';
                    $Yb1zAvPvPGD[]=$A_AA_A____;
                    $Yb1zAvPGE=array();
                    $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$A_AAA___A_['id']);
                    $A_AAA___AA=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A_AA_AA_A_;
                    $Yb1zAvPGB=array();
                    $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$A_AAA___A_['id']);
                    $A_AAA__A__=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A_AAA__A_A=$Yb1tIGA;
                    $Yb1GA=$A_AA__A___==1;
                    if ($Yb1GA) {
                        $Yb1zAvPvPGA=array();
                        $Yb1zAvPvPGA[]='in';
                        $Yb1zAvPvPGA[]=$A_AA_AA_A_;
                        $Yb1zAvPvPGB=array();
                        $Yb1zAvPvPGB[]='>';
                        $Yb1zAvPvPGB[]=$A_AA_A___A;
                        $Yb1zAvPGC=array();
                        $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                        $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                        $Yb1zAvPvPGD=array();
                        $Yb1zAvPvPGD[]='<';
                        $Yb1zAvPvPGD[]=$A_AA_A__A_;
                        $Yb1zAvPGE=array();
                        $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$A_AAA___A_['id']);
                        $A_AAA__A_A=$Yb1tIGA;
                    }
                    $Yb1GA=$A_AA_AAAAA+$A_AAA___AA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A_AA_AAAAA=$Yb1tIGA;
                    $Yb1nWGA=$A_AA_AAAAA;
                    $Yb1GA=$A_AAA_____+$A_AAA__A__;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A_AAA_____=$Yb1tIGA;
                    $Yb1nWGA=$A_AAA_____;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A_AAA__AA_=$Yb1tIGA;
                    unset($Yb1Ec3);
                    $Yb1Ec3=array();
                    foreach($A_AA___AA_ as $A_AAA__AAA=>$A_AAA_A___){$Yb1Ec3[$A_AAA__AAA]=$A_AAA_A___;};
                    $Yb13i=0;
                    L56961:
                    $Yb1GA=$Yb13i<count($Yb1Ec3);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=array_keys($Yb1Ec3);
                        $A_AAA__AAA=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_AAA__AAA[$Yb13i];
                        $A_AAA__AAA=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1Ec3[$A_AAA__AAA];
                        $A_AAA_A___=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_AAA_A___['achievement'],2);
                        $A_AAA_A__A=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_AAA_A___['total_achievement'],2);
                        $A_AAA_A_A_=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_AAA_A___['year_achievement'],2);
                        $A_AAA_A_AA=$Yb1tIGA;
                        $Yb1GA=$A_AA__A___==1;
                        if ($Yb1GA) {
                            $Yb1GA=$A_AAA_A_AA>0;
                            $Yb1GC=(bool)$Yb1GA;
                            if ($Yb1GC) {
                                $Yb1GB=$A_AAA__A_A>=$A_AAA_A_AA;
                                $Yb1GC=(bool)$Yb1GB;
                            }
                            if(!($Yb1GC))goto L59745;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A_AAA_A___['reward'],2);
                            $A_AAA__AA_=$Yb1tIGA;
                            goto L59745;
                        }
                        $Yb1GA=$A_AAA___AA>=$A_AAA_A__A;
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=$A_AAA__A__>=$A_AAA_A_A_;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        if ($Yb1GC) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A_AAA_A___['reward'],2);
                            $A_AAA__AA_=$Yb1tIGA;
                        }
                        L59745:
                        $Yb13i=$Yb13i+1;
                        goto L56961;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA__AA_;
                    $A_AAA___A_['reward']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA___AA;
                    $A_AAA___A_['achievement']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA__A__;
                    $A_AAA___A_['achievement_total']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA__A_A;
                    $A_AAA___A_['achievement_year']=$Yb1tIGA;
                    $Yb12i=$Yb12i+1;
                    goto L53254;
                }
                unset($A_AAA___A_);
            }
            unset($Yb1tIGA);
            $Yb1tIGA=round($A_AA_AA_AA,2);
            $A_AA_AA_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($A_AA_AAA__,2);
            $A_AA_AAA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($A_AA_AAA_A,2);
            $A_AA_AAA_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_AA_AA;
            $A_AA_A_AAA['achievement_money']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_AAA__;
            $A_AA_A_AAA['achievement_money_total']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_AAA_A;
            $A_AA_A_AAA['achievement_money_year']=$Yb1tIGA;
            $Yb1GA=$A_AA_AA_AA>0;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $A_AAA_AA__=$Yb1tIGA;
                unset($Yb1Ec4);
                $Yb1Ec4=array();
                foreach($A_AA___AA_ as $A_AAA____A=>$A_AAA___A_){$Yb1Ec4[$A_AAA____A]=$A_AAA___A_;};
                $Yb14i=0;
                L61186:
                $Yb1GA=$Yb14i<count($Yb1Ec4);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec4);
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA____A[$Yb14i];
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec4[$A_AAA____A];
                    $A_AAA___A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A_AAA___A_['achievement'],2);
                    $A_AAA_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A_AAA___A_['total_achievement'],2);
                    $A_AAA_A_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A_AAA___A_['year_achievement'],2);
                    $A_AAA_A_AA=$Yb1tIGA;
                    $Yb1GA=$A_AA__A___==1;
                    if ($Yb1GA) {
                        $Yb1GA=$A_AA_AAA_A>=$A_AAA_A_AA;
                        if(!($Yb1GA))goto L63230;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_AAA___A_['reward'],2);
                        $A_AAA_AA__=$Yb1tIGA;
                        goto L63230;
                    }
                    $Yb1GA=$A_AA_AA_AA>=$A_AAA_A__A;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$A_AA_AAA__>=$A_AAA_A_A_;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if ($Yb1GC) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_AAA___A_['reward'],2);
                        $A_AAA_AA__=$Yb1tIGA;
                    }
                    L63230:
                    $Yb14i=$Yb14i+1;
                    goto L61186;
                }
                $Yb1GA=$A_AAA_AA__<=0;
                if(!($Yb1GA))goto L63473;
                goto L70123;
                L63473:
                $Yb1GA=$A_AAA_AA__/100;
                $Yb1GB=$Yb1GA*$A_AA_AA_AA;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $A_AAA_AA_A=$Yb1tIGA;
                $Yb1GA=!empty($A_AA_AAAA_);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$A_AA_AAAAA>0;
                    $Yb1GC=(bool)$Yb1GB;
                }
                if ($Yb1GC) {
                    unset($Yb1Ec5);
                    $Yb1Ec5=array();
                    foreach($A_AA_AAAA_ as $A_AAA____A=>$A_AAA___A_){$Yb1Ec5[$A_AAA____A]=$A_AAA___A_;};
                    $Yb15i=0;
                    L64212:
                    $Yb1GA=$Yb15i<count($Yb1Ec5);
                    if(!($Yb1GA))goto L65236;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec5);
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA____A[$Yb15i];
                    $A_AAA____A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec5[$A_AAA____A];
                    $A_AAA___A_=$Yb1tIGA;
                    $Yb1GA=$A_AAA___A_['achievement']>0;
                    if ($Yb1GA) {
                        $Yb1GA=$A_AAA___A_['reward']/100;
                        $Yb1GB=$A_AAA___A_['achievement']*$Yb1GA;
                        $Yb1GA=$A_AAA_AA_A-$Yb1GB;
                        unset($Yb1tIGB);
                        $Yb1tIGB=$Yb1GA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGB;
                        $A_AAA_AA_A=$Yb1tIGA;
                        $Yb1nWGC=$A_AAA_AA_A;
                    }
                    $Yb15i=$Yb15i+1;
                    goto L64212;
                }
                L65236:
                unset($Yb1tIGA);
                $Yb1tIGA=round($A_AAA_AA_A,2);
                $A_AAA_AA_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AAA_AA_A;
                $A_AA_A_AAA['money']=$Yb1tIGA;
                $Yb1GA=$A_AAA_AA_A>0;
                if(!($Yb1GA))goto L70123;
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A_AA_A_AAA['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=0;
                $Yb1zAGA["money"]=$A_AAA_AA_A;
                $Yb1zAGA["type"]=15;
                $Yb1zAGA["level"]=0;
                $Yb1zAGA["status"]=1;
                $Yb1zAGA["is_daozhang"]=1;
                $Yb1zAGA["dztime"]=time();
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_AAA_AAA_=$Yb1tIGA;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='>';
                $Yb1zAvPvPGA[]=$A_AA_A____;
                $Yb1zAvPGB=array();
                $Yb1zAvPGB['uniacid']=$A_AAA_AAA_['uniacid'];
                $Yb1zAvPGB["user_id"]=$A_AAA_AAA_['user_id'];
                $Yb1zAvPGB['type']=$A_AAA_AAA_['type'];
                $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
                $A_AA__AAA_=$Yb1tIGA;
                $Yb1U=empty($A_AA__AAA_);
                if(!($Yb1U))goto L70123;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[490]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[490]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[490]=$Yb1tIGA;
                    goto L67338;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[490]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[490]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[490]=$Yb1tIGA;
                L67338:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=490;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Texez";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____4";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A_AAA_AAA_);
                $A_AAA_AAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AAA_AAA_;
                $A_AA__AAA_=$Yb1tIGA;
                if ($A_AAA_AAAA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AAA_AAAA;
                    $A_AA__AAA_['id']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Fenxiao::getTypeText($A_AA__AAA_['type']);
                    $A_AAAA____=$Yb1tIGA;
                    if (empty($A_AAAA____)) {
                        unset($Yb1tIGA);
                        $Yb1tIGA="佣金结算";
                        $A_AAAA____=$Yb1tIGA;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AA__AAA_['user_id'],$A_AA__AAA_['money'],$A_AA__AAA_['type'],$A_AAAA____,$A_AA__AAA_);
                    $A_AAAA___A=$Yb1tIGA;
                    self::setManagementAloneAssistantRewardCommission($A_AA_A_AAA['sup_uid'],$A_AAA_AA_A,$A_AAA_AAAA,$A_AA_A_A_A);
                }
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[490];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[490];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[490];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trxez);
                if ($Yb1U) {
                    throw $Yb1Trxez;
                }
                $Yb1U=isset($Yb1Texez);
                if(!($Yb1U))goto L70123;
                $Yb1Texezx=1;
                throw $Yb1Texez;
            }
            L70123:
            $Yb11i=$Yb11i+1;
            goto L49423;
        }
        L70181:
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$A_AA__AA_A;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=15;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $A_AA__AAA_=$Yb1tIGA;
        $Yb1U=empty($A_AA__AAA_);
        if ($Yb1U) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=0;
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=0;
            $Yb1zAGA["money"]=0;
            $Yb1zAGA["type"]=15;
            $Yb1zAGA["level"]=0;
            $Yb1zAGA["status"]=1;
            $Yb1zAGA["is_daozhang"]=1;
            $Yb1zAGA["dztime"]=time();
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AAA_AAA_=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_AAA_AAA_);
        }
        return;
}public static function getMonthManagementCommission($AA__A__A__)
{
        $__xend_args=array($AA__A__A__)+func_get_args();
        $AA__A__A__=$__xend_args[0];
        $Yb1BuEt67=array();
        $Yb1BuEt67[]=6;
        $Yb1BuEt67[]=7;
        $Yb1BuEt67[]=15;
        $Yb1BuEt67[]=17;
        $Yb1BuEt67[]=10;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AAAAA_A_=$Yb1tIGA;
        $Yb1GA=$A_AAAAA_A_['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$A_AAAAA_A_['management_type']!=2;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if (!$Yb1GE) {
            $Yb1GD=$A_AAAAA_A_['show_month_commission']!=1;
            $Yb1GE=(bool)$Yb1GD;
        }
        if ($Yb1GE) {
            return 0;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AAAAA_A_['management_reward'];
        $A_AAAAA_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AAAAA_A_['year_month_jisuan'];
        $A_AAAAAA__=$Yb1tIGA;
        $Yb1U=empty($A_AAAAA_AA);
        if ($Yb1U) {
            return 0;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Fenxiao::getSet();
        $A_AAAAAA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $A_AAAAAAA_=$Yb1tIGA;
        $Yb1vPGA=date("Y-m-01 00:00:00",$A_AAAAAAA_) . " +1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $A_AAAAAAAA=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels();
        $AA________=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_______A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA________ as $AA______A_=>$AA______AA){$Yb1Ec1[$AA______A_]=$AA______AA;};
        $Yb11i=0;
        L73359:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA______A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA______A_[$Yb11i];
            $AA______A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA______A_];
            $AA______AA=$Yb1tIGA;
            $Yb1GA=$AA______AA['is_management']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=intval($AA______AA['id']);
                $AA_______A[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L73359;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime("-1 year");
        $AA_____A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=time();
        $AA_____A_A=$Yb1tIGA;
        $Yb1OiRy530=4918;
        $Yb1GA=$A_AAAAA_A_['management_jisuan']==2;
        if ($Yb1GA) {
            $Yb1OiRy530=$Yb1BuEt67[3]*$Yb1BuEt67[2];
            goto L74930;
        }
        $Yb1OiRy530=$Yb1BuEt67[2]*$Yb1BuEt67[0];
        L74930:
        $Yb1GA=18*2;
        $Yb1GB=$Yb1GA+54;
        $Yb1GC=$Yb1OiRy530==$Yb1GB;
        if ($Yb1GC) {
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA_______A;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['uniacid']=UNIACID;
            $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
            $Yb1zAvPGB['status']=1;
            $Yb1zAvPGB['is_distributor']=1;
            $Yb1zAvPGB['distributor_status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
            $AA___AA_AA=$Yb1tIGA;
            $Yb1U=empty($AA___AA_AA);
            if ($Yb1U) {
                return 0;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___AAA__=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA___AA_AA as $AA______A_=>$AA______AA){$Yb1Ec1[$AA______A_]=$AA______AA;};
            $Yb11i=0;
            L75885:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA______A_[$Yb11i];
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA______A_];
                $AA______AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA______AA['id'];
                $AA___AAA__[]=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L75885;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___AAA_A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA___AA_AA as $AA______A_=>$AA______AA){$Yb1Ec1[$AA______A_]=$AA______AA;};
            $Yb11i=0;
            L76619:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA______A_[$Yb11i];
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA______A_];
                $AA______AA=$Yb1tIGA;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AA___AAA__;
                $Yb1vPvPvPGA="%-" . $AA______AA['id'];
                $Yb1vPvPvPGB=$Yb1vPvPvPGA . "-%";
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='like';
                $Yb1zAvPvPGB[]=$Yb1vPvPvPGB;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['uniacid']=UNIACID;
                $Yb1zAvPGC['id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['sup_path']=$Yb1zAvPvPGB;
                $Yb1zAvPGC['status']=1;
                unset($Yb1tIGC);
                $Yb1tIGC=Db::name("bbfx_user")->where($Yb1zAvPGC)->count();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $AA___AAAA_=$Yb1tIGA;
                if ($AA___AAAA_==0) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA______AA;
                    $AA___AAA_A[]=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L76619;
            }
            $Yb1U=empty($AA___AAA_A);
            if ($Yb1U) {
                return 0;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___AAAAA=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA___AAA_A as $AA______A_=>$AA______AA){$Yb1Ec1[$AA______A_]=$AA______AA;};
            $Yb11i=0;
            L78240:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA______A_[$Yb11i];
                $AA______A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA______A_];
                $AA______AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=self::getManagementCommissionItemData($AA______AA,$A_AAAAAAA_,$A_AAAAAAAA,$AA_______A);
                $AA__A_____=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=array_merge($AA___AAAAA,$AA__A_____);
                $AA___AAAAA=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L78240;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoLevel::getLevels(1);
            $AA__A____A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA___AA__A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA___AA_AA as $AA______A_=>$AA______AA){$Yb1Ec1[$AA______A_]=$AA______AA;};
            $Yb11i=0;
            L79219:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L94924;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA______A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA______A_[$Yb11i];
            $AA______A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA______A_];
            $AA______AA=$Yb1tIGA;
            $Yb1vPGA='u' . $AA______AA['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$AA___AAAAA[$Yb1vPGA];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA__A_____=$Yb1tIGA;
            $Yb1GA=(float)$AA__A_____['reward_money'];
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA__A___A_=$Yb1tIGA;
            $Yb1GA=(float)$AA__A_____['reward'];
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA___AA_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=self::getManagementCommissionItemMoney($AA______AA,$AA__A___A_,$AA___AA_A_,$AA___AAAAA);
            $AA__A___AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A___AA;
            $AA__A_____['money']=$Yb1tIGA;
            $Yb1vPGA='u' . $AA______AA['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$AA__A_____;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA___AAAAA[$Yb1vPGA]=$Yb1tIGA;
            $Yb1GA=$AA__A__A__==$AA______AA['id'];
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A___AA;
                $AA___AA__A=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L79219;
        }
        $Yb1GA=2*4;
        $Yb1GB=$Yb1GA+247;
        $Yb1GC=$Yb1OiRy530==$Yb1GB;
        if ($Yb1GC) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['sup_uid']=$AA__A__A__;
            $Yb1zAvPGA['status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
            $AA_____AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($AA__A__A__);
            $AA_____AAA=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA____A___=$Yb1tIGA;
            $Yb1GA=!empty($AA_____AAA);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_____AAA['ids'];
                $AA____A___=$Yb1tIGA;
            }
            $Yb1GA=$A_AAAAAA_A['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A__A__;
                $AA____A___[]=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA____A___;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>';
            $Yb1zAvPvPGB[]=$A_AAAAAAA_;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPvPGD=array();
            $Yb1zAvPvPGD[]='<';
            $Yb1zAvPvPGD[]=$A_AAAAAAAA;
            $Yb1zAvPGE=array();
            $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA__A__A__);
            $AA____A__A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA____A___;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$AA__A__A__);
            $AA____A_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA____A_AA=$Yb1tIGA;
            $Yb1GA=$A_AAAAAA__==1;
            if ($Yb1GA) {
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AA____A___;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='>';
                $Yb1zAvPvPGB[]=$AA_____A__;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                $Yb1zAvPvPGD=array();
                $Yb1zAvPvPGD[]='<';
                $Yb1zAvPvPGD[]=$AA_____A_A;
                $Yb1zAvPGE=array();
                $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA__A__A__);
                $AA____A_AA=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA____AA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA____AA_A=$Yb1tIGA;
            $Yb1GA=!empty($AA_____AA_);
            if ($Yb1GA) {
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA_____AA_ as $AA____AAA_=>&$AA____AAAA){$Yb1Ec1[$AA____AAA_]=&$AA____AAAA;};
                if (is_array($AA_____AA_)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=&$Yb1Ec1;
                    $AA_____AA_=&$Yb1tIGA;
                }
                $Yb11i=0;
                L83997:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec1);
                    $AA____AAA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA____AAA_[$Yb11i];
                    $AA____AAA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=&$Yb1Ec1[$AA____AAA_];
                    $AA____AAAA=&$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($AA____AAAA['id']);
                    $AA_____AAA=$Yb1tIGA;
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AA____A___=$Yb1tIGA;
                    $Yb1GA=!empty($AA_____AAA);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_____AAA['ids'];
                        $AA____A___=$Yb1tIGA;
                    }
                    $Yb1GA=$A_AAAAAA_A['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA____AAAA['id'];
                        $AA____A___[]=$Yb1tIGA;
                    }
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$AA____A___;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='>';
                    $Yb1zAvPvPGB[]=$A_AAAAAAA_;
                    $Yb1zAvPGC=array();
                    $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                    $Yb1zAvPvPGD=array();
                    $Yb1zAvPvPGD[]='<';
                    $Yb1zAvPvPGD[]=$A_AAAAAAAA;
                    $Yb1zAvPGE=array();
                    $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA____AAAA['id']);
                    $AA___A____=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$AA____A___;
                    $Yb1zAvPGB=array();
                    $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$AA____AAAA['id']);
                    $AA___A___A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $AA___A__A_=$Yb1tIGA;
                    $Yb1GA=$A_AAAAAA__==1;
                    if ($Yb1GA) {
                        $Yb1zAvPvPGA=array();
                        $Yb1zAvPvPGA[]='in';
                        $Yb1zAvPvPGA[]=$AA____A___;
                        $Yb1zAvPvPGB=array();
                        $Yb1zAvPvPGB[]='>';
                        $Yb1zAvPvPGB[]=$AA_____A__;
                        $Yb1zAvPGC=array();
                        $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                        $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                        $Yb1zAvPvPGD=array();
                        $Yb1zAvPvPGD[]='<';
                        $Yb1zAvPvPGD[]=$AA_____A_A;
                        $Yb1zAvPGE=array();
                        $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA____AAAA['id']);
                        $AA___A__A_=$Yb1tIGA;
                    }
                    $Yb1GA=$AA____AA__+$AA___A____;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA____AA__=$Yb1tIGA;
                    $Yb1nWGA=$AA____AA__;
                    $Yb1GA=$AA____AA_A+$AA___A___A;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA____AA_A=$Yb1tIGA;
                    $Yb1nWGA=$AA____AA_A;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $AA___A__AA=$Yb1tIGA;
                    unset($Yb1Ec2);
                    $Yb1Ec2=array();
                    foreach($A_AAAAA_AA as $AA___A_A__=>$AA___A_A_A){$Yb1Ec2[$AA___A_A__]=$AA___A_A_A;};
                    $Yb12i=0;
                    L87396:
                    $Yb1GA=$Yb12i<count($Yb1Ec2);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=array_keys($Yb1Ec2);
                        $AA___A_A__=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA___A_A__[$Yb12i];
                        $AA___A_A__=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1Ec2[$AA___A_A__];
                        $AA___A_A_A=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AA___A_A_A['achievement'],2);
                        $AA___A_AA_=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AA___A_A_A['total_achievement'],2);
                        $AA___A_AAA=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AA___A_A_A['year_achievement'],2);
                        $AA___AA___=$Yb1tIGA;
                        $Yb1GA=$A_AAAAAA__==1;
                        if ($Yb1GA) {
                            $Yb1GA=$AA___AA___>0;
                            $Yb1GC=(bool)$Yb1GA;
                            if ($Yb1GC) {
                                $Yb1GB=$AA___A__A_>=$AA___A_AA_;
                                $Yb1GC=(bool)$Yb1GB;
                            }
                            if(!($Yb1GC))goto L90056;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($AA___A_A_A['reward'],2);
                            $AA___A__AA=$Yb1tIGA;
                            goto L90056;
                        }
                        $Yb1GA=$AA___A_AA_>0;
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=$AA___A____>=$AA___A_AA_;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        $Yb1GE=(bool)$Yb1GC;
                        if ($Yb1GE) {
                            $Yb1GD=$AA___A___A>=$AA___A_AAA;
                            $Yb1GE=(bool)$Yb1GD;
                        }
                        if ($Yb1GE) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($AA___A_A_A['reward'],2);
                            $AA___A__AA=$Yb1tIGA;
                        }
                        L90056:
                        $Yb12i=$Yb12i+1;
                        goto L87396;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA___A__AA;
                    $AA____AAAA['reward']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA___A____;
                    $AA____AAAA['achievement']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA___A____;
                    $AA____AAAA['achievement_total']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA___A__A_;
                    $AA____AAAA['achievement_money1_year']=$Yb1tIGA;
                    $Yb11i=$Yb11i+1;
                    goto L83997;
                }
                unset($AA____AAAA);
            }
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA____A__A,2);
            $AA____A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA____A_A_,2);
            $AA____A_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA____A_AA,2);
            $AA____A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA___AA__A=$Yb1tIGA;
            $Yb1GA=$AA____A__A>0;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AA___AA_A_=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($A_AAAAA_AA as $AA____AAA_=>$AA____AAAA){$Yb1Ec1[$AA____AAA_]=$AA____AAAA;};
                $Yb11i=0;
                L91196:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec1);
                    $AA____AAA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA____AAA_[$Yb11i];
                    $AA____AAA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec1[$AA____AAA_];
                    $AA____AAAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($AA____AAAA['achievement'],2);
                    $AA___A_AA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($AA____AAAA['total_achievement'],2);
                    $AA___A_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($AA____AAAA['year_achievement'],2);
                    $AA___AA___=$Yb1tIGA;
                    $Yb1GA=$A_AAAAAA__==1;
                    if ($Yb1GA) {
                        $Yb1GA=$AA___AA___>0;
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=$AA____A_AA>=$AA___AA___;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        if(!($Yb1GC))goto L93116;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AA____AAAA['reward'],2);
                        $AA___AA_A_=$Yb1tIGA;
                        goto L93116;
                    }
                    $Yb1GA=$AA____A__A>=$AA___A_AA_;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$AA____A_A_>=$AA___A_AAA;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if ($Yb1GC) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AA____AAAA['reward'],2);
                        $AA___AA_A_=$Yb1tIGA;
                    }
                    L93116:
                    $Yb11i=$Yb11i+1;
                    goto L91196;
                }
                $Yb1GA=$AA___AA_A_/100;
                $Yb1GB=$Yb1GA*$AA____A__A;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $AA___AA__A=$Yb1tIGA;
                $Yb1GA=!empty($AA_____AA_);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$AA____AA__>0;
                    $Yb1GC=(bool)$Yb1GB;
                }
                if(!($Yb1GC))goto L94649;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA_____AA_ as $AA____AAA_=>$AA____AAAA){$Yb1Ec1[$AA____AAA_]=$AA____AAAA;};
                $Yb11i=0;
                L93757:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L94649;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA____AAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA____AAA_[$Yb11i];
                $AA____AAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA____AAA_];
                $AA____AAAA=$Yb1tIGA;
                $Yb1GA=$AA____AAAA['achievement']>0;
                if ($Yb1GA) {
                    $Yb1GA=$AA____AAAA['reward']/100;
                    $Yb1GB=$AA____AAAA['achievement']*$Yb1GA;
                    $Yb1GA=$AA___AA__A-$Yb1GB;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA___AA__A=$Yb1tIGA;
                    $Yb1nWGC=$AA___AA__A;
                }
                $Yb11i=$Yb11i+1;
                goto L93757;
            }
            L94649:
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA___AA__A,2);
            $AA___AA__A=$Yb1tIGA;
            $Yb1GA=$AA___AA__A<0;
            if(!($Yb1GA))goto L94924;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA___AA__A=$Yb1tIGA;
        }
        L94924:
        return $AA___AA__A;
}public static function getManagementCommissionItemMoney($AA__A_A_A_,$AA__A_A_AA,$AA__A_AA__,$AA__A_AA_A,$AA__A_AAA_=true)
{
        $__xend_args=array($AA__A_A_A_,$AA__A_A_AA,$AA__A_AA__,$AA__A_AA_A,$AA__A_AAA_)+func_get_args();
        $AA__A_A_A_=$__xend_args[0];
        $AA__A_A_AA=$__xend_args[1];
        $AA__A_AA__=$__xend_args[2];
        $AA__A_AA_A=$__xend_args[3];
        $AA__A_AAA_=$__xend_args[4];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA__A__A_A=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$AA__A_A_A_['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
        $AA__A__AA_=$Yb1tIGA;
        if (empty($AA__A__AA_)) {
            return $AA__A_A_AA;
        }
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA__A__AA_ as $AA__A__AAA=>$AA__A_A___){$Yb1Ec1[$AA__A__AAA]=$AA__A_A___;};
        $Yb11i=0;
        L96068:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA__A__AAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A__AAA[$Yb11i];
            $AA__A__AAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA__A__AAA];
            $AA__A_A___=$Yb1tIGA;
            $Yb1vPGA='u' . $AA__A_A___['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$AA__A_AA_A[$Yb1vPGA];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA__A_A__A=$Yb1tIGA;
            $Yb1GA=!empty($AA__A_A__A);
            if ($Yb1GA) {
                $Yb1GA=$AA__A_A__A['reward']==$AA__A_AA__;
                if ($Yb1GA) {
                    if(!($AA__A_AAA_))goto L98158;
                    $Yb1GA=$AA__A_A_AA-$AA__A_A__A['reward_money'];
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA__A_A_AA=$Yb1tIGA;
                    $Yb1nWGA=$AA__A_A_AA;
                    goto L98158;
                }
                $Yb1GA=$AA__A_A_AA-$AA__A_A__A['reward_money'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__A_A_AA=$Yb1tIGA;
                $Yb1nWGA=$AA__A_A_AA;
                L98158:
                unset($Yb1tIGA);
                $Yb1tIGA=self::getManagementCommissionItemMoney($AA__A_A___,$AA__A_A_AA,$AA__A_A__A['reward'],$AA__A_AA_A,false);
                $AA__A_A_AA=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L96068;
        }
        return $AA__A_A_AA;
}public static function getManagementCommissionItemData($AA_A__A_A_,$AA_A__A_AA,$AA_A__AA__,$AA_A__AA_A,$AA_A__AAA_=[])
{
        $__xend_args=array($AA_A__A_A_,$AA_A__A_AA,$AA_A__AA__,$AA_A__AA_A,$AA_A__AAA_)+func_get_args();
        $AA_A__A_A_=$__xend_args[0];
        $AA_A__A_AA=$__xend_args[1];
        $AA_A__AA__=$__xend_args[2];
        $AA_A__AA_A=$__xend_args[3];
        $AA_A__AAA_=$__xend_args[4];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA__A_AAAA=$Yb1tIGA;
        $Yb1GA=$AA__A_AAAA['status']!=1;
        if ($Yb1GA) {
            return $AA_A__AAA_;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Fenxiao::getSet();
        $AA__AA____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA__A_AAAA['management_reward'];
        $AA__AA___A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA__A_AAAA['management_remove_daqu'];
        $AA__AA__A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA__A_AAAA['year_month_jisuan'];
        $AA__AA__AA=$Yb1tIGA;
        $Yb1U=empty($AA__AA___A);
        if ($Yb1U) {
            return $AA_A__AAA_;
        }
        $Yb1GA=!is_array($AA_A__A_A_);
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['id']=$AA_A__A_A_;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->find();
            $AA_A__A_A_=$Yb1tIGA;
        }
        $Yb1U=empty($AA_A__A_A_);
        if ($Yb1U) {
            return $AA_A__AAA_;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime("-1 year");
        $AA__AA_A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=time();
        $AA__AA_A_A=$Yb1tIGA;
        $Yb1GB=(bool)in_array($AA_A__A_A_['level'],$AA_A__AA_A);
        if ($Yb1GB) {
            $Yb1GA=$AA_A__A_A_['is_distributor']==1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if ($Yb1GD) {
            $Yb1GC=$AA_A__A_A_['distributor_status']==1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($AA_A__A_A_['id']);
            $AA__AA_AA_=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__AA_AAA=$Yb1tIGA;
            $Yb1GA=!empty($AA__AA_AA_);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__AA_AA_['ids'];
                $AA__AA_AAA=$Yb1tIGA;
            }
            $Yb1GA=$AA__AA____['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_A__A_A_['id'];
                $AA__AA_AAA[]=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA__AA_AAA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>';
            $Yb1zAvPvPGB[]=$AA_A__A_AA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPvPGD=array();
            $Yb1zAvPvPGD[]='<';
            $Yb1zAvPvPGD[]=$AA_A__AA__;
            $Yb1zAvPGE=array();
            $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA_A__A_A_['id']);
            $AA__AAA___=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA__AA_AAA;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$AA_A__A_A_['id']);
            $AA__AAA__A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA__AA_AAA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>';
            $Yb1zAvPvPGB[]=$AA__AA_A__;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPvPGD=array();
            $Yb1zAvPvPGD[]='<';
            $Yb1zAvPvPGD[]=$AA__AA_A_A;
            $Yb1zAvPGE=array();
            $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA_A__A_A_['id']);
            $AA__AAA_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA__AAA_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA__AAAA__=$Yb1tIGA;
            $Yb1GA=$AA__AAA___>0;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$AA__AA__A_==1;
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['sup_uid']=$AA_A__A_A_['id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
                $AA__AAAA_A=$Yb1tIGA;
                $Yb1GA=!empty($AA__AAAA_A);
                if(!($Yb1GA))goto L107214;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__AAAA_A as $AA__AAAAA_=>$AA__AAAAAA){$Yb1Ec1[$AA__AAAAA_]=$AA__AAAAAA;};
                $Yb11i=0;
                L104319:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L107214;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__AAAAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__AAAAA_[$Yb11i];
                $AA__AAAAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__AAAAA_];
                $AA__AAAAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($AA__AAAAAA['id']);
                $AA__AA_AA_=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]=-1;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA_A______=$Yb1tIGA;
                $Yb1GA=!empty($AA__AA_AA_);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__AA_AA_['ids'];
                    $AA_A______=$Yb1tIGA;
                }
                $Yb1GA=$AA__AA____['selfbuy_achievement']==1;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__AAAAAA['id'];
                    $AA_A______[]=$Yb1tIGA;
                }
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AA_A______;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='>';
                $Yb1zAvPvPGB[]=$AA_A__A_AA;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                $Yb1zAvPvPGD=array();
                $Yb1zAvPvPGD[]='<';
                $Yb1zAvPvPGD[]=$AA_A__AA__;
                $Yb1zAvPGE=array();
                $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA__AAAAAA['id']);
                $AA_A_____A=$Yb1tIGA;
                $Yb1GA=$AA_A_____A>$AA__AAA_AA;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA_A_____A;
                    $AA__AAA_AA=$Yb1tIGA;
                }
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AA_A______;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='>';
                $Yb1zAvPvPGB[]=$AA__AA_A__;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                $Yb1zAvPvPGD=array();
                $Yb1zAvPvPGD[]='<';
                $Yb1zAvPvPGD[]=$AA__AA_A_A;
                $Yb1zAvPGE=array();
                $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$AA__AAAAAA['id']);
                $AA_A____A_=$Yb1tIGA;
                $Yb1GA=$AA_A____A_>$AA__AAAA__;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA_A____A_;
                    $AA__AAAA__=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L104319;
            }
            L107214:
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA_A____AA=$Yb1tIGA;
            $Yb1GA=$AA__AAA___-$AA__AAA_AA;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_A___A__=$Yb1tIGA;
            $Yb1GA=$AA__AAA_A_-$AA__AAAA__;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_A___A_A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA__AA___A as $AA__AAAAA_=>$AA__AAAAAA){$Yb1Ec1[$AA__AAAAA_]=$AA__AAAAAA;};
            $Yb11i=0;
            L107735:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__AAAAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__AAAAA_[$Yb11i];
                $AA__AAAAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__AAAAA_];
                $AA__AAAAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__AAAAAA['achievement']);
                $AA_A___AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__AAAAAA['total_achievement']);
                $AA_A___AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__AAAAAA['year_achievement']);
                $AA_A__A___=$Yb1tIGA;
                $Yb1GA=$AA__AA__AA==1;
                if ($Yb1GA) {
                    $Yb1GA=$AA_A__A___>0;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$AA_A___A_A>=$AA_A__A___;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if(!($Yb1GC))goto L109896;
                    unset($Yb1tIGA);
                    $Yb1tIGA=floatval($AA__AAAAAA['reward']);
                    $AA_A____AA=$Yb1tIGA;
                    goto L109896;
                }
                $Yb1GA=$AA_A___AA_>0;
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$AA_A___A__>=$AA_A___AA_;
                    $Yb1GC=(bool)$Yb1GB;
                }
                $Yb1GE=(bool)$Yb1GC;
                if ($Yb1GE) {
                    $Yb1GD=$AA__AAA__A>=$AA_A___AAA;
                    $Yb1GE=(bool)$Yb1GD;
                }
                if ($Yb1GE) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=floatval($AA__AAAAAA['reward']);
                    $AA_A____AA=$Yb1tIGA;
                }
                L109896:
                $Yb11i=$Yb11i+1;
                goto L107735;
            }
            $Yb1GA=$AA_A____AA>0;
            if(!($Yb1GA))goto L110568;
            $Yb1GA=$AA_A____AA/100;
            $Yb1GB=$Yb1GA*$AA_A___A__;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA_A__A__A=$Yb1tIGA;
            $Yb1vPGA='u' . $AA_A__A_A_['id'];
            $Yb1zAGA=array();
            $Yb1zAGA['reward']=$AA_A____AA;
            $Yb1zAGA['reward_money']=$AA_A__A__A;
            $Yb1zAGA['management_achievement']=$AA_A___A__;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1zAGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_A__AAA_[$Yb1vPGA]=$Yb1tIGA;
        }
        L110568:
        $Yb1GA=!empty($AA_A__A_A_['sup_uid']);
        if ($Yb1GA) {
            $Yb1GiWg=self::getManagementCommissionItemData($AA_A__A_A_['sup_uid'],$AA_A__A_AA,$AA_A__AA__,$AA_A__AA_A,$AA_A__AAA_);
            return $Yb1GiWg;
        }
        return $AA_A__AAA_;
}
}
