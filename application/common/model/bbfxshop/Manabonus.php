<?php
// decompiled from Manabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoJiesuan;use app\common\model\bbfxshop\FenxiaoUser;
class Manabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $AAA__A_A_A=$Yb1tIGA;
        if (empty($AAA__A_A_A)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA__A_A_A=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAA__A_A_A['fenxiao']['selfbuy_achievement'];
        $AAA__A_A_A['manabonus']['selfbuy_achievement']=$Yb1tIGA;
        return ($AAA__A_A_A['manabonus'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        self::jiesuan();
        return;
}public static function jiesuan()
{
        $__xend_args=array()+func_get_args();
        $Yb1BuEt82=array();
        $Yb1BuEt82[]=13;
        $Yb1BuEt82[]=15;
        $Yb1BuEt82[]=2;
        $Yb1BuEt82[]=7;
        $Yb1BuEt82[]=8;
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Yb1GiWq)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox6070"];
            $Ox4215[5]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9250"];
            $Ox9591[5]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9658"];
            $Ox3350[5]=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[5]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[5]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[5]=$Yb1tIGA;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=5;
        $GLOBALS["Ox9250"]="Yb1Tex5";
        $GLOBALS["Ox9658"]="0xT_____1";
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AAA__A_AA_=$Yb1tIGA;
        $Yb1GA=$AAA__A_AA_['status']!=1;
        if ($Yb1GA) {
            $Yb1GA=new \Exception("未开启功能");
            $Yb1Tex5=$Yb1GA;
            goto L33322;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAA__A_AA_['rule'];
        $AAA__A_AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=max(1,$AAA__A_AA_['jiesuan_day']);
        $AAA__AA___=$Yb1tIGA;
        $Yb1U=empty($AAA__A_AAA);
        if ($Yb1U) {
            $Yb1GA=new \Exception("未配置规则");
            $Yb1Tex5=$Yb1GA;
            goto L33322;
        }
        $Yb1GA=$AAA__AA___!=intval(date('d'));
        if ($Yb1GA) {
            $Yb1GA=new \Exception("未到结算日期");
            $Yb1Tex5=$Yb1GA;
            goto L33322;
        }
        $Yb1vPGA=date('Y-m-01 00:00:00') . " -1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $AAA__AA__A=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date('Y-m-01 00:00:00'));
        $AAA__AA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date('Y-m-01 00:00:00'));
        $AAA__AA_AA=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$AAA__AA_AA;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=56;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->select();
        $AAA__AAA__=$Yb1tIGA;
        $Yb1GA=!empty($AAA__AAA__);
        if ($Yb1GA) {
            $Yb1GA=new \Exception("已发放");
            $Yb1Tex5=$Yb1GA;
            goto L33322;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]=-1;
        $Yb1zAvPvPGA[]=2;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB[]='in';
        $Yb1zAvPGB[]=$Yb1zAvPvPGA;
        $Yb1zAvPvPGC=array();
        $Yb1zAvPvPGC[]=$AAA__AA__A;
        $Yb1zAvPvPGC[]=$AAA__AA_A_;
        $Yb1zAvPGD=array();
        $Yb1zAvPGD[]='between';
        $Yb1zAvPGD[]=$Yb1zAvPvPGC;
        $Yb1zAGE=array();
        $Yb1zAGE['o.uniacid']=UNIACID;
        $Yb1zAGE['o.is_pay']=1;
        $Yb1zAGE['o.refund_status']=$Yb1zAvPGB;
        $Yb1zAGE['o.createtime']=$Yb1zAvPGD;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGE;
        $AAA__AAA_A=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAA__AAAA_=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAA__A_AAA as $AAA__AAAAA=>$AAA_A_____){$Yb1Ec1[$AAA__AAAAA]=$AAA_A_____;};
        $Yb11i=0;
        L5291:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAA__AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA__AAAAA[$Yb11i];
            $AAA__AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAA__AAAAA];
            $AAA_A_____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['user'];
            $AAA_A____A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['goods'];
            $AAA_A___A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['list'];
            $AAA_A___AA=$Yb1tIGA;
            $Yb1GA=(bool)empty($AAA_A____A);
            $Yb1GB=!$Yb1GA;
            if ($Yb1GB) {
                $Yb1GA=(bool)empty($AAA_A___AA);
            }
            if ($Yb1GA) {
                $Yb1U=empty($AAA_A___A_);
                if ($Yb1U) {
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AAA__AAAA_=$Yb1tIGA;
                    goto L7629;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=array_merge($AAA__AAAA_,$AAA_A___A_);
                $AAA__AAAA_=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L5291;
        }
        L7629:
        $Yb1GA=!empty($AAA__AAAA_);
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA[]='in';
            $Yb1zAGA[]=$AAA_A___A_;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AAA__AAA_A['og.goods_id']=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id = o.id")->where($AAA__AAA_A)->field("og.id,og.order_id,og.goods_id,og.total,o.user_id,o.createtime,og.manabonus_money,og.price")->order("og.id asc")->select();
        $AAA_A__A__=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAA_A__A_A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAA__A_AAA as $AAA__AAAAA=>$AAA_A_____){$Yb1Ec1[$AAA__AAAAA]=$AAA_A_____;};
        $Yb11i=0;
        L8605:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAA__AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA__AAAAA[$Yb11i];
            $AAA__AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAA__AAAAA];
            $AAA_A_____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['user'];
            $AAA_A____A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['goods'];
            $AAA_A___A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAA_A_____['list'];
            $AAA_A___AA=$Yb1tIGA;
            $Yb1GA=(bool)empty($AAA_A____A);
            $Yb1GB=!$Yb1GA;
            if ($Yb1GB) {
                $Yb1GA=(bool)empty($AAA_A___AA);
            }
            if ($Yb1GA) {
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AAA_A____A;
                $Yb1zAvPGB=array();
                $Yb1zAvPGB['uniacid']=UNIACID;
                $Yb1zAvPGB['status']=1;
                $Yb1zAvPGB['id']=$Yb1zAvPvPGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,level")->select();
                $AAA_A__AA_=$Yb1tIGA;
                $Yb1OiRy38=3389;
                $Yb1U=empty($AAA_A__AA_);
                if ($Yb1U) {
                    $Yb1OiRy38=$Yb1BuEt82[3]*$Yb1BuEt82[2];
                }
                $Yb1GA=14*15;
                $Yb1GB=$Yb1GA-196;
                $Yb1GC=$Yb1OiRy38==$Yb1GB;
                if(!($Yb1GC))goto L11054;
                goto L32076;
                L11054:
                unset($Yb1Ec2);
                $Yb1Ec2=array();
                foreach($AAA_A__AA_ as $AAA_A__AAA=>$AAA_A_A___){$Yb1Ec2[$AAA_A__AAA]=$AAA_A_A___;};
                $Yb12i=0;
                L11201:
                $Yb1GA=$Yb12i<count($Yb1Ec2);
                $Yb1OiRy233=3375;
                if ($Yb1GA) {
                    $Yb1OiRy233=$Yb1BuEt82[1]*$Yb1BuEt82[3];
                }
                $Yb1GA=1*20;
                $Yb1GB=$Yb1GA+85;
                $Yb1GC=$Yb1OiRy233==$Yb1GB;
                if(!($Yb1GC))goto L32076;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec2);
                $AAA_A__AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AAA_A__AAA[$Yb12i];
                $AAA_A__AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec2[$AAA_A__AAA];
                $AAA_A_A___=$Yb1tIGA;
                $Yb1GA=!empty($AAA_A__A_A[$AAA_A_A___['id']]);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAA_A__A_A[$AAA_A_A___['id']];
                    $AAA_A_A__A=$Yb1tIGA;
                } else {
                    unset($Yb1tIGA);
                    $Yb1tIGA=FenxiaoUser::getAllDown($AAA_A_A___['id']);
                    $AAA_A_A_A_=$Yb1tIGA;
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AAA_A_A__A=$Yb1tIGA;
                    $Yb1GA=!empty($AAA_A_A_A_);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AAA_A_A_A_['ids'];
                        $AAA_A_A__A=$Yb1tIGA;
                    }
                    $Yb1GA=$AAA__A_AA_['selfbuy_achievement']==1;
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AAA_A_A___['id'];
                        $AAA_A_A__A[]=$Yb1tIGA;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAA_A_A__A;
                    $AAA_A__A_A[$AAA_A_A___['id']]=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AAA_A_A_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AAA_A_AA__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=false;
                $AAA_A_AA_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AAA_A_AAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AAA_A_AAAA=$Yb1tIGA;
                unset($Yb1Ec3);
                $Yb1Ec3=array();
                foreach($AAA_A__A__ as $AAA_AA____=>$AAA_AA___A){$Yb1Ec3[$AAA_AA____]=$AAA_AA___A;};
                $Yb13i=0;
                L15045:
                $Yb1GA=$Yb13i<count($Yb1Ec3);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec3);
                    $AAA_AA____=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAA_AA____[$Yb13i];
                    $AAA_AA____=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec3[$AAA_AA____];
                    $AAA_AA___A=$Yb1tIGA;
                    $Yb1U=in_array($AAA_AA___A['user_id'],$AAA_A_A__A);
                    if ($Yb1U) {
                        unset($Yb1Ec4);
                        $Yb1Ec4=array();
                        foreach($AAA_A___AA as $AAA_AA__A_=>$AAA_AA__AA){$Yb1Ec4[$AAA_AA__A_]=$AAA_AA__AA;};
                        $Yb14i=0;
                        L17300:
                        $Yb1GA=$Yb14i<count($Yb1Ec4);
                        if ($Yb1GA) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=array_keys($Yb1Ec4);
                            $AAA_AA__A_=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$AAA_AA__A_[$Yb14i];
                            $AAA_AA__A_=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1Ec4[$AAA_AA__A_];
                            $AAA_AA__AA=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=max(0,round($AAA_AA__AA['min'],2));
                            $AAA_AA_A__=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=max(0,round($AAA_AA__AA['max'],2));
                            $AAA_AA_A_A=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=max(0,round($AAA_AA__AA['reward_rate'],2));
                            $AAA_AA_AA_=$Yb1tIGA;
                            $Yb1GA=$AAA_AA_A__>=$AAA_AA_A_A;
                            $Yb1GC=(bool)$Yb1GA;
                            $Yb1GD=!$Yb1GC;
                            if ($Yb1GD) {
                                $Yb1GB=$AAA_AA_AA_<=0;
                                $Yb1GC=(bool)$Yb1GB;
                            }
                            if ($Yb1GC) {
                                $Yb1GA=$AAA_A_A_AA>=$AAA_AA_A__;
                                $Yb1GC=(bool)$Yb1GA;
                                if ($Yb1GC) {
                                    $Yb1GB=$AAA_A_A_AA<$AAA_AA_A_A;
                                    $Yb1GC=(bool)$Yb1GB;
                                }
                                if(!($Yb1GC))goto L21949;
                                $Yb1GA=$AAA_AA_AA_/100;
                                $Yb1GB=$AAA_AA___A['manabonus_money']*$Yb1GA;
                                $Yb1GA=$AAA_A_AA__+$Yb1GB;
                                unset($Yb1tIGB);
                                $Yb1tIGB=$Yb1GA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1tIGB;
                                $AAA_A_AA__=$Yb1tIGA;
                                $Yb1nWGC=$AAA_A_AA__;
                                $Yb1GA=$AAA_A_A_AA+$AAA_AA___A['price'];
                                $Yb1GB=$Yb1GA>=$AAA_AA_A_A;
                                if ($Yb1GB) {
                                    unset($Yb1tIGA);
                                    $Yb1tIGA=true;
                                    $AAA_A_AA_A=$Yb1tIGA;
                                }
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AAA_AA_A__;
                                $AAA_A_AAA_=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AAA_AA_A_A;
                                $AAA_A_AAAA=$Yb1tIGA;
                                goto L21995;
                            }
                            L21949:
                            $Yb14i=$Yb14i+1;
                            goto L17300;
                        }
                        L21995:
                        $Yb1GA=$AAA_A_A_AA+$AAA_AA___A['price'];
                        unset($Yb1tIGB);
                        $Yb1tIGB=$Yb1GA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGB;
                        $AAA_A_A_AA=$Yb1tIGA;
                        $Yb1nWGA=$AAA_A_A_AA;
                    }
                    $Yb1GA=count($AAA_A__A__)-1;
                    $Yb1GB=$Yb1GA==$AAA_AA____;
                    if ($Yb1GB) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=true;
                        $AAA_A_AA_A=$Yb1tIGA;
                    }
                    if ($AAA_A_AA_A) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=false;
                        $AAA_A_AA_A=$Yb1tIGA;
                        $Yb1vPGA='manabonus_' . $AAA_A_AAA_;
                        $Yb1vPGB=$Yb1vPGA . '_';
                        $Yb1vPGC=$Yb1vPGB . $AAA_A_AAAA;
                        $Yb1vPGD=$Yb1vPGC . '_';
                        $Yb1vPGE=$Yb1vPGD . $AAA__AAAAA;
                        $Yb1zAGA=array();
                        $Yb1zAGA["uniacid"]=UNIACID;
                        $Yb1zAGA["user_id"]=$AAA_A_A___['id'];
                        $Yb1zAGA["order_id"]=0;
                        $Yb1zAGA["og_id"]=0;
                        $Yb1zAGA["goods_id"]=0;
                        $Yb1zAGA["xd_uid"]=0;
                        $Yb1zAGA["money"]=$AAA_A_AA__;
                        $Yb1zAGA["type"]=56;
                        $Yb1zAGA["level"]=0;
                        $Yb1zAGA["status"]=1;
                        $Yb1zAGA["is_daozhang"]=1;
                        $Yb1zAGA['extend']=$Yb1vPGE;
                        $Yb1zAGA["dztime"]=time();
                        $Yb1zAGA["createtime"]=time();
                        unset($Yb1tIGF);
                        $Yb1tIGF=$Yb1zAGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGF;
                        $AAA_AA_AAA=$Yb1tIGA;
                        $Yb1zAvPvPGA=array();
                        $Yb1zAvPvPGA[]='>';
                        $Yb1zAvPvPGA[]=$AAA__AA_AA;
                        $Yb1zAvPGB=array();
                        $Yb1zAvPGB['uniacid']=$AAA_AA_AAA['uniacid'];
                        $Yb1zAvPGB["user_id"]=$AAA_AA_AAA['user_id'];
                        $Yb1zAvPGB['type']=$AAA_AA_AAA['type'];
                        $Yb1zAvPGB['extend']=$AAA_AA_AAA['extend'];
                        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
                        $AAA_AAA___=$Yb1tIGA;
                        $Yb1U=empty($AAA_AAA___);
                        if ($Yb1U) {
                            $Yb1GiWq=isset($GLOBALS["Ox6070"]);
                            if ($Yb1GiWq) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$GLOBALS["Ox6070"];
                                $Ox4215[155]=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$GLOBALS["Ox9250"];
                                $Ox9591[155]=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$GLOBALS["Ox9658"];
                                $Ox3350[155]=$Yb1tIGA;
                                goto L27155;
                            }
                            unset($Yb1tIGA);
                            $Yb1tIGA=null;
                            $Ox4215[155]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=null;
                            $Ox9591[155]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=null;
                            $Ox3350[155]=$Yb1tIGA;
                            L27155:
                            unset($Yb1tIGA);
                            $Yb1tIGA=1;
                            $Ox5140=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=155;
                            $GLOBALS["Ox6070"]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA="Yb1Tex4f";
                            $GLOBALS["Ox9250"]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA="0xT_____0";
                            $GLOBALS["Ox9658"]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AAA_AA_AAA);
                            $AAA_AAA__A=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$AAA_AA_AAA;
                            $AAA_AAA___=$Yb1tIGA;
                            $Yb1GB=(bool)$AAA_AAA__A;
                            if ($Yb1GB) {
                                $Yb1GA=$AAA_A_AA__>0;
                                $Yb1GB=(bool)$Yb1GA;
                            }
                            if ($Yb1GB) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AAA_AAA__A;
                                $AAA_AAA___['id']=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=Fenxiao::getTypeText($AAA_AAA___['type']);
                                $AAA_AAA_A_=$Yb1tIGA;
                                if (empty($AAA_AAA_A_)) {
                                    unset($Yb1tIGA);
                                    $Yb1tIGA="佣金结算";
                                    $AAA_AAA_A_=$Yb1tIGA;
                                }
                                FenxiaoJiesuan::setUserCommission($AAA_AAA___['user_id'],$AAA_AAA___['money'],$AAA_AAA___['type'],$AAA_AAA_A_,$AAA_AAA___);
                            }
                            unset($Ox5140);
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Ox4215[155];
                            $GLOBALS["Ox6070"]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Ox9591[155];
                            $GLOBALS["Ox9250"]=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Ox3350[155];
                            $GLOBALS["Ox9658"]=$Yb1tIGA;
                            $Yb1U=isset($Yb1Trx4f);
                            if ($Yb1U) {
                                $Yb1Tex5=$Yb1Trx4f;
                                goto L33322;
                            }
                            $Yb1U=isset($Yb1Tex4f);
                            if(!($Yb1U))goto L31906;
                            $Yb1Tex4fx=1;
                            $Yb1Tex5=$Yb1Tex4f;
                            goto L33322;
                        }
                        L31906:
                        unset($Yb1tIGA);
                        $Yb1tIGA=0;
                        $AAA_A_AA__=$Yb1tIGA;
                    }
                    $Yb13i=$Yb13i+1;
                    goto L15045;
                }
                $Yb12i=$Yb12i+1;
                goto L11201;
            }
            L32076:
            $Yb11i=$Yb11i+1;
            goto L8605;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$AAA__AA_AA;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=56;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $AAA__AAA__=$Yb1tIGA;
        $Yb1OiRy339=3379;
        $Yb1U=empty($AAA__AAA__);
        if ($Yb1U) {
            $Yb1OiRy339=$Yb1BuEt82[3]*$Yb1BuEt82[2];
        }
        $Yb1GA=12*17;
        $Yb1GB=$Yb1GA-190;
        $Yb1GC=$Yb1OiRy339==$Yb1GB;
        if(!($Yb1GC))goto L33922;
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["user_id"]=0;
        $Yb1zAGA["order_id"]=0;
        $Yb1zAGA["og_id"]=0;
        $Yb1zAGA["goods_id"]=0;
        $Yb1zAGA["xd_uid"]=0;
        $Yb1zAGA["money"]=0;
        $Yb1zAGA["type"]=56;
        $Yb1zAGA["level"]=0;
        $Yb1zAGA["status"]=1;
        $Yb1zAGA["is_daozhang"]=1;
        $Yb1zAGA['extend']='manabonus_';
        $Yb1zAGA["dztime"]=time();
        $Yb1zAGA["createtime"]=time();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAA_AA_AAA=$Yb1tIGA;
        Db::name("bbfx_fenxiao_order")->insertGetId($AAA_AA_AAA);
        goto L33922;
        L33322:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[5];
        $GLOBALS["Ox9250"]=$Ox9591[5];
        $GLOBALS["Ox9658"]=$Ox3350[5];
        $Yb1GA=$Yb1Tex5 instanceof \Exception;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Tex5;
            $AAA_AAA_AA=$Yb1tIGA;
            unset($Yb1Tex5);
            $Yb1Rtx5=__json(0,$AAA_AAA_AA->getMessage());
            $Yb1Rtx5x=1;
        }
        L33922:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[5];
        $GLOBALS["Ox9250"]=$Ox9591[5];
        $GLOBALS["Ox9658"]=$Ox3350[5];
        $Yb1U=isset($Yb1Rtx5x);
        if ($Yb1U) {
            return $Yb1Rtx5;
        }
        $Yb1U=isset($Yb1Trx5);
        if ($Yb1U) {
            throw $Yb1Trx5;
        }
        $Yb1U=isset($Yb1Tex5);
        if ($Yb1U) {
            $Yb1Tex5x=1;
            throw $Yb1Tex5;
        }
        return __json(1,'操作成功');
}
}
