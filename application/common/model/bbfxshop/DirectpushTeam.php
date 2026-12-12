<?php
// decompiled from DirectpushTeam.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;
class DirectpushTeam extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A_A_AA__A__=$OcxtII5;
        if (empty($A_A_AA__A__)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A_AA__A__=$OcxtII5;
        }
        if (!in_array('directpush_team',(array)$A_A_AA__A__['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        unset($OcxtII5);
        $OcxtII5=$A_A_AA__A__['fenxiao']['selfbuy_achievement'];
        $A_A_AA__A__['directpush_team']['selfbuy_achievement']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_A_AA__A__['fenxiao']['is_strikeout'];
        $A_A_AA__A__['directpush_team']['is_strikeout']=$OcxtII5;
        return ($A_A_AA__A__['directpush_team'] ?? null);
}public static function setDirectpushTeamRewardCommissionV1($A_A_AAA__AA)
{
        $__xend_args=array($A_A_AAA__AA)+func_get_args();
        $A_A_AAA__AA=$__xend_args[0];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_A_AA__A_A=$OcxtII5;
        $OcxI5=$A_A_AA__A_A['status']!=1;
        if ($OcxI5) {
            return __json(0,'未开启');
        }
        unset($OcxtII5);
        $OcxtII5=$A_A_AA__A_A['rule'];
        $A_A_AA__AA_=$OcxtII5;
        $OcxU=empty($A_A_AA__AA_);
        if ($OcxU) {
            return __json(0,'未配置规则');
        }
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_A_AAA__AA);
        $A_A_AA__AAA=$OcxtII5;
        $OcxU=empty($A_A_AA__AAA);
        if ($OcxU) {
            return __json(0,'用户信息错误');
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        $OcxzAvPI5['status']=1;
        $OcxzAvPI5['is_distributor']=1;
        $OcxzAvPI5['distributor_status']=1;
        $OcxzAvPI5['sup_uid']=$A_A_AA__AAA['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->count();
        $A_A_AA_A___=$OcxtII5;
        $OcxI6=(bool)empty($A_A_AA_A___);
        $OcxI7=!$OcxI6;
        if ($OcxI7) {
            $OcxI5=$A_A_AA_A___<=0;
            $OcxI6=(bool)$OcxI5;
        }
        if ($OcxI6) {
            return __json(0,'没有推荐人');
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_A_AA__AA_ as $A_A_AA_A__A){$OcxEc1[]=$A_A_AA_A__A;};
        $Ocx1i=0;
        L3564:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            $Ocx1Key=array_keys($OcxEc1);
            $Ocx1Key=$Ocx1Key[$Ocx1i];
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$Ocx1Key];
            $A_A_AA_A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=round($A_A_AA_A__A['reward'],2);
            $A_A_AA_A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=intval($A_A_AA_A__A['achievement']);
            $A_A_AA_A_AA=$OcxtII5;
            $OcxI5=$A_A_AA_A_A_>0;
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A_AA_A_AA>0;
                $OcxI7=(bool)$OcxI6;
            }
            $OcxI9=(bool)$OcxI7;
            if ($OcxI9) {
                $OcxI8=$A_A_AA_A___>=$A_A_AA_A_AA;
                $OcxI9=(bool)$OcxI8;
            }
            if ($OcxI9) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI5['user_id']=$A_A_AA__AAA['id'];
                $OcxzAvPI5["extend"]=$A_A_AA_A_AA;
                $OcxzAvPI5['type']=29;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI5)->find();
                $A_A_AA_AA__=$OcxtII5;
                $OcxU=empty($A_A_AA_AA__);
                if(!($OcxU))goto L9943;
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A_A_AA__AAA['id'];
                $OcxzAI5["order_id"]=0;
                $OcxzAI5["og_id"]=0;
                $OcxzAI5["goods_id"]=0;
                $OcxzAI5["xd_uid"]=0;
                $OcxzAI5["money"]=$A_A_AA_A_A_;
                $OcxzAI5["type"]=29;
                $OcxzAI5["level"]=0;
                $OcxzAI5["status"]=1;
                $OcxzAI5["is_daozhang"]=1;
                $OcxzAI5["extend"]=$A_A_AA_A_AA;
                $OcxzAI5["dztime"]=time();
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_A_AA_AA_A=$OcxtII5;
                $OcxGiWq=isset($GLOBALS["Ox6070"]);
                if ($OcxGiWq) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[35]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[35]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[35]=$OcxtII5;
                    goto L7010;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[35]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[35]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[35]=$OcxtII5;
                L7010:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=35;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTexz";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____0";
                $GLOBALS["Ox9658"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A_A_AA_AA_A);
                $A_A_AA_AAA_=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_A_AA_AA_A;
                $A_A_AA_AAAA=$OcxtII5;
                if ($A_A_AA_AAA_) {
                    unset($OcxtII5);
                    $OcxtII5=$A_A_AA_AAA_;
                    $A_A_AA_AAAA['id']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Fenxiao::getTypeText($A_A_AA_AAAA['type']);
                    $A_A_AAA____=$OcxtII5;
                    if (empty($A_A_AAA____)) {
                        unset($OcxtII5);
                        $OcxtII5="佣金结算";
                        $A_A_AAA____=$OcxtII5;
                    }
                    unset($OcxtII5);
                    $OcxtII5=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_AA_AAAA['user_id'],$A_A_AA_AAAA['money'],$A_A_AA_AAAA['type'],$A_A_AAA____,$A_A_AA_AAAA);
                    $A_A_AAA___A=$OcxtII5;
                }
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[35];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[35];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[35];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxTrxz);
                if ($OcxU) {
                    throw $OcxTrxz;
                }
                $OcxU=isset($OcxTexz);
                if(!($OcxU))goto L9943;
                $OcxTexzx=1;
                throw $OcxTexz;
            }
            L9943:
            $Ocx1i=$Ocx1i+1;
            goto L3564;
        }
        return __json(1,'操作成功');
}public static function setDirectpushTeamRewardCommission()
{
        $__xend_args=array()+func_get_args();
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_A_AAA_A__=$OcxtII5;
        return false;
}public static function getMonthDirectpushTeamCommission($A_AA_A__AA_)
{
        $__xend_args=array($A_AA_A__AA_)+func_get_args();
        $A_AA_A__AA_=$__xend_args[0];
        $OcxBuEt118=array();
        $OcxBuEt118[]=17;
        $OcxBuEt118[]=17;
        $OcxBuEt118[]=6;
        $OcxBuEt118[]=7;
        $OcxBuEt118[]=4;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AA__A__AA=$OcxtII5;
        $OcxI5=$A_AA__A__AA['status']!=1;
        $OcxI6=(bool)$OcxI5;
        $OcxI7=!$OcxI6;
        if ($OcxI7) {
            $OcxI6=(bool)empty($A_AA_A__AA_);
        }
        if ($OcxI6) {
            return 0;
        }
        unset($OcxtII5);
        $OcxtII5=$A_AA__A__AA['rule'];
        $A_AA__A_A__=$OcxtII5;
        $OcxU=empty($A_AA__A_A__);
        if ($OcxU) {
            return 0;
        }
        unset($OcxtII5);
        $OcxtII5=strtotime(date("Y-m-01 00:00:00"));
        $A_AA__A_A_A=$OcxtII5;
        $OcxvPI5=date("Y-m-01 00:00:00",$A_AA__A_A_A) . " +1 month";
        unset($OcxtII6);
        $OcxtII6=strtotime($OcxvPI5);
        $A_AA__A_AA_=$OcxtII6;
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        $OcxzAvPI5['sup_uid']=$A_AA_A__AA_;
        $OcxzAvPI5['status']=1;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
        $A_AA__A_AAA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_AA__AA___=$OcxtII5;
        $OcxOiRy235=4919;
        $OcxI5=!empty($A_AA__A_AAA);
        if ($OcxI5) {
            $OcxOiRy235=$OcxBuEt118[2]*$OcxBuEt118[0];
            goto L33456;
        }
        $OcxOiRy235=$OcxBuEt118[1]*$OcxBuEt118[2];
        $OcxOiRy235=1130+$OcxOiRy235;
        L33456:
        $OcxI5=9*3;
        $OcxI6=$OcxI5+1205;
        $OcxI7=$OcxOiRy235==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$A_AA_A__AA_;
            $A_AA__AA___[]=$OcxtII5;
            goto L33960;
        }
        $OcxI5=18*7;
        $OcxI6=$OcxI5-24;
        $OcxI7=$OcxOiRy235==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=array_column($A_AA__A_AAA,'id');
            $A_AA__AA___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA_A__AA_;
            $A_AA__AA___[]=$OcxtII5;
        }
        L33960:
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='in';
        $OcxzAvPvPI5[]=$A_AA__AA___;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='>';
        $OcxzAvPvPI6[]=$A_AA__A_A_A;
        $OcxzAvPvPvPI7=array();
        $OcxzAvPvPvPI7[]=-1;
        $OcxzAvPvPvPI7[]=2;
        $OcxzAvPvPI8=array();
        $OcxzAvPvPI8[]='in';
        $OcxzAvPvPI8[]=$OcxzAvPvPvPI7;
        $OcxzAvPI9=array();
        $OcxzAvPI9['uniacid']=UNIACID;
        $OcxzAvPI9['is_pay']=1;
        $OcxzAvPI9['user_id']=$OcxzAvPvPI5;
        $OcxzAvPI9['createtime']=$OcxzAvPvPI6;
        $OcxzAvPI9['refund_status']=$OcxzAvPvPI8;
        $OcxzAvPvPIA=array();
        $OcxzAvPvPIA[]='<';
        $OcxzAvPvPIA[]=$A_AA__A_AA_;
        $OcxzAvPIB=array();
        $OcxzAvPIB['createtime']=$OcxzAvPvPIA;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI9)->where($OcxzAvPIB)->group("user_id")->field("id,user_id,sum(price) as money")->select();
        $A_AA__AA__A=$OcxtII5;
        $OcxU=empty($A_AA__AA__A);
        if ($OcxU) {
            return 0;
        }
        unset($OcxtII5);
        $OcxtII5=array_skey($A_AA__AA__A,"user_id");
        $A_AA__AA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A_AA__AA_A_=$OcxtII5;
        $OcxI5=$A_AA__A__AA['selfbuy_achievement']==1;
        if ($OcxI5) {
            $OcxI5=!empty($A_AA__AA__A[$A_AA_A__AA_]);
            if(!($OcxI5))goto L35923;
            $OcxI5=$A_AA__AA_A_+round($A_AA__AA__A[$A_AA_A__AA_]['money'],2);
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            $A_AA__AA_A_=$OcxtII6;
            $OcxnWI5=$A_AA__AA_A_;
        }
        L35923:
        $OcxI5=!empty($A_AA__A_AAA);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_AA__A_AAA as $A_AA__AA_AA=>&$A_AA__AAA__){$OcxEc1[$A_AA__AA_AA]=&$A_AA__AAA__;};
            if (is_array($A_AA__A_AAA)) {
                unset($OcxtII5);
                $OcxtII5=&$OcxEc1;
                $A_AA__A_AAA=&$OcxtII5;
            }
            $Ocx1i=0;
            L36535:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA_AA[$Ocx1i];
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=&$OcxEc1[$A_AA__AA_AA];
                $A_AA__AAA__=&$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_AA__AAA_A=$OcxtII5;
                $OcxI5=!empty($A_AA__AA__A[$A_AA__AAA__['id']]);
                if ($OcxI5) {
                    $OcxI5=$A_AA__AAA_A+round($A_AA__AA__A[$A_AA__AAA__['id']]['money'],2);
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_AA__AAA_A=$OcxtII5;
                    $OcxnWI5=$A_AA__AAA_A;
                }
                $OcxI5=$A_AA__AA_A_+$A_AA__AAA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_AA__AA_A_=$OcxtII5;
                $OcxnWI5=$A_AA__AA_A_;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_AA__AAAA_=$OcxtII5;
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($A_AA__A_A__ as $A_AA__AAAAA=>$A_AA_A_____){$OcxEc2[$A_AA__AAAAA]=$A_AA_A_____;};
                $Ocx2i=0;
                L37808:
                $OcxI5=$Ocx2i<count($OcxEc2);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=array_keys($OcxEc2);
                    $A_AA__AAAAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A_AA__AAAAA[$Ocx2i];
                    $A_AA__AAAAA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc2[$A_AA__AAAAA];
                    $A_AA_A_____=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=round($A_AA_A_____['achievement'],2);
                    $A_AA_A____A=$OcxtII5;
                    if ($A_AA__AAA_A>$A_AA_A____A) {
                        unset($OcxtII5);
                        $OcxtII5=round($A_AA_A_____['reward'],2);
                        $A_AA__AAAA_=$OcxtII5;
                    }
                    $Ocx2i=$Ocx2i+1;
                    goto L37808;
                }
                unset($OcxtII5);
                $OcxtII5=$A_AA__AAAA_;
                $A_AA__AAA__['reward']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AAA_A;
                $A_AA__AAA__['achievement']=$OcxtII5;
                $Ocx1i=$Ocx1i+1;
                goto L36535;
            }
            unset($A_AA__AAA__);
        }
        unset($OcxtII5);
        $OcxtII5=round($A_AA__AA_A_,2);
        $A_AA__AA_A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AA__AA_A_;
        $A_AA_A___A_['achievement_money']=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $A_AA_A___AA=$OcxtII5;
        $OcxI5=$A_AA__AA_A_>0;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AA_A__A__=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_AA__A_A__ as $A_AA__AA_AA=>$A_AA__AAA__){$OcxEc1[$A_AA__AA_AA]=$A_AA__AAA__;};
            $Ocx1i=0;
            L39755:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA_AA[$Ocx1i];
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A_AA__AA_AA];
                $A_AA__AAA__=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=round($A_AA__AAA__['achievement'],2);
                $A_AA_A____A=$OcxtII5;
                if ($A_AA__AA_A_>$A_AA_A____A) {
                    unset($OcxtII5);
                    $OcxtII5=round($A_AA__AAA__['reward'],2);
                    $A_AA_A__A__=$OcxtII5;
                }
                $Ocx1i=$Ocx1i+1;
                goto L39755;
            }
            $OcxI5=!empty($A_AA__A_AAA);
            if ($OcxI5) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($A_AA__A_AAA as $A_AA__AA_AA=>$A_AA__AAA__){$OcxEc1[$A_AA__AA_AA]=$A_AA__AAA__;};
                $Ocx1i=0;
                L40821:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L42155;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA_AA[$Ocx1i];
                $A_AA__AA_AA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A_AA__AA_AA];
                $A_AA__AAA__=$OcxtII5;
                $OcxI5=$A_AA_A__A__-$A_AA__AAA__['reward'];
                $OcxI6=$OcxI5/100;
                $OcxI7=$OcxI6*$A_AA__AAA__['achievement'];
                unset($OcxtII8);
                $OcxtII8=$OcxI7;
                unset($OcxtII5);
                $OcxtII5=$OcxtII8;
                $A_AA_A__A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=round($A_AA_A__A_A,2);
                $A_AA_A__A_A=$OcxtII5;
                $OcxI5=$A_AA_A__A_A>0;
                if ($OcxI5) {
                    $OcxI5=$A_AA_A___AA+$A_AA_A__A_A;
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $A_AA_A___AA=$OcxtII5;
                    $OcxnWI5=$A_AA_A___AA;
                }
                $Ocx1i=$Ocx1i+1;
                goto L40821;
            }
            $OcxI5=$A_AA_A__A__/100;
            $OcxI6=$OcxI5*$A_AA_A___A_['achievement_money'];
            unset($OcxtII7);
            $OcxtII7=$OcxI6;
            unset($OcxtII5);
            $OcxtII5=$OcxtII7;
            $A_AA_A___AA=$OcxtII5;
        }
        L42155:
        unset($OcxtII5);
        $OcxtII5=round($A_AA_A___AA,2);
        $A_AA_A___AA=$OcxtII5;
        $OcxI5=$A_AA_A___AA<0;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AA_A___AA=$OcxtII5;
        }
        return $A_AA_A___AA;
}
}
