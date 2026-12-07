<?php

namespace app\admin\controller\bbfxshop\turntable_lottery;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class User extends Base
{

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\TurntableLottery;
    }
    
    public function getLuckdrawRecords(){
        $params = $this->param();
        $pindex = max(1, intval($params["page"]));
        $user_id = intval($params['user_id']);
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = array("a.uniacid"=>UNIACID);
        if($user_id > 0){
            $where['a.user_id'] = $user_id;
        }
        
        $list = Db::name("bbfx_turntable_lottery_activity_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->field("a.*,b.nickname,b.avatar")->order("a.id desc")->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_turntable_lottery_activity_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->count();
        foreach ($list as $key => &$val){
            $val['avatar'] = cdnurl($val['avatar']);
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
            $val['prize'] = iunserializer($val['prize']);
        }
        unset($val);
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
}