# Aidll Matrix

> **Aidll 聚合平台** · 基于 FastAdmin / ThinkPHP 5.0 的多插件业务系统源码。
>
> 商城、分销、排队、云仓、拼团、抽奖、任务、门店、商户、内容、数字人、交易所等模块统一在一个后台与一套用户体系下运行。

![PHP](https://img.shields.io/badge/PHP-7.2%2B-777bb4)
![ThinkPHP](https://img.shields.io/badge/ThinkPHP-5.0.25-1f9d55)
![FastAdmin](https://img.shields.io/badge/FastAdmin-1.x-2f6fed)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479a1)
![License](https://img.shields.io/badge/License-Apache--2.0-blue)

---

## 1. 项目简介

**Aidll Matrix** 是 aidll.cn 生产站点使用的完整业务代码集合。项目以 FastAdmin 为后台基础框架，采用 ThinkPHP 5.0 多模块结构，包含大量 `bbfxshop` 业务插件，覆盖电商、社交裂变、线下门店、内容运营和数字资产交易等场景。

其中，交易所模块是本仓库的重点模块之一，包含：

- 现货买入、转出、持仓、订单、成交记录；
- 消费余额、积分、复购金、贡献值四种支付渠道；
- 可配置的兑换比例（默认消费 1:5、积分 1:1、复购金 1:2、贡献值 1:10）；
- 量化定投策略；
- K 线、MA、BOLL、MACD、RSI 指标；
- 逐仓杠杆交易（做多/做空、2X–125X 可配置）；
- 止盈止损、平仓策略、自动强制平仓、后台手动强平；
- 每秒价格浮动与行情推送接口。

> **说明**：本仓库是**脱敏后的源码快照**，用于代码归档、二次开发和部署参考。仓库不包含生产用户数据、上传文件、支付证书、数据库业务数据和运行时缓存。

---

## 2. 仓库范围与脱敏说明

为了避免泄露用户隐私和生产密钥，本仓库**不包含**以下内容：

| 已排除内容 | 原因 |
| --- | --- |
| `public/uploads/` | 用户上传的图片、视频、附件等 |
| `public/data/` | 用户头像、二维码等生成数据 |
| `public/contract/` | 用户签署的合同文件 |
| `public/cert/` | 支付证书、私钥等敏感文件 |
| `runtime/` | 框架运行时缓存、日志、编译文件 |
| 生产数据库数据 | 用户、订单、资金、钱包等业务数据 |
| `public/*.sql` | 生产数据库转储 |
| `extend/miniprogram-ci/` | 体积较大的第三方小程序 CI 依赖 |
| `public/wxapp/` 历史版本 | 仅保留最新小程序源码 `2.2.2608071` |
| `application/config-副本.php` | 重复配置且含密钥 |

仓库中的关键配置已替换为占位符：

- `application/database.php`：数据库密码默认值为空，通过 `.env` 注入；
- `application/config.php`：Token 加密 Key 改为 `CHANGE_ME_TOKEN_KEY`；
- `.env.sample`：提供完整的环境变量样例。

> **重要**：本仓库是公开仓库。部署前必须修改数据库密码、Token Key、后台管理员密码、支付渠道密钥，并确认没有把生产 `.env` 提交到 Git。

---

## 3. 功能总览

系统后台按业务域划分为数据总览、用户管理、商品管理、订单管理、分销基础、应用管理、页面装修、权限管理、商城配置、数据统计、财务管理、系统信息、门店管理等模块。后台菜单与操作权限合计 600+ 项，以下按业务域说明具体功能。

### 3.1 数据总览与统计

- **数据总览**：用户数、订单数、销售额、佣金、提现、库存等核心经营指标；
- **数据大屏**：可视化大屏展示，支持独立配置；
- **数据统计**：奖金统计、商品统计、订单统计、用户统计、利润统计；
- **财务汇总**：余额、积分、佣金、复购金、预存、提现等资金维度统计；
- **排行榜**：用户业绩、团队业绩、分红排行。

### 3.2 用户与会员

- **用户列表**：搜索、筛选、编辑、状态管理、导入、导出、模板下载、刷新等级；
- **用户资产**：余额、积分、复购金、贡献值、云仓库存、会员卡；
- **关系链**：推荐人、上级、团队、分销树、业绩与团队查看；
- **分销身份**：设置分销商、删除身份、分销审核、分销订单；
- **会员体系**：会员卡、购买记录、等级、签到有礼、签到记录；
- **用户服务**：收货地址、提现账号、实名认证、消息通知、意见反馈、工单。

### 3.3 商品与订单

- **商品管理**：商品列表、商品分类、商品评价、商品收藏、规格/SKU、库存、卡密；
- **订单管理**：订单列表、订单详情、修改备注、物流单号导入、物流查询、打印小票、订单导出、售后订单；
- **配送能力**：运费模板、电子面单、快递公司、打印机管理、打印设置、发货；
- **营销商品**：秒杀、限时特价、拼团商品、砍价商品、拼团免单、返利拼团、礼品、预约商品；
- **活动报名**：活动列表、报名列表、报名审核。

### 3.4 分销与奖励模式

分销与奖励是本系统最庞大的部分，后台已实现多种模式，可按业务组合启用：

| 类别 | 已实现功能 |
| --- | --- |
| 分销基础 | 全局配置、等级配置、海报配置、分销树、分销商设置、分销订单、业绩/团队查看 |
| 直推与团队 | 直推业绩奖、直推见单奖、直推团队奖、下二代奖、下二代福利奖、见单奖、见单推荐奖、分享奖、团建奖、人脉互助 |
| 级差与平级 | 级差奖、层级级差、平级奖、阶梯平级奖、内缩平级奖、复购平级奖、合并等级、超越奖 |
| 分红体系 | 加权分红、灵动加权分红、股份加权分红、业绩占比分红、分红管理奖、项目分红、提现分红、静态返还、累计返还奖 |
| 特色模式 | 链动 2+1、链动 3+1、双轨模式、321 模式、新三三复制、超级卖货、疯狂卖货、排队免单、排队奖、返利拼团、拼团免单、云仓、复购金、复购见单、复购奖、储值利息、押金、资金池、销售配额、出局倍数、模式预设 |
| 抽奖与活跃 | 转盘抽奖、现金抽奖、动态红包、签到有礼、任务系统、排行榜、积分奖励、积分业绩、分销积分 |

### 3.5 应用与营销工具

- **积分商城**：基本设置、商品管理、商品分类、兑换记录；
- **优惠券**：优惠券设置、优惠券管理、手动发放、发放配置、用户优惠券；
- **内容运营**：文章列表、视频列表、分类列表、短视频、评论列表、分享素材、素材分类；
- **互动工具**：活动弹窗、活动单页、自定义表单、意见反馈、工单、电子合同、超级聊天；
- **AI 能力**：AI 问答、AI 数字人、AI 数字人语音、AI 舌诊、舌诊记录；
- **其他工具**：扫码验真、防伪码管理、图片合规检测、地图配置、短信、消息通知、激励广告。

### 3.6 多商户、门店与配送

- **多商户**：基础设置、商户管理、商户商品、商品分类、轮播管理、提现管理、商户后台；
- **门店管理**：门店列表、门店编辑、经销商管理、门店核销；
- **配送履约**：配送方式、电子面单、快递公司、打印机、运费模板；
- **线下场景**：到店预约、活动报名、扫码验真、电子合同签署。

### 3.7 财务与支付

- **提现管理**：余额提现、积分提现、佣金提现、提现审核；
- **财务明细**：预存记录、复购金记录、余额明细、积分明细、佣金明细；
- **充值管理**：余额充值、积分充值、充值审核；
- **支付配置**：支付开关、微信支付、微信公众号支付、微信小程序支付、服务商支付、支付宝支付、微信 H5 支付、分渠支付路由；
- **资金工具**：资金池、押金、浮动金额、储值利息、预存释放、贡献增值。

### 3.8 页面装修与内容

- **页面装修**：页面列表、装修编辑、设置默认页面、样式风格、前端入口、前端模板；
- **文案与视觉**：文字替换、海报配置、活动弹窗、幻灯片、分享素材；
- **内容频道**：文章、视频、短视频、评论、分类、收藏、点赞；
- **消息触达**：站内通知、消息发送、短信、公众号/小程序订阅消息。

### 3.9 系统与权限

- **权限体系**：管理员、角色管理、权限列表、操作日志；
- **基础配置**：站点基础配置、支付相关、消息通知、电子面单、打印、快递公司、地图配置、清除数据；
- **渠道配置**：微信公众号、微信小程序、公众号支付、小程序支付、服务商支付、支付宝支付、微信 H5 支付；
- **系统维护**：环境信息、后台登录页、授权激活、系统更新、鸣谢；
- **多站点**：通过 `uniacid` 实现站点/租户数据隔离。

### 3.10 数字资产交易所

- 现货买入/转出；
- 四种支付渠道与可配置兑换比例；
- 量化定投策略；
- 杠杆逐仓交易（做多/做空）；
- 止盈止损、平仓策略；
- 自动强制平仓与后台手动强平；
- K 线 MA / BOLL / MACD / RSI 指标；
- 后台交易所管理台、持仓、强平记录、拆分记录。

交易所的配置、公式、接口与数据表详见 [交易所模块详解](docs/EXCHANGE.md)。

---

## 4. 交易所模块详解

### 4.1 入口

| 入口 | 地址 |
| --- | --- |
| H5 交易所 | `/exchange/` |
| 交易所 API | `/api/exchange/index/{action}` |
| 后台管理台 | `/admin/bbfxshop/exchange/index/page` |
| 定时结算接口 | `/api/exchange/index/cron?i=1&key=配置中的cron_key` |

### 4.2 现货与支付渠道

用户可以使用以下资产购买交易所资产：

| 支付渠道 | 配置字段 | 默认比例 | 含义 |
| --- | --- | --- | --- |
| 消费余额 | `rate_balance` | 1:5 | 1 元消费余额可购买 5 元交易所资产 |
| 积分 | `rate_score` | 1:1 | 1 积分可购买 1 元交易所资产 |
| 复购金 | `rate_repurchase` | 1:2 | 1 元复购金可购买 2 元交易所资产 |
| 贡献值 | `rate_contribution` | 1:10 | 1 贡献值可购买 10 元交易所资产 |

实际支付金额计算公式：

```text
实付金额 = (买入金额 + 手续费) / 兑换比例
```

支付渠道开关、比例、手续费率均可在后台配置。

### 4.3 杠杆交易

杠杆采用**逐仓模式**，保证金以计价货币计。

| 参数 | 默认值 | 说明 |
| --- | --- | --- |
| `leverage_status` | 1 | 杠杆交易总开关 |
| `leverage_options` | `2,5,10,20` | 可选杠杆倍数，支持 1–125 |
| `position_fee_rate` | 0.0010 | 开仓/平仓费率（0.1%） |
| `maintenance_margin_rate` | 0.0050 | 维持保证金率（0.5%） |
| `position_min_margin` | 10 | 最小开仓保证金 |
| `position_max_margin` | 1000 | 最大开仓保证金，0 表示不限 |
| `liquidation_status` | 1 | 自动强制平仓开关 |
| `auto_close_status` | 1 | 止盈止损自动平仓开关 |

核心公式：

```text
名义价值 = 保证金 × 杠杆倍数
持仓数量 = 名义价值 / 开仓价

多头强平价 = 开仓价 × (1 - 1/杠杆 + 维持保证金率)
空头强平价 = 开仓价 × (1 + 1/杠杆 - 维持保证金率)

多头盈亏 = (当前价 - 开仓价) × 数量
空头盈亏 = (开仓价 - 当前价) × 数量

开仓手续费 = 名义价值 × 费率
平仓手续费 = 平仓数量 × 平仓价 × 费率
平仓退款 = max(0, 保证金 + 已实现盈亏 - 平仓手续费)
```

结算规则：

- 价格触及强平价时，系统优先执行强制平仓；
- 未触及强平价时，检查止盈价/止损价；
- 平仓退款按开仓时记录的支付渠道和兑换比例原路退回；
- 强平记录写入 `fa_bbfx_exchange_liquidation`；
- H5 每秒调用 `tick`，后台 `cron` 也可触发结算。

### 4.4 K 线指标

H5 行情页支持以下指标切换：

- **MA**：MA5 / MA10 / MA20；
- **BOLL**：20 周期、2 倍标准差，上轨/中轨/下轨；
- **MACD**：12 / 26 / 9，独立副图，柱状图 + DIF/DEA；
- **RSI**：14 周期，独立副图，30/70 参考线。

### 4.5 交易所 API

| 方法 | 说明 | 登录 |
| --- | --- | --- |
| `config` | 交易所配置 | 否 |
| `market` | 行情与基础指标 | 否 |
| `index` | 首页聚合数据 | 否 |
| `kline` | K 线数据 | 否 |
| `trades` | 最近成交 | 否 |
| `tick` | 每秒价格浮动 + 持仓结算 | 否 |
| `daily` | 每日指数 | 否 |
| `splits` | 拆分记录 | 否 |
| `account` | 资产账户与杠杆汇总 | 是 |
| `buy` | 现货买入 | 是 |
| `transfer` | 现货转出 | 是 |
| `orders` | 现货订单 | 是 |
| `transfers` | 转出记录 | 是 |
| `strategies` | 量化策略列表 | 是 |
| `saveStrategy` | 保存量化策略 | 是 |
| `deleteStrategy` | 删除量化策略 | 是 |
| `positions` | 杠杆持仓列表 | 是 |
| `openPosition` | 开杠杆仓 | 是 |
| `closePosition` | 平仓 | 是 |
| `updatePosition` | 修改止盈止损 | 是 |
| `cron` | 定时结算（需 key） | 否 |

API 统一使用 `token` 请求头或 `token` 参数鉴权，返回结构：

```json
{
  "code": 1,
  "message": "操作成功",
  "data": {}
}
```

### 4.6 交易所数据表

| 表名 | 用途 |
| --- | --- |
| `fa_bbfx_exchange_config` | 交易所配置、支付比例、杠杆参数 |
| `fa_bbfx_exchange_market` | 市场行情、当前价格、最高/最低价 |
| `fa_bbfx_exchange_account` | 用户现货持仓与成本 |
| `fa_bbfx_exchange_order` | 现货买入订单 |
| `fa_bbfx_exchange_transfer` | 现货转出记录 |
| `fa_bbfx_exchange_strategy` | 量化定投策略 |
| `fa_bbfx_exchange_daily` | 每日指数 |
| `fa_bbfx_exchange_kline` | K 线数据 |
| `fa_bbfx_exchange_split` | 拆分记录 |
| `fa_bbfx_exchange_position` | 杠杆持仓 |
| `fa_bbfx_exchange_liquidation` | 强制平仓记录 |

---

## 5. 技术栈

| 层级 | 技术 |
| --- | --- |
| 语言 | PHP 7.2+ |
| 框架 | ThinkPHP 5.0.25 |
| 后台 | FastAdmin 1.x（Bootstrap / AdminLTE / RequireJS） |
| 数据库 | MySQL 5.7 / 8.0，表前缀 `fa_` |
| 缓存 | 文件缓存，可选 Redis |
| 队列 | ThinkPHP Queue（可选） |
| 前端 | 原生 HTML/CSS/JS、Canvas K 线、jQuery、Bootstrap |
| 小程序 | 微信小程序原生源码（`public/wxapp/2.2.2608071`） |
| Web 服务器 | Nginx / Apache |
| 支付/云服务 | 微信支付、支付宝、阿里云、腾讯云、七牛等 SDK |

PHP 扩展要求：

```text
pdo_mysql, mbstring, curl, openssl, bcmath, gd, fileinfo, zip, json, xml
```

---

## 6. 目录结构

```text
Aidll-Matrix/
├── application/                 # 应用代码
│   ├── admin/                   # 后台控制器
│   │   ├── controller/bbfxshop/ # 业务后台控制器
│   │   └── command/Install/     # FastAdmin 安装命令与 SQL
│   ├── api/                     # API 控制器
│   │   └── controller/exchange/  # 交易所 API
│   ├── common/                  # 公共模型、服务、函数
│   │   ├── model/bbfxshop/       # 业务模型（商城、分销、交易所等）
│   │   └── ...
│   ├── data/                    # 后台内嵌模板（含交易所管理台）
│   ├── extra/                   # 站点、上传、队列等配置
│   ├── index/                   # 前台入口
│   ├── config.php               # 应用配置
│   └── database.php             # 数据库配置（密码走 .env）
├── addons/                      # FastAdmin 插件
├── extend/                      # 第三方 SDK / 扩展
├── thinkphp/                    # ThinkPHP 5.0 框架
├── vendor/                      # Composer 依赖（已包含，便于复现旧环境）
├── public/                      # Web 根目录
│   ├── admin/                   # 后台静态资源
│   ├── mobile/                  # 移动端静态资源
│   ├── merchant/                # 商户端静态资源
│   ├── exchange/                # 交易所 H5
│   ├── assets/                  # 公共静态资源
│   ├── datascreen/              # 数据大屏
│   ├── wxapp/                   # 小程序源码（保留最新版）
│   ├── uploads/                 # 上传目录（空，运行时生成）
│   ├── index.php                # Web 入口
│   └── .htaccess
├── database/
│   ├── schema.sql              # 数据库结构（仅结构）
│   └── README.md
├── docs/
│   ├── ARCHITECTURE.md         # 架构说明
│   ├── EXCHANGE.md             # 交易所模块详细说明
│   ├── DEPLOYMENT.md           # 部署与运维
│   └── nginx.conf.example      # Nginx 示例
├── .env.sample                  # 环境变量样例
├── composer.json
├── LICENSE
└── README.md
```

---

## 7. 快速开始

### 7.1 环境要求

- Linux（推荐 CentOS 7+ / Ubuntu 20.04+）
- PHP 7.2–7.4（生产环境使用 PHP 7.2）
- MySQL 5.7+ / 8.0
- Nginx 或 Apache
- 建议 2 核 4G 以上，磁盘根据上传文件规模规划

### 7.2 获取代码

```bash
git clone https://github.com/wd5261610/Aidll-Matrix.git
cd Aidll-Matrix
```

### 7.3 配置环境变量

```bash
cp .env.sample .env
```

编辑 `.env`：

```ini
[app]
debug = false
trace = false
url = https://your-domain.com

[database]
hostname = 127.0.0.1
database = aidll_cn
username = aidll_cn
password = 你的数据库密码
hostport = 3306
prefix = fa_
charset = utf8mb4

[token]
key = 使用 openssl rand -hex 32 生成
```

生成 Token Key：

```bash
openssl rand -hex 32
```

### 7.4 导入数据库结构

```bash
mysql -u root -p -e "CREATE DATABASE aidll_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p aidll_cn < database/schema.sql
```

> `database/schema.sql` 仅包含表结构，不包含生产数据。首次部署后需要在后台完成站点、支付、交易所等配置。

### 7.5 目录权限

```bash
chown -R www:www runtime public/uploads public/data
chmod -R 775 runtime public/uploads public/data
```

### 7.6 配置 Web 服务器

将站点根目录指向：

```text
/path/to/Aidll-Matrix/public
```

Nginx 示例见 [`docs/nginx.conf.example`](docs/nginx.conf.example)，部署细节见 [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md)。

### 7.7 访问入口

| 入口 | 地址 |
| --- | --- |
| 后台 | `https://your-domain.com/admin` |
| 交易所 H5 | `https://your-domain.com/exchange/` |
| 交易所 API | `https://your-domain.com/api/exchange/index/index?i=1` |

后台账号来自数据库 `fa_admin` 表。首次部署后请立即修改默认密码，并开启管理员登录限制。

### 7.8 定时任务

交易所结算接口建议每分钟执行一次：

```cron
* * * * * curl -s "https://your-domain.com/api/exchange/index/cron?i=1&key=你的cron_key" >/dev/null 2>&1
```

`cron_key` 在交易所后台配置中设置。H5 每秒的 `tick` 也会触发持仓结算，因此即使 cron 短暂失败，强平仍会由前端轮询兜底。

如启用队列，可增加：

```cron
* * * * * cd /path/to/Aidll-Matrix && php think queue:work --queue default --tries 3 --timeout 60 >/dev/null 2>&1
```

---

## 8. 交易所后台配置

进入后台：

```text
后台 → 交易所管理 → 配置
```

### 8.1 基础配置

- 交易所名称、显示名称、计价货币；
- 市场状态、拆分状态、策略状态；
- 买入/转出手续费率；
- 支付渠道开关与兑换比例；
- 价格浮动参数；
- 定时结算 `cron_key`。

### 8.2 杠杆配置

- 杠杆交易开关；
- 自动强制平仓开关；
- 止盈止损自动平仓开关；
- 杠杆倍数列表（逗号分隔，如 `2,5,10,20`）；
- 开平仓费率（%）；
- 维持保证金率（%）；
- 最小/最大开仓保证金。

### 8.3 持仓与强平

后台提供：

- 概览 KPI：杠杆持仓数、持仓保证金、未实现盈亏、今日强平；
- 杠杆持仓列表：方向、杠杆、保证金、开仓价、标记价、盈亏、ROE、强平价、止盈止损、状态；
- 强平记录列表；
- 手动强制平仓按钮。

---

## 9. 小程序源码

最新小程序源码位于：

```text
public/wxapp/2.2.2608071/
```

包含：

- `pages/`、`pagesS/`：页面；
- `components/`：组件；
- `plugin/`、`plugin1/`：插件模块；
- `app.json`、`app.js`、`app.wxss`：小程序入口；
- `siteinfo.js`：站点域名与 uniacid 配置。

使用微信开发者工具导入该目录即可预览。发布前请修改 `siteinfo.js` 中的 `siteroot`，并在微信公众平台配置合法域名。

> 历史版本目录与 `.zip` 发布包未纳入仓库，避免重复和体积膨胀。

---

## 10. 开发与维护建议

### 10.1 修改配置后清缓存

FastAdmin / ThinkPHP 会缓存部分配置。修改 `.env` 或后台配置后，如未生效，可清理：

```bash
rm -rf runtime/cache/* runtime/temp/*
```

后台“系统 → 清除缓存”也可执行。

### 10.2 日志

运行日志位于：

```text
runtime/log/
```

排查支付、结算、API 异常时优先查看当日日志。

### 10.3 交易所价格

价格由 `tick` 接口按配置的涨跌幅逐秒浮动。若价格异常，检查：

- 市场表 `fa_bbfx_exchange_market`；
- 后台价格浮动配置；
- `runtime/log` 中的 `Exchange` 相关错误。

### 10.4 持仓结算

若强平未触发，检查：

- `leverage_status`、`liquidation_status`、`auto_close_status` 是否为 1；
- `cron` 是否执行；
- H5 是否正常调用 `tick`；
- 持仓的 `liquidation_price` 是否正确；
- `fa_bbfx_exchange_liquidation` 是否有记录。

---

## 11. 安全清单

部署前逐项确认：

- [ ] 修改数据库密码，且 `.env` 未提交到 Git；
- [ ] 修改 `token.key`，不要使用仓库默认值；
- [ ] 修改后台管理员密码，删除无用管理员；
- [ ] 后台开启 HTTPS，限制 `/admin` 访问 IP；
- [ ] 关闭 `app.debug` 和 `app.trace`；
- [ ] 不在 Web 根目录放置 `.sql`、`.env`、证书、备份文件；
- [ ] 支付证书放在 Web 根目录之外，或配置 Nginx 禁止访问；
- [ ] 上传目录禁止执行 PHP；
- [ ] 定期备份数据库与上传文件；
- [ ] 公开仓库中不要提交任何生产密钥、用户数据、合同和证书。

---

## 12. 文档索引

- [架构说明](docs/ARCHITECTURE.md)
- [交易所模块详细说明](docs/EXCHANGE.md)
- [部署与运维](docs/DEPLOYMENT.md)
- [Nginx 示例](docs/nginx.conf.example)
- [数据库说明](database/README.md)
- [小程序说明](public/wxapp/README.md)

---

## 13. 版本记录

### 2026-12-07

- 导入 aidll.cn 生产源码快照；
- 增加交易所杠杆交易、止盈止损、强制平仓；
- 增加 BOLL / MACD / RSI 指标；
- 增加交易所后台持仓、强平记录与手动强平；
- 完成配置脱敏与数据库结构导出；
- 补充 README、架构、交易所、部署文档。

---

## 14. 许可证

本项目基于 FastAdmin / ThinkPHP 生态，仓库根目录保留 Apache-2.0 LICENSE。

仓库中的第三方 SDK（微信支付、支付宝、阿里云、腾讯云、七牛等）遵循其各自许可证。使用和二次分发前请确认相关授权。

---

> **免责声明**：本项目包含金融/数字资产相关业务代码，仅供学习、研究和自有项目开发参考。部署到生产环境前，请自行完成合规、安全、资金与风控评估。
