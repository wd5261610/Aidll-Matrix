<?php
// decompiled from Appoint.php.decrypted.php
namespace app\common\model\bbfxshop;
if (!defined('AAA__A_AA___A')) {
    define('AAA__A_AA___A', 49);
}
if (!defined(__NAMESPACE__ . '\\AAA__A_AA___A')) {
    define(__NAMESPACE__ . '\\AAA__A_AA___A', 49);
}
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;
use app\common\model\bbfxshop\Fenxiao;
use app\common\model\bbfxshop\FenxiaoUpgrade;
use app\common\model\bbfxshop\FenxiaoLevel;

class Appoint extends Model{
public static function getSet()
{

        $fn='in_array';
        unset($config);
        $config=$fn;
        global $_W;
        unset($config);
        $config=$_W['base'];
        $config2=$config;
        if (empty($config2)) {
            unset($config);
            $config=\app\common\model\bbfxshop\Common::getConfig(true);
            $config2=$config;
        }
        $appoint='appoint';
        if (!in_array($appoint,(array)$config2['pay_plugin'])) {
            $result=array();
            return $result;
        }
        return $config2['fenxiao'];
}public static function appointUserUpgrade($param1,$param2,$param3)
{
        $tmp='AAA__AA__A_AA';
        $fn='time';
        unset($tmp2);
        $tmp2=$fn;
        unset($tmp2);
        $tmp2=self::getSet();
        $v7=$tmp2;
        $tmp='is_appoint';
        $tmp3=AAA__A_AA___A*60;
        $tmp4=$tmp3-2939;
        $v10=$v7['is_appoint']!=$tmp4;
        if ($v10) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused=$tmp2;
            $tmp='未开启指定奖';
            return __json($tmp6,$tmp);
        }
        unset($tmp2);
        $tmp2=User::getInfo($param1);
        $v14=$tmp2;
        if (empty($v14)) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused2=$tmp2;
            $tmp='指定用户信息错误';
            return __json($tmp6,$tmp);
        }
        unset($tmp2);
        $tmp2=User::getInfo($param2);
        $v16=$tmp2;
        if (empty($v16)) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused3=$tmp2;
            $tmp='指定用户信息错误';
            return __json($tmp6,$tmp);
        }
        $tmp='appoint';
        $v18='level';
        $tmp5=$v18 . $v16['level'];
        unset($v19);
        $v19=$v7['appoint'][$tmp5];
        $v20=$v19;
        if (empty($v20)) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused4=$tmp2;
            $tmp='规则不存在';
            return __json($tmp6,$tmp);
        }
        $tmp5=AAA__A_AA___A*60;
        $tmp6=$tmp5-2939;
        unset($v22);
        $v22=FenxiaoLevel::getLevels($tmp6);
        $v23=$v22;;;
        $tmp3=intval($v23[$v16['level']]['sort'])<=intval($v23[$v14['level']]['sort']);
        $v24=(bool)$tmp3;
        if ($v24) {
            unset($v25);
            $unused5=$v25;
            $tmp4=AAA__A_AA___A*60;
            $v10=$tmp4-2939;
            $v27=$v14['is_distributor']==$v10;
            $v24=(bool)$v27;
        }
        $v28=(bool)$v24;
        if ($v28) {
            unset($v29);
            $unused6=$v29;
            $v31=AAA__A_AA___A*60;
            $v32=$v31-2939;
            $v33=$v14['distributor_status']==$v32;
            $v28=(bool)$v33;
        }
        if ($v28) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused7=$tmp2;
            $tmp='不能指定该等级用户';
            return __json($tmp6,$tmp);
        };
        $tmp3=intval($v23[$v16['level']]['sort'])<=intval($v23[$param3]['sort']);
        if ($tmp3) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused8=$tmp2;
            $tmp='不能指定用户该等级';
            return __json($tmp6,$tmp);
        }
        $tmp='bbfx_fenxiao_upgrade_record';;
        $v36=0-3378;
        $v37=AAA__A_AA___A*69;
        $v38=$v36+$v37;;;
        $arr=array();
        $arr['uniacid']=UNIACID;
        $arr['type']=$v38;
        $arr['sup_uid']=$v16['id'];
        $arr['sup_level']=$v16['level'];
        $arr['level']=$param3;
        unset($count);
        $count=Db::name($tmp)->where($arr)->count();
        $v41=$count;
        unset($tmp2);
        $tmp2=intval($v41);
        $v41=$tmp2;
        $v42='level';
        $v36=$v42 . $param3;
        $tmp4=$v41>=intval($v20[$v36]['num']);
        if ($tmp4) {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused9=$tmp2;
            $tmp='可指定用户该等级次数不足';
            return __json($tmp6,$tmp);
        }
        $tmp='level';
        $v18='is_distributor';
        $tmp5=AAA__A_AA___A*60;
        $tmp6=$tmp5-2939;
        $v44=AAA__A_AA___A*60;
        $v45=$v44-2939;
        $now=time();
        $arr2=array();
        $arr2['level']=$param3;
        $arr2['is_distributor']=$tmp6;
        $arr2['distributor_status']=$v45;
        $arr2['upgrade_distributor_time']=$now;
        unset($arr22);
        $arr22=$arr2;
        $arr222=$arr22;
        $tmp='level';
        unset($tmp2);
        $tmp2=$v14['level'];
        $v50=$tmp2;
        $tmp='is_distributor';
        $tmp3=AAA__A_AA___A*60;
        $tmp4=$tmp3-2939;
        $v10=$v14['is_distributor']!=$tmp4;
        $v32=(bool)$v10;
        $v33=!$v32;
        if ($v33) {
            unset($v51);
            $unused10=$v51;
            $v18='distributor_status';
            $v27=AAA__A_AA___A*60;
            $v24=$v27-2939;
            $v31=$v14['distributor_status']!=$v24;
            $v32=(bool)$v31;
        }
        if ($v32) {
            unset($tmp2);
            $unused11=$tmp2;
            $tmp='become_distributor_time';
            unset($tmp2);
            $unused12=$tmp2;
            $v18='AAA__AA__A_AA';
            unset($tmp2);
            $tmp2=time();
            $arr222['become_distributor_time']=$tmp2;
            $tmp3=AAA__A_AA___A*60;
            $tmp4=$tmp3-2939;
            $v10=-1*$tmp4;
            unset($count);
            $count=$v10;
            unset($tmp2);
            $tmp2=$count;
            $v50=$tmp2;
        }
        $tmp='bbfx_user';;
        $arr3=array();
        $arr3['id']=$v14['id'];
        unset($tmp2);
        $tmp2=Db::name($tmp)->where($arr3)->update($arr222);
        $v56=$tmp2;
        if (!($v56)) {
            $tmp5=0-3378;
            $tmp6=AAA__A_AA___A*69;
            $v44=$tmp5+$tmp6;
            unset($tmp2);
            $unused13=$tmp2;
            $v42='id';
            unset($tmp2);
            $unused14=$tmp2;
            FenxiaoUpgrade::addUpgradeRecord($v44,$v14['id'],$param3,$v50,$v16['id']);
            self::setAppointReward($v16,$v20,$param3,$v14);
            $tmp5=AAA__A_AA___A*60;
            $tmp6=$tmp5-2939;
            unset($tmp2);
            $unused15=$tmp2;
            $tmp='指定升级成功';
            return __json($tmp6,$tmp);
        } else {
            $tmp5=17*AAA__A_AA___A;
            $tmp6=$tmp5-833;
            unset($tmp2);
            $unused16=$tmp2;
            $tmp='指定升级失败';
            return __json($tmp6,$tmp);
        }
}public static function setAppointReward($param1,$param2,$param3,$param4)
{
        unset($tmp);
        $tmp=self::getSet();
        $tmp2=$tmp;
        $v7='is_appoint';
        $v8=AAA__A_AA___A*40;
        $v9=$v8-1960;
        $v10=$v9-3723;
        $v11=AAA__A_AA___A*76;
        $v12=$v10+$v11;
        if ($tmp2['is_appoint']!=$v12) {
            return false;
        }
        $v13='level';
        $v14=$v13 . $param3;
        unset($v15);
        $v15=intval($param2[$v14]['money']);
        $v16=$v15;
        $v8=AAA__A_AA___A*40;
        $v9=$v8-1960;
        $v10=$v16>$v9;
        if ($v10) {
            unset($tmp);
            $unused=$tmp;
            $v7='uniacid';
            unset($tmp);
            $unused2=$tmp;
            unset($tmp);
            $unused3=$tmp;
            unset($tmp);
            $unused4=$tmp;
            $v21=AAA__A_AA___A*40;
            $v22=$v21-1960;
            unset($tmp);
            $unused5=$tmp;
            $v24=AAA__A_AA___A*40;
            $v25=$v24-1960;
            unset($tmp);
            $unused6=$tmp;
            $v27=AAA__A_AA___A*40;
            $v28=$v27-1960;
            unset($tmp);
            $unused7=$tmp;
            unset($tmp);
            $unused8=$tmp;
            unset($tmp);
            $unused9=$tmp;
            unset($tmp);
            $unused10=$tmp;
            $v33=0-1399;
            $v34=AAA__A_AA___A*29;
            $v35=$v33+$v34;
            unset($tmp);
            $unused11=$tmp;
            unset($tmp);
            $unused12=$tmp;
            $v38=AAA__A_AA___A*40;
            $v39=$v38-1960;
            $v40=$v39-3723;
            $v41=AAA__A_AA___A*76;
            $v42=$v40+$v41;
            unset($tmp);
            $unused13=$tmp;
            $v44=AAA__A_AA___A*40;
            $v45=$v44-1960;
            $v46=$v45-3723;
            $v47=AAA__A_AA___A*76;
            $v48=$v46+$v47;
            unset($tmp);
            $unused14=$tmp;
            unset($tmp);
            $unused15=$tmp;
            $now=time();
            $arr=array();
            $arr['uniacid']=UNIACID;
            $arr['user_id']=$param1['id'];
            $arr['order_id']=$v22;
            $arr['og_id']=$v25;
            $arr['goods_id']=$v28;
            $arr['xd_uid']=$param4['id'];
            $arr['money']=$v16;
            $arr['type']=$v35;
            $arr['level']=$param3;
            $arr['status']=$v42;
            $arr['is_daozhang']=$v48;
            $arr['createtime']=$now;
            unset($arr2);
            $arr2=$arr;
            unset($tmp);
            $tmp=$arr2;
            $tmp3=$tmp;
            unset($tmp);
            $unused16=$tmp;
            $v7='bbfx_fenxiao_order';
            unset($tmp);
            $tmp=Db::name($v7)->insertGetId($tmp3);
            $tmp4=$tmp;
            if($tmp4)goto X5geWjgx1o;
            goto X5gx1r;
            X5geWjgx1o:
            unset($tmp);
            $unused17=$tmp;
            $v7='id';
            unset($tmp);
            $tmp=$tmp4;
            $tmp3['id']=$tmp;
            unset($tmp);
            $unused18=$tmp;
            $v13='type';
            unset($tmp);
            $tmp=Fenxiao::getTypeText($tmp3['type']);
            $tmp5=$tmp;
            if (empty($tmp5)) {
                unset($tmp);
                $unused19=$tmp;
                $str='指定奖';
                unset($tmp);
                $tmp=$str;
                $tmp5=$tmp;
            }
            unset($tmp);
            $unused20=$tmp;
            $v13='user_id';
            unset($tmp);
            $unused21=$tmp;
            \app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($tmp3['user_id'],$v16,$tmp3['type'],$tmp5,$tmp3);
        }
        X5gx1r:
}
}
