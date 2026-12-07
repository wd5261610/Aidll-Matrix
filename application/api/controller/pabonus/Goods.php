<?php


namespace app\api\controller\pabonus;

use app\api\controller\Base;
use think\Db;


class Goods extends Base
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    public $model = null;
    public function _initialize(){
        parent::_initialize();
        $this->model = new \app\common\model\bbfxshop\Pabonus;
    }
     
    public function all(){
        $list = Db::name("bbfx_pabonus_goods")->where(['uniacid'=>UNIACID])->field("id,name")->select();

        __success("操作成功",['list'=>$list]);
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
            $abonus_money = Db::name("bbfx_pabonus_goods_record")->where(['uniacid'=>UNIACID,'pid'=>$val['id']])->sum("money");
            $val['abonus_money'] = round($abonus_money,2);
            $abonus_user = Db::name("bbfx_pabonus_user")->where(['uniacid'=>UNIACID,'pid'=>$val['id']])->count();
            $val['abonus_user'] = intval($abonus_user);
        }
        unset($val);
        
        __success("操作成功",['total'=>$total,'list'=>$list]);
    }

    public function detail(){
        $id = $this->param("id/d");
        $where = ['a.uniacid'=>UNIACID,'a.id'=>$id];
        $item = Db::name("bbfx_pabonus_goods")->alias("a")->join("bbfx_goods b","a.goods_id=b.id","LEFT")->where($where)->field("a.*,b.title as goods_name,b.thumb as goods_image,b.price")->find();
        if(empty($item)){
            __error("数据不存在");
        }

        $item['createtime'] = date("Y-m-d H:i:s",$item['createtime']);
        $item['goods_image'] = cdnurl($item['goods_image']);
        $abonus_money = Db::name("bbfx_pabonus_goods_record")->where(['uniacid'=>UNIACID,'pid'=>$item['id']])->sum("money");
        $item['abonus_money'] = round($abonus_money,2);
        $abonus_user = Db::name("bbfx_pabonus_user")->where(['uniacid'=>UNIACID,'pid'=>$item['id']])->count();
        $item['abonus_user'] = intval($abonus_user);

        $records = Db::name("bbfx_pabonus_goods_record")->alias("a")->join("bbfx_pabonus_goods b","a.pid=b.id","LEFT")->where(['a.uniacid'=>UNIACID,'a.pid'=>$item['id']])->field("a.*,b.name")->order("a.id desc")->limit(0,5)->select();
        $record_ids = [];
        foreach($records as $key => &$val){
            $val['createtime'] = date('Y-m-d H:i:s',$val['createtime']);
            $record_ids[] = $val['id'];
        }
        unset($val);

        $abonus_num = Db::name("bbfx_pabonus_user")->where(['uniacid'=>UNIACID,'pid'=>$item['pid']])->sum('num');
        $where = ['a.uniacid'=>UNIACID,'a.pid'=>$item['id']];
        $users = Db::name("bbfx_pabonus_user")->alias("a")->join("bbfx_pabonus_goods b","a.pid=b.id","LEFT")->join("bbfx_user c","a.user_id=c.id","LEFT")->where($where)->field("a.*,b.name,c.nickname,c.avatar")->order("a.id desc")->limit(0,5)->select();
        foreach($users as $key => &$val){
            $val['createtime'] = date('Y-m-d H:i:s',$val['createtime']);
            $val['proportion'] = intval(round($val['num']/$abonus_num,2) * 100);
        }
        unset($val);

        $item['records'] = $records;
        $item['users'] = $users;

        __success("操作成功",$item);
    }

}