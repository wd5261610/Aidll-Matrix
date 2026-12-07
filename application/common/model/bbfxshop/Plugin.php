<?php
// decompiled from Plugin.php.decrypted.php
namespace app\common\model\bbfxshop;$MdzBuEt1=array();$MdzBuEt1[]=15;$MdzBuEt1[]=18;$MdzBuEt1[]=6;$MdzBuEt1[]=7;$MdzBuEt1[]=14;use think\Db;use think\Cache;
class Plugin{
public static function getPayPlugin()
{
        unset($MdztII7);
        $MdztII7=Cache::get("plugin_data");
        $A_A_AA_=$MdztII7;
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $A_A_AAA=$MdztII7;
        if (empty($A_A_AA_)) {
            unset($MdztII7);
            $MdztII7=\app\common\model\Upgrade::checkResult();
            $A_AA___=$MdztII7;
            $MdzI7=$A_AA___['code']==1;
            if($MdzI7)goto MdzeWjgx4;
            goto Mdzx5;
            MdzeWjgx4:
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['plugin_list'];
            $A_A_AAA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['plugin_type'];
            $A_AA__A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['plugin_list'];
            $A_AA_A_=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['show_auth'];
            $A_AA_AA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['show_copyright'];
            $A_AAA__=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AA___['data']['bottom_copyright'];
            $A_AAA_A=$MdztII7;
            $MdzzAvPvPI7=array();
            $MdzzAvPvPI7['plugin_type']=$A_AA__A;
            $MdzzAvPvPI7['plugin_list']=$A_AA_A_;
            $MdzzAvPvPI7['show_auth']=$A_AA_AA;
            $MdzzAvPvPI7['show_copyright']=$A_AAA__;
            $MdzzAvPvPI7['bottom_copyright']=$A_AAA_A;
            Cache::set("plugin_data",json_encode($MdzzAvPvPI7));
        } else {
            unset($MdztII7);
            $MdztII7=toJsonde($A_A_AA_);
            $A_A_AA_=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_A_AA_['plugin_list'];
            $A_A_AAA=$MdztII7;
        }
        Mdzx5:
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $A_AAAA_=$MdztII7;
        unset($MdzEc1);
        $MdzEc1=array();
        foreach($A_A_AAA as $A_AAAAA=>$AA_____){$MdzEc1[$A_AAAAA]=$AA_____;};
        $Mdz1i=0;
        Mdzxe:
        $AA____A="count";
        $MdzeFI7=$AA____A($MdzEc1);
        $MdzI7=$Mdz1i<$MdzeFI7;
        if ($MdzI7) {
            unset($MdztII7);
            $MdztII7="array_keys";
            $AA___A_=$MdztII7;
            $MdzeFI7=$AA___A_($MdzEc1);
            unset($MdztII7);
            $MdztII7=$MdzeFI7;
            $A_AAAAA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A_AAAAA[$Mdz1i];
            $A_AAAAA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$MdzEc1[$A_AAAAA];
            $AA_____=$MdztII7;
            $MdzI7=$AA_____['pay_status']==1;
            if ($MdzI7) {
                unset($MdztII7);
                $MdztII7=$AA_____['ident'];
                $A_AAAA_[]=$MdztII7;
            }
            $Mdz1i=$Mdz1i+1;
            goto Mdzxe;
        }
        Cache::set("site_pay_plugin",$A_AAAA_);
        return $A_AAAA_;
}public static function showAuth()
{
        unset($MdztII7);
        $MdztII7=Cache::get("plugin_data");
        $AA___AA=$MdztII7;
        unset($MdztII7);
        $MdztII7=1;
        $AA__A__=$MdztII7;
        if (!empty($AA___AA)) {
            unset($MdztII7);
            $MdztII7=toJsonde($AA___AA);
            $AA___AA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA___AA['show_auth'];
            $AA__A__=$MdztII7;
        }
        return $AA__A__;
}public static function buyPlugin($AA__AA_)
{
        $MdzBuEt4=array();$MdzBuEt4[]=3;$MdzBuEt4[]=6;$MdzBuEt4[]=13;$MdzBuEt4[]=13;$MdzBuEt4[]=20;unset($MdztII7);$MdztII7=\app\common\model\Upgrade::buyPlugin($AA__AA_);$AA__A_A=$MdztII7;return $AA__A_A;
}public static function getPlugins()
{
        global $_W;
        unset($MdztII7);
        $MdztII7=\app\common\model\Upgrade::checkResult();
        $AA__AAA=$MdztII7;
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $AA_A___=$MdztII7;
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $AA_A__A=$MdztII7;
        $MdzI7=$AA__AAA['code']==1;
        if ($MdzI7) {
            unset($MdztII7);
            $MdztII7=$AA__AAA['data']['plugin_type'];
            $AA_A___=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA__AAA['data']['plugin_list'];
            $AA_A__A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA__AAA['data']['show_auth'];
            $AA_A_A_=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA__AAA['data']['show_copyright'];
            $AA_A_AA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA__AAA['data']['bottom_copyright'];
            $AA_AA__=$MdztII7;
            $MdzzAvPvPI7=array();
            $MdzzAvPvPI7['plugin_type']=$AA_A___;
            $MdzzAvPvPI7['plugin_list']=$AA_A__A;
            $MdzzAvPvPI7['show_auth']=$AA_A_A_;
            $MdzzAvPvPI7['show_copyright']=$AA_A_AA;
            $MdzzAvPvPI7['bottom_copyright']=$AA_AA__;
            Cache::set("plugin_data",json_encode($MdzzAvPvPI7));
        } else {
            $MdzI7=$AA__AAA['code']!=-1001;
            if($MdzI7)goto MdzeWjgx15;
            goto Mdzx1c;
            MdzeWjgx15:
            unset($MdztII7);
            $MdztII7=$_SERVER['HTTP_HOST'];
            $AA_AA_A=$MdztII7;
            $MdzvPI7=$AA_AA_A . "_checktime";
            unset($MdztII8);
            $MdztII8=Cache::get($MdzvPI7);
            unset($MdztII7);
            $MdztII7=$MdztII8;
            $AA_AAA_=$MdztII7;
            unset($MdztII7);
            $MdztII7=Cache::get("plugin_data");
            $AA_AAAA=$MdztII7;
            $MdzI7=!empty($AA_AAA_);
            if($MdzI7)goto MdzeWjgx17;
            goto Mdzx1c;
            MdzeWjgx17:
            unset($MdztII7);
            $MdztII7="time";
            $AAA____=$MdztII7;
            $MdzeFI7=$AAA____();
            $MdzI7=$MdzeFI7-$AA_AAA_;
            $MdzI8=$MdzI7<259200;
            if($MdzI8)goto MdzeWjgx19;
            goto Mdzx1c;
            MdzeWjgx19:
            $MdzI7=!empty($AA_AAAA);
            if($MdzI7)goto MdzeWjgx1b;
            goto Mdzx1c;
            MdzeWjgx1b:
            unset($MdztII7);
            $MdztII7=json_decode($AA_AAAA,true);
            $AA_AAAA=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA_AAAA['plugin_type'];
            $AA_A___=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AA_AAAA['plugin_list'];
            $AA_A__A=$MdztII7;
        }
        Mdzx1c:
        unset($MdztII7);
        $MdztII7=self::getPluginList($AA_A___,$AA_A__A,$_W['base']);
        $AA_A___=$MdztII7;
        return $AA_A___;
}public static function getPluginList($AAAAA_A,$AAAAAA_,$AAAAAAA=[])
{
        global $_W;
        $MdzzAvPI7=array();
        $MdzzAvPI7['uniacid']=UNIACID;
        unset($MdztII7);
        $MdztII7=Db::name("bbfx_base")->where($MdzzAvPI7)->value("plugin_collect");
        $AAA___A=$MdztII7;
        $MdzI7=!empty($AAA___A);
        if (!($MdzI7)) {
            unset($MdztII7);
            $MdztII7="explode";
            $A_______=$MdztII7;
            $MdzeFI7=$A_______(",",$AAA___A);
            unset($MdztII7);
            $MdztII7=$MdzeFI7;
            $AAA___A=$MdztII7;
        } else {
            $MdzzAI7=array();
            unset($MdztII7);
            $MdztII7=$MdzzAI7;
            $AAA___A=$MdztII7;
        }
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $AAA__A_=$MdztII7;
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $AAA__AA=$MdztII7;
        unset($MdztII7);
        $MdztII7=Db::name("bbfx")->value("version");
        $AAA_A__=$MdztII7;
        unset($MdzEc1);
        $MdzEc1=array();
        foreach($AAAAAA_ as $AAA_A_A=>$AAA_AA_){$MdzEc1[$AAA_A_A]=$AAA_AA_;};
        $Mdz1i=0;
        Mdzx4k:
        $A____AA_="count";
        $MdzeFI7=$A____AA_($MdzEc1);
        $MdzI7=$Mdz1i<$MdzeFI7;
        if ($MdzI7) {
            unset($MdztII7);
            $MdztII7="array_keys";
            $A____AAA=$MdztII7;
            $MdzeFI7=$A____AAA($MdzEc1);
            unset($MdztII7);
            $MdztII7=$MdzeFI7;
            $AAA_A_A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AAA_A_A[$Mdz1i];
            $AAA_A_A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$MdzEc1[$AAA_A_A];
            $AAA_AA_=$MdztII7;
            $MdzI7=cdnurl($AAA_AA_['icon']) . "?v=";
            $MdzI8=$MdzI7 . $AAA_A__;
            unset($MdztII9);
            $MdztII9=$MdzI8;
            unset($MdztII7);
            $MdztII7=$MdztII9;
            $AAA_AA_['icon']=$MdztII7;
            unset($MdztII7);
            $MdztII7=0;
            $AAA_AAA=$MdztII7;
            $MdzI7=$AAA_AA_['pay_status']==1;
            if ($MdzI7) {
                unset($MdztII7);
                $MdztII7=$AAA_AA_['ident'];
                $AAA__AA[]=$MdztII7;
                $MdzzAvPI7=array();
                $MdzzAvPI7[]='diypage';
                $MdzzAvPI7[]='card';
                $MdzzAvPI7[]='news';
                $MdzzAvPI7[]='seckill';
                $MdzzAvPI7[]='feedback';
                $MdzzAvPI7[]='problem';
                $MdzzAvPI7[]='shippingfee';
                $MdzzAvPI7[]='notice';
                unset($MdztII7);
                $MdztII7="in_array";
                $A______A=$MdztII7;
                $MdzeFI8=$A______A($AAA_AA_['ident'],$MdzzAvPI7);
                if ($MdzeFI8) {
                    unset($MdztII7);
                    $MdztII7=1;
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='transfer21_mode';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['transfer_mode']);
                    $AAA_AAA=$MdztII7;
                    $MdzI7=$AAA_AAA==1;
                    if($MdzI7)goto MdzeWjgx1y;
                    goto Mdzx2j;
                    MdzeWjgx1y:
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['transfer_num']);
                    $AAAA___=$MdztII7;
                    $MdzI7=$AAAA___!=2;
                    if($MdzI7)goto MdzeWjgx21;
                    goto Mdzx2j;
                    MdzeWjgx21:
                    unset($MdztII7);
                    $MdztII7=0;
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='transfer_mode';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['transfer_mode']);
                    $AAA_AAA=$MdztII7;
                    $MdzI7=$AAA_AAA==1;
                    if($MdzI7)goto MdzeWjgx24;
                    goto Mdzx2j;
                    MdzeWjgx24:
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['transfer_num']);
                    $AAAA___=$MdztII7;
                    $MdzI7=$AAAA___!=3;
                    if($MdzI7)goto MdzeWjgx26;
                    goto Mdzx2j;
                    MdzeWjgx26:
                    unset($MdztII7);
                    $MdztII7=0;
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='jicha';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_jicha']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='repurchase';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_repurchase']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='jiandan';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_jiandan']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='yies_mode';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['yies_mode']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='repurchasepingji';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_repurchase_pingji']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='repurchasegold';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_repurchase_gold']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='appoint';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_appoint']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='directpush_achievement';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_directpush_achievement']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='directpush_jiandan';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_directpush_jiandan']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='below';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_below']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='team_building';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_team_building']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                $MdzI7=$AAA_AA_['ident']=='strikeout';
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=intval($AAAAAAA['fenxiao']['is_strikeout']);
                    $AAA_AAA=$MdztII7;
                    goto Mdzx2j;
                }
                unset($MdztII7);
                $MdztII7=intval($AAAAAAA[$AAA_AA_['ident']]['status']);
                $AAA_AAA=$MdztII7;
            }
            Mdzx2j:
            unset($MdztII7);
            $MdztII7=$AAA_AAA;
            $AAA_AA_['open']=$MdztII7;
            unset($MdztII7);
            $MdztII7="in_array";
            $A_____A_=$MdztII7;
            $MdzeFI7=$A_____A_($AAA_AA_['ident'],$AAA___A);
            if ($MdzeFI7) {
                unset($MdztII7);
                $MdztII7=$AAA_AA_;
                $AAA__A_[]=$MdztII7;
            }
            unset($MdzEc2);
            $MdzEc2=array();
            foreach($AAAAA_A as $AAAA__A=>&$AAAA_A_){$MdzEc2[$AAAA__A]=&$AAAA_A_;};
            unset($MdztII7);
            $MdztII7="is_array";
            $A____A_A=$MdztII7;
            $MdzeFI7=$A____A_A($AAAAA_A);
            if ($MdzeFI7) {
                unset($MdztII7);
                $MdztII7=&$MdzEc2;
                $AAAAA_A=&$MdztII7;
            }
            $Mdz2i=0;
            Mdzx3w:
            unset($MdztII7);
            $MdztII7="count";
            $A_____AA=$MdztII7;
            $MdzeFI7=$A_____AA($MdzEc2);
            $MdzI7=$Mdz2i<$MdzeFI7;
            if ($MdzI7) {
                unset($MdztII7);
                $MdztII7="array_keys";
                $A____A__=$MdztII7;
                $MdzeFI7=$A____A__($MdzEc2);
                unset($MdztII7);
                $MdztII7=$MdzeFI7;
                $AAAA__A=$MdztII7;
                unset($MdztII7);
                $MdztII7=$AAAA__A[$Mdz2i];
                $AAAA__A=$MdztII7;
                unset($MdztII7);
                $MdztII7=&$MdzEc2[$AAAA__A];
                $AAAA_A_=&$MdztII7;
                $MdzI7=$AAAA_A_['id']==$AAA_AA_['type'];
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7=$AAA_AA_;
                    $AAAA_A_['list'][]=$MdztII7;
                }
                $Mdz2i=$Mdz2i+1;
                goto Mdzx3w;
            }
            unset($AAAA_A_);
            $Mdz1i=$Mdz1i+1;
            goto Mdzx4k;
        }
        Cache::set("site_pay_plugin",$AAA__AA);
        $MdzzAvPI7=array();
        $MdzzAvPI7['uniacid']=UNIACID;
        unset($MdztII7);
        $MdztII7=Db::name("bbfx_base")->where($MdzzAvPI7)->value("hide_close_plugin");
        $AAAA_AA=$MdztII7;
        $MdzzAvPvPI7=array();
        $MdzzAvPvPI7['name']='置顶应用';
        $MdzzAvPvPI7['list']=$AAA__A_;
        $MdzzAvPvPI7['status']=1;
        $MdzzAvPI8=array();
        $MdzzAvPI8[]=$MdzzAvPvPI7;
        unset($MdztII7);
        $MdztII7=array_merge($MdzzAvPI8,$AAAAA_A);
        $AAAAA_A=$MdztII7;
        unset($MdzEc1);
        $MdzEc1=array();
        foreach($AAAAA_A as $AAA_A_A=>&$AAA_AA_){$MdzEc1[$AAA_A_A]=&$AAA_AA_;};
        $A___AA_A="is_array";
        $MdzeFI7=$A___AA_A($AAAAA_A);
        if ($MdzeFI7) {
            unset($MdztII7);
            $MdztII7=&$MdzEc1;
            $AAAAA_A=&$MdztII7;
        }
        $Mdz1i=0;
        Mdzxb8:
        $A___A_AA="count";
        $MdzeFI7=$A___A_AA($MdzEc1);
        $MdzI7=$Mdz1i<$MdzeFI7;
        if ($MdzI7) {
            unset($MdztII7);
            $MdztII7="array_keys";
            $A___AA__=$MdztII7;
            $MdzeFI7=$A___AA__($MdzEc1);
            unset($MdztII7);
            $MdztII7=$MdzeFI7;
            $AAA_A_A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$AAA_A_A[$Mdz1i];
            $AAA_A_A=$MdztII7;
            unset($MdztII7);
            $MdztII7=&$MdzEc1[$AAA_A_A];
            $AAA_AA_=&$MdztII7;
            if (empty($AAA_AA_['list'])) {
                unset($MdztII7);
                $MdztII7=0;
                $AAA_AA_['status']=$MdztII7;
            } else {
                unset($MdztII7);
                $MdztII7=0;
                $AAAAA__=$MdztII7;
                unset($MdzEc2);
                $MdzEc2=array();
                foreach($AAA_AA_['list'] as $AAAA__A=>&$AAAA_A_){$MdzEc2[$AAAA__A]=&$AAAA_A_;};
                unset($MdztII7);
                $MdztII7="is_array";
                $A___A_A_=$MdztII7;
                $MdzeFI7=$A___A_A_($AAA_AA_['list']);
                if ($MdzeFI7) {
                    unset($MdztII7);
                    $MdztII7=&$MdzEc2;
                    $AAA_AA_['list']=&$MdztII7;
                }
                $Mdz2i=0;
                Mdzxa1:
                unset($MdztII7);
                $MdztII7="count";
                $A___A___=$MdztII7;
                $MdzeFI7=$A___A___($MdzEc2);
                $MdzI7=$Mdz2i<$MdzeFI7;
                if ($MdzI7) {
                    unset($MdztII7);
                    $MdztII7="array_keys";
                    $A___A__A=$MdztII7;
                    $MdzeFI7=$A___A__A($MdzEc2);
                    unset($MdztII7);
                    $MdztII7=$MdzeFI7;
                    $AAAA__A=$MdztII7;
                    unset($MdztII7);
                    $MdztII7=$AAAA__A[$Mdz2i];
                    $AAAA__A=$MdztII7;
                    unset($MdztII7);
                    $MdztII7=&$MdzEc2[$AAAA__A];
                    $AAAA_A_=&$MdztII7;
                    $MdzI7=$AAAA_AA==1;
                    if ($MdzI7) {
                        $MdzI7=$AAAA_A_['open']==1;
                        $MdzI9=(bool)$MdzI7;
                        if ($MdzI9) {
                            $MdzI8=$AAAA_A_['status']==1;
                            $MdzI9=(bool)$MdzI8;
                        }
                        if ($MdzI9) {
                            $MdzoB2=$AAAAA__;
                            $MdzoB3=$AAAAA__+1;
                            unset($MdztII7);
                            $MdztII7=$MdzoB3;
                            $AAAAA__=$MdztII7;
                            goto Mdzxa2;
                        }
                        unset($MdztII7);
                        $MdztII7=0;
                        $AAAA_A_['status']=$MdztII7;
                        goto Mdzxa2;
                    }
                    $MdzI7=$AAAA_A_['status']==1;
                    if ($MdzI7) {
                        $MdzoB3=$AAAAA__;
                        $MdzoB4=$AAAAA__+1;
                        unset($MdztII7);
                        $MdztII7=$MdzoB4;
                        $AAAAA__=$MdztII7;
                    }
                    Mdzxa2:
                    $Mdz2i=$Mdz2i+1;
                    goto Mdzxa1;
                }
                unset($AAAA_A_);
                $MdzI7=$AAAAA__==0;
                if($MdzI7)goto MdzeWjgxap;
                goto Mdzxb9;
                MdzeWjgxap:
                unset($MdztII7);
                $MdztII7=0;
                $AAA_AA_['status']=$MdztII7;
            }
            Mdzxb9:
            $Mdz1i=$Mdz1i+1;
            goto Mdzxb8;
        }
        unset($AAA_AA_);
        return $AAAAA_A;
}public static function getPluginPageList()
{
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $A___AAA_=$MdztII7;
        unset($MdztII7);
        $MdztII7=self::getPlugins();
        $A___AAAA=$MdztII7;
        $MdzzAI7=array();
        unset($MdztII7);
        $MdztII7=$MdzzAI7;
        $A__A____=$MdztII7;
        unset($MdzEc1);
        $MdzEc1=array();
        foreach($A___AAAA as $A__A___A=>$A__A__A_){$MdzEc1[$A__A___A]=$A__A__A_;};
        $Mdz1i=0;
        Mdzxzo:
        $A_A_A_A_="count";
        $MdzeFI7=$A_A_A_A_($MdzEc1);
        $MdzI7=$Mdz1i<$MdzeFI7;
        if ($MdzI7) {
            unset($MdztII7);
            $MdztII7="array_keys";
            $A_A_A_AA=$MdztII7;
            $MdzeFI7=$A_A_A_AA($MdzEc1);
            unset($MdztII7);
            $MdztII7=$MdzeFI7;
            $A__A___A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$A__A___A[$Mdz1i];
            $A__A___A=$MdztII7;
            unset($MdztII7);
            $MdztII7=$MdzEc1[$A__A___A];
            $A__A__A_=$MdztII7;
            $MdzI7=$A__A__A_['status']==1;
            if ($MdzI7) {
                unset($MdzEc2);
                $MdzEc2=array();
                foreach($A__A__A_['list'] as $A__A__AA=>$A__A_A__){$MdzEc2[$A__A__AA]=$A__A_A__;};
                $Mdz2i=0;
                Mdzxi4:
                unset($MdztII7);
                $MdztII7="count";
                $A_A_A___=$MdztII7;
                $MdzeFI7=$A_A_A___($MdzEc2);
                $MdzI7=$Mdz2i<$MdzeFI7;
                if($MdzI7)goto MdzeWjgxoz;
                goto Mdzxzp;
                MdzeWjgxoz:
                unset($MdztII7);
                $MdztII7="array_keys";
                $A_A_A__A=$MdztII7;
                $MdzeFI7=$A_A_A__A($MdzEc2);
                unset($MdztII7);
                $MdztII7=$MdzeFI7;
                $A__A__AA=$MdztII7;
                unset($MdztII7);
                $MdztII7=$A__A__AA[$Mdz2i];
                $A__A__AA=$MdztII7;
                unset($MdztII7);
                $MdztII7=$MdzEc2[$A__A__AA];
                $A__A_A__=$MdztII7;
                unset($MdztII7);
                $MdztII7="in_array";
                $A_A_____=$MdztII7;
                $MdzeFI7=$A_A_____($A__A_A__['ident'],$A__A____);
                if ($MdzeFI7) {
                    unset($MdztII7);
                    $MdztII7=$A__A_A__['ident'];
                    $A__A____[]=$MdztII7;
                    $MdzI7=$A__A_A__['ident']=='fenxiao';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        unset($MdztII7);
                        $MdztII7=\app\common\model\bbfxshop\FenxiaoLevel::getLevels();
                        $A__A_A_A=$MdztII7;
                        $MdzzAvPI7=array();
                        $MdzzAvPI7["title"]="分销中心";
                        $MdzzAvPI7["link"]="/pages/fenxiao/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8["title"]="分销海报";
                        $MdzzAvPI8["link"]="/fenxiao/poster";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9["title"]="佣金提现";
                        $MdzzAvPI9["link"]="/fenxiao/withdrawal/index";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA["title"]="提现记录";
                        $MdzzAvPIA["link"]="/fenxiao/withdrawal/list";
                        $MdzzAvPIB=array();
                        $MdzzAvPIB["title"]="我的团队";
                        $MdzzAvPIB["link"]="/fenxiao/down";
                        $MdzzAvPIC=array();
                        $MdzzAvPIC["title"]="佣金订单";
                        $MdzzAvPIC["link"]="/fenxiao/order";
                        $MdzzAID=array();
                        $MdzzAID[]=$MdzzAvPI7;
                        $MdzzAID[]=$MdzzAvPI8;
                        $MdzzAID[]=$MdzzAvPI9;
                        $MdzzAID[]=$MdzzAvPIA;
                        $MdzzAID[]=$MdzzAvPIB;
                        $MdzzAID[]=$MdzzAvPIC;
                        unset($MdztII7);
                        $MdztII7=$MdzzAID;
                        $A__A_AA_=$MdztII7;
                        unset($MdzEc3);
                        $MdzEc3=array();
                        foreach($A__A_A_A as $A__A_AAA=>$A__AA___){$MdzEc3[$A__A_AAA]=$A__AA___;};
                        $Mdz3i=0;
                        Mdzxdh:
                        unset($MdztII7);
                        $MdztII7="count";
                        $A_A____A=$MdztII7;
                        $MdzeFI7=$A_A____A($MdzEc3);
                        $MdzI7=$Mdz3i<$MdzeFI7;
                        if ($MdzI7) {
                            unset($MdztII7);
                            $MdztII7="array_keys";
                            $A_A___A_=$MdztII7;
                            $MdzeFI7=$A_A___A_($MdzEc3);
                            unset($MdztII7);
                            $MdztII7=$MdzeFI7;
                            $A__A_AAA=$MdztII7;
                            unset($MdztII7);
                            $MdztII7=$A__A_AAA[$Mdz3i];
                            $A__A_AAA=$MdztII7;
                            unset($MdztII7);
                            $MdztII7=$MdzEc3[$A__A_AAA];
                            $A__AA___=$MdztII7;
                            $MdzvPI7="申请" . $A__AA___['title'];
                            $MdzvPI8="/fenxiao/apply?level=" . $A__AA___['id'];
                            $MdzzAI7=array();
                            $MdzzAI7["title"]=$MdzvPI7;
                            $MdzzAI7["link"]=$MdzvPI8;
                            unset($MdztII9);
                            $MdztII9=$MdzzAI7;
                            unset($MdztII7);
                            $MdztII7=$MdztII9;
                            $A__A_AA_[]=$MdztII7;
                            $Mdz3i=$Mdz3i+1;
                            goto Mdzxdh;
                        }
                        $MdzzAI7=array();
                        $MdzzAI7["title"]=$A__A_A__['name'];
                        $MdzzAI7["list"]=$A__A_AA_;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='merchant';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        unset($MdztII7);
                        $MdztII7=$_SERVER['HTTP_HOST'];
                        $A__AA__A=$MdztII7;
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="商户申请";
                        $MdzzAvPvPI7["link"]="/merchant/my/post";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="商户列表";
                        $MdzzAvPvPI8["link"]="/merchant/front/list";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="商户商品列表";
                        $MdzzAvPvPI9["link"]="/merchant/front/goodsList";
                        $MdzvPvPvPI7="https://" . $A__AA__A;
                        $MdzvPvPvPI8=$MdzvPvPvPI7 . "/merchant/h5";
                        $MdzzAvPvPIA=array();
                        $MdzzAvPvPIA["title"]="商户中心";
                        $MdzzAvPvPIA["link"]=$MdzvPvPvPI8;
                        $MdzzAvPIB=array();
                        $MdzzAvPIB[]=$MdzzAvPvPI7;
                        $MdzzAvPIB[]=$MdzzAvPvPI8;
                        $MdzzAvPIB[]=$MdzzAvPvPI9;
                        $MdzzAvPIB[]=$MdzzAvPvPIA;
                        $MdzzAIC=array();
                        $MdzzAIC["title"]=$A__A_A__['name'];
                        $MdzzAIC["list"]=$MdzzAvPIB;
                        unset($MdztII9);
                        $MdztII9=$MdzzAIC;
                        unset($MdztII7);
                        $MdztII7=$MdztII9;
                        $A___AAA_[]=$MdztII7;
                        $MdzzAI7=array();
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A__AA_A_=$MdztII7;
                        $MdzzAvPI7=array();
                        $MdzzAvPI7['uniacid']=UNIACID;
                        $MdzzAvPI7['is_shenhe']=1;
                        $MdzzAvPI7['status']=1;
                        unset($MdztII7);
                        $MdztII7=Db::name("bbfx_merchant")->where($MdzzAvPI7)->field("id,name")->select();
                        $A__AA_AA=$MdztII7;
                        unset($MdzEc4);
                        $MdzEc4=array();
                        foreach($A__AA_AA as $A__A__AA=>$A__A_A__){$MdzEc4[$A__A__AA]=$A__A_A__;};
                        $Mdz4i=0;
                        Mdzxdp:
                        unset($MdztII7);
                        $MdztII7="count";
                        $A_A___AA=$MdztII7;
                        $MdzeFI7=$A_A___AA($MdzEc4);
                        $MdzI7=$Mdz4i<$MdzeFI7;
                        if ($MdzI7) {
                            unset($MdztII7);
                            $MdztII7="array_keys";
                            $A_A__A__=$MdztII7;
                            $MdzeFI7=$A_A__A__($MdzEc4);
                            unset($MdztII7);
                            $MdztII7=$MdzeFI7;
                            $A__A__AA=$MdztII7;
                            unset($MdztII7);
                            $MdztII7=$A__A__AA[$Mdz4i];
                            $A__A__AA=$MdztII7;
                            unset($MdztII7);
                            $MdztII7=$MdzEc4[$A__A__AA];
                            $A__A_A__=$MdztII7;
                            $MdzvPI7='/merchant/front/category?mid=' . $A__A_A__['id'];
                            $MdzzAI7=array();
                            $MdzzAI7['title']=$A__A_A__['name'];
                            $MdzzAI7['link']=$MdzvPI7;
                            unset($MdztII8);
                            $MdztII8=$MdzzAI7;
                            unset($MdztII7);
                            $MdztII7=$MdztII8;
                            $A__AA_A_[]=$MdztII7;
                            $Mdz4i=$Mdz4i+1;
                            goto Mdzxdp;
                        }
                        $MdzzAI7=array();
                        $MdzzAI7["title"]="商户分类页面";
                        $MdzzAI7["list"]=$A__AA_A_;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='coupon';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="兑换优惠券";
                        $MdzzAvPvPI7["link"]="/plugin/coupon/exchange";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='crazy';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="分红组";
                        $MdzzAvPvPI7["link"]="/plugin/crazy/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='super_maihuo';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="分红组";
                        $MdzzAvPvPI7["link"]="/plugin/super_maihuo/roomList";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='return';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="返还释放";
                        $MdzzAvPvPI7["link"]="/plugin/return/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="返还记录";
                        $MdzzAvPvPI8["link"]="/plugin/return/list";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="返还积分";
                        $MdzzAvPvPI9["link"]="/plugin/return/list?type=2";
                        $MdzzAvPvPIA=array();
                        $MdzzAvPvPIA["title"]="返还余额";
                        $MdzzAvPvPIA["link"]="/plugin/return/list?type=1";
                        $MdzzAvPIB=array();
                        $MdzzAvPIB[]=$MdzzAvPvPI7;
                        $MdzzAvPIB[]=$MdzzAvPvPI8;
                        $MdzzAvPIB[]=$MdzzAvPvPI9;
                        $MdzzAvPIB[]=$MdzzAvPvPIA;
                        $MdzzAIC=array();
                        $MdzzAIC["title"]=$A__A_A__['name'];
                        $MdzzAIC["list"]=$MdzzAvPIB;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIC;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='agent';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="查询区域";
                        $MdzzAvPvPI7["link"]="/plugin/agent/queryArea";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='scoreshop';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="积分商城";
                        $MdzzAvPvPI7["link"]="/plugin/scoreshop/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="兑换记录";
                        $MdzzAvPvPI8["link"]="/plugin/scoreshop/order/index";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="积分商品列表";
                        $MdzzAvPvPI9["link"]="/plugin/scoreshop/goods/index";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA[]=$MdzzAvPvPI7;
                        $MdzzAvPIA[]=$MdzzAvPvPI8;
                        $MdzzAvPIA[]=$MdzzAvPvPI9;
                        $MdzzAIB=array();
                        $MdzzAIB["title"]=$A__A_A__['name'];
                        $MdzzAIB["list"]=$MdzzAvPIA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIB;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='transfer_account';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="余额转账";
                        $MdzzAvPvPI7["link"]="/plugin/transfer_account/index?type=1";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="积分转账";
                        $MdzzAvPvPI8["link"]="/plugin/transfer_account/index?type=2";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9[]=$MdzzAvPvPI7;
                        $MdzzAvPI9[]=$MdzzAvPvPI8;
                        $MdzzAIA=array();
                        $MdzzAIA["title"]=$A__A_A__['name'];
                        $MdzzAIA["list"]=$MdzzAvPI9;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIA;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='repurchasegold';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="复购金转账";
                        $MdzzAvPvPI7["link"]="/plugin/transfer_account/index?type=4";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='card';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="会员卡";
                        $MdzzAvPvPI7["link"]="/plugin/card/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='short_video';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="短视频";
                        $MdzzAvPvPI7["link"]="/plugin/short_video/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='news';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPI7=array();
                        $MdzzAvPI7["title"]="文章列表";
                        $MdzzAvPI7["link"]="/plugin/news/article";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8["title"]="视频列表";
                        $MdzzAvPI8["link"]="/plugin/news/video";
                        $MdzzAI9=array();
                        $MdzzAI9[]=$MdzzAvPI7;
                        $MdzzAI9[]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A__AAA__=$MdztII7;
                        $MdzzAvPI7=array();
                        $MdzzAvPI7['uniacid']=UNIACID;
                        $MdzzAvPI7['type']=1;
                        $MdzzAvPI7['status']=1;
                        unset($MdztII7);
                        $MdztII7=Db::name("bbfx_news_category")->where($MdzzAvPI7)->select();
                        $A__AAA_A=$MdztII7;
                        $MdzI7=!empty($A__AAA_A);
                        if ($MdzI7) {
                            unset($MdzEc5);
                            $MdzEc5=array();
                            foreach($A__AAA_A as $A__A_AAA=>$A__AA___){$MdzEc5[$A__A_AAA]=$A__AA___;};
                            $Mdz5i=0;
                            Mdzxeu:
                            unset($MdztII7);
                            $MdztII7="count";
                            $A_A__A_A=$MdztII7;
                            $MdzeFI7=$A_A__A_A($MdzEc5);
                            $MdzI7=$Mdz5i<$MdzeFI7;
                            if ($MdzI7) {
                                unset($MdztII7);
                                $MdztII7="array_keys";
                                $A_A__AA_=$MdztII7;
                                $MdzeFI7=$A_A__AA_($MdzEc5);
                                unset($MdztII7);
                                $MdztII7=$MdzeFI7;
                                $A__A_AAA=$MdztII7;
                                unset($MdztII7);
                                $MdztII7=$A__A_AAA[$Mdz5i];
                                $A__A_AAA=$MdztII7;
                                unset($MdztII7);
                                $MdztII7=$MdzEc5[$A__A_AAA];
                                $A__AA___=$MdztII7;
                                $MdzvPI7="文章-" . $A__AA___['title'];
                                $MdzvPI8="/plugin/news/article?category_id=" . $A__AA___['id'];
                                $MdzzAI7=array();
                                $MdzzAI7["title"]=$MdzvPI7;
                                $MdzzAI7["link"]=$MdzvPI8;
                                unset($MdztII9);
                                $MdztII9=$MdzzAI7;
                                unset($MdztII7);
                                $MdztII7=$MdztII9;
                                $A__AAA__[]=$MdztII7;
                                $Mdz5i=$Mdz5i+1;
                                goto Mdzxeu;
                            }
                            unset($A__A__A_);
                        }
                        $MdzzAI7=array();
                        $MdzzAI7["title"]=$A__A_A__['name'];
                        $MdzzAI7["list"]=$A__AAA__;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='contract';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="我的合同";
                        $MdzzAvPvPI7["link"]="/plugin/contract/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='cumulative_fanhuan';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="返还余额";
                        $MdzzAvPvPI7["link"]="/plugin/cumulative_fanhuan/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="返还积分";
                        $MdzzAvPvPI8["link"]="/plugin/cumulative_fanhuan/score";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="返还记录";
                        $MdzzAvPvPI9["link"]="/plugin/cumulative_fanhuan/record";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA[]=$MdzzAvPvPI7;
                        $MdzzAvPIA[]=$MdzzAvPvPI8;
                        $MdzzAvPIA[]=$MdzzAvPvPI9;
                        $MdzzAIB=array();
                        $MdzzAIB["title"]=$A__A_A__['name'];
                        $MdzzAIB["list"]=$MdzzAvPIA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIB;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='cloud_warehouse';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="云仓商品";
                        $MdzzAvPvPI7["link"]="/plugin/cloud_warehouse/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="商品提货";
                        $MdzzAvPvPI8["link"]="/plugin/cloud_warehouse/delivery";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9[]=$MdzzAvPvPI7;
                        $MdzzAvPI9[]=$MdzzAvPvPI8;
                        $MdzzAIA=array();
                        $MdzzAIA["title"]=$A__A_A__['name'];
                        $MdzzAIA["list"]=$MdzzAvPI9;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIA;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='dynamic_redpacket';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="动态红包";
                        $MdzzAvPvPI7["link"]="/plugin/dynamic_redpacket/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='problem';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="常见问题";
                        $MdzzAvPvPI7["link"]="/plugin/faq/faq";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='deposit_release';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="预存释放";
                        $MdzzAvPvPI7["link"]="/plugin/deposit_release/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="预存款存入";
                        $MdzzAvPvPI8["link"]="/plugin/deposit_release/deposit";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="预存款提现";
                        $MdzzAvPvPI9["link"]="/pages/user/withdrawal/submit?type=6";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA[]=$MdzzAvPvPI7;
                        $MdzzAvPIA[]=$MdzzAvPvPI8;
                        $MdzzAvPIA[]=$MdzzAvPvPI9;
                        $MdzzAIB=array();
                        $MdzzAIB["title"]=$A__A_A__['name'];
                        $MdzzAIB["list"]=$MdzzAvPIA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIB;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='signin';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="签到有礼";
                        $MdzzAvPvPI7["link"]="/plugin/signin/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="签到记录";
                        $MdzzAvPvPI8["link"]="/plugin/signin/list";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9[]=$MdzzAvPvPI7;
                        $MdzzAvPI9[]=$MdzzAvPvPI8;
                        $MdzzAIA=array();
                        $MdzzAIA["title"]=$A__A_A__['name'];
                        $MdzzAIA["list"]=$MdzzAvPI9;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIA;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='pintuan';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="拼团首页";
                        $MdzzAvPvPI7["link"]="/plugin/pintuan/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="我的拼团";
                        $MdzzAvPvPI8["link"]="/plugin/pintuan/mine";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="拼团列表页";
                        $MdzzAvPvPI9["link"]="/plugin/pintuan/list";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA[]=$MdzzAvPvPI7;
                        $MdzzAvPIA[]=$MdzzAvPvPI8;
                        $MdzzAvPIA[]=$MdzzAvPvPI9;
                        $MdzzAIB=array();
                        $MdzzAIB["title"]=$A__A_A__['name'];
                        $MdzzAIB["list"]=$MdzzAvPIA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIB;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='feedback';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="意见反馈";
                        $MdzzAvPvPI7["link"]="/pages/feedback/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='sconnection';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="晋升审核";
                        $MdzzAvPvPI7["link"]="/plugin/sconnection/shenhe";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="晋升申请";
                        $MdzzAvPvPI8["link"]="/plugin/sconnection/apply";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="晋升记录";
                        $MdzzAvPvPI9["link"]="/plugin/sconnection/upgradeLog";
                        $MdzzAvPvPIA=array();
                        $MdzzAvPvPIA["title"]="修改微信";
                        $MdzzAvPvPIA["link"]="/pages/user/set?stype=1";
                        $MdzzAvPIB=array();
                        $MdzzAvPIB[]=$MdzzAvPvPI7;
                        $MdzzAvPIB[]=$MdzzAvPvPI8;
                        $MdzzAvPIB[]=$MdzzAvPvPI9;
                        $MdzzAvPIB[]=$MdzzAvPvPIA;
                        $MdzzAIC=array();
                        $MdzzAIC["title"]=$A__A_A__['name'];
                        $MdzzAIC["list"]=$MdzzAvPIB;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIC;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='paihangbang';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="排行榜";
                        $MdzzAvPvPI7["link"]="/plugin/rank/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='yajin';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="押金";
                        $MdzzAvPvPI7["link"]="/plugin/yajin/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='smaterial';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="分享素材";
                        $MdzzAvPvPI7["link"]="/plugin/smaterial/category";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='qwen';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="Ai问答";
                        $MdzzAvPvPI7["link"]="/plugin/ai/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='shuziren';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="Ai数字人";
                        $MdzzAvPvPI7["link"]="/plugin/digitalHumans/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='contribution';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="贡献值";
                        $MdzzAvPvPI7["link"]="/plugin/contribution/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='chat';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="聊天列表";
                        $MdzzAvPvPI7["link"]="/plugin/IM/list";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="平台客服";
                        $MdzzAvPvPI8["link"]="platform-contact";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9[]=$MdzzAvPvPI7;
                        $MdzzAvPI9[]=$MdzzAvPvPI8;
                        $MdzzAIA=array();
                        $MdzzAIA["title"]=$A__A_A__['name'];
                        $MdzzAIA["list"]=$MdzzAvPI9;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIA;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='activity';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="活动管理";
                        $MdzzAvPvPI7["link"]="/plugin/activity/activityMannage";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="活动发布";
                        $MdzzAvPvPI8["link"]="/plugin/activity/edit";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="活动列表";
                        $MdzzAvPvPI9["link"]="/plugin/activity/publicList";
                        $MdzzAvPvPIA=array();
                        $MdzzAvPvPIA["title"]="报名记录";
                        $MdzzAvPvPIA["link"]="/plugin/activity/list";
                        $MdzzAvPIB=array();
                        $MdzzAvPIB[]=$MdzzAvPvPI7;
                        $MdzzAvPIB[]=$MdzzAvPvPI8;
                        $MdzzAvPIB[]=$MdzzAvPvPI9;
                        $MdzzAvPIB[]=$MdzzAvPvPIA;
                        $MdzzAIC=array();
                        $MdzzAIC["title"]=$A__A_A__['name'];
                        $MdzzAIC["list"]=$MdzzAvPIB;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIC;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='appoint';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="指定用户";
                        $MdzzAvPvPI7["link"]="/plugin/appoint/user";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='form';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPI7=array();
                        $MdzzAvPI7['uniacid']=UNIACID;
                        $MdzzAvPI7['status']=1;
                        unset($MdztII7);
                        $MdztII7=Db::name("bbfx_form")->where($MdzzAvPI7)->field("id,title")->select();
                        $A__AAAA_=$MdztII7;
                        $MdzI7=!empty($A__AAAA_);
                        if($MdzI7)goto MdzeWjgxgq;
                        goto Mdzxi5;
                        MdzeWjgxgq:
                        $MdzzAI7=array();
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A__AAAAA=$MdztII7;
                        unset($MdzEc6);
                        $MdzEc6=array();
                        foreach($A__AAAA_ as $A__AA___){$MdzEc6[]=$A__AA___;};
                        $Mdz6i=0;
                        Mdzxgr:
                        unset($MdztII7);
                        $MdztII7="count";
                        $A_A__AAA=$MdztII7;
                        $MdzeFI7=$A_A__AAA($MdzEc6);
                        $MdzI7=$Mdz6i<$MdzeFI7;
                        if ($MdzI7) {
                            $Mdz6Key=array_keys($MdzEc6);
                            $Mdz6Key=$Mdz6Key[$Mdz6i];
                            unset($MdztII7);
                            $MdztII7=$MdzEc6[$Mdz6Key];
                            $A__AA___=$MdztII7;
                            $MdzvPI7="/plugin/form/index?id=" . $A__AA___['id'];
                            $MdzzAI7=array();
                            $MdzzAI7["title"]=$A__AA___['title'];
                            $MdzzAI7["link"]=$MdzvPI7;
                            unset($MdztII8);
                            $MdztII8=$MdzzAI7;
                            unset($MdztII7);
                            $MdztII7=$MdztII8;
                            $A__AAAAA[]=$MdztII7;
                            $Mdz6i=$Mdz6i+1;
                            goto Mdzxgr;
                        }
                        $MdzzAI7=array();
                        $MdzzAI7["title"]=$A__A_A__['name'];
                        $MdzzAI7["list"]=$A__AAAAA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI7;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='workorder';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="用户工单";
                        $MdzzAvPvPI7["link"]="/plugin/work_order/manage";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="我的工单";
                        $MdzzAvPvPI8["link"]="/plugin/work_order/index";
                        $MdzzAvPvPI9=array();
                        $MdzzAvPvPI9["title"]="接单大厅";
                        $MdzzAvPvPI9["link"]="/plugin/work_order/public";
                        $MdzzAvPIA=array();
                        $MdzzAvPIA[]=$MdzzAvPvPI7;
                        $MdzzAvPIA[]=$MdzzAvPvPI8;
                        $MdzzAvPIA[]=$MdzzAvPvPI9;
                        $MdzzAIB=array();
                        $MdzzAIB["title"]=$A__A_A__['name'];
                        $MdzzAIB["list"]=$MdzzAvPIA;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIB;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='luckywheel';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="转盘抽奖";
                        $MdzzAvPvPI7["link"]="/plugin/luckywheel/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='tongue_diagnosis';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="AI舌诊";
                        $MdzzAvPvPI7["link"]="/plugin/tongue_diagnosis/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='pabonus';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="项目列表";
                        $MdzzAvPvPI7["link"]="/plugin/pabonus/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='queue_mode';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="排队免单";
                        $MdzzAvPvPI7["link"]="/plugin/queue_mode/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='atransfer';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="直推业绩转移";
                        $MdzzAvPvPI7["link"]="/plugin/atransfer/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='capitalpool';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="资金池";
                        $MdzzAvPvPI7["link"]="/plugin/capitalpool/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='aabonus';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="灵动加权分红";
                        $MdzzAvPvPI7["link"]="/plugin/aabonus/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='salequota';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="销售配额";
                        $MdzzAvPvPI7["link"]="/plugin/salequota/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='bargain';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="砍价商品";
                        $MdzzAvPvPI7["link"]="/plugin/bargain/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='cashlottery';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="抽奖记录";
                        $MdzzAvPvPI7["link"]="/plugin/cashlottery/log";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='contribute_vadded';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="贡献增值";
                        $MdzzAvPvPI7["link"]="/plugin/contribute_vadded/index";
                        $MdzzAvPvPI8=array();
                        $MdzzAvPvPI8["title"]="贡献分转账";
                        $MdzzAvPvPI8["link"]="/plugin/transfer_account/index?type=15";
                        $MdzzAvPI9=array();
                        $MdzzAvPI9[]=$MdzzAvPvPI7;
                        $MdzzAvPI9[]=$MdzzAvPvPI8;
                        $MdzzAIA=array();
                        $MdzzAIA["title"]=$A__A_A__['name'];
                        $MdzzAIA["list"]=$MdzzAvPI9;
                        unset($MdztII7);
                        $MdztII7=$MdzzAIA;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='incentivead';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if ($MdzI9) {
                        $MdzzAvPvPI7=array();
                        $MdzzAvPvPI7["title"]="激励广告";
                        $MdzzAvPvPI7["link"]="/plugin1/reward_ad/index";
                        $MdzzAvPI8=array();
                        $MdzzAvPI8[]=$MdzzAvPvPI7;
                        $MdzzAI9=array();
                        $MdzzAI9["title"]=$A__A_A__['name'];
                        $MdzzAI9["list"]=$MdzzAvPI8;
                        unset($MdztII7);
                        $MdztII7=$MdzzAI9;
                        $A___AAA_[]=$MdztII7;
                        goto Mdzxi5;
                    }
                    $MdzI7=$A__A_A__['ident']=='sreturn';
                    $MdzI9=(bool)$MdzI7;
                    if ($MdzI9) {
                        $MdzI8=$A__A_A__['pay_status']==1;
                        $MdzI9=(bool)$MdzI8;
                    }
                    if($MdzI9)goto MdzeWjgxi3;
                    goto Mdzxi5;
                    MdzeWjgxi3:
                    $MdzzAvPvPI7=array();
                    $MdzzAvPvPI7["title"]="返还余额";
                    $MdzzAvPvPI7["link"]="/plugin1/sreturn/index";
                    $MdzzAvPvPI8=array();
                    $MdzzAvPvPI8["title"]="返还积分";
                    $MdzzAvPvPI8["link"]="/plugin1/sreturn/score";
                    $MdzzAvPvPI9=array();
                    $MdzzAvPvPI9["title"]="返还记录";
                    $MdzzAvPvPI9["link"]="/plugin1/sreturn/record";
                    $MdzzAvPIA=array();
                    $MdzzAvPIA[]=$MdzzAvPvPI7;
                    $MdzzAvPIA[]=$MdzzAvPvPI8;
                    $MdzzAvPIA[]=$MdzzAvPvPI9;
                    $MdzzAIB=array();
                    $MdzzAIB["title"]=$A__A_A__['name'];
                    $MdzzAIB["list"]=$MdzzAvPIA;
                    unset($MdztII7);
                    $MdztII7=$MdzzAIB;
                    $A___AAA_[]=$MdztII7;
                }
                Mdzxi5:
                $Mdz2i=$Mdz2i+1;
                goto Mdzxi4;
            }
            Mdzxzp:
            $Mdz1i=$Mdz1i+1;
            goto Mdzxzo;
        }
        return $A___AAA_;
}
}
