<?php
// decompiled from DirectpushAchievement.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;
class DirectpushAchievement extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($BbbtIGK);
        $BbbtIGK=$_W['base'];
        $A_A____AA=$BbbtIGK;
        if (empty($A_A____AA)) {
            unset($BbbtIGK);
            $BbbtIGK=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A____AA=$BbbtIGK;
        }
        if (!in_array('directpush_achievement',(array)$A_A____AA['pay_plugin'])) {
            $BbbzAGK=array();
            return $BbbzAGK;
        }
        return ($A_A____AA['fenxiao'] ?? null);
}public static function setDirectpushAchievementRewardCommission($A_A_AA_A_)
{
        $__xend_args=array($A_A_AA_A_)+func_get_args();
        $A_A_AA_A_=$__xend_args[0];
        $BbbBuEt23=array();
        $BbbBuEt23[]=12;
        $BbbBuEt23[]=17;
        $BbbBuEt23[]=20;
        $BbbBuEt23[]=20;
        $BbbBuEt23[]=4;
        unset($BbbtIGK);
        $BbbtIGK=self::getSet();
        $A_A___A__=$BbbtIGK;
        $BbbGK=$A_A___A__['is_directpush_achievement']!=1;
        $BbbGL=(bool)$BbbGK;
        $BbbGM=!$BbbGL;
        if ($BbbGM) {
            $BbbGL=(bool)empty($A_A___A__['directpush_achievement']);
        }
        if ($BbbGL) {
            return false;
        }
        unset($BbbtIGK);
        $BbbtIGK=$A_A___A__['directpush_achievement'];
        $A_A___A_A=$BbbtIGK;
        unset($BbbtIGK);
        $BbbtIGK=User::getInfo($A_A_AA_A_);
        $A_A___AA_=$BbbtIGK;
        $BbbGK=(bool)empty($A_A___AA_);
        $BbbGL=!$BbbGK;
        if ($BbbGL) {
            $BbbGK=(bool)empty($A_A___AA_['sup_uid']);
        }
        if ($BbbGK) {
            return false;
        }
        unset($BbbtIGK);
        $BbbtIGK=$A_A___A__['directpush_achievement_level'];
        $A_A___AAA=$BbbtIGK;
        $BbbzAGK=array();
        $BbbzAGK['uniacid']=UNIACID;
        $BbbzAGK['id']=$A_A___AA_['sup_uid'];
        $BbbzAGK['is_distributor']=1;
        $BbbzAGK['distributor_status']=1;
        $BbbzAGK['status']=1;
        unset($BbbtIGK);
        $BbbtIGK=$BbbzAGK;
        $A_A__A___=$BbbtIGK;
        $BbbGK=!empty($A_A___AAA);
        if ($BbbGK) {
            $BbbzAGK=array();
            $BbbzAGK[]='in';
            $BbbzAGK[]=$A_A___AAA;
            unset($BbbtIGK);
            $BbbtIGK=$BbbzAGK;
            $A_A__A___['level']=$BbbtIGK;
        }
        unset($BbbtIGK);
        $BbbtIGK=Db::name("bbfx_user")->where($A_A__A___)->field("id")->select();
        $A_A__A__A=$BbbtIGK;
        $BbbU=empty($A_A__A__A);
        if ($BbbU) {
            return false;
        }
        unset($BbbEc1);
        $BbbEc1=array();
        foreach($A_A__A__A as $A_A__A_A_=>$A_A__A_AA){$BbbEc1[$A_A__A_A_]=$A_A__A_AA;};
        $Bbb1i=0;
        L3643:
        $BbbGK=$Bbb1i<count($BbbEc1);
        if ($BbbGK) {
            unset($BbbtIGK);
            $BbbtIGK=array_keys($BbbEc1);
            $A_A__A_A_=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$A_A__A_A_[$Bbb1i];
            $A_A__A_A_=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$BbbEc1[$A_A__A_A_];
            $A_A__A_AA=$BbbtIGK;
            $BbbzAvPGK=array();
            $BbbzAvPGK['uniacid']=UNIACID;
            $BbbzAvPGK['sup_uid']=$A_A__A_AA['id'];
            unset($BbbtIGK);
            $BbbtIGK=Db::name("bbfx_user")->where($BbbzAvPGK)->field("id")->select();
            $A_A__AA__=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=array_column($A_A__AA__,'id');
            $A_A__AA_A=$BbbtIGK;
            $BbbzAvPvPvPGK=array();
            $BbbzAvPvPvPGK[]='in';
            $BbbzAvPvPvPGK[]=$A_A__AA_A;
            $BbbzAvPvPGL=array();
            $BbbzAvPvPGL['o.user_id']=$BbbzAvPvPvPGK;
            unset($BbbtIGK);
            $BbbtIGK=round(Order::getAchievement($BbbzAvPvPGL),2);
            $A_A__AAA_=$BbbtIGK;
            $BbbGK=$A_A__AAA_<=0;
            if ($BbbGK) {
                unset($BbbEc2);
                $BbbEc2=array();
                foreach($A_A___A_A as $A_A__AAAA=>$A_A_A____){$BbbEc2[$A_A__AAAA]=$A_A_A____;};
                $Bbb2i=0;
                L5433:
                $BbbGK=$Bbb2i<count($BbbEc2);
                $BbbOiRy64=8011;
                if ($BbbGK) {
                    $BbbOiRy64=$BbbBuEt23[1]*$BbbBuEt23[1];
                }
                $BbbGK=18*11;
                $BbbGL=$BbbGK+91;
                $BbbGM=$BbbOiRy64==$BbbGL;
                if(!($BbbGM))goto L11765;
                unset($BbbtIGK);
                $BbbtIGK=array_keys($BbbEc2);
                $A_A__AAAA=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$A_A__AAAA[$Bbb2i];
                $A_A__AAAA=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$BbbEc2[$A_A__AAAA];
                $A_A_A____=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=intval($A_A_A____['achievement']);
                $A_A_A___A=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=round($A_A_A____['reward'],2);
                $A_A_A__A_=$BbbtIGK;
                $BbbGK=$A_A_A___A>=0;
                $BbbGM=(bool)$BbbGK;
                if ($BbbGM) {
                    $BbbGL=$A_A_A__A_>0;
                    $BbbGM=(bool)$BbbGL;
                }
                if ($BbbGM) {
                    $BbbGK=$A_A_A___A>=0;
                    $BbbGM=(bool)$BbbGK;
                    if ($BbbGM) {
                        $BbbGL=$A_A_A__A_>0;
                        $BbbGM=(bool)$BbbGL;
                    }
                    $BbbGO=(bool)$BbbGM;
                    if ($BbbGO) {
                        $BbbGN=$A_A__AAA_>=$A_A_A___A;
                        $BbbGO=(bool)$BbbGN;
                    }
                    if(!($BbbGO))goto L11719;
                    unset($BbbtIGK);
                    $BbbtIGK=$A_A_A__A_;
                    $A_A_A__AA=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=$A_A__AAAA;
                    $A_A_A_A__=$BbbtIGK;
                    $BbbGK=$A_A_A__AA>0;
                    if(!($BbbGK))goto L11719;
                    $BbbzAGK=array();
                    $BbbzAGK["uniacid"]=UNIACID;
                    $BbbzAGK["user_id"]=$A_A__A_AA['id'];
                    $BbbzAGK["order_id"]=0;
                    $BbbzAGK["og_id"]=0;
                    $BbbzAGK["goods_id"]=0;
                    $BbbzAGK["xd_uid"]=0;
                    $BbbzAGK["money"]=$A_A_A__AA;
                    $BbbzAGK["type"]=23;
                    $BbbzAGK["level"]=$A_A_A_A__;
                    $BbbzAGK["is_daozhang"]=1;
                    $BbbzAGK["status"]=1;
                    $BbbzAGK["dztime"]=time();
                    $BbbzAGK["createtime"]=time();
                    unset($BbbtIGK);
                    $BbbtIGK=$BbbzAGK;
                    $A_A_A_A_A=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=Fenxiao::is_existenceCommission($A_A_A_A_A['order_id'],$A_A_A_A_A['og_id'],$A_A_A_A_A['type'],$A_A_A_A_A['user_id'],$A_A_A_A_A['level']);
                    $A_A_A_AA_=$BbbtIGK;
                    $BbbU=empty($A_A_A_AA_);
                    if(!($BbbU))goto L11719;
                    unset($BbbtIGK);
                    $BbbtIGK=Db::name("bbfx_fenxiao_order")->insertGetId($A_A_A_A_A);
                    $A_A_A_AAA=$BbbtIGK;
                    if(!($A_A_A_AAA))goto L11719;
                    unset($BbbtIGK);
                    $BbbtIGK=$A_A_A_A_A;
                    $A_A_AA___=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=$A_A_A_AAA;
                    $A_A_AA___['id']=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=Fenxiao::getTypeText($A_A__A_AA['type']);
                    $A_A_AA__A=$BbbtIGK;
                    $BbbU=empty($A_A_AA__A);
                    if ($BbbU) {
                        unset($BbbtIGK);
                        $BbbtIGK="直推业绩奖";
                        $A_A_AA__A=$BbbtIGK;
                    }
                    \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_AA___['user_id'],$A_A_A__AA,$A_A_AA___['type'],$A_A_AA__A,$A_A_AA___);
                }
                L11719:
                $Bbb2i=$Bbb2i+1;
                goto L5433;
            }
            L11765:
            $Bbb1i=$Bbb1i+1;
            goto L3643;
        }
        return;
}
}
