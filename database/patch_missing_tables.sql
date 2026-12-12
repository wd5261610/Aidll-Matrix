-- ============================================================================
-- Aidll Matrix · P0 缺失表补丁
-- 生成日期: 2026-12-12
-- 依据    : 静态分析代码中 Db::name() 的实际读写字段（见 docs/PLUGIN_AUDIT.md）
-- 目标库  : 表前缀 fa_，字符集 utf8（与现有 bbfx 业务表一致）
-- 使用方式: mysql -u USER -p DB_NAME < database/patch_missing_tables.sql
-- 说明    : 全部使用 CREATE TABLE IF NOT EXISTS，可重复执行，不影响已有数据。
--           其中 bbfx_adopt_order / bbfx_land_order 代码仅做 count 存在性判断，
--           没有写入逻辑，字段按通用订单表设计，后续若接入业务需再补字段。
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- 1. 积分商城：商品规格（对应 application/api/controller/scoreshop/Goods.php）
--    字段：id / uniacid / goods_id / name
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_scoreshop_goods_spec` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '积分商品ID',
  `name` varchar(100) DEFAULT NULL COMMENT '规格名称',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_goods` (`uniacid`, `goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品规格表';

-- ---------------------------------------------------------------------------
-- 2. 积分商城：商品规格项
--    字段：id / uniacid / goods_id / pid / name
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_scoreshop_goods_spec_item` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '积分商品ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '所属规格ID',
  `name` varchar(100) DEFAULT NULL COMMENT '规格项名称',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_goods_pid` (`uniacid`, `goods_id`, `pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品规格项表';

-- ---------------------------------------------------------------------------
-- 3. 积分商城：规格 SKU（读取 price/score/stock/thumb/sku，库存汇总用 stock）
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_scoreshop_goods_spec_sku` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '积分商品ID',
  `sku` text COMMENT '规格组合ID（JSON）',
  `sku_name` varchar(255) DEFAULT NULL COMMENT '规格组合名称',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '兑换价格',
  `score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '所需积分',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `thumb` varchar(255) DEFAULT NULL COMMENT 'SKU 图片',
  `original_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '原价',
  `weight` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '重量',
  `volume` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '体积',
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '成本价',
  `product_code` varchar(255) DEFAULT NULL COMMENT '商品编码',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_goods` (`uniacid`, `goods_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品规格SKU表';

-- ---------------------------------------------------------------------------
-- 4. 签到规则（admin/controller/bbfxshop/Config.php: getSignrule/signPost/sign_del）
--    按 uniacid + type + day 查询与去重，type：1=连续签到, 2=累计签到
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_sign_rule` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '规则类型:1=连续签到,2=累计签到',
  `day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '签到天数',
  `integral` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '奖励积分',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_type_day` (`uniacid`, `type`, `day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='签到规则表';

-- ---------------------------------------------------------------------------
-- 5. 扫码验真订单（common/model/bbfxshop/Skqrcode.php）
--    支付回调按 order_no 查询，写入 status/paytype/paytime，结算用 jiesuan_status
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_skqrcode_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(50) NOT NULL DEFAULT '' COMMENT '订单号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '支付金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=已支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付方式',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `jiesuan_status` int(10) NOT NULL DEFAULT '0' COMMENT '结算状态:0=未结算,1=已结算',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_order_no` (`order_no`),
  KEY `idx_uniacid_user` (`uniacid`, `user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='扫码验真订单表';

-- ---------------------------------------------------------------------------
-- 6. 转盘抽奖活动配置（admin/controller/bbfxshop/turntable_lottery/Config.php）
--    单站点单条配置，prize 为序列化奖品数组，starttime/endtime 为可 strtotime 的字符串
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_turntable_lottery_activity` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `rule` text COMMENT '活动规则（富文本）',
  `image` varchar(255) DEFAULT NULL COMMENT '活动背景图',
  `starttime` varchar(30) DEFAULT NULL COMMENT '开始时间',
  `endtime` varchar(30) DEFAULT NULL COMMENT '结束时间',
  `condition_type` int(10) NOT NULL DEFAULT '0' COMMENT '参与条件:1=当日有订单',
  `prize_type` int(10) NOT NULL DEFAULT '0' COMMENT '奖品类型:1=销售额比例',
  `prize` text COMMENT '奖品配置（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid` (`uniacid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='转盘抽奖活动配置表';

-- ---------------------------------------------------------------------------
-- 7. 转盘抽奖记录（TurntableLottery::luckdraw 写入，后台按 uniacid/user_id 列表）
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_turntable_lottery_activity_record` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '活动ID',
  `prize_type` int(10) NOT NULL DEFAULT '0' COMMENT '奖品类型',
  `prize` text COMMENT '中奖数据（序列化）',
  `prize_title` varchar(100) DEFAULT NULL COMMENT '奖品名称',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待发放,1=已发放',
  `info` text COMMENT '活动快照（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '抽奖时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_user_time` (`uniacid`, `user_id`, `createtime`),
  KEY `idx_pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='转盘抽奖记录表';

-- ---------------------------------------------------------------------------
-- 8. 用户业绩（common/model/bbfxshop/User.php: 按 uniacid+user_id+type+date 查询）
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_user_achievement` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '业绩类型:1=个人',
  `date` date DEFAULT NULL COMMENT '业绩日期',
  `achievement` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '业绩金额',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid_user_type_date` (`uniacid`, `user_id`, `type`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='用户业绩表';

-- ---------------------------------------------------------------------------
-- 9. 领养类订单（TurntableLottery::isMeetconditions 仅做 count 判断）
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_adopt_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(50) NOT NULL DEFAULT '' COMMENT '订单号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '订单状态',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付方式',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_order_no` (`order_no`),
  KEY `idx_uniacid_user_status` (`uniacid`, `user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='领养类订单表';

-- ---------------------------------------------------------------------------
-- 10. 土地类订单（同上，仅做 count 判断）
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_land_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(50) NOT NULL DEFAULT '' COMMENT '订单号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '订单状态',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付方式',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_order_no` (`order_no`),
  KEY `idx_uniacid_user_status` (`uniacid`, `user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='土地类订单表';

SET FOREIGN_KEY_CHECKS = 1;
