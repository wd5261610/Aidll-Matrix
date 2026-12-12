<?php
// decompiled from ContributeVadded.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class ContributeVadded extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($FbutIH3);
        $FbutIH3=$_W['base'];
        $AA__AA__A_=$FbutIH3;
        if (empty($AA__AA__A_)) {
            unset($FbutIH3);
            $FbutIH3=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA__AA__A_=$FbutIH3;
        }
        if (!in_array('contribute_vadded',(array)$AA__AA__A_['pay_plugin'])) {
            $FbuzAH3=array();
            return $FbuzAH3;
        }
        return ($AA__AA__A_['contribute_vadded'] ?? null);
}public static function jiesuanConsumeMoney($AA_A_____A)
{
        $__xend_args=array($AA_A_____A)+func_get_args();
        $AA_A_____A=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AA__AA__AA=$FbutIH3;
        $FbuH3=$AA__AA__AA['status']!=1;
        if ($FbuH3) {
            return __json(0,'未开启');
        }
        unset($FbutIH3);
        $FbutIH3=max(0,$AA__AA__AA['consume_rate']);
        $AA__AA_A__=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=max(0,$AA__AA__AA['fundpool_rate']);
        $AA__AA_A_A=$FbutIH3;
        $FbuH3=$AA__AA_A__<=0;
        $FbuH5=(bool)$FbuH3;
        if ($FbuH5) {
            $FbuH4=$AA__AA_A_A<=0;
            $FbuH5=(bool)$FbuH4;
        }
        if ($FbuH5) {
            return __json(0,'未配置消费金额比例');
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['id']=$AA_A_____A;
        $FbuzAvPH3['is_pay']=1;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_order")->where($FbuzAvPH3)->find();
        $AA__AA_AA_=$FbutIH3;
        $FbuH4=(bool)empty($AA__AA_AA_);
        $FbuH5=!$FbuH4;
        if ($FbuH5) {
            $FbuH3=$AA__AA_AA_['type']==1;
            $FbuH4=(bool)$FbuH3;
        }
        if ($FbuH4) {
            return __json(0,'订单不存在');
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['uniacid']=UNIACID;
        $FbuzAvPH3['order_id']=$AA__AA_AA_['id'];
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_order_goods")->where($FbuzAvPH3)->select();
        $AA__AA_AAA=$FbutIH3;
        $FbuU=empty($AA__AA_AAA);
        if ($FbuU) {
            return __json(0,'订单商品不存在');
        }
        unset($FbuEc1);
        $FbuEc1=array();
        foreach($AA__AA_AAA as $AA__AAA___=>$AA__AAA__A){$FbuEc1[$AA__AAA___]=$AA__AAA__A;};
        $Fbu1i=0;
        L3566:
        $FbuH3=$Fbu1i<count($FbuEc1);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $AA__AAA___=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$AA__AAA___[$Fbu1i];
            $AA__AAA___=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$AA__AAA___];
            $AA__AAA__A=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=floatval($AA__AAA__A['profit_amount']);
            $AA__AAA_A_=$FbutIH3;
            $FbuH3=$AA__AAA_A_>0;
            if ($FbuH3) {
                unset($FbutIH3);
                $FbutIH3=$AA__AAA_A_;
                $AA__AAA__A['price']=$FbutIH3;
            }
            $FbuH3=$AA__AA_A__>0;
            if ($FbuH3) {
                $FbuvPH3=$AA__AA_A__/100;
                $FbuvPH4=$AA__AAA__A['price']*$FbuvPH3;
                unset($FbutIH5);
                $FbutIH5=round($FbuvPH4,6);
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $AA__AAA_AA=$FbutIH3;
                $FbuH3=$AA__AAA_AA>0;
                if(!($FbuH3))goto L7798;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                $FbuzAvPH3['type']=15;
                $FbuzAvPH3['item_type']=64;
                $FbuzAvPH3['item_id']=$AA__AAA__A['id'];
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_money_log")->where($FbuzAvPH3)->find();
                $AA__AAAA__=$FbutIH3;
                $FbuU=empty($AA__AAAA__);
                if(!($FbuU))goto L7798;
                $FbuzAvPH3=array();
                $FbuzAvPH3["uniacid"]=UNIACID;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_contribute_vadded")->lock(true)->where($FbuzAvPH3)->value("current_contribute");
                $AA__AAAA_A=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_user")->where($FbuzAvPH3)->sum("contribute_vadded");
                $AA__AAAAA_=$FbutIH3;
                $FbuH3=$AA__AAAAA_>0;
                if ($FbuH3) {
                    $FbuH3=$AA__AAAA_A/$AA__AAAAA_;
                    unset($FbutIH4);
                    $FbutIH4=$FbuH3;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $AA__AAAAAA=$FbutIH3;
                    $FbuvPH3=$AA__AAA_AA/$AA__AAAAAA;
                    unset($FbutIH4);
                    $FbutIH4=round($FbuvPH3,6);
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $AA_A______=$FbutIH3;
                    goto L7314;
                }
                unset($FbutIH3);
                $FbutIH3=$AA__AAA_AA;
                $AA_A______=$FbutIH3;
                L7314:
                $FbuH3=$AA_A______>0;
                if ($FbuH3) {
                    User::setUserMoney($AA__AA_AA_['user_id'],$AA_A______,15,64,'自购奖励',$AA__AAA__A);
                }
                self::setContribute($AA__AAA_AA,$AA__AA_AA_['user_id'],100005,'自购奖励',$AA__AAA__A);
            }
            L7798:
            $FbuH3=$AA__AA_A_A>0;
            if ($FbuH3) {
                $FbuvPH3=$AA__AA_A_A/100;
                $FbuvPH4=$AA__AAA__A['price']*$FbuvPH3;
                unset($FbutIH5);
                $FbutIH5=round($FbuvPH4,6);
                unset($FbutIH3);
                $FbutIH3=$FbutIH5;
                $AA__AAA_AA=$FbutIH3;
                $FbuH3=$AA__AAA_AA>0;
                if(!($FbuH3))goto L9391;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                $FbuzAvPH3['type']=100006;
                $FbuzAvPH3['pid']=$AA__AAA__A['id'];
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_contribute_vadded_log")->where($FbuzAvPH3)->find();
                $AA__AAAA__=$FbutIH3;
                $FbuU=empty($AA__AAAA__);
                if(!($FbuU))goto L9391;
                self::setContribute($AA__AAA_AA,$AA__AA_AA_['user_id'],100006,'订单结算',$AA__AAA__A);
            }
            L9391:
            $Fbu1i=$Fbu1i+1;
            goto L3566;
        }
        return __json(1,'操作成功');
}public static function jiesuanCommission($AA_A__AAA_)
{
        $__xend_args=array($AA_A__AAA_)+func_get_args();
        $AA_A__AAA_=$__xend_args[0];
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AA_A____A_=$FbutIH3;
        $FbuH3=$AA_A____A_['status']!=1;
        if ($FbuH3) {
            return __json(0,'未开启');
        }
        $FbuU=empty($AA_A__AAA_);
        if ($FbuU) {
            return __json(0,'订单不存在');
        }
        $FbuU=empty($AA_A____A_['rewards']);
        if ($FbuU) {
            return __json(0,'奖励不存在');
        }
        unset($FbutIH3);
        $FbutIH3=$AA_A____A_['rewards'];
        $AA_A____AA=$FbutIH3;
        $FbuzAH3=array();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $AA_A___A__=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=max(0,$AA_A____A_['reward_rate']);
        $AA_A___A_A=$FbutIH3;
        unset($FbuEc1);
        $FbuEc1=array();
        foreach($AA_A__AAA_ as $AA_A___AA_=>$AA_A___AAA){$FbuEc1[$AA_A___AA_]=$AA_A___AAA;};
        $Fbu1i=0;
        L11093:
        $FbuH3=$Fbu1i<count($FbuEc1);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=array_keys($FbuEc1);
            $AA_A___AA_=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$AA_A___AA_[$Fbu1i];
            $AA_A___AA_=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$FbuEc1[$AA_A___AA_];
            $AA_A___AAA=$FbutIH3;
            $FbuU=in_array($AA_A___AAA['type'],$AA_A____AA);
            if ($FbuU) {
                unset($FbutIH3);
                $FbutIH3=Fenxiao::getTypeText($AA_A___AAA['type']);
                $AA_A__A___=$FbutIH3;
                $FbuU=empty($AA_A__A___);
                if ($FbuU) {
                    unset($FbutIH3);
                    $FbutIH3="佣金结算";
                    $AA_A__A___=$FbutIH3;
                }
                $FbuGiWq=isset($GLOBALS["Ox6070"]);
                if ($FbuGiWq) {
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox6070"];
                    $Ox4215[160]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9250"];
                    $Ox9591[160]=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=$GLOBALS["Ox9658"];
                    $Ox3350[160]=$FbutIH3;
                    goto L13347;
                }
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox4215[160]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox9591[160]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=null;
                $Ox3350[160]=$FbutIH3;
                L13347:
                unset($FbutIH3);
                $FbutIH3=1;
                $Ox5140=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=160;
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="FbuTex4k";
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3="0xT_____0";
                $GLOBALS["Ox9658"]=$FbutIH3;
                Db::startTrans();
                $FbuzAvPH3=array();
                $FbuzAvPH3["uniacid"]=UNIACID;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_contribute_vadded")->lock(true)->where($FbuzAvPH3)->value("current_contribute");
                $AA_A__A__A=$FbutIH3;
                $FbuzAvPH3=array();
                $FbuzAvPH3['uniacid']=UNIACID;
                unset($FbutIH3);
                $FbutIH3=Db::name("bbfx_user")->where($FbuzAvPH3)->sum("contribute_vadded");
                $AA_A__A_A_=$FbutIH3;
                $FbuH3=$AA_A__A_A_>0;
                if ($FbuH3) {
                    $FbuH3=$AA_A__A__A/$AA_A__A_A_;
                    unset($FbutIH4);
                    $FbutIH4=$FbuH3;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $AA_A__A_AA=$FbutIH3;
                    $FbuvPH3=$AA_A___AAA['money']/$AA_A__A_AA;
                    unset($FbutIH4);
                    $FbutIH4=round($FbuvPH3,6);
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH4;
                    $AA_A__AA__=$FbutIH3;
                    goto L14743;
                }
                unset($FbutIH3);
                $FbutIH3=$AA_A___AAA['money'];
                $AA_A__AA__=$FbutIH3;
                L14743:
                $FbuH3=$AA_A__AA__>0;
                if ($FbuH3) {
                    User::setUserMoney($AA_A___AAA['user_id'],$AA_A__AA__,15,63,$AA_A__A___,$AA_A___AAA);
                }
                $FbuH3=$AA_A___A_A>0;
                if ($FbuH3) {
                    $FbuH3=$AA_A___A_A/100;
                    $FbuH4=$AA_A___AAA['money']*$FbuH3;
                    unset($FbutIH5);
                    $FbutIH5=$FbuH4;
                    unset($FbutIH3);
                    $FbutIH3=$FbutIH5;
                    $AA_A__AA__=$FbutIH3;
                    unset($FbutIH3);
                    $FbutIH3=round($AA_A__AA__,6);
                    $AA_A__AA__=$FbutIH3;
                    $FbuH3=$AA_A__AA__>0;
                    if(!($FbuH3))goto L15957;
                    self::setContribute($AA_A__AA__,$AA_A___AAA['user_id'],$AA_A___AAA['type'],$AA_A__A___,$AA_A___AAA);
                }
                L15957:
                $FbuzAvPH3=array();
                $FbuzAvPH3['id']=$AA_A___AAA['id'];
                $FbuzAvPH4=array();
                $FbuzAvPH4['is_daozhang']=1;
                $FbuzAvPH4['dztime']=time();
                Db::name("bbfx_fenxiao_order")->where($FbuzAvPH3)->update($FbuzAvPH4);
                Db::commit();
                unset($Ox5140);
                unset($FbutIH3);
                $FbutIH3=$Ox4215[160];
                $GLOBALS["Ox6070"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox9591[160];
                $GLOBALS["Ox9250"]=$FbutIH3;
                unset($FbutIH3);
                $FbutIH3=$Ox3350[160];
                $GLOBALS["Ox9658"]=$FbutIH3;
                $FbuU=isset($FbuRtx4kx);
                if ($FbuU) {
                    return $FbuRtx4k;
                }
                $FbuU=isset($FbuTrx4k);
                if ($FbuU) {
                    throw $FbuTrx4k;
                }
                $FbuU=isset($FbuTex4k);
                if(!($FbuU))goto L18382;
                $FbuTex4kx=1;
                throw $FbuTex4k;
            } else {
                unset($FbutIH3);
                $FbutIH3=$AA_A___AAA;
                $AA_A___A__[]=$FbutIH3;
            }
            L18382:
            $Fbu1i=$Fbu1i+1;
            goto L11093;
        }
        return __json(1,'操作成功',$AA_A___A__);
}public static function setContribute($AA_A_A_A__,$AA_A_A_A_A,$AA_A_A_AA_,$AA_A_A_AAA,$AA_A_AA___=[])
{
        $__xend_args=array($AA_A_A_A__,$AA_A_A_A_A,$AA_A_A_AA_,$AA_A_A_AAA,$AA_A_AA___)+func_get_args();
        $AA_A_A_A__=$__xend_args[0];
        $AA_A_A_A_A=$__xend_args[1];
        $AA_A_A_AA_=$__xend_args[2];
        $AA_A_A_AAA=$__xend_args[3];
        $AA_A_AA___=$__xend_args[4];
        $FbuH3=$AA_A_A_A__==0;
        if ($FbuH3) {
            return __json(0,'贡献分不能为0');
        }
        $FbuGiWq=isset($GLOBALS["Ox6070"]);
        if ($FbuGiWq) {
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox6070"];
            $Ox4215[291]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9250"];
            $Ox9591[291]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=$GLOBALS["Ox9658"];
            $Ox3350[291]=$FbutIH3;
        } else {
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox4215[291]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox9591[291]=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=null;
            $Ox3350[291]=$FbutIH3;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=291;
        $GLOBALS["Ox9250"]="FbuTex8b";
        $GLOBALS["Ox9658"]="0xT_____1";
        Db::startTrans();
        $FbuzAvPH3=array();
        $FbuzAvPH3["uniacid"]=UNIACID;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_contribute_vadded")->lock(true)->where($FbuzAvPH3)->value("current_contribute");
        $AA_A__AAAA=$FbutIH3;
        $FbuH3=$AA_A_A_A__>0;
        if (!($FbuH3)) {
            $FbuzAvPH3=array();
            $FbuzAvPH3["uniacid"]=UNIACID;
            Db::name("bbfx_contribute_vadded")->where($FbuzAvPH3)->setInc("current_contribute",$AA_A_A_A__);
        } else {
            if (abs($AA_A_A_A__)>$AA_A__AAAA) {
                $FbuRtx8b=__json(0,"贡献分不足");
                $FbuRtx8bx=1;
                goto L23147;
            }
            $FbuzAvPH3=array();
            $FbuzAvPH3["uniacid"]=UNIACID;
            Db::name("bbfx_contribute_vadded")->where($FbuzAvPH3)->setDec("current_contribute",abs($AA_A_A_A__));
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3["uniacid"]=UNIACID;
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_contribute_vadded")->where($FbuzAvPH3)->value("current_contribute");
        $AA_A_A____=$FbutIH3;
        $FbuzAH3=array();
        $FbuzAH3["uniacid"]=UNIACID;
        $FbuzAH3["user_id"]=$AA_A_A_A_A;
        $FbuzAH3["type"]=$AA_A_A_AA_;
        $FbuzAH3["money"]=$AA_A_A_A__;
        $FbuzAH3["before"]=$AA_A__AAAA;
        $FbuzAH3["after"]=$AA_A_A____;
        $FbuzAH3["remark"]=$AA_A_A_AAA;
        $FbuzAH3["info"]=iserializer($AA_A_AA___);
        $FbuzAH3["createtime"]=time();
        unset($FbutIH3);
        $FbutIH3=$FbuzAH3;
        $AA_A_A___A=$FbutIH3;
        $FbuH3=!empty($AA_A_AA___['id']);
        if ($FbuH3) {
            unset($FbutIH3);
            $FbutIH3=$AA_A_AA___['id'];
            $AA_A_A___A['pid']=$FbutIH3;
        }
        unset($FbutIH3);
        $FbutIH3=Db::name("bbfx_contribute_vadded_log")->insertGetId($AA_A_A___A);
        $AA_A_A__A_=$FbutIH3;
        Db::commit();
        L23147:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[291];
        $GLOBALS["Ox9250"]=$Ox9591[291];
        $GLOBALS["Ox9658"]=$Ox3350[291];
        $FbuU=isset($FbuRtx8bx);
        if ($FbuU) {
            return $FbuRtx8b;
        }
        $FbuU=isset($FbuTrx8b);
        if ($FbuU) {
            throw $FbuTrx8b;
        }
        $FbuU=isset($FbuTex8b);
        if ($FbuU) {
            $FbuTex8bx=1;
            throw $FbuTex8b;
        }
        $FbuzAvPH3=array();
        $FbuzAvPH3['id']=$AA_A_A__A_;
        return __json(1,'操作成功',$FbuzAvPH3);
}public static function latestData()
{
        $__xend_args=array()+func_get_args();
        unset($FbutIH3);
        $FbutIH3=self::getSet();
        $AA_A_AA__A=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $AA_A_AA_A_=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $AA_A_AA_AA=$FbutIH3;
        unset($FbutIH3);
        $FbutIH3=0;
        $AA_A_AAA__=$FbutIH3;
        $FbuH3=$AA_A_AA__A['status']==1;
        if ($FbuH3) {
            $FbuzAvPvPH3=array();
            $FbuzAvPvPH3["uniacid"]=UNIACID;
            unset($FbutIH3);
            $FbutIH3=bd_number(Db::name("bbfx_contribute_vadded")->where($FbuzAvPvPH3)->value("current_contribute"));
            $AA_A_AA_A_=$FbutIH3;
            $FbuzAvPH3=array();
            $FbuzAvPH3['uniacid']=UNIACID;
            unset($FbutIH3);
            $FbutIH3=Db::name("bbfx_user")->where($FbuzAvPH3)->sum("contribute_vadded");
            $AA_A_AA_AA=$FbutIH3;
            unset($FbutIH3);
            $FbutIH3=round($AA_A_AA_AA,6);
            $AA_A_AA_AA=$FbutIH3;
            $FbuH3=$AA_A_AA_AA>0;
            if(!($FbuH3))goto L25409;
            $FbuvPH3=$AA_A_AA_A_/$AA_A_AA_AA;
            unset($FbutIH4);
            $FbutIH4=round($FbuvPH3,6);
            unset($FbutIH3);
            $FbutIH3=$FbutIH4;
            $AA_A_AAA__=$FbutIH3;
        }
        L25409:
        $FbuzAH3=array();
        $FbuzAH3["current_contribute"]=floatval($AA_A_AA_A_);
        $FbuzAH3["user_contribute_total"]=floatval($AA_A_AA_AA);
        $FbuzAH3["current_price"]=floatval($AA_A_AAA__);
        return $FbuzAH3;
}
}
