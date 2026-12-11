# Aidll Matrix 部署与运维

本文档说明从源码部署 Aidll Matrix 的完整流程，以及日常运维注意事项。

---

## 1. 服务器要求

### 1.1 操作系统

- CentOS 7+ / Rocky Linux 8+
- Ubuntu 20.04+
- Debian 10+

### 1.2 软件

| 软件 | 版本 |
| --- | --- |
| Nginx | 1.18+ |
| PHP | 7.2 / 7.3 / 7.4 |
| MySQL | 5.7 / 8.0 |
| Redis | 可选 |
| Composer | 可选（vendor 已包含） |

### 1.3 PHP 扩展

```text
pdo_mysql
mbstring
curl
openssl
bcmath
gd
fileinfo
zip
json
xml
```

生产环境建议安装：

```text
opcache
redis
```

### 1.4 目录规划

```text
/www/wwwroot/Aidll-Matrix/          # 代码
/www/wwwroot/Aidll-Matrix/public/   # Web 根目录
/www/backup/                        # 数据库与上传备份
```

---

## 2. 部署步骤

### 2.1 拉取代码

```bash
cd /www/wwwroot
git clone https://github.com/wd5261610/Aidll-Matrix.git
cd Aidll-Matrix
```

### 2.2 配置环境变量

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
password = 强密码
hostport = 3306
prefix = fa_
charset = utf8mb4

[token]
key = 随机32位以上字符串
```

生成 Token Key：

```bash
openssl rand -hex 32
```

### 2.3 创建数据库

```bash
mysql -u root -p
```

```sql
CREATE DATABASE aidll_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'aidll_cn'@'127.0.0.1' IDENTIFIED BY '强密码';
GRANT ALL PRIVILEGES ON aidll_cn.* TO 'aidll_cn'@'127.0.0.1';
FLUSH PRIVILEGES;
```

导入结构：

```bash
mysql -u aidll_cn -p aidll_cn < database/schema.sql
```

### 2.4 目录权限

假设 PHP-FPM 运行用户为 `www`：

```bash
chown -R www:www /www/wwwroot/Aidll-Matrix
chmod -R 755 /www/wwwroot/Aidll-Matrix
chown -R www:www runtime public/uploads public/data
chmod -R 775 runtime public/uploads public/data
```

禁止上传目录执行 PHP（Nginx 配置中已包含）。

### 2.5 配置 Nginx

复制示例：

```bash
cp docs/nginx.conf.example /etc/nginx/conf.d/aidll-matrix.conf
```

修改：

- `server_name`
- `root`
- `fastcgi_pass`（PHP-FPM socket 或 127.0.0.1:9000）
- SSL 证书路径

检查并重载：

```bash
nginx -t
nginx -s reload
```

### 2.6 配置 PHP-FPM

确保 `php.ini` 中：

```ini
date.timezone = Asia/Shanghai
upload_max_filesize = 300M
post_max_size = 300M
max_execution_time = 300
memory_limit = 512M
```

重启 PHP-FPM。

### 2.7 访问安装

- 后台：`https://your-domain.com/admin`
- 交易所：`https://your-domain.com/exchange/`

后台账号在 `fa_admin` 表中。首次部署后立即修改默认密码。

> 仓库已包含 `application/admin/command/Install/install.lock`，不会自动进入 FastAdmin 安装器。数据库结构通过 `database/schema.sql` 手动导入。

### 2.8 配置交易所

后台进入交易所管理：

1. 配置交易所名称、计价货币；
2. 开启支付渠道，设置兑换比例；
3. 设置买入/转出手续费；
4. 设置杠杆开关、倍数、保证金范围、费率、维持保证金率；
5. 设置 `cron_key`；
6. 保存并清除缓存。

---

## 3. 定时任务

### 3.1 交易所结算

```cron
* * * * * curl -s "https://your-domain.com/api/exchange/index/cron?i=1&key=你的cron_key" >/dev/null 2>&1
```

### 3.2 队列（可选）

```cron
* * * * * cd /www/wwwroot/Aidll-Matrix && /usr/bin/php think queue:work --queue default --tries 3 --timeout 60 >/dev/null 2>&1
```

### 3.3 日志清理（可选）

```cron
0 3 * * * find /www/wwwroot/Aidll-Matrix/runtime/log -type f -mtime +30 -delete
```

---

## 4. 缓存与配置

### 4.1 清缓存

```bash
rm -rf runtime/cache/* runtime/temp/*
```

后台也可执行“系统 → 清除缓存”。

### 4.2 配置生效顺序

1. `.env` 环境变量；
2. `application/config.php`；
3. `application/extra/*.php`；
4. 后台数据库配置。

修改 `.env` 后建议重启 PHP-FPM 或清缓存。

---

## 5. 备份

### 5.1 数据库

```bash
mysqldump -u aidll_cn -p --single-transaction --routines --triggers aidll_cn | gzip > /www/backup/aidll_cn_$(date +%F_%H%M).sql.gz
```

### 5.2 上传文件

```bash
tar -czf /www/backup/uploads_$(date +%F_%H%M).tar.gz -C /www/wwwroot/Aidll-Matrix/public uploads
```

### 5.3 小程序

```bash
tar -czf /www/backup/wxapp_$(date +%F_%H%M).tar.gz -C /www/wwwroot/Aidll-Matrix/public/wxapp .
```

### 5.4 建议保留

- 最近 7 天每日备份；
- 最近 4 周每周备份；
- 最近 6 个月每月备份；
- 备份文件存放在 Web 根目录之外。

---

## 6. 升级与回滚

### 6.1 升级

```bash
cd /www/wwwroot/Aidll-Matrix
git pull origin main
# 如有数据库变更，先备份再执行
mysql -u aidll_cn -p aidll_cn < database/schema.sql
rm -rf runtime/cache/* runtime/temp/*
```

### 6.2 回滚

```bash
git log --oneline -5
git checkout <上一个稳定版本>
rm -rf runtime/cache/* runtime/temp/*
```

### 6.3 注意

- 不要覆盖 `.env`；
- 不要删除 `public/uploads`；
- 数据库结构变更前必须备份；
- 升级交易所模块前先停止或错峰结算。

---

## 7. 常见问题

### 7.1 后台 404

- 检查 Nginx `root` 是否指向 `public`；
- 检查 `try_files` 是否配置；
- 检查 `.htaccess` / rewrite；
- 检查 `runtime` 权限。

### 7.2 登录后 Token 无效

- 检查 `.env` 中 `token.key` 是否变更；
- 变更 Token Key 会导致旧 Token 全部失效，需要重新登录；
- 检查 `fa_user_token` 表。

### 7.3 交易所价格不动

- 检查 H5 是否调用 `tick`；
- 检查市场表 `tick_at`；
- 检查价格浮动配置；
- 检查 `runtime/log`。

### 7.4 强平不触发

- 检查 `liquidation_status=1`；
- 检查 `leverage_status=1`；
- 检查 `cron` 是否执行；
- 检查持仓 `liquidation_price`；
- 检查市场价是否真的触及强平价。

### 7.5 支付扣款失败

- 检查支付渠道开关；
- 检查用户对应资产余额；
- 检查兑换比例；
- 查看 `fa_bbfx_money_log` 与 `runtime/log`。

### 7.6 上传失败

- 检查 `public/uploads` 权限；
- 检查 PHP `upload_max_filesize` / `post_max_size`；
- 检查 Nginx `client_max_body_size`；
- 检查上传目录是否禁止执行 PHP。

---

## 8. 安全检查清单

- [ ] `.env` 不在 Web 根目录且未被提交；
- [ ] 数据库密码、Token Key 已更换；
- [ ] 后台管理员密码已修改；
- [ ] 后台限制 IP 访问；
- [ ] 全站 HTTPS；
- [ ] `app.debug=false`；
- [ ] 上传目录禁止执行 PHP；
- [ ] 支付证书在 Web 根目录之外；
- [ ] 数据库与上传定期备份；
- [ ] 公开仓库无生产密钥、用户数据和合同。
