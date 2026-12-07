<?php

namespace app\admin\controller\bbfxshop\signin;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Signin extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Signin;
    }
    
    public function getRecordList(){
        $params = $this->param();
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = ['a.uniacid'=>UNIACID];
        $list = Db::name("bbfx_signin_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->order("a.createtime desc")->limit(($pindex - 1) * $psize,$psize)->field("a.*,b.avatar,b.nickname")->select();
        $total = Db::name("bbfx_signin_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->count();
        
        foreach ($list as $key => &$val){
            $val['avatar'] = cdnurl($val['avatar']);
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        unset($val);
        
        __success("操作成功",['list'=>$list,'total'=>$total]);
    }
    
    public function delete(){
        $this->commonDelete('bbfx_signin_record');
    }
}