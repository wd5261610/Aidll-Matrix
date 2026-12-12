<?php
// decompiled from RepurchaseJiandan.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class RepurchaseJiandan extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Wc1tIH9);
        $Wc1tIH9=$_W['base'];
        $A_AA__A_=$Wc1tIH9;
        if (empty($A_AA__A_)) {
            unset($Wc1tIH9);
            $Wc1tIH9=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AA__A_=$Wc1tIH9;
        }
        $Wc1H9=!in_array('repurchase_jiandan',(array)$A_AA__A_['pay_plugin']);
        if ($Wc1H9) {
            $Wc1zAH9=array();
            return $Wc1zAH9;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=$A_AA__A_['fenxiao']['status'];
        $A_AA__A_['repurchase_jiandan']['fenxiao_status']=$Wc1tIH9;
        $Wc1H9=$A_AA__A_['repurchase_jiandan']['layer']<=0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=12;
            $A_AA__A_['repurchase_jiandan']['layer']=$Wc1tIH9;
        }
        return ($A_AA__A_['repurchase_jiandan'] ?? null);
}public static function settlement($AA______)
{
        $__xend_args=array($AA______)+func_get_args();
        $AA______=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $A_AA__AA=$Wc1tIH9;
        $Wc1H9=$A_AA__AA['status']!=1;
        $Wc1HA=(bool)$Wc1H9;
        $Wc1HB=!$Wc1HA;
        if ($Wc1HB) {
            $Wc1HA=(bool)empty($A_AA__AA['repurchase_goods']);
        }
        if ($Wc1HA) {
            return __json(0,'未开启');
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9["uniacid"]=UNIACID;
        $Wc1zAvPH9["id"]=$AA______;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_order")->where($Wc1zAvPH9)->find();
        $A_AA_A__=$Wc1tIH9;
        $Wc1U=empty($A_AA_A__);
        if ($Wc1U) {
            return __json(0,'订单不存在');
        }
        $Wc1H9=$A_AA_A__['is_pay']!=1;
        if ($Wc1H9) {
            return __json(0,'未支付');
        }
        $Wc1H9=$A_AA_A__['refund_status']==1;
        $Wc1HB=(bool)$Wc1H9;
        if (!$Wc1HB) {
            $Wc1HA=$A_AA_A__['refund_status']==0;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            return __json(0,'订单已申请售后');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_AA_A__['user_id']);
        $A_AA_A_A=$Wc1tIH9;
        $Wc1U=empty($A_AA_A_A);
        if ($Wc1U) {
            return __json(0,'下单用户信息错误');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=0;
        $A_AA_AA_=$Wc1tIH9;
        $Wc1H9=$A_AA_A__['mid']>0;
        if ($Wc1H9) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['id']=$A_AA_A__['mid'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_merchant")->where($Wc1zAvPH9)->find();
            $A_AA_AAA=$Wc1tIH9;
            $Wc1HA=(bool)empty($A_AA_AAA);
            if (!$Wc1HA) {
                $Wc1H9=$A_AA_AAA['is_fenxiao']!=1;
                $Wc1HA=(bool)$Wc1H9;
            }
            if ($Wc1HA) {
                return false;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=round($A_AA_AAA['commission_rate'],2);
            $A_AA_AA_=$Wc1tIH9;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=$A_AA_AA_;
        $A_AA_A__['merchant_commission_rate']=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=explode(",",$A_AA__AA['repurchase_goods']);
        $A_AAA___=$Wc1tIH9;
        $Wc1zAvPH9=array();
        $Wc1zAvPH9["uniacid"]=UNIACID;
        $Wc1zAvPH9["order_id"]=$A_AA_A__['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_order_goods")->where($Wc1zAvPH9)->select();
        $A_AAA__A=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=FenxiaoLevel::getLevels();
        $A_AAA_A_=$Wc1tIH9;
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($A_AAA__A as $A_AAA_AA=>$A_AAAA__){$Wc1Ec1[$A_AAA_AA]=$A_AAAA__;};
        $Wc11i=0;
        L5497:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $A_AAA_AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A_AAA_AA[$Wc11i];
            $A_AAA_AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$A_AAA_AA];
            $A_AAAA__=$Wc1tIH9;
            $Wc1U=in_array($A_AAAA__['goods_id'],$A_AAA___);
            if ($Wc1U) {
                unset($Wc1tIH9);
                $Wc1tIH9=floatval($A_AAAA__['profit_amount']);
                $A_AAAA_A=$Wc1tIH9;
                $Wc1H9=$A_AAAA_A>0;
                if ($Wc1H9) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=$A_AAAA_A;
                    $A_AAAA__['price']=$Wc1tIH9;
                }
                unset($Wc1tIH9);
                $Wc1tIH9=iunserializer($A_AAAA__['goods_info']);
                $A_AAAAA_=$Wc1tIH9;
                $Wc1H9=$A_AAAAA_['is_fenxiao']==1;
                if(!($Wc1H9))goto L8290;
                $Wc1H9=$A_AA_A__['mid']>0;
                if ($Wc1H9) {
                    $Wc1H9=$A_AA_AA_>0;
                    if ($Wc1H9) {
                        $Wc1vPH9=$A_AA_AA_/100;
                        $Wc1vPHA=$Wc1vPH9*$A_AAAA__['price'];
                        unset($Wc1tIHB);
                        $Wc1tIHB=round($Wc1vPHA,2);
                        unset($Wc1tIH9);
                        $Wc1tIH9=$Wc1tIHB;
                        $A_AAAA__['price']=$Wc1tIH9;
                        goto L8072;
                    }
                    unset($Wc1tIH9);
                    $Wc1tIH9=0;
                    $A_AAAA__['price']=$Wc1tIH9;
                }
                L8072:
                unset($Wc1tIH9);
                $Wc1tIH9=Fenxiao::getCommissionSet($A_AAA_A_,$A_AAAA__,$A_AA_A_A);
                $A_AAAAAA=$Wc1tIH9;
                self::setJiandanReward($A_AAAA__,$A_AAAAAA,$A_AA_A_A);
            }
            L8290:
            $Wc11i=$Wc11i+1;
            goto L5497;
        }
        return;
}public static function addRewardPermission($AA__AAAA)
{
        $__xend_args=array($AA__AAAA)+func_get_args();
        $AA__AAAA=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AA_____A=$Wc1tIH9;
        $Wc1H9=$AA_____A['status']!=1;
        $Wc1HA=(bool)$Wc1H9;
        $Wc1HB=!$Wc1HA;
        if ($Wc1HB) {
            $Wc1HA=(bool)empty($AA_____A['repurchase_goods']);
        }
        if ($Wc1HA) {
            return __json(0,'未开启');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=explode(",",$AA_____A['repurchase_goods']);
        $AA____A_=$Wc1tIH9;
        $Wc1zAvPvPH9=array();
        $Wc1zAvPvPH9[]='>=';
        $Wc1zAvPvPH9[]=1;
        $Wc1zAvPvPvPHA=array();
        $Wc1zAvPvPvPHA[]=-1;
        $Wc1zAvPvPvPHA[]=2;
        $Wc1zAvPvPHB=array();
        $Wc1zAvPvPHB[]='in';
        $Wc1zAvPvPHB[]=$Wc1zAvPvPvPHA;
        $Wc1zAvPHC=array();
        $Wc1zAvPHC['uniacid']=UNIACID;
        $Wc1zAvPHC['id']=$AA__AAAA;
        $Wc1zAvPHC['status']=$Wc1zAvPvPH9;
        $Wc1zAvPHC['refund_status']=$Wc1zAvPvPHB;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_order")->where($Wc1zAvPHC)->find();
        $AA____AA=$Wc1tIH9;
        $Wc1U=empty($AA____AA);
        if ($Wc1U) {
            return __json(0,'订单不存在');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AA____AA['user_id']);
        $AA___A__=$Wc1tIH9;
        $Wc1HA=(bool)empty($AA___A__);
        if (!$Wc1HA) {
            $Wc1H9=$AA___A__['is_distributor']!=1;
            $Wc1HA=(bool)$Wc1H9;
        }
        $Wc1HC=(bool)$Wc1HA;
        if (!$Wc1HC) {
            $Wc1HB=$AA___A__['distributor_status']!=1;
            $Wc1HC=(bool)$Wc1HB;
        }
        if ($Wc1HC) {
            return __json(0,'用户还不是分销商');
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=UNIACID;
        $Wc1zAvPH9['order_id']=$AA____AA['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_order_goods")->where($Wc1zAvPH9)->field("id,user_id,goods_id,total")->select();
        $AA___A_A=$Wc1tIH9;
        $Wc1U=empty($AA___A_A);
        if ($Wc1U) {
            return __json(0,'订单商品错误');
        }
        $Wc1GiWq=isset($GLOBALS["Ox6070"]);
        if ($Wc1GiWq) {
            unset($Wc1tIH9);
            $Wc1tIH9=$GLOBALS["Ox6070"];
            $Ox4215[134]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$GLOBALS["Ox9250"];
            $Ox9591[134]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$GLOBALS["Ox9658"];
            $Ox3350[134]=$Wc1tIH9;
        } else {
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox4215[134]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox9591[134]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox3350[134]=$Wc1tIH9;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=134;
        $GLOBALS["Ox9250"]="Wc1Tex3t";
        $GLOBALS["Ox9658"]="0xT_____0";
        $Wc1zAH9=array();
        $Wc1zAH9['uniacid']=UNIACID;
        $Wc1zAH9['user_id']=$AA____AA['user_id'];
        $Wc1zAH9['layer']=0;
        $Wc1zAH9['updatetime']=time();
        $Wc1zAH9['createtime']=time();
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $AA___AA_=$Wc1tIH9;
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=$AA___AA_['uniacid'];
        $Wc1zAvPH9['user_id']=$AA___AA_['user_id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->find();
        $AA___AAA=$Wc1tIH9;
        $Wc1U=empty($AA___AAA);
        if ($Wc1U) {
            Db::name("bbfx_repurchase_jiandan_rermission")->insert($AA___AA_);
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=$AA___AA_['uniacid'];
            $Wc1zAvPH9['user_id']=$AA___AA_['user_id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->find();
            $AA___AAA=$Wc1tIH9;
        }
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($AA___A_A as $AA__A___=>$AA__A__A){$Wc1Ec1[$AA__A___]=$AA__A__A;};
        $Wc11i=0;
        L13595:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $AA__A___=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$AA__A___[$Wc11i];
            $AA__A___=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$AA__A___];
            $AA__A__A=$Wc1tIH9;
            $Wc1U=in_array($AA__A__A['goods_id'],$AA____A_);
            if ($Wc1U) {
                unset($Wc1tIH9);
                $Wc1tIH9=max(1,$AA__A__A['total']);
                $AA__A_A_=$Wc1tIH9;
                $Wc1H9=$AA___AAA['layer']+$AA__A_A_;
                unset($Wc1tIHA);
                $Wc1tIHA=$Wc1H9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1tIHA;
                $AA__A_AA=$Wc1tIH9;
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=$AA___AA_['uniacid'];
                $Wc1zAvPH9['user_id']=$AA___AA_['user_id'];
                $Wc1zAvPH9['pid']=$AA___AAA['id'];
                $Wc1zAvPH9['og_id']=$AA__A__A['id'];
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission_log")->where($Wc1zAvPH9)->find();
                $AA__AA__=$Wc1tIH9;
                $Wc1U=empty($AA__AA__);
                if(!($Wc1U))goto L16118;
                $Wc1zAH9=array();
                $Wc1zAH9['uniacid']=$AA___AA_['uniacid'];
                $Wc1zAH9['user_id']=$AA___AA_['user_id'];
                $Wc1zAH9['pid']=$AA___AAA['id'];
                $Wc1zAH9['og_id']=$AA__A__A['id'];
                $Wc1zAH9['createtime']=time();
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1zAH9;
                $AA__AA_A=$Wc1tIH9;
                Db::name("bbfx_repurchase_jiandan_rermission_log")->insert($AA__AA_A);
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['id']=$AA___AAA['id'];
                $Wc1zAvPHA=array();
                $Wc1zAvPHA['layer']=$AA__A_AA;
                $Wc1zAvPHA['updatetime']=time();
                Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->update($Wc1zAvPHA);
            }
            L16118:
            $Wc11i=$Wc11i+1;
            goto L13595;
        }
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[134];
        $GLOBALS["Ox9250"]=$Ox9591[134];
        $GLOBALS["Ox9658"]=$Ox3350[134];
        $Wc1U=isset($Wc1Rtx3tx);
        if ($Wc1U) {
            return $Wc1Rtx3t;
        }
        $Wc1U=isset($Wc1Trx3t);
        if ($Wc1U) {
            throw $Wc1Trx3t;
        }
        $Wc1U=isset($Wc1Tex3t);
        if ($Wc1U) {
            $Wc1Tex3tx=1;
            throw $Wc1Tex3t;
        }
        return __json(1,'操作成功');
}public static function checkRepurchaseGoods($AA_A__A_)
{
        $__xend_args=array($AA_A__A_)+func_get_args();
        $AA_A__A_=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AA_A____=$Wc1tIH9;
        $Wc1H9=$AA_A____['status']!=1;
        $Wc1HA=(bool)$Wc1H9;
        if (!$Wc1HA) {
            $Wc1HA=(bool)empty($AA_A____['repurchase_goods']);
        }
        if ($Wc1HA) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=explode(",",$AA_A____['repurchase_goods']);
        $AA_A___A=$Wc1tIH9;
        if (in_array($AA_A__A_,$AA_A___A)) {
            return true;
        }
        return false;
}public static function setJiandanReward($AA_AA_A_,$AA_AA_AA,$AA_AAA__=[])
{
        $__xend_args=array($AA_AA_A_,$AA_AA_AA,$AA_AAA__)+func_get_args();
        $AA_AA_A_=$__xend_args[0];
        $AA_AA_AA=$__xend_args[1];
        $AA_AAA__=$__xend_args[2];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AA_A__AA=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=self::checkRepurchaseGoods($AA_AA_A_['goods_id']);
        $AA_A_A__=$Wc1tIH9;
        $Wc1U=empty($AA_A_A__);
        if ($Wc1U) {
            return false;
        }
        $Wc1U=empty($AA_AAA__);
        if ($Wc1U) {
            unset($Wc1tIH9);
            $Wc1tIH9=User::getInfo($AA_AA_A_['user_id']);
            $AA_AAA__=$Wc1tIH9;
        }
        $Wc1HA=(bool)empty($AA_AAA__);
        if (!$Wc1HA) {
            $Wc1H9=$AA_AAA__['is_distributor']!=1;
            $Wc1HA=(bool)$Wc1H9;
        }
        $Wc1HC=(bool)$Wc1HA;
        if (!$Wc1HC) {
            $Wc1HB=$AA_AAA__['distributor_status']!=1;
            $Wc1HC=(bool)$Wc1HB;
        }
        if ($Wc1HC) {
            return false;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=$AA_AAA__['uniacid'];
        $Wc1zAvPH9['user_id']=$AA_AAA__['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->find();
        $AA_A_A_A=$Wc1tIH9;
        $Wc1U=empty($AA_A_A_A);
        if ($Wc1U) {
            return false;
        }
        $Wc1H9=$AA_A__AA['type']==2;
        if (!($Wc1H9)) {
            $Wc1zAH9=array();
            $Wc1zAH9[]=$AA_AAA__['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AA_A_AA_=$Wc1tIH9;
            self::setSbsJiandanRewardItem($AA_AAA__['sup_uid'],$AA_AA_A_,$AA_AA_AA,$AA_A_AA_);
        } else {
            $Wc1H9=$AA_A_A_A['layer']-$AA_AA_A_['total'];
            $Wc1HA=$Wc1H9+1;
            unset($Wc1tIHB);
            $Wc1tIHB=$Wc1HA;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1tIHB;
            $AA_A_AAA=$Wc1tIH9;
            $Wc1H9=$AA_A_A_A['layer']-$AA_AA_A_['total'];
            $Wc1HA=$Wc1H9+$AA_AA_A_['total'];
            unset($Wc1tIHB);
            $Wc1tIHB=$Wc1HA;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1tIHB;
            $AA_AA___=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=1;
            $AA_AA__A=$Wc1tIH9;
            $Wc1H9=$AA_A_AAA>$AA_A__AA['layer'];
            if ($Wc1H9) {
                return false;
            }
            $Wc1zAH9=array();
            $Wc1zAH9[]=$AA_AAA__['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AA_A_AA_=$Wc1tIH9;
            self::setJiandanRewardItem($AA_AAA__['sup_uid'],$AA_AA_A_,$AA_AA_AA,$AA_A_AAA,$AA_AA__A,$AA_AA___,$AA_A_AA_);
        }
        return true;
}public static function setSbsJiandanRewardItem($AAA__AA_,$AAA__AAA,$AAA_A___,$AAA_A__A=[],$AAA_A_A_=1)
{
        $__xend_args=array($AAA__AA_,$AAA__AAA,$AAA_A___,$AAA_A__A,$AAA_A_A_)+func_get_args();
        $AAA__AA_=$__xend_args[0];
        $AAA__AAA=$__xend_args[1];
        $AAA_A___=$__xend_args[2];
        $AAA_A__A=$__xend_args[3];
        $AAA_A_A_=$__xend_args[4];
        $Wc1U=in_array($AAA__AA_,$AAA_A__A);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAA__AA_);
        $AA_AAA_A=$Wc1tIH9;
        $Wc1U=empty($AA_AAA_A);
        if ($Wc1U) {
            return false;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=$AA_AAA_A['uniacid'];
        $Wc1zAvPH9['user_id']=$AA_AAA_A['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->find();
        $AA_AAAA_=$Wc1tIH9;
        $Wc1H9=!empty($AA_AAAA_);
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$AA_AAAA_['layer']>=$AAA_A_A_;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=$AAA_A___[$AA_AAA_A['level']];
            $AA_AAAAA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=floatval($AA_AAAAA['jd_reward']);
            $AAA_____=$Wc1tIH9;
            $Wc1H9=$AAA_____>0;
            if(!($Wc1H9))goto L27550;
            $Wc1zAH9=array();
            $Wc1zAH9["uniacid"]=UNIACID;
            $Wc1zAH9["user_id"]=$AA_AAA_A['id'];
            $Wc1zAH9["order_id"]=$AAA__AAA['order_id'];
            $Wc1zAH9["og_id"]=$AAA__AAA['id'];
            $Wc1zAH9["goods_id"]=$AAA__AAA['goods_id'];
            $Wc1zAH9["xd_uid"]=$AAA__AAA['user_id'];
            $Wc1zAH9["money"]=$AAA_____;
            $Wc1zAH9["type"]=5;
            $Wc1zAH9["order_type"]=0;
            $Wc1zAH9["level"]=$AA_AAA_A['level'];
            $Wc1zAH9["layer"]=$AAA_A_A_;
            $Wc1zAH9["is_daozhang"]=0;
            $Wc1zAH9["createtime"]=time();
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AAA____A=$Wc1tIH9;
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=$AAA____A['uniacid'];
            $Wc1zAvPH9['order_id']=$AAA____A['order_id'];
            $Wc1zAvPH9['og_id']=$AAA____A['og_id'];
            $Wc1zAvPH9['type']=$AAA____A['type'];
            $Wc1zAvPH9['layer']=$AAA____A['layer'];
            $Wc1zAvPH9['order_type']=$AAA____A['order_type'];
            unset($Wc1tIH9);
            $Wc1tIH9=Fenxiao::is_existenceCommission1($Wc1zAvPH9);
            $AAA___A_=$Wc1tIH9;
            $Wc1U=empty($AAA___A_);
            if(!($Wc1U))goto L27550;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox6070"];
                $Ox4215[244]=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox9250"];
                $Ox9591[244]=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox9658"];
                $Ox3350[244]=$Wc1tIH9;
                goto L26088;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox4215[244]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox9591[244]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox3350[244]=$Wc1tIH9;
            L26088:
            unset($Wc1tIH9);
            $Wc1tIH9=1;
            $Ox5140=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=244;
            $GLOBALS["Ox6070"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9="Wc1Tex6y";
            $GLOBALS["Ox9250"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9="0xT_____1";
            $GLOBALS["Ox9658"]=$Wc1tIH9;
            Db::name("bbfx_fenxiao_order")->insert($AAA____A);
            unset($Ox5140);
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox4215[244];
            $GLOBALS["Ox6070"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox9591[244];
            $GLOBALS["Ox9250"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox3350[244];
            $GLOBALS["Ox9658"]=$Wc1tIH9;
            $Wc1U=isset($Wc1Trx6y);
            if ($Wc1U) {
                throw $Wc1Trx6y;
            }
            $Wc1U=isset($Wc1Tex6y);
            if(!($Wc1U))goto L27550;
            $Wc1Tex6yx=1;
            throw $Wc1Tex6y;
        }
        L27550:
        $Wc1oB9=$AAA_A_A_;
        $Wc1oB10=$AAA_A_A_+1;
        $AAA_A_A_=$Wc1oB10;
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AAA__A__=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=$AAA__AA_;
        $AAA_A__A[]=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=$AAA__A__['layer'];
        $AAA__A_A=$Wc1tIH9;
        $Wc1H9=$AA_AAA_A['sup_uid']!=0;
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=$AAA_A_A_<=$AAA__A_A;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            self::setSbsJiandanRewardItem($AA_AAA_A['sup_uid'],$AAA__AAA,$AAA_A___,$AAA_A__A,$AAA_A_A_);
        }
        return true;
}public static function setJiandanRewardItem($AAAA__AA,$AAAA_A__,$AAAA_A_A,$AAAA_AA_,$AAAA_AAA,$AAAAA___,$AAAAA__A)
{
        $__xend_args=array($AAAA__AA,$AAAA_A__,$AAAA_A_A,$AAAA_AA_,$AAAA_AAA,$AAAAA___,$AAAAA__A)+func_get_args();
        $AAAA__AA=$__xend_args[0];
        $AAAA_A__=$__xend_args[1];
        $AAAA_A_A=$__xend_args[2];
        $AAAA_AA_=$__xend_args[3];
        $AAAA_AAA=$__xend_args[4];
        $AAAAA___=$__xend_args[5];
        $AAAAA__A=$__xend_args[6];
        $Wc1U=in_array($AAAA__AA,$AAAAA__A);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAAA__AA);
        $AAA_A_AA=$Wc1tIH9;
        $Wc1U=empty($AAA_A_AA);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AAA_AA__=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=$AAAA__AA;
        $AAAAA__A[]=$Wc1tIH9;
        $Wc1H9=$AAAA_AAA>=$AAAA_AA_;
        if ($Wc1H9) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=$AAA_A_AA['uniacid'];
            $Wc1zAvPH9['user_id']=$AAA_A_AA['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_repurchase_jiandan_rermission")->where($Wc1zAvPH9)->find();
            $AAA_AA_A=$Wc1tIH9;
            $Wc1H9=!empty($AAA_AA_A);
            $Wc1HB=(bool)$Wc1H9;
            if ($Wc1HB) {
                $Wc1HA=$AAA_AA_A['layer']>=$AAAA_AA_;
                $Wc1HB=(bool)$Wc1HA;
            }
            if(!($Wc1HB))goto L33860;
            unset($Wc1tIH9);
            $Wc1tIH9=$AAAA_A_A[$AAA_A_AA['level']];
            $AAA_AAA_=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=floatval($AAA_AAA_['jd_reward']);
            $AAA_AAAA=$Wc1tIH9;
            $Wc1H9=$AAA_AAAA>0;
            if(!($Wc1H9))goto L33860;
            $Wc1zAH9=array();
            $Wc1zAH9["uniacid"]=UNIACID;
            $Wc1zAH9["user_id"]=$AAA_A_AA['id'];
            $Wc1zAH9["order_id"]=$AAAA_A__['order_id'];
            $Wc1zAH9["og_id"]=$AAAA_A__['id'];
            $Wc1zAH9["goods_id"]=$AAAA_A__['goods_id'];
            $Wc1zAH9["xd_uid"]=$AAAA_A__['user_id'];
            $Wc1zAH9["money"]=$AAA_AAAA;
            $Wc1zAH9["type"]=5;
            $Wc1zAH9["order_type"]=0;
            $Wc1zAH9["level"]=$AAA_A_AA['level'];
            $Wc1zAH9["layer"]=$AAAA_AA_;
            $Wc1zAH9["is_daozhang"]=0;
            $Wc1zAH9["createtime"]=time();
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $AAAA____=$Wc1tIH9;
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=$AAAA____['uniacid'];
            $Wc1zAvPH9['order_id']=$AAAA____['order_id'];
            $Wc1zAvPH9['og_id']=$AAAA____['og_id'];
            $Wc1zAvPH9['type']=$AAAA____['type'];
            $Wc1zAvPH9['layer']=$AAAA____['layer'];
            $Wc1zAvPH9['order_type']=$AAAA____['order_type'];
            unset($Wc1tIH9);
            $Wc1tIH9=Fenxiao::is_existenceCommission1($Wc1zAvPH9);
            $AAAA___A=$Wc1tIH9;
            $Wc1U=empty($AAAA___A);
            if(!($Wc1U))goto L33860;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox6070"];
                $Ox4215[291]=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox9250"];
                $Ox9591[291]=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$GLOBALS["Ox9658"];
                $Ox3350[291]=$Wc1tIH9;
                goto L32386;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox4215[291]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox9591[291]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=null;
            $Ox3350[291]=$Wc1tIH9;
            L32386:
            unset($Wc1tIH9);
            $Wc1tIH9=1;
            $Ox5140=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=291;
            $GLOBALS["Ox6070"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9="Wc1Tex8b";
            $GLOBALS["Ox9250"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9="0xT_____2";
            $GLOBALS["Ox9658"]=$Wc1tIH9;
            Db::name("bbfx_fenxiao_order")->insert($AAAA____);
            unset($Ox5140);
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox4215[291];
            $GLOBALS["Ox6070"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox9591[291];
            $GLOBALS["Ox9250"]=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Ox3350[291];
            $GLOBALS["Ox9658"]=$Wc1tIH9;
            $Wc1U=isset($Wc1Trx8b);
            if ($Wc1U) {
                throw $Wc1Trx8b;
            }
            $Wc1U=isset($Wc1Tex8b);
            if(!($Wc1U))goto L33860;
            $Wc1Tex8bx=1;
            throw $Wc1Tex8b;
        }
        L33860:
        $Wc1H9=$AAA_A_AA['sup_uid']<=0;
        $Wc1HB=(bool)$Wc1H9;
        if (!$Wc1HB) {
            $Wc1HA=$AAAA_AAA>=$AAA_AA__['layer'];
            $Wc1HB=(bool)$Wc1HA;
        }
        $Wc1HD=(bool)$Wc1HB;
        if (!$Wc1HD) {
            $Wc1HC=$AAAA_AAA>=$AAAAA___;
            $Wc1HD=(bool)$Wc1HC;
        }
        if ($Wc1HD) {
            return true;
        }
        $Wc1H9=$AAAA_AAA>=$AAAA_AA_;
        if ($Wc1H9) {
            $Wc1oB10=$AAAA_AA_;
            $Wc1oB11=$AAAA_AA_+1;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1oB11;
            $AAAA_AA_=$Wc1tIH9;
        }
        $Wc1oB11=$AAAA_AAA;
        $Wc1oB12=$AAAA_AAA+1;
        $AAAA_AAA=$Wc1oB12;
        self::setJiandanRewardItem($AAA_A_AA['sup_uid'],$AAAA_A__,$AAAA_A_A,$AAAA_AA_,$AAAA_AAA,$AAAAA___,$AAAAA__A);
        return;
}public static function allocationUser($A____A_AA)
{
        $__xend_args=array($A____A_AA)+func_get_args();
        $A____A_AA=$__xend_args[0];
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $AAAAA_A_=$Wc1tIH9;
        $Wc1H9=$AAAAA_A_['status']!=1;
        if ($Wc1H9) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A____A_AA);
        $AAAAA_AA=$Wc1tIH9;
        $Wc1HA=(bool)empty($AAAAA_AA);
        if (!$Wc1HA) {
            $Wc1H9=$AAAAA_AA['is_distributor']!=1;
            $Wc1HA=(bool)$Wc1H9;
        }
        $Wc1HC=(bool)$Wc1HA;
        if (!$Wc1HC) {
            $Wc1HB=$AAAAA_AA['distributor_status']!=1;
            $Wc1HC=(bool)$Wc1HB;
        }
        if ($Wc1HC) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAAAA_AA['sup_uid']);
        $AAAAAA__=$Wc1tIH9;
        $Wc1U=empty($AAAAAA__);
        if ($Wc1U) {
            return false;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=0;
        $AAAAAA_A=$Wc1tIH9;
        $Wc1H9=$AAAAA_A_['mode']==1;
        if (!($Wc1H9)) {
            unset($Wc1tIH9);
            $Wc1tIH9=explode("-",$AAAAA_AA['sup_path']);
            $AAAAAAA_=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($AAAAAAA_[1],$AAAAA_AA['id']);
            $AAAAAA_A=$Wc1tIH9;
            $Wc1HA=(bool)empty($AAAAAA_A);
            if (!$Wc1HA) {
                $Wc1H9=$AAAAAA_A==$AAAAA_AA['sup_uid'];
                $Wc1HA=(bool)$Wc1H9;
            }
            if(!($Wc1HA))goto L39994;
            return false;
        } else {
            $Wc1zAvPvPH9=array();
            $Wc1zAvPvPH9[]='<>';
            $Wc1zAvPvPH9[]=$AAAAA_AA['id'];
            $Wc1zAvPHA=array();
            $Wc1zAvPHA['uniacid']=UNIACID;
            $Wc1zAvPHA['sup_uid']=$AAAAAA__['id'];
            $Wc1zAvPHA['is_distributor']=1;
            $Wc1zAvPHA['distributor_status']=1;
            $Wc1zAvPHA['id']=$Wc1zAvPvPH9;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
            $AAAAAAAA=$Wc1tIH9;
            $Wc1H9=count($AAAAAAAA)<3;
            if ($Wc1H9) {
                return false;
            }
            $Wc1H9=$AAAAA_A_['slip_method']==1;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=UNIACID;
                $Wc1zAvPH9['sup_uid']=$AAAAAA__['id'];
                $Wc1zAvPH9['is_distributor']=1;
                $Wc1zAvPH9['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
                $AAAAAAAA=$Wc1tIH9;
                $Wc1zAvPvPH9=array();
                $Wc1zAvPvPH9[]='<>';
                $Wc1zAvPvPH9[]=$AAAAAA__['id'];
                $Wc1zAvPHA=array();
                $Wc1zAvPHA['uniacid']=UNIACID;
                $Wc1zAvPHA['sup_uid']=$Wc1zAvPvPH9;
                $Wc1zAvPHA['first_sup_uid']=$AAAAAA__['id'];
                $Wc1zAvPHA['is_distributor']=1;
                $Wc1zAvPHA['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->count();
                $A________=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=intval($A________);
                $A________=$Wc1tIH9;
                $Wc1H9=$A________%3;
                unset($Wc1tIHA);
                $Wc1tIHA=$Wc1H9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1tIHA;
                $A_______A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$AAAAAAAA[$A_______A]['id'];
                $A______A_=$Wc1tIH9;
                $Wc1H9=!empty($A______A_);
                if(!($Wc1H9))goto L39994;
                unset($Wc1tIH9);
                $Wc1tIH9=self::getGongpaiCoveringUser($A______A_,$AAAAA_AA['id']);
                $AAAAAA_A=$Wc1tIH9;
                goto L39994;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($AAAAAA__['id'],$AAAAA_AA['id']);
            $AAAAAA_A=$Wc1tIH9;
        }
        L39994:
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($AAAAAA_A);
        $A______AA=$Wc1tIH9;
        $Wc1U=empty($A______AA);
        if ($Wc1U) {
            return false;
        }
        $Wc1vPH9=$A______AA['sup_path'] . "-";
        $Wc1vPHA=$Wc1vPH9 . $AAAAA_AA['id'];
        $Wc1zAH9=array();
        $Wc1zAH9["sup_uid"]=$A______AA['id'];
        $Wc1zAH9["sup_path"]=$Wc1vPHA;
        unset($Wc1tIHB);
        $Wc1tIHB=$Wc1zAH9;
        $A_____A__=$Wc1tIHB;
        $Wc1H9=$AAAAA_AA['first_sup_uid']<=0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=$AAAAAA__['id'];
            $A_____A__['first_sup_uid']=$Wc1tIH9;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['id']=$AAAAA_AA['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_____A__);
        $A_____A_A=$Wc1tIH9;
        $Wc1U=empty($A_____A_A);
        if ($Wc1U) {
            return false;
        }
        $Wc1H9=$AAAAAA__['repurchase_jiandan_transfer']!=1;
        if ($Wc1H9) {
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['sup_uid']=$AAAAAA__['id'];
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
            $AAAAAAAA=$Wc1tIH9;
            $Wc1H9=count($AAAAAAAA)>=3;
            if(!($Wc1H9))goto L44851;
            unset($Wc1tIH9);
            $Wc1tIH9=true;
            $A_____AA_=$Wc1tIH9;
            unset($Wc1Ec1);
            $Wc1Ec1=array();
            foreach($AAAAAAAA as $A_____AAA=>$A____A___){$Wc1Ec1[$A_____AAA]=$A____A___;};
            $Wc11i=0;
            L42447:
            $Wc1H9=$Wc11i<count($Wc1Ec1);
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=array_keys($Wc1Ec1);
                $A_____AAA=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$A_____AAA[$Wc11i];
                $A_____AAA=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$Wc1Ec1[$A_____AAA];
                $A____A___=$Wc1tIH9;
                $Wc1zAvPH9=array();
                $Wc1zAvPH9['uniacid']=UNIACID;
                $Wc1zAvPH9['sup_uid']=$A____A___['id'];
                $Wc1zAvPH9['is_distributor']=1;
                $Wc1zAvPH9['distributor_status']=1;
                unset($Wc1tIH9);
                $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
                $A____A__A=$Wc1tIH9;
                $Wc1HA=(bool)empty($A____A__A);
                if (!$Wc1HA) {
                    $Wc1H9=count($A____A__A)<3;
                    $Wc1HA=(bool)$Wc1H9;
                }
                if ($Wc1HA) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=false;
                    $A_____AA_=$Wc1tIH9;
                }
                $Wc11i=$Wc11i+1;
                goto L42447;
            }
            if(!($A_____AA_))goto L44851;
            $Wc1zAH9=array();
            $Wc1zAH9['repurchase_jiandan_transfer']=1;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $A____A_A_=$Wc1tIH9;
            $Wc1H9=$AAAAAA__['sup_uid']>0;
            if ($Wc1H9) {
                if ($AAAAAA__['first_sup_uid']<=0) {
                    unset($Wc1tIH9);
                    $Wc1tIH9=$AAAAAA__['sup_uid'];
                    $A____A_A_['first_sup_uid']=$Wc1tIH9;
                }
                unset($Wc1tIH9);
                $Wc1tIH9=0;
                $A____A_A_['sup_uid']=$Wc1tIH9;
            }
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['id']=$AAAAAA__['id'];
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A____A_A_);
            $A_____A_A=$Wc1tIH9;
            $Wc1HA=(bool)$A_____A_A;
            if(!($Wc1HA))goto L44851;
            $Wc1H9=$AAAAAA__['sup_uid']>0;
            $Wc1HA=(bool)$Wc1H9;
        }
        L44851:
        User::initSupPath();
        return true;
}public static function getGongpaiCoveringUser($A___A__A_,$A___A__AA,$A___A_A__=1)
{
        $__xend_args=array($A___A__A_,$A___A__AA,$A___A_A__)+func_get_args();
        $A___A__A_=$__xend_args[0];
        $A___A__AA=$__xend_args[1];
        $A___A_A__=$__xend_args[2];
        $Wc1zAvPvPH9=array();
        $Wc1zAvPvPH9[]='<>';
        $Wc1zAvPvPH9[]=$A___A__AA;
        $Wc1zAvPHA=array();
        $Wc1zAvPHA['uniacid']=UNIACID;
        $Wc1zAvPHA['sup_uid']=$A___A__A_;
        $Wc1zAvPHA['is_distributor']=1;
        $Wc1zAvPHA['distributor_status']=1;
        $Wc1zAvPHA['id']=$Wc1zAvPvPH9;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPHA)->field("id,sup_uid")->order("become_distributor_time asc")->limit(0,3)->select();
        $A____AA__=$Wc1tIH9;
        $Wc1HA=(bool)empty($A____AA__);
        if (!$Wc1HA) {
            $Wc1H9=count($A____AA__)<3;
            $Wc1HA=(bool)$Wc1H9;
        }
        if ($Wc1HA) {
            if ($A___A_A__==1) {
                return $A___A__A_;
            }
            $Wc1zAH9=array();
            $Wc1zAH9['sup_uid']=$A___A__A_;
            $Wc1zAH9['layer']=$A___A_A__;
            return $Wc1zAH9;
        }
        $Wc1oB12=$A___A_A__;
        $Wc1oB13=$A___A_A__+1;
        $A___A_A__=$Wc1oB13;
        unset($Wc1tIH9);
        $Wc1tIH9=9999;
        $A____AA_A=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=0;
        $A____AAA_=$Wc1tIH9;
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($A____AA__ as $A____AAAA=>$A___A____){$Wc1Ec1[$A____AAAA]=$A___A____;};
        $Wc11i=0;
        L46602:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $A____AAAA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A____AAAA[$Wc11i];
            $A____AAAA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$A____AAAA];
            $A___A____=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=self::getGongpaiCoveringUser($A___A____['id'],$A___A__AA,$A___A_A__);
            $A___A___A=$Wc1tIH9;
            $Wc1H9=$A___A___A['layer']<$A____AA_A;
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=$A___A___A['layer'];
                $A____AA_A=$Wc1tIH9;
                unset($Wc1tIH9);
                $Wc1tIH9=$A___A___A['sup_uid'];
                $A____AAA_=$Wc1tIH9;
            }
            $Wc11i=$Wc11i+1;
            goto L46602;
        }
        $Wc1H9=$A___A_A__==2;
        if ($Wc1H9) {
            return $A____AAA_;
        }
        $Wc1zAH9=array();
        $Wc1zAH9['sup_uid']=$A____AAA_;
        $Wc1zAH9['layer']=$A____AA_A;
        return $Wc1zAH9;
}
}
