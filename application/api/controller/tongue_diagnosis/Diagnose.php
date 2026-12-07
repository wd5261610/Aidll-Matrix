<?php

namespace app\api\controller\tongue_diagnosis;

use app\api\controller\Base;
use think\Db;


class Diagnose extends Base
{
    protected $noNeedLogin = ['index'];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\TongueDiagnosis;
    }
    
    public function submit(){
        $params = $this->param(['scene/d','tf_image/s','ff_image/s','tb_image/s','gender/s']);
        $result = $this->model->diagnose($params['scene'],$this->user['id'],$params['tf_image'],$params['ff_image'],$params['tb_image'],$params['gender']);
        __result($result);
    }

    public function getList(){
        $where = ['uniacid'=>UNIACID,'user_id'=>$this->user['id']];
        $list = Db::name("bbfx_tongue_diagnosis_record")->where($where)->order("id desc")->select();

        foreach($list as $key => &$val){
            $val['tf_image'] = cdnurl($val['tf_image']);
            $val['ff_image'] = cdnurl($val['ff_image']);
            $val['tb_image'] = cdnurl($val['tb_image']);
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        unset($val);

        __success("操作成功",['list'=>$list]);
    }

    public function getReport(){
        $params = $this->param(['id/s','index/a']);
        $result = $this->model->getReport($params['id'],$params['index']);
        __result($result);
    }
    
    public function detail(){
        $id = $this->param("id/d");

        $item = Db::name("bbfx_tongue_diagnosis_record")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'id'=>$id])->find();
        if(empty($item)){
            __error("数据不存在");
        }

        $item['tf_image'] = cdnurl($item['tf_image']);
        $item['ff_image'] = cdnurl($item['ff_image']);
        $item['tb_image'] = cdnurl($item['tb_image']);
        $item['createtime'] = date("Y-m-d H:i:s",$item['createtime']);
        if(!empty($item['result'])) $item['result'] = iunserializer($item['result']);
        if(!empty($item['report'])) $item['report'] = iunserializer($item['report']);

        __success("操作成功",$item);
    }

    public function index(){
        $config = $this->model->getSet();
        $goods = Db::name("bbfx_goods")->where(['uniacid'=>UNIACID,'status'=>1,'mid'=>0,'plugin_tongue_diagnosis'=>1])->field("id,title,thumb,price,(sales_volume+virtual_sale) as sales_volume")->select();
        foreach($goods as $key => &$val){
            $val['thumb'] = cdnurl($val['thumb']);
        }
        unset($val);

        if(!empty($config['main_recommendation_goods'])){
            $main_recommendation_goods = Db::name("bbfx_goods")->where(['uniacid'=>UNIACID,'status'=>1,'mid'=>0,'plugin_tongue_diagnosis'=>1,'id'=>['in',$config['main_recommendation_goods']]])->field("id,title,thumb,price,(sales_volume+virtual_sale) as sales_volume")->find();
        }
        if(empty($main_recommendation_goods)){
            $main_recommendation_goods = $goods[0];
        }
        else{
            $main_recommendation_goods['thumb'] = cdnurl($main_recommendation_goods['thumb']);
        }

        __success("操作成功",['goods'=>$goods,'main_recommendation_goods'=>$main_recommendation_goods]);
    }
}