<?php
// decompiled from Apabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Apabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $AA___AA__AA=$OcxtII5;
        if (empty($AA___AA__AA)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA___AA__AA=$OcxtII5;
        }
        if (!in_array('apabonus',(array)$AA___AA__AA['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        unset($OcxtII5);
        $OcxtII5=$AA___AA__AA['fenxiao']['selfbuy_achievement'];
        $AA___AA__AA['apabonus']['selfbuy_achievement']=$OcxtII5;
        return ($AA___AA__AA['apabonus'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        self::jiesuan();
        return;
}public static function jiesuan()
{
        $__xend_args=array()+func_get_args();
        $OcxBuEt134=array();
        $OcxBuEt134[]=6;
        $OcxBuEt134[]=11;
        $OcxBuEt134[]=10;
        $OcxBuEt134[]=17;
        $OcxBuEt134[]=17;
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if ($OcxGiWq) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[9]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[9]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[9]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=9;
        $GLOBALS["Ox9250"]="OcxTex9";
        $GLOBALS["Ox9658"]="0xT_____1";
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA___AA_A__=$OcxtII5;
        $OcxI5=$AA___AA_A__['status']!=1;
        if ($OcxI5) {
            $OcxI5=new \Exception('功能未开启');
            $OcxTex9=$OcxI5;
            goto L32586;
        }
        unset($OcxtII5);
        $OcxtII5=$AA___AA_A__['rule'];
        $AA___AA_A_A=$OcxtII5;
        $OcxU=empty($AA___AA_A_A);
        if ($OcxU) {
            $OcxI5=new \Exception('未配置分红规则');
            $OcxTex9=$OcxI5;
            goto L32586;
        }
        $OcxI5=$AA___AA_A__['jiesuan_day']!=intval(date('d'));
        if ($OcxI5) {
            $OcxI5=new \Exception('未到结算日期');
            $OcxTex9=$OcxI5;
            goto L32586;
        }
        $OcxOiRy15=4926;
        $OcxI5=$AA___AA_A__['achievement_jisuan']==2;
        if ($OcxI5) {
            $OcxOiRy15=$OcxBuEt134[1]*$OcxBuEt134[1];
            goto L4112;
        }
        $OcxI5=$AA___AA_A__['achievement_jisuan']==3;
        if ($OcxI5) {
            $OcxOiRy15=$OcxBuEt134[3]*$OcxBuEt134[2];
            goto L4112;
        }
        $OcxOiRy15=$OcxBuEt134[2]*$OcxBuEt134[2];
        L4112:
        $OcxI5=18*15;
        $OcxI6=$OcxI5-149;
        $OcxI7=$OcxOiRy15==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5[]='4';
            $OcxzAvPI5[]='7';
            $OcxzAvPI5[]='10';
            $OcxzAvPI5[]='1';
            $OcxI5=!in_array(date('m'),$OcxzAvPI5);
            if ($OcxI5) {
                $OcxI5=new \Exception('未到结算月份');
                $OcxTex9=$OcxI5;
                goto L32586;
            }
            $OcxvPI5=date('Y-m-01 00:00:00') . " -3 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA___AA_AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
            $AA___AA_AAA=$OcxtII5;
            goto L5860;
        }
        $OcxI5=13*8;
        $OcxI6=$OcxI5+66;
        $OcxI7=$OcxOiRy15==$OcxI6;
        if ($OcxI7) {
            $OcxI5=date('m')!=1;
            if ($OcxI5) {
                $OcxI5=new \Exception('未到结算月份');
                $OcxTex9=$OcxI5;
                goto L32586;
            }
            $OcxvPI5=date('Y-m-01 00:00:00') . " -12 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA___AA_AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
            $AA___AA_AAA=$OcxtII5;
            goto L5860;
        }
        $OcxI5=8*16;
        $OcxI6=$OcxI5-28;
        $OcxI7=$OcxOiRy15==$OcxI6;
        if ($OcxI7) {
            $OcxvPI5=date('Y-m-01 00:00:00') . " -1 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA___AA_AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
            $AA___AA_AAA=$OcxtII5;
        }
        L5860:
        unset($OcxtII5);
        $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
        $AA___AAA___=$OcxtII5;
        $OcxvPvPvPI5='%apabonus_' . $AA___AA_A__['achievement_jisuan'];
        $OcxvPvPvPI6=$OcxvPvPvPI5 . '%';
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='like';
        $OcxzAvPvPI5[]=$OcxvPvPvPI6;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='>';
        $OcxzAvPvPI6[]=$AA___AAA___;
        $OcxzAvPI7=array();
        $OcxzAvPI7['uniacid']=UNIACID;
        $OcxzAvPI7['type']=55;
        $OcxzAvPI7['extend']=$OcxzAvPvPI5;
        $OcxzAvPI7['createtime']=$OcxzAvPvPI6;
        unset($OcxtII7);
        $OcxtII7=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI7)->find();
        $AA___AAA__A=$OcxtII7;
        $OcxI5=!empty($AA___AAA__A);
        if ($OcxI5) {
            $OcxI5=new \Exception('已结算分红');
            $OcxTex9=$OcxI5;
            goto L32586;
        }
        unset($OcxtII5);
        $OcxtII5=$AA___AA_A__['remove_daqu'];
        $AA___AAA_A_=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA___AA_A_A as $AA___AAA_AA=>$AA___AAAA__){$OcxEc1[$AA___AAA_AA]=$AA___AAAA__;};
        $Ocx1i=0;
        L7137:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA___AAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA___AAA_AA[$Ocx1i];
            $AA___AAA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA___AAA_AA];
            $AA___AAAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=round($AA___AAAA__['reward_rate'],2);
            $AA___AAAA_A=$OcxtII5;
            $OcxI5=$AA___AAAA_A<=0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5['uniacid']=UNIACID;
                $OcxzAI5['status']=1;
                $OcxzAI5['is_distributor']=1;
                $OcxzAI5['distributor_status']=1;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA___AAAAA_=$OcxtII5;
                $OcxI5=!empty($AA___AAAA__['user']);
                if ($OcxI5) {
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA___AAAA__['user'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA___AAAAA_['id']=$OcxtII5;
                }
                $OcxI5=!empty($AA___AAAA__['level']);
                if ($OcxI5) {
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA___AAAA__['level'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA___AAAAA_['level']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($AA___AAAAA_)->field("id,level")->select();
                $AA___AAAAAA=$OcxtII5;
                $OcxOiRy25=4929;
                $OcxU=empty($AA___AAAAAA);
                if ($OcxU) {
                    $OcxOiRy25=$OcxBuEt134[1]*$OcxBuEt134[3];
                }
                $OcxI5=2*17;
                $OcxI6=$OcxI5+153;
                $OcxI7=$OcxOiRy25==$OcxI6;
                if(!($OcxI7))goto L10642;
                goto L30961;
                L10642:
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA__A______=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $AA__A_____A=$OcxtII5;
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($AA___AAAAAA as $AA__A____A_){$OcxEc2[]=$AA__A____A_;};
                $Ocx2i=0;
                L10932:
                $OcxI5=$Ocx2i<count($OcxEc2);
                if ($OcxI5) {
                    $Ocx2Key=array_keys($OcxEc2);
                    $Ocx2Key=$Ocx2Key[$Ocx2i];
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc2[$Ocx2Key];
                    $AA__A____A_=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=FenxiaoUser::getAllDown($AA__A____A_['id']);
                    $AA__A____AA=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]=-1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__A___A__=$OcxtII5;
                    $OcxI5=!empty($AA__A____AA);
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__A____AA['ids'];
                        $AA__A___A__=$OcxtII5;
                    }
                    $OcxI5=$AA___AA_A__['selfbuy_achievement']==1;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__A____A_['id'];
                        $AA__A___A__[]=$OcxtII5;
                    }
                    $OcxzAvPvPI5=array();
                    $OcxzAvPvPI5[]=-1;
                    $OcxzAvPvPI5[]=2;
                    $OcxzAvPI6=array();
                    $OcxzAvPI6[]='in';
                    $OcxzAvPI6[]=$OcxzAvPvPI5;
                    $OcxzAI7=array();
                    $OcxzAI7['o.uniacid']=UNIACID;
                    $OcxzAI7['o.is_pay']=1;
                    $OcxzAI7['o.refund_status']=$OcxzAvPI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI7;
                    $AA__A___A_A=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA__A___A__;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__A___A_A['o.user_id']=$OcxtII5;
                    $OcxzAvPI5=array();
                    $OcxzAvPI5[]=$AA___AA_AA_;
                    $OcxzAvPI5[]=$AA___AA_AAA;
                    $OcxzAI6=array();
                    $OcxzAI6[]='between';
                    $OcxzAI6[]=$OcxzAvPI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI6;
                    $AA__A___A_A['o.createtime']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AA__A___A_A)->sum("og.apabonus_money");
                    $AA__A___AA_=$OcxtII5;
                    $OcxI5=$AA__A___AA_<=0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=0;
                        $AA__A___AAA=$OcxtII5;
                        $OcxI5=$AA___AAA_A_==1;
                        if ($OcxI5) {
                            $OcxzAvPI5=array();
                            $OcxzAvPI5['uniacid']=UNIACID;
                            $OcxzAvPI5['sup_uid']=$AA__A____A_['id'];
                            $OcxzAvPI5['status']=1;
                            unset($OcxtII5);
                            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
                            $AA__A__A___=$OcxtII5;
                            $OcxI5=!empty($AA__A__A___);
                            if(!($OcxI5))goto L20605;
                            unset($OcxEc3);
                            $OcxEc3=array();
                            foreach($AA__A__A___ as $AA__A__A__A){$OcxEc3[]=$AA__A__A__A;};
                            $Ocx3i=0;
                            L17002:
                            $OcxI5=$Ocx3i<count($OcxEc3);
                            if ($OcxI5) {
                                $Ocx3Key=array_keys($OcxEc3);
                                $Ocx3Key=$Ocx3Key[$Ocx3i];
                                unset($OcxtII5);
                                $OcxtII5=$OcxEc3[$Ocx3Key];
                                $AA__A__A__A=$OcxtII5;
                                unset($OcxtII5);
                                $OcxtII5=FenxiaoUser::getAllDown($AA__A__A__A['id']);
                                $AA__A____AA=$OcxtII5;
                                $OcxzAI5=array();
                                $OcxzAI5[]=-1;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI5;
                                $AA__A__A_A_=$OcxtII5;
                                $OcxI5=!empty($AA__A____AA);
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__A____AA['ids'];
                                    $AA__A__A_A_=$OcxtII5;
                                }
                                $OcxI5=$AA___AA_A__['selfbuy_achievement']==1;
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__A__A__A['id'];
                                    $AA__A__A_A_[]=$OcxtII5;
                                }
                                $OcxzAvPvPI5=array();
                                $OcxzAvPvPI5[]=-1;
                                $OcxzAvPvPI5[]=2;
                                $OcxzAvPI6=array();
                                $OcxzAvPI6[]='in';
                                $OcxzAvPI6[]=$OcxzAvPvPI5;
                                $OcxzAI7=array();
                                $OcxzAI7['o.uniacid']=UNIACID;
                                $OcxzAI7['o.is_pay']=1;
                                $OcxzAI7['o.refund_status']=$OcxzAvPI6;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI7;
                                $AA__A___A_A=$OcxtII5;
                                $OcxzAI5=array();
                                $OcxzAI5[]='in';
                                $OcxzAI5[]=$AA__A__A_A_;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI5;
                                $AA__A___A_A['o.user_id']=$OcxtII5;
                                $OcxzAvPI5=array();
                                $OcxzAvPI5[]=$AA___AA_AA_;
                                $OcxzAvPI5[]=$AA___AA_AAA;
                                $OcxzAI6=array();
                                $OcxzAI6[]='between';
                                $OcxzAI6[]=$OcxzAvPI5;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI6;
                                $AA__A___A_A['o.createtime']=$OcxtII5;
                                unset($OcxtII5);
                                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AA__A___A_A)->sum("og.apabonus_money");
                                $AA__A__A_AA=$OcxtII5;
                                $OcxI5=$AA__A__A_AA>$AA__A___AAA;
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__A__A_AA;
                                    $AA__A___AAA=$OcxtII5;
                                }
                                $Ocx3i=$Ocx3i+1;
                                goto L17002;
                            }
                            $OcxvPvPI5=$AA__A___AA_-$AA__A___AAA;
                            unset($OcxtII6);
                            $OcxtII6=max(0,round($OcxvPvPI5,2));
                            unset($OcxtII5);
                            $OcxtII5=$OcxtII6;
                            $AA__A___AA_=$OcxtII5;
                        }
                        L20605:
                        $OcxI5=$AA__A_____A+$AA__A___AA_;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $AA__A_____A=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$AA__A___AA_;
                        $AA__A____A_['achievement_money']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$AA__A___AAA;
                        $AA__A____A_['daqu_achievement']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$AA__A____A_;
                        $AA__A______[]=$OcxtII5;
                    }
                    $Ocx2i=$Ocx2i+1;
                    goto L10932;
                }
                $OcxOiRy93=4922;
                $OcxI6=(bool)empty($AA__A______);
                $OcxI7=!$OcxI6;
                if ($OcxI7) {
                    $OcxI5=$AA__A_____A<=0;
                    $OcxI6=(bool)$OcxI5;
                }
                if ($OcxI6) {
                    $OcxOiRy93=$OcxBuEt134[4]*$OcxBuEt134[1];
                }
                $OcxI5=11*15;
                $OcxI6=$OcxI5+22;
                $OcxI7=$OcxOiRy93==$OcxI6;
                if(!($OcxI7))goto L21923;
                goto L30961;
                L21923:
                $OcxvPI5=$AA___AAAA_A/100;
                $OcxvPI6=$AA__A_____A*$OcxvPI5;
                unset($OcxtII7);
                $OcxtII7=round($OcxvPI6,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $AA__A__AA__=$OcxtII5;
                $OcxOiRy95=4930;
                $OcxI5=$AA__A__AA__<=0;
                if ($OcxI5) {
                    $OcxOiRy95=$OcxBuEt134[2]*$OcxBuEt134[0];
                }
                $OcxI5=10*8;
                $OcxI6=$OcxI5-20;
                $OcxI7=$OcxOiRy95==$OcxI6;
                if(!($OcxI7))goto L22664;
                goto L30961;
                L22664:
                unset($OcxEc4);
                $OcxEc4=array();
                foreach($AA__A______ as $AA__A____A_){$OcxEc4[]=$AA__A____A_;};
                $Ocx4i=0;
                L22790:
                $OcxI5=$Ocx4i<count($OcxEc4);
                $OcxOiRy143=4921;
                if ($OcxI5) {
                    $OcxOiRy143=$OcxBuEt134[1]*$OcxBuEt134[0];
                }
                $OcxI5=9*11;
                $OcxI6=$OcxI5-33;
                $OcxI7=$OcxOiRy143==$OcxI6;
                if(!($OcxI7))goto L30961;
                $Ocx4Key=array_keys($OcxEc4);
                $Ocx4Key=$Ocx4Key[$Ocx4i];
                unset($OcxtII5);
                $OcxtII5=$OcxEc4[$Ocx4Key];
                $AA__A____A_=$OcxtII5;
                $OcxvPI5=$AA__A____A_['achievement_money']/$AA__A_____A;
                $OcxvPI6=$OcxvPI5*$AA__A__AA__;
                unset($OcxtII7);
                $OcxtII7=round($OcxvPI6,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $AA__A__AA_A=$OcxtII5;
                $OcxI5=$AA__A__AA_A<=0;
                if ($OcxI5) {
                    $OcxvPI5='apabonus_' . $AA___AA_A__['achievement_jisuan'];
                    $OcxvPI6=$OcxvPI5 . '_';
                    $OcxvPI7=$OcxvPI6 . $AA___AAA_AA;
                    $OcxzAI5=array();
                    $OcxzAI5["uniacid"]=UNIACID;
                    $OcxzAI5["user_id"]=$AA__A____A_['id'];
                    $OcxzAI5["order_id"]=0;
                    $OcxzAI5["og_id"]=0;
                    $OcxzAI5["goods_id"]=0;
                    $OcxzAI5["xd_uid"]=0;
                    $OcxzAI5["money"]=$AA__A__AA_A;
                    $OcxzAI5["type"]=55;
                    $OcxzAI5["level"]=0;
                    $OcxzAI5["status"]=1;
                    $OcxzAI5["is_daozhang"]=1;
                    $OcxzAI5['extend']=$OcxvPI7;
                    $OcxzAI5["dztime"]=time();
                    $OcxzAI5["createtime"]=time();
                    unset($OcxtII8);
                    $OcxtII8=$OcxzAI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII8;
                    $AA__A__AAA_=$OcxtII5;
                    $OcxzAvPvPI5=array();
                    $OcxzAvPvPI5[]='>';
                    $OcxzAvPvPI5[]=$AA___AAA___;
                    $OcxzAvPI6=array();
                    $OcxzAvPI6['uniacid']=$AA__A__AAA_['uniacid'];
                    $OcxzAvPI6["user_id"]=$AA__A__AAA_['user_id'];
                    $OcxzAvPI6['type']=$AA__A__AAA_['type'];
                    $OcxzAvPI6['extend']=$AA__A__AAA_['extend'];
                    $OcxzAvPI6['createtime']=$OcxzAvPvPI5;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI6)->find();
                    $AA__A__AAAA=$OcxtII5;
                    $OcxOiRy111=4922;
                    $OcxU=empty($AA__A__AAAA);
                    if ($OcxU) {
                        $OcxOiRy111=$OcxBuEt134[0]*$OcxBuEt134[2];
                    }
                    $OcxI5=3*3;
                    $OcxI6=$OcxI5+51;
                    $OcxI7=$OcxOiRy111==$OcxI6;
                    if(!($OcxI7))goto L30915;
                    $OcxGiWq=isset($GLOBALS["Ox6070"]);
                    if ($OcxGiWq) {
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox6070"];
                        $Ox4215[209]=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox9250"];
                        $Ox9591[209]=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$GLOBALS["Ox9658"];
                        $Ox3350[209]=$OcxtII5;
                        goto L27331;
                    }
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox4215[209]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox9591[209]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=null;
                    $Ox3350[209]=$OcxtII5;
                    L27331:
                    unset($OcxtII5);
                    $OcxtII5=1;
                    $Ox5140=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=209;
                    $GLOBALS["Ox6070"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5="OcxTex5y";
                    $GLOBALS["Ox9250"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5="0xT_____0";
                    $GLOBALS["Ox9658"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($AA__A__AAA_);
                    $AA__A_A____=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$AA__A__AAA_;
                    $AA__A__AAAA=$OcxtII5;
                    if ($AA__A_A____) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__A_A____;
                        $AA__A__AAAA['id']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=Fenxiao::getTypeText($AA__A__AAAA['type']);
                        $AA__A_A___A=$OcxtII5;
                        if (empty($AA__A_A___A)) {
                            unset($OcxtII5);
                            $OcxtII5="佣金结算";
                            $AA__A_A___A=$OcxtII5;
                        }
                        \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA__A__AAAA['user_id'],$AA__A__AAAA['money'],$AA__A__AAAA['type'],$AA__A_A___A,$AA__A__AAAA);
                    }
                    unset($Ox5140);
                    unset($OcxtII5);
                    $OcxtII5=$Ox4215[209];
                    $GLOBALS["Ox6070"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$Ox9591[209];
                    $GLOBALS["Ox9250"]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$Ox3350[209];
                    $GLOBALS["Ox9658"]=$OcxtII5;
                    $OcxU=isset($OcxTrx5y);
                    if ($OcxU) {
                        $OcxTex9=$OcxTrx5y;
                        goto L32586;
                    }
                    $OcxU=isset($OcxTex5y);
                    if(!($OcxU))goto L30915;
                    $OcxTex5yx=1;
                    $OcxTex9=$OcxTex5y;
                    goto L32586;
                }
                L30915:
                $Ocx4i=$Ocx4i+1;
                goto L22790;
            }
            L30961:
            $Ocx1i=$Ocx1i+1;
            goto L7137;
        }
        $OcxvPvPvPI5='%apabonus_' . $AA___AA_A__['achievement_jisuan'];
        $OcxvPvPvPI6=$OcxvPvPvPI5 . '%';
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='like';
        $OcxzAvPvPI5[]=$OcxvPvPvPI6;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]='>';
        $OcxzAvPvPI6[]=$AA___AAA___;
        $OcxzAvPI7=array();
        $OcxzAvPI7['uniacid']=UNIACID;
        $OcxzAvPI7['type']=55;
        $OcxzAvPI7['extend']=$OcxzAvPvPI5;
        $OcxzAvPI7['createtime']=$OcxzAvPvPI6;
        unset($OcxtII7);
        $OcxtII7=Db::name("bbfx_fenxiao_order")->where($OcxzAvPI7)->find();
        $AA___AAA__A=$OcxtII7;
        $OcxOiRy267=4923;
        $OcxU=empty($AA___AAA__A);
        if ($OcxU) {
            $OcxOiRy267=$OcxBuEt134[2]*$OcxBuEt134[2];
        }
        $OcxI5=13*16;
        $OcxI6=$OcxI5-108;
        $OcxI7=$OcxOiRy267==$OcxI6;
        if(!($OcxI7))goto L33249;
        $OcxvPI5='apabonus_' . $AA___AA_A__['achievement_jisuan'];
        $OcxvPI6=$OcxvPI5 . '_';
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=UNIACID;
        $OcxzAI5["user_id"]=0;
        $OcxzAI5["order_id"]=0;
        $OcxzAI5["og_id"]=0;
        $OcxzAI5["goods_id"]=0;
        $OcxzAI5["xd_uid"]=0;
        $OcxzAI5["money"]=0;
        $OcxzAI5["type"]=55;
        $OcxzAI5["level"]=0;
        $OcxzAI5["status"]=1;
        $OcxzAI5["is_daozhang"]=1;
        $OcxzAI5['extend']=$OcxvPI6;
        $OcxzAI5["dztime"]=time();
        $OcxzAI5["createtime"]=time();
        unset($OcxtII7);
        $OcxtII7=$OcxzAI5;
        unset($OcxtII5);
        $OcxtII5=$OcxtII7;
        $AA__A__AAA_=$OcxtII5;
        Db::name("bbfx_fenxiao_order")->insertGetId($AA__A__AAA_);
        goto L33249;
        L32586:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $OcxI5=$OcxTex9 instanceof \Exception;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=$OcxTex9;
            $AA__A_A__A_=$OcxtII5;
            unset($OcxTex9);
            addFileLog("apab111",$AA__A_A__A_->getMessage());
            $OcxRtx9=__json(0,$AA__A_A__A_->getMessage());
            $OcxRtx9x=1;
        }
        L33249:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $OcxU=isset($OcxRtx9x);
        if ($OcxU) {
            return $OcxRtx9;
        }
        $OcxU=isset($OcxTrx9);
        if ($OcxU) {
            throw $OcxTrx9;
        }
        $OcxU=isset($OcxTex9);
        if ($OcxU) {
            $OcxTex9x=1;
            throw $OcxTex9;
        }
        return __json(1,'操作成功');
}public static function getWaitIncome($AA__AA_AAA_)
{
        $__xend_args=array($AA__AA_AAA_)+func_get_args();
        $AA__AA_AAA_=$__xend_args[0];
        $OcxBuEt135=array();
        $OcxBuEt135[]=8;
        $OcxBuEt135[]=16;
        $OcxBuEt135[]=5;
        $OcxBuEt135[]=15;
        $OcxBuEt135[]=18;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA__A_A__AA=$OcxtII5;
        $OcxI5=$AA__A_A__AA['status']!=1;
        if ($OcxI5) {
            return 0;
        }
        unset($OcxtII5);
        $OcxtII5=$AA__A_A__AA['rule'];
        $AA__A_A_A__=$OcxtII5;
        if (empty($AA__A_A_A__)) {
            return 0;
        }
        $OcxOiRy284=5850;
        $OcxI5=$AA__A_A__AA['achievement_jisuan']==2;
        if ($OcxI5) {
            $OcxOiRy284=$OcxBuEt135[4]*$OcxBuEt135[4];
            goto L35232;
        }
        $OcxI5=$AA__A_A__AA['achievement_jisuan']==3;
        if ($OcxI5) {
            $OcxOiRy284=$OcxBuEt135[1]*$OcxBuEt135[0];
            goto L35232;
        }
        $OcxOiRy284=$OcxBuEt135[0]*$OcxBuEt135[2];
        L35232:
        $OcxI5=13*12;
        $OcxI6=$OcxI5+168;
        $OcxI7=$OcxOiRy284==$OcxI6;
        if ($OcxI7) {
            $OcxI5=date("m")%3;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA__A_A_A_A=$OcxtII5;
            $OcxI5=$AA__A_A_A_A==0;
            if ($OcxI5) {
                $OcxvPI5=date('Y-m-01 00:00:00') . " -2 month";
                unset($OcxtII6);
                $OcxtII6=strtotime($OcxvPI5);
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA__A_A_AA_=$OcxtII5;
                goto L36184;
            }
            $OcxI5=$AA__A_A_A_A==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
                $AA__A_A_AA_=$OcxtII5;
                goto L36184;
            }
            $OcxvPI5=date('Y-m-01 00:00:00') . " -1 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA__A_A_AA_=$OcxtII5;
            L36184:
            $OcxvPI5=date('Y-m-01 00:00:00',$AA__A_A_AA_) . " +3 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA__A_A_AAA=$OcxtII5;
            goto L37208;
        }
        $OcxI5=12*9;
        $OcxI6=$OcxI5+20;
        $OcxI7=$OcxOiRy284==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=strtotime(date('Y-01-01 00:00:00'));
            $AA__A_A_AA_=$OcxtII5;
            $OcxvPI5=date('Y-01-01 00:00:00') . " +12 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA__A_A_AAA=$OcxtII5;
            goto L37208;
        }
        $OcxI5=5*8;
        $OcxI6=$OcxI5-0;
        $OcxI7=$OcxOiRy284==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=strtotime(date('Y-m-01 00:00:00'));
            $AA__A_A_AA_=$OcxtII5;
            $OcxvPI5=date('Y-m-01 00:00:00') . " +1 month";
            unset($OcxtII6);
            $OcxtII6=strtotime($OcxvPI5);
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA__A_A_AAA=$OcxtII5;
        }
        L37208:
        unset($OcxtII5);
        $OcxtII5=$AA__A_A__AA['remove_daqu'];
        $AA__A_AA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $AA__A_AA__A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA__A_A_A__ as $AA__A_AA_A_=>$AA__A_AA_AA){$OcxEc1[$AA__A_AA_A_]=$AA__A_AA_AA;};
        $Ocx1i=0;
        L37520:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA__A_AA_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA__A_AA_A_[$Ocx1i];
            $AA__A_AA_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA__A_AA_A_];
            $AA__A_AA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=round($AA__A_AA_AA['reward_rate'],2);
            $AA__A_AAA__=$OcxtII5;
            $OcxI5=$AA__A_AAA__<=0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5['uniacid']=UNIACID;
                $OcxzAI5['status']=1;
                $OcxzAI5['is_distributor']=1;
                $OcxzAI5['distributor_status']=1;
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA__A_AAA_A=$OcxtII5;
                $OcxI5=!empty($AA__A_AA_AA['user']);
                if ($OcxI5) {
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA__A_AA_AA['user'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__A_AAA_A['id']=$OcxtII5;
                }
                $OcxI5=!empty($AA__A_AA_AA['level']);
                if ($OcxI5) {
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA__A_AA_AA['level'];
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__A_AAA_A['level']=$OcxtII5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user")->where($AA__A_AAA_A)->field("id,level")->select();
                $AA__A_AAAA_=$OcxtII5;
                $OcxOiRy292=5850;
                if (empty($AA__A_AAAA_)) {
                    $OcxOiRy292=$OcxBuEt135[2]*$OcxBuEt135[0];
                }
                $OcxI5=20*10;
                $OcxI6=$OcxI5-160;
                $OcxI7=$OcxOiRy292==$OcxI6;
                if(!($OcxI7))goto L41038;
                goto L54624;
                L41038:
                unset($OcxtII5);
                $OcxtII5=array_column($AA__A_AAAA_,'id');
                $AA__A_AAAAA=$OcxtII5;
                $OcxOiRy294=5850;
                $OcxI5=!in_array($AA__AA_AAA_,$AA__A_AAAAA);
                if ($OcxI5) {
                    $OcxOiRy294=$OcxBuEt135[0]*$OcxBuEt135[4];
                }
                $OcxI5=14*13;
                $OcxI6=$OcxI5-38;
                $OcxI7=$OcxOiRy294==$OcxI6;
                if(!($OcxI7))goto L41703;
                goto L54624;
                L41703:
                unset($OcxtII5);
                $OcxtII5=0;
                $AA__AA_____=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $AA__AA____A=$OcxtII5;
                $OcxzAI5=array();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $AA__AA___A_=$OcxtII5;
                unset($OcxEc2);
                $OcxEc2=array();
                foreach($AA__A_AAAA_ as $AA__AA___AA){$OcxEc2[]=$AA__AA___AA;};
                $Ocx2i=0;
                L42060:
                $OcxI5=$Ocx2i<count($OcxEc2);
                if ($OcxI5) {
                    $Ocx2Key=array_keys($OcxEc2);
                    $Ocx2Key=$Ocx2Key[$Ocx2i];
                    unset($OcxtII5);
                    $OcxtII5=$OcxEc2[$Ocx2Key];
                    $AA__AA___AA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=FenxiaoUser::getAllDown($AA__AA___AA['id']);
                    $AA__AA__A__=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]=-1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__AA__A_A=$OcxtII5;
                    $OcxI5=!empty($AA__AA__A__);
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__AA__A__['ids'];
                        $AA__AA__A_A=$OcxtII5;
                    }
                    $OcxI5=$AA__A_A__AA['selfbuy_achievement']==1;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__AA___AA['id'];
                        $AA__AA__A_A[]=$OcxtII5;
                    }
                    $OcxzAvPvPI5=array();
                    $OcxzAvPvPI5[]=-1;
                    $OcxzAvPvPI5[]=2;
                    $OcxzAvPI6=array();
                    $OcxzAvPI6[]='in';
                    $OcxzAvPI6[]=$OcxzAvPvPI5;
                    $OcxzAI7=array();
                    $OcxzAI7['o.uniacid']=UNIACID;
                    $OcxzAI7['o.is_pay']=1;
                    $OcxzAI7['o.refund_status']=$OcxzAvPI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI7;
                    $AA__AA__AA_=$OcxtII5;
                    $OcxzAI5=array();
                    $OcxzAI5[]='in';
                    $OcxzAI5[]=$AA__AA__A_A;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $AA__AA__AA_['o.user_id']=$OcxtII5;
                    $OcxzAvPI5=array();
                    $OcxzAvPI5[]=$AA__A_A_AA_;
                    $OcxzAvPI5[]=$AA__A_A_AAA;
                    $OcxzAI6=array();
                    $OcxzAI6[]='between';
                    $OcxzAI6[]=$OcxzAvPI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI6;
                    $AA__AA__AA_['o.createtime']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AA__AA__AA_)->sum("og.apabonus_money");
                    $AA__AA__AAA=$OcxtII5;
                    $OcxI5=$AA__AA__AAA<=0;
                    if ($OcxI5) {
                        $OcxI5=$AA__A_AA___==1;
                        if ($OcxI5) {
                            $OcxzAvPI5=array();
                            $OcxzAvPI5['uniacid']=UNIACID;
                            $OcxzAvPI5['sup_uid']=$AA__AA___AA['id'];
                            $OcxzAvPI5['status']=1;
                            unset($OcxtII5);
                            $OcxtII5=Db::name("bbfx_user")->where($OcxzAvPI5)->field("id")->select();
                            $AA__AA_A___=$OcxtII5;
                            $OcxI5=!empty($AA__AA_A___);
                            if(!($OcxI5))goto L51763;
                            unset($OcxtII5);
                            $OcxtII5=0;
                            $AA__AA_A__A=$OcxtII5;
                            unset($OcxEc3);
                            $OcxEc3=array();
                            foreach($AA__AA_A___ as $AA__AA_A_A_){$OcxEc3[]=$AA__AA_A_A_;};
                            $Ocx3i=0;
                            L48156:
                            $OcxI5=$Ocx3i<count($OcxEc3);
                            if ($OcxI5) {
                                $Ocx3Key=array_keys($OcxEc3);
                                $Ocx3Key=$Ocx3Key[$Ocx3i];
                                unset($OcxtII5);
                                $OcxtII5=$OcxEc3[$Ocx3Key];
                                $AA__AA_A_A_=$OcxtII5;
                                unset($OcxtII5);
                                $OcxtII5=FenxiaoUser::getAllDown($AA__AA_A_A_['id']);
                                $AA__AA__A__=$OcxtII5;
                                $OcxzAI5=array();
                                $OcxzAI5[]=-1;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI5;
                                $AA__AA_A_AA=$OcxtII5;
                                $OcxI5=!empty($AA__AA__A__);
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__AA__A__['ids'];
                                    $AA__AA_A_AA=$OcxtII5;
                                }
                                $OcxI5=$AA__A_A__AA['selfbuy_achievement']==1;
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__AA_A_A_['id'];
                                    $AA__AA_A_AA[]=$OcxtII5;
                                }
                                $OcxzAvPvPI5=array();
                                $OcxzAvPvPI5[]=-1;
                                $OcxzAvPvPI5[]=2;
                                $OcxzAvPI6=array();
                                $OcxzAvPI6[]='in';
                                $OcxzAvPI6[]=$OcxzAvPvPI5;
                                $OcxzAI7=array();
                                $OcxzAI7['o.uniacid']=UNIACID;
                                $OcxzAI7['o.is_pay']=1;
                                $OcxzAI7['o.refund_status']=$OcxzAvPI6;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI7;
                                $AA__AA__AA_=$OcxtII5;
                                $OcxzAI5=array();
                                $OcxzAI5[]='in';
                                $OcxzAI5[]=$AA__AA_A_AA;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI5;
                                $AA__AA__AA_['o.user_id']=$OcxtII5;
                                $OcxzAvPI5=array();
                                $OcxzAvPI5[]=$AA__A_A_AA_;
                                $OcxzAvPI5[]=$AA__A_A_AAA;
                                $OcxzAI6=array();
                                $OcxzAI6[]='between';
                                $OcxzAI6[]=$OcxzAvPI5;
                                unset($OcxtII5);
                                $OcxtII5=$OcxzAI6;
                                $AA__AA__AA_['o.createtime']=$OcxtII5;
                                unset($OcxtII5);
                                $OcxtII5=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AA__AA__AA_)->sum("og.apabonus_money");
                                $AA__AA_AA__=$OcxtII5;
                                $OcxI5=$AA__AA_AA__>$AA__AA_A__A;
                                if ($OcxI5) {
                                    unset($OcxtII5);
                                    $OcxtII5=$AA__AA_AA__;
                                    $AA__AA_A__A=$OcxtII5;
                                }
                                $Ocx3i=$Ocx3i+1;
                                goto L48156;
                            }
                            $OcxvPvPI5=$AA__AA__AAA-$AA__AA_A__A;
                            unset($OcxtII6);
                            $OcxtII6=max(0,round($OcxvPvPI5,2));
                            unset($OcxtII5);
                            $OcxtII5=$OcxtII6;
                            $AA__AA__AAA=$OcxtII5;
                        }
                        L51763:
                        $OcxI5=$AA__AA_____+$AA__AA__AAA;
                        unset($OcxtII6);
                        $OcxtII6=$OcxI5;
                        unset($OcxtII5);
                        $OcxtII5=$OcxtII6;
                        $AA__AA_____=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$AA__AA__AAA;
                        $AA__AA___AA['achievement_money']=$OcxtII5;
                        $OcxI5=$AA__AA_AAA_==$AA__AA___AA['id'];
                        if ($OcxI5) {
                            unset($OcxtII5);
                            $OcxtII5=$AA__AA__AAA;
                            $AA__AA____A=$OcxtII5;
                        }
                        unset($OcxtII5);
                        $OcxtII5=$AA__AA___AA;
                        $AA__AA___A_[]=$OcxtII5;
                    }
                    $Ocx2i=$Ocx2i+1;
                    goto L42060;
                }
                $OcxOiRy369=5834;
                $OcxI5=$AA__AA_____<=0;
                if ($OcxI5) {
                    $OcxOiRy369=$OcxBuEt135[1]*$OcxBuEt135[4];
                }
                $OcxI5=6*12;
                $OcxI6=$OcxI5+216;
                $OcxI7=$OcxOiRy369==$OcxI6;
                if(!($OcxI7))goto L53611;
                goto L54624;
                L53611:
                $OcxvPI5=$AA__A_AAA__/100;
                $OcxvPI6=$AA__AA_____*$OcxvPI5;
                unset($OcxtII7);
                $OcxtII7=round($OcxvPI6,2);
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $AA__AA_AA_A=$OcxtII5;
                $OcxOiRy371=5848;
                $OcxI5=$AA__AA_AA_A<=0;
                if ($OcxI5) {
                    $OcxOiRy371=$OcxBuEt135[4]*$OcxBuEt135[4];
                }
                $OcxI5=20*3;
                $OcxI6=$OcxI5+264;
                $OcxI7=$OcxOiRy371==$OcxI6;
                if(!($OcxI7))goto L54356;
                goto L54624;
                L54356:
                $OcxvPI5=$AA__AA____A/$AA__AA_____;
                $OcxvPI6=$OcxvPI5*$AA__AA_AA_A;
                $OcxI5=$AA__A_AA__A+round($OcxvPI6,2);
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA__A_AA__A=$OcxtII5;
            }
            L54624:
            $Ocx1i=$Ocx1i+1;
            goto L37520;
        }
        return round($AA__A_AA__A,2);
}
}
