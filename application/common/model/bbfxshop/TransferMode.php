<?php
// decompiled from TransferMode.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoUpgrade;use app\common\model\bbfxshop\FenxiaoLevel;
class TransferMode extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($Wc1tIH9);
        $Wc1tIH9=$_W['base'];
        $A______A=$Wc1tIH9;
        if (empty($A______A)) {
            unset($Wc1tIH9);
            $Wc1tIH9=\app\common\model\bbfxshop\Common::getConfig(true);
            $A______A=$Wc1tIH9;
        }
        $Wc1H9=!in_array('transfer_mode',(array)$A______A['pay_plugin']);
        $Wc1HB=(bool)$Wc1H9;
        if ($Wc1HB) {
            $Wc1HA=!in_array('transfer21_mode',(array)$A______A['pay_plugin']);
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            $Wc1zAH9=array();
            return $Wc1zAH9;
        }
        unset($Wc1tIH9);
        $Wc1tIH9=$A______A['agent'];
        $A______A['fenxiao']['agent']=$Wc1tIH9;
        return ($A______A['fenxiao'] ?? null);
}public static function transferUpgrade($A__A_AAA)
{
        $__xend_args=array($A__A_AAA)+func_get_args();
        $A__A_AAA=$__xend_args[0];
        return false;
}public static function transfer($A_A__AA_)
{
        $__xend_args=array($A_A__AA_)+func_get_args();
        $A_A__AA_=$__xend_args[0];
        $Wc1BuEt15=array();
        $Wc1BuEt15[]=3;
        $Wc1BuEt15[]=10;
        $Wc1BuEt15[]=5;
        $Wc1BuEt15[]=8;
        $Wc1BuEt15[]=6;
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $A__AA___=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=max(2,intval($A__AA___['transfer_num']));
        $A__AA__A=$Wc1tIH9;
        $Wc1H9=$A__AA___['status']!=1;
        $Wc1HB=(bool)$Wc1H9;
        $Wc1HC=!$Wc1HB;
        if ($Wc1HC) {
            $Wc1HA=$A__AA___['transfer_mode']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            return __json(0,'未开启2+1模式');
        }
        $Wc1OiRy87=1007;
        $Wc1H9=$A__AA___['transfer_mode_type']!=2;
        if ($Wc1H9) {
            $Wc1OiRy87=$Wc1BuEt15[0]*$Wc1BuEt15[0];
        }
        $Wc1H9=13*19;
        $Wc1HA=$Wc1H9-238;
        $Wc1HB=$Wc1OiRy87==$Wc1HA;
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_A__AA_);
        $A__AA_A_=$Wc1tIH9;
        $Wc1U=empty($A__AA_A_);
        if ($Wc1U) {
            return __json(0,'用户信息错误');
        }
        $Wc1H9=$A__AA_A_['level']==0;
        $Wc1HB=(bool)$Wc1H9;
        if (!$Wc1HB) {
            $Wc1HA=$A__AA_A_['is_distributor']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        $Wc1HD=(bool)$Wc1HB;
        if (!$Wc1HD) {
            $Wc1HC=$A__AA_A_['distributor_status']!=1;
            $Wc1HD=(bool)$Wc1HC;
        }
        if ($Wc1HD) {
            return __json(0,'未达到可转移等级');
        }
        $Wc1H9=$A__AA_A_['is_transfer']==1;
        if ($Wc1H9) {
            return __json(0,'已转移');
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9['uniacid']=UNIACID;
        $Wc1zAvPH9['is_distributor']=1;
        $Wc1zAvPH9['distributor_status']=1;
        $Wc1zAvPH9['sup_uid']=$A__AA_A_['id'];
        $Wc1zAvPH9['first_sup_uid']=0;
        $Wc1zAvPH9['transfer_sup_uid']=0;
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field("id,first_sup_uid")->order("become_distributor_time asc")->select();
        $A__AA_AA=$Wc1tIH9;
        $Wc1zAH9=array();
        unset($Wc1tIH9);
        $Wc1tIH9=$Wc1zAH9;
        $A__AAA__=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=false;
        $A__AAA_A=$Wc1tIH9;
        $Wc1H9=!empty($A__AA_AA);
        if ($Wc1H9) {
            $Wc1H9=count($A__AA_AA)>=$A__AA__A;
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=true;
                $A__AAA_A=$Wc1tIH9;
                goto L19107;
            }
            $Wc1zAvPH9=array();
            $Wc1zAvPH9['uniacid']=UNIACID;
            $Wc1zAvPH9['is_distributor']=1;
            $Wc1zAvPH9['distributor_status']=1;
            $Wc1zAvPH9['sup_uid']=0;
            $Wc1zAvPH9['first_sup_uid']=$A__AA_A_['id'];
            $Wc1zAvPH9['transfer_sup_uid']=$A__AA_A_['id'];
            $Wc1zAvPHA=array();
            $Wc1zAvPHA[]='id,first_sup_uid';
            unset($Wc1tIH9);
            $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->field($Wc1zAvPHA)->order('id asc')->select();
            $A__AAA__=$Wc1tIH9;
            $Wc1H9=!empty($A__AAA__);
            if(!($Wc1H9))goto L19107;
            $Wc1H9=count($A__AA_AA)+count($A__AAA__);
            $Wc1HA=$Wc1H9>=$A__AA__A;
            if(!($Wc1HA))goto L19107;
            unset($Wc1tIH9);
            $Wc1tIH9=true;
            $A__AAA_A=$Wc1tIH9;
        }
        L19107:
        $Wc1U=empty($A__AAA_A);
        if ($Wc1U) {
            return __json(0,'人数不足');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=intval($A__AA_A_['sup_uid']);
        $A__AAAA_=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A__AAAA_);
        $A__AAAAA=$Wc1tIH9;
        $Wc1U=empty($A__AAAAA);
        if ($Wc1U) {
            unset($Wc1tIH9);
            $Wc1tIH9=0;
            $A__AAAA_=$Wc1tIH9;
        }
        $Wc1vPH9='0-' . $A__AA_A_['id'];
        $Wc1zAH9=array();
        $Wc1zAH9['sup_uid']=0;
        $Wc1zAH9['sup_path']=$Wc1vPH9;
        $Wc1zAH9['is_transfer']=1;
        $Wc1zAH9['is_distributor']=1;
        $Wc1zAH9['distributor_status']=1;
        $Wc1zAH9['transfer_sup_uid']=$A__AAAA_;
        unset($Wc1tIHA);
        $Wc1tIHA=$Wc1zAH9;
        $A_A_____=$Wc1tIHA;
        $Wc1H9=intval($A__AA_A_['first_sup_uid'])<=0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=$A__AAAA_;
            $A_A_____['first_sup_uid']=$Wc1tIH9;
        }
        $Wc1zAvPH9=array();
        $Wc1zAvPH9["id"]=$A__AA_A_['id'];
        unset($Wc1tIH9);
        $Wc1tIH9=Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_A_____);
        $A_A____A=$Wc1tIH9;
        $Wc1U=empty($A_A____A);
        if ($Wc1U) {
            return __json(0,'更新推荐人失败');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=$A__AA__A;
        $A_A___A_=$Wc1tIH9;
        $Wc1H9=!empty($A__AAA__);
        if ($Wc1H9) {
            unset($Wc1Ec1);
            $Wc1Ec1=array();
            foreach($A__AAA__ as $A_A___AA=>$A_A__A__){$Wc1Ec1[$A_A___AA]=$A_A__A__;};
            $Wc11i=0;
            L21615:
            $Wc1H9=$Wc11i<count($Wc1Ec1);
            if(!($Wc1H9))goto L22144;
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $A_A___AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A_A___AA[$Wc11i];
            $A_A___AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$A_A___AA];
            $A_A__A__=$Wc1tIH9;
            $Wc1oB7=$A_A___A_;
            $Wc1oB8=$A_A___A_-1;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1oB8;
            $A_A___A_=$Wc1tIH9;
            $Wc11i=$Wc11i+1;
            goto L21615;
        }
        L22144:
        unset($Wc1Ec1);
        $Wc1Ec1=array();
        foreach($A__AA_AA as $A_A___AA=>$A_A__A__){$Wc1Ec1[$A_A___AA]=$A_A__A__;};
        $Wc11i=0;
        L22281:
        $Wc1H9=$Wc11i<count($Wc1Ec1);
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=array_keys($Wc1Ec1);
            $A_A___AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$A_A___AA[$Wc11i];
            $A_A___AA=$Wc1tIH9;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1Ec1[$A_A___AA];
            $A_A__A__=$Wc1tIH9;
            $Wc1OiRy117=1006;
            $Wc1H9=$A_A___A_<=0;
            if ($Wc1H9) {
                $Wc1OiRy117=$Wc1BuEt15[2]*$Wc1BuEt15[2];
            }
            $Wc1H9=16*4;
            $Wc1HA=$Wc1H9-39;
            $Wc1HB=$Wc1OiRy117==$Wc1HA;
            if(!($Wc1HB))goto L23328;
            goto L25387;
            L23328:
            $Wc1H9=!empty($A__AAAAA);
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=$A__AAAAA['sup_path'];
                $A_A__A_A=$Wc1tIH9;
            } else {
                unset($Wc1tIH9);
                $Wc1tIH9="0";
                $A_A__A_A=$Wc1tIH9;
            }
            $Wc1zAH9=array();
            $Wc1zAH9['sup_uid']=$A__AAAA_;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1zAH9;
            $A_A_____=$Wc1tIH9;
            $Wc1H9=intval($A_A__A__['first_sup_uid'])<=0;
            if ($Wc1H9) {
                unset($Wc1tIH9);
                $Wc1tIH9=$A__AA_A_['id'];
                $A_A_____['first_sup_uid']=$Wc1tIH9;
            }
            $Wc1zAvPH9=array();
            $Wc1zAvPH9["id"]=$A_A__A__['id'];
            Db::name("bbfx_user")->where($Wc1zAvPH9)->update($A_A_____);
            $Wc1oB8=$A_A___A_;
            $Wc1oB9=$A_A___A_-1;
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1oB9;
            $A_A___A_=$Wc1tIH9;
            $Wc11i=$Wc11i+1;
            goto L22281;
        }
        L25387:
        User::initSupPath();
        self::unfreezeMoney($A__AA_A_['id']);
        return __json(1,'操作成功');
}public static function unfreezeMoney($A_AA____,$A_AA___A=0)
{
        $__xend_args=array($A_AA____,$A_AA___A)+func_get_args();
        $A_AA____=$__xend_args[0];
        $A_AA___A=$__xend_args[1];
        $Wc1BuEt16=array();
        $Wc1BuEt16[]=7;
        $Wc1BuEt16[]=5;
        $Wc1BuEt16[]=13;
        $Wc1BuEt16[]=3;
        $Wc1BuEt16[]=15;
        unset($Wc1tIH9);
        $Wc1tIH9=self::getSet();
        $A_A__AAA=$Wc1tIH9;
        unset($Wc1tIH9);
        $Wc1tIH9=max(2,intval($A_A__AAA['transfer_num']));
        $A_A_A___=$Wc1tIH9;
        $Wc1H9=$A_A__AAA['status']!=1;
        $Wc1HB=(bool)$Wc1H9;
        if (!$Wc1HB) {
            $Wc1HA=$A_A__AAA['transfer_mode']!=1;
            $Wc1HB=(bool)$Wc1HA;
        }
        if ($Wc1HB) {
            return __json(0,'未开启2+1模式');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=User::getInfo($A_AA____);
        $A_A_A__A=$Wc1tIH9;
        $Wc1U=empty($A_A_A__A);
        if ($Wc1U) {
            return __json(0,'用户信息错误');
        }
        $Wc1OiRy153=3387;
        $Wc1H9=$A_AA___A==1;
        if ($Wc1H9) {
            $Wc1OiRy153=$Wc1BuEt16[1]*$Wc1BuEt16[3];
            goto L27002;
        }
        $Wc1OiRy153=$Wc1BuEt16[1]*$Wc1BuEt16[3];
        $Wc1OiRy153=$Wc1OiRy153+2087;
        L27002:
        $Wc1H9=17*7;
        $Wc1HA=$Wc1H9-104;
        $Wc1HB=$Wc1OiRy153==$Wc1HA;
        if ($Wc1HB) {
            unset($Wc1tIH9);
            $Wc1tIH9=$A_A_A__A;
            $A_A_A_A_=$Wc1tIH9;
            goto L27652;
        }
        $Wc1H9=8*13;
        $Wc1HA=$Wc1H9+1998;
        $Wc1HB=$Wc1OiRy153==$Wc1HA;
        if ($Wc1HB) {
            if ($A_A_A__A['first_sup_uid']>0) {
                unset($Wc1tIH9);
                $Wc1tIH9=User::getInfo($A_A_A__A['first_sup_uid']);
                $A_A_A_A_=$Wc1tIH9;
                goto L27652;
            }
            unset($Wc1tIH9);
            $Wc1tIH9=User::getInfo($A_A_A__A['sup_uid']);
            $A_A_A_A_=$Wc1tIH9;
        }
        L27652:
        $Wc1U=empty($A_A_A_A_);
        if ($Wc1U) {
            return __json(0,'用户信息错误');
        }
        unset($Wc1tIH9);
        $Wc1tIH9=round($A_A_A_A_['freeze_money'],2);
        $A_A_A_AA=$Wc1tIH9;
        $Wc1H9=$A_A_A_AA>0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=Fenxiao::getFreezeMoneyAuth($A_A_A_A_);
            $A_A_AA__=$Wc1tIH9;
            $Wc1U=empty($A_A_AA__);
            if(!($Wc1U))goto L29562;
            $Wc1vPH9=0-$A_A_A_AA;
            $Wc1zAvPH9=array();
            unset($Wc1tIHA);
            $Wc1tIHA=User::setUserMoney($A_A_A_A_['id'],$Wc1vPH9,3,23,"解除冻结创业基金",$Wc1zAvPH9);
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1tIHA;
            $A_A_AA_A=$Wc1tIH9;
            $Wc1H9=!empty($A_A_AA_A);
            if(!($Wc1H9))goto L29562;
            $Wc1H9=$A_A__AAA['settlement_type']==2;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                User::setUserMoney($A_A_A_A_['id'],$A_A_A_AA,1,23,"解除冻结创业基金",$Wc1zAvPH9);
                goto L29562;
            }
            $Wc1H9=$A_A__AAA['settlement_type']==3;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                User::setUserMoney($A_A_A_A_['id'],$A_A_A_AA,2,23,"解除冻结创业基金",$Wc1zAvPH9);
                goto L29562;
            }
            $Wc1zAvPH9=array();
            \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_A_A_['id'],$A_A_A_AA,23,"解除冻结创业基金",$Wc1zAvPH9);
        }
        L29562:
        unset($Wc1tIH9);
        $Wc1tIH9=round($A_A_A_A_['fund_money'],2);
        $A_A_AAA_=$Wc1tIH9;
        $Wc1H9=$A_A_AAA_>0;
        if ($Wc1H9) {
            unset($Wc1tIH9);
            $Wc1tIH9=Fenxiao::getFundMoneyAuth($A_A_A_A_);
            $A_A_AAAA=$Wc1tIH9;
            $Wc1U=empty($A_A_AAAA);
            if(!($Wc1U))goto L31160;
            $Wc1vPH9=0-$A_A_AAA_;
            $Wc1zAvPH9=array();
            unset($Wc1tIHA);
            $Wc1tIHA=User::setUserMoney($A_A_A_A_['id'],$Wc1vPH9,10,23,"解除冻结发展基金",$Wc1zAvPH9);
            unset($Wc1tIH9);
            $Wc1tIH9=$Wc1tIHA;
            $A_A_AA_A=$Wc1tIH9;
            $Wc1H9=!empty($A_A_AA_A);
            if(!($Wc1H9))goto L31160;
            $Wc1H9=$A_A__AAA['settlement_type']==2;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                User::setUserMoney($A_A_A_A_['id'],$A_A_AAA_,1,23,"解除冻结发展基金",$Wc1zAvPH9);
                goto L31160;
            }
            $Wc1H9=$A_A__AAA['settlement_type']==3;
            if ($Wc1H9) {
                $Wc1zAvPH9=array();
                User::setUserMoney($A_A_A_A_['id'],$A_A_AAA_,2,23,"解除冻结发展基金",$Wc1zAvPH9);
                goto L31160;
            }
            $Wc1zAvPH9=array();
            \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_A_A_A_['id'],$A_A_AAA_,23,"解除冻结发展基金",$Wc1zAvPH9);
        }
        L31160:
        return __json(1,'操作成功');
}
}
