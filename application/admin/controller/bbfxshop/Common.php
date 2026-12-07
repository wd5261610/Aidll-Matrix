<?php

namespace app\admin\controller\bbfxshop;

use app\admin\controller\bbfxshop\Base;
use think\Db;
use think\Cache;
use app\common\model\bbfxshop\Message;


class Common extends Base
{

    public function _initialize(){
        $this->initConfigFlag = false;
        parent::_initialize();
    }

    public function getMessageInfo(){
        $new_order_id = Cache::get("new_order_id_".UNIACID);
        $new_score_order_id = Cache::get("new_score_order_id_".UNIACID);

        $bbfx = Db::name("bbfx")->find();
        $order_id = Db::name("bbfx_order")->where(['uniacid'=>UNIACID,'is_pay'=>1])->order("pay_time desc")->value("id");
        $order_id = intval($order_id);
        $score_order_id = Db::name("bbfx_scoreshop_order")->where(['uniacid'=>UNIACID,'status'=>['>=',1]])->order("pay_time desc")->value("id");
        $score_order_id = intval($score_order_id);

        Cache::set("new_order_id_".UNIACID,$order_id);
        Cache::set("new_score_order_id_".UNIACID,$score_order_id);
        // $is_new_order = 1;
        // if(($new_order_id === $order_id || $order_id <= 0) && ($new_score_order_id === $score_order_id || $score_order_id <= 0)){
        //     $is_new_order = 0;
        // }
        $is_new_order = 0;
        if($new_order_id != $order_id){
            $is_new_order = 1;
        }
        else{
            if($new_score_order_id != $score_order_id){
                $is_new_order = 1;
            }
        }


        $where = array("uniacid"=>UNIACID);
        $list1 = Db::name("bbfx_site_message")->where($where)->field("id")->order('id desc')->select();
        if(empty($list1)) $list1 = [];
        $list2 = [];

        $site_message_time = intval(Cache::get("site_message_time_".UNIACID));
        if(time() - $site_message_time > 180){
            $result = ihttp_get("http://www.baibianfenxiao.com/api/message/getList");
            $result = json_decode($result['content'],true);
            if($result['code'] == 1){
                $list2 = $result['data']['list'];
                Cache::set("site_message_".UNIACID,$list2);
                Cache::set("site_message_time_".UNIACID,time());
            }
        }
        else{
            $list2 = Cache::get("site_message_".UNIACID);
        }
        
        $sids = array_column($list1,'id');
        $read_count1 = Db::name("bbfx_site_message_log")->where(["uniacid"=>UNIACID,'type'=>1,"admin_id"=>$this->auth->id,'pid'=>['in',$sids]])->count();
        $sids = array_column($list2,'id');
        $read_count2 = Db::name("bbfx_site_message_log")->where(["uniacid"=>UNIACID,'type'=>2,"admin_id"=>$this->auth->id,'pid'=>['in',$sids]])->count();
        $new_msg_count = count($list1) + count($list2) - $read_count1 - $read_count2;

        $result = [
            'version'=>$bbfx['version'],
            'version_name'=>$bbfx['version_name'],
            'new_msg_count'=>$new_msg_count,
            'is_new_order'=>$is_new_order,
            'order_id'=>$order_id,
            'score_order_id'=>$score_order_id
        ];
        
        __success("操作成功",$result);
    }

    public function saveSql() {
        
        $framework = $this->param("fk/d");

        //保存路径，默认为站点根目录下的data文件夹里
        $path = ROOT_PATH ."public/";    
        //获取数据库名
        $dbname=config("database.database");    
        //检查目录是否存在  
        if(!is_dir($path)) { 
            //新建目录  
            // mkdir($path, 0777, true);
        }
        //检查目录是否可写  
        if(!is_writable($path)) {
            chmod($path,0777);
        }
        //检查文件是否存在
        $fileName = date("YmdHis").'.sql';
        if($framework == 1) {
            $fileName = 'data.sql';
        }
        //数据库保存相对路径
        $filePath = "public/".$fileName;
        //硬盘保存绝对路径
        $savepath = $path.$fileName;

        $data_table = ['fa_admin','fa_auth_group','fa_auth_group_access','fa_auth_rule','fa_bbfx','fa_bbfx_auth','fa_category','fa_config','fa_platform'];
        
        try{
            //获取mysql版本
            $version = Db::query("select version() as ver");
            $ver = $version[0]['ver'];
            $info = "-- ----------------------------\r\n";
            $info .= "-- 日期：".date("Y-m-d H:i:s",time())."\r\n";
            $info .= "-- MySQL - ".$ver." : Database - ".$dbname."\r\n";
            $info .= "-- ----------------------------\r\n\r\n";
            // $info .= "CREATE DATAbase IF NOT EXISTS `".$dbname."` DEFAULT CHARACTER SET utf8 ;\r\n\r\n";
            // $info .= "USE `".$dbname."`;\r\n\r\n";
            file_put_contents($savepath,$info);
            //查询所有表  
            $sql="show tables";
            //执行原生SQL语句
            $result=Db::query($sql);            
            foreach ($result as $k=>$v) {
                //查询表结构  
                $table = $v['Tables_in_'.$dbname];
                $sql_table = "show create table ".$table;
                $res = Db::query($sql_table);             
                $info_table = "-- ----------------------------\r\n";
                $info_table .= "-- Table structure for `".$table."`\r\n";
                $info_table .= "-- ----------------------------\r\n\r\n";
                $info_table .= "DROP TABLE IF EXISTS `".$table."`;\r\n\r\n";

                $table_content = $res[0]['Create Table'];
                
                $table_content = str_replace("text COMMENT","text NULL COMMENT",$table_content);
                $table_content = str_replace("text,","text NULL,",$table_content);
                
                $info_table .= $table_content.";\r\n\r\n";

                if($framework == 1 && !in_array($table,$data_table)) {
                    file_put_contents($savepath,$info_table,FILE_APPEND);
                }
                else{ 
                    //查询表数据  
                    $info_table .= "-- ----------------------------\r\n";
                    $info_table .= "-- Data for the table `".$table."`\r\n";
                    $info_table .= "-- ----------------------------\r\n\r\n";
                    file_put_contents($savepath,$info_table,FILE_APPEND);
                    $sql_data = "select * from ".$table;
                    $data = Db::query($sql_data);
                    $count= count($data); 
                    if($count<1) continue;
                    foreach ($data as $key => $value) {
                        if($framework == 1) {
                            if($table == "fa_config") {
                                if($value['name'] == 'logo'){
                                    $value["value"] = "/assets/images/logo.png";
                                }
                                if($value['name'] == 'login_bg'){
                                    $value["value"] = "/assets/images/login-bg.jpg"; 
                                }
                            }   
                            if($table == "fa_platform") {
                                $value["AppId"] = "";
                                $value["AppSecret"] = "";
                                $value["mch_id"] = "";
                                $value["paykey"] = "";
                                $value["cert"] = "";
                                $value["certkey"] = "";
                                $value["publickeyId"] = "";
                                $value["wxapp_AppId"] = "";
                                $value["wxapp_AppSecret"] = "";
                                $value["wxapp_mch_id"] = "";
                                $value["wxapp_paykey"] = "";
                                $value["wxapp_cert"] = "";
                                $value["wxapp_certkey"] = "";
                                $value["wxapp_publickeyId"] = "";
                                $value["wxapp_upload_privateKey"] = "";
                                $value["service_provider_status"] = 0;
                                $value["service_provider_appid"] = "";
                                $value["service_provider_mchid"] = "";
                                $value["service_provider_paykey"] = "";
                                $value["service_provider_cert"] = "";
                                $value["service_provider_certkey"] = "";
                                $value["zfb_appid"] = "";
                                $value["zfb_publickey_cert"] = "";
                                $value["zfb_root_cert"] = "";
                                $value["zfb_app_cert"] = "";
                                $value["zfb_privateKey"] = "";
                                $value["wap_AppId"] = "";
                                $value["wap_AppSecret"] = "";
                                $value["wap_mch_id"] = "";
                                $value["wap_paykey"] = "";
                                $value["wap_cert"] = "";
                                $value["wap_certkey"] = "";
                                $value["access_token"] = "";
                                $value["access_token_appid"] = "";
                                $value["wxapp_access_token"] = "";
                                $value["wxapp_access_token_appid"] = "";
                                $value["ticket"] = "";
                                $value["ticket_appid"] = "";
                            }
                        }
                        
                        $sqlStr = "INSERT INTO `{$table}` VALUES (";
                        foreach($value as $kk => $column) {
                            
                            //当值为空时，使用default默认
                            // $sqlStr .=empty($column) ? "default, " : "'".$column."', ";
                            if(is_string($column)) {
                                //对单引号和换行符进行一下转义
                                $column = str_replace( array("'","\r\n"), array("\'","\\r\\n"),$column);
                                $sqlStr .= "'".$column."', ";
                            }
                            else if(is_null($column)) {
                                $sqlStr .= "NULL, ";
                            }
                            else{
                                $sqlStr .= $column.", ";
                            }
                        }
                        //去掉最后一个逗号和空格  
                        $sqlStr = substr($sqlStr,0,strlen($sqlStr)-2);
                        $sqlStr .= ");\r\n";
                        //$sqlStr = "INSERT INTO `{$table}` VALUES ('" . str_replace(array("\r", "\n"), array('\\r', '\\n'), implode("', '", $value)) . "');\n";
                        file_put_contents($savepath,$sqlStr,FILE_APPEND);
                    }
                    $info = "\r\n";
                    file_put_contents($savepath,$info,FILE_APPEND);
                }
                
            }
            $result = __json(1,"操作成功");
        } catch (\Exception $e) {
            $result = __json(0,$e->getMessage());
        }
        if($framework == 1) {
            __result($result);
        }
        return $result;
    }
    
    public function clearData(){
        set_time_limit(0);
        $uniacid = UNIACID;
        $type = $this->param("type/d");
        $title = "清除数据";
        
        $where = ['uniacid'=>$uniacid,'id'=>['>',0]];

        if($type == 1){
            $content = "清除用户数据";
        } else {
            $content = "清除所有数据";
            // 保留的系统/配置类 bbfx 表（不清空）
            $keepTables = [
                'fa_bbfx','fa_bbfx_auth','fa_bbfx_base','fa_bbfx_role','fa_bbfx_plugin',
                'fa_bbfx_express','fa_bbfx_attachment_category'
            ];
            // 需要清空的非 bbfx 业务表（会员与日志）
            $clearOthers = ['fa_user','fa_user_money_log','fa_user_score_log','fa_user_token','fa_admin_log'];
            $tables = Db::query("SHOW TABLES");
            $dbName = config("database.database");
            $key = 'Tables_in_' . $dbName;
            Db::execute("SET FOREIGN_KEY_CHECKS=0");
            foreach ($tables as $t) {
                $table = $t[$key];
                $isBbfx = (strpos($table, 'fa_bbfx') === 0);
                if ($isBbfx && in_array($table, $keepTables)) {
                    continue;
                }
                if (!$isBbfx && !in_array($table, $clearOthers)) {
                    continue;
                }
                Db::execute("TRUNCATE TABLE `{$table}`");
            }
            Db::execute("SET FOREIGN_KEY_CHECKS=1");
        }
        
        \app\admin\model\AdminLog::record($title,$content);
        
        __success("操作成功");
    }
    
    public function sendUpdateNotice(){
        global $_W;
        $params = $this->param();
        $set = $_W['base'];
        
        if($set['updatenotice_status'] != 1){
            __error("请先开启主动通知");
        }
        
        $subscribemsg = $set['subscribemsg'];
        if(empty($subscribemsg)){
            __error("请先设置通知消息");
        }
        
        if(empty($subscribemsg['updatenotice_tid']['tid']) || empty($subscribemsg['updatenotice_tid']['content'])){
            __error("请先设置通知消息");
        }
        
        echo json_encode(__json(1,"发送成功！"));
        
        if(function_exists("fastcgi_finish_request")){
            ob_flush();
            flush();
            fastcgi_finish_request();
        }
        
        $list = Db::name("bbfx_user_wxapp_subscribe")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where(['a.uniacid'=>UNIACID,'a.tid'=>$subscribemsg['updatenotice_tid']['tid'],'a.tid_name'=>'updatenotice_tid','a.num'=>['>',0]])->field("b.id,b.openid")->select();
        
        // $list = Db::name("bbfx_user")->where(['uniacid'=>UNIACID,'platform'=>['in',['WXAPP','GZH']],'update_notice'=>['>',0]])->field(['id','openid'])->select();
        // file_put_contents("message111.txt",json_encode($list));
        if(!empty($list)){
            foreach ($list as $key => $val){
                try {
                    // Db::name("bbfx_user")->where(['id'=>$val['id']])->setDec("update_notice",1);
                } 
                catch (\Exception $e) {
                    
                }
                $result = Message::sendUpdatenoticeMsg($val,$set);
                // file_put_contents("message222.txt",json_encode($result));
            }   
        }
    }
    
    public function selWxappTemplate(){
        $params = $this->param();
        
        $template_id = trim($params['template_id']);
	        
        $templateList = Message::getWxappTemplateList();
        //iUf2rl98Geg1DJQan9soxC_H8cyGibKL5QTTOgyc2fk
        if(empty($templateList)){
            __error("未查询到模板，请登录微信开发平台添加模板");
        }
        else{
            $template_content = [];
            $template_title = "";
            foreach ($templateList as $key => $val){
                if($val['priTmplId'] == $template_id){
                    $template_title = $val['title'];
                    $template_content = $val['content'];
                    break;
                }
            }
            
            if(empty($template_content)){
                __error("未查询到模板，请登录微信开发平台添加模板");
            }
            
            
            $template_content = explode("\n",$template_content);
            
            $template_data = [];
            foreach ($template_content as $key => $val){
                $data = explode(":",$val);
                if(!empty($data[1])){
                    $keys = str_replace("{{","",$data[1]);
                    $keys = str_replace(".DATA}}","",$keys);
                    
                    $title = $data[0];
                    if(empty($title)){
                        $title = "";
                    }
                    
                    $template_data[] = array("key"=>$keys,"val"=>"","title"=>$title);
                }
                
            }
            
            // echo "<pre>";
            // print_r($template_data);die;
            __success("操作成功",$template_data);
        }
    }
    
    public function selTemplate(){
        $params = $this->param();
        
        $template_id = trim($params['template_id']);
           
        $templateList = Message::getTemplateList();
        if(empty($templateList)){
            __error("未查询到模板，请登录微信公众平台添加模板");
        }
        else{
            $template_content = [];
            $template_title = "";
            foreach ($templateList as $key => $val){
                if($val['template_id'] == $template_id){
                    $template_title = $val['title'];
                    $template_content = $val['content'];
                    break;
                }
            }
            // echo "<pre>";
            // print_r($templateList);die;
            if(empty($template_content)){
                __error("未查询到模板，请登录微信开发平台添加模板");
            }
            
            
            $template_content = explode("\n",$template_content);
            
            $template_data = [];
            foreach ($template_content as $key => $val){
            
                if(strstr($val, '：')){
                    $data = explode("：",$val);
                }
                else{
                    $data = explode(":",$val);
                }
                
                if(count($data) == 1){
                    $data = str_replace("{{","",$data[0]);
                    $data = str_replace(".DATA}}","",$data);
                    if(empty($data)) continue;
                    if($key == 0){
                        $template_data[] = array("key"=>$data,"val"=>$template_title,"title"=>"");
                    }
                    else{
                        $template_data[] = array("key"=>$data,"val"=>"","title"=>"");
                    }
                }
                else{
                    $keys = str_replace("{{","",$data[1]);
                    $keys = str_replace(".DATA}}","",$keys);
                    if(empty($keys)) continue;
                    $template_data[] = array("key"=>$keys,"val"=>"","title"=>$data[0]);
                }
            }
            
           // echo "<pre>";
           // print_r($template_data);die;
            __success("操作成功",$template_data);
        }
    }
    
    public function search_goods(){
        $params = $this->param();
        
        $keywords = trim($params['keywords']);
    
        $where = array("uniacid"=>UNIACID,'mid'=>0);
        if($keywords){
            $where['title'] = ['like',"%".$keywords."%"];
        }
        
        $goods = Db::name("bbfx_goods")->where($where)->order('sort desc')->select();
        
        if($goods){
            
            foreach ($goods as &$val){
                $val['thumb'] = cdnurl($val['thumb']);
            } 
            __success("success",$goods);
        }
        else{
            __error("未查询到数据");
        }
    }
    
    public function getExpressList(){
        $list = Db::name("bbfx_express")->where(['status'=>1])->select();
        
        __success("操作成功",['list'=>$list]);
    }
    
    public function delete(){
        $params = $this->param();
        
        $tab = trim($params['tab']);
        if(empty($tab)){
            __error("操作失败");
        }
        
        $tabs = ['goods','diypage','category','serial_number','article','fenxiao_level','scoreshop_category','scoreshop_goods','scoreshop_serial_number','printer'];
        if(!in_array($tab,$tabs)){
            __error("操作失败");
        }
        
        $ids = $params['id'];
        if(empty($ids)){
            __error("请选择需要删除的数据");
        }
        
        $ids = explode(",",$ids);
        
        foreach ($ids as $key => &$val){
            $val = intval($val);
        }
        unset($val);
        
        
      	$res = Db::name("bbfx_".$tab)->where('id','in',$ids)->delete();
      	if($res){
        	__success("删除成功");
        }
    	else{
        	__error("删除失败");
        }
    }
}