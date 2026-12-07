<?php

namespace app\api\controller\cashlottery;

use app\api\controller\Base;
use think\Db;
use app\common\model\bbfxshop\User;


class Reward extends Base
{
    protected $noNeedLogin = ['getList'];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Cashlottery;
    }
    
    public function getList(){
        $set = $this->model->getSet();
        if($set['status'] != 1){
            __error("抽奖未开启");
        }
        $list = Db::name("bbfx_cashlottery_reward")->where(['uniacid'=>UNIACID])->order("sort desc,id desc")->limit(0,9)->select();
        __success("操作成功",['list'=>$list]);
    }

    public function luckdraw(){
        $result = $this->model->luckdraw($this->user['id']);
        __result($result);
    }

    public function tixian(){
        $out_batch_no = $this->param("out_batch_no/s");
        $openid = $this->param("openid/s");
        $platform = $this->param("platform/s");
        $tixian_method = $this->param("tixian_method/d");
        $result = $this->model->tixian($this->user['id'],$out_batch_no,$tixian_method,$openid,$platform);
        __result($result);
    }

    public function confirm(){
        $out_batch_no = $this->param("out_batch_no/s");
        $platform = $this->param("platform/s");
        $result = $this->model->confirm($this->user['id'],$out_batch_no,$platform);
        __result($result);
    }

    public function getRewardList(){
        $params = $this->param();
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        $where = array("a.uniacid"=>UNIACID,'a.user_id'=>$this->user['id']);
        
        $list = Db::name("bbfx_cashlottery_reward_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->field("a.*,b.nickname,b.avatar")->order('id desc')->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_cashlottery_reward_record")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->count();
        
        foreach ($list as $key => &$val){
            $val['avatar'] = cdnurl($val['avatar']);
            $val['info'] = iunserializer($val['info']);
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        unset($val);
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
}