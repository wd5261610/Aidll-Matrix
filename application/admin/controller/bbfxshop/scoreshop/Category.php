<?php

namespace app\admin\controller\bbfxshop\scoreshop;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Category extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Scoreshop;
    }

    public function list(){
        $params = $this->param();
        
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):20;
        
        $list = Db::name("bbfx_scoreshop_category")->where(["uniacid"=>UNIACID])->order('sort desc')->limit(($pindex - 1) * $psize,$psize)->select();
    	$total = Db::name("bbfx_scoreshop_category")->count();
    	
    	foreach ($list as $key => &$val) {
    	    $val['thumb'] = cdnurl($val['thumb']);
    	}
    	unset($val);
      	
        __success('操作成功',['total'=>$total,'list'=>$list]);
    }
    public function all(){
        $params = $this->param();
        
        $list = Db::name("bbfx_scoreshop_category")->where(["uniacid"=>UNIACID])->order('sort desc')->select();
        foreach ($list as $key => &$val) {
    	    $val['thumb'] = cdnurl($val['thumb']);
    	}
    	unset($val);
      	
        __success('操作成功',$list);
    }
    public function status(){
        $params = $this->param();
        
        $id = intval($params['id']);
        $status = intval($params['status']);
        $res = Db::name("bbfx_scoreshop_category")->where(['id'=>$id])->update(["status"=>$status]);
        if($res){
            \app\admin\model\AdminLog::record("","",['id'=>$id,"status"=>$status],"bbfx_scoreshop_category");
            __success("操作成功");
        }
        else{
            __error(0,"操作失败");
        }
    }
    public function post(){
        $params = $this->param();
        
        
        $id = intval($params['id']);
        
        $item = Db::name("bbfx_scoreshop_category")->where(['id'=>$id])->find();
        
        $data = array(
        	"uniacid"=>UNIACID,
          	"title"=>$params['title'],
          	"status"=>$params['status'],
          	"thumb"=>$params['thumb'],
          	"sort"=>$params['sort']
        );
      	$data['thumb'] = replaceSiteroot($data['thumb']);
      	if(!empty($item)){
            $res = Db::name("bbfx_scoreshop_category")->where(['id'=>$id])->update($data);
            $data['id'] = $id;
        }
      	else{
            $res = Db::name("bbfx_scoreshop_category")->insertGetId($data);
            $data['id'] = $res;
        }
      	
      	if($res){
      	    \app\admin\model\AdminLog::record("","",$data,"bbfx_scoreshop_category");
        	__success("编辑成功");
        }
      	else{
        	__error("操作失败");
        }
    }
    
    public function delete(){
        $this->commonDelete("bbfx_scoreshop_category");
    }
}