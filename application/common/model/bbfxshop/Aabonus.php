<?php
// decompiled from Aabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Aabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $AA__AAAAAA_=$Yb1tIGA;
        if (empty($AA__AAAAAA_)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA__AAAAAA_=$Yb1tIGA;
        }
        if (!in_array('aabonus',(array)$AA__AAAAAA_['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AA__AAAAAA_['fenxiao']['selfbuy_achievement'];
        $AA__AAAAAA_['aabonus']['selfbuy_achievement']=$Yb1tIGA;
        return ($AA__AAAAAA_['aabonus'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        self::jiesuan();
        return;
}public static function jiesuan()
{
        $__xend_args=array()+func_get_args();
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Yb1GiWq)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox6070"];
            $Ox4215[9]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9250"];
            $Ox9591[9]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9658"];
            $Ox3350[9]=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[9]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[9]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[9]=$Yb1tIGA;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=9;
        $GLOBALS["Ox9250"]="Yb1Tex9";
        $GLOBALS["Ox9658"]="0xT_____0";
        Db::startTrans();
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA__AAAAAAA=$Yb1tIGA;
        $Yb1GA=$AA__AAAAAAA['status']!=1;
        if ($Yb1GA) {
            $Yb1GA=new \Exception('功能未开启');
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=intval($AA__AAAAAAA['jiesuan_date']);
        $AA_A_______=$Yb1tIGA;
        $Yb1GA=$AA_A_______<=0;
        if ($Yb1GA) {
            $Yb1GA=new \Exception('未配置指定发放日期');
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        $Yb1vPvPGA=date('Y-m-') . $AA__AAAAAAA['jiesuan_date'];
        unset($Yb1tIGB);
        $Yb1tIGB=date("Y-m-d",strtotime($Yb1vPvPGA));
        $AA_A_______=$Yb1tIGB;
        $Yb1vPGA=$AA_A_______ . " 00:00:00";
        $Yb1GB=strtotime(date('Y-m-d 00:00:00'))<strtotime($Yb1vPGA);
        if ($Yb1GB) {
            $Yb1GA=new \Exception('未到指定发放日期');
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA__AAAAAAA['reward_rate'],2);
        $AA_A______A=$Yb1tIGA;
        $Yb1GA=$AA_A______A>100;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=100;
            $AA_A______A=$Yb1tIGA;
        }
        $Yb1GA=$AA_A______A<=0;
        if ($Yb1GA) {
            $Yb1GA=new \Exception('未配置奖励比例');
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AA__AAAAAAA['rule'];
        $AA_A_____A_=$Yb1tIGA;
        $Yb1U=empty($AA_A_____A_);
        if ($Yb1U) {
            $Yb1GA=new \Exception('未配置奖励规则');
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        $Yb1vPvPGA=date('Y-m-') . $AA__AAAAAAA['jiesuan_date'];
        unset($Yb1tIGB);
        $Yb1tIGB=date("Y-m-d",strtotime($Yb1vPvPGA));
        $AA_A_______=$Yb1tIGB;
        $Yb1vPvPGA="aabonus_" . $AA_A_______;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['type']=54;
        $Yb1zAvPGA['extend']=$Yb1vPvPGA;
        unset($Yb1tIGB);
        $Yb1tIGB=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
        $AA_A_____AA=$Yb1tIGB;
        $Yb1GA=!empty($AA_A_____AA);
        if ($Yb1GA) {
            $Yb1GA=new \Exception("已分红");
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        $Yb1GA=$AA__AAAAAAA['jiesuan_confirm']==1;
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=!empty($AA__AAAAAAA['jiesuan_confirm_user']);
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=explode(",",$AA__AAAAAAA['jiesuan_confirm_user']);
            $AA_A____A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=count($AA_A____A__);
            $AA_A____A_A=$Yb1tIGA;
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$AA_A____A__;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['uniacid']=UNIACID;
            $Yb1zAvPGB['user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGB['sdate']=$AA_A_______;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_aabonus_confirm_record")->where($Yb1zAvPGB)->select();
            $AA_A____AA_=$Yb1tIGA;
            $Yb1GA=count($AA_A____AA_)<$AA_A____A_A;
            if(!($Yb1GA))goto L7261;
            $Yb1GA=new \Exception("还有用户未确认发放");
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        L7261:
        unset($Yb1tIGA);
        $Yb1tIGA=\app\common\model\bbfxshop\Capitalpool::getSet();
        $AA_A____AAA=$Yb1tIGA;
        $Yb1GA=$AA_A____AAA['status']!=1;
        if ($Yb1GA) {
            $Yb1GA=new \Exception("未开启资金池");
            $Yb1Tex9=$Yb1GA;
            goto L29672;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA_A___A___=$Yb1tIGA;
        $Yb1GA=round($AA_A______A,2)/100;
        $Yb1GB=round($AA_A____AAA['abonus_money'],2)*$Yb1GA;
        unset($Yb1tIGC);
        $Yb1tIGC=$Yb1GB;
        $AA_A___A__A=$Yb1tIGC;
        $Yb1GA=$AA_A___A__A>0;
        if ($Yb1GA) {
            $Yb1vPGA=0-$AA_A___A__A;
            $Yb1vPGB="aabonus_" . $AA_A_______;
            unset($Yb1tIGC);
            $Yb1tIGC=\app\common\model\bbfxshop\Capitalpool::setCapitalpoolMoney(3,0,$Yb1vPGA,"灵动加权分红",$Yb1vPGB);
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA_A___A_A_=$Yb1tIGA;
            $Yb1GA=$AA_A___A_A_['code']!=1;
            if ($Yb1GA) {
                $Yb1GA=new \Exception($AA_A___A_A_['message']);
                $Yb1Tex9=$Yb1GA;
                goto L29672;
            }
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA['is_distributor']=1;
            $Yb1zAvPGA['distributor_status']=1;
            $Yb1zAvPGA['status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,level")->select();
            $AA_A___A_AA=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA_A___AA__=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA_A___AA_A=$Yb1tIGA;
            $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
            unset($Yb1tIGB);
            $Yb1tIGB=strtotime($Yb1vPGA);
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_A___AAA_=$Yb1tIGA;
            $Yb1vPGA=date("Y-m-01 00:00:00",$AA_A___AAA_) . " +1 month";
            unset($Yb1tIGB);
            $Yb1tIGB=strtotime($Yb1vPGA);
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA_A___AAAA=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA_A_____A_ as $AA_A__A____=>$AA_A__A___A){$Yb1Ec1[$AA_A__A____]=$AA_A__A___A;};
            $Yb11i=0;
            L9758:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L29042;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA_A__A____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA_A__A____[$Yb11i];
            $AA_A__A____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA_A__A____];
            $AA_A__A___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_A__A___A['reward_rate'],2);
            $AA_A______A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_A__A___A['team_achievement'],2);
            $AA_A__A__A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_A__A___A['xq_machievement'],2);
            $AA_A__A__AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($AA_A__A___A['teamxu_achievement'],2);
            $AA_A__A_A__=$Yb1tIGA;
            $Yb1GA=$AA_A______A<=0;
            $Yb1GE=(bool)$Yb1GA;
            if (!$Yb1GE) {
                $Yb1GB=$AA_A__A__A_<=0;
                $Yb1GD=(bool)$Yb1GB;
                if ($Yb1GD) {
                    $Yb1GC=$AA_A__A__AA<=0;
                    $Yb1GD=(bool)$Yb1GC;
                }
                $Yb1GE=(bool)$Yb1GD;
            }
            if ($Yb1GE) {
                $Yb1GA=$AA_A______A/100;
                $Yb1GB=$AA_A___A__A*$Yb1GA;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $AA_A__A_A_A=$Yb1tIGA;
                $Yb1GA=$AA_A__A_A_A<=0;
                if(!($Yb1GA))goto L11622;
                goto L28984;
                L11622:
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA_A__A_AA_=$Yb1tIGA;
                unset($Yb1Ec2);
                $Yb1Ec2=array();
                foreach($AA_A___A_AA as $AA_A__A_AAA=>$AA_A__AA___){$Yb1Ec2[$AA_A__A_AAA]=$AA_A__AA___;};
                $Yb12i=0;
                L11871:
                $Yb1GA=$Yb12i<count($Yb1Ec2);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec2);
                    $AA_A__A_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA_A__A_AAA[$Yb12i];
                    $AA_A__A_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec2[$AA_A__A_AAA];
                    $AA_A__AA___=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($AA_A__AA___['id']);
                    $AA_A__AA__A=$Yb1tIGA;
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AA_A__AA_A_=$Yb1tIGA;
                    $Yb1GA=!empty($AA_A__AA__A);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_A__AA__A['ids'];
                        $AA_A__AA_A_=$Yb1tIGA;
                    }
                    $Yb1GA=$AA__AAAAAAA['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_A__AA___['id'];
                        $AA_A__AA_A_[]=$Yb1tIGA;
                    }
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA[]='in';
                    $Yb1zAvPGA[]=$AA_A__AA_A_;
                    $Yb1zAGB=array();
                    $Yb1zAGB['o.user_id']=$Yb1zAvPGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGB;
                    $AA_A__AA_AA=$Yb1tIGA;
                    $Yb1GA=!empty($AA_A__A___A['goods']);
                    if ($Yb1GA) {
                        $Yb1zAGA=array();
                        $Yb1zAGA[]='in';
                        $Yb1zAGA[]=$AA_A__A___A['goods'];
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1zAGA;
                        $AA_A__AA_AA['og.goods_id']=$Yb1tIGA;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=false;
                    $AA_A__AAA__=$Yb1tIGA;
                    $Yb1GA=$AA_A__A__A_>0;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=Order::getAchievement($AA_A__AA_AA);
                        $AA_A__AAA_A=$Yb1tIGA;
                        $Yb1GA=$AA_A__AAA_A>=$AA_A__A__A_;
                        if(!($Yb1GA))goto L14730;
                        unset($Yb1tIGA);
                        $Yb1tIGA=true;
                        $AA_A__AAA__=$Yb1tIGA;
                        goto L14730;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=true;
                    $AA_A__AAA__=$Yb1tIGA;
                    L14730:
                    unset($Yb1tIGA);
                    $Yb1tIGA=false;
                    $AA_A__AAAA_=$Yb1tIGA;
                    $Yb1GA=$AA_A__A___A['achievement_type']==1;
                    if ($Yb1GA) {
                        $Yb1GA=$AA_A__A_A__>0;
                        if ($Yb1GA) {
                            $Yb1zAvPGA=array();
                            $Yb1zAvPGA[]='in';
                            $Yb1zAvPGA[]=$AA_A__AA_A_;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]=$AA_A___AAA_;
                            $Yb1zAvPvPGB[]=$AA_A___AAAA;
                            $Yb1zAvPGC=array();
                            $Yb1zAvPGC[]='between';
                            $Yb1zAvPGC[]=$Yb1zAvPvPGB;
                            $Yb1zAGD=array();
                            $Yb1zAGD['o.user_id']=$Yb1zAvPGA;
                            $Yb1zAGD['o.createtime']=$Yb1zAvPGC;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGD;
                            $AA_A__AA_AA=$Yb1tIGA;
                            $Yb1GA=!empty($AA_A__A___A['goods']);
                            if ($Yb1GA) {
                                $Yb1zAGA=array();
                                $Yb1zAGA[]='in';
                                $Yb1zAGA[]=$AA_A__A___A['goods'];
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1zAGA;
                                $AA_A__AA_AA['og.goods_id']=$Yb1tIGA;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($AA_A__AA_AA);
                            $AA_A__AAAAA=$Yb1tIGA;
                            $Yb1GA=$AA_A__AAAAA>=$AA_A__A_A__;
                            if(!($Yb1GA))goto L23316;
                            unset($Yb1tIGA);
                            $Yb1tIGA=true;
                            $AA_A__AAAA_=$Yb1tIGA;
                            goto L23316;
                        }
                        unset($Yb1tIGA);
                        $Yb1tIGA=true;
                        $AA_A__AAAA_=$Yb1tIGA;
                        goto L23316;
                    }
                    $Yb1GA=$AA_A__A__AA>0;
                    if ($Yb1GA) {
                        if(!($AA_A__AAA__))goto L23316;
                        $Yb1GA=!is_null($AA_A___AA_A[$AA_A__AA___['id']]);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=$AA_A___AA_A[$AA_A__AA___['id']];
                            $AA_A_A_____=$Yb1tIGA;
                            goto L17820;
                        }
                        $Yb1zAvPGA=array();
                        $Yb1zAvPGA['uniacid']=UNIACID;
                        $Yb1zAvPGA['sup_uid']=$AA_A__AA___['id'];
                        unset($Yb1tIGA);
                        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
                        $AA_A_A_____=$Yb1tIGA;
                        L17820:
                        $Yb1GA=!empty($AA_A_A_____);
                        $Yb1GC=(bool)$Yb1GA;
                        if ($Yb1GC) {
                            $Yb1GB=count($AA_A_A_____)>=2;
                            $Yb1GC=(bool)$Yb1GB;
                        }
                        if(!($Yb1GC))goto L23316;
                        $Yb1zAvPGA=array();
                        $Yb1zAvPGA[]='in';
                        $Yb1zAvPGA[]=$AA_A__AA_A_;
                        $Yb1zAvPvPGB=array();
                        $Yb1zAvPvPGB[]=$AA_A___AAA_;
                        $Yb1zAvPvPGB[]=$AA_A___AAAA;
                        $Yb1zAvPGC=array();
                        $Yb1zAvPGC[]='between';
                        $Yb1zAvPGC[]=$Yb1zAvPvPGB;
                        $Yb1zAGD=array();
                        $Yb1zAGD['o.user_id']=$Yb1zAvPGA;
                        $Yb1zAGD['o.createtime']=$Yb1zAvPGC;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1zAGD;
                        $AA_A__AA_AA=$Yb1tIGA;
                        $Yb1GA=!empty($AA_A__A___A['goods']);
                        if ($Yb1GA) {
                            $Yb1zAGA=array();
                            $Yb1zAGA[]='in';
                            $Yb1zAGA[]=$AA_A__A___A['goods'];
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGA;
                            $AA_A__AA_AA['og.goods_id']=$Yb1tIGA;
                        }
                        unset($Yb1tIGA);
                        $Yb1tIGA=Order::getAchievement($AA_A__AA_AA);
                        $AA_A__AAAAA=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=0;
                        $AA_A_A____A=$Yb1tIGA;
                        unset($Yb1Ec3);
                        $Yb1Ec3=array();
                        foreach($AA_A_A_____ as $AA_A_A___A_=>$AA_A_A___AA){$Yb1Ec3[$AA_A_A___A_]=$AA_A_A___AA;};
                        $Yb13i=0;
                        L19593:
                        $Yb1GA=$Yb13i<count($Yb1Ec3);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec3);
                            $AA_A_A___A_=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$AA_A_A___A_[$Yb13i];
                            $AA_A_A___A_=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1Ec3[$AA_A_A___A_];
                            $AA_A_A___AA=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=FenxiaoUser::getAllDown($AA_A_A___AA['id']);
                            $AA_A__AA__A=$Yb1tIGA;
                            $Yb1zAGA=array();
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGA;
                            $AA_A__AA_A_=$Yb1tIGA;
                            $Yb1GA=!empty($AA_A__AA__A);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AA_A__AA__A['ids'];
                                $AA_A__AA_A_=$Yb1tIGA;
                            }
                            $Yb1GA=$AA__AAAAAAA['selfbuy_achievement']==1;
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AA_A_A___AA['id'];
                                $AA_A__AA_A_[]=$Yb1tIGA;
                            }
                            $Yb1zAvPGA=array();
                            $Yb1zAvPGA[]='in';
                            $Yb1zAvPGA[]=$AA_A__AA_A_;
                            $Yb1zAvPvPGB=array();
                            $Yb1zAvPvPGB[]=$AA_A___AAA_;
                            $Yb1zAvPvPGB[]=$AA_A___AAAA;
                            $Yb1zAvPGC=array();
                            $Yb1zAvPGC[]='between';
                            $Yb1zAvPGC[]=$Yb1zAvPvPGB;
                            $Yb1zAGD=array();
                            $Yb1zAGD['o.user_id']=$Yb1zAvPGA;
                            $Yb1zAGD['o.createtime']=$Yb1zAvPGC;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1zAGD;
                            $AA_A__AA_AA=$Yb1tIGA;
                            $Yb1GA=!empty($AA_A__A___A['goods']);
                            if ($Yb1GA) {
                                $Yb1zAGA=array();
                                $Yb1zAGA[]='in';
                                $Yb1zAGA[]=$AA_A__A___A['goods'];
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1zAGA;
                                $AA_A__AA_AA['og.goods_id']=$Yb1tIGA;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=Order::getAchievement($AA_A__AA_AA);
                            $AA_A_A__A__=$Yb1tIGA;
                            $Yb1GA=$AA_A_A____A<$AA_A_A__A__;
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AA_A_A__A__;
                                $AA_A_A____A=$Yb1tIGA;
                            }
                            $Yb13i=$Yb13i+1;
                            goto L19593;
                        }
                        $Yb1vPvPGA=$AA_A__AAAAA-$AA_A_A____A;
                        unset($Yb1tIGB);
                        $Yb1tIGB=max(0,round($Yb1vPvPGA,2));
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGB;
                        $AA_A_A__A_A=$Yb1tIGA;
                        $Yb1GA=$AA_A_A__A_A>=$AA_A__A__AA;
                        if(!($Yb1GA))goto L23316;
                        unset($Yb1tIGA);
                        $Yb1tIGA=true;
                        $AA_A__AAAA_=$Yb1tIGA;
                        goto L23316;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=true;
                    $AA_A__AAAA_=$Yb1tIGA;
                    L23316:
                    $Yb1GA=(bool)$AA_A__AAA__;
                    if ($Yb1GA) {
                        $Yb1GA=(bool)$AA_A__AAAA_;
                    }
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_A__AA___;
                        $AA_A__A_AA_[]=$Yb1tIGA;
                    }
                    $Yb12i=$Yb12i+1;
                    goto L11871;
                }
                $Yb1vPGA="aabonus_" . $AA_A_______;
                $Yb1vPGB=$Yb1vPGA . "_";
                $Yb1vPGC=$Yb1vPGB . $AA_A__A____;
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=0;
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=0;
                $Yb1zAGA["money"]=$AA_A__A_A_A;
                $Yb1zAGA["type"]=54;
                $Yb1zAGA["level"]=$AA_A__A____;
                $Yb1zAGA["extend"]=$Yb1vPGC;
                $Yb1zAGA["status"]=1;
                $Yb1zAGA["is_daozhang"]=1;
                $Yb1zAGA["dztime"]=time();
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGD);
                $Yb1tIGD=$Yb1zAGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGD;
                $AA_A_A__AA_=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['type']=$AA_A_A__AA_['type'];
                $Yb1zAvPGA['extend']=$AA_A_A__AA_['extend'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA_A_____AA=$Yb1tIGA;
                if (empty($AA_A_____AA)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA_A_A__AA_);
                    $AA_A___A___=$Yb1tIGA;
                    $Yb1GA=!empty($AA_A__A_AA_);
                    if(!($Yb1GA))goto L28984;
                    $Yb1vPGA=$AA_A__A_A_A/count($AA_A__A_AA_);
                    unset($Yb1tIGB);
                    $Yb1tIGB=round($Yb1vPGA,2);
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA_A_A__AAA=$Yb1tIGA;
                    $Yb1GA=$AA_A_A__AAA>0;
                    if(!($Yb1GA))goto L28984;
                    unset($Yb1Ec4);
                    $Yb1Ec4=array();
                    foreach($AA_A__A_AA_ as $AA_A__A_AAA=>$AA_A__AA___){$Yb1Ec4[$AA_A__A_AAA]=$AA_A__AA___;};
                    $Yb14i=0;
                    L25862:
                    $Yb1GA=$Yb14i<count($Yb1Ec4);
                    if(!($Yb1GA))goto L28984;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec4);
                    $AA_A__A_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA_A__A_AAA[$Yb14i];
                    $AA_A__A_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec4[$AA_A__A_AAA];
                    $AA_A__AA___=$Yb1tIGA;
                    $Yb1vPGA="aabonus_" . $AA_A_______;
                    $Yb1vPGB=$Yb1vPGA . "_";
                    $Yb1vPGC=$Yb1vPGB . $AA_A__A____;
                    $Yb1zAGA=array();
                    $Yb1zAGA["uniacid"]=UNIACID;
                    $Yb1zAGA["user_id"]=$AA_A__AA___['id'];
                    $Yb1zAGA["order_id"]=0;
                    $Yb1zAGA["og_id"]=0;
                    $Yb1zAGA["goods_id"]=0;
                    $Yb1zAGA["xd_uid"]=0;
                    $Yb1zAGA["money"]=$AA_A_A__AAA;
                    $Yb1zAGA["type"]=54;
                    $Yb1zAGA["level"]=0;
                    $Yb1zAGA["status"]=1;
                    $Yb1zAGA["is_daozhang"]=1;
                    $Yb1zAGA["abonus_pid"]=$AA_A___A___;
                    $Yb1zAGA["dztime"]=time();
                    $Yb1zAGA["extend"]=$Yb1vPGC;
                    $Yb1zAGA["createtime"]=time();
                    unset($Yb1tIGD);
                    $Yb1tIGD=$Yb1zAGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGD;
                    $AA_A_A__AA_=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=$AA_A_A__AA_['uniacid'];
                    $Yb1zAvPGA["user_id"]=$AA_A_A__AA_['user_id'];
                    $Yb1zAvPGA['type']=$AA_A_A__AA_['type'];
                    $Yb1zAvPGA['extend']=$AA_A_A__AA_['extend'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->find();
                    $AA_A_A_A___=$Yb1tIGA;
                    if (empty($AA_A_A_A___)) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA_A_A__AA_);
                        $AA_A_A_A__A=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_A_A__AA_;
                        $AA_A_A_A___=$Yb1tIGA;
                        if(!($AA_A_A_A__A))goto L28833;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA_A_A_A__A;
                        $AA_A_A_A___['id']=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Fenxiao::getTypeText($AA_A_A_A___['type']);
                        $AA_A_A_A_A_=$Yb1tIGA;
                        if (empty($AA_A_A_A_A_)) {
                            unset($Yb1tIGA);
                            $Yb1tIGA="佣金结算";
                            $AA_A_A_A_A_=$Yb1tIGA;
                        }
                        unset($Yb1tIGA);
                        $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA_A_A_A___['user_id'],$AA_A_A_A___['money'],$AA_A_A_A___['type'],$AA_A_A_A_A_,$AA_A_A_A___);
                        $AA_A_A_A_AA=$Yb1tIGA;
                    }
                    L28833:
                    $Yb14i=$Yb14i+1;
                    goto L25862;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=999;
                $AA_A___A___=$Yb1tIGA;
            }
            L28984:
            $Yb11i=$Yb11i+1;
            goto L9758;
        }
        L29042:
        $Yb1vPGA="aabonus_" . $AA_A_______;
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["user_id"]=0;
        $Yb1zAGA["order_id"]=0;
        $Yb1zAGA["og_id"]=0;
        $Yb1zAGA["goods_id"]=0;
        $Yb1zAGA["xd_uid"]=0;
        $Yb1zAGA["money"]=$AA_A___A__A;
        $Yb1zAGA["type"]=54;
        $Yb1zAGA["extend"]=$Yb1vPGA;
        $Yb1zAGA["status"]=1;
        $Yb1zAGA["is_daozhang"]=1;
        $Yb1zAGA["dztime"]=time();
        $Yb1zAGA["createtime"]=time();
        unset($Yb1tIGB);
        $Yb1tIGB=$Yb1zAGA;
        $AA_A_A__AA_=$Yb1tIGB;
        Db::name("bbfx_fenxiao_order")->insertGetId($AA_A_A__AA_);
        Db::commit();
        goto L30298;
        L29672:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $Yb1GA=$Yb1Tex9 instanceof \Exception;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Tex9;
            $AA_A_A_AA__=$Yb1tIGA;
            unset($Yb1Tex9);
            Db::rollback();
            $Yb1Rtx9=__json(0,$AA_A_A_AA__->getMessage());
            $Yb1Rtx9x=1;
        }
        L30298:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $Yb1U=isset($Yb1Rtx9x);
        if ($Yb1U) {
            return $Yb1Rtx9;
        }
        $Yb1U=isset($Yb1Trx9);
        if ($Yb1U) {
            throw $Yb1Trx9;
        }
        $Yb1U=isset($Yb1Tex9);
        if ($Yb1U) {
            $Yb1Tex9x=1;
            throw $Yb1Tex9;
        }
        return __json(1,'操作成功');
}
}
