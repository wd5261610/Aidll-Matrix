<?php

namespace app\admin\controller\bbfxshop;

use app\common\controller\Backend;
use think\Db;
use think\Cache;

class Base extends Backend
{

    protected $model = null;
    protected $initConfigFlag = true;

    public function _initialize()
    {
        parent::_initialize();
        
        $path = $this->path;
        $path = str_replace("bbfxshop/","",$path);
        $uid = $this->auth->id;
        // $uid = 3;
        $uniacid = UNIACID;
        $account = Db::name("admin")->where(['id'=>$uid])->find();
        // if(empty($account) || (empty($account['role_id']) && $account['uniacid'] != 0) || empty($uniacid)){
        if($uniacid <= 0){
            __error(101,"无权限！");
        }
        if($account['uniacid'] > 0){
            $role = Db::name("bbfx_role")->where(['id'=>$account['role_id']])->find();
            if(empty($role)){
                __error(101,"无权限！");
            }
            
            $auth_content = iunserializer($role['auth_content']);
            
            
            $auth_ok = Db::name("bbfx_auth")->where(['id'=>['in',$auth_content],'rule'=>$path,'type'=>1])->find();
            $auth_item = Db::name("bbfx_auth")->where(['rule'=>$path,'type'=>1])->find();
            if(empty($auth_ok) && !empty($auth_item)){

                if($auth_item['id'] != 547){
                    __error(101,"无权限！");
                }
            }

            if($path != 'auth/getauthlist' && strstr($path, 'auth/')){
                __error(101,"无权限！");
            }

            $dqtime = $account['dqtime'];
            if($dqtime > 0 && $dqtime < time()){
                __error(101,"账号已过期");
            }
        }
        // __error(-100,"未授权，请先授权激活！");
        $this->init();
    }
    
    public function clearCache(){
        Cache::rm("bbfx_set_".UNIACID);
        \app\common\model\bbfxshop\Common::getConfig(true);
    }
    
    public function init(){
        if($this->initConfigFlag){
            \app\common\model\bbfxshop\Common::initConfig();
            \app\common\model\bbfxshop\Task::init();
        }
    }

    protected function commonDelete($table){
        $ids = $this->param("id/s");
        if(empty($ids)){
            $ids = $this->param("ids/s"); 
        }
        if(empty($ids)){
            __error("请选择需要删除的数据");
        }
        if(empty($table)){
            __error("数据表名称错误");
        }
        
        $ids = explode(",",$ids);
        
        if($table == 'bbfx_agent_user'){
            $table1 = 'bbfx_user';
        }
        else if($table == 'bbfx_dealer_user'){
            $table1 = 'bbfx_user';
        }
        else{
            $table1 = $table;
        }

        $list = Db::name($table1)->where(['id'=>['in',$ids]])->select();
        if(empty($list)){
            __error("数据已被删除");
        }

        foreach($list as &$val){
            if($table == 'bbfx_pintuan_goods'){
                $pintuan_order = Db::name("bbfx_pintuan_order")->where(['uniacid'=>UNIACID,'pintuan_goods_id'=>$val['id'],'status'=>0])->find();
                if(!empty($pintuan_order)){
                    __error("【{$val['title']}】已有用户正在参与拼团，不可删除");
                }
            }
            else if($table == 'bbfx_order'){
                $val['order_trade_no'] = \app\common\model\bbfxshop\Order::getOrderTradeNo($val['order_no']);
            }
        }
        unset($val);
        
        if($table == 'bbfx_agent_user'){
            $udata = ['agent_status'=>-1,'agent_level'=>0,'agent_province'=>'','agent_city'=>'','agent_area'=>'','agent_street'=>'','become_agent_time'=>0];
            $res = Db::name('bbfx_user')->where(['id'=>['in',$ids]])->update($udata);
        }
        else if($table == 'bbfx_fenxiao_user'){
            $udata = ['distributor_status'=>0,'is_distributor'=>0];
            $res = Db::name('bbfx_user')->where(['id'=>['in',$ids]])->update($udata);
        }
        else if($table == 'bbfx_dealer_user'){
            $udata = ['is_dealer'=>0];
            $res = Db::name('bbfx_user')->where(['id'=>['in',$ids]])->update($udata);
        }
      	else{
            $res = Db::name($table)->where(['id'=>['in',$ids]])->delete();
        }
      	if($res){
            $correlation_tables = [];
            if($table == 'bbfx_goods'){
                $correlation_tables = [['table'=>'bbfx_goods_spec','field'=>'goods_id'],['table'=>'bbfx_goods_spec_item','field'=>'goods_id'],['table'=>'bbfx_goods_spec_sku','field'=>'goods_id']];
            }
            else if($table == 'bbfx_order'){
                $correlation_tables = [['table'=>'bbfx_order_goods','field'=>'order_id']];
            }
            else if($table == 'bbfx_activity_list'){
                $correlation_tables = [['table'=>'bbfx_activity_baoming','field'=>'activity_id']];
            }
            else if($table == 'bbfx_agent_user'){
                $correlation_tables = [['table'=>'bbfx_agent_log','field'=>'user_id']];
            }
            else if($table == 'bbfx_category'){
                $correlation_tables = [['table'=>'bbfx_category','field'=>'pid']];
            }
            else if($table == 'bbfx_merchant'){
                $correlation_tables = [['table'=>'bbfx_store','field'=>'mid']];
            }
            else if($table == 'bbfx_queue_mode_user'){
                $correlation_tables = [['table'=>'bbfx_queue_mode_user_record','field'=>'pid']];
            }
            else if($table == 'bbfx_return_item'){
                $correlation_tables = [['table'=>'bbfx_return_log','field'=>'pid']];
            }
            else if($table == 'bbfx_scoreshop_order'){
                $correlation_tables = [['table'=>'bbfx_scoreshop_order_goods','field'=>'order_id']];
            }
            else if($table == 'bbfx_smaterial_category'){
                $correlation_tables = [['table'=>'bbfx_smaterial_category','field'=>'pid']];
            }
            else if($table == 'bbfx_sverify_product'){
                $correlation_tables = [['table'=>'bbfx_sverify_product_code','field'=>'product_id']];
            }
            else if($table == 'bbfx_workorder'){
                $correlation_tables = [['table'=>'bbfx_workorder_log','field'=>'pid'],['table'=>'bbfx_workorder_probe','field'=>'pid']];
            }
            else if($table == 'bbfx_user'){
                $correlation_tables = [
                    ['table'=>'bbfx_agent_log','field'=>'user_id'],
                    ['table'=>'bbfx_apopup_log','field'=>'user_id'],
                    ['table'=>'bbfx_cloud_warehouse_goods','field'=>'user_id'],
                    ['table'=>'bbfx_cloud_warehouse_stock_record','field'=>'user_id'],
                    ['table'=>'bbfx_contract_record','field'=>'user_id'],
                    ['table'=>'bbfx_cumulative_fanhuan_user','field'=>'user_id'],
                    ['table'=>'bbfx_dynamic_redpacket_sequence_item','field'=>'user_id'],
                    ['table'=>'bbfx_feedback','field'=>'user_id'],
                    ['table'=>'bbfx_fenxiao_abonus_item','field'=>'user_id'],
                    ['table'=>'bbfx_fenxiao_apply','field'=>'user_id'],
                    ['table'=>'bbfx_fenxiao_commission','field'=>'user_id'],
                    ['table'=>'bbfx_fenxiao_order','field'=>'user_id'],
                    ['table'=>'bbfx_fenxiao_upgrade_record','field'=>'user_id'],
                    ['table'=>'bbfx_member_card_order','field'=>'user_id'],
                    ['table'=>'bbfx_money_log','field'=>'user_id'],
                    ['table'=>'bbfx_order','field'=>'user_id'],
                    ['table'=>'bbfx_order_goods','field'=>'user_id'],
                    ['table'=>'bbfx_order_hexiao_record','field'=>'user_id'],
                    ['table'=>'bbfx_order_refund','field'=>'user_id'],
                    ['table'=>'bbfx_queue_mode_user','field'=>'user_id'],
                    ['table'=>'bbfx_recharge_order','field'=>'user_id'],
                    ['table'=>'bbfx_return_item','field'=>'user_id'],
                    ['table'=>'bbfx_return_log','field'=>'user_id'],
                    ['table'=>'bbfx_sabonus_part','field'=>'user_id'],
                    ['table'=>'bbfx_scoreshop_order','field'=>'user_id'],
                    ['table'=>'bbfx_scoreshop_order_goods','field'=>'user_id'],
                    ['table'=>'bbfx_scoreshop_order_refund','field'=>'user_id'],
                    ['table'=>'bbfx_short_video_comment','field'=>'user_id'],
                    ['table'=>'bbfx_short_video_collect','field'=>'user_id'],
                    ['table'=>'bbfx_short_video_comment_dianzan','field'=>'user_id'],
                    ['table'=>'bbfx_short_video_share','field'=>'user_id'],
                    ['table'=>'bbfx_user_address','field'=>'user_id'],
                    ['table'=>'bbfx_user_cart','field'=>'user_id'],
                    ['table'=>'bbfx_user_coupon','field'=>'user_id'],
                    ['table'=>'bbfx_withdrawal_log','field'=>'user_id'],
                    ['table'=>'bbfx_store_reservation','field'=>'user_id'],
                    ['table'=>'bbfx_deposit_release_order','field'=>'user_id'],
                    ['table'=>'bbfx_goods_comment','field'=>'user_id'],
                    ['table'=>'bbfx_signin_record','field'=>'user_id'],
                    ['table'=>'bbfx_comment_zan','field'=>'user_id'],
                    ['table'=>'bbfx_sconnection_upgrade_log','field'=>'user_id'],
                    ['table'=>'bbfx_notice','field'=>'user_id'],
                    ['table'=>'bbfx_notice_log','field'=>'user_id'],
                    ['table'=>'bbfx_sconnection_upgrade_order','field'=>'user_id'],
                    ['table'=>'bbfx_txabonus_log','field'=>'user_id'],
                    ['table'=>'bbfx_txabonus_user','field'=>'user_id'],
                    ['table'=>'bbfx_yajin_record','field'=>'user_id'],
                    ['table'=>'bbfx_yajin_refund_record','field'=>'user_id'],
                    ['table'=>'bbfx_qwen_chat','field'=>'user_id'],
                    ['table'=>'bbfx_shuziren_video','field'=>'user_id'],
                    ['table'=>'bbfx_shuziren_video_tpl','field'=>'user_id'],
                    ['table'=>'bbfx_shuziren_voice','field'=>'user_id'],
                    ['table'=>'bbfx_activity_baoming','field'=>'user_id'],
                    // ['table'=>'bbfx_activity_list','field'=>'pid'],
                    ['table'=>'bbfx_repurchase_jiandan_rermission','field'=>'user_id'],
                    ['table'=>'bbfx_repurchase_jiandan_rermission_log','field'=>'user_id'],
                    ['table'=>'bbfx_workorder_user','field'=>'user_id'],
                    ['table'=>'bbfx_luckywheel_zhiding','field'=>'user_id'],
                    ['table'=>'bbfx_luckywheel_lottery_record','field'=>'user_id'],
                    ['table'=>'bbfx_tongue_diagnosis_record','field'=>'user_id'],
                    ['table'=>'bbfx_pabonus_user','field'=>'user_id'],
                    ['table'=>'bbfx_goods_collection','field'=>'user_id'],
                    ['table'=>'bbfx_atransfer_user','field'=>'user_id'],
                    ['table'=>'bbfx_user_txaccount','field'=>'user_id'],
                    ['table'=>'bbfx_cumulative_fanhuan_log','field'=>'user_id'],
                    ['table'=>'bbfx_coupon_reward_record','field'=>'user_id'],
                    ['table'=>'bbfx_queue_award_user','field'=>'user_id'],
                    ['table'=>'bbfx_user_share_log','field'=>'user_id'],
                    ['table'=>'bbfx_cumulative_fanhuan_release_log','field'=>'user_id'],
                    ['table'=>'bbfx_goods_log','field'=>'user_id'],
                    ['table'=>'bbfx_user_log','field'=>'user_id'],
                    ['table'=>'bbfx_salequota_user_stock','field'=>'user_id'],
                    ['table'=>'bbfx_salequota_user_stock_log','field'=>'user_id'],
                    ['table'=>'bbfx_cashlottery_reward_record','field'=>'user_id'],
                    ['table'=>'bbfx_order_yuyue','field'=>'user_id'],
                    ['table'=>'bbfx_contribute_vadded_log','field'=>'user_id'],
                    ['table'=>'bbfx_contribute_vadded_exchange_log','field'=>'user_id'],
                    ['table'=>'bbfx_incentivead_view_log','field'=>'user_id'],
                ];
            }
            
            if(!empty($correlation_tables)){
                foreach($correlation_tables as &$val){
                    $item_list = Db::name($val['table'])->where([$val['field']=>['in',$ids]])->select();
                    $item_all = [];
                    foreach($item_list as $item){
                        if(empty($item_all[$item[$val['field']]])) $item_all[$item[$val['field']]] = [];
                        $item_all[$item[$val['field']]][] = $item;
                        if($table == 'bbfx_category'){
                            $child_item_list = Db::name($val['table'])->where([$val['field']=>$item['id']])->select();
                            foreach($child_item_list as $child_item){
                                $item_all[$item[$val['field']]][] = $child_item;
                            }
                        }
                    }
                    $val['data'] = $item_all;
                    Db::name($val['table'])->where([$val['field']=>['in',$ids]])->delete();
                }
                unset($val);
            }

            foreach($list as $val){
                $json = ['id'=>$val['id'],'table'=>$table,'data'=>$val];
                if($table == 'bbfx_agent_user'){
                    $json['table'] = 'bbfx_user';
                    $udata = ['id'=>$val['id'],'agent_status'=>$val['agent_status'],'agent_level'=>$val['agent_level'],'agent_province'=>$val['agent_province'],'agent_city'=>$val['agent_city'],'agent_area'=>$val['agent_area'],'agent_street'=>$val['agent_street'],'become_agent_time'=>$val['Become_agent_time']];
                    $json['data'] = $udata;
                }
                else if($table == 'bbfx_fenxiao_user'){
                    $json['table'] = 'bbfx_user';
                    $udata = ['id'=>$val['id'],'distributor_status'=>$val['distributor_status'],'is_distributor'=>$val['is_distributor']];
                    $json['data'] = $udata;
                }
                else if($table == 'bbfx_dealer_user'){
                    $json['table'] = 'bbfx_user';
                    $udata = ['id'=>$val['id'],'is_dealer'=>$val['is_dealer']];
                    $json['data'] = $udata;
                }
                if(!empty($correlation_tables)){
                    $correlation_tables_ok = [];
                    foreach($correlation_tables as $tabledata){
                        if(!empty($tabledata['data'][$val['id']])){
                            $correlation_tables_ok[] = $tabledata;
                        }
                    }
                    if(!empty($correlation_tables_ok)){
                        $json['correlation_tables'] = $correlation_tables_ok;
                    }
                }
                \app\admin\model\AdminLog::record("","",$json,$table);
            }

            if(in_array($table,['bbfx_fenxiao_level','bbfx_diypage'])){
                $this->clearCache();
            }

            foreach($list as $val){
                if($table == 'bbfx_serial_number'){
                    \app\common\model\bbfxshop\Goods::resetStock(UNIACID,$val['goods_id']);
                }
                else if($table == 'bbfx_scoreshop_serial_number'){
                    $goods_id = $val['goods_id'];
                    $goods_stock = Db::name("bbfx_scoreshop_serial_number")->where(['uniacid'=>UNIACID,'goods_id'=>$goods_id,'status'=>0])->count();
                    $goods_stock = intval($goods_stock);
                    Db::name("bbfx_scoreshop_goods")->where(['id'=>$goods_id])->update(['stock'=>$goods_stock]);
                }
                else if($table == 'bbfx_user'){
                    Db::name("bbfx_user")->where(['sup_uid'=>$val['id']])->update(['sup_uid'=>0]);
                }
                else if($table == 'bbfx_image_check_log'){
                    if($val['status'] == 2){
                        Db::name("attachment")->where(['id'=>$val['pid']])->delete();
                        $filePath = ROOT_PATH."public".$val['url'];
                        if(file_exists($filePath)){
                            unlink($filePath);
                        }
                    }
                }
            }
            
        	__success("删除成功");
        }
    	else{
        	__error("删除失败");
        }
    }

    /**
     * 对比新旧数据，返回被修改的字段及值
     * @param array $old 旧数据
     * @param array $new 新数据
     * @return array 被修改的数据 ['字段名'=>['old'=>'旧值','new'=>'新值'], ...]
     */
    protected function getChangedData($old, $new)
    {
        $changed = [];
        if(empty($old)) $old = [];
        foreach ($new as $key => $val) {
            // 只比较同时存在于新旧数组的字段
            if (array_key_exists($key, $old) && $old[$key] != $val) {
                $changed[$key] = $val;
            }
        }
        if(empty($changed['id']) && !empty($new['id'])){
            $changed['id'] = $new['id'];
        }
        if(empty($changed['user_id']) && !empty($new['user_id'])){
            $changed['user_id'] = $new['user_id'];
        }
        return $changed;
    }
}