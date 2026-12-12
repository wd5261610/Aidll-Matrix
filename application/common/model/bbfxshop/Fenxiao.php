<?php
// decompiled from Fenxiao.php.decrypted.php
namespace app\common\model\bbfxshop;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Abonus;use app\common\model\bbfxshop\DoubleTrack;use app\common\model\bbfxshop\Management;use app\common\model\bbfxshop\Pingji;use app\common\model\bbfxshop\Repurchasepingji;use app\common\model\bbfxshop\Jiandan;use app\common\model\bbfxshop\Jicha;use app\common\model\bbfxshop\Ladderabonus;use app\common\model\bbfxshop\Ladderpush;use app\common\model\bbfxshop\DirectpushJiandan;use app\common\model\bbfxshop\Below;use app\common\model\bbfxshop\TeamBuilding;use app\common\model\bbfxshop\DirectpushTeam;use app\common\model\bbfxshop\Chaoyue;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\Ladderpingji;use app\common\model\bbfxshop\Npingji;use app\common\model\bbfxshop\BelowWelfare;use app\common\model\bbfxshop\Merchant;use app\common\model\bbfxshop\FenxiaoCommon;use think\Db;use think\Cache;
class Fenxiao extends FenxiaoCommon{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A__AA__AA__=$OcxtII5;
        if (empty($A__AA__AA__)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__AA__AA__=$OcxtII5;
        }
        if (!in_array('fenxiao',(array)$A__AA__AA__['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['agent'];
        $A__AA__AA__['fenxiao']['agent']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['chaoyue'];
        $A__AA__AA__['fenxiao']['chaoyue']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['npingji'];
        $A__AA__AA__['fenxiao']['npingji']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['pyramid'];
        $A__AA__AA__['fenxiao']['pyramid']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['leveljicha'];
        $A__AA__AA__['fenxiao']['leveljicha']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['scorereward'];
        $A__AA__AA__['fenxiao']['scorereward']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['merchant'];
        $A__AA__AA__['fenxiao']['merchant']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['management'];
        $A__AA__AA__['fenxiao']['management']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['abonus'];
        $A__AA__AA__['fenxiao']['abonus']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['pingji'];
        $A__AA__AA__['fenxiao']['pingji']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__['ladderpush'];
        $A__AA__AA__['fenxiao']['ladderpush']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AA__AA__;
        $A__AA__AA__['fenxiao']['base']=$OcxtII5;
        return ($A__AA__AA__['fenxiao'] ?? null);
}public static function settlement($A__AA_AAAAA,$A__AAA_____=0)
{
        $__xend_args=array($A__AA_AAAAA,$A__AAA_____)+func_get_args();
        $A__AA_AAAAA=$__xend_args[0];
        $A__AAA_____=$__xend_args[1];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__AA__AA_A=$OcxtII5;
        $OcxI5=$A__AA__AA_A['status']==1;
        if ($OcxI5) {
            $OcxI5=$A__AAA_____==1;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5["uniacid"]=UNIACID;
                $OcxzAvPI5["id"]=$A__AA_AAAAA;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->find();
                $A__AA__AAA_=$OcxtII5;
                goto L4119;
            }
            $OcxI5=$A__AAA_____==2;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5["uniacid"]=UNIACID;
                $OcxzAvPI5["id"]=$A__AA_AAAAA;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_deposit_release_order")->where($OcxzAvPI5)->find();
                $A__AA__AAA_=$OcxtII5;
                goto L4119;
            }
            $OcxI5=$A__AAA_____==3;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5["uniacid"]=UNIACID;
                $OcxzAvPI5["id"]=$A__AA_AAAAA;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_scoreshop_order")->where($OcxzAvPI5)->find();
                $A__AA__AAA_=$OcxtII5;
                goto L4119;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$A__AA_AAAAA;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI5)->find();
            $A__AA__AAA_=$OcxtII5;
            L4119:
            $OcxI5=!empty($A__AA__AAA_);
            if(!($OcxI5))goto L14622;
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A__AA__AAA_['user_id']);
            $A__AA__AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $A__AA_A____=$OcxtII5;
            $OcxI5=$A__AA__AA_A['is_selfbuy']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AA__AAAA['is_distributor']==1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$A__AA__AAAA['distributor_status']==1;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=$A__AA__AAAA['id'];
                $A__AA_A___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AA_A___A;
                $A__AA_A____=$OcxtII5;
                goto L5243;
            }
            unset($OcxtII5);
            $OcxtII5=$A__AA__AAAA['sup_uid'];
            $A__AA_A___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AA__AAAA['first_sup_uid'];
            $A__AA_A____=$OcxtII5;
            L5243:
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Pyramid::getSet()['pingji_calculate'];
            $A__AA_A__A_=$OcxtII5;
            $OcxI5=$A__AA_A____==0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AA_A___A;
                $A__AA_A____=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\FenxiaoLevel::getLevels();
            $A__AA_A__AA=$OcxtII5;
            $OcxI5=$A__AAA_____==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=iunserializer($A__AA__AAA_['info']);
                $A__AA_A_A__=$OcxtII5;
                $OcxI5=$A__AA_A_A__['is_fenxiao']==1;
                if(!($OcxI5))goto L14622;
                $OcxI5=$A__AA_A__A_==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AA_A____;
                    $A__AA_A___A=$OcxtII5;
                }
                \app\common\model\bbfxshop\Card::setOrdinaryCommission($A__AA_A___A,$A__AA__AAA_,$A__AA_A__AA);
                goto L14622;
            }
            $OcxI5=$A__AAA_____==2;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=\app\common\model\bbfxshop\DepositRelease::getCommissionSet($A__AA__AAA_,$A__AA_A__AA);
                $A__AA_A_A_A=$OcxtII5;
                if ($A__AA_A__A_==1) {
                    \app\common\model\bbfxshop\DepositRelease::setOrdinaryCommission($A__AA_A____,$A__AA__AAA_,$A__AA_A__AA,$A__AA_A_A_A);
                    goto L6937;
                }
                \app\common\model\bbfxshop\DepositRelease::setOrdinaryCommission($A__AA_A___A,$A__AA__AAA_,$A__AA_A__AA,$A__AA_A_A_A);
                L6937:
                Jiandan::setJiandanCommission($A__AA_A___A,$A__AA__AAA_,$A__AA_A_A_A,2);
                goto L14622;
            }
            $OcxI5=$A__AAA_____==3;
            if ($OcxI5) {
                \app\common\model\bbfxshop\ScoreshopFenxiao::setOrdinaryCommission($A__AA__AAA_,$A__AA_A__AA);
                goto L14622;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A__AA_A_AA_=$OcxtII5;
            $OcxI5=$A__AA__AAA_['mid']>0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$A__AA__AAA_['mid'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_merchant")->where($OcxzAvPI5)->find();
                $A__AA_A_AAA=$OcxtII5;
                $OcxI6=(bool)empty($A__AA_A_AAA);
                if (!$OcxI6) {
                    $OcxI5=$A__AA__AA_A['merchant']['is_fenxiao']!=1;
                    $OcxI6=(bool)$OcxI5;
                }
                $OcxI8=(bool)$OcxI6;
                if (!$OcxI8) {
                    $OcxI7=$A__AA_A_AAA['is_fenxiao']!=1;
                    $OcxI8=(bool)$OcxI7;
                }
                if ($OcxI8) {
                    return false;
                }
                unset($OcxtII5);
                $OcxtII5=round($A__AA_A_AAA['commission_rate'],2);
                $A__AA_A_AA_=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=$A__AA_A_AA_;
            $A__AA__AAA_['merchant_commission_rate']=$OcxtII5;
            $OcxI5=$A__AA__AA_A['is_withdrawal_limit']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AA__AAAA['is_tixian_activate']==0;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI5=$A__AA__AA_A['abonus']['condition_type']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AA__AA_A['abonus']['achievement_calculate']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                Abonus::setAbonusAuth($A__AA__AAA_['user_id']);
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["order_id"]=$A__AA__AAA_['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->select();
            $A__AA_AA___=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__AA_AA___ as $A__AA_AA__A=>$A__AA_AA_A_){$OcxEc1[$A__AA_AA__A]=$A__AA_AA_A_;};
            $Ocx1i=0;
            L9454:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__AA_AA__A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AA_AA__A[$Ocx1i];
                $A__AA_AA__A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__AA_AA__A];
                $A__AA_AA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AA_AA_A_['price'];
                $A__AA_AA_A_['real_price']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=floatval($A__AA_AA_A_['profit_amount']);
                $A__AA_AA_AA=$OcxtII5;
                $OcxI5=$A__AA_AA_AA>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$A__AA_AA_AA;
                    $A__AA_AA_A_['price']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=iunserializer($A__AA_AA_A_['goods_info']);
                $A__AA_AAA__=$OcxtII5;
                $OcxI5=$A__AA_AAA__['is_fenxiao']==1;
                if ($OcxI5) {
                    $OcxI5=$A__AA__AAA_['mid']>0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=round($A__AA_AAA__['merchant_commission_rate'],2);
                        $A__AA_AAA_A=$OcxtII5;
                        $OcxI5=$A__AA_AAA_A>0;
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=$A__AA_AAA_A;
                            $A__AA_A_AA_=$OcxtII5;
                        }
                        $OcxI5=$A__AA_A_AA_>0;
                        if ($OcxI5) {
                            $OcxvPI5=$A__AA_A_AA_/100;
                            $OcxvPI6=$OcxvPI5*$A__AA_AA_A_['price'];
                            unset($OcxtII7);
                            $OcxtII7=round($OcxvPI6,2);
                            unset($OcxtII5);
                            $OcxtII5=$OcxtII7;
                            $A__AA_AA_A_['price']=$OcxtII5;
                            goto L11640;
                        }
                        unset($OcxtII5);
                        $OcxtII5=0;
                        $A__AA_AA_A_['price']=$OcxtII5;
                    }
                    L11640:
                    if (in_array(10,$A__AA__AA_A['up_type'])) {
                        $OcxzAvPI5=array();
                        $OcxzAvPI5['id']=$A__AA_AA_A_['id'];
                        $OcxzAvPI6=array();
                        $OcxzAvPI6['upgrade_score']=intval($A__AA_AAA__['upgrade_score']);
                        Db::name("bbfx_order_goods")->where($OcxzAvPI5)->update($OcxzAvPI6);
                    }
                    unset($OcxtII5);
                    $OcxtII5=self::getCommissionSet($A__AA_A__AA,$A__AA_AA_A_,$A__AA__AAAA);
                    $A__AA_AAAA_=$OcxtII5;
                    Jiandan::setJiandanCommission($A__AA_A___A,$A__AA_AA_A_,$A__AA_AAAA_);
                    DirectpushJiandan::setDirectpushJiandanRewardCommission($A__AA_A___A,$A__AA_AA_A_);
                    $OcxI5=$A__AA_A__A_==1;
                    if ($OcxI5) {
                        self::setOrdinaryCommission($A__AA_A____,$A__AA_AA_A_,$A__AA_AAAA_,$A__AA__AAAA);
                        goto L12784;
                    }
                    self::setOrdinaryCommission($A__AA_A___A,$A__AA_AA_A_,$A__AA_AAAA_,$A__AA__AAAA);
                    L12784:
                    Npingji::setCommission($A__AA_AA_A_,$A__AA_AAAA_,$A__AA_A___A);
                    Pingji::setPingjiCommission($A__AA_AA_A_,$A__AA_AAAA_,$A__AA_A___A);
                    Repurchasepingji::setPingjiCommission($A__AA_AA_A_,$A__AA_AAAA_,$A__AA__AAAA);
                    Chaoyue::setChaoyueCommission($A__AA_AA_A_,$A__AA_AAAA_,$A__AA_A___A);
                    Management::setManagementRewardCommission($A__AA_A___A,0,$A__AA_AA_A_,$A__AA_AAAA_);
                    BelowWelfare::setCommission($A__AA_AA_A_);
                    Merchant::setSupCommission($A__AA__AAA_,$A__AA_AA_A_);
                    TeamBuilding::setCommission($A__AA_A___A,$A__AA_AA_A_);
                    Abonus::setAbonusCommission($A__AA_A__AA,$A__AA_AA_A_,$A__AA_AAAA_);
                    DoubleTrack::setManagementCommission($A__AA_A___A,$A__AA_AA_A_);
                    Ladderabonus::setAbonusCommission($A__AA_AA_A_);
                    $OcxI5=$A__AA__AA_A['ladderpush']['status']!=1;
                    $OcxI7=(bool)$OcxI5;
                    if (!$OcxI7) {
                        $OcxI6=$A__AA_AAA__['is_ladder_push']!=1;
                        $OcxI7=(bool)$OcxI6;
                    }
                    if(!($OcxI7))goto L14091;
                    Ladderpingji::setCommission($A__AA_AA_A_);
                }
                L14091:
                $Ocx1i=$Ocx1i+1;
                goto L9454;
            }
            Abonus::setAbonusRuleCommission($A__AA__AAA_,$A__AA_AA___);
            $OcxI5=$A__AA__AA_A['abonus']['condition_type']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AA__AA_A['abonus']['achievement_calculate']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L14622;
            Abonus::setAbonusAuth($A__AA__AAA_['user_id']);
        }
        L14622:
        return true;
}public static function tixianActivate($A__AAA__AAA)
{
        $__xend_args=array($A__AAA__AAA)+func_get_args();
        $A__AAA__AAA=$__xend_args[0];
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if ($OcxGiWq) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[184]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[184]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[184]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[184]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[184]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[184]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=184;
        $GLOBALS["Ox9250"]="OcxTex59";
        $GLOBALS["Ox9658"]="0xT_____0";
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__AAA____A=$OcxtII5;
        $OcxI5=$A__AAA____A['status']!=1;
        $OcxI7=(bool)$OcxI5;
        if (!$OcxI7) {
            $OcxI6=$A__AAA____A['is_withdrawal_limit']!=1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            $OcxI5=new \Exception("未开启功能");
            $OcxTex59=$OcxI5;
            goto L19488;
        }
        $OcxU=empty($A__AAA____A['withdrawal_unlimit_buygoods']);
        if ($OcxU) {
            $OcxI5=new \Exception("未设置激活商品");
            $OcxTex59=$OcxI5;
            goto L19488;
        }
        $OcxzAvPvPvPI5=array();
        $OcxzAvPvPvPI5[]=1;
        $OcxzAvPvPvPI5[]=2;
        $OcxzAvPvPvPI5[]=3;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='in';
        $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
        $OcxzAvPvPvPI7=array();
        $OcxzAvPvPvPI7[]=-1;
        $OcxzAvPvPvPI7[]=0;
        $OcxzAvPvPvPI7[]=2;
        $OcxzAvPvPI8=array();
        $OcxzAvPvPI8[]='in';
        $OcxzAvPvPI8[]=$OcxzAvPvPvPI7;
        $OcxzAvPI9=array();
        $OcxzAvPI9["uniacid"]=UNIACID;
        $OcxzAvPI9["id"]=$A__AAA__AAA;
        $OcxzAvPI9['status']=$OcxzAvPvPI6;
        $OcxzAvPI9['refund_status']=$OcxzAvPvPI8;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI9)->find();
        $A__AAA___A_=$OcxtII5;
        $OcxU=empty($A__AAA___A_);
        if ($OcxU) {
            $OcxI5=new \Exception("订单不存在");
            $OcxTex59=$OcxI5;
            goto L19488;
        }
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A__AAA___A_['user_id']);
        $A__AAA___AA=$OcxtII5;
        $OcxI5=$A__AAA___AA['is_tixian_activate']==1;
        if ($OcxI5) {
            $OcxI5=new \Exception("已是激活状态");
            $OcxTex59=$OcxI5;
            goto L19488;
        }
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='in';
        $OcxzAvPvPI5[]=$A__AAA____A['withdrawal_unlimit_buygoods'];
        $OcxzAvPI6=array();
        $OcxzAvPI6["uniacid"]=UNIACID;
        $OcxzAvPI6["order_id"]=$A__AAA___A_['id'];
        $OcxzAvPI6['goods_id']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI6)->select();
        $A__AAA__A__=$OcxtII5;
        $OcxU=empty($A__AAA__A__);
        if ($OcxU) {
            $OcxI5=new \Exception("不是激活商品");
            $OcxTex59=$OcxI5;
            goto L19488;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['id']=$A__AAA___AA['id'];
        $OcxzAvPI6=array();
        $OcxzAvPI6['is_tixian_activate']=1;
        $OcxzAvPI6['tixian_activate_time']=time();
        Db::name("bbfx_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
        unset($OcxtII5);
        $OcxtII5=__json(1,"操作成功");
        $A__AAA__A_A=$OcxtII5;
        goto L20123;
        L19488:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[184];
        $GLOBALS["Ox9250"]=$Ox9591[184];
        $GLOBALS["Ox9658"]=$Ox3350[184];
        $OcxI5=$OcxTex59 instanceof \Exception;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$OcxTex59;
            $A__AAA__AA_=$OcxtII5;
            unset($OcxTex59);
            unset($OcxtII5);
            $OcxtII5=__json(0,$A__AAA__AA_->getMessage());
            $A__AAA__A_A=$OcxtII5;
        }
        L20123:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[184];
        $GLOBALS["Ox9250"]=$Ox9591[184];
        $GLOBALS["Ox9658"]=$Ox3350[184];
        $OcxU=isset($OcxRtx59x);
        if ($OcxU) {
            return $OcxRtx59;
        }
        $OcxU=isset($OcxTrx59);
        if ($OcxU) {
            throw $OcxTrx59;
        }
        $OcxU=isset($OcxTex59);
        if ($OcxU) {
            $OcxTex59x=1;
            throw $OcxTex59;
        }
        return $A__AAA__A_A;
}public static function task()
{
        $__xend_args=array()+func_get_args();
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A__AAA_A___=$OcxtII5;
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if ($OcxGiWq) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[224]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[224]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[224]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[224]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[224]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[224]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=224;
        $GLOBALS["Ox9250"]="OcxTex6e";
        $GLOBALS["Ox9658"]="0xT_____1";
        \app\common\model\bbfxshop\FenxiaoUpgrade::becomedue();
        \app\common\model\bbfxshop\FenxiaoJiesuan::jiesuanDelayedCommission();
        \app\common\model\bbfxshop\FenxiaoJiesuan::jiesuanFenzhang();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[224];
        $GLOBALS["Ox9250"]=$Ox9591[224];
        $GLOBALS["Ox9658"]=$Ox3350[224];
        $OcxU=isset($OcxTrx6e);
        if ($OcxU) {
            throw $OcxTrx6e;
        }
        $OcxU=isset($OcxTex6e);
        if ($OcxU) {
            $OcxTex6ex=1;
            throw $OcxTex6e;
        }
        return;
}public static function setOrdinaryCommission($A__AAAAAAAA,$A_A________,$A_A_______A,$A_A______A_)
{
        $__xend_args=array($A__AAAAAAAA,$A_A________,$A_A_______A,$A_A______A_)+func_get_args();
        $A__AAAAAAAA=$__xend_args[0];
        $A_A________=$__xend_args[1];
        $A_A_______A=$__xend_args[2];
        $A_A______A_=$__xend_args[3];
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A__AAAAAAAA);
        $A__AAA_A_AA=$OcxtII5;
        $OcxU=empty($A__AAA_A_AA);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__AAA_AA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A__AAA_A_AA;
        $A__AAA_AA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__AAA_AA__['level']);
        $A__AAA_AAA_=$OcxtII5;
        $OcxI5=$A__AAA_AAA_<=0;
        if ($OcxI5) {
            return false;
        }
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["order_id"]=$A_A________['order_id'];
        $OcxzAI5["og_id"]=$A_A________['id'];
        $OcxzAI5["goods_id"]=$A_A________['goods_id'];
        $OcxzAI5["xd_uid"]=$A_A________['user_id'];
        $OcxzAI5["is_daozhang"]=0;
        $OcxzAI5["createtime"]=time();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__AAA_AAAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_A_______A[$A__AAA_AA_A['level']];
        $A__AAAA____=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_A________['price'];
        $A__AAAA___A=$OcxtII5;
        if ($A__AAA_AA_A) {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$A_A________['order_id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6["one_share"]=$A__AAA_AA_A['id'];
            Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
            unset($OcxtII5);
            $OcxtII5=1;
            $A__AAAA__A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $A__AAAA__AA=$OcxtII5;
            $OcxI5=$A__AAAA____['is_repurchase']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=17;
                $A__AAAA__A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=floatval($A__AAAA____['repurchase_reward1']);
                $A__AAAA_A__=$OcxtII5;
                $OcxI5=$A__AAAA____['is_repurchase_vip_jicha']==1;
                if ($OcxI5) {
                    $OcxvPvPI5=$A__AAAA___A-$A__AAAA____['repurchase_vip_jicha_reward'];
                    unset($OcxtII6);
                    $OcxtII6=max(0,round($OcxvPvPI5,2));
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A__AAAA_A__=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A__AAAA_A__;
                    $A__AAAA__AA=$OcxtII5;
                    goto L27655;
                }
                $OcxI5=$A__AAA_AA__['repurchase_mode']==1;
                if ($OcxI5) {
                    $OcxI5=floatval($A__AAAA____['repurchase_reward1'])-floatval($A_A_______A[$A_A______A_['level']]['repurchase_reward1']);
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A__AAAA_A__=$OcxtII5;
                    $OcxI5=$A__AAAA_A__>0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=floatval($A__AAAA____['repurchase_reward1']);
                        $A__AAAA__AA=$OcxtII5;
                        goto L27655;
                    }
                    unset($OcxtII5);
                    $OcxtII5=floatval($A_A_______A[$A_A______A_['level']]['repurchase_reward1']);
                    $A__AAAA__AA=$OcxtII5;
                    goto L27655;
                }
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_A__;
                $A__AAAA__AA=$OcxtII5;
                goto L27655;
            }
            unset($OcxtII5);
            $OcxtII5=floatval($A__AAAA____['commission1']);
            $A__AAAA_A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAA_A__;
            $A__AAAA__AA=$OcxtII5;
            L27655:
            unset($OcxtII5);
            $OcxtII5=floatval($A__AAAA____['commission1_score']);
            $A__AAAA_A_A=$OcxtII5;
            $OcxI5=$A__AAA_AA_A['is_distributor']!=1;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__AAA_AA_A['distributor_status']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAA_A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAA_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAA__AA=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Ladderpush::calculateCommission($A__AAA_AA_A,$A_A________);
            $A__AAAA_AA_=$OcxtII5;
            $OcxI5=$A__AAAA_AA_!==false;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_AA_['commission1'];
                $A__AAAA_A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_AA_['commission1_score'];
                $A__AAAA_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_A__;
                $A__AAAA__AA=$OcxtII5;
            }
            $OcxI5=$A__AAAA_A__>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAA_AA_A['id'];
                $A__AAA_AAAA['user_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA__A_;
                $A__AAA_AAAA['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=3;
                $A__AAA_AAAA['money_type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_A__;
                $A__AAA_AAAA['money']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAA_AA_A['level'];
                $A__AAA_AAAA['level']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
                $A__AAAA_AAA=$OcxtII5;
                $OcxU=empty($A__AAAA_AAA);
                if ($OcxU) {
                    if (isset($GLOBALS["Ox6070"])) {
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox6070"];
                        $Ox4215[268]=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox9250"];
                        $Ox9591[268]=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox9658"];
                        $Ox3350[268]=$OcxtII5;
                        goto L30273;
                    }
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox4215[268]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox9591[268]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox3350[268]=$OcxtII5;
                    L30273:
                    unset($OcxtII5);
                    $OcxtII5=1;
                    $Ox5140=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=268;
                    $GLOBALS["Ox6070"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5="OcxTex7n";
                    $GLOBALS["Ox9250"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5="0xT_____2";
                    $GLOBALS["Ox9658"]=$OcxtII5;
                    Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
                    unset($Ox5140);
                    unset($OcxtII5);
                    $OcxtII5=$Ox4215[268];
                    $GLOBALS["Ox6070"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$Ox9591[268];
                    $GLOBALS["Ox9250"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$Ox3350[268];
                    $GLOBALS["Ox9658"]=$OcxtII5;
                    $OcxU=isset($OcxTrx7n);
                    if ($OcxU) {
                        throw $OcxTrx7n;
                    }
                    $OcxU=isset($OcxTex7n);
                    if(!($OcxU))goto L31717;
                    $OcxTex7nx=1;
                    throw $OcxTex7n;
                }
                L31717:
                Below::setCommission($A_A________);
            }
            $OcxI5=$A__AAAA_A_A>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAA_AA_A['id'];
                $A__AAA_AAAA['user_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=1;
                $A__AAA_AAAA['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=2;
                $A__AAA_AAAA['money_type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAA_A_A;
                $A__AAA_AAAA['money']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAA_AA_A['level'];
                $A__AAA_AAAA['level']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
                $A__AAAA_AAA=$OcxtII5;
                $OcxU=empty($A__AAAA_AAA);
                if(!($OcxU))goto L34669;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[281]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[281]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[281]=$OcxtII5;
                    goto L33213;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[281]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[281]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[281]=$OcxtII5;
                L33213:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=281;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTex81";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____3";
                $GLOBALS["Ox9658"]=$OcxtII5;
                Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[281];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[281];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[281];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxTrx81);
                if ($OcxU) {
                    throw $OcxTrx81;
                }
                $OcxU=isset($OcxTex81);
                if(!($OcxU))goto L34669;
                $OcxTex81x=1;
                throw $OcxTex81;
            }
            L34669:
            Jicha::setJichaCommission($A__AAA_AA_A['sup_uid'],$A__AAAA__AA,$A_A________,$A_A_______A);
        }
        if (($A__AAA_AA_A['sup_uid'] ?? null)) {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A__AAA_AA_A['sup_uid']);
            $A__AAAAA__A=$OcxtII5;
            $OcxI5=!empty($A__AAAAA__A);
            if(!($OcxI5))goto L43044;
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$A_A________['order_id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6["two_share"]=$A__AAAAA__A['id'];
            Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $OcxI5=$A__AAA_AAA_>=2;
            if(!($OcxI5))goto L43044;
            $OcxI5=$A_A_______A[$A__AAAAA__A['level']]['is_repurchase']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=floatval($A_A_______A[$A__AAAAA__A['level']]['repurchase_reward2']);
                $A__AAAAA_A_=$OcxtII5;
                goto L36004;
            }
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_______A[$A__AAAAA__A['level']]['commission2']);
            $A__AAAAA_A_=$OcxtII5;
            L36004:
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_______A[$A__AAAAA__A['level']]['commission2_score']);
            $A__AAAAA_AA=$OcxtII5;
            $OcxI5=$A__AAAAA__A['is_distributor']!=1;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__AAAAA__A['distributor_status']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAAA_AA=$OcxtII5;
            }
            $OcxI5=$A__AAA_AA__['leveljicha']['status']==1;
            if ($OcxI5) {
                $OcxI5=$A__AAAAA_A_-$A__AAAA__AA;
                if ($OcxI5<0) {
                    unset($OcxtII5);
                    $OcxtII5=0;
                    $A__AAAAA_A_=$OcxtII5;
                    goto L37210;
                }
                $OcxvPI5=$A__AAAAA_A_-$A__AAAA__AA;
                unset($OcxtII6);
                $OcxtII6=round($OcxvPI5,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A__AAAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA_A_;
                $A__AAAA__AA=$OcxtII5;
            }
            L37210:
            $OcxI5=$A__AAAAA_A_>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA__A['id'];
                $A__AAA_AAAA['user_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=2;
                $A__AAA_AAAA['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=3;
                $A__AAA_AAAA['money_type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA_A_;
                $A__AAA_AAAA['money']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAA__A['level'];
                $A__AAA_AAAA['level']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
                $A__AAAA_AAA=$OcxtII5;
                $OcxU=empty($A__AAAA_AAA);
                if(!($OcxU))goto L40109;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[350]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[350]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[350]=$OcxtII5;
                    goto L38653;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[350]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[350]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[350]=$OcxtII5;
                L38653:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=350;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTexaz";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____4";
                $GLOBALS["Ox9658"]=$OcxtII5;
                Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[350];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[350];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[350];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxTrxaz);
                if ($OcxU) {
                    throw $OcxTrxaz;
                }
                $OcxU=isset($OcxTexaz);
                if(!($OcxU))goto L40109;
                $OcxTexazx=1;
                throw $OcxTexaz;
            }
            L40109:
            $OcxI5=$A__AAAAA_AA>0;
            if(!($OcxI5))goto L43044;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAA__A['id'];
            $A__AAA_AAAA['user_id']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=2;
            $A__AAA_AAAA['type']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=2;
            $A__AAA_AAAA['money_type']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAA_AA;
            $A__AAA_AAAA['money']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAA__A['level'];
            $A__AAA_AAAA['level']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
            $A__AAAA_AAA=$OcxtII5;
            $OcxU=empty($A__AAAA_AAA);
            if(!($OcxU))goto L43044;
            if (isset($GLOBALS["Ox6070"])) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[363]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[363]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[363]=$OcxtII5;
                goto L41552;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[363]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[363]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[363]=$OcxtII5;
            L41552:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=363;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTexad";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____5";
            $GLOBALS["Ox9658"]=$OcxtII5;
            Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[363];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[363];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[363];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrxad);
            if ($OcxU) {
                throw $OcxTrxad;
            }
            $OcxU=isset($OcxTexad);
            if(!($OcxU))goto L43044;
            $OcxTexadx=1;
            throw $OcxTexad;
        }
        L43044:
        $OcxI5=$A__AAA_AAA_>=3;
        $OcxI6=(bool)$OcxI5;
        if ($OcxI6) {
            $OcxI6=(bool)$A__AAAAA__A['sup_uid'];
        }
        if ($OcxI6) {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A__AAAAA__A['sup_uid']);
            $A__AAAAAA__=$OcxtII5;
            $OcxI5=!empty($A__AAAAAA__);
            if(!($OcxI5))goto L51318;
            $OcxI5=$A_A_______A[$A__AAAAAA__['level']]['is_repurchase']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=floatval($A_A_______A[$A__AAAAAA__['level']]['repurchase_reward3']);
                $A__AAAAAA_A=$OcxtII5;
                goto L44046;
            }
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_______A[$A__AAAAAA__['level']]['commission3']);
            $A__AAAAAA_A=$OcxtII5;
            L44046:
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_______A[$A__AAAAAA__['level']]['commission3_score']);
            $A__AAAAAAA_=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$A_A________['order_id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6["three_share"]=$A__AAAAAA__['id'];
            Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $OcxI5=$A__AAAAAA__['is_distributor']!=1;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__AAAAAA__['distributor_status']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAAAA_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AAAAAAA_=$OcxtII5;
            }
            $OcxI5=$A__AAA_AA__['level_jicha']==1;
            if ($OcxI5) {
                $OcxI5=$A__AAAAAA_A-$A__AAAA__AA;
                if ($OcxI5<0) {
                    unset($OcxtII5);
                    $OcxtII5=0;
                    $A__AAAAAA_A=$OcxtII5;
                    goto L45496;
                }
                $OcxvPI5=$A__AAAAAA_A-$A__AAAA__AA;
                unset($OcxtII6);
                $OcxtII6=round($OcxvPI5,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A__AAAAAA_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAAA_A;
                $A__AAAA__AA=$OcxtII5;
            }
            L45496:
            $OcxI5=$A__AAAAAA_A>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AAAAAA__['id'];
                $A__AAA_AAAA['user_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=3;
                $A__AAA_AAAA['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=3;
                $A__AAA_AAAA['money_type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAAA_A;
                $A__AAA_AAAA['money']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__AAAAAA__['level'];
                $A__AAA_AAAA['level']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
                $A__AAAA_AAA=$OcxtII5;
                $OcxU=empty($A__AAAA_AAA);
                if(!($OcxU))goto L48395;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[432]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[432]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[432]=$OcxtII5;
                    goto L46939;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[432]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[432]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[432]=$OcxtII5;
                L46939:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=432;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTexcc";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____6";
                $GLOBALS["Ox9658"]=$OcxtII5;
                Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[432];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[432];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[432];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxTrxcc);
                if ($OcxU) {
                    throw $OcxTrxcc;
                }
                $OcxU=isset($OcxTexcc);
                if(!($OcxU))goto L48395;
                $OcxTexccx=1;
                throw $OcxTexcc;
            }
            L48395:
            $OcxI5=$A__AAAAAAA_>0;
            if(!($OcxI5))goto L51318;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAAA__['id'];
            $A__AAA_AAAA['user_id']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=3;
            $A__AAA_AAAA['type']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=2;
            $A__AAA_AAAA['money_type']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAAAA_;
            $A__AAA_AAAA['money']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__AAAAAA__['level'];
            $A__AAA_AAAA['level']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=self::is_existenceCommission($A__AAA_AAAA['order_id'],$A__AAA_AAAA['og_id'],$A__AAA_AAAA['type'],0,-1,0,$A__AAA_AAAA['money_type']);
            $A__AAAA_AAA=$OcxtII5;
            $OcxU=empty($A__AAAA_AAA);
            if(!($OcxU))goto L51318;
            if (isset($GLOBALS["Ox6070"])) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[445]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[445]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[445]=$OcxtII5;
                goto L49838;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[445]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[445]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[445]=$OcxtII5;
            L49838:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=445;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTexcp";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____7";
            $GLOBALS["Ox9658"]=$OcxtII5;
            Db::name("bbfx_fenxiao_order")->insert($A__AAA_AAAA);
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[445];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[445];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[445];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrxcp);
            if ($OcxU) {
                throw $OcxTrxcp;
            }
            $OcxU=isset($OcxTexcp);
            if(!($OcxU))goto L51318;
            $OcxTexcpx=1;
            throw $OcxTexcp;
        }
        L51318:
        return;
}public static function getCommissionSet($A_A_A__A_AA,$A_A_A__AA__,$A_A_A__AA_A)
{
        $__xend_args=array($A_A_A__A_AA,$A_A_A__AA__,$A_A_A__AA_A)+func_get_args();
        $A_A_A__A_AA=$__xend_args[0];
        $A_A_A__AA__=$__xend_args[1];
        $A_A_A__AA_A=$__xend_args[2];
        $OcxBuEt110=array();
        $OcxBuEt110[]=5;
        $OcxBuEt110[]=4;
        $OcxBuEt110[]=14;
        $OcxBuEt110[]=9;
        $OcxBuEt110[]=9;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A______AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_A_____A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_A__AA__['goods_info']);
        $A_A_____A_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_A_____A_A['price']);
        $A_A_____AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_A_A__AA__['profit_amount']);
        $A_A_____AAA=$OcxtII5;
        $OcxI5=$A_A_____A__['calculate_type']==2;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_A_____AAA==0;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_A__AA__['total_price']);
            $A_A____A___=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=floatval($A_A_A__AA__['price']);
            $A_A____A___=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['level_discount']);
        $A_A____A__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=1;
        $A_A____A_A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=1;
        $A_A____A_AA=$OcxtII5;
        $OcxI5=$A_A_____A__['is_repurchase']!=1;
        $OcxI7=(bool)$OcxI5;
        $OcxIH=!$OcxI7;
        if ($OcxIH) {
            $OcxI6=$A_A_____A__['level']<=0;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxI9=(bool)$OcxI7;
        $OcxIG=!$OcxI9;
        if ($OcxIG) {
            $OcxI8=$A_A_A__AA_A['is_distributor']!=1;
            $OcxI9=(bool)$OcxI8;
        }
        $OcxIB=(bool)$OcxI9;
        $OcxIF=!$OcxIB;
        if ($OcxIF) {
            $OcxIA=$A_A_A__AA_A['distributor_status']!=1;
            $OcxIB=(bool)$OcxIA;
        }
        $OcxID=(bool)$OcxIB;
        $OcxIE=!$OcxID;
        if ($OcxIE) {
            $OcxIC=$A_A_____A_A['is_repurchase']!=1;
            $OcxID=(bool)$OcxIC;
        }
        if ($OcxID) {
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A____A_A_=$OcxtII5;
        }
        $OcxI5=$A_A_____A__['is_repurchase_pingji']!=1;
        $OcxI7=(bool)$OcxI5;
        $OcxIH=!$OcxI7;
        if ($OcxIH) {
            $OcxI6=$A_A_____A__['level']<=0;
            $OcxI7=(bool)$OcxI6;
        }
        $OcxI9=(bool)$OcxI7;
        $OcxIG=!$OcxI9;
        if ($OcxIG) {
            $OcxI8=$A_A_A__AA_A['is_distributor']!=1;
            $OcxI9=(bool)$OcxI8;
        }
        $OcxIB=(bool)$OcxI9;
        $OcxIF=!$OcxIB;
        if ($OcxIF) {
            $OcxIA=$A_A_A__AA_A['distributor_status']!=1;
            $OcxIB=(bool)$OcxIA;
        }
        $OcxID=(bool)$OcxIB;
        $OcxIE=!$OcxID;
        if ($OcxIE) {
            $OcxIC=$A_A_____A_A['is_repurchase_pingji']!=1;
            $OcxID=(bool)$OcxIC;
        }
        if ($OcxID) {
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A____A_AA=$OcxtII5;
        }
        $OcxI5=(int)$A_A_____A__['repurchase_pingji_layer'];
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_A____AA__=$OcxtII6;
        $OcxI5=$A_A____AA__<1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A____AA__=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=max(1,intval($A_A_A__AA__['total']));
        $A_A____AA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['plugin']);
        $A_A____AAA_=$OcxtII5;
        $OcxI5=!empty($A_A____AAA_);
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=!empty($A_A____AAA_['chaoyue']);
            $OcxI7=(bool)$OcxI6;
        }
        if (!($OcxI7)) {
            unset($OcxtII5);
            $OcxtII5=$A_A____AAA_['chaoyue'];
            $A_A____AAAA=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAI6=array();
            $OcxzAI6['status']=1;
            $OcxzAI6['inde_rule']=0;
            $OcxzAI6['reward']=$OcxzAvPI5;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI6;
            $A_A____AAAA=$OcxtII5;
        }
        $OcxI5=!empty($A_A____AAA_);
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=!empty($A_A____AAA_['npingji']);
            $OcxI7=(bool)$OcxI6;
        }
        if (!($OcxI7)) {
            unset($OcxtII5);
            $OcxtII5=$A_A____AAA_['npingji'];
            $A_A___A____=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAI6=array();
            $OcxzAI6['status']=1;
            $OcxzAI6['inde_rule']=0;
            $OcxzAI6['reward']=$OcxzAvPI5;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI6;
            $A_A___A____=$OcxtII5;
        }
        $OcxI5=!empty($A_A____AAA_);
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=!empty($A_A____AAA_['jiandan']);
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$A_A____AAA_['jiandan'];
            $A_A___A___A=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAI6=array();
            $OcxzAI6['is_jd_pingji_rule']=0;
            $OcxzAI6['jd_pingji_reward']=$OcxzAvPI5;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI6;
            $A_A___A___A=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['commission1']);
        $A_A___A__A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['commission2']);
        $A_A___A__AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['commission3']);
        $A_A___A_A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['repurchase_reward1']);
        $A_A___A_A_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['repurchase_reward2']);
        $A_A___A_AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['repurchase_reward3']);
        $A_A___A_AAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['jc_reward']);
        $A_A___AA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['jd_reward']);
        $A_A___AA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['pj_reward']);
        $A_A___AA_A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=iunserializer($A_A_____A_A['ab_reward']);
        $A_A___AA_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=max(1,intval($A_A_____A__['pingji']['pingji_layer']));
        $A_A___AAA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A_A___AAA_A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_A_A__A_AA as $A_A___AAAA_=>$A_A___AAAAA){$OcxEc1[$A_A___AAAA_]=$A_A___AAAAA;};
        $Ocx1i=0;
        L59957:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A___AAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A___AAAA_[$Ocx1i];
            $A_A___AAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A___AAAA_];
            $A_A___AAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A_____A_A['repurchase_pingji_reward']);
            $A_A__A_____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A___AAAAA['repurchase_pingji_reward'];
            $A_A__A____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A__A___A_=$OcxtII5;
            $OcxI5=$A_A____A_AA==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A___AAAAA['is_repurchase_pingji']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=1;
                $A_A__A___A_=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A__A___AA=$OcxtII5;
            $OcxI5=$A_A____A_A_==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A_____A__['repurchase_mode']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$A_A_____A_A['is_nodiscount']!=1;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                $OcxI5=$A_A_____A__['repurchase_vip_jicha_level']==$A_A___AAAAA['id'];
                $OcxI7=(bool)$OcxI5;
                $OcxI8=!$OcxI7;
                if ($OcxI8) {
                    $OcxI6=$A_A___AAA_A==1;
                    $OcxI7=(bool)$OcxI6;
                }
                if(!($OcxI7))goto L66516;
                unset($OcxtII5);
                $OcxtII5=1;
                $A_A___AAA_A=$OcxtII5;
                $OcxI5=$A_A_____A_A['is_leveldiscount_rule']==1;
                if ($OcxI5) {
                    $OcxvPI5='level' . $A_A___AAAAA['id'];
                    unset($OcxtII6);
                    $OcxtII6=$A_A____A__A[$OcxvPI5];
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__A__A__=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=round($A_A__A__A__['money2'],2);
                    $A_A__A__A_A=$OcxtII5;
                    $OcxI5=$A_A__A__A_A>0;
                    if ($OcxI5) {
                        $OcxI5=$A_A__A__A_A*$A_A____AA_A;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A_A__A___AA=$OcxtII5;
                        goto L66516;
                    }
                    unset($OcxtII5);
                    $OcxtII5=$A_A__A__A__['money1'];
                    $A_A__A__AA_=$OcxtII5;
                    $OcxI5=$A_A__A__AA_<=0;
                    $OcxI7=(bool)$OcxI5;
                    $OcxI8=!$OcxI7;
                    if ($OcxI8) {
                        $OcxI6=$A_A__A__AA_>10;
                        $OcxI7=(bool)$OcxI6;
                    }
                    if ($OcxI7) {
                        unset($OcxtII5);
                        $OcxtII5=10;
                        $A_A__A__AA_=$OcxtII5;
                    }
                    $OcxI5=$A_A__A__AA_/10;
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__A__AA_=$OcxtII5;
                    $OcxvPI5=$A_A_____AA_*$A_A__A__AA_;
                    unset($OcxtII6);
                    $OcxtII6=round($OcxvPI5,2);
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__A___AA=$OcxtII5;
                    goto L66516;
                }
                unset($OcxtII5);
                $OcxtII5=$A_A___AAAAA['discount'];
                $A_A__A__AA_=$OcxtII5;
                $OcxI5=$A_A__A__AA_<=0;
                $OcxI7=(bool)$OcxI5;
                $OcxI8=!$OcxI7;
                if ($OcxI8) {
                    $OcxI6=$A_A__A__AA_>10;
                    $OcxI7=(bool)$OcxI6;
                }
                if ($OcxI7) {
                    unset($OcxtII5);
                    $OcxtII5=10;
                    $A_A__A__AA_=$OcxtII5;
                }
                $OcxI5=$A_A__A__AA_/10;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AA_=$OcxtII5;
                $OcxvPI5=$A_A_____AA_*$A_A__A__AA_;
                unset($OcxtII6);
                $OcxtII6=round($OcxvPI5,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A___AA=$OcxtII5;
            }
            L66516:
            $OcxOiRy303=2747;
            $OcxI5=$A_A_____A_A['commission_rule']==1;
            if ($OcxI5) {
                $OcxOiRy303=$OcxBuEt110[0]*$OcxBuEt110[3];
                goto L67139;
            }
            $OcxI5=$A_A_____A_A['commission_rule']==2;
            if ($OcxI5) {
                $OcxOiRy303=$OcxBuEt110[1]*$OcxBuEt110[2];
                goto L67139;
            }
            $OcxOiRy303=$OcxBuEt110[2]*$OcxBuEt110[3];
            L67139:
            $OcxI5=2*18;
            $OcxI6=$OcxI5+9;
            $OcxI7=$OcxOiRy303==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A__A_['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A__A_['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_A___=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A___=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A__AA['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A__AA['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_A__A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A__A=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A_A__['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A_A__['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_A_A_=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A_A_=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A__A_['level']['money1_score']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A__A_['level']['money2_score'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_A_AA=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A_AA=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A__AA['level']['money1_score']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A__AA['level']['money2_score'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_AA__=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_AA__=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A_A__['level']['money1_score']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A_A__['level']['money2_score'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_AA_A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L76180;
                $OcxI5=$A_A__A__AAA/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_AA_A=$OcxtII5;
                goto L76180;
            }
            $OcxI5=12*2;
            $OcxI6=$OcxI5+32;
            $OcxI7=$OcxOiRy303==$OcxI6;
            if ($OcxI7) {
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A__A_['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A___=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A__AA['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A__A=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A_A__['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A_A_=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=round($A_A___A__A_['grade_rate'][$OcxvPvPI5],2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_AAA_=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=round($A_A___A__AA['grade_rate'][$OcxvPvPI5],2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A_AAAA=$OcxtII5;
                $OcxI5=$A_A__A_AAA_>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A_AAA_/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A___=$OcxtII5;
                }
                $OcxI5=$A_A__A_AAAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A_AAAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__A_A__A=$OcxtII5;
                }
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A__A_['grade_score'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A_AA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A__AA['grade_score'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_AA__=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A_A__['grade_score'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_AA_A=$OcxtII5;
                goto L76180;
            }
            $OcxI5=4*18;
            $OcxI6=$OcxI5+54;
            $OcxI7=$OcxOiRy303==$OcxI6;
            if ($OcxI7) {
                $OcxI5=floatval($A_A___AAAAA['commission1'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A___=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['commission2'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A__A=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['commission3'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A_A_=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['commission1_score'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_A_AA=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['commission2_score'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_AA__=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['commission3_score'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A_AA_A=$OcxtII5;
            }
            L76180:
            $OcxI5=$A_A_____A_A['is_jicha_rule']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_A__A_A___;
                $A_A__AA____=$OcxtII5;
            } else {
                $OcxI5=floatval($A_A___AAAAA['jc_reward'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA____=$OcxtII5;
            }
            $OcxI5=$A_A_____A_A['is_jiandan_rule']==1;
            if ($OcxI5) {
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=floatval($A_A___AA__A[$OcxvPvPI5]['money1']);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___AA__A[$OcxvPvPI5]['money2'])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA___A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L79239;
                $OcxI5=$A_A__A__AAA/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA___A=$OcxtII5;
            } else {
                $OcxI5=floatval($A_A___AAAAA['jd_reward'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA___A=$OcxtII5;
            }
            L79239:
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A__AA__A_=$OcxtII5;
            $OcxI5=$A_A___A___A['is_jd_pingji_rule']==1;
            if ($OcxI5) {
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=floatval($A_A___A___A['jd_pingji_reward'][$OcxvPvPI5]['money1']);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A___A['jd_pingji_reward'][$OcxvPvPI5]['money2'])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__A_=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L81278;
                $OcxI5=$A_A__A__AAA/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__A_=$OcxtII5;
            } else {
                $OcxI5=floatval($A_A___AAAAA['jd_pingji_reward'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__A_=$OcxtII5;
            }
            L81278:
            $OcxI5=$A_A_____A_A['is_abonus_rule']==1;
            if (!($OcxI5)) {
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=floatval($A_A___AA_AA[$OcxvPvPI5]['money1']);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___AA_AA[$OcxvPvPI5]['money2'])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__AA=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L83198;
                $OcxI5=$A_A__A__AAA/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__AA=$OcxtII5;
            } else {
                $OcxI5=floatval($A_A___AAAAA['ab_reward'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA__AA=$OcxtII5;
            }
            L83198:
            $OcxOiRy329=2749;
            $OcxI5=$A_A_____A_A['is_repurchase_rule']==1;
            if ($OcxI5) {
                $OcxOiRy329=$OcxBuEt110[0]*$OcxBuEt110[3];
                goto L83862;
            }
            $OcxI5=$A_A_____A_A['is_repurchase_rule']==2;
            if ($OcxI5) {
                $OcxOiRy329=$OcxBuEt110[0]*$OcxBuEt110[0];
                goto L83862;
            }
            $OcxOiRy329=$OcxBuEt110[0]*$OcxBuEt110[3];
            $OcxOiRy329=1873+$OcxOiRy329;
            L83862:
            $OcxI5=16*13;
            $OcxI6=$OcxI5-183;
            $OcxI7=$OcxOiRy329==$OcxI6;
            if ($OcxI7) {
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A_A_A['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_A__=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A_AA_['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_A_A=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___A_AAA['grade'][$OcxvPvPI5])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_AA_=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=round($A_A___A_A_A['grade_rate'][$OcxvPvPI5],2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__AA_AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=round($A_A___A_AA_['grade_rate'][$OcxvPvPI5],2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__AAA___=$OcxtII5;
                $OcxI5=$A_A__AA_AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__AA_AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AA_A__=$OcxtII5;
                }
                $OcxI5=$A_A__AAA___>0;
                if(!($OcxI5))goto L89383;
                $OcxI5=$A_A__AAA___/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_A_A=$OcxtII5;
                goto L89383;
            }
            $OcxI5=17*7;
            $OcxI6=$OcxI5-74;
            $OcxI7=$OcxOiRy329==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A_A_A['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A_A_A['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__AA_A__=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AA_A__=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A_AA_['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A_AAA['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__AA_A_A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AA_A_A=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___A_AAA['level']['money1']);
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=floatval($A_A___A_AAA['level']['money2'])*$A_A____AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__AA_AA_=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L89383;
                $OcxI5=$A_A__A__AAA/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_AA_=$OcxtII5;
                goto L89383;
            }
            $OcxI5=15*3;
            $OcxI6=$OcxI5+1873;
            $OcxI7=$OcxOiRy329==$OcxI6;
            if ($OcxI7) {
                $OcxI5=floatval($A_A___AAAAA['repurchase_reward1'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_A__=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['repurchase_reward2'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_A_A=$OcxtII5;
                $OcxI5=floatval($A_A___AAAAA['repurchase_reward3'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AA_AA_=$OcxtII5;
            }
            L89383:
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A__AAA__A=$OcxtII5;
            $OcxOiRy343=2753;
            $OcxI5=$A_A_____A_A['is_repurchase_pingji_rule']==1;
            if ($OcxI5) {
                $OcxOiRy343=$OcxBuEt110[1]*$OcxBuEt110[0];
                goto L90158;
            }
            $OcxI5=$A_A_____A_A['is_repurchase_pingji_rule']==2;
            if ($OcxI5) {
                $OcxOiRy343=$OcxBuEt110[2]*$OcxBuEt110[2];
                goto L90158;
            }
            $OcxOiRy343=$OcxBuEt110[1]*$OcxBuEt110[0];
            $OcxOiRy343=1958+$OcxOiRy343;
            L90158:
            $OcxI5=4*12;
            $OcxI6=$OcxI5+148;
            $OcxI7=$OcxOiRy343==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AAA_A_=$OcxtII5;
                L90468:
                $OcxI5=$A_A__AAA_A_<$A_A____AA__;
                if(!($OcxI5))goto L94505;
                $OcxvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=(float)$A_A__A_____['level'][$OcxvPI5]['money1'][$A_A__AAA_A_];
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A__AAA=$OcxtII5;
                $OcxvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=(float)$A_A__A_____['level'][$OcxvPI5]['money2'][$A_A__AAA_A_];
                $OcxI7=$OcxI6*$A_A____AA_A;
                unset($OcxtII8);
                $OcxtII8=$OcxI7;
                unset($OcxtII5);
                $OcxtII5=$OcxtII8;
                $A_A__A__A_A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AAA__A[]=$OcxtII5;
                    goto L91763;
                }
                unset($OcxtII5);
                $OcxtII5=$A_A__A__A_A;
                $A_A__AAA__A[]=$OcxtII5;
                L91763:
                $OcxoB15=$A_A__AAA_A_;
                $OcxoB16=$A_A__AAA_A_+1;
                unset($OcxtII5);
                $OcxtII5=$OcxoB16;
                $A_A__AAA_A_=$OcxtII5;
                goto L90468;
            }
            $OcxI5=20*3;
            $OcxI6=$OcxI5-40;
            $OcxI7=$OcxOiRy343==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AAA_A_=$OcxtII5;
                L92240:
                $OcxI5=$A_A__AAA_A_<$A_A____AA__;
                if(!($OcxI5))goto L94505;
                $OcxI5=(float)$A_A__A_____['money1'][$A_A__AAA_A_];
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AAA=$OcxtII5;
                $OcxI5=(float)$A_A__A_____['money2'][$A_A__AAA_A_];
                $OcxI6=$OcxI5*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__A__A_A=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if ($OcxI5) {
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AAA__A[]=$OcxtII5;
                    goto L93409;
                }
                unset($OcxtII5);
                $OcxtII5=$A_A__A__A_A;
                $A_A__AAA__A[]=$OcxtII5;
                L93409:
                $OcxoB14=$A_A__AAA_A_;
                $OcxoB15=$A_A__AAA_A_+1;
                unset($OcxtII5);
                $OcxtII5=$OcxoB15;
                $A_A__AAA_A_=$OcxtII5;
                goto L92240;
            }
            $OcxI5=5*6;
            $OcxI6=$OcxI5+1948;
            $OcxI7=$OcxOiRy343==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AAA_A_=$OcxtII5;
                L93887:
                $OcxI5=$A_A__AAA_A_<$A_A____AA__;
                if(!($OcxI5))goto L94505;
                $OcxI5=floatval($A_A__A____A[$A_A__AAA_A_])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AAA__A[]=$OcxtII5;
                $OcxoB16=$A_A__AAA_A_;
                $OcxoB17=$A_A__AAA_A_+1;
                unset($OcxtII5);
                $OcxtII5=$OcxoB17;
                $A_A__AAA_A_=$OcxtII5;
                goto L93887;
            }
            L94505:
            unset($OcxtII5);
            $OcxtII5=2;
            $A_A__AAA_AA=$OcxtII5;
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A__AAAA__=$OcxtII5;
            $OcxI5=$A_A_____A_A['is_pingji_rule']==1;
            if ($OcxI5) {
                $OcxI5=$A_A___AAA__>1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=0;
                    $A_A__AAA_A_=$OcxtII5;
                    L95557:
                    $OcxI5=$A_A__AAA_A_<$A_A___AAA__;
                    if(!($OcxI5))goto L99595;
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    $OcxvPvPI6='layer' . $A_A__AAA_A_;
                    unset($OcxtII7);
                    $OcxtII7=round($A_A___AA_A_[$OcxvPvPI5][$OcxvPvPI6],2);
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AAAA_A=$OcxtII5;
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    $OcxvPvPI6='layer_rate' . $A_A__AAA_A_;
                    unset($OcxtII7);
                    $OcxtII7=round($A_A___AA_A_[$OcxvPvPI5][$OcxvPvPI6],2);
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AAAAA_=$OcxtII5;
                    $OcxvPI5='layer' . $A_A__AAA_A_;
                    $OcxI6=$A_A__AAAA_A*$A_A____AA_A;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A__AAAA__[$OcxvPI5]=$OcxtII5;
                    $OcxI5=$A_A__AAA_A_==0;
                    if ($OcxI5) {
                        $OcxI5=$A_A__AAAA_A*$A_A____AA_A;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A_A__AAAAAA=$OcxtII5;
                    }
                    $OcxvPI5='layer_pingji_calculate' . $A_A__AAA_A_;
                    unset($OcxtII6);
                    $OcxtII6=2;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__AAAA__[$OcxvPI5]=$OcxtII5;
                    $OcxI5=$A_A__AAAAA_>0;
                    if ($OcxI5) {
                        $OcxvPI5='layer' . $A_A__AAA_A_;
                        unset($OcxtII6);
                        $OcxtII6=$A_A__AAAAA_;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A_A__AAAA__[$OcxvPI5]=$OcxtII5;
                        $OcxvPI5='layer_pingji_calculate' . $A_A__AAA_A_;
                        unset($OcxtII6);
                        $OcxtII6=1;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $A_A__AAAA__[$OcxvPI5]=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=1;
                        $A_A__AAA_AA=$OcxtII5;
                        $OcxI5=$A_A__AAA_A_==0;
                        if(!($OcxI5))goto L98168;
                        unset($OcxtII5);
                        $OcxtII5=$A_A__AAAAA_;
                        $A_A__AAAAAA=$OcxtII5;
                    }
                    L98168:
                    $OcxoB17=$A_A__AAA_A_;
                    $OcxoB18=$A_A__AAA_A_+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB18;
                    $A_A__AAA_A_=$OcxtII5;
                    goto L95557;
                }
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                unset($OcxtII6);
                $OcxtII6=floatval($A_A___AA_A_[$OcxvPvPI5]['money1']);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A__A__AAA=$OcxtII5;
                $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                $OcxI6=floatval($A_A___AA_A_[$OcxvPvPI5]['money2'])*$A_A____AA_A;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A__AAAAAA=$OcxtII5;
                $OcxI5=$A_A__A__AAA>0;
                if(!($OcxI5))goto L99595;
                unset($OcxtII5);
                $OcxtII5=1;
                $A_A__AAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_A__A__AAA;
                $A_A__AAAAAA=$OcxtII5;
            } else {
                unset($OcxtII5);
                $OcxtII5=1;
                $A_A__AAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___AAAAA['pj_reward']);
                $A_A__AAAAAA=$OcxtII5;
            }
            L99595:
            unset($OcxtII5);
            $OcxtII5=2;
            $A_A_A______=$OcxtII5;
            $OcxOiRy367=2753;
            $OcxI5=$A_A___AAAAA['is_chaoyue']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A____AAAA['status']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                $OcxOiRy367=$OcxBuEt110[4]*$OcxBuEt110[2];
                goto L100309;
            }
            $OcxOiRy367=$OcxBuEt110[4]*$OcxBuEt110[2];
            $OcxOiRy367=$OcxOiRy367+908;
            L100309:
            $OcxI5=20*1;
            $OcxI6=$OcxI5+106;
            $OcxI7=$OcxOiRy367==$OcxI6;
            if ($OcxI7) {
                $OcxI5=$A_A____AAAA['inde_rule']==1;
                if ($OcxI5) {
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    unset($OcxtII6);
                    $OcxtII6=floatval($A_A____AAAA['reward'][$OcxvPvPI5]['money1']);
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__A__AAA=$OcxtII5;
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    $OcxI6=floatval($A_A____AAAA['reward'][$OcxvPvPI5]['money2'])*$A_A____AA_A;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A_A_____A=$OcxtII5;
                    $OcxI5=$A_A__A__AAA>0;
                    if(!($OcxI5))goto L102158;
                    unset($OcxtII5);
                    $OcxtII5=1;
                    $A_A_A______=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A_A__A__AAA;
                    $A_A_A_____A=$OcxtII5;
                    goto L102158;
                }
                unset($OcxtII5);
                $OcxtII5=1;
                $A_A_A______=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=floatval($A_A___AAAAA['cy_reward']);
                $A_A_A_____A=$OcxtII5;
                goto L102158;
            }
            $OcxI5=14*8;
            $OcxI6=$OcxI5+922;
            $OcxI7=$OcxOiRy367==$OcxI6;
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A_____A=$OcxtII5;
            }
            L102158:
            unset($OcxtII5);
            $OcxtII5=0;
            $A_A_A____A_=$OcxtII5;
            $OcxI5=$A_A___AAAAA['is_npingji']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A___A____['status']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                $OcxI5=$A_A___A____['inde_rule']==1;
                if ($OcxI5) {
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    unset($OcxtII6);
                    $OcxtII6=floatval($A_A___A____['reward'][$OcxvPvPI5]['money1']);
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_A__A__AAA=$OcxtII5;
                    $OcxvPvPI5='level' . $A_A___AAAAA['id'];
                    $OcxI6=floatval($A_A___A____['reward'][$OcxvPvPI5]['money2'])*$A_A____AA_A;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A_A____A_=$OcxtII5;
                    $OcxI5=$A_A__A__AAA>0;
                    if(!($OcxI5))goto L104764;
                    $OcxI5=$A_A__A__AAA/100;
                    $OcxI6=$OcxI5*$A_A____A___;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $A_A_A____A_=$OcxtII5;
                    goto L104764;
                }
                $OcxI5=floatval($A_A___AAAAA['npingji_reward'])/100;
                $OcxI6=$OcxI5*$A_A____A___;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $A_A_A____A_=$OcxtII5;
            } else {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A____A_=$OcxtII5;
            }
            L104764:
            $OcxI5=floatval($A_A___AAAAA['management_reward'])/100;
            $OcxI6=$OcxI5*$A_A____A___;
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A_A_A____AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A___A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A___A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A___AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A___AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A__A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A__A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_A_A__A_A_=$OcxtII5;
            $OcxI5=$A_A_____A__['level']<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_A___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_A_AA=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['level']<=1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_A__A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_AA__=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['level']<=2;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_A_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__A_AA_A=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['is_jicha']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$A_A___AAAAA['is_jicha']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA____=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A___A__=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['is_jiandan']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$A_A___AAAAA['is_jiandan']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA__A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A___A_A=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['pingji']['status']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$A_A___AAAAA['is_pingji']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AAAAAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A___AA_=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['abonus']['status']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$A_A___AAAAA['is_abonus']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA__AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A___AAA=$OcxtII5;
            }
            $OcxI5=$A_A____A_A_==0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA_A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A__AA_AA_=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['management']['status']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxIB=!$OcxI7;
            if ($OcxIB) {
                $OcxI6=$A_A_____A__['management']['management_type']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            $OcxIA=!$OcxI9;
            if ($OcxIA) {
                $OcxI8=$A_A___AAAAA['is_management']!=1;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A____AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A__A___=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['chaoyue']['status']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxIB=!$OcxI7;
            if ($OcxIB) {
                $OcxI6=$A_A___AAAAA['is_chaoyue']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            $OcxIA=!$OcxI9;
            if ($OcxIA) {
                $OcxI8=$A_A____AAAA['status']!=1;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A_____A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A__A__A=$OcxtII5;
            }
            $OcxI5=$A_A_____A__['npingji']['status']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxIB=!$OcxI7;
            if ($OcxIB) {
                $OcxI6=$A_A___AAAAA['is_npingji']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            $OcxIA=!$OcxI9;
            if ($OcxIA) {
                $OcxI8=$A_A___A____['status']!=1;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A____A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_A__A_A_=$OcxtII5;
            }
            $OcxvPI5=(int)$A_A___AAAAA['id'];
            $OcxvPI6=(int)$A_A___AAAAA['sort'];
            $OcxzAI5=array();
            $OcxzAI5["id"]=$OcxvPI5;
            $OcxzAI5["sort"]=$OcxvPI6;
            $OcxzAI5["maxLevel"]=$A_A___AAAAA['maxLevel'];
            $OcxzAI5["pingji_calculate"]=$A_A__AAA_AA;
            $OcxzAI5["commission1"]=$A_A__A_A___;
            $OcxzAI5["commission2"]=$A_A__A_A__A;
            $OcxzAI5["commission3"]=$A_A__A_A_A_;
            $OcxzAI5["commission1_score"]=$A_A__A_A_AA;
            $OcxzAI5["commission2_score"]=$A_A__A_AA__;
            $OcxzAI5["commission3_score"]=$A_A__A_AA_A;
            $OcxzAI5["jc_reward"]=$A_A__AA____;
            $OcxzAI5["jd_reward"]=$A_A__AA___A;
            $OcxzAI5["pj_reward"]=$A_A__AAAAAA;
            $OcxzAI5["ab_reward"]=$A_A__AA__AA;
            $OcxzAI5["pj_reward_layer"]=$A_A___AAAAA['pj_reward_layer'];
            $OcxzAI5["management_reward"]=$A_A_A____AA;
            $OcxzAI5["repurchase_reward1"]=$A_A__AA_A__;
            $OcxzAI5["repurchase_reward2"]=$A_A__AA_A_A;
            $OcxzAI5["repurchase_reward3"]=$A_A__AA_AA_;
            $OcxzAI5["repurchase_pingji_reward"]=$A_A__AAA__A;
            $OcxzAI5["is_jicha"]=$A_A_A___A__;
            $OcxzAI5["is_jiandan"]=$A_A_A___A_A;
            $OcxzAI5["is_pingji"]=$A_A_A___AA_;
            $OcxzAI5["is_abonus"]=$A_A_A___AAA;
            $OcxzAI5["is_management"]=$A_A_A__A___;
            $OcxzAI5["is_repurchase"]=$A_A____A_A_;
            $OcxzAI5["is_repurchase_pingji"]=$A_A__A___A_;
            $OcxzAI5["is_repurchase_vip_jicha"]=$A_A___AAA_A;
            $OcxzAI5["repurchase_vip_jicha_reward"]=$A_A__A___AA;
            $OcxzAI5["jd_pingji_reward"]=$A_A__AA__A_;
            $OcxzAI5["is_chaoyue"]=$A_A_A__A__A;
            $OcxzAI5["chaoyue_calculate"]=$A_A_A______;
            $OcxzAI5["cy_reward"]=$A_A_A_____A;
            $OcxzAI5["management_assistant_reward"]=$A_A___AAAAA['management_assistant_reward'];
            $OcxzAI5["management_pingji_reward"]=$A_A___AAAAA['management_pingji_reward'];
            $OcxzAI5["jiandan_recommend_reward"]=$A_A___AAAAA['jiandan_recommend_reward'];
            $OcxzAI5["pingji_layer_reward"]=$A_A__AAAA__;
            $OcxzAI5["npingji_reward"]=$A_A_A____A_;
            $OcxzAI5["is_npingji"]=$A_A_A__A_A_;
            unset($OcxtII7);
            $OcxtII7=$OcxzAI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A_A______AA[$A_A___AAAAA['id']]=$OcxtII5;
            $Ocx1i=$Ocx1i+1;
            goto L59957;
        }
        return $A_A______AA;
}public static function is_existenceCommission($A_A_A_A____,$A_A_A_A___A,$A_A_A_A__A_,$A_A_A_A__AA=0,$A_A_A_A_A__=-1,$A_A_A_A_A_A=0,$A_A_A_A_AA_=0)
{
        $__xend_args=array($A_A_A_A____,$A_A_A_A___A,$A_A_A_A__A_,$A_A_A_A__AA,$A_A_A_A_A__,$A_A_A_A_A_A,$A_A_A_A_AA_)+func_get_args();
        $A_A_A_A____=$__xend_args[0];
        $A_A_A_A___A=$__xend_args[1];
        $A_A_A_A__A_=$__xend_args[2];
        $A_A_A_A__AA=$__xend_args[3];
        $A_A_A_A_A__=$__xend_args[4];
        $A_A_A_A_A_A=$__xend_args[5];
        $A_A_A_A_AA_=$__xend_args[6];
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["order_id"]=$A_A_A_A____;
        $OcxzAI5["og_id"]=$A_A_A_A___A;
        $OcxzAI5["type"]=$A_A_A_A__A_;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A_A__AAA_=$OcxtII5;
        $OcxI5=!empty($A_A_A_A__AA);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A_A_A_A__AA;
            $A_A_A__AAA_['user_id']=$OcxtII5;
        }
        $OcxI5=$A_A_A_A_A__!=-1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A_A_A_A_A__;
            $A_A_A__AAA_['level']=$OcxtII5;
        }
        $OcxI5=$A_A_A_A_A_A!=-1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A_A_A_A_A_A;
            $A_A_A__AAA_['order_type']=$OcxtII5;
        }
        $OcxI5=$A_A_A_A_AA_!=0;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A_A_A_A_AA_;
            $A_A_A__AAA_['money_type']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_fenxiao_order")->where($A_A_A__AAA_)->find();
        $A_A_A__AAAA=$OcxtII5;
        $OcxU=empty($A_A_A__AAAA);
        if ($OcxU) {
            return false;
        } else {
            return true;
        }
        return;
}public static function is_existenceCommission1($A_A_A_AA___)
{
        $__xend_args=array($A_A_A_AA___)+func_get_args();
        $A_A_A_AA___=$__xend_args[0];
        $OcxU=empty($A_A_A_AA___);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A_A_A_AA___['uniacid']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_fenxiao_order")->where($A_A_A_AA___)->find();
        $A_A_A_A_AAA=$OcxtII5;
        $OcxU=empty($A_A_A_A_AAA);
        if (!($OcxU)) {
            return false;
        } else {
            return true;
        }
        return;
}public static function getTeamAchievement($A_A_AA_____,$A_A_AA____A="",$A_A_AA___A_="",$A_A_AA___AA=0)
{
        $__xend_args=array($A_A_AA_____,$A_A_AA____A,$A_A_AA___A_,$A_A_AA___AA)+func_get_args();
        $A_A_AA_____=$__xend_args[0];
        $A_A_AA____A=$__xend_args[1];
        $A_A_AA___A_=$__xend_args[2];
        $A_A_AA___AA=$__xend_args[3];
        $OcxU=empty($A_A_AA_____);
        if ($OcxU) {
            return 0;
        }
        $OcxU=is_array($A_A_AA_____);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=$A_A_AA_____;
            $A_A_A_AA__A=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\FenxiaoUser::getAllDown($A_A_AA_____);
            $A_A_A_AA_A_=$OcxtII5;
            $OcxI5=self::getSet()['selfbuy_achievement']==1;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5[]=$A_A_AA_____;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_A_A_AA__A=$OcxtII5;
                goto L123677;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_A_AA__A=$OcxtII5;
            L123677:
            $OcxI5=!empty($A_A_A_AA_A_['ids']);
            if(!($OcxI5))goto L123926;
            unset($OcxtII5);
            $OcxtII5=array_merge($A_A_A_AA__A,$A_A_A_AA_A_['ids']);
            $A_A_A_AA__A=$OcxtII5;
        }
        L123926:
        $OcxzAvPI5=array();
        $OcxzAvPI5[]='in';
        $OcxzAvPI5[]=$A_A_A_AA__A;
        $OcxzAI6=array();
        $OcxzAI6['o.user_id']=$OcxzAvPI5;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI6;
        $A_A_A_AA_AA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A_A_AAA__=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5[]='in';
        $OcxzAvPI5[]=$A_A_A_AA__A;
        $OcxzAI6=array();
        $OcxzAI6['uniacid']=UNIACID;
        $OcxzAI6['user_id']=$OcxzAvPI5;
        $OcxzAI6['status']=1;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI6;
        $A_A_A_AAA_A=$OcxtII5;
        $OcxI5=!empty($A_A_AA____A);
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]='>=';
            $OcxzAI5[]=$A_A_AA____A;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_A_AA_AA['o.createtime']=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]='>=';
            $OcxzAI5[]=$A_A_AA____A;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_A_AAA_A['createtime']=$OcxtII5;
        }
        $OcxI5=!empty($A_A_AA___A_);
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]='<=';
            $OcxzAI5[]=$A_A_AA___A_;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_A_AAA__['o.createtime']=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]='<=';
            $OcxzAI5[]=$A_A_AA___A_;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A_A_AAA_A['createtime']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Order::getAchievement($A_A_A_AA_AA,$A_A_A_AAA__,$A_A_AA___AA);
        $A_A_A_AAAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_member_card_order")->where($A_A_A_AAA_A)->sum("price");
        $A_A_A_AAAAA=$OcxtII5;
        $OcxI5=floatval($A_A_A_AAAA_)+floatval($A_A_A_AAAAA);
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_A_A_AAAA_=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=round($A_A_A_AAAA_,2);
        $A_A_A_AAAA_=$OcxtII5;
        return $A_A_A_AAAA_;
}
}
