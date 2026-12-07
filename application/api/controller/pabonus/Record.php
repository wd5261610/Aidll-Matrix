<?php


namespace app\api\controller\pabonus;

use app\api\controller\Base;
use think\Db;

class Record extends Base
{
    protected $noNeedLogin = ['getList'];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Pabonus;
    }
    
    public function getList(){
        $page = max(1,$this->param("page/d"));
        $limit = 10;
        $pid = $this->param("pid/d");

        $where = ['a.uniacid'=>UNIACID];
        if($pid > 0){
            $where['a.pid'] = $pid;
        }

        $list = Db::name("bbfx_pabonus_goods_record")->alias("a")->join("bbfx_pabonus_goods b","a.pid=b.id","LEFT")->where($where)->field("a.*,b.name")->order("a.id desc")->limit(($page-1)*$limit,$limit)->select();
        foreach($list as $key => &$val){
            $val['createtime'] = date('Y-m-d H:i:s',$val['createtime']);
        }
        unset($val);

        __success("操作成功",['list'=>$list]);
    }
}