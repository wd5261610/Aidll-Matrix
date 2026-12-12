<?php
// decompiled from DepositRelease.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class DepositRelease extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($ZaitIFS);
        $ZaitIFS=$_W['base'];
        $A__A_A___=$ZaitIFS;
        if (empty($A__A_A___)) {
            unset($ZaitIFS);
            $ZaitIFS=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A_A___=$ZaitIFS;
        }
        if (!in_array('deposit_release',(array)$A__A_A___['pay_plugin'])) {
            $ZaizAFS=array();
            return $ZaizAFS;
        }
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A___['deposit_release'];
        $A__A_A__A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A___['fenxiao']['texts'];
        $A__A_A__A['texts']=$ZaitIFS;
        return $A__A_A__A;
}public static function release($A__AAAA_A=0)
{
        $__xend_args=array($A__AAAA_A)+func_get_args();
        $A__AAAA_A=$__xend_args[0];
        unset($ZaitIFS);
        $ZaitIFS=UNIACID;
        $A__AAAA_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $A__A_A_A_=$ZaitIFS;
        $ZaiFS=$A__A_A_A_['status']!=1;
        $ZaiFU=(bool)$ZaiFS;
        if (!$ZaiFU) {
            $ZaiFT=$A__A_A_A_['release_limit']<=0;
            $ZaiFU=(bool)$ZaiFT;
        }
        if ($ZaiFU) {
            return false;
        }
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['release_limit'];
        $A__A_A_AA=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['release_balance'];
        $A__A_AA__=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['release_score'];
        $A__A_AA_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['release_currency'];
        $A__A_AAA_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['deposit_paytype'];
        $A__A_AAAA=$ZaitIFS;
        $ZaiU=empty($A__A_AAA_);
        if ($ZaiU) {
            return false;
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['uniacid']=$A__AAAA_A;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_deposit_release")->where($ZaizAvPFS)->value("release_month");
        $A__A_A_A_['release_month']=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A_A_A_['release_month'];
        $A__AA____=$ZaitIFS;
        $ZaiFS=$A__AA____==date("Y-m");
        if ($ZaiFS) {
            return false;
        }
        unset($ZaitIFS);
        $ZaitIFS=strtotime(date("Y-m-01 00:00:00"));
        $A__AA___A=$ZaitIFS;
        $ZaivPFS=$A__AA____ . "-01 00:00:00 +1 month";
        unset($ZaitIFT);
        $ZaitIFT=strtotime($ZaivPFS);
        $A__AA__A_=$ZaitIFT;
        $ZaizAvPvPFS=array();
        $ZaizAvPvPFS[]='>=';
        $ZaizAvPvPFS[]=$A__A_A_AA;
        $ZaizAvPFT=array();
        $ZaizAvPFT['status']=1;
        $ZaizAvPFT['uniacid']=$A__AAAA_A;
        $ZaizAvPFT['deposit_money']=$ZaizAvPvPFS;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_user")->where($ZaizAvPFT)->field("id,deposit_money")->select();
        $A__AA__AA=$ZaitIFS;
        L3869:
        $ZaiFS=$A__AA__A_<=$A__AA___A;
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=date("Y-m-01 00:01:00",$A__AA__A_);
            $A__AA_A__=$ZaitIFS;
            unset($ZaiEc2);
            $ZaiEc2=array();
            foreach($A__AA__AA as $A__AA_A_A=>$A__AA_AA_){$ZaiEc2[$A__AA_A_A]=$A__AA_AA_;};
            $Zai2i=0;
            L4373:
            $ZaiFS=$Zai2i<count($ZaiEc2);
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=array_keys($ZaiEc2);
                $A__AA_A_A=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A__AA_A_A[$Zai2i];
                $A__AA_A_A=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaiEc2[$A__AA_A_A];
                $A__AA_AA_=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A__AA_AA_['deposit_money'];
                $A__AA_AAA=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A__A_A_A_['texts']['deposit_release'];
                $A__AAA___=$ZaitIFS;
                $ZaiU=empty($A__AAA___);
                if ($ZaiU) {
                    unset($ZaitIFS);
                    $ZaitIFS="预存释放";
                    $A__AAA___=$ZaitIFS;
                }
                $ZaiU=in_array('balance',$A__A_AAA_);
                if ($ZaiU) {
                    $ZaiFS=$A__A_AA__>0;
                    if(!($ZaiFS))goto L8235;
                    $ZaivPFS=$A__AA_AAA/$A__A_A_AA;
                    $ZaiFT=intval($ZaivPFS)*$A__A_AA__;
                    unset($ZaitIFU);
                    $ZaitIFU=$ZaiFT;
                    unset($ZaitIFS);
                    $ZaitIFS=$ZaitIFU;
                    $A__AAA__A=$ZaitIFS;
                    $ZaiFS=$A__AAA__A>0;
                    if(!($ZaiFS))goto L8235;
                    $ZaizAvPFS=array();
                    $ZaizAvPFS['uniacid']=$A__AAAA_A;
                    $ZaizAvPFS['user_id']=$A__AA_AA_['id'];
                    $ZaizAvPFS['type']=1;
                    $ZaizAvPFS['item_type']=33;
                    $ZaizAvPFS['createtime']=$A__AA_A__;
                    unset($ZaitIFS);
                    $ZaitIFS=Db::name("bbfx_money_log")->where($ZaizAvPFS)->find();
                    $A__AAA_A_=$ZaitIFS;
                    $ZaiU=empty($A__AAA_A_);
                    if(!($ZaiU))goto L8235;
                    $ZaizAvPFS=array();
                    User::setUserMoney($A__AA_AA_['id'],$A__AAA__A,1,33,$A__AAA___,$ZaizAvPFS,$A__AA_A__);
                }
                L8235:
                $ZaiU=in_array('score',$A__A_AAA_);
                if ($ZaiU) {
                    $ZaiFS=$A__A_AA_A>0;
                    if(!($ZaiFS))goto L10499;
                    $ZaivPFS=$A__AA_AAA/$A__A_A_AA;
                    $ZaiFT=intval($ZaivPFS)*$A__A_AA_A;
                    unset($ZaitIFU);
                    $ZaitIFU=$ZaiFT;
                    unset($ZaitIFS);
                    $ZaitIFS=$ZaitIFU;
                    $A__AAA_AA=$ZaitIFS;
                    $ZaiFS=$A__AAA_AA>0;
                    if(!($ZaiFS))goto L10499;
                    $ZaizAvPFS=array();
                    $ZaizAvPFS['uniacid']=$A__AAAA_A;
                    $ZaizAvPFS['user_id']=$A__AA_AA_['id'];
                    $ZaizAvPFS['type']=2;
                    $ZaizAvPFS['item_type']=33;
                    $ZaizAvPFS['createtime']=$A__AA_A__;
                    unset($ZaitIFS);
                    $ZaitIFS=Db::name("bbfx_money_log")->where($ZaizAvPFS)->find();
                    $A__AAAA__=$ZaitIFS;
                    $ZaiU=empty($A__AAAA__);
                    if(!($ZaiU))goto L10499;
                    $ZaizAvPFS=array();
                    User::setUserMoney($A__AA_AA_['id'],$A__AAA_AA,2,33,$A__AAA___,$ZaizAvPFS,$A__AA_A__);
                }
                L10499:
                $Zai2i=$Zai2i+1;
                goto L4373;
            }
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=$A__AAAA_A;
            $ZaizAvPFT=array();
            $ZaizAvPFT['release_month']=date("Y-m",$A__AA__A_);
            Db::name("bbfx_deposit_release")->where($ZaizAvPFS)->update($ZaizAvPFT);
            $ZaivPFS=date("Y-m-01 00:00:00",$A__AA__A_) . " +1 month";
            unset($ZaitIFT);
            $ZaitIFT=strtotime($ZaivPFS);
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $A__AA__A_=$ZaitIFS;
            goto L3869;
        }
        return;
}public static function payResult($A_A____A_,$A_A____AA=0)
{
        $__xend_args=array($A_A____A_,$A_A____AA)+func_get_args();
        $A_A____A_=$__xend_args[0];
        $A_A____AA=$__xend_args[1];
        $ZaizAvPFS=array();
        $ZaizAvPFS['uniacid']=UNIACID;
        $ZaizAvPFS['order_no']=$A_A____A_;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->find();
        $A__AAAAA_=$ZaitIFS;
        $ZaiU=empty($A__AAAAA_);
        if ($ZaiU) {
            return false;
        }
        $ZaiFS=$A__AAAAA_['status']==1;
        if ($ZaiFS) {
            return false;
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A__AAAAA_['id'];
        $ZaizAvPFT=array();
        $ZaizAvPFT['status']=1;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
        $A__AAAAAA=$ZaitIFS;
        $ZaiU=empty($A__AAAAAA);
        if ($ZaiU) {
            return false;
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A__AAAAA_['id'];
        $ZaizAvPFT=array();
        $ZaizAvPFT['paytype']=$A_A____AA;
        $ZaizAvPFT['paytime']=time();
        Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
        unset($ZaitIFS);
        $ZaitIFS=Fenxiao::getSet()['texts'];
        $A_A______=$ZaitIFS;
        $ZaiFS=$A_A______['predeposit'] . "存入";
        unset($ZaitIFT);
        $ZaitIFT=$ZaiFS;
        $A_A_____A=$ZaitIFT;
        User::setUserMoney($A__AAAAA_['user_id'],$A__AAAAA_['money'],6,32,$A_A_____A,$A__AAAAA_);
        \app\common\model\bbfxshop\FenxiaoJiesuan::setJiesuanStatus($A__AAAAA_['id'],2);
        \app\common\model\bbfxshop\FenxiaoJiesuan::setJiesuanCommission($A__AAAAA_['id'],2);
        \app\common\model\bbfxshop\Shipping::upload($A__AAAAA_['id'],4);
        return true;
}public static function setOrdinaryCommission($A_A_A___A,$A_A_A__A_,$A_A_A__AA=[],$A_A_A_A__=[])
{
        $__xend_args=array($A_A_A___A,$A_A_A__A_,$A_A_A__AA,$A_A_A_A__)+func_get_args();
        $A_A_A___A=$__xend_args[0];
        $A_A_A__A_=$__xend_args[1];
        $A_A_A__AA=$__xend_args[2];
        $A_A_A_A__=$__xend_args[3];
        unset($ZaitIFS);
        $ZaitIFS=User::getInfo($A_A_A___A);
        $A_A___A__=$ZaitIFS;
        $ZaiU=empty($A_A___A__);
        if ($ZaiU) {
            return false;
        }
        unset($ZaitIFS);
        $ZaitIFS=Fenxiao::getSet();
        $A_A___A_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A_A___A__;
        $A_A___AA_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=intval($A_A___A_A['level']);
        $A_A___AAA=$ZaitIFS;
        $ZaiFS=$A_A___AAA<=0;
        if ($ZaiFS) {
            return false;
        }
        $ZaiU=empty($A_A_A__AA);
        if ($ZaiU) {
            unset($ZaitIFS);
            $ZaitIFS=FenxiaoLevel::getLevels();
            $A_A_A__AA=$ZaitIFS;
        }
        $ZaiU=empty($A_A_A_A__);
        if ($ZaiU) {
            unset($ZaitIFS);
            $ZaitIFS=self::getCommissionSet($A_A_A__A_,$A_A_A__AA);
            $A_A_A_A__=$ZaitIFS;
        }
        $ZaizAFS=array();
        $ZaizAFS["uniacid"]=UNIACID;
        $ZaizAFS["order_id"]=$A_A_A__A_['id'];
        $ZaizAFS["xd_uid"]=$A_A_A__A_['user_id'];
        $ZaizAFS["order_type"]=2;
        $ZaizAFS["is_daozhang"]=0;
        $ZaizAFS["createtime"]=time();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A_A__A___=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A_A_A_A__[$A_A___AA_['level']];
        $A_A__A__A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=0;
        $A_A__A_A_=$ZaitIFS;
        if ($A_A___AA_) {
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFS["id"]=$A_A_A__A_['id'];
            $ZaizAvPFT=array();
            $ZaizAvPFT["one_share"]=$A_A___AA_['id'];
            Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
            unset($ZaitIFS);
            $ZaitIFS=floatval($A_A__A__A['commission1']);
            $A_A__A_AA=$ZaitIFS;
            $ZaiFS=$A_A___AA_['is_distributor']!=1;
            $ZaiFU=(bool)$ZaiFS;
            if (!$ZaiFU) {
                $ZaiFT=$A_A___AA_['distributor_status']!=1;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A__A_AA=$ZaitIFS;
            }
            $ZaiFS=$A_A___A_A['level_jicha']==1;
            if ($ZaiFS) {
                $ZaiFS=$A_A__A_AA-$A_A__A_A_;
                if ($ZaiFS<0) {
                    unset($ZaitIFS);
                    $ZaitIFS=0;
                    $A_A__A_AA=$ZaitIFS;
                    goto L17287;
                }
                $ZaivPFS=$A_A__A_AA-$A_A__A_A_;
                unset($ZaitIFT);
                $ZaitIFT=round($ZaivPFS,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $A_A__A_AA=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A_A__A_AA;
                $A_A__A_A_=$ZaitIFS;
            }
            L17287:
            $ZaiFS=$A_A__A_AA>0;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=$A_A___AA_['id'];
                $A_A__A___['user_id']=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=1;
                $A_A__A___['type']=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A_A__A_AA;
                $A_A__A___['money']=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A_A___AA_['level'];
                $A_A__A___['level']=$ZaitIFS;
                $ZaizAvPFS=array();
                $ZaizAvPFS['order_id']=$A_A__A___['order_id'];
                $ZaizAvPFS['type']=$A_A__A___['type'];
                $ZaizAvPFS['order_type']=$A_A__A___['order_type'];
                unset($ZaitIFS);
                $ZaitIFS=Fenxiao::is_existenceCommission1($ZaizAvPFS);
                $A_A__AA__=$ZaitIFS;
                $ZaiU=empty($A_A__AA__);
                if(!($ZaiU))goto L18270;
                Db::name("bbfx_fenxiao_order")->insert($A_A__A___);
                goto L18270;
            }
            unset($ZaitIFS);
            $ZaitIFS=0;
            $A_A__A_AA=$ZaitIFS;
        }
        L18270:
        $ZaiFS=$A_A___AAA>=2;
        $ZaiFT=(bool)$ZaiFS;
        if ($ZaiFT) {
            $ZaiFT=(bool)$A_A___AA_['sup_uid'];
        }
        if ($ZaiFT) {
            unset($ZaitIFS);
            $ZaitIFS=User::getInfo($A_A___AA_['sup_uid']);
            $A_A__AA_A=$ZaitIFS;
            $ZaiFS=!empty($A_A__AA_A);
            if(!($ZaiFS))goto L21128;
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFS["id"]=$A_A_A__A_['id'];
            $ZaizAvPFT=array();
            $ZaizAvPFT["two_share"]=$A_A__AA_A['id'];
            Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
            unset($ZaitIFS);
            $ZaitIFS=floatval($A_A_A_A__[$A_A__AA_A['level']]['commission2']);
            $A_A__AAA_=$ZaitIFS;
            $ZaiFS=$A_A__AA_A['is_distributor']!=1;
            $ZaiFU=(bool)$ZaiFS;
            if (!$ZaiFU) {
                $ZaiFT=$A_A__AA_A['distributor_status']!=1;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A__AAA_=$ZaitIFS;
            }
            $ZaiFS=$A_A___A_A['level_jicha']==1;
            if ($ZaiFS) {
                $ZaiFS=$A_A__AAA_-$A_A__A_A_;
                if ($ZaiFS<0) {
                    unset($ZaitIFS);
                    $ZaitIFS=0;
                    $A_A__AAA_=$ZaitIFS;
                    goto L20198;
                }
                $ZaivPFS=$A_A__AAA_-$A_A__A_A_;
                unset($ZaitIFT);
                $ZaitIFT=round($ZaivPFS,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $A_A__AAA_=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A_A__AAA_;
                $A_A__A_A_=$ZaitIFS;
            }
            L20198:
            $ZaiFS=$A_A__AAA_>0;
            if(!($ZaiFS))goto L21128;
            unset($ZaitIFS);
            $ZaitIFS=$A_A__AA_A['id'];
            $A_A__A___['user_id']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=2;
            $A_A__A___['type']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A__AAA_;
            $A_A__A___['money']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A__AA_A['level'];
            $A_A__A___['level']=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS['order_id']=$A_A__A___['order_id'];
            $ZaizAvPFS['type']=$A_A__A___['type'];
            $ZaizAvPFS['order_type']=$A_A__A___['order_type'];
            unset($ZaitIFS);
            $ZaitIFS=Fenxiao::is_existenceCommission1($ZaizAvPFS);
            $A_A__AA__=$ZaitIFS;
            $ZaiU=empty($A_A__AA__);
            if(!($ZaiU))goto L21128;
            Db::name("bbfx_fenxiao_order")->insert($A_A__A___);
        }
        L21128:
        $ZaiFS=$A_A___AAA>=3;
        $ZaiFT=(bool)$ZaiFS;
        if ($ZaiFT) {
            $ZaiFT=(bool)$A_A__AA_A['sup_uid'];
        }
        if ($ZaiFT) {
            unset($ZaitIFS);
            $ZaitIFS=User::getInfo($A_A__AA_A['sup_uid']);
            $A_A__AAAA=$ZaitIFS;
            $ZaiFS=!empty($A_A__AAAA);
            if(!($ZaiFS))goto L23988;
            unset($ZaitIFS);
            $ZaitIFS=floatval($A_A_A_A__[$A_A__AA_A['level']]['commission3']);
            $A_A_A____=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS["uniacid"]=UNIACID;
            $ZaizAvPFS["id"]=$A_A_A__A_['id'];
            $ZaizAvPFT=array();
            $ZaizAvPFT["three_share"]=$A_A__AAAA['id'];
            Db::name("bbfx_deposit_release_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
            $ZaiFS=$A_A__AAAA['is_distributor']!=1;
            $ZaiFU=(bool)$ZaiFS;
            if (!$ZaiFU) {
                $ZaiFT=$A_A__AAAA['distributor_status']!=1;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_A____=$ZaitIFS;
            }
            $ZaiFS=$A_A___A_A['level_jicha']==1;
            if ($ZaiFS) {
                $ZaiFS=$A_A_A____-$A_A__A_A_;
                if ($ZaiFS<0) {
                    unset($ZaitIFS);
                    $ZaitIFS=0;
                    $A_A_A____=$ZaitIFS;
                    goto L23058;
                }
                $ZaivPFS=$A_A_A____-$A_A__A_A_;
                unset($ZaitIFT);
                $ZaitIFT=round($ZaivPFS,2);
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $A_A_A____=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A_A_A____;
                $A_A__A_A_=$ZaitIFS;
            }
            L23058:
            $ZaiFS=$A_A_A____>0;
            if(!($ZaiFS))goto L23988;
            unset($ZaitIFS);
            $ZaitIFS=$A_A__AAAA['id'];
            $A_A__A___['user_id']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=3;
            $A_A__A___['type']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A_A____;
            $A_A__A___['money']=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A__AAAA['level'];
            $A_A__A___['level']=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS['order_id']=$A_A__A___['order_id'];
            $ZaizAvPFS['type']=$A_A__A___['type'];
            $ZaizAvPFS['order_type']=$A_A__A___['order_type'];
            unset($ZaitIFS);
            $ZaitIFS=Fenxiao::is_existenceCommission1($ZaizAvPFS);
            $A_A__AA__=$ZaitIFS;
            $ZaiU=empty($A_A__AA__);
            if(!($ZaiU))goto L23988;
            Db::name("bbfx_fenxiao_order")->insert($A_A__A___);
        }
        L23988:
        return;
}public static function getCommissionSet($A_AA____A,$A_AA___A_)
{
        $__xend_args=array($A_AA____A,$A_AA___A_)+func_get_args();
        $A_AA____A=$__xend_args[0];
        $A_AA___A_=$__xend_args[1];
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A_A_A_A_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=Fenxiao::getSet();
        $A_A_A_AA_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=floatval($A_AA____A['money']);
        $A_A_A_AAA=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($A_AA___A_ as $A_A_AA___=>$A_A_AA__A){$ZaiEc1[$A_A_AA___]=$A_A_AA__A;};
        $Zai1i=0;
        L24599:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $A_A_AA___=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A_AA___[$Zai1i];
            $A_A_AA___=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$A_A_AA___];
            $A_A_AA__A=$ZaitIFS;
            $ZaiFS=floatval($A_A_AA__A['commission1'])/100;
            $ZaiFT=$ZaiFS*$A_A_A_AAA;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $A_A_AA_A_=$ZaitIFS;
            $ZaiFS=floatval($A_A_AA__A['commission2'])/100;
            $ZaiFT=$ZaiFS*$A_A_A_AAA;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $A_A_AA_AA=$ZaitIFS;
            $ZaiFS=floatval($A_A_AA__A['commission3'])/100;
            $ZaiFT=$ZaiFS*$A_A_A_AAA;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $A_A_AAA__=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A_A_AA_A_;
            $A_A_AAA_A=$ZaitIFS;
            $ZaiFS=floatval($A_A_AA__A['jd_reward'])/100;
            $ZaiFT=$ZaiFS*$A_A_A_AAA;
            unset($ZaitIFU);
            $ZaitIFU=$ZaiFT;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFU;
            $A_A_AAAA_=$ZaitIFS;
            $ZaiFS=$A_A_A_AA_['level']<=0;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AA_A_=$ZaitIFS;
            }
            $ZaiFS=$A_A_A_AA_['level']<=1;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AA_AA=$ZaitIFS;
            }
            $ZaiFS=$A_A_A_AA_['level']<=2;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AAA__=$ZaitIFS;
            }
            unset($ZaitIFS);
            $ZaitIFS=1;
            $A_A_AAAAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=1;
            $A_AA_____=$ZaitIFS;
            $ZaiFS=$A_A_A_AA_['is_jicha']!=1;
            $ZaiFU=(bool)$ZaiFS;
            $ZaiFV=!$ZaiFU;
            if ($ZaiFV) {
                $ZaiFT=$A_A_AA__A['is_jicha']!=1;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AAA_A=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AAAAA=$ZaitIFS;
            }
            $ZaiFS=$A_A_A_AA_['is_jiandan']!=1;
            $ZaiFU=(bool)$ZaiFS;
            $ZaiFV=!$ZaiFU;
            if ($ZaiFV) {
                $ZaiFT=$A_A_AA__A['is_jiandan']!=1;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_A_AAAA_=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=0;
                $A_AA_____=$ZaitIFS;
            }
            $ZaivPFS=(int)$A_A_AA__A['id'];
            $ZaizAFS=array();
            $ZaizAFS["id"]=$ZaivPFS;
            $ZaizAFS["maxLevel"]=$A_A_AA__A['maxLevel'];
            $ZaizAFS["commission1"]=$A_A_AA_A_;
            $ZaizAFS["commission2"]=$A_A_AA_AA;
            $ZaizAFS["commission3"]=$A_A_AAA__;
            $ZaizAFS["jc_reward"]=$A_A_AAA_A;
            $ZaizAFS["jd_reward"]=$A_A_AAAA_;
            $ZaizAFS["is_jicha"]=$A_A_AAAAA;
            $ZaizAFS["is_jiandan"]=$A_AA_____;
            $ZaizAFS["jd_pingji_reward"]=$A_A_AA__A['jd_pingji_reward'];
            unset($ZaitIFT);
            $ZaitIFT=$ZaizAFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaitIFT;
            $A_A_A_A_A[$A_A_AA__A['id']]=$ZaitIFS;
            $Zai1i=$Zai1i+1;
            goto L24599;
        }
        return $A_A_A_A_A;
}
}
