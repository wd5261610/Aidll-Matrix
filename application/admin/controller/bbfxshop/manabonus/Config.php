<?php

namespace app\admin\controller\bbfxshop\manabonus;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Config extends Base
{

    public $model = null;
    
    public function set(){
        $params = $this->param();
        
        $config = Db::name("bbfx_manabonus")->where(["uniacid"=>UNIACID])->find();
        
        $data = array(
            "uniacid"=>UNIACID,
      	    "status"=>intval($params['status']),
      	    "jiesuan_day"=>intval($params['jiesuan_day']),
      	    "rule"=>iserializer($params['rule']),
        );
        
    	if(!empty($config)){
    	    $res = Db::name("bbfx_manabonus")->where(["id"=>$config['id']])->update($data);
        }
      	else{
        	$res = Db::name("bbfx_manabonus")->insert($data);
        }
        
        if($res){

            if($config['status'] == 0 && $data['status'] == 1){
                $data = array(
                    "uniacid"=>UNIACID,
                    "type"=>56,
                    "status"=>1,
                    "is_daozhang"=>1,
                    "dztime"=>time(),
                    "createtime"=>time()
                );
                Db::name("bbfx_fenxiao_order")->insertGetId($data);
            }
            
            \app\admin\model\AdminLog::record("","",$data,"bbfx_apabonus");
            
            __success("编辑成功",$data);
        }
      	else{
      	    __success("操作成功",$data);
      	}
    }
}