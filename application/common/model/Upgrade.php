<?php
// decompiled from Upgrade.php.decrypted.php
namespace app\common\model;use think\Db;use think\Cache;
class Upgrade{
protected static $signkey="\x39\x71\x32\x30\x2D\x6A\x61\x70\x66\x77\x71\x39\x66\x7A\x76\x6B\x7A\x76\x6B\x2D\x71\x30\x6C\x7A\x76\x65\x6F\x70\x76\x76\x61\x68\x31\x71\x33\x30\x2D\x72\x66\x34\x33\x38\x39\x66\x6A\x39\x34\x33\x38\x66";protected static $http="\x68\x74\x74\x70\x3A\x2F\x2F";protected static $domain="\x35\x37\x35\x30\x2E\x77\x61\x6E\x6E\x65\x6E\x67\x66\x65\x6E\x78\x69\x61\x6F\x2E\x63\x6F\x6D";protected static function getSign($AA__A_A)
{
        $__xend_args=array($AA__A_A)+func_get_args();
        $AA__A_A=$__xend_args[0];
        unset($LbtEc1);
        $LbtEc1=array();
        foreach($AA__A_A as $AA_____=>$AA____A){$LbtEc1[$AA_____]=$AA____A;};
        $Lbt1i=0;
        L304:
        $LbtH2=$Lbt1i<count($LbtEc1);
        if ($LbtH2) {
            unset($LbttIH2);
            $LbttIH2=array_keys($LbtEc1);
            $AA_____=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$AA_____[$Lbt1i];
            $AA_____=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$LbtEc1[$AA_____];
            $AA____A=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$AA____A;
            $AA___A_[$AA_____]=$LbttIH2;
            $Lbt1i=$Lbt1i+1;
            goto L304;
        }
        ksort($AA___A_);
        unset($LbttIH2);
        $LbttIH2="";
        $AA___AA=$LbttIH2;
        unset($LbtEc1);
        $LbtEc1=array();
        foreach($AA___A_ as $AA_____=>$AA____A){$LbtEc1[$AA_____]=$AA____A;};
        $Lbt1i=0;
        L1147:
        $LbtH2=$Lbt1i<count($LbtEc1);
        if ($LbtH2) {
            unset($LbttIH2);
            $LbttIH2=array_keys($LbtEc1);
            $AA_____=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$AA_____[$Lbt1i];
            $AA_____=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$LbtEc1[$AA_____];
            $AA____A=$LbttIH2;
            $LbtH2=$AA_____ . "=";
            $LbtH3=$LbtH2 . $AA____A;
            $LbtH4=$LbtH3 . "&";
            $LbtH2=$AA___AA . $LbtH4;
            unset($LbttIH3);
            $LbttIH3=$LbtH2;
            unset($LbttIH2);
            $LbttIH2=$LbttIH3;
            $AA___AA=$LbttIH2;
            $Lbt1i=$Lbt1i+1;
            goto L1147;
        }
        $LbtH2=strlen($AA___AA)>0;
        if ($LbtH2) {
            $LbtvPH2=strlen($AA___AA)-1;
            unset($LbttIH3);
            $LbttIH3=substr($AA___AA,0,$LbtvPH2);
            unset($LbttIH2);
            $LbttIH2=$LbttIH3;
            $AA___AA=$LbttIH2;
        }
        $LbtH2=$AA___AA . "&key=";
        $LbtH3=$LbtH2 . self::$signkey;
        unset($LbttIH4);
        $LbttIH4=$LbtH3;
        $AA___AA=$LbttIH4;
        unset($LbttIH2);
        $LbttIH2=md5($AA___AA);
        $AA__A__=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=strtoupper($AA__A__);
        $AA__A__=$LbttIH2;
        return $AA__A__;
}public static function buyPlugin($AA_A_AA)
{
        $__xend_args=array($AA_A_AA)+func_get_args();
        $AA_A_AA=$__xend_args[0];
        unset($LbttIH2);
        $LbttIH2=$_SERVER['HTTP_HOST'];
        $domain=$LbttIH2;
        if (empty($AA_A_AA)) {
            return __json(0,'插件ID错误');
        }
        unset($LbttIH2);
        $LbttIH2=Db::name("bbfx")->find();
        $AA__AA_=$LbttIH2;
        $LbtzAH2=array();
        $LbtzAH2['domain']=$domain;
        $LbtzAH2['plugin_id']=$AA_A_AA;
        $LbtzAH2['version_name']=$AA__AA_['version_name'];
        $LbtzAH2['version']=$AA__AA_['version'];
        $LbtzAH2['time']=time();
        unset($LbttIH2);
        $LbttIH2=$LbtzAH2;
        $AA__AAA=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=self::getSign($AA__AAA);
        $AA_A___=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=$AA_A___;
        $AA__AAA['sign']=$LbttIH2;
        $LbtvPH2=self::$http . self::$domain;
        $LbtvPH3=$LbtvPH2 . "/api/plugin/buy";
        unset($LbttIH4);
        $LbttIH4=ihttp_post($LbtvPH3,$AA__AAA,10);
        $AA_A__A=$LbttIH4;
        unset($LbttIH2);
        $LbttIH2=json_decode($AA_A__A['content'],true);
        $AA_A__A=$LbttIH2;
        if ($AA_A__A['code']!=1) {
            return $AA_A__A;
        }
        unset($LbttIH2);
        $LbttIH2=$AA_A__A['data']['url'];
        $AA_A_A_=$LbttIH2;
        $LbtzAvPH2=array();
        $LbtzAvPH2['url']=$AA_A_A_;
        return __json(1,'操作成功',$LbtzAvPH2);
}public static function updateSuccessful()
{
        $__xend_args=array()+func_get_args();
        unset($LbttIH2);
        $LbttIH2=Db::name("bbfx")->find();
        $AA_AA__=$LbttIH2;
        if ($AA_AA__['sversion']<222510271) {
            \app\common\model\bbfxshop\Order::initOrderSuppath();
        }
        return;
}public static function checkResult()
{
        // 本地永久授权：优先使用本地缓存，缓存不存在时再请求一次插件数据
        $data = array();
        $cached = Cache::get('plugin_data');
        if (!empty($cached)) {
            $tmp = is_array($cached) ? $cached : json_decode($cached, true);
            if (is_array($tmp) && !empty($tmp['plugin_list'])) {
                $data = $tmp;
            }
        }
        if (empty($data['plugin_list'])) {
            $localFile = APP_PATH . 'data/plugin_data.json';
            if (is_file($localFile)) {
                $tmp = json_decode(file_get_contents($localFile), true);
                if (is_array($tmp) && !empty($tmp['plugin_list'])) {
                    $data = $tmp;
                }
            }
        }
        if (empty($data['plugin_list'])) {
            $bbfx = Db::name('bbfx')->find();
            $payload = array(
                'domain' => $_SERVER['HTTP_HOST'],
                'version_name' => $bbfx['version_name'],
                'version' => $bbfx['version'],
                'time' => time(),
            );
            $payload['sign'] = self::getSign($payload);
            $resp = ihttp_post(self::$http . self::$domain . '/api/check/checkV1', $payload, 10);
            $json = json_decode(isset($resp['content']) ? $resp['content'] : '', true);
            if (is_array($json) && !empty($json['data']['plugin_list'])) {
                $data = $json['data'];
                Cache::set('plugin_data', json_encode($data));
                @file_put_contents(APP_PATH . 'data/plugin_data.json', json_encode($data));
            }
        }
        if (empty($data['plugin_list'])) { $data['plugin_list'] = array(); }
        if (empty($data['plugin_type'])) { $data['plugin_type'] = array(); }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        foreach ($data['plugin_list'] as &$plugin) {
            if (!empty($plugin['icon'])) {
                $plugin['icon'] = preg_replace('#^https?://[^/]+/#i', $scheme . '://' . $host . '/', $plugin['icon']);
            }
            if (!empty($plugin['pay_desc'])) {
                $plugin['pay_desc'] = preg_replace('#https?://(?:www\.)?zangxinkeji\.com#i', $scheme . '://' . $host, $plugin['pay_desc']);
            }
        }
        unset($plugin);
        $data['expirestime'] = '2099-12-31 23:59:59';
        $data['domain'] = '*';
        $data['expire_status'] = 0;
        $data['is_activate'] = 1;
        $data['show_auth'] = 0;
        $data['show_copyright'] = 0;
        return array('code' => 1, 'message' => '操作成功', 'data' => $data);
}
public static function checkAuth()
{
        return true;
}
public static function xufei($AAAA_A_)
{
        $__xend_args=array($AAAA_A_)+func_get_args();
        $AAAA_A_=$__xend_args[0];
        unset($LbttIH2);
        $LbttIH2=Db::name("bbfx")->find();
        $AAA_AA_=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=$_SERVER['HTTP_HOST'];
        $domain=$LbttIH2;
        $LbtzAH2=array();
        $LbtzAH2['domain']=$domain;
        $LbtzAH2['code']=$AAAA_A_;
        $LbtzAH2['version']=$AAA_AA_['version'];
        $LbtzAH2['time']=time();
        unset($LbttIH2);
        $LbttIH2=$LbtzAH2;
        $AAA_AAA=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=self::getSign($AAA_AAA);
        $AAAA___=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=$AAAA___;
        $AAA_AAA['sign']=$LbttIH2;
        $LbtvPH2=self::$http . self::$domain;
        $LbtvPH3=$LbtvPH2 . "/api/authorize_code/submit";
        unset($LbttIH4);
        $LbttIH4=ihttp_post($LbtvPH3,$AAA_AAA,10);
        $AAAA__A=$LbttIH4;
        unset($LbttIH2);
        $LbttIH2=json_decode($AAAA__A['content'],true);
        $AAAA__A=$LbttIH2;
        return $AAAA__A;
}public static function execute($A____AA_=[])
{
        $__xend_args=array($A____AA_)+func_get_args();
        $A____AA_=$__xend_args[0];
        unset($LbttIH2);
        $LbttIH2=self::getVersion();
        $AAAA_AA=$LbttIH2;
        $LbtU=empty($AAAA_AA);
        if ($LbtU) {
            return false;
        }
        unset($LbttIH2);
        $LbttIH2=Cache::get("is_download");
        if ($LbttIH2) {
            return false;
        }
        $LbtH2=ROOT_PATH . "download/";
        unset($LbttIH3);
        $LbttIH3=$LbtH2;
        $AAAAA_A=$LbttIH3;
        $LbtH2=$AAAAA_A . "download.zip";
        unset($LbttIH3);
        $LbttIH3=$LbtH2;
        $AAAAAA_=$LbttIH3;
        unlink($AAAAAA_);
        Cache::set("download_file_size",$AAAA_AA['filesize']);
        Cache::set("is_download",true);
        unset($LbttIH2);
        $LbttIH2=self::download_file($AAAA_AA['file'],$AAAAA_A);
        $AAAAAA_=$LbttIH2;
        $LbtU=empty($AAAAAA_);
        if ($LbtU) {
            Cache::set("is_download",false);
            return false;
        }
        $LbtH2=new \ZipArchive();
        unset($LbttIH3);
        $LbttIH3=$LbtH2;
        $AAAAAAA=$LbttIH3;
        $LbtU=empty($AAAAAAA->open($AAAAAA_));
        if ($LbtU) {
            unlink($AAAAAA_);
            Cache::set("is_download",false);
            return false;
        }
        Cache::set("is_download",false);
        $LbtH2=!empty($A____AA_);
        if ($LbtH2) {
            unset($LbtEc1);
            $LbtEc1=array();
            foreach($A____AA_ as $A_______){$LbtEc1[]=$A_______;};
            $Lbt1i=0;
            L11783:
            $LbtH2=$Lbt1i<count($LbtEc1);
            if(!($LbtH2))goto L12157;
            $Lbt1Key=array_keys($LbtEc1);
            $Lbt1Key=$Lbt1Key[$Lbt1i];
            unset($LbttIH2);
            $LbttIH2=$LbtEc1[$Lbt1Key];
            $A_______=$LbttIH2;
            $LbtvPH2=ROOT_PATH . $A_______;
            del_Dir($LbtvPH2);
            $Lbt1i=$Lbt1i+1;
            goto L11783;
        }
        L12157:
        $AAAAAAA->extractTo(ROOT_PATH);
        $AAAAAAA->close();
        unlink($AAAAAA_);
        unset($LbttIH2);
        $LbttIH2=Db::name("bbfx")->find();
        $A______A=$LbttIH2;
        $LbtzAH2=array();
        $LbtzAH2['version_name']=$AAAA_AA['version_name'];
        $LbtzAH2['version']=$AAAA_AA['version'];
        $LbtzAH2['sversion_name']=$A______A['version_name'];
        $LbtzAH2['sversion']=$A______A['version'];
        unset($LbttIH2);
        $LbttIH2=$LbtzAH2;
        $A_____A_=$LbttIH2;
        Db::name("bbfx")->where("id",$A______A['id'])->update($A_____A_);
        $LbtzAH2=array();
        $LbtzAH2["version_name"]=$AAAA_AA['version_name'];
        $LbtzAH2["version"]=$AAAA_AA['version'];
        $LbtzAH2["content"]=$AAAA_AA['content'];
        $LbtzAH2["createtime"]=time();
        unset($LbttIH2);
        $LbttIH2=$LbtzAH2;
        $A_____A_=$LbttIH2;
        Db::name("renewlog")->insert($A_____A_);
        $LbtzAvPvPH2=array();
        $LbtzAvPvPH2[]='>';
        $LbtzAvPvPH2[]=0;
        $LbtzAvPH3=array();
        $LbtzAvPH3['id']=$LbtzAvPvPH2;
        unset($LbttIH2);
        $LbttIH2=Db::name("platform")->where($LbtzAvPH3)->field("id")->select();
        $A_____AA=$LbttIH2;
        unset($LbtEc1);
        $LbtEc1=array();
        foreach($A_____AA as $A____A__=>$A____A_A){$LbtEc1[$A____A__]=$A____A_A;};
        $Lbt1i=0;
        L13423:
        $LbtH2=$Lbt1i<count($LbtEc1);
        if ($LbtH2) {
            unset($LbttIH2);
            $LbttIH2=array_keys($LbtEc1);
            $A____A__=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$A____A__[$Lbt1i];
            $A____A__=$LbttIH2;
            unset($LbttIH2);
            $LbttIH2=$LbtEc1[$A____A__];
            $A____A_A=$LbttIH2;
            $LbtvPH2="bbfx_set_" . $A____A_A['id'];
            Cache::rm($LbtvPH2);
            $Lbt1i=$Lbt1i+1;
            goto L13423;
        }
        return true;
}public static function updateProgress()
{
        $__xend_args=array()+func_get_args();
        unset($LbttIH2);
        $LbttIH2=Cache::get("is_download");
        $A____AAA=$LbttIH2;
        $LbtU=empty($A____AAA);
        if ($LbtU) {
            return __json(0,'获取进度失败');
        }
        unset($LbttIH2);
        $LbttIH2=Cache::get("download_file_size");
        $A___A___=$LbttIH2;
        $LbtvPH2=ROOT_PATH . "download/download.zip";
        unset($LbttIH3);
        $LbttIH3=filesize($LbtvPH2);
        $A___A__A=$LbttIH3;
        $LbtU=empty($A___A__A);
        if ($LbtU) {
            return __json(1,'操作成功',0);
        }
        $LbtvPH2=$A___A__A/$A___A___;
        $LbtvPH3=$LbtvPH2*100;
        unset($LbttIH4);
        $LbttIH4=intval($LbtvPH3);
        $A___A_A_=$LbttIH4;
        return __json(1,'操作成功',$A___A_A_);
}public static function getVersion()
{
        $version = Db::name('bbfx')->find();
        $platform = Db::name('platform')->where('id', 1)->find();
        return array(
            'is_upgrade' => 0,
            'expirestime' => '2099-12-31 23:59:59',
            'site' => array('createtime' => isset($platform['createtime']) ? $platform['createtime'] : time()),
            'version' => isset($version['version']) ? $version['version'] : 0,
            'version_name' => isset($version['version_name']) ? $version['version_name'] : '',
        );
}
public static function renewlog()
{
        $__xend_args=array()+func_get_args();
        unset($LbttIH2);
        $LbttIH2=Db::name("bbfx")->find();
        $A__A____=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=$_SERVER['HTTP_HOST'];
        $domain=$LbttIH2;
        $LbtzAH2=array();
        $LbtzAH2['domain']=$domain;
        $LbtzAH2['version']=$A__A____['version'];
        unset($LbttIH2);
        $LbttIH2=$LbtzAH2;
        $A__A___A=$LbttIH2;
        $LbtvPH2=self::$http . self::$domain;
        $LbtvPH3=$LbtvPH2 . "/api/upgrade/renewlog";
        unset($LbttIH4);
        $LbttIH4=ihttp_post($LbtvPH3,$A__A___A,10);
        $A__A__A_=$LbttIH4;
        unset($LbttIH2);
        $LbttIH2=json_decode($A__A__A_['content'],true);
        $A__A__A_=$LbttIH2;
        if ($A__A__A_['code']==1) {
            return ($A__A__A_['data'] ?? null);
        }
        return false;
}public static function updateSql()
{
        $__xend_args=array()+func_get_args();
        \app\common\model\UpdateSql::execute();
        return;
}public static function download_file($A__A_AAA,$A__AA___)
{
        $__xend_args=array($A__A_AAA,$A__AA___)+func_get_args();
        $A__A_AAA=$__xend_args[0];
        $A__AA___=$__xend_args[1];
        $LbtH2=!file_exists($A__AA___);
        if ($LbtH2) {
            mkdir($A__AA___,0777,true);
        }
        session_write_close();
        $LbtH2=$A__AA___ . "download.zip";
        unset($LbttIH3);
        $LbttIH3=$LbtH2;
        $A__A__AA=$LbttIH3;
        unset($LbttIH2);
        $LbttIH2=curl_init();
        $A__A_A__=$LbttIH2;
        curl_setopt($A__A_A__,CURLOPT_URL,$A__A_AAA);
        curl_setopt($A__A_A__,CURLOPT_TIMEOUT,3600);
        curl_setopt($A__A_A__,CURLOPT_FILE,fopen($A__A__AA,'w+'));
        curl_setopt($A__A_A__,CURLOPT_FOLLOWLOCATION,true);
        unset($LbttIH2);
        $LbttIH2=curl_exec($A__A_A__);
        $A__A_A_A=$LbttIH2;
        unset($LbttIH2);
        $LbttIH2=curl_getinfo($A__A_A__,CURLINFO_HTTP_CODE);
        $A__A_AA_=$LbttIH2;
        curl_close($A__A_A__);
        $LbtH2=$A__A_A_A===false;
        $LbtH4=(bool)$LbtH2;
        if (!$LbtH4) {
            $LbtH3=$A__A_AA_!==200;
            $LbtH4=(bool)$LbtH3;
        }
        if ($LbtH4) {
            unlink($A__A__AA);
            return false;
        }
        return $A__A__AA;
}
}
