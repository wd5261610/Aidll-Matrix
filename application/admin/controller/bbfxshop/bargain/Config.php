<?php

namespace app\admin\controller\bbfxshop\bargain;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Bargain;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_bargain")->where(["uniacid"=>UNIACID])->find();

        $data = array(
            "uniacid"=>UNIACID, 
            "status"=>intval($params['status']),
            'slide'=>iserializer(replaceSiteroots($params['slide'])),
            'slide1'=>iserializer(replaceSiteroots($params['slide1'],'image')),
            'slide2'=>iserializer(replaceSiteroots($params['slide2'],'image')),
            'description'=>iserializer(replaceSiteroots($params['description'],'icon')),
            'qun_qrcode'=>replaceSiteroot($params['qun_qrcode']),
            'qun_banner'=>replaceSiteroot($params['qun_banner']),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_bargain")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_bargain")->insert($data);
        }
        
        if($res){
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_bargain");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}