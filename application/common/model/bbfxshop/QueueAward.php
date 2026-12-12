<?php
// decompiled from QueueAward.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;
class QueueAward extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($JaftIFP);
        $JaftIFP=$_W['base'];
        $AAA__AA_A=$JaftIFP;
        if (empty($AAA__AA_A)) {
            unset($JaftIFP);
            $JaftIFP=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA__AA_A=$JaftIFP;
        }
        if (!in_array('queue_award',(array)$AAA__AA_A['pay_plugin'])) {
            $JafzAFP=array();
            return $JafzAFP;
        }
        return ($AAA__AA_A['queue_award'] ?? null);
}public static function settlement($AAA_AAAAA)
{
        $__xend_args=array($AAA_AAAAA)+func_get_args();
        $AAA_AAAAA=$__xend_args[0];
        $JafBuEt35=array();
        $JafBuEt35[]=19;
        $JafBuEt35[]=5;
        $JafBuEt35[]=11;
        $JafBuEt35[]=20;
        $JafBuEt35[]=4;
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AAA__AAA_=$JaftIFP;
        $JafFP=$AAA__AAA_['status']!=1;
        if ($JafFP) {
            return __json(0,'未开启功能');
        }
        unset($JaftIFP);
        $JaftIFP=$AAA__AAA_['rule'];
        $AAA__AAAA=$JaftIFP;
        $JafU=empty($AAA__AAAA);
        if ($JafU) {
            return __json(0,'未配置规则');
        }
        $JafzAvPvPvPFP=array();
        $JafzAvPvPvPFP[]=-1;
        $JafzAvPvPvPFP[]=2;
        $JafzAvPvPFQ=array();
        $JafzAvPvPFQ[]='in';
        $JafzAvPvPFQ[]=$JafzAvPvPvPFP;
        $JafzAvPFR=array();
        $JafzAvPFR['uniacid']=UNIACID;
        $JafzAvPFR['id']=$AAA_AAAAA;
        $JafzAvPFR['is_pay']=1;
        $JafzAvPFR['refund_status']=$JafzAvPvPFQ;
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_order")->where($JafzAvPFR)->find();
        $AAA_A____=$JaftIFP;
        $JafU=empty($AAA_A____);
        if ($JafU) {
            return __json(0,'订单信息错误');
        }
        $JafzAFP=array();
        unset($JaftIFP);
        $JaftIFP=$JafzAFP;
        $AAA_A___A=$JaftIFP;
        unset($JafEc1);
        $JafEc1=array();
        foreach($AAA__AAAA as $AAA_A__A_){$JafEc1[]=$AAA_A__A_;};
        $Jaf1i=0;
        L2894:
        $JafFP=$Jaf1i<count($JafEc1);
        if ($JafFP) {
            $Jaf1Key=array_keys($JafEc1);
            $Jaf1Key=$Jaf1Key[$Jaf1i];
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$Jaf1Key];
            $AAA_A__A_=$JaftIFP;
            $JafFP=!empty($AAA_A__A_['goods']);
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=array_merge($AAA_A___A,$AAA_A__A_['goods']);
                $AAA_A___A=$JaftIFP;
            }
            $Jaf1i=$Jaf1i+1;
            goto L2894;
        }
        $JafU=empty($AAA_A___A);
        if ($JafU) {
            return __json(0,'未配置排队商品');
        }
        $JafzAvPvPFP=array();
        $JafzAvPvPFP[]='in';
        $JafzAvPvPFP[]=$AAA_A___A;
        $JafzAvPFQ=array();
        $JafzAvPFQ['uniacid']=UNIACID;
        $JafzAvPFQ['order_id']=$AAA_A____['id'];
        $JafzAvPFQ['goods_id']=$JafzAvPvPFP;
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_order_goods")->where($JafzAvPFQ)->select();
        $AAA_A__AA=$JaftIFP;
        $JafU=empty($AAA_A__AA);
        if ($JafU) {
            return __json(0,'不是排队商品');
        }
        $JafGiWq=isset($GLOBALS["Ox6070"]);
        if (!($JafGiWq)) {
            unset($JaftIFP);
            $JaftIFP=$GLOBALS["Ox6070"];
            $Ox4215[52]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$GLOBALS["Ox9250"];
            $Ox9591[52]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$GLOBALS["Ox9658"];
            $Ox3350[52]=$JaftIFP;
        } else {
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox4215[52]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox9591[52]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox3350[52]=$JaftIFP;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=52;
        $GLOBALS["Ox9250"]="JafTex1h";
        $GLOBALS["Ox9658"]="0xT_____1";
        unset($JaftIFP);
        $JaftIFP=$AAA__AAA_['is_multiple_queue'];
        $AAA_A_A__=$JaftIFP;
        unset($JafEc1);
        $JafEc1=array();
        foreach($AAA_A__AA as $AAA_A_A_A=>$AAA_A_AA_){$JafEc1[$AAA_A_A_A]=$AAA_A_AA_;};
        $Jaf1i=0;
        L6235:
        $JafFP=$Jaf1i<count($JafEc1);
        if ($JafFP) {
            unset($JaftIFP);
            $JaftIFP=array_keys($JafEc1);
            $AAA_A_A_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AAA_A_A_A[$Jaf1i];
            $AAA_A_A_A=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$AAA_A_A_A];
            $AAA_A_AA_=$JaftIFP;
            unset($JafEc2);
            $JafEc2=array();
            foreach($AAA__AAAA as $AAA_A_AAA=>$AAA_A__A_){$JafEc2[$AAA_A_AAA]=$AAA_A__A_;};
            $Jaf2i=0;
            L6889:
            $JafFP=$Jaf2i<count($JafEc2);
            if ($JafFP) {
                unset($JaftIFP);
                $JaftIFP=array_keys($JafEc2);
                $AAA_A_AAA=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$AAA_A_AAA[$Jaf2i];
                $AAA_A_AAA=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$JafEc2[$AAA_A_AAA];
                $AAA_A__A_=$JaftIFP;
                $JafFP=!empty($AAA_A__A_['goods']);
                if ($JafFP) {
                    $JafU=in_array($AAA_A_AA_['goods_id'],$AAA_A__A_['goods']);
                    if(!($JafU))goto L15220;
                    unset($JaftIFP);
                    $JaftIFP=true;
                    $AAA_AA___=$JaftIFP;
                    $JafFP=$AAA_A_A__!=1;
                    if ($JafFP) {
                        $JafzAvPFP=array();
                        $JafzAvPFP['uniacid']=UNIACID;
                        $JafzAvPFP['rule_index']=$AAA_A_AAA;
                        $JafzAvPFP['user_id']=$AAA_A____['user_id'];
                        unset($JaftIFP);
                        $JaftIFP=Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->find();
                        $AAA_AA__A=$JaftIFP;
                        $JafFP=!empty($AAA_AA__A);
                        if(!($JafFP))goto L10004;
                        unset($JaftIFP);
                        $JaftIFP=false;
                        $AAA_AA___=$JaftIFP;
                    }
                    L10004:
                    if ($AAA_AA___) {
                        $JafzAFP=array();
                        $JafzAFP['uniacid']=UNIACID;
                        $JafzAFP['user_id']=$AAA_A____['user_id'];
                        $JafzAFP['pid']=$AAA_A____['id'];
                        $JafzAFP['rule_index']=$AAA_A_AAA;
                        $JafzAFP['goods_id']=$AAA_A_AA_['goods_id'];
                        $JafzAFP['goods_price']=$AAA_A_AA_['price'];
                        $JafzAFP['createtime']=time();
                        unset($JaftIFP);
                        $JaftIFP=$JafzAFP;
                        $AAA_AA_A_=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=max(1,$AAA_A_AA_['total']);
                        $AAA_AA_AA=$JaftIFP;
                        $JafFP=$AAA_A_A__!=1;
                        if ($JafFP) {
                            unset($JaftIFP);
                            $JaftIFP=1;
                            $AAA_AA_AA=$JaftIFP;
                            goto L11448;
                        }
                        $JafvPFP=$AAA_A_AA_['price']/$AAA_AA_AA;
                        unset($JaftIFQ);
                        $JaftIFQ=round($JafvPFP,2);
                        unset($JaftIFP);
                        $JaftIFP=$JaftIFQ;
                        $AAA_AA_A_['goods_price']=$JaftIFP;
                        L11448:
                        $JafGiWq=isset($GLOBALS["Ox6070"]);
                        if ($JafGiWq) {
                            unset($JaftIFP);
                            $JaftIFP=$GLOBALS["Ox6070"];
                            $Ox4215[65]=$JaftIFP;
                            unset($JaftIFP);
                            $JaftIFP=$GLOBALS["Ox9250"];
                            $Ox9591[65]=$JaftIFP;
                            unset($JaftIFP);
                            $JaftIFP=$GLOBALS["Ox9658"];
                            $Ox3350[65]=$JaftIFP;
                            goto L12292;
                        }
                        unset($JaftIFP);
                        $JaftIFP=null;
                        $Ox4215[65]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=null;
                        $Ox9591[65]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=null;
                        $Ox3350[65]=$JaftIFP;
                        L12292:
                        unset($JaftIFP);
                        $JaftIFP=1;
                        $Ox5140=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=65;
                        $GLOBALS["Ox6070"]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP="JafTex1u";
                        $GLOBALS["Ox9250"]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP="0xT_____0";
                        $GLOBALS["Ox9658"]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=0;
                        $AAA_AAA__=$JaftIFP;
                        L12658:
                        $JafFP=$AAA_AAA__<$AAA_AA_AA;
                        if ($JafFP) {
                            Db::name("bbfx_queue_award_user")->insert($AAA_AA_A_);
                            $JafoB5=$AAA_AAA__;
                            $JafoB6=$AAA_AAA__+1;
                            unset($JaftIFP);
                            $JaftIFP=$JafoB6;
                            $AAA_AAA__=$JaftIFP;
                            goto L12658;
                        }
                        unset($Ox5140);
                        unset($JaftIFP);
                        $JaftIFP=$Ox4215[65];
                        $GLOBALS["Ox6070"]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=$Ox9591[65];
                        $GLOBALS["Ox9250"]=$JaftIFP;
                        unset($JaftIFP);
                        $JaftIFP=$Ox3350[65];
                        $GLOBALS["Ox9658"]=$JaftIFP;
                        $JafU=isset($JafTrx1u);
                        if ($JafU) {
                            $JafTex1h=$JafTrx1u;
                            goto L15324;
                        }
                        $JafU=isset($JafTex1u);
                        if(!($JafU))goto L15136;
                        $JafTex1ux=1;
                        $JafTex1h=$JafTex1u;
                        goto L15324;
                    }
                    L15136:
                    self::initRank($AAA_A_AAA);
                    goto L15266;
                }
                L15220:
                $Jaf2i=$Jaf2i+1;
                goto L6889;
            }
            L15266:
            $Jaf1i=$Jaf1i+1;
            goto L6235;
            L15324:
            unset($Ox5140);
            $GLOBALS["Ox6070"]=$Ox4215[52];
            $GLOBALS["Ox9250"]=$Ox9591[52];
            $GLOBALS["Ox9658"]=$Ox3350[52];
            $JafOiRy133=8007;
            $JafFP=$JafTex1h instanceof \Exception;
            if ($JafFP) {
                $JafOiRy133=$JafBuEt35[1]*$JafBuEt35[1];
            }
            $JafFP=7*13;
            $JafFQ=$JafFP-66;
            $JafFR=$JafOiRy133==$JafFQ;
            if(!($JafFR))goto L15932;
            unset($JaftIFP);
            $JaftIFP=$JafTex1h;
            $AAA_AAAA_=$JaftIFP;
            unset($JafTex1h);
            $JafRtx1h=__json(0,$AAA_AAAA_->getMessage());
            $JafRtx1hx=1;
        }
        L15932:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[52];
        $GLOBALS["Ox9250"]=$Ox9591[52];
        $GLOBALS["Ox9658"]=$Ox3350[52];
        $JafU=isset($JafRtx1hx);
        if ($JafU) {
            return $JafRtx1h;
        }
        $JafU=isset($JafTrx1h);
        if ($JafU) {
            throw $JafTrx1h;
        }
        $JafU=isset($JafTex1h);
        if ($JafU) {
            $JafTex1hx=1;
            throw $JafTex1h;
        }
        return __json(1,'操作成功');
}public static function initRank($AAAA__A_A)
{
        $__xend_args=array($AAAA__A_A)+func_get_args();
        $AAAA__A_A=$__xend_args[0];
        $JafBuEt36=array();
        $JafBuEt36[]=8;
        $JafBuEt36[]=13;
        $JafBuEt36[]=19;
        $JafBuEt36[]=17;
        $JafBuEt36[]=4;
        $JafzAvPFP=array();
        $JafzAvPFP['uniacid']=UNIACID;
        $JafzAvPFP['rule_index']=$AAAA__A_A;
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->order("id asc")->select();
        $AAAA_____=$JaftIFP;
        if (empty($AAAA_____)) {
            return __json(0,'没有排队用户');
        }
        unset($JaftIFP);
        $JaftIFP=false;
        $AAAA____A=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=0;
        $AAAA___A_=$JaftIFP;
        unset($JafEc1);
        $JafEc1=array();
        foreach($AAAA_____ as $AAAA___AA=>$AAAA__A__){$JafEc1[$AAAA___AA]=$AAAA__A__;};
        $Jaf1i=0;
        L17632:
        $JafFP=$Jaf1i<count($JafEc1);
        if ($JafFP) {
            unset($JaftIFP);
            $JaftIFP=array_keys($JafEc1);
            $AAAA___AA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AAAA___AA[$Jaf1i];
            $AAAA___AA=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$AAAA___AA];
            $AAAA__A__=$JaftIFP;
            $JafOiRy141=6860;
            $JafFP=$AAAA__A__['rank']==0;
            if ($JafFP) {
                $JafOiRy141=$JafBuEt36[0]*$JafBuEt36[2];
                goto L18510;
            }
            $JafOiRy141=$JafBuEt36[2]*$JafBuEt36[0];
            $JafOiRy141=1977+$JafOiRy141;
            L18510:
            $JafFP=8*8;
            $JafFQ=$JafFP+2065;
            $JafFR=$JafOiRy141==$JafFQ;
            if ($JafFR) {
                $JafFP=!$AAAA____A;
                if(!($JafFP))goto L19412;
                unset($JaftIFP);
                $JaftIFP=$AAAA__A__['rank'];
                $AAAA___A_=$JaftIFP;
                goto L19412;
            }
            $JafFP=15*19;
            $JafFQ=$JafFP-133;
            $JafFR=$JafOiRy141==$JafFQ;
            if ($JafFR) {
                unset($JaftIFP);
                $JaftIFP=true;
                $AAAA____A=$JaftIFP;
            }
            L19412:
            if ($AAAA____A) {
                $JafoB6=$AAAA___A_;
                $JafoB7=$AAAA___A_+1;
                unset($JaftIFP);
                $JaftIFP=$JafoB7;
                $AAAA___A_=$JaftIFP;
                $JafzAvPFP=array();
                $JafzAvPFP['id']=$AAAA__A__['id'];
                $JafzAvPFQ=array();
                $JafzAvPFQ['rank']=$AAAA___A_;
                Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->update($JafzAvPFQ);
            }
            $Jaf1i=$Jaf1i+1;
            goto L17632;
        }
        return __json(1,'操作成功');
}public static function setQueueAward($AAAAA__AA,$AAAAA_A__)
{
        $__xend_args=array($AAAAA__AA,$AAAAA_A__)+func_get_args();
        $AAAAA__AA=$__xend_args[0];
        $AAAAA_A__=$__xend_args[1];
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AAAA__AA_=$JaftIFP;
        $JafFP=$AAAA__AA_['status']!=1;
        if ($JafFP) {
            return __json(0,'未开启功能');
        }
        unset($JaftIFP);
        $JaftIFP=$AAAA__AA_['rule'];
        $AAAA__AAA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=-1;
        $AAAA_A___=$JaftIFP;
        $JafzAFP=array();
        unset($JaftIFP);
        $JaftIFP=$JafzAFP;
        $AAAA_A__A=$JaftIFP;
        unset($JafEc1);
        $JafEc1=array();
        foreach($AAAA__AAA as $AAAA_A_A_=>$AAAA_A_AA){$JafEc1[$AAAA_A_A_]=$AAAA_A_AA;};
        $Jaf1i=0;
        L21321:
        $JafFP=$Jaf1i<count($JafEc1);
        if ($JafFP) {
            unset($JaftIFP);
            $JaftIFP=array_keys($JafEc1);
            $AAAA_A_A_=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$AAAA_A_A_[$Jaf1i];
            $AAAA_A_A_=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$JafEc1[$AAAA_A_A_];
            $AAAA_A_AA=$JaftIFP;
            $JafFP=!empty($AAAA_A_AA['goods']);
            if ($JafFP) {
                $JafU=in_array($AAAAA_A__['goods_id'],$AAAA_A_AA['goods']);
                if(!($JafU))goto L22817;
                unset($JaftIFP);
                $JaftIFP=$AAAA_A_AA;
                $AAAA_A__A=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$AAAA_A_A_;
                $AAAA_A___=$JaftIFP;
                goto L22863;
            }
            L22817:
            $Jaf1i=$Jaf1i+1;
            goto L21321;
        }
        L22863:
        $JafU=empty($AAAA_A__A);
        if ($JafU) {
            return __json(0,'不是排队商品');
        }
        unset($JaftIFP);
        $JaftIFP=$AAAA_A___;
        $AAAA_A__A['index']=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=intval($AAAA_A__A['num']);
        $AAAA_AA__=$JaftIFP;
        $JafvPFP=$AAAA_A__A['reward_rate']/100;
        unset($JaftIFQ);
        $JaftIFQ=round($JafvPFP,2);
        $AAAA_AA_A=$JaftIFQ;
        unset($JaftIFP);
        $JaftIFP=round($AAAA_A__A['strikeout_multiple'],2);
        $AAAA_AAA_=$JaftIFP;
        $JafFP=$AAAA_AA__<=0;
        if ($JafFP) {
            return __json(0,'未配置奖励人数');
        }
        $JafFP=$AAAA_AA_A<=0;
        if ($JafFP) {
            return __json(0,'未配置奖励比例');
        }
        $JafvPFP=$AAAAA__AA['money']*$AAAA_AA_A;
        unset($JaftIFQ);
        $JaftIFQ=round($JafvPFP,2);
        $AAAA_AAAA=$JaftIFQ;
        $JafFP=$AAAA_AAAA<=0;
        if ($JafFP) {
            return __json(0,'金额不能为0');
        }
        unset($JaftIFP);
        $JaftIFP=User::getInfo($AAAAA__AA['user_id']);
        $AAAAA____=$JaftIFP;
        $JafU=empty($AAAAA____);
        if ($JafU) {
            return __json(0,'用户信息错误');
        }
        $JafzAvPFP=array();
        $JafzAvPFP['uniacid']=UNIACID;
        $JafzAvPFP['user_id']=$AAAAA____['id'];
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->order("id desc")->find();
        $AAAAA___A=$JaftIFP;
        $JafU=empty($AAAAA___A);
        if ($JafU) {
            return __json(0,'不是排队用户');
        }
        $JafFP=$AAAAA___A['rank']-1;
        unset($JaftIFQ);
        $JaftIFQ=$JafFP;
        $AAAAA__A_=$JaftIFQ;
        $JafFP=$AAAAA__A_==0;
        if ($JafFP) {
            return __json(0,'无排队用户');
        }
        $JafGiWg=self::setQueueAwardItem($AAAAA__A_,$AAAA_AAAA,$AAAA_A__A,$AAAAA__AA,$AAAAA_A__);
        return $JafGiWg;
}public static function setQueueAwardItem($A_________,$A________A,$A_______A_,$A_______AA,$A______A__,$A______A_A=1,$A______AA_=[])
{
        $__xend_args=array($A_________,$A________A,$A_______A_,$A_______AA,$A______A__,$A______A_A,$A______AA_)+func_get_args();
        $A_________=$__xend_args[0];
        $A________A=$__xend_args[1];
        $A_______A_=$__xend_args[2];
        $A_______AA=$__xend_args[3];
        $A______A__=$__xend_args[4];
        $A______A_A=$__xend_args[5];
        $A______AA_=$__xend_args[6];
        $JafBuEt38=array();
        $JafBuEt38[]=17;
        $JafBuEt38[]=20;
        $JafBuEt38[]=20;
        $JafBuEt38[]=18;
        $JafBuEt38[]=3;
        unset($JaftIFP);
        $JaftIFP=self::getSet();
        $AAAAA_A_A=$JaftIFP;
        $JafzAvPFP=array();
        $JafzAvPFP['uniacid']=UNIACID;
        $JafzAvPFP['rank']=$A_________;
        $JafzAvPFP['rule_index']=$A_______A_['index'];
        unset($JaftIFP);
        $JaftIFP=Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->find();
        $AAAAA_AA_=$JaftIFP;
        $JafU=empty($AAAAA_AA_);
        if ($JafU) {
            return __json(0,'无排队用户');
        }
        $JafU=in_array($AAAAA_AA_['id'],$A______AA_);
        if ($JafU) {
            return __json(0,'重复排队');
        }
        unset($JaftIFP);
        $JaftIFP=$AAAAA_AA_['id'];
        $A______AA_[]=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=round($A_______A_['strikeout_multiple'],2);
        $AAAAA_AAA=$JaftIFP;
        unset($JaftIFP);
        $JaftIFP=false;
        $AAAAAA___=$JaftIFP;
        $JafOiRy202=8013;
        $JafFP=$AAAAA_AAA>0;
        if ($JafFP) {
            $JafOiRy202=$JafBuEt38[3]*$JafBuEt38[1];
            goto L27993;
        }
        $JafOiRy202=$JafBuEt38[1]*$JafBuEt38[3];
        $JafOiRy202=$JafOiRy202+7387;
        L27993:
        $JafFP=17*2;
        $JafFQ=$JafFP+326;
        $JafFR=$JafOiRy202==$JafFQ;
        if ($JafFR) {
            $JafzAvPFP=array();
            $JafzAvPFP['uniacid']=UNIACID;
            $JafzAvPFP["user_id"]=$AAAAA_AA_['user_id'];
            $JafzAvPFP['rule_index']=$A_______A_['index'];
            unset($JaftIFP);
            $JaftIFP=Db::name("bbfx_queue_award_user")->where($JafzAvPFP)->sum("goods_price");
            $AAAAAA__A=$JaftIFP;
            $JafvPvPvPFP='%_ruleIndex_' . $A_______A_['index'];
            $JafzAvPvPFP=array();
            $JafzAvPvPFP[]='like';
            $JafzAvPvPFP[]=$JafvPvPvPFP;
            $JafzAvPFQ=array();
            $JafzAvPFQ["uniacid"]=UNIACID;
            $JafzAvPFQ["user_id"]=$AAAAA_AA_['user_id'];
            $JafzAvPFQ["type"]=51;
            $JafzAvPFQ['status']=1;
            $JafzAvPFQ['extend']=$JafzAvPvPFP;
            unset($JaftIFQ);
            $JaftIFQ=Db::name("bbfx_fenxiao_order")->where($JafzAvPFQ)->sum('money');
            unset($JaftIFP);
            $JaftIFP=$JaftIFQ;
            $AAAAAA_A_=$JaftIFP;
            $JafFP=$AAAAA_AAA*$AAAAAA__A;
            $JafFQ=$AAAAAA_A_<$JafFP;
            if(!($JafFQ))goto L29355;
            unset($JaftIFP);
            $JaftIFP=true;
            $AAAAAA___=$JaftIFP;
            goto L29355;
        }
        $JafFP=10*4;
        $JafFQ=$JafFP+7707;
        $JafFR=$JafOiRy202==$JafFQ;
        if ($JafFR) {
            unset($JaftIFP);
            $JaftIFP=true;
            $AAAAAA___=$JaftIFP;
        }
        L29355:
        unset($JaftIFP);
        $JaftIFP=User::getInfo($AAAAA_AA_['user_id']);
        $AAAAAA_AA=$JaftIFP;
        $JafFP=!empty($AAAAAA_AA);
        $JafFQ=(bool)$JafFP;
        if ($JafFQ) {
            $JafFQ=(bool)$AAAAAA___;
        }
        if ($JafFQ) {
            $JafvPFP=$A_______AA['id'] . "_";
            $JafvPFQ=$JafvPFP . $A______A_A;
            $JafvPFR=$JafvPFQ . "_ruleIndex_";
            $JafvPFS=$JafvPFR . $A_______A_['index'];
            $JafzAFP=array();
            $JafzAFP["uniacid"]=UNIACID;
            $JafzAFP["user_id"]=$AAAAAA_AA['id'];
            $JafzAFP["order_id"]=$A______A__['order_id'];
            $JafzAFP["og_id"]=$A______A__['id'];
            $JafzAFP["goods_id"]=$A______A__['goods_id'];
            $JafzAFP["xd_uid"]=$A______A__['user_id'];
            $JafzAFP["money"]=$A________A;
            $JafzAFP["type"]=51;
            $JafzAFP["level"]=$AAAAAA_AA['level'];
            $JafzAFP["extend"]=$JafvPFS;
            $JafzAFP["is_daozhang"]=0;
            $JafzAFP["createtime"]=time();
            unset($JaftIFT);
            $JaftIFT=$JafzAFP;
            unset($JaftIFP);
            $JaftIFP=$JaftIFT;
            $AAAAAAA__=$JaftIFP;
            $JafzAvPFP=array();
            $JafzAvPFP['uniacid']=$AAAAAAA__['uniacid'];
            $JafzAvPFP['order_id']=$AAAAAAA__['order_id'];
            $JafzAvPFP['og_id']=$AAAAAAA__['og_id'];
            $JafzAvPFP['type']=$AAAAAAA__['type'];
            $JafzAvPFP['extend']=$AAAAAAA__['extend'];
            unset($JaftIFP);
            $JaftIFP=Fenxiao::is_existenceCommission1($JafzAvPFP);
            $AAAAAAA_A=$JaftIFP;
            $JafU=empty($AAAAAAA_A);
            if(!($JafU))goto L33121;
            if (isset($GLOBALS["Ox6070"])) {
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox6070"];
                $Ox4215[436]=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox9250"];
                $Ox9591[436]=$JaftIFP;
                unset($JaftIFP);
                $JaftIFP=$GLOBALS["Ox9658"];
                $Ox3350[436]=$JaftIFP;
                goto L31669;
            }
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox4215[436]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox9591[436]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=null;
            $Ox3350[436]=$JaftIFP;
            L31669:
            unset($JaftIFP);
            $JaftIFP=1;
            $Ox5140=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=436;
            $GLOBALS["Ox6070"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP="JafTexcg";
            $GLOBALS["Ox9250"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP="0xT_____2";
            $GLOBALS["Ox9658"]=$JaftIFP;
            Db::name("bbfx_fenxiao_order")->insert($AAAAAAA__);
            unset($Ox5140);
            unset($JaftIFP);
            $JaftIFP=$Ox4215[436];
            $GLOBALS["Ox6070"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$Ox9591[436];
            $GLOBALS["Ox9250"]=$JaftIFP;
            unset($JaftIFP);
            $JaftIFP=$Ox3350[436];
            $GLOBALS["Ox9658"]=$JaftIFP;
            $JafU=isset($JafTrxcg);
            if ($JafU) {
                throw $JafTrxcg;
            }
            $JafU=isset($JafTexcg);
            if(!($JafU))goto L33121;
            $JafTexcgx=1;
            throw $JafTexcg;
        }
        L33121:
        if ($AAAAAA___) {
            $JafoB7=$A_________;
            $JafoB8=$A_________-1;
            unset($JaftIFP);
            $JaftIFP=$JafoB8;
            $A_________=$JaftIFP;
            $JafoB8=$A______A_A;
            $JafoB9=$A______A_A+1;
            unset($JaftIFP);
            $JaftIFP=$JafoB9;
            $A______A_A=$JaftIFP;
        }
        unset($JaftIFP);
        $JaftIFP=intval($A_______A_['num']);
        $AAAAAAAAA=$JaftIFP;
        $JafFP=$A______A_A>$AAAAAAAAA;
        $JafFR=(bool)$JafFP;
        if (!$JafFR) {
            $JafFQ=$A_________<=0;
            $JafFR=(bool)$JafFQ;
        }
        if ($JafFR) {
            return __json(1,'操作成功');
        }
        $JafGiWg=self::setQueueAwardItem($A_________,$A________A,$A_______A_,$A_______AA,$A______A__,$A______A_A,$A______AA_);
        return $JafGiWg;
}
}
