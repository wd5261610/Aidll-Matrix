<?php
// decompiled from Npingji.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class Npingji extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($JaftIFP);
        $JaftIFP=$_W['base'];
        $A_A_A_A__=$JaftIFP;
        if (empty($A_A_A_A__)) {
            unset($JaftIFP);
            $JaftIFP=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A_A_A__=$JaftIFP;
        }
        if (!in_array('npingji',(array)$A_A_A_A__['pay_plugin'])) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        return ($A_A_A_A__['npingji'] ?? null);
}public static function setCommission($A_A_AAAA_,$A_A_AAAAA,$A_AA_____)
{
        $__xend_args=array($A_A_AAAA_,$A_A_AAAAA,$A_AA_____)+func_get_args();
        $A_A_AAAA_=$__xend_args[0];
        $A_A_AAAAA=$__xend_args[1];
        $A_AA_____=$__xend_args[2];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $A_A_A_A_A=$JaftIFP;
        $JafFP=$A_A_A_A_A['status']!=1;
        if ($JafFP) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=User::getInfo($A_AA_____);
        $A_A_A_AA_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=iunserializer($A_A_AAAA_['goods_info']);
        $A_A_A_AAA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=FenxiaoLevel::getLevels(1);
        $A_A_AA___=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=$A_A_A_AAA['plugin'];
        $A_A_AA__A=$JaftIFP;
        $JafFP=!empty($A_A_AA__A);
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=!empty($A_A_AA__A['npingji']);
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=$A_A_AA__A['npingji'];
            $A_A_AA_A_=$JaftIFP;
        } else {
            $JafzAvPFP=array();
            $JafzAFQ=array();
            $JafzAFQ['status']=1;
            $JafzAFQ['inde_rule']=0;
            $JafzAFQ['reward']=$JafzAvPFP;
            unset($JaftIFP);
            $JaftIFP=$JafzAFQ;
            $A_A_AA_A_=$JaftIFP;
        }
        $JafFP=$A_A_AA_A_['status']!=1;
        if ($JafFP) {
            return false;
        }
        $JafzAvPFP=array();
        $JafzAvPFP['uniacid']=UNIACID;
        $JafzAvPFP['user_id']=$A_AA_____;
        $JafzAvPFP['order_type']=0;
        $JafzAvPFP['type']=1;
        $JafzAvPFP['money_type']=3;
        $JafzAvPFP['order_id']=$A_A_AAAA_['order_id'];
        $JafzAvPFP['og_id']=$A_A_AAAA_['id'];
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->value("money");
        $A_A_AA_AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=round($A_A_AA_AA,2);
        $A_A_AA_AA=$JaftIFP;
        $JafFP=$A_A_AA___[$A_A_A_AA_['level']]['is_npingji']!=1;
        if ($JafFP) {
            return false;
        }
        $JafFP=$A_A_A_A_A['reward_calculate']!=1;
        if (!($JafFP)) {
            unset($JaftIFP);
            $JaftIFP=0;
            $A_A_AAA__=$JaftIFP;
            $JafFP=$A_A_AA_A_['inde_rule']==1;
            if ($JafFP) {
                $JafvPvPFP='level' . $A_A_A_AA_['level'];
                unset($JaftIFQ);
                $JaftIFQ=floatval($A_A_AA_A_['reward'][$JafvPvPFP]['money1']);
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $A_A_AAA_A=$JaftIFP;
                $JafvPvPFP='level' . $A_A_A_AA_['level'];
                $JafFQ=floatval($A_A_AA_A_['reward'][$JafvPvPFP]['money2'])*$A_A_AAAA_['total'];
                unset($JaftIFR);
                $JaftIFR=$JafFQ;
                unset($JaftIFP);
                $JaftIFP=$JaftIFR;
                $A_A_AAA__=$JaftIFP;
                $JafFP=$A_A_AAA_A>0;
                if(!($JafFP))goto L5629;
                $JafFP=$A_A_AAA_A/100;
                $JafFQ=$JafFP*$A_A_AA_AA;
                unset($JaftIFR);
                $JaftIFR=$JafFQ;
                unset($JaftIFP);
                $JaftIFP=$JaftIFR;
                $A_A_AAA__=$JaftIFP;
                goto L5629;
            }
            $JafFP=floatval($A_A_AA___[$A_A_A_AA_['level']]['npingji_reward'])/100;
            $JafFQ=$JafFP*$A_A_AA_AA;
            unset($JaftIFR);
            $JaftIFR=$JafFQ;
            unset($JaftIFP);
            $JaftIFP=$JaftIFR;
            $A_A_AAA__=$JaftIFP;
            L5629:
            unset($JaftIFP);
            $JaftIFP=$A_A_AAA__;
            $A_A_AAAAA[$A_A_A_AA_['level']]['npingji_reward']=$JaftIFP;
        } else {
            unset($JaftIFP);
            $JaftIFP=round($A_A_AAAAA[$A_A_A_AA_['level']]['npingji_reward'],2);
            $A_A_AAA__=$JaftIFP;
        }
        $JafFP=$A_A_A_A_A['deduct_direction']==1;
        if (!($JafFP)) {
            $JafzAvPFP=array();
            $JafzAvPFP[]=$A_A_A_AA_['id'];
            $JafGiWg=self::setCommissionUpLayer($A_A_A_AA_['sup_uid'],$A_A_AAAA_,$A_A_AAAAA,$A_A_A_AA_['level'],0,0,$A_A_AA___,$JafzAvPFP);
            return $JafGiWg;
        } else {
            $JafFP=$A_A_AA_AA<=0;
            $JafFR=(bool)$JafFP;
            if (!$JafFR) {
                $JafFQ=$A_A_AAA__<=0;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                return false;
            }
            $JafGiWg=self::setCommissionDownLayer($A_A_A_AA_['sup_uid'],$A_A_A_AA_['level'],$A_A_AAA__,0,$A_A_AA_AA,$A_A_AAAA_,$A_A_AA___);
            return $JafGiWg;
        }
        return;
}public static function setCommissionUpLayer($A_AA_A_A_,$A_AA_A_AA,$A_AA_AA__,$A_AA_AA_A,$A_AA_AAA_,$A_AA_AAAA,$A_AAA____,$A_AAA___A)
{
        $__xend_args=array($A_AA_A_A_,$A_AA_A_AA,$A_AA_AA__,$A_AA_AA_A,$A_AA_AAA_,$A_AA_AAAA,$A_AAA____,$A_AAA___A)+func_get_args();
        $A_AA_A_A_=$__xend_args[0];
        $A_AA_A_AA=$__xend_args[1];
        $A_AA_AA__=$__xend_args[2];
        $A_AA_AA_A=$__xend_args[3];
        $A_AA_AAA_=$__xend_args[4];
        $A_AA_AAAA=$__xend_args[5];
        $A_AAA____=$__xend_args[6];
        $A_AAA___A=$__xend_args[7];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $A_AA____A=$JaftIFP;
        $JafFP=$A_AA____A['status']!=1;
        $JafFQ=(bool)$JafFP;
        $JafFR=!$JafFQ;
        if ($JafFR) {
            $JafFQ=(bool)in_array($A_AA_A_A_,$A_AAA___A);
        }
        if ($JafFQ) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=User::getInfo($A_AA_A_A_);
        $A_AA___A_=$JaftIFP;
        $JafU=empty($A_AA___A_);
        if ($JafU) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=max(1,$A_AA____A['layer']);
        $A_AA___AA=$JaftIFP;
        $JafFP=$A_AAA____[$A_AA___A_['level']]['is_npingji']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$A_AAA____[$A_AA___A_['level']]['sort']===$A_AAA____[$A_AA_AA_A]['sort'];
            $JafFR=(bool)$JafFQ;
        }
        $JafFT=(bool)$JafFR;
        if ($JafFT) {
            $JafFS=$A_AA___A_['is_distributor']==1;
            $JafFT=(bool)$JafFS;
        }
        $JafFV=(bool)$JafFT;
        if ($JafFV) {
            $JafFU=$A_AA___A_['distributor_status']==1;
            $JafFV=(bool)$JafFU;
        }
        $JafFX=(bool)$JafFV;
        if ($JafFX) {
            $JafFW=$A_AA_AAA_<$A_AA___AA;
            $JafFX=(bool)$JafFW;
        }
        if ($JafFX) {
            $JafoB2=$A_AA_AAA_;
            $JafoB3=$A_AA_AAA_+1;
            unset($JaftIFP);
            $JaftIFP=$JafoB3;
            $A_AA_AAA_=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=round($A_AA_AA__[$A_AA___A_['level']]['npingji_reward'],2);
            $A_AA__A__=$JaftIFP;
            $JafFP=$A_AA__A__>0;
            if(!($JafFP))goto L14642;
            $JafFP=$A_AA_AAAA+$A_AA__A__;
            unset($JaftIFQ);
            $JaftIFQ=$JafFP;
            $A_AA_AAAA=$JaftIFQ;
            $JafnWFP=$A_AA_AAAA;
            $JafzAFP=array();
            $JafzAFP["uniacid"]=UNIACID;
            $JafzAFP["user_id"]=$A_AA___A_['id'];
            $JafzAFP["order_id"]=$A_AA_A_AA['order_id'];
            $JafzAFP["og_id"]=$A_AA_A_AA['id'];
            $JafzAFP["goods_id"]=$A_AA_A_AA['goods_id'];
            $JafzAFP["xd_uid"]=$A_AA_A_AA['user_id'];
            $JafzAFP["money"]=$A_AA__A__;
            $JafzAFP["type"]=35;
            $JafzAFP["level"]=$A_AA___A_['level'];
            $JafzAFP["layer"]=$A_AA_AAA_;
            $JafzAFP["is_daozhang"]=0;
            $JafzAFP["createtime"]=time();
            unset($JaftIFP);
            $JaftIFP=$JafzAFP;
            $A_AA__A_A=$JaftIFP;
            $JafzAvPFP=array();
            $JafzAvPFP['order_id']=$A_AA__A_A['order_id'];
            $JafzAvPFP['og_id']=$A_AA__A_A['og_id'];
            $JafzAvPFP['type']=$A_AA__A_A['type'];
            $JafzAvPFP['level']=$A_AA__A_A['level'];
            $JafzAvPFP['layer']=$A_AA__A_A['layer'];
            unset($JaftIFP);
            $JaftIFP=Fenxiao::is_existenceCommission1($JafzAvPFP);
            $A_AA__AA_=$JaftIFP;
            $JafU=empty($A_AA__AA_);
            if(!($JafU))goto L14642;
            Db::name("bbfx_fenxiao_order")->insert($A_AA__A_A);
        } else {
            $JafFP=$A_AA___A_['is_distributor']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$A_AA___A_['distributor_status']==1;
                $JafFR=(bool)$JafFQ;
            }
            $JafFT=(bool)$JafFR;
            if ($JafFT) {
                $JafFS=$A_AAA____[$A_AA___A_['level']]['sort']>$A_AAA____[$A_AA_AA_A]['sort'];
                $JafFT=(bool)$JafFS;
            }
            if(!($JafFT))goto L14642;
            $JafFP=$A_AA_AAAA>0;
            if ($JafFP) {
                $JafFP=!empty($A_AA____A['deduct_item']);
                if ($JafFP) {
                    unset($JaftIFP);
                    $JaftIFP=$A_AA____A['deduct_item'];
                    $A_AA__AAA=$JaftIFP;
                    if (in_array(1,$A_AA__AAA)) {
                        $JafzAvPFP=array();
                        $JafzAvPFP['uniacid']=UNIACID;
                        $JafzAvPFP['order_type']=0;
                        $JafzAvPFP['user_id']=$A_AA___A_['id'];
                        $JafzAvPFP['type']=4;
                        $JafzAvPFP['money_type']=3;
                        $JafzAvPFP['order_id']=$A_AA_A_AA['order_id'];
                        $JafzAvPFP['og_id']=$A_AA_A_AA['id'];
                        unset($JaftIFP);
                        $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->find();
                        $A_AA_A___=$JaftIFP;
                        $JafFQ=(bool)empty($A_AA_A___);
                        if ($JafFQ) {
                            $JafFP=count($A_AA__AAA)>1;
                            $JafFQ=(bool)$JafFP;
                        }
                        if(!($JafFQ))goto L13832;
                        $JafzAvPFP=array();
                        $JafzAvPFP['uniacid']=UNIACID;
                        $JafzAvPFP['order_type']=0;
                        $JafzAvPFP['user_id']=$A_AA___A_['id'];
                        $JafzAvPFP['type']=5;
                        $JafzAvPFP['money_type']=3;
                        $JafzAvPFP['order_id']=$A_AA_A_AA['order_id'];
                        $JafzAvPFP['og_id']=$A_AA_A_AA['id'];
                        unset($JaftIFP);
                        $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->find();
                        $A_AA_A___=$JaftIFP;
                        goto L13832;
                    }
                    $JafzAvPFP=array();
                    $JafzAvPFP['uniacid']=UNIACID;
                    $JafzAvPFP['order_type']=0;
                    $JafzAvPFP['user_id']=$A_AA___A_['id'];
                    $JafzAvPFP['type']=5;
                    $JafzAvPFP['money_type']=3;
                    $JafzAvPFP['order_id']=$A_AA_A_AA['order_id'];
                    $JafzAvPFP['og_id']=$A_AA_A_AA['id'];
                    unset($JaftIFP);
                    $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->find();
                    $A_AA_A___=$JaftIFP;
                    goto L13832;
                }
                $JafzAvPFP=array();
                $JafzAvPFP['uniacid']=UNIACID;
                $JafzAvPFP['order_type']=0;
                $JafzAvPFP['user_id']=$A_AA___A_['id'];
                $JafzAvPFP['type']=4;
                $JafzAvPFP['money_type']=3;
                $JafzAvPFP['order_id']=$A_AA_A_AA['order_id'];
                $JafzAvPFP['og_id']=$A_AA_A_AA['id'];
                unset($JaftIFP);
                $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->find();
                $A_AA_A___=$JaftIFP;
                L13832:
                $JafFP=!empty($A_AA_A___);
                if(!($JafFP))goto L14405;
                $JafFP=$A_AA_A___['money']-$A_AA_AAAA;
                unset($JaftIFQ);
                $JaftIFQ=$JafFP;
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $A_AA_A__A=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=max(0,$A_AA_A__A);
                $A_AA_A__A=$JaftIFP;
                $JafzAvPFP=array();
                $JafzAvPFP['id']=$A_AA_A___['id'];
                $JafzAvPFQ=array();
                $JafzAvPFQ['money']=$A_AA_A__A;
                Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->update($JafzAvPFQ);
            }
            L14405:
            unset($JaftIFP);
            $JaftIFP=0;
            $A_AA_AAAA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$A_AA___A_['level'];
            $A_AA_AA_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=0;
            $A_AA_AAA_=$JaftIFP;
        }
        L14642:
        unset($JaftIFP);
        $JaftIFP=$A_AA___A_["id"];
        $A_AAA___A[]=$JaftIFP;
        $JafGiWg=self::setCommissionUpLayer($A_AA___A_['sup_uid'],$A_AA_A_AA,$A_AA_AA__,$A_AA_AA_A,$A_AA_AAA_,$A_AA_AAAA,$A_AAA____,$A_AAA___A);
        return $JafGiWg;
}public static function setCommissionDownLayer($A_AAAA___,$A_AAAA__A,$A_AAAA_A_,$A_AAAA_AA,$A_AAAAA__,$A_AAAAA_A,$A_AAAAAA_,$A_AAAAAAA=[])
{
        $__xend_args=array($A_AAAA___,$A_AAAA__A,$A_AAAA_A_,$A_AAAA_AA,$A_AAAAA__,$A_AAAAA_A,$A_AAAAAA_,$A_AAAAAAA)+func_get_args();
        $A_AAAA___=$__xend_args[0];
        $A_AAAA__A=$__xend_args[1];
        $A_AAAA_A_=$__xend_args[2];
        $A_AAAA_AA=$__xend_args[3];
        $A_AAAAA__=$__xend_args[4];
        $A_AAAAA_A=$__xend_args[5];
        $A_AAAAAA_=$__xend_args[6];
        $A_AAAAAAA=$__xend_args[7];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $A_AAA__A_=$JaftIFP;
        $JafFP=$A_AAA__A_['status']!=1;
        if ($JafFP) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=max(1,$A_AAA__A_['layer']);
        $A_AAA__AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=User::getInfo($A_AAAA___);
        $A_AAA_A__=$JaftIFP;
        $JafU=in_array($A_AAA_A__['id'],$A_AAAAAAA);
        if ($JafU) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=$A_AAA_A__['id'];
        $A_AAAAAAA[]=$JaftIFP;
        $JafFP=$A_AAAA_AA>=$A_AAA__AA;
        $JafFR=(bool)$JafFP;
        $JafFU=!$JafFR;
        if ($JafFU) {
            $JafFQ=$A_AAAAA__<=0;
            $JafFR=(bool)$JafFQ;
        }
        $JafFS=(bool)$JafFR;
        $JafFT=!$JafFS;
        if ($JafFT) {
            $JafFS=(bool)empty($A_AAA_A__);
        }
        if ($JafFS) {
            $JafFP=$A_AAAA_AA>0;
            if ($JafFP) {
                $JafzAvPFP=array();
                $JafzAvPFP['uniacid']=UNIACID;
                $JafzAvPFP['order_type']=0;
                $JafzAvPFP['type']=1;
                $JafzAvPFP['money_type']=3;
                $JafzAvPFP['order_id']=$A_AAAAA_A['order_id'];
                $JafzAvPFP['og_id']=$A_AAAAA_A['id'];
                unset($JaftIFP);
                $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->find();
                $A_AAA_A_A=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=max(0,$A_AAAAA__);
                $A_AAAAA__=$JaftIFP;
                $JafFP=!empty($A_AAA_A_A);
                if(!($JafFP))goto L17659;
                $JafzAvPFP=array();
                $JafzAvPFP['id']=$A_AAA_A_A['id'];
                $JafzAvPFQ=array();
                $JafzAvPFQ['money']=$A_AAAAA__;
                Db::name("bbfx_fenxiao_order")->where($JafzAvPFP)->update($JafzAvPFQ);
            }
            L17659:
            return true;
        }
        $JafFP=$A_AAAAAA_[$A_AAA_A__['level']]['is_npingji']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$A_AAAAAA_[$A_AAA_A__['level']]['sort']===$A_AAAAAA_[$A_AAAA__A]['sort'];
            $JafFR=(bool)$JafFQ;
        }
        $JafFT=(bool)$JafFR;
        if ($JafFT) {
            $JafFS=$A_AAA_A__['is_distributor']==1;
            $JafFT=(bool)$JafFS;
        }
        $JafFV=(bool)$JafFT;
        if ($JafFV) {
            $JafFU=$A_AAA_A__['distributor_status']==1;
            $JafFV=(bool)$JafFU;
        }
        if ($JafFV) {
            $JafoB3=$A_AAAA_AA;
            $JafoB4=$A_AAAA_AA+1;
            unset($JaftIFP);
            $JaftIFP=$JafoB4;
            $A_AAAA_AA=$JaftIFP;
            $JafzAFP=array();
            $JafzAFP["uniacid"]=UNIACID;
            $JafzAFP["user_id"]=$A_AAA_A__['id'];
            $JafzAFP["order_id"]=$A_AAAAA_A['order_id'];
            $JafzAFP["og_id"]=$A_AAAAA_A['id'];
            $JafzAFP["goods_id"]=$A_AAAAA_A['goods_id'];
            $JafzAFP["xd_uid"]=$A_AAAAA_A['user_id'];
            $JafzAFP["money"]=$A_AAAA_A_;
            $JafzAFP["type"]=35;
            $JafzAFP["level"]=$A_AAA_A__['level'];
            $JafzAFP["layer"]=$A_AAAA_AA;
            $JafzAFP["is_daozhang"]=0;
            $JafzAFP["createtime"]=time();
            unset($JaftIFP);
            $JaftIFP=$JafzAFP;
            $A_AAA_AA_=$JaftIFP;
            $JafFP=$A_AAA_AA_['money']>$A_AAAAA__;
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=$A_AAAAA__;
                $A_AAA_AA_['money']=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=0;
                $A_AAAAA__=$JaftIFP;
                goto L19553;
            }
            $JafFP=$A_AAAAA__-$A_AAAA_A_;
            unset($JaftIFQ);
            $JaftIFQ=$JafFP;
            $A_AAAAA__=$JaftIFQ;
            $JafnWFP=$A_AAAAA__;
            L19553:
            $JafzAvPFP=array();
            $JafzAvPFP['order_id']=$A_AAA_AA_['order_id'];
            $JafzAvPFP['og_id']=$A_AAA_AA_['og_id'];
            $JafzAvPFP['type']=$A_AAA_AA_['type'];
            $JafzAvPFP['level']=$A_AAA_AA_['level'];
            $JafzAvPFP['layer']=$A_AAA_AA_['layer'];
            unset($JaftIFP);
            $JaftIFP=Fenxiao::is_existenceCommission1($JafzAvPFP);
            $A_AAA_AAA=$JaftIFP;
            $JafU=empty($A_AAA_AAA);
            if(!($JafU))goto L20103;
            Db::name("bbfx_fenxiao_order")->insert($A_AAA_AA_);
        }
        L20103:
        $JafGiWg=self::setCommissionDownLayer($A_AAA_A__['sup_uid'],$A_AAAA__A,$A_AAAA_A_,$A_AAAA_AA,$A_AAAAA__,$A_AAAAA_A,$A_AAAAAA_,$A_AAAAAAA);
        return $JafGiWg;
}
}
