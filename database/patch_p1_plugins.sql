-- ============================================================================
-- Aidll Matrix · P1 空插件后端骨架建表补丁
-- 生成日期: 2026-12-12
-- 说明    : 为 4 个原本没有任何配置表的插件补充配置表；
--           takeaway(takeaway)、paidan(paidan/paidan_user)、pwelfare(below_welfare)
--           三张表已存在于生产库与 schema.sql，无需重复创建。
-- 使用方式: mysql -u USER -p DB_NAME < database/patch_p1_plugins.sql
-- 特性    : CREATE TABLE IF NOT EXISTS，可重复执行。
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- 商品库 glibrary
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_glibrary` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `rule` text COMMENT '商品库规则（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid` (`uniacid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='商品库配置表';

-- ---------------------------------------------------------------------------
-- 商品引荐奖 referralaward
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_referralaward` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `reward_rule` text COMMENT '引荐奖励规则（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid` (`uniacid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='商品引荐奖配置表';

-- ---------------------------------------------------------------------------
-- 自动报单 abaodan
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_abaodan` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `rule` text COMMENT '报单规则（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid` (`uniacid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='自动报单配置表';

-- ---------------------------------------------------------------------------
-- 复购积分 repscore
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `fa_bbfx_repscore` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `ratio` decimal(5,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '积分比例(%)',
  `rule` text COMMENT '复购积分规则（序列化）',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_uniacid` (`uniacid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='复购积分配置表';

SET FOREIGN_KEY_CHECKS = 1;
