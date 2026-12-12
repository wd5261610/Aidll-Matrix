<?php
// decompiled from Txabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Txabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($F9rtIF2);
        $F9rtIF2=$_W['base'];
        $AAA_A_AA=$F9rtIF2;
        if (empty($AAA_A_AA)) {
            unset($F9rtIF2);
            $F9rtIF2=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA_A_AA=$F9rtIF2;
        }
        if (!in_array('txabonus',(array)$AAA_A_AA['pay_plugin'])) {
            $F9rzAF2=array();
            return $F9rzAF2;
        }
        return ($AAA_A_AA['txabonus'] ?? null);
}public static function setAbonusPermission($AAAA_AA_)
{
        $__xend_args=array($AAAA_AA_)+func_get_args();
        $AAAA_AA_=$__xend_args[0];
        $F9rGiWq=isset($GLOBALS["Ox6070"]);
        if ($F9rGiWq) {
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox6070"];
            $Ox4215[9]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9250"];
            $Ox9591[9]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9658"];
            $Ox3350[9]=$F9rtIF2;
        } else {
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox4215[9]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox9591[9]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox3350[9]=$F9rtIF2;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=9;
        $GLOBALS["Ox9250"]="F9rTex9";
        $GLOBALS["Ox9658"]="0xT_____0";
        unset($F9rtIF2);
        $F9rtIF2=self::getSet();
        $AAA_AA__=$F9rtIF2;
        $F9rF2=$AAA_AA__['status']!=1;
        if ($F9rF2) {
            $F9rF2=new \Exception("未开启功能");
            $F9rTex9=$F9rF2;
            goto L9541;
        }
        $F9rF2=(bool)empty($AAA_AA__['buy_goods']);
        if (!$F9rF2) {
            $F9rF2=(bool)empty($AAA_AA__['zt_buy_goods']);
        }
        if ($F9rF2) {
            $F9rF2=new \Exception("未设置条件商品");
            $F9rTex9=$F9rF2;
            goto L9541;
        }
        $F9rzAvPvPvPF2=array();
        $F9rzAvPvPvPF2[]=1;
        $F9rzAvPvPvPF2[]=2;
        $F9rzAvPvPvPF2[]=3;
        $F9rzAvPvPF3=array();
        $F9rzAvPvPF3[]='in';
        $F9rzAvPvPF3[]=$F9rzAvPvPvPF2;
        $F9rzAvPvPvPF4=array();
        $F9rzAvPvPvPF4[]=-1;
        $F9rzAvPvPvPF4[]=0;
        $F9rzAvPvPvPF4[]=2;
        $F9rzAvPvPF5=array();
        $F9rzAvPvPF5[]='in';
        $F9rzAvPvPF5[]=$F9rzAvPvPvPF4;
        $F9rzAvPF6=array();
        $F9rzAvPF6["uniacid"]=UNIACID;
        $F9rzAvPF6["id"]=$AAAA_AA_;
        $F9rzAvPF6['status']=$F9rzAvPvPF3;
        $F9rzAvPF6['refund_status']=$F9rzAvPvPF5;
        unset($F9rtIF2);
        $F9rtIF2=Db::name("bbfx_order")->where($F9rzAvPF6)->find();
        $AAA_AA_A=$F9rtIF2;
        $F9rU=empty($AAA_AA_A);
        if ($F9rU) {
            $F9rF2=new \Exception("订单不存在");
            $F9rTex9=$F9rF2;
            goto L9541;
        }
        $F9rF2=!empty($AAA_AA__['buy_goods']);
        if ($F9rF2) {
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]='in';
            $F9rzAvPvPF2[]=$AAA_AA__['buy_goods'];
            $F9rzAvPF3=array();
            $F9rzAvPF3["uniacid"]=UNIACID;
            $F9rzAvPF3["order_id"]=$AAA_AA_A['id'];
            $F9rzAvPF3['goods_id']=$F9rzAvPvPF2;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order_goods")->where($F9rzAvPF3)->select();
            $AAA_AAA_=$F9rtIF2;
            $F9rF2=!empty($AAA_AAA_);
            if(!($F9rF2))goto L5716;
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            $F9rzAvPF2['user_id']=$AAA_AA_A['user_id'];
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->find();
            $AAA_AAAA=$F9rtIF2;
            $F9rF2=!empty($AAA_AAAA);
            if ($F9rF2) {
                $F9rzAvPF2=array();
                $F9rzAvPF2['id']=$AAA_AAAA['id'];
                $F9rzAvPF3=array();
                $F9rzAvPF3['updatetime']=time();
                Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->update($F9rzAvPF3);
                goto L5716;
            }
            $F9rzAF2=array();
            $F9rzAF2["uniacid"]=UNIACID;
            $F9rzAF2["user_id"]=$AAA_AA_A['user_id'];
            $F9rzAF2["updatetime"]=time();
            $F9rzAF2["createtime"]=time();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $AAAA____=$F9rtIF2;
            Db::name("bbfx_txabonus_user")->insert($AAAA____);
        }
        L5716:
        $F9rF2=!empty($AAA_AA__['zt_buy_goods']);
        if ($F9rF2) {
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]='in';
            $F9rzAvPvPF2[]=$AAA_AA__['zt_buy_goods'];
            $F9rzAvPF3=array();
            $F9rzAvPF3["uniacid"]=UNIACID;
            $F9rzAvPF3["order_id"]=$AAA_AA_A['id'];
            $F9rzAvPF3['goods_id']=$F9rzAvPvPF2;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order_goods")->where($F9rzAvPF3)->select();
            $AAA_AAA_=$F9rtIF2;
            $F9rF2=!empty($AAA_AAA_);
            if(!($F9rF2))goto L7639;
            unset($F9rtIF2);
            $F9rtIF2=User::getInfo($AAA_AA_A['user_id']);
            $AAA_AAAA=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=User::getInfo($AAA_AA_A['sup_uid']);
            $AAAA___A=$F9rtIF2;
            $F9rF2=!empty($AAAA___A);
            if(!($F9rF2))goto L7639;
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            $F9rzAvPF2['user_id']=$AAAA___A['id'];
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->find();
            $AAA_AAAA=$F9rtIF2;
            $F9rF2=!empty($AAA_AAAA);
            if ($F9rF2) {
                $F9rzAvPF2=array();
                $F9rzAvPF2['id']=$AAA_AAAA['id'];
                $F9rzAvPF3=array();
                $F9rzAvPF3['updatetime']=time();
                Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->update($F9rzAvPF3);
                goto L7639;
            }
            $F9rzAF2=array();
            $F9rzAF2["uniacid"]=UNIACID;
            $F9rzAF2["user_id"]=$AAAA___A['id'];
            $F9rzAF2["updatetime"]=time();
            $F9rzAF2["createtime"]=time();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $AAAA____=$F9rtIF2;
            Db::name("bbfx_txabonus_user")->insert($AAAA____);
        }
        L7639:
        unset($F9rtIF2);
        $F9rtIF2=round($AAA_AA__['consume_money'],2);
        $AAAA__A_=$F9rtIF2;
        $F9rF2=$AAAA__A_>0;
        if ($F9rF2) {
            $F9rzAvPvPvPF2=array();
            $F9rzAvPvPvPF2[]=-1;
            $F9rzAvPvPvPF2[]=2;
            $F9rzAvPvPF3=array();
            $F9rzAvPvPF3[]='in';
            $F9rzAvPvPF3[]=$F9rzAvPvPvPF2;
            $F9rzAvPF4=array();
            $F9rzAvPF4['uniacid']=UNIACID;
            $F9rzAvPF4['user_id']=$AAA_AA_A['user_id'];
            $F9rzAvPF4['is_pay']=1;
            $F9rzAvPF4['refund_status']=$F9rzAvPvPF3;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order")->where($F9rzAvPF4)->sum('price');
            $AAAA__AA=$F9rtIF2;
            $F9rF2=$AAAA__AA>=$AAAA__A_;
            if(!($F9rF2))goto L9442;
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            $F9rzAvPF2['user_id']=$AAA_AA_A['user_id'];
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->find();
            $AAA_AAAA=$F9rtIF2;
            $F9rF2=!empty($AAA_AAAA);
            if ($F9rF2) {
                $F9rzAvPF2=array();
                $F9rzAvPF2['id']=$AAA_AAAA['id'];
                $F9rzAvPF3=array();
                $F9rzAvPF3['updatetime']=time();
                Db::name("bbfx_txabonus_user")->where($F9rzAvPF2)->update($F9rzAvPF3);
                goto L9442;
            }
            $F9rzAF2=array();
            $F9rzAF2["uniacid"]=UNIACID;
            $F9rzAF2["user_id"]=$AAA_AA_A['user_id'];
            $F9rzAF2["updatetime"]=time();
            $F9rzAF2["createtime"]=time();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $AAAA____=$F9rtIF2;
            Db::name("bbfx_txabonus_user")->insert($AAAA____);
        }
        L9442:
        unset($F9rtIF2);
        $F9rtIF2=__json(1,"操作成功");
        $AAAA_A__=$F9rtIF2;
        goto L10154;
        L9541:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $F9rF2=$F9rTex9 instanceof \Exception;
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=$F9rTex9;
            $AAAA_A_A=$F9rtIF2;
            unset($F9rTex9);
            unset($F9rtIF2);
            $F9rtIF2=__json(0,$AAAA_A_A->getMessage());
            $AAAA_A__=$F9rtIF2;
        }
        L10154:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $F9rU=isset($F9rRtx9x);
        if ($F9rU) {
            return $F9rRtx9;
        }
        $F9rU=isset($F9rTrx9);
        if ($F9rU) {
            throw $F9rTrx9;
        }
        $F9rU=isset($F9rTex9);
        if ($F9rU) {
            $F9rTex9x=1;
            throw $F9rTex9;
        }
        return $AAAA_A__;
}public static function releaseReward()
{
        $__xend_args=array()+func_get_args();
        $F9rBuEt30=array();
        $F9rBuEt30[]=8;
        $F9rBuEt30[]=16;
        $F9rBuEt30[]=8;
        $F9rBuEt30[]=5;
        $F9rBuEt30[]=6;
        $F9rGiWq=isset($GLOBALS["Ox6070"]);
        if ($F9rGiWq) {
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox6070"];
            $Ox4215[81]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9250"];
            $Ox9591[81]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9658"];
            $Ox3350[81]=$F9rtIF2;
        } else {
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox4215[81]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox9591[81]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox3350[81]=$F9rtIF2;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=81;
        $GLOBALS["Ox9250"]="F9rTex2b";
        $GLOBALS["Ox9658"]="0xT_____1";
        unset($F9rtIF2);
        $F9rtIF2=self::getSet();
        $AAAA_AAA=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=round($AAAA_AAA['team_subsidy'],2);
        $AAAAA___=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($AAAA_AAA['abonus_num']);
        $AAAAA__A=$F9rtIF2;
        $F9rF2=$AAAA_AAA['status']!=1;
        if ($F9rF2) {
            $F9rF2=new \Exception("未开启功能");
            $F9rTex2b=$F9rF2;
            goto L26331;
        }
        $F9rF2=$AAAAA___<=0;
        if ($F9rF2) {
            $F9rF2=new \Exception("团队补贴金额为0");
            $F9rTex2b=$F9rF2;
            goto L26331;
        }
        unset($F9rtIF2);
        $F9rtIF2=\fast\Date::unixtime('month',-1);
        $AAAAA_A_=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=\fast\Date::unixtime('month');
        $AAAAA_AA=$F9rtIF2;
        $F9rzAF2=array();
        unset($F9rtIF2);
        $F9rtIF2=$F9rzAF2;
        $AAAAAA__=$F9rtIF2;
        $F9rF2=!empty($AAAA_AAA['buy_goods']);
        if ($F9rF2) {
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]=-1;
            $F9rzAvPvPF2[]=2;
            $F9rzAvPF3=array();
            $F9rzAvPF3[]='in';
            $F9rzAvPF3[]=$F9rzAvPvPF2;
            $F9rzAvPF4=array();
            $F9rzAvPF4[]='in';
            $F9rzAvPF4[]=$AAAA_AAA['buy_goods'];
            $F9rzAF5=array();
            $F9rzAF5['o.uniacid']=UNIACID;
            $F9rzAF5['o.is_pay']=1;
            $F9rzAF5['o.refund_status']=$F9rzAvPF3;
            $F9rzAF5['og.goods_id']=$F9rzAvPF4;
            $F9rzAF5['u.status']=1;
            $F9rzAF5['u.is_distributor']=1;
            $F9rzAF5['u.distributor_status']=1;
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF5;
            $AAAAAA_A=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","o.id=og.order_id","LEFT")->join("bbfx_user u","u.id=o.user_id","LEFT")->where($AAAAAA_A)->group("o.user_id")->field("u.id as user_id,u.level")->select();
            $AAAAAA__=$F9rtIF2;
        }
        $F9rF2=!empty($AAAA_AAA['zt_buy_goods']);
        if ($F9rF2) {
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]=-1;
            $F9rzAvPvPF2[]=2;
            $F9rzAvPF3=array();
            $F9rzAvPF3[]='in';
            $F9rzAvPF3[]=$F9rzAvPvPF2;
            $F9rzAvPF4=array();
            $F9rzAvPF4[]='in';
            $F9rzAvPF4[]=$AAAA_AAA['zt_buy_goods'];
            $F9rzAF5=array();
            $F9rzAF5['o.uniacid']=UNIACID;
            $F9rzAF5['o.is_pay']=1;
            $F9rzAF5['o.refund_status']=$F9rzAvPF3;
            $F9rzAF5['og.goods_id']=$F9rzAvPF4;
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF5;
            $AAAAAA_A=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","o.id=og.order_id","LEFT")->join("bbfx_user u","u.id=o.user_id","LEFT")->where($AAAAAA_A)->group("o.user_id")->field("u.id as user_id,u.sup_uid,u.level")->select();
            $AAAAAAA_=$F9rtIF2;
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $AAAAAAAA=$F9rtIF2;
            unset($F9rEc1);
            $F9rEc1=array();
            foreach($AAAAAAA_ as $A________=>$A_______A){$F9rEc1[$A________]=$A_______A;};
            $F9r1i=0;
            L15699:
            $F9rF2=$F9r1i<count($F9rEc1);
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=array_keys($F9rEc1);
                $A________=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=$A________[$F9r1i];
                $A________=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=$F9rEc1[$A________];
                $A_______A=$F9rtIF2;
                if ($A_______A['sup_uid']>0) {
                    unset($F9rtIF2);
                    $F9rtIF2=$A_______A['sup_uid'];
                    $AAAAAAAA[]=$F9rtIF2;
                }
                $F9r1i=$F9r1i+1;
                goto L15699;
            }
            $F9rF2=!empty($AAAAAAAA);
            if(!($F9rF2))goto L17673;
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]='in';
            $F9rzAvPvPF2[]=$AAAAAAAA;
            $F9rzAvPF3=array();
            $F9rzAvPF3['uniacid']=UNIACID;
            $F9rzAvPF3['id']=$F9rzAvPvPF2;
            $F9rzAvPF3['status']=1;
            $F9rzAvPF3['is_distributor']=1;
            $F9rzAvPF3['distributor_status']=1;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_user")->where($F9rzAvPF3)->field("id as user_id,level")->select();
            $A______A_=$F9rtIF2;
            unset($F9rEc1);
            $F9rEc1=array();
            foreach($A______A_ as $A________=>$A_______A){$F9rEc1[$A________]=$A_______A;};
            $F9r1i=0;
            L17059:
            $F9rF2=$F9r1i<count($F9rEc1);
            if(!($F9rF2))goto L17673;
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $A________=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$A________[$F9r1i];
            $A________=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$A________];
            $A_______A=$F9rtIF2;
            $F9rzAF2=array();
            $F9rzAF2['user_id']=$A_______A['user_id'];
            $F9rzAF2['level']=$A_______A['level'];
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $AAAAAA__[]=$F9rtIF2;
            $F9r1i=$F9r1i+1;
            goto L17059;
        }
        L17673:
        unset($F9rtIF2);
        $F9rtIF2=intval($AAAA_AAA['consume_money']);
        $A______AA=$F9rtIF2;
        $F9rF2=$A______AA>0;
        if ($F9rF2) {
            $F9rzAvPvPF2=array();
            $F9rzAvPvPF2[]=-1;
            $F9rzAvPvPF2[]=2;
            $F9rzAvPF3=array();
            $F9rzAvPF3[]='in';
            $F9rzAvPF3[]=$F9rzAvPvPF2;
            $F9rzAF4=array();
            $F9rzAF4['o.uniacid']=UNIACID;
            $F9rzAF4['o.is_pay']=1;
            $F9rzAF4['o.refund_status']=$F9rzAvPF3;
            $F9rzAF4['u.status']=1;
            $F9rzAF4['u.is_distributor']=1;
            $F9rzAF4['u.distributor_status']=1;
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF4;
            $AAAAAA_A=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","o.id=og.order_id","LEFT")->join("bbfx_user u","u.id=o.user_id","LEFT")->where($AAAAAA_A)->group("o.user_id")->field("u.id as user_id,u.level,sum(og.price) as price")->select();
            $A_____A__=$F9rtIF2;
            unset($F9rEc1);
            $F9rEc1=array();
            foreach($A_____A__ as $A________=>$A_______A){$F9rEc1[$A________]=$A_______A;};
            $F9r1i=0;
            L18935:
            $F9rF2=$F9r1i<count($F9rEc1);
            if(!($F9rF2))goto L19739;
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $A________=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$A________[$F9r1i];
            $A________=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$A________];
            $A_______A=$F9rtIF2;
            $F9rF2=$A_______A['price']>=$A______AA;
            if ($F9rF2) {
                $F9rzAF2=array();
                $F9rzAF2['user_id']=$A_______A['user_id'];
                $F9rzAF2['level']=$A_______A['level'];
                unset($F9rtIF2);
                $F9rtIF2=$F9rzAF2;
                $AAAAAA__[]=$F9rtIF2;
            }
            $F9r1i=$F9r1i+1;
            goto L18935;
        }
        L19739:
        $F9rF2=(bool)empty($AAAA_AAA['buy_goods']);
        if ($F9rF2) {
            $F9rF2=(bool)empty($AAAA_AAA['zt_buy_goods']);
        }
        $F9rF4=(bool)$F9rF2;
        if ($F9rF4) {
            $F9rF3=$A______AA<=0;
            $F9rF4=(bool)$F9rF3;
        }
        if ($F9rF4) {
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            $F9rzAvPF2['status']=1;
            $F9rzAvPF2['is_distributor']=1;
            $F9rzAvPF2['distributor_status']=1;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_user")->where($F9rzAvPF2)->field("id as user_id,level")->select();
            $AAAAAA__=$F9rtIF2;
        }
        $F9rU=empty($AAAAAA__);
        if ($F9rU) {
            $F9rF2=new \Exception("没有满足条件的用户");
            $F9rTex2b=$F9rF2;
            goto L26331;
        }
        $F9rF2=$AAAAA__A>0;
        if ($F9rF2) {
            $F9rF2=count($AAAAAA__)>=$AAAAA__A;
            if ($F9rF2) {
                $F9rF2=$AAAAA___/$AAAAA__A;
                unset($F9rtIF3);
                $F9rtIF3=$F9rF2;
                unset($F9rtIF2);
                $F9rtIF2=$F9rtIF3;
                $A_____A_A=$F9rtIF2;
                goto L21943;
            }
            $F9rF2=$AAAAA___/count($AAAAAA__);
            unset($F9rtIF3);
            $F9rtIF3=$F9rF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rtIF3;
            $A_____A_A=$F9rtIF2;
        } else {
            $F9rF2=$AAAAA___/count($AAAAAA__);
            unset($F9rtIF3);
            $F9rtIF3=$F9rF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rtIF3;
            $A_____A_A=$F9rtIF2;
        }
        L21943:
        unset($F9rtIF2);
        $F9rtIF2=round($A_____A_A,2);
        $A_____A_A=$F9rtIF2;
        $F9rF2=$A_____A_A<=0;
        if ($F9rF2) {
            $F9rF2=new \Exception("每人均分奖励小于0.01，无法分红");
            $F9rTex2b=$F9rF2;
            goto L26331;
        }
        unset($F9rtIF2);
        $F9rtIF2=time();
        $A_____AA_=$F9rtIF2;
        unset($F9rEc1);
        $F9rEc1=array();
        foreach($AAAAAA__ as $A_____AAA=>$A____A___){$F9rEc1[$A_____AAA]=$A____A___;};
        $F9r1i=0;
        L22611:
        $F9rF2=$F9r1i<count($F9rEc1);
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $A_____AAA=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$A_____AAA[$F9r1i];
            $A_____AAA=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$A_____AAA];
            $A____A___=$F9rtIF2;
            $F9rzAF2=array();
            $F9rzAF2["uniacid"]=UNIACID;
            $F9rzAF2["user_id"]=$A____A___['user_id'];
            $F9rzAF2["order_id"]=0;
            $F9rzAF2["og_id"]=0;
            $F9rzAF2["goods_id"]=0;
            $F9rzAF2["xd_uid"]=0;
            $F9rzAF2["money"]=$A_____A_A;
            $F9rzAF2["type"]=37;
            $F9rzAF2["level"]=$A____A___['level'];
            $F9rzAF2["is_daozhang"]=1;
            $F9rzAF2["status"]=1;
            $F9rzAF2["dztime"]=$A_____AA_;
            $F9rzAF2["createtime"]=$A_____AA_;
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A____A__A=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=false;
            $A____A_A_=$F9rtIF2;
            $F9rU=empty($A____A_A_);
            if ($F9rU) {
                unset($F9rtIF2);
                $F9rtIF2=Db::name("bbfx_fenxiao_order")->insertGetId($A____A__A);
                $A____A_AA=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=$A____A__A;
                $A____AA__=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=$A____A_AA;
                $A____AA__['id']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=Fenxiao::getTypeText($A____AA__['type']);
                $A____AA_A=$F9rtIF2;
                if (empty($A____AA_A)) {
                    unset($F9rtIF2);
                    $F9rtIF2="提现分红奖";
                    $A____AA_A=$F9rtIF2;
                }
                unset($F9rtIF2);
                $F9rtIF2=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A____AA__['user_id'],$A____AA__['money'],$A____AA__['type'],$A____AA_A,$A____AA__,$A_____AA_);
                $A____AAA_=$F9rtIF2;
            }
            $F9rOiRy83=4102;
            $F9rF2=$AAAAA__A>0;
            $F9rF5=(bool)$F9rF2;
            if ($F9rF5) {
                $F9rF3=$A_____AAA+1;
                $F9rF4=$AAAAA__A==$F9rF3;
                $F9rF5=(bool)$F9rF4;
            }
            if ($F9rF5) {
                $F9rOiRy83=$F9rBuEt30[1]*$F9rBuEt30[0];
            }
            $F9rF2=2*4;
            $F9rF3=$F9rF2+120;
            $F9rF4=$F9rOiRy83==$F9rF3;
            if(!($F9rF4))goto L25993;
            goto L26039;
            L25993:
            $F9r1i=$F9r1i+1;
            goto L22611;
        }
        L26039:
        $F9rzAvPF2=array();
        $F9rzAvPF2['uniacid']=UNIACID;
        $F9rzAvPF3=array();
        $F9rzAvPF3['team_subsidy']=0;
        Db::name("bbfx_txabonus")->where($F9rzAvPF2)->update($F9rzAvPF3);
        unset($F9rtIF2);
        $F9rtIF2=__json(1,"操作成功");
        $A____AAA_=$F9rtIF2;
        goto L26954;
        L26331:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[81];
        $GLOBALS["Ox9250"]=$Ox9591[81];
        $GLOBALS["Ox9658"]=$Ox3350[81];
        $F9rF2=$F9rTex2b instanceof \Exception;
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=$F9rTex2b;
            $A____AAAA=$F9rtIF2;
            unset($F9rTex2b);
            unset($F9rtIF2);
            $F9rtIF2=__json(0,$A____AAAA->getMessage());
            $A____AAA_=$F9rtIF2;
        }
        L26954:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[81];
        $GLOBALS["Ox9250"]=$Ox9591[81];
        $GLOBALS["Ox9658"]=$Ox3350[81];
        $F9rU=isset($F9rRtx2bx);
        if ($F9rU) {
            return $F9rRtx2b;
        }
        $F9rU=isset($F9rTrx2b);
        if ($F9rU) {
            throw $F9rTrx2b;
        }
        $F9rU=isset($F9rTex2b);
        if ($F9rU) {
            $F9rTex2bx=1;
            throw $F9rTex2b;
        }
        return $A____AAA_;
}public static function tixianExtract($A___AA___)
{
        $__xend_args=array($A___AA___)+func_get_args();
        $A___AA___=$__xend_args[0];
        $F9rGiWq=isset($GLOBALS["Ox6070"]);
        if ($F9rGiWq) {
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox6070"];
            $Ox4215[242]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9250"];
            $Ox9591[242]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$GLOBALS["Ox9658"];
            $Ox3350[242]=$F9rtIF2;
        } else {
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox4215[242]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox9591[242]=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=null;
            $Ox3350[242]=$F9rtIF2;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=242;
        $GLOBALS["Ox9250"]="F9rTex6w";
        $GLOBALS["Ox9658"]="0xT_____2";
        Db::startTrans();
        unset($F9rtIF2);
        $F9rtIF2=self::getSet();
        $A___A____=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=round($A___A____['tixian_extract_rate'],2);
        $A___A___A=$F9rtIF2;
        $F9rF2=$A___A____['status']!=1;
        $F9rF4=(bool)$F9rF2;
        if (!$F9rF4) {
            $F9rF3=$A___A___A<=0;
            $F9rF4=(bool)$F9rF3;
        }
        if ($F9rF4) {
            $F9rF2=new \Exception("未开启功能");
            $F9rTex6w=$F9rF2;
            goto L31908;
        }
        $F9rzAvPF2=array();
        $F9rzAvPF2['id']=$A___AA___;
        $F9rzAvPF2['withdrawal_type']=2;
        $F9rzAvPF2['status']=1;
        unset($F9rtIF2);
        $F9rtIF2=Db::name("bbfx_withdrawal_log")->where($F9rzAvPF2)->find();
        $A___A__A_=$F9rtIF2;
        $F9rU=empty($A___A__A_);
        if ($F9rU) {
            $F9rF2=new \Exception("提现记录不存在或未打款");
            $F9rTex6w=$F9rF2;
            goto L31908;
        }
        $F9rzAvPF2=array();
        $F9rzAvPF2['uniacid']=UNIACID;
        $F9rzAvPF2['pid']=$A___A__A_['id'];
        $F9rzAvPF2['user_id']=$A___A__A_['user_id'];
        unset($F9rtIF2);
        $F9rtIF2=Db::name("bbfx_txabonus_log")->where($F9rzAvPF2)->find();
        $A___A__AA=$F9rtIF2;
        $F9rF2=!empty($A___A__AA);
        if ($F9rF2) {
            $F9rF2=new \Exception("已提取该记录");
            $F9rTex6w=$F9rF2;
            goto L31908;
        }
        $F9rF2=$A___A___A/100;
        $F9rF3=$A___A__A_['money']*$F9rF2;
        unset($F9rtIF4);
        $F9rtIF4=$F9rF3;
        $A___A_A__=$F9rtIF4;
        unset($F9rtIF2);
        $F9rtIF2=round($A___A_A__,2);
        $A___A_A__=$F9rtIF2;
        $F9rzAF2=array();
        $F9rzAF2["uniacid"]=UNIACID;
        $F9rzAF2["user_id"]=$A___A__A_['user_id'];
        $F9rzAF2["money"]=$A___A_A__;
        $F9rzAF2["pid"]=$A___A__A_['id'];
        $F9rzAF2["createtime"]=time();
        unset($F9rtIF2);
        $F9rtIF2=$F9rzAF2;
        $A___A_A_A=$F9rtIF2;
        Db::name("bbfx_txabonus_log")->insert($A___A_A_A);
        $F9rF2=$A___A_A__>0;
        if ($F9rF2) {
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            Db::name("bbfx_txabonus")->where($F9rzAvPF2)->setInc("team_subsidy",$A___A_A__);
        }
        unset($F9rtIF2);
        $F9rtIF2=__json(1,"操作成功");
        $A___A_AA_=$F9rtIF2;
        Db::commit();
        goto L32557;
        L31908:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[242];
        $GLOBALS["Ox9250"]=$Ox9591[242];
        $GLOBALS["Ox9658"]=$Ox3350[242];
        $F9rF2=$F9rTex6w instanceof \Exception;
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=$F9rTex6w;
            $A___A_AAA=$F9rtIF2;
            unset($F9rTex6w);
            Db::rollback();
            unset($F9rtIF2);
            $F9rtIF2=__json(0,$A___A_AAA->getMessage());
            $A___A_AA_=$F9rtIF2;
        }
        L32557:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[242];
        $GLOBALS["Ox9250"]=$Ox9591[242];
        $GLOBALS["Ox9658"]=$Ox3350[242];
        $F9rU=isset($F9rRtx6wx);
        if ($F9rU) {
            return $F9rRtx6w;
        }
        $F9rU=isset($F9rTrx6w);
        if ($F9rU) {
            throw $F9rTrx6w;
        }
        $F9rU=isset($F9rTex6w);
        if ($F9rU) {
            $F9rTex6wx=1;
            throw $F9rTex6w;
        }
        return $A___A_AA_;
}
}
