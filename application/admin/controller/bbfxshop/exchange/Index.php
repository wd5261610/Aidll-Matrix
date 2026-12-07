<?php

namespace app\admin\controller\bbfxshop\exchange;

use app\admin\controller\bbfxshop\Base;
use app\common\model\bbfxshop\Exchange;
use think\Db;

/**
 * 交易所后台管理
 * 访问：/admin/bbfxshop/exchange/index/{action}
 */
class Index extends Base
{
    public $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new Exchange();
    }

    /**
     * 概览
     */
    public function index()
    {
        $cfg = Exchange::getConfig();
        $market = Exchange::ensureMarket();
        $price = round((float)$market['price'], 6);
        $openList = Db::name('bbfx_exchange_position')->where(['uniacid' => UNIACID, 'status' => 1])->select();
        $openMargin = 0;
        $openPnl = 0;
        foreach ($openList as $row) {
            $data = Exchange::calcPositionData($row, $price);
            $openMargin += (float)$data['margin'];
            $openPnl += (float)$data['unrealized_pnl'];
        }
        $todayStart = strtotime(date('Y-m-d') . ' 00:00:00');
        $stats = array_merge(Exchange::getMarketStats(UNIACID), [
            'accounts' => Db::name('bbfx_exchange_account')->where('uniacid', UNIACID)->where('quantity', '>', 0)->count(),
            'orders' => Db::name('bbfx_exchange_order')->where('uniacid', UNIACID)->count(),
            'transfers' => Db::name('bbfx_exchange_transfer')->where('uniacid', UNIACID)->count(),
            'strategies' => Db::name('bbfx_exchange_strategy')->where('uniacid', UNIACID)->count(),
            'open_positions' => count($openList),
            'position_margin' => round($openMargin, 2),
            'position_pnl' => round($openPnl, 2),
            'today_liquidations' => Db::name('bbfx_exchange_liquidation')->where('uniacid', UNIACID)->where('createtime', '>=', $todayStart)->count(),
        ]);
        __success('操作成功', [
            'config' => $cfg,
            'market' => $market,
            'stats' => $stats,
            'latest_daily' => Db::name('bbfx_exchange_daily')->where('uniacid', UNIACID)->order('day_date desc')->find(),
        ]);
    }

    /**
     * 配置读取
     */
    public function config()
    {
        $cfg = Exchange::getConfig();
        __success('操作成功', $cfg);
    }

    /**
     * 配置保存（各模块独立开关）
     */
    public function saveConfig()
    {
        $params = $this->param();
        try {
            $cfg = Exchange::saveConfig($params);
            __success('保存成功', $cfg);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 行情与今日指标
     */
    public function market()
    {
        Exchange::settleDue();
        __success('操作成功', [
            'market' => Exchange::ensureMarket(),
            'today' => Db::name('bbfx_exchange_daily')->where(['uniacid' => UNIACID, 'day_date' => date('Y-m-d')])->find(),
        ]);
    }

    /**
     * 手动执行自然日结算（补算缺失日期）
     */
    public function settle()
    {
        $ok = Exchange::settleDue();
        __success($ok ? '结算完成' : '结算未执行（可能正在结算或模块未开启）', [
            'market' => Exchange::ensureMarket(),
            'today' => Db::name('bbfx_exchange_daily')->where(['uniacid' => UNIACID, 'day_date' => date('Y-m-d')])->find(),
        ]);
    }

    /**
     * 手动资产拆分
     */
    public function split()
    {
        $ratio = intval($this->param('ratio/d'));
        try {
            $result = Exchange::manualSplit(UNIACID, $ratio);
            __success('拆分成功', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 买入订单
     */
    public function orders()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 20));
        $userId = intval($this->param('user_id/d'));
        $query = Db::name('bbfx_exchange_order')->where('uniacid', UNIACID);
        if ($userId > 0) {
            $query->where('user_id', $userId);
        }
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $this->withUser($list), 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 每日指标与指数
     */
    public function daily()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(365, max(1, intval($this->param('limit/d')) ?: 30));
        $query = Db::name('bbfx_exchange_daily')->where('uniacid', UNIACID);
        $total = $query->count();
        $list = $query->order('day_date desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 转出记录
     */
    public function transfers()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 20));
        $userId = intval($this->param('user_id/d'));
        $query = Db::name('bbfx_exchange_transfer')->where('uniacid', UNIACID);
        if ($userId > 0) {
            $query->where('user_id', $userId);
        }
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $this->withUser($list), 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 量化策略列表
     */
    public function strategies()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 20));
        $query = Db::name('bbfx_exchange_strategy')->where('uniacid', UNIACID);
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', ['list' => $this->withUser($list), 'total' => $total, 'page' => $page, 'limit' => $limit]);
    }

    /**
     * 策略启停
     */
    public function strategyStatus()
    {
        $id = intval($this->param('id/d'));
        $status = intval($this->param('status/d')) == 1 ? 1 : 0;
        $exists = Db::name('bbfx_exchange_strategy')->where(['id' => $id, 'uniacid' => UNIACID])->find();
        if (empty($exists)) {
            __error('策略不存在');
        }
        Db::name('bbfx_exchange_strategy')->where('id', $id)->update(['status' => $status, 'updatetime' => time()]);
        __success('操作成功');
    }

    /**
     * 策略删除
     */
    public function strategyDelete()
    {
        $id = intval($this->param('id/d'));
        $exists = Db::name('bbfx_exchange_strategy')->where(['id' => $id, 'uniacid' => UNIACID])->find();
        if (empty($exists)) {
            __error('策略不存在');
        }
        Db::name('bbfx_exchange_strategy')->where('id', $id)->delete();
        __success('删除成功');
    }

    /**
     * 持仓排行 Top50
     */
    public function holders()
    {
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 50));
        $list = Db::name('bbfx_exchange_account')->where('uniacid', UNIACID)->where('quantity', '>', 0)
            ->order('quantity desc')->limit($limit)->select();
        $price = round((float)Exchange::ensureMarket(UNIACID)['price'], 4);
        foreach ($list as &$row) {
            $qty = round((float)$row['quantity'], 4);
            $cost = round((float)$row['total_cost'], 2);
            $value = round($qty * $price, 2);
            $row['quantity'] = $qty;
            $row['total_cost'] = $cost;
            $row['avg_cost'] = $qty > 0 ? round($cost / $qty, 4) : 0;
            $row['market_value'] = $value;
            $row['profit'] = round($value - $cost, 2);
            $row['profit_percent'] = $cost > 0 ? round(($value - $cost) / $cost * 100, 2) : 0;
        }
        unset($row);
        $list = $this->withUser($list);
        __success('操作成功', ['list' => $list, 'price' => $price, 'total' => count($list)]);
    }

    /**
     * 补全历史K线数据（仅展示用，不修改当前价格和用户资产）
     */
    public function backfill()
    {
        $days = intval($this->param('days/d'));
        $days = $days > 0 ? min(365, $days) : 60;
        try {
            $result = Exchange::backfillDailyHistory(UNIACID, $days);
            __success('补全完成', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 杠杆持仓
     */
    public function positions()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 20));
        $status = trim((string)$this->param('status/s')) ?: 'all';
        $userId = intval($this->param('user_id/d'));
        $where = ['uniacid' => UNIACID];
        if ($status === 'open') {
            $where['status'] = 1;
        } elseif ($status === 'history') {
            $where['status'] = ['in', [0, 2]];
        } elseif ($status === 'liquidated') {
            $where['status'] = 2;
        } elseif ($status === 'closed') {
            $where['status'] = 0;
        }
        if ($userId > 0) {
            $where['user_id'] = $userId;
        }
        $total = Db::name('bbfx_exchange_position')->where($where)->count();
        $list = Db::name('bbfx_exchange_position')->where($where)->order('id desc')->page($page, $limit)->select();
        $market = Exchange::ensureMarket();
        $price = round((float)$market['price'], 6);
        foreach ($list as &$row) {
            $row = Exchange::calcPositionData($row, $price);
        }
        unset($row);
        $openAll = Db::name('bbfx_exchange_position')->where(['uniacid' => UNIACID, 'status' => 1])->select();
        $margin = 0;
        $pnl = 0;
        foreach ($openAll as $row) {
            $data = Exchange::calcPositionData($row, $price);
            $margin += (float)$data['margin'];
            $pnl += (float)$data['unrealized_pnl'];
        }
        __success('操作成功', [
            'list' => $this->withUser($list),
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'summary' => [
                'count' => count($openAll),
                'margin' => round($margin, 2),
                'unrealized_pnl' => round($pnl, 2),
            ],
        ]);
    }

    /**
     * 强平记录
     */
    public function liquidations()
    {
        $page = max(1, intval($this->param('page/d')));
        $limit = min(100, max(1, intval($this->param('limit/d')) ?: 20));
        $query = Db::name('bbfx_exchange_liquidation')->where('uniacid', UNIACID);
        $total = $query->count();
        $list = $query->order('id desc')->page($page, $limit)->select();
        __success('操作成功', [
            'list' => $this->withUser($list),
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    /**
     * 手动强制平仓
     */
    public function forceClose()
    {
        $id = intval($this->param('id/d'));
        try {
            $result = Exchange::closePosition(0, $id, 'liquidation', 0, UNIACID, true);
            __success('已强制平仓', $result);
        } catch (\Exception $e) {
            __error($e->getMessage());
        }
    }

    /**
     * 批量补充用户信息，避免 TP5.0 别名 join 兼容问题
     */
    protected function withUser($list)
    {
        if (empty($list)) {
            return $list;
        }
        $ids = [];
        foreach ($list as $row) {
            $ids[] = intval($row['user_id']);
        }
        $ids = array_values(array_unique($ids));
        $users = Db::name('bbfx_user')->where('id', 'in', $ids)->column('username,mobile,nickname', 'id');
        foreach ($list as &$row) {
            $user = isset($users[$row['user_id']]) ? $users[$row['user_id']] : [];
            $row['username'] = isset($user['username']) ? $user['username'] : '';
            $row['mobile'] = isset($user['mobile']) ? $user['mobile'] : '';
            $row['nickname'] = isset($user['nickname']) ? $user['nickname'] : '';
        }
        unset($row);
        return $list;
    }

    /**
     * 拆分记录
     */
    public function splits()
    {
        $list = Db::name('bbfx_exchange_split')->where('uniacid', UNIACID)->order('id desc')->limit(100)->select();
        __success('操作成功', ['list' => $list]);
    }

    /**
     * 插件内嵌页面：输出交易所管理台模板
     */
    public function page()
    {
        $file = APP_PATH . 'data/exchange_admin.html';
        if (!is_file($file)) {
            echo '交易所管理页模板不存在';
            exit;
        }
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo file_get_contents($file);
        exit;
    }
}
