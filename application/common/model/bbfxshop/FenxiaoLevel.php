<?php
// decompiled from FenxiaoLevel.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Db;
class FenxiaoLevel{
public static function getUplevels($AAA__,$AAA_A=[])
{
        $__xend_args=array($AAA__,$AAA_A)+func_get_args();
        $AAA__=$__xend_args[0];
        $AAA_A=$__xend_args[1];
        if (empty($AAA_A)) {
            unset($F9rtIF2);
            $F9rtIF2=\app\common\model\bbfxshop\FenxiaoLevel::getLevels();
            $AAA_A=$F9rtIF2;
        }
        $F9rF2=!is_array($AAA__);
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=User::getInfo($AAA__);
            $AAA__=$F9rtIF2;
        }
        $F9rzAF2=array();
        unset($F9rtIF2);
        $F9rtIF2=$F9rzAF2;
        $AA___=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=false;
        $AA__A=$F9rtIF2;
        $F9rF2=$AAA__['is_distributor']!=1;
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=true;
            $AA__A=$F9rtIF2;
        }
        unset($F9rEc1);
        $F9rEc1=array();
        foreach($AAA_A as $AA_A_=>$AA_AA){$F9rEc1[$AA_A_]=$AA_AA;};
        $F9r1i=0;
        L1518:
        $F9rF2=$F9r1i<count($F9rEc1);
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $AA_A_=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$AA_A_[$F9r1i];
            $AA_A_=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$AA_A_];
            $AA_AA=$F9rtIF2;
            if ($AA__A) {
                unset($F9rtIF2);
                $F9rtIF2=$AA_AA;
                $AA___[]=$F9rtIF2;
            }
            $F9rF2=$AA_AA['id']==$AAA__['level'];
            $F9rF3=(bool)$F9rF2;
            if ($F9rF3) {
                $F9rF3=(bool)empty($AA__A);
            }
            if ($F9rF3) {
                unset($F9rtIF2);
                $F9rtIF2=true;
                $AA__A=$F9rtIF2;
            }
            $F9r1i=$F9r1i+1;
            goto L1518;
        }
        return $AA___;
}public static function getLevel($AAAAA)
{
        $__xend_args=array($AAAAA)+func_get_args();
        $AAAAA=$__xend_args[0];
        $F9rBuEt10=array();
        $F9rBuEt10[]=9;
        $F9rBuEt10[]=11;
        $F9rBuEt10[]=16;
        $F9rBuEt10[]=16;
        $F9rBuEt10[]=2;
        unset($F9rtIF2);
        $F9rtIF2=intval($AAAAA);
        $AAAAA=$F9rtIF2;
        $F9rOiRy29=4096;
        $F9rF2=$AAAAA===0;
        if ($F9rF2) {
            $F9rOiRy29=$F9rBuEt10[3]*$F9rBuEt10[0];
            goto L3917;
        }
        $F9rOiRy29=$F9rBuEt10[0]*$F9rBuEt10[3];
        $F9rOiRy29=2646+$F9rOiRy29;
        L3917:
        $F9rF2=10*10;
        $F9rF3=$F9rF2+44;
        $F9rF4=$F9rOiRy29==$F9rF3;
        if ($F9rF4) {
            unset($F9rtIF2);
            $F9rtIF2=self::getDefaultLevel();
            $AAAA_=$F9rtIF2;
            goto L4434;
        }
        $F9rF2=15*3;
        $F9rF3=$F9rF2+2745;
        $F9rF4=$F9rOiRy29==$F9rF3;
        if ($F9rF4) {
            $F9rzAvPF2=array();
            $F9rzAvPF2['id']=$AAAAA;
            unset($F9rtIF2);
            $F9rtIF2=Db::name("bbfx_fenxiao_level")->where($F9rzAvPF2)->find();
            $AAAA_=$F9rtIF2;
        }
        L4434:
        return $AAAA_;
}public static function getDefaultLevel()
{
        $__xend_args=array()+func_get_args();
        $F9rBuEt11=array();
        $F9rBuEt11[]=3;
        $F9rBuEt11[]=8;
        $F9rBuEt11[]=9;
        $F9rBuEt11[]=4;
        $F9rBuEt11[]=15;
        $F9rzAvPF2=array();
        $F9rzAvPF2['uniacid']=UNIACID;
        unset($F9rtIF2);
        $F9rtIF2=Db::name("bbfx_fenxiao")->where($F9rzAvPF2)->field("id,up_type,default_level,become_agent,become_order_type,become_card,become_goods,become_purchase_money,become_team_achievement,become_cz_balance")->find();
        $A_____=$F9rtIF2;
        $F9rF2=!empty($A_____);
        if ($F9rF2) {
            unset($F9rtIF2);
            $F9rtIF2=iunserializer($A_____['default_level']);
            $A____A=$F9rtIF2;
        } else {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A____A=$F9rtIF2;
        }
        $F9rU=is_null($A____A['conditions']);
        if ($F9rU) {
            unset($F9rtIF2);
            $F9rtIF2=iunserializer($A_____['up_type']);
            $A___A_=$F9rtIF2;
            if (empty($A___A_)) {
                $F9rzAF2=array();
                unset($F9rtIF2);
                $F9rtIF2=$F9rzAF2;
                $A___A_=$F9rtIF2;
            }
            $F9rzAvPF2=array();
            $F9rzAvPF3=array();
            $F9rzAF4=array();
            $F9rzAF4["become_goods"]="";
            $F9rzAF4["level1_distributor"]=0;
            $F9rzAF4["level1_team"]=0;
            $F9rzAF4["level1_achievement"]=0;
            $F9rzAF4["level1_order"]=0;
            $F9rzAF4["team_order"]=0;
            $F9rzAF4["team_user"]=0;
            $F9rzAF4["zhid_level_user"]=$F9rzAvPF2;
            $F9rzAF4["zt_zhid_level_user"]=$F9rzAvPF3;
            $F9rzAF4["upgrade_score"]=0;
            $F9rzAF4["team_achievement"]=0;
            $F9rzAF4["single_purchase_money"]=0;
            $F9rzAF4["purchase_money"]=0;
            $F9rzAF4["apply"]=0;
            $F9rzAF4["level2_distributor"]=0;
            $F9rzAF4["level12_distributor"]=0;
            $F9rzAF4["member_card"]=0;
            $F9rzAF4["xiaoqu_achievement"]=0;
            $F9rzAF4["yajin_money"]=0;
            $F9rzAF4["daqu_achievement"]=0;
            $F9rzAF4["cz_balance"]=0;
            $F9rzAF4["zhitui_upgrade_score"]=0;
            $F9rzAF4["team_upgrade_score"]=0;
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF4;
            $A___AA=$F9rtIF2;
            $F9rF2=$A_____['become_agent']==1;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_goods'];
                $A___AA['become_goods']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=1;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==2;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_purchase_money'];
                $A___AA['purchase_money']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=13;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==3;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_purchase_money'];
                $A___AA['single_purchase_money']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=12;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==4;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=1;
                $A___AA['apply']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=14;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==5;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_team_achievement'];
                $A___AA['team_achievement']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=11;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==6;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_card'];
                $A___AA['member_card']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=17;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==7;
            if ($F9rF2) {
                $F9rzAvPF2=array();
                $F9rzAvPF2['uniacid']=UNIACID;
                unset($F9rtIF2);
                $F9rtIF2=Db::name("bbfx_yajin")->where($F9rzAvPF2)->value("yajin_money");
                $A__A_A=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=round($A__A_A,2);
                $A___AA['yajin_money']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=19;
                $A__A__=$F9rtIF2;
                goto L9616;
            }
            $F9rF2=$A_____['become_agent']==8;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_____['become_cz_balance'];
                $A___AA['cz_balance']=$F9rtIF2;
                unset($F9rtIF2);
                $F9rtIF2=21;
                $A__A__=$F9rtIF2;
            }
            L9616:
            $F9rF2=$A__A__!=0;
            if(!($F9rF2))goto L10341;
            $F9rF2=!in_array($A__A__,$A___A_);
            if(!($F9rF2))goto L10341;
            unset($F9rtIF2);
            $F9rtIF2=$A__A__;
            $A___A_[]=$F9rtIF2;
            $F9rzAvPF2=array();
            $F9rzAvPF2['uniacid']=UNIACID;
            $F9rzAvPF3=array();
            $F9rzAvPF3['up_type']=iserializer($A___A_);
            Db::name("bbfx_fenxiao")->where($F9rzAvPF2)->update($F9rzAvPF3);
        } else {
            unset($F9rtIF2);
            $F9rtIF2=$A____A['conditions'];
            $A___AA=$F9rtIF2;
        }
        L10341:
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['purchase_zd_goods1_single']);
        $A___AA['purchase_zd_goods1_single']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['purchase_zd_goods2_single']);
        $A___AA['purchase_zd_goods2_single']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['team_purchase_zd_goods_single']);
        $A___AA['team_purchase_zd_goods_single']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['zhitui_purchase_zd_goods_single']);
        $A___AA['zhitui_purchase_zd_goods_single']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['purchase_zd_goods1_total']);
        $A___AA['purchase_zd_goods1_total']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['purchase_zd_goods2_total']);
        $A___AA['purchase_zd_goods2_total']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['team_purchase_zd_goods_total']);
        $A___AA['team_purchase_zd_goods_total']=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=intval($A___AA['zhitui_purchase_zd_goods_total']);
        $A___AA['zhitui_purchase_zd_goods_total']=$F9rtIF2;
        $F9rU=is_null($A___AA['zhitui_upgrade_score']);
        if ($F9rU) {
            unset($F9rtIF2);
            $F9rtIF2=0;
            $A___AA['zhitui_upgrade_score']=$F9rtIF2;
        }
        $F9rU=is_null($A___AA['team_upgrade_score']);
        if ($F9rU) {
            unset($F9rtIF2);
            $F9rtIF2=0;
            $A___AA['team_upgrade_score']=$F9rtIF2;
        }
        $F9rU=empty($A___AA['purchase_zd_goods1']);
        if ($F9rU) {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A___AA['purchase_zd_goods1']=$F9rtIF2;
        }
        $F9rU=empty($A___AA['purchase_zd_goods2']);
        if ($F9rU) {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A___AA['purchase_zd_goods2']=$F9rtIF2;
        }
        $F9rU=empty($A___AA['team_purchase_zd_goods']);
        if ($F9rU) {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A___AA['team_purchase_zd_goods']=$F9rtIF2;
        }
        $F9rU=empty($A___AA['zhitui_purchase_zd_goods']);
        if ($F9rU) {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A___AA['zhitui_purchase_zd_goods']=$F9rtIF2;
        }
        $F9rvPF2=!empty($A____A['title']);
        if (!($F9rvPF2)) {
            $F9rvPF3=$A____A['title'];
        } else {
            $F9rvPF3="默认等级";
        }
        $F9rvPFA=!empty($A____A['thumb']);
        if ($F9rvPFA) {
            $F9rvPFB=$A____A['thumb'];
        } else {
            $F9rvPFB="";
        }
        $F9rvPFI=!empty($A____A['commission1']);
        if ($F9rvPFI) {
            $F9rvPFJ=_number($A____A['commission1'],1);
        } else {
            $F9rvPFJ=0;
        }
        $F9rvPFQ=!empty($A____A['commission2']);
        if ($F9rvPFQ) {
            $F9rvPFR=_number($A____A['commission2'],1);
        } else {
            $F9rvPFR=0;
        }
        $F9rvPFY=!empty($A____A['commission3']);
        if (!($F9rvPFY)) {
            $F9rvPFZ=_number($A____A['commission3'],1);
        } else {
            $F9rvPFZ=0;
        }
        $F9rvPG6=!empty($A____A['commission1_score']);
        if (!($F9rvPG6)) {
            $F9rvPG7=_number($A____A['commission1_score'],1);
        } else {
            $F9rvPG7=0;
        }
        $F9rvPGE=!empty($A____A['commission2_score']);
        if ($F9rvPGE) {
            $F9rvPGF=_number($A____A['commission2_score'],1);
        } else {
            $F9rvPGF=0;
        }
        $F9rvPGM=!empty($A____A['commission3_score']);
        if ($F9rvPGM) {
            $F9rvPGN=_number($A____A['commission3_score'],1);
        } else {
            $F9rvPGN=0;
        }
        $F9rvPGU=!empty($A____A['jc_reward']);
        if (!($F9rvPGU)) {
            $F9rvPGV=_number($A____A['jc_reward'],1);
        } else {
            $F9rvPGV=0;
        }
        $F9rvPH2=!empty($A____A['jd_reward']);
        if ($F9rvPH2) {
            $F9rvPH3=_number($A____A['jd_reward'],1);
        } else {
            $F9rvPH3=0;
        }
        $F9rvPHA=!empty($A____A['pj_reward']);
        if ($F9rvPHA) {
            $F9rvPHB=_number($A____A['pj_reward'],1);
        } else {
            $F9rvPHB=0;
        }
        $F9rvPHI=!empty($A____A['ab_reward']);
        if ($F9rvPHI) {
            $F9rvPHJ=_number($A____A['ab_reward'],1);
        } else {
            $F9rvPHJ=0;
        }
        $F9rvPHQ=!empty($A____A['jd_pingji_reward']);
        $F9rOiRy80=3391;
        if ($F9rvPHQ) {
            $F9rOiRy80=$F9rBuEt11[0]*$F9rBuEt11[2];
            goto L19283;
        }
        $F9rOiRy80=$F9rBuEt11[0]*$F9rBuEt11[2];
        $F9rOiRy80=3064+$F9rOiRy80;
        L19283:
        $F9rHS=12*3;
        $F9rHT=$F9rHS-9;
        if ($F9rOiRy80==$F9rHT) {
            $F9rvPHR=_number($A____A['jd_pingji_reward'],1);
            goto L19600;
        }
        $F9rHV=18*12;
        $F9rHW=$F9rHV+2875;
        if ($F9rOiRy80==$F9rHW) {
            $F9rvPHR=0;
        }
        L19600:
        $F9rvPHY=!empty($A____A['is_jicha']);
        if ($F9rvPHY) {
            $F9rvPHZ=intval($A____A['is_jicha']);
        } else {
            $F9rvPHZ=0;
        }
        $F9rvPI6=!empty($A____A['is_jiandan']);
        $F9rOiRy84=3377;
        if ($F9rvPI6) {
            $F9rOiRy84=$F9rBuEt11[1]*$F9rBuEt11[3];
            goto L20352;
        }
        $F9rOiRy84=$F9rBuEt11[3]*$F9rBuEt11[1];
        $F9rOiRy84=$F9rOiRy84+2798;
        L20352:
        $F9rI8=8*1;
        $F9rI9=$F9rI8+2822;
        if ($F9rOiRy84==$F9rI9) {
            $F9rvPI7=0;
            goto L20661;
        }
        $F9rIB=18*13;
        $F9rIC=$F9rIB-202;
        if ($F9rOiRy84==$F9rIC) {
            $F9rvPI7=intval($A____A['is_jiandan']);
        }
        L20661:
        $F9rvPIE=!empty($A____A['is_pingji']);
        if (!($F9rvPIE)) {
            $F9rvPIF=intval($A____A['is_pingji']);
        } else {
            $F9rvPIF=0;
        }
        $F9rvPIM=!empty($A____A['is_abonus']);
        if ($F9rvPIM) {
            $F9rvPIN=intval($A____A['is_abonus']);
        } else {
            $F9rvPIN=0;
        }
        $F9rvPIU=!empty($A____A['is_management']);
        if ($F9rvPIU) {
            $F9rvPIV=intval($A____A['is_management']);
        } else {
            $F9rvPIV=0;
        }
        $F9rvPJ2=!empty($A____A['repurchase_reward1']);
        if ($F9rvPJ2) {
            $F9rvPJ3=_number($A____A['repurchase_reward1'],1);
        } else {
            $F9rvPJ3=0;
        }
        $F9rvPJA=!empty($A____A['repurchase_reward2']);
        if ($F9rvPJA) {
            $F9rvPJB=_number($A____A['repurchase_reward2'],1);
        } else {
            $F9rvPJB=0;
        }
        $F9rvPJI=!empty($A____A['repurchase_reward3']);
        if ($F9rvPJI) {
            $F9rvPJJ=_number($A____A['repurchase_reward3'],1);
        } else {
            $F9rvPJJ=0;
        }
        $F9rvPJQ=!empty($A____A['management_reward']);
        $F9rOiRy98=3388;
        if ($F9rvPJQ) {
            $F9rOiRy98=$F9rBuEt11[0]*$F9rBuEt11[3];
            goto L24051;
        }
        $F9rOiRy98=$F9rBuEt11[3]*$F9rBuEt11[0];
        $F9rOiRy98=2849+$F9rOiRy98;
        L24051:
        $F9rJS=6*16;
        $F9rJT=$F9rJS-84;
        if ($F9rOiRy98==$F9rJT) {
            $F9rvPJR=_number($A____A['management_reward'],1);
            goto L24369;
        }
        $F9rJV=8*11;
        $F9rJW=$F9rJV+2773;
        if ($F9rOiRy98==$F9rJW) {
            $F9rvPJR=0;
        }
        L24369:
        $F9rvPJY=!empty($A____A['pj_reward_layer']);
        if ($F9rvPJY) {
            $F9rvPJZ=iunserializer($A____A['pj_reward_layer']);
        } else {
            $F9rzAvPF2=array();
            $F9rvPJZ=$F9rzAvPF2;
        }
        $F9rvPK6=!empty($A____A['repurchase_pingji_reward']);
        if ($F9rvPK6) {
            $F9rvPK7=iunserializer($A____A['repurchase_pingji_reward'],1);
        } else {
            $F9rvPK7=0;
        }
        $F9rvPKE=!empty($A____A['is_repurchase_pingji']);
        if (!($F9rvPKE)) {
            $F9rvPKF=intval($A____A['is_repurchase_pingji']);
        } else {
            $F9rvPKF=0;
        }
        $F9rvPKM=!empty($A____A['cloud_warehouse_stock']);
        if ($F9rvPKM) {
            $F9rvPKN=intval($A____A['cloud_warehouse_stock']);
        } else {
            $F9rvPKN=0;
        }
        $F9rvPKU=!empty($A____A['strikeout_multiple']);
        if ($F9rvPKU) {
            $F9rvPKV=_number($A____A['strikeout_multiple'],1);
        } else {
            $F9rvPKV=0;
        }
        $F9rvPL2=!empty($A____A['discount']);
        if (!($F9rvPL2)) {
            $F9rvPL3=_number($A____A['discount'],1);
        } else {
            $F9rvPL3=0;
        }
        $F9rU=empty($A____A['description']);
        if (!($F9rU)) {
            $F9rvPLA='';
        } else {
            $F9rvPLA=$A____A['description'];
        }
        $F9rvPLH=!empty($A____A['is_chaoyue']);
        $F9rOiRy114=3375;
        if ($F9rvPLH) {
            $F9rOiRy114=$F9rBuEt11[1]*$F9rBuEt11[1];
            goto L28399;
        }
        $F9rOiRy114=$F9rBuEt11[1]*$F9rBuEt11[1];
        $F9rOiRy114=$F9rOiRy114+2440;
        L28399:
        $F9rLJ=18*15;
        $F9rLK=$F9rLJ+2234;
        if ($F9rOiRy114==$F9rLK) {
            $F9rvPLI=0;
            goto L28709;
        }
        $F9rLM=5*8;
        $F9rLN=$F9rLM+24;
        if ($F9rOiRy114==$F9rLN) {
            $F9rvPLI=intval($A____A['is_chaoyue']);
        }
        L28709:
        $F9rvPLP=!empty($A____A['cy_reward']);
        if (!($F9rvPLP)) {
            $F9rvPLQ=_number($A____A['cy_reward'],1);
        } else {
            $F9rvPLQ=0;
        }
        $F9rvPLX=!empty($A____A['is_npingji']);
        if (!($F9rvPLX)) {
            $F9rvPLY=intval($A____A['is_npingji']);
        } else {
            $F9rvPLY=0;
        }
        $F9rvPM5=!empty($A____A['npingji_reward']);
        if (!($F9rvPM5)) {
            $F9rvPM6=_number($A____A['npingji_reward'],1);
        } else {
            $F9rvPM6=0;
        }
        $F9rvPMD=!empty($A____A['management_assistant_reward']);
        if (!($F9rvPMD)) {
            $F9rvPME=_number($A____A['management_assistant_reward'],1);
        } else {
            $F9rvPME=0;
        }
        $F9rvPML=!empty($A____A['laddermanage_assistant_reward']);
        if ($F9rvPML) {
            $F9rvPMM=_number($A____A['laddermanage_assistant_reward'],1);
        } else {
            $F9rvPMM=0;
        }
        $F9rvPMT=!empty($A____A['management_pingji_reward']);
        if (!($F9rvPMT)) {
            $F9rvPMU=_number($A____A['management_pingji_reward'],1);
        } else {
            $F9rvPMU=0;
        }
        $F9rvPN1=!empty($A____A['becomedue_time']);
        if (!($F9rvPN1)) {
            $F9rvPN2=intval($A____A['becomedue_time']);
        } else {
            $F9rvPN2=0;
        }
        $F9rvPN9=!empty($A____A['is_abonus_out_amount']);
        if ($F9rvPN9) {
            $F9rvPNA=intval($A____A['is_abonus_out_amount']);
        } else {
            $F9rvPNA=0;
        }
        $F9rvPNH=!empty($A____A['abonus_out_amount']);
        $F9rOiRy132=3386;
        if ($F9rvPNH) {
            $F9rOiRy132=$F9rBuEt11[0]*$F9rBuEt11[2];
            goto L33259;
        }
        $F9rOiRy132=$F9rBuEt11[2]*$F9rBuEt11[0];
        $F9rOiRy132=$F9rOiRy132+762;
        L33259:
        $F9rNJ=18*3;
        $F9rNK=$F9rNJ+735;
        if ($F9rOiRy132==$F9rNK) {
            $F9rvPNI=0;
            goto L33576;
        }
        $F9rNM=20*2;
        $F9rNN=$F9rNM-13;
        if ($F9rOiRy132==$F9rNN) {
            $F9rvPNI=_number($A____A['abonus_out_amount']);
        }
        L33576:
        $F9rvPNP=!empty($A____A['jiandan_recommend_reward']);
        if (!($F9rvPNP)) {
            $F9rvPNQ=_number($A____A['jiandan_recommend_reward']);
        } else {
            $F9rvPNQ=0;
        }
        $F9rzAF3=array();
        $F9rzAF3["id"]=0;
        $F9rzAF3["conditions"]=$A___AA;
        $F9rzAF3["title"]=$F9rvPF3;
        $F9rzAF3["thumb"]=$F9rvPFB;
        $F9rzAF3["commission1"]=$F9rvPFJ;
        $F9rzAF3["commission2"]=$F9rvPFR;
        $F9rzAF3["commission3"]=$F9rvPFZ;
        $F9rzAF3["commission1_score"]=$F9rvPG7;
        $F9rzAF3["commission2_score"]=$F9rvPGF;
        $F9rzAF3["commission3_score"]=$F9rvPGN;
        $F9rzAF3["jc_reward"]=$F9rvPGV;
        $F9rzAF3["jd_reward"]=$F9rvPH3;
        $F9rzAF3["pj_reward"]=$F9rvPHB;
        $F9rzAF3["ab_reward"]=$F9rvPHJ;
        $F9rzAF3["jd_pingji_reward"]=$F9rvPHR;
        $F9rzAF3["is_jicha"]=$F9rvPHZ;
        $F9rzAF3["is_jiandan"]=$F9rvPI7;
        $F9rzAF3["is_pingji"]=$F9rvPIF;
        $F9rzAF3["is_abonus"]=$F9rvPIN;
        $F9rzAF3["is_management"]=$F9rvPIV;
        $F9rzAF3["repurchase_reward1"]=$F9rvPJ3;
        $F9rzAF3["repurchase_reward2"]=$F9rvPJB;
        $F9rzAF3["repurchase_reward3"]=$F9rvPJJ;
        $F9rzAF3["management_reward"]=$F9rvPJR;
        $F9rzAF3["pj_reward_layer"]=$F9rvPJZ;
        $F9rzAF3["repurchase_pingji_reward"]=$F9rvPK7;
        $F9rzAF3["is_repurchase_pingji"]=$F9rvPKF;
        $F9rzAF3["cloud_warehouse_stock"]=$F9rvPKN;
        $F9rzAF3["strikeout_multiple"]=$F9rvPKV;
        $F9rzAF3["discount"]=$F9rvPL3;
        $F9rzAF3["description"]=$F9rvPLA;
        $F9rzAF3["is_chaoyue"]=$F9rvPLI;
        $F9rzAF3["cy_reward"]=$F9rvPLQ;
        $F9rzAF3["is_npingji"]=$F9rvPLY;
        $F9rzAF3["npingji_reward"]=$F9rvPM6;
        $F9rzAF3["management_assistant_reward"]=$F9rvPME;
        $F9rzAF3["laddermanage_assistant_reward"]=$F9rvPMM;
        $F9rzAF3["management_pingji_reward"]=$F9rvPMU;
        $F9rzAF3["becomedue_time"]=$F9rvPN2;
        $F9rzAF3["is_abonus_out_amount"]=$F9rvPNA;
        $F9rzAF3["abonus_out_amount"]=$F9rvPNI;
        $F9rzAF3["jiandan_recommend_reward"]=$F9rvPNQ;
        $F9rzAF3["level"]=0;
        unset($F9rtINX);
        $F9rtINX=$F9rzAF3;
        $A__AA_=$F9rtINX;
        $F9rU=empty($A__AA_['pj_reward_layer']);
        if ($F9rU) {
            $F9rzAF2=array();
            $F9rzAF2['layer0']='';
            $F9rzAF2['layer1']='';
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A__AA_['pj_reward_layer']=$F9rtIF2;
        }
        $F9rF2=$A__AA_['discount']>10;
        $F9rF4=(bool)$F9rF2;
        if (!$F9rF4) {
            $F9rF3=$A__AA_['discount']<=0;
            $F9rF4=(bool)$F9rF3;
        }
        if ($F9rF4) {
            unset($F9rtIF2);
            $F9rtIF2=10;
            $A__AA_['discount']=$F9rtIF2;
        }
        return $A__AA_;
}public static function getLevels($A_AAA_=0)
{
        $__xend_args=array($A_AAA_)+func_get_args();
        $A_AAA_=$__xend_args[0];
        $F9rBuEt12=array();
        $F9rBuEt12[]=6;
        $F9rBuEt12[]=18;
        $F9rBuEt12[]=16;
        $F9rBuEt12[]=7;
        $F9rBuEt12[]=12;
        $F9rzAvPvPF2=array();
        $F9rzAvPvPF2['uniacid']=UNIACID;
        unset($F9rtIF2);
        $F9rtIF2=iunserializer(Db::name("bbfx_mergelevel")->where($F9rzAvPvPF2)->value("status"));
        $A__AAA=$F9rtIF2;
        unset($F9rtIF2);
        $F9rtIF2=self::getDefaultLevel();
        $A_A___=$F9rtIF2;
        $F9rzAvPF2=array();
        $F9rzAvPF2['uniacid']=UNIACID;
        unset($F9rtIF2);
        $F9rtIF2=Db::name("bbfx_fenxiao_level")->where($F9rzAvPF2)->order("level asc,id desc")->select();
        $A_A__A=$F9rtIF2;
        $F9rzAvPF2=array();
        $F9rzAvPF2[]=$A_A___;
        unset($F9rtIF2);
        $F9rtIF2=array_merge($F9rzAvPF2,$A_A__A);
        $A_A__A=$F9rtIF2;
        $F9rOiRy185=5841;
        $F9rF2=$A_AAA_==1;
        if ($F9rF2) {
            $F9rOiRy185=$F9rBuEt12[4]*$F9rBuEt12[4];
            goto L37988;
        }
        $F9rOiRy185=$F9rBuEt12[3]*$F9rBuEt12[4];
        L37988:
        $F9rF2=10*19;
        $F9rF3=$F9rF2-106;
        $F9rF4=$F9rOiRy185==$F9rF3;
        if ($F9rF4) {
            unset($F9rtIF2);
            $F9rtIF2=0;
            $A_A_AA=$F9rtIF2;
            unset($F9rEc1);
            $F9rEc1=array();
            foreach($A_A__A as $A_AA__=>$A_AA_A){$F9rEc1[$A_AA__]=$A_AA_A;};
            $F9r1i=0;
            L38290:
            $F9rF2=$F9r1i<count($F9rEc1);
            if(!($F9rF2))goto L43082;
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $A_AA__=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$A_AA__[$F9r1i];
            $A_AA__=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$A_AA__];
            $A_AA_A=$F9rtIF2;
            $F9rF2=$A__AAA==1;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_AA_A['level'];
                $A_A_AA=$F9rtIF2;
            }
            unset($F9rtIF2);
            $F9rtIF2=$A_A_AA;
            $A_AA_A['sort']=$F9rtIF2;
            $F9roB4=$A_A_AA;
            $F9roB5=$A_A_AA+1;
            unset($F9rtIF2);
            $F9rtIF2=$F9roB5;
            $A_A_AA=$F9rtIF2;
            $F9rF2=$A_AA_A['id']!=0;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['conditions']);
                $A_AA_A['conditions']=$F9rtIF2;
            }
            $F9rF2=!is_array($A_AA_A['pj_reward_layer']);
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['pj_reward_layer']);
                $A_AA_A['pj_reward_layer']=$F9rtIF2;
            }
            $F9rF2=!is_array($A_AA_A['repurchase_pingji_reward']);
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['repurchase_pingji_reward']);
                $A_AA_A['repurchase_pingji_reward']=$F9rtIF2;
            }
            $F9rF2=count($A_A__A)-1;
            if ($A_AA__==$F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=true;
                $A_AA_A['maxLevel']=$F9rtIF2;
            }
            unset($F9rtIF2);
            $F9rtIF2=$A_AA_A;
            $A_A_A_[]=$F9rtIF2;
            $F9r1i=$F9r1i+1;
            goto L38290;
        }
        $F9rF2=11*20;
        $F9rF3=$F9rF2-76;
        $F9rF4=$F9rOiRy185==$F9rF3;
        if ($F9rF4) {
            $F9rzAF2=array();
            unset($F9rtIF2);
            $F9rtIF2=$F9rzAF2;
            $A_A_A_=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=0;
            $A_A_AA=$F9rtIF2;
            unset($F9rEc1);
            $F9rEc1=array();
            foreach($A_A__A as $A_AA__=>$A_AA_A){$F9rEc1[$A_AA__]=$A_AA_A;};
            $F9r1i=0;
            L40876:
            $F9rF2=$F9r1i<count($F9rEc1);
            if(!($F9rF2))goto L43082;
            unset($F9rtIF2);
            $F9rtIF2=array_keys($F9rEc1);
            $A_AA__=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$A_AA__[$F9r1i];
            $A_AA__=$F9rtIF2;
            unset($F9rtIF2);
            $F9rtIF2=$F9rEc1[$A_AA__];
            $A_AA_A=$F9rtIF2;
            $F9rF2=$A__AAA==1;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=$A_AA_A['level'];
                $A_A_AA=$F9rtIF2;
            }
            unset($F9rtIF2);
            $F9rtIF2=$A_A_AA;
            $A_AA_A['sort']=$F9rtIF2;
            $F9roB3=$A_A_AA;
            $F9roB4=$A_A_AA+1;
            unset($F9rtIF2);
            $F9rtIF2=$F9roB4;
            $A_A_AA=$F9rtIF2;
            $F9rF2=$A_AA_A['id']!=0;
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['conditions']);
                $A_AA_A['conditions']=$F9rtIF2;
            }
            $F9rF2=!is_array($A_AA_A['pj_reward_layer']);
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['pj_reward_layer']);
                $A_AA_A['pj_reward_layer']=$F9rtIF2;
            }
            $F9rF2=!is_array($A_AA_A['repurchase_pingji_reward']);
            if ($F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=iunserializer($A_AA_A['repurchase_pingji_reward']);
                $A_AA_A['repurchase_pingji_reward']=$F9rtIF2;
            }
            $F9rF2=count($A_A__A)-1;
            if ($A_AA__==$F9rF2) {
                unset($F9rtIF2);
                $F9rtIF2=true;
                $A_AA_A['maxLevel']=$F9rtIF2;
            }
            unset($F9rtIF2);
            $F9rtIF2=$A_AA_A;
            $A_A_A_[$A_AA_A['id']]=$F9rtIF2;
            $F9r1i=$F9r1i+1;
            goto L40876;
        }
        L43082:
        return $A_A_A_;
}
}
