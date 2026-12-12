<?php
// decompiled from SuperMaihuo.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;
class SuperMaihuo extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($OcxtII5);
        $OcxtII5=$_W['base'];
        $A_A__A_A__=$OcxtII5;
        if (empty($A_A__A_A__)) {
            unset($OcxtII5);
            $OcxtII5=\app\common\model\bbfxshop\Common::getConfig(true);
            $A_A__A_A__=$OcxtII5;
        }
        if (!in_array('super_maihuo',(array)$A_A__A_A__['pay_plugin'])) {
            $OcxzAI5=array();
            return $OcxzAI5;
        }
        return ($A_A__A_A__['super_maihuo'] ?? null);
}public static function task()
{
        $__xend_args=array()+func_get_args();
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_A__A_A_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_A__A_A_A['abonus_num']);
        $A_A__A_AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=round($A_A__A_A_A['abonus_money'],2);
        $A_A__A_AAA=$OcxtII5;
        $OcxI5=$A_A__A_A_A['status']!=1;
        if ($OcxI5) {
            return __json(0,'未开启模式');
        }
        $OcxI5=$A_A__A_AA_<=0;
        if ($OcxI5) {
            return __json(0,'未设置分红次数');
        }
        $OcxI5=$A_A__A_AAA<=0;
        if ($OcxI5) {
            return __json(0,'未设置分红金额');
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->field("id,order_id")->group("order_id")->select();
        $A_A__AA___=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5[]='>';
        $OcxzAvPI5[]=0;
        $OcxzAvPvPI6=array();
        $OcxzAvPvPI6[]=-1;
        $OcxzAvPvPI6[]=2;
        $OcxzAvPI7=array();
        $OcxzAvPI7[]='in';
        $OcxzAvPI7[]=$OcxzAvPvPI6;
        $OcxzAI8=array();
        $OcxzAI8['uniacid']=UNIACID;
        $OcxzAI8['is_super_maihuo']=1;
        $OcxzAI8['status']=$OcxzAvPI5;
        $OcxzAI8['is_pay']=1;
        $OcxzAI8['refund_status']=$OcxzAvPI7;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI8;
        $A_A__AA__A=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A__AA_A_=$OcxtII5;
        $OcxI5=!empty($A_A__AA___);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_column($A_A__AA___,"order_id");
            $A_A__AA_A_=$OcxtII5;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=UNIACID;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->field("id,order_id")->group("order_id")->select();
        $A_A__AA_AA=$OcxtII5;
        $OcxI5=!empty($A_A__AA_AA);
        if ($OcxI5) {
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_A__AA_AA as $A_A__AAA__=>$A_A__AAA_A){$OcxEc1[$A_A__AAA__]=$A_A__AAA_A;};
            $Ocx1i=0;
            L4170:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if(!($OcxI5))goto L4896;
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A__AAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A__AAA__[$Ocx1i];
            $A_A__AAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A__AAA__];
            $A_A__AAA_A=$OcxtII5;
            $OcxI5=!in_array($A_A__AAA_A['order_id'],$A_A__AA_A_);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_A__AAA_A['order_id'];
                $A_A__AA_A_[]=$OcxtII5;
            }
            $Ocx1i=$Ocx1i+1;
            goto L4170;
        }
        L4896:
        $OcxI5=!empty($A_A__AA_A_);
        if ($OcxI5) {
            $OcxzAI5=array();
            $OcxzAI5[]='not in';
            $OcxzAI5[]=$A_A__AA_A_;
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_A__AA__A['id']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->where($A_A__AA__A)->order("id asc")->select();
        $A_A__AAAA_=$OcxtII5;
        if (empty($A_A__AAAA_)) {
            return __json(0,'没有超级卖货模式订单');
        }
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_A__AAAA_ as $A_A__AAAAA=>$A_A_A_____){$OcxEc1[$A_A__AAAAA]=$A_A_A_____;};
        $Ocx1i=0;
        L5927:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A__AAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A__AAAAA[$Ocx1i];
            $A_A__AAAAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A__AAAAA];
            $A_A_A_____=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=self::settlement($A_A_A_____);
            $A_A_A____A=$OcxtII5;
            $Ocx1i=$Ocx1i+1;
            goto L5927;
        }
        return __json(1,'操作成功');
}public static function settlement($A_A_AA_AA_)
{
        $__xend_args=array($A_A_AA_AA_)+func_get_args();
        $A_A_AA_AA_=$__xend_args[0];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_A_A___A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_A_A___A_['abonus_num']);
        $A_A_A___AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=round($A_A_A___A_['abonus_money'],2);
        $A_A_A__A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=7;
        $A_A_A__A_A=$OcxtII5;
        $OcxI5=$A_A_A___A_['status']!=1;
        if ($OcxI5) {
            return __json(0,'未开启模式');
        }
        $OcxI5=$A_A_A___AA<=0;
        if ($OcxI5) {
            return __json(0,'未设置分红次数');
        }
        $OcxI5=$A_A_A__A__<=0;
        if ($OcxI5) {
            return __json(0,'未设置分红金额');
        }
        $OcxU=is_array($A_A_AA_AA_);
        if ($OcxU) {
            unset($OcxtII5);
            $OcxtII5=$A_A_AA_AA_;
            $A_A_A__AA_=$OcxtII5;
            $OcxI5=(bool)empty($A_A_A__AA_['id']);
            if (!$OcxI5) {
                $OcxI5=(bool)empty($A_A_A__AA_['user_id']);
            }
            $OcxI6=(bool)$OcxI5;
            if (!$OcxI6) {
                $OcxI6=(bool)empty($A_A_A__AA_['uniacid']);
            }
            if(!($OcxI6))goto L9379;
            return __json(0,'订单不存在');
        } else {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=UNIACID;
            $OcxzAvPI5["id"]=$A_A_AA_AA_;
            $OcxzAvPI5["status"]=1;
            $OcxzAvPI5['is_pay']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI5)->find();
            $A_A_A__AA_=$OcxtII5;
        }
        L9379:
        $OcxU=empty($A_A_A__AA_);
        if ($OcxU) {
            return __json(0,'订单不存在');
        }
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A_A_A__AAA=$OcxtII5;
        $OcxI5=$A_A_A___A_['daozhang_type']==0;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=intval($A_A_A__AA_['status'])<1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            return __json(0,'订单未支付');
        }
        $OcxI5=$A_A_A___A_['daozhang_type']==1;
        $OcxI7=(bool)$OcxI5;
        if ($OcxI7) {
            $OcxI6=$A_A_A__AA_['status']!=3;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            return __json(0,'订单未完成');
        }
        $OcxI5=$A_A_A__AA_['refund_status']==0;
        $OcxI7=(bool)$OcxI5;
        if (!$OcxI7) {
            $OcxI6=$A_A_A__AA_['refund_status']==1;
            $OcxI7=(bool)$OcxI6;
        }
        if ($OcxI7) {
            return __json(0,'订单已申请售后');
        }
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_A_A__AA_['user_id']);
        $A_A_A_A___=$OcxtII5;
        $OcxU=empty($A_A_A_A___);
        if ($OcxU) {
            return __json(0,'用户信息错误');
        }
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_A_A_A___['sup_uid']);
        $A_A_A_A__A=$OcxtII5;
        $OcxzAvPI5=array();
        $OcxzAvPI5["uniacid"]=$A_A_A__AAA;
        $OcxzAvPI5["order_id"]=$A_A_A__AA_['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order_goods")->where($OcxzAvPI5)->field("id,order_id,goods_id,user_id,goods_info,total")->select();
        $A_A_A_A_A_=$OcxtII5;
        addFileLog("ttt222",json_encode($A_A_A_A_A_));
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_A_A_A_A_ as $A_A_A_A_AA=>$A_A_A_AA__){$OcxEc1[$A_A_A_A_AA]=$A_A_A_AA__;};
        $Ocx1i=0;
        L12175:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A_A_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A_A_A_AA[$Ocx1i];
            $A_A_A_A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A_A_A_AA];
            $A_A_A_AA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A_A_AA__['goods_info']);
            $A_A_A_AA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=iunserializer($A_A_A_AA_A['plugin'])['super_maihuo'];
            $A_A_A_AAA_=$OcxtII5;
            addFileLog("ttt222",json_encode($A_A_A_AA__));
            $OcxI5=!empty($A_A_A_AAA_);
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A_A_AAA_['status']==1;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=max(1,$A_A_A_AAA_['super_maihuo_portion']);
                $A_A_A_AAAA=$OcxtII5;
                $OcxI5=$A_A_A_AAAA*max(1,$A_A_A_AA__['total']);
                unset($OcxtII6);
                $OcxtII6=$OcxI5;
                unset($OcxtII5);
                $OcxtII5=$OcxtII6;
                $A_A_A_AAAA=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5["uniacid"]=$A_A_A__AAA;
                $OcxzAvPI5['user_id']=$A_A_A_A___['id'];
                $OcxzAvPI5['order_id']=$A_A_A__AA_['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->count();
                $A_A_AA____=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=intval($A_A_AA____);
                $A_A_AA____=$OcxtII5;
                addFileLog("ttt222",'1111');
                $OcxI5=$A_A_AA____>=$A_A_A_AAAA;
                if ($OcxI5) {
                    return __json(0,'记录已存在');
                }
                $OcxvPI5='2222：' . $A_A_A_AAAA;
                addFileLog("ttt222",$OcxvPI5);
                $OcxGiWq=isset($GLOBALS["Ox6070"]);
                if ($OcxGiWq) {
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox6070"];
                    $Ox4215[120]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9250"];
                    $Ox9591[120]=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$GLOBALS["Ox9658"];
                    $Ox3350[120]=$OcxtII5;
                    goto L15518;
                }
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox4215[120]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox9591[120]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=null;
                $Ox3350[120]=$OcxtII5;
                L15518:
                unset($OcxtII5);
                $OcxtII5=1;
                $Ox5140=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=120;
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="OcxTex3f";
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5="0xT_____0";
                $GLOBALS["Ox9658"]=$OcxtII5;
                Db::startTrans();
                $OcxzAI5=array();
                $OcxzAI5['id']=$A_A_A_A___['id'];
                $OcxzAI5['avatar']=$A_A_A_A___['avatar'];
                $OcxzAI5['nickname']=$A_A_A_A___['nickname'];
                $OcxzAI5['mobile']=$A_A_A_A___['mobile'];
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_A_AA___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_A_AA__A_=$OcxtII5;
                L16189:
                $OcxI5=$A_A_AA__A_<$A_A_A_AAAA;
                if ($OcxI5) {
                    $OcxvPI5='3333' . $A_A_AA__A_;
                    addFileLog("ttt222",$OcxvPI5);
                    $OcxzAI5=array();
                    $OcxzAI5["uniacid"]=$A_A_A__AAA;
                    $OcxzAI5["user_id"]=$A_A_A_A___['id'];
                    $OcxzAI5["order_id"]=$A_A_A__AA_['id'];
                    $OcxzAI5["num"]=0;
                    $OcxzAI5["money"]=$A_A_A__A__;
                    $OcxzAI5["contribution_value"]=0;
                    $OcxzAI5["status"]=0;
                    $OcxzAI5["info"]=iserializer($A_A_AA___A);
                    $OcxzAI5["createtime"]=time();
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A_A_AA__AA=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_super_maihuo_user")->insertGetId($A_A_AA__AA);
                    $A_A_AA_A__=$OcxtII5;
                    $OcxvPI5='111id:' . $A_A_A__AA_['id'];
                    $OcxvPI6=$OcxvPI5 . ',';
                    $OcxvPI7=$OcxvPI6 . $A_A_A_AAAA;
                    $OcxvPI8=$OcxvPI7 . ',';
                    $OcxvPI9=$OcxvPI8 . $A_A_AA__A_;
                    $OcxvPIA=$OcxvPI9 . ',';
                    $OcxvPIB=$OcxvPIA . $A_A_A_AA__['total'];
                    $OcxvPIC=$OcxvPIB . ',';
                    $OcxvPID=$OcxvPIC . $A_A_A_AAA_['super_maihuo_portion'];
                    addFileLog("ttt222",$OcxvPID);
                    self::calculate($A_A_A__AA_,$A_A_AA_A__,$A_A_A_A___,$A_A_A_A__A,$A_A_A_AA__);
                    $OcxvPI5='222id:' . $A_A_A__AA_['id'];
                    $OcxvPI6=$OcxvPI5 . ',';
                    $OcxvPI7=$OcxvPI6 . $A_A_A_AAAA;
                    $OcxvPI8=$OcxvPI7 . ',';
                    $OcxvPI9=$OcxvPI8 . $A_A_AA__A_;
                    addFileLog("ttt222",$OcxvPI9);
                    $OcxoB4=$A_A_AA__A_;
                    $OcxoB5=$A_A_AA__A_+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB5;
                    $A_A_AA__A_=$OcxtII5;
                    goto L16189;
                }
                Db::commit();
                unset($Ox5140);
                unset($OcxtII5);
                $OcxtII5=$Ox4215[120];
                $GLOBALS["Ox6070"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox9591[120];
                $GLOBALS["Ox9250"]=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$Ox3350[120];
                $GLOBALS["Ox9658"]=$OcxtII5;
                $OcxU=isset($OcxRtx3fx);
                if ($OcxU) {
                    return $OcxRtx3f;
                }
                $OcxU=isset($OcxTrx3f);
                if ($OcxU) {
                    throw $OcxTrx3f;
                }
                $OcxU=isset($OcxTex3f);
                if(!($OcxU))goto L19889;
                $OcxTex3fx=1;
                throw $OcxTex3f;
            }
            L19889:
            $Ocx1i=$Ocx1i+1;
            goto L12175;
        }
        return __json(1,'操作成功');
}public static function getNum($A_A_AAAA_A,$A_A_AAAAA_,$A_A_AAAAAA=[])
{
        $__xend_args=array($A_A_AAAA_A,$A_A_AAAAA_,$A_A_AAAAAA)+func_get_args();
        $A_A_AAAA_A=$__xend_args[0];
        $A_A_AAAAA_=$__xend_args[1];
        $A_A_AAAAAA=$__xend_args[2];
        $OcxzAI5=array();
        $OcxzAI5[]=1;
        $OcxzAI5[]=2;
        $OcxzAI5[]=3;
        $OcxzAI5[]=4;
        $OcxzAI5[]=5;
        $OcxzAI5[]=6;
        $OcxzAI5[]=7;
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A_AA_AAA=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A_AAA___=$OcxtII5;
        $OcxzAI5=array();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_A_AAA__A=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_A_AAAA_A as $A_A_AAA_A_=>$A_A_AAA_AA){$OcxEc1[$A_A_AAA_A_]=$A_A_AAA_AA;};
        $Ocx1i=0;
        L20770:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $A_A_AAA_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_A_AAA_A_[$Ocx1i];
            $A_A_AAA_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$A_A_AAA_A_];
            $A_A_AAA_AA=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5[]=$A_A_AAA_AA['num'];
            unset($OcxtII5);
            $OcxtII5=array_diff($A_A_AA_AAA,$OcxzAvPI5);
            $A_A_AA_AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=array_values($A_A_AA_AAA);
            $A_A_AA_AAA=$OcxtII5;
            $OcxI5=!empty($A_A_AAAAA_);
            $OcxI7=(bool)$OcxI5;
            if ($OcxI7) {
                $OcxI6=$A_A_AAA_AA['user_id']==$A_A_AAAAA_['id'];
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                unset($OcxtII5);
                $OcxtII5=$A_A_AAA_AA;
                $A_A_AAA___=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=$A_A_AAA_AA;
            $A_A_AAA__A[$A_A_AAA_AA['num']]=$OcxtII5;
            $Ocx1i=$Ocx1i+1;
            goto L20770;
        }
        $OcxI5=count($A_A_AA_AAA)==6;
        if (!($OcxI5)) {
            return 2;
        } else {
            unset($OcxtII5);
            $OcxtII5=$A_A_AAA___['num'];
            $A_A_AAAA__=$OcxtII5;
            $OcxI5=$A_A_AAA___['user_id']==40;
            $OcxI5=$A_A_AAAA__==1;
            if ($OcxI5) {
                return ($A_A_AA_AAA[0] ?? null);
            }
            $OcxI5=$A_A_AAAA__==2;
            if ($OcxI5) {
                if (!empty($A_A_AAA__A[3])) {
                    return ($A_A_AA_AAA[0] ?? null);
                }
                $OcxU=empty($A_A_AAA__A[4]);
                if ($OcxU) {
                    return 4;
                }
                $OcxU=empty($A_A_AAA__A[5]);
                if ($OcxU) {
                    return 5;
                }
                return ($A_A_AA_AAA[0] ?? null);
            }
            $OcxI5=$A_A_AAAA__==3;
            if ($OcxI5) {
                $OcxU=empty($A_A_AAA__A[6]);
                if ($OcxU) {
                    return 6;
                }
                $OcxU=empty($A_A_AAA__A[7]);
                if ($OcxU) {
                    return 7;
                }
                return ($A_A_AA_AAA[0] ?? null);
            }
            $OcxI5=$A_A_AAAA__==4;
            if ($OcxI5) {
                if (empty($A_A_AAA__A[5])) {
                    return 5;
                }
                return ($A_A_AA_AAA[0] ?? null);
            }
            $OcxI5=$A_A_AAAA__==5;
            $OcxI7=(bool)$OcxI5;
            if (!$OcxI7) {
                $OcxI6=$A_A_AAAA__==6;
                $OcxI7=(bool)$OcxI6;
            }
            if ($OcxI7) {
                return ($A_A_AA_AAA[0] ?? null);
            }
            return ($A_A_AA_AAA[0] ?? null);
        }
        return;
}public static function calculate($A_AAA_A_AA,$A_AAA_AA__,$A_AAA_AA_A,$A_AAA_AAA_,$A_AAA_AAAA,$A_AAAA____=0)
{
        $__xend_args=array($A_AAA_A_AA,$A_AAA_AA__,$A_AAA_AA_A,$A_AAA_AAA_,$A_AAA_AAAA,$A_AAAA____)+func_get_args();
        $A_AAA_A_AA=$__xend_args[0];
        $A_AAA_AA__=$__xend_args[1];
        $A_AAA_AA_A=$__xend_args[2];
        $A_AAA_AAA_=$__xend_args[3];
        $A_AAA_AAAA=$__xend_args[4];
        $A_AAAA____=$__xend_args[5];
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AA______=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_AA______['abonus_num']);
        $A_AA_____A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=round($A_AA______['abonus_money'],2);
        $A_AA____A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=round($A_AA______['abonus_score'],2);
        $A_AA____AA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=round($A_AA______['sup_reward'],2);
        $A_AA___A__=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=7;
        $A_AA___A_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A_AA___AA_=$OcxtII5;
        $OcxI5=$A_AAA_A_AA['order_source']==5;
        if ($OcxI5) {
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=$A_AA___AA_;
            $OcxzAvPI5['status']=0;
            $OcxzAvPI5['user_id']=$A_AAA_AAA_['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("id asc")->find();
            $A_AA___AAA=$OcxtII5;
        } else {
            $OcxI5=!empty($A_AAA_AAA_);
            $OcxI6=(bool)$OcxI5;
            if ($OcxI6) {
                $OcxI6=(bool)empty($A_AA___AAA);
            }
            if ($OcxI6) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=$A_AA___AA_;
                $OcxzAvPI5['status']=0;
                $OcxzAvPI5['user_id']=$A_AAA_AAA_['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("id asc")->find();
                $A_AA___AAA=$OcxtII5;
                $OcxU=empty($A_AA___AAA);
                if(!($OcxU))goto L27645;
                $OcxzAvPI5=array();
                $OcxzAvPI5['a.uniacid']=$A_AA___AA_;
                $OcxzAvPI5['b.status']=0;
                $OcxzAvPI5['a.user_id']=$A_AAA_AAA_['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->alias("a")->join("bbfx_super_maihuo_group b","a.group_id=b.id","LEFT")->where($OcxzAvPI5)->field("b.*")->order("b.id asc")->find();
                $A_AA___AAA=$OcxtII5;
            }
            L27645:
            $OcxU=empty($A_AA___AAA);
            if ($OcxU) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=$A_AA___AA_;
                $OcxzAvPI5['status']=0;
                $OcxzAvPI5['user_id']=$A_AAA_AA_A['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("id asc")->find();
                $A_AA___AAA=$OcxtII5;
            }
            $OcxU=empty($A_AA___AAA);
            if(!($OcxU))goto L29074;
            $OcxzAvPvPI5=array();
            $OcxzAvPvPI5[]='<>';
            $OcxzAvPvPI5[]=$A_AAA_AA__;
            $OcxzAvPI6=array();
            $OcxzAvPI6["uniacid"]=$A_AA___AA_;
            $OcxzAvPI6["user_id"]=$A_AAA_AA_A['id'];
            $OcxzAvPI6['id']=$OcxzAvPvPI5;
            $OcxzAvPI6['status']=0;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI6)->order("id asc")->find();
            $A_AA__A___=$OcxtII5;
            $OcxI5=!empty($A_AA__A___);
            if(!($OcxI5))goto L29074;
            $OcxzAvPI5=array();
            $OcxzAvPI5['a.uniacid']=$A_AA___AA_;
            $OcxzAvPI5['b.status']=0;
            $OcxzAvPI5['a.pid']=$A_AA__A___['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->alias("a")->join("bbfx_super_maihuo_group b","a.group_id=b.id","LEFT")->where($OcxzAvPI5)->field("b.*")->order("b.id asc")->find();
            $A_AA___AAA=$OcxtII5;
        }
        L29074:
        $OcxI5=!empty($A_AA___AAA);
        if ($OcxI5) {
            $OcxI5=$A_AA___AAA['total']+1;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $A_AA__A__A=$OcxtII5;
        } else {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=$A_AA___AA_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("num desc")->value("num");
            $A_AA__A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=max(1000,intval($A_AA__A_A_));
            $A_AA__A_A_=$OcxtII5;
            $OcxoB5=$A_AA__A_A_;
            $OcxoB6=$A_AA__A_A_+1;
            unset($OcxtII5);
            $OcxtII5=$OcxoB6;
            $A_AA__A_A_=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$A_AA___AA_;
            $OcxzAI5["pid"]=$A_AAA_AA__;
            $OcxzAI5["user_id"]=$A_AAA_AA_A['id'];
            $OcxzAI5["order_id"]=$A_AAA_A_AA['id'];
            $OcxzAI5["total"]=0;
            $OcxzAI5["stime"]=time();
            $OcxzAI5["status"]=0;
            $OcxzAI5["money"]=$A_AA____A_;
            $OcxzAI5["num"]=$A_AA__A_A_;
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_AA___AAA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->insertGetId($A_AA___AAA);
            $A_AA__A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA__A_AA;
            $A_AA___AAA['id']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AA__A__A=$OcxtII5;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5["uniacid"]=$A_AA___AA_;
        $OcxzAvPI5["group_id"]=$A_AA___AAA['id'];
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->order("num asc")->select();
        $A_AA__AA__=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5["uniacid"]=$A_AA___AA_;
        $OcxzAI5["pid"]=$A_AAA_AA__;
        $OcxzAI5["user_id"]=$A_AAA_AA_A['id'];
        $OcxzAI5["order_id"]=$A_AAA_A_AA['id'];
        $OcxzAI5["group_id"]=$A_AA___AAA['id'];
        $OcxzAI5["money"]=$A_AA____A_;
        $OcxzAI5["contribution_value"]=0;
        $OcxzAI5["utime"]=time();
        $OcxzAI5["createtime"]=time();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $A_AA__AA_A=$OcxtII5;
        $OcxI5=$A_AA___AAA['pid']==$A_AAA_AA__;
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AA__AA_A['num']=$OcxtII5;
        }
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->insertGetId($A_AA__AA_A);
        $A_AA__AAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AA__AAA_;
        $A_AA__AA_A['id']=$OcxtII5;
        $OcxI5=$A_AA___AAA['pid']!=$A_AAA_AA__;
        if (!($OcxI5)) {
            unset($OcxtII5);
            $OcxtII5=self::getNum($A_AA__AA__,$A_AAA_AAA_,$A_AAA_AA_A);
            $A_AA__AAAA=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA__AAA_;
            $OcxzAvPI6=array();
            $OcxzAvPI6['num']=$A_AA__AAAA;
            Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
            unset($OcxtII5);
            $OcxtII5=$A_AA__AAAA;
            $A_AA__AA_A['num']=$OcxtII5;
            $OcxzAI5=array();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_AA_A____=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_AA__AA__ as $A_AA_A___A=>$A_AA_A__A_){$OcxEc1[$A_AA_A___A]=$A_AA_A__A_;};
            $Ocx1i=0;
            L33295:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA_A___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA_A___A[$Ocx1i];
                $A_AA_A___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A_AA_A___A];
                $A_AA_A__A_=$OcxtII5;
                $OcxI5=$A_AA_A__A_['contribution_value']<2;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=false;
                    $A_AA_A__AA=$OcxtII5;
                    $OcxI5=$A_AA_A__A_['user_id']==$A_AAA_AAA_['id'];
                    if ($OcxI5) {
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A_AA_A__AA=$OcxtII5;
                    }
                    $OcxI5=!$A_AA_A__AA;
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$A_AA_A__A_['user_id']==$A_AAA_AA_A['id'];
                        $OcxI7=(bool)$OcxI6;
                    }
                    if ($OcxI7) {
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A_AA_A__AA=$OcxtII5;
                    }
                    if(!($A_AA_A__AA))goto L34980;
                    unset($OcxtII5);
                    $OcxtII5=$A_AA_A__A_;
                    $A_AA_A____=$OcxtII5;
                    goto L35026;
                }
                L34980:
                $Ocx1i=$Ocx1i+1;
                goto L33295;
            }
            L35026:
            if (empty($A_AA_A____)) {
                unset($OcxEc1);
                $OcxEc1=array();
                foreach($A_AA__AA__ as $A_AA_A___A=>$A_AA_A__A_){$OcxEc1[$A_AA_A___A]=$A_AA_A__A_;};
                $Ocx1i=0;
                L35276:
                $OcxI5=$Ocx1i<count($OcxEc1);
                if(!($OcxI5))goto L38134;
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA_A___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA_A___A[$Ocx1i];
                $A_AA_A___A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A_AA_A___A];
                $A_AA_A__A_=$OcxtII5;
                $OcxI5=$A_AA_A__A_['contribution_value']<2;
                if ($OcxI5) {
                    $OcxI5=!$A_AA_A__AA;
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$A_AA_A__A_['num']==2;
                        $OcxI7=(bool)$OcxI6;
                    }
                    $OcxIB=(bool)$OcxI7;
                    if ($OcxIB) {
                        $OcxI8=$A_AA__AAAA==4;
                        $OcxIA=(bool)$OcxI8;
                        if (!$OcxIA) {
                            $OcxI9=$A_AA__AAAA==5;
                            $OcxIA=(bool)$OcxI9;
                        }
                        $OcxIB=(bool)$OcxIA;
                    }
                    if ($OcxIB) {
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A_AA_A__AA=$OcxtII5;
                    }
                    $OcxI5=!$A_AA_A__AA;
                    $OcxI7=(bool)$OcxI5;
                    if ($OcxI7) {
                        $OcxI6=$A_AA_A__A_['num']==3;
                        $OcxI7=(bool)$OcxI6;
                    }
                    $OcxIB=(bool)$OcxI7;
                    if ($OcxIB) {
                        $OcxI8=$A_AA__AAAA==6;
                        $OcxIA=(bool)$OcxI8;
                        if (!$OcxIA) {
                            $OcxI9=$A_AA__AAAA==7;
                            $OcxIA=(bool)$OcxI9;
                        }
                        $OcxIB=(bool)$OcxIA;
                    }
                    if ($OcxIB) {
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A_AA_A__AA=$OcxtII5;
                    }
                    if(!($A_AA_A__AA))goto L38076;
                    unset($OcxtII5);
                    $OcxtII5=$A_AA_A__A_;
                    $A_AA_A____=$OcxtII5;
                    goto L38134;
                }
                L38076:
                $Ocx1i=$Ocx1i+1;
                goto L35276;
            }
            L38134:
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A____['id'];
            Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->setInc("contribution_value",1);
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A____['id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['utime']=time();
            Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A____['pid'];
            Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->setInc("contribution_value",1);
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=$A_AA___AA_;
            $OcxzAvPI5["group_id"]=$A_AA___AAA['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->order("num asc")->select();
            $A_AA__AA__=$OcxtII5;
        } else {
            unset($OcxtII5);
            $OcxtII5=$A_AA__AA_A;
            $A_AA__AA__[]=$OcxtII5;
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['id']=$A_AA___AAA['id'];
        Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->setInc("total",1);
        $OcxI5=$A_AA__A__A>=$A_AA___A_A;
        if ($OcxI5) {
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=$A_AA___AA_;
            $OcxzAvPI5["group_id"]=$A_AA___AAA['id'];
            $OcxzAvPI5['contribution_value']=2;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group_user")->where($OcxzAvPI5)->order("utime asc")->find();
            $A_AA_A_A__=$OcxtII5;
            $OcxU=empty($A_AA_A_A__);
            if ($OcxU) {
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[0];
                $A_AA_A_A__=$OcxtII5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A_A__['group_id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['status']=1;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $A_AA_A_A_A=$OcxtII5;
            $OcxU=empty($A_AA_A_A_A);
            if ($OcxU) {
                $OcxI5=new \Exception("修改分红完成状态失败1");
                throw $OcxI5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A_A__['group_id'];
            $OcxzAvPI6=array();
            $OcxzAvPI6['etime']=time();
            Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->update($OcxzAvPI6);
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A_A__['pid'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->setInc("num",1);
            $A_AA_A_A_A=$OcxtII5;
            $OcxU=empty($A_AA_A_A_A);
            if ($OcxU) {
                $OcxI5=new \Exception("更新分红次数失败");
                throw $OcxI5;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['id']=$A_AA_A_A__['pid'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->find();
            $A_AA_A_AA_=$OcxtII5;
            $OcxI5=$A_AA_A_AA_['num']>=$A_AA_____A;
            if ($OcxI5) {
                $OcxzAvPI5=array();
                $OcxzAvPI5['id']=$A_AA_A_A__['pid'];
                $OcxzAvPI6=array();
                $OcxzAvPI6['status']=1;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_super_maihuo_user")->where($OcxzAvPI5)->update($OcxzAvPI6);
                $A_AA_A_A_A=$OcxtII5;
                $OcxU=empty($A_AA_A_A_A);
                if(!($OcxU))goto L41674;
                $OcxI5=new \Exception("修改分红完成状态失败");
                throw $OcxI5;
            }
            L41674:
            $OcxI5=$A_AA_A_A__['num']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[1];
                $A_AA_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[2];
                $A_AA_AA___=$OcxtII5;
                goto L42716;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5[]=2;
            $OcxzAvPI5[]=4;
            $OcxzAvPI5[]=5;
            $OcxU=in_array($A_AA_A_A__['num'],$OcxzAvPI5);
            if ($OcxU) {
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[0];
                $A_AA_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[2];
                $A_AA_AA___=$OcxtII5;
                goto L42716;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5[]=3;
            $OcxzAvPI5[]=6;
            $OcxzAvPI5[]=7;
            $OcxU=in_array($A_AA_A_A__['num'],$OcxzAvPI5);
            if ($OcxU) {
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[1];
                $A_AA_A_AAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA__AA__[0];
                $A_AA_AA___=$OcxtII5;
            }
            L42716:
            unset($OcxtII5);
            $OcxtII5=0;
            $A_AA_AA__A=$OcxtII5;
            $OcxI5=$A_AA___AAA['group_id']==0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$A_AA___AAA['id'];
                $A_AA_AA__A=$OcxtII5;
                goto L43077;
            }
            unset($OcxtII5);
            $OcxtII5=$A_AA___AAA['group_id'];
            $A_AA_AA__A=$OcxtII5;
            L43077:
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=$A_AA___AA_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("num desc")->value("num");
            $A_AA_AA_A_=$OcxtII5;
            $OcxoB6=$A_AA_AA_A_;
            $OcxoB7=$A_AA_AA_A_+1;
            unset($OcxtII5);
            $OcxtII5=$OcxoB7;
            $A_AA_AA_A_=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$A_AA___AA_;
            $OcxzAI5["num"]=$A_AA_AA_A_;
            $OcxzAI5["pid"]=$A_AA_A_AAA['pid'];
            $OcxzAI5["user_id"]=$A_AA_A_AAA['user_id'];
            $OcxzAI5["order_id"]=$A_AA_A_AAA['order_id'];
            $OcxzAI5["total"]=3;
            $OcxzAI5["stime"]=time();
            $OcxzAI5["status"]=0;
            $OcxzAI5["money"]=$A_AA____A_;
            $OcxzAI5["group_id"]=$A_AA_AA__A;
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_AA_AA_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->insertGetId($A_AA_AA_AA);
            $A_AA__A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA__A_AA;
            $A_AA_AA_AA['id']=$OcxtII5;
            $OcxzAvPI5=array();
            $OcxzAvPI5["uniacid"]=$A_AA___AA_;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->where($OcxzAvPI5)->order("num desc")->value("num");
            $A_AA_AA_A_=$OcxtII5;
            $OcxoB7=$A_AA_AA_A_;
            $OcxoB8=$A_AA_AA_A_+1;
            unset($OcxtII5);
            $OcxtII5=$OcxoB8;
            $A_AA_AA_A_=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$A_AA___AA_;
            $OcxzAI5["num"]=$A_AA_AA_A_;
            $OcxzAI5["pid"]=$A_AA_AA___['pid'];
            $OcxzAI5["user_id"]=$A_AA_AA___['user_id'];
            $OcxzAI5["order_id"]=$A_AA_AA___['order_id'];
            $OcxzAI5["total"]=3;
            $OcxzAI5["stime"]=time();
            $OcxzAI5["status"]=0;
            $OcxzAI5["money"]=$A_AA____A_;
            $OcxzAI5["group_id"]=$A_AA_AA__A;
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $A_AA_AAA__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_super_maihuo_group")->insertGetId($A_AA_AAA__);
            $A_AA__A_AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AA__A_AA;
            $A_AA_AAA__['id']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AA_AAA_A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AA_AAAA_=$OcxtII5;
            unset($OcxEc1);
            $OcxEc1=array();
            foreach($A_AA__AA__ as $A_AA_AAAAA=>$A_AAA_____){$OcxEc1[$A_AA_AAAAA]=$A_AAA_____;};
            $Ocx1i=0;
            L45466:
            $OcxI5=$Ocx1i<count($OcxEc1);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=array_keys($OcxEc1);
                $A_AA_AAAAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AA_AAAAA[$Ocx1i];
                $A_AA_AAAAA=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$OcxEc1[$A_AA_AAAAA];
                $A_AAA_____=$OcxtII5;
                $OcxI5=$A_AAA_____['id']!=$A_AA_A_A__['id'];
                if ($OcxI5) {
                    $OcxzAI5=array();
                    $OcxzAI5["uniacid"]=$A_AA___AA_;
                    $OcxzAI5["pid"]=$A_AAA_____['pid'];
                    $OcxzAI5["user_id"]=$A_AAA_____['user_id'];
                    $OcxzAI5["order_id"]=$A_AAA_____['order_id'];
                    $OcxzAI5["money"]=$A_AA____A_;
                    $OcxzAI5["contribution_value"]=$A_AAA_____['contribution_value'];
                    $OcxzAI5["utime"]=$A_AAA_____['utime'];
                    $OcxzAI5["createtime"]=time();
                    unset($OcxtII5);
                    $OcxtII5=$OcxzAI5;
                    $A_AAA____A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=true;
                    $A_AAA___A_=$OcxtII5;
                    $OcxI5=$A_AA_A_A__['num']==1;
                    if ($OcxI5) {
                        $OcxI5=$A_AA_AAAAA==1;
                        $OcxI7=(bool)$OcxI5;
                        if (!$OcxI7) {
                            $OcxI6=$A_AA_AAAAA==3;
                            $OcxI7=(bool)$OcxI6;
                        }
                        $OcxI9=(bool)$OcxI7;
                        if (!$OcxI9) {
                            $OcxI8=$A_AA_AAAAA==6;
                            $OcxI9=(bool)$OcxI8;
                        }
                        if ($OcxI9) {
                            unset($OcxtII5);
                            $OcxtII5=true;
                            $A_AAA___A_=$OcxtII5;
                            goto L49090;
                        }
                        unset($OcxtII5);
                        $OcxtII5=false;
                        $A_AAA___A_=$OcxtII5;
                        goto L49090;
                    }
                    $OcxzAvPI5=array();
                    $OcxzAvPI5[]=2;
                    $OcxzAvPI5[]=4;
                    $OcxzAvPI5[]=5;
                    $OcxU=in_array($A_AA_A_A__['num'],$OcxzAvPI5);
                    if ($OcxU) {
                        $OcxzAvPI5=array();
                        $OcxzAvPI5[]=1;
                        $OcxzAvPI5[]=2;
                        $OcxzAvPI5[]=4;
                        $OcxzAvPI5[]=5;
                        if (in_array($A_AAA_____['num'],$OcxzAvPI5)) {
                            unset($OcxtII5);
                            $OcxtII5=true;
                            $A_AAA___A_=$OcxtII5;
                            goto L49090;
                        }
                        unset($OcxtII5);
                        $OcxtII5=false;
                        $A_AAA___A_=$OcxtII5;
                        goto L49090;
                    }
                    $OcxzAvPI5=array();
                    $OcxzAvPI5[]=3;
                    $OcxzAvPI5[]=6;
                    $OcxzAvPI5[]=7;
                    $OcxU=in_array($A_AA_A_A__['num'],$OcxzAvPI5);
                    if ($OcxU) {
                        $OcxzAvPI5=array();
                        $OcxzAvPI5[]=1;
                        $OcxzAvPI5[]=3;
                        $OcxzAvPI5[]=6;
                        $OcxzAvPI5[]=7;
                        if (in_array($A_AAA_____['num'],$OcxzAvPI5)) {
                            unset($OcxtII5);
                            $OcxtII5=false;
                            $A_AAA___A_=$OcxtII5;
                            goto L49090;
                        }
                        unset($OcxtII5);
                        $OcxtII5=true;
                        $A_AAA___A_=$OcxtII5;
                    }
                    L49090:
                    if ($A_AAA___A_) {
                        unset($OcxtII5);
                        $OcxtII5=$A_AA_AA_AA['id'];
                        $A_AAA____A['group_id']=$OcxtII5;
                        unset($OcxtII5);
                        $OcxtII5=$A_AA_AAA_A;
                        $A_AAA____A['num']=$OcxtII5;
                        $OcxoB8=$A_AA_AAA_A;
                        $OcxoB9=$A_AA_AAA_A+1;
                        unset($OcxtII5);
                        $OcxtII5=$OcxoB9;
                        $A_AA_AAA_A=$OcxtII5;
                        goto L49861;
                    }
                    unset($OcxtII5);
                    $OcxtII5=$A_AA_AAA__['id'];
                    $A_AAA____A['group_id']=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$A_AA_AAAA_;
                    $A_AAA____A['num']=$OcxtII5;
                    $OcxoB9=$A_AA_AAAA_;
                    $OcxoB10=$A_AA_AAAA_+1;
                    unset($OcxtII5);
                    $OcxtII5=$OcxoB10;
                    $A_AA_AAAA_=$OcxtII5;
                    L49861:
                    Db::name("bbfx_super_maihuo_group_user")->insertGetId($A_AAA____A);
                }
                $Ocx1i=$Ocx1i+1;
                goto L45466;
            }
            unset($OcxtII5);
            $OcxtII5=round($A_AA____A_,2);
            $A_AAA___AA=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=Fenxiao::getTypeText(39);
            $A_AAA__A__=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=User::getInfo($A_AA_A_A__['user_id']);
            $A_AAA__A_A=$OcxtII5;
            $OcxI5=$A_AAA___AA>0;
            if ($OcxI5) {
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A_AA_A_A__['user_id'];
                $OcxzAI5["order_id"]=$A_AAA_AAAA['order_id'];
                $OcxzAI5["og_id"]=$A_AAA_AAAA['id'];
                $OcxzAI5["goods_id"]=$A_AAA_AAAA['goods_id'];
                $OcxzAI5["xd_uid"]=$A_AAA_AAAA['user_id'];
                $OcxzAI5["money"]=$A_AAA___AA;
                $OcxzAI5["type"]=39;
                $OcxzAI5["level"]=$A_AAA__A_A['level'];
                $OcxzAI5["is_daozhang"]=1;
                $OcxzAI5["dztime"]=time();
                $OcxzAI5["status"]=1;
                $OcxzAI5["extend"]=$A_AA_A_A__['id'];
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_AAA__AA_=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5["user_id"]=$A_AAA__AA_['user_id'];
                $OcxzAvPI5["order_id"]=$A_AAA__AA_['order_id'];
                $OcxzAvPI5["og_id"]=$A_AAA__AA_['og_id'];
                $OcxzAvPI5["type"]=$A_AAA__AA_['type'];
                $OcxzAvPI5["extend"]=$A_AAA__AA_['extend'];
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                $A_AAA__AAA=$OcxtII5;
                $OcxI5=!empty($A_AAA__AAA);
                if ($OcxI5) {
                    $OcxI5=new \Exception("已分红");
                    throw $OcxI5;
                }
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A_AAA__AA_);
                $A_AAA_A___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AAA_A___;
                $A_AAA__AA_['id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AAA__AA_['user_id'],$A_AAA___AA,$A_AAA__AA_['type'],$A_AAA__A__,$A_AAA__AA_);
                $A_AA_A_A_A=$OcxtII5;
                $OcxU=empty($A_AA_A_A_A);
            }
            $OcxI5=$A_AA___A__>0;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=User::getInfo($A_AAA__A_A['sup_uid']);
                $A_AAA_A__A=$OcxtII5;
                $OcxI5=!empty($A_AAA_A__A);
                if(!($OcxI5))goto L53979;
                $OcxzAI5=array();
                $OcxzAI5["uniacid"]=UNIACID;
                $OcxzAI5["user_id"]=$A_AAA_A__A['id'];
                $OcxzAI5["order_id"]=$A_AAA_AAAA['order_id'];
                $OcxzAI5["og_id"]=$A_AAA_AAAA['id'];
                $OcxzAI5["goods_id"]=$A_AAA_AAAA['goods_id'];
                $OcxzAI5["xd_uid"]=$A_AAA_AAAA['user_id'];
                $OcxzAI5["money"]=$A_AA___A__;
                $OcxzAI5["type"]=41;
                $OcxzAI5["level"]=$A_AAA_A__A['level'];
                $OcxzAI5["is_daozhang"]=1;
                $OcxzAI5["dztime"]=time();
                $OcxzAI5["status"]=1;
                $OcxzAI5["extend"]=$A_AA_A_A__['id'];
                $OcxzAI5["createtime"]=time();
                unset($OcxtII5);
                $OcxtII5=$OcxzAI5;
                $A_AAA__AA_=$OcxtII5;
                $OcxzAvPI5=array();
                $OcxzAvPI5["user_id"]=$A_AAA__AA_['user_id'];
                $OcxzAvPI5["order_id"]=$A_AAA__AA_['order_id'];
                $OcxzAvPI5["og_id"]=$A_AAA__AA_['og_id'];
                $OcxzAvPI5["type"]=$A_AAA__AA_['type'];
                $OcxzAvPI5["extend"]=$A_AAA__AA_['extend'];
                unset($OcxtII5);
                $OcxtII5=Fenxiao::is_existenceCommission1($OcxzAvPI5);
                $A_AAA__AAA=$OcxtII5;
                $OcxU=empty($A_AAA__AAA);
                if(!($OcxU))goto L53979;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_fenxiao_order")->insertGetId($A_AAA__AA_);
                $A_AAA_A___=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AAA_A___;
                $A_AAA__AA_['id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=\app\common\model\bbfxshop\FenxiaoJiesuan::setUserCommission($A_AAA__AA_['user_id'],$A_AA___A__,$A_AAA__AA_['type'],$A_AAA__A__,$A_AAA__AA_);
                $A_AA_A_A_A=$OcxtII5;
            }
            L53979:
            $OcxI5=$A_AA____AA>0;
            if ($OcxI5) {
                User::setUserMoney($A_AA_A_A__['user_id'],$A_AA____AA,2,11,$A_AAA__A__);
            }
            $OcxI5=$A_AA_A_AA_['num']<$A_AA_____A;
            if(!($OcxI5))goto L54595;
            unset($OcxtII5);
            $OcxtII5=self::createRepurchaseOrder($A_AA_A_A__['user_id'],$A_AA_A_A__['pid'],$A_AA_AA__A);
            $A_AAA_A_A_=$OcxtII5;
            $OcxI5=$A_AAA_A_A_['code']!=1;
        }
        L54595:
        return;
}public static function createRepurchaseOrder($AA____AAA_,$AA____AAAA,$AA___A____)
{
        $__xend_args=array($AA____AAA_,$AA____AAAA,$AA___A____)+func_get_args();
        $AA____AAA_=$__xend_args[0];
        $AA____AAAA=$__xend_args[1];
        $AA___A____=$__xend_args[2];
        unset($OcxtII5);
        $OcxtII5=UNIACID;
        $A_AAAA___A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=self::getSet();
        $A_AAAA__A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=intval($A_AAAA__A_['repurchase_goods']);
        $A_AAAA__AA=$OcxtII5;
        $OcxI5=$A_AAAA__AA<=0;
        if ($OcxI5) {
            return __json(0,'未设置复购商品');
        }
        $OcxzAvPI5=array();
        $OcxzAvPI5['uniacid']=$A_AAAA___A;
        $OcxzAvPI5['status']=1;
        $OcxzAvPI5['id']=$A_AAAA__AA;
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_goods")->where($OcxzAvPI5)->select();
        $A_AAAA_A__=$OcxtII5;
        $OcxU=empty($A_AAAA_A__);
        if ($OcxU) {
            return __json(0,'复购商品信息错误');
        }
        unset($OcxtII5);
        $OcxtII5=User::getUser($AA____AAA_);
        $A_AAAA_A_A=$OcxtII5;
        $OcxU=empty($A_AAAA_A_A);
        if ($OcxU) {
            return __json(0,'用户信息错误');
        }
        unset($OcxtII5);
        $OcxtII5=User::getInfo($A_AAAA_A_A['sup_uid']);
        $A_AAAA_AA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=\app\common\model\bbfxshop\Order::calculateMoney($A_AAAA_A__,$A_AAAA_A_A);
        $A_AAAA_AAA=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_AAAA_AAA['total_price']);
        $A_AAAAA___=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_AAAA_AAA['express_fee']);
        $A_AAAAA__A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_AAAA_AAA['original_price']);
        $A_AAAAA_A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=floatval($A_AAAA_AAA['discount_price']);
        $A_AAAAA_AA=$OcxtII5;
        $OcxI5=$A_AAAAA___<=0;
        if ($OcxI5) {
            $OcxI5=new \Exception("订单金额错误");
            throw $OcxI5;
        }
        $OcxI5=$A_AAAAA_A_+$A_AAAAA__A;
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $A_AAAAAA__=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5=$A_AAAA_A__[0]['type'];
        $A_AAAAAA_A=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AAAA_A__[0]['delivery_method'];
        $A_AAAAAAA_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AAAA_A__[0]['is_hexiao'];
        $A_AAAAAAAA=$OcxtII5;
        $OcxI5=date('YmdHis') . random(8,true);
        unset($OcxtII6);
        $OcxtII6=$OcxI5;
        $AA________=$OcxtII6;
        unset($OcxtII5);
        $OcxtII5="";
        $AA_______A=$OcxtII5;
        $OcxzAI5=array();
        $OcxzAI5["order_no"]=$AA________;
        $OcxzAI5["user_id"]=$A_AAAA_A_A['id'];
        $OcxzAI5["order_type"]=$A_AAAAAA_A;
        $OcxzAI5["order_source"]=5;
        $OcxzAI5["uniacid"]=$A_AAAA___A;
        $OcxzAI5["price"]=0;
        $OcxzAI5["total_price"]=$A_AAAAA_A_;
        $OcxzAI5["discount_price"]=$A_AAAAA_AA;
        $OcxzAI5["original_price"]=$A_AAAAA_A_;
        $OcxzAI5["goods_info"]=iserializer($A_AAAA_A__);
        $OcxzAI5['remarks']=$AA_______A;
        $OcxzAI5['platform']=$A_AAAA_A_A['platform'];
        $OcxzAI5['is_cloud_warehouse']=0;
        $OcxzAI5['deliverytime']=time();
        $OcxzAI5['pay_time']=time();
        $OcxzAI5['is_pay']=1;
        $OcxzAI5['status']=1;
        $OcxzAI5['paytype']=2;
        $OcxzAI5['is_super_maihuo']=1;
        $OcxzAI5["createtime"]=time();
        unset($OcxtII5);
        $OcxtII5=$OcxzAI5;
        $AA______A_=$OcxtII5;
        unset($OcxtII5);
        $OcxtII5=$A_AAAA_AAA['price_data'];
        $AA______AA=$OcxtII5;
        $OcxI5=$A_AAAAAA_A==2;
        $OcxI9=(bool)$OcxI5;
        if (!$OcxI9) {
            $OcxI6=$A_AAAAAA_A==4;
            $OcxI8=(bool)$OcxI6;
            if ($OcxI8) {
                $OcxI7=$A_AAAAAAAA==1;
                $OcxI8=(bool)$OcxI7;
            }
            $OcxI9=(bool)$OcxI8;
        }
        if ($OcxI9) {
            unset($OcxtII5);
            $OcxtII5=1;
            $A_AAAAAAAA=$OcxtII5;
            $OcxI5=$A_AAAAAA_A==2;
            if ($OcxI5) {
                $OcxI5=$A_AAAAAAA_==1;
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=0;
                    $A_AAAAAAAA=$OcxtII5;
                    goto L60322;
                }
                $OcxI5=$A_AAAAAAA_==3;
                if(!($OcxI5))goto L60322;
                $OcxzAvPI5=array();
                $OcxzAvPI5['uniacid']=$A_AAAA___A;
                $OcxzAvPI5['user_id']=$A_AAAA_A_A['id'];
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_user_address")->where($OcxzAvPI5)->order("id desc")->find();
                $AA_____A__=$OcxtII5;
                $OcxI5=!empty($AA_____A__);
                if(!($OcxI5))goto L60322;
                unset($OcxtII5);
                $OcxtII5=0;
                $A_AAAAAAAA=$OcxtII5;
            }
            L60322:
            $OcxI5=$A_AAAAAAAA==1;
            if ($OcxI5) {
                $OcxzAvPvPvPI5=array();
                $OcxzAvPvPvPI5[]=2;
                $OcxzAvPvPvPI5[]=4;
                $OcxzAvPvPI6=array();
                $OcxzAvPvPI6[]='in';
                $OcxzAvPvPI6[]=$OcxzAvPvPvPI5;
                $OcxzAvPI7=array();
                $OcxzAvPI7['uniacid']=UNIACID;
                $OcxzAvPI7['user_id']=$A_AAAA_A_A['id'];
                $OcxzAvPI7['order_type']=$OcxzAvPvPI6;
                $OcxzAvPI7['is_hexiao']=1;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_order")->where($OcxzAvPI7)->find();
                $AA______A_=$OcxtII5;
                $OcxI5=!empty($AA______A_);
                if ($OcxI5) {
                    unset($OcxtII5);
                    $OcxtII5=$AA______A_['hexiao_realname'];
                    $AA_____A_A=$OcxtII5;
                    unset($OcxtII5);
                    $OcxtII5=$AA______A_['hexiao_mobile'];
                    $AA_____AA_=$OcxtII5;
                    goto L61788;
                }
                unset($OcxtII5);
                $OcxtII5=$A_AAAA_A_A['hexiao_realname'];
                $AA_____A_A=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$A_AAAA_A_A['hexiao_mobile'];
                $AA_____AA_=$OcxtII5;
                $OcxU=empty($AA_____A_A);
                if ($OcxU) {
                    unset($OcxtII5);
                    $OcxtII5=$A_AAAA_A_A['realname'];
                    $AA_____A_A=$OcxtII5;
                }
                $OcxU=empty($AA_____A_A);
                if ($OcxU) {
                    unset($OcxtII5);
                    $OcxtII5=$A_AAAA_A_A['nickname'];
                    $AA_____A_A=$OcxtII5;
                }
                L61788:
                unset($OcxtII5);
                $OcxtII5=$AA_____A_A;
                $AA______A_['hexiao_realname']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA_____AA_;
                $AA______A_['hexiao_mobile']=$OcxtII5;
                $OcxI5=$A_AAAA_A__[0]['hexiao_store_type']==1;
                if ($OcxI5) {
                    $OcxzAvPI5=array();
                    $OcxzAvPI5['a.uniacid']=UNIACID;
                    $OcxzAvPI5['a.goods_id']=$A_AAAA_A__[0]['id'];
                    unset($OcxtII5);
                    $OcxtII5=Db::name("bbfx_store_goods")->alias("a")->join("bbfx_store b","a.store_id=b.id","LEFT")->where($OcxzAvPI5)->field("b.*")->find();
                    $AA_____AAA=$OcxtII5;
                    goto L62725;
                }
                $OcxzAvPI5=array();
                $OcxzAvPI5['type']=0;
                $OcxzAvPI5['mid']=0;
                $OcxzAvPI5['uniacid']=UNIACID;
                unset($OcxtII5);
                $OcxtII5=Db::name("bbfx_store")->where($OcxzAvPI5)->field("id,name,logo,realname,mobile,province,city,area,address,lat,lng")->find();
                $AA_____AAA=$OcxtII5;
                L62725:
                $OcxU=empty($AA_____AAA);
                if ($OcxU) {
                    $OcxI5=new \Exception("核销门店错误");
                    throw $OcxI5;
                }
                unset($OcxtII5);
                $OcxtII5=iserializer($AA_____AAA);
                $AA______A_['hexiao_store']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=max(1,$A_AAAA_A__[0]['hexiao_num']);
                $AA______A_['hexiao_total']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=max(1,$A_AAAA_A__[0]['hexiao_num']);
                $AA______A_['hexiao_num']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=random(9,true);
                $AA______A_['hexiao_code']=$OcxtII5;
                goto L64999;
            }
            $OcxzAvPI5=array();
            $OcxzAvPI5['uniacid']=$A_AAAA___A;
            $OcxzAvPI5['user_id']=$A_AAAA_A_A['id'];
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_user_address")->where($OcxzAvPI5)->order("id desc")->find();
            $AA_____A__=$OcxtII5;
            $OcxU=empty($AA_____A__);
            if ($OcxU) {
                addFileLog("ttt111","xxxxx:");
                $OcxI5=new \Exception("请选择收货地址");
                throw $OcxI5;
            }
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['consignee'];
            $AA______A_['delivery_username']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['phone'];
            $AA______A_['delivery_mobile']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['province_name'];
            $AA______A_['delivery_province']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['city_name'];
            $AA______A_['delivery_city']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['area_name'];
            $AA______A_['delivery_area']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['street_name'];
            $AA______A_['delivery_street']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA_____A__['address'];
            $AA______A_['delivery_address']=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$A_AAAAA__A;
            $AA______A_['express_fee']=$OcxtII5;
            $OcxI5=$A_AAAAA___+$A_AAAAA__A;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA______A_['price']=$OcxtII5;
            $OcxI5=$A_AAAAA_A_+$A_AAAAA__A;
            unset($OcxtII6);
            $OcxtII6=$OcxI5;
            unset($OcxtII5);
            $OcxtII5=$OcxtII6;
            $AA______A_['total_price']=$OcxtII5;
        }
        L64999:
        unset($OcxtII5);
        $OcxtII5=Db::name("bbfx_order")->insertGetId($AA______A_);
        $AA____A___=$OcxtII5;
        $OcxU=empty($AA____A___);
        if ($OcxU) {
            $OcxI5=new \Exception("创建订单失败");
            throw $OcxI5;
        }
        unset($OcxtII5);
        $OcxtII5=$AA____A___;
        $AA______A_['id']=$OcxtII5;
        unset($OcxEc1);
        $OcxEc1=array();
        foreach($A_AAAA_A__ as $AA____A__A=>$AA____A_A_){$OcxEc1[$AA____A__A]=$AA____A_A_;};
        $Ocx1i=0;
        L65674:
        $OcxI5=$Ocx1i<count($OcxEc1);
        if ($OcxI5) {
            unset($OcxtII5);
            $OcxtII5=array_keys($OcxEc1);
            $AA____A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$AA____A__A[$Ocx1i];
            $AA____A__A=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=$OcxEc1[$AA____A__A];
            $AA____A_A_=$OcxtII5;
            unset($OcxtII5);
            $OcxtII5=max(1,intval($AA____A_A_['total']));
            $AA____A_AA=$OcxtII5;
            $OcxzAI5=array();
            $OcxzAI5["uniacid"]=$A_AAAA___A;
            $OcxzAI5["order_id"]=$AA____A___;
            $OcxzAI5["user_id"]=$A_AAAA_A_A['id'];
            $OcxzAI5["total"]=$AA____A_AA;
            $OcxzAI5["price"]=0;
            $OcxzAI5["total_price"]=$AA______AA[$AA____A__A]['total_price'];
            $OcxzAI5["discount_price"]=$AA______AA[$AA____A__A]['discount_price'];
            $OcxzAI5["goods_id"]=$AA____A_A_['id'];
            $OcxzAI5["goods_info"]=iserializer($AA____A_A_);
            $OcxzAI5["createtime"]=time();
            unset($OcxtII5);
            $OcxtII5=$OcxzAI5;
            $AA____AA__=$OcxtII5;
            $OcxI5=!empty($AA____A_A_['sku']);
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=$AA____A_A_['sku_id'];
                $AA____AA__['sku_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA____A_A_['sku_name'];
                $AA____AA__['sku_name']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=iserializer($AA____A_A_['sku']);
                $AA____AA__['sku']=$OcxtII5;
            }
            $OcxI5=$AA______AA[$AA____A__A]['type']==1;
            if ($OcxI5) {
                unset($OcxtII5);
                $OcxtII5=1;
                $AA____AA__['type']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA______AA[$AA____A__A]['seckill_activity_id'];
                $AA____AA__['seckill_activity_id']=$OcxtII5;
                unset($OcxtII5);
                $OcxtII5=$AA______AA[$AA____A__A]['seckill_goods_id'];
                $AA____AA__['seckill_goods_id']=$OcxtII5;
            }
            unset($OcxtII5);
            $OcxtII5=Db::name("bbfx_order_goods")->insertGetId($AA____AA__);
            $AA____AA_A=$OcxtII5;
            $OcxU=empty($AA____AA_A);
            if ($OcxU) {
                $OcxI5=new \Exception("创建订单失败");
                throw $OcxI5;
            }
            unset($OcxtII5);
            $OcxtII5=$AA____AA_A;
            $AA____AA__['id']=$OcxtII5;
            $Ocx1i=$Ocx1i+1;
            goto L65674;
        }
        unset($OcxtII5);
        $OcxtII5=__json(1,"创建订单成功");
        $A_AAAA_AAA=$OcxtII5;
        self::calculate($AA______A_,$AA____AAAA,$A_AAAA_A_A,$A_AAAA_AA_,$AA____AA__,$AA___A____);
        return $A_AAAA_AAA;
}
}
