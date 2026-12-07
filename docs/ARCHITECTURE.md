# Aidll Matrix 架构说明

## 1. 总体架构

```text
Browser / H5 / 小程序 / App
            │
            ▼
        Nginx / Apache
            │
            ▼
     public/index.php
            │
            ▼
   ThinkPHP 5.0 应用内核
            │
   ┌────────┼─────────┬──────────────┐
   ▼        ▼         ▼              ▼
 admin    api       index         addons
 后台     接口      前台入口        插件
   │        │         │              │
   └────────┴────┬────┴──────────────┘
                 ▼
        application/common
        模型 / 服务 / 公共函数
                 │
                 ▼
             MySQL (fa_*)
```

项目采用 FastAdmin 默认的多模块结构：

| 模块 | 目录 | 用途 |
| --- | --- | --- |
| `admin` | `application/admin` | 后台管理、权限、CRUD、交易所管理台 |
| `api` | `application/api` | H5、小程序、App 接口 |
| `index` | `application/index` | 前台页面入口 |
| `common` | `application/common` | 公共模型、业务服务、函数 |
| `addons` | `addons` | FastAdmin 插件 |
| `extend` | `extend` | 第三方 SDK 与扩展 |

---

## 2. 请求流程

### 2.1 后台请求

```text
/admin/bbfxshop/exchange/index/index
        │
        ▼
app\admin\controller\bbfxshop\exchange\Index
        │
        ▼
app\common\model\bbfxshop\Exchange
        │
        ▼
MySQL fa_bbfx_exchange_*
```

后台控制器继承 `app\admin\controller\bbfxshop\Base`，在 `_initialize()` 中完成：

- 管理员登录校验；
- `uniacid` 校验；
- 角色权限校验；
- 业务配置初始化。

### 2.2 API 请求

```text
/api/exchange/index/tick?i=1
        │
        ▼
app\api\controller\exchange\Index
        │
        ▼
app\api\controller\Base
        │
        ▼
app\common\controller\Api
        │
        ▼
FastAdmin Auth / Token
        │
        ▼
业务模型
```

- `noNeedLogin` 中的方法无需登录；
- 其他方法通过 `token` 请求头或 `token` 参数鉴权；
- `uniacid` 通过 `i` 参数传入，默认 1；
- 返回值统一为 `code / message / data`。

### 2.3 H5 交易所

```text
public/exchange/index.html
        │
        ├── localStorage.exchange_token / localStorage.token
        ├── fetch /api/exchange/index/*
        ├── Canvas K 线
        └── 每秒 tick 轮询
```

H5 是单页原生应用，不依赖构建工具，直接由 Nginx 静态托管。

---

## 3. 鉴权体系

### 3.1 后台

FastAdmin 自带管理员、角色、权限规则、日志体系。

相关表：

- `fa_admin`
- `fa_admin_log`
- `fa_auth_rule`
- `fa_auth_group`
- `fa_auth_group_access`

### 3.2 API / H5

API 使用 FastAdmin `Auth` + `Token`：

- 用户登录后生成 token；
- Token 以 HMAC 形式存入 `fa_user_token`；
- 请求时在 `token` 请求头中携带原始 token；
- `Auth::init($token)` 校验并加载 `bbfxshop\User`；
- H5 登录后把 token 写入 `localStorage.exchange_token`，同时兼容同域 App 的 `localStorage.token`。

关键配置：

```php
'token' => [
    'type'     => 'Mysql',
    'key'      => Env::get('token.key', 'CHANGE_ME_TOKEN_KEY'),
    'hashalgo' => 'ripemd160',
    'expire'   => 0,
],
```

部署时必须替换 `token.key`。

---

## 4. 用户与资金模型

### 4.1 用户

业务用户表：`fa_bbfx_user`

主要字段：

- `id`：业务用户 ID；
- `uid`：关联的前台用户 ID；
- `uniacid`：站点/租户 ID；
- `balance`：消费余额；
- `score`：积分；
- `repurchase_currency`：复购金；
- `contribution_value`：贡献值；
- `sup_uid`、`sup_path`：推荐关系；
- `status`：状态。

### 4.2 资金变动

统一通过：

```php
User::setUserMoney($userId, $money, $assetType, $itemType, $remark, $info)
```

资产类型映射：

| 资产 | 类型值 | 字段 |
| --- | --- | --- |
| 消费余额 | 1 | `balance` |
| 积分 | 2 | `score` |
| 复购金 | 4 | `repurchase_currency` |
| 贡献值 | 8 | `contribution_value` |

资金流水表：`fa_bbfx_money_log`

交易所相关 `item_type`：

- `71`：交易所买入；
- `73`：量化策略买入；
- `74`：杠杆开仓/平仓/强平。

资金变动使用数据库事务；`setUserMoney` 内部也使用事务，支持在外部事务中嵌套调用。

---

## 5. 交易所架构

### 5.1 模块分层

```text
application/api/controller/exchange/Index.php      API 入口
application/admin/controller/bbfxshop/exchange/   后台入口
application/common/model/bbfxshop/Exchange.php    核心业务
application/data/exchange_admin.html              后台管理台模板
public/exchange/index.html                        H5 交易所
```

### 5.2 数据模型

```text
fa_bbfx_exchange_config
        │
        ├── 1:1  fa_bbfx_exchange_market
        │
        ├── 1:N  fa_bbfx_exchange_daily
        ├── 1:N  fa_bbfx_exchange_kline
        └── 1:N  fa_bbfx_exchange_split
                
fa_bbfx_user
        │
        ├── 1:N  fa_bbfx_exchange_account
        ├── 1:N  fa_bbfx_exchange_order
        ├── 1:N  fa_bbfx_exchange_transfer
        ├── 1:N  fa_bbfx_exchange_strategy
        ├── 1:N  fa_bbfx_exchange_position
        │             │
        │             └── 1:N  fa_bbfx_exchange_liquidation
        └── 1:N  fa_bbfx_money_log
```

### 5.3 现货流程

```text
买入：
用户选择支付渠道
  → 校验渠道开关、比例、手续费
  → 计算实付金额
  → 扣减对应资产
  → 增加交易所账户数量与成本
  → 写入订单与资金流水

转出：
用户选择目标账户（消费/积分）
  → 校验可转出数量
  → 扣减交易所账户
  → 按转出比例折算
  → 增加目标账户
  → 写入转出记录
```

### 5.4 杠杆流程

```text
开仓：
选择方向/杠杆/保证金/止盈止损/支付渠道
  → 校验开关、杠杆、保证金范围
  → 计算名义价值、数量、手续费、强平价
  → 扣减支付资产
  → 写入 position（status=1）
  → 记录开仓支付比例 pay_rate

平仓：
锁定仓位（GET_LOCK + 行锁）
  → 校验状态与归属
  → 计算盈亏、平仓手续费、退款
  → 更新 position（status=0/2）
  → 按原支付渠道与比例退款
  → 强平时写入 liquidation
  → 释放锁

自动结算：
tick / cron
  → settlePositions()
  → 获取站点级锁，防止并发
  → 扫描持仓（最多 200 个）
  → 优先判断强平
  → 再判断止盈/止损
  → 逐个调用 closePosition()
```

### 5.5 强平优先级

1. 价格触及强平价：立即强平，`close_reason=liquidation`，`status=2`；
2. 未触发强平：检查止盈价；
3. 未触发止盈：检查止损价；
4. 都未触发：继续持有。

强平与止盈止损均可在后台开关控制。

---

## 6. 插件与业务模块

FastAdmin 插件位于 `addons/`，业务模块主要集中在：

```text
application/admin/controller/bbfxshop/
application/api/controller/
application/common/model/bbfxshop/
```

新增业务模块的常见结构：

```text
application/admin/controller/bbfxshop/Foo/Index.php
application/api/controller/foo/Index.php
application/common/model/bbfxshop/Foo.php
application/data/foo_admin.html
public/foo/
```

交易所模块即按此结构实现，可作为新增模块的参考。

---

## 7. 多站点 / uniacid

系统通过 `uniacid` 支持多站点数据隔离：

- 后台请求从登录管理员或常量 `UNIACID` 获取；
- API 请求从 `i` 参数获取，默认 1；
- 交易所配置、市场、订单、持仓、强平记录均按 `uniacid` 隔离；
- 部署单站点时保持 `uniacid=1` 即可。

---

## 8. 定时任务与队列

### 8.1 交易所结算

- H5 每秒调用 `/api/exchange/index/tick`；
- `tick` 内执行价格浮动 + `settlePositions()`；
- 后台 cron 可每分钟调用 `/api/exchange/index/cron?i=1&key=...` 兜底；
- `settlePositions()` 使用 MySQL `GET_LOCK` 防止并发重复结算。

### 8.2 队列

项目保留 ThinkPHP Queue 配置，可按业务需要启用：

```bash
php think queue:work --queue default --tries 3 --timeout 60
```

---

## 9. 静态资源

| 目录 | 说明 |
| --- | --- |
| `public/admin` | 后台静态资源 |
| `public/assets` | 公共 JS/CSS/图片/字体/第三方库 |
| `public/mobile` | 移动端静态资源 |
| `public/merchant` | 商户端静态资源 |
| `public/datascreen` | 数据大屏构建产物 |
| `public/exchange` | 交易所 H5 |
| `public/wxapp` | 微信小程序源码 |

生产环境建议开启 Nginx 静态资源缓存与 Gzip。

---

## 10. 扩展建议

- 新增支付渠道：在 `Exchange::payMeta()` 增加渠道常量、比例与资产映射；
- 新增指标：在 H5 `drawChart()` / `drawIndicator()` 中增加计算与绘制；
- 新增平仓策略：在 `settlePositions()` 增加条件，并在 `closePosition()` 增加 reason；
- 新增交易所后台功能：在 `application/data/exchange_admin.html` 增加 Tab 与表格，在后台控制器增加对应方法；
- 新增业务插件：按“后台控制器 + API 控制器 + 模型 + 模板 + 静态资源”的结构落地。
