<?php
// decompiled from Atransfer.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;
class Atransfer extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($R86tIDI);
        $R86tIDI=$_W['base'];
        $A_A__A_A=$R86tIDI;
        if (empty($A_A__A_A)) {
            unset($R86tIDI);
            $R86tIDI=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A__A_A=$R86tIDI;
        }
        if (!in_array('atransfer',(array)$A_A__A_A['pay_plugin'])) {
            $R86zADI=array();
            return $R86zADI;
        }
        return ($A_A__A_A['atransfer'] ?? null);
}public static function getTransferAchievement($A_A_AAAA,$A_AA____=0,$A_AA___A=0)
{
        $__xend_args=array($A_A_AAAA,$A_AA____,$A_AA___A)+func_get_args();
        $A_A_AAAA=$__xend_args[0];
        $A_AA____=$__xend_args[1];
        $A_AA___A=$__xend_args[2];
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $A_A__AA_=$R86tIDI;
        $R86DI=$A_A__AA_['status']!=1;
        if ($R86DI) {
            return 0;
        }
        $R86DI=$A_A__AA_['zhitui_user_atransfer']==1;
        if (!($R86DI)) {
            $R86zAvPDI=array();
            $R86zAvPDI['uniacid']=UNIACID;
            $R86zAvPDI['type']=1;
            $R86zAvPDI['m_user_id']=$A_A_AAAA;
            unset($R86tIDI);
            $R86tIDI=Db::name("bbfx_atransfer_user")->where($R86zAvPDI)->select();
            $A_A__AAA=$R86tIDI;
        } else {
            $R86zAvPDI=array();
            $R86zAvPDI['uniacid']=UNIACID;
            $R86zAvPDI['type']=0;
            $R86zAvPDI['m_user_id']=$A_A_AAAA;
            unset($R86tIDI);
            $R86tIDI=Db::name("bbfx_atransfer_user")->where($R86zAvPDI)->group("user_id")->select();
            $A_A__AAA=$R86tIDI;
        }
        if (empty($A_A__AAA)) {
            return 0;
        }
        $R86zAvPvPDI=array();
        $R86zAvPvPDI[]=-1;
        $R86zAvPvPDI[]=0;
        $R86zAvPvPDI[]=2;
        $R86zAvPDJ=array();
        $R86zAvPDJ[]='in';
        $R86zAvPDJ[]=$R86zAvPvPDI;
        $R86zADK=array();
        $R86zADK['o.uniacid']=UNIACID;
        $R86zADK['o.is_pay']=1;
        $R86zADK['o.refund_status']=$R86zAvPDJ;
        unset($R86tIDI);
        $R86tIDI=$R86zADK;
        $A_A_A___=$R86tIDI;
        $R86zADI=array();
        unset($R86tIDI);
        $R86tIDI=$R86zADI;
        $A_A_A__A=$R86tIDI;
        $R86DI=$A_AA____>0;
        if ($R86DI) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=$A_AA____;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A_A_A___['o.createtime']=$R86tIDI;
        }
        $R86DI=$A_AA___A>0;
        if ($R86DI) {
            $R86zADI=array();
            $R86zADI[]='<';
            $R86zADI[]=$A_AA___A;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A_A_A__A['o.createtime']=$R86tIDI;
        }
        unset($R86tIDI);
        $R86tIDI=0;
        $A_A_A_A_=$R86tIDI;
        unset($R86Ec1);
        $R86Ec1=array();
        foreach($A_A__AAA as $A_A_A_AA){$R86Ec1[]=$A_A_A_AA;};
        $R861i=0;
        L4297:
        $R86DI=$R861i<count($R86Ec1);
        if ($R86DI) {
            $R861Key=array_keys($R86Ec1);
            $R861Key=$R861Key[$R861i];
            unset($R86tIDI);
            $R86tIDI=$R86Ec1[$R861Key];
            $A_A_A_AA=$R86tIDI;
            $R86DI=$A_A__AA_['zhitui_user_atransfer']==1;
            if (!($R86DI)) {
                unset($R86tIDI);
                $R86tIDI=Fenxiao::getLevelUser1($A_A_A_AA['f_user_id']);
                $A_A_AA__=$R86tIDI;
            } else {
                unset($R86tIDI);
                $R86tIDI=Fenxiao::getLevelUser1($A_A_A_AA['user_id']);
                $A_A_AA__=$R86tIDI;
            }
            $R86DI=!empty($A_A_AA__);
            if ($R86DI) {
                unset($R86tIDI);
                $R86tIDI=array_column($A_A_AA__,"id");
                $A_A_AA_A=$R86tIDI;
                $R86zADI=array();
                $R86zADI[]='in';
                $R86zADI[]=$A_A_AA_A;
                unset($R86tIDI);
                $R86tIDI=$R86zADI;
                $A_A_A___['o.user_id']=$R86tIDI;
                unset($R86tIDI);
                $R86tIDI=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")->where($A_A_A___)->where($A_A_A__A)->sum('og.price');
                $A_A_AAA_=$R86tIDI;
                $R86DI=$A_A_A_A_+round($A_A_AAA_,2);
                unset($R86tIDJ);
                $R86tIDJ=$R86DI;
                unset($R86tIDI);
                $R86tIDI=$R86tIDJ;
                $A_A_A_A_=$R86tIDI;
                $R86nWDI=$A_A_A_A_;
            }
            $R861i=$R861i+1;
            goto L4297;
        }
        return round($A_A_A_A_,2);
}
}
