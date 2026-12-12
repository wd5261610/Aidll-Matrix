<?php
// decompiled from DirectpushJiandan.php.decrypted.php
namespace app\common\model\bbfxshop;
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;
use app\common\model\bbfxshop\Fenxiao;
use app\common\model\bbfxshop\Order;

class DirectpushJiandan extends Model{
public static function getSet()
{
        $v1=defined("AAA_____A_AA__");
        $v2=!$v1;
        if ($v2) {
            $v1=define("AAA_____A_AA__", "AAA_____A_AA_A");
        }
        
        unset($config);
        $config=$v1;
        global $_W;
        unset($config);
        $config=$_W['base'];
        $config2=$config;
        if (empty($config2)) {
            unset($config);
            $config=\app\common\model\bbfxshop\Common::getConfig(true);
            $config2=$config;
        }
        $directpushJiandan='directpush_jiandan';
        $v2=!in_array($directpushJiandan,(array)$config2['pay_plugin']);
        if ($v2) {
            $result=array();
            return $result;
        }
        return $config2['fenxiao'];
}public static function setDirectpushJiandanRewardCommission($param1,$param2,$param3=[])
{
        $count=defined("AAA____A__A___");
        $tmp=!$count;
        if ($tmp) {
            $count=define("AAA____A__A___", "AAA____A__A__A");
        }
        
        unset($tmp2);
        $tmp2=$count;
        unset($tmp2);
        $tmp2=self::getSet();
        $v7=$tmp2;
        $tmp3='is_directpush_jiandan';
        $tmp=72*E_RECOVERABLE_ERROR;
        $tmp4=$tmp-294911;
        $tmp5=$v7['is_directpush_jiandan']!=$tmp4;
        $tmp6=(bool)$tmp5;
        $v12=!$tmp6;
        if ($v12) {
            unset($arr52);
            $unused=$arr52;
            $tmp6=(bool)empty($v7['directpush_jiandan']);
        }
        if ($tmp6) {
            return false;
        }
        $tmp3='AAA____A___AA_';
        $v15=is_array($param1);
        if ($v15) {
            unset($tmp2);
            $tmp2=$param1;
            $v16=$tmp2;
        } else {
            unset($tmp2);
            $tmp2=User::getInfo($param1);
            $v16=$tmp2;
        }
        if (empty($v16)) {
            return false;
        }
        $tmp3='AAA_____A_A_AA';
        $v17='id';
        $v15=in_array(intval($v16['id']),$param3);
        if ($v15) {
            return false;
        }
        unset($tmp2);
        $tmp2=intval($v16['id']);
        $param3[]=$tmp2;
        $tmp3='is_distributor';
        $tmp=72*E_RECOVERABLE_ERROR;
        $tmp4=$tmp-294911;
        $tmp5=$v16['is_distributor']==$tmp4;
        $v18=(bool)$tmp5;
        if ($v18) {
            unset($v19);
            $unused2=$v19;
            $tmp6=72*E_RECOVERABLE_ERROR;
            $v12=$tmp6-294911;
            $v21=$v16['distributor_status']==$v12;
            $v18=(bool)$v21;
        }
        if ($v18) {
            unset($tmp2);
            $unused3=$tmp2;
            $tmp3='directpush_jiandan';
            unset($tmp2);
            $tmp2=$v7['directpush_jiandan'];
            $v23=$tmp2;
            $tmp=E_RECOVERABLE_ERROR*53;
            $tmp4=$tmp-217088;
            unset($v24);
            $v24=$tmp4;
            unset($tmp2);
            $tmp2=$v24;
            $v25=$tmp2;
            $tmp=E_RECOVERABLE_ERROR*53;
            $tmp4=$tmp-217088;
            unset($v24);
            $v24=$tmp4;
            unset($tmp2);
            $tmp2=$v24;
            $v26=$tmp2;
            unset($tmp2);
            $unused4=$tmp2;
            $tmp3='bbfx_user';
            unset($tmp2);
            $unused5=$tmp2;
            unset($tmp2);
            $unused6=$tmp2;
            unset($tmp2);
            $unused7=$tmp2;
            $arr=array();
            $arr['uniacid']=UNIACID;
            $arr['sup_uid']=$v16['id'];
            unset($tmp2);
            $unused8=$tmp2;
            $v33='id';
            unset($tmp2);
            $tmp2=Db::name($tmp3)->where($arr)->field($v33)->select();
            $v34=$tmp2;
            $tmp=!empty($v34);
            if ($tmp) {
                unset($tmp2);
                $unused9=$tmp2;
                $tmp3='id';
                unset($tmp2);
                $tmp2=array_column($v34,$tmp3);
                $param3=$tmp2;
                unset($tmp2);
                $unused10=$tmp2;
                unset($tmp2);
                $unused11=$tmp2;
                $v17='in';
                $arr2=array();
                $arr2[]=$v17;
                $arr2[]=$param3;
                $arr3=array();
                $arr3['o.user_id']=$arr2;
                unset($tmp2);
                $tmp2=Order::getAchievement($arr3);
                $v26=$tmp2;
                unset($tmp2);
                $unused12=$tmp2;
                $tmp3='AAA____A___AAA';
                $v41=74*E_RECOVERABLE_ERROR;
                $v42=$v41-303102;
                unset($v24);
                $v24=round($v26,$v42);
                unset($tmp2);
                $tmp2=$v24;
                $v26=$tmp2;
            }
            $tmp=E_RECOVERABLE_ERROR*53;
            $tmp4=$tmp-217088;
            unset($v24);
            $v24=$tmp4;
            unset($tmp2);
            $tmp2=$v24;
            $v43=$tmp2;
            unset($arr4);
            $arr4=array();
            foreach($v23 as $v45=>$v46){$arr4[$v45]=$v46;}
            $v47=0;
            Y4nx19:
            unset($tmp2);
            $unused13=$tmp2;
            $count=count($arr4);
            $tmp=$v47<$count;
            if ($tmp) {
                unset($tmp2);
                $unused14=$tmp2;
                $count=array_keys($arr4);
                unset($tmp2);
                $tmp2=$count;
                $v45=$tmp2;
                unset($tmp2);
                $tmp2=$v45[$v47];
                $v45=$tmp2;
                unset($tmp2);
                $tmp2=$arr4[$v45];
                $v46=$tmp2;
                unset($tmp2);
                $unused15=$tmp2;
                unset($tmp2);
                $tmp2=intval($v46['achievement']);
                $v51=$tmp2;
                unset($tmp2);
                $unused16=$tmp2;
                unset($tmp2);
                $tmp2=floatval($v46['reward']);
                $v53=$tmp2;
                $tmp=E_RECOVERABLE_ERROR*53;
                $tmp4=$tmp-217088;
                $tmp5=$v51>=$tmp4;
                $v18=(bool)$tmp5;
                if ($v18) {
                    $tmp6=E_RECOVERABLE_ERROR*53;
                    $v12=$tmp6-217088;
                    $v21=$v53>$v12;
                    $v18=(bool)$v21;
                }
                $v54=(bool)$v18;
                if ($v54) {
                    $v55=$v26>=$v51;
                    $v54=(bool)$v55;
                }
                if ($v54) {
                    $tmp=99*E_RECOVERABLE_ERROR;
                    $tmp4=$tmp-405404;
                    $tmp5=$v53/$tmp4;
                    unset($tmp2);
                    $unused17=$tmp2;
                    $tmp3='price';
                    $tmp6=$tmp5*$param2['price'];
                    unset($v57);
                    $v57=$tmp6;
                    unset($tmp2);
                    $tmp2=$v57;
                    $v25=$tmp2;
                    unset($tmp2);
                    $tmp2=$v45;
                    $v43=$tmp2;
                }
                $v47=$v47+1;
                goto Y4nx19;
            }
            $tmp=E_RECOVERABLE_ERROR*53;
            $tmp4=$tmp-217088;
            $tmp5=$v25>$tmp4;
            if($tmp5)goto Y4neWjgx1r;
            goto Y4nx1u;
            Y4neWjgx1r:
            unset($tmp2);
            $unused18=$tmp2;
            $tmp3='uniacid';
            unset($tmp2);
            $unused19=$tmp2;
            unset($tmp2);
            $unused20=$tmp2;
            unset($tmp2);
            $unused21=$tmp2;
            unset($tmp2);
            $unused22=$tmp2;
            unset($tmp2);
            $unused23=$tmp2;
            $v33='og_id';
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
            $v41=0-151528;
            $v42=37*E_RECOVERABLE_ERROR;
            $v71=$v41+$v42;
            unset($tmp2);
            $unused31=$tmp2;
            unset($tmp2);
            $unused32=$tmp2;
            $v74=E_RECOVERABLE_ERROR*53;
            $v75=$v74-217088;
            unset($tmp2);
            $unused33=$tmp2;
            unset($tmp2);
            $unused34=$tmp2;
            $now=time();
            $arr5=array();
            $arr5['uniacid']=UNIACID;
            $arr5['user_id']=$v16['id'];
            $arr5['order_id']=$param2['order_id'];
            $arr5['og_id']=$param2['id'];
            $arr5['goods_id']=$param2['goods_id'];
            $arr5['xd_uid']=$param2['user_id'];
            $arr5['money']=$v25;
            $arr5['type']=$v71;
            $arr5['level']=$v43;
            $arr5['is_daozhang']=$v75;
            $arr5['createtime']=$now;
            unset($arr52);
            $arr52=$arr5;
            unset($tmp2);
            $tmp2=$arr52;
            $v80=$tmp2;
            unset($tmp2);
            $unused35=$tmp2;
            unset($tmp2);
            $unused36=$tmp2;
            unset($tmp2);
            $unused37=$tmp2;
            unset($tmp2);
            $unused38=$tmp2;
            unset($tmp2);
            $tmp2=Fenxiao::is_existenceCommission($v80['order_id'],$v80['og_id'],$v80['type'],$v80['user_id']);
            $v85=$tmp2;
            if(empty($v85))goto Y4neWjgx1t;
            goto Y4nx1u;
            Y4neWjgx1t:
            unset($tmp2);
            $unused39=$tmp2;
            $tmp3='bbfx_fenxiao_order';
            Db::name($tmp3)->insert($v80);
        }
        Y4nx1u:
        ;
        $tmp=!empty($v16['sup_uid']);
        if ($tmp) {
            unset($tmp2);
            $unused40=$tmp2;
            self::setDirectpushJiandanRewardCommission($v16['sup_uid'],$param2,$param3);
        }
}
}
