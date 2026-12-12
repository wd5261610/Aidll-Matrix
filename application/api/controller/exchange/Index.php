<?php

namespace app\api\controller\exchange;

use app\api\controller\Base;
use app\common\model\bbfxshop\Exchange;
use think\Db;

/**
 * 类插件交易所 API
 * 路由：/api/exchange/index/{action}?i=1
 */
class Index extends Base
{
    public $model = null;

    // 无需登录：行情、指数、配置、拆分记录、定时结算
    protected $noNeedLogin = ['config', 'market', 'daily', 'index', 'splits', 'cron', 'kline', 'trades', 'tick'];
    protected $noNeedRight = ['*'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Exchange();
    }

    /**
     * 模块配置（隐藏定时密钥）
     */
    public function config()
    {
        $cfg = Exchange::getConfig();
        unset($cfg['cron_key'], $cfg['extend'], $cfg['extend_data']);
        __success('操作成功', $cfg);
    }

    /**
     * 行情与基础指标
     */
    public function market()
    {
        Exchange::settleDue();
        $view = Exchange::getMarketView();
        unset($view['config']['cron_key'], $view['config']['extend'], $view['config']['extend_data']);
        __success('操作成功', $view);
    }

    /**
     * 每日指数列表
     */
    public function daily()
    {
        Exchange::settleDue();
        $limit = intval($this->param('limit/d'));
        $list = Exchange::getDailyList(0, $limit > 0 ? $limit : 30);
        __success('操作成功', ['list' => $list]);
    }

    /**
     * 首页聚合：行情 + 指数 + 拆分 + 公告
     */
    public function index()
    {
        Exchange::settleDue();
        $view = Exchange::getMarketView();
        $cfg = $view['config'];
        unset($cfg['cron_key'], $cfg['extend'], $cfg['extend_data']);
        $daily = Exchange::getDailyList(0, 30);
        $splits = Db::name('bbfx_exchange_split')->where('uniacid', $this->uniacid)->order('id desc')->limit(10)->select();
        __success('操作成功', [
            'market' => $view['market'],
            'config' => $cfg,
            'latest_daily' => $view['latest_daily'],
            'change_percent' => $view['change_percent'],
            'stats' => Exchange::getMarketStats(),
            'daily' => $daily,
            'splits' => $splits,
        ]);
    }

    /**
     * K线：range=1d/1w/1m，limit 默认取配置
     */
    public function kline()
    {
        Exchange::settleDue();
        $range = trim((string)$this->param('range/s')) ?: '1d';
        $limit = intval($this->param('limit/d'));
        $list = Exchange::getKline(0, $range, $limit);
        __success('操作成功', ['range' => $range, 'list' => $list]);
    }

    /**
     * 自动行情浮动（每秒最多一次），供 H5 轮询
     * 推进行情与持仓结算需要 cron_key 或已登录用户，匿名请求只返回当前行情快照
     */
    public function tick()
    {
        $cfg = Exchange::getConfig();
        $key = trim((string)$this->param('key/s'));
        $authorized = (!empty($cfg['cron_key']) && !empty($key) && hash_equals($cfg['cron_key'], $key))
            || $this->auth->isLogin();
        if ($authorized) {
            $market = Exchange::tick();
            Exchange::settlePositions();
        } else {
            $market = Exchange::ensureMarket();
        }
        $price = round((float)$market['price'], 4);
        $open = round((float)$market['open_price'], 4);
        if ($open <= 0) {
            $open = $price;
        }
        $change = $open > 0 ? round((($price - $open) / $open) * 100, 4) : 0;
        __success('操作成功', [
            'price' => $price,
            'open' => $open,
            'high' => round((float)$market['high_price'], 4),
            'low' => round((float)$market['low_price'], 4),
            'change_percent' => $change,
            'day_date' => $market['day_date'],
            'tick_at' => intval($market['tick_at']),
        ]);
    }

    /**
     * 最近成交（买入/转出）
     */
    public function trades()
    {
        $limit = intval($this->param('limit/d'));
        $list = Exchange::getRecentTrades(0, $limit > 0 ? $limit : 20);
        __success('操作成功', ['list' => $list]);
    }

    /**
     * 拆分记录
     */
    public function splits()
    {
        $list = Db::name('bbfx_exchange_split')->where('uniacid', $this->uniacid)->order('id desc')->limit(50)->select();
        __success('操作成功', ['list' => $list]);
    }

    /**
     * 我的账户
     */
    public function account()
    {
        Exchange::settleDue();
        Exchange::settlePositions();
        $info = Exchange::getAccountInfo($this->user['id']);
        $info['config'] = Exchange::getConfig();
        $info['position'] = Exchange::getPositionSummary($this->user['id'], $this->uniacid);
        unset($info['config']['cron_key'], $info['config']['extend'], $info['config']['extend_data']);
        __success('操作成功', $info);
    }

    /**
     * 买入（复购金 / 贡献值）
     */
    public function buy()
    {
        Exchange::settleDue();
        $params = $this->param();
        try {
            $result = Exchange::buy($this->user['id'], [
                'qty' => isset($params['qty']) ? $params['qty'] : 0,
                'amount' => isset($params['amount']) ? $params['amount'] : 0,
                'pay_type' => isset($params['pay_type']) ? $params['pay_type'] : '',
            ]);
            __success('买入成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 资产转出到消费账户 / 积分账户
     */
    public function transfer()
    {
        Exchange::settleDue();
        $params = $this->param();
        try {
            $result = Exchange::transfer($this->user['id'], [
                'qty' => isset($params['qty']) ? $params['qty'] : 0,
                'target' => isset($params['target']) ? $params['target'] : '',
            ]);
            __success('转出成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 我的买入记录
     */
    public function orders()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(50, max(1, intval($this->param('limit/d')) ?: 10));
        $query = Db::name('bbfx_exchange_order')->where('uniacid', $this->uniacid)->where('user_id', $this->user['id']);
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 我的转出记录
     */
    public function transfers()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(50, max(1, intval($this->param('limit/d')) ?: 10));
        $query = Db::name('bbfx_exchange_transfer')->where('uniacid', $this->uniacid)->where('user_id', $this->user['id']);
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 我的量化策略
     */
    public function strategies()
    {
        $list = Db::name('bbfx_exchange_strategy')->where('uniacid', $this->uniacid)->where('user_id', $this->user['id'])
            ->order('id desc')->select();
        __success('操作成功', ['list' => $list]);
    }

    /**
     * 新增/编辑每日定投策略
     */
    public function saveStrategy()
    {
        $cfg = Exchange::getConfig();
        if ($cfg['status'] != 1 || $cfg['strategy_status'] != 1) {
            __error('量化策略模块未开启');
        }
        $params = $this->param();
        $id = intval(isset($params['id']) ? $params['id'] : 0);
        $amount = round(floatval(isset($params['amount']) ? $params['amount'] : 0), 2);
        $payType = isset($params['pay_type']) ? trim($params['pay_type']) : '';
        $status = isset($params['status']) ? intval($params['status']) : 1;
        if ($amount <= 0) {
            __error('请输入每期买入金额');
        }
        if ($payType == Exchange::PAY_REPURCHASE && $cfg['pay_repurchase_status'] != 1) {
            __error('复购金支付通道未开启');
        }
        if ($payType == Exchange::PAY_CONTRIBUTION && $cfg['pay_contribution_status'] != 1) {
            __error('贡献值支付通道未开启');
        }
        if ($payType == Exchange::PAY_BALANCE && $cfg['pay_balance_status'] != 1) {
            __error('消费余额支付通道未开启');
        }
        if ($payType == Exchange::PAY_SCORE && $cfg['pay_score_status'] != 1) {
            __error('积分支付通道未开启');
        }
        if (!in_array($payType, [Exchange::PAY_REPURCHASE, Exchange::PAY_CONTRIBUTION, Exchange::PAY_BALANCE, Exchange::PAY_SCORE])) {
            __error('请选择支付渠道');
        }
        $data = [
            'name' => trim(isset($params['name']) ? $params['name'] : '') ?: '每日定投',
            'type' => 'dca',
            'status' => $status == 1 ? 1 : 0,
            'amount' => $amount,
            'pay_type' => $payType,
            'updatetime' => time(),
        ];
        if ($id > 0) {
            $exists = Db::name('bbfx_exchange_strategy')->where(['id' => $id, 'user_id' => $this->user['id'], 'uniacid' => $this->uniacid])->find();
            if (empty($exists)) {
                __error('策略不存在');
            }
            Db::name('bbfx_exchange_strategy')->where('id', $id)->update($data);
        } else {
            $data['uniacid'] = $this->uniacid;
            $data['user_id'] = $this->user['id'];
            $data['total_count'] = 0;
            $data['total_amount'] = 0;
            $data['params'] = '';
            $data['createtime'] = time();
            $id = Db::name('bbfx_exchange_strategy')->insertGetId($data);
        }
        __success('保存成功', ['id' => $id]);
    }

    /**
     * 删除策略
     */
    public function deleteStrategy()
    {
        $id = intval($this->param('id/d'));
        if ($id <= 0) {
            __error('参数错误');
        }
        $exists = Db::name('bbfx_exchange_strategy')->where(['id' => $id, 'user_id' => $this->user['id'], 'uniacid' => $this->uniacid])->find();
        if (empty($exists)) {
            __error('策略不存在');
        }
        Db::name('bbfx_exchange_strategy')->where('id', $id)->delete();
        __success('删除成功');
    }

    /**
     * 我的杠杆仓位
     */
    public function positions()
    {
        Exchange::settleDue();
        Exchange::settlePositions();
        $status = trim((string)$this->param('status/s')) ?: 'open';
        $page = max(1, intval($this->param('page/d')));
        $limit = min(50, max(1, intval($this->param('limit/d')) ?: 20));
        $data = Exchange::getPositions($this->user['id'], $this->uniacid, $status, $page, $limit);
        __success('操作成功', $data);
    }

    /**
     * 开杠杆仓
     */
    public function openPosition()
    {
        Exchange::settleDue();
        $params = $this->param();
        try {
            $result = Exchange::openPosition($this->user['id'], [
                'side' => isset($params['side']) ? $params['side'] : Exchange::POS_LONG,
                'leverage' => isset($params['leverage']) ? $params['leverage'] : 0,
                'margin' => isset($params['margin']) ? $params['margin'] : 0,
                'pay_type' => isset($params['pay_type']) ? $params['pay_type'] : '',
                'tp_price' => isset($params['tp_price']) ? $params['tp_price'] : 0,
                'sl_price' => isset($params['sl_price']) ? $params['sl_price'] : 0,
            ], $this->uniacid);
            __success('开仓成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 平仓
     */
    public function closePosition()
    {
        $id = intval($this->param('id/d'));
        try {
            $result = Exchange::closePosition($this->user['id'], $id, 'user', 0, $this->uniacid);
            __success('平仓成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 修改止盈止损
     */
    public function updatePosition()
    {
        $id = intval($this->param('id/d'));
        $tp = floatval($this->param('tp_price/f'));
        $sl = floatval($this->param('sl_price/f'));
        try {
            $result = Exchange::updatePositionStrategy($this->user['id'], $id, $tp, $sl, $this->uniacid);
            __success('保存成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 自然日定时结算入口，可配置宝塔计划任务：
     * /api/exchange/index/cron?i=1&key=配置中的cron_key
     */
    public function cron()
    {
        $cfg = Exchange::getConfig();
        $key = trim((string)$this->param('key/s'));
        if (empty($cfg['cron_key']) || empty($key) || !hash_equals($cfg['cron_key'], $key)) {
            __error('密钥错误');
        }
        $ok = Exchange::settleDue();
        $closed = Exchange::settlePositions();
        __success($ok ? '结算完成' : '无需结算', [
            'market' => Exchange::ensureMarket(),
            'strategy_run' => $ok ? 1 : 0,
            'positions_closed' => $closed,
        ]);
    }
}
