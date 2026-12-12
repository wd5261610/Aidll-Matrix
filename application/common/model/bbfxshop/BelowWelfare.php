<?php
// decompiled from BelowWelfare.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class BelowWelfare extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($E8itIDU);
        $E8itIDU=$_W['base'];
        $AA_AAA__A=$E8itIDU;
        if (empty($AA_AAA__A)) {
            unset($E8itIDU);
            $E8itIDU=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_AAA__A=$E8itIDU;
        }
        if (!in_array('below_welfare',(array)$AA_AAA__A['pay_plugin'])) {
            $E8izADU=array();
            return $E8izADU;
        }
        return ($AA_AAA__A['below_welfare'] ?? null);
}public static function setCommission($AAA__A_AA)
{
        $__xend_args=array($AAA__A_AA)+func_get_args();
        $AAA__A_AA=$__xend_args[0];
        $E8iBuEt35=array();
        $E8iBuEt35[]=9;
        $E8iBuEt35[]=20;
        $E8iBuEt35[]=16;
        $E8iBuEt35[]=18;
        $E8iBuEt35[]=16;
        unset($E8itIDU);
        $E8itIDU=self::getSet();
        $AA_AAA_A_=$E8itIDU;
        unset($E8itIDU);
        $E8itIDU=$AAA__A_AA['uniacid'];
        $AA_AAA_AA=$E8itIDU;
        $E8iDU=$AA_AAA_A_['status']!=1;
        if ($E8iDU) {
            return __json(0,'未开启奖项');
        }
        unset($E8itIDU);
        $E8itIDU=$AAA__A_AA['price'];
        $AA_AAAA__=$E8itIDU;
        unset($E8itIDU);
        $E8itIDU=$AA_AAA_A_['reward'];
        $AA_AAAA_A=$E8itIDU;
        $E8izADU=array();
        unset($E8itIDU);
        $E8itIDU=$E8izADU;
        $AA_AAAAA_=$E8itIDU;
        unset($E8itIDU);
        $E8itIDU=0;
        $AA_AAAAAA=$E8itIDU;
        unset($E8iEc1);
        $E8iEc1=array();
        foreach($AA_AAAA_A as $AAA______=>$AAA_____A){$E8iEc1[$AAA______]=$AAA_____A;};
        $E8i1i=0;
        L2097:
        $E8iDU=$E8i1i<count($E8iEc1);
        if ($E8iDU) {
            unset($E8itIDU);
            $E8itIDU=array_keys($E8iEc1);
            $AAA______=$E8itIDU;
            unset($E8itIDU);
            $E8itIDU=$AAA______[$E8i1i];
            $AAA______=$E8itIDU;
            unset($E8itIDU);
            $E8itIDU=$E8iEc1[$AAA______];
            $AAA_____A=$E8itIDU;
            $E8iDU=$AAA______==0;
            if ($E8iDU) {
                $E8izAvPDU=array();
                $E8izAvPDU['uniacid']=$AA_AAA_AA;
                $E8izAvPDU['sup_uid']=$AAA__A_AA['user_id'];
                unset($E8itIDU);
                $E8itIDU=Db::name("bbfx_user")->where($E8izAvPDU)->field("id,level,status,is_distributor,distributor_status")->select();
                $AA_AAAAA_=$E8itIDU;
            } else {
                unset($E8itIDU);
                $E8itIDU=array_column($AA_AAAAA_,'id');
                $AAA____A_=$E8itIDU;
                $E8izAvPvPDU=array();
                $E8izAvPvPDU[]='in';
                $E8izAvPvPDU[]=$AAA____A_;
                $E8izAvPDV=array();
                $E8izAvPDV['uniacid']=$AA_AAA_AA;
                $E8izAvPDV['sup_uid']=$E8izAvPvPDU;
                unset($E8itIDU);
                $E8itIDU=Db::name("bbfx_user")->where($E8izAvPDV)->field("id,level,status,is_distributor,distributor_status")->select();
                $AA_AAAAA_=$E8itIDU;
            }
            $E8iOiRy9=8000;
            $E8iU=empty($AA_AAAAA_);
            if ($E8iU) {
                $E8iOiRy9=$E8iBuEt35[1]*$E8iBuEt35[0];
            }
            $E8iDU=14*18;
            $E8iDV=$E8iDU-72;
            $E8iDW=$E8iOiRy9==$E8iDV;
            if(!($E8iDW))goto L4713;
            goto L13737;
            L4713:
            $E8iDU=$AAA_____A['money']/100;
            $E8iDV=$E8iDU*$AA_AAAA__;
            unset($E8itIDW);
            $E8itIDW=$E8iDV;
            unset($E8itIDU);
            $E8itIDU=$E8itIDW;
            $AAA____AA=$E8itIDU;
            $E8iDU=$AAA____AA>0;
            if ($E8iDU) {
                unset($E8itIDU);
                $E8itIDU=0;
                $AAA___A__=$E8itIDU;
                unset($E8iEc2);
                $E8iEc2=array();
                foreach($AA_AAAAA_ as $AAA___A_A=>$AAA___AA_){$E8iEc2[$AAA___A_A]=$AAA___AA_;};
                $E8i2i=0;
                L5617:
                $E8iDU=$E8i2i<count($E8iEc2);
                if ($E8iDU) {
                    unset($E8itIDU);
                    $E8itIDU=array_keys($E8iEc2);
                    $AAA___A_A=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=$AAA___A_A[$E8i2i];
                    $AAA___A_A=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=$E8iEc2[$AAA___A_A];
                    $AAA___AA_=$E8itIDU;
                    $E8iDU=$AAA___AA_['status']==1;
                    $E8iDW=(bool)$E8iDU;
                    if ($E8iDW) {
                        $E8iDV=$AAA___AA_['is_distributor']==1;
                        $E8iDW=(bool)$E8iDV;
                    }
                    $E8iDY=(bool)$E8iDW;
                    if ($E8iDY) {
                        $E8iDX=$AAA___AA_['distributor_status']==1;
                        $E8iDY=(bool)$E8iDX;
                    }
                    if ($E8iDY) {
                        $E8ioB10=$AAA___A__;
                        $E8ioB11=$AAA___A__+1;
                        unset($E8itIDU);
                        $E8itIDU=$E8ioB11;
                        $AAA___A__=$E8itIDU;
                    }
                    $E8i2i=$E8i2i+1;
                    goto L5617;
                }
                $E8iDU=$AAA___A__>0;
                if(!($E8iDU))goto L13691;
                $E8ivPDU=$AAA____AA/$AAA___A__;
                unset($E8itIDV);
                $E8itIDV=_number($E8ivPDU,1);
                unset($E8itIDU);
                $E8itIDU=$E8itIDV;
                $AAA___AAA=$E8itIDU;
                $E8iDU=$AA_AAAAAA+$AAA____AA;
                unset($E8itIDV);
                $E8itIDV=$E8iDU;
                unset($E8itIDU);
                $E8itIDU=$E8itIDV;
                $AA_AAAAAA=$E8itIDU;
                $E8inWDU=$AA_AAAAAA;
                unset($E8iEc3);
                $E8iEc3=array();
                foreach($AA_AAAAA_ as $AAA___A_A=>$AAA___AA_){$E8iEc3[$AAA___A_A]=$AAA___AA_;};
                $E8i3i=0;
                L8085:
                $E8iDU=$E8i3i<count($E8iEc3);
                if(!($E8iDU))goto L13691;
                unset($E8itIDU);
                $E8itIDU=array_keys($E8iEc3);
                $AAA___A_A=$E8itIDU;
                unset($E8itIDU);
                $E8itIDU=$AAA___A_A[$E8i3i];
                $AAA___A_A=$E8itIDU;
                unset($E8itIDU);
                $E8itIDU=$E8iEc3[$AAA___A_A];
                $AAA___AA_=$E8itIDU;
                $E8iDU=$AAA___AA_['status']==1;
                $E8iDW=(bool)$E8iDU;
                if ($E8iDW) {
                    $E8iDV=$AAA___AA_['is_distributor']==1;
                    $E8iDW=(bool)$E8iDV;
                }
                $E8iDY=(bool)$E8iDW;
                if ($E8iDY) {
                    $E8iDX=$AAA___AA_['distributor_status']==1;
                    $E8iDY=(bool)$E8iDX;
                }
                if ($E8iDY) {
                    $E8ivPDU=$AAA______+1;
                    $E8izADU=array();
                    $E8izADU["uniacid"]=$AA_AAA_AA;
                    $E8izADU["user_id"]=$AAA___AA_['id'];
                    $E8izADU["order_id"]=$AAA__A_AA['order_id'];
                    $E8izADU["og_id"]=$AAA__A_AA['id'];
                    $E8izADU["goods_id"]=$AAA__A_AA['goods_id'];
                    $E8izADU["xd_uid"]=$AAA__A_AA['user_id'];
                    $E8izADU["money"]=$AAA___AAA;
                    $E8izADU["type"]=44;
                    $E8izADU["level"]=$AAA___AA_['level'];
                    $E8izADU["is_daozhang"]=0;
                    $E8izADU["extend"]=$E8ivPDU;
                    $E8izADU["createtime"]=time();
                    unset($E8itIDV);
                    $E8itIDV=$E8izADU;
                    unset($E8itIDU);
                    $E8itIDU=$E8itIDV;
                    $AAA__A___=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=Fenxiao::is_existenceCommission($AAA__A___['order_id'],$AAA__A___['og_id'],$AAA__A___['type'],$AAA__A___['user_id']);
                    $AAA__A__A=$E8itIDU;
                    $E8iU=empty($AAA__A__A);
                    if(!($E8iU))goto L13621;
                    $E8iGiWq=isset($GLOBALS["Ox6070"]);
                    if ($E8iGiWq) {
                        unset($E8itIDU);
                        $E8itIDU=$GLOBALS["Ox6070"];
                        $Ox4215[57]=$E8itIDU;
                        unset($E8itIDU);
                        $E8itIDU=$GLOBALS["Ox9250"];
                        $Ox9591[57]=$E8itIDU;
                        unset($E8itIDU);
                        $E8itIDU=$GLOBALS["Ox9658"];
                        $Ox3350[57]=$E8itIDU;
                        goto L11570;
                    }
                    unset($E8itIDU);
                    $E8itIDU=null;
                    $Ox4215[57]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=null;
                    $Ox9591[57]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=null;
                    $Ox3350[57]=$E8itIDU;
                    L11570:
                    unset($E8itIDU);
                    $E8itIDU=1;
                    $Ox5140=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=57;
                    $GLOBALS["Ox6070"]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU="E8iTex1m";
                    $GLOBALS["Ox9250"]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU="0xT_____0";
                    $GLOBALS["Ox9658"]=$E8itIDU;
                    Db::name("bbfx_fenxiao_order")->insert($AAA__A___);
                    unset($Ox5140);
                    unset($E8itIDU);
                    $E8itIDU=$Ox4215[57];
                    $GLOBALS["Ox6070"]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=$Ox9591[57];
                    $GLOBALS["Ox9250"]=$E8itIDU;
                    unset($E8itIDU);
                    $E8itIDU=$Ox3350[57];
                    $GLOBALS["Ox9658"]=$E8itIDU;
                    $E8iU=isset($E8iTrx1m);
                    if ($E8iU) {
                        throw $E8iTrx1m;
                    }
                    $E8iU=isset($E8iTex1m);
                    if(!($E8iU))goto L13621;
                    $E8iTex1mx=1;
                    throw $E8iTex1m;
                }
                L13621:
                $E8i3i=$E8i3i+1;
                goto L8085;
            }
            L13691:
            $E8i1i=$E8i1i+1;
            goto L2097;
        }
        L13737:
        return;
}
}
