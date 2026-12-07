<?php

namespace app\admin\controller\bbfxshop;

use app\admin\controller\bbfxshop\Base;
use think\Db;


class Express extends Base
{
    

    public function getList(){
        $where = ['uniacid'=>['in',[0,UNIACID]]];
        $list = Db::name("bbfx_express")->where($where)->field("id,uniacid,name,coding,status")->select();
        
        $total = Db::name("bbfx_express")->where($where)->count();
        
        __success("操作成功",['list'=>$list,'total'=>$total]);
    }
    
    public function detail(){
        $params = $this->param(['id/d']);
        
        $info = Db::name("bbfx_express")->where("id",$params['id'])->find();
        if(empty($info)){
            __error("数据不存在");
        }
        
        $result = ['info'=>$info];
        
        __success("操作成功",$result);
    }
    
    public function post(){
        $params = $this->param(['id/d','name/s','coding/s','status/d']);
        
        if(empty($params['name'])){
            __error("请输入快递公司名称");
        }
        if(empty($params['coding'])){
            __error("请输入快递公司编码");
        }
        
        $data = array(
            "name"=>$params['name'],
            "coding"=>trim($params['coding']),
            "status"=>intval($params['status']),
            "sort"=>intval($params['sort'])
        );
        
        if(empty($params['id'])){
            $data['uniacid'] = UNIACID;
            $res = Db::name("bbfx_express")->insertGetId($data);
            $data['id'] = $res;
        }
        else{
            $res = Db::name("bbfx_express")->where("id",$params['id'])->update($data);
            $data['id'] = $params['id'];
        }
        
        if($res){
            \app\admin\model\AdminLog::record("","",$data,"bbfx_express");
            __success("编辑成功");
        }
        else{
            __success("操作成功");
        }
    }
    
    public function delete(){
        $this->commonDelete('bbfx_express');
    }
}