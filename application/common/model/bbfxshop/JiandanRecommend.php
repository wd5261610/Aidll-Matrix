<?php
// decompiled from JiandanRecommend.php.decrypted.php
namespace app\common\model\bbfxshop;use Exception;use think\Model;use think\Db;use app\common\model\bbfxshop\User;use app\common\model\bbfxshop\Fenxiao;use app\common\model\bbfxshop\FenxiaoLevel;
class JiandanRecommend extends Model{
public static function getSet()
{
        $__xend_args=array()+func_get_args();
        global $_W;
        unset($R86tIDI);
        $R86tIDI=$_W['base'];
        $AA__AAAA_A=$R86tIDI;
        if (empty($AA__AAAA_A)) {
            unset($R86tIDI);
            $R86tIDI=\app\common\model\bbfxshop\Common::getConfig(true);
            $AA__AAAA_A=$R86tIDI;
        }
        if (!in_array('jiandan_recommend',(array)$AA__AAAA_A['pay_plugin'])) {
            $R86zADI=array();
            return $R86zADI;
        }
        return ($AA__AAAA_A['jiandan_recommend'] ?? null);
}public static function setReward($AA_A__A___,$AA_A__A__A,$AA_A__A_A_=[])
{
        $__xend_args=array($AA_A__A___,$AA_A__A__A,$AA_A__A_A_)+func_get_args();
        $AA_A__A___=$__xend_args[0];
        $AA_A__A__A=$__xend_args[1];
        $AA_A__A_A_=$__xend_args[2];
        $R86BuEt70=array();
        $R86BuEt70[]=9;
        $R86BuEt70[]=9;
        $R86BuEt70[]=5;
        $R86BuEt70[]=14;
        $R86BuEt70[]=7;
        unset($R86tIDI);
        $R86tIDI=self::getSet();
        $AA__AAAAA_=$R86tIDI;
        $R86DI=$AA__AAAAA_['status']!=1;
        if ($R86DI) {
            return __json(0,'未开启功能');
        }
        $R86U=empty($AA_A__A_A_);
        if ($R86U) {
            unset($R86tIDI);
            $R86tIDI=FenxiaoLevel::getLevels(1);
            $AA_A__A_A_=$R86tIDI;
        }
        $R86GiWq=isset($GLOBALS["Ox6070"]);
        if ($R86GiWq) {
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox6070"];
            $Ox4215[17]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox9250"];
            $Ox9591[17]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=$GLOBALS["Ox9658"];
            $Ox3350[17]=$R86tIDI;
        } else {
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox4215[17]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox9591[17]=$R86tIDI;
            unset($R86tIDI);
            $R86tIDI=null;
            $Ox3350[17]=$R86tIDI;
        }
        $Ox5140=1;
        $GLOBALS["Ox6070"]=17;
        $GLOBALS["Ox9250"]="R86Texh";
        $GLOBALS["Ox9658"]="0xT_____0";
        unset($R86tIDI);
        $R86tIDI=User::getInfo($AA_A__A___['user_id']);
        $AA__AAAAAA=$R86tIDI;
        $R86U=empty($AA__AAAAAA);
        if ($R86U) {
            $R86DI=new \Exception('直推用户信息错误');
            $R86Texh=$R86DI;
            goto L5958;
        }
        unset($R86tIDI);
        $R86tIDI=User::getInfo($AA__AAAAAA['sup_uid']);
        $AA_A______=$R86tIDI;
        $R86OiRy17=2761;
        $R86DI=!empty($AA_A______);
        $R86DK=(bool)$R86DI;
        if ($R86DK) {
            $R86DJ=$AA_A______['is_distributor']==1;
            $R86DK=(bool)$R86DJ;
        }
        $R86DM=(bool)$R86DK;
        if ($R86DM) {
            $R86DL=$AA_A______['distributor_status']==1;
            $R86DM=(bool)$R86DL;
        }
        if ($R86DM) {
            $R86OiRy17=$R86BuEt70[1]*$R86BuEt70[2];
        }
        $R86DI=4*10;
        $R86DJ=$R86DI+5;
        $R86DK=$R86OiRy17==$R86DJ;
        if(!($R86DK))goto L6559;
        unset($R86tIDI);
        $R86tIDI=intval($AA_A__A_A_[$AA__AAAAAA['level']]['sort']);
        $AA_A_____A=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=intval($AA_A__A_A_[$AA_A______['level']]['sort']);
        $AA_A____A_=$R86tIDI;
        unset($R86tIDI);
        $R86tIDI=round($AA_A__A_A_[$AA_A______['level']]['jiandan_recommend_reward'],2);
        $AA_A____AA=$R86tIDI;
        $R86vPDI=$AA_A____AA/100;
        $R86vPDJ=$R86vPDI*$AA_A__A___['money'];
        unset($R86tIDK);
        $R86tIDK=round($R86vPDJ,2);
        unset($R86tIDI);
        $R86tIDI=$R86tIDK;
        $AA_A___A__=$R86tIDI;
        $R86DI=$AA_A___A__>0;
        if(!($R86DI))goto L6559;
        $R86zADI=array();
        $R86zADI["uniacid"]=UNIACID;
        $R86zADI["user_id"]=$AA_A______['id'];
        $R86zADI["order_id"]=$AA_A__A__A['order_id'];
        $R86zADI["og_id"]=$AA_A__A__A['id'];
        $R86zADI["goods_id"]=$AA_A__A__A['goods_id'];
        $R86zADI["xd_uid"]=$AA_A__A__A['user_id'];
        $R86zADI["money"]=$AA_A___A__;
        $R86zADI["type"]=52;
        $R86zADI["level"]=$AA_A______['level'];
        $R86zADI["extend"]=$AA_A__A___['id'];
        $R86zADI["is_daozhang"]=0;
        $R86zADI["createtime"]=time();
        unset($R86tIDI);
        $R86tIDI=$R86zADI;
        $AA_A___A_A=$R86tIDI;
        $R86zAvPDI=array();
        $R86zAvPDI['uniacid']=$AA_A___A_A['uniacid'];
        $R86zAvPDI['order_id']=$AA_A___A_A['order_id'];
        $R86zAvPDI['og_id']=$AA_A___A_A['og_id'];
        $R86zAvPDI['type']=$AA_A___A_A['type'];
        $R86zAvPDI['extend']=$AA_A___A_A['extend'];
        unset($R86tIDI);
        $R86tIDI=Fenxiao::is_existenceCommission1($R86zAvPDI);
        $AA_A___AA_=$R86tIDI;
        $R86U=empty($AA_A___AA_);
        if(!($R86U))goto L6559;
        Db::name("bbfx_fenxiao_order")->insert($AA_A___A_A);
        goto L6559;
        L5958:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[17];
        $GLOBALS["Ox9250"]=$Ox9591[17];
        $GLOBALS["Ox9658"]=$Ox3350[17];
        $R86DI=$R86Texh instanceof \Exception;
        if ($R86DI) {
            unset($R86tIDI);
            $R86tIDI=$R86Texh;
            $AA_A___AAA=$R86tIDI;
            unset($R86Texh);
            $R86Rtxh=__json(0,$AA_A___AAA->getMessage());
            $R86Rtxhx=1;
        }
        L6559:
        unset($Ox5140);
        $GLOBALS["Ox6070"]=$Ox4215[17];
        $GLOBALS["Ox9250"]=$Ox9591[17];
        $GLOBALS["Ox9658"]=$Ox3350[17];
        $R86U=isset($R86Rtxhx);
        if ($R86U) {
            return $R86Rtxh;
        }
        $R86U=isset($R86Trxh);
        if ($R86U) {
            throw $R86Trxh;
        }
        $R86U=isset($R86Texh);
        if ($R86U) {
            $R86Texhx=1;
            throw $R86Texh;
        }
        return __json(1,'操作成功');
}
}
