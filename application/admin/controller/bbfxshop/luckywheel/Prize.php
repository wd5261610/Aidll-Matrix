<?php


namespace app\admin\controller\bbfxshop\luckywheel;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Prize extends Base
{
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Luckywheel;
    }
    
    public function all(){
        $where = array("uniacid"=>UNIACID);
        
        $list = Db::name("bbfx_luckywheel_prize")->where($where)->order('sort desc,id desc')->select();
        
        __success("操作成功",['list'=>$list]);
    }
    
    public function getList(){
        $params = $this->param(); 
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = array("uniacid"=>UNIACID);
        
        $list = Db::name("bbfx_luckywheel_prize")->where($where)->order('sort desc,id desc')->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_luckywheel_prize")->where($where)->count();
        
        foreach ($list as $key => &$val){
            $val['image'] = cdnurl($val['image']);
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
            if($val['type'] == 3){
                $reward = iunserializer($val['reward']);
                
                $coupon = Db::name("bbfx_coupon")->where(['uniacid'=>UNIACID,'status'=>1,'id'=>['in',$reward]])->field("id,name")->select();
                
                if(!empty($coupon)){
                    $coupon_name = array_column($coupon,"name");
                    
                    $val['reward'] = implode("，",$coupon_name);
                }
                else{
                    $val['reward'] = "";
                }
            }
        }
        unset($val);
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
    
    public function detail(){
        $params = $this->param();
        
        $info = Db::name("bbfx_luckywheel_prize")->where("id",$params['id'])->find();
        
        if(empty($info)){
            __error("数据不存在");
        }
        $info['image'] = cdnurl($info['image']);
        if($info['type'] == 3){
            $info['reward'] = iunserializer($info['reward']);
        }
        __success('操作成功',$info);
    }
    
    public function post(){
        $params = $this->param();
        $data = array(
            "uniacid"=>UNIACID,
            "type"=>$params['type'],
            "title"=>$params['title'],
            "image"=>replaceSiteroot($params['image']),
            "reward"=>$params['reward'],
            "probability"=>floatval($params['probability']),
            "status"=>intval($params['status']),
            "sort"=>intval($params['sort'])
        );
        if($data['type'] == 3){
            $data['reward'] = iserializer($data['reward']);
        }
        if(!empty($params['id'])){
            $res = Db::name("bbfx_luckywheel_prize")->where("id",$params['id'])->update($data);
            $data['id'] = $params['id'];
        }
        else{
            $data['createtime'] = time();
            $res = Db::name("bbfx_luckywheel_prize")->insertGetId($data);
            $data['id'] = $res;
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_luckywheel_prize");
            __success("编辑成功");
        }
        else{
            __success("操作成功");
        }
    }
    
    public function delete(){
        $this->commonDelete("bbfx_luckywheel_prize");
    }
}