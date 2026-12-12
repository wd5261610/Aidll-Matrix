<?php
// decompiled from Contribution.php.decrypted.php
namespace app\common\model\bbfxshop;
if (!defined('AAAA_A__AA____')) {
    define('AAAA_A__AA____', 56);
}
if (!defined(__NAMESPACE__ . '\\AAAA_A__AA____')) {
    define(__NAMESPACE__ . '\\AAAA_A__AA____', 56);
}
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;

class Contribution extends Model{
public static function getSet()
{
        global $_W;
        $v1='base';
        unset($config);
        $config=$_W['base'];
        $config2=$config;
        if (empty($config2)) {
            unset($config);
            $config=\app\common\model\bbfxshop\Common::getConfig(true);
            $config2=$config;
        }
        $v1='contribution';
        if (!in_array($v1,(array)$config2['pay_plugin'])) {
            $result=array();
            return $result;
        }
        $v1='contribution';
        return $config2['contribution'];
}public static function settlement($param1,$param2=0)
{
        unset($tmp);
        $tmp=self::getSet();
        $tmp10=$tmp;
        $tmp2='source';
        unset($tmp);
        $tmp=$tmp10['source'];
        $tmp11=$tmp;
        $tmp2='status';
        $tmp3=AAAA_A__AA____*60;
        $tmp4=$tmp3-3359;
        $tmp5=$tmp10['status']!=$tmp4;
        $tmp6=(bool)$tmp5;
        $v11=!$tmp6;
        if ($v11) {
            $tmp6=(bool)empty($tmp11);
        }
        if ($tmp6) {
            $tmp7=2*AAAA_A__AA____;
            $tmp8=$tmp7-112;
            unset($tmp);
            $unused=$tmp;
            $tmp2='未开启';
            return __json($tmp8,$tmp2);
        }
        $v15=748;
        $tmp3=AAAA_A__AA____*60;
        $tmp4=$tmp3-3359;
        $tmp5=$param2==$tmp4;
        if ($tmp5) {
            $v15=$v16[2]*$v16[1];
            goto Y4nxf;
        }
        $v15=$v16[3]*$v16[2];
        $v15=143+$v15;
        Y4nxf:
        $tmp3=3*13;
        $tmp4=$tmp3+42;
        $tmp5=$v15==$tmp4;
        if ($tmp5) {
            $tmp3=!is_array($param1);
            if($tmp3)goto Y4neWjgxi;
            goto Y4nxl;
            Y4neWjgxi:
            unset($tmp);
            $unused2=$tmp;
            $tmp2='bbfx_member_card_order';
            unset($tmp);
            $unused3=$tmp;
            unset($tmp);
            $unused4=$tmp;
            unset($tmp);
            $unused5=$tmp;
            $v21=AAAA_A__AA____*60;
            $v22=$v21-3359;
            $arr=array();
            $arr['uniacid']=UNIACID;
            $arr['id']=intval($param1);
            $arr['status']=$v22;
            unset($data);
            $data=Db::name($tmp2)->where($arr)->find();
            unset($tmp);
            $tmp=$data;
            $param1=$tmp;
            goto Y4nxl;
        }
        $tmp3=4*5;
        $tmp4=$tmp3+204;
        $tmp5=$v15==$tmp4;
        if ($tmp5) {
            $tmp3=!is_array($param1);
            if($tmp3)goto Y4neWjgxk;
            goto Y4nxl;
            Y4neWjgxk:
            unset($tmp);
            $unused6=$tmp;
            $tmp2='bbfx_order';
            unset($tmp);
            $unused7=$tmp;
            unset($tmp);
            $unused8=$tmp;
            unset($tmp);
            $unused9=$tmp;
            $v21=AAAA_A__AA____*60;
            $v22=$v21-3359;
            unset($tmp);
            $unused10=$tmp;
            unset($tmp);
            $unused11=$tmp;
            $in='in';
            $v32=AAAA_A__AA____*60;
            $v33=$v32-3359;
            $v34=-1*$v33;
            $v35=18*AAAA_A__AA____;
            $v36=$v35-1006;
            $arr2=array();
            $arr2[]=$v34;
            $arr2[]=$v36;
            $arr3=array();
            $arr3[]=$in;
            $arr3[]=$arr2;
            $arr4=array();
            $arr4['uniacid']=UNIACID;
            $arr4['id']=intval($param1);
            $arr4['is_pay']=$v22;
            $arr4['refund_status']=$arr3;
            unset($data2);
            $data2=Db::name($tmp2)->where($arr4)->find();
            unset($tmp);
            $tmp=$data2;
            $param1=$tmp;
        }
        Y4nxl:
        if (empty($param1)) {
            $tmp7=2*AAAA_A__AA____;
            $tmp8=$tmp7-112;
            unset($tmp);
            $unused12=$tmp;
            $tmp2='订单不存在';
            return __json($tmp8,$tmp2);
        }
        $tmp3=2*AAAA_A__AA____;
        $tmp4=$tmp3-112;
        unset($data);
        $data=$tmp4;
        $v42=$data;
        $v43=738;
        $tmp3=AAAA_A__AA____*60;
        $tmp4=$tmp3-3359;
        $tmp5=$param2==$tmp4;
        if ($tmp5) {
            $v43=$v16[3]*$v16[0];
            goto Y4nxw;
        }
        $v43=$v16[1]*$v16[0];
        $v43=$v43+649;
        Y4nxw:
        $tmp3=15*15;
        $tmp4=$tmp3-207;
        $tmp5=$v43==$tmp4;
        if ($tmp5) {
            unset($tmp);
            $unused13=$tmp;
            $tmp2='price';
            unset($tmp);
            $tmp=$param1['price'];
            $v42=$tmp;
            goto Y4nxy;
        }
        $tmp3=19*3;
        $tmp4=$tmp3+610;
        $tmp5=$v43==$tmp4;
        if ($tmp5) {
            unset($tmp);
            $unused14=$tmp;
            $tmp2='price';
            unset($tmp);
            $tmp=$param1['price'];
            $v42=$tmp;
        }
        Y4nxy:
        $tmp7=AAAA_A__AA____*60;
        $tmp8=$tmp7-3359;
        $v46=in_array($tmp8,$tmp11['option']);
        if ($v46) {
            unset($tmp);
            $unused15=$tmp;
            $tmp2='rate1';
            $tmp3=0-4648;
            $tmp4=AAAA_A__AA____*83;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-3652;
            $v11=67*AAAA_A__AA____;
            $v48=$tmp6+$v11;
            $v49=$tmp11['rate1']/$v48;
            $v50=$v49*$v42;
            unset($tmp9);
            $tmp9=$v50;
            unset($tmp);
            $tmp=$tmp9;
            $tmp12=$tmp;
            unset($tmp);
            $unused16=$tmp;
            $tmp2='extend';
            $tmp3=AAAA_A__AA____*60;
            $tmp4=$tmp3-3359;
            unset($data);
            $data=$tmp4;
            unset($tmp);
            $tmp=$data;
            $param1['extend']=$tmp;
            unset($tmp);
            $unused17=$tmp;
            $tmp2='bbfx_money_log';
            unset($tmp);
            $unused18=$tmp;
            unset($tmp);
            $unused19=$tmp;
            unset($tmp);
            $unused20=$tmp;
            unset($tmp);
            $unused21=$tmp;
            $v21=0-4648;
            $v22=AAAA_A__AA____*83;
            $v59=$v21+$v22;
            $v60=$v59-1560;
            $v61=28*AAAA_A__AA____;
            $v62=$v60+$v61;
            unset($tmp);
            $unused22=$tmp;
            $v64=63*AAAA_A__AA____;
            $v65=$v64-3490;
            unset($tmp);
            $unused23=$tmp;
            unset($tmp);
            $unused24=$tmp;
            $arr5=array();
            $arr5['uniacid']=UNIACID;
            $arr5['user_id']=$param1['user_id'];
            $arr5['type']=$v62;
            $arr5['item_type']=$v65;
            $arr5['item_id']=$param1['id'];
            unset($tmp9);
            $tmp9=Db::name($tmp2)->where($arr5)->find();
            unset($tmp);
            $tmp=$tmp9;
            $tmp13=$tmp;
            $tmp6=(bool)empty($tmp13);
            if ($tmp6) {
                $tmp3=2*AAAA_A__AA____;
                $tmp4=$tmp3-112;
                $tmp5=$tmp12>$tmp4;
                $tmp6=(bool)$tmp5;
            }
            if($tmp6)goto Y4neWjgx17;
            goto Y4nx18;
            Y4neWjgx17:
            unset($tmp);
            $unused25=$tmp;
            $tmp7=0-4648;
            $tmp8=AAAA_A__AA____*83;
            $v71=$tmp7+$tmp8;
            $v72=$v71-1560;
            $v73=28*AAAA_A__AA____;
            $v74=$v72+$v73;
            $v75=63*AAAA_A__AA____;
            $v76=$v75-3490;
            unset($tmp);
            $unused26=$tmp;
            $v78='购买商品';
            User::setUserMoney($param1['user_id'],$tmp12,$v74,$v76,$v78,$param1);
        }
        Y4nx18:
        ;
        unset($tmp);
        $tmp=User::getInfo($param1['user_id']);
        $tmp14=$tmp;
        $tmp3=!empty($tmp14);
        if ($tmp3) {
            unset($tmp);
            $unused27=$tmp;
            unset($tmp);
            $tmp=User::getInfo($tmp14['sup_uid']);
            $tmp15=$tmp;
            $tmp3=!empty($tmp15);
            if($tmp3)goto Y4neWjgx1h;
            goto Y4nx1s;
            Y4neWjgx1h:
            $tmp7=18*AAAA_A__AA____;
            $tmp8=$tmp7-1006;
            unset($tmp);
            $unused28=$tmp;
            $v46=in_array($tmp8,$tmp11['option']);
            if ($v46) {
                unset($tmp);
                $unused29=$tmp;
                $tmp2='rate2';
                $tmp3=0-4648;
                $tmp4=AAAA_A__AA____*83;
                $tmp5=$tmp3+$tmp4;
                $tmp6=$tmp5-3652;
                $v11=67*AAAA_A__AA____;
                $v48=$tmp6+$v11;
                $v49=$tmp11['rate2']/$v48;
                $v50=$v49*$v42;
                unset($tmp9);
                $tmp9=$v50;
                unset($tmp);
                $tmp=$tmp9;
                $tmp12=$tmp;
                unset($tmp);
                $unused30=$tmp;
                $tmp2='extend';
                $tmp3=18*AAAA_A__AA____;
                $tmp4=$tmp3-1006;
                unset($data);
                $data=$tmp4;
                unset($tmp);
                $tmp=$data;
                $param1['extend']=$tmp;
                unset($tmp);
                $unused31=$tmp;
                $tmp2='bbfx_money_log';
                unset($tmp);
                $unused32=$tmp;
                unset($tmp);
                $unused33=$tmp;
                unset($tmp);
                $unused34=$tmp;
                unset($tmp);
                $unused35=$tmp;
                $v21=0-4648;
                $v22=AAAA_A__AA____*83;
                $v59=$v21+$v22;
                $v60=$v59-1560;
                $v61=28*AAAA_A__AA____;
                $v62=$v60+$v61;
                unset($tmp);
                $unused36=$tmp;
                $v64=AAAA_A__AA____*69;
                $v65=$v64-3825;
                unset($tmp);
                $unused37=$tmp;
                unset($tmp);
                $unused38=$tmp;
                $arr5=array();
                $arr5['uniacid']=UNIACID;
                $arr5['user_id']=$param1['user_id'];
                $arr5['type']=$v62;
                $arr5['item_type']=$v65;
                $arr5['item_id']=$param1['id'];
                unset($tmp9);
                $tmp9=Db::name($tmp2)->where($arr5)->find();
                unset($tmp);
                $tmp=$tmp9;
                $tmp13=$tmp;
                $tmp6=(bool)empty($tmp13);
                if ($tmp6) {
                    $tmp3=2*AAAA_A__AA____;
                    $tmp4=$tmp3-112;
                    $tmp5=$tmp12>$tmp4;
                    $tmp6=(bool)$tmp5;
                }
                if($tmp6)goto Y4neWjgx1n;
                goto Y4nx1i;
                Y4neWjgx1n:
                unset($tmp);
                $unused39=$tmp;
                $tmp7=0-4648;
                $tmp8=AAAA_A__AA____*83;
                $v71=$tmp7+$tmp8;
                $v72=$v71-1560;
                $v73=28*AAAA_A__AA____;
                $v74=$v72+$v73;
                $v75=AAAA_A__AA____*69;
                $v76=$v75-3825;
                unset($tmp);
                $unused40=$tmp;
                $v78='直推业绩';
                User::setUserMoney($tmp15['id'],$tmp12,$v74,$v76,$v78,$param1);
            }
            Y4nx1i:
            $tmp7=AAAA_A__AA____*41;
            $tmp8=$tmp7-2293;
            unset($tmp);
            $unused41=$tmp;
            $v46=in_array($tmp8,$tmp11['option']);
            if($v46)goto Y4neWjgx1p;
            goto Y4nx1s;
            Y4neWjgx1p:
            unset($tmp);
            $unused42=$tmp;
            $tmp2='rate3';
            $tmp3=0-4648;
            $tmp4=AAAA_A__AA____*83;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-3652;
            $v11=67*AAAA_A__AA____;
            $v48=$tmp6+$v11;
            $v49=$tmp11['rate3']/$v48;
            $v50=$v49*$v42;
            unset($tmp9);
            $tmp9=$v50;
            unset($tmp);
            $tmp=$tmp9;
            $tmp12=$tmp;
            $tmp3=2*AAAA_A__AA____;
            $tmp4=$tmp3-112;
            $tmp5=$tmp12>$tmp4;
            if($tmp5)goto Y4neWjgx1r;
            goto Y4nx1s;
            Y4neWjgx1r:
            unset($tmp);
            $unused43=$tmp;
            unset($tmp);
            $unused44=$tmp;
            $arr6=array();
            $arr6[]=$tmp14['id'];
            self::jisuanTeamContributionValue($tmp15['id'],$tmp12,$param1,$arr6);
        }
        Y4nx1s:
        $tmp7=AAAA_A__AA____*60;
        $tmp8=$tmp7-3359;
        $tmp2='操作成功';
        return __json($tmp8,$tmp2);
}public static function jisuanTeamContributionValue($param1,$param2,$param3,$param4)
{
        unset($v5);
        $v5=User::getInfo($param1);
        $v6=$v5;
        if (empty($v6)) {
            return true;
        }
        if (in_array($v6['id'],$param4)) {
            return true;
        }
        $v7='extend';
        $v8=58*AAAA_A__AA____;
        $v9=$v8-3245;
        unset($v10);
        $v10=$v9;
        $param3['extend']=$v10;
        $v7='bbfx_money_log';;;
        $v11=0-3584;
        $v12=64*AAAA_A__AA____;
        $v13=$v11+$v12;
        $v14=$v13-384;
        $v15=7*AAAA_A__AA____;
        $v16=$v14+$v15;
        $v17=AAAA_A__AA____*37;
        $v18=$v17-2032;;
        $arr=array();
        $arr['uniacid']=UNIACID;
        $arr['user_id']=$param3['user_id'];
        $arr['type']=$v16;
        $arr['item_type']=$v18;
        $arr['item_id']=$param3['id'];
        unset($data);
        $data=Db::name($v7)->where($arr)->find();
        $data2=$data;
        $v22=(bool)empty($data2);
        if ($v22) {
            $v8=0-3584;
            $v9=64*AAAA_A__AA____;
            $v23=$v8+$v9;
            $v24=$param2>$v23;
            $v22=(bool)$v24;
        }
        if ($v22) {
            unset($v5);
            $unused=$v5;
            $v26=0-3584;
            $v27=64*AAAA_A__AA____;
            $v28=$v26+$v27;
            $v29=$v28-384;
            $v30=7*AAAA_A__AA____;
            $v31=$v29+$v30;
            $v32=AAAA_A__AA____*37;
            $v33=$v32-2032;
            unset($v5);
            $unused2=$v5;
            $str='团队业绩';
            User::setUserMoney($v6['id'],$param2,$v31,$v33,$str,$param3);
        }
        $v7='id';
        unset($v5);
        $v5=$v6['id'];
        $param4[]=$v5;
        return self::jisuanTeamContributionValue($v6['sup_uid'],$param2,$param3,$param4);
}public static function jisuanShareContributionValue($param1)
{
        unset($tmp);
        $tmp=self::getSet();
        $tmp9=$tmp;
        $tmp2='source';
        unset($tmp);
        $tmp=$tmp9['source'];
        $tmp10=$tmp;
        $tmp2='status';
        $v6=AAAA_A__AA____*94;
        $v7=$v6-5263;
        $v8=$tmp9['status']!=$v7;
        $v9=(bool)$v8;
        $v10=!$v9;
        if ($v10) {
            $v9=(bool)empty($tmp10);
        }
        if ($v9) {
            $tmp3=0-1008;
            $tmp4=AAAA_A__AA____*18;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-5488;
            $tmp7=AAAA_A__AA____*98;
            $tmp8=$tmp6+$tmp7;
            unset($tmp);
            $unused=$tmp;
            $tmp2='未开启';
            return __json($tmp8,$tmp2);
        }
        $tmp3=AAAA_A__AA____*88;
        $tmp4=$tmp3-4924;
        $v8=!in_array($tmp4,$tmp10['option']);
        if ($v8) {
            $tmp3=0-1008;
            $tmp4=AAAA_A__AA____*18;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-5488;
            $tmp7=AAAA_A__AA____*98;
            $tmp8=$tmp6+$tmp7;
            unset($tmp);
            $unused2=$tmp;
            $tmp2='未开启推荐用户获取贡献值';
            return __json($tmp8,$tmp2);
        }
        $tmp3=92*AAAA_A__AA____;
        $tmp4=$tmp3-5150;
        unset($v19);
        $v19=round($tmp10['rate4'],$tmp4);
        $v20=$v19;
        $v6=0-1008;
        $v7=AAAA_A__AA____*18;
        $v8=$v6+$v7;
        $v9=$v8-5488;
        $v10=AAAA_A__AA____*98;
        $v21=$v9+$v10;
        if ($v20<=$v21) {
            $tmp3=0-1008;
            $tmp4=AAAA_A__AA____*18;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-5488;
            $tmp7=AAAA_A__AA____*98;
            $tmp8=$tmp6+$tmp7;
            unset($tmp);
            $unused3=$tmp;
            $tmp2='未配置推荐用户贡献值';
            return __json($tmp8,$tmp2);
        }
        $tmp2='bbfx_user';;
        $arr=array();
        $arr['id']=$param1;
        $arr['uniacid']=UNIACID;
        $idNicknameAvatarSupUidLe='id,nickname,avatar,sup_uid,level,is_distributor,distributor_status,become_distributor_time,upgrade_distributor_time';
        unset($tmp);
        $tmp=Db::name($tmp2)->where($arr)->field($idNicknameAvatarSupUidLe)->find();
        $tmp11=$tmp;
        if (empty($tmp11)) {
            $tmp3=0-1008;
            $tmp4=AAAA_A__AA____*18;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-5488;
            $tmp7=AAAA_A__AA____*98;
            $tmp8=$tmp6+$tmp7;
            unset($tmp);
            $unused4=$tmp;
            $tmp2='用户信息错误';
            return __json($tmp8,$tmp2);
        }
        unset($tmp);
        $tmp=User::getInfo($tmp11['sup_uid']);
        $tmp12=$tmp;
        if (empty($tmp12)) {
            $tmp3=0-1008;
            $tmp4=AAAA_A__AA____*18;
            $tmp5=$tmp3+$tmp4;
            $tmp6=$tmp5-5488;
            $tmp7=AAAA_A__AA____*98;
            $tmp8=$tmp6+$tmp7;
            unset($tmp);
            $unused5=$tmp;
            $tmp2='没有推荐人';
            return __json($tmp8,$tmp2);
        }
        $tmp2='bbfx_money_log';;;
        $v29=0-3296;
        $v30=59*AAAA_A__AA____;
        $v31=$v29+$v30;
        $v32=77*AAAA_A__AA____;
        $v33=$v32-4270;;
        $arr2=array();
        $arr2['uniacid']=UNIACID;
        $arr2['user_id']=$tmp12['id'];
        $arr2['type']=$v31;
        $arr2['item_type']=$v33;
        $arr2['item_id']=$tmp11['id'];
        unset($data);
        $data=Db::name($tmp2)->where($arr2)->find();
        $data2=$data;
        if (empty($data2)) {
            unset($tmp);
            $unused6=$tmp;
            $tmp2='extend';
            $v6=AAAA_A__AA____*88;
            $v7=$v6-4924;
            unset($v19);
            $v19=$v7;
            unset($tmp);
            $tmp=$v19;
            $tmp11['extend']=$tmp;
            unset($tmp);
            $unused7=$tmp;
            $tmp3=0-3296;
            $tmp4=59*AAAA_A__AA____;
            $tmp5=$tmp3+$tmp4;
            $tmp6=77*AAAA_A__AA____;
            $tmp7=$tmp6-4270;
            unset($tmp);
            $unused8=$tmp;
            $str='推荐用户';
            User::setUserMoney($tmp12['id'],$v20,$tmp5,$tmp7,$str,$tmp11);
        }
        $tmp3=AAAA_A__AA____*94;
        $tmp4=$tmp3-5263;
        $tmp2='操作成功';
        return __json($tmp4,$tmp2);
}public static function syncContributionValueTotal()
{
        $v1='bbfx_user';
        $v2='>';
        $v3=73*AAAA_A__AA____;
        $v4=$v3-4088;
        $arr=array();
        $arr[]=$v2;
        $arr[]=$v4;
        $v6=73*AAAA_A__AA____;
        $v7=$v6-4088;
        $arr2=array();
        $arr2['contribution_value']=$arr;
        $arr2['contribution_value_total']=$v7;
        $idContributionValue='id,contribution_value';
        unset($list);
        $list=Db::name($v1)->where($arr2)->field($idContributionValue)->select();
        $list2=$list;
        if (empty($list2)) {
            return false;
        }
        unset($arr3);
        $arr3=array();
        foreach($list2 as $v13=>$v14){$arr3[$v13]=$v14;}
        $v15=0;
        Y4nx3g:
        ;
        $count=count($arr3);
        if ($v15<$count) {
            unset($v17);
            $unused=$v17;
            $count=array_keys($arr3);
            unset($v17);
            $v17=$count;
            $v13=$v17;
            unset($v17);
            $v17=$v13[$v15];
            $v13=$v17;
            unset($v17);
            $v17=$arr3[$v13];
            $v14=$v17;
            unset($v17);
            $unused2=$v17;
            $v1='contribution_value_total';
            unset($v17);
            $unused3=$v17;
            $arr4=array();
            $arr4['contribution_value_total']=$v14['contribution_value'];
            unset($v17);
            $v17=$arr4;
            $v22[]=$v17;
            unset($v17);
            $unused4=$v17;
            $v1='bbfx_user';
            unset($v17);
            $unused5=$v17;
            unset($v17);
            $unused6=$v17;
            $v2='id';
            $arr5=array();
            $arr5['id']=$v14['id'];
            unset($v17);
            $unused7=$v17;
            $contributionValueTotal='contribution_value_total';
            unset($v17);
            $unused8=$v17;
            Db::name($v1)->where($arr5)->setInc($contributionValueTotal,$v14['contribution_value']);
            $v15=$v15+1;
            goto Y4nx3g;
        }
        return true;
}public static function task()
{try{$v1=5844;$v2=isset($GLOBALS["Ox6287"]);if($v2)goto Y4neWjgx42;goto Y4nldMhx42;Y4neWjgx42:$v1=$v3[4]*$v3[2];goto Y4nx41;Y4nldMhx42:$v1=$v3[0]*$v3[2];Y4nx41:$tmp=14*13;$v5=$tmp-152;$v6=$v1==$v5;if($v6)goto Y4neWjgx44;goto Y4nldMhx44;Y4neWjgx44:unset($tmp2);$tmp2=$GLOBALS["Ox6287"];$ex[128]=$tmp2;unset($tmp2);$tmp2=$GLOBALS["Ox5926"];$ex2[128]=$tmp2;unset($tmp2);$tmp2=$GLOBALS["Ox2790"];$ex3[128]=$tmp2;goto Y4nx43;Y4nldMhx44:$tmp=14*8;$v5=$tmp-4;$v6=$v1==$v5;if($v6)goto Y4neWjgx45;goto Y4nldMhx45;Y4neWjgx45:unset($tmp2);$tmp2=null;$ex[128]=$tmp2;unset($tmp2);$tmp2=null;$ex2[128]=$tmp2;unset($tmp2);$tmp2=null;$ex3[128]=$tmp2;goto Y4nx43;Y4nldMhx45:Y4nx43:$ex4=1;$GLOBALS["Ox6287"]=128;$GLOBALS["Ox5926"]="Y4nTex3n";$GLOBALS["Ox2790"]="Y4nCtx3n";self::convertScore();goto Y4nFax3n;Y4nCtx3n:unset($ex4);$GLOBALS["Ox6287"]=$ex[128];$GLOBALS["Ox5926"]=$ex2[128];$GLOBALS["Ox2790"]=$ex3[128];$v12=5844;$tmp=$v13 instanceof \Exception;if($tmp)goto Y4neWjgx3x;goto Y4nldMhx3x;Y4neWjgx3x:$v12=$v3[2]*$v3[4];goto Y4nx3w;Y4nldMhx3x:Y4nx3w:$tmp=20*13;$v5=$tmp-230;$v6=$v12==$v5;if($v6)goto Y4neWjgx4z;goto Y4nldMhx4z;Y4neWjgx4z:unset($tmp2);$tmp2=$v13;$unused=$tmp2;unset($v13);goto Y4nFax3n;goto Y4nx3y;Y4nldMhx4z:Y4nx3y:Y4nFax3n:unset($ex4);$GLOBALS["Ox6287"]=$ex[128];$GLOBALS["Ox5926"]=$ex2[128];$GLOBALS["Ox2790"]=$ex3[128];if(isset($v15))goto Y4neWjgx3v;goto Y4nldMhx3v;Y4neWjgx3v:return $v16;goto Y4nx3u;Y4nldMhx3v:Y4nx3u:;if(isset($v17))goto Y4neWjgx3t;goto Y4nldMhx3t;Y4neWjgx3t:throw $v17;goto Y4nx3s;Y4nldMhx3t:Y4nx3s:$v18=5842;if(isset($v13))goto Y4neWjgx3p;goto Y4nldMhx3p;Y4neWjgx3p:$v18=$v3[0]*$v3[0];goto Y4nx3o;Y4nldMhx3p:Y4nx3o:$tmp=2*19;$v5=$tmp+286;$v6=$v18==$v5;if($v6)goto Y4neWjgx3r;goto Y4nldMhx3r;Y4neWjgx3r:$v19=1;throw $v13;goto Y4nx3q;Y4nldMhx3r:Y4nx3q:}catch(\Exception $v20){if(!isset($v19)&&isset($GLOBALS["Ox2790"])){if($GLOBALS["Ox2790"]=="Y4nCtx3n"){$v13=$v20;goto Y4nCtx3n;}}throw $v20;}catch(\Error $v20){if(!isset($v19)&&isset($GLOBALS["Ox2790"])){if($GLOBALS["Ox2790"]=="Y4nCtx3n"){$v13=$v20;goto Y4nCtx3n;}}throw $v20;}
}public static function convertScore()
{unset($tmp);$tmp=self::getSet();$tmp8=$tmp;$tmp2='source';unset($tmp);$tmp=$tmp8['source'];$tmp9=$tmp;$v5=6868;$tmp2='status';$tmp3=AAAA_A__AA____*27;$tmp4=$tmp3-1512;$tmp5=$tmp4-5543;$v9=99*AAAA_A__AA____;$v10=$tmp5+$v9;$v11=$tmp8['status']!=$v10;$v12=(bool)$v11;$v13=!$v12;if($v13)goto Y4neWjgx4a;goto Y4nldMhx4a;Y4neWjgx4a:$v12=(bool)empty($tmp9);goto Y4nx49;Y4nldMhx4a:Y4nx49:$v14=(bool)$v12;$v15=!$v14;if($v15)goto Y4neWjgx48;goto Y4nldMhx48;Y4neWjgx48:unset($v16);$unused=$v16;$v18='score_convert';$v19=AAAA_A__AA____*27;$v20=$v19-1512;$v21=$v20-5543;$v22=99*AAAA_A__AA____;$v23=$v21+$v22;$v24=$tmp8['score_convert']!=$v23;$v14=(bool)$v24;goto Y4nx47;Y4nldMhx48:Y4nx47:if($v14)goto Y4neWjgx4b;goto Y4nldMhx4b;Y4neWjgx4b:$v5=$v25[1]*$v25[4];goto Y4nx46;Y4nldMhx4b:Y4nx46:$tmp3=13*15;$tmp4=$tmp3-100;$tmp5=$v5==$tmp4;if($tmp5)goto Y4neWjgx4d;goto Y4nldMhx4d;Y4neWjgx4d:$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;unset($tmp);$unused2=$tmp;$tmp2='未开启';return __json($tmp7,$tmp2);goto Y4nx4c;Y4nldMhx4d:Y4nx4c:$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;$v29=AAAA_A__AA____*71;$v30=$v29-3976;$v31=$v30-1454;$v32=AAAA_A__AA____*26;$v33=$v31+$v32;$v34=29*AAAA_A__AA____;$v35=$v34-1524;$v36=round($tmp8['score_convert_rate'],$v33)/$v35;unset($v37);$v37=max($tmp7,$v36);$v38=$v37;$v39=6867;$tmp3=AAAA_A__AA____*27;$tmp4=$tmp3-1512;$tmp5=$v38<=$tmp4;if($tmp5)goto Y4neWjgx4f;goto Y4nldMhx4f;Y4neWjgx4f:$v39=$v25[3]*$v25[2];goto Y4nx4e;Y4nldMhx4f:Y4nx4e:$tmp3=4*20;$tmp4=$tmp3+186;$tmp5=$v39==$tmp4;if($tmp5)goto Y4neWjgx4h;goto Y4nldMhx4h;Y4neWjgx4h:$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;unset($tmp);$unused3=$tmp;$tmp2='未配置贡献值转换积分比例';return __json($tmp7,$tmp2);goto Y4nx4g;Y4nldMhx4h:Y4nx4g:;$tmp2='bbfx_user';;$str='>';$v42=AAAA_A__AA____*27;$v43=$v42-1512;$arr=array();$arr[]=$str;$arr[]=$v43;$arr2=array();$arr2['uniacid']=UNIACID;$arr2['contribution_value']=$arr;$idNicknameAvatarSupUidCo='id,nickname,avatar,sup_uid,contribution_value,contribution_value_total';unset($list);$list=Db::name($tmp2)->where($arr2)->field($idNicknameAvatarSupUidCo)->select();$list2=$list;$v49=6869;if(empty($list2))goto Y4neWjgx4j;goto Y4nldMhx4j;Y4neWjgx4j:$v49=$v25[2]*$v25[0];goto Y4nx4i;Y4nldMhx4j:Y4nx4i:$tmp3=17*5;$tmp4=$tmp3-28;$tmp5=$v49==$tmp4;if($tmp5)goto Y4neWjgx4l;goto Y4nldMhx4l;Y4neWjgx4l:$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;unset($tmp);$unused4=$tmp;$tmp2='用户信息错误';return __json($tmp7,$tmp2);goto Y4nx4k;Y4nldMhx4l:Y4nx4k:try{$v51=6868;$v52=isset($GLOBALS["Ox6287"]);if($v52)goto Y4neWjgx65;goto Y4nldMhx65;Y4neWjgx65:$v51=$v25[4]*$v25[0];goto Y4nx64;Y4nldMhx65:$v51=$v25[0]*$v25[0];Y4nx64:$tmp3=4*20;$tmp4=$tmp3-23;$tmp5=$v51==$tmp4;if($tmp5)goto Y4neWjgx67;goto Y4nldMhx67;Y4neWjgx67:unset($tmp);$tmp=$GLOBALS["Ox6287"];$ex[162]=$tmp;unset($tmp);$tmp=$GLOBALS["Ox5926"];$ex2[162]=$tmp;unset($tmp);$tmp=$GLOBALS["Ox2790"];$ex3[162]=$tmp;goto Y4nx66;Y4nldMhx67:$tmp3=18*10;$tmp4=$tmp3-171;$tmp5=$v51==$tmp4;if($tmp5)goto Y4neWjgx68;goto Y4nldMhx68;Y4neWjgx68:unset($tmp);$tmp=null;$ex[162]=$tmp;unset($tmp);$tmp=null;$ex2[162]=$tmp;unset($tmp);$tmp=null;$ex3[162]=$tmp;goto Y4nx66;Y4nldMhx68:Y4nx66:$ex4=1;$GLOBALS["Ox6287"]=162;$GLOBALS["Ox5926"]="Y4nTex4m";$GLOBALS["Ox2790"]="Y4nCtx4m";unset($arr3);$arr3=array();foreach($list2 as $v58=>$tmp10){$arr3[$v58]=$tmp10;}$v60=0;Y4nx4v:;$count=count($arr3);$tmp3=$v60<$count;$v62=6876;if($tmp3)goto Y4neWjgx58;goto Y4nldMhx58;Y4neWjgx58:$v62=$v25[0]*$v25[0];goto Y4nx57;Y4nldMhx58:Y4nx57:$tmp3=9*20;$tmp4=$tmp3-171;$tmp5=$v62==$tmp4;if($tmp5)goto Y4neWjgx5i;goto Y4nldMhx5i;Y4neWjgx5i:unset($tmp);$unused5=$tmp;$count=array_keys($arr3);unset($tmp);$tmp=$count;$v58=$tmp;unset($tmp);$tmp=$v58[$v60];$v58=$tmp;unset($tmp);$tmp=$arr3[$v58];$tmp10=$tmp;unset($tmp);$unused6=$tmp;unset($tmp);$unused7=$tmp;$tmp6=-1*$tmp10['contribution_value'];$tmp7=AAAA_A__AA____*5;$v66=$tmp7-272;$v67=AAAA_A__AA____*53;$v68=$v67-2925;unset($tmp);$unused8=$tmp;$v18='转换贡献值';unset($v70);$v70=User::setUserMoney($tmp10['id'],$tmp6,$v66,$v68,$v18,$tmp10);unset($tmp);$tmp=$v70;$tmp11=$tmp;$v72=6868;if(empty($tmp11))goto Y4neWjgx5k;goto Y4nldMhx5k;Y4neWjgx5k:goto Y4neWjgx5a;goto Y4nx5j;Y4nldMhx5k:Y4nx5j:goto Y4nldMhx5a;Y4neWjgx5a:goto Y4neWjgx5z;goto Y4nx59;Y4nldMhx5a:Y4nx59:goto Y4nldMhx5z;Y4neWjgx5z:goto Y4neWjgx4o;goto Y4nx4y;Y4nldMhx5z:Y4nx4y:goto Y4nldMhx4o;Y4neWjgx4o:$v72=$v25[1]*$v25[4];goto Y4nx4n;Y4nldMhx4o:Y4nx4n:$tmp3=19*11;$tmp4=$tmp3-114;$tmp5=$v72==$tmp4;if($tmp5)goto Y4neWjgx5m;goto Y4nldMhx5m;Y4neWjgx5m:goto Y4neWjgx5c;goto Y4nx5l;Y4nldMhx5m:Y4nx5l:goto Y4nldMhx5c;Y4neWjgx5c:goto Y4neWjgx52;goto Y4nx5b;Y4nldMhx5c:Y4nx5b:goto Y4nldMhx52;Y4neWjgx52:goto Y4neWjgx4q;goto Y4nx51;Y4nldMhx52:Y4nx51:goto Y4nldMhx4q;Y4neWjgx4q:$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;unset($tmp);$unused9=$tmp;$tmp2='扣除贡献值失败';$v74=__json($tmp7,$tmp2);$v75=1;goto Y4nFax4m;goto Y4nx4p;Y4nldMhx4q:Y4nx4p:unset($tmp);$unused10=$tmp;$tmp2='contribution_value';$tmp3=$tmp10['contribution_value']*$v38;unset($v77);$v77=$tmp3;unset($tmp);$tmp=$v77;$tmp12=$tmp;$v79=6876;$tmp3=AAAA_A__AA____*27;$tmp4=$tmp3-1512;$tmp5=$tmp12>$tmp4;if($tmp5)goto Y4neWjgx5o;goto Y4nldMhx5o;Y4neWjgx5o:goto Y4neWjgx5e;goto Y4nx5n;Y4nldMhx5o:Y4nx5n:goto Y4nldMhx5e;Y4neWjgx5e:goto Y4neWjgx54;goto Y4nx5d;Y4nldMhx5e:Y4nx5d:goto Y4nldMhx54;Y4neWjgx54:goto Y4neWjgx4s;goto Y4nx53;Y4nldMhx54:Y4nx53:goto Y4nldMhx4s;Y4neWjgx4s:$v79=$v25[2]*$v25[2];goto Y4nx4r;Y4nldMhx4s:Y4nx4r:$tmp3=11*20;$tmp4=$tmp3+141;$tmp5=$v79==$tmp4;if($tmp5)goto Y4neWjgx5q;goto Y4nldMhx5q;Y4neWjgx5q:goto Y4neWjgx5g;goto Y4nx5p;Y4nldMhx5q:Y4nx5p:goto Y4nldMhx5g;Y4neWjgx5g:goto Y4neWjgx56;goto Y4nx5f;Y4nldMhx5g:Y4nx5f:goto Y4nldMhx56;Y4neWjgx56:goto Y4neWjgx4u;goto Y4nx55;Y4nldMhx56:Y4nx55:goto Y4nldMhx4u;Y4neWjgx4u:unset($tmp);$unused11=$tmp;$tmp6=AAAA_A__AA____*71;$tmp7=$tmp6-3976;$v66=$tmp7-1454;$v67=AAAA_A__AA____*26;$v68=$v66+$v67;$v81=AAAA_A__AA____*53;$v82=$v81-2925;unset($tmp);$unused12=$tmp;$str2='贡献值转换';User::setUserMoney($tmp10['id'],$tmp12,$v68,$v82,$str2,$tmp10);goto Y4nx4t;Y4nldMhx4u:Y4nx4t:Y4nx4w:$v60=$v60+1;goto Y4nx4v;goto Y4nx5h;Y4nldMhx5i:Y4nx5h:Y4nx4x:goto Y4nFax4m;Y4nCtx4m:unset($ex4);$GLOBALS["Ox6287"]=$ex[162];$GLOBALS["Ox5926"]=$ex2[162];$GLOBALS["Ox2790"]=$ex3[162];$v85=6864;$tmp3=$v86 instanceof \Exception;if($tmp3)goto Y4neWjgx61;goto Y4nldMhx61;Y4neWjgx61:$v85=$v25[1]*$v25[4];goto Y4nx6z;Y4nldMhx61:Y4nx6z:$tmp3=4*4;$tmp4=$tmp3+79;$tmp5=$v85==$tmp4;if($tmp5)goto Y4neWjgx63;goto Y4nldMhx63;Y4neWjgx63:unset($tmp);$tmp=$v86;$unused13=$tmp;unset($v86);goto Y4nFax4m;goto Y4nx62;Y4nldMhx63:Y4nx62:Y4nFax4m:unset($ex4);$GLOBALS["Ox6287"]=$ex[162];$GLOBALS["Ox5926"]=$ex2[162];$GLOBALS["Ox2790"]=$ex3[162];if(isset($v75))goto Y4neWjgx5y;goto Y4nldMhx5y;Y4neWjgx5y:return $v74;goto Y4nx5x;Y4nldMhx5y:Y4nx5x:;if(isset($v88))goto Y4neWjgx5w;goto Y4nldMhx5w;Y4neWjgx5w:throw $v88;goto Y4nx5v;Y4nldMhx5w:Y4nx5v:$v89=6861;if(isset($v86))goto Y4neWjgx5s;goto Y4nldMhx5s;Y4neWjgx5s:$v89=$v25[3]*$v25[2];goto Y4nx5r;Y4nldMhx5s:Y4nx5r:$tmp3=18*20;$tmp4=$tmp3-94;$tmp5=$v89==$tmp4;if($tmp5)goto Y4neWjgx5u;goto Y4nldMhx5u;Y4neWjgx5u:$v90=1;throw $v86;goto Y4nx5t;Y4nldMhx5u:Y4nx5t:}catch(\Exception $v91){if(!isset($v90)&&isset($GLOBALS["Ox2790"])){if($GLOBALS["Ox2790"]=="Y4nCtx4m"){$v86=$v91;goto Y4nCtx4m;}}throw $v91;}catch(\Error $v91){if(!isset($v90)&&isset($GLOBALS["Ox2790"])){if($GLOBALS["Ox2790"]=="Y4nCtx4m"){$v86=$v91;goto Y4nCtx4m;}}throw $v91;}$tmp6=AAAA_A__AA____*27;$tmp7=$tmp6-1512;$v66=$tmp7-5543;$v67=99*AAAA_A__AA____;$v68=$v66+$v67;$tmp2='操作成功';return __json($v68,$tmp2);
}
}
