# TradePro 轻奢家居电商系统 - 核心模块架构清单表

> **文档版本**：v2.0 (2026-10-14)  
> **工程架构**：WordPress 响应式主题 (`tradepro`) + 企业级 10 大业务中台插件 (`tradepro-core`) + 统一通信与安全控制器

---

## 一、 系统架构总览表

| 架构层级 | 模块体系 | 代码工程路径 | 核心定位与技术栈 |
| :--- | :--- | :--- | :--- |
| **表现层 (Frontend)** | 移动端体验体系 (Daisy) | `tradepro/template-parts/mobile/` | 小红书流式交互、单页抽屉式 SKU 选配、双栏分类联动、响应式触控体验 |
| **表现层 (Frontend)** | 桌面端电商展厅 | `tradepro/*.php` | 现代极简轻奢大屏展厅、画廊视差、商品详情、用户中心、发现频道 |
| **交易层 (Checkout)** | 聚合收银与履约 | `tradepro/template-cashier.php` | 5 大支付网关（微信/支付宝/Stripe/PayPal/货到付款）、倒计时、顺丰物流追踪 |
| **互动层 (Social)** | 种草社区与发现 | `tradepro/template-community.php` | 达人笔记瀑布流、图文发布、真实点赞收藏评论、作者关注状态本地持久化 |
| **服务层 (Service)** | 全站即时在线客服 | `tradepro/template-parts/live-chat.php` | 悬浮聊天窗、常见问题 FAQ 胶囊、长轮询实时推送、客服转接与归档 |
| **中台层 (Backend Hubs)** | 企业运营与数据中台 | `plugins/tradepro-core/inc/` | 10 大独立电商运营中台，完全替代原生 WP 冗余菜单，中台浅灰统一边框 |
| **通信层 (Controller)** | 统一 AJAX 业务控制器 | `plugins/tradepro-core/inc/admin-ajax-handlers.php` | 71+ 个核心 CRUD、状态流转与导出接口，严密鉴权与 XSS 实体转义 |

---

## 二、 前台消费端业务模块表 (Frontend Modules)

| 模块序号 | 模块名称 | 核心文件路径 | 页面主要功能与交互 | 关键数据 / API | 适用终端 |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **F-01** | **移动端首页** | [`tradepro/template-parts/mobile/view-home.php`](file:///D:/buy/tradepro/template-parts/mobile/view-home.php) | 品牌顶栏横幅、金刚区 5 大分类快捷宫格、时令爆款滑块、推荐瀑布流 | `products`, `pcategory`, `tp_opt` | 移动端 |
| **F-02** | **移动端双栏分类** | [`tradepro/template-parts/mobile/view-category.php`](file:///D:/buy/tradepro/template-parts/mobile/view-category.php) | 左侧一级大类导航联动右侧商品；支持“综合推荐/销量优先/价格升降/顺丰包邮”实时无刷新动态排序与过滤 | `pcategory`, `_tp_price`, `_tp_free_shipping`, `openMSkuDrawer` | 移动端 |
| **F-03** | **移动端种草社区** | [`tradepro/template-parts/mobile/view-community.php`](file:///D:/buy/tradepro/template-parts/mobile/view-community.php) | 双列小红书风格卡片；“关注/推荐/同城” Tab 基于工坊属地与关注列表真实过滤；点赞增量与发布抽屉 | `post`, `_tp_likes`, `_tp_location`, `tp_article_like` | 移动端 |
| **F-04** | **移动端购物车** | [`tradepro/template-parts/mobile/view-cart.php`](file:///D:/buy/tradepro/template-parts/mobile/view-cart.php) | 购物车货品清单展示、数量实时步进器调整、全选/反选、金额自动重算、一键去收银台 | Cookie / Session `tp_cart`, `tp_update_cart` | 移动端 |
| **F-05** | **移动端会员中心** | [`tradepro/template-parts/mobile/view-account.php`](file:///D:/buy/tradepro/template-parts/mobile/view-account.php) | 个人资料卡片、订单状态红点角标（待付款/待发货/待收货/退款）、快捷工具入口 | `tp_order`, `wp_get_current_user`, `tpMToast` | 移动端 |
| **F-06** | **移动端 SKU 加购抽屉** | [`tradepro/template-parts/mobile/mobile-sku-drawer.php`](file:///D:/buy/tradepro/template-parts/mobile/mobile-sku-drawer.php) | 底部向上滑出抽屉；颜色/材质/尺寸规格组合选择、库存动态校验、即时加购或立即购买 | `_tp_skus`, `_tp_stock`, `openMSkuDrawer` | 移动端 |
| **F-07** | **移动端笔记发布抽屉** | [`tradepro/template-parts/mobile/mobile-publish-drawer.php`](file:///D:/buy/tradepro/template-parts/mobile/mobile-publish-drawer.php) | 手机拍照/相册图片即时预览、标题与心得输入、关联带货赚佣金商品切换、话题标签选取与发布 | `tp_ajax_publish_note`, `_tp_product_id`, `wp_set_post_tags` | 移动端 |
| **F-08** | **桌面端电商大厅** | [`tradepro/front-page.php`](file:///D:/buy/tradepro/front-page.php)<br>[`tradepro/index.php`](file:///D:/buy/tradepro/index.php) | 极简轻奢大屏视觉排版、Hero 主题展厅轮播、品牌工艺故事、新品首发推荐与全局搜索 | `products`, `tp_opt('tp_home_hero_img')` | 桌面端 |
| **F-09** | **桌面端商品详情 (PDP)** | [`tradepro/single-products.php`](file:///D:/buy/tradepro/single-products.php)<br>[`tradepro/template-parts/mobile/view-pdp.php`](file:///D:/buy/tradepro/template-parts/mobile/view-pdp.php) | 缩略图画廊缩放、多规格属性选择联动、优惠券直领、图文实拍细节、规格参数表与好物评价 | `_tp_skus`, `_tp_gallery`, `_tp_price`, `_tp_stock` | 全端响应 |
| **F-10** | **桌面端发现频道** | [`tradepro/template-community.php`](file:///D:/buy/tradepro/template-community.php) | 种草社区大屏瀑布流、分类标签过滤；文章详情页评测阅读、关联好物直接加购、用户真实留言发表与作者关注持久化 | `post`, `comments`, `toggleArticleLike`, `toggleFollowAuthor` | 桌面端 |
| **F-11** | **聚合收银结算台** | [`tradepro/template-cashier.php`](file:///D:/buy/tradepro/template-cashier.php) | 15 分钟倒计时、订单摘要；支持微信、支付宝、Stripe 国际信用卡、PayPal、银行转账 5 大面板切换与沙箱结算验证 | `tp_pay_order_complete`, `tp_pay_nonce`, `_tp_order_sn` | 全端自适应 |
| **F-12** | **支付成功与履约跟踪** | [`tradepro/template-thankyou.php`](file:///D:/buy/tradepro/template-thankyou.php) | 支付完成对账状态回显、收货人地址校验、顺丰物流状态时间轴、订单小票打印与返回商城 | `tp_order`, `_tp_status`, `_tp_shipping` | 全端自适应 |
| **F-13** | **桌面端会员中心** | [`tradepro/template-account.php`](file:///D:/buy/tradepro/template-account.php) | 全部订单历史查看与履约状态流转、心愿单收藏夹管理、收货地址管理、优惠券包与成长值查看 | `_tp_user_id`, `_tp_order_sn`, `tp_toggle_favorite` | 桌面端 |
| **F-14** | **用户认证弹窗** | [`tradepro/template-parts/auth-modal.php`](file:///D:/buy/tradepro/template-parts/auth-modal.php) | 登录、注册、免密切换；密码找回无缝呼起在线客服 | `wp_signon`, `wp_create_user`, `toggleLiveChat` | 全端挂载 |
| **F-15** | **全站即时客服挂件** | [`tradepro/template-parts/live-chat.php`](file:///D:/buy/tradepro/template-parts/live-chat.php) | 右下角浮窗展开、快捷常见问题胶囊提问、客服实时轮询应答、用户会话持久化 | `tp_livechat_send_message`, `tp_livechat_poll_messages` | 全端挂载 |

---

## 三、 后台企业级运营中台模块表 (Backend Admin Hubs)

| 中台序号 | 中台模块名称 | 核心文件路径 | 包含二级功能模块 | 核心业务能力与技术实现 | 对应数据模型 / 接口 |
| :---: | :--- | :--- | :--- | :--- | :--- |
| **B-01** | **运营工作台 (Workbench)** | [`plugins/tradepro-core/inc/admin-dashboard.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-dashboard.php) | 概览看板、待办提醒、快捷工具 | 今日 GMV、有效订单量、新增会员、退款维权 4 大核心指标实时聚合；待发货/库存预警待办 | `tp_order`, `products`, `_tp_total` |
| **B-02** | **商品中心 (Products Hub)** | [`plugins/tradepro-core/inc/admin-products-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-products-hub.php)<br>[`plugins/tradepro-core/inc/admin-product-edit.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-product-edit.php) | 商品库列表、多规格编辑、分类属性、素材中心、库存盘点、批量导入 | SPU/SKU 关系树与价格库存多规格矩阵生成；分类与参数绑定；支持 Excel/CSV 批量商品导入校验 | `products`, `pcategory`, `_tp_skus`, `tp_ajax_save_product` |
| **B-03** | **订单与履约中心 (Orders Hub)** | [`plugins/tradepro-core/inc/admin-orders-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-orders-hub.php) | 全部订单、售后维权、运费模版、物流时效、自提点、退货地址 | 订单按单号/姓名快速检索；发货单号填报与快递匹配；售后退款同意/拒绝流转；退款流水明细模态框查看 | `tp_order`, `_tp_customer`, `_tp_items`, `tp_ajax_get_order_details` |
| **B-04** | **客户与会员中台 (Customers Hub)** | [`plugins/tradepro-core/inc/admin-customers.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-customers.php) | 客户画像、成长值规则、积分体系、会员任务、客户导入、黑名单 | 客户消费总额与购买力分层；券包/成长值/余额明细模态框查看；CSV 客户批量安全导入；黑名单封禁与积分手动增减 | `wp_users`, `tp_customers`, `_tp_points`, `tp_adjust_customer_points` |
| **B-05** | **营销玩法中台 (Marketing Hub)** | [`plugins/tradepro-core/inc/admin-marketing-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-marketing-hub.php) | 优惠券中心、限时秒杀、购物车催付、多件特惠、满包邮规则、新客专享 | 满减券/折扣券创建与核销记录；秒杀场次排期与限购控制；加购未结订单自动化催付推送设置 | `tp_coupons`, `tp_promotions`, `tp_ajax_save_coupon` |
| **B-06** | **内容电商与分销中台 (Content Hub)** | [`plugins/tradepro-core/inc/admin-content-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-content-hub.php) | 种草笔记、带货好物、达人画像、推广订单、分销提现、全站评价回复 | 社区评测图文审核；买家评价后台即时回复；种草官带货 CVR 与粉丝画像展开；分销订单佣金自动结算 | `post`, `comments`, `tp_affiliates`, `openCreatorProfileModal` |
| **B-07** | **资产财务中台 (Assets Hub)** | [`plugins/tradepro-core/inc/admin-assets-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-assets-hub.php) | 财务流水、资金台账、对账单导出 | 平台总销售额、净实收与待结算款实时核算；交易流水按单号与收支类型精准筛选；一键生成银行级 CSV 对账单 | `tp_ledger`, `tp_ajax_export_statement` |
| **B-08** | **在线客服与坐席中台 (Service Hub)** | [`plugins/tradepro-core/inc/admin-service-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-service-hub.php) | 即时会话、历史会话、快捷短语库、会话转接、超时回复、服务评价 | 客服坐席统一工作台；买家会话双向轮询；一键发送预设 FAQ 短语；转接高级技术组与会话安全归档 | `tp_chat_sessions`, `tp_chat_messages`, `tp_livechat_send_message` |
| **B-09** | **商业智能分析中台 (Analytics Hub)** | [`plugins/tradepro-core/inc/admin-analytics-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-analytics-hub.php) | 交易大盘、商品排行、客户复购率、转化漏斗、流量来源 | 交易转化漏斗模型；爆款商品销量与退款率交叉分析；复购留存热力；支持各维度数据报表导出 CSV | `tp_analytics_cache`, `tp_ajax_export_analytics_trade` |
| **B-10** | **系统底座与安全中台 (System Hub)** | [`plugins/tradepro-core/inc/admin-system-hub.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-system-hub.php)<br>[`plugins/tradepro-core/tradepro-core.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/tradepro-core.php) | 基础配置、协议法规、权限隔离、全局组件防错 | 结算货币符号定义；商城服务条款与隐私政策在线保存生效；剥离原生多余菜单；全局安全挂载 Toast/Modal 兜底脚本 | `tp_settings`, `tp_core_global_admin_head_scripts` |

---

## 四、 底层通信与安全防护层 (API & Security Layer)

| 控制器模块 | 物理文件路径 | 端点数量 / 类型 | 安全防护机制 | 核心职责 |
| :--- | :--- | :---: | :--- | :--- |
| **统一 AJAX 业务控制器** | [`admin-ajax-handlers.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/inc/admin-ajax-handlers.php) | **71+ 个**<br>(涵盖 7 大业务域) | • `current_user_can('manage_options')` 特权校验<br>• `esc_html()` 强制过滤存储型 XSS<br>• 手机号标量防御性断言截取 | 集中处理商品编辑保存、批量备注、订单发货、售后审批、运费模板配置、客户积分变动与报表流式导出 |
| **前台交互通信端点** | [`tradepro/functions.php`](file:///D:/buy/tradepro/functions.php) | **12+ 个**<br>(公开/会员端点) | • `wp_verify_nonce` 防 CSRF 篡改<br>• 优惠券后端重新计算防金额劫持<br>• 防重提交分布式锁 (15s Transient) | 负责前台购物车增删、结算防重提交、买家评价、笔记发布、文章点赞与在线客服即时通信 |
| **全局前端防御组件** | [`tradepro-core.php`](file:///D:/buy/local_env/wordpress/wp-content/plugins/tradepro-core/tradepro-core.php) | **3 个全局 API**<br>(`tpToast`, `tpOpenModal`, `tpCloseModal`) | • 挂载于 `admin_head` 杜绝 ReferenceError 竞态<br>• 动态创建 DOM 挂载点，保障生命周期全程可用 | 为后台全部 10 大子模块提供统一的交互反馈与弹窗调度，杜绝跨页面缺失报错 |

---

## 五、 核心数据模型与映射表 (Data Models)

| 实体名称 | WordPress 底层存储映射 | 主键 / 唯一键 | 核心元数据 (Post Meta / Fields) | 业务用途说明 |
| :--- | :--- | :--- | :--- | :--- |
| **商品实体** | Post Type: `products` | `ID` | `_tp_price` (价格), `_tp_stock` (库存), `_tp_skus` (多规格), `_tp_sales` (销量), `_tp_free_shipping` (包邮标) | 承载商城现货商品，支持单品与多规格阶梯定价 |
| **订单实体** | Post Type: `tp_order` | `ID` / `_tp_order_sn` | `_tp_customer` (买家信息), `_tp_items` (商品快照), `_tp_total` (实付金额), `_tp_status` (状态) | 承载交易全生命周期快照，防篡改与履约溯源 |
| **种草评测** | Post Type: `post` | `ID` | `_tp_author_name` (作者名), `_tp_likes` (点赞), `_tp_views` (浏览量), `_tp_product_id` (关联带货商品) | 内容社区笔记，打通图文内容到商品加购的一跳转化 |
| **商品分类** | Taxonomy: `pcategory` | `term_id` | `name` (分类名), `slug` (别名), `count` (挂载数) | 商品一二级大类层级归属与前端双栏联动筛选 |
| **客户资产** | `wp_users` / Options | `user_id` | `_tp_points` (可用积分), `_tp_growth` (成长值), `_tp_balance` (钱包余额), `_tp_coupons` (券包) | 会员资产储值、积分抵扣与成长等级跃迁台账 |
| **在线客服会话** | Options / Custom Cache | `session_id` | `sender`, `text`, `time`, `unread`, `agent_id` | 即时会话记录与多坐席客服消息双向长轮询流水 |

---

> 💡 **维护提示**：后续新增功能或对外 API 对接时，请优先遵循上述模块划分定位至对应中台文件进行最小粒度扩展。
