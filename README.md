<div align="center">

# Light Admin Repo

  <p>
  一套面向软件源分发、卡密解锁、设备管控和后台运维的轻量管理系统
</p>
<p>
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/ThinkPHP-8-0052D9?style=flat-square" alt="ThinkPHP 8" />
  <img src="https://img.shields.io/badge/Vue-3-42B883?style=flat-square&logo=vue.js&logoColor=white" alt="Vue 3" />
  <img src="https://img.shields.io/badge/TypeScript-5.6-3178C6?style=flat-square&logo=typescript&logoColor=white" alt="TypeScript" />
  <img src="https://img.shields.io/badge/License-MIT-111111?style=flat-square" alt="MIT License" />
</p>

</div>

## 介绍

> Light Admin Repo 当前项目以“软件源管理后台”为核心，提供应用分发配置、卡密生成与解锁、UDID 黑名单、访问监控、后台账号权限、日志审计和在线版本升级等能力。

项目采用前后端分层结构：

| 模块       | 路径        | 说明                                                                  |
| ---------- | ----------- | --------------------------------------------------------------------- |
| 后端服务   | `./` 根目录 | 基于 ThinkPHP 8，提供后台管理接口、公开软件源接口、版本升级和数据处理 |
| 前端管理台 | `./web_art` | 基于 Vue 3 + TypeScript，提供软件源、系统管理和版本管理等后台页面     |

系统兼容旧软件源客户端的 `/appstore` 与 `/apiface` 调用方式，后台侧则围绕应用列表、付费锁定、卡密激活、黑名单处理和升级运维形成完整闭环。

## 技术栈

| 层级 | 技术方案                                                                                               |
| ---- | ------------------------------------------------------------------------------------------------------ |
| 后端 | PHP 8.2+、ThinkPHP 8、Think ORM 3、JWT                                                                 |
| 前端 | Vue 3、TypeScript、Vite 7、Vue Router 4、Pinia、Element Plus、Tailwind CSS 4、Axios、Vue I18n、ECharts |

## 主要特性

| 能力模块   | 说明                                                                                 |
| ---------- | ------------------------------------------------------------------------------------ |
| 软件源管理 | 维护软件源名称、公告、标识、图标、购买地址、解锁接口和客户端加密/拉黑开关            |
| 应用管理   | 维护应用分类、名称、版本、图标、描述、下载地址、蓝奏云标识、排序、状态和付费锁定     |
| 卡密管理   | 支持批量生成卡密、设置月卡/季卡/年卡、绑定 UDID、重置绑定、查看使用时间和到期时间    |
| 公开接口   | 提供 `/appstore` 软件源数据输出、卡密激活，以及 `/apiface` 旧客户端解锁校验兼容接口  |
| 设备管控   | 支持 UDID 黑名单、访问监控、添加者/破解者识别记录，以及监控记录一键转入黑名单        |
| 后台权限   | 后台账号作为权限边界，菜单和按钮权限可直接授权到管理员账号                           |
| 系统管理   | 提供菜单、字典、文件上传与文件管理、系统设置、登录日志、操作日志和缓存管理           |
| 版本升级   | 内置版本管理中心，支持检查远程 Release、下载校验升级包、预检查、升级、回滚和任务日志 |
| 安全能力   | 后台接口支持 JWT 鉴权、验证码/登录失败限制，并可启用 SM2 + SM4 + SM3 请求响应加密    |

## 目录结构

```text
light-admin-repo/
├─ app/                         后端应用目录
│  ├─ adminapi/                 后台接口、路由、中间件和表单验证
│  ├─ api/                      公开软件源兼容接口
│  ├─ command/                  系统升级等命令行任务
│  ├─ model/                    系统管理与软件源相关模型
│  └─ service/                  业务服务层
├─ config/                      数据库、JWT、加密、版本升级、文件存储等配置
├─ core/                        基础控制器、服务、异常和公共扩展
├─ docs/                        加密协议、版本管理和增量更新说明
├─ public/                      Web 入口与公开静态资源
├─ route/                       应用入口路由
├─ sql/                         安装脚本与迁移脚本
├─ web_art/                     前端管理台工程
│  ├─ src/
│  │  ├─ api/                   后台接口封装
│  │  ├─ components/            公共组件
│  │  ├─ router/                路由配置
│  │  ├─ store/                 状态管理
│  │  ├─ utils/                 HTTP、加密、表格、存储等工具
│  │  └─ views/                 软件源、系统管理、登录、仪表盘等页面
│  └─ package.json              前端依赖与脚本
├─ composer.json                后端依赖定义
└─ README.md
```

## 功能模块

### 软件源后台

- 应用列表：支持新增、编辑、删除、启停、排序和付费锁定。
- 卡密列表：支持批量生成、编辑状态、绑定/解绑 UDID、查看使用和到期信息。
- 黑名单：支持手动维护 UDID 黑名单，黑名单设备访问软件源时返回拦截内容。
- 监控记录：记录旧客户端上报的添加者、破解者 UDID，可按配置自动拉黑或手动转入黑名单。
- 软件源设置：统一维护源名称、公告、标识、图标、来源地址、购买地址、解锁地址和安全开关。

### 系统管理

- 管理员账号：维护后台用户、状态、密码、个人信息和账号级菜单/按钮权限。
- 菜单权限：维护后台菜单、路由、组件和按钮权限标识。
- 字典管理：维护字典项、排序、状态和缓存刷新。
- 文件管理：支持上传图片、文件、附件，并提供文件记录列表与删除能力。
- 日志审计：记录登录日志和操作日志，支持清理、删除和登录日志导出。
- 缓存管理：查看缓存概况，刷新字典缓存，清理运行时缓存。

### 版本管理中心

版本管理中心用于单机部署场景下的远程更新，支持 GitHub、GitLab、Gitee、CNB 等 Release 发布源。后台可以读取当前版本、检查最新版本、下载升级包、执行环境预检查、启动升级任务、查看任务日志，并基于备份执行回滚。

增量更新包规范请查看 [docs/update-release-guide.md](./docs/update-release-guide.md)，加密协议说明请查看 [docs/transport-crypto-protocol.md](./docs/transport-crypto-protocol.md)。

## 本地运行

### 后端准备

后端运行前需要先配置 `.env` 与数据库连接信息，并导入 `sql/` 目录中的初始化脚本。

```bash
composer install
php think run
```

### 前端开发

```bash
cd web_art
pnpm install
pnpm dev
```

### 前端构建

```bash
cd web_art
pnpm build
```

## 默认入口

| 入口          | 说明                                             |
| ------------- | ------------------------------------------------ |
| `/adminapi/*` | 后台管理接口                                     |
| `/appstore`   | 软件源公开接口，支持获取软件源数据和提交卡密解锁 |
| `/apiface`    | 旧前台解锁校验兼容接口                           |
| `web_art`     | Vue 管理端源码，构建后作为后台管理界面使用       |

## 页面模块

当前前端工程主要包含以下页面分区：

- `appstore`：软件源、应用、卡密、黑名单、监控和源配置。
- `system`：用户、菜单、字典、文件、日志、缓存、系统设置和版本管理。
- `dashboard`：后台控制台与概览组件。
- `auth`：登录、注册、找回密码等认证页面。
- `exception`、`result`、`outside`、`index`：异常页、结果页、外链容器和基础入口页面。

## 许可证

本项目采用 [MIT License](./LICENSE) 开源许可证，详细内容请查看 [LICENSE](./LICENSE) 文件。

## 特别鸣谢

排名不分先后

- [SpeedAdmin](https://github.com/atseps/speed-admin)
- [Art Design Pro](https://github.com/Daymychen/art-design-pro)
- [Thinkphp](http://www.thinkphp.cn/)
- [Vue](https://github.com/vuejs/core)
- [Element Plus](https://github.com/element-plus/element-plus)
- [TypeScript](https://github.com/microsoft/TypeScript)
- [vue-router](https://github.com/vuejs/vue-router-next)
- [vite](https://github.com/vitejs/vite)
- [Pinia](https://github.com/vuejs/pinia)
- [Axios](https://github.com/axios/axios)
- [echarts](https://github.com/apache/echarts)
- [eslint](https://github.com/eslint/eslint)
