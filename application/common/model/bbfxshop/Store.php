<?php
// decompiled from Store.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Store extends Model{
public static function getInfo($A__AAAAA)
{
        $__xend_args=array($A__AAAAA)+func_get_args();
        $A__AAAAA=$__xend_args[0];
        unset($E9xtIF8);
        $E9xtIF8=Db::name("bbfx_store")->where("id",$A__AAAAA)->find();
        $A__AA_AA=$E9xtIF8;
        $E9xU=empty($A__AA_AA);
        if ($E9xU) {
            return false;
        }
        unset($E9xtIF8);
        $E9xtIF8=iunserializer($A__AA_AA['commission']);
        $A__AA_AA['commission']=$E9xtIF8;
        $E9xzAF8=array();
        $E9xzAF8[]=$A__AA_AA['province'];
        $E9xzAF8[]=$A__AA_AA['city'];
        $E9xzAF8[]=$A__AA_AA['area'];
        unset($E9xtIF8);
        $E9xtIF8=$E9xzAF8;
        $A__AA_AA['region']=$E9xtIF8;
        unset($E9xtIF8);
        $E9xtIF8=cdnurl($A__AA_AA['logo']);
        $A__AA_AA['logo']=$E9xtIF8;
        unset($E9xtIF8);
        $E9xtIF8=deid($A__AA_AA['category_id']);
        $A__AA_AA['category_id']=$E9xtIF8;
        unset($E9xtIF8);
        $E9xtIF8=deid($A__AA_AA['clerk_user_id']);
        $A__AA_AA['clerk_user_id']=$E9xtIF8;
        unset($E9xtIF8);
        $E9xtIF8=iunserializer($A__AA_AA['images']);
        $A__AAA__=$E9xtIF8;
        unset($E9xEc1);
        $E9xEc1=array();
        foreach($A__AAA__ as $A__AAA_A=>&$A__AAAA_){$E9xEc1[$A__AAA_A]=&$A__AAAA_;};
        $E9xU=is_array($A__AAA__);
        if ($E9xU) {
            unset($E9xtIF8);
            $E9xtIF8=&$E9xEc1;
            $A__AAA__=&$E9xtIF8;
        }
        $E9x1i=0;
        L1774:
        if ($E9x1i<count($E9xEc1)) {
            unset($E9xtIF8);
            $E9xtIF8=array_keys($E9xEc1);
            $A__AAA_A=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A__AAA_A[$E9x1i];
            $A__AAA_A=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=&$E9xEc1[$A__AAA_A];
            $A__AAAA_=&$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=cdnurl($A__AAAA_);
            $A__AAAA_=$E9xtIF8;
            $E9x1i=$E9x1i+1;
            goto L1774;
        }
        unset($A__AAAA_);
        unset($E9xtIF8);
        $E9xtIF8=$A__AAA__;
        $A__AA_AA['images']=$E9xtIF8;
        return $A__AA_AA;
}public static function setCommission($A_AA__AA)
{
        $__xend_args=array($A_AA__AA)+func_get_args();
        $A_AA__AA=$__xend_args[0];
        $E9xBuEt17=array();
        $E9xBuEt17[]=14;
        $E9xBuEt17[]=7;
        $E9xBuEt17[]=15;
        $E9xBuEt17[]=13;
        $E9xBuEt17[]=19;
        unset($E9xtIF8);
        $E9xtIF8=Fenxiao::getSet();
        $A_A_____=$E9xtIF8;
        $E9xF8=$A_A_____['status']!=1;
        if ($E9xF8) {
            return __json(0,'未开启');
        }
        $E9xzAvPvPvPF8=array();
        $E9xzAvPvPvPF8[]=-1;
        $E9xzAvPvPvPF8[]=0;
        $E9xzAvPvPvPF8[]=2;
        $E9xzAvPvPF9=array();
        $E9xzAvPvPF9[]='in';
        $E9xzAvPvPF9[]=$E9xzAvPvPvPF8;
        $E9xzAvPFA=array();
        $E9xzAvPFA["uniacid"]=UNIACID;
        $E9xzAvPFA["id"]=$A_AA__AA;
        $E9xzAvPFA['status']=3;
        $E9xzAvPFA['refund_status']=$E9xzAvPvPF9;
        unset($E9xtIF8);
        $E9xtIF8=Db::name("bbfx_order")->where($E9xzAvPFA)->find();
        $A_A____A=$E9xtIF8;
        $E9xF9=(bool)empty($A_A____A);
        if (!$E9xF9) {
            $E9xF8=$A_A____A['is_hexiao']!=1;
            $E9xF9=(bool)$E9xF8;
        }
        $E9xFB=(bool)$E9xF9;
        if (!$E9xFB) {
            $E9xFA=$A_A____A['mid']>0;
            $E9xFB=(bool)$E9xFA;
        }
        $E9xFD=(bool)$E9xFB;
        if (!$E9xFD) {
            $E9xFC=$A_A____A['store_id']==0;
            $E9xFD=(bool)$E9xFC;
        }
        if ($E9xFD) {
            return __json(0,'不是门店订单');
        }
        unset($E9xtIF8);
        $E9xtIF8=self::getInfo($A_A____A['store_id']);
        $A_A___A_=$E9xtIF8;
        $E9xU=empty($A_A___A_);
        if ($E9xU) {
            return __json(0,'门店信息错误');
        }
        unset($E9xtIF8);
        $E9xtIF8=$A_A___A_['commission'];
        $A_A___AA=$E9xtIF8;
        unset($E9xtIF8);
        $E9xtIF8=User::getInfo($A_A___A_['user_id']);
        $A_A__A__=$E9xtIF8;
        $E9xOiRy16=6859;
        $E9xU=empty($A_A__A__);
        if ($E9xU) {
            $E9xOiRy16=$E9xBuEt17[4]*$E9xBuEt17[3];
        }
        $E9xF8=4*18;
        $E9xF9=$E9xF8+175;
        $E9xFA=$E9xOiRy16==$E9xF9;
        $E9xzAvPF8=array();
        $E9xzAvPF8["uniacid"]=UNIACID;
        $E9xzAvPF8["order_id"]=$A_A____A['id'];
        unset($E9xtIF8);
        $E9xtIF8=Db::name("bbfx_order_goods")->where($E9xzAvPF8)->select();
        $A_A__A_A=$E9xtIF8;
        unset($E9xEc1);
        $E9xEc1=array();
        foreach($A_A__A_A as $A_A__AA_=>$A_A__AAA){$E9xEc1[$A_A__AA_]=$A_A__AAA;};
        $E9x1i=0;
        L5547:
        $E9xF8=$E9x1i<count($E9xEc1);
        if ($E9xF8) {
            unset($E9xtIF8);
            $E9xtIF8=array_keys($E9xEc1);
            $A_A__AA_=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A_A__AA_[$E9x1i];
            $A_A__AA_=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$E9xEc1[$A_A__AA_];
            $A_A__AAA=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=floatval($A_A__AAA['profit_amount']);
            $A_A_A___=$E9xtIF8;
            $E9xF8=$A_A_A___>0;
            if ($E9xF8) {
                unset($E9xtIF8);
                $E9xtIF8=$A_A_A___;
                $A_A__AAA['price']=$E9xtIF8;
            }
            unset($E9xtIF8);
            $E9xtIF8=iunserializer($A_A__AAA['goods_info']);
            $A_A_A__A=$E9xtIF8;
            $E9xF8=$A_A_A__A['is_fenxiao']!=1;
            if ($E9xF8) {
                unset($E9xtIF8);
                $E9xtIF8=round($A_A___AA['money2'],2);
                $A_A_A_A_=$E9xtIF8;
                $E9xF8=floatval($A_A___AA['money1'])/100;
                $E9xF9=$E9xF8*$A_A__AAA['price'];
                unset($E9xtIFA);
                $E9xtIFA=$E9xF9;
                unset($E9xtIF8);
                $E9xtIF8=$E9xtIFA;
                $A_A_A_AA=$E9xtIF8;
                $E9xF8=$A_A_A_AA>0;
                if ($E9xF8) {
                    unset($E9xtIF8);
                    $E9xtIF8=$A_A_A_AA;
                    $A_A_A_A_=$E9xtIF8;
                }
                unset($E9xtIF8);
                $E9xtIF8=round($A_A_A_A_,2);
                $A_A_A_A_=$E9xtIF8;
                $E9xF8=$A_A_A_A_>0;
                $E9xFA=(bool)$E9xF8;
                if ($E9xFA) {
                    $E9xF9=!empty($A_A__A__);
                    $E9xFA=(bool)$E9xF9;
                }
                if ($E9xFA) {
                    $E9xzAF8=array();
                    $E9xzAF8["uniacid"]=UNIACID;
                    $E9xzAF8["user_id"]=$A_A__A__['id'];
                    $E9xzAF8["order_id"]=$A_A____A['id'];
                    $E9xzAF8["og_id"]=$A_A__AAA['id'];
                    $E9xzAF8["goods_id"]=$A_A__AAA['goods_id'];
                    $E9xzAF8["xd_uid"]=$A_A__AAA['user_id'];
                    $E9xzAF8["money"]=$A_A_A_A_;
                    $E9xzAF8["type"]=25;
                    $E9xzAF8["level"]=$A_A__A__['level'];
                    $E9xzAF8["status"]=1;
                    $E9xzAF8["is_daozhang"]=1;
                    $E9xzAF8["dztime"]=time();
                    $E9xzAF8["createtime"]=time();
                    unset($E9xtIF8);
                    $E9xtIF8=$E9xzAF8;
                    $A_A_AA__=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=Fenxiao::is_existenceCommission($A_A_AA__['order_id'],$A_A_AA__['og_id'],$A_A_AA__['type'],$A_A_AA__['user_id']);
                    $A_A_AA_A=$E9xtIF8;
                    $E9xU=empty($A_A_AA_A);
                    if(!($E9xU))goto L13518;
                    $E9xGiWq=isset($GLOBALS["Ox6070"]);
                    if ($E9xGiWq) {
                        unset($E9xtIF8);
                        $E9xtIF8=$GLOBALS["Ox6070"];
                        $Ox4215[56]=$E9xtIF8;
                        unset($E9xtIF8);
                        $E9xtIF8=$GLOBALS["Ox9250"];
                        $Ox9591[56]=$E9xtIF8;
                        unset($E9xtIF8);
                        $E9xtIF8=$GLOBALS["Ox9658"];
                        $Ox3350[56]=$E9xtIF8;
                        goto L10849;
                    }
                    unset($E9xtIF8);
                    $E9xtIF8=null;
                    $Ox4215[56]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=null;
                    $Ox9591[56]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=null;
                    $Ox3350[56]=$E9xtIF8;
                    L10849:
                    unset($E9xtIF8);
                    $E9xtIF8=1;
                    $Ox5140=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=56;
                    $GLOBALS["Ox6070"]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8="E9xTex1l";
                    $GLOBALS["Ox9250"]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8="0xT_____0";
                    $GLOBALS["Ox9658"]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=Db::name("bbfx_fenxiao_order")->insertGetId($A_A_AA__);
                    $A_A_AAA_=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=$A_A_AA__;
                    $A_A_AAAA=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=$A_A_AAA_;
                    $A_A_AAAA['id']=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=Fenxiao::getTypeText($A_A_AAAA['type']);
                    $A_AA____=$E9xtIF8;
                    $E9xU=empty($A_AA____);
                    if ($E9xU) {
                        unset($E9xtIF8);
                        $E9xtIF8="门店佣金";
                        $A_AA____=$E9xtIF8;
                    }
                    unset($E9xtIF8);
                    $E9xtIF8=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_AAAA['user_id'],$A_A_AAAA['money'],$A_A_AAAA['type'],$A_AA____,$A_A_AAAA);
                    $A_AA___A=$E9xtIF8;
                    unset($Ox5140);
                    unset($E9xtIF8);
                    $E9xtIF8=$Ox4215[56];
                    $GLOBALS["Ox6070"]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=$Ox9591[56];
                    $GLOBALS["Ox9250"]=$E9xtIF8;
                    unset($E9xtIF8);
                    $E9xtIF8=$Ox3350[56];
                    $GLOBALS["Ox9658"]=$E9xtIF8;
                    $E9xU=isset($E9xTrx1l);
                    if ($E9xU) {
                        throw $E9xTrx1l;
                    }
                    $E9xU=isset($E9xTex1l);
                    if(!($E9xU))goto L13518;
                    $E9xTex1lx=1;
                    throw $E9xTex1l;
                }
                L13518:
                self::setDealerCommission($A_A___A_,$A_A__AAA);
            }
            $E9x1i=$E9x1i+1;
            goto L5547;
        }
        return __json(1,'操作成功');
}public static function setDealerCommission($A_AAAAA_,$A_AAAAAA)
{
        $__xend_args=array($A_AAAAA_,$A_AAAAAA)+func_get_args();
        $A_AAAAA_=$__xend_args[0];
        $A_AAAAAA=$__xend_args[1];
        $E9xF8=(bool)empty($A_AAAAA_);
        $E9xF9=!$E9xF8;
        if ($E9xF9) {
            $E9xF8=(bool)empty($A_AAAAAA);
        }
        if ($E9xF8) {
            return __json(0,'订单信息错误');
        }
        $E9xvPvPvPF8='%' . $A_AAAAA_['province'];
        $E9xvPvPvPF9=$E9xvPvPvPF8 . '%';
        $E9xzAvPvPF8=array();
        $E9xzAvPvPF8[]='like';
        $E9xzAvPvPF8[]=$E9xvPvPvPF9;
        $E9xvPvPvPFA='%' . $A_AAAAA_['city'];
        $E9xvPvPvPFB=$E9xvPvPvPFA . '%';
        $E9xzAvPvPF9=array();
        $E9xzAvPvPF9[]='like';
        $E9xzAvPvPF9[]=$E9xvPvPvPFB;
        $E9xzAvPFA=array();
        $E9xzAvPFA["is_dealer"]=1;
        $E9xzAvPFA["dealer_province"]=$E9xzAvPvPF8;
        $E9xzAvPFA["dealer_city"]=$E9xzAvPvPF9;
        unset($E9xtIFC);
        $E9xtIFC=Db::name("bbfx_user")->where($E9xzAvPFA)->find();
        $A_AA_A__=$E9xtIFC;
        $E9xvPvPvPF8='%,' . $A_AAAAA_['id'];
        $E9xvPvPvPF9=$E9xvPvPvPF8 . ',%';
        $E9xzAvPvPF8=array();
        $E9xzAvPvPF8[]='like';
        $E9xzAvPvPF8[]=$E9xvPvPvPF9;
        $E9xzAvPF9=array();
        $E9xzAvPF9["is_dealer"]=1;
        $E9xzAvPF9["dealer_store"]=$E9xzAvPvPF8;
        unset($E9xtIFA);
        $E9xtIFA=Db::name("bbfx_user")->where($E9xzAvPF9)->find();
        $A_AA_A_A=$E9xtIFA;
        $E9xF8=(bool)empty($A_AA_A__);
        if ($E9xF8) {
            $E9xF8=(bool)empty($A_AA_A_A);
        }
        if ($E9xF8) {
            return __json(0,'没有经销商');
        }
        $E9xF8=!empty($A_AA_A__);
        if ($E9xF8) {
            $E9xF8=floatval($A_AA_A__['dealer_reward'])/100;
            $E9xF9=$E9xF8*$A_AAAAAA['price'];
            unset($E9xtIFA);
            $E9xtIFA=$E9xF9;
            unset($E9xtIF8);
            $E9xtIF8=$E9xtIFA;
            $A_AA_AA_=$E9xtIF8;
            $E9xF8=$A_AA_AA_>0;
            if(!($E9xF8))goto L20038;
            $E9xzAF8=array();
            $E9xzAF8["uniacid"]=UNIACID;
            $E9xzAF8["user_id"]=$A_AA_A__['id'];
            $E9xzAF8["order_id"]=$A_AAAAAA['order_id'];
            $E9xzAF8["og_id"]=$A_AAAAAA['id'];
            $E9xzAF8["goods_id"]=$A_AAAAAA['goods_id'];
            $E9xzAF8["xd_uid"]=$A_AAAAAA['user_id'];
            $E9xzAF8["money"]=$A_AA_AA_;
            $E9xzAF8["type"]=26;
            $E9xzAF8["level"]=$A_AA_A__['level'];
            $E9xzAF8["status"]=1;
            $E9xzAF8["is_daozhang"]=1;
            $E9xzAF8["extend"]="dealer_0";
            $E9xzAF8["dztime"]=time();
            $E9xzAF8["createtime"]=time();
            unset($E9xtIF8);
            $E9xtIF8=$E9xzAF8;
            $A_AA_AAA=$E9xtIF8;
            $E9xzAvPF8=array();
            $E9xzAvPF8["order_id"]=$A_AA_AAA['order_id'];
            $E9xzAvPF8["og_id"]=$A_AA_AAA['og_id'];
            $E9xzAvPF8["type"]=$A_AA_AAA['type'];
            $E9xzAvPF8["extend"]=$A_AA_AAA['extend'];
            unset($E9xtIF8);
            $E9xtIF8=Fenxiao::is_existenceCommission1($E9xzAvPF8);
            $A_AAA___=$E9xtIF8;
            $E9xU=empty($A_AAA___);
            if(!($E9xU))goto L20038;
            if (isset($GLOBALS["Ox6070"])) {
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox6070"];
                $Ox4215[196]=$E9xtIF8;
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox9250"];
                $Ox9591[196]=$E9xtIF8;
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox9658"];
                $Ox3350[196]=$E9xtIF8;
                goto L17867;
            }
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox4215[196]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox9591[196]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox3350[196]=$E9xtIF8;
            L17867:
            unset($E9xtIF8);
            $E9xtIF8=1;
            $Ox5140=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=196;
            $GLOBALS["Ox6070"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8="E9xTex5l";
            $GLOBALS["Ox9250"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8="0xT_____1";
            $GLOBALS["Ox9658"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=Db::name("bbfx_fenxiao_order")->insertGetId($A_AA_AAA);
            $A_AAA__A=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A_AA_AAA;
            $A_AAA_A_=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A_AAA__A;
            $A_AAA_A_['id']=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=Fenxiao::getTypeText($A_AAA_A_['type']);
            $A_AAA_AA=$E9xtIF8;
            $E9xU=empty($A_AAA_AA);
            if ($E9xU) {
                unset($E9xtIF8);
                $E9xtIF8="经销商佣金";
                $A_AAA_AA=$E9xtIF8;
            }
            unset($E9xtIF8);
            $E9xtIF8=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AAA_A_['user_id'],$A_AAA_A_['money'],$A_AAA_A_['type'],$A_AAA_AA,$A_AAA_A_);
            $A_AAAA__=$E9xtIF8;
            unset($Ox5140);
            unset($E9xtIF8);
            $E9xtIF8=$Ox4215[196];
            $GLOBALS["Ox6070"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$Ox9591[196];
            $GLOBALS["Ox9250"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$Ox3350[196];
            $GLOBALS["Ox9658"]=$E9xtIF8;
            $E9xU=isset($E9xTrx5l);
            if ($E9xU) {
                throw $E9xTrx5l;
            }
            $E9xU=isset($E9xTex5l);
            if(!($E9xU))goto L20038;
            $E9xTex5lx=1;
            throw $E9xTex5l;
        }
        L20038:
        $E9xF8=!empty($A_AA_A_A);
        if ($E9xF8) {
            $E9xF8=floatval($A_AA_A_A['dealer_store_reward'])/100;
            $E9xF9=$E9xF8*$A_AAAAAA['price'];
            unset($E9xtIFA);
            $E9xtIFA=$E9xF9;
            unset($E9xtIF8);
            $E9xtIF8=$E9xtIFA;
            $A_AA_AA_=$E9xtIF8;
            $E9xF8=$A_AA_AA_>0;
            if(!($E9xF8))goto L24412;
            $E9xzAF8=array();
            $E9xzAF8["uniacid"]=UNIACID;
            $E9xzAF8["user_id"]=$A_AA_A_A['id'];
            $E9xzAF8["order_id"]=$A_AAAAAA['order_id'];
            $E9xzAF8["og_id"]=$A_AAAAAA['id'];
            $E9xzAF8["goods_id"]=$A_AAAAAA['goods_id'];
            $E9xzAF8["xd_uid"]=$A_AAAAAA['user_id'];
            $E9xzAF8["money"]=$A_AA_AA_;
            $E9xzAF8["type"]=26;
            $E9xzAF8["level"]=$A_AA_A_A['level'];
            $E9xzAF8["status"]=1;
            $E9xzAF8["is_daozhang"]=1;
            $E9xzAF8["extend"]="dealer_1";
            $E9xzAF8["dztime"]=time();
            $E9xzAF8["createtime"]=time();
            unset($E9xtIF8);
            $E9xtIF8=$E9xzAF8;
            $A_AA_AAA=$E9xtIF8;
            $E9xzAvPF8=array();
            $E9xzAvPF8["order_id"]=$A_AA_AAA['order_id'];
            $E9xzAvPF8["og_id"]=$A_AA_AAA['og_id'];
            $E9xzAvPF8["type"]=$A_AA_AAA['type'];
            $E9xzAvPF8["extend"]=$A_AA_AAA['extend'];
            unset($E9xtIF8);
            $E9xtIF8=Fenxiao::is_existenceCommission1($E9xzAvPF8);
            $A_AAA___=$E9xtIF8;
            $E9xU=empty($A_AAA___);
            if(!($E9xU))goto L24412;
            if (isset($GLOBALS["Ox6070"])) {
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox6070"];
                $Ox4215[229]=$E9xtIF8;
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox9250"];
                $Ox9591[229]=$E9xtIF8;
                unset($E9xtIF8);
                $E9xtIF8=$GLOBALS["Ox9658"];
                $Ox3350[229]=$E9xtIF8;
                goto L22241;
            }
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox4215[229]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox9591[229]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=null;
            $Ox3350[229]=$E9xtIF8;
            L22241:
            unset($E9xtIF8);
            $E9xtIF8=1;
            $Ox5140=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=229;
            $GLOBALS["Ox6070"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8="E9xTex6j";
            $GLOBALS["Ox9250"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8="0xT_____2";
            $GLOBALS["Ox9658"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=Db::name("bbfx_fenxiao_order")->insertGetId($A_AA_AAA);
            $A_AAA__A=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A_AA_AAA;
            $A_AAA_A_=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$A_AAA__A;
            $A_AAA_A_['id']=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=Fenxiao::getTypeText($A_AAA_A_['type']);
            $A_AAA_AA=$E9xtIF8;
            $E9xU=empty($A_AAA_AA);
            if ($E9xU) {
                unset($E9xtIF8);
                $E9xtIF8="经销商佣金";
                $A_AAA_AA=$E9xtIF8;
            }
            unset($E9xtIF8);
            $E9xtIF8=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AAA_A_['user_id'],$A_AAA_A_['money'],$A_AAA_A_['type'],$A_AAA_AA,$A_AAA_A_);
            $A_AAAA__=$E9xtIF8;
            unset($Ox5140);
            unset($E9xtIF8);
            $E9xtIF8=$Ox4215[229];
            $GLOBALS["Ox6070"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$Ox9591[229];
            $GLOBALS["Ox9250"]=$E9xtIF8;
            unset($E9xtIF8);
            $E9xtIF8=$Ox3350[229];
            $GLOBALS["Ox9658"]=$E9xtIF8;
            $E9xU=isset($E9xTrx6j);
            if ($E9xU) {
                throw $E9xTrx6j;
            }
            $E9xU=isset($E9xTex6j);
            if(!($E9xU))goto L24412;
            $E9xTex6jx=1;
            throw $E9xTex6j;
        }
        L24412:
        return __json(1,'操作成功');
}
}
