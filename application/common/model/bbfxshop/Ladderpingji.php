<?php
// decompiled from Ladderpingji.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use think\Db;
class Ladderpingji extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $AAA_AAAA__=$Yb1tIGA;
        if (empty($AAA_AAAA__)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAA_AAAA__=$Yb1tIGA;
        }
        if (!in_array('ladderpingji',(array)$AAA_AAAA__['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($AAA_AAAA__['ladderpingji'] ?? null);
}public static function setCommission($AAAA_AAA_A)
{
        $__xend_args=array($AAAA_AAA_A)+func_get_args();
        $AAAA_AAA_A=$__xend_args[0];
        $Yb1BuEt85=array();
        $Yb1BuEt85[]=6;
        $Yb1BuEt85[]=8;
        $Yb1BuEt85[]=10;
        $Yb1BuEt85[]=19;
        $Yb1BuEt85[]=10;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AAA_AAAA_A=$Yb1tIGA;
        $Yb1GA=$AAA_AAAA_A['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$AAA_AAAA_A['reward_source'];
        $AAA_AAAAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AAA_AAAA_A['rule'];
        $AAA_AAAAAA=$Yb1tIGA;
        $Yb1GA=(bool)empty($AAA_AAAAA_);
        $Yb1GB=!$Yb1GA;
        if ($Yb1GB) {
            $Yb1GA=(bool)empty($AAA_AAAAAA);
        }
        if ($Yb1GA) {
            return false;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='in';
        $Yb1zAvPvPGA[]=$AAA_AAAAA_;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB["order_id"]=$AAAA_AAA_A['order_id'];
        $Yb1zAvPGB["og_id"]=$AAAA_AAA_A['id'];
        $Yb1zAvPGB['money_type']=3;
        $Yb1zAvPGB['type']=$Yb1zAvPvPGA;
        $Yb1zAvPGC=array();
        $Yb1zAvPGC[]='id';
        $Yb1zAvPGC[]='user_id';
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->field($Yb1zAvPGC)->group("user_id")->select();
        $AAAA______=$Yb1tIGA;
        $Yb1U=empty($AAAA______);
        if ($Yb1U) {
            return false;
        }
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AAAA_____A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAA_AAAAAA as $AAAA____A_=>$AAAA____AA){$Yb1Ec1[$AAAA____A_]=$AAAA____AA;};
        $Yb11i=0;
        L3168:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAAA____A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAA____A_[$Yb11i];
            $AAAA____A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAAA____A_];
            $AAAA____AA=$Yb1tIGA;
            $Yb1GA=$AAAA____AA['level']!='';
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=intval($AAAA____AA['level']);
                $AAAA_____A[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L3168;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels(1);
        $AAAA___A__=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AAAA______ as $AAAA___A_A=>$AAAA___AA_){$Yb1Ec1[$AAAA___A_A]=$AAAA___AA_;};
        $Yb11i=0;
        L4596:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AAAA___A_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AAAA___A_A[$Yb11i];
            $AAAA___A_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AAAA___A_A];
            $AAAA___AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=User::getInfo($AAAA___AA_['user_id']);
            $AAAA___AAA=$Yb1tIGA;
            $Yb1GB=(bool)empty($AAAA___AAA['sup_uid']);
            $Yb1GC=!$Yb1GB;
            if ($Yb1GC) {
                $Yb1GA=!in_array($AAAA___AAA['level'],$AAAA_____A);
                $Yb1GB=(bool)$Yb1GA;
            }
            if ($Yb1GB) {
                unset($Yb1tIGA);
                $Yb1tIGA=User::getInfo($AAAA___AAA['sup_uid']);
                $AAAA__A___=$Yb1tIGA;
                $Yb1OiRy28=6875;
                $Yb1GB=(bool)empty($AAAA__A___);
                $Yb1GI=!$Yb1GB;
                if ($Yb1GI) {
                    $Yb1GA=$AAAA___A__[$AAAA__A___['level']]['sort']!==$AAAA___A__[$AAAA___AAA['level']]['sort'];
                    $Yb1GB=(bool)$Yb1GA;
                }
                $Yb1GD=(bool)$Yb1GB;
                $Yb1GH=!$Yb1GD;
                if ($Yb1GH) {
                    $Yb1GC=$AAAA__A___['is_distributor']!=1;
                    $Yb1GD=(bool)$Yb1GC;
                }
                $Yb1GF=(bool)$Yb1GD;
                $Yb1GG=!$Yb1GF;
                if ($Yb1GG) {
                    $Yb1GE=$AAAA__A___['distributor_status']!=1;
                    $Yb1GF=(bool)$Yb1GE;
                }
                if ($Yb1GF) {
                    $Yb1OiRy28=$Yb1BuEt85[2]*$Yb1BuEt85[4];
                }
                $Yb1GA=3*16;
                $Yb1GB=$Yb1GA+52;
                $Yb1GC=$Yb1OiRy28==$Yb1GB;
                if(!($Yb1GC))goto L7640;
                goto L23158;
                L7640:
                $Yb1OiRy34=6867;
                $Yb1GA=$AAA_AAAA_A['condition_type']==1;
                if ($Yb1GA) {
                    $Yb1OiRy34=$Yb1BuEt85[2]*$Yb1BuEt85[2];
                    goto L8249;
                }
                $Yb1GA=$AAA_AAAA_A['condition_type']==2;
                if ($Yb1GA) {
                    $Yb1OiRy34=$Yb1BuEt85[4]*$Yb1BuEt85[0];
                    goto L8249;
                }
                $Yb1OiRy34=$Yb1BuEt85[1]*$Yb1BuEt85[4];
                L8249:
                $Yb1GA=3*20;
                $Yb1GB=$Yb1GA+20;
                $Yb1GC=$Yb1OiRy34==$Yb1GB;
                if ($Yb1GC) {
                    $Yb1zAGA=array();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AAAA__AA__=$Yb1tIGA;
                    unset($Yb1Ec2);
                    $Yb1Ec2=array();
                    foreach($AAAA___A__ as $AAAA____A_=>$AAAA____AA){$Yb1Ec2[$AAAA____A_]=$AAAA____AA;};
                    $Yb12i=0;
                    L8733:
                    $Yb1GA=$Yb12i<count($Yb1Ec2);
                    if(!($Yb1GA))goto L11234;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec2);
                    $AAAA____A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAA____A_[$Yb12i];
                    $AAAA____A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec2[$AAAA____A_];
                    $AAAA____AA=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=UNIACID;
                    $Yb1zAvPGA['sup_uid']=$AAAA__A___['id'];
                    $Yb1zAvPGA['is_distributor']=1;
                    $Yb1zAvPGA['distributor_status']=1;
                    $Yb1zAvPGA['level']=$AAAA____AA['id'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->count();
                    $AAAA__AA_A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=intval($AAAA__AA_A);
                    $AAAA__AA_A=$Yb1tIGA;
                    $Yb1vPGA='level' . $AAAA____AA['id'];
                    unset($Yb1tIGB);
                    $Yb1tIGB=$AAAA__AA_A;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AAAA__AA__[$Yb1vPGA]=$Yb1tIGA;
                    $Yb12i=$Yb12i+1;
                    goto L8733;
                }
                $Yb1GA=20*3;
                $Yb1GB=$Yb1GA-0;
                $Yb1GC=$Yb1OiRy34==$Yb1GB;
                if ($Yb1GC) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=0;
                    $AAAA__A_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoUser::getAllDown($AAAA__A___['id']);
                    $AAAA__A_AA=$Yb1tIGA;
                    $Yb1GA=!empty($AAAA__A_AA);
                    if(!($Yb1GA))goto L11234;
                    unset($Yb1tIGA);
                    $Yb1tIGA=count($AAAA__A_AA['ids']);
                    $AAAA__A_A_=$Yb1tIGA;
                    goto L11234;
                }
                $Yb1GA=14*4;
                $Yb1GB=$Yb1GA+44;
                $Yb1GC=$Yb1OiRy34==$Yb1GB;
                if ($Yb1GC) {
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=UNIACID;
                    $Yb1zAvPGA['sup_uid']=$AAAA__A___['id'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->count();
                    $AAAA__A__A=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=intval($AAAA__A__A);
                    $AAAA__A__A=$Yb1tIGA;
                }
                L11234:
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AAAA__AAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA='';
                $AAAA__AAAA=$Yb1tIGA;
                unset($Yb1Ec3);
                $Yb1Ec3=array();
                foreach($AAA_AAAAAA as $AAAA____A_=>$AAAA____AA){$Yb1Ec3[$AAAA____A_]=$AAAA____AA;};
                $Yb13i=0;
                L11514:
                $Yb1GA=$Yb13i<count($Yb1Ec3);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec3);
                    $AAAA____A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AAAA____A_[$Yb13i];
                    $AAAA____A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec3[$AAAA____A_];
                    $AAAA____AA=$Yb1tIGA;
                    $Yb1GA=$AAAA____AA['level']=='';
                    $Yb1GC=(bool)$Yb1GA;
                    $Yb1GD=!$Yb1GC;
                    if ($Yb1GD) {
                        $Yb1GB=$AAAA___A__[$AAAA____AA['level']]['sort']!==$AAAA___A__[$AAAA__A___['level']]['sort'];
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if ($Yb1GC) {
                        $Yb1OiRy55=6876;
                        $Yb1GA=$AAA_AAAA_A['condition_type']==1;
                        if ($Yb1GA) {
                            $Yb1OiRy55=$Yb1BuEt85[0]*$Yb1BuEt85[3];
                            goto L14455;
                        }
                        $Yb1GA=$AAA_AAAA_A['condition_type']==1;
                        if ($Yb1GA) {
                            $Yb1OiRy55=$Yb1BuEt85[4]*$Yb1BuEt85[2];
                            goto L14455;
                        }
                        $Yb1OiRy55=$Yb1BuEt85[1]*$Yb1BuEt85[1];
                        L14455:
                        $Yb1GA=9*8;
                        $Yb1GB=$Yb1GA-8;
                        $Yb1GC=$Yb1OiRy55==$Yb1GB;
                        if ($Yb1GC) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=$AAAA____AA['condition_zhitui_level'];
                            $AAAA_A__A_=$Yb1tIGA;
                            unset($Yb1tIGA);
                            $Yb1tIGA=true;
                            $AAAA_A__AA=$Yb1tIGA;
                            unset($Yb1Ec4);
                            $Yb1Ec4=array();
                            foreach($AAAA_A__A_ as $AAAA_A_A__=>$AAAA_A_A_A){$Yb1Ec4[$AAAA_A_A__]=$AAAA_A_A_A;};
                            $Yb14i=0;
                            L15142:
                            $Yb1GA=$Yb14i<count($Yb1Ec4);
                            if ($Yb1GA) {
                                unset($Yb1tIGA);
                                $Yb1tIGA=array_keys($Yb1Ec4);
                                $AAAA_A_A__=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$AAAA_A_A__[$Yb14i];
                                $AAAA_A_A__=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=$Yb1Ec4[$AAAA_A_A__];
                                $AAAA_A_A_A=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=intval($AAAA_A_A_A);
                                $AAAA_A_AA_=$Yb1tIGA;
                                unset($Yb1tIGA);
                                $Yb1tIGA=intval($AAAA__AA__[$AAAA_A_A__]);
                                $AAAA_A_AAA=$Yb1tIGA;
                                $Yb1GA=$AAAA_A_AAA<$AAAA_A_AA_;
                                if ($Yb1GA) {
                                    unset($Yb1tIGA);
                                    $Yb1tIGA=false;
                                    $AAAA_A__AA=$Yb1tIGA;
                                }
                                $Yb14i=$Yb14i+1;
                                goto L15142;
                            }
                            if(!($AAAA_A__AA))goto L20256;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($AAAA____AA['reward'],2);
                            $AAAA__AAA_=$Yb1tIGA;
                            $Yb1GA=$AAAA__A___['level'] . "-";
                            $Yb1GB=$Yb1GA . $AAAA____A_;
                            unset($Yb1tIGC);
                            $Yb1tIGC=$Yb1GB;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGC;
                            $AAAA__AAAA=$Yb1tIGA;
                            goto L20256;
                        }
                        $Yb1GA=16*10;
                        $Yb1GB=$Yb1GA-60;
                        $Yb1GC=$Yb1OiRy55==$Yb1GB;
                        if ($Yb1GC) {
                            unset($Yb1tIGA);
                            $Yb1tIGA=intval($AAAA____AA['condition_team']);
                            $AAAA_A___A=$Yb1tIGA;
                            $Yb1GA=$AAAA_A___A<=0;
                            if(!($Yb1GA))goto L18026;
                            goto L20256;
                            L18026:
                            $Yb1GA=$AAAA__A_A_>=$AAAA_A___A;
                            if(!($Yb1GA))goto L20256;
                            unset($Yb1tIGA);
                            $Yb1tIGA=round($AAAA____AA['reward'],2);
                            $AAAA__AAA_=$Yb1tIGA;
                            $Yb1GA=$AAAA__A___['level'] . "-";
                            $Yb1GB=$Yb1GA . $AAAA____A_;
                            unset($Yb1tIGC);
                            $Yb1tIGC=$Yb1GB;
                            unset($Yb1tIGA);
                            $Yb1tIGA=$Yb1tIGC;
                            $AAAA__AAAA=$Yb1tIGA;
                            goto L20256;
                        }
                        $Yb1GA=17*2;
                        $Yb1GB=$Yb1GA+80;
                        $Yb1GC=$Yb1OiRy55==$Yb1GB;
                        if(!($Yb1GC))goto L20256;
                        unset($Yb1tIGA);
                        $Yb1tIGA=intval($AAAA____AA['condition_zhitui_user']);
                        $AAAA_A____=$Yb1tIGA;
                        $Yb1GA=$AAAA_A____<=0;
                        if(!($Yb1GA))goto L19574;
                        goto L20256;
                        L19574:
                        $Yb1GA=$AAAA__A__A>=$AAAA_A____;
                        if(!($Yb1GA))goto L20256;
                        unset($Yb1tIGA);
                        $Yb1tIGA=round($AAAA____AA['reward'],2);
                        $AAAA__AAA_=$Yb1tIGA;
                        $Yb1GA=$AAAA__A___['level'] . "-";
                        $Yb1GB=$Yb1GA . $AAAA____A_;
                        unset($Yb1tIGC);
                        $Yb1tIGC=$Yb1GB;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$Yb1tIGC;
                        $AAAA__AAAA=$Yb1tIGA;
                    }
                    L20256:
                    $Yb13i=$Yb13i+1;
                    goto L11514;
                }
                $Yb1OiRy108=6871;
                $Yb1GA=$AAAA__AAA_>0;
                if ($Yb1GA) {
                    $Yb1OiRy108=$Yb1BuEt85[4]*$Yb1BuEt85[0];
                }
                $Yb1GA=14*18;
                $Yb1GB=$Yb1GA-192;
                $Yb1GC=$Yb1OiRy108==$Yb1GB;
                if(!($Yb1GC))goto L23158;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AAA_AAAAA_;
                $Yb1zAvPGB=array();
                $Yb1zAvPGB['uniacid']=UNIACID;
                $Yb1zAvPGB['money_type']=3;
                $Yb1zAvPGB["order_id"]=$AAAA_AAA_A['order_id'];
                $Yb1zAvPGB["og_id"]=$AAAA_AAA_A['id'];
                $Yb1zAvPGB['type']=$Yb1zAvPvPGA;
                $Yb1zAvPGB['user_id']=$AAAA___AA_['user_id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->sum("money");
                $AAAA_AA___=$Yb1tIGA;
                $Yb1GA=$AAAA__AAA_/100;
                $Yb1GB=$Yb1GA*$AAAA_AA___;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $AAAA_AA__A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($AAAA_AA__A,2);
                $AAAA_AA__A=$Yb1tIGA;
                $Yb1GA=$AAAA_AA__A>0;
                if(!($Yb1GA))goto L23158;
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$AAAA__A___['id'];
                $Yb1zAGA["order_id"]=$AAAA_AAA_A['order_id'];
                $Yb1zAGA["og_id"]=$AAAA_AAA_A['id'];
                $Yb1zAGA["goods_id"]=$AAAA_AAA_A['goods_id'];
                $Yb1zAGA["xd_uid"]=$AAAA_AAA_A['user_id'];
                $Yb1zAGA["money"]=$AAAA_AA__A;
                $Yb1zAGA["type"]=33;
                $Yb1zAGA["level"]=$AAAA__A___['level'];
                $Yb1zAGA["extend"]=$AAAA__AAAA;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AAAA_AA_A_=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['user_id']=$AAAA_AA_A_['user_id'];
                $Yb1zAvPGA['order_id']=$AAAA_AA_A_['order_id'];
                $Yb1zAvPGA['og_id']=$AAAA_AA_A_['og_id'];
                $Yb1zAvPGA['type']=$AAAA_AA_A_['type'];
                $Yb1zAvPGA['extend']=$AAAA_AA_A_['extend'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AAAA_AA_AA=$Yb1tIGA;
                $Yb1U=empty($AAAA_AA_AA);
                if(!($Yb1U))goto L23158;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AAAA_AA_A_);
                $AAAA_AAA__=$Yb1tIGA;
            }
            L23158:
            $Yb11i=$Yb11i+1;
            goto L4596;
        }
        return;
}
}
