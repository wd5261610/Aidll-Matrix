<?php
// decompiled from Ladderpush.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Pingji;use app\common\model\bbfxshop\Repurchasepingji;use app\common\model\bbfxshop\Chaoyue;use app\common\model\bbfxshop\Ladderpingji;use app\common\model\bbfxshop\Npingji;use app\common\model\bbfxshop\FenxiaoLevel;use think\Db;
class Ladderpush extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($ZastIG2);
        $ZastIG2=$_W['base'];
        $A_A__=$ZastIG2;
        if (empty($A_A__)) {
            unset($ZastIG2);
            $ZastIG2=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A__=$ZastIG2;
        }
        if (!in_array('ladderpush',(array)$A_A__['pay_plugin'])) {
            $ZaszAG2=array();
            return $ZaszAG2;
        }
        return ($A_A__['ladderpush'] ?? null);
}public static function settlement($A__A_A,$A__AA_=0)
{
        $__xend_args=array($A__A_A,$A__AA_)+func_get_args();
        $A__A_A=$__xend_args[0];
        $A__AA_=$__xend_args[1];
        unset($ZastIG2);
        $ZastIG2=self::getSet();
        $A_A_A=$ZastIG2;
        if ($A_A_A['status']==1) {
            return false;
        }
        return true;
}public static function calculateCommission($AAA_A_,$AAA_AA)
{
        $__xend_args=array($AAA_A_,$AAA_AA)+func_get_args();
        $AAA_A_=$__xend_args[0];
        $AAA_AA=$__xend_args[1];
        unset($ZastIG2);
        $ZastIG2=$AAA_AA['uniacid'];
        $A__AAA=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=self::getSet();
        $A_A___=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=iunserializer($AAA_AA['goods_info']);
        $A_A__A=$ZastIG2;
        $ZasG2=$AAA_A_['is_distributor']!=1;
        $ZasG4=(bool)$ZasG2;
        if (!$ZasG4) {
            $ZasG3=$AAA_A_['distributor_status']!=1;
            $ZasG4=(bool)$ZasG3;
        }
        $ZasG6=(bool)$ZasG4;
        if (!$ZasG6) {
            $ZasG5=$A_A___['status']!=1;
            $ZasG6=(bool)$ZasG5;
        }
        $ZasG8=(bool)$ZasG6;
        if (!$ZasG8) {
            $ZasG7=$A_A__A['is_ladder_push']!=1;
            $ZasG8=(bool)$ZasG7;
        }
        if ($ZasG8) {
            return false;
        }
        unset($ZastIG2);
        $ZastIG2=0;
        $A_A_A_=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=0;
        $A_A_AA=$ZastIG2;
        $ZaszAvPvPG2=array();
        $ZaszAvPvPG2[]='>';
        $ZaszAvPvPG2[]=0;
        $ZaszAvPG3=array();
        $ZaszAvPG3['id']=$AAA_AA['order_id'];
        $ZaszAvPG3['status']=$ZaszAvPvPG2;
        unset($ZastIG2);
        $ZastIG2=Db::name("bbfx_order")->where($ZaszAvPG3)->field("id,status,pay_time,createtime")->find();
        $A_AA__=$ZastIG2;
        $ZasU=empty($A_AA__);
        if ($ZasU) {
            return false;
        }
        unset($ZastIG2);
        $ZastIG2=$A_AA__['pay_time'];
        $A_AA_A=$ZastIG2;
        $ZaszAvPG2=array();
        $ZaszAvPG2[]='>';
        $ZaszAvPG2[]=0;
        $ZaszAvPG3=array();
        $ZaszAvPG3[]='<=';
        $ZaszAvPG3[]=$A_AA_A;
        $ZaszAvPG4=array();
        $ZaszAvPG4[]='<';
        $ZaszAvPG4[]=$AAA_AA['order_id'];
        $ZaszAG5=array();
        $ZaszAG5['o.uniacid']=$A__AAA;
        $ZaszAG5['o.status']=$ZaszAvPG2;
        $ZaszAG5['o.pay_time']=$ZaszAvPG3;
        $ZaszAG5['o.id']=$ZaszAvPG4;
        $ZaszAG5['og.goods_id']=$AAA_AA['goods_id'];
        $ZaszAG5['o.one_share']=$AAA_A_['id'];
        unset($ZastIG2);
        $ZastIG2=$ZaszAG5;
        $A_AAA_=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=$A_A___['rule'];
        $A_AAAA=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=false;
        $AA____=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=$A_AAAA['goods'];
        $AA___A=$ZastIG2;
        $ZasU=in_array($AAA_AA['goods_id'],$AA___A);
        if ($ZasU) {
            unset($ZastIG2);
            $ZastIG2=true;
            $AA____=$ZastIG2;
            $ZaszAG2=array();
            $ZaszAG2[]='in';
            $ZaszAG2[]=$AA___A;
            unset($ZastIG2);
            $ZastIG2=$ZaszAG2;
            $A_AAA_['og.goods_id']=$ZastIG2;
        }
        unset($ZastIG2);
        $ZastIG2=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")->where($A_AAA_)->count();
        $AA__A_=$ZastIG2;
        $ZaszAG2=array();
        unset($ZastIG2);
        $ZastIG2=$ZaszAG2;
        $AA__AA=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=0;
        $AA_A__=$ZastIG2;
        unset($ZastIG2);
        $ZastIG2=0;
        $AA_A_A=$ZastIG2;
        if ($AA____) {
            unset($ZastIG2);
            $ZastIG2=$A_A___['is_ladder_push_loop'];
            $AA_AA_=$ZastIG2;
            $ZasG2=$A_AAAA['reward_rule']==2;
            if ($ZasG2) {
                $ZasG2=!empty($A_AAAA['level']);
                $ZasG5=(bool)$ZasG2;
                if ($ZasG5) {
                    $ZasvPvPG3='level' . $AAA_A_['level'];
                    $ZasG4=!empty($A_AAAA['level'][$ZasvPvPG3]);
                    $ZasG5=(bool)$ZasG4;
                }
                if(!($ZasG5))goto L15915;
                $ZasvPvPG2='level' . $AAA_A_['level'];
                unset($ZastIG3);
                $ZastIG3=count($A_AAAA['level'][$ZasvPvPG2]);
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA_A__=$ZastIG2;
                $ZasG2=$AA__A_%$AA_A__;
                unset($ZastIG3);
                $ZastIG3=$ZasG2;
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA_A_A=$ZastIG2;
                $ZasvPG2='level' . $AAA_A_['level'];
                unset($ZastIG3);
                $ZastIG3=$A_AAAA['level'][$ZasvPG2];
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA__AA=$ZastIG2;
                goto L15915;
            }
            $ZasG2=!empty($A_AAAA['unified']);
            if(!($ZasG2))goto L15915;
            unset($ZastIG2);
            $ZastIG2=count($A_AAAA['unified']);
            $AA_A__=$ZastIG2;
            $ZasG2=$AA__A_%$AA_A__;
            unset($ZastIG3);
            $ZastIG3=$ZasG2;
            unset($ZastIG2);
            $ZastIG2=$ZastIG3;
            $AA_A_A=$ZastIG2;
            unset($ZastIG2);
            $ZastIG2=$A_AAAA['unified'];
            $AA__AA=$ZastIG2;
        } else {
            unset($ZastIG2);
            $ZastIG2=iunserializer($A_A__A['ladder_push']);
            $AA_AAA=$ZastIG2;
            unset($ZastIG2);
            $ZastIG2=$A_A__A['is_ladder_push_loop'];
            $AA_AA_=$ZastIG2;
            $ZasG2=!empty($AA_AAA);
            if(!($ZasG2))goto L15915;
            $ZasG2=$A_A__A['ladder_push_rule']==2;
            if ($ZasG2) {
                $ZasG2=!empty($AA_AAA['level']);
                $ZasG5=(bool)$ZasG2;
                if ($ZasG5) {
                    $ZasvPvPG3='level' . $AAA_A_['level'];
                    $ZasG4=!empty($AA_AAA['level'][$ZasvPvPG3]);
                    $ZasG5=(bool)$ZasG4;
                }
                if(!($ZasG5))goto L15915;
                $ZasvPvPG2='level' . $AAA_A_['level'];
                unset($ZastIG3);
                $ZastIG3=count($AA_AAA['level'][$ZasvPvPG2]);
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA_A__=$ZastIG2;
                $ZasG2=$AA__A_%$AA_A__;
                unset($ZastIG3);
                $ZastIG3=$ZasG2;
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA_A_A=$ZastIG2;
                $ZasvPG2='level' . $AAA_A_['level'];
                unset($ZastIG3);
                $ZastIG3=$AA_AAA['level'][$ZasvPG2];
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA__AA=$ZastIG2;
                goto L15915;
            }
            $ZasG2=!empty($AA_AAA['unified']);
            if(!($ZasG2))goto L15915;
            unset($ZastIG2);
            $ZastIG2=count($AA_AAA['unified']);
            $AA_A__=$ZastIG2;
            $ZasG2=$AA__A_%$AA_A__;
            unset($ZastIG3);
            $ZastIG3=$ZasG2;
            unset($ZastIG2);
            $ZastIG2=$ZastIG3;
            $AA_A_A=$ZastIG2;
            unset($ZastIG2);
            $ZastIG2=$AA_AAA['unified'];
            $AA__AA=$ZastIG2;
        }
        L15915:
        $ZasG2=!empty($AA__AA);
        if ($ZasG2) {
            $ZasG2=$AA_AA_!=1;
            $ZasG4=(bool)$ZasG2;
            if ($ZasG4) {
                $ZasG3=$AA__A_>=$AA_A__;
                $ZasG4=(bool)$ZasG3;
            }
            if ($ZasG4) {
                $ZasG2=count($AA__AA)-1;
                unset($ZastIG3);
                $ZastIG3=$ZasG2;
                unset($ZastIG2);
                $ZastIG2=$ZastIG3;
                $AA_A_A=$ZastIG2;
            }
            $ZasG2=floatval($AA__AA[$AA_A_A]['commission1_fixed'])*$AAA_AA['total'];
            unset($ZastIG3);
            $ZastIG3=$ZasG2;
            unset($ZastIG2);
            $ZastIG2=$ZastIG3;
            $A_A_A_=$ZastIG2;
            unset($ZastIG2);
            $ZastIG2=intval($AA__AA[$AA_A_A]['commission1']);
            $AAA___=$ZastIG2;
            $ZasG2=$AAA___>0;
            if ($ZasG2) {
                $ZasG2=$AAA___/100;
                $ZasG3=$ZasG2*$AAA_AA['price'];
                unset($ZastIG4);
                $ZastIG4=$ZasG3;
                unset($ZastIG2);
                $ZastIG2=$ZastIG4;
                $A_A_A_=$ZastIG2;
            }
            $ZasG2=floatval($AA__AA[$AA_A_A]['commission1_score_fixed'])*$AAA_AA['total'];
            unset($ZastIG3);
            $ZastIG3=$ZasG2;
            unset($ZastIG2);
            $ZastIG2=$ZastIG3;
            $A_A_AA=$ZastIG2;
            unset($ZastIG2);
            $ZastIG2=intval($AA__AA[$AA_A_A]['commission1_score']);
            $AAA__A=$ZastIG2;
            $ZasG2=$AAA__A>0;
            if(!($ZasG2))goto L17763;
            $ZasG2=$AAA__A/100;
            $ZasG3=$ZasG2*$AAA_AA['price'];
            unset($ZastIG4);
            $ZastIG4=$ZasG3;
            unset($ZastIG2);
            $ZastIG2=$ZastIG4;
            $A_A_AA=$ZastIG2;
        }
        L17763:
        $ZaszAG2=array();
        $ZaszAG2['commission1']=$A_A_A_;
        $ZaszAG2['commission1_score']=$A_A_AA;
        return $ZaszAG2;
}
}
