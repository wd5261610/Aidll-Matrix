<?php
// decompiled from Sinterest.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;
class Sinterest extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($R86tIDI);
        $R86tIDI=$_W['base'];
        $A______A_AA=$R86tIDI;
        if (empty($A______A_AA)) {
            unset($R86tIDI);
            $R86tIDI=\app\common\model\bbfxshop\Common::getConfig(true);
            $A______A_AA=$R86tIDI;
        }
        if (!in_array('sinterest',(array)$A______A_AA['pay_plugin'])) {
            $R86zADI=array();
            return $R86zADI;
        }
        unset($R86tIDI);
        $R86tIDI=$A______A_AA['fenxiao']['texts'];
        $A______A_AA['sinterest']['texts']=$R86tIDI;
        return ($A______A_AA['sinterest'] ?? null);
}public static function settlement()
{
        $__xend_args=array()+func_get_args();
        $R86BuEt88=array();
        $R86BuEt88[]=5;
        $R86BuEt88[]=2;
        $R86BuEt88[]=3;
        $R86BuEt88[]=12;
        $R86BuEt88[]=8;
        $R86GiWq=isset($GLOBALS["Ox6070"]);
        if ($R86GiWq) {
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox6070"];
            $Ox4215[9]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox9250"];
            $Ox9591[9]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox9658"];
            $Ox3350[9]=$R86tIDI;
        } else {
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox4215[9]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox9591[9]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox3350[9]=$R86tIDI;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=9;
        $GLOBALS["Ox9250"]="R86Tex9";
        $GLOBALS["Ox9658"]="0xT_____0";
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $A______AA__=$R86tIDI;
        $R86DI=$A______AA__['status']!=1;
        if ($R86DI) {
            $R86Rtx9=false;
            $R86Rtx9x=1;
            goto L4944;
        }
        unset($R86tIDI);
        $R86tIDI=$A______AA__['settlement_type'];
        $A______AA_A=$R86tIDI;
        $R86zAvPDI=array();
        $R86zAvPDI['uniacid']=UNIACID;
        unset($R86tIDI);
        $R86tIDI=Db::name("bbfx_sinterest")->where($R86zAvPDI)->value("sdate");
        $A______AA__['sdate']=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A______AA__['sdate'];
        $A______AAA_=$R86tIDI;
        $R86U=empty($A______AAA_);
        if ($R86U) {
            unset($R86tIDI);
            $R86tIDI=date("Y-m-d");
            $A______AAA_=$R86tIDI;
        }
        $R86OiRy9=1729;
        $R86DI=$A______AA_A==1;
        if ($R86DI) {
            $R86OiRy9=$R86BuEt88[3]*$R86BuEt88[1];
            goto L3693;
        }
        $R86DI=$A______AA_A==2;
        if ($R86DI) {
            $R86OiRy9=$R86BuEt88[0]*$R86BuEt88[4];
            goto L3693;
        }
        $R86OiRy9=$R86BuEt88[2]*$R86BuEt88[1];
        L3693:
        $R86DI=5*4;
        $R86DJ=$R86DI+4;
        $R86DK=$R86OiRy9==$R86DJ;
        if ($R86DK) {
            self::jiesuanMonth($A______AAA_);
            goto L4215;
        }
        $R86DI=4*5;
        $R86DJ=$R86DI+20;
        $R86DK=$R86OiRy9==$R86DJ;
        if ($R86DK) {
            self::jiesuanYear($A______AAA_);
            goto L4215;
        }
        $R86DI=3*11;
        $R86DJ=$R86DI-27;
        $R86DK=$R86OiRy9==$R86DJ;
        if ($R86DK) {
            self::jiesuanDay($A______AAA_);
        }
        L4215:
        $R86zAvPDI=array();
        $R86zAvPDI['uniacid']=UNIACID;
        $R86zAvPDJ=array();
        $R86zAvPDJ['sdate']=date('Y-m-d');
        Db::name("bbfx_sinterest")->where($R86zAvPDI)->update($R86zAvPDJ);
        L4944:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $R86U=isset($R86Rtx9x);
        if ($R86U) {
            return $R86Rtx9;
        }
        $R86U=isset($R86Trx9);
        if ($R86U) {
            throw $R86Trx9;
        }
        $R86U=isset($R86Tex9);
        if ($R86U) {
            $R86Tex9x=1;
            throw $R86Tex9;
        }
        return true;
}public static function jiesuanDay($A____A_____)
{
        $__xend_args=array($A____A_____)+func_get_args();
        $A____A_____=$__xend_args[0];
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $A_____A____=$R86tIDI;
        $R86DI=$A_____A____['status']!=1;
        $R86DK=(bool)$R86DI;
        $R86DL=!$R86DK;
        if ($R86DL) {
            $R86DJ=$A_____A____['settlement_type']!=0;
            $R86DK=(bool)$R86DJ;
        }
        if ($R86DK) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A_____A____['settlement_balance_rate'];
        $A_____A___A=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A_____A____['settlement_score_rate'];
        $A_____A__A_=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A_____A____['settlement_currency'];
        $A_____A__AA=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=strtotime(date("Y-m-d 00:00:00"));
        $A_____A_A__=$R86tIDI;
        $R86vPDI=$A____A_____ . " 00:00:00 +1 day";
        unset($R86tIDJ);
        $R86tIDJ=strtotime($R86vPDI);
        $A_____A_A_A=$R86tIDJ;
        unset($R86tIDI);
        $R86tIDI=strtotime("2024-11-25 00:00:00");
        $A_____A_AA_=$R86tIDI;
        $R86DI=$A_____A_AA_>$A_____A_A_A;
        $R86DJ=(bool)$R86DI;
        if (!$R86DJ) {
            $R86DJ=(bool)empty($A_____A__AA);
        }
        $R86DN=(bool)$R86DJ;
        if (!$R86DN) {
            $R86DK=!in_array(1,$A_____A__AA);
            $R86DM=(bool)$R86DK;
            if ($R86DM) {
                $R86DL=!in_array(2,$A_____A__AA);
                $R86DM=(bool)$R86DL;
            }
            $R86DN=(bool)$R86DM;
        }
        if ($R86DN) {
            return false;
        }
        $R86zADI=array();
        $R86zADI['uniacid']=UNIACID;
        $R86zADI['status']=1;
        unset($R86tIDI);
        $R86tIDI=$R86zADI;
        $A_____A_AAA=$R86tIDI;
        $R86U=in_array(1,$A_____A__AA);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A_____A_AAA['balance']=$R86tIDI;
        }
        $R86U=in_array(2,$A_____A__AA);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A_____A_AAA['score']=$R86tIDI;
        }
        unset($R86tIDI);
        $R86tIDI=Db::name("bbfx_user")->where($A_____A_AAA)->field("id,balance,score")->select();
        $A_____AA___=$R86tIDI;
        $R86U=empty($A_____AA___);
        if ($R86U) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A_____A____['texts'];
        $A_____AA__A=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI="储值利息";
        $A_____AA_A_=$R86tIDI;
        $R86DI=!empty($A_____AA__A['sinterest_money']);
        if ($R86DI) {
            unset($R86tIDI);
            $R86tIDI=$A_____AA__A['sinterest_money'];
            $A_____AA_A_=$R86tIDI;
        }
        L9669:
        $R86DI=$A_____A_A__>=$A_____A_A_A;
        if ($R86DI) {
            unset($R86Ec2);
            $R86Ec2=array();
            foreach($A_____AA___ as &$A_____AA_AA){$R86Ec2[]=&$A_____AA_AA;};
            $R86U=is_array($A_____AA___);
            if ($R86U) {
                unset($R86tIDI);
                $R86tIDI=&$R86Ec2;
                $A_____AA___=&$R86tIDI;
            }
            $R862i=0;
            L10553:
            $R86DI=$R862i<count($R86Ec2);
            if ($R86DI) {
                $R862Key=array_keys($R86Ec2);
                $R862Key=$R862Key[$R862i];
                unset($R86tIDI);
                $R86tIDI=&$R86Ec2[$R862Key];
                $A_____AA_AA=&$R86tIDI;
                $R86DI=$A_____A_A_A+10;
                unset($R86tIDJ);
                $R86tIDJ=$R86DI;
                unset($R86tIDI);
                $R86tIDI=$R86tIDJ;
                $A_____AAA__=$R86tIDI;
                $R86U=in_array(1,$A_____A__AA);
                if ($R86U) {
                    $R86DI=$A_____A___A/10000;
                    $R86DJ=$R86DI*$A_____AA_AA['balance'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A_____AAA_A=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A_____AAA_A,2);
                    $A_____AAA_A=$R86tIDI;
                    $R86DI=$A_____AAA_A>0;
                    if(!($R86DI))goto L13609;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A_____A_A_A;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A_____AA_AA['id'];
                    $R86zAvPDJ['type']=1;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A_____AAAA_=$R86tIDI;
                    $R86U=empty($A_____AAAA_);
                    if(!($R86U))goto L13609;
                    $R86zAvPDI=array();
                    User::setUserMoney($A_____AA_AA['id'],$A_____AAA_A,1,35,$A_____AA_A_,$R86zAvPDI,$A_____AAA__);
                    $R86DI=$A_____AA_AA['balance']+$A_____AAA_A;
                    unset($R86tIDJ);
                    $R86tIDJ=$R86DI;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDJ;
                    $A_____AA_AA['balance']=$R86tIDI;
                    $R86nWDI=$A_____AA_AA['balance'];
                }
                L13609:
                $R86U=in_array(2,$A_____A__AA);
                if ($R86U) {
                    $R86DI=$A_____A__A_/10000;
                    $R86DJ=$R86DI*$A_____AA_AA['score'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A_____AAAAA=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A_____AAAAA,2);
                    $A_____AAAAA=$R86tIDI;
                    $R86DI=$A_____AAAAA>0;
                    if(!($R86DI))goto L15954;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A_____A_A_A;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A_____AA_AA['id'];
                    $R86zAvPDJ['type']=2;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A_____AAAA_=$R86tIDI;
                    $R86U=empty($A_____AAAA_);
                    if(!($R86U))goto L15954;
                    $R86zAvPDI=array();
                    User::setUserMoney($A_____AA_AA['id'],$A_____AAAAA,1,35,$A_____AA_A_,$R86zAvPDI,$A_____AAA__);
                    $R86DI=$A_____AA_AA['score']+$A_____AAAAA;
                    unset($R86tIDJ);
                    $R86tIDJ=$R86DI;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDJ;
                    $A_____AA_AA['score']=$R86tIDI;
                    $R86nWDI=$A_____AA_AA['score'];
                }
                L15954:
                $R862i=$R862i+1;
                goto L10553;
            }
            $R86vPDI=date("Y-m-d 00:00:00",$A_____A_A_A) . " +1 day";
            unset($R86tIDJ);
            $R86tIDJ=strtotime($R86vPDI);
            unset($R86tIDI);
            $R86tIDI=$R86tIDJ;
            $A_____A_A_A=$R86tIDI;
            goto L9669;
        }
        return true;
}public static function jiesuanMonth($A____AA___A)
{
        $__xend_args=array($A____AA___A)+func_get_args();
        $A____AA___A=$__xend_args[0];
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $A____A____A=$R86tIDI;
        $R86DI=$A____A____A['status']!=1;
        $R86DK=(bool)$R86DI;
        $R86DL=!$R86DK;
        if ($R86DL) {
            $R86DJ=$A____A____A['settlement_type']!=1;
            $R86DK=(bool)$R86DJ;
        }
        if ($R86DK) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A____A____A['settlement_balance_rate'];
        $A____A___A_=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A____A____A['settlement_score_rate'];
        $A____A___AA=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A____A____A['settlement_currency'];
        $A____A__A__=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=strtotime(date("Y-m-d 00:00:00"));
        $A____A__A_A=$R86tIDI;
        $R86vPDI=$A____AA___A . " 00:00:00 +1 month";
        unset($R86tIDJ);
        $R86tIDJ=strtotime($R86vPDI);
        $A____A__AA_=$R86tIDJ;
        unset($R86tIDI);
        $R86tIDI=strtotime("2024-11-25 00:00:00");
        $A____A__AAA=$R86tIDI;
        $R86DI=$A____A__AAA>$A____A__AA_;
        $R86DJ=(bool)$R86DI;
        if (!$R86DJ) {
            $R86DJ=(bool)empty($A____A__A__);
        }
        $R86DN=(bool)$R86DJ;
        if (!$R86DN) {
            $R86DK=!in_array(1,$A____A__A__);
            $R86DM=(bool)$R86DK;
            if ($R86DM) {
                $R86DL=!in_array(2,$A____A__A__);
                $R86DM=(bool)$R86DL;
            }
            $R86DN=(bool)$R86DM;
        }
        if ($R86DN) {
            return false;
        }
        $R86zADI=array();
        $R86zADI['uniacid']=UNIACID;
        $R86zADI['status']=1;
        unset($R86tIDI);
        $R86tIDI=$R86zADI;
        $A____A_A___=$R86tIDI;
        $R86U=in_array(1,$A____A__A__);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A____A_A___['balance']=$R86tIDI;
        }
        $R86U=in_array(2,$A____A__A__);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A____A_A___['score']=$R86tIDI;
        }
        unset($R86tIDI);
        $R86tIDI=Db::name("bbfx_user")->where($A____A_A___)->field("id,balance,score")->select();
        $A____A_A__A=$R86tIDI;
        $R86U=empty($A____A_A__A);
        if ($R86U) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A____A____A['texts'];
        $A____A_A_A_=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI="储值利息";
        $A____A_A_AA=$R86tIDI;
        $R86DI=!empty($A____A_A_A_['sinterest_money']);
        if ($R86DI) {
            unset($R86tIDI);
            $R86tIDI=$A____A_A_A_['sinterest_money'];
            $A____A_A_AA=$R86tIDI;
        }
        L20320:
        $R86DI=$A____A__A_A>=$A____A__AA_;
        if ($R86DI) {
            unset($R86Ec3);
            $R86Ec3=array();
            foreach($A____A_A__A as $A____A_AA__){$R86Ec3[]=$A____A_AA__;};
            $R863i=0;
            L20715:
            $R86DI=$R863i<count($R86Ec3);
            if ($R86DI) {
                $R863Key=array_keys($R86Ec3);
                $R863Key=$R863Key[$R863i];
                unset($R86tIDI);
                $R86tIDI=$R86Ec3[$R863Key];
                $A____A_AA__=$R86tIDI;
                $R86DI=$A____A__AA_+10;
                unset($R86tIDJ);
                $R86tIDJ=$R86DI;
                unset($R86tIDI);
                $R86tIDI=$R86tIDJ;
                $A____A_AA_A=$R86tIDI;
                $R86U=in_array(1,$A____A__A__);
                if ($R86U) {
                    $R86DI=$A____A___A_/10000;
                    $R86DJ=$R86DI*$A____A_AA__['balance'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A____A_AAA_=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A____A_AAA_,2);
                    $A____A_AAA_=$R86tIDI;
                    $R86DI=$A____A_AAA_>0;
                    if(!($R86DI))goto L23561;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A____A__AA_;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A____A_AA__['id'];
                    $R86zAvPDJ['type']=1;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A____A_AAAA=$R86tIDI;
                    $R86U=empty($A____A_AAAA);
                    if(!($R86U))goto L23561;
                    $R86zAvPDI=array();
                    User::setUserMoney($A____A_AA__['id'],$A____A_AAA_,1,35,$A____A_A_AA,$R86zAvPDI,$A____A_AA_A);
                }
                L23561:
                $R86U=in_array(2,$A____A__A__);
                if ($R86U) {
                    $R86DI=$A____A___AA/10000;
                    $R86DJ=$R86DI*$A____A_AA__['score'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A____AA____=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A____AA____,2);
                    $A____AA____=$R86tIDI;
                    $R86DI=$A____AA____>0;
                    if(!($R86DI))goto L25701;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A____A__AA_;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A____A_AA__['id'];
                    $R86zAvPDJ['type']=2;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A____A_AAAA=$R86tIDI;
                    $R86U=empty($A____A_AAAA);
                    if(!($R86U))goto L25701;
                    $R86zAvPDI=array();
                    User::setUserMoney($A____A_AA__['id'],$A____AA____,1,35,$A____A_A_AA,$R86zAvPDI,$A____A_AA_A);
                }
                L25701:
                $R863i=$R863i+1;
                goto L20715;
            }
            $R86vPDI=date("Y-m-d 00:00:00",$A____A__AA_) . " +1 month";
            unset($R86tIDJ);
            $R86tIDJ=strtotime($R86vPDI);
            unset($R86tIDI);
            $R86tIDI=$R86tIDJ;
            $A____A__AA_=$R86tIDI;
            goto L20320;
        }
        return true;
}public static function jiesuanYear($A___A____A_)
{
        $__xend_args=array($A___A____A_)+func_get_args();
        $A___A____A_=$__xend_args[0];
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $A____AA__A_=$R86tIDI;
        $R86DI=$A____AA__A_['status']!=1;
        $R86DK=(bool)$R86DI;
        $R86DL=!$R86DK;
        if ($R86DL) {
            $R86DJ=$A____AA__A_['settlement_type']!=2;
            $R86DK=(bool)$R86DJ;
        }
        if ($R86DK) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A____AA__A_['settlement_balance_rate'];
        $A____AA__AA=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A____AA__A_['settlement_score_rate'];
        $A____AA_A__=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=$A____AA__A_['settlement_currency'];
        $A____AA_A_A=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=strtotime(date("Y-m-d 00:00:00"));
        $A____AA_AA_=$R86tIDI;
        $R86vPDI=$A___A____A_ . " 00:00:00 +1 year";
        unset($R86tIDJ);
        $R86tIDJ=strtotime($R86vPDI);
        $A____AA_AAA=$R86tIDJ;
        unset($R86tIDI);
        $R86tIDI=strtotime("2024-11-25 00:00:00");
        $A____AAA___=$R86tIDI;
        $R86DI=$A____AAA___>$A____AA_AAA;
        $R86DJ=(bool)$R86DI;
        if (!$R86DJ) {
            $R86DJ=(bool)empty($A____AA_A_A);
        }
        $R86DN=(bool)$R86DJ;
        if (!$R86DN) {
            $R86DK=!in_array(1,$A____AA_A_A);
            $R86DM=(bool)$R86DK;
            if ($R86DM) {
                $R86DL=!in_array(2,$A____AA_A_A);
                $R86DM=(bool)$R86DL;
            }
            $R86DN=(bool)$R86DM;
        }
        if ($R86DN) {
            return false;
        }
        $R86zADI=array();
        $R86zADI['uniacid']=UNIACID;
        $R86zADI['status']=1;
        unset($R86tIDI);
        $R86tIDI=$R86zADI;
        $A____AAA__A=$R86tIDI;
        $R86U=in_array(1,$A____AA_A_A);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A____AAA__A['balance']=$R86tIDI;
        }
        $R86U=in_array(2,$A____AA_A_A);
        if ($R86U) {
            $R86zADI=array();
            $R86zADI[]='>';
            $R86zADI[]=0;
            unset($R86tIDI);
            $R86tIDI=$R86zADI;
            $A____AAA__A['score']=$R86tIDI;
        }
        unset($R86tIDI);
        $R86tIDI=Db::name("bbfx_user")->where($A____AAA__A)->field("id,balance,score")->select();
        $A____AAA_A_=$R86tIDI;
        $R86U=empty($A____AAA_A_);
        if ($R86U) {
            return false;
        }
        unset($R86tIDI);
        $R86tIDI=$A____AA__A_['texts'];
        $A____AAA_AA=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI="储值利息";
        $A____AAAA__=$R86tIDI;
        $R86DI=!empty($A____AAA_AA['sinterest_money']);
        if ($R86DI) {
            unset($R86tIDI);
            $R86tIDI=$A____AAA_AA['sinterest_money'];
            $A____AAAA__=$R86tIDI;
        }
        L30062:
        $R86DI=$A____AA_AA_>=$A____AA_AAA;
        if ($R86DI) {
            unset($R86Ec4);
            $R86Ec4=array();
            foreach($A____AAA_A_ as $A____AAAA_A){$R86Ec4[]=$A____AAAA_A;};
            $R864i=0;
            L30458:
            $R86DI=$R864i<count($R86Ec4);
            if ($R86DI) {
                $R864Key=array_keys($R86Ec4);
                $R864Key=$R864Key[$R864i];
                unset($R86tIDI);
                $R86tIDI=$R86Ec4[$R864Key];
                $A____AAAA_A=$R86tIDI;
                $R86DI=$A____AA_AAA+10;
                unset($R86tIDJ);
                $R86tIDJ=$R86DI;
                unset($R86tIDI);
                $R86tIDI=$R86tIDJ;
                $A____AAAAA_=$R86tIDI;
                $R86U=in_array(1,$A____AA_A_A);
                if ($R86U) {
                    $R86DI=$A____AA__AA/10000;
                    $R86DJ=$R86DI*$A____AAAA_A['balance'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A____AAAAAA=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A____AAAAAA,2);
                    $A____AAAAAA=$R86tIDI;
                    $R86DI=$A____AAAAAA>0;
                    if(!($R86DI))goto L33306;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A____AA_AAA;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A____AAAA_A['id'];
                    $R86zAvPDJ['type']=1;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A___A______=$R86tIDI;
                    $R86U=empty($A___A______);
                    if(!($R86U))goto L33306;
                    $R86zAvPDI=array();
                    User::setUserMoney($A____AAAA_A['id'],$A____AAAAAA,1,35,$A____AAAA__,$R86zAvPDI,$A____AAAAA_);
                }
                L33306:
                $R86U=in_array(2,$A____AA_A_A);
                if ($R86U) {
                    $R86DI=$A____AA_A__/10000;
                    $R86DJ=$R86DI*$A____AAAA_A['score'];
                    unset($R86tIDK);
                    $R86tIDK=$R86DJ;
                    unset($R86tIDI);
                    $R86tIDI=$R86tIDK;
                    $A___A_____A=$R86tIDI;
                    unset($R86tIDI);
                    $R86tIDI=round($A___A_____A,2);
                    $A___A_____A=$R86tIDI;
                    $R86DI=$A___A_____A>0;
                    if(!($R86DI))goto L35445;
                    $R86zAvPvPDI=array();
                    $R86zAvPvPDI[]='>';
                    $R86zAvPvPDI[]=$A____AA_AAA;
                    $R86zAvPDJ=array();
                    $R86zAvPDJ['uniacid']=UNIACID;
                    $R86zAvPDJ['user_id']=$A____AAAA_A['id'];
                    $R86zAvPDJ['type']=2;
                    $R86zAvPDJ['item_type']=35;
                    $R86zAvPDJ['createtime']=$R86zAvPvPDI;
                    unset($R86tIDI);
                    $R86tIDI=Db::name("bbfx_money_log")->where($R86zAvPDJ)->find();
                    $A___A______=$R86tIDI;
                    $R86U=empty($A___A______);
                    if(!($R86U))goto L35445;
                    $R86zAvPDI=array();
                    User::setUserMoney($A____AAAA_A['id'],$A___A_____A,1,35,$A____AAAA__,$R86zAvPDI,$A____AAAAA_);
                }
                L35445:
                $R864i=$R864i+1;
                goto L30458;
            }
            $R86vPDI=date("Y-m-d 00:00:00",$A____AA_AAA) . " +1 year";
            unset($R86tIDJ);
            $R86tIDJ=strtotime($R86vPDI);
            unset($R86tIDI);
            $R86tIDI=$R86tIDJ;
            $A____AA_AAA=$R86tIDI;
            goto L30062;
        }
        return true;
}
}
