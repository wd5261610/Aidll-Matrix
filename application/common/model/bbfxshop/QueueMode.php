<?php
// decompiled from QueueMode.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;
class QueueMode extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $AA___A___A=$OcxtII5;
        if (empty($AA___A___A)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA___A___A=$OcxtII5;
        }
        if (!in_array('queue_mode',(array)$AA___A___A['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        return ($AA___A___A['queue_mode'] ?? null);
}public static function task($AA___AA_A_=false)
{
        $__xend_args=array($AA___AA_A_)+func_get_args();
        $AA___AA_A_=$__xend_args[0];
        $OcxBuEt65=array();
        $OcxBuEt65[]=3;
        $OcxBuEt65[]=10;
        $OcxBuEt65[]=12;
        $OcxBuEt65[]=3;
        $OcxBuEt65[]=12;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA___A__A_=$OcxtII5;
        $OcxI5=$AA___A__A_['status']!=1;
        if ($OcxI5) {
            return false;
        }
        $OcxOiRy7=1738;
        $OcxI5=!$AA___AA_A_;
        if ($OcxI5) {
            $OcxOiRy7=$OcxBuEt65[0]*$OcxBuEt65[0];
        }
        $OcxI5=15*4;
        $OcxI6=$OcxI5-51;
        $OcxI7=$OcxOiRy7==$OcxI6;
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if ($OcxGiWq) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[17]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[17]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[17]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[17]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[17]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[17]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=17;
        $GLOBALS["Ox9250"]="OcxTexh";
        $GLOBALS["Ox9658"]="0xT_____1";
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_queue_mode")->where($OcxzAvPI5)->setDec('oper',1);
        if ($OcxtII5) {
            if (isset($GLOBALS["Ox6070"])) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[20]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[20]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[20]=$OcxtII5;
                goto L3812;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[20]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[20]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[20]=$OcxtII5;
            L3812:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=20;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTexk";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____0";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI5['is_pay']=1;
            $OcxzAvPI5['is_queue_modeok']=0;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI5)->order("pay_time asc,id asc")->select();
            $AA___A_A__=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($AA___A_A__ as $AA___A_A_A=>$AA___A_AA_){$OcxEc1[$AA___A_A_A]=$AA___A_AA_;};
            $Ocx1i=0;
            L4533:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $AA___A_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA___A_A_A[$Ocx1i];
                $AA___A_A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$AA___A_A_A];
                $AA___A_AA_=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5["uniacid"]=UNIACID;
                $OcxzAvPI5["order_id"]=$AA___A_AA_['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->select();
                $AA___A_AAA=$OcxtII5;
                self::settlement($AA___A_AA_,$AA___A_AAA);
                $Ocx1i=$Ocx1i+1;
                goto L4533;
            }
            self::initRank();
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[20];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[20];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[20];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrxk);
            if ($OcxU) {
                $OcxTexh=$OcxTrxk;
                goto L6675;
            }
            $OcxU=isset($OcxTexk);
            if ($OcxU) {
                $OcxTexkx=1;
                $OcxTexh=$OcxTexk;
                goto L6675;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=UNIACID;
            $OcxzAvPI6=array();
            $OcxzAvPI6['oper']=1;
            Db::name("bbfx_queue_mode")->where($OcxzAvPI5)->update($OcxzAvPI6);
            goto L7952;
            L6675:
            unset($Ox5140);
            $GLOBALS["Ox6070"]=$Ox4215[17];
            $GLOBALS["Ox9250"]=$Ox9591[17];
            $GLOBALS["Ox9658"]=$Ox3350[17];
            $OcxOiRy31=1745;
            $OcxI5=$OcxTexh instanceof \Exception;
            if ($OcxI5) {
                $OcxOiRy31=$OcxBuEt65[0]*$OcxBuEt65[4];
            }
            $OcxI5=17*2;
            $OcxI6=$OcxI5+2;
            $OcxI7=$OcxOiRy31==$OcxI6;
            if(!($OcxI7))goto L7952;
            unset($OcxtII5);
            $OcxtII5=$OcxTexh;
            $AA___AA___=$OcxtII5;
            unset($OcxTexh);
            unset($OcxtII5);
            $OcxtII5=$AA___AA___->getMessage();
            $AA___AA__A=$OcxtII5;
            $OcxI5=!strstr($AA___AA__A,'oper');
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=UNIACID;
                $OcxzAvPI6=array();
                $OcxzAvPI6['oper']=1;
                Db::name("bbfx_queue_mode")->where($OcxzAvPI5)->update($OcxzAvPI6);
            }
            $OcxRtxh=&$AA___AA__A;
            $OcxRtxhx=1;
        }
        L7952:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[17];
        $GLOBALS["Ox9250"]=$Ox9591[17];
        $GLOBALS["Ox9658"]=$Ox3350[17];
        $OcxU=isset($OcxRtxhx);
        if ($OcxU) {
            return $OcxRtxh;
        }
        $OcxU=isset($OcxTrxh);
        if ($OcxU) {
            throw $OcxTrxh;
        }
        $OcxU=isset($OcxTexh);
        if ($OcxU) {
            $OcxTexhx=1;
            throw $OcxTexh;
        }
        addFileLog("queue_mode",date('Y-m-d H:i:s'));
        return;
}public static function settlement($AA___AAA_A,$AA___AAAA_=[])
{
        $__xend_args=array($AA___AAA_A,$AA___AAAA_)+func_get_args();
        $AA___AAA_A=$__xend_args[0];
        $AA___AAAA_=$__xend_args[1];
        $OcxBuEt66=array();
        $OcxBuEt66[]=9;
        $OcxBuEt66[]=11;
        $OcxBuEt66[]=11;
        $OcxBuEt66[]=8;
        $OcxBuEt66[]=8;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA___AA_AA=$OcxtII5;
        $OcxI5=$AA___AA_AA['status']!=1;
        if ($OcxI5) {
            return __json(0,'未开启');
        }
        $OcxOiRy41=1332;
        $OcxU=is_array($AA___AAA_A);
        if ($OcxU) {
            $OcxOiRy41=$OcxBuEt66[1]*$OcxBuEt66[3];
            goto L9483;
        }
        $OcxOiRy41=$OcxBuEt66[2]*$OcxBuEt66[4];
        $OcxOiRy41=$OcxOiRy41+280;
        L9483:
        $OcxI5=2*8;
        $OcxI6=$OcxI5+72;
        $OcxI7=$OcxOiRy41==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=$AA___AAA_A;
            $AA___AAA__=$OcxtII5;
            $OcxI5=$AA___AAA__['is_pay']!=1;
            if(!($OcxI5))goto L10358;
            return __json(0,'订单未支付');
            goto L10358;
        }
        $OcxI5=10*20;
        $OcxI6=$OcxI5+168;
        $OcxI7=$OcxOiRy41==$OcxI6;
        if ($OcxI7) {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$AA___AAA_A;
            $OcxzAvPI5['is_pay']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI5)->find();
            $AA___AAA__=$OcxtII5;
            $OcxU=empty($AA___AAA__);
            if(!($OcxU))goto L10358;
            return __json(0,'订单信息错误');
        }
        L10358:
        $OcxU=empty($AA___AAAA_);
        if ($OcxU) {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["order_id"]=$AA___AAA__['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->select();
            $AA___AAAA_=$OcxtII5;
        }
        $OcxGiWg=self::setQueueMiandanMoney($AA___AAA__,$AA___AAAA_);
        return $OcxGiWg;
}public static function initRank()
{
        $__xend_args=array()+func_get_args();
        $OcxzAvPvPI5=array();
        $OcxzAvPvPI5[]='>';
        $OcxzAvPvPI5[]=0;
        $OcxzAvPI6=array();
        $OcxzAvPI6['uniacid']=UNIACID;
        $OcxzAvPI6['surplus_money']=$OcxzAvPvPI5;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_queue_mode_user")->where($OcxzAvPI6)->order("id asc")->select();
        $AA___AAAAA=$OcxtII5;
        if (empty($AA___AAAAA)) {
            return __json(0,'没有面单用户');
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA___AAAAA as $AA__A_____=>$AA__A____A){$OcxEc1[$AA__A_____]=$AA__A____A;};
        $Ocx1i=0;
        L11867:
        if ($Ocx1i<count($OcxEc1)) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA__A_____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA__A_____[$Ocx1i];
            $AA__A_____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA__A_____];
            $AA__A____A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA__A____A['id'];
            $OcxvPvPI5=$AA__A_____+1;
            $OcxzAvPI6=array();
            $OcxzAvPI6['rank']=$OcxvPvPI5;
            Db::name("bbfx_queue_mode_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $Ocx1i=$Ocx1i+1;
            goto L11867;
        }
        return __json(1,'操作成功');
}public static function setQueueMiandanMoney($AA__AA_A_A,$AA__AA_AA_)
{
        $__xend_args=array($AA__AA_A_A,$AA__AA_AA_)+func_get_args();
        $AA__AA_A_A=$__xend_args[0];
        $AA__AA_AA_=$__xend_args[1];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $AA__A___A_=$OcxtII5;
        $OcxI5=$AA__A___A_['status']!=1;
        if ($OcxI5) {
            return __json(0,'未开启');
        }
        $OcxI5=$AA__AA_A_A['is_queue_modeok']==1;
        if ($OcxI5) {
            return __json(0,'已参与排队免单');
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['order_id']=$AA__AA_A_A['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_queue_mode_user")->where($OcxzAvPI5)->find();
        $AA__A___AA=$OcxtII5;
        $OcxI5=!empty($AA__A___AA);
        if ($OcxI5) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA__AA_A_A['id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['is_queue_modeok']=1;
            Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
            return __json(0,'已参与排队免单');
        }
        unset($OcxtII5);
        $OcxtII5=0;
        $AA__A__A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=0;
        $AA__A__A_A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($AA__AA_AA_ as $AA__A__AA_=>$AA__A__AAA){$OcxEc1[$AA__A__AA_]=$AA__A__AAA;};
        $Ocx1i=0;
        L14613:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA__A__AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA__A__AA_[$Ocx1i];
            $AA__A__AA_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA__A__AA_];
            $AA__A__AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($AA__A__AAA['goods_info']);
            $AA__A_A___=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($AA__A_A___['plugin']);
            $AA__A_A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA__A_A__A['queue_mode'];
            $AA__A_A_A_=$OcxtII5;
            $OcxI5=$AA__A_A_A_['status']==1;
            if ($OcxI5) {
                $OcxI5=$AA__A_A_A_['rule']==1;
                if ($OcxI5) {
                    $OcxI5=$AA__A_A_A_['miandan_total']['money2']*$AA__A__AAA['total'];
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $AA__A_A_AA=$OcxtII5;
                    $OcxI5=floatval($AA__A_A_A_['miandan_total']['money1'])/100;
                    $OcxI6=$AA__A__AAA['price']*$OcxI5;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $AA__A_AA__=$OcxtII5;
                    $OcxI5=$AA__A_AA__>0;
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=$AA__A_AA__;
                        $AA__A_A_AA=$OcxtII5;
                    }
                    $OcxI5=$AA__A_A_A_['each_order_rate']['money2']*$AA__A__AAA['total'];
                    unset($OcxtII6);
                    $OcxtII6=$OcxI5;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII6;
                    $AA__A_AA_A=$OcxtII5;
                    $OcxI5=floatval($AA__A_A_A_['each_order_rate']['money1'])/100;
                    $OcxI6=$AA__A__AAA['price']*$OcxI5;
                    unset($OcxtII7);
                    $OcxtII7=$OcxI6;
                    unset($OcxtII5);
                    $OcxtII5=$OcxtII7;
                    $AA__A_AAA_=$OcxtII5;
                    $OcxI5=$AA__A_AAA_>0;
                    if(!($OcxI5))goto L18097;
                    unset($OcxtII5);
                    $OcxtII5=$AA__A_AAA_;
                    $AA__A_AA_A=$OcxtII5;
                    goto L18097;
                }
                $OcxI5=floatval($AA__A___A_['miandan_total'])/100;
                $OcxI6=$AA__A__AAA['price']*$OcxI5;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $AA__A_A_AA=$OcxtII5;
                $OcxI5=floatval($AA__A___A_['each_order_rate'])/100;
                $OcxI6=$AA__A__AAA['price']*$OcxI5;
                unset($OcxtII7);
                $OcxtII7=$OcxI6;
                unset($OcxtII5);
                $OcxtII5=$OcxtII7;
                $AA__A_AA_A=$OcxtII5;
                L18097:
                $OcxI5=$AA__A__A__+$AA__A_A_AA;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA__A__A__=$OcxtII5;
                $OcxnWI5=$AA__A__A__;
                $OcxI5=$AA__A__A_A+$AA__A_AA_A;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA__A__A_A=$OcxtII5;
                $OcxnWI5=$AA__A__A_A;
            }
            $Ocx1i=$Ocx1i+1;
            goto L14613;
        }
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if (!($OcxGiWq)) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[172]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[172]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[172]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[172]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[172]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[172]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=172;
        $GLOBALS["Ox9250"]="OcxTex4w";
        $GLOBALS["Ox9658"]="0xT_____2";
        unset($OcxtII5);
        $OcxtII5=round($AA__A__A_A,2);
        $AA__A__A_A=$OcxtII5;
        $OcxI5=$AA__A__A_A>0;
        if ($OcxI5) {
            L19890:
            $OcxU=true;
            if(!($OcxU))goto L23433;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='>';
            $OcxzAvPvPI5[]=0;
            $OcxzAvPI6=array();
            $OcxzAvPI6['uniacid']=$AA__AA_A_A['uniacid'];
            $OcxzAvPI6['surplus_money']=$OcxzAvPvPI5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_queue_mode_user")->where($OcxzAvPI6)->order("id asc")->find();
            $AA__A___AA=$OcxtII5;
            $OcxU=empty($AA__A___AA);
            if(!($OcxU))goto L20481;
            goto L23433;
            L20481:
            unset($OcxtII5);
            $OcxtII5=$AA__A___AA['surplus_money'];
            $AA__A_AAAA=$OcxtII5;
            $OcxI5=$AA__A__A_A>$AA__A_AAAA;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AA__A_AAAA;
                $AA__AA____=$OcxtII5;
                goto L20884;
            }
            unset($OcxtII5);
            $OcxtII5=$AA__A__A_A;
            $AA__AA____=$OcxtII5;
            L20884:
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$AA__AA_A_A['uniacid'];
            $OcxzAI5["pid"]=$AA__A___AA['id'];
            $OcxzAI5["money"]=$AA__AA____;
            $OcxzAI5["order_id"]=$AA__AA_A_A['id'];
            $OcxzAI5["info"]=iserializer($AA__AA_A_A);
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA__AA___A=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=$AA__AA_A_A['uniacid'];
            $OcxzAvPI5['pid']=$AA__A___AA['id'];
            $OcxzAvPI5['order_id']=$AA__AA_A_A['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_queue_mode_user_record")->where($OcxzAvPI5)->find();
            $AA__AA__A_=$OcxtII5;
            $OcxI5=!empty($AA__AA__A_);
            if(!($OcxI5))goto L21696;
            goto L23433;
            L21696:
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_queue_mode_user_record")->insertGetId($AA__AA___A);
            $AA__AA__AA=$OcxtII5;
            $OcxU=empty($AA__AA__AA);
            if(!($OcxU))goto L21989;
            goto L23433;
            L21989:
            unset($OcxtII5);
            $OcxtII5=$AA__AA__AA;
            $AA__AA___A['id']=$OcxtII5;
            User::setUserMoney($AA__A___AA['user_id'],$AA__AA____,1,28,"排队免单",$AA__AA___A);
            $OcxI5=$AA__A__A_A>$AA__A_AAAA;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$AA__A___AA['id'];
                $OcxzAvPI6=array();
                $OcxzAvPI6['surplus_money']=0;
                Db::name("bbfx_queue_mode_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
                $OcxI5=$AA__A__A_A-$AA__A_AAAA;
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $AA__A__A_A=$OcxtII5;
                goto L19890;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$AA__A___AA['id'];
            Db::name("bbfx_queue_mode_user")->where($OcxzAvPI5)->setDec("surplus_money",$AA__A__A_A);
        }
        L23433:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[172];
        $GLOBALS["Ox9250"]=$Ox9591[172];
        $GLOBALS["Ox9658"]=$Ox3350[172];
        $OcxU=isset($OcxRtx4wx);
        if ($OcxU) {
            return $OcxRtx4w;
        }
        $OcxU=isset($OcxTrx4w);
        if ($OcxU) {
            throw $OcxTrx4w;
        }
        $OcxU=isset($OcxTex4w);
        if ($OcxU) {
            $OcxTex4wx=1;
            throw $OcxTex4w;
        }
        $OcxI5=$AA__A__A__>0;
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$AA__AA_A_A['uniacid'];
            $OcxzAI5["user_id"]=$AA__AA_A_A['user_id'];
            $OcxzAI5["money"]=$AA__A__A__;
            $OcxzAI5["surplus_money"]=$AA__A__A__;
            $OcxzAI5["order_id"]=$AA__AA_A_A['id'];
            $OcxzAI5["info"]=iserializer($AA__AA_A_A);
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA__AA___A=$OcxtII5;
            Db::name("bbfx_queue_mode_user")->insert($AA__AA___A);
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['id']=$AA__AA_A_A['id'];
        $OcxzAvPI6=array();
        $OcxzAvPI6['is_queue_modeok']=1;
        Db::name("bbfx_order")->where($OcxzAvPI5)->update($OcxzAvPI6);
        return __json(1,'操作成功');
}
}
