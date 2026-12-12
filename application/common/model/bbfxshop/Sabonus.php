<?php
// decompiled from Sabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;
class Sabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A___A_=$OcxtII5;
        if (empty($A___A_)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A___A_=$OcxtII5;
        }
        if (!in_array('sabonus',(array)$A___A_['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        return ($A___A_['sabonus'] ?? null);
}public static function addPart($AA_AAA)
{
        $__xend_args=array($AA_AAA)+func_get_args();
        $AA_AAA=$__xend_args[0];
        $OcxBuEt3=array();
        $OcxBuEt3[]=4;
        $OcxBuEt3[]=12;
        $OcxBuEt3[]=7;
        $OcxBuEt3[]=14;
        $OcxBuEt3[]=4;
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A___AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($AA_AAA);
        $AA_AAA=$OcxtII5;
        $OcxzAvPvPvPI5=array();
        $OcxzAvPvPvPI5[]=-1;
        $OcxzAvPvPvPI5[]=2;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='in';
        $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
        $OcxzAvPvPI7=array();
        $OcxzAvPvPI7[]='>';
        $OcxzAvPvPI7[]=0;
        $OcxzAvPI8=array();
        $OcxzAvPI8['uniacid']=$A___AA;
        $OcxzAvPI8['id']=$AA_AAA;
        $OcxzAvPI8['refund_status']=$OcxzAvPvPI6;
        $OcxzAvPI8['status']=$OcxzAvPvPI7;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI8)->find();
        $A__A_A=$OcxtII5;
        $OcxU=empty($A__A_A);
        if ($OcxU) {
            return false;
        }
        $OcxI5=$A__A__['calculate_order_status']==2;
        if (!($OcxI5)) {
            $OcxI5=$A__A_A['status']!=3;
            if(!($OcxI5))goto L2844;
            return false;
        } else {
            $OcxI5=$A__A_A['status']<1;
            if(!($OcxI5))goto L2844;
            return false;
        }
        L2844:
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=$A___AA;
        $OcxzAvPI5['order_id']=$A__A_A['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->field("id,total,goods_info")->select();
        $A__AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A__A_A['user_id']);
        $A__AAA=$OcxtII5;
        $OcxI5=$A__A__['reward_source']==1;
        if ($OcxI5) {
            $OcxI5=$A__A_A['is_add_sabonus']!=1;
            if(!($OcxI5))goto L5327;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AA_ as $A_A___=>$A_A__A){$OcxEc1[$A_A___]=$A_A__A;};
            $Ocx1i=0;
            L3697:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L5327;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A___[$Ocx1i];
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A___];
            $A_A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A__A['goods_info']);
            $A_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A_A_['plugin']);
            $A_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A_AA['sabonus'];
            $A_AA__=$OcxtII5;
            $OcxI5=$A_AA__['status']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_A__A['total'];
                $A_AA_A=$OcxtII5;
                $OcxI5=round($A_AA__['abonus_money'],2)*$A_AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AAA_=$OcxtII5;
                $OcxI5=$A_AAA_>0;
                if ($OcxI5) {
                    $OcxzAvPI5=array();
                    $OcxzAvPI5['uniacid']=$A___AA;
                    Db::name("bbfx_sabonus")->where($OcxzAvPI5)->setInc("abonus_money",$A_AAA_);
                }
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$A__A_A['id'];
                $OcxzAvPI6=array();
                $OcxzAvPI6['is_add_sabonus']=1;
                Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
            }
            $Ocx1i=$Ocx1i+1;
            goto L3697;
        }
        L5327:
        $OcxOiRy62=2761;
        $OcxI5=$A__A__['part_source']==1;
        if ($OcxI5) {
            $OcxOiRy62=$OcxBuEt3[1]*$OcxBuEt3[2];
            goto L5523;
        }
        $OcxOiRy62=$OcxBuEt3[4]*$OcxBuEt3[0];
        L5523:
        $OcxI5=16*9;
        $OcxI6=$OcxI5-60;
        $OcxI7=$OcxOiRy62==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A__AAA['sup_uid']);
            $A__AAA=$OcxtII5;
            $OcxU=empty($A__AAA);
            if ($OcxU) {
                return false;
            }
            $OcxI5=$A__A__['abonus_cycle']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=\fast\Date::unixtime('week');
                $A_AAAA=$OcxtII5;
                goto L6366;
            }
            $OcxI5=$A__A__['abonus_cycle']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=\fast\Date::unixtime('month');
                $A_AAAA=$OcxtII5;
                goto L6366;
            }
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('day');
            $A_AAAA=$OcxtII5;
            L6366:
            unset($OcxtII5);
            $OcxtII5=max(1,intval($A__A__['zhitui_order']));
            $AA____=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='>';
            $OcxzAvPI5[]=$A_AAAA;
            $OcxzAI6=array();
            $OcxzAI6['uniacid']=$A___AA;
            $OcxzAI6['createtime']=$OcxzAvPI5;
            $OcxzAI6['one_share']=$A__AAA['id'];
            unset($OcxtII5);
            $OcxtII5=$OcxzAI6;
            $AA___A=$OcxtII5;
            $OcxI5=$A__A__['calculate_order_status']==2;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5="completetime asc";
                $AA__A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=3;
                $AA___A['status']=$OcxtII5;
                goto L7351;
            }
            unset($OcxtII5);
            $OcxtII5="createtime asc";
            $AA__A_=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]=1;
            $OcxzAvPI5[]=2;
            $OcxzAvPI5[]=3;
            $OcxzAI6=array();
            $OcxzAI6[]='in';
            $OcxzAI6[]=$OcxzAvPI5;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI6;
            $AA___A['status']=$OcxtII5;
            L7351:
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($AA___A)->field("id")->order($AA__A_)->select();
            $AA__AA=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AA__AA as $A_A___=>$A_A__A){$OcxEc1[$A_A___]=$A_A__A;};
            $Ocx1i=0;
            L7616:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L11886;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A___[$Ocx1i];
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A___];
            $A_A__A=$OcxtII5;
            $OcxI5=$A_A___+1;
            $OcxI6=$OcxI5%$AA____;
            if ($OcxI6==0) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=$A___AA;
                $OcxzAvPI5['user_id']=$A__AAA['id'];
                $OcxzAvPI5['order_id']=$A_A__A['id'];
                $OcxzAvPI5['order_goods_id']=$A_A__A['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_sabonus_part")->where($OcxzAvPI5)->find();
                $AA_A__=$OcxtII5;
                $OcxU=empty($AA_A__);
                if(!($OcxU))goto L9083;
                $OcxzAI5=array();
                $OcxzAI5['uniacid']=$A___AA;
                $OcxzAI5['user_id']=$A__AAA['id'];
                $OcxzAI5['order_id']=$A_A__A['id'];
                $OcxzAI5['order_goods_id']=$A_A__A['id'];
                $OcxzAI5['part']=1;
                $OcxzAI5['part_source']=1;
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA_A_A=$OcxtII5;
                Db::name("bbfx_sabonus_part")->insert($AA_A_A);
            }
            L9083:
            $Ocx1i=$Ocx1i+1;
            goto L7616;
        }
        $OcxI5=14*12;
        $OcxI6=$OcxI5-152;
        $OcxI7=$OcxOiRy62==$OcxI6;
        if ($OcxI7) {
            $OcxI5=$A__A__['part_calculate']!=1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A__AAA['sup_uid']);
                $A__AAA=$OcxtII5;
            }
            $OcxU=empty($A__AAA);
            if ($OcxU) {
                return false;
            }
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AA_ as $A_A___=>$A_A__A){$OcxEc1[$A_A___]=$A_A__A;};
            $Ocx1i=0;
            L9723:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L11886;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A___[$Ocx1i];
            $A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A___];
            $A_A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A__A['goods_info']);
            $A_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A_A_['plugin']);
            $A_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A_AA['sabonus'];
            $A_AA__=$OcxtII5;
            $OcxI5=$A_AA__['status']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=max(1,$A_A__A['total']);
                $A_AA_A=$OcxtII5;
                $OcxI5=intval($A_AA__['part'])*$A_AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA_AA_=$OcxtII5;
                $OcxI5=$AA_AA_>0;
                if(!($OcxI5))goto L11828;
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=$A___AA;
                $OcxzAvPI5['user_id']=$A__AAA['id'];
                $OcxzAvPI5['order_id']=$A__A_A['id'];
                $OcxzAvPI5['order_goods_id']=$A_A__A['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_sabonus_part")->where($OcxzAvPI5)->find();
                $AA_A__=$OcxtII5;
                $OcxU=empty($AA_A__);
                if(!($OcxU))goto L11828;
                $OcxzAI5=array();
                $OcxzAI5['uniacid']=$A___AA;
                $OcxzAI5['user_id']=$A__AAA['id'];
                $OcxzAI5['order_id']=$A__A_A['id'];
                $OcxzAI5['order_goods_id']=$A_A__A['id'];
                $OcxzAI5['part']=$AA_AA_;
                $OcxzAI5["createtime"]=$A__A_A['pay_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA_A_A=$OcxtII5;
                Db::name("bbfx_sabonus_part")->insert($AA_A_A);
            }
            L11828:
            $Ocx1i=$Ocx1i+1;
            goto L9723;
        }
        L11886:
        return true;
}public static function getUserAbonusPart($AAAA__=0)
{
        $__xend_args=array($AAAA__)+func_get_args();
        $AAAA__=$__xend_args[0];
        unset($OcxtII5);
        $OcxtII5=0;
        $AAA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AAA__A=$OcxtII5;
        $OcxI5=$AAA__A['status']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5['uniacid']=UNIACID;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAA_A_=$OcxtII5;
            $OcxI5=$AAAA__>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAAA__;
                $AAA_A_['user_id']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=intval($AAA__A['abonus_day']);
            $AAA_AA=$OcxtII5;
            $OcxI5=$AAA_AA>0;
            if ($OcxI5) {
                $OcxvPI5=$AAA_AA*24;
                $OcxvPI6=$OcxvPI5*60;
                $OcxvPI7=$OcxvPI6*60;
                $OcxvPI8=time()-$OcxvPI7;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$OcxvPI8;
                unset($OcxtII9);
                $OcxtII9=$OcxzAI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII9;
                $AAA_A_['createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_sabonus_part")->where($AAA_A_)->sum("part");
            $AAA___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___);
            $AAA___=$OcxtII5;
        }
        return $AAA___;
}public static function setSabonusCommission($A_AAA_A=false)
{
        $__xend_args=array($A_AAA_A)+func_get_args();
        $A_AAA_A=$__xend_args[0];
        $OcxBuEt5=array();
        $OcxBuEt5[]=4;
        $OcxBuEt5[]=18;
        $OcxBuEt5[]=13;
        $OcxBuEt5[]=8;
        $OcxBuEt5[]=7;
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $AAAA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AAAAA_=$OcxtII5;
        $OcxOiRy70=5847;
        $OcxI5=!$A_AAA_A;
        if ($OcxI5) {
            $OcxOiRy70=$OcxBuEt5[0]*$OcxBuEt5[2];
        }
        $OcxI5=3*5;
        $OcxI6=$OcxI5+37;
        $OcxI7=$OcxOiRy70==$OcxI6;
        $OcxI5=$AAAAA_['status']!=1;
        if ($OcxI5) {
            return false;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=$AAAA_A;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_sabonus")->where($OcxzAvPI5)->value("sdate");
        $AAAAA_['sdate']=$OcxtII5;
        $OcxOiRy74=5847;
        $OcxI5=$AAAAA_['abonus_cycle']==1;
        if ($OcxI5) {
            $OcxOiRy74=$OcxBuEt5[2]*$OcxBuEt5[0];
            goto L14881;
        }
        $OcxI5=$AAAAA_['abonus_cycle']==2;
        if ($OcxI5) {
            $OcxOiRy74=$OcxBuEt5[4]*$OcxBuEt5[1];
            goto L14881;
        }
        $OcxOiRy74=$OcxBuEt5[2]*$OcxBuEt5[1];
        L14881:
        $OcxI5=14*17;
        $OcxI6=$OcxI5-4;
        $OcxI7=$OcxOiRy74==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('day');
            $AAAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('day',-1);
            $A______=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAA;
            $A_____A=$OcxtII5;
            goto L16001;
        }
        $OcxI5=20*9;
        $OcxI6=$OcxI5-128;
        $OcxI7=$OcxOiRy74==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('week');
            $AAAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('week',-1);
            $A______=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAA;
            $A_____A=$OcxtII5;
            goto L16001;
        }
        $OcxI5=8*13;
        $OcxI6=$OcxI5+22;
        $OcxI7=$OcxOiRy74==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('month');
            $AAAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=\fast\Date::unixtime('month',-1);
            $A______=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAA;
            $A_____A=$OcxtII5;
        }
        L16001:
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='>=';
        $OcxzAvPvPI5[]=$AAAAAA;
        $OcxzAvPI6=array();
        $OcxzAvPI6["uniacid"]=$AAAA_A;
        $OcxzAvPI6['type']=30;
        $OcxzAvPI6['extend']=$AAAAA_['abonus_cycle'];
        $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI6);
        $A____A_=$OcxtII5;
        $OcxI5=!empty($A____A_);
        if ($OcxI5) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=0;
        $A____AA=$OcxtII5;
        $OcxI5=$AAAAA_['reward_source']==1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=round($AAAAA_['abonus_money'],2);
            $A____AA=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=round($AAAAA_['abonus_reward'],2);
            $A___A__=$OcxtII5;
            $OcxI5=$A___A__>0;
            if(!($OcxI5))goto L18033;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>';
            $OcxzAvPvPI5[]=$A______;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.pay_time']=$OcxzAvPvPI5;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='<';
            $OcxzAvPvPI7[]=$A_____A;
            $OcxzAvPI8=array();
            $OcxzAvPI8['o.pay_time']=$OcxzAvPvPI7;
            unset($OcxtII5);
            $OcxtII5=Order::getAchievement($OcxzAvPI6,$OcxzAvPI8);
            $A___A_A=$OcxtII5;
            $OcxI5=$A___A__/100;
            $OcxI6=$A___A_A*$OcxI5;
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A____AA=$OcxtII5;
        }
        L18033:
        unset($OcxtII5);
        $OcxtII5=$AAAAA_['abonus_levels'];
        $A___AA_=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A___AAA=$OcxtII5;
        $OcxI5=!empty($A___AA_);
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=count($A___AA_)>0;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAAAA_['abonus_levels'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=$AAAA_A;
            $OcxzAvPI6['is_distributor']=1;
            $OcxzAvPI6['distributor_status']=1;
            $OcxzAvPI6['level']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI6)->field("id,level")->select();
            $A__A___=$OcxtII5;
            if (!empty($A__A___)) {
                unset($OcxtII5);
                $OcxtII5=array_column($A__A___,"id");
                $A___AAA=$OcxtII5;
                goto L19334;
            }
            $OcxzAI5=array();
            $OcxzAI5[]=-1;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___AAA=$OcxtII5;
        }
        L19334:
        unset($OcxtII5);
        $OcxtII5=max(0,intval($AAAAA_['abonus_day']));
        $A__A__A=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5['uniacid']=$AAAA_A;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A_A_=$OcxtII5;
        $OcxI5=$A__A__A>0;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]='>=';
            $OcxzAI5[]=$AAAAAA;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_A_['createtime']=$OcxtII5;
        }
        $OcxI5=!empty($A___AAA);
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]='in';
            $OcxzAI5[]=$A___AAA;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_A_['user_id']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=0;
        $A__A_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A__AA__=$OcxtII5;
        $OcxI5=$AAAAA_['abonus_cycle']>0;
        if ($OcxI5) {
            $OcxI5=$AAAAA_['calculate_mode']==2;
            if ($OcxI5) {
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='<';
                $OcxzAvPvPI5[]=$AAAAAA;
                $OcxzAvPI6=array();
                $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_sabonus_part")->where($A__A_A_)->where($OcxzAvPI6)->select();
                $A__AA_A=$OcxtII5;
                goto L21627;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='<';
            $OcxzAvPvPI5[]=$AAAAAA;
            $OcxzAvPI6=array();
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_sabonus_part")->where($A__A_A_)->where($OcxzAvPI6)->field("id,uniacid,user_id,order_id,order_goods_id,sum(part) as part,createtime")->group("user_id")->select();
            $A__AA_A=$OcxtII5;
            L21627:
            $OcxvPI5=date("Y-m-d 00:00:00",$AAAAAA) . " -";
            $OcxvPI6=$OcxvPI5 . $A__A__A;
            $OcxvPI7=$OcxvPI6 . " day";
            unset($OcxtII8);
            $OcxtII8=strtotime($OcxvPI7);
            unset($OcxtII5);
            $OcxtII5=$OcxtII8;
            $A__AAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAA;
            $A__AAAA=$OcxtII5;
            $OcxI5=$A__A__A==0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAA_=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A__AAA_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=$AAAA_A;
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='<';
            $OcxzAvPvPI7[]=$A__AAAA;
            $OcxzAvPI8=array();
            $OcxzAvPI8['createtime']=$OcxzAvPvPI7;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_sabonus_part")->where($OcxzAvPI6)->where($OcxzAvPI8)->sum("part");
            $A_A____=$OcxtII5;
        } else {
            $OcxI5=$AAAAA_['calculate_mode']==2;
            if ($OcxI5) {
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='<';
                $OcxzAvPvPI5[]=$AAAAAA;
                $OcxzAvPI6=array();
                $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_sabonus_part")->where($A__A_A_)->where($OcxzAvPI6)->select();
                $A__AA_A=$OcxtII5;
                goto L23524;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='<';
            $OcxzAvPvPI5[]=$AAAAAA;
            $OcxzAvPI6=array();
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_sabonus_part")->where($A__A_A_)->where($OcxzAvPI6)->field("id,uniacid,user_id,order_id,order_goods_id,sum(part) as part,createtime")->group("user_id")->select();
            $A__AA_A=$OcxtII5;
            L23524:
            $OcxvPI5=date("Y-m-d 00:00:00",$AAAAAA) . " -";
            $OcxvPI6=$OcxvPI5 . $A__A__A;
            $OcxvPI7=$OcxvPI6 . " day";
            unset($OcxtII8);
            $OcxtII8=strtotime($OcxvPI7);
            unset($OcxtII5);
            $OcxtII5=$OcxtII8;
            $A__AAA_=$OcxtII5;
            $OcxI5=$A__A__A==0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAA_=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=$AAAAAA;
            $A__AAAA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A__AAA_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=$AAAA_A;
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='<';
            $OcxzAvPvPI7[]=$A__AAAA;
            $OcxzAvPI8=array();
            $OcxzAvPI8['createtime']=$OcxzAvPvPI7;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_sabonus_part")->where($OcxzAvPI6)->where($OcxzAvPI8)->sum("part");
            $A_A____=$OcxtII5;
        }
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='>';
        $OcxzAvPvPI5[]=$AAAAAA;
        $OcxzAvPI6=array();
        $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI6)->find();
        $A_A___A=$OcxtII5;
        $OcxI5=!empty($A_A___A);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=time();
            $A_A__A_=$OcxtII5;
        } else {
            $OcxI5=$AAAAAA+10;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_A__A_=$OcxtII5;
        }
        $OcxOiRy140=5846;
        $OcxI5=$A____AA<=0;
        $OcxI6=(bool)$OcxI5;
        $OcxI7=!$OcxI6;
        if ($OcxI7) {
            $OcxI6=(bool)empty($A__AA_A);
        }
        if ($OcxI6) {
            $OcxOiRy140=$OcxBuEt5[3]*$OcxBuEt5[2];
            goto L25733;
        }
        $OcxOiRy140=$OcxBuEt5[4]*$OcxBuEt5[1];
        L25733:
        $OcxI5=18*1;
        $OcxI6=$OcxI5+108;
        $OcxI7=$OcxOiRy140==$OcxI6;
        if ($OcxI7) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AA_A as $A_A_A__=>$A_A_A_A){$OcxEc1[$A_A_A__]=$A_A_A_A;};
            $Ocx1i=0;
            L25977:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L32648;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A_A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A_A__[$Ocx1i];
            $A_A_A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A_A__];
            $A_A_A_A=$OcxtII5;
            $OcxvPI5=$A____AA/$A_A____;
            unset($OcxtII6);
            $OcxtII6=round($OcxvPI5,3);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_A_AA_=$OcxtII5;
            $OcxI5=$A_A_AA_*$A_A_A_A['part'];
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_A_AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=round($A_A_AAA,2);
            $A_A_AAA=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$AAAA_A;
            $OcxzAI5["user_id"]=$A_A_A_A['user_id'];
            $OcxzAI5["order_id"]=0;
            $OcxzAI5["og_id"]=0;
            $OcxzAI5["goods_id"]=$A_A_A_A['id'];
            $OcxzAI5["xd_uid"]=0;
            $OcxzAI5["money"]=$A_A_AAA;
            $OcxzAI5["type"]=30;
            $OcxzAI5["status"]=1;
            $OcxzAI5["extend"]=$AAAAA_['abonus_cycle'];
            $OcxzAI5["is_daozhang"]=1;
            $OcxzAI5["dztime"]=$A_A__A_;
            $OcxzAI5["createtime"]=$A_A__A_;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A__AA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A_A__AA['createtime'];
            $OcxzAvPI6=array();
            $OcxzAvPI6["uniacid"]=$AAAA_A;
            $OcxzAvPI6["user_id"]=$A_A__AA['user_id'];
            $OcxzAvPI6["type"]=$A_A__AA['type'];
            $OcxzAvPI6["goods_id"]=$A_A__AA['goods_id'];
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI6);
            $A____A_=$OcxtII5;
            $OcxU=empty($A____A_);
            if ($OcxU) {
                if (isset($GLOBALS["Ox6070"])) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[231]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[231]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[231]=$OcxtII5;
                    goto L28531;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[231]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[231]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[231]=$OcxtII5;
                L28531:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=231;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTex6l";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____0";
                $GLOBALS["Ox9658"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A_A__AA);
                $A_AA___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_A__AA;
                $A_AA__A=$OcxtII5;
                $OcxI6=(bool)$A_AA___;
                if ($OcxI6) {
                    $OcxI5=$A_A_AAA>0;
                    $OcxI6=(bool)$OcxI5;
                }
                if ($OcxI6) {
                    unset($OcxtII5);
                    $OcxtII5=$A_AA___;
                    $A_AA__A['id']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Fenxiao::getTypeText($A_AA__A['type']);
                    $A_AA_A_=$OcxtII5;
                    if (empty($A_AA_A_)) {
                        unset($OcxtII5);
                        $OcxtII5="佣金结算";
                        $A_AA_A_=$OcxtII5;
                    }
                    unset($OcxtII5);
                    $OcxtII5=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AA__A['user_id'],$A_AA__A['money'],$A_AA__A['type'],$A_AA_A_,$A_AA__A,$A_A__A_);
                    $A_AA_AA=$OcxtII5;
                }
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[231];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[231];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[231];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxTrx6l);
                if ($OcxU) {
                    throw $OcxTrx6l;
                }
                $OcxU=isset($OcxTex6l);
                if(!($OcxU))goto L31347;
                $OcxTex6lx=1;
                throw $OcxTex6l;
            }
            L31347:
            $Ocx1i=$Ocx1i+1;
            goto L25977;
        }
        $OcxI5=17*17;
        $OcxI6=$OcxI5-185;
        $OcxI7=$OcxOiRy140==$OcxI6;
        if ($OcxI7) {
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$AAAA_A;
            $OcxzAI5["user_id"]=0;
            $OcxzAI5["order_id"]=0;
            $OcxzAI5["og_id"]=0;
            $OcxzAI5["goods_id"]=0;
            $OcxzAI5["xd_uid"]=0;
            $OcxzAI5["money"]=0;
            $OcxzAI5["type"]=30;
            $OcxzAI5["status"]=1;
            $OcxzAI5["extend"]=$AAAAA_['abonus_cycle'];
            $OcxzAI5["is_daozhang"]=1;
            $OcxzAI5["dztime"]=$A_A__A_;
            $OcxzAI5["createtime"]=$A_A__A_;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A__AA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A_A__AA['createtime'];
            $OcxzAvPI6=array();
            $OcxzAvPI6["uniacid"]=$AAAA_A;
            $OcxzAvPI6["user_id"]=$A_A__AA['user_id'];
            $OcxzAvPI6["type"]=$A_A__AA['type'];
            $OcxzAvPI6["goods_id"]=$A_A__AA['goods_id'];
            $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI6);
            $A____A_=$OcxtII5;
            $OcxU=empty($A____A_);
            if(!($OcxU))goto L32648;
            Db::name("bbfx_fenxiao_order")->insertGetId($A_A__AA);
        }
        L32648:
        $OcxI5=$AAAAA_['reward_source']==1;
        if ($OcxI5) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=$AAAA_A;
            $OcxzAvPI6=array();
            $OcxzAvPI6['abonus_money']=0;
            Db::name("bbfx_sabonus")->where($OcxzAvPI5)->update($OcxzAvPI6);
        }
        return;
}public static function setdate($A_AAAA_,$A_AAAAA)
{
        $__xend_args=array($A_AAAA_,$A_AAAAA)+func_get_args();
        $A_AAAA_=$__xend_args[0];
        $A_AAAAA=$__xend_args[1];
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=$A_AAAA_;
        $OcxzAvPI6=array();
        $OcxzAvPI6['sdate']=$A_AAAAA;
        Db::name("bbfx_sabonus")->where($OcxzAvPI5)->update($OcxzAvPI6);
        if ($A_AAAAA!=date("Y-m-d",strtotime("-1 day"))) {
            unset($OcxtII5);
            $OcxtII5=date("Y-m-d",strtotime("-1 day"));
            $A_AAAAA=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=$A_AAAA_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['sdate']=$A_AAAAA;
            Db::name("bbfx_sabonus")->where($OcxzAvPI5)->update($OcxzAvPI6);
        }
        return;
}
}
