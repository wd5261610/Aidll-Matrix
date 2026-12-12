<?php
// decompiled from FenxiaoUpgrade.php.decrypted.php
namespace app\common\model\bbfxshop;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\CloudWarehouse;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;use think\Model;use think\Db;use think\Cache;
class FenxiaoUpgrade extends Model{
protected $name="\x62\x62\x66\x78\x5F\x66\x65\x6E\x78\x69\x61\x6F";protected static $conditions_data=[];protected static $config=[];public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $AA__AA_AAA=$OcxtII5;
        $OcxU=empty($AA__AA_AAA);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA__AA_AAA=$OcxtII5;
        }
        $OcxI5=!in_array('fenxiao',(array)$AA__AA_AAA['pay_plugin']);
        if ($OcxI5) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_fenxiao")->where($OcxzAvPI5)->value("up_type");
        $AA__AAA___=$OcxtII5;
        $OcxI5=!empty($AA__AAA___);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=iunserializer($AA__AAA___);
            $AA__AAA___=$OcxtII5;
        }
        $OcxU=empty($AA__AAA___);
        if ($OcxU) {
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA__AAA___=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=$AA__AAA___;
        $AA__AA_AAA['fenxiao']['up_type']=$OcxtII5;
        return ($AA__AA_AAA['fenxiao'] ?? null);
}public static function upgrade($AA_A__A__A,$AA_A__A_A_=[])
{
        $__xend_args=array($AA_A__A__A,$AA_A__A_A_)+func_get_args();
        $AA_A__A__A=$__xend_args[0];
        $AA_A__A_A_=$__xend_args[1];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA__AAA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($AA__AAA__A['level']);
        $AA__AAA_A_=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        self::$conditions_data=$OcxtII5;
        $OcxU=is_array($AA_A__A__A);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=$AA_A__A__A;
            $AA__AAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA__AAA_AA['id'];
            $AA_A__A__A=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($AA_A__A__A);
            $AA__AAA_AA=$OcxtII5;
        }
        $OcxU=empty($AA__AAA_AA);
        if ($OcxU) {
            return false;
        }
        $OcxI5=$AA__AAA__A['status']!=1;
        $OcxI6=(bool)$OcxI5;
        $OcxI7=!$OcxI6;
        if ($OcxI7) {
            $OcxI6=(bool)in_array($AA_A__A__A,$AA_A__A_A_);
        }
        if ($OcxI6) {
            return false;
        }
        $OcxI5=$AA__AAA__A['yies_mode']==1;
        if ($OcxI5) {
            return true;
        }
        addFileLog("up111","6666");
        unset($OcxtII5);
        $OcxtII5=FenxiaoLevel::getUplevels($AA__AAA_AA);
        $AA__AAAA__=$OcxtII5;
        $OcxU=empty($AA__AAAA__);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($AA__AAA__A['up_method']);
        $AA__AAAA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$AA__AAA__A['up_type'];
        $AA__AAAAA_=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA__AAAAAA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA_A______=$OcxtII5;
        $OcxI5=(bool)in_array(6,$AA__AAAAA_);
        $OcxIA=!$OcxI5;
        if ($OcxIA) {
            $OcxI5=(bool)in_array(7,$AA__AAAAA_);
        }
        $OcxI6=(bool)$OcxI5;
        $OcxI9=!$OcxI6;
        if ($OcxI9) {
            $OcxI6=(bool)in_array(8,$AA__AAAAA_);
        }
        $OcxI7=(bool)$OcxI6;
        $OcxI8=!$OcxI7;
        if ($OcxI8) {
            $OcxI7=(bool)in_array(11,$AA__AAAAA_);
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=FenxiaoUser::getAllDown($AA_A__A__A);
            $AA_A______=$OcxtII5;
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA__AAAA__ as $AA_A_____A=>$AA_A____A_){$OcxEc1[$AA_A_____A]=$AA_A____A_;};
        $Ocx1i=0;
        L5540:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_A_____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_____A[$Ocx1i];
            $AA_A_____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA_A_____A];
            $AA_A____A_=$OcxtII5;
            $OcxI5=$AA__AAA__A['become_agent']==0;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AA_A____A_['id']==0;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=$AA_A____A_;
                $AA__AAAAAA=$OcxtII5;
                goto L7767;
            }
            unset($OcxtII5);
            $OcxtII5=$AA_A____A_['conditions'];
            $AA_A____AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=self::judgementConditions($AA__AAA_AA,$AA_A____AA,$AA_A______,$AA_A____A_);
            $AA_A___A__=$OcxtII5;
            if ($AA_A___A__) {
                unset($OcxtII5);
                $OcxtII5=$AA_A____A_;
                $AA__AAAAAA=$OcxtII5;
            }
            L7767:
            $Ocx1i=$Ocx1i+1;
            goto L5540;
        }
        $OcxI5=!empty($AA__AAAAAA);
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5['is_distributor']=1;
            $OcxzAI5['distributor_status']=1;
            $OcxzAI5['level']=$AA__AAAAAA['id'];
            $OcxzAI5['upgrade_distributor_time']=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA_A___A_A=$OcxtII5;
            if (empty($AA__AAA_AA['become_distributor_time'])) {
                unset($OcxtII5);
                $OcxtII5=time();
                $AA_A___A_A['become_distributor_time']=$OcxtII5;
            }
            $OcxI5=$AA__AAA__A['transfer_mode']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AA__AAA__A['zsil_nojumpout']==1;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$AA__AAAAAA['id']>0;
                $OcxI9=(bool)$OcxI8;
            }
            $OcxID=(bool)$OcxI9;
            if ($OcxID) {
                $OcxIA=$AA__AAA_AA['is_distributor']!=1;
                $OcxIC=(bool)$OcxIA;
                if (!$OcxIC) {
                    $OcxIB=$AA__AAA_AA['distributor_status']!=1;
                    $OcxIC=(bool)$OcxIB;
                }
                $OcxID=(bool)$OcxIC;
            }
            if ($OcxID) {
                unset($OcxtII5);
                $OcxtII5=1;
                $AA_A___A_A['is_transfer']=$OcxtII5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5["id"]=$AA__AAA_AA['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->update($AA_A___A_A);
            $AA_A___AA_=$OcxtII5;
            if(!($AA_A___AA_))goto L11588;
            unset($OcxtII5);
            $OcxtII5=$AA__AAA_AA['level'];
            $AA_A___AAA=$OcxtII5;
            $OcxI5=$AA__AAA_AA['is_distributor']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$AA__AAA_AA['distributor_status']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=-1;
                $AA_A___AAA=$OcxtII5;
            }
            self::addUpgradeRecord(0,$AA__AAA_AA['id'],$AA_A___A_A['level'],$AA_A___AAA,$AA__AAA_AA['sup_uid']);
            $OcxI5=$AA__AAA_AA['is_distributor']!=1;
            $OcxI7=(bool)$OcxI5;
            $OcxI8=!$OcxI7;
            if ($OcxI8) {
                $OcxI6=$AA__AAA_AA['distributor_status']!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                \app\common\model\bbfxshop\Pyramid::allocationUser($AA__AAA_AA['id']);
                \app\common\model\bbfxshop\RepurchaseJiandan::allocationUser($AA__AAA_AA['id']);
            }
            if (($AA__AAA_AA['sup_uid'] ?? null)) {
                \app\common\model\bbfxshop\Coupon::setShareReward($AA__AAA_AA['sup_uid']);
                \app\common\model\bbfxshop\Saward::setCommission($AA__AAA_AA['sup_uid']);
                \app\common\model\bbfxshop\DirectpushTeam::setDirectpushTeamRewardCommissionV1($AA__AAA_AA['sup_uid']);
            }
            CloudWarehouse::upgradeAddStock($AA__AAA_AA['id'],$AA_A___A_A['level']);
            $OcxI5=$AA__AAAAAA['id']>0;
            if(!($OcxI5))goto L11588;
            \app\common\model\bbfxshop\TransferMode::unfreezeMoney($AA__AAA_AA['id']);
        }
        L11588:
        \app\common\model\bbfxshop\TransferMode::transfer($AA__AAA_AA['id']);
        if (($AA__AAA_AA['sup_uid'] ?? null)) {
            unset($OcxtII5);
            $OcxtII5=$AA__AAA_AA['id'];
            $AA_A__A_A_[]=$OcxtII5;
            $OcxI5=$AA__AAA__A['achievement_jisuan']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AA__AAA_AA['first_sup_uid']>0;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=$AA__AAA_AA['first_sup_uid'];
                $AA_A__A___=$OcxtII5;
                goto L12486;
            }
            unset($OcxtII5);
            $OcxtII5=$AA__AAA_AA['sup_uid'];
            $AA_A__A___=$OcxtII5;
            L12486:
            $OcxGiWg=self::upgrade($AA_A__A___,$AA_A__A_A_);
            return $OcxGiWg;
        }
        return;
}public static function becomedue()
{
        $__xend_args=array()+func_get_args();
        $OcxBuEt72=array();
        $OcxBuEt72[]=13;
        $OcxBuEt72[]=2;
        $OcxBuEt72[]=15;
        $OcxBuEt72[]=19;
        $OcxBuEt72[]=19;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA_A__A_AA=$OcxtII5;
        $OcxI5=$AA_A__A_AA['status']!=1;
        $OcxI7=(bool)$OcxI5;
        $OcxI8=!$OcxI7;
        if ($OcxI8) {
            $OcxI6=$AA_A__A_AA['is_becomedue']!=1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=FenxiaoLevel::getLevels();
        $AA_A__AA__=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA_A__AA_A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA_A__AA__ as $AA_A__AAA_){$OcxEc1[]=$AA_A__AAA_;};
        $Ocx1i=0;
        L13574:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            $Ocx1Key=array_keys($OcxEc1);
            $Ocx1Key=$Ocx1Key[$Ocx1i];
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$Ocx1Key];
            $AA_A__AAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AA_A__AAA_['becomedue_time']);
            $AA_A__AAAA=$OcxtII5;
            $OcxI5=$AA_A__AAAA>0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5['id']=intval($AA_A__AAA_['id']);
                $OcxzAI5['becomedue_time']=$AA_A__AAAA;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA_A__AA_A[]=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L13574;
        }
        $OcxU=empty($AA_A__AA_A);
        if ($OcxU) {
            return false;
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA_A__AA_A as $AA_A__AAA_){$OcxEc1[]=$AA_A__AAA_;};
        $Ocx1i=0;
        L15252:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            $Ocx1Key=array_keys($OcxEc1);
            $Ocx1Key=$Ocx1Key[$Ocx1i];
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$Ocx1Key];
            $AA_A__AAA_=$OcxtII5;
            $OcxI5=$AA_A__AAA_['becomedue_time']*30.5;
            $OcxI6=$OcxI5*24;
            $OcxI7=$OcxI6*60;
            $OcxI8=$OcxI7*60;
            $OcxI9=time()-$OcxI8;
            unset($OcxtIIA);
            $OcxtIIA=$OcxI9;
            unset($OcxtII5);
            $OcxtII5=$OcxtIIA;
            $AA_A_A____=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='<';
            $OcxzAvPvPI5[]=$AA_A_A____;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=UNIACID;
            $OcxzAvPI6['is_distributor']=1;
            $OcxzAvPI6['distributor_status']=1;
            $OcxzAvPI6['upgrade_distributor_time']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI6)->field("id,level,upgrade_distributor_time")->select();
            $AA_A_A___A=$OcxtII5;
            $OcxU=empty($AA_A_A___A);
            if ($OcxU) {
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($AA_A_A___A as $AA_A_A__A_){$OcxEc2[]=$AA_A_A__A_;};
                $Ocx2i=0;
                L17032:
                $OcxI5=$Ocx2i<count($OcxEc2);
                $OcxOiRy96=6872;
                if ($OcxI5) {
                    $OcxOiRy96=$OcxBuEt72[3]*$OcxBuEt72[3];
                }
                $OcxI5=15*18;
                $OcxI6=$OcxI5+91;
                $OcxI7=$OcxOiRy96==$OcxI6;
                if(!($OcxI7))goto L17995;
                $Ocx2Key=array_keys($OcxEc2);
                $Ocx2Key=$Ocx2Key[$Ocx2i];
                unset($OcxtII5);
                $OcxtII5=$OcxEc2[$Ocx2Key];
                $AA_A_A__A_=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$AA_A_A__A_['id'];
                $OcxzAvPI6=array();
                $OcxzAvPI6['is_distributor']=0;
                $OcxzAvPI6['fenxiao_becomedue_time']=time();
                Db::name("bbfx_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
                $Ocx2i=$Ocx2i+1;
                goto L17032;
            }
            L17995:
            $Ocx1i=$Ocx1i+1;
            goto L15252;
        }
        return true;
}public static function judgementConditions($AAA___AAA_,$AAA___AAAA,$AAA__A____=[],$AAA__A___A=[])
{
        $__xend_args=array($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AAA__A___A)+func_get_args();
        $AAA___AAA_=$__xend_args[0];
        $AAA___AAAA=$__xend_args[1];
        $AAA__A____=$__xend_args[2];
        $AAA__A___A=$__xend_args[3];
        $OcxBuEt73=array();
        $OcxBuEt73[]=17;
        $OcxBuEt73[]=8;
        $OcxBuEt73[]=19;
        $OcxBuEt73[]=5;
        $OcxBuEt73[]=8;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA_A_A__AA=$OcxtII5;
        $OcxI5=$AA_A_A__AA['status']!=1;
        if ($OcxI5) {
            return false;
        }
        $OcxU=is_array($AAA___AAA_);
        if (!($OcxU)) {
            unset($OcxtII5);
            $OcxtII5=$AAA___AAA_;
            $AA_A_A_A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_A_A__['id'];
            $AAA___AAA_=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($AAA___AAA_);
            $AA_A_A_A__=$OcxtII5;
        }
        $OcxU=empty($AA_A_A_A__);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($AA_A_A__AA['up_method']);
        $AA_A_A_A_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$AA_A_A__AA['up_type'];
        $AA_A_A_AA_=$OcxtII5;
        $OcxI5=(bool)in_array(6,$AA_A_A_AA_);
        if (!$OcxI5) {
            $OcxI5=(bool)in_array(7,$AA_A_A_AA_);
        }
        $OcxI6=(bool)$OcxI5;
        if (!$OcxI6) {
            $OcxI6=(bool)in_array(8,$AA_A_A_AA_);
        }
        $OcxI7=(bool)$OcxI6;
        $OcxI9=!$OcxI7;
        if ($OcxI9) {
            $OcxI7=(bool)in_array(11,$AA_A_A_AA_);
        }
        $OcxI8=(bool)$OcxI7;
        if ($OcxI8) {
            $OcxI8=(bool)empty($AAA__A____);
        }
        if ($OcxI8) {
            unset($OcxtII5);
            $OcxtII5=FenxiaoUser::getAllDown($AAA___AAA_);
            $AAA__A____=$OcxtII5;
        }
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA_A_A_AAA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA_A_AA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=false;
        $AA_A_AA__A=$OcxtII5;
        $OcxU=in_array(1,$AA_A_A_AA_);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=self::purchaseGoods($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AA_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_AA_A_;
            $AA_A_A_AAA[1]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[1]=$OcxtII5;
            if (empty($AAA___AAAA['become_goods'])) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[1]=$OcxtII5;
            }
            $OcxI5=$AA_A_A__AA['dand_up']!=1;
            $OcxI6=(bool)$OcxI5;
            if ($OcxI6) {
                $OcxI6=(bool)empty($AA_A_A_AAA[1]);
            }
            $OcxI8=(bool)$OcxI6;
            if ($OcxI8) {
                $OcxI7=$AA_A_A_A_A!=1;
                $OcxI8=(bool)$OcxI7;
            }
            if ($OcxI8) {
                return false;
            }
            $OcxI5=$AA_A_A__AA['dand_up']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AA_A_A_A_A!=1;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L22827;
            unset($OcxtII5);
            $OcxtII5=self::dandPurchaseGoods($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AA_AA=$OcxtII5;
            if(!($AA_A_AA_AA))goto L22827;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_A_AA__A=$OcxtII5;
        }
        L22827:
        $OcxI5=(bool)in_array(2,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::oneLevelDistributors($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_AAA__;
            $AA_A_A_AAA[2]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[2]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level1_distributor'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[2]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[2]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L23984;
            return false;
        }
        L23984:
        $OcxI5=(bool)in_array(3,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::oneTeam($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_AAA_A;
            $AA_A_A_AAA[3]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[3]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level1_team'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[3]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[3]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L25122;
            return false;
        }
        L25122:
        $OcxI5=(bool)in_array(4,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::oneTeamAchievement($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_AAAA_;
            $AA_A_A_AAA[4]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[4]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level1_achievement'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[4]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[4]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L26279;
            return false;
        }
        L26279:
        $OcxI5=(bool)in_array(5,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::oneTeamOrder($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_A_AAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_A_AAAAA;
            $AA_A_A_AAA[5]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[5]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level1_order'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[5]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[5]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L27423;
            return false;
        }
        L27423:
        $OcxI5=(bool)in_array(6,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::teamOrder($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AA_____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_____;
            $AA_A_A_AAA[6]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[6]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['team_order'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[6]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[6]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L28573;
            return false;
        }
        L28573:
        $OcxI5=(bool)in_array(7,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::teamUser($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AA____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA____A;
            $AA_A_A_AAA[7]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[7]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['team_user'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[7]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[7]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L29724;
            return false;
        }
        L29724:
        $OcxI5=(bool)in_array(8,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::zhidLevelUser($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AA___A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA___A_;
            $AA_A_A_AAA[8]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['zhid_level_user'];
            $AA_AA___AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[8]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AA__A__=$OcxtII5;
            $OcxI5=!empty($AA_AA___AA);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AA_AA___AA as $AA_AA__A_A=>$AA_AA__AA_){$OcxEc1[$AA_AA__A_A]=$AA_AA__AA_;};
                $Ocx1i=0;
                L30801:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L31501;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AA__A_A[$Ocx1i];
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AA__A_A];
                $AA_AA__AA_=$OcxtII5;
                $OcxI5=intval($AA_AA__AA_['num'])>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AA__A__=$OcxtII5;
                    goto L31501;
                }
                $Ocx1i=$Ocx1i+1;
                goto L30801;
            }
            L31501:
            if ($AA_AA__A__) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[8]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[8]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L31952;
            return false;
        }
        L31952:
        $OcxI5=(bool)in_array(9,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::ztzhidLevelUser($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA__AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA__AAA;
            $AA_A_A_AAA[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['zt_zhid_level_user'];
            $AA_AA_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AA_A__A=$OcxtII5;
            $OcxI5=!empty($AA_AA_A___);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AA_AA_A___ as $AA_AA__A_A=>$AA_AA__AA_){$OcxEc1[$AA_AA__A_A]=$AA_AA__AA_;};
                $Ocx1i=0;
                L33022:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L33722;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AA__A_A[$Ocx1i];
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AA__A_A];
                $AA_AA__AA_=$OcxtII5;
                $OcxI5=intval($AA_AA__AA_['num'])>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AA_A__A=$OcxtII5;
                    goto L33722;
                }
                $Ocx1i=$Ocx1i+1;
                goto L33022;
            }
            L33722:
            if ($AA_AA_A__A) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[9]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[9]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L34173;
            return false;
        }
        L34173:
        $OcxI5=(bool)in_array(10,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::upgradeScore($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_A_A_;
            $AA_A_A_AAA[10]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[10]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['upgrade_score'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[10]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[10]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L35323;
            return false;
        }
        L35323:
        $OcxI5=(bool)in_array(11,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::teamAchievement($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AA_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_A_AA;
            $AA_A_A_AAA[11]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[11]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['team_achievement'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[11]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[11]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L36490;
            return false;
        }
        L36490:
        $OcxI5=(bool)in_array(12,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::singlePurchaseMoney($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA_AA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_AA__;
            $AA_A_A_AAA[12]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[12]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['single_purchase_money'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[12]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[12]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L37655;
            return false;
        }
        L37655:
        $OcxI5=(bool)in_array(13,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::purchaseMoney($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA_AA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_AA_A;
            $AA_A_A_AAA[13]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[13]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['purchase_money'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[13]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[13]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L38808;
            return false;
        }
        L38808:
        $OcxI5=(bool)in_array(15,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::twoLevelDistributors($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA_AAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_AAA_;
            $AA_A_A_AAA[15]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[15]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level2_distributor'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[15]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[15]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L39972;
            return false;
        }
        L39972:
        $OcxI5=(bool)in_array(16,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::onetwoLevelDistributors($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AA_AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA_AAAA;
            $AA_A_A_AAA[16]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[16]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['level12_distributor'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[16]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[16]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L41141;
            return false;
        }
        L41141:
        $OcxI5=(bool)in_array(17,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::purchaseMemberCard($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AAA____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA____;
            $AA_A_A_AAA[17]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[17]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['purchaseMemberCard'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[17]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[17]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L42304;
            return false;
        }
        L42304:
        $OcxI5=(bool)in_array(18,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::xiaoquAchievement($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AAA___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA___A;
            $AA_A_A_AAA[18]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[18]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['xiaoqu_achievement'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[18]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[18]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L43476;
            return false;
        }
        L43476:
        $OcxI5=(bool)in_array(19,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::yajinMoney($AAA___AAA_,$AAA___AAAA,$AAA__A___A,$AA_A_A_A_A);
            $AA_AAA__A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA__A_;
            $AA_A_A_AAA[19]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[19]=$OcxtII5;
            $OcxI5=floatval($AAA___AAAA['yajin_money'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[19]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[19]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L44638;
            return false;
        }
        L44638:
        $OcxI5=(bool)in_array(20,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::daquAchievement($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AA_AAA__AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA__AA;
            $AA_A_A_AAA[20]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[20]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['daqu_achievement'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[20]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[20]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L45807;
            return false;
        }
        L45807:
        $OcxI5=(bool)in_array(21,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::czBalance($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AAA_A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA_A__;
            $AA_A_A_AAA[21]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[21]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['cz_balance'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[21]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[21]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L46952;
            return false;
        }
        L46952:
        $OcxI5=(bool)in_array(22,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::purchaseZdGoods1($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AAA_A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAA_A_A;
            $AA_A_A_AAA[22]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[22]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['purchase_zd_goods1'];
            $AA_AAA_AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['purchase_zd_goods1_single']);
            $AA_AAA_AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['purchase_zd_goods1_total']);
            $AA_AAAA___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AAAA__A=$OcxtII5;
            $OcxI5=!empty($AA_AAA_AA_);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AA_AAA_AA_ as $AA_AAAA_A_=>$AA_AAAA_AA){$OcxEc1[$AA_AAAA_A_]=$AA_AAAA_AA;};
                $Ocx1i=0;
                L48250:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L49928;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AAAA_A_[$Ocx1i];
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AAAA_A_];
                $AA_AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($AA_AAAA_AA['num']);
                $AA_AAAAA__=$OcxtII5;
                $OcxI5=$AA_AAA_AAA==1;
                if ($OcxI5) {
                    $OcxI5=$AA_AAAAA__>0;
                    if(!($OcxI5))goto L49870;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L49928;
                }
                $OcxI5=$AA_AAA_AAA==2;
                if ($OcxI5) {
                    $OcxI5=$AA_AAAA___>0;
                    if(!($OcxI5))goto L49870;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L49928;
                }
                $OcxI5=$AA_AAAAA__>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L49928;
                }
                L49870:
                $Ocx1i=$Ocx1i+1;
                goto L48250;
            }
            L49928:
            if ($AA_AAAA__A) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[22]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[22]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L50381;
            return false;
        }
        L50381:
        $OcxI5=(bool)in_array(23,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::purchaseZdGoods2($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AA_AAAAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AAAAA_A;
            $AA_A_A_AAA[23]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[23]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['purchase_zd_goods2'];
            $AA_AAAAAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['purchase_zd_goods2_single']);
            $AA_AAAAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['purchase_zd_goods2_total']);
            $AAA_______=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AAAA__A=$OcxtII5;
            $OcxI5=!empty($AA_AAAAAA_);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AA_AAAAAA_ as $AA_AAAA_A_=>$AA_AAAA_AA){$OcxEc1[$AA_AAAA_A_]=$AA_AAAA_AA;};
                $Ocx1i=0;
                L51681:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L53359;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AAAA_A_[$Ocx1i];
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AAAA_A_];
                $AA_AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($AA_AAAA_AA['num']);
                $AA_AAAAA__=$OcxtII5;
                $OcxI5=$AA_AAAAAAA==1;
                if ($OcxI5) {
                    $OcxI5=$AA_AAAAA__>0;
                    if(!($OcxI5))goto L53301;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L53359;
                }
                $OcxI5=$AA_AAAAAAA==2;
                if ($OcxI5) {
                    $OcxI5=$AAA_______>0;
                    if(!($OcxI5))goto L53301;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L53359;
                }
                $OcxI5=$AA_AAAAA__>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L53359;
                }
                L53301:
                $Ocx1i=$Ocx1i+1;
                goto L51681;
            }
            L53359:
            if ($AA_AAAA__A) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[23]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[23]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L53812;
            return false;
        }
        L53812:
        $OcxI5=(bool)in_array(24,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::teamPurchaseZdGoods($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AAA______A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA______A;
            $AA_A_A_AAA[24]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[24]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['team_purchase_zd_goods'];
            $AAA_____A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['team_purchase_zd_goods_single']);
            $AAA_____AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['team_purchase_zd_goods_total']);
            $AAA____A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AAAA__A=$OcxtII5;
            $OcxI5=!empty($AAA_____A_);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AAA_____A_ as $AA_AAAA_A_=>$AA_AAAA_AA){$OcxEc1[$AA_AAAA_A_]=$AA_AAAA_AA;};
                $Ocx1i=0;
                L55141:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L56819;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AAAA_A_[$Ocx1i];
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AAAA_A_];
                $AA_AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($AA_AAAA_AA['num']);
                $AA_AAAAA__=$OcxtII5;
                $OcxI5=$AAA_____AA==1;
                if ($OcxI5) {
                    $OcxI5=$AA_AAAAA__>0;
                    if(!($OcxI5))goto L56761;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L56819;
                }
                $OcxI5=$AAA_____AA==2;
                if ($OcxI5) {
                    $OcxI5=$AAA____A__>0;
                    if(!($OcxI5))goto L56761;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L56819;
                }
                $OcxI5=$AA_AAAAA__>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L56819;
                }
                L56761:
                $Ocx1i=$Ocx1i+1;
                goto L55141;
            }
            L56819:
            if ($AA_AAAA__A) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[24]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[24]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L57272;
            return false;
        }
        L57272:
        $OcxI5=(bool)in_array(25,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::zhituiPurchaseZdGoods($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AAA____A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA____A_A;
            $AA_A_A_AAA[25]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[25]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___AAAA['zhitui_purchase_zd_goods'];
            $AAA____AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['zhitui_purchase_zd_goods_single']);
            $AAA____AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAA___AAAA['zhitui_purchase_zd_goods_total']);
            $AAA___A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=true;
            $AA_AAAA__A=$OcxtII5;
            $OcxI5=!empty($AAA____AA_);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AAA____AA_ as $AA_AAAA_A_=>$AA_AAAA_AA){$OcxEc1[$AA_AAAA_A_]=$AA_AAAA_AA;};
                $Ocx1i=0;
                L58594:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L60272;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AAAA_A_[$Ocx1i];
                $AA_AAAA_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AAAA_A_];
                $AA_AAAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($AA_AAAA_AA['num']);
                $AA_AAAAA__=$OcxtII5;
                $OcxI5=$AAA____AAA==1;
                if ($OcxI5) {
                    $OcxI5=$AA_AAAAA__>0;
                    if(!($OcxI5))goto L60214;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L60272;
                }
                $OcxI5=$AAA____AAA==2;
                if ($OcxI5) {
                    $OcxI5=$AAA___A___>0;
                    if(!($OcxI5))goto L60214;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L60272;
                }
                $OcxI5=$AA_AAAAA__>0;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AA_AAAA__A=$OcxtII5;
                    goto L60272;
                }
                L60214:
                $Ocx1i=$Ocx1i+1;
                goto L58594;
            }
            L60272:
            if ($AA_AAAA__A) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[25]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[25]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L60725;
            return false;
        }
        L60725:
        $OcxI5=(bool)in_array(26,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::zhituiUpgradeScore($AAA___AAA_,$AAA___AAAA,$AA_A_A_A_A);
            $AAA___A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___A__A;
            $AA_A_A_AAA[26]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[26]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['zhitui_upgrade_score'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[26]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[26]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L61888;
            return false;
        }
        L61888:
        $OcxI5=(bool)in_array(27,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::teamUpgradeScore($AAA___AAA_,$AAA___AAAA,$AAA__A____,$AA_A_A_A_A);
            $AAA___A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___A_A_;
            $AA_A_A_AAA[27]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[27]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['team_upgrade_score'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[27]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[27]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L63060;
            return false;
        }
        L63060:
        $OcxI5=(bool)in_array(28,$AA_A_A_AA_);
        if ($OcxI5) {
            $OcxI5=(bool)empty($AA_A_AA__A);
        }
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=self::lessthanRegisterTime($AA_A_A_A__,$AAA___AAAA,$AA_A_A_A_A);
            $AAA___A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA___A_AA;
            $AA_A_A_AAA[28]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=false;
            $AA_A_AA___[28]=$OcxtII5;
            $OcxI5=intval($AAA___AAAA['register_time'])<=0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AA_A_AA___[28]=$OcxtII5;
            }
            $OcxI6=(bool)empty($AA_A_A_AAA[28]);
            if ($OcxI6) {
                $OcxI5=$AA_A_A_A_A!=1;
                $OcxI6=(bool)$OcxI5;
            }
            if(!($OcxI6))goto L64219;
            return false;
        }
        L64219:
        $OcxOiRy530=6878;
        $OcxI5=$AA_A_A_A_A==1;
        if ($OcxI5) {
            $OcxOiRy530=$OcxBuEt73[4]*$OcxBuEt73[0];
            goto L64411;
        }
        $OcxOiRy530=$OcxBuEt73[4]*$OcxBuEt73[1];
        L64411:
        $OcxI5=13*1;
        $OcxI6=$OcxI5+51;
        $OcxI7=$OcxOiRy530==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=true;
            $AAA___AA__=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AA_A_A_AAA as $AA_AA__A_A=>$AA_AA__AA_){$OcxEc1[$AA_AA__A_A]=$AA_AA__AA_;};
            $Ocx1i=0;
            L64738:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_AA__A_A[$Ocx1i];
                $AA_AA__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA_AA__A_A];
                $AA_AA__AA_=$OcxtII5;
                if (empty($AA_AA__AA_)) {
                    $OcxI5=$AA_AA__A_A!=1;
                    $OcxI9=(bool)$OcxI5;
                    if (!$OcxI9) {
                        $OcxI6=$AA_AA__A_A==1;
                        $OcxI8=(bool)$OcxI6;
                        if ($OcxI8) {
                            $OcxI7=$AA_A_A__AA['dand_up']!=1;
                            $OcxI8=(bool)$OcxI7;
                        }
                        $OcxI9=(bool)$OcxI8;
                    }
                    if(!($OcxI9))goto L66105;
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $AAA___AA__=$OcxtII5;
                    goto L66105;
                }
                $Ocx1i=$Ocx1i+1;
                goto L64738;
            }
            L66105:
            if ($AAA___AA__) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AAA___AA_A=$OcxtII5;
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AA_A_AA___ as $AA_AA__A_A=>$AA_AA__AA_){$OcxEc1[$AA_AA__A_A]=$AA_AA__AA_;};
                $Ocx1i=0;
                L66400:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc1);
                    $AA_AA__A_A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$AA_AA__A_A[$Ocx1i];
                    $AA_AA__A_A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc1[$AA_AA__A_A];
                    $AA_AA__AA_=$OcxtII5;
                    if (empty($AA_AA__AA_)) {
                        $OcxI5=$AA_AA__A_A!=1;
                        $OcxI9=(bool)$OcxI5;
                        if (!$OcxI9) {
                            $OcxI6=$AA_AA__A_A==1;
                            $OcxI8=(bool)$OcxI6;
                            if ($OcxI8) {
                                $OcxI7=$AA_A_A__AA['dand_up']!=1;
                                $OcxI8=(bool)$OcxI7;
                            }
                            $OcxI9=(bool)$OcxI8;
                        }
                        if(!($OcxI9))goto L67721;
                        unset($OcxtII5);
                        $OcxtII5=false;
                        $AAA___AA_A=$OcxtII5;
                        goto L67767;
                    }
                    L67721:
                    $Ocx1i=$Ocx1i+1;
                    goto L66400;
                }
                L67767:
                if(!($AAA___AA_A))goto L67940;
                unset($OcxtII5);
                $OcxtII5=false;
                $AAA___AA__=$OcxtII5;
            }
            L67940:
            if(!($AA_A_AA__A))goto L69130;
            unset($OcxtII5);
            $OcxtII5=true;
            $AAA___AA__=$OcxtII5;
            goto L69130;
        }
        $OcxI5=13*5;
        $OcxI6=$OcxI5+71;
        $OcxI7=$OcxOiRy530==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=false;
            $AAA___AA__=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AA_A_A_AAA as $AA_AA__A_A=>$AA_AA__AA_){$OcxEc1[$AA_AA__A_A]=$AA_AA__AA_;};
            $Ocx1i=0;
            L68440:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L69130;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA_AA__A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_AA__A_A[$Ocx1i];
            $AA_AA__A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA_AA__A_A];
            $AA_AA__AA_=$OcxtII5;
            $OcxI5=!empty($AA_AA__AA_);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=true;
                $AAA___AA__=$OcxtII5;
                goto L69130;
            }
            $Ocx1i=$Ocx1i+1;
            goto L68440;
        }
        L69130:
        return $AAA___AA__;
}public static function addUpgradeRecord($AAA__A_AA_,$AAA__A_AAA,$AAA__AA___,$AAA__AA__A,$AAA__AA_A_)
{
        $__xend_args=array($AAA__A_AA_,$AAA__A_AAA,$AAA__AA___,$AAA__AA__A,$AAA__AA_A_)+func_get_args();
        $AAA__A_AA_=$__xend_args[0];
        $AAA__A_AAA=$__xend_args[1];
        $AAA__AA___=$__xend_args[2];
        $AAA__AA__A=$__xend_args[3];
        $AAA__AA_A_=$__xend_args[4];
        $OcxI5=$AAA__AA__A==$AAA__AA___;
        if ($OcxI5) {
            $OcxI5=$AAA__AA__A==0;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AAA__A_AA_==0;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=-1;
                $AAA__AA__A=$OcxtII5;
                goto L70086;
            }
            return false;
        }
        L70086:
        $OcxzAvPI5=array();
        $OcxzAvPI5['id']=$AAA__AA_A_;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id,level,is_distributor,distributor_status")->find();
        $AAA__A__A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=-2;
        $AAA__A__AA=$OcxtII5;
        $OcxI5=!empty($AAA__A__A_);
        if ($OcxI5) {
            $OcxI5=$AAA__A__A_['is_distributor']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$AAA__A__A_['distributor_status']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=$AAA__A__A_['level'];
                $AAA__A__AA=$OcxtII5;
                goto L71124;
            }
            unset($OcxtII5);
            $OcxtII5=-1;
            $AAA__A__AA=$OcxtII5;
        }
        L71124:
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["user_id"]=$AAA__A_AAA;
        $OcxzAI5["sup_uid"]=$AAA__AA_A_;
        $OcxzAI5["type"]=$AAA__A_AA_;
        $OcxzAI5["before_level"]=$AAA__AA__A;
        $OcxzAI5["level"]=$AAA__AA___;
        $OcxzAI5["sup_level"]=$AAA__A__AA;
        $OcxzAI5["createtime"]=time();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AAA__A_A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_fenxiao_upgrade_record")->insert($AAA__A_A__);
        $AAA__A_A_A=$OcxtII5;
        return $AAA__A_A_A;
}public static function lessthanRegisterTime($AAA__AAAA_,$AAA__AAAAA,$AAA_A_____)
{
        $__xend_args=array($AAA__AAAA_,$AAA__AAAAA,$AAA_A_____)+func_get_args();
        $AAA__AAAA_=$__xend_args[0];
        $AAA__AAAAA=$__xend_args[1];
        $AAA_A_____=$__xend_args[2];
        $OcxU=empty($AAA__AAAA_);
        if ($OcxU) {
            return false;
        }
        $OcxU=is_array($AAA__AAAA_);
        if (!($OcxU)) {
            unset($OcxtII5);
            $OcxtII5=$AAA__AAAA_;
            $AAA__AA_AA=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($AAA__AAAA_);
            $AAA__AA_AA=$OcxtII5;
        }
        $OcxU=empty($AAA__AA_AA);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAA__AAAAA['register_time']);
        $AAA__AAA__=$OcxtII5;
        $OcxI5=$AAA__AAA__<=0;
        if ($OcxI5) {
            $OcxI5=$AAA_A_____==1;
            if(!($OcxI5))goto L73568;
            return false;
        }
        L73568:
        $OcxvPI5=time()-$AAA__AA_AA['createtime'];
        $OcxvPI6=24*60;
        $OcxvPI7=$OcxvPI6*60;
        $OcxvPI8=$OcxvPI5/$OcxvPI7;
        unset($OcxtII9);
        $OcxtII9=intval($OcxvPI8);
        $AAA__AAA_A=$OcxtII9;
        $OcxI5=$AAA__AAA_A<=$AAA__AAA__;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function purchaseMoney($AAA_A_A__A,$AAA_A_A_A_,$AAA_A_A_AA)
{
        $__xend_args=array($AAA_A_A__A,$AAA_A_A_A_,$AAA_A_A_AA)+func_get_args();
        $AAA_A_A__A=$__xend_args[0];
        $AAA_A_A_A_=$__xend_args[1];
        $AAA_A_A_AA=$__xend_args[2];
        if (empty($AAA_A_A__A)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAA_A_A_A_['purchase_money']);
        $AAA_A____A=$OcxtII5;
        $OcxI5=$AAA_A____A<=0;
        if ($OcxI5) {
            if ($AAA_A_A_AA==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAA_A___A_=$OcxtII5;
        $OcxI5=!empty($AAA_A___A_['purchase_money']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$AAA_A___A_['purchase_money'];
            $AAA_A___AA=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=self::getSet();
            $AAA_A__A__=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAA_A__A_A=$OcxtII5;
            $OcxI5=$AAA_A__A__['become_order_type']==2;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5[]=3;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AAA_A__A_A=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $AAA_A___AA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAA_A__A_A;
            $OcxzAvPvPvPI6=array();
            $OcxzAvPvPvPI6[]=-1;
            $OcxzAvPvPvPI6[]=2;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='in';
            $OcxzAvPvPI7[]=$OcxzAvPvPvPI6;
            $OcxzAvPI8=array();
            $OcxzAvPI8['uniacid']=UNIACID;
            $OcxzAvPI8['user_id']=$AAA_A_A__A;
            $OcxzAvPI8['status']=$OcxzAvPvPI5;
            $OcxzAvPI8['refund_status']=$OcxzAvPvPI7;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI8)->count();
            if ($OcxtII5) {
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$AAA_A__A_A;
                $OcxzAvPI6=array();
                $OcxzAvPI6['o.user_id']=$AAA_A_A__A;
                $OcxzAvPI6['o.status']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Order::getAchievement($OcxzAvPI6);
                $AAA_A___AA=$OcxtII5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['user_id']=$AAA_A_A__A;
            $OcxzAvPI5['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->sum("price");
            $AAA_A__AAA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>';
            $OcxzAvPvPI5[]=0;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=UNIACID;
            $OcxzAvPI6['user_id']=$AAA_A_A__A;
            $OcxzAvPI6['is_pay']=1;
            $OcxzAvPI6['baoming_fee']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_activity_baoming")->where($OcxzAvPI6)->sum('baoming_fee');
            $AAA_A_A___=$OcxtII5;
            $OcxI5=floatval($AAA_A___AA)+floatval($AAA_A__AAA);
            $OcxI6=$OcxI5+floatval($AAA_A_A___);
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $AAA_A___AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA_A___AA;
            $AAA_A___A_['purchase_money']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA_A___A_;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAA_A___AA>=$AAA_A____A;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function singlePurchaseMoney($AAA_AA__AA,$AAA_AA_A__,$AAA_AA_A_A)
{
        $__xend_args=array($AAA_AA__AA,$AAA_AA_A__,$AAA_AA_A_A)+func_get_args();
        $AAA_AA__AA=$__xend_args[0];
        $AAA_AA_A__=$__xend_args[1];
        $AAA_AA_A_A=$__xend_args[2];
        if (empty($AAA_AA__AA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAA_AA_A__['single_purchase_money']);
        $AAA_A_AA__=$OcxtII5;
        $OcxI5=$AAA_A_AA__<=0;
        if ($OcxI5) {
            if ($AAA_AA_A_A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAA_A_AA_A=$OcxtII5;
        $OcxI5=!empty($AAA_A_AA_A['single_purchase_money']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$AAA_A_AA_A['single_purchase_money'];
            $AAA_A_AAA_=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=self::getSet();
            $AAA_A_AAAA=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAA_AA____=$OcxtII5;
            $OcxI5=$AAA_A_AAAA['become_order_type']==2;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5[]=3;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AAA_AA____=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAA_AA____;
            $OcxzAvPvPvPI6=array();
            $OcxzAvPvPvPI6[]=-1;
            $OcxzAvPvPvPI6[]=2;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='in';
            $OcxzAvPvPI7[]=$OcxzAvPvPvPI6;
            $OcxzAvPI8=array();
            $OcxzAvPI8['uniacid']=UNIACID;
            $OcxzAvPI8['user_id']=$AAA_AA__AA;
            $OcxzAvPI8['status']=$OcxzAvPvPI5;
            $OcxzAvPI8['refund_status']=$OcxzAvPvPI7;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI8)->order("price desc")->find();
            $AAA_AA___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=-1;
            $AAA_A_AAA_=$OcxtII5;
            $OcxI5=!empty($AAA_AA___A);
            if ($OcxI5) {
                $OcxI5=$AAA_AA___A['price']-$AAA_AA___A['express_fee'];
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AAA_A_AAA_=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>';
            $OcxzAvPvPI5[]=0;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=UNIACID;
            $OcxzAvPI6['user_id']=$AAA_AA__AA;
            $OcxzAvPI6['is_pay']=1;
            $OcxzAvPI6['baoming_fee']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_activity_baoming")->where($OcxzAvPI6)->order("baoming_fee desc")->find();
            $AAA_AA__A_=$OcxtII5;
            $OcxI5=!empty($AAA_AA__A_);
            if ($OcxI5) {
                $OcxI5=$AAA_AA__A_['baoming_fee']>$AAA_A_AAA_;
                if(!($OcxI5))goto L82285;
                unset($OcxtII5);
                $OcxtII5=$AAA_AA__A_['baoming_fee'];
                $AAA_A_AAA_=$OcxtII5;
            }
            L82285:
            unset($OcxtII5);
            $OcxtII5=floatval($AAA_A_AAA_);
            $AAA_A_AAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA_A_AAA_;
            $AAA_A_AA_A['single_purchase_money']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA_A_AA_A;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAA_A_AAA_>=$AAA_A_AA__;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function teamAchievement($AAA_AAA_AA,$AAA_AAAA__,$AAA_AAAA_A=[],$AAA_AAAAA_)
{
        $__xend_args=array($AAA_AAA_AA,$AAA_AAAA__,$AAA_AAAA_A,$AAA_AAAAA_)+func_get_args();
        $AAA_AAA_AA=$__xend_args[0];
        $AAA_AAAA__=$__xend_args[1];
        $AAA_AAAA_A=$__xend_args[2];
        $AAA_AAAAA_=$__xend_args[3];
        if (empty($AAA_AAA_AA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAA_AAAA__['team_achievement']);
        $AAA_AA_AA_=$OcxtII5;
        $OcxI5=$AAA_AA_AA_<=0;
        if ($OcxI5) {
            if ($AAA_AAAAA_==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAA_AA_AAA=$OcxtII5;
        $OcxI5=!empty($AAA_AA_AAA['team_achievement']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$AAA_AA_AAA['team_achievement'];
            $AAA_AAA___=$OcxtII5;
        } else {
            if (empty($AAA_AAAA_A)) {
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($AAA_AAA_AA);
                $AAA_AAAA_A=$OcxtII5;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAA_AAA__A=$OcxtII5;
            $OcxI5=!empty($AAA_AAAA_A['ids']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAA_AAAA_A['ids'];
                $AAA_AAA__A=$OcxtII5;
            }
            $OcxI5=self::getSet()['selfbuy_achievement']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAA_AAA_AA;
                $AAA_AAA__A[]=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAA_AAA__A;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
            $OcxzAvPI7=array();
            unset($OcxtII5);
            $OcxtII5=Order::getAchievement($OcxzAvPI6,$OcxzAvPI7,$AAA_AAA_AA);
            $AAA_AAA___=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAA_AAA__A;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.uniacid']=UNIACID;
            $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
            $OcxzAvPI6['o.status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id = u.id","LEFT")->where($OcxzAvPI6)->sum("o.price");
            $AAA_AAA_A_=$OcxtII5;
            $OcxI5=$AAA_AAA___+$AAA_AAA_A_;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AAA_AA_AAA['team_achievement']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAA_AA_AAA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAA_AAA___>=$AAA_AA_AA_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function xiaoquAchievement($AAAA__A_A_,$AAAA__A_AA,$AAAA__AA__=[],$AAAA__AA_A)
{
        $__xend_args=array($AAAA__A_A_,$AAAA__A_AA,$AAAA__AA__,$AAAA__AA_A)+func_get_args();
        $AAAA__A_A_=$__xend_args[0];
        $AAAA__A_AA=$__xend_args[1];
        $AAAA__AA__=$__xend_args[2];
        $AAAA__AA_A=$__xend_args[3];
        if (empty($AAAA__A_A_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAAA__A_AA['xiaoqu_achievement']);
        $AAA_AAAAAA=$OcxtII5;
        $OcxI5=$AAA_AAAAAA<=0;
        if ($OcxI5) {
            if ($AAAA__AA_A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAAA______=$OcxtII5;
        $OcxI5=!empty($AAAA______['xiaoqu_achievement']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$AAAA______['xiaoqu_achievement'];
            $AAAA_____A=$OcxtII5;
        } else {
            if (empty($AAAA__AA__)) {
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($AAAA__A_A_);
                $AAAA__AA__=$OcxtII5;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAAA____A_=$OcxtII5;
            $OcxI5=!empty($AAAA__AA__['ids']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAAA__AA__['ids'];
                $AAAA____A_=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=self::getSet();
            $AAAA____AA=$OcxtII5;
            $OcxI5=$AAAA____AA['selfbuy_achievement']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAAA__A_A_;
                $AAAA____A_[]=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAAA____A_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
            $OcxzAvPI7=array();
            unset($OcxtII5);
            $OcxtII5=Order::getAchievement($OcxzAvPI6,$OcxzAvPI7,$AAAA__A_A_);
            $AAAA_____A=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$AAAA____A_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.uniacid']=UNIACID;
            $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
            $OcxzAvPI6['o.status']=1;
            $OcxI5=$AAAA_____A+Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id = u.id","LEFT")->where($OcxzAvPI6)->sum("o.price");
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $AAAA_____A=$OcxtII6;
            $OcxnWI5=$AAAA_____A;
            $OcxI5=$AAAA_____A>0;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['sup_uid']=$AAAA__A_A_;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field('id')->select();
                $AAAA___A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $AAAA___A_A=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AAAA___AA_=$OcxtII5;
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($AAAA___A__ as $AAAA___AAA=>$AAAA__A___){$OcxEc1[$AAAA___AAA]=$AAAA__A___;};
                $Ocx1i=0;
                L90625:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc1);
                    $AAAA___AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$AAAA___AAA[$Ocx1i];
                    $AAAA___AAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc1[$AAAA___AAA];
                    $AAAA__A___=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=FenxiaoUser::getAllDown($AAAA__A___['id']);
                    $AAAA__AA__=$OcxtII5;
                    $OcxzAI5=array();
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AAAA____A_=$OcxtII5;
                    $OcxI5=!empty($AAAA__AA__['ids']);
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AAAA__AA__['ids'];
                        $AAAA____A_=$OcxtII5;
                    }
                    unset($OcxtII5);
                    $OcxtII5=$AAAA__A___['id'];
                    $AAAA____A_[]=$OcxtII5;
                    $OcxzAvPvPI5=array();
                    $OcxzAvPvPI5[]='in';
                    $OcxzAvPvPI5[]=$AAAA____A_;
                    $OcxzAvPI6=array();
                    $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
                    $OcxzAvPI7=array();
                    unset($OcxtII5);
                    $OcxtII5=Order::getAchievement($OcxzAvPI6,$OcxzAvPI7,$AAAA__A_A_);
                    $AAAA__A__A=$OcxtII5;
                    $OcxI5=$AAAA__A__A>$AAAA___A_A;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AAAA__A__A;
                        $AAAA___A_A=$OcxtII5;
                    }
                    unset($OcxtII5);
                    $OcxtII5=$AAAA__A__A;
                    $AAAA___AA_[]=$OcxtII5;
                    $Ocx1i=$Ocx1i+1;
                    goto L90625;
                }
                $OcxI5=$AAAA_____A-$AAAA___A_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                $AAAA_____A=$OcxtII6;
                $OcxnWI5=$AAAA_____A;
            }
            unset($OcxtII5);
            $OcxtII5=round($AAAA_____A,2);
            $AAAA_____A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAA_____A;
            $AAAA______['xiaoqu_achievement']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAA______;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAAA_____A>=$AAA_AAAAAA;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function daquAchievement($AAAA_A_AAA,$AAAA_AA___,$AAAA_AA__A=[],$AAAA_AA_A_)
{
        $__xend_args=array($AAAA_A_AAA,$AAAA_AA___,$AAAA_AA__A,$AAAA_AA_A_)+func_get_args();
        $AAAA_A_AAA=$__xend_args[0];
        $AAAA_AA___=$__xend_args[1];
        $AAAA_AA__A=$__xend_args[2];
        $AAAA_AA_A_=$__xend_args[3];
        if (empty($AAAA_A_AAA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($AAAA_AA___['daqu_achievement']);
        $AAAA__AAA_=$OcxtII5;
        $OcxI5=$AAAA__AAA_<=0;
        if ($OcxI5) {
            if ($AAAA_AA_A_==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAAA__AAAA=$OcxtII5;
        $OcxI5=!empty($AAAA__AAAA['daqu_achievement']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$AAAA__AAAA['daqu_achievement'];
            $AAAA_A____=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=self::getSet();
            $AAAA_A___A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=0;
            $AAAA_A____=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$AAAA_A_AAA;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field('id')->select();
            $AAAA_A__A_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AAAA_A__A_ as $AAAA_A__AA=>$AAAA_A_A__){$OcxEc1[$AAAA_A__AA]=$AAAA_A_A__;};
            $Ocx1i=0;
            L95461:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AAAA_A__AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AAAA_A__AA[$Ocx1i];
                $AAAA_A__AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AAAA_A__AA];
                $AAAA_A_A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($AAAA_A_A__['id']);
                $AAAA_AA__A=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AAAA_A_A_A=$OcxtII5;
                $OcxI5=!empty($AAAA_AA__A['ids']);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$AAAA_AA__A['ids'];
                    $AAAA_A_A_A=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=$AAAA_A_A__['id'];
                $AAAA_A_A_A[]=$OcxtII5;
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$AAAA_A_A_A;
                $OcxzAvPI6=array();
                $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
                $OcxzAvPI7=array();
                unset($OcxtII5);
                $OcxtII5=Order::getAchievement($OcxzAvPI6,$OcxzAvPI7,$AAAA_A_AAA);
                $AAAA_A_AA_=$OcxtII5;
                $OcxI5=$AAAA_A_AA_>$AAAA_A____;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$AAAA_A_AA_;
                    $AAAA_A____=$OcxtII5;
                }
                $Ocx1i=$Ocx1i+1;
                goto L95461;
            }
            unset($OcxtII5);
            $OcxtII5=round($AAAA_A____,2);
            $AAAA_A____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAA_A____;
            $AAAA__AAAA['daqu_achievement']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAA__AAAA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAAA_A____>=$AAAA__AAA_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function upgradeScore($AAAA_AAAAA,$AAAAA_____,$AAAAA____A)
{
        $__xend_args=array($AAAA_AAAAA,$AAAAA_____,$AAAAA____A)+func_get_args();
        $AAAA_AAAAA=$__xend_args[0];
        $AAAAA_____=$__xend_args[1];
        $AAAAA____A=$__xend_args[2];
        if (empty($AAAA_AAAAA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($AAAAA_____['upgrade_score']);
        $AAAA_AA_AA=$OcxtII5;
        $OcxI5=$AAAA_AA_AA<=0;
        if ($OcxI5) {
            if ($AAAAA____A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAAA_AAA__=$OcxtII5;
        $OcxI5=!empty($AAAA_AAA__['upgrade_score']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$AAAA_AAA__['upgrade_score'];
            $AAAA_AAA_A=$OcxtII5;
        } else {
            $OcxzAvPvPvPI5=array();
            $OcxzAvPvPvPI5[]=1;
            $OcxzAvPvPvPI5[]=2;
            $OcxzAvPvPvPI5[]=3;
            $OcxzAvPvPI6=array();
            $OcxzAvPvPI6[]='in';
            $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
            $OcxzAvPvPvPI7=array();
            $OcxzAvPvPvPI7[]=-1;
            $OcxzAvPvPvPI7[]=2;
            $OcxzAvPvPI8=array();
            $OcxzAvPvPI8[]='in';
            $OcxzAvPvPI8[]=$OcxzAvPvPvPI7;
            $OcxzAvPI9=array();
            $OcxzAvPI9['o.uniacid']=UNIACID;
            $OcxzAvPI9['o.user_id']=$AAAA_AAAAA;
            $OcxzAvPI9['o.status']=$OcxzAvPvPI6;
            $OcxzAvPI9['o.refund_status']=$OcxzAvPvPI8;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($OcxzAvPI9)->sum("og.upgrade_score");
            $AAAA_AAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAAA_AAA_A);
            $AAAA_AAA_A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AAAA_AAAAA;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->value("upgrade_score");
            $AAAA_AAAA_=$OcxtII5;
            $OcxI5=$AAAA_AAA_A+intval($AAAA_AAAA_);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $AAAA_AAA_A=$OcxtII6;
            unset($OcxtII5);
            $OcxtII5=$AAAA_AAA_A;
            $AAAA_AAA__['upgrade_score']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAA_AAA__;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAAA_AAA_A>=$AAAA_AA_AA;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function zhituiUpgradeScore($AAAAA_A__A,$AAAAA_A_A_,$AAAAA_A_AA)
{
        $__xend_args=array($AAAAA_A__A,$AAAAA_A_A_,$AAAAA_A_AA)+func_get_args();
        $AAAAA_A__A=$__xend_args[0];
        $AAAAA_A_A_=$__xend_args[1];
        $AAAAA_A_AA=$__xend_args[2];
        if (empty($AAAAA_A__A)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($AAAAA_A_A_['zhitui_upgrade_score']);
        $AAAAA___A_=$OcxtII5;
        $OcxI5=$AAAAA___A_<=0;
        if ($OcxI5) {
            if ($AAAAA_A_AA==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAAAA___AA=$OcxtII5;
        $OcxI5=!empty($AAAAA___AA['zhitui_upgrade_score']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$AAAAA___AA['zhitui_upgrade_score'];
            $AAAAA__A__=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=0;
            $AAAAA__A__=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$AAAAA_A__A;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
            $AAAAA__A_A=$OcxtII5;
            $OcxI5=!empty($AAAAA__A_A);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_column($AAAAA__A_A,"id");
                $AAAAA__AA_=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5[]='in';
                $OcxzAvPI5[]=$AAAAA__AA_;
                $OcxzAvPvPI6=array();
                $OcxzAvPvPI6[]=1;
                $OcxzAvPvPI6[]=2;
                $OcxzAvPvPI6[]=3;
                $OcxzAvPI7=array();
                $OcxzAvPI7[]='in';
                $OcxzAvPI7[]=$OcxzAvPvPI6;
                $OcxzAvPvPI8=array();
                $OcxzAvPvPI8[]=-1;
                $OcxzAvPvPI8[]=2;
                $OcxzAvPI9=array();
                $OcxzAvPI9[]='in';
                $OcxzAvPI9[]=$OcxzAvPvPI8;
                $OcxzAIA=array();
                $OcxzAIA['o.uniacid']=UNIACID;
                $OcxzAIA['o.user_id']=$OcxzAvPI5;
                $OcxzAIA['o.status']=$OcxzAvPI7;
                $OcxzAIA['o.refund_status']=$OcxzAvPI9;
                unset($OcxtII5);
                $OcxtII5=$OcxzAIA;
                $AAAAA__AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AAAAA__AAA)->sum("og.upgrade_score");
                $AAAAA__A__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($AAAAA__A__);
                $AAAAA__A__=$OcxtII5;
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$AAAAA__AA_;
                $OcxzAvPI6=array();
                $OcxzAvPI6['id']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI6)->sum("upgrade_score");
                $AAAAA_A___=$OcxtII5;
                $OcxI5=$AAAAA__A__+intval($AAAAA_A___);
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                $AAAAA__A__=$OcxtII6;
            }
            unset($OcxtII5);
            $OcxtII5=$AAAAA__A__;
            $AAAAA___AA['zhitui_upgrade_score']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAA___AA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAAAA__A__>=$AAAAA___A_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function teamUpgradeScore($AAAAAA__A_,$AAAAAA__AA,$AAAAAA_A__=[],$AAAAAA_A_A)
{
        $__xend_args=array($AAAAAA__A_,$AAAAAA__AA,$AAAAAA_A__,$AAAAAA_A_A)+func_get_args();
        $AAAAAA__A_=$__xend_args[0];
        $AAAAAA__AA=$__xend_args[1];
        $AAAAAA_A__=$__xend_args[2];
        $AAAAAA_A_A=$__xend_args[3];
        if (empty($AAAAAA__A_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($AAAAAA__AA['team_upgrade_score']);
        $AAAAA_AA__=$OcxtII5;
        $OcxI5=$AAAAA_AA__<=0;
        if ($OcxI5) {
            if ($AAAAAA_A_A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $AAAAA_AA_A=$OcxtII5;
        $OcxI5=!empty($AAAAA_AA_A['team_upgrade_score']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$AAAAA_AA_A['team_upgrade_score'];
            $AAAAA_AAA_=$OcxtII5;
        } else {
            if (empty($AAAAAA_A__)) {
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($AAAAAA__A_);
                $AAAAAA_A__=$OcxtII5;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AAAAA_AAAA=$OcxtII5;
            $OcxI5=!empty($AAAAAA_A__['ids']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAAAAA_A__['ids'];
                $AAAAA_AAAA=$OcxtII5;
            }
            $OcxI5=self::getSet()['selfbuy_achievement']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AAAAAA__A_;
                $AAAAA_AAAA[]=$OcxtII5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$AAAAA_AAAA;
            $OcxzAvPvPI6=array();
            $OcxzAvPvPI6[]=1;
            $OcxzAvPvPI6[]=2;
            $OcxzAvPvPI6[]=3;
            $OcxzAvPI7=array();
            $OcxzAvPI7[]='in';
            $OcxzAvPI7[]=$OcxzAvPvPI6;
            $OcxzAvPvPI8=array();
            $OcxzAvPvPI8[]=-1;
            $OcxzAvPvPI8[]=2;
            $OcxzAvPI9=array();
            $OcxzAvPI9[]='in';
            $OcxzAvPI9[]=$OcxzAvPvPI8;
            $OcxzAIA=array();
            $OcxzAIA['o.uniacid']=UNIACID;
            $OcxzAIA['o.user_id']=$OcxzAvPI5;
            $OcxzAIA['o.status']=$OcxzAvPI7;
            $OcxzAIA['o.refund_status']=$OcxzAvPI9;
            unset($OcxtII5);
            $OcxtII5=$OcxzAIA;
            $AAAAAA____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AAAAAA____)->sum("og.upgrade_score");
            $AAAAA_AAA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($AAAAA_AAA_);
            $AAAAA_AAA_=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AAAAAA__A_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->sum("team_upgrade_score");
            $AAAAAA___A=$OcxtII5;
            $OcxI5=$AAAAA_AAA_+intval($AAAAAA___A);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $AAAAA_AAA_=$OcxtII6;
            unset($OcxtII5);
            $OcxtII5=$AAAAA_AAA_;
            $AAAAA_AA_A['team_upgrade_score']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAA_AA_A;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$AAAAA_AAA_>=$AAAAA_AA__;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function ztzhidLevelUser($AAAAAAAA_A,$AAAAAAAAA_,$AAAAAAAAAA)
{
        $__xend_args=array($AAAAAAAA_A,$AAAAAAAAA_,$AAAAAAAAAA)+func_get_args();
        $AAAAAAAA_A=$__xend_args[0];
        $AAAAAAAAA_=$__xend_args[1];
        $AAAAAAAAAA=$__xend_args[2];
        $OcxU=empty($AAAAAAAA_A);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$AAAAAAAAA_['zt_zhid_level_user'];
        $AAAAAA_AA_=$OcxtII5;
        $OcxU=empty($AAAAAA_AA_);
        if ($OcxU) {
            if ($AAAAAAAAAA==1) {
                return false;
            }
            return true;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5["uniacid"]=UNIACID;
        $OcxzAvPI5["sup_uid"]=$AAAAAAAA_A;
        $OcxzAvPI5["is_distributor"]=1;
        $OcxzAvPI5["distributor_status"]=1;
        $OcxzAvPI6=array();
        $OcxzAvPI6[]='id';
        $OcxzAvPI6[]='level';
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field($OcxzAvPI6)->select();
        $AAAAAA_AAA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AAAAAAA___=$OcxtII5;
        $OcxI5=!empty($AAAAAA_AAA);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AAAAAA_AAA as $AAAAAAA__A=>$AAAAAAA_A_){$OcxEc1[$AAAAAAA__A]=$AAAAAAA_A_;};
            $Ocx1i=0;
            L111203:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L112107;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AAAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAAA__A[$Ocx1i];
            $AAAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AAAAAAA__A];
            $AAAAAAA_A_=$OcxtII5;
            if (empty($AAAAAAA___[$AAAAAAA_A_['level']])) {
                unset($OcxtII5);
                $OcxtII5=1;
                $AAAAAAA___[$AAAAAAA_A_['level']]=$OcxtII5;
                goto L112049;
            }
            $OcxI5=$AAAAAAA___[$AAAAAAA_A_['level']]+1;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AAAAAAA___[$AAAAAAA_A_['level']]=$OcxtII5;
            L112049:
            $Ocx1i=$Ocx1i+1;
            goto L111203;
        }
        L112107:
        unset($OcxtII5);
        $OcxtII5=true;
        $AAAAAAA_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $AAAAAAAA__=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AAAAAA_AA_ as $AAAAAAA__A=>$AAAAAAA_A_){$OcxEc1[$AAAAAAA__A]=$AAAAAAA_A_;};
        $Ocx1i=0;
        L112392:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AAAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AAAAAAA__A[$Ocx1i];
            $AAAAAAA__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AAAAAAA__A];
            $AAAAAAA_A_=$OcxtII5;
            $OcxI5=intval($AAAAAAA_A_['num'])>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $AAAAAAAA__=$OcxtII5;
                $OcxI5=intval($AAAAAAA_A_['num'])>intval($AAAAAAA___[$AAAAAAA__A]);
                if(!($OcxI5))goto L113886;
                unset($OcxtII5);
                $OcxtII5=false;
                $AAAAAAA_AA=$OcxtII5;
            }
            L113886:
            $Ocx1i=$Ocx1i+1;
            goto L112392;
        }
        $OcxI5=$AAAAAAAAAA==1;
        $OcxI6=(bool)$OcxI5;
        if ($OcxI6) {
            $OcxI6=(bool)$AAAAAAA_AA;
        }
        $OcxI7=(bool)$OcxI6;
        if ($OcxI7) {
            $OcxI7=(bool)$AAAAAAAA__;
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=false;
            $AAAAAAA_AA=$OcxtII5;
        }
        return $AAAAAAA_AA;
}public static function zhidLevelUser($A_______AA_,$A_______AAA,$A______A___=[],$A______A__A)
{
        $__xend_args=array($A_______AA_,$A_______AAA,$A______A___,$A______A__A)+func_get_args();
        $A_______AA_=$__xend_args[0];
        $A_______AAA=$__xend_args[1];
        $A______A___=$__xend_args[2];
        $A______A__A=$__xend_args[3];
        $OcxBuEt85=array();
        $OcxBuEt85[]=15;
        $OcxBuEt85[]=19;
        $OcxBuEt85[]=3;
        $OcxBuEt85[]=5;
        $OcxBuEt85[]=20;
        $OcxU=empty($A_______AA_);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$A_______AAA['zhid_level_user'];
        $A__________=$OcxtII5;
        $OcxU=empty($A__________);
        if ($OcxU) {
            if ($A______A__A==1) {
                return false;
            }
            return true;
        }
        $OcxU=empty($A______A___);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=FenxiaoUser::getAllDown($A_______AA_);
            $A______A___=$OcxtII5;
        }
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_________A=$OcxtII5;
        $OcxOiRy745=8014;
        $OcxI5=!empty($A______A___['users']);
        if ($OcxI5) {
            $OcxOiRy745=$OcxBuEt85[4]*$OcxBuEt85[0];
            goto L116243;
        }
        $OcxOiRy745=$OcxBuEt85[2]*$OcxBuEt85[1];
        L116243:
        $OcxI5=19*18;
        $OcxI6=$OcxI5-285;
        $OcxI7=$OcxOiRy745==$OcxI6;
        if ($OcxI7) {
            return false;
        }
        $OcxI5=6*18;
        $OcxI6=$OcxI5+192;
        $OcxI7=$OcxOiRy745==$OcxI6;
        if ($OcxI7) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A______A___['users'] as $A________A_=>$A________AA){$OcxEc1[$A________A_]=$A________AA;};
            $Ocx1i=0;
            L116652:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L118033;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A________A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A________A_[$Ocx1i];
            $A________A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A________A_];
            $A________AA=$OcxtII5;
            $OcxI5=$A________AA['is_distributor']==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A________AA['distributor_status']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                if (empty($A_________A[$A________AA['level']])) {
                    unset($OcxtII5);
                    $OcxtII5=1;
                    $A_________A[$A________AA['level']]=$OcxtII5;
                    goto L117975;
                }
                $OcxI5=$A_________A[$A________AA['level']]+1;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_________A[$A________AA['level']]=$OcxtII5;
            }
            L117975:
            $Ocx1i=$Ocx1i+1;
            goto L116652;
        }
        L118033:
        unset($OcxtII5);
        $OcxtII5=true;
        $A_______A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $A_______A_A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A__________ as $A________A_=>$A________AA){$OcxEc1[$A________A_]=$A________AA;};
        $Ocx1i=0;
        L118325:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A________A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A________A_[$Ocx1i];
            $A________A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A________A_];
            $A________AA=$OcxtII5;
            $OcxI5=intval($A________AA['num'])>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $A_______A_A=$OcxtII5;
                $OcxI5=intval($A________AA['num'])>intval($A_________A[$A________A_]);
                if(!($OcxI5))goto L119828;
                unset($OcxtII5);
                $OcxtII5=false;
                $A_______A__=$OcxtII5;
            }
            L119828:
            $Ocx1i=$Ocx1i+1;
            goto L118325;
        }
        $OcxI5=$A______A__A==1;
        $OcxI6=(bool)$OcxI5;
        if ($OcxI6) {
            $OcxI6=(bool)$A_______A__;
        }
        $OcxI7=(bool)$OcxI6;
        if ($OcxI7) {
            $OcxI7=(bool)$A_______A_A;
        }
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=false;
            $A_______A__=$OcxtII5;
        }
        return $A_______A__;
}public static function teamUser($A______AA_A,$A______AAA_,$A______AAAA=[],$A_____A____)
{
        $__xend_args=array($A______AA_A,$A______AAA_,$A______AAAA,$A_____A____)+func_get_args();
        $A______AA_A=$__xend_args[0];
        $A______AAA_=$__xend_args[1];
        $A______AAAA=$__xend_args[2];
        $A_____A____=$__xend_args[3];
        if (empty($A______AA_A)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A______AAA_['team_user']);
        $A______A_A_=$OcxtII5;
        $OcxI5=$A______A_A_<=0;
        if ($OcxI5) {
            if ($A_____A____==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A______A_AA=$OcxtII5;
        $OcxI5=!empty($A______A_AA['team_user']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A______A_AA['team_user'];
            $A______AA__=$OcxtII5;
        } else {
            if (empty($A______AAAA)) {
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($A______AA_A);
                $A______AAAA=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=intval(count($A______AAAA['ids']));
            $A______AA__=$OcxtII5;
            $OcxI5=self::getSet()['is_selfbuy']==1;
            if ($OcxI5) {
                $OcxI5=$A______AA__+1;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                $A______AA__=$OcxtII6;
            }
            unset($OcxtII5);
            $OcxtII5=$A______AA__;
            $A______A_AA['team_user']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A______A_AA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A______AA__>=$A______A_A_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function teamOrder($A_____A_AA_,$A_____A_AAA,$A_____AA___=[],$A_____AA__A)
{
        $__xend_args=array($A_____A_AA_,$A_____A_AAA,$A_____AA___,$A_____AA__A)+func_get_args();
        $A_____A_AA_=$__xend_args[0];
        $A_____A_AAA=$__xend_args[1];
        $A_____AA___=$__xend_args[2];
        $A_____AA__A=$__xend_args[3];
        if (empty($A_____A_AA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A_____A_AAA['team_order']);
        $A_____A___A=$OcxtII5;
        $OcxI5=$A_____A___A<=0;
        if ($OcxI5) {
            if ($A_____AA__A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A_____A__A_=$OcxtII5;
        $OcxI5=!empty($A_____A__A_['team_order']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$A_____A__A_['team_order'];
            $A_____A__AA=$OcxtII5;
        } else {
            if (empty($A_____AA___)) {
                unset($OcxtII5);
                $OcxtII5=FenxiaoUser::getAllDown($A_____A_AA_);
                $A_____AA___=$OcxtII5;
            }
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_____A_A__=$OcxtII5;
            $OcxI5=!empty($A_____AA___['ids']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_____AA___['ids'];
                $A_____A_A__=$OcxtII5;
            }
            $OcxI5=self::getSet()['selfbuy_achievement']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_____A_AA_;
                $A_____A_A__[]=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A_____A_A__;
            $OcxzAvPvPvPI6=array();
            $OcxzAvPvPvPI6[]=1;
            $OcxzAvPvPvPI6[]=2;
            $OcxzAvPvPvPI6[]=3;
            $OcxzAvPvPI7=array();
            $OcxzAvPvPI7[]='in';
            $OcxzAvPvPI7[]=$OcxzAvPvPvPI6;
            $OcxzAvPI8=array();
            $OcxzAvPI8['uniacid']=UNIACID;
            $OcxzAvPI8['user_id']=$OcxzAvPvPI5;
            $OcxzAvPI8['status']=$OcxzAvPvPI7;
            $OcxzAvPI8['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI8)->count();
            $A_____A__AA=$OcxtII5;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A_____A_A__;
            $OcxzAvPI6=array();
            $OcxzAvPI6['o.uniacid']=UNIACID;
            $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
            $OcxzAvPI6['o.status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id = u.id","LEFT")->where($OcxzAvPI6)->count();
            $A_____A_A_A=$OcxtII5;
            $OcxI5=intval($A_____A__AA)+intval($A_____A_A_A);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_____A__AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_____A__AA;
            $A_____A__A_['team_order']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_____A__A_;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A_____A__AA>=$A_____A___A;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function oneTeamOrder($A_____AAAA_,$A_____AAAAA,$A____A_____)
{
        $__xend_args=array($A_____AAAA_,$A_____AAAAA,$A____A_____)+func_get_args();
        $A_____AAAA_=$__xend_args[0];
        $A_____AAAAA=$__xend_args[1];
        $A____A_____=$__xend_args[2];
        if (empty($A_____AAAA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A_____AAAAA['level1_order']);
        $A_____AA_A_=$OcxtII5;
        $OcxI5=$A_____AA_A_<=0;
        if ($OcxI5) {
            if ($A____A_____==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A_____AA_AA=$OcxtII5;
        $OcxI5=!empty($A_____AA_AA['level1_order']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$A_____AA_AA['level1_order'];
            $A_____AAA__=$OcxtII5;
        } else {
            $OcxzAvPvPvPI5=array();
            $OcxzAvPvPvPI5[]=1;
            $OcxzAvPvPvPI5[]=2;
            $OcxzAvPvPvPI5[]=3;
            $OcxzAvPvPI6=array();
            $OcxzAvPvPI6[]='in';
            $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
            $OcxzAvPI7=array();
            $OcxzAvPI7['uniacid']=UNIACID;
            $OcxzAvPI7['one_share']=$A_____AAAA_;
            $OcxzAvPI7['status']=$OcxzAvPvPI6;
            $OcxzAvPI7['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI7)->count();
            $A_____AAA__=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['one_share']=$A_____AAAA_;
            $OcxzAvPI5['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->count();
            $A_____AAA_A=$OcxtII5;
            $OcxI5=intval($A_____AAA__)+intval($A_____AAA_A);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_____AAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_____AAA__;
            $A_____AA_AA['level1_order']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_____AA_AA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A_____AAA__>=$A_____AA_A_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function oneTeamAchievement($A____A__AAA,$A____A_A___,$A____A_A__A)
{
        $__xend_args=array($A____A__AAA,$A____A_A___,$A____A_A__A)+func_get_args();
        $A____A__AAA=$__xend_args[0];
        $A____A_A___=$__xend_args[1];
        $A____A_A__A=$__xend_args[2];
        if (empty($A____A__AAA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A____A_A___['level1_achievement']);
        $A____A____A=$OcxtII5;
        $OcxI5=$A____A____A<=0;
        if ($OcxI5) {
            if ($A____A_A__A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A____A___A_=$OcxtII5;
        $OcxI5=!empty($A____A___A_['level1_achievement']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A____A___A_['level1_achievement'];
            $A____A___AA=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=0;
            $A____A___AA=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$A____A__AAA;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
            $A____A__A__=$OcxtII5;
            $OcxI5=!empty($A____A__A__);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_column($A____A__A__,'id');
                $A____A__A_A=$OcxtII5;
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$A____A__A_A;
                $OcxzAvPI6=array();
                $OcxzAvPI6['o.user_id']=$OcxzAvPvPI5;
                unset($OcxtII5);
                $OcxtII5=Order::getAchievement($OcxzAvPI6);
                $A____A___AA=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A____A__A_A;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=UNIACID;
            $OcxzAvPI6['user_id']=$OcxzAvPvPI5;
            $OcxzAvPI6['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI6)->sum("price");
            $A____A__AA_=$OcxtII5;
            $OcxI5=floatval($A____A___AA)+floatval($A____A__AA_);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A____A___AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____A___AA;
            $A____A___A_['level1_achievement']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____A___A_;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A____A___AA>=$A____A____A;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function oneTeam($A____A_AA_A,$A____A_AAA_,$A____A_AAAA)
{
        $__xend_args=array($A____A_AA_A,$A____A_AAA_,$A____A_AAAA)+func_get_args();
        $A____A_AA_A=$__xend_args[0];
        $A____A_AAA_=$__xend_args[1];
        $A____A_AAAA=$__xend_args[2];
        if (empty($A____A_AA_A)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A____A_AAA_['level1_team']);
        $A____A_A_A_=$OcxtII5;
        $OcxI5=$A____A_A_A_<=0;
        if ($OcxI5) {
            if ($A____A_AAAA==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A____A_A_AA=$OcxtII5;
        $OcxI5=!empty($A____A_A_AA['level1_team']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$A____A_A_AA['level1_team'];
            $A____A_AA__=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$A____A_AA_A;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->count();
            $A____A_AA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A____A_AA__);
            $A____A_AA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____A_AA__;
            $A____A_A_AA['level1_team']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____A_A_AA;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A____A_AA__>=$A____A_A_A_;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function oneLevelDistributors($A____AA_AA_,$A____AA_AAA,$A____AAA___)
{
        $__xend_args=array($A____AA_AA_,$A____AA_AAA,$A____AAA___)+func_get_args();
        $A____AA_AA_=$__xend_args[0];
        $A____AA_AAA=$__xend_args[1];
        $A____AAA___=$__xend_args[2];
        if (empty($A____AA_AA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A____AA_AAA['level1_distributor']);
        $A____AA____=$OcxtII5;
        $OcxI5=$A____AA____<=0;
        if ($OcxI5) {
            if ($A____AAA___==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A____AA___A=$OcxtII5;
        $OcxI5=!empty($A____AA___A['level1_distributor']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A____AA___A['level1_distributor'];
            $A____AA__A_=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=self::getSet();
            $A____AA__AA=$OcxtII5;
            $OcxI5=$A____AA__AA['transfer_mode']==1;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['is_distributor']=1;
                $OcxzAvPI5['distributor_status']=1;
                $OcxzAvPI5['sup_uid']=$A____AA_AA_;
                $OcxzAvPI5['first_sup_uid']=0;
                $OcxzAvPI5['transfer_sup_uid']=0;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id,first_sup_uid")->order("id asc")->select();
                $A____AA_A__=$OcxtII5;
                $OcxI5=!empty($A____AA_A__);
                if(!($OcxI5))goto L140422;
                $OcxI5=count($A____AA_A__)>=$A____AA____;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=count($A____AA_A__);
                    $A____AA__A_=$OcxtII5;
                    goto L140422;
                }
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['is_distributor']=1;
                $OcxzAvPI5['distributor_status']=1;
                $OcxzAvPI5['sup_uid']=0;
                $OcxzAvPI5['first_sup_uid']=$A____AA_AA_;
                $OcxzAvPI5['transfer_sup_uid']=$A____AA_AA_;
                $OcxzAvPI6=array();
                $OcxzAvPI6[]='id,first_sup_uid';
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field($OcxzAvPI6)->order('id asc')->select();
                $A____AA_A_A=$OcxtII5;
                $OcxI5=!empty($A____AA_A_A);
                if(!($OcxI5))goto L140422;
                $OcxI5=count($A____AA_A__)+count($A____AA_A_A);
                $OcxI6=$OcxI5>=$A____AA____;
                if(!($OcxI6))goto L140422;
                $OcxI5=count($A____AA_A__)+count($A____AA_A_A);
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A____AA__A_=$OcxtII5;
                goto L140422;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$A____AA_AA_;
            $OcxzAvPI5["is_distributor"]=1;
            $OcxzAvPI5['distributor_status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->count();
            $A____AA__A_=$OcxtII5;
            L140422:
            unset($OcxtII5);
            $OcxtII5=intval($A____AA__A_);
            $A____AA__A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____AA__A_;
            $A____AA___A['level1_distributor']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____AA___A;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A____AA__A_>=$A____AA____;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function twoLevelDistributors($A____AAAAA_,$A____AAAAAA,$A___A______)
{
        $__xend_args=array($A____AAAAA_,$A____AAAAAA,$A___A______)+func_get_args();
        $A____AAAAA_=$__xend_args[0];
        $A____AAAAAA=$__xend_args[1];
        $A___A______=$__xend_args[2];
        $OcxBuEt92=array();
        $OcxBuEt92[]=19;
        $OcxBuEt92[]=8;
        $OcxBuEt92[]=20;
        $OcxBuEt92[]=11;
        $OcxBuEt92[]=8;
        if (empty($A____AAAAA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A____AAAAAA['level2_distributor']);
        $A____AAA__A=$OcxtII5;
        $OcxI5=$A____AAA__A<=0;
        if ($OcxI5) {
            if ($A___A______==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A____AAA_A_=$OcxtII5;
        $OcxOiRy856=8018;
        $OcxI5=!empty($A____AAA_A_['level2_distributor']);
        if ($OcxI5) {
            $OcxOiRy856=$OcxBuEt92[4]*$OcxBuEt92[3];
            goto L142418;
        }
        $OcxOiRy856=$OcxBuEt92[3]*$OcxBuEt92[1];
        $OcxOiRy856=6554+$OcxOiRy856;
        L142418:
        $OcxI5=4*13;
        $OcxI6=$OcxI5+6590;
        $OcxI7=$OcxOiRy856==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$A____AAAAA_;
            $OcxzAvPI5["is_distributor"]=1;
            $OcxzAvPI5['distributor_status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
            $A____AAAA__=$OcxtII5;
            if (!empty($A____AAAA__)) {
                unset($OcxtII5);
                $OcxtII5=array_column($A____AAAA__,'id');
                $A____AAAA_A=$OcxtII5;
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$A____AAAA_A;
                $OcxzAvPI6=array();
                $OcxzAvPI6['uniacid']=UNIACID;
                $OcxzAvPI6['sup_uid']=$OcxzAvPvPI5;
                $OcxzAvPI6["is_distributor"]=1;
                $OcxzAvPI6['distributor_status']=1;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI6)->count();
                $A____AAA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A____AAA_AA);
                $A____AAA_AA=$OcxtII5;
                goto L143591;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A____AAA_AA=$OcxtII5;
            L143591:
            unset($OcxtII5);
            $OcxtII5=$A____AAA_AA;
            $A____AAA_A_['level2_distributor']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A____AAA_A_;
            self::$conditions_data=$OcxtII5;
            goto L144030;
        }
        $OcxI5=16*7;
        $OcxI6=$OcxI5-24;
        $OcxI7=$OcxOiRy856==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$A____AAA_A_['level2_distributor'];
            $A____AAA_AA=$OcxtII5;
        }
        L144030:
        $OcxI5=$A____AAA_AA>=$A____AAA__A;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function onetwoLevelDistributors($A___A___AA_,$A___A___AAA,$A___A__A___)
{
        $__xend_args=array($A___A___AA_,$A___A___AAA,$A___A__A___)+func_get_args();
        $A___A___AA_=$__xend_args[0];
        $A___A___AAA=$__xend_args[1];
        $A___A__A___=$__xend_args[2];
        if (empty($A___A___AA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=intval($A___A___AAA['level12_distributor']);
        $A___A_____A=$OcxtII5;
        $OcxI5=$A___A_____A<=0;
        if ($OcxI5) {
            if ($A___A__A___==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::$conditions_data;
        $A___A____A_=$OcxtII5;
        $OcxI5=!empty($A___A____A_['level12_distributor']);
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=$A___A____A_['level12_distributor'];
            $A___A____AA=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['sup_uid']=$A___A___AA_;
            $OcxzAvPI5["is_distributor"]=1;
            $OcxzAvPI5['distributor_status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
            $A___A___A__=$OcxtII5;
            $OcxI5=!empty($A___A___A__);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_column($A___A___A__,'id');
                $A___A___A_A=$OcxtII5;
                $OcxzAvPvPI5=array();
                $OcxzAvPvPI5[]='in';
                $OcxzAvPvPI5[]=$A___A___A_A;
                $OcxzAvPI6=array();
                $OcxzAvPI6['uniacid']=UNIACID;
                $OcxzAvPI6['sup_uid']=$OcxzAvPvPI5;
                $OcxzAvPI6["is_distributor"]=1;
                $OcxzAvPI6['distributor_status']=1;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI6)->count();
                $A___A____AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A___A____AA);
                $A___A____AA=$OcxtII5;
                $OcxI5=$A___A____AA+count($A___A___A__);
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                $A___A____AA=$OcxtII6;
                goto L147014;
            }
            unset($OcxtII5);
            $OcxtII5=0;
            $A___A____AA=$OcxtII5;
            L147014:
            unset($OcxtII5);
            $OcxtII5=$A___A____AA;
            $A___A____A_['level12_distributor']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A___A____A_;
            self::$conditions_data=$OcxtII5;
        }
        $OcxI5=$A___A____AA>=$A___A_____A;
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function purchaseGoods($A___A__AAAA,$A___A_A____,$A___A_A___A)
{
        $__xend_args=array($A___A__AAAA,$A___A_A____,$A___A_A___A)+func_get_args();
        $A___A__AAAA=$__xend_args[0];
        $A___A_A____=$__xend_args[1];
        $A___A_A___A=$__xend_args[2];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A___A__A__A=$OcxtII5;
        $OcxU=empty($A___A__AAAA);
        if ($OcxU) {
            return false;
        }
        $OcxU=empty($A___A_A____['become_goods']);
        if ($OcxU) {
            if ($A___A_A___A==1) {
                return false;
            }
            return true;
        }
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A___A__A_A_=$OcxtII5;
        $OcxI5=$A___A__A__A['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___A__A_A_=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=explode(",",$A___A_A____['become_goods']);
        $A___A__A_AA=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5[]='in';
        $OcxzAvPI5[]=$A___A__A_A_;
        $OcxzAvPI6=array();
        $OcxzAvPI6[]='in';
        $OcxzAvPI6[]=$A___A__A_AA;
        $OcxzAI7=array();
        $OcxzAI7["o.uniacid"]=UNIACID;
        $OcxzAI7["o.user_id"]=$A___A__AAAA;
        $OcxzAI7['o.status']=$OcxzAvPI5;
        $OcxzAI7['o.refund_status']=-1;
        $OcxzAI7['og.goods_id']=$OcxzAvPI6;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI7;
        $A___A__AA__=$OcxtII5;
        $OcxI5=$A___A__A__A['is_becomedue']==1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A___A__AAAA);
            $A___A__AA_A=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]='>';
            $OcxzAI5[]=$A___A__AA_A['fenxiao_becomedue_time'];
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___A__AA__['o.createtime']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A___A__AA__)->find();
        $A___A__AAA_=$OcxtII5;
        $OcxU=empty($A___A__AAA_);
        if ($OcxU) {
            return false;
        }
        return true;
}public static function dandPurchaseGoods($A___A_AA___,$A___A_AA__A,$A___A_AA_A_)
{
        $__xend_args=array($A___A_AA___,$A___A_AA__A,$A___A_AA_A_)+func_get_args();
        $A___A_AA___=$__xend_args[0];
        $A___A_AA__A=$__xend_args[1];
        $A___A_AA_A_=$__xend_args[2];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A___A_A__A_=$OcxtII5;
        $OcxU=empty($A___A_AA___);
        if ($OcxU) {
            return false;
        }
        $OcxI6=(bool)empty($A___A_AA__A['become_goods']);
        if (!$OcxI6) {
            $OcxI5=$A___A_AA_A_==1;
            $OcxI6=(bool)$OcxI5;
        }
        $OcxI8=(bool)$OcxI6;
        if (!$OcxI8) {
            $OcxI7=$A___A_A__A_['dand_up']!=1;
            $OcxI8=(bool)$OcxI7;
        }
        if ($OcxI8) {
            return false;
        }
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A___A_A__AA=$OcxtII5;
        $OcxI5=$A___A_A__A_['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___A_A__AA=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=explode(",",$A___A_AA__A['become_goods']);
        $A___A_A_A__=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5[]='in';
        $OcxzAvPI5[]=$A___A_A__AA;
        $OcxzAvPI6=array();
        $OcxzAvPI6[]='in';
        $OcxzAvPI6[]=$A___A_A_A__;
        $OcxzAI7=array();
        $OcxzAI7["o.uniacid"]=UNIACID;
        $OcxzAI7["o.user_id"]=$A___A_AA___;
        $OcxzAI7['o.status']=$OcxzAvPI5;
        $OcxzAI7['o.refund_status']=-1;
        $OcxzAI7['og.goods_id']=$OcxzAvPI6;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI7;
        $A___A_A_A_A=$OcxtII5;
        $OcxI5=$A___A_A__A_['is_becomedue']==1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A___A_AA___);
            $A___A_A_AA_=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5[]='>';
            $OcxzAI5[]=$A___A_A_AA_['fenxiao_becomedue_time'];
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___A_A_A_A['o.createtime']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A___A_A_A_A)->find();
        $A___A_A_AAA=$OcxtII5;
        $OcxU=empty($A___A_A_AAA);
        if ($OcxU) {
            return false;
        }
        return true;
}public static function purchaseMemberCard($A___A_AAA_A,$A___A_AAAA_,$A___A_AAAAA)
{
        $__xend_args=array($A___A_AAA_A,$A___A_AAAA_,$A___A_AAAAA)+func_get_args();
        $A___A_AAA_A=$__xend_args[0];
        $A___A_AAAA_=$__xend_args[1];
        $A___A_AAAAA=$__xend_args[2];
        $OcxU=empty($A___A_AAA_A);
        if ($OcxU) {
            return false;
        }
        $OcxU=empty($A___A_AAAA_['member_card']);
        if ($OcxU) {
            if ($A___A_AAAAA==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A___A_AA_AA=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        $OcxzAvPI5['user_id']=$A___A_AAA_A;
        $OcxzAvPI5['member_card_id']=$A___A_AAAA_['member_card'];
        $OcxzAvPI5['status']=1;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->find();
        $A___A_AAA__=$OcxtII5;
        $OcxI5=!empty($A___A_AAA__);
        if ($OcxI5) {
            $OcxI5=$A___A_AAA__['endtime']==-1;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A___A_AAA__['endtime']>time();
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L156314;
            return true;
        }
        L156314:
        return false;
}public static function YajinMoney($A___AA___A_,$A___AA___AA,$A___AA__A__,$A___AA__A_A)
{
        $__xend_args=array($A___AA___A_,$A___AA___AA,$A___AA__A__,$A___AA__A_A)+func_get_args();
        $A___AA___A_=$__xend_args[0];
        $A___AA___AA=$__xend_args[1];
        $A___AA__A__=$__xend_args[2];
        $A___AA__A_A=$__xend_args[3];
        if (empty($A___AA___A_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($A___AA___AA['yajin_money']);
        $A___AA_____=$OcxtII5;
        $OcxI5=$A___AA_____<=0;
        if ($OcxI5) {
            if ($A___AA__A_A==1) {
                return false;
            }
            return true;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        $OcxzAvPI5['user_id']=$A___AA___A_;
        $OcxzAvPI5['type']=0;
        $OcxzAvPI5['status']=1;
        $OcxzAvPI5['extend']=intval($A___AA__A__['id']);
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_yajin_record")->where($OcxzAvPI5)->find();
        $A___AA____A=$OcxtII5;
        $OcxI5=!empty($A___AA____A);
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function czBalance($A___AA_A___,$A___AA_A__A,$A___AA_A_A_)
{
        $__xend_args=array($A___AA_A___,$A___AA_A__A,$A___AA_A_A_)+func_get_args();
        $A___AA_A___=$__xend_args[0];
        $A___AA_A__A=$__xend_args[1];
        $A___AA_A_A_=$__xend_args[2];
        if (empty($A___AA_A___)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=floatval($A___AA_A__A['cz_balance']);
        $A___AA__AA_=$OcxtII5;
        $OcxI5=$A___AA__AA_<=0;
        if ($OcxI5) {
            if ($A___AA_A_A_==1) {
                return false;
            }
            return true;
        }
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='>=';
        $OcxzAvPvPI5[]=$A___AA__AA_;
        $OcxzAvPI6=array();
        $OcxzAvPI6['uniacid']=UNIACID;
        $OcxzAvPI6['user_id']=$A___AA_A___;
        $OcxzAvPI6['status']=1;
        $OcxzAvPI6['money']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_recharge_order")->where($OcxzAvPI6)->find();
        $A___AA__AAA=$OcxtII5;
        $OcxI5=!empty($A___AA__AAA);
        if ($OcxI5) {
            return true;
        }
        return false;
}public static function purchaseZdGoods1($A___AAAA_AA,$A___AAAAA__,$A___AAAAA_A)
{
        $__xend_args=array($A___AAAA_AA,$A___AAAAA__,$A___AAAAA_A)+func_get_args();
        $A___AAAA_AA=$__xend_args[0];
        $A___AAAAA__=$__xend_args[1];
        $A___AAAAA_A=$__xend_args[2];
        if (empty($A___AAAA_AA)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$A___AAAAA__['purchase_zd_goods1'];
        $A___AA_A_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A___AAAAA__['purchase_zd_goods1_single']);
        $A___AA_AA__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A___AAAAA__['purchase_zd_goods1_total']);
        $A___AA_AA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $A___AA_AAA_=$OcxtII5;
        $OcxI5=!empty($A___AA_A_AA);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A___AA_A_AA as $A___AA_AAAA=>$A___AAA____){$OcxEc1[$A___AA_AAAA]=$A___AAA____;};
            $Ocx1i=0;
            L161069:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L162762;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A___AA_AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A___AA_AAAA[$Ocx1i];
            $A___AA_AAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A___AA_AAAA];
            $A___AAA____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A___AAA____['num']);
            $A___AAA___A=$OcxtII5;
            $OcxI5=$A___AA_AA__==1;
            if ($OcxI5) {
                $OcxI5=$A___AAA___A>0;
                if(!($OcxI5))goto L162704;
                unset($OcxtII5);
                $OcxtII5=false;
                $A___AA_AAA_=$OcxtII5;
                goto L162762;
            }
            $OcxI5=$A___AA_AA__==2;
            if ($OcxI5) {
                $OcxI5=$A___AA_AA_A>0;
                if(!($OcxI5))goto L162704;
                unset($OcxtII5);
                $OcxtII5=false;
                $A___AA_AAA_=$OcxtII5;
                goto L162762;
            }
            $OcxI5=$A___AAA___A>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $A___AA_AAA_=$OcxtII5;
                goto L162762;
            }
            L162704:
            $Ocx1i=$Ocx1i+1;
            goto L161069;
        }
        L162762:
        if ($A___AA_AAA_) {
            if ($A___AAAAA_A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A___AAA__A_=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A___AAA__AA=$OcxtII5;
        $OcxI5=$A___AAA__A_['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A___AAA__AA=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=true;
        $A___AAA_A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A___AAA_A_A=$OcxtII5;
        $OcxI5=$A___AA_AA__==2;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_column($A___AA_A_AA,"goods_id");
            $A___AAA_AA_=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$A___AAA__AA;
            $OcxzAvPI6=array();
            $OcxzAvPI6[]='in';
            $OcxzAvPI6[]=$A___AAA_AA_;
            $OcxzAI7=array();
            $OcxzAI7["o.uniacid"]=UNIACID;
            $OcxzAI7["o.user_id"]=$A___AAAA_AA;
            $OcxzAI7['o.status']=$OcxzAvPI5;
            $OcxzAI7['o.refund_status']=-1;
            $OcxzAI7['og.goods_id']=$OcxzAvPI6;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI7;
            $A___AAA_AAA=$OcxtII5;
            $OcxI5=$A___AAA__A_['is_becomedue']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A___AAAA_AA);
                $A___AAAA___=$OcxtII5;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$A___AAAA___['fenxiao_becomedue_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A___AAA_AAA['o.createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A___AAA_AAA)->sum("og.total");
            $A___AAAA__A=$OcxtII5;
            $OcxI5=$A___AA_AA_A<=0;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A___AA_AA_A>$A___AAAA__A;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L168889;
            unset($OcxtII5);
            $OcxtII5=false;
            $A___AAA_A__=$OcxtII5;
        } else {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A___AA_A_AA as $A___AA_AAAA=>$A___AAA____){$OcxEc1[$A___AA_AAAA]=$A___AAA____;};
            $Ocx1i=0;
            L166060:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A___AA_AAAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A___AA_AAAA[$Ocx1i];
                $A___AA_AAAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A___AA_AAAA];
                $A___AAA____=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A___AAA____['num']);
                $A___AAA___A=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5[]='in';
                $OcxzAvPI5[]=$A___AAA__AA;
                $OcxzAvPI6=array();
                $OcxzAvPI6[]='>=';
                $OcxzAvPI6[]=$A___AAA___A;
                $OcxzAI7=array();
                $OcxzAI7["o.uniacid"]=UNIACID;
                $OcxzAI7["o.user_id"]=$A___AAAA_AA;
                $OcxzAI7['o.status']=$OcxzAvPI5;
                $OcxzAI7['o.refund_status']=-1;
                $OcxzAI7['og.goods_id']=$A___AAA____['goods_id'];
                $OcxzAI7['og.total']=$OcxzAvPI6;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI7;
                $A___AAA_AAA=$OcxtII5;
                $OcxI5=$A___AAA__A_['is_becomedue']==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=User::getInfo($A___AAAA_AA);
                    $A___AAAA___=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='>';
                    $OcxzAI5[]=$A___AAAA___['fenxiao_becomedue_time'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A___AAA_AAA['o.createtime']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A___AAA_AAA)->find();
                $A___AAAA_A_=$OcxtII5;
                $OcxI5=$A___AA_AA__==1;
                if ($OcxI5) {
                    $OcxI5=!empty($A___AAAA_A_);
                    if(!($OcxI5))goto L168480;
                    $OcxoB10=$A___AAA_A_A;
                    $OcxoB11=$A___AAA_A_A+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB11;
                    $A___AAA_A_A=$OcxtII5;
                    goto L168526;
                }
                if (empty($A___AAAA_A_)) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A___AAA_A__=$OcxtII5;
                    goto L168526;
                }
                L168480:
                $Ocx1i=$Ocx1i+1;
                goto L166060;
            }
            L168526:
            $OcxI5=$A___AA_AA__==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A___AAA_A_A==0;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L168889;
            unset($OcxtII5);
            $OcxtII5=false;
            $A___AAA_A__=$OcxtII5;
        }
        L168889:
        return $A___AAA_A__;
}public static function purchaseZdGoods2($A__A___AAA_,$A__A___AAAA,$A__A__A____)
{
        $__xend_args=array($A__A___AAA_,$A__A___AAAA,$A__A__A____)+func_get_args();
        $A__A___AAA_=$__xend_args[0];
        $A__A___AAAA=$__xend_args[1];
        $A__A__A____=$__xend_args[2];
        if (empty($A__A___AAA_)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$A__A___AAAA['purchase_zd_goods2'];
        $A___AAAAAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A___AAAA['purchase_zd_goods2_single']);
        $A___AAAAAAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A___AAAA['purchase_zd_goods2_total']);
        $A__A_______=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A______A=$OcxtII5;
        $OcxI5=!empty($A___AAAAAA_);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A___AAAAAA_ as $A__A_____A_=>$A__A_____AA){$OcxEc1[$A__A_____A_]=$A__A_____AA;};
            $Ocx1i=0;
            L170254:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L171947;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__A_____A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__A_____A_[$Ocx1i];
            $A__A_____A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__A_____A_];
            $A__A_____AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A__A_____AA['num']);
            $A__A____A__=$OcxtII5;
            $OcxI5=$A___AAAAAAA==1;
            if ($OcxI5) {
                $OcxI5=$A__A____A__>0;
                if(!($OcxI5))goto L171889;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A______A=$OcxtII5;
                goto L171947;
            }
            $OcxI5=$A___AAAAAAA==2;
            if ($OcxI5) {
                $OcxI5=$A__A_______>0;
                if(!($OcxI5))goto L171889;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A______A=$OcxtII5;
                goto L171947;
            }
            $OcxI5=$A__A____A__>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A______A=$OcxtII5;
                goto L171947;
            }
            L171889:
            $Ocx1i=$Ocx1i+1;
            goto L170254;
        }
        L171947:
        if ($A__A______A) {
            if ($A__A__A____==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A____A_A=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A____AA_=$OcxtII5;
        $OcxI5=$A__A____A_A['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A____AA_=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A____AAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A__A___A___=$OcxtII5;
        $OcxI5=$A___AAAAAAA==2;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_column($A___AAAAAA_,"goods_id");
            $A__A___A__A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$A__A____AA_;
            $OcxzAvPI6=array();
            $OcxzAvPI6[]='in';
            $OcxzAvPI6[]=$A__A___A__A;
            $OcxzAI7=array();
            $OcxzAI7["o.uniacid"]=UNIACID;
            $OcxzAI7["o.user_id"]=$A__A___AAA_;
            $OcxzAI7['o.status']=$OcxzAvPI5;
            $OcxzAI7['o.refund_status']=-1;
            $OcxzAI7['og.goods_id']=$OcxzAvPI6;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI7;
            $A__A___A_A_=$OcxtII5;
            $OcxI5=$A__A____A_A['is_becomedue']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A__A___AAA_);
                $A__A___A_AA=$OcxtII5;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$A__A___A_AA['fenxiao_becomedue_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A___A_A_['o.createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A___A_A_)->sum("og.total");
            $A__A___AA__=$OcxtII5;
            $OcxI5=$A__A_______<=0;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__A_______>$A__A___AA__;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L178556;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A____AAA=$OcxtII5;
        } else {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A___AAAAAA_ as $A__A_____A_=>$A__A_____AA){$OcxEc1[$A__A_____A_]=$A__A_____AA;};
            $Ocx1i=0;
            L175263:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A_____A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_____A_[$Ocx1i];
                $A__A_____A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A_____A_];
                $A__A_____AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_____AA['num']);
                $A__A____A__=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5[]='in';
                $OcxzAvPI5[]=$A__A____AA_;
                $OcxzAI6=array();
                $OcxzAI6["o.uniacid"]=UNIACID;
                $OcxzAI6["o.user_id"]=$A__A___AAA_;
                $OcxzAI6['o.status']=$OcxzAvPI5;
                $OcxzAI6['o.refund_status']=-1;
                $OcxzAI6['og.goods_id']=$A__A_____AA['goods_id'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI6;
                $A__A___A_A_=$OcxtII5;
                $OcxI5=$A__A____A_A['is_becomedue']==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=User::getInfo($A__A___AAA_);
                    $A__A___A_AA=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='>';
                    $OcxzAI5[]=$A__A___A_AA['fenxiao_becomedue_time'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A__A___A_A_['o.createtime']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A___A_A_)->sum("og.total");
                $A__A___AA_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A___AA_A);
                $A__A___AA_A=$OcxtII5;
                $OcxI5=$A___AAAAAAA==1;
                if ($OcxI5) {
                    $OcxI5=$A__A___AA_A>=$A__A____A__;
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$A__A____A__>0;
                        $OcxI7=(bool)$OcxI6;
                    }
                    if(!($OcxI7))goto L178147;
                    $OcxoB11=$A__A___A___;
                    $OcxoB12=$A__A___A___+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB12;
                    $A__A___A___=$OcxtII5;
                    goto L178193;
                }
                $OcxI5=$A__A___AA_A<$A__A____A__;
                $OcxI7=(bool)$OcxI5;
                if ($OcxI7) {
                    $OcxI6=$A__A____A__>0;
                    $OcxI7=(bool)$OcxI6;
                }
                if ($OcxI7) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A__A____AAA=$OcxtII5;
                    goto L178193;
                }
                L178147:
                $Ocx1i=$Ocx1i+1;
                goto L175263;
            }
            L178193:
            $OcxI5=$A___AAAAAAA==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__A___A___==0;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L178556;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A____AAA=$OcxtII5;
        }
        L178556:
        return $A__A____AAA;
}public static function teamPurchaseZdGoods($A__A_A___A_,$A__A_A___AA,$A__A_A__A__,$A__A_A__A_A)
{
        $__xend_args=array($A__A_A___A_,$A__A_A___AA,$A__A_A__A__,$A__A_A__A_A)+func_get_args();
        $A__A_A___A_=$__xend_args[0];
        $A__A_A___AA=$__xend_args[1];
        $A__A_A__A__=$__xend_args[2];
        $A__A_A__A_A=$__xend_args[3];
        $OcxU=empty($A__A_A___A_);
        if ($OcxU) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$A__A_A___AA['team_purchase_zd_goods'];
        $A__A__A___A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A_A___AA['team_purchase_zd_goods_single']);
        $A__A__A__A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A_A___AA['team_purchase_zd_goods_total']);
        $A__A__A__AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A__A_A__=$OcxtII5;
        $OcxI5=!empty($A__A__A___A);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A__A___A as $A__A__A_A_A=>$A__A__A_AA_){$OcxEc1[$A__A__A_A_A]=$A__A__A_AA_;};
            $Ocx1i=0;
            L179976:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L181669;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__A__A_A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__A__A_A_A[$Ocx1i];
            $A__A__A_A_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__A__A_A_A];
            $A__A__A_AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A__A__A_AA_['num']);
            $A__A__A_AAA=$OcxtII5;
            $OcxI5=$A__A__A__A_==1;
            if ($OcxI5) {
                $OcxI5=$A__A__A_AAA>0;
                if(!($OcxI5))goto L181611;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A__A_A__=$OcxtII5;
                goto L181669;
            }
            $OcxI5=$A__A__A__A_==2;
            if ($OcxI5) {
                $OcxI5=$A__A__A__AA>0;
                if(!($OcxI5))goto L181611;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A__A_A__=$OcxtII5;
                goto L181669;
            }
            $OcxI5=$A__A__A_AAA>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A__A_A__=$OcxtII5;
                goto L181669;
            }
            L181611:
            $Ocx1i=$Ocx1i+1;
            goto L179976;
        }
        L181669:
        if ($A__A__A_A__) {
            if ($A__A_A__A_A==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A__AA___=$OcxtII5;
        $OcxU=empty($A__A_A__A__);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=FenxiaoUser::getAllDown($A__A_A___A_);
            $A__A_A__A__=$OcxtII5;
        }
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A__AA__A=$OcxtII5;
        $OcxI5=!empty($A__A_A__A__['ids']);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A__A_A__A__['ids'];
            $A__A__AA__A=$OcxtII5;
        }
        $OcxI5=self::getSet()['selfbuy_achievement']==1;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$A__A_A___A_;
            $A__A__AA__A[]=$OcxtII5;
        }
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A__AA_A_=$OcxtII5;
        $OcxI5=$A__A__AA___['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A__AA_A_=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A__AA_AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A__A__AAA__=$OcxtII5;
        $OcxI5=$A__A__A__A_==2;
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=array_column($A__A__A___A,"goods_id");
            $A__A__AAA_A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$A__A__AA__A;
            $OcxzAvPI6=array();
            $OcxzAvPI6[]='in';
            $OcxzAvPI6[]=$A__A__AA_A_;
            $OcxzAvPI7=array();
            $OcxzAvPI7[]='in';
            $OcxzAvPI7[]=$A__A__AAA_A;
            $OcxzAI8=array();
            $OcxzAI8["o.uniacid"]=UNIACID;
            $OcxzAI8["o.user_id"]=$OcxzAvPI5;
            $OcxzAI8['o.status']=$OcxzAvPI6;
            $OcxzAI8['o.refund_status']=-1;
            $OcxzAI8['og.goods_id']=$OcxzAvPI7;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI8;
            $A__A__AAAA_=$OcxtII5;
            $OcxI5=$A__A__AA___['is_becomedue']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A__A_A___A_);
                $A__A__AAAAA=$OcxtII5;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$A__A__AAAAA['fenxiao_becomedue_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A__AAAA_['o.createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A__AAAA_)->sum("og.total");
            $A__A_A_____=$OcxtII5;
            $OcxI5=$A__A__A__AA<=0;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__A__A__AA>$A__A_A_____;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L189211;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A__AA_AA=$OcxtII5;
        } else {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A__A___A as $A__A__A_A_A=>$A__A__A_AA_){$OcxEc1[$A__A__A_A_A]=$A__A__A_AA_;};
            $Ocx1i=0;
            L184570:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A__A_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A__A_A_A[$Ocx1i];
                $A__A__A_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A__A_A_A];
                $A__A__A_AA_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A__A_AA_['num']);
                $A__A__A_AAA=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5[]='in';
                $OcxzAvPI5[]=$A__A__AA__A;
                $OcxzAvPI6=array();
                $OcxzAvPI6[]='in';
                $OcxzAvPI6[]=$A__A__AA_A_;
                $OcxzAI7=array();
                $OcxzAI7["o.uniacid"]=UNIACID;
                $OcxzAI7["o.user_id"]=$OcxzAvPI5;
                $OcxzAI7['o.status']=$OcxzAvPI6;
                $OcxzAI7['o.refund_status']=-1;
                $OcxzAI7['og.goods_id']=$A__A__A_AA_['goods_id'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI7;
                $A__A__AAAA_=$OcxtII5;
                $OcxI5=$A__A__AA___['is_becomedue']==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=User::getInfo($A__A_A___A_);
                    $A__A__AAAAA=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='>';
                    $OcxzAI5[]=$A__A__AAAAA['fenxiao_becomedue_time'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A__A__AAAA_['o.createtime']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A__AAAA_)->sum("og.total");
                $A__A_A____A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_A____A);
                $A__A_A____A=$OcxtII5;
                $OcxI5=$A__A__A__A_==1;
                if ($OcxI5) {
                    $OcxI5=$A__A_A____A>=$A__A__A_AAA;
                    if(!($OcxI5))goto L187059;
                    $OcxoB12=$A__A__AAA__;
                    $OcxoB13=$A__A__AAA__+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB13;
                    $A__A__AAA__=$OcxtII5;
                    goto L187105;
                }
                $OcxI5=$A__A_A____A<$A__A__A_AAA;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A__A__AA_AA=$OcxtII5;
                    goto L187105;
                }
                L187059:
                $Ocx1i=$Ocx1i+1;
                goto L184570;
            }
            L187105:
            $OcxI5=$A__A__A__A_==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__A__AAA__==0;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L189211;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A__AA_AA=$OcxtII5;
        }
        L189211:
        return $A__A__AA_AA;
}public static function zhituiPurchaseZdGoods($A__A_AAA___,$A__A_AAA__A,$A__A_AAA_A_)
{
        $__xend_args=array($A__A_AAA___,$A__A_AAA__A,$A__A_AAA_A_)+func_get_args();
        $A__A_AAA___=$__xend_args[0];
        $A__A_AAA__A=$__xend_args[1];
        $A__A_AAA_A_=$__xend_args[2];
        if (empty($A__A_AAA___)) {
            return false;
        }
        unset($OcxtII5);
        $OcxtII5=$A__A_AAA__A['zhitui_purchase_zd_goods'];
        $A__A_A__AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A_AAA__A['zhitui_purchase_zd_goods_single']);
        $A__A_A__AAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A__A_AAA__A['zhitui_purchase_zd_goods_total']);
        $A__A_A_A___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A_A_A__A=$OcxtII5;
        $OcxI5=!empty($A__A_A__AA_);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A_A__AA_ as $A__A_A_A_A_=>$A__A_A_A_AA){$OcxEc1[$A__A_A_A_A_]=$A__A_A_A_AA;};
            $Ocx1i=0;
            L190601:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L192294;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A__A_A_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A__A_A_A_A_[$Ocx1i];
            $A__A_A_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A__A_A_A_A_];
            $A__A_A_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A__A_A_A_AA['num']);
            $A__A_A_AA__=$OcxtII5;
            $OcxI5=$A__A_A__AAA==1;
            if ($OcxI5) {
                $OcxI5=$A__A_A_AA__>0;
                if(!($OcxI5))goto L192236;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A_A_A__A=$OcxtII5;
                goto L192294;
            }
            $OcxI5=$A__A_A__AAA==2;
            if ($OcxI5) {
                $OcxI5=$A__A_A_A___>0;
                if(!($OcxI5))goto L192236;
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A_A_A__A=$OcxtII5;
                goto L192294;
            }
            $OcxI5=$A__A_A_AA__>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=false;
                $A__A_A_A__A=$OcxtII5;
                goto L192294;
            }
            L192236:
            $Ocx1i=$Ocx1i+1;
            goto L190601;
        }
        L192294:
        if ($A__A_A_A__A) {
            if ($A__A_AAA_A_==1) {
                return false;
            }
            return true;
        }
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A_A_AA_A=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        $OcxzAvPI5['sup_uid']=$A__A_AAA___;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
        $A__A_A_AAA_=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5[]=-1;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A_A_AAAA=$OcxtII5;
        $OcxI5=!empty($A__A_A_AAA_);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_column($A__A_A_AAA_,"id");
            $A__A_A_AAAA=$OcxtII5;
        }
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A_AA____=$OcxtII5;
        $OcxI5=$A__A_A_AA_A['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_AA____=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=true;
        $A__A_AA___A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A__A_AA__A_=$OcxtII5;
        $OcxI5=$A__A_A__AAA==2;
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=array_column($A__A_A__AA_,"goods_id");
            $A__A_AA__AA=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$A__A_A_AAAA;
            $OcxzAvPI6=array();
            $OcxzAvPI6[]='in';
            $OcxzAvPI6[]=$A__A_AA____;
            $OcxzAvPI7=array();
            $OcxzAvPI7[]='in';
            $OcxzAvPI7[]=$A__A_AA__AA;
            $OcxzAI8=array();
            $OcxzAI8["o.uniacid"]=UNIACID;
            $OcxzAI8["o.user_id"]=$OcxzAvPI5;
            $OcxzAI8['o.status']=$OcxzAvPI6;
            $OcxzAI8['o.refund_status']=-1;
            $OcxzAI8['og.goods_id']=$OcxzAvPI7;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI8;
            $A__A_AA_A__=$OcxtII5;
            $OcxI5=$A__A_A_AA_A['is_becomedue']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A__A_AAA___);
                $A__A_AA_A_A=$OcxtII5;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$A__A_AA_A_A['fenxiao_becomedue_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_AA_A__['o.createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A_AA_A__)->sum("og.total");
            $A__A_AA_AA_=$OcxtII5;
            $OcxI5=$A__A_A_A___<=0;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__A_A_A___>$A__A_AA_AA_;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L199316;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A_AA___A=$OcxtII5;
        } else {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A__A_A__AA_ as $A__A_A_A_A_=>$A__A_A_A_AA){$OcxEc1[$A__A_A_A_A_]=$A__A_A_A_AA;};
            $Ocx1i=0;
            L194675:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A__A_A_A_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A__A_A_A_A_[$Ocx1i];
                $A__A_A_A_A_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A__A_A_A_A_];
                $A__A_A_A_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_A_A_AA['num']);
                $A__A_A_AA__=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5[]='in';
                $OcxzAvPI5[]=$A__A_A_AAAA;
                $OcxzAvPI6=array();
                $OcxzAvPI6[]='in';
                $OcxzAvPI6[]=$A__A_AA____;
                $OcxzAI7=array();
                $OcxzAI7["o.uniacid"]=UNIACID;
                $OcxzAI7["o.user_id"]=$OcxzAvPI5;
                $OcxzAI7['o.status']=$OcxzAvPI6;
                $OcxzAI7['o.refund_status']=-1;
                $OcxzAI7['og.goods_id']=$A__A_A_A_AA['goods_id'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI7;
                $A__A_AA_A__=$OcxtII5;
                $OcxI5=$A__A_A_AA_A['is_becomedue']==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=User::getInfo($A__A_AAA___);
                    $A__A_AA_A_A=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='>';
                    $OcxzAI5[]=$A__A_AA_A_A['fenxiao_becomedue_time'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A__A_AA_A__['o.createtime']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A_AA_A__)->sum("og.total");
                $A__A_AA_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A__A_AA_AAA);
                $A__A_AA_AAA=$OcxtII5;
                $OcxI5=$A__A_A__AAA==1;
                if ($OcxI5) {
                    $OcxI5=$A__A_AA_AAA>=$A__A_A_AA__;
                    if(!($OcxI5))goto L197164;
                    $OcxoB13=$A__A_AA__A_;
                    $OcxoB14=$A__A_AA__A_+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB14;
                    $A__A_AA__A_=$OcxtII5;
                    goto L197210;
                }
                $OcxI5=$A__A_AA_AAA<$A__A_A_AA__;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A__A_AA___A=$OcxtII5;
                    goto L197210;
                }
                L197164:
                $Ocx1i=$Ocx1i+1;
                goto L194675;
            }
            L197210:
            $OcxI5=$A__A_A__AAA==1;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__A_AA__A_==0;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L199316;
            unset($OcxtII5);
            $OcxtII5=false;
            $A__A_AA___A=$OcxtII5;
        }
        L199316:
        return $A__A_AA___A;
}public static function becomeDistributor($A__AA__A_AA)
{
        $__xend_args=array($A__AA__A_AA)+func_get_args();
        $A__AA__A_AA=$__xend_args[0];
        $OcxBuEt103=array();
        $OcxBuEt103[]=7;
        $OcxBuEt103[]=2;
        $OcxBuEt103[]=12;
        $OcxBuEt103[]=3;
        $OcxBuEt103[]=13;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A__A_AAA_AA=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5[]=3;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A__A_AAAA__=$OcxtII5;
        $OcxI5=$A__A_AAA_AA['become_order_type']==1;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]=1;
            $OcxzAI5[]=2;
            $OcxzAI5[]=3;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__A_AAAA__=$OcxtII5;
        }
        $OcxOiRy1222=2209;
        $OcxI5=$A__A_AAA_AA['become_agent']==1;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[2]*$OcxBuEt103[3];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==2;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[1]*$OcxBuEt103[2];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==3;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[4]*$OcxBuEt103[4];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==4;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[0]*$OcxBuEt103[0];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==5;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[3]*$OcxBuEt103[3];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==6;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[4]*$OcxBuEt103[2];
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==7;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[0]*$OcxBuEt103[0];
            $OcxOiRy1222=460+$OcxOiRy1222;
            goto L201459;
        }
        $OcxI5=$A__A_AAA_AA['become_agent']==8;
        if ($OcxI5) {
            $OcxOiRy1222=$OcxBuEt103[1]*$OcxBuEt103[1];
            goto L201459;
        }
        $OcxOiRy1222=$OcxBuEt103[2]*$OcxBuEt103[3];
        $OcxOiRy1222=269+$OcxOiRy1222;
        L201459:
        $OcxI5=7*2;
        $OcxI6=$OcxI5+291;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            return true;
        }
        $OcxI5=1*5;
        $OcxI6=$OcxI5-1;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=floatval($A__A_AAA_AA['become_cz_balance']);
            $A__AA__A_A_=$OcxtII5;
            $OcxI5=$A__AA__A_A_<=0;
            if ($OcxI5) {
                return false;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A__AA__A_A_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=UNIACID;
            $OcxzAvPI6['user_id']=$A__AA__A_AA;
            $OcxzAvPI6['status']=1;
            $OcxzAvPI6['money']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_recharge_order")->where($OcxzAvPI6)->find();
            $A__AA__A__A=$OcxtII5;
            $OcxI5=!empty($A__AA__A__A);
            if(!($OcxI5))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=1*12;
        $OcxI6=$OcxI5+497;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['user_id']=$A__AA__A_AA;
            $OcxzAvPI5['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_yajin_record")->where($OcxzAvPI5)->find();
            $A__AA__A__A=$OcxtII5;
            $OcxI5=!empty($A__AA__A__A);
            if(!($OcxI5))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=12*4;
        $OcxI6=$OcxI5+1;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            return false;
        }
        $OcxI5=20*6;
        $OcxI6=$OcxI5+49;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=floatval($A__A_AAA_AA['become_purchase_money']);
            $A__AA_____A=$OcxtII5;
            $OcxI5=$A__AA_____A<0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AA_____A=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>=';
            $OcxzAvPvPI5[]=$A__AA_____A;
            $OcxzAvPvPI6=array();
            $OcxzAvPvPI6[]='in';
            $OcxzAvPvPI6[]=$A__A_AAAA__;
            $OcxzAvPI7=array();
            $OcxzAvPI7["uniacid"]=UNIACID;
            $OcxzAvPI7["user_id"]=$A__AA__A_AA;
            $OcxzAvPI7['price']=$OcxzAvPvPI5;
            $OcxzAvPI7["status"]=$OcxzAvPvPI6;
            $OcxzAvPI7['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI7)->count();
            $A__AA___A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A__AA___A__);
            $A__AA___A__=$OcxtII5;
            $OcxI5=$A__AA___A__>0;
            if(!($OcxI5))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=20*19;
        $OcxI6=$OcxI5-356;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=floatval($A__A_AAA_AA['become_purchase_money']);
            $A__AA_____A=$OcxtII5;
            $OcxI5=$A__AA_____A<0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=0;
                $A__AA_____A=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A__A_AAAA__;
            $OcxzAvPI6=array();
            $OcxzAvPI6["uniacid"]=UNIACID;
            $OcxzAvPI6["user_id"]=$A__AA__A_AA;
            $OcxzAvPI6["status"]=$OcxzAvPvPI5;
            $OcxzAvPI6['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI6)->sum("price");
            $A__AA____A_=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["user_id"]=$A__AA__A_AA;
            $OcxzAvPI5["status"]=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->sum("price");
            $A__AA____AA=$OcxtII5;
            $OcxI5=$A__AA____A_+$A__AA____AA;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $A__AA____A_=$OcxtII6;
            $OcxnWI5=$A__AA____A_;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A__A_AAAA__;
            $OcxzAvPI6=array();
            $OcxzAvPI6["uniacid"]=UNIACID;
            $OcxzAvPI6["user_id"]=$A__AA__A_AA;
            $OcxzAvPI6["status"]=$OcxzAvPvPI5;
            $OcxzAvPI6['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI6)->count();
            $A__AA___A__=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["user_id"]=$A__AA__A_AA;
            $OcxzAvPI5["status"]=1;
            $OcxI5=$A__AA___A__+Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->count();
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $A__AA___A__=$OcxtII6;
            $OcxnWI5=$A__AA___A__;
            $OcxI5=$A__AA____A_>=$A__AA_____A;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A__AA___A__>0;
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=19*11;
        $OcxI6=$OcxI5-173;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            if (empty($A__A_AAA_AA['become_goods'])) {
                return false;
            }
            unset($OcxtII5);
            $OcxtII5=$A__A_AAA_AA['become_goods'];
            $A__A_AAAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=explode(",",$A__A_AAA_AA['become_goods']);
            $A__A_AAAA_A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='in';
            $OcxzAvPI5[]=$A__A_AAAA__;
            $OcxzAvPI6=array();
            $OcxzAvPI6[]='in';
            $OcxzAvPI6[]=$A__A_AAAA_A;
            $OcxzAI7=array();
            $OcxzAI7["o.uniacid"]=UNIACID;
            $OcxzAI7["o.user_id"]=$A__AA__A_AA;
            $OcxzAI7['o.status']=$OcxzAvPI5;
            $OcxzAI7['og.goods_id']=$OcxzAvPI6;
            $OcxzAI7['o.refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI7;
            $A__A_AAAAA_=$OcxtII5;
            $OcxI5=$A__A_AAA_AA['is_becomedue']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A__AA__A_AA);
                $A__A_AAAAAA=$OcxtII5;
                $OcxzAI5=array();
                $OcxzAI5[]='>';
                $OcxzAI5[]=$A__A_AAAAAA['fenxiao_becomedue_time'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A__A_AAAAA_['o.createtime']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($A__A_AAAAA_)->find();
            $A__AA______=$OcxtII5;
            $OcxI5=!empty($A__AA______);
            if(!($OcxI5))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=18*2;
        $OcxI6=$OcxI5-27;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=floatval($A__A_AAA_AA['become_team_achievement']);
            $A__AA___A_A=$OcxtII5;
            $OcxI5=$A__AA___A_A<=0;
            if ($OcxI5) {
                return false;
            }
            unset($OcxtII5);
            $OcxtII5=FenxiaoUser::getAllDown($A__AA__A_AA);
            $A__AA___AA_=$OcxtII5;
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A__AA___AAA=$OcxtII5;
            $OcxI5=!empty($A__AA___AA_['ids']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AA___AA_['ids'];
                $A__AA___AAA=$OcxtII5;
            }
            $OcxI5=$A__A_AAA_AA['selfbuy_achievement']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A__AA__A_AA;
                $A__AA___AAA[]=$OcxtII5;
            }
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='in';
            $OcxzAvPvPI5[]=$A__AA___AAA;
            $OcxzAvPvPI6=array();
            $OcxzAvPvPI6[]='in';
            $OcxzAvPvPI6[]=$A__A_AAAA__;
            $OcxzAvPI7=array();
            $OcxzAvPI7["uniacid"]=UNIACID;
            $OcxzAvPI7["user_id"]=$OcxzAvPvPI5;
            $OcxzAvPI7["status"]=$OcxzAvPvPI6;
            $OcxzAvPI7['refund_status']=-1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI7)->sum("price");
            $A__AA__A___=$OcxtII5;
            $OcxI5=$A__AA__A___>=$A__AA___A_A;
            if(!($OcxI5))goto L210593;
            return true;
            goto L210593;
        }
        $OcxI5=12*10;
        $OcxI6=$OcxI5+36;
        $OcxI7=$OcxOiRy1222==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['user_id']=$A__AA__A_AA;
            $OcxzAvPI5['member_card_id']=$A__A_AAA_AA['become_card'];
            $OcxzAvPI5['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_member_card_order")->where($OcxzAvPI5)->find();
            $A__AA__A__A=$OcxtII5;
            $OcxI5=!empty($A__AA__A__A);
            if(!($OcxI5))goto L210593;
            $OcxI5=$A__AA__A__A['endtime']==-1;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A__AA__A__A['endtime']>time();
                $OcxI7=(bool)$OcxI6;
            }
            if(!($OcxI7))goto L210593;
            return true;
        }
        L210593:
        return false;
}
}
