<?php

namespace app\common\model\bbfxshop;

use think\Db;
// 接口文档：https://open.payeasenet.com/indexMore.html
// 接口文档：https://open.payeasenet.com/html/Product/ComputerPCProduct/CashierH5.html

class Payeasenet
{
    protected $privatekey = '';
    protected $publickey = '';
    protected $privatekeyPass = '';
    protected $merchantId = '';
    protected $partnerId = '';
    protected $AppId = '';//公众号AppId
    protected $wxapp_AppId = '';//小程序AppId

    public function __construct(){

        $platform = Db::name('platform')->where('id',UNIACID)->field("AppId,wxapp_AppId,thirdparty_pay")->find();
        $config = iunserializer($platform['thirdparty_pay'])['shouxin'];
        $config['publickey'] = '/data/cert/sx_publickey.cer';
        // $config['privatekey'] = '/data/cert/client.pfx';
        // $config['privatekeyPass'] = '123456';
        // $config['merchantId'] = '890000593';
        // $config['AppId'] = 'wx2ff6badbb044cfd9';

        // $config['merchantId'] = '';

        $this->merchantId = $config['merchantId'];
        $this->partnerId = $config['partnerId'];
        $this->AppId = $platform['AppId'];
        $this->wxapp_AppId = $platform['wxapp_AppId'];

        if(!empty($config['publickey'])){
            //读取AES文件到字符串中
            $verifyKey4Server = file_get_contents(rtrim(ROOT_PATH.'public'.$config['publickey']));
            //转换为pem格式的公钥
            $pem = chunk_split(base64_encode($verifyKey4Server),64,"\n");
            $publickey = "-----BEGIN CERTIFICATE-----\n".$pem."-----END CERTIFICATE-----\n";
            $this->publickey = $publickey;
        }

        if(!empty($config['privatekey'])){
            $pubKey = file_get_contents(rtrim(ROOT_PATH.'public'.$config['privatekey']));
            $results=array();
            $worked = openssl_pkcs12_read($pubKey,$results,rtrim($config['privatekeyPass']));
            $this->privatekey = $results['pkey'];
            // print_r($this->privatekey);die;
        }
        // print_r($this->privatekey);die;
        $this->privatekeyPass = $config['privatekeyPass'];

    }

    public function checkParams(){
        if(empty($this->publickey)){
            return __json(0,"公钥数据缺失");
        }
        if(empty($this->privatekey)){
            return __json(0,"私钥数据缺失");
        }
        if(empty($this->privatekeyPass)){
            // return __json(0,"私钥密码数据缺失");
        }
        return __json(1,"参数校验通过");
    }

    public function pay($params){
        $check = $this->checkParams();
        if($check['code'] == 0){
            return $check;
        }
        $platform = $params['platform'];
        $paytype = $params['paytype'];
        if(!in_array($paytype,[1,5,9])){
            return __json(0,"该支付方式不支持该平台");
        }

        // $paytype_name = \app\common\model\bbfxshop\Order::getPaytype($paytype);
        foreach($params['productDetails'] as $key => &$value){
            $value['amount'] = (string)$value['amount'];
            $value['quantity'] = (string)$value['quantity'];
        }
        unset($value);
        
        $data = [
            'merchantId'=>$this->merchantId,
            'orderAmount'=>(string)intval($params['fee'] * 100),
            'orderCurrency'=>'CNY',
            'requestId'=>$params['order_trade_no'],
            'notifyUrl'=> request()->domain()."/api/pay/sxNotify/i/".UNIACID,
            'callbackUrl'=> request()->domain()."/mobile/#/pages/user/index",
            'productDetails'=>$params['productDetails'],
            'payer'=>['idType'=>'IDCARD'],
            'clientIp'=>request()->ip(),

        ];

        if(!empty($this->partnerId)){
            $data['partnerId'] = $this->partnerId;
        }

        if($paytype == 5){
            $data['paymentModeCode'] = 'ALIPAY-WAP-P2P';
        }
        else if($paytype == 9){
            if(empty($params['realname'])){
                return __json(0,"姓名不能为空");
            }
            if(empty($params['idcard'])){
                return __json(0,"身份证号不能为空");
            }
            $data['paymentModeCode'] = 'BANK_CARD-EXPRESS_DEBIT';
            $data['payer'] = [
                'name'=>$params['realname'],
                'idType'=>'IDCARD',
                'idNum'=>$params['idcard'],
            ];
        }
        
        if($platform == 'wxapp' || $platform == 'WXAPP'){
            if($paytype == 1){
                $data['paymentModeCode'] = 'MINIAPPS-WEIXIN_PAY-P2P';
                $data['appId'] = $this->wxapp_AppId;
                $data['openId'] = $params['openid'];
            }
        }
        else if($platform == 'GZH'){
            if($paytype == 1){
                $data['paymentModeCode'] = 'WECHAT-OFFICIAL_PAY-P2P';
                $data['appId'] = $this->AppId;
                $data['openId'] = $params['openid'];
            }
        }
        else if($platform == 'H5'){
            if($paytype == 1){
                return __json(0,"不支持该支付方式");
            }
        }
        else{
            return __json(0,"该平台不支持该支付方式");
        }

        // file_put_contents("shouxin111.txt",json_encode($data));

        // echo "<pre>";
        // print_r($data);die;
        
        $url = "https://apis.5upay.com/onlinePay/order";
        $result = $this->post($url,$data);

        // echo "<pre>";
        // print_r($result);die;

        addFileLog("shouxin333",json_encode($result));

        if($result['status'] == 'SUCCESS' || $result['status'] == 'REDIRECT'){


            if($result['status'] == 'REDIRECT'){
                $pay_data = ['url'=>$result['redirectUrl']];
            }
            else{

                if(!empty($result['jsString'])){
                    $pay_data = $result['jsString'];
                }
                else{
                    $pay_data = [];
                }
            }
            return __json(1,"操作成功",$pay_data);
        }
        else{
            $message = $result['error'];
            if($result['errorMessage']){
                $message = $result['errorMessage'];
            }
            return __json(0,$message,$result);
        }
    }

    public function refund($params){

        $third_party_no = Db::name("bbfx_pay_order")->where(['order_trade_no'=>$params['order_trade_no'],'is_pay'=>1])->value("third_party_no");
        if(empty($third_party_no)){
            return __json(0,"未查询到支付记录");
        }
        if(empty($params['out_refund_no'])){
            return __json(0,"退款订单号不能为空");
        }
        if(empty($params['refund_fee'])){
            return __json(0,"退款金额不能为空");
        }

        $data = [
            'merchantId'=>$this->merchantId,
            'requestId'=>$params['out_refund_no'],
            'amount'=>(string)intval($params['refund_fee'] * 100),
            'orderId'=>$third_party_no,
            'notifyUrl'=> request()->domain()."/api/pay/sxRefundNotify/i/".UNIACID,
        ];

        if(!empty($this->partnerId)){
            $data['partnerId'] = $this->partnerId;
        }

        // echo "<pre>";
        // print_r($data);die;

        $url = "https://apis.5upay.com/onlinePay/refund";

        $result = $this->post($url,$data);
        if($result['status'] == 'SUCCESS'){
            return __json(1,"操作成功",$result);
        }
        else{
            return __json(0,$result['error'],$result);
        }
    }

    // 退款查询
    public function orderRefundQuery($out_refund_no){
        $data = [
            'merchantId'=>$this->merchantId,
            'requestId'=>$out_refund_no,
        ];
        if(!empty($this->partnerId)){
            $data['partnerId'] = $this->partnerId;
        }

        $url = "https://apis.5upay.com/onlinePay/refundQuery";

        $result = $this->post($url,$data);
        if(in_array($result['status'],['SUCCESS','INIT'])){
            return __json(1,"查询成功",$result);
        }
        else{
            return __json(0,$result['error'],$result);
        }
    }

    public function orderQuery($order_trade_no){
        $data = [
            'merchantId'=>$this->merchantId,
            'requestId'=>$order_trade_no,
        ];
        if(!empty($this->partnerId)){
            $data['partnerId'] = $this->partnerId;
        }

        $url = "https://apis.5upay.com/onlinePay/query";

        $result = $this->post($url,$data);
        if(in_array($result['status'],['SUCCESS','CANCEL','INIT'])){
            return __json(1,"查询成功",$result);
        }
        else{
            return __json(0,$result['error'],$result);
        }
    }

    public function balanceQuery(){
        $requestId = date('YmdHis').random(8,true);
        $request_json = '{
                "merchantId": "'.$this->merchantId.'",
                "requestId": "'.$requestId.'",
                "currency": "CNY",
                "dateTime": "'.date('Y-m-d H:i:s').'",
                "hmac": null
            }';
        // $request_json = '{
        //         "merchantId": "897300798",
        //         "requestId": "1527231168976123",
        //         "currency": "CNY",
        //         "dateTime": "2026-05-12 14:40:40",
        //         "hmac": null
        //     }';
        $json_arr = json_decode($request_json,true);
	

        $url="https://apis.5upay.com/member/balanceQuery";

        $result = $this->post($url,$json_arr);

        if($result['status'] == 'SUCCESS'){
            return __json(1,"查询成功",$result);
        }
        else{
            return __json(0,$result['error'],$result);
        }
    }

    public function payVerify($responseText){

        // print_r($responseText);die;
        $datas = $this->responsegetdata($responseText);
		$encrypt_str = $datas["encrypt_str"];
		$encrypt_str = json_encode($encrypt_str,JSON_UNESCAPED_UNICODE);
		$verify = $this->signatureVerification($datas);
        $params = $datas["encrypt_str"];
		if($verify === 1){
            
            // echo "<pre>";
            // print_r($params['requestId']);die;
            $result = $this->orderQuery($params['requestId']);
            if($result['code'] != 1){
                return __json(0,"查询订单失败",$params);
            }
            if($result['data']['status'] != 'SUCCESS'){
                return __json(0,"订单未支付",$params);
            }
            return __json(1,"CFCA验证成功",$params);
		}
        else{
			return __json(0,"CFCA验证失败",$params);
		}
    }

    public function payRefundVerify($responseText){
        $datas = $this->responsegetdata($responseText);
		$encrypt_str = $datas["encrypt_str"];
		$encrypt_str = json_encode($encrypt_str,JSON_UNESCAPED_UNICODE);
		$verify = $this->signatureVerification($datas);
        $params = $datas["encrypt_str"];
		if($verify === 1){
            $result = $this->orderRefundQuery($params['requestId']);
            if($result['code'] != 1){
                return __json(0,"查询退款订单失败",$params);
            }
            if($result['data']['status'] != 'SUCCESS'){
                return __json(0,"订单退款未成功",$params);
            }
            return __json(1,"CFCA验证成功",$result['data']);
		}
        else{
			return __json(0,"CFCA验证失败",$params);
		}
    }

    //数据验签
    private function signatureVerification($datas){
        $hmac = $datas["hmac"];
        $encrypt_str = $datas["encrypt_str"];
        $hmacSource2 = $this->getSorting2($encrypt_str);
        $verify = $this->dataVerify($hmacSource2,$hmac);
        return $verify;
    }

    //返回数据解密后去掉hmac
    private function responsegetdata($responseText){
        $responsedata = $this->getresponsedata($responseText);
        $encryptkey = $responsedata['encryptkey'];
        $responsedatadata = $responsedata['data'];
        $screct_key = $this->getDecryptAESKey($encryptkey);
        $encrypt_str = $this->AESDecryptData($responsedatadata,$screct_key);
        $hmac = $encrypt_str['hmac'];
        unset($encrypt_str['hmac']); //去除数组的一个hmac元素
        ksort($encrypt_str);
        $datas = array();
        $datas["hmac"] = $hmac;
        $datas["encrypt_str"] = $encrypt_str;
        return $datas;
    }
    
    //通过正则获取返回参数data,encryptkey,merchantid
    private function getresponsedata($responseText){
        preg_match_all('/(encryptKey|merchantId|data"):(\s+|")([^"\s]+)/si',$responseText,$m);
        list($encryptkey, $merchantid, $data) = $m[3];
        $responsedata = array("data" =>$data,"encryptkey"=>$encryptkey,"merchantid"=>$merchantid);
        return $responsedata;
    }

    // 获签名数据
    private function getSignData($json_arr){
        $hmacSource = $this->getSorting2($json_arr);
        $hmac = $this->getDataMac($hmacSource);
        $json_str = $this->mergeData($hmac,$json_arr);
        return $json_str;
    }

    //通过公钥加密AES密钥生成encryptkey
    private function getEncryptKey($rands){
        //这个函数可用来判断公钥是否是可用的
        $pu_key = openssl_pkey_get_public($this->publickey);
        //公钥加密
        $ret = openssl_public_encrypt($rands,$encryptKey,$pu_key);
        $encryptKey = base64_encode($encryptKey);
        return $encryptKey;
    }

    //私钥解密encryptkey，获取到接口返回的AESKEY
    private function getDecryptAESKey($encryptkey){
        $pi_key =  openssl_pkey_get_private($this->privatekey);//这个函数可用来判断私钥是否是可用的，可用返回资源id Resource id
        openssl_private_decrypt(base64_decode($encryptkey),$decrypted,$pi_key);//私钥解密
        $screct_key = $decrypted;
        return $screct_key;
    }

    private function AESDecryptData($responsedatadata,$screct_key){
        $encrypt_str=  openssl_decrypt($responsedatadata,"AES-128-ECB",$screct_key);
        $encrypt_str = preg_replace('/[\x00-\x1F]/','', $encrypt_str);
        $encrypt_str = json_decode($encrypt_str,true);
        // echo "<pre>";
        // print_r($encrypt_str);die;
        if(!empty($encrypt_str['code']) || !empty($encrypt_str['status'])){
            return $encrypt_str;
        }
        function clearBlank($arr){
            function  filter_function($arr){
                if($arr === '' || $arr === null){
                    return false;
                }
                return true;
            }
            return array_filter($arr,'filter_function');
        }

        function array_remove_empty(& $arr, $trim = true){
            foreach ($arr as $key => $value) {
                if (is_array($value)) {
                    array_remove_empty($arr[$key]);
                } else {
                    $value = trim($value);
                    if ($value == '') {
                        unset($arr[$key]);
                    } elseif ($trim) {
                        $arr[$key] = $value;
                    }
                }
            }
        }
        $encrypt_str = clearBlank($encrypt_str);
        return $encrypt_str;
    }
    //通过公钥进行验签
    private function dataVerify($hmacSource2,$hmac){
        $sha1mac2=sha1($hmacSource2,true);

        $keyid = openssl_pkey_get_public($this->publickey);
        $verify = openssl_verify($sha1mac2,base64_decode($hmac),$keyid,OPENSSL_ALGO_MD5);
        return $verify;
    }

    //请求接口并接收返回值
    private function post($url,$data){
        $requestId = date('YmdHis').random(8,true);
        if(!empty($data['requestId'])){
            // $requestId = $data['requestId'];
        }
        // print_r($requestId.',,,'.$data['requestId']);die;
        $data = $this->getSignData($data);
        // print_r($data);die;
        $rands = $this->getAESkey();
        // print_r($data);die;
        $data = $this->getCurlData($rands,$data);
        // print_r($data);die;
        $encryptKey = $this->getEncryptKey($rands);
        // print_r($data);die;
        $headers = [
            'Content-Type:application/vnd.5upay-v3.0+json',
            'encryptKey:'.$encryptKey,
            'merchantId:'.$this->merchantId,
            'partnerId:'.$this->partnerId,
            'requestId:'.$requestId
        ];
        // echo "<pre>";
        // print_r($headers);die;

        addFileLog("shouxin222",$requestId);

        $curl = curl_init($url);
        curl_setopt($curl,CURLOPT_HEADER, 1 ); // 过滤HTTP头
        curl_setopt($curl,CURLOPT_HTTPHEADER,$headers);
        curl_setopt($curl,CURLOPT_RETURNTRANSFER, 1);// 显示输出结果
        curl_setopt($curl,CURLOPT_POST,true); // post传输数据
        curl_setopt($curl,CURLOPT_POSTFIELDS,$data);// post传输数据
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);//SSL证书认证
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);//严格认证

        //获取返回数据
        $responseText = curl_exec($curl);
        // 获取响应头所占字节长度
        $headerLen = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        curl_close($curl);

        // 切割
        $headerStr = substr($responseText, 0, $headerLen);
        $body = substr($responseText, $headerLen);
        if(empty($body)){
            return false;
        }
        // 将原始header字符串解析成数组，方便取值
        $responseHeaders = $this->parseHttpHeader($headerStr);
        if(empty($responseHeaders['encryptKey'])){
            return false;
        }

        $body = json_decode($body,true);

        if(empty($body['data'])){
            return false;
        }

        $encryptKey = $responseHeaders['encryptKey'];
        $screct_key = $this->getDecryptAESKey($encryptKey);
        $result = $this->AESDecryptData($body['data'],$screct_key);

        return $result;
        print_r($result);die;

        // 返回结构化数据，同时包含头和正文
        return [
            'headers' => $responseHeaders,
            'body'    => $body,
            'raw_header' => $headerStr
        ];
    }

    //通过AES密钥将请求参数加密
    private function getCurlData($rands,$json_str){
        $screct_key = $rands;
        $str = trim($json_str);
        $str = $this->addPKCS7Padding($str);
        $encrypt_str= openssl_encrypt($str, 'AES-128-ECB', $screct_key, OPENSSL_RAW_DATA|OPENSSL_ZERO_PADDING);
        $data = base64_encode($encrypt_str);
        return $data;
    }

    //生成AES密钥
    private function getAESkey(){
        $str1='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';
        $randStr = str_shuffle($str1);//打乱字符串
        $rands= substr($randStr,0,16);
        return $rands;
    }

    //填充算法
    private function addPKCS7Padding($string, $blocksize = 16) {
        $len = strlen($string);
        $pad = $blocksize - ($len % $blocksize);
        $string .= str_repeat(chr($pad), $pad);
        return $string;
    }

    /**
     * 解析原始http header字符串为关联数组
     */
    private function parseHttpHeader(string $headerStr): array
    {
        $headers = [];
        $lines = explode("\r\n", $headerStr);
        foreach ($lines as $line) {
            if (empty($line) || strpos($line, ':') === false) {
                continue;
            }
            [$key, $val] = explode(':', $line, 2);
            $key = trim($key);
            $val = trim($val);
            $headers[$key] = $val;
        }
        return $headers;
    }

    //将hmac参数添加进请求参数后，将请求参数转为JSON
    private function mergeData($hmac,$json_arr){
        $hmacarr=array();
        $hmacarr["hmac"]=$hmac;
        $arr_t=(array_merge($json_arr,$hmacarr));
        //将数组转成JSON
        $json_str=json_encode($arr_t,JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $json_str;
    }

    //数据签名返回hmac
    private function getDataMac($hmacSource){
        //sha1签名
        $sha1mac=sha1($hmacSource,true);
        //私钥签名
        $rs=openssl_sign($sha1mac,$hmac,$this->privatekey,OPENSSL_ALGO_MD5);
        $hmac=base64_encode($hmac);
        return $hmac;
    }

    private function getSorting2($data) {
        $hmacSource = '';
        // 递归处理数据的核心方法
        $handleData = function ($value) use (&$hmacSource, &$handleData) {
            // 1. 处理对象类型：转为数组并过滤空值、按键排序
            if (is_object($value)) {
                // 对象转数组（去除对象属性前缀）
                $valueArray = (array)$value;
                // 自定义array_filter回调：强制过滤空字符串、null
                $valueArray = array_filter($valueArray, function($v) {
                    // 规则：保留非null、非空字符串的所有值（可按需扩展，如保留数字0）
                    return $v !== null && trim((string)$v) !== '';
                });
                // 按键名升序排序
                ksort($valueArray);
                // 递归处理转换后的数组
                foreach ($valueArray as $item) {
                    $handleData($item);
                }
                return;
            }

            // 2. 处理数组类型：按键排序后递归处理每个元素
            if (is_array($value)) {
                // 自定义array_filter回调：强制过滤空字符串、null（数组场景同样适用）
                $valueArray = array_filter($value, function($v) {
                    return $v !== null && trim((string)$v) !== '';
                });
                // 按键名升序排序
                ksort($valueArray);
                foreach ($valueArray as $item) {
                    $handleData($item);
                }
                return;
            }

            // 3. 处理非数组/非对象类型：拼接字符串（添加#后缀并去除首尾空格）
            $valueStr = trim((string)$value);
            // 额外防护：避免空字符串拼接（双重保障）
            if ($valueStr !== '') {
                $hmacSource .= $valueStr . '#';
            }
        };

        // 初始化处理（区分数组和非数组入口）
        if (is_array($data)) {
            // 顶层数组先按键排序
            ksort($data);
            foreach ($data as $item) {
                $handleData($item);
            }
        } else {
            $handleData($data);
        }

        return $hmacSource;
    }
}