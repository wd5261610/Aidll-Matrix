<?php
// decompiled from Repurchasepingji.php.decrypted.php
namespace app\common\model\bbfxshop;
if (!defined('A____A_A_A_AA_')) {
    define('A____A_A_A_AA_', 51);
}
if (!defined(__NAMESPACE__ . '\\A____A_A_A_AA_')) {
    define(__NAMESPACE__ . '\\A____A_A_A_AA_', 51);
}
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;
use app\common\model\bbfxshop\Fenxiao;

class Repurchasepingji extends Model{
public static function getSet()
{
        global $_W;
        unset($config);
        $config=$_W['base'];
        $config2=$config;
        if (empty($config2)) {
            unset($config);
            $config=\app\common\model\bbfxshop\Common::getConfig(true);
            $config2=$config;
        }
        $repurchasepingji='repurchasepingji';
        if (!in_array($repurchasepingji,(array)$config2['pay_plugin'])) {
            $result=array();
            return $result;
        }
        return $config2['fenxiao'];
}public static function setPingjiCommission($param1,$param2,$param3)
{
        unset($v4);
        $v4=self::getSet();
        $v5=$v4;
        $v6=A____A_A_A_AA_*44;
        $v7=$v6-2243;
        $v8=$v5['is_repurchase_pingji']!=$v7;
        $v9=(bool)$v8;
        if (!$v9) {
            unset($v10);
            $unused=$v10;
            $v12=A____A_A_A_AA_*44;
            $v13=$v12-2243;
            $v14=$param3['is_distributor']!=$v13;
            $v9=(bool)$v14;
        }
        $v15=(bool)$v9;
        if (!$v15) {
            unset($v16);
            $unused2=$v16;
            $v18=A____A_A_A_AA_*44;
            $v19=$v18-2243;
            $v20=$param3['distributor_status']!=$v19;
            $v15=(bool)$v20;
        }
        if ($v15) {
            return false;
        }
        $v6=(int)$v5['repurchase_pingji_layer'];
        unset($v21);
        $v21=$v6;
        $v22=$v21;
        unset($v4);
        $v4=$param2[$param3['level']];
        $v23=$v4;
        $v6=A____A_A_A_AA_*44;
        $v7=$v6-2243;
        $v8=$v23['is_repurchase_pingji']==$v7;
        if ($v8) {
            unset($v4);
            $unused3=$v4;
            $v25=20*A____A_A_A_AA_;
            $v26=$v25-1020;
            self::setPingjiCommissionItem($param1,$v23,$param3['sup_uid'],$v26,$v22);
        }
}public static function setPingjiCommissionItem($param1,$param2,$param3,$param4,$param5)
{
        $tmp='repurchase_pingji_reward';
        unset($tmp2);
        $tmp2=$param2['repurchase_pingji_reward'];
        $v8=$tmp2;
        if (empty($v8)) {
            return false;
        }
        unset($tmp2);
        $tmp2=User::getInfo($param3);
        $v9=$tmp2;
        if (empty($v9)) {
            return false;
        }
        $tmp='is_distributor';
        $v10=0-4692;
        $v11=A____A_A_A_AA_*92;
        $v12=$v10+$v11;
        $v13=$v12-3008;
        $v14=59*A____A_A_A_AA_;
        $v15=$v13+$v14;
        $v16=$v9['is_distributor']==$v15;
        $v17=(bool)$v16;
        if ($v17) {
            unset($v18);
            $unused=$v18;
            $v20=0-4692;
            $v21=A____A_A_A_AA_*92;
            $v22=$v20+$v21;
            $v23=$v22-3008;
            $v24=59*A____A_A_A_AA_;
            $v25=$v23+$v24;
            $v26=$v9['distributor_status']==$v25;
            $v17=(bool)$v26;
        }
        $v27=(bool)$v17;
        if ($v27) {
            unset($v28);
            $unused2=$v28;
            unset($v30);
            $unused3=$v30;
            $v32=$v9['level']==$param2['id'];
            $v27=(bool)$v32;
        }
        if ($v27) {
            $v10=(float)$v8[$param4];
            unset($v33);
            $v33=$v10;
            unset($tmp2);
            $tmp2=$v33;
            $v34=$tmp2;
            $v10=0-4692;
            $v11=A____A_A_A_AA_*92;
            $v12=$v10+$v11;
            if ($v34>$v12) {
                unset($tmp2);
                $unused4=$tmp2;
                $tmp='uniacid';
                unset($tmp2);
                $unused5=$tmp2;
                unset($tmp2);
                $unused6=$tmp2;
                unset($tmp2);
                $unused7=$tmp2;
                unset($tmp2);
                $unused8=$tmp2;
                unset($tmp2);
                $unused9=$tmp2;
                unset($tmp2);
                $unused10=$tmp2;
                unset($tmp2);
                $unused11=$tmp2;
                unset($tmp2);
                $unused12=$tmp2;
                unset($tmp2);
                $unused13=$tmp2;
                unset($tmp2);
                $unused14=$tmp2;
                unset($tmp2);
                $unused15=$tmp2;
                unset($tmp2);
                $unused16=$tmp2;
                $v48=0-2687;
                $v49=A____A_A_A_AA_*53;
                $v50=$v48+$v49;
                unset($tmp2);
                $unused17=$tmp2;
                unset($tmp2);
                $unused18=$tmp2;
                unset($tmp2);
                $unused19=$tmp2;
                $v54=0-4692;
                $v55=A____A_A_A_AA_*92;
                $v56=$v54+$v55;
                $v57=$v56-3008;
                $v58=59*A____A_A_A_AA_;
                $v59=$v57+$v58;
                $v60=$param4+$v59;
                unset($tmp2);
                $unused20=$tmp2;
                $v62=0-4692;
                $v63=A____A_A_A_AA_*92;
                $v64=$v62+$v63;
                unset($tmp2);
                $unused21=$tmp2;
                unset($tmp2);
                $unused22=$tmp2;
                $now=time();
                $arr=array();
                $arr['uniacid']=UNIACID;
                $arr['user_id']=$v9['id'];
                $arr['order_id']=$param1['order_id'];
                $arr['og_id']=$param1['id'];
                $arr['goods_id']=$param1['goods_id'];
                $arr['xd_uid']=$param1['user_id'];
                $arr['money']=$v34;
                $arr['type']=$v50;
                $arr['level']=$v9['level'];
                $arr['layer']=$v60;
                $arr['is_daozhang']=$v64;
                $arr['createtime']=$now;
                unset($arr3);
                $arr3=$arr;
                unset($tmp2);
                $tmp2=$arr3;
                $v70=$tmp2;
                unset($tmp2);
                $unused23=$tmp2;
                $tmp='bbfx_fenxiao_order';
                unset($tmp2);
                $unused24=$tmp2;
                unset($tmp2);
                $unused25=$tmp2;
                unset($tmp2);
                $unused26=$tmp2;
                unset($tmp2);
                $unused27=$tmp2;
                unset($tmp2);
                $unused28=$tmp2;
                unset($tmp2);
                $unused29=$tmp2;
                unset($tmp2);
                $unused30=$tmp2;
                unset($tmp2);
                $unused31=$tmp2;
                unset($tmp2);
                $unused32=$tmp2;
                unset($tmp2);
                $unused33=$tmp2;
                $arr2=array();
                $arr2['order_id']=$v70['order_id'];
                $arr2['og_id']=$v70['og_id'];
                $arr2['type']=$v70['type'];
                $arr2['level']=$v70['level'];
                $arr2['layer']=$v70['layer'];
                unset($tmp2);
                $tmp2=Db::name($tmp)->where($arr2)->find();
                $v83=$tmp2;
                if(empty($v83))goto Y4neWjgx13;
                goto Y4nxz;
                Y4neWjgx13:
                unset($tmp2);
                $unused34=$tmp2;
                $tmp='bbfx_fenxiao_order';
                Db::name($tmp)->insert($v70);
            }
            Y4nxz:
            $unused35=$param4;
            $v86=$param4+1;
            unset($tmp2);
            $tmp2=$v86;
            $param4=$tmp2;
        }
        $v10=$param4<$param5;
        $v15=(bool)$v10;
        if ($v15) {
            $v11=0-4692;
            $v12=A____A_A_A_AA_*92;
            $v13=$v11+$v12;
            $v14=$param5>$v13;
            $v15=(bool)$v14;
        }
        if ($v15) {
            unset($tmp2);
            $unused36=$tmp2;
            return self::setPingjiCommissionItem($param1,$param2,$v9['sup_uid'],$param4,$param5);
        }
        return true;
}
}
