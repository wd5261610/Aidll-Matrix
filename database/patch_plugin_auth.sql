-- ============================================================================
-- Aidll Matrix · 新插件后台接口权限补丁
-- 生成日期: 2026-12-12
-- 依据    : application/admin/controller/bbfxshop/Base.php 的 $path（去掉 bbfxshop/ 前缀）
--           与已有插件（如 luckywheel/config/set）的 type=1 规则格式一致
-- 使用方式: mysql -u USER -p DB_NAME < database/patch_plugin_auth.sql
-- 说明    : 仅补 type=1 的 Ajax 接口规则，不新增 type=0 页面节点，
--           因为后台 SPA 尚未包含这 7 个插件的页面。
--           可重复执行：已存在的 rule 会通过 NOT EXISTS 跳过。
--           含 7 个骨架插件与 yabonus（业绩分红）共 16 条规则。
-- ============================================================================

SET NAMES utf8mb4;

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '商品库配置读取', 0, 'glibrary/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'glibrary/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '商品库配置保存', 0, 'glibrary/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'glibrary/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '外卖配送配置读取', 0, 'takeaway/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'takeaway/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '外卖配送配置保存', 0, 'takeaway/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'takeaway/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '排单奖配置读取', 0, 'paidan/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'paidan/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '排单奖配置保存', 0, 'paidan/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'paidan/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '排单奖用户列表', 0, 'paidan/user/index', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'paidan/user/index' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '商品引荐奖配置读取', 0, 'referralaward/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'referralaward/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '商品引荐奖配置保存', 0, 'referralaward/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'referralaward/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '平级福利奖配置读取', 0, 'pwelfare/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'pwelfare/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '平级福利奖配置保存', 0, 'pwelfare/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'pwelfare/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '自动报单配置读取', 0, 'abaodan/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'abaodan/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '自动报单配置保存', 0, 'abaodan/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'abaodan/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '复购积分配置读取', 0, 'repscore/config/get', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'repscore/config/get' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '复购积分配置保存', 0, 'repscore/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'repscore/config/set' AND `type` = 1);

INSERT INTO `fa_bbfx_auth` (`name`, `pid`, `rule`, `type`, `sort`)
SELECT '业绩分红配置保存', 0, 'yabonus/config/set', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fa_bbfx_auth` WHERE `rule` = 'yabonus/config/set' AND `type` = 1);
