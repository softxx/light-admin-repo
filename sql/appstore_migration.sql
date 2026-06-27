SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `light_appstore_app` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(30) NOT NULL DEFAULT 'default' COMMENT '旧软件源分类',
  `name` varchar(60) NOT NULL DEFAULT '' COMMENT '应用名称',
  `version` varchar(50) NOT NULL DEFAULT '' COMMENT '版本号',
  `icon_url` varchar(500) NOT NULL DEFAULT '' COMMENT '图标地址',
  `description` varchar(1000) NOT NULL DEFAULT '' COMMENT '软件说明',
  `download_url` varchar(1000) NOT NULL DEFAULT '' COMMENT '安装包地址',
  `is_lanzou` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '是否蓝奏云链接',
  `tint_color` varchar(30) NOT NULL DEFAULT '' COMMENT '按钮颜色',
  `file_size` varchar(50) NOT NULL DEFAULT '' COMMENT '文件大小',
  `is_paid` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '是否付费解锁',
  `remark` varchar(255) NOT NULL DEFAULT '' COMMENT '备注',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '状态 1启用 2禁用',
  `download_count` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '下载次数',
  `download_count_day` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT '下载计数日期',
  `version_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '版本更新时间',
  `create_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_status_sort` (`status`,`sort`,`id`) USING BTREE,
  KEY `idx_category` (`category`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源应用表';

CREATE TABLE IF NOT EXISTS `light_appstore_card` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(128) NOT NULL COMMENT '卡密',
  `udid` varchar(128) NOT NULL DEFAULT '' COMMENT '绑定设备码',
  `status` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '0未激活 1已激活',
  `card_type` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '1月卡 2季卡 3年卡',
  `add_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '生成时间',
  `use_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '使用时间',
  `end_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '到期时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_code` (`code`) USING BTREE,
  KEY `idx_udid_status_end` (`udid`,`status`,`end_time`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源卡密表';

CREATE TABLE IF NOT EXISTS `light_appstore_card_batch` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `prefix` varchar(50) NOT NULL DEFAULT '' COMMENT '生成前缀',
  `card_type` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '卡密类型',
  `count` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '生成数量',
  `codes` text NULL COMMENT '本批次卡密',
  `create_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '生成时间',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源卡密批次表';

CREATE TABLE IF NOT EXISTS `light_appstore_blacklist` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `udid` varchar(128) NOT NULL DEFAULT '' COMMENT '设备码',
  `remark` varchar(255) NOT NULL DEFAULT '' COMMENT '备注',
  `add_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '添加时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_udid` (`udid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源 UDID 黑名单';

CREATE TABLE IF NOT EXISTS `light_appstore_monitor` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `udid` varchar(128) NOT NULL DEFAULT '' COMMENT '设备码',
  `identity` varchar(30) NOT NULL DEFAULT '' COMMENT '身份',
  `count` int(11) unsigned NOT NULL DEFAULT '1' COMMENT '异常请求次数',
  `add_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '首次记录时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_udid` (`udid`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源异常监控';

CREATE TABLE IF NOT EXISTS `light_appstore_setting` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '配置键',
  `title` varchar(100) NOT NULL DEFAULT '' COMMENT '配置标题',
  `type` varchar(30) NOT NULL DEFAULT 'string' COMMENT '配置类型',
  `value` text NULL COMMENT '配置值',
  `tip` varchar(255) NOT NULL DEFAULT '' COMMENT '提示',
  `create_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `uk_name` (`name`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC COMMENT='软件源配置表';

INSERT INTO `light_appstore_app`
(`id`,`category`,`name`,`version`,`icon_url`,`description`,`download_url`,`is_lanzou`,`tint_color`,`file_size`,`is_paid`,`remark`,`sort`,`status`,`download_count`,`download_count_day`,`version_time`,`create_time`,`update_time`)
VALUES
(1,'default','QQ','8.5.5','https://qnq.nuosike.cn/uploads/20210117/09ab978a31d1ecdc32980daa822acf57.png','QQ_8.5.5砸壳\\n修改ID末尾数字1可实现无限多开','https://ipawj.nuosike.cn/qnq/8.5.5_QQ.ipa',0,'','123973140.48',1,'',151,1,0,0,1611481580,1610886671,1611481580),
(2,'default','微信','7.0.21','https://qnq.nuosike.cn/uploads/20210117/4eb604235ed20d4869246607a79f5c95.png','微信_7.0.21砸壳\\n多开自己修改id','https://ipawj.nuosike.cn/qnq/7.0.21_微信.ipa',0,'','137982115.84',0,'',153,1,0,0,1611481584,1610888372,1611481584)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `version` = VALUES(`version`),
  `icon_url` = VALUES(`icon_url`),
  `description` = VALUES(`description`),
  `download_url` = VALUES(`download_url`),
  `is_paid` = VALUES(`is_paid`),
  `sort` = VALUES(`sort`),
  `status` = VALUES(`status`),
  `update_time` = VALUES(`update_time`);

INSERT INTO `light_appstore_card`
(`id`,`code`,`udid`,`status`,`add_time`,`use_time`,`end_time`,`card_type`)
VALUES
(1,'2242FA678706CE','',0,1611391487,0,0,1),
(2,'226C253AFABBBA','',0,1611391487,0,0,1)
ON DUPLICATE KEY UPDATE
  `code` = VALUES(`code`),
  `card_type` = VALUES(`card_type`);

INSERT INTO `light_appstore_card_batch`
(`id`,`prefix`,`card_type`,`count`,`codes`,`create_time`)
VALUES
(1,'',1,2,'2242FA678706CE\n226C253AFABBBA',1611391487)
ON DUPLICATE KEY UPDATE
  `codes` = VALUES(`codes`),
  `count` = VALUES(`count`);

INSERT INTO `light_appstore_monitor`
(`id`,`udid`,`identity`,`count`,`add_time`)
VALUES
(6,'00008030-001E78490133802E','添加者',1,1652351345),
(7,'00008110-001229DE2E82802E','破解者',1,1652351345)
ON DUPLICATE KEY UPDATE
  `identity` = VALUES(`identity`),
  `count` = VALUES(`count`);

INSERT INTO `light_appstore_setting`
(`id`,`name`,`title`,`type`,`value`,`tip`,`create_time`,`update_time`)
VALUES
(1,'name','软件源名称','string','全能签源','',1611391487,1611391487),
(2,'message','软件源公告','text','软件来源：填写软件源地址\r\n解锁发卡地址：填写用户购买卡密的发卡地址\r\n解锁接口地址：如用本源生成卡密，则解锁接口地址就填写源地址\r\n例如：https://qnq.nuosike.cn/appstore\r\n源识别标符：随意填写，也可填写源地址','',1611391487,1611391487),
(3,'identifier','源识别标符','string','','',1611391487,1611391487),
(4,'sourceURL','软件来源','string','http://old.nuosike.com/appstore','',1611391487,1611391487),
(5,'sourceicon','源图标','string','https://app.nk8686.com/uploads/20200920/110fa335493e1bb6d157a954952c0a69.png','',1611391487,1611391487),
(6,'payURL','解锁发卡地址','string','','',1611391487,1611391487),
(7,'unlockURL','解锁接口地址','string','','',1611391487,1611391487),
(8,'opencry','软件源加密','switch','0','保留旧配置，当前默认不依赖外部加密接口',1611391487,1611391487),
(9,'openblack','自动拉黑添加者','switch','0','',1611391487,1611391487),
(10,'openblack2','自动拉黑破解者','switch','0','',1611391487,1611391487)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `type` = VALUES(`type`),
  `value` = VALUES(`value`),
  `tip` = VALUES(`tip`),
  `update_time` = VALUES(`update_time`);

INSERT IGNORE INTO `light_dict`
(`id`,`type`,`name`,`value`,`sort`,`note`,`color`,`widget_type`,`is_delete`,`status`)
VALUES
(600,'dict_type','软件分类','appstore_category',8,'','','',0,1),
(601,'appstore_category','默认','default',1,'','','tag',0,1),
(602,'appstore_category','应用','1',2,'','','tag',0,1),
(603,'appstore_category','游戏','2',3,'','','tag',0,1),
(604,'appstore_category','影音','3',4,'','','tag',0,1),
(605,'appstore_category','工具','4',5,'','','tag',0,1),
(606,'appstore_category','插件','5',6,'','','tag',0,1),
(607,'dict_type','卡密类型','appstore_card_type',8,'','','',0,1),
(608,'appstore_card_type','月卡','1',1,'','','tag',0,1),
(609,'appstore_card_type','季卡','2',2,'','','tag',0,1),
(610,'appstore_card_type','年卡','3',3,'','','tag',0,1);

INSERT INTO `light_menu`
(`id`,`pid`,`path`,`component`,`hidden`,`title`,`icon`,`rules`,`sort`,`type`,`hide_children`,`active_key`,`open_type`,`link_url`)
VALUES
(300,0,'appstore','Layout',0,'软件源管理','appstore-outlined','',4,0,0,'',0,''),
(301,300,'app','appstore/app/index',0,'软件列表','appstore-outlined','',1,1,0,'',0,''),
(302,300,'card','appstore/card/index',0,'卡密管理','key-outlined','',2,1,0,'',0,''),
(303,300,'blacklist','appstore/blacklist/index',0,'黑名单','stop-outlined','',3,1,0,'',0,''),
(304,300,'monitor','appstore/monitor/index',0,'异常监控','monitor-outlined','',4,1,0,'',0,''),
(305,300,'setting','appstore/setting/index',0,'软件源配置','setting-outlined','',5,1,0,'',0,''),
(306,301,'','',0,'查看软件','', 'appstore:app:index',1,2,0,'',0,''),
(307,301,'','',0,'新增软件','', 'appstore:app:save',2,2,0,'',0,''),
(308,301,'','',0,'更新软件','', 'appstore:app:update',3,2,0,'',0,''),
(309,301,'','',0,'删除软件','', 'appstore:app:delete',4,2,0,'',0,''),
(310,301,'','',0,'修改软件状态','', 'appstore:app:changestatus',5,2,0,'',0,''),
(311,302,'','',0,'查看卡密','', 'appstore:card:index',1,2,0,'',0,''),
(312,302,'','',0,'生成卡密','', 'appstore:card:generate',2,2,0,'',0,''),
(313,302,'','',0,'更新卡密','', 'appstore:card:update',3,2,0,'',0,''),
(314,302,'','',0,'删除卡密','', 'appstore:card:delete',4,2,0,'',0,''),
(315,303,'','',0,'查看黑名单','', 'appstore:blacklist:index',1,2,0,'',0,''),
(316,303,'','',0,'新增黑名单','', 'appstore:blacklist:save',2,2,0,'',0,''),
(317,303,'','',0,'更新黑名单','', 'appstore:blacklist:update',3,2,0,'',0,''),
(318,303,'','',0,'删除黑名单','', 'appstore:blacklist:delete',4,2,0,'',0,''),
(319,304,'','',0,'查看监控','', 'appstore:monitor:index',1,2,0,'',0,''),
(320,304,'','',0,'监控转黑名单','', 'appstore:monitor:toblacklist',2,2,0,'',0,''),
(321,304,'','',0,'删除监控','', 'appstore:monitor:delete',3,2,0,'',0,''),
(322,305,'','',0,'查看配置','', 'appstore:setting:index',1,2,0,'',0,''),
(323,305,'','',0,'保存配置','', 'appstore:setting:update',2,2,0,'',0,'')
ON DUPLICATE KEY UPDATE
  `pid` = VALUES(`pid`),
  `path` = VALUES(`path`),
  `component` = VALUES(`component`),
  `hidden` = VALUES(`hidden`),
  `title` = VALUES(`title`),
  `icon` = VALUES(`icon`),
  `rules` = VALUES(`rules`),
  `sort` = VALUES(`sort`),
  `type` = VALUES(`type`),
  `open_type` = VALUES(`open_type`);

INSERT IGNORE INTO `light_auth_access` (`user_id`, `menu_id`)
SELECT 1, `id` FROM `light_menu` WHERE `id` BETWEEN 300 AND 323;

SET FOREIGN_KEY_CHECKS = 1;
