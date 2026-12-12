# Aidll Matrix 插件体检报告

> 生成方式：静态扫描 `application/` 下 1552 个 PHP 文件，并与生产库 `aidll_cn`（294 张表）逐表比对。
> 覆盖范围：`application/data/plugin_data.json` 注册的 108 个插件，以及 `application/admin/controller/bbfxshop`、`application/api/controller` 下的实际实现。
> 生成日期：2026-12-12。

## 一、总览

| 指标 | 数值 |
| --- | --- |
| 注册插件 | 108 |
| 后台插件控制器目录 | 106 |
| API 插件控制器目录 | 60 |
| 插件模型文件 | 136 |
| PHP 语法检查 | 1552 / 1552 通过（PHP 8.3 lint；生产运行 PHP 7.2） |
| 已实现 | 97 |
| 已实现但引用了缺失表 | 1 |
| 合并到其他模块 | 3 |
| 无任何实现 | 7 |
| 被代码引用但库中不存在的表 | 10 |

整体判断：插件主体结构完整，语法无错误，当前已启用功能近期日志无异常。
需要处理的是 **10 张缺失表（P0，会直接报错）** 与 **7 个注册但无实现的插件（P1，入口为空）**。

## 二、P0：代码引用但数据库不存在的表

以下表在生产库和 `database/schema.sql` 中都不存在，相关接口一旦被调用会抛 SQL 异常：

| 表名 | 影响功能 | 引用文件 |
| --- | --- | --- |
| `bbfx_adopt_order` | 领养类订单：下单与抽奖条件判断 | `application/common/model/bbfxshop/TurntableLottery.php` |
| `bbfx_land_order` | 土地类订单：下单与抽奖条件判断 | `application/common/model/bbfxshop/TurntableLottery.php` |
| `bbfx_scoreshop_goods_spec` | 积分商城：商品规格列表 | `application/api/controller/scoreshop/Goods.php` |
| `bbfx_scoreshop_goods_spec_item` | 积分商城：规格值 | `application/api/controller/scoreshop/Goods.php` |
| `bbfx_scoreshop_goods_spec_sku` | 积分商城：规格 SKU 与库存 | `application/api/controller/scoreshop/Goods.php`<br>`application/common/model/bbfxshop/Scoreshop.php` |
| `bbfx_sign_rule` | 签到：签到规则配置与保存 | `application/admin/controller/bbfxshop/Config.php` |
| `bbfx_skqrcode_order` | 扫码验真：验真订单创建与结算 | `application/common/model/bbfxshop/Skqrcode.php` |
| `bbfx_turntable_lottery_activity` | 转盘抽奖：活动配置 | `application/admin/controller/bbfxshop/turntable_lottery/Config.php` |
| `bbfx_turntable_lottery_activity_record` | 转盘抽奖：抽奖记录与列表 | `application/admin/controller/bbfxshop/turntable_lottery/User.php`<br>`application/common/model/bbfxshop/TurntableLottery.php` |
| `bbfx_user_achievement` | 用户业绩：每日业绩统计 | `application/common/model/bbfxshop/User.php` |

说明：以上 10 张表需要按代码实际读写的字段反推 DDL，补入 `database/schema.sql` 并在生产库执行；建议先在测试库验证，再上线。

建表脚本已生成：[`database/patch_missing_tables.sql`](../database/patch_missing_tables.sql)。已在临时 MySQL 5.7 实例（导入完整 `schema.sql` 后）验证：建表成功、10 张表全部存在、可重复执行，并用代码等价的 select/insert/update/count 语句逐表验证通过。

## 三、P1：注册但无实现的插件

这些插件在 `plugin_data.json` 中为启用状态，但没有任何可执行代码，用户端入口会表现为空白或无响应：

| ID | 插件名 | ident | 现状 |
| ---: | --- | --- | --- |
| 99 | 商品库 | `glibrary` | 商品库：无控制器、无模型、无表，需确认是否复用现有商品表 |
| 103 | 外卖配送 | `takeaway` | 外卖配送：库中有 `fa_bbfx_takeaway` 表但无任何代码，功能不完整 |
| 104 | 排单奖 | `paidan` | 排单奖：库中有 `fa_bbfx_paidan`、`fa_bbfx_paidan_user` 表但无任何代码 |
| 106 | 商品引荐奖 | `referralaward` | 商品引荐奖：无控制器、无模型、无表 |
| 107 | 平级福利奖 | `pwelfare` | 平级福利奖：无控制器（仅有历史 `fa_bbfx_below_welfare` 表），无实现 |
| 108 | 自动报单 | `abaodan` | 自动报单：无控制器、无模型、无表 |
| 109 | 复购积分 | `repscore` | 复购积分：无控制器、无模型、无表 |

其中 `takeaway`、`paidan`、`pwelfare` 在数据库里留有表（`fa_bbfx_takeaway`、`fa_bbfx_paidan`、`fa_bbfx_paidan_user`、`fa_bbfx_below_welfare`），说明功能曾存在、代码在快照中被移除，需回溯历史版本补齐。

另外 3 个插件没有独立控制器，但逻辑已合并在其他模块中，属于正常现象：

| ID | 插件名 | ident | 实现位置 |
| ---: | --- | --- | --- |
| 9 | 链动2+1架构 | `transfer21_mode` | 链动 2+1 作为模式开关，由 `TransferMode`/`Plugin` 模型与现有分销模块处理，无独立控制器 |
| 8 | 经典返还模式 | `return` | 经典返还逻辑合并在基础配置与订单/支付流程中（`$base["return"]`），无独立控制器 |
| 105 | 发展奖 | `develop` | 发展奖合并在代理模块配置 `agent_develop_reward` 中（`admin/controller/bbfxshop/agent/Config.php`），无独立控制器 |

## 四、P2：注册与代码不一致

**有目录但未在注册表登记的模块**（多为平台核心模块，属正常；其中 `turntable_lottery`、`yabonus` 为历史遗留）：

`goods`、`message`、`order`、`returns`、`sale`、`store`、`turntable_lottery`、`user`、`yabonus`

其中 `turntable_lottery`（转盘抽奖旧实现）依赖的 2 张表已缺失，注册表对应插件为 `luckywheel`，建议确认后清理旧目录；`yabonus` 有实现但无注册项，需确认是否已被 `abonus` 系列替代。

**疑似孤立表**（库中存在、代码中无静态引用，可能为动态表名或历史遗留）：

`bbfx_luckywheel_lottery_num_log`、`bbfx_order_log`、`bbfx_paidan`、`bbfx_paidan_user`、`bbfx_skqrcode`、`bbfx_takeaway`、`bbfx_tongue_diagnosis_buy_record`

## 五、其他发现

- **悬空 import**：`application/api/controller/atransfer/User.php` 引入不存在的 `app\common\model\bbfxshop\UserModel`，该别名未被使用，可安全删除。
- **PHP 8 兼容**：`application/common/library/Security.php` 使用 `ereg()`；`extend/PhpOffice` 内含 `mcrypt_create_iv` 等旧函数。当前生产为 PHP 7.2 不受影响，升级 8.x 前需处理。
- **后台视图**：`application/admin/view` 只有 50 个基础模板，插件后台页面由 `public/admin` 的前端 SPA 承载，因此不能用模板数量判断插件是否可用。
- **运行日志**：`runtime/log/202612` 未检索到 error / exception / SQLSTATE 记录。
- **数据结构**：`database/schema.sql` 与生产库均为 294 张表，未发现导出遗漏。

## 六、逐插件明细

“后台/API/模型”为对应文件数，“代码行”含控制器与同名模型，“缺表”为引用但库中不存在的表数量。

| ID | 插件 | ident | 类型 | 后台 | API | 模型 | 代码行 | 引用表 | 缺表 | 状态 |
| ---: | --- | --- | --- | ---: | ---: | ---: | ---: | ---: | ---: | --- |
| 1 | 分销中心 | `fenxiao` | 系统自带类 | 7 | 7 | 1 | 7056 | 24 | 0 | 正常 |
| 2 | 页面装修 | `diypage` | 系统自带类 | 3 | 1 | 1 | 2158 | 21 | 0 | 正常 |
| 3 | 积分商城 | `scoreshop` | 商城功能类 | 4 | 3 | 1 | 2714 | 20 | **3** | **有缺表** |
| 4 | 资金转账 | `transfer_account` | 分销功能类 | 1 | 1 | 0 | 152 | 3 | 0 | 正常 |
| 5 | 超级区域代理 | `agent` | 单算奖金类 | 2 | 1 | 1 | 3440 | 8 | 0 | 正常 |
| 6 | 会员卡 | `card` | 会员营销类 | 2 | 2 | 1 | 693 | 3 | 0 | 正常 |
| 7 | 文章视频 | `news` | 商城功能类 | 3 | 2 | 1 | 497 | 3 | 0 | 正常 |
| 8 | 经典返还模式 | `return` | 奖金架构类(可同时开启多种) | 0 | 0 | 0 | 0 | 0 | 0 | 合并 |
| 9 | 链动2+1架构 | `transfer21_mode` | 网体架构类(只同时开启一种) | 0 | 0 | 0 | 0 | 0 | 0 | 合并 |
| 10 | 链动3+1架构 | `transfer_mode` | 网体架构类(只同时开启一种) | 1 | 0 | 0 | 83 | 4 | 0 | 正常 |
| 11 | 经典加权分红 | `abonus` | 经典奖金类 | 1 | 0 | 1 | 2871 | 5 | 0 | 正常 |
| 12 | 双轨模式架构 | `double_track` | 网体架构类(只同时开启一种) | 2 | 1 | 0 | 223 | 6 | 0 | 正常 |
| 14 | 级差奖 | `jicha` | 经典奖金类 | 1 | 0 | 1 | 255 | 2 | 0 | 正常 |
| 15 | 复购奖 | `repurchase` | 经典奖金类 | 1 | 0 | 1 | 75 | 1 | 0 | 正常 |
| 16 | 见单奖 | `jiandan` | 经典奖金类 | 1 | 0 | 1 | 915 | 2 | 0 | 正常 |
| 17 | 平级奖 | `pingji` | 经典奖金类 | 1 | 0 | 1 | 998 | 3 | 0 | 正常 |
| 18 | 团队管理奖 | `management` | 单算奖金类 | 1 | 0 | 1 | 2894 | 3 | 0 | 正常 |
| 19 | 限时特价 | `seckill` | 会员营销类 | 3 | 0 | 1 | 351 | 3 | 0 | 正常 |
| 20 | 321模式架构 | `yies_mode` | 网体架构类(只同时开启一种) | 1 | 0 | 0 | 56 | 3 | 0 | 正常 |
| 21 | 复购平级奖 | `repurchasepingji` | 经典奖金类 | 1 | 0 | 1 | 309 | 1 | 0 | 正常 |
| 22 | 活动弹窗 | `apopup` | 商城功能类 | 2 | 1 | 0 | 221 | 3 | 0 | 正常 |
| 23 | 电子合同 | `contract` | 商城功能类 | 2 | 1 | 1 | 413 | 6 | 0 | 正常 |
| 24 | 意见反馈 | `feedback` | 商城功能类 | 1 | 1 | 0 | 121 | 2 | 0 | 正常 |
| 25 | 复购金 | `repurchasegold` | 分销功能类 | 1 | 0 | 1 | 68 | 1 | 0 | 正常 |
| 26 | 优惠券 | `coupon` | 会员营销类 | 0 | 0 | 1 | 590 | 7 | 0 | 正常 |
| 27 | 累计返还模式 | `cumulative_fanhuan` | 奖金架构类(可同时开启多种) | 2 | 1 | 0 | 275 | 3 | 0 | 正常 |
| 28 | 云仓 | `cloud_warehouse` | 分销功能类 | 2 | 1 | 0 | 407 | 5 | 0 | 正常 |
| 29 | 阶梯直推奖 | `ladderpush` | 单算奖金类 | 1 | 0 | 1 | 350 | 3 | 0 | 正常 |
| 30 | 阶梯加权分红 | `ladderabonus` | 单算奖金类 | 1 | 0 | 1 | 1298 | 3 | 0 | 正常 |
| 31 | 指定奖 | `appoint` | 单算奖金类 | 1 | 1 | 1 | 536 | 2 | 0 | 正常 |
| 32 | 直推业绩奖 | `directpush_achievement` | 单算奖金类 | 1 | 0 | 0 | 48 | 1 | 0 | 正常 |
| 33 | 直推见单奖 | `directpush_jiandan` | 单算奖金类 | 1 | 0 | 0 | 45 | 1 | 0 | 正常 |
| 34 | 下二代奖 | `below` | 单算奖金类 | 1 | 0 | 1 | 362 | 3 | 0 | 正常 |
| 35 | 团队业绩奖 | `team_building` | 单算奖金类 | 1 | 0 | 0 | 46 | 1 | 0 | 正常 |
| 37 | 出局倍数 | `strikeout` | 分销功能类 | 1 | 0 | 1 | 563 | 5 | 0 | 正常 |
| 38 | 排队免单模式 | `queue_mode` | 奖金架构类(可同时开启多种) | 2 | 1 | 0 | 170 | 3 | 0 | 正常 |
| 39 | 直推团队奖 | `directpush_team` | 单算奖金类 | 1 | 0 | 0 | 48 | 1 | 0 | 正常 |
| 40 | 股份加权分红 | `sabonus` | 单算奖金类 | 1 | 0 | 1 | 1017 | 6 | 0 | 正常 |
| 41 | 动态红包 | `dynamic_redpacket` | 单算奖金类 | 2 | 1 | 0 | 221 | 4 | 0 | 正常 |
| 42 | 短视频 | `short_video` | 商城功能类 | 3 | 2 | 0 | 720 | 8 | 0 | 正常 |
| 43 | 常见问题 | `problem` | 商城功能类 | 1 | 1 | 0 | 130 | 1 | 0 | 正常 |
| 44 | 预存释放 | `deposit_release` | 单算奖金类 | 4 | 2 | 0 | 450 | 4 | 0 | 正常 |
| 45 | 签到有礼 | `signin` | 商城功能类 | 2 | 1 | 1 | 374 | 3 | 0 | 正常 |
| 46 | 拼团活动 | `pintuan` | 会员营销类 | 3 | 2 | 1 | 2020 | 16 | 0 | 正常 |
| 47 | 储值利息 | `sinterest` | 会员营销类 | 1 | 0 | 1 | 799 | 3 | 0 | 正常 |
| 48 | 超越奖 | `chaoyue` | 经典奖金类 | 1 | 0 | 1 | 485 | 1 | 0 | 正常 |
| 49 | 阶梯平级奖 | `ladderpingji` | 单算奖金类 | 1 | 0 | 1 | 530 | 3 | 0 | 正常 |
| 50 | 多商户 | `merchant` | 商城功能类 | 7 | 2 | 1 | 3071 | 21 | 0 | 正常 |
| 51 | 疯狂卖货模式 | `crazy` | 奖金架构类(可同时开启多种) | 1 | 1 | 1 | 2010 | 3 | 0 | 正常 |
| 52 | 人脉互助模式 | `sconnection` | 网体架构类(只同时开启一种) | 1 | 1 | 1 | 812 | 4 | 0 | 正常 |
| 53 | 返利拼团模式 | `rebate_pintuan` | 奖金架构类(可同时开启多种) | 1 | 0 | 0 | 47 | 2 | 0 | 正常 |
| 54 | 内缩平级奖 | `npingji` | 单算奖金类 | 1 | 0 | 1 | 559 | 2 | 0 | 正常 |
| 55 | 提现分红 | `txabonus` | 单算奖金类 | 2 | 0 | 1 | 1024 | 8 | 0 | 正常 |
| 56 | 运费模板 | `shippingfee` | 商城功能类 | 1 | 0 | 1 | 251 | 2 | 0 | 正常 |
| 57 | 资金池 | `capitalpool` | 分销功能类 | 2 | 1 | 1 | 1504 | 6 | 0 | 正常 |
| 58 | 排行榜 | `paihangbang` | 分销功能类 | 2 | 1 | 1 | 1156 | 3 | 0 | 正常 |
| 59 | 超级卖货模式 | `super_maihuo` | 奖金架构类(可同时开启多种) | 2 | 1 | 0 | 310 | 4 | 0 | 正常 |
| 60 | 三三复制架构 | `pyramid` | 网体架构类(只同时开启一种) | 1 | 0 | 1 | 499 | 5 | 0 | 正常 |
| 61 | 扫码验真 | `sverify` | 商城功能类 | 4 | 1 | 1 | 475 | 5 | 0 | 正常 |
| 62 | 阶梯管理奖 | `laddermanage` | 单算奖金类 | 1 | 0 | 1 | 2313 | 4 | 0 | 正常 |
| 63 | 押金 | `yajin` | 分销功能类 | 3 | 1 | 1 | 887 | 3 | 0 | 正常 |
| 64 | 分享素材 | `smaterial` | 商城功能类 | 2 | 1 | 1 | 323 | 2 | 0 | 正常 |
| 65 | Ai问答 | `qwen` | AI功能类 | 1 | 1 | 1 | 349 | 2 | 0 | 正常 |
| 66 | Ai数字人 | `shuziren` | AI功能类 | 1 | 1 | 1 | 859 | 8 | 0 | 正常 |
| 67 | 贡献值 | `contribution` | 分销功能类 | 1 | 1 | 1 | 835 | 2 | 0 | 正常 |
| 68 | 礼品赠送 | `gift` | 商城功能类 | 1 | 1 | 1 | 362 | 5 | 0 | 正常 |
| 69 | 消息推送 | `notice` | 商城功能类 | 1 | 1 | 1 | 313 | 3 | 0 | 正常 |
| 70 | 超级聊天 | `chat` | 商城功能类 | 1 | 1 | 1 | 1000 | 7 | 0 | 正常 |
| 71 | 活动报名 | `activity` | 商城功能类 | 3 | 2 | 1 | 1087 | 6 | 0 | 正常 |
| 72 | 复购见单模式 | `repurchase_jiandan` | 网体架构类(只同时开启一种) | 1 | 0 | 0 | 59 | 4 | 0 | 正常 |
| 73 | 下二代福利奖 | `below_welfare` | 单算奖金类 | 1 | 0 | 0 | 47 | 1 | 0 | 正常 |
| 74 | 分享奖 | `saward` | 单算奖金类 | 1 | 0 | 1 | 347 | 4 | 0 | 正常 |
| 75 | 层级级差 | `leveljicha` | 单算奖金类 | 1 | 0 | 1 | 62 | 1 | 0 | 正常 |
| 76 | 积分业绩 | `sachievement` | 分销功能类 | 1 | 0 | 1 | 62 | 1 | 0 | 正常 |
| 77 | 合并等级 | `mergelevel` | 分销功能类 | 1 | 0 | 1 | 62 | 1 | 0 | 正常 |
| 78 | 积分奖励 | `scorereward` | 分销功能类 | 1 | 0 | 1 | 63 | 1 | 0 | 正常 |
| 79 | 分销积分 | `fenxiaoscore` | 分销功能类 | 1 | 0 | 1 | 62 | 1 | 0 | 正常 |
| 80 | 自定义表单 | `form` | 商城功能类 | 3 | 1 | 1 | 403 | 3 | 0 | 正常 |
| 81 | 工单系统 | `workorder` | 商城功能类 | 4 | 3 | 1 | 1258 | 7 | 0 | 正常 |
| 82 | 浮动金额 | `floatamount` | 商城功能类 | 1 | 0 | 1 | 98 | 1 | 0 | 正常 |
| 83 | 转盘抽奖 | `luckywheel` | 会员营销类 | 4 | 1 | 1 | 683 | 8 | 0 | 正常 |
| 84 | AI舌诊 | `tongue_diagnosis` | AI功能类 | 2 | 1 | 0 | 199 | 3 | 0 | 正常 |
| 85 | 项目分红 | `pabonus` | 单算奖金类 | 4 | 3 | 1 | 755 | 6 | 0 | 正常 |
| 86 | 直推业绩转移 | `atransfer` | 分销功能类 | 1 | 1 | 1 | 378 | 3 | 0 | 正常 |
| 87 | 超级排队奖 | `queue_award` | 单算奖金类 | 2 | 0 | 0 | 117 | 2 | 0 | 正常 |
| 88 | 见单推荐奖 | `jiandan_recommend` | 单算奖金类 | 1 | 0 | 0 | 44 | 1 | 0 | 正常 |
| 89 | 灵动加权分红 | `aabonus` | 单算奖金类 | 1 | 1 | 1 | 887 | 4 | 0 | 正常 |
| 90 | 数据大屏 | `ddashboard` | 商城功能类 | 2 | 0 | 1 | 1087 | 6 | 0 | 正常 |
| 91 | 业绩占比分红 | `apabonus` | 单算奖金类 | 1 | 0 | 1 | 1194 | 4 | 0 | 正常 |
| 92 | 分红管理奖 | `manabonus` | 单算奖金类 | 1 | 0 | 1 | 689 | 4 | 0 | 正常 |
| 93 | 销售配额 | `salequota` | 分销功能类 | 2 | 1 | 1 | 990 | 7 | 0 | 正常 |
| 94 | 砍价 | `bargain` | 会员营销类 | 3 | 2 | 1 | 1020 | 11 | 0 | 正常 |
| 95 | 图片合规检测 | `image_check` | 商城功能类 | 2 | 0 | 0 | 138 | 3 | 0 | 正常 |
| 96 | 拼团免单 | `pintuan_miandan` | 会员营销类 | 1 | 0 | 0 | 43 | 1 | 0 | 正常 |
| 97 | 分渠支付路由 | `payroute` | 商城功能类 | 2 | 0 | 1 | 244 | 2 | 0 | 正常 |
| 98 | 现金抽奖 | `cashlottery` | 会员营销类 | 3 | 1 | 1 | 602 | 6 | 0 | 正常 |
| 99 | 商品库 | `glibrary` | 商城功能类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 100 | 贡献增值 | `contribute_vadded` | 分销功能类 | 3 | 1 | 0 | 577 | 5 | 0 | 正常 |
| 101 | 激励广告 | `incentivead` | 会员营销类 | 2 | 1 | 1 | 194 | 2 | 0 | 正常 |
| 102 | 静态返还模式 | `sreturn` | 奖金架构类(可同时开启多种) | 2 | 1 | 1 | 2843 | 10 | 0 | 正常 |
| 103 | 外卖配送 | `takeaway` | 商城功能类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 104 | 排单奖 | `paidan` | 单算奖金类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 105 | 发展奖 | `develop` | 经典奖金类 | 0 | 0 | 0 | 0 | 0 | 0 | 合并 |
| 106 | 商品引荐奖 | `referralaward` | 单算奖金类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 107 | 平级福利奖 | `pwelfare` | 单算奖金类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 108 | 自动报单 | `abaodan` | 商城功能类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 109 | 复购积分 | `repscore` | 分销功能类 | 0 | 0 | 0 | 0 | 0 | 0 | **无实现** |
| 110 | 交易所 | `exchange` | 商城功能类 | 1 | 1 | 1 | 2674 | 11 | 0 | 正常 |

## 七、建议修复顺序

1. **补 10 张缺失表**：优先 `bbfx_turntable_lottery_activity*`、`bbfx_scoreshop_goods_spec*`、`bbfx_sign_rule`，按代码字段反推 DDL，写回 `database/schema.sql`；
2. **处理 7 个空插件**：无业务规则的先将注册表 `status` 置 0 下线，避免空白入口；`takeaway`/`paidan`/`pwelfare` 从历史版本补齐代码；
3. **清理遗留**：删除或归档 `turntable_lottery` 旧目录、确认 `yabonus` 归属、删除 `UserModel` 悬空 import；
4. **保留体检脚本**：把 `php -l`、表引用校验、模型引用校验固化为发布前检查，防止再次出现“代码引用了不存在的表”；
5. **PHP 8 升级另行立项**：当前维持 PHP 7.2，不在本轮范围。

---

> 本报告基于静态扫描与库结构比对，不覆盖需要运行期数据才能验证的业务逻辑正确性（如奖励金额、结算幂等、并发扣减）。
