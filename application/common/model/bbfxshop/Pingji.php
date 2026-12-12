<?php
// decompiled from Pingji.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class Pingji extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($JaftIFP);
        $JaftIFP=$_W['base'];
        $AA_______=$JaftIFP;
        if (empty($AA_______)) {
            unset($JaftIFP);
            $JaftIFP=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA_______=$JaftIFP;
        }
        if (!in_array('pingji',(array)$AA_______['pay_plugin'])) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        return ($AA_______['pingji'] ?? null);
}public static function getUserLevle1($AA___A___)
{
        $__xend_args=array($AA___A___)+func_get_args();
        $AA___A___=$__xend_args[0];
        $JafBuEt28=array();
        $JafBuEt28[]=10;
        $JafBuEt28[]=18;
        $JafBuEt28[]=11;
        $JafBuEt28[]=10;
        $JafBuEt28[]=4;
        $JafFP=$AA___A___==0;
        if ($JafFP) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        unset($JaftIFP);
        $JaftIFP=User::getInfo($AA___A___);
        $AA______A=$JaftIFP;
        $JafU=empty($AA______A);
        if ($JafU) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        unset($JaftIFP);
        $JaftIFP=\app\common\model\bbfxshop\Pyramid::getSet();
        $AA_____A_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=Fenxiao::getSet();
        $AA_____AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=false;
        $AA____A__=$JaftIFP;
        $JafOiRy12=5850;
        $JafFP=$AA_____A_['status']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_____A_['pingji_calculate']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy12=$JafBuEt28[3]*$JafBuEt28[4];
            goto L2981;
        }
        $JafFP=$AA_____AA['transfer_mode']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_____AA['transfer_mode_pinji']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy12=$JafBuEt28[3]*$JafBuEt28[3];
            goto L2981;
        }
        $JafFP=$AA_____AA['yies_mode']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_____AA['yies_mode_pingji']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy12=$JafBuEt28[0]*$JafBuEt28[3];
            $JafOiRy12=4620+$JafOiRy12;
        }
        L2981:
        $JafFP=8*1;
        $JafFQ=$JafFP+32;
        $JafFR=$JafOiRy12==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=true;
            $AA____A__=$JaftIFP;
            goto L3553;
        }
        $JafFP=8*10;
        $JafFQ=$JafFP+20;
        $JafFR=$JafOiRy12==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=true;
            $AA____A__=$JaftIFP;
            goto L3553;
        }
        $JafFP=10*19;
        $JafFQ=$JafFP+4530;
        $JafFR=$JafOiRy12==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=true;
            $AA____A__=$JaftIFP;
        }
        L3553:
        if ($AA____A__) {
            $JafzAvPFP=array();
            $JafzAvPFP['uniacid']=UNIACID;
            $JafzAvPFP['sup_uid']=$AA___A___;
            $JafzAvPFP['first_sup_uid']=0;
            $JafzAvPFP['is_distributor']=1;
            $JafzAvPFP['distributor_status']=1;
            unset($JaftIFP);
            $JaftIFP=Db::name("bbfx_user")->where($JafzAvPFP)->field("id,level,is_distributor,distributor_status,become_distributor_time,upgrade_distributor_time")->order("become_distributor_time asc")->select();
            $AA____A_A=$JaftIFP;
            $JafU=empty($AA____A_A);
            if ($JafU) {
                $JafzAFP=array();
                unset($JaftIFP);
                $JaftIFP=$JafzAFP;
                $AA____A_A=$JaftIFP;
            }
            $JafzAvPFP=array();
            $JafzAvPFP['uniacid']=UNIACID;
            $JafzAvPFP['first_sup_uid']=$AA___A___;
            $JafzAvPFP['is_distributor']=1;
            $JafzAvPFP['distributor_status']=1;
            unset($JaftIFP);
            $JaftIFP=Db::name("bbfx_user")->where($JafzAvPFP)->field("id,level,is_distributor,distributor_status,become_distributor_time,upgrade_distributor_time")->order("become_distributor_time asc")->select();
            $AA____AA_=$JaftIFP;
            $JafU=empty($AA____AA_);
            if ($JafU) {
                $JafzAFP=array();
                unset($JaftIFP);
                $JaftIFP=$JafzAFP;
                $AA____AA_=$JaftIFP;
            }
            unset($JaftIFP);
            $JaftIFP=array_merge($AA____A_A,$AA____AA_);
            $AA____A_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=array_column($AA____A_A,'become_distributor_time');
            $AA____AAA=$JaftIFP;
            array_multisort($AA____AAA,SORT_ASC,$AA____A_A);
        } else {
            $JafzAvPFP=array();
            $JafzAvPFP['uniacid']=UNIACID;
            $JafzAvPFP['sup_uid']=$AA___A___;
            $JafzAvPFP['is_distributor']=1;
            $JafzAvPFP['distributor_status']=1;
            unset($JaftIFP);
            $JaftIFP=Db::name("bbfx_user")->where($JafzAvPFP)->field("id,level,is_distributor,distributor_status,become_distributor_time,upgrade_distributor_time")->order("become_distributor_time asc")->select();
            $AA____A_A=$JaftIFP;
        }
        return $AA____A_A;
}public static function checkLimitNum($AA___AAAA,$AA__A____)
{
        $__xend_args=array($AA___AAAA,$AA__A____)+func_get_args();
        $AA___AAAA=$__xend_args[0];
        $AA__A____=$__xend_args[1];
        $JafBuEt29=array();
        $JafBuEt29[]=20;
        $JafBuEt29[]=7;
        $JafBuEt29[]=16;
        $JafBuEt29[]=9;
        $JafBuEt29[]=4;
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AA___A__A=$JaftIFP;
        $JafFP=$AA___A__A['zhitui_pingji']!=1;
        if ($JafFP) {
            return true;
        }
        $JafFP=$AA__A____==0;
        if ($JafFP) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=self::getUserLevle1($AA__A____);
        $AA___A_A_=$JaftIFP;
        if (empty($AA___A_A_)) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=intval($AA___A__A['limit_num']);
        $AA___A_AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=false;
        $AA___AA__=$JaftIFP;
        $JafOiRy36=8004;
        $JafFP=count($AA___A_A_)<$AA___A_AA;
        if ($JafFP) {
            $JafOiRy36=$JafBuEt29[2]*$JafBuEt29[4];
            goto L7614;
        }
        $JafOiRy36=$JafBuEt29[0]*$JafBuEt29[2];
        L7614:
        $JafFP=12*4;
        $JafFQ=$JafFP+272;
        $JafFR=$JafOiRy36==$JafFQ;
        if ($JafFR) {
            unset($JafEc1);
            $JafEc1=array();
            foreach($AA___A_A_ as $AA___AA_A=>$AA___AAA_){$JafEc1[$AA___AA_A]=$AA___AAA_;};
            $Jaf1i=0;
            L7867:
            $JafFP=$Jaf1i<count($JafEc1);
            if(!($JafFP))goto L8994;
            unset($JaftIFP);
            $JaftIFP=array_keys($JafEc1);
            $AA___AA_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AA___AA_A[$Jaf1i];
            $AA___AA_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$AA___AA_A];
            $AA___AAA_=$JaftIFP;
            $JafFP=$AA___AAA_['id']==$AA___AAAA;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AA___A_AA>$AA___AA_A;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                unset($JaftIFP);
                $JaftIFP=true;
                $AA___AA__=$JaftIFP;
                goto L8994;
            }
            $Jaf1i=$Jaf1i+1;
            goto L7867;
        }
        $JafFP=3*15;
        $JafFQ=$JafFP+19;
        $JafFR=$JafOiRy36==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=true;
            $AA___AA__=$JaftIFP;
        }
        L8994:
        return $AA___AA__;
}public static function setPingjiCommission($AA_A__A_A,$AA_A__AA_,$AA_A__AAA)
{
        $__xend_args=array($AA_A__A_A,$AA_A__AA_,$AA_A__AAA)+func_get_args();
        $AA_A__A_A=$__xend_args[0];
        $AA_A__AA_=$__xend_args[1];
        $AA_A__AAA=$__xend_args[2];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AA__A___A=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=Fenxiao::getSet();
        $AA__A__A_=$JaftIFP;
        $JafFP=$AA__A___A['status']!=1;
        if ($JafFP) {
            return false;
        }
        $JafzAFP=array();
        $JafzAFP[]=1;
        $JafzAFP[]=4;
        $JafzAFP[]=5;
        $JafzAFP[]=17;
        unset($JaftIFP);
        $JaftIFP=$JafzAFP;
        $AA__A__AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=\app\common\model\bbfxshop\Pyramid::getSet();
        $AA__A_A__=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=FenxiaoLevel::getLevels(1);
        $AA__A_A_A=$JaftIFP;
        $JafzAvPvPFP=array();
        $JafzAvPvPFP[]='in';
        $JafzAvPvPFP[]=$AA__A__AA;
        $JafzAvPFQ=array();
        $JafzAvPFQ['uniacid']=UNIACID;
        $JafzAvPFQ["order_id"]=$AA_A__A_A['order_id'];
        $JafzAvPFQ["og_id"]=$AA_A__A_A['id'];
        $JafzAvPFQ['money_type']=3;
        $JafzAvPFQ['type']=$JafzAvPvPFP;
        $JafzAvPFR=array();
        $JafzAvPFR[]='id';
        $JafzAvPFR[]='level';
        $JafzAvPFR[]='user_id';
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFQ)->field($JafzAvPFR)->group("user_id")->order("type asc")->select();
        $AA__A_AA_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=User::getInfo($AA_A__A_A['user_id']);
        $AA__A_AAA=$JaftIFP;
        self::xiadanPingji($AA__A_AAA,$AA_A__A_A,$AA__A_A_A,$AA_A__AA_);
        $JafFP=!empty($AA__A_AA_);
        if ($JafFP) {
            $JafzAFP=array();
            unset($JaftIFP);
            $JaftIFP=$JafzAFP;
            $AA__AA___=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=intval($AA__A___A['pingji_reward_num']);
            $AA__AA__A=$JaftIFP;
            $JafFP=$AA__AA__A>0;
            if ($JafFP) {
                $JafzAFP=array();
                unset($JaftIFP);
                $JaftIFP=$JafzAFP;
                $AA__AA_A_=$JaftIFP;
                unset($JafEc1);
                $JafEc1=array();
                foreach($AA__A_AA_ as $AA__AA_AA=>$AA__AAA__){$JafEc1[$AA__AA_AA]=$AA__AAA__;};
                $Jaf1i=0;
                L11647:
                if ($Jaf1i<count($JafEc1)) {
                    unset($JaftIFP);
                    $JaftIFP=array_keys($JafEc1);
                    $AA__AA_AA=$JaftIFP;
                    unset($JaftIFP);
                    $JaftIFP=$AA__AA_AA[$Jaf1i];
                    $AA__AA_AA=$JaftIFP;
                    unset($JaftIFP);
                    $JaftIFP=$JafEc1[$AA__AA_AA];
                    $AA__AAA__=$JaftIFP;
                    $JafzAvPFP=array();
                    $JafzAvPFP['id']=$AA__AAA__['user_id'];
                    unset($JaftIFP);
                    $JaftIFP=Db::name("bbfx_user")->where($JafzAvPFP)->value("sup_path");
                    $AA__AAA_A=$JaftIFP;
                    unset($JaftIFP);
                    $JaftIFP=count(explode("-",$AA__AAA_A));
                    $AA__AAA__['sup_path_num']=$JaftIFP;
                    unset($JaftIFP);
                    $JaftIFP=$AA__AAA__;
                    $AA__AA_A_[]=$JaftIFP;
                    $Jaf1i=$Jaf1i+1;
                    goto L11647;
                }
                unset($JaftIFP);
                $JaftIFP=array_column($AA__AA_A_,'sup_path_num');
                $AA__AAAA_=$JaftIFP;
                array_multisort($AA__AAAA_,SORT_DESC,$AA__AA_A_);
                goto L12672;
            }
            unset($JaftIFP);
            $JaftIFP=$AA__A_AA_;
            $AA__AA_A_=$JaftIFP;
            L12672:
            unset($JafEc1);
            $JafEc1=array();
            foreach($AA__AA_A_ as $AA__AA_AA=>$AA__AAA__){$JafEc1[$AA__AA_AA]=$AA__AAA__;};
            $Jaf1i=0;
            L12814:
            $JafFP=$Jaf1i<count($JafEc1);
            if(!($JafFP))goto L18095;
            unset($JaftIFP);
            $JaftIFP=array_keys($JafEc1);
            $AA__AA_AA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AA__AA_AA[$Jaf1i];
            $AA__AA_AA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$AA__AA_AA];
            $AA__AAA__=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=0;
            $AA__AAAAA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=User::getInfo($AA__AAA__['user_id']);
            $AA_A_____=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AA_A__AA_[$AA__AAA__['level']];
            $AA_A____A=$JaftIFP;
            $JafFP=$AA__A_A__['status']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AA__A_A__['pingji_calculate']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                if ($AA_A_____['first_sup_uid']>0) {
                    unset($JaftIFP);
                    $JaftIFP=$AA_A_____['first_sup_uid'];
                    $AA__AAAAA=$JaftIFP;
                    goto L16303;
                }
                unset($JaftIFP);
                $JaftIFP=$AA_A_____['sup_uid'];
                $AA__AAAAA=$JaftIFP;
                goto L16303;
            }
            $JafFP=$AA__A__A_['transfer_mode']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AA__A__A_['transfer_mode_pinji']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                if ($AA_A_____['first_sup_uid']>0) {
                    unset($JaftIFP);
                    $JaftIFP=$AA_A_____['first_sup_uid'];
                    $AA__AAAAA=$JaftIFP;
                    goto L16303;
                }
                unset($JaftIFP);
                $JaftIFP=$AA_A_____['sup_uid'];
                $AA__AAAAA=$JaftIFP;
                goto L16303;
            }
            $JafFP=$AA__A__A_['yies_mode']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AA__A__A_['yies_mode_pingji']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                $JafFP=$AA_A_____['first_sup_uid']>0;
                if ($JafFP) {
                    unset($JaftIFP);
                    $JaftIFP=$AA_A_____['first_sup_uid'];
                    $AA__AAAAA=$JaftIFP;
                    goto L16303;
                }
                $JafFP=$AA_A_____['transfer_sup_uid']>0;
                if ($JafFP) {
                    unset($JaftIFP);
                    $JaftIFP=$AA_A_____['transfer_sup_uid'];
                    $AA__AAAAA=$JaftIFP;
                    goto L16303;
                }
                unset($JaftIFP);
                $JaftIFP=$AA_A_____['sup_uid'];
                $AA__AAAAA=$JaftIFP;
                goto L16303;
            }
            unset($JaftIFP);
            $JaftIFP=$AA_A_____['sup_uid'];
            $AA__AAAAA=$JaftIFP;
            L16303:
            unset($JaftIFP);
            $JaftIFP=self::checkLimitNum($AA_A_____['id'],$AA__AAAAA);
            $AA_A___A_=$JaftIFP;
            $JafFP=$AA__AAAAA>0;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AA_A____A['is_pingji']==1;
                $JafFR=(bool)$JafFQ;
            }
            $JafFS=(bool)$JafFR;
            if ($JafFS) {
                $JafFS=(bool)$AA_A___A_;
            }
            if ($JafFS) {
                unset($JaftIFP);
                $JaftIFP=User::getInfo($AA__AAAAA);
                $AA_A___AA=$JaftIFP;
                $JafFP=!empty($AA_A___AA);
                if(!($JafFP))goto L18037;
                $JafzAvPvPFP=array();
                $JafzAvPvPFP[]='in';
                $JafzAvPvPFP[]=$AA__A__AA;
                $JafzAvPFQ=array();
                $JafzAvPFQ['uniacid']=UNIACID;
                $JafzAvPFQ['money_type']=3;
                $JafzAvPFQ["order_id"]=$AA_A__A_A['order_id'];
                $JafzAvPFQ["og_id"]=$AA_A__A_A['id'];
                $JafzAvPFQ['type']=$JafzAvPvPFP;
                $JafzAvPFQ['user_id']=$AA__AAA__['user_id'];
                unset($JaftIFP);
                $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFQ)->sum("money");
                $AA_A__A__=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=floatval($AA_A__A__);
                $AA_A__A__=$JaftIFP;
                self::setPingjiCommissionLayer($AA_A___AA,$AA_A__A__,$AA_A__A_A,$AA_A____A,0,$AA__A_A_A);
            }
            L18037:
            $Jaf1i=$Jaf1i+1;
            goto L12814;
        }
        L18095:
        return true;
}public static function xiadanPingji($AA_AA___A,$AA_AA__A_,$AA_AA__AA,$AA_AA_A__)
{
        $__xend_args=array($AA_AA___A,$AA_AA__A_,$AA_AA__AA,$AA_AA_A__)+func_get_args();
        $AA_AA___A=$__xend_args[0];
        $AA_AA__A_=$__xend_args[1];
        $AA_AA__AA=$__xend_args[2];
        $AA_AA_A__=$__xend_args[3];
        $JafBuEt31=array();
        $JafBuEt31[]=5;
        $JafBuEt31[]=14;
        $JafBuEt31[]=4;
        $JafBuEt31[]=20;
        $JafBuEt31[]=20;
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AA_A_A___=$JaftIFP;
        $JafFP=$AA_A_A___['status']!=1;
        $JafFR=(bool)$JafFP;
        if (!$JafFR) {
            $JafFQ=$AA_A_A___['pingji_type']!=1;
            $JafFR=(bool)$JafFQ;
        }
        $JafFT=(bool)$JafFR;
        if (!$JafFT) {
            $JafFS=$AA_AA___A['is_distributor']!=1;
            $JafFT=(bool)$JafFS;
        }
        $JafFV=(bool)$JafFT;
        if (!$JafFV) {
            $JafFU=$AA_AA___A['distributor_status']!=1;
            $JafFV=(bool)$JafFU;
        }
        if ($JafFV) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=0;
        $AA_A_A__A=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=$AA_AA___A;
        $AA_A_A_A_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=\app\common\model\bbfxshop\Pyramid::getSet();
        $AA_A_A_AA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=Fenxiao::getSet();
        $AA_A_AA__=$JaftIFP;
        $JafOiRy116=8001;
        $JafFP=$AA_A_A_AA['status']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_A_A_AA['pingji_calculate']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy116=$JafBuEt31[3]*$JafBuEt31[3];
            goto L20539;
        }
        $JafFP=$AA_A_AA__['transfer_mode']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_A_AA__['transfer_mode_pinji']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy116=$JafBuEt31[4]*$JafBuEt31[3];
            $JafOiRy116=4113+$JafOiRy116;
            goto L20539;
        }
        $JafFP=$AA_A_AA__['yies_mode']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AA_A_AA__['yies_mode_pingji']==1;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafOiRy116=$JafBuEt31[4]*$JafBuEt31[1];
            goto L20539;
        }
        $JafOiRy116=$JafBuEt31[1]*$JafBuEt31[2];
        L20539:
        $JafFP=4*3;
        $JafFQ=$JafFP+268;
        $JafFR=$JafOiRy116==$JafFQ;
        if ($JafFR) {
            $JafFP=$AA_A_A_A_['first_sup_uid']>0;
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=$AA_A_A_A_['first_sup_uid'];
                $AA_A_AA_A=$JaftIFP;
                goto L22255;
            }
            $JafFP=$AA_A_A_A_['transfer_sup_uid']>0;
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=$AA_A_A_A_['transfer_sup_uid'];
                $AA_A_AA_A=$JaftIFP;
                goto L22255;
            }
            unset($JaftIFP);
            $JaftIFP=$AA_A_A_A_['sup_uid'];
            $AA_A_AA_A=$JaftIFP;
            goto L22255;
        }
        $JafFP=1*12;
        $JafFQ=$JafFP+388;
        $JafFR=$JafOiRy116==$JafFQ;
        if ($JafFR) {
            if ($AA_A_A_A_['first_sup_uid']>0) {
                unset($JaftIFP);
                $JaftIFP=$AA_A_A_A_['first_sup_uid'];
                $AA_A_AA_A=$JaftIFP;
                goto L22255;
            }
            unset($JaftIFP);
            $JaftIFP=$AA_A_A_A_['sup_uid'];
            $AA_A_AA_A=$JaftIFP;
            goto L22255;
        }
        $JafFP=1*3;
        $JafFQ=$JafFP+4510;
        $JafFR=$JafOiRy116==$JafFQ;
        if ($JafFR) {
            if ($AA_A_A_A_['first_sup_uid']>0) {
                unset($JaftIFP);
                $JaftIFP=$AA_A_A_A_['first_sup_uid'];
                $AA_A_AA_A=$JaftIFP;
                goto L22255;
            }
            unset($JaftIFP);
            $JaftIFP=$AA_A_A_A_['sup_uid'];
            $AA_A_AA_A=$JaftIFP;
            goto L22255;
        }
        $JafFP=3*11;
        $JafFQ=$JafFP+23;
        $JafFR=$JafOiRy116==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=$AA_A_A_A_['sup_uid'];
            $AA_A_AA_A=$JaftIFP;
        }
        L22255:
        unset($JaftIFP);
        $JaftIFP=User::getInfo($AA_A_AA_A);
        $AA_A_AAA_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=self::checkLimitNum($AA_A_A_A_['id'],$AA_A_AA_A);
        $AA_A_AAAA=$JaftIFP;
        $JafFP=!empty($AA_A_AAA_);
        $JafFQ=(bool)$JafFP;
        if ($JafFQ) {
            $JafFQ=(bool)$AA_A_AAAA;
        }
        if ($JafFQ) {
            unset($JaftIFP);
            $JaftIFP=$AA_AA_A__[$AA_AA___A['level']];
            $AA_AA____=$JaftIFP;
            self::setPingjiCommissionLayer($AA_A_AAA_,$AA_A_A__A,$AA_AA__A_,$AA_AA____,0,$AA_AA__AA);
        }
        return true;
}public static function setPingjiCommissionLayer($AAA___A__,$AAA___A_A,$AAA___AA_,$AAA___AAA,$AAA__A___=0,$AAA__A__A=[],$AAA__A_A_=[],$AAA__A_AA=[],$AAA__AA__=[])
{
        $__xend_args=array($AAA___A__,$AAA___A_A,$AAA___AA_,$AAA___AAA,$AAA__A___,$AAA__A__A,$AAA__A_A_,$AAA__A_AA,$AAA__AA__)+func_get_args();
        $AAA___A__=$__xend_args[0];
        $AAA___A_A=$__xend_args[1];
        $AAA___AA_=$__xend_args[2];
        $AAA___AAA=$__xend_args[3];
        $AAA__A___=$__xend_args[4];
        $AAA__A__A=$__xend_args[5];
        $AAA__A_A_=$__xend_args[6];
        $AAA__A_AA=$__xend_args[7];
        $AAA__AA__=$__xend_args[8];
        $JafU=empty($AAA___A__);
        if ($JafU) {
            return false;
        }
        $JafU=in_array($AAA___A__['id'],$AAA__AA__);
        if ($JafU) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=$AAA___A__['id'];
        $AAA__AA__[]=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AA_AA_A_A=$JaftIFP;
        $JafFP=$AA_AA_A_A['status']!=1;
        if ($JafFP) {
            return false;
        }
        unset($JaftIFP);
        $JaftIFP=intval($AA_AA_A_A['pingji_reward_num']);
        $AA_AA_AA_=$JaftIFP;
        $JafFP=$AA_AA_AA_>0;
        if ($JafFP) {
            $JafzAvPvPvPFP=array();
            $JafzAvPvPvPFP[]=6;
            $JafzAvPvPFQ=array();
            $JafzAvPvPFQ[]='in';
            $JafzAvPvPFQ[]=$JafzAvPvPvPFP;
            $JafzAvPFR=array();
            $JafzAvPFR['uniacid']=UNIACID;
            $JafzAvPFR['money_type']=3;
            $JafzAvPFR["order_id"]=$AAA___AA_['order_id'];
            $JafzAvPFR["og_id"]=$AAA___AA_['id'];
            $JafzAvPFR['type']=$JafzAvPvPFQ;
            unset($JaftIFP);
            $JaftIFP=Db::name("bbfx_fenxiao_order")->where($JafzAvPFR)->count();
            $AA_AA_AAA=$JaftIFP;
            $JafFP=$AA_AA_AAA>=$AA_AA_AA_;
            if(!($JafFP))goto L25536;
            return true;
        }
        L25536:
        $JafU=empty($AAA__A_AA);
        if ($JafU) {
            unset($JaftIFP);
            $JaftIFP=Fenxiao::getSet();
            $AAA__A_AA=$JaftIFP;
        }
        $JafU=empty($AAA__A_A_);
        if ($JafU) {
            unset($JaftIFP);
            $JaftIFP=\app\common\model\bbfxshop\Pyramid::getSet();
            $AAA__A_A_=$JaftIFP;
        }
        $JafFP=!empty($AAA__A__A);
        if ($JafFP) {
            unset($JaftIFP);
            $JaftIFP=FenxiaoLevel::getLevels(1);
            $AAA__A__A=$JaftIFP;
        }
        unset($JaftIFP);
        $JaftIFP=max(1,intval($AA_AA_A_A['pingji_layer']));
        $AA_AAA___=$JaftIFP;
        $JafFP=$AA_AA_A_A['pingji_calculate']==1;
        if ($JafFP) {
            unset($JaftIFP);
            $JaftIFP=$AAA___AA_['price'];
            $AA_AAA__A=$JaftIFP;
        } else {
            unset($JaftIFP);
            $JaftIFP=$AAA___A_A;
            $AA_AAA__A=$JaftIFP;
        }
        unset($JaftIFP);
        $JaftIFP=$AAA__A__A[$AAA___A__['level']]['sort'];
        $AA_AAA_A_=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=$AAA__A__A[$AAA___AAA['id']]['sort'];
        $AA_AAA_AA=$JaftIFP;
        $JafFP=$AA_AAA_A_>$AA_AAA_AA;
        if ($JafFP) {
            return false;
        }
        $JafFP=$AAA___A__['is_distributor']==1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AAA___A__['distributor_status']==1;
            $JafFR=(bool)$JafFQ;
        }
        $JafFT=(bool)$JafFR;
        if ($JafFT) {
            $JafFS=$AA_AAA_A_===$AA_AAA_AA;
            $JafFT=(bool)$JafFS;
        }
        if ($JafFT) {
            unset($JaftIFP);
            $JaftIFP=floatval($AAA___AAA['pj_reward']);
            $AA_AAAA__=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=intval($AAA___AAA['pingji_calculate']);
            $AA_AAAA_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AAA___AAA['pingji_layer_reward'];
            $AA_AAAAA_=$JaftIFP;
            $JafFP=$AA_AAAA_A==1;
            if ($JafFP) {
                $JafFP=$AA_AAAA__/100;
                $JafFQ=$AA_AAA__A*$JafFP;
                unset($JaftIFR);
                $JaftIFR=$JafFQ;
                unset($JaftIFP);
                $JaftIFP=$JaftIFR;
                $AA_AAAAAA=$JaftIFP;
                goto L29059;
            }
            unset($JaftIFP);
            $JaftIFP=$AA_AAAA__;
            $AA_AAAAAA=$JaftIFP;
            L29059:
            $JafFP=$AA_AAA___>1;
            if ($JafFP) {
                $JafvPvPFP='layer_pingji_calculate' . $AAA__A___;
                unset($JaftIFQ);
                $JaftIFQ=intval($AA_AAAAA_[$JafvPvPFP]);
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $AA_AAAA_A=$JaftIFP;
                $JafFP=$AA_AAAA_A==1;
                if ($JafFP) {
                    $JafvPvPFP='layer' . $AAA__A___;
                    $JafFQ=floatval($AA_AAAAA_[$JafvPvPFP])/100;
                    $JafFR=$AA_AAA__A*$JafFQ;
                    unset($JaftIFS);
                    $JaftIFS=$JafFR;
                    unset($JaftIFP);
                    $JaftIFP=$JaftIFS;
                    $AA_AAAAAA=$JaftIFP;
                    goto L30257;
                }
                $JafFP=$AA_AAAA_A==2;
                if ($JafFP) {
                    $JafvPvPFP='layer' . $AAA__A___;
                    unset($JaftIFQ);
                    $JaftIFQ=round($AA_AAAAA_[$JafvPvPFP],2);
                    unset($JaftIFP);
                    $JaftIFP=$JaftIFQ;
                    $AA_AAAAAA=$JaftIFP;
                    goto L30257;
                }
                $JafvPvPFP='layer' . $AAA__A___;
                $JafFQ=floatval($AAA___AAA['pj_reward_layer'][$JafvPvPFP])/100;
                $JafFR=$AA_AAA__A*$JafFQ;
                unset($JaftIFS);
                $JaftIFS=$JafFR;
                unset($JaftIFP);
                $JaftIFP=$JaftIFS;
                $AA_AAAAAA=$JaftIFP;
            }
            L30257:
            $JafFP=$AA_AAAAAA>0;
            if ($JafFP) {
                $JafvPFP=$AAA__A___+1;
                $JafzAFP=array();
                $JafzAFP["uniacid"]=UNIACID;
                $JafzAFP["user_id"]=$AAA___A__['id'];
                $JafzAFP["order_id"]=$AAA___AA_['order_id'];
                $JafzAFP["og_id"]=$AAA___AA_['id'];
                $JafzAFP["goods_id"]=$AAA___AA_['goods_id'];
                $JafzAFP["xd_uid"]=$AAA___AA_['user_id'];
                $JafzAFP["money"]=$AA_AAAAAA;
                $JafzAFP["type"]=6;
                $JafzAFP["level"]=$AAA___A__['level'];
                $JafzAFP["layer"]=$JafvPFP;
                $JafzAFP["is_daozhang"]=0;
                $JafzAFP["createtime"]=time();
                unset($JaftIFQ);
                $JaftIFQ=$JafzAFP;
                unset($JaftIFP);
                $JaftIFP=$JaftIFQ;
                $AAA______=$JaftIFP;
                $JafzAvPFP=array();
                $JafzAvPFP['order_id']=$AAA______['order_id'];
                $JafzAvPFP['og_id']=$AAA______['og_id'];
                $JafzAvPFP['type']=$AAA______['type'];
                $JafzAvPFP['level']=$AAA______['level'];
                $JafzAvPFP['layer']=$AAA______['layer'];
                unset($JaftIFP);
                $JaftIFP=Fenxiao::is_existenceCommission1($JafzAvPFP);
                $AAA_____A=$JaftIFP;
                $JafU=empty($AAA_____A);
                if(!($JafU))goto L31545;
                Db::name("bbfx_fenxiao_order")->insert($AAA______);
            }
            L31545:
            $JafoB4=$AAA__A___;
            $JafoB5=$AAA__A___+1;
            unset($JaftIFP);
            $JaftIFP=$JafoB5;
            $AAA__A___=$JaftIFP;
        }
        $JafFP=$AA_AA_A_A['zhitui_pingji']==1;
        if ($JafFP) {
            return false;
        }
        $JafFP=$AA_AAA___>=1;
        $JafFR=(bool)$JafFP;
        if ($JafFR) {
            $JafFQ=$AAA__A___<$AA_AAA___;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            $JafFP=$AAA__A_A_['status']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AAA__A_A_['pingji_calculate']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                if ($AAA___A__['first_sup_uid']>0) {
                    unset($JaftIFP);
                    $JaftIFP=$AAA___A__['first_sup_uid'];
                    $AAA____A_=$JaftIFP;
                    goto L34520;
                }
                unset($JaftIFP);
                $JaftIFP=$AAA___A__['sup_uid'];
                $AAA____A_=$JaftIFP;
                goto L34520;
            }
            $JafFP=$AAA__A_AA['transfer_mode']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AAA__A_AA['transfer_mode_pinji']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                if ($AAA___A__['first_sup_uid']>0) {
                    unset($JaftIFP);
                    $JaftIFP=$AAA___A__['first_sup_uid'];
                    $AAA____A_=$JaftIFP;
                    goto L34520;
                }
                unset($JaftIFP);
                $JaftIFP=$AAA___A__['sup_uid'];
                $AAA____A_=$JaftIFP;
                goto L34520;
            }
            $JafFP=$AAA__A_AA['yies_mode']==1;
            $JafFR=(bool)$JafFP;
            if ($JafFR) {
                $JafFQ=$AAA__A_AA['yies_mode_pingji']==1;
                $JafFR=(bool)$JafFQ;
            }
            if ($JafFR) {
                $JafFP=$AAA___A__['first_sup_uid']>0;
                if ($JafFP) {
                    unset($JaftIFP);
                    $JaftIFP=$AAA___A__['first_sup_uid'];
                    $AAA____A_=$JaftIFP;
                    goto L34520;
                }
                $JafFP=$AAA___A__['transfer_sup_uid']>0;
                if ($JafFP) {
                    unset($JaftIFP);
                    $JaftIFP=$AAA___A__['transfer_sup_uid'];
                    $AAA____A_=$JaftIFP;
                    goto L34520;
                }
                unset($JaftIFP);
                $JaftIFP=$AAA___A__['sup_uid'];
                $AAA____A_=$JaftIFP;
                goto L34520;
            }
            unset($JaftIFP);
            $JaftIFP=$AAA___A__['sup_uid'];
            $AAA____A_=$JaftIFP;
            L34520:
            unset($JaftIFP);
            $JaftIFP=User::getInfo($AAA____A_);
            $AAA____AA=$JaftIFP;
            $JafFP=!empty($AAA____AA);
            if(!($JafFP))goto L34891;
            self::setPingjiCommissionLayer($AAA____AA,$AAA___A_A,$AAA___AA_,$AAA___AAA,$AAA__A___,$AAA__A__A,$AAA__A_A_,$AAA__A_AA,$AAA__AA__);
        }
        L34891:
        return;
}
}
