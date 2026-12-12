# Aidll Matrix v1.1.0

**发布日期**：2026-12-12　|　**对比基线**：v1.0.0　|　**代码提交**：`9575f9c`

本次发布覆盖插件体系补全、运行时缺陷修复与生产环境清理，共 146 个文件变更（+2677 / −5653）。

## 概述

v1.0.0 是平台源码的完整导入版本。在此基础上，v1.1.0 完成了一轮以「代码与数据库一致性」为主线的治理：

- 补齐代码引用但数据库缺失的表，消除生产环境 `SQLSTATE[42S02]` 异常；
- 为 7 个「已注册但无任何实现」的插件补上可运行的后端骨架；
- 修复反编译模型丢失常量、类型告警、响应头解析等运行时缺陷；
- 清理写入网站根目录的调试代码与历史调试文件；
- 删除与 `luckywheel` 重复的 `turntable_lottery` 旧模块，注册缺失的 `yabonus`。

## 主要变更

### 1. 数据库

- 新增补丁 [`database/patch_missing_tables.sql`](database/patch_missing_tables.sql)：补齐 6 张缺失表 —— `fa_bbfx_scoreshop_goods_spec`、`fa_bbfx_scoreshop_goods_spec_item`、`fa_bbfx_scoreshop_goods_spec_sku`、`fa_bbfx_sign_rule`、`fa_bbfx_skqrcode_order`、`fa_bbfx_user_achievement`。
- 新增补丁 [`database/patch_p1_plugins.sql`](database/patch_p1_plugins.sql)：7 个骨架插件所需的 4 张配置表（`glibrary`、`referralaward`、`abaodan`、`repscore`）。
- 新增补丁 [`database/patch_plugin_auth.sql`](database/patch_plugin_auth.sql)：16 条后台接口权限记录（仅 `type=1` 的 Ajax 规则），覆盖 7 个骨架插件与 `yabonus`。
- 三份补丁均使用 `CREATE TABLE IF NOT EXISTS` 与 `NOT EXISTS` 判断，可重复执行。

### 2. 插件体系

- 7 个空插件补齐可运行后端骨架：`glibrary`、`takeaway`、`paidan`、`referralaward`、`pwelfare`、`abaodan`、`repscore`，每个包含模型（`getSet/setSet`）、后台 `Config` 控制器与 API 控制器。
- 删除 `turntable_lottery` 旧模块（后台控制器、API、模型）及随之失效的 4 张表，转盘抽奖统一由 `luckywheel` 提供。
- `yabonus`（业绩分红）补注册项、图标与权限记录，按内置插件口径配置（`pay_plugin=0`、`price=0.00`）。
- 7 个尚无后台页面的骨架插件调整为上架状态 `0`，避免出现「可购买但无页面」的情况。
- 新增插件体检报告 [`docs/PLUGIN_AUDIT.md`](docs/PLUGIN_AUDIT.md)，覆盖 109 个注册插件与全库表引用比对。

### 3. 稳定性修复

- 修复反编译模型丢失的混淆常量：`Yajin`、`Appoint`、`Repurchasepingji`（`Contribution` 已有同类修复），消除 `Use of undefined constant` 与 `A non-numeric value encountered`。
- 全库 66 个文件的 `in_array($x, $config['pay_plugin'])` 增加 `(array)` 转换，消除插件未启用时的告警，并规避 PHP 8 下 `TypeError` 风险。
- `ihttp_response_parse()` 初始化响应头数组，消除 11 类 `Undefined index` 告警。
- 删除死代码 `api/controller/User1.php`、`model/bbfxshop/ReturnMode1.php` 与 `atransfer` 中的悬空 `use`。

### 4. 安全与清理

- 删除 `public/` 下 21 个调试输出文件（含支付错误、订单号、人脸测评结果、32/40 位令牌），并在 `.gitignore` 增加 `/public/*.txt`（保留 `wx` 域名校验文件）。
- 删除 `CumulativeFanhuan` 中 3 处向网站根目录写入用户数据的 `file_put_contents`。

### 5. 接口变更

- `/api/exchange/index/tick`：匿名请求改为只返回当前行情快照，不再推进行情与触发持仓结算；推进与结算需携带正确的 `cron_key` 或已登录。H5 行情展示不受影响。

## 升级步骤

```bash
# 1. 拉取代码
git fetch --tags && git checkout v1.1.0

# 2. 执行数据库补丁（按顺序，均可重复执行）
mysql -u USER -p DB_NAME < database/patch_missing_tables.sql
mysql -u USER -p DB_NAME < database/patch_p1_plugins.sql
mysql -u USER -p DB_NAME < database/patch_plugin_auth.sql

# 3. 清理运行时缓存
php think clear
```

升级前建议备份数据库与站点文件；生产环境保持 PHP 7.2、MySQL 5.7。

## 兼容性

| 项目 | 版本 |
| --- | --- |
| PHP | 7.2（本地语法检查使用 8.3，代码未使用 7.3+ 语法） |
| MySQL | 5.7 |
| 框架 | ThinkPHP 5.0.25 / FastAdmin |

## 已知限制

- 7 个骨架插件仅实现配置读写与占位接口，奖励算法、后台页面仍待开发；
- 后台页面由已打包的 `public/admin` SPA 承载，新增插件需同步构建前端页面后才能上架；
- 交易所 `tick` 的定时推进需在服务器配置 `cron_key` 或由登录用户触发；
- `yabonus` 的编号（36）、价格与名称依据代码与注册表空缺推断，运营信息以实际产品目录为准。

## 提交列表

| 提交 | 说明 |
| --- | --- |
| `9575f9c` | 修正插件运营信息（下架无页面骨架插件、补全简介） |
| `6b3a54b` | 修正 yabonus 注册项运营信息 |
| `2a378e6` | 清理 turntable_lottery 旧模块、注册 yabonus、收紧交易所 tick 鉴权 |
| `86125d1` | 补齐运行时缺陷并清理调试残留 |
| `121d87c` | 新增插件体检报告与 P0 缺失表补丁 |

完整对比：`v1.0.0...v1.1.0`
