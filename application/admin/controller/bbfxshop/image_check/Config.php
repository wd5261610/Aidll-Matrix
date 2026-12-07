<?php

namespace app\admin\controller\bbfxshop\image_check;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\ImageCheck;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_image_check")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "accessKeyId"=>trim($params['accessKeyId']),
            "accessKeySecret"=>trim($params['accessKeySecret'])
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_image_check")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_image_check")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_image_check");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}