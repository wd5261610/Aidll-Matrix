<?php
// decompiled from TeamBuilding.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class TeamBuilding extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($BbbtIGK);
        $BbbtIGK=$_W['base'];
        $A__A_AAA_=$BbbtIGK;
        if (empty($A__A_AAA_)) {
            unset($BbbtIGK);
            $BbbtIGK=\app\common\model\bbfxshop\Common::getConfig(true);
            $A__A_AAA_=$BbbtIGK;
        }
        if (!in_array('team_building',(array)$A__A_AAA_['pay_plugin'])) {
            $BbbzAGK=array();
            return $BbbzAGK;
        }
        return ($A__A_AAA_['fenxiao'] ?? null);
}public static function setCommission($A__AAAAAA,$A_A______,$A_A_____A=0,$A_A____A_=[])
{
        $__xend_args=array($A__AAAAAA,$A_A______,$A_A_____A,$A_A____A_)+func_get_args();
        $A__AAAAAA=$__xend_args[0];
        $A_A______=$__xend_args[1];
        $A_A_____A=$__xend_args[2];
        $A_A____A_=$__xend_args[3];
        $BbbU=in_array($A__AAAAAA,$A_A____A_);
        if ($BbbU) {
            return false;
        }
        unset($BbbtIGK);
        $BbbtIGK=$A__AAAAAA;
        $A_A____A_[]=$BbbtIGK;
        unset($BbbtIGK);
        $BbbtIGK=self::getSet();
        $A__A_AAAA=$BbbtIGK;
        $BbbGK=$A__A_AAAA['is_team_building']!=1;
        $BbbGM=(bool)$BbbGK;
        if (!$BbbGM) {
            $BbbGL=$A__A_AAAA['status']!=1;
            $BbbGM=(bool)$BbbGL;
        }
        $BbbGO=(bool)$BbbGM;
        if (!$BbbGO) {
            $BbbGN=$A__A_AAAA['level']<=0;
            $BbbGO=(bool)$BbbGN;
        }
        $BbbGP=(bool)$BbbGO;
        $BbbGQ=!$BbbGP;
        if ($BbbGQ) {
            $BbbGP=(bool)empty($A__A_AAAA['team_building']);
        }
        if ($BbbGP) {
            return false;
        }
        unset($BbbtIGK);
        $BbbtIGK=User::getInfo($A__AAAAAA);
        $A__AA____=$BbbtIGK;
        $BbbU=empty($A__AA____);
        if ($BbbU) {
            return false;
        }
        unset($BbbtIGK);
        $BbbtIGK=$A__A_AAAA['team_building_level'];
        $A__AA___A=$BbbtIGK;
        $BbbU=empty($A__AA___A);
        if ($BbbU) {
            $BbbzAGK=array();
            unset($BbbtIGK);
            $BbbtIGK=$BbbzAGK;
            $A__AA___A=$BbbtIGK;
        }
        $BbbGK=!empty($A__AA___A);
        $BbbGQ=(bool)$BbbGK;
        if ($BbbGQ) {
            $BbbGL=!in_array($A__AA____['level'],$A__AA___A);
            $BbbGN=(bool)$BbbGL;
            if (!$BbbGN) {
                $BbbGM=$A__AA____['is_distributor']!=1;
                $BbbGN=(bool)$BbbGM;
            }
            $BbbGP=(bool)$BbbGN;
            if (!$BbbGP) {
                $BbbGO=$A__AA____['distributor_status']!=1;
                $BbbGP=(bool)$BbbGO;
            }
            $BbbGQ=(bool)$BbbGP;
        }
        if ($BbbGQ) {
            return false;
        }
        $BbbGK=$A__AA____['status']==1;
        $BbbGM=(bool)$BbbGK;
        if ($BbbGM) {
            $BbbGL=$A__AA____['is_distributor']==1;
            $BbbGM=(bool)$BbbGL;
        }
        $BbbGO=(bool)$BbbGM;
        if ($BbbGO) {
            $BbbGN=$A__AA____['distributor_status']==1;
            $BbbGO=(bool)$BbbGN;
        }
        if ($BbbGO) {
            unset($BbbtIGK);
            $BbbtIGK=\app\common\model\bbfxshop\FenxiaoUser::getAllDown($A__AA____['id']);
            $A__AA__A_=$BbbtIGK;
            $BbbGK=!empty($A__AA__A_['ids']);
            if(!($BbbGK))goto L10681;
            $BbbzAvPvPGK=array();
            $BbbzAvPvPGK[]='in';
            $BbbzAvPvPGK[]=$A__AA__A_['ids'];
            $BbbzAvPGL=array();
            $BbbzAvPGL['o.user_id']=$BbbzAvPvPGK;
            $BbbzAvPGM=array();
            unset($BbbtIGK);
            $BbbtIGK=Order::getAchievement($BbbzAvPGL,$BbbzAvPGM,$A__AA____['id']);
            $A__AA__AA=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$A__A_AAAA['team_building'];
            $A__AA_A__=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=0;
            $A__AA_A_A=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=0;
            $A__AA_AA_=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=-1;
            $A__AA_AAA=$BbbtIGK;
            unset($BbbEc1);
            $BbbEc1=array();
            foreach($A__AA_A__ as $A__AAA___=>$A__AAA__A){$BbbEc1[$A__AAA___]=$A__AAA__A;};
            $Bbb1i=0;
            L5600:
            $BbbGK=$Bbb1i<count($BbbEc1);
            if ($BbbGK) {
                unset($BbbtIGK);
                $BbbtIGK=array_keys($BbbEc1);
                $A__AAA___=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$A__AAA___[$Bbb1i];
                $A__AAA___=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$BbbEc1[$A__AAA___];
                $A__AAA__A=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=intval($A__AAA__A['achievement']);
                $A__AAA_A_=$BbbtIGK;
                $BbbGK=$A__AA__AA>=$A__AAA_A_;
                $BbbGM=(bool)$BbbGK;
                if ($BbbGM) {
                    $BbbGL=$A__AAA_A_>0;
                    $BbbGM=(bool)$BbbGL;
                }
                $BbbGO=(bool)$BbbGM;
                if ($BbbGO) {
                    $BbbGN=$A__AAA_A_>$A__AA_AA_;
                    $BbbGO=(bool)$BbbGN;
                }
                if ($BbbGO) {
                    unset($BbbtIGK);
                    $BbbtIGK=$A__AAA_A_;
                    $A__AA_AA_=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=floatval($A__AAA__A['money']);
                    $A__AA_A_A=$BbbtIGK;
                    unset($BbbtIGK);
                    $BbbtIGK=$A__AAA___;
                    $A__AA_AAA=$BbbtIGK;
                }
                $Bbb1i=$Bbb1i+1;
                goto L5600;
            }
            $BbbGK=$A__AA_A_A>$A_A_____A;
            if(!($BbbGK))goto L10681;
            $BbbGK=$A__AA_A_A-$A_A_____A;
            $BbbGL=$BbbGK/100;
            $BbbGM=$BbbGL*$A_A______['price'];
            unset($BbbtIGN);
            $BbbtIGN=$BbbGM;
            unset($BbbtIGK);
            $BbbtIGK=$BbbtIGN;
            $A__AAA_AA=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$A__AA_A_A;
            $A_A_____A=$BbbtIGK;
            $BbbGK=$A__AAA_AA>0;
            if(!($BbbGK))goto L10681;
            $BbbzAGK=array();
            $BbbzAGK["uniacid"]=$A_A______['uniacid'];
            $BbbzAGK["user_id"]=$A__AA____['id'];
            $BbbzAGK["order_id"]=$A_A______['order_id'];
            $BbbzAGK["og_id"]=$A_A______['id'];
            $BbbzAGK["goods_id"]=$A_A______['goods_id'];
            $BbbzAGK["xd_uid"]=$A_A______['user_id'];
            $BbbzAGK["money"]=$A__AAA_AA;
            $BbbzAGK["type"]=28;
            $BbbzAGK["level"]=$A__AA____['level'];
            $BbbzAGK["is_daozhang"]=0;
            $BbbzAGK["extend"]=$A__AA_AAA;
            $BbbzAGK["createtime"]=time();
            unset($BbbtIGK);
            $BbbtIGK=$BbbzAGK;
            $A__AAAA__=$BbbtIGK;
            $BbbzAvPGK=array();
            $BbbzAvPGK['uniacid']=$A__AAAA__['uniacid'];
            $BbbzAvPGK['order_id']=$A__AAAA__['order_id'];
            $BbbzAvPGK['og_id']=$A__AAAA__['og_id'];
            $BbbzAvPGK['type']=$A__AAAA__['type'];
            $BbbzAvPGK['user_id']=$A__AAAA__['user_id'];
            $BbbzAvPGK['extend']=$A__AAAA__['extend'];
            unset($BbbtIGK);
            $BbbtIGK=Fenxiao::is_existenceCommission1($BbbzAvPGK);
            $A__AAAA_A=$BbbtIGK;
            $BbbU=empty($A__AAAA_A);
            if(!($BbbU))goto L10681;
            if (isset($GLOBALS["Ox6070"])) {
                unset($BbbtIGK);
                $BbbtIGK=$GLOBALS["Ox6070"];
                $Ox4215[78]=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$GLOBALS["Ox9250"];
                $Ox9591[78]=$BbbtIGK;
                unset($BbbtIGK);
                $BbbtIGK=$GLOBALS["Ox9658"];
                $Ox3350[78]=$BbbtIGK;
                goto L9200;
            }
            unset($BbbtIGK);
            $BbbtIGK=null;
            $Ox4215[78]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=null;
            $Ox9591[78]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=null;
            $Ox3350[78]=$BbbtIGK;
            L9200:
            unset($BbbtIGK);
            $BbbtIGK=1;
            $Ox5140=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=78;
            $GLOBALS["Ox6070"]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK="BbbTex28";
            $GLOBALS["Ox9250"]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK="0xT_____0";
            $GLOBALS["Ox9658"]=$BbbtIGK;
            Db::name("bbfx_fenxiao_order")->insert($A__AAAA__);
            unset($Ox5140);
            unset($BbbtIGK);
            $BbbtIGK=$Ox4215[78];
            $GLOBALS["Ox6070"]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$Ox9591[78];
            $GLOBALS["Ox9250"]=$BbbtIGK;
            unset($BbbtIGK);
            $BbbtIGK=$Ox3350[78];
            $GLOBALS["Ox9658"]=$BbbtIGK;
            $BbbU=isset($BbbTrx28);
            if ($BbbU) {
                throw $BbbTrx28;
            }
            $BbbU=isset($BbbTex28);
            if(!($BbbU))goto L10681;
            $BbbTex28x=1;
            throw $BbbTex28;
        }
        L10681:
        if (($A__AA____['sup_uid'] ?? null)) {
            $BbbGiWg=self::setCommission($A__AA____['sup_uid'],$A_A______,$A_A_____A,$A_A____A_);
            return $BbbGiWg;
        }
        return true;
}
}
