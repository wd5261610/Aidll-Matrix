<?php
// decompiled from FenxiaoCommon.php.decrypted.php
namespace app\common\model\bbfxshop;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Management;use app\common\model\bbfxshop\Order;use think\Db;
class FenxiaoCommon{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $AA_A_A_AA_A=$Yb1tIGA;
        if (empty($AA_A_A_AA_A)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_A_A_AA_A=$Yb1tIGA;
        }
        if (!in_array('fenxiao',(array)$AA_A_A_AA_A['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['agent'];
        $AA_A_A_AA_A['fenxiao']['agent']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['chaoyue'];
        $AA_A_A_AA_A['fenxiao']['chaoyue']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['npingji'];
        $AA_A_A_AA_A['fenxiao']['npingji']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['pyramid'];
        $AA_A_A_AA_A['fenxiao']['pyramid']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['leveljicha'];
        $AA_A_A_AA_A['fenxiao']['leveljicha']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['scorereward'];
        $AA_A_A_AA_A['fenxiao']['scorereward']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['merchant'];
        $AA_A_A_AA_A['fenxiao']['merchant']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['merchant'];
        $AA_A_A_AA_A['fenxiao']['merchant']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['abonus'];
        $AA_A_A_AA_A['fenxiao']['abonus']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A['pingji'];
        $AA_A_A_AA_A['fenxiao']['pingji']=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_A_A_AA_A;
        $AA_A_A_AA_A['fenxiao']['base']=$Yb1tIGA;
        return ($AA_A_A_AA_A['fenxiao'] ?? null);
}public static function getLevelUser1($AA_A_AA____,$AA_A_AA___A="")
{
        $__xend_args=array($AA_A_AA____,$AA_A_AA___A)+func_get_args();
        $AA_A_AA____=$__xend_args[0];
        $AA_A_AA___A=$__xend_args[1];
        if (empty($AA_A_AA___A)) {
            unset($Yb1tIGA);
            $Yb1tIGA='id,openid,avatar,nickname,mobile,is_distributor,distributor_status,level,status,sup_uid,createtime,become_distributor_time,createtime,last_login_time';
            $AA_A_AA___A=$Yb1tIGA;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$AA_A_AA____;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->order("createtime desc")->field($AA_A_AA___A)->select();
        $AA_A_A_AAA_=$Yb1tIGA;
        $Yb1GA=!empty($AA_A_A_AAA_);
        if (!($Yb1GA)) {
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA_A_A_AAA_ as &$AA_A_A_AAAA){$Yb1Ec1[]=&$AA_A_A_AAAA;};
            if (is_array($AA_A_A_AAA_)) {
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1;
                $AA_A_A_AAA_=&$Yb1tIGA;
            }
            $Yb11i=0;
            L4009:
            if ($Yb11i<count($Yb1Ec1)) {
                $Yb11Key=array_keys($Yb1Ec1);
                $Yb11Key=$Yb11Key[$Yb11i];
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1[$Yb11Key];
                $AA_A_A_AAAA=&$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=cdnurl($AA_A_A_AAAA['avatar']);
                $AA_A_A_AAAA['avatar']=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L4009;
            }
            unset($AA_A_A_AAAA);
        } else {
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA_A_A_AAA_=$Yb1tIGA;
        }
        return $AA_A_A_AAA_;
}public static function getAllDown($AA_A_AAA_AA,$AA_A_AAAA__=[],$AA_A_AAAA_A="")
{
        $__xend_args=array($AA_A_AAA_AA,$AA_A_AAAA__,$AA_A_AAAA_A)+func_get_args();
        $AA_A_AAA_AA=$__xend_args[0];
        $AA_A_AAAA__=$__xend_args[1];
        $AA_A_AAAA_A=$__xend_args[2];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_A_AA__A_=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_A_AA__AA=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_A_AA_A__=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_A_AA_A_A=$Yb1tIGA;
        $Yb1GA=(int)$AA_A_AAA_AA;
        unset($Yb1tIGB);
        $Yb1tIGB=$Yb1GA;
        $AA_A_AA_AA_=$Yb1tIGB;
        $Yb1GA=$AA_A_AA_AA_==0;
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['openid']=$AA_A_AAA_AA;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB[]='id';
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field($Yb1zAvPGB)->find();
            $AA_A_AA_AAA=$Yb1tIGA;
            $Yb1GA=!empty($AA_A_AA_AAA);
            if(!($Yb1GA))goto L5965;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_A_AA_AAA['id'];
            $AA_A_AA_AA_=$Yb1tIGA;
        }
        L5965:
        if (empty($AA_A_AAAA_A)) {
            unset($Yb1tIGA);
            $Yb1tIGA='id,openid,avatar,nickname,mobile,is_distributor,distributor_status,level,status,sup_uid,createtime,become_distributor_time,createtime,last_login_time';
            $AA_A_AAAA_A=$Yb1tIGA;
        }
        $Yb1GA=$AA_A_AA_AA_>0;
        if ($Yb1GA) {
            $Yb1GA=$AA_A_AA__A_['achievement_jisuan']==1;
            $Yb1GM=(bool)$Yb1GA;
            if ($Yb1GM) {
                $Yb1GB=$AA_A_AA__A_['transfer_mode']==1;
                $Yb1GD=(bool)$Yb1GB;
                if (!$Yb1GD) {
                    $Yb1GC=$AA_A_AA__A_['yies_mode']==1;
                    $Yb1GD=(bool)$Yb1GC;
                }
                $Yb1GF=(bool)$Yb1GD;
                if (!$Yb1GF) {
                    $Yb1GE=$AA_A_AA__A_['base']['double_track']['status']==1;
                    $Yb1GF=(bool)$Yb1GE;
                }
                $Yb1GH=(bool)$Yb1GF;
                if (!$Yb1GH) {
                    $Yb1GG=$AA_A_AA__A_['base']['sconnection']['status']==1;
                    $Yb1GH=(bool)$Yb1GG;
                }
                $Yb1GJ=(bool)$Yb1GH;
                if (!$Yb1GJ) {
                    $Yb1GI=$AA_A_AA__A_['base']['pyramid']['status']==1;
                    $Yb1GJ=(bool)$Yb1GI;
                }
                $Yb1GL=(bool)$Yb1GJ;
                if (!$Yb1GL) {
                    $Yb1GK=$AA_A_AA__A_['base']['repurchase_jiandan']['status']==1;
                    $Yb1GL=(bool)$Yb1GK;
                }
                $Yb1GM=(bool)$Yb1GL;
            }
            if ($Yb1GM) {
                $Yb1vPvPGA="%-" . $AA_A_AA_AA_;
                $Yb1vPvPGB=$Yb1vPvPGA . "-%";
                $Yb1zAvPGA=array();
                $Yb1zAvPGA[]='like';
                $Yb1zAvPGA[]=$Yb1vPvPGB;
                $Yb1zAGB=array();
                $Yb1zAGB['uniacid']=UNIACID;
                $Yb1zAGB['o_sup_path']=$Yb1zAvPGA;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1zAGB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $AA_A_AAA___=$Yb1tIGA;
                goto L8851;
            }
            $Yb1vPvPGA="%-" . $AA_A_AA_AA_;
            $Yb1vPvPGB=$Yb1vPvPGA . "-%";
            $Yb1zAvPGA=array();
            $Yb1zAvPGA[]='like';
            $Yb1zAvPGA[]=$Yb1vPvPGB;
            $Yb1zAGB=array();
            $Yb1zAGB['uniacid']=UNIACID;
            $Yb1zAGB['sup_path']=$Yb1zAvPGA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1zAGB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA_A_AAA___=$Yb1tIGA;
            L8851:
            $Yb1GA=!empty($AA_A_AAAA__);
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA[]='not in';
                $Yb1zAGA[]=$AA_A_AAAA__;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA_A_AAA___['level']=$Yb1tIGA;
            }
            $Yb1GA=$AA_A_AA__A_['team_tongji']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $AA_A_AAA___['is_distributor']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $AA_A_AAA___['distributor_status']=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($AA_A_AAA___)->field($AA_A_AAAA_A)->select();
            $AA_A_AAA__A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA_A_AAA__A as $AA_A_AAA_A_){$Yb1Ec1[]=$AA_A_AAA_A_;};
            $Yb11i=0;
            L9700:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L10290;
            $Yb11Key=array_keys($Yb1Ec1);
            $Yb11Key=$Yb11Key[$Yb11i];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$Yb11Key];
            $AA_A_AAA_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_A_AAA_A_['id'];
            $AA_A_AA__AA[]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_A_AAA_A_['openid'];
            $AA_A_AA_A__[]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_A_AAA_A_;
            $AA_A_AA_A_A[$AA_A_AAA_A_['id']]=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L9700;
        }
        L10290:
        $Yb1zAGA=array();
        $Yb1zAGA['ids']=$AA_A_AA__AA;
        $Yb1zAGA['openids']=$AA_A_AA_A__;
        $Yb1zAGA['users']=$AA_A_AA_A_A;
        return $Yb1zAGA;
}public static function getAllDownUser($AA_AA___A__,$AA_AA___A_A=['id'])
{
        $__xend_args=array($AA_AA___A__,$AA_AA___A_A)+func_get_args();
        $AA_AA___A__=$__xend_args[0];
        $AA_AA___A_A=$__xend_args[1];
        $Yb1U=empty($AA_AA___A__);
        if ($Yb1U) {
            return false;
        }
        $Yb1GA=(int)$AA_AA___A__;
        unset($Yb1tIGB);
        $Yb1tIGB=$Yb1GA;
        $AA_A_AAAAA_=$Yb1tIGB;
        $Yb1U=is_array($AA_AA___A_A);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=implode(",",$AA_AA___A_A);
            $AA_A_AAAAAA=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AA___A_A;
            $AA_A_AAAAAA=$Yb1tIGA;
        }
        $Yb1GA=$AA_A_AAAAA_==0;
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['openid']=$AA_AA___A__;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field($AA_A_AAAAAA)->find();
            $AA_AA______=$Yb1tIGA;
            if (empty($AA_AA______)) {
                return false;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AA______['id'];
            $AA_A_AAAAA_=$Yb1tIGA;
        }
        $Yb1vPvPvPGA="%-" . $AA_A_AAAAA_;
        $Yb1vPvPvPGB=$Yb1vPvPvPGA . "-%";
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='like';
        $Yb1zAvPvPGA[]=$Yb1vPvPvPGB;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['sup_path']=$Yb1zAvPvPGA;
        unset($Yb1tIGC);
        $Yb1tIGC=Db::name("bbfx_user")->where($Yb1zAvPGB)->field($AA_A_AAAAAA)->select();
        $AA_AA_____A=$Yb1tIGC;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_AA____A_=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA_AA_____A as $AA_AA____AA){$Yb1Ec1[]=$AA_AA____AA;};
        $Yb11i=0;
        L12985:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            $Yb11Key=array_keys($Yb1Ec1);
            $Yb11Key=$Yb11Key[$Yb11i];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$Yb11Key];
            $AA_AA____AA=$Yb1tIGA;
            $Yb1U=is_array($AA_AA___A_A);
            if (!($Yb1U)) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_AA____AA;
                $AA_AA____A_[]=$Yb1tIGA;
            } else {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_AA____AA[$AA_AA___A_A];
                $AA_AA____A_[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L12985;
        }
        return $AA_AA____A_;
}public static function getAllthreedown($AA_AA__AAAA)
{
        $__xend_args=array($AA_AA__AAAA)+func_get_args();
        $AA_AA__AAAA=$__xend_args[0];
        $Yb1GA=!$AA_AA__AAAA;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_AA___AA_=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA_AA___AAA=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA["uniacid"]=UNIACID;
        $Yb1zAvPGA["sup_uid"]=$AA_AA__AAAA;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB[]="id";
        $Yb1zAvPGB[]="nickname";
        $Yb1zAvPGB[]="avatar";
        $Yb1zAvPGB[]="sup_uid";
        $Yb1zAvPGB[]="createtime";
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field($Yb1zAvPGB)->select();
        $AA_AA__A___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=intval($AA_AA___AA_['level']);
        $AA_AA__A__A=$Yb1tIGA;
        if ($AA_AA__A___) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AA__A___;
            $AA_AA___AAA=$Yb1tIGA;
        }
        $Yb1GA=$AA_AA__A__A>=2;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA_AA__A_A_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA_AA__A___ as &$AA_AA__A_AA){$Yb1Ec1[]=&$AA_AA__A_AA;};
            $Yb1U=is_array($AA_AA__A___);
            if ($Yb1U) {
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1;
                $AA_AA__A___=&$Yb1tIGA;
            }
            $Yb11i=0;
            L16648:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                $Yb11Key=array_keys($Yb1Ec1);
                $Yb11Key=$Yb11Key[$Yb11i];
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1[$Yb11Key];
                $AA_AA__A_AA=&$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_AA__A_AA['id'];
                $AA_AA__A_A_[]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $AA_AA__A_AA['level']=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L16648;
            }
            unset($AA_AA__A_AA);
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA_AA__A_A_;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB["uniacid"]=UNIACID;
            $Yb1zAvPGB["sup_uid"]=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC[]="id";
            $Yb1zAvPGC[]="nickname";
            $Yb1zAvPGC[]="avatar";
            $Yb1zAvPGC[]="sup_uid";
            $Yb1zAvPGC[]="createtime";
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field($Yb1zAvPGC)->select();
            $AA_AA__AA__=$Yb1tIGA;
            if(!($AA_AA__AA__))goto L19557;
            unset($Yb1tIGA);
            $Yb1tIGA=array_merge($AA_AA___AAA,$AA_AA__AA__);
            $AA_AA___AAA=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA_AA__AA_A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA_AA__AA__ as &$AA_AA__A_AA){$Yb1Ec1[]=&$AA_AA__A_AA;};
            $Yb1U=is_array($AA_AA__AA__);
            if ($Yb1U) {
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1;
                $AA_AA__AA__=&$Yb1tIGA;
            }
            $Yb11i=0;
            L18237:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                $Yb11Key=array_keys($Yb1Ec1);
                $Yb11Key=$Yb11Key[$Yb11i];
                unset($Yb1tIGA);
                $Yb1tIGA=&$Yb1Ec1[$Yb11Key];
                $AA_AA__A_AA=&$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_AA__A_AA['id'];
                $AA_AA__AA_A[]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=2;
                $AA_AA__A_AA['level']=$Yb1tIGA;
                $Yb11i=$Yb11i+1;
                goto L18237;
            }
            unset($AA_AA__A_AA);
            $Yb1GA=$AA_AA__A__A>=3;
            if(!($Yb1GA))goto L19557;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA_AA__AA_A;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB["uniacid"]=UNIACID;
            $Yb1zAvPGB["sup_uid"]=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC[]="id";
            $Yb1zAvPGC[]="nickname";
            $Yb1zAvPGC[]="avatar";
            $Yb1zAvPGC[]="sup_uid";
            $Yb1zAvPGC[]="createtime";
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field($Yb1zAvPGC)->select();
            $AA_AA__AAA_=$Yb1tIGA;
            if(!($AA_AA__AAA_))goto L19557;
            unset($Yb1tIGA);
            $Yb1tIGA=array_merge($AA_AA___AAA,$AA_AA__AAA_);
            $AA_AA___AAA=$Yb1tIGA;
        }
        L19557:
        return $AA_AA___AAA;
}public static function getFreezeMoneyAuth($AA_AA_A_AAA,$AA_AA_AA___=-1)
{
        $__xend_args=array($AA_AA_A_AAA,$AA_AA_AA___)+func_get_args();
        $AA_AA_A_AAA=$__xend_args[0];
        $AA_AA_AA___=$__xend_args[1];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_AA_A____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(2,intval($AA_AA_A____['transfer_num']));
        $AA_AA_A___A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(0,floatval($AA_AA_A____['fund_money']));
        $AA_AA_A__A_=$Yb1tIGA;
        $Yb1GA=$AA_AA_A____['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$AA_AA_A____['transfer_mode']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if (!$Yb1GE) {
            $Yb1GD=$AA_AA_A___A!=2;
            $Yb1GE=(bool)$Yb1GD;
        }
        $Yb1GG=(bool)$Yb1GE;
        if (!$Yb1GG) {
            $Yb1GF=$AA_AA_A__A_<=0;
            $Yb1GG=(bool)$Yb1GF;
        }
        $Yb1GI=(bool)$Yb1GG;
        if (!$Yb1GI) {
            $Yb1GH=$AA_AA_A__A_>100;
            $Yb1GI=(bool)$Yb1GH;
        }
        $Yb1GJ=(bool)$Yb1GI;
        if (!$Yb1GJ) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA[]=0;
            $Yb1zAvPGA[]=21;
            $Yb1zAvPGA[]=23;
            $Yb1GJ=(bool)in_array($AA_AA_AA___,$Yb1zAvPGA);
        }
        if ($Yb1GJ) {
            return false;
        }
        $Yb1GA=!is_array($AA_AA_A_AAA);
        if (!($Yb1GA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($AA_AA_A_AAA);
            $AA_AA_A__AA=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AA_A_AAA;
            $AA_AA_A__AA=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($AA_AA_A__AA);
        $Yb1GC=!$Yb1GB;
        if ($Yb1GC) {
            $Yb1GA=$AA_AA_A__AA['level']==0;
            $Yb1GB=(bool)$Yb1GA;
        }
        if ($Yb1GB) {
            return false;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        $Yb1zAvPGA['first_sup_uid']=$AA_AA_A__AA['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->order("become_distributor_time asc")->limit(0,$AA_AA_A___A)->field("id,level")->select();
        $AA_AA_A_A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AA_A_A_A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA_AA_A_A__ as $AA_AA_A_AA_){$Yb1Ec1[]=$AA_AA_A_AA_;};
        $Yb11i=0;
        L22874:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            $Yb11Key=array_keys($Yb1Ec1);
            $Yb11Key=$Yb11Key[$Yb11i];
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$Yb11Key];
            $AA_AA_A_AA_=$Yb1tIGA;
            $Yb1GA=$AA_AA_A_AA_['level']>0;
            if ($Yb1GA) {
                $Yb1oB14=$AA_AA_A_A_A;
                $Yb1oB15=$AA_AA_A_A_A+1;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1oB15;
                $AA_AA_A_A_A=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L22874;
        }
        $Yb1GA=$AA_AA_A_A_A>=$AA_AA_A___A;
        if ($Yb1GA) {
            return false;
        }
        return true;
}public static function getFundMoneyAuth($AA_AA_AAAAA,$AA_AAA_____=-1)
{
        $__xend_args=array($AA_AA_AAAAA,$AA_AAA_____)+func_get_args();
        $AA_AA_AAAAA=$__xend_args[0];
        $AA_AAA_____=$__xend_args[1];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_AA_AA__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(2,intval($AA_AA_AA__A['transfer_num']));
        $AA_AA_AA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=intval($AA_AA_AA__A['unlock_fund_num']);
        $AA_AA_AA_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(0,floatval($AA_AA_AA__A['fund_money']));
        $AA_AA_AAA__=$Yb1tIGA;
        $Yb1GA=$AA_AA_AA__A['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$AA_AA_AA__A['transfer_mode']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if (!$Yb1GE) {
            $Yb1GD=$AA_AA_AA_A_!=2;
            $Yb1GE=(bool)$Yb1GD;
        }
        $Yb1GG=(bool)$Yb1GE;
        if (!$Yb1GG) {
            $Yb1GF=$AA_AA_AAA__<=0;
            $Yb1GG=(bool)$Yb1GF;
        }
        $Yb1GI=(bool)$Yb1GG;
        if (!$Yb1GI) {
            $Yb1GH=$AA_AA_AAA__>100;
            $Yb1GI=(bool)$Yb1GH;
        }
        $Yb1GK=(bool)$Yb1GI;
        if (!$Yb1GK) {
            $Yb1GJ=$AA_AA_AA_AA<=0;
            $Yb1GK=(bool)$Yb1GJ;
        }
        $Yb1GL=(bool)$Yb1GK;
        if (!$Yb1GL) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA[]=0;
            $Yb1zAvPGA[]=21;
            $Yb1zAvPGA[]=23;
            $Yb1GL=(bool)in_array($AA_AAA_____,$Yb1zAvPGA);
        }
        if ($Yb1GL) {
            return false;
        }
        $Yb1GA=!is_array($AA_AA_AAAAA);
        if (!($Yb1GA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($AA_AA_AAAAA);
            $AA_AA_AAA_A=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AA_AAAAA;
            $AA_AA_AAA_A=$Yb1tIGA;
        }
        $Yb1GB=(bool)empty($AA_AA_AAA_A);
        $Yb1GC=!$Yb1GB;
        if ($Yb1GC) {
            $Yb1GA=$AA_AA_AAA_A['level']==0;
            $Yb1GB=(bool)$Yb1GA;
        }
        if ($Yb1GB) {
            return false;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=0;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['is_distributor']=1;
        $Yb1zAvPGB['distributor_status']=1;
        $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
        $Yb1zAvPGB['first_sup_uid']=$AA_AA_AAA_A['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->count();
        $AA_AA_AAAA_=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=0;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['is_distributor']=1;
        $Yb1zAvPGB['distributor_status']=1;
        $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
        $Yb1zAvPGB['sup_uid']=$AA_AA_AAA_A['id'];
        $Yb1zAvPGB['first_sup_uid']=0;
        $AA_AA_AAAA_=$AA_AA_AAAA_+Db::name("bbfx_user")->where($Yb1zAvPGB)->count();
        $Yb1nWGA=$AA_AA_AAAA_;
        $Yb1GA=$AA_AA_AAAA_>=$AA_AA_AA_AA;
        if ($Yb1GA) {
            return false;
        }
        return true;
}public static function getTypeText($AA_AAA__A__,$AA_AAA__A_A=0)
{
        $__xend_args=array($AA_AAA__A__,$AA_AAA__A_A)+func_get_args();
        $AA_AAA__A__=$__xend_args[0];
        $AA_AAA__A_A=$__xend_args[1];
        $Yb1BuEt149=array();
        $Yb1BuEt149[]=17;
        $Yb1BuEt149[]=9;
        $Yb1BuEt149[]=13;
        $Yb1BuEt149[]=10;
        $Yb1BuEt149[]=20;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_AAA____A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_AAA____A['texts'];
        $AA_AAA___A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA="未知类型";
        $AA_AAA___AA=$Yb1tIGA;
        $Yb1OiRy127=8001;
        $Yb1GA=$AA_AAA__A__==1;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==2;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[2];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==3;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[4];
            $Yb1OiRy127=4556+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==4;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[3];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==5;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+4341;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==6;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[2];
            $Yb1OiRy127=$Yb1OiRy127+4594;
            goto L37181;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA[]=7;
        $Yb1zAvPGA[]=8;
        $Yb1zAvPGA[]=9;
        $Yb1zAvPGA[]=10;
        $Yb1zAvPGA[]=12;
        $Yb1zAvPGA[]=13;
        if (in_array($AA_AAA__A__,$Yb1zAvPGA)) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[4];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==11;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[2];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==12;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=7733+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==14;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[2];
            $Yb1OiRy127=290+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==15;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[2];
            $Yb1OiRy127=$Yb1OiRy127+3731;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==16;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[1];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==17;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[0];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==19;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[4];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==20;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=2412+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==21;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[0];
            $Yb1OiRy127=2003+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==22;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[4];
            $Yb1OiRy127=6692+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==23;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[3];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==24;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[4];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==25;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[1];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==26;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[3];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==27;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[0];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==28;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[0]*$Yb1BuEt149[4];
            $Yb1OiRy127=6579+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==29;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[0];
            $Yb1OiRy127=5196+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==30;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[1];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==31;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[4];
            $Yb1OiRy127=$Yb1OiRy127+2993;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==32;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=4715+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==33;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[1];
            $Yb1OiRy127=$Yb1OiRy127+6396;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==34;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[1];
            $Yb1OiRy127=5688+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==35;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[0];
            $Yb1OiRy127=$Yb1OiRy127+5333;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==36;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+7070;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==37;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[2];
            $Yb1OiRy127=3060+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==38;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[1];
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==39;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[1];
            $Yb1OiRy127=6374+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==40;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+6206;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==41;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+6240;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==42;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[4];
            $Yb1OiRy127=5065+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==43;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[2];
            $Yb1OiRy127=$Yb1OiRy127+7625;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==44;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[1];
            $Yb1OiRy127=$Yb1OiRy127+304;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==45;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[0];
            $Yb1OiRy127=$Yb1OiRy127+4053;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==46;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[0];
            $Yb1OiRy127=$Yb1OiRy127+5107;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==47;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[1];
            $Yb1OiRy127=4744+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==48;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[4];
            $Yb1OiRy127=3919+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==49;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[0];
            $Yb1OiRy127=$Yb1OiRy127+1604;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==50;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+1511;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==51;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+5550;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==52;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[0];
            $Yb1OiRy127=$Yb1OiRy127+4365;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==53;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[4]*$Yb1BuEt149[2];
            $Yb1OiRy127=5913+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==54;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+1556;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==55;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[3]*$Yb1BuEt149[4];
            $Yb1OiRy127=$Yb1OiRy127+2777;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==56;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[3];
            $Yb1OiRy127=3842+$Yb1OiRy127;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==57;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[2]*$Yb1BuEt149[3];
            $Yb1OiRy127=$Yb1OiRy127+1271;
            goto L37181;
        }
        $Yb1GA=$AA_AAA__A__==58;
        if ($Yb1GA) {
            $Yb1OiRy127=$Yb1BuEt149[1]*$Yb1BuEt149[3];
            $Yb1OiRy127=1850+$Yb1OiRy127;
        }
        L37181:
        $Yb1GA=17*15;
        $Yb1GB=$Yb1GA+1146;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['salequota_chuhuo_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*7;
        $Yb1GB=$Yb1GA+3930;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['manabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=4*13;
        $Yb1GB=$Yb1GA+1594;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['aabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=10*5;
        $Yb1GB=$Yb1GA+4069;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['yabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*7;
        $Yb1GB=$Yb1GA+4713;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['cloud_warehouse_capital'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=17*4;
        $Yb1GB=$Yb1GA+4138;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['saward_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=18*14;
        $Yb1GB=$Yb1GA+169;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['below_welfare_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*4;
        $Yb1GB=$Yb1GA+5201;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['laddermanage_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=9*10;
        $Yb1GB=$Yb1GA+6250;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['super_maihuo_sup_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=12*5;
        $Yb1GB=$Yb1GA+120;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['paihangbang_abonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=14*10;
        $Yb1GB=$Yb1GA+7130;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['achievement_subsidy_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=12*3;
        $Yb1GB=$Yb1GA+4769;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['management_assistant_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*17;
        $Yb1GB=$Yb1GA+3091;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['chaoyue_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=19*13;
        $Yb1GB=$Yb1GA-166;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['sabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*3;
        $Yb1GB=$Yb1GA+67;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['dealer_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=20*18;
        $Yb1GB=$Yb1GA+40;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['directpush_jiandan_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=2*20;
        $Yb1GB=$Yb1GA+6992;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['appoint_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=13*8;
        $Yb1GB=$Yb1GA+13;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['repurchase_pingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=1*1;
        $Yb1GB=$Yb1GA+458;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['sgmanagement_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*17;
        $Yb1GB=$Yb1GA+13;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['ab_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*8;
        $Yb1GB=$Yb1GA+132;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission2'];
            $AA_AAA___AA=$Yb1tIGA;
            $Yb1GA=$AA_AAA__A_A==2;
            if(!($Yb1GA))goto L49752;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission2_score'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=15*3;
        $Yb1GB=$Yb1GA+45;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission1'];
            $AA_AAA___AA=$Yb1tIGA;
            $Yb1GA=$AA_AAA__A_A==2;
            if(!($Yb1GA))goto L49752;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission1_score'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*3;
        $Yb1GB=$Yb1GA+4783;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission3'];
            $AA_AAA___AA=$Yb1tIGA;
            $Yb1GA=$AA_AAA__A_A==2;
            if(!($Yb1GA))goto L49752;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['commission3_score'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*10;
        $Yb1GB=$Yb1GA-30;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['jc_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*20;
        $Yb1GB=$Yb1GA+4351;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['jd_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*10;
        $Yb1GB=$Yb1GA+4614;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['pj_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=3*17;
        $Yb1GB=$Yb1GA+118;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['agent_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=12*13;
        $Yb1GB=$Yb1GA+7667;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['contribute_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*10;
        $Yb1GB=$Yb1GA+3701;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['management_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=3*2;
        $Yb1GB=$Yb1GA+283;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['repurchase_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=1*6;
        $Yb1GB=$Yb1GA+334;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['ladderabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=16*1;
        $Yb1GB=$Yb1GA+2486;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['cloud_warehouse_fanhuan_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=15*5;
        $Yb1GB=$Yb1GA+2268;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['cloud_warehouse_chuhuo_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=14*16;
        $Yb1GB=$Yb1GA-54;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['directpush_achievement_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=12*9;
        $Yb1GB=$Yb1GA+45;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['store_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*8;
        $Yb1GB=$Yb1GA+173;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['below_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*14;
        $Yb1GB=$Yb1GA+6765;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['team_building_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*9;
        $Yb1GB=$Yb1GA+5295;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['directpush_team_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*15;
        $Yb1GB=$Yb1GA+6321;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['ladderpingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=6*2;
        $Yb1GB=$Yb1GA+5793;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['crazy_abonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=15*1;
        $Yb1GB=$Yb1GA+5539;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['npingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=20*4;
        $Yb1GB=$Yb1GA+3149;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['tixian_abonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=4*4;
        $Yb1GB=$Yb1GA+6538;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['super_maihuo_abonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=7*3;
        $Yb1GB=$Yb1GA+6315;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['ladderabonus_pingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=15*11;
        $Yb1GB=$Yb1GA+7590;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['laddermanage_assistant_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=17*14;
        $Yb1GB=$Yb1GA+5039;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['merchant_sup_commission'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=2*1;
        $Yb1GB=$Yb1GA+1823;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['management_pingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=12*17;
        $Yb1GB=$Yb1GA+1397;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['agent_develop_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=17*17;
        $Yb1GB=$Yb1GA+5461;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['queue_award'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=11*1;
        $Yb1GB=$Yb1GA+4575;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['jiandan_recommend_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=14*7;
        $Yb1GB=$Yb1GA+6075;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['jd_pingji_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=13*18;
        $Yb1GB=$Yb1GA+2743;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['apabonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
            goto L49752;
        }
        $Yb1GA=15*18;
        $Yb1GB=$Yb1GA+1670;
        $Yb1GC=$Yb1OiRy127==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_AAA___A_['manual_abonus_reward'];
            $AA_AAA___AA=$Yb1tIGA;
        }
        L49752:
        return $AA_AAA___AA;
}public static function getCommissionStatistics($AAA_A____AA)
{
        $__xend_args=array($AAA_A____AA)+func_get_args();
        $AAA_A____AA=$__xend_args[0];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_AAA__AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_AAA__AA_['base'];
        $AA_AAA__AAA=$Yb1tIGA;
        $Yb1U=is_array($AAA_A____AA);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A____AA;
            $AA_AAA_A___=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=User::getUser($AAA_A____AA);
            $AA_AAA_A___=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA_AAA_A___['commission_total'],2);
        $AA_AAA_A__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA_AAA_A___['commission_ok'],2);
        $AA_AAA_A_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAA_A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAA_AA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAA_AA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAA_AAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAA_AAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA___A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA__A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA__AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA_A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA_A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA_AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAA_AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAA___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAA__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAA_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAAA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAAA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAAAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_AAAAAAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA________=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA_______A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA______A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA______AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA="";
        $AAA_____A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA_____A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA_____AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA_____AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____A___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____A__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____A_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____AA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____AA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____AAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA____AAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A___A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A__A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A__AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A_A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A_A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A_AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___A_AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AA___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AA__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AA_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AAA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AAA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AAAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA___AAAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A____A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A___A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A___AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A__A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A__A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A__AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A__AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_A___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_A__A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_A_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_AA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__A_AA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_AAA_A___['id'];
        $AAA_A____AA=$Yb1tIGA;
        $Yb1GA=!empty($AA_AAA_A___);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-m-d 00:00:00"));
            $AAA__A_AAA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
            $AAA__A_AAAA=$Yb1tIGA;
            $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
            unset($Yb1tIGB);
            $Yb1tIGB=strtotime($Yb1vPGA);
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AAA__AA____=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='>';
            $Yb1zAvPvPGA[]=$AAA__A_AAA_;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['uniacid']=UNIACID;
            $Yb1zAvPGB['user_id']=$AAA_A____AA;
            $Yb1zAvPGB['status']=1;
            $Yb1zAvPGB['money_type']=3;
            $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->sum("money");
            $AA_AAA_A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_AAA_A_AA,2);
            $AA_AAA_A_AA=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='>';
            $Yb1zAvPvPGA[]=$AAA__A_AAAA;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['uniacid']=UNIACID;
            $Yb1zAvPGB['user_id']=$AAA_A____AA;
            $Yb1zAvPGB['status']=1;
            $Yb1zAvPGB['money_type']=3;
            $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->sum("money");
            $AAA__A_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AAA__A_A__A,2);
            $AAA__A_A__A=$Yb1tIGA;
            $Yb1zAvPvPvPGA=array();
            $Yb1zAvPvPvPGA[]=$AAA__AA____;
            $Yb1zAvPvPvPGA[]=$AAA__A_AAAA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='between';
            $Yb1zAvPvPGB[]=$Yb1zAvPvPvPGA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['uniacid']=UNIACID;
            $Yb1zAvPGC['user_id']=$AAA_A____AA;
            $Yb1zAvPGC['status']=1;
            $Yb1zAvPGC['money_type']=3;
            $Yb1zAvPGC['createtime']=$Yb1zAvPvPGB;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGC)->sum("money");
            $AAA__A_A_A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AAA__A_A_A_,2);
            $AAA__A_A_A_=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['user_id']=$AAA_A____AA;
            $Yb1zAvPGA['status']=1;
            $Yb1zAvPGA['money_type']=3;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->sum("money");
            $AA_AAA_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_AAA_A__A,2);
            $AA_AAA_A__A=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['user_id']=$AAA_A____AA;
            $Yb1zAvPGA['status']=1;
            $Yb1zAvPGA['is_daozhang']=0;
            $Yb1zAvPGA['money_type']=3;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->sum("money");
            $AA_AAA_AA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=self::getAllDown($AAA_A____AA);
            $AAA__AA___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA__AA___A['users'];
            $AAA__AA__A_=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AAA__AA__AA=$Yb1tIGA;
            $Yb1GA=!empty($AAA__AA__A_);
            if ($Yb1GA) {
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AAA__AA__A_ as $AAA__AA_A__=>$AAA__AA_A_A){$Yb1Ec1[$AAA__AA_A__]=$AAA__AA_A_A;};
                $Yb11i=0;
                L59082:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec1);
                    $AAA__AA_A__=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAA__AA_A__[$Yb11i];
                    $AAA__AA_A__=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec1[$AAA__AA_A__];
                    $AAA__AA_A_A=$Yb1tIGA;
                    $Yb1GA=$AAA__AA_A_A['createtime']>=$AAA__A_AAA_;
                    if ($Yb1GA) {
                        $Yb1oB15=$AA_AAAA____;
                        $Yb1oB16=$AA_AAAA____+1;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1oB16;
                        $AA_AAAA____=$Yb1tIGA;
                    }
                    $Yb1GA=$AAA__AA_A_A['createtime']>=$AAA__A_AAAA;
                    if ($Yb1GA) {
                        $Yb1oB16=$AA_AAAA___A;
                        $Yb1oB17=$AA_AAAA___A+1;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1oB17;
                        $AA_AAAA___A=$Yb1tIGA;
                    }
                    $Yb1GA=$AAA__AA_A_A['createtime']>=$AAA__AA____;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$AAA__AA_A_A['createtime']<=$AAA__A_AAAA;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if ($Yb1GC) {
                        $Yb1oB17=$AAA__A_AA__;
                        $Yb1oB18=$AAA__A_AA__+1;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1oB18;
                        $AAA__A_AA__=$Yb1tIGA;
                    }
                    $Yb11i=$Yb11i+1;
                    goto L59082;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=count($AAA__AA__A_);
                $AA_AAAA__A_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AAA__AA___A['ids'];
                $AAA__AA__AA=$Yb1tIGA;
            }
            $Yb1GA=$AA_AAA__AA_['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA_AAA_A___['id'];
                $AAA__AA__AA[]=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AAA__AA__AA;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGC,$AAA_A____AA);
            $AA_AAAAA___=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AAA__AA__AA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>=';
            $Yb1zAvPvPGB[]=$AAA__A_AAAA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPGD=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$AAA_A____AA);
            $AA_AAAAA__A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AAA__AA__AA;
            $Yb1zAvPvPvPGB=array();
            $Yb1zAvPvPvPGB[]=$AAA__AA____;
            $Yb1zAvPvPvPGB[]=$AAA__A_AAAA;
            $Yb1zAvPvPGC=array();
            $Yb1zAvPvPGC[]='between';
            $Yb1zAvPvPGC[]=$Yb1zAvPvPvPGB;
            $Yb1zAvPGD=array();
            $Yb1zAvPGD['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
            $Yb1zAvPGE=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGD,$Yb1zAvPGE,$AAA_A____AA);
            $AAA__A_A_AA=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AAA__AA__AA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>=';
            $Yb1zAvPvPGB[]=$AAA__A_AAA_;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPGD=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGD,$AAA_A____AA);
            $AA_AAAAA_A_=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA[]='in';
            $Yb1zAvPGA[]=$AAA__AA__AA;
            $Yb1zAGB=array();
            $Yb1zAGB['o.uniacid']=UNIACID;
            $Yb1zAGB['o.user_id']=$Yb1zAvPGA;
            $Yb1zAGB['o.status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGB;
            $AAA__AA_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($AAA__AA_AA_)->sum("o.price");
            $AAA__AA_AAA=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='>=';
            $Yb1zAvPvPGA[]=$AAA__A_AAAA;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.createtime']=$Yb1zAvPvPGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($AAA__AA_AA_)->where($Yb1zAvPGB)->sum("o.price");
            $AAA__AAA___=$Yb1tIGA;
            $Yb1zAvPvPvPGA=array();
            $Yb1zAvPvPvPGA[]=$AAA__AA____;
            $Yb1zAvPvPvPGA[]=$AAA__A_AAAA;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='between';
            $Yb1zAvPvPGB[]=$Yb1zAvPvPvPGA;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($AAA__AA_AA_)->where($Yb1zAvPGC)->sum("o.price");
            $AAA__AAA__A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='>=';
            $Yb1zAvPvPGA[]=$AAA__A_AAA_;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['o.createtime']=$Yb1zAvPvPGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id","LEFT")->where($AAA__AA_AA_)->where($Yb1zAvPGB)->sum("o.price");
            $AAA__AAA_A_=$Yb1tIGA;
            $Yb1GA=floatval($AA_AAAAA___)+floatval($AAA__AA_AAA);
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_AAAAA___=$Yb1tIGA;
            $Yb1GA=floatval($AA_AAAAA__A)+floatval($AAA__AAA___);
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_AAAAA__A=$Yb1tIGA;
            $Yb1GA=floatval($AA_AAAAA_A_)+floatval($AAA__AAA_A_);
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_AAAAA_A_=$Yb1tIGA;
            $Yb1GA=floatval($AAA__A_A_AA)+floatval($AAA__AAA__A);
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AAA__A_A_AA=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['user_id']=$AAA_A____AA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->count();
            $AA_AAAA__AA=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['user_id']=$AAA_A____AA;
            $Yb1zAvPGA['withdrawal_type']=2;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_withdrawal_log")->where($Yb1zAvPGA)->count();
            $AA_AAAA_A__=$Yb1tIGA;
            $Yb1GA=$AA_AAA__AA_['abonus_rule']==2;
            if(!($Yb1GA))goto L66613;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['a.uniacid']=UNIACID;
            $Yb1zAvPGA['a.user_id']=$AAA_A____AA;
            $Yb1zAvPGA['a.status']=0;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB[]="b.*";
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_abonus_item")->alias("a")->join("bbfx_fenxiao_abonus_rule b","a.rule_id = b.id")->where($Yb1zAvPGA)->field($Yb1zAvPGB)->group("a.rule_id")->order("b.single_purchase_money")->find();
            $AAA__AAA_AA=$Yb1tIGA;
            $Yb1GA=!empty($AAA__AAA_AA);
            if(!($Yb1GA))goto L66613;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA__AAA_AA['name'];
            $AAA_____A__=$Yb1tIGA;
        }
        L66613:
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_AAA__AA_['agent'];
        $AAA__AAAA__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AAA__AAAA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA="";
        $AAA__AAAAA_=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAA__AAAAAA=$Yb1tIGA;
        $Yb1GA=$AAA__AAAA__['status']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$AAA__AAAA__['level']>=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=intval($AA_AAA_A___['agent_level']);
            $AAA__AAAA_A=$Yb1tIGA;
            $Yb1GA=$AAA__AAAA_A>=1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=!empty($AA_AAA_A___['agent_province']);
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                $Yb1GA=$AAA__AAAAA_ . $AA_AAA_A___['agent_province'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                $AAA__AAAAA_=$Yb1tIGB;
                $Yb1nWGA=$AAA__AAAAA_;
                $Yb1GA=$AAA__AAAA_A>=2;
                if ($Yb1GA) {
                    $Yb1GA="-" . $AA_AAA_A___['agent_city'];
                    $Yb1GA=$AAA__AAAAA_ . $Yb1GA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    $AAA__AAAAA_=$Yb1tIGB;
                    $Yb1nWGB=$AAA__AAAAA_;
                }
                $Yb1GA=$AAA__AAAA_A>=3;
                if ($Yb1GA) {
                    $Yb1GA="-" . $AA_AAA_A___['agent_area'];
                    $Yb1GA=$AAA__AAAAA_ . $Yb1GA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    $AAA__AAAAA_=$Yb1tIGB;
                    $Yb1nWGB=$AAA__AAAAA_;
                }
                $Yb1GA=$AAA__AAAA_A>=4;
                if(!($Yb1GA))goto L68793;
                $Yb1GA="-" . $AA_AAA_A___['agent_street'];
                $Yb1GA=$AAA__AAAAA_ . $Yb1GA;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                $AAA__AAAAA_=$Yb1tIGB;
                $Yb1nWGB=$AAA__AAAAA_;
            }
            L68793:
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['user_id']=$AA_AAA_A___['id'];
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_agent_log")->where($Yb1zAvPGA)->select();
            $AAA_A______=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AAA_A______ as $AAA__AA_A__=>$AAA__AA_A_A){$Yb1Ec1[$AAA__AA_A__]=$AAA__AA_A_A;};
            $Yb11i=0;
            L69174:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L71609;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAA__AA_A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA__AA_A__[$Yb11i];
            $AAA__AA_A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAA__AA_A__];
            $AAA__AA_A_A=$Yb1tIGA;
            $Yb1GA=$AAA__AAAA_A>=1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=!empty($AAA__AA_A_A['province']);
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                unset($Yb1tIGA);
                $Yb1tIGA="";
                $AAA_A_____A=$Yb1tIGA;
                $Yb1GA=$AAA_A_____A . $AAA__AA_A_A['province'];
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AAA_A_____A=$Yb1tIGA;
                $Yb1nWGA=$AAA_A_____A;
                $Yb1GA=$AAA__AAAA_A>=2;
                if ($Yb1GA) {
                    $Yb1GA="-" . $AAA__AA_A_A['city'];
                    $Yb1GA=$AAA_A_____A . $Yb1GA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AAA_A_____A=$Yb1tIGA;
                    $Yb1nWGB=$AAA_A_____A;
                }
                $Yb1GA=$AAA__AAAA_A>=3;
                if ($Yb1GA) {
                    $Yb1GA="-" . $AAA__AA_A_A['area'];
                    $Yb1GA=$AAA_A_____A . $Yb1GA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AAA_A_____A=$Yb1tIGA;
                    $Yb1nWGB=$AAA_A_____A;
                }
                $Yb1GA=$AAA__AAAA_A>=4;
                if ($Yb1GA) {
                    $Yb1GA="-" . $AAA__AA_A_A['street'];
                    $Yb1GA=$AAA_A_____A . $Yb1GA;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AAA_A_____A=$Yb1tIGA;
                    $Yb1nWGB=$AAA_A_____A;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=$AAA_A_____A;
                $AAA__AAAAAA[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L69174;
        }
        L71609:
        $Yb1zAGA=array();
        $Yb1zAGA["commission_ok"]=round($AA_AAA_A_A_,2);
        $Yb1zAGA["commission_total"]=round($AA_AAA_A__A,2);
        $Yb1zAGA["commission_today"]=round($AA_AAA_A_AA,2);
        $Yb1zAGA["commission_month"]=round($AAA__A_A__A,2);
        $Yb1zAGA["achievement_total"]=round($AA_AAAAA___,2);
        $Yb1zAGA["achievement_today"]=round($AA_AAAAA_A_,2);
        $Yb1zAGA["achievement_month"]=round($AA_AAAAA__A,2);
        $Yb1zAGA["commission_wait"]=round($AA_AAA_AA__,2);
        $Yb1zAGA["totay_team_user"]=$AA_AAAA____;
        $Yb1zAGA["month_team_user"]=$AA_AAAA___A;
        $Yb1zAGA["team_user"]=$AA_AAAA__A_;
        $Yb1zAGA["commission_order"]=$AA_AAAA__AA;
        $Yb1zAGA["withdrawal_num"]=$AA_AAAA_A__;
        $Yb1zAGA["level1_team_user"]=$AA_AAAA_A_A;
        $Yb1zAGA["dashichang"]=$AA_AAAA_AA_;
        $Yb1zAGA["xiaoshichang"]=$AA_AAAA_AAA;
        $Yb1zAGA["ab_reward"]=$AA_AAAAAA__;
        $Yb1zAGA["jd_reward"]=$AA_AAAAA_AA;
        $Yb1zAGA["jc_reward"]=$AA_AAAAAAA_;
        $Yb1zAGA["pj_reward"]=$AA_AAAAAA_A;
        $Yb1zAGA["sgmanagement_reward"]=$AAA________;
        $Yb1zAGA["management_reward"]=$AAA_______A;
        $Yb1zAGA["repurchase_pingji_reward"]=$AAA______A_;
        $Yb1zAGA["repurchase_reward"]=$AAA______AA;
        $Yb1zAGA["agent_reward"]=$AA_AAAAAAAA;
        $Yb1zAGA["abonus_level"]=$AAA_____A__;
        $Yb1zAGA["agent_level"]=$AAA__AAAA_A;
        $Yb1zAGA["agent_region"]=$AAA__AAAAA_;
        $Yb1zAGA["agent_regions"]=$AAA__AAAAAA;
        $Yb1zAGA["ladderabonus_reward"]=$AAA_____A_A;
        $Yb1zAGA["cloud_warehouse_fanhuan_reward"]=$AAA__A__AAA;
        $Yb1zAGA["cloud_warehouse_chuhuo_reward"]=$AAA__A_A___;
        $Yb1zAGA["appoint_reward"]=$AAA_____AA_;
        $Yb1zAGA["directpush_achievement_reward"]=$AAA_____AAA;
        $Yb1zAGA["directpush_jiandan_reward"]=$AAA____A___;
        $Yb1zAGA["store_reward"]=$AAA____A__A;
        $Yb1zAGA["dealer_reward"]=$AAA____A_A_;
        $Yb1zAGA["below_reward"]=$AAA____A_AA;
        $Yb1zAGA["team_building_reward"]=$AAA____AA__;
        $Yb1zAGA["directpush_team_reward"]=$AAA____AA_A;
        $Yb1zAGA["commission1"]=$AA_AAA_AA_A;
        $Yb1zAGA["commission2"]=$AA_AAA_AAA_;
        $Yb1zAGA["commission3"]=$AA_AAA_AAAA;
        $Yb1zAGA["sabonus_reward"]=$AAA____AAA_;
        $Yb1zAGA["chaoyue_reward"]=$AAA____AAAA;
        $Yb1zAGA["management_assistant_reward"]=$AAA___A____;
        $Yb1zAGA["management_pingji_reward"]=$AAA___A___A;
        $Yb1zAGA["commission_smonth"]=round($AAA__A_A_A_,2);
        $Yb1zAGA["achievement_smonth"]=round($AAA__A_A_AA,2);
        $Yb1zAGA["smonth_team_user"]=$AAA__A_AA__;
        $Yb1zAGA["ladderpingji_reward"]=$AAA___A__A_;
        $Yb1zAGA["crazy_abonus_reward"]=$AAA___A__AA;
        $Yb1zAGA["npingji_reward"]=$AAA___A_A__;
        $Yb1zAGA["achievement_subsidy_reward"]=$AAA___A_A_A;
        $Yb1zAGA["tixian_abonus_reward"]=$AAA___A_AA_;
        $Yb1zAGA["paihangbang_abonus_reward"]=$AAA___A_AAA;
        $Yb1zAGA["ladderabonus_pingji_reward"]=$AAA___AA__A;
        $Yb1zAGA["super_maihuo_abonus_reward"]=$AAA___AA___;
        $Yb1zAGA["super_maihuo_sup_reward"]=$AAA___AA_A_;
        $Yb1zAGA["laddermanage_reward"]=$AAA___AA_AA;
        $Yb1zAGA["laddermanage_assistant_reward"]=$AAA___AAA__;
        $Yb1zAGA["below_welfare_reward"]=$AAA___AAA_A;
        $Yb1zAGA["saward_reward"]=$AAA___AAAA_;
        $Yb1zAGA["merchant_sup_commission"]=$AAA___AAAAA;
        $Yb1zAGA["cloud_warehouse_capital"]=$AAA__A_____;
        $Yb1zAGA["yabonus_reward"]=$AAA__A____A;
        $Yb1zAGA["agent_develop_reward"]=$AAA__A___A_;
        $Yb1zAGA["sabonus_part"]=$AAA__A_AA_A;
        $Yb1zAGA["queue_award"]=$AAA__A___AA;
        $Yb1zAGA["jiandan_recommend_reward"]=$AAA__A__A__;
        $Yb1zAGA["jd_pingji_reward"]=$AAA__A__A_A;
        $Yb1zAGA["aabonus_reward"]=$AAA__A__AA_;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAA_A____A_=$Yb1tIGA;
        return $AAA_A____A_;
}public static function ceshi()
{
        $__xend_args=array()+func_get_args();
        return;
}
}
