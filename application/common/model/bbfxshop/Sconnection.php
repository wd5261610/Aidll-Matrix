<?php
// decompiled from Sconnection.php.decrypted.php
namespace app\common\model\bbfxshop;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\FenxiaoLevel;
class Sconnection extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($ZaitIFS);
        $ZaitIFS=$_W['base'];
        $AAAA__AA=$ZaitIFS;
        if (empty($AAAA__AA)) {
            unset($ZaitIFS);
            $ZaitIFS=\app\common\model\bbfxshop\Common::getConfig(true);
            $AAAA__AA=$ZaitIFS;
        }
        if (!in_array('sconnection',(array)$AAAA__AA['pay_plugin'])) {
            $ZaizAFS=array();
            return $ZaizAFS;
        }
        return ($AAAA__AA['sconnection'] ?? null);
}public static function payResult($AAAA_AAA,$AAAAA___=0)
{
        $__xend_args=array($AAAA_AAA,$AAAAA___)+func_get_args();
        $AAAA_AAA=$__xend_args[0];
        $AAAAA___=$__xend_args[1];
        $ZaizAvPFS=array();
        $ZaizAvPFS['uniacid']=UNIACID;
        $ZaizAvPFS['order_no']=$AAAA_AAA;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->find();
        $AAAA_A__=$ZaitIFS;
        $ZaiU=empty($AAAA_A__);
        if ($ZaiU) {
            return __json(0,'订单不存在');
        }
        if ($AAAA_A__['status']==1) {
            return __json(0,'订单已支付');
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$AAAA_A__['id'];
        $ZaizAvPFT=array();
        $ZaizAvPFT['status']=1;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
        $AAAA_A_A=$ZaitIFS;
        $ZaiU=empty($AAAA_A_A);
        if ($ZaiU) {
            return __json(0,'订单已支付');
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$AAAA_A__['id'];
        $ZaizAvPFT=array();
        $ZaizAvPFT['paytype']=$AAAAA___;
        $ZaizAvPFT['paytime']=time();
        Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
        unset($ZaitIFS);
        $ZaitIFS=iunserializer($AAAA_A__['info']);
        $AAAA_AA_=$ZaitIFS;
        self::upgrade($AAAA_AA_['user_id'],$AAAA_A__['user_id']);
        \app\common\model\bbfxshop\Shipping::upload($AAAA_A__['id'],5);
        return __json(1,'操作成功');
}public static function upgrade($A____A__A,$A____A_A_)
{
        $__xend_args=array($A____A__A,$A____A_A_)+func_get_args();
        $A____A__A=$__xend_args[0];
        $A____A_A_=$__xend_args[1];
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $AAAAA__A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=User::getInfo($A____A__A);
        $AAAAA_A_=$ZaitIFS;
        $ZaiU=empty($AAAAA_A_);
        if ($ZaiU) {
            return __json(0,'用户信息错误');
        }
        unset($ZaitIFS);
        $ZaitIFS=FenxiaoLevel::getLevels(1);
        $AAAAA_AA=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=false;
        $AAAAAA__=$ZaitIFS;
        $ZaiFS=$AAAAA_A_['is_distributor']!=1;
        $ZaiFU=(bool)$ZaiFS;
        $ZaiFV=!$ZaiFU;
        if ($ZaiFV) {
            $ZaiFT=$AAAAA_A_['distributor_status']!=1;
            $ZaiFU=(bool)$ZaiFT;
        }
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=true;
            $AAAAAA__=$ZaitIFS;
        }
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $AAAAAA_A=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($AAAAA_AA as $AAAAAAA_=>$AAAAAAAA){$ZaiEc1[$AAAAAAA_]=$AAAAAAAA;};
        $Zai1i=0;
        L4684:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $AAAAAAA_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$AAAAAAA_[$Zai1i];
            $AAAAAAA_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$AAAAAAA_];
            $AAAAAAAA=$ZaitIFS;
            if ($AAAAAA__) {
                unset($ZaitIFS);
                $ZaitIFS=$AAAAAAAA;
                $AAAAAA_A=$ZaitIFS;
                goto L6435;
            }
            $ZaiFS=$AAAAAAAA['id']==$AAAAA_A_['level'];
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=true;
                $AAAAAA__=$ZaitIFS;
            }
            $Zai1i=$Zai1i+1;
            goto L4684;
        }
        L6435:
        $ZaiU=empty($AAAAAA_A);
        if ($ZaiU) {
            return __json(0,'暂无可申请等级！');
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['uniacid']=UNIACID;
        $ZaizAvPFS['user_id']=$AAAAA_A_['id'];
        $ZaizAvPFS['level']=$AAAAAA_A['id'];
        $ZaizAvPFS['status']=0;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_log")->where($ZaizAvPFS)->find();
        $A________=$ZaitIFS;
        $ZaiU=empty($A________);
        if ($ZaiU) {
            return __json(0,'申请记录不存在！');
        }
        $ZaiFS=$A____A_A_!=$A________['sh_user_id'];
        if ($ZaiFS) {
            return __json(0,'无操作权限！');
        }
        unset($ZaitIFS);
        $ZaitIFS=$AAAAA__A['upgrade_commission'];
        $A_______A=$ZaitIFS;
        $ZaivPvPFS='level' . $A________['level'];
        unset($ZaitIFT);
        $ZaitIFT=round($A_______A[$ZaivPvPFS],2);
        $A______A_=$ZaitIFT;
        $ZaiFS=$A______A_>0;
        if (!($ZaiFS)) {
            $ZaizAvPFS=array();
            $ZaizAvPFS['uniacid']=UNIACID;
            $ZaizAvPFS['pid']=$A________['id'];
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->find();
            $A______AA=$ZaitIFS;
            $ZaiFV=(bool)empty($A______AA);
            if (!$ZaiFV) {
                $ZaiFS=!empty($A______AA);
                $ZaiFU=(bool)$ZaiFS;
                if ($ZaiFU) {
                    $ZaiFT=$A______AA['status']!=1;
                    $ZaiFU=(bool)$ZaiFT;
                }
                $ZaiFV=(bool)$ZaiFU;
            }
            if(!($ZaiFV))goto L12560;
            $ZaiU=empty($A______AA);
            if ($ZaiU) {
                $ZaiFS=date('YmdHis') . random(8,true);
                unset($ZaitIFT);
                $ZaitIFT=$ZaiFS;
                unset($ZaitIFS);
                $ZaitIFS=$ZaitIFT;
                $A_____A__=$ZaitIFS;
                $ZaizAFS=array();
                $ZaizAFS["uniacid"]=UNIACID;
                $ZaizAFS["order_no"]=$A_____A__;
                $ZaizAFS["user_id"]=$A____A_A_;
                $ZaizAFS["pid"]=$A________['id'];
                $ZaizAFS["title"]="升级手续费";
                $ZaizAFS["price"]=$A______A_;
                $ZaizAFS["info"]=iserializer($A________);
                $ZaizAFS["createtime"]=time();
                unset($ZaitIFS);
                $ZaitIFS=$ZaizAFS;
                $A_____A_A=$ZaitIFS;
                if (isset($GLOBALS["Ox6070"])) {
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox6070"];
                    $Ox4215[92]=$ZaitIFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox9250"];
                    $Ox9591[92]=$ZaitIFS;
                    unset($ZaitIFS);
                    $ZaitIFS=$GLOBALS["Ox9658"];
                    $Ox3350[92]=$ZaitIFS;
                    goto L10467;
                }
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox4215[92]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox9591[92]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=null;
                $Ox3350[92]=$ZaitIFS;
                L10467:
                unset($ZaitIFS);
                $ZaitIFS=1;
                $Ox5140=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=92;
                $GLOBALS["Ox6070"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS="ZaiTex2m";
                $GLOBALS["Ox9250"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS="0xT_____0";
                $GLOBALS["Ox9658"]=$ZaitIFS;
                Db::name("bbfx_sconnection_upgrade_order")->insert($A_____A_A);
                unset($Ox5140);
                unset($ZaitIFS);
                $ZaitIFS=$Ox4215[92];
                $GLOBALS["Ox6070"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$Ox9591[92];
                $GLOBALS["Ox9250"]=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$Ox3350[92];
                $GLOBALS["Ox9658"]=$ZaitIFS;
                $ZaiU=isset($ZaiRtx2mx);
                if ($ZaiU) {
                    return $ZaiRtx2m;
                }
                $ZaiU=isset($ZaiTrx2m);
                if ($ZaiU) {
                    throw $ZaiTrx2m;
                }
                $ZaiU=isset($ZaiTex2m);
                if(!($ZaiU))goto L12423;
                $ZaiTex2mx=1;
                throw $ZaiTex2m;
                goto L12423;
            }
            unset($ZaitIFS);
            $ZaitIFS=$A______AA['order_no'];
            $A_____A__=$ZaitIFS;
            $ZaizAvPFS=array();
            $ZaizAvPFS['id']=$A______AA['id'];
            $ZaizAvPFT=array();
            $ZaizAvPFT["price"]=$A______A_;
            Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->update($ZaizAvPFT);
            L12423:
            $ZaizAvPFS=array();
            $ZaizAvPFS['order_no']=$A_____A__;
            return __json(1,'操作成功',$ZaizAvPFS);
        } else {
            $ZaizAvPFS=array();
            $ZaizAvPFS['uniacid']=UNIACID;
            $ZaizAvPFS['pid']=$A________['id'];
            Db::name("bbfx_sconnection_upgrade_order")->where($ZaizAvPFS)->delete();
        }
        L12560:
        $ZaizAvPFS=array();
        $ZaizAvPFS['id']=$A________['id'];
        $ZaizAvPFT=array();
        $ZaizAvPFT['status']=1;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_log")->where($ZaizAvPFS)->update($ZaizAvPFT);
        $A_____AAA=$ZaitIFS;
        if ($A_____AAA) {
            $ZaizAvPFS=array();
            $ZaizAvPFS['id']=$A________['id'];
            $ZaizAvPFT=array();
            $ZaizAvPFT['upgradetime']=time();
            Db::name("bbfx_sconnection_upgrade_log")->where($ZaizAvPFS)->update($ZaizAvPFT);
            $ZaizAFS=array();
            $ZaizAFS['is_distributor']=1;
            $ZaizAFS['distributor_status']=1;
            $ZaizAFS['level']=$A________['level'];
            $ZaizAFS['upgrade_distributor_time']=time();
            unset($ZaitIFS);
            $ZaitIFS=$ZaizAFS;
            $A_____A_A=$ZaitIFS;
            $ZaiFT=(bool)empty($AAAAA_A_['become_distributor_time']);
            if (!$ZaiFT) {
                $ZaiFS=$A________['level']==0;
                $ZaiFT=(bool)$ZaiFS;
            }
            if ($ZaiFT) {
                unset($ZaitIFS);
                $ZaitIFS=time();
                $A_____A_A['become_distributor_time']=$ZaitIFS;
            }
            $ZaizAvPFS=array();
            $ZaizAvPFS["id"]=$AAAAA_A_['id'];
            Db::name("bbfx_user")->where($ZaizAvPFS)->update($A_____A_A);
            unset($ZaitIFS);
            $ZaitIFS=$AAAAA_A_['level'];
            $A____A___=$ZaitIFS;
            $ZaiFS=$A____A___==0;
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=-1;
                $A____A___=$ZaitIFS;
            }
            \app\common\model\bbfxshop\FenxiaoUpgrade::addUpgradeRecord(4,$AAAAA_A_['id'],$A________['level'],$A____A___,$AAAAA_A_['sup_uid']);
            \app\common\model\bbfxshop\Pyramid::allocationUser($AAAAA_A_['id']);
            return __json(1,'操作成功！');
        } else {
            return __json(0,'操作失败！');
        }
        return;
}public static function applyUpgrade($A___AAAAA)
{
        $__xend_args=array($A___AAAAA)+func_get_args();
        $A___AAAAA=$__xend_args[0];
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $A____A_AA=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=User::getInfo($A___AAAAA);
        $A____AA__=$ZaitIFS;
        $ZaiU=empty($A____AA__);
        if ($ZaiU) {
            return __json(0,'用户信息错误');
        }
        $ZaiU=empty($A____AA__['weixin']);
        if ($ZaiU) {
            return __json(0,'填写微信号后再申请');
        }
        unset($ZaitIFS);
        $ZaitIFS=FenxiaoLevel::getLevels();
        $A____AA_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=false;
        $A____AAA_=$ZaitIFS;
        $ZaiFS=$A____AA__['is_distributor']!=1;
        $ZaiFU=(bool)$ZaiFS;
        if (!$ZaiFU) {
            $ZaiFT=$A____AA__['distributor_status']!=1;
            $ZaiFU=(bool)$ZaiFT;
        }
        if ($ZaiFU) {
            unset($ZaitIFS);
            $ZaitIFS=true;
            $A____AAA_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS="普通用户";
            $A____AAAA=$ZaitIFS;
        }
        unset($ZaitIFS);
        $ZaitIFS="";
        $A___A____=$ZaitIFS;
        $ZaizAFS=array();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A___A___A=$ZaitIFS;
        unset($ZaiEc1);
        $ZaiEc1=array();
        foreach($A____AA_A as $A___A__A_=>$A___A__AA){$ZaiEc1[$A___A__A_]=$A___A__AA;};
        $Zai1i=0;
        L16843:
        $ZaiFS=$Zai1i<count($ZaiEc1);
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=array_keys($ZaiEc1);
            $A___A__A_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$A___A__A_[$Zai1i];
            $A___A__A_=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$ZaiEc1[$A___A__A_];
            $A___A__AA=$ZaitIFS;
            if ($A____AAA_) {
                unset($ZaitIFS);
                $ZaitIFS=$A___A__AA;
                $A___A___A=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A___A__AA['title'];
                $A___A____=$ZaitIFS;
                goto L18770;
            }
            $ZaiFS=$A___A__AA['id']==$A____AA__['level'];
            if ($ZaiFS) {
                unset($ZaitIFS);
                $ZaitIFS=true;
                $A____AAA_=$ZaitIFS;
                unset($ZaitIFS);
                $ZaitIFS=$A___A__AA['title'];
                $A____AAAA=$ZaitIFS;
            }
            $Zai1i=$Zai1i+1;
            goto L16843;
        }
        L18770:
        $ZaiU=empty($A___A___A);
        if ($ZaiU) {
            return __json(0,'暂无可申请等级！');
        }
        unset($ZaitIFS);
        $ZaitIFS=FenxiaoLevel::getLevels(1);
        $A____AA_A=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=self::getShenheUpgradeUser($A____AA__['sup_uid'],$A___A___A['id'],0,$A____AA_A);
        $A___A_A__=$ZaitIFS;
        $ZaiU=empty($A___A_A__);
        if ($ZaiU) {
            unset($ZaitIFS);
            $ZaitIFS=User::getInfo(intval($A____A_AA['wu_apply_user']));
            $A___A_A__=$ZaitIFS;
        }
        $ZaiU=empty($A___A_A__);
        if ($ZaiU) {
            return __json(0,'暂无可审核申请权限用户！');
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['uniacid']=UNIACID;
        $ZaizAvPFS['user_id']=$A____AA__['id'];
        $ZaizAvPFS['level']=$A___A___A['id'];
        $ZaizAvPFS['status']=0;
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_log")->where($ZaizAvPFS)->find();
        $A___A_A_A=$ZaitIFS;
        $ZaiFS=!empty($A___A_A_A);
        if ($ZaiFS) {
            return __json(0,'请勿重复申请！');
        }
        unset($ZaitIFS);
        $ZaitIFS=intval($A____A_AA['apply_upgrade_zhitui_user']);
        $A___A_AA_=$ZaitIFS;
        $ZaiFS=$A___A_AA_>0;
        $ZaiFU=(bool)$ZaiFS;
        if ($ZaiFU) {
            $ZaiFT=$A___A___A['id']>0;
            $ZaiFU=(bool)$ZaiFT;
        }
        if ($ZaiFU) {
            $ZaizAvPFS=array();
            $ZaizAvPFS['uniacid']=UNIACID;
            $ZaizAvPFS['sup_uid']=$A____AA__['id'];
            unset($ZaitIFS);
            $ZaitIFS=Db::name("bbfx_user")->where($ZaizAvPFS)->count();
            $A___A_AAA=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=intval($A___A_AAA);
            $A___A_AAA=$ZaitIFS;
            $ZaiFS=$A___A_AAA<$A___A_AA_;
            if(!($ZaiFS))goto L21732;
            $ZaivPFS="申请升级必须推荐" . $A___A_AA_;
            $ZaivPFT=$ZaivPFS . "人才能提交申请！";
            return __json(0,$ZaivPFT);
        }
        L21732:
        $ZaizAFS=array();
        $ZaizAFS["uniacid"]=UNIACID;
        $ZaizAFS["user_id"]=$A____AA__['id'];
        $ZaizAFS["sh_user_id"]=$A___A_A__['id'];
        $ZaizAFS["level"]=$A___A___A['id'];
        $ZaizAFS["createtime"]=time();
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A___AA___=$ZaitIFS;
        $ZaiGiWq=isset($GLOBALS["Ox6070"]);
        if ($ZaiGiWq) {
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox6070"];
            $Ox4215[220]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9250"];
            $Ox9591[220]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=$GLOBALS["Ox9658"];
            $Ox3350[220]=$ZaitIFS;
        } else {
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox4215[220]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox9591[220]=$ZaitIFS;
            unset($ZaitIFS);
            $ZaitIFS=null;
            $Ox3350[220]=$ZaitIFS;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=220;
        $GLOBALS["Ox9250"]="ZaiTex6a";
        $GLOBALS["Ox9658"]="0xT_____1";
        Db::startTrans();
        unset($ZaitIFS);
        $ZaitIFS=Db::name("bbfx_sconnection_upgrade_log")->insertGetId($A___AA___);
        $A___AA__A=$ZaitIFS;
        $ZaizAFS=array();
        $ZaizAFS['id']=$A___A_A__['id'];
        $ZaizAFS['nickname']=$A___A_A__['nickname'];
        $ZaizAFS['realname']=$A___A_A__['realname'];
        $ZaizAFS['avatar']=cdnurl($A___A_A__['avatar']);
        $ZaizAFS['levelname']=$A____AAAA;
        $ZaizAFS['apply_levelname']=$A___A____;
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A___AA_A_=$ZaitIFS;
        $ZaizAFS=array();
        $ZaizAFS['id']=$A____AA__['id'];
        $ZaizAFS['nickname']=$A____AA__['nickname'];
        $ZaizAFS['realname']=$A____AA__['realname'];
        $ZaizAFS['mobile']=$A____AA__['mobile'];
        $ZaizAFS['avatar']=cdnurl($A____AA__['avatar']);
        $ZaizAFS['levelname']=$A____AAAA;
        $ZaizAFS['apply_levelname']=$A___A____;
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A___AA_AA=$ZaitIFS;
        $ZaizAFS=array();
        $ZaizAFS['type']=2;
        $ZaizAFS['itype']=2;
        $ZaizAFS['user_id']=$A___A_A__['id'];
        $ZaizAFS['title']='团队升级通知';
        $ZaizAFS['extend']=$A___AA_AA;
        unset($ZaitIFS);
        $ZaitIFS=$ZaizAFS;
        $A___AAA__=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=\app\common\model\bbfxshop\Notice::send($A___AAA__);
        $A___AAA_A=$ZaitIFS;
        $ZaiFS=$A___AAA_A['code']!=1;
        if ($ZaiFS) {
            $ZaiFS=new \Exception($A___AAA_A['message']);
            $ZaiTex6a=$ZaiFS;
            goto L24780;
        }
        Db::commit();
        goto L25414;
        L24780:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[220];
        $GLOBALS["Ox9250"]=$Ox9591[220];
        $GLOBALS["Ox9658"]=$Ox3350[220];
        $ZaiFS=$ZaiTex6a instanceof \Exception;
        if ($ZaiFS) {
            unset($ZaitIFS);
            $ZaitIFS=$ZaiTex6a;
            $A___AAAA_=$ZaitIFS;
            unset($ZaiTex6a);
            Db::rollback();
            $ZaiRtx6a=__json(0,$A___AAAA_->getMessage());
            $ZaiRtx6ax=1;
        }
        L25414:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[220];
        $GLOBALS["Ox9250"]=$Ox9591[220];
        $GLOBALS["Ox9658"]=$Ox3350[220];
        $ZaiU=isset($ZaiRtx6ax);
        if ($ZaiU) {
            return $ZaiRtx6a;
        }
        $ZaiU=isset($ZaiTrx6a);
        if ($ZaiU) {
            throw $ZaiTrx6a;
        }
        $ZaiU=isset($ZaiTex6a);
        if ($ZaiU) {
            $ZaiTex6ax=1;
            throw $ZaiTex6a;
        }
        $ZaizAvPFS=array();
        $ZaizAvPFS['info']=$A___AA_A_;
        return __json(1,'申请成功！',$ZaizAvPFS);
}public static function getShenheUpgradeUser($A__A__A__,$A__A__A_A,$A__A__AA_=0,$A__A__AAA=[])
{
        $__xend_args=array($A__A__A__,$A__A__A_A,$A__A__AA_,$A__A__AAA)+func_get_args();
        $A__A__A__=$__xend_args[0];
        $A__A__A_A=$__xend_args[1];
        $A__A__AA_=$__xend_args[2];
        $A__A__AAA=$__xend_args[3];
        unset($ZaitIFS);
        $ZaitIFS=self::getSet();
        $A__A_____=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=User::getInfo($A__A__A__);
        $A__A____A=$ZaitIFS;
        $ZaiU=empty($A__A____A);
        if ($ZaiU) {
            return false;
        }
        $ZaiU=empty($A__A__AAA);
        if ($ZaiU) {
            unset($ZaitIFS);
            $ZaitIFS=FenxiaoLevel::getLevels(1);
            $A__A__AAA=$ZaitIFS;
        }
        unset($ZaitIFS);
        $ZaitIFS=$A__A__AAA[$A__A____A['level']]['sort'];
        $A__A___A_=$ZaitIFS;
        unset($ZaitIFS);
        $ZaitIFS=$A__A__AAA[$A__A__A_A]['sort'];
        $A__A___AA=$ZaitIFS;
        $ZaiFS=$A__A_____['layer_upgrade']==1;
        if ($ZaiFS) {
            $ZaiFS=$A__A__AA_>=$A__A___AA;
            $ZaiFU=(bool)$ZaiFS;
            if ($ZaiFU) {
                $ZaiFT=$A__A___A_>=$A__A___AA;
                $ZaiFU=(bool)$ZaiFT;
            }
            if ($ZaiFU) {
                return $A__A____A;
            }
            $ZaioB4=$A__A__AA_;
            $ZaioB5=$A__A__AA_+1;
            unset($ZaitIFS);
            $ZaitIFS=$ZaioB5;
            $A__A__AA_=$ZaitIFS;
        } else {
            $ZaiFS=$A__A___A_>=$A__A___AA;
            if(!($ZaiFS))goto L29313;
            $ZaiFS=$A__A__A_A==0;
            $ZaiFU=(bool)$ZaiFS;
            if (!$ZaiFU) {
                $ZaiFT=$A__A_____['interval_upgrade']==0;
                $ZaiFU=(bool)$ZaiFT;
            }
            $ZaiFY=(bool)$ZaiFU;
            if (!$ZaiFY) {
                $ZaiFV=$A__A_____['interval_upgrade']==1;
                $ZaiFX=(bool)$ZaiFV;
                if ($ZaiFX) {
                    $ZaiFW=$A__A__AA_==1;
                    $ZaiFX=(bool)$ZaiFW;
                }
                $ZaiFY=(bool)$ZaiFX;
            }
            if ($ZaiFY) {
                return $A__A____A;
            }
            $ZaioB5=$A__A__AA_;
            $ZaioB6=$A__A__AA_+1;
            unset($ZaitIFS);
            $ZaitIFS=$ZaioB6;
            $A__A__AA_=$ZaitIFS;
        }
        L29313:
        $ZaiGiWg=self::getShenheUpgradeUser($A__A____A['sup_uid'],$A__A__A_A,$A__A__AA_,$A__A__AAA);
        return $ZaiGiWg;
}
}
