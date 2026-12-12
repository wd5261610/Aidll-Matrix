<?php
// decompiled from Ladderabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoUser;use app\common\model\bbfxshop\FenxiaoLevel;use think\Db;
class Ladderabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A__A__AA__=$OcxtII5;
        if (empty($A__A__AA__)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A__AA__=$OcxtII5;
        }
        if (!in_array('ladderabonus',(array)$A__A__AA__['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        return ($A__A__AA__['ladderabonus'] ?? null);
}public static function setAbonusCommission($A__AAA__AA)
{
        $__xend_args=array($A__AAA__AA)+func_get_args();
        $A__AAA__AA=$__xend_args[0];
        $OcxBuEt50=array();
        $OcxBuEt50[]=5;
        $OcxBuEt50[]=3;
        $OcxBuEt50[]=5;
        $OcxBuEt50[]=3;
        $OcxBuEt50[]=6;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A__AA_A=$OcxtII5;
        $OcxI5=$A__A__AA_A['status']!=1;
        if ($OcxI5) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=iunserializer($A__AAA__AA['goods_info']);
        $A__A__AAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A__A__AAA_['plugin']);
        $A__A__AAAA=$OcxtII5;
        $OcxI6=(bool)empty($A__A__AAAA['ladderabonus']);
        $OcxI7=!$OcxI6;
        if ($OcxI7) {
            $OcxI5=$A__A__AAAA['ladderabonus']['status']===0;
            $OcxI6=(bool)$OcxI5;
        }
        if ($OcxI6) {
            return false;
        }
        $OcxOiRy294=225;
        $OcxI5=$A__A__AA_A['ladder_abonus_mode']==2;
        if ($OcxI5) {
            $OcxOiRy294=$OcxBuEt50[0]*$OcxBuEt50[4];
            goto L2388;
        }
        $OcxOiRy294=$OcxBuEt50[3]*$OcxBuEt50[3];
        L2388:
        $OcxI5=7*14;
        $OcxI6=$OcxI5-68;
        $OcxI7=$OcxOiRy294==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$A__A__AA_A['ladder_abonus_multiple'];
            $A__A_A____=$OcxtII5;
            $OcxU=empty($A__A_A____);
            if ($OcxU) {
                return false;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_A___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=FenxiaoLevel::getLevels(1);
            $A__A_A__A_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A_A____ as $A__A_A__AA=>$A__A_A_A__){$OcxEc1[$A__A_A__AA]=$A__A_A_A__;};
            $Ocx1i=0;
            L3061:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A_A__AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_A__AA[$Ocx1i];
                $A__A_A__AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A_A__AA];
                $A__A_A_A__=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_A_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A_A_AA_=$OcxtII5;
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($A__A_A_A__['rules'] as $A__A_A_AAA=>$A__A_AA___){$OcxEc2[$A__A_A_AAA]=$A__A_AA___;};
                $Ocx2i=0;
                L3744:
                $OcxI5=$Ocx2i<count($OcxEc2);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc2);
                    $A__A_A_AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__A_A_AAA[$Ocx2i];
                    $A__A_A_AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc2[$A__A_A_AAA];
                    $A__A_AA___=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=round($A__A_AA___['achievement'],2);
                    $A__A_AA___['achievement']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=intval($A__A_AA___['level1_user']);
                    $A__A_AA___['level1_user']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=round($A__A_AA___['reward'],2);
                    $A__A_AA___['reward']=$OcxtII5;
                    $OcxI5=$A__A_AA___['achievement']>=0;
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$A__A_AA___['reward']>0;
                        $OcxI7=(bool)$OcxI6;
                    }
                    if ($OcxI7) {
                        $OcxI5=$A__A_AA___['achievement']==0;
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=true;
                            $A__A_A_AA_=$OcxtII5;
                        }
                        $OcxI5=$A__A_AA___['level1_user']<0;
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=0;
                            $A__A_AA___['level1_user']=$OcxtII5;
                        }
                        unset($OcxtII5);
                        $OcxtII5=$A__A_AA___['level'];
                        $A__A_AA__A=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=false;
                        $A__A_AA_A_=$OcxtII5;
                        $OcxzAI5=array();
                        unset($OcxtII5);
                        $OcxtII5=$OcxzAI5;
                        $A__A_AA___['zt_level']=$OcxtII5;
                        unset($OcxEc3);
                        $OcxEc3=array();
                        foreach($A__A_A__A_ as $A__A_AA_AA=>$A__A_AAA__){$OcxEc3[$A__A_AA_AA]=$A__A_AAA__;};
                        $Ocx3i=0;
                        L6192:
                        $OcxI5=$Ocx3i<count($OcxEc3);
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=array_keys($OcxEc3);
                            $A__A_AA_AA=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=$A__A_AA_AA[$Ocx3i];
                            $A__A_AA_AA=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=$OcxEc3[$A__A_AA_AA];
                            $A__A_AAA__=$OcxtII5;
                            if ($A__A_AA___['level']==$A__A_AA__A) {
                                unset($OcxtII5);
                                $OcxtII5=true;
                                $A__A_AA_A_=$OcxtII5;
                            }
                            if ($A__A_AA_A_) {
                                unset($OcxtII5);
                                $OcxtII5=$A__A_AAA__['id'];
                                $A__A_AA___['zt_level'][]=$OcxtII5;
                            }
                            $Ocx3i=$Ocx3i+1;
                            goto L6192;
                        }
                        unset($OcxtII5);
                        $OcxtII5=$A__A_AA___;
                        $A__A_A_A_A[]=$OcxtII5;
                    }
                    $Ocx2i=$Ocx2i+1;
                    goto L3744;
                }
                $OcxI5=!empty($A__A_A_A_A);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_column($A__A_A_A_A,'achievement');
                    $A__A_AAA_A=$OcxtII5;
                    array_multisort($A__A_AAA_A,SORT_ASC,$A__A_A_A_A);
                    $OcxzAI5=array();
                    $OcxzAI5['rules']=$A__A_A_A_A;
                    $OcxzAI5['users']=$A__A_A_A__['users'];
                    $OcxzAI5['levels']=$A__A_A_A__['levels'];
                    $OcxzAI5['is_zero_achievement']=$A__A_A_AA_;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A__A_A___A[]=$OcxtII5;
                }
                $Ocx1i=$Ocx1i+1;
                goto L3061;
            }
            $OcxU=empty($A__A_A___A);
            if ($OcxU) {
                return false;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_AAAA_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A_A___A as $A__A_A__AA=>$A__A_A_A__){$OcxEc1[$A__A_A__AA]=$A__A_A_A__;};
            $Ocx1i=0;
            L8740:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L35257;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__A_A__AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__A_A__AA[$Ocx1i];
            $A__A_A__AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__A_A__AA];
            $A__A_A_A__=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5['uniacid']=UNIACID;
            $OcxzAI5['is_distributor']=1;
            $OcxzAI5['distributor_status']=1;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_AAAAA=$OcxtII5;
            $OcxI5=!empty($A__A_A_A__['users']);
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5[]='in';
                $OcxzAI5[]=$A__A_A_A__['users'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_AAAAA['id']=$OcxtII5;
            }
            $OcxI5=!empty($A__A_A_A__['levels']);
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5[]='in';
                $OcxzAI5[]=$A__A_A_A__['levels'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_AAAAA['level']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($A__A_AAAAA)->field("id,sup_uid,first_sup_uid,level")->select();
            $A__AA_____=$OcxtII5;
            $OcxU=empty($A__AA_____);
            if ($OcxU) {
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__AA____A=$OcxtII5;
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($A__AA_____ as $A__A_A_AAA=>$A__A_AA___){$OcxEc2[$A__A_A_AAA]=$A__A_AA___;};
                $Ocx2i=0;
                L10632:
                $OcxI5=$Ocx2i<count($OcxEc2);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc2);
                    $A__A_A_AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__A_A_AAA[$Ocx2i];
                    $A__A_A_AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc2[$A__A_A_AAA];
                    $A__A_AA___=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=FenxiaoUser::getAllDown($A__A_AA___['id']);
                    $A__AA___A_=$OcxtII5;
                    $OcxzAI5=array();
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A__AA___AA=$OcxtII5;
                    $OcxI5=!empty($A__AA___A_['ids']);
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$A__AA___A_['ids'];
                        $A__AA___AA=$OcxtII5;
                    }
                    $OcxzAvPvPI5=array();
                    $OcxzAvPvPI5[]='in';
                    $OcxzAvPvPI5[]=$A__AA___AA;
                    $OcxzAvPvPI6=array();
                    $OcxzAvPvPI6[]='<';
                    $OcxzAvPvPI6[]=$A__AAA__AA['order_id'];
                    $OcxzAvPI7=array();
                    $OcxzAvPI7['o.user_id']=$OcxzAvPvPI5;
                    $OcxzAvPI7['o.id']=$OcxzAvPvPI6;
                    $OcxzAvPI8=array();
                    unset($OcxtII5);
                    $OcxtII5=Order::getAchievement($OcxzAvPI7,$OcxzAvPI8,$A__A_AA___['id']);
                    $A__AA__A__=$OcxtII5;
                    $OcxI5=$A__A__AA_A['is_deduct_daquachievement']==1;
                    if ($OcxI5) {
                        $OcxzAvPI5=array();
                        $OcxzAvPI5['uniacid']=UNIACID;
                        $OcxzAvPI5['sup_uid']=$A__A_AA___['id'];
                        unset($OcxtII5);
                        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
                        $A__AA__A_A=$OcxtII5;
                        $OcxI5=!empty($A__AA__A_A);
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=array_column($A__AA__A_A,'id');
                            $A__AA__AA_=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=0;
                            $A__AA__AAA=$OcxtII5;
                            unset($OcxEc3);
                            $OcxEc3=array();
                            foreach($A__AA__A_A as $A__A_A__AA=>$A__A_A_A__){$OcxEc3[$A__A_A__AA]=$A__A_A_A__;};
                            $Ocx3i=0;
                            L13128:
                            $OcxI5=$Ocx3i<count($OcxEc3);
                            if(!($OcxI5))goto L15341;
                            unset($OcxtII5);
                            $OcxtII5=array_keys($OcxEc3);
                            $A__A_A__AA=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=$A__A_A__AA[$Ocx3i];
                            $A__A_A__AA=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=$OcxEc3[$A__A_A__AA];
                            $A__A_A_A__=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=FenxiaoUser::getAllDown($A__A_A_A__['id']);
                            $A__AA_A___=$OcxtII5;
                            $OcxzAI5=array();
                            unset($OcxtII5);
                            $OcxtII5=$OcxzAI5;
                            $A__AA_A__A=$OcxtII5;
                            $OcxI5=!empty($A__AA_A___['ids']);
                            if ($OcxI5) {
                                unset($OcxtII5);
                                $OcxtII5=$A__AA_A___['ids'];
                                $A__AA_A__A=$OcxtII5;
                            }
                            unset($OcxtII5);
                            $OcxtII5=$A__A_A_A__['id'];
                            $A__AA_A__A[]=$OcxtII5;
                            $OcxzAvPvPI5=array();
                            $OcxzAvPvPI5[]='in';
                            $OcxzAvPvPI5[]=$A__AA_A__A;
                            $OcxzAvPvPI6=array();
                            $OcxzAvPvPI6[]='<';
                            $OcxzAvPvPI6[]=$A__AAA__AA['order_id'];
                            $OcxzAvPI7=array();
                            $OcxzAvPI7['o.user_id']=$OcxzAvPvPI5;
                            $OcxzAvPI7['o.id']=$OcxzAvPvPI6;
                            $OcxzAvPI8=array();
                            unset($OcxtII5);
                            $OcxtII5=Order::getAchievement($OcxzAvPI7,$OcxzAvPI8,$A__A_A_A__['id']);
                            $A__AA_A_A_=$OcxtII5;
                            unset($OcxtII5);
                            $OcxtII5=intval($A__AA_A_A_);
                            $A__AA_A_A_=$OcxtII5;
                            $OcxI5=$A__AA_A_A_>$A__AA__AAA;
                            if ($OcxI5) {
                                unset($OcxtII5);
                                $OcxtII5=$A__AA_A_A_;
                                $A__AA__AAA=$OcxtII5;
                            }
                            $Ocx3i=$Ocx3i+1;
                            goto L13128;
                        }
                        L15341:
                        $OcxI5=$A__AA__A__-$A__AA__AAA;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A__AA__A__=$OcxtII5;
                        $OcxnWI5=$A__AA__A__;
                    }
                    unset($OcxtII5);
                    $OcxtII5=intval($A__AA__A__);
                    $A__A_AA___['team_achievement']=$OcxtII5;
                    $OcxI5=$A__A_AA___['team_achievement']>0;
                    $OcxI8=(bool)$OcxI5;
                    if (!$OcxI8) {
                        $OcxI6=$A__A_AA___['team_achievement']==0;
                        $OcxI7=(bool)$OcxI6;
                        if ($OcxI7) {
                            $OcxI7=(bool)$A__A_A_A__['is_zero_achievement'];
                        }
                        $OcxI8=(bool)$OcxI7;
                    }
                    if ($OcxI8) {
                        unset($OcxtII5);
                        $OcxtII5=$A__A_AA___['id'];
                        $A__A_AAAA_[]=$OcxtII5;
                        $OcxzAI5=array();
                        $OcxzAI5['uniacid']=UNIACID;
                        $OcxzAI5['sup_uid']=$A__A_AA___['id'];
                        $OcxzAI5['is_distributor']=1;
                        $OcxzAI5['distributor_status']=1;
                        unset($OcxtII5);
                        $OcxtII5=$OcxzAI5;
                        $A__A_AAAAA=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=Db::name("bbfx_user")->where($A__A_AAAAA)->field('id,level')->select();
                        $A__A_AA___['level1_users']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=count($A__A_AA___['level1_users']);
                        $A__A_AA___['level1_user']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$A__A_AA___;
                        $A__AA____A[]=$OcxtII5;
                    }
                    $Ocx2i=$Ocx2i+1;
                    goto L10632;
                }
                $OcxU=empty($A__AA____A);
                if(!($OcxU))goto L17493;
                goto L23846;
                L17493:
                unset($OcxEc4);
                $OcxEc4=array();
                foreach($A__A_A_A__['rules'] as $A__A_A_AAA=>$A__A_AA___){$OcxEc4[$A__A_A_AAA]=$A__A_AA___;};
                $Ocx4i=0;
                L17649:
                $OcxI5=$Ocx4i<count($OcxEc4);
                if(!($OcxI5))goto L23846;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc4);
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_A_AAA[$Ocx4i];
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc4[$A__A_A_AAA];
                $A__A_AA___=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__AA_A_AA=$OcxtII5;
                $OcxI5=!empty($A__A_AA___['zt_level']);
                if ($OcxI5) {
                    unset($OcxEc5);
                    $OcxEc5=array();
                    foreach($A__AA____A as $A__A_AA_AA=>$A__A_AAA__){$OcxEc5[$A__A_AA_AA]=$A__A_AAA__;};
                    $Ocx5i=0;
                    L18587:
                    $OcxI5=$Ocx5i<count($OcxEc5);
                    if(!($OcxI5))goto L21517;
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc5);
                    $A__A_AA_AA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__A_AA_AA[$Ocx5i];
                    $A__A_AA_AA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc5[$A__A_AA_AA];
                    $A__A_AAA__=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=0;
                    $A__AA__A_A=$OcxtII5;
                    $OcxI5=!empty($A__A_AAA__['level1_users']);
                    if ($OcxI5) {
                        unset($OcxEc6);
                        $OcxEc6=array();
                        foreach($A__A_AAA__['level1_users'] as $A__AA_AA__=>$A__AA_AA_A){$OcxEc6[$A__AA_AA__]=$A__AA_AA_A;};
                        $Ocx6i=0;
                        L19660:
                        $OcxI5=$Ocx6i<count($OcxEc6);
                        if(!($OcxI5))goto L20860;
                        unset($OcxtII5);
                        $OcxtII5=array_keys($OcxEc6);
                        $A__AA_AA__=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$A__AA_AA__[$Ocx6i];
                        $A__AA_AA__=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxEc6[$A__AA_AA__];
                        $A__AA_AA_A=$OcxtII5;
                        if (in_array($A__AA_AA_A['level'],$A__A_AA___['zt_level'])) {
                            $OcxoB3=$A__AA__A_A;
                            $OcxoB4=$A__AA__A_A+1;
                            unset($OcxtII5);
                            $OcxtII5=$OcxoB4;
                            $A__AA__A_A=$OcxtII5;
                        }
                        $Ocx6i=$Ocx6i+1;
                        goto L19660;
                    }
                    L20860:
                    $OcxI5=$A__AA__A_A>=$A__A_AA___['level1_user'];
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$A__AA__A_A;
                        $A__A_AAA__['level1_user']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$A__A_AAA__;
                        $A__AA_A_AA[]=$OcxtII5;
                    }
                    $Ocx5i=$Ocx5i+1;
                    goto L18587;
                }
                unset($OcxtII5);
                $OcxtII5=$A__AA____A;
                $A__AA_A_AA=$OcxtII5;
                L21517:
                $OcxU=empty($A__AA_A_AA);
                if ($OcxU) {
                    $OcxI5=round($A__A_AA___['reward'],2)/100;
                    $OcxI6=$OcxI5*floatval($A__AAA__AA['price']);
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A__AA_AAA_=$OcxtII5;
                    $OcxI5=$A__AA_AAA_>0;
                    if(!($OcxI5))goto L23800;
                    $OcxvPI5=$A__A_A__AA . "-";
                    $OcxvPI6=$OcxvPI5 . $A__A_A_AAA;
                    $OcxzAI5=array();
                    $OcxzAI5["uniacid"]=UNIACID;
                    $OcxzAI5["order_id"]=$A__AAA__AA['order_id'];
                    $OcxzAI5["og_id"]=$A__AAA__AA['id'];
                    $OcxzAI5["goods_id"]=$A__AAA__AA['goods_id'];
                    $OcxzAI5["xd_uid"]=$A__AAA__AA['user_id'];
                    $OcxzAI5["money"]=$A__AA_AAA_;
                    $OcxzAI5["type"]=18;
                    $OcxzAI5["level"]=$A__A_A__AA;
                    $OcxzAI5["extend"]=$OcxvPI6;
                    $OcxzAI5["is_daozhang"]=0;
                    $OcxzAI5["createtime"]=time();
                    unset($OcxtII7);
                    $OcxtII7=$OcxzAI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A__AA_AAAA=$OcxtII5;
                    $OcxzAvPI5=array();
                    $OcxzAvPI5['order_id']=$A__AA_AAAA['order_id'];
                    $OcxzAvPI5['og_id']=$A__AA_AAAA['og_id'];
                    $OcxzAvPI5['type']=$A__AA_AAAA['type'];
                    $OcxzAvPI5['extend']=$A__AA_AAAA['extend'];
                    unset($OcxtII5);
                    $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                    $A__AAA____=$OcxtII5;
                    $OcxU=empty($A__AAA____);
                    if(!($OcxU))goto L23800;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A__AA_AAAA);
                    $A__AAA___A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__AAA___A;
                    $A__AA_AAAA['id']=$OcxtII5;
                    self::setAbonusCommissionItem($A__AA_AAAA,$A__AAA__AA,$A__AA_A_AA,$A__A_A_A__['rules']);
                }
                L23800:
                $Ocx4i=$Ocx4i+1;
                goto L17649;
            }
            L23846:
            $Ocx1i=$Ocx1i+1;
            goto L8740;
        }
        $OcxI5=19*2;
        $OcxI6=$OcxI5-29;
        $OcxI7=$OcxOiRy294==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$A__A__AA_A['ladder_abonus'];
            $A__AAA__A_=$OcxtII5;
            $OcxU=empty($A__AAA__A_);
            if ($OcxU) {
                return false;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_A___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A_A_AA_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AAA__A_ as $A__A_A_AAA=>$A__A_AA___){$OcxEc1[$A__A_A_AAA]=$A__A_AA___;};
            $Ocx1i=0;
            L24547:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_A_AAA[$Ocx1i];
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A_A_AAA];
                $A__A_AA___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_AA___['achievement']);
                $A__A_AA___['achievement']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_AA___['level1_user']);
                $A__A_AA___['level1_user']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=round($A__A_AA___['reward'],2);
                $A__A_AA___['reward']=$OcxtII5;
                $OcxI5=$A__A_AA___['achievement']>=0;
                $OcxI7=(bool)$OcxI5;
                if ($OcxI7) {
                    $OcxI6=$A__A_AA___['reward']>0;
                    $OcxI7=(bool)$OcxI6;
                }
                if ($OcxI7) {
                    $OcxI5=$A__A_AA___['achievement']==0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A__A_A_AA_=$OcxtII5;
                    }
                    $OcxI5=$A__A_AA___['level1_user']<0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=0;
                        $A__A_AA___['level1_user']=$OcxtII5;
                    }
                    unset($OcxtII5);
                    $OcxtII5=$A__A_AA___;
                    $A__A_A___A[]=$OcxtII5;
                }
                $Ocx1i=$Ocx1i+1;
                goto L24547;
            }
            $OcxU=empty($A__A_A___A);
            if ($OcxU) {
                return false;
            }
            unset($OcxtII5);
            $OcxtII5=array_column($A__A_A___A,'achievement');
            $A__A_AAA_A=$OcxtII5;
            array_multisort($A__A_AAA_A,SORT_ASC,$A__A_A___A);
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['is_distributor']=1;
            $OcxzAvPI5['distributor_status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id,sup_uid,first_sup_uid,level")->select();
            $A__AA_____=$OcxtII5;
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__AA____A=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AA_____ as $A__A_A_AAA=>$A__A_AA___){$OcxEc1[$A__A_A_AAA]=$A__A_AA___;};
            $Ocx1i=0;
            L27185:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_A_AAA[$Ocx1i];
                $A__A_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A_A_AAA];
                $A__A_AA___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($A__A_AA___['id']);
                $A__AA___A_=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_AAAA_=$OcxtII5;
                $OcxI5=!empty($A__AA___A_['ids']);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AA___A_['ids'];
                    $A__A_AAAA_=$OcxtII5;
                }
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$A__A_AAAA_;
                $OcxzAvPvPI6=array();
                $OcxzAvPvPI6[]='<';
                $OcxzAvPvPI6[]=$A__AAA__AA['order_id'];
                $OcxzAvPI7=array();
                $OcxzAvPI7['o.user_id']=$OcxzAvPvPI5;
                $OcxzAvPI7['o.id']=$OcxzAvPvPI6;
                $OcxzAvPI8=array();
                unset($OcxtII5);
                $OcxtII5=Order::getAchievement($OcxzAvPI7,$OcxzAvPI8,$A__A_AA___['id']);
                $A__AA__A__=$OcxtII5;
                $OcxI5=$A__A__AA_A['is_deduct_daquachievement']==1;
                if ($OcxI5) {
                    $OcxzAvPI5=array();
                    $OcxzAvPI5['uniacid']=UNIACID;
                    $OcxzAvPI5['sup_uid']=$A__A_AA___['id'];
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
                    $A__AA__A_A=$OcxtII5;
                    $OcxI5=!empty($A__AA__A_A);
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=array_column($A__AA__A_A,'id');
                        $A__AA__AA_=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=0;
                        $A__AA__AAA=$OcxtII5;
                        unset($OcxEc2);
                        $OcxEc2=array();
                        foreach($A__AA__A_A as $A__A_A__AA=>$A__A_A_A__){$OcxEc2[$A__A_A__AA]=$A__A_A_A__;};
                        $Ocx2i=0;
                        L29393:
                        $OcxI5=$Ocx2i<count($OcxEc2);
                        if(!($OcxI5))goto L31390;
                        unset($OcxtII5);
                        $OcxtII5=array_keys($OcxEc2);
                        $A__A_A__AA=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$A__A_A__AA[$Ocx2i];
                        $A__A_A__AA=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxEc2[$A__A_A__AA];
                        $A__A_A_A__=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=FenxiaoUser::getAllDown($A__A_A_A__['id']);
                        $A__AA_A___=$OcxtII5;
                        $OcxzAI5=array();
                        unset($OcxtII5);
                        $OcxtII5=$OcxzAI5;
                        $A__AA_A__A=$OcxtII5;
                        $OcxI5=!empty($A__AA_A___['ids']);
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=$A__AA_A___['ids'];
                            $A__AA_A__A=$OcxtII5;
                        }
                        unset($OcxtII5);
                        $OcxtII5=$A__A_A_A__['id'];
                        $A__AA_A__A[]=$OcxtII5;
                        $OcxzAvPvPI5=array();
                        $OcxzAvPvPI5[]='in';
                        $OcxzAvPvPI5[]=$A__AA_A__A;
                        $OcxzAvPvPI6=array();
                        $OcxzAvPvPI6[]='<';
                        $OcxzAvPvPI6[]=$A__AAA__AA['order_id'];
                        $OcxzAvPI7=array();
                        $OcxzAvPI7['o.user_id']=$OcxzAvPvPI5;
                        $OcxzAvPI7['o.id']=$OcxzAvPvPI6;
                        $OcxzAvPI8=array();
                        unset($OcxtII5);
                        $OcxtII5=Order::getAchievement($OcxzAvPI7,$OcxzAvPI8,$A__A_A_A__['id']);
                        $A__AA_A_A_=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=intval($A__AA_A_A_);
                        $A__AA_A_A_=$OcxtII5;
                        $OcxI5=$A__AA_A_A_>$A__AA__AAA;
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=$A__AA_A_A_;
                            $A__AA__AAA=$OcxtII5;
                        }
                        $Ocx2i=$Ocx2i+1;
                        goto L29393;
                    }
                    L31390:
                    $OcxI5=$A__AA__A__-$A__AA__AAA;
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A__AA__A__=$OcxtII5;
                    $OcxnWI5=$A__AA__A__;
                }
                unset($OcxtII5);
                $OcxtII5=intval($A__AA__A__);
                $A__A_AA___['team_achievement']=$OcxtII5;
                $OcxI5=$A__A_AA___['team_achievement']>0;
                $OcxI8=(bool)$OcxI5;
                if (!$OcxI8) {
                    $OcxI6=$A__A_AA___['team_achievement']==0;
                    $OcxI7=(bool)$OcxI6;
                    if ($OcxI7) {
                        $OcxI7=(bool)$A__A_A_AA_;
                    }
                    $OcxI8=(bool)$OcxI7;
                }
                if ($OcxI8) {
                    $OcxzAvPI5=array();
                    $OcxzAvPI5['uniacid']=UNIACID;
                    $OcxzAvPI5['sup_uid']=$A__A_AA___['id'];
                    $OcxzAvPI5['is_distributor']=1;
                    $OcxzAvPI5['distributor_status']=1;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->count();
                    $A__A_AA___['level1_user']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__A_AA___;
                    $A__AA____A[]=$OcxtII5;
                }
                $Ocx1i=$Ocx1i+1;
                goto L27185;
            }
            $OcxU=empty($A__AA____A);
            if ($OcxU) {
                return false;
            }
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A_A___A as $A__A_A_AAA=>$A__A_AA___){$OcxEc1[$A__A_A_AAA]=$A__A_AA___;};
            $Ocx1i=0;
            L33094:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L35257;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__A_A_AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__A_A_AAA[$Ocx1i];
            $A__A_A_AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__A_A_AAA];
            $A__A_AA___=$OcxtII5;
            $OcxI5=round($A__A_AA___['reward'],2)/100;
            $OcxI6=$OcxI5*floatval($A__AAA__AA['price']);
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A__AA_AAA_=$OcxtII5;
            $OcxI5=$A__AA_AAA_>0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["order_id"]=$A__AAA__AA['order_id'];
                $OcxzAI5["og_id"]=$A__AAA__AA['id'];
                $OcxzAI5["goods_id"]=$A__AAA__AA['goods_id'];
                $OcxzAI5["xd_uid"]=$A__AAA__AA['user_id'];
                $OcxzAI5["money"]=$A__AA_AAA_;
                $OcxzAI5["type"]=18;
                $OcxzAI5["level"]=$A__A_A_AAA;
                $OcxzAI5["extend"]=$A__A_A_AAA;
                $OcxzAI5["is_daozhang"]=0;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__AA_AAAA=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5['order_id']=$A__AA_AAAA['order_id'];
                $OcxzAvPI5['og_id']=$A__AA_AAAA['og_id'];
                $OcxzAvPI5['type']=$A__AA_AAAA['type'];
                $OcxzAvPI5['extend']=$A__AA_AAAA['extend'];
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                $A__AAA____=$OcxtII5;
                $OcxU=empty($A__AAA____);
                if(!($OcxU))goto L35199;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A__AA_AAAA);
                $A__AAA___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAA___A;
                $A__AA_AAAA['id']=$OcxtII5;
                self::setAbonusCommissionItem($A__AA_AAAA,$A__AAA__AA,$A__AA____A,$A__A_A___A);
            }
            L35199:
            $Ocx1i=$Ocx1i+1;
            goto L33094;
        }
        L35257:
        return;
}public function setAbonusCommissionItem($A_A____AAA,$A_A___A___,$A_A___A__A,$A_A___A_A_)
{
        $__xend_args=array($A_A____AAA,$A_A___A___,$A_A___A__A,$A_A___A_A_)+func_get_args();
        $GLOBALS['_']=array($this,self::class,get_parent_class(self::class),get_called_class());
        $A_A____AAA=$__xend_args[0];
        $A_A___A___=$__xend_args[1];
        $A_A___A__A=$__xend_args[2];
        $A_A___A_A_=$__xend_args[3];
        $OcxBuEt51=array();
        $OcxBuEt51[]=2;
        $OcxBuEt51[]=14;
        $OcxBuEt51[]=5;
        $OcxBuEt51[]=18;
        $OcxBuEt51[]=20;
        $OcxU=empty($A_A___A__A);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__AAA_A__=$OcxtII5;
        $OcxI5=$A__AAA_A__['ladder_abonus_mode']==2;
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=explode('-',$A_A____AAA['extend'])[1];
            $A__AAA_A_A=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=$A_A____AAA['level'];
            $A__AAA_A_A=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A__AAA_A__['settlement_abonus_stype']);
        $A__AAA_AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A__AAA_AAA=$OcxtII5;
        $OcxOiRy300=8018;
        $OcxI5=$A__AAA_AA_==1;
        if ($OcxI5) {
            $OcxOiRy300=$OcxBuEt51[0]*$OcxBuEt51[0];
            goto L36997;
        }
        $OcxI5=$A__AAA_AA_==2;
        if ($OcxI5) {
            $OcxOiRy300=$OcxBuEt51[1]*$OcxBuEt51[3];
        }
        L36997:
        $OcxI5=13*12;
        $OcxI6=$OcxI5+96;
        $OcxI7=$OcxOiRy300==$OcxI6;
        if ($OcxI7) {
            $OcxvPI5=date('Y-m-d H:i:s') . " +1 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A__AAA_AAA=$OcxtII5;
            goto L37599;
        }
        $OcxI5=4*7;
        $OcxI6=$OcxI5-24;
        $OcxI7=$OcxOiRy300==$OcxI6;
        if ($OcxI7) {
            $OcxvPI5=date('Y-m-d H:i:s') . " +7 day";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A__AAA_AAA=$OcxtII5;
        }
        L37599:
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__AAAA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_A___A_A_[$A__AAA_A_A];
        $A__AAAA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__AAAA__A['achievement']);
        $A__AAAA_A_=$OcxtII5;
        $OcxOiRy338=8019;
        $OcxI5=$A__AAA_A__['is_ladder_abonus_gld']==1;
        if ($OcxI5) {
            $OcxOiRy338=$OcxBuEt51[0]*$OcxBuEt51[4];
            goto L38099;
        }
        $OcxOiRy338=$OcxBuEt51[4]*$OcxBuEt51[3];
        L38099:
        $OcxI5=11*12;
        $OcxI6=$OcxI5+228;
        $OcxI7=$OcxOiRy338==$OcxI6;
        if ($OcxI7) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_A___A__A as $A__AAAA_AA=>$A__AAAAA__){$OcxEc1[$A__AAAA_AA]=$A__AAAAA__;};
            $Ocx1i=0;
            L38359:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L41959;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAA_AA[$Ocx1i];
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__AAAA_AA];
            $A__AAAAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=-1;
            $A__AAAAA_A=$OcxtII5;
            unset($OcxEc2);
            $OcxEc2=array();
            foreach($A_A___A_A_ as $A__AAAAAA_=>$A__AAAAAAA){$OcxEc2[$A__AAAAAA_]=$A__AAAAAAA;};
            $Ocx2i=0;
            L38934:
            $OcxI5=$Ocx2i<count($OcxEc2);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc2);
                $A__AAAAAA_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAAA_[$Ocx2i];
                $A__AAAAAA_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc2[$A__AAAAAA_];
                $A__AAAAAAA=$OcxtII5;
                $OcxI5=$A__AAAAA__['team_achievement']>=$A__AAAAAAA['achievement'];
                $OcxI7=(bool)$OcxI5;
                if ($OcxI7) {
                    $OcxI6=$A__AAAAA__['level1_user']>=$A__AAAAAAA['level1_user'];
                    $OcxI7=(bool)$OcxI6;
                }
                if ($OcxI7) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AAAAAA_;
                    $A__AAAAA_A=$OcxtII5;
                }
                $Ocx2i=$Ocx2i+1;
                goto L38934;
            }
            $OcxI5=$A__AAAAA_A==$A__AAA_A_A;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA__;
                $A__AAAA___[]=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L38359;
        }
        $OcxI5=5*6;
        $OcxI6=$OcxI5+10;
        $OcxI7=$OcxOiRy338==$OcxI6;
        if ($OcxI7) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_A___A__A as $A__AAAA_AA=>$A__AAAAA__){$OcxEc1[$A__AAAA_AA]=$A__AAAAA__;};
            $Ocx1i=0;
            L40728:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L41959;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAA_AA[$Ocx1i];
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__AAAA_AA];
            $A__AAAAA__=$OcxtII5;
            $OcxI5=!empty($A__AAAA__A);
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AAAAA__['team_achievement']>=$A__AAAA_A_;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$A__AAAAA__['level1_user']>=$A__AAAA__A['level1_user'];
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA__;
                $A__AAAA___[]=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L40728;
        }
        L41959:
        $OcxU=empty($A__AAAA___);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval(count($A__AAAA___));
        $A_A_______=$OcxtII5;
        $OcxI5=$A_A____AAA['money']/$A_A_______;
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_A______A=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=round($A_A______A,2);
        $A_A______A=$OcxtII5;
        $OcxI5=$A_A______A>0;
        if ($OcxI5) {
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_____A_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AAAA___ as $A__AAAA_AA=>$A__AAAAA__){$OcxEc1[$A__AAAA_AA]=$A__AAAAA__;};
            $Ocx1i=0;
            L43035:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_AA[$Ocx1i];
                $A__AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__AAAA_AA];
                $A__AAAAA__=$OcxtII5;
                $OcxI5=$A__AAAAA__['first_sup_uid']>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AAAAA__['first_sup_uid'];
                    $A_A_____A_[]=$OcxtII5;
                    goto L43976;
                }
                $OcxI5=$A__AAAAA__['sup_uid']>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AAAAA__['sup_uid'];
                    $A_A_____A_[]=$OcxtII5;
                }
                L43976:
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A__AAAAA__['id'];
                $OcxzAI5["order_id"]=$A_A___A___['order_id'];
                $OcxzAI5["og_id"]=$A_A___A___['id'];
                $OcxzAI5["goods_id"]=$A_A___A___['goods_id'];
                $OcxzAI5["xd_uid"]=$A_A___A___['user_id'];
                $OcxzAI5["money"]=$A_A______A;
                $OcxzAI5["type"]=19;
                $OcxzAI5["level"]=$A__AAAAA__['level'];
                $OcxzAI5["extend"]=$A_A____AAA['extend'];
                $OcxzAI5["abonus_pid"]=$A_A____AAA['id'];
                $OcxzAI5["is_daozhang"]=0;
                $OcxzAI5["dztime"]=$A__AAA_AAA;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_A_____AA=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5['order_id']=$A_A_____AA['order_id'];
                $OcxzAvPI5['og_id']=$A_A_____AA['og_id'];
                $OcxzAvPI5['type']=$A_A_____AA['type'];
                $OcxzAvPI5['user_id']=$A_A_____AA['user_id'];
                $OcxzAvPI5['abonus_pid']=$A_A_____AA['abonus_pid'];
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                $A_A____A__=$OcxtII5;
                if (empty($A_A____A__)) {
                    Db::name("bbfx_fenxiao_order")->insert($A_A_____AA);
                }
                $Ocx1i=$Ocx1i+1;
                goto L43035;
            }
            unset($OcxtII5);
            $OcxtII5=round($A__AAA_A__['ladder_abonus_pingji_rate'],2);
            $A_A____A_A=$OcxtII5;
            $OcxI5=$A__AAA_A__['is_ladder_abonus_pingji']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A____A_A>0;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI8=(bool)$OcxI7;
            if ($OcxI8) {
                $OcxI8=(bool)empty($A_A_____A_);
            }
            if(!($OcxI8))goto L48628;
            $OcxvPI5=$A_A____A_A/100;
            $OcxvPI6=$A_A______A*$OcxvPI5;
            unset($OcxtII7);
            $OcxtII7=round($OcxvPI6,2);
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A_A____AA_=$OcxtII5;
            $OcxI5=$A_A____AA_>0;
            if(!($OcxI5))goto L48628;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AAAA___ as $A__AAAA_AA=>$A__AAAAA__){$OcxEc1[$A__AAAA_AA]=$A__AAAAA__;};
            $Ocx1i=0;
            L46323:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L48628;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAA_AA[$Ocx1i];
            $A__AAAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__AAAA_AA];
            $A__AAAAA__=$OcxtII5;
            $OcxI5=!in_array($A__AAAAA__['id'],$A_A_____A_);
            if ($OcxI5) {
                $OcxU=in_array($A__AAAAA__['id'],$A_A_____A_);
                if(!($OcxU))goto L48546;
                $OcxvPI5='pj_' . $A_A____AAA['extend'];
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A__AAAAA__['id'];
                $OcxzAI5["order_id"]=$A_A___A___['order_id'];
                $OcxzAI5["og_id"]=$A_A___A___['id'];
                $OcxzAI5["goods_id"]=$A_A___A___['goods_id'];
                $OcxzAI5["xd_uid"]=$A_A___A___['user_id'];
                $OcxzAI5["money"]=$A_A____AA_;
                $OcxzAI5["type"]=40;
                $OcxzAI5["level"]=$A__AAAAA__['level'];
                $OcxzAI5["extend"]=$OcxvPI5;
                $OcxzAI5["abonus_pid"]=$A_A____AAA['id'];
                $OcxzAI5["is_daozhang"]=0;
                $OcxzAI5["dztime"]=$A__AAA_AAA;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII6);
                $OcxtII6=$OcxzAI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A_____AA=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5['order_id']=$A_A_____AA['order_id'];
                $OcxzAvPI5['og_id']=$A_A_____AA['og_id'];
                $OcxzAvPI5['type']=$A_A_____AA['type'];
                $OcxzAvPI5['user_id']=$A_A_____AA['user_id'];
                $OcxzAvPI5['abonus_pid']=$A_A_____AA['abonus_pid'];
                $OcxzAvPI5['extend']=$A_A_____AA['extend'];
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                $A_A____A__=$OcxtII5;
                $OcxU=empty($A_A____A__);
                if(!($OcxU))goto L48546;
                Db::name("bbfx_fenxiao_order")->insert($A_A_____AA);
            }
            L48546:
            $Ocx1i=$Ocx1i+1;
            goto L46323;
        }
        L48628:
        return;
}
}
