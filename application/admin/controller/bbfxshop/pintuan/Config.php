<?php

namespace app\admin\controller\bbfxshop\pintuan;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Pintuan;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_pintuan")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>$params['status'],
            "bg"=>replaceSiteroot($params['bg']),
            "bg_color"=>implode(",",$params['bg_color']),
            "pintuan_desc"=>htmlspecialchars_decode($this->param('pintuan_desc/h')),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_pintuan")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_pintuan")->insert($data);
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_pintuan");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}