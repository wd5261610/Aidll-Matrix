<?php
// decompiled from CloudWarehouse.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class CloudWarehouse extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A_AA_A__AAA=$OcxtII5;
        if (empty($A_AA_A__AAA)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AA_A__AAA=$OcxtII5;
        }
        if (!in_array('cloud_warehouse',(array)$A_AA_A__AAA['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        unset($OcxtII5);
        $OcxtII5=$A_AA_A__AAA;
        $A_AA_A__AAA['cloud_warehouse']['base']=$OcxtII5;
        return ($A_AA_A__AAA['cloud_warehouse'] ?? null);
}public static function settlement($A_AA_AA__AA)
{
        $__xend_args=array($A_AA_AA__AA)+func_get_args();
        $A_AA_AA__AA=$__xend_args[0];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AA_A_A___=$OcxtII5;
        $OcxI5=$A_AA_A_A___['status']!=1;
        if ($OcxI5) {
            return false;
        }
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='>';
        $OcxzAvPvPI5[]=0;
        $OcxzAvPvPvPI6=array();
        $OcxzAvPvPvPI6[]=-1;
        $OcxzAvPvPvPI6[]=2;
        $OcxzAvPvPI7=array();
        $OcxzAvPvPI7[]='in';
        $OcxzAvPvPI7[]=$OcxzAvPvPvPI6;
        $OcxzAvPI8=array();
        $OcxzAvPI8["id"]=$A_AA_AA__AA;
        $OcxzAvPI8['status']=$OcxzAvPvPI5;
        $OcxzAvPI8['refund_status']=$OcxzAvPvPI7;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI8)->find();
        $A_AA_A_A__A=$OcxtII5;
        $OcxU=empty($A_AA_A_A__A);
        if ($OcxU) {
            return false;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5["uniacid"]=UNIACID;
        $OcxzAvPI5["order_id"]=$A_AA_A_A__A['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->select();
        $A_AA_A_A_A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=FenxiaoLevel::getLevels(1);
        $A_AA_A_A_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_AA_A_A__A['user_id']);
        $A_AA_A_AA__=$OcxtII5;
        $OcxvPI5=(string)$A_AA_A_A___['cw_goods'];
        unset($OcxtII6);
        $OcxtII6=explode(",",$OcxvPI5);
        $A_AA_A_AA_A=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=true;
        $A_AA_A_AAA_=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AA_A_A_A_ as $A_AA_A_AAAA=>$A_AA_AA____){$OcxEc1[$A_AA_A_AAAA]=$A_AA_AA____;};
        $Ocx1i=0;
        L3232:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_AA_A_AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA_A_AAAA[$Ocx1i];
            $A_AA_A_AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_AA_A_AAAA];
            $A_AA_AA____=$OcxtII5;
            $OcxU=in_array($A_AA_AA____['goods_id'],$A_AA_A_AA_A);
            if (!($OcxU)) {
                unset($OcxtII5);
                $OcxtII5=self::fanhuanJiesuan($A_AA_A_AA__,$A_AA_AA____,$A_AA_A_A_AA);
                $A_AA_AA___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=self::jinhuo($A_AA_A_AA__,$A_AA_A_A__A,$A_AA_AA____,$A_AA_A_A_AA);
                $A_AA_AA__A_=$OcxtII5;
                $OcxI5=!$A_AA_AA__A_;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A_AA_A_AAA_=$OcxtII5;
                }
                self::chuhuo($A_AA_A_AA__['sup_uid'],$A_AA_AA____,$A_AA_A_A_AA,$A_AA_AA____['total'],$A_AA_A_AA__,$A_AA_AA___A);
            } else {
                unset($OcxtII5);
                $OcxtII5=false;
                $A_AA_A_AAA_=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L3232;
        }
        if ($A_AA_A_AAA_) {
            $OcxI5=$A_AA_A_A__A['order_source']!=8;
            if(!($OcxI5))goto L6145;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A_A__A['id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['order_source']=8;
            $OcxzAvPI6['status']=3;
            $OcxzAvPI6['deliverytime']=time();
            $OcxzAvPI6['completetime']=time();
            Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
        }
        L6145:
        return $A_AA_A_AAA_;
}public static function getJinhuoPrice($A_AA_AAAAA_,$A_AA_AAAAAA)
{
        $__xend_args=array($A_AA_AAAAA_,$A_AA_AAAAAA)+func_get_args();
        $A_AA_AAAAA_=$__xend_args[0];
        $A_AA_AAAAAA=$__xend_args[1];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AA_AA_A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=Fenxiao::getSet();
        $A_AA_AA_A_A=$OcxtII5;
        $OcxI5=$A_AA_AA_A__['status']!=1;
        $OcxI7=(bool)$OcxI5;
        if (!$OcxI7) {
            $OcxI6=$A_AA_AA_A_A['status']!=1;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxI8=(bool)$OcxI7;
        $OcxI9=!$OcxI8;
        if ($OcxI9) {
            $OcxI8=(bool)empty($A_AA_AA_A__['cw_goods']);
        }
        if ($OcxI8) {
            return __json(0,'未开启云仓');
        }
        if (empty($A_AA_AAAAA_)) {
            return __json(0,'用户不存在');
        }
        $OcxvPI5=(string)$A_AA_AA_A__['cw_goods'];
        unset($OcxtII6);
        $OcxtII6=explode(",",$OcxvPI5);
        $A_AA_AA_AA_=$OcxtII6;
        $OcxI5=!in_array($A_AA_AAAAAA['id'],$A_AA_AA_AA_);
        if ($OcxI5) {
            return __json(0,'不是云仓商品');
        }
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_AA_AAAAAA['plugin']);
        $A_AA_AA_AAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AA_AA_AAA['cloud_warehouse'];
        $A_AA_AAA___=$OcxtII5;
        $OcxI5=(bool)empty($A_AA_AAA___);
        $OcxI6=!$OcxI5;
        if ($OcxI6) {
            $OcxI5=(bool)empty($A_AA_AAA___['buy']);
        }
        if ($OcxI5) {
            return __json(0,'未配置购买数量');
        }
        unset($OcxtII5);
        $OcxtII5=max(1,$A_AA_AAAAAA['total']);
        $A_AA_AAA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=false;
        $A_AA_AAA_A_=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AA_AAA___['buy'] as $A_AA_AAA_AA=>$A_AA_AAAA__){$OcxEc1[$A_AA_AAA_AA]=$A_AA_AAAA__;};
        $Ocx1i=0;
        L8920:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_AA_AAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA_AAA_AA[$Ocx1i];
            $A_AA_AAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_AA_AAA_AA];
            $A_AA_AAAA__=$OcxtII5;
            $OcxI5=$A_AA_AAA__A>=$A_AA_AAAA__['total'];
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_AA_AAAA__['total']>0;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$A_AA_AAAA__['price']>0;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=$A_AA_AAAA__['price'];
                $A_AA_AAAA_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=true;
                $A_AA_AAA_A_=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L8920;
        }
        $OcxI5=!$A_AA_AAA_A_;
        if ($OcxI5) {
            return __json(0,'不符合折扣数量');
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['price']=$A_AA_AAAA_A;
        return __json(1,'操作成功',$OcxzAvPI5);
}public static function upgradeAddStock($A_AAA_____A,$A_AAA____A_)
{
        $__xend_args=array($A_AAA_____A,$A_AAA____A_)+func_get_args();
        $A_AAA_____A=$__xend_args[0];
        $A_AAA____A_=$__xend_args[1];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AAA______=$OcxtII5;
        return false;
}public static function fanhuanJiesuan($A_AAA__AAAA,$A_AAA_A____,$A_AAA_A___A)
{
        $__xend_args=array($A_AAA__AAAA,$A_AAA_A____,$A_AAA_A___A)+func_get_args();
        $A_AAA__AAAA=$__xend_args[0];
        $A_AAA_A____=$__xend_args[1];
        $A_AAA_A___A=$__xend_args[2];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AAA____AA=$OcxtII5;
        $OcxI5=!empty($A_AAA_A___A[$A_AAA__AAAA['level']]);
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAA_A___A[$A_AAA__AAAA['level']]['sort']>=$A_AAA_A___A[$A_AAA____AA['level']]['sort'];
            $OcxI7=(bool)$OcxI6;
        }
        if (!($OcxI7)) {
            $OcxI5=floatval($A_AAA____AA['fanhuan_rate'])/100;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_AAA___A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A_AAA____AA['delayed_daozhang']);
            $A_AAA___A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A_AAA_A___A[$A_AAA__AAAA['level']]['cloud_warehouse_stock']);
            $A_AAA___AA_=$OcxtII5;
            $OcxI5=$A_AAA___AA_>0;
            if ($OcxI5) {
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='>';
                $OcxzAvPvPI5[]=0;
                $OcxzAvPI6=array();
                $OcxzAvPI6['o.uniacid']=UNIACID;
                $OcxzAvPI6['o.user_id']=$A_AAA__AAAA['id'];
                $OcxzAvPI6['og.goods_id']=$A_AAA_A____['goods_id'];
                $OcxzAvPI6['status']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")->where($OcxzAvPI6)->sum("total");
                $A_AAA___AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A_AAA___AAA);
                $A_AAA___AAA=$OcxtII5;
                $OcxI5=$A_AAA___AA_>$A_AAA___AAA;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=max(1,$A_AAA_A____['total']);
                    $A_AAA__A___=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=iunserializer($A_AAA_A____['goods_info']);
                    $A_AAA__A__A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=iunserializer($A_AAA__A__A['cloud_warehouse']);
                    $A_AAA__A_A_=$OcxtII5;
                    $OcxI5=$A_AAA__A__A['cloud_warehouse_rule']==1;
                    if ($OcxI5) {
                        $OcxI5=intval($A_AAA__A_A_['money2'])*$A_AAA__A___;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A_AAA__A_AA=$OcxtII5;
                        $OcxI5=intval($A_AAA__A_A_['money1'])/100;
                        $OcxI6=$OcxI5*$A_AAA_A____['price'];
                        unset($OcxtII7);
                        $OcxtII7=$OcxI6;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII7;
                        $A_AAA__AA__=$OcxtII5;
                        $OcxI5=$A_AAA__AA__>0;
                        if(!($OcxI5))goto L16247;
                        unset($OcxtII5);
                        $OcxtII5=$A_AAA__AA__;
                        $A_AAA__A_AA=$OcxtII5;
                        goto L16247;
                    }
                    $OcxI5=$A_AAA__A__A['cloud_warehouse_rule']==2;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=0;
                        $A_AAA__A_AA=$OcxtII5;
                        $OcxI5=$A_AAA__AAAA['is_distributor']==1;
                        $OcxI7=(bool)$OcxI5;
                        if ($OcxI7) {
                            $OcxI6=$A_AAA__AAAA['distributor_status']==1;
                            $OcxI7=(bool)$OcxI6;
                        }
                        if(!($OcxI7))goto L16247;
                        $OcxvPvPI5='level' . $A_AAA__AAAA['level'];
                        $OcxI6=intval($A_AAA__A_A_['level'][$OcxvPvPI5]['money2'])*$A_AAA__A___;
                        unset($OcxtII7);
                        $OcxtII7=$OcxI6;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII7;
                        $A_AAA__A_AA=$OcxtII5;
                        $OcxvPvPI5='level' . $A_AAA__AAAA['level'];
                        $OcxI6=intval($A_AAA__A_A_['level'][$OcxvPvPI5]['money1'])/100;
                        $OcxI7=$OcxI6*$A_AAA_A____['price'];
                        unset($OcxtII8);
                        $OcxtII8=$OcxI7;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII8;
                        $A_AAA__AA__=$OcxtII5;
                        $OcxI5=$A_AAA__AA__>0;
                        if(!($OcxI5))goto L16247;
                        unset($OcxtII5);
                        $OcxtII5=$A_AAA__AA__;
                        $A_AAA__A_AA=$OcxtII5;
                        goto L16247;
                    }
                    $OcxI5=$A_AAA___A__*$A_AAA_A____['price'];
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_AAA__A_AA=$OcxtII5;
                    goto L16247;
                }
                unset($OcxtII5);
                $OcxtII5=0;
                $A_AAA__A_AA=$OcxtII5;
                goto L16247;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AAA__A_AA=$OcxtII5;
            L16247:
            unset($OcxtII5);
            $OcxtII5=round($A_AAA__A_AA,2);
            $A_AAA__A_AA=$OcxtII5;
            $OcxI5=$A_AAA__A_AA>0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A_AAA__AAAA['id'];
                $OcxzAI5["order_id"]=$A_AAA_A____['order_id'];
                $OcxzAI5["og_id"]=$A_AAA_A____['id'];
                $OcxzAI5["goods_id"]=$A_AAA_A____['goods_id'];
                $OcxzAI5["xd_uid"]=$A_AAA_A____['user_id'];
                $OcxzAI5["money"]=$A_AAA__A_AA;
                $OcxzAI5["type"]=20;
                $OcxzAI5["level"]=$A_AAA__AAAA['level'];
                $OcxzAI5["is_daozhang"]=0;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_AAA__AA_A=$OcxtII5;
                $OcxI5=$A_AAA___A_A>0;
                if ($OcxI5) {
                    $OcxI5=$A_AAA___A_A*86400;
                    $OcxI6=time()+$OcxI5;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_AAA__AA_A['dztime']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission($A_AAA__AA_A['order_id'],$A_AAA__AA_A['og_id'],$A_AAA__AA_A['type']);
                $A_AAA__AAA_=$OcxtII5;
                $OcxU=empty($A_AAA__AAA_);
                if(!($OcxU))goto L17638;
                Db::name("bbfx_fenxiao_order")->insert($A_AAA__AA_A);
            }
            L17638:
            return $A_AAA__A_AA;
        } else {
            return 0;
        }
        return;
}public static function checkStock($A_AAA_A__A_,$A_AAA_A__AA,$A_AAA_A_A__)
{
        $__xend_args=array($A_AAA_A__A_,$A_AAA_A__AA,$A_AAA_A_A__)+func_get_args();
        $A_AAA_A__A_=$__xend_args[0];
        $A_AAA_A__AA=$__xend_args[1];
        $A_AAA_A_A__=$__xend_args[2];
        return __json(1,'进货库存充足');
}public static function jinhuo($A_AAA_AA___,$A_AAA_AA__A,$A_AAA_AA_A_,$A_AAA_AA_AA)
{
        $__xend_args=array($A_AAA_AA___,$A_AAA_AA__A,$A_AAA_AA_A_,$A_AAA_AA_AA)+func_get_args();
        $A_AAA_AA___=$__xend_args[0];
        $A_AAA_AA__A=$__xend_args[1];
        $A_AAA_AA_A_=$__xend_args[2];
        $A_AAA_AA_AA=$__xend_args[3];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AAA_A_A_A=$OcxtII5;
        $OcxI5=$A_AAA_AA_AA[$A_AAA_AA___['level']]['sort']>=$A_AAA_AA_AA[$A_AAA_A_A_A['level']]['sort'];
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAA_AA___['is_distributor']==1;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxI9=(bool)$OcxI7;
        if ($OcxI9) {
            $OcxI8=$A_AAA_AA___['distributor_status']==1;
            $OcxI9=(bool)$OcxI8;
        }
        if ($OcxI9) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['user_id']=$A_AAA_AA___['id'];
            $OcxzAvPI5['item_id']=$A_AAA_AA_A_['id'];
            $OcxzAvPI5['type']=1;
            $OcxzAvPI5['item_type']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_stock_record")->where($OcxzAvPI5)->find();
            $A_AAA_A_AA_=$OcxtII5;
            if (empty($A_AAA_A_AA_)) {
                unset($OcxtII5);
                $OcxtII5=intval($A_AAA_AA_A_['total']);
                $A_AAA_A_AAA=$OcxtII5;
                self::setStock($A_AAA_AA___['id'],$A_AAA_AA_A_['goods_id'],$A_AAA_A_AAA,1,1,"进货",$A_AAA_AA_A_);
                $OcxvPI5=-1*$A_AAA_A_AAA;
                self::setStock($A_AAA_AA___['id'],$A_AAA_AA_A_['goods_id'],$OcxvPI5,2,1,"进货",$A_AAA_AA_A_);
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['id']=$A_AAA_AA_A_['id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['is_cloud_warehouse_jinhuo']=1;
            Db::name("bbfx_order_goods")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['order_type']=0;
            $OcxzAvPI5['order_id']=$A_AAA_AA_A_['order_id'];
            $OcxzAvPI5['og_id']=$A_AAA_AA_A_['id'];
            Db::name("bbfx_fenxiao_order")->where($OcxzAvPI5)->delete();
            return true;
        }
        return false;
}public static function chuhuo($A_AAAA_AAAA,$A_AAAAA____,$A_AAAAA___A,$A_AAAAA__A_,$A_AAAAA__AA,$A_AAAAA_A__)
{
        $__xend_args=array($A_AAAA_AAAA,$A_AAAAA____,$A_AAAAA___A,$A_AAAAA__A_,$A_AAAAA__AA,$A_AAAAA_A__)+func_get_args();
        $A_AAAA_AAAA=$__xend_args[0];
        $A_AAAAA____=$__xend_args[1];
        $A_AAAAA___A=$__xend_args[2];
        $A_AAAAA__A_=$__xend_args[3];
        $A_AAAAA__AA=$__xend_args[4];
        $A_AAAAA_A__=$__xend_args[5];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AAA_AAA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_AAAA_AAAA);
        $A_AAA_AAA_A=$OcxtII5;
        $OcxU=empty($A_AAA_AAA_A);
        if ($OcxU) {
            return false;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['user_id']=$A_AAA_AAA_A['id'];
        $OcxzAvPI5['goods_id']=$A_AAAAA____['goods_id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->value("stock");
        $A_AAA_AAAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_AAA_AAAA_);
        $A_AAA_AAAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_AAAAA___A[$A_AAA_AAA_A['level']]['sort']);
        $A_AAA_AAAAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_AAAAA___A[$A_AAA_AAA__['level']]['sort']);
        $A_AAAA_____=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=-1;
        $A_AAAA____A=$OcxtII5;
        $OcxI5=$A_AAA_AAA_A['is_distributor']==1;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAA_AAA_A['distributor_status']==1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=intval($A_AAAAA___A[$A_AAAAA__AA['level']]['sort']);
            $A_AAAA____A=$OcxtII5;
        }
        $OcxI5=$A_AAA_AAAAA>=$A_AAAA_____;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAA_AAAAA>$A_AAAA____A;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxI9=(bool)$OcxI7;
        if ($OcxI9) {
            $OcxI8=$A_AAA_AAA_A['is_distributor']==1;
            $OcxI9=(bool)$OcxI8;
        }
        $OcxIB=(bool)$OcxI9;
        if ($OcxIB) {
            $OcxIA=$A_AAA_AAA_A['distributor_status']==1;
            $OcxIB=(bool)$OcxIA;
        }
        $OcxID=(bool)$OcxIB;
        if ($OcxID) {
            $OcxIC=$A_AAA_AAAA_>0;
            $OcxID=(bool)$OcxIC;
        }
        if ($OcxID) {
            $OcxI5=$A_AAAAA__A_>$A_AAA_AAAA_;
            if ($OcxI5) {
                $OcxI5=$A_AAAAA__A_-$A_AAA_AAAA_;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AAAAA__A_=$OcxtII5;
                goto L23646;
            }
            unset($OcxtII5);
            $OcxtII5=intval($A_AAAAA____['total']);
            $A_AAA_AAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AAAAA__A_=$OcxtII5;
            L23646:
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['user_id']=$A_AAA_AAA_A['id'];
            $OcxzAvPI5['item_id']=$A_AAAAA____['id'];
            $OcxzAvPI5['type']=1;
            $OcxzAvPI5['item_type']=2;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_stock_record")->where($OcxzAvPI5)->find();
            $A_AAAA___A_=$OcxtII5;
            $OcxU=empty($A_AAAA___A_);
            if(!($OcxU))goto L31596;
            $OcxvPI5=-1*$A_AAA_AAAA_;
            self::setStock($A_AAA_AAA_A['id'],$A_AAAAA____['goods_id'],$OcxvPI5,1,2,"出货",$A_AAAAA____);
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_AAAAA____['goods_info']);
            $A_AAAA___AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_AAAA___AA['plugin']);
            $A_AAAA__A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AAAA__A__['cloud_warehouse']['capital'];
            $A_AAAA__A_A=$OcxtII5;
            addFileLog("c111",json_decode($A_AAAA__A__));
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_AAAA___AA['cloud_warehouse_chuhuo']);
            $A_AAAA__AA_=$OcxtII5;
            addFileLog("c111",json_decode($A_AAAA__A__));
            $OcxI5=$A_AAAAA___A[$A_AAA_AAA_A['level']]['sort']>=$A_AAAAA___A[$A_AAAAA__AA['level']]['sort'];
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_AAAAA___A[$A_AAAAA__AA['level']]['sort']>=$A_AAAAA___A[$A_AAA_AAA__['level']]['sort'];
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                $OcxvPvPI5='level' . $A_AAAAA__AA['level'];
                $OcxI6=intval($A_AAAA__AA_['level'][$OcxvPvPI5]['money2'])*$A_AAA_AAAA_;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_AAAA__AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_AAAAA__AA['level'];
                $OcxI6=intval($A_AAAA__AA_['level'][$OcxvPvPI5]['money1'])/100;
                $OcxI7=$OcxI6*$A_AAAAA____['price'];
                unset($OcxtII8);
                $OcxtII8=$OcxI7;
                unset($OcxtII5);
                $OcxtII5=$OcxtII8;
                $A_AAAA_A___=$OcxtII5;
                $OcxI5=$A_AAAA_A___>0;
                if(!($OcxI5))goto L26118;
                $OcxI5=$A_AAAA_A___/$A_AAAAA____['total'];
                $OcxI6=$OcxI5*$A_AAA_AAAA_;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_AAAA__AAA=$OcxtII5;
                goto L26118;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AAAA__AAA=$OcxtII5;
            L26118:
            $OcxvPvPI5='level' . $A_AAA_AAA_A['level'];
            $OcxI6=intval($A_AAAA__AA_['level'][$OcxvPvPI5]['money2'])*$A_AAA_AAAA_;
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A_AAAA_A__A=$OcxtII5;
            $OcxvPvPI5='level' . $A_AAA_AAA_A['level'];
            $OcxI6=intval($A_AAAA__AA_['level'][$OcxvPvPI5]['money1'])/100;
            $OcxI7=$OcxI6*$A_AAAAA____['price'];
            unset($OcxtII8);
            $OcxtII8=$OcxI7;
            unset($OcxtII5);
            $OcxtII5=$OcxtII8;
            $A_AAAA_A_A_=$OcxtII5;
            $OcxI5=$A_AAAA_A_A_>0;
            if ($OcxI5) {
                $OcxI5=$A_AAAA_A_A_/$A_AAAAA____['total'];
                $OcxI6=$OcxI5*$A_AAA_AAAA_;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_AAAA_A__A=$OcxtII5;
            }
            $OcxI5=$A_AAAA_A__A-$A_AAAA__AAA;
            $OcxI6=$A_AAAAA_A__/$A_AAAAA____['total'];
            $OcxI7=$OcxI6*$A_AAA_AAAA_;
            $OcxI8=$OcxI5-$OcxI7;
            unset($OcxtII9);
            $OcxtII9=$OcxI8;
            unset($OcxtII5);
            $OcxtII5=$OcxtII9;
            $A_AAAA_A__A=$OcxtII5;
            $OcxI5=$A_AAA_AAA__['chuhuo_deduct_pingji']==1;
            if ($OcxI5) {
                $OcxzAvPvPvPI5=array();
                $OcxzAvPvPvPI5[]=6;
                $OcxzAvPvPvPI5[]=16;
                $OcxzAvPvPI6=array();
                $OcxzAvPvPI6[]='in';
                $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
                $OcxzAvPI7=array();
                $OcxzAvPI7["uniacid"]=UNIACID;
                $OcxzAvPI7["order_id"]=$A_AAAAA____['order_id'];
                $OcxzAvPI7["og_id"]=$A_AAAAA____['id'];
                $OcxzAvPI7["goods_id"]=$A_AAAAA____['goods_id'];
                $OcxzAvPI7['type']=$OcxzAvPvPI6;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI7)->sum("money");
                $A_AAAA_A_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=round($A_AAAA_A_AA,2);
                $A_AAAA_A_AA=$OcxtII5;
                $OcxI5=$A_AAAA_A_AA>0;
                if(!($OcxI5))goto L28245;
                $OcxI5=$A_AAAA_A__A-$A_AAAA_A_AA;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                $A_AAAA_A__A=$OcxtII6;
            }
            L28245:
            unset($OcxtII5);
            $OcxtII5=round($A_AAAA_A__A,2);
            $A_AAAA_A__A=$OcxtII5;
            $OcxI5=$A_AAAA_A__A>0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A_AAA_AAA_A['id'];
                $OcxzAI5["order_id"]=$A_AAAAA____['order_id'];
                $OcxzAI5["og_id"]=$A_AAAAA____['id'];
                $OcxzAI5["goods_id"]=$A_AAAAA____['goods_id'];
                $OcxzAI5["xd_uid"]=$A_AAAAA____['user_id'];
                $OcxzAI5["money"]=$A_AAAA_A__A;
                $OcxzAI5["type"]=21;
                $OcxzAI5["level"]=$A_AAA_AAA_A['level'];
                $OcxzAI5["is_daozhang"]=0;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_AAAA_AA__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission($A_AAAA_AA__['order_id'],$A_AAAA_AA__['og_id'],$A_AAAA_AA__['type'],$A_AAAA_AA__['user_id'],$A_AAAA_AA__['level']);
                $A_AAAA_AA_A=$OcxtII5;
                $OcxU=empty($A_AAAA_AA_A);
                if(!($OcxU))goto L29382;
                Db::name("bbfx_fenxiao_order")->insert($A_AAAA_AA__);
            }
            L29382:
            $OcxI5=!empty($A_AAAA__A_A);
            if ($OcxI5) {
                $OcxvPvPI5='level' . $A_AAA_AAA_A['level'];
                unset($OcxtII6);
                $OcxtII6=round($A_AAAA__A_A[$OcxvPvPI5],2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AAAA_AAA_=$OcxtII5;
                $OcxvPI5=$A_AAAA_AAA_*$A_AAA_AAAA_;
                unset($OcxtII6);
                $OcxtII6=round($OcxvPI5,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AAAA_AAA_=$OcxtII5;
            }
            $OcxI5=$A_AAAA_AAA_<=0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['id']=$A_AAAAA____['goods_id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_goods")->where($OcxzAvPI5)->find();
                $A_AAAA___AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=\app\common\model\bbfxshop\Order::calculateVipGoodsPrice($A_AAA_AAA_A,$A_AAAA___AA);
                $A_AAAA_AAA_=$OcxtII5;
                $OcxvPI5=$A_AAAA_AAA_*$A_AAA_AAAA_;
                unset($OcxtII6);
                $OcxtII6=round($OcxvPI5,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AAAA_AAA_=$OcxtII5;
            }
            $OcxI5=$A_AAAA_AAA_>0;
            if(!($OcxI5))goto L31596;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=UNIACID;
            $OcxzAI5["user_id"]=$A_AAA_AAA_A['id'];
            $OcxzAI5["order_id"]=$A_AAAAA____['order_id'];
            $OcxzAI5["og_id"]=$A_AAAAA____['id'];
            $OcxzAI5["goods_id"]=$A_AAAAA____['goods_id'];
            $OcxzAI5["xd_uid"]=$A_AAAAA____['user_id'];
            $OcxzAI5["money"]=$A_AAAA_AAA_;
            $OcxzAI5["type"]=47;
            $OcxzAI5["level"]=$A_AAA_AAA_A['level'];
            $OcxzAI5["is_daozhang"]=0;
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_AAAA_AA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Fenxiao::is_existenceCommission($A_AAAA_AA__['order_id'],$A_AAAA_AA__['og_id'],$A_AAAA_AA__['type'],$A_AAAA_AA__['user_id'],$A_AAAA_AA__['level']);
            $A_AAAA_AA_A=$OcxtII5;
            $OcxU=empty($A_AAAA_AA_A);
            if(!($OcxU))goto L31596;
            Db::name("bbfx_fenxiao_order")->insert($A_AAAA_AA__);
        }
        L31596:
        $OcxI5=$A_AAAAA__A_>0;
        if ($OcxI5) {
            $OcxGiWg=self::chuhuo($A_AAA_AAA_A['sup_uid'],$A_AAAAA____,$A_AAAAA___A,$A_AAAAA__A_,$A_AAAAA__AA,$A_AAAAA_A__);
            return $OcxGiWg;
        }
        return;
}public static function setRefundResetStock($A_AAAAAA_AA)
{
        $__xend_args=array($A_AAAAAA_AA)+func_get_args();
        $A_AAAAAA_AA=$__xend_args[0];
        $OcxzAvPvPvPI5=array();
        $OcxzAvPvPvPI5[]=1;
        $OcxzAvPvPvPI5[]=2;
        $OcxzAvPvPvPI5[]=3;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='in';
        $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
        $OcxzAvPI7=array();
        $OcxzAvPI7['id']=$A_AAAAAA_AA;
        $OcxzAvPI7['status']=$OcxzAvPvPI6;
        $OcxzAvPI7['refund_status']=1;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI7)->find();
        $A_AAAAA_A_A=$OcxtII5;
        $OcxU=empty($A_AAAAA_A_A);
        if ($OcxU) {
            return false;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=$A_AAAAA_A_A['uniacid'];
        $OcxzAvPI5['order_id']=$A_AAAAA_A_A['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->field("id")->select();
        $A_AAAAA_AA_=$OcxtII5;
        $OcxU=empty($A_AAAAA_AA_);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=array_column($A_AAAAA_AA_,'id');
        $A_AAAAA_AAA=$OcxtII5;
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='in';
        $OcxzAvPvPI5[]=$A_AAAAA_AAA;
        $OcxzAvPI6=array();
        $OcxzAvPI6['type']=1;
        $OcxzAvPI6['item_type']=2;
        $OcxzAvPI6['item_id']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_cloud_warehouse_stock_record")->where($OcxzAvPI6)->select();
        $A_AAAAAA___=$OcxtII5;
        $OcxU=empty($A_AAAAAA___);
        if ($OcxU) {
            return false;
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAAAA___ as $A_AAAAAA__A=>$A_AAAAAA_A_){$OcxEc1[$A_AAAAAA__A]=$A_AAAAAA_A_;};
        $Ocx1i=0;
        L34358:
        if ($Ocx1i<count($OcxEc1)) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_AAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AAAAAA__A[$Ocx1i];
            $A_AAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_AAAAAA__A];
            $A_AAAAAA_A_=$OcxtII5;
            $OcxvPI5=-1*$A_AAAAAA_A_['stock'];
            self::setStock($A_AAAAAA_A_['user_id'],$A_AAAAAA_A_['goods_id'],$OcxvPI5,1,4,"退款返还",$A_AAAAAA_A_);
            $Ocx1i=$Ocx1i+1;
            goto L34358;
        }
        return;
}public static function takeDeliveryGoods($AA____AAAA_,$AA____AAAAA)
{
        $__xend_args=array($AA____AAAA_,$AA____AAAAA)+func_get_args();
        $AA____AAAA_=$__xend_args[0];
        $AA____AAAAA=$__xend_args[1];
        $OcxBuEt129=array();
        $OcxBuEt129[]=2;
        $OcxBuEt129[]=12;
        $OcxBuEt129[]=2;
        $OcxBuEt129[]=6;
        $OcxBuEt129[]=13;
        unset($OcxtII5);
        $OcxtII5=$AA____AAAAA['goods'];
        $A_AAAAAAA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$AA____AAAAA['address_id'];
        $A_AAAAAAA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$AA____AAAAA['delivery_method'];
        $A_AAAAAAAA_=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_AAAAAAAAA=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAAAAA__ as $AA_________=>$AA________A){$OcxEc1[$AA_________]=$AA________A;};
        $Ocx1i=0;
        L35831:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_________[$Ocx1i];
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA_________];
            $AA________A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AA________A['total']);
            $AA_______A_=$OcxtII5;
            $OcxI5=$AA_______A_>0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['user_id']=$AA____AAAA_;
                $OcxzAvPI5['goods_id']=$AA________A['goods_id'];
                $OcxzAvPI5['uniacid']=UNIACID;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->find();
                $AA_______AA=$OcxtII5;
                $OcxI8=(bool)empty($AA_______AA);
                $OcxI9=!$OcxI8;
                if ($OcxI9) {
                    $OcxI5=!empty($AA_______AA);
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$AA_______AA['stock']<$AA_______A_;
                        $OcxI7=(bool)$OcxI6;
                    }
                    $OcxI8=(bool)$OcxI7;
                }
                if ($OcxI8) {
                    return __json(0,'云仓商品库存不足');
                }
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$AA________A['goods_id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_goods")->where($OcxzAvPI5)->find();
                $AA______A__=$OcxtII5;
                $OcxI5=!empty($AA______A__);
                if(!($OcxI5))goto L38788;
                unset($OcxtII5);
                $OcxtII5=$AA_______A_;
                $AA______A__['total']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA______A__;
                $A_AAAAAAAAA[]=$OcxtII5;
            }
            L38788:
            $Ocx1i=$Ocx1i+1;
            goto L35831;
        }
        $OcxU=empty($A_AAAAAAAAA);
        if ($OcxU) {
            return __json(0,'云仓商品信息错误');
        }
        unset($OcxtII5);
        $OcxtII5=User::getUser($AA____AAAA_);
        $AA______A_A=$OcxtII5;
        $OcxU=empty($AA______A_A);
        if ($OcxU) {
            return __json(0,'用户信息错误');
        }
        unset($OcxtII5);
        $OcxtII5=0;
        $AA______AA_=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA______AAA=$OcxtII5;
        $OcxOiRy261=2205;
        if (isset($GLOBALS["Ox6070"])) {
            $OcxOiRy261=$OcxBuEt129[0]*$OcxBuEt129[0];
            goto L39969;
        }
        $OcxOiRy261=$OcxBuEt129[0]*$OcxBuEt129[2];
        $OcxOiRy261=918+$OcxOiRy261;
        L39969:
        $OcxI5=6*8;
        $OcxI6=$OcxI5+874;
        $OcxI7=$OcxOiRy261==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[364]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[364]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[364]=$OcxtII5;
            goto L40676;
        }
        $OcxI5=9*2;
        $OcxI6=$OcxI5-14;
        $OcxI7=$OcxOiRy261==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[364]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[364]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[364]=$OcxtII5;
        }
        L40676:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=364;
        $GLOBALS["Ox9250"]="OcxTexae";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        unset($OcxtII5);
        $OcxtII5=0;
        $AA_____A___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $AA_____A__A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAAAAAAA as $AA_________=>&$AA________A){$OcxEc1[$AA_________]=&$AA________A;};
        $OcxU=is_array($A_AAAAAAAAA);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=&$OcxEc1;
            $A_AAAAAAAAA=&$OcxtII5;
        }
        $Ocx1i=0;
        L41456:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_________[$Ocx1i];
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=&$OcxEc1[$AA_________];
            $AA________A=&$OcxtII5;
            $OcxvPI5=-1*$AA________A['total'];
            unset($OcxtII6);
            $OcxtII6=self::setStock($AA____AAAA_,$AA________A['id'],$OcxvPI5,1,4,"提货");
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA_____A_A_=$OcxtII5;
            $OcxU=empty($AA_____A_A_);
            if ($OcxU) {
                $OcxI5=new \Exception("云仓商品库存不足");
                $OcxTexae=$OcxI5;
                goto L58858;
            }
            unset($OcxtII5);
            $OcxtII5=$AA_____A_A_;
            $AA________A['record_id']=$OcxtII5;
            $OcxI5=$AA________A['hexiao_store_type']==1;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['goods_id']=$AA________A['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_store_goods")->where($OcxzAvPI5)->find();
                $AA_____A_AA=$OcxtII5;
                if (empty($AA_____A_AA)) {
                    $OcxvPI5="商品核销门店错误【" . $AA________A['title'];
                    $OcxvPI6=$OcxvPI5 . "】";
                    $OcxI7=new \Exception($OcxvPI6);
                    $OcxTexae=$OcxI7;
                    goto L58858;
                }
                unset($OcxtII5);
                $OcxtII5=$AA_____A_AA['store_id'];
                $AA_____A___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=1;
                $AA_____A__A=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L41456;
        }
        unset($AA________A);
        unset($OcxtII5);
        $OcxtII5=\app\common\model\bbfxshop\Order::calculateMoney($A_AAAAAAAAA,$AA______A_A,0,$A_AAAAAAAA_,$A_AAAAAAA_A);
        $AA_____AA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($AA_____AA__['total_price']);
        $AA_____AA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($AA_____AA__['express_fee']);
        $AA_____AAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($AA_____AA__['original_price']);
        $AA_____AAAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($AA_____AA__['discount_price']);
        $AA____A____=$OcxtII5;
        $OcxOiRy200=2202;
        $OcxI5=$AA_____AA_A<=0;
        if ($OcxI5) {
            $OcxOiRy200=$OcxBuEt129[0]*$OcxBuEt129[4];
        }
        $OcxI5=19*18;
        $OcxI6=$OcxI5-316;
        $OcxI7=$OcxOiRy200==$OcxI6;
        unset($OcxtII5);
        $OcxtII5=$A_AAAAAAAAA[0]['type'];
        $AA____A___A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $AA____A__A_=$OcxtII5;
        $OcxOiRy205=2211;
        $OcxI5=$AA____A___A==2;
        if ($OcxI5) {
            $OcxOiRy205=$OcxBuEt129[0]*$OcxBuEt129[2];
            goto L45813;
        }
        $OcxI5=$AA____A___A==4;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAAAAAAAA[0]['is_hexiao']==1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            $OcxOiRy205=$OcxBuEt129[0]*$OcxBuEt129[1];
        }
        L45813:
        $OcxI5=2*9;
        $OcxI6=$OcxI5+6;
        $OcxI7=$OcxOiRy205==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=2;
            $A_AAAAAAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $AA____A__A_=$OcxtII5;
            goto L46441;
        }
        $OcxI5=11*17;
        $OcxI6=$OcxI5-183;
        $OcxI7=$OcxOiRy205==$OcxI6;
        if ($OcxI7) {
            if ($A_AAAAAAAA_==2) {
                unset($OcxtII5);
                $OcxtII5=1;
                $AA____A__A_=$OcxtII5;
                goto L46441;
            }
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AAAAAAAA_=$OcxtII5;
        }
        L46441:
        unset($OcxtII5);
        $OcxtII5=0;
        $AA_____AAA_=$OcxtII5;
        $OcxI5=$A_AAAAAAAA_==1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Shippingfee::calculateShippingFee($A_AAAAAAAAA,$A_AAAAAAA_A,0);
            $AA_____AAA_=$OcxtII5;
            $OcxI5=$AA______AA_+$AA_____AAA_;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $AA______AA_=$OcxtII6;
        }
        $OcxI5=$AA_____AAAA+$AA_____AAA_;
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $AA____A__AA=$OcxtII6;
        $OcxI5=date('YmdHis') . random(8,true);
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $AA____A_A__=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5="";
        $AA____A_A_A=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5["order_no"]=$AA____A_A__;
        $OcxzAI5["store_id"]=$AA_____A___;
        $OcxzAI5["user_id"]=$AA______A_A['id'];
        $OcxzAI5["order_type"]=$AA____A___A;
        $OcxzAI5["order_source"]=2;
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["price"]=$AA______AA_;
        $OcxzAI5["total_price"]=$AA____A__AA;
        $OcxzAI5["discount_price"]=$AA____A____;
        $OcxzAI5["original_price"]=$AA_____AAAA;
        $OcxzAI5["goods_info"]=iserializer($A_AAAAAAAAA);
        $OcxzAI5['remarks']=$AA____A_A_A;
        $OcxzAI5["is_hexiao"]=$AA____A__A_;
        $OcxzAI5["delivery_method"]=$A_AAAAAAAA_;
        $OcxzAI5['platform']=$AA______A_A['platform'];
        $OcxzAI5['is_cloud_warehouse']=0;
        $OcxzAI5['deliverytime']=time();
        $OcxzAI5['pay_time']=time();
        $OcxzAI5['is_pay']=1;
        $OcxzAI5['status']=1;
        $OcxzAI5['paytype']=2;
        $OcxzAI5["createtime"]=time();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA______AAA=$OcxtII5;
        $OcxI5=$AA______AA_>0;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=0;
            $AA______AAA['deliverytime']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $AA______AAA['pay_time']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $AA______AAA['is_pay']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $AA______AAA['paytype']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $AA______AAA['status']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=$AA_____AA__['price_data'];
        $AA____A_AA_=$OcxtII5;
        $OcxOiRy223=2212;
        $OcxI5=$AA____A___A==2;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAAAAAAA_==1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            $OcxOiRy223=$OcxBuEt129[3]*$OcxBuEt129[2];
            goto L49943;
        }
        $OcxI5=$AA____A___A==2;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_AAAAAAAA_==2;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxIB=(bool)$OcxI7;
        if (!$OcxIB) {
            $OcxI8=$AA____A___A==4;
            $OcxIA=(bool)$OcxI8;
            if ($OcxIA) {
                $OcxI9=$AA____A__A_==1;
                $OcxIA=(bool)$OcxI9;
            }
            $OcxIB=(bool)$OcxIA;
        }
        if ($OcxIB) {
            $OcxOiRy223=$OcxBuEt129[2]*$OcxBuEt129[3];
            $OcxOiRy223=$OcxOiRy223+556;
        }
        L49943:
        $OcxI5=20*8;
        $OcxI6=$OcxI5-148;
        $OcxI7=$OcxOiRy223==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AAAAAAA_A;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user_address")->where($OcxzAvPI5)->find();
            $AA____A_AAA=$OcxtII5;
            if (empty($AA____A_AAA)) {
                $OcxI5=new \Exception("请选择收货地址");
                $OcxTexae=$OcxI5;
                goto L58858;
            }
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['consignee'];
            $AA______AAA['delivery_username']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['phone'];
            $AA______AAA['delivery_mobile']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['province_name'];
            $AA______AAA['delivery_province']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['city_name'];
            $AA______AAA['delivery_city']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['area_name'];
            $AA______AAA['delivery_area']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['street_name'];
            $AA______AAA['delivery_street']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A_AAA['address'];
            $AA______AAA['delivery_address']=$OcxtII5;
            goto L53134;
        }
        $OcxI5=20*18;
        $OcxI6=$OcxI5+208;
        $OcxI7=$OcxOiRy223==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$AA____AAAAA['hexiao_realname'];
            $AA______AAA['hexiao_realname']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____AAAAA['hexiao_mobile'];
            $AA______AAA['hexiao_mobile']=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA______A_A['id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['hexiao_realname']=$AA______AAA['hexiao_realname'];
            $OcxzAvPI6['hexiao_mobile']=$AA______AAA['hexiao_mobile'];
            Db::name("bbfx_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
            unset($OcxtII5);
            $OcxtII5=max(1,$A_AAAAAAAAA[0]['hexiao_num']);
            $AA______AAA['hexiao_total']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=max(1,$A_AAAAAAAAA[0]['hexiao_num']);
            $AA______AAA['hexiao_num']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=random(9,true);
            $AA______AAA['hexiao_code']=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA_____A___;
            $OcxzAvPI5['type']=0;
            $OcxzAvPI5['mid']=0;
            $OcxzAvPI5['uniacid']=UNIACID;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_store")->where($OcxzAvPI5)->field("id,name,logo,realname,mobile,province,city,area,address,lat,lng")->find();
            $AA____AA___=$OcxtII5;
            $OcxI6=(bool)empty($AA____AA___);
            if ($OcxI6) {
                $OcxI5=$AA_____A__A==1;
                $OcxI6=(bool)$OcxI5;
            }
            if ($OcxI6) {
                $OcxI5=new \Exception("商品指定的核销门店信息错误");
                $OcxTexae=$OcxI5;
                goto L58858;
            }
            $OcxI5=!empty($AA____AA___);
            if(!($OcxI5))goto L53134;
            unset($OcxtII5);
            $OcxtII5=iserializer($AA____AA___);
            $AA______AAA['hexiao_store']=$OcxtII5;
        }
        L53134:
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->insertGetId($AA______AAA);
        $AA____AA__A=$OcxtII5;
        $OcxU=empty($AA____AA__A);
        if ($OcxU) {
            $OcxI5=new \Exception("创建订单失败");
            $OcxTexae=$OcxI5;
            goto L58858;
        }
        unset($OcxtII5);
        $OcxtII5=$AA____AA__A;
        $AA______AAA['id']=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAAAAAAA as $AA_________=>$AA______A__){$OcxEc1[$AA_________]=$AA______A__;};
        $Ocx1i=0;
        L53844:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_________[$Ocx1i];
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA_________];
            $AA______A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=max(1,intval($AA______A__['total']));
            $AA_______A_=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=UNIACID;
            $OcxzAI5["order_id"]=$AA____AA__A;
            $OcxzAI5["user_id"]=$AA______A_A['id'];
            $OcxzAI5["total"]=$AA_______A_;
            $OcxzAI5["price"]=$AA____A_AA_[$AA_________]['price'];
            $OcxzAI5["total_price"]=$AA____A_AA_[$AA_________]['total_price'];
            $OcxzAI5["discount_price"]=$AA____A_AA_[$AA_________]['discount_price'];
            $OcxzAI5["goods_id"]=$AA______A__['id'];
            $OcxzAI5["goods_info"]=iserializer($AA______A__);
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA____AA_A_=$OcxtII5;
            $OcxI5=!empty($AA______A__['sku']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AA______A__['sku_id'];
                $AA____AA_A_['sku_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA______A__['sku_name'];
                $AA____AA_A_['sku_name']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=iserializer($AA______A__['sku']);
                $AA____AA_A_['sku']=$OcxtII5;
            }
            $OcxI5=$AA____A_AA_[$AA_________]['type']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=1;
                $AA____AA_A_['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA____A_AA_[$AA_________]['seckill_activity_id'];
                $AA____AA_A_['seckill_activity_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA____A_AA_[$AA_________]['seckill_goods_id'];
                $AA____AA_A_['seckill_goods_id']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->insert($AA____AA_A_);
            $AA____AA_AA=$OcxtII5;
            $OcxU=empty($AA____AA_AA);
            if ($OcxU) {
                $OcxI5=new \Exception("创建订单失败");
                $OcxTexae=$OcxI5;
                goto L58858;
            }
            $Ocx1i=$Ocx1i+1;
            goto L53844;
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAAAAAAA as $AA_________=>$AA________A){$OcxEc1[$AA_________]=$AA________A;};
        $Ocx1i=0;
        L57761:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_________[$Ocx1i];
            $AA_________=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA_________];
            $AA________A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['item_id']=$AA____AA__A;
            $OcxzAvPI5['info']=iserializer($AA______AAA);
            Db::name("bbfx_cloud_warehouse_stock_record")->where("id",$AA________A['record_id'])->update($OcxzAvPI5);
            $Ocx1i=$Ocx1i+1;
            goto L57761;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['order_id']=$AA____AA__A;
        $OcxzAvPI5['order_no']=$AA____A_A__;
        $OcxzAvPI5['is_pay']=$AA______AAA['is_pay'];
        unset($OcxtII5);
        $OcxtII5=__json(1,"提交提货成功",$OcxzAvPI5);
        $AA_____AA__=$OcxtII5;
        Db::commit();
        goto L59594;
        L58858:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[364];
        $GLOBALS["Ox9250"]=$Ox9591[364];
        $GLOBALS["Ox9658"]=$Ox3350[364];
        $OcxI5=$OcxTexae instanceof \Exception;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$OcxTexae;
            $AA____AAA__=$OcxtII5;
            unset($OcxTexae);
            Db::rollback();
            unset($OcxtII5);
            $OcxtII5=$AA____AAA__->getMessage();
            $AA____AAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=__json(0,$AA____AAA_A);
            $AA_____AA__=$OcxtII5;
        }
        L59594:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[364];
        $GLOBALS["Ox9250"]=$Ox9591[364];
        $GLOBALS["Ox9658"]=$Ox3350[364];
        $OcxU=isset($OcxRtxaex);
        if ($OcxU) {
            return $OcxRtxae;
        }
        $OcxU=isset($OcxTrxae);
        if ($OcxU) {
            throw $OcxTrxae;
        }
        $OcxU=isset($OcxTexae);
        if ($OcxU) {
            $OcxTexaex=1;
            throw $OcxTexae;
        }
        $OcxI5=$AA_____AA__['code']==1;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$AA______AAA['is_pay']==1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA______AAA['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI5)->find();
            $AA______AAA=$OcxtII5;
            \app\common\model\bbfxshop\Order::execute($AA______AAA);
        }
        return $AA_____AA__;
}public static function setStock($AA___A_A_AA,$AA___A_AA__,$AA___A_AA_A,$AA___A_AAA_,$AA___A_AAAA,$AA___AA____,$AA___AA___A=[],$AA___AA__A_=0)
{
        $__xend_args=array($AA___A_A_AA,$AA___A_AA__,$AA___A_AA_A,$AA___A_AAA_,$AA___A_AAAA,$AA___AA____,$AA___AA___A,$AA___AA__A_)+func_get_args();
        $AA___A_A_AA=$__xend_args[0];
        $AA___A_AA__=$__xend_args[1];
        $AA___A_AA_A=$__xend_args[2];
        $AA___A_AAA_=$__xend_args[3];
        $AA___A_AAAA=$__xend_args[4];
        $AA___AA____=$__xend_args[5];
        $AA___AA___A=$__xend_args[6];
        $AA___AA__A_=$__xend_args[7];
        $OcxBuEt130=array();
        $OcxBuEt130[]=16;
        $OcxBuEt130[]=10;
        $OcxBuEt130[]=20;
        $OcxBuEt130[]=14;
        $OcxBuEt130[]=3;
        $OcxzAvPI5=array();
        $OcxzAvPI5['user_id']=$AA___A_A_AA;
        $OcxzAvPI5['goods_id']=$AA___A_AA__;
        $OcxzAvPI5['uniacid']=UNIACID;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->find();
        $AA___A_____=$OcxtII5;
        $OcxOiRy268=8018;
        $OcxU=empty($AA___A_____);
        if ($OcxU) {
            $OcxOiRy268=$OcxBuEt130[0]*$OcxBuEt130[3];
            goto L61873;
        }
        $OcxOiRy268=$OcxBuEt130[0]*$OcxBuEt130[3];
        $OcxOiRy268=$OcxOiRy268+285;
        L61873:
        $OcxI5=5*19;
        $OcxI6=$OcxI5+129;
        $OcxI7=$OcxOiRy268==$OcxI6;
        if ($OcxI7) {
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=UNIACID;
            $OcxzAI5["user_id"]=$AA___A_A_AA;
            $OcxzAI5["goods_id"]=$AA___A_AA__;
            $OcxzAI5["stock"]=0;
            $OcxzAI5["jinhuo_stock"]=0;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA___A____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->insertGetId($AA___A____A);
            $AA___A___A_=$OcxtII5;
            if (empty($AA___A___A_)) {
                return false;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where("id",$AA___A___A_)->find();
            $AA___A_____=$OcxtII5;
            goto L62871;
        }
        $OcxI5=10*18;
        $OcxI6=$OcxI5+329;
        $OcxI7=$OcxOiRy268==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$AA___A_____['id'];
            $AA___A___A_=$OcxtII5;
        }
        L62871:
        unset($OcxtII5);
        $OcxtII5=intval($AA___A_AA_A);
        $AA___A_AA_A=$OcxtII5;
        $OcxI5=$AA___A_AA_A==0;
        if ($OcxI5) {
            return false;
        }
        $OcxI5=intval($AA___AA__A_)<=0;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=time();
            $AA___AA__A_=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=true;
        $AA___A___AA=$OcxtII5;
        $OcxOiRy296=8018;
        if (isset($GLOBALS["Ox6070"])) {
            $OcxOiRy296=$OcxBuEt130[4]*$OcxBuEt130[4];
            goto L63909;
        }
        $OcxOiRy296=$OcxBuEt130[4]*$OcxBuEt130[4];
        $OcxOiRy296=$OcxOiRy296+1450;
        L63909:
        $OcxI5=17*14;
        $OcxI6=$OcxI5+1221;
        $OcxI7=$OcxOiRy296==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[578]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[578]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[578]=$OcxtII5;
            goto L64619;
        }
        $OcxI5=7*4;
        $OcxI6=$OcxI5-19;
        $OcxI7=$OcxOiRy296==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[578]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[578]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[578]=$OcxtII5;
        }
        L64619:
        $Ox5140=1;
        $GLOBALS["Ox6070"]=578;
        $GLOBALS["Ox9250"]="OcxTexgi";
        $GLOBALS["Ox9658"]="0xT_____1";
        Db::startTrans();
        $OcxOiRy286=8006;
        $OcxI5=$AA___A_AAA_==1;
        if ($OcxI5) {
            $OcxOiRy286=$OcxBuEt130[3]*$OcxBuEt130[0];
            goto L65083;
        }
        $OcxI5=$AA___A_AAA_==2;
        if ($OcxI5) {
            $OcxOiRy286=$OcxBuEt130[4]*$OcxBuEt130[4];
            goto L65083;
        }
        $OcxOiRy286=$OcxBuEt130[0]*$OcxBuEt130[1];
        L65083:
        $OcxI5=1*15;
        $OcxI6=$OcxI5+145;
        $OcxI7=$OcxOiRy286==$OcxI6;
        if ($OcxI7) {
            $OcxI5=new \Exception("类型错误");
            $OcxTexgi=$OcxI5;
            goto L69607;
        }
        $OcxI5=12*9;
        $OcxI6=$OcxI5+116;
        $OcxI7=$OcxOiRy286==$OcxI6;
        if ($OcxI7) {
            $OcxI5=$AA___A_AA_A>0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$AA___A___A_;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->setInc("stock",$AA___A_AA_A);
                $AA___A__A__=$OcxtII5;
                goto L66234;
            }
            unset($OcxtII5);
            $OcxtII5=abs($AA___A_AA_A);
            $AA___A__A_A=$OcxtII5;
            $OcxI5=$AA___A_____['stock']<$AA___A__A_A;
            if ($OcxI5) {
                $OcxI5=new \Exception("库存不足");
                $OcxTexgi=$OcxI5;
                goto L69607;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA___A___A_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->setDec("stock",$AA___A__A_A);
            $AA___A__A__=$OcxtII5;
            L66234:
            if (empty($AA___A__A__)) {
                $OcxI5=new \Exception("库存不足");
                $OcxTexgi=$OcxI5;
                goto L69607;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['user_id']=$AA___A_A_AA;
            $OcxzAvPI5['goods_id']=$AA___A_AA__;
            $OcxzAvPI5['uniacid']=UNIACID;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->find();
            $AA___A__AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA___A_____['stock'];
            $AA___A__AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA___A__AA_['stock'];
            $AA___A_A___=$OcxtII5;
            goto L68530;
        }
        $OcxI5=3*13;
        $OcxI6=$OcxI5-30;
        $OcxI7=$OcxOiRy286==$OcxI6;
        if ($OcxI7) {
            $OcxI5=$AA___A_AA_A>0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$AA___A___A_;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->setInc("jinhuo_stock",$AA___A_AA_A);
                $AA___A__A__=$OcxtII5;
                goto L67860;
            }
            unset($OcxtII5);
            $OcxtII5=abs($AA___A_AA_A);
            $AA___A__A_A=$OcxtII5;
            $OcxI5=$AA___A_____['jinhuo_stock']<$AA___A__A_A;
            if ($OcxI5) {
                $OcxI5=new \Exception("库存不足");
                $OcxTexgi=$OcxI5;
                goto L69607;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA___A___A_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->setDec("jinhuo_stock",$AA___A__A_A);
            $AA___A__A__=$OcxtII5;
            L67860:
            if (empty($AA___A__A__)) {
                $OcxI5=new \Exception("库存不足");
                $OcxTexgi=$OcxI5;
                goto L69607;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['user_id']=$AA___A_A_AA;
            $OcxzAvPI5['goods_id']=$AA___A_AA__;
            $OcxzAvPI5['uniacid']=UNIACID;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_cloud_warehouse_goods")->where($OcxzAvPI5)->find();
            $AA___A__AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA___A_____['jinhuo_stock'];
            $AA___A__AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA___A__AA_['jinhuo_stock'];
            $AA___A_A___=$OcxtII5;
        }
        L68530:
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["user_id"]=$AA___A_A_AA;
        $OcxzAI5["goods_id"]=$AA___A_AA__;
        $OcxzAI5["stock"]=$AA___A_AA_A;
        $OcxzAI5["befores"]=$AA___A__AAA;
        $OcxzAI5["afters"]=$AA___A_A___;
        $OcxzAI5["title"]=$AA___AA____;
        $OcxzAI5["info"]=iserializer($AA___AA___A);
        $OcxzAI5["type"]=$AA___A_AAA_;
        $OcxzAI5["item_type"]=$AA___A_AAAA;
        $OcxzAI5["createtime"]=$AA___AA__A_;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA___A____A=$OcxtII5;
        $OcxI5=!empty($AA___AA___A['id']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$AA___AA___A['id'];
            $AA___A____A['item_id']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_cloud_warehouse_stock_record")->insertGetId($AA___A____A);
        $AA___A_A__A=$OcxtII5;
        Db::commit();
        goto L70232;
        L69607:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[578];
        $GLOBALS["Ox9250"]=$Ox9591[578];
        $GLOBALS["Ox9658"]=$Ox3350[578];
        $OcxI5=$OcxTexgi instanceof \Exception;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$OcxTexgi;
            $AA___A_A_A_=$OcxtII5;
            unset($OcxTexgi);
            unset($OcxtII5);
            $OcxtII5=false;
            $AA___A___AA=$OcxtII5;
            Db::rollback();
        }
        L70232:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[578];
        $GLOBALS["Ox9250"]=$Ox9591[578];
        $GLOBALS["Ox9658"]=$Ox3350[578];
        $OcxU=isset($OcxRtxgix);
        if ($OcxU) {
            return $OcxRtxgi;
        }
        $OcxU=isset($OcxTrxgi);
        if ($OcxU) {
            throw $OcxTrxgi;
        }
        $OcxU=isset($OcxTexgi);
        if ($OcxU) {
            $OcxTexgix=1;
            throw $OcxTexgi;
        }
        $OcxU=empty($AA___A___AA);
        if ($OcxU) {
            return false;
        }
        return $AA___A_A__A;
}
}
