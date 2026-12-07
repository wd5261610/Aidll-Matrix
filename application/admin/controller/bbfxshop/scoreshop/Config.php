<?php

namespace app\admin\controller\bbfxshop\scoreshop;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Scoreshop;
    }

    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_scoreshop")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
      	    "status"=>intval($params['status']),
      	    "description"=>htmlspecialchars_decode($this->param('description/h')),
      	    "share_title"=>$params['share_title'],
      	    "share_img"=>$params['share_img'],
        );
        
        $data['share_img'] = replaceSiteroot($data['share_img']);
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_scoreshop")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_scoreshop")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_scoreshop");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}