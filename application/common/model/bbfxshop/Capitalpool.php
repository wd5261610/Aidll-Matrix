<?php
// decompiled from Capitalpool.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Capitalpool extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($ZaitIFS);
        $ZaitIFS=$_W['base'];
        $A_AA___AA=$ZaitIFS;
        if (empty($A_AA___AA)) {
            unset($ZaitIFS);
            $ZaitIFS=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AA___AA=$ZaitIFS;
        }
        if (!in_array('capitalpool',(array)$A_AA___AA['pay_plugin'])) {
            $ZaizAFS=array();
            return $ZaizAFS;
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A_AA___AA['capitalpool']['id'];
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->value("abonus_money");
        $A_AA___AA['capitalpool']['abonus_money']=$ZaitIFS;
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A_AA___AA['capitalpool']['id'];
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->value("capital_settlement_finally_order");
        $A_AA___AA['capitalpool']['capital_settlement_finally_order']=$ZaitIFS;
        return ($A_AA___AA['capitalpool'] ?? null);
}public static function addCapitalpoolMoney($A_AAA_AA_)
{
        $__xend_args=array($A_AAA_AA_)+func_get_args();
        $A_AAA_AA_=$__xend_args[0];
        $ZaiBuEt32=array();
        $ZaiBuEt32[]=19;
        $ZaiBuEt32[]=14;
        $ZaiBuEt32[]=16;
        $ZaiBuEt32[]=15;
        $ZaiBuEt32[]=11;
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $A_AA__A__=$ZaitIFS;
        $ZaiFS=$A_AA__A__['status']!=1;
        if ($ZaiFS) {
            return __json(0,'未开启');
        }
        $ZaizAvPvPFS=array();
        $ZaizAvPvPFS[]='>';
        $ZaizAvPvPFS[]=0;
        $ZaizAvPvPvPFT=array();
        $ZaizAvPvPvPFT[]=-1;
        $ZaizAvPvPvPFT[]=2;
        $ZaizAvPvPFU=array();
        $ZaizAvPvPFU[]='in';
        $ZaizAvPvPFU[]=$ZaizAvPvPvPFT;
        $ZaizAvPFV=array();
        $ZaizAvPFV["uniacid"]=UNIACID;
        $ZaizAvPFV["id"]=$A_AAA_AA_;
        $ZaizAvPFV['status']=$ZaizAvPvPFS;
        $ZaizAvPFV['refund_status']=$ZaizAvPvPFU;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_order")->where($ZaizAvPFV)->find();
        $A_AA__A_A=$ZaitIFS;
        $ZaiU=empty($A_AA__A_A);
        if ($ZaiU) {
            return __json(0,'订单不存在');
        }
        $ZaiFS=$A_AA__A_A['mid']>0;
        if ($ZaiFS) {
            return __json(0,'商户商品');
        }
        unset($ZaitIFS);
        $ZaitIFS=round($A_AA__A__['capital_rate'],2);
        $A_AA__AA_=$ZaitIFS;
        $ZaiFS=$A_AA__AA_<=0;
        $ZaiFU=(bool)$ZaiFS;
        if (!$ZaiFU) {
            $ZaiFT=$A_AA__AA_>100;
            $ZaiFU=(bool)$ZaiFT;
        }
        if (!($ZaiFU)) {
            unset($ZaitIFS);
            $ZaitIFS=0;
            $A_AA__AA_=$ZaitIFS;
        } else {
            $ZaiFS=$A_AA__AA_/100;
            unset($ZaitIFT);
            $ZaitIFT=$ZaiFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $A_AA__AA_=$ZaitIFS;
        }
        $ZaiOiRy26=6862;
        $ZaiFS=$A_AA__A__['capital_settlement_type']==1;
        if ($ZaiFS) {
            $ZaiOiRy26=$ZaiBuEt32[3]*$ZaiBuEt32[3];
            goto L4614;
        }
        $ZaiFS=$A_AA__A__['capital_settlement_type']==2;
        if ($ZaiFS) {
            $ZaiOiRy26=$ZaiBuEt32[3]*$ZaiBuEt32[4];
            goto L4614;
        }
        $ZaiFS=$A_AA__A__['capital_settlement_type']==3;
        if ($ZaiFS) {
            $ZaiOiRy26=$ZaiBuEt32[2]*$ZaiBuEt32[4];
            goto L4614;
        }
        $ZaiOiRy26=$ZaiBuEt32[0]*$ZaiBuEt32[0];
        L4614:
        $ZaiFS=7*20;
        $ZaiFT=$ZaiFS+36;
        $ZaiFU=$ZaiOiRy26==$ZaiFT;
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=intval($A_AA__A__['capital_settlement_order']);
            $A_AA__AAA=$ZaitIFS;
            $ZaiFS=$A_AA__AAA<=0;
            if ($ZaiFS) {
                return __json(0,'未配置结算订单量');
            }
            $ZaizAvPFS=array();
            $ZaizAvPFS[]='>';
            $ZaizAvPFS[]=0;
            $ZaizAvPvPFT=array();
            $ZaizAvPvPFT[]=-1;
            $ZaizAvPvPFT[]=2;
            $ZaizAvPFU=array();
            $ZaizAvPFU[]='in';
            $ZaizAvPFU[]=$ZaizAvPvPFT;
            $ZaizAFV=array();
            $ZaizAFV['uniacid']=UNIACID;
            $ZaizAFV['status']=$ZaizAvPFS;
            $ZaizAFV['refund_status']=$ZaizAvPFU;
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFV;
            $A_AA_A___=$ZaitIFS;
            $ZaiFS=$A_AA__A__['capital_settlement_finally_order']>0;
            if ($ZaiFS) {
                $ZaizAFS=array();
                $ZaizAFS[]='>';
                $ZaizAFS[]=$A_AA__A__['capital_settlement_finally_order'];
                unset($ZaitIFS);
                $ZaitIFS=$ZaizAFS;
                $A_AA_A___['id']=$ZaitIFS;
            }
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_order")->where($A_AA_A___)->field("id")->order("id asc")->limit(0,$A_AA__AAA)->select();
            $A_AA_A__A=$ZaitIFS;
            $ZaiFS=count($A_AA_A__A)<$A_AA__AAA;
            if ($ZaiFS) {
                return __json(0,'未达到结算订单量');
            }
            if (empty($A_AA_A__A)) {
                $ZaizAFS=array();
                unset($ZaitIFS);
                $ZaitIFS=$ZaizAFS;
                $A_AA_A__A=$ZaitIFS;
            }
            $ZaizAvPvPFS=array();
            $ZaizAvPvPFS[]='in';
            $ZaizAvPvPFS[]=array_column($A_AA_A__A,"id");
            $ZaizAvPFT=array();
            $ZaizAvPFT["uniacid"]=UNIACID;
            $ZaizAvPFT["order_id"]=$ZaizAvPvPFS;
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_order_goods")->where($ZaizAvPFT)->order("id asc")->select();
            $A_AA_A_A_=$ZaitIFS;
            $ZaivPFS=count($A_AA_A__A)-1;
            unset($ZaitIFT);
            $ZaitIFT=$A_AA_A__A[$ZaivPFS]['id'];
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $A_AA_A_AA=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFT=array();
            $ZaizAvPFT['capital_settlement_finally_order']=$A_AA_A_AA;
            Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->update($ZaizAvPFT);
            goto L7780;
        }
        $ZaiFS=18*1;
        $ZaiFT=$ZaiFS+207;
        $ZaiFU=$ZaiOiRy26==$ZaiFT;
        if ($ZaiFU) {
            $ZaiFS=$A_AA__A_A['status']<1;
            if(!($ZaiFS))goto L7780;
            return __json(0,'订单未支付');
            goto L7780;
        }
        $ZaiFS=20*15;
        $ZaiFT=$ZaiFS-135;
        $ZaiFU=$ZaiOiRy26==$ZaiFT;
        if ($ZaiFU) {
            $ZaiFS=$A_AA__A_A['status']!=3;
            if(!($ZaiFS))goto L7780;
            return __json(0,'订单未完成');
            goto L7780;
        }
        $ZaiFS=11*14;
        $ZaiFT=$ZaiFS+207;
        $ZaiFU=$ZaiOiRy26==$ZaiFT;
        if ($ZaiFU) {
            return __json(0,'类型错误');
        }
        L7780:
        $ZaiFS=$A_AA__A__['capital_settlement_type']!=3;
        if ($ZaiFS) {
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFS["order_id"]=$A_AA__A_A['id'];
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_order_goods")->where($ZaizAvPFS)->order("id asc")->select();
            $A_AA_A_A_=$ZaitIFS;
            $ZaiFS=$A_AA__A_A['id']>$A_AA__A__['capital_settlement_finally_order'];
            if(!($ZaiFS))goto L8711;
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFT=array();
            $ZaizAvPFT['capital_settlement_finally_order']=$A_AA__A_A['id'];
            Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->update($ZaizAvPFT);
        }
        L8711:
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($A_AA_A_A_ as $A_AA_AA__=>$A_AA_AA_A){$ZaiEc1[$A_AA_AA__]=$A_AA_AA_A;};
        $Zai1i=0;
        L8853:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $A_AA_AA__=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_AA_AA__[$Zai1i];
            $A_AA_AA__=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$A_AA_AA__];
            $A_AA_AA_A=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=iunserializer($A_AA_AA_A['goods_info']);
            $A_AA_AAA_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=iunserializer($A_AA_AAA_['plugin']);
            $A_AA_AAAA=$ZaitIFS;
            $ZaiU=empty($A_AA_AAAA['capitalpool']);
            if ($ZaiU) {
                $ZaizAFS=array();
                $ZaizAFS['status']=1;
                $ZaizAFS['capitalpool_money']='';
                unset($ZaitIFS);
                $ZaitIFS=$ZaizAFS;
                $A_AA_AAAA['capitalpool']=$ZaitIFS;
            }
            unset($ZaitIFS);
            $ZaitIFS=$A_AA_AAAA['capitalpool'];
            $A_AAA____=$ZaitIFS;
            $ZaiFS=$A_AAA____['status']==1;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=max(1,$A_AA_AA_A['total']);
                $A_AAA___A=$ZaitIFS;
                $ZaivPFS=$A_AAA____['capitalpool_money']*$A_AAA___A;
                unset($ZaitIFT);
                $ZaitIFT=round($ZaivPFS,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $A_AAA__A_=$ZaitIFS;
                $ZaiFS=$A_AAA__A_<=0;
                if ($ZaiFS) {
                    unset($ZaitIFS);
                    $ZaitIFS=round($A_AA_AAA_['profit_amount'],2);
                    $A_AAA__AA=$ZaitIFS;
                    $ZaiFS=$A_AAA__AA>0;
                    if ($ZaiFS) {
                        $ZaiFS=$A_AAA__AA*$A_AAA___A;
                        $ZaiFT=$ZaiFS*$A_AA__AA_;
                        unset($ZaitIFU);
                        $ZaitIFU=$ZaiFT;
                        unset($ZaitIFS);
                        $ZaitIFS=$ZaitIFU;
                        $A_AAA__A_=$ZaitIFS;
                        goto L12097;
                    }
                    $ZaiFS=$A_AA__AA_*$A_AA_AA_A['price'];
                    unset($ZaitIFT);
                    $ZaitIFT=$ZaiFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$ZaitIFT;
                    $A_AAA__A_=$ZaitIFS;
                }
                L12097:
                $ZaiFS=$A_AAA__A_>0;
                if(!($ZaiFS))goto L13156;
                $ZaiFS=$A_AA_AA_A['order_id'] . "_";
                $ZaiFT=$ZaiFS . $A_AA_AA_A['id'];
                unset($ZaitIFU);
                $ZaitIFU=$ZaiFT;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFU;
                $A_AAA_A__=$ZaitIFS;
                $ZaizAvPFS=array();
                $ZaizAvPFS['uniacid']=UNIACID;
                $ZaizAvPFS['extend']=$A_AAA_A__;
                $ZaizAvPFS['type']=1;
                unset($ZaitIFS);
                $ZaitIFS=Db::name("bbfx_capitalpool_money_log")->where($ZaizAvPFS)->find();
                $A_AAA_A_A=$ZaitIFS;
                $ZaiU=empty($A_AAA_A_A);
                if(!($ZaiU))goto L13156;
                self::setCapitalpoolMoney(1,$A_AA__A_A['user_id'],$A_AAA__A_,"用户下单",$A_AAA_A__);
            }
            L13156:
            $Zai1i=$Zai1i+1;
            goto L8853;
        }
        return __json(1,'操作成功');
}public static function setCapitalpoolMoney($A_AAAAAAA,$AA_______,$AA______A,$AA_____A_,$AA_____AA='')
{
        $__xend_args=array($A_AAAAAAA,$AA_______,$AA______A,$AA_____A_,$AA_____AA)+func_get_args();
        $A_AAAAAAA=$__xend_args[0];
        $AA_______=$__xend_args[1];
        $AA______A=$__xend_args[2];
        $AA_____A_=$__xend_args[3];
        $AA_____AA=$__xend_args[4];
        $ZaiBuEt33=array();
        $ZaiBuEt33[]=6;
        $ZaiBuEt33[]=7;
        $ZaiBuEt33[]=11;
        $ZaiBuEt33[]=7;
        $ZaiBuEt33[]=2;
        $ZaizAvPFS=array();
        $ZaizAvPFS["uniacid"]=UNIACID;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->find();
        $A_AAA_AAA=$ZaitIFS;
        $ZaiGiWq=isset($GLOBALS["Ox6070"]);
        if ($ZaiGiWq) {
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox6070"];
            $Ox4215[148]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9250"];
            $Ox9591[148]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9658"];
            $Ox3350[148]=$ZaitIFS;
        } else {
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox4215[148]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox9591[148]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox3350[148]=$ZaitIFS;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=148;
        $GLOBALS["Ox9250"]="ZaiTex48";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        $ZaiOiRy74=1344;
        $ZaiFS=$AA______A>0;
        if ($ZaiFS) {
            $ZaiOiRy74=$ZaiBuEt33[0]*$ZaiBuEt33[2];
            goto L14952;
        }
        $ZaiOiRy74=$ZaiBuEt33[3]*$ZaiBuEt33[2];
        L14952:
        $ZaiFS=5*2;
        $ZaiFT=$ZaiFS+56;
        $ZaiFU=$ZaiOiRy74==$ZaiFT;
        if ($ZaiFU) {
            $ZaizAvPFS=array();
            $ZaizAvPFS['id']=$A_AAA_AAA['id'];
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->setInc("abonus_money",$AA______A);
            $A_AAAA___=$ZaitIFS;
            $ZaiU=empty($A_AAAA___);
            if(!($ZaiU))goto L16093;
            $ZaiFS=new \Exception("操作失败");
            $ZaiTex48=$ZaiFS;
            goto L16953;
        }
        $ZaiFS=10*19;
        $ZaiFT=$ZaiFS-113;
        $ZaiFU=$ZaiOiRy74==$ZaiFT;
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=abs($AA______A);
            $A_AAAA__A=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS['id']=$A_AAA_AAA['id'];
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->setDec("abonus_money",$A_AAAA__A);
            $A_AAAA___=$ZaitIFS;
            $ZaiU=empty($A_AAAA___);
            if(!($ZaiU))goto L16093;
            $ZaiFS=new \Exception("资金池金额不足");
            $ZaiTex48=$ZaiFS;
            goto L16953;
        }
        L16093:
        unset($ZaitIFS);
        $ZaitIFS=$A_AAA_AAA['abonus_money'];
        $A_AAAA_A_=$ZaitIFS;
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A_AAA_AAA['id'];
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_capitalpool")->where($ZaizAvPFS)->value("abonus_money");
        $A_AAAA_AA=$ZaitIFS;
        $ZaizAFS=array();
        $ZaizAFS["uniacid"]=UNIACID;
        $ZaizAFS["user_id"]=$AA_______;
        $ZaizAFS["type"]=$A_AAAAAAA;
        $ZaizAFS["title"]=$AA_____A_;
        $ZaizAFS["money"]=$AA______A;
        $ZaizAFS["before"]=$A_AAAA_A_;
        $ZaizAFS["after"]=$A_AAAA_AA;
        $ZaizAFS["extend"]=$AA_____AA;
        $ZaizAFS["createtime"]=time();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A_AAAAA__=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_capitalpool_money_log")->insertGetId($A_AAAAA__);
        $A_AAAAA_A=$ZaitIFS;
        Db::commit();
        goto L17582;
        L16953:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[148];
        $GLOBALS["Ox9250"]=$Ox9591[148];
        $GLOBALS["Ox9658"]=$Ox3350[148];
        $ZaiFS=$ZaiTex48 instanceof \Exception;
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=$ZaiTex48;
            $A_AAAAAA_=$ZaitIFS;
            unset($ZaiTex48);
            Db::rollback();
            $ZaiRtx48=__json(0,$A_AAAAAA_->getMessage());
            $ZaiRtx48x=1;
        }
        L17582:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[148];
        $GLOBALS["Ox9250"]=$Ox9591[148];
        $GLOBALS["Ox9658"]=$Ox3350[148];
        $ZaiU=isset($ZaiRtx48x);
        if ($ZaiU) {
            return $ZaiRtx48;
        }
        $ZaiU=isset($ZaiTrx48);
        if ($ZaiU) {
            throw $ZaiTrx48;
        }
        $ZaiU=isset($ZaiTex48);
        if ($ZaiU) {
            $ZaiTex48x=1;
            throw $ZaiTex48;
        }
        return __json(1,'操作成功',$A_AAAAA_A);
}public static function setAbonusReward($AA__A____=true)
{
        $__xend_args=array($AA__A____)+func_get_args();
        $AA__A____=$__xend_args[0];
        $ZaiBuEt34=array();
        $ZaiBuEt34[]=5;
        $ZaiBuEt34[]=15;
        $ZaiBuEt34[]=16;
        $ZaiBuEt34[]=6;
        $ZaiBuEt34[]=17;
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $AA____A__=$ZaitIFS;
        $ZaiFS=$AA____A__['status']!=1;
        if ($ZaiFS) {
            return __json(0,'未开启');
        }
        unset($ZaitIFS);
        $ZaitIFS=$AA____A__['settlement_type'];
        $AA____A_A=$ZaitIFS;
        $ZaiFT=(bool)$AA__A____;
        if ($ZaiFT) {
            $ZaiFS=$AA____A_A==0;
            $ZaiFT=(bool)$ZaiFS;
        }
        if ($ZaiFT) {
            return __json(0,'未开启自动发放');
        }
        $ZaiFS=!$AA__A____;
        $ZaiFU=(bool)$ZaiFS;
        if ($ZaiFU) {
            $ZaiFT=$AA____A_A>0;
            $ZaiFU=(bool)$ZaiFT;
        }
        if ($ZaiFU) {
            return __json(0,'未开启手动发放');
        }
        $ZaizAvPvPFS=array();
        $ZaizAvPvPFS[]=38;
        $ZaizAvPFT=array();
        $ZaizAvPFT[]='in';
        $ZaizAvPFT[]=$ZaizAvPvPFS;
        $ZaivPvPFS='%' . $AA____A_A;
        $ZaivPvPFT=$ZaivPvPFS . '_%';
        $ZaizAvPFU=array();
        $ZaizAvPFU[]='like';
        $ZaizAvPFU[]=$ZaivPvPFT;
        $ZaizAFV=array();
        $ZaizAFV["uniacid"]=UNIACID;
        $ZaizAFV["type"]=$ZaizAvPFT;
        $ZaizAFV["extend"]=$ZaizAvPFU;
        unset($ZaitIFU);
        $ZaitIFU=$ZaizAFV;
        $AA____AA_=$ZaitIFU;
        $ZaiOiRy94=4928;
        $ZaiFS=$AA____A_A==1;
        if ($ZaiFS) {
            $ZaiOiRy94=$ZaiBuEt34[2]*$ZaiBuEt34[4];
            goto L20662;
        }
        $ZaiFS=$AA____A_A==2;
        if ($ZaiFS) {
            $ZaiOiRy94=$ZaiBuEt34[0]*$ZaiBuEt34[0];
            goto L20662;
        }
        $ZaiFS=$AA____A_A==3;
        if ($ZaiFS) {
            $ZaiOiRy94=$ZaiBuEt34[4]*$ZaiBuEt34[0];
        }
        L20662:
        $ZaiFS=1*16;
        $ZaiFT=$ZaiFS+256;
        $ZaiFU=$ZaiOiRy94==$ZaiFT;
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=\fast\Date::unixtime('month');
            $AA____AAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=\fast\Date::unixtime('month',-1);
            $AA___A___=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA____AAA;
            $AA___A__A=$ZaitIFS;
            $ZaizAFS=array();
            $ZaizAFS[]='>';
            $ZaizAFS[]=$AA____AAA;
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFS;
            $AA____AA_['createtime']=$ZaitIFS;
            goto L23485;
        }
        $ZaiFS=12*20;
        $ZaiFT=$ZaiFS-215;
        $ZaiFU=$ZaiOiRy94==$ZaiFT;
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS="";
            $AA___A_A_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=false;
            if ($ZaitIFS) {
                $ZaivPvPFS=$AA___A_A_ . " -1 month";
                unset($ZaitIFT);
                $ZaitIFT=date("m",strtotime($ZaivPvPFS));
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA___AA__=$ZaitIFS;
                $ZaiFS=$AA___AA__%3;
                unset($ZaitIFT);
                $ZaitIFT=$ZaiFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA___AA_A=$ZaitIFS;
                goto L22214;
            }
            $ZaivPvPFS=$AA___A_A_ . " -1 month";
            unset($ZaitIFT);
            $ZaitIFT=date("m",strtotime($ZaivPvPFS));
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $AA___AA__=$ZaitIFS;
            $ZaiFS=$AA___AA__%3;
            $ZaiFT=$ZaiFS+3;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $AA___AA_A=$ZaitIFS;
            L22214:
            $ZaivPvPvPFS=$AA___A_A_ . " -";
            $ZaivPvPvPFT=$ZaivPvPvPFS . $AA___AA_A;
            $ZaivPvPvPFU=$ZaivPvPvPFT . " month";
            unset($ZaitIFV);
            $ZaitIFV=strtotime(date("Y-m-01 00:00:00",strtotime($ZaivPvPvPFU)));
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFV;
            $AA___A___=$ZaitIFS;
            $ZaivPFS=date("Y-m-01 00:00:00",$AA___A___) . " +3 month";
            unset($ZaitIFT);
            $ZaitIFT=strtotime($ZaivPFS);
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $AA___A__A=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA___A__A;
            $AA____AAA=$ZaitIFS;
            $ZaizAFS=array();
            $ZaizAFS[]='>';
            $ZaizAFS[]=$AA____AAA;
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFS;
            $AA____AA_['createtime']=$ZaitIFS;
            goto L23485;
        }
        $ZaiFS=14*4;
        $ZaiFT=$ZaiFS+29;
        $ZaiFU=$ZaiOiRy94==$ZaiFT;
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=\fast\Date::unixtime('year');
            $AA____AAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=\fast\Date::unixtime('year',-1);
            $AA___A___=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA____AAA;
            $AA___A__A=$ZaitIFS;
            $ZaizAFS=array();
            $ZaizAFS[]='>';
            $ZaizAFS[]=$AA____AAA;
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFS;
            $AA____AA_['createtime']=$ZaitIFS;
        }
        L23485:
        $ZaiFS=$AA____A_A>0;
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_fenxiao_order")->where($AA____AA_)->find();
            $AA___AAA_=$ZaitIFS;
            $ZaiFS=!empty($AA___AAA_);
            if(!($ZaiFS))goto L24018;
            return __json(0,'已分红');
        }
        L24018:
        \app\common\model\bbfxshop\Paihangbang::setAbonusReward(2);
        unset($ZaitIFS);
        $ZaitIFS=round($AA____A__['abonus_money'],2);
        $AA___AAAA=$ZaitIFS;
        $ZaiFS=$AA___AAAA>0;
        if ($ZaiFS) {
            $ZaivPFS=0-$AA___AAAA;
            $ZaivPFT=$AA____A_A . "_";
            $ZaivPFU=$ZaivPFT . date("Y-m-d");
            self::setCapitalpoolMoney(2,0,$ZaivPFS,"分红奖励",$ZaivPFU);
        }
        return __json(1,'操作成功');
}public static function setManualAbonusReward()
{
        $__xend_args=array()+func_get_args();
        $ZaiBuEt35=array();
        $ZaiBuEt35[]=5;
        $ZaiBuEt35[]=2;
        $ZaiBuEt35[]=6;
        $ZaiBuEt35[]=3;
        $ZaiBuEt35[]=18;
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $AA__A___A=$ZaitIFS;
        $ZaiFS=$AA__A___A['status']!=1;
        if ($ZaiFS) {
            return __json(0,'未开启');
        }
        $ZaizAvPvPFS=array();
        $ZaizAvPvPFS["uniacid"]=UNIACID;
        unset($ZaitIFS);
        $ZaitIFS=round(Db::name("bbfx_capitalpool")->where($ZaizAvPvPFS)->value('abonus_money'),2);
        $AA__A__A_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$AA__A___A['manual_abonus'];
        $AA__A__AA=$ZaitIFS;
        $ZaiU=empty($AA__A__AA);
        if ($ZaiU) {
            return __json(0,'未开启手动发放分红配置');
        }
        unset($ZaitIFS);
        $ZaitIFS=intval($AA__A__AA['type']);
        $AA__A_A__=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=round($AA__A__AA['abonus_money'],2);
        $AA__A_A_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$AA__A__AA['condition_goods'];
        $AA__A_AA_=$ZaitIFS;
        $ZaiFS=$AA__A_A_A<=0;
        if ($ZaiFS) {
            return __json(0,'未配置分红金额');
        }
        $ZaiU=empty($AA__A_AA_);
        if ($ZaiU) {
            return __json(0,'未配置分红条件');
        }
        $ZaiFS=$AA__A_A_A>$AA__A__A_;
        if ($ZaiFS) {
            return __json(0,'手动发放分红金额不能超过资金池金额');
        }
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AA__A_AAA=$ZaitIFS;
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AA__AA___=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($AA__A_AA_ as $AA__AA__A=>$AA__AA_A_){$ZaiEc1[$AA__AA__A]=$AA__AA_A_;};
        $Zai1i=0;
        L27418:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $AA__AA__A=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA__AA__A[$Zai1i];
            $AA__AA__A=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$AA__AA__A];
            $AA__AA_A_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=intval($AA__AA_A_['id']);
            $AA__AA_AA=$ZaitIFS;
            $ZaiFS=$AA__AA_AA>0;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=$AA__AA_AA;
                $AA__A_AAA[]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$AA__AA_A_;
                $AA__AA___[$AA__AA_AA]=$ZaitIFS;
            }
            $Zai1i=$Zai1i+1;
            goto L27418;
        }
        $ZaiU=empty($AA__A_AAA);
        if ($ZaiU) {
            return __json(0,'未配置分红商品条件');
        }
        $ZaizAvPvPvPFS=array();
        $ZaizAvPvPvPFS[]=-1;
        $ZaizAvPvPvPFS[]=0;
        $ZaizAvPvPvPFS[]=2;
        $ZaizAvPvPFT=array();
        $ZaizAvPvPFT[]='in';
        $ZaizAvPvPFT[]=$ZaizAvPvPvPFS;
        $ZaizAvPvPFU=array();
        $ZaizAvPvPFU[]='in';
        $ZaizAvPvPFU[]=$AA__A_AAA;
        $ZaizAvPFV=array();
        $ZaizAvPFV["o.uniacid"]=UNIACID;
        $ZaizAvPFV['o.is_manual_abonus']=1;
        $ZaizAvPFV['o.refund_status']=$ZaizAvPvPFT;
        $ZaizAvPFV["o.is_pay"]=1;
        $ZaizAvPFV["og.goods_id"]=$ZaizAvPvPFU;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id","LEFT")->where($ZaizAvPFV)->group("o.user_id,og.goods_id")->field("o.user_id,og.goods_id,og.goods_info,sum(og.total) as total")->order("og.id desc")->select();
        $AA__AAA__=$ZaitIFS;
        $ZaiU=empty($AA__AAA__);
        if ($ZaiU) {
            return __json(0,'没有符合分红条件用户1');
        }
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AA__AAA_A=$ZaitIFS;
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AA__AAAA_=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($AA__AAA__ as $AA__AAAAA=>$AA_A_____){$ZaiEc1[$AA__AAAAA]=$AA_A_____;};
        $Zai1i=0;
        L30543:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA__AAAAA[$Zai1i];
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$AA__AAAAA];
            $AA_A_____=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=iunserializer($AA_A_____['goods_info']);
            $AA_A____A=$ZaitIFS;
            $ZaiU=empty($AA_A____A);
            if ($ZaiU) {
                $ZaizAvPFS=array();
                $ZaizAvPFS["id"]=$AA_A_____['goods_id'];
                unset($ZaitIFS);
                $ZaitIFS=Db::name("bbfx_goods")->where($ZaizAvPFS)->find();
                $AA_A____A=$ZaitIFS;
            }
            $ZaiU=empty($AA_A____A);
            if ($ZaiU) {
                unset($ZaitIFS);
                $ZaitIFS=intval($AA_A____A['id']);
                $AA_A___A_=$ZaitIFS;
                $ZaiOiRy130=5846;
                $ZaiU=empty($AA__AA___[$AA_A___A_]);
                if ($ZaiU) {
                    $ZaiOiRy130=$ZaiBuEt35[3]*$ZaiBuEt35[2];
                }
                $ZaiFS=5*18;
                $ZaiFT=$ZaiFS-72;
                $ZaiFU=$ZaiOiRy130==$ZaiFT;
                if(!($ZaiFU))goto L33067;
                goto L35244;
                L33067:
                unset($ZaitIFS);
                $ZaitIFS=max(1,$AA_A_____['total']);
                $AA_A___AA=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=round($AA__AA___[$AA_A___A_]['strikeout_multiple'],2);
                $AA_A__A__=$ZaitIFS;
                $ZaivPFS=$AA_A____A['price']*$AA_A___AA;
                $ZaivPFT=$ZaivPFS*$AA_A__A__;
                unset($ZaitIFU);
                $ZaitIFU=round($ZaivPFT,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFU;
                $AA_A__A_A=$ZaitIFS;
                $ZaiOiRy132=5850;
                $ZaiU=empty($AA__AAA_A[$AA_A_____['user_id']]);
                if ($ZaiU) {
                    $ZaiOiRy132=$ZaiBuEt35[3]*$ZaiBuEt35[2];
                    goto L33829;
                }
                $ZaiOiRy132=$ZaiBuEt35[2]*$ZaiBuEt35[0];
                L33829:
                $ZaiFS=7*4;
                $ZaiFT=$ZaiFS-10;
                $ZaiFU=$ZaiOiRy132==$ZaiFT;
                if ($ZaiFU) {
                    $ZaizAFS=array();
                    $ZaizAFS['max_abonus_money']=$AA_A__A_A;
                    $ZaizAFS['id']=$AA_A_____['user_id'];
                    $ZaizAFS['total']=$AA_A___AA;
                    unset($ZaitIFS);
                    $ZaitIFS=$ZaizAFS;
                    $AA__AAA_A[$AA_A_____['user_id']]=$ZaitIFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$AA_A_____['user_id'];
                    $AA__AAAA_[]=$ZaitIFS;
                    goto L35244;
                }
                $ZaiFS=10*6;
                $ZaiFT=$ZaiFS-30;
                $ZaiFU=$ZaiOiRy132==$ZaiFT;
                if(!($ZaiFU))goto L35244;
                $ZaiFS=$AA__AAA_A[$AA_A_____['user_id']]['max_abonus_money']+$AA_A__A_A;
                unset($ZaitIFT);
                $ZaitIFT=$ZaiFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA__AAA_A[$AA_A_____['user_id']]['max_abonus_money']=$ZaitIFS;
                $ZainWFS=$AA__AAA_A[$AA_A_____['user_id']]['max_abonus_money'];
                $ZaiFS=$AA__AAA_A[$AA_A_____['user_id']]['total']+$AA_A___AA;
                unset($ZaitIFT);
                $ZaitIFT=$ZaiFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA__AAA_A[$AA_A_____['user_id']]['total']=$ZaitIFS;
                $ZainWFS=$AA__AAA_A[$AA_A_____['user_id']]['total'];
            }
            L35244:
            $Zai1i=$Zai1i+1;
            goto L30543;
        }
        $ZaiU=empty($AA__AAA_A);
        if ($ZaiU) {
            return __json(0,'没有符合分红条件用户2');
        }
        $ZaizAvPvPFS=array();
        $ZaizAvPvPFS[]='in';
        $ZaizAvPvPFS[]=$AA__AAAA_;
        $ZaizAvPFT=array();
        $ZaizAvPFT["uniacid"]=UNIACID;
        $ZaizAvPFT["user_id"]=$ZaizAvPvPFS;
        $ZaizAvPFT['type']=58;
        $ZaizAvPFT['status']=1;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_fenxiao_order")->where($ZaizAvPFT)->group("user_id")->field("user_id,sum(money) money")->select();
        $AA_A__AA_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=array_skey($AA_A__AA_,"user_id");
        $AA_A__AA_=$ZaitIFS;
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AA_A__AAA=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=0;
        $AA_A_A___=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($AA__AAA_A as $AA__AAAAA=>$AA_A_____){$ZaiEc1[$AA__AAAAA]=$AA_A_____;};
        $Zai1i=0;
        L36430:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA__AAAAA[$Zai1i];
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$AA__AAAAA];
            $AA_A_____=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=round($AA_A__AA_[$AA_A_____['id']]['money'],2);
            $AA_A_A__A=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=round($AA_A_____['max_abonus_money'],2);
            $AA__A__A_=$ZaitIFS;
            $ZaiFS=$AA_A_A__A>=$AA__A__A_;
            if ($ZaiFS) {
                $ZaiFS=$AA_A_A___+$AA_A_____['total'];
                unset($ZaitIFT);
                $ZaitIFT=$ZaiFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA_A_A___=$ZaitIFS;
                $ZainWFS=$AA_A_A___;
                $ZaizAFS=array();
                $ZaizAFS['id']=$AA_A_____['id'];
                $ZaizAFS['money_ok']=$AA_A_A__A;
                $ZaizAFS['total']=$AA_A_____['total'];
                $ZaizAFS['max_abonus_money']=$AA__A__A_;
                unset($ZaitIFS);
                $ZaitIFS=$ZaizAFS;
                $AA_A__AAA[]=$ZaitIFS;
            }
            $Zai1i=$Zai1i+1;
            goto L36430;
        }
        $ZaiU=empty($AA_A__AAA);
        if ($ZaiU) {
            return __json(0,'没有符合分红条件用户3');
        }
        $ZaiGiWq=isset($GLOBALS["Ox6070"]);
        if (!($ZaiGiWq)) {
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox6070"];
            $Ox4215[379]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9250"];
            $Ox9591[379]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9658"];
            $Ox3350[379]=$ZaitIFS;
        } else {
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox4215[379]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox9591[379]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox3350[379]=$ZaitIFS;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=379;
        $GLOBALS["Ox9250"]="ZaiTexat";
        $GLOBALS["Ox9658"]="0xT_____2";
        Db::startTrans();
        $ZaivPFS=-1*$AA__A_A_A;
        $ZaivPFT=date('Y-m-d') . "_";
        $ZaivPFU=$ZaivPFT . $AA__A_A_A;
        self::setCapitalpoolMoney(99,0,$ZaivPFS,'手动发放分红',$ZaivPFU);
        $ZaiFS=$AA__A_A_A/$AA_A_A___;
        unset($ZaitIFT);
        $ZaitIFT=$ZaiFS;
        $AA_A_A_A_=$ZaitIFT;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($AA_A__AAA as $AA__AAAAA=>$AA_A_____){$ZaiEc1[$AA__AAAAA]=$AA_A_____;};
        $Zai1i=0;
        L40023:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AA__AAAAA[$Zai1i];
            $AA__AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$AA__AAAAA];
            $AA_A_____=$ZaitIFS;
            $ZaiFS=$AA_A_A_A_*$AA_A_____['total'];
            unset($ZaitIFT);
            $ZaitIFT=$ZaiFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $AA_A__A_A=$ZaitIFS;
            $ZaiFS=$AA_A_____['money_ok']+$AA_A__A_A;
            $ZaiFT=$ZaiFS>$AA_A_____['max_abonus_money'];
            if ($ZaiFT) {
                $ZaivPFS=$AA_A_____['max_abonus_money']-$AA_A_____['money_ok'];
                unset($ZaitIFT);
                $ZaitIFT=round($ZaivPFS,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $AA_A__A_A=$ZaitIFS;
            }
            $ZaivPFS=$AA_A__A_A*100;
            $ZaiFT=intval($ZaivPFS)/100;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $AA_A__A_A=$ZaitIFS;
            $ZaizAFS=array();
            $ZaizAFS["uniacid"]=UNIACID;
            $ZaizAFS["user_id"]=$AA_A_____['id'];
            $ZaizAFS["order_id"]=0;
            $ZaizAFS["og_id"]=0;
            $ZaizAFS["goods_id"]=0;
            $ZaizAFS["xd_uid"]=0;
            $ZaizAFS["money"]=$AA_A__A_A;
            $ZaizAFS["type"]=58;
            $ZaizAFS["level"]=0;
            $ZaizAFS["status"]=1;
            $ZaizAFS["is_daozhang"]=1;
            $ZaizAFS["dztime"]=time();
            $ZaizAFS["createtime"]=time();
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFS;
            $AA_A_A_AA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=false;
            $AA_A_AA__=$ZaitIFS;
            $ZaiU=empty($AA_A_AA__);
            if ($ZaiU) {
                $ZaiGiWq=isset($GLOBALS["Ox6070"]);
                if ($ZaiGiWq) {
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox6070"];
                    $Ox4215[386]=$ZaitIFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox9250"];
                    $Ox9591[386]=$ZaitIFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox9658"];
                    $Ox3350[386]=$ZaitIFS;
                    goto L43482;
                }
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox4215[386]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox9591[386]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox3350[386]=$ZaitIFS;
                L43482:
                unset($ZaitIFS);
                $ZaitIFS=1;
                $Ox5140=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=386;
                $GLOBALS["Ox6070"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS="ZaiTexb1";
                $GLOBALS["Ox9250"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS="0xT_____1";
                $GLOBALS["Ox9658"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=Db::name("bbfx_fenxiao_order")->insertGetId($AA_A_A_AA);
                $AA__AA_AA=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$AA_A_A_AA;
                $AA_A__AA_=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$AA__AA_AA;
                $AA_A__AA_['id']=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=Fenxiao::getTypeText($AA_A__AA_['type']);
                $AA_A_AA_A=$ZaitIFS;
                $ZaiU=empty($AA_A_AA_A);
                if ($ZaiU) {
                    unset($ZaitIFS);
                    $ZaitIFS="资金池手动分红奖";
                    $AA_A_AA_A=$ZaitIFS;
                }
                \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA_A__AA_['user_id'],$AA_A__AA_['money'],$AA_A__AA_['type'],$AA_A_AA_A,$AA_A__AA_);
                unset($Ox5140);
                unset($ZaitIFS);
                $ZaitIFS=$Ox4215[386];
                $GLOBALS["Ox6070"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$Ox9591[386];
                $GLOBALS["Ox9250"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$Ox3350[386];
                $GLOBALS["Ox9658"]=$ZaitIFS;
                $ZaiU=isset($ZaiTrxb1);
                if ($ZaiU) {
                    $ZaiTexat=$ZaiTrxb1;
                    goto L46247;
                }
                $ZaiU=isset($ZaiTexb1);
                if(!($ZaiU))goto L46170;
                $ZaiTexb1x=1;
                $ZaiTexat=$ZaiTexb1;
                goto L46247;
            }
            L46170:
            $Zai1i=$Zai1i+1;
            goto L40023;
        }
        Db::commit();
        goto L46879;
        L46247:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[379];
        $GLOBALS["Ox9250"]=$Ox9591[379];
        $GLOBALS["Ox9658"]=$Ox3350[379];
        $ZaiFS=$ZaiTexat instanceof \Exception;
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=$ZaiTexat;
            $AA_A_AAA_=$ZaitIFS;
            unset($ZaiTexat);
            Db::rollback();
            $ZaiRtxat=__json(0,$AA_A_AAA_->getMessage());
            $ZaiRtxatx=1;
        }
        L46879:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[379];
        $GLOBALS["Ox9250"]=$Ox9591[379];
        $GLOBALS["Ox9658"]=$Ox3350[379];
        $ZaiU=isset($ZaiRtxatx);
        if ($ZaiU) {
            return $ZaiRtxat;
        }
        $ZaiU=isset($ZaiTrxat);
        if ($ZaiU) {
            throw $ZaiTrxat;
        }
        $ZaiU=isset($ZaiTexat);
        if ($ZaiU) {
            $ZaiTexatx=1;
            throw $ZaiTexat;
        }
        return __json(1,'发放分红成功');
}
}
