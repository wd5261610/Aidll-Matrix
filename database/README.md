# 数据库说明

## 1. 文件

- `schema.sql`：生产数据库的**结构导出**，包含全部表、索引和字段注释。
- `patch_missing_tables.sql`：补齐 6 张代码引用但库中缺失的表（P0 补丁），可重复执行。
- `patch_p1_plugins.sql`：P1 空插件的 4 张配置表（glibrary / referralaward / abaodan / repscore），可重复执行。
- `patch_plugin_auth.sql`：7 个骨架插件与 yabonus 的后台接口权限记录（仅 `type=1` 的 Ajax 规则，共 16 条），可重复执行。
- 不包含任何业务数据、用户数据、订单、资金流水或配置内容。

## 2. 导入

```bash
mysql -u root -p -e "CREATE DATABASE aidll_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p aidll_cn < database/schema.sql
mysql -u root -p aidll_cn < database/patch_missing_tables.sql
mysql -u root -p aidll_cn < database/patch_p1_plugins.sql
mysql -u root -p aidll_cn < database/patch_plugin_auth.sql
```

导入后：

1. 配置 `.env` 中的数据库连接；
2. 登录后台完成站点、支付、交易所等配置；
3. 如需初始化管理员，可使用 FastAdmin 安装流程或向 `fa_admin` 表写入管理员记录。

## 3. 字符集与引擎

- 字符集：`utf8mb4`
- 排序规则：`utf8mb4_general_ci`
- 引擎：InnoDB
- 表前缀：`fa_`

## 4. 主要表分组

| 分组 | 示例表 |
| --- | --- |
| 系统/权限 | `fa_admin`、`fa_auth_rule`、`fa_auth_group`、`fa_admin_log` |
| 用户 | `fa_user`、`fa_bbfx_user`、`fa_bbfx_money_log` |
| 商品/订单 | `fa_bbfx_goods`、`fa_bbfx_order`、`fa_bbfx_order_goods` |
| 分销 | `fa_bbfx_fenxiao_*`、`fa_bbfx_agent` |
| 排队/云仓 | `fa_bbfx_queue_*`、`fa_bbfx_cloud_warehouse_*` |
| 拼团/秒杀 | `fa_bbfx_pintuan_*`、`fa_bbfx_seckill` |
| 抽奖/任务 | `fa_bbfx_luckywheel_*`、`fa_bbfx_task*` |
| 门店/商户 | `fa_bbfx_store*`、`fa_bbfx_merchant*` |
| 内容 | `fa_bbfx_news*`、`fa_bbfx_short_video*` |
| 交易所 | `fa_bbfx_exchange_*` |

## 5. 备份

```bash
mysqldump -u aidll_cn -p --single-transaction --routines --triggers aidll_cn | gzip > aidll_cn_$(date +%F_%H%M).sql.gz
```

备份文件应存放在 Web 根目录之外，并定期校验可恢复性。

## 6. 注意

- `schema.sql` 只包含结构，不含业务配置；
- 生产数据请勿提交到 Git；
- 修改表结构后请同步更新 `schema.sql`；
- 交易所相关表结构说明见 [`docs/EXCHANGE.md`](../docs/EXCHANGE.md)。
