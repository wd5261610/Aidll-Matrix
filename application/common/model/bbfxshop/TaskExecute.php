<?php
// decompiled from TaskExecute.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;
class TaskExecute extends Model{
public static function run1()
{
        $__xend_args=array()+func_get_args();
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if (!($OcxGiWq)) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[1]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[1]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[1]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[1]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[1]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[1]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=1;
        $GLOBALS["Ox9250"]="OcxTex1";
        $GLOBALS["Ox9658"]="0xT_____0";
        self::task();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[1];
        $GLOBALS["Ox9250"]=$Ox9591[1];
        $GLOBALS["Ox9658"]=$Ox3350[1];
        $OcxU=isset($OcxRtx1x);
        if ($OcxU) {
            return $OcxRtx1;
        }
        $OcxU=isset($OcxTrx1);
        if ($OcxU) {
            throw $OcxTrx1;
        }
        $OcxU=isset($OcxTex1);
        if ($OcxU) {
            $OcxTex1x=1;
            throw $OcxTex1;
        }
        $OcxGiWq=isset($GLOBALS["Ox6070"]);
        if (!($OcxGiWq)) {
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox6070"];
            $Ox4215[19]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9250"];
            $Ox9591[19]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$GLOBALS["Ox9658"];
            $Ox3350[19]=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[19]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[19]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[19]=$OcxtII5;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=19;
        $GLOBALS["Ox9250"]="OcxTexj";
        $GLOBALS["Ox9658"]="0xT_____1";
        self::task2();
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[19];
        $GLOBALS["Ox9250"]=$Ox9591[19];
        $GLOBALS["Ox9658"]=$Ox3350[19];
        $OcxU=isset($OcxRtxjx);
        if ($OcxU) {
            return $OcxRtxj;
        }
        $OcxU=isset($OcxTrxj);
        if ($OcxU) {
            throw $OcxTrxj;
        }
        $OcxU=isset($OcxTexj);
        if ($OcxU) {
            $OcxTexjx=1;
            throw $OcxTexj;
        }
        return __json(0,'操作成功');
}public static function task()
{
        $__xend_args=array()+func_get_args();
        $OcxI5=ROOT_PATH . "public/data/lock/task.txt";
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_A___AA__=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=fopen($A_A___AA__,"w");
        $A_A___AA_A=$OcxtII5;
        $OcxvPI5=LOCK_EX|LOCK_NB;
        $OcxU=flock($A_A___AA_A,$OcxvPI5);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Plugin::getPayPlugin();
            $A_A___AAA_=$OcxtII5;
            if (isset($GLOBALS["Ox6070"])) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[39]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[39]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[39]=$OcxtII5;
                goto L5962;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[39]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[39]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[39]=$OcxtII5;
            L5962:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=39;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex14";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____2";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('pintuan',$A_A___AAA_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Pintuan::jisuan();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[39];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[39];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[39];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx14);
            if ($OcxU) {
                throw $OcxTrx14;
            }
            $OcxU=isset($OcxTex14);
            if ($OcxU) {
                $OcxTex14x=1;
                throw $OcxTex14;
            }
            $OcxU=in_array('queue_mode',$A_A___AAA_);
            if ($OcxU) {
                \app\common\model\bbfxshop\QueueMode::task();
            }
            flock($A_A___AA_A,LOCK_UN);
        }
        fclose($A_A___AA_A);
        return;
}public static function task2()
{
        $__xend_args=array()+func_get_args();
        $OcxBuEt55=array();
        $OcxBuEt55[]=17;
        $OcxBuEt55[]=20;
        $OcxBuEt55[]=8;
        $OcxBuEt55[]=18;
        $OcxBuEt55[]=15;
        $OcxI5=ROOT_PATH . "public/data/lock/task2.txt";
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_A__A____=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=fopen($A_A__A____,"w");
        $A_A__A___A=$OcxtII5;
        $OcxOiRy141=8017;
        $OcxvPI5=LOCK_EX|LOCK_NB;
        $OcxU=flock($A_A__A___A,$OcxvPI5);
        if ($OcxU) {
            $OcxOiRy141=$OcxBuEt55[2]*$OcxBuEt55[3];
            goto L8375;
        }
        $OcxOiRy141=$OcxBuEt55[3]*$OcxBuEt55[2];
        $OcxOiRy141=4621+$OcxOiRy141;
        L8375:
        $OcxI5=6*9;
        $OcxI6=$OcxI5+4711;
        $OcxI7=$OcxOiRy141==$OcxI6;
        if ($OcxI7) {
            addFileLog("task111","111");
            goto L28916;
        }
        $OcxI5=18*6;
        $OcxI6=$OcxI5+36;
        $OcxI7=$OcxOiRy141==$OcxI6;
        if ($OcxI7) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Plugin::getPayPlugin();
            $A_A__A__A_=$OcxtII5;
            \app\common\model\bbfxshop\Order::orderAutoOper();
            $OcxU=in_array('return',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\ReturnMode::unifyReturn();
            }
            $OcxU=in_array('fenxiao',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Fenxiao::task();
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[72]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[72]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[72]=$OcxtII5;
                goto L9761;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[72]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[72]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[72]=$OcxtII5;
            L9761:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=72;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex22";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____3";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('management',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Management::setManagementCommission();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[72];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[72];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[72];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx22);
            if ($OcxU) {
                throw $OcxTrx22;
            }
            $OcxU=isset($OcxTex22);
            if ($OcxU) {
                $OcxTex22x=1;
                throw $OcxTex22;
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[83]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[83]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[83]=$OcxtII5;
                goto L11912;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[83]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[83]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[83]=$OcxtII5;
            L11912:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=83;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex2d";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____4";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('directpush_team',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\DirectpushTeam::setDirectpushTeamRewardCommission();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[83];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[83];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[83];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx2d);
            if ($OcxU) {
                throw $OcxTrx2d;
            }
            $OcxU=isset($OcxTex2d);
            if ($OcxU) {
                $OcxTex2dx=1;
                throw $OcxTex2d;
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[94]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[94]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[94]=$OcxtII5;
                goto L14082;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[94]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[94]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[94]=$OcxtII5;
            L14082:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=94;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex2o";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____5";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('sabonus',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Sabonus::setSabonusCommission();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[94];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[94];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[94];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx2o);
            if ($OcxU) {
                throw $OcxTrx2o;
            }
            $OcxU=isset($OcxTex2o);
            if ($OcxU) {
                $OcxTex2ox=1;
                throw $OcxTex2o;
            }
            $OcxU=in_array('abonus',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Abonus::setAbonus();
            }
            $OcxU=in_array('agent',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Agent::setAchievementSubsidyCommission();
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[109]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[109]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[109]=$OcxtII5;
                goto L16610;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[109]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[109]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[109]=$OcxtII5;
            L16610:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=109;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex34";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____6";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('laddermanage',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Laddermanage::setManageCommission();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[109];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[109];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[109];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx34);
            if ($OcxU) {
                throw $OcxTrx34;
            }
            $OcxU=isset($OcxTex34);
            if ($OcxU) {
                $OcxTex34x=1;
                throw $OcxTex34;
            }
            $OcxU=in_array('cumulative_fanhuan',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\CumulativeFanhuan::task();
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[122]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[122]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[122]=$OcxtII5;
                goto L18972;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[122]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[122]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[122]=$OcxtII5;
            L18972:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=122;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex3h";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____7";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('deposit_release',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\DepositRelease::release();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[122];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[122];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[122];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx3h);
            if ($OcxU) {
                throw $OcxTrx3h;
            }
            $OcxU=isset($OcxTex3h);
            if ($OcxU) {
                $OcxTex3hx=1;
                throw $OcxTex3h;
            }
            $OcxU=in_array('sinterest',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Sinterest::settlement();
            }
            $OcxU=in_array('merchant',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Merchant::task();
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[137]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[137]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[137]=$OcxtII5;
                goto L21495;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[137]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[137]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[137]=$OcxtII5;
            L21495:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=137;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex3w";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____8";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('crazy',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Crazy::task();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[137];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[137];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[137];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx3w);
            if ($OcxU) {
                throw $OcxTrx3w;
            }
            $OcxU=isset($OcxTex3w);
            if ($OcxU) {
                $OcxTex3wx=1;
                throw $OcxTex3w;
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[148]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[148]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[148]=$OcxtII5;
                goto L23630;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[148]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[148]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[148]=$OcxtII5;
            L23630:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=148;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex48";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT_____9";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('super_maihuo',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\SuperMaihuo::task();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[148];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[148];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[148];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx48);
            if ($OcxU) {
                throw $OcxTrx48;
            }
            $OcxU=isset($OcxTex48);
            if ($OcxU) {
                $OcxTex48x=1;
                throw $OcxTex48;
            }
            $OcxGiWq=isset($GLOBALS["Ox6070"]);
            if ($OcxGiWq) {
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox6070"];
                $Ox4215[159]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9250"];
                $Ox9591[159]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$GLOBALS["Ox9658"];
                $Ox3350[159]=$OcxtII5;
                goto L25778;
            }
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox4215[159]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox9591[159]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=null;
            $Ox3350[159]=$OcxtII5;
            L25778:
            unset($OcxtII5);
            $OcxtII5=1;
            $Ox5140=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=159;
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="OcxTex4j";
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5="0xT____10";
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=in_array('shuziren',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Shuziren::task();
            }
            unset($Ox5140);
            unset($OcxtII5);
            $OcxtII5=$Ox4215[159];
            $GLOBALS["Ox6070"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox9591[159];
            $GLOBALS["Ox9250"]=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$Ox3350[159];
            $GLOBALS["Ox9658"]=$OcxtII5;
            $OcxU=isset($OcxTrx4j);
            if ($OcxU) {
                throw $OcxTrx4j;
            }
            $OcxU=isset($OcxTex4j);
            if ($OcxU) {
                $OcxTex4jx=1;
                throw $OcxTex4j;
            }
            $OcxU=in_array('contribution',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Contribution::task();
            }
            $OcxU=in_array('activity',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Activity::task();
            }
            $OcxU=in_array('paihangbang',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Paihangbang::task();
            }
            $OcxU=in_array('aabonus',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Aabonus::task();
            }
            $OcxU=in_array('apabonus',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Apabonus::task();
            }
            $OcxU=in_array('manabonus',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Manabonus::task();
            }
            $OcxU=in_array('bargain',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Bargain::task();
            }
            $OcxU=in_array('sreturn',$A_A__A__A_);
            if ($OcxU) {
                \app\common\model\bbfxshop\Sreturn::task();
            }
            \app\common\model\bbfxshop\UserTixian::task();
            addFileLog("task111",date('Y-m-d H:i:s'));
            flock($A_A__A___A,LOCK_UN);
        }
        L28916:
        fclose($A_A__A___A);
        addFileLog("task_run",date('Y-m-d H:i:s'));
        return;
}
}
