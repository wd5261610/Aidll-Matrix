<?php
// decompiled from Common.php.decrypted.php
namespace app\common\model\bbfxshop;$LcyBuEt136=array();$LcyBuEt136[]=8;$LcyBuEt136[]=13;$LcyBuEt136[]=13;$LcyBuEt136[]=16;$LcyBuEt136[]=10;use think\Model;use think\Db;use think\Cache;
class Common extends Model{
public static function initConfig()
{
        global $_W;
        unset($LcytII6);
        $LcytII6=UNIACID;
        $AA__AA_=$LcytII6;
        unset($LcytII6);
        $LcytII6=self::getConfig(true);
        $AA__AAA=$LcytII6;
        unset($LcytII6);
        $LcytII6=self::check();
        $AA_A___=$LcytII6;
        $LcyI6=$AA__AA_<=0;
        $LcyI7=(bool)$LcyI6;
        if (!$LcyI7) {
            $LcyI7=(bool)empty($AA__AAA);
        }
        if (!($LcyI7)) {
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['base']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['fenxiao']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['return']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['scoreshop']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['transfer_account']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['agent']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['platform']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $_W['double_track']=$LcytII6;
        } else {
            unset($LcytII6);
            $LcytII6=$AA__AAA;
            $_W['base']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['fenxiao'];
            $_W['fenxiao']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['platform'];
            $_W['platform']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['return'];
            $_W['return']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['scoreshop'];
            $_W['scoreshop']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['transfer_account'];
            $_W['transfer_account']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['agent'];
            $_W['agent']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAA['double_track'];
            $_W['double_track']=$LcytII6;
        }
}public static function getConfig($AAAAAAAA=false,$A________=0)
{
        $LcyBuEt138=array();
        $LcyBuEt138[]=2;
        $LcyBuEt138[]=16;
        $LcyBuEt138[]=6;
        $LcyBuEt138[]=4;
        $LcyBuEt138[]=3;
        if (empty($A________)) {
            unset($LcytII6);
            $LcytII6=UNIACID;
            $A________=$LcytII6;
        }
        $LcyI6=$A________<=0;
        if ($LcyI6) {
            $LcyzAI6=array();
            return $LcyzAI6;
        }
        unset($LcytII6);
        $LcytII6=Db::name("platform")->where("id",UNIACID)->find();
        $AA_A__A=$LcytII6;
        if (empty($AA_A__A)) {
            __error("平台信息错误");
        }
        $LcyvPI6="bbfx_set_" . $A________;
        unset($LcytII7);
        $LcytII7=Cache::get($LcyvPI6);
        $AA_A_A_=$LcytII7;
        if (empty($AA_A_A_)) {
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_base")->where($LcyzAvPI6)->find();
            $AA_A_A_=$LcytII6;
            if (empty($AA_A_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_base")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_base")->where($LcyzAvPI6)->find();
                $AA_A_A_=$LcytII6;
            }
            if (empty($AA_A_A_['wxapp_login'])) {
                $LcyzAI6=array();
                $LcyzAI6[]='0';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['wxapp_login']=$LcytII6;
                goto Lcyxo;
            }
            unset($LcytII6);
            $LcytII6="explode";
            $A_______A=$LcytII6;
            $LcyeFI6=$A_______A(',',$AA_A_A_['wxapp_login']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $AA_A_A_['wxapp_login']=$LcytII6;
            Lcyxo:
            if (empty($AA_A_A_['h5_login'])) {
                $LcyzAI6=array();
                $LcyzAI6[]='1';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['h5_login']=$LcytII6;
                goto Lcyxq;
            }
            unset($LcytII6);
            $LcytII6="explode";
            $A______A_=$LcytII6;
            $LcyeFI6=$A______A_(',',$AA_A_A_['h5_login']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $AA_A_A_['h5_login']=$LcytII6;
            Lcyxq:
            if (empty($AA_A_A_['app_login'])) {
                $LcyzAI6=array();
                $LcyzAI6[]='1';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['app_login']=$LcytII6;
                goto Lcyxs;
            }
            unset($LcytII6);
            $LcytII6="explode";
            $A______AA=$LcytII6;
            $LcyeFI6=$A______AA(',',$AA_A_A_['app_login']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $AA_A_A_['app_login']=$LcytII6;
            Lcyxs:
            $LcyI6=!empty($AA_A_A_['backend_notice']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AA_A_A_['backend_notice']);
                $AA_A_A_['backend_notice']=$LcytII6;
            }
            if (empty($AA_A_A_['backend_notice'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['backend_notice']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($AA_A_A_['backend_notice_image']);
            $AA_A_A_['backend_notice_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['texts']);
            $AA_A_AA=$LcytII6;
            if ($AA_A_AA['balance']) {
                $LcyvPI6=$AA_A_AA['balance'];
                goto Lcyxy;
            }
            $LcyvPI6="余额";
            Lcyxy:
            if ($AA_A_AA['score']) {
                $LcyvPI7=$AA_A_AA['score'];
                goto Lcyx11;
            }
            $LcyvPI7="积分";
            Lcyx11:
            if ($AA_A_AA['balance_unit']) {
                $LcyvPI8=$AA_A_AA['balance_unit'];
                goto Lcyx13;
            }
            $LcyvPI8="元";
            Lcyx13:
            if ($AA_A_AA['score_unit']) {
                $LcyvPI9=$AA_A_AA['score_unit'];
                goto Lcyx15;
            }
            $LcyvPI9="积分";
            Lcyx15:
            if ($AA_A_AA['article']) {
                $LcyvPIA=$AA_A_AA['article'];
                goto Lcyx17;
            }
            $LcyvPIA="文章列表";
            Lcyx17:
            if ($AA_A_AA['video']) {
                $LcyvPIB=$AA_A_AA['video'];
                goto Lcyx19;
            }
            $LcyvPIB="视频列表";
            Lcyx19:
            if ($AA_A_AA['goods_detail_buy_btn']) {
                $LcyvPIC=$AA_A_AA['goods_detail_buy_btn'];
                goto Lcyx1b;
            }
            $LcyvPIC="立即购买";
            Lcyx1b:
            if ($AA_A_AA['activity_page_title']) {
                $LcyvPID=$AA_A_AA['activity_page_title'];
                goto Lcyx1d;
            }
            $LcyvPID="公共活动列表";
            Lcyx1d:
            if ($AA_A_AA['form_submit_btn']) {
                $LcyvPIE=$AA_A_AA['form_submit_btn'];
                goto Lcyx1f;
            }
            $LcyvPIE="提交表单";
            Lcyx1f:
            if ($AA_A_AA['weixin_pay']) {
                $LcyvPIF=$AA_A_AA['weixin_pay'];
                goto Lcyx1h;
            }
            $LcyvPIF="微信支付";
            Lcyx1h:
            if ($AA_A_AA['alipay_pay']) {
                $LcyvPIG=$AA_A_AA['alipay_pay'];
                goto Lcyx1j;
            }
            $LcyvPIG="支付宝支付";
            Lcyx1j:
            if ($AA_A_AA['cash_pay']) {
                $LcyvPIH=$AA_A_AA['cash_pay'];
                goto Lcyx1l;
            }
            $LcyvPIH="线下支付";
            Lcyx1l:
            if ($AA_A_AA['score_pay']) {
                $LcyvPII=$AA_A_AA['score_pay'];
                goto Lcyx1n;
            }
            $LcyvPII="积分支付";
            Lcyx1n:
            if ($AA_A_AA['balance_pay']) {
                $LcyvPIJ=$AA_A_AA['balance_pay'];
                goto Lcyx1p;
            }
            $LcyvPIJ="余额支付";
            Lcyx1p:
            $LcyzAI6=array();
            $LcyzAI6["balance"]=$LcyvPI6;
            $LcyzAI6["score"]=$LcyvPI7;
            $LcyzAI6["balance_unit"]=$LcyvPI8;
            $LcyzAI6["score_unit"]=$LcyvPI9;
            $LcyzAI6["article"]=$LcyvPIA;
            $LcyzAI6["video"]=$LcyvPIB;
            $LcyzAI6["goods_detail_buy_btn"]=$LcyvPIC;
            $LcyzAI6["activity_page_title"]=$LcyvPID;
            $LcyzAI6["form_submit_btn"]=$LcyvPIE;
            $LcyzAI6["weixin_pay"]=$LcyvPIF;
            $LcyzAI6["alipay_pay"]=$LcyvPIG;
            $LcyzAI6["cash_pay"]=$LcyvPIH;
            $LcyzAI6["score_pay"]=$LcyvPII;
            $LcyzAI6["balance_pay"]=$LcyvPIJ;
            unset($LcytIIK);
            $LcytIIK=$LcyzAI6;
            unset($LcytII6);
            $LcytII6=$LcytIIK;
            $AA_A_A_['texts']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['store']);
            $AA_AA__=$LcytII6;
            if (empty($AA_AA__)) {
                $LcyzAI6=array();
                $LcyzAI6['home_select']=0;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_AA__;
            $AA_A_A_['store']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['withdrawal'];
            $AA_AA_A=$LcytII6;
            $LcyI6=!empty($AA_AA_A);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AA_AA_A);
                $AA_AA_A=$LcytII6;
                goto Lcyx1t;
            }
            $LcyzAvPI6=array();
            $LcyzAvPI7=array();
            $LcyzAvPI8=array();
            $LcyzAvPI9=array();
            $LcyzAvPIA=array();
            $LcyzAvPIB=array();
            $LcyzAIC=array();
            $LcyzAIC['balance']=0;
            $LcyzAIC['score']=0;
            $LcyzAIC['balance_integer']=0;
            $LcyzAIC['score_integer']=0;
            $LcyzAIC['max_balance']=0;
            $LcyzAIC['min_balance']=0;
            $LcyzAIC['balance_service_charge']=0;
            $LcyzAIC['balance_fixed_service_charge']=0;
            $LcyzAIC['max_score']=0;
            $LcyzAIC['min_score']=0;
            $LcyzAIC['score_service_charge']=0;
            $LcyzAIC['score_fixed_service_charge']=0;
            $LcyzAIC['bank']='';
            $LcyzAIC['score_bank']='';
            $LcyzAIC['score_withdrawal_balance_check']=0;
            $LcyzAIC['score_type']=$LcyzAvPI6;
            $LcyzAIC['balance_type']=$LcyzAvPI7;
            $LcyzAIC['tx_date_limit']=0;
            $LcyzAIC['tx_date_type']=1;
            $LcyzAIC['tx_day']=$LcyzAvPI8;
            $LcyzAIC['tx_week']=$LcyzAvPI9;
            $LcyzAIC['score_tx_date_limit']=0;
            $LcyzAIC['score_tx_date_type']=1;
            $LcyzAIC['score_tx_day']=$LcyzAvPIA;
            $LcyzAIC['score_tx_week']=$LcyzAvPIB;
            $LcyzAIC['balance_wx_check']=0;
            $LcyzAIC['balance_wx_check_min']='';
            $LcyzAIC['balance_wx_check_max']='';
            $LcyzAIC['score_wx_check']=0;
            $LcyzAIC['score_wx_check_min']='';
            $LcyzAIC['score_wx_check_max']='';
            unset($LcytII6);
            $LcytII6=$LcyzAIC;
            $AA_AA_A=$LcytII6;
            Lcyx1t:
            if (is_null($AA_AA_A['withdrawal_score_ratio'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AA_AA_A['withdrawal_score_ratio']=$LcytII6;
            }
            if (is_null($AA_AA_A['balance_integer'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['balance_integer']=$LcytII6;
            }
            if (is_null($AA_AA_A['balance_fixed_service_charge'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AA_AA_A['balance_fixed_service_charge']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_integer'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['score_integer']=$LcytII6;
            }
            if (is_null($AA_AA_A['tx_date_limit'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['tx_date_limit']=$LcytII6;
            }
            if (is_null($AA_AA_A['tx_date_type'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AA_AA_A['tx_date_type']=$LcytII6;
            }
            if (is_null($AA_AA_A['tx_day'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_A['tx_date']=$LcytII6;
            }
            if (is_null($AA_AA_A['tx_week'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_A['tx_week']=$LcytII6;
            }
            if (is_null($AA_AA_A['score'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['score']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_fixed_service_charge'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['score_fixed_service_charge']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_type'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_A['score_type']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_tx_date_limit'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['score_tx_date_limit']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_tx_date_type'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AA_AA_A['score_tx_date_type']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_tx_day'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_A['score_tx_date']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_tx_week'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_A['score_tx_week']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_bank'])) {
                unset($LcytII6);
                $LcytII6='';
                $AA_AA_A['score_bank']=$LcytII6;
            }
            if (is_null($AA_AA_A['balance_wx_check'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['balance_wx_check']=$LcytII6;
            }
            if (is_null($AA_AA_A['balance_wx_check_min'])) {
                unset($LcytII6);
                $LcytII6='';
                $AA_AA_A['balance_wx_check_min']=$LcytII6;
            }
            if (is_null($AA_AA_A['balance_wx_check_max'])) {
                unset($LcytII6);
                $LcytII6='';
                $AA_AA_A['balance_wx_check_max']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_wx_check'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AA_A['score_wx_check']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_wx_check_min'])) {
                unset($LcytII6);
                $LcytII6='';
                $AA_AA_A['score_wx_check_min']=$LcytII6;
            }
            if (is_null($AA_AA_A['score_wx_check_max'])) {
                unset($LcytII6);
                $LcytII6='';
                $AA_AA_A['score_wx_check_max']=$LcytII6;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_AAA_=$LcytII6;
            $LcyI6=!empty($AA_AA_A['score_type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A_____A__=$LcytII6;
                $LcyeFI6=$A_____A__(1,$AA_AA_A['score_type']);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['balance']) {
                        $LcyvPI6=$AA_A_A_['texts']['balance'];
                        goto Lcyx39;
                    }
                    $LcyvPI6="余额";
                    Lcyx39:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='1';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $AA_AAA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_____A_A=$LcytII6;
                $LcyeFI6=$A_____A_A(2,$AA_AA_A['score_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_____AA_=$LcytII6;
                $LcyeFI6=$A_____AA_(3,$AA_AA_A['score_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_____AAA=$LcytII6;
                $LcyeFI6=$A_____AAA(4,$AA_AA_A['score_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A____A___=$LcytII6;
                $LcyeFI6=$A____A___(5,$AA_AA_A['score_type']);
                if($LcyeFI6)goto LcyeWjgx3i;
                goto Lcyx35;
                LcyeWjgx3i:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AAA_[]=$LcytII6;
            }
            Lcyx35:
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_AAAA=$LcytII6;
            $LcyI6=!empty($AA_AA_A['balance_type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A____A__A=$LcytII6;
                $LcyeFI6=$A____A__A(1,$AA_AA_A['balance_type']);
                unset($LcytII6);
                $LcytII6="in_array";
                $A____A_A_=$LcytII6;
                $LcyeFI6=$A____A_A_(2,$AA_AA_A['balance_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAAA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A____A_AA=$LcytII6;
                $LcyeFI6=$A____A_AA(3,$AA_AA_A['balance_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAAA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A____AA__=$LcytII6;
                $LcyeFI6=$A____AA__(4,$AA_AA_A['balance_type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA_AAAA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A____AA_A=$LcytII6;
                $LcyeFI6=$A____AA_A(5,$AA_AA_A['balance_type']);
                if($LcyeFI6)goto LcyeWjgx3u;
                goto Lcyx3j;
                LcyeWjgx3u:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AAAA[]=$LcytII6;
            }
            Lcyx3j:
            unset($LcytII6);
            $LcytII6=$AA_AAA_;
            $AA_AA_A['score_withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_AAAA;
            $AA_AA_A['balance_withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_AA_A;
            $AA_A_A_['withdrawal']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['printer'];
            $AAA____=$LcytII6;
            $LcyI6=!empty($AAA____);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA____);
                $AAA____=$LcytII6;
                goto Lcyx3v;
            }
            $LcyzAI6=array();
            $LcyzAI6['printer_id']=0;
            $LcyzAI6['printer_type']=2;
            $LcyzAI6['status']=0;
            $LcyzAI6['show_delivery']=1;
            $LcyzAI6['show_intact_mobile']=0;
            $LcyzAI6['note']='公众号：xxx';
            $LcyzAI6['qrcode']='';
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAA____=$LcytII6;
            Lcyx3v:
            if (is_null($AAA____['show_delivery'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA____['show_delivery']=$LcytII6;
            }
            if (is_null($AAA____['show_intact_mobile'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AAA____['show_intact_mobile']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA____;
            $AA_A_A_['printer']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['sms'];
            $AAA___A=$LcytII6;
            $LcyI6=!empty($AAA___A);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA___A);
                $AAA___A=$LcytII6;
            }
            if (empty($AAA___A)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA___A=$LcytII6;
            }
            if (empty($AAA___A['aliyun_accesskeyid'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_accesskeyid']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_accesskeysecret'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_accesskeysecret']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_signame'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_signame']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_templatecode'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_templatecode']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_withdrawal_admin_templatecode'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_withdrawal_admin_templatecode']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_withdrawal_user_templatecode'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_withdrawal_user_templatecode']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_withdrawal_admin_variable'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA___A['aliyun_withdrawal_admin_variable']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_withdrawal_user_variable'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA___A['aliyun_withdrawal_user_variable']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_neworder_admin_templatecode'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_neworder_admin_templatecode']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_delivery_user_templatecode'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA___A['aliyun_delivery_user_templatecode']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_neworder_admin_variable'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA___A['aliyun_neworder_admin_variable']=$LcytII6;
            }
            if (empty($AAA___A['aliyun_delivery_user_variable'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA___A['aliyun_delivery_user_variable']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA___A;
            $AA_A_A_['sms']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['orderset'];
            $AAA__A_=$LcytII6;
            $LcyI6=!empty($AAA__A_);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA__A_);
                $AAA__A_=$LcytII6;
            }
            if (empty($AAA__A_)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__A_=$LcytII6;
            }
            if (is_null($AAA__A_['auto_delivery'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA__A_['auto_delivery']=$LcytII6;
            }
            if (is_null($AAA__A_['after_sales_day'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA__A_['after_sales_day']=$LcytII6;
            }
            if (is_null($AAA__A_['auto_close'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA__A_['auto_close']=$LcytII6;
            }
            if (is_null($AAA__A_['is_coupon'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA__A_['is_coupon']=$LcytII6;
            }
            if (is_null($AAA__A_['is_refund'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AAA__A_['is_refund']=$LcytII6;
            }
            if (is_null($AAA__A_['allow_refund_status'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__A_['allow_refund_status']=$LcytII6;
            }
            if (is_null($AAA__A_['upload_shipping_info'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA__A_['upload_shipping_info']=$LcytII6;
            }
            if (is_null($AAA__A_['auto_close_duration_type'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AAA__A_['auto_close_duration_type']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA__A_;
            $AA_A_A_['orderset']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['goodsset'];
            $AAA__AA=$LcytII6;
            $LcyI6=!empty($AAA__AA);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA__AA);
                $AAA__AA=$LcytII6;
            }
            if (empty($AAA__AA)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__AA=$LcytII6;
            }
            if (is_null($AAA__AA['show_stock'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA__AA['show_stock']=$LcytII6;
            }
            if (is_null($AAA__AA['show_salesvolume'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA__AA['show_salesvolume']=$LcytII6;
            }
            if (is_null($AAA__AA['goods_comment'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AAA__AA['goods_comment']=$LcytII6;
            }
            if (is_null($AAA__AA['sellout_icon'])) {
                unset($LcytII6);
                $LcytII6="";
                $AAA__AA['sellout_icon']=$LcytII6;
            }
            if (is_null($AAA__AA['yuyue_time_period'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__AA['yuyue_time_period']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($AAA__AA['sellout_icon']);
            $AAA__AA['sellout_icon']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAA__AA;
            $AA_A_A_['goodsset']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['recharge'];
            $AAA_A__=$LcytII6;
            $LcyI6=!empty($AAA_A__);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA_A__);
                $AAA_A__=$LcytII6;
            }
            if (empty($AAA_A__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI7[]=10;
                $LcyzAvPI7[]=20;
                $LcyzAvPI7[]=50;
                $LcyzAvPI7[]=100;
                $LcyzAvPI7[]=500;
                $LcyzAvPI7[]=1000;
                $LcyzAvPI7[]=2000;
                $LcyzAvPI7[]=3000;
                $LcyzAvPI7[]=5000;
                $LcyzAvPI7[]=10000;
                $LcyzAI8=array();
                $LcyzAI8['mode_type']=$LcyzAvPI6;
                $LcyzAI8['zfb']='';
                $LcyzAI8['zfbrealname']='';
                $LcyzAI8['bankcard']='';
                $LcyzAI8['bankname']='';
                $LcyzAI8['bankopen']='';
                $LcyzAI8['bankrealname']='';
                $LcyzAI8['zfb_skqrcode']='';
                $LcyzAI8['wx_skqrcode']='';
                $LcyzAI8['xn_skqrcode']='';
                $LcyzAI8['szr_skqrcode']='';
                $LcyzAI8['ysf_skqrcode']='';
                $LcyzAI8['cb_pay_skqrcode']='';
                $LcyzAI8['jd_pay_skqrcode']='';
                $LcyzAI8['eb_pay_skqrcode']='';
                $LcyzAI8['ddb_pay_skqrcode']='';
                $LcyzAI8['min_pay_skqrcode']='';
                $LcyzAI8['money_list']=$LcyzAvPI7;
                $LcyzAI8['min']=10;
                $LcyzAI8['max']=10000;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $AAA_A__=$LcytII6;
            }
            if (is_null($AAA_A__['mode'])) {
                unset($LcytII6);
                $LcytII6=1;
                $AAA_A__['mode']=$LcytII6;
            }
            if (is_null($AAA_A__['min'])) {
                unset($LcytII6);
                $LcytII6=10;
                $AAA_A__['min']=$LcytII6;
            }
            if (is_null($AAA_A__['max'])) {
                unset($LcytII6);
                $LcytII6=10000;
                $AAA_A__['max']=$LcytII6;
            }
            if (is_null($AAA_A__['tips'])) {
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['tips']=$LcytII6;
            }
            if (is_null($AAA_A__['mode_type'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_A__['mode_type']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['zfb_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['wx_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['xn_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['szr_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['ysf_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['cb_pay_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['jd_pay_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['eb_pay_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['ddb_pay_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['min_pay_skqrcode']=$LcytII6;
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['other_pay_skqrcode']=$LcytII6;
            }
            if (is_null($AAA_A__['other_pay_skqrcode'])) {
                unset($LcytII6);
                $LcytII6='';
                $AAA_A__['other_pay_skqrcode']=$LcytII6;
            }
            if (is_null($AAA_A__['money_list'])) {
                $LcyzAI6=array();
                $LcyzAI6[]=10;
                $LcyzAI6[]=20;
                $LcyzAI6[]=50;
                $LcyzAI6[]=100;
                $LcyzAI6[]=500;
                $LcyzAI6[]=1000;
                $LcyzAI6[]=2000;
                $LcyzAI6[]=3000;
                $LcyzAI6[]=5000;
                $LcyzAI6[]=10000;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_A__['money_list']=$LcytII6;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAA_A_A=$LcytII6;
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($AAA_A__['money_list'] as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyx6e:
            unset($LcytII6);
            $LcytII6="count";
            $A____AAAA=$LcytII6;
            $LcyeFI6=$A____AAAA($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A___A____=$LcytII6;
                $LcyeFI6=$A___A____($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                unset($LcytII6);
                $LcytII6="round";
                $A____AAA_=$LcytII6;
                $LcyeFI6=$A____AAA_($AAA_AAA,2);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAAA___=$LcytII6;
                if ($AAAA___>0) {
                    unset($LcytII6);
                    $LcytII6=$AAAA___;
                    $AAA_A_A[]=$LcytII6;
                }
                $Lcy1i=$Lcy1i+1;
                goto Lcyx6e;
            }
            unset($LcytII6);
            $LcytII6=$AAA_A_A;
            $AAA_A__['money_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['zfb_skqrcode']);
            $AAA_A__['zfb_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['wx_skqrcode']);
            $AAA_A__['wx_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['xn_skqrcode']);
            $AAA_A__['xn_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['szr_skqrcode']);
            $AAA_A__['szr_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['ysf_skqrcode']);
            $AAA_A__['ysf_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['cb_pay_skqrcode']);
            $AAA_A__['cb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['jd_pay_skqrcode']);
            $AAA_A__['jd_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['eb_pay_skqrcode']);
            $AAA_A__['eb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['ddb_pay_skqrcode']);
            $AAA_A__['ddb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['min_pay_skqrcode']);
            $AAA_A__['min_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_A__['other_pay_skqrcode']);
            $AAA_A__['other_pay_skqrcode']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAAA__A=$LcytII6;
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A___A=$LcytII6;
            $LcyeFI6=$A___A___A(1,$AAA_A__['mode_type']);
            $LcyI7=(bool)$LcyeFI6;
            if ($LcyI7) {
                $LcyI6=$AA_A_A_['is_wxpay']==1;
                $LcyI7=(bool)$LcyI6;
            }
            if ($LcyI7) {
                $LcyzAI6=array();
                $LcyzAI6['title']='微信在线充值';
                $LcyzAI6['mode']=1;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A__A_=$LcytII6;
            $LcyeFI6=$A___A__A_(14,$AAA_A__['mode_type']);
            $LcyI7=(bool)$LcyeFI6;
            if ($LcyI7) {
                $LcyI6=$AA_A_A_['is_alipay']==1;
                $LcyI7=(bool)$LcyI6;
            }
            if ($LcyI7) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝在线充值';
                $LcyzAI6['mode']=14;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A__AA=$LcytII6;
            $LcyeFI6=$A___A__AA(2,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='银行卡转账';
                $LcyzAI6['mode']=2;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A_A__=$LcytII6;
            $LcyeFI6=$A___A_A__(3,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝转账';
                $LcyzAI6['mode']=3;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A_A_A=$LcytII6;
            $LcyeFI6=$A___A_A_A(4,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='微信收款码';
                $LcyzAI6['mode']=4;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A_AA_=$LcytII6;
            $LcyeFI6=$A___A_AA_(5,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝收款码';
                $LcyzAI6['mode']=5;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___A_AAA=$LcytII6;
            $LcyeFI6=$A___A_AAA(6,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='虚拟币';
                $LcyzAI6['mode']=6;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AA___=$LcytII6;
            $LcyeFI6=$A___AA___(7,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='数字人民币';
                $LcyzAI6['mode']=7;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AA__A=$LcytII6;
            $LcyeFI6=$A___AA__A(8,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='云闪付';
                $LcyzAI6['mode']=8;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AA_A_=$LcytII6;
            $LcyeFI6=$A___AA_A_(9,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='CB Pay';
                $LcyzAI6['mode']=9;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AA_AA=$LcytII6;
            $LcyeFI6=$A___AA_AA(10,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='JD Pay';
                $LcyzAI6['mode']=10;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AAA__=$LcytII6;
            $LcyeFI6=$A___AAA__(11,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='EB Pay';
                $LcyzAI6['mode']=11;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AAA_A=$LcytII6;
            $LcyeFI6=$A___AAA_A(12,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='DDB Pay';
                $LcyzAI6['mode']=12;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AAAA_=$LcytII6;
            $LcyeFI6=$A___AAAA_(13,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='MIN Pay';
                $LcyzAI6['mode']=13;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A___AAAAA=$LcytII6;
            $LcyeFI6=$A___AAAAA(999,$AAA_A__['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='其他';
                $LcyzAI6['mode']=999;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA__A;
            $AA_A_A_['recharge_mode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAA_A__;
            $AA_A_A_['recharge']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A_A_['recharge_score'];
            $AAAA_A_=$LcytII6;
            $LcyI6=!empty($AAAA_A_);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAAA_A_);
                $AAAA_A_=$LcytII6;
            }
            if (empty($AAAA_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI7[]=10;
                $LcyzAvPI7[]=20;
                $LcyzAvPI7[]=50;
                $LcyzAvPI7[]=100;
                $LcyzAvPI7[]=500;
                $LcyzAvPI7[]=1000;
                $LcyzAvPI7[]=2000;
                $LcyzAvPI7[]=3000;
                $LcyzAvPI7[]=5000;
                $LcyzAvPI7[]=10000;
                $LcyzAI8=array();
                $LcyzAI8['mode_type']=$LcyzAvPI6;
                $LcyzAI8['zfb']='';
                $LcyzAI8['zfbrealname']='';
                $LcyzAI8['bankcard']='';
                $LcyzAI8['bankname']='';
                $LcyzAI8['bankopen']='';
                $LcyzAI8['bankrealname']='';
                $LcyzAI8['zfb_skqrcode']='';
                $LcyzAI8['wx_skqrcode']='';
                $LcyzAI8['xn_skqrcode']='';
                $LcyzAI8['szr_skqrcode']='';
                $LcyzAI8['ysf_skqrcode']='';
                $LcyzAI8['cb_pay_skqrcode']='';
                $LcyzAI8['jd_pay_skqrcode']='';
                $LcyzAI8['eb_pay_skqrcode']='';
                $LcyzAI8['ddb_pay_skqrcode']='';
                $LcyzAI8['min_pay_skqrcode']='';
                $LcyzAI8['other_pay_skqrcode']='';
                $LcyzAI8['money_list']=$LcyzAvPI7;
                $LcyzAI8['min']=10;
                $LcyzAI8['max']=10000;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $AAAA_A_=$LcytII6;
            }
            if (is_null($AAAA_A_['other_pay_skqrcode'])) {
                unset($LcytII6);
                $LcytII6='';
                $AAAA_A_['other_pay_skqrcode']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['zfb_skqrcode']);
            $AAAA_A_['zfb_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['wx_skqrcode']);
            $AAAA_A_['wx_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['xn_skqrcode']);
            $AAAA_A_['xn_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['szr_skqrcode']);
            $AAAA_A_['szr_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['ysf_skqrcode']);
            $AAAA_A_['ysf_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['cb_pay_skqrcode']);
            $AAAA_A_['cb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['jd_pay_skqrcode']);
            $AAAA_A_['jd_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['eb_pay_skqrcode']);
            $AAAA_A_['eb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['ddb_pay_skqrcode']);
            $AAAA_A_['ddb_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['min_pay_skqrcode']);
            $AAAA_A_['min_pay_skqrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA_A_['other_pay_skqrcode']);
            $AAAA_A_['other_pay_skqrcode']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAAA_AA=$LcytII6;
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_____=$LcytII6;
            $LcyeFI6=$A__A_____(1,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='微信在线充值';
                $LcyzAI6['mode']=1;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A____A=$LcytII6;
            $LcyeFI6=$A__A____A(14,$AAA_A__['mode_type']);
            $LcyI7=(bool)$LcyeFI6;
            if ($LcyI7) {
                $LcyI6=$AA_A_A_['is_alipay']==1;
                $LcyI7=(bool)$LcyI6;
            }
            if ($LcyI7) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝在线充值';
                $LcyzAI6['mode']=14;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA__A[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A___A_=$LcytII6;
            $LcyeFI6=$A__A___A_(2,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='银行卡转账';
                $LcyzAI6['mode']=2;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A___AA=$LcytII6;
            $LcyeFI6=$A__A___AA(3,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝转账';
                $LcyzAI6['mode']=3;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A__A__=$LcytII6;
            $LcyeFI6=$A__A__A__(4,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='微信收款码';
                $LcyzAI6['mode']=4;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A__A_A=$LcytII6;
            $LcyeFI6=$A__A__A_A(5,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='支付宝收款码';
                $LcyzAI6['mode']=5;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A__AA_=$LcytII6;
            $LcyeFI6=$A__A__AA_(6,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='虚拟币';
                $LcyzAI6['mode']=6;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A__AAA=$LcytII6;
            $LcyeFI6=$A__A__AAA(7,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='数字人民币';
                $LcyzAI6['mode']=7;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_A___=$LcytII6;
            $LcyeFI6=$A__A_A___(8,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='云闪付';
                $LcyzAI6['mode']=8;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_A__A=$LcytII6;
            $LcyeFI6=$A__A_A__A(9,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='CB Pay';
                $LcyzAI6['mode']=9;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_A_A_=$LcytII6;
            $LcyeFI6=$A__A_A_A_(10,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='JD Pay';
                $LcyzAI6['mode']=10;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_A_AA=$LcytII6;
            $LcyeFI6=$A__A_A_AA(11,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='EB Pay';
                $LcyzAI6['mode']=11;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_AA__=$LcytII6;
            $LcyeFI6=$A__A_AA__(12,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='DDB Pay';
                $LcyzAI6['mode']=12;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_AA_A=$LcytII6;
            $LcyeFI6=$A__A_AA_A(13,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='MIN Pay';
                $LcyzAI6['mode']=13;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="in_array";
            $A__A_AAA_=$LcytII6;
            $LcyeFI6=$A__A_AAA_(999,$AAAA_A_['mode_type']);
            if ($LcyeFI6) {
                $LcyzAI6=array();
                $LcyzAI6['title']='其他';
                $LcyzAI6['mode']=999;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA[]=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA_AA;
            $AA_A_A_['recharge_score_mode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAA_A_;
            $AA_A_A_['recharge_score']=$LcytII6;
            $LcyI6=new \app\common\model\bbfxshop\Diypage;
            unset($LcytII7);
            $LcytII7=$LcyI6;
            unset($LcytII6);
            $LcytII6=$LcytII7;
            $AAAAA__=$LcytII6;
            $LcyzAI7=array();
            $LcyzAI8=array();
            $LcyzAI8[]=$AAAAA__;
            $LcyzAI8[]="getTabBar";
            $LcyhCI6=call_user_func_array($LcyzAI8,$LcyzAI7);
            unset($LcyzAI7);
            unset($LcyzAI8);
            unset($LcytII6);
            $LcytII6=$LcyhCI6;
            $AA_A_A_['tabBar']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA_A_A_['logo']);
            $AA_A_A_['logo']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA_A_A_['login_bg']);
            $AA_A_A_['login_bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA_A_A_['top_bg']);
            $AA_A_A_['top_bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA_A_A_['share_img']);
            $AA_A_A_['share_img']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['text_replace']);
            $AA_A_A_['text_replace']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6['type']='3';
            $LcyzAvPI6['name']="支付宝";
            $LcyzAvPI7=array();
            $LcyzAvPI7['type']='4';
            $LcyzAvPI7['name']="银行卡";
            $LcyzAI8=array();
            $LcyzAI8[]=$LcyzAvPI6;
            $LcyzAI8[]=$LcyzAvPI7;
            unset($LcytII6);
            $LcytII6=$LcyzAI8;
            $AA_A_A_['withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['subscribemsg']);
            $AAAAA_A=$LcytII6;
            if (empty($AAAAA_A['outofstock_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['outofstock_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['xiadan_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['xiadan_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['updatenotice_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['updatenotice_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['shippingnotice_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['shippingnotice_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['signin_remind_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['signin_remind_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['message_center_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['message_center_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['workorder_complete_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['workorder_complete_tid']=$LcytII6;
            }
            if (empty($AAAAA_A['workorder_allocate_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAA_A['workorder_allocate_tid']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAAA_A;
            $AA_A_A_['subscribemsg']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['gzh_template_msg']);
            $AAAAAA_=$LcytII6;
            if (empty($AAAAAA_['outofstock_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['outofstock_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['xiadan_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['xiadan_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['updatenotice_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['updatenotice_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['shippingnotice_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['shippingnotice_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['signin_remind_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['signin_remind_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['message_center_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['message_center_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['workorder_complete_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['workorder_complete_tid']=$LcytII6;
            }
            if (empty($AAAAAA_['workorder_allocate_tid'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['tid']='';
                $LcyzAI7['content']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AAAAAA_['workorder_allocate_tid']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAAAA_;
            $AA_A_A_['gzh_template_msg']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAAAAAA=$LcytII6;
            if ($AAAAA_A['outofstock_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['outofstock_tid']['tid'];
                $AAAAAAA[]=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAAAA_A['outofstock_tid']['tid'];
                $AA_A_A_['outofstock_tid']=$LcytII6;
                goto Lcyx9m;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['outofstock_tid']=$LcytII6;
            Lcyx9m:
            if ($AAAAA_A['xiadan_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['xiadan_tid']['tid'];
                $AAAAAAA[]=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAAAA_A['xiadan_tid']['tid'];
                $AA_A_A_['xiadan_tid']=$LcytII6;
                goto Lcyx9o;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['xiadan_tid']=$LcytII6;
            Lcyx9o:
            unset($LcytII6);
            $LcytII6=$AAAAAAA;
            $AA_A_A_['adminsubscribe_tid']=$LcytII6;
            if ($AAAAA_A['updatenotice_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['updatenotice_tid']['tid'];
                $AA_A_A_['updatenotice_tid']=$LcytII6;
                goto Lcyx9q;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['updatenotice_tid']=$LcytII6;
            Lcyx9q:
            if ($AAAAA_A['shippingnotice_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['shippingnotice_tid']['tid'];
                $AA_A_A_['shippingnotice_tid']=$LcytII6;
                goto Lcyx9s;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['shippingnotice_tid']=$LcytII6;
            Lcyx9s:
            if ($AAAAA_A['signin_remind_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['signin_remind_tid']['tid'];
                $AA_A_A_['signin_remind_tid']=$LcytII6;
                goto Lcyx9u;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['signin_remind_tid']=$LcytII6;
            Lcyx9u:
            if ($AAAAA_A['message_center_tid']['tid']) {
                unset($LcytII6);
                $LcytII6=$AAAAA_A['message_center_tid']['tid'];
                $AA_A_A_['message_center_tid']=$LcytII6;
                goto Lcyx9w;
            }
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_['message_center_tid']=$LcytII6;
            Lcyx9w:
            $LcyI6=$AA_A_A_["is_pian"]==1;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="";
                $AA_A_A_["bank"]=$LcytII6;
                $LcyzAI6=array();
                $LcyzAI6["type1"]="alipay";
                $LcyzAI6["type2"]="yinhan";
                $LcyzAI6["realname"]="昵称";
                $LcyzAI6["alipay"]="alipay";
                $LcyzAI6["bankcard"]="card";
                $LcyzAI6["rebankcard"]="确认card";
                $LcyzAI6["bankcard_account"]="账户";
                $LcyzAI6["bank"]="card";
                $LcyzAI6["skqrcode"]="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['withdrawal_form']=$LcytII6;
                $LcyzAI6=array();
                $LcyzAI6["weixin"]="账号";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['user_form']=$LcytII6;
                goto Lcyx9y;
            }
            $LcyzAI6=array();
            $LcyzAI6["type1"]="支付宝";
            $LcyzAI6["type2"]="银行卡";
            $LcyzAI6["realname"]="姓名";
            $LcyzAI6["alipay"]="支付宝账号";
            $LcyzAI6["bankcard"]="银行卡号";
            $LcyzAI6["rebankcard"]="确认卡号";
            $LcyzAI6["bankcard_account"]="银行卡账户";
            $LcyzAI6["bank"]="银行";
            $LcyzAI6["skqrcode"]="收款码";
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_['withdrawal_form']=$LcytII6;
            $LcyzAI6=array();
            $LcyzAI6["weixin"]="微信号/手机号";
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_['user_form']=$LcytII6;
            Lcyx9y:
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A__A['huifubafang']);
            $AA_A__A['huifubafang']=$LcytII6;
            if (empty($AA_A__A['huifubafang'])) {
                $LcyzAI6=array();
                $LcyzAI6['status']=0;
                $LcyzAI6['comKey']='';
                $LcyzAI6['comSecret']='';
                $LcyzAI6['merchant_id']='';
                $LcyzAI6['appid']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A__A['huifubafang']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A__A;
            $AA_A_A_['platform']=$LcytII6;
            unset($LcytII6);
            $LcytII6=self::getSet('',$A________);
            $AA_A_A_['data']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_fenxiao")->where($LcyzAvPI6)->find();
            $A_______=$LcytII6;
            if (empty($A_______)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                $LcyzAvPI6['level']=1;
                Db::name("bbfx_fenxiao")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_fenxiao")->where($LcyzAvPI6)->find();
                $A_______=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="max";
            $A__A_AAAA=$LcytII6;
            $LcyeFI6=$A__A_AAAA(1,$A_______['level']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A_______['level']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['strikeout_rewards']);
            $A_______['strikeout_rewards']=$LcytII6;
            if (empty($A_______['strikeout_rewards'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_______['strikeout_rewards']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['strikeout_goods']);
            $A_______['strikeout_goods']=$LcytII6;
            if (empty($A_______['strikeout_goods'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_______['strikeout_goods']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=\app\common\model\bbfxshop\FenxiaoLevel::getLevels();
            $A______A=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['texts']);
            $A_____A_=$LcytII6;
            $LcyvPI6=!empty($A_____A_['fenxiao_center']);
            if ($LcyvPI6) {
                $LcyvPI7=$A_____A_['fenxiao_center'];
                goto Lcyxa9;
            }
            $LcyvPI7="分销中心";
            Lcyxa9:
            $LcyvPI8=!empty($A_____A_['t1']);
            if ($LcyvPI8) {
                $LcyvPI9=$A_____A_['t1'];
                goto Lcyxab;
            }
            $LcyvPI9="今日收益";
            Lcyxab:
            $LcyvPIA=!empty($A_____A_['t2']);
            if ($LcyvPIA) {
                $LcyvPIB=$A_____A_['t2'];
                goto Lcyxad;
            }
            $LcyvPIB="本月收益";
            Lcyxad:
            $LcyvPIC=!empty($A_____A_['t3']);
            if ($LcyvPIC) {
                $LcyvPID=$A_____A_['t3'];
                goto Lcyxaf;
            }
            $LcyvPID="总收益";
            Lcyxaf:
            $LcyvPIE=!empty($A_____A_['t4']);
            if ($LcyvPIE) {
                $LcyvPIF=$A_____A_['t4'];
                goto Lcyxah;
            }
            $LcyvPIF="今日新增团队";
            Lcyxah:
            $LcyvPIG=!empty($A_____A_['t5']);
            if ($LcyvPIG) {
                $LcyvPIH=$A_____A_['t5'];
                goto Lcyxaj;
            }
            $LcyvPIH="本月新增团队";
            Lcyxaj:
            $LcyvPII=!empty($A_____A_['t6']);
            if ($LcyvPII) {
                $LcyvPIJ=$A_____A_['t6'];
                goto Lcyxal;
            }
            $LcyvPIJ="团队总数";
            Lcyxal:
            if (!empty($A_____A_['t7'])) {
                $LcyvPIL=$A_____A_['t7'];
                goto Lcyxan;
            }
            $LcyvPIL="今日业绩";
            Lcyxan:
            if (!empty($A_____A_['t8'])) {
                $LcyvPIN=$A_____A_['t8'];
                goto Lcyxap;
            }
            $LcyvPIN="本月业绩";
            Lcyxap:
            if (!empty($A_____A_['t9'])) {
                $LcyvPIP=$A_____A_['t9'];
                goto Lcyxar;
            }
            $LcyvPIP="总业绩";
            Lcyxar:
            if (!empty($A_____A_['fenxiao'])) {
                $LcyvPIR=$A_____A_['fenxiao'];
                goto Lcyxat;
            }
            $LcyvPIR="分销中心";
            Lcyxat:
            if (!empty($A_____A_['withdrawal'])) {
                $LcyvPIT=$A_____A_['withdrawal'];
                goto Lcyxav;
            }
            $LcyvPIT="佣金提现";
            Lcyxav:
            if (!empty($A_____A_['commission'])) {
                $LcyvPIV=$A_____A_['commission'];
                goto Lcyxax;
            }
            $LcyvPIV="佣金";
            Lcyxax:
            if (!empty($A_____A_['commission1'])) {
                $LcyvPIX=$A_____A_['commission1'];
                goto Lcyxbz;
            }
            $LcyvPIX="一级佣金";
            Lcyxbz:
            if (!empty($A_____A_['commission2'])) {
                $LcyvPIZ=$A_____A_['commission2'];
                goto Lcyxb2;
            }
            $LcyvPIZ="二级佣金";
            Lcyxb2:
            if (!empty($A_____A_['commission3'])) {
                $LcyvPJ1=$A_____A_['commission3'];
                goto Lcyxb4;
            }
            $LcyvPJ1="三级佣金";
            Lcyxb4:
            if (!empty($A_____A_['commission_order'])) {
                $LcyvPJ3=$A_____A_['commission_order'];
                goto Lcyxb6;
            }
            $LcyvPJ3="分销订单";
            Lcyxb6:
            if (!empty($A_____A_['withdrawal_log'])) {
                $LcyvPJ5=$A_____A_['withdrawal_log'];
                goto Lcyxb8;
            }
            $LcyvPJ5="提现记录";
            Lcyxb8:
            if (!empty($A_____A_['level1_team'])) {
                $LcyvPJ7=$A_____A_['level1_team'];
                goto Lcyxba;
            }
            $LcyvPJ7="直推团队";
            Lcyxba:
            if (!empty($A_____A_['commission_ok'])) {
                $LcyvPJ9=$A_____A_['commission_ok'];
                goto Lcyxbc;
            }
            $LcyvPJ9="可提现佣金";
            Lcyxbc:
            if (!empty($A_____A_['commission_total'])) {
                $LcyvPJB=$A_____A_['commission_total'];
                goto Lcyxbe;
            }
            $LcyvPJB="总佣金";
            Lcyxbe:
            if (!empty($A_____A_['yuan'])) {
                $LcyvPJD=$A_____A_['yuan'];
                goto Lcyxbg;
            }
            $LcyvPJD="元";
            Lcyxbg:
            if (!empty($A_____A_['jc_reward'])) {
                $LcyvPJF=$A_____A_['jc_reward'];
                goto Lcyxbi;
            }
            $LcyvPJF="级差奖";
            Lcyxbi:
            if (!empty($A_____A_['jd_reward'])) {
                $LcyvPJH=$A_____A_['jd_reward'];
                goto Lcyxbk;
            }
            $LcyvPJH="见单奖";
            Lcyxbk:
            if (!empty($A_____A_['pj_reward'])) {
                $LcyvPJJ=$A_____A_['pj_reward'];
                goto Lcyxbm;
            }
            $LcyvPJJ="平级奖";
            Lcyxbm:
            if (!empty($A_____A_['ab_reward'])) {
                $LcyvPJL=$A_____A_['ab_reward'];
                goto Lcyxbo;
            }
            $LcyvPJL="经典加权分红";
            Lcyxbo:
            if (!empty($A_____A_['agent_reward'])) {
                $LcyvPJN=$A_____A_['agent_reward'];
                goto Lcyxbq;
            }
            $LcyvPJN="区域代理佣金";
            Lcyxbq:
            if (!empty($A_____A_['poster'])) {
                $LcyvPJP=$A_____A_['poster'];
                goto Lcyxbs;
            }
            $LcyvPJP="分销海报";
            Lcyxbs:
            if (!empty($A_____A_['management_reward'])) {
                $LcyvPJR=$A_____A_['management_reward'];
                goto Lcyxbu;
            }
            $LcyvPJR="管理奖";
            Lcyxbu:
            if (!empty($A_____A_['sgmanagement_reward'])) {
                $LcyvPJT=$A_____A_['sgmanagement_reward'];
                goto Lcyxbw;
            }
            $LcyvPJT="双轨管理奖";
            Lcyxbw:
            if (!empty($A_____A_['contribute_reward'])) {
                $LcyvPJV=$A_____A_['contribute_reward'];
                goto Lcyxby;
            }
            $LcyvPJV="贡献奖";
            Lcyxby:
            if (!empty($A_____A_['repurchase_pingji_reward'])) {
                $LcyvPJX=$A_____A_['repurchase_pingji_reward'];
                goto Lcyxc1;
            }
            $LcyvPJX="复购平级奖";
            Lcyxc1:
            if (!empty($A_____A_['repurchase_reward'])) {
                $LcyvPJZ=$A_____A_['repurchase_reward'];
                goto Lcyxc3;
            }
            $LcyvPJZ="复购奖";
            Lcyxc3:
            if (!empty($A_____A_['ladderabonus_reward'])) {
                $LcyvPK1=$A_____A_['ladderabonus_reward'];
                goto Lcyxc5;
            }
            $LcyvPK1="阶梯加权分红";
            Lcyxc5:
            if (!empty($A_____A_['cloud_warehouse_fanhuan_reward'])) {
                $LcyvPK3=$A_____A_['cloud_warehouse_fanhuan_reward'];
                goto Lcyxc7;
            }
            $LcyvPK3="云仓进货返还";
            Lcyxc7:
            if (!empty($A_____A_['cloud_warehouse_chuhuo_reward'])) {
                $LcyvPK5=$A_____A_['cloud_warehouse_chuhuo_reward'];
                goto Lcyxc9;
            }
            $LcyvPK5="云仓出货奖励";
            Lcyxc9:
            if (!empty($A_____A_['commission1_score'])) {
                $LcyvPK7=$A_____A_['commission1_score'];
                goto Lcyxcb;
            }
            $LcyvPK7="一级积分";
            Lcyxcb:
            if (!empty($A_____A_['commission2_score'])) {
                $LcyvPK9=$A_____A_['commission2_score'];
                goto Lcyxcd;
            }
            $LcyvPK9="二级积分";
            Lcyxcd:
            if (!empty($A_____A_['commission3_score'])) {
                $LcyvPKB=$A_____A_['commission3_score'];
                goto Lcyxcf;
            }
            $LcyvPKB="三级积分";
            Lcyxcf:
            if (!empty($A_____A_['appoint_reward'])) {
                $LcyvPKD=$A_____A_['appoint_reward'];
                goto Lcyxch;
            }
            $LcyvPKD="指定奖";
            Lcyxch:
            if (!empty($A_____A_['freeze_money'])) {
                $LcyvPKF=$A_____A_['freeze_money'];
                goto Lcyxcj;
            }
            $LcyvPKF="冻结收益";
            Lcyxcj:
            if (!empty($A_____A_['cumulative_wait_fanhuan'])) {
                $LcyvPKH=$A_____A_['cumulative_wait_fanhuan'];
                goto Lcyxcl;
            }
            $LcyvPKH="待返还";
            Lcyxcl:
            if (!empty($A_____A_['cumulative_total_fanhuan'])) {
                $LcyvPKJ=$A_____A_['cumulative_total_fanhuan'];
                goto Lcyxcn;
            }
            $LcyvPKJ="累计返还";
            Lcyxcn:
            if (!empty($A_____A_['cumulative_fanhuan'])) {
                $LcyvPKL=$A_____A_['cumulative_fanhuan'];
                goto Lcyxcp;
            }
            $LcyvPKL="返还";
            Lcyxcp:
            if (!empty($A_____A_['sreturn_wait'])) {
                $LcyvPKN=$A_____A_['sreturn_wait'];
                goto Lcyxcr;
            }
            $LcyvPKN="待返还";
            Lcyxcr:
            if (!empty($A_____A_['sreturn_total'])) {
                $LcyvPKP=$A_____A_['sreturn_total'];
                goto Lcyxct;
            }
            $LcyvPKP="静态返还总额";
            Lcyxct:
            if (!empty($A_____A_['sreturn'])) {
                $LcyvPKR=$A_____A_['sreturn'];
                goto Lcyxcv;
            }
            $LcyvPKR="静态返还";
            Lcyxcv:
            if (!empty($A_____A_['directpush_achievement_reward'])) {
                $LcyvPKT=$A_____A_['directpush_achievement_reward'];
                goto Lcyxcx;
            }
            $LcyvPKT="直推业绩奖";
            Lcyxcx:
            if (!empty($A_____A_['directpush_jiandan_reward'])) {
                $LcyvPKV=$A_____A_['directpush_jiandan_reward'];
                goto Lcyxdz;
            }
            $LcyvPKV="直推见单奖";
            Lcyxdz:
            if (!empty($A_____A_['store_reward'])) {
                $LcyvPKX=$A_____A_['store_reward'];
                goto Lcyxd2;
            }
            $LcyvPKX="门店佣金";
            Lcyxd2:
            if (!empty($A_____A_['dealer_reward'])) {
                $LcyvPKZ=$A_____A_['dealer_reward'];
                goto Lcyxd4;
            }
            $LcyvPKZ="经销商奖励";
            Lcyxd4:
            if (!empty($A_____A_['below_reward'])) {
                $LcyvPL1=$A_____A_['below_reward'];
                goto Lcyxd6;
            }
            $LcyvPL1="下二代奖";
            Lcyxd6:
            if (!empty($A_____A_['team_building_reward'])) {
                $LcyvPL3=$A_____A_['team_building_reward'];
                goto Lcyxd8;
            }
            $LcyvPL3="团队业绩奖";
            Lcyxd8:
            if (!empty($A_____A_['directpush_team_reward'])) {
                $LcyvPL5=$A_____A_['directpush_team_reward'];
                goto Lcyxda;
            }
            $LcyvPL5="直推团队奖";
            Lcyxda:
            if (!empty($A_____A_['user_shenhe_apply'])) {
                $LcyvPL7=$A_____A_['user_shenhe_apply'];
                goto Lcyxdc;
            }
            $LcyvPL7="升级审核";
            Lcyxdc:
            if (!empty($A_____A_['jd_pingji_reward'])) {
                $LcyvPL9=$A_____A_['jd_pingji_reward'];
                goto Lcyxde;
            }
            $LcyvPL9="见单平级奖";
            Lcyxde:
            if (!empty($A_____A_['sabonus_reward'])) {
                $LcyvPLB=$A_____A_['sabonus_reward'];
                goto Lcyxdg;
            }
            $LcyvPLB="股份加权分红";
            Lcyxdg:
            if (!empty($A_____A_['repurchase_currency'])) {
                $LcyvPLD=$A_____A_['repurchase_currency'];
                goto Lcyxdi;
            }
            $LcyvPLD="复购金";
            Lcyxdi:
            if (!empty($A_____A_['deposit_release'])) {
                $LcyvPLF=$A_____A_['deposit_release'];
                goto Lcyxdk;
            }
            $LcyvPLF="预存释放";
            Lcyxdk:
            if (!empty($A_____A_['predeposit'])) {
                $LcyvPLH=$A_____A_['predeposit'];
                goto Lcyxdm;
            }
            $LcyvPLH="预存款";
            Lcyxdm:
            if (!empty($A_____A_['chaoyue_reward'])) {
                $LcyvPLJ=$A_____A_['chaoyue_reward'];
                goto Lcyxdo;
            }
            $LcyvPLJ="超越奖";
            Lcyxdo:
            if (!empty($A_____A_['sinterest_money'])) {
                $LcyvPLL=$A_____A_['sinterest_money'];
                goto Lcyxdq;
            }
            $LcyvPLL="储值利息";
            Lcyxdq:
            if (!empty($A_____A_['management_assistant_reward'])) {
                $LcyvPLN=$A_____A_['management_assistant_reward'];
                goto Lcyxds;
            }
            $LcyvPLN="管理奖辅助奖";
            Lcyxds:
            if (!empty($A_____A_['commission_smonth'])) {
                $LcyvPLP=$A_____A_['commission_smonth'];
                goto Lcyxdu;
            }
            $LcyvPLP="上月收益";
            Lcyxdu:
            if (!empty($A_____A_['achievement_smonth'])) {
                $LcyvPLR=$A_____A_['achievement_smonth'];
                goto Lcyxdw;
            }
            $LcyvPLR="上月业绩";
            Lcyxdw:
            if (!empty($A_____A_['ladderpingji_reward'])) {
                $LcyvPLT=$A_____A_['ladderpingji_reward'];
                goto Lcyxdy;
            }
            $LcyvPLT="阶梯平级奖";
            Lcyxdy:
            if (!empty($A_____A_['crazy_abonus_reward'])) {
                $LcyvPLV=$A_____A_['crazy_abonus_reward'];
                goto Lcyxe1;
            }
            $LcyvPLV="疯狂卖货分红奖";
            Lcyxe1:
            if (!empty($A_____A_['npingji_reward'])) {
                $LcyvPLX=$A_____A_['npingji_reward'];
                goto Lcyxe3;
            }
            $LcyvPLX="内缩平级奖";
            Lcyxe3:
            if (!empty($A_____A_['achievement_subsidy_reward'])) {
                $LcyvPLZ=$A_____A_['achievement_subsidy_reward'];
                goto Lcyxe5;
            }
            $LcyvPLZ="区域代理业绩补贴";
            Lcyxe5:
            if (!empty($A_____A_['tixian_abonus_reward'])) {
                $LcyvPM1=$A_____A_['tixian_abonus_reward'];
                goto Lcyxe7;
            }
            $LcyvPM1="提现分红奖";
            Lcyxe7:
            if (!empty($A_____A_['sabonus_part'])) {
                $LcyvPM3=$A_____A_['sabonus_part'];
                goto Lcyxe9;
            }
            $LcyvPM3="股份分红份数";
            Lcyxe9:
            if (!empty($A_____A_['paihangbang_abonus_reward'])) {
                $LcyvPM5=$A_____A_['paihangbang_abonus_reward'];
                goto Lcyxeb;
            }
            $LcyvPM5="排行榜分红";
            Lcyxeb:
            if (!empty($A_____A_['super_maihuo_abonus_reward'])) {
                $LcyvPM7=$A_____A_['super_maihuo_abonus_reward'];
                goto Lcyxed;
            }
            $LcyvPM7="超级卖货分红奖";
            Lcyxed:
            if (!empty($A_____A_['ladderabonus_pingji_reward'])) {
                $LcyvPM9=$A_____A_['ladderabonus_pingji_reward'];
                goto Lcyxef;
            }
            $LcyvPM9="阶梯分红平级奖";
            Lcyxef:
            if (!empty($A_____A_['super_maihuo_sup_reward'])) {
                $LcyvPMB=$A_____A_['super_maihuo_sup_reward'];
                goto Lcyxeh;
            }
            $LcyvPMB="超级卖货推荐奖";
            Lcyxeh:
            if (!empty($A_____A_['max_strikeout_money'])) {
                $LcyvPMD=$A_____A_['max_strikeout_money'];
                goto Lcyxej;
            }
            $LcyvPMD="动力资产";
            Lcyxej:
            if (!empty($A_____A_['laddermanage_reward'])) {
                $LcyvPMF=$A_____A_['laddermanage_reward'];
                goto Lcyxel;
            }
            $LcyvPMF="阶梯管理奖";
            Lcyxel:
            if (!empty($A_____A_['laddermanage_assistant_reward'])) {
                $LcyvPMH=$A_____A_['laddermanage_assistant_reward'];
                goto Lcyxen;
            }
            $LcyvPMH="阶梯管理奖辅助奖";
            Lcyxen:
            if (!empty($A_____A_['sup_uid'])) {
                $LcyvPMJ=$A_____A_['sup_uid'];
                goto Lcyxep;
            }
            $LcyvPMJ="上级ID";
            Lcyxep:
            if (!empty($A_____A_['below_welfare_reward'])) {
                $LcyvPML=$A_____A_['below_welfare_reward'];
                goto Lcyxer;
            }
            $LcyvPML="下二代福利奖";
            Lcyxer:
            if (!empty($A_____A_['saward_reward'])) {
                $LcyvPMN=$A_____A_['saward_reward'];
                goto Lcyxet;
            }
            $LcyvPMN="分享奖";
            Lcyxet:
            if (!empty($A_____A_['merchant_sup_commission'])) {
                $LcyvPMP=$A_____A_['merchant_sup_commission'];
                goto Lcyxev;
            }
            $LcyvPMP="商户推荐人佣金";
            Lcyxev:
            if (!empty($A_____A_['cloud_warehouse_capital'])) {
                $LcyvPMR=$A_____A_['cloud_warehouse_capital'];
                goto Lcyxex;
            }
            $LcyvPMR="云仓商品本金";
            Lcyxex:
            if (!empty($A_____A_['yabonus_reward'])) {
                $LcyvPMT=$A_____A_['yabonus_reward'];
                goto Lcyxfz;
            }
            $LcyvPMT="业绩分红";
            Lcyxfz:
            if (!empty($A_____A_['goods_unit_total'])) {
                $LcyvPMV=$A_____A_['goods_unit_total'];
                goto Lcyxf2;
            }
            $LcyvPMV="自购商品单位";
            Lcyxf2:
            if (!empty($A_____A_['goods_unit_total'])) {
                $LcyvPMX=$A_____A_['team_goods_unit_total'];
                goto Lcyxf4;
            }
            $LcyvPMX="团队商品单位";
            Lcyxf4:
            if (!empty($A_____A_['goods_unit'])) {
                $LcyvPMZ=$A_____A_['goods_unit'];
                goto Lcyxf6;
            }
            $LcyvPMZ="商品单位";
            Lcyxf6:
            if (!empty($A_____A_['all_goods_unit'])) {
                $LcyvPN1=$A_____A_['all_goods_unit'];
                goto Lcyxf8;
            }
            $LcyvPN1="总商品单位";
            Lcyxf8:
            if (!empty($A_____A_['management_pingji_reward'])) {
                $LcyvPN3=$A_____A_['management_pingji_reward'];
                goto Lcyxfa;
            }
            $LcyvPN3="管理奖平级奖";
            Lcyxfa:
            if (!empty($A_____A_['agent_develop_reward'])) {
                $LcyvPN5=$A_____A_['agent_develop_reward'];
                goto Lcyxfc;
            }
            $LcyvPN5="区域代理发展奖";
            Lcyxfc:
            if (!empty($A_____A_['queue_award'])) {
                $LcyvPN7=$A_____A_['queue_award'];
                goto Lcyxfe;
            }
            $LcyvPN7="排队奖";
            Lcyxfe:
            if (!empty($A_____A_['jiandan_recommend_reward'])) {
                $LcyvPN9=$A_____A_['jiandan_recommend_reward'];
                goto Lcyxfg;
            }
            $LcyvPN9="见单推荐奖";
            Lcyxfg:
            if (!empty($A_____A_['aabonus_reward'])) {
                $LcyvPNB=$A_____A_['aabonus_reward'];
                goto Lcyxfi;
            }
            $LcyvPNB="灵动加权分红";
            Lcyxfi:
            if (!empty($A_____A_['apabonus_reward'])) {
                $LcyvPND=$A_____A_['apabonus_reward'];
                goto Lcyxfk;
            }
            $LcyvPND="业绩占比分红";
            Lcyxfk:
            if (!empty($A_____A_['manabonus_reward'])) {
                $LcyvPNF=$A_____A_['manabonus_reward'];
                goto Lcyxfm;
            }
            $LcyvPNF="分红管理奖";
            Lcyxfm:
            if (!empty($A_____A_['salequota_chuhuo_reward'])) {
                $LcyvPNH=$A_____A_['salequota_chuhuo_reward'];
                goto Lcyxfo;
            }
            $LcyvPNH="销售配额出货奖";
            Lcyxfo:
            if (!empty($A_____A_['manual_abonus_reward'])) {
                $LcyvPNJ=$A_____A_['manual_abonus_reward'];
                goto Lcyxfq;
            }
            $LcyvPNJ="资金池手动分红奖";
            Lcyxfq:
            if (!empty($A_____A_['strikeout_multiple_total'])) {
                $LcyvPNL=$A_____A_['strikeout_multiple_total'];
                goto Lcyxfs;
            }
            $LcyvPNL="出局倍数总额";
            Lcyxfs:
            if (!empty($A_____A_['strikeout_multiple_surplus'])) {
                $LcyvPNN=$A_____A_['strikeout_multiple_surplus'];
                goto Lcyxfu;
            }
            $LcyvPNN="剩余出局倍数";
            Lcyxfu:
            if (!empty($A_____A_['contribute_vadded'])) {
                $LcyvPNP=$A_____A_['contribute_vadded'];
                goto Lcyxfw;
            }
            $LcyvPNP="贡献增值";
            Lcyxfw:
            if (!empty($A_____A_['contribute_vadded_score'])) {
                $LcyvPNR=$A_____A_['contribute_vadded_score'];
                goto Lcyxfy;
            }
            $LcyvPNR="贡献分";
            Lcyxfy:
            if (!empty($A_____A_['contribute_vadded_pool'])) {
                $LcyvPNT=$A_____A_['contribute_vadded_pool'];
                goto Lcyxg1;
            }
            $LcyvPNT="增值池";
            Lcyxg1:
            if (!empty($A_____A_['mlevel'])) {
                $LcyvPNV=$A_____A_['mlevel'];
                goto Lcyxg3;
            }
            $LcyvPNV="普通用户";
            Lcyxg3:
            $LcyzAL1=array();
            $LcyzAL1["fenxiao_center"]=$LcyvPI7;
            $LcyzAL1["t1"]=$LcyvPI9;
            $LcyzAL1["t2"]=$LcyvPIB;
            $LcyzAL1["t3"]=$LcyvPID;
            $LcyzAL1["t4"]=$LcyvPIF;
            $LcyzAL1["t5"]=$LcyvPIH;
            $LcyzAL1["t6"]=$LcyvPIJ;
            $LcyzAL1["t7"]=$LcyvPIL;
            $LcyzAL1["t8"]=$LcyvPIN;
            $LcyzAL1["t9"]=$LcyvPIP;
            $LcyzAL1["fenxiao"]=$LcyvPIR;
            $LcyzAL1["withdrawal"]=$LcyvPIT;
            $LcyzAL1["commission"]=$LcyvPIV;
            $LcyzAL1["commission1"]=$LcyvPIX;
            $LcyzAL1["commission2"]=$LcyvPIZ;
            $LcyzAL1["commission3"]=$LcyvPJ1;
            $LcyzAL1["commission_order"]=$LcyvPJ3;
            $LcyzAL1["withdrawal_log"]=$LcyvPJ5;
            $LcyzAL1["level1_team"]=$LcyvPJ7;
            $LcyzAL1["commission_ok"]=$LcyvPJ9;
            $LcyzAL1["commission_total"]=$LcyvPJB;
            $LcyzAL1["yuan"]=$LcyvPJD;
            $LcyzAL1["jc_reward"]=$LcyvPJF;
            $LcyzAL1["jd_reward"]=$LcyvPJH;
            $LcyzAL1["pj_reward"]=$LcyvPJJ;
            $LcyzAL1["ab_reward"]=$LcyvPJL;
            $LcyzAL1["agent_reward"]=$LcyvPJN;
            $LcyzAL1["poster"]=$LcyvPJP;
            $LcyzAL1["management_reward"]=$LcyvPJR;
            $LcyzAL1["sgmanagement_reward"]=$LcyvPJT;
            $LcyzAL1["contribute_reward"]=$LcyvPJV;
            $LcyzAL1["repurchase_pingji_reward"]=$LcyvPJX;
            $LcyzAL1["repurchase_reward"]=$LcyvPJZ;
            $LcyzAL1["ladderabonus_reward"]=$LcyvPK1;
            $LcyzAL1["cloud_warehouse_fanhuan_reward"]=$LcyvPK3;
            $LcyzAL1["cloud_warehouse_chuhuo_reward"]=$LcyvPK5;
            $LcyzAL1["commission1_score"]=$LcyvPK7;
            $LcyzAL1["commission2_score"]=$LcyvPK9;
            $LcyzAL1["commission3_score"]=$LcyvPKB;
            $LcyzAL1["appoint_reward"]=$LcyvPKD;
            $LcyzAL1["freeze_money"]=$LcyvPKF;
            $LcyzAL1["cumulative_wait_fanhuan"]=$LcyvPKH;
            $LcyzAL1["cumulative_total_fanhuan"]=$LcyvPKJ;
            $LcyzAL1["cumulative_fanhuan"]=$LcyvPKL;
            $LcyzAL1["sreturn_wait"]=$LcyvPKN;
            $LcyzAL1["sreturn_total"]=$LcyvPKP;
            $LcyzAL1["sreturn"]=$LcyvPKR;
            $LcyzAL1["directpush_achievement_reward"]=$LcyvPKT;
            $LcyzAL1["directpush_jiandan_reward"]=$LcyvPKV;
            $LcyzAL1["store_reward"]=$LcyvPKX;
            $LcyzAL1["dealer_reward"]=$LcyvPKZ;
            $LcyzAL1["below_reward"]=$LcyvPL1;
            $LcyzAL1["team_building_reward"]=$LcyvPL3;
            $LcyzAL1["directpush_team_reward"]=$LcyvPL5;
            $LcyzAL1["user_shenhe_apply"]=$LcyvPL7;
            $LcyzAL1["jd_pingji_reward"]=$LcyvPL9;
            $LcyzAL1["sabonus_reward"]=$LcyvPLB;
            $LcyzAL1["repurchase_currency"]=$LcyvPLD;
            $LcyzAL1["deposit_release"]=$LcyvPLF;
            $LcyzAL1["predeposit"]=$LcyvPLH;
            $LcyzAL1["chaoyue_reward"]=$LcyvPLJ;
            $LcyzAL1["sinterest_money"]=$LcyvPLL;
            $LcyzAL1["management_assistant_reward"]=$LcyvPLN;
            $LcyzAL1["commission_smonth"]=$LcyvPLP;
            $LcyzAL1["achievement_smonth"]=$LcyvPLR;
            $LcyzAL1["ladderpingji_reward"]=$LcyvPLT;
            $LcyzAL1["crazy_abonus_reward"]=$LcyvPLV;
            $LcyzAL1["npingji_reward"]=$LcyvPLX;
            $LcyzAL1["achievement_subsidy_reward"]=$LcyvPLZ;
            $LcyzAL1["tixian_abonus_reward"]=$LcyvPM1;
            $LcyzAL1["sabonus_part"]=$LcyvPM3;
            $LcyzAL1["paihangbang_abonus_reward"]=$LcyvPM5;
            $LcyzAL1["super_maihuo_abonus_reward"]=$LcyvPM7;
            $LcyzAL1["ladderabonus_pingji_reward"]=$LcyvPM9;
            $LcyzAL1["super_maihuo_sup_reward"]=$LcyvPMB;
            $LcyzAL1["max_strikeout_money"]=$LcyvPMD;
            $LcyzAL1["laddermanage_reward"]=$LcyvPMF;
            $LcyzAL1["laddermanage_assistant_reward"]=$LcyvPMH;
            $LcyzAL1["sup_uid"]=$LcyvPMJ;
            $LcyzAL1["below_welfare_reward"]=$LcyvPML;
            $LcyzAL1["saward_reward"]=$LcyvPMN;
            $LcyzAL1["merchant_sup_commission"]=$LcyvPMP;
            $LcyzAL1["cloud_warehouse_capital"]=$LcyvPMR;
            $LcyzAL1["yabonus_reward"]=$LcyvPMT;
            $LcyzAL1["goods_unit_total"]=$LcyvPMV;
            $LcyzAL1["team_goods_unit_total"]=$LcyvPMX;
            $LcyzAL1["goods_unit"]=$LcyvPMZ;
            $LcyzAL1["all_goods_unit"]=$LcyvPN1;
            $LcyzAL1["management_pingji_reward"]=$LcyvPN3;
            $LcyzAL1["agent_develop_reward"]=$LcyvPN5;
            $LcyzAL1["queue_award"]=$LcyvPN7;
            $LcyzAL1["jiandan_recommend_reward"]=$LcyvPN9;
            $LcyzAL1["aabonus_reward"]=$LcyvPNB;
            $LcyzAL1["apabonus_reward"]=$LcyvPND;
            $LcyzAL1["manabonus_reward"]=$LcyvPNF;
            $LcyzAL1["salequota_chuhuo_reward"]=$LcyvPNH;
            $LcyzAL1["manual_abonus_reward"]=$LcyvPNJ;
            $LcyzAL1["strikeout_multiple_total"]=$LcyvPNL;
            $LcyzAL1["strikeout_multiple_surplus"]=$LcyvPNN;
            $LcyzAL1["contribute_vadded"]=$LcyvPNP;
            $LcyzAL1["contribute_vadded_score"]=$LcyvPNR;
            $LcyzAL1["contribute_vadded_pool"]=$LcyvPNT;
            $LcyzAL1["mlevel"]=$LcyvPNV;
            unset($LcytINW);
            $LcytINW=$LcyzAL1;
            unset($LcytII6);
            $LcytII6=$LcytINW;
            $A_____AA=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_____AA;
            $A_______['texts']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['default_level']);
            $A_______['default_level']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['withdrawal_type']);
            $A____A__=$LcytII6;
            if (empty($A____A__)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A____A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A____A__;
            $A_______['withdrawal_type']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['tx_date_limit']);
            $A____A_A=$LcytII6;
            if (empty($A____A_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAI8=array();
                $LcyzAI8['status']=0;
                $LcyzAI8['tx_date_type']=1;
                $LcyzAI8['tx_day']=$LcyzAvPI6;
                $LcyzAI8['tx_week']=$LcyzAvPI7;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $A____A_A=$LcytII6;
            }
            if (is_null($A____A_A['status'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A____A_A['status']=$LcytII6;
            }
            if (is_null($A____A_A['tx_date_type'])) {
                unset($LcytII6);
                $LcytII6=1;
                $A____A_A['tx_date_type']=$LcytII6;
            }
            if (is_null($A____A_A['tx_day'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A____A_A['tx_day']=$LcytII6;
            }
            if (is_null($A____A_A['tx_week'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A____A_A['tx_week']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A____A_A;
            $A_______['tx_date_limit']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A____AA_=$LcytII6;
            $LcyI6=!empty($A____A__);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA____=$LcytII6;
                $LcyeFI6=$A__AA____(1,$A____A__);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['balance']) {
                        $LcyvPI6=$AA_A_A_['texts']['balance'];
                        goto Lcyxgl;
                    }
                    $LcyvPI6="余额";
                    Lcyxgl:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='1';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $A____AA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA___A=$LcytII6;
                $LcyeFI6=$A__AA___A(6,$A____A__);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['score']) {
                        $LcyvPI6=$AA_A_A_['texts']['score'];
                        goto Lcyxgp;
                    }
                    $LcyvPI6="积分";
                    Lcyxgp:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='6';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $A____AA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA__A_=$LcytII6;
                $LcyeFI6=$A__AA__A_(2,$A____A__);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A____AA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA__AA=$LcytII6;
                $LcyeFI6=$A__AA__AA(3,$A____A__);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A____AA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA_A__=$LcytII6;
                $LcyeFI6=$A__AA_A__(4,$A____A__);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A____AA_[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A__AA_A_A=$LcytII6;
                $LcyeFI6=$A__AA_A_A(5,$A____A__);
                if($LcyeFI6)goto LcyeWjgxgy;
                goto Lcyxgh;
                LcyeWjgxgy:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A____AA_[]=$LcytII6;
            }
            Lcyxgh:
            unset($LcytII6);
            $LcytII6=$A____AA_;
            $A_______['withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['up_type']);
            $A____AAA=$LcytII6;
            if (empty($A____AAA)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A____AAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A____AAA;
            $A_______['up_type']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['jiandan']);
            $A___A___=$LcytII6;
            if (empty($A___A___)) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['reward_calculate']=0;
                $LcyzAI7['achievement_reward']=$LcyzAvPI6;
                $LcyzAI7['relationship_type']=0;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $A___A___=$LcytII6;
            }
            if (is_null($A___A___['relationship_type'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A___A___['relationship_type']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A___A___;
            $A_______['jiandan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_return")->where($LcyzAvPI6)->find();
            $A___A__A=$LcytII6;
            if (empty($A___A__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_return")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_return")->where($LcyzAvPI6)->find();
                $A___A__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6="explode";
            $A__AA_AA_=$LcytII6;
            $LcyeFI6=$A__AA_AA_(",",$A___A__A['currency']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A___A__A['currency']=$LcytII6;
            $LcyI6=$A___A__A['release_method']!='0';
            $LcyI8=(bool)$LcyI6;
            if ($LcyI8) {
                $LcyI7=!empty($A___A__A['release_method']);
                $LcyI8=(bool)$LcyI7;
            }
            if ($LcyI8) {
                unset($LcytII6);
                $LcytII6="explode";
                $A__AA_AAA=$LcytII6;
                $LcyeFI6=$A__AA_AAA(",",$A___A__A['release_method']);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $A___A__A['release_method']=$LcytII6;
                unset($LcyEc1);
                $LcyEc1=array();
                foreach($A___A__A['release_method'] as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
                $Lcy1i=0;
                Lcyxhc:
                unset($LcytII6);
                $LcytII6="count";
                $A__AAA___=$LcytII6;
                $LcyeFI6=$A__AAA___($LcyEc1);
                $LcyI6=$Lcy1i<$LcyeFI6;
                if($LcyI6)goto LcyeWjgxhg;
                goto Lcyxh8;
                LcyeWjgxhg:
                unset($LcytII6);
                $LcytII6="array_keys";
                $A__AAA__A=$LcytII6;
                $LcyeFI6=$A__AAA__A($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                unset($LcytII6);
                $LcytII6=intval($AAA_AAA);
                $A___A__A['release_method'][$AAA_AA_]=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxhc;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A___A__A['release_method']=$LcytII6;
            Lcyxh8:
            unset($LcytII6);
            $LcytII6=iunserializer($A___A__A['return_rule_content']);
            $A___A__A['return_rule_content']=$LcytII6;
            if (empty($A___A__A['return_rule_content'])) {
                unset($LcytII6);
                $LcytII6="";
                $A___A__A['return_rule_content']=$LcytII6;
            }
            $LcyzAvPI6=array();
            $LcyzAvPI6['uniacid']=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_return_rule")->where($LcyzAvPI6)->order("single_purchase_money asc")->select();
            $A___A_A_=$LcytII6;
            if (empty($A___A_A_)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A___A_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A___A_A_;
            $A___A__A['rule_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A___A__A['zhitui_reward']);
            $A___A__A['zhitui_reward']=$LcytII6;
            if (empty($A___A__A['zhitui_reward'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A___A__A['zhitui_reward']=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxhn:
            unset($LcytII6);
            $LcytII6="count";
            $A__AAAA__=$LcytII6;
            $LcyeFI6=$A__AAAA__($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A__AAAA_A=$LcytII6;
                $LcyeFI6=$A__AAAA_A($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A__AAA_A_=$LcytII6;
                $LcyeFvPI6=$A__AAA_A_($A___A__A['zhitui_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A__AAA_AA=$LcytII6;
                $LcyeFI7=$A__AAA_AA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A__A['zhitui_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxhn;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A___A__A['accelerate_rule']);
            $A___A_AA=$LcytII6;
            if (empty($A___A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI8=array();
                $LcyzAI9=array();
                $LcyzAI9['zhitui_reward']=$LcyzAvPI6;
                $LcyzAI9['pingji_reward']=$LcyzAvPI7;
                $LcyzAI9['jiandan_reward']=$LcyzAvPI8;
                $LcyzAI9['jiandan_jicha']=0;
                unset($LcytII6);
                $LcytII6=$LcyzAI9;
                $A___A_AA=$LcytII6;
            }
            if (is_null($A___A_AA['jiandan_jicha'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A___A_AA['jiandan_jicha']=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxhw:
            unset($LcytII6);
            $LcytII6="count";
            $A_A___AA_=$LcytII6;
            $LcyeFI6=$A_A___AA_($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_A___AAA=$LcytII6;
                $LcyeFI6=$A_A___AAA($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A__AAAAA_=$LcytII6;
                $LcyeFvPI6=$A__AAAAA_($A___A_AA['zhitui_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A__AAAAAA=$LcytII6;
                $LcyeFI7=$A__AAAAAA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A______=$LcytII6;
                $LcyeFvPI6=$A_A______($A___A_AA['pingji_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_____A=$LcytII6;
                $LcyeFI7=$A_A_____A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['pingji_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A____A_=$LcytII6;
                $LcyeFvPI6=$A_A____A_($A___A_AA['jiandan_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A____AA=$LcytII6;
                $LcyeFI7=$A_A____AA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['jiandan_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A___A__=$LcytII6;
                $LcyeFvPI6=$A_A___A__($A___A_AA['zhitui_jiasu_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A___A_A=$LcytII6;
                $LcyeFI7=$A_A___A_A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_jiasu_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxhw;
            }
            unset($LcytII6);
            $LcytII6=$A___A_AA;
            $A___A__A['accelerate_rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A___A__A;
            $AA_A_A_['return']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_scoreshop")->where($LcyzAvPI6)->find();
            $A___AA__=$LcytII6;
            if (empty($A___AA__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_scoreshop")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_scoreshop")->where($LcyzAvPI6)->find();
                $A___AA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($A___AA__['share_img']);
            $A___AA__['share_img']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A___AA__;
            $AA_A_A_['scoreshop']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_queue_mode")->where($LcyzAvPI6)->find();
            $A___AA_A=$LcytII6;
            if (empty($A___AA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_queue_mode")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_queue_mode")->where($LcyzAvPI6)->find();
                $A___AA_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A___AA_A;
            $AA_A_A_['queue_mode']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_directpush_team")->where($LcyzAvPI6)->find();
            $A___AAA_=$LcytII6;
            if (empty($A___AAA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_directpush_team")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_directpush_team")->where($LcyzAvPI6)->find();
                $A___AAA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A___AAA_['rule']);
            $A___AAA_['rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6="is_array";
            $A_A__A___=$LcytII6;
            $LcyeFI6=$A_A__A___($A___AAA_['rule']);
            $LcyI6=!$LcyeFI6;
            if ($LcyI6) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A___AAA_['rule']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A___AAA_;
            $AA_A_A_['directpush_team']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_apopup_set")->where($LcyzAvPI6)->find();
            $A___AAAA=$LcytII6;
            if (empty($A___AAAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_apopup_set")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_apopup_set")->where($LcyzAvPI6)->find();
                $A___AAAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A___AAAA;
            $AA_A_A_['apopup']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sabonus")->where($LcyzAvPI6)->find();
            $A__A____=$LcytII6;
            if (empty($A__A____)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_sabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sabonus")->where($LcyzAvPI6)->find();
                $A__A____=$LcytII6;
            }
            $LcyI6=$A__A____['status']==1;
            if ($LcyI6) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__A___A=$LcytII6;
                unset($LcytII6);
                $LcytII6=intval($A__A____['abonus_day']);
                $A__A__A_=$LcytII6;
                if ($A__A__A_>0) {
                    unset($LcytII6);
                    $LcytII6="time";
                    $A_A__A__A=$LcytII6;
                    $LcyeFvPI6=$A_A__A__A();
                    $LcyvPI6=$A__A__A_*24;
                    $LcyvPI7=$LcyvPI6*60;
                    $LcyvPI8=$LcyvPI7*60;
                    $LcyvPI9=$LcyeFvPI6-$LcyvPI8;
                    $LcyzAI7=array();
                    $LcyzAI7[]='>';
                    $LcyzAI7[]=$LcyvPI9;
                    unset($LcytIIA);
                    $LcytIIA=$LcyzAI7;
                    unset($LcytII6);
                    $LcytII6=$LcytIIA;
                    $A__A___A['createtime']=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sabonus_part")->where($A__A___A)->sum("part");
                $A__A__AA=$LcytII6;
                unset($LcytII6);
                $LcytII6=intval($A__A__AA);
                $A__A____['sabonus_part']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__A____['abonus_money'];
            $A__A____['old_abonus_money']=$LcytII6;
            if (empty($A__A____['abonus_levels'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__A____['abonus_levels']=$LcytII6;
                goto Lcyxii;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A__A____['abonus_levels']);
            $A__A____['abonus_levels']=$LcytII6;
            Lcyxii:
            unset($LcytII6);
            $LcytII6=$A__A____;
            $AA_A_A_['sabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_dynamic_redpacket")->where($LcyzAvPI6)->find();
            $A__A_A__=$LcytII6;
            if (empty($A__A_A__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_dynamic_redpacket")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_dynamic_redpacket")->where($LcyzAvPI6)->find();
                $A__A_A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__A_A__;
            $AA_A_A_['dynamic_redpacket']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_short_video")->where($LcyzAvPI6)->find();
            $A__A_A_A=$LcytII6;
            if (empty($A__A_A_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_short_video")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_short_video")->where($LcyzAvPI6)->find();
                $A__A_A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($A__A_A_A['page_bg']);
            $A__A_A_A['page_bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A__A_A_A['publisher_avatar']);
            $A__A_A_A['publisher_avatar']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__A_A_A;
            $AA_A_A_['short_video']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_deposit_release")->where($LcyzAvPI6)->find();
            $A__A_AA_=$LcytII6;
            if (empty($A__A_AA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_deposit_release")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_deposit_release")->where($LcyzAvPI6)->find();
                $A__A_AA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A__A_AA_['release_currency']);
            $A__A_AA_['release_currency']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__A_AA_['deposit_paytype']);
            $A__A_AA_['deposit_paytype']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__A_AA_['withdrawal'];
            $A__A_AAA=$LcytII6;
            $LcyI6=!empty($A__A_AAA);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A__A_AAA);
                $A__A_AAA=$LcytII6;
                goto Lcyxiq;
            }
            $LcyzAvPI6=array();
            $LcyzAI7=array();
            $LcyzAI7['status']=0;
            $LcyzAI7['max']=0;
            $LcyzAI7['min']=0;
            $LcyzAI7['integer_multiple']=0;
            $LcyzAI7['service_charge']=0;
            $LcyzAI7['withdrawal_balance_check']=1;
            $LcyzAI7['type']=$LcyzAvPI6;
            unset($LcytII6);
            $LcytII6=$LcyzAI7;
            $A__A_AAA=$LcytII6;
            Lcyxiq:
            if (is_null($A__A_AAA['integer_multiple'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A__A_AAA['integer_multiple']=$LcytII6;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A__AA___=$LcytII6;
            $LcyI6=!empty($A__A_AAA['type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A_A__A_A_=$LcytII6;
                $LcyeFI6=$A_A__A_A_(1,$A__A_AAA['type']);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['balance']) {
                        $LcyvPI6=$AA_A_A_['texts']['balance'];
                        goto Lcyxiy;
                    }
                    $LcyvPI6="余额";
                    Lcyxiy:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='1';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $A__AA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_A__A_AA=$LcytII6;
                $LcyeFI6=$A_A__A_AA(2,$A__A_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A__AA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_A__AA__=$LcytII6;
                $LcyeFI6=$A_A__AA__(3,$A__A_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A__AA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_A__AA_A=$LcytII6;
                $LcyeFI6=$A_A__AA_A(4,$A__A_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A__AA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_A__AAA_=$LcytII6;
                $LcyeFI6=$A_A__AAA_(5,$A__A_AAA['type']);
                if($LcyeFI6)goto LcyeWjgxj8;
                goto Lcyxiu;
                LcyeWjgxj8:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA___[]=$LcytII6;
            }
            Lcyxiu:
            unset($LcytII6);
            $LcytII6=$A__AA___;
            $A__A_AAA['withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__A_AAA;
            $A__A_AA_['withdrawal']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__A_AA_;
            $AA_A_A_['deposit_release']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_contract_set")->where($LcyzAvPI6)->find();
            $A__AA__A=$LcytII6;
            if (empty($A__AA__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_contract_set")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_contract_set")->where($LcyzAvPI6)->find();
                $A__AA__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AA__A;
            $AA_A_A_['contract']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_transfer_account")->where($LcyzAvPI6)->find();
            $A__AA_A_=$LcytII6;
            if (empty($A__AA_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_transfer_account")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_transfer_account")->where($LcyzAvPI6)->find();
                $A__AA_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AA_A_;
            $AA_A_A_['transfer_account']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_agent")->where($LcyzAvPI6)->find();
            $A__AA_AA=$LcytII6;
            if (empty($A__AA_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_agent")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_agent")->where($LcyzAvPI6)->find();
                $A__AA_AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A__AA_AA['agent_reward']);
            $A__AA_AA['agent_reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__AA_AA['agent_develop_reward']);
            $A__AA_AA['agent_develop_reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__AA_AA['achievement_subsidy']);
            $A__AA_AA['achievement_subsidy']=$LcytII6;
            if (empty($A__AA_AA['agent_reward'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['agent_reward']=$LcytII6;
            }
            if (empty($A__AA_AA['achievement_subsidy'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['achievement_subsidy']=$LcytII6;
            }
            if (empty($A__AA_AA['agent_develop_reward'])) {
                $LcyzAI6=array();
                $LcyzAI6['money1']='';
                $LcyzAI6['money2']='';
                $LcyzAI6['money3']='';
                $LcyzAI6['money8']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['agent_develop_reward']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A__AA_AA['become_purchase_money']);
            $A__AA_AA['become_purchase_money']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__AA_AA['become_goods']);
            $A__AA_AA['become_goods']=$LcytII6;
            unset($LcytII6);
            $LcytII6=intval($A__AA_AA['level']);
            $A__AA_AA['level']=$LcytII6;
            if (empty($A__AA_AA['become_purchase_money'])) {
                $LcyzAI6=array();
                $LcyzAI6['1']='';
                $LcyzAI6['2']='';
                $LcyzAI6['3']='';
                $LcyzAI6['8']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['become_purchase_money']=$LcytII6;
            }
            if (empty($A__AA_AA['become_goods'])) {
                $LcyzAI6=array();
                $LcyzAI6['1']='';
                $LcyzAI6['2']='';
                $LcyzAI6['3']='';
                $LcyzAI6['8']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['become_goods']=$LcytII6;
            }
            if (is_null($A__AA_AA['become_purchase_money']['8'])) {
                unset($LcytII6);
                $LcytII6='';
                $A__AA_AA['become_purchase_money']['8']=$LcytII6;
            }
            if (is_null($A__AA_AA['become_goods']['8'])) {
                unset($LcytII6);
                $LcytII6='';
                $A__AA_AA['become_goods']['8']=$LcytII6;
            }
            if (empty($A__AA_AA['agent_reward'])) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['money']='';
                $LcyzAvPI6['money1']='';
                $LcyzAvPI7=array();
                $LcyzAvPI7['money']='';
                $LcyzAvPI7['money1']='';
                $LcyzAvPI8=array();
                $LcyzAvPI8['money']='';
                $LcyzAvPI8['money1']='';
                $LcyzAvPI9=array();
                $LcyzAvPI9['money']='';
                $LcyzAvPI9['money1']='';
                $LcyzAIA=array();
                $LcyzAIA['1']=$LcyzAvPI6;
                $LcyzAIA['2']=$LcyzAvPI7;
                $LcyzAIA['3']=$LcyzAvPI8;
                $LcyzAIA['8']=$LcyzAvPI9;
                unset($LcytII6);
                $LcytII6=$LcyzAIA;
                $A__AA_AA['agent_reward']=$LcytII6;
            }
            if (is_null($A__AA_AA['agent_reward']['8'])) {
                $LcyzAI6=array();
                $LcyzAI6['money']='';
                $LcyzAI6['money1']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['agent_reward']['8']=$LcytII6;
            }
            if (empty($A__AA_AA['achievement_subsidy'])) {
                $LcyzAI6=array();
                $LcyzAI6['status']=0;
                $LcyzAI6['achievement1']='';
                $LcyzAI6['achievement2']='';
                $LcyzAI6['achievement3']='';
                $LcyzAI6['achievement8']='';
                $LcyzAI6['reward1']='';
                $LcyzAI6['reward2']='';
                $LcyzAI6['reward3']='';
                $LcyzAI6['reward8']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AA_AA['achievement_subsidy']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AA_AA;
            $AA_A_A_['agent']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_double_track")->where($LcyzAvPI6)->find();
            $A__AAA__=$LcytII6;
            if (empty($A__AAA__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_double_track")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_double_track")->where($LcyzAvPI6)->find();
                $A__AAA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AAA__;
            $AA_A_A_['double_track']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_cumulative_fanhuan")->where($LcyzAvPI6)->find();
            $A__AAA_A=$LcytII6;
            if (empty($A__AAA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_cumulative_fanhuan")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_cumulative_fanhuan")->where($LcyzAvPI6)->find();
                $A__AAA_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A__AAA_A['accelerate_rule']);
            $A___A_AA=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__AAA_A['rule_content']);
            $A__AAAA_=$LcytII6;
            if (empty($A___A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI8=array();
                $LcyzAvPI9=array();
                $LcyzAIA=array();
                $LcyzAIA['zhitui_reward']=$LcyzAvPI6;
                $LcyzAIA['pingji_reward']=$LcyzAvPI7;
                $LcyzAIA['jiandan_reward']=$LcyzAvPI8;
                $LcyzAIA['jiandan_jicha']=0;
                $LcyzAIA['zhitui_jiasu_reward']=$LcyzAvPI9;
                $LcyzAIA['buy_sup_goods']=0;
                unset($LcytII6);
                $LcytII6=$LcyzAIA;
                $A___A_AA=$LcytII6;
            }
            if (empty($A__AAAA_)) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['rewards']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $A__AAAA_=$LcytII6;
            }
            if (is_null($A___A_AA['jiandan_jicha'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A___A_AA['jiandan_jicha']=$LcytII6;
            }
            if (is_null($A___A_AA['zhitui_jiasu_reward'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A___A_AA['zhitui_jiasu_reward']=$LcytII6;
            }
            if (is_null($A___A_AA['buy_sup_goods'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A___A_AA['buy_sup_goods']=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxke:
            unset($LcytII6);
            $LcytII6="count";
            $A_A_AAAAA=$LcytII6;
            $LcyeFI6=$A_A_AAAAA($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AA_____=$LcytII6;
                $LcyeFI6=$A_AA_____($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A__AAAA=$LcytII6;
                $LcyeFvPI6=$A_A__AAAA($A___A_AA['zhitui_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_A____=$LcytII6;
                $LcyeFI7=$A_A_A____(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_A___A=$LcytII6;
                $LcyeFvPI6=$A_A_A___A($A___A_AA['pingji_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_A__A_=$LcytII6;
                $LcyeFI7=$A_A_A__A_(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['pingji_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_A__AA=$LcytII6;
                $LcyeFvPI6=$A_A_A__AA($A___A_AA['jiandan_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_A_A__=$LcytII6;
                $LcyeFI7=$A_A_A_A__(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['jiandan_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_A_A_A=$LcytII6;
                $LcyeFvPI6=$A_A_A_A_A($A___A_AA['zhitui_jiasu_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_A_AA_=$LcytII6;
                $LcyeFI7=$A_A_A_AA_(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_jiasu_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_A_AAA=$LcytII6;
                $LcyeFvPI6=$A_A_A_AAA($A__AAAA_['rewards'][$LcyvPvPvPI7]['fanhuan_total'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_AA___=$LcytII6;
                $LcyeFI7=$A_A_AA___(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['fanhuan_total']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_AA__A=$LcytII6;
                $LcyeFvPI6=$A_A_AA__A($A__AAAA_['rewards'][$LcyvPvPvPI7]['fanhuan_score_total'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_AA_A_=$LcytII6;
                $LcyeFI7=$A_A_AA_A_(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['fanhuan_score_total']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_AA_AA=$LcytII6;
                $LcyeFvPI6=$A_A_AA_AA($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_AAA__=$LcytII6;
                $LcyeFI7=$A_A_AAA__(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_A_AAA_A=$LcytII6;
                $LcyeFvPI6=$A_A_AAA_A($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_score_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $A_A_AAAA_=$LcytII6;
                $LcyeFI7=$A_A_AAAA_(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_score_rate']=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxke;
            }
            unset($LcytII6);
            $LcytII6=$A___A_AA;
            $A__AAA_A['accelerate_rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__AAAA_;
            $A__AAA_A['rule_content']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A__AAA_A['share_reward']);
            $A__AAA_A['share_reward']=$LcytII6;
            if (empty($A__AAA_A['share_reward'])) {
                $LcyzAI6=array();
                $LcyzAI6['level1']='';
                $LcyzAI6['level2']='';
                $LcyzAI6['level1_score']='';
                $LcyzAI6['level2_score']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A__AAA_A['share_reward']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AAA_A;
            $AA_A_A_['cumulative_fanhuan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_cloud_warehouse")->where($LcyzAvPI6)->find();
            $A__AAAAA=$LcytII6;
            if (empty($A__AAAAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_cloud_warehouse")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_cloud_warehouse")->where($LcyzAvPI6)->find();
                $A__AAAAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A__AAAAA;
            $AA_A_A_['cloud_warehouse']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['appoint']);
            $A_A_____=$LcytII6;
            if (empty($A_A_____)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A_____=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxku:
            unset($LcytII6);
            $LcytII6="count";
            $A_AA___AA=$LcytII6;
            $LcyeFI6=$A_AA___AA($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AA__A__=$LcytII6;
                $LcyeFI6=$A_AA__A__($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                unset($LcyEc2);
                $LcyEc2=array();
                foreach($A______A as $A_A____A=>$A_A___A_){$LcyEc2[$A_A____A]=$A_A___A_;};
                $Lcy2i=0;
                Lcyxkp:
                unset($LcytII6);
                $LcytII6="count";
                $A_AA____A=$LcytII6;
                $LcyeFI6=$A_AA____A($LcyEc2);
                if ($Lcy2i<$LcyeFI6) {
                    unset($LcytII6);
                    $LcytII6="array_keys";
                    $A_AA___A_=$LcytII6;
                    $LcyeFI6=$A_AA___A_($LcyEc2);
                    unset($LcytII6);
                    $LcytII6=$LcyeFI6;
                    $A_A____A=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$A_A____A[$Lcy2i];
                    $A_A____A=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$LcyEc2[$A_A____A];
                    $A_A___A_=$LcytII6;
                    $LcyvPI6='level' . $AAA_AAA['id'];
                    $LcyvPI7='level' . $A_A___A_['id'];
                    unset($LcytII8);
                    $LcytII8=$A_A___A_['id'];
                    unset($LcytII6);
                    $LcytII6=$LcytII8;
                    $A_A_____[$LcyvPI6][$LcyvPI7]['id']=$LcytII6;
                    $LcyvPI6='level' . $AAA_AAA['id'];
                    $LcyvPI7='level' . $A_A___A_['id'];
                    $LcyvPvPI8='level' . $AAA_AAA['id'];
                    $LcyvPvPI9='level' . $A_A___A_['id'];
                    unset($LcytIIA);
                    $LcytIIA=intval($A_A_____[$LcyvPvPI8][$LcyvPvPI9]['num']);
                    unset($LcytII6);
                    $LcytII6=$LcytIIA;
                    $A_A_____[$LcyvPI6][$LcyvPI7]['num']=$LcytII6;
                    $LcyvPI6='level' . $AAA_AAA['id'];
                    $LcyvPI7='level' . $A_A___A_['id'];
                    $LcyvPvPI8='level' . $AAA_AAA['id'];
                    $LcyvPvPI9='level' . $A_A___A_['id'];
                    unset($LcytIIA);
                    $LcytIIA=intval($A_A_____[$LcyvPvPI8][$LcyvPvPI9]['money']);
                    unset($LcytII6);
                    $LcytII6=$LcytIIA;
                    $A_A_____[$LcyvPI6][$LcyvPI7]['money']=$LcytII6;
                    $Lcy2i=$Lcy2i+1;
                    goto Lcyxkp;
                }
                $Lcy1i=$Lcy1i+1;
                goto Lcyxku;
            }
            unset($LcytII6);
            $LcytII6=$A_A_____;
            $A_______['appoint']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['directpush_achievement']);
            $A_A___AA=$LcytII6;
            if (empty($A_A___AA)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A___AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A___AA;
            $A_______['directpush_achievement']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['directpush_achievement_level']);
            $A_A__A__=$LcytII6;
            if (empty($A_A__A__)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A__A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A__A__;
            $A_______['directpush_achievement_level']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['directpush_jiandan']);
            $A_A__A_A=$LcytII6;
            if (empty($A_A__A_A)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A__A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A__A_A;
            $A_______['directpush_jiandan']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['below']);
            $A_A__AA_=$LcytII6;
            if (empty($A_A__AA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['money']='';
                $LcyzAvPI7=array();
                $LcyzAvPI7['money']='';
                $LcyzAI8=array();
                $LcyzAI8[]=$LcyzAvPI6;
                $LcyzAI8[]=$LcyzAvPI7;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $A_A__AA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A__AA_;
            $A_______['below']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['team_building']);
            $A_A__AAA=$LcytII6;
            if (empty($A_A__AAA)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A__AAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A__AAA;
            $A_______['team_building']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_______['team_building_level']);
            $A_A_A___=$LcytII6;
            if (empty($A_A_A___)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_A_A___=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A_A___;
            $A_______['team_building_level']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_signin")->where($LcyzAvPI6)->find();
            $A_A_A__A=$LcytII6;
            if (empty($A_A_A__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_signin")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_signin")->where($LcyzAvPI6)->find();
                $A_A_A__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A_A_A__A['continuity_signin_rule']);
            $A_A_A__A['continuity_signin_rule']=$LcytII6;
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A_A_A__A['continuity_signin_rule'] as $A_A____A=>&$A_A___A_){$LcyEc1[$A_A____A]=&$A_A___A_;};
            unset($LcytII6);
            $LcytII6="is_array";
            $A_AA__AAA=$LcytII6;
            $LcyeFI6=$A_AA__AAA($A_A_A__A['continuity_signin_rule']);
            if ($LcyeFI6) {
                unset($LcytII6);
                $LcytII6=&$LcyEc1;
                $A_A_A__A['continuity_signin_rule']=&$LcytII6;
            }
            $Lcy1i=0;
            Lcyxli:
            unset($LcytII6);
            $LcytII6="count";
            $A_AA__A_A=$LcytII6;
            $LcyeFI6=$A_AA__A_A($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AA__AA_=$LcytII6;
                $LcyeFI6=$A_AA__AA_($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=$A_A____A[$Lcy1i];
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=&$LcyEc1[$A_A____A];
                $A_A___A_=&$LcytII6;
                unset($LcytII6);
                $LcytII6=cdnurl($A_A___A_['icon']);
                $A_A___A_['icon']=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxli;
            }
            unset($A_A___A_);
            if (empty($A_A_A__A['signin_icon'])) {
                unset($LcytII6);
                $LcytII6="/assets/images/plugin/signin/signin_icon.png";
                $A_A_A__A['signin_icon']=$LcytII6;
            }
            if (empty($A_A_A__A['btn_right_image'])) {
                unset($LcytII6);
                $LcytII6="/assets/images/plugin/signin/btn_right_image.png";
                $A_A_A__A['btn_right_image']=$LcytII6;
            }
            if (empty($A_A_A__A['haowu_recommend_image'])) {
                unset($LcytII6);
                $LcytII6="/assets/images/plugin/signin/haowu_recommend_image.png";
                $A_A_A__A['haowu_recommend_image']=$LcytII6;
            }
            if (empty($A_A_A__A['pop_image'])) {
                unset($LcytII6);
                $LcytII6="/assets/images/plugin/signin/pop_image.png";
                $A_A_A__A['pop_image']=$LcytII6;
            }
            if (empty($A_A_A__A['signin_reward_icon'])) {
                unset($LcytII6);
                $LcytII6="/assets/images/plugin/signin/signin_reward_icon.png";
                $A_A_A__A['signin_reward_icon']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['signin_reward_icon']);
            $A_A_A__A['signin_reward_icon']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['signin_icon']);
            $A_A_A__A['signin_icon']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['pop_image']);
            $A_A_A__A['pop_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['haowu_recommend_image']);
            $A_A_A__A['haowu_recommend_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['btn_right_image']);
            $A_A_A__A['btn_right_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A__A['bg']);
            $A_A_A__A['bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6="explode";
            $A_AA_A___=$LcytII6;
            $LcyeFI6=$A_AA_A___(",",$A_A_A__A['signin_on_color']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A_A_A__A['signin_on_color']=$LcytII6;
            unset($LcytII6);
            $LcytII6="round";
            $A_AA_A__A=$LcytII6;
            $LcyeFI6=$A_AA_A__A($A_A_A__A['signin_reward'],2);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A_A_A__A['signin_reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_A_A__A;
            $AA_A_A_['signin']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_pintuan")->where($LcyzAvPI6)->find();
            $A_A_A_A_=$LcytII6;
            if (empty($A_A_A_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_pintuan")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_pintuan")->where($LcyzAvPI6)->find();
                $A_A_A_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($A_A_A_A_['bg']);
            $A_A_A_A_['bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6="explode";
            $A_AA_A_A_=$LcytII6;
            $LcyeFI6=$A_AA_A_A_(",",$A_A_A_A_['bg_color']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A_A_A_A_['bg_color']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_A_A_A_;
            $AA_A_A_['pintuan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sinterest")->where($LcyzAvPI6)->find();
            $A_A_A_AA=$LcytII6;
            if (empty($A_A_A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_sinterest")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sinterest")->where($LcyzAvPI6)->find();
                $A_A_A_AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A_A_A_AA['settlement_currency']);
            $A_A_A_AA['settlement_currency']=$LcytII6;
            $LcyzAI6=array();
            $LcyzAI6[]=1;
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A_A_A_AA['settlement_currency']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_A_A_AA;
            $AA_A_A_['sinterest']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_chaoyue")->where($LcyzAvPI6)->find();
            $A_A_AA__=$LcytII6;
            if (empty($A_A_AA__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_chaoyue")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_chaoyue")->where($LcyzAvPI6)->find();
                $A_A_AA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_A_AA__;
            $AA_A_A_['chaoyue']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_ladderpingji")->where($LcyzAvPI6)->find();
            $A_A_AA_A=$LcytII6;
            if (empty($A_A_AA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_ladderpingji")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_ladderpingji")->where($LcyzAvPI6)->find();
                $A_A_AA_A=$LcytII6;
            }
            $LcyI6=!empty($A_A_AA_A['rule']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A_A_AA_A['rule']);
                $A_A_AAA_=$LcytII6;
                goto Lcyxm8;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A_A_AAA_=$LcytII6;
            Lcyxm8:
            $LcyI6=!empty($A_A_AA_A['reward_source']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A_A_AA_A['reward_source']);
                $A_A_AAAA=$LcytII6;
                goto Lcyxma;
            }
            $LcyzAI6=array();
            $LcyzAI6[]=1;
            $LcyzAI6[]=2;
            $LcyzAI6[]=4;
            $LcyzAI6[]=5;
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A_A_AAAA=$LcytII6;
            Lcyxma:
            unset($LcytII6);
            $LcytII6=$A_A_AAA_;
            $A_A_AA_A['rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_A_AAAA;
            $A_A_AA_A['reward_source']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_A_AA_A;
            $AA_A_A_['ladderpingji']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_merchant_set")->where($LcyzAvPI6)->find();
            $A_AA____=$LcytII6;
            if (empty($A_AA____)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_merchant_set")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_merchant_set")->where($LcyzAvPI6)->find();
                $A_AA____=$LcytII6;
            }
            $LcyI6=!empty($A_AA____['apply_condition']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A_AA____['apply_condition']);
                $A_AA___A=$LcytII6;
                goto Lcyxme;
            }
            $LcyzAvPI6=array();
            $LcyzAvPI6['level0']='';
            $LcyzAI7=array();
            $LcyzAI7['goods']='';
            $LcyzAI7['zhitui_level']=$LcyzAvPI6;
            $LcyzAI7['zhitui_user']='';
            $LcyzAI7['team']='';
            $LcyzAI7['consumption_amount']='';
            unset($LcytII6);
            $LcytII6=$LcyzAI7;
            $A_AA___A=$LcytII6;
            Lcyxme:
            if (is_null($A_AA___A['consumption_amount'])) {
                unset($LcytII6);
                $LcytII6='';
                $A_AA___A['consumption_amount']=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxmk:
            unset($LcytII6);
            $LcytII6="count";
            $A_AA_A_AA=$LcytII6;
            $LcyeFI6=$A_AA_A_AA($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AA_AA__=$LcytII6;
                $LcyeFI6=$A_AA_AA__($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                $LcyvPvPI6='level' . $AAA_AAA['id'];
                if (is_null($A_AA___A['zhitui_level'][$LcyvPvPI6])) {
                    $LcyvPI6='level' . $AAA_AAA['id'];
                    unset($LcytII7);
                    $LcytII7='';
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $A_AA___A['zhitui_level'][$LcyvPI6]=$LcytII6;
                }
                $Lcy1i=$Lcy1i+1;
                goto Lcyxmk;
            }
            unset($LcytII6);
            $LcytII6=$A_AA___A;
            $A_AA____['apply_condition']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AA____['withdrawal'];
            $A_AA__A_=$LcytII6;
            $LcyI6=!empty($A_AA__A_);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A_AA__A_);
                $A_AA__A_=$LcytII6;
                goto Lcyxmt;
            }
            $LcyzAvPI6=array();
            $LcyzAI7=array();
            $LcyzAI7['status']=0;
            $LcyzAI7['max']=0;
            $LcyzAI7['min']=0;
            $LcyzAI7['integer_multiple']=0;
            $LcyzAI7['service_charge']=0;
            $LcyzAI7['fixed_service_charge']=0;
            $LcyzAI7['type']=$LcyzAvPI6;
            unset($LcytII6);
            $LcytII6=$LcyzAI7;
            $A_AA__A_=$LcytII6;
            Lcyxmt:
            if (is_null($A_AA__A_['fixed_service_charge'])) {
                unset($LcytII6);
                $LcytII6=0;
                $A_AA__A_['fixed_service_charge']=$LcytII6;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A_AA__AA=$LcytII6;
            $LcyI6=!empty($A_AA__A_['type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AA_AA_A=$LcytII6;
                $LcyeFI6=$A_AA_AA_A(1,$A_AA__A_['type']);
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AA_AAA_=$LcytII6;
                $LcyeFI6=$A_AA_AAA_(2,$A_AA__A_['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A_AA__AA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AA_AAAA=$LcytII6;
                $LcyeFI6=$A_AA_AAAA(3,$A_AA__A_['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A_AA__AA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAA____=$LcytII6;
                $LcyeFI6=$A_AAA____(4,$A_AA__A_['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $A_AA__AA[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAA___A=$LcytII6;
                $LcyeFI6=$A_AAA___A(5,$A_AA__A_['type']);
                if($LcyeFI6)goto LcyeWjgxn9;
                goto Lcyxmx;
                LcyeWjgxn9:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_AA__AA[]=$LcytII6;
            }
            Lcyxmx:
            unset($LcytII6);
            $LcytII6=$A_AA__AA;
            $A_AA__A_['withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AA__A_;
            $A_AA____['withdrawal']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_AA____['banner']);
            $A_AA____['banner']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AA____;
            $AA_A_A_['merchant']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_crazy")->where($LcyzAvPI6)->find();
            $A_AA_A__=$LcytII6;
            if (empty($A_AA_A__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_crazy")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_crazy")->where($LcyzAvPI6)->find();
                $A_AA_A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AA_A__;
            $AA_A_A_['crazy']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sconnection")->where($LcyzAvPI6)->find();
            $A_AA_A_A=$LcytII6;
            if (empty($A_AA_A_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_sconnection")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sconnection")->where($LcyzAvPI6)->find();
                $A_AA_A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($A_AA_A_A['apply_upgrade_bg']);
            $A_AA_A_A['apply_upgrade_bg']=$LcytII6;
            $LcyI6=!empty($A_AA_A_A['upgrade_commission']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($A_AA_A_A['upgrade_commission']);
                $A_AA_AA_=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $A_A____A=>$A_A___A_){$LcyEc1[$A_A____A]=$A_A___A_;};
            $Lcy1i=0;
            Lcyxng:
            unset($LcytII6);
            $LcytII6="count";
            $A_AAA__AA=$LcytII6;
            $LcyeFI6=$A_AAA__AA($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AAA_A__=$LcytII6;
                $LcyeFI6=$A_AAA_A__($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=$A_A____A[$Lcy1i];
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$A_A____A];
                $A_A___A_=$LcytII6;
                $LcyvPI6='level' . $A_A___A_['id'];
                $LcyvPvPI7='level' . $A_A___A_['id'];
                unset($LcytII6);
                $LcytII6="round";
                $A_AAA__A_=$LcytII6;
                $LcyeFI6=$A_AAA__A_($A_AA_AA_[$LcyvPvPI7],2);
                unset($LcytII8);
                $LcytII8=$LcyeFI6;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A_AA_AA_[$LcyvPI6]=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxng;
            }
            unset($LcytII6);
            $LcytII6=$A_AA_AA_;
            $A_AA_A_A['upgrade_commission']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AA_A_A;
            $AA_A_A_['sconnection']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_rebate_pintuan")->where($LcyzAvPI6)->find();
            $A_AA_AAA=$LcytII6;
            if (empty($A_AA_AAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_rebate_pintuan")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_rebate_pintuan")->where($LcyzAvPI6)->find();
                $A_AA_AAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AA_AAA;
            $AA_A_A_['rebate_pintuan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_npingji")->where($LcyzAvPI6)->find();
            $A_AAA___=$LcytII6;
            if (empty($A_AAA___)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_npingji")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_npingji")->where($LcyzAvPI6)->find();
                $A_AAA___=$LcytII6;
            }
            if (empty($A_AAA___['deduct_item'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $A_AAA___['deduct_item']=$LcytII6;
                goto Lcyxnp;
            }
            unset($LcytII6);
            $LcytII6="explode";
            $A_AAA_A_A=$LcytII6;
            $LcyeFI6=$A_AAA_A_A(",",$A_AAA___['deduct_item']);
            unset($LcytII6);
            $LcytII6=$LcyeFI6;
            $A_AAA___['deduct_item']=$LcytII6;
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $A_AAA__A=$LcytII6;
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A_AAA___['deduct_item'] as $A_A____A=>$A_A___A_){$LcyEc1[$A_A____A]=$A_A___A_;};
            $Lcy1i=0;
            Lcyxnt:
            unset($LcytII6);
            $LcytII6="count";
            $A_AAA_AA_=$LcytII6;
            $LcyeFI6=$A_AAA_AA_($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $A_AAA_AAA=$LcytII6;
                $LcyeFI6=$A_AAA_AAA($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=$A_A____A[$Lcy1i];
                $A_A____A=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$A_A____A];
                $A_A___A_=$LcytII6;
                if (intval($A_A___A_)>0) {
                    unset($LcytII6);
                    $LcytII6=intval($A_A___A_);
                    $A_AAA__A[]=$LcytII6;
                }
                $Lcy1i=$Lcy1i+1;
                goto Lcyxnt;
            }
            unset($LcytII6);
            $LcytII6=$A_AAA__A;
            $A_AAA___['deduct_item']=$LcytII6;
            Lcyxnp:
            unset($LcytII6);
            $LcytII6=$A_AAA___;
            $AA_A_A_['npingji']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_txabonus")->where($LcyzAvPI6)->find();
            $A_AAA_A_=$LcytII6;
            if (empty($A_AAA_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_txabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_txabonus")->where($LcyzAvPI6)->find();
                $A_AAA_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AAA_A_;
            $AA_A_A_['txabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_capitalpool")->where($LcyzAvPI6)->find();
            $A_AAA_AA=$LcytII6;
            if (empty($A_AAA_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_capitalpool")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_capitalpool")->where($LcyzAvPI6)->find();
                $A_AAA_AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A_AAA_AA['rule']);
            $A_AAA_AA['rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($A_AAA_AA['manual_abonus']);
            $A_AAAA__=$LcytII6;
            if (empty($A_AAAA__)) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['type']=0;
                $LcyzAI7['condition_goods']=$LcyzAvPI6;
                $LcyzAI7['abonus_money']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $A_AAAA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AAAA__;
            $A_AAA_AA['manual_abonus']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AAA_AA;
            $AA_A_A_['capitalpool']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_paihangbang")->where($LcyzAvPI6)->find();
            $A_AAAA_A=$LcytII6;
            if (empty($A_AAAA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_paihangbang")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_paihangbang")->where($LcyzAvPI6)->find();
                $A_AAAA_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($A_AAAA_A['reward_rule']);
            $A_AAAA_A['reward_rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_AAAA_A['bg_image']);
            $A_AAAA_A['bg_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($A_AAAA_A['banner_image']);
            $A_AAAA_A['banner_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_AAAA_A;
            $AA_A_A_['paihangbang']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_super_maihuo")->where($LcyzAvPI6)->find();
            $A_AAAAA_=$LcytII6;
            if (empty($A_AAAAA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_super_maihuo")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_super_maihuo")->where($LcyzAvPI6)->find();
                $A_AAAAA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AAAAA_;
            $AA_A_A_['super_maihuo']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_pyramid")->where($LcyzAvPI6)->find();
            $A_AAAAAA=$LcytII6;
            if (empty($A_AAAAAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_pyramid")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_pyramid")->where($LcyzAvPI6)->find();
                $A_AAAAAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$A_AAAAAA;
            $AA_A_A_['pyramid']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sverify")->where($LcyzAvPI6)->find();
            $AA______=$LcytII6;
            if (empty($AA______)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_sverify")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sverify")->where($LcyzAvPI6)->find();
                $AA______=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA______['query_success_image']);
            $AA______['query_success_image']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA______['query_fail_image']);
            $AA______['query_fail_image']=$LcytII6;
            $LcyI6=$_SERVER['HTTP_HOST'] . "/sverify";
            unset($LcytII7);
            $LcytII7=$LcyI6;
            unset($LcytII6);
            $LcytII6=$LcytII7;
            $AA______['qrcode_rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6="plugin/sverify/result";
            $AA______['qrcode_page']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA______;
            $AA_A_A_['sverify']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_laddermanage")->where($LcyzAvPI6)->find();
            $AA_____A=$LcytII6;
            if (empty($AA_____A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_laddermanage")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_laddermanage")->where($LcyzAvPI6)->find();
                $AA_____A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA_____A['rule']);
            $AA_____A['rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_____A;
            $AA_A_A_['laddermanage']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_yajin")->where($LcyzAvPI6)->find();
            $AA____A_=$LcytII6;
            if (empty($AA____A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_yajin")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_yajin")->where($LcyzAvPI6)->find();
                $AA____A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA____A_['refund'];
            $AA____AA=$LcytII6;
            $LcyI6=!empty($AA____AA);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AA____AA);
                $AA____AA=$LcytII6;
                goto Lcyxol;
            }
            $LcyzAvPI6=array();
            $LcyzAI7=array();
            $LcyzAI7['status']=0;
            $LcyzAI7['type']=$LcyzAvPI6;
            unset($LcytII6);
            $LcytII6=$LcyzAI7;
            $AA____AA=$LcytII6;
            Lcyxol:
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA___A__=$LcytII6;
            $LcyI6=!empty($AA____AA['type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAAA___=$LcytII6;
                $LcyeFI6=$A_AAAA___(1,$AA____AA['type']);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['balance']) {
                        $LcyvPI6=$AA_A_A_['texts']['balance'];
                        goto Lcyxor;
                    }
                    $LcyvPI6="余额";
                    Lcyxor:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='1';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $AA___A__[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAAA__A=$LcytII6;
                $LcyeFI6=$A_AAAA__A(2,$AA____AA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA___A__[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAAA_A_=$LcytII6;
                $LcyeFI6=$A_AAAA_A_(3,$AA____AA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA___A__[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAAA_AA=$LcytII6;
                $LcyeFI6=$A_AAAA_AA(4,$AA____AA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AA___A__[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $A_AAAAA__=$LcytII6;
                $LcyeFI6=$A_AAAAA__(5,$AA____AA['type']);
                if($LcyeFI6)goto LcyeWjgxp1;
                goto Lcyxon;
                LcyeWjgxp1:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA___A__[]=$LcytII6;
            }
            Lcyxon:
            unset($LcytII6);
            $LcytII6=$AA___A__;
            $AA____AA['refund_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA____AA;
            $AA____A_['refund']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA____A_;
            $AA_A_A_['yajin']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_smaterial")->where($LcyzAvPI6)->find();
            $AA___A_A=$LcytII6;
            if (empty($AA___A_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_smaterial")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_smaterial")->where($LcyzAvPI6)->find();
                $AA___A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA___A_A;
            $AA_A_A_['smaterial']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_qwen")->where($LcyzAvPI6)->find();
            $AA___AA_=$LcytII6;
            if (empty($AA___AA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_qwen")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_qwen")->where($LcyzAvPI6)->find();
                $AA___AA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA___AA_["levels"]);
            $AA___AA_["levels"]=$LcytII6;
            if (empty($AA___AA_['levels'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA___AA_['levels']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA___AA_;
            $AA_A_A_['qwen']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_shuziren")->where($LcyzAvPI6)->find();
            $AA___AAA=$LcytII6;
            if (empty($AA___AAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_shuziren")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_shuziren")->where($LcyzAvPI6)->find();
                $AA___AAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA___AAA["levels"]);
            $AA___AAA["levels"]=$LcytII6;
            if (empty($AA___AAA['levels'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA___AAA['levels']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA___AAA["btn_bg"]);
            $AA__A___=$LcytII6;
            if (empty($AA__A___)) {
                $LcyzAI6=array();
                $LcyzAI6['btn1']='';
                $LcyzAI6['btn2']='';
                $LcyzAI6['btn3']='';
                $LcyzAI6['btn4']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA__A___=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($AA__A___['btn1']);
            $AA__A___['btn1']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA__A___['btn2']);
            $AA__A___['btn2']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA__A___['btn3']);
            $AA__A___['btn3']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AA__A___['btn4']);
            $AA__A___['btn4']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__A___;
            $AA___AAA['btn_bg']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA___AAA;
            $AA_A_A_['shuziren']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_contribution")->where($LcyzAvPI6)->find();
            $AA__A__A=$LcytII6;
            if (empty($AA__A__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_contribution")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_contribution")->where($LcyzAvPI6)->find();
                $AA__A__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA__A__A["source"]);
            $AA__A__A["source"]=$LcytII6;
            if (empty($AA__A__A['source'])) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['option']=$LcyzAvPI6;
                $LcyzAI7['rate1']='';
                $LcyzAI7['rate2']='';
                $LcyzAI7['rate3']='';
                $LcyzAI7['rate4']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $AA__A__A['source']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA__A__A;
            $AA_A_A_['contribution']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_gift")->where($LcyzAvPI6)->find();
            $AA__A_A_=$LcytII6;
            if (empty($AA__A_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_gift")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_gift")->where($LcyzAvPI6)->find();
                $AA__A_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA__A_A_;
            $AA_A_A_['gift']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_chat")->where($LcyzAvPI6)->find();
            $AA__A_AA=$LcytII6;
            if (empty($AA__A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_chat")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_chat")->where($LcyzAvPI6)->find();
                $AA__A_AA=$LcytII6;
            }
            if (empty($AA__A_AA['port'])) {
                unset($LcytII6);
                $LcytII6="2000";
                $AA__A_AA['port']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=gethostbyname(gethostname());
            $AA__AA__=$LcytII6;
            $LcyI6="wss:" . $_SERVER['HTTP_HOST'];
            unset($LcytII7);
            $LcytII7=$LcyI6;
            unset($LcytII6);
            $LcytII6=$LcytII7;
            $AA__A_AA['websocket_wxapp_url']=$LcytII6;
            $LcyI6="ws:" . $AA__AA__;
            $LcyI7=$LcyI6 . ":2000";
            unset($LcytII8);
            $LcytII8=$LcyI7;
            unset($LcytII6);
            $LcytII6=$LcytII8;
            $AA__A_AA['websocket_url']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__A_AA;
            $AA_A_A_['chat']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_activity")->where($LcyzAvPI6)->find();
            $AA__AA_A=$LcytII6;
            if (empty($AA__AA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_activity")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_activity")->where($LcyzAvPI6)->find();
                $AA__AA_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA__AA_A;
            $AA_A_A_['activity']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_repurchase_jiandan")->where($LcyzAvPI6)->find();
            $AA__AAA_=$LcytII6;
            if (empty($AA__AAA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_repurchase_jiandan")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_repurchase_jiandan")->where($LcyzAvPI6)->find();
                $AA__AAA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA__AAA_;
            $AA_A_A_['repurchase_jiandan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_below_welfare")->where($LcyzAvPI6)->find();
            $AA__AAAA=$LcytII6;
            if (empty($AA__AAAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_below_welfare")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_below_welfare")->where($LcyzAvPI6)->find();
                $AA__AAAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA__AAAA['reward']);
            $AA_A____=$LcytII6;
            if (empty($AA_A____)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['money']='';
                $LcyzAvPI7=array();
                $LcyzAvPI7['money']='';
                $LcyzAI8=array();
                $LcyzAI8[]=$LcyzAvPI6;
                $LcyzAI8[]=$LcyzAvPI7;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $AA_A____=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A____;
            $AA__AAAA['reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA__AAAA;
            $AA_A_A_['below_welfare']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_saward")->where($LcyzAvPI6)->find();
            $AA_A___A=$LcytII6;
            if (empty($AA_A___A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_saward")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_saward")->where($LcyzAvPI6)->find();
                $AA_A___A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A___A['reward']);
            $AA_A____=$LcytII6;
            if (empty($AA_A____)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A____=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A____;
            $AA_A___A['reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_A___A;
            $AA_A_A_['saward']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_leveljicha")->where($LcyzAvPI6)->find();
            $AA_A__A_=$LcytII6;
            if (empty($AA_A__A_)) {
                $LcyzAvPI7=array();
                $LcyzAvPI7['uniacid']=$A________;
                $LcyzAvPI7['status']=intval($A_______['level_jicha']);
                Db::name("bbfx_leveljicha")->insert($LcyzAvPI7);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_leveljicha")->where($LcyzAvPI6)->find();
                $AA_A__A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A__A_;
            $AA_A_A_['leveljicha']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sachievement")->where($LcyzAvPI6)->find();
            $AA_A__AA=$LcytII6;
            if (empty($AA_A__AA)) {
                $LcyzAvPI7=array();
                $LcyzAvPI7['uniacid']=$A________;
                $LcyzAvPI7['status']=intval($A_______['score_achievement']);
                Db::name("bbfx_sachievement")->insert($LcyzAvPI7);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sachievement")->where($LcyzAvPI6)->find();
                $AA_A__AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A__AA;
            $AA_A_A_['sachievement']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_mergelevel")->where($LcyzAvPI6)->find();
            $AA_A_A__=$LcytII6;
            if (empty($AA_A_A__)) {
                $LcyzAvPI7=array();
                $LcyzAvPI7['uniacid']=$A________;
                $LcyzAvPI7['status']=intval($A_______['is_mergelevel']);
                Db::name("bbfx_mergelevel")->insert($LcyzAvPI7);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_mergelevel")->where($LcyzAvPI6)->find();
                $AA_A_A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A_A__;
            $AA_A_A_['mergelevel']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_scorereward")->where($LcyzAvPI6)->find();
            $AA_A_A_A=$LcytII6;
            if (empty($AA_A_A_A)) {
                $LcyzAvPI8=array();
                $LcyzAvPI8['uniacid']=$A________;
                $LcyzAvPI8['status']=intval($A_______['settlement_score']);
                $LcyzAvPI8['reward_rate']=intval($A_______['settlement_score_rate']);
                Db::name("bbfx_scorereward")->insert($LcyzAvPI8);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_scorereward")->where($LcyzAvPI6)->find();
                $AA_A_A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A_A_A;
            $AA_A_A_['scorereward']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_fenxiaoscore")->where($LcyzAvPI6)->find();
            $AA_A_AA_=$LcytII6;
            if (empty($AA_A_AA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_fenxiaoscore")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_fenxiaoscore")->where($LcyzAvPI6)->find();
                $AA_A_AA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A_AA_;
            $AA_A_A_['fenxiaoscore']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_form_set")->where($LcyzAvPI6)->find();
            $AA_A_AAA=$LcytII6;
            if (empty($AA_A_AAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_form_set")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_form_set")->where($LcyzAvPI6)->find();
                $AA_A_AAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_A_AAA;
            $AA_A_A_['form']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_workorder_set")->where($LcyzAvPI6)->find();
            $AA_AA___=$LcytII6;
            if (empty($AA_AA___)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_workorder_set")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_workorder_set")->where($LcyzAvPI6)->find();
                $AA_AA___=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_AA___;
            $AA_A_A_['workorder']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_pingji")->where($LcyzAvPI6)->find();
            $AA_AA__A=$LcytII6;
            if (empty($AA_AA__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                $LcyzAvPI6['status']=$A_______['is_pingji'];
                $LcyzAvPI6['pingji_calculate']=$A_______['pingji_calculate'];
                $LcyzAvPI6['pingji_layer']=$A_______['pingji_layer'];
                $LcyzAvPI6['pingji_type']=$A_______['pingji_type'];
                $LcyzAvPI6['pingji_reward_num']=$A_______['pingji_reward_num'];
                Db::name("bbfx_pingji")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_pingji")->where($LcyzAvPI6)->find();
                $AA_AA__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_AA__A;
            $AA_A_A_['pingji']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_abonus")->where($LcyzAvPI6)->find();
            $AA_AA_A_=$LcytII6;
            if (empty($AA_AA_A_)) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_abonus'];
                $LcyzAI6['abonus_rule']=$A_______['abonus_rule'];
                $LcyzAI6['is_abonus_gld']=$A_______['is_abonus_gld'];
                $LcyzAI6['is_abonus_out_amount']=$A_______['is_abonus_out_amount'];
                $LcyzAI6['settlement_abonus_stype']=$A_______['settlement_abonus_stype'];
                $LcyzAI6['abonus']=$A_______['abonus'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AA_AA=$LcytII6;
                Db::name("bbfx_abonus")->insert($AA_AA_AA);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_abonus")->where($LcyzAvPI6)->find();
                $AA_AA_A_=$LcytII6;
            }
            $LcyzAvPI6=array();
            $LcyzAvPI6['uniacid']=$A________;
            $LcyzAvPI7=array();
            $LcyzAvPI7[]='id';
            $LcyzAvPI7[]='single_purchase_money';
            $LcyzAvPI7[]='return_rate';
            $LcyzAvPI7[]='name';
            $LcyzAvPI7[]='abonus_rate';
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_fenxiao_abonus_rule")->where($LcyzAvPI6)->field($LcyzAvPI7)->order("single_purchase_money asc")->select();
            $AA_AAA__=$LcytII6;
            if (empty($AA_AAA__)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AAA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_AAA__;
            $AA_AA_A_['rule_list']=$LcytII6;
            $LcyI6=!empty($AA_AA_A_['abonus']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AA_AA_A_['abonus']);
                $AA_AAA_A=$LcytII6;
                goto Lcyxql;
            }
            $LcyzAI6=array();
            $LcyzAI6['condition_type']=1;
            $LcyzAI6['achievement_calculate']=0;
            $LcyzAI6['reward_calculate']=0;
            $LcyzAI6['qj_abonus_reward']='';
            $LcyzAI6['contribute_status']=0;
            $LcyzAI6['contribute_abonus_reward']='';
            $LcyzAI6['big_market_achievement']='';
            $LcyzAI6['small_market_achievement']='';
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_AAA_A=$LcytII6;
            Lcyxql:
            if (is_null($AA_AAA_A['achievement_calculate'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AAA_A['achievement_calculate']=$LcytII6;
            }
            if (is_null($AA_AAA_A['reward_calculate'])) {
                unset($LcytII6);
                $LcytII6=0;
                $AA_AAA_A['reward_calculate']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AA_AAA_A;
            $AA_AA_A_['abonus']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_AA_A_;
            $AA_A_A_['abonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_ladderabonus")->where($LcyzAvPI6)->find();
            $AA_AAAA_=$LcytII6;
            if (empty($AA_AAAA_)) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_ladder_abonus'];
                $LcyzAI6['is_ladder_abonus_gld']=$A_______['is_ladder_abonus_gld'];
                $LcyzAI6['ladder_abonus_mode']=$A_______['ladder_abonus_mode'];
                $LcyzAI6['is_deduct_daquachievement']=$A_______['is_deduct_daquachievement'];
                $LcyzAI6['ladder_abonus']=$A_______['ladder_abonus'];
                $LcyzAI6['ladder_abonus_multiple']=$A_______['ladder_abonus_multiple'];
                $LcyzAI6['is_ladder_abonus_pingji']=$A_______['is_ladder_abonus_pingji'];
                $LcyzAI6['ladder_abonus_pingji_rate']=$A_______['ladder_abonus_pingji_rate'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_AAAAA=$LcytII6;
                Db::name("bbfx_ladderabonus")->insert($AA_AAAAA);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_ladderabonus")->where($LcyzAvPI6)->find();
                $AA_AAAA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA_AAAA_['ladder_abonus']);
            $AAA_____=$LcytII6;
            if (empty($AAA_____)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_____=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_____;
            $AA_AAAA_['ladder_abonus']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AA_AAAA_['ladder_abonus_multiple']);
            $AAA____A=$LcytII6;
            if (empty($AAA____A)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA____A=$LcytII6;
            }
            $LcyI6=!empty($AAA____A);
            if ($LcyI6) {
                unset($LcyEc1);
                $LcyEc1=array();
                foreach($AAA____A as $AAA_AA_=>&$AAA_AAA){$LcyEc1[$AAA_AA_]=&$AAA_AAA;};
                unset($LcytII6);
                $LcytII6="is_array";
                $A_AAAAAAA=$LcytII6;
                $LcyeFI6=$A_AAAAAAA($AAA____A);
                if ($LcyeFI6) {
                    unset($LcytII6);
                    $LcytII6=&$LcyEc1;
                    $AAA____A=&$LcytII6;
                }
                $Lcy1i=0;
                Lcyxr4:
                unset($LcytII6);
                $LcytII6="count";
                $A_AAAAA_A=$LcytII6;
                $LcyeFI6=$A_AAAAA_A($LcyEc1);
                if ($Lcy1i<$LcyeFI6) {
                    unset($LcytII6);
                    $LcytII6="array_keys";
                    $A_AAAAAA_=$LcytII6;
                    $LcyeFI6=$A_AAAAAA_($LcyEc1);
                    unset($LcytII6);
                    $LcytII6=$LcyeFI6;
                    $AAA_AA_=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$AAA_AA_[$Lcy1i];
                    $AAA_AA_=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=&$LcyEc1[$AAA_AA_];
                    $AAA_AAA=&$LcytII6;
                    if (empty($AAA_AAA['levels'])) {
                        $LcyzAI6=array();
                        unset($LcytII6);
                        $LcytII6=$LcyzAI6;
                        $AAA_AAA['levels']=$LcytII6;
                    }
                    if (empty($AAA_AAA['users'])) {
                        $LcyzAI6=array();
                        unset($LcytII6);
                        $LcytII6=$LcyzAI6;
                        $AAA_AAA['users']=$LcytII6;
                    }
                    $Lcy1i=$Lcy1i+1;
                    goto Lcyxr4;
                }
                unset($AAA_AAA);
            }
            unset($LcytII6);
            $LcytII6=$AAA____A;
            $AA_AAAA_['ladder_abonus_multiple']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AA_AAAA_;
            $AA_A_A_['ladderabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_floatamount")->where($LcyzAvPI6)->find();
            $AAA___A_=$LcytII6;
            if (empty($AAA___A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_floatamount")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_floatamount")->where($LcyzAvPI6)->find();
                $AAA___A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA___A_;
            $AA_A_A_['floatamount']=$LcytII6;
            unset($LcytII6);
            $LcytII6=\app\common\model\bbfxshop\Luckywheel::getSet();
            $AA_A_A_['luckywheel']=$LcytII6;
            unset($LcytII6);
            $LcytII6=\app\common\model\bbfxshop\Coupon::getSet();
            $AA_A_A_['coupon']=$LcytII6;
            unset($LcytII6);
            $LcytII6=\app\common\model\bbfxshop\TongueDiagnosis::getSet();
            $AA_A_A_['tongue_diagnosis']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_pabonus")->where($LcyzAvPI6)->find();
            $AAA___AA=$LcytII6;
            if (empty($AAA__A__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_pabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_pabonus")->where($LcyzAvPI6)->find();
                $AAA___AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA___AA;
            $AA_A_A_['pabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_management")->where($LcyzAvPI6)->find();
            $AAA__A_A=$LcytII6;
            if (empty($AAA__A_A)) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__AA_=$LcytII6;
                if (!empty($A_______)) {
                    $LcyzAI6=array();
                    $LcyzAI6['uniacid']=$A________;
                    $LcyzAI6['status']=$A_______['is_management'];
                    $LcyzAI6['is_management_assistant_reward']=$A_______['is_management_assistant_reward'];
                    $LcyzAI6['management_type']=$A_______['management_type'];
                    $LcyzAI6['show_month_commission']=$A_______['show_month_commission'];
                    $LcyzAI6['management_jisuan']=$A_______['management_jisuan'];
                    $LcyzAI6['management_remove_daqu']=$A_______['management_remove_daqu'];
                    $LcyzAI6['management_jiesuan_day']=$A_______['management_jiesuan_day'];
                    $LcyzAI6['management_reward']=$A_______['management_reward'];
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AAA__AA_=$LcytII6;
                }
                Db::name("bbfx_management")->insert($AAA__AA_);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_management")->where($LcyzAvPI6)->find();
                $AAA__A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA__A_A['management_reward']);
            $AAA__AAA=$LcytII6;
            if (empty($AAA__AAA)) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__AAA=$LcytII6;
            }
            $LcyI6=!empty($AAA__AAA);
            if ($LcyI6) {
                unset($LcyEc1);
                $LcyEc1=array();
                foreach($AAA__AAA as $AAA_AA_=>&$AAA_AAA){$LcyEc1[$AAA_AA_]=&$AAA_AAA;};
                unset($LcytII6);
                $LcytII6="is_array";
                $AA_____A_=$LcytII6;
                $LcyeFI6=$AA_____A_($AAA__AAA);
                if ($LcyeFI6) {
                    unset($LcytII6);
                    $LcytII6=&$LcyEc1;
                    $AAA__AAA=&$LcytII6;
                }
                $Lcy1i=0;
                Lcyxs2:
                unset($LcytII6);
                $LcytII6="count";
                $AA_______=$LcytII6;
                $LcyeFI6=$AA_______($LcyEc1);
                if ($Lcy1i<$LcyeFI6) {
                    unset($LcytII6);
                    $LcytII6="array_keys";
                    $AA______A=$LcytII6;
                    $LcyeFI6=$AA______A($LcyEc1);
                    unset($LcytII6);
                    $LcytII6=$LcyeFI6;
                    $AAA_AA_=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$AAA_AA_[$Lcy1i];
                    $AAA_AA_=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=&$LcyEc1[$AAA_AA_];
                    $AAA_AAA=&$LcytII6;
                    if (empty($AAA_AAA['achievement'])) {
                        unset($LcytII6);
                        $LcytII6="";
                        $AAA_AAA['achievement']=$LcytII6;
                    }
                    if (empty($AAA_AAA['year_achievement'])) {
                        unset($LcytII6);
                        $LcytII6="";
                        $AAA_AAA['year_achievement']=$LcytII6;
                    }
                    if (empty($AAA_AAA['reward'])) {
                        unset($LcytII6);
                        $LcytII6="";
                        $AAA_AAA['reward']=$LcytII6;
                    }
                    $Lcy1i=$Lcy1i+1;
                    goto Lcyxs2;
                }
                unset($AAA_AAA);
            }
            unset($LcytII6);
            $LcytII6=$AAA__AAA;
            $AAA__A_A['management_reward']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAA__A_A;
            $AA_A_A_['management']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_atransfer")->where($LcyzAvPI6)->find();
            $AAA_A___=$LcytII6;
            if (empty($AAA_A___)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_atransfer")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_atransfer")->where($LcyzAvPI6)->find();
                $AAA_A___=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_A___;
            $AA_A_A_['atransfer']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_queue_award")->where($LcyzAvPI6)->find();
            $AAA_A__A=$LcytII6;
            if (empty($AAA_A__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_queue_award")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_queue_award")->where($LcyzAvPI6)->find();
                $AAA_A__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_A__A['rule']);
            $AAA_A__A['rule']=$LcytII6;
            if (empty($AAA_A__A['rule'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_A__A['rule']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_A__A;
            $AA_A_A_['queue_award']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_jiandan_recommend")->where($LcyzAvPI6)->find();
            $AAA_A_A_=$LcytII6;
            if (empty($AAA_A_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_jiandan_recommend")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_jiandan_recommend")->where($LcyzAvPI6)->find();
                $AAA_A_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_A_A_;
            $AA_A_A_['jiandan_recommend']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_aabonus")->where($LcyzAvPI6)->find();
            $AAA_A_AA=$LcytII6;
            if (empty($AAA_A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_aabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_aabonus")->where($LcyzAvPI6)->find();
                $AAA_A_AA=$LcytII6;
            }
            $LcyI6=!empty($AAA_A_AA['rule']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAA_A_AA['rule']);
                $AAA_A_AA['rule']=$LcytII6;
            }
            if (empty($AAA_A_AA['rule'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_A_AA['rule']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_A_AA;
            $AA_A_A_['aabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_ddashboard")->where($LcyzAvPI6)->find();
            $AAA_AA__=$LcytII6;
            if (empty($AAA_AA__)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_ddashboard")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_ddashboard")->where($LcyzAvPI6)->find();
                $AAA_AA__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_AA__['avatar']);
            $AAA_AA__['avatar']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_AA__['background1']);
            $AAA_AA__['background1']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAA_AA__['background2']);
            $AAA_AA__['background2']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAA_AA__;
            $AA_A_A_['ddashboard']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_apabonus")->where($LcyzAvPI6)->find();
            $AAA_AA_A=$LcytII6;
            if (empty($AAA_AA_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_apabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_apabonus")->where($LcyzAvPI6)->find();
                $AAA_AA_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_AA_A['rule']);
            $AAA_AA_A['rule']=$LcytII6;
            if (empty($AAA_AA_A['rule'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_AA_A['rule']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_AA_A;
            $AA_A_A_['apabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_manabonus")->where($LcyzAvPI6)->find();
            $AAA_AAA_=$LcytII6;
            if (empty($AAA_AAA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_manabonus")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_manabonus")->where($LcyzAvPI6)->find();
                $AAA_AAA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_AAA_['rule']);
            $AAA_AAA_['rule']=$LcytII6;
            if (empty($AAA_AAA_['rule'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_AAA_['rule']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_AAA_;
            $AA_A_A_['manabonus']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_salequota")->where($LcyzAvPI6)->find();
            $AAA_AAAA=$LcytII6;
            if (empty($AAA_AAAA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_salequota")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_salequota")->where($LcyzAvPI6)->find();
                $AAA_AAAA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_AAAA['level']);
            $AAA_AAAA['level']=$LcytII6;
            unset($LcytII6);
            $LcytII6="is_array";
            $AA_____AA=$LcytII6;
            $LcyeFI6=$AA_____AA($AAA_AAAA['level']);
            $LcyI6=!$LcyeFI6;
            if ($LcyI6) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA_AAAA['level']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_AAAA['stock']);
            $AAA_AAAA['stock']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AAA_AAAA['association_stock']);
            $AAA_AAAA['association_stock']=$LcytII6;
            if (empty($AAA_AAAA['stock'])) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['title']='名称1';
                $LcyzAvPI6['unit']='单位1';
                $LcyzAvPI6['reward']='';
                $LcyzAvPI7=array();
                $LcyzAvPI7['title']='名称2';
                $LcyzAvPI7['unit']='单位2';
                $LcyzAvPI7['reward']='';
                $LcyzAI8=array();
                $LcyzAI8[]=$LcyzAvPI6;
                $LcyzAI8[]=$LcyzAvPI7;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $AAA_AAAA['stock']=$LcytII6;
            }
            if (empty($AAA_AAAA['association_stock'])) {
                $LcyzAvPvPI6=array();
                $LcyzAvPvPI6[]=1;
                $LcyzAvPI7=array();
                $LcyzAvPI7['stock']=0;
                $LcyzAvPI7['goal']=$LcyzAvPvPI6;
                $LcyzAvPI7['deduct_stock']=150;
                $LcyzAI8=array();
                $LcyzAI8[]=$LcyzAvPI7;
                unset($LcytII6);
                $LcytII6=$LcyzAI8;
                $AAA_AAAA['association_stock']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAA_AAAA;
            $AA_A_A_['salequota']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_bargain")->where($LcyzAvPI6)->find();
            $AAAA____=$LcytII6;
            if (empty($AAAA____)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_bargain")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_bargain")->where($LcyzAvPI6)->find();
                $AAAA____=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=cdnurls(iunserializer($AAAA____['slide']));
            $AAAA____['slide']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurls(iunserializer($AAAA____['slide1']),'image');
            $AAAA____['slide1']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurls(iunserializer($AAAA____['slide2']),'image');
            $AAAA____['slide2']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurls(iunserializer($AAAA____['description']),'icon');
            $AAAA____['description']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA____['qun_qrcode']);
            $AAAA____['qun_qrcode']=$LcytII6;
            unset($LcytII6);
            $LcytII6=cdnurl($AAAA____['qun_banner']);
            $AAAA____['qun_banner']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAA____;
            $AA_A_A_['bargain']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_image_check")->where($LcyzAvPI6)->find();
            $AAAA___A=$LcytII6;
            if (empty($AAAA___A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_image_check")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_image_check")->where($LcyzAvPI6)->find();
                $AAAA___A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA___A;
            $AA_A_A_['image_check']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_pintuan_miandan")->where($LcyzAvPI6)->find();
            $AAAA__A_=$LcytII6;
            if (empty($AAAA__A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_pintuan_miandan")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_pintuan_miandan")->where($LcyzAvPI6)->find();
                $AAAA__A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA__A_;
            $AA_A_A_['pintuan_miandan']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_payroute")->where($LcyzAvPI6)->find();
            $AAAA__AA=$LcytII6;
            if (empty($AAAA__AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_payroute")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_payroute")->where($LcyzAvPI6)->find();
                $AAAA__AA=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA__AA;
            $AA_A_A_['payroute']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_ladderpush")->where($LcyzAvPI6)->find();
            $AAAA_A__=$LcytII6;
            if (empty($AAAA_A__)) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAA__AA_=$LcytII6;
                if (!empty($A_______)) {
                    $LcyzAI6=array();
                    $LcyzAI6['uniacid']=$A________;
                    $LcyzAI6['status']=$A_______['is_ladder_push'];
                    $LcyzAI6['is_ladder_push_loop']=$A_______['is_ladder_push_loop'];
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AAA__AA_=$LcytII6;
                }
                Db::name("bbfx_ladderpush")->insert($AAA__AA_);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_ladderpush")->where($LcyzAvPI6)->find();
                $AAAA_A__=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAAA_A__['rule']);
            $A_A_AAA_=$LcytII6;
            if (empty($A_A_AAA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI8=array();
                $LcyzAI9=array();
                $LcyzAI9['goods']=$LcyzAvPI6;
                $LcyzAI9['reward_rule']=0;
                $LcyzAI9['level']=$LcyzAvPI7;
                $LcyzAI9['unified']=$LcyzAvPI8;
                unset($LcytII6);
                $LcytII6=$LcyzAI9;
                $A_A_AAA_=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AAA){$LcyEc1[]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxtw:
            unset($LcytII6);
            $LcytII6="count";
            $AA____A__=$LcytII6;
            $LcyeFI6=$AA____A__($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                $Lcy1Key=array_keys($LcyEc1);
                $Lcy1Key=$Lcy1Key[$Lcy1i];
                unset($LcytII6);
                $LcytII6=$LcyEc1[$Lcy1Key];
                $AAA_AAA=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPI7='level' . $AAA_AAA['id'];
                $LcyI8=(array)$A_A_AAA_['level'][$LcyvPI7];
                unset($LcytII9);
                $LcytII9=$LcyI8;
                unset($LcytII6);
                $LcytII6=$LcytII9;
                $A_A_AAA_['level'][$LcyvPI6]=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxtw;
            }
            unset($LcytII6);
            $LcytII6=$A_A_AAA_;
            $AAAA_A__['rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAA_A__;
            $AA_A_A_['ladderpush']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_cashlottery")->where($LcyzAvPI6)->find();
            $AAAA_A_A=$LcytII6;
            if (empty($AAAA_A_A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_cashlottery")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_cashlottery")->where($LcyzAvPI6)->find();
                $AAAA_A_A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAAA_A_A['lottery_method']);
            $AAAA_A_A['lottery_method']=$LcytII6;
            if (empty($AAAA_A_A['lottery_method'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_A_A['lottery_method']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA_A_A;
            $AA_A_A_['cashlottery']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_contribute_vadded")->where($LcyzAvPI6)->find();
            $AAAA_AA_=$LcytII6;
            if (empty($AAAA_AA_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_contribute_vadded")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_contribute_vadded")->where($LcyzAvPI6)->find();
                $AAAA_AA_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAAA_AA_['rewards']);
            $AAAA_AA_['rewards']=$LcytII6;
            if (empty($AAAA_AA_['rewards'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAA_AA_['rewards']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAA_AA_['withdrawal'];
            $AAAA_AAA=$LcytII6;
            $LcyI6=!empty($AAAA_AAA);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6=iunserializer($AAAA_AAA);
                $AAAA_AAA=$LcytII6;
                goto Lcyxua;
            }
            $LcyzAvPI6=array();
            $LcyzAvPI7=array();
            $LcyzAvPI8=array();
            $LcyzAI9=array();
            $LcyzAI9['status']=0;
            $LcyzAI9['max']=0;
            $LcyzAI9['min']=0;
            $LcyzAI9['tx_date_limit']=0;
            $LcyzAI9['tx_date_type']=0;
            $LcyzAI9['tx_day']=$LcyzAvPI6;
            $LcyzAI9['tx_week']=$LcyzAvPI7;
            $LcyzAI9['integer_multiple']=0;
            $LcyzAI9['service_charge']=0;
            $LcyzAI9['fixed_service_charge']=0;
            $LcyzAI9['type']=$LcyzAvPI8;
            unset($LcytII6);
            $LcytII6=$LcyzAI9;
            $AAAA_AAA=$LcytII6;
            Lcyxua:
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAAAA___=$LcytII6;
            $LcyI6=!empty($AAAA_AAA['type']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="in_array";
                $AA____A_A=$LcytII6;
                $LcyeFI6=$AA____A_A(1,$AAAA_AAA['type']);
                if ($LcyeFI6) {
                    if ($AA_A_A_['texts']['balance']) {
                        $LcyvPI6=$AA_A_A_['texts']['balance'];
                        goto Lcyxug;
                    }
                    $LcyvPI6="余额";
                    Lcyxug:
                    $LcyzAI6=array();
                    $LcyzAI6['type']='1';
                    $LcyzAI6['name']=$LcyvPI6;
                    unset($LcytII7);
                    $LcytII7=$LcyzAI6;
                    unset($LcytII6);
                    $LcytII6=$LcytII7;
                    $AAAAA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $AA____AA_=$LcytII6;
                $LcyeFI6=$AA____AA_(2,$AAAA_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='2';
                    $LcyzAI6['name']="微信零钱";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AAAAA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $AA____AAA=$LcytII6;
                $LcyeFI6=$AA____AAA(3,$AAAA_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='3';
                    $LcyzAI6['name']="支付宝";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AAAAA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $AA___A___=$LcytII6;
                $LcyeFI6=$AA___A___(4,$AAAA_AAA['type']);
                if ($LcyeFI6) {
                    $LcyzAI6=array();
                    $LcyzAI6['type']='4';
                    $LcyzAI6['name']="银行卡";
                    unset($LcytII6);
                    $LcytII6=$LcyzAI6;
                    $AAAAA___[]=$LcytII6;
                }
                unset($LcytII6);
                $LcytII6="in_array";
                $AA___A__A=$LcytII6;
                $LcyeFI6=$AA___A__A(5,$AAAA_AAA['type']);
                if($LcyeFI6)goto LcyeWjgxup;
                goto Lcyxuc;
                LcyeWjgxup:
                $LcyzAI6=array();
                $LcyzAI6['type']='5';
                $LcyzAI6['name']="收款码";
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAAA___[]=$LcytII6;
            }
            Lcyxuc:
            unset($LcytII6);
            $LcytII6=$AAAAA___;
            $AAAA_AAA['withdrawal_list']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAA_AAA;
            $AAAA_AA_['withdrawal']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAA_AA_;
            $AA_A_A_['contribute_vadded']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_incentivead")->where($LcyzAvPI6)->find();
            $AAAAA__A=$LcytII6;
            if (empty($AAAAA__A)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_incentivead")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_incentivead")->where($LcyzAvPI6)->find();
                $AAAAA__A=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAAA__A;
            $AA_A_A_['incentivead']=$LcytII6;
            $LcyzAvPI6=array();
            $LcyzAvPI6["uniacid"]=$A________;
            unset($LcytII6);
            $LcytII6=Db::name("bbfx_sreturn")->where($LcyzAvPI6)->find();
            $AAAAA_A_=$LcytII6;
            if (empty($AAAAA_A_)) {
                $LcyzAvPI6=array();
                $LcyzAvPI6['uniacid']=$A________;
                Db::name("bbfx_sreturn")->insert($LcyzAvPI6);
                $LcyzAvPI6=array();
                $LcyzAvPI6["uniacid"]=$A________;
                unset($LcytII6);
                $LcytII6=Db::name("bbfx_sreturn")->where($LcyzAvPI6)->find();
                $AAAAA_A_=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AAAAA_A_['accelerate_rule']);
            $A___A_AA=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AAAAA_A_['rule_content']);
            $A__AAAA_=$LcytII6;
            if (empty($A___A_AA)) {
                $LcyzAvPI6=array();
                $LcyzAvPI7=array();
                $LcyzAvPI8=array();
                $LcyzAvPI9=array();
                $LcyzAIA=array();
                $LcyzAIA['zhitui_reward']=$LcyzAvPI6;
                $LcyzAIA['pingji_reward']=$LcyzAvPI7;
                $LcyzAIA['jiandan_reward']=$LcyzAvPI8;
                $LcyzAIA['jiandan_jicha']=0;
                $LcyzAIA['zhitui_jiasu_reward']=$LcyzAvPI9;
                $LcyzAIA['buy_sup_goods']=0;
                unset($LcytII6);
                $LcytII6=$LcyzAIA;
                $A___A_AA=$LcytII6;
            }
            if (empty($A__AAAA_)) {
                $LcyzAvPI6=array();
                $LcyzAI7=array();
                $LcyzAI7['rewards']=$LcyzAvPI6;
                unset($LcytII6);
                $LcytII6=$LcyzAI7;
                $A__AAAA_=$LcytII6;
            }
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($A______A as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyxuy:
            unset($LcytII6);
            $LcytII6="count";
            $AA__AAAA_=$LcytII6;
            $LcyeFI6=$AA__AAAA_($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $AA__AAAAA=$LcytII6;
                $LcyeFI6=$AA__AAAAA($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA___A_A_=$LcytII6;
                $LcyeFvPI6=$AA___A_A_($A___A_AA['zhitui_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA___A_AA=$LcytII6;
                $LcyeFI7=$AA___A_AA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA___AA__=$LcytII6;
                $LcyeFvPI6=$AA___AA__($A___A_AA['pingji_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA___AA_A=$LcytII6;
                $LcyeFI7=$AA___AA_A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['pingji_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA___AAA_=$LcytII6;
                $LcyeFvPI6=$AA___AAA_($A___A_AA['jiandan_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA___AAAA=$LcytII6;
                $LcyeFI7=$AA___AAAA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['jiandan_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__A____=$LcytII6;
                $LcyeFvPI6=$AA__A____($A___A_AA['zhitui_jiasu_reward'][$LcyvPvPvPI7]['reward_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__A___A=$LcytII6;
                $LcyeFI7=$AA__A___A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A___A_AA['zhitui_jiasu_reward'][$LcyvPI6]['reward_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__A__A_=$LcytII6;
                $LcyeFvPI6=$AA__A__A_($A__AAAA_['rewards'][$LcyvPvPvPI7]['fanhuan_total'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__A__AA=$LcytII6;
                $LcyeFI7=$AA__A__AA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['fanhuan_total']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__A_A__=$LcytII6;
                $LcyeFvPI6=$AA__A_A__($A__AAAA_['rewards'][$LcyvPvPvPI7]['fanhuan_score_total'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__A_A_A=$LcytII6;
                $LcyeFI7=$AA__A_A_A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['fanhuan_score_total']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__A_AA_=$LcytII6;
                $LcyeFvPI6=$AA__A_AA_($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__A_AAA=$LcytII6;
                $LcyeFI7=$AA__A_AAA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__AA___=$LcytII6;
                $LcyeFvPI6=$AA__AA___($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_score_rate'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__AA__A=$LcytII6;
                $LcyeFI7=$AA__AA__A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_score_rate']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__AA_A_=$LcytII6;
                $LcyeFvPI6=$AA__AA_A_($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_fixed'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__AA_AA=$LcytII6;
                $LcyeFI7=$AA__AA_AA(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_fixed']=$LcytII6;
                $LcyvPI6='level' . $AAA_AAA['id'];
                $LcyvPvPvPI7='level' . $AAA_AAA['id'];
                unset($LcytII6);
                $LcytII6="round";
                $AA__AAA__=$LcytII6;
                $LcyeFvPI6=$AA__AAA__($A__AAAA_['rewards'][$LcyvPvPvPI7]['everyday_score_fixed'],2);
                unset($LcytII6);
                $LcytII6="max";
                $AA__AAA_A=$LcytII6;
                $LcyeFI7=$AA__AAA_A(0,$LcyeFvPI6);
                unset($LcytII8);
                $LcytII8=$LcyeFI7;
                unset($LcytII6);
                $LcytII6=$LcytII8;
                $A__AAAA_['rewards'][$LcyvPI6]['everyday_score_fixed']=$LcytII6;
                $Lcy1i=$Lcy1i+1;
                goto Lcyxuy;
            }
            unset($LcytII6);
            $LcytII6=$A___A_AA;
            $AAAAA_A_['accelerate_rule']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A__AAAA_;
            $AAAAA_A_['rule_content']=$LcytII6;
            unset($LcytII6);
            $LcytII6=iunserializer($AAAAA_A_['share_reward']);
            $AAAAA_A_['share_reward']=$LcytII6;
            if (empty($AAAAA_A_['share_reward'])) {
                $LcyzAI6=array();
                $LcyzAI6['level1']='';
                $LcyzAI6['level2']='';
                $LcyzAI6['level1_score']='';
                $LcyzAI6['level2_score']='';
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AAAAA_A_['share_reward']=$LcytII6;
            }
            unset($LcytII6);
            $LcytII6=$AAAAA_A_;
            $AA_A_A_['sreturn']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$A_______;
            $AA_A_A_['fenxiao']=$LcytII6;
            unset($LcytII6);
            $LcytII6=1;
            $AA_A_A_['single_opening']=$LcytII6;
            $LcyI6=!empty($AA_A_A_['plugin_collect']);
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="explode";
                $AA_A_____=$LcytII6;
                $LcyeFI6=$AA_A_____(",",$AA_A_A_['plugin_collect']);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AA_A_A_['plugin_collect']=$LcytII6;
                goto Lcyxv6;
            }
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_['plugin_collect']=$LcytII6;
            Lcyxv6:
            if (empty($AA_A_A_['plugin_xieyi'])) {
                $LcyzAI6=array();
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['plugin_xieyi']=$LcytII6;
                goto Lcyxv8;
            }
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_['plugin_xieyi']);
            $AA_A_A_['plugin_xieyi']=$LcytII6;
            Lcyxv8:
            $LcyvPI6="bbfx_set_" . $A________;
            Cache::set($LcyvPI6,$AA_A_A_);
        } else {
            unset($LcytII6);
            $LcytII6=$AA_A_A_['fenxiao'];
            $A_______=$LcytII6;
            if (empty($AA_A_A_['pingji'])) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_pingji'];
                $LcyzAI6['pingji_calculate']=$A_______['pingji_calculate'];
                $LcyzAI6['pingji_layer']=$A_______['pingji_layer'];
                $LcyzAI6['pingji_type']=$A_______['pingji_type'];
                $LcyzAI6['pingji_reward_num']=$A_______['pingji_reward_num'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['pingji']=$LcytII6;
            }
            if (empty($AA_A_A_['abonus'])) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_abonus'];
                $LcyzAI6['abonus_rule']=$A_______['abonus_rule'];
                $LcyzAI6['is_abonus_gld']=$A_______['is_abonus_gld'];
                $LcyzAI6['is_abonus_out_amount']=$A_______['is_abonus_out_amount'];
                $LcyzAI6['settlement_abonus_stype']=$A_______['settlement_abonus_stype'];
                $LcyzAI6['abonus']=$A_______['abonus'];
                $LcyzAI6['rule_list']=$A_______['rule_list'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['abonus']=$LcytII6;
            }
            if (empty($AA_A_A_['ladderabonus'])) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_ladder_abonus'];
                $LcyzAI6['is_ladder_abonus_gld']=$A_______['is_ladder_abonus_gld'];
                $LcyzAI6['ladder_abonus_mode']=$A_______['ladder_abonus_mode'];
                $LcyzAI6['is_deduct_daquachievement']=$A_______['is_deduct_daquachievement'];
                $LcyzAI6['ladder_abonus']=$A_______['ladder_abonus'];
                $LcyzAI6['ladder_abonus_multiple']=$A_______['ladder_abonus_multiple'];
                $LcyzAI6['is_ladder_abonus_pingji']=$A_______['is_ladder_abonus_pingji'];
                $LcyzAI6['ladder_abonus_pingji_rate']=$A_______['ladder_abonus_pingji_rate'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['ladderabonus']=$LcytII6;
            }
            if (empty($AA_A_A_['management'])) {
                $LcyzAI6=array();
                $LcyzAI6['uniacid']=$A________;
                $LcyzAI6['status']=$A_______['is_management'];
                $LcyzAI6['is_management_assistant_reward']=$A_______['is_management_assistant_reward'];
                $LcyzAI6['management_type']=$A_______['management_type'];
                $LcyzAI6['show_month_commission']=$A_______['show_month_commission'];
                $LcyzAI6['management_jisuan']=$A_______['management_jisuan'];
                $LcyzAI6['management_remove_daqu']=$A_______['management_remove_daqu'];
                $LcyzAI6['management_jiesuan_day']=$A_______['management_jiesuan_day'];
                $LcyzAI6['management_reward']=$A_______['management_reward'];
                unset($LcytII6);
                $LcytII6=$LcyzAI6;
                $AA_A_A_['management']=$LcytII6;
            }
            if(empty($AA_A_A_['ladderpush']))goto LcyeWjgxvj;
            goto Lcyxvk;
            LcyeWjgxvj:
            $LcyzAI6=array();
            $LcyzAI6['uniacid']=$A________;
            $LcyzAI6['status']=$A_______['is_ladder_push'];
            $LcyzAI6['is_ladder_push_loop']=$A_______['is_ladder_push_loop'];
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_['ladderpush']=$LcytII6;
        }
        Lcyxvk:
        $LcyzAvPI7=array();
        $LcyzAvPI7['title']='系统通知';
        $LcyzAvPI7['type']=0;
        $LcyzAvPI7['admin_push']=1;
        $LcyzAvPI7['icon']=cdnurl('/assets/images/notice/1.png');
        $LcyzAvPIA=array();
        $LcyzAvPIA['title']='团队消息';
        $LcyzAvPIA['type']=2;
        $LcyzAvPIA['admin_push']=0;
        $LcyzAvPIA['icon']=cdnurl('/assets/images/notice/3.png');
        $LcyzAvPID=array();
        $LcyzAvPID['title']='工单通知';
        $LcyzAvPID['type']=6;
        $LcyzAvPID['admin_push']=0;
        $LcyzAvPID['icon']=cdnurl('/assets/images/notice/2.png');
        $LcyzAvPIG=array();
        $LcyzAvPIG['title']='余额变动通知';
        $LcyzAvPIG['type']=3;
        $LcyzAvPIG['admin_push']=0;
        $LcyzAvPIG['icon']=cdnurl('/assets/images/notice/4.png');
        $LcyzAvPIJ=array();
        $LcyzAvPIJ['title']='佣金变动通知';
        $LcyzAvPIJ['type']=4;
        $LcyzAvPIJ['admin_push']=0;
        $LcyzAvPIJ['icon']=cdnurl('/assets/images/notice/5.png');
        $LcyzAvPIM=array();
        $LcyzAvPIM['title']='积分变动通知';
        $LcyzAvPIM['type']=5;
        $LcyzAvPIM['admin_push']=0;
        $LcyzAvPIM['icon']=cdnurl('/assets/images/notice/6.png');
        $LcyzAIO=array();
        $LcyzAIO[]=$LcyzAvPI7;
        $LcyzAIO[]=$LcyzAvPIA;
        $LcyzAIO[]=$LcyzAvPID;
        $LcyzAIO[]=$LcyzAvPIG;
        $LcyzAIO[]=$LcyzAvPIJ;
        $LcyzAIO[]=$LcyzAvPIM;
        unset($LcytII6);
        $LcytII6=$LcyzAIO;
        $AA_A_A_['notice_list']=$LcytII6;
        unset($LcytII6);
        $LcytII6=Cache::get("site_check_data");
        $AAAAA_AA=$LcytII6;
        unset($LcytII6);
        $LcytII6=json_decode($AAAAA_AA,true);
        $AAAAA_AA=$LcytII6;
        unset($LcytII6);
        $LcytII6=intval($AAAAA_AA['is_admin_site']);
        $AA_A_A_['is_admin_site']=$LcytII6;
        unset($LcytII6);
        $LcytII6=Cache::get("plugin_data");
        $AAAAAA__=$LcytII6;
        unset($LcytII6);
        $LcytII6=0;
        $AA_A_A_['show_copyright']=$LcytII6;
        unset($LcytII6);
        $LcytII6='技术支持：焕岱科技';
        $AA_A_A_['bottom_copyright']=$LcytII6;
        $LcyI6=!empty($AAAAAA__);
        if ($LcyI6) {
            unset($LcytII6);
            $LcytII6=json_decode($AAAAAA__,true);
            $AAAAAA__=$LcytII6;
            $LcyI6=$AAAAAA__['show_copyright']==1;
            if($LcyI6)goto LcyeWjgx1pd;
            goto Lcyx1pe;
            LcyeWjgx1pd:
            unset($LcytII6);
            $LcytII6=intval($AAAAAA__['show_copyright']);
            $AA_A_A_['show_copyright']=$LcytII6;
            unset($LcytII6);
            $LcytII6=$AAAAAA__['bottom_copyright'];
            $AA_A_A_['bottom_copyright']=$LcytII6;
        }
        Lcyx1pe:
        $LcyOiRy1036=4112;
        if (empty($AAAAAAAA)) {
            $LcyOiRy1036=$LcyBuEt138[3]*$LcyBuEt138[4];
            goto Lcyx1pi;
        }
        $LcyOiRy1036=$LcyBuEt138[2]*$LcyBuEt138[4];
        Lcyx1pi:
        $LcyI6=20*15;
        $LcyI7=$LcyI6-282;
        $LcyI8=$LcyOiRy1036==$LcyI7;
        if ($LcyI8) {
            $LcyI6=18*3;
            $LcyI7=$LcyI6-42;
            $LcyI8=$LcyOiRy1036==$LcyI7;
            if($LcyI8)goto LcyeWjgx1pm;
            goto Lcyx1pk;
            LcyeWjgx1pm:
            unset($AA_A_A_['is_admin_site']);
            unset($AA_A_A_['data']['aliyun_oss']);
            unset($AA_A_A_['platform']);
            unset($AA_A_A_['subscribemsg']);
            unset($AA_A_A_['access_token']);
            unset($AA_A_A_['access_token_time']);
            unset($AA_A_A_['wx_access_token']);
            unset($AA_A_A_['wx_access_token_time']);
            unset($AA_A_A_['wx_appid']);
            unset($AA_A_A_['wx_secret']);
            unset($AA_A_A_['cert']);
            unset($AA_A_A_['cert_key']);
            unset($AA_A_A_['sms']);
            unset($AA_A_A_['shuziren']['apikey']);
            unset($AA_A_A_['qwen']['apikey']);
            unset($AA_A_A_['data']['electronic_waybill']['AppCode']);
            unset($AA_A_A_['data']['aliyun_delivery']['AppCode']);
            unset($AA_A_A_['data']['aliyun_delivery']['AppKey']);
            unset($AA_A_A_['data']['aliyun_delivery']['AppSecret']);
            unset($AA_A_A_['image_check']);
            unset($AA_A_A_['ddashboard']['password']);
        }
        Lcyx1pk:
        unset($LcytII6);
        $LcytII6=1;
        $AA_A_A_['show_auth']=$LcytII6;
        $LcyI6=!empty($AAAAAA__);
        if ($LcyI6) {
            unset($LcytII6);
            $LcytII6=\app\common\model\bbfxshop\Plugin::getPluginList($AAAAAA__['plugin_type'],$AAAAAA__['plugin_list'],$AA_A_A_);
            $AA_A_A_['plugin_list']=$LcytII6;
            $LcyI6=!is_null($AAAAAA__['show_auth']);
            if($LcyI6)goto LcyeWjgx1pq;
            goto Lcyx1pr;
            LcyeWjgx1pq:
            unset($LcytII6);
            $LcytII6=intval($AAAAAA__['show_auth']);
            $AA_A_A_['show_auth']=$LcytII6;
        }
        Lcyx1pr:
        $LcyI6=!empty($AA_A_A_['plugin_list']);
        if ($LcyI6) {
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AAAAAA_A=$LcytII6;
            unset($LcyEc1);
            $LcyEc1=array();
            foreach($AA_A_A_['plugin_list'] as $AAA_AA_=>$AAA_AAA){$LcyEc1[$AAA_AA_]=$AAA_AAA;};
            $Lcy1i=0;
            Lcyx1qf:
            unset($LcytII6);
            $LcytII6="count";
            $AA_A__A__=$LcytII6;
            $LcyeFI6=$AA_A__A__($LcyEc1);
            $LcyI6=$Lcy1i<$LcyeFI6;
            if ($LcyI6) {
                unset($LcytII6);
                $LcytII6="array_keys";
                $AA_A__A_A=$LcytII6;
                $LcyeFI6=$AA_A__A_A($LcyEc1);
                unset($LcytII6);
                $LcytII6=$LcyeFI6;
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$AAA_AA_[$Lcy1i];
                $AAA_AA_=$LcytII6;
                unset($LcytII6);
                $LcytII6=$LcyEc1[$AAA_AA_];
                $AAA_AAA=$LcytII6;
                unset($LcyEc2);
                $LcyEc2=array();
                foreach($AAA_AAA['list'] as $A_A____A=>$AAAAAAA_){$LcyEc2[$A_A____A]=$AAAAAAA_;};
                $Lcy2i=0;
                Lcyx1q2:
                unset($LcytII6);
                $LcytII6="count";
                $AA_A___A_=$LcytII6;
                $LcyeFI6=$AA_A___A_($LcyEc2);
                $LcyI6=$Lcy2i<$LcyeFI6;
                if ($LcyI6) {
                    unset($LcytII6);
                    $LcytII6="array_keys";
                    $AA_A___AA=$LcytII6;
                    $LcyeFI6=$AA_A___AA($LcyEc2);
                    unset($LcytII6);
                    $LcytII6=$LcyeFI6;
                    $A_A____A=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$A_A____A[$Lcy2i];
                    $A_A____A=$LcytII6;
                    unset($LcytII6);
                    $LcytII6=$LcyEc2[$A_A____A];
                    $AAAAAAA_=$LcytII6;
                    $LcyI6=$AAAAAAA_['pay_status']!=1;
                    $LcyI8=(bool)$LcyI6;
                    if ($LcyI8) {
                        $LcyzAvPI6=array();
                        $LcyzAvPI6[]='leveljicha';
                        $LcyzAvPI6[]='sachievement';
                        $LcyzAvPI6[]='mergelevel';
                        $LcyzAvPI6[]='scorereward';
                        unset($LcytII9);
                        $LcytII9="in_array";
                        unset($LcytII6);
                        $LcytII6=$LcytII9;
                        $AA_A____A=$LcytII6;
                        $LcyeFI7=$AA_A____A($AAAAAAA_['ident'],$LcyzAvPI6);
                        $LcyI7=!$LcyeFI7;
                        $LcyI8=(bool)$LcyI7;
                    }
                    if ($LcyI8) {
                        $LcyzAI6=array();
                        unset($LcytII6);
                        $LcytII6=$LcyzAI6;
                        $AA_A_A_[$AAAAAAA_['ident']]=$LcytII6;
                        goto Lcyx1q3;
                    }
                    unset($LcytII6);
                    $LcytII6=$AAAAAAA_['ident'];
                    $AAAAAA_A[]=$LcytII6;
                    Lcyx1q3:
                    $Lcy2i=$Lcy2i+1;
                    goto Lcyx1q2;
                }
                $Lcy1i=$Lcy1i+1;
                goto Lcyx1qf;
            }
            $LcyI6=!empty($AAAAAAAA);
            if($LcyI6)goto LcyeWjgx1qx;
            goto Lcyx1qy;
            LcyeWjgx1qx:
            unset($LcytII6);
            $LcytII6=$AAAAAA_A;
            $AA_A_A_['pay_plugin']=$LcytII6;
        }
        Lcyx1qy:
        return $AA_A_A_;
}public static function setSet($AA_A__AAA,$AA_A_A___,$AA_A_A__A=0)
{
        if (empty($AA_A_A__A)) {
            unset($LcytII6);
            $LcytII6=UNIACID;
            $AA_A_A__A=$LcytII6;
        }
        if (empty($AA_A__AAA)) {
            return false;
        }
        $LcyzAvPI6=array();
        $LcyzAvPI6['uniacid']=$AA_A_A__A;
        unset($LcytII6);
        $LcytII6=Db::name("bbfx_base")->where($LcyzAvPI6)->value("data");
        $AA_A__AA_=$LcytII6;
        unset($LcytII6);
        $LcytII6=iunserializer($AA_A__AA_);
        $AA_A__AA_=$LcytII6;
        unset($LcytII6);
        $LcytII6=$AA_A_A___;
        $AA_A__AA_[$AA_A__AAA]=$LcytII6;
        $LcyzAvPI6=array();
        $LcyzAvPI6['uniacid']=$AA_A_A__A;
        $LcyzAvPI8=array();
        $LcyzAvPI8['data']=iserializer($AA_A__AA_);
        return Db::name("bbfx_base")->where($LcyzAvPI6)->update($LcyzAvPI8);
}public static function getSet($AA_A_A_AA='',$AA_A_AA__=0)
{
        if (empty($AA_A_AA__)) {
            unset($LcytII6);
            $LcytII6=UNIACID;
            $AA_A_AA__=$LcytII6;
        }
        $LcyzAvPI6=array();
        $LcyzAvPI6['uniacid']=$AA_A_AA__;
        unset($LcytII6);
        $LcytII6=Db::name("bbfx_base")->where($LcyzAvPI6)->value("data");
        $AA_A_A_A_=$LcytII6;
        $LcyI6=!empty($AA_A_A_A_);
        if ($LcyI6) {
            unset($LcytII6);
            $LcytII6=iunserializer($AA_A_A_A_);
            $AA_A_A_A_=$LcytII6;
        } else {
            $LcyzAI6=array();
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_=$LcytII6;
        }
        if (empty($AA_A_A_A_['aliyun_oss'])) {
            $LcyzAI6=array();
            $LcyzAI6["status"]=0;
            $LcyzAI6['type']=0;
            $LcyzAI6["AccessKeyID"]="";
            $LcyzAI6["AccessKeySecret"]="";
            $LcyzAI6["BucketName"]="";
            $LcyzAI6["Endpoint"]="";
            $LcyzAI6["cdnurl"]="";
            $LcyzAI6["qiniu_AccessKey"]="";
            $LcyzAI6["qiniu_SecretKey"]="";
            $LcyzAI6["qiniu_BucketName"]="";
            $LcyzAI6["qiniu_Endpoint"]="";
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_['aliyun_oss']=$LcytII6;
        }
        if (is_null($AA_A_A_A_["aliyun_oss"]['cdnurl'])) {
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_A_["aliyun_oss"]['cdnurl']=$LcytII6;
        }
        if (is_null($AA_A_A_A_["aliyun_oss"]['type'])) {
            unset($LcytII6);
            $LcytII6=0;
            $AA_A_A_A_["aliyun_oss"]['type']=$LcytII6;
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_A_["aliyun_oss"]['qiniu_AccessKey']=$LcytII6;
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_A_["aliyun_oss"]['qiniu_SecretKey']=$LcytII6;
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_A_["aliyun_oss"]['qiniu_BucketName']=$LcytII6;
            unset($LcytII6);
            $LcytII6="";
            $AA_A_A_A_["aliyun_oss"]['qiniu_Endpoint']=$LcytII6;
        }
        if (is_null($AA_A_A_A_["aliyun_oss"]['qiniu_domain_xy'])) {
            unset($LcytII6);
            $LcytII6='http://';
            $AA_A_A_A_["aliyun_oss"]['qiniu_domain_xy']=$LcytII6;
        }
        if (empty($AA_A_A_A_['aliyun_delivery'])) {
            $LcyzAI6=array();
            $LcyzAI6["status"]=0;
            $LcyzAI6["AppKey"]="";
            $LcyzAI6["AppSecret"]="";
            $LcyzAI6["AppCode"]="";
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_['aliyun_delivery']=$LcytII6;
        }
        if (empty($AA_A_A_A_['tongji'])) {
            $LcyzAvPI6=array();
            $LcyzAvPI6[]=1;
            $LcyzAvPI6[]=2;
            $LcyzAvPI6[]=3;
            $LcyzAvPI6[]=4;
            $LcyzAvPI6[]=5;
            $LcyzAvPI6[]=6;
            $LcyzAvPI6[]=7;
            $LcyzAvPI6[]=8;
            $LcyzAvPI6[]=9;
            $LcyzAvPI6[]=10;
            $LcyzAvPI6[]=11;
            $LcyzAvPI6[]=12;
            $LcyzAvPI6[]=13;
            $LcyzAI7=array();
            $LcyzAI7["show_module"]=$LcyzAvPI6;
            unset($LcytII6);
            $LcytII6=$LcyzAI7;
            $AA_A_A_A_['tongji']=$LcytII6;
        }
        if (empty($AA_A_A_A_['electronic_waybill'])) {
            $LcyzAvPI6=array();
            $LcyzAvPI7=array();
            $LcyzAvPI7['CustomerName']='';
            $LcyzAvPI7['CustomerPwd']='';
            $LcyzAvPI7['MonthCode']='';
            $LcyzAvPI7['SendSite']='';
            $LcyzAvPI7['SendStaff']='';
            $LcyzAvPI7['WareHouseID']='';
            $LcyzAvPI7['Param1']='';
            $LcyzAvPI7['Param2']='';
            $LcyzAvPI7['Param3']='';
            $LcyzAvPI7['Param4']='';
            $LcyzAvPI7['Param5']='';
            $LcyzAI8=array();
            $LcyzAI8['status']=0;
            $LcyzAI8['AppCode']='';
            $LcyzAI8['fahuo_username']='';
            $LcyzAI8['fahuo_mobile']='';
            $LcyzAI8['fahuo_province']='';
            $LcyzAI8['fahuo_city']='';
            $LcyzAI8['fahuo_area']='';
            $LcyzAI8['fahuo_address']='';
            $LcyzAI8['fahuo_region']=$LcyzAvPI6;
            $LcyzAI8['express_id']='';
            $LcyzAI8['TemplateSize']='';
            $LcyzAI8['api_params']=$LcyzAvPI7;
            unset($LcytII6);
            $LcytII6=$LcyzAI8;
            $AA_A_A_A_['electronic_waybill']=$LcytII6;
        }
        $LcyI6=!empty($AA_A_A_A_['electronic_waybill']['fahuo_province']);
        if ($LcyI6) {
            $LcyzAI6=array();
            $LcyzAI6[]=$AA_A_A_A_['electronic_waybill']['fahuo_province'];
            $LcyzAI6[]=$AA_A_A_A_['electronic_waybill']['fahuo_city'];
            $LcyzAI6[]=$AA_A_A_A_['electronic_waybill']['fahuo_area'];
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_['electronic_waybill']['fahuo_region']=$LcytII6;
        }
        if (empty($AA_A_A_A_['electronic_waybill']['api_params'])) {
            $LcyzAI6=array();
            $LcyzAI6['CustomerName']='';
            $LcyzAI6['CustomerPwd']='';
            $LcyzAI6['MonthCode']='';
            $LcyzAI6['SendSite']='';
            $LcyzAI6['SendStaff']='';
            $LcyzAI6['WareHouseID']='';
            $LcyzAI6['Param1']='';
            $LcyzAI6['Param2']='';
            $LcyzAI6['Param3']='';
            $LcyzAI6['Param4']='';
            $LcyzAI6['Param5']='';
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_['electronic_waybill']['api_params']=$LcytII6;
        }
        if (empty($AA_A_A_A_['electronic_waybill']['TemplateSize'])) {
            unset($LcytII6);
            $LcytII6='';
            $AA_A_A_A_['electronic_waybill']['TemplateSize']=$LcytII6;
        }
        if (empty($AA_A_A_A_['map'])) {
            $LcyzAvPI6=array();
            $LcyzAvPI6["key"]="29a12b6691bbddc8b78117101eb50dcc";
            $LcyzAvPI6["securityJsCode"]="939070896252c3b96cefc36f5902c25c";
            $LcyzAvPI7=array();
            $LcyzAvPI7["key"]="c772667cb6f6df1fab11e49f7cd0a749";
            $LcyzAvPI7["securityJsCode"]="baf43d72d39992a87545cc3cd271d23d";
            $LcyzAI8=array();
            $LcyzAI8["h5_map"]=$LcyzAvPI6;
            $LcyzAI8["admin_map"]=$LcyzAvPI7;
            unset($LcytII6);
            $LcytII6=$LcyzAI8;
            $AA_A_A_A_['map']=$LcytII6;
        }
        if (empty($AA_A_A_A_['entry'])) {
            $LcyzAI6=array();
            $LcyzAI6['android_download_url']='';
            $LcyzAI6['ios_download_url']='';
            unset($LcytII6);
            $LcytII6=$LcyzAI6;
            $AA_A_A_A_['entry']=$LcytII6;
        }
        $LcyI6=!empty($AA_A_A_AA);
        if ($LcyI6) {
            return $AA_A_A_A_[$AA_A_A_AA];
        }
        return $AA_A_A_A_;
}public static function check()
{
        unset($LcytII6);
        $LcytII6=$_SERVER['HTTP_HOST'];
        $AA_A_AA_A=$LcytII6;
        $LcyvPI6=$AA_A_AA_A . "_checktime";
        unset($LcytII7);
        $LcytII7=Cache::get($LcyvPI6);
        $AA_A_AAA_=$LcytII7;
        unset($LcytII6);
        $LcytII6=Cache::get("plugin_data");
        $AA_A_AAAA=$LcytII6;
        $LcyI6=!empty($AA_A_AAA_);
        $LcyI8=(bool)$LcyI6;
        if ($LcyI8) {
            $LcyI7=!empty($AA_A_AAAA);
            $LcyI8=(bool)$LcyI7;
        }
        if ($LcyI8) {
            unset($LcytII6);
            $LcytII6="time";
            $AA_AA__AA=$LcytII6;
            $LcyeFI6=$AA_AA__AA();
            $LcyI6=$LcyeFI6-$AA_A_AAA_;
            $LcyI7=$LcyI6<259200;
            if($LcyI7)goto LcyeWjgx1tb;
            goto Lcyx1tc;
            LcyeWjgx1tb:
            return true;
        }
        Lcyx1tc:
        unset($LcytII6);
        $LcytII6=\app\common\model\Upgrade::checkResult();
        $AA_AA____=$LcytII6;
        $LcyI6=$AA_AA____['code']!=1;
        if ($LcyI6) {
            if ($AA_AA____['message']) {
                $LcyvPI6=$AA_AA____['message'];
                goto Lcyx1ti;
            }
            $LcyvPI6='未授权，请先授权激活！';
            Lcyx1ti:
            __error(-100,$LcyvPI6);
        }
        unset($LcytII6);
        $LcytII6=$AA_AA____['data']['plugin_list'];
        $AA_AA___A=$LcytII6;
        unset($LcytII6);
        $LcytII6=$AA_AA____['data']['plugin_type'];
        $AA_AA__A_=$LcytII6;
        $LcyvPI6=$AA_A_AA_A . "_checktime";
        $AA_AA_A__="time";
        $LcyeFvPI6=$AA_AA_A__();
        Cache::set($LcyvPI6,$LcyeFvPI6);
        Cache::set("site_check_data",json_encode($AA_AA____['data']));
        $LcyzAI6=array();
        $LcyzAI6['plugin_type']=$AA_AA____['data']['plugin_type'];
        $LcyzAI6['plugin_list']=$AA_AA____['data']['plugin_list'];
        $LcyzAI6['show_auth']=$AA_AA____['data']['show_auth'];
        $LcyzAI6['show_copyright']=$AA_AA____['data']['show_copyright'];
        $LcyzAI6['bottom_copyright']=$AA_AA____['data']['bottom_copyright'];
        unset($LcytII6);
        $LcytII6=$LcyzAI6;
        $AA_A_AAAA=$LcytII6;
        Cache::set("plugin_data",json_encode($AA_A_AAAA));
        \app\common\model\bbfxshop\Plugin::getPayPlugin();
        return true;
}
}
