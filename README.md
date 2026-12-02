# TradePro：移动端购物流重构与 Vibe Coding 自动化体验验收实践

> **Mobile Conversion UX Prototype & Vibe-Coding QA Playbook**  
> 产品经理定体验标准，用 Vibe Coding 写轻量自动化巡检脚本，替代低效人肉走查。

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Perspective: PM / FDE](https://img.shields.io/badge/Perspective-PM%20%2F%20FDE-0f172a.svg)](#6-关于作者)
[![Focus: Mobile UX Redesign](https://img.shields.io/badge/Focus-Mobile%20UX%20Redesign-2563eb.svg)](tradepro/template-parts/mobile/mobile-sku-drawer.php)
[![QA Toolkit: 13 Python Scripts](https://img.shields.io/badge/QA%20Toolkit-13%20Python%20Scripts-10b981.svg)](tools/run_all_audits.py)

---

## 1. 项目定位与背景（明确原型边界）

**本项目是一个用于验证「移动端购物体验重构」与「自动化前端体验验收流程」的产品原型与质检实践仓库。**

项目基于 WordPress 轻量定制主题（`tradepro`）与后台演示插件（`tradepro-core`）搭建；仓库中的收银台页面（[`template-cashier.php`](tradepro/template-cashier.php)）用于多支付方式的前端交互与沙箱模拟流转演示，**不涉及真实跨境支付清算或高并发后端存储架构**。

在项目推进与迭代过程中，我聚焦解决了两个非常实际的产品交付痛点：

1. **买量移动端转化流失（体验痛点）**：跨境广告落地页以手机端竖屏单手操作为主。传统网页直接缩放到手机上，用户在选择材质/尺寸规格、领券、加购时需要在长页面里上下反复翻找，或经历多次整页跳转才能到达结算页；底部操作栏也容易被手机浏览器工具栏遮挡，决策成本高、跳出严重。
2. **Vibe Coding 搭原型极易遗留“隐蔽体验坑”（验收痛点）**：借助 AI 快速搭建和迭代前端页面时，页面视觉往往看起来完整，但实际点击走查经常藏着**点不动、无反馈的死按钮**、**`href="#"` 空链接**、**未提示成功与否的假交互**，以及**随手写死行内样式和十六进制色值导致切主题撞色（如“黑底黑字”看不见字）**。如果完全靠产品经理人肉一页页点过去，耗时极长且非常容易漏掉角落问题。

---

## 2. 核心亮点 ① — 移动端极简购物流重构

### 从买量用户流失痛点出发的设计取舍

针对移动广告落地页“首屏决胜负、单手快速决策”的诉求，我将原本割裂的多页选品与加购链路收口为**“底部安全区常驻触发 + 单手半屏动态抽屉 + 精简结账演示流”**：

* **少跳转**：加购留在当前商详页内异步完成并更新角标，不强行打断用户继续浏览；
* **单手可操作**：高频动作（选颜色材质、选尺寸、调数量、确认提交）全部下沉至下半屏拇指热区；
* **少干扰**：领券与促销规则从页面主视觉剥离，同样收进按需拉起的底部半屏抽屉中。

### 交互流程对比图

```mermaid
flowchart TD
    subgraph BEFORE ["重构前：传统多页割裂选品链路"]
        A1["广告落地 PC 缩放商详页"] --> A2["上下反复翻找规格与促销参数"]
        A2 --> A3["点选加购后整页跳转购物车页"]
        A3 --> A4["再跳转多步长表单结账页"]
        A4 --> A5["操作打断多 / 手机底部易遮挡导致流失"]
    end

    subgraph AFTER ["重构后：单手半屏抽屉 + 精简结账演示流"]
        B1["广告落地移动端商详页 (view-pdp.php)"] --> B2["底部安全区常驻热区: 加入购物袋 / 立即购买"]
        B2 --> B3["唤起单手半屏动态 SKU 抽屉 (mobile-sku-drawer.php)"]
        B3 --> B4["半屏拇指区完成材质 / 尺寸 / 数量选择"]
        B4 -->|加入购物袋| B5["不跳转页面: 异步加购 + 角标更新 + tpMToast 反馈"]
        B4 -->|立即购买| B6["精简移动端确认订单页 (view-checkout.php)"]
        B6 --> B7["沙箱交互演示收银台 (template-cashier.php)"]
        B7 --> B8["订单确认结果页 (template-thankyou.php)"]
    end

    style A5 fill:#fee2e2,stroke:#ef4444,color:#991b1b
    style B3 fill:#2563eb,stroke:#1d4ed8,color:#ffffff
    style B5 fill:#ecfdf5,stroke:#10b981,color:#065f46
    style B7 fill:#0f172a,stroke:#334155,color:#ffffff
```

### 关键页面与交互拆解

1. **移动端商详底部热区与防遮挡适配**（[`tradepro/template-parts/mobile/view-pdp.php`](tradepro/template-parts/mobile/view-pdp.php)）
   * 底部固定操作栏整合了「客服 / 店铺 / 收藏」快捷图标与「加入购物袋 / 立即购买」双胶囊主按钮，并通过 `env(safe-area-inset-bottom)` 预留底部安全区高度，避免在 iOS/Android 全面屏上被系统手势条遮挡；
   * 商详主流程中的“领券”与“促销规则”点击后各自拉起独立的底部半屏抽屉（`#tp-m-coupon-drawer`、`#tp-m-promo-drawer`），让主页面信息密度保持克制。
2. **单手可操作的底部半屏动态 SKU 抽屉**（[`tradepro/template-parts/mobile/mobile-sku-drawer.php`](tradepro/template-parts/mobile/mobile-sku-drawer.php)）
   * 抽屉容器以半屏浮层滑出（`max-height: 85vh`），顶部紧凑回显当前商品缩略图、价格、现货状态与已选规格文案；
   * 材质/色系（原木、黑胡桃、洞石）、尺寸规格（标准/豪华/高定）及限购数量步进器（1~10 件）集中在下半屏拇指可达区域，点击“加入购物袋”或“立即购买”时共享同一套规格选择交互，按意图分流执行；
   * 选中态样式放弃 JS 硬写行内背景色，统一改为 `.m-sku-tag.active` 原子类配合 `--tp-primary` 等主题变量，避免深浅配色切换时标签文字撞色；确认后统一触发 `tpMToast` 即时提示并刷新 `[data-cart-count]` 购物袋角标。
3. **精简结账与收银台演示流程**（[`tradepro/template-parts/mobile/view-checkout.php`](tradepro/template-parts/mobile/view-checkout.php)、[`tradepro/template-cashier.php`](tradepro/template-cashier.php)、[`tradepro/template-thankyou.php`](tradepro/template-thankyou.php)）
   * 移动端确认订单页（`view-checkout.php`）采用单屏卡片收口结构：收货地址卡片点击即可在抽屉中修改，向下依次为商品明细、可用优惠券扣减与运费实付汇总；
   * 演示版收银台（`template-cashier.php`）还原了 15 分钟支付倒计时、多支付方式 Tab 面板切换（微信扫码、支付宝、信用卡、PayPal、银行转账/货到付款的交互演示与沙箱按钮）、提交防连点前端锁（`tpIsPaying`）及跳转确认页流程，用于完整跑通下单链路体验测试与产品走查验收。

---

## 3. 核心亮点 ② — 「产品定验收标准 + Vibe Coding 写巡检脚本」提效方法论

### 为什么要做“产品定义规则 + 脚本替人走查”

在实际用 AI 辅助开发原型时，最消耗产品经理精力的并不是“让 AI 写出第一个界面”，而是**多轮局部微调后冒出来的体验回退**：
* 某个弹窗关闭按钮删掉了绑定函数却没人发现；
* 卡片角落还留着开发初期的 `href="#"` 或“敬请期待”；
* 某个新按钮加了样式却忘了接 `tpToast` / `tpMToast` 反馈，用户点下去不知道成没成功；
* 局部模板里手写了 `#111827` 或 `.style.background = ...`，一旦切换主题预设就会瞬间出现“深底深字”的视觉事故（比如我在实际走查中遇到的 VIP 权益条文字彻底看不见的问题）。

对此，我整理出一套贴合产品经理日常工作流的方法：**把人肉测试的经验写死成 13 条明确的前端体验验收规则，用 Vibe Coding 快速生成 13 个轻量级 Python 静态巡检脚本，放在提交与验收前一键运行。脚本负责把全仓库上万行模板和脚本里的“可疑点”精准报出来，人只需要把注意力放在核查和修 Bug 上。**

### 自动化体验验收闭环流程

```mermaid
flowchart LR
    S1["AI 快速搭建与迭代页面原型"] --> S2["产品梳理 13 条体验验收红线"]
    S2 --> S3["Vibe Coding 编写 Python 巡检脚本 (tools/)"]
    S3 --> S4["一键扫描定位可疑文件与精确行号"]
    S4 --> S5["人工复核疑点并集中修复缺陷"]
    S5 --> S6["Playwright 核心视口抽检与报告归档"]

    style S2 fill:#2563eb,color:#ffffff
    style S3 fill:#0f172a,color:#ffffff
    style S4 fill:#f59e0b,color:#ffffff
    style S5 fill:#10b981,color:#ffffff
```

### 在原型迭代中拦截并解决的关键问题

通过上述「脚本初筛扫描 + 人工逐项复核修复」流程，在本项目多轮交付迭代中累计定位并收敛了以下典型前端体验缺陷：

| 体验隐患类别 | 对应巡检脚本 | 实际排查与治理成果 | 产品体验意义 |
| :--- | :--- | :--- | :--- |
| **无响应死按钮 & 占位文案** | [`01_audit_clicks.py`](tools/01_audit_clicks.py) | 累计排查并修复 **26 处**无响应按钮，清除“开发中 / 敬请期待”等未完工占位文本 | 消除页面中“看着能点、实际毫无反应”的断头交互 |
| **空链接 / 假跳转** | [`01_audit_clicks.py`](tools/01_audit_clicks.py) | 拦截并修复 **6 处**无有效事件的纯空链接（`href="#"`、`javascript:void(0)`） | 保证所有可点击导航与链接都有明确去向或交互承接 |
| **JS 硬改行内样式瑕疵** | [`07_audit_js_mutations.py`](tools/07_audit_js_mutations.py) | 定位并收敛 **52 处**脚本直接写死 `.style.background` / `.style.color` 等行内样式突变 | 推动选中态收口为 `.active` 状态类，减少状态残留与样式打架 |
| **色值混乱与撞色风险** | [`08_audit_color_vars.py`](tools/08_audit_color_vars.py)<br>[`13_patch_presets.py`](tools/13_patch_presets.py) | 盘点模板与样式中的硬编码色值（717 处记录清单），推动对齐 `--tp-*` 主题 CSS 变量并核查预设配色 | 防止深浅主题切换时出现文字与背景撞色、看不清字的问题 |
| **假异步与反馈缺失** | [`02_audit_fake_ajax.py`](tools/02_audit_fake_ajax.py)<br>[`05_analyze_clicks_deep.py`](tools/05_analyze_clicks_deep.py) | 核查后台 AJAX 处理器数据落库与前端 `tpToast` / `tpMToast` 反馈覆盖 | 防止前端只弹 Mock 成功提示却未实际保存操作状态 |
| **核心场景视口抽检** | [`06_run_frontend_test_suite.py`](tools/06_run_frontend_test_suite.py) | 覆盖桌面端与移动端 11 个关键页面基础回归，详见 [前端回归报告](docs/frontend-audit-report.md) | 及时捕获手机端金刚区错位、模板 PHP 警告与抽屉遮罩延迟 |

> **工具边界说明（实事求是）**：`tools/` 目录下的静态脚本全部基于 Python 标准库文本与正则匹配实现，定位是**“低成本初筛预警雷达”**。对于通过外部 JS 事件委托动态绑定的按钮，静态正则会将其列入候选清单交由人工快速排除（不代替人工最终确认或端到端测试），以极低编写维护成本换取大范围漏检防线。

### 13 条产品体验验收规则与脚本矩阵

总入口脚本：[`tools/run_all_audits.py`](tools/run_all_audits.py)

| 序号 | 巡检脚本 | 产品验收要防什么坑 |
| :--- | :--- | :--- |
| 01 | [`tools/01_audit_clicks.py`](tools/01_audit_clicks.py) | 扫描占位假交互文案、无绑定事件的 `href="#"` 空链接、悬空 `onclick` 函数及缺少事件标识的候选按钮 |
| 02 | [`tools/02_audit_fake_ajax.py`](tools/02_audit_fake_ajax.py) | 检查后端 AJAX 处理函数是否包含实际数据库/状态写入逻辑，防“只弹提示不保存”的假功能 |
| 03 | [`tools/03_audit_deep_comprehensive.py`](tools/03_audit_deep_comprehensive.py) | 跨 PHP 模板与 JS 脚本排查页面 ID、选择器与点击监听器的对应覆盖情况 |
| 04 | [`tools/04_deep_audit.py`](tools/04_deep_audit.py) | 按“选品 → 加购 → 结算 → 会员 → 客服”全链路节点清点关键前端模板覆盖情况 |
| 05 | [`tools/05_analyze_clicks_deep.py`](tools/05_analyze_clicks_deep.py) | 统计全站 PC 端 `tpToast` 与移动端 `tpMToast` 提示分布，防止交互操作无反馈 |
| 06 | [`tools/06_run_frontend_test_suite.py`](tools/06_run_frontend_test_suite.py) | 可选的 Playwright 无头浏览器抽检，验证本地服务在线时核心页面渲染与控制台报错 |
| 07 | [`tools/07_audit_js_mutations.py`](tools/07_audit_js_mutations.py) | 抓出脚本里直接赋值 `element.style.*` 的写法，督促统一用 `.active` 类管理状态 |
| 08 | [`tools/08_audit_color_vars.py`](tools/08_audit_color_vars.py) | 扫描模板与样式中未收口的十六进制硬编码色值，推进 `--tp-*` 设计变量标准化 |
| 09 | [`tools/09_fix_hovers.py`](tools/09_fix_hovers.py) | 检查首页、分类页、商详页等桌面模板中的 `transition` 过渡动效覆盖情况 |
| 10 | [`tools/10_fix_pagination.py`](tools/10_fix_pagination.py) | 核对列表与分类归档页分页链接及 `paged` 参数，防止翻页丢筛选或报错 |
| 11 | [`tools/11_modernize_pdp.py`](tools/11_modernize_pdp.py) | 核查桌面与移动端商详页中的主图画廊、SKU/Swatch 选择器与加购触点完整度 |
| 12 | [`tools/12_patch_header.py`](tools/12_patch_header.py) | 核查 [`tradepro/header.php`](tradepro/header.php) 的 `viewport` 适配标签与全局动态配色变量输出 |
| 13 | [`tools/13_patch_presets.py`](tools/13_patch_presets.py) | 核查 [`tradepro/inc/admin-options.php`](tradepro/inc/admin-options.php) 配色预设方案，辅助排查文本对比度撞色隐患 |

---

## 4. 本地运行体验巡检脚本 (Quick Start)

静态巡检脚本仅依赖 **Python 3.8+ 标准库**，克隆仓库后无需安装任何第三方库、也无需启动 WordPress 环境即可秒级执行：

```bash
# 一键运行全部 13 条前端体验巡检脚本
python tools/run_all_audits.py

# 或针对专项体验问题单独扫描
python tools/01_audit_clicks.py       # 扫描占位文案、空链接与可疑按钮
python tools/02_audit_fake_ajax.py    # 扫描后端 AJAX 处理器的实际写入情况
python tools/07_audit_js_mutations.py # 扫描 JS 直接改写行内 style 的样式瑕疵
python tools/08_audit_color_vars.py   # 统计模板与样式中的硬编码色值分布
```

> 说明：[`tools/06_run_frontend_test_suite.py`](tools/06_run_frontend_test_suite.py) 依赖可选的 `playwright` 与本地预览地址（可通过环境变量 `TP_BASE_URL` 指定）；若当前环境未安装 Playwright 或未开启本地站点，脚本会自动安全跳过并提示查看离线归档的 [`docs/frontend-audit-report.md`](docs/frontend-audit-report.md)。

---

## 5. 仓库目录导览与脱敏说明

### 目录结构

```text
tradepro-commerce-audit/
├── README.md                         # 项目说明文档（产品视角与自动化验收方法论）
├── PROJECT_MODULES.md                # 主题与演示插件功能模块索引
├── LICENSE                           # MIT 开源许可证
├── .gitignore                        # 忽略规则（已排除 WordPress 内核、本地数据库与运行日志）
│
├── tools/                            # 13 套 Python 体验巡检脚本与一键执行入口
│   ├── run_all_audits.py             # 全量巡检流水线总入口
│   └── 01_audit_clicks.py ~ 13_...   # 分项规则扫描脚本
│
├── tradepro/                         # 移动端与桌面端前端展示主题原型
│   ├── template-cashier.php          # 多支付方式交互与沙箱演示收银台
│   ├── template-thankyou.php         # 模拟下单完成确认页
│   ├── header.php                    # 全局响应视口配置与主题配色变量注入
│   ├── inc/admin-options.php         # 主题配色预设配置
│   └── template-parts/
│       └── mobile/
│           ├── view-pdp.php          # 移动端商详主视口与底部安全区操作栏
│           ├── mobile-sku-drawer.php # 单手半屏动态 SKU 选品抽屉
│           └── view-checkout.php     # 移动端精简确认订单页
│
├── tradepro-core/                    # 后台演示中台插件（订单/客服/营销交互联调演示）
│
└── docs/                             # 产品验收与复盘过程文档
    ├── frontend-audit-report.md      # 核心页面自动化回归与视觉质检记录
    ├── manual-qa-checklist.md        # 人工走查测试验收清单
    └── product-commercialization.md  # 项目产品梳理与包装方案记录
```

### 脱敏与原型声明

* 已通过 [`.gitignore`](.gitignore) 剔除庞杂的标准 WordPress 官方程序内核、本地 SQLite 数据库文件、临时抓取目录及各类运行时日志与本地配置，仅保留轻量定制模板、演示插件代码、文档与 Python 巡检脚本。
* 仓库内收银台及订单状态流转仅用于前端交互链路与沙箱演示，不存在任何真实商户支付私钥或线上生产凭据。

---

## 6. 关于作者

专注于**移动端交易转化体验设计**与**用 AI / Vibe Coding 自建提效工具解决实际交付问题**的产品经理。习惯站在用户真实触点与团队交付质量边界之间找杠杆——既能亲手梳理复杂业务流与移动端交互细节，也能把日常验收规范沉淀为可复用的自动化检查脚本。

* **GitHub 仓库**：[https://github.com/fdehub/tradepro-commerce-audit](https://github.com/fdehub/tradepro-commerce-audit)

---

*Copyright © 2026 fdehub. Released under the MIT License.*
