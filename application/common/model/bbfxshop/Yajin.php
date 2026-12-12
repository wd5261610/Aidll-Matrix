<?php
// decompiled from Yajin.php.decrypted.php
namespace app\common\model\bbfxshop;
if (!defined('AAA_AAA_A__')) {
    define('AAA_AAA_A__', 54);
}
if (!defined(__NAMESPACE__ . '\\AAA_AAA_A__')) {
    define(__NAMESPACE__ . '\\AAA_AAA_A__', 54);
}
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;
use app\common\model\bbfxshop\FenxiaoLevel;

class Yajin extends Model{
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
        $yajin='yajin';
        if (!in_array($yajin,(array)$config2['pay_plugin'])) {
            $result=array();
            return $result;
        }
        return $config2['yajin'];
}public static function getYajinLevels($param1)
{
        $tmp='AAAA___A_AA';
        $fn='round';
        unset($tmp2);
        $tmp2=$fn;
        $tmp='AAAA___AA__';
        $fn='in_array';
        unset($tmp2);
        $tmp2=$fn;
        global $_W;
        unset($tmp2);
        $tmp2=self::getSet();
        $unused=$tmp2;
        $v6=0-2214;
        $v7=AAA_AAA_A__*41;
        $v8=$v6+$v7;
        $v9=$v8-1997;
        $v10=AAA_AAA_A__*37;
        $v11=$v9+$v10;
        unset($v12);
        $v12=FenxiaoLevel::getLevels($v11);
        $v13=$v12;
        $arr=array();
        unset($tmp2);
        $tmp2=$arr;
        $v15=$tmp2;
        $v16=0-2214;
        $v17=AAA_AAA_A__*41;
        $v18=$v16+$v17;
        $v19=$v18-1997;
        $v20=AAA_AAA_A__*37;
        $v21=$v19+$v20;
        $v22=-1*$v21;
        unset($v23);
        $v23=$v22;
        $v24=$v23;
        $tmp='is_distributor';
        $v16=0-2214;
        $v17=AAA_AAA_A__*41;
        $v18=$v16+$v17;
        $v19=$v18-1997;
        $v20=AAA_AAA_A__*37;
        $v21=$v19+$v20;
        $v22=$param1['is_distributor']==$v21;
        $v25=(bool)$v22;
        if ($v25) {
            unset($v26);
            $unused2=$v26;
            $v28=0-2214;
            $v29=AAA_AAA_A__*41;
            $v30=$v28+$v29;
            $v31=$v30-1997;
            $v32=AAA_AAA_A__*37;
            $v33=$v31+$v32;
            $v34=$param1['distributor_status']==$v33;
            $v25=(bool)$v34;
        }
        if ($v25) {
            unset($tmp2);
            $unused3=$tmp2;
            unset($tmp2);
            $unused4=$tmp2;
            unset($tmp2);
            $tmp2=intval($v13[$param1['level']]['sort']);
            $v24=$tmp2;
        }
        unset($arr2);
        $arr2=array();
        foreach($v13 as $v38=>$v39){$arr2[$v38]=$v39;}
        $v40=0;
        X5gxn:
        ;
        $count=count($arr2);
        $v16=$v40<$count;
        if ($v16) {
            unset($tmp2);
            $unused5=$tmp2;
            $count=array_keys($arr2);
            unset($tmp2);
            $tmp2=$count;
            $v38=$tmp2;
            unset($tmp2);
            $tmp2=$v38[$v40];
            $v38=$tmp2;
            unset($tmp2);
            $tmp2=$arr2[$v38];
            $v39=$tmp2;
            unset($tmp2);
            $unused6=$tmp2;
            $tmp='AAAA___A_AA';
            unset($tmp2);
            $unused7=$tmp2;
            unset($tmp2);
            $unused8=$tmp2;
            $v6=0-2214;
            $v7=AAA_AAA_A__*41;
            $v8=$v6+$v7;
            $v9=$v8-376;
            $v10=7*AAA_AAA_A__;
            $v11=$v9+$v10;
            unset($v12);
            $v12=round($v39['conditions']['yajin_money'],$v11);
            unset($tmp2);
            $tmp2=$v12;
            $v46=$tmp2;
            unset($tmp2);
            $unused9=$tmp2;
            $tmp='AAAA___AA__';
            $v6=0-2214;
            $v7=AAA_AAA_A__*41;
            $v8=$v6+$v7;
            $v9=$v8-4517;
            $v10=84*AAA_AAA_A__;
            $v11=$v9+$v10;
            unset($tmp2);
            $unused10=$tmp2;
            unset($tmp2);
            $unused11=$tmp2;
            $v31=(bool)in_array($v11,$_W['fenxiao']['up_type']);
            if ($v31) {
                $v22=0-2214;
                $v28=AAA_AAA_A__*41;
                $v29=$v22+$v28;
                $v30=$v46>$v29;
                $v31=(bool)$v30;
            }
            $v33=(bool)$v31;
            if ($v33) {
                unset($v50);
                unset($tmp2);
                $tmp2=$v50;
                $unused12=$tmp2;
                $v32=$v39['sort']>$v24;
                $v33=(bool)$v32;
            }
            if ($v33) {
                unset($tmp2);
                $unused13=$tmp2;
                $tmp='id';
                unset($tmp2);
                $unused14=$tmp2;
                unset($tmp2);
                $unused15=$tmp2;
                unset($tmp2);
                $unused16=$tmp2;
                unset($tmp2);
                $unused17=$tmp2;
                unset($tmp2);
                $unused18=$tmp2;
                unset($tmp2);
                $unused19=$tmp2;
                $arr3=array();
                $arr3['id']=$v39['id'];
                $arr3['title']=$v39['title'];
                $arr3['sort']=$v39['sort'];
                $arr3['yajin_money']=$v46;
                unset($tmp2);
                $tmp2=$arr3;
                $v15[]=$tmp2;
            }
            $v40=$v40+1;
            goto X5gxn;
        }
        $tmp='sort';
        unset($tmp2);
        $tmp2=array_column($v15,$tmp);
        $v60=$tmp2;
        array_multisort($v60,SORT_ASC,$v15);
        return $v15;
}public static function payResult($param1,$param2)
{
        $tmp='bbfx_yajin_record';;
        $arr=array();
        $arr['uniacid']=UNIACID;
        $arr['order_no']=$param1;
        unset($data);
        $data=Db::name($tmp)->where($arr)->find();
        $data2=$data;
        if (empty($data2)) {
            $tmp2=10*AAA_AAA_A__;
            $tmp3=$tmp2-540;
            unset($data);
            $unused=$data;
            $tmp='押金记录不存在';
            return __json($tmp3,$tmp);
        }
        $tmp='status';
        $v10=10*AAA_AAA_A__;
        $v11=$v10-540;
        if ($data2['status']!=$v11) {
            $tmp2=10*AAA_AAA_A__;
            $tmp3=$tmp2-540;
            unset($data);
            $unused2=$data;
            $tmp='押金已支付';
            return __json($tmp3,$tmp);
        }
        $tmp='bbfx_yajin_record';;
        $v13=10*AAA_AAA_A__;
        $v14=$v13-540;
        $arr2=array();
        $arr2['id']=$data2['id'];
        $arr2['status']=$v14;
        $v16=0-755;
        $v17=14*AAA_AAA_A__;
        $v18=$v16+$v17;
        $now=time();
        $arr3=array();
        $arr3['status']=$v18;
        $arr3['paytime']=$now;
        $arr3['paytype']=$param2;
        unset($v21);
        $v21=Db::name($tmp)->where($arr2)->update($arr3);
        $v22=$v21;
        if (empty($v22)) {
            $tmp2=10*AAA_AAA_A__;
            $tmp3=$tmp2-540;
            unset($data);
            $unused3=$data;
            $tmp='押金已支付';
            return __json($tmp3,$tmp);
        }
        \app\common\model\bbfxshop\FenxiaoUpgrade::upgrade($data2['user_id']);
        $tmp2=AAA_AAA_A__*81;
        $tmp3=$tmp2-4367;
        \app\common\model\bbfxshop\Shipping::upload($data2['id'],$tmp3);
        $tmp2=0-755;
        $tmp3=14*AAA_AAA_A__;
        $v24=$tmp2+$tmp3;
        $tmp='操作成功';
        return __json($v24,$tmp);
}public static function refund($param1,$param2)
{$tmp='AAAAA___AA_';$fn='max';unset($tmp2);$tmp2=$fn;$tmp='AAAAA___AAA';$fn='round';unset($tmp2);$tmp2=$fn;$tmp='bbfx_yajin_record';;$arr=array();$arr['uniacid']=UNIACID;$arr['id']=$param1;unset($tmp2);$tmp2=Db::name($tmp)->where($arr)->find();$v7=$tmp2;$v8=4923;if(empty($v7))goto X5geWjgx1w;goto X5gldMhx1w;X5geWjgx1w:$v8=$v9[4]*$v9[0];goto X5gx1v;X5gldMhx1w:X5gx1v:$tmp3=7*17;$tmp4=$tmp3-20;$tmp5=$v8==$tmp4;if($tmp5)goto X5geWjgx1y;goto X5gldMhx1y;X5geWjgx1y:$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;unset($tmp2);$unused=$tmp2;$tmp='押金记录不存在';return __json($tmp7,$tmp);goto X5gx1x;X5gldMhx1y:X5gx1x:$v16=4920;$tmp='status';$tmp3=AAA_AAA_A__*88;$tmp4=$tmp3-4752;$tmp5=$v7['status']==$tmp4;if($tmp5)goto X5geWjgx21;goto X5gldMhx21;X5geWjgx21:$v16=$v9[4]*$v9[2];goto X5gx2z;X5gldMhx21:X5gx2z:$tmp3=19*1;$tmp4=$tmp3+3;$tmp5=$v16==$tmp4;if($tmp5)goto X5geWjgx23;goto X5gldMhx23;X5geWjgx23:$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;unset($tmp2);$unused2=$tmp2;$tmp='押金未支付';return __json($tmp7,$tmp);goto X5gx22;X5gldMhx23:X5gx22:$v18=4916;$tmp='status';$tmp3=63*AAA_AAA_A__;$tmp4=$tmp3-3400;$tmp5=$v7['status']==$tmp4;if($tmp5)goto X5geWjgx25;goto X5gldMhx25;X5geWjgx25:$v18=$v9[0]*$v9[3];goto X5gx24;X5gldMhx25:X5gx24:$tmp3=19*18;$tmp4=$tmp3-279;$tmp5=$v18==$tmp4;if($tmp5)goto X5geWjgx27;goto X5gldMhx27;X5geWjgx27:$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;unset($tmp2);$unused3=$tmp2;$tmp='押金已退还';return __json($tmp7,$tmp);goto X5gx26;X5gldMhx27:X5gx26:;$tmp='AAAAA___AA_';$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;$v20=63*AAA_AAA_A__;$v21=$v20-3400;unset($v22);$v22=max($tmp7,round($param2,$v21));$param2=$v22;$v23=4928;$tmp='money';$tmp3=$v7['money']<$param2;if($tmp3)goto X5geWjgx29;goto X5gldMhx29;X5geWjgx29:$v23=$v9[3]*$v9[1];goto X5gx28;X5gldMhx29:X5gx28:$tmp3=5*5;$tmp4=$tmp3+94;$tmp5=$v23==$tmp4;if($tmp5)goto X5geWjgx2b;goto X5gldMhx2b;X5geWjgx2b:$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;unset($tmp2);$unused4=$tmp2;$tmp='退还押金不得超出支付押金';return __json($tmp7,$tmp);goto X5gx2a;X5gldMhx2b:X5gx2a:try{$v25=4925;$v26=isset($GLOBALS["Ox6592"]);if($v26)goto X5geWjgx2u;goto X5gldMhx2u;X5geWjgx2u:$v25=$v9[4]*$v9[4];goto X5gx2t;X5gldMhx2u:$v25=$v9[4]*$v9[4];$v25=1721+$v25;X5gx2t:$tmp3=7*5;$tmp4=$tmp3+1807;$tmp5=$v25==$tmp4;if($tmp5)goto X5geWjgx2w;goto X5gldMhx2w;X5geWjgx2w:unset($tmp2);$tmp2=null;$ex[82]=$tmp2;unset($tmp2);$tmp2=null;$ex2[82]=$tmp2;unset($tmp2);$tmp2=null;$ex3[82]=$tmp2;goto X5gx2v;X5gldMhx2w:$tmp3=4*12;$tmp4=$tmp3+73;$tmp5=$v25==$tmp4;if($tmp5)goto X5geWjgx2x;goto X5gldMhx2x;X5geWjgx2x:unset($tmp2);$tmp2=$GLOBALS["Ox6592"];$ex[82]=$tmp2;unset($tmp2);$tmp2=$GLOBALS["Ox3841"];$ex2[82]=$tmp2;unset($tmp2);$tmp2=$GLOBALS["Ox9705"];$ex3[82]=$tmp2;goto X5gx2v;X5gldMhx2x:X5gx2v:$ex4=1;$GLOBALS["Ox6592"]=82;$GLOBALS["Ox3841"]="X5gTex2c";$GLOBALS["Ox9705"]="X5gCtx2c";Db::startTrans();$tmp='bbfx_yajin_record';;$v31=0-2591;$v32=AAA_AAA_A__*48;$v20=$v31+$v32;$arr2=array();$arr2['id']=$v7['id'];$arr2['status']=$v20;$v21=63*AAA_AAA_A__;$v34=$v21-3400;$arr3=array();$arr3['status']=$v34;unset($v36);$v36=Db::name($tmp)->where($arr2)->update($arr3);$v37=$v36;$v38=4929;if(empty($v37))goto X5geWjgx2e;goto X5gldMhx2e;X5geWjgx2e:$v38=$v9[1]*$v9[4];goto X5gx2d;X5gldMhx2e:X5gx2d:$tmp3=15*16;$tmp4=$tmp3-53;$tmp5=$v38==$tmp4;if($tmp5)goto X5geWjgx2g;goto X5gldMhx2g;X5geWjgx2g:unset($tmp2);$unused5=$tmp2;$tmp='已退还押金';$tmp3=new \Exception($tmp);$v40=$tmp3;goto X5gCtx2c;goto X5gx2f;X5gldMhx2g:X5gx2f:;$tmp='bbfx_yajin_record';;$arr=array();$arr['id']=$v7['id'];$arr4=array();$arr4['th_money']=$param2;Db::name($tmp)->where($arr)->update($arr4);$tmp6=0-2591;$tmp7=AAA_AAA_A__*48;$v42=$tmp6+$tmp7;$tmp='操作成功';unset($v43);$v43=__json($v42,$tmp);$v44=$v43;Db::commit();goto X5gFax2c;X5gCtx2c:unset($ex4);$GLOBALS["Ox6592"]=$ex[82];$GLOBALS["Ox3841"]=$ex2[82];$GLOBALS["Ox9705"]=$ex3[82];$v45=4925;$tmp3=$v40 instanceof \Exception;if($tmp3)goto X5geWjgx2q;goto X5gldMhx2q;X5geWjgx2q:$v45=$v9[3]*$v9[4];goto X5gx2p;X5gldMhx2q:X5gx2p:$tmp3=9*6;$tmp4=$tmp3+23;$tmp5=$v45==$tmp4;if($tmp5)goto X5geWjgx2s;goto X5gldMhx2s;X5geWjgx2s:unset($tmp2);$tmp2=$v40;$v46=$tmp2;unset($v40);Db::rollback();$tmp6=AAA_AAA_A__*88;$tmp7=$tmp6-4752;$arr5=array();$arr6=array();$arr6[]=$v46;$arr6[]="getMessage";$v49=call_user_func_array($arr6,$arr5);unset($arr5);unset($arr6);unset($v50);$v50=__json($tmp7,$v49);unset($tmp2);$tmp2=$v50;$v44=$tmp2;goto X5gFax2c;goto X5gx2r;X5gldMhx2s:X5gx2r:X5gFax2c:unset($ex4);$GLOBALS["Ox6592"]=$ex[82];$GLOBALS["Ox3841"]=$ex2[82];$GLOBALS["Ox9705"]=$ex3[82];if(isset($v51))goto X5geWjgx2o;goto X5gldMhx2o;X5geWjgx2o:return $v52;goto X5gx2n;X5gldMhx2o:X5gx2n:;if(isset($v53))goto X5geWjgx2m;goto X5gldMhx2m;X5geWjgx2m:throw $v53;goto X5gx2l;X5gldMhx2m:X5gx2l:$v54=4920;if(isset($v40))goto X5geWjgx2i;goto X5gldMhx2i;X5geWjgx2i:$v54=$v9[3]*$v9[0];goto X5gx2h;X5gldMhx2i:X5gx2h:$tmp3=12*17;$tmp4=$tmp3-141;$tmp5=$v54==$tmp4;if($tmp5)goto X5geWjgx2k;goto X5gldMhx2k;X5geWjgx2k:$v55=1;throw $v40;goto X5gx2j;X5gldMhx2k:X5gx2j:}catch(\Exception $v56){if(!isset($v55)&&isset($GLOBALS["Ox9705"])){if($GLOBALS["Ox9705"]=="X5gCtx2c"){$v40=$v56;goto X5gCtx2c;}}throw $v56;}catch(\Error $v56){if(!isset($v55)&&isset($GLOBALS["Ox9705"])){if($GLOBALS["Ox9705"]=="X5gCtx2c"){$v40=$v56;goto X5gCtx2c;}}throw $v56;}return $v44;
}
}
