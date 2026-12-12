<?php
// decompiled from Abonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Abonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A_AAAAA_AAA=$Yb1tIGA;
        if (empty($A_AAAAA_AAA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AAAAA_AAA=$Yb1tIGA;
        }
        if (!in_array('abonus',(array)$A_AAAAA_AAA['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($A_AAAAA_AAA['abonus'] ?? null);
}public static function setAbonusAuth($AA_____A_AA=0)
{
$__xend_args=array($AA_____A_AA)+func_get_args();
        $AA_____A_AA=$__xend_args[0];
        $Yb1BuEt128=array();
        $Yb1BuEt128[]=3;
        $Yb1BuEt128[]=2;
        $Yb1BuEt128[]=3;
        $Yb1BuEt128[]=9;
        $Yb1BuEt128[]=6;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AAAAAA___=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=intval($AA_____A_AA);
        $AA_____A_AA=$Yb1tIGA;
        $Yb1OiRy5=735;
        $Yb1GA=$AA_____A_AA>0;
        if(!($Yb1GA))goto L1411;
        goto L1423;
        L1411:
        goto L1481;
        L1423:
        $Yb1OiRy5=$Yb1BuEt128[2]*$Yb1BuEt128[0];
        goto L1481;
        L1481:
        $Yb1GA=18*11;
        $Yb1GB=$Yb1GA-189;
        $Yb1GC=$Yb1OiRy5==$Yb1GB;
        if(!($Yb1GC))goto L1580;
        goto L1592;
        L1580:
        goto L1697;
        L1592:
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($AA_____A_AA);
        $A_AAAAAA__A=$Yb1tIGA;
        goto L1697;
        L1697:
        $Yb1OiRy8=748;
        $Yb1GA=$A_AAAAAA___['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if(!($Yb1GD))goto L1828;
        goto L1840;
        L1828:
        goto L1922;
        L1840:
        $Yb1GB=$A_AAAAAA___['abonus_rule']!=3;
        $Yb1GC=(bool)$Yb1GB;
        goto L1922;
        L1922:
        if(!($Yb1GC))goto L1947;
        goto L1959;
        L1947:
        goto L2017;
        L1959:
        $Yb1OiRy8=$Yb1BuEt128[3]*$Yb1BuEt128[1];
        goto L2017;
        L2017:
        $Yb1GA=5*19;
        $Yb1GB=$Yb1GA-77;
        $Yb1GC=$Yb1OiRy8==$Yb1GB;
        if(!($Yb1GC))goto L2114;
        goto L2126;
        L2114:
        goto L2149;
        L2126:
        return false;
        L2149:
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AAAAAA___['abonus'];
        $abonus_set=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=floatval($abonus_set['big_market_achievement']);
        $A_AAAAAA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=floatval($abonus_set['small_market_achievement']);
        $A_AAAAAA_AA=$Yb1tIGA;
        $Yb1OiRy15=731;
        $Yb1GA=$A_AAAAAA_A_<=0;
        $Yb1GC=(bool)$Yb1GA;
        if(!($Yb1GC))goto L2565;
        goto L2577;
        L2565:
        goto L2644;
        L2577:
        $Yb1GB=$A_AAAAAA_AA<=0;
        $Yb1GC=(bool)$Yb1GB;
        goto L2644;
        L2644:
        if(!($Yb1GC))goto L2669;
        goto L2681;
        L2669:
        goto L2740;
        L2681:
        $Yb1OiRy15=$Yb1BuEt128[1]*$Yb1BuEt128[2];
        goto L2740;
        L2740:
        $Yb1GA=5*20;
        $Yb1GB=$Yb1GA-94;
        $Yb1GC=$Yb1OiRy15==$Yb1GB;
        if(!($Yb1GC))goto L2838;
        goto L2850;
        L2838:
        goto L4010;
        L2850:
        $Yb1GA=$abonus_set['condition_type']==1;
        $Yb1GC=(bool)$Yb1GA;
        if(!($Yb1GC))goto L2947;
        goto L2959;
        L2947:
        goto L2983;
        L2959:
        goto L2995;
        L2983:
        goto L3086;
        L2995:
        $Yb1GB=$abonus_set['achievement_calculate']==1;
        $Yb1GC=(bool)$Yb1GB;
        goto L3086;
        L3086:
        if(!($Yb1GC))goto L3111;
        goto L3123;
        L3111:
        goto L3147;
        L3123:
        goto L3159;
        L3147:
        goto L3551;
        L3159:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA[]='<';
        $Yb1zAvPGA[]=strtotime(date("Y-m-01 00:00:00"));
        $Yb1zAGB=array();
        $Yb1zAGB['uniacid']=UNIACID;
        $Yb1zAGB['is_distributor']=1;
        $Yb1zAGB['distributor_status']=1;
        $Yb1zAGB['status']=1;
        $Yb1zAGB['abonus_auth_time']=$Yb1zAvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGB;
        $A_AAAAAAA__=$Yb1tIGA;
        goto L3815;
        L3551:
        $Yb1zAGA=array();
        $Yb1zAGA['uniacid']=UNIACID;
        $Yb1zAGA['is_distributor']=1;
        $Yb1zAGA['distributor_status']=1;
        $Yb1zAGA['status']=1;
        $Yb1zAGA['abonus_auth']=0;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AAAAAAA__=$Yb1tIGA;
        L3815:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['abonus_auth']=1;
        $Yb1zAvPGA['abonus_auth_time']=time();
        Db::name("bbfx_user")->where($A_AAAAAAA__)->update($Yb1zAvPGA);
        return false;
        L4010:
        $Yb1OiRy17=734;
        $Yb1GA=$AA_____A_AA>0;
        if(!($Yb1GA))goto L4084;
        goto L4096;
        L4084:
        goto L4155;
        L4096:
        $Yb1OiRy17=$Yb1BuEt128[4]*$Yb1BuEt128[3];
        goto L4202;
        L4155:
        $Yb1OiRy17=$Yb1BuEt128[0]*$Yb1BuEt128[2];
        L4202:
        $Yb1GA=7*14;
        $Yb1GB=$Yb1GA-89;
        $Yb1GC=$Yb1OiRy17==$Yb1GB;
        if(!($Yb1GC))goto L4300;
        goto L4312;
        L4300:
        goto L4621;
        L4312:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        $Yb1zAvPGA['status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
        $AA_________=$Yb1tIGA;
        goto L5819;
        L4621:
        $Yb1GA=14*19;
        $Yb1GB=$Yb1GA-212;
        $Yb1GC=$Yb1OiRy17==$Yb1GB;
        if(!($Yb1GC))goto L4721;
        goto L4733;
        L4721:
        goto L5819;
        L4733:
        unset($Yb1tIGA);
        $Yb1tIGA=explode("-",$A_AAAAAA__A['sup_path']);
        $A_AAAAAAA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AAAAAAA_A[1];
        $A_AAAAAAAA_=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        $Yb1zAvPGA['status']=1;
        $Yb1zAvPGA['id']=$A_AAAAAAAA_;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
        $A_AAAAAAAAA=$Yb1tIGA;
        $Yb1vPvPGA='-' . $A_AAAAAAAA_;
        $Yb1vPvPGB=$Yb1vPvPGA . '-';
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        $Yb1zAvPGA['status']=1;
        $Yb1zAvPGA['sup_path']=$Yb1vPvPGB;
        unset($Yb1tIGC);
        $Yb1tIGC=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1tIGC;
        $AA_________=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=array_merge($A_AAAAAAAAA,$AA_________);
        $AA_________=$Yb1tIGA;
        goto L5819;
        L5819:
        $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $smonth_start=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $smonth_end=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA_________ as $AA________A=>$AA_______A_){$Yb1Ec1[$AA________A]=$AA_______A_;};
        $Yb11i=0;
        L6209:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        $Yb1OiRy100=735;
        if(!($Yb1GA))goto L6291;
        goto L6303;
        L6291:
        goto L6363;
        L6303:
        $Yb1OiRy100=$Yb1BuEt128[0]*$Yb1BuEt128[2];
        goto L6363;
        L6363:
        $Yb1GA=7*20;
        $Yb1GB=$Yb1GA-131;
        $Yb1GC=$Yb1OiRy100==$Yb1GB;
        if(!($Yb1GC))goto L6463;
        goto L6475;
        L6463:
        goto L15344;
        L6475:
        unset($Yb1tIGA);
        $Yb1tIGA=array_keys($Yb1Ec1);
        $AA________A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA________A[$Yb11i];
        $AA________A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1Ec1[$AA________A];
        $AA_______A_=$Yb1tIGA;
        $Yb1OiRy19=747;
        $Yb1GA=$AA_______A_['abonus_auth']==1;
        $Yb1OiRy51=732;
        if(!($Yb1GA))goto L6844;
        goto L6856;
        L6844:
        goto L6880;
        L6856:
        goto L6892;
        L6880:
        goto L6916;
        L6892:
        goto L6928;
        L6916:
        goto L6952;
        L6928:
        goto L6964;
        L6952:
        goto L7023;
        L6964:
        $Yb1OiRy19=$Yb1BuEt128[0]*$Yb1BuEt128[4];
        goto L7023;
        L7023:
        $Yb1GA=19*17;
        $Yb1GB=$Yb1GA-305;
        $Yb1GC=$Yb1OiRy19==$Yb1GB;
        $Yb1OiRy52=729;
        if(!($Yb1GC))goto L7144;
        goto L7156;
        L7144:
        goto L7180;
        L7156:
        goto L7192;
        L7180:
        goto L7216;
        L7192:
        goto L7228;
        L7216:
        goto L7252;
        L7228:
        goto L7264;
        L7252:
        goto L7288;
        L7264:
        goto L15298;
        L7288:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$AA_______A_['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
        $AA_______AA=$Yb1tIGA;
        $Yb1OiRy21=740;
        $Yb1OiRy53=740;
        $Yb1U=empty($AA_______AA);
        if(!($Yb1U))goto L7623;
        goto L7635;
        L7623:
        goto L7659;
        L7635:
        goto L7671;
        L7659:
        goto L7695;
        L7671:
        goto L7707;
        L7695:
        goto L7731;
        L7707:
        goto L7743;
        L7731:
        goto L7802;
        L7743:
        $Yb1OiRy21=$Yb1BuEt128[3]*$Yb1BuEt128[0];
        goto L7802;
        L7802:
        $Yb1GA=11*16;
        $Yb1GB=$Yb1GA-149;
        $Yb1GC=$Yb1OiRy21==$Yb1GB;
        $Yb1OiRy54=733;
        if(!($Yb1GC))goto L7923;
        goto L7935;
        L7923:
        goto L7959;
        L7935:
        goto L7971;
        L7959:
        goto L7995;
        L7971:
        goto L8007;
        L7995:
        goto L8031;
        L8007:
        goto L8043;
        L8031:
        goto L8067;
        L8043:
        goto L15298;
        L8067:
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA______A__=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA______A_A=$Yb1tIGA;
        unset($Yb1Ec2);
        $Yb1Ec2=array();
        foreach($AA_______AA as $AA______AA_=>$AA______AAA){$Yb1Ec2[$AA______AA_]=$AA______AAA;};
        $Yb12i=0;
        L8353:
        $Yb1GA=$Yb12i<count($Yb1Ec2);
        $Yb1OiRy47=732;
        $Yb1OiRy55=730;
        if(!($Yb1GA))goto L8455;
        goto L8467;
        L8455:
        goto L8491;
        L8467:
        goto L8503;
        L8491:
        goto L8527;
        L8503:
        goto L8539;
        L8527:
        goto L8563;
        L8539:
        goto L8575;
        L8563:
        goto L8634;
        L8575:
        $Yb1OiRy47=$Yb1BuEt128[4]*$Yb1BuEt128[2];
        goto L8634;
        L8634:
        $Yb1GA=2*20;
        $Yb1GB=$Yb1GA-22;
        $Yb1GC=$Yb1OiRy47==$Yb1GB;
        $Yb1OiRy56=729;
        if(!($Yb1GC))goto L8753;
        goto L8765;
        L8753:
        goto L8789;
        L8765:
        goto L8801;
        L8789:
        goto L8825;
        L8801:
        goto L8837;
        L8825:
        goto L8861;
        L8837:
        goto L8873;
        L8861:
        goto L13825;
        L8873:
        unset($Yb1tIGA);
        $Yb1tIGA=array_keys($Yb1Ec2);
        $AA______AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA______AA_[$Yb12i];
        $AA______AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1Ec2[$AA______AA_];
        $AA______AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoUser::getAllDown($AA______AAA['id']);
        $AA_____A___=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $uids=$Yb1tIGA;
        $Yb1OiRy23=732;
        $Yb1GA=!empty($AA_____A___['ids']);
        $Yb1OiRy28=729;
        $Yb1OiRy57=739;
        if(!($Yb1GA))goto L9459;
        goto L9471;
        L9459:
        goto L9495;
        L9471:
        goto L9507;
        L9495:
        goto L9531;
        L9507:
        goto L9543;
        L9531:
        goto L9567;
        L9543:
        goto L9579;
        L9567:
        goto L9603;
        L9579:
        goto L9615;
        L9603:
        goto L9639;
        L9615:
        goto L9651;
        L9639:
        goto L9675;
        L9651:
        goto L9687;
        L9675:
        goto L9746;
        L9687:
        $Yb1OiRy23=$Yb1BuEt128[4]*$Yb1BuEt128[0];
        goto L9746;
        L9746:
        $Yb1GA=17*5;
        $Yb1GB=$Yb1GA-67;
        $Yb1GC=$Yb1OiRy23==$Yb1GB;
        $Yb1OiRy29=741;
        $Yb1OiRy58=739;
        if(!($Yb1GC))goto L9886;
        goto L9898;
        L9886:
        goto L9922;
        L9898:
        goto L9934;
        L9922:
        goto L9958;
        L9934:
        goto L9970;
        L9958:
        goto L9994;
        L9970:
        goto L10006;
        L9994:
        goto L10030;
        L10006:
        goto L10042;
        L10030:
        goto L10066;
        L10042:
        goto L10078;
        L10066:
        goto L10102;
        L10078:
        goto L10114;
        L10102:
        goto L10204;
        L10114:
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_____A___['ids'];
        $uids=$Yb1tIGA;
        goto L10204;
        L10204:
        unset($Yb1tIGA);
        $Yb1tIGA=$AA______AAA['id'];
        $uids[]=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=function($AA_____AA__)use($uids,$smonth_start,$smonth_end,$abonus_set){$Yb1BuEt129=array();$Yb1BuEt129[]=5;$Yb1BuEt129[]=19;$Yb1BuEt129[]=12;$Yb1BuEt129[]=5;$Yb1BuEt129[]=20;$Yb1OiRy103=8019;$Yb1GA=$abonus_set['condition_type']==1;$Yb1GC=(bool)$Yb1GA;if($Yb1GC)goto Yb1eWjgx64;goto Yb1ldMhx64;Yb1eWjgx64:$Yb1GB=$abonus_set['achievement_calculate']==1;$Yb1GC=(bool)$Yb1GB;goto Yb1x63;Yb1ldMhx64:Yb1x63:if($Yb1GC)goto Yb1eWjgx65;goto Yb1ldMhx65;Yb1eWjgx65:$Yb1OiRy103=$Yb1BuEt129[2]*$Yb1BuEt129[1];goto Yb1x62;Yb1ldMhx65:$Yb1OiRy103=$Yb1BuEt129[0]*$Yb1BuEt129[2];Yb1x62:$Yb1GA=16*12;$Yb1GB=$Yb1GA-132;$Yb1GC=$Yb1OiRy103==$Yb1GB;if($Yb1GC)goto Yb1eWjgx67;goto Yb1ldMhx67;Yb1eWjgx67:$Yb1zAvPvPGA=array();$Yb1zAvPvPGA[]='in';$Yb1zAvPvPGA[]=$uids;$Yb1zAvPGB=array();$Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;$AA_____AA__->where($Yb1zAvPGB);goto Yb1x66;Yb1ldMhx67:$Yb1GA=2*16;$Yb1GB=$Yb1GA+196;$Yb1GC=$Yb1OiRy103==$Yb1GB;if($Yb1GC)goto Yb1eWjgx68;goto Yb1ldMhx68;Yb1eWjgx68:$Yb1zAvPvPGA=array();$Yb1zAvPvPGA[]='in';$Yb1zAvPvPGA[]=$uids;$Yb1zAvPGB=array();$Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;$Yb1zAvPvPGC=array();$Yb1zAvPvPGC[]='>';$Yb1zAvPvPGC[]=$smonth_start;$Yb1zAvPGD=array();$Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;$Yb1zAvPvPGE=array();$Yb1zAvPvPGE[]='<';$Yb1zAvPvPGE[]=$smonth_end;$Yb1zAvPGF=array();$Yb1zAvPGF['o.createtime']=$Yb1zAvPvPGE;$AA_____AA__->where($Yb1zAvPGB)->where($Yb1zAvPGD)->where($Yb1zAvPGF);goto Yb1x66;Yb1ldMhx68:Yb1x66:};
        $AA_____A__A=$Yb1tIGA;
        $Yb1zAvPGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=Order::getAchievement($AA_____A__A,$Yb1zAvPGA,$AA_______A_['id']);
        $AA_____A_A_=$Yb1tIGA;
        $Yb1OiRy27=733;
        $Yb1GA=$AA_____A_A_>$AA______A__;
        $Yb1OiRy30=739;
        $Yb1OiRy59=729;
        if(!($Yb1GA))goto L12069;
        goto L12081;
        L12069:
        goto L12105;
        L12081:
        goto L12117;
        L12105:
        goto L12141;
        L12117:
        goto L12153;
        L12141:
        goto L12177;
        L12153:
        goto L12189;
        L12177:
        goto L12213;
        L12189:
        goto L12225;
        L12213:
        goto L12249;
        L12225:
        goto L12261;
        L12249:
        goto L12285;
        L12261:
        goto L12297;
        L12285:
        goto L12356;
        L12297:
        $Yb1OiRy27=$Yb1BuEt128[4]*$Yb1BuEt128[1];
        goto L12403;
        L12356:
        $Yb1OiRy27=$Yb1BuEt128[3]*$Yb1BuEt128[3];
        L12403:
        $Yb1GA=14*8;
        $Yb1GB=$Yb1GA-100;
        $Yb1GC=$Yb1OiRy27==$Yb1GB;
        $Yb1OiRy31=735;
        $Yb1OiRy60=729;
        if(!($Yb1GC))goto L12544;
        goto L12556;
        L12544:
        goto L12580;
        L12556:
        goto L12592;
        L12580:
        goto L12616;
        L12592:
        goto L12628;
        L12616:
        goto L12652;
        L12628:
        goto L12664;
        L12652:
        goto L12688;
        L12664:
        goto L12700;
        L12688:
        goto L12724;
        L12700:
        goto L12736;
        L12724:
        goto L12760;
        L12736:
        goto L12772;
        L12760:
        goto L12940;
        L12772:
        unset($Yb1tIGA);
        $Yb1tIGA=$AA______A__;
        $AA______A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_____A_A_;
        $AA______A__=$Yb1tIGA;
        goto L13779;
        L12940:
        $Yb1GA=5*2;
        $Yb1GB=$Yb1GA+71;
        $Yb1GC=$Yb1OiRy27==$Yb1GB;
        $Yb1OiRy32=748;
        $Yb1OiRy61=741;
        if(!($Yb1GC))goto L13079;
        goto L13091;
        L13079:
        goto L13115;
        L13091:
        goto L13127;
        L13115:
        goto L13151;
        L13127:
        goto L13163;
        L13151:
        goto L13187;
        L13163:
        goto L13199;
        L13187:
        goto L13223;
        L13199:
        goto L13235;
        L13223:
        goto L13259;
        L13235:
        goto L13271;
        L13259:
        goto L13295;
        L13271:
        goto L13307;
        L13295:
        goto L13779;
        L13307:
        $Yb1GA=$AA_____A_A_>$AA______A_A;
        $Yb1OiRy33=731;
        $Yb1OiRy62=735;
        if(!($Yb1GA))goto L13413;
        goto L13425;
        L13413:
        goto L13449;
        L13425:
        goto L13461;
        L13449:
        goto L13485;
        L13461:
        goto L13497;
        L13485:
        goto L13521;
        L13497:
        goto L13533;
        L13521:
        goto L13557;
        L13533:
        goto L13569;
        L13557:
        goto L13593;
        L13569:
        goto L13605;
        L13593:
        goto L13629;
        L13605:
        goto L13641;
        L13629:
        goto L13665;
        L13641:
        goto L13677;
        L13665:
        goto L13767;
        L13677:
        unset($Yb1tIGA);
        $Yb1tIGA=$AA_____A_A_;
        $AA______A_A=$Yb1tIGA;
        goto L13767;
        L13767:
        goto L13779;
        L13779:
        $Yb12i=$Yb12i+1;
        goto L8353;
        L13825:
        $Yb1OiRy50=742;
        $Yb1GA=$AA______A__>=$A_AAAAAA_A_;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1OiRy63=733;
        if(!($Yb1GC))goto L13958;
        goto L13970;
        L13958:
        goto L13994;
        L13970:
        goto L14006;
        L13994:
        goto L14030;
        L14006:
        goto L14042;
        L14030:
        goto L14066;
        L14042:
        goto L14078;
        L14066:
        goto L14156;
        L14078:
        $Yb1GB=$AA______A_A>=$A_AAAAAA_AA;
        $Yb1GC=(bool)$Yb1GB;
        goto L14156;
        L14156:
        $Yb1OiRy64=737;
        if(!($Yb1GC))goto L14202;
        goto L14214;
        L14202:
        goto L14238;
        L14214:
        goto L14250;
        L14238:
        goto L14274;
        L14250:
        goto L14286;
        L14274:
        goto L14310;
        L14286:
        goto L14322;
        L14310:
        goto L14381;
        L14322:
        $Yb1OiRy50=$Yb1BuEt128[3]*$Yb1BuEt128[3];
        goto L14428;
        L14381:
        $Yb1OiRy50=$Yb1BuEt128[4]*$Yb1BuEt128[4];
        L14428:
        $Yb1GA=14*12;
        $Yb1GB=$Yb1GA-132;
        $Yb1GC=$Yb1OiRy50==$Yb1GB;
        $Yb1OiRy65=738;
        if(!($Yb1GC))goto L14549;
        goto L14561;
        L14549:
        goto L14585;
        L14561:
        goto L14597;
        L14585:
        goto L14621;
        L14597:
        goto L14633;
        L14621:
        goto L14657;
        L14633:
        goto L14669;
        L14657:
        goto L14864;
        L14669:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['abonus_auth']=0;
        $Yb1zAvPGA['abonus_auth_time']=time();
        Db::name("bbfx_user")->where("id",$AA_______A_['id'])->update($Yb1zAvPGA);
        goto L15298;
        L14864:
        $Yb1GA=12*5;
        $Yb1GB=$Yb1GA+21;
        $Yb1GC=$Yb1OiRy50==$Yb1GB;
        $Yb1OiRy66=744;
        if(!($Yb1GC))goto L14983;
        goto L14995;
        L14983:
        goto L15019;
        L14995:
        goto L15031;
        L15019:
        goto L15055;
        L15031:
        goto L15067;
        L15055:
        goto L15091;
        L15067:
        goto L15103;
        L15091:
        goto L15298;
        L15103:
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['abonus_auth']=1;
        $Yb1zAvPGA['abonus_auth_time']=time();
        Db::name("bbfx_user")->where("id",$AA_______A_['id'])->update($Yb1zAvPGA);
        goto L15298;
        L15298:
        $Yb11i=$Yb11i+1;
        goto L6209;
        L15344:
        return;
}public static function setContributeCommission($AA____AAA_A)
{
        $__xend_args=array($AA____AAA_A)+func_get_args();
        $AA____AAA_A=$__xend_args[0];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA_____AA_A=$Yb1tIGA;
        $Yb1GA=$AA_____AA_A['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$AA_____AA_A['abonus_rule']!=3;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if (!$Yb1GE) {
            $Yb1GD=$AA_____AA_A['abonus']['contribute_status']!=1;
            $Yb1GE=(bool)$Yb1GD;
        }
        if ($Yb1GE) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=floatval($AA_____AA_A['abonus']['contribute_abonus_reward']);
        $AA_____AAA_=$Yb1tIGA;
        $Yb1GA=$AA_____AAA_/100;
        $Yb1GB=$Yb1GA*floatval($AA____AAA_A['price']);
        unset($Yb1tIGC);
        $Yb1tIGC=$Yb1GB;
        $AA_____AAAA=$Yb1tIGC;
        $Yb1GA=$AA_____AAAA>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["order_id"]=$AA____AAA_A['order_id'];
            $Yb1zAGA["og_id"]=$AA____AAA_A['id'];
            $Yb1zAGA["goods_id"]=$AA____AAA_A['goods_id'];
            $Yb1zAGA["xd_uid"]=$AA____AAA_A['user_id'];
            $Yb1zAGA["money"]=$AA_____AAAA;
            $Yb1zAGA["type"]=13;
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA____A____=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['order_id']=$AA____A____['order_id'];
            $Yb1zAvPGA['og_id']=$AA____A____['og_id'];
            $Yb1zAvPGA['type']=$AA____A____['type'];
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
            $AA____A___A=$Yb1tIGA;
            $Yb1U=empty($AA____A___A);
            if(!($Yb1U))goto L24716;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA____A____);
            $AA____A__A_=$Yb1tIGA;
            $Yb1GA=!empty($AA____A__A_);
            if(!($Yb1GA))goto L24716;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA["uniacid"]=UNIACID;
            $Yb1zAvPGA["status"]=1;
            $Yb1zAvPGA["abonus_auth"]=1;
            $Yb1zAvPGA["is_distributor"]=1;
            $Yb1zAvPGA['distributor_status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,level")->select();
            $AA____A__AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA____A_A__=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA____A_A_A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA____A__AA as $AA____A_AA_=>$AA____A_AAA){$Yb1Ec1[$AA____A_AA_]=$AA____A_AAA;};
            $Yb11i=0;
            L18523:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA____A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA____A_AA_[$Yb11i];
                $AA____A_AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA____A_AA_];
                $AA____A_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=0;
                $AA____AA___=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['sup_uid']=$AA____A_AAA['id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
                $AA____AA__A=$Yb1tIGA;
                $Yb1GA=!empty($AA____AA__A);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_column($AA____AA__A,'id');
                    $AA____AA_A_=$Yb1tIGA;
                    $Yb1zAvPvPGA=array();
                    $Yb1zAvPvPGA[]='in';
                    $Yb1zAvPvPGA[]=$AA____AA_A_;
                    $Yb1zAvPGB=array();
                    $Yb1zAvPGB['o.user_id']=$Yb1zAvPvPGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=Order::getAchievement($Yb1zAvPGB);
                    $AA____AA___=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA____AA___);
                $AA____AA___=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA____AA___;
                $AA____A_A_A[$AA____A_AAA['id']]=$Yb1tIGA;
                $Yb1GA=$AA____A_A__+$AA____AA___;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA____A_A__=$Yb1tIGA;
                $Yb1nWGA=$AA____A_A__;
                $Yb11i=$Yb11i+1;
                goto L18523;
            }
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA____A__AA as $AA____A_AA_=>$AA____A_AAA){$Yb1Ec1[$AA____A_AA_]=$AA____A_AAA;};
            $Yb11i=0;
            L20304:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L24716;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA____A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA____A_AA_[$Yb11i];
            $AA____A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA____A_AA_];
            $AA____A_AAA=$Yb1tIGA;
            $Yb1GA=$AA____A_A_A[$AA____A_AAA['id']]/$AA____A_A__;
            $Yb1GB=$Yb1GA*$AA_____AAAA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA____AA_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=toFixed($AA____AA_AA);
            $AA____AA_AA=$Yb1tIGA;
            $Yb1GA=$AA____AA_AA>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$AA____A_AAA['id'];
                $Yb1zAGA["order_id"]=$AA____AAA_A['order_id'];
                $Yb1zAGA["og_id"]=$AA____AAA_A['id'];
                $Yb1zAGA["goods_id"]=$AA____AAA_A['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA____AAA_A['user_id'];
                $Yb1zAGA["money"]=$AA____AA_AA;
                $Yb1zAGA["type"]=12;
                $Yb1zAGA["level"]=$AA____A_AAA['level'];
                $Yb1zAGA["abonus_pid"]=$AA____A__A_;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA____A____=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['order_id']=$AA____A____['order_id'];
                $Yb1zAvPGA['og_id']=$AA____A____['og_id'];
                $Yb1zAvPGA['type']=$AA____A____['type'];
                $Yb1zAvPGA['user_id']=$AA____A____['user_id'];
                $Yb1zAvPGA['abonus_pid']=$AA____A____['abonus_pid'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA____A___A=$Yb1tIGA;
                $Yb1U=empty($AA____A___A);
                if(!($Yb1U))goto L24634;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[248]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[248]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[248]=$Yb1tIGA;
                    goto L22962;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[248]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[248]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[248]=$Yb1tIGA;
                L22962:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=248;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Tex73";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____0";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                Db::name("bbfx_fenxiao_order")->insert($AA____A____);
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[248];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[248];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[248];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trx73);
                if ($Yb1U) {
                    throw $Yb1Trx73;
                }
                $Yb1U=isset($Yb1Tex73);
                if(!($Yb1U))goto L24634;
                $Yb1Tex73x=1;
                throw $Yb1Tex73;
            }
            L24634:
            $Yb11i=$Yb11i+1;
            goto L20304;
        }
        L24716:
        return;
}public static function setAbonus()
{
        $__xend_args=array()+func_get_args();
        $Yb1BuEt131=array();
        $Yb1BuEt131[]=20;
        $Yb1BuEt131[]=17;
        $Yb1BuEt131[]=3;
        $Yb1BuEt131[]=20;
        $Yb1BuEt131[]=12;
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Yb1GiWq)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox6070"];
            $Ox4215[310]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9250"];
            $Ox9591[310]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9658"];
            $Ox3350[310]=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[310]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[310]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[310]=$Yb1tIGA;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=310;
        $GLOBALS["Ox9250"]="Yb1Tex8u";
        $GLOBALS["Ox9658"]="0xT_____2";
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA____AAAA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA____AAAA_['abonus'];
        $AA____AAAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=intval($AA____AAAAA['reward_calculate']);
        $AA___A_____=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA____AAAAA['qj_abonus_reward'],2);
        $AA___A____A=$Yb1tIGA;
        $Yb1GA=$AA____AAAA_['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$AA____AAAA_['abonus_rule']!=3;
            $Yb1GC=(bool)$Yb1GB;
        }
        $Yb1GE=(bool)$Yb1GC;
        if (!$Yb1GE) {
            $Yb1GD=$AA____AAAAA['condition_type']!=1;
            $Yb1GE=(bool)$Yb1GD;
        }
        $Yb1GG=(bool)$Yb1GE;
        if (!$Yb1GG) {
            $Yb1GF=$AA___A_____==0;
            $Yb1GG=(bool)$Yb1GF;
        }
        $Yb1GI=(bool)$Yb1GG;
        if (!$Yb1GI) {
            $Yb1GH=$AA___A____A<=0;
            $Yb1GI=(bool)$Yb1GH;
        }
        if ($Yb1GI) {
            $Yb1GA=new \Exception("条件不足");
            $Yb1Tex8u=$Yb1GA;
            goto L39965;
        }
        $Yb1zAGA=array();
        $Yb1zAGA['uniacid']=UNIACID;
        $Yb1zAGA['type']=8;
        $Yb1zAGA['extend']=$AA___A_____;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA___A___A_=$Yb1tIGA;
        $Yb1OiRy153=8009;
        $Yb1GA=$AA___A_____==1;
        if ($Yb1GA) {
            $Yb1OiRy153=$Yb1BuEt131[3]*$Yb1BuEt131[0];
            goto L28002;
        }
        $Yb1GA=$AA___A_____==2;
        if ($Yb1GA) {
            $Yb1OiRy153=$Yb1BuEt131[0]*$Yb1BuEt131[3];
            $Yb1OiRy153=3931+$Yb1OiRy153;
            goto L28002;
        }
        $Yb1GA=$AA___A_____==3;
        if ($Yb1GA) {
            $Yb1OiRy153=$Yb1BuEt131[3]*$Yb1BuEt131[0];
            $Yb1OiRy153=1832+$Yb1OiRy153;
            goto L28002;
        }
        $Yb1OiRy153=$Yb1BuEt131[4]*$Yb1BuEt131[2];
        L28002:
        $Yb1GA=9*2;
        $Yb1GB=$Yb1GA+18;
        $Yb1GC=$Yb1OiRy153==$Yb1GB;
        if ($Yb1GC) {
            $Yb1GA=new \Exception("未知奖励计算方式");
            $Yb1Tex8u=$Yb1GA;
            goto L39965;
        }
        $Yb1GA=7*19;
        $Yb1GB=$Yb1GA+4198;
        $Yb1GC=$Yb1OiRy153==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('week');
            $AA___A___AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('week',-1);
            $stime=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___A___AA;
            $etime=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA[]='>';
            $Yb1zAGA[]=$AA___A___AA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___A___A_['createtime']=$Yb1tIGA;
            goto L29847;
        }
        $Yb1GA=3*16;
        $Yb1GB=$Yb1GA+352;
        $Yb1GC=$Yb1OiRy153==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('day');
            $AA___A___AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('day',-1);
            $stime=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___A___AA;
            $etime=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA[]='>';
            $Yb1zAGA[]=$AA___A___AA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___A___A_['createtime']=$Yb1tIGA;
            goto L29847;
        }
        $Yb1GA=16*16;
        $Yb1GB=$Yb1GA+1976;
        $Yb1GC=$Yb1OiRy153==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('month');
            $AA___A___AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=\fast\Date::unixtime('month',-1);
            $stime=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___A___AA;
            $etime=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA[]='>';
            $Yb1zAGA[]=$AA___A___AA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA___A___A_['createtime']=$Yb1tIGA;
        }
        L29847:
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($AA___A___A_)->find();
        $AA___A__A__=$Yb1tIGA;
        $Yb1GA=!empty($AA___A__A__);
        if ($Yb1GA) {
            $Yb1GA=new \Exception("已计算分红");
            $Yb1Tex8u=$Yb1GA;
            goto L39965;
        }
        self::setAbonusAuth();
        unset($Yb1tIGA);
        $Yb1tIGA=function($AA___AAA__A)use($stime,$etime){$Yb1BuEt132=array();$Yb1BuEt132[]=14;$Yb1BuEt132[]=11;$Yb1BuEt132[]=8;$Yb1BuEt132[]=17;$Yb1BuEt132[]=9;$Yb1zAvPvPGA=array();$Yb1zAvPvPGA[]='>';$Yb1zAvPvPGA[]=$stime;$Yb1zAvPGB=array();$Yb1zAvPGB['o.createtime']=$Yb1zAvPvPGA;$Yb1zAvPvPGC=array();$Yb1zAvPvPGC[]='<=';$Yb1zAvPvPGC[]=$etime;$Yb1zAvPGD=array();$Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;$AA___AAA__A->where($Yb1zAvPGB)->where($Yb1zAvPGD);};
        $AA___A__A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Order::getAchievement($AA___A__A_A);
        $AA___A__AA_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA___A__AA_,2);
        $AA___A__AA_=$Yb1tIGA;
        $Yb1GA=$AA___A____A/100;
        $Yb1GB=$Yb1GA*$AA___A__AA_;
        unset($Yb1tIGC);
        $Yb1tIGC=$Yb1GB;
        $AA___A__AAA=$Yb1tIGC;
        unset($Yb1tIGA);
        $Yb1tIGA=round($AA___A__AAA,2);
        $AA___A__AAA=$Yb1tIGA;
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["order_id"]=0;
        $Yb1zAGA["og_id"]=0;
        $Yb1zAGA["goods_id"]=0;
        $Yb1zAGA["xd_uid"]=0;
        $Yb1zAGA["money"]=$AA___A__AAA;
        $Yb1zAGA["type"]=8;
        $Yb1zAGA["is_daozhang"]=0;
        $Yb1zAGA["extend"]=$AA___A_____;
        $Yb1zAGA["createtime"]=time();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA___A__A__=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$AA___A___AA;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $AA___A_A___=$Yb1tIGA;
        $Yb1GA=!empty($AA___A_A___);
        if (!($Yb1GA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=time();
            $AA___A_A__A=$Yb1tIGA;
        } else {
            $Yb1GA=$AA___A___AA+10;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA___A_A__A=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA___A__A__);
        $AA___A_A_A_=$Yb1tIGA;
        $Yb1OiRy193=8008;
        $Yb1GA=$AA___A__AAA>0;
        if ($Yb1GA) {
            $Yb1OiRy193=$Yb1BuEt131[1]*$Yb1BuEt131[4];
        }
        $Yb1GA=1*18;
        $Yb1GB=$Yb1GA+186;
        $Yb1GC=$Yb1OiRy193==$Yb1GB;
        if(!($Yb1GC))goto L40498;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels(1);
        $AA___A_A_AA=$Yb1tIGA;
        $Yb1zAGA=array();
        $Yb1zAGA[]=-1;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA___A_AA__=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA___A_A_AA as $AA___A_AA_A=>$AA___A_AAA_){$Yb1Ec1[$AA___A_AA_A]=$AA___A_AAA_;};
        $Yb11i=0;
        L33393:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA___A_AA_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___A_AA_A[$Yb11i];
            $AA___A_AA_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA___A_AA_A];
            $AA___A_AAA_=$Yb1tIGA;
            if ($AA___A_AAA_['is_abonus']==1) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA___A_AAA_['id'];
                $AA___A_AA__[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L33393;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='in';
        $Yb1zAvPvPGA[]=$AA___A_AA__;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB["uniacid"]=UNIACID;
        $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
        $Yb1zAvPGB["status"]=1;
        $Yb1zAvPGB["abonus_auth"]=1;
        $Yb1zAvPGB["is_distributor"]=1;
        $Yb1zAvPGB['distributor_status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,level")->select();
        $AA___A_AAAA=$Yb1tIGA;
        $Yb1U=empty($AA___A_AAAA);
        if ($Yb1U) {
            $Yb1GA=new \Exception("没有符合条件的分红用户");
            $Yb1Tex8u=$Yb1GA;
            goto L39965;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=intval(count($AA___A_AAAA));
        $AA___AA____=$Yb1tIGA;
        $Yb1vPGA=$AA___A__A__['money']/$AA___AA____;
        unset($Yb1tIGB);
        $Yb1tIGB=round($Yb1vPGA,2);
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1tIGB;
        $AA___AA___A=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA___A_AAAA as $AA___A_AA_A=>$AA___A_AAA_){$Yb1Ec1[$AA___A_AA_A]=$AA___A_AAA_;};
        $Yb11i=0;
        L35193:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if(!($Yb1GA))goto L40498;
        unset($Yb1tIGA);
        $Yb1tIGA=array_keys($Yb1Ec1);
        $AA___A_AA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$AA___A_AA_A[$Yb11i];
        $AA___A_AA_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1Ec1[$AA___A_AA_A];
        $AA___A_AAA_=$Yb1tIGA;
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["user_id"]=$AA___A_AAA_['id'];
        $Yb1zAGA["order_id"]=$AA___A__A__['order_id'];
        $Yb1zAGA["og_id"]=$AA___A__A__['og_id'];
        $Yb1zAGA["goods_id"]=$AA___A__A__['goods_id'];
        $Yb1zAGA["xd_uid"]=$AA___A__A__['xd_uid'];
        $Yb1zAGA["money"]=$AA___AA___A;
        $Yb1zAGA["type"]=7;
        $Yb1zAGA["level"]=$AA___A_AAA_['level'];
        $Yb1zAGA["abonus_pid"]=$AA___A_A_A_;
        $Yb1zAGA["is_daozhang"]=1;
        $Yb1zAGA["status"]=1;
        $Yb1zAGA["dztime"]=$AA___A_A__A;
        $Yb1zAGA["createtime"]=$AA___A_A__A;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA___AA__A_=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['type']=$AA___AA__A_['type'];
        $Yb1zAvPGA['abonus_pid']=$AA___AA__A_['abonus_pid'];
        $Yb1zAvPGA['user_id']=$AA___AA__A_['user_id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
        $AA___AA__AA=$Yb1tIGA;
        $Yb1U=empty($AA___AA__AA);
        if ($Yb1U) {
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[358]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[358]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[358]=$Yb1tIGA;
                goto L37351;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[358]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[358]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[358]=$Yb1tIGA;
            L37351:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=358;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Texa8";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____1";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA___AA__A_);
            $AA___AA_A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___AA__A_;
            $AA___AA_A_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA___AA_A__;
            $AA___AA_A_A['id']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=Fenxiao::getTypeText($AA___AA_A_A['type']);
            $AA___AA_AA_=$Yb1tIGA;
            $Yb1U=empty($AA___AA_AA_);
            if ($Yb1U) {
                unset($Yb1tIGA);
                $Yb1tIGA="佣金结算";
                $AA___AA_AA_=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($AA___AA_A_A['user_id'],$AA___AA_A_A['money'],$AA___AA_A_A['type'],$AA___AA_AA_,$AA___AA_A_A,$AA___A_A__A);
            $AA___AA_AAA=$Yb1tIGA;
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[358];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[358];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[358];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trxa8);
            if ($Yb1U) {
                $Yb1Tex8u=$Yb1Trxa8;
                goto L39965;
            }
            $Yb1U=isset($Yb1Texa8);
            if(!($Yb1U))goto L39895;
            $Yb1Texa8x=1;
            $Yb1Tex8u=$Yb1Texa8;
            goto L39965;
        }
        L39895:
        $Yb11i=$Yb11i+1;
        goto L35193;
        L39965:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[310];
        $GLOBALS["Ox9250"]=$Ox9591[310];
        $GLOBALS["Ox9658"]=$Ox3350[310];
        $Yb1GA=$Yb1Tex8u instanceof \Exception;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Tex8u;
            $AA___AAA___=$Yb1tIGA;
            unset($Yb1Tex8u);
        }
        L40498:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[310];
        $GLOBALS["Ox9250"]=$Ox9591[310];
        $GLOBALS["Ox9658"]=$Ox3350[310];
        $Yb1U=isset($Yb1Trx8u);
        if ($Yb1U) {
            throw $Yb1Trx8u;
        }
        $Yb1U=isset($Yb1Tex8u);
        if ($Yb1U) {
            $Yb1Tex8ux=1;
            throw $Yb1Tex8u;
        }
        return;
}public static function setAbonusCommission($AA__A__A__A,$AA__A__A_A_,$AA__A__A_AA)
{
        $__xend_args=array($AA__A__A__A,$AA__A__A_A_,$AA__A__A_AA)+func_get_args();
        $AA__A__A__A=$__xend_args[0];
        $AA__A__A_A_=$__xend_args[1];
        $AA__A__A_AA=$__xend_args[2];
        $Yb1BuEt133=array();
        $Yb1BuEt133[]=10;
        $Yb1BuEt133[]=7;
        $Yb1BuEt133[]=20;
        $Yb1BuEt133[]=15;
        $Yb1BuEt133[]=17;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA___AAA_A_=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=iunserializer($AA__A__A_A_['goods_info']);
        $AA___AAA_AA=$Yb1tIGA;
        $Yb1GA=$AA___AAA_A_['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        $Yb1OiRy282=8013;
        $Yb1GA=$AA___AAA_A_['abonus_rule']==3;
        if ($Yb1GA) {
            $Yb1OiRy282=$Yb1BuEt133[3]*$Yb1BuEt133[3];
            goto L42240;
        }
        $Yb1GA=$AA___AAA_A_['abonus_rule']==2;
        if ($Yb1GA) {
            $Yb1OiRy282=$Yb1BuEt133[0]*$Yb1BuEt133[4];
            goto L42240;
        }
        $Yb1GA=$AA___AAA_A_['abonus_rule']==1;
        if ($Yb1GA) {
            $Yb1OiRy282=$Yb1BuEt133[4]*$Yb1BuEt133[4];
        }
        L42240:
        $Yb1GA=10*20;
        $Yb1GB=$Yb1GA+25;
        $Yb1GC=$Yb1OiRy282==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA=intval($AA___AAA_A_['abonus']['reward_calculate']);
            $AA___AAAA__=$Yb1tIGA;
            $Yb1GA=$AA___AAAA__==0;
            if(!($Yb1GA))goto L57037;
            unset($Yb1tIGA);
            $Yb1tIGA=floatval($AA___AAA_A_['abonus']['qj_abonus_reward']);
            $AA___AAAA_A=$Yb1tIGA;
            $Yb1GA=$AA___AAAA_A/100;
            $Yb1GB=$Yb1GA*floatval($AA__A__A_A_['price']);
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA___AAAAA_=$Yb1tIGA;
            $Yb1GA=$AA___AAAAA_>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["order_id"]=$AA__A__A_A_['order_id'];
                $Yb1zAGA["og_id"]=$AA__A__A_A_['id'];
                $Yb1zAGA["goods_id"]=$AA__A__A_A_['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA__A__A_A_['user_id'];
                $Yb1zAGA["money"]=$AA___AAAAA_;
                $Yb1zAGA["type"]=8;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA___AAAAAA=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['order_id']=$AA___AAAAAA['order_id'];
                $Yb1zAvPGA['og_id']=$AA___AAAAAA['og_id'];
                $Yb1zAvPGA['type']=$AA___AAAAAA['type'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA__A______=$Yb1tIGA;
                $Yb1U=empty($AA__A______);
                if(!($Yb1U))goto L46022;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[447]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[447]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[447]=$Yb1tIGA;
                    goto L44423;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[447]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[447]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[447]=$Yb1tIGA;
                L44423:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=447;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Texcr";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____3";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA___AAAAAA);
                $AA__A_____A=$Yb1tIGA;
                self::setAbonusCommissionItem($AA__A_____A,$AA__A__A_A_);
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[447];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[447];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[447];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trxcr);
                if ($Yb1U) {
                    throw $Yb1Trxcr;
                }
                $Yb1U=isset($Yb1Texcr);
                if(!($Yb1U))goto L46022;
                $Yb1Texcrx=1;
                throw $Yb1Texcr;
            }
            L46022:
            self::setContributeCommission($AA__A__A_A_);
            goto L57037;
        }
        $Yb1GA=7*16;
        $Yb1GB=$Yb1GA+58;
        $Yb1GC=$Yb1OiRy282==$Yb1GB;
        if ($Yb1GC) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB[]='id';
            $Yb1zAvPGB[]='single_purchase_money';
            $Yb1zAvPGB[]='return_rate';
            $Yb1zAvPGB[]='name';
            $Yb1zAvPGB[]='abonus_rate';
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_abonus_rule")->where($Yb1zAvPGA)->field($Yb1zAvPGB)->order('single_purchase_money asc')->select();
            $AA__A____AA=$Yb1tIGA;
            $Yb1U=empty($AA__A____AA);
            if ($Yb1U) {
                return false;
            }
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA__A____AA as $AA__A___A__=>$AA__A___A_A){$Yb1Ec1[$AA__A___A__]=$AA__A___A_A;};
            $Yb11i=0;
            L46934:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L57037;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA__A___A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A___A__[$Yb11i];
            $AA__A___A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA__A___A__];
            $AA__A___A_A=$Yb1tIGA;
            $Yb1GA=$AA__A___A_A['abonus_rate']/100;
            $Yb1GB=$Yb1GA*floatval($AA__A__A_A_['price']);
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $AA___AAAAA_=$Yb1tIGA;
            $Yb1GA=$AA___AAAAA_>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["order_id"]=$AA__A__A_A_['order_id'];
                $Yb1zAGA["og_id"]=$AA__A__A_A_['id'];
                $Yb1zAGA["goods_id"]=$AA__A__A_A_['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA__A__A_A_['user_id'];
                $Yb1zAGA["money"]=$AA___AAAAA_;
                $Yb1zAGA["type"]=9;
                $Yb1zAGA["level"]=$AA__A___A_A['id'];
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA___AAAAAA=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['order_id']=$AA___AAAAAA['order_id'];
                $Yb1zAvPGA['og_id']=$AA___AAAAAA['og_id'];
                $Yb1zAvPGA['type']=$AA___AAAAAA['type'];
                $Yb1zAvPGA['level']=$AA___AAAAAA['level'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA__A______=$Yb1tIGA;
                $Yb1U=empty($AA__A______);
                if(!($Yb1U))goto L51172;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[463]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[463]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[463]=$Yb1tIGA;
                    goto L49357;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[463]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[463]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[463]=$Yb1tIGA;
                L49357:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=463;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Texd8";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____4";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA___AAAAAA);
                $AA__A_____A=$Yb1tIGA;
                self::setAbonusCommissionItem($AA__A_____A,$AA__A__A_A_);
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[463];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[463];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[463];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trxd8);
                if ($Yb1U) {
                    throw $Yb1Trxd8;
                }
                $Yb1U=isset($Yb1Texd8);
                if(!($Yb1U))goto L51172;
                $Yb1Texd8x=1;
                throw $Yb1Texd8;
            }
            L51172:
            $Yb11i=$Yb11i+1;
            goto L46934;
        }
        $Yb1GA=2*7;
        $Yb1GB=$Yb1GA+275;
        $Yb1GC=$Yb1OiRy282==$Yb1GB;
        if ($Yb1GC) {
            $Yb1GA=$AA___AAA_AA['is_abonus']!=1;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__A___AA_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA__A__A__A as $AA__A___A__=>$AA__A___A_A){$Yb1Ec1[$AA__A___A__]=$AA__A___A_A;};
            $Yb11i=0;
            L51717:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__A___A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A___A__[$Yb11i];
                $AA__A___A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__A___A__];
                $AA__A___A_A=$Yb1tIGA;
                if ($AA__A___A_A['is_abonus']==1) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__A___A_A;
                    $AA__A___AA_[]=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L51717;
            }
            $Yb1GA=!empty($AA__A___AA_);
            if(!($Yb1GA))goto L57037;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA__A___AA_ as $AA__A___A__=>$AA__A___A_A){$Yb1Ec1[$AA__A___A__]=$AA__A___A_A;};
            $Yb11i=0;
            L52667:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L57037;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA__A___A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A___A__[$Yb11i];
            $AA__A___A__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA__A___A__];
            $AA__A___A_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A__A_AA[$AA__A___A_A['id']];
            $AA__A___AAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=floatval($AA__A___AAA['ab_reward']);
            $AA__A__A___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__A__A___;
            $AA___AAAAA_=$Yb1tIGA;
            $Yb1GA=$AA___AAAAA_>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["order_id"]=$AA__A__A_A_['order_id'];
                $Yb1zAGA["og_id"]=$AA__A__A_A_['id'];
                $Yb1zAGA["goods_id"]=$AA__A__A_A_['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA__A__A_A_['user_id'];
                $Yb1zAGA["money"]=$AA___AAAAA_;
                $Yb1zAGA["type"]=8;
                $Yb1zAGA["level"]=$AA__A___A_A['id'];
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA___AAAAAA=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['order_id']=$AA___AAAAAA['order_id'];
                $Yb1zAvPGA['og_id']=$AA___AAAAAA['og_id'];
                $Yb1zAvPGA['type']=$AA___AAAAAA['type'];
                $Yb1zAvPGA['level']=$AA___AAAAAA['level'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA__A______=$Yb1tIGA;
                $Yb1U=empty($AA__A______);
                if(!($Yb1U))goto L56967;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox6070"];
                    $Ox4215[521]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9250"];
                    $Ox9591[521]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$GLOBALS["Ox9658"];
                    $Ox3350[521]=$Yb1tIGA;
                    goto L55152;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox4215[521]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox9591[521]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=null;
                $Ox3350[521]=$Yb1tIGA;
                L55152:
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $Ox5140=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=521;
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="Yb1Texev";
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA="0xT_____5";
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($AA___AAAAAA);
                $AA__A_____A=$Yb1tIGA;
                self::setAbonusCommissionItem($AA__A_____A,$AA__A__A_A_);
                unset($Ox5140);
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox4215[521];
                $GLOBALS["Ox6070"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox9591[521];
                $GLOBALS["Ox9250"]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Ox3350[521];
                $GLOBALS["Ox9658"]=$Yb1tIGA;
                $Yb1U=isset($Yb1Trxev);
                if ($Yb1U) {
                    throw $Yb1Trxev;
                }
                $Yb1U=isset($Yb1Texev);
                if(!($Yb1U))goto L56967;
                $Yb1Texevx=1;
                throw $Yb1Texev;
            }
            L56967:
            $Yb11i=$Yb11i+1;
            goto L52667;
        }
        L57037:
        return;
}public static function setAbonusCommissionItem($AA__AA__AAA,$AA__AA_A___)
{
        $__xend_args=array($AA__AA__AAA,$AA__AA_A___)+func_get_args();
        $AA__AA__AAA=$__xend_args[0];
        $AA__AA_A___=$__xend_args[1];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA__A__AA__=$Yb1tIGA;
        $Yb1GA=$AA__A__AA__['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA["uniacid"]=UNIACID;
        $Yb1zAvPGA["id"]=$AA__AA__AAA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->find();
        $AA__A__AA_A=$Yb1tIGA;
        $Yb1GA=!empty($AA__A__AA_A);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=intval($AA__A__AA__['settlement_abonus_stype']);
            $AA__A__AAA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $AA__A__AAAA=$Yb1tIGA;
            $Yb1GA=$AA__A__AAA_==1;
            if ($Yb1GA) {
                $Yb1vPGA=date('Y-m-d H:i:s') . " +7 day";
                unset($Yb1tIGB);
                $Yb1tIGB=strtotime($Yb1vPGA);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__A__AAAA=$Yb1tIGA;
                goto L58888;
            }
            $Yb1GA=$AA__A__AAA_==2;
            if ($Yb1GA) {
                $Yb1vPGA=date('Y-m-d H:i:s') . " +1 month";
                unset($Yb1tIGB);
                $Yb1tIGB=strtotime($Yb1vPGA);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__A__AAAA=$Yb1tIGA;
            }
            L58888:
            $Yb1GA=$AA__A__AA__['abonus_rule']==2;
            if ($Yb1GA) {
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='<';
                $Yb1zAvPvPGA[]=date("Y-m-d");
                $Yb1zAvPGB=array();
                $Yb1zAvPGB['uniacid']=UNIACID;
                $Yb1zAvPGB['status']=0;
                $Yb1zAvPGB['rule_id']=$AA__A__AA_A['level'];
                $Yb1zAvPGB['sdate']=$Yb1zAvPvPGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_abonus_item")->where($Yb1zAvPGB)->select();
                $AA__A_A____=$Yb1tIGA;
                $Yb1U=empty($AA__A_A____);
                if ($Yb1U) {
                    return false;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=intval(count($AA__A_A____));
                $AA__A_A___A=$Yb1tIGA;
                $Yb1GA=$AA__A__AA_A['money']/$AA__A_A___A;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__A_A__A_=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__A_A____ as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
                $Yb11i=0;
                L59940:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L80062;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                $AA__A_A_A__=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['type']=10;
                $Yb1zAvPGA['abonus_item_pid']=$AA__A_A_A__['id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->sum("money");
                $AA__A_A_A_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__A_A_A_A);
                $AA__A_A_A_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($AA__A_A_A_A,2);
                $AA__A_A_A_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__A_A_A__['total']);
                $AA__A_A_AA_=$Yb1tIGA;
                $Yb1GA=$AA__A_A_A_A+$AA__A_A__A_;
                if ($Yb1GA>=$AA__A_A_AA_) {
                    $Yb1GA=$AA__A_A_AA_-$AA__A_A_A_A;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $AA__A_A_AAA=$Yb1tIGA;
                    goto L61316;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_A__A_;
                $AA__A_A_AAA=$Yb1tIGA;
                L61316:
                unset($Yb1tIGA);
                $Yb1tIGA=round($AA__A_A_AAA,2);
                $AA__A_A_AAA=$Yb1tIGA;
                $Yb1GA=$AA__A_A_AAA>0;
                if ($Yb1GA) {
                    $Yb1zAGA=array();
                    $Yb1zAGA["uniacid"]=UNIACID;
                    $Yb1zAGA["user_id"]=$AA__A_A_A__['user_id'];
                    $Yb1zAGA["order_id"]=$AA__AA_A___['order_id'];
                    $Yb1zAGA["og_id"]=$AA__AA_A___['id'];
                    $Yb1zAGA["goods_id"]=$AA__AA_A___['goods_id'];
                    $Yb1zAGA["xd_uid"]=$AA__AA_A___['user_id'];
                    $Yb1zAGA["money"]=$AA__A_A_AAA;
                    $Yb1zAGA["type"]=10;
                    $Yb1zAGA["level"]=$AA__A_A_A__['rule_id'];
                    $Yb1zAGA["abonus_pid"]=$AA__AA__AAA;
                    $Yb1zAGA["abonus_item_pid"]=$AA__A_A_A__['id'];
                    $Yb1zAGA["is_daozhang"]=0;
                    $Yb1zAGA["dztime"]=$AA__A__AAAA;
                    $Yb1zAGA["createtime"]=time();
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1zAGA;
                    $AA__A_AA___=$Yb1tIGA;
                    $Yb1zAvPGA=array();
                    $Yb1zAvPGA['uniacid']=UNIACID;
                    $Yb1zAvPGA['order_id']=$AA__A_AA___['order_id'];
                    $Yb1zAvPGA['og_id']=$AA__A_AA___['og_id'];
                    $Yb1zAvPGA['abonus_pid']=$AA__A_AA___['abonus_pid'];
                    $Yb1zAvPGA['abonus_item_pid']=$AA__A_AA___['abonus_item_pid'];
                    unset($Yb1tIGA);
                    $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->find();
                    $AA__A_AA__A=$Yb1tIGA;
                    $Yb1U=empty($AA__A_AA__A);
                    if(!($Yb1U))goto L65187;
                    if (isset($GLOBALS["Ox6070"])) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox6070"];
                        $Ox4215[634]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9250"];
                        $Ox9591[634]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9658"];
                        $Ox3350[634]=$Yb1tIGA;
                        goto L63515;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox4215[634]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox9591[634]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox3350[634]=$Yb1tIGA;
                    L63515:
                    unset($Yb1tIGA);
                    $Yb1tIGA=1;
                    $Ox5140=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=634;
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="Yb1Texi4";
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="0xT_____6";
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    Db::name("bbfx_fenxiao_order")->insert($AA__A_AA___);
                    unset($Ox5140);
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox4215[634];
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox9591[634];
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox3350[634];
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    $Yb1U=isset($Yb1Trxi4);
                    if ($Yb1U) {
                        throw $Yb1Trxi4;
                    }
                    $Yb1U=isset($Yb1Texi4);
                    if(!($Yb1U))goto L65187;
                    $Yb1Texi4x=1;
                    throw $Yb1Texi4;
                }
                L65187:
                $Yb11i=$Yb11i+1;
                goto L59940;
            }
            $Yb1GA=$AA__A__AA__['abonus_rule']==3;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoLevel::getLevels(1);
                $AA__A_AA_AA=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]=-1;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AAA__=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__A_AA_AA as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
                $Yb11i=0;
                L65723:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec1);
                    $AA__A_A__AA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                    $AA__A_A__AA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                    $AA__A_A_A__=$Yb1tIGA;
                    if ($AA__A_A_A__['is_abonus']==1) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA__A_A_A__['id'];
                        $AA__A_AAA__[]=$Yb1tIGA;
                    }
                    $Yb11i=$Yb11i+1;
                    goto L65723;
                }
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$AA__A_AAA__;
                $Yb1zAvPGB=array();
                $Yb1zAvPGB["uniacid"]=UNIACID;
                $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
                $Yb1zAvPGB["status"]=1;
                $Yb1zAvPGB["abonus_auth"]=1;
                $Yb1zAvPGB["is_distributor"]=1;
                $Yb1zAvPGB['distributor_status']=1;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,level")->select();
                $AA__A_AAA_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=intval(count($AA__A_AAA_A));
                $AA__A_A___A=$Yb1tIGA;
                $Yb1GA=$AA__A__AA_A['money']/$AA__A_A___A;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__A_A_AAA=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__A_AAA_A as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
                $Yb11i=0;
                L67294:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L80062;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                $AA__A_A_A__=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$AA__A_A_A__['id'];
                $Yb1zAGA["order_id"]=$AA__AA_A___['order_id'];
                $Yb1zAGA["og_id"]=$AA__AA_A___['id'];
                $Yb1zAGA["goods_id"]=$AA__AA_A___['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA__AA_A___['user_id'];
                $Yb1zAGA["money"]=$AA__A_A_AAA;
                $Yb1zAGA["type"]=7;
                $Yb1zAGA["level"]=$AA__A_A_A__['level'];
                $Yb1zAGA["abonus_pid"]=$AA__AA__AAA;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["dztime"]=$AA__A__AAAA;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AA___=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['order_id']=$AA__A_AA___['order_id'];
                $Yb1zAvPGA['og_id']=$AA__A_AA___['og_id'];
                $Yb1zAvPGA['type']=$AA__A_AA___['type'];
                $Yb1zAvPGA['user_id']=$AA__A_AA___['user_id'];
                $Yb1zAvPGA['abonus_pid']=$AA__A_AA___['abonus_pid'];
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::is_existenceCommission1($Yb1zAvPGA);
                $AA__A_AAAA_=$Yb1tIGA;
                $Yb1U=empty($AA__A_AAAA_);
                if ($Yb1U) {
                    if (isset($GLOBALS["Ox6070"])) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox6070"];
                        $Ox4215[690]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9250"];
                        $Ox9591[690]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$GLOBALS["Ox9658"];
                        $Ox3350[690]=$Yb1tIGA;
                        goto L69519;
                    }
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox4215[690]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox9591[690]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=null;
                    $Ox3350[690]=$Yb1tIGA;
                    L69519:
                    unset($Yb1tIGA);
                    $Yb1tIGA=1;
                    $Ox5140=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=690;
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="Yb1Texjp";
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA="0xT_____7";
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    Db::name("bbfx_fenxiao_order")->insert($AA__A_AA___);
                    unset($Ox5140);
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox4215[690];
                    $GLOBALS["Ox6070"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox9591[690];
                    $GLOBALS["Ox9250"]=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Ox3350[690];
                    $GLOBALS["Ox9658"]=$Yb1tIGA;
                    $Yb1U=isset($Yb1Trxjp);
                    if ($Yb1U) {
                        throw $Yb1Trxjp;
                    }
                    $Yb1U=isset($Yb1Texjp);
                    if(!($Yb1U))goto L71179;
                    $Yb1Texjpx=1;
                    throw $Yb1Texjp;
                }
                L71179:
                $Yb11i=$Yb11i+1;
                goto L67294;
            }
            $Yb1GA=$AA__A__AA__['abonus_rule']==1;
            if(!($Yb1GA))goto L80062;
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["level"]=$AA__A__AA_A['level'];
            $Yb1zAGA["is_distributor"]=1;
            $Yb1zAGA['distributor_status']=1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__A_AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoLevel::getLevels(1);
            $AA__A_AA_AA=$Yb1tIGA;
            $Yb1GA=$AA__A__AA__['is_abonus_gld']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_AA_AA[$AA__A__AA_A['level']]['sort'];
                $AA__AA_____=$Yb1tIGA;
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AAA__=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__A_AA_AA as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
                $Yb11i=0;
                L72174:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec1);
                    $AA__A_A__AA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                    $AA__A_A__AA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                    $AA__A_A_A__=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=floatval($AA__A_A_A__['ab_reward']);
                    $AA__AA____A=$Yb1tIGA;
                    $Yb1GA=$AA__A_A_A__['sort']>=$AA__AA_____;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$AA__A_A_A__['is_abonus']==1;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    if ($Yb1GC) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$AA__A_A_A__['id'];
                        $AA__A_AAA__[]=$Yb1tIGA;
                    }
                    $Yb11i=$Yb11i+1;
                    goto L72174;
                }
                $Yb1zAGA=array();
                $Yb1zAGA[]='in';
                $Yb1zAGA[]=$AA__A_AAA__;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AAAAA['level']=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_user")->where($AA__A_AAAAA)->field("id,level,strikeout_multiple")->select();
            $AA__AA___A_=$Yb1tIGA;
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__A_AAA_A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__AA___A_;
            $AA__A_AAA_A=$Yb1tIGA;
            $Yb1GA=$AA__A__AA__['is_abonus_out_amount']==1;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AAA_A=$Yb1tIGA;
                unset($Yb1Ec1);
                $Yb1Ec1=array();
                foreach($AA__AA___A_ as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
                $Yb11i=0;
                L74106:
                $Yb1GA=$Yb11i<count($Yb1Ec1);
                if(!($Yb1GA))goto L75365;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                $AA__A_A_A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($AA__A_AA_AA[$AA__A__AA_A['level']]['abonus_out_amount'],2);
                $AA__AA___AA=$Yb1tIGA;
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['status']=1;
                $Yb1zAvPGA['level']=$AA__A__AA_A['level'];
                $Yb1zAvPGA['user_id']=$AA__A_A_A__['id'];
                $Yb1zAvPGA['type']=7;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->sum("money");
                $AA__AA__A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=round($AA__AA__A__,2);
                $AA__AA__A__=$Yb1tIGA;
                $Yb1GA=$AA__AA__A__<$AA__AA___AA;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__A_A_A__;
                    $AA__A_AAA_A[]=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L74106;
            }
            L75365:
            unset($Yb1tIGA);
            $Yb1tIGA=intval(count($AA__A_AAA_A));
            $AA__A_A___A=$Yb1tIGA;
            $Yb1GA=$AA__A__AA_A['money']/$AA__A_A___A;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $AA__A_A_AAA=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGA["order_id"]=$AA__AA_A___['order_id'];
            $Yb1zAvPGA["og_id"]=$AA__AA_A___['id'];
            $Yb1zAvPGA["type"]=7;
            $Yb1zAvPGA["abonus_pid"]=$AA__AA__AAA;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGA)->field("id,user_id")->select();
            $AA__AA__A_A=$Yb1tIGA;
            $Yb1GA=!empty($AA__AA__A_A);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_skey($AA__AA__A_A,"user_id");
                $AA__AA__A_A=$Yb1tIGA;
                goto L76317;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__AA__A_A=$Yb1tIGA;
            L76317:
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__AA__AA_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($AA__A_AAA_A as $AA__A_A__AA=>$AA__A_A_A__){$Yb1Ec1[$AA__A_A__AA]=$AA__A_A_A__;};
            $Yb11i=0;
            L76566:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__A_A__AA[$Yb11i];
                $AA__A_A__AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$AA__A_A__AA];
                $AA__A_A_A__=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$AA__A_A_A__['id'];
                $Yb1zAGA["order_id"]=$AA__AA_A___['order_id'];
                $Yb1zAGA["og_id"]=$AA__AA_A___['id'];
                $Yb1zAGA["goods_id"]=$AA__AA_A___['goods_id'];
                $Yb1zAGA["xd_uid"]=$AA__AA_A___['user_id'];
                $Yb1zAGA["money"]=$AA__A_A_AAA;
                $Yb1zAGA["type"]=7;
                $Yb1zAGA["level"]=$AA__A__AA_A['level'];
                $Yb1zAGA["abonus_pid"]=$AA__AA__AAA;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["dztime"]=$AA__A__AAAA;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $AA__A_AA___=$Yb1tIGA;
                if (empty($AA__AA__A_A[$AA__A_A_A__['id']])) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$AA__A_AA___;
                    $AA__AA__AA_[]=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L76566;
            }
            $Yb1GA=!empty($AA__AA__AA_);
            if(!($Yb1GA))goto L80062;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[772]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[772]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[772]=$Yb1tIGA;
                goto L78591;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[772]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[772]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[772]=$Yb1tIGA;
            L78591:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=772;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Texm2";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____8";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertAll($AA__AA__AA_);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[772];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[772];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[772];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trxm2);
            if ($Yb1U) {
                throw $Yb1Trxm2;
            }
            $Yb1U=isset($Yb1Texm2);
            if(!($Yb1U))goto L80062;
            $Yb1Texm2x=1;
            throw $Yb1Texm2;
        }
        L80062:
        return;
}public static function setAbonusRuleCommission($AA__AAA_A_A,$AA__AAA_AA_)
{
        $__xend_args=array($AA__AAA_A_A,$AA__AAA_AA_)+func_get_args();
        $AA__AAA_A_A=$__xend_args[0];
        $AA__AAA_AA_=$__xend_args[1];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $AA__AA_A__A=$Yb1tIGA;
        $Yb1GA=$AA__AA_A__A['status']!=1;
        $Yb1GC=(bool)$Yb1GA;
        if (!$Yb1GC) {
            $Yb1GB=$AA__AA_A__A['abonus_rule']!=2;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=floatval($AA__AAA_A_A['price']);
        $AA__AA_A_A_=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA__AAA_AA_ as $AA__AA_A_AA=>$AA__AA_AA__){$Yb1Ec1[$AA__AA_A_AA]=$AA__AA_AA__;};
        $Yb11i=0;
        L81078:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA__AA_A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__AA_A_AA[$Yb11i];
            $AA__AA_A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA__AA_A_AA];
            $AA__AA_AA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=iunserializer($AA__AA_AA__['goods_info']);
            $AA__AA_AA_A=$Yb1tIGA;
            $Yb1GA=$AA__AA_AA_A['is_abonus']!=1;
            if ($Yb1GA) {
                $Yb1GA=$AA__AA_A_A_-floatval($AA__AA_AA__['price']);
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $AA__AA_A_A_=$Yb1tIGA;
                $Yb1nWGA=$AA__AA_A_A_;
            }
            $Yb11i=$Yb11i+1;
            goto L81078;
        }
        $Yb1GA=$AA__AA_A_A_<=0;
        if ($Yb1GA) {
            return false;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB[]='id';
        $Yb1zAvPGB[]='single_purchase_money';
        $Yb1zAvPGB[]='return_rate';
        $Yb1zAvPGB[]='name';
        $Yb1zAvPGB[]='abonus_rate';
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_abonus_rule")->where($Yb1zAvPGA)->field($Yb1zAvPGB)->order('single_purchase_money asc')->select();
        $AA__AA_AAA_=$Yb1tIGA;
        $Yb1U=empty($AA__AA_AAA_);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA__AA_AAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $AA__AAA____=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($AA__AA_AAA_ as $AA__AA_A_AA=>$AA__AA_AA__){$Yb1Ec1[$AA__AA_A_AA]=$AA__AA_AA__;};
        $Yb11i=0;
        L83792:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $AA__AA_A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__AA_A_AA[$Yb11i];
            $AA__AA_A_AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$AA__AA_A_AA];
            $AA__AA_AA__=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=floatval($AA__AA_AA__['single_purchase_money']);
            $AA__AAA___A=$Yb1tIGA;
            $Yb1GA=$AA__AA_A_A_>=$AA__AAA___A;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=floatval($AA__AA_AA__['return_rate']);
                $AA__AA_AAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$AA__AA_AA__['id'];
                $AA__AAA____=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L83792;
        }
        $Yb1GA=$AA__AA_AAAA/100;
        $Yb1GB=$AA__AA_A_A_*$Yb1GA;
        unset($Yb1tIGC);
        $Yb1tIGC=$Yb1GB;
        $AA__AAA__A_=$Yb1tIGC;
        $Yb1GA=$AA__AAA__A_>0;
        if ($Yb1GA) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$AA__AAA_A_A['user_id'];
            $Yb1zAGA["order_id"]=$AA__AAA_A_A['id'];
            $Yb1zAGA["total"]=$AA__AAA__A_;
            $Yb1zAGA["sdate"]=date("Y-m-d");
            $Yb1zAGA["info"]=iserializer($AA__AAA_A_A);
            $Yb1zAGA["rule_id"]=$AA__AAA____;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $AA__AAA__AA=$Yb1tIGA;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[919]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[919]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[919]=$Yb1tIGA;
                goto L86618;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[919]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[919]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[919]=$Yb1tIGA;
            L86618:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=919;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Texq9";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____9";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_abonus_item")->insert($AA__AAA__AA);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[919];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[919];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[919];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trxq9);
            if ($Yb1U) {
                throw $Yb1Trxq9;
            }
            $Yb1U=isset($Yb1Texq9);
            if(!($Yb1U))goto L88068;
            $Yb1Texq9x=1;
            throw $Yb1Texq9;
        }
        L88068:
        return;
}public static function is_existenceCommission($AA__AAAA__A,$AA__AAAA_A_,$AA__AAAA_AA,$AA__AAAAA__=0,$AA__AAAAA_A=0)
{
        $__xend_args=array($AA__AAAA__A,$AA__AAAA_A_,$AA__AAAA_AA,$AA__AAAAA__,$AA__AAAAA_A)+func_get_args();
        $AA__AAAA__A=$__xend_args[0];
        $AA__AAAA_A_=$__xend_args[1];
        $AA__AAAA_AA=$__xend_args[2];
        $AA__AAAAA__=$__xend_args[3];
        $AA__AAAAA_A=$__xend_args[4];
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["order_id"]=$AA__AAAA__A;
        $Yb1zAGA["og_id"]=$AA__AAAA_A_;
        $Yb1zAGA["type"]=$AA__AAAA_AA;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $AA__AAA_AAA=$Yb1tIGA;
        $Yb1GA=!empty($AA__AAAAA__);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__AAAAA__;
            $AA__AAA_AAA['user_id']=$Yb1tIGA;
        }
        $Yb1GA=!empty($AA__AAAAA_A);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$AA__AAAAA_A;
            $AA__AAA_AAA['level']=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($AA__AAA_AAA)->find();
        $AA__AAAA___=$Yb1tIGA;
        $Yb1U=empty($AA__AAAA___);
        if ($Yb1U) {
            return false;
        } else {
            return true;
        }
        return;
}
}
