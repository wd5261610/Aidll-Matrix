<?php
// decompiled from Laddermanage.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Laddermanage extends Model{
public static $goods_ids=[];public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $AAAA_AAAA_=$Yb1tIGA;
        if (empty($AAAA_AAAA_)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAAA_AAAA_=$Yb1tIGA;
        }
        if (!in_array('laddermanage',(array)$AAAA_AAAA_['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAAA_AAAA_['fenxiao']['selfbuy_achievement'];
        $AAAA_AAAA_['laddermanage']['selfbuy_achievement']=$Yb1tIGA;
        return ($AAAA_AAAA_['laddermanage'] ?? null);
}public static function getGoodsIds()
{
        $__xend_args=array()+func_get_args();
        $Yb1GA=!empty(self::$goods_ids);
        if ($Yb1GA) {
            $Yb1GiWg=self::$goods_ids;
            return $Yb1GiWg;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_goods")->where($Yb1zAvPGA)->field("id,plugin")->select();
        $AAAA_AAAAA=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $goods_ids=$Yb1tIGA;
        $Yb1GA=!empty($AAAA_AAAAA);
        if ($Yb1GA) {
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AAAA_AAAAA as $AAAAA_____=>$AAAAA____A){$Yb1Ec1[$AAAAA_____]=$AAAAA____A;};
            $Yb11i=0;
            L2310:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L3640;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAAAA_____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAA_____[$Yb11i];
            $AAAAA_____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAAAA_____];
            $AAAAA____A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=iunserializer($AAAAA____A['plugin']);
            $AAAAA___A_=$Yb1tIGA;
            $Yb1GD=(bool)empty($AAAAA___A_['laddermanage']);
            if (!$Yb1GD) {
                $Yb1GA=!empty($AAAAA___A_['laddermanage']);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$AAAAA___A_['laddermanage']['status']==1;
                    $Yb1GC=(bool)$Yb1GB;
                }
                $Yb1GD=(bool)$Yb1GC;
            }
            if ($Yb1GD) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AAAAA____A['id'];
                $goods_ids[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L2310;
        }
        L3640:
        unset($Yb1tIGA);
        $Yb1tIGA=$goods_ids;
        self::$goods_ids=$Yb1tIGA;
        return $goods_ids;
}public static function setManagementAloneAssistantRewardCommission($AAAAA_AAA_,$AAAAA_AAAA,$AAAAAA____,$AAAAAA___A=[])
{
        $__xend_args=array($AAAAA_AAA_,$AAAAA_AAAA,$AAAAAA____,$AAAAAA___A)+func_get_args();
        $AAAAA_AAA_=$__xend_args[0];
        $AAAAA_AAAA=$__xend_args[1];
        $AAAAAA____=$__xend_args[2];
        $AAAAAA___A=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AAAAA___AA=$Yb1tIGA;
        $Yb1GA=$AAAAA___AA['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$AAAAA___AA['is_manage_assistant_reward']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        $Yb1U=is_array($AAAAA_AAA_);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAA_AAA_;
            $AAAAA__A__=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($AAAAA_AAA_);
            $AAAAA__A__=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($AAAAA__A__);
        if (!$Yb1GB) {
            $Yb1GA=$AAAAA__A__['is_distributor']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        if (!$Yb1GD) {
            $Yb1GC=$AAAAA__A__['distributor_status']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            return false;
        }
        $Yb1U=empty($AAAAAA___A);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoLevel::getLevels(1);
            $AAAAAA___A=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($AAAAAA___A[$AAAAA__A__['level']]['laddermanage_assistant_reward'],2);
        $AAAAA__A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAAAA__AA_=$Yb1tIGA;
        $Yb1GA=$AAAAA__A_A>0;
        if ($Yb1GA) {
            $Yb1GA=$AAAAA__A_A/100;
            $Yb1GB=$Yb1GA*$AAAAA_AAAA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AAAAA__AA_=$Yb1tIGA;
        }
        $Yb1GA=$AAAAA__AA_>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$AAAAA__A__['id'];
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=0;
            $Yb1zAGA["money"]=$AAAAA__AA_;
            $Yb1zAGA["type"]=43;
            $Yb1zAGA["level"]=$AAAAA__A__['level'];
            $Yb1zAGA["is_daozhang"]=1;
            $Yb1zAGA["dztime"]=time();
            $Yb1zAGA["extend"]=$AAAAAA____;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AAAAA__AAA=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=$AAAAA__AAA['uniacid'];
            $Yb1zAvPGA['type']=$AAAAA__AAA['type'];
            $Yb1zAvPGA['extend']=$AAAAA__AAA['extend'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $AAAAA_A___=$Yb1tIGA;
            $Yb1U=empty($AAAAA_A___);
            if(!($Yb1U))goto L10822;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[79]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[79]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[79]=$Yb1tIGA;
                goto L8548;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[79]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[79]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[79]=$Yb1tIGA;
            L8548:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=79;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Tex29";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____0";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AAAAA__AAA);
            $AAAAA_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAA__AAA;
            $AAAAA_A_A_=$Yb1tIGA;
            if ($AAAAA_A__A) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AAAAA_A__A;
                $AAAAA_A_A_['id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::getTypeText($AAAAA_A_A_['type']);
                $AAAAA_A_AA=$Yb1tIGA;
                if (empty($AAAAA_A_AA)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA="佣金结算";
                    $AAAAA_A_AA=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AAAAA_A_A_['user_id'],$AAAAA_A_A_['money'],$AAAAA_A_A_['type'],$AAAAA_A_AA,$AAAAA_A_A_);
                $AAAAA_AA__=$Yb1tIGA;
            }
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[79];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[79];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[79];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trx29);
            if ($Yb1U) {
                throw $Yb1Trx29;
            }
            $Yb1U=isset($Yb1Tex29);
            if(!($Yb1U))goto L10822;
            $Yb1Tex29x=1;
            throw $Yb1Tex29;
        }
        L10822:
        return;
}public static function setManageCommission()
{
        $__xend_args=array()+func_get_args();
        $Yb1BuEt90=array();
        $Yb1BuEt90[]=18;
        $Yb1BuEt90[]=13;
        $Yb1BuEt90[]=20;
        $Yb1BuEt90[]=15;
        $Yb1BuEt90[]=20;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AAAAAA__A_=$Yb1tIGA;
        $Yb1GA=$AAAAAA__A_['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAAAAA__A_['rule'];
        $AAAAAA__AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getGoodsIds();
        $AAAAAA_A__=$Yb1tIGA;
        $Yb1GA=(bool)empty($AAAAAA__AA);
        $Yb1GB=!$Yb1GA;
        if ($Yb1GB) {
            $Yb1GA=(bool)empty($AAAAAA_A__);
        }
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $AAAAAA_A_A=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$AAAAAA_A_A;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=42;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $AAAAAA_AA_=$Yb1tIGA;
        $Yb1GA=!empty($AAAAAA_AA_);
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels();
        $AAAAAA_AAA=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAAAAAA___=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAAAAAA__A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAAAAA_AAA as $AAAAAAA_A_=>$AAAAAAA_AA){$Yb1Ec1[$AAAAAAA_A_]=$AAAAAAA_AA;};
        $Yb11i=0;
        L13073:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAAAAAA_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAAAA_A_[$Yb11i];
            $AAAAAAA_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAAAAAA_A_];
            $AAAAAAA_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=intval($AAAAAAA_AA['id']);
            $AAAAAAA___[]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAAAA_AA;
            $AAAAAAA__A[$AAAAAAA_AA['id']]=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L13073;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAAAAA__A_['manage_remove_daqu'];
        $AAAAAAAA__=$Yb1tIGA;
        $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $AAAAAAAA_A=$Yb1tIGB;
        $Yb1vPGA=date("Y-m-01 00:00:00",$AAAAAAAA_A) . " +1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $AAAAAAAAA_=$Yb1tIGB;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAAAAA__AA as $AAAAAAAAAA=>$A__________){$Yb1Ec1[$AAAAAAAAAA]=$A__________;};
        $Yb11i=0;
        L14355:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAAAAAAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAAAAAAAA[$Yb11i];
            $AAAAAAAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAAAAAAAAA];
            $A__________=$Yb1tIGA;
            $Yb1U=empty($A__________);
            if ($Yb1U) {
                $Yb1zAGA=array();
                $Yb1zAGA['uniacid']=UNIACID;
                $Yb1zAGA['status']=1;
                $Yb1zAGA['is_distributor']=1;
                $Yb1zAGA['distributor_status']=1;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_________A=$Yb1tIGA;
                $Yb1GA=!empty($A__________['user']);
                if ($Yb1GA) {
                    $Yb1zAGA=array();
                    $Yb1zAGA[]='in';
                    $Yb1zAGA[]=$A__________['user'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A_________A['id']=$Yb1tIGA;
                }
                $Yb1GA=!empty($A__________['level']);
                if ($Yb1GA) {
                    $Yb1zAGA=array();
                    $Yb1zAGA[]='in';
                    $Yb1zAGA[]=$A__________['level'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A_________A['level']=$Yb1tIGA;
                }
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A________A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AAAAAA_A__;
                $A________AA=$Yb1tIGA;
                $Yb1GA=!empty($A__________['goods']);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=explode(",",$A__________['goods']);
                    $A________A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_intersect($A________A_,$AAAAAA_A__);
                    $A________AA=$Yb1tIGA;
                }
                $Yb1OiRy69=8010;
                $Yb1U=empty($A________AA);
                if ($Yb1U) {
                    $Yb1OiRy69=$Yb1BuEt90[0]*$Yb1BuEt90[0];
                }
                $Yb1GA=2*17;
                $Yb1GB=$Yb1GA+290;
                $Yb1GC=$Yb1OiRy69==$Yb1GB;
                if(!($Yb1GC))goto L18534;
                goto L53871;
                L18534:
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($A_________A)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
                $A_______A__=$Yb1tIGA;
                $Yb1OiRy71=8009;
                $Yb1U=empty($A_______A__);
                if ($Yb1U) {
                    $Yb1OiRy71=$Yb1BuEt90[3]*$Yb1BuEt90[3];
                }
                $Yb1GA=9*13;
                $Yb1GB=$Yb1GA+108;
                $Yb1GC=$Yb1OiRy71==$Yb1GB;
                if(!($Yb1GC))goto L19267;
                goto L53871;
                L19267:
                $Yb1OiRy259=8009;
                $Yb1GA=$AAAAAA__A_['manage_jisuan']==2;
                if ($Yb1GA) {
                    $Yb1OiRy259=$Yb1BuEt90[4]*$Yb1BuEt90[4];
                    goto L19607;
                }
                $Yb1OiRy259=$Yb1BuEt90[0]*$Yb1BuEt90[1];
                L19607:
                $Yb1GA=8*12;
                $Yb1GB=$Yb1GA+304;
                $Yb1GC=$Yb1OiRy259==$Yb1GB;
                if ($Yb1GC) {
                    unset($Yb1Ec2);
                    $Yb1Ec2=array();
                    foreach($A_______A__ as $AAAAAAA_A_=>&$AAAAAAA_AA){$Yb1Ec2[$AAAAAAA_A_]=&$AAAAAAA_AA;};
                    $Yb1U=is_array($A_______A__);
                    if ($Yb1U) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=&$Yb1Ec2;
                        $A_______A__=&$Yb1tIGA;
                    }
                    $Yb12i=0;
                    L20325:
                    $Yb1GA=$Yb12i<count($Yb1Ec2);
                    if(!($Yb1GA))goto L53871;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec2);
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAAAAA_A_[$Yb12i];
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=&$Yb1Ec2[$AAAAAAA_A_];
                    $AAAAAAA_AA=&$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($AAAAAAA_AA['id']);
                    $A_______A_A=$Yb1tIGA;
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A_______AA_=$Yb1tIGA;
                    $Yb1GA=!empty($A_______A_A);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_______A_A['ids'];
                        $A_______AA_=$Yb1tIGA;
                    }
                    $Yb1GA=$AAAAAA__A_['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AAAAAAA_AA['id'];
                        $A_______AA_[]=$Yb1tIGA;
                    }
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A_______AA_;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='in';
                    $Yb1zAvPvPGB[]=$AAAAAA_A__;
                    $Yb1zAvPvPGC=array();
                    $Yb1zAvPvPGC[]='>';
                    $Yb1zAvPvPGC[]=$AAAAAAAA_A;
                    $Yb1zAvPGD=array();
                    $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
                    $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
                    $Yb1zAvPvPGE=array();
                    $Yb1zAvPvPGE[]='<';
                    $Yb1zAvPvPGE[]=$AAAAAAAAA_;
                    $Yb1zAvPGF=array();
                    $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$AAAAAAA_AA['id']);
                    $A_______AAA=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A_______AA_;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='in';
                    $Yb1zAvPvPGB[]=$AAAAAA_A__;
                    $Yb1zAvPGC=array();
                    $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC['og.goods_id']=$Yb1zAvPvPGB;
                    $Yb1zAvPGD=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$AAAAAAA_AA['id']);
                    $A______A___=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=UNIACID;
                    $Yb1zAvPGA['sup_uid']=$AAAAAAA_AA['id'];
                    $Yb1zAvPGA['status']=1;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
                    $A______A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A______A_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A______A_AA=$Yb1tIGA;
                    $Yb1GA=!empty($A______A__A);
                    if ($Yb1GA) {
                        unset($Yb1Ec3);
                        $Yb1Ec3=array();
                        foreach($A______A__A as $A______AA__=>&$A______AA_A){$Yb1Ec3[$A______AA__]=&$A______AA_A;};
                        if (is_array($A______A__A)) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=&$Yb1Ec3;
                            $A______A__A=&$Yb1tIGA;
                        }
                        $Yb13i=0;
                        L24255:
                        $Yb1GA=$Yb13i<count($Yb1Ec3);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec3);
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A______AA__[$Yb13i];
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=&$Yb1Ec3[$A______AA__];
                            $A______AA_A=&$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=FenxiaoUser::getAllDown($A______AA_A['id']);
                            $A_______A_A=$Yb1tIGA;
                            $Yb1zAGA=array();
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGA;
                            $A_______AA_=$Yb1tIGA;
                            $Yb1GA=!empty($A_______A_A);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A_______A_A['ids'];
                                $A_______AA_=$Yb1tIGA;
                            }
                            $Yb1GA=$AAAAAA__A_['selfbuy_achievement']==1;
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A______AA_A['id'];
                                $A_______AA_[]=$Yb1tIGA;
                            }
                            $Yb1zAvPvPGA=array();
                            $Yb1zAvPvPGA[]='in';
                            $Yb1zAvPvPGA[]=$A_______AA_;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]='in';
                            $Yb1zAvPvPGB[]=$AAAAAA_A__;
                            $Yb1zAvPvPGC=array();
                            $Yb1zAvPvPGC[]='>';
                            $Yb1zAvPvPGC[]=$AAAAAAAA_A;
                            $Yb1zAvPGD=array();
                            $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
                            $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
                            $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
                            $Yb1zAvPvPGE=array();
                            $Yb1zAvPvPGE[]='<';
                            $Yb1zAvPvPGE[]=$AAAAAAAAA_;
                            $Yb1zAvPGF=array();
                            $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$A______AA_A['id']);
                            $A______AAA_=$Yb1tIGA;
                            $Yb1zAvPvPGA=array();
                            $Yb1zAvPvPGA[]='in';
                            $Yb1zAvPvPGA[]=$A_______AA_;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]='in';
                            $Yb1zAvPvPGB[]=$AAAAAA_A__;
                            $Yb1zAvPGC=array();
                            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                            $Yb1zAvPGC['og.goods_id']=$Yb1zAvPvPGB;
                            $Yb1zAvPGD=array();
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$A______AA_A['id']);
                            $A______AAAA=$Yb1tIGA;
                            $Yb1GA=$A______A_A_+$A______AAA_;
                            unset($Yb1tIGB);
                            $Yb1tIGB=$Yb1GA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGB;
                            $A______A_A_=$Yb1tIGA;
                            $Yb1nWGA=$A______A_A_;
                            $Yb1GA=$A______A_AA+$A______AAAA;
                            unset($Yb1tIGB);
                            $Yb1tIGB=$Yb1GA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGB;
                            $A______A_AA=$Yb1tIGA;
                            $Yb1nWGA=$A______A_AA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=0;
                            $A_____A____=$Yb1tIGA;
                            unset($Yb1Ec4);
                            $Yb1Ec4=array();
                            foreach($A__________['list'] as $A_____A___A=>$A_____A__A_){$Yb1Ec4[$A_____A___A]=$A_____A__A_;};
                            $Yb14i=0;
                            L27747:
                            $Yb1GA=$Yb14i<count($Yb1Ec4);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=array_keys($Yb1Ec4);
                                $A_____A___A=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A_____A___A[$Yb14i];
                                $A_____A___A=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1Ec4[$A_____A___A];
                                $A_____A__A_=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A_____A__A_['achievement'],2);
                                $A_____A__AA=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A_____A__A_['total_achievement'],2);
                                $A_____A_A__=$Yb1tIGA;
                                $Yb1GA=$A_____A__AA>0;
                                $Yb1GC=(bool)$Yb1GA;
                                if ($Yb1GC) {
                                    $Yb1GB=$A______AAA_>=$A_____A__AA;
                                    $Yb1GC=(bool)$Yb1GB;
                                }
                                $Yb1GE=(bool)$Yb1GC;
                                if ($Yb1GE) {
                                    $Yb1GD=$A______AAAA>=$A_____A_A__;
                                    $Yb1GE=(bool)$Yb1GD;
                                }
                                if ($Yb1GE) {
                                    unset($Yb1tIGA);
                                    $Yb1tIGA=round($A_____A__A_['reward'],2);
                                    $A_____A____=$Yb1tIGA;
                                }
                                $Yb14i=$Yb14i+1;
                                goto L27747;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A_____A____;
                            $A______AA_A['reward']=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A______AAA_;
                            $A______AA_A['achievement']=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A______AAAA;
                            $A______AA_A['achievement_money1_total']=$Yb1tIGA;
                            $Yb13i=$Yb13i+1;
                            goto L24255;
                        }
                        unset($A______AA_A);
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A_______AAA,2);
                    $A_______AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A______A___,2);
                    $A______A___=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_______AAA;
                    $AAAAAAA_AA['achievement_money']=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A______A___;
                    $AAAAAAA_AA['achievement_money_total']=$Yb1tIGA;
                    $Yb1GA=$A_______AAA>0;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=0;
                        $A_____A_A_A=$Yb1tIGA;
                        unset($Yb1Ec5);
                        $Yb1Ec5=array();
                        foreach($A__________['list'] as $A______AA__=>$A______AA_A){$Yb1Ec5[$A______AA__]=$A______AA_A;};
                        $Yb15i=0;
                        L31527:
                        $Yb1GA=$Yb15i<count($Yb1Ec5);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec5);
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A______AA__[$Yb15i];
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1Ec5[$A______AA__];
                            $A______AA_A=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A______AA_A['achievement'],2);
                            $A_____A__AA=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A______AA_A['total_achievement'],2);
                            $A_____A_A__=$Yb1tIGA;
                            $Yb1GA=$A_______AAA>=$A_____A__AA;
                            $Yb1GC=(bool)$Yb1GA;
                            if ($Yb1GC) {
                                $Yb1GB=$A______A___>=$A_____A_A__;
                                $Yb1GC=(bool)$Yb1GB;
                            }
                            if ($Yb1GC) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A______AA_A['reward'],2);
                                $A_____A_A_A=$Yb1tIGA;
                            }
                            $Yb15i=$Yb15i+1;
                            goto L31527;
                        }
                        $Yb1GA=$A_____A_A_A<=0;
                        if(!($Yb1GA))goto L33630;
                        goto L41983;
                        L33630:
                        $Yb1GA=$A_____A_A_A/100;
                        $Yb1GB=$Yb1GA*$A_______AAA;
                        unset($Yb1tIGC);
                        $Yb1tIGC=$Yb1GB;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGC;
                        $A_____A_AA_=$Yb1tIGA;
                        $Yb1GA=!empty($A______A__A);
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=$A______A_A_>0;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        if ($Yb1GC) {
                            unset($Yb1Ec6);
                            $Yb1Ec6=array();
                            foreach($A______A__A as $A______AA__=>$A______AA_A){$Yb1Ec6[$A______AA__]=$A______AA_A;};
                            $Yb16i=0;
                            L34641:
                            $Yb1GA=$Yb16i<count($Yb1Ec6);
                            if(!($Yb1GA))goto L35938;
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec6);
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A______AA__[$Yb16i];
                            $A______AA__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1Ec6[$A______AA__];
                            $A______AA_A=$Yb1tIGA;
                            $Yb1GA=$A______AA_A['achievement']>0;
                            if ($Yb1GA) {
                                $Yb1GA=$A______AA_A['reward']/100;
                                $Yb1GB=$A______AA_A['achievement']*$Yb1GA;
                                $Yb1GA=$A_____A_AA_-$Yb1GB;
                                unset($Yb1tIGB);
                                $Yb1tIGB=$Yb1GA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1tIGB;
                                $A_____A_AA_=$Yb1tIGA;
                                $Yb1nWGC=$A_____A_AA_;
                            }
                            $Yb16i=$Yb16i+1;
                            goto L34641;
                        }
                        L35938:
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($A_____A_AA_,2);
                        $A_____A_AA_=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_____A_AA_;
                        $AAAAAAA_AA['money']=$Yb1tIGA;
                        $Yb1GA=$A_____A_AA_>0;
                        if(!($Yb1GA))goto L41983;
                        $Yb1zAGA=array();
                        $Yb1zAGA["uniacid"]=UNIACID;
                        $Yb1zAGA["user_id"]=$AAAAAAA_AA['id'];
                        $Yb1zAGA["order_id"]=0;
                        $Yb1zAGA["og_id"]=0;
                        $Yb1zAGA["goods_id"]=0;
                        $Yb1zAGA["xd_uid"]=0;
                        $Yb1zAGA["money"]=$A_____A_AA_;
                        $Yb1zAGA["type"]=42;
                        $Yb1zAGA["level"]=0;
                        $Yb1zAGA["status"]=1;
                        $Yb1zAGA["is_daozhang"]=1;
                        $Yb1zAGA["dztime"]=time();
                        $Yb1zAGA["extend"]=$AAAAAAAAAA;
                        $Yb1zAGA["createtime"]=time();
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1zAGA;
                        $A_____A_AAA=$Yb1tIGA;
                        $Yb1zAvPvPGA=array();
                        $Yb1zAvPvPGA[]='>';
                        $Yb1zAvPvPGA[]=$AAAAAAAAA_;
                        $Yb1zAvPGB=array();
                        $Yb1zAvPGB['uniacid']=$A_____A_AAA['uniacid'];
                        $Yb1zAvPGB["user_id"]=$A_____A_AAA['user_id'];
                        $Yb1zAvPGB['type']=$A_____A_AAA['type'];
                        $Yb1zAvPGB['extend']=$A_____A_AAA['extend'];
                        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
                        $AAAAAA_AA_=$Yb1tIGA;
                        $Yb1U=empty($AAAAAA_AA_);
                        if(!($Yb1U))goto L41983;
                        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
                        if ($Yb1GiWq) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=$GLOBALS["Ox6070"];
                            $Ox4215[259]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$GLOBALS["Ox9250"];
                            $Ox9591[259]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$GLOBALS["Ox9658"];
                            $Ox3350[259]=$Yb1tIGA;
                            goto L38529;
                        }
                        unset($Yb1tIGA);
                        $Yb1tIGA=null;
                        $Ox4215[259]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=null;
                        $Ox9591[259]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=null;
                        $Ox3350[259]=$Yb1tIGA;
                        L38529:
                        unset($Yb1tIGA);
                        $Yb1tIGA=1;
                        $Ox5140=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=259;
                        $GLOBALS["Ox6070"]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA="Yb1Tex7e";
                        $GLOBALS["Ox9250"]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA="0xT_____1";
                        $GLOBALS["Ox9658"]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A_____A_AAA);
                        $A_____AA___=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_____A_AAA;
                        $AAAAAA_AA_=$Yb1tIGA;
                        if ($A_____AA___) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A_____AA___;
                            $AAAAAA_AA_['id']=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=Fenxiao::getTypeText($AAAAAA_AA_['type']);
                            $A_____AA__A=$Yb1tIGA;
                            if (empty($A_____AA__A)) {
                                unset($Yb1tIGA);
                                $Yb1tIGA="佣金结算";
                                $A_____AA__A=$Yb1tIGA;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AAAAAA_AA_['user_id'],$AAAAAA_AA_['money'],$AAAAAA_AA_['type'],$A_____AA__A,$AAAAAA_AA_);
                            $A_____AA_A_=$Yb1tIGA;
                            self::setManagementAloneAssistantRewardCommission($AAAAAAA_AA['sup_uid'],$A_____A_AA_,$A_____AA___,$AAAAAAA__A);
                        }
                        unset($Ox5140);
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Ox4215[259];
                        $GLOBALS["Ox6070"]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Ox9591[259];
                        $GLOBALS["Ox9250"]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Ox3350[259];
                        $GLOBALS["Ox9658"]=$Yb1tIGA;
                        $Yb1U=isset($Yb1Trx7e);
                        if ($Yb1U) {
                            throw $Yb1Trx7e;
                        }
                        $Yb1U=isset($Yb1Tex7e);
                        if(!($Yb1U))goto L41983;
                        $Yb1Tex7ex=1;
                        throw $Yb1Tex7e;
                    }
                    L41983:
                    $Yb12i=$Yb12i+1;
                    goto L20325;
                }
                $Yb1GA=6*15;
                $Yb1GB=$Yb1GA+144;
                $Yb1GC=$Yb1OiRy259==$Yb1GB;
                if(!($Yb1GC))goto L53871;
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_____AAA__=$Yb1tIGA;
                unset($Yb1Ec7);
                $Yb1Ec7=array();
                foreach($A_______A__ as $AAAAAAA_A_=>$AAAAAAA_AA){$Yb1Ec7[$AAAAAAA_A_]=$AAAAAAA_AA;};
                $Yb17i=0;
                L42529:
                $Yb1GA=$Yb17i<count($Yb1Ec7);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec7);
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAAAAA_A_[$Yb17i];
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec7[$AAAAAAA_A_];
                    $AAAAAAA_AA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAAAAA_AA['id'];
                    $A_____AAA__[]=$Yb1tIGA;
                    $Yb17i=$Yb17i+1;
                    goto L42529;
                }
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_____AAA_A=$Yb1tIGA;
                unset($Yb1Ec8);
                $Yb1Ec8=array();
                foreach($A_______A__ as $AAAAAAA_A_=>$AAAAAAA_AA){$Yb1Ec8[$AAAAAAA_A_]=$AAAAAAA_AA;};
                $Yb18i=0;
                L43397:
                $Yb1GA=$Yb18i<count($Yb1Ec8);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec8);
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAAAAA_A_[$Yb18i];
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec8[$AAAAAAA_A_];
                    $AAAAAAA_AA=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A_____AAA__;
                    $Yb1vPvPvPGA="%-" . $AAAAAAA_AA['id'];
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
                    $A_____AAAA_=$Yb1tIGA;
                    $Yb1GA=$A_____AAAA_==0;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AAAAAAA_AA;
                        $A_____AAA_A[]=$Yb1tIGA;
                    }
                    $Yb18i=$Yb18i+1;
                    goto L43397;
                }
                $Yb1U=empty($A_____AAA_A);
                if(!($Yb1U))goto L45178;
                goto L53871;
                L45178:
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_____AAAAA=$Yb1tIGA;
                unset($Yb1Ec9);
                $Yb1Ec9=array();
                foreach($A_____AAA_A as $AAAAAAA_A_=>$AAAAAAA_AA){$Yb1Ec9[$AAAAAAA_A_]=$AAAAAAA_AA;};
                $Yb19i=0;
                L45423:
                $Yb1GA=$Yb19i<count($Yb1Ec9);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec9);
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAAAAA_A_[$Yb19i];
                    $AAAAAAA_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec9[$AAAAAAA_A_];
                    $AAAAAAA_AA=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=self::getManageCommissionItemData($AAAAAAA_AA,$AAAAAAAA_A,$AAAAAAAAA_,$AAAAAAA___,$Yb1zAvPGA,$A__________);
                    $A____A_____=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_merge($A_____AAAAA,$A____A_____);
                    $A_____AAAAA=$Yb1tIGA;
                    $Yb19i=$Yb19i+1;
                    goto L45423;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoLevel::getLevels(1);
                $A____A____A=$Yb1tIGA;
                unset($Yb1Ec10);
                $Yb1Ec10=array();
                foreach($A_______A__ as $AAAAAAA_A_=>$AAAAAAA_AA){$Yb1Ec10[$AAAAAAA_A_]=$AAAAAAA_AA;};
                $Yb110i=0;
                L46524:
                $Yb1GA=$Yb110i<count($Yb1Ec10);
                if(!($Yb1GA))goto L53871;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec10);
                $AAAAAAA_A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AAAAAAA_A_[$Yb110i];
                $AAAAAAA_A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec10[$AAAAAAA_A_];
                $AAAAAAA_AA=$Yb1tIGA;
                $Yb1vPGA='u' . $AAAAAAA_AA['id'];
                unset($Yb1tIGB);
                $Yb1tIGB=$A_____AAAAA[$Yb1vPGA];
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A____A_____=$Yb1tIGA;
                $Yb1GA=(float)$A____A_____['reward_money'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A____A___A_=$Yb1tIGA;
                $Yb1GA=(float)$A____A_____['reward'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A_____A_A_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=self::getmanageCommissionItemMoney($AAAAAAA_AA,$A____A___A_,$A_____A_A_A,$A_____AAAAA);
                $A_____A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_____A_AA_;
                $A____A_____['money']=$Yb1tIGA;
                $Yb1vPGA='u' . $AAAAAAA_AA['id'];
                unset($Yb1tIGB);
                $Yb1tIGB=$A____A_____;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A_____AAAAA[$Yb1vPGA]=$Yb1tIGA;
                $Yb1GA=$A_____A_AA_>0;
                if ($Yb1GA) {
                    $Yb1zAGA=array();
                    $Yb1zAGA["uniacid"]=UNIACID;
                    $Yb1zAGA["user_id"]=$AAAAAAA_AA['id'];
                    $Yb1zAGA["order_id"]=0;
                    $Yb1zAGA["og_id"]=0;
                    $Yb1zAGA["goods_id"]=0;
                    $Yb1zAGA["xd_uid"]=0;
                    $Yb1zAGA["money"]=$A_____A_AA_;
                    $Yb1zAGA["type"]=42;
                    $Yb1zAGA["level"]=0;
                    $Yb1zAGA["status"]=1;
                    $Yb1zAGA["is_daozhang"]=1;
                    $Yb1zAGA["dztime"]=time();
                    $Yb1zAGA["extend"]=$AAAAAAAAAA;
                    $Yb1zAGA["createtime"]=time();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A_____A_AAA=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='>';
                    $Yb1zAvPvPGA[]=$AAAAAAAAA_;
                    $Yb1zAvPGB=array();
                    $Yb1zAvPGB['uniacid']=$A_____A_AAA['uniacid'];
                    $Yb1zAvPGB["user_id"]=$A_____A_AAA['user_id'];
                    $Yb1zAvPGB['type']=$A_____A_AAA['type'];
                    $Yb1zAvPGB['extend']=$A_____A_AAA['extend'];
                    $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
                    $AAAAAA_AA_=$Yb1tIGA;
                    $Yb1U=empty($AAAAAA_AA_);
                    if(!($Yb1U))goto L53811;
                    $Yb1GiWq=isset($GLOBALS["Ox6070"]);
                    if ($Yb1GiWq) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox6070"];
                        $Ox4215[418]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9250"];
                        $Ox9591[418]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9658"];
                        $Ox3350[418]=$Yb1tIGA;
                        goto L50369;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox4215[418]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox9591[418]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox3350[418]=$Yb1tIGA;
                    L50369:
                    unset($Yb1tIGA);
                    $Yb1tIGA=1;
                    $Ox5140=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=418;
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="Yb1Texbx";
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="0xT_____2";
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A_____A_AAA);
                    $A_____AA___=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_____A_AAA;
                    $AAAAAA_AA_=$Yb1tIGA;
                    if ($A_____AA___) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A_____AA___;
                        $AAAAAA_AA_['id']=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Fenxiao::getTypeText($AAAAAA_AA_['type']);
                        $A_____AA__A=$Yb1tIGA;
                        if (empty($A_____AA__A)) {
                            unset($Yb1tIGA);
                            $Yb1tIGA="佣金结算";
                            $A_____AA__A=$Yb1tIGA;
                        }
                        unset($Yb1tIGA);
                        $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AAAAAA_AA_['user_id'],$AAAAAA_AA_['money'],$AAAAAA_AA_['type'],$A_____AA__A,$AAAAAA_AA_);
                        $A_____AA_A_=$Yb1tIGA;
                        self::setManagementAloneAssistantRewardCommission($AAAAAAA_AA['sup_uid'],$A_____A_AA_,$A_____AA___,$AAAAAAA__A);
                    }
                    unset($Ox5140);
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox4215[418];
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox9591[418];
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox3350[418];
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    $Yb1U=isset($Yb1Trxbx);
                    if ($Yb1U) {
                        throw $Yb1Trxbx;
                    }
                    $Yb1U=isset($Yb1Texbx);
                    if(!($Yb1U))goto L53811;
                    $Yb1Texbxx=1;
                    throw $Yb1Texbx;
                }
                L53811:
                $Yb110i=$Yb110i+1;
                goto L46524;
            }
            L53871:
            $Yb11i=$Yb11i+1;
            goto L14355;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$AAAAAA_A_A;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=42;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $AAAAAA_AA_=$Yb1tIGA;
        $Yb1U=empty($AAAAAA_AA_);
        if ($Yb1U) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=0;
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=0;
            $Yb1zAGA["money"]=0;
            $Yb1zAGA["type"]=42;
            $Yb1zAGA["level"]=0;
            $Yb1zAGA["status"]=1;
            $Yb1zAGA["is_daozhang"]=1;
            $Yb1zAGA["dztime"]=time();
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_____A_AAA=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_____A_AAA);
        }
        return;
}public static function getMonthManageCommission($A___A__AA_A)
{
        $__xend_args=array($A___A__AA_A)+func_get_args();
        $A___A__AA_A=$__xend_args[0];
        $Yb1BuEt91=array();
        $Yb1BuEt91[]=11;
        $Yb1BuEt91[]=18;
        $Yb1BuEt91[]=18;
        $Yb1BuEt91[]=13;
        $Yb1BuEt91[]=9;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A____A___AA=$Yb1tIGA;
        $Yb1GA=$A____A___AA['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A____A___AA['show_month_income']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return 0;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=self::getGoodsIds();
        $A____A__A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A____A___AA['rule'];
        $A____A__A_A=$Yb1tIGA;
        $Yb1GA=(bool)empty($A____A__A_A);
        $Yb1GB=!$Yb1GA;
        if ($Yb1GB) {
            $Yb1GA=(bool)empty($A____A__A__);
        }
        if ($Yb1GA) {
            return 0;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A____A___AA['manage_remove_daqu'];
        $A____A__AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels();
        $A____A__AAA=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A____A_A___=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A____A__AAA as $A____A_A__A=>$A____A_A_A_){$Yb1Ec1[$A____A_A__A]=$A____A_A_A_;};
        $Yb11i=0;
        L56817:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A____A_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A____A_A__A[$Yb11i];
            $A____A_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A____A_A__A];
            $A____A_A_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=intval($A____A_A_A_['id']);
            $A____A_A___[]=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L56817;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $A____A_A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A___A__AA_A);
        $A____A_AA__=$Yb1tIGA;
        $Yb1GB=(bool)empty($A____A_AA__);
        if (!$Yb1GB) {
            $Yb1GA=$A____A_AA__['is_distributor']!=1;
            $Yb1GB=(bool)$Yb1GA;
        }
        $Yb1GD=(bool)$Yb1GB;
        $Yb1GE=!$Yb1GD;
        if ($Yb1GE) {
            $Yb1GC=$A____A_AA__['distributor_status']!=1;
            $Yb1GD=(bool)$Yb1GC;
        }
        if ($Yb1GD) {
            return 0;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $A____A_AA_A=$Yb1tIGA;
        $Yb1vPGA=date("Y-m-01 00:00:00",$A____A_AA_A) . " +1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $A____A_AAA_=$Yb1tIGB;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A____A__A_A as $A____A_AAAA=>$A____AA____){$Yb1Ec1[$A____A_AAAA]=$A____AA____;};
        $Yb11i=0;
        L58646:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A____A_AAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A____A_AAAA[$Yb11i];
            $A____A_AAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A____A_AAAA];
            $A____AA____=$Yb1tIGA;
            $Yb1U=empty($A____AA____);
            if ($Yb1U) {
                $Yb1OiRy457=5845;
                $Yb1GA=!empty($A____AA____['user']);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=!in_array($A____A_AA__['id'],$A____AA____['user']);
                    $Yb1GC=(bool)$Yb1GB;
                }
                if ($Yb1GC) {
                    $Yb1OiRy457=$Yb1BuEt91[0]*$Yb1BuEt91[2];
                }
                $Yb1GA=4*12;
                $Yb1GB=$Yb1GA+150;
                $Yb1GC=$Yb1OiRy457==$Yb1GB;
                if(!($Yb1GC))goto L60570;
                goto L82624;
                L60570:
                $Yb1OiRy460=5832;
                $Yb1GA=!empty($A____AA____['level']);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=!in_array($A____A_AA__['level'],$A____AA____['level']);
                    $Yb1GC=(bool)$Yb1GB;
                }
                if ($Yb1GC) {
                    $Yb1OiRy460=$Yb1BuEt91[0]*$Yb1BuEt91[4];
                }
                $Yb1GA=10*10;
                $Yb1GB=$Yb1GA-1;
                $Yb1GC=$Yb1OiRy460==$Yb1GB;
                if(!($Yb1GC))goto L61428;
                goto L82624;
                L61428:
                $Yb1OiRy544=5842;
                $Yb1GA=$A____A___AA['manage_jisuan']==2;
                if ($Yb1GA) {
                    $Yb1OiRy544=$Yb1BuEt91[0]*$Yb1BuEt91[2];
                    goto L61769;
                }
                $Yb1OiRy544=$Yb1BuEt91[1]*$Yb1BuEt91[1];
                L61769:
                $Yb1GA=10*13;
                $Yb1GB=$Yb1GA+68;
                $Yb1GC=$Yb1OiRy544==$Yb1GB;
                if ($Yb1GC) {
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=UNIACID;
                    $Yb1zAvPGA['sup_uid']=$A___A__AA_A;
                    $Yb1zAvPGA['status']=1;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
                    $A____AA___A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($A___A__AA_A);
                    $A____AA__A_=$Yb1tIGA;
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $A____AA__AA=$Yb1tIGA;
                    $Yb1GA=!empty($A____AA__A_);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A____AA__A_['ids'];
                        $A____AA__AA=$Yb1tIGA;
                    }
                    $Yb1GA=$A____A___AA['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A___A__AA_A;
                        $A____AA__AA[]=$Yb1tIGA;
                    }
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A____AA__AA;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='in';
                    $Yb1zAvPvPGB[]=$A____A__A__;
                    $Yb1zAvPvPGC=array();
                    $Yb1zAvPvPGC[]='>';
                    $Yb1zAvPvPGC[]=$A____A_AA_A;
                    $Yb1zAvPGD=array();
                    $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
                    $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
                    $Yb1zAvPvPGE=array();
                    $Yb1zAvPvPGE[]='<';
                    $Yb1zAvPvPGE[]=$A____A_AAA_;
                    $Yb1zAvPGF=array();
                    $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$A___A__AA_A);
                    $A____AA_A__=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A____AA__AA;
                    $Yb1zAvPvPGB=array();
                    $Yb1zAvPvPGB[]='in';
                    $Yb1zAvPvPGB[]=$A____A__A__;
                    $Yb1zAvPGC=array();
                    $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                    $Yb1zAvPGC['og.goods_id']=$Yb1zAvPvPGB;
                    $Yb1zAvPGD=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$A___A__AA_A);
                    $A____AA_A_A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A____AA_AA_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A____AA_AAA=$Yb1tIGA;
                    $Yb1GA=!empty($A____AA___A);
                    if ($Yb1GA) {
                        unset($Yb1Ec2);
                        $Yb1Ec2=array();
                        foreach($A____AA___A as $A____AAA___=>&$A____AAA__A){$Yb1Ec2[$A____AAA___]=&$A____AAA__A;};
                        if (is_array($A____AA___A)) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=&$Yb1Ec2;
                            $A____AA___A=&$Yb1tIGA;
                        }
                        $Yb12i=0;
                        L65140:
                        $Yb1GA=$Yb12i<count($Yb1Ec2);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec2);
                            $A____AAA___=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A____AAA___[$Yb12i];
                            $A____AAA___=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=&$Yb1Ec2[$A____AAA___];
                            $A____AAA__A=&$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=FenxiaoUser::getAllDown($A____AAA__A['id']);
                            $A____AA__A_=$Yb1tIGA;
                            $Yb1zAGA=array();
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGA;
                            $A____AA__AA=$Yb1tIGA;
                            $Yb1GA=!empty($A____AA__A_);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A____AA__A_['ids'];
                                $A____AA__AA=$Yb1tIGA;
                            }
                            $Yb1GA=$A____A___AA['selfbuy_achievement']==1;
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A____AAA__A['id'];
                                $A____AA__AA[]=$Yb1tIGA;
                            }
                            $Yb1zAvPvPGA=array();
                            $Yb1zAvPvPGA[]='in';
                            $Yb1zAvPvPGA[]=$A____AA__AA;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]='in';
                            $Yb1zAvPvPGB[]=$A____A__A__;
                            $Yb1zAvPvPGC=array();
                            $Yb1zAvPvPGC[]='>';
                            $Yb1zAvPvPGC[]=$A____A_AA_A;
                            $Yb1zAvPGD=array();
                            $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
                            $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
                            $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
                            $Yb1zAvPvPGE=array();
                            $Yb1zAvPvPGE[]='<';
                            $Yb1zAvPvPGE[]=$A____A_AAA_;
                            $Yb1zAvPGF=array();
                            $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$A____AAA__A['id']);
                            $A____AAA_A_=$Yb1tIGA;
                            $Yb1zAvPvPGA=array();
                            $Yb1zAvPvPGA[]='in';
                            $Yb1zAvPvPGA[]=$A____AA__AA;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]='in';
                            $Yb1zAvPvPGB[]=$A____A__A__;
                            $Yb1zAvPGC=array();
                            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                            $Yb1zAvPGC['og.goods_id']=$Yb1zAvPvPGB;
                            $Yb1zAvPGD=array();
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$A____AAA__A['id']);
                            $A____AAA_AA=$Yb1tIGA;
                            $Yb1GA=$A____AA_AA_+$A____AAA_A_;
                            unset($Yb1tIGB);
                            $Yb1tIGB=$Yb1GA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGB;
                            $A____AA_AA_=$Yb1tIGA;
                            $Yb1nWGA=$A____AA_AA_;
                            $Yb1GA=$A____AA_AAA+$A____AAA_AA;
                            unset($Yb1tIGB);
                            $Yb1tIGB=$Yb1GA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGB;
                            $A____AA_AAA=$Yb1tIGA;
                            $Yb1nWGA=$A____AA_AAA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=0;
                            $A____AAAA__=$Yb1tIGA;
                            unset($Yb1Ec3);
                            $Yb1Ec3=array();
                            foreach($A____AA____['list'] as $A____AAAA_A=>$A____AAAAA_){$Yb1Ec3[$A____AAAA_A]=$A____AAAAA_;};
                            $Yb13i=0;
                            L68421:
                            $Yb1GA=$Yb13i<count($Yb1Ec3);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=array_keys($Yb1Ec3);
                                $A____AAAA_A=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$A____AAAA_A[$Yb13i];
                                $A____AAAA_A=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1Ec3[$A____AAAA_A];
                                $A____AAAAA_=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A____AAAAA_['achievement'],2);
                                $A____AAAAAA=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A____AAAAA_['total_achievement'],2);
                                $A___A______=$Yb1tIGA;
                                $Yb1GA=$A____AAAAAA>0;
                                $Yb1GC=(bool)$Yb1GA;
                                if ($Yb1GC) {
                                    $Yb1GB=$A____AAA_A_>=$A____AAAAAA;
                                    $Yb1GC=(bool)$Yb1GB;
                                }
                                $Yb1GE=(bool)$Yb1GC;
                                if ($Yb1GE) {
                                    $Yb1GD=$A____AAA_AA>=$A___A______;
                                    $Yb1GE=(bool)$Yb1GD;
                                }
                                if ($Yb1GE) {
                                    unset($Yb1tIGA);
                                    $Yb1tIGA=round($A____AAAAA_['reward'],2);
                                    $A____AAAA__=$Yb1tIGA;
                                }
                                $Yb13i=$Yb13i+1;
                                goto L68421;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A____AAAA__;
                            $A____AAA__A['reward']=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A____AAA_A_;
                            $A____AAA__A['achievement']=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A____AAA_AA;
                            $A____AAA__A['achievement_money1_total']=$Yb1tIGA;
                            $Yb12i=$Yb12i+1;
                            goto L65140;
                        }
                        unset($A____AAA__A);
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A____AA_A__,2);
                    $A____AA_A__=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=round($A____AA_A_A,2);
                    $A____AA_A_A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $A___A_____A=$Yb1tIGA;
                    $Yb1GA=$A____AA_A__>0;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=0;
                        $A___A____A_=$Yb1tIGA;
                        unset($Yb1Ec4);
                        $Yb1Ec4=array();
                        foreach($A____AA____['list'] as $A____AAA___=>$A____AAA__A){$Yb1Ec4[$A____AAA___]=$A____AAA__A;};
                        $Yb14i=0;
                        L71706:
                        $Yb1GA=$Yb14i<count($Yb1Ec4);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec4);
                            $A____AAA___=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$A____AAA___[$Yb14i];
                            $A____AAA___=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1Ec4[$A____AAA___];
                            $A____AAA__A=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A____AAA__A['achievement'],2);
                            $A____AAAAAA=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($A____AAA__A['total_achievement'],2);
                            $A___A______=$Yb1tIGA;
                            $Yb1GA=$A____AA_A__>=$A____AAAAAA;
                            $Yb1GC=(bool)$Yb1GA;
                            if ($Yb1GC) {
                                $Yb1GB=$A____AA_A_A>=$A___A______;
                                $Yb1GC=(bool)$Yb1GB;
                            }
                            if ($Yb1GC) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=round($A____AAA__A['reward'],2);
                                $A___A____A_=$Yb1tIGA;
                            }
                            $Yb14i=$Yb14i+1;
                            goto L71706;
                        }
                        $Yb1GA=$A___A____A_/100;
                        $Yb1GB=$Yb1GA*$A____AA_A__;
                        unset($Yb1tIGC);
                        $Yb1tIGC=$Yb1GB;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGC;
                        $A___A_____A=$Yb1tIGA;
                        $Yb1GA=!empty($A____AA___A);
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=$A____AA_AA_>0;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        if(!($Yb1GC))goto L75296;
                        unset($Yb1Ec5);
                        $Yb1Ec5=array();
                        foreach($A____AA___A as $A____AAA___=>$A____AAA__A){$Yb1Ec5[$A____AAA___]=$A____AAA__A;};
                        $Yb15i=0;
                        L74131:
                        $Yb1GA=$Yb15i<count($Yb1Ec5);
                        if(!($Yb1GA))goto L75296;
                        unset($Yb1tIGA);
                        $Yb1tIGA=array_keys($Yb1Ec5);
                        $A____AAA___=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A____AAA___[$Yb15i];
                        $A____AAA___=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1Ec5[$A____AAA___];
                        $A____AAA__A=$Yb1tIGA;
                        $Yb1GA=$A____AAA__A['achievement']>0;
                        if ($Yb1GA) {
                            $Yb1GA=$A____AAA__A['reward']/100;
                            $Yb1GB=$A____AAA__A['achievement']*$Yb1GA;
                            $Yb1GA=$A___A_____A-$Yb1GB;
                            unset($Yb1tIGB);
                            $Yb1tIGB=$Yb1GA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGB;
                            $A___A_____A=$Yb1tIGA;
                            $Yb1nWGC=$A___A_____A;
                        }
                        $Yb15i=$Yb15i+1;
                        goto L74131;
                    }
                    L75296:
                    $Yb1GA=$A____A_A_AA+max(0,round($A___A_____A,2));
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A____A_A_AA=$Yb1tIGA;
                    $Yb1nWGA=$A____A_A_AA;
                    goto L82624;
                }
                $Yb1GA=20*3;
                $Yb1GB=$Yb1GA+264;
                $Yb1GC=$Yb1OiRy544==$Yb1GB;
                if(!($Yb1GC))goto L82624;
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($A____A_AA__['id']);
                $A___A____AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A___A____AA['users'];
                $A___A___A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A____A_AA__;
                $A___A___A__[]=$Yb1tIGA;
                $Yb1U=empty($A___A___A__);
                if ($Yb1U) {
                    return 0;
                }
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A___A___A_A=$Yb1tIGA;
                unset($Yb1Ec6);
                $Yb1Ec6=array();
                foreach($A___A___A__ as $A____A_A__A=>$A____A_A_A_){$Yb1Ec6[$A____A_A__A]=$A____A_A_A_;};
                $Yb16i=0;
                L76531:
                $Yb1GA=$Yb16i<count($Yb1Ec6);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec6);
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A____A_A__A[$Yb16i];
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec6[$A____A_A__A];
                    $A____A_A_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A____A_A_A_['id'];
                    $A___A___A_A[]=$Yb1tIGA;
                    $Yb16i=$Yb16i+1;
                    goto L76531;
                }
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A___A___AA_=$Yb1tIGA;
                unset($Yb1Ec7);
                $Yb1Ec7=array();
                foreach($A___A___A__ as $A____A_A__A=>$A____A_A_A_){$Yb1Ec7[$A____A_A__A]=$A____A_A_A_;};
                $Yb17i=0;
                L77409:
                $Yb1GA=$Yb17i<count($Yb1Ec7);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec7);
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A____A_A__A[$Yb17i];
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec7[$A____A_A__A];
                    $A____A_A_A_=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$A___A___A_A;
                    $Yb1vPvPvPGA="%-" . $A____A_A_A_['id'];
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
                    $A___A___AAA=$Yb1tIGA;
                    $Yb1GA=$A___A___AAA==0;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A____A_A_A_;
                        $A___A___AA_[]=$Yb1tIGA;
                    }
                    $Yb17i=$Yb17i+1;
                    goto L77409;
                }
                $Yb1U=empty($A___A___AA_);
                if ($Yb1U) {
                    return 0;
                }
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A___A__A___=$Yb1tIGA;
                unset($Yb1Ec8);
                $Yb1Ec8=array();
                foreach($A___A___AA_ as $A____A_A__A=>$A____A_A_A_){$Yb1Ec8[$A____A_A__A]=$A____A_A_A_;};
                $Yb18i=0;
                L79441:
                $Yb1GA=$Yb18i<count($Yb1Ec8);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec8);
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A____A_A__A[$Yb18i];
                    $A____A_A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec8[$A____A_A__A];
                    $A____A_A_A_=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=self::getManageCommissionItemData($A____A_A_A_,$A____A_AA_A,$A____A_AAA_,$A____A_A___,$Yb1zAvPGA,$A____AA____);
                    $A___A__A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_merge($A___A__A___,$A___A__A__A);
                    $A___A__A___=$Yb1tIGA;
                    $Yb18i=$Yb18i+1;
                    goto L79441;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoLevel::getLevels(1);
                $A___A__A_A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $A____A_A_AA=$Yb1tIGA;
                unset($Yb1Ec9);
                $Yb1Ec9=array();
                foreach($A___A___A__ as $A____A_A__A=>$A____A_A_A_){$Yb1Ec9[$A____A_A__A]=$A____A_A_A_;};
                $Yb19i=0;
                L80617:
                $Yb1GA=$Yb19i<count($Yb1Ec9);
                if(!($Yb1GA))goto L82624;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec9);
                $A____A_A__A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A____A_A__A[$Yb19i];
                $A____A_A__A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec9[$A____A_A__A];
                $A____A_A_A_=$Yb1tIGA;
                $Yb1vPGA='u' . $A____A_A_A_['id'];
                unset($Yb1tIGB);
                $Yb1tIGB=$A___A__A___[$Yb1vPGA];
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A__A__A=$Yb1tIGA;
                $Yb1GA=(float)$A___A__A__A['reward_money'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A__A_AA=$Yb1tIGA;
                $Yb1GA=(float)$A___A__A__A['reward'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A____A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=self::getManageCommissionItemMoney($A____A_A_A_,$A___A__A_AA,$A___A____A_,$A___A__A___);
                $A___A__AA__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A___A__AA__;
                $A___A__A__A['money']=$Yb1tIGA;
                $Yb1vPGA='u' . $A____A_A_A_['id'];
                unset($Yb1tIGB);
                $Yb1tIGB=$A___A__A__A;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A__A___[$Yb1vPGA]=$Yb1tIGA;
                $Yb1GA=$A___A__AA_A==$A____A_A_A_['id'];
                if ($Yb1GA) {
                    $Yb1GA=$A____A_A_AA+$A___A__AA__;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A____A_A_AA=$Yb1tIGA;
                    $Yb1nWGA=$A____A_A_AA;
                }
                $Yb19i=$Yb19i+1;
                goto L80617;
            }
            L82624:
            $Yb11i=$Yb11i+1;
            goto L58646;
        }
        return $A____A_A_AA;
}public static function getManageCommissionItemMoney($A___A_A__AA,$A___A_A_A__,$A___A_A_A_A,$A___A_A_AA_,$A___A_A_AAA=true)
{
        $__xend_args=array($A___A_A__AA,$A___A_A_A__,$A___A_A_A_A,$A___A_A_AA_,$A___A_A_AAA)+func_get_args();
        $A___A_A__AA=$__xend_args[0];
        $A___A_A_A__=$__xend_args[1];
        $A___A_A_A_A=$__xend_args[2];
        $A___A_A_AA_=$__xend_args[3];
        $A___A_A_AAA=$__xend_args[4];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A___A__AAA_=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$A___A_A__AA['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
        $A___A__AAAA=$Yb1tIGA;
        if (empty($A___A__AAAA)) {
            return $A___A_A_A__;
        }
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A___A__AAAA as $A___A_A____=>$A___A_A___A){$Yb1Ec1[$A___A_A____]=$A___A_A___A;};
        $Yb11i=0;
        L83830:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A___A_A____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A___A_A____[$Yb11i];
            $A___A_A____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A___A_A____];
            $A___A_A___A=$Yb1tIGA;
            $Yb1vPGA='u' . $A___A_A___A['id'];
            unset($Yb1tIGB);
            $Yb1tIGB=$A___A_A_AA_[$Yb1vPGA];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A___A_A__A_=$Yb1tIGA;
            $Yb1GA=!empty($A___A_A__A_);
            if ($Yb1GA) {
                $Yb1GA=$A___A_A__A_['reward']==$A___A_A_A_A;
                if ($Yb1GA) {
                    if(!($A___A_A_AAA))goto L85942;
                    $Yb1GA=$A___A_A_A__-$A___A_A__A_['reward_money'];
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A___A_A_A__=$Yb1tIGA;
                    $Yb1nWGA=$A___A_A_A__;
                    goto L85942;
                }
                $Yb1GA=$A___A_A_A__-$A___A_A__A_['reward_money'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A_A_A__=$Yb1tIGA;
                $Yb1nWGA=$A___A_A_A__;
                L85942:
                unset($Yb1tIGA);
                $Yb1tIGA=self::getManageCommissionItemMoney($A___A_A___A,$A___A_A_A__,$A___A_A__A_['reward'],$A___A_A_AA_,false);
                $A___A_A_A__=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L83830;
        }
        return $A___A_A_A__;
}public static function getManageCommissionItemData($A___AA_A_A_,$A___AA_A_AA,$A___AA_AA__,$A___AA_AA_A,$A___AA_AAA_=[],$A___AA_AAAA=[])
{
        $__xend_args=array($A___AA_A_A_,$A___AA_A_AA,$A___AA_AA__,$A___AA_AA_A,$A___AA_AAA_,$A___AA_AAAA)+func_get_args();
        $A___AA_A_A_=$__xend_args[0];
        $A___AA_A_AA=$__xend_args[1];
        $A___AA_AA__=$__xend_args[2];
        $A___AA_AA_A=$__xend_args[3];
        $A___AA_AAA_=$__xend_args[4];
        $A___AA_AAAA=$__xend_args[5];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A___A_AA___=$Yb1tIGA;
        $Yb1GA=$A___A_AA___['status']!=1;
        if ($Yb1GA) {
            return $A___AA_AAA_;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A___A_AA___['manage_remove_daqu'];
        $A___A_AA__A=$Yb1tIGA;
        $Yb1U=empty($A___AA_AAAA);
        if ($Yb1U) {
            return $A___AA_AAA_;
        }
        $Yb1GA=!is_array($A___AA_A_A_);
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['id']=$A___AA_A_A_;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->find();
            $A___AA_A_A_=$Yb1tIGA;
        }
        $Yb1U=empty($A___AA_A_A_);
        if ($Yb1U) {
            return $A___AA_AAA_;
        }
        $Yb1GC=(bool)empty($A___AA_AAAA['user']);
        if (!$Yb1GC) {
            $Yb1GA=!empty($A___AA_AAAA['user']);
            $Yb1GB=(bool)$Yb1GA;
            if ($Yb1GB) {
                $Yb1GB=(bool)in_array($A___AA_A_A_['id'],$A___AA_AAAA['user']);
            }
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GG=(bool)$Yb1GC;
        if ($Yb1GG) {
            $Yb1GF=(bool)empty($A___AA_AAAA['level']);
            if (!$Yb1GF) {
                $Yb1GD=!empty($A___AA_AAAA['level']);
                $Yb1GE=(bool)$Yb1GD;
                if ($Yb1GE) {
                    $Yb1GE=(bool)in_array($A___AA_A_A_['level'],$A___AA_AAAA['level']);
                }
                $Yb1GF=(bool)$Yb1GE;
            }
            $Yb1GG=(bool)$Yb1GF;
        }
        $Yb1GI=(bool)$Yb1GG;
        if ($Yb1GI) {
            $Yb1GH=$A___AA_A_A_['is_distributor']==1;
            $Yb1GI=(bool)$Yb1GH;
        }
        $Yb1GK=(bool)$Yb1GI;
        if ($Yb1GK) {
            $Yb1GJ=$A___AA_A_A_['distributor_status']==1;
            $Yb1GK=(bool)$Yb1GJ;
        }
        if ($Yb1GK) {
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($A___AA_A_A_['id']);
            $A___A_AA_A_=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A___A_AA_AA=$Yb1tIGA;
            $Yb1GA=!empty($A___A_AA_A_);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A___A_AA_A_['ids'];
                $A___A_AA_AA=$Yb1tIGA;
            }
            $Yb1GA=$A___A_AA___['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A___AA_A_A_['id'];
                $A___A_AA_AA[]=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=self::getGoodsIds();
            $A___A_AAA__=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A___A_AA_AA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='in';
            $Yb1zAvPvPGB[]=$A___A_AAA__;
            $Yb1zAvPvPGC=array();
            $Yb1zAvPvPGC[]='>';
            $Yb1zAvPvPGC[]=$A___AA_A_AA;
            $Yb1zAvPGD=array();
            $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
            $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
            $Yb1zAvPvPGE=array();
            $Yb1zAvPvPGE[]='<';
            $Yb1zAvPvPGE[]=$A___AA_AA__;
            $Yb1zAvPGF=array();
            $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$A___AA_A_A_['id']);
            $A___A_AAA_A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A___A_AA_AA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='in';
            $Yb1zAvPvPGB[]=$A___A_AAA__;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['og.goods_id']=$Yb1zAvPvPGB;
            $Yb1zAvPGD=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$A___AA_A_A_['id']);
            $A___A_AAAA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A___A_AAAAA=$Yb1tIGA;
            $Yb1GA=$A___A_AAA_A>0;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A___A_AA__A==1;
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['sup_uid']=$A___AA_A_A_['id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
                $A___AA_____=$Yb1tIGA;
                $Yb1GA=!empty($A___AA_____);
                if(!($Yb1GA))goto L94435;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($A___AA_____ as $A___AA____A=>$A___AA___A_){$Yb1Ec1[$A___AA____A]=$A___AA___A_;};
                $Yb11i=0;
                L92243:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L94435;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A___AA____A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A___AA____A[$Yb11i];
                $A___AA____A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A___AA____A];
                $A___AA___A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($A___AA___A_['id']);
                $A___A_AA_A_=$Yb1tIGA;
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A___AA___AA=$Yb1tIGA;
                $Yb1GA=!empty($A___A_AA_A_);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A___A_AA_A_['ids'];
                    $A___AA___AA=$Yb1tIGA;
                }
                $Yb1GA=$A___A_AA___['selfbuy_achievement']==1;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A___AA___A_['id'];
                    $A___AA___AA[]=$Yb1tIGA;
                }
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$A___AA___AA;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='in';
                $Yb1zAvPvPGB[]=$A___A_AAA__;
                $Yb1zAvPvPGC=array();
                $Yb1zAvPvPGC[]='>';
                $Yb1zAvPvPGC[]=$A___AA_A_AA;
                $Yb1zAvPGD=array();
                $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGD['og.goods_id']=$Yb1zAvPvPGB;
                $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
                $Yb1zAvPvPGE=array();
                $Yb1zAvPvPGE[]='<';
                $Yb1zAvPvPGE[]=$A___AA_AA__;
                $Yb1zAvPGF=array();
                $Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGF,$A___AA___A_['id']);
                $A___AA__A__=$Yb1tIGA;
                $Yb1GA=$A___AA__A__>$A___A_AAAAA;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A___AA__A__;
                    $A___A_AAAAA=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L92243;
            }
            L94435:
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A___AA__A_A=$Yb1tIGA;
            $Yb1GA=$A___A_AAA_A-$A___A_AAAAA;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A___AA__AA_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A___AA_AAAA['list'] as $A___AA____A=>$A___AA___A_){$Yb1Ec1[$A___AA____A]=$A___AA___A_;};
            $Yb11i=0;
            L94819:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A___AA____A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A___AA____A[$Yb11i];
                $A___AA____A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A___AA____A];
                $A___AA___A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($A___AA___A_['achievement']);
                $A___AA__AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($A___AA___A_['total_achievement']);
                $A___AA_A___=$Yb1tIGA;
                $Yb1GA=$A___AA__AAA>0;
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=$A___AA__AA_>=$A___AA__AAA;
                    $Yb1GC=(bool)$Yb1GB;
                }
                $Yb1GE=(bool)$Yb1GC;
                if ($Yb1GE) {
                    $Yb1GD=$A___A_AAAA_>=$A___AA_A___;
                    $Yb1GE=(bool)$Yb1GD;
                }
                if ($Yb1GE) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=floatval($A___AA___A_['reward']);
                    $A___AA__A_A=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L94819;
            }
            $Yb1GA=$A___AA__A_A>0;
            if(!($Yb1GA))goto L96855;
            $Yb1GA=$A___AA__A_A/100;
            $Yb1GB=$Yb1GA*$A___AA__AA_;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A___AA_A__A=$Yb1tIGA;
            $Yb1vPGA='u' . $A___AA_A_A_['id'];
            $Yb1zAGA=array();
            $Yb1zAGA['reward']=$A___AA__A_A;
            $Yb1zAGA['reward_money']=$A___AA_A__A;
            $Yb1zAGA['manage_achievement']=$A___AA__AA_;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1zAGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A___AA_AAA_[$Yb1vPGA]=$Yb1tIGA;
        }
        L96855:
        $Yb1GA=!empty($A___AA_A_A_['sup_uid']);
        if ($Yb1GA) {
            $Yb1GiWg=self::getManageCommissionItemData($A___AA_A_A_['sup_uid'],$A___AA_A_AA,$A___AA_AA__,$A___AA_AA_A,$A___AA_AAA_,$A___AA_AAAA);
            return $Yb1GiWg;
        }
        return $A___AA_AAA_;
}
}
