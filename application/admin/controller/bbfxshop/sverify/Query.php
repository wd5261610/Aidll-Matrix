<?php

namespace app\admin\controller\bbfxshop\sverify;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Query extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Sverify;
    }
    
    public function getList(){
        
        $params = $this->param();
        
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):20;
        $where = ["a.uniacid"=>UNIACID];
        
        $list = Db::name("bbfx_sverify_product_query_log")->alias("a")->join("bbfx_sverify_product b","a.product_id=b.id","LEFT")->where($where)->field("a.*,b.name,b.image")->order('a.id desc')->select();
    	
    	foreach ($list as $key => &$val) {
    	    $val['image'] = cdnurl($val['image']);
    	    $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
    	}
    	unset($val);
    	
    	$total = Db::name("bbfx_sverify_product_query_log")->alias("a")->join("bbfx_sverify_product b","a.product_id=b.id","LEFT")->where($where)->count();
      	
        __success('操作成功',['total'=>$total,'list'=>$list]);
    }
    
    public function delete(){
        $this->commonDelete('bbfx_sverify_product_query_log');
    }
}