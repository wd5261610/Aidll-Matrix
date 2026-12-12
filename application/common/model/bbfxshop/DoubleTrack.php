<?php
// decompiled from DoubleTrack.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\FenxiaoUser;
class DoubleTrack extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Yb1tIGA);
        $Yb1tIGA=$_W['base'];
        $A_AA___A___=$Yb1tIGA;
        if (empty($A_AA___A___)) {
            unset($Yb1tIGA);
            $Yb1tIGA=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_AA___A___=$Yb1tIGA;
        }
        if (!in_array('double_track',(array)$A_AA___A___['pay_plugin'])) {
            $Yb1zAGA=array();
            return $Yb1zAGA;
        }
        return ($A_AA___A___['double_track'] ?? null);
}public static function setManagementCommission($A_AA__A__A_,$A_AA__A__AA,$A_AA__A_A__=0,$A_AA__A_A_A=[])
{
        $__xend_args=array($A_AA__A__A_,$A_AA__A__AA,$A_AA__A_A__,$A_AA__A_A_A)+func_get_args();
        $A_AA__A__A_=$__xend_args[0];
        $A_AA__A__AA=$__xend_args[1];
        $A_AA__A_A__=$__xend_args[2];
        $A_AA__A_A_A=$__xend_args[3];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AA___A__A=$Yb1tIGA;
        $Yb1GA=$A_AA___A__A['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A_AA__A__A_);
        $A_AA___A_A_=$Yb1tIGA;
        $Yb1U=empty($A_AA___A_A_);
        if ($Yb1U) {
            return false;
        }
        $Yb1U=empty($A_AA__A_A_A);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=self::getLevels(1);
            $A_AA__A_A_A=$Yb1tIGA;
        }
        $Yb1U=empty($A_AA__A_A_A);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=intval($A_AA___A_A_['double_track_level']);
        $A_AA___A_AA=$Yb1tIGA;
        unset($Yb1tIGA);
        $Yb1tIGA=$A_AA__A_A_A[$A_AA___A_AA];
        $A_AA___AA__=$Yb1tIGA;
        $Yb1GA=!empty($A_AA___AA__);
        if ($Yb1GA) {
            $Yb1GA=floatval($A_AA___AA__['management_reward'])/100;
            $Yb1GB=floatval($A_AA__A__AA['price'])*$Yb1GA;
            unset($Yb1tIGC);
            $Yb1tIGC=$Yb1GB;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGC;
            $A_AA___AA_A=$Yb1tIGA;
            $Yb1GA=$A_AA___AA_A>$A_AA__A_A__;
            if ($Yb1GA) {
                $Yb1GA=$A_AA___AA_A-$A_AA__A_A__;
                unset($Yb1tIGB);
                $Yb1tIGB=$Yb1GA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1tIGB;
                $A_AA___AAA_=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA___AA_A;
                $A_AA__A_A__=$Yb1tIGA;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=toFixed($A_AA___AAA_);
            $A_AA___AAA_=$Yb1tIGA;
            $Yb1GA=$A_AA___AAA_>0;
            if(!($Yb1GA))goto L6825;
            $Yb1zAGA=array();
            $Yb1zAGA["uniacid"]=UNIACID;
            $Yb1zAGA["user_id"]=$A_AA___A_A_['id'];
            $Yb1zAGA["order_id"]=$A_AA__A__AA['order_id'];
            $Yb1zAGA["og_id"]=$A_AA__A__AA['id'];
            $Yb1zAGA["goods_id"]=$A_AA__A__AA['goods_id'];
            $Yb1zAGA["xd_uid"]=$A_AA__A__AA['user_id'];
            $Yb1zAGA["money"]=$A_AA___AAA_;
            $Yb1zAGA["type"]=14;
            $Yb1zAGA["level"]=$A_AA___A_A_['double_track_level'];
            $Yb1zAGA["is_daozhang"]=0;
            $Yb1zAGA["createtime"]=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AA___AAAA=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=self::is_existenceCommission($A_AA___AAAA['order_id'],$A_AA___AAAA['og_id'],$A_AA___AAAA['type'],0,$A_AA___AAAA['level']);
            $A_AA__A____=$Yb1tIGA;
            $Yb1U=empty($A_AA__A____);
            if(!($Yb1U))goto L6825;
            if (isset($GLOBALS["Ox6070"])) {
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox6070"];
                $Ox4215[33]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9250"];
                $Ox9591[33]=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$GLOBALS["Ox9658"];
                $Ox3350[33]=$Yb1tIGA;
                goto L5373;
            }
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox4215[33]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox9591[33]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=null;
            $Ox3350[33]=$Yb1tIGA;
            L5373:
            unset($Yb1tIGA);
            $Yb1tIGA=1;
            $Ox5140=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=33;
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="Yb1Texx";
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA="0xT_____0";
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            Db::name("bbfx_fenxiao_order")->insert($A_AA___AAAA);
            unset($Ox5140);
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox4215[33];
            $GLOBALS["Ox6070"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox9591[33];
            $GLOBALS["Ox9250"]=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Ox3350[33];
            $GLOBALS["Ox9658"]=$Yb1tIGA;
            $Yb1U=isset($Yb1Trxx);
            if ($Yb1U) {
                throw $Yb1Trxx;
            }
            $Yb1U=isset($Yb1Texx);
            if(!($Yb1U))goto L6825;
            $Yb1Texxx=1;
            throw $Yb1Texx;
        }
        L6825:
        $Yb1GA=!empty($A_AA___A_A_['sup_uid']);
        $Yb1GC=(bool)$Yb1GA;
        if ($Yb1GC) {
            $Yb1GB=$A_AA___AA__['max']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            $Yb1GiWg=self::setManagementCommission($A_AA___A_A_['sup_uid'],$A_AA__A__AA,$A_AA__A_A__,$A_AA__A_A_A);
            return $Yb1GiWg;
        }
        return true;
}public static function getLevels($A_AA__AA_A_=0)
{
        $__xend_args=array($A_AA__AA_A_)+func_get_args();
        $A_AA__AA_A_=$__xend_args[0];
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_double_track_level")->where($Yb1zAvPGA)->order("level asc,id asc")->select();
        $A_AA__A_AA_=$Yb1tIGA;
        $Yb1zAGA=array();
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AA__A_AAA=$Yb1tIGA;
        unset($Yb1Ec1);
        $Yb1Ec1=array();
        foreach($A_AA__A_AA_ as $A_AA__AA___=>$A_AA__AA__A){$Yb1Ec1[$A_AA__AA___]=$A_AA__AA__A;};
        $Yb11i=0;
        L8040:
        $Yb1GA=$Yb11i<count($Yb1Ec1);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=array_keys($Yb1Ec1);
            $A_AA__AA___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA__AA___[$Yb11i];
            $A_AA__AA___=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1Ec1[$A_AA__AA___];
            $A_AA__AA__A=$Yb1tIGA;
            $Yb1GA=$A_AA__AA___+1;
            unset($Yb1tIGB);
            $Yb1tIGB=$Yb1GA;
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1tIGB;
            $A_AA__AA__A['sort']=$Yb1tIGA;
            $Yb1GA=count($A_AA__A_AA_)-1;
            $Yb1GB=$A_AA__AA___==$Yb1GA;
            if ($Yb1GB) {
                unset($Yb1tIGA);
                $Yb1tIGA=1;
                $A_AA__AA__A['max']=$Yb1tIGA;
            }
            $Yb1GA=$A_AA__AA_A_==1;
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA__AA__A;
                $A_AA__A_AAA[$A_AA__AA__A['id']]=$Yb1tIGA;
            } else {
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA__AA__A;
                $A_AA__A_AAA[]=$Yb1tIGA;
            }
            $Yb11i=$Yb11i+1;
            goto L8040;
        }
        return $A_AA__A_AAA;
}public static function transferUser($A_AA_A___A_,$A_AA_A___AA,$A_AA_A__A__)
{
        $__xend_args=array($A_AA_A___A_,$A_AA_A___AA,$A_AA_A__A__)+func_get_args();
        $A_AA_A___A_=$__xend_args[0];
        $A_AA_A___AA=$__xend_args[1];
        $A_AA_A__A__=$__xend_args[2];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AA__AA_AA=$Yb1tIGA;
        $Yb1GA=$A_AA__AA_AA['status']!=1;
        if ($Yb1GA) {
            return __json(0,'未开启双轨模式');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A_AA_A___A_);
        $A_AA__AAA__=$Yb1tIGA;
        $Yb1U=empty($A_AA__AAA__);
        if ($Yb1U) {
            return __json(0,'被分配用户不存在');
        }
        $Yb1GA=$A_AA__AAA__['is_distributor']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_AA__AAA__['distributor_status']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return __json(0,'被分配用户不是分销商');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A_AA_A___AA);
        $A_AA__AAA_A=$Yb1tIGA;
        $Yb1U=empty($A_AA__AAA_A);
        if ($Yb1U) {
            return __json(0,'转移用户不存在');
        }
        $Yb1GA=$A_AA__AAA_A['is_distributor']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_AA__AAA_A['distributor_status']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return __json(0,'转移用户不是分销商');
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A_AA_A__A__);
        $A_AA__AAAA_=$Yb1tIGA;
        $Yb1U=empty($A_AA__AAAA_);
        if ($Yb1U) {
            return __json(0,'接收用户不存在');
        }
        $Yb1GA=$A_AA__AAA_A['is_distributor']!=1;
        $Yb1GC=(bool)$Yb1GA;
        $Yb1GD=!$Yb1GC;
        if ($Yb1GD) {
            $Yb1GB=$A_AA__AAA_A['distributor_status']!=1;
            $Yb1GC=(bool)$Yb1GB;
        }
        if ($Yb1GC) {
            return __json(0,'接收用户不是分销商');
        }
        $Yb1GA=$A_AA__AAA_A['id']!=$A_AA__AAA__['sup_uid'];
        if ($Yb1GA) {
            return __json(0,'和被分配用户不是上下级关系');
        }
        $Yb1vPGA='-' . $A_AA__AAAA_['id'];
        $Yb1vPGB=$Yb1vPGA . '-';
        $Yb1U=strstr($A_AA__AAA_A['sup_path'],$Yb1vPGB);
        if ($Yb1U) {
            return __json(0,'接收用户不是团队成员');
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$A_AA__AAA_A['id'];
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->count();
        $A_AA__AAAAA=$Yb1tIGA;
        $Yb1GA=$A_AA__AAAAA<=$A_AA__AA_AA['num'];
        if ($Yb1GA) {
            $Yb1vPGA="不满足分配条件--" . $A_AA__AAAAA;
            return __json(0,$Yb1vPGA);
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$A_AA__AAAA_['id'];
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->count();
        $A_AA_A_____=$Yb1tIGA;
        $Yb1GA=$A_AA_A_____>=$A_AA__AA_AA['num'];
        if ($Yb1GA) {
            return __json(0,'接收用户直推成员已满');
        }
        $Yb1zAGA=array();
        $Yb1zAGA['double_track_transfer_uid']=$A_AA__AAA_A['id'];
        $Yb1zAGA['sup_uid']=$A_AA__AAAA_['id'];
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AA_A____A=$Yb1tIGA;
        $Yb1U=empty($A_AA__AAA__['first_sup_uid']);
        if ($Yb1U) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA__AAA_A['id'];
            $A_AA__AAA__['first_sup_uid']=$Yb1tIGA;
        }
        Db::name("bbfx_user")->where('id',$A_AA__AAA__['id'])->update($A_AA_A____A);
        User::initSupPath();
        return __json(1,'分配成功');
}public static function upgrade($A_AA_AA__AA)
{
        $__xend_args=array($A_AA_AA__AA)+func_get_args();
        $A_AA_AA__AA=$__xend_args[0];
        unset($Yb1tIGA);
        $Yb1tIGA=self::getSet();
        $A_AA_A__A_A=$Yb1tIGA;
        $Yb1GA=$A_AA_A__A_A['status']!=1;
        if ($Yb1GA) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=self::getLevels(1);
        $A_AA_A__AA_=$Yb1tIGA;
        $Yb1U=empty($A_AA_A__AA_);
        if ($Yb1U) {
            return false;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=User::getInfo($A_AA_AA__AA);
        $A_AA_A__AAA=$Yb1tIGA;
        $Yb1U=empty($A_AA_A__AAA);
        if ($Yb1U) {
            return false;
        }
        $Yb1zAvPGA=array();
        $Yb1zAvPGA['uniacid']=UNIACID;
        $Yb1zAvPGA['sup_uid']=$A_AA_A__AAA['id'];
        $Yb1zAvPGA['is_distributor']=1;
        $Yb1zAvPGA['distributor_status']=1;
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_user")->where($Yb1zAvPGA)->field("id")->select();
        $A_AA_A_A___=$Yb1tIGA;
        $Yb1GA=!empty($A_AA_A_A___);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A_AA_A_A__A=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=0;
            $A_AA_A_A_A_=$Yb1tIGA;
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_A_A___ as $A_AA_A_A_AA=>$A_AA_A_AA__){$Yb1Ec1[$A_AA_A_A_AA]=$A_AA_A_AA__;};
            $Yb11i=0;
            L18853:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A_AA_A_A_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_A_AA[$Yb11i];
                $A_AA_A_A_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A_AA_A_A_AA];
                $A_AA_A_AA__=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=FenxiaoUser::getAllDown($A_AA_A_AA__['id']);
                $A_AA_A_AA_A=$Yb1tIGA;
                $Yb1zAGA=array();
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1zAGA;
                $A_AA_A_AAA_=$Yb1tIGA;
                $Yb1GA=!empty($A_AA_A_AA_A['ids']);
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_AA_A['ids'];
                    $A_AA_A_AAA_=$Yb1tIGA;
                }
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_AA__['id'];
                $A_AA_A_AAA_[]=$Yb1tIGA;
                $Yb1zAvPvPGA=array();
                $Yb1zAvPvPGA[]='in';
                $Yb1zAvPvPGA[]=$A_AA_A_AAA_;
                $Yb1zAvPvPvPGB=array();
                $Yb1zAvPvPvPGB[]=1;
                $Yb1zAvPvPvPGB[]=2;
                $Yb1zAvPvPvPGB[]=3;
                $Yb1zAvPvPGC=array();
                $Yb1zAvPvPGC[]='in';
                $Yb1zAvPvPGC[]=$Yb1zAvPvPvPGB;
                $Yb1zAvPGD=array();
                $Yb1zAvPGD['uniacid']=UNIACID;
                $Yb1zAvPGD['user_id']=$Yb1zAvPvPGA;
                $Yb1zAvPGD['status']=$Yb1zAvPvPGC;
                $Yb1zAvPGD['refund_status']=-1;
                unset($Yb1tIGA);
                $Yb1tIGA=Db::name("bbfx_order")->where($Yb1zAvPGD)->sum("price");
                $A_AA_A_AAAA=$Yb1tIGA;
                $Yb1GA=$A_AA_A_AAAA>$A_AA_A_A__A;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_A__A;
                    $A_AA_A_A_A_=$Yb1tIGA;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_AAAA;
                    $A_AA_A_A__A=$Yb1tIGA;
                    goto L21000;
                }
                $Yb1GA=$A_AA_A_AAAA>$A_AA_A_A_A_;
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_AAAA;
                    $A_AA_A_A_A_=$Yb1tIGA;
                }
                L21000:
                $Yb11i=$Yb11i+1;
                goto L18853;
            }
            $Yb1zAGA=array();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AA_AA____=$Yb1tIGA;
            unset($Yb1tIGA);
            $Yb1tIGA=false;
            $A_AA_AA___A=$Yb1tIGA;
            if (empty($A_AA_A__AA_[$A_AA_A__AAA['double_track_level']])) {
                unset($Yb1tIGA);
                $Yb1tIGA=true;
                $A_AA_AA___A=$Yb1tIGA;
            }
            unset($Yb1Ec1);
            $Yb1Ec1=array();
            foreach($A_AA_A__AA_ as $A_AA_A_A_AA=>$A_AA_A_AA__){$Yb1Ec1[$A_AA_A_A_AA]=$A_AA_A_AA__;};
            $Yb11i=0;
            L21588:
            $Yb1GA=$Yb11i<count($Yb1Ec1);
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=array_keys($Yb1Ec1);
                $A_AA_A_A_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$A_AA_A_A_AA[$Yb11i];
                $A_AA_A_A_AA=$Yb1tIGA;
                unset($Yb1tIGA);
                $Yb1tIGA=$Yb1Ec1[$A_AA_A_A_AA];
                $A_AA_A_AA__=$Yb1tIGA;
                if ($A_AA_AA___A) {
                    $Yb1GA=$A_AA_A_AA__['big_market_achievement']>0;
                    $Yb1GC=(bool)$Yb1GA;
                    if ($Yb1GC) {
                        $Yb1GB=$A_AA_A_AA__['small_market_achievement']>0;
                        $Yb1GC=(bool)$Yb1GB;
                    }
                    $Yb1GE=(bool)$Yb1GC;
                    if ($Yb1GE) {
                        $Yb1GD=$A_AA_A_A__A>$A_AA_A_AA__['big_market_achievement'];
                        $Yb1GE=(bool)$Yb1GD;
                    }
                    $Yb1GG=(bool)$Yb1GE;
                    if ($Yb1GG) {
                        $Yb1GF=$A_AA_A_A_A_>$A_AA_A_AA__['small_market_achievement'];
                        $Yb1GG=(bool)$Yb1GF;
                    }
                    if(!($Yb1GG))goto L23222;
                    unset($Yb1tIGA);
                    $Yb1tIGA=$A_AA_A_AA__;
                    $A_AA_AA____=$Yb1tIGA;
                }
                L23222:
                $Yb1GA=$A_AA_A_AA__['id']==$A_AA_A__AAA['double_track_level'];
                if ($Yb1GA) {
                    unset($Yb1tIGA);
                    $Yb1tIGA=true;
                    $A_AA_AA___A=$Yb1tIGA;
                }
                $Yb11i=$Yb11i+1;
                goto L21588;
            }
            $Yb1GA=!empty($A_AA_AA____);
            if(!($Yb1GA))goto L24380;
            $Yb1zAGA=array();
            $Yb1zAGA['double_track_level']=$A_AA_AA____['id'];
            $Yb1zAGA['double_track_utime']=time();
            unset($Yb1tIGA);
            $Yb1tIGA=$Yb1zAGA;
            $A_AA_AA__A_=$Yb1tIGA;
            $Yb1GA=(bool)empty($A_AA_A__AAA['double_track_btime']);
            $Yb1GB=!$Yb1GA;
            if ($Yb1GB) {
                $Yb1GA=(bool)empty($A_AA_A__AAA['double_track_level']);
            }
            if ($Yb1GA) {
                unset($Yb1tIGA);
                $Yb1tIGA=time();
                $A_AA_AA__A_['double_track_btime']=$Yb1tIGA;
            }
            Db::name("bbfx_user")->where('id',$A_AA_A__AAA['id'])->update($A_AA_AA__A_);
        }
        L24380:
        $Yb1GA=!empty($A_AA_A__AAA['sup_uid']);
        if ($Yb1GA) {
            $Yb1GiWg=self::upgrade($A_AA_A__AAA['sup_uid']);
            return $Yb1GiWg;
        }
        return true;
}public static function is_existenceCommission($A_AA_AA_AA_,$A_AA_AA_AAA,$A_AA_AAA___,$A_AA_AAA__A=0,$A_AA_AAA_A_=0)
{
        $__xend_args=array($A_AA_AA_AA_,$A_AA_AA_AAA,$A_AA_AAA___,$A_AA_AAA__A,$A_AA_AAA_A_)+func_get_args();
        $A_AA_AA_AA_=$__xend_args[0];
        $A_AA_AA_AAA=$__xend_args[1];
        $A_AA_AAA___=$__xend_args[2];
        $A_AA_AAA__A=$__xend_args[3];
        $A_AA_AAA_A_=$__xend_args[4];
        $Yb1zAGA=array();
        $Yb1zAGA["uniacid"]=UNIACID;
        $Yb1zAGA["order_id"]=$A_AA_AA_AA_;
        $Yb1zAGA["og_id"]=$A_AA_AA_AAA;
        $Yb1zAGA["type"]=$A_AA_AAA___;
        unset($Yb1tIGA);
        $Yb1tIGA=$Yb1zAGA;
        $A_AA_AA_A__=$Yb1tIGA;
        $Yb1GA=!empty($A_AA_AAA__A);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_AAA__A;
            $A_AA_AA_A__['user_id']=$Yb1tIGA;
        }
        $Yb1GA=!empty($A_AA_AAA_A_);
        if ($Yb1GA) {
            unset($Yb1tIGA);
            $Yb1tIGA=$A_AA_AAA_A_;
            $A_AA_AA_A__['level']=$Yb1tIGA;
        }
        unset($Yb1tIGA);
        $Yb1tIGA=Db::name("bbfx_fenxiao_order")->where($A_AA_AA_A__)->find();
        $A_AA_AA_A_A=$Yb1tIGA;
        $Yb1U=empty($A_AA_AA_A_A);
        if (!($Yb1U)) {
            return false;
        } else {
            return true;
        }
        return;
}
}
