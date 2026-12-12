<?php
// decompiled from Paihangbang.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoLevel;use app\common\model\bbfxshop\FenxiaoUser;
class Paihangbang extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A___AAAA_A=$Yb1tIGA;
        if (empty($A___AAAA_A)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A___AAAA_A=$Yb1tIGA;
        }
        if (!in_array('paihangbang',(array)$A___AAAA_A['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($A___AAAA_A['paihangbang'] ?? null);
}public static function getRankingUser($A__A_A____=true)
{
        $__xend_args=array($A__A_A____)+func_get_args();
        $A__A_A____=$__xend_args[0];
        $Yb1BuEt55=array();
        $Yb1BuEt55[]=3;
        $Yb1BuEt55[]=12;
        $Yb1BuEt55[]=16;
        $Yb1BuEt55[]=12;
        $Yb1BuEt55[]=8;
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A___AAAAA_=$Yb1tIGA;
        $Yb1GA=$A___AAAAA_['status']!=1;
        if ($Yb1GA) {
            return __json(1,'未开启排行榜');
        }
        $Yb1OiRy13=4106;
        $Yb1GA=$A___AAAAA_['achievement_time']==3;
        if ($Yb1GA) {
            $Yb1OiRy13=$Yb1BuEt55[2]*$Yb1BuEt55[3];
            goto L1936;
        }
        $Yb1GA=$A___AAAAA_['achievement_time']==2;
        if ($Yb1GA) {
            $Yb1OiRy13=$Yb1BuEt55[3]*$Yb1BuEt55[4];
            goto L1936;
        }
        $Yb1OiRy13=$Yb1BuEt55[3]*$Yb1BuEt55[2];
        $Yb1OiRy13=$Yb1OiRy13+3713;
        L1936:
        $Yb1GA=17*8;
        $Yb1GB=$Yb1GA+56;
        $Yb1GC=$Yb1OiRy13==$Yb1GB;
        if ($Yb1GC) {
            if ($A__A_A____) {
                unset($Yb1tIGA);
                $Yb1tIGA=strtotime(date("Y-01-01 00:00:00"));
                $A___AAAAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=strtotime(date("Y-01-01 00:00:00",strtotime("+1 year")));
                $A__A______=$Yb1tIGA;
                goto L4700;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-01-01 00:00:00",strtotime("-1 year")));
            $A___AAAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-01-01 00:00:00"));
            $A__A______=$Yb1tIGA;
            goto L4700;
        }
        $Yb1GA=19*20;
        $Yb1GB=$Yb1GA-284;
        $Yb1GC=$Yb1OiRy13==$Yb1GB;
        if ($Yb1GC) {
            unset($Yb1tIGA);
            $Yb1tIGA="";
            $A__A_____A=$Yb1tIGA;
            if ($A__A_A____) {
                $Yb1vPvPGA=$A__A_____A . " -1 month";
                unset($Yb1tIGB);
                $Yb1tIGB=date("m",strtotime($Yb1vPvPGA));
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A__A____A_=$Yb1tIGA;
                $Yb1GA=$A__A____A_%3;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A__A____AA=$Yb1tIGA;
                goto L3541;
            }
            $Yb1vPvPGA=$A__A_____A . " -1 month";
            unset($Yb1tIGB);
            $Yb1tIGB=date("m",strtotime($Yb1vPvPGA));
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A__A____A_=$Yb1tIGA;
            $Yb1GA=$A__A____A_%3;
            $Yb1GB=$Yb1GA+3;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A__A____AA=$Yb1tIGA;
            L3541:
            $Yb1vPvPvPGA=$A__A_____A . " -";
            $Yb1vPvPvPGB=$Yb1vPvPvPGA . $A__A____AA;
            $Yb1vPvPvPGC=$Yb1vPvPvPGB . " month";
            unset($Yb1tIGD);
            $Yb1tIGD=strtotime(date("Y-m-01 00:00:00",strtotime($Yb1vPvPvPGC)));
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGD;
            $A___AAAAAA=$Yb1tIGA;
            $Yb1vPGA=date("Y-m-01 00:00:00",$A___AAAAAA) . " +3 month";
            unset($Yb1tIGB);
            $Yb1tIGB=strtotime($Yb1vPGA);
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A__A______=$Yb1tIGA;
            goto L4700;
        }
        $Yb1GA=15*18;
        $Yb1GB=$Yb1GA+3635;
        $Yb1GC=$Yb1OiRy13==$Yb1GB;
        if ($Yb1GC) {
            if ($A__A_A____) {
                unset($Yb1tIGA);
                $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
                $A___AAAAAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=strtotime(date("Y-m-01 00:00:00",strtotime("+1 month")));
                $A__A______=$Yb1tIGA;
                goto L4700;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-m-01 00:00:00",strtotime("-1 month")));
            $A___AAAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
            $A__A______=$Yb1tIGA;
        }
        L4700:
        unset($Yb1tIGA);
        $Yb1tIGA=Fenxiao::getSet();
        $A__A___A__=$Yb1tIGA;
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field('id,openid,avatar,nickname,mobile,is_distributor,distributor_status,level,status,sup_uid,createtime,become_distributor_time')->select();
        $A__A___A_A=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=FenxiaoLevel::getLevels(1);
        $A__A___AA_=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A__A___AAA=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A__A___A_A as $A__A__A___=>$A__A__A__A){$Yb1Ec1[$A__A__A___]=$A__A__A__A;};
        $Yb11i=0;
        L5455:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A__A__A___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A__A___[$Yb11i];
            $A__A__A___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A__A__A___];
            $A__A__A__A=$Yb1tIGA;
            $Yb1GA=$A__A__A__A['is_distributor']==1;
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=$A__A__A__A['distributor_status']==1;
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A___AA_[$A__A__A__A['level']]['title'];
                $A__A__A__A['levelname']=$Yb1tIGA;
            } else {
                unset($Yb1tIGA);
                $Yb1tIGA="普通用户";
                $A__A__A__A['levelname']=$Yb1tIGA;
            }
            $Yb1zAGA=array();
            $Yb1zAGA[]=-1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A__A__A_A_=$Yb1tIGA;
            $Yb1GA=$A___AAAAA_['ranking_method']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($A__A__A__A['id']);
                $A__A__A_AA=$Yb1tIGA;
                $Yb1GA=!empty($A__A__A_AA['ids']);
                if(!($Yb1GA))goto L9315;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A__A_AA['ids'];
                $A__A__A_A_=$Yb1tIGA;
            } else {
                $Yb1zAvPGA=array();
                $Yb1zAvPGA['uniacid']=UNIACID;
                $Yb1zAvPGA['status']=1;
                $Yb1zAvPGA['sup_uid']=$A__A__A__A['id'];
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
                $A__A__AA__=$Yb1tIGA;
                $Yb1GA=!empty($A__A__AA__);
                if(!($Yb1GA))goto L9315;
                unset($Yb1tIGA);
                $Yb1tIGA=array_column($A__A__AA__,'id');
                $A__A__A_A_=$Yb1tIGA;
            }
            L9315:
            $Yb1GA=$A__A___A__['selfbuy_achievement']==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A__A__A['id'];
                $A__A__A_A_[]=$Yb1tIGA;
            }
            $Yb1GA=$A___AAAAA_['ranking_method']==1;
            if (!($Yb1GA)) {
                $Yb1zAvPGA=array();
                $Yb1zAvPGA[]='in';
                $Yb1zAvPGA[]=$A__A__A_A_;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]=$A___AAAAAA;
                $Yb1zAvPvPGB[]=$A__A______;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC[]='between';
                $Yb1zAvPGC[]=$Yb1zAvPvPGB;
                $Yb1zAGD=array();
                $Yb1zAGD['o.user_id']=$Yb1zAvPGA;
                $Yb1zAGD['o.createtime']=$Yb1zAvPGC;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGD;
                $A__A__AA_A=$Yb1tIGA;
            } else {
                $Yb1zAvPGA=array();
                $Yb1zAvPGA[]='in';
                $Yb1zAvPGA[]=$A__A__A_A_;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]=$A___AAAAAA;
                $Yb1zAvPvPGB[]=$A__A______;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC[]='between';
                $Yb1zAvPGC[]=$Yb1zAvPvPGB;
                $Yb1zAGD=array();
                $Yb1zAGD['o.user_id']=$Yb1zAvPGA;
                $Yb1zAGD['o.createtime']=$Yb1zAvPGC;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGD;
                $A__A__AA_A=$Yb1tIGA;
            }
            $Yb1zAvPGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($A__A__AA_A,$Yb1zAvPGA,$A__A__A__A['id']);
            $A__A__AAA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($A__A__AAA_,2);
            $A__A__AAA_=$Yb1tIGA;
            $Yb1GA=$A__A__AAA_>0;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A__AAA_;
                $A__A__A__A['achievement']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__A__A__A;
                $A__A___AAA[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L5455;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=array_column($A__A___AAA,'achievement');
        $A__A__AAAA=$Yb1tIGA;
        array_multisort($A__A__AAAA,SORT_DESC,$A__A___AAA);
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A__A___AAA as $A__A__A___=>&$A__A__A__A){$Yb1Ec1[$A__A__A___]=&$A__A__A__A;};
        if (is_array($A__A___AAA)) {
            unset($Yb1tIGA);
            $Yb1tIGA=&$Yb1Ec1;
            $A__A___AAA=&$Yb1tIGA;
        }
        $Yb11i=0;
        L13291:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A__A__A___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A__A___[$Yb11i];
            $A__A__A___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=&$Yb1Ec1[$A__A__A___];
            $A__A__A__A=&$Yb1tIGA;
            $Yb1GA=$A__A__A___+1;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A__A__A__A['ranking']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=date("Y-m-d H:i:s",$A__A__A__A['createtime']);
            $A__A__A__A['createtime']=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=cdnurl($A__A__A__A['avatar']);
            $A__A__A__A['avatar']=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L13291;
        }
        unset($A__A__A__A);
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['list']=$A__A___AAA;
        return __json(1,'操作成功',$Yb1zAvPGA);
}public static function jisuanRewardMmoney($A__A_AA_A_)
{
        $__xend_args=array($A__A_AA_A_)+func_get_args();
        $A__A_AA_A_=$__xend_args[0];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__A_A___A=$Yb1tIGA;
        $Yb1GA=$A__A_A___A['status']!=1;
        if ($Yb1GA) {
            return __json(0,'未开启排行榜');
        }
        $Yb1GA=$A__A_A___A['reward_source']!=1;
        if ($Yb1GA) {
            return __json(0,'结算方式错误',$A__A_A___A);
        }
        $Yb1U=empty($A__A_A___A['reward_buy_goods']);
        if ($Yb1U) {
            return __json(0,'未配置购买商品');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=explode(",",$A__A_A___A['reward_buy_goods']);
        $A__A_A__A_=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A__A_A__A_ as $A__A_A__AA=>&$A__A_A_A__){$Yb1Ec1[$A__A_A__AA]=&$A__A_A_A__;};
        $Yb1U=is_array($A__A_A__A_);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=&$Yb1Ec1;
            $A__A_A__A_=&$Yb1tIGA;
        }
        $Yb11i=0;
        L16227:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A__A_A__AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__A_A__AA[$Yb11i];
            $A__A_A__AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=&$Yb1Ec1[$A__A_A__AA];
            $A__A_A_A__=&$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=intval($A__A_A_A__);
            $A__A_A_A__=$Yb1tIGA;
            $Yb11i=$Yb11i+1;
            goto L16227;
        }
        unset($A__A_A_A__);
        $Yb1GA=!in_array($A__A_AA_A_['goods_id'],$A__A_A__A_);
        if ($Yb1GA) {
            return __json(0,'不是排行榜购买商品');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=max(1,$A__A_AA_A_['total']);
        $A__A_A_A_A=$Yb1tIGA;
        $Yb1GA=$A__A_AA_A_['price']/$A__A_A_A_A;
        unset($Yb1tIGB);
        $Yb1tIGB=$Yb1GA;
        $A__A_A_AA_=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=max(1,intval($A__A_A___A['reward_buy_count']));
        $A__A_A_AAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=0;
        $A__A_AA___=$Yb1tIGA;
        L17631:
        $Yb1GA=$A__A_AA___<$A__A_A_A_A;
        if ($Yb1GA) {
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->setInc("reward_buy_ok",1);
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->setInc("reward_buy_money",$A__A_A_AA_);
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->value("reward_buy_ok");
            $A__A_AA__A=$Yb1tIGA;
            if ($A__A_AA__A>=$A__A_A_AAA) {
                self::setAbonusReward(1);
            }
            $Yb1oB8=$A__A_AA___;
            $Yb1oB9=$A__A_AA___+1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1oB9;
            $A__A_AA___=$Yb1tIGA;
            goto L17631;
        }
        return __json(1,'操作成功');
}public static function task()
{
        $__xend_args=array()+func_get_args();
        self::setAbonusReward();
        return;
}public static function setAbonusReward($A_A_____A_=false)
{
        $__xend_args=array($A_A_____A_)+func_get_args();
        $A_A_____A_=$__xend_args[0];
        $Yb1BuEt58=array();
        $Yb1BuEt58[]=18;
        $Yb1BuEt58[]=4;
        $Yb1BuEt58[]=3;
        $Yb1BuEt58[]=15;
        $Yb1BuEt58[]=19;
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Yb1GiWq)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox6070"];
            $Ox4215[225]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9250"];
            $Ox9591[225]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9658"];
            $Ox3350[225]=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[225]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[225]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[225]=$Yb1tIGA;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=225;
        $GLOBALS["Ox9250"]="Yb1Tex6f";
        $GLOBALS["Ox9658"]="0xT_____0";
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A__A_AA_AA=$Yb1tIGA;
        $Yb1GA=$A__A_AA_AA['status']!=1;
        if ($Yb1GA) {
            $Yb1GA=new \Exception("未开启排行榜");
            $Yb1Tex6f=$Yb1GA;
            goto L40403;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A__A_AA_AA['achievement_time'];
        $A__A_AAA__=$Yb1tIGA;
        $Yb1GA=$A__A_AA_AA['reward_source']==1;
        if (!($Yb1GA)) {
            $Yb1GA=$A_A_____A_!==1;
            if ($Yb1GA) {
                $Yb1GA=new \Exception("未满足进单数1");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=max(1,intval($A__A_AA_AA['reward_buy_count']));
            $A__A_AAA_A=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->value("reward_buy_ok");
            $A__A_AA_AA['reward_buy_ok']=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->value("reward_buy_money");
            $A__A_AAAA_=$Yb1tIGA;
            $Yb1GA=$A__A_AA_AA['reward_buy_ok']<$A__A_AAA_A;
            if ($Yb1GA) {
                $Yb1GA=new \Exception("未满足进单数");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            $Yb1GA=round($A__A_AA_AA['reward_rate'],2)/100;
            $Yb1GB=$A__A_AAAA_*$Yb1GA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A__A_AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="s_1";
            $A__AA_____=$Yb1tIGA;
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->setDec("reward_buy_ok",$A__A_AAA_A);
            $Yb1zAvPGA=array();
            $Yb1zAvPGA['uniacid']=UNIACID;
            $Yb1zAvPGB=array();
            $Yb1zAvPGB['reward_buy_money']=0;
            Db::name("bbfx_paihangbang")->where($Yb1zAvPGA)->update($Yb1zAvPGB);
        } else {
            $Yb1GA=$A__A_AA_AA['is_manual_jiesuan']==1;
            if ($Yb1GA) {
                $Yb1GA=!$A_A_____A_;
                if(!($Yb1GA))goto L21813;
                $Yb1GA=new \Exception("已开启手动分红");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            if ($A_A_____A_) {
                $Yb1GA=new \Exception("已开启自动分红");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            L21813:
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Capitalpool::getSet();
            $A__AA____A=$Yb1tIGA;
            $Yb1GA=$A__AA____A['status']!=1;
            if ($Yb1GA) {
                $Yb1GA=new \Exception("未开启资金池");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            $Yb1vPvPGA='%' . $A__A_AAA__;
            $Yb1vPvPGB=$Yb1vPvPGA . '_%';
            $Yb1zAvPGA=array();
            $Yb1zAvPGA[]='like';
            $Yb1zAvPGA[]=$Yb1vPvPGB;
            $Yb1zAGB=array();
            $Yb1zAGB["uniacid"]=UNIACID;
            $Yb1zAGB["type"]=38;
            $Yb1zAGB["extend"]=$Yb1zAvPGA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1zAGB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A__AA___A_=$Yb1tIGA;
            $Yb1GA=$A__A_AAA__==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=\fast\Date::unixtime('month');
                $A__AA___AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=\fast\Date::unixtime('month',-1);
                $A__AA__A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA___AA;
                $A__AA__A_A=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]='>';
                $Yb1zAGA[]=$A__AA___AA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AA___A_['createtime']=$Yb1tIGA;
                goto L25440;
            }
            $Yb1GA=$A__A_AAA__==2;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA="";
                $A__AA__AA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=false;
                if ($Yb1tIGA) {
                    $Yb1vPvPGA=$A__AA__AA_ . " -1 month";
                    unset($Yb1tIGB);
                    $Yb1tIGB=date("m",strtotime($Yb1vPvPGA));
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A__AA_A___=$Yb1tIGA;
                    $Yb1GA=$A__AA_A___%3;
                    unset($Yb1tIGB);
                    $Yb1tIGB=$Yb1GA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1tIGB;
                    $A__AA_A__A=$Yb1tIGA;
                    goto L24072;
                }
                $Yb1vPvPGA=$A__AA__AA_ . " -1 month";
                unset($Yb1tIGB);
                $Yb1tIGB=date("m",strtotime($Yb1vPvPGA));
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A__AA_A___=$Yb1tIGA;
                $Yb1GA=$A__AA_A___%3;
                $Yb1GB=$Yb1GA+3;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $A__AA_A__A=$Yb1tIGA;
                L24072:
                $Yb1vPvPvPGA=$A__AA__AA_ . " -";
                $Yb1vPvPvPGB=$Yb1vPvPvPGA . $A__AA_A__A;
                $Yb1vPvPvPGC=$Yb1vPvPvPGB . " month";
                unset($Yb1tIGD);
                $Yb1tIGD=strtotime(date("Y-m-01 00:00:00",strtotime($Yb1vPvPvPGC)));
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGD;
                $A__AA__A__=$Yb1tIGA;
                $Yb1vPGA=date("Y-m-01 00:00:00",$A__AA__A__) . " +3 month";
                unset($Yb1tIGB);
                $Yb1tIGB=strtotime($Yb1vPGA);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A__AA__A_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA__A_A;
                $A__AA___AA=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]='>';
                $Yb1zAGA[]=$A__AA___AA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AA___A_['createtime']=$Yb1tIGA;
                goto L25440;
            }
            $Yb1GA=$A__A_AAA__==3;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=\fast\Date::unixtime('year');
                $A__AA___AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=\fast\Date::unixtime('year',-1);
                $A__AA__A__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AA___AA;
                $A__AA__A_A=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]='>';
                $Yb1zAGA[]=$A__AA___AA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AA___A_['createtime']=$Yb1tIGA;
                goto L25440;
            }
            $Yb1GA=new \Exception("计算业绩时间错误");
            $Yb1Tex6f=$Yb1GA;
            goto L40403;
            L25440:
            unset($Yb1tIGA);
            $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($A__AA___A_)->find();
            $A__AA_A_A_=$Yb1tIGA;
            $Yb1GA=!empty($A__AA_A_A_);
            if ($Yb1GA) {
                $Yb1GA=new \Exception("已分红");
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            $Yb1GA=round($A__A_AA_AA['reward_rate'],2)/100;
            $Yb1GB=round($A__AA____A['abonus_money'],2)*$Yb1GA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A__A_AAAAA=$Yb1tIGA;
            $Yb1GA=$A__A_AAAAA>0;
            if ($Yb1GA) {
                $Yb1vPGA=0-$A__A_AAAAA;
                $Yb1vPGB=$A__A_AAA__ . "_";
                $Yb1vPGC=$Yb1vPGB . date("Y-m-d");
                unset($Yb1tIGD);
                $Yb1tIGD=\app\common\model\bbfxshop\Capitalpool::setCapitalpoolMoney(2,0,$Yb1vPGA,"排行榜分红",$Yb1vPGC);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGD;
                $A__AA_A_AA=$Yb1tIGA;
                $Yb1GA=$A__AA_A_AA['code']!=1;
                if(!($Yb1GA))goto L26618;
                $Yb1GA=new \Exception($A__AA_A_AA['message']);
                $Yb1Tex6f=$Yb1GA;
                goto L40403;
            }
            L26618:
            $Yb1GA=$A__A_AAA__ . "_";
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A__AA_____=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=$A__A_AA_AA['reward_rule'];
        $A__AA_AA__=$Yb1tIGA;
        $Yb1U=empty($A__AA_AA__);
        if ($Yb1U) {
            $Yb1GA=new \Exception("未配置分红规则");
            $Yb1Tex6f=$Yb1GA;
            goto L40403;
        }
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["order_id"]=0;
        $Yb1zAGA["og_id"]=0;
        $Yb1zAGA["goods_id"]=0;
        $Yb1zAGA["xd_uid"]=0;
        $Yb1zAGA["money"]=0;
        $Yb1zAGA["type"]=38;
        $Yb1zAGA["is_daozhang"]=0;
        $Yb1zAGA["extend"]=$A__AA_____;
        $Yb1zAGA["createtime"]=time();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A__AA_AA_A=$Yb1tIGA;
        $Yb1GA=$A__A_AAAAA<=0;
        if ($Yb1GA) {
            Db::name("bbfx_fenxiao_order")->insert($A__AA_AA_A);
            $Yb1GA=new \Exception("分红金额为0");
            $Yb1Tex6f=$Yb1GA;
            goto L40403;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=self::getRankingUser(false)['data']['list'];
        $A__AA_AAA_=$Yb1tIGA;
        $Yb1U=empty($A__AA_AAA_);
        if ($Yb1U) {
            Db::name("bbfx_fenxiao_order")->insert($A__AA_AA_A);
            $Yb1GA=new \Exception("没有参与排行榜用户");
            $Yb1Tex6f=$Yb1GA;
            goto L40403;
        }
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A__AA_AAAA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=intval($A__A_AA_AA['reward_ranking']);
        $A__AAA____=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A__AA_AAA_ as $A__AAA___A=>$A__AAA__A_){$Yb1Ec1[$A__AAA___A]=$A__AAA__A_;};
        $Yb11i=0;
        L30629:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A__AAA___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AAA___A[$Yb11i];
            $A__AAA___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A__AAA___A];
            $A__AAA__A_=$Yb1tIGA;
            $Yb1GA=$A__AAA____>=$A__AAA__A_['ranking'];
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA__A_;
                $A__AA_AAAA[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L30629;
        }
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A__AAA__AA=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A__AA_AA__ as $A__AAA___A=>$A__AAA__A_){$Yb1Ec1[$A__AAA___A]=$A__AAA__A_;};
        $Yb11i=0;
        L32063:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A__AAA___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A__AAA___A[$Yb11i];
            $A__AAA___A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A__AAA___A];
            $A__AAA__A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=round($A__AAA__A_['reward'],2);
            $A__AAA_A__=$Yb1tIGA;
            $Yb1GA=$A__AAA_A__<=0;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA__A_['ranking'];
                $A__AAA_A_A=$Yb1tIGA;
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A__AAA_AA_=$Yb1tIGA;
                $Yb1OiRy166=6860;
                $Yb1GA=!empty($A__AAA_A_A);
                if ($Yb1GA) {
                    $Yb1OiRy166=$Yb1BuEt58[2]*$Yb1BuEt58[1];
                    goto L33731;
                }
                $Yb1OiRy166=$Yb1BuEt58[3]*$Yb1BuEt58[4];
                L33731:
                $Yb1GA=13*13;
                $Yb1GB=$Yb1GA-157;
                $Yb1GC=$Yb1OiRy166==$Yb1GB;
                if ($Yb1GC) {
                    unset($Yb1Ec2);
                    $Yb1Ec2=array();
                    foreach($A__AA_AAAA as $A__AAA_AAA=>$A__AAAA___){$Yb1Ec2[$A__AAA_AAA]=$A__AAAA___;};
                    $Yb12i=0;
                    L34122:
                    $Yb1GA=$Yb12i<count($Yb1Ec2);
                    if(!($Yb1GA))goto L36964;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec2);
                    $A__AAA_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AAA_AAA[$Yb12i];
                    $A__AAA_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec2[$A__AAA_AAA];
                    $A__AAAA___=$Yb1tIGA;
                    if (in_array($A__AAAA___['ranking'],$A__AAA_A_A)) {
                        $Yb1GA=!in_array($A__AAAA___['id'],$A__AAA__AA);
                        if(!($Yb1GA))goto L35462;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A__AAAA___;
                        $A__AAA_AA_[]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A__AAAA___['id'];
                        $A__AAA__AA[]=$Yb1tIGA;
                    }
                    L35462:
                    $Yb12i=$Yb12i+1;
                    goto L34122;
                }
                $Yb1GA=17*7;
                $Yb1GB=$Yb1GA+166;
                $Yb1GC=$Yb1OiRy166==$Yb1GB;
                if ($Yb1GC) {
                    unset($Yb1Ec3);
                    $Yb1Ec3=array();
                    foreach($A__AA_AAAA as $A__AAA_AAA=>$A__AAAA___){$Yb1Ec3[$A__AAA_AAA]=$A__AAAA___;};
                    $Yb13i=0;
                    L35910:
                    $Yb1GA=$Yb13i<count($Yb1Ec3);
                    if(!($Yb1GA))goto L36964;
                    unset($Yb1tIGA);
                    $Yb1tIGA=array_keys($Yb1Ec3);
                    $A__AAA_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A__AAA_AAA[$Yb13i];
                    $A__AAA_AAA=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$Yb1Ec3[$A__AAA_AAA];
                    $A__AAAA___=$Yb1tIGA;
                    $Yb1GA=!in_array($A__AAAA___['id'],$A__AAA__AA);
                    if ($Yb1GA) {
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A__AAAA___;
                        $A__AAA_AA_[]=$Yb1tIGA;
                        unset($Yb1tIGA);
                        $Yb1tIGA=$A__AAAA___['id'];
                        $A__AAA__AA[]=$Yb1tIGA;
                    }
                    $Yb13i=$Yb13i+1;
                    goto L35910;
                }
                L36964:
                $Yb1OiRy174=6861;
                $Yb1GA=!empty($A__AAA_AA_);
                if ($Yb1GA) {
                    $Yb1OiRy174=$Yb1BuEt58[4]*$Yb1BuEt58[4];
                }
                $Yb1GA=15*1;
                $Yb1GB=$Yb1GA+346;
                $Yb1GC=$Yb1OiRy174==$Yb1GB;
                if(!($Yb1GC))goto L40256;
                unset($Yb1tIGA);
                $Yb1tIGA=count($A__AAA_AA_);
                $A__AAAA__A=$Yb1tIGA;
                $Yb1GA=$A__AAA_A__/100;
                $Yb1GB=$A__A_AAAAA*$Yb1GA;
                unset($Yb1tIGC);
                $Yb1tIGC=$Yb1GB;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $A__AAAA_A_=$Yb1tIGA;
                $Yb1vPGA=$A__AAAA_A_/$A__AAAA__A;
                unset($Yb1tIGB);
                $Yb1tIGB=round($Yb1vPGA,2);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A__AAAA_AA=$Yb1tIGA;
                unset($Yb1Ec4);
                $Yb1Ec4=array();
                foreach($A__AAA_AA_ as $A__AAA_AAA=>$A__AAAA___){$Yb1Ec4[$A__AAA_AAA]=$A__AAAA___;};
                $Yb14i=0;
                L38064:
                $Yb1GA=$Yb14i<count($Yb1Ec4);
                if(!($Yb1GA))goto L40256;
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec4);
                $A__AAA_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAA_AAA[$Yb14i];
                $A__AAA_AAA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec4[$A__AAA_AAA];
                $A__AAAA___=$Yb1tIGA;
                $Yb1vPGA=$A__A_AAA__ . "_";
                $Yb1vPGB=$Yb1vPGA . $A__AAA___A;
                $Yb1vPGC=$Yb1vPGB . "_";
                $Yb1vPGD=$Yb1vPGC . $A__AAAA___['ranking'];
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A__AAAA___['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=0;
                $Yb1zAGA["money"]=$A__AAAA_AA;
                $Yb1zAGA["type"]=38;
                $Yb1zAGA["is_daozhang"]=0;
                $Yb1zAGA["extend"]=$Yb1vPGD;
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGE);
                $Yb1tIGE=$Yb1zAGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGE;
                $A__AAAAA__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A__AAAAA__);
                $A__AAAAA_A=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAAAA__;
                $A__AAAAAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A__AAAAA_A;
                $A__AAAAAA_['id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::getTypeText($A__AAAAAA_['type']);
                $A__AAAAAAA=$Yb1tIGA;
                if (empty($A__AAAAAAA)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA="佣金结算";
                    $A__AAAAAAA=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A__AAAAAA_['user_id'],$A__AAAAAA_['money'],$A__AAAAAA_['type'],$A__AAAAAAA,$A__AAAAAA_);
                $A_A_______=$Yb1tIGA;
                $Yb14i=$Yb14i+1;
                goto L38064;
            }
            L40256:
            $Yb11i=$Yb11i+1;
            goto L32063;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=__json(1,"操作成功");
        $A__AA_A_AA=$Yb1tIGA;
        goto L41035;
        L40403:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[225];
        $GLOBALS["Ox9250"]=$Ox9591[225];
        $GLOBALS["Ox9658"]=$Ox3350[225];
        $Yb1GA=$Yb1Tex6f instanceof \Exception;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Tex6f;
            $A_A______A=$Yb1tIGA;
            unset($Yb1Tex6f);
            unset($Yb1tIGA);
            $Yb1tIGA=__json(0,$A_A______A->getMessage());
            $A__AA_A_AA=$Yb1tIGA;
        }
        L41035:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[225];
        $GLOBALS["Ox9250"]=$Ox9591[225];
        $GLOBALS["Ox9658"]=$Ox3350[225];
        $Yb1U=isset($Yb1Rtx6fx);
        if ($Yb1U) {
            return $Yb1Rtx6f;
        }
        $Yb1U=isset($Yb1Trx6f);
        if ($Yb1U) {
            throw $Yb1Trx6f;
        }
        $Yb1U=isset($Yb1Tex6f);
        if ($Yb1U) {
            $Yb1Tex6fx=1;
            throw $Yb1Tex6f;
        }
        return $A__AA_A_AA;
}
}
