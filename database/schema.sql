-- Aidll Matrix database schema (structure only)
-- Generated from production database aidll_cn; no business data is included.
-- Import with: mysql -u USER -p DB_NAME < database/schema.sql
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `fa_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `username` varchar(20) DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
  `password` varchar(32) DEFAULT '' COMMENT '密码',
  `salt` varchar(30) DEFAULT '' COMMENT '密码盐',
  `avatar` varchar(255) DEFAULT '' COMMENT '头像',
  `email` varchar(100) DEFAULT '' COMMENT '电子邮箱',
  `mobile` varchar(11) DEFAULT '' COMMENT '手机号码',
  `loginfailure` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '失败次数',
  `logintime` bigint(16) DEFAULT NULL COMMENT '登录时间',
  `loginip` varchar(50) DEFAULT NULL COMMENT '登录IP',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `token` varchar(59) DEFAULT '' COMMENT 'Session标识',
  `status` varchar(30) NOT NULL DEFAULT 'normal' COMMENT '状态',
  `role_id` int(10) NOT NULL DEFAULT '0',
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `dqtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '到期时间',
  `order_notify` int(10) NOT NULL DEFAULT '1' COMMENT '订单通知',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_admin_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_admin_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '1' COMMENT '平台ID',
  `admin_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '管理员ID',
  `username` varchar(30) DEFAULT '' COMMENT '管理员名字',
  `url` varchar(1500) DEFAULT '' COMMENT '操作页面',
  `title` varchar(100) DEFAULT '' COMMENT '日志标题',
  `content` longtext NOT NULL COMMENT '内容',
  `ip` varchar(50) DEFAULT '' COMMENT 'IP',
  `useragent` varchar(255) DEFAULT '' COMMENT 'User-Agent',
  `info` longtext COMMENT '操作相关json数据',
  `createtime` bigint(16) DEFAULT NULL COMMENT '操作时间',
  `is_restore` int(10) NOT NULL DEFAULT '0' COMMENT '日志操作:-1=不可恢复,0=待恢复,1=已恢复',
  `search` varchar(2000) DEFAULT NULL COMMENT '搜索数据',
  PRIMARY KEY (`id`),
  KEY `name` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COMMENT='管理员日志表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_area`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_area` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `pid` int(10) DEFAULT NULL COMMENT '父id',
  `shortname` varchar(100) DEFAULT NULL COMMENT '简称',
  `name` varchar(100) DEFAULT NULL COMMENT '名称',
  `mergename` varchar(255) DEFAULT NULL COMMENT '全称',
  `level` tinyint(4) DEFAULT NULL COMMENT '层级:1=省,2=市,3=区/县',
  `pinyin` varchar(100) DEFAULT NULL COMMENT '拼音',
  `code` varchar(100) DEFAULT NULL COMMENT '长途区号',
  `zip` varchar(100) DEFAULT NULL COMMENT '邮编',
  `first` varchar(50) DEFAULT NULL COMMENT '首字母',
  `lng` varchar(100) DEFAULT NULL COMMENT '经度',
  `lat` varchar(100) DEFAULT NULL COMMENT '纬度',
  PRIMARY KEY (`id`),
  KEY `pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='地区表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_attachment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_attachment` (
  `id` int(20) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `category` varchar(50) DEFAULT '' COMMENT '类别',
  `category_id` int(10) NOT NULL DEFAULT '0',
  `admin_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '管理员ID',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '会员ID',
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `url` varchar(255) DEFAULT '' COMMENT '物理路径',
  `imagewidth` varchar(30) DEFAULT '' COMMENT '宽度',
  `imageheight` varchar(30) DEFAULT '' COMMENT '高度',
  `imagetype` varchar(30) DEFAULT '' COMMENT '图片类型',
  `imageframes` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '图片帧数',
  `filename` varchar(100) DEFAULT '' COMMENT '文件名称',
  `filesize` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '文件大小',
  `mimetype` varchar(100) DEFAULT '' COMMENT 'mime类型',
  `extparam` varchar(255) DEFAULT '' COMMENT '透传数据',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建日期',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `uploadtime` bigint(16) DEFAULT NULL COMMENT '上传时间',
  `storage` varchar(100) NOT NULL DEFAULT 'local' COMMENT '存储位置',
  `sha1` varchar(40) DEFAULT '' COMMENT '文件 sha1编码',
  `is_user` int(10) NOT NULL DEFAULT '0',
  `oss_domain` varchar(255) NOT NULL DEFAULT '' COMMENT 'OSS域名	',
  `check_status` int(10) NOT NULL DEFAULT '1' COMMENT '图片检测:1=通过,0=拒绝',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='附件表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_auth_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_auth_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父组别',
  `name` varchar(100) DEFAULT '' COMMENT '组名',
  `rules` text NOT NULL COMMENT '规则ID',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `status` varchar(30) DEFAULT '' COMMENT '状态',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='分组表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_auth_group_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_auth_group_access` (
  `uid` int(10) unsigned NOT NULL COMMENT '会员ID',
  `group_id` int(10) unsigned NOT NULL COMMENT '级别ID',
  UNIQUE KEY `uid_group_id` (`uid`,`group_id`),
  KEY `uid` (`uid`),
  KEY `group_id` (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='权限分组表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_auth_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_auth_rule` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('menu','file') NOT NULL DEFAULT 'file' COMMENT 'menu为菜单,file为权限节点',
  `pid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父ID',
  `name` varchar(100) DEFAULT '' COMMENT '规则名称',
  `title` varchar(50) DEFAULT '' COMMENT '规则名称',
  `icon` varchar(50) DEFAULT '' COMMENT '图标',
  `url` varchar(255) DEFAULT '' COMMENT '规则URL',
  `condition` varchar(255) DEFAULT '' COMMENT '条件',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `ismenu` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '是否为菜单',
  `menutype` enum('addtabs','blank','dialog','ajax') DEFAULT NULL COMMENT '菜单类型',
  `extend` varchar(255) DEFAULT '' COMMENT '扩展属性',
  `py` varchar(30) DEFAULT '' COMMENT '拼音首字母',
  `pinyin` varchar(100) DEFAULT '' COMMENT '拼音',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `weigh` int(10) NOT NULL DEFAULT '0' COMMENT '权重',
  `status` varchar(30) DEFAULT '' COMMENT '状态',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`) USING BTREE,
  KEY `pid` (`pid`),
  KEY `weigh` (`weigh`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COMMENT='节点表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `version_name` varchar(100) NOT NULL,
  `version` int(10) NOT NULL,
  `sversion` int(10) NOT NULL DEFAULT '0',
  `sversion_name` varchar(100) DEFAULT NULL,
  `a_version_name` varchar(100) DEFAULT NULL COMMENT '安卓APP端版本名称',
  `a_version` varchar(100) DEFAULT NULL COMMENT '安卓APP端版本号',
  `a_bversion` varchar(100) DEFAULT NULL COMMENT '安卓基座版本',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_aabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_aabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `reward_rate` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励比例（资金池金额的百分比）',
  `rule` text COMMENT '奖励规则',
  `jiesuan_date` int(10) NOT NULL DEFAULT '1' COMMENT '指定发放日期，每月某日',
  `jiesuan_confirm` int(10) NOT NULL DEFAULT '0' COMMENT '结算确认:1=开启,0=关闭',
  `jiesuan_confirm_user` varchar(1000) DEFAULT NULL COMMENT '结算确认用户',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_aabonus_confirm_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_aabonus_confirm_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sdate` date DEFAULT NULL COMMENT '指定发放日期',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '确认时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_abonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_abonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `abonus_rule` int(10) NOT NULL DEFAULT '1' COMMENT '分红规则:1=商品分红,2=订单分红',
  `is_abonus_gld` int(10) NOT NULL DEFAULT '0' COMMENT '高等级拿低等级:1=开启,0=关',
  `is_abonus_out_amount` int(10) NOT NULL DEFAULT '0' COMMENT '分红出局金额:1=开启,0=关闭',
  `settlement_abonus_stype` int(10) NOT NULL DEFAULT '0' COMMENT '分红结算类型:0=立即发放,1=日结周发,2=日结月发',
  `abonus` text COMMENT '分红配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_activity`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_activity` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `is_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '活动审核:1=开启,0=关闭',
  `edit_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '活动编辑审核:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_activity_baoming`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_activity_baoming` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `activity_id` int(10) NOT NULL DEFAULT '0' COMMENT '活动ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单号',
  `balance` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '抵扣余额',
  `baoming_fee` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '报名费',
  `realname` varchar(100) DEFAULT NULL COMMENT '姓名',
  `mobile` varchar(100) DEFAULT NULL COMMENT '电话',
  `sex` int(10) NOT NULL DEFAULT '1' COMMENT '性别:1=男,2=女',
  `jiesuan_status` int(10) NOT NULL DEFAULT '0' COMMENT '结算状态:0=待结算,1=已结算',
  `jiesuan_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '结算时间',
  `is_pay` int(10) NOT NULL DEFAULT '0' COMMENT '报名支付:1=已支付,0=未支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型',
  `paytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `info` text COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `hexiao_status` int(10) NOT NULL DEFAULT '0' COMMENT '核销状态:0=待核销,1=已核销',
  `hexiao_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '核销时间',
  `hexiao_code` varchar(100) DEFAULT NULL COMMENT '核销码',
  `is_cumulative_fanhuan` int(10) NOT NULL DEFAULT '0' COMMENT '累计返还:1=完成,0=未完成',
  `is_sreturn` int(10) NOT NULL DEFAULT '0' COMMENT '静态返还',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_activity_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_activity_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `title` varchar(100) DEFAULT NULL COMMENT '活动标题',
  `baoming_fee` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '报名费',
  `poster_image` varchar(255) DEFAULT NULL COMMENT '海报图片',
  `slide_images` text COMMENT '轮播图',
  `slide_videos` text COMMENT '轮播视频',
  `advert_image` varchar(255) DEFAULT NULL COMMENT '广告图',
  `starttime` bigint(16) NOT NULL DEFAULT '0' COMMENT '开始时间',
  `endtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `bm_stime` bigint(16) NOT NULL DEFAULT '0' COMMENT '报名开始时间',
  `bm_etime` bigint(16) NOT NULL DEFAULT '0' COMMENT '报名结束时间',
  `baoming_total` int(10) NOT NULL DEFAULT '0' COMMENT '报名人数',
  `virtual_baoming` int(10) NOT NULL DEFAULT '0' COMMENT '虚拟报名人数',
  `detail_images` text COMMENT '详情图片',
  `mobile` varchar(100) DEFAULT NULL COMMENT '联系电话',
  `music` varchar(255) DEFAULT NULL COMMENT '音乐',
  `address` varchar(255) DEFAULT NULL COMMENT '活动地址',
  `detail_address` varchar(255) DEFAULT NULL COMMENT '详细地址',
  `lat` double NOT NULL DEFAULT '0' COMMENT '纬度',
  `lng` double NOT NULL DEFAULT '0' COMMENT '经度',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=启用,0=禁用',
  `sh_status` int(10) NOT NULL DEFAULT '1' COMMENT '审核状态:0=待审核,1=通过,2=驳回',
  `sh_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `browse` int(10) NOT NULL DEFAULT '0' COMMENT '浏览人数',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `image` varchar(255) DEFAULT NULL COMMENT '活动图片',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '活动类型:1=线下活动,2=线上活动',
  `is_public` int(10) NOT NULL DEFAULT '1' COMMENT '公开活动:1=是,0=否',
  `is_hexiao` int(10) NOT NULL DEFAULT '0' COMMENT '活动核销:1=开启,0=关闭',
  `baoming_user_scroll` int(10) NOT NULL DEFAULT '0' COMMENT '报名用户滚动:1=开启,0=关闭',
  `plugin` longtext COMMENT '插件数据',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_agent`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_agent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '代理级别:1=省级,2=市级,3=区级,4=街道',
  `become_agent` int(10) NOT NULL DEFAULT '1' COMMENT '成为代理商条件:1=购买商品,2=消费金额,3=单笔消费,4=申请',
  `become_purchase_money` text COMMENT '代理商条件消费金额',
  `become_goods` text COMMENT '代理商条件购买商品',
  `commission_received_type` int(10) NOT NULL DEFAULT '1' COMMENT '到账时间:1=订单付款后,2=订单完成后',
  `become_order_type` int(10) NOT NULL DEFAULT '1' COMMENT '消费条件统计的方式:1=订单付款后,2=订单完成后',
  `settlement_type` int(10) NOT NULL DEFAULT '1' COMMENT '收益结算:1=结算到佣金,2=结算到余额',
  `agent_rule` int(10) NOT NULL DEFAULT '0' COMMENT '详细规则:1=开启,0=关闭',
  `agent_reward` text COMMENT '佣金配置',
  `is_show_yx` int(10) NOT NULL DEFAULT '0' COMMENT '代理协议:0=隐藏1=显示,',
  `xy_title` varchar(100) DEFAULT NULL COMMENT '代理协议名称',
  `xy_content` text COMMENT '代理协议内容',
  `address_type` int(10) NOT NULL DEFAULT '0' COMMENT '地址类型:0=订单收货地址,1=用户所属区域',
  `is_jicha` int(10) NOT NULL DEFAULT '0' COMMENT '代理级差:1=开启,0=关闭',
  `is_deputy_city_agent` int(10) NOT NULL DEFAULT '0' COMMENT '副市级代理:1=开启,0=关闭',
  `achievement_subsidy` text COMMENT '业绩补贴',
  `commission_calculation_mode` int(10) NOT NULL DEFAULT '0' COMMENT '佣金计算模式:0=按商品计算,1=按订单计算',
  `agent_develop_reward` text COMMENT '代理发展奖',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_agent_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_agent_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `province` varchar(100) DEFAULT NULL COMMENT '省份',
  `city` varchar(100) DEFAULT NULL COMMENT '城区',
  `area` varchar(100) DEFAULT NULL COMMENT '区县',
  `street` varchar(100) DEFAULT NULL COMMENT '街道',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '代理级别:1=省级,2=市级,3=区级,4=街道',
  `is_deputy_city_agent` int(10) NOT NULL DEFAULT '0' COMMENT '副市级代理:1=是,0=否',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_apabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_apabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `show_month_income` int(10) NOT NULL DEFAULT '0' COMMENT '显示本月管理奖:1=是,0=否',
  `remove_daqu` int(10) NOT NULL DEFAULT '0' COMMENT '去除大区业绩:1=开启,0=关闭',
  `jiesuan_day` int(10) NOT NULL DEFAULT '1' COMMENT '分红结算日',
  `achievement_jisuan` int(10) NOT NULL DEFAULT '1' COMMENT '业绩计算:1=月业绩,2=季业绩,3=年业绩',
  `rule` text NOT NULL COMMENT '规则配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_apopup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_apopup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '单页名称',
  `thumb` varchar(255) NOT NULL COMMENT '单页图片',
  `link` text NOT NULL COMMENT '跳转链接',
  `width` int(10) unsigned NOT NULL DEFAULT '80' COMMENT '宽度',
  `height` int(10) unsigned NOT NULL DEFAULT '80' COMMENT '高度',
  `tanchu` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '弹出次数,0为不限制',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `is_gzh_show` int(10) NOT NULL DEFAULT '0' COMMENT '公众号网页展示:1=是,0=否',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_apopup_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_apopup_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '单页ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_apopup_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_apopup_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `mode` int(10) NOT NULL DEFAULT '0' COMMENT '展示类型:0=重叠展示,1=轮播展示',
  `width` int(10) NOT NULL DEFAULT '80' COMMENT '宽度',
  `height` int(10) NOT NULL DEFAULT '60' COMMENT '高度',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_atransfer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_atransfer` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `zhitui_user_atransfer` int(10) NOT NULL DEFAULT '0' COMMENT '直推用户业绩转移:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_atransfer_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_atransfer_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `m_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '转移用户ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '转移业绩',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `f_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '直推用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=自身直推业绩转移,1=直推用户业绩转移',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_attachment_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_attachment_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '分类名称',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_auth`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_auth` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `pid` int(10) DEFAULT NULL,
  `rule` varchar(255) DEFAULT NULL,
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '0 页面 1 Ajax请求',
  `sort` int(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=626 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_bargain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_bargain` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `slide` text COMMENT '轮播图',
  `description` longtext COMMENT '砍价说明',
  `qun_qrcode` varchar(255) DEFAULT NULL COMMENT '群二维码',
  `qun_banner` varchar(255) DEFAULT NULL COMMENT '群背景',
  `slide1` text COMMENT '轮播图1',
  `slide2` text COMMENT '轮播图',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_bargain_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_bargain_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `buy_interval_day` int(10) NOT NULL DEFAULT '0' COMMENT '购买间隔天数',
  `effective_day` int(10) NOT NULL DEFAULT '0' COMMENT '有效天数',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '砍价库存',
  `s_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '起始价格',
  `e_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '最低价',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '当前价格',
  `rule` text COMMENT '砍价规则',
  `check_num` int(10) NOT NULL DEFAULT '0' COMMENT '查看数量',
  `virtual_check_num` int(10) NOT NULL DEFAULT '0' COMMENT '虚拟浏览',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=上架.0=下架',
  `stime` bigint(16) NOT NULL DEFAULT '0' COMMENT '开始时间',
  `etime` bigint(16) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `use_desc` text COMMENT '使用说明',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `zhiding` int(10) NOT NULL DEFAULT '0' COMMENT '置顶:1=是,0=否',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_bargain_goods_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_bargain_goods_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_bargain_goods_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_bargain_goods_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `bargain_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '砍价商品ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '砍价金额',
  `o_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '原价',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_base`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_base` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `title` varchar(20) DEFAULT NULL COMMENT '平台名称',
  `logo` varchar(500) DEFAULT NULL,
  `is_wxpay` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启微信支付',
  `theme_color` varchar(10) NOT NULL DEFAULT '#ff5555',
  `font_color` varchar(10) NOT NULL DEFAULT '#ffffff',
  `btn_color` varchar(100) NOT NULL DEFAULT '#ff5555' COMMENT '按钮颜色',
  `is_open` int(10) NOT NULL DEFAULT '1' COMMENT '是否开启服务 1是 2否',
  `ad_unitId` varchar(200) DEFAULT NULL COMMENT '广告位ID',
  `ad_bannar_unitId` varchar(200) DEFAULT NULL,
  `ad_dbannar_unitId` varchar(200) DEFAULT NULL,
  `ad_mbannar_unitId` varchar(200) DEFAULT NULL,
  `ad_interstitialAd_unitId` varchar(200) DEFAULT NULL,
  `is_adunitId` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启激励视频广告',
  `integral` int(10) NOT NULL DEFAULT '0' COMMENT '广告奖励积分',
  `is_balancepay` int(10) NOT NULL DEFAULT '0' COMMENT '余额支付 1 开启',
  `is_sign` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启签到',
  `first_reward` int(10) NOT NULL DEFAULT '0' COMMENT '首次签到奖励',
  `daily_reward` int(10) NOT NULL DEFAULT '0' COMMENT '日常签到奖励',
  `share_title` varchar(20) DEFAULT NULL,
  `share_desc` varchar(200) DEFAULT NULL,
  `share_img` varchar(200) DEFAULT NULL,
  `text_replace` longtext COMMENT '文字替换',
  `appid` varchar(100) DEFAULT NULL COMMENT '公众号appid',
  `appsecret` varchar(100) DEFAULT NULL COMMENT '公众号AppSecret',
  `is_recharge` int(10) NOT NULL DEFAULT '0' COMMENT '开启充值 1 开启 0 关闭',
  `recharge_ratio` decimal(10,2) unsigned NOT NULL DEFAULT '1.00' COMMENT '充值比例',
  `cert` text,
  `cert_key` text,
  `is_task` int(10) NOT NULL DEFAULT '1',
  `task_num` int(11) NOT NULL DEFAULT '-1',
  `is_subscribemsg` int(11) NOT NULL DEFAULT '0',
  `subscribemsg` text,
  `admin` text,
  `stock_remind_num` int(11) NOT NULL DEFAULT '0',
  `access_token` varchar(255) DEFAULT NULL,
  `access_token_time` int(11) NOT NULL DEFAULT '0',
  `wx_access_token` varchar(255) DEFAULT NULL,
  `wx_access_token_time` int(11) NOT NULL DEFAULT '0',
  `is_pian` int(11) NOT NULL DEFAULT '0',
  `notice_type` int(10) NOT NULL DEFAULT '1' COMMENT '1 小程序订阅消息  2 公众号模板消息',
  `wx_appid` varchar(255) DEFAULT NULL,
  `wx_secret` varchar(255) DEFAULT NULL,
  `wx_domain` varchar(255) DEFAULT NULL,
  `updatenotice_tips` varchar(500) DEFAULT NULL COMMENT '前端更新订阅提示',
  `updatenotice_status` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '更新通知状态:1=开启,0=关闭',
  `is_forcemobile` int(10) NOT NULL DEFAULT '0' COMMENT '强制获取手机号:1=开启,0=关闭',
  `service_agreement` longtext COMMENT '服务协议',
  `privacy_agreement` text COMMENT '隐私协议',
  `login_bg` varchar(255) DEFAULT NULL COMMENT '登录背景',
  `block_tips` varchar(255) DEFAULT NULL COMMENT '拉黑提示',
  `platform_close_tips` varchar(255) DEFAULT NULL COMMENT '平台关闭提示',
  `texts` text COMMENT '文字替换',
  `printer` text COMMENT '打印设置',
  `orderset` text COMMENT '订单配置',
  `goodsset` text COMMENT '商品设置',
  `sms` text COMMENT '短信配置',
  `withdrawal` text COMMENT '提现配置',
  `is_pay_password` int(10) NOT NULL DEFAULT '0' COMMENT '支付密码:1=开启,0=关闭',
  `is_gzh_login` int(10) NOT NULL DEFAULT '0' COMMENT '公众号登录:1=开启,0=关闭',
  `order_oper` int(10) unsigned NOT NULL DEFAULT '1',
  `kefu_link` text COMMENT '客服链接',
  `login_template` int(10) NOT NULL DEFAULT '0' COMMENT '登录模板:0=默认模板,1=模板二',
  `category_template` int(10) NOT NULL DEFAULT '0' COMMENT '分类模板:0=模板一,1=模板二',
  `buylevel_tips` varchar(255) DEFAULT NULL COMMENT '购买商品等级不足提示',
  `fenxiao_template` int(10) NOT NULL DEFAULT '2' COMMENT '分销中心样式',
  `wxapp_login` varchar(100) NOT NULL DEFAULT '0' COMMENT '小程序端登录:0=小程序登录,1=验证码登录,2=手机号授权登录,3=账号密码登录',
  `recharge` text COMMENT '充值配置',
  `store` text COMMENT '门店设置',
  `data` longtext COMMENT '数据',
  `hide_close_plugin` int(10) NOT NULL DEFAULT '0' COMMENT '隐藏关闭应用:1=是,0=否',
  `is_alipay` int(10) NOT NULL DEFAULT '0' COMMENT '支付宝支付:1=开启,0=关闭',
  `new_order_id` int(10) NOT NULL DEFAULT '0' COMMENT '新订单ID',
  `is_merch_transfer_new` int(10) NOT NULL DEFAULT '0' COMMENT '商家转账到零钱新版本:1=开启,0=关闭',
  `bg_color` varchar(100) NOT NULL DEFAULT '#F1F8F4' COMMENT '背景色',
  `top_bg` varchar(255) NOT NULL DEFAULT '/assets/images/newui/mobile/page_bg.png' COMMENT '顶部背景',
  `merch_transfer_scene` varchar(20) NOT NULL DEFAULT '1005' COMMENT '微信商家转账场景',
  `is_cashpay` int(10) NOT NULL DEFAULT '0' COMMENT '线下支付:1=开启,0=关闭',
  `gzh_template_msg` text COMMENT '公众号模板消息',
  `uid_prefix` varchar(100) DEFAULT NULL COMMENT '用户ID前缀',
  `telephone` varchar(100) DEFAULT NULL COMMENT '电话',
  `is_recharge_balance` int(10) NOT NULL DEFAULT '1' COMMENT '余额充值:1=开启,0=关闭',
  `recharge_score_ratio` int(10) NOT NULL DEFAULT '1' COMMENT '积分充值比例',
  `recharge_score` text COMMENT '积分充值设置',
  `plugin_collect` text COMMENT '积分充值设置',
  `app_login` varchar(100) NOT NULL DEFAULT '1' COMMENT 'app登录:1=验证码登录,3=账号密码登录',
  `h5_login` varchar(100) NOT NULL DEFAULT '1' COMMENT 'H5登录:1=验证码登录,3=账号密码登录',
  `goods_detail_style` int(10) NOT NULL DEFAULT '0' COMMENT '商品详情样式:0=样式1,1=样式2',
  `login_password_update_type` int(10) NOT NULL DEFAULT '0' COMMENT '登录密码修改方式:0=短信验证修改,1=直接修改',
  `pay_tip` text COMMENT '支付提示',
  `pay_call_text` text COMMENT '支付拨号按钮',
  `backend_notice` text COMMENT '后台公告',
  `backend_notice_image` varchar(255) DEFAULT NULL COMMENT '后台公告图片',
  `backend_notice_image_link` varchar(255) DEFAULT NULL COMMENT '后台公告图片链接',
  `register_required_sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '注册需要绑定上级:1=开启,0=关闭',
  `is_scorepay` int(10) NOT NULL DEFAULT '0' COMMENT '积分支付:1=开启,0=关闭',
  `goods_detail_fontsize` int(10) NOT NULL DEFAULT '1' COMMENT '商品详情字体:1=正常',
  `is_repurchase_currency_deduct` int(10) NOT NULL DEFAULT '1' COMMENT '复购金抵扣:1=开启,0=关闭',
  `yuyu_time_period` varchar(1000) DEFAULT NULL COMMENT '预约时间段',
  `plugin_xieyi` varchar(500) DEFAULT NULL COMMENT '插件协议同意',
  `software_license_popup` int(10) NOT NULL DEFAULT '0' COMMENT '软件许可弹窗',
  `shopping_cart_btn_bg` varchar(255) NOT NULL DEFAULT 'linear-gradient(to right, #F6CF00 0%, #FE9706 100%)' COMMENT '购物车按钮背景色',
  `buy_btn_bg` varchar(255) NOT NULL DEFAULT 'linear-gradient(to right, #FF7606 0%, #FE4C07 100%)' COMMENT '购买按钮背景色',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_below_welfare`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_below_welfare` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `reward` text COMMENT '奖励配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_capitalpool`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_capitalpool` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `abonus_money` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT '资金池金额',
  `capital_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '资金比例',
  `capital_settlement_type` int(10) NOT NULL DEFAULT '1' COMMENT '资金结算:1=付款后结算,2=完成后结算,3=每进指定单量计算',
  `capital_settlement_order` int(10) NOT NULL DEFAULT '0' COMMENT '资金池结算单量',
  `capital_settlement_finally_order` int(10) NOT NULL DEFAULT '0' COMMENT '最后结算资金池订单',
  `settlement_type` int(10) NOT NULL DEFAULT '0' COMMENT '结算类型:0=手动结算,1=每月结算,2=每季结算,3=每年结算',
  `manual_abonus` text COMMENT '手动分红',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_capitalpool_money_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_capitalpool_money_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `title` varchar(255) DEFAULT NULL COMMENT '标题',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动金额',
  `before` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动前',
  `after` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动后',
  `extend` varchar(255) DEFAULT NULL,
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cashlottery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cashlottery` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `lottery_method` varchar(255) DEFAULT NULL COMMENT '抽奖方式:0=每天抽奖(1次),1=消费抽奖',
  `lottery_consume_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '抽奖消费金额',
  `lottery_stime` bigint(16) NOT NULL DEFAULT '0' COMMENT '抽奖开启时间',
  `everyday_lottery_incentivead` int(10) NOT NULL DEFAULT '0' COMMENT '每天抽奖看激励广告:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cashlottery_reward`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cashlottery_reward` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=固定奖励,1=随机奖励',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励金额',
  `min` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励金额',
  `max` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励金额',
  `probability` int(10) NOT NULL DEFAULT '0' COMMENT '抽中权重概率',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cashlottery_reward_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cashlottery_reward_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `out_batch_no` varchar(100) DEFAULT NULL COMMENT '提现单号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `lottery_method` int(10) NOT NULL DEFAULT '0' COMMENT '抽奖方式:0=每天免费次数抽奖,1=消费金额次数抽奖',
  `tixian_method` int(10) NOT NULL DEFAULT '0' COMMENT '提现方式:0=提现余额,1=提现到微信零钱',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '奖励ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '奖励类型',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=已打款,2=已驳回',
  `is_confirm` int(10) NOT NULL DEFAULT '-1' COMMENT '确认收款:-1=未打款,0=待收款,1=已收款',
  `confirmtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '收款时间',
  `paytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '打款时间',
  `info` text COMMENT '数据',
  `batch_id` varchar(100) DEFAULT NULL COMMENT '提现批次ID',
  `package_info` text COMMENT '提现数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_category` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '上级分类ID',
  `title` varchar(10) DEFAULT NULL COMMENT '分类名称',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '是否显示:1=显示,0=隐藏',
  `thumb` varchar(255) DEFAULT NULL COMMENT '图标',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chaoyue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chaoyue` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `port` int(10) NOT NULL DEFAULT '2000' COMMENT '端口',
  `ssl_cert` varchar(255) DEFAULT NULL COMMENT 'SSL证书文件',
  `ssl_certkey` varchar(255) DEFAULT NULL COMMENT 'SSL私钥文件',
  `tip` varchar(500) DEFAULT NULL COMMENT '聊天提示',
  `kefu_uid` varchar(500) DEFAULT NULL COMMENT '客服ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chat_dialogue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chat_dialogue` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `rid` varchar(100) DEFAULT NULL COMMENT '对话ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=朋友聊天,1=群聊天',
  `from_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '发起用户ID',
  `to_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '接收用户ID',
  `name` varchar(255) DEFAULT NULL COMMENT '会话名称',
  `from_user_status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=显示,0=隐藏',
  `to_user_status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=显示,0=隐藏',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chat_friend`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chat_friend` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `friend_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '好友用户ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待同意,1=同意,2=拒绝',
  `user_del` int(10) NOT NULL DEFAULT '0' COMMENT '删除:1=是,0=否',
  `friend_user_del` int(10) NOT NULL DEFAULT '0' COMMENT '删除:1=是,0=否',
  `shtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chat_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chat_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `from_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '发送用户ID',
  `to_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '接收用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '会话ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=文字,2=图片,3=视频,4=语音',
  `content` varchar(1000) DEFAULT NULL COMMENT '消息内容',
  `is_read` int(10) NOT NULL DEFAULT '0' COMMENT '已读:1=是,0=否',
  `readtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '已读时间',
  `from_user` varchar(1000) DEFAULT NULL COMMENT '发送用户信息',
  `to_user` varchar(1000) DEFAULT NULL COMMENT '接收用户信息',
  `is_revoke` int(10) NOT NULL DEFAULT '0' COMMENT '撤回:1=是,0=否',
  `revoketime` bigint(16) NOT NULL DEFAULT '0' COMMENT '撤回时间',
  `from_user_del` int(10) NOT NULL DEFAULT '0' COMMENT '发送用户删除:1=是,0=否',
  `to_user_del` int(10) NOT NULL DEFAULT '0' COMMENT '接收用户删除:1=是,0=否',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_chat_read`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chat_read` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `chat_id` int(10) NOT NULL DEFAULT '0' COMMENT '消息ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '对话ID',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cloud_warehouse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cloud_warehouse` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `cw_goods` varchar(1000) DEFAULT NULL COMMENT '云仓商品',
  `fanhuan_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还比例',
  `fanhuan_currency` int(10) NOT NULL DEFAULT '1' COMMENT '返还币种:1=余额,2=积分',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '云仓开启等级',
  `delayed_daozhang` int(10) NOT NULL DEFAULT '0' COMMENT '延时到账天数',
  `chuhuo_deduct_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '出货奖扣除平级奖:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cloud_warehouse_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cloud_warehouse_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `jinhuo_stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '进货库存(最多还可进多少货)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cloud_warehouse_stock_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cloud_warehouse_stock_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '云仓商品',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '操作类型',
  `item_type` int(10) NOT NULL DEFAULT '0' COMMENT '项目类型',
  `item_id` int(10) NOT NULL DEFAULT '0' COMMENT '项目ID',
  `stock` int(11) NOT NULL DEFAULT '0' COMMENT '变动库存',
  `befores` int(10) NOT NULL DEFAULT '0' COMMENT '变动前',
  `afters` int(10) NOT NULL DEFAULT '0' COMMENT '变动后',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `info` text COMMENT '数据',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '操作时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_comment_zan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_comment_zan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=商品',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '主ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contract`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contract` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '活动名称',
  `content` varchar(255) NOT NULL COMMENT '活动内容',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '合同类型:1=商品合同',
  `signing_type` int(10) NOT NULL DEFAULT '0' COMMENT '签约类型:0=强制签约,1=普通签约',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contract_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contract_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `name` varchar(100) DEFAULT NULL COMMENT '合同名称',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '合同ID',
  `og_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `content` varchar(255) NOT NULL COMMENT '合同路径',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '合同类型:1=商品合同',
  `signing_type` int(10) NOT NULL DEFAULT '0' COMMENT '签约类型:0=强制签约,1=普通签约	',
  `signingtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '签约时间',
  `signing_image` varchar(255) DEFAULT NULL COMMENT '签名图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '签约状态:0=已签约,1=未签约',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contract_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contract_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contribute_vadded`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contribute_vadded` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `current_contribute` decimal(16,6) unsigned NOT NULL DEFAULT '0.000000' COMMENT '当前贡献分',
  `current_price` decimal(16,6) unsigned NOT NULL DEFAULT '0.000000' COMMENT '当前价格',
  `user_contribute_total` decimal(16,6) unsigned NOT NULL DEFAULT '0.000000' COMMENT '增值池',
  `rewards` varchar(500) DEFAULT NULL COMMENT '奖金选择',
  `withdrawal` text COMMENT '提现配置',
  `reward_rate` int(10) NOT NULL DEFAULT '200' COMMENT '奖励比例',
  `consume_rate` int(10) NOT NULL DEFAULT '0' COMMENT '消费金额比例',
  `fundpool_rate` int(10) NOT NULL DEFAULT '0' COMMENT '增值池比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contribute_vadded_exchange_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contribute_vadded_exchange_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=余额,2=积分',
  `contribute_vadded` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '兑换贡献分',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '兑换总金额',
  `realmoney` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '实际到账',
  `service_charge` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '手续费',
  `createtime` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contribute_vadded_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contribute_vadded_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `money` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动贡献分',
  `before` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动前',
  `after` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动后',
  `remark` varchar(100) DEFAULT NULL COMMENT '备注',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `info` longtext COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_contribution`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contribution` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `source` text COMMENT '贡献值来源',
  `score_convert` int(10) NOT NULL DEFAULT '0' COMMENT '积分转换:1=开启,0=关闭',
  `score_convert_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '积分转换比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '优惠券类型:0=一次性,1=持续性',
  `name` varchar(100) DEFAULT NULL COMMENT '优惠券名称',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '优惠券金额',
  `max_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '使用金额限制(%)',
  `mj_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '满减金额（0为不限制）',
  `validitytime` int(10) NOT NULL DEFAULT '0' COMMENT '有效期（天）,0为为不限制',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:0=禁用,1=正常(已领取的优惠券禁用无效)',
  `goods_ids` varchar(500) DEFAULT NULL COMMENT '指定商品',
  `total` int(10) NOT NULL DEFAULT '-1' COMMENT '优惠券数量',
  `condition_type` int(10) NOT NULL DEFAULT '0' COMMENT '使用条件:0=无条件,1=指定商品,2=满减金额',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `obtain_method` int(10) NOT NULL DEFAULT '0' COMMENT '获取方式:0=其他,1=免费领取,2=积分兑换',
  `dh_score` int(10) NOT NULL DEFAULT '0' COMMENT '兑换积分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_coupon_reward_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_coupon_reward_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `coupon_id` int(10) NOT NULL DEFAULT '0' COMMENT '优惠券ID',
  `consume_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '消费金额',
  `expand` text NOT NULL COMMENT '扩展数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_coupon_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_coupon_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=开启,0=关闭',
  `share_reward` text COMMENT '分享奖励',
  `consume_reward` text COMMENT '消费奖励',
  `transfer_status` int(10) NOT NULL DEFAULT '0' COMMENT '转赠状态:1=开启,0=关闭',
  `score_exchange` int(10) NOT NULL DEFAULT '0' COMMENT '积分兑换:1=开启,0=关闭',
  `is_crossline` int(10) NOT NULL DEFAULT '0' COMMENT '跨线转赠:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_crazy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_crazy` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `daozhang_type` int(10) NOT NULL DEFAULT '0' COMMENT '份额到账类型:1=付款后到账,0=完成后到账',
  `repurchase_goods` varchar(255) DEFAULT NULL COMMENT '复购商品',
  `abonus_num` int(10) NOT NULL DEFAULT '1' COMMENT '分红次数',
  `abonus_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每份金额',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_crazy_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_crazy_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `group_id` int(10) NOT NULL DEFAULT '0' COMMENT '主分红组ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '分红用户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '组长ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `total` int(10) NOT NULL DEFAULT '0' COMMENT '人数',
  `stime` int(11) NOT NULL DEFAULT '0' COMMENT '开始时间',
  `etime` int(11) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待分红,1=已分红',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_crazy_group_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_crazy_group_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '分红用户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `group_id` int(10) NOT NULL DEFAULT '0' COMMENT '分组ID',
  `money` decimal(10,0) unsigned NOT NULL DEFAULT '0' COMMENT '分红金额',
  `contribution_value` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '贡献值',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_crazy_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_crazy_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '分红次数',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分红金额',
  `contribution_value` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '贡献值',
  `info` text COMMENT '信息',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已完成,0=进行中',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cumulative_fanhuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cumulative_fanhuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `fanhuan_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还比例',
  `everyday_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每天返还(‰)',
  `settlement_currency` int(10) NOT NULL DEFAULT '1' COMMENT '结算币种:1=余额,2=积分',
  `settlement_status` int(10) NOT NULL DEFAULT '1' COMMENT '结算状态:1=已付款,2=已完成',
  `release_method` int(10) NOT NULL DEFAULT '1' COMMENT '释放方式:1=常规释放,2=递减释放',
  `decimal_type` int(10) NOT NULL DEFAULT '2' COMMENT '释放数值:1=向下取值,2=四舍五入,3=向上取值',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `fanhuan_score_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '积分返还比例',
  `everyday_score_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每天返还积分比例',
  `switch_duration` int(10) NOT NULL DEFAULT '30' COMMENT '模式切换时长',
  `is_accelerate` int(10) NOT NULL DEFAULT '0' COMMENT '加速返还:1=开启,0=关闭',
  `accelerate_rule` text COMMENT '奖励加速规则',
  `sign_release` int(10) NOT NULL DEFAULT '0' COMMENT '签到释放:1=开启,0=关闭',
  `share_reward` text COMMENT '分享奖励',
  `rule_detailed` int(10) NOT NULL DEFAULT '0' COMMENT '详细规则:1=开启,0=关闭',
  `rule_content` text COMMENT '详细规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cumulative_fanhuan_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cumulative_fanhuan_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '金额',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '来源类型:0=商品,1=活动,2=增益模式',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cumulative_fanhuan_release_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cumulative_fanhuan_release_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '释放金额',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '来源类型:0=释放,1=增益',
  `mtype` int(10) NOT NULL DEFAULT '0' COMMENT '奖励类型',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待到账,1=已到账',
  `dztime` bigint(16) NOT NULL DEFAULT '0' COMMENT '到账时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `info` longtext COMMENT '数据',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_cumulative_fanhuan_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_cumulative_fanhuan_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '返还总额',
  `surplus` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '剩余返还',
  `sdate` date DEFAULT NULL COMMENT '上次返还日期',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `mode` int(10) NOT NULL DEFAULT '0' COMMENT '模式:0=常规模式,1=增益模式',
  `modetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '模式切换时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_ddashboard`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_ddashboard` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `title` varchar(255) DEFAULT NULL COMMENT '标题',
  `avatar` varchar(255) DEFAULT NULL COMMENT '头像',
  `background1` varchar(255) DEFAULT NULL COMMENT '背景1',
  `background2` varchar(255) DEFAULT NULL COMMENT '背景2',
  `replace_home` int(10) NOT NULL DEFAULT '0' COMMENT '替换首页:1=开启,0=关闭	',
  `map_show_goods_unit` int(10) NOT NULL DEFAULT '0' COMMENT '地图显示商品单位',
  `password` varchar(100) DEFAULT NULL COMMENT '访问密码',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_deposit_release`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_deposit_release` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `release_score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '释放积分',
  `release_balance` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '释放余额',
  `release_currency` varchar(255) DEFAULT NULL COMMENT '释放币种',
  `release_limit` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '释放额度',
  `release_time_type` int(10) NOT NULL DEFAULT '1' COMMENT '释放时间类型:1=每月,2=每天',
  `release_month` varchar(100) NOT NULL DEFAULT '2024-09' COMMENT '释放月份',
  `deposit_paytype` varchar(255) DEFAULT NULL COMMENT '预存款支付方式',
  `withdrawal` text COMMENT '提现设置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_deposit_release_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_deposit_release_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单编号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '存款金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=已支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型:1=微信支付,2=余额支付',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `one_share` int(10) NOT NULL DEFAULT '0',
  `two_share` int(10) NOT NULL DEFAULT '0',
  `three_share` int(10) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_directpush_team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_directpush_team` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `show_month_commission` int(10) NOT NULL DEFAULT '0' COMMENT '显示本月收益',
  `rule` text COMMENT '奖金规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_diypage`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_diypage` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `title` varchar(20) DEFAULT NULL COMMENT '页面标题',
  `data` longtext COMMENT '页面配置',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '页面类型:1=自定义页面,2=个人中心',
  `default_status` int(10) NOT NULL DEFAULT '0' COMMENT '默认状态:1=是(默认首页，默认个人中心),0=否',
  `access_permissions_levels` text COMMENT '访问权限等级',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_diypage_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_diypage_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `title` varchar(100) DEFAULT NULL COMMENT '模板',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `data` longtext COMMENT '数据',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '页面类型:1=自定义页面,2=个人中心',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_double_track`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_double_track` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `num` int(10) unsigned NOT NULL DEFAULT '2' COMMENT '双轨模式人数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_double_track_level`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_double_track_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) NOT NULL COMMENT '等级名称',
  `management_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '管理奖',
  `big_market_achievement` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '大市场业绩',
  `small_market_achievement` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '小市场业绩',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '等级排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_dynamic_redpacket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_dynamic_redpacket` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `rucang_redpacket_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '入仓红包比例',
  `rucang_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '仓内总资金',
  `price_bridge` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '价格桥',
  `black_box` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '黑匣子',
  `redpacket_part` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '红包总份数',
  `calculate_order_status` int(10) NOT NULL DEFAULT '1' COMMENT '计算时间:1=订单付款后,2=订单完成后',
  `chucang_redpacket_price` int(10) NOT NULL DEFAULT '0' COMMENT '出仓红包实时价格',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='动态红包配置';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_dynamic_redpacket_sequence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_dynamic_redpacket_sequence` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `rucang_redpacket_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '入仓红包金额',
  `rucang_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '仓内总资金',
  `price_bridge` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '价格桥',
  `redpacket_part` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '仓内红包总份数',
  `black_box` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '黑匣子',
  `redpacket_realtime_price` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '红包实时价格',
  `property_part` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '资产总份数',
  `dividend_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分出资产总金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=进行中,1=已完成',
  `completetime` int(11) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_dynamic_redpacket_sequence_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_dynamic_redpacket_sequence_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `pid` int(10) NOT NULL DEFAULT '0',
  `rucang_redpacket_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '入仓红包金额	',
  `rucang_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '仓内总资金',
  `price_bridge` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '价格桥',
  `redpacket_part` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '仓内红包总份数',
  `black_box` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '黑匣子',
  `redpacket_realtime_price` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '红包实时价格',
  `user_redpacket_part` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '用户拥有红包份数',
  `user_property_part` decimal(12,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '用户资产份数',
  `user_dividend_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '用户资产本轮红利',
  `money` decimal(10,4) unsigned NOT NULL DEFAULT '0.0000' COMMENT '用户可提现红包金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待发放,1=已发放',
  `completetime` int(11) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_account`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_account` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `quantity` decimal(20,4) NOT NULL DEFAULT '0.0000' COMMENT '持有数量',
  `total_cost` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '累计买入成本',
  `total_amount` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '累计买入金额',
  `total_fee` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '累计手续费',
  `last_price` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '最近成交价',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid_user` (`uniacid`,`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='交易所用户资产账户';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `display_name` varchar(50) NOT NULL DEFAULT '平台积分' COMMENT '交易对名称',
  `intraday_amplitude` decimal(8,4) NOT NULL DEFAULT '0.0200' COMMENT '日内振幅(比例)',
  `quote_currency` varchar(10) NOT NULL DEFAULT 'CNY' COMMENT '计价单位',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '交易所总开关',
  `market_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '行情模块',
  `split_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '资产拆分模块',
  `strategy_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '量化策略模块',
  `fee_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '手续费模块',
  `pay_repurchase_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '复购金支付',
  `pay_contribution_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '贡献值支付',
  `pay_balance_status` tinyint(1) NOT NULL DEFAULT '1',
  `pay_score_status` tinyint(1) NOT NULL DEFAULT '1',
  `rate_repurchase` decimal(12,4) NOT NULL DEFAULT '2.0000',
  `rate_contribution` decimal(12,4) NOT NULL DEFAULT '10.0000',
  `rate_balance` decimal(12,4) NOT NULL DEFAULT '5.0000',
  `rate_score` decimal(12,4) NOT NULL DEFAULT '1.0000',
  `transfer_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '提现/转出模块',
  `transfer_balance_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '转出到消费账户(余额)',
  `transfer_score_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '转出到积分账户',
  `price_start` decimal(12,4) NOT NULL DEFAULT '1.0000' COMMENT '初始价格',
  `daily_growth_rate` decimal(8,4) NOT NULL DEFAULT '0.0100' COMMENT '日涨幅(0.01=1%)',
  `split_threshold` decimal(12,4) NOT NULL DEFAULT '10.0000' COMMENT '拆分触发价格',
  `split_ratio` int(10) unsigned NOT NULL DEFAULT '10' COMMENT '拆分倍数',
  `fee_rate` decimal(8,4) NOT NULL DEFAULT '0.0500' COMMENT '买入手续费率',
  `min_fee` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '最低手续费',
  `min_buy_amount` decimal(12,2) NOT NULL DEFAULT '1.00' COMMENT '最小买入金额',
  `max_buy_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT '最大买入金额(0不限)',
  `transfer_fee_rate` decimal(8,4) NOT NULL DEFAULT '0.0500' COMMENT '转出手续费率',
  `transfer_min` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '最小转出数量',
  `transfer_max` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '最大转出数量(0不限)',
  `transfer_daily_limit` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '单日转出上限(0不限)',
  `quant_default_amount` decimal(12,2) NOT NULL DEFAULT '10.00' COMMENT '策略默认单日金额',
  `quant_min_balance` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT '策略执行最低余额',
  `cron_key` varchar(32) NOT NULL DEFAULT '' COMMENT '定时结算密钥',
  `notice` varchar(500) NOT NULL DEFAULT '' COMMENT '交易所公告',
  `extend` text COMMENT '扩展配置(JSON)',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  `kline_days` int(10) unsigned NOT NULL DEFAULT '30' COMMENT 'K线默认天数',
  `leverage_status` tinyint(1) NOT NULL DEFAULT '1',
  `leverage_options` varchar(100) NOT NULL DEFAULT '2,5,10,20',
  `position_fee_rate` decimal(8,4) NOT NULL DEFAULT '0.0010',
  `maintenance_margin_rate` decimal(8,4) NOT NULL DEFAULT '0.0050',
  `position_min_margin` decimal(18,4) NOT NULL DEFAULT '10.0000',
  `position_max_margin` decimal(18,4) NOT NULL DEFAULT '1000.0000',
  `liquidation_status` tinyint(1) NOT NULL DEFAULT '1',
  `auto_close_status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='交易所配置';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_daily`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_daily` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `day_date` date NOT NULL,
  `open_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `close_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `high_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `low_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `volume` decimal(20,4) NOT NULL DEFAULT '0.0000' COMMENT '当日成交量',
  `turnover` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '当日成交额',
  `fee_total` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '当日手续费',
  `buy_users` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '当日买入用户数',
  `holders` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '持有用户数',
  `total_supply` decimal(20,4) NOT NULL DEFAULT '0.0000',
  `index_price` decimal(16,4) NOT NULL DEFAULT '0.0000' COMMENT '价格指数(价格*1000)',
  `index_turnover` decimal(16,4) NOT NULL DEFAULT '0.0000' COMMENT '成交指数',
  `index_holders` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '持仓指数',
  `split_ratio` int(10) unsigned NOT NULL DEFAULT '1',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid_day` (`uniacid`,`day_date`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COMMENT='交易所每日指标与指数';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_liquidation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_liquidation` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '1',
  `position_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL DEFAULT '0',
  `side` varchar(10) NOT NULL DEFAULT 'long',
  `leverage` decimal(8,2) NOT NULL DEFAULT '1.00',
  `open_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `close_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `qty` decimal(24,8) NOT NULL DEFAULT '0.00000000',
  `margin` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `loss` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `createtime` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_user` (`uniacid`,`user_id`),
  KEY `idx_position` (`position_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_market`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_market` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `price` decimal(12,4) NOT NULL DEFAULT '1.0000' COMMENT '当前价格',
  `open_price` decimal(12,4) NOT NULL DEFAULT '1.0000' COMMENT '当日开盘价',
  `high_price` decimal(12,4) NOT NULL DEFAULT '1.0000' COMMENT '当日最高价',
  `low_price` decimal(12,4) NOT NULL DEFAULT '1.0000' COMMENT '当日最低价',
  `total_supply` decimal(20,4) NOT NULL DEFAULT '0.0000' COMMENT '流通资产总量',
  `total_turnover` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '累计成交额',
  `total_fee` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '累计手续费',
  `order_count` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '累计买入笔数',
  `split_count` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '累计拆分次数',
  `day_date` date NOT NULL DEFAULT '1970-01-01' COMMENT '已结算自然日',
  `last_split_time` int(10) unsigned NOT NULL DEFAULT '0',
  `tick_at` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最近自动浮动时间戳',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='交易所行情';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_order` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `order_no` varchar(40) NOT NULL DEFAULT '',
  `qty` decimal(20,4) NOT NULL DEFAULT '0.0000' COMMENT '买入数量',
  `price` decimal(12,4) NOT NULL DEFAULT '0.0000' COMMENT '成交价格',
  `amount` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '成交金额',
  `fee` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '手续费',
  `pay_type` varchar(30) NOT NULL DEFAULT '' COMMENT 'repurchase_currency/contribution_value',
  `pay_amount` decimal(16,2) NOT NULL DEFAULT '0.00' COMMENT '实际扣款金额',
  `source` varchar(20) NOT NULL DEFAULT 'user' COMMENT 'user/strategy',
  `strategy_id` int(10) unsigned NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1成功',
  `remark` varchar(255) NOT NULL DEFAULT '',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_no` (`order_no`),
  KEY `uniacid_createtime` (`uniacid`,`createtime`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COMMENT='交易所买入订单';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_position`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_position` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '1',
  `user_id` int(11) NOT NULL DEFAULT '0',
  `position_no` varchar(32) NOT NULL DEFAULT '',
  `side` varchar(10) NOT NULL DEFAULT 'long',
  `leverage` decimal(8,2) NOT NULL DEFAULT '1.00',
  `margin` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `pay_type` varchar(30) NOT NULL DEFAULT '',
  `pay_rate` decimal(12,4) NOT NULL DEFAULT '1.0000',
  `pay_amount` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `open_fee` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `qty` decimal(24,8) NOT NULL DEFAULT '0.00000000',
  `notional` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `open_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `mark_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `liquidation_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `tp_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `sl_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `close_price` decimal(18,6) NOT NULL DEFAULT '0.000000',
  `close_fee` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `realized_pnl` decimal(18,4) NOT NULL DEFAULT '0.0000',
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '1开仓 0已平仓 2强平',
  `close_reason` varchar(20) NOT NULL DEFAULT '',
  `closed_at` int(11) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0',
  `updatetime` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_no` (`position_no`),
  KEY `idx_user` (`uniacid`,`user_id`,`status`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_split`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_split` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `split_no` varchar(40) NOT NULL DEFAULT '',
  `before_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `after_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `ratio` int(10) unsigned NOT NULL DEFAULT '1',
  `before_supply` decimal(20,4) NOT NULL DEFAULT '0.0000',
  `after_supply` decimal(20,4) NOT NULL DEFAULT '0.0000',
  `holders` int(10) unsigned NOT NULL DEFAULT '0',
  `trigger_price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `split_no` (`split_no`),
  KEY `uniacid_createtime` (`uniacid`,`createtime`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='交易所资产拆分记录';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_strategy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_strategy` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `name` varchar(60) NOT NULL DEFAULT '',
  `type` varchar(20) NOT NULL DEFAULT 'dca' COMMENT 'dca=每日定投',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `amount` decimal(12,2) NOT NULL DEFAULT '10.00' COMMENT '每期买入金额',
  `pay_type` varchar(30) NOT NULL DEFAULT 'repurchase_currency',
  `total_count` int(10) unsigned NOT NULL DEFAULT '0',
  `total_amount` decimal(16,2) NOT NULL DEFAULT '0.00',
  `last_run_date` date DEFAULT NULL,
  `last_error` varchar(255) NOT NULL DEFAULT '',
  `params` text,
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  `updatetime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `uniacid_status` (`uniacid`,`status`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='交易所量化策略';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_exchange_transfer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_exchange_transfer` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) unsigned NOT NULL DEFAULT '1',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `transfer_no` varchar(40) NOT NULL DEFAULT '',
  `target` varchar(20) NOT NULL DEFAULT 'balance' COMMENT 'balance=消费账户/score=积分账户',
  `qty` decimal(20,4) NOT NULL DEFAULT '0.0000',
  `price` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `gross` decimal(16,2) NOT NULL DEFAULT '0.00',
  `fee` decimal(16,2) NOT NULL DEFAULT '0.00',
  `net` decimal(16,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `remark` varchar(255) NOT NULL DEFAULT '',
  `createtime` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `transfer_no` (`transfer_no`),
  KEY `uniacid_createtime` (`uniacid`,`createtime`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='交易所资产转出记录';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_express`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_express` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT '',
  `express` varchar(50) DEFAULT '',
  `status` tinyint(1) DEFAULT '1',
  `sort` int(10) unsigned DEFAULT '0',
  `code` varchar(30) DEFAULT '',
  `coding` varchar(10) DEFAULT '',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `content` varchar(1000) DEFAULT NULL COMMENT '反馈内容',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待处理,1=已处理',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL,
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '分销层级:0=不开启,1=一级分销,2=二级分销,3=三级分销',
  `is_selfbuy` int(10) NOT NULL DEFAULT '0' COMMENT '分销内购:1=开启,0=关闭',
  `commission_received_type` int(10) NOT NULL DEFAULT '1' COMMENT '佣金到账:1=订单付款后到账,2=订单完成后到账',
  `become_agent` int(10) NOT NULL DEFAULT '0' COMMENT '成为分销商条件:0=无条件,1=购买商品,2=消费金额,3=单笔消费',
  `become_purchase_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分销商条件消费金额',
  `become_goods` text COMMENT '分销商条件购买商品',
  `become_card` int(10) NOT NULL DEFAULT '0' COMMENT '成为分销商条件会员卡',
  `become_order_type` int(10) NOT NULL DEFAULT '1' COMMENT '消费条件统计的方式:1=订单付款后,2=订单完成后,3=过售后期后',
  `withdrawal_type` text COMMENT '提现方式:1=提现到系统余额,2=提现到微信零钱,3=手动提现到支付宝,4=手动提现到银行卡',
  `withdrawal_wxtype` int(10) NOT NULL DEFAULT '1' COMMENT '付款方式:1=商家转账到零钱,2=企业付款到零钱',
  `service_charge` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '提现手续费',
  `withdrawal_limit` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '提现额度',
  `max_withdrawal` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最高提现',
  `withdrawal_balance_check` int(10) NOT NULL DEFAULT '0' COMMENT '提现到余额审核:0=关闭,1=开启',
  `withdrawal_balance_score_free` int(10) NOT NULL DEFAULT '0' COMMENT '提现到积分余额免手续费:1=开启,0=关闭',
  `withdrawal_integer_multiple` int(10) NOT NULL DEFAULT '0' COMMENT '提现限制倍数',
  `bank` text COMMENT '提现银行',
  `transfer_mode` int(10) NOT NULL DEFAULT '0' COMMENT '转移模式(x+1):1=开启,0=关闭',
  `transfer_num` int(10) unsigned NOT NULL DEFAULT '3' COMMENT '转移人数',
  `transfer_mode_pinji` int(10) NOT NULL DEFAULT '0' COMMENT '2+1平级奖计算:0=当前关系计算,1=原始关系计算',
  `is_jicha` int(10) NOT NULL DEFAULT '0' COMMENT '级差奖:1=开启,0=关闭',
  `is_jiandan` int(10) NOT NULL DEFAULT '0' COMMENT '见单奖:1=开启,0=关闭',
  `is_jiandan_jicha` int(10) NOT NULL DEFAULT '0' COMMENT '见单奖级差:1=开启,0=关闭',
  `is_jiandan_interval` int(10) NOT NULL DEFAULT '0' COMMENT '间隔直推:1=开启,0=关闭',
  `is_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖:1=开启,0=关闭',
  `is_abonus` int(10) NOT NULL DEFAULT '0' COMMENT '加权分红:1=开启,0=关闭',
  `is_abonus_gld` int(10) NOT NULL DEFAULT '0' COMMENT '高等级拿低等级:1=开启,0=关',
  `is_repurchase` int(10) NOT NULL DEFAULT '0' COMMENT '复购奖:1=开启,0=关闭',
  `repurchase_mode` int(10) NOT NULL DEFAULT '0' COMMENT '复购奖模式:0=普通模式,1=下单扣除',
  `is_repurchase_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '复购平级奖:1=开启,0=关闭',
  `repurchase_pingji_layer` int(10) NOT NULL DEFAULT '3' COMMENT '复购平级奖层数',
  `pingji_calculate` int(10) NOT NULL DEFAULT '2' COMMENT '平级奖计算方式:1=订单金额百分比,2=用户收入百分比',
  `pingji_layer` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '平级奖代数',
  `pingji_type` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖类型:0=普通平级,1=下单平级',
  `up_method` int(10) NOT NULL DEFAULT '1' COMMENT '升级方式:1=单条件满足升级,2=多条件满足升级',
  `up_type` text COMMENT '升级条件',
  `dand_up` int(10) NOT NULL DEFAULT '0' COMMENT '购买商品单独升级:1=开启,0=关闭',
  `default_level` text COMMENT '默认等级',
  `texts` text COMMENT '文字替换',
  `calculate_type` int(10) NOT NULL DEFAULT '1' COMMENT '佣金计算:1=实付金额,2=订单原价',
  `settlement_type` int(10) NOT NULL DEFAULT '1' COMMENT '收益结算:1=结算到佣金,2=结算到余额',
  `abonus_rule` int(10) NOT NULL DEFAULT '1' COMMENT '分红规则:1=商品分红,2=订单分红',
  `abonus` text,
  `selfbuy_achievement` int(10) NOT NULL DEFAULT '0' COMMENT '自购业绩:1=开启,0=关闭',
  `become_team_achievement` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分销商条件团队业绩',
  `freeze_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '2+1冻结收益',
  `is_management` int(10) NOT NULL DEFAULT '0' COMMENT '管理奖:1=开启,0=关闭',
  `is_management_assistant_reward` int(10) NOT NULL DEFAULT '0' COMMENT '管理奖辅助奖:1=开启,0=关闭',
  `management_type` int(10) NOT NULL DEFAULT '2' COMMENT '管理奖类型:1=跟随等级,2=单独计算',
  `management_reward` text COMMENT '管理奖配置',
  `management_jisuan` int(10) NOT NULL DEFAULT '1' COMMENT '管理奖计算方式:1=逐级减,2=直推减',
  `management_remove_daqu` int(10) NOT NULL DEFAULT '0' COMMENT '去除大区业绩:1=开启,0=关闭',
  `yies_mode` int(10) NOT NULL DEFAULT '0' COMMENT '321模式:1=开启:0=关闭',
  `yies_mode_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖计算:0=当前关系计算,1=原始关系计算',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `fenzhang_status` int(10) NOT NULL DEFAULT '0' COMMENT '佣金分账:1=开启,0=关闭',
  `fenzhang_rate` int(10) unsigned NOT NULL DEFAULT '30' COMMENT '分账比例(最大30%)',
  `settlement_abonus_stype` int(10) NOT NULL DEFAULT '0' COMMENT '分红结算类型:0=立即发放,1=日结周发',
  `is_repurchase_gold` int(10) NOT NULL DEFAULT '0' COMMENT '复购金:1=开启,0=关闭',
  `repurchase_gold` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '复购金比例',
  `is_ladder_abonus` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯分红:1=开启,0=关闭',
  `is_ladder_abonus_gld` int(10) NOT NULL DEFAULT '0' COMMENT '高等级参与低等级分红:1=开启,0=关闭',
  `ladder_abonus` text COMMENT '阶梯分红配置',
  `ladder_abonus_mode` int(10) NOT NULL DEFAULT '1' COMMENT '分红模式:1=统一分红,2=多组分红',
  `ladder_abonus_multiple` text COMMENT '多组分红配置',
  `is_ladder_push` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯直推:1=开启,0=关闭',
  `is_ladder_push_loop` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯循环:1=开启,0=关闭',
  `is_appoint` int(10) NOT NULL DEFAULT '0' COMMENT '指定奖:1=开启,0=关闭',
  `appoint` text COMMENT '指定奖配置',
  `is_directpush_achievement` int(10) NOT NULL DEFAULT '0' COMMENT '直推业绩奖:1=开启,0=关闭',
  `directpush_achievement` text COMMENT '直推业绩奖配置',
  `is_directpush_jiandan` int(10) NOT NULL DEFAULT '0' COMMENT '直推见单奖:1=开启,0=关闭',
  `directpush_jiandan` text COMMENT '直推见单奖配置',
  `is_below` int(10) NOT NULL DEFAULT '0' COMMENT '下二代奖:1=开启,0=关闭',
  `below` text COMMENT '下二代奖配置',
  `is_team_building` int(10) NOT NULL DEFAULT '0' COMMENT '团建奖:1=开启,0=关闭',
  `team_building` text COMMENT '团建奖配置',
  `is_strikeout` int(10) NOT NULL DEFAULT '0' COMMENT '出局设置:1=开启,0=关闭',
  `show_month_commission` int(10) NOT NULL DEFAULT '0' COMMENT '显示本月管理奖:1=是,0=否',
  `is_rebind` int(10) NOT NULL DEFAULT '0' COMMENT '重新绑定关系:1=开启,0=关闭',
  `rebind_day` int(10) NOT NULL DEFAULT '0' COMMENT 'x天未消费解除绑定',
  `user_shenhe_apply` int(10) NOT NULL DEFAULT '0' COMMENT '用户审核升级申请:1=开启,0=,关闭',
  `is_jiandan_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '见单平级:1=开启,0=关闭',
  `is_deduct_daquachievement` int(10) NOT NULL DEFAULT '0' COMMENT '扣除大区业绩:1=开启,0=关闭',
  `jiandan_level` int(10) NOT NULL DEFAULT '0' COMMENT '见单奖层级',
  `is_withdrawal_limit` int(10) NOT NULL DEFAULT '0' COMMENT '提现限制:1=开启,0=关闭',
  `ordinary_user_share` int(10) NOT NULL DEFAULT '0' COMMENT '普通用户分享:0=关闭,1=绑定自己,2=绑定上级分销商',
  `jiandan` text COMMENT '见单业绩',
  `withdrawal_limit_amount` int(10) NOT NULL DEFAULT '0' COMMENT '提现限制金额',
  `withdrawal_unlimit_buygoods` varchar(255) DEFAULT NULL COMMENT '激活提现购买商品',
  `withdrawal_unlimit_order` int(10) NOT NULL DEFAULT '0' COMMENT '解除限制单数',
  `pingji_reward_num` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖获得人数',
  `settlement_score` int(10) NOT NULL DEFAULT '0' COMMENT '结算积分奖励',
  `settlement_score_rate` int(10) NOT NULL DEFAULT '0' COMMENT '结算积分比例',
  `sup_user_buyorder` int(10) NOT NULL DEFAULT '0' COMMENT '有推荐人下单:1=开启,0=关闭',
  `is_ladder_abonus_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯分红平级奖:1=开启,0=关闭',
  `ladder_abonus_pingji_rate` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯分红平级平级奖比例',
  `score_achievement` int(10) NOT NULL DEFAULT '0' COMMENT '积分业绩:1=开启,0=关闭',
  `become_cz_balance` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分销商条件充值余额',
  `level_jicha` int(10) NOT NULL DEFAULT '0' COMMENT '层级级差:1=开启,0=关闭',
  `is_becomedue` int(10) NOT NULL DEFAULT '0' COMMENT '分销商到期:1=开启,0=关闭',
  `is_mergelevel` int(10) NOT NULL DEFAULT '0' COMMENT '合并等级:1=开启,0=关闭',
  `is_abonus_out_amount` int(10) NOT NULL DEFAULT '0' COMMENT '分红出局金额:1=开启,0=关闭',
  `management_jiesuan_day` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '管理奖结算日',
  `sup_uid_show` int(10) NOT NULL DEFAULT '0' COMMENT '上级ID显示:1=是,0=否',
  `transfer_mode_type` int(10) NOT NULL DEFAULT '0' COMMENT '2+1模式类型:0=普通升级,2=自由升级',
  `achievement_jisuan` int(10) NOT NULL DEFAULT '0' COMMENT '业绩计算方式:0=当前关系,1=原始关系',
  `fund_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '发展基金',
  `unlock_fund_num` int(10) NOT NULL DEFAULT '0' COMMENT '解锁发展金额人数',
  `tx_date_limit` varchar(500) DEFAULT NULL COMMENT '提现日期限制',
  `wexin_tx_check` int(10) NOT NULL DEFAULT '0' COMMENT '微信提现免审:1=开启,0=关闭',
  `wexin_tx_check_max` int(10) NOT NULL DEFAULT '0' COMMENT '微信提现免审额度',
  `zsil_nojumpout` int(10) NOT NULL DEFAULT '0' COMMENT '直升初始等级之上不跳出:1=开启,0=关闭',
  `team_tongji` int(10) NOT NULL DEFAULT '0' COMMENT '团队统计:0=包含普通用户,1=不包含普通用户',
  `fixed_service_charge` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '固定手续费',
  `jiandan_num` int(10) NOT NULL DEFAULT '0' COMMENT '见单奖限制人数',
  `repurchase_vip_jicha_level` int(10) NOT NULL DEFAULT '-1' COMMENT '复购会员级差等级',
  `is_hide_team_mobile` int(10) NOT NULL DEFAULT '0' COMMENT '隐藏团队成员手机号:1=开启,0=关闭',
  `tx_tip` text COMMENT '提现提示',
  `strikeout_rewards` varchar(500) DEFAULT NULL COMMENT '出局倍数奖励',
  `strikeout_goods` text COMMENT '出局倍数商品',
  `up_condition_mode` int(10) NOT NULL DEFAULT '0' COMMENT '升级条件模式:1=对外分销模式,0=内部分销模式',
  `up_condition_mode_sign_result` int(10) NOT NULL DEFAULT '0' COMMENT '条件模式协议选择结果:0=未签订,1=同意,2=拒绝',
  `directpush_achievement_level` varchar(255) DEFAULT NULL COMMENT '直推业绩等级',
  `team_building_level` varchar(500) DEFAULT NULL COMMENT '团队业绩奖等级',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_abonus_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_abonus_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红总额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=返还中,1=已完成',
  `sdate` date DEFAULT NULL COMMENT '开始日期',
  `info` text COMMENT '订单信息',
  `rule_id` int(10) NOT NULL DEFAULT '0' COMMENT '分红规则ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_abonus_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_abonus_rule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '等级名称',
  `single_purchase_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '单笔消费金额',
  `return_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还比例',
  `abonus_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红比例',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`,`single_purchase_money`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_apply`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_apply` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sh_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '审核用户',
  `realname` varchar(100) DEFAULT NULL COMMENT '用户姓名',
  `mobile` varchar(100) DEFAULT NULL COMMENT '用户手机号',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=通过,2=拒绝',
  `level` int(10) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_commission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_commission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动佣金',
  `befores` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动前',
  `afters` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动后',
  `remarks` varchar(255) DEFAULT NULL COMMENT '备注',
  `info` text,
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型(同分销订单类型)  20 佣金提现  21 拒绝提现',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '分销订单',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_level`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_level` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(20) DEFAULT NULL,
  `commission1` decimal(10,0) unsigned NOT NULL DEFAULT '0' COMMENT '一级佣金',
  `commission2` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '二级佣金',
  `commission3` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '三级佣金',
  `commission1_score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '一级积分',
  `commission2_score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '二级积分',
  `commission3_score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '三级积分',
  `level` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '等级',
  `conditions` text COMMENT '升级条件',
  `jc_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '级差奖',
  `jd_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '见单奖',
  `pj_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '平级奖',
  `ab_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '加权分红',
  `pj_reward_layer` text COMMENT '平级奖',
  `repurchase_reward1` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '一级复购奖',
  `repurchase_reward2` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '二级复购奖',
  `repurchase_reward3` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '三级复购奖',
  `is_jiandan` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启见单奖',
  `is_jicha` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启级差奖',
  `is_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启平级奖',
  `is_abonus` int(10) NOT NULL DEFAULT '0' COMMENT '1 开启加权分红',
  `is_management` int(10) NOT NULL DEFAULT '0' COMMENT '管理奖:1=开启,0=关闭',
  `is_repurchase_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '复购平均奖:1=开启,0=关闭',
  `repurchase_pingji_reward` text NOT NULL COMMENT '复购平级奖',
  `management_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '管理奖配置',
  `management_assistant_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '管理奖辅助奖',
  `thumb` varchar(255) DEFAULT NULL COMMENT '图标',
  `discount` decimal(10,2) unsigned NOT NULL DEFAULT '10.00' COMMENT '会员折扣',
  `description` longtext COMMENT '等级说明',
  `cloud_warehouse_stock` int(10) NOT NULL DEFAULT '0' COMMENT '云仓封顶库存',
  `strikeout_multiple` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '出局倍数',
  `user_shenhe_apply` int(10) NOT NULL DEFAULT '0' COMMENT '用户申请升级审核:1=开启,0=关闭',
  `jd_pingji_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '见单平级',
  `is_chaoyue` int(10) NOT NULL DEFAULT '0' COMMENT '超越奖:1=开启,0=关闭',
  `cy_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '超越奖',
  `is_npingji` int(10) NOT NULL DEFAULT '0' COMMENT '内缩平级奖:1=开启,0=关闭',
  `npingji_reward` int(10) DEFAULT '0' COMMENT '内缩平级奖',
  `becomedue_time` int(10) NOT NULL DEFAULT '0' COMMENT '分销商到期时间（月）',
  `abonus_out_amount` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红出局金额',
  `laddermanage_assistant_reward` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '阶梯管理奖辅助奖',
  `management_pingji_reward` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '管理奖平级奖',
  `jiandan_recommend_reward` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '见单推荐奖',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '佣金',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '分销等级',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '佣金类型:1=一级佣金,2=二级佣金,3=三级佣金,4=级差奖,5=见单奖,6=平级奖,7=加权分红(规则1),8=总分红(规则1,3),9=总分红(规则2,3),10=加权分红,11=代理佣金,12=加权分红(规则3贡献分红),13=总分红(规则3贡献分红)',
  `order_type` int(10) NOT NULL DEFAULT '0' COMMENT '订单类型:0=普通商品订单,1=会员卡订单,2=预存款订单',
  `money_type` int(10) NOT NULL DEFAULT '3' COMMENT '金额类型:1=余额,2=积分,3=佣金',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:-1=已失效(退款),0=待结算(待支付),1=已结算(已支付)',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `og_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `xd_uid` int(10) NOT NULL DEFAULT '0' COMMENT '下单用户',
  `abonus_pid` int(10) NOT NULL DEFAULT '0' COMMENT '分红ID',
  `abonus_item_pid` int(10) NOT NULL DEFAULT '0' COMMENT '加权分红规则2有效',
  `agent_level` int(10) NOT NULL DEFAULT '0' COMMENT '代理级别:1=省级,2=市级,3=区级,4=街道',
  `layer` int(10) NOT NULL DEFAULT '0' COMMENT '层数',
  `extend` text COMMENT '扩展参数',
  `is_daozhang` int(10) NOT NULL DEFAULT '1' COMMENT '是否到账:1=是,0=否',
  `dztime` int(11) NOT NULL DEFAULT '0' COMMENT '到账时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `dz_lock` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '到账',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_poster`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_poster` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `name` varchar(100) DEFAULT NULL COMMENT '海报名称',
  `content` text COMMENT '海报内容',
  `jump_type` int(10) NOT NULL DEFAULT '0' COMMENT '海报跳转类型:0=首页,1=注册页',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiao_upgrade_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiao_upgrade_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '推荐人',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '升级类型:0=自动升级,1=后台升级,2=申请升级,3=指定升级,4=超级人脉模式指定升级',
  `before_level` int(10) NOT NULL DEFAULT '-1' COMMENT '以前等级',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '升级等级',
  `sup_level` int(10) NOT NULL DEFAULT '0' COMMENT '推荐人等级',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_fenxiaoscore`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_fenxiaoscore` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_floatamount`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_floatamount` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_form` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `content` text COMMENT '内容',
  `is_repeat` int(10) NOT NULL DEFAULT '0' COMMENT '重复提交:1=开启,0=关闭',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_form_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_form_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `form_id` int(10) NOT NULL DEFAULT '0' COMMENT '表单ID',
  `content` text COMMENT '表单内容',
  `info` text COMMENT '表单内容',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_form_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_form_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_gift`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_gift` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `title` varchar(100) DEFAULT NULL COMMENT '商品名称',
  `subtitle` varchar(255) DEFAULT NULL COMMENT '商品副标题',
  `thumb` varchar(255) DEFAULT NULL COMMENT '商品图',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '价格',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=上架,0=下架',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '商品类型:1=卡密商品,2=实体商品,3=核销商品,4=虚拟商品',
  `is_spec` int(10) NOT NULL DEFAULT '0' COMMENT '规格:1=开启,0=关闭',
  `is_recommend` int(10) NOT NULL DEFAULT '0' COMMENT '推荐:1=开启,0=关闭',
  `is_new` int(10) NOT NULL DEFAULT '0' COMMENT '新品:1=开启,0=关闭',
  `is_hot` int(10) NOT NULL DEFAULT '0' COMMENT '热卖	:1=开启,0=关闭',
  `is_nodiscount` int(10) NOT NULL DEFAULT '0' COMMENT '不参与会员折扣:1=是,0=否',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `share_title` varchar(255) DEFAULT NULL COMMENT '分享标题',
  `share_desc` varchar(200) DEFAULT NULL COMMENT '分享描述',
  `share_img` varchar(200) DEFAULT NULL COMMENT '分享图片',
  `o_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '原价',
  `minbuy` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '单次最低购买',
  `maxbuy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '单次最多购买',
  `total_maxbuy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '用户总购买次数',
  `levels` varchar(255) DEFAULT NULL COMMENT '购买等级',
  `express_fee` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '快递费',
  `stock_type` int(10) NOT NULL DEFAULT '1' COMMENT '库存设置:1=拍下减库存,2=付款减库存,3=永不减库存',
  `slides` text COMMENT '商品幻灯',
  `videos` text COMMENT '商品视频',
  `content` text COMMENT '商品详情',
  `unit` varchar(20) NOT NULL DEFAULT '件' COMMENT '单位',
  `sales_volume` int(10) unsigned NOT NULL DEFAULT '0',
  `is_fenxiao` int(10) NOT NULL DEFAULT '1' COMMENT '分销功能:1=开启,0=关闭',
  `commission_rule` int(10) NOT NULL DEFAULT '0' COMMENT '分销规则:0=不开启,1=统一佣金,2=详细佣金',
  `commission1` text COMMENT '一级佣金配置',
  `commission2` text COMMENT '二级佣金配置',
  `commission3` text COMMENT '三级佣金配置',
  `is_jicha_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立级差奖:1=开启,0=关闭',
  `is_jiandan_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立见单奖:1=开启,0=关闭',
  `is_pingji_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立平级奖:1=开启,0=关闭',
  `is_abonus` int(10) NOT NULL DEFAULT '1' COMMENT '加权分红:1=开启,0=关闭',
  `is_abonus_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立分红配置:1=开启,0=关闭',
  `is_repurchase` int(10) NOT NULL DEFAULT '1' COMMENT '复购奖:1=开启,0=关闭',
  `is_repurchase_rule` int(10) NOT NULL DEFAULT '0' COMMENT '复购奖独立配置:0=关闭,1=统一佣金,2=详细佣金',
  `is_repurchase_pingji` int(10) NOT NULL DEFAULT '1' COMMENT '复购平级奖:1=开启,0=关闭',
  `is_repurchase_pingji_rule` int(10) NOT NULL DEFAULT '0' COMMENT '复购平级奖独立规则:0=不开启,1=统一佣金,2=详细佣金',
  `jc_reward` text COMMENT '级差奖配置',
  `jd_reward` text COMMENT '见单奖配置',
  `pj_reward` text COMMENT '平级奖配置',
  `ab_reward` text COMMENT '加权分红配置',
  `repurchase_reward1` text COMMENT '一级复购奖',
  `repurchase_reward2` text COMMENT '二级复购奖',
  `repurchase_reward3` text COMMENT '三级复购奖',
  `repurchase_pingji_reward` text COMMENT '复购平级奖配置',
  `upgrade_score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分销积分(用户分销等级升级)',
  `is_leveldiscount_rule` int(10) NOT NULL DEFAULT '0' COMMENT '商品独立会员折扣:1=开启,0=关闭',
  `level_discount` text COMMENT '会员折扣',
  `is_return` int(10) NOT NULL DEFAULT '1' COMMENT '返还奖:1=开启,0=关闭',
  `is_return_rule` int(10) NOT NULL DEFAULT '0' COMMENT '返还奖独立规则:1=开启,0=关闭',
  `returns` text COMMENT '返还配置',
  `is_agent` int(10) NOT NULL DEFAULT '1' COMMENT '区域代理:1=开启,0=关闭',
  `agent_rule` int(10) NOT NULL DEFAULT '0' COMMENT '区域代理规则:0=不开启,1=统一佣金,2=详细佣金',
  `agent` text COMMENT '区域代理详细规则',
  `is_give` int(10) NOT NULL DEFAULT '0' COMMENT '复购赠送:1=开启,0=关闭',
  `give_type` int(10) NOT NULL DEFAULT '0' COMMENT '赠送类型:1=赠送余额,2=赠送积分',
  `give` text COMMENT '复购赠送配置',
  `is_contract` int(10) NOT NULL DEFAULT '0' COMMENT '电子合同:1=开启,0=关闭',
  `contract` text COMMENT '电子合同',
  `fastest_delivery` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最快发货',
  `arrive_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '送达天数',
  `express_name` varchar(100) DEFAULT NULL COMMENT '发货快递',
  `vip_free_shipping` int(10) NOT NULL DEFAULT '0' COMMENT '会员包邮:0=关闭,1=开启',
  `guarantee` text COMMENT '购买保障',
  `is_authentic` int(10) NOT NULL DEFAULT '0' COMMENT '正品显示:1=开启,0=关闭',
  `authentic_name` varchar(10) DEFAULT '100%正品' COMMENT '正品名称',
  `authentic_desc` varchar(100) DEFAULT '官方自营·品牌授权·中国人保承保·全链路品控' COMMENT '正品描述',
  `authentic_icon` varchar(255) DEFAULT NULL COMMENT '正品图标',
  `single_column_thumb` varchar(255) DEFAULT '' COMMENT '单列展现',
  `is_cumulative_fanhuan` int(10) NOT NULL DEFAULT '0' COMMENT '累计返还:1=开启,0=关闭',
  `cumulative_fanhuan_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立规则:0=不开启,1=统一规则,2=详细规则',
  `cumulative_fanhuan` text COMMENT '累计返还配置',
  `cloud_warehouse_rule` int(10) NOT NULL DEFAULT '0' COMMENT '独立规则:0=不开启,1=统一规则,2=详细规则',
  `cloud_warehouse` text COMMENT '云仓商品返还配置',
  `cloud_warehouse_chuhuo` text COMMENT '出货奖励',
  `is_ladder_push` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯直推:1=开启,0=关闭',
  `is_ladder_push_loop` int(10) NOT NULL DEFAULT '1' COMMENT '阶梯循环:1=开启,0=关闭',
  `ladder_push_rule` int(10) NOT NULL DEFAULT '1' COMMENT '独立规则:0=不开启,1=统一规则,2=详细规则',
  `ladder_push` text COMMENT '阶梯直推配置',
  `delivery_method` int(10) NOT NULL DEFAULT '1' COMMENT '配送方式:1=快递配送,2=门店核销,3=快递配送和门店核销',
  `is_hexiao` int(10) NOT NULL DEFAULT '0' COMMENT '门店核销:1=开启,0=关闭',
  `hexiao_num` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '核销次数',
  `hexiao_store_type` int(10) NOT NULL DEFAULT '0' COMMENT '核销门店:0=全部门店,1=指定门店',
  `plugin` longtext COMMENT '应用配置',
  `profit_amount` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '利润金额',
  `daily_buy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '每日最多购买',
  `monthly_buy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '每月最多购买',
  `virtual_sale` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '虚拟销量',
  `sh_status` int(10) NOT NULL DEFAULT '1' COMMENT '审核状态:0=待审核,1=通过,2=驳回',
  `sh_time` int(11) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `shippingfee_template_id` int(10) NOT NULL DEFAULT '0' COMMENT '运费模板ID',
  `detail_images` text COMMENT '详情图片',
  `weight` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '重量（kg）',
  `volume` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '体积（m³）',
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '成本价',
  `parameter` text COMMENT '商品参数',
  `is_hexiao_quantity` int(10) NOT NULL DEFAULT '0' COMMENT '核销数量:1=开启,0=关闭',
  `buy_btn` varchar(10) DEFAULT NULL COMMENT '购买按钮',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `hexiao_info_required` int(10) NOT NULL DEFAULT '0' COMMENT '核销信息必填:1=开启,0=关闭',
  `order_user_scroll` int(10) NOT NULL DEFAULT '0' COMMENT '下单用户滚动:1=开启,0=关闭',
  `is_setmeal` int(10) NOT NULL DEFAULT '0' COMMENT '套餐模式:1=开启,0=关闭',
  `score` decimal(10,1) NOT NULL DEFAULT '5.0' COMMENT '评分',
  `product_code` varchar(255) DEFAULT NULL COMMENT '商品编码',
  `plugin_tongue_diagnosis` int(10) NOT NULL DEFAULT '0' COMMENT '舌诊商品状态:1=开启,0=关闭',
  `merchant_commission_rate` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '商户商品分润佣金比例',
  `yuyue_status` int(10) NOT NULL DEFAULT '0' COMMENT '预约状态:1=开启,0=关闭',
  `yuyue_valid_day` int(10) NOT NULL DEFAULT '0' COMMENT '预约有效天数',
  `plugin_shuziren` int(10) NOT NULL DEFAULT '0' COMMENT '数字人:0=关闭,1=开启',
  `detail_ad_image` varchar(255) DEFAULT NULL COMMENT '详情广告图',
  `detail_ad_link` varchar(500) DEFAULT NULL COMMENT '详情广告链接',
  PRIMARY KEY (`id`),
  KEY `idx_type` (`type`),
  KEY `idx_status` (`status`),
  KEY `idx_recommend` (`is_recommend`),
  KEY `idx_hot` (`is_hot`),
  KEY `idx_createtime` (`createtime`),
  KEY `idx_type_status` (`type`,`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0',
  `category_id` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_collection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_collection` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_comment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_comment` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `goods_name` varchar(255) DEFAULT NULL COMMENT '商品名称',
  `content` varchar(500) DEFAULT NULL COMMENT '评论内容',
  `images` text COMMENT '评论图片',
  `score` int(10) NOT NULL DEFAULT '1' COMMENT '评论',
  `sh_status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=已通过,2=已拒绝',
  `sh_time` int(11) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `info` text,
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=浏览,1=访问',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `utk` varchar(100) DEFAULT NULL COMMENT 'UTK',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_spec`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_spec` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `name` varchar(100) DEFAULT NULL COMMENT '规格名称',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_spec_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_spec_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '规格ID',
  `name` varchar(100) DEFAULT NULL COMMENT '规格项名称',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_spec_sku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_spec_sku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `sku` text COMMENT '规格组合ID',
  `sku_name` text COMMENT '规格组合名称',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '价格',
  `pintuan_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '拼团价格',
  `kaituan_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '开团价',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `thumb` varchar(255) DEFAULT NULL COMMENT '商品图片',
  `original_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '原价',
  `profit_amount` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '利润金额',
  `weight` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '重量',
  `volume` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '体积',
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '成本价',
  `dish` text COMMENT '品相',
  `product_code` varchar(255) DEFAULT NULL COMMENT '商品编码',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_goods_stock_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_stock_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `sku_id` int(10) NOT NULL DEFAULT '0' COMMENT '规格ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '用户类型:0=管理员,1=用户',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '操作类型',
  `item_id` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `stock` int(10) NOT NULL DEFAULT '0' COMMENT '变动库存',
  `before` int(10) NOT NULL DEFAULT '0' COMMENT '变动前',
  `after` int(10) NOT NULL DEFAULT '0' COMMENT '变动后',
  `title` varchar(255) DEFAULT NULL COMMENT '标题',
  `remarks` varchar(255) NOT NULL COMMENT '备注',
  `info` text NOT NULL COMMENT '数据',
  `goods` text COMMENT '商品信息',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_image_check`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_image_check` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `accessKeyId` varchar(100) DEFAULT NULL COMMENT '阿里云accessKeyId',
  `accessKeySecret` varchar(100) DEFAULT NULL COMMENT '阿里云accessKeySecret',
  `endpoint` varchar(255) NOT NULL DEFAULT 'green-cip.cn-beijing.aliyuncs.com' COMMENT '支持地域',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_image_check_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_image_check_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `url` varchar(255) DEFAULT NULL COMMENT '图片链接',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待检测,1=通过,2=拒绝',
  `result` text COMMENT '检测结果',
  `checktime` bigint(16) NOT NULL DEFAULT '0' COMMENT '检测时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_import_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_import_log` (
  `id` int(11) NOT NULL DEFAULT '0' COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=订单物流单号导入',
  `admin_id` int(10) NOT NULL DEFAULT '0' COMMENT '管理员ID',
  `content` text COMMENT '日志内容',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_incentivead`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_incentivead` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `ad_id` varchar(500) DEFAULT NULL COMMENT '广告ID',
  `view_count` int(10) NOT NULL DEFAULT '0' COMMENT '观看次数',
  `reward_score` int(10) NOT NULL DEFAULT '0' COMMENT '奖励积分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_incentivead_view_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_incentivead_view_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=奖励积分',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励积分',
  `createtime` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_jiandan_recommend`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_jiandan_recommend` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_ladderabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_ladderabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `is_ladder_abonus_gld` int(10) NOT NULL DEFAULT '0' COMMENT '高等级参与低等级分红:1=开启,0=关闭',
  `ladder_abonus_mode` int(10) NOT NULL DEFAULT '1' COMMENT '分红模式:1=统一分红,2=多组分红',
  `is_deduct_daquachievement` int(10) NOT NULL DEFAULT '0' COMMENT '扣除大区业绩:1=开启,0=关闭',
  `ladder_abonus` text COMMENT '阶梯分红配置',
  `ladder_abonus_multiple` text COMMENT '多组分红配置',
  `is_ladder_abonus_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯分红平级奖:1=开启,0=关闭',
  `ladder_abonus_pingji_rate` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯分红平级平级奖比例',
  `settlement_abonus_stype` int(10) NOT NULL DEFAULT '0' COMMENT '分红结算类型:0=立即发放,1=日结周发,2=日结月发',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_laddermanage`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_laddermanage` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `show_month_income` int(10) NOT NULL DEFAULT '0' COMMENT '显示本月收益:1=开启,0=关闭',
  `manage_remove_daqu` int(10) NOT NULL DEFAULT '0' COMMENT '去除大区业绩:1=开启,0=关闭',
  `manage_jisuan` int(10) NOT NULL DEFAULT '1' COMMENT '计算方式:1=逐级减,2=直推减',
  `rule` text COMMENT '管理奖规则',
  `is_manage_assistant_reward` int(10) NOT NULL DEFAULT '0' COMMENT '管理辅助奖:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_ladderpingji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_ladderpingji` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `condition_type` int(10) NOT NULL DEFAULT '0' COMMENT '条件类型:0=直推指定等级用户,1=直推人数,2=团队人数',
  `reward_source` varchar(1000) DEFAULT NULL COMMENT '奖励来源',
  `rule` text COMMENT '规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_ladderpush`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_ladderpush` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `is_ladder_push_loop` int(10) NOT NULL DEFAULT '0' COMMENT '阶梯循环:1=开启,0=关闭',
  `rule` text COMMENT '阶梯规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_leveljicha`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_leveljicha` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_luckywheel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_luckywheel` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `lottery_obtain` varchar(255) NOT NULL DEFAULT '1' COMMENT '抽奖获取方式:1=购买商品,2=消费金额',
  `lottery_obtain_rule` text COMMENT '抽奖次数获取规则',
  `bg` varchar(255) DEFAULT NULL COMMENT '抽奖背景',
  `yp_bg` varchar(255) DEFAULT NULL COMMENT '转盘背景',
  `title_image` varchar(255) DEFAULT NULL COMMENT '标题图片',
  `pointer_image` varchar(255) DEFAULT NULL COMMENT '指针图片',
  `lottery_btn_image` varchar(255) DEFAULT NULL COMMENT '抽奖按钮图片',
  `record_btn_image` varchar(255) DEFAULT NULL COMMENT '记录按钮图片',
  `rule_btn_image` varchar(255) DEFAULT NULL COMMENT '规则按钮图片',
  `lottery_rule` text COMMENT '抽奖规则',
  `popup_image` varchar(255) DEFAULT NULL COMMENT '弹窗图片',
  `lottery_method` varchar(255) NOT NULL DEFAULT '1' COMMENT '抽奖方式:1=次数抽奖,2=积分抽奖',
  `lottery_score` int(10) NOT NULL DEFAULT '0' COMMENT '抽奖积分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_luckywheel_lottery_num_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_luckywheel_lottery_num_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '获取方式:1=购买商品,2=消费金额',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `total` int(10) NOT NULL DEFAULT '0' COMMENT '总次数',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '剩余次数',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待扣除,1=已扣除',
  `etime` int(10) NOT NULL DEFAULT '0' COMMENT '到期时间',
  `createtime` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_luckywheel_lottery_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_luckywheel_lottery_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '奖品类型',
  `prize_id` int(10) NOT NULL DEFAULT '0' COMMENT '奖品ID',
  `prize` text NOT NULL COMMENT '奖品信息',
  `code` varchar(100) DEFAULT NULL COMMENT '兑换码',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已兑换,0=待兑换',
  `dhtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '兑换时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `lottery_method` int(10) NOT NULL DEFAULT '1' COMMENT '抽奖方式:1=次数抽奖,2=积分抽奖',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_luckywheel_prize`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_luckywheel_prize` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '奖励类型:0=谢谢参与,1=余额,2=积分,3=其他',
  `image` varchar(255) DEFAULT NULL COMMENT '奖励图片',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `reward` text COMMENT '奖励内容',
  `probability` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '中奖概率',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_luckywheel_zhiding`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_luckywheel_zhiding` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `prize_id` int(10) NOT NULL DEFAULT '0' COMMENT '奖品ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已抽奖,0=待抽奖',
  `cjtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '抽奖时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_manabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_manabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `rule` text COMMENT '规则配置',
  `jiesuan_day` int(10) NOT NULL DEFAULT '1' COMMENT '分红结算日',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_management`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_management` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `is_management_assistant_reward` int(10) NOT NULL DEFAULT '0' COMMENT '管理奖辅助奖:1=开启,0=关闭',
  `management_type` int(10) NOT NULL DEFAULT '1' COMMENT '管理奖类型:1=跟随等级,2=单独计算',
  `management_reward` text COMMENT '管理奖配置',
  `management_jisuan` int(10) NOT NULL DEFAULT '1' COMMENT '管理奖计算方式:1=逐级减,2=直推减',
  `management_remove_daqu` int(10) NOT NULL DEFAULT '0' COMMENT '去除大区业绩:1=开启,0=关闭',
  `management_jiesuan_day` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '管理奖结算日',
  `show_month_commission` int(10) NOT NULL DEFAULT '0' COMMENT '显示本月管理奖:1=是,0=否',
  `repurchase_xd_calculate` int(10) NOT NULL DEFAULT '0' COMMENT '复购下单计算:1=开启,0=关闭',
  `relationship_type` int(10) NOT NULL DEFAULT '0' COMMENT '关系计算:0=当前关系,1=原始关系',
  `year_month_jisuan` int(10) NOT NULL DEFAULT '0' COMMENT '年累计月计算:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_member_card`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_member_card` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '会员卡名称',
  `give` varchar(255) DEFAULT NULL COMMENT '赠送:1=积分,2=优惠券',
  `give_score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '赠送积分',
  `give_coupon` text COMMENT '赠送优惠券',
  `style` varchar(255) NOT NULL COMMENT '样式',
  `yx_day` int(10) NOT NULL DEFAULT '10' COMMENT '有效期天数，-1=永久',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '价格',
  `discount` decimal(10,1) unsigned NOT NULL DEFAULT '10.0' COMMENT '折扣',
  `content` text NOT NULL COMMENT '使用说明',
  `is_fenxiao` int(10) NOT NULL DEFAULT '0' COMMENT '分销状态:1=开启,0=关闭',
  `commission_rule` int(10) NOT NULL DEFAULT '0' COMMENT '分销规则:0=不开启,1=统一佣金,2=详细佣金',
  `commission1` text COMMENT '一级佣金配置',
  `commission2` text COMMENT '二级佣金配置',
  `commission3` text COMMENT '三级佣金配置',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `icon` varchar(255) DEFAULT NULL COMMENT '会员卡图标',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_member_card_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_member_card_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单号',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单金额',
  `member_card_id` int(10) NOT NULL DEFAULT '0' COMMENT '会员卡ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '支付状态:1=已支付,0=未支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `endtime` int(11) NOT NULL DEFAULT '0' COMMENT '会员卡到期时间，-1永久',
  `one_share` int(10) NOT NULL DEFAULT '0',
  `two_share` int(10) NOT NULL DEFAULT '0',
  `three_share` int(10) NOT NULL DEFAULT '0',
  `info` text COMMENT '会员卡数据',
  `is_fenzhang` int(10) NOT NULL DEFAULT '0' COMMENT '分账:1=开启,0=关闭',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `sup_path` text COMMENT '推荐路径',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_merchant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_merchant` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '绑定用户',
  `name` varchar(100) DEFAULT NULL COMMENT '商户名称',
  `logo` varchar(255) DEFAULT NULL COMMENT '商家logo',
  `realname` varchar(100) DEFAULT NULL COMMENT '联系人',
  `mobile` varchar(100) DEFAULT NULL COMMENT '联系电话',
  `balance` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '余额',
  `balance_total` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '累计余额',
  `province` varchar(100) DEFAULT NULL COMMENT '省份',
  `city` varchar(100) DEFAULT NULL COMMENT '城市',
  `area` varchar(100) DEFAULT NULL COMMENT '区县',
  `address` varchar(100) DEFAULT NULL COMMENT '详细地址',
  `lng` double NOT NULL DEFAULT '0' COMMENT '经度',
  `lat` double NOT NULL DEFAULT '0' COMMENT '纬度',
  `yy_time` varchar(100) DEFAULT NULL COMMENT '营业时间',
  `introduction` varchar(255) DEFAULT NULL COMMENT '门店简介',
  `content` longtext COMMENT '门店介绍',
  `detail_images` text COMMENT '详情图片',
  `images` text COMMENT '门店图片',
  `is_fenxiao` int(10) NOT NULL DEFAULT '0' COMMENT '分销功能:1=开启,0=关闭',
  `commission_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分润佣金比例',
  `yy_status` int(10) NOT NULL DEFAULT '1' COMMENT '营业状态:1=开启,0=关闭',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `is_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '审核通过:1=是,0=否',
  `sh_status` int(10) NOT NULL DEFAULT '0' COMMENT '审核状态:0=待审核,1=通过,2=驳回',
  `sh_time` int(11) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `sh_data` longtext COMMENT '审核数据',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `category_id` varchar(500) DEFAULT NULL COMMENT '商户分类',
  `score` decimal(10,1) NOT NULL DEFAULT '5.0' COMMENT '评分',
  `sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '推荐人ID',
  `sup_commission` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '推荐佣金比例',
  `hexiao_user_id` varchar(2000) DEFAULT NULL COMMENT '核销员',
  `pt_commission` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '平台抽成比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_merchant_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_merchant_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '分类名称',
  `image` varchar(255) DEFAULT NULL COMMENT '分类图片',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_merchant_money_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_merchant_money_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL,
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动金额',
  `befores` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动前',
  `afters` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动后',
  `remarks` varchar(255) NOT NULL COMMENT '备注',
  `info` text NOT NULL COMMENT '数据',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '金额类型:1=余额',
  `item_type` int(10) NOT NULL DEFAULT '0' COMMENT '操作类型:1=商品订单结算,2=余额提现,3=提现驳回',
  `item_id` varchar(100) NOT NULL COMMENT '项目ID',
  `createtime` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_merchant_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_merchant_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `apply_status` int(10) NOT NULL DEFAULT '0' COMMENT '商户申请:1=开启,0=关闭',
  `apply_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '申请审核:1=开启,0=关闭',
  `apply_condition_type` int(10) NOT NULL DEFAULT '0' COMMENT '申请条件:0=无条件,1=购买商品,2=直推指定等级人数,3=直推人数,4=团队人数',
  `apply_condition` text COMMENT '申请条件',
  `goods_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '商品审核:1=开启,0=关闭',
  `daozhang_type` int(10) NOT NULL DEFAULT '0' COMMENT '到账时间:0=订单完成后,1=订单过售后期后',
  `is_fenxiao` int(10) NOT NULL DEFAULT '0' COMMENT '分销功能:1=开启,0=关闭',
  `edit_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '编辑审核:1=开启,0=关闭',
  `edit_goods_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '编辑商品审核:1=开启,0=关闭',
  `withdrawal` text COMMENT '提现配置',
  `banner` varchar(255) DEFAULT NULL COMMENT '商户banner',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_mergelevel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_mergelevel` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_mode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_mode` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(100) DEFAULT NULL COMMENT '模式名称',
  `sdesc` text COMMENT '模式描述',
  `content` text COMMENT '模式内容',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_money_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_money_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动金额',
  `befores` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动前',
  `afters` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '变动后',
  `remarks` varchar(255) NOT NULL COMMENT '备注',
  `info` longtext COMMENT '数据',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '金额类型:1=余额,2=积分,3=冻结收益,4=复购金',
  `item_type` int(10) NOT NULL DEFAULT '0' COMMENT '操作类型:1=商品支付,2=积分商品兑换,3=后台充值,4=订单退款,5=余额/积分提现,6=拒绝提现,7=充值余额,8=充值积分,9=佣金提现打款,10=余额/积分返还,11=佣金结算,12=资金转账,21=会员卡赠送,22=收益冻结,23=收益解冻',
  `item_id` varchar(100) DEFAULT NULL COMMENT '项目ID',
  `extend` text COMMENT '附加数据',
  `createtime` int(11) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_news_article`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_news_article` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `author` varchar(100) DEFAULT NULL COMMENT '作者',
  `author_avatar` varchar(255) DEFAULT NULL COMMENT '作者头像',
  `title` varchar(100) DEFAULT NULL COMMENT '文章标题',
  `thumb` text COMMENT '文章封面',
  `content` longtext COMMENT '文章内容',
  `link` text COMMENT '文章链接',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=普通文章,2=公众号文章',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `browse` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '浏览量',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `introduction` varchar(500) DEFAULT NULL COMMENT '文章简介',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_news_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_news_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=文章,2=视频',
  `title` varchar(100) NOT NULL COMMENT '分类标题',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_news_video`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_news_video` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `title` varchar(100) DEFAULT NULL COMMENT '视频标题',
  `thumb` varchar(255) DEFAULT NULL COMMENT '视频封面',
  `content` text COMMENT '视频链接',
  `link` text COMMENT '视频链接',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=普通视频,2=视频链接',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `browse` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '浏览量',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_notice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_notice` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=系统通知,1=消息推送',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `title` varchar(255) DEFAULT NULL COMMENT '标题',
  `content` longtext COMMENT '内容',
  `link` varchar(255) DEFAULT NULL COMMENT '跳转链接',
  `is_read` int(10) NOT NULL DEFAULT '0' COMMENT '已读:1=是,0=否',
  `readtime` int(11) NOT NULL DEFAULT '0' COMMENT '阅读时间',
  `extend` text COMMENT '信息',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `content_type` int(10) NOT NULL DEFAULT '1' COMMENT '内容类型:1=文本,2=链接',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_notice_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_notice_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_npingji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_npingji` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `layer` int(10) NOT NULL DEFAULT '1' COMMENT '平级奖层数',
  `deduct_direction` int(10) NOT NULL DEFAULT '0' COMMENT '扣除方向:0=向下扣除,1=向上扣除',
  `deduct_item` varchar(255) NOT NULL DEFAULT '1' COMMENT '扣除奖项',
  `reward_calculate` int(10) NOT NULL DEFAULT '1' COMMENT '奖励计算方式:1=订单金额百分比,2=直推收入百分比',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单号',
  `user_id` int(10) NOT NULL DEFAULT '0',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '所属门店',
  `order_type` int(11) NOT NULL DEFAULT '1' COMMENT '订单类型:1=虚拟商品(卡密),2=实物商品(快递),3=核销商品,4=虚拟商品(不发货)',
  `user_coupon_id` int(10) NOT NULL DEFAULT '0' COMMENT '优惠券ID',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '支付金额(商品金额+运费)',
  `profit_amount` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '利润金额',
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '成本价',
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单总金额，未折扣价格(商品金额+运费)',
  `discount_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '折扣金额',
  `discount_vip_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '会员折扣',
  `discount_coupon_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '优惠券折扣',
  `original_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品原价',
  `repurchase_currency` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '抵扣复购金',
  `balance` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '抵扣余额',
  `paytype` int(10) NOT NULL DEFAULT '1' COMMENT '1 微信支付 2 余额支付 3 分享领取 ',
  `is_pay` int(10) NOT NULL DEFAULT '0' COMMENT '是否支付:0=未支付,1=已支付',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=待发货/待核销,2=已发货,3=已完成/已核销,-1=已取消',
  `refund_status` int(10) NOT NULL DEFAULT '-1' COMMENT '退款状态:-1=未退款,0=待审核,1=已退款,2=已拒绝',
  `goods_info` longtext COMMENT '商品信息',
  `express_fee` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '运费',
  `is_hexiao` int(10) NOT NULL DEFAULT '0' COMMENT '核销订单:1=是,0=否',
  `hexiao_realname` varchar(100) DEFAULT NULL COMMENT '用户姓名',
  `hexiao_mobile` varchar(100) DEFAULT NULL COMMENT '用户电话',
  `hexiao_total` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '核销总次数',
  `hexiao_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '核销次数',
  `hexiao_uid` int(10) NOT NULL DEFAULT '0' COMMENT '核销用户',
  `hexiao_time` bigint(16) DEFAULT '0' COMMENT '核销时间',
  `hexiao_qrcode` varchar(255) DEFAULT NULL COMMENT '核销二维码',
  `hexiao_code` varchar(20) DEFAULT NULL COMMENT '核销码',
  `hexiao_wxacode` varchar(255) DEFAULT NULL COMMENT '核销小程序码',
  `hexiao_store` text COMMENT '核销门店',
  `delivery_method` int(10) NOT NULL DEFAULT '1' COMMENT '配送方式:1=快递配送,2=门店核销',
  `delivery_username` varchar(50) DEFAULT NULL COMMENT '收货人',
  `delivery_mobile` varchar(20) DEFAULT NULL COMMENT '收货电话',
  `delivery_province` varchar(20) DEFAULT NULL COMMENT '省份',
  `delivery_city` varchar(50) DEFAULT NULL COMMENT '城市',
  `delivery_area` varchar(50) DEFAULT NULL COMMENT '区',
  `delivery_address` varchar(1000) DEFAULT NULL COMMENT '详细地址',
  `delivery_street` varchar(255) DEFAULT NULL,
  `express` text COMMENT '物流信息',
  `deliver_type` int(10) NOT NULL DEFAULT '1' COMMENT '发货类型:1=按订单发货,2=按商品发货,3=自定义发货',
  `deliverytime` int(11) NOT NULL DEFAULT '0' COMMENT '发货时间',
  `pay_time` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `completetime` int(11) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `one_share` int(11) NOT NULL DEFAULT '0',
  `two_share` int(11) NOT NULL DEFAULT '0',
  `three_share` int(11) NOT NULL DEFAULT '0',
  `remarks` varchar(500) DEFAULT NULL,
  `platform` varchar(100) NOT NULL DEFAULT 'wxapp',
  `is_fenzhang` int(10) NOT NULL DEFAULT '0' COMMENT '分账:1=开启,0=关闭',
  `transaction_id` varchar(100) DEFAULT NULL COMMENT '微信支付单号',
  `is_cloud_warehouse` int(10) NOT NULL DEFAULT '0' COMMENT '云仓商品:1=是,0=否',
  `is_queue_modeok` int(10) NOT NULL DEFAULT '0' COMMENT '执行免单:1=是,0=否',
  `is_asales_end` int(10) NOT NULL DEFAULT '0' COMMENT '售后期结束:1=是,0=否',
  `asales_end_time` int(11) NOT NULL DEFAULT '0' COMMENT '售后期结束时间',
  `order_source` int(10) NOT NULL DEFAULT '0' COMMENT '订单来源:0=商城订单,1=秒杀订单,2=云仓提货订单,3=拼团订单,4=疯狂卖货模式复购,5=超级卖货模式复购	,6=礼品赠送',
  `pintuan_order_id` int(10) NOT NULL DEFAULT '0' COMMENT '拼团主订单ID',
  `pintuan_status` int(10) NOT NULL DEFAULT '-1' COMMENT '拼团状态:-1=待支付,0=拼团中,1=拼团成功,2=拼团失败',
  `jiesuan_status` int(10) NOT NULL DEFAULT '0' COMMENT '商户订单结算状态:0=待结算,1=已结算,2=已到账',
  `daozhang_time` int(11) NOT NULL DEFAULT '0' COMMENT '商户订单到账时间',
  `is_crazy` int(10) NOT NULL DEFAULT '0' COMMENT '疯狂卖货模式订单:1=是,0=否',
  `is_super_maihuo` int(10) NOT NULL DEFAULT '0' COMMENT '超级卖货模式订单:1=是,0=否',
  `rebate_pintuan_status` int(10) NOT NULL DEFAULT '-1' COMMENT '返利拼团:-1=否,0=未拼中,1=已拼中',
  `is_add_sabonus` int(10) NOT NULL DEFAULT '0' COMMENT '加入股份分红:1=是,0=否',
  `is_electronic_waybill_print` int(10) NOT NULL DEFAULT '0' COMMENT '电子面单订单:1=是,0=否',
  `gift_status` int(10) NOT NULL DEFAULT '-1' COMMENT '礼品状态:-1=不是礼品,0=待领取,1=已领取',
  `gift_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '礼品领取用户',
  `gift_receive_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '礼品领取时间',
  `is_hexiao_quantity` int(10) NOT NULL DEFAULT '0' COMMENT '核销数量:1=开启,0=关闭',
  `extend` longtext COMMENT '扩展数据',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '添加时间',
  `cash_pay_shenhe` int(10) NOT NULL DEFAULT '-1' COMMENT '线下支付:-1=否,0=待审核,1=已通过,2=已驳回',
  `sup_path` text COMMENT '推荐路径',
  `float_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '浮动金额',
  `third_party` int(10) NOT NULL DEFAULT '0' COMMENT '第三方支付:0=否,1=斗拱',
  `score` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '抵扣积分',
  `create_method` int(10) NOT NULL DEFAULT '0' COMMENT '创建方式:0=用户下单,1=后台录单',
  `discount_bargain_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '砍价优惠',
  `is_bargain_order` int(10) NOT NULL DEFAULT '0' COMMENT '砍价订单:1=是,0=否',
  `is_manual_abonus` int(10) NOT NULL DEFAULT '1' COMMENT '手动分红:1=开启,0=关闭',
  `pintuan_miandan_status` int(10) NOT NULL DEFAULT '-1' COMMENT '拼团免单:-1=否,0=未拼中,1=拼中',
  `deduct_stock` int(10) NOT NULL DEFAULT '1' COMMENT '扣除库存:1=是,0=否',
  `yuyue_status` int(10) NOT NULL DEFAULT '0' COMMENT '预约状态:1=开启,0=关闭',
  `contribute_vadded_price` decimal(16,6) NOT NULL DEFAULT '-1.000000' COMMENT '贡献分价格(-1=未读取)',
  `delivery_status` int(10) NOT NULL DEFAULT '0' COMMENT '配送状态:0=未下单,1=新订单,2=待接单,3=取货中,4=配送中,5=异常单,6=退款单,7=已完成,8=配送取消,9=骑手到店,11=骑手转单,12=妥投异常',
  `delivery_shopNumber` int(10) NOT NULL DEFAULT '0' COMMENT '外卖取餐号',
  `delivery_orderNo` varchar(100) DEFAULT NULL COMMENT '配送订单号',
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_createtime` (`createtime`),
  KEY `idx_status` (`status`),
  KEY `idx_user_time` (`user_id`,`createtime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_goods` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商家ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '实付价格',
  `profit_amount` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品利润金额',
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '成本价',
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '原价',
  `discount_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00',
  `discount_vip_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '会员折扣',
  `discount_coupon_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '优惠券折扣',
  `total` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '数量',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `goods_info` longtext COMMENT '商品信息',
  `upgrade_score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分销积分',
  `user_coupon_id` int(10) NOT NULL DEFAULT '0' COMMENT '优惠券ID',
  `sku` text COMMENT '规格组合数据',
  `sku_id` int(10) NOT NULL DEFAULT '0' COMMENT '规格组合ID',
  `sku_name` varchar(500) DEFAULT NULL COMMENT '规格组合名称',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '商品类型:0=普通商品,1=特价商品',
  `seckill_activity_id` int(10) NOT NULL DEFAULT '0' COMMENT '特价活动ID',
  `seckill_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '特价商品ID',
  `is_cumulative_fanhuan` int(10) NOT NULL DEFAULT '0' COMMENT '累计返还:1=完成,0=未完成',
  `pintuan_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '拼团商品ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `float_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '浮动金额',
  `is_cloud_warehouse` int(10) NOT NULL DEFAULT '0' COMMENT '云仓商品:0=否,1=是',
  `is_cloud_warehouse_jinhuo` int(10) NOT NULL DEFAULT '0' COMMENT '云仓商品进货:0=否,1=是',
  `manabonus_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分红管理奖金额',
  `apabonus_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '业绩占比分红金额',
  `is_achievement_jisuan` int(10) NOT NULL DEFAULT '1' COMMENT '业绩计算:1=开启.0=关闭',
  `discount_bargain_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '砍价优惠',
  `bargain_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '砍价商品ID',
  `is_sreturn` int(10) NOT NULL DEFAULT '0' COMMENT '静态返还',
  PRIMARY KEY (`id`),
  KEY `idx_stat_og` (`order_id`,`is_achievement_jisuan`,`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_goods_hxcode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_goods_hxcode` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `hexiao_code` varchar(100) DEFAULT NULL COMMENT '核销码',
  `hexiao_qrcode` varchar(255) DEFAULT NULL COMMENT '核销二维码',
  `hexiao_wxacode` varchar(255) DEFAULT NULL COMMENT '核销小程序码',
  `hexiao_total` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '核销总次数',
  `hexiao_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '核销次数',
  `hexiao_uid` int(10) NOT NULL DEFAULT '0' COMMENT '核销用户',
  `hexiao_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '核销时间',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '核销状态:1=已核销,0=待核销',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_hexiao_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_hexiao_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `hexiao_total` int(10) NOT NULL DEFAULT '0' COMMENT '核销总次数',
  `hexiao_num` int(10) NOT NULL DEFAULT '0' COMMENT '待核销次数',
  `hxcode_id` int(10) NOT NULL DEFAULT '0' COMMENT '核销码ID',
  `info` longtext COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '核销时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `user` varchar(100) DEFAULT NULL COMMENT '操作用户',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `content` varchar(500) DEFAULT NULL COMMENT '内容',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_refund`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_refund` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '退款单号',
  `order_id` int(11) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `mobile` varchar(20) DEFAULT NULL COMMENT '联系人',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '退款金额',
  `content` varchar(500) DEFAULT NULL COMMENT '退款原因',
  `images` text COMMENT '商品图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=已退款,2=已拒绝',
  `refundtime` int(11) NOT NULL DEFAULT '0' COMMENT '退款时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_order_yuyue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_yuyue` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `yy_stime` bigint(16) NOT NULL DEFAULT '0' COMMENT '预约开始时间',
  `yy_etime` bigint(16) NOT NULL DEFAULT '0' COMMENT '预约结束时间',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待核销,1=已核销',
  `hx_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '核销时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pabonus_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pabonus_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(255) DEFAULT NULL COMMENT '项目名称',
  `status` varchar(100) DEFAULT NULL COMMENT '项目状态',
  `edate` datetime DEFAULT NULL COMMENT '截止日期',
  `content` text COMMENT '项目内容',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '绑定商品',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pabonus_goods_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pabonus_goods_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '项目ID',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红金额',
  `each_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每股金额',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '分红人数',
  `abonus_num` int(10) NOT NULL DEFAULT '0' COMMENT '分红分数',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pabonus_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pabonus_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '项目ID',
  `num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分红股份',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红金额',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_paidan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_paidan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=关闭,1=开启',
  `rule` text COMMENT '规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_paidan_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_paidan_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `layer` int(10) NOT NULL DEFAULT '0' COMMENT '层数',
  `total` int(10) NOT NULL DEFAULT '0' COMMENT '总人数',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '当前人数',
  `total_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '奖励总金额',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '已获得奖励金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待完成,1=已完成',
  `ctime` int(10) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `unlock_order` int(10) NOT NULL DEFAULT '0' COMMENT '解锁自购单数',
  `unlock_order_ok` int(10) NOT NULL DEFAULT '0' COMMENT '已自购单数',
  `createtime` int(10) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_paihangbang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_paihangbang` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `ranking_method` int(10) NOT NULL DEFAULT '1' COMMENT '排名方式:1=团队业绩,2=直推业绩',
  `reward_source` int(10) NOT NULL DEFAULT '0' COMMENT '奖励来源:0=奖金池,1=购买商品',
  `reward_buy_goods` varchar(500) DEFAULT NULL COMMENT '奖励购买商品',
  `reward_buy_count` int(10) NOT NULL DEFAULT '0' COMMENT '每多少单分红',
  `achievement_time` int(10) NOT NULL DEFAULT '1' COMMENT '业绩计算时间:1=本月,2=本季度,3=本年',
  `reward_rate` int(10) NOT NULL DEFAULT '0' COMMENT '奖励比例（资金池金额、商品金额百分比）',
  `reward_ranking` int(10) NOT NULL DEFAULT '0' COMMENT '奖励排名',
  `reward_rule` text COMMENT '奖励规则',
  `bg_image` varchar(255) DEFAULT NULL COMMENT '背景图片',
  `banner_image` varchar(255) DEFAULT NULL COMMENT 'banner图片',
  `reward_buy_ok` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '已购单数',
  `reward_buy_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '购买商品累计金额',
  `is_manual_jiesuan` int(10) NOT NULL DEFAULT '0' COMMENT '手动结算:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pay_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pay_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `openid` varchar(255) DEFAULT NULL COMMENT 'openid',
  `order_no` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00',
  `order_type` int(10) NOT NULL DEFAULT '1' COMMENT '订单类型:1=商品订单,2=充值订单,3=会员卡订单,4=预存款订单',
  `is_pay` int(10) NOT NULL DEFAULT '0',
  `paytype` int(10) NOT NULL DEFAULT '1' COMMENT '支付类型:1=微信支付,2=余额支付',
  `paytime` int(11) NOT NULL DEFAULT '0',
  `mchid` varchar(100) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL COMMENT '微信订单号',
  `is_shipping` int(10) NOT NULL DEFAULT '0' COMMENT '是否上传发货信息:1=是,0=否',
  `alipay_trade_no` varchar(100) DEFAULT NULL COMMENT '支付宝交易单号',
  `platform` varchar(100) DEFAULT NULL COMMENT '下单平台',
  `createtime` int(11) NOT NULL DEFAULT '0',
  `pay_voucher` varchar(255) DEFAULT NULL COMMENT '线下支付凭证',
  `order_trade_no` varchar(255) DEFAULT NULL COMMENT '交易流水号',
  `third_party` int(10) NOT NULL DEFAULT '0' COMMENT '第三方支付:0=否,1=斗拱',
  `third_party_no` varchar(255) DEFAULT NULL COMMENT '第三方支付单号',
  `third_party_info` text COMMENT '第三方订单信息',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `fenzhang_order_no` varchar(100) DEFAULT NULL COMMENT '分账单号',
  `fenzhang_status` int(10) NOT NULL DEFAULT '-1' COMMENT '分账状态:-1=不分账,0=待分账,1=已分账',
  `fenzhang_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '分账时间',
  `payroute_id` int(10) NOT NULL DEFAULT '0' COMMENT '支付ID',
  `payroute_level` int(10) NOT NULL DEFAULT '-1' COMMENT '支付用户等级',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_payroute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_payroute` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_payroute_pay`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_payroute_pay` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '分销等级',
  `pay` text COMMENT '支付配置',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pingji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pingji` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `pingji_calculate` int(10) NOT NULL DEFAULT '2' COMMENT '计算方式:1=订单金额百分比,2=下级收入百分比',
  `pingji_layer` int(10) NOT NULL DEFAULT '1' COMMENT '平级奖代数',
  `pingji_type` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖类型:0=普通平级,1=下单平级',
  `pingji_reward_num` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖获得人数',
  `zhitui_pingji` int(10) NOT NULL DEFAULT '0' COMMENT '直推平级:1=开启,0=关闭',
  `limit_num` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖限制层数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pintuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pintuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `bg` varchar(255) NOT NULL DEFAULT '/assets/images/plugin/pintuan/bg.jpg' COMMENT '拼团背景',
  `bg_color` varchar(255) NOT NULL DEFAULT '#FD4349,#FF6A4E' COMMENT '背景颜色',
  `pintuan_desc` text COMMENT '拼团玩法',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pintuan_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pintuan_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '绑定商品',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '拼团价格',
  `pintuan_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '成团人数',
  `buy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '购买次数',
  `virtual_pintian` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '虚拟成团',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '活动库存',
  `is_limitedtime` int(10) NOT NULL DEFAULT '0' COMMENT '组团限时:1=开启,0=关闭',
  `yx_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '有效时长',
  `is_tuanzhangyh` int(10) NOT NULL DEFAULT '0' COMMENT '团长优惠:1=开启,0=关闭',
  `kaituan_price` decimal(10,0) unsigned NOT NULL DEFAULT '0' COMMENT '开团价格',
  `auto_pintuan_success` int(10) NOT NULL DEFAULT '0' COMMENT '自动拼团成功:1=开启,0=关闭',
  `plugin` text COMMENT '插件数据',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=上架,0=下架',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `endtime` int(11) NOT NULL DEFAULT '0' COMMENT '截止时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `is_sync_stock` int(10) NOT NULL DEFAULT '0' COMMENT '同步库存:1=开启,0=关闭',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pintuan_miandan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pintuan_miandan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pintuan_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pintuan_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `pintuan_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '拼团商品',
  `total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '成团人数',
  `residue` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '剩余人数',
  `tz_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '团长ID',
  `tz_price` decimal(10,0) unsigned NOT NULL DEFAULT '0' COMMENT '团长购买价格',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '拼团价格',
  `status` int(10) NOT NULL DEFAULT '-1' COMMENT '状态:-1=待支付,0=拼团中,1=拼团成功,2=拼团失败,-2=关闭拼团',
  `starttime` int(11) NOT NULL DEFAULT '0' COMMENT '开始时间',
  `endtime` int(11) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `jiesuantime` int(11) NOT NULL DEFAULT '0' COMMENT '结算时间',
  `goods` longtext COMMENT '商品数据',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_plugin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_plugin` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(100) DEFAULT NULL COMMENT '应用名称',
  `ident` varchar(100) DEFAULT NULL,
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '应用类型',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=显示,0=隐藏',
  `icon` varchar(255) DEFAULT NULL COMMENT '应用图标',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `url` varchar(255) DEFAULT NULL COMMENT '链接',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_printer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_printer` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '打印机名称',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '打印机品牌:1=易联云auth2.0接口(支持K4及以上)',
  `content` text COMMENT '打印机参数',
  `total` int(10) NOT NULL DEFAULT '1' COMMENT '打印联数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_problem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_problem` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `content` text COMMENT '内容',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='常见问题';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_pyramid`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_pyramid` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `pingji_calculate` int(10) NOT NULL DEFAULT '0' COMMENT '平级奖计算:0=当前关系计算,1=原始关系计算',
  `commission1_calculate` int(10) NOT NULL DEFAULT '0' COMMENT '直推奖计算:0=当前关系计算,1=原始关系计算',
  `is_transfer` int(10) NOT NULL DEFAULT '0' COMMENT '跳出模式:1=开启,0=关闭',
  `mode` int(10) NOT NULL DEFAULT '0' COMMENT '模式:0=常规模式,1=大公排模式',
  `slip_method` int(10) NOT NULL DEFAULT '0' COMMENT '滑落方式:0=顺序滑落,1=平均滑落',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_queue_award`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_queue_award` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `queue_goods` text COMMENT '排队商品',
  `queue_award_num` int(10) NOT NULL DEFAULT '0' COMMENT '排队人数',
  `queue_award_rate` int(10) NOT NULL DEFAULT '0' COMMENT '排队奖励比例',
  `is_multiple_queue` int(10) NOT NULL DEFAULT '0' COMMENT '单人多排:1=开启,0=关闭',
  `reward_source` int(10) NOT NULL DEFAULT '0' COMMENT '奖励来源:0=见单奖',
  `rule` text COMMENT '规则配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_queue_award_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_queue_award_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `rank` int(10) NOT NULL COMMENT '排队',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `rule_index` int(10) NOT NULL DEFAULT '-1' COMMENT '规则下标',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `goods_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '商品金额',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_queue_mode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_queue_mode` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `miandan_total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '免单比例',
  `each_order_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每单比例',
  `queue_stype` int(10) NOT NULL DEFAULT '1' COMMENT '排单类型:1=订单付款后排单,2=订单完成后排单',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `queue_method` int(10) NOT NULL DEFAULT '0' COMMENT '排队方式:0=统一排队,1=商品单独排队',
  `queue_strikeout_ztfg_order` int(10) NOT NULL DEFAULT '0' COMMENT '排队出局直推复购单数',
  `queue_strikeout_zhitui_order` int(10) NOT NULL DEFAULT '0' COMMENT '排队直推出局单数',
  `queue_strikeout_repurchase_order` int(10) NOT NULL DEFAULT '0' COMMENT '排队复购出局单数',
  `queue_exit_score` int(10) NOT NULL DEFAULT '0' COMMENT '退出排队返回积分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_queue_mode_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_queue_mode_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '免单总额',
  `surplus_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '剩余免单',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '免单订单',
  `rank` int(10) NOT NULL DEFAULT '0',
  `info` longtext NOT NULL COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `og_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `ztfg_order` int(10) NOT NULL DEFAULT '0' COMMENT '直推复购单数',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已完成,0=待完成',
  `ctime` int(10) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `is_exit` int(10) NOT NULL DEFAULT '0' COMMENT '退出:1=是,0=否',
  `exit_score` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '退出奖励积分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_queue_mode_user_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_queue_mode_user_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '免单用户ID',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '免单金额',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `info` longtext NOT NULL COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `og_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=排队免单,1=排队直推免单',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_qwen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_qwen` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `apikey` varchar(500) DEFAULT NULL COMMENT 'API KEY',
  `model` varchar(100) DEFAULT 'qwen-max' COMMENT '模型',
  `levels` varchar(255) DEFAULT NULL COMMENT '使用等级',
  `dialogue_title` varchar(100) DEFAULT NULL COMMENT '对话标题',
  `dialogue_icon` varchar(255) DEFAULT NULL COMMENT '对话图标',
  `dialogue_tips` varchar(255) DEFAULT NULL COMMENT '对话提示',
  `ai_nickname` varchar(255) NOT NULL DEFAULT 'AI助手' COMMENT 'AI昵称',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_qwen_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_qwen_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `ckey` varchar(100) DEFAULT NULL COMMENT '对话KEY',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '回答ID',
  `content` text COMMENT '对话内容',
  `role` varchar(100) NOT NULL DEFAULT 'user' COMMENT '类型:user=用户,system=AI',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已完成,0=未完成',
  `ctime` bigint(16) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_rebate_pintuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_rebate_pintuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `daozhang_type` int(10) NOT NULL DEFAULT '0' COMMENT '到账时间:0=拼中后,1=发货后,2=完成后',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_recharge_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_recharge_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(100) DEFAULT NULL,
  `user_id` int(10) NOT NULL DEFAULT '0',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '充值金额',
  `actual_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '实际到账',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '充值类型:1=充值余额,2=充值积分',
  `mode` int(10) NOT NULL DEFAULT '1' COMMENT '充值方式:1=微信充值,2=银行卡充值,3=支付宝充值',
  `pay_pingzheng` varchar(255) DEFAULT NULL COMMENT '支付凭证',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:0=待审核,1=已通过,2=已拒绝',
  `is_pay` int(10) NOT NULL DEFAULT '0',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型:1=微信支付,2=银行卡,3=支付宝',
  `paytime` int(11) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0',
  `platform` varchar(100) DEFAULT NULL COMMENT '平台',
  `reason` varchar(500) DEFAULT NULL COMMENT '拒绝原因',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_repurchase_jiandan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_repurchase_jiandan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `repurchase_goods` varchar(255) DEFAULT NULL COMMENT '复购商品',
  `mode` int(10) NOT NULL DEFAULT '0' COMMENT '模式:0=常规模式,1=大公排模式	',
  `layer` int(10) NOT NULL DEFAULT '12' COMMENT '奖励最高层数',
  `slip_method` int(10) NOT NULL DEFAULT '0' COMMENT '滑落方式:0=顺序滑落,1=平均滑落',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=标准模式,2=逐级模式',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_repurchase_jiandan_rermission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_repurchase_jiandan_rermission` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `layer` int(10) NOT NULL DEFAULT '0' COMMENT '奖励层数',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_repurchase_jiandan_rermission_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_repurchase_jiandan_rermission_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT 'PID',
  `og_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品订单ID',
  `createtime` varchar(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_return`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '返还类型:1=下单返还,2=按天返还,3=加权返还,4=按月返还',
  `currency` varchar(100) NOT NULL DEFAULT '1' COMMENT '返还币种:1=余额,2=积分',
  `return_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还总额',
  `return_total_score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还总额(积分)',
  `return_day` int(10) NOT NULL DEFAULT '0' COMMENT '返还天数',
  `return_rule` int(10) NOT NULL DEFAULT '1' COMMENT '返还规则:1=商品返还,2=订单返还',
  `return_date` date DEFAULT NULL COMMENT '开始返还日期',
  `return_type` int(10) NOT NULL DEFAULT '1' COMMENT '返还时间:1=订单付款后返还,2=订单完成后返还',
  `return_rule_content` text COMMENT '返还详细规则',
  `return_rule_detailed` int(10) NOT NULL DEFAULT '0' COMMENT '详细规则:1=开启,0=关闭',
  `return_jiaquan` int(10) NOT NULL DEFAULT '0' COMMENT '加权分红比例',
  `error` int(10) NOT NULL DEFAULT '0',
  `texts` text,
  `oper_time` int(10) NOT NULL DEFAULT '0' COMMENT '最近执行时间',
  `zhitui_reward` text COMMENT '直推奖励',
  `dt_release` int(10) NOT NULL DEFAULT '0' COMMENT '当天返还:1=开启,0=关闭',
  `release_method` varchar(100) NOT NULL DEFAULT '0' COMMENT '触发方式:0=自动触发,1=签到触发,2=分享触发,3=直推下单触发,4=看视频触发',
  `team_reward_layer` int(10) NOT NULL DEFAULT '0' COMMENT '团队奖励层数',
  `is_accelerate` int(10) NOT NULL DEFAULT '0' COMMENT '加速返还:1=开启,0=关闭',
  `accelerate_rule` text COMMENT '加速规则',
  `auto_tixian` int(10) NOT NULL DEFAULT '0' COMMENT '自动提现微信:0=关闭,1=开启',
  `achievement_rate` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '业绩返还比例',
  `return_day_score` int(10) NOT NULL DEFAULT '0' COMMENT '返还天数(积分)',
  `achievement_return_limit` int(10) NOT NULL DEFAULT '0' COMMENT '业绩加权返还限制比例',
  `video_return_second` int(10) NOT NULL DEFAULT '30' COMMENT '看视频触发秒数',
  `sign_release` int(10) NOT NULL DEFAULT '0' COMMENT '签到释放:1=开启,0=关闭',
  `achievement_return_stime` int(10) NOT NULL DEFAULT '0' COMMENT '业绩返还开始释放时间:0=明日发放,1=后天发放',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_return_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0',
  `daily` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每日/月返还',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '返还总额',
  `day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还天/月数(-1不限制)',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '返还订单',
  `order_goods_id` int(10) NOT NULL DEFAULT '0',
  `return_type` int(10) NOT NULL DEFAULT '0' COMMENT '返还类型:1=下单返还,2=按天返还,3=加权返还,4=按月返还',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '返还币种:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=商品金额返还,2=订单金额返还	',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=返还中,1=已完成',
  `sdate` date DEFAULT NULL COMMENT '最近返还日期',
  `info` text COMMENT '订单信息',
  `rule` text COMMENT '返还规则',
  `ntime` bigint(16) NOT NULL DEFAULT '0' COMMENT '下次返还时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`,`order_goods_id`,`type`) USING BTREE,
  KEY `idx_id` (`id`),
  KEY `idx_uid_time` (`user_id`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_return_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0',
  `pid` int(10) NOT NULL DEFAULT '0',
  `sdate` date DEFAULT NULL,
  `money` decimal(10,2) NOT NULL DEFAULT '0.00',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '1 余额 2 积分',
  `createtime` int(11) NOT NULL DEFAULT '0',
  `item_type` int(10) NOT NULL DEFAULT '1' COMMENT '返还类型:1=正常返还,2=直推加速返还',
  `item_id` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:0=待到账,1=已到账',
  `dztime` bigint(16) NOT NULL DEFAULT '0' COMMENT '到账时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`pid`,`sdate`,`item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_return_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return_rule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `single_purchase_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '单笔消费金额',
  `return_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还总额',
  `return_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还天数',
  `return_score_rate` int(10) NOT NULL DEFAULT '0' COMMENT '返还积分',
  `return_score_day` int(10) NOT NULL DEFAULT '0' COMMENT '积分返还天数',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`,`single_purchase_money`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL,
  `content` text,
  `auth_content` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(11) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `abonus_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红比例',
  `abonus_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分红天数',
  `calculate_mode` int(10) NOT NULL DEFAULT '1' COMMENT '分红计算:1=全部总份数计算,2=购买后总份数计算',
  `sdate` date DEFAULT NULL COMMENT '最近分红日期',
  `calculate_order_status` int(10) NOT NULL DEFAULT '1' COMMENT '到账份数:1=订单付款后,2=订单完成后',
  `part_calculate` int(10) NOT NULL DEFAULT '0' COMMENT '到账股份用户:0=用户上级,1=用户自己',
  `abonus_cycle` int(10) NOT NULL DEFAULT '0' COMMENT '分红周期:0=日,1=周,2=月',
  `reward_source` int(10) NOT NULL DEFAULT '0' COMMENT '奖励来源:0=商品订单业绩,1=商品分红金额',
  `part_source` int(10) NOT NULL DEFAULT '0' COMMENT '股份来源:0=商品股份,1=直推股份',
  `zhitui_order` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '直推单数',
  `abonus_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '累计分红金额',
  `abonus_levels` varchar(255) NOT NULL DEFAULT '' COMMENT '分红等级',
  `strikeout_rate` int(10) NOT NULL DEFAULT '0' COMMENT '出局比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sabonus_part`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sabonus_part` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `order_goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  `part` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '份数',
  `part_source` int(10) NOT NULL DEFAULT '0' COMMENT '股份来源:0=商品股份,1=直推股份',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sachievement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sachievement` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_salequota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_salequota` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `stock` text COMMENT '库存设置                   ',
  `level` varchar(255) DEFAULT NULL COMMENT '库存等级',
  `association_stock` varchar(255) DEFAULT NULL COMMENT '关联库存',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_salequota_user_stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_salequota_user_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_salequota_user_stock_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_salequota_user_stock_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `stock` int(10) NOT NULL DEFAULT '0' COMMENT '库存',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `before_stock` int(10) NOT NULL DEFAULT '0' COMMENT '变动前',
  `after_stock` int(10) NOT NULL DEFAULT '0' COMMENT '变动后',
  `info` longtext COMMENT '数据',
  `item_id` int(10) NOT NULL DEFAULT '0' COMMENT '项目ID',
  `item_type` int(10) NOT NULL DEFAULT '0' COMMENT '项目类型',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_saward`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_saward` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `reward` text COMMENT '奖励配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sconnection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sconnection` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `interval_upgrade` int(10) NOT NULL DEFAULT '0' COMMENT '隔代升级:1=开启,0=关闭',
  `upgrade_commission` text COMMENT '升级手续费',
  `apply_upgrade_zhitui_user` int(10) NOT NULL DEFAULT '0' COMMENT '申请升级直推人数（默认等级除外）',
  `layer_upgrade` int(10) NOT NULL DEFAULT '0' COMMENT '按层升级:1=开启,0=关闭',
  `apply_upgrade_bg` varchar(255) DEFAULT NULL COMMENT '申请晋升背景',
  `wu_apply_user` varchar(255) DEFAULT NULL COMMENT '无审核用户时指定审核用户',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sconnection_upgrade_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sconnection_upgrade_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sh_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '审核用户ID',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '申请等级',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已审核,0=待审核',
  `upgradetime` int(11) NOT NULL DEFAULT '0' COMMENT '升级时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sconnection_upgrade_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sconnection_upgrade_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单编号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '升级记录ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单金额',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '支付状态:1=已支付,0=未支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型:1=微信,2=余额',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `info` text COMMENT '信息',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scorereward`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scorereward` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `reward_rate` int(10) NOT NULL DEFAULT '0' COMMENT '奖励比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `description` text COMMENT '积分说明',
  `share_title` varchar(100) DEFAULT NULL COMMENT '分享标题',
  `share_img` varchar(255) DEFAULT NULL COMMENT '分享图片',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COMMENT='积分商城配置表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(10) DEFAULT NULL COMMENT '分类标题',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `thumb` varchar(255) DEFAULT NULL COMMENT '分类图标',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '分类排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品分类表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(20) DEFAULT NULL COMMENT '商品名称',
  `thumb` varchar(200) DEFAULT NULL COMMENT '商品图片',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品价格',
  `score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '商品积分',
  `stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '库存',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=上架,0=下架',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '商品类型:1=虚拟商品(卡密类),2=实体商品,3=核销商品,4=虚拟商品(不发货)',
  `is_recommend` int(10) NOT NULL DEFAULT '0' COMMENT '推荐:1=开启,0=关闭',
  `is_new` int(10) NOT NULL DEFAULT '0' COMMENT '新品:1=开启,0=关闭',
  `is_hot` int(10) NOT NULL DEFAULT '0' COMMENT '热卖:1=开启,0=关闭',
  `sort` int(10) NOT NULL COMMENT '商品排序',
  `share_title` varchar(20) DEFAULT NULL COMMENT '商品排序',
  `share_img` varchar(200) DEFAULT NULL COMMENT '商品排序',
  `o_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品原价',
  `express_fee` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '快递费',
  `slides` text COMMENT '商品幻灯',
  `videos` text COMMENT '商品视频',
  `content` text COMMENT '商品详情',
  `unit` varchar(20) NOT NULL DEFAULT '件' COMMENT '商品单位',
  `sales_volume` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '商品销量',
  `minbuy` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '最低购买',
  `maxbuy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '最多购买',
  `total_maxbuy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '总购买',
  `daily_buy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '每日最多购买',
  `monthly_buy` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '每月最多购买',
  `levels` varchar(255) DEFAULT NULL COMMENT '购买等级',
  `delivery_method` int(10) NOT NULL DEFAULT '1' COMMENT '配送方式:1=快递配送,2=门店核销,3=快递配送和门店核销',
  `hexiao_store_type` int(10) NOT NULL DEFAULT '0' COMMENT '核销门店:0=全部门店,1=指定门店',
  `hexiao_num` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '核销次数',
  `is_hexiao` int(10) NOT NULL DEFAULT '0' COMMENT '门店核销(type=4):1=开启,0=关闭',
  `shippingfee_template_id` int(10) NOT NULL DEFAULT '0' COMMENT '运费模板ID',
  `weight` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '重量（kg）',
  `volume` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '体积（m³）',
  `fahuo_content` text COMMENT '发货内容',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `is_fenxiao` int(10) NOT NULL DEFAULT '0' COMMENT '分销功能:1=开启,0=关闭',
  `plugin` longtext COMMENT '插件数据内容',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_goods_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_goods_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `category_id` int(11) NOT NULL DEFAULT '0' COMMENT '分类ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品分类组合表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单编号',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `order_type` int(11) NOT NULL DEFAULT '1' COMMENT '订单类型:1=虚拟商品(卡密),2=实物商品(快递),3=核销商品,4=虚拟商品(不发货)',
  `score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单积分',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '实付金额',
  `original_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品原价',
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单总价',
  `paytype` int(10) NOT NULL DEFAULT '1' COMMENT '支付类型:1=微信支付,2=余额支付',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=待发货/待核销,2=已发货,3=已完成/已核销,-1=已取消',
  `refund_status` int(10) NOT NULL DEFAULT '-1' COMMENT '退款状态:-1=未退款,0=待审核,1=已退款,2=已拒绝',
  `goods_info` text COMMENT '商品信息',
  `express_fee` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '快递费',
  `delivery_username` varchar(50) DEFAULT NULL COMMENT '收货人姓名',
  `delivery_mobile` varchar(20) DEFAULT NULL COMMENT '收货人电话',
  `delivery_province` varchar(20) DEFAULT NULL COMMENT '收货省份',
  `delivery_city` varchar(50) DEFAULT NULL COMMENT '收货城市',
  `delivery_area` varchar(255) DEFAULT NULL COMMENT '收货区',
  `delivery_address` varchar(500) DEFAULT NULL COMMENT '收货详细地址',
  `express` text COMMENT '物流信息',
  `deliver_type` int(10) NOT NULL DEFAULT '1' COMMENT '发货类型:1=按订单发货,2=按商品发货,3=自定义发货',
  `deliverytime` int(11) NOT NULL DEFAULT '0' COMMENT '发货时间',
  `pay_time` int(11) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `remarks` varchar(500) DEFAULT NULL COMMENT '订单备注',
  `delivery_method` int(10) NOT NULL DEFAULT '1' COMMENT '配送方式:1=快递配送,2=门店核销',
  `is_hexiao` int(10) NOT NULL DEFAULT '0' COMMENT '核销订单:1=是,0=否',
  `hexiao_realname` varchar(100) DEFAULT NULL COMMENT '用户姓名',
  `hexiao_mobile` varchar(100) DEFAULT NULL COMMENT '用户电话',
  `hexiao_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '核销次数',
  `hexiao_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '核销总次数',
  `hexiao_uid` int(10) NOT NULL DEFAULT '0' COMMENT '核销用户',
  `hexiao_time` int(11) NOT NULL DEFAULT '0' COMMENT '核销时间',
  `hexiao_store` text COMMENT '核销门店',
  `hexiao_qrcode` varchar(255) DEFAULT NULL COMMENT '核销二维码',
  `hexiao_wxacode` varchar(255) DEFAULT NULL COMMENT '核销小程序码',
  `hexiao_code` varchar(100) DEFAULT NULL COMMENT '核销码',
  `platform` varchar(100) DEFAULT NULL COMMENT '下单平台',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `sup_path` text COMMENT '推荐路径',
  `third_party` int(10) NOT NULL DEFAULT '0' COMMENT '第三方支付:0=否,1=斗拱',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商品订单表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_order_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_order_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品积分',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品金额',
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品总金额',
  `total` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '商品数量',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `goods_info` longtext COMMENT '商品信息',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='积分商城订单商品表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_order_hexiao_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_order_hexiao_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `info` longtext COMMENT '数据',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '核销时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_order_refund`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_order_refund` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '退款单号',
  `order_id` int(11) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `mobile` varchar(20) DEFAULT NULL COMMENT '联系方式',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '退款金额',
  `score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '退款积分',
  `content` varchar(500) DEFAULT NULL COMMENT '退款原因',
  `images` text COMMENT '商品问题图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=已退款,2=已拒绝',
  `refundtime` int(11) NOT NULL DEFAULT '0' COMMENT '退款时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城订单退款表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_serial_number`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_serial_number` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `val` text COMMENT '卡密值',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已使用,0=未使用',
  `oper` int(11) unsigned NOT NULL DEFAULT '1',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='积分商城商品卡密表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_scoreshop_store_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_store_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_seckill_activity`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_seckill_activity` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `seckill_goods_ids` text COMMENT '特价商品',
  `name` varchar(255) DEFAULT NULL COMMENT '活动名称',
  `starttime` int(11) DEFAULT '0' COMMENT '开启时间',
  `endtime` int(11) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_seckill_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_seckill_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '折扣类型:1=固定金额,2=折扣',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '秒杀价格',
  `discount` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '活动折扣',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `is_fenxiao` int(10) NOT NULL DEFAULT '1' COMMENT '参与分销:1=开启,0=关闭',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_serial_number`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_serial_number` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `val` text COMMENT '卡密值',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已使用,0=未使用',
  `oper` int(11) unsigned NOT NULL DEFAULT '1',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '订单商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_shippingfee_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_shippingfee_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '模板名称',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=按重量计费,1=按体积计费,2=按件计费',
  `rule` text NOT NULL COMMENT '运费规则',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=开启,0=关闭',
  `page_bgcolor` varchar(100) NOT NULL DEFAULT '#000' COMMENT '页面背景',
  `page_bg` varchar(255) DEFAULT NULL COMMENT '页面背景',
  `publisher` varchar(100) DEFAULT NULL COMMENT '发布者',
  `publisher_avatar` varchar(255) DEFAULT NULL COMMENT '发布者头像',
  `goods_show` int(10) NOT NULL DEFAULT '0' COMMENT '商品显示:1=是,0=否',
  `comment_verify` int(10) NOT NULL DEFAULT '0' COMMENT '评论审核:1=开启,0=关闭',
  `show_publisher` int(10) NOT NULL DEFAULT '0' COMMENT '显示发布者:1=是,0=否',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_collect`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_collect` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='短视频收藏';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_comment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_comment` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `reply_id` int(10) NOT NULL DEFAULT '0' COMMENT '回复ID',
  `reply_pid` int(10) NOT NULL DEFAULT '0' COMMENT '回复主ID',
  `content` varchar(500) DEFAULT NULL COMMENT '回复内容',
  `dz_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '点赞数',
  `cai_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '踩数',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:0=待审核,1=通过,2=拒绝',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_comment_dianzan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_comment_dianzan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `comment_id` int(10) NOT NULL DEFAULT '0' COMMENT '评论ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=赞,0=踩',
  `updatetime` int(11) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_dianzan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_dianzan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(200) DEFAULT NULL COMMENT '标题',
  `video` varchar(255) NOT NULL COMMENT '视频',
  `pageview` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '浏览量',
  `collect_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '收藏数',
  `share_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分享数',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '绑定商品',
  `is_recommend` int(10) NOT NULL DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sh_status` int(10) NOT NULL DEFAULT '0' COMMENT '审核状态:0=待审核,1=通过,2=驳回',
  `sh_time` int(11) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `dianzan_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '点赞数量',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_short_video_share`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_short_video_share` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_shuziren`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_shuziren` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `apikey` varchar(500) DEFAULT NULL COMMENT 'API KEY',
  `model` varchar(100) DEFAULT 'videoretalk' COMMENT '声动人像VideoRetalk模型',
  `audio_model` varchar(100) NOT NULL DEFAULT 'qwen-tts' COMMENT '声音复刻模型',
  `levels` varchar(255) DEFAULT NULL COMMENT '使用等级',
  `btn_bg` text COMMENT '按钮背景',
  `use_way` int(10) NOT NULL DEFAULT '1' COMMENT '使用方式:1=达到等级,2=消耗次数',
  `main_recommendation_goods` varchar(255) DEFAULT NULL COMMENT '主推商品',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_shuziren_video`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_shuziren_video` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `voice_id` int(10) NOT NULL DEFAULT '0' COMMENT '音色ID',
  `video_id` int(10) NOT NULL DEFAULT '0' COMMENT '视频ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `text` text COMMENT '文字内容',
  `original_video` varchar(255) DEFAULT NULL COMMENT '原视频',
  `voice_url` varchar(255) DEFAULT NULL COMMENT '语音连接',
  `url` varchar(255) DEFAULT NULL COMMENT '视频链接',
  `task_id` varchar(255) DEFAULT NULL COMMENT '作业ID',
  `status` varchar(100) DEFAULT NULL COMMENT '状态',
  `completetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `fail_reason` varchar(500) NOT NULL DEFAULT '' COMMENT '失败原因',
  `lang` varchar(10) DEFAULT NULL COMMENT '语言',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_shuziren_video_tpl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_shuziren_video_tpl` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `title` varchar(100) DEFAULT NULL COMMENT '视频标题',
  `url` varchar(255) DEFAULT NULL COMMENT '视频链接',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_shuziren_voice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_shuziren_voice` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `url` varchar(255) DEFAULT NULL COMMENT '声音链接',
  `voice_id` varchar(100) DEFAULT NULL COMMENT '音色ID',
  `apikey` varchar(100) DEFAULT NULL COMMENT '所属KEY',
  `status` varchar(100) NOT NULL COMMENT '状态',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:0=系统,1=用户',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_signin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_signin` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '签到',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `day` int(10) unsigned NOT NULL DEFAULT '15' COMMENT '签到天数',
  `signin_reward` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '签到奖励',
  `reward_type` int(10) NOT NULL DEFAULT '2' COMMENT '奖励类型:1=余额,2=积分',
  `continuity_signin_rule` text COMMENT '连续签到规则',
  `bg` varchar(255) DEFAULT NULL COMMENT '签到背景',
  `signin_on_color` varchar(255) DEFAULT '#ED7398,#EE7ACD' COMMENT '已签到背景',
  `signin_color` varchar(100) DEFAULT '#FAE5F1' COMMENT '未签到背景',
  `signin_icon` varchar(255) DEFAULT NULL COMMENT '签到图标',
  `sdesc` text COMMENT '签到说明',
  `pop_image` varchar(255) DEFAULT NULL COMMENT '签到弹窗图片',
  `haowu_recommend_image` varchar(255) DEFAULT NULL COMMENT '好物推荐图片',
  `btn_right_image` varchar(255) DEFAULT NULL COMMENT '按钮右侧图片',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_signin_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_signin_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '奖励',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '奖励类型:1=余额,2=积分',
  `date` date DEFAULT NULL COMMENT '签到日期',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `day` int(10) NOT NULL DEFAULT '0' COMMENT '天',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sinterest`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sinterest` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `settlement_type` int(10) NOT NULL DEFAULT '0' COMMENT '结算类型:0=每天结算,1=每月结算,2=每年结算',
  `settlement_currency` varchar(255) NOT NULL DEFAULT '' COMMENT '结算币种:1=余额,2=积分',
  `settlement_balance_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '结算余额比例',
  `settlement_score_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '结算积分比例',
  `sdate` date DEFAULT NULL COMMENT '结算日期',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_site_message`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_site_message` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `content` longtext COMMENT '内容',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_site_message_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_site_message_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `admin_id` int(10) NOT NULL DEFAULT '0' COMMENT '管理员ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '关联ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=站内消息,2=系统消息',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_skqrcode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_skqrcode` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_slide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_slide` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `link` varchar(500) NOT NULL COMMENT '链接',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_smaterial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_smaterial` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_smaterial_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_smaterial_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '上级ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_smaterial_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_smaterial_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `title` varchar(255) DEFAULT NULL COMMENT '标题',
  `content` text COMMENT '分享内容',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=图片,1=视频',
  `image` text COMMENT '分享图片',
  `video` varchar(255) DEFAULT NULL COMMENT '分享视频',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sreturn`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sreturn` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `fanhuan_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '余额返还比例',
  `everyday_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每天余额返还(‰)',
  `everyday_fixed` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '每日返还固定金额',
  `fanhuan_score_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '积分返还比例',
  `everyday_score_rate` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每天返还积分比例',
  `everyday_score_fixed` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '每日返还固定积分',
  `settlement_currency` int(10) NOT NULL DEFAULT '1' COMMENT '结算币种:1=余额,2=积分',
  `settlement_status` int(10) NOT NULL DEFAULT '1' COMMENT '结算状态:1=已付款,2=已完成',
  `release_method` int(10) NOT NULL DEFAULT '1' COMMENT '释放方式:1=常规释放,2=递减释放',
  `decimal_type` int(10) NOT NULL DEFAULT '2' COMMENT '释放数值:1=向下取值,2=四舍五入,3=向上取值',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `is_accelerate` int(10) NOT NULL DEFAULT '0' COMMENT '加速返还:1=开启,0=关闭',
  `accelerate_rule` text COMMENT '加速规则',
  `switch_duration` int(10) NOT NULL DEFAULT '30' COMMENT '模式切换时长',
  `sign_release` int(10) NOT NULL DEFAULT '0' COMMENT '释放方式:0=自动释放,1=签到释放,2=分享释放',
  `share_reward` text COMMENT '分享奖励',
  `rule_detailed` int(10) NOT NULL DEFAULT '0' COMMENT '详细规则:1=开启,0=关闭',
  `rule_content` text COMMENT '详细规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sreturn_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sreturn_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '金额',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '来源类型:0=商品,1=活动,2=增益模式',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sreturn_release_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sreturn_release_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '释放金额',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '0' COMMENT '来源类型:0=释放,1=增益',
  `mtype` int(10) NOT NULL DEFAULT '0' COMMENT '奖励类型',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待到账,1=已到账',
  `info` longtext COMMENT '数据',
  `dztime` bigint(16) NOT NULL DEFAULT '0' COMMENT '到账时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sreturn_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sreturn_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '返还总额',
  `surplus` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '剩余返还',
  `sdate` date DEFAULT NULL COMMENT '上次返还日期',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=余额,2=积分',
  `mode` int(10) NOT NULL DEFAULT '0' COMMENT '模式:0=常规模式,1=增益模式',
  `modetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '模式切换时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_store`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_store` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=平台门店,1=商户门店',
  `main` int(10) NOT NULL DEFAULT '0' COMMENT '主门店:1=是,0=否',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '店长ID',
  `name` varchar(100) DEFAULT NULL COMMENT '门店名称',
  `logo` varchar(255) DEFAULT NULL COMMENT '门店logo',
  `realname` varchar(100) DEFAULT NULL COMMENT '店长姓名',
  `mobile` varchar(100) DEFAULT NULL COMMENT '联系电话',
  `yy_time` varchar(100) DEFAULT NULL COMMENT '营业时间',
  `province` varchar(100) DEFAULT NULL COMMENT '身份',
  `city` varchar(100) DEFAULT NULL COMMENT '城市',
  `area` varchar(100) DEFAULT NULL COMMENT '区县',
  `address` varchar(255) DEFAULT NULL COMMENT '详细地址',
  `lng` double NOT NULL DEFAULT '0' COMMENT '经度',
  `lat` double NOT NULL DEFAULT '0' COMMENT '纬度',
  `is_reservation` int(10) NOT NULL DEFAULT '0' COMMENT '预约功能:1=开启,0=关闭',
  `commission` text COMMENT '核销佣金设置',
  `introduction` varchar(255) DEFAULT NULL COMMENT '门店简介',
  `content` longtext COMMENT '门店介绍',
  `detail_images` text COMMENT '详情图片',
  `images` text COMMENT '门店图片',
  `score` int(10) unsigned NOT NULL DEFAULT '5' COMMENT '评分',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `clerk_user_id` varchar(500) DEFAULT NULL COMMENT '店员ID',
  `category_id` varchar(500) DEFAULT NULL COMMENT '商户分类',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_store_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_store_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_store_reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_store_reservation` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `mobile` varchar(100) DEFAULT NULL COMMENT '手机号',
  `reservation_time` int(11) NOT NULL DEFAULT '0' COMMENT '预约时间',
  `notes` varchar(500) DEFAULT NULL COMMENT '备注',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待处理,1=已处理',
  `handle_time` int(11) NOT NULL DEFAULT '0' COMMENT '处理时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_super_maihuo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_super_maihuo` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `daozhang_type` int(10) NOT NULL DEFAULT '0' COMMENT '份额到账类型:1=付款后到账,0=完成后到账',
  `repurchase_goods` varchar(255) DEFAULT NULL COMMENT '复购商品',
  `abonus_num` int(10) NOT NULL DEFAULT '1' COMMENT '分红次数',
  `abonus_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每份金额',
  `abonus_score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '分红积分',
  `sup_reward` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '推荐奖励',
  `bg_color` varchar(100) DEFAULT NULL COMMENT '背景色',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_super_maihuo_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_super_maihuo_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '序号',
  `group_id` int(10) NOT NULL DEFAULT '0' COMMENT '主分红组ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '分红用户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '组长ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分红金额',
  `total` int(10) NOT NULL DEFAULT '0' COMMENT '人数',
  `stime` int(11) NOT NULL DEFAULT '0' COMMENT '开始时间',
  `etime` int(11) NOT NULL DEFAULT '0' COMMENT '结束时间',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待分红,1=已分红',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_super_maihuo_group_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_super_maihuo_group_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '分红用户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `group_id` int(10) NOT NULL DEFAULT '0' COMMENT '分组ID',
  `money` decimal(10,0) unsigned NOT NULL DEFAULT '0' COMMENT '分红金额',
  `contribution_value` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '贡献值',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `utime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_super_maihuo_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_super_maihuo_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '分红次数',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分红金额',
  `contribution_value` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '贡献值',
  `info` text COMMENT '信息',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已完成,0=进行中',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sverify`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sverify` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `query_success_image` varchar(255) DEFAULT NULL COMMENT '查询成功图片',
  `query_fail_image` varchar(255) DEFAULT NULL COMMENT '查询失败图片',
  `wxapp_qrcode` int(10) NOT NULL DEFAULT '0' COMMENT '小程序二维码:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sverify_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sverify_product` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `code` varchar(255) DEFAULT NULL COMMENT '防伪code',
  `name` varchar(100) DEFAULT NULL COMMENT '产品名称',
  `image` varchar(255) DEFAULT NULL COMMENT '产品图片',
  `images` varchar(2000) DEFAULT NULL COMMENT 'banner图片',
  `number_prefix` varchar(100) DEFAULT NULL COMMENT '前缀',
  `number_digits` int(10) NOT NULL DEFAULT '6' COMMENT '编号位数',
  `query_first_tips` varchar(255) DEFAULT NULL COMMENT '查询正品首次提示',
  `query_success_tips` varchar(255) DEFAULT NULL COMMENT '查询正品成功提示',
  `query_fail_tips` varchar(255) DEFAULT NULL COMMENT '查询正品失败提示',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=正常,0=禁用',
  `extend` text COMMENT '扩展内容',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sverify_product_code`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sverify_product_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `product_id` int(10) NOT NULL DEFAULT '0' COMMENT '产品ID',
  `code` varchar(255) DEFAULT NULL COMMENT 'code',
  `query_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '查询次数',
  `qrcode` varchar(255) DEFAULT NULL COMMENT 'H5二维码',
  `wxapp_qrcode` varchar(255) DEFAULT NULL COMMENT '小程序二维码',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_sverify_product_query_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_sverify_product_query_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `product_id` int(10) NOT NULL DEFAULT '0' COMMENT '产品ID',
  `code` varchar(255) DEFAULT NULL COMMENT '防伪码',
  `ip` varchar(255) NOT NULL COMMENT '查询IP',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_takeaway`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_takeaway` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `ps_ceshi` int(10) NOT NULL DEFAULT '0' COMMENT '第三方外卖平台配送测试:1=开启,0=关闭',
  `ps_cs_appId` varchar(100) DEFAULT NULL COMMENT '配送平台测试appid',
  `ps_cs_secret` varchar(100) DEFAULT NULL COMMENT '配送平台测试secret',
  `ps_cs_agentMobile` varchar(100) DEFAULT NULL COMMENT '配送平台测试代理商手机号',
  `ps_appId` varchar(100) DEFAULT NULL COMMENT '配送平台appid',
  `ps_secret` varchar(100) DEFAULT NULL COMMENT '配送平台secret',
  `ps_agentMobile` varchar(100) DEFAULT NULL COMMENT '配送平台代理商手机号',
  `delivery_rule` text COMMENT '配送规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_tongue_diagnosis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_tongue_diagnosis` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `appcode` varchar(255) DEFAULT NULL COMMENT 'AppCode',
  `instructions` text COMMENT '说明',
  `main_recommendation_goods` varchar(255) DEFAULT NULL COMMENT '主推商品',
  `huoqu_num_method` varchar(100) NOT NULL DEFAULT '1' COMMENT '获取次数方法:1=购买商品,2=直接购买',
  `buy_rule` text COMMENT '购买规则',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_tongue_diagnosis_buy_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_tongue_diagnosis_buy_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单号',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '支付金额',
  `num` int(10) NOT NULL DEFAULT '0' COMMENT '舌诊次数',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=已支付',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型',
  `paytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_tongue_diagnosis_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_tongue_diagnosis_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `scene` int(10) NOT NULL DEFAULT '1' COMMENT '场景值:1=舌诊会话,2=舌诊报告',
  `score` int(10) NOT NULL DEFAULT '100' COMMENT '评分',
  `ff_image` varchar(255) DEFAULT NULL COMMENT '舌照图片',
  `tf_image` varchar(255) DEFAULT NULL COMMENT '面照图片',
  `tb_image` varchar(255) DEFAULT NULL COMMENT '舌下脉络图片',
  `gender` varchar(100) DEFAULT NULL COMMENT '性别',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待诊断,1=诊断中,2=已诊断',
  `result` text COMMENT '诊断结果',
  `report` text COMMENT '诊断报告',
  `stime` bigint(16) NOT NULL DEFAULT '0' COMMENT '诊断时间',
  `ctime` bigint(16) NOT NULL DEFAULT '0' COMMENT '完成诊断时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_transfer_account`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_transfer_account` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(11) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `service_charges1` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '余额转账手续费',
  `service_charges2` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '积分转账手续费',
  `balance_status` int(10) NOT NULL DEFAULT '0' COMMENT '余额转账:1=开启,0=关闭',
  `score_status` int(10) NOT NULL DEFAULT '0' COMMENT '积分转账:1=开启,0=关闭',
  `is_crossline` int(10) NOT NULL DEFAULT '1' COMMENT '跨线转移:1=开启,0=关闭',
  `contribute_vadded_status` int(10) NOT NULL DEFAULT '0' COMMENT '贡献分转账:1=开启,0=关闭',
  `service_charges3` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '贡献分转账手续费',
  `service_charges4` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '复购金转账手续费',
  `repurchase_currency_status` int(10) NOT NULL DEFAULT '0' COMMENT '复购奖转账:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_transfer_account_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_transfer_account_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `from_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '转账用户',
  `to_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '接收用户',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '转账金额/积分',
  `service_recharge` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '手续费',
  `realmoney` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '实际到账金额/积分',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '转账类型:1=余额,2=积分',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_txabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_txabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `team_subsidy` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '团队补贴',
  `tixian_extract_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '提现抽取比例',
  `buy_goods` varchar(255) DEFAULT NULL COMMENT '购买商品',
  `abonus_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '分红人数',
  `consume_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '消费金额',
  `zt_buy_goods` varchar(255) DEFAULT NULL COMMENT '直推购买商品',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_txabonus_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_txabonus_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '抽取金额',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '提现ID',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_txabonus_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_txabonus_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user` (
  `id` int(10) unsigned NOT NULL COMMENT 'ID',
  `uid` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '上级UID',
  `sup_path` longtext COMMENT '推荐路径',
  `share_id` int(10) NOT NULL DEFAULT '0' COMMENT '上级分享id',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `openid` varchar(100) DEFAULT NULL COMMENT 'openid',
  `username` varchar(100) DEFAULT NULL COMMENT '用户名',
  `nickname` varchar(30) CHARACTER SET utf8mb4 DEFAULT NULL COMMENT '昵称',
  `avatar` varchar(500) DEFAULT NULL COMMENT '头像',
  `realname` varchar(20) DEFAULT NULL COMMENT '姓名',
  `mobile` varchar(20) DEFAULT NULL COMMENT '手机号',
  `sex` int(10) NOT NULL DEFAULT '0' COMMENT '性别:1=男,2=女',
  `balance` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '余额',
  `score` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '积分',
  `deposit_money` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '预存款',
  `redpacket_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '红包金额',
  `repurchase_currency` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '复购金',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,2=冻结',
  `signin_time` int(11) NOT NULL DEFAULT '0' COMMENT '签到时间',
  `total_continuity_signin_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '总连续签到天数',
  `continuity_signin_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '连续签到天数',
  `total_signin_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '总签到天数',
  `signin_remind` int(10) NOT NULL DEFAULT '0' COMMENT '签到提醒',
  `task_ok` int(11) unsigned NOT NULL DEFAULT '0',
  `task_total` int(11) unsigned NOT NULL DEFAULT '0',
  `task_time` int(11) NOT NULL DEFAULT '0',
  `subscribe_num` int(11) unsigned NOT NULL DEFAULT '0',
  `level` int(10) NOT NULL DEFAULT '0' COMMENT '分销等级',
  `is_distributor` int(10) NOT NULL DEFAULT '0' COMMENT '分销商:1=是,0=否',
  `distributor_status` int(10) NOT NULL DEFAULT '-1' COMMENT '分销商申请状态:-1=待申请,0=待审核,1=通过,2=拒绝',
  `become_distributor_time` int(11) NOT NULL DEFAULT '0' COMMENT '成为分销商时间',
  `upgrade_distributor_time` int(11) NOT NULL DEFAULT '0' COMMENT '升级分销商时间',
  `commission_total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '累计佣金',
  `commission_ok` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '可提现佣金',
  `freeze_commission` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '冻结收益',
  `is_transfer` int(10) NOT NULL DEFAULT '0' COMMENT '转移推荐人:1=是,0=否(2+1模式)',
  `first_sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '第一推荐人，最开始的推荐人(2+1模式)',
  `transfer_sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '升级时移除的推荐人(2+1模式)',
  `update_notice` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '更新通知',
  `withdrawal_info` text,
  `agent_status` int(10) NOT NULL DEFAULT '-1' COMMENT '代理商:-1=不是代理商,0=待审核,1=审核通过,2=审核拒绝',
  `agent_level` int(10) NOT NULL DEFAULT '0' COMMENT '代理级别:1=省级,2=市级,3=区级,4=街道',
  `agent_province` varchar(100) DEFAULT NULL COMMENT '代理省份',
  `agent_city` varchar(100) DEFAULT NULL COMMENT '代理城市',
  `agent_area` varchar(100) DEFAULT NULL COMMENT '代理区县',
  `agent_street` varchar(100) DEFAULT NULL COMMENT '代理街道',
  `is_deputy_city_agent` int(10) NOT NULL DEFAULT '0' COMMENT '副市级代理:1=是,0=否',
  `is_agent_xyok` int(10) NOT NULL DEFAULT '0' COMMENT '代理协议:1=同意,0=拒绝',
  `become_agent_time` int(11) NOT NULL DEFAULT '0' COMMENT '成为代理商时间',
  `platform` varchar(100) NOT NULL DEFAULT 'WXAPP',
  `password` varchar(255) DEFAULT NULL COMMENT '登录密码',
  `pay_password` varchar(255) DEFAULT NULL COMMENT '支付密码',
  `salt` varchar(20) DEFAULT NULL COMMENT '密码盐',
  `code` varchar(100) DEFAULT NULL COMMENT '邀请码',
  `double_track_level` int(10) NOT NULL DEFAULT '0' COMMENT '双轨模式管理等级',
  `double_track_btime` int(11) NOT NULL DEFAULT '0' COMMENT '双轨模式成为管理时间',
  `double_track_utime` int(11) NOT NULL DEFAULT '0' COMMENT '双轨模式管理等级升级时间',
  `double_track_first_uid` int(10) NOT NULL DEFAULT '0' COMMENT '双轨模式第一推荐人',
  `double_track_transfer_uid` int(10) NOT NULL DEFAULT '0' COMMENT '双轨模式转移时的上级',
  `abonus_auth` int(10) NOT NULL DEFAULT '0' COMMENT '分红权限:1=开启,0=关闭',
  `abonus_auth_time` int(11) NOT NULL DEFAULT '0' COMMENT '开启分红权限时间',
  `skqrcode` varchar(255) DEFAULT NULL COMMENT '收款码',
  `bank_realname` varchar(100) DEFAULT NULL COMMENT '提现银行卡姓名',
  `bankname` varchar(100) DEFAULT NULL COMMENT '提现银行',
  `bankcard` varchar(100) DEFAULT NULL COMMENT '提现银行卡号',
  `zfb_realname` varchar(100) DEFAULT NULL COMMENT '提现支付宝姓名',
  `zfb` varchar(100) DEFAULT NULL COMMENT '提现支付宝账号',
  `freeze_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '冻结收益',
  `yiestransfer_sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '321模式，直推升级时的推荐人',
  `cloud_warehouse_stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '云仓商品库存',
  `cloud_warehouse_jinhuo_stock` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '云仓商品进货库存(最多还可进货库存)',
  `is_dealer` int(10) NOT NULL DEFAULT '0' COMMENT '经销商:1=是,0=否',
  `dealer_reward` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '经销商奖励',
  `dealer_province` varchar(100) DEFAULT NULL COMMENT '经销商管理省份',
  `dealer_city` varchar(100) DEFAULT NULL COMMENT '经销商管理城市',
  `become_dealer_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '成为经销商时间',
  `hexiao_realname` varchar(100) DEFAULT NULL COMMENT '核销用户姓名',
  `hexiao_mobile` varchar(100) DEFAULT NULL COMMENT '核销用户电话',
  `strikeout_multiple` int(10) NOT NULL DEFAULT '-1' COMMENT '出局倍数:-1=不单独设置,0=不显示',
  `ss_region` varchar(100) DEFAULT NULL COMMENT '所属区域',
  `bindtime` int(11) NOT NULL DEFAULT '0' COMMENT '绑定关系时间',
  `last_login_time` int(11) NOT NULL DEFAULT '0' COMMENT '最后登录时间',
  `weixin` varchar(255) DEFAULT NULL COMMENT '微信号',
  `wealth_point_uid` int(10) NOT NULL DEFAULT '0' COMMENT '财富点位用户',
  `is_tixian_activate` int(10) NOT NULL DEFAULT '1' COMMENT '提现激活:1=开启,0=关闭',
  `tixian_activate_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '提现激活时间',
  `pyramid_transfer` int(10) NOT NULL DEFAULT '0' COMMENT '三三复制转移:1=是,0=否',
  `fenxiao_becomedue_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '分销到期时间',
  `contribution_value` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '贡献值',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '注册时间',
  `wxapp_openid` varchar(100) DEFAULT NULL COMMENT '小程序openid',
  `gzh_openid` varchar(100) DEFAULT NULL COMMENT '公众号openid',
  `contribution_value_total` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '累计贡献值',
  `chat_uuid` varchar(100) DEFAULT NULL COMMENT '聊天ID',
  `sk_balance` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '收款码余额',
  `repurchase_jiandan_transfer` int(10) NOT NULL DEFAULT '0' COMMENT '复购见单转移:1=是,0=否',
  `fund_money` decimal(12,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '发展基金',
  `dealer_store` varchar(500) DEFAULT NULL COMMENT '经销商指定门店',
  `dealer_store_reward` int(10) NOT NULL DEFAULT '0' COMMENT '门店指定经销商奖励',
  `lottery_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '抽奖次数',
  `tongue_diagnosis_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT 'AI舌诊次数',
  `upgrade_score` int(10) NOT NULL DEFAULT '0' COMMENT '商品单位',
  `bankopen` varchar(100) DEFAULT NULL COMMENT '开户行支行',
  `o_sup_path` longtext COMMENT '原始推荐路径',
  `team_upgrade_score` int(10) NOT NULL DEFAULT '0' COMMENT '团队商品单位',
  `unionid` varchar(200) DEFAULT NULL COMMENT '开放平台ID',
  `agent_develop_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '发展用户ID',
  `login_ip` varchar(100) DEFAULT NULL COMMENT '登录IP',
  `ip_gs` varchar(100) DEFAULT NULL COMMENT 'IP归属地',
  `loginfailure` int(10) NOT NULL DEFAULT '0' COMMENT '登录失败次数',
  `logintime` bigint(16) NOT NULL DEFAULT '0' COMMENT '登录时间',
  `payfailure` int(10) NOT NULL DEFAULT '0' COMMENT '支付失败次数',
  `paytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `dyapp_openid` varchar(100) DEFAULT NULL COMMENT '抖音openid',
  `dy_unionid` varchar(100) DEFAULT NULL COMMENT '抖音开放平台ID',
  `cashlottery_lottery_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '现金抽奖次数',
  `shuziren_num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '生成数字人次数',
  `contribute_vadded` decimal(16,6) unsigned NOT NULL DEFAULT '0.000000' COMMENT '贡献分',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`,`username`) USING BTREE,
  KEY `idx_user_id` (`id`),
  KEY `idx_level` (`level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_address`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_address` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `is_default` int(10) NOT NULL DEFAULT '0' COMMENT '1 默认',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `consignee` varchar(50) DEFAULT NULL COMMENT '收货人',
  `phone` varchar(20) DEFAULT NULL COMMENT '联系电话	',
  `province_name` varchar(20) DEFAULT NULL COMMENT '省',
  `city_name` varchar(20) DEFAULT NULL COMMENT '市',
  `area_name` varchar(20) DEFAULT NULL COMMENT '区',
  `street_name` varchar(50) DEFAULT NULL COMMENT '街道',
  `address` varchar(255) DEFAULT NULL COMMENT '详细地址',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `mid` int(10) NOT NULL DEFAULT '0' COMMENT '商户ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `sku_id` int(10) NOT NULL DEFAULT '0' COMMENT '规格组合ID',
  `total` int(10) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `coupon_id` int(11) NOT NULL DEFAULT '0' COMMENT '优惠券ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '优惠券类型:0=一次性,1=持续性',
  `name` varchar(100) DEFAULT NULL COMMENT '优惠券名称',
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '优惠券金额',
  `max_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '使用金额限制(%)',
  `mj_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '满减金额',
  `endtime` int(11) NOT NULL DEFAULT '0' COMMENT '到期时间，0为不限制',
  `goods_ids` varchar(500) DEFAULT NULL COMMENT '指定商品',
  `info` text COMMENT '优惠券信息',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已使用,0=未使用',
  `condition_type` int(10) NOT NULL DEFAULT '0',
  `receive_type` int(10) NOT NULL DEFAULT '0' COMMENT '领取类型:0=后台发送,1=免费领取,2=会员卡赠送,3=下单赠送',
  `residue_money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '剩余金额',
  `item_id` int(10) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=访客',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `utk` varchar(100) DEFAULT NULL COMMENT 'UTK',
  `platform` varchar(100) DEFAULT NULL COMMENT '平台',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `aid_p_u_u` (`uniacid`,`platform`,`user_id`,`utk`)
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_share_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_share_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:1=朋友,2=朋友圈',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_suplog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_suplog` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `ip` varchar(100) NOT NULL COMMENT 'IP',
  `sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '推荐人ID',
  `utk` varchar(100) DEFAULT NULL COMMENT 'UTK',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_txaccount`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_txaccount` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `dg_huifu_id` varchar(100) DEFAULT NULL COMMENT '主商户',
  `name` varchar(100) DEFAULT NULL COMMENT '姓名',
  `cert_type` varchar(10) NOT NULL DEFAULT '00' COMMENT '个人证件类型:00=身份证',
  `cert_no` varchar(100) DEFAULT NULL COMMENT '个人证件号码',
  `cert_validity_type` int(10) NOT NULL DEFAULT '0' COMMENT '个人证件有效期类型:1=长期有效,0=非长期有效',
  `cert_begin_date` date DEFAULT NULL COMMENT '个人证件有效期开始日期',
  `cert_end_date` date DEFAULT NULL COMMENT '个人证件有效期结束日期',
  `mobile_no` varchar(100) DEFAULT NULL COMMENT '手机号',
  `card_type` int(10) NOT NULL DEFAULT '0' COMMENT '卡类型:0=对公,1=对私法人,2=对私非法人,4=对公非同名',
  `card_no` varchar(100) DEFAULT NULL COMMENT '银行卡号',
  `prov_id` varchar(100) DEFAULT NULL COMMENT '银行所在省',
  `area_id` varchar(100) DEFAULT NULL COMMENT '银行所在市',
  `kh_status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待提交,1=已开户',
  `huifu_id` varchar(100) DEFAULT NULL COMMENT '汇付ID',
  `login_name` varchar(100) DEFAULT NULL COMMENT '管理员账号',
  `login_password` varchar(100) DEFAULT NULL COMMENT '管理员密码',
  `kh_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '开户时间',
  `req_seq_id` varchar(100) DEFAULT NULL COMMENT '流水号',
  `apply_no` varchar(100) DEFAULT NULL COMMENT '申请单号',
  `rz_status` int(10) NOT NULL DEFAULT '0' COMMENT '业务入驻状态:0=待入驻,1=已入驻',
  `token_no` varchar(255) DEFAULT NULL COMMENT '取现卡序列号',
  `rz_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '入驻时间',
  `qx_status` int(10) NOT NULL DEFAULT '0' COMMENT '取现状态:1=成功,0=失败',
  `js_status` int(10) NOT NULL DEFAULT '0' COMMENT '结算状态:1=成功,0=失败',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `bankname` varchar(100) DEFAULT NULL COMMENT '开户行银行名称',
  `bankopen` varchar(100) DEFAULT NULL COMMENT '开户行支行',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_user_wxapp_subscribe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_wxapp_subscribe` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `tid` varchar(100) DEFAULT NULL COMMENT '模板ID',
  `tid_name` varchar(100) DEFAULT NULL COMMENT '模板名称',
  `num` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '消息次数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_verifcode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_verifcode` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `mobile` varchar(20) DEFAULT NULL COMMENT '手机号',
  `code` varchar(100) DEFAULT NULL COMMENT '验证码',
  `type` varchar(100) DEFAULT NULL COMMENT '验证码类型',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=已验证,0=未验证',
  `expirestime` int(11) NOT NULL DEFAULT '0' COMMENT '失效时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `ip` varchar(100) DEFAULT NULL COMMENT 'IP',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_withdrawal_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_withdrawal_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `withdrawal_no` varchar(100) DEFAULT NULL COMMENT '单号',
  `out_batch_no` varchar(100) DEFAULT NULL COMMENT '商家批次单号(商家转账到零钱)',
  `batch_id` varchar(1000) DEFAULT NULL COMMENT '微信批次单号（微信商家转账系统返回的唯一标识）',
  `money` decimal(16,6) unsigned NOT NULL DEFAULT '0.000000' COMMENT '提现金额',
  `realmoney` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '实际到账',
  `service_charge` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '手续费',
  `type` int(11) NOT NULL DEFAULT '0' COMMENT '1 商城余额  2 微信零钱  3 支付宝  4 银行卡  5 收款码  6 商城积分',
  `withdrawal_type` int(10) NOT NULL DEFAULT '0' COMMENT '提现类型:1=余额提现,2=佣金提现,3=积分提现,5=红包提现,6=预存款提现,7=商户提现',
  `realname` varchar(20) DEFAULT NULL COMMENT '姓名',
  `alipay` varchar(100) DEFAULT NULL COMMENT '支付宝账号',
  `bankname` varchar(100) DEFAULT NULL COMMENT '银行名称',
  `bankcard` varchar(100) DEFAULT NULL COMMENT '银行卡号',
  `skqrcode` varchar(500) DEFAULT NULL COMMENT '收款码',
  `paytime` int(11) NOT NULL DEFAULT '0' COMMENT '打款时间',
  `status` int(11) NOT NULL DEFAULT '0' COMMENT '0 审核中 1 已打款 2 已拒绝',
  `remarks` text COMMENT '拒绝原因',
  `package_info` text,
  `is_confirm` int(10) NOT NULL DEFAULT '-1' COMMENT '确认收款:-1=未同意,0=待确认,1=已确认',
  `confirmtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '确认时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `bankopen` varchar(100) DEFAULT NULL COMMENT '开户行支行',
  `dk_status` int(10) NOT NULL DEFAULT '0' COMMENT '打款状态:0=处理中,1=成功,2=失败',
  `dk_time` bigint(16) NOT NULL DEFAULT '0' COMMENT '打款时间',
  `info` text COMMENT '信息',
  `is_automatic` int(10) NOT NULL DEFAULT '0' COMMENT '自动打款:1=是,0=否',
  `dg_qx_no` varchar(100) DEFAULT NULL COMMENT '斗拱取现单号',
  `yezf_dk` int(10) NOT NULL DEFAULT '0' COMMENT '汇付余额支付打款:1=是,0=否',
  `yezf_dk_status` int(10) NOT NULL DEFAULT '0' COMMENT '余额支付状态:0=处理中,1=成功,2=失败',
  `is_auto_dakuan` int(10) NOT NULL DEFAULT '0' COMMENT '自动打款:1=开启,0=关闭',
  `hfbf_dk` int(10) NOT NULL DEFAULT '0' COMMENT '汇付八方打款:1=是,0=否',
  `openid` varchar(100) DEFAULT NULL COMMENT '用户标识',
  `platform` varchar(20) DEFAULT NULL COMMENT '提现平台',
  `contribute_vadded` decimal(16,6) NOT NULL DEFAULT '0.000000' COMMENT '提现贡献分',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `fz_user_id` varchar(10) NOT NULL DEFAULT '0' COMMENT '负责人',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `title` varchar(100) DEFAULT NULL COMMENT '工单标题',
  `images` text COMMENT '问题图片',
  `content` varchar(5000) DEFAULT NULL COMMENT '问题描述',
  `reply_content` varchar(1000) DEFAULT NULL COMMENT '回复内容',
  `reply_images` text COMMENT '回复图片',
  `form` text COMMENT '工单表单',
  `info` text COMMENT '工单数据',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待处理,1=处理中,2=已完成,3=已关闭',
  `cltime` bigint(16) NOT NULL DEFAULT '0' COMMENT '处理时间',
  `completetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '完成时间',
  `closetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '关单时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `is_check` int(10) NOT NULL DEFAULT '0' COMMENT '是否已查看:0=否,1=是',
  `checktime` bigint(16) NOT NULL DEFAULT '0' COMMENT '查看时间',
  `is_reply` int(10) NOT NULL DEFAULT '0' COMMENT '是否回复:1=是,0=否',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `image` varchar(255) DEFAULT NULL COMMENT '图标',
  `form` text COMMENT '表单',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `fz_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '工单用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '工单ID',
  `probe_id` int(10) NOT NULL DEFAULT '0' COMMENT '追问ID',
  `username` varchar(255) DEFAULT NULL COMMENT '操作用户',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `content` varchar(500) DEFAULT NULL COMMENT '操作内容',
  `info` text COMMENT '工单数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder_probe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder_probe` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `fz_user_id` int(10) NOT NULL DEFAULT '0' COMMENT '工单用户ID',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '所属工单',
  `content` varchar(2000) DEFAULT NULL COMMENT '追问内容',
  `images` text COMMENT '问题图片',
  `reply_content` varchar(2000) DEFAULT NULL COMMENT '回复内容',
  `reply_images` text COMMENT '回复图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待回复,1=已回复',
  `replytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '回复时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=提问,2=回复',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_workorder_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_workorder_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `name` varchar(100) DEFAULT NULL COMMENT '名称',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `updatetime` bigint(16) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_yabonus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_yabonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `level` varchar(255) NOT NULL COMMENT '分红等级',
  `abonus_rate` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '分红比例',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_yajin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_yajin` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `yajin_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '押金金额',
  `refund` text COMMENT '退还配置',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_yajin_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_yajin_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '类型:0=分销升级押金',
  `order_no` varchar(100) DEFAULT NULL COMMENT '订单号',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '押金金额',
  `refund_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '退还金额',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=待退还,2=已退还',
  `paytype` int(10) NOT NULL DEFAULT '0' COMMENT '支付类型',
  `paytime` bigint(16) NOT NULL DEFAULT '0' COMMENT '支付时间',
  `refundtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '退还时间',
  `extend` text COMMENT '扩展参数',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_bbfx_yajin_refund_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_yajin_refund_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `refund_no` varchar(100) NOT NULL COMMENT '退还单号',
  `pid` int(10) NOT NULL DEFAULT '0' COMMENT '押金记录ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '押金金额',
  `refund_money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '退还金额',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '提现方式:1=余额,2=微信零钱,3=支付宝,4=银行卡,5=收款码',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `realname` varchar(100) DEFAULT NULL COMMENT '姓名',
  `alipay` varchar(100) DEFAULT NULL COMMENT '支付宝账号',
  `bankname` varchar(100) DEFAULT NULL COMMENT '银行名称',
  `bankcard` varchar(100) DEFAULT NULL COMMENT '银行卡号',
  `skqrcode` varchar(255) DEFAULT NULL COMMENT '收款码',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=通过,2=驳回',
  `shtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '审核时间',
  `reason` varchar(500) DEFAULT NULL COMMENT '驳回原因',
  `out_batch_no` varchar(100) DEFAULT NULL,
  `batch_id` varchar(100) DEFAULT NULL,
  `package_info` text,
  `is_confirm` int(10) NOT NULL DEFAULT '-1' COMMENT '确认收款:-1=未同意,0=待确认,1=已确认',
  `confirmtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '确认时间',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_category` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pid` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父ID',
  `type` varchar(30) DEFAULT '' COMMENT '栏目类型',
  `name` varchar(30) DEFAULT '',
  `nickname` varchar(50) DEFAULT '',
  `flag` set('hot','index','recommend') DEFAULT '',
  `image` varchar(100) DEFAULT '' COMMENT '图片',
  `keywords` varchar(255) DEFAULT '' COMMENT '关键字',
  `description` varchar(255) DEFAULT '' COMMENT '描述',
  `diyname` varchar(30) DEFAULT '' COMMENT '自定义名称',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `weigh` int(10) NOT NULL DEFAULT '0' COMMENT '权重',
  `status` varchar(30) DEFAULT '' COMMENT '状态',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `pid` (`pid`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COMMENT='分类表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_ceshi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_ceshi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(10) NOT NULL DEFAULT '0',
  `money` int(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_command`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_command` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `type` varchar(30) NOT NULL DEFAULT '' COMMENT '类型',
  `params` varchar(1500) NOT NULL DEFAULT '' COMMENT '参数',
  `command` varchar(1500) NOT NULL DEFAULT '' COMMENT '命令',
  `content` text COMMENT '返回结果',
  `executetime` bigint(16) unsigned DEFAULT NULL COMMENT '执行时间',
  `createtime` bigint(16) unsigned DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) unsigned DEFAULT NULL COMMENT '更新时间',
  `status` enum('successed','failured') NOT NULL DEFAULT 'failured' COMMENT '状态',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='在线命令表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) DEFAULT '' COMMENT '变量名',
  `group` varchar(30) DEFAULT '' COMMENT '分组',
  `title` varchar(100) DEFAULT '' COMMENT '变量标题',
  `tip` varchar(100) DEFAULT '' COMMENT '变量描述',
  `type` varchar(30) DEFAULT '' COMMENT '类型:string,text,int,bool,array,datetime,date,file',
  `visible` varchar(255) DEFAULT '' COMMENT '可见条件',
  `value` text COMMENT '变量值',
  `content` text COMMENT '变量字典数据',
  `rule` varchar(100) DEFAULT '' COMMENT '验证规则',
  `extend` varchar(255) DEFAULT '' COMMENT '扩展属性',
  `setting` varchar(255) DEFAULT '' COMMENT '配置',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COMMENT='系统配置';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_ems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_ems` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `event` varchar(30) DEFAULT '' COMMENT '事件',
  `email` varchar(100) DEFAULT '' COMMENT '邮箱',
  `code` varchar(10) DEFAULT '' COMMENT '验证码',
  `times` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '验证次数',
  `ip` varchar(30) DEFAULT '' COMMENT 'IP',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='邮箱验证码表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_platform`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_platform` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(255) NOT NULL COMMENT '平台名称',
  `type` set('1','2','3','4') NOT NULL COMMENT '类型:1=公众号,2=小程序,3=H5,4=APP',
  `AppId` varchar(255) DEFAULT NULL COMMENT '公众号AppId',
  `AppSecret` varchar(255) DEFAULT NULL COMMENT '公众号AppSecret',
  `mch_id` varchar(100) DEFAULT NULL COMMENT '公众号商户号',
  `paykey` varchar(255) DEFAULT NULL COMMENT '公众号支付秘钥',
  `cert` varchar(255) DEFAULT NULL COMMENT '公众号支付证书',
  `certkey` varchar(255) DEFAULT NULL COMMENT '公众号支付证书秘钥',
  `publickeyId` varchar(255) DEFAULT NULL COMMENT '微信公众号支付公钥ID',
  `wxapp_AppId` varchar(255) DEFAULT NULL COMMENT '小程序AppId',
  `wxapp_AppSecret` varchar(255) DEFAULT NULL COMMENT '小程序AppSecret',
  `wxapp_mch_id` varchar(100) DEFAULT NULL COMMENT '小程序商户号',
  `wxapp_paykey` varchar(255) DEFAULT NULL COMMENT '小程序支付秘钥',
  `wxapp_cert` varchar(255) DEFAULT NULL COMMENT '小程序支付证书',
  `wxapp_certkey` varchar(255) DEFAULT NULL COMMENT '小程序支付证书秘钥',
  `wxapp_publickeyId` varchar(255) DEFAULT NULL COMMENT '微信小程序支付公钥ID',
  `wxapp_upload_privateKey` varchar(255) DEFAULT NULL COMMENT '小程序代码上传密钥',
  `service_provider_status` int(10) NOT NULL DEFAULT '0' COMMENT '服务商支付:1=开启,0=关闭',
  `service_provider_appid` varchar(100) DEFAULT NULL COMMENT '服务商APPID',
  `service_provider_mchid` varchar(100) DEFAULT NULL COMMENT '服务商商户号',
  `service_provider_paykey` varchar(255) DEFAULT NULL COMMENT '服务商支付秘钥',
  `service_provider_cert` varchar(255) DEFAULT NULL COMMENT '服务商支付证书',
  `service_provider_certkey` varchar(255) DEFAULT NULL COMMENT '服务商支付证书秘钥',
  `zfb_appid` varchar(100) DEFAULT NULL COMMENT '支付宝应用ID',
  `zfb_publickey_cert` varchar(255) DEFAULT NULL COMMENT '支付宝公钥证书',
  `zfb_root_cert` varchar(255) DEFAULT NULL COMMENT '支付宝根证书',
  `zfb_app_cert` varchar(255) DEFAULT NULL COMMENT '应用证书',
  `zfb_privateKey` text COMMENT '应用私钥',
  `wap_AppId` varchar(100) DEFAULT NULL COMMENT '微信H5支付AppId',
  `wap_AppSecret` varchar(255) DEFAULT NULL COMMENT '微信H5支付AppSecret',
  `wap_mch_id` varchar(100) DEFAULT NULL COMMENT '微信H5支付商户号',
  `wap_paykey` varchar(255) DEFAULT NULL COMMENT '微信H5支付秘钥',
  `wap_cert` varchar(255) DEFAULT NULL COMMENT '微信H5支付证书',
  `wap_certkey` varchar(255) DEFAULT NULL COMMENT '微信H5支付证书秘钥',
  `status` enum('1','0') NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `access_token` varchar(500) DEFAULT NULL,
  `access_token_appid` varchar(100) DEFAULT NULL,
  `access_token_time` int(10) NOT NULL DEFAULT '0',
  `wxapp_access_token` varchar(500) DEFAULT NULL,
  `wxapp_access_token_appid` varchar(100) DEFAULT NULL,
  `wxapp_access_token_time` int(11) NOT NULL DEFAULT '0',
  `ticket` varchar(500) DEFAULT NULL,
  `ticket_appid` varchar(100) DEFAULT NULL,
  `ticket_expires_time` int(11) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL COMMENT '创建时间',
  `dg_status` int(10) NOT NULL DEFAULT '0' COMMENT '斗拱支付:1=开启,0=关闭',
  `dg_sys_id` varchar(100) DEFAULT NULL COMMENT '斗拱系统号',
  `dg_product_id` varchar(100) DEFAULT NULL COMMENT '斗拱产品号',
  `dg_huifu_id` varchar(100) DEFAULT NULL COMMENT '斗拱商户号',
  `dg_wxapp_huifu_id` varchar(100) DEFAULT NULL COMMENT '斗拱微信小程序商户号',
  `dg_gzh_huifu_id` varchar(100) DEFAULT NULL COMMENT '斗拱微信公众号商户号',
  `dg_zfb_huifu_id` varchar(100) DEFAULT NULL COMMENT '斗拱支付宝商户号',
  `dg_rsaPrivateKey` text COMMENT '服务商私钥',
  `dg_rsaPublicKey` text COMMENT '斗拱汇付公钥',
  `dg_fenzhang` int(10) NOT NULL DEFAULT '0' COMMENT '斗拱分账:1=开启,0=关闭',
  `dg_fenzhang_rate` int(10) NOT NULL DEFAULT '0' COMMENT '分账比例',
  `wxapp_native_tabbar` int(10) NOT NULL DEFAULT '0' COMMENT '小程序原生导航:1=开启,0=关闭',
  `wxapp_native_tabbar_shenhe` int(10) NOT NULL DEFAULT '0' COMMENT '小程序原生导航审核通过:1=是,0=否',
  `wxapp_tabbar` text COMMENT '小程序原生导航配置',
  `dg_quxian_fee_rate` decimal(10,2) NOT NULL DEFAULT '0.02' COMMENT '提现手续费率',
  `dg_quxian_out_fee_flag` int(10) NOT NULL DEFAULT '2' COMMENT '取现手续费:1=外扣,2=内扣',
  `publickey` varchar(255) DEFAULT NULL COMMENT '公众号微信支付公钥',
  `wxapp_publickey` varchar(255) DEFAULT NULL COMMENT '小程序微信支付公钥',
  `huifubafang` text COMMENT '汇付八方支付',
  `douyin` text COMMENT '抖音配置',
  `wxapp_merchant_AppId` varchar(100) DEFAULT NULL COMMENT '商户端小程序AppId',
  `wxapp_merchant_AppSecret` varchar(100) DEFAULT NULL COMMENT '商户端小程序上传秘钥',
  `wxapp_merchant_upload_privateKey` varchar(255) DEFAULT NULL COMMENT '商户端小程序AppSecret',
  `thirdparty_pay` longtext COMMENT '第三方支付',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_renewlog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_renewlog` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `version_name` varchar(100) NOT NULL COMMENT '版本名称',
  `version` int(10) NOT NULL COMMENT '版本号',
  `content` text NOT NULL COMMENT '更新内容',
  `createtime` int(11) NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_sms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_sms` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `event` varchar(30) DEFAULT '' COMMENT '事件',
  `mobile` varchar(20) DEFAULT '' COMMENT '手机号',
  `code` varchar(10) DEFAULT '' COMMENT '验证码',
  `times` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '验证次数',
  `ip` varchar(30) DEFAULT '' COMMENT 'IP',
  `createtime` bigint(16) unsigned DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='短信验证码表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_test`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_test` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` int(10) DEFAULT '0' COMMENT '会员ID',
  `admin_id` int(10) DEFAULT '0' COMMENT '管理员ID',
  `category_id` int(10) unsigned DEFAULT '0' COMMENT '分类ID(单选)',
  `category_ids` varchar(100) DEFAULT NULL COMMENT '分类ID(多选)',
  `tags` varchar(255) DEFAULT '' COMMENT '标签',
  `week` enum('monday','tuesday','wednesday') DEFAULT NULL COMMENT '星期(单选):monday=星期一,tuesday=星期二,wednesday=星期三',
  `flag` set('hot','index','recommend') DEFAULT '' COMMENT '标志(多选):hot=热门,index=首页,recommend=推荐',
  `genderdata` enum('male','female') DEFAULT 'male' COMMENT '性别(单选):male=男,female=女',
  `hobbydata` set('music','reading','swimming') DEFAULT NULL COMMENT '爱好(多选):music=音乐,reading=读书,swimming=游泳',
  `title` varchar(100) DEFAULT '' COMMENT '标题',
  `content` text COMMENT '内容',
  `image` varchar(100) DEFAULT '' COMMENT '图片',
  `images` varchar(1500) DEFAULT '' COMMENT '图片组',
  `attachfile` varchar(100) DEFAULT '' COMMENT '附件',
  `keywords` varchar(255) DEFAULT '' COMMENT '关键字',
  `description` varchar(255) DEFAULT '' COMMENT '描述',
  `city` varchar(100) DEFAULT '' COMMENT '省市',
  `json` varchar(255) DEFAULT NULL COMMENT '配置:key=名称,value=值',
  `multiplejson` varchar(1500) DEFAULT '' COMMENT '二维数组:title=标题,intro=介绍,author=作者,age=年龄',
  `price` decimal(10,2) unsigned DEFAULT '0.00' COMMENT '价格',
  `views` int(10) unsigned DEFAULT '0' COMMENT '点击',
  `workrange` varchar(100) DEFAULT '' COMMENT '时间区间',
  `startdate` date DEFAULT NULL COMMENT '开始日期',
  `activitytime` datetime DEFAULT NULL COMMENT '活动时间(datetime)',
  `year` year(4) DEFAULT NULL COMMENT '年',
  `times` time DEFAULT NULL COMMENT '时间',
  `refreshtime` bigint(16) DEFAULT NULL COMMENT '刷新时间',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `deletetime` bigint(16) DEFAULT NULL COMMENT '删除时间',
  `weigh` int(10) DEFAULT '0' COMMENT '权重',
  `switch` tinyint(1) DEFAULT '0' COMMENT '开关',
  `status` enum('normal','hidden') DEFAULT 'normal' COMMENT '状态',
  `state` enum('0','1','2') DEFAULT '1' COMMENT '状态值:0=禁用,1=正常,2=推荐',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='测试表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `openid` varchar(100) NOT NULL,
  `group_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '组别ID',
  `username` varchar(32) DEFAULT '' COMMENT '用户名',
  `nickname` varchar(50) DEFAULT '' COMMENT '昵称',
  `password` varchar(32) DEFAULT '' COMMENT '密码',
  `salt` varchar(30) DEFAULT '' COMMENT '密码盐',
  `email` varchar(100) DEFAULT '' COMMENT '电子邮箱',
  `mobile` varchar(11) DEFAULT '' COMMENT '手机号',
  `avatar` varchar(255) DEFAULT '' COMMENT '头像',
  `level` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '等级',
  `gender` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '性别',
  `birthday` date DEFAULT NULL COMMENT '生日',
  `bio` varchar(100) DEFAULT '' COMMENT '格言',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '余额',
  `score` int(10) NOT NULL DEFAULT '0' COMMENT '积分',
  `successions` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '连续登录天数',
  `maxsuccessions` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '最大连续登录天数',
  `prevtime` bigint(16) DEFAULT NULL COMMENT '上次登录时间',
  `logintime` bigint(16) DEFAULT NULL COMMENT '登录时间',
  `loginip` varchar(50) DEFAULT '' COMMENT '登录IP',
  `loginfailure` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '失败次数',
  `joinip` varchar(50) DEFAULT '' COMMENT '加入IP',
  `jointime` bigint(16) DEFAULT NULL COMMENT '加入时间',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `token` varchar(50) DEFAULT '' COMMENT 'Token',
  `status` varchar(30) DEFAULT '' COMMENT '状态',
  `verification` varchar(255) DEFAULT '' COMMENT '验证',
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `email` (`email`),
  KEY `mobile` (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT '' COMMENT '组名',
  `rules` text COMMENT '权限节点',
  `createtime` bigint(16) DEFAULT NULL COMMENT '添加时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `status` enum('normal','hidden') DEFAULT NULL COMMENT '状态',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员组表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user_money_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user_money_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '会员ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变更余额',
  `before` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变更前余额',
  `after` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变更后余额',
  `memo` varchar(255) DEFAULT '' COMMENT '备注',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员余额变动表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user_rule` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pid` int(10) DEFAULT NULL COMMENT '父ID',
  `name` varchar(50) DEFAULT NULL COMMENT '名称',
  `title` varchar(50) DEFAULT '' COMMENT '标题',
  `remark` varchar(100) DEFAULT NULL COMMENT '备注',
  `ismenu` tinyint(1) DEFAULT NULL COMMENT '是否菜单',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `weigh` int(10) DEFAULT '0' COMMENT '权重',
  `status` enum('normal','hidden') DEFAULT NULL COMMENT '状态',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员规则表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user_score_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user_score_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '会员ID',
  `score` int(10) NOT NULL DEFAULT '0' COMMENT '变更积分',
  `before` int(10) NOT NULL DEFAULT '0' COMMENT '变更前积分',
  `after` int(10) NOT NULL DEFAULT '0' COMMENT '变更后积分',
  `memo` varchar(255) DEFAULT '' COMMENT '备注',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员积分变动表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_user_token`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_user_token` (
  `token` varchar(50) NOT NULL COMMENT 'Token',
  `user_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '会员ID',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `expiretime` bigint(16) DEFAULT NULL COMMENT '过期时间',
  PRIMARY KEY (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='会员Token表';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fa_version`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_version` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `oldversion` varchar(30) DEFAULT '' COMMENT '旧版本号',
  `newversion` varchar(30) DEFAULT '' COMMENT '新版本号',
  `packagesize` varchar(30) DEFAULT '' COMMENT '包大小',
  `content` varchar(500) DEFAULT '' COMMENT '升级内容',
  `downloadurl` varchar(255) DEFAULT '' COMMENT '下载地址',
  `enforce` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '强制更新',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `updatetime` bigint(16) DEFAULT NULL COMMENT '更新时间',
  `weigh` int(10) NOT NULL DEFAULT '0' COMMENT '权重',
  `status` varchar(30) DEFAULT '' COMMENT '状态',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='版本表';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

SET FOREIGN_KEY_CHECKS=1;
