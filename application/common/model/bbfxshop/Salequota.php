<?php
// decompiled from Salequota.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Salequota extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($LadtIFN);
        $LadtIFN=$_W['base'];
        $AA_____=$LadtIFN;
        if (empty($AA_____)) {
            unset($LadtIFN);
            $LadtIFN=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_____=$LadtIFN;
        }
        if (!in_array('salequota',(array)$AA_____['pay_plugin'])) {
            $LadzAFN=array();
            return $LadzAFN;
        }
        return ($AA_____['salequota'] ?? null);
}public static function settlement($AAAA_AA)
{
        $__xend_args=array($AAAA_AA)+func_get_args();
        $AAAA_AA=$__xend_args[0];
        $LadBuEt11=array();
        $LadBuEt11[]=3;
        $LadBuEt11[]=6;
        $LadBuEt11[]=9;
        $LadBuEt11[]=10;
        $LadBuEt11[]=8;
        unset($LadtIFN);
        $LadtIFN=self::getSet();
        $AA____A=$LadtIFN;
        $LadFN=$AA____A['status']!=1;
        if ($LadFN) {
            return __json(0,'未开启功能');
        }
        $LadFN=$AA____A['level']==-1;
        if ($LadFN) {
            return __json(0,'未设置开启等级');
        }
        $LadzAvPFN=array();
        $LadzAvPFN["id"]=$AAAA_AA;
        $LadzAvPFN['mid']=0;
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_order")->where($LadzAvPFN)->find();
        $AA___A_=$LadtIFN;
        $LadU=empty($AA___A_);
        if ($LadU) {
            return __json(0,'订单不存在');
        }
        $LadFN=$AA___A_['is_pay']!=1;
        if ($LadFN) {
            return __json(0,'订单未支付');
        }
        $LadOiRy13=1008;
        $LadzAvPFN=array();
        $LadzAvPFN[]=0;
        $LadzAvPFN[]=1;
        $LadU=in_array($AA___A_['refund_status'],$LadzAvPFN);
        if ($LadU) {
            $LadOiRy13=$LadBuEt11[3]*$LadBuEt11[2];
        }
        $LadFN=11*3;
        $LadFO=$LadFN+57;
        $LadFP=$LadOiRy13==$LadFO;
        if ($LadFP) {
            return __json(0,'订单已申请售后');
        }
        unset($LadtIFN);
        $LadtIFN=$AA____A['stock'];
        $AA___AA=$LadtIFN;
        $LadU=empty($AA___AA);
        if ($LadU) {
            return __json(0,'未设置库存设置');
        }
        unset($LadtIFN);
        $LadtIFN=User::getInfo($AA___A_['user_id']);
        $AA__A__=$LadtIFN;
        $LadU=empty($AA__A__);
        if ($LadU) {
            return __json(0,'用户不存在');
        }
        unset($LadtIFN);
        $LadtIFN=false;
        $AA__A_A=$LadtIFN;
        unset($LadtIFN);
        $LadtIFN=\app\common\model\bbfxshop\FenxiaoLevel::getLevels(1);
        $AA__AA_=$LadtIFN;
        $LadFO=(bool)in_array($AA__A__['level'],$AA____A['level']);
        if ($LadFO) {
            $LadFN=$AA__A__['is_distributor']==1;
            $LadFO=(bool)$LadFN;
        }
        $LadFQ=(bool)$LadFO;
        if ($LadFQ) {
            $LadFP=$AA__A__['distributor_status']==1;
            $LadFQ=(bool)$LadFP;
        }
        if ($LadFQ) {
            unset($LadtIFN);
            $LadtIFN=true;
            $AA__A_A=$LadtIFN;
        }
        $LadzAvPFN=array();
        $LadzAvPFN["order_id"]=$AAAA_AA;
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_order_goods")->where($LadzAvPFN)->select();
        $AA__AAA=$LadtIFN;
        unset($LadtIFN);
        $LadtIFN=false;
        $AA_A___=$LadtIFN;
        unset($LadEc1);
        $LadEc1=array();
        foreach($AA__AAA as $AA_A__A){$LadEc1[]=$AA_A__A;};
        $Lad1i=0;
        L5008:
        $LadFN=$Lad1i<count($LadEc1);
        if ($LadFN) {
            $Lad1Key=array_keys($LadEc1);
            $Lad1Key=$Lad1Key[$Lad1i];
            unset($LadtIFN);
            $LadtIFN=$LadEc1[$Lad1Key];
            $AA_A__A=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=iunserializer($AA_A__A['goods_info']);
            $AA_A_A_=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=iunserializer($AA_A_A_['plugin']);
            $AA_A_AA=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=max(1,intval($AA_A__A['total']));
            $AA_AA__=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$AA_A_AA['salequota']['stock'];
            $AA_AA_A=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=intval($AA_A_AA['salequota']['chuku_status']);
            $AA_AAA_=$LadtIFN;
            $LadFN=$AA_A_AA['salequota']['status']==1;
            $LadFP=(bool)$LadFN;
            if ($LadFP) {
                $LadFO=!empty($AA_AA_A);
                $LadFP=(bool)$LadFO;
            }
            if ($LadFP) {
                unset($LadEc2);
                $LadEc2=array();
                foreach($AA___AA as $AA_AAAA=>$AAA____){$LadEc2[$AA_AAAA]=$AAA____;};
                $Lad2i=0;
                L6836:
                $LadFN=$Lad2i<count($LadEc2);
                if(!($LadFN))goto L14681;
                unset($LadtIFN);
                $LadtIFN=array_keys($LadEc2);
                $AA_AAAA=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$AA_AAAA[$Lad2i];
                $AA_AAAA=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$LadEc2[$AA_AAAA];
                $AAA____=$LadtIFN;
                $LadzAFN=array();
                unset($LadsNFN);
                $LadU=isset($AA_AA_A[$AA_AAAA]);
                if ($LadU) {
                    $LadsNFN=$AA_AA_A[$AA_AAAA];
                    goto L8053;
                }
                $LadU=isset($LadzAFN);
                if ($LadU) {
                    $LadsNFN=$LadzAFN;
                }
                L8053:
                unset($LadtIFO);
                $LadtIFO=$LadsNFN;
                unset($LadtIFN);
                $LadtIFN=$LadtIFO;
                $AAA___A=$LadtIFN;
                $LadFN=max(0,$AAA___A['value'])*$AA_AA__;
                unset($LadtIFO);
                $LadtIFO=$LadFN;
                unset($LadtIFN);
                $LadtIFN=$LadtIFO;
                $AAA__A_=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=round($AAA____['reward'],2);
                $AAA__AA=$LadtIFN;
                $LadFN=$AAA__A_>0;
                if ($LadFN) {
                    unset($LadtIFN);
                    $LadtIFN=$AA__A_A;
                    $AAA_A__=$LadtIFN;
                    unset($LadtIFN);
                    $LadtIFN=$AA__A__['sup_uid'];
                    $AAA_A_A=$LadtIFN;
                    $LadFO=(bool)$AA__A_A;
                    if ($LadFO) {
                        $LadFN=$AA_AAA_==1;
                        $LadFO=(bool)$LadFN;
                    }
                    if ($LadFO) {
                        unset($LadtIFN);
                        $LadtIFN=false;
                        $AAA_A__=$LadtIFN;
                        unset($LadtIFN);
                        $LadtIFN=$AA__A__['id'];
                        $AAA_A_A=$LadtIFN;
                    }
                    if ($AAA_A__) {
                        $LadzAvPFN=array();
                        $LadzAvPFN['user_id']=$AA___A_['user_id'];
                        $LadzAvPFN['type']=$AA_AAAA;
                        $LadzAvPFN['item_type']=1;
                        $LadzAvPFN['item_id']=$AA_A__A['id'];
                        unset($LadtIFN);
                        $LadtIFN=Db::name("bbfx_salequota_user_stock_log")->where($LadzAvPFN)->find();
                        $AAA_AA_=$LadtIFN;
                        if (empty($AAA_AA_)) {
                            self::setStock($AA___A_['user_id'],$AAA__A_,$AA_AAAA,1,"下单入库",$AA_A__A);
                        }
                        unset($LadtIFN);
                        $LadtIFN=true;
                        $AA_A___=$LadtIFN;
                        goto L14623;
                    }
                    unset($LadtIFN);
                    $LadtIFN=$AA____A['level'];
                    $AAA_AAA=$LadtIFN;
                    $LadzAvPFN=array();
                    $LadzAvPFN['uniacid']=$AA___A_['uniacid'];
                    $LadzAvPFN['type']=$AA_AAAA;
                    $LadzAvPFN['item_type']=2;
                    $LadzAvPFN['item_id']=$AA_A__A['id'];
                    unset($LadtIFN);
                    $LadtIFN=Db::name("bbfx_salequota_user_stock_log")->where($LadzAvPFN)->find();
                    $AAA_AA_=$LadtIFN;
                    $LadU=empty($AAA_AA_);
                    if(!($LadU))goto L14623;
                    L11440:
                    $LadU=true;
                    if(!($LadU))goto L14623;
                    unset($LadtIFN);
                    $LadtIFN=self::getSupUser($AAA_A_A,$AA_AAAA,$AAA_AAA,$AA__AA_);
                    $AAAA___=$LadtIFN;
                    $LadFN=!empty($AAAA___);
                    if(!($LadFN))goto L14623;
                    unset($LadtIFN);
                    $LadtIFN=$AAAA___['stock'];
                    $AAAA__A=$LadtIFN;
                    $LadFN=$AAAA__A>=$AAA__A_;
                    if ($LadFN) {
                        $LadvPFN=-1*$AAA__A_;
                        self::setStock($AAAA___['user_id'],$LadvPFN,$AA_AAAA,2,"销售出库",$AA_A__A);
                        self::associationStock($AAAA___,$AAA__A_,$AA_AAAA,$AA_A__A);
                        $LadvPFN=$AAA__AA*$AAA__A_;
                        unset($LadtIFO);
                        $LadtIFO=round($LadvPFN,2);
                        unset($LadtIFN);
                        $LadtIFN=$LadtIFO;
                        $AAAA_A_=$LadtIFN;
                        $LadFN=$AAAA_A_>0;
                        if(!($LadFN))goto L14623;
                        self::setReward($AAAA___['user_id'],$AAAA_A_,$AA_AAAA,$AA_A__A);
                        goto L14623;
                    }
                    $LadFN=$AAA__A_-$AAAA__A;
                    unset($LadtIFO);
                    $LadtIFO=$LadFN;
                    unset($LadtIFN);
                    $LadtIFN=$LadtIFO;
                    $AAA__A_=$LadtIFN;
                    $LadvPFN=-1*$AAAA__A;
                    self::setStock($AAAA___['user_id'],$LadvPFN,$AA_AAAA,2,"销售出库",$AA_A__A);
                    self::associationStock($AAAA___,$AAAA__A,$AA_AAAA,$AA_A__A);
                    $LadvPFN=$AAA__AA*$AAAA__A;
                    unset($LadtIFO);
                    $LadtIFO=round($LadvPFN,2);
                    unset($LadtIFN);
                    $LadtIFN=$LadtIFO;
                    $AAAA_A_=$LadtIFN;
                    $LadFN=$AAAA_A_>0;
                    if ($LadFN) {
                        self::setReward($AAAA___['user_id'],$AAAA_A_,$AA_AAAA,$AA_A__A);
                    }
                    unset($LadtIFN);
                    $LadtIFN=$AAAA___['sup_uid'];
                    $AAA_A_A=$LadtIFN;
                    unset($LadtIFN);
                    $LadtIFN=$AAAA___['level'];
                    $AAA_AAA=$LadtIFN;
                    goto L11440;
                }
                L14623:
                $Lad2i=$Lad2i+1;
                goto L6836;
            }
            L14681:
            $Lad1i=$Lad1i+1;
            goto L5008;
        }
        if ($AA_A___) {
            $LadzAvPFN=array();
            $LadzAvPFN['id']=$AA___A_['id'];
            $LadzAvPFO=array();
            $LadzAvPFO['order_source']=9;
            Db::name("bbfx_order")->where($LadzAvPFN)->update($LadzAvPFO);
            return __json(1,'操作成功');
        }
        return __json(0,'操作失败');
}public static function setReward($A______A,$A_____A_,$A_____AA,$A____A__)
{
        $__xend_args=array($A______A,$A_____A_,$A_____AA,$A____A__)+func_get_args();
        $A______A=$__xend_args[0];
        $A_____A_=$__xend_args[1];
        $A_____AA=$__xend_args[2];
        $A____A__=$__xend_args[3];
        unset($LadtIFN);
        $LadtIFN=User::getInfo($A______A);
        $AAAAA__=$LadtIFN;
        $LadU=empty($AAAAA__);
        if ($LadU) {
            return __json(0,'用户不存在');
        }
        $LadzAFN=array();
        $LadzAFN["uniacid"]=UNIACID;
        $LadzAFN["user_id"]=$AAAAA__['id'];
        $LadzAFN["order_id"]=$A____A__['order_id'];
        $LadzAFN["og_id"]=$A____A__['id'];
        $LadzAFN["goods_id"]=$A____A__['goods_id'];
        $LadzAFN["xd_uid"]=$A____A__['user_id'];
        $LadzAFN["money"]=$A_____A_;
        $LadzAFN["type"]=57;
        $LadzAFN["level"]=$AAAAA__['level'];
        $LadzAFN["status"]=0;
        $LadzAFN["is_daozhang"]=0;
        $LadzAFN["extend"]=$A_____AA;
        $LadzAFN["createtime"]=time();
        unset($LadtIFN);
        $LadtIFN=$LadzAFN;
        $AAAAA_A=$LadtIFN;
        $LadzAvPFN=array();
        $LadzAvPFN["order_id"]=$AAAAA_A['order_id'];
        $LadzAvPFN["og_id"]=$AAAAA_A['og_id'];
        $LadzAvPFN["type"]=$AAAAA_A['type'];
        $LadzAvPFN["user_id"]=$AAAAA_A['user_id'];
        $LadzAvPFN["extend"]=$AAAAA_A['extend'];
        unset($LadtIFN);
        $LadtIFN=Fenxiao::is_existenceCommission1($LadzAvPFN);
        $AAAAAA_=$LadtIFN;
        $LadU=empty($AAAAAA_);
        if ($LadU) {
            if (isset($GLOBALS["Ox6070"])) {
                unset($LadtIFN);
                $LadtIFN=$GLOBALS["Ox6070"];
                $Ox4215[290]=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$GLOBALS["Ox9250"];
                $Ox9591[290]=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$GLOBALS["Ox9658"];
                $Ox3350[290]=$LadtIFN;
                goto L17675;
            }
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox4215[290]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox9591[290]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox3350[290]=$LadtIFN;
            L17675:
            unset($LadtIFN);
            $LadtIFN=1;
            $Ox5140=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=290;
            $GLOBALS["Ox6070"]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN="LadTex8a";
            $GLOBALS["Ox9250"]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN="0xT_____0";
            $GLOBALS["Ox9658"]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_fenxiao_order")->insertGetId($AAAAA_A);
            $AAAAAAA=$LadtIFN;
            unset($Ox5140);
            unset($LadtIFN);
            $LadtIFN=$Ox4215[290];
            $GLOBALS["Ox6070"]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$Ox9591[290];
            $GLOBALS["Ox9250"]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$Ox3350[290];
            $GLOBALS["Ox9658"]=$LadtIFN;
            $LadU=isset($LadTrx8a);
            if ($LadU) {
                throw $LadTrx8a;
            }
            $LadU=isset($LadTex8a);
            if(!($LadU))goto L19172;
            $LadTex8ax=1;
            throw $LadTex8a;
        }
        L19172:
        return __json(1,'操作成功');
}public static function getUserStock($A___A_A_)
{
        $__xend_args=array($A___A_A_)+func_get_args();
        $A___A_A_=$__xend_args[0];
        unset($LadtIFN);
        $LadtIFN=self::getSet();
        $A____A_A=$LadtIFN;
        $LadFN=$A____A_A['status']!=1;
        if ($LadFN) {
            return __json(0,'未开启销售配额');
        }
        unset($LadtIFN);
        $LadtIFN=$A____A_A['stock'];
        $A____AA_=$LadtIFN;
        $LadU=empty($A____AA_);
        if ($LadU) {
            return __json(0,'未设置库存设置');
        }
        unset($LadEc1);
        $LadEc1=array();
        foreach($A____AA_ as $A____AAA=>&$A___A___){$LadEc1[$A____AAA]=&$A___A___;};
        $LadU=is_array($A____AA_);
        if ($LadU) {
            unset($LadtIFN);
            $LadtIFN=&$LadEc1;
            $A____AA_=&$LadtIFN;
        }
        $Lad1i=0;
        L20664:
        $LadFN=$Lad1i<count($LadEc1);
        if ($LadFN) {
            unset($LadtIFN);
            $LadtIFN=array_keys($LadEc1);
            $A____AAA=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$A____AAA[$Lad1i];
            $A____AAA=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=&$LadEc1[$A____AAA];
            $A___A___=&$LadtIFN;
            $LadzAvPFN=array();
            $LadzAvPFN['uniacid']=UNIACID;
            $LadzAvPFN['user_id']=$A___A_A_;
            $LadzAvPFN['type']=$A____AAA;
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->find();
            $A___A__A=$LadtIFN;
            $LadFN=!empty($A___A__A);
            if ($LadFN) {
                unset($LadtIFN);
                $LadtIFN=$A___A__A['stock'];
                $A___A___['stock']=$LadtIFN;
            } else {
                unset($LadtIFN);
                $LadtIFN=0;
                $A___A___['stock']=$LadtIFN;
            }
            $Lad1i=$Lad1i+1;
            goto L20664;
        }
        unset($A___A___);
        return __json(1,'操作成功',$A____AA_);
}public static function associationStock($A__A_A_A,$A__A_AA_,$A__A_AAA,$A__AA___)
{
        $__xend_args=array($A__A_A_A,$A__A_AA_,$A__A_AAA,$A__AA___)+func_get_args();
        $A__A_A_A=$__xend_args[0];
        $A__A_AA_=$__xend_args[1];
        $A__A_AAA=$__xend_args[2];
        $A__AA___=$__xend_args[3];
        unset($LadtIFN);
        $LadtIFN=self::getSet();
        $A___A_AA=$LadtIFN;
        unset($LadtIFN);
        $LadtIFN=$A___A_AA['association_stock'];
        $A___AA__=$LadtIFN;
        if (empty($A___AA__)) {
            return __json(0,'未设置关联库存');
        }
        unset($LadEc1);
        $LadEc1=array();
        foreach($A___AA__ as $A___AA_A=>$A___AAA_){$LadEc1[$A___AA_A]=$A___AAA_;};
        $Lad1i=0;
        L23448:
        $LadFN=$Lad1i<count($LadEc1);
        if ($LadFN) {
            unset($LadtIFN);
            $LadtIFN=array_keys($LadEc1);
            $A___AA_A=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$A___AA_A[$Lad1i];
            $A___AA_A=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$LadEc1[$A___AA_A];
            $A___AAA_=$LadtIFN;
            $LadFN=(string)$A___AAA_['stock'];
            unset($LadtIFO);
            $LadtIFO=$LadFN;
            unset($LadtIFN);
            $LadtIFN=$LadtIFO;
            $A___AAAA=$LadtIFN;
            $LadFN=(string)$A__A_AAA;
            $LadFO=$A___AAAA===$LadFN;
            if ($LadFO) {
                unset($LadtIFN);
                $LadtIFN=$A___AAA_['goal'];
                $A__A____=$LadtIFN;
                $LadFN=intval($A___AAA_['deduct_stock'])*$A__A_AA_;
                unset($LadtIFO);
                $LadtIFO=$LadFN;
                unset($LadtIFN);
                $LadtIFN=$LadtIFO;
                $A__A___A=$LadtIFN;
                $LadFN=$A__A___A>0;
                if(!($LadFN))goto L27353;
                unset($LadEc2);
                $LadEc2=array();
                foreach($A__A____ as $A__A__A_=>$A__A__AA){$LadEc2[$A__A__A_]=$A__A__AA;};
                $Lad2i=0;
                L25284:
                $LadFN=$Lad2i<count($LadEc2);
                if(!($LadFN))goto L27353;
                unset($LadtIFN);
                $LadtIFN=array_keys($LadEc2);
                $A__A__A_=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$A__A__A_[$Lad2i];
                $A__A__A_=$LadtIFN;
                unset($LadtIFN);
                $LadtIFN=$LadEc2[$A__A__A_];
                $A__A__AA=$LadtIFN;
                $LadzAvPFN=array();
                $LadzAvPFN['uniacid']=UNIACID;
                $LadzAvPFN['user_id']=$A__A_A_A['user_id'];
                $LadzAvPFN['type']=$A__A__AA;
                unset($LadtIFN);
                $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->find();
                $A__A_A__=$LadtIFN;
                $LadFN=!empty($A__A_A__);
                if ($LadFN) {
                    $LadFN=$A__A_A__['stock']>=$A__A___A;
                    if ($LadFN) {
                        $LadvPFN=-1*$A__A___A;
                        self::setStock($A__A_A_A['user_id'],$LadvPFN,$A__A__AA,3,"销售出库",$A__AA___);
                        goto L27283;
                    }
                    $LadFN=$A__A_A__['stock']>0;
                    if(!($LadFN))goto L27283;
                    $LadvPFN=-1*$A__A_A__['stock'];
                    self::setStock($A__A_A_A['user_id'],$LadvPFN,$A__A__AA,3,"销售出库",$A__AA___);
                }
                L27283:
                $Lad2i=$Lad2i+1;
                goto L25284;
            }
            L27353:
            $Lad1i=$Lad1i+1;
            goto L23448;
        }
        return __json(1,'操作成功');
}public static function getSupUser($A__AAA__,$A__AAA_A,$A__AAAA_,$A__AAAAA)
{
        $__xend_args=array($A__AAA__,$A__AAA_A,$A__AAAA_,$A__AAAAA)+func_get_args();
        $A__AAA__=$__xend_args[0];
        $A__AAA_A=$__xend_args[1];
        $A__AAAA_=$__xend_args[2];
        $A__AAAAA=$__xend_args[3];
        unset($LadtIFN);
        $LadtIFN=self::getSet();
        $A__AA__A=$LadtIFN;
        $LadzAvPFN=array();
        $LadzAvPFN['uniacid']=UNIACID;
        $LadzAvPFN['id']=$A__AAA__;
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_user")->where($LadzAvPFN)->field("id,sup_uid,level,is_distributor,distributor_status")->find();
        $A__AA_A_=$LadtIFN;
        if (empty($A__AA_A_)) {
            return false;
        }
        $LadFN=$A__AA_A_['is_distributor']==1;
        $LadFP=(bool)$LadFN;
        if ($LadFP) {
            $LadFO=$A__AA_A_['distributor_status']==1;
            $LadFP=(bool)$LadFO;
        }
        $LadFQ=(bool)$LadFP;
        if ($LadFQ) {
            $LadFQ=(bool)in_array($A__AA_A_['level'],$A__AA__A['level']);
        }
        if ($LadFQ) {
            $LadzAvPFN=array();
            $LadzAvPFN['uniacid']=UNIACID;
            $LadzAvPFN['user_id']=$A__AAA__;
            $LadzAvPFN['type']=$A__AAA_A;
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->find();
            $A__AA_AA=$LadtIFN;
            $LadFN=!empty($A__AA_AA);
            $LadFP=(bool)$LadFN;
            if ($LadFP) {
                $LadFO=$A__AA_AA['stock']>0;
                $LadFP=(bool)$LadFO;
            }
            if(!($LadFP))goto L29657;
            unset($LadtIFN);
            $LadtIFN=$A__AA_A_['sup_uid'];
            $A__AA_AA['sup_uid']=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$A__AA_A_['level'];
            $A__AA_AA['level']=$LadtIFN;
            return $A__AA_AA;
        }
        L29657:
        $LadFN=$A__AA_A_['sup_uid']<=0;
        if ($LadFN) {
            return false;
        }
        $LadGiWg=self::getSupUser($A__AA_A_['sup_uid'],$A__AAA_A,$A__AAAA_,$A__AAAAA);
        return $LadGiWg;
}public static function setStock($A_A_A_A_,$A_A_A_AA,$A_A_AA__,$A_A_AA_A,$A_A_AAA_,$A_A_AAAA=[])
{
        $__xend_args=array($A_A_A_A_,$A_A_A_AA,$A_A_AA__,$A_A_AA_A,$A_A_AAA_,$A_A_AAAA)+func_get_args();
        $A_A_A_A_=$__xend_args[0];
        $A_A_A_AA=$__xend_args[1];
        $A_A_AA__=$__xend_args[2];
        $A_A_AA_A=$__xend_args[3];
        $A_A_AAA_=$__xend_args[4];
        $A_A_AAAA=$__xend_args[5];
        $LadBuEt16=array();
        $LadBuEt16[]=12;
        $LadBuEt16[]=13;
        $LadBuEt16[]=13;
        $LadBuEt16[]=3;
        $LadBuEt16[]=14;
        $LadGiWq=isset($GLOBALS["Ox6070"]);
        if ($LadGiWq) {
            unset($LadtIFN);
            $LadtIFN=$GLOBALS["Ox6070"];
            $Ox4215[467]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$GLOBALS["Ox9250"];
            $Ox9591[467]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$GLOBALS["Ox9658"];
            $Ox3350[467]=$LadtIFN;
        } else {
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox4215[467]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox9591[467]=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=null;
            $Ox3350[467]=$LadtIFN;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=467;
        $GLOBALS["Ox9250"]="LadTexdc";
        $GLOBALS["Ox9658"]="0xT_____1";
        Db::startTrans();
        $LadzAvPFN=array();
        $LadzAvPFN['uniacid']=UNIACID;
        $LadzAvPFN['user_id']=$A_A_A_A_;
        $LadzAvPFN['type']=$A_A_AA__;
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->find();
        $A_A_____=$LadtIFN;
        $LadU=empty($A_A_____);
        if ($LadU) {
            $LadzAFN=array();
            $LadzAFN['uniacid']=UNIACID;
            $LadzAFN['user_id']=$A_A_A_A_;
            $LadzAFN['type']=$A_A_AA__;
            $LadzAFN['stock']=0;
            $LadzAFN['createtime']=time();
            unset($LadtIFN);
            $LadtIFN=$LadzAFN;
            $A_A_____=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_salequota_user_stock")->insertGetId($A_A_____);
            $A_A____A=$LadtIFN;
            unset($LadtIFN);
            $LadtIFN=$A_A____A;
            $A_A_____['id']=$LadtIFN;
        }
        $LadOiRy226=2748;
        $LadFN=$A_A_A_AA>0;
        if ($LadFN) {
            $LadOiRy226=$LadBuEt16[4]*$LadBuEt16[1];
            goto L32657;
        }
        $LadOiRy226=$LadBuEt16[1]*$LadBuEt16[4];
        $LadOiRy226=1384+$LadOiRy226;
        L32657:
        $LadFN=13*12;
        $LadFO=$LadFN+26;
        $LadFP=$LadOiRy226==$LadFO;
        if ($LadFP) {
            $LadzAvPFN=array();
            $LadzAvPFN['id']=$A_A_____['id'];
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->setInc('stock',$A_A_A_AA);
            $A_A___A_=$LadtIFN;
            goto L33403;
        }
        $LadFN=11*3;
        $LadFO=$LadFN+1533;
        $LadFP=$LadOiRy226==$LadFO;
        if ($LadFP) {
            unset($LadtIFN);
            $LadtIFN=abs($A_A_A_AA);
            $A_A___AA=$LadtIFN;
            $LadzAvPFN=array();
            $LadzAvPFN['id']=$A_A_____['id'];
            unset($LadtIFN);
            $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->setDec('stock',$A_A___AA);
            $A_A___A_=$LadtIFN;
        }
        L33403:
        $LadU=empty($A_A___A_);
        if ($LadU) {
            $LadFN=new \Exception("变动库存失败");
            $LadTexdc=$LadFN;
            goto L35279;
        }
        $LadzAvPFN=array();
        $LadzAvPFN['uniacid']=UNIACID;
        $LadzAvPFN['user_id']=$A_A_A_A_;
        $LadzAvPFN['type']=$A_A_AA__;
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_salequota_user_stock")->where($LadzAvPFN)->find();
        $A_A__A__=$LadtIFN;
        unset($LadtIFN);
        $LadtIFN=$A_A_____['stock'];
        $A_A__A_A=$LadtIFN;
        unset($LadtIFN);
        $LadtIFN=$A_A__A__['stock'];
        $A_A__AA_=$LadtIFN;
        $LadzAFN=array();
        $LadzAFN['uniacid']=UNIACID;
        $LadzAFN['user_id']=$A_A_A_A_;
        $LadzAFN['type']=$A_A_AA__;
        $LadzAFN['item_type']=$A_A_AA_A;
        $LadzAFN['title']=$A_A_AAA_;
        $LadzAFN['info']=iserializer($A_A_AAAA);
        $LadzAFN['stock']=$A_A_A_AA;
        $LadzAFN['before_stock']=$A_A__A_A;
        $LadzAFN['after_stock']=$A_A__AA_;
        $LadzAFN['createtime']=time();
        unset($LadtIFN);
        $LadtIFN=$LadzAFN;
        $A_A__AAA=$LadtIFN;
        $LadFN=!empty($A_A_AAAA);
        $LadFO=(bool)$LadFN;
        if ($LadFO) {
            $LadFO=(bool)$A_A_AAAA['id'];
        }
        if ($LadFO) {
            unset($LadtIFN);
            $LadtIFN=$A_A_AAAA['id'];
            $A_A__AAA['item_id']=$LadtIFN;
        }
        unset($LadtIFN);
        $LadtIFN=Db::name("bbfx_salequota_user_stock_log")->insertGetId($A_A__AAA);
        $A_A_A___=$LadtIFN;
        Db::commit();
        goto L35949;
        L35279:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[467];
        $GLOBALS["Ox9250"]=$Ox9591[467];
        $GLOBALS["Ox9658"]=$Ox3350[467];
        $LadFN=$LadTexdc instanceof \Exception;
        if ($LadFN) {
            unset($LadtIFN);
            $LadtIFN=$LadTexdc;
            $A_A_A__A=$LadtIFN;
            unset($LadTexdc);
            Db::rollback();
            print_r($A_A_A__A->getMessage());
            $LadRtxdc=__json(0,$A_A_A__A->getMessage());
            $LadRtxdcx=1;
        }
        L35949:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[467];
        $GLOBALS["Ox9250"]=$Ox9591[467];
        $GLOBALS["Ox9658"]=$Ox3350[467];
        $LadU=isset($LadRtxdcx);
        if ($LadU) {
            return $LadRtxdc;
        }
        $LadU=isset($LadTrxdc);
        if ($LadU) {
            throw $LadTrxdc;
        }
        $LadU=isset($LadTexdc);
        if ($LadU) {
            $LadTexdcx=1;
            throw $LadTexdc;
        }
        $LadzAvPFN=array();
        $LadzAvPFN['id']=$A_A_A___;
        return __json(1,'操作成功',$LadzAvPFN);
}
}
