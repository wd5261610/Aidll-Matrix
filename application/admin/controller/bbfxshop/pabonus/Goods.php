<?php


namespace app\admin\controller\bbfxshop\pabonus;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Goods extends Base
{
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Pabonus;
    }
    
    public function getList(){
        $params = $this->param();
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;
        $where = array("a.uniacid"=>UNIACID);
        
        $list = Db::name("bbfx_pabonus_goods")->alias("a")->join("bbfx_goods b","a.goods_id=b.id","LEFT")->where($where)->field("a.*,b.title as goods_name,b.thumb as goods_image,b.price")->order('a.id desc')->limit(($pindex - 1) * $psize,$psize)->select();
        $total = Db::name("bbfx_pabonus_goods")->alias("a")->join("bbfx_goods b","a.goods_id=b.id","LEFT")->where($where)->count();
        
        foreach ($list as $key => &$val){
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
            $val['goods_image'] = cdnurl($val['goods_image']);
        }
        unset($val);
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }

    public function setAbonus(){
        $id = $this->param("id/d");
        $abonus_money = $this->param("abonus_money/f");
        $result = $this->model->setAbonus($id,$abonus_money);
        __result($result);
    }
    
    public function detail(){
        $id = $this->param("id/d");

        $item = Db::name("bbfx_pabonus_goods")->where(['uniacid'=>UNIACID,'id'=>$id])->find();
        if(empty($item)){
            __error("数据不存在");
        }

        __success("操作成功",$item);
    }

    public function post(){
        $params = $this->param();
        $data = array(
            "uniacid"=>UNIACID,
            "name"=>$params['name'],
            "status"=>$params['status'],
            "edate"=>$params['edate'],
            "content"=>htmlspecialchars_decode($this->param("content/h")),
            "goods_id"=>intval($params['goods_id']),
        );

        if(empty($data['name'])){
            __error("请填写项目名称");
        }
        if(empty($data['name'])){
            __error("请填写截止日期");
        }
        if(empty($data['goods_id'])){
            __error("请选择绑定商品");
        }

        $log = Db::name("bbfx_pabonus_goods")->where(["goods_id"=>$params['goods_id']])->find();
        if(!empty($log)){
            if(empty($params['id']) || (!empty($params['id']) && $params['id'] != $log['id'])){
                __error("商品已被其他项目绑定");
            }
        }
        
        if(!empty($params['id'])){
            $res = Db::name("bbfx_pabonus_goods")->where(["id"=>$params['id']])->update($data);
            $data['id'] = $params['id'];
        }
        else{
            $data['createtime'] = time();
            $res = Db::name("bbfx_pabonus_goods")->insertGetId($data);
            $data['id'] = $res;
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_pabonus_goods");
            __success("编辑成功");
        }
        else{
            __success("操作成功");
        }
    }
    
    public function delete(){
        $this->commonDelete("bbfx_pabonus_goods");
    }
}