<?php

namespace app\api\controller\qwen;

use app\api\controller\Base;
use think\Db;


class Qwen extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];

    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Qwen;
    }

    public function submit(){
        $content = $this->param("content/s");
        $ckey = $this->param("ckey/s");
        if(empty($ckey)){
            __error("参数错误");
        }
        $result = $this->model->askAuestion($this->user['id'],$ckey,$content);
        __result($result);
    }

    public function getckey(){
        $ckey = \fast\Random::alnum(10);
        __success("操作成功",$ckey);
    }

    public function getList(){
        $list = Db::name("bbfx_qwen_chat")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id']])->group("ckey")->order('id desc')->limit(0,200)->select();
        foreach($list as $k=>&$v){
            $v['createtime'] = date('Y-m-d H:i:s',$v['createtime']);
        }
        unset($v);

        __success("操作成功",['list'=>$list]);
    }

    public function detail(){
        $id = $this->param('id/d');
        $item = Db::name('bbfx_qwen_chat')->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'id'=>$id])->find();
        if(empty($item)){
            __error('数据不存在');
        }
        $list = Db::name("bbfx_qwen_chat")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'ckey'=>$item['ckey']])->order("id asc")->select();
        
        __success('操作成功',['list'=>$list]);
    }

    public function delete(){
        $id = $this->param('id/d');
        $item = Db::name('bbfx_qwen_chat')->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'id'=>$id])->find();
        if(empty($item)){
            __error('数据不存在');
        }

        Db::name('bbfx_qwen_chat')->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'ckey'=>$item['ckey']])->delete();

        __success('操作成功');
    }

    public function stop(){
        $ckey = $this->param('ckey/s');
        $item = Db::name('bbfx_qwen_chat')->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'ckey'=>$ckey,'status'=>0])->find();
        if(empty($item)){
            __error('数据不存在');
        }
        Db::name("bbfx_qwen_chat")->where(['uniacid'=>UNIACID,'ckey'=>$ckey,'user_id'=>$this->user['id'],'status'=>0])->update(['status'=>1,'ctime'=>time()]);
        
        __success('操作成功');
    }
}