<?php
// decompiled from Below.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Below extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($VbktIGT);
        $VbktIGT=$_W['base'];
        $A____AA__=$VbktIGT;
        if (empty($A____AA__)) {
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\Common::getConfig(true);
            $A____AA__=$VbktIGT;
        }
        if (!in_array('below',(array)$A____AA__['pay_plugin'])) {
            $VbkzAGT=array();
            return $VbkzAGT;
        }
        return ($A____AA__['fenxiao'] ?? null);
}public static function setCommission($A___AAAAA)
{
        $__xend_args=array($A___AAAAA)+func_get_args();
        $A___AAAAA=$__xend_args[0];
        $VbkBuEt20=array();
        $VbkBuEt20[]=13;
        $VbkBuEt20[]=18;
        $VbkBuEt20[]=11;
        $VbkBuEt20[]=12;
        $VbkBuEt20[]=9;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A____AA_A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A___AAAAA['uniacid'];
        $A____AAA_=$VbktIGT;
        $VbkGT=$A____AA_A['is_below']!=1;
        $VbkGV=(bool)$VbkGT;
        if (!$VbkGV) {
            $VbkGU=$A____AA_A['status']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        $VbkGX=(bool)$VbkGV;
        if (!$VbkGX) {
            $VbkGW=$A____AA_A['level']<=0;
            $VbkGX=(bool)$VbkGW;
        }
        $VbkGY=(bool)$VbkGX;
        if (!$VbkGY) {
            $VbkGY=(bool)empty($A____AA_A['below']);
        }
        if ($VbkGY) {
            return false;
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT['uniacid']=$A____AAA_;
        $VbkzAvPGT['order_id']=$A___AAAAA['order_id'];
        $VbkzAvPGT['og_id']=$A___AAAAA['id'];
        $VbkzAvPGT['money_type']=3;
        $VbkzAvPGT['type']=1;
        $VbkzAvPGT['order_type']=0;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->find();
        $A____AAAA=$VbktIGT;
        $VbkU=empty($A____AAAA);
        if ($VbkU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=$A____AAAA['money'];
        $A___A____=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A____AA_A['below'];
        $A___A___A=$VbktIGT;
        $VbkzAGT=array();
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A___A__A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A__AA=$VbktIGT;
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($A___A___A as $A___A_A__=>$A___A_A_A){$VbkEc1[$A___A_A__]=$A___A_A_A;};
        $Vbk1i=0;
        L3167:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A___A_A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A___A_A__[$Vbk1i];
            $A___A_A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A___A_A__];
            $A___A_A_A=$VbktIGT;
            $VbkGT=$A___A_A__==0;
            if (!($VbkGT)) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['uniacid']=$A____AAA_;
                $VbkzAvPGT['sup_uid']=$A____AAAA['user_id'];
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGT)->field("id,level,status,is_distributor,distributor_status")->select();
                $A___A__A_=$VbktIGT;
            } else {
                unset($VbktIGT);
                $VbktIGT=array_column($A___A__A_,'id');
                $A___A_AA_=$VbktIGT;
                $VbkzAvPvPGT=array();
                $VbkzAvPvPGT[]='in';
                $VbkzAvPvPGT[]=$A___A_AA_;
                $VbkzAvPGU=array();
                $VbkzAvPGU['uniacid']=$A____AAA_;
                $VbkzAvPGU['sup_uid']=$VbkzAvPvPGT;
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGU)->field("id,level,status,is_distributor,distributor_status")->select();
                $A___A__A_=$VbktIGT;
            }
            $VbkU=empty($A___A__A_);
            if ($VbkU) {
                $VbkGT=$A___A_A_A['money']/100;
                $VbkGU=$VbkGT*$A___A____;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AAA=$VbktIGT;
                $VbkOiRy66=5846;
                $VbkGT=$A___A_AAA>0;
                if ($VbkGT) {
                    $VbkOiRy66=$VbkBuEt20[3]*$VbkBuEt20[0];
                }
                $VbkGT=14*13;
                $VbkGU=$VbkGT-26;
                $VbkGV=$VbkOiRy66==$VbkGU;
                if(!($VbkGV))goto L14658;
                unset($VbktIGT);
                $VbktIGT=0;
                $A___AA___=$VbktIGT;
                unset($VbkEc2);
                $VbkEc2=array();
                foreach($A___A__A_ as $A___AA__A=>$A___AA_A_){$VbkEc2[$A___AA__A]=$A___AA_A_;};
                $Vbk2i=0;
                L6695:
                $VbkGT=$Vbk2i<count($VbkEc2);
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=array_keys($VbkEc2);
                    $A___AA__A=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$A___AA__A[$Vbk2i];
                    $A___AA__A=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbkEc2[$A___AA__A];
                    $A___AA_A_=$VbktIGT;
                    $VbkGT=$A___AA_A_['status']==1;
                    $VbkGV=(bool)$VbkGT;
                    if ($VbkGV) {
                        $VbkGU=$A___AA_A_['is_distributor']==1;
                        $VbkGV=(bool)$VbkGU;
                    }
                    $VbkGX=(bool)$VbkGV;
                    if ($VbkGX) {
                        $VbkGW=$A___AA_A_['distributor_status']==1;
                        $VbkGX=(bool)$VbkGW;
                    }
                    if ($VbkGX) {
                        $VbkoB3=$A___AA___;
                        $VbkoB4=$A___AA___+1;
                        unset($VbktIGT);
                        $VbktIGT=$VbkoB4;
                        $A___AA___=$VbktIGT;
                    }
                    $Vbk2i=$Vbk2i+1;
                    goto L6695;
                }
                $VbkGT=$A___AA___>0;
                if(!($VbkGT))goto L14658;
                $VbkvPGT=$A___A_AAA/$A___AA___;
                unset($VbktIGU);
                $VbktIGU=_number($VbkvPGT,1);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___AA_AA=$VbktIGT;
                $VbkGT=$A___A__AA+$A___A_AAA;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A__AA=$VbktIGT;
                $VbknWGT=$A___A__AA;
                unset($VbkEc3);
                $VbkEc3=array();
                foreach($A___A__A_ as $A___AA__A=>$A___AA_A_){$VbkEc3[$A___AA__A]=$A___AA_A_;};
                $Vbk3i=0;
                L9160:
                $VbkGT=$Vbk3i<count($VbkEc3);
                if(!($VbkGT))goto L14658;
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc3);
                $A___AA__A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A___AA__A[$Vbk3i];
                $A___AA__A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc3[$A___AA__A];
                $A___AA_A_=$VbktIGT;
                $VbkGT=$A___AA_A_['status']==1;
                $VbkGV=(bool)$VbkGT;
                if ($VbkGV) {
                    $VbkGU=$A___AA_A_['is_distributor']==1;
                    $VbkGV=(bool)$VbkGU;
                }
                $VbkGX=(bool)$VbkGV;
                if ($VbkGX) {
                    $VbkGW=$A___AA_A_['distributor_status']==1;
                    $VbkGX=(bool)$VbkGW;
                }
                if ($VbkGX) {
                    $VbkzAGT=array();
                    $VbkzAGT["uniacid"]=$A____AAA_;
                    $VbkzAGT["user_id"]=$A___AA_A_['id'];
                    $VbkzAGT["order_id"]=$A___AAAAA['order_id'];
                    $VbkzAGT["og_id"]=$A___AAAAA['id'];
                    $VbkzAGT["goods_id"]=$A___AAAAA['goods_id'];
                    $VbkzAGT["xd_uid"]=$A___AAAAA['user_id'];
                    $VbkzAGT["money"]=$A___AA_AA;
                    $VbkzAGT["type"]=27;
                    $VbkzAGT["level"]=$A___AA_A_['level'];
                    $VbkzAGT["is_daozhang"]=0;
                    $VbkzAGT["createtime"]=time();
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGT;
                    $A___AAA__=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=Fenxiao::is_existenceCommission($A___AAA__['order_id'],$A___AAA__['og_id'],$A___AAA__['type'],$A___AAA__['user_id']);
                    $A___AAA_A=$VbktIGT;
                    $VbkU=empty($A___AAA_A);
                    if(!($VbkU))goto L14588;
                    $VbkGiWq=isset($GLOBALS["Ox6070"]);
                    if ($VbkGiWq) {
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox6070"];
                        $Ox4215[67]=$VbktIGT;
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox9250"];
                        $Ox9591[67]=$VbktIGT;
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox9658"];
                        $Ox3350[67]=$VbktIGT;
                        goto L12537;
                    }
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox4215[67]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox9591[67]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox3350[67]=$VbktIGT;
                    L12537:
                    unset($VbktIGT);
                    $VbktIGT=1;
                    $Ox5140=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=67;
                    $GLOBALS["Ox6070"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT="VbkTex1w";
                    $GLOBALS["Ox9250"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT="0xT_____0";
                    $GLOBALS["Ox9658"]=$VbktIGT;
                    Db::name("bbfx_fenxiao_order")->insert($A___AAA__);
                    unset($Ox5140);
                    unset($VbktIGT);
                    $VbktIGT=$Ox4215[67];
                    $GLOBALS["Ox6070"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$Ox9591[67];
                    $GLOBALS["Ox9250"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$Ox3350[67];
                    $GLOBALS["Ox9658"]=$VbktIGT;
                    $VbkU=isset($VbkTrx1w);
                    if ($VbkU) {
                        throw $VbkTrx1w;
                    }
                    $VbkU=isset($VbkTex1w);
                    if(!($VbkU))goto L14588;
                    $VbkTex1wx=1;
                    throw $VbkTex1w;
                }
                L14588:
                $Vbk3i=$Vbk3i+1;
                goto L9160;
            }
            L14658:
            $Vbk1i=$Vbk1i+1;
            goto L3167;
        }
        $VbkOiRy133=5843;
        $VbkGT=$A___A__AA>0;
        if ($VbkGT) {
            $VbkOiRy133=$VbkBuEt20[3]*$VbkBuEt20[3];
        }
        $VbkGT=10*20;
        $VbkGU=$VbkGT-56;
        $VbkGV=$VbkOiRy133==$VbkGU;
        return;
}
}
