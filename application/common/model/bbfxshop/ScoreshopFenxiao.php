<?php
// decompiled from ScoreshopFenxiao.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;
class ScoreshopFenxiao extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($T6xtICB);
        $T6xtICB=$_W['base'];
        $AA_A_A_A=$T6xtICB;
        if (empty($AA_A_A_A)) {
            unset($T6xtICB);
            $T6xtICB=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_A_A_A=$T6xtICB;
        }
        return ($AA_A_A_A['fenxiao'] ?? null);
}public static function setOrdinaryCommission($AAA___A_,$AAA___AA)
{
        $__xend_args=array($AAA___A_,$AAA___AA)+func_get_args();
        $AAA___A_=$__xend_args[0];
        $AAA___AA=$__xend_args[1];
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['order_id']=$AAA___A_['id'];
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_scoreshop_order_goods")->where($T6xzAvPCB)->select();
        $AA_A_AA_=$T6xtICB;
        $T6xU=empty($AA_A_AA_);
        if ($T6xU) {
            return __json(0,'订单商品错误');
        }
        unset($T6xtICB);
        $T6xtICB=User::getInfo($AAA___A_['user_id']);
        $AA_A_AAA=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=User::getInfo($AA_A_AAA['sup_uid']);
        $AA_AA___=$T6xtICB;
        $T6xU=empty($AA_AA___);
        if ($T6xU) {
            return __json(0,'没有上级用户');
        }
        $T6xCB=$AA_AA___['is_distributor']!=1;
        $T6xCD=(bool)$T6xCB;
        if (!$T6xCD) {
            $T6xCC=$AA_AA___['distributor_status']!=1;
            $T6xCD=(bool)$T6xCC;
        }
        if ($T6xCD) {
            return __json(0,'上级用户不是分销商');
        }
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($AA_A_AA_ as $AA_AA__A=>$AA_AA_A_){$T6xEc1[$AA_AA__A]=$AA_AA_A_;};
        $T6x1i=0;
        L2518:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $AA_AA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AA_AA__A[$T6x1i];
            $AA_AA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$AA_AA__A];
            $AA_AA_A_=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=iunserializer($AA_AA_A_['goods_info']);
            $AA_AA_AA=$T6xtICB;
            $T6xCB=$AA_AA_AA['is_fenxiao']==1;
            if ($T6xCB) {
                unset($T6xtICB);
                $T6xtICB=self::getCommissionSet($AAA___AA,$AA_AA_A_);
                $AA_AAA__=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=$AA_AAA__[$AA_AA___['level']];
                $AA_AAA_A=$T6xtICB;
                $T6xCB=!empty($AA_AAA_A);
                if(!($T6xCB))goto L8172;
                unset($T6xtICB);
                $T6xtICB=$AA_AAA_A['commission1'];
                $AA_AAAA_=$T6xtICB;
                $T6xCB=$AA_AAAA_>0;
                if(!($T6xCB))goto L8172;
                $T6xzACB=array();
                $T6xzACB["uniacid"]=UNIACID;
                $T6xzACB["user_id"]=$AA_AA___['id'];
                $T6xzACB["order_type"]=3;
                $T6xzACB["order_id"]=$AA_AA_A_['order_id'];
                $T6xzACB["og_id"]=$AA_AA_A_['id'];
                $T6xzACB["goods_id"]=$AA_AA_A_['goods_id'];
                $T6xzACB["xd_uid"]=$AA_AA_A_['user_id'];
                $T6xzACB["type"]=1;
                $T6xzACB["money_type"]=3;
                $T6xzACB["money"]=$AA_AAAA_;
                $T6xzACB["level"]=$AA_AA___['level'];
                $T6xzACB["is_daozhang"]=0;
                $T6xzACB["createtime"]=time();
                unset($T6xtICB);
                $T6xtICB=$T6xzACB;
                $AA_AAAAA=$T6xtICB;
                $T6xzAvPCB=array();
                $T6xzAvPCB['uniacid']=UNIACID;
                $T6xzAvPCB['type']=$AA_AAAAA['type'];
                $T6xzAvPCB['order_type']=$AA_AAAAA['order_type'];
                $T6xzAvPCB['order_id']=$AA_AAAAA['order_id'];
                $T6xzAvPCB['og_id']=$AA_AAAAA['og_id'];
                unset($T6xtICB);
                $T6xtICB=Db::name("bbfx_fenxiao_order")->where($T6xzAvPCB)->find();
                $AAA_____=$T6xtICB;
                $T6xU=empty($AAA_____);
                if(!($T6xU))goto L8172;
                $T6xGiWq=isset($GLOBALS["Ox6070"]);
                if ($T6xGiWq) {
                    unset($T6xtICB);
                    $T6xtICB=$GLOBALS["Ox6070"];
                    $Ox4215[27]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=$GLOBALS["Ox9250"];
                    $Ox9591[27]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=$GLOBALS["Ox9658"];
                    $Ox3350[27]=$T6xtICB;
                    goto L6324;
                }
                unset($T6xtICB);
                $T6xtICB=null;
                $Ox4215[27]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=null;
                $Ox9591[27]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=null;
                $Ox3350[27]=$T6xtICB;
                L6324:
                unset($T6xtICB);
                $T6xtICB=1;
                $Ox5140=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=27;
                $GLOBALS["Ox6070"]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB="T6xTexr";
                $GLOBALS["Ox9250"]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB="0xT_____0";
                $GLOBALS["Ox9658"]=$T6xtICB;
                Db::name("bbfx_fenxiao_order")->insert($AA_AAAAA);
                unset($Ox5140);
                unset($T6xtICB);
                $T6xtICB=$Ox4215[27];
                $GLOBALS["Ox6070"]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=$Ox9591[27];
                $GLOBALS["Ox9250"]=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=$Ox3350[27];
                $GLOBALS["Ox9658"]=$T6xtICB;
                $T6xU=isset($T6xTrxr);
                if ($T6xU) {
                    throw $T6xTrxr;
                }
                $T6xU=isset($T6xTexr);
                if(!($T6xU))goto L8172;
                $T6xTexrx=1;
                throw $T6xTexr;
            }
            L8172:
            $T6x1i=$T6x1i+1;
            goto L2518;
        }
        return __json(1,'操作成功');
}public static function getCommissionSet($AAAA____,$AAAA___A)
{
        $__xend_args=array($AAAA____,$AAAA___A)+func_get_args();
        $AAAA____=$__xend_args[0];
        $AAAA___A=$__xend_args[1];
        $T6xBuEt462=array();
        $T6xBuEt462[]=17;
        $T6xBuEt462[]=4;
        $T6xBuEt462[]=19;
        $T6xBuEt462[]=18;
        $T6xBuEt462[]=14;
        $T6xzACB=array();
        unset($T6xtICB);
        $T6xtICB=$T6xzACB;
        $AAA__A__=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=self::getSet();
        $AAA__A_A=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=iunserializer($AAAA___A['goods_info']);
        $AAA__AA_=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=floatval($AAAA___A['price']);
        $AAA__AAA=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=max(1,intval($AAAA___A['total']));
        $AAA_A___=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=iunserializer($AAA__AA_['plugin']);
        $AAA_A__A=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=$AAA_A__A['fenxiao']['commission1'];
        $AAA_A_A_=$T6xtICB;
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($AAAA____ as $AAA_A_AA=>$AAA_AA__){$T6xEc1[$AAA_A_AA]=$AAA_AA__;};
        $T6x1i=0;
        L9264:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $AAA_A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AAA_A_AA[$T6x1i];
            $AAA_A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$AAA_A_AA];
            $AAA_AA__=$T6xtICB;
            $T6xOiRy59=6865;
            $T6xCB=$AAA_A__A['fenxiao']['rule']==1;
            if ($T6xCB) {
                $T6xOiRy59=$T6xBuEt462[2]*$T6xBuEt462[0];
                goto L10381;
            }
            $T6xCB=$AAA_A__A['fenxiao']['rule']==2;
            if ($T6xCB) {
                $T6xOiRy59=$T6xBuEt462[3]*$T6xBuEt462[2];
                goto L10381;
            }
            $T6xOiRy59=$T6xBuEt462[2]*$T6xBuEt462[2];
            L10381:
            $T6xCB=13*17;
            $T6xCC=$T6xCB+140;
            $T6xCD=$T6xOiRy59==$T6xCC;
            if ($T6xCD) {
                $T6xCB=floatval($AAA_AA__['commission1'])/100;
                $T6xCC=$T6xCB*$AAA__AAA;
                unset($T6xtICD);
                $T6xtICD=$T6xCC;
                unset($T6xtICB);
                $T6xtICB=$T6xtICD;
                $AAA_AAA_=$T6xtICB;
                unset($T6xtICB);
                $T6xtICB=0;
                $AAA_AAA_=$T6xtICB;
                goto L12921;
            }
            $T6xCB=18*19;
            $T6xCC=$T6xCB-19;
            $T6xCD=$T6xOiRy59==$T6xCC;
            if ($T6xCD) {
                unset($T6xtICB);
                $T6xtICB=floatval($AAA_A_A_['level']['money1']);
                $AAA_AA_A=$T6xtICB;
                $T6xCB=floatval($AAA_A_A_['level']['money2'])*$AAA_A___;
                unset($T6xtICC);
                $T6xtICC=$T6xCB;
                unset($T6xtICB);
                $T6xtICB=$T6xtICC;
                $AAA_AAA_=$T6xtICB;
                $T6xCB=$AAA_AA_A>0;
                if(!($T6xCB))goto L12921;
                $T6xCB=$AAA_AA_A/100;
                $T6xCC=$T6xCB*$AAA__AAA;
                unset($T6xtICD);
                $T6xtICD=$T6xCC;
                unset($T6xtICB);
                $T6xtICB=$T6xtICD;
                $AAA_AAA_=$T6xtICB;
                goto L12921;
            }
            $T6xCB=5*5;
            $T6xCC=$T6xCB+317;
            $T6xCD=$T6xOiRy59==$T6xCC;
            if ($T6xCD) {
                $T6xvPvPCB='level' . $AAA_AA__['id'];
                $T6xCC=floatval($AAA_A_A_['grade'][$T6xvPvPCB])*$AAA_A___;
                unset($T6xtICD);
                $T6xtICD=$T6xCC;
                unset($T6xtICB);
                $T6xtICB=$T6xtICD;
                $AAA_AAA_=$T6xtICB;
                $T6xvPvPCB='level' . $AAA_AA__['id'];
                unset($T6xtICC);
                $T6xtICC=round($AAA_A_A_['grade_rate'][$T6xvPvPCB],2);
                unset($T6xtICB);
                $T6xtICB=$T6xtICC;
                $AAA_AAAA=$T6xtICB;
                $T6xCB=$AAA_AAAA>0;
                if(!($T6xCB))goto L12921;
                $T6xCB=$AAA_AAAA/100;
                $T6xCC=$T6xCB*$AAA__AAA;
                unset($T6xtICD);
                $T6xtICD=$T6xCC;
                unset($T6xtICB);
                $T6xtICB=$T6xtICD;
                $AAA_AAA_=$T6xtICB;
            }
            L12921:
            $T6xCB=$AAA__A_A['level']<=0;
            if ($T6xCB) {
                unset($T6xtICB);
                $T6xtICB=0;
                $AAA_AAA_=$T6xtICB;
            }
            $T6xvPCB=(int)$AAA_AA__['id'];
            $T6xvPCC=(int)$AAA_AA__['sort'];
            $T6xzACB=array();
            $T6xzACB["id"]=$T6xvPCB;
            $T6xzACB["sort"]=$T6xvPCC;
            $T6xzACB["maxLevel"]=$AAA_AA__['maxLevel'];
            $T6xzACB["commission1"]=$AAA_AAA_;
            unset($T6xtICD);
            $T6xtICD=$T6xzACB;
            unset($T6xtICB);
            $T6xtICB=$T6xtICD;
            $AAA__A__[$AAA_AA__['id']]=$T6xtICB;
            $T6x1i=$T6x1i+1;
            goto L9264;
        }
        return $AAA__A__;
}
}
