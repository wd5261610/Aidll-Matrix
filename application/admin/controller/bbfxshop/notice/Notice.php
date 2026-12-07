<?php

namespace app\admin\controller\bbfxshop\notice;

use app\admin\controller\bbfxshop\Base;
use think\Db;
use app\common\model\bbfxshop\Message;

class Notice extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Notice;
    }
    
    public function send(){
        global $_W;
        $params = $this->param();
        $set = $_W['base'];
        $content = $this->param("content/s");
        $itype = $this->param("itype/d");
        $content_type = $this->param("content_type/d");
        
        
        $params = ['title'=>'系统通知','type'=>0,'itype'=>$itype,'content_type'=>$content_type,'content'=>$content];
        if($itype == 1){
            $user_id = $this->param("user_id/a");
            $params['user_id'] = $user_id;
        }
        
        $result = $this->model->send($params);
        if($result['code'] == 1){
            $subscribemsg = $set['subscribemsg'];
            
            if($itype != 1 && !empty($subscribemsg['updatenotice_tid']['tid']) && !empty($subscribemsg['updatenotice_tid']['content'])){
                
                echo toJsonen($result);
                
                if(function_exists("fastcgi_finish_request")){
                    ob_flush();
                    flush();
                    fastcgi_finish_request();
                }
                
                $notice = $result['data'][0];
                $list = Db::name("bbfx_user_wxapp_subscribe")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where(['a.uniacid'=>UNIACID,'a.tid'=>$subscribemsg['message_center_tid']['tid'],'a.tid_name'=>'message_center_tid','a.num'=>['>',0]])->field("b.id,b.openid")->select();
                
                foreach ($list as $key => $val){
                    if(!empty($val['openid'])){
                        $notice['user_id'] = $val['id'];
                        $result = Message::sendMessageCenterNotice($notice);
                        // print_r($result);die;
                    }
                }
            }
            else{
                __result($result);
            }
        }
        else{
            __result($result);
        }
    }
    
    public function getList(){
        $page = max(1,$this->param("page/d"));
        $limit = 20;
        $where = ['uniacid'=>UNIACID,'type'=>['in','0,1']];
        $list = Db::name("bbfx_notice")->where($where)->order("id desc")->limit(($page-1)*$limit,$limit)->select();
        foreach($list as $key => $val){
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        $total = Db::name("bbfx_notice")->where($where)->count();
        
        __success("操作成功",['list'=>$list,'total'=>$total]);
    }

    public function delete(){
        $this->commonDelete("bbfx_notice");
    }
}