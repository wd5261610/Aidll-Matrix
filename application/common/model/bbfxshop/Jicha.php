<?php
// decompiled from Jicha.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Jicha extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($JaftIFP);
        $JaftIFP=$_W['base'];
        $A_A___A_A=$JaftIFP;
        if (empty($A_A___A_A)) {
            unset($JaftIFP);
            $JaftIFP=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A___A_A=$JaftIFP;
        }
        if (!in_array('jicha',(array)$A_A___A_A['pay_plugin'])) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        return ($A_A___A_A['fenxiao'] ?? null);
}public static function setJichaCommission($A_A__AAAA,$A_A_A____,$A_A_A___A,$A_A_A__A_,$A_A_A__AA=[])
{
        $__xend_args=array($A_A__AAAA,$A_A_A____,$A_A_A___A,$A_A_A__A_,$A_A_A__AA)+func_get_args();
        $A_A__AAAA=$__xend_args[0];
        $A_A_A____=$__xend_args[1];
        $A_A_A___A=$__xend_args[2];
        $A_A_A__A_=$__xend_args[3];
        $A_A_A__AA=$__xend_args[4];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $A_A___AA_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=User::getInfo($A_A__AAAA);
        $A_A___AAA=$JaftIFP;
        $JafFQ=(bool)empty($A_A___AAA);
        $JafFR=!$JafFQ;
        if ($JafFR) {
            $JafFP=$A_A___AA_['is_jicha']!=1;
            $JafFQ=(bool)$JafFP;
        }
        if ($JafFQ) {
            return false;
        }
        $JafU=in_array($A_A___AAA['id'],$A_A_A__AA);
        if ($JafU) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=$A_A___AAA['id'];
        $A_A_A__AA[]=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=$A_A_A__A_[$A_A___AAA['level']];
        $A_A__A___=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=4;
        $A_A__A__A=$JaftIFP;
        $JafFP=$A_A__A___['is_repurchase_vip_jicha']==1;
        if (!($JafFP)) {
            unset($JaftIFP);
            $JaftIFP=$A_A_A___A['price'];
            $A_A__A_A_=$JaftIFP;
            $JafvPvPFP=$A_A__A_A_-$A_A__A___['repurchase_vip_jicha_reward'];
            $JafvPvPFQ=$JafvPvPFP-$A_A_A____;
            unset($JaftIFR);
            $JaftIFR=max(0,round($JafvPvPFQ,2));
            unset($JaftIFP);
            $JaftIFP=$JaftIFR;
            $A_A__A_AA=$JaftIFP;
        } else {
            $JafFP=$A_A__A___['is_repurchase']==1;
            if ($JafFP) {
                $JafFP=floatval($A_A__A___['repurchase_reward1'])-$A_A_A____;
                unset($JaftIFQ);
                $JaftIFQ=$JafFP;
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $A_A__A_AA=$JaftIFP;
                goto L3675;
            }
            $JafFP=floatval($A_A__A___['commission1'])-$A_A_A____;
            unset($JaftIFQ);
            $JaftIFQ=$JafFP;
            unset($JaftIFP);
            $JaftIFP=$JaftIFQ;
            $A_A__A_AA=$JaftIFP;
        }
        L3675:
        $JafFP=$A_A__A_AA>0;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$A_A__A___['is_jicha']==1;
            $JafFR=(bool)$JafFQ;
        }
        $JafFT=(bool)$JafFR;
        if ($JafFT) {
            $JafFS=$A_A___AAA['is_distributor']==1;
            $JafFT=(bool)$JafFS;
        }
        $JafFV=(bool)$JafFT;
        if ($JafFV) {
            $JafFU=$A_A___AAA['distributor_status']==1;
            $JafFV=(bool)$JafFU;
        }
        if ($JafFV) {
            $JafFP=$A_A__A___['is_repurchase_vip_jicha']==1;
            if ($JafFP) {
                $JafFP=$A_A__A___['repurchase_vip_jicha_reward']+$A_A_A____;
                unset($JaftIFQ);
                $JaftIFQ=$JafFP;
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $A_A_A____=$JaftIFP;
                goto L5019;
            }
            $JafFP=$A_A__A___['is_repurchase']==1;
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=floatval($A_A__A___['repurchase_reward1']);
                $A_A_A____=$JaftIFP;
                goto L5019;
            }
            unset($JaftIFP);
            $JaftIFP=floatval($A_A__A___['commission1']);
            $A_A_A____=$JaftIFP;
            L5019:
            $JafzAFP=array();
            $JafzAFP["uniacid"]=UNIACID;
            $JafzAFP["user_id"]=$A_A___AAA['id'];
            $JafzAFP["order_id"]=$A_A_A___A['order_id'];
            $JafzAFP["og_id"]=$A_A_A___A['id'];
            $JafzAFP["goods_id"]=$A_A_A___A['goods_id'];
            $JafzAFP["xd_uid"]=$A_A_A___A['user_id'];
            $JafzAFP["money"]=$A_A__A_AA;
            $JafzAFP["type"]=$A_A__A__A;
            $JafzAFP["level"]=$A_A___AAA['level'];
            $JafzAFP["is_daozhang"]=0;
            $JafzAFP["createtime"]=time();
            unset($JaftIFP);
            $JaftIFP=$JafzAFP;
            $A_A__AA__=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=Fenxiao::is_existenceCommission($A_A__AA__['order_id'],$A_A__AA__['og_id'],$A_A__AA__['type'],0,$A_A__AA__['level']);
            $A_A__AA_A=$JaftIFP;
            $JafU=empty($A_A__AA_A);
            if(!($JafU))goto L7872;
            if (isset($GLOBALS["Ox6070"])) {
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox6070"];
                $Ox4215[42]=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox9250"];
                $Ox9591[42]=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox9658"];
                $Ox3350[42]=$JaftIFP;
                goto L6427;
            }
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox4215[42]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox9591[42]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox3350[42]=$JaftIFP;
            L6427:
            unset($JaftIFP);
            $JaftIFP=1;
            $Ox5140=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=42;
            $GLOBALS["Ox6070"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP="JafTex17";
            $GLOBALS["Ox9250"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP="0xT_____0";
            $GLOBALS["Ox9658"]=$JaftIFP;
            Db::name("bbfx_fenxiao_order")->insert($A_A__AA__);
            unset($Ox5140);
            unset($JaftIFP);
            $JaftIFP=$Ox4215[42];
            $GLOBALS["Ox6070"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$Ox9591[42];
            $GLOBALS["Ox9250"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$Ox3350[42];
            $GLOBALS["Ox9658"]=$JaftIFP;
            $JafU=isset($JafTrx17);
            if ($JafU) {
                throw $JafTrx17;
            }
            $JafU=isset($JafTex17);
            if(!($JafU))goto L7872;
            $JafTex17x=1;
            throw $JafTex17;
        }
        L7872:
        $JafFP=(bool)$A_A___AAA['sup_uid'];
        if ($JafFP) {
            $JafFP=(bool)empty($A_A__A___['maxLevel']);
        }
        if ($JafFP) {
            self::setJichaCommission($A_A___AAA['sup_uid'],$A_A_A____,$A_A_A___A,$A_A_A__A_,$A_A_A__AA);
        }
        return;
}
}
