/*
 Bbfxdmin Install SQL
 Date: 2024-05-24 19:22:22
*/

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
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_admin`
--

LOCK TABLES `fa_admin` WRITE;
/*!40000 ALTER TABLE `fa_admin` DISABLE KEYS */;
INSERT INTO `fa_admin` VALUES (1,'admin','Admin','9fd23061cc7816d9ab8b4817ee3d8ba8','7761c4','/assets/images/logo.png','admin@admin.com','',0,1748076223,'111.85.161.203',1491635035,1748076223,'c2b83ea0-89bb-4a11-90fe-ef8a079532dd','normal',0,0),(2,'ceshi','测试','07ade406ac400aeb34eed2b03f36c517','t2WUm1','/assets/img/avatar.png','ceshi@ceshi.com','',0,1742391318,'111.85.163.255',1697453382,1742391318,'8a61fb1c-93fd-426f-b87b-8d003f68d4b0','normal',1,1);
/*!40000 ALTER TABLE `fa_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_admin_log`
--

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
  PRIMARY KEY (`id`),
  KEY `name` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=978 DEFAULT CHARSET=utf8mb4 COMMENT='管理员日志表';
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_area`
--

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


--
-- Table structure for table `fa_attachment`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=174 DEFAULT CHARSET=utf8mb4 COMMENT='附件表';
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_auth_group`
--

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

--
-- Dumping data for table `fa_auth_group`
--

LOCK TABLES `fa_auth_group` WRITE;
/*!40000 ALTER TABLE `fa_auth_group` DISABLE KEYS */;
INSERT INTO `fa_auth_group` VALUES (1,0,'Admin group','*',1491635035,1491635035,'normal'),(2,1,'二级管理组','13,18,23,24,28,29,30,32,34,40,44,45,47,55,93,94,95,96,97,1,6,2,7,8,9,5,10,11,4',1491635035,1697441880,'normal');
/*!40000 ALTER TABLE `fa_auth_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_auth_group_access`
--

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

--
-- Dumping data for table `fa_auth_group_access`
--

LOCK TABLES `fa_auth_group_access` WRITE;
/*!40000 ALTER TABLE `fa_auth_group_access` DISABLE KEYS */;
INSERT INTO `fa_auth_group_access` VALUES (1,1),(2,2);
/*!40000 ALTER TABLE `fa_auth_group_access` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_auth_rule`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COMMENT='节点表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_auth_rule`
--

LOCK TABLES `fa_auth_rule` WRITE;
/*!40000 ALTER TABLE `fa_auth_rule` DISABLE KEYS */;
INSERT INTO `fa_auth_rule` VALUES (1,'file',0,'dashboard','Dashboard','fa fa-dashboard','','','Dashboard tips',0,NULL,'','kzt','kongzhitai',1491635035,1703078987,143,'normal'),(2,'file',0,'general','General','fa fa-cogs','','','',1,NULL,'','cggl','changguiguanli',1491635035,1701701610,137,'hidden'),(3,'file',0,'category','Category','fa fa-leaf','','','Category tips',0,NULL,'','flgl','fenleiguanli',1491635035,1700235141,119,'normal'),(4,'file',0,'addon','Addon','fa fa-rocket','','','Addon tips',0,NULL,'','cjgl','chajianguanli',1491635035,1699243223,0,'normal'),(5,'file',0,'auth','Auth','fa fa-group','','','',0,NULL,'','qxgl','quanxianguanli',1491635035,1699243222,99,'normal'),(6,'file',2,'general/config','Config','fa fa-cog','','','Config tips',1,NULL,'','xtpz','xitongpeizhi',1491635035,1491635035,60,'normal'),(7,'file',2,'general/attachment','Attachment','fa fa-file-image-o','','','Attachment tips',0,NULL,'','fjgl','fujianguanli',1491635035,1703251765,53,'normal'),(8,'file',2,'general/profile','账号信息','fa fa-user','','','',1,'addtabs','','grzl1','gerenziliao1',1491635035,1703078806,34,'normal'),(9,'file',5,'auth/admin','Admin','fa fa-user','','','Admin tips',1,NULL,'','glygl','guanliyuanguanli',1491635035,1491635035,118,'normal'),(10,'file',5,'auth/adminlog','Admin log','fa fa-list-alt','','','Admin log tips',1,NULL,'','glyrz','guanliyuanrizhi',1491635035,1491635035,113,'normal'),(11,'file',5,'auth/group','Group','fa fa-group','','','Group tips',1,NULL,'','jsz','juesezu',1491635035,1491635035,109,'normal'),(12,'file',5,'auth/rule','Rule','fa fa-bars','','','Rule tips',1,NULL,'','cdgz','caidanguize',1491635035,1491635035,104,'normal'),(13,'file',1,'dashboard/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,136,'normal'),(14,'file',1,'dashboard/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,135,'normal'),(15,'file',1,'dashboard/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,133,'normal'),(16,'file',1,'dashboard/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,134,'normal'),(17,'file',1,'dashboard/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,132,'normal'),(18,'file',6,'general/config/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,52,'normal'),(19,'file',6,'general/config/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,51,'normal'),(20,'file',6,'general/config/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,50,'normal'),(21,'file',6,'general/config/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,49,'normal'),(22,'file',6,'general/config/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,48,'normal'),(23,'file',7,'general/attachment/index','View','fa fa-circle-o','','','Attachment tips',0,NULL,'','','',1491635035,1491635035,59,'normal'),(24,'file',7,'general/attachment/select','Select attachment','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,58,'normal'),(25,'file',7,'general/attachment/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,57,'normal'),(26,'file',7,'general/attachment/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,56,'normal'),(27,'file',7,'general/attachment/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,55,'normal'),(28,'file',7,'general/attachment/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,54,'normal'),(29,'file',8,'general/profile/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,33,'normal'),(30,'file',8,'general/profile/update','Update profile','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,32,'normal'),(31,'file',8,'general/profile/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,31,'normal'),(32,'file',8,'general/profile/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,30,'normal'),(33,'file',8,'general/profile/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,29,'normal'),(34,'file',8,'general/profile/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,28,'normal'),(35,'file',3,'category/index','View','fa fa-circle-o','','','Category tips',0,NULL,'','','',1491635035,1491635035,142,'normal'),(36,'file',3,'category/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,141,'normal'),(37,'file',3,'category/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,140,'normal'),(38,'file',3,'category/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,139,'normal'),(39,'file',3,'category/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,138,'normal'),(40,'file',9,'auth/admin/index','View','fa fa-circle-o','','','Admin tips',0,NULL,'','','',1491635035,1491635035,117,'normal'),(41,'file',9,'auth/admin/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,116,'normal'),(42,'file',9,'auth/admin/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,115,'normal'),(43,'file',9,'auth/admin/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,114,'normal'),(44,'file',10,'auth/adminlog/index','View','fa fa-circle-o','','','Admin log tips',0,NULL,'','','',1491635035,1491635035,112,'normal'),(45,'file',10,'auth/adminlog/detail','Detail','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,111,'normal'),(46,'file',10,'auth/adminlog/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,110,'normal'),(47,'file',11,'auth/group/index','View','fa fa-circle-o','','','Group tips',0,NULL,'','','',1491635035,1491635035,108,'normal'),(48,'file',11,'auth/group/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,107,'normal'),(49,'file',11,'auth/group/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,106,'normal'),(50,'file',11,'auth/group/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,105,'normal'),(51,'file',12,'auth/rule/index','View','fa fa-circle-o','','','Rule tips',0,NULL,'','','',1491635035,1491635035,103,'normal'),(52,'file',12,'auth/rule/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,102,'normal'),(53,'file',12,'auth/rule/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,101,'normal'),(54,'file',12,'auth/rule/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,100,'normal'),(55,'file',4,'addon/index','View','fa fa-circle-o','','','Addon tips',0,NULL,'','','',1491635035,1491635035,0,'normal'),(56,'file',4,'addon/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(57,'file',4,'addon/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(58,'file',4,'addon/del','Delete','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(59,'file',4,'addon/downloaded','Local addon','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(60,'file',4,'addon/state','Update state','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(63,'file',4,'addon/config','Setting','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(64,'file',4,'addon/refresh','Refresh','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(65,'file',4,'addon/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(66,'file',0,'user','User','fa fa-user-circle','','','',0,NULL,'','hygl','huiyuanguanli',1491635035,1699243225,0,'normal'),(67,'file',66,'user/user','User','fa fa-user','','','',1,NULL,'','hygl','huiyuanguanli',1491635035,1491635035,0,'normal'),(68,'file',67,'user/user/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(69,'file',67,'user/user/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(70,'file',67,'user/user/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(71,'file',67,'user/user/del','Del','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(72,'file',67,'user/user/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(73,'file',66,'user/group','User group','fa fa-users','','','',1,NULL,'','hyfz','huiyuanfenzu',1491635035,1491635035,0,'normal'),(74,'file',73,'user/group/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(75,'file',73,'user/group/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(76,'file',73,'user/group/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(77,'file',73,'user/group/del','Del','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(78,'file',73,'user/group/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(79,'file',66,'user/rule','User rule','fa fa-circle-o','','','',1,NULL,'','hygz','huiyuanguize',1491635035,1491635035,0,'normal'),(80,'file',79,'user/rule/index','View','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(81,'file',79,'user/rule/del','Del','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(82,'file',79,'user/rule/add','Add','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(83,'file',79,'user/rule/edit','Edit','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(84,'file',79,'user/rule/multi','Multi','fa fa-circle-o','','','',0,NULL,'','','',1491635035,1491635035,0,'normal'),(85,'file',0,'command','在线命令管理','fa fa-terminal','','','',0,NULL,'','zxmlgl','zaixianminglingguanli',1695454875,1699243225,0,'normal'),(86,'file',85,'command/index','查看','fa fa-circle-o','','','',0,NULL,'','zk','zhakan',1695454875,1695454875,0,'normal'),(87,'file',85,'command/add','添加','fa fa-circle-o','','','',0,NULL,'','tj','tianjia',1695454875,1695454875,0,'normal'),(88,'file',85,'command/detail','详情','fa fa-circle-o','','','',0,NULL,'','xq','xiangqing',1695454875,1695454875,0,'normal'),(89,'file',85,'command/command','生成并执行命令','fa fa-circle-o','','','',0,NULL,'','scbzxml','shengchengbingzhixingmingling',1695454875,1695454875,0,'normal'),(90,'file',85,'command/execute','再次执行命令','fa fa-circle-o','','','',0,NULL,'','zczxml','zaicizhixingmingling',1695454875,1695454875,0,'normal'),(91,'file',85,'command/del','删除','fa fa-circle-o','','','',0,NULL,'','sc','shanchu',1695454875,1695454875,0,'normal'),(92,'file',85,'command/multi','批量更新','fa fa-circle-o','','','',0,NULL,'','plgx','pilianggengxin',1695454875,1695454875,0,'normal'),(93,'file',0,'platform','平台管理','fa fa-cubes','','','',1,'addtabs','','ptgl','pingtaiguanli',1695455134,1697441650,0,'normal'),(94,'file',93,'platform/index','查看','fa fa-circle-o','','','',0,'addtabs','','zk','zhakan',1697441676,1697441676,0,'normal'),(95,'file',93,'platform/edit','修改','fa fa-circle-o','','','',0,'addtabs','','xg','xiugai',1697441704,1697441704,0,'normal'),(96,'file',93,'platform/add','添加','fa fa-circle-o','','','',0,'addtabs','','tj','tianjia',1697441723,1697441723,0,'normal'),(97,'file',93,'platform/del','删除','fa fa-circle-o','','','',0,'addtabs','','sc','shanchu',1697441749,1697441749,0,'normal');
/*!40000 ALTER TABLE `fa_auth_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx`
--

DROP TABLE IF EXISTS `fa_bbfx`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `version_name` varchar(100) NOT NULL,
  `version` int(10) NOT NULL,
  `sversion` int(10) NOT NULL DEFAULT '0',
  `sversion_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx`
--

LOCK TABLES `fa_bbfx` WRITE;
/*!40000 ALTER TABLE `fa_bbfx` DISABLE KEYS */;
INSERT INTO `fa_bbfx` VALUES (1,'2.1.78',2178,2177,'2.1.77');
/*!40000 ALTER TABLE `fa_bbfx` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_agent`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_agent_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_apopup`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_apopup_log`
--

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


--
-- Table structure for table `fa_bbfx_apopup_set`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_attachment_category`
--

DROP TABLE IF EXISTS `fa_bbfx_attachment_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_attachment_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `name` varchar(100) DEFAULT NULL COMMENT '分类名称',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_attachment_category`
--

LOCK TABLES `fa_bbfx_attachment_category` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_attachment_category` DISABLE KEYS */;
INSERT INTO `fa_bbfx_attachment_category` VALUES (1,1,'图标',0),(2,1,'素材',0),(3,1,'111',0);
/*!40000 ALTER TABLE `fa_bbfx_attachment_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_auth`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=358 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_auth`
--

LOCK TABLES `fa_bbfx_auth` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_auth` DISABLE KEYS */;
INSERT INTO `fa_bbfx_auth` VALUES (1,'数据统计',0,'/dashboard',0,170),(2,'用户管理',0,'/user',0,160),(3,'用户列表',2,'/user/index',0,0),(4,'余额提现',355,'/finance/withdrawal/withdrawal',0,0),(5,'商品管理',0,'/goods',0,150),(6,'商品列表',5,'/goods/index',0,0),(8,'商品分类',5,'/goods/categroy',0,0),(9,'订单管理',0,'/order',0,140),(10,'订单列表',9,'/order/index',0,0),(15,'售后订单',9,'/order/sales',0,0),(17,'分销管理',0,'/fenxiao',0,130),(18,'分销中心',17,'/fenxiao/index',0,0),(19,'分销用户',2,'/user/user',0,0),(20,'分销等级',17,'/fenxiao/level',0,0),(21,'提现管理',355,'/finance/withdrawal/commissionWithdrawal',0,0),(22,'分销海报',17,'/fenxiao/poster',0,0),(23,'分销树',17,'/fenxiao/tree',0,0),(24,'分销订单',19,'fenxiao/order/list',1,0),(25,'应用管理',0,'/plugin/index',0,120),(26,'积分商城',25,'/scoreshop/index',0,110),(27,'基本设置',26,'/scoreshop',0,0),(28,'商品管理',26,'/scoreshop/goods',0,0),(29,'商品分类',26,'/scoreshop/category',0,0),(30,'兑换记录',26,'/scoreshop/order',0,0),(31,'资金转账',25,'/transfer_account/index',0,100),(32,'区域代理',25,'/agent/index',0,90),(33,'基本设置',32,'/agent',0,0),(34,'代理用户',32,'/agent/user',0,0),(35,'返还奖',25,'/return/index',0,80),(36,'基础设置',35,'/return',0,0),(37,'返还列表',35,'/return/list',0,0),(38,'返还记录',35,'/return/log',0,0),(39,'链动2+1模式',25,'/transfer21_mode/index',0,70),(40,'链动3+1模式',25,'/transfer_mode/index',0,60),(41,'加权分红',25,'/abonus/index',0,50),(42,'页面装修',25,'/diypage',0,40),(43,'权限管理',0,'/auth',0,30),(44,'管理员',43,'/auth/index',0,0),(45,'角色管理',43,'/auth/role',0,0),(46,'权限列表',43,'/auth/auth',0,0),(47,'系统配置',0,'/config',0,1),(48,'基础配置',47,'/config/basics',0,0),(49,'支付配置',47,'/config/pay',0,0),(50,'消息通知',47,'/config/message',0,0),(51,'充值',3,'user/recharge/post',1,0),(52,'删除',3,'user/user/delete',1,0),(53,'修改状态',3,'user/user/status',1,0),(56,'提现审核',4,'user/withdrawal/check',1,0),(57,'设置状态',6,'goods/goods/status',1,0),(58,'删除',6,'goods/goods/delete',1,0),(59,'编辑',6,'goods/goods/post',1,0),(60,'设置状态',8,'goods/category/status',1,0),(61,'删除',8,'goods/category/delete',1,0),(62,'编辑',8,'goods/category/post',1,0),(63,'添加卡密',6,'goods/serialNumber/post',1,0),(64,'删除卡密',6,'goods/serialNumber/delete',1,0),(65,'订单详情',10,'order/order/detail',1,0),(66,'订单发货',10,'order/order/send',1,0),(67,'修改收货信息',10,'order/order/updateDeliver',1,0),(68,'订单收货',10,'order/order/takeDelivery',1,0),(69,'订单退款',10,'order/order/refund',1,0),(70,'编辑',18,'fenxiao/config/set',1,0),(71,'设置分销商',19,'fenxiao/user/setSupuser',1,0),(72,'删除身份',19,'fenxiao/user/delete',1,0),(73,'删除',20,'fenxiao/level/delete',1,0),(74,'编辑',20,'fenxiao/level/post',1,0),(75,'提现审核',21,'fenxiao/withdrawal/check',1,0),(76,'删除',22,'fenxiao/poster/delete',1,0),(77,'编辑',22,'fenxiao/poster/post',1,0),(78,'基本设置编辑',27,'scoreshop/config/set',1,0),(79,'删除',28,'scoreshop/goods/delete',1,0),(80,'设置状态',28,'scoreshop/goods/status',1,0),(81,'编辑',28,'scoreshop/goods/post',1,0),(82,'添加卡密',28,'scoreshop/goods/serialnumberPost',1,0),(83,'删除卡密',28,'scoreshop/goods/serialnumberDel',1,0),(84,'设置状态',29,'scoreshop/category/status',1,0),(85,'删除',29,'scoreshop/category/delete',1,0),(86,'编辑',29,'scoreshop/category/post',1,0),(87,'兑换详情',30,'scoreshop/order/detail',1,0),(88,'退款',30,'scoreshop/order/refund',1,0),(89,'发货',30,'scoreshop/order/send',1,0),(90,'收货',30,'scoreshop/order/takeDelivery',1,0),(91,'修改收货信息',30,'scoreshop/order/updateDeliver',1,0),(92,'修改备注',30,'scoreshop/order/updateRemarks',1,0),(93,'基本设置编辑',31,'transfer_account/config/set',1,0),(94,'代理设置编辑',33,'agent/config/set',1,0),(95,'删除区域代理身份',34,'agent/user/delete',1,0),(96,'修改状态',34,'agent/user/status',1,0),(97,'基本设置编辑',36,'return/config/set',1,0),(98,'基本设置编辑',39,'transfer_mode/config/set',1,0),(99,'基础设置编辑',41,'abonus/config/set',1,0),(100,'设置默认页面',304,'diypage/index/setDefault',1,0),(101,'删除',304,'diypage/index/delete',1,0),(102,'编辑',304,'diypage/index/post',1,0),(103,'装修',304,'diypage/index/updateDiypage',1,0),(104,'删除',46,'auth/authDel',1,0),(105,'编辑',46,'auth/authPost',1,0),(106,'删除',45,'auth/roleDel',1,0),(107,'编辑',45,'auth/rolePost',1,0),(108,'删除',44,'auth/delete',1,0),(109,'编辑',44,'auth/post',1,0),(110,'编辑',48,'config/baseSubmit',1,0),(111,'编辑',49,'config/paySubmit',1,0),(112,'编辑',50,'config/messageSubmit',1,0),(113,'积分提现',355,'/finance/withdrawal/scoreWithdrawal',0,0),(114,'提现审核',113,'user/withdrawal/score_check',1,0),(115,'查看',3,'user/user/list',1,0),(116,'优惠券',25,'/coupon/index',0,10),(117,'优惠券管理',116,'/coupon',0,0),(118,'发送优惠券',116,'/coupon/sendCoupon',0,0),(119,'查看',117,'sale/coupon/getList',1,0),(120,'修改状态',117,'sale/coupon/status',1,0),(121,'编辑',117,'sale/coupon/post',1,0),(122,'删除',117,'sale/coupon/delete',1,0),(123,'发送优惠券',118,'sale/coupon/sendCoupon',1,0),(124,'分销审核',17,'/user/apply',0,0),(125,'审核',124,'fenxiao/apply/check',1,0),(126,'打印设置',47,'/config/printer',0,0),(127,'打印机管理',47,'/config/printerList',0,0),(128,'编辑',126,'config/printerSubmit',1,0),(129,'编辑',127,'printer/post',1,0),(130,'删除',127,'printer/delete',1,0),(131,'余额明细',356,'/finance/financeDetail/moneyLog',0,0),(132,'积分明细',356,'/finance/financeDetail/scoreLog',0,0),(133,'佣金明细',356,'/finance/financeDetail/commissionLog',0,0),(134,'会员卡',25,'/card/index',0,0),(135,'会员卡',134,'/card',0,0),(136,'购买记录',134,'/card/order',0,0),(137,'编辑',135,'card/card/post',1,0),(138,'删除',135,'card/card/delete',1,0),(139,'修改状态',135,'card/card/status',1,0),(140,'文章视频',25,'/news/index',0,0),(141,'查看',135,'card/card/getList',1,0),(142,'文章列表',140,'/news',0,0),(143,'查看',142,'news/article/getList',1,0),(144,'编辑',142,'news/article/post',1,0),(145,'删除',142,'news/article/delete',1,0),(146,'修改状态',142,'news/article/status',1,0),(147,'视频列表',140,'/news/video',0,0),(148,'查看',147,'news/video/getList',1,0),(149,'编辑',147,'news/video/post',1,0),(150,'删除',147,'news/video/delete',1,0),(151,'修改状态',147,'news/video/status',1,0),(152,'分类列表',140,'/news/category',0,0),(153,'查看',152,'news/category/getList',1,0),(154,'编辑',152,'news/category/post',1,0),(155,'删除',152,'news/category/delete',1,0),(156,'修改状态',152,'news/category/status',1,0),(157,'双轨模式',25,'/double_track/index',0,0),(158,'双轨模式',157,'/double_track',0,0),(159,'基础设置',158,'double_track/config/set',1,0),(160,'管理等级',157,'/double_track/level',0,0),(161,'查看',160,'double_track/level/getList',1,0),(162,'编辑',160,'double_track/level/post',1,0),(163,'删除',160,'double_track/level/delete',1,0),(164,'清除数据',47,'/config/clear',0,0),(165,'清除',164,'common/clearData',1,0),(166,'核销订单',10,'order/order/hexiao',1,0),(167,'关闭订单',10,'order/order/close',1,0),(168,'删除订单',10,'order/order/delete',1,0),(169,'充值管理',354,'/finance/rechargeLog',0,0),(170,'查看业绩',19,'fenxiao/user/getTeamAchievement',1,0),(171,'查看团队',19,'fenxiao/user/team',1,0),(172,'门店管理',0,'/store',0,0),(173,'门店列表',172,'/store/index',0,0),(174,'查看',173,'store/store/getList',1,0),(175,'编辑',173,'store/store/post',1,0),(176,'删除',173,'store/store/delete',1,0),(177,'经销商',172,'/store/dealer',0,0),(178,'查看',177,'store/dealer/getList',1,0),(179,'编辑',177,'store/dealer/post',1,0),(180,'删除',177,'store/dealer/delete',1,0),(181,'级差奖',25,'/jicha/index',0,0),(182,'设置',181,'jicha/config/set',1,0),(183,'复购奖',25,'/repurchase/index',0,0),(184,'设置',183,'repurchase/config/set',1,0),(185,'见单奖',25,'/jiandan/index',0,0),(186,'设置',185,'jiandan/config/set',1,0),(187,'平级奖',25,'/pingji/index',0,0),(188,'设置',187,'pingji/config/set',1,0),(189,'管理奖',25,'/management/index',0,0),(190,'设置',189,'management/config/set',1,0),(191,'限时特价',25,'/seckill/index',0,0),(192,'活动列表',191,'/seckill',0,0),(193,'查看',192,'seckill/index/getList',1,0),(194,'编辑',192,'seckill/index/post',1,0),(195,'删除',192,'seckill/index/delete',1,0),(196,'设置状态',192,'seckill/index/status',1,0),(197,'商品列表',191,'/seckill/goods',0,0),(198,'查看',197,'seckill/goods/getList',1,0),(199,'编辑',197,'seckill/goods/post',1,0),(200,'删除',197,'seckill/goods/delete',1,0),(201,'设置状态',197,'seckill/goods/status',1,0),(202,'321模式',25,'/yies_mode/index',0,0),(203,'设置',202,'yies_mode/config/set',1,0),(204,'复购平级奖',25,'/repurchasepingji/index',0,0),(205,'设置',204,'repurchasepingji/config/set',1,0),(206,'活动弹窗',25,'/apopup/index',0,0),(207,'基础设置',206,'apopup/config/set',1,0),(208,'活动单页',206,'/apopup/list',0,0),(209,'查看',208,'apopup/index/getList',1,0),(210,'编辑',208,'apopup/index/post',1,0),(211,'删除',208,'apopup/index/delete',1,0),(212,'设置状态',208,'apopup/index/status',1,0),(213,'电子合同',25,'/contract/index',0,0),(214,'基础设置',213,'contract/config/set',1,0),(215,'合同列表',213,'/contract/list',0,0),(216,'查看',215,'contract/contract/getList',1,0),(217,'编辑',215,'contract/contract/post',1,0),(218,'删除',215,'contract/contract/delete',1,0),(219,'用户合同',213,'/contract/record',0,0),(220,'意见反馈',25,'/feedback/index',0,0),(221,'处理',220,'feedback/feedback/status',1,0),(222,'删除',220,'feedback/feedback/delete',1,0),(223,'复购金',25,'/repurchasegold/index',0,0),(224,'设置',223,'repurchasegold/config/set',1,0),(225,'累计返还奖',25,'/cumulative_fanhuan/index',0,0),(226,'基础设置',225,'cumulative_fanhuan/config/set',1,0),(227,'返还用户',225,'/cumulative_fanhuan/user',0,0),(228,'云仓',25,'/cloud_warehouse/index',0,0),(229,'设置',228,'cloud_warehouse/config/set',1,0),(230,'阶梯直推',25,'/ladderpush/index',0,0),(231,'设置',230,'ladderpush/config/set',1,0),(232,'阶梯加权分红',25,'/ladderabonus/index',0,0),(233,'设置',232,'ladderabonus/config/set',1,0),(234,'指定奖',25,'/appoint/index',0,0),(235,'设置',234,'appoint/config/set',1,0),(236,'直推业绩奖',25,'/directpush_achievement/index',0,0),(237,'设置',236,'directpush_achievement/config/set',1,0),(238,'直推见单奖',25,'/directpush_jiandan/index',0,0),(239,'设置',238,'directpush_jiandan/config/set',1,0),(240,'下二代奖',25,'/below/index',0,0),(241,'设置',240,'below/config/set',1,0),(242,'团建奖',25,'/team_building/index',0,0),(243,'设置',242,'team_building/config/set',1,0),(244,'出局倍数',25,'/strikeout/index',0,0),(245,'设置',244,'strikeout/config/set',1,0),(246,'排队免单',25,'/queue_mode/index',0,0),(247,'基础设置',246,'queue_mode/config/set',1,0),(248,'排队用户',246,'/queue_mode/user',0,0),(249,'返还铭记',246,'/queue_mode/record',0,0),(250,'直推团队奖',25,'/directpush_team/index',0,0),(251,'设置',250,'directpush_team/config/set',1,0),(252,'股份加权分红',25,'/sabonus/index',0,0),(253,'设置',252,'sabonus/config/set',1,0),(254,'动态红包',25,'/dynamic_redpacket/index',0,0),(255,'基础设置',254,'dynamic_redpacket/config/set',1,0),(256,'红包提现',254,'/dynamic_redpacket/withdrawal',0,0),(257,'审核',256,'dynamic_redpacket/withdrawal/check',1,0),(258,'短视频',25,'/short_video/index',0,0),(259,'基础设置',258,'short_video/config/set',1,0),(260,'视频列表',258,'/short_video/video',0,0),(261,'查看',260,'short_video/video/getList',1,0),(262,'编辑',260,'short_video/video/post',1,0),(263,'删除',260,'short_video/video/delete',1,0),(264,'设置状态',260,'short_video/video/status',1,0),(265,'评论列表',258,'/short_video/comment',0,0),(266,'审核',265,'short_video/comment/shenhe',1,0),(267,'删除',265,'short_video/comment/delete',1,0),(268,'常见问题',25,'/problem/index',0,0),(269,'查看',268,'problem/problem/getList',1,0),(270,'编辑',268,'problem/problem/post',1,0),(271,'删除',268,'problem/problem/delete',1,0),(272,'设置状态',268,'problem/category/status',1,0),(273,'预存释放',25,'/deposit_release/index',0,0),(274,'基础设置',273,'deposit_release/config/set',1,0),(275,'预存订单',273,'/deposit_release/order',0,0),(276,'预存记录',356,'/finance/financeDetail/depositLog',0,0),(277,'提现记录',273,'/deposit_release/withdrawal',0,0),(278,'审核',277,'deposit_release/withdrawal/check',1,0),(279,'操作日志',43,'/auth/operLog',0,0),(280,'编辑',3,'user/user/post',1,0),(281,'商品评价',5,'/goods/comment',0,0),(282,'查看',281,'goods/comment/getList',1,0),(283,'删除',281,'goods/comment/delete',1,0),(284,'审核',281,'goods/comment/shenhe',1,0),(285,'审核',169,'user/recharge/check',1,0),(286,'设置',34,'agent/user/setUser',1,0),(287,'设置库存',228,'cloud_warehouse/user/setStock',1,0),(288,'库存记录',228,'/cloud_warehouse/log',0,0),(289,'签到有礼',25,'/signin/index',0,0),(290,'基础设置',289,'signin/config/set',1,0),(291,'签到记录',289,'/signin/signin',0,0),(292,'拼团活动',25,'/pintuan/index',0,0),(293,'基础设置',292,'pintuan/config/set',1,0),(294,'拼团商品',292,'/pintuan/pintuan',0,0),(295,'查看',294,'pintuan/goods/getList',1,0),(296,'编辑',294,'pintuan/goods/post',1,0),(297,'删除',294,'pintuan/goods/delete',1,0),(298,'上/下架',294,'pintuan/goods/status',1,0),(299,'拼团订单',292,'/pintuan/pintuan/order',0,0),(300,'查看',299,'pintuan/order/getList',1,0),(301,'强制操作',299,'pintuan/order/force',1,0),(302,'储值利息',25,'/sinterest/index',0,0),(303,'基础设置',302,'sinterest/config/set',1,0),(304,'页面装修',42,'/diypage/index',0,0),(305,'样式风格',42,'/diypage/style',0,0),(306,'修改',305,'config/styleSubmit',1,0),(307,'超越奖',25,'/chaoyue/index',0,0),(308,'基础设置',307,'chaoyue/config/set',1,0),(309,'阶梯平级奖',25,'/ladderpingji/index',0,0),(310,'基础设置',309,'ladderpingji/config/set',1,0),(311,'多商户',25,'/merchant/index',0,0),(312,'基础设置',311,'merchant/config/set',1,0),(313,'商户管理',311,'/merchant/merchantList',0,0),(314,'查看',313,'merchant/merchant/getList',1,0),(315,'编辑',313,'merchant/merchant/post',1,0),(316,'删除',313,'merchant/merchant/delete',1,0),(317,'审核',313,'merchant/merchant/shenhe',1,0),(318,'商品管理',311,'/merchant/goods',0,0),(319,'查看',318,'merchant/goods/getList',1,0),(320,'详情',318,'merchant/goods/detail',1,0),(321,'上架/下架',318,'merchant/goods/status',1,0),(322,'审核',318,'merchant/goods/shenhe',1,0),(323,'商品评价',318,'/merchant/goods/comment',0,0),(324,'查看',323,'merchant/comment/getList',1,0),(325,'商品分类',311,'/merchant/categroy',0,0),(326,'查看',325,'merchant/category/getList',1,0),(327,'删除',325,'merchant/category/delete',1,0),(328,'提现管理',311,'/merchant/withdrawal',0,0),(329,'查看',328,'merchant/withdrawal/getList',1,0),(330,'打款审核',328,'merchant/withdrawal/check',1,0),(331,'疯狂卖货模式',25,'/crazy/index',0,0),(332,'基础设置',331,'crazy/config/set',1,0),(333,'人脉互助模式',25,'/sconnection/index',0,0),(334,'基础设置',333,'sconnection/config/set',1,0),(335,'返利拼团',25,'/rebate_pintuan/index',0,0),(336,'基础设置',335,'rebate_pintuan/config/set',1,0),(337,'内缩平级奖',25,'/npingji/index',0,0),(338,'基础设置',337,'npingji/config/set',1,0),(339,'提现分红',25,'/txabonus/index',0,0),(340,'基础设置',339,'txabonus/config/set',1,0),(341,'发放奖励',339,'txabonus/config/releaseReward',1,0),(342,'运费模板',25,'/shippingfee/index',0,0),(343,'模板列表',342,'shippingfee/template/getList',1,0),(344,'资金池',25,'/capitalpool/index',0,0),(345,'基础设置',344,'capitalpool/config/set',1,0),(346,'手动分红',344,'capitalpool/config/setAbonus',1,0),(347,'排行榜',25,'/paihangbang/index',0,0),(348,'基础设置',347,'paihangbang/config/set',1,0),(349,'排行榜用户',347,'/paihangbang/user',0,0),(350,'超级卖货模式',25,'/super_maihuo/index',0,0),(351,'基础配置',350,'super_maihuo/config/set',1,0),(352,'新三三复制',25,'/pyramid/index',0,0),(353,'基础配置',352,'pyramid/config/set',1,0),(354,'财务管理',0,'/finance',0,0),(355,'提现管理',354,'/finance/withdrawal',0,0),(356,'财务明细',354,'/finance/financeDetail',0,0),(357,'复购金记录',356,'/finance/financeDetail/repurchasegoldLog',0,0);
/*!40000 ALTER TABLE `fa_bbfx_auth` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_base`
--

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
  `fenxiao_template` int(10) NOT NULL DEFAULT '0' COMMENT '分销中心样式',
  `wxapp_login` int(10) NOT NULL DEFAULT '0' COMMENT '小程序端登录:0=小程序登录,1=手机号登录',
  `recharge` text COMMENT '充值配置',
  `store` text COMMENT '门店设置',
  `data` longtext COMMENT '数据',
  `hide_close_plugin` int(10) NOT NULL DEFAULT '0' COMMENT '隐藏关闭应用:1=是,0=否',
  `is_alipay` int(10) NOT NULL DEFAULT '0' COMMENT '支付宝支付:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_capitalpool`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_capitalpool_money_log`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_category`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_chaoyue`
--

DROP TABLE IF EXISTS `fa_bbfx_chaoyue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_chaoyue` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_cloud_warehouse`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_cloud_warehouse_goods`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_cloud_warehouse_stock_record`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_comment_zan`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_contract`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fa_bbfx_contract_record`
--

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
  `signingtime` int(11) NOT NULL COMMENT '签约时间',
  `signing_image` varchar(255) DEFAULT NULL COMMENT '签名图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '签约状态:0=已签约,1=未签约',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_contract_record`
--

LOCK TABLES `fa_bbfx_contract_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_contract_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_contract_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_contract_set`
--

DROP TABLE IF EXISTS `fa_bbfx_contract_set`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_contract_set` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_contract_set`
--

LOCK TABLES `fa_bbfx_contract_set` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_contract_set` DISABLE KEYS */;
INSERT INTO `fa_bbfx_contract_set` VALUES (2,1,0);
/*!40000 ALTER TABLE `fa_bbfx_contract_set` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_coupon`
--

DROP TABLE IF EXISTS `fa_bbfx_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0',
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_coupon`
--

LOCK TABLES `fa_bbfx_coupon` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_coupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_coupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_crazy`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_crazy`
--

LOCK TABLES `fa_bbfx_crazy` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_crazy` DISABLE KEYS */;
INSERT INTO `fa_bbfx_crazy` VALUES (2,1,0,0,NULL,1,0.00);
/*!40000 ALTER TABLE `fa_bbfx_crazy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_crazy_group`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_crazy_group`
--

LOCK TABLES `fa_bbfx_crazy_group` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_crazy_group` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_crazy_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_crazy_group_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_crazy_group_user`
--

LOCK TABLES `fa_bbfx_crazy_group_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_crazy_group_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_crazy_group_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_crazy_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_crazy_user`
--

LOCK TABLES `fa_bbfx_crazy_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_crazy_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_crazy_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_cumulative_fanhuan`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_cumulative_fanhuan`
--

LOCK TABLES `fa_bbfx_cumulative_fanhuan` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_cumulative_fanhuan` DISABLE KEYS */;
INSERT INTO `fa_bbfx_cumulative_fanhuan` VALUES (2,1,0,0,0.00,1,1,1,2,1);
/*!40000 ALTER TABLE `fa_bbfx_cumulative_fanhuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_cumulative_fanhuan_user`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_cumulative_fanhuan_user`
--

LOCK TABLES `fa_bbfx_cumulative_fanhuan_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_cumulative_fanhuan_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_cumulative_fanhuan_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_deposit_release`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_deposit_release`
--

LOCK TABLES `fa_bbfx_deposit_release` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_deposit_release` DISABLE KEYS */;
INSERT INTO `fa_bbfx_deposit_release` VALUES (2,1,0,0,0,NULL,0,1,'2024-09',NULL,NULL);
/*!40000 ALTER TABLE `fa_bbfx_deposit_release` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_deposit_release_order`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_deposit_release_order`
--

LOCK TABLES `fa_bbfx_deposit_release_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_deposit_release_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_deposit_release_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_directpush_team`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_directpush_team`
--

LOCK TABLES `fa_bbfx_directpush_team` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_directpush_team` DISABLE KEYS */;
INSERT INTO `fa_bbfx_directpush_team` VALUES (2,1,0,0,NULL);
/*!40000 ALTER TABLE `fa_bbfx_directpush_team` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_diypage`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_diypage`
--

LOCK TABLES `fa_bbfx_diypage` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_diypage` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_diypage` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_double_track`
--

DROP TABLE IF EXISTS `fa_bbfx_double_track`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_double_track` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `num` int(10) unsigned NOT NULL DEFAULT '2' COMMENT '双轨模式人数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_double_track`
--

LOCK TABLES `fa_bbfx_double_track` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_double_track` DISABLE KEYS */;
INSERT INTO `fa_bbfx_double_track` VALUES (2,1,0,2);
/*!40000 ALTER TABLE `fa_bbfx_double_track` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_double_track_level`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_double_track_level`
--

LOCK TABLES `fa_bbfx_double_track_level` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_double_track_level` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_double_track_level` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_dynamic_redpacket`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COMMENT='动态红包配置';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_dynamic_redpacket`
--

LOCK TABLES `fa_bbfx_dynamic_redpacket` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket` DISABLE KEYS */;
INSERT INTO `fa_bbfx_dynamic_redpacket` VALUES (3,1,0,0,0.00,0.00,0.00,0.00,1,0);
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_dynamic_redpacket_sequence`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_dynamic_redpacket_sequence`
--

LOCK TABLES `fa_bbfx_dynamic_redpacket_sequence` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket_sequence` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket_sequence` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_dynamic_redpacket_sequence_item`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_dynamic_redpacket_sequence_item`
--

LOCK TABLES `fa_bbfx_dynamic_redpacket_sequence_item` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket_sequence_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_dynamic_redpacket_sequence_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_express`
--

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
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=99 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_express`
--

LOCK TABLES `fa_bbfx_express` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_express` DISABLE KEYS */;
INSERT INTO `fa_bbfx_express` VALUES (1,'顺丰速运','shunfeng',1,0,'','SF'),(2,'申通快递','shentong',1,0,'','STO'),(3,'韵达速递','yunda',1,0,'','YD'),(5,'圆通速递','yuantong',1,0,'','YTO'),(6,'中通快递','zhongtong',1,0,'','ZTO'),(8,'百世快递','baishikuaidi',1,0,'','HTKY'),(98,'极兔速递','jitukuaidi',1,0,'','JTSD'),(20,'德邦快递','debangwuliu',1,0,'','DBL'),(78,'邮政快递包裹','youzhengguonei',1,0,'','YZPY'),(92,'京东快递','jd',1,0,'','JD');
/*!40000 ALTER TABLE `fa_bbfx_express` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_feedback`
--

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

--
-- Dumping data for table `fa_bbfx_feedback`
--

LOCK TABLES `fa_bbfx_feedback` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_feedback` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao`
--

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
  `ordinary_user_share` int(10) NOT NULL DEFAULT '0' COMMENT '普通用户分享:1=开启,0=关闭',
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao`
--

LOCK TABLES `fa_bbfx_fenxiao` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao` DISABLE KEYS */;
INSERT INTO `fa_bbfx_fenxiao` VALUES (2,1,0,0,0,1,0,0,NULL,0,1,NULL,1,0.00,0,0,0,0,0,NULL,0,3,0,0,0,0,0,0,0,0,0,0,0,3,2,1,0,1,NULL,0,NULL,NULL,1,1,1,NULL,0,0,0,0,0,2,NULL,1,0,0,0,1,0,30,0,0,0,0,0,NULL,1,NULL,0,0,0,NULL,0,NULL,0,NULL,0,NULL,0,NULL,0,0,0,0,0,0,0,0,0,0,NULL,0,NULL,0,0,0,0,0,0,0,0);
/*!40000 ALTER TABLE `fa_bbfx_fenxiao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_abonus_item`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_abonus_item`
--

LOCK TABLES `fa_bbfx_fenxiao_abonus_item` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_abonus_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_abonus_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_abonus_rule`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_abonus_rule`
--

LOCK TABLES `fa_bbfx_fenxiao_abonus_rule` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_abonus_rule` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_abonus_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_apply`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_apply`
--

LOCK TABLES `fa_bbfx_fenxiao_apply` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_apply` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_apply` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_commission`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=658 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_commission`
--

LOCK TABLES `fa_bbfx_fenxiao_commission` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_commission` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_commission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_level`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_level`
--

LOCK TABLES `fa_bbfx_fenxiao_level` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_level` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_level` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_order`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6400 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_order`
--

LOCK TABLES `fa_bbfx_fenxiao_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_poster`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_poster`
--

LOCK TABLES `fa_bbfx_fenxiao_poster` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_poster` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_poster` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_fenxiao_upgrade_record`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_fenxiao_upgrade_record`
--

LOCK TABLES `fa_bbfx_fenxiao_upgrade_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_upgrade_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_fenxiao_upgrade_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods`
--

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
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '商品类型:1=虚拟商品(卡密类),2=实体商品,3=核销商品,4=虚拟商品(不发货)',
  `is_spec` int(10) NOT NULL DEFAULT '0' COMMENT '规格:1=开启,0=关闭',
  `is_recommend` int(10) NOT NULL DEFAULT '0' COMMENT '推荐:1=开启,0=关闭',
  `is_new` int(10) NOT NULL DEFAULT '0' COMMENT '新品:1=开启,0=关闭',
  `is_hot` int(10) NOT NULL DEFAULT '0' COMMENT '热卖	:1=开启,0=关闭',
  `is_nodiscount` int(10) NOT NULL DEFAULT '0' COMMENT '不参与会员折扣:1=是,0=否',
  `sort` int(10) NOT NULL DEFAULT '0' COMMENT '排序',
  `share_title` varchar(20) DEFAULT NULL COMMENT '分享标题',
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
  `detail_images` varchar(1000) DEFAULT NULL COMMENT '详情图片',
  `weight` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '重量（kg）',
  `volume` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '体积（m³）',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods`
--

LOCK TABLES `fa_bbfx_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_category`
--

DROP TABLE IF EXISTS `fa_bbfx_goods_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0',
  `category_id` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods_category`
--

LOCK TABLES `fa_bbfx_goods_category` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_comment`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods_comment`
--

LOCK TABLES `fa_bbfx_goods_comment` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods_comment` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods_comment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_spec`
--

DROP TABLE IF EXISTS `fa_bbfx_goods_spec`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_goods_spec` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `name` varchar(100) DEFAULT NULL COMMENT '规格名称',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods_spec`
--

LOCK TABLES `fa_bbfx_goods_spec` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_spec_item`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods_spec_item`
--

LOCK TABLES `fa_bbfx_goods_spec_item` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_spec_sku`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_goods_spec_sku`
--

LOCK TABLES `fa_bbfx_goods_spec_sku` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec_sku` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_goods_spec_sku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_goods_stock_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `fa_bbfx_ladderpingji`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_ladderpingji`
--

LOCK TABLES `fa_bbfx_ladderpingji` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_ladderpingji` DISABLE KEYS */;
INSERT INTO `fa_bbfx_ladderpingji` VALUES (2,1,0,0,NULL,NULL);
/*!40000 ALTER TABLE `fa_bbfx_ladderpingji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_member_card`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_member_card`
--

LOCK TABLES `fa_bbfx_member_card` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_member_card` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_member_card` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_member_card_order`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_member_card_order`
--

LOCK TABLES `fa_bbfx_member_card_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_member_card_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_member_card_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_merchant`
--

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
  `sh_data` longtext NOT NULL COMMENT '审核数据',
  `updatetime` int(11) NOT NULL DEFAULT '0' COMMENT '更新时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_merchant`
--

LOCK TABLES `fa_bbfx_merchant` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_merchant` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_merchant` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_merchant_money_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_merchant_money_log`
--

LOCK TABLES `fa_bbfx_merchant_money_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_merchant_money_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_merchant_money_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_merchant_set`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_merchant_set`
--

LOCK TABLES `fa_bbfx_merchant_set` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_merchant_set` DISABLE KEYS */;
INSERT INTO `fa_bbfx_merchant_set` VALUES (2,1,0,0,0,0,NULL,0,0,0,0,0,NULL);
/*!40000 ALTER TABLE `fa_bbfx_merchant_set` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_money_log`
--

DROP TABLE IF EXISTS `fa_bbfx_money_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_money_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动金额',
  `befores` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动前',
  `afters` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '变动后',
  `remarks` varchar(255) NOT NULL COMMENT '备注',
  `info` text COMMENT '数据',
  `type` int(10) NOT NULL DEFAULT '0' COMMENT '金额类型:1=余额,2=积分,3=冻结收益,4=复购金',
  `item_type` int(10) NOT NULL DEFAULT '0' COMMENT '操作类型:1=商品支付,2=积分商品兑换,3=后台充值,4=订单退款,5=余额/积分提现,6=拒绝提现,7=充值余额,8=充值积分,9=佣金提现打款,10=余额/积分返还,11=佣金结算,12=资金转账,21=会员卡赠送,22=收益冻结,23=收益解冻',
  `item_id` varchar(100) DEFAULT NULL COMMENT '项目ID',
  `createtime` int(11) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2936 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_money_log`
--

LOCK TABLES `fa_bbfx_money_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_money_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_money_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_news_article`
--

DROP TABLE IF EXISTS `fa_bbfx_news_article`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_news_article` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `category_id` int(10) NOT NULL DEFAULT '0' COMMENT '分类ID',
  `title` varchar(100) DEFAULT NULL COMMENT '文章标题',
  `thumb` text COMMENT '文章封面',
  `content` longtext COMMENT '文章内容',
  `link` text COMMENT '文章链接',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=普通文章,2=公众号文章',
  `status` int(10) NOT NULL DEFAULT '1' COMMENT '状态:1=正常,0=禁用',
  `browse` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '浏览量',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_news_article`
--

LOCK TABLES `fa_bbfx_news_article` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_news_article` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_news_article` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_news_category`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_news_category`
--

LOCK TABLES `fa_bbfx_news_category` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_news_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_news_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_news_video`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_news_video`
--

LOCK TABLES `fa_bbfx_news_video` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_news_video` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_news_video` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_notice`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_notice`
--

LOCK TABLES `fa_bbfx_notice` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_notice` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_notice` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_notice_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_notice_log`
--

LOCK TABLES `fa_bbfx_notice_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_notice_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_notice_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_npingji`
--

DROP TABLE IF EXISTS `fa_bbfx_npingji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_npingji` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `layer` int(10) NOT NULL DEFAULT '1' COMMENT '平级奖层数',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_npingji`
--

LOCK TABLES `fa_bbfx_npingji` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_npingji` DISABLE KEYS */;
INSERT INTO `fa_bbfx_npingji` VALUES (2,1,0,1);
/*!40000 ALTER TABLE `fa_bbfx_npingji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_order`
--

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
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '订单总金额，未折扣价格(商品金额+运费)',
  `discount_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '折扣金额',
  `discount_vip_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '会员折扣',
  `discount_coupon_price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '优惠券折扣',
  `original_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品原价',
  `repurchase_currency` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '复购金',
  `paytype` int(10) NOT NULL DEFAULT '1' COMMENT '1 微信支付 2 余额支付 3 分享领取 ',
  `is_pay` int(10) NOT NULL DEFAULT '0' COMMENT '是否支付：0未支付 1已支付',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待支付,1=待发货/待核销,2=已发货,3=已完成/已核销,-1=已取消',
  `refund_status` int(10) NOT NULL DEFAULT '-1' COMMENT '退款状态:-1=未退款,0=待审核,1=已退款,2=已拒绝',
  `goods_info` text COMMENT '商品信息',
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
  `order_source` int(10) NOT NULL DEFAULT '0' COMMENT '订单来源:0=商城订单,1=秒杀订单,2=云仓提货订单,3=拼团订单,4=疯狂卖货模式复购,5=超级卖货模式复购	',
  `pintuan_order_id` int(10) NOT NULL DEFAULT '0' COMMENT '拼团主订单ID',
  `pintuan_status` int(10) NOT NULL DEFAULT '-1' COMMENT '拼团状态:-1=待支付,0=拼团中,1=拼团成功,2=拼团失败',
  `jiesuan_status` int(10) NOT NULL DEFAULT '0' COMMENT '商户订单结算状态:0=待结算,1=已结算,2=已到账',
  `daozhang_time` int(11) NOT NULL DEFAULT '0' COMMENT '商户订单到账时间',
  `is_crazy` int(10) NOT NULL DEFAULT '0' COMMENT '疯狂卖货模式订单:1=是,0=否',
  `is_super_maihuo` int(10) NOT NULL DEFAULT '0' COMMENT '超级卖货模式订单:1=是,0=否',
  `rebate_pintuan_status` int(10) NOT NULL DEFAULT '-1' COMMENT '返利拼团:-1=否,0=未拼中,1=已拼中',
  `is_add_sabonus` int(10) NOT NULL DEFAULT '0' COMMENT '加入股份分红:1=是,0=否',
  `extend` longtext COMMENT '扩展数据',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '添加时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=380 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_order`
--

LOCK TABLES `fa_bbfx_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_order_goods`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=383 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_order_goods`
--

LOCK TABLES `fa_bbfx_order_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_order_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_order_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_order_hexiao_record`
--

DROP TABLE IF EXISTS `fa_bbfx_order_hexiao_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_hexiao_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `info` longtext COMMENT '数据',
  `createtime` bigint(16) NOT NULL DEFAULT '0' COMMENT '核销时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_order_hexiao_record`
--

LOCK TABLES `fa_bbfx_order_hexiao_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_order_hexiao_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_order_hexiao_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_order_refund`
--

DROP TABLE IF EXISTS `fa_bbfx_order_refund`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_order_refund` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `order_no` varchar(100) DEFAULT NULL COMMENT '退款单号',
  `order_id` int(11) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `mobile` varchar(20) NOT NULL,
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '退款金额',
  `content` varchar(500) DEFAULT NULL COMMENT '退款原因',
  `images` text COMMENT '商品图片',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=待审核,1=已退款,2=已拒绝',
  `refundtime` int(11) NOT NULL DEFAULT '0' COMMENT '退款时间',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_order_refund`
--

LOCK TABLES `fa_bbfx_order_refund` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_order_refund` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_order_refund` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_paihangbang`
--

DROP TABLE IF EXISTS `fa_bbfx_paihangbang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_paihangbang` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `ranking_method` int(10) NOT NULL DEFAULT '1' COMMENT '排名方式:1=团队业绩,2=直推业绩',
  `achievement_time` int(10) NOT NULL DEFAULT '1' COMMENT '业绩计算时间:1=本月,2=本季度,3=本年',
  `reward_rate` int(10) NOT NULL DEFAULT '0' COMMENT '奖励比例（资金池金额）',
  `reward_ranking` int(10) NOT NULL DEFAULT '0' COMMENT '奖励排名',
  `reward_rule` text COMMENT '奖励规则',
  `bg_image` varchar(255) DEFAULT NULL COMMENT '背景图片',
  `banner_image` varchar(255) DEFAULT NULL COMMENT 'banner图片',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_paihangbang`
--

LOCK TABLES `fa_bbfx_paihangbang` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_paihangbang` DISABLE KEYS */;
INSERT INTO `fa_bbfx_paihangbang` VALUES (2,1,0,1,1,0,0,NULL,NULL,NULL);
/*!40000 ALTER TABLE `fa_bbfx_paihangbang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_pay_order`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=264 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_pay_order`
--

LOCK TABLES `fa_bbfx_pay_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_pay_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_pay_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_pintuan`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_pintuan`
--

LOCK TABLES `fa_bbfx_pintuan` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_pintuan` DISABLE KEYS */;
INSERT INTO `fa_bbfx_pintuan` VALUES (2,1,0,'/assets/images/plugin/pintuan/bg.jpg','#FD4349,#FF6A4E',NULL);
/*!40000 ALTER TABLE `fa_bbfx_pintuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_pintuan_goods`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_pintuan_goods`
--

LOCK TABLES `fa_bbfx_pintuan_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_pintuan_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_pintuan_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_pintuan_order`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_pintuan_order`
--

LOCK TABLES `fa_bbfx_pintuan_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_pintuan_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_pintuan_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_plugin`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_plugin`
--

LOCK TABLES `fa_bbfx_plugin` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_plugin` DISABLE KEYS */;
INSERT INTO `fa_bbfx_plugin` VALUES (1,'百变分销','fenxiao',1,1,'/assets/images/plugin/plugin-fenxiao.png',99,'/fenxiao/index'),(2,'页面装修','diypage',6,1,'/assets/images/plugin/plugin-diypage.png',99,'/diypage/index'),(3,'积分商城','scoreshop',6,1,'/assets/images/plugin/plugin-scoreshop.png',98,'/scoreshop/index'),(4,'资金转账','transfer_account',4,1,'/assets/images/plugin/plugin-transfer_account.png',97,'/transfer_account/index'),(5,'区域代理','agent',2,1,'/assets/images/plugin/plugin-agent.png',99,'/agent/index'),(6,'会员卡','card',5,1,'/assets/images/plugin/plugin-card.png',99,'/card/index'),(7,'文章视频','news',6,1,'/assets/images/plugin/plugin-news.png',97,'/news/index'),(8,'返还奖','return',2,1,'/assets/images/plugin/plugin-return.png',98,'/return/index'),(9,'链动2+1模式','transfer21_mode',3,1,'/assets/images/plugin/plugin-transfer21_mode.png',99,'/transfer21_mode/index'),(10,'三三复制','transfer_mode',3,1,'/assets/images/plugin/plugin-transfer_mode.png',98,'/transfer_mode/index'),(11,'常规加权分红','abonus',1,1,'/assets/images/plugin/plugin-abonus.png',98,'/abonus/index'),(12,'双轨模式','double_track',3,1,'/assets/images/plugin/plugin-double_track.png',97,'/double_track/index'),(14,'级差奖','jicha',1,1,'/assets/images/plugin/plugin-jicha.png',97,'/jicha/index'),(15,'复购奖','repurchase',1,1,'/assets/images/plugin/plugin-repurchase.png',96,'/repurchase/index'),(16,'见单奖','jiandan',1,1,'/assets/images/plugin/plugin-jiandan.png',95,'/jiandan/index'),(17,'平级奖','pingji',1,1,'/assets/images/plugin/plugin-pingji.png',94,'/pingji/index'),(18,'管理奖','management',1,1,'/assets/images/plugin/plugin-management.png',93,'/management/index'),(19,'限时特价','seckill',5,1,'/assets/images/plugin/plugin-seckill.png',98,'/seckill/index'),(20,'321模式','yies_mode',3,1,'/assets/images/plugin/plugin-yies_mode.png',96,'/yies_mode/index'),(21,'复购平级奖','repurchasepingji',1,1,'/assets/images/plugin/plugin-repurchasepingji.png',92,'/repurchasepingji/index'),(22,'活动弹窗','apopup',6,1,'/assets/images/plugin/plugin-apopup.png',96,'/apopup/index'),(23,'电子合同','contract',6,1,'/assets/images/plugin/plugin-contract.png',95,'/contract/index'),(24,'意见反馈','feedback',6,1,'/assets/images/plugin/plugin-feedback.png',94,'/feedback/index'),(25,'复购金','repurchasegold',4,1,'/assets/images/plugin/plugin-repurchasegold.png',99,'/repurchasegold/index'),(26,'优惠券','coupon',5,1,'/assets/images/plugin/plugin-coupon.png',97,'/coupon/index'),(27,'累计返还奖','cumulative_fanhuan',2,1,'/assets/images/plugin/plugin-cumulative_fanhuan.png',97,'/cumulative_fanhuan/index'),(28,'云仓','cloud_warehouse',4,1,'/assets/images/plugin/plugin-cloud_warehouse.png',96,'/cloud_warehouse/index'),(29,'阶梯直推奖','ladderpush',1,1,'/assets/images/plugin/plugin-ladderpush.png',91,'/ladderpush/index'),(30,'阶梯加权分红','ladderabonus',2,1,'/assets/images/plugin/plugin-ladderabonus.png',90,'/ladderabonus/index'),(31,'指定奖','appoint',2,1,'/assets/images/plugin/plugin-appoint.png',96,'/appoint/index'),(32,'直推业绩奖','directpush_achievement',2,1,'/assets/images/plugin/plugin-directpush_achievement.png',95,'/directpush_achievement/index'),(33,'直推见单奖','directpush_jiandan',2,1,'/assets/images/plugin/plugin-directpush_jiandan.png',94,'/directpush_jiandan/index'),(34,'下二代奖','below',2,1,'/assets/images/plugin/plugin-below.png',91,'/below/index'),(35,'团建奖','team_building',2,1,'/assets/images/plugin/plugin-team_building.png',92,'/team_building/index'),(37,'出局倍数','strikeout',4,1,'/assets/images/plugin/plugin-strikeout.png',98,'/strikeout/index'),(38,'排队免单','queue_mode',2,1,'/assets/images/plugin/plugin-queue_mode.png',87,'/queue_mode/index'),(39,'直推团队奖','directpush_team',2,1,'/assets/images/plugin/plugin-directpush_team.png',93,'/directpush_team/index'),(40,'股份加权分红','sabonus',2,1,'/assets/images/plugin/plugin-sabonus.png',89,'/sabonus/index'),(41,'动态红包','dynamic_redpacket',2,1,'/assets/images/plugin/plugin-dynamic_redpacket.png',88,'/dynamic_redpacket/index'),(42,'短视频','short_video',6,1,'/assets/images/plugin/plugin-short_video.png',93,'/short_video/index'),(43,'常见问题','problem',6,1,'/assets/images/plugin/plugin-problem.png',92,'/problem/index'),(44,'预存释放','deposit_release',2,1,'/assets/images/plugin/plugin-deposit_release.png',87,'/deposit_release/index');
/*!40000 ALTER TABLE `fa_bbfx_plugin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_printer`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_printer`
--

LOCK TABLES `fa_bbfx_printer` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_printer` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_printer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_problem`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='常见问题';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_problem`
--

LOCK TABLES `fa_bbfx_problem` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_problem` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_problem` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_pyramid`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_pyramid`
--

LOCK TABLES `fa_bbfx_pyramid` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_pyramid` DISABLE KEYS */;
INSERT INTO `fa_bbfx_pyramid` VALUES (2,1,0,0,0,0,0);
/*!40000 ALTER TABLE `fa_bbfx_pyramid` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_queue_mode`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_queue_mode`
--

LOCK TABLES `fa_bbfx_queue_mode` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_queue_mode` DISABLE KEYS */;
INSERT INTO `fa_bbfx_queue_mode` VALUES (2,1,0,0.00,0.00,1,1);
/*!40000 ALTER TABLE `fa_bbfx_queue_mode` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_queue_mode_user`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_queue_mode_user`
--

LOCK TABLES `fa_bbfx_queue_mode_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_queue_mode_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_queue_mode_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_queue_mode_user_record`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_queue_mode_user_record`
--

LOCK TABLES `fa_bbfx_queue_mode_user_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_queue_mode_user_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_queue_mode_user_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_rebate_pintuan`
--

DROP TABLE IF EXISTS `fa_bbfx_rebate_pintuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_rebate_pintuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `daozhang_type` int(10) NOT NULL DEFAULT '0' COMMENT '到账时间:0=拼中后,1=发货后,2=完成后',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_rebate_pintuan`
--

LOCK TABLES `fa_bbfx_rebate_pintuan` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_rebate_pintuan` DISABLE KEYS */;
INSERT INTO `fa_bbfx_rebate_pintuan` VALUES (3,1,0,0);
/*!40000 ALTER TABLE `fa_bbfx_rebate_pintuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_recharge_order`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_recharge_order`
--

LOCK TABLES `fa_bbfx_recharge_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_recharge_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_recharge_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_return`
--

DROP TABLE IF EXISTS `fa_bbfx_return`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:1=开启,0=关闭',
  `oper` int(10) unsigned NOT NULL DEFAULT '1',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '返还类型:1=下单返还,2=按天返还,3=加权返还',
  `currency` int(10) NOT NULL DEFAULT '1' COMMENT '返还币种:1=余额,2=积分',
  `return_total` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还总额',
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_return`
--

LOCK TABLES `fa_bbfx_return` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_return` DISABLE KEYS */;
INSERT INTO `fa_bbfx_return` VALUES (2,1,0,1,1,1,0,0,1,NULL,1,NULL,0,0,0,NULL,0);
/*!40000 ALTER TABLE `fa_bbfx_return` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_return_item`
--

DROP TABLE IF EXISTS `fa_bbfx_return_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(10) NOT NULL DEFAULT '0',
  `daily` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '每日返还',
  `total` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '返还总额',
  `day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还天数(-1不限制)',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '返还订单',
  `order_goods_id` int(10) NOT NULL DEFAULT '0',
  `return_type` int(10) NOT NULL DEFAULT '0' COMMENT '返还类型:1=下单返还,2=按天返还,3=加权返还',
  `type` int(10) NOT NULL DEFAULT '1' COMMENT '返还币种:1=余额,2=积分',
  `itype` int(10) NOT NULL DEFAULT '1' COMMENT '类型:1=商品金额返还,2=订单金额返还	',
  `status` int(10) NOT NULL DEFAULT '0' COMMENT '状态:0=返还中,1=已完成',
  `sdate` date DEFAULT NULL COMMENT '最近返还日期',
  `info` text COMMENT '订单信息',
  `rule` text COMMENT '返还规则',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`,`order_goods_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_return_item`
--

LOCK TABLES `fa_bbfx_return_item` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_return_item` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_return_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_return_log`
--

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
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`pid`,`sdate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_return_log`
--

LOCK TABLES `fa_bbfx_return_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_return_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_return_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_return_rule`
--

DROP TABLE IF EXISTS `fa_bbfx_return_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_return_rule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `single_purchase_money` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '单笔消费金额',
  `return_rate` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还总额',
  `return_day` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '返还天数',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniacid` (`uniacid`,`single_purchase_money`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_return_rule`
--

LOCK TABLES `fa_bbfx_return_rule` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_return_rule` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_return_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_role`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_role`
--

LOCK TABLES `fa_bbfx_role` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_role` DISABLE KEYS */;
INSERT INTO `fa_bbfx_role` VALUES (1,1,'测试','测试测试','a:63:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:280;i:4;i:51;i:5;i:52;i:6;i:53;i:7;i:115;i:8;i:4;i:9;i:56;i:10;i:113;i:11;i:114;i:12;i:131;i:13;i:132;i:14;i:133;i:15;i:169;i:16;i:285;i:17;i:5;i:18;i:6;i:19;i:57;i:20;i:58;i:21;i:59;i:22;i:63;i:23;i:64;i:24;i:8;i:25;i:60;i:26;i:61;i:27;i:62;i:28;i:281;i:29;i:282;i:30;i:283;i:31;i:284;i:32;i:9;i:33;i:10;i:34;i:65;i:35;i:66;i:36;i:67;i:37;i:68;i:38;i:69;i:39;i:166;i:40;i:167;i:41;i:168;i:42;i:15;i:43;i:17;i:44;i:18;i:45;i:70;i:46;i:19;i:47;i:24;i:48;i:71;i:49;i:72;i:50;i:170;i:51;i:171;i:52;i:20;i:53;i:73;i:54;i:74;i:55;i:21;i:56;i:75;i:57;i:22;i:58;i:76;i:59;i:77;i:60;i:23;i:61;i:124;i:62;i:125;}');
/*!40000 ALTER TABLE `fa_bbfx_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sabonus`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sabonus`
--

LOCK TABLES `fa_bbfx_sabonus` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sabonus` DISABLE KEYS */;
INSERT INTO `fa_bbfx_sabonus` VALUES (2,1,0,0.00,0,1,NULL,1,0,0,0,0,1,0.00);
/*!40000 ALTER TABLE `fa_bbfx_sabonus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sabonus_part`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sabonus_part`
--

LOCK TABLES `fa_bbfx_sabonus_part` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sabonus_part` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_sabonus_part` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sconnection`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sconnection`
--

LOCK TABLES `fa_bbfx_sconnection` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sconnection` DISABLE KEYS */;
INSERT INTO `fa_bbfx_sconnection` VALUES (2,1,0,0,NULL,0,0);
/*!40000 ALTER TABLE `fa_bbfx_sconnection` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sconnection_upgrade_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sconnection_upgrade_log`
--

LOCK TABLES `fa_bbfx_sconnection_upgrade_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sconnection_upgrade_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_sconnection_upgrade_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sconnection_upgrade_order`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sconnection_upgrade_order`
--

LOCK TABLES `fa_bbfx_sconnection_upgrade_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sconnection_upgrade_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_sconnection_upgrade_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COMMENT='积分商城配置表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop`
--

LOCK TABLES `fa_bbfx_scoreshop` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop` DISABLE KEYS */;
INSERT INTO `fa_bbfx_scoreshop` VALUES (2,1,0,NULL,NULL,NULL);
/*!40000 ALTER TABLE `fa_bbfx_scoreshop` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_category`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COMMENT='积分商城商品分类表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_category`
--

LOCK TABLES `fa_bbfx_scoreshop_category` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_goods`
--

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
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COMMENT='积分商城商品表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_goods`
--

LOCK TABLES `fa_bbfx_scoreshop_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_goods_category`
--

DROP TABLE IF EXISTS `fa_bbfx_scoreshop_goods_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_goods_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `goods_id` int(11) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `category_id` int(11) NOT NULL DEFAULT '0' COMMENT '分类ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COMMENT='积分商城商品分类组合表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_goods_category`
--

LOCK TABLES `fa_bbfx_scoreshop_goods_category` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_goods_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_goods_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_order`
--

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
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COMMENT='积分商品订单表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_order`
--

LOCK TABLES `fa_bbfx_scoreshop_order` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_order_goods`
--

DROP TABLE IF EXISTS `fa_bbfx_scoreshop_order_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_order_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `order_id` int(10) NOT NULL DEFAULT '0' COMMENT '订单ID',
  `user_id` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `score` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '商品积分',
  `price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品金额',
  `total_price` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '商品总金额',
  `total` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '商品数量',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  `goods_info` longtext COMMENT '商品信息',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COMMENT='积分商城订单商品表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_order_goods`
--

LOCK TABLES `fa_bbfx_scoreshop_order_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_order_hexiao_record`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_order_hexiao_record`
--

LOCK TABLES `fa_bbfx_scoreshop_order_hexiao_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_hexiao_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_hexiao_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_order_refund`
--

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

--
-- Dumping data for table `fa_bbfx_scoreshop_order_refund`
--

LOCK TABLES `fa_bbfx_scoreshop_order_refund` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_refund` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_order_refund` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_serial_number`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COMMENT='积分商城商品卡密表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_serial_number`
--

LOCK TABLES `fa_bbfx_scoreshop_serial_number` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_serial_number` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_serial_number` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_scoreshop_store_goods`
--

DROP TABLE IF EXISTS `fa_bbfx_scoreshop_store_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_scoreshop_store_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_scoreshop_store_goods`
--

LOCK TABLES `fa_bbfx_scoreshop_store_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_store_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_scoreshop_store_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_seckill_activity`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_seckill_activity`
--

LOCK TABLES `fa_bbfx_seckill_activity` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_seckill_activity` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_seckill_activity` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_seckill_goods`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_seckill_goods`
--

LOCK TABLES `fa_bbfx_seckill_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_seckill_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_seckill_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_serial_number`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_serial_number`
--

LOCK TABLES `fa_bbfx_serial_number` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_serial_number` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_serial_number` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_shippingfee_template`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_shippingfee_template`
--

LOCK TABLES `fa_bbfx_shippingfee_template` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_shippingfee_template` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_shippingfee_template` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video`
--

LOCK TABLES `fa_bbfx_short_video` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video` DISABLE KEYS */;
INSERT INTO `fa_bbfx_short_video` VALUES (2,1,1,'#000',NULL,NULL,NULL,0,0,0);
/*!40000 ALTER TABLE `fa_bbfx_short_video` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video_collect`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COMMENT='短视频收藏';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video_collect`
--

LOCK TABLES `fa_bbfx_short_video_collect` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video_collect` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_short_video_collect` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video_comment`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video_comment`
--

LOCK TABLES `fa_bbfx_short_video_comment` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video_comment` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_short_video_comment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video_comment_dianzan`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video_comment_dianzan`
--

LOCK TABLES `fa_bbfx_short_video_comment_dianzan` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video_comment_dianzan` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_short_video_comment_dianzan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video_list`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video_list`
--

LOCK TABLES `fa_bbfx_short_video_list` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video_list` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_short_video_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_short_video_share`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_short_video_share`
--

LOCK TABLES `fa_bbfx_short_video_share` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_short_video_share` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_short_video_share` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_signin`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_signin`
--

LOCK TABLES `fa_bbfx_signin` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_signin` DISABLE KEYS */;
INSERT INTO `fa_bbfx_signin` VALUES (2,1,0,15,0.00,2,NULL,NULL,'#ED7398,#EE7ACD','#FAE5F1',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `fa_bbfx_signin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_signin_record`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_signin_record`
--

LOCK TABLES `fa_bbfx_signin_record` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_signin_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_signin_record` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_sinterest`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_sinterest`
--

LOCK TABLES `fa_bbfx_sinterest` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_sinterest` DISABLE KEYS */;
INSERT INTO `fa_bbfx_sinterest` VALUES (2,1,0,0,'',0,0,NULL);
/*!40000 ALTER TABLE `fa_bbfx_sinterest` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_store`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_store`
--

LOCK TABLES `fa_bbfx_store` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_store` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_store` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_store_goods`
--

DROP TABLE IF EXISTS `fa_bbfx_store_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_store_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `store_id` int(10) NOT NULL DEFAULT '0' COMMENT '门店ID',
  `goods_id` int(10) NOT NULL DEFAULT '0' COMMENT '商品ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_store_goods`
--

LOCK TABLES `fa_bbfx_store_goods` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_store_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_store_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_store_reservation`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_store_reservation`
--

LOCK TABLES `fa_bbfx_store_reservation` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_store_reservation` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_store_reservation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_super_maihuo`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_super_maihuo`
--

LOCK TABLES `fa_bbfx_super_maihuo` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo` DISABLE KEYS */;
INSERT INTO `fa_bbfx_super_maihuo` VALUES (2,1,0,0,NULL,1,0.00,0.00,0.00);
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_super_maihuo_group`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_super_maihuo_group`
--

LOCK TABLES `fa_bbfx_super_maihuo_group` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_group` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_super_maihuo_group_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=180 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_super_maihuo_group_user`
--

LOCK TABLES `fa_bbfx_super_maihuo_group_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_group_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_group_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_super_maihuo_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_super_maihuo_user`
--

LOCK TABLES `fa_bbfx_super_maihuo_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_super_maihuo_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_transfer_account`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_transfer_account`
--

LOCK TABLES `fa_bbfx_transfer_account` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_transfer_account` DISABLE KEYS */;
INSERT INTO `fa_bbfx_transfer_account` VALUES (2,1,0,0,0,0,0);
/*!40000 ALTER TABLE `fa_bbfx_transfer_account` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_transfer_account_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_transfer_account_log`
--

LOCK TABLES `fa_bbfx_transfer_account_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_transfer_account_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_transfer_account_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_txabonus`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_txabonus`
--

LOCK TABLES `fa_bbfx_txabonus` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_txabonus` DISABLE KEYS */;
INSERT INTO `fa_bbfx_txabonus` VALUES (3,1,0,0.00,0,NULL,0);
/*!40000 ALTER TABLE `fa_bbfx_txabonus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_txabonus_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_txabonus_log`
--

LOCK TABLES `fa_bbfx_txabonus_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_txabonus_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_txabonus_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_txabonus_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_txabonus_user`
--

LOCK TABLES `fa_bbfx_txabonus_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_txabonus_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_txabonus_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_user`
--

DROP TABLE IF EXISTS `fa_bbfx_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uid` int(10) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `sup_uid` int(10) NOT NULL DEFAULT '0' COMMENT '上级UID',
  `sup_path` longtext COMMENT '推荐路径',
  `share_id` int(10) NOT NULL DEFAULT '0' COMMENT '上级分享id',
  `uniacid` int(10) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `openid` varchar(100) DEFAULT NULL COMMENT 'openid',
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
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '注册时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_user`
--

LOCK TABLES `fa_bbfx_user` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_user_address`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_user_address`
--

LOCK TABLES `fa_bbfx_user_address` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_user_address` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_user_address` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_user_cart`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_user_cart`
--

LOCK TABLES `fa_bbfx_user_cart` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_user_cart` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_user_cart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_user_coupon`
--

DROP TABLE IF EXISTS `fa_bbfx_user_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_bbfx_user_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniacid` int(11) NOT NULL DEFAULT '0' COMMENT '平台ID',
  `user_id` int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  `coupon_id` int(11) NOT NULL DEFAULT '0' COMMENT '优惠券ID',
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
  `item_id` int(10) NOT NULL DEFAULT '0',
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_user_coupon`
--

LOCK TABLES `fa_bbfx_user_coupon` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_user_coupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_user_coupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_verifcode`
--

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_verifcode`
--

LOCK TABLES `fa_bbfx_verifcode` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_verifcode` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_verifcode` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_bbfx_withdrawal_log`
--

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
  `money` decimal(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT '提现金额',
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
  `createtime` int(11) NOT NULL DEFAULT '0' COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_bbfx_withdrawal_log`
--

LOCK TABLES `fa_bbfx_withdrawal_log` WRITE;
/*!40000 ALTER TABLE `fa_bbfx_withdrawal_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_bbfx_withdrawal_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_category`
--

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

--
-- Dumping data for table `fa_category`
--

LOCK TABLES `fa_category` WRITE;
/*!40000 ALTER TABLE `fa_category` DISABLE KEYS */;
INSERT INTO `fa_category` VALUES (1,0,'page','官方新闻','news','recommend','/assets/img/qrcode.png','','','news',1491635035,1491635035,1,'normal'),(2,0,'page','移动应用','mobileapp','hot','/assets/img/qrcode.png','','','mobileapp',1491635035,1491635035,2,'normal'),(3,2,'page','微信公众号','wechatpublic','index','/assets/img/qrcode.png','','','wechatpublic',1491635035,1491635035,3,'normal'),(4,2,'page','Android开发','android','recommend','/assets/img/qrcode.png','','','android',1491635035,1491635035,4,'normal'),(5,0,'page','软件产品','software','recommend','/assets/img/qrcode.png','','','software',1491635035,1491635035,5,'normal'),(6,5,'page','网站建站','website','recommend','/assets/img/qrcode.png','','','website',1491635035,1491635035,6,'normal'),(7,5,'page','企业管理软件','company','index','/assets/img/qrcode.png','','','company',1491635035,1491635035,7,'normal'),(8,6,'page','PC端','website-pc','recommend','/assets/img/qrcode.png','','','website-pc',1491635035,1491635035,8,'normal'),(9,6,'page','移动端','website-mobile','recommend','/assets/img/qrcode.png','','','website-mobile',1491635035,1491635035,9,'normal'),(10,7,'page','CRM系统 ','company-crm','recommend','/assets/img/qrcode.png','','','company-crm',1491635035,1491635035,10,'normal'),(11,7,'page','SASS平台软件','company-sass','recommend','/assets/img/qrcode.png','','','company-sass',1491635035,1491635035,11,'normal'),(12,0,'test','测试1','test1','recommend','/assets/img/qrcode.png','','','test1',1491635035,1491635035,12,'normal'),(13,0,'test','测试2','test2','recommend','/assets/img/qrcode.png','','','test2',1491635035,1491635035,13,'normal');
/*!40000 ALTER TABLE `fa_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_ceshi`
--

DROP TABLE IF EXISTS `fa_ceshi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fa_ceshi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(10) NOT NULL DEFAULT '0',
  `money` int(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_ceshi`
--

LOCK TABLES `fa_ceshi` WRITE;
/*!40000 ALTER TABLE `fa_ceshi` DISABLE KEYS */;
INSERT INTO `fa_ceshi` VALUES (1,1,100),(2,1,83),(3,2,52),(4,2,150),(5,3,100),(6,3,300);
/*!40000 ALTER TABLE `fa_ceshi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_command`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COMMENT='在线命令表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_command`
--

LOCK TABLES `fa_command` WRITE;
/*!40000 ALTER TABLE `fa_command` DISABLE KEYS */;
INSERT INTO `fa_command` VALUES (1,'crud','[\"--table=fa_platform\",\"--fields=id,name,type,status,createtime\",\"--local=0\",\"--filefield=cert\",\"--headingfilterfield=tab\"]','php think crud --table=fa_platform --fields=id,name,type,status,createtime --local=0 --filefield=cert --headingfilterfield=tab','Build Successed',1695454994,1695454994,1695454994,'successed');
/*!40000 ALTER TABLE `fa_command` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_config`
--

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

--
-- Dumping data for table `fa_config`
--

LOCK TABLES `fa_config` WRITE;
/*!40000 ALTER TABLE `fa_config` DISABLE KEYS */;
INSERT INTO `fa_config` VALUES (1,'name','basic','Site name','请填写站点名称','string','','百变分销','','required','',NULL),(2,'beian','basic','底部信息','粤ICP备15000000号-1','string','','闽ICP备xxxxxxx号-1','','','',NULL),(3,'cdnurl','basic','Cdn url','如果全站静态资源使用第三方云储存请配置该值','string','','','','','',''),(4,'version','basic','Version','如果静态资源有变动请重新配置该值','string','','1.0.1','','required','',NULL),(5,'timezone','basic','Timezone','','string','','Asia/Shanghai','','required','',NULL),(6,'forbiddenip','basic','Forbidden ip','一行一条记录','text','','','','','',NULL),(7,'languages','basic','Languages','','array','','{\"backend\":\"zh-cn\",\"frontend\":\"zh-cn\"}','','required','',NULL),(8,'fixedpage','basic','Fixed page','请输入左侧菜单栏存在的链接','string','','platform','','required','',NULL),(9,'categorytype','dictionary','Category type','','array','','{\"default\":\"默认\",\"page\":\"单页\",\"article\":\"文章\"}','','','',NULL),(10,'configgroup','dictionary','Config group','','array','','{\"basic\":\"基础配置\",\"dictionary\":\"字典配置\"}','','','',NULL),(11,'mail_type','email','Mail type','选择邮件发送方式','select','','1','[\"请选择\",\"SMTP\"]','','',''),(12,'mail_smtp_host','email','Mail smtp host','错误的配置发送邮件会导致服务器超时','string','','smtp.qq.com','','','',''),(13,'mail_smtp_port','email','Mail smtp port','(不加密默认25,SSL默认465,TLS默认587)','string','','465','','','',''),(14,'mail_smtp_user','email','Mail smtp user','（填写完整用户名）','string','','10000','','','',''),(15,'mail_smtp_pass','email','Mail smtp password','（填写您的密码或授权码）','string','','password','','','',''),(16,'mail_verify_type','email','Mail vertify type','（SMTP验证方式[推荐SSL]）','select','','2','[\"无\",\"TLS\",\"SSL\"]','','',''),(17,'mail_from','email','Mail from','','string','','10000@qq.com','','','',''),(18,'attachmentcategory','dictionary','Attachment category','','array','','{\"category1\":\"分类一\",\"category2\":\"分类二\",\"custom\":\"自定义\"}','','','',NULL),(19,'logo','basic','LOGO','','image','','/assets/images/logo.png','','','','{\"table\":\"\",\"conditions\":\"\",\"key\":\"\",\"value\":\"\"}'),(20,'login_bg','basic','登录背景','','image','','/assets/images/login-bg.jpg','','','','{\"table\":\"\",\"conditions\":\"\",\"key\":\"\",\"value\":\"\"}');
/*!40000 ALTER TABLE `fa_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_ems`
--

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

--
-- Dumping data for table `fa_ems`
--

LOCK TABLES `fa_ems` WRITE;
/*!40000 ALTER TABLE `fa_ems` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_ems` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_platform`
--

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
  `wxapp_AppId` varchar(255) DEFAULT NULL COMMENT '小程序AppId',
  `wxapp_AppSecret` varchar(255) DEFAULT NULL COMMENT '小程序AppSecret',
  `wxapp_mch_id` varchar(100) DEFAULT NULL COMMENT '小程序商户号',
  `wxapp_paykey` varchar(255) DEFAULT NULL COMMENT '小程序支付秘钥',
  `wxapp_cert` varchar(255) DEFAULT NULL COMMENT '小程序支付证书',
  `wxapp_certkey` varchar(255) DEFAULT NULL COMMENT '小程序支付证书秘钥',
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_platform`
--

LOCK TABLES `fa_platform` WRITE;
/*!40000 ALTER TABLE `fa_platform` DISABLE KEYS */;
INSERT INTO `fa_platform` VALUES (1,'百变分销','1,2,3,4','','','','','','','','','1610640813','','','',0,'','1698263572','','','','','','','','','1','','',1733757813,'','',1731645451,'','',1733757813,0);
/*!40000 ALTER TABLE `fa_platform` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_renewlog`
--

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_renewlog`
--

LOCK TABLES `fa_renewlog` WRITE;
/*!40000 ALTER TABLE `fa_renewlog` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_renewlog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_sms`
--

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

--
-- Dumping data for table `fa_sms`
--

LOCK TABLES `fa_sms` WRITE;
/*!40000 ALTER TABLE `fa_sms` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_sms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_test`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='测试表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_test`
--

LOCK TABLES `fa_test` WRITE;
/*!40000 ALTER TABLE `fa_test` DISABLE KEYS */;
INSERT INTO `fa_test` VALUES (1,1,1,12,'12,13','互联网,计算机','monday','hot,index','male','music,reading','我是一篇测试文章','<p>我是测试内容</p>','/assets/img/avatar.png','/assets/img/avatar.png,/assets/img/qrcode.png','/assets/img/avatar.png','关键字','我是一篇测试文章描述，内容过多时将自动隐藏','广西壮族自治区/百色市/平果县','{\"a\":\"1\",\"b\":\"2\"}','[{\"title\":\"标题一\",\"intro\":\"介绍一\",\"author\":\"小明\",\"age\":\"21\"}]',0.00,0,'2020-10-01 00:00:00 - 2021-10-31 23:59:59','2017-07-10','2017-07-10 18:24:45',2017,'18:24:45',1491635035,1491635035,1491635035,NULL,0,1,'normal','1');
/*!40000 ALTER TABLE `fa_test` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COMMENT='会员表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_user`
--

LOCK TABLES `fa_user` WRITE;
/*!40000 ALTER TABLE `fa_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user_group`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='会员组表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_user_group`
--

LOCK TABLES `fa_user_group` WRITE;
/*!40000 ALTER TABLE `fa_user_group` DISABLE KEYS */;
INSERT INTO `fa_user_group` VALUES (1,'默认组','1,2,3,4,5,6,7,8,9,10,11,12',1491635035,1491635035,'normal');
/*!40000 ALTER TABLE `fa_user_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user_money_log`
--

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

--
-- Dumping data for table `fa_user_money_log`
--

LOCK TABLES `fa_user_money_log` WRITE;
/*!40000 ALTER TABLE `fa_user_money_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_user_money_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user_rule`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COMMENT='会员规则表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fa_user_rule`
--

LOCK TABLES `fa_user_rule` WRITE;
/*!40000 ALTER TABLE `fa_user_rule` DISABLE KEYS */;
INSERT INTO `fa_user_rule` VALUES (1,0,'index','Frontend','',1,1491635035,1491635035,1,'normal'),(2,0,'api','API Interface','',1,1491635035,1491635035,2,'normal'),(3,1,'user','User Module','',1,1491635035,1491635035,12,'normal'),(4,2,'user','User Module','',1,1491635035,1491635035,11,'normal'),(5,3,'index/user/login','Login','',0,1491635035,1491635035,5,'normal'),(6,3,'index/user/register','Register','',0,1491635035,1491635035,7,'normal'),(7,3,'index/user/index','User Center','',0,1491635035,1491635035,9,'normal'),(8,3,'index/user/profile','Profile','',0,1491635035,1491635035,4,'normal'),(9,4,'api/user/login','Login','',0,1491635035,1491635035,6,'normal'),(10,4,'api/user/register','Register','',0,1491635035,1491635035,8,'normal'),(11,4,'api/user/index','User Center','',0,1491635035,1491635035,10,'normal'),(12,4,'api/user/profile','Profile','',0,1491635035,1491635035,3,'normal');
/*!40000 ALTER TABLE `fa_user_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user_score_log`
--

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

--
-- Dumping data for table `fa_user_score_log`
--

LOCK TABLES `fa_user_score_log` WRITE;
/*!40000 ALTER TABLE `fa_user_score_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_user_score_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_user_token`
--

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

--
-- Dumping data for table `fa_user_token`
--

LOCK TABLES `fa_user_token` WRITE;
/*!40000 ALTER TABLE `fa_user_token` DISABLE KEYS */;
INSERT INTO `fa_user_token` VALUES ('00c90989583ce24b29952c58f4b671606091429d',14,1745764174,1748356174),('02c8699a2dbb1323e8c5308fb438331968659b1a',19,1745749688,1748341688),('0370f92d722c746ac1e0277b3ea770b0ca602ff8',38,1745510312,1748102312),('054340b009a11c5e747b535eeb573bcc323f378d',27,1746784505,1749376505),('0962221c166ee800c79c736197c31ee31f4b1097',40,1746717509,1749309509),('09cab21a3b071cbe5a4ff074e1cf55fe39c53c72',27,1745514545,1748106545),('0a7771dcec28eafa51de1eef786615cb351c1f77',27,1745832363,1748424363),('1140ad4cf07689f9b302337b24544d795ae5de11',49,1745827049,1748419049),('11d86e3915e11a550ed43cdcace03803f8e37194',27,1745830882,1748422882),('1261647ae89d49194fae57270620809a44622475',44,1745756631,1748348631),('148575d2d144dcf66b02e2937c8c0f1a053c0b23',27,1747909470,1750501470),('1a9ec8071e5b2fdf53a5aa554d54c7f7122bd962',27,1745768470,1748360470),('1aa253ec21098b90ef1b97df52ea29e4f3a3e8f6',11,1745757432,1748349432),('1bb3f19739f05b5bb7ec3f531eb327b00ae75350',27,1745830304,1748422304),('1dceb8a3b6e6bb15dca76f99999d3a62f2a5cf37',11,1745494845,1748086845),('26bbe2a13581f49c4601ec0f154099b56295de9e',27,1745830866,1748422866),('2885356b2ff9e52efa236813bd2f11c2920e71e8',2,1745830657,1748422657),('2ad4ee1fd93fa5cc1241c5a30a3d17d076cf3304',54,1745827705,1748419705),('2b76e6733358457f14a8959615c9045fdfcb0bb7',52,1745827607,1748419607),('2bda198f9678d4baaccc6bb04f32bcc1b79ed14e',51,1745827555,1748419555),('2f39e58c89c0a4b931de1867198bd84d7843b995',14,1747644482,1750236482),('366a30481db798368abbf6e24e429497d95f417d',14,1745764166,1748356166),('376a87d4e832d8b8f8a7a1e39ffc71eb55ed5d01',11,1745939043,1748531043),('4222096d9f56f6457703997ab9295725bae1d0a0',48,1745827019,1748419019),('443f08e52069e0ec8e7a0d20a7003d4bc0bdfa01',27,1746695400,1749287400),('44cc272453657140f20031796fe882b84d0bd2e9',11,1746891581,1749483581),('46249184b53c6660d421e19fb5baf510b2be8ffc',27,1745830943,1748422943),('466b3652073f9391a2a424d1d509ec816a98f6b5',14,1745941076,1748533076),('49814ae43db022d1ffed697f2677c8bf288a1563',27,1745838030,1748430030),('519d577488f6945cbc0733fa9f76f674e58f6753',14,1745941025,1748533025),('530dcdd02a552c505367806a29904a396573150b',11,1746790310,1749382310),('58b5203888d9ebe20d723fedcba39ecd0b11b480',27,1745830968,1748422968),('5b5d3dbd7a457ef703a001b45e9063b42b9dca5e',11,1746696450,1749288450),('5b969fdd3c2c854bb50ae4267e3c78a2dd34f033',58,1745828290,1748420290),('5dcafb0c925201d5b2fa49bcf30747e9fc2b8423',27,1745829244,1748421244),('5e7afa49460db3a3e53e3da3e80f76dc303fbefe',27,1745829271,1748421271),('5ea81dad3494fc10bff0ed0868db386054f833af',27,1747986202,1750578202),('62d4fe5507d370bcacfa6128e0da102436f70e1b',2,1746718372,1749310372),('63e3c2f66de08281c4b6a12b528e3f50d56a5747',11,1748073354,1750665354),('645500cd04502035f73861dc63343928c8a7c108',14,1746697650,1749289650),('677b25cc51ecf2a6cf28f434ee3b4377f41d3c62',42,1745512404,1748104404),('69410a3555a15d41d52a4a74efdf99fd7a52165c',27,1745512253,1748104253),('6d06861126cc3c23007034bf6be999433eea1e51',11,1746789682,1749381682),('6ef66bf3f56b01258f2f6015490d71af587c5402',14,1745941053,1748533053),('7141149455c1264321505358150934de1c487e71',11,1745832385,1748424385),('74886be9655344a15aba482890f4dd36b9b6b0b4',53,1745827649,1748419649),('77ad3c6a785584dfc6d8ff38262f779dd81f797e',27,1745512348,1748104348),('78c3805066ba67890390af520595cf2339b7f4eb',27,1748076983,1750668983),('798f9520f6ed5b1e9a8b00b8fbe95403442d0bbe',27,1745512318,1748104318),('79f0436437e6fa68c75f246a81b66e5022c94713',27,1745940223,1748532223),('7b9f7a7cf39f9a4714f49f2a2b184d97e9a15757',10,1748011864,1750603864),('7d614290f8cd5429500868b2974e84a263e27346',11,1745940755,1748532755),('7e3f6ba9de2e3f6a4fdf8defcdf0eecef66dde56',14,1746697674,1749289674),('7f5d1339c21eb956150853242e59c4d247ee5ea4',27,1745829821,1748421821),('801e2a921bffee00b31fd3aed34e19f75b317f84',14,1748010740,1750602740),('827f0c0d0cddda46164cffd6c90b94342ba1164a',27,1748076079,1750668079),('857c24a2841741a888bf3a6793bc39b764074fe0',47,1745826954,1748418954),('85f7b004b86bd5744366bbe960a976b3767eb559',27,1745768477,1748360477),('888488cd3486d1c681fa059a8d3473173b501f4a',40,1746717323,1749309323),('89551c0d9d6f872d625ec8f300a7870181a5376d',11,1748072162,1750664162),('8a0a2b1e268b20faa54e2c83015dd01187d74da0',59,1745828399,1748420399),('8b566256e204c0b40291b61d781a069b68caa1d4',27,1747400896,1749992896),('8d418d320dd585fad186c10a684cf5fae89b60c4',14,1745941033,1748533033),('8d4236601dc61009ef49868393ba0cf2017fe5be',11,1745493075,1748085075),('94f7cea48a6e7dd698bf82b7c5db97bb56b7a7f6',39,1745510433,1748102433),('950400d24e9cf5f3e67e9f48185b43d687caf438',19,1745939108,1748531108),('96306462c5cfa6bcaf2349a15a8331010c3f93f5',62,1745830973,1748422973),('98d83addab4fc7f55f9b4c3888739033d71ec60a',27,1745830888,1748422888),('99283ca32b3eeb1a401fc18e66acb15f1675c8b8',27,1745837921,1748429921),('9b258b68ae4ad998770488b615d26560274d33d5',11,1745829039,1748421039),('9c47c3f4d35dc5b305d0602f75f91768414e7a47',41,1745510619,1748102619),('9d407fd3a7636b893ea109c9d5bfc861b29b2323',32,1745778057,1748370057),('9e8ad7a19db01c8e1a768d8c31bda200c92d770a',57,1745828229,1748420229),('a1c1febe704f78072dd3ad8af8e18c350201248e',14,1746697616,1749289616),('a6ad47b2b8dbb905f2d3557644a3b9681de9385a',60,1745828460,1748420460),('abb719be088aea274dd646117d879da554b0f79b',11,1746789665,1749381665),('ad6924b72ef31ef4e2e7d9bcc8d76eecbbe3813d',27,1745838005,1748430005),('afd83c3a6d66081351c6a202dc8e310a526191f2',27,1745829803,1748421803),('b24f386a40b13e168694fc0ae7eb0477c1f3a8d0',40,1745510537,1748102537),('b28be1d32f3cbf66a258b41c642fdc0621fad82c',14,1746697691,1749289691),('b4693eb01d2f8b1f3001f51bd64ef04fd1ddc27d',11,1746790179,1749382179),('b524b4005c480b0faacca7d3225a7d4034215c37',27,1745830911,1748422911),('b96fa6946b930ba10b16dc04ca9f53543dbcfda2',55,1745828165,1748420165),('b9e0d8a1f36d8bd3879fdea720ca7c3eb0bbcc6e',24,1746717389,1749309389),('b9ff2186ff2980620dc8eabecf2ee8e3d1cb0366',21,1746717405,1749309405),('bd13989b466a9f76ffa184469ead18d8d954dcc9',27,1745514559,1748106559),('bd266ce756f56ae2876b1fd75fd38767ee4cb15d',24,1746717391,1749309391),('c076470b2fe933177a565f3394a35813d1715295',27,1747401299,1749993299),('c0a1055ed1fc17821e2f68806cc27c273abc564e',50,1745827517,1748419517),('c67c4199ede98f9257cfcc5e2b295107e0231c5d',27,1745837936,1748429936),('c68c3d9f17634d420af651d9c2d4f6bf35c4f2e0',11,1745513331,1748105331),('cdfdaeeb93baa69ec018b2f2574b219a42e649a8',56,1745828190,1748420190),('d19a6ab9d47389323d562342efab307297c6180c',27,1746783576,1749375576),('d2115e87621b90e81eb7e9025c616e59dcc5283c',11,1746882262,1749474262),('d8d0cf55d06bce175c5576bdcb7598d60779317d',27,1747401300,1749993300),('dde20f8e6cb229a086ec9a5cc2cfd79680994971',5,1745513240,1748105240),('e6cdff5fb4448a6c809f9e7f76be000e0f4cf03f',27,1745830952,1748422952),('ead8e11e0ba92e08b281cb2b92398c221f16db69',46,1745826786,1748418786),('ef5186f2c9680ad007672e610b822c98e06faad0',11,1746788241,1749380241),('f231e67824ba58c091f4785ba76929d146051232',37,1745510002,1748102002),('f422de208ee7f5e8ec76f905b95fb202618e309d',27,1746891558,1749483558),('f4eda750d5ab3aae28891ae20dd3ab370464cb61',14,1745662190,1748254190),('f912c592e98c107dc8d667c412106e9d7a395b3d',14,1745764149,1748356149),('f9b3e55746ce4384efb36c030e9d7c3422c4857e',43,1745766549,1748358549),('fb4857f660704cb96e3a5054bb8ca51c129de4d4',27,1745829212,1748421212),('fe88e572fdfab12178e372f0568ea4e4776958f6',14,1745764116,1748356116);
/*!40000 ALTER TABLE `fa_user_token` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fa_version`
--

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

--
-- Dumping data for table `fa_version`
--

LOCK TABLES `fa_version` WRITE;
/*!40000 ALTER TABLE `fa_version` DISABLE KEYS */;
/*!40000 ALTER TABLE `fa_version` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'test07_wannengfe'
--

--
-- Dumping routines for database 'test07_wannengfe'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-05-24 17:26:51
