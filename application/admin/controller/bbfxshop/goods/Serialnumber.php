<?php

namespace app\admin\controller\bbfxshop\goods;

use app\admin\controller\bbfxshop\Base;
use think\Db;
use app\common\model\bbfxshop\Goods as GoodsModel;

class Serialnumber extends Base
{
    public function _initialize(){
        parent::_initialize();
    }
    
    public function list(){
        $params = $this->param();
        $goods_id = intval($params['goods_id']);
        
        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):20;

        $where = ["b.uniacid"=>UNIACID,"a.goods_id"=>$goods_id,'a.status'=>0];
    
        $list = Db::name("bbfx_serial_number")->alias("a")->join("bbfx_goods b","a.goods_id=b.id")->where($where)->field('a.*,b.title')->order('a.id desc')->limit(($pindex - 1) * $psize,$psize)->select();
        
        $total = Db::name("bbfx_serial_number")->alias("a")->join("bbfx_goods b","a.goods_id=b.id")->where($where)->count();
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }
    
    public function post(){
        $params = $this->param();
        $goods_id = intval($params['goods_id']);
        $serial_number = trim($params['serial_number']);
        if(empty($serial_number)){
            __error("请输入卡密");
        }
        
        $serial_number = explode(",",$serial_number);
        $data = array("uniacid"=>UNIACID,"goods_id"=>$goods_id);
        $stock = 0;
        foreach ($serial_number as $key => $val){
            if(!empty(trim($val))){
                $data['val'] = $val;
                try {
                    Db::name("bbfx_serial_number")->insert($data);
                    $stock++;
                } 
                catch (\Exception $e) {}
            }
        }
        $data = ["goods_id"=>$goods_id,'val'=>implode(",",$serial_number)];
        
        if($stock > 0){
            GoodsModel::setStock($goods_id,0,$stock,$this->auth->id,0,0,"管理员操作");
        }
        
        // 更新库存
        // GoodsModel::resetStock(UNIACID,$goods_id);
        
        \app\admin\model\AdminLog::record("商品管理-商品列表-添加卡密","卡密：".$data['val'],$data);
        
        __success("添加成功");
    }
    
    public function delete(){
        $this->commonDelete("bbfx_serial_number");
    }
    
}