# TradePro 电商主题 v0.2

自研电商主题(经典主题 + 自定义页面模板,无插件依赖)。仿大型电商站布局:顶部通告条 + 三栏 Header(Logo/搜索/购物车) + 主轮播 + 促销图标条 + 热销产品轮播 + 分类大图 + 分类圆图网格 + 品牌故事 + 黑色页脚。

## 结构

```
tradepro/
├── style.css                主题头信息 + 全部样式(粉色 #ee03dd 主色)
├── functions.php            主题设置 / 产品类型 / 价格字段 / 购物车 / 结账 / 询盘
├── inc/customizer.php       自定义器:联系方式 / 商店 / 促销条 / 轮播 / 分类大图 / 文案 / 社交
├── header.php               通告条 + Logo + 搜索 + 购物车 + 导航
├── footer.php               黑底页脚 + 订阅 + 社交 + WhatsApp 悬浮
├── index.php / page.php / single.php   博客与页面
├── archive-products.php     产品列表(网格 + 分页)
├── taxonomy-pcategory.php   分类页
├── single-products.php      产品详情(图 + 价格 + 数量 + 加购 + 询盘/WhatsApp)
├── template-home.php        电商首页(轮播 + 促销条 + 热销 + 分类 + 新品 + 品牌故事)
├── template-cart.php        购物车(数量增减 / 删除 / 合计)
├── template-checkout.php    结账(地址表单 + 订单摘要)
├── template-thankyou.php    感谢页(订单号)
├── template-contact.php     询盘联系页
├── template-parts/inquiry-form.php  询盘表单(蜜罐防垃圾)
└── assets/js/main.js        轮播 / 移动菜单 / 加购 AJAX / 购物车操作
```

## 使用

1. 上传到 `wp-content/themes/tradepro` 并启用
2. 外观 → 自定义 → TradePro 主题设置:填联系方式 / 轮播图 / 分类大图 / 促销条文案
3. 页面:首页选"电商首页(Home)"并设为静态首页;另建 Cart / Checkout / Thank You 页分别选对应模板
4. 产品后台自动出现"产品"菜单:添加产品,右侧填售价/原价/SKU,勾"热销/推荐"进首页轮播
5. 产品分类编辑页可填分类图片(首页圆图网格用)
6. 外观 → 菜单:配置主导航和页脚导航

## 购物车说明

- 购物车存 PHP session(免 cookie 容量限制),AJAX 加购/改数量/删除
- 结账生成订单(后台"订单"菜单可查)+ 邮件通知,付款流程为线下确认(结账页有提示)
- 将来接 WooCommerce/Stripe 收款:产品 slug 已是复数 `products`,不冲突

## 数据/安全说明

- 产品类型 slug 用 `products`(复数),分类 `pcategory`,避免与 WooCommerce 冲突
- 询盘/结账表单走 `admin-post.php` + nonce + 蜜罐,无插件
- 主题不引入任何前端框架,全原生 CSS/JS

## 待开发(路线图)

- [ ] 产品参数表自定义字段(前台 spec 表格)
- [ ] 产品图片画廊(多图)
- [ ] 多语言方案(Polylang 兼容)
- [ ] 询盘记录存数据库(后台可查)
- [ ] SEO 结构化数据(schema.org Product)
- [ ] 在线收款(Stripe / PayPal)
- [ ] 授权码激活系统(销售用)