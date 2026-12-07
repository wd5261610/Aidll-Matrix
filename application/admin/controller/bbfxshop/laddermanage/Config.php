<?php

namespace app\admin\controller\bbfxshop\laddermanage;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Laddermanage;
    }
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_laddermanage")->where(["uniacid"=>UNIACID])->find();
        
        $rule = $params['rule'];
        
        foreach ($rule as $key => &$val){
            $list = $val['list'];
            foreach ($list as $k => &$v){
                $v['achievement'] = round($v['achievement'],2);
                $v['reward'] = round($v['reward'],2);
            }
            unset($v);
            
            $achievements = array_column($list,'achievement');
            array_multisort($achievements,SORT_ASC,$list);
            
            $val['list'] = $list;
        }
        unset($val);
        
        $data = array(
            "uniacid"=>UNIACID,
            "status"=>intval($params['status']),
            "show_month_income"=>intval($params['show_month_income']),
            "manage_remove_daqu"=>intval($params['manage_remove_daqu']),
            "manage_jisuan"=>intval($params['manage_jisuan']),
            "is_manage_assistant_reward"=>intval($params['is_manage_assistant_reward']),
            "rule"=>iserializer($rule),
        );
        
    	if(!empty($config)){
          	$res = Db::name("bbfx_laddermanage")->where(["id"=>$config['id']])->update($data);;
        }
      	else{
        	$res = Db::name("bbfx_laddermanage")->insert($data);
        }
        
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_laddermanage");
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}