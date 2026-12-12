<?php
// decompiled from YiesMode.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUpgrade;use app\common\model\bbfxshop\FenxiaoUser;
class YiesMode extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Wc1tIH9);
        $Wc1tIH9=$_W['base'];
        $AA_AAA=$Wc1tIH9;
        if (empty($AA_AAA)) {
            unset($Wc1tIH9);
            $Wc1tIH9=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_AAA=$Wc1tIH9;
        }
        if (!in_array('yies_mode',(array)$AA_AAA['pay_plugin'])) {
            $Wc1zAH9=array();
            return $Wc1zAH9;
        }
        return ($AA_AAA['fenxiao'] ?? null);
}public static function allocationUser($A______,$A_____A)
{
        $__xend_args=array($A______,$A_____A)+func_get_args();
        $A______=$__xend_args[0];
        $A_____A=$__xend_args[1];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AAA___=$Wc1tIH9;
        $Wc1H9=$AAA___['status']!=1;
        $Wc1HB=(bool)$Wc1H9;
        $Wc1HC=!$Wc1HB;
        if ($Wc1HC) {
            $Wc1HA=$AAA___['yies_mode']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A______);
        $AAA__A=$Wc1tIH9;
        $Wc1HA=(bool)empty($AAA__A);
        if (!$Wc1HA) {
            $Wc1H9=$AAA__A['level']!=0;
            $Wc1HA=(bool)$Wc1H9;
        }
        $Wc1HC=(bool)$Wc1HA;
        if (!$Wc1HC) {
            $Wc1HB=$AAA__A['is_distributor']!=1;
            $Wc1HC=(bool)$Wc1HB;
        }
        $Wc1HE=(bool)$Wc1HC;
        if (!$Wc1HE) {
            $Wc1HD=$AAA__A['distributor_status']!=1;
            $Wc1HE=(bool)$Wc1HD;
        }
        if ($Wc1HE) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAA__A['sup_uid']);
        $AAA_A_=$Wc1tIH9;
        $Wc1HA=(bool)empty($AAA_A_);
        $Wc1HB=!$Wc1HA;
        if ($Wc1HB) {
            $Wc1H9=$AAA_A_['level']==0;
            $Wc1HA=(bool)$Wc1H9;
        }
        if ($Wc1HA) {
            self::upgrade($AAA_A_['id']);
            return false;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=UNIACID;
        $Wc1zAvPH9['is_distributor']=1;
        $Wc1zAvPH9['distributor_status']=1;
        $Wc1zAvPH9['sup_uid']=$AAA_A_['id'];
        $Wc1zAvPH9['wealth_point_uid']=$AAA_A_['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->order("become_distributor_time asc")->find();
        $AAA_AA=$Wc1tIH9;
        if (empty($AAA_AA)) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            $Wc1zAvPH9['sup_uid']=$AAA_A_['id'];
            $Wc1zAvPH9['yiestransfer_sup_uid']=0;
            $Wc1zAvPH9['first_sup_uid']=0;
            $Wc1zAvPH9['wealth_point_uid']=0;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->order("become_distributor_time asc")->find();
            $AAA_AA=$Wc1tIH9;
            if (empty($AAA_AA)) {
                return false;
            }
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['id']=$AAA_AA['id'];
            $Wc1zAvPHA=array();
            $Wc1zAvPHA['wealth_point_uid']=$AAA_A_['id'];
            Db::name("bbfx_user")->where($Wc1zAvPH9)->update($Wc1zAvPHA);
        }
        $Wc1H9=$AAA_AA['id']==$AAA__A['id'];
        if ($Wc1H9) {
            return false;
        }
        $Wc1zAH9=array();
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $AAAA__=$Wc1tIH9;
        $Wc1H9=$AAA_AA['level']!=0;
        if ($Wc1H9) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            $Wc1zAvPH9['yiestransfer_sup_uid']=$AAA_AA['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,level,sup_path")->order("become_distributor_time asc")->select();
            $AAAA_A=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getUpgradePointUser($AAAA_A);
            $AAAA__=$Wc1tIH9;
        } else {
            unset($Wc1tIH9);
            $Wc1tIH9=$AAA_AA;
            $AAAA__=$Wc1tIH9;
        }
        $Wc1H9=!empty($AAAA__);
        if ($Wc1H9) {
            $Wc1zAH9=array();
            $Wc1zAH9['first_sup_uid']=$AAA_A_['id'];
            $Wc1zAH9['sup_uid']=$AAAA__['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AAAAA_=$Wc1tIH9;
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['id']=$AAA__A['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($AAAAA_);
            $AAAAAA=$Wc1tIH9;
            if(!($AAAAAA))goto L7056;
            User::initSupPath($AAAA__['id'],$AAAA__['sup_path']);
            self::upgrade($AAAA__['id']);
            $Wc1H9=!empty($A_____A);
            if(!($Wc1H9))goto L7056;
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['order_id']=$A_____A;
            $Wc1zAvPH9['user_id']=$AAA_A_['id'];
            $Wc1zAvPH9['type']=1;
            $Wc1zAvPHA=array();
            $Wc1zAvPHA['user_id']=$AAAA__['id'];
            Db::name("bbfx_fenxiao_order")->where($Wc1zAvPH9)->update($Wc1zAvPHA);
        }
        L7056:
        return;
}public static function getUpgradePointUser($A___AAA)
{
        $__xend_args=array($A___AAA)+func_get_args();
        $A___AAA=$__xend_args[0];
        $Wc1zAH9=array();
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $A____A_=$Wc1tIH9;
        $Wc1zAH9=array();
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $A____AA=$Wc1tIH9;
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($A___AAA as $A___A__=>$A___A_A){$Wc1Ec1[$A___A__]=$A___A_A;};
        $Wc11i=0;
        L7533:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $A___A__=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A___A__[$Wc11i];
            $A___A__=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$A___A__];
            $A___A_A=$Wc1tIH9;
            $Wc1H9=$A___A_A['level']!=0;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=UNIACID;
                $Wc1zAvPH9['is_distributor']=1;
                $Wc1zAvPH9['distributor_status']=1;
                $Wc1zAvPH9['yiestransfer_sup_uid']=$A___A_A['id'];
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,level,sup_path")->order("become_distributor_time asc")->select();
                $A___AA_=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=array_merge($A____AA,$A___AA_);
                $A____AA=$Wc1tIH9;
            } else {
                unset($Wc1tIH9);
                $Wc1tIH9=$A___A_A;
                $A____A_=$Wc1tIH9;
            }
            $Wc11i=$Wc11i+1;
            goto L7533;
        }
        $Wc1H9=!empty($A____A_);
        if ($Wc1H9) {
            return $A____A_;
        } else {
            if (empty($A____AA)) {
                return false;
            }
            $Wc1GiWg=self::getUpgradePointUser($A____AA);
            return $Wc1GiWg;
        }
        return;
}public static function upgrade($A_AAA__,$A_AAA_A=0)
{
        $__xend_args=array($A_AAA__,$A_AAA_A)+func_get_args();
        $A_AAA__=$__xend_args[0];
        $A_AAA_A=$__xend_args[1];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $A__A___=$Wc1tIH9;
        $Wc1H9=$A__A___['status']!=1;
        $Wc1HB=(bool)$Wc1H9;
        $Wc1HC=!$Wc1HB;
        if ($Wc1HC) {
            $Wc1HA=$A__A___['yies_mode']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_AAA__);
        $A__A__A=$Wc1tIH9;
        $Wc1U=empty($A__A__A);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=FenxiaoLevel::getLevels();
        $A__A_A_=$Wc1tIH9;
        $Wc1H9=$A__A__A['is_distributor']!=1;
        $Wc1HB=(bool)$Wc1H9;
        $Wc1HC=!$Wc1HB;
        if ($Wc1HC) {
            $Wc1HA=$A__A__A['distributor_status']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=$A__A_A_[0];
            $A__A_AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A__A_AA['conditions'];
            $A__AA__=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A__A___['up_type'];
            $A__AA_A=$Wc1tIH9;
            $Wc1zAH9=array();
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $A__AAA_=$Wc1tIH9;
            $Wc1H9=(bool)in_array(6,$A__AA_A);
            if (!$Wc1H9) {
                $Wc1H9=(bool)in_array(7,$A__AA_A);
            }
            $Wc1HA=(bool)$Wc1H9;
            if (!$Wc1HA) {
                $Wc1HA=(bool)in_array(8,$A__AA_A);
            }
            $Wc1HB=(bool)$Wc1HA;
            if (!$Wc1HB) {
                $Wc1HB=(bool)in_array(11,$A__AA_A);
            }
            if ($Wc1HB) {
                unset($Wc1tIH9);
                $Wc1tIH9=FenxiaoUser::getAllDown($A_AAA__);
                $A__AAA_=$Wc1tIH9;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=FenxiaoUpgrade::judgementConditions($A_AAA__,$A__AA__,$A__AAA_,$A__A_AA);
            $A__AAAA=$Wc1tIH9;
            $Wc1H9=!empty($A__AAAA);
            if ($Wc1H9) {
                $Wc1zAH9=array();
                $Wc1zAH9['level']=0;
                $Wc1zAH9['is_distributor']=1;
                $Wc1zAH9['distributor_status']=1;
                $Wc1zAH9['upgrade_distributor_time']=time();
                $Wc1zAH9['become_distributor_time']=time();
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1zAH9;
                $A_A____=$Wc1tIH9;
                $Wc1zAvPH9=array();
                $Wc1zAvPH9["uniacid"]=UNIACID;
                $Wc1zAvPH9["id"]=$A__A__A['id'];
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_A____);
                $A_A___A=$Wc1tIH9;
                if(!($A_A___A))goto L13745;
                self::allocationUser($A__A__A['id'],$A_AAA_A);
                FenxiaoUpgrade::addUpgradeRecord(0,$A__A__A['id'],0,-1,$A__A__A['sup_uid']);
            }
            L13745:
            return true;
        }
        $Wc1H9=$A__A__A['level']!=0;
        if ($Wc1H9) {
            return false;
        }
        $Wc1H9=(bool)empty($A__A_A_);
        $Wc1HA=!$Wc1H9;
        if ($Wc1HA) {
            $Wc1H9=(bool)empty($A__A_A_[1]);
        }
        if ($Wc1H9) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=intval($A__A___['transfer_num']);
        $A_A__A_=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=max(2,$A_A__A_);
        $A_A__A_=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=2;
        $A_A__A_=$Wc1tIH9;
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=UNIACID;
        $Wc1zAvPH9['is_distributor']=1;
        $Wc1zAvPH9['distributor_status']=1;
        $Wc1zAvPH9['sup_uid']=$A__A__A['id'];
        $Wc1zAvPH9['yiestransfer_sup_uid']=0;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,first_sup_uid")->order("become_distributor_time asc")->limit(0,$A_A__A_)->select();
        $A_A__AA=$Wc1tIH9;
        $Wc1zAvPvPH9=array();
        $Wc1zAvPvPH9[]='>';
        $Wc1zAvPvPH9[]=0;
        $Wc1zAvPHA=array();
        $Wc1zAvPHA['uniacid']=UNIACID;
        $Wc1zAvPHA['is_distributor']=1;
        $Wc1zAvPHA['distributor_status']=1;
        $Wc1zAvPHA['level']=$Wc1zAvPvPH9;
        $Wc1zAvPHA['yiestransfer_sup_uid']=$A__A__A['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,first_sup_uid")->order("become_distributor_time asc")->select();
        $A_A_A__=$Wc1tIH9;
        $Wc1H9=!empty($A_A__AA);
        if ($Wc1H9) {
            $Wc1H9=count($A_A__AA)+count($A_A_A__);
            $Wc1HA=$Wc1H9>=$A_A__A_;
            if(!($Wc1HA))goto L16082;
            unset($Wc1tIH9);
            $Wc1tIH9=$A__A_A_[1];
            $A_A_A_A=$Wc1tIH9;
        }
        L16082:
        $Wc1H9=!empty($A_A_A_A);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=intval($A__A__A['sup_uid']);
            $A_A_AA_=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getSupTopUser($A_A_AA_);
            $A_A_AAA=$Wc1tIH9;
            $Wc1zAH9=array();
            $Wc1zAH9['level']=$A_A_A_A['id'];
            $Wc1zAH9['upgrade_distributor_time']=time();
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $A_A____=$Wc1tIH9;
            $Wc1H9=$A__A__A['yiestransfer_sup_uid']==0;
            $Wc1HB=(bool)$Wc1H9;
            if ($Wc1HB) {
                $Wc1HA=!empty($A__A__A['sup_uid']);
                $Wc1HB=(bool)$Wc1HA;
            }
            if ($Wc1HB) {
                unset($Wc1tIH9);
                $Wc1tIH9=$A__A__A['sup_uid'];
                $A_A____['yiestransfer_sup_uid']=$Wc1tIH9;
            }
            $Wc1U=empty($A__A__A['become_distributor_time']);
            if ($Wc1U) {
                unset($Wc1tIH9);
                $Wc1tIH9=time();
                $A_A____['become_distributor_time']=$Wc1tIH9;
            }
            $Wc1H9=!empty($A_A_AAA);
            if ($Wc1H9) {
                $Wc1H9=$A_A_AAA['id']!=$A__A__A['sup_uid'];
                if(!($Wc1H9))goto L18226;
                unset($Wc1tIH9);
                $Wc1tIH9=$A_A_AAA['id'];
                $A_A____['sup_uid']=$Wc1tIH9;
                $Wc1H9=$A__A__A['first_sup_uid']==0;
                if(!($Wc1H9))goto L18226;
                unset($Wc1tIH9);
                $Wc1tIH9=$A__A__A['sup_uid'];
                $A_A____['first_sup_uid']=$Wc1tIH9;
                goto L18226;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=0;
            $A_A____['sup_uid']=$Wc1tIH9;
            $Wc1H9=$A__A__A['first_sup_uid']==0;
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=$A__A__A['sup_uid'];
                $A_A____['first_sup_uid']=$Wc1tIH9;
            }
            L18226:
            $Wc1zAvPH9=array();
            $Wc1zAvPH9["id"]=$A__A__A['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_A____);
            $A_A___A=$Wc1tIH9;
            $Wc1U=empty($A_A___A);
            if ($Wc1U) {
                return false;
            }
            FenxiaoUpgrade::addUpgradeRecord(0,$A__A__A['id'],$A_A____['level'],$A__A__A['level'],$A__A__A['sup_uid']);
            $Wc1H9=!empty($A_A_AAA);
            if ($Wc1H9) {
                $Wc1H9=$A_A_AAA['id']!=$A__A__A['sup_uid'];
            }
            unset($Wc1tIH9);
            $Wc1tIH9=$A_A__A_;
            $A_AA___=$Wc1tIH9;
            unset($Wc1Ec1);
            $Wc1Ec1=array();
            foreach($A_A_A__ as $A_AA__A=>$A_AA_A_){$Wc1Ec1[$A_AA__A]=$A_AA_A_;};
            $Wc11i=0;
            L19097:
            $Wc1H9=$Wc11i<count($Wc1Ec1);
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=array_keys($Wc1Ec1);
                $A_AA__A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$A_AA__A[$Wc11i];
                $A_AA__A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1Ec1[$A_AA__A];
                $A_AA_A_=$Wc1tIH9;
                $Wc1oB2=$A_AA___;
                $Wc1oB3=$A_AA___-1;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1oB3;
                $A_AA___=$Wc1tIH9;
                $Wc11i=$Wc11i+1;
                goto L19097;
            }
            unset($Wc1Ec1);
            $Wc1Ec1=array();
            foreach($A_A__AA as $A_AA__A=>$A_AA_A_){$Wc1Ec1[$A_AA__A]=$A_AA_A_;};
            $Wc11i=0;
            L19738:
            $Wc1H9=$Wc11i<count($Wc1Ec1);
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=array_keys($Wc1Ec1);
                $A_AA__A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$A_AA__A[$Wc11i];
                $A_AA__A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1Ec1[$A_AA__A];
                $A_AA_A_=$Wc1tIH9;
                $Wc1H9=$A_AA___==0;
                if(!($Wc1H9))goto L20278;
                goto L21505;
                L20278:
                $Wc1zAH9=array();
                $Wc1zAH9['yiestransfer_sup_uid']=$A__A__A['id'];
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1zAH9;
                $A_A____=$Wc1tIH9;
                $Wc1H9=!empty($A_A_AAA);
                if ($Wc1H9) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=$A_A_AAA['sup_path'];
                    $A_AA_AA=$Wc1tIH9;
                    unset($Wc1tIH9);
                    $Wc1tIH9=$A_A_AAA['id'];
                    $A_A____['sup_uid']=$Wc1tIH9;
                    goto L20920;
                }
                unset($Wc1tIH9);
                $Wc1tIH9="0";
                $A_AA_AA=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=0;
                $A_A____['sup_uid']=$Wc1tIH9;
                L20920:
                if (empty($A_AA_A_['first_sup_uid'])) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=$A__A__A['id'];
                    $A_A____['first_sup_uid']=$Wc1tIH9;
                }
                $Wc1zAvPH9=array();
                $Wc1zAvPH9["id"]=$A_AA_A_['id'];
                Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_A____);
                $Wc1oB3=$A_AA___;
                $Wc1oB4=$A_AA___-1;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1oB4;
                $A_AA___=$Wc1tIH9;
                $Wc11i=$Wc11i+1;
                goto L19738;
            }
            L21505:
            User::initSupPath();
        }
        return true;
}public static function getSupTopUser($A_AAAAA)
{
        $__xend_args=array($A_AAAAA)+func_get_args();
        $A_AAAAA=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_AAAAA);
        $A_AAAA_=$Wc1tIH9;
        $Wc1U=empty($A_AAAA_);
        if ($Wc1U) {
            return false;
        }
        $Wc1H9=$A_AAAA_['is_distributor']==1;
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$A_AAAA_['distributor_status']==1;
            $Wc1HB=(bool)$Wc1HA;
        }
        $Wc1HD=(bool)$Wc1HB;
        if ($Wc1HD) {
            $Wc1HC=$A_AAAA_['level']!=0;
            $Wc1HD=(bool)$Wc1HC;
        }
        if ($Wc1HD) {
            return $A_AAAA_;
        }
        $Wc1U=empty($A_AAAA_['sup_uid']);
        if ($Wc1U) {
            return false;
        }
        $Wc1GiWg=self::getSupTopUser($A_AAAA_['sup_uid']);
        return $Wc1GiWg;
}
}
