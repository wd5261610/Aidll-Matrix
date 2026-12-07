<?php

namespace app\admin\controller\bbfxshop\shuziren;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Shuziren;
    }

    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_shuziren")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "apikey"=>trim($params['apikey']),
            "model"=>trim($params['model']),
            "audio_model"=>trim($params['audio_model']),
            "use_way"=>intval($params['use_way']),
            "levels"=>iserializer($params['levels']),
            "main_recommendation_goods"=>$params['main_recommendation_goods'],
            "btn_bg"=>iserializer($params['btn_bg'])
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_shuziren")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_shuziren")->insert($data);
        }
        if($data['status'] == 1){
            $this->model->initVoiceFile();
        }
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_shuziren");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }

    public function getGoodsList(){
        $list = Db::name("bbfx_goods")->where(['uniacid'=>UNIACID,'status'=>1,'mid'=>0,'plugin_shuziren'=>1])->field("id,title,thumb,price")->select();
        foreach($list as $key => $val){
            $val['thumb'] = cdnurl($val['thumb']);
        }
        unset($val);

        __success("操作成功",['list'=>$list]);
    }
}