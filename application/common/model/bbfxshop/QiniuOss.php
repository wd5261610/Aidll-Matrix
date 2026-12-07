<?php


namespace app\common\model\bbfxshop;

use think\Db;
use Qiniu\Auth;
use Qiniu\Storage\UploadManager;

class QiniuOss
{
    protected static $config = [];
    
    public static function getSet(){
        global $_W;
        if(empty(self::$config)){
            $config = $_W['base']['data']['aliyun_oss'];


            $config['qiniu_Endpoint'] = str_replace("https://","",$config['qiniu_Endpoint']);
            $config['qiniu_Endpoint'] = str_replace("http://","",$config['qiniu_Endpoint']);

            self::$config = $config;
        }
        return self::$config;
    }

    public static function checkParams(){
        $config = self::getSet();
        $accessKey = $config['qiniu_AccessKey'];
        $secretKey = $config['qiniu_SecretKey'];
        $bucket = $config['qiniu_BucketName'];
        $Endpoint = $config['qiniu_Endpoint'];
        if($config['status'] != 1 || $config['type'] != 1){
            return __json(0,"未开启七牛云上传");
        }
        if(empty($accessKey)){
            return __json(0,"缺失accessKey参数");
        }
        if(empty($secretKey)){
            return __json(0,"缺失secretKey参数");
        }
        if(empty($bucket)){
            return __json(0,"缺失BucketName参数");
        }
        if(empty($bucket)){
            return __json(0,"缺失BucketName参数");
        }
        if(empty($Endpoint)){
            return __json(0,"缺失域名参数");
        }

        return __json(1,"操作成功");
    }

    public static function upload($file){
        if(empty($file)){
            return __json(0,"文件路径错误");
        }

        $res = self::checkParams();
        if($res['code'] != 1){
            return $res;
        }

        $config = self::getSet();
        $accessKey = $config['qiniu_AccessKey'];
        $secretKey = $config['qiniu_SecretKey'];
        $bucket = $config['qiniu_BucketName'];

        $auth = new Auth($accessKey, $secretKey);
        // 生成上传Token
        $token = $auth->uploadToken($bucket); 
        // 构建 UploadManager 对象
        $uploadMgr = new UploadManager();
 
        $filePath = ROOT_PATH."public".$file;
        if(!is_file($filePath)){
            return __json(0,"文件不存在");
        }

        $arr = explode("/",$file);
        if(empty($arr[0])){
            unset($arr[0]);
            $filekey = implode("/",$arr);
        }
        else{
            $filekey = $file;
        }

        list($ret, $err) = $uploadMgr->putFile($token, $filekey, $filePath, null, 'application/octet-stream', true, null, 'v2');

        if ($err !== null) {
            return __json(0,"上传失败",$err);
        } 
        else {

            if($config['qiniu_domain_xy'] == 'http://'){
                $oss_domain = "http://".$config['qiniu_Endpoint'];
            }
            else{
                $oss_domain = "https://".$config['qiniu_Endpoint'];
            }
            $fileurl = $oss_domain."/".$ret['key'];

            Db::name("attachment")->where(['url'=>$file])->update(['oss_domain'=>$config['qiniu_Endpoint'],'url'=>$fileurl]);
            if(file_exists($filePath)) {
                unlink($filePath);
            }

            return __json(1,"上传成功",['url'=>$fileurl]);
        }
    }

    public static function query($key){

        if(empty($key)){
            return __json(0,"key不能为空");
        }

        $res = self::checkParams();
        if($res['code'] != 1){
            return $res;
        }

        $config = self::getSet();
        $accessKey = $config['qiniu_AccessKey'];
        $secretKey = $config['qiniu_SecretKey'];
        $bucket = $config['qiniu_BucketName'];
       
        $auth = new Auth($accessKey, $secretKey);
        $config = new \Qiniu\Config();
        $bucketManager = new \Qiniu\Storage\BucketManager($auth, $config);
        list($fileInfo, $err) = $bucketManager->stat($bucket, $key);
        
        if ($err) {
            return __json(0,"查询失败",$err);
        } else {
            return __json(1,"上传成功",$fileInfo);
        }
    }

    public static function downloadUrl($key){
        if(empty($key)){
            return __json(0,"key不能为空");
        }

        $res = self::checkParams();
        if($res['code'] != 1){
            return $res;
        }

        $config = self::getSet();
        $accessKey = $config['qiniu_AccessKey'];
        $secretKey = $config['qiniu_SecretKey'];

        // 构建Auth对象
        $auth = new Auth($accessKey, $secretKey);
        // 私有空间中的外链 http://<domain>/<file_key>
        $baseUrl = "https://".$config['qiniu_Endpoint'].'/'.$key;
        // 对链接进行签名
        $signedUrl = $auth->privateDownloadUrl($baseUrl);
        
        return __json(1,"操作成功",['url'=>$signedUrl]);
    }
}