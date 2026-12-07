<?php

namespace app\common\model\bbfxshop;

use think\Model;
use think\Db;

/**
 * 类插件交易所：单边上扬行情 + 资产拆分 + 量化策略 + 每日指数 + 买入/转出
 * 所有模块由 bbfx_exchange_config 独立开关，新增能力可通过 extend 字段扩展。
 */
class Exchange extends Model
{
    const PAY_REPURCHASE = 'repurchase_currency';
    const PAY_CONTRIBUTION = 'contribution_value';
    const PAY_BALANCE = 'balance';
    const PAY_SCORE = 'score';

    const ITEM_BUY = 71;       // 业务类型：交易所买入
    const ITEM_TRANSFER = 72;  // 业务类型：交易所转出
    const ITEM_STRATEGY = 73;  // 业务类型：交易所量化策略买入
    const ITEM_POSITION = 74;  // 业务类型：交易所杠杆开平仓

    const POS_LONG = 'long';
    const POS_SHORT = 'short';

    /**
     * 读取配置，不存在时自动初始化
     */
    public static function getConfig($uniacid = 0, $refresh = false)
    {
        static $cache = [];
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        if (!$refresh && isset($cache[$uniacid])) {
            return $cache[$uniacid];
        }
        $row = Db::name('bbfx_exchange_config')->where('uniacid', $uniacid)->find();
        if (empty($row)) {
            $now = time();
            $data = [
                'uniacid' => $uniacid,
                'status' => 1,
                'market_status' => 1,
                'split_status' => 1,
                'strategy_status' => 1,
                'fee_status' => 1,
                'pay_repurchase_status' => 1,
                'pay_contribution_status' => 1,
                'pay_balance_status' => 1,
                'pay_score_status' => 1,
                'transfer_status' => 1,
                'transfer_balance_status' => 1,
                'transfer_score_status' => 1,
                'display_name' => '平台积分',
                'quote_currency' => 'CNY',
                'intraday_amplitude' => 0.0200,
                'kline_days' => 30,
                'price_start' => 1.0000,
                'daily_growth_rate' => 0.0100,
                'split_threshold' => 10.0000,
                'split_ratio' => 10,
                'fee_rate' => 0.0500,
                'min_fee' => 0.0000,
                'rate_repurchase' => 2.0000,
                'rate_contribution' => 10.0000,
                'rate_balance' => 5.0000,
                'rate_score' => 1.0000,
                'min_buy_amount' => 1.00,
                'max_buy_amount' => 0.00,
                'transfer_fee_rate' => 0.0500,
                'transfer_min' => 0.0000,
                'transfer_max' => 0.0000,
                'transfer_daily_limit' => 0.0000,
                'quant_default_amount' => 10.00,
                'quant_min_balance' => 0.00,
                'leverage_status' => 1,
                'leverage_options' => '2,5,10,20',
                'position_fee_rate' => 0.0010,
                'maintenance_margin_rate' => 0.0050,
                'position_min_margin' => 10.0000,
                'position_max_margin' => 1000.0000,
                'liquidation_status' => 1,
                'auto_close_status' => 1,
                'cron_key' => md5($uniacid . 'exchange' . time()),
                'notice' => '',
                'extend' => '',
                'createtime' => $now,
                'updatetime' => $now,
            ];
            Db::name('bbfx_exchange_config')->insert($data);
            $row = Db::name('bbfx_exchange_config')->where('uniacid', $uniacid)->find();
        }
        foreach ([
            'status', 'market_status', 'split_status', 'strategy_status', 'fee_status',
            'pay_repurchase_status', 'pay_contribution_status', 'transfer_status',
            'transfer_balance_status', 'transfer_score_status', 'pay_balance_status', 'pay_score_status',
            'leverage_status', 'liquidation_status', 'auto_close_status',
        ] as $key) {
            $row[$key] = intval($row[$key]);
        }
        foreach ([
            'price_start', 'daily_growth_rate', 'split_threshold', 'fee_rate', 'min_fee',
            'min_buy_amount', 'max_buy_amount', 'transfer_fee_rate', 'transfer_min',
            'transfer_max', 'transfer_daily_limit', 'quant_default_amount', 'quant_min_balance',
            'intraday_amplitude', 'rate_repurchase', 'rate_contribution', 'rate_balance', 'rate_score',
            'position_fee_rate', 'maintenance_margin_rate', 'position_min_margin', 'position_max_margin',
        ] as $key) {
            $row[$key] = floatval($row[$key]);
        }
        $row['leverage_options'] = self::normalizeLeverageOptions(isset($row['leverage_options']) ? $row['leverage_options'] : '');
        $row['position_min_margin'] = max(0.01, $row['position_min_margin']);
        $row['position_max_margin'] = max($row['position_min_margin'], $row['position_max_margin']);
        $row['split_ratio'] = max(1, intval($row['split_ratio']));
        $row['kline_days'] = max(7, min(365, intval($row['kline_days'])));
        $row['display_name'] = trim((string)$row['display_name']) ?: '平台积分';
        $row['quote_currency'] = trim((string)$row['quote_currency']) ?: 'CNY';
        $row['extend_data'] = [];
        if (!empty($row['extend'])) {
            $tmp = json_decode($row['extend'], true);
            if (is_array($tmp)) {
                $row['extend_data'] = $tmp;
            }
        }
        $cache[$uniacid] = $row;
        return $row;
    }

    /**
     * 保存配置（只接受白名单字段）
     */
    public static function saveConfig($params, $uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $exists = Db::name('bbfx_exchange_config')->where('uniacid', $uniacid)->find();
        self::getConfig($uniacid); // 确保默认行存在
        if (empty($exists)) {
            $exists = Db::name('bbfx_exchange_config')->where('uniacid', $uniacid)->find();
        }

        $intFields = [
            'status', 'market_status', 'split_status', 'strategy_status', 'fee_status',
            'pay_repurchase_status', 'pay_contribution_status', 'transfer_status',
            'transfer_balance_status', 'transfer_score_status', 'pay_balance_status', 'pay_score_status', 'split_ratio', 'kline_days',
            'leverage_status', 'liquidation_status', 'auto_close_status',
        ];
        $floatFields = [
            'price_start', 'daily_growth_rate', 'split_threshold', 'fee_rate', 'min_fee',
            'min_buy_amount', 'max_buy_amount', 'transfer_fee_rate', 'transfer_min',
            'transfer_max', 'transfer_daily_limit', 'quant_default_amount', 'quant_min_balance',
            'intraday_amplitude', 'rate_repurchase', 'rate_contribution', 'rate_balance', 'rate_score',
            'position_fee_rate', 'maintenance_margin_rate', 'position_min_margin', 'position_max_margin',
        ];
        $data = ['updatetime' => time()];
        foreach ($intFields as $key) {
            if (isset($params[$key])) {
                $data[$key] = intval($params[$key]);
            }
        }
        foreach ($floatFields as $key) {
            if (isset($params[$key])) {
                $data[$key] = round(floatval($params[$key]), 4);
            }
        }
        foreach (['cron_key', 'notice', 'display_name', 'quote_currency', 'leverage_options'] as $key) {
            if (isset($params[$key])) {
                $data[$key] = trim((string)$params[$key]);
            }
        }
        if (isset($data['leverage_options'])) {
            $data['leverage_options'] = self::normalizeLeverageOptions($data['leverage_options']);
        }
        if (isset($data['display_name'])) {
            $data['display_name'] = mb_substr($data['display_name'], 0, 50, 'utf-8');
            if ($data['display_name'] === '') {
                $data['display_name'] = '平台积分';
            }
        }
        if (isset($data['quote_currency'])) {
            $data['quote_currency'] = mb_substr($data['quote_currency'], 0, 10, 'utf-8') ?: 'CNY';
        }
        if (isset($data['intraday_amplitude']) && ($data['intraday_amplitude'] < 0 || $data['intraday_amplitude'] > 0.5)) {
            throw new \Exception('日内振幅需在 0% ~ 50% 之间');
        }
        if (isset($data['kline_days']) && ($data['kline_days'] < 7 || $data['kline_days'] > 365)) {
            throw new \Exception('K线默认天数需在 7 ~ 365 之间');
        }
        if (isset($params['extend'])) {
            $data['extend'] = is_array($params['extend']) ? json_encode($params['extend'], JSON_UNESCAPED_UNICODE) : (string)$params['extend'];
        }

        if (!empty($data['daily_growth_rate']) && $data['daily_growth_rate'] < 0) {
            throw new \Exception('日涨幅不可为负数（仅支持单边上扬）');
        }
        if (isset($data['daily_growth_rate']) && $data['daily_growth_rate'] > 1) {
            throw new \Exception('日涨幅不能超过100%');
        }
        if (isset($data['split_ratio']) && $data['split_ratio'] < 1) {
            throw new \Exception('拆分倍数必须大于等于1');
        }
        if (isset($data['split_threshold']) && $data['split_threshold'] <= 0) {
            throw new \Exception('拆分触发价格必须大于0');
        }
        foreach (['rate_repurchase', 'rate_contribution', 'rate_balance', 'rate_score'] as $rateKey) {
            if (isset($data[$rateKey]) && $data[$rateKey] <= 0) {
                throw new \Exception('支付兑换比例必须大于0');
            }
        }
        if (isset($data['position_fee_rate']) && ($data['position_fee_rate'] < 0 || $data['position_fee_rate'] > 0.1)) {
            throw new \Exception('杠杆手续费率需在 0% ~ 10% 之间');
        }
        if (isset($data['maintenance_margin_rate']) && ($data['maintenance_margin_rate'] < 0 || $data['maintenance_margin_rate'] > 0.5)) {
            throw new \Exception('维持保证金率需在 0% ~ 50% 之间');
        }
        if (isset($data['position_min_margin']) && $data['position_min_margin'] <= 0) {
            throw new \Exception('最小开仓保证金必须大于0');
        }
        if (isset($data['position_max_margin']) && isset($data['position_min_margin']) && $data['position_max_margin'] < $data['position_min_margin']) {
            throw new \Exception('最大开仓保证金不能小于最小保证金');
        }

        Db::name('bbfx_exchange_config')->where('id', $exists['id'])->update($data);
        return self::getConfig($uniacid, true);
    }

    /**
     * 获取并初始化行情
     */
    public static function ensureMarket($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $market = Db::name('bbfx_exchange_market')->where('uniacid', $uniacid)->find();
        if (empty($market)) {
            $cfg = self::getConfig($uniacid);
            $price = round(max(0.0001, (float)$cfg['price_start']), 4);
            $now = time();
            Db::name('bbfx_exchange_market')->insert([
                'uniacid' => $uniacid,
                'price' => $price,
                'open_price' => $price,
                'high_price' => $price,
                'low_price' => $price,
                'total_supply' => 0,
                'total_turnover' => 0,
                'total_fee' => 0,
                'order_count' => 0,
                'split_count' => 0,
                'day_date' => date('Y-m-d'),
                'last_split_time' => 0,
                'updatetime' => $now,
            ]);
            $market = Db::name('bbfx_exchange_market')->where('uniacid', $uniacid)->find();
        }
        return $market;
    }

    /**
     * 每日结算：补齐缺失自然日，计算指数，触发拆分，执行量化策略
     * 幂等，可在定时任务或首次访问时调用
     */
    public static function settleDue($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1) {
            return false;
        }
        $lockName = 'exchange_settle_' . $uniacid;
        $lock = Db::query("SELECT GET_LOCK('" . $lockName . "', 0) AS l");
        if (empty($lock) || intval($lock[0]['l']) != 1) {
            return false;
        }
        try {
        $market = self::ensureMarket($uniacid);
        $today = date('Y-m-d');

        if (empty($market['day_date']) || $market['day_date'] == '1970-01-01') {
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->update(['day_date' => $today, 'updatetime' => time()]);
            $market['day_date'] = $today;
        }
        if (strtotime($market['day_date']) > strtotime($today)) {
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->update(['day_date' => $today, 'updatetime' => time()]);
            $market['day_date'] = $today;
        }

        $last = $market['day_date'];
        if (strtotime($last) < strtotime($today)) {
            $cursor = strtotime($last . ' +1 day');
            $guard = 0;
            while (date('Y-m-d', $cursor) <= $today && $guard < 3700) {
                $day = date('Y-m-d', $cursor);
                $market = self::settleOneDay($uniacid, $day, $market, $cfg);
                $cursor = strtotime($day . ' +1 day');
                $guard++;
            }
        }

        // 刷新当日指标（含当日已经发生的买入）
        $market = Db::name('bbfx_exchange_market')->where('uniacid', $uniacid)->find();
        self::upsertDaily($uniacid, $today, $market, $cfg);

        // 量化策略：每个自然日最多执行一次
        if ($cfg['strategy_status'] == 1) {
            self::runStrategies($uniacid);
        }
        return true;
        } finally {
            Db::query("SELECT RELEASE_LOCK('" . $lockName . "')");
        }
    }

    /**
     * 自动行情浮动：每秒最多执行一次，随机 ±0.0001 ~ ±0.0005
     * 无需人工操作，前端轮询 tick 即可
     */
    public static function tick($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1 || $cfg['market_status'] != 1) {
            return self::ensureMarket($uniacid);
        }
        $lockName = 'exchange_tick_' . $uniacid;
        $lock = Db::query("SELECT GET_LOCK('" . $lockName . "', 0) AS l");
        if (empty($lock) || intval($lock[0]['l']) != 1) {
            return self::ensureMarket($uniacid);
        }
        try {
            $market = Db::name('bbfx_exchange_market')->where('uniacid', $uniacid)->lock(true)->find();
            if (empty($market)) {
                return self::ensureMarket($uniacid);
            }
            $today = date('Y-m-d');
            if ($market['day_date'] != $today) {
                self::settleDue($uniacid);
                $market = Db::name('bbfx_exchange_market')->where('uniacid', $uniacid)->find();
                if (empty($market)) {
                    return self::ensureMarket($uniacid);
                }
            }
            $now = time();
            if (intval($market['tick_at']) >= $now) {
                return $market;
            }
            $price = round((float)$market['price'], 4);
            $baseline = round((float)$market['open_price'], 4);
            if ($baseline <= 0) {
                $baseline = round((float)$cfg['price_start'], 4) ?: 1.0000;
            }
            if ($price <= 0) {
                $price = $baseline;
            }
            // 价格围绕当日开盘价在 -0.1101 ~ +0.2415 元区间内波动
            $lower = round($baseline - 0.1101, 4);
            $upper = round($baseline + 0.2415, 4);
            if ($lower < 0.0001) {
                $lower = 0.0001;
            }
            if ($upper <= $lower) {
                $upper = round($lower + 0.0001, 4);
            }
            $center = ($lower + $upper) / 2;
            $half = max(0.0001, ($upper - $lower) / 2);
            $units = mt_rand(1, 5);
            $dir = mt_rand(0, 1) ? 1 : -1;
            $diff = $price - $center;
            if ($price <= $lower) {
                $dir = 1;
            } elseif ($price >= $upper) {
                $dir = -1;
            } else {
                // 偏离中心越远，往中间回拉的概率越高
                $ratio = $half > 0 ? $diff / $half : 0;
                $pUp = 0.5 - $ratio * 0.35;
                $dir = mt_rand(0, 99) < $pUp * 100 ? 1 : -1;
            }
            $newPrice = round($price + $dir * $units / 10000, 4);
            if ($newPrice < $lower) {
                $newPrice = $lower;
            }
            if ($newPrice > $upper) {
                $newPrice = $upper;
            }
            $high = max((float)$market['high_price'], $price, $newPrice);
            $low = min((float)$market['low_price'], $price, $newPrice);
            if ($high > $upper) {
                $high = $upper;
            }
            if ($low < $lower) {
                $low = $lower;
            }
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->update([
                'price' => $newPrice,
                'high_price' => $high,
                'low_price' => $low,
                'tick_at' => $now,
                'updatetime' => $now,
            ]);
            $market['price'] = $newPrice;
            $market['high_price'] = $high;
            $market['low_price'] = $low;
            $market['tick_at'] = $now;

            if ($market['day_date'] == $today) {
                $daily = Db::name('bbfx_exchange_daily')->where(['uniacid' => $uniacid, 'day_date' => $today])->find();
                if (empty($daily)) {
                    self::upsertDaily($uniacid, $today, $market, $cfg);
                } else {
                    $dHigh = max((float)$daily['high_price'], $high);
                    $dLow = min((float)$daily['low_price'], $low);
                    if ($dHigh > $upper) {
                        $dHigh = $upper;
                    }
                    if ($dLow < $lower) {
                        $dLow = $lower;
                    }
                    Db::name('bbfx_exchange_daily')->where('id', $daily['id'])->update([
                        'close_price' => $newPrice,
                        'high_price' => $dHigh,
                        'low_price' => $dLow,
                        'index_price' => round($newPrice * 1000, 4),
                        'updatetime' => $now,
                    ]);
                }
            }
            return $market;
        } finally {
            Db::query("SELECT RELEASE_LOCK('" . $lockName . "')");
        }
    }

    /**
     * 结算某一天：单边上扬、写每日指数、按阈值拆分
     */
    protected static function settleOneDay($uniacid, $day, $market, $cfg)
    {
        $open = round((float)$market['price'], 4);
        $rate = max(0, (float)$cfg['daily_growth_rate']);
        $close = $cfg['market_status'] == 1 ? round($open * (1 + $rate), 4) : $open;
        if ($close < 0.0001) {
            $close = 0.0001;
        }
        $high = max($open, $close);
        $low = min($open, $close);

        list($start, $end) = self::dayRange($day);
        $agg = self::orderAggregate($uniacid, $start, $end);
        $holders = self::holdersCount($uniacid);
        $supply = self::totalSupply($uniacid);

        $splitRatio = 1;
        $splitBefore = 0;
        $splitAfter = 0;
        $splitSupplyBefore = 0;
        $splitSupplyAfter = 0;
        $splitHolders = 0;

        // 资产拆分：价格达到阈值后数量放大、价格回落，总价值不变
        if ($cfg['split_status'] == 1 && $cfg['split_ratio'] > 1 && (float)$cfg['split_threshold'] > 0 && $close >= (float)$cfg['split_threshold']) {
            $splitRatio = $cfg['split_ratio'];
            $splitBefore = $close;
            $splitAfter = round($close / $splitRatio, 4);
            $splitSupplyBefore = $supply;
            $splitSupplyAfter = round($supply * $splitRatio, 4);
            $splitHolders = $holders;

            Db::name('bbfx_exchange_account')->where('uniacid', $uniacid)->where('quantity', '>', 0)
                ->update(['quantity' => Db::raw('quantity * ' . intval($splitRatio)), 'updatetime' => time()]);
            Db::name('bbfx_exchange_split')->insert([
                'uniacid' => $uniacid,
                'split_no' => 'SP' . date('YmdHis') . random(6, true),
                'before_price' => $splitBefore,
                'after_price' => $splitAfter,
                'ratio' => $splitRatio,
                'before_supply' => $splitSupplyBefore,
                'after_supply' => $splitSupplyAfter,
                'holders' => $splitHolders,
                'trigger_price' => $cfg['split_threshold'],
                'createtime' => time(),
            ]);
            $close = $splitAfter;
            $high = max($high, $splitBefore);
            $low = min($low, $splitAfter);
            $supply = $splitSupplyAfter;
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->update([
                'split_count' => Db::raw('split_count + 1'),
                'last_split_time' => time(),
            ]);
        }

        $now = time();
        $daily = [
            'uniacid' => $uniacid,
            'day_date' => $day,
            'open_price' => $open,
            'close_price' => $close,
            'high_price' => $high,
            'low_price' => $low,
            'volume' => $agg['volume'],
            'turnover' => $agg['turnover'],
            'fee_total' => $agg['fee'],
            'buy_users' => $agg['buy_users'],
            'holders' => $holders,
            'total_supply' => $supply,
            'index_price' => round($close * 1000, 4),
            'index_turnover' => round($agg['turnover'], 4),
            'index_holders' => $holders,
            'split_ratio' => $splitRatio,
            'createtime' => $now,
            'updatetime' => $now,
        ];
        $exists = Db::name('bbfx_exchange_daily')->where(['uniacid' => $uniacid, 'day_date' => $day])->find();
        if (empty($exists)) {
            Db::name('bbfx_exchange_daily')->insert($daily);
        } else {
            unset($daily['createtime']);
            Db::name('bbfx_exchange_daily')->where('id', $exists['id'])->update($daily);
        }

        Db::name('bbfx_exchange_market')->where('id', $market['id'])->update([
            'price' => $close,
            'open_price' => $open,
            'high_price' => $high,
            'low_price' => $low,
            'total_supply' => $supply,
            'day_date' => $day,
            'updatetime' => $now,
        ]);

        $market['price'] = $close;
        $market['open_price'] = $open;
        $market['high_price'] = $high;
        $market['low_price'] = $low;
        $market['total_supply'] = $supply;
        $market['day_date'] = $day;
        return $market;
    }

    /**
     * 刷新指定自然日的指标
     */
    public static function upsertDaily($uniacid, $day, $market = null, $cfg = null)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = $cfg ?: self::getConfig($uniacid);
        $market = $market ?: self::ensureMarket($uniacid);
        list($start, $end) = self::dayRange($day);
        $agg = self::orderAggregate($uniacid, $start, $end);
        $holders = self::holdersCount($uniacid);
        $supply = self::totalSupply($uniacid);
        $price = (float)$market['price'];
        $open = (float)$market['open_price'];
        if ($open <= 0) {
            $open = $price;
        }
        $high = max((float)$market['high_price'], $price, $open);
        $low = min((float)$market['low_price'], $price, $open);
        $now = time();
        $data = [
            'open_price' => $open,
            'close_price' => $price,
            'high_price' => $high,
            'low_price' => $low,
            'volume' => $agg['volume'],
            'turnover' => $agg['turnover'],
            'fee_total' => $agg['fee'],
            'buy_users' => $agg['buy_users'],
            'holders' => $holders,
            'total_supply' => $supply,
            'index_price' => round($price * 1000, 4),
            'index_turnover' => round($agg['turnover'], 4),
            'index_holders' => $holders,
            'updatetime' => $now,
        ];
        $exists = Db::name('bbfx_exchange_daily')->where(['uniacid' => $uniacid, 'day_date' => $day])->find();
        if (empty($exists)) {
            $data['uniacid'] = $uniacid;
            $data['day_date'] = $day;
            $data['split_ratio'] = 1;
            $data['createtime'] = $now;
            Db::name('bbfx_exchange_daily')->insert($data);
        } else {
            Db::name('bbfx_exchange_daily')->where('id', $exists['id'])->update($data);
        }
    }

    /**
     * 买入（复购金 / 贡献值）
     */
    public static function buy($userId, $params, $source = 'user', $strategyId = 0)
    {
        $uniacid = intval(defined('UNIACID') ? UNIACID : 1);
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1) {
            throw new \Exception('交易所未开启');
        }
        if ($cfg['market_status'] != 1) {
            throw new \Exception('交易行情模块未开启');
        }
        if ($source == 'strategy' && $cfg['strategy_status'] != 1) {
            throw new \Exception('量化策略模块未开启');
        }
        $market = self::ensureMarket($uniacid);
        $price = round((float)$market['price'], 4);
        if ($price <= 0) {
            throw new \Exception('当前价格异常');
        }

        $amount = round(floatval(isset($params['amount']) ? $params['amount'] : 0), 2);
        $qty = round(floatval(isset($params['qty']) ? $params['qty'] : 0), 4);
        if ($qty <= 0 && $amount > 0) {
            $qty = round($amount / $price, 4);
        }
        if ($qty <= 0) {
            throw new \Exception('请输入买入数量或金额');
        }
        $amount = round($qty * $price, 2);
        if ($amount < $cfg['min_buy_amount']) {
            throw new \Exception('最小买入金额为' . $cfg['min_buy_amount']);
        }
        if ($cfg['max_buy_amount'] > 0 && $amount > $cfg['max_buy_amount']) {
            throw new \Exception('最大买入金额为' . $cfg['max_buy_amount']);
        }

        $payType = isset($params['pay_type']) ? trim($params['pay_type']) : '';
        $rate = 1;
        if ($payType == self::PAY_REPURCHASE) {
            if ($cfg['pay_repurchase_status'] != 1) {
                throw new \Exception('复购金支付通道未开启');
            }
            $assetType = 4;
            $payText = '复购金';
            $rate = $cfg['rate_repurchase'];
        } elseif ($payType == self::PAY_CONTRIBUTION) {
            if ($cfg['pay_contribution_status'] != 1) {
                throw new \Exception('贡献值支付通道未开启');
            }
            $assetType = 8;
            $payText = '贡献值';
            $rate = $cfg['rate_contribution'];
        } elseif ($payType == self::PAY_BALANCE) {
            if ($cfg['pay_balance_status'] != 1) {
                throw new \Exception('消费余额支付通道未开启');
            }
            $assetType = 1;
            $payText = '消费余额';
            $rate = $cfg['rate_balance'];
        } elseif ($payType == self::PAY_SCORE) {
            if ($cfg['pay_score_status'] != 1) {
                throw new \Exception('积分支付通道未开启');
            }
            $assetType = 2;
            $payText = '积分';
            $rate = $cfg['rate_score'];
        } else {
            throw new \Exception('请选择支付渠道');
        }
        $rate = round((float)$rate, 4);
        if ($rate <= 0) {
            $rate = 1;
        }

        $fee = $cfg['fee_status'] == 1 ? round($amount * $cfg['fee_rate'], 2) : 0;
        if ($fee < $cfg['min_fee']) {
            $fee = round($cfg['min_fee'], 2);
        }
        $payAmount = round(($amount + $fee) / $rate, 2);
        if ($payAmount < 0.01) {
            $payAmount = 0.01;
        }
        $user = User::getInfo($userId);
        if (empty($user)) {
            throw new \Exception('用户不存在');
        }
        if ((float)$user[$payType] < $payAmount) {
            throw new \Exception($payText . '不足，需支付' . $payAmount);
        }

        $itemType = $source == 'strategy' ? self::ITEM_STRATEGY : self::ITEM_BUY;
        $remark = '交易所买入' . ($source == 'strategy' ? '(量化策略)' : '');
        $log = User::setUserMoney($userId, -$payAmount, $assetType, $itemType, $remark, [
            'exchange_qty' => $qty,
            'exchange_price' => $price,
            'exchange_fee' => $fee,
            'exchange_pay_rate' => $rate,
            'pay_type' => $payType,
        ]);
        if (empty($log)) {
            throw new \Exception($payText . '扣款失败，请稍后重试');
        }

        $orderNo = 'EX' . date('YmdHis') . random(6, true);
        try {
            $now = time();
            Db::name('bbfx_exchange_order')->insert([
                'uniacid' => $uniacid,
                'user_id' => $userId,
                'order_no' => $orderNo,
                'qty' => $qty,
                'price' => $price,
                'amount' => $amount,
                'fee' => $fee,
                'pay_type' => $payType,
                'pay_amount' => $payAmount,
                'source' => $source,
                'strategy_id' => intval($strategyId),
                'status' => 1,
                'remark' => $remark,
                'createtime' => $now,
                'updatetime' => $now,
            ]);

            $account = Db::name('bbfx_exchange_account')->where(['uniacid' => $uniacid, 'user_id' => $userId])->find();
            if (empty($account)) {
                Db::name('bbfx_exchange_account')->insert([
                    'uniacid' => $uniacid,
                    'user_id' => $userId,
                    'quantity' => $qty,
                    'total_cost' => $amount,
                    'total_amount' => $amount,
                    'total_fee' => $fee,
                    'last_price' => $price,
                    'createtime' => $now,
                    'updatetime' => $now,
                ]);
            } else {
                Db::name('bbfx_exchange_account')->where('id', $account['id'])->setInc('quantity', $qty);
                Db::name('bbfx_exchange_account')->where('id', $account['id'])->setInc('total_cost', $amount);
                Db::name('bbfx_exchange_account')->where('id', $account['id'])->setInc('total_amount', $amount);
                Db::name('bbfx_exchange_account')->where('id', $account['id'])->setInc('total_fee', $fee);
                Db::name('bbfx_exchange_account')->where('id', $account['id'])->update(['last_price' => $price, 'updatetime' => $now]);
            }

            Db::name('bbfx_exchange_market')->where('id', $market['id'])->setInc('total_supply', $qty);
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->setInc('total_turnover', $amount);
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->setInc('total_fee', $fee);
            Db::name('bbfx_exchange_market')->where('id', $market['id'])->setInc('order_count', 1);
            self::upsertDaily($uniacid, date('Y-m-d'));
        } catch (\Exception $e) {
            // 订单/资产写入失败，退回支付金额
            User::setUserMoney($userId, $payAmount, $assetType, $itemType, '交易所买入失败退回');
            throw new \Exception('买入失败：' . $e->getMessage());
        }

        return [
            'order_no' => $orderNo,
            'qty' => $qty,
            'price' => $price,
            'amount' => $amount,
            'fee' => $fee,
            'pay_amount' => $payAmount,
            'pay_type' => $payType,
            'pay_rate' => $rate,
        ];
    }

    /**
     * 资产转出：交易所资产 -> 消费账户(余额) / 积分账户
     */
    public static function transfer($userId, $params)
    {
        $uniacid = intval(defined('UNIACID') ? UNIACID : 1);
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1) {
            throw new \Exception('交易所未开启');
        }
        if ($cfg['transfer_status'] != 1) {
            throw new \Exception('提现/转出模块未开启');
        }
        $target = isset($params['target']) ? trim($params['target']) : '';
        if ($target == 'balance') {
            if ($cfg['transfer_balance_status'] != 1) {
                throw new \Exception('转出到消费账户未开启');
            }
            $assetType = 1;
            $targetText = '消费账户';
        } elseif ($target == 'score') {
            if ($cfg['transfer_score_status'] != 1) {
                throw new \Exception('转出到积分账户未开启');
            }
            $assetType = 2;
            $targetText = '积分账户';
        } else {
            throw new \Exception('请选择转出目标账户');
        }

        $qty = round(floatval(isset($params['qty']) ? $params['qty'] : 0), 4);
        if ($qty <= 0) {
            throw new \Exception('请输入转出数量');
        }
        if ($cfg['transfer_min'] > 0 && $qty < $cfg['transfer_min']) {
            throw new \Exception('最小转出数量为' . $cfg['transfer_min']);
        }
        if ($cfg['transfer_max'] > 0 && $qty > $cfg['transfer_max']) {
            throw new \Exception('最大转出数量为' . $cfg['transfer_max']);
        }
        list($start, $end) = self::dayRange(date('Y-m-d'));
        if ($cfg['transfer_daily_limit'] > 0) {
            $todayQty = Db::name('bbfx_exchange_transfer')->where('uniacid', $uniacid)->where('user_id', $userId)
                ->where('status', 1)->where('createtime', 'between', [$start, $end])->sum('qty');
            if ($todayQty + $qty > $cfg['transfer_daily_limit']) {
                throw new \Exception('超出单日转出上限');
            }
        }

        $market = self::ensureMarket($uniacid);
        $price = round((float)$market['price'], 4);
        $gross = round($qty * $price, 2);
        $fee = round($gross * $cfg['transfer_fee_rate'], 2);
        $net = round($gross - $fee, 2);
        if ($net <= 0) {
            throw new \Exception('转出金额过低');
        }

        $account = Db::name('bbfx_exchange_account')->where(['uniacid' => $uniacid, 'user_id' => $userId])->find();
        if (empty($account) || (float)$account['quantity'] < $qty) {
            throw new \Exception('交易所资产不足');
        }
        $dec = Db::name('bbfx_exchange_account')->where('id', $account['id'])->where('quantity', '>=', $qty)->setDec('quantity', $qty);
        if (empty($dec)) {
            throw new \Exception('交易所资产不足');
        }
        $add = User::setUserMoney($userId, $net, $assetType, self::ITEM_TRANSFER, '交易所转出到' . $targetText, [
            'exchange_qty' => $qty,
            'exchange_price' => $price,
            'exchange_fee' => $fee,
            'target' => $target,
        ]);
        if (empty($add)) {
            Db::name('bbfx_exchange_account')->where('id', $account['id'])->setInc('quantity', $qty);
            throw new \Exception('转出失败，请稍后重试');
        }

        $now = time();
        $transferNo = 'TX' . date('YmdHis') . random(6, true);
        Db::name('bbfx_exchange_transfer')->insert([
            'uniacid' => $uniacid,
            'user_id' => $userId,
            'transfer_no' => $transferNo,
            'target' => $target,
            'qty' => $qty,
            'price' => $price,
            'gross' => $gross,
            'fee' => $fee,
            'net' => $net,
            'status' => 1,
            'remark' => '转出到' . $targetText,
            'createtime' => $now,
        ]);
        Db::name('bbfx_exchange_account')->where('id', $account['id'])->update(['updatetime' => $now]);
        Db::name('bbfx_exchange_market')->where('id', $market['id'])->where('total_supply', '>=', $qty)->setDec('total_supply', $qty);
        self::upsertDaily($uniacid, date('Y-m-d'));

        return [
            'transfer_no' => $transferNo,
            'target' => $target,
            'qty' => $qty,
            'price' => $price,
            'gross' => $gross,
            'fee' => $fee,
            'net' => $net,
        ];
    }

    /**
     * 执行量化策略（每日定投）
     */
    public static function runStrategies($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1 || $cfg['strategy_status'] != 1) {
            return 0;
        }
        $today = date('Y-m-d');
        $list = Db::name('bbfx_exchange_strategy')->where('uniacid', $uniacid)->where('status', 1)
            ->where(function ($query) use ($today) {
                $query->whereNull('last_run_date')->whereOr('last_run_date', '<>', $today);
            })->select();
        $count = 0;
        foreach ($list as $item) {
            if ($item['type'] != 'dca') {
                continue;
            }
            $amount = round(floatval($item['amount']), 2);
            if ($amount <= 0) {
                continue;
            }
            $user = User::getInfo($item['user_id']);
            $payType = $item['pay_type'] ?: self::PAY_REPURCHASE;
            if (empty($user)) {
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->update([
                    'last_error' => '用户不存在', 'updatetime' => time(),
                ]);
                continue;
            }
            if ($cfg['quant_min_balance'] > 0 && (float)$user[$payType] < $cfg['quant_min_balance']) {
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->update([
                    'last_error' => '余额低于策略执行门槛', 'updatetime' => time(),
                ]);
                continue;
            }
            try {
                self::buy($item['user_id'], ['amount' => $amount, 'pay_type' => $payType], 'strategy', $item['id']);
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->update([
                    'last_run_date' => $today,
                    'last_error' => '',
                    'updatetime' => time(),
                ]);
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->setInc('total_count', 1);
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->setInc('total_amount', $amount);
                $count++;
            } catch (\Exception $e) {
                Db::name('bbfx_exchange_strategy')->where('id', $item['id'])->update([
                    'last_error' => mb_substr($e->getMessage(), 0, 200, 'utf-8'), 'updatetime' => time(),
                ]);
            }
        }
        return $count;
    }

    /**
     * 手动触发资产拆分（后台/运营）
     */
    public static function manualSplit($uniacid = 0, $ratio = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1) {
            throw new \Exception('交易所未开启');
        }
        if ($cfg['split_status'] != 1) {
            throw new \Exception('拆分模块未开启');
        }
        $ratio = intval($ratio);
        if ($ratio <= 0) {
            $ratio = $cfg['split_ratio'];
        }
        if ($ratio <= 1) {
            throw new \Exception('拆分倍数必须大于1');
        }
        $market = self::ensureMarket($uniacid);
        $before = round((float)$market['price'], 4);
        $after = round($before / $ratio, 4);
        if ($after < 0.0001) {
            throw new \Exception('拆分后价格过低');
        }
        $holders = self::holdersCount($uniacid);
        $supplyBefore = self::totalSupply($uniacid);
        $supplyAfter = round($supplyBefore * $ratio, 4);
        Db::name('bbfx_exchange_account')->where('uniacid', $uniacid)->where('quantity', '>', 0)
            ->update(['quantity' => Db::raw('quantity * ' . $ratio), 'updatetime' => time()]);
        Db::name('bbfx_exchange_split')->insert([
            'uniacid' => $uniacid,
            'split_no' => 'SP' . date('YmdHis') . random(6, true),
            'before_price' => $before,
            'after_price' => $after,
            'ratio' => $ratio,
            'before_supply' => $supplyBefore,
            'after_supply' => $supplyAfter,
            'holders' => $holders,
            'trigger_price' => $cfg['split_threshold'],
            'createtime' => time(),
        ]);
        Db::name('bbfx_exchange_market')->where('id', $market['id'])->update([
            'price' => $after,
            'low_price' => min((float)$market['low_price'], $after),
            'total_supply' => $supplyAfter,
            'split_count' => Db::raw('split_count + 1'),
            'last_split_time' => time(),
            'updatetime' => time(),
        ]);
        $market['price'] = $after;
        $market['total_supply'] = $supplyAfter;
        self::upsertDaily($uniacid, date('Y-m-d'), $market, $cfg);
        Db::name('bbfx_exchange_daily')->where(['uniacid' => $uniacid, 'day_date' => date('Y-m-d')])
            ->update(['split_ratio' => $ratio, 'close_price' => $after, 'index_price' => round($after * 1000, 4)]);
        return ['before_price' => $before, 'after_price' => $after, 'ratio' => $ratio];
    }

    /**
     * 用户交易所账户（含市值）
     */
    public static function getAccountInfo($userId, $uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $market = self::ensureMarket($uniacid);
        $account = Db::name('bbfx_exchange_account')->where(['uniacid' => $uniacid, 'user_id' => $userId])->find();
        $user = User::getInfo($userId);
        $qty = !empty($account) ? (float)$account['quantity'] : 0;
        $price = (float)$market['price'];
        return [
            'account' => [
                'quantity' => $qty,
                'total_cost' => !empty($account) ? (float)$account['total_cost'] : 0,
                'total_amount' => !empty($account) ? (float)$account['total_amount'] : 0,
                'total_fee' => !empty($account) ? (float)$account['total_fee'] : 0,
                'last_price' => !empty($account) ? (float)$account['last_price'] : 0,
                'market_value' => round($qty * $price, 2),
            ],
            'wallet' => [
                'repurchase_currency' => !empty($user) ? (float)$user['repurchase_currency'] : 0,
                'contribution_value' => !empty($user) ? (float)$user['contribution_value'] : 0,
                'balance' => !empty($user) ? (float)$user['balance'] : 0,
                'score' => !empty($user) ? (float)$user['score'] : 0,
            ],
            'market' => $market,
        ];
    }

    /**
     * 每日指数列表
     */
    public static function getDailyList($uniacid = 0, $limit = 30)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $limit = max(1, min(365, intval($limit)));
        return Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)->order('day_date desc')->limit($limit)->select();
    }

    /**
     * 行情概览
     */
    public static function getMarketView($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $market = self::ensureMarket($uniacid);
        $cfg = self::getConfig($uniacid);
        $latest = Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)->order('day_date desc')->find();
        $yesterday = Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)->order('day_date desc')->limit(1, 1)->find();
        $change = 0;
        if (!empty($latest) && !empty($yesterday) && (float)$yesterday['close_price'] > 0) {
            $change = round((($latest['close_price'] - $yesterday['close_price']) / $yesterday['close_price']) * 100, 4);
        }
        return [
            'market' => $market,
            'config' => $cfg,
            'latest_daily' => $latest,
            'change_percent' => $change,
        ];
    }

    /**
     * K线数据：日/周/月，按配置振幅扩展影线，返回按时间升序
     */
    public static function getKline($uniacid = 0, $range = '1d', $limit = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        $range = in_array($range, ['1d', '1w', '1m']) ? $range : '1d';
        $limit = intval($limit) ?: intval($cfg['kline_days']);
        $limit = max(7, min(365, $limit));
        $fetch = $range === '1d' ? $limit : ($range === '1w' ? $limit * 7 + 7 : $limit * 31 + 31);
        $fetch = min(1500, $fetch);
        $rows = Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)
            ->order('day_date desc')->limit($fetch)->select();
        $rows = array_reverse($rows);
        $amp = max(0, min(0.5, (float)$cfg['intraday_amplitude']));

        $daily = [];
        foreach ($rows as $row) {
            $open = round((float)$row['open_price'], 4);
            $close = round((float)$row['close_price'], 4);
            $high = round((float)$row['high_price'], 4);
            $low = round((float)$row['low_price'], 4);
            if ($open <= 0) {
                $open = $close;
            }
            if ($close <= 0) {
                $close = $open;
            }
            $high = max($high, $open, $close);
            $low = min($low, $open, $close);
            list($high, $low) = self::applyAmplitude($open, $close, $high, $low, $amp, abs(crc32($row['day_date'])));
            $daily[] = [
                'date' => $row['day_date'],
                'open' => $open,
                'high' => $high,
                'low' => max(0.0001, $low),
                'close' => $close,
                'volume' => round((float)$row['volume'], 4),
                'turnover' => round((float)$row['turnover'], 2),
            ];
        }
        if ($range === '1d') {
            return array_slice($daily, -$limit);
        }

        $groups = [];
        foreach ($daily as $item) {
            $ts = strtotime($item['date']);
            $key = $range === '1w' ? date('o-W', $ts) : date('Y-m', $ts);
            if (!isset($groups[$key])) {
                $groups[$key] = $item;
                $groups[$key]['volume'] = $item['volume'];
                $groups[$key]['turnover'] = $item['turnover'];
                continue;
            }
            $groups[$key]['high'] = max($groups[$key]['high'], $item['high']);
            $groups[$key]['low'] = min($groups[$key]['low'], $item['low']);
            $groups[$key]['close'] = $item['close'];
            $groups[$key]['volume'] = round($groups[$key]['volume'] + $item['volume'], 4);
            $groups[$key]['turnover'] = round($groups[$key]['turnover'] + $item['turnover'], 2);
        }
        return array_slice(array_values($groups), -$limit);
    }

    /**
     * 行情统计：今日成交、涨跌、持仓、市值、策略等
     */
    public static function getMarketStats($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $market = self::ensureMarket($uniacid);
        $cfg = self::getConfig($uniacid);
        list($start, $end) = self::dayRange(date('Y-m-d'));
        $today = self::orderAggregate($uniacid, $start, $end);
        $holders = self::holdersCount($uniacid);
        $supply = self::totalSupply($uniacid);
        $price = round((float)$market['price'], 4);
        $open = round((float)$market['open_price'], 4);
        if ($open <= 0) {
            $open = $price;
        }
        $change = $open > 0 ? round((($price - $open) / $open) * 100, 4) : 0;

        $transfer = Db::name('bbfx_exchange_transfer')->where('uniacid', $uniacid)->where('status', 1)
            ->where('createtime', 'between', [$start, $end])
            ->field('sum(qty) as qty,sum(gross) as gross,count(*) as cnt')->find();
        $todayTransferQty = round(floatval(isset($transfer['qty']) ? $transfer['qty'] : 0), 4);
        $todayTransferGross = round(floatval(isset($transfer['gross']) ? $transfer['gross'] : 0), 2);
        $todayTransferCount = intval(isset($transfer['cnt']) ? $transfer['cnt'] : 0);

        $todayOrders = Db::name('bbfx_exchange_order')->where('uniacid', $uniacid)->where('status', 1)
            ->where('createtime', 'between', [$start, $end])->count();
        $active = Db::name('bbfx_exchange_strategy')->where('uniacid', $uniacid)->where('status', 1)->count();
        $pending = Db::name('bbfx_exchange_strategy')->where('uniacid', $uniacid)->where('status', 1)
            ->where(function ($query) {
                $today = date('Y-m-d');
                $query->whereNull('last_run_date')->whereOr('last_run_date', '<>', $today);
            })->count();

        return [
            'price' => $price,
            'quote_currency' => $cfg['quote_currency'],
            'display_name' => $cfg['display_name'],
            'open' => $open,
            'high' => round((float)$market['high_price'], 4),
            'low' => round((float)$market['low_price'], 4),
            'change_percent' => $change,
            'today_volume' => $today['volume'],
            'today_turnover' => $today['turnover'],
            'today_fee' => $today['fee'],
            'today_buy_users' => $today['buy_users'],
            'today_orders' => $todayOrders,
            'today_transfer_qty' => $todayTransferQty,
            'today_transfer_gross' => $todayTransferGross,
            'today_transfer_count' => $todayTransferCount,
            'holders' => $holders,
            'total_supply' => $supply,
            'market_value' => round($supply * $price, 2),
            'active_strategies' => $active,
            'pending_strategies' => $pending,
            'total_turnover' => round((float)$market['total_turnover'], 2),
            'total_fee' => round((float)$market['total_fee'], 2),
            'order_count' => intval($market['order_count']),
            'split_count' => intval($market['split_count']),
        ];
    }

    /**
     * 最近成交：买入订单 + 转出（卖出）合并，用户名脱敏
     */
    public static function getRecentTrades($uniacid = 0, $limit = 20)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $limit = max(5, min(50, intval($limit) ?: 20));
        $orders = Db::name('bbfx_exchange_order')->where('uniacid', $uniacid)->where('status', 1)
            ->order('id desc')->limit($limit)->field('user_id,qty,price,amount,createtime')->select();
        $transfers = Db::name('bbfx_exchange_transfer')->where('uniacid', $uniacid)->where('status', 1)
            ->order('id desc')->limit($limit)->field('user_id,qty,price,gross,createtime')->select();

        $ids = [];
        foreach ($orders as $row) {
            $ids[] = intval($row['user_id']);
        }
        foreach ($transfers as $row) {
            $ids[] = intval($row['user_id']);
        }
        $ids = array_values(array_unique($ids));
        $users = empty($ids) ? [] : Db::name('bbfx_user')->where('id', 'in', $ids)
            ->column('username,mobile,nickname', 'id');

        $list = [];
        foreach ($orders as $row) {
            $list[] = [
                'side' => 'buy',
                'price' => round((float)$row['price'], 4),
                'qty' => round((float)$row['qty'], 4),
                'amount' => round((float)$row['amount'], 2),
                'createtime' => intval($row['createtime']),
                'user' => self::maskUser(isset($users[$row['user_id']]) ? $users[$row['user_id']] : [], $row['user_id']),
            ];
        }
        foreach ($transfers as $row) {
            $list[] = [
                'side' => 'sell',
                'price' => round((float)$row['price'], 4),
                'qty' => round((float)$row['qty'], 4),
                'amount' => round((float)$row['gross'], 2),
                'createtime' => intval($row['createtime']),
                'user' => self::maskUser(isset($users[$row['user_id']]) ? $users[$row['user_id']] : [], $row['user_id']),
            ];
        }
        usort($list, function ($a, $b) {
            return $b['createtime'] - $a['createtime'];
        });
        return array_slice($list, 0, $limit);
    }

    /**
     * 补全历史K线：从现有最早一天向前按日涨幅倒推，跳过已有日期
     * 仅写 daily 展示数据，不修改市场当前价与用户资产
     */
    public static function backfillDailyHistory($uniacid = 0, $days = 60)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $days = max(1, min(365, intval($days) ?: 60));
        $cfg = self::getConfig($uniacid);
        $market = self::ensureMarket($uniacid);

        $earliest = Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)->order('day_date asc')->find();
        if (empty($earliest)) {
            $earliest = [
                'day_date' => date('Y-m-d'),
                'open_price' => round((float)$market['price'], 4) ?: 1.0000,
            ];
        }
        $baseDate = $earliest['day_date'];
        $nextOpen = round((float)$earliest['open_price'], 4);
        if ($nextOpen <= 0) {
            $nextOpen = round((float)$market['price'], 4) ?: 1.0000;
        }
        $growth = $cfg['market_status'] == 1 ? max(0, (float)$cfg['daily_growth_rate']) : 0;
        $amp = max(0, min(0.5, (float)$cfg['intraday_amplitude']));
        $supply = self::totalSupply($uniacid);
        $holders = self::holdersCount($uniacid);
        $now = time();

        $made = [];
        for ($i = 1; $i <= $days; $i++) {
            $day = date('Y-m-d', strtotime($baseDate . ' -' . $i . ' day'));
            $close = $nextOpen;
            $open = $growth > 0 ? round($close / (1 + $growth), 4) : $close;
            if ($open < 0.0001) {
                $open = 0.0001;
            }
            $high = max($open, $close);
            $low = min($open, $close);
            $seed = abs(crc32($day));
            list($high, $low) = self::applyAmplitude($open, $close, $high, $low, $amp, $seed);
            $volume = round(200 + ($seed % 1800) + (($seed % 100) / 100), 4);
            $turnover = round($volume * (($high + $low) / 2), 2);
            $made[$day] = [
                'uniacid' => $uniacid,
                'day_date' => $day,
                'open_price' => $open,
                'close_price' => $close,
                'high_price' => $high,
                'low_price' => max(0.0001, $low),
                'volume' => $volume,
                'turnover' => $turnover,
                'fee_total' => round($turnover * (float)$cfg['fee_rate'], 2),
                'buy_users' => 1 + ($seed % 9),
                'holders' => $holders,
                'total_supply' => $supply,
                'index_price' => round($close * 1000, 4),
                'index_turnover' => round($turnover, 4),
                'index_holders' => $holders,
                'split_ratio' => 1,
                'createtime' => $now,
                'updatetime' => $now,
            ];
            $nextOpen = $open;
        }

        $dates = array_keys($made);
        $exists = Db::name('bbfx_exchange_daily')->where('uniacid', $uniacid)->where('day_date', 'in', $dates)
            ->column('day_date');
        $exists = array_flip($exists);
        $rows = [];
        foreach ($made as $day => $row) {
            if (isset($exists[$day])) {
                continue;
            }
            $rows[] = $row;
        }
        if (!empty($rows)) {
            Db::name('bbfx_exchange_daily')->insertAll($rows);
        }
        $allDates = array_keys($made);
        sort($allDates);
        return [
            'inserted' => count($rows),
            'skipped' => count($made) - count($rows),
            'start' => $allDates ? $allDates[0] : '',
            'end' => $allDates ? $allDates[count($allDates) - 1] : '',
        ];
    }

    /**
     * 按配置振幅扩展影线（确定性，同一天结果一致）
     */
    protected static function applyAmplitude($open, $close, $high, $low, $amp, $seed)
    {
        if ($amp <= 0) {
            return [$high, $low];
        }
        $h1 = ($seed % 997) / 997;
        $h2 = (intdiv(intval($seed), 997) % 991) / 991;
        $high = max($high, round(max($open, $close) * (1 + $amp * (0.15 + 0.55 * $h1)), 4));
        $low = min($low, round(min($open, $close) * (1 - $amp * (0.15 + 0.55 * $h2)), 4));
        return [$high, $low];
    }

    /**
     * 用户名脱敏
     */
    protected static function maskUser($user, $userId)
    {
        $mobile = isset($user['mobile']) ? trim((string)$user['mobile']) : '';
        if (preg_match('/^1\d{10}$/', $mobile)) {
            return substr($mobile, 0, 3) . '****' . substr($mobile, -4);
        }
        $name = '';
        foreach (['nickname', 'username'] as $key) {
            if (isset($user[$key]) && trim((string)$user[$key]) !== '') {
                $name = trim((string)$user[$key]);
                break;
            }
        }
        if ($name === '') {
            return '用户' . intval($userId);
        }
        $len = mb_strlen($name, 'utf-8');
        if ($len <= 2) {
            return mb_substr($name, 0, 1, 'utf-8') . '**';
        }
        return mb_substr($name, 0, 1, 'utf-8') . '**' . mb_substr($name, -1, 1, 'utf-8');
    }

    protected static function orderAggregate($uniacid, $start, $end)
    {
        $row = Db::name('bbfx_exchange_order')->where('uniacid', $uniacid)->where('status', 1)
            ->where('createtime', 'between', [$start, $end])
            ->field('sum(qty) as volume,sum(amount) as turnover,sum(fee) as fee,count(distinct user_id) as buy_users')
            ->find();
        return [
            'volume' => round(floatval(isset($row['volume']) ? $row['volume'] : 0), 4),
            'turnover' => round(floatval(isset($row['turnover']) ? $row['turnover'] : 0), 2),
            'fee' => round(floatval(isset($row['fee']) ? $row['fee'] : 0), 2),
            'buy_users' => intval(isset($row['buy_users']) ? $row['buy_users'] : 0),
        ];
    }

    protected static function holdersCount($uniacid)
    {
        return Db::name('bbfx_exchange_account')->where('uniacid', $uniacid)->where('quantity', '>', 0)->count();
    }

    protected static function totalSupply($uniacid)
    {
        return round((float)Db::name('bbfx_exchange_account')->where('uniacid', $uniacid)->sum('quantity'), 4);
    }

    protected static function dayRange($day)
    {
        $start = strtotime($day . ' 00:00:00');
        return [$start, $start + 86399];
    }

    /**
     * 标准化杠杆倍数配置
     */
    public static function normalizeLeverageOptions($raw)
    {
        $raw = str_replace([',', '，', ' ', '|', '/'], ',', (string)$raw);
        $list = [];
        foreach (explode(',', $raw) as $item) {
            $v = intval($item);
            if ($v >= 1 && $v <= 125) {
                $list[] = $v;
            }
        }
        $list = array_values(array_unique($list));
        sort($list);
        if (empty($list)) {
            $list = [2, 5, 10, 20];
        }
        return implode(',', $list);
    }

    /**
     * 解析杠杆倍数列表
     */
    public static function getLeverageOptions($cfg)
    {
        $list = [];
        $raw = isset($cfg['leverage_options']) ? $cfg['leverage_options'] : '';
        foreach (explode(',', $raw) as $item) {
            $v = intval($item);
            if ($v >= 1 && $v <= 125) {
                $list[] = $v;
            }
        }
        $list = array_values(array_unique($list));
        sort($list);
        return empty($list) ? [2, 5, 10, 20] : $list;
    }

    /**
     * 支付渠道元数据：资产类型、名称、兑换比例
     */
    public static function payMeta($payType, $cfg = null)
    {
        $cfg = $cfg ? $cfg : self::getConfig();
        if ($payType == self::PAY_REPURCHASE) {
            if ($cfg['pay_repurchase_status'] != 1) {
                throw new \Exception('复购金支付通道未开启');
            }
            return ['asset' => 4, 'text' => '复购金', 'rate' => max(0.0001, (float)$cfg['rate_repurchase'])];
        }
        if ($payType == self::PAY_CONTRIBUTION) {
            if ($cfg['pay_contribution_status'] != 1) {
                throw new \Exception('贡献值支付通道未开启');
            }
            return ['asset' => 8, 'text' => '贡献值', 'rate' => max(0.0001, (float)$cfg['rate_contribution'])];
        }
        if ($payType == self::PAY_BALANCE) {
            if ($cfg['pay_balance_status'] != 1) {
                throw new \Exception('消费余额支付通道未开启');
            }
            return ['asset' => 1, 'text' => '消费余额', 'rate' => max(0.0001, (float)$cfg['rate_balance'])];
        }
        if ($payType == self::PAY_SCORE) {
            if ($cfg['pay_score_status'] != 1) {
                throw new \Exception('积分支付通道未开启');
            }
            return ['asset' => 2, 'text' => '积分', 'rate' => max(0.0001, (float)$cfg['rate_score'])];
        }
        throw new \Exception('请选择支付渠道');
    }

    /**
     * 支付渠道对应的资产类型（平仓退款不校验通道开关）
     */
    public static function payAssetType($payType)
    {
        if ($payType == self::PAY_SCORE) {
            return 2;
        }
        if ($payType == self::PAY_REPURCHASE) {
            return 4;
        }
        if ($payType == self::PAY_CONTRIBUTION) {
            return 8;
        }
        return 1;
    }

    /**
     * 计算强平价
     */
    public static function calcLiquidationPrice($side, $leverage, $openPrice, $mmr)
    {
        $leverage = max(1, (float)$leverage);
        $openPrice = max(0.000001, (float)$openPrice);
        $mmr = max(0, min(0.5, (float)$mmr));
        if ($side == self::POS_SHORT) {
            $price = $openPrice * (1 + 1 / $leverage - $mmr);
        } else {
            $price = $openPrice * (1 - 1 / $leverage + $mmr);
        }
        return round(max(0.000001, $price), 6);
    }

    /**
     * 计算仓位实时盈亏、ROE、强平距离
     */
    public static function calcPositionData($pos, $price = 0)
    {
        $price = $price > 0 ? (float)$price : (float)$pos['mark_price'];
        $open = (float)$pos['open_price'];
        $qty = (float)$pos['qty'];
        $margin = (float)$pos['margin'];
        $pnl = $pos['side'] == self::POS_SHORT ? ($open - $price) * $qty : ($price - $open) * $qty;
        $liq = (float)$pos['liquidation_price'];
        $distance = 0;
        if ($price > 0) {
            $distance = $pos['side'] == self::POS_SHORT ? ($liq - $price) / $price * 100 : ($price - $liq) / $price * 100;
        }
        foreach ([
            'leverage', 'margin', 'pay_rate', 'pay_amount', 'open_fee', 'qty', 'notional',
            'open_price', 'mark_price', 'liquidation_price', 'tp_price', 'sl_price',
            'close_price', 'close_fee', 'realized_pnl', 'notional_current',
        ] as $key) {
            if (isset($pos[$key])) {
                $pos[$key] = floatval($pos[$key]);
            }
        }
        $pos['mark_price'] = round($price, 6);
        $pos['unrealized_pnl'] = round($pnl, 2);
        $pos['roe'] = $margin > 0 ? round($pnl / $margin * 100, 2) : 0;
        $pos['liq_distance'] = round($distance, 2);
        $pos['notional_current'] = round($qty * $price, 2);
        $pos['status'] = intval($pos['status']);
        return $pos;
    }

    /**
     * 开杠杆仓
     */
    public static function openPosition($userId, $params, $uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1 || $cfg['leverage_status'] != 1) {
            throw new \Exception('杠杆交易未开启');
        }
        $market = self::ensureMarket($uniacid);
        $price = round(max(0.000001, (float)$market['price']), 6);

        $side = isset($params['side']) && $params['side'] == self::POS_SHORT ? self::POS_SHORT : self::POS_LONG;
        $leverage = round(floatval(isset($params['leverage']) ? $params['leverage'] : 0), 2);
        $options = self::getLeverageOptions($cfg);
        if ($leverage <= 0 || !in_array($leverage, $options)) {
            throw new \Exception('请选择支持的杠杆倍数');
        }
        $margin = round(floatval(isset($params['margin']) ? $params['margin'] : 0), 2);
        if ($margin < (float)$cfg['position_min_margin']) {
            throw new \Exception('最小开仓保证金为 ' . $cfg['position_min_margin']);
        }
        if ((float)$cfg['position_max_margin'] > 0 && $margin > (float)$cfg['position_max_margin']) {
            throw new \Exception('最大开仓保证金为 ' . $cfg['position_max_margin']);
        }
        $payType = isset($params['pay_type']) ? trim((string)$params['pay_type']) : '';
        $meta = self::payMeta($payType, $cfg);
        $notional = round($margin * $leverage, 2);
        $openFee = round($notional * (float)$cfg['position_fee_rate'], 2);
        $payAmount = round(($margin + $openFee) / $meta['rate'], 2);
        if ($payAmount < 0.01) {
            $payAmount = 0.01;
        }
        $user = User::getInfo($userId);
        if (empty($user)) {
            throw new \Exception('用户不存在');
        }
        if ((float)$user[$payType] < $payAmount) {
            throw new \Exception($meta['text'] . '不足，需支付 ' . $payAmount);
        }

        $tp = round(floatval(isset($params['tp_price']) ? $params['tp_price'] : 0), 6);
        $sl = round(floatval(isset($params['sl_price']) ? $params['sl_price'] : 0), 6);
        if ($tp > 0) {
            if ($side == self::POS_LONG && $tp <= $price) {
                throw new \Exception('多头止盈价需高于开仓价');
            }
            if ($side == self::POS_SHORT && $tp >= $price) {
                throw new \Exception('空头止盈价需低于开仓价');
            }
        }
        if ($sl > 0) {
            if ($side == self::POS_LONG && $sl >= $price) {
                throw new \Exception('多头止损价需低于开仓价');
            }
            if ($side == self::POS_SHORT && $sl <= $price) {
                throw new \Exception('空头止损价需高于开仓价');
            }
        }

        $qty = round($notional / $price, 8);
        $liquidationPrice = self::calcLiquidationPrice($side, $leverage, $price, $cfg['maintenance_margin_rate']);
        $now = time();
        $positionNo = 'PG' . date('YmdHis') . mt_rand(100000, 999999);
        $row = [
            'uniacid' => $uniacid,
            'user_id' => intval($userId),
            'position_no' => $positionNo,
            'side' => $side,
            'leverage' => $leverage,
            'margin' => $margin,
            'pay_type' => $payType,
            'pay_rate' => round($meta['rate'], 4),
            'pay_amount' => $payAmount,
            'open_fee' => $openFee,
            'qty' => $qty,
            'notional' => $notional,
            'open_price' => $price,
            'mark_price' => $price,
            'liquidation_price' => $liquidationPrice,
            'tp_price' => $tp,
            'sl_price' => $sl,
            'close_price' => 0,
            'close_fee' => 0,
            'realized_pnl' => 0,
            'status' => 1,
            'close_reason' => '',
            'closed_at' => 0,
            'createtime' => $now,
            'updatetime' => $now,
        ];
        Db::startTrans();
        try {
            $ok = User::setUserMoney($userId, -$payAmount, $meta['asset'], self::ITEM_POSITION, '杠杆开仓 ' . strtoupper($side) . ' ' . $leverage . 'X', [
                'exchange_position_no' => $positionNo,
                'exchange_margin' => $margin,
                'exchange_notional' => $notional,
                'exchange_open_fee' => $openFee,
                'exchange_pay_rate' => $meta['rate'],
                'pay_type' => $payType,
            ]);
            if ($ok === false) {
                throw new \Exception($meta['text'] . '扣款失败');
            }
            $id = Db::name('bbfx_exchange_position')->insertGetId($row);
            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
        $row['id'] = $id;
        return self::calcPositionData($row, $price);
    }

    /**
     * 平仓 / 强制平仓
     */
    public static function closePosition($userId, $id, $reason = 'user', $closePrice = 0, $uniacid = 0, $isAdmin = false)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $id = intval($id);
        if ($id <= 0) {
            throw new \Exception('仓位不存在');
        }
        $lockName = 'exchange_position_' . $id;
        $lock = Db::query("SELECT GET_LOCK('" . $lockName . "', 3) AS l");
        if (empty($lock) || intval($lock[0]['l']) != 1) {
            throw new \Exception('操作繁忙，请稍后重试');
        }
        try {
            $cfg = self::getConfig($uniacid);
            $pos = Db::name('bbfx_exchange_position')->where(['id' => $id, 'uniacid' => $uniacid])->lock(true)->find();
            if (empty($pos)) {
                throw new \Exception('仓位不存在');
            }
            if (!$isAdmin && intval($pos['user_id']) != intval($userId)) {
                throw new \Exception('无权操作该仓位');
            }
            if (intval($pos['status']) != 1) {
                throw new \Exception('仓位已平仓');
            }
            $market = self::ensureMarket($uniacid);
            $price = $closePrice > 0 ? round((float)$closePrice, 6) : round(max(0.000001, (float)$market['price']), 6);
            $open = (float)$pos['open_price'];
            $qty = (float)$pos['qty'];
            $margin = (float)$pos['margin'];
            $pnl = $pos['side'] == self::POS_SHORT ? ($open - $price) * $qty : ($price - $open) * $qty;
            $closeFee = round($qty * $price * (float)$cfg['position_fee_rate'], 2);
            $realized = round($pnl - $closeFee, 2);
            if ($realized < -$margin) {
                $realized = -$margin;
            }
            $refundQuote = round(max(0, $margin + $realized), 2);
            $payRate = max(0.0001, (float)$pos['pay_rate']);
            $refundPay = round($refundQuote / $payRate, 2);
            $status = $reason == 'liquidation' ? 2 : 0;
            $now = time();

            Db::startTrans();
            try {
                Db::name('bbfx_exchange_position')->where(['id' => $id, 'status' => 1])->update([
                    'mark_price' => $price,
                    'close_price' => $price,
                    'close_fee' => $closeFee,
                    'realized_pnl' => $realized,
                    'status' => $status,
                    'close_reason' => $reason,
                    'closed_at' => $now,
                    'updatetime' => $now,
                ]);
                if ($refundPay >= 0.01) {
                    $ok = User::setUserMoney($pos['user_id'], $refundPay, self::payAssetType($pos['pay_type']), self::ITEM_POSITION, ($reason == 'liquidation' ? '强制平仓退回' : '杠杆平仓退回'), [
                        'exchange_position_no' => $pos['position_no'],
                        'exchange_close_price' => $price,
                        'exchange_realized_pnl' => $realized,
                        'exchange_refund' => $refundQuote,
                    ]);
                    if ($ok === false) {
                        throw new \Exception('平仓退款失败');
                    }
                }
                if ($reason == 'liquidation') {
                    Db::name('bbfx_exchange_liquidation')->insert([
                        'uniacid' => $uniacid,
                        'position_id' => $id,
                        'user_id' => intval($pos['user_id']),
                        'side' => $pos['side'],
                        'leverage' => $pos['leverage'],
                        'open_price' => $open,
                        'close_price' => $price,
                        'qty' => $qty,
                        'margin' => $margin,
                        'loss' => round($margin - $refundQuote, 2),
                        'createtime' => $now,
                    ]);
                }
                Db::commit();
            } catch (\Exception $e) {
                Db::rollback();
                throw $e;
            }
            $pos['status'] = $status;
            $pos['close_price'] = $price;
            $pos['close_fee'] = $closeFee;
            $pos['realized_pnl'] = $realized;
            $pos['close_reason'] = $reason;
            $pos['closed_at'] = $now;
            return self::calcPositionData($pos, $price);
        } finally {
            Db::query("SELECT RELEASE_LOCK('" . $lockName . "')");
        }
    }

    /**
     * 自动结算：止盈止损 + 强制平仓
     */
    public static function settlePositions($uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $cfg = self::getConfig($uniacid);
        if ($cfg['status'] != 1 || $cfg['leverage_status'] != 1) {
            return 0;
        }
        if ($cfg['liquidation_status'] != 1 && $cfg['auto_close_status'] != 1) {
            return 0;
        }
        $lockName = 'exchange_pos_settle_' . $uniacid;
        $lock = Db::query("SELECT GET_LOCK('" . $lockName . "', 0) AS l");
        if (empty($lock) || intval($lock[0]['l']) != 1) {
            return 0;
        }
        $count = 0;
        try {
            $market = self::ensureMarket($uniacid);
            $price = round(max(0.000001, (float)$market['price']), 6);
            $list = Db::name('bbfx_exchange_position')
                ->where(['uniacid' => $uniacid, 'status' => 1])
                ->order('id asc')->limit(200)->select();
            foreach ($list as $pos) {
                $reason = '';
                $closePrice = $price;
                $liq = (float)$pos['liquidation_price'];
                if ($cfg['liquidation_status'] == 1 && $liq > 0) {
                    if ($pos['side'] == self::POS_LONG && $price <= $liq) {
                        $reason = 'liquidation';
                        $closePrice = $liq;
                    } elseif ($pos['side'] == self::POS_SHORT && $price >= $liq) {
                        $reason = 'liquidation';
                        $closePrice = $liq;
                    }
                }
                if ($reason === '' && $cfg['auto_close_status'] == 1) {
                    $tp = (float)$pos['tp_price'];
                    $sl = (float)$pos['sl_price'];
                    if ($pos['side'] == self::POS_LONG) {
                        if ($tp > 0 && $price >= $tp) {
                            $reason = 'tp';
                        } elseif ($sl > 0 && $price <= $sl) {
                            $reason = 'sl';
                        }
                    } else {
                        if ($tp > 0 && $price <= $tp) {
                            $reason = 'tp';
                        } elseif ($sl > 0 && $price >= $sl) {
                            $reason = 'sl';
                        }
                    }
                }
                if ($reason === '') {
                    continue;
                }
                try {
                    self::closePosition($pos['user_id'], $pos['id'], $reason, $closePrice, $uniacid, true);
                    $count++;
                } catch (\Exception $e) {
                    // 单个仓位异常不影响其他仓位
                }
            }
        } finally {
            Db::query("SELECT RELEASE_LOCK('" . $lockName . "')");
        }
        return $count;
    }

    /**
     * 用户仓位列表
     */
    public static function getPositions($userId, $uniacid = 0, $status = 'open', $page = 1, $limit = 20)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $page = max(1, intval($page));
        $limit = min(50, max(1, intval($limit)));
        $market = self::ensureMarket($uniacid);
        $price = round(max(0.000001, (float)$market['price']), 6);
        $where = ['uniacid' => $uniacid, 'user_id' => intval($userId)];
        if ($status === 'open') {
            $where['status'] = 1;
        } elseif ($status === 'history') {
            $where['status'] = ['in', [0, 2]];
        }
        $total = Db::name('bbfx_exchange_position')->where($where)->count();
        $list = Db::name('bbfx_exchange_position')->where($where)
            ->order('id desc')->page($page, $limit)->select();
        foreach ($list as &$row) {
            $row = self::calcPositionData($row, $price);
        }
        unset($row);
        $summary = self::getPositionSummary($userId, $uniacid);
        return [
            'list' => $list,
            'total' => intval($total),
            'page' => $page,
            'limit' => $limit,
            'summary' => $summary,
        ];
    }

    /**
     * 用户杠杆汇总
     */
    public static function getPositionSummary($userId, $uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $market = self::ensureMarket($uniacid);
        $price = round(max(0.000001, (float)$market['price']), 6);
        $list = Db::name('bbfx_exchange_position')
            ->where(['uniacid' => $uniacid, 'user_id' => intval($userId), 'status' => 1])->select();
        $margin = 0;
        $pnl = 0;
        foreach ($list as $row) {
            $data = self::calcPositionData($row, $price);
            $margin += (float)$data['margin'];
            $pnl += (float)$data['unrealized_pnl'];
        }
        return [
            'count' => count($list),
            'margin' => round($margin, 2),
            'unrealized_pnl' => round($pnl, 2),
            'equity' => round($margin + $pnl, 2),
        ];
    }

    /**
     * 修改止盈止损
     */
    public static function updatePositionStrategy($userId, $id, $tp, $sl, $uniacid = 0)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $id = intval($id);
        $pos = Db::name('bbfx_exchange_position')->where(['id' => $id, 'uniacid' => $uniacid, 'user_id' => intval($userId)])->find();
        if (empty($pos) || intval($pos['status']) != 1) {
            throw new \Exception('仓位不存在或已平仓');
        }
        $tp = round(floatval($tp), 6);
        $sl = round(floatval($sl), 6);
        $open = (float)$pos['open_price'];
        if ($pos['side'] == self::POS_LONG) {
            if ($tp > 0 && $tp <= $open) {
                throw new \Exception('多头止盈价需高于开仓价');
            }
            if ($sl > 0 && $sl >= $open) {
                throw new \Exception('多头止损价需低于开仓价');
            }
        } else {
            if ($tp > 0 && $tp >= $open) {
                throw new \Exception('空头止盈价需低于开仓价');
            }
            if ($sl > 0 && $sl <= $open) {
                throw new \Exception('空头止损价需高于开仓价');
            }
        }
        Db::name('bbfx_exchange_position')->where('id', $id)->update([
            'tp_price' => $tp,
            'sl_price' => $sl,
            'updatetime' => time(),
        ]);
        $pos['tp_price'] = $tp;
        $pos['sl_price'] = $sl;
        $market = self::ensureMarket($uniacid);
        return self::calcPositionData($pos, (float)$market['price']);
    }

    /**
     * 强平记录
     */
    public static function getLiquidationList($uniacid = 0, $limit = 50)
    {
        $uniacid = intval($uniacid ?: (defined('UNIACID') ? UNIACID : 1));
        $limit = min(200, max(1, intval($limit)));
        return Db::name('bbfx_exchange_liquidation')->where('uniacid', $uniacid)
            ->order('id desc')->limit($limit)->select();
    }
}
