<?php

namespace app\api\controller;

use app\api\controller\Base;
use think\Db;


class Slide extends Base
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function getList(){
        $type = max(1,$this->param("type/d"));
        $where = ["uniacid"=>UNIACID,'type'=>$type];

        $list = Db::name("bbfx_slide")->where($where)->order("sort desc,id desc")->select();
        
        foreach ($list as $key => &$val){
            $val['image'] = cdnurl($val['image']);
            $val['link'] = iunserializer($val['link']);
        }
        unset($val);

        __success("操作成功",['list'=>$list]);
    }
}