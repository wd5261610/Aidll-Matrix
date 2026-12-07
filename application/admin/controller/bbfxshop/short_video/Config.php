<?php

namespace app\admin\controller\bbfxshop\short_video;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\ShortVideo;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_short_video")->where(["uniacid"=>UNIACID])->find();
        
        $transfer_num = 2;
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status'],
            "page_bgcolor"=>$params['page_bgcolor'],
            "page_bg"=>replaceSiteroot($params['page_bg']),
            "publisher"=>$params['publisher'],
            "publisher_avatar"=>replaceSiteroot($params['publisher_avatar']),
            "goods_show"=>$params['goods_show'],
            "comment_verify"=>$params['comment_verify'],
            "show_publisher"=>$params['show_publisher'],
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_short_video")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_short_video")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_short_video");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}