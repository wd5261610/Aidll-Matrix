<?php
// decompiled from Pyramid.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Pyramid extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Wc1tIH9);
        $Wc1tIH9=$_W['base'];
        $AA_____=$Wc1tIH9;
        if (empty($AA_____)) {
            unset($Wc1tIH9);
            $Wc1tIH9=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_____=$Wc1tIH9;
        }
        $Wc1H9=!in_array('pyramid',(array)$AA_____['pay_plugin']);
        if ($Wc1H9) {
            $Wc1zAH9=array();
            return $Wc1zAH9;
        }
        $Wc1H9=$AA_____['pyramid']['status']==1;
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$AA_____['pyramid']['pingji_calculate']==1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=1;
            $AA_____['pyramid']['pingji_calculate']=$Wc1tIH9;
        }
        $Wc1H9=$AA_____['pyramid']['status']==1;
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$AA_____['pyramid']['commission1_calculate']==1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=1;
            $AA_____['pyramid']['commission1_calculate']=$Wc1tIH9;
        }
        return ($AA_____['pyramid'] ?? null);
}public static function allocationUser($AAA__A_)
{
        $__xend_args=array($AAA__A_)+func_get_args();
        $AAA__A_=$__xend_args[0];
        $Wc1BuEt9=array();
        $Wc1BuEt9[]=13;
        $Wc1BuEt9[]=12;
        $Wc1BuEt9[]=13;
        $Wc1BuEt9[]=4;
        $Wc1BuEt9[]=6;
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AA____A=$Wc1tIH9;
        $Wc1H9=$AA____A['status']!=1;
        if ($Wc1H9) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAA__A_);
        $AA___A_=$Wc1tIH9;
        $Wc1HA=(bool)empty($AA___A_);
        if (!$Wc1HA) {
            $Wc1H9=$AA___A_['is_distributor']!=1;
            $Wc1HA=(bool)$Wc1H9;
        }
        $Wc1HC=(bool)$Wc1HA;
        if (!$Wc1HC) {
            $Wc1HB=$AA___A_['distributor_status']!=1;
            $Wc1HC=(bool)$Wc1HB;
        }
        if ($Wc1HC) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AA___A_['sup_uid']);
        $AA___AA=$Wc1tIH9;
        $Wc1U=empty($AA___AA);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=0;
        $AA__A__=$Wc1tIH9;
        $Wc1OiRy35=2202;
        $Wc1H9=$AA____A['mode']==1;
        if ($Wc1H9) {
            $Wc1OiRy35=$Wc1BuEt9[4]*$Wc1BuEt9[2];
            goto L3878;
        }
        $Wc1OiRy35=$Wc1BuEt9[2]*$Wc1BuEt9[4];
        $Wc1OiRy35=$Wc1OiRy35+1243;
        L3878:
        $Wc1H9=4*11;
        $Wc1HA=$Wc1H9+1277;
        $Wc1HB=$Wc1OiRy35==$Wc1HA;
        if ($Wc1HB) {
            $Wc1H9=$AA__A__<=0;
            if(!($Wc1H9))goto L7295;
            $Wc1zAvPvPH9=array();
            $Wc1zAvPvPH9[]='<>';
            $Wc1zAvPvPH9[]=$AA___A_['id'];
            $Wc1zAvPHA=array();
            $Wc1zAvPHA['uniacid']=UNIACID;
            $Wc1zAvPHA['sup_uid']=$AA___AA['id'];
            $Wc1zAvPHA['is_distributor']=1;
            $Wc1zAvPHA['distributor_status']=1;
            $Wc1zAvPHA['id']=$Wc1zAvPvPH9;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
            $AA__AA_=$Wc1tIH9;
            $Wc1H9=count($AA__AA_)<3;
            if ($Wc1H9) {
                return false;
            }
            $Wc1H9=$AA____A['slip_method']==1;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=UNIACID;
                $Wc1zAvPH9['sup_uid']=$AA___AA['id'];
                $Wc1zAvPH9['is_distributor']=1;
                $Wc1zAvPH9['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
                $AA__AA_=$Wc1tIH9;
                $Wc1zAvPvPH9=array();
                $Wc1zAvPvPH9[]='<>';
                $Wc1zAvPvPH9[]=$AA___AA['id'];
                $Wc1zAvPHA=array();
                $Wc1zAvPHA['uniacid']=UNIACID;
                $Wc1zAvPHA['sup_uid']=$Wc1zAvPvPH9;
                $Wc1zAvPHA['first_sup_uid']=$AA___AA['id'];
                $Wc1zAvPHA['is_distributor']=1;
                $Wc1zAvPHA['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->count();
                $AA__AAA=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=intval($AA__AAA);
                $AA__AAA=$Wc1tIH9;
                $Wc1H9=$AA__AAA%3;
                unset($Wc1tIHA);
                $Wc1tIHA=$Wc1H9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1tIHA;
                $AA_A___=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$AA__AA_[$AA_A___]['id'];
                $AA_A__A=$Wc1tIH9;
                $Wc1H9=!empty($AA_A__A);
                if(!($Wc1H9))goto L6309;
                unset($Wc1tIH9);
                $Wc1tIH9=self::getGongpaiCoveringUser($AA_A__A,$AA___A_['id']);
                $AA__A__=$Wc1tIH9;
                goto L6309;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($AA___AA['id'],$AA___A_['id']);
            $AA__A__=$Wc1tIH9;
            L6309:
            $Wc1HA=(bool)empty($AA__A__);
            if (!$Wc1HA) {
                $Wc1H9=$AA__A__==$AA___A_['sup_uid'];
                $Wc1HA=(bool)$Wc1H9;
            }
            if(!($Wc1HA))goto L7295;
            return false;
            goto L7295;
        }
        $Wc1H9=16*6;
        $Wc1HA=$Wc1H9-18;
        $Wc1HB=$Wc1OiRy35==$Wc1HA;
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=explode("-",$AA___A_['sup_path']);
            $AA__A_A=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($AA__A_A[1],$AA___A_['id']);
            $AA__A__=$Wc1tIH9;
            $Wc1HA=(bool)empty($AA__A__);
            if (!$Wc1HA) {
                $Wc1H9=$AA__A__==$AA___A_['sup_uid'];
                $Wc1HA=(bool)$Wc1H9;
            }
            if(!($Wc1HA))goto L7295;
            return false;
        }
        L7295:
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AA__A__);
        $AA_A_A_=$Wc1tIH9;
        $Wc1U=empty($AA_A_A_);
        if ($Wc1U) {
            return false;
        }
        $Wc1zAH9=array();
        $Wc1zAH9["sup_uid"]=$AA_A_A_['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $AA_A_AA=$Wc1tIH9;
        $Wc1H9=$AA___A_['first_sup_uid']<=0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=$AA___AA['id'];
            $AA_A_AA['first_sup_uid']=$Wc1tIH9;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['id']=$AA___A_['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($AA_A_AA);
        $AA_AA__=$Wc1tIH9;
        $Wc1U=empty($AA_AA__);
        if ($Wc1U) {
            return false;
        }
        $Wc1H9=$AA____A['is_transfer']==1;
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$AA___AA['pyramid_transfer']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['sup_uid']=$AA___AA['id'];
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
            $AA__AA_=$Wc1tIH9;
            $Wc1H9=count($AA__AA_)>=3;
            if(!($Wc1H9))goto L12048;
            unset($Wc1tIH9);
            $Wc1tIH9=true;
            $AA_AA_A=$Wc1tIH9;
            unset($Wc1Ec1);
            $Wc1Ec1=array();
            foreach($AA__AA_ as $AA_AAA_=>$AA_AAAA){$Wc1Ec1[$AA_AAA_]=$AA_AAAA;};
            $Wc11i=0;
            L9694:
            $Wc1H9=$Wc11i<count($Wc1Ec1);
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=array_keys($Wc1Ec1);
                $AA_AAA_=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$AA_AAA_[$Wc11i];
                $AA_AAA_=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1Ec1[$AA_AAA_];
                $AA_AAAA=$Wc1tIH9;
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=UNIACID;
                $Wc1zAvPH9['sup_uid']=$AA_AAAA['id'];
                $Wc1zAvPH9['is_distributor']=1;
                $Wc1zAvPH9['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
                $AAA____=$Wc1tIH9;
                $Wc1HA=(bool)empty($AAA____);
                if (!$Wc1HA) {
                    $Wc1H9=count($AAA____)<3;
                    $Wc1HA=(bool)$Wc1H9;
                }
                if ($Wc1HA) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=false;
                    $AA_AA_A=$Wc1tIH9;
                }
                $Wc11i=$Wc11i+1;
                goto L9694;
            }
            if(!($AA_AA_A))goto L12048;
            $Wc1zAH9=array();
            $Wc1zAH9['pyramid_transfer']=1;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AAA___A=$Wc1tIH9;
            $Wc1H9=$AA___AA['sup_uid']>0;
            if ($Wc1H9) {
                if ($AA___AA['first_sup_uid']<=0) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=$AA___AA['sup_uid'];
                    $AAA___A['first_sup_uid']=$Wc1tIH9;
                }
                unset($Wc1tIH9);
                $Wc1tIH9=0;
                $AAA___A['sup_uid']=$Wc1tIH9;
            }
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['id']=$AA___AA['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($AAA___A);
            $AA_AA__=$Wc1tIH9;
            $Wc1HA=(bool)$AA_AA__;
            if(!($Wc1HA))goto L12048;
            $Wc1H9=$AA___AA['sup_uid']>0;
            $Wc1HA=(bool)$Wc1H9;
        }
        L12048:
        User::initSupPath();
        return true;
}public static function getGongpaiCoveringUser($AAAA__A,$AAAA_A_,$AAAA_AA=1)
{
        $__xend_args=array($AAAA__A,$AAAA_A_,$AAAA_AA)+func_get_args();
        $AAAA__A=$__xend_args[0];
        $AAAA_A_=$__xend_args[1];
        $AAAA_AA=$__xend_args[2];
        $Wc1zAvPvPH9=array();
        $Wc1zAvPvPH9[]='<>';
        $Wc1zAvPvPH9[]=$AAAA_A_;
        $Wc1zAvPHA=array();
        $Wc1zAvPHA['uniacid']=UNIACID;
        $Wc1zAvPHA['sup_uid']=$AAAA__A;
        $Wc1zAvPHA['is_distributor']=1;
        $Wc1zAvPHA['distributor_status']=1;
        $Wc1zAvPHA['id']=$Wc1zAvPvPH9;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
        $AAA__AA=$Wc1tIH9;
        $Wc1HA=(bool)empty($AAA__AA);
        if (!$Wc1HA) {
            $Wc1H9=count($AAA__AA)<3;
            $Wc1HA=(bool)$Wc1H9;
        }
        if ($Wc1HA) {
            if ($AAAA_AA==1) {
                return $AAAA__A;
            }
            $Wc1zAH9=array();
            $Wc1zAH9['sup_uid']=$AAAA__A;
            $Wc1zAH9['layer']=$AAAA_AA;
            return $Wc1zAH9;
        }
        $Wc1oB4=$AAAA_AA;
        $Wc1oB5=$AAAA_AA+1;
        $AAAA_AA=$Wc1oB5;
        unset($Wc1tIH9);
        $Wc1tIH9=9999;
        $AAA_A__=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=0;
        $AAA_A_A=$Wc1tIH9;
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($AAA__AA as $AAA_AA_=>$AAA_AAA){$Wc1Ec1[$AAA_AA_]=$AAA_AAA;};
        $Wc11i=0;
        L13749:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $AAA_AA_=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$AAA_AA_[$Wc11i];
            $AAA_AA_=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$AAA_AA_];
            $AAA_AAA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($AAA_AAA['id'],$AAAA_A_,$AAAA_AA);
            $AAAA___=$Wc1tIH9;
            $Wc1H9=$AAAA___['layer']<$AAA_A__;
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=$AAAA___['layer'];
                $AAA_A__=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$AAAA___['sup_uid'];
                $AAA_A_A=$Wc1tIH9;
            }
            $Wc11i=$Wc11i+1;
            goto L13749;
        }
        $Wc1H9=$AAAA_AA==2;
        if ($Wc1H9) {
            return $AAA_A_A;
        }
        $Wc1zAH9=array();
        $Wc1zAH9['sup_uid']=$AAA_A_A;
        $Wc1zAH9['layer']=$AAA_A__;
        return $Wc1zAH9;
}public static function getCoveringUser($A_______)
{
        $__xend_args=array($A_______)+func_get_args();
        $A_______=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_______);
        $AAAAA__=$Wc1tIH9;
        if (empty($AAAAA__)) {
            return false;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=UNIACID;
        $Wc1zAvPH9['sup_uid']=$A_______;
        $Wc1zAvPH9['is_distributor']=1;
        $Wc1zAvPH9['distributor_status']=1;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->count();
        $AAAAA_A=$Wc1tIH9;
        $Wc1H9=$AAAAA_A<3;
        if ($Wc1H9) {
            $Wc1zAvPvPH9=array();
            $Wc1zAvPvPH9[]='>';
            $Wc1zAvPvPH9[]=0;
            $Wc1zAvPHA=array();
            $Wc1zAvPHA['uniacid']=UNIACID;
            $Wc1zAvPHA['sup_uid']=$A_______;
            $Wc1zAvPHA['first_sup_uid']=$Wc1zAvPvPH9;
            $Wc1zAvPHA['is_distributor']=1;
            $Wc1zAvPHA['distributor_status']=1;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->count();
            $AAAAAA_=$Wc1tIH9;
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['pyramid_transfer']=1;
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            $Wc1zAvPH9['first_sup_uid']=$A_______;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->count();
            $AAAAAAA=$Wc1tIH9;
            $Wc1H9=$AAAAAAA>=3;
            $Wc1HB=(bool)$Wc1H9;
            if (!$Wc1HB) {
                $Wc1HA=$AAAAAA_<$AAAAAAA;
                $Wc1HB=(bool)$Wc1HA;
            }
            if(!($Wc1HB))goto L17793;
            return $A_______;
        }
        L17793:
        $Wc1GiWg=self::getCoveringUser($AAAAA__['sup_uid']);
        return $Wc1GiWg;
}
}
