<?php
// decompiled from Strikeout.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class Strikeout extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($VbktIGT);
        $VbktIGT=$_W['base'];
        $AA__A___A=$VbktIGT;
        if (empty($AA__A___A)) {
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA__A___A=$VbktIGT;
        }
        if (!in_array('strikeout',(array)$AA__A___A['pay_plugin'])) {
            $VbkzAGT=array();
            return $VbkzAGT;
        }
        return ($AA__A___A['fenxiao'] ?? null);
}public static function getStrikeoutMultipleMoney($AA__A_AA_)
{
        $__xend_args=array($AA__A_AA_)+func_get_args();
        $AA__A_AA_=$__xend_args[0];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AA__A__A_=$VbktIGT;
        $VbkGT=$AA__A__A_['is_strikeout']!=1;
        if ($VbkGT) {
            return 0;
        }
        unset($VbktIGT);
        $VbktIGT=$AA__A__A_['strikeout_goods'];
        $AA__A__AA=$VbktIGT;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]=-1;
        $VbkzAvPvPGT[]=0;
        $VbkzAvPvPGT[]=2;
        $VbkzAvPGU=array();
        $VbkzAvPGU[]='in';
        $VbkzAvPGU[]=$VbkzAvPvPGT;
        $VbkzAGV=array();
        $VbkzAGV['o.uniacid']=UNIACID;
        $VbkzAGV['o.user_id']=$AA__A_AA_;
        $VbkzAGV['o.is_pay']=1;
        $VbkzAGV['o.refund_status']=$VbkzAvPGU;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGV;
        $AA__A_A__=$VbktIGT;
        $VbkGT=!empty($AA__A__AA);
        if ($VbkGT) {
            $VbkzAGT=array();
            $VbkzAGT[]='in';
            $VbkzAGT[]=$AA__A__AA;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AA__A_A__['og.goods_id']=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($AA__A_A__)->sum('og.price');
        $AA__A_A_A=$VbktIGT;
        return round($AA__A_A_A,2);
}public static function getStrikeoutMultipleData($AA_A___AA,$AA_A__A__=[])
{
        $__xend_args=array($AA_A___AA,$AA_A__A__)+func_get_args();
        $AA_A___AA=$__xend_args[0];
        $AA_A__A__=$__xend_args[1];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AA__A_AAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $AA__AA___=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $AA__AA__A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $AA__AA_A_=$VbktIGT;
        $VbkGT=$AA__A_AAA['is_strikeout']==1;
        if ($VbkGT) {
            $VbkU=is_array($AA_A___AA);
            if ($VbkU) {
                unset($VbktIGT);
                $VbktIGT=$AA_A___AA;
                $AA__AA_AA=$VbktIGT;
                goto L3849;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT["id"]=$AA_A___AA;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->field("id,level,strikeout_multiple,commission_total")->find();
            $AA__AA_AA=$VbktIGT;
            L3849:
            $VbkGT=!empty($AA__AA_AA);
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=!empty($AA__AA_AA['id']);
                $VbkGV=(bool)$VbkGU;
            }
            if(!($VbkGV))goto L7070;
            $VbkU=empty($AA_A__A__);
            if ($VbkU) {
                unset($VbktIGT);
                $VbktIGT=FenxiaoLevel::getLevels(1);
                $AA_A__A__=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=$AA__AA_AA['level'];
            $AA__AAA__=$VbktIGT;
            $VbkGT=$AA__AA_AA['strikeout_multiple']<=-1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=round($AA_A__A__[$AA__AAA__]['strikeout_multiple'],2);
                $AA__AAA_A=$VbktIGT;
                goto L4773;
            }
            unset($VbktIGT);
            $VbktIGT=round($AA__AA_AA['strikeout_multiple'],2);
            $AA__AAA_A=$VbktIGT;
            L4773:
            $VbkGT=$AA__AAA_A>0;
            if(!($VbkGT))goto L7070;
            unset($VbktIGT);
            $VbktIGT=self::getStrikeoutMultipleMoney($AA__AA_AA['id']);
            $AA__AAAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AA__A_AAA['strikeout_rewards'];
            $AA__AAAAA=$VbktIGT;
            $VbkvPGT=$AA__AAA_A*$AA__AAAA_;
            unset($VbktIGU);
            $VbktIGU=round($VbkvPGT,2);
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $AA__AA___=$VbktIGT;
            $VbkzAGT=array();
            $VbkzAGT['uniacid']=UNIACID;
            $VbkzAGT['user_id']=$AA__AA_AA['id'];
            $VbkzAGT['status']=1;
            $VbkzAGT['is_daozhang']=1;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AA_A_____=$VbktIGT;
            $VbkGT=!empty($AA__AAAAA);
            if ($VbkGT) {
                $VbkzAGT=array();
                $VbkzAGT[]='in';
                $VbkzAGT[]=$AA__AAAAA;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $AA_A_____['type']=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_fenxiao_order")->where($AA_A_____)->sum('money');
            $AA__AA__A=$VbktIGT;
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['user_id']=$AA__AA_AA['id'];
            $VbkzAvPGT['type']=7;
            $VbkzAvPGT['item_type']=11;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_money_log")->where($VbkzAvPGT)->sum('money');
            $AA_A____A=$VbktIGT;
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]='<';
            $VbkzAvPvPGT[]=0;
            $VbkzAvPGU=array();
            $VbkzAvPGU['uniacid']=UNIACID;
            $VbkzAvPGU['type']=7;
            $VbkzAvPGU['item_type']=1001;
            $VbkzAvPGU['user_id']=$AA__AA_AA['id'];
            $VbkzAvPGU['money']=$VbkzAvPvPGT;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_money_log")->where($VbkzAvPGU)->sum("money");
            $AA_A___A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=abs($AA_A___A_);
            $AA_A___A_=$VbktIGT;
            $VbkvPGT=$AA__AA__A-$AA_A____A;
            $VbkvPGU=$VbkvPGT+$AA_A___A_;
            unset($VbktIGV);
            $VbktIGV=round($VbkvPGU,2);
            unset($VbktIGT);
            $VbktIGT=$VbktIGV;
            $AA__AA__A=$VbktIGT;
            $VbkvPvPGT=$AA__AA___-$AA__AA__A;
            unset($VbktIGU);
            $VbktIGU=max(0,round($VbkvPvPGT,2));
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $AA__AA_A_=$VbktIGT;
        }
        L7070:
        $VbkzAGT=array();
        $VbkzAGT['strikeout_multiple_total']=$AA__AA___;
        $VbkzAGT['strikeout_multiple_surplus']=$AA__AA_A_;
        $VbkzAGT['strikeout_multiple_ok']=$AA__AA__A;
        return $VbkzAGT;
}public static function getStrikeoutMoneyOk($AA_A_AA__)
{
        $__xend_args=array($AA_A_AA__)+func_get_args();
        $AA_A_AA__=$__xend_args[0];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AA_A__A_A=$VbktIGT;
        $VbkGT=$AA_A__A_A['is_strikeout']!=1;
        if ($VbkGT) {
            return 0;
        }
        $VbkU=is_array($AA_A_AA__);
        if ($VbkU) {
            unset($VbktIGT);
            $VbktIGT=$AA_A_AA__;
            $AA_A__AA_=$VbktIGT;
        } else {
            $VbkzAvPGT=array();
            $VbkzAvPGT["id"]=$AA_A_AA__;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->field("id,level,strikeout_multiple,commission_total")->find();
            $AA_A__AA_=$VbktIGT;
        }
        $VbkGT=(bool)empty($AA_A__AA_);
        if (!$VbkGT) {
            $VbkGT=(bool)empty($AA_A__AA_['id']);
        }
        if ($VbkGT) {
            return 0;
        }
        unset($VbktIGT);
        $VbktIGT=$AA_A__A_A['strikeout_rewards'];
        $AA_A__AAA=$VbktIGT;
        $VbkzAGT=array();
        $VbkzAGT['uniacid']=UNIACID;
        $VbkzAGT['user_id']=$AA_A__AA_['id'];
        $VbkzAGT['status']=1;
        $VbkzAGT['is_daozhang']=1;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $AA_A_A___=$VbktIGT;
        $VbkGT=!empty($AA_A__AAA);
        if ($VbkGT) {
            $VbkzAGT=array();
            $VbkzAGT[]='in';
            $VbkzAGT[]=$AA_A__AAA;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AA_A_A___['type']=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($AA_A_A___)->sum('money');
        $AA_A_A__A=$VbktIGT;
        $VbkzAvPGT=array();
        $VbkzAvPGT['uniacid']=UNIACID;
        $VbkzAvPGT['user_id']=$AA_A__AA_['id'];
        $VbkzAvPGT['type']=7;
        $VbkzAvPGT['item_type']=11;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_money_log")->where($VbkzAvPGT)->sum('money');
        $AA_A_A_A_=$VbktIGT;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='<';
        $VbkzAvPvPGT[]=0;
        $VbkzAvPGU=array();
        $VbkzAvPGU['uniacid']=UNIACID;
        $VbkzAvPGU['type']=7;
        $VbkzAvPGU['item_type']=1001;
        $VbkzAvPGU['user_id']=$AA_A__AA_['id'];
        $VbkzAvPGU['money']=$VbkzAvPvPGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_money_log")->where($VbkzAvPGU)->sum("money");
        $AA_A_A_AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=abs($AA_A_A_AA);
        $AA_A_A_AA=$VbktIGT;
        $VbkvPGT=$AA_A_A__A-$AA_A_A_A_;
        $VbkvPGU=$VbkvPGT+$AA_A_A_AA;
        unset($VbktIGV);
        $VbktIGV=round($VbkvPGU,2);
        $AA_A_A__A=$VbktIGV;
        return $AA_A_A__A;
}public static function getMaxStrikeoutMoney($AA_AA_AAA)
{
        $__xend_args=array($AA_AA_AAA)+func_get_args();
        $AA_AA_AAA=$__xend_args[0];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AA_A_AA_A=$VbktIGT;
        $VbkGT=$AA_A_AA_A['is_strikeout']==1;
        if ($VbkGT) {
            return 0;
        }
        $VbkU=is_array($AA_AA_AAA);
        if ($VbkU) {
            unset($VbktIGT);
            $VbktIGT=$AA_AA_AAA;
            $AA_A_AAA_=$VbktIGT;
        } else {
            $VbkzAvPGT=array();
            $VbkzAvPGT["id"]=$AA_AA_AAA;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->field("id,level,strikeout_multiple,commission_total")->find();
            $AA_A_AAA_=$VbktIGT;
        }
        $VbkGT=(bool)empty($AA_A_AAA_);
        $VbkGU=!$VbkGT;
        if ($VbkGU) {
            $VbkGT=(bool)empty($AA_A_AAA_['id']);
        }
        if ($VbkGT) {
            return 0;
        }
        unset($VbktIGT);
        $VbktIGT=FenxiaoLevel::getLevels(1);
        $AA_A_AAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$AA_A_AAA_['level'];
        $AA_AA____=$VbktIGT;
        $VbkGT=$AA_A_AAA_['strikeout_multiple']<=-1;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=round($AA_A_AAAA[$AA_AA____]['strikeout_multiple'],2);
            $AA_AA___A=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=round($AA_A_AAA_['strikeout_multiple'],2);
            $AA_AA___A=$VbktIGT;
        }
        $VbkGT=$AA_AA___A>0;
        if ($VbkGT) {
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]=-1;
            $VbkzAvPvPGT[]=0;
            $VbkzAvPvPGT[]=2;
            $VbkzAvPGU=array();
            $VbkzAvPGU[]='in';
            $VbkzAvPGU[]=$VbkzAvPvPGT;
            $VbkzAGV=array();
            $VbkzAGV['o.uniacid']=UNIACID;
            $VbkzAGV['o.user_id']=$AA_A_AAA_['id'];
            $VbkzAGV['o.is_pay']=1;
            $VbkzAGV['o.refund_status']=$VbkzAvPGU;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGV;
            $AA_AA__A_=$VbktIGT;
            $VbkGT=!empty($AA_AA__AA);
            if ($VbkGT) {
                $VbkzAGT=array();
                $VbkzAGT[]='in';
                $VbkzAGT[]=$AA_AA__AA;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $AA_AA__A_['og.goods_id']=$VbktIGT;
            }
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($AA_AA__A_)->sum('og.price');
            $AA_AA_A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AA_A_AAA_['commission_total'];
            $AA_AA_A_A=$VbktIGT;
            $VbkGT=$AA_AA___A*$AA_AA_A__;
            $VbkGU=$AA_AA_A_A>=$VbkGT;
            $VbkGT=$AA_AA___A*$AA_AA_A__;
            $VbkGU=$VbkGT-$AA_AA_A_A;
            unset($VbktIGV);
            $VbktIGV=$VbkGU;
            unset($VbktIGT);
            $VbktIGT=$VbktIGV;
            $AA_AA_AA_=$VbktIGT;
            return max(0,$AA_AA_AA_);
        }
        return 0;
}public static function unfreezeCommission($AAA___AA_)
{
        $__xend_args=array($AAA___AA_)+func_get_args();
        $AAA___AA_=$__xend_args[0];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AA_AAA___=$VbktIGT;
        $VbkGT=$AA_AAA___['status']!=1;
        $VbkGV=(bool)$VbkGT;
        if (!$VbkGV) {
            $VbkGU=$AA_AAA___['is_strikeout']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=User::getInfo($AAA___AA_);
        $AA_AAA__A=$VbktIGT;
        $VbkGT=$AA_AAA__A['freeze_commission']<=0;
        $VbkGU=(bool)$VbkGT;
        $VbkGV=!$VbkGU;
        if ($VbkGV) {
            $VbkGU=(bool)empty($AA_AAA__A);
        }
        if ($VbkGU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=FenxiaoLevel::getLevels(1);
        $AA_AAA_A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$AA_AAA__A['level'];
        $AA_AAA_AA=$VbktIGT;
        $VbkGT=$AA_AAA__A['strikeout_multiple']<=-1;
        if (!($VbkGT)) {
            unset($VbktIGT);
            $VbktIGT=round($AA_AAA_A_[$AA_AAA_AA]['strikeout_multiple'],2);
            $AA_AAAA__=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=round($AA_AAA__A['strikeout_multiple'],2);
            $AA_AAAA__=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=false;
        $AA_AAAA_A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $AA_AAAAA_=$VbktIGT;
        $VbkGT=$AA_AAAA__>0;
        if (!($VbkGT)) {
            unset($VbktIGT);
            $VbktIGT=$AA_AAA__A['commission_total'];
            $AA_AAAAAA=$VbktIGT;
            $VbkGT=$AA_AAA___['commission_received_type']==1;
            if ($VbkGT) {
                $VbkzAGT=array();
                $VbkzAGT[]=1;
                $VbkzAGT[]=2;
                $VbkzAGT[]=3;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $AAA______=$VbktIGT;
                goto L18228;
            }
            $VbkzAGT=array();
            $VbkzAGT[]=3;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AAA______=$VbktIGT;
            L18228:
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]='<';
            $VbkzAvPvPGT[]=0;
            $VbkzAvPGU=array();
            $VbkzAvPGU['uniacid']=UNIACID;
            $VbkzAvPGU['type']=7;
            $VbkzAvPGU['item_type']=1001;
            $VbkzAvPGU['user_id']=$AA_AAA__A['id'];
            $VbkzAvPGU['money']=$VbkzAvPvPGT;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_money_log")->where($VbkzAvPGU)->sum("money");
            $AAA_____A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=abs($AAA_____A);
            $AAA_____A=$VbktIGT;
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]='in';
            $VbkzAvPvPGT[]=$AAA______;
            $VbkzAvPGU=array();
            $VbkzAvPGU['o.user_id']=$AA_AAA__A['id'];
            $VbkzAvPGU['o.status']=$VbkzAvPvPGT;
            unset($VbktIGT);
            $VbktIGT=Order::getAchievement($VbkzAvPGU);
            $AAA____A_=$VbktIGT;
            $VbkGT=$AA_AAAA__*$AAA____A_;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $AAA____AA=$VbktIGT;
            $VbkGT=$AA_AAAAAA<$AAA____AA;
            if(!($VbkGT))goto L19799;
            unset($VbktIGT);
            $VbktIGT=true;
            $AA_AAAA_A=$VbktIGT;
            $VbkGT=$AAA____AA-$AA_AAAAAA;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $AAA___A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AA_AAA__A['freeze_commission'];
            $AA_AAAAA_=$VbktIGT;
            $VbkGT=$AA_AAAAA_>$AAA___A__;
            if(!($VbkGT))goto L19799;
            unset($VbktIGT);
            $VbktIGT=$AAA___A__;
            $AA_AAAAA_=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=true;
            $AA_AAAA_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AA_AAA__A['freeze_commission'];
            $AA_AAAAA_=$VbktIGT;
        }
        L19799:
        $VbkGT=$AA_AAAAA_<=0;
        if ($VbkGT) {
            return false;
        }
        $VbkvPGT=0-$AA_AAAAA_;
        $VbkzAvPGT=array();
        unset($VbktIGU);
        $VbktIGU=User::setUserMoney($AA_AAA__A['id'],$VbkvPGT,7,1001,"收益解冻",$VbkzAvPGT);
        if ($VbktIGU) {
            $VbkzAvPGT=array();
            \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA_AAA__A['id'],$AA_AAAAA_,1001,"收益解冻",$VbkzAvPGT);
        }
        return true;
}
}
