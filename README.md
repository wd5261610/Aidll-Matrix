# Aidll Matrix

> **Aidll Aggregation Platform** · Multi-plugin business source code built on FastAdmin / ThinkPHP 5.0.
>
> Mall, distribution, queue-reward, cloud warehouse, group buying, lottery, task, store, merchant, content, digital human and exchange modules all run on one admin panel and one unified user system.

![PHP](https://img.shields.io/badge/PHP-7.2%2B-777bb4)
![ThinkPHP](https://img.shields.io/badge/ThinkPHP-5.0.25-1f9d55)
![FastAdmin](https://img.shields.io/badge/FastAdmin-1.x-2f6fed)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479a1)
![License](https://img.shields.io/badge/License-Apache--2.0-blue)

**GitHub repository**: <https://github.com/wd5261610/Aidll-Matrix>

**Languages**: English | [简体中文](README_zh-CN.md)

---

## 1. Project Overview

**Aidll Matrix** is a complete, production-grade business codebase. It uses FastAdmin as the admin foundation and ThinkPHP 5.0's multi-module structure, and ships more than 100 independently enableable `bbfxshop` business plugins covering e-commerce, social fission, offline stores, content operations and digital-asset trading.

The project is built on FastAdmin as the admin framework with a ThinkPHP 5.0 multi-module layout. It contains 100+ independently enableable `bbfxshop` plugins, mainly covering:

- **Mall and orders**: products, categories, reviews, card keys, orders, after-sales, logistics, e-waybills, printing;
- **Distribution and rewards**: chain 2+1 / 3+1, dual-track, 321, differential, same-level, dividend, queue, repurchase, cloud warehouse, capital pool;
- **Marketing and campaigns**: points mall, coupons, group buying, bargaining, flash sales, lottery, check-in, leaderboards, gifts;
- **Content and AI**: articles and videos, short videos, comments, share assets, AI Q&A, AI digital human, AI tongue diagnosis;
- **Multi-merchant and stores**: multi-merchant, merchant products, merchant withdrawals, stores, distributors, redemption;
- **Funds and payments**: recharge, withdrawal, financial statements, payment configuration, channel payment routing, capital pool;
- **Digital-asset exchange**: spot trading, four payment channels, quantitative DCA, leverage, take-profit/stop-loss, forced liquidation, K-line indicators.

The exchange is only one module. For the complete catalog of 100+ plugins and their capabilities, see [Plugin & Business Module Catalog](docs/PLUGINS.md).

> **Note**: This repository is a **sanitized source snapshot** intended for code archiving, secondary development and deployment reference. It contains no production user data, uploaded files, payment certificates, database business data or runtime caches.

---

## 2. Repository Scope and Sanitization

To avoid leaking user privacy and production secrets, this repository **excludes** the following:

| Excluded content | Reason |
| --- | --- |
| `public/uploads/` | User-uploaded images, videos and attachments |
| `public/data/` | Generated data such as avatars and QR codes |
| `public/contract/` | Contracts signed by users |
| `public/cert/` | Payment certificates and private keys |
| `runtime/` | Framework runtime caches, logs and compiled files |
| Production database data | Users, orders, funds, wallets and other business data |
| `public/*.sql` | Production database dumps |
| `extend/miniprogram-ci/` | Large third-party mini-program CI dependency |
| Historical versions of `public/wxapp/` | Only the latest mini-program source `2.2.2608071` is kept |
| `application/config-副本.php` | Duplicate configuration containing secrets |
| `public/ymgate.php` | Payment gateway proxy with hard-coded credentials |
| `public/pay*.txt`, `public/bb*.txt`, `public/td*.txt` | Temporary payment/debug files that may contain orders and IPs |
| `public/clip-*.php`, `public/clip-*.html` | Unknown redirect/iframe files |

Key configuration values in the repository have been replaced with placeholders:

- `application/database.php`: the database password defaults to empty and is injected via `.env`;
- `application/config.php`: the token encryption key is replaced with `CHANGE_ME_TOKEN_KEY`;
- `.env.sample`: provides a complete set of environment variable samples;
- Production domains, accounts and payment gateway credentials have been removed or replaced with placeholders such as `your-domain.com`.

> **Important**: This is a public repository. Before deployment you must change the database password, token key, admin password and payment channel secrets, and confirm that no production `.env` file has been committed to Git.

---

## 3. Feature Overview

The admin panel is organized by business domain: data overview, user management, product management, order management, distribution foundations, application management, page builder, permission management, mall configuration, statistics, finance, system information and store management. There are 600+ admin menu entries and action permissions in total. The following sections describe the features by domain.

### 3.1 Data Overview and Statistics

- **Data overview**: core operating metrics such as users, orders, sales, commissions, withdrawals and inventory;
- **Data screen**: visual dashboard with independent configuration;
- **Statistics**: bonus statistics, product statistics, order statistics, user statistics and profit statistics;
- **Financial summary**: statistics across balance, points, commission, repurchase fund, deposit and withdrawal dimensions;
- **Leaderboards**: user performance, team performance and dividend rankings.

### 3.2 Users and Membership

- **User list**: search, filter, edit, status management, import, export, template download and level refresh;
- **User assets**: balance, points, repurchase fund, contribution value, cloud warehouse inventory and membership cards;
- **Relationship chain**: referrer, upline, team, distribution tree, performance and team views;
- **Distributor identity**: assign distributor, remove identity, distribution review and distribution orders;
- **Membership system**: membership cards, purchase records, levels, check-in rewards and check-in records;
- **User services**: shipping addresses, withdrawal accounts, real-name verification, notifications, feedback and tickets.

### 3.3 Products and Orders

- **Product management**: product list, categories, reviews, favorites, specs/SKUs, inventory and card keys;
- **Order management**: order list, order details, remark editing, tracking number import, logistics lookup, receipt printing, order export and after-sales orders;
- **Fulfillment**: shipping templates, e-waybills, courier companies, printer management, print settings and shipping;
- **Promotional products**: flash sales, limited-time offers, group-buy products, bargain products, free group buying, rebate group buying, gifts and booking products;
- **Event registration**: event list, registration list and registration review.

### 3.4 Distribution and Reward Models

Distribution and rewards are the largest part of the system. Many models are implemented and can be enabled in any business combination:

| Category | Implemented features |
| --- | --- |
| Distribution foundations | Global settings, level settings, poster settings, distribution tree, distributor setup, distribution orders, performance/team views |
| Direct referral and team | Direct referral performance bonus, direct referral order bonus, direct referral team bonus, second-generation bonus, second-generation welfare bonus, order bonus, order referral bonus, sharing bonus, team building bonus, network mutual aid |
| Differential and same-level | Differential bonus, tiered differential, same-level bonus, stepped same-level bonus, inward-shrinking same-level bonus, repurchase same-level bonus, merged levels, surpassing bonus |
| Dividend system | Weighted dividend, dynamic weighted dividend, share-weighted dividend, performance-share dividend, dividend management bonus, project dividend, withdrawal dividend, static return, cumulative return bonus |
| Signature models | Chain 2+1, chain 3+1, dual-track, 321 model, new three-three replication, super selling, crazy selling, queue free-order, queue bonus, rebate group buying, free group buying, cloud warehouse, repurchase fund, repurchase order bonus, repurchase bonus, stored-value interest, deposit, capital pool, sales quota, exit multiple, model presets |
| Lottery and engagement | Wheel lottery, cash lottery, dynamic red packets, check-in rewards, task system, leaderboards, points rewards, points performance, distribution points |

### 3.5 Applications and Marketing Tools

- **Points mall**: basic settings, product management, product categories and redemption records;
- **Coupons**: coupon settings, coupon management, manual issuance, issuance configuration and user coupons;
- **Content operations**: article list, video list, category list, short videos, comment list, share assets and asset categories;
- **Engagement tools**: campaign pop-ups, campaign landing pages, custom forms, feedback, tickets, e-contracts and super chat;
- **AI capabilities**: AI Q&A, AI digital human, AI digital-human voice, AI tongue diagnosis and tongue diagnosis records;
- **Other tools**: scan-to-verify authenticity, anti-counterfeit code management, image compliance detection, map configuration, SMS, notifications and rewarded ads.

### 3.6 Multi-Merchant, Stores and Delivery

- **Multi-merchant**: basic settings, merchant management, merchant products, product categories, banner management, withdrawal management and merchant backend;
- **Store management**: store list, store editing, distributor management and in-store redemption;
- **Delivery fulfillment**: delivery methods, e-waybills, courier companies, printers and shipping templates;
- **Offline scenarios**: in-store booking, event registration, scan-to-verify and e-contract signing.

### 3.7 Finance and Payments

- **Withdrawal management**: balance withdrawal, points withdrawal, commission withdrawal and withdrawal review;
- **Financial statements**: deposit records, repurchase fund records, balance details, points details and commission details;
- **Recharge management**: balance recharge, points recharge and recharge review;
- **Payment configuration**: payment switches, WeChat Pay, WeChat official-account Pay, WeChat mini-program Pay, service-provider Pay, Alipay, WeChat H5 Pay and channel payment routing;
- **Funds tools**: capital pool, deposit, floating amount, stored-value interest, deposit release and contribution appreciation.

### 3.8 Page Builder and Content

- **Page builder**: page list, visual editing, default page settings, style themes, front-end entries and front-end templates;
- **Copy and visuals**: text replacement, poster configuration, campaign pop-ups, slides and share assets;
- **Content channels**: articles, videos, short videos, comments, categories, favorites and likes;
- **Messaging**: in-site notifications, message sending, SMS and official-account/mini-program subscription messages.

### 3.9 System and Permissions

- **Permission system**: administrators, role management, permission list and operation logs;
- **Basic configuration**: site basics, payments, notifications, e-waybills, printing, courier companies, map configuration and data cleanup;
- **Channel configuration**: WeChat official account, WeChat mini program, official-account Pay, mini-program Pay, service-provider Pay, Alipay and WeChat H5 Pay;
- **System maintenance**: environment information, admin login page, license activation, system updates and acknowledgements;
- **Multi-site**: per-site/tenant data isolation via `uniacid`.

### 3.10 Digital-Asset Exchange

- Spot buy / transfer-out;
- Four payment channels with configurable conversion ratios;
- Quantitative DCA strategies;
- Isolated-margin leveraged trading (long/short);
- Take-profit/stop-loss and close strategies;
- Automatic forced liquidation plus manual forced liquidation in the admin panel;
- K-line MA / BOLL / MACD / RSI indicators;
- Admin exchange console, positions, liquidation records and split records.

For exchange configuration, formulas, APIs and data tables, see [Exchange Module Guide](docs/EXCHANGE.md).

---

## 4. Plugin Ecosystem and Module Inventory

This project is not a single-purpose exchange system; the exchange is only one module. The admin "Application Management" section contains 100+ independently enableable plugins covering distribution rewards, marketing campaigns, content operations, AI tools, multi-merchant, stores, funds and digital assets.

### 4.1 Plugin Categories

| Category | Representative plugins | Description |
| --- | --- | --- |
| Distribution and rewards | Chain 2+1, chain 3+1, dual-track, 321, differential, same-level, dividend, queue, repurchase, cloud warehouse, capital pool, deposit | 50+ distribution and reward models, combinable |
| Marketing and campaigns | Points mall, coupons, group buying, bargaining, flash sales, lottery, check-in, leaderboards, gifts | Acquisition, engagement, conversion |
| Content and AI | Articles/videos, short videos, comments, share assets, AI Q&A, AI digital human, AI tongue diagnosis | Content operations and AI tools |
| Multi-merchant and stores | Multi-merchant, merchant products, merchant withdrawals, stores, distributors, redemption | Platform operations and offline scenarios |
| Funds and payments | Recharge, withdrawal, financial statements, payment configuration, channel payment routing, capital pool | Fund flow and payment routing |
| System and tools | Users, products, orders, page builder, permissions, statistics, tickets, e-contracts | Mall foundations and admin tools |
| Digital assets | Exchange spot, payment channels, quantitative DCA, leverage, TP/SL, forced liquidation | Digital-asset trading module |

### 4.2 Distribution and Reward Plugins

- **Chain 2+1 / Chain 3+1**: team fission models with promotion and reward rules;
- **Dual-track / 321 / New three-three replication**: left-right and three-three team structures;
- **Differential / tiered differential / same-level / stepped same-level / inward-shrinking same-level / repurchase same-level**: rewards across multiple levels and repurchase scenarios;
- **Direct referral performance / direct referral order / direct referral team / second generation / second-generation welfare**: referral and second-generation rewards;
- **Order bonus / order referral bonus / sharing bonus / team building bonus / management bonus / surpassing bonus**: order, referral and team management rewards;
- **Weighted dividend / dynamic weighted dividend / share-weighted dividend / stepped weighted dividend / performance-share dividend / project dividend / dividend management bonus**: multiple dividend systems;
- **Queue bonus / queue free-order / repurchase bonus / repurchase order bonus / repurchase fund**: queue and repurchase rewards;
- **Static return / cumulative return bonus / return bonus / deposit release / stored-value interest**: returns and deposit release;
- **Cloud warehouse / sales quota / regional agent / capital pool / deposit / floating amount / dynamic red packet**: cloud warehouse, quota, agency and funds tools;
- **Contribution value / contribution appreciation / points performance / points rewards / distribution points**: contribution and points rewards.

### 4.3 Marketing and Campaign Plugins

- **Points mall**: points redemption, categories and redemption records;
- **Coupons**: settings, management, manual issuance, issuance configuration and user coupons;
- **Group buying / free group buying / rebate group buying**: multi-person group buying, free orders and rebates;
- **Bargaining / limited-time offers**: friend-assist bargaining and time-limited deals;
- **Cash lottery / wheel lottery**: cash draws, wheel draws and designated winners;
- **Check-in rewards / leaderboards / rewarded ads / gifts / membership cards**: engagement and loyalty tools;
- **Event registration / campaign pop-ups / custom forms / FAQ**: campaign and interaction tools;
- **Share assets / notifications / image compliance detection / scan-to-verify**: sharing, messaging, compliance and anti-counterfeiting.

### 4.4 Content and AI Plugins

- **Articles and videos / short videos**: articles, videos, categories and comments;
- **Super chat**: chat and interaction configuration;
- **AI Q&A / AI digital human / AI tongue diagnosis**: AI Q&A, digital human and diagnosis records;
- **Tickets / e-contracts / feedback**: support tickets, e-contracts and user feedback.

### 4.5 Mall, Orders and Fulfillment

- **User management**: user list, cloud warehouse inventory, import/export and level refresh;
- **Distribution users / distribution review**: distributor identity, orders, performance, teams and review;
- **Products / categories / reviews / favorites**: products, card keys, reviews and favorites;
- **Orders / after-sales orders**: order details, tracking number import, receipt printing, remarks, logistics lookup, export and after-sales;
- **Shipping templates / courier companies / e-waybills / print settings / printer management**: delivery and printing;
- **Distribution foundations**: global settings, level settings, poster settings and distribution tree.

### 4.6 Multi-Merchant, Stores and Delivery

- **Multi-merchant**: basic settings, merchant management, merchant products, product categories, withdrawal management and merchant backend;
- **Stores / distributors**: stores, distributors, view, edit and delete;
- **Redemption / e-waybills / delivery**: in-store redemption and delivery fulfillment.

### 4.7 Funds, Payments and Finance

- **Withdrawal management**: balance withdrawal, points withdrawal and withdrawal review;
- **Financial statements**: deposit records, repurchase fund records, balance details, points details and commission details;
- **Recharge management**: balance recharge, points recharge and recharge review;
- **Payments / system info – payments**: payment switches, WeChat official-account Pay, mini-program Pay, service-provider Pay, Alipay and WeChat H5 Pay;
- **Channel payment routing**: multi-channel payment routing;
- **Capital pool / deposit / floating amount / stored-value interest**: fund retention and appreciation tools.

### 4.8 Pages, Permissions and System Tools

- **Data overview / data screen / statistics**: business data, visual dashboards and bonus/product/order/user/profit statistics;
- **Page builder / style themes / front-end entries / text replacement / front-end templates**: visual page building;
- **Permission management**: operation logs, administrators, role management and permission list;
- **Mall configuration**: basic settings, notifications, e-waybills, print settings, printer management, courier companies, data cleanup and map configuration;
- **System information**: admin login page, WeChat official account, WeChat mini program, environment information, license activation and system updates.

### 4.9 Digital-Asset Exchange

The exchange is one plugin of this project and includes:

- Spot buy / transfer-out;
- Four payment channels: consumption balance, points, repurchase fund and contribution value;
- Configurable conversion ratios and fees;
- Quantitative DCA strategies;
- Isolated-margin leverage (long/short, 2X–125X);
- Take-profit/stop-loss and close strategies;
- Automatic forced liquidation and manual forced liquidation in the admin panel;
- K-line MA / BOLL / MACD / RSI;
- Admin exchange console, positions, liquidation records and split records.

For detailed configuration, formulas, APIs and data tables, see [Exchange Module Guide](docs/EXCHANGE.md).

> For the full catalog of 100+ plugins, admin features and combination suggestions, see [Plugin & Business Module Catalog](docs/PLUGINS.md).

---

## 5. Tech Stack

| Layer | Technology |
| --- | --- |
| Language | PHP 7.2+ |
| Framework | ThinkPHP 5.0.25 |
| Admin panel | FastAdmin 1.x (Bootstrap / AdminLTE / RequireJS) |
| Database | MySQL 5.7 / 8.0, table prefix `fa_` |
| Cache | File cache, Redis optional |
| Queue | ThinkPHP Queue (optional) |
| Front end | Native HTML/CSS/JS, Canvas K-line, jQuery, Bootstrap |
| Mini program | Native WeChat mini-program source (`public/wxapp/2.2.2608071`) |
| Web server | Nginx / Apache |
| Payments and cloud | WeChat Pay, Alipay, Alibaba Cloud, Tencent Cloud, Qiniu and other SDKs |

Required PHP extensions:

```text
pdo_mysql, mbstring, curl, openssl, bcmath, gd, fileinfo, zip, json, xml
```

---

## 6. Directory Structure

```text
Aidll-Matrix/
├── application/                 # Application code
│   ├── admin/                   # Admin controllers
│   │   ├── controller/bbfxshop/ # Business admin controllers
│   │   └── command/Install/     # FastAdmin install command and SQL
│   ├── api/                     # API controllers
│   │   └── controller/exchange/  # Exchange API
│   ├── common/                  # Shared models, services, helpers
│   │   ├── model/bbfxshop/       # Business models (mall, distribution, exchange, etc.)
│   │   └── ...
│   ├── data/                    # Embedded admin templates (including exchange console)
│   ├── extra/                   # Site, upload, queue configuration
│   ├── index/                   # Front-end entry
│   ├── config.php               # Application configuration
│   └── database.php             # Database configuration (password via .env)
├── addons/                      # FastAdmin plugins
├── extend/                      # Third-party SDKs / extensions
├── thinkphp/                    # ThinkPHP 5.0 framework
├── vendor/                      # Composer dependencies (bundled for reproducibility)
├── public/                      # Web root
│   ├── admin/                   # Admin static assets
│   ├── mobile/                  # Mobile static assets
│   ├── merchant/                # Merchant-side static assets
│   ├── exchange/                # Exchange H5
│   ├── assets/                  # Shared static assets
│   ├── datascreen/              # Data screen
│   ├── wxapp/                   # Mini-program source (latest version only)
│   ├── uploads/                 # Upload directory (empty, created at runtime)
│   ├── index.php                # Web entry
│   └── .htaccess
├── database/
│   ├── schema.sql              # Database schema (structure only)
│   └── README.md
├── docs/
│   ├── ARCHITECTURE.md         # Architecture notes
│   ├── EXCHANGE.md             # Exchange module guide
│   ├── DEPLOYMENT.md           # Deployment and operations
│   └── nginx.conf.example      # Nginx sample
├── .env.sample                  # Environment variable sample
├── composer.json
├── LICENSE
├── README.md                   # English README (default)
└── README_zh-CN.md             # 简体中文
```

---

## 7. Quick Start

### 7.1 Requirements

- Linux (CentOS 7+ / Ubuntu 20.04+ recommended)
- PHP 7.2–7.4 (production uses PHP 7.2)
- MySQL 5.7+ / 8.0
- Nginx or Apache
- 2 cores / 4 GB RAM or more recommended; disk sized according to upload volume

### 7.2 Get the Code

```bash
git clone https://github.com/wd5261610/Aidll-Matrix.git
cd Aidll-Matrix
```

### 7.3 Configure Environment Variables

```bash
cp .env.sample .env
```

Edit `.env`:

```ini
[app]
debug = false
trace = false
url = https://your-domain.com

[database]
hostname = 127.0.0.1
database = aidll_cn
username = aidll_cn
password = your-database-password
hostport = 3306
prefix = fa_
charset = utf8mb4

[token]
key = generate with openssl rand -hex 32
```

Generate a token key:

```bash
openssl rand -hex 32
```

### 7.4 Import the Database Schema

```bash
mysql -u root -p -e "CREATE DATABASE aidll_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p aidll_cn < database/schema.sql
```

> `database/schema.sql` contains table structures only, no production data. After the first deployment, complete site, payment and exchange configuration in the admin panel.

### 7.5 Directory Permissions

```bash
chown -R www:www runtime public/uploads public/data
chmod -R 775 runtime public/uploads public/data
```

### 7.6 Configure the Web Server

Point the site root to:

```text
/path/to/Aidll-Matrix/public
```

See [`docs/nginx.conf.example`](docs/nginx.conf.example) for an Nginx sample and [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) for deployment details.

### 7.7 Entry Points

| Entry | URL |
| --- | --- |
| Admin panel | `https://your-domain.com/admin` |
| Exchange H5 | `https://your-domain.com/exchange/` |
| Exchange API | `https://your-domain.com/api/exchange/index/index?i=1` |

Admin accounts come from the `fa_admin` table. Change the default password immediately after deployment and enable admin login restrictions.

### 7.8 Scheduled Tasks

The exchange settlement endpoint should run once per minute:

```cron
* * * * * curl -s "https://your-domain.com/api/exchange/index/cron?i=1&key=your_cron_key" >/dev/null 2>&1
```

Set `cron_key` in the exchange admin configuration. The H5 `tick` call every second also triggers position settlement, so forced liquidation still works via front-end polling even if cron fails briefly.

If the queue is enabled, add:

```cron
* * * * * cd /path/to/Aidll-Matrix && php think queue:work --queue default --tries 3 --timeout 60 >/dev/null 2>&1
```

---

## 8. Exchange Admin Configuration

Open the admin panel:

```text
Admin → Exchange Management → Configuration
```

### 8.1 Basic Settings

- Exchange name, display name and quote currency;
- Market status, split status and strategy status;
- Buy/transfer-out fee rates;
- Payment channel switches and conversion ratios;
- Price fluctuation parameters;
- Scheduled settlement `cron_key`.

### 8.2 Leverage Settings

- Leverage trading switch;
- Automatic forced liquidation switch;
- Automatic TP/SL close switch;
- Leverage multiples list (comma-separated, e.g. `2,5,10,20`);
- Open/close fee rates (%);
- Maintenance margin rate (%);
- Minimum/maximum opening margin.

### 8.3 Positions and Liquidation

The admin panel provides:

- Overview KPIs: leveraged positions, position margin, unrealized PnL and liquidations today;
- Leveraged position list: direction, leverage, margin, entry price, mark price, PnL, ROE, liquidation price, TP/SL and status;
- Liquidation record list;
- Manual forced liquidation button.

---

## 9. Mini-Program Source

The latest mini-program source is located at:

```text
public/wxapp/2.2.2608071/
```

It includes:

- `pages/`, `pagesS/`: pages;
- `components/`: components;
- `plugin/`, `plugin1/`: plugin modules;
- `app.json`, `app.js`, `app.wxss`: mini-program entry files;
- `siteinfo.js`: site domain and `uniacid` configuration.

Import this directory with WeChat DevTools to preview. Before publishing, update `siteroot` in `siteinfo.js` and configure legal domains in the WeChat Official Accounts Platform.

> Historical version directories and `.zip` release packages are not included in the repository to avoid duplication and size bloat.

---

## 10. Development and Maintenance Tips

### 10.1 Clear Cache After Configuration Changes

FastAdmin / ThinkPHP caches part of the configuration. If changes to `.env` or admin settings do not take effect, clear the cache:

```bash
rm -rf runtime/cache/* runtime/temp/*
```

You can also use "System → Clear Cache" in the admin panel.

### 10.2 Logs

Runtime logs are located at:

```text
runtime/log/
```

Check the current day's log first when troubleshooting payment, settlement or API issues.

### 10.3 Exchange Prices

Prices fluctuate per second via the `tick` endpoint according to the configured change rate. If prices are abnormal, check:

- The market table `fa_bbfx_exchange_market`;
- The admin price fluctuation settings;
- `Exchange`-related errors in `runtime/log`.

### 10.4 Position Settlement

If forced liquidation is not triggered, check:

- Whether `leverage_status`, `liquidation_status` and `auto_close_status` are all 1;
- Whether `cron` is running;
- Whether the H5 page calls `tick` normally;
- Whether each position's `liquidation_price` is correct;
- Whether `fa_bbfx_exchange_liquidation` contains records.

---

## 11. Security Checklist

Confirm each item before deployment:

- [ ] Change the database password and make sure `.env` is not committed to Git;
- [ ] Change `token.key`; never use the repository default;
- [ ] Change the admin password and remove unused administrators;
- [ ] Enable HTTPS and restrict `/admin` access by IP;
- [ ] Disable `app.debug` and `app.trace`;
- [ ] Do not place `.sql`, `.env`, certificates or backups in the web root;
- [ ] Store payment certificates outside the web root, or deny access via Nginx;
- [ ] Disable PHP execution in upload directories;
- [ ] Back up the database and uploaded files regularly;
- [ ] Delete debug files under `public/` (`pay*.txt`, `td*.txt`, `bb*.txt`, `clip-*.php`, etc.);
- [ ] Never commit payment gateway proxies or hidden admin entries to public repositories; use environment variables for secrets;
- [ ] Rotate payment gateway credentials, merchant IDs and API keys regularly;
- [ ] Never commit production secrets, user data, contracts or certificates to a public repository.

---

## 12. Documentation Index

- [Plugin & Business Module Catalog](docs/PLUGINS.md)
- [Architecture](docs/ARCHITECTURE.md)
- [Exchange Module Guide](docs/EXCHANGE.md)
- [Deployment and Operations](docs/DEPLOYMENT.md)
- [Nginx Sample](docs/nginx.conf.example)
- [Database Notes](database/README.md)
- [Mini-Program Notes](public/wxapp/README.md)

> Detailed documentation (`docs/*.md`) is currently written in Chinese.

---

## 13. Changelog

### 2026-12-12 — v1.1.0

Full release notes: [`docs/RELEASE_v1.1.0.md`](docs/RELEASE_v1.1.0.md).

- **Database**: added `patch_missing_tables.sql` (6 missing tables), `patch_p1_plugins.sql` (4 config tables) and `patch_plugin_auth.sql` (16 admin permission rules); all patches are idempotent;
- **Plugins**: provided runnable backends (model + admin `Config` + API controller) for 7 previously empty plugins — `glibrary`, `takeaway`, `paidan`, `referralaward`, `pwelfare`, `abaodan`, `repscore`;
- **Plugins**: removed the legacy `turntable_lottery` module and its 4 unused tables; spinning-wheel lottery is served by `luckywheel`;
- **Plugins**: registered `yabonus` (performance dividend) with icon, permission rule and built-in pricing, and delisted 7 skeleton plugins that have no admin page yet;
- **Stability**: restored obfuscated constants lost in decompiled models (`Yajin`, `Appoint`, `Repurchasepingji`);
- **Stability**: hardened `in_array()` checks on `pay_plugin` across 66 files against missing config and PHP 8 `TypeError`;
- **Stability**: initialized HTTP response headers in `ihttp_response_parse()` and removed dead classes (`User1.php`, `ReturnMode1.php`);
- **Security**: deleted 3 debug `file_put_contents` calls that wrote user data to the web root, plus 21 leftover debug files under `public/`;
- **API**: `/api/exchange/index/tick` now returns a read-only market snapshot for anonymous requests; advancing the market and settling positions requires `cron_key` or a signed-in user;
- **Docs**: added the plugin audit report and the full 109-plugin catalog review.

### 2026-12-07

- Imported the production source snapshot;
- Added exchange leveraged trading, take-profit/stop-loss and forced liquidation;
- Added BOLL / MACD / RSI indicators;
- Added exchange admin positions, liquidation records and manual liquidation;
- Expanded the README with the full plugin ecosystem and 100+ plugin catalog;
- Sanitized production domains, accounts and debug files;
- Completed configuration sanitization and database schema export;
- Added README, architecture, exchange and deployment documentation.

---

## 14. License

This project is built on the FastAdmin / ThinkPHP ecosystem, and the Apache-2.0 LICENSE is kept in the repository root.

Third-party SDKs in the repository (WeChat Pay, Alipay, Alibaba Cloud, Tencent Cloud, Qiniu, etc.) follow their respective licenses. Verify the relevant authorizations before use or redistribution.

---

> **Disclaimer**: This project contains financial / digital-asset related business code and is provided only for learning, research and reference in your own projects. Before deploying to production, complete your own compliance, security, funding and risk-control assessments.
