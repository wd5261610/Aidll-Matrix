<?php

namespace app\admin\controller\bbfxshop\fenxiao;

use app\admin\controller\bbfxshop\Base;
use think\Db;
use app\common\model\bbfxshop\Order as OrderModel;


class Order extends Base
{
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Fenxiao;
    }
    
    
    public function list(){
        global $_W;
        $params = $this->param();
        
        $user_id = intval($params['user_id']);
        $type = intval($params['type']);
        $base = $_W['base'];
        $texts = $base['fenxiao']['texts'];
        $page = max(1, intval($params["page"]));
        $limit = intval($params["limit"])?intval($params["limit"]):10;
        
        $where = ['a.uniacid'=>UNIACID,'a.user_id'=>$user_id,'a.status'=>1];
        
        
        if($type){
            if($type == -1){
                
            }
            else{
                $where['a.type'] = $type;
            }
        }
        else{
            $where['a.type'] = ['in',[1,2,3]];
        }
        
        $keyword = trim($params['keyword']);
        $startTime = trim($params['startTime']);
        $endTime = trim($params['endTime']);
        
        if($keyword){
            $where['a.order_no'] = $keyword;
        }
        
        $whereTime = [];
        if($startTime){
            $startTime = strtotime($startTime);
            $where['a.createtime'] = ['>=',$startTime];
        }
        
        if($endTime){
            $endTime = strtotime($endTime)+(24*60*60);
            $whereTime['a.createtime'] = ['>='.$endTime];
        }
        
        $list = Db::name("bbfx_fenxiao_order")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->where($whereTime)->order("a.id desc")->field("a.*,b.nickname,b.avatar")->limit(($page-1)*$limit,$limit)->select();
        
        foreach ($list as &$val){
            $val['avatar'] = cdnurl($val['avatar']);
            $val['typeText'] = $this->model->getTypeText($val['type'],$val['money_type']);

            $xuser = Db::name("bbfx_user")->where(['id'=>$val['xd_uid']])->field("id,nickname,avatar")->find();
            if(!empty($xuser)){
                $xuser['avatar'] = cdnurl($xuser['avatar']);
                $val['xuser'] = $xuser;
            }
            
            if($val['order_type'] == 1){
                $order = Db::name("bbfx_member_card_order")->alias("o")->join("bbfx_user u","o.user_id=u.id")->where(['o.uniacid'=>UNIACID,'o.id'=>$val['order_id']])->field("o.info,u.nickname,u.avatar,o.order_no")->find();
                if(!empty($order)){
                    $info = iunserializer($order['info']);
                    $val['avatar'] = cdnurl($order['avatar']);
                    $val['nickname'] = $order['nickname'];
                    $val['order_no'] = $order['order_no'];
                    $val['info'] = $info;
                }
                $val['typeText'] = $val['typeText']."（会员卡佣金）";
            }
            else if($val['order_type'] == 2){
                $val['typeText'] = $val['typeText']."（预存款佣金）";
            }
            else if($val['order_type'] == 3){
                $order = Db::name("bbfx_scoreshop_order_goods")->alias("og")->join("bbfx_scoreshop_order o","og.order_id=o.id")->join("bbfx_user u","o.user_id=u.id")->where(['o.uniacid'=>UNIACID,'og.order_id'=>$val['order_id'],'og.id'=>$val['og_id']])->field("og.goods_info,og.total,og.price,u.nickname,u.avatar,o.order_no,o.remarks")->find();
            
                if(!empty($order)){
                    $goods_info = iunserializer($order['goods_info']);
                    $goods_info['thumb'] = cdnurl($goods_info['thumb']);
                    $val['avatar'] = cdnurl($order['avatar']);
                    $val['total'] = $order['total'];
                    $val['price'] = $order['price'];
                    $val['nickname'] = $order['nickname'];
                    $val['order_no'] = $order['order_no'];
                    $val['order_remarks'] = $order['remarks'];
                    $val['goods_info'] = $goods_info;
                }
            }
            else{
                $order = Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id")->join("bbfx_user u","o.user_id=u.id")->where(['o.uniacid'=>UNIACID,'og.order_id'=>$val['order_id'],'og.id'=>$val['og_id']])->field("og.goods_info,og.total,og.price,u.nickname,u.avatar,o.order_no,o.remarks")->find();
            
                if(!empty($order)){
                    $goods_info = iunserializer($order['goods_info']);
                    $goods_info['thumb'] = cdnurl($goods_info['thumb']);
                    $val['avatar'] = cdnurl($order['avatar']);
                    $val['total'] = $order['total'];
                    $val['price'] = $order['price'];
                    $val['nickname'] = $order['nickname'];
                    $val['order_no'] = $order['order_no'];
                    $val['order_remarks'] = $order['remarks'];
                    $val['goods_info'] = $goods_info;
                }
            }
            
            if($val['money_type'] == 2){
                $val['moneyText'] = "+".floatval($val['money']).$base['texts']['score_unit'];
            }
            else{
                $val['moneyText'] = "+".floatval($val['money']).$texts['yuan'];
            }
            $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
        }
        unset($val);

        $total = Db::name("bbfx_fenxiao_order")->alias("a")->join("bbfx_user b","a.user_id=b.id","LEFT")->where($where)->where($whereTime)->count();
        
        __success("success",["list"=>$list,'total'=>$total]);
    }

    public function getTeamOrder(){
        $params = $this->param();
        $user_id = intval($params['user_id']);
        if($user_id <= 0){
            __success("操作成功",['list'=>[]]);
        }

        $alldown = \app\common\model\bbfxshop\FenxiaoUser::getAllDown($user_id);
        $uids = [];
        if(!empty($alldown['ids'])){
            $uids = $alldown['ids'];
        }
        $uids[] = $user_id;

        $where = ['o.uniacid'=>UNIACID,'o.status'=>['in',[1,2,3]],'o.refund_status'=>['in',[-1,0,2]],'o.user_id'=>['in',$uids]];

        $list = Db::name("bbfx_order_goods")->alias("og")->join("bbfx_order o","og.order_id=o.id","LEFT")->where($where)->field("sum(og.total) as total,sum(og.price) as price,og.goods_id,og.goods_info")->group("og.goods_id")->select();
        foreach($list as $key=>&$val){
            $goods = iunserializer($val["goods_info"]);
            unset($val["goods_info"]);
            $val['goods_name'] = $goods['title'];
            $val['price'] = round($val['price'],2);
        }
        unset($val);

        __success("操作成功",['list'=>$list]);
    }

    public function getTeamOrderList(){
        $params = $this->param();
        
        $user_id = intval($params['user_id']);
        if($user_id <= 0){
            __success("操作成功",['list'=>[],'total'=>0]);
        }

        $alldown = \app\common\model\bbfxshop\FenxiaoUser::getAllDown($user_id);
        $uids = [];
        if(!empty($alldown['ids'])){
            $uids = $alldown['ids'];
        }
        $uids[] = $user_id;

        $pindex = max(1, intval($params["page"]));
        $psize = intval($params["limit"])?intval($params["limit"]):10;

        $where = ['a.uniacid'=>UNIACID,'a.status'=>['in',[1,2,3]],'a.refund_status'=>['in',[-1,0,2]],'a.user_id'=>['in',$uids]];

        $keyword = trim($params['keyword']);
        $startTime = trim($params['startTime']);
        $endTime = trim($params['endTime']);
        $status = intval($params['status']);
        $paytype = intval($params['paytype']);
        $export = intval($params['export']);
        $refund_status = intval($params['refund_status']);
        $type = intval($params['type']);
        $mid = intval($params['mid']);
        $sup_uid = intval($params['sup_uid']);
        if($status != -1){
            if($status == 4){
                 $where['a.status'] = ['>=',1];
                if($refund_status != -1){
                    $where['a.refund_status'] = $refund_status;
                }
                else{
                    $where['a.refund_status'] = ['neq',-1];
                }
            }
            else{
                $where['a.status'] = $status;
            }
        }
        
        if($keyword){
            if($type == 1){
                $where['a.order_no'] = ['like',"%".$keyword."%"];
            }
            else if($type == 2){
                $where['b.nickname'] = ['like',"%".$keyword."%"];
            }
            else if($type == 3){
                $where['a.delivery_username'] = ['like',"%".$keyword."%"];
            }
            // else if($type == 4){
            //     $where['a.user_id'] = intval($keyword);
            // }
            else if($type == 5){
                $where['a.goods_info'] = ['like','%'.$keyword.'%'];
            }
            else if($type == 6){
                $uids = \app\common\model\bbfxshop\User::getLevel1UserIds(intval($keyword));
                $where['a.user_id'] = ['in',$uids];
            }
            else if($type == 7){
                $where['a.express'] = ['like','%'.$keyword.'%'];
            }
            else if($type == 8){
                $where['a.delivery_mobile'] = $keyword;
            }
        }
        if($paytype > 0){
            $where['a.paytype'] = $paytype;
        }
        
        if($mid > 0){
            $where['a.mid'] = $mid;
        }
        
        $whereTime = [];
        if($startTime){
            $startTime = strtotime($startTime." 00:00:00");
            $where['a.createtime'] = ['>=',$startTime];
        } 
        
        if($endTime){
            $endTime = strtotime($endTime." 23:59:59");
            $whereTime['a.createtime'] = ['<=',$endTime];
        }
        
        $export = intval($params['export']); 
        if($export == 1){
            $list = Db::name("bbfx_order")->alias("a")->join("bbfx_user b","a.user_id=b.id")->where($where)->where($whereTime)->field('a.id,a.user_id,a.price,a.status,a.is_pay,a.paytype,a.total_price,a.mid,a.store_id,a.pay_time,a.createtime,a.is_electronic_waybill_print,a.order_type,a.refund_status,a.extend,a.one_share,a.cost_price,a.is_hexiao,a.express,a.order_no,a.delivery_username,a.delivery_mobile,a.delivery_province,a.delivery_city,a.delivery_area,a.delivery_address,a.extend,a.remarks,b.avatar,b.nickname')->order('a.createtime desc')->select();
            if(!empty($list)){
                $oids = array_column($list,"id");
                $order_goods_list = Db::name("bbfx_order_goods")->where(["uniacid"=>UNIACID,"order_id"=>['in',$oids]])->field("id,order_id,goods_info,total,price,cost_price,sku_id,sku_name,sku")->select();
                $order_goods_all = [];
                foreach ($order_goods_list as $item){
                    if(empty($order_goods_all[$item['order_id']])){
                        $order_goods_all[$item['order_id']] = [];
                    }
                    $order_goods_all[$item['order_id']][] = $item;
                }
            }
        }
        else{
            $list = Db::name("bbfx_order")->alias("a")->join("bbfx_user b","a.user_id=b.id")->where($where)->where($whereTime)->field('a.*,b.avatar,b.nickname')->order('a.createtime desc')->limit(($pindex - 1) * $psize,$psize)->select();
        }
        
        foreach($list as $key => &$val){
    	    
    	    $val['merchant_name'] = Db::name("bbfx_merchant")->where(['id'=>$val['mid']])->value("name");
    	    if(empty($val['merchant_name'])){
    	        $val['merchant_name'] = "";
    	    }
    	    
    	    $val['avatar'] = cdnurl($val['avatar']);
    	    if($export == 1){
    	        $order_goods = $order_goods_all[$val['id']];
    	    }
            else{
                $order_goods = Db::name("bbfx_order_goods")->where(["uniacid"=>UNIACID,"order_id"=>$val['id']])->select();
            }
            
    	    
    	    foreach ($order_goods as $k => &$v){
    	        $goods_info = iunserializer($v['goods_info']);
    	        $goods_info['thumb'] = cdnurl($goods_info['thumb']);
    	        $v['goods'] = $goods_info;
    	    }
    	    unset($v);
    	    $val['order_goods'] = $order_goods;
    	    $val['paytypeText'] = "";
    	    if($val['is_pay'] == 1){
    	        $val['pay_time'] = date("Y-m-d H:i:s",$val['pay_time']);
    	        $val['paytypeText'] = OrderModel::getOrderPaytype($val);
    	        
    	    }
    	    else{
    	        $val['pay_time'] = "";
    	    }
    	    
    	    if($val['is_electronic_waybill_print'] == 1){
    	        $extend = iunserializer($val['extend']);
                $expressPrintTemplate = str_replace("kg "," ",$extend['express']['PrintTemplate']);
    	        $val['expressPrintTemplate'] = $expressPrintTemplate;
    	    }
    	     
    	    $val['createtime'] = date("Y-m-d H:i:s",$val['createtime']);
    	    
    	    $val['typeText'] = OrderModel::getOrderType($val['order_type']);
    	    $val['refund_statusText'] = OrderModel::getOrderRefundStatus($val['refund_status']);
    	    $val['statusText'] = OrderModel::getOrderStatus($val);
    	    
    	    $sup_user = Db::name('bbfx_user')->where(['id'=>$val['one_share']])->field("id,nickname,avatar")->find();
    	    if(!empty($sup_user)){
    	        $sup_user['avatar'] = cdnurl($sup_user['avatar']);
    	        $val['sup_user'] = $sup_user;
    	    }
    	    
    	    $order_commission = Db::name("bbfx_fenxiao_order")->where(['uniacid'=>UNIACID,'user_id'=>['>',0],'money_type'=>['in',[1,3]],'order_id'=>$val['id']])->sum("money");
    	    $order_profit = $val['price'] - $val['cost_price'] - $order_commission;
    	    if($val['delivery_method'] == 1 && $val['order_type'] == 2){
    	        $order_profit -= $val['express_fee'];
    	    }
    	    $val['order_profit'] = max(0,round($order_profit,2));
    	    
    	    $extend = iunserializer($val['extend']);
    	    
    	    if($export == 1){
    	        $delivery = $val['delivery_username']." ".$val['delivery_mobile'].','.$val['delivery_province'].$val['delivery_city'].$val['delivery_area'].$val['delivery_street'].$val['delivery_address'];
    	        if(empty($val['delivery_mobile'])){
                    $delivery = '';
                }
    	        $sup_user = "总店";
    	        if(!empty($val['sup_user'])){
    	            $sup_user = "(ID:".$val['sup_user']['id'].")".$val['sup_user']['nickname'];
    	        }

                $form_list = [];
                foreach($extend['form'] as $k => $v){
                    $form_list[] = $v['label']."：".$v['value'];
                }
                $order_form = implode("，",$form_list);
    	        
    	        foreach ($order_goods as $k => $v){
    	            
    	            $profit_amount = max(0,round($v['price'] - $v['cost_price'],2));
    	            
        	        $goods = $v['goods'];

                    $product_code = $goods['product_code'];
                    if(!empty($goods['sku'])){
                        $product_code = $goods['sku']['product_code'];
                    }

        	        $export_list[] = array(
        	            $val['id'],
        	            $val['order_no'],
        	            $val['merchant_name'],
        	            $val['store_name'],
        	            "(ID:{$val['user_id']})".$val['nickname'],
        	            $sup_user,
        	            $val['price'],
        	            $val['order_profit'],
        	            $goods['title'],
                        $product_code,
        	            $v['price'],
        	            $v['total'],
        	            $delivery,
        	            $val['typeText'],
        	            $val['statusText'],
        	            $val['refund_statusText'],
        	            $val['remarks'],
        	            $order_form,
        	            $val['createtime']
        	        );
        	    }
    	    }
    	}
    	unset($val);
    	
    	if($export == 1){
    	    $headArr = ["订单ID","订单编号","所属商户","核销门店","用户信息","推荐人","订单金额","利润金额","商品名称","商品编码","商品金额","商品数量","收货信息","订单类型","订单状态","退款状态","订单备注","提交表单","下单时间"];
    	    $result = \app\common\model\PhpOffice::excelExport("order-".date("Y-m-d"),$headArr,$export_list,['mergek'=>0,'merges'=>[0,1,2,3,4,5,6,7,12,13,14,15,16,17,18]]);
    	}
      
        $total = Db::name("bbfx_order")->alias("a")->join("bbfx_user b","a.user_id=b.id")->where($where)->where($whereTime)->count();
    	
    	__success("操作成功",['total'=>$total,'list'=>$list]);
    }
}