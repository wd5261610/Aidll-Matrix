<?php
// decompiled from Pabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;
class Pabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($T6xtICB);
        $T6xtICB=$_W['base'];
        $AAA____A_A=$T6xtICB;
        if (empty($AAA____A_A)) {
            unset($T6xtICB);
            $T6xtICB=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA____A_A=$T6xtICB;
        }
        if (!in_array('pabonus',(array)$AAA____A_A['pay_plugin'])) {
            $T6xzACB=array();
            return $T6xzACB;
        }
        return ($AAA____A_A['pabonus'] ?? null);
}public static function setAbonus($AAA__A__A_,$AAA__A__AA)
{
        $__xend_args=array($AAA__A__A_,$AAA__A__AA)+func_get_args();
        $AAA__A__A_=$__xend_args[0];
        $AAA__A__AA=$__xend_args[1];
        unset($T6xtICB);
        $T6xtICB=self::getSet();
        $AAA____AA_=$T6xtICB;
        $T6xCB=$AAA____AA_['status']!=1;
        if ($T6xCB) {
            return __json(0,'未开启项目分红');
        }
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['id']=$AAA__A__A_;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_pabonus_goods")->where($T6xzAvPCB)->find();
        $AAA____AAA=$T6xtICB;
        $T6xU=empty($AAA____AAA);
        if ($T6xU) {
            return __json(0,'分红项目不存在');
        }
        unset($T6xtICB);
        $T6xtICB=round($AAA__A__AA,2);
        $AAA__A__AA=$T6xtICB;
        $T6xCB=$AAA__A__AA<=0;
        if ($T6xCB) {
            return __json(0,'请设置分红金额');
        }
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['pid']=$AAA____AAA['id'];
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_pabonus_user")->where($T6xzAvPCB)->select();
        $AAA___A___=$T6xtICB;
        $T6xU=empty($AAA___A___);
        if ($T6xU) {
            return __json(0,'没有股东用户');
        }
        unset($T6xtICB);
        $T6xtICB=0;
        $AAA___A__A=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=0;
        $AAA___A_A_=$T6xtICB;
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($AAA___A___ as $AAA___A_AA=>$AAA___AA__){$T6xEc1[$AAA___A_AA]=$AAA___AA__;};
        $T6x1i=0;
        L3339:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $AAA___A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AAA___A_AA[$T6x1i];
            $AAA___A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$AAA___A_AA];
            $AAA___AA__=$T6xtICB;
            $T6xCB=$AAA___A__A+$AAA___AA__['num'];
            unset($T6xtICC);
            $T6xtICC=$T6xCB;
            unset($T6xtICB);
            $T6xtICB=$T6xtICC;
            $AAA___A__A=$T6xtICB;
            $T6xnWCB=$AAA___A__A;
            $T6xoB142=$AAA___A_A_;
            $T6xoB143=$AAA___A_A_+1;
            unset($T6xtICB);
            $T6xtICB=$T6xoB143;
            $AAA___A_A_=$T6xtICB;
            $T6x1i=$T6x1i+1;
            goto L3339;
        }
        $T6xvPCB=$AAA__A__AA/$AAA___A__A;
        unset($T6xtICC);
        $T6xtICC=round($T6xvPCB,2);
        $AAA___AA_A=$T6xtICC;
        $T6xCB=$AAA___AA_A<=0;
        if ($T6xCB) {
            return __json(0,'分红金额无法均分，请重新设置分红金额');
        }
        $T6xGiWq=isset($GLOBALS["Ox6070"]);
        if (!($T6xGiWq)) {
            unset($T6xtICB);
            $T6xtICB=$GLOBALS["Ox6070"];
            $Ox4215[36]=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$GLOBALS["Ox9250"];
            $Ox9591[36]=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$GLOBALS["Ox9658"];
            $Ox3350[36]=$T6xtICB;
        } else {
            unset($T6xtICB);
            $T6xtICB=null;
            $Ox4215[36]=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=null;
            $Ox9591[36]=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=null;
            $Ox3350[36]=$T6xtICB;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=36;
        $GLOBALS["Ox9250"]="T6xTex11";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        $T6xzACB=array();
        $T6xzACB['uniacid']=UNIACID;
        $T6xzACB['pid']=$AAA____AAA['id'];
        $T6xzACB['money']=$AAA__A__AA;
        $T6xzACB['each_money']=$AAA___AA_A;
        $T6xzACB['num']=$AAA___A_A_;
        $T6xzACB['abonus_num']=$AAA___A__A;
        $T6xzACB['createtime']=time();
        unset($T6xtICB);
        $T6xtICB=$T6xzACB;
        $AAA___AAA_=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_pabonus_goods_record")->insertGetId($AAA___AAA_);
        $AAA__A__A_=$T6xtICB;
        unset($T6xtICB);
        $T6xtICB=$AAA__A__A_;
        $AAA___AAA_['id']=$T6xtICB;
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($AAA___A___ as $AAA___A_AA=>$AAA___AA__){$T6xEc1[$AAA___A_AA]=$AAA___AA__;};
        $T6x1i=0;
        L6451:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $AAA___A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AAA___A_AA[$T6x1i];
            $AAA___A_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$AAA___A_AA];
            $AAA___AA__=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AAA___AA__['num'];
            $AAA___A_A_=$T6xtICB;
            $T6xvPCB=$AAA___A_A_*$AAA___AA_A;
            unset($T6xtICC);
            $T6xtICC=round($T6xvPCB,2);
            unset($T6xtICB);
            $T6xtICB=$T6xtICC;
            $AAA___AAAA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=User::setUserMoney($AAA___AA__['user_id'],$AAA___AAAA,1,50,"项目分红",$AAA___AAA_);
            $AAA__A____=$T6xtICB;
            $T6xU=empty($AAA__A____);
            if ($T6xU) {
                $T6xvPCB='【' . $AAA___AA__['user_id'];
                $T6xvPCC=$T6xvPCB . '】分红失败';
                $T6xCD=new \Exception($T6xvPCC);
                $T6xTex11=$T6xCD;
                goto L8291;
            }
            $T6xzAvPCB=array();
            $T6xzAvPCB['id']=$AAA___AA__['id'];
            Db::name("bbfx_pabonus_user")->where($T6xzAvPCB)->setInc("money",$AAA___AAAA);
            $T6x1i=$T6x1i+1;
            goto L6451;
        }
        Db::commit();
        goto L8920;
        L8291:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[36];
        $GLOBALS["Ox9250"]=$Ox9591[36];
        $GLOBALS["Ox9658"]=$Ox3350[36];
        $T6xCB=$T6xTex11 instanceof \Exception;
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=$T6xTex11;
            $AAA__A___A=$T6xtICB;
            unset($T6xTex11);
            Db::rollback();
            $T6xRtx11=__json(0,$AAA__A___A->getMessage());
            $T6xRtx11x=1;
        }
        L8920:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[36];
        $GLOBALS["Ox9250"]=$Ox9591[36];
        $GLOBALS["Ox9658"]=$Ox3350[36];
        $T6xU=isset($T6xRtx11x);
        if ($T6xU) {
            return $T6xRtx11;
        }
        $T6xU=isset($T6xTrx11);
        if ($T6xU) {
            throw $T6xTrx11;
        }
        $T6xU=isset($T6xTex11);
        if ($T6xU) {
            $T6xTex11x=1;
            throw $T6xTex11;
        }
        return __json(1,'操作成功');
}public static function jiesuanAbonusNum($AAA__AAAA_)
{
        $__xend_args=array($AAA__AAAA_)+func_get_args();
        $AAA__AAAA_=$__xend_args[0];
        unset($T6xtICB);
        $T6xtICB=self::getSet();
        $AAA__A_A__=$T6xtICB;
        $T6xCB=$AAA__A_A__['status']!=1;
        if ($T6xCB) {
            return __json(0,'未开启项目分红');
        }
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['is_pay']=1;
        $T6xzAvPCB['id']=$AAA__AAAA_;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_order")->where($T6xzAvPCB)->find();
        $AAA__A_A_A=$T6xtICB;
        $T6xU=empty($AAA__A_A_A);
        if ($T6xU) {
            return __json(0,'订单不存在');
        }
        unset($T6xtICB);
        $T6xtICB=User::getInfo($AAA__A_A_A['user_id']);
        $AAA__A_AA_=$T6xtICB;
        $T6xU=empty($AAA__A_AA_);
        if ($T6xU) {
            return __json(0,'用户信息错误');
        }
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_pabonus_goods")->where($T6xzAvPCB)->select();
        $AAA__A_AAA=$T6xtICB;
        $T6xU=empty($AAA__A_AAA);
        if ($T6xU) {
            return __json(0,'未配置项目');
        }
        unset($T6xtICB);
        $T6xtICB=array_skey($AAA__A_AAA,"goods_id");
        $AAA__A_AAA=$T6xtICB;
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['order_id']=$AAA__AAAA_;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_order_goods")->where($T6xzAvPCB)->select();
        $AAA__AA___=$T6xtICB;
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($AAA__AA___ as $AAA__AA__A=>$AAA__AA_A_){$T6xEc1[$AAA__AA__A]=$AAA__AA_A_;};
        $T6x1i=0;
        L12127:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $AAA__AA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$AAA__AA__A[$T6x1i];
            $AAA__AA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$AAA__AA__A];
            $AAA__AA_A_=$T6xtICB;
            $T6xCB=!empty($AAA__A_AAA[$AAA__AA_A_['goods_id']]);
            if ($T6xCB) {
                unset($T6xtICB);
                $T6xtICB=$AAA__A_AAA[$AAA__AA_A_['goods_id']]['id'];
                $AAA__AA_AA=$T6xtICB;
                $T6xzAvPCB=array();
                $T6xzAvPCB['uniacid']=UNIACID;
                $T6xzAvPCB['user_id']=$AAA__A_AA_['id'];
                $T6xzAvPCB['pid']=$AAA__AA_AA;
                unset($T6xtICB);
                $T6xtICB=Db::name("bbfx_pabonus_user")->where($T6xzAvPCB)->find();
                $AAA__AAA__=$T6xtICB;
                $T6xCB=!empty($AAA__AAA__);
                if ($T6xCB) {
                    $T6xzAvPCB=array();
                    $T6xzAvPCB['id']=$AAA__AAA__['id'];
                    Db::name("bbfx_pabonus_user")->where($T6xzAvPCB)->setInc("num",max(1,$AAA__AA_A_['total']));
                    goto L14341;
                }
                $T6xzACB=array();
                $T6xzACB['uniacid']=UNIACID;
                $T6xzACB['user_id']=$AAA__A_AA_['id'];
                $T6xzACB['pid']=$AAA__AA_AA;
                $T6xzACB['num']=max(1,$AAA__AA_A_['total']);
                $T6xzACB['createtime']=time();
                unset($T6xtICB);
                $T6xtICB=$T6xzACB;
                $AAA__AAA_A=$T6xtICB;
                Db::name("bbfx_pabonus_user")->insertGetId($AAA__AAA_A);
            }
            L14341:
            $T6x1i=$T6x1i+1;
            goto L12127;
        }
        return __json(1,'操作成功');
}
}
