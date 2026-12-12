<?php
// decompiled from Saward.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class Saward extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($T6xtICB);
        $T6xtICB=$_W['base'];
        $A_AA__AA=$T6xtICB;
        if (empty($A_AA__AA)) {
            unset($T6xtICB);
            $T6xtICB=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AA__AA=$T6xtICB;
        }
        if (!in_array('saward',(array)$A_AA__AA['pay_plugin'])) {
            $T6xzACB=array();
            return $T6xzACB;
        }
        return ($A_AA__AA['saward'] ?? null);
}public static function setCommission($AA__A___)
{
        $__xend_args=array($AA__A___)+func_get_args();
        $AA__A___=$__xend_args[0];
        unset($T6xtICB);
        $T6xtICB=self::getSet();
        $A_AA_A__=$T6xtICB;
        $T6xCB=$A_AA_A__['status']!=1;
        if ($T6xCB) {
            return __json(0,'未开启奖项');
        }
        unset($T6xtICB);
        $T6xtICB=User::getInfo($AA__A___);
        $A_AA_A_A=$T6xtICB;
        $T6xU=empty($A_AA_A_A);
        if ($T6xU) {
            return __json(0,'用户信息错误');
        }
        $T6xCB=$A_AA_A_A['is_distributor']!=1;
        $T6xCD=(bool)$T6xCB;
        if (!$T6xCD) {
            $T6xCC=$A_AA_A_A['distributor_status']!=1;
            $T6xCD=(bool)$T6xCC;
        }
        if ($T6xCD) {
            return __json(0,'用户还不是分销商身份');
        }
        unset($T6xtICB);
        $T6xtICB=$A_AA_A__['reward'];
        $A_AA_AA_=$T6xtICB;
        $T6xU=empty($A_AA_AA_);
        if ($T6xU) {
            return __json(0,'未配置奖励');
        }
        $T6xzAvPCB=array();
        $T6xzAvPCB['uniacid']=UNIACID;
        $T6xzAvPCB['sup_uid']=$A_AA_A_A['id'];
        $T6xzAvPCB['status']=1;
        unset($T6xtICB);
        $T6xtICB=Db::name("bbfx_user")->where($T6xzAvPCB)->field("id,is_distributor,distributor_status")->select();
        $A_AA_AAA=$T6xtICB;
        $T6xU=empty($A_AA_AAA);
        if ($T6xU) {
            return __json(0,'未分享');
        }
        $T6xzACB=array();
        unset($T6xtICB);
        $T6xtICB=$T6xzACB;
        $A_AAA___=$T6xtICB;
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($A_AA_AAA as $A_AAA__A=>$A_AAA_A_){$T6xEc1[$A_AAA__A]=$A_AAA_A_;};
        $T6x1i=0;
        L3654:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $A_AAA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$A_AAA__A[$T6x1i];
            $A_AAA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$A_AAA__A];
            $A_AAA_A_=$T6xtICB;
            $T6xCB=$A_AA_A_A['is_distributor']==1;
            $T6xCD=(bool)$T6xCB;
            if ($T6xCD) {
                $T6xCC=$A_AA_A_A['distributor_status']==1;
                $T6xCD=(bool)$T6xCC;
            }
            if (!($T6xCD)) {
                if (empty($A_AAA___[-1])) {
                    unset($T6xtICB);
                    $T6xtICB=0;
                    $A_AAA___[-1]=$T6xtICB;
                }
                $T6xCB=$A_AAA___[-1]+1;
                unset($T6xtICC);
                $T6xtICC=$T6xCB;
                unset($T6xtICB);
                $T6xtICB=$T6xtICC;
                $A_AAA___[-1]=$T6xtICB;
                $T6xnWCB=$A_AAA___[-1];
            } else {
                if (empty($A_AAA___[$A_AAA_A_['id']])) {
                    unset($T6xtICB);
                    $T6xtICB=0;
                    $A_AAA___[$A_AAA_A_['id']]=$T6xtICB;
                }
                $T6xCB=$A_AAA___[$A_AAA_A_['id']]+1;
                unset($T6xtICC);
                $T6xtICC=$T6xCB;
                unset($T6xtICB);
                $T6xtICB=$T6xtICC;
                $A_AAA___[$A_AAA_A_['id']]=$T6xtICB;
                $T6xnWCB=$A_AAA___[$A_AAA_A_['id']];
            }
            $T6x1i=$T6x1i+1;
            goto L3654;
        }
        unset($T6xEc1);
        $T6xEc1=array();
        foreach($A_AA_AA_ as $A_AAA__A=>$A_AAA_AA){$T6xEc1[$A_AAA__A]=$A_AAA_AA;};
        $T6x1i=0;
        L6513:
        $T6xCB=$T6x1i<count($T6xEc1);
        if ($T6xCB) {
            unset($T6xtICB);
            $T6xtICB=array_keys($T6xEc1);
            $A_AAA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$A_AAA__A[$T6x1i];
            $A_AAA__A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=$T6xEc1[$A_AAA__A];
            $A_AAA_AA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=intval($A_AAA_AA['num']);
            $A_AAAA__=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=intval($A_AAA_AA['level']);
            $A_AAAA_A=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=intval($A_AAA_AA['reward']);
            $A_AAAAA_=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=intval($A_AAA_AA['score_reward']);
            $A_AAAAAA=$T6xtICB;
            unset($T6xtICB);
            $T6xtICB=intval($A_AAA___[$A_AAAA_A]);
            $A_AA_AAA=$T6xtICB;
            $T6xCB=$A_AAAA__ . "_";
            $T6xCC=$T6xCB . $A_AAAA_A;
            unset($T6xtICD);
            $T6xtICD=$T6xCC;
            unset($T6xtICB);
            $T6xtICB=$T6xtICD;
            $AA______=$T6xtICB;
            $T6xCB=$A_AAAA__>0;
            $T6xCD=(bool)$T6xCB;
            if ($T6xCD) {
                $T6xCC=$A_AA_AAA>=$A_AAAA__;
                $T6xCD=(bool)$T6xCC;
            }
            if ($T6xCD) {
                $T6xzAvPCB=array();
                $T6xzAvPCB['uniacid']=UNIACID;
                $T6xzAvPCB['user_id']=$A_AA_A_A['id'];
                $T6xzAvPCB['type']=45;
                $T6xzAvPCB['extend']=$AA______;
                unset($T6xtICB);
                $T6xtICB=Db::name("bbfx_fenxiao_order")->where($T6xzAvPCB)->find();
                $AA_____A=$T6xtICB;
                $T6xCC=(bool)empty($AA_____A);
                if ($T6xCC) {
                    $T6xCB=$A_AAAAA_>0;
                    $T6xCC=(bool)$T6xCB;
                }
                if ($T6xCC) {
                    $T6xzACB=array();
                    $T6xzACB["uniacid"]=UNIACID;
                    $T6xzACB["user_id"]=$A_AA_A_A['id'];
                    $T6xzACB["order_id"]=0;
                    $T6xzACB["og_id"]=0;
                    $T6xzACB["goods_id"]=0;
                    $T6xzACB["xd_uid"]=0;
                    $T6xzACB["money"]=$A_AAAAA_;
                    $T6xzACB["type"]=45;
                    $T6xzACB["level"]=0;
                    $T6xzACB["status"]=1;
                    $T6xzACB["is_daozhang"]=1;
                    $T6xzACB["extend"]=$AA______;
                    $T6xzACB["dztime"]=time();
                    $T6xzACB["createtime"]=time();
                    unset($T6xtICB);
                    $T6xtICB=$T6xzACB;
                    $AA____A_=$T6xtICB;
                    $T6xGiWq=isset($GLOBALS["Ox6070"]);
                    if ($T6xGiWq) {
                        unset($T6xtICB);
                        $T6xtICB=$GLOBALS["Ox6070"];
                        $Ox4215[97]=$T6xtICB;
                        unset($T6xtICB);
                        $T6xtICB=$GLOBALS["Ox9250"];
                        $Ox9591[97]=$T6xtICB;
                        unset($T6xtICB);
                        $T6xtICB=$GLOBALS["Ox9658"];
                        $Ox3350[97]=$T6xtICB;
                        goto L10468;
                    }
                    unset($T6xtICB);
                    $T6xtICB=null;
                    $Ox4215[97]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=null;
                    $Ox9591[97]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=null;
                    $Ox3350[97]=$T6xtICB;
                    L10468:
                    unset($T6xtICB);
                    $T6xtICB=1;
                    $Ox5140=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=97;
                    $GLOBALS["Ox6070"]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB="T6xTex2r";
                    $GLOBALS["Ox9250"]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB="0xT_____0";
                    $GLOBALS["Ox9658"]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=Db::name("bbfx_fenxiao_order")->insertGetId($AA____A_);
                    $AA____AA=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=$AA____A_;
                    $AA_____A=$T6xtICB;
                    if ($AA____AA) {
                        unset($T6xtICB);
                        $T6xtICB=$AA____AA;
                        $AA_____A['id']=$T6xtICB;
                        unset($T6xtICB);
                        $T6xtICB=Fenxiao::getTypeText($AA_____A['type']);
                        $AA___A__=$T6xtICB;
                        if (empty($AA___A__)) {
                            unset($T6xtICB);
                            $T6xtICB="佣金结算";
                            $AA___A__=$T6xtICB;
                        }
                        unset($T6xtICB);
                        $T6xtICB=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA_____A['user_id'],$AA_____A['money'],$AA_____A['type'],$AA___A__,$AA_____A);
                        $AA___A_A=$T6xtICB;
                    }
                    unset($Ox5140);
                    unset($T6xtICB);
                    $T6xtICB=$Ox4215[97];
                    $GLOBALS["Ox6070"]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=$Ox9591[97];
                    $GLOBALS["Ox9250"]=$T6xtICB;
                    unset($T6xtICB);
                    $T6xtICB=$Ox3350[97];
                    $GLOBALS["Ox9658"]=$T6xtICB;
                    $T6xU=isset($T6xTrx2r);
                    if ($T6xU) {
                        throw $T6xTrx2r;
                    }
                    $T6xU=isset($T6xTex2r);
                    if(!($T6xU))goto L13343;
                    $T6xTex2rx=1;
                    throw $T6xTex2r;
                }
                L13343:
                $T6xCB=$A_AAAAAA>0;
                if(!($T6xCB))goto L14301;
                $T6xzAvPCB=array();
                $T6xzAvPCB['uniacid']=UNIACID;
                $T6xzAvPCB['user_id']=$A_AA_A_A['id'];
                $T6xzAvPCB['type']=2;
                $T6xzAvPCB['item_type']=45;
                $T6xzAvPCB['extend']=$AA______;
                unset($T6xtICB);
                $T6xtICB=Db::name("bbfx_money_log")->where($T6xzAvPCB)->find();
                $AA___AAA=$T6xtICB;
                $T6xU=empty($AA___AAA);
                if(!($T6xU))goto L14301;
                $T6xzAvPCB=array();
                $T6xzAvPCB['extend']=$AA______;
                User::setUserMoney($A_AA_A_A['id'],$A_AAAAAA,2,51,"分享奖励",$T6xzAvPCB);
            }
            L14301:
            $T6x1i=$T6x1i+1;
            goto L6513;
        }
        return;
}
}
