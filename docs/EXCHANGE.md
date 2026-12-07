# 交易所模块详细说明

本文档说明 Aidll Matrix 中数字资产交易所模块的配置、数据表、接口、计算公式与结算逻辑。

---

## 1. 模块入口

| 入口 | 地址 |
| --- | --- |
| H5 | `/exchange/` |
| API | `/api/exchange/index/{action}?i=1` |
| 后台管理台 | `/admin/bbfxshop/exchange/index/page` |
| 后台控制器 | `application/admin/controller/bbfxshop/exchange/Index.php` |
| API 控制器 | `application/api/controller/exchange/Index.php` |
| 核心模型 | `application/common/model/bbfxshop/Exchange.php` |
| 后台模板 | `application/data/exchange_admin.html` |
| H5 源码 | `public/exchange/index.html` |

---

## 2. 数据表

### 2.1 `fa_bbfx_exchange_config`

交易所配置表，单站点一行。

| 字段 | 说明 |
| --- | --- |
| `status` | 交易所总开关 |
| `display_name` | 显示名称 |
| `quote_currency` | 计价货币，如 CNY |
| `fee_rate` | 现货买入费率 |
| `transfer_fee_rate` | 转出费率 |
| `min_buy_amount` / `max_buy_amount` | 买入金额范围 |
| `pay_balance_status` | 消费余额支付开关 |
| `pay_score_status` | 积分支付开关 |
| `pay_repurchase_status` | 复购金支付开关 |
| `pay_contribution_status` | 贡献值支付开关 |
| `rate_balance` | 消费余额兑换比例 |
| `rate_score` | 积分兑换比例 |
| `rate_repurchase` | 复购金兑换比例 |
| `rate_contribution` | 贡献值兑换比例 |
| `leverage_status` | 杠杆交易开关 |
| `leverage_options` | 杠杆倍数列表，如 `2,5,10,20` |
| `position_fee_rate` | 开平仓费率，默认 0.0010 |
| `maintenance_margin_rate` | 维持保证金率，默认 0.0050 |
| `position_min_margin` | 最小开仓保证金 |
| `position_max_margin` | 最大开仓保证金，0 为不限 |
| `liquidation_status` | 自动强制平仓开关 |
| `auto_close_status` | 止盈止损自动平仓开关 |
| `cron_key` | 定时结算密钥 |

### 2.2 `fa_bbfx_exchange_market`

市场行情表，单站点一行。

主要字段：

- `price`：当前价格；
- `open_price` / `high_price` / `low_price`；
- `day_date`：交易日；
- `tick_at`：最后一次价格浮动时间；
- `total_quantity` / `market_value` 等统计字段。

### 2.3 `fa_bbfx_exchange_position`

杠杆持仓表。

| 字段 | 说明 |
| --- | --- |
| `id` | 持仓 ID |
| `position_no` | 持仓编号 |
| `user_id` | 用户 ID |
| `side` | `long` / `short` |
| `leverage` | 杠杆倍数 |
| `margin` | 保证金（计价货币） |
| `pay_type` | 支付渠道 |
| `pay_rate` | 开仓时兑换比例 |
| `pay_amount` | 实际支付金额 |
| `open_fee` | 开仓手续费 |
| `qty` | 持仓数量 |
| `notional` | 名义价值 |
| `open_price` | 开仓价 |
| `mark_price` | 标记价 |
| `liquidation_price` | 强平价 |
| `tp_price` | 止盈价 |
| `sl_price` | 止损价 |
| `close_price` | 平仓价 |
| `close_fee` | 平仓手续费 |
| `realized_pnl` | 已实现盈亏 |
| `status` | 1=持仓中，0=已平仓，2=已强平 |
| `close_reason` | `user` / `tp` / `sl` / `liquidation` |
| `closed_at` | 平仓时间 |

### 2.4 `fa_bbfx_exchange_liquidation`

强制平仓记录表。

| 字段 | 说明 |
| --- | --- |
| `position_id` | 持仓 ID |
| `user_id` | 用户 ID |
| `side` | 方向 |
| `leverage` | 杠杆 |
| `open_price` | 开仓价 |
| `close_price` | 强平价 |
| `qty` | 数量 |
| `margin` | 保证金 |
| `loss` | 损失（保证金 - 退款） |
| `createtime` | 强平时间 |

### 2.5 其他表

- `fa_bbfx_exchange_account`：现货持仓；
- `fa_bbfx_exchange_order`：现货订单；
- `fa_bbfx_exchange_transfer`：转出记录；
- `fa_bbfx_exchange_strategy`：量化定投；
- `fa_bbfx_exchange_daily`：每日指数；
- `fa_bbfx_exchange_kline`：K 线；
- `fa_bbfx_exchange_split`：拆分记录。

---

## 3. 现货交易

### 3.1 买入

用户输入买入金额，选择支付渠道。

```text
手续费 = 买入金额 × fee_rate
实付金额 = (买入金额 + 手续费) / 兑换比例
买入数量 = 买入金额 / 当前价格
```

校验：

- 交易所开关；
- 买入金额范围；
- 支付渠道开关；
- 用户对应资产余额；
- 当前价格大于 0。

成功后：

- 扣减支付资产；
- 增加交易所账户数量，更新成本；
- 写入 `fa_bbfx_exchange_order`；
- 写入资金流水（`item_type=71`）。

### 3.2 转出

用户把交易所账户数量转出到消费余额或积分账户。

```text
转出金额 = 转出数量 × 当前价格
手续费 = 转出金额 × transfer_fee_rate
到账金额 = (转出金额 - 手续费) / 目标账户比例
```

成功后写入 `fa_bbfx_exchange_transfer` 与资金流水。

---

## 4. 支付渠道与兑换比例

| 渠道 | 常量 | 资产类型 | 默认比例 |
| --- | --- | --- | --- |
| 消费余额 | `balance` | 1 | 1:5 |
| 积分 | `score` | 2 | 1:1 |
| 复购金 | `repurchase_currency` | 4 | 1:2 |
| 贡献值 | `contribution_value` | 8 | 1:10 |

比例含义：1 单位支付资产可以购买 N 单位交易所资产价值。

开仓时会把当时的 `pay_rate` 写入持仓；平仓退款按该比例原路退回，避免后台调整比例影响历史仓位。

---

## 5. 杠杆交易

### 5.1 参数

- 方向：`long` / `short`；
- 杠杆：后台 `leverage_options` 中的值；
- 保证金：`position_min_margin` ~ `position_max_margin`；
- 止盈/止损：可选；
- 支付渠道：四种渠道之一。

### 5.2 计算公式

```text
名义价值 = 保证金 × 杠杆
持仓数量 = 名义价值 / 开仓价
开仓手续费 = 名义价值 × position_fee_rate

多头强平价 = 开仓价 × (1 - 1/杠杆 + maintenance_margin_rate)
空头强平价 = 开仓价 × (1 + 1/杠杆 - maintenance_margin_rate)

多头盈亏 = (当前价 - 开仓价) × 数量
空头盈亏 = (开仓价 - 当前价) × 数量
ROE = 盈亏 / 保证金 × 100%

平仓手续费 = 数量 × 平仓价 × position_fee_rate
已实现盈亏 = 盈亏 - 平仓手续费
平仓退款 = max(0, 保证金 + 已实现盈亏)
```

亏损最多为保证金，不会出现负退款。

### 5.3 示例

```text
开仓价：1.0000
杠杆：5X
保证金：100
名义价值：500
数量：500
维持保证金率：0.5%

多头强平价 = 1.0000 × (1 - 1/5 + 0.005) = 0.8050
空头强平价 = 1.0000 × (1 + 1/5 - 0.005) = 1.1950
```

价格跌到 0.8050 时，多头触发强平；涨到 1.1950 时，空头触发强平。

### 5.4 止盈止损

- 多头：止盈价必须高于开仓价，止损价必须低于开仓价；
- 空头：止盈价必须低于开仓价，止损价必须高于开仓价；
- 止盈止损可在开仓时设置，也可在持仓中修改；
- 由 `auto_close_status` 控制是否自动执行。

---

## 6. 强制平仓

### 6.1 自动强平

`settlePositions()` 在以下时机执行：

- H5 每秒调用 `tick`；
- 后台 cron 调用 `/api/exchange/index/cron`；
- 用户调用 `positions` 接口时也会触发一次。

执行顺序：

1. 获取站点级 `GET_LOCK`，防止并发；
2. 读取当前市场价；
3. 扫描最多 200 个持仓；
4. 优先判断强平价；
5. 再判断止盈/止损；
6. 调用 `closePosition()` 结算；
7. 释放锁。

强平时：

- `status=2`；
- `close_reason=liquidation`；
- 平仓价使用强平价；
- 写入 `fa_bbfx_exchange_liquidation`；
- 退款按原支付渠道与比例退回。

### 6.2 后台手动强平

后台持仓列表提供“强制平仓”按钮，调用：

```text
POST /admin/bbfxshop/exchange/index/forceClose
参数：id
```

手动强平同样写入强平记录，便于审计。

### 6.3 并发控制

- `closePosition()` 使用 `GET_LOCK('exchange_position_{id}')` 与行锁；
- `settlePositions()` 使用 `GET_LOCK('exchange_pos_settle_{uniacid}')`；
- 防止同一仓位被重复结算。

---

## 7. API 参数

### 7.1 开仓

```text
POST /api/exchange/index/openPosition?i=1
Header: token: 用户token

side=long|short
leverage=5
margin=10
pay_type=balance|score|repurchase_currency|contribution_value
tp_price=1.25
sl_price=1.05
```

### 7.2 持仓

```text
GET /api/exchange/index/positions?i=1&status=open&page=1&limit=20
Header: token: 用户token
```

返回：

```json
{
  "list": [],
  "total": 0,
  "page": 1,
  "limit": 20,
  "summary": {
    "count": 0,
    "margin": 0,
    "unrealized_pnl": 0,
    "equity": 0
  }
}
```

### 7.3 平仓

```text
POST /api/exchange/index/closePosition?i=1
Header: token: 用户token

id=持仓ID
```

### 7.4 修改平仓策略

```text
POST /api/exchange/index/updatePosition?i=1
Header: token: 用户token

id=持仓ID
tp_price=1.25
sl_price=1.05
```

### 7.5 定时结算

```text
GET /api/exchange/index/cron?i=1&key=配置中的cron_key
```

---

## 8. H5 交互

### 8.1 交易页

- 页签：买入 / 转出 / 杠杆；
- 杠杆页：
  - 做多 / 做空；
  - 杠杆倍数 chips；
  - 保证金输入与快捷金额；
  - 止盈 / 止损；
  - 支付渠道；
  - 名义价值、数量、手续费、强平价、合计支付；
  - 开仓确认弹层；
  - 我的杠杆持仓列表；
  - 平仓与平仓策略弹层。

### 8.2 资产页

- 现货资产汇总；
- 四个钱包余额；
- 杠杆账户：占用保证金、未实现盈亏、杠杆权益；
- 量化定投策略。

### 8.3 行情页

- 蜡烛图；
- 成交量；
- MA5 / MA10 / MA20；
- BOLL 上轨 / 中轨 / 下轨；
- MACD 副图；
- RSI 副图；
- 时间范围切换；
- 悬浮十字线提示。

---

## 9. 后台管理台

后台管理台模板：`application/data/exchange_admin.html`

主要页签：

- 概览；
- 配置；
- 订单；
- 每日指数；
- 转出记录；
- 量化策略；
- 持有用户；
- 杠杆持仓；
- 强平记录；
- 拆分记录。

概览 KPI：

- 交易所账户数；
- 订单数；
- 转出数；
- 策略数；
- 杠杆持仓数；
- 持仓保证金；
- 未实现盈亏；
- 今日强平。

---

## 10. 测试清单

上线前建议逐项验证：

- [ ] 四种支付渠道买入，扣款金额与比例正确；
- [ ] 转出到消费余额/积分，手续费正确；
- [ ] 量化策略保存、执行、删除；
- [ ] 开多/开空，保证金、数量、强平价正确；
- [ ] 止盈止损修改与触发；
- [ ] 手动平仓退款正确；
- [ ] 价格触及强平价自动强平；
- [ ] 强平记录写入；
- [ ] 后台手动强平；
- [ ] H5 指标切换与 K 线刷新；
- [ ] 并发开仓/平仓无重复结算；
- [ ] 资金流水与钱包余额一致。

---

## 11. 风险提示

- 杠杆与强平涉及真实资金，务必先在测试环境验证；
- 强平价公式中的维持保证金率应根据业务风控调整；
- 价格浮动接口应防止被高频刷取；
- 生产环境应关闭调试、限制后台 IP、使用 HTTPS；
- 支付证书、数据库密码、Token Key 不得提交到仓库。
