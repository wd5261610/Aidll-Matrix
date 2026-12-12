<?php
// decompiled from Agent.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;
class Agent extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($VbktIGT);
        $VbktIGT=$_W['base'];
        $AAA___AAA=$VbktIGT;
        if (empty($AAA___AAA)) {
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA___AAA=$VbktIGT;
        }
        if (!in_array('agent',(array)$AAA___AAA['pay_plugin'])) {
            $VbkzAGT=array();
            return $VbkzAGT;
        }
        unset($VbktIGT);
        $VbktIGT=$AAA___AAA['fenxiao'];
        $AAA___AAA['agent']['fenxiao']=$VbktIGT;
        return ($AAA___AAA['agent'] ?? null);
}public static function settlement($AAA_A___A)
{
        $__xend_args=array($AAA_A___A)+func_get_args();
        $AAA_A___A=$__xend_args[0];
        $VbkBuEt38=array();
        $VbkBuEt38[]=14;
        $VbkBuEt38[]=13;
        $VbkBuEt38[]=8;
        $VbkBuEt38[]=19;
        $VbkBuEt38[]=7;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AAA__A___=$VbktIGT;
        $VbkGT=$AAA__A___['status']!=1;
        if ($VbkGT) {
            return __json(0,'代理功能未开启');
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT["id"]=$AAA_A___A;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGT)->find();
        $AAA__A__A=$VbktIGT;
        $VbkU=empty($AAA__A__A);
        if ($VbkU) {
            return __json(0,'订单不存在');
        }
        $VbkGT=$AAA__A__A['order_type']!=2;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAA__A__A['order_type']!=4;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return __json(0,'该订单类型不支持代理佣金结算');
        }
        $VbkGT=$AAA__A__A['order_type']==4;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAA__A__A['is_hexiao']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return __json(0,'虚拟商品订单并且不是核销订单');
        }
        $VbkOiRy15=6865;
        $VbkzAvPGT=array();
        $VbkzAvPGT[]=1;
        $VbkU=in_array($AAA__A__A['refund_status'],$VbkzAvPGT);
        if ($VbkU) {
            $VbkOiRy15=$VbkBuEt38[4]*$VbkBuEt38[4];
        }
        $VbkGT=11*19;
        $VbkGU=$VbkGT-160;
        $VbkGV=$VbkOiRy15==$VbkGU;
        if ($VbkGV) {
            return __json(0,'订单已退款');
        }
        $VbkGT=$AAA__A__A['is_hexiao']==1;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAA__A__A['status']!=3;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return __json(0,'订单还未核销');
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT["uniacid"]=UNIACID;
        $VbkzAvPGT["order_id"]=$AAA__A__A['id'];
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order_goods")->where($VbkzAvPGT)->select();
        $AAA__A_A_=$VbktIGT;
        $VbkU=empty($AAA__A_A_);
        if ($VbkU) {
            return __json(0,'订单商品不存在');
        }
        unset($VbktIGT);
        $VbktIGT=0;
        $AAA__A_AA=$VbktIGT;
        $VbkGT=$AAA__A__A['mid']>0;
        if ($VbkGT) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$AAA__A__A['mid'];
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_merchant")->where($VbkzAvPGT)->find();
            $AAA__AA__=$VbktIGT;
            $VbkGU=(bool)empty($AAA__AA__);
            if (!$VbkGU) {
                $VbkGT=$AAA__AA__['is_fenxiao']!=1;
                $VbkGU=(bool)$VbkGT;
            }
            if ($VbkGU) {
                return false;
            }
            unset($VbktIGT);
            $VbktIGT=round($AAA__AA__['commission_rate'],2);
            $AAA__A_AA=$VbktIGT;
        }
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($AAA__A_A_ as $AAA__AA_A=>$AAA__AAA_){$VbkEc1[$AAA__AA_A]=$AAA__AAA_;};
        $Vbk1i=0;
        L5529:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $AAA__AA_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AAA__AA_A[$Vbk1i];
            $AAA__AA_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$AAA__AA_A];
            $AAA__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=iunserializer($AAA__AAA_['goods_info']);
            $AAA__AAAA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=floatval($AAA__AAA_['profit_amount']);
            $AAA_A____=$VbktIGT;
            $VbkGT=$AAA_A____>0;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=$AAA_A____;
                $AAA__AAA_['price']=$VbktIGT;
            }
            $VbkGT=$AAA__AAAA['is_agent']==1;
            if ($VbkGT) {
                $VbkGT=$AAA__A__A['mid']>0;
                if ($VbkGT) {
                    $VbkGT=$AAA__A_AA>0;
                    if ($VbkGT) {
                        $VbkvPGT=$AAA__A_AA/100;
                        $VbkvPGU=$VbkvPGT*$AAA__AAA_['price'];
                        unset($VbktIGV);
                        $VbktIGV=round($VbkvPGU,2);
                        unset($VbktIGT);
                        $VbktIGT=$VbktIGV;
                        $AAA__AAA_['price']=$VbktIGT;
                        goto L8149;
                    }
                    unset($VbktIGT);
                    $VbktIGT=0;
                    $AAA__AAA_['price']=$VbktIGT;
                }
                L8149:
                self::setAgentCommission($AAA__A__A,$AAA__AAA_,$AAA__AAAA);
            }
            $Vbk1i=$Vbk1i+1;
            goto L5529;
        }
        return __json(1,'操作成功');
}public static function setAchievementSubsidyCommission()
{
        $__xend_args=array()+func_get_args();
        $VbkBuEt39=array();
        $VbkBuEt39[]=11;
        $VbkBuEt39[]=6;
        $VbkBuEt39[]=16;
        $VbkBuEt39[]=20;
        $VbkBuEt39[]=20;
        $VbkGiWq=isset($GLOBALS["Ox6070"]);
        if (!($VbkGiWq)) {
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox6070"];
            $Ox4215[114]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox9250"];
            $Ox9591[114]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$GLOBALS["Ox9658"];
            $Ox3350[114]=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox4215[114]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox9591[114]=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=null;
            $Ox3350[114]=$VbktIGT;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=114;
        $GLOBALS["Ox9250"]="VbkTex39";
        $GLOBALS["Ox9658"]="0xT_____1";
        unset($VbktIGT);
        $VbktIGT=false;
        $AAA_A__A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $AAA_A__AA=$VbktIGT;
        $VbkGT=$AAA_A__AA['status']!=1;
        $VbkGV=(bool)$VbkGT;
        $VbkGW=!$VbkGV;
        if ($VbkGW) {
            $VbkGU=$AAA_A__AA['achievement_subsidy']['status']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            $VbkGT=new \Exception("未开启业绩补贴");
            $VbkTex39=$VbkGT;
            goto L29865;
        }
        unset($VbktIGT);
        $VbktIGT=\fast\Date::unixtime('month');
        $AAA_A_A__=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=\fast\Date::unixtime('month',-1);
        $stime=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$AAA_A_A__;
        $etime=$VbktIGT;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='>';
        $VbkzAvPvPGT[]=$AAA_A_A__;
        $VbkzAvPGU=array();
        $VbkzAvPGU['uniacid']=UNIACID;
        $VbkzAvPGU['type']=36;
        $VbkzAvPGU['createtime']=$VbkzAvPvPGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGU)->find();
        $AAA_A_A_A=$VbktIGT;
        $VbkGT=!empty($AAA_A_A_A);
        if ($VbkGT) {
            $VbkGT=new \Exception("已发放本月业绩补贴");
            $VbkTex39=$VbkGT;
            goto L29865;
        }
        unset($VbktIGT);
        $VbktIGT=intval($AAA_A__AA['level']);
        $AAA_A_AA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['achievement1'],2);
        $AAA_A_AAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['achievement2'],2);
        $AAA_AA___=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['achievement3'],2);
        $AAA_AA__A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['achievement4'],2);
        $AAA_AA_A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['achievement8'],2);
        $AAA_AA_AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['reward1'],2);
        $AAA_AAA__=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['reward2'],2);
        $AAA_AAA_A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['reward3'],2);
        $AAA_AAAA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['reward4'],2);
        $AAA_AAAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=round($AAA_A__AA['achievement_subsidy']['reward8'],2);
        $AAAA_____=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($AAA_A__AA['address_type']);
        $AAAA____A=$VbktIGT;
        $VbkzAGT=array();
        $VbkzAGT['a.uniacid']=UNIACID;
        $VbkzAGT['b.agent_status']=1;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $AAAA___A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=function($AAAAAAA__)use($stime,$etime){$VbkBuEt40=array();$VbkBuEt40[]=5;$VbkBuEt40[]=12;$VbkBuEt40[]=6;$VbkBuEt40[]=6;$VbkBuEt40[]=16;$VbkzAvPvPGT=array();$VbkzAvPvPGT[]='>';$VbkzAvPvPGT[]=$stime;$VbkzAvPGU=array();$VbkzAvPGU['o.createtime']=$VbkzAvPvPGT;$VbkzAvPvPGV=array();$VbkzAvPvPGV[]='<=';$VbkzAvPvPGV[]=$etime;$VbkzAvPGW=array();$VbkzAvPGW['o.createtime']=$VbkzAvPvPGV;$AAAAAAA__->where($VbkzAvPGU)->where($VbkzAvPGW);};
        $AAAA___AA=$VbktIGT;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='>';
        $VbkzAvPvPGT[]=$AAA_A_A__;
        $VbkzAvPGU=array();
        $VbkzAvPGU['createtime']=$VbkzAvPvPGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGU)->find();
        $AAAA__A__=$VbktIGT;
        $VbkGT=!empty($AAAA__A__);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=time();
            $AAAA__A_A=$VbktIGT;
        } else {
            $VbkGT=$AAA_A_A__+10;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $AAAA__A_A=$VbktIGT;
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT['reward']=$AAA_AAA__;
        $VbkzAvPGT['achievement']=$AAA_A_AAA;
        $VbkzAvPGT['level']=1;
        $VbkzAvPGU=array();
        $VbkzAvPGU['reward']=$AAA_AAA_A;
        $VbkzAvPGU['achievement']=$AAA_AA___;
        $VbkzAvPGU['level']=2;
        $VbkzAvPGV=array();
        $VbkzAvPGV['reward']=$AAA_AAAA_;
        $VbkzAvPGV['achievement']=$AAA_AA__A;
        $VbkzAvPGV['level']=3;
        $VbkzAvPGW=array();
        $VbkzAvPGW['reward']=$AAA_AAAAA;
        $VbkzAvPGW['achievement']=$AAA_AA_A_;
        $VbkzAvPGW['level']=4;
        $VbkzAGX=array();
        $VbkzAGX[]=$VbkzAvPGT;
        $VbkzAGX[]=$VbkzAvPGU;
        $VbkzAGX[]=$VbkzAvPGV;
        $VbkzAGX[]=$VbkzAvPGW;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGX;
        $AAAA__AA_=$VbktIGT;
        $VbkGT=$AAA_A__AA['is_deputy_city_agent']==1;
        if ($VbkGT) {
            $VbkzAGT=array();
            $VbkzAGT['reward']=$AAAA_____;
            $VbkzAGT['achievement']=$AAA_AA_AA;
            $VbkzAGT['level']=2;
            $VbkzAGT['is_deputy_city_agent']=1;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $AAAA__AA_[]=$VbktIGT;
        }
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($AAAA__AA_ as $AAAA__AAA=>$AAAA_A___){$VbkEc1[$AAAA__AAA]=$AAAA_A___;};
        $Vbk1i=0;
        L15542:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $AAAA__AAA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AAAA__AAA[$Vbk1i];
            $AAAA__AAA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$AAAA__AAA];
            $AAAA_A___=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AAAA_A___['reward'];
            $AAAA_A__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AAAA_A___['achievement'];
            $AAAA_A_A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$AAAA_A___['level'];
            $AAAA_A_AA=$VbktIGT;
            $VbkGT=$AAAA_A_A_>0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$AAAA_A__A>0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$AAAA_A_AA>=$AAA_A_AA_;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                unset($VbktIGT);
                $VbktIGT=intval($AAAA_A___['is_deputy_city_agent']);
                $AAAA_AA__=$VbktIGT;
                $VbkzAGT=array();
                $VbkzAGT['a.level']=$AAAA_A_AA;
                $VbkzAGT['b.agent_level']=$AAAA_A_AA;
                $VbkzAGT['a.is_deputy_city_agent']=$AAAA_AA__;
                $VbkzAGT['b.is_deputy_city_agent']=$AAAA_AA__;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $AAAA_AA_A=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_agent_log")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($AAAA___A_)->where($AAAA_AA_A)->field("a.*,b.ss_region,b.level as fx_level")->select();
                $AAAA_AAA_=$VbktIGT;
                unset($VbkEc2);
                $VbkEc2=array();
                foreach($AAAA_AAA_ as $AAAA__AAA=>$AAAA_AAAA){$VbkEc2[$AAAA__AAA]=$AAAA_AAAA;};
                $Vbk2i=0;
                L18124:
                $VbkGT=$Vbk2i<count($VbkEc2);
                if(!($VbkGT))goto L28970;
                unset($VbktIGT);
                $VbktIGT=array_keys($VbkEc2);
                $AAAA__AAA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$AAAA__AAA[$Vbk2i];
                $AAAA__AAA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$VbkEc2[$AAAA__AAA];
                $AAAA_AAAA=$VbktIGT;
                $VbkGT=$AAAA____A==1;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=$AAAA_AAAA['province'];
                    $AAAAA____=$VbktIGT;
                    $VbkGT=$AAAA_A_AA>=2;
                    if ($VbkGT) {
                        $VbkGT="-" . $AAAA_AAAA['city'];
                        $VbkGT=$AAAAA____ . $VbkGT;
                        unset($VbktIGU);
                        $VbktIGU=$VbkGT;
                        unset($VbktIGT);
                        $VbktIGT=$VbktIGU;
                        $AAAAA____=$VbktIGT;
                        $VbknWGU=$AAAAA____;
                    }
                    $VbkGT=$AAAA_A_AA>=3;
                    if ($VbkGT) {
                        $VbkGT="-" . $AAAA_AAAA['area'];
                        $VbkGT=$AAAAA____ . $VbkGT;
                        unset($VbktIGU);
                        $VbktIGU=$VbkGT;
                        unset($VbktIGT);
                        $VbktIGT=$VbktIGU;
                        $AAAAA____=$VbktIGT;
                        $VbknWGU=$AAAAA____;
                    }
                    $VbkGT=$AAAA_A_AA>=4;
                    $VbkzAvPvPGT=array();
                    $VbkzAvPvPGT[]='like';
                    $VbkzAvPvPGT[]=$AAAAA____;
                    $VbkzAvPGU=array();
                    $VbkzAvPGU['uniacid']=UNIACID;
                    $VbkzAvPGU['ss_region']=$VbkzAvPvPGT;
                    unset($VbktIGT);
                    $VbktIGT=Db::name("bbfx_user")->where($VbkzAvPGU)->field("id")->select();
                    $AAAAA___A=$VbktIGT;
                    if (empty($AAAAA___A)) {
                        $VbkzAGT=array();
                        $VbkzAGT[]=-1;
                        unset($VbktIGT);
                        $VbktIGT=$VbkzAGT;
                        $AAAAA__A_=$VbktIGT;
                        goto L21214;
                    }
                    unset($VbktIGT);
                    $VbktIGT=array_column($AAAAA___A,"id");
                    $AAAAA__A_=$VbktIGT;
                    L21214:
                    $VbkzAvPGT=array();
                    $VbkzAvPGT[]='in';
                    $VbkzAvPGT[]=$AAAAA__A_;
                    $VbkzAGU=array();
                    $VbkzAGU['o.user_id']=$VbkzAvPGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGU;
                    $AAAAA__AA=$VbktIGT;
                    goto L23055;
                }
                $VbkzAvPGT=array();
                $VbkzAvPGT[]='like';
                $VbkzAvPGT[]=$AAAA_AAAA['province'];
                $VbkzAGU=array();
                $VbkzAGU['o.delivery_province']=$VbkzAvPGT;
                unset($VbktIGT);
                $VbktIGT=$VbkzAGU;
                $AAAAA__AA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$AAAA_AAAA['province'];
                $AAAAA____=$VbktIGT;
                $VbkGT=$AAAA_A_AA>=2;
                if ($VbkGT) {
                    $VbkzAGT=array();
                    $VbkzAGT[]='like';
                    $VbkzAGT[]=$AAAA_AAAA['city'];
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGT;
                    $AAAAA__AA['o.delivery_city']=$VbktIGT;
                }
                $VbkGT=$AAAA_A_AA>=3;
                if ($VbkGT) {
                    $VbkzAGT=array();
                    $VbkzAGT[]='like';
                    $VbkzAGT[]=$AAAA_AAAA['area'];
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGT;
                    $AAAAA__AA['o.delivery_area']=$VbktIGT;
                }
                $VbkGT=$AAAA_A_AA>=4;
                L23055:
                unset($VbktIGT);
                $VbktIGT=Order::getAchievement($AAAA___AA,$AAAAA__AA,$AAAA_AAAA['id']);
                $AAAAA_A__=$VbktIGT;
                $VbkGT=$AAAAA_A__>=$AAAA_A_A_;
                if ($VbkGT) {
                    $VbkzAGT=array();
                    $VbkzAGT["uniacid"]=UNIACID;
                    $VbkzAGT["user_id"]=$AAAA_AAAA['id'];
                    $VbkzAGT["order_id"]=0;
                    $VbkzAGT["og_id"]=0;
                    $VbkzAGT["goods_id"]=0;
                    $VbkzAGT["xd_uid"]=0;
                    $VbkzAGT["money"]=$AAA_AAA__;
                    $VbkzAGT["type"]=36;
                    $VbkzAGT["level"]=$AAAA_AAAA['fx_level'];
                    $VbkzAGT["is_daozhang"]=1;
                    $VbkzAGT["status"]=1;
                    $VbkzAGT["extend"]=$AAAA_AAAA['level'];
                    $VbkzAGT["dztime"]=$AAAA__A_A;
                    $VbkzAGT["createtime"]=$AAAA__A_A;
                    unset($VbktIGT);
                    $VbktIGT=$VbkzAGT;
                    $AAAAA_A_A=$VbktIGT;
                    $VbkzAvPvPGT=array();
                    $VbkzAvPvPGT[]='>';
                    $VbkzAvPvPGT[]=$AAA_A_A__;
                    $VbkzAvPGU=array();
                    $VbkzAvPGU['type']=$AAAAA_A_A['type'];
                    $VbkzAvPGU['level']=$AAAAA_A_A['level'];
                    $VbkzAvPGU['extend']=$AAAAA_A_A['extend'];
                    $VbkzAvPGU['user_id']=$AAAAA_A_A['user_id'];
                    $VbkzAvPGU['createtime']=$VbkzAvPvPGT;
                    unset($VbktIGT);
                    $VbktIGT=Fenxiao::is_existenceCommission1($VbkzAvPGU);
                    $AAAAA_AA_=$VbktIGT;
                    $VbkU=empty($AAAAA_AA_);
                    if(!($VbkU))goto L28912;
                    $VbkGiWq=isset($GLOBALS["Ox6070"]);
                    if ($VbkGiWq) {
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox6070"];
                        $Ox4215[160]=$VbktIGT;
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox9250"];
                        $Ox9591[160]=$VbktIGT;
                        unset($VbktIGT);
                        $VbktIGT=$GLOBALS["Ox9658"];
                        $Ox3350[160]=$VbktIGT;
                        goto L25610;
                    }
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox4215[160]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox9591[160]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=null;
                    $Ox3350[160]=$VbktIGT;
                    L25610:
                    unset($VbktIGT);
                    $VbktIGT=1;
                    $Ox5140=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=160;
                    $GLOBALS["Ox6070"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT="VbkTex4k";
                    $GLOBALS["Ox9250"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT="0xT_____0";
                    $GLOBALS["Ox9658"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=Db::name("bbfx_fenxiao_order")->insertGetId($AAAAA_A_A);
                    $AAAAA_AAA=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$AAAAA_A_A;
                    $AAAAAA___=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$AAAAA_AAA;
                    $AAAAAA___['id']=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=Fenxiao::getTypeText($AAAAAA___['type']);
                    $AAAAAA__A=$VbktIGT;
                    $VbkU=empty($AAAAAA__A);
                    if ($VbkU) {
                        unset($VbktIGT);
                        $VbktIGT="代理业绩补贴";
                        $AAAAAA__A=$VbktIGT;
                    }
                    $VbkGT=$AAAAAA__A . "-省级代理";
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $AAAAAA__A=$VbktIGT;
                    $VbknWGT=$AAAAAA__A;
                    unset($VbktIGT);
                    $VbktIGT=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AAAAAA___['user_id'],$AAAAAA___['money'],$AAAAAA___['type'],$AAAAAA__A,$AAAAAA___,$AAAA__A_A);
                    $AAAAAA_A_=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=true;
                    $AAA_A__A_=$VbktIGT;
                    unset($Ox5140);
                    unset($VbktIGT);
                    $VbktIGT=$Ox4215[160];
                    $GLOBALS["Ox6070"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$Ox9591[160];
                    $GLOBALS["Ox9250"]=$VbktIGT;
                    unset($VbktIGT);
                    $VbktIGT=$Ox3350[160];
                    $GLOBALS["Ox9658"]=$VbktIGT;
                    $VbkU=isset($VbkTrx4k);
                    if ($VbkU) {
                        $VbkTex39=$VbkTrx4k;
                        goto L29865;
                    }
                    $VbkU=isset($VbkTex4k);
                    if(!($VbkU))goto L28912;
                    $VbkTex4kx=1;
                    $VbkTex39=$VbkTex4k;
                    goto L29865;
                }
                L28912:
                $Vbk2i=$Vbk2i+1;
                goto L18124;
            }
            L28970:
            $Vbk1i=$Vbk1i+1;
            goto L15542;
        }
        $VbkOiRy193=8001;
        $VbkGT=!$AAA_A__A_;
        if ($VbkGT) {
            $VbkOiRy193=$VbkBuEt39[3]*$VbkBuEt39[1];
        }
        $VbkGT=13*11;
        $VbkGU=$VbkGT-23;
        $VbkGV=$VbkOiRy193==$VbkGU;
        if(!($VbkGV))goto L30396;
        $VbkzAGT=array();
        $VbkzAGT["uniacid"]=UNIACID;
        $VbkzAGT["user_id"]=0;
        $VbkzAGT["order_id"]=0;
        $VbkzAGT["og_id"]=0;
        $VbkzAGT["goods_id"]=0;
        $VbkzAGT["xd_uid"]=0;
        $VbkzAGT["money"]=0;
        $VbkzAGT["type"]=36;
        $VbkzAGT["level"]=0;
        $VbkzAGT["is_daozhang"]=1;
        $VbkzAGT["status"]=1;
        $VbkzAGT["extend"]=0;
        $VbkzAGT["dztime"]=$AAAA__A_A;
        $VbkzAGT["createtime"]=$AAAA__A_A;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $AAAAA_A_A=$VbktIGT;
        Db::name("bbfx_fenxiao_order")->insertGetId($AAAAA_A_A);
        goto L30396;
        L29865:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[114];
        $GLOBALS["Ox9250"]=$Ox9591[114];
        $GLOBALS["Ox9658"]=$Ox3350[114];
        $VbkGT=$VbkTex39 instanceof \Exception;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$VbkTex39;
            $AAAAAA_AA=$VbktIGT;
            unset($VbkTex39);
        }
        L30396:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[114];
        $GLOBALS["Ox9250"]=$Ox9591[114];
        $GLOBALS["Ox9658"]=$Ox3350[114];
        $VbkU=isset($VbkRtx39x);
        if ($VbkU) {
            return $VbkRtx39;
        }
        $VbkU=isset($VbkTrx39);
        if ($VbkU) {
            throw $VbkTrx39;
        }
        $VbkU=isset($VbkTex39);
        if ($VbkU) {
            $VbkTex39x=1;
            throw $VbkTex39;
        }
        return true;
}public static function setRegion($A_____AA_A,$A_____AAA_)
{
        $__xend_args=array($A_____AA_A,$A_____AAA_)+func_get_args();
        $A_____AA_A=$__xend_args[0];
        $A_____AAA_=$__xend_args[1];
        $VbkBuEt41=array();
        $VbkBuEt41[]=5;
        $VbkBuEt41[]=8;
        $VbkBuEt41[]=11;
        $VbkBuEt41[]=10;
        $VbkBuEt41[]=8;
        $VbkU=is_array($A_____AA_A);
        if ($VbkU) {
            unset($VbktIGT);
            $VbktIGT=$A_____AA_A;
            $AAAAAAA_A=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=User::getInfo($A_____AA_A);
            $AAAAAAA_A=$VbktIGT;
        }
        $VbkU=empty($AAAAAAA_A);
        if ($VbkU) {
            return __json(0,'用户信息错误');
        }
        unset($VbktIGT);
        $VbktIGT=intval($AAAAAAA_A['agent_level']);
        $AAAAAAAA_=$VbktIGT;
        $VbkGT=$AAAAAAA_A['agent_status']!=1;
        $VbkGV=(bool)$VbkGT;
        $VbkGW=!$VbkGV;
        if ($VbkGW) {
            $VbkGU=$AAAAAAAA_<=0;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return __json(0,'不是代理身份');
        }
        unset($VbktIGT);
        $VbktIGT=$A_____AAA_['province'];
        $AAAAAAAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_____AAA_['city'];
        $A_________=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_____AAA_['area'];
        $A________A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_____AAA_['street'];
        $A_______A_=$VbktIGT;
        $VbkzAGT=array();
        $VbkzAGT['uniacid']=UNIACID;
        $VbkzAGT['province']=$AAAAAAAAA;
        $VbkzAGT['level']=$AAAAAAAA_;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_______AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$AAAAAAAAA;
        $A______A__=$VbktIGT;
        $VbkGT=$AAAAAAAA_>=2;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAAAAAA_A['is_deputy_city_agent']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            if (empty($A_________)) {
                return __json(0,'请选择代理区域');
            }
            unset($VbktIGT);
            $VbktIGT=$A_________;
            $A_______AA['city']=$VbktIGT;
            $VbkGT="-" . $A_________;
            $VbkGT=$A______A__ . $VbkGT;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            $A______A__=$VbktIGU;
            $VbknWGU=$A______A__;
        }
        $VbkGT=$AAAAAAAA_>=2;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAAAAAA_A['is_deputy_city_agent']==1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            if (empty($A_________)) {
                return __json(0,'请选择代理区域');
            }
            unset($VbktIGT);
            $VbktIGT=$A_________;
            $A_______AA['city']=$VbktIGT;
            $VbkGT="-" . $A_________;
            $VbkGT=$A______A__ . $VbkGT;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            $A______A__=$VbktIGU;
            $VbknWGU=$A______A__;
        }
        $VbkGT=$AAAAAAAA_>=3;
        if ($VbkGT) {
            if (empty($A________A)) {
                return __json(0,'请选择代理区域');
            }
            unset($VbktIGT);
            $VbktIGT=$A________A;
            $A_______AA['area']=$VbktIGT;
            $VbkGT="-" . $A________A;
            $VbkGT=$A______A__ . $VbkGT;
            unset($VbktIGU);
            $VbktIGU=$VbkGT;
            $A______A__=$VbktIGU;
            $VbknWGU=$A______A__;
        }
        $VbkOiRy224=1333;
        $VbkGT=$AAAAAAAA_==4;
        if ($VbkGT) {
            $VbkOiRy224=$VbkBuEt41[1]*$VbkBuEt41[2];
        }
        $VbkGT=8*14;
        $VbkGU=$VbkGT-24;
        $VbkGV=$VbkOiRy224==$VbkGU;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_agent_log")->where($A_______AA)->find();
        $A______A_A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A_____AAA_['id']);
        $A______AA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_agent_log")->where('id',$A______AA_)->find();
        $A______AAA=$VbktIGT;
        $VbkGT=!empty($A______A_A);
        if ($VbkGT) {
            $VbkGT=$A______A_A['user_id']!=$AAAAAAA_A['id'];
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_user")->where('id',$A______A_A['user_id'])->field("id,is_deputy_city_agent,agent_status,agent_level")->find();
                $A_____A___=$VbktIGT;
                $VbkGT=$A_____A___['agent_status']!=1;
                $VbkGV=(bool)$VbkGT;
                $VbkGW=!$VbkGV;
                if ($VbkGW) {
                    $VbkGU=$A_____A___['agent_level']<=0;
                    $VbkGV=(bool)$VbkGU;
                }
                if ($VbkGV) {
                    Db::name("bbfx_agent_log")->where("id",$A______A_A['id'])->delete();
                    $VbkzAvPGT=array();
                    $VbkzAvPGT["agent_province"]="";
                    $VbkzAvPGT["agent_city"]="";
                    $VbkzAvPGT["agent_area"]="";
                    $VbkzAvPGT["agent_street"]="";
                    Db::name("bbfx_user")->where("id",$A_____A___['id'])->update($VbkzAvPGT);
                    goto L39087;
                }
                $VbkGT=$A_____A___['agent_level']==$AAAAAAA_A['agent_level'];
                $VbkH1=(bool)$VbkGT;
                if ($VbkH1) {
                    $VbkGU=$AAAAAAA_A['is_deputy_city_agent']==1;
                    $VbkGW=(bool)$VbkGU;
                    if ($VbkGW) {
                        $VbkGV=$A_____A___['is_deputy_city_agent']==1;
                        $VbkGW=(bool)$VbkGV;
                    }
                    $VbkH0=(bool)$VbkGW;
                    if (!$VbkH0) {
                        $VbkGX=$AAAAAAA_A['is_deputy_city_agent']!=1;
                        $VbkGZ=(bool)$VbkGX;
                        if ($VbkGZ) {
                            $VbkGY=$A_____A___['is_deputy_city_agent']!=1;
                            $VbkGZ=(bool)$VbkGY;
                        }
                        $VbkH0=(bool)$VbkGZ;
                    }
                    $VbkH1=(bool)$VbkH0;
                }
                if ($VbkH1) {
                    $VbkvPGT=$A______A__ . "已被代理";
                    return __json(0,$VbkvPGT);
                }
                $VbkGT=$A_____A___['agent_level']!=$AAAAAAA_A['agent_level'];
                if(!($VbkGT))goto L39087;
                $VbkzAvPGT=array();
                $VbkzAvPGT["id"]=$A______A_A['id'];
                Db::name("bbfx_agent_log")->where($VbkzAvPGT)->delete();
                goto L39087;
            }
            $VbkGT=$A______A_A['id']!=$A______AA_;
            if(!($VbkGT))goto L39087;
            $VbkvPGT=$A______A__ . "代理区域已重复";
            return __json(0,$VbkvPGT);
        }
        L39087:
        $VbkzAGT=array();
        $VbkzAGT["uniacid"]=UNIACID;
        $VbkzAGT["user_id"]=$AAAAAAA_A['id'];
        $VbkzAGT["province"]=$A_____AAA_['province'];
        $VbkzAGT["city"]=$A_____AAA_['city'];
        $VbkzAGT["area"]=$A_____AAA_['area'];
        $VbkzAGT["level"]=$AAAAAAAA_;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A_____A__A=$VbktIGT;
        $VbkGT=$AAAAAAA_A['agent_level']==2;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$AAAAAAA_A['is_deputy_city_agent']==1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            unset($VbktIGT);
            $VbktIGT=1;
            $A_____A__A['is_deputy_city_agent']=$VbktIGT;
        }
        $VbkGT=!empty($A______AAA);
        if (!($VbkGT)) {
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A______AAA['id'];
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_agent_log")->where($VbkzAvPGT)->update($A_____A__A);
            $A_____A_A_=$VbktIGT;
        } else {
            unset($VbktIGT);
            $VbktIGT=time();
            $A_____A__A['createtime']=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_agent_log")->insert($A_____A__A);
            $A_____A_A_=$VbktIGT;
        }
        if (!($A_____A_A_)) {
            $VbkzAvPGT=array();
            $VbkzAvPGT["uniacid"]=UNIACID;
            $VbkzAvPGT['user_id']=$AAAAAAA_A['id'];
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_agent_log")->where($VbkzAvPGT)->order("id asc")->value("id");
            $A_____A_AA=$VbktIGT;
            $VbkGU=(bool)empty($A_____A__A['province']);
            if (!$VbkGU) {
                $VbkGT=$A_____A_AA==$A______AA_;
                $VbkGU=(bool)$VbkGT;
            }
            if ($VbkGU) {
                $VbkzAGT=array();
                $VbkzAGT['agent_province']=$A_____A__A['province'];
                $VbkzAGT['agent_city']=$A_____A__A['city'];
                $VbkzAGT['agent_area']=$A_____A__A['area'];
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $A_____AA__=$VbktIGT;
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$AAAAAAA_A['id'];
                Db::name("bbfx_user")->where($VbkzAvPGT)->update($A_____AA__);
            }
            return __json(1,'操作成功');
        } else {
            return __json(2,'设置代理区域失败');
        }
        return;
}public static function setAgentCommission($A___AA___A,$A___AA__A_,$A___AA__AA)
{
        $__xend_args=array($A___AA___A,$A___AA__A_,$A___AA__AA)+func_get_args();
        $A___AA___A=$__xend_args[0];
        $A___AA__A_=$__xend_args[1];
        $A___AA__AA=$__xend_args[2];
        global $_W;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A_____AAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_____AAAA['agent_reward'];
        $A____A____=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A_____AAAA['commission_calculation_mode'];
        $A____A___A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT="";
        $A____A__A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT="";
        $A____A__AA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT="";
        $A____A_A__=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT="";
        $A____A_A_A=$VbktIGT;
        $VbkGT=$A_____AAAA['address_type']==1;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=User::getInfo($A___AA___A['user_id']);
            $A____A_AA_=$VbktIGT;
            if (empty($A____A_AA_['ss_region'])) {
                return false;
            }
            unset($VbktIGT);
            $VbktIGT=explode("-",$A____A_AA_['ss_region']);
            $A____A_AAA=$VbktIGT;
            $VbkGT=!empty($A____A_AAA[0]);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=$A____A_AAA[0];
                $A____A__A_=$VbktIGT;
            }
            $VbkGT=!empty($A____A_AAA[1]);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=$A____A_AAA[1];
                $A____A__AA=$VbktIGT;
            }
            $VbkGT=!empty($A____A_AAA[2]);
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=$A____A_AAA[2];
                $A____A_A__=$VbktIGT;
            }
            $VbkGT=!empty($A____A_AAA[3]);
            if(!($VbkGT))goto L45714;
            unset($VbktIGT);
            $VbktIGT=$A____A_AAA[3];
            $A____A_A_A=$VbktIGT;
        } else {
            if ($A___AA___A['is_hexiao']==1) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A___AA___A['store_id'];
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_store")->where($VbkzAvPGT)->find();
                $A____AA___=$VbktIGT;
                if (empty($A____AA___)) {
                    return false;
                }
                unset($VbktIGT);
                $VbktIGT=$A____AA___['province'];
                $A____A__A_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A____AA___['city'];
                $A____A__AA=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=$A____AA___['area'];
                $A____A_A__=$VbktIGT;
                goto L45714;
            }
            unset($VbktIGT);
            $VbktIGT=$A___AA___A['delivery_province'];
            $A____A__A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A___AA___A['delivery_city'];
            $A____A__AA=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A___AA___A['delivery_area'];
            $A____A_A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A___AA___A['delivery_street'];
            $A____A_A_A=$VbktIGT;
        }
        L45714:
        unset($VbktIGT);
        $VbktIGT=intval($A_____AAAA['level']);
        $A____AA__A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A_____AAAA['is_jicha']);
        $A____AA_A_=$VbktIGT;
        $VbkGT=$A____AA__A<=0;
        $VbkGU=(bool)$VbkGT;
        $VbkGX=!$VbkGU;
        if ($VbkGX) {
            $VbkGU=(bool)empty($A____A__A_);
        }
        $VbkGV=(bool)$VbkGU;
        $VbkGW=!$VbkGV;
        if ($VbkGW) {
            $VbkGV=(bool)empty($A____A__AA);
        }
        if ($VbkGV) {
            return false;
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT['a.uniacid']=UNIACID;
        $VbkzAvPGT['a.agent_status']=1;
        $VbkzAvPGT['a.agent_level']=1;
        $VbkzAvPGT['b.province']=$A____A__A_;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_user")->alias("a")->join("bbfx_agent_log b","a.id=b.user_id","LEFT")->where($VbkzAvPGT)->field("a.*")->find();
        $A____AA_AA=$VbktIGT;
        $VbkzAvPGT=array();
        $VbkzAvPGT['a.uniacid']=UNIACID;
        $VbkzAvPGT['a.agent_status']=1;
        $VbkzAvPGT['a.agent_level']=2;
        $VbkzAvPGT['b.province']=$A____A__A_;
        $VbkzAvPGT['b.city']=$A____A__AA;
        $VbkzAvPGT['a.is_deputy_city_agent']=0;
        $VbkzAvPGT['b.is_deputy_city_agent']=0;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_user")->alias("a")->join("bbfx_agent_log b","a.id=b.user_id","LEFT")->where($VbkzAvPGT)->field("a.*")->find();
        $A____AAA__=$VbktIGT;
        $VbkzAvPGT=array();
        $VbkzAvPGT['a.uniacid']=UNIACID;
        $VbkzAvPGT['a.agent_status']=1;
        $VbkzAvPGT['a.agent_level']=2;
        $VbkzAvPGT['b.province']=$A____A__A_;
        $VbkzAvPGT['b.city']=$A____A__AA;
        $VbkzAvPGT['a.is_deputy_city_agent']=1;
        $VbkzAvPGT['b.is_deputy_city_agent']=1;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_user")->alias("a")->join("bbfx_agent_log b","a.id=b.user_id","LEFT")->where($VbkzAvPGT)->field("a.*")->find();
        $A____AAA_A=$VbktIGT;
        $VbkzAvPGT=array();
        $VbkzAvPGT['a.uniacid']=UNIACID;
        $VbkzAvPGT['a.agent_status']=1;
        $VbkzAvPGT['a.agent_level']=3;
        $VbkzAvPGT['b.province']=$A____A__A_;
        $VbkzAvPGT['b.city']=$A____A__AA;
        $VbkzAvPGT['b.area']=$A____A_A__;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_user")->alias("a")->join("bbfx_agent_log b","a.id=b.user_id","LEFT")->where($VbkzAvPGT)->field("a.*")->find();
        $A____AAAA_=$VbktIGT;
        $VbkzAvPGT=array();
        $VbkzAvPGT['a.uniacid']=UNIACID;
        $VbkzAvPGT['a.agent_status']=1;
        $VbkzAvPGT['a.agent_level']=4;
        $VbkzAvPGT['b.province']=$A____A__A_;
        $VbkzAvPGT['b.city']=$A____A__AA;
        $VbkzAvPGT['b.area']=$A____A_A__;
        $VbkzAvPGT['b.street']=$A____A_A_A;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_user")->alias("a")->join("bbfx_agent_log b","a.id=b.user_id","LEFT")->where($VbkzAvPGT)->field("a.*")->find();
        $A____AAAAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=iunserializer($A___AA__AA['agent']);
        $A___A_____=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A___AA__AA['agent_rule']);
        $A___A____A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A___AA__A_['total']);
        $A___A___A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=floatval($A___AA__A_['price']);
        $A___A___AA=$VbktIGT;
        $VbkGT=$A____A___A==1;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=0;
            $A___A____A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=round($A___AA___A['profit_amount'],2);
            $A___A__A__=$VbktIGT;
            $VbkGT=$A___A__A__>0;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=$A___A__A__;
                $A___A___AA=$VbktIGT;
                goto L49943;
            }
            $VbkvPGT=$A___AA___A['price']-$A___AA___A['express_fee'];
            unset($VbktIGU);
            $VbktIGU=round($VbkvPGT,2);
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A___A___AA=$VbktIGT;
            L49943:
            $VbkGT=$A___AA___A['mid']>0;
            if ($VbkGT) {
                if ($A___AA___A['merchant_commission_rate']>0) {
                    $VbkvPGT=$A___AA___A['merchant_commission_rate']/100;
                    $VbkvPGU=$VbkvPGT*$A___A___AA;
                    unset($VbktIGV);
                    $VbktIGV=round($VbkvPGU,2);
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A___A___AA=$VbktIGT;
                    goto L50491;
                }
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A___AA=$VbktIGT;
            }
            L50491:
            $VbkzAvPGT=array();
            $VbkzAvPGT["uniacid"]=UNIACID;
            $VbkzAvPGT["order_id"]=$A___AA___A['id'];
            $VbkzAvPGT["type"]=11;
            unset($VbktIGT);
            $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->find();
            $A___A__A_A=$VbktIGT;
            $VbkGT=!empty($A___A__A_A);
            if(!($VbkGT))goto L50890;
            return false;
        }
        L50890:
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A__AA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A__AAA=$VbktIGT;
        $VbkGT=!empty($A____AAAA_);
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$A____AA__A<=3;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            $VbkGT=$A___A____A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=floatval($A___A_____[3]['level']['money1']);
                $A___A__AAA=$VbktIGT;
                $VbkGT=$A___A__AAA<=0;
                if ($VbkGT) {
                    $VbkGT=floatval($A___A_____[3]['level']['money2'])*$A___A___A_;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A__AAA=$VbktIGT;
                    goto L54664;
                }
                $VbkGT=$A___A__AAA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A__AAA=$VbktIGT;
                goto L54664;
            }
            $VbkGT=$A___A____A==2;
            if ($VbkGT) {
                $VbkvPvPGT='level' . $A____AAAA_['level'];
                unset($VbktIGU);
                $VbktIGU=floatval($A___A_____[3]['grade'][$VbkvPvPGT]['money1']);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A__AAA=$VbktIGT;
                $VbkGT=$A___A__AAA<=0;
                if ($VbkGT) {
                    $VbkvPvPGT='level' . $A____AAAA_['level'];
                    $VbkGU=floatval($A___A_____[3]['grade'][$VbkvPvPGT]['money2'])*$A___A___A_;
                    unset($VbktIGV);
                    $VbktIGV=$VbkGU;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A___A__AAA=$VbktIGT;
                    goto L54664;
                }
                $VbkGT=$A___A__AAA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A__AAA=$VbktIGT;
                goto L54664;
            }
            $VbkGT=$A_____AAAA['agent_rule']==1;
            if ($VbkGT) {
                $VbkGT=$A____A___A==1;
                if ($VbkGT) {
                    $VbkvPvPGT='level_money' . $A____AAAA_['level'];
                    unset($VbktIGU);
                    $VbktIGU=round($A____A____[3][$VbkvPvPGT],2);
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A__AAA=$VbktIGT;
                    goto L53470;
                }
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A__AAA=$VbktIGT;
                L53470:
                $VbkvPvPGT='level' . $A____AAAA_['level'];
                unset($VbktIGU);
                $VbktIGU=round($A____A____[3][$VbkvPvPGT],2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_A___=$VbktIGT;
                $VbkGT=$A___A_A___>0;
                if(!($VbkGT))goto L54664;
                $VbkvPGT=$A___A_A___/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A__AAA=$VbktIGT;
                goto L54664;
            }
            $VbkGT=$A____A___A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=round($A____A____[3]['money1'],2);
                $A___A__AAA=$VbktIGT;
                goto L54260;
            }
            unset($VbktIGT);
            $VbktIGT=0;
            $A___A__AAA=$VbktIGT;
            L54260:
            unset($VbktIGT);
            $VbktIGT=round($A____A____[3]['money'],2);
            $A___A_A___=$VbktIGT;
            $VbkGT=$A___A_A___>0;
            if ($VbkGT) {
                $VbkvPGT=$A___A_A___/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A__AAA=$VbktIGT;
            }
            L54664:
            $VbkGT=$A____AA_A_==1;
            if ($VbkGT) {
                $VbkGT=$A___A__AAA-$A___A__AA_;
                unset($VbktIGU);
                $VbktIGU=$VbkGT;
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A__AAA=$VbktIGT;
                $VbkGT=$A___A__AAA<0;
                if(!($VbkGT))goto L55109;
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A__AAA=$VbktIGT;
            }
            L55109:
            $VbkGT=$A___A__AAA>0;
            if(!($VbkGT))goto L56292;
            $VbkzAGT=array();
            $VbkzAGT["uniacid"]=UNIACID;
            $VbkzAGT["user_id"]=$A____AAAA_['id'];
            $VbkzAGT["order_id"]=$A___AA__A_['order_id'];
            $VbkzAGT["og_id"]=$A___AA__A_['id'];
            $VbkzAGT["goods_id"]=$A___AA__A_['goods_id'];
            $VbkzAGT["xd_uid"]=$A___AA__A_['user_id'];
            $VbkzAGT["money"]=$A___A__AAA;
            $VbkzAGT["type"]=11;
            $VbkzAGT["level"]=$A____AAAA_['level'];
            $VbkzAGT["agent_level"]=3;
            $VbkzAGT["is_daozhang"]=0;
            $VbkzAGT["createtime"]=time();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A___A_A__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=self::is_existenceCommission($A___A_A__A['order_id'],$A___A_A__A['og_id'],$A___A_A__A['type'],$A___A_A__A['agent_level']);
            $A___A_A_A_=$VbktIGT;
            if (empty($A___A_A_A_)) {
                Db::name("bbfx_fenxiao_order")->insert($A___A_A__A);
            }
            self::agentDevelopReward($A____AAAA_['agent_develop_user_id'],3,$A___A__AAA,$A___AA__A_);
        }
        L56292:
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A_A_AA=$VbktIGT;
        $VbkGT=!empty($A____AAA_A);
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$A____AA__A<=2;
            $VbkGV=(bool)$VbkGU;
        }
        $VbkGX=(bool)$VbkGV;
        if ($VbkGX) {
            $VbkGW=$A_____AAAA['is_deputy_city_agent']==1;
            $VbkGX=(bool)$VbkGW;
        }
        if ($VbkGX) {
            $VbkGT=$A___A____A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=floatval($A___A_____[8]['level']['money1']);
                $A___A_A_AA=$VbktIGT;
                $VbkGT=$A___A_A_AA<=0;
                if ($VbkGT) {
                    $VbkGT=floatval($A___A_____[8]['level']['money2'])*$A___A___A_;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_A_AA=$VbktIGT;
                    goto L60153;
                }
                $VbkGT=$A___A_A_AA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_A_AA=$VbktIGT;
                goto L60153;
            }
            $VbkGT=$A___A____A==2;
            if ($VbkGT) {
                $VbkvPvPGT='level' . $A____AAA_A['level'];
                unset($VbktIGU);
                $VbktIGU=floatval($A___A_____[8]['grade'][$VbkvPvPGT]['money1']);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_A_AA=$VbktIGT;
                $VbkGT=$A___A_A_AA<=0;
                if ($VbkGT) {
                    $VbkvPvPGT='level' . $A____AAA_A['level'];
                    $VbkGU=floatval($A___A_____[8]['grade'][$VbkvPvPGT]['money2'])*$A___A___A_;
                    unset($VbktIGV);
                    $VbktIGV=$VbkGU;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A___A_A_AA=$VbktIGT;
                    goto L60153;
                }
                $VbkGT=$A___A_A_AA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_A_AA=$VbktIGT;
                goto L60153;
            }
            $VbkGT=$A_____AAAA['agent_rule']==1;
            if ($VbkGT) {
                $VbkGT=$A____A___A==1;
                if ($VbkGT) {
                    $VbkvPvPGT='level_money' . $A____AAA_A['level'];
                    unset($VbktIGU);
                    $VbktIGU=round($A____A____[8][$VbkvPvPGT],2);
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_A_AA=$VbktIGT;
                    goto L58959;
                }
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_A_AA=$VbktIGT;
                L58959:
                $VbkvPvPGT='level' . $A____AAA_A['level'];
                unset($VbktIGU);
                $VbktIGU=round($A____A____[8][$VbkvPvPGT],2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_AA__=$VbktIGT;
                $VbkGT=$A___A_AA__>0;
                if(!($VbkGT))goto L60153;
                $VbkvPGT=$A___A_AA__/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_A_AA=$VbktIGT;
                goto L60153;
            }
            $VbkGT=$A____A___A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=round($A____A____[8]['money1'],2);
                $A___A_A_AA=$VbktIGT;
                goto L59749;
            }
            unset($VbktIGT);
            $VbktIGT=0;
            $A___A_A_AA=$VbktIGT;
            L59749:
            unset($VbktIGT);
            $VbktIGT=round($A____A____[8]['money'],2);
            $A___A_AA__=$VbktIGT;
            $VbkGT=$A___A_AA__>0;
            if ($VbkGT) {
                $VbkvPGT=$A___A_AA__/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_A_AA=$VbktIGT;
            }
            L60153:
            $VbkGT=$A____AA_A_==1;
            if ($VbkGT) {
                $VbkGT=$A___A_A_AA-$A___A__AAA;
                $VbkGU=$VbkGT-$A___A__AA_;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_A_AA=$VbktIGT;
                $VbkGT=$A___A_A_AA<0;
                if(!($VbkGT))goto L60630;
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_A_AA=$VbktIGT;
            }
            L60630:
            $VbkGT=$A___A_A_AA>0;
            if(!($VbkGT))goto L61813;
            $VbkzAGT=array();
            $VbkzAGT["uniacid"]=UNIACID;
            $VbkzAGT["user_id"]=$A____AAA_A['id'];
            $VbkzAGT["order_id"]=$A___AA__A_['order_id'];
            $VbkzAGT["og_id"]=$A___AA__A_['id'];
            $VbkzAGT["goods_id"]=$A___AA__A_['goods_id'];
            $VbkzAGT["xd_uid"]=$A___AA__A_['user_id'];
            $VbkzAGT["money"]=$A___A_A_AA;
            $VbkzAGT["type"]=11;
            $VbkzAGT["level"]=$A____AAA_A['level'];
            $VbkzAGT["agent_level"]=8;
            $VbkzAGT["is_daozhang"]=0;
            $VbkzAGT["createtime"]=time();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A___A_A__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=self::is_existenceCommission($A___A_A__A['order_id'],$A___A_A__A['og_id'],$A___A_A__A['type'],$A___A_A__A['agent_level']);
            $A___A_A_A_=$VbktIGT;
            if (empty($A___A_A_A_)) {
                Db::name("bbfx_fenxiao_order")->insert($A___A_A__A);
            }
            self::agentDevelopReward($A____AAA_A['agent_develop_user_id'],8,$A___A_A_AA,$A___AA__A_);
        }
        L61813:
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A_AA_A=$VbktIGT;
        $VbkGT=!empty($A____AAA__);
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$A____AA__A<=2;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            $VbkGT=$A___A____A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=floatval($A___A_____[2]['level']['money1']);
                $A___A_AA_A=$VbktIGT;
                $VbkGT=$A___A_AA_A<=0;
                if ($VbkGT) {
                    $VbkGT=floatval($A___A_____[2]['level']['money2'])*$A___A___A_;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_AA_A=$VbktIGT;
                    goto L65521;
                }
                $VbkGT=$A___A_AA_A/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AA_A=$VbktIGT;
                goto L65521;
            }
            $VbkGT=$A___A____A==2;
            if ($VbkGT) {
                $VbkvPvPGT='level' . $A____AAA__['level'];
                unset($VbktIGU);
                $VbktIGU=floatval($A___A_____[2]['grade'][$VbkvPvPGT]['money1']);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_AA_A=$VbktIGT;
                $VbkGT=$A___A_AA_A<=0;
                if ($VbkGT) {
                    $VbkvPvPGT='level' . $A____AAA__['level'];
                    $VbkGU=floatval($A___A_____[2]['grade'][$VbkvPvPGT]['money2'])*$A___A___A_;
                    unset($VbktIGV);
                    $VbktIGV=$VbkGU;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A___A_AA_A=$VbktIGT;
                    goto L65521;
                }
                $VbkGT=$A___A_AA_A/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AA_A=$VbktIGT;
                goto L65521;
            }
            $VbkGT=$A_____AAAA['agent_rule']==1;
            if ($VbkGT) {
                $VbkGT=$A____A___A==1;
                if ($VbkGT) {
                    $VbkvPvPGT='level_money' . $A____AAA__['level'];
                    unset($VbktIGU);
                    $VbktIGU=round($A____A____[2][$VbkvPvPGT],2);
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_AA_A=$VbktIGT;
                    goto L64327;
                }
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_AA_A=$VbktIGT;
                L64327:
                $VbkvPvPGT='level' . $A____AAA__['level'];
                unset($VbktIGU);
                $VbktIGU=round($A____A____[2][$VbkvPvPGT],2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_AAA_=$VbktIGT;
                $VbkGT=$A___A_AAA_>0;
                if(!($VbkGT))goto L65521;
                $VbkvPGT=$A___A_AAA_/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AA_A=$VbktIGT;
                goto L65521;
            }
            $VbkGT=$A____A___A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=round($A____A____[2]['money1'],2);
                $A___A_AA_A=$VbktIGT;
                goto L65117;
            }
            unset($VbktIGT);
            $VbktIGT=0;
            $A___A_AA_A=$VbktIGT;
            L65117:
            unset($VbktIGT);
            $VbktIGT=round($A____A____[2]['money'],2);
            $A___A_AAA_=$VbktIGT;
            $VbkGT=$A___A_AAA_>0;
            if ($VbkGT) {
                $VbkvPGT=$A___A_AAA_/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AA_A=$VbktIGT;
            }
            L65521:
            $VbkGT=$A____AA_A_==1;
            if ($VbkGT) {
                $VbkGT=$A___A_AA_A-$A___A_A_AA;
                $VbkGU=$VbkGT-$A___A__AAA;
                $VbkGV=$VbkGU-$A___A__AA_;
                unset($VbktIGW);
                $VbktIGW=$VbkGV;
                unset($VbktIGT);
                $VbktIGT=$VbktIGW;
                $A___A_AA_A=$VbktIGT;
                $VbkGT=$A___A_AA_A<0;
                if(!($VbkGT))goto L66030;
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_AA_A=$VbktIGT;
            }
            L66030:
            $VbkGT=$A___A_AA_A>0;
            if(!($VbkGT))goto L67213;
            $VbkzAGT=array();
            $VbkzAGT["uniacid"]=UNIACID;
            $VbkzAGT["user_id"]=$A____AAA__['id'];
            $VbkzAGT["order_id"]=$A___AA__A_['order_id'];
            $VbkzAGT["og_id"]=$A___AA__A_['id'];
            $VbkzAGT["goods_id"]=$A___AA__A_['goods_id'];
            $VbkzAGT["xd_uid"]=$A___AA__A_['user_id'];
            $VbkzAGT["money"]=$A___A_AA_A;
            $VbkzAGT["type"]=11;
            $VbkzAGT["level"]=$A____AAA__['level'];
            $VbkzAGT["agent_level"]=2;
            $VbkzAGT["is_daozhang"]=0;
            $VbkzAGT["createtime"]=time();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A___A_A__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=self::is_existenceCommission($A___A_A__A['order_id'],$A___A_A__A['og_id'],$A___A_A__A['type'],$A___A_A__A['agent_level']);
            $A___A_A_A_=$VbktIGT;
            if (empty($A___A_A_A_)) {
                Db::name("bbfx_fenxiao_order")->insert($A___A_A__A);
            }
            self::agentDevelopReward($A____AAA__['agent_develop_user_id'],2,$A___A_AA_A,$A___AA__A_);
        }
        L67213:
        unset($VbktIGT);
        $VbktIGT=0;
        $A___A_AAAA=$VbktIGT;
        $VbkGT=!empty($A____AA_AA);
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$A____AA__A==1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            $VbkGT=$A___A____A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=floatval($A___A_____[1]['level']['money1']);
                $A___A_AAAA=$VbktIGT;
                $VbkGT=$A___A_AAAA<=0;
                if ($VbkGT) {
                    $VbkGT=floatval($A___A_____[1]['level']['money2'])*$A___A___A_;
                    unset($VbktIGU);
                    $VbktIGU=$VbkGT;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_AAAA=$VbktIGT;
                    goto L70921;
                }
                $VbkGT=$A___A_AAAA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AAAA=$VbktIGT;
                goto L70921;
            }
            $VbkGT=$A___A____A==2;
            if ($VbkGT) {
                $VbkvPvPGT='level' . $A____AA_AA['level'];
                unset($VbktIGU);
                $VbktIGU=floatval($A___A_____[1]['grade'][$VbkvPvPGT]['money1']);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___A_AAAA=$VbktIGT;
                $VbkGT=$A___A_AAAA<=0;
                if ($VbkGT) {
                    $VbkvPvPGT='level' . $A____AA_AA['level'];
                    $VbkGU=floatval($A___A_____[1]['grade'][$VbkvPvPGT]['money2'])*$A___A___A_;
                    unset($VbktIGV);
                    $VbktIGV=$VbkGU;
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGV;
                    $A___A_AAAA=$VbktIGT;
                    goto L70921;
                }
                $VbkGT=$A___A_AAAA/100;
                $VbkGU=$VbkGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=$VbkGU;
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AAAA=$VbktIGT;
                goto L70921;
            }
            $VbkGT=$A_____AAAA['agent_rule']==1;
            if ($VbkGT) {
                $VbkGT=$A____A___A==1;
                if ($VbkGT) {
                    $VbkvPvPGT='level_money' . $A____AA_AA['level'];
                    unset($VbktIGU);
                    $VbktIGU=round($A____A____[1][$VbkvPvPGT],2);
                    unset($VbktIGT);
                    $VbktIGT=$VbktIGU;
                    $A___A_AAAA=$VbktIGT;
                    goto L69727;
                }
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_AAAA=$VbktIGT;
                L69727:
                $VbkvPvPGT='level' . $A____AA_AA['level'];
                unset($VbktIGU);
                $VbktIGU=round($A____A____[1][$VbkvPvPGT],2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGU;
                $A___AA____=$VbktIGT;
                $VbkGT=$A___AA____>0;
                if(!($VbkGT))goto L70921;
                $VbkvPGT=$A___AA____/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AAAA=$VbktIGT;
                goto L70921;
            }
            $VbkGT=$A____A___A==1;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=round($A____A____[1]['money1'],2);
                $A___A_AAAA=$VbktIGT;
                goto L70517;
            }
            unset($VbktIGT);
            $VbktIGT=0;
            $A___A_AAAA=$VbktIGT;
            L70517:
            unset($VbktIGT);
            $VbktIGT=round($A____A____[1]['money'],2);
            $A___AA____=$VbktIGT;
            $VbkGT=$A___AA____>0;
            if ($VbkGT) {
                $VbkvPGT=$A___AA____/100;
                $VbkvPGU=$VbkvPGT*$A___A___AA;
                unset($VbktIGV);
                $VbktIGV=round($VbkvPGU,2);
                unset($VbktIGT);
                $VbktIGT=$VbktIGV;
                $A___A_AAAA=$VbktIGT;
            }
            L70921:
            $VbkGT=$A____AA_A_==1;
            if ($VbkGT) {
                $VbkGT=$A___A_AAAA-$A___A_AA_A;
                $VbkGU=$VbkGT-$A___A_A_AA;
                $VbkGV=$VbkGU-$A___A__AAA;
                $VbkGW=$VbkGV-$A___A__AA_;
                unset($VbktIGX);
                $VbktIGX=$VbkGW;
                unset($VbktIGT);
                $VbktIGT=$VbktIGX;
                $A___A_AAAA=$VbktIGT;
                $VbkGT=$A___A_AAAA<0;
                if(!($VbkGT))goto L71462;
                unset($VbktIGT);
                $VbktIGT=0;
                $A___A_AAAA=$VbktIGT;
            }
            L71462:
            $VbkGT=$A___A_AAAA>0;
            if(!($VbkGT))goto L72645;
            $VbkzAGT=array();
            $VbkzAGT["uniacid"]=UNIACID;
            $VbkzAGT["user_id"]=$A____AA_AA['id'];
            $VbkzAGT["order_id"]=$A___AA__A_['order_id'];
            $VbkzAGT["og_id"]=$A___AA__A_['id'];
            $VbkzAGT["goods_id"]=$A___AA__A_['goods_id'];
            $VbkzAGT["xd_uid"]=$A___AA__A_['user_id'];
            $VbkzAGT["money"]=$A___A_AAAA;
            $VbkzAGT["type"]=11;
            $VbkzAGT["level"]=$A____AA_AA['level'];
            $VbkzAGT["agent_level"]=1;
            $VbkzAGT["is_daozhang"]=0;
            $VbkzAGT["createtime"]=time();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A___A_A__A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=self::is_existenceCommission($A___A_A__A['order_id'],$A___A_A__A['og_id'],$A___A_A__A['type'],$A___A_A__A['agent_level']);
            $A___A_A_A_=$VbktIGT;
            if (empty($A___A_A_A_)) {
                Db::name("bbfx_fenxiao_order")->insert($A___A_A__A);
            }
            self::agentDevelopReward($A____AA_AA['agent_develop_user_id'],1,$A___A_AAAA,$A___AA__A_);
        }
        L72645:
        return;
}public static function agentDevelopReward($A___AAAA__,$A___AAAA_A,$A___AAAAA_,$A___AAAAAA)
{
        $__xend_args=array($A___AAAA__,$A___AAAA_A,$A___AAAAA_,$A___AAAAAA)+func_get_args();
        $A___AAAA__=$__xend_args[0];
        $A___AAAA_A=$__xend_args[1];
        $A___AAAAA_=$__xend_args[2];
        $A___AAAAAA=$__xend_args[3];
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A___AA_A__=$VbktIGT;
        $VbkGT=$A___AA_A__['status']!=1;
        if ($VbkGT) {
            return __json(0,'未开启功能');
        }
        unset($VbktIGT);
        $VbktIGT=$A___AA_A__['agent_develop_reward'];
        $A___AA_A_A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=0;
        $A___AAAAA_=$VbktIGT;
        $VbkU=empty($A___AA_A_A);
        if ($VbkU) {
            $VbkvPvPGT='money' . $A___AAAA_A;
            unset($VbktIGU);
            $VbktIGU=round($A___AA_A_A[$VbkvPvPGT],2);
            unset($VbktIGT);
            $VbktIGT=$VbktIGU;
            $A___AAAAA_=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=User::getInfo($A___AAAA__);
        $A___AA_AA_=$VbktIGT;
        $VbkU=empty($A___AA_AA_);
        if ($VbkU) {
            return __json(0,'发展人信息错误');
        }
        $VbkGT=$A___AA_AA_['is_distributor']!=1;
        $VbkGV=(bool)$VbkGT;
        if (!$VbkGV) {
            $VbkGU=$A___AA_AA_['distributor_status']!=1;
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            return __json(0,'发展人不是分销商');
        }
        unset($VbktIGT);
        $VbktIGT=iunserializer($A___AAAAAA['goods_info']);
        $A___AA_AAA=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=iunserializer($A___AA_AAA['plugin']);
        $A___AAA___=$VbktIGT;
        $VbkGT=$A___AAA___['agent']['develop_reward']['independent_rule']==1;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$A___AAA___['agent']['develop_reward'];
            $A___AAA__A=$VbktIGT;
            $VbkvPvPGT='money' . $A___AAAA_A;
            $VbkvPvPGU=$VbkvPvPGT . '_rate';
            $VbkGV=round($A___AAA__A[$VbkvPvPGU],2)*max(1,$A___AAAAAA['total']);
            unset($VbktIGW);
            $VbktIGW=$VbkGV;
            unset($VbktIGT);
            $VbktIGT=$VbktIGW;
            $A___AAAAA_=$VbktIGT;
            $VbkGT=$A___AAAAA_<=0;
            if(!($VbkGT))goto L76132;
            $VbkvPvPvPGT='money' . $A___AAAA_A;
            $VbkvPGU=round($A___AAA__A[$VbkvPvPvPGT],2)/100;
            $VbkvPGV=$VbkvPGU*$A___AAAAAA['price'];
            unset($VbktIGW);
            $VbktIGW=round($VbkvPGV,2);
            unset($VbktIGT);
            $VbktIGT=$VbktIGW;
            $A___AAAAA_=$VbktIGT;
        }
        L76132:
        unset($VbktIGT);
        $VbktIGT=round($A___AAAAA_,2);
        $A___AAAAA_=$VbktIGT;
        $VbkGT=$A___AAAAA_>0;
        if ($VbkGT) {
            $VbkzAGT=array();
            $VbkzAGT["uniacid"]=UNIACID;
            $VbkzAGT["user_id"]=$A___AA_AA_['id'];
            $VbkzAGT["order_id"]=$A___AAAAAA['order_id'];
            $VbkzAGT["og_id"]=$A___AAAAAA['id'];
            $VbkzAGT["goods_id"]=$A___AAAAAA['goods_id'];
            $VbkzAGT["xd_uid"]=$A___AAAAAA['user_id'];
            $VbkzAGT["money"]=$A___AAAAA_;
            $VbkzAGT["type"]=50;
            $VbkzAGT["level"]=$A___AA_AA_['level'];
            $VbkzAGT["agent_level"]=$A___AAAA_A;
            $VbkzAGT["is_daozhang"]=0;
            $VbkzAGT["createtime"]=time();
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A___AAA_A_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=self::is_existenceCommission($A___AAA_A_['order_id'],$A___AAA_A_['og_id'],$A___AAA_A_['type'],$A___AAA_A_['agent_level']);
            $A___AAA_AA=$VbktIGT;
            $VbkU=empty($A___AAA_AA);
            if(!($VbkU))goto L77445;
            Db::name("bbfx_fenxiao_order")->insert($A___AAA_A_);
        }
        L77445:
        return __json(1,'操作成功');
}public static function setJiesuanCommission($A__A__A___)
{
        $__xend_args=array($A__A__A___)+func_get_args();
        $A__A__A___=$__xend_args[0];
        $VbkBuEt44=array();
        $VbkBuEt44[]=9;
        $VbkBuEt44[]=2;
        $VbkBuEt44[]=20;
        $VbkBuEt44[]=4;
        $VbkBuEt44[]=2;
        global $_W;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A__A______=$VbktIGT;
        $VbkGT=$A__A______['status']!=1;
        if ($VbkGT) {
            return false;
        }
        $VbkzAvPGT=array();
        $VbkzAvPGT['id']=$A__A__A___;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGT)->find();
        $A__A_____A=$VbktIGT;
        $VbkGT=$A__A______['commission_received_type']==1;
        if (!($VbkGT)) {
            $VbkzAvPGT=array();
            $VbkzAvPGT[]=1;
            $VbkzAvPGT[]=2;
            $VbkzAvPGT[]=3;
            $VbkGT=!in_array($A__A_____A['status'],$VbkzAvPGT);
            if(!($VbkGT))goto L79238;
            return false;
        } else {
            $VbkGT=$A__A_____A['status']!=3;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__A_____A['status']>0;
                $VbkGV=(bool)$VbkGU;
            }
            if(!($VbkGV))goto L79238;
            return false;
        }
        L79238:
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='>';
        $VbkzAvPvPGT[]=0;
        $VbkzAvPvPvPGU=array();
        $VbkzAvPvPvPGU[]=11;
        $VbkzAvPvPvPGU[]=50;
        $VbkzAvPvPGV=array();
        $VbkzAvPvPGV[]='in';
        $VbkzAvPvPGV[]=$VbkzAvPvPvPGU;
        $VbkzAvPGW=array();
        $VbkzAvPGW['uniacid']=UNIACID;
        $VbkzAvPGW['user_id']=$VbkzAvPvPGT;
        $VbkzAvPGW['type']=$VbkzAvPvPGV;
        $VbkzAvPGW['status']=1;
        $VbkzAvPGW['is_daozhang']=0;
        $VbkzAvPGW['order_id']=$A__A_____A['id'];
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($VbkzAvPGW)->select();
        $A__A____A_=$VbktIGT;
        $VbkU=empty($A__A____A_);
        if ($VbkU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=\app\common\model\bbfxshop\ContributeVadded::jiesuanCommission($A__A____A_);
        $A__A____AA=$VbktIGT;
        $VbkGT=$A__A____AA['code']==1;
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$A__A____AA['data'];
            $A__A____A_=$VbktIGT;
            $VbkU=empty($A__A____A_);
            if(!($VbkU))goto L80769;
            return false;
        }
        L80769:
        unset($VbkEc1);
        $VbkEc1=array();
        foreach($A__A____A_ as $A__A___A__=>$A__A___A_A){$VbkEc1[$A__A___A__]=$A__A___A_A;};
        $Vbk1i=0;
        L80916:
        $VbkGT=$Vbk1i<count($VbkEc1);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=array_keys($VbkEc1);
            $A__A___A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$A__A___A__[$Vbk1i];
            $A__A___A__=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=$VbkEc1[$A__A___A__];
            $A__A___A_A=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT="代理佣金";
            $A__A___AA_=$VbktIGT;
            $VbkOiRy436=8015;
            $VbkGT=$A__A___A_A['agent_level']==1;
            if ($VbkGT) {
                $VbkOiRy436=$VbkBuEt44[3]*$VbkBuEt44[1];
                goto L82916;
            }
            $VbkGT=$A__A___A_A['agent_level']==2;
            if ($VbkGT) {
                $VbkOiRy436=$VbkBuEt44[2]*$VbkBuEt44[3];
                goto L82916;
            }
            $VbkGT=$A__A___A_A['agent_level']==8;
            if ($VbkGT) {
                $VbkOiRy436=$VbkBuEt44[4]*$VbkBuEt44[1];
                goto L82916;
            }
            $VbkGT=$A__A___A_A['agent_level']==3;
            if ($VbkGT) {
                $VbkOiRy436=$VbkBuEt44[4]*$VbkBuEt44[2];
                goto L82916;
            }
            $VbkGT=$A__A___A_A['agent_level']==4;
            if ($VbkGT) {
                $VbkOiRy436=$VbkBuEt44[3]*$VbkBuEt44[4];
                $VbkOiRy436=7221+$VbkOiRy436;
            }
            L82916:
            $VbkGT=9*12;
            $VbkGU=$VbkGT+7121;
            $VbkGV=$VbkOiRy436==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT="街道代理佣金";
                $A__A___AA_=$VbktIGT;
                goto L84619;
            }
            $VbkGT=13*19;
            $VbkGU=$VbkGT-239;
            $VbkGV=$VbkOiRy436==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT="省级代理佣金";
                $A__A___AA_=$VbktIGT;
                goto L84619;
            }
            $VbkGT=16*6;
            $VbkGU=$VbkGT-16;
            $VbkGV=$VbkOiRy436==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT="城市代理佣金";
                $A__A___AA_=$VbktIGT;
                goto L84619;
            }
            $VbkGT=8*7;
            $VbkGU=$VbkGT-52;
            $VbkGV=$VbkOiRy436==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT="副级城市代理佣金";
                $A__A___AA_=$VbktIGT;
                goto L84619;
            }
            $VbkGT=2*20;
            $VbkGU=$VbkGT-0;
            $VbkGV=$VbkOiRy436==$VbkGU;
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT="区县代理佣金";
                $A__A___AA_=$VbktIGT;
            }
            L84619:
            unset($VbktIGT);
            $VbktIGT=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A__A___A_A['user_id'],$A__A___A_A['money'],$A__A___A_A['type'],$A__A___AA_,$A__A___A_A);
            $A__A___AAA=$VbktIGT;
            $VbkGT=!empty($A__A___AAA);
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['id']=$A__A___A_A['id'];
                $VbkzAvPGU=array();
                $VbkzAvPGU['is_daozhang']=1;
                $VbkzAvPGU['dztime']=time();
                Db::name("bbfx_fenxiao_order")->where($VbkzAvPGT)->update($VbkzAvPGU);
            }
            $Vbk1i=$Vbk1i+1;
            goto L80916;
        }
        return true;
}public static function becomeAgent($A__A_AA_AA)
{
        $__xend_args=array($A__A_AA_AA)+func_get_args();
        $A__A_AA_AA=$__xend_args[0];
        $VbkBuEt45=array();
        $VbkBuEt45[]=20;
        $VbkBuEt45[]=8;
        $VbkBuEt45[]=8;
        $VbkBuEt45[]=20;
        $VbkBuEt45[]=11;
        global $_W;
        unset($VbktIGT);
        $VbktIGT=self::getSet();
        $A__A__A__A=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A__A__A__A['level']);
        $A__A__A_A_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=User::getInfo($A__A_AA_AA);
        $A__A__A_AA=$VbktIGT;
        $VbkGU=(bool)empty($A__A__A_AA);
        if ($VbkGU) {
            $VbkGT=$A__A__A_A_>0;
            $VbkGU=(bool)$VbkGT;
        }
        if ($VbkGU) {
            return false;
        }
        unset($VbktIGT);
        $VbktIGT=intval($A__A__A_AA['agent_level']);
        $A__A__AA__=$VbktIGT;
        $VbkGT=$A__A__AA__==1;
        if ($VbkGT) {
            return false;
        }
        $VbkzAGT=array();
        $VbkzAGT[]=3;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A__A__AA_A=$VbktIGT;
        $VbkGT=$A__A__A__A['become_order_type']==1;
        if ($VbkGT) {
            $VbkzAGT=array();
            $VbkzAGT[]=1;
            $VbkzAGT[]=2;
            $VbkzAGT[]=3;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A__A__AA_A=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=$A__A__AA__;
        $A__A__AAA_=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=$A__A__A_AA['is_deputy_city_agent'];
        $A__A__AAAA=$VbktIGT;
        $VbkOiRy606=8010;
        $VbkGT=$A__A__A__A['become_agent']==1;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=!empty($A__A__A__A['become_goods']);
            $VbkGV=(bool)$VbkGU;
        }
        if ($VbkGV) {
            $VbkOiRy606=$VbkBuEt45[4]*$VbkBuEt45[4];
            goto L88221;
        }
        $VbkGT=$A__A__A__A['become_agent']==2;
        if ($VbkGT) {
            $VbkOiRy606=$VbkBuEt45[3]*$VbkBuEt45[0];
            goto L88221;
        }
        $VbkGT=$A__A__A__A['become_agent']==3;
        if ($VbkGT) {
            $VbkOiRy606=$VbkBuEt45[2]*$VbkBuEt45[3];
        }
        L88221:
        $VbkGT=5*12;
        $VbkGU=$VbkGT+100;
        $VbkGV=$VbkOiRy606==$VbkGU;
        if ($VbkGV) {
            $VbkGT=$A__A__AAA_==0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__A__A_A_<=4;
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=self::becomeSinglePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][4]);
                $A__A_A_A__=$VbktIGT;
                $VbkGT=!empty($A__A_A_A__);
                if(!($VbkGT))goto L88978;
                unset($VbktIGT);
                $VbktIGT=4;
                $A__A__AAA_=$VbktIGT;
            }
            L88978:
            $VbkGT=$A__A__AAA_>3;
            $VbkGV=(bool)$VbkGT;
            $VbkGY=!$VbkGV;
            if ($VbkGY) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=3;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                unset($VbktIGT);
                $VbktIGT=self::becomeSinglePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][3]);
                $A__A_A_A_A=$VbktIGT;
                $VbkGT=!empty($A__A_A_A_A);
                if(!($VbkGT))goto L89808;
                unset($VbktIGT);
                $VbktIGT=3;
                $A__A__AAA_=$VbktIGT;
            }
            L89808:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            $VbkH0=!$VbkGV;
            if ($VbkH0) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=2;
                $VbkGX=(bool)$VbkGW;
            }
            $VbkGZ=(bool)$VbkGX;
            if ($VbkGZ) {
                $VbkGY=$A__A__A__A['is_deputy_city_agent']==1;
                $VbkGZ=(bool)$VbkGY;
            }
            if ($VbkGZ) {
                unset($VbktIGT);
                $VbktIGT=self::becomeSinglePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][8]);
                $A__A_A_AA_=$VbktIGT;
                $VbkGT=!empty($A__A_A_AA_);
                if(!($VbkGT))goto L90893;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=1;
                $A__A__AAAA=$VbktIGT;
            }
            L90893:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            if (!$VbkGV) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGZ=(bool)$VbkGV;
            if (!$VbkGZ) {
                $VbkGW=$A__A__AAA_==2;
                $VbkGY=(bool)$VbkGW;
                if ($VbkGY) {
                    $VbkGX=$A__A__AAAA==1;
                    $VbkGY=(bool)$VbkGX;
                }
                $VbkGZ=(bool)$VbkGY;
            }
            $VbkH1=(bool)$VbkGZ;
            if ($VbkH1) {
                $VbkH0=$A__A__A_A_<=2;
                $VbkH1=(bool)$VbkH0;
            }
            if ($VbkH1) {
                unset($VbktIGT);
                $VbktIGT=self::becomeSinglePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][2]);
                $A__A_A_AA_=$VbktIGT;
                $VbkGT=!empty($A__A_A_AA_);
                if(!($VbkGT))goto L92140;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=0;
                $A__A__AAAA=$VbktIGT;
            }
            L92140:
            $VbkGT=$A__A__A_A_==1;
            if(!($VbkGT))goto L101452;
            unset($VbktIGT);
            $VbktIGT=self::becomeSinglePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][1]);
            $A__A_A_AAA=$VbktIGT;
            if(!($A__A_A_AAA))goto L101452;
            unset($VbktIGT);
            $VbktIGT=1;
            $A__A__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=0;
            $A__A__AAAA=$VbktIGT;
            goto L101452;
        }
        $VbkGT=16*2;
        $VbkGU=$VbkGT+89;
        $VbkGV=$VbkOiRy606==$VbkGU;
        if ($VbkGV) {
            $VbkGT=$A__A__AAA_==0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__A__A_A_<=4;
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=self::becomeGoods($A__A__A_AA['id'],$A__A__A__A['become_goods'][4],$A__A__AA_A);
                $A__A_A____=$VbktIGT;
                $VbkGT=!empty($A__A_A____);
                if(!($VbkGT))goto L93404;
                unset($VbktIGT);
                $VbktIGT=4;
                $A__A__AAA_=$VbktIGT;
            }
            L93404:
            $VbkGT=$A__A__AAA_>3;
            $VbkGV=(bool)$VbkGT;
            $VbkGY=!$VbkGV;
            if ($VbkGY) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=3;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                unset($VbktIGT);
                $VbktIGT=self::becomeGoods($A__A__A_AA['id'],$A__A__A__A['become_goods'][3],$A__A__AA_A);
                $A__A_A___A=$VbktIGT;
                $VbkGT=!empty($A__A_A___A);
                if(!($VbkGT))goto L94211;
                unset($VbktIGT);
                $VbktIGT=3;
                $A__A__AAA_=$VbktIGT;
            }
            L94211:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            $VbkH0=!$VbkGV;
            if ($VbkH0) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=2;
                $VbkGX=(bool)$VbkGW;
            }
            $VbkGZ=(bool)$VbkGX;
            if ($VbkGZ) {
                $VbkGY=$A__A__A__A['is_deputy_city_agent']==1;
                $VbkGZ=(bool)$VbkGY;
            }
            if ($VbkGZ) {
                unset($VbktIGT);
                $VbktIGT=self::becomeGoods($A__A__A_AA['id'],$A__A__A__A['become_goods'][8],$A__A__AA_A);
                $A__A_A__A_=$VbktIGT;
                $VbkGT=!empty($A__A_A__A_);
                if(!($VbkGT))goto L95273;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=1;
                $A__A__AAAA=$VbktIGT;
            }
            L95273:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            if (!$VbkGV) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGZ=(bool)$VbkGV;
            if (!$VbkGZ) {
                $VbkGW=$A__A__AAA_==2;
                $VbkGY=(bool)$VbkGW;
                if ($VbkGY) {
                    $VbkGX=$A__A__AAAA==1;
                    $VbkGY=(bool)$VbkGX;
                }
                $VbkGZ=(bool)$VbkGY;
            }
            $VbkH1=(bool)$VbkGZ;
            if ($VbkH1) {
                $VbkH0=$A__A__A_A_<=2;
                $VbkH1=(bool)$VbkH0;
            }
            if ($VbkH1) {
                unset($VbktIGT);
                $VbktIGT=self::becomeGoods($A__A__A_AA['id'],$A__A__A__A['become_goods'][2],$A__A__AA_A);
                $A__A_A__A_=$VbktIGT;
                $VbkGT=!empty($A__A_A__A_);
                if(!($VbkGT))goto L96497;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=0;
                $A__A__AAAA=$VbktIGT;
            }
            L96497:
            $VbkGT=$A__A__A_A_==1;
            if(!($VbkGT))goto L101452;
            unset($VbktIGT);
            $VbktIGT=self::becomeGoods($A__A__A_AA['id'],$A__A__A__A['become_goods'][1],$A__A__AA_A);
            $A__A_A__AA=$VbktIGT;
            $VbkGT=!empty($A__A_A__AA);
            if(!($VbkGT))goto L101452;
            unset($VbktIGT);
            $VbktIGT=1;
            $A__A__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=0;
            $A__A__AAAA=$VbktIGT;
            goto L101452;
        }
        $VbkGT=20*2;
        $VbkGU=$VbkGT+360;
        $VbkGV=$VbkOiRy606==$VbkGU;
        if ($VbkGV) {
            $VbkGT=$A__A__AAA_==0;
            $VbkGV=(bool)$VbkGT;
            if ($VbkGV) {
                $VbkGU=$A__A__A_A_<=4;
                $VbkGV=(bool)$VbkGU;
            }
            if ($VbkGV) {
                unset($VbktIGT);
                $VbktIGT=self::becomePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][4]);
                $A__A_A_A__=$VbktIGT;
                $VbkGT=!empty($A__A_A_A__);
                if(!($VbkGT))goto L97783;
                unset($VbktIGT);
                $VbktIGT=4;
                $A__A__AAA_=$VbktIGT;
            }
            L97783:
            $VbkGT=$A__A__AAA_>3;
            $VbkGV=(bool)$VbkGT;
            $VbkGY=!$VbkGV;
            if ($VbkGY) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=3;
                $VbkGX=(bool)$VbkGW;
            }
            if ($VbkGX) {
                unset($VbktIGT);
                $VbktIGT=self::becomePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][3]);
                $A__A_A_A_A=$VbktIGT;
                $VbkGT=!empty($A__A_A_A_A);
                if(!($VbkGT))goto L98607;
                unset($VbktIGT);
                $VbktIGT=3;
                $A__A__AAA_=$VbktIGT;
            }
            L98607:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            $VbkH0=!$VbkGV;
            if ($VbkH0) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGX=(bool)$VbkGV;
            if ($VbkGX) {
                $VbkGW=$A__A__A_A_<=2;
                $VbkGX=(bool)$VbkGW;
            }
            $VbkGZ=(bool)$VbkGX;
            if ($VbkGZ) {
                $VbkGY=$A__A__A__A['is_deputy_city_agent']==1;
                $VbkGZ=(bool)$VbkGY;
            }
            if ($VbkGZ) {
                unset($VbktIGT);
                $VbktIGT=self::becomePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][8]);
                $A__A_A_AA_=$VbktIGT;
                $VbkGT=!empty($A__A_A_AA_);
                if(!($VbkGT))goto L99686;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=1;
                $A__A__AAAA=$VbktIGT;
            }
            L99686:
            $VbkGT=$A__A__AAA_>2;
            $VbkGV=(bool)$VbkGT;
            if (!$VbkGV) {
                $VbkGU=$A__A__AAA_==0;
                $VbkGV=(bool)$VbkGU;
            }
            $VbkGZ=(bool)$VbkGV;
            if (!$VbkGZ) {
                $VbkGW=$A__A__AAA_==2;
                $VbkGY=(bool)$VbkGW;
                if ($VbkGY) {
                    $VbkGX=$A__A__AAAA==1;
                    $VbkGY=(bool)$VbkGX;
                }
                $VbkGZ=(bool)$VbkGY;
            }
            $VbkH1=(bool)$VbkGZ;
            if ($VbkH1) {
                $VbkH0=$A__A__A_A_<=2;
                $VbkH1=(bool)$VbkH0;
            }
            if ($VbkH1) {
                unset($VbktIGT);
                $VbktIGT=self::becomePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][2]);
                $A__A_A_AA_=$VbktIGT;
                $VbkGT=!empty($A__A_A_AA_);
                if(!($VbkGT))goto L100927;
                unset($VbktIGT);
                $VbktIGT=2;
                $A__A__AAA_=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT=0;
                $A__A__AAAA=$VbktIGT;
            }
            L100927:
            $VbkGT=$A__A__A_A_==1;
            if(!($VbkGT))goto L101452;
            unset($VbktIGT);
            $VbktIGT=self::becomePurchaseMoney($A__A__A_AA['id'],$A__A__AA_A,$A__A__A__A['become_purchase_money'][1]);
            $A__A_A_AAA=$VbktIGT;
            if(!($A__A_A_AAA))goto L101452;
            unset($VbktIGT);
            $VbktIGT=1;
            $A__A__AAA_=$VbktIGT;
            unset($VbktIGT);
            $VbktIGT=0;
            $A__A__AAAA=$VbktIGT;
        }
        L101452:
        $VbkGT=$A__A__AAA_!=$A__A__AA__;
        $VbkGV=(bool)$VbkGT;
        if ($VbkGV) {
            $VbkGU=$A__A__AAA_>0;
            $VbkGV=(bool)$VbkGU;
        }
        $VbkH1=(bool)$VbkGV;
        if ($VbkH1) {
            $VbkGW=$A__A__AA__==0;
            $VbkH0=(bool)$VbkGW;
            if (!$VbkH0) {
                $VbkGX=$A__A__AA__>0;
                $VbkGZ=(bool)$VbkGX;
                if ($VbkGZ) {
                    $VbkGY=$A__A__AAA_<$A__A__AA__;
                    $VbkGZ=(bool)$VbkGY;
                }
                $VbkH0=(bool)$VbkGZ;
            }
            $VbkH1=(bool)$VbkH0;
        }
        if ($VbkH1) {
            $VbkzAGT=array();
            $VbkzAGT['agent_level']=$A__A__AAA_;
            $VbkzAGT['agent_status']=1;
            $VbkzAGT['is_deputy_city_agent']=$A__A__AAAA;
            unset($VbktIGT);
            $VbktIGT=$VbkzAGT;
            $A__A_AA___=$VbktIGT;
            $VbkGT=$A__A__AA__==0;
            if ($VbkGT) {
                unset($VbktIGT);
                $VbktIGT=time();
                $A__A_AA___['become_agent_time']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_province']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_city']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_area']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_street']=$VbktIGT;
                goto L104694;
            }
            $VbkGT=!empty($A__A__A_AA['agent_province']);
            if ($VbkGT) {
                $VbkzAGT=array();
                $VbkzAGT['uniacid']=UNIACID;
                $VbkzAGT['agent_level']=$A__A__AAA_;
                $VbkzAGT['is_deputy_city_agent']=$A__A__AAAA;
                $VbkzAGT['agent_province']=$A__A__A_AA['agent_province'];
                unset($VbktIGT);
                $VbktIGT=$VbkzAGT;
                $A__A_AA__A=$VbktIGT;
                $VbkGT=$A__A__AAA_>=2;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=$A__A__A_AA['agent_city'];
                    $A__A_AA__A['agent_city']=$VbktIGT;
                }
                $VbkGT=$A__A__AAA_>=3;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=$A__A__A_AA['agent_area'];
                    $A__A_AA__A['agent_area']=$VbktIGT;
                }
                $VbkGT=$A__A__AAA_>=4;
                if ($VbkGT) {
                    unset($VbktIGT);
                    $VbktIGT=$A__A__A_AA['agent_street'];
                    $A__A_AA__A['agent_street']=$VbktIGT;
                }
                unset($VbktIGT);
                $VbktIGT=Db::name("bbfx_user")->where($A__A_AA__A)->find();
                $A__A_AA_A_=$VbktIGT;
                $VbkGT=!empty($A__A_AA_A_);
                if(!($VbkGT))goto L104694;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_province']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_city']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_area']=$VbktIGT;
                unset($VbktIGT);
                $VbktIGT="";
                $A__A_AA___['agent_street']=$VbktIGT;
            }
            L104694:
            $VbkzAvPGT=array();
            $VbkzAvPGT['id']=$A__A__A_AA['id'];
            Db::name("bbfx_user")->where($VbkzAvPGT)->update($A__A_AA___);
            $VbkzAvPvPGT=array();
            $VbkzAvPvPGT[]='<>';
            $VbkzAvPvPGT[]=$A__A__AAA_;
            $VbkzAvPGU=array();
            $VbkzAvPGU['uniacid']=UNIACID;
            $VbkzAvPGU['level']=$VbkzAvPvPGT;
            $VbkzAvPGU['user_id']=$A__A__A_AA['id'];
            Db::name("bbfx_agent_log")->where($VbkzAvPGU)->delete();
            $VbkGT=$A__A__AAA_==2;
            if(!($VbkGT))goto L105860;
            $VbkGT=$A__A__AAAA==1;
            if ($VbkGT) {
                $VbkzAvPGT=array();
                $VbkzAvPGT['uniacid']=UNIACID;
                $VbkzAvPGT['level']=$A__A__AAA_;
                $VbkzAvPGT['is_deputy_city_agent']=0;
                $VbkzAvPGT['user_id']=$A__A__A_AA['id'];
                Db::name("bbfx_agent_log")->where($VbkzAvPGT)->delete();
                goto L105860;
            }
            $VbkzAvPGT=array();
            $VbkzAvPGT['uniacid']=UNIACID;
            $VbkzAvPGT['level']=$A__A__AAA_;
            $VbkzAvPGT['is_deputy_city_agent']=1;
            $VbkzAvPGT['user_id']=$A__A__A_AA['id'];
            Db::name("bbfx_agent_log")->where($VbkzAvPGT)->delete();
        }
        L105860:
        return;
}public static function becomeGoods($A__A_AAA_A,$A__A_AAAA_,$A__A_AAAAA)
{
        $__xend_args=array($A__A_AAA_A,$A__A_AAAA_,$A__A_AAAAA)+func_get_args();
        $A__A_AAA_A=$__xend_args[0];
        $A__A_AAAA_=$__xend_args[1];
        $A__A_AAAAA=$__xend_args[2];
        global $_W;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='in';
        $VbkzAvPvPGT[]=$A__A_AAAAA;
        $VbkzAvPvPGU=array();
        $VbkzAvPvPGU[]='in';
        $VbkzAvPvPGU[]=$A__A_AAAA_;
        $VbkzAvPGV=array();
        $VbkzAvPGV["o.uniacid"]=UNIACID;
        $VbkzAvPGV["o.user_id"]=$A__A_AAA_A;
        $VbkzAvPGV['o.status']=$VbkzAvPvPGT;
        $VbkzAvPGV['og.goods_id']=$VbkzAvPvPGU;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($VbkzAvPGV)->find();
        $A__A_AAA__=$VbktIGT;
        return $A__A_AAA__;
}public static function becomePurchaseMoney($A__AA____A,$A__AA___A_,$A__AA___AA)
{
        $__xend_args=array($A__AA____A,$A__AA___A_,$A__AA___AA)+func_get_args();
        $A__AA____A=$__xend_args[0];
        $A__AA___A_=$__xend_args[1];
        $A__AA___AA=$__xend_args[2];
        global $_W;
        unset($VbktIGT);
        $VbktIGT=floatval($A__AA___AA);
        $A__AA___AA=$VbktIGT;
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='in';
        $VbkzAvPvPGT[]=$A__AA___A_;
        $VbkzAvPGU=array();
        $VbkzAvPGU['o.user_id']=$A__AA____A;
        $VbkzAvPGU['o.status']=$VbkzAvPvPGT;
        unset($VbktIGT);
        $VbktIGT=Order::getAchievement($VbkzAvPGU);
        $A__AA_____=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=floatval($A__AA_____);
        $A__AA_____=$VbktIGT;
        $VbkGT=$A__AA_____>=$A__AA___AA;
        if (!($VbkGT)) {
            return true;
        } else {
            return false;
        }
        return;
}public static function becomeSinglePurchaseMoney($A__AA__A_A,$A__AA__AA_,$A__AA__AAA)
{
        $__xend_args=array($A__AA__A_A,$A__AA__AA_,$A__AA__AAA)+func_get_args();
        $A__AA__A_A=$__xend_args[0];
        $A__AA__AA_=$__xend_args[1];
        $A__AA__AAA=$__xend_args[2];
        global $_W;
        unset($VbktIGT);
        $VbktIGT=floatval($A__AA__AAA);
        $A__AA__AAA=$VbktIGT;
        $VbkGT=$A__AA__AAA<=0;
        if ($VbkGT) {
            return false;
        }
        $VbkzAvPvPGT=array();
        $VbkzAvPvPGT[]='in';
        $VbkzAvPvPGT[]=$A__AA__AA_;
        $VbkzAvPvPGU=array();
        $VbkzAvPvPGU[]='>=';
        $VbkzAvPvPGU[]=$A__AA__AAA;
        $VbkzAvPGV=array();
        $VbkzAvPGV["uniacid"]=UNIACID;
        $VbkzAvPGV["user_id"]=$A__AA__A_A;
        $VbkzAvPGV["status"]=$VbkzAvPvPGT;
        $VbkzAvPGV['price']=$VbkzAvPvPGU;
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_order")->where($VbkzAvPGV)->count();
        $A__AA__A__=$VbktIGT;
        unset($VbktIGT);
        $VbktIGT=intval($A__AA__A__);
        $A__AA__A__=$VbktIGT;
        $VbkGT=$A__AA__A__>=1;
        if ($VbkGT) {
            return true;
        } else {
            return false;
        }
        return;
}public static function is_existenceCommission($A__AA_A_A_,$A__AA_A_AA,$A__AA_AA__,$A__AA_AA_A,$A__AA_AAA_=0,$A__AA_AAAA=0)
{
        $__xend_args=array($A__AA_A_A_,$A__AA_A_AA,$A__AA_AA__,$A__AA_AA_A,$A__AA_AAA_,$A__AA_AAAA)+func_get_args();
        $A__AA_A_A_=$__xend_args[0];
        $A__AA_A_AA=$__xend_args[1];
        $A__AA_AA__=$__xend_args[2];
        $A__AA_AA_A=$__xend_args[3];
        $A__AA_AAA_=$__xend_args[4];
        $A__AA_AAAA=$__xend_args[5];
        global $_W;
        $VbkzAGT=array();
        $VbkzAGT["uniacid"]=UNIACID;
        $VbkzAGT["order_id"]=$A__AA_A_A_;
        $VbkzAGT["og_id"]=$A__AA_A_AA;
        $VbkzAGT["type"]=$A__AA_AA__;
        $VbkzAGT["agent_level"]=$A__AA_AA_A;
        unset($VbktIGT);
        $VbktIGT=$VbkzAGT;
        $A__AA_A___=$VbktIGT;
        $VbkGT=!empty($A__AA_AAA_);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$A__AA_AAA_;
            $A__AA_A___['user_id']=$VbktIGT;
        }
        $VbkGT=!empty($A__AA_AAAA);
        if ($VbkGT) {
            unset($VbktIGT);
            $VbktIGT=$A__AA_AAAA;
            $A__AA_A___['level']=$VbktIGT;
        }
        unset($VbktIGT);
        $VbktIGT=Db::name("bbfx_fenxiao_order")->where($A__AA_A___)->find();
        $A__AA_A__A=$VbktIGT;
        $VbkU=empty($A__AA_A__A);
        if (!($VbkU)) {
            return false;
        } else {
            return true;
        }
        return;
}
}
