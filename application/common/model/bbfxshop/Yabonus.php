<?php
// decompiled from Yabonus.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\Order;use app\common\model\bbfxshop\FenxiaoUser;
class Yabonus extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A______AA_=$Yb1tIGA;
        if (empty($A______AA_)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A______AA_=$Yb1tIGA;
        }
        if (!in_array('yabonus',(array)$A______AA_['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($A______AA_['yabonus'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if ($Yb1GiWq) {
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
        self::setReward();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[9];
        $GLOBALS["Ox9250"]=$Ox9591[9];
        $GLOBALS["Ox9658"]=$Ox3350[9];
        $Yb1U=isset($Yb1Trx9);
        if ($Yb1U) {
            throw $Yb1Trx9;
        }
        $Yb1U=isset($Yb1Tex9);
        if ($Yb1U) {
            $Yb1Tex9x=1;
            throw $Yb1Tex9;
        }
        return;
}public static function setReward()
{
        $__xend_args=array()+func_get_args();
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_____A___=$Yb1tIGA;
        $Yb1GA=$A_____A___['status']!=1;
        if ($Yb1GA) {
            return __json(0,'未开启');
        }
        $Yb1GA=$A_____A___['level']!=1;
        if ($Yb1GA) {
            return __json(0,'未配置分红等级');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=round($A_____A___['abonus_rate'],2);
        $A_____A__A=$Yb1tIGA;
        $Yb1GA=$A_____A__A<=0;
        if ($Yb1GA) {
            return __json(0,'未配置分红比例');
        }
        $Yb1GiWq=isset($GLOBALS["Ox6070"]);
        if (!($Yb1GiWq)) {
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox6070"];
            $Ox4215[37]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9250"];
            $Ox9591[37]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$GLOBALS["Ox9658"];
            $Ox3350[37]=$Yb1tIGA;
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[37]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[37]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[37]=$Yb1tIGA;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=37;
        $GLOBALS["Ox9250"]="Yb1Tex12";
        $GLOBALS["Ox9658"]="0xT_____1";
        $Yb1vPGA=date("Y-m-01 00:00:00") . " -1 month";
        unset($Yb1tIGB);
        $Yb1tIGB=strtotime($Yb1vPGA);
        $A_____A_A_=$Yb1tIGB;
        unset($Yb1tIGA);
        $Yb1tIGA=strtotime(date("Y-m-01 00:00:00"));
        $A_____A_AA=$Yb1tIGA;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$A_____A_AA;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['type']=48;
        $Yb1zAvPGB['createtime']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($Yb1zAvPGB)->find();
        $A_____AA__=$Yb1tIGA;
        $Yb1GA=!empty($A_____AA__);
        if ($Yb1GA) {
            $Yb1GA=new \Exception('上月分红已结算');
            $Yb1Tex12=$Yb1GA;
            goto L12818;
        }
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='>';
        $Yb1zAvPvPGA[]=$A_____A_A_;
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['o.createtime']=$Yb1zAvPvPGA;
        $Yb1zAvPvPGC=array();
        $Yb1zAvPvPGC[]='<';
        $Yb1zAvPvPGC[]=$A_____A_AA;
        $Yb1zAvPGD=array();
        $Yb1zAvPGD['o.createtime']=$Yb1zAvPvPGC;
        unset($Yb1tIGA);
        $Yb1tIGA=Order::getAchievement($Yb1zAvPGB,$Yb1zAvPGD);
        $A_____AA_A=$Yb1tIGA;
        $Yb1GA=$A_____A__A/100;
        $Yb1GB=$A_____AA_A*$Yb1GA;
        unset($Yb1tIGC);
        $Yb1tIGC=$Yb1GB;
        $A_____AAA_=$Yb1tIGC;
        $Yb1zAvPvPGA=array();
        $Yb1zAvPvPGA[]='in';
        $Yb1zAvPvPGA[]=$A_____A___['level'];
        $Yb1zAvPGB=array();
        $Yb1zAvPGB['uniacid']=UNIACID;
        $Yb1zAvPGB['is_distributor']=1;
        $Yb1zAvPGB['distributor_status']=1;
        $Yb1zAvPGB['status']=1;
        $Yb1zAvPGB['level']=$Yb1zAvPvPGA;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGB)->field("id,level,sup_uid")->select();
        $A_____AAAA=$Yb1tIGA;
        $Yb1U=empty($A_____AAAA);
        if ($Yb1U) {
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=0;
            $Yb1zAGA["order_id"]=0;
            $Yb1zAGA["og_id"]=0;
            $Yb1zAGA["goods_id"]=0;
            $Yb1zAGA["xd_uid"]=0;
            $Yb1zAGA["money"]=$A_____AAA_;
            $Yb1zAGA["type"]=48;
            $Yb1zAGA["level"]=0;
            $Yb1zAGA["status"]=1;
            $Yb1zAGA["is_daozhang"]=1;
            $Yb1zAGA["dztime"]=time();
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A____A____=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insertGetId($A____A____);
        } else {
            unset($Yb1tIGA);
            $Yb1tIGA=array_column($A_____AAAA,"id");
            $A____A___A=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_____AAAA as $A____A__A_=>$A____A__AA){$Yb1Ec1[$A____A__A_]=$A____A__AA;};
            $Yb11i=0;
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if(!($Yb1GA))goto L12717;
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A____A__A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A____A__A_[$Yb11i];
            $A____A__A_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A____A__A_];
            $A____A__AA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=FenxiaoUser::getAllDown($A____A__AA['id']);
            $A____A_A__=$Yb1tIGA;
            $Yb1zAGA=array();
            $Yb1zAGA[]=-1;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A____A_A_A=$Yb1tIGA;
            $Yb1GA=!empty($A____A_A__);
            $Yb1GC=(bool)$Yb1GA;
            if ($Yb1GC) {
                $Yb1GB=!empty($A____A_A__['ids']);
                $Yb1GC=(bool)$Yb1GB;
            }
            if ($Yb1GC) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A____A_A__['ids'];
                $A____A_A_A=$Yb1tIGA;
            }
            $Yb1zAvPvPGA=array();
            $Yb1zAvPvPGA[]='in';
            $Yb1zAvPvPGA[]=$A____A_A_A;
            $Yb1zAvPvPGB=array();
            $Yb1zAvPvPGB[]='>';
            $Yb1zAvPvPGB[]=$A_____A_A_;
            $Yb1zAvPGC=array();
            $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
            $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
            $Yb1zAvPvPGD=array();
            $Yb1zAvPvPGD[]='<';
            $Yb1zAvPvPGD[]=$A_____A_AA;
            $Yb1zAvPGE=array();
            $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
            unset($Yb1tIGA);
            $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE);
            $A____A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=self::getMonthAbonusUserAchievement($A____A__AA,$A____A_AA_,$A____A___A,$A_____A_A_,$A_____A_AA);
            $A____A_AA_=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A____A_AAA=$Yb1tIGA;
            $Yb1GA=$A____A_AA_>0;
            if ($Yb1GA) {
                $Yb1vPGA=$A____A_AA_/$A_____AA_A;
                $Yb1vPGB=$Yb1vPGA*$A_____AAA_;
                unset($Yb1tIGC);
                $Yb1tIGC=round($Yb1vPGB,2);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGC;
                $A____A_AAA=$Yb1tIGA;
            }
            $Yb1GA=$A____A_AAA>0;
            if ($Yb1GA) {
                $Yb1zAGA=array();
                $Yb1zAGA["uniacid"]=UNIACID;
                $Yb1zAGA["user_id"]=$A____A__AA['id'];
                $Yb1zAGA["order_id"]=0;
                $Yb1zAGA["og_id"]=0;
                $Yb1zAGA["goods_id"]=0;
                $Yb1zAGA["xd_uid"]=0;
                $Yb1zAGA["money"]=$A____A_AAA;
                $Yb1zAGA["type"]=48;
                $Yb1zAGA["level"]=$A____A__AA['level'];
                $Yb1zAGA["status"]=1;
                $Yb1zAGA["is_daozhang"]=1;
                $Yb1zAGA["dztime"]=time();
                $Yb1zAGA["createtime"]=time();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A____A____=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_fenxiao_order")->insertGetId($A____A____);
                $A____AA___=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A____A____;
                $A____AA__A=$Yb1tIGA;
                if(!($A____AA___))goto L12659;
                unset($Yb1tIGA);
                $Yb1tIGA=$A____AA___;
                $A____AA__A['id']=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=Fenxiao::getTypeText($A____AA__A['type']);
                $A____AA_A_=$Yb1tIGA;
                if (empty($A____AA_A_)) {
                    unset($Yb1tIGA);
                    $Yb1tIGA="佣金结算";
                    $A____AA_A_=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A____AA__A['user_id'],$A____AA__A['money'],$A____AA__A['type'],$A____AA_A_,$A____AA__A);
                $A____AA_AA=$Yb1tIGA;
            }
            L12659:
            $Yb11i=$Yb11i+1;
        }
        L12717:
        unset($Yb1tIGA);
        $Yb1tIGA=__json(1,"操作成功");
        $A____AAA__=$Yb1tIGA;
        goto L13442;
        L12818:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[37];
        $GLOBALS["Ox9250"]=$Ox9591[37];
        $GLOBALS["Ox9658"]=$Ox3350[37];
        $Yb1GA=$Yb1Tex12 instanceof \Exception;
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Tex12;
            $A____AAA_A=$Yb1tIGA;
            unset($Yb1Tex12);
            unset($Yb1tIGA);
            $Yb1tIGA=__json(0,$A____AAA_A->getMessage());
            $A____AAA__=$Yb1tIGA;
        }
        L13442:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[37];
        $GLOBALS["Ox9250"]=$Ox9591[37];
        $GLOBALS["Ox9658"]=$Ox3350[37];
        $Yb1U=isset($Yb1Rtx12x);
        if ($Yb1U) {
            return $Yb1Rtx12;
        }
        $Yb1U=isset($Yb1Trx12);
        if ($Yb1U) {
            throw $Yb1Trx12;
        }
        $Yb1U=isset($Yb1Tex12);
        if ($Yb1U) {
            $Yb1Tex12x=1;
            throw $Yb1Tex12;
        }
        return $A____AAA__;
}public static function getMonthAbonusUserAchievement($A___A__A__,$A___A__A_A,$A___A__AA_,$A___A__AAA,$A___A_A___)
{
        $__xend_args=array($A___A__A__,$A___A__A_A,$A___A__AA_,$A___A__AAA,$A___A_A___)+func_get_args();
        $A___A__A__=$__xend_args[0];
        $A___A__A_A=$__xend_args[1];
        $A___A__AA_=$__xend_args[2];
        $A___A__AAA=$__xend_args[3];
        $A___A_A___=$__xend_args[4];
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$A___A__A__['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id,sup_uid,sup_path,level,is_distributor,distributor_status")->select();
        $A____AAAA_=$Yb1tIGA;
        $Yb1U=empty($A____AAAA_);
        if ($Yb1U) {
            return $A___A__A_A;
        }
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A____AAAA_ as $A____AAAAA=>$A___A_____){$Yb1Ec1[$A____AAAAA]=$A___A_____;};
        $Yb11i=0;
        L15148:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A____AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A____AAAAA[$Yb11i];
            $A____AAAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A____AAAAA];
            $A___A_____=$Yb1tIGA;
            $Yb1U=in_array($A___A_____['id'],$A___A__AA_);
            if (!($Yb1U)) {
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($A___A_____['id']);
                $A___A____A=$Yb1tIGA;
                $Yb1zAGA=array();
                $Yb1zAGA[]=-1;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A___A___A_=$Yb1tIGA;
                $Yb1GA=!empty($A___A____A);
                $Yb1GC=(bool)$Yb1GA;
                if ($Yb1GC) {
                    $Yb1GB=!empty($A___A____A['ids']);
                    $Yb1GC=(bool)$Yb1GB;
                }
                if ($Yb1GC) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A___A____A['ids'];
                    $A___A___A_=$Yb1tIGA;
                }
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$A___A___A_;
                $Yb1zAvPvPGB=array();
                $Yb1zAvPvPGB[]='>';
                $Yb1zAvPvPGB[]=$A___A__AAA;
                $Yb1zAvPGC=array();
                $Yb1zAvPGC['o.user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGC['o.createtime']=$Yb1zAvPvPGB;
                $Yb1zAvPvPGD=array();
                $Yb1zAvPvPGD[]='<';
                $Yb1zAvPvPGD[]=$A___A_A___;
                $Yb1zAvPGE=array();
                $Yb1zAvPGE['o.createtime']=$Yb1zAvPvPGD;
                unset($Yb1tIGA);
                $Yb1tIGA=Order::getAchievement($Yb1zAvPGC,$Yb1zAvPGE,$A___A_____['id']);
                $A___A___AA=$Yb1tIGA;
                $Yb1vPGA=$A___A__A_A-$A___A___AA;
                unset($Yb1tIGB);
                $Yb1tIGB=round($Yb1vPGA,2);
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A___A__A_A=$Yb1tIGA;
            } else {
                unset($Yb1tIGA);
                $Yb1tIGA=self::getMonthAbonusUserAchievement($A___A_____,$A___A__A_A,$A___A__AA_,$A___A__AAA,$A___A_A___);
                $A___A__A_A=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L15148;
        }
        return $A___A__A_A;
}
}
