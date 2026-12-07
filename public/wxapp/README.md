# 微信小程序源码

本目录仅保留当前最新的小程序源码：

```text
2.2.2608071/
```

## 使用方式

1. 安装微信开发者工具；
2. 导入 `2.2.2608071/` 目录；
3. 修改 `siteinfo.js`：

```js
var siteinfo = {
  "uniacid": "1",
  "version": "2.2.2608071",
  "siteroot": "https://your-domain.com"
};
module.exports = siteinfo;
```

4. 在微信公众平台配置合法域名；
5. 预览、上传、提交审核。

## 目录说明

| 目录/文件 | 说明 |
| --- | --- |
| `pages/` | 主包页面 |
| `pagesS/` | 分包页面 |
| `components/` | 公共组件 |
| `plugin/`、`plugin1/` | 插件模块 |
| `common/` | 公共方法 |
| `static/` | 静态资源 |
| `app.json` | 页面与插件配置 |
| `app.js` | 小程序入口 |
| `siteinfo.js` | 站点配置 |

## 说明

- 历史版本目录与 `.zip` 发布包未纳入仓库，避免重复和体积膨胀；
- `project.private.config.json` 属于开发者本地配置，未纳入仓库；
- 发布前请确认 `siteroot`、`uniacid` 与目标站点一致。
