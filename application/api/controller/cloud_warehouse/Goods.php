<?php

namespace app\api\controller\cloud_warehouse;

use app\api\controller\Base;
use think\Db;
use app\common\model\bbfxshop\User;


class Goods extends Base
{
    protected $noNeedLogin = [];
    protected $noNeedRight = ['*'];
    
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\CloudWarehouse;
    }

    
    
    public function index(){
        
        $config = $this->model->getSet();
        $cw_goods = [-1];
        if(!empty($config['cw_goods'])){
            $cw_goods = explode(",",(string)$config['cw_goods']);
        }
        
        $goods = Db::name("bbfx_goods")->where(['id'=>['in',$cw_goods]])->field("id,title,thumb,price")->order("sort desc,id desc")->select();
        if(empty($goods)){
            $goods = [];
        }
        
        foreach ($goods as $key => &$val){
            $val['thumb'] = cdnurl($val['thumb']);
        }
        unset($val);
        
        __success("操作成功",['goods'=>$goods]);
    }
    
    public function deliveryInfo(){
        $config = $this->model->getSet();
        $params = $this->param(['goods_id/d']);
        $goods_id = $params['goods_id'];
        
        $cw_goods = explode(",",(string)$config['cw_goods']);
        if(!in_array($params['goods_id'],$cw_goods)){
            $goods_id = $cw_goods[0];
        }
        
        $goods = Db::name("bbfx_goods")->where(['id'=>$goods_id])->find();
        if(empty($goods)){
            __error("商品错误");
        }
        
        $goods = Db::name("bbfx_cloud_warehouse_goods")->alias("a")->join("bbfx_goods b","a.goods_id=b.id","LEFT")->where(['a.user_id'=>$this->user['id'],'a.goods_id'=>$goods_id])->field("a.*,b.title,b.thumb,b.type,b.delivery_method,b.hexiao_info_required")->select();
        if(empty($goods)){
            __error("商品库存不足");
        }
        $goods_ids = [];
        $hexiao_info_required = 0;
        foreach ($goods as $key => &$val){
            $val['total'] = 0;
            $val['thumb'] = cdnurl($val['thumb']);
            $goods_ids[] = $val;
            if($val['hexiao_info_required'] == 1){
                $hexiao_info_required = 1;
            }
        }
        unset($val);

        $delivery_method_list = [];
        $store_list = [];
        $delivery_method = 0;
        $arr = [];
        if($goods[0]['type'] == 2){
            $g_delivery_method = $goods[0]['delivery_method'];
            if($g_delivery_method == 1 || $g_delivery_method == 3){
                $delivery_method = 1;
                $delivery_method_list[] = ['name'=>'快递配送','value'=>1];
                $arr[] = 1;
            }
            if($g_delivery_method == 2 || $g_delivery_method == 3){
                $delivery_method_list[] = ['name'=>'门店核销','value'=>2];
                $arr[] = 2;
            }
            if(!in_array($delivery_method,$arr)){
                $delivery_method = $arr[0];
            }
            if(empty($delivery_method)){
                $delivery_method = 1;
            }
        }
        else if($goods[0]['type'] == 4 && $goods[0]['is_hexiao'] == 1){
            $delivery_method = 2;
            $delivery_method_list[] = ['name'=>'门店核销','value'=>2];
            $arr[] = 2;
        }
        if(in_array(2,$arr)){
            $store_list = \app\common\model\bbfxshop\Order::getOrderHexiaoStoreList($goods_ids);
        }
        
        __success("操作成功",['goods'=>$goods,'delivery_method_list'=>$delivery_method_list,'store_list'=>$store_list,'hexiao_info_required'=>$hexiao_info_required]);
    }
    
    public function takeDeliveryGoods(){
        $params = $this->param(['goods/a','delivery_method/d','address_id/d','hexiao_realname/s','hexiao_mobile/s']);
        
        $result = $this->model->takeDeliveryGoods($this->user['id'],$params);

        __result($result);
    }
    
    public function getExpressFee(){
        $goods = $this->param("goods/a");
        $address_id = $this->param("address_id/d");
        $goods_list = [];
        $user_id = $this->user['id'];
        foreach ($goods as $key => $val){
            $total = intval($val['total']);
            if($total > 0){
                $cloud_warehouse_goods = Db::name("bbfx_cloud_warehouse_goods")->where(['user_id'=>$user_id,'goods_id'=>$val['goods_id'],'uniacid'=>UNIACID])->find();
                if(empty($cloud_warehouse_goods) || (!empty($cloud_warehouse_goods) && $cloud_warehouse_goods['stock'] < $total)){
                    __error("云仓商品库存不足");
                }
                $item = Db::name("bbfx_goods")->where(['id'=>$val['goods_id']])->find();
                if(!empty($item)){
                    $item['total'] = $total;
                    $goods_list[] = $item;
                }
            }
        }
        if(empty($goods_list)){
            __error("请选择提货库存");
        }
        $express_fee = \app\common\model\bbfxshop\Shippingfee::calculateShippingFee($goods_list,$address_id,0);

        __success("操作成功",['express_fee'=>$express_fee]);
    }
    
    public function getRecordList(){
        $config = $this->model->getSet();
        $params = $this->param(['page/d','current/d','goods_id/d']);
        
        $user = $this->user;
        
        $page = max(1,intval($params['page']));
        $psize = 20;
        $where = ['uniacid'=>UNIACID,'user_id'=>$user['id'],'type'=>1];
        if($params['current'] == 1){
            $where['stock'] = ['>',0];
            $where['item_type'] = 1;
        }
        else if($params['current'] == 2){
            $where['stock'] = ['<',0];
            $where['item_type'] = 2;
        }
        else if($params['current'] == 3){
            $where['stock'] = ['<',0];
            $where['item_type'] = 4;
        }
        
        $cw_goods = [-1];
        if(!empty($config['cw_goods'])){
            $cw_goods = explode(",",(string)$config['cw_goods']);
        }
        $goods = Db::name("bbfx_goods")->where(['id'=>['in',$cw_goods]])->field("id,title,thumb,price")->order("sort desc,id desc")->select();
        
        if($params['goods_id'] <= 0){
            $goods_id = $goods[0]['id'];
        }
        else{
            $goods_id = $params['goods_id'];
        }
        $where['goods_id'] = $goods_id;
        $stock = Db::name("bbfx_cloud_warehouse_goods")->where(['user_id'=>$user['id'],'goods_id'=>$goods_id])->value("stock");
        
        $list = Db::name("bbfx_cloud_warehouse_stock_record")->where($where)->order(['createtime desc','id desc'])->limit(($page-1)*$psize,$psize)->select();
        
        $jinhuo_stock = 0;
        $chuhuo_stock = 0;
        $total_stock = 0;
        $tihuo_stock = 0;
        if($page == 1){
            $jinhuo_stock = Db::name("bbfx_cloud_warehouse_stock_record")->where(['uniacid'=>UNIACID,'user_id'=>$user['id'],'type'=>1,'stock'=>['>',0]])->sum("stock");
            $chuhuo_stock = Db::name("bbfx_cloud_warehouse_stock_record")->where(['uniacid'=>UNIACID,'user_id'=>$user['id'],'type'=>1,'stock'=>['<',0]])->sum("stock");
            $chuhuo_stock = abs($chuhuo_stock);
            $total_stock = $jinhuo_stock;
            
            $tihuo_stock = Db::name("bbfx_cloud_warehouse_stock_record")->where(['uniacid'=>UNIACID,'user_id'=>$user['id'],'type'=>1,'item_type'=>4,'stock'=>['<',0]])->sum("stock");
            $tihuo_stock = abs($tihuo_stock);
        }
        $result = ['list'=>[],'stock'=>intval($stock),'total_stock'=>intval($total_stock),'tihuo_stock'=>intval($tihuo_stock),'jinhuo_stock'=>intval($jinhuo_stock),'chuhuo_stock'=>intval($chuhuo_stock)];
        
        if(empty($list)){
            __error($page==1?'暂无记录~':'没有更多了~',$result);
        }
        else{
            foreach ($list as $key => &$val){
                if($val['stock'] > 0){
                    $val['stockText'] = "+".$val['stock'];
                }
                else{
                    $val['stockText'] = $val['stock'];
                }
                $info = iunserializer($val['info']);
                if($val['item_type'] == 2){
                    $money = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>$this->user['id'],'type'=>21,'order_id'=>$info['order_id'],'og_id'=>$info['id']])->value("money");
                    $money = floatval($money);
                    $val['cloud_warehouse_chuhuo_reward'] = $money;
                }
                
                $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
                unset($val['info']);
            }
            unset($val);
            $result['list'] = $list;
            __success("success",$result);
        }
        
        
    }
}