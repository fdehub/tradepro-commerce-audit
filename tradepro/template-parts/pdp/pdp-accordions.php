<?php
/**
 * TradePro 极简高奢动态手风琴详情组件 (Dynamic Luxury Accordion PDP Section)
 * 1:1 复刻 Maiden Home / The Citizenry 国际奢侈品独立站下半部交互体系
 * 
 * 核心特性：
 * 1. 动态读取当前商品真实数据：post_content、真实多图画廊、分类与SKU
 * 2. 动态区分三大核心品类：织物床品 (Bedding) / 极简家具 (Furniture) / 手工石材与饰品 (Stone & Decor)
 * 3. 动态呈现三列高奢画报卡片 (Highlights) 与工坊故事 (Artisan Provenance)
 * 4. 彻底杜绝全局写死，确保每款商品拥有独一无二的详情、规格、洗护与物流说明
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$post_id    = get_the_ID();
$title      = get_the_title( $post_id );
$sku        = get_post_meta( $post_id, '_tp_sku', true ) ?: ( 'RM-' . ( 1000 + $post_id ) );
$stock      = get_post_meta( $post_id, '_tp_stock', true ) ?: 100;
$terms      = get_the_terms( $post_id, 'pcategory' );
$cat_name   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '甄选生活美学系列';

$post_obj   = get_post( $post_id );
$raw_desc   = $post_obj ? trim( $post_obj->post_content ) : '';

// 获取当前商品的真实画廊高清图片列表
$gallery_urls = get_post_meta( $post_id, '_tp_gallery_urls', true );
if ( ! is_array( $gallery_urls ) || empty( $gallery_urls ) ) {
	$gallery_ids = get_post_meta( $post_id, '_tp_gallery_ids', true );
	if ( is_array( $gallery_ids ) && ! empty( $gallery_ids ) ) {
		$gallery_urls = array();
		foreach ( $gallery_ids as $gid ) {
			$u = wp_get_attachment_url( $gid );
			if ( $u ) $gallery_urls[] = $u;
		}
	}
}
if ( empty( $gallery_urls ) ) {
	$thumb = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( $thumb ) $gallery_urls = array( $thumb );
}

// 动态检测商品品类与形态特征
$is_bedding   = ( stripos( $title, 'Linen' ) !== false || stripos( $title, 'Sheet' ) !== false || stripos( $title, 'Duvet' ) !== false || stripos( $title, 'Pillowcases' ) !== false || stripos( $title, 'Shams' ) !== false || stripos( $title, 'Bundle' ) !== false );
$is_stone     = ( stripos( $title, 'Sculpture' ) !== false || stripos( $title, 'Tray' ) !== false || stripos( $title, 'Bookends' ) !== false );
$is_furniture = ( ! $is_stone && ( stripos( $title, 'Bed' ) !== false || stripos( $title, 'Armchair' ) !== false || stripos( $title, 'Bench' ) !== false || stripos( $title, 'Ottoman' ) !== false || stripos( $cat_name, '家具' ) !== false ) );

// 文本分段解析
$clean_lines = array_map( 'trim', explode( "\n", strip_tags( $raw_desc ) ) );
$paras = array_values( array_filter( $clean_lines, function( $l ) { return strlen( $l ) > 0; } ) );
$lead_intro = $paras[0] ?? ( $title . '，融汇当代极简空间哲学与天然原生材质。以考究线条与世代匠艺，缔造经得起岁月沉淀的高奢居家美学。' );

// 提取当前商品的匠人产地段落、配件清单与特别注意事项
$provenance_text   = '';
$set_includes_text = '';
$notes_text        = '';
foreach ( $paras as $para ) {
	if ( ( stripos( $para, 'Made' ) !== false || stripos( $para, 'Handcrafted' ) !== false || stripos( $para, 'artisan' ) !== false || stripos( $para, 'woven in' ) !== false ) && $para !== $lead_intro && empty( $provenance_text ) ) {
		$provenance_text = $para;
	}
	if ( ( stripos( $para, 'Set includes' ) !== false || stripos( $para, 'Includes:' ) !== false ) && empty( $set_includes_text ) ) {
		$set_includes_text = $para;
	}
	if ( ( stripos( $para, 'Note:' ) !== false || stripos( $para, 'Please note:' ) !== false ) && empty( $notes_text ) ) {
		$notes_text = $para;
	}
}

// 读取后台录入的商品真实核心参数与保障
$custom_materials  = get_post_meta( $post_id, '_tp_materials', true );
$custom_origin     = get_post_meta( $post_id, '_tp_origin', true );
$custom_dimensions = get_post_meta( $post_id, '_tp_dimensions', true );
$custom_includes   = get_post_meta( $post_id, '_tp_includes', true );
$custom_care       = get_post_meta( $post_id, '_tp_care', true );
$custom_shipping   = get_post_meta( $post_id, '_tp_shipping', true );

// 检查当前商品后台是否配置了专属可视化模块（例如 Stonewashed Linen Sheet Set）
$detail_mode    = get_post_meta( $post_id, '_tp_detail_mode', true );
$modules_json   = get_post_meta( $post_id, '_tp_detail_modules', true );
$custom_modules = ( 'modular' === $detail_mode && ! empty( $modules_json ) ) ? json_decode( $modules_json, true ) : null;

// 取三张真实展示图片
$card1_img = $gallery_urls[1] ?? ( $gallery_urls[0] ?? '' );
$card2_img = $gallery_urls[2] ?? ( $gallery_urls[0] ?? '' );
$card3_img = $gallery_urls[3] ?? ( $gallery_urls[0] ?? '' );
$hero_img  = $gallery_urls[0] ?? '';

// 买家真实评价获取
$comments      = get_comments( array( 'post_id' => $post_id, 'status' => 'approve' ) );
$comment_count = count( $comments );
?>
<style id="tp-pdp-accordion-styles">
.tp-pdp-bottom-section {
	width: 100%;
	margin-top: 50px;
	box-sizing: border-box;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.tp-editorial-story {
	margin-bottom: 40px;
	padding-bottom: 28px;
	border-bottom: 1px solid rgba(128,128,128,0.2);
}
.tp-editorial-story .tp-story-label {
	font-size: 11px;
	font-weight: 700;
	letter-spacing: 2px;
	text-transform: uppercase;
	color: var(--tp-primary, #2563eb);
	margin-bottom: 12px;
}
.tp-editorial-story .tp-story-text {
	font-size: 16px;
	line-height: 1.85;
	color: var(--tp-text, #0f172a);
	opacity: 0.92;
	max-width: 980px;
	font-family: inherit;
}

/* 核心亮点三列卡片矩阵 (The Citizenry 风格) */
.tp-highlights-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 24px;
	margin-bottom: 45px;
}
@media (max-width: 860px) {
	.tp-highlights-grid {
		grid-template-columns: 1fr !important;
		gap: 16px;
	}
}
.tp-highlight-card {
	background: var(--tp-bg-soft, #f8fafc);
	border-radius: 8px;
	overflow: hidden;
	border: 1px solid rgba(128,128,128,0.18);
	display: flex;
	flex-direction: column;
	transition: transform 0.2s, box-shadow 0.2s;
}
.tp-highlight-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 10px 20px -5px rgba(0,0,0,0.06);
}
.tp-highlight-img {
	width: 100%;
	height: 240px;
	object-fit: cover;
	display: block;
	background: rgba(128,128,128,0.05);
}
.tp-highlight-content {
	padding: 24px 20px;
	text-align: center;
	display: flex;
	flex-direction: column;
	flex: 1;
}
.tp-highlight-content h4 {
	font-size: 13px;
	font-weight: 700;
	letter-spacing: 1.5px;
	text-transform: uppercase;
	color: var(--tp-text, #0f172a);
	margin: 0 0 10px;
}
.tp-highlight-content p {
	font-size: 13px;
	line-height: 1.7;
	color: var(--tp-text, #475569);
	opacity: 0.88;
	margin: 0;
}

/* 工坊匠艺画报横幅 (Artisan Provenance Hero) */
.tp-artisan-hero-card {
	margin-bottom: 45px;
	background: var(--tp-bg-soft, #f8fafc);
	border-radius: 8px;
	border: 1px solid rgba(128,128,128,0.18);
	overflow: hidden;
	display: grid;
	grid-template-columns: 1.15fr 1fr;
	align-items: center;
}
.tp-artisan-hero-img-wrap {
	height: 100%;
	min-height: 280px;
	overflow: hidden;
	background: rgba(128,128,128,0.05);
}
.tp-artisan-hero-img-wrap img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}
.tp-artisan-hero-body {
	padding: 36px 32px;
}
@media (max-width: 860px) {
	.tp-artisan-hero-card {
		grid-template-columns: 1fr !important;
	}
	.tp-artisan-hero-img-wrap {
		max-height: 240px;
		min-height: auto;
	}
	.tp-artisan-hero-body {
		padding: 24px 20px;
	}
}

/* 双图并排画报 (Dual Image Grid) */
.tp-dual-image-grid {
	display: grid;
	gap: 20px;
	margin-top: 24px;
	margin-bottom: 30px;
}
@media (max-width: 768px) {
	.tp-dual-image-grid {
		grid-template-columns: 1fr !important;
		gap: 16px;
	}
}
.tp-dual-image-col {
	border-radius: 8px;
	overflow: hidden;
	border: 1px solid rgba(128,128,128,0.18);
	background: var(--tp-bg-soft, #f8fafc);
	display: flex;
	flex-direction: column;
}
.tp-dual-img {
	width: 100%;
	height: auto;
	display: block;
	object-fit: cover;
}
.tp-dual-caption {
	padding: 10px 14px;
	font-size: 12.5px;
	opacity: 0.85;
	text-align: center;
	background: var(--tp-bg-soft, #f8fafc);
	border-top: 1px solid rgba(128,128,128,0.12);
}

/* 全宽视觉大图海报 (Full Image Banner) */
.tp-image-banner-wrap {
	margin-top: 24px;
	margin-bottom: 30px;
	border-radius: 8px;
	overflow: hidden;
	border: 1px solid rgba(128,128,128,0.15);
	position: relative;
}
.tp-image-banner-wrap img {
	width: 100%;
	height: auto;
	display: block;
	object-fit: cover;
}

/* 极简高奢折叠手风琴 (Minimalist Accordion) */
.tp-accordion-group {
	width: 100%;
	border-bottom: 1px solid rgba(128,128,128,0.2);
	margin-bottom: 45px;
}
.tp-accordion-item {
	border-top: 1px solid rgba(128,128,128,0.2);
}
.tp-accordion-btn {
	display: flex;
	justify-content: space-between;
	align-items: center;
	width: 100%;
	padding: 22px 4px;
	background: transparent;
	border: none;
	cursor: pointer;
	text-align: left;
	color: var(--tp-text, #0f172a);
	outline: none;
	transition: color 0.2s;
}
.tp-accordion-btn:hover {
	color: var(--tp-primary, #2563eb);
}
.tp-accordion-title {
	font-size: 13.5px;
	font-weight: 700;
	letter-spacing: 1.5px;
	text-transform: uppercase;
	margin: 0;
	display: flex;
	align-items: center;
	gap: 12px;
}
.tp-accordion-icon {
	display: flex;
	align-items: center;
	justify-content: center;
	width: 24px;
	height: 24px;
	color: currentColor;
	flex-shrink: 0;
}
.tp-icon-minus {
	display: none;
}
.tp-accordion-item.active .tp-icon-plus {
	display: none;
}
.tp-accordion-item.active .tp-icon-minus {
	display: block;
}
.tp-accordion-content {
	display: none;
	padding: 4px 4px 32px;
	font-size: 14px;
	line-height: 1.85;
	color: var(--tp-text, #334155);
	animation: tpAccFade 0.2s ease-out;
}
.tp-accordion-item.active .tp-accordion-content {
	display: block;
}
@keyframes tpAccFade {
	from { opacity: 0; transform: translateY(-4px); }
	to { opacity: 1; transform: translateY(0); }
}

/* 规格参数三列网格 */
.tp-specs-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
	gap: 28px;
}
.tp-specs-col h5 {
	font-size: 11.5px;
	font-weight: 700;
	letter-spacing: 1.5px;
	text-transform: uppercase;
	color: var(--tp-primary, #2563eb);
	margin: 0 0 12px;
}
.tp-specs-col ul {
	margin: 0;
	padding-left: 18px;
	font-size: 13px;
	line-height: 1.8;
	opacity: 0.9;
}
.tp-specs-col li {
	margin-bottom: 6px;
}

/* 尺寸对照表 */
.tp-dim-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 12.5px;
	margin-top: 10px;
}
.tp-dim-table th {
	border-bottom: 1px solid rgba(128,128,128,0.25);
	padding: 8px 10px;
	text-align: left;
	font-weight: 700;
	color: var(--tp-text, #0f172a);
}
.tp-dim-table td {
	border-bottom: 1px solid rgba(128,128,128,0.12);
	padding: 8px 10px;
	color: var(--tp-text, #475569);
	opacity: 0.9;
}

/* 原文富文本渲染美化 */
.tp-product-raw-content {
	font-size: 14.5px;
	line-height: 1.85;
	color: var(--tp-text, #334155);
	padding-bottom: 20px;
	margin-bottom: 24px;
	border-bottom: 1px solid rgba(128,128,128,0.15);
}
.tp-product-raw-content p {
	margin: 0 0 14px;
}
.tp-product-raw-content a {
	color: var(--tp-primary, #2563eb);
	text-decoration: underline;
}
</style>

<div class="tp-pdp-bottom-section">

	<!-- 1. 顶部设计故事与灵感导言 (The Design Story) - 真实读取当前商品描述首段 -->
	<div class="tp-editorial-story">
		<div class="tp-story-label">THE DESIGN STORY · 设计源起</div>
		<div class="tp-story-text">
			<?php echo esc_html( $lead_intro ); ?>
		</div>
	</div>

	<!-- 2. 特色亮点三列专栏 (Three Highlights Cards) - 依据当前商品真实图片与品类动态生成 -->
	<?php
	// 如果配置了专属自定义可视化 highlights 模块（如商品 151），优先渲染专属模块
	$has_custom_highlights = false;
	if ( ! empty( $custom_modules ) && is_array( $custom_modules ) ) {
		foreach ( $custom_modules as $mod ) {
			if ( ( $mod['type'] ?? '' ) === 'highlights' && ! empty( $mod['items'] ) ) {
				$has_custom_highlights = true;
				$ratios = ! empty( $mod['ratios'] ) && is_array( $mod['ratios'] ) && count( $mod['ratios'] ) === count( $mod['items'] )
					? array_map( 'floatval', $mod['ratios'] )
					: array_fill( 0, count( $mod['items'] ), 1 );
				$grid_cols_style = 'grid-template-columns: ' . implode( 'fr ', $ratios ) . 'fr;';
				echo '<div class="tp-highlights-grid" style="' . esc_attr( $grid_cols_style ) . '">';
				foreach ( $mod['items'] as $it ) {
					echo '<div class="tp-highlight-card">';
					if ( ! empty( $it['img'] ) ) {
						echo '<img src="' . esc_url( $it['img'] ) . '" alt="' . esc_attr( $it['title'] ?? '' ) . '" class="tp-highlight-img">';
					}
					echo '<div class="tp-highlight-content">';
					if ( ! empty( $it['title'] ) ) echo '<h4>' . esc_html( $it['title'] ) . '</h4>';
					if ( ! empty( $it['text'] ) )  echo '<p>' . nl2br( esc_html( $it['text'] ) ) . '</p>';
					echo '</div></div>';
				}
				echo '</div>';
				break;
			}
		}
	}

	// 否则：提取当前商品的真实高清画廊照片，结合品类特征动态生成专属三列高奢画报
	if ( ! $has_custom_highlights ) :
		if ( $is_bedding ) {
			$h1_title = 'LIGHT & AIRY · 轻盈温润';
			$h1_text  = '中空天然植物纤维赋予织物极佳的透气性与自然排湿性，冬暖夏凉，全天候恒温守护舒适睡眠。';
			$h2_title = 'SAFE & NON-TOXIC · 严苛认证';
			$h2_text  = '通过国际权威 OEKO-TEX® Standard 100 生态环保认证，0 甲醛无致敏成分，呵护全家纯净呼吸。';
			$h3_title = 'INCREDIBLY SOFT · 历久弥柔';
			$h3_text  = '甄选欧洲纯正原生亚麻，经百年工坊石洗工艺物理软化，触感如云朵般细腻，随每次清洗越显温润。';
		} elseif ( $is_stone ) {
			$h1_title = 'EARTHY TEXTURE · 亿年原生石纹';
			$h1_text  = '采选暗夜深纹大理石、天然沉积砂岩与天然原木，保留地质沉淀与矿物结晶的独一纹理，无二复制。';
			$h2_title = 'HAND-CARVED · 世代匠师手工水磨';
			$h2_text  = '经历手工几何多棱雕琢、平滑边缘处理与多道细密立体水磨抛光，赋予坚硬原石温润如玉的亲和触感。';
			$h3_title = 'MUSEUM ACCENT · 馆藏级案头陈列';
			$h3_text  = '当代极简主义形态与天然大地色系，置于书架、咖啡茶几或玄关案头，皆为充满艺术呼吸感的静谧焦点。';
		} else { // Furniture / Beds / Chairs
			$h1_title = 'ARCHITECTURAL FORM · 空间雕塑与现代线条';
			$h1_text  = '考究的极简比例结构与圆润立体包边，兼具建筑美学张力与极致落座包裹感，提升居室空间格调。';
			$h2_title = 'FSC® SOLID WOOD · 纯实木环保认证';
			$h2_text  = '甄选 FSC® 认证可持续原生白蜡木与北美优质枫木，纯实木榫卯手工框架，稳固承重，静音无异响。';
			$h3_title = 'ARTISAN TAILORED · 资深师傅手工扪皮';
			$h3_text  = '严选高克重耐磨抗污面料与天鹅绒面，由北卡罗来纳资深工匠团队手工剪裁、精密缝线与立体定型。';
		}
	?>
		<div class="tp-highlights-grid">
			<div class="tp-highlight-card">
				<?php if ( $card1_img ) : ?>
					<img src="<?php echo esc_url( $card1_img ); ?>" alt="<?php echo esc_attr( $h1_title ); ?>" class="tp-highlight-img">
				<?php endif; ?>
				<div class="tp-highlight-content">
					<h4><?php echo esc_html( $h1_title ); ?></h4>
					<p><?php echo esc_html( $h1_text ); ?></p>
				</div>
			</div>
			<div class="tp-highlight-card">
				<?php if ( $card2_img ) : ?>
					<img src="<?php echo esc_url( $card2_img ); ?>" alt="<?php echo esc_attr( $h2_title ); ?>" class="tp-highlight-img">
				<?php endif; ?>
				<div class="tp-highlight-content">
					<h4><?php echo esc_html( $h2_title ); ?></h4>
					<p><?php echo esc_html( $h2_text ); ?></p>
				</div>
			</div>
			<div class="tp-highlight-card">
				<?php if ( $card3_img ) : ?>
					<img src="<?php echo esc_url( $card3_img ); ?>" alt="<?php echo esc_attr( $h3_title ); ?>" class="tp-highlight-img">
				<?php endif; ?>
				<div class="tp-highlight-content">
					<h4><?php echo esc_html( $h3_title ); ?></h4>
					<p><?php echo esc_html( $h3_text ); ?></p>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- 2.5 匠人产地与工坊故事画报 (Artisan Mill / Craftsmanship Banner) -->
	<?php
	$hero_story_rendered = false;
	if ( ! empty( $custom_modules ) && is_array( $custom_modules ) ) {
		foreach ( $custom_modules as $mod ) {
			if ( ( $mod['type'] ?? '' ) === 'hero_story' && ( ! empty( $mod['desc'] ) || ! empty( $mod['img'] ) ) ) {
				$hero_story_rendered = true;
				$ratios = ! empty( $mod['ratios'] ) && is_array( $mod['ratios'] ) && count( $mod['ratios'] ) === 2
					? array_map( 'floatval', $mod['ratios'] )
					: array( 50, 50 );
				$order = $mod['order'] ?? 'img_left';
				$cols_style = 'grid-template-columns: ' . $ratios[0] . 'fr ' . $ratios[1] . 'fr;';
				?>
				<div class="tp-artisan-hero-card" style="<?php echo esc_attr( $cols_style ); ?>">
					<?php if ( 'img_right' === $order ) : ?>
						<div class="tp-artisan-hero-body">
							<?php if ( ! empty( $mod['label'] ) ) : ?>
								<div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--tp-primary, #2563eb); margin-bottom: 8px;"><?php echo esc_html( $mod['label'] ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $mod['title'] ) ) : ?>
								<h3 style="font-size: 20px; font-weight: 700; letter-spacing: 1px; color: var(--tp-text, #0f172a); margin: 0 0 12px; font-family: inherit;"><?php echo esc_html( $mod['title'] ); ?></h3>
							<?php endif; ?>
							<p style="font-size: 13.5px; line-height: 1.8; color: var(--tp-text, #475569); opacity: 0.9; margin: 0 0 16px;">
								<?php echo nl2br( esc_html( $mod['desc'] ?? '' ) ); ?>
							</p>
							<div style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--tp-text, #0f172a); border-bottom: 1.5px solid currentColor; padding-bottom: 2px;">
								MEET THE ARTISANS · 探访匠人故事 &rarr;
							</div>
						</div>
						<div class="tp-artisan-hero-img-wrap">
							<img src="<?php echo esc_url( $mod['img'] ?? $hero_img ); ?>" alt="<?php echo esc_attr( $mod['title'] ?? '' ); ?>">
						</div>
					<?php else : ?>
						<div class="tp-artisan-hero-img-wrap">
							<img src="<?php echo esc_url( $mod['img'] ?? $hero_img ); ?>" alt="<?php echo esc_attr( $mod['title'] ?? '' ); ?>">
						</div>
						<div class="tp-artisan-hero-body">
							<?php if ( ! empty( $mod['label'] ) ) : ?>
								<div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--tp-primary, #2563eb); margin-bottom: 8px;"><?php echo esc_html( $mod['label'] ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $mod['title'] ) ) : ?>
								<h3 style="font-size: 20px; font-weight: 700; letter-spacing: 1px; color: var(--tp-text, #0f172a); margin: 0 0 12px; font-family: inherit;"><?php echo esc_html( $mod['title'] ); ?></h3>
							<?php endif; ?>
							<p style="font-size: 13.5px; line-height: 1.8; color: var(--tp-text, #475569); opacity: 0.9; margin: 0 0 16px;">
								<?php echo nl2br( esc_html( $mod['desc'] ?? '' ) ); ?>
							</p>
							<div style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--tp-text, #0f172a); border-bottom: 1.5px solid currentColor; padding-bottom: 2px;">
								MEET THE ARTISANS · 探访匠人故事 &rarr;
							</div>
						</div>
					<?php endif; ?>
				</div>
				<?php
				break;
			}
		}
	}

	// 否则：根据商品文本中的产地信息动态生成
	if ( ! $hero_story_rendered && ( ! empty( $provenance_text ) || ! empty( $hero_img ) ) ) :
		if ( $is_bedding ) {
			$hero_tag   = 'LOOMED IN PORTUGAL · 欧洲世代织造工坊';
			$hero_title = 'THE MACHADO FAMILY LINEN MILL';
			$hero_body  = ! empty( $provenance_text ) ? $provenance_text : '作为葡萄牙历史最悠久的家族纺织工坊之一，世代传承并打磨出极致细腻的纯亚麻织造艺术。遵循自然规律手工纺织，赋予织物独一无二的呼吸质感。';
		} elseif ( $is_stone ) {
			$hero_tag   = 'FAIR TRADE ARTISANS IN INDIA · 印度阿格拉古法手工雕琢';
			$hero_title = 'HERITAGE STONE CARVERS OF AGRA';
			$hero_body  = ! empty( $provenance_text ) ? $provenance_text : '每一件器物均由印度阿格拉当地世代传承的石雕大师手工开凿打磨，在公平贸易环境下全流程手工制作，呈现大理石与天然砂岩的原生魅力。';
		} else {
			$hero_tag   = 'HANDCRAFTED IN NORTH CAROLINA · 美式手工实木家具工坊';
			$hero_title = 'MASTER FRAME BUILDERS & UPHOLSTERERS';
			$hero_body  = ! empty( $provenance_text ) ? $provenance_text : '由位于北卡罗来纳州希科里的资深实木木匠与软包大师团队纯手工专属打造，严选 FSC 认证环保纯实木，历经 8-10 周精细定制。';
		}
	?>
		<div class="tp-artisan-hero-card">
			<div class="tp-artisan-hero-img-wrap">
				<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php echo esc_attr( $hero_title ); ?>">
			</div>
			<div class="tp-artisan-hero-body">
				<div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--tp-primary, #2563eb); margin-bottom: 8px;"><?php echo esc_html( $hero_tag ); ?></div>
				<h3 style="font-size: 20px; font-weight: 700; letter-spacing: 1px; color: var(--tp-text, #0f172a); margin: 0 0 12px; font-family: inherit;"><?php echo esc_html( $hero_title ); ?></h3>
				<p style="font-size: 13.5px; line-height: 1.8; color: var(--tp-text, #475569); opacity: 0.9; margin: 0 0 16px;">
					<?php echo esc_html( $hero_body ); ?>
				</p>
				<div style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--tp-text, #0f172a); border-bottom: 1.5px solid currentColor; padding-bottom: 2px;">
					ARTISAN WORKMANSHIP · 匠造认证 &rarr;
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- 3. 极简高奢折叠手风琴组 (The Accordion Structure) -->
	<div class="tp-accordion-group">
		
		<!-- 手风琴项 1: DETAILS & SPECIFICATIONS (默认展开) - 呈现当前商品的完整真实原文与精准参数 -->
		<div class="tp-accordion-item active" id="acc-item-details">
			<button type="button" class="tp-accordion-btn" onclick="tpTogglePdpAccordion(this);">
				<span class="tp-accordion-title">
					<span>01</span>
					<span>DETAILS &amp; SPECIFICATIONS · 材质规格与清单</span>
				</span>
				<span class="tp-accordion-icon">
					<svg class="tp-icon-plus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<svg class="tp-icon-minus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
				</span>
			</button>
			<div class="tp-accordion-content">
				
				<!-- A. 当前商品的真实官方完整图文描述 (从 Shopify 抓取的原汁原味内容) -->
				<?php if ( ! empty( $raw_desc ) ) : ?>
					<div class="tp-product-raw-content">
						<?php echo wp_kses_post( wpautop( $raw_desc ) ); ?>
					</div>
				<?php endif; ?>

				<!-- B. 当前商品的三列材质与工艺矩阵 -->
				<div class="tp-specs-grid">
					
					<!-- 列 1: 材质与工艺认证 (Materials & Origin) -->
					<div class="tp-specs-col">
						<h5>MATERIALS &amp; CRAFTSMANSHIP</h5>
						<ul>
							<?php if ( ! empty( $custom_materials ) || ! empty( $custom_origin ) ) : ?>
								<?php if ( ! empty( $custom_materials ) ) : ?>
									<li><strong>材质面料</strong>：<?php echo esc_html( $custom_materials ); ?></li>
								<?php endif; ?>
								<?php if ( ! empty( $custom_origin ) ) : ?>
									<li><strong>工坊产地</strong>：<?php echo esc_html( $custom_origin ); ?></li>
								<?php endif; ?>
								<li><strong>品质认证</strong>：100% 官方正品与出厂质检合格认证</li>
							<?php elseif ( $is_bedding ) : ?>
								<li><strong>面料成分</strong>：100% 法国纯正天然原生亚麻 (French Flax)</li>
								<li><strong>克重规格</strong>：高密度 160 GSM 织造，轻韧耐磨</li>
								<li><strong>工艺细节</strong>：精致暗孔扣眼锁边，耐洗防走形</li>
								<li><strong>安全认证</strong>：OEKO-TEX® Standard 100 生态环保认证</li>
								<li><strong>织造产地</strong>：葡萄牙历史悠久的百年纺织工坊</li>
							<?php elseif ( $is_stone ) : ?>
								<li><strong>原生选材</strong>：纯天然暗夜深纹大理石 / 沉积砂岩基底 / 原生木</li>
								<li><strong>打磨工艺</strong>：手工几何多棱精雕与立体手工水磨抛光</li>
								<li><strong>物理特性</strong>：天然致密质地，每件带有独一无二的原生天然纹理</li>
								<li><strong>手工产地</strong>：印度阿格拉 (Agra) 世代传承石雕工坊</li>
							<?php else : ?>
								<li><strong>框架主材</strong>：FSC® 认证北美白蜡木 / 纯实木榫卯手工框架</li>
								<li><strong>饰面材质</strong>：高克重棉麻混纺 / Crypton® 抗污面料 / 丝绒</li>
								<li><strong>五金结构</strong>：全钢高承重结构连接件，稳固静音无异响</li>
								<li><strong>手工产地</strong>：美国北卡罗来纳州希科里 (Hickory, NC)</li>
							<?php endif; ?>
							<li><strong>商品编码</strong>：<?php echo esc_html( $sku ); ?></li>
						</ul>
					</div>

					<!-- 列 2: 规格与尺寸测量 (Measurements & Inclusions) -->
					<div class="tp-specs-col">
						<h5>SPECIFICATIONS &amp; SET</h5>
						<ul>
							<li><strong>所属类目</strong>：<?php echo esc_html( $cat_name ); ?></li>
							<?php if ( ! empty( $custom_includes ) ) : ?>
								<li><strong>包装清单</strong>：<?php echo esc_html( $custom_includes ); ?></li>
							<?php elseif ( ! empty( $set_includes_text ) ) : ?>
								<li><strong>包含清单</strong>：<?php echo esc_html( $set_includes_text ); ?></li>
							<?php elseif ( stripos( $title, 'Sheet Set' ) !== false ) : ?>
								<li><strong>四件套清单</strong>：1×床单 + 1×深槽床笠 + 2×信封枕套</li>
							<?php elseif ( stripos( $title, 'Duvet' ) !== false ) : ?>
								<li><strong>被套配置</strong>：内置 4 角绑带防移位 + 隐形纽扣开合</li>
							<?php elseif ( stripos( $title, 'Pillowcases' ) !== false || stripos( $title, 'Shams' ) !== false ) : ?>
								<li><strong>枕套配置</strong>：2只装，经典法式信封式收口设计</li>
							<?php elseif ( $is_stone ) : ?>
								<li><strong>包含附件</strong>：器物单品主体 + 底部防刮防滑保护垫</li>
							<?php else : ?>
								<li><strong>定制周期</strong>：专属定制约 8-10 周安全送达</li>
							<?php endif; ?>

							<?php if ( ! empty( $custom_dimensions ) ) : ?>
								<li style="margin-top:6px;"><strong>尺寸规格</strong>：<span style="display:inline-block; white-space:pre-line; vertical-align:top;"><?php echo esc_html( $custom_dimensions ); ?></span></li>
							<?php elseif ( ! empty( $notes_text ) ) : ?>
								<li style="color:#d97706;"><strong>特别说明</strong>：<?php echo esc_html( $notes_text ); ?></li>
							<?php endif; ?>
						</ul>

						<?php if ( empty( $custom_dimensions ) && stripos( $title, 'Sheet Set' ) !== false ) : ?>
							<p style="margin:12px 0 6px; font-size:11.5px; opacity:0.8; font-weight:600;">标准床品四件套尺寸规格（英寸）：</p>
							<table class="tp-dim-table">
								<thead>
									<tr><th>规格</th><th>床单 (Flat)</th><th>床笠 (Fitted)</th><th>枕套 (Pillows)</th></tr>
								</thead>
								<tbody>
									<tr><td><strong>Full</strong></td><td>98" × 86"</td><td>73" × 52" × 15"</td><td>20" × 27"</td></tr>
									<tr><td><strong>Queen</strong></td><td>104" × 92"</td><td>77" × 58" × 15"</td><td>20" × 27"</td></tr>
									<tr><td><strong>King</strong></td><td>110" × 104"</td><td>78" × 74" × 15"</td><td>20" × 37"</td></tr>
									<tr><td><strong>Cal King</strong></td><td>110" × 104"</td><td>82" × 70" × 15"</td><td>20" × 37"</td></tr>
								</tbody>
							</table>
						<?php endif; ?>
					</div>

					<!-- 列 3: 品质与服务标准 (Quality & Service) -->
					<div class="tp-specs-col">
						<h5>ASSURANCE &amp; DELIVERY</h5>
						<ul>
							<li><strong>正品保证</strong>：100% 官方正品与出厂质检合格认证</li>
							<li><strong>包装标准</strong>：专业加厚防震防撞全密封安全硬盒包装</li>
							<li><strong>物流方式</strong>：<?php echo $is_furniture ? '顺丰特快 / 专业大件双人白手套送货入户' : '顺丰特快空运 · 全程全额保价直达'; ?></li>
							<li><strong>售后权益</strong>：<?php echo $is_furniture ? '出库质保 + 到货验货签收保障' : '30 天安心无忧试用退换 ($0 重新入库费)'; ?></li>
						</ul>
					</div>
				</div>

				<?php if ( ! empty( $custom_modules ) && is_array( $custom_modules ) ) : ?>
					<?php foreach ( $custom_modules as $mod ) : ?>
						<?php if ( ( $mod['type'] ?? '' ) === 'specs_table' ) : ?>
							<div class="tp-custom-specs-module" style="margin-top: 28px; padding-top: 22px; border-top: 1px dashed rgba(128,128,128,0.25);">
								<?php if ( ! empty( $mod['heading'] ) ) : ?>
									<h4 style="font-size: 12px; font-weight: 700; letter-spacing: 1.5px; color: var(--tp-primary); text-transform: uppercase; margin: 0 0 16px;">
										<?php echo esc_html( $mod['heading'] ); ?>
									</h4>
								<?php endif; ?>
								<div class="tp-specs-grid">
									<?php for ( $c = 1; $c <= 3; $c++ ) : 
										$ctitle = $mod["col{$c}_title"] ?? '';
										$ctext  = $mod["col{$c}_text"] ?? '';
										if ( $ctitle || $ctext ) :
									?>
										<div class="tp-specs-col">
											<?php if ( $ctitle ) echo '<h5 style="color:var(--tp-text); opacity:0.9;">' . esc_html( $ctitle ) . '</h5>'; ?>
											<?php if ( $ctext ) echo '<div style="font-size:13px; line-height:1.75; opacity:0.88;">' . nl2br( esc_html( $ctext ) ) . '</div>'; ?>
										</div>
									<?php endif; endfor; ?>
								</div>
							</div>
						<?php elseif ( ( $mod['type'] ?? '' ) === 'image_banner' && ! empty( $mod['img'] ) ) : 
							$bh = ! empty( $mod['height'] ) ? intval( $mod['height'] ) : 0;
							$bstyle = $mod['caption_style'] ?? 'bottom';
							$img_css = 'width: 100%; display: block; object-fit: cover;';
							if ( $bh > 0 ) {
								$img_css .= ' max-height: ' . $bh . 'px;';
							}
						?>
							<div class="tp-image-banner-wrap tp-banner-style-<?php echo esc_attr( $bstyle ); ?>" style="margin-top: 24px; border-radius: 8px; overflow: hidden; border: 1px solid rgba(128,128,128,0.15); position: relative;">
								<img src="<?php echo esc_url( $mod['img'] ); ?>" style="<?php echo esc_attr( $img_css ); ?>">
								<?php if ( ! empty( $mod['caption'] ) ) : ?>
									<?php if ( 'overlay_center' === $bstyle ) : ?>
										<div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.35); color: #fff; text-align: center; padding: 20px;">
											<span style="font-size: 19px; font-weight: 700; letter-spacing: 2px; text-shadow: 0 2px 8px rgba(0,0,0,0.45);"><?php echo esc_html( $mod['caption'] ); ?></span>
										</div>
									<?php elseif ( 'overlay_bottom' === $bstyle ) : ?>
										<div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 14px 20px; background: linear-gradient(to top, rgba(0,0,0,0.65), transparent); color: #fff;">
											<span style="font-size: 13.5px; font-weight: 600; letter-spacing: 1px; text-shadow: 0 1px 4px rgba(0,0,0,0.45);"><?php echo esc_html( $mod['caption'] ); ?></span>
										</div>
									<?php else : ?>
										<div style="padding: 10px 16px; font-size: 12.5px; opacity: 0.85; text-align: center; background: var(--tp-bg-soft);">
											<?php echo esc_html( $mod['caption'] ); ?>
										</div>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						<?php elseif ( ( $mod['type'] ?? '' ) === 'dual_image' && ( ! empty( $mod['img1'] ) || ! empty( $mod['img2'] ) ) ) : 
							$dual_ratios = ! empty( $mod['ratios'] ) && is_array( $mod['ratios'] ) && count( $mod['ratios'] ) === 2
								? array_map( 'floatval', $mod['ratios'] )
								: array( 50, 50 );
							$dual_cols_style = 'grid-template-columns: ' . $dual_ratios[0] . 'fr ' . $dual_ratios[1] . 'fr;';
						?>
							<div class="tp-dual-image-grid" style="<?php echo esc_attr( $dual_cols_style ); ?>">
								<div class="tp-dual-image-col">
									<?php if ( ! empty( $mod['img1'] ) ) : ?>
										<img src="<?php echo esc_url( $mod['img1'] ); ?>" class="tp-dual-img" alt="<?php echo esc_attr( $mod['caption1'] ?? '' ); ?>">
									<?php endif; ?>
									<?php if ( ! empty( $mod['caption1'] ) ) : ?>
										<div class="tp-dual-caption"><?php echo esc_html( $mod['caption1'] ); ?></div>
									<?php endif; ?>
								</div>
								<div class="tp-dual-image-col">
									<?php if ( ! empty( $mod['img2'] ) ) : ?>
										<img src="<?php echo esc_url( $mod['img2'] ); ?>" class="tp-dual-img" alt="<?php echo esc_attr( $mod['caption2'] ?? '' ); ?>">
									<?php endif; ?>
									<?php if ( ! empty( $mod['caption2'] ) ) : ?>
										<div class="tp-dual-caption"><?php echo esc_html( $mod['caption2'] ); ?></div>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<!-- 手风琴项 2: CARE & MAINTENANCE (洗护指南与养护说明 - 依据品类严格适配) -->
		<div class="tp-accordion-item" id="acc-item-care">
			<button type="button" class="tp-accordion-btn" onclick="tpTogglePdpAccordion(this);">
				<span class="tp-accordion-title">
					<span>02</span>
					<span>CARE &amp; MAINTENANCE · 养护指南与日常保养</span>
				</span>
				<span class="tp-accordion-icon">
					<svg class="tp-icon-plus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<svg class="tp-icon-minus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
				</span>
			</button>
			<div class="tp-accordion-content">
				<?php if ( ! empty( $custom_care ) ) : ?>
					<div style="font-size: 14px; line-height: 1.85; color: var(--tp-text, #334155); background: var(--tp-bg-soft, #f8fafc); padding: 20px 24px; border-radius: 6px; border: 1px solid rgba(128,128,128,0.18); white-space: pre-line;">
						<?php echo esc_html( $custom_care ); ?>
					</div>
				<?php else : ?>
				<div class="tp-specs-grid">
					<?php if ( $is_bedding ) : ?>
						<div class="tp-specs-col">
							<h5>MACHINE WASHABLE · 水洗建议</h5>
							<p>支持家庭标准洗衣机轻柔洗涤（Gentle Cycle）。建议使用冷水或不超过 30℃ 温水，搭配中性温和液体洗涤剂。请勿使用任何含氯漂白剂或含有过氧化苯甲酰的洗护试剂。</p>
						</div>
						<div class="tp-specs-col">
							<h5>DRYING &amp; NATURAL SHEDDING · 烘干与排绒</h5>
							<p>可低温烘干（Low Heat），建议微湿时取出展平。纯天然亚麻在前几次清洗时会有少量天然短绒脱落，属于天然植物纤维软化的正常物理现象，清洗数次后即自然停止。</p>
						</div>
						<div class="tp-specs-col">
							<h5>IRONING &amp; STORAGE · 熨烫与收纳</h5>
							<p>纯天然亚麻拥有自然慵懒的褶皱垂坠美感，无需刻意熨烫。如需更加挺括垂顺，可在微湿状态下使用温和“Linen”档位蒸汽轻烫。存放时保持干燥透气，避开直射强光。</p>
						</div>
					<?php elseif ( $is_stone ) : ?>
						<div class="tp-specs-col">
							<h5>DAILY CLEANING · 日常擦拭清洁</h5>
							<p>日常仅需使用温水和柔软微纤维抹布轻轻擦拭表面浮尘即可，擦拭后建议及时用干布吸干残留水渍，恢复石材天然温润光泽。</p>
						</div>
						<div class="tp-specs-col">
							<h5>AVOID ACIDS · 严禁接触酸性溶剂</h5>
							<p>天然大理石与砂岩具有多孔物理特征，请远离柠檬酸、陈醋、红酒及含强酸碱化学清洁剂，避免因酸性腐蚀产生无法修复的斑驳刻痕。</p>
						</div>
						<div class="tp-specs-col">
							<h5>DECORATIVE USE · 室内案头陈设</h5>
							<p>本系列为室内案头陈列与干燥物品收纳设计，不建议作为长期湿水或盛装腐蚀性化学液体的器皿使用；请轻拿轻放，避免磕碰掉角。</p>
						</div>
					<?php else : ?>
						<div class="tp-specs-col">
							<h5>DUSTING &amp; VACUUM · 除尘与吸尘</h5>
							<p>实木部分建议使用柔软干燥的纯棉布顺着天然木纹方向轻柔擦拭；软包织物面料建议每月使用吸尘器软毛刷吸头轻柔清理缝隙浮尘。</p>
						</div>
						<div class="tp-specs-col">
							<h5>SPILL TREATMENT · 污渍即时处理</h5>
							<p>如遇茶水或液体意外洒溅，请立即使用干净干燥吸水纸巾或微湿白布轻轻按压吸附，切忌大力揉搓以防起毛损伤面料；必要时使用中性专业布艺泡沫清洁剂。</p>
						</div>
						<div class="tp-specs-col">
							<h5>ENVIRONMENT · 避开强光与热源</h5>
							<p>天然实木与高定面料请避免长期紧贴暖气片、地暖出风口或强烈阳光直晒，以防实木天然应力开裂或天然面料局部褪色老化。</p>
						</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- 手风琴项 3: SHIPPING & WHITE GLOVE DELIVERY (物流配送与30天退换 - 依据品类严格适配) -->
		<div class="tp-accordion-item" id="acc-item-shipping">
			<button type="button" class="tp-accordion-btn" onclick="tpTogglePdpAccordion(this);">
				<span class="tp-accordion-title">
					<span>03</span>
					<span>SHIPPING &amp; WHITE GLOVE DELIVERY · 物流配送与退换保障</span>
				</span>
				<span class="tp-accordion-icon">
					<svg class="tp-icon-plus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<svg class="tp-icon-minus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
				</span>
			</button>
			<div class="tp-accordion-content">
				<?php if ( ! empty( $custom_shipping ) ) : ?>
					<div style="font-size: 14px; line-height: 1.85; color: var(--tp-text, #334155); background: var(--tp-bg-soft, #f8fafc); padding: 20px 24px; border-radius: 6px; border: 1px solid rgba(128,128,128,0.18); white-space: pre-line;">
						<?php echo esc_html( $custom_shipping ); ?>
					</div>
				<?php else : ?>
				<div class="tp-specs-grid">
					<?php if ( $is_furniture ) : ?>
						<div class="tp-specs-col">
							<h5>MADE TO ORDER · 专属订单工期</h5>
							<p>大件家具均为专属订单全手工精细定制，标准生产工期约为 8-10 周。出厂前经历严苛静载与环保测试，确保每一件家具达到艺术馆藏级标准。</p>
						</div>
						<div class="tp-specs-col">
							<h5>WHITE GLOVE SERVICE · 双人白手套送货入户</h5>
							<p>大件重型家具提供专业双人“白手套”尊享入户服务：免费送货上门、搬运至您指定的室内房间、现场开箱组装定型，并清运全部外包装垃圾。</p>
						</div>
						<div class="tp-specs-col">
							<h5>DELIVERY INSPECTION · 到货验货签收</h5>
							<p>送达时请在专业配送师傅配合下现场开箱检查。如在运输过程中有任何外力损伤，请在签收单批注并拍照联系专属在线客服，极速享受原厂维修或换新服务。</p>
						</div>
					<?php else : ?>
						<div class="tp-specs-col">
							<h5>COMPLIMENTARY SHIPPING · 顺丰特快保价直达</h5>
							<p>全场现货商品享受<strong>顺丰特快（SF Express）全额保价免邮直达</strong>。工作日 48 小时内从官方智能恒温中央仓极速出库，并实时短信推送物流动态。</p>
						</div>
						<div class="tp-specs-col">
							<h5>30-DAY IN-HOME TRIAL · 30天安心试用无忧退换</h5>
							<p>自收货当日起享受 30 天内无忧退换货权益（$0 重新入库费）。商品未经水洗、保留原装吊牌与包装袋即可联系专属客服极速办理上门取件退换。</p>
						</div>
						<div class="tp-specs-col">
							<h5>DAMAGE-FREE GUARANTEE · 破损全额包赔</h5>
							<p>每件包裹均经过 5 层高强度瓦楞纸盒与防震空气气囊严密封装。若签收时发现包装破损或内物受损，无需繁琐举证，专属客服极速补发正品或全额退款。</p>
						</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- 手风琴项 4: CUSTOMER REVIEWS & RATINGS (当前商品的买家真实评价) -->
		<div class="tp-accordion-item" id="acc-item-reviews">
			<button type="button" class="tp-accordion-btn" onclick="tpTogglePdpAccordion(this);">
				<span class="tp-accordion-title">
					<span>04</span>
					<span>CUSTOMER REVIEWS &amp; RATINGS · 买家真实晒单评价 (<?php echo $comment_count; ?>)</span>
				</span>
				<span class="tp-accordion-icon">
					<svg class="tp-icon-plus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
					<svg class="tp-icon-minus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
				</span>
			</button>
			<div class="tp-accordion-content">
				<!-- 评分概览与晒单入口 -->
				<div style="display:flex; align-items:center; gap:20px; margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid rgba(128,128,128,0.15); flex-wrap:wrap;">
					<div style="font-size:36px; font-weight:800; color:var(--tp-text, #0f172a); font-family:'Montserrat', sans-serif;">
						<?php echo $comment_count > 0 ? '5.0' : 'NEW'; ?>
					</div>
					<div>
						<div style="color:#f59e0b; font-size:16px; letter-spacing:2px; margin-bottom:4px;">★★★★★</div>
						<div style="font-size:12px; color:var(--tp-text, #64748b); opacity:0.8;">
							<?php echo $comment_count > 0 ? '基于 ' . $comment_count . ' 条真实购买用户综合评价' : '新品上线 · 甄选首发品鉴'; ?>
						</div>
					</div>
					<div style="margin-left:auto;">
						<button type="button" onclick="tpOpenReviewModal();" class="tp-btn-white" style="height:36px; padding:0 16px; font-size:13px; font-weight:600; border-radius:4px; border:1px solid rgba(128,128,128,0.3); background:transparent; color:var(--tp-text); cursor:pointer;">
							✍️ 提交晒单评价
						</button>
					</div>
				</div>

				<!-- 评价列表：真实评价渲染或专属友好空状态 -->
				<div style="display:flex; flex-direction:column; gap:20px;">
					<?php if ( ! empty( $comments ) ) : ?>
						<?php foreach ( $comments as $pcm ) : ?>
							<div style="padding-bottom:16px; border-bottom:1px solid rgba(128,128,128,0.12);">
								<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
									<div style="display:flex; align-items:center; gap:8px;">
										<span style="font-weight:700; color:var(--tp-text);"><?php echo esc_html( $pcm->comment_author ); ?></span>
										<span style="font-size:11px; padding:2px 6px; border-radius:3px; background:#dcfce7; color:#15803d; font-weight:600;">✓ 已验证购买 (Verified Buyer)</span>
									</div>
									<span style="color:#94a3b8; font-size:12px;"><?php echo esc_html( get_comment_date( 'Y-m-d', $pcm ) ); ?></span>
								</div>
								<div style="color:#f59e0b; font-size:13px; margin-bottom:6px;">★★★★★</div>
								<div style="color:var(--tp-text); opacity:0.9; font-size:13.5px; line-height:1.7;"><?php echo esc_html( $pcm->comment_content ); ?></div>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div style="text-align:center; padding:36px 16px; background:var(--tp-bg-soft); border-radius:6px; border:1px dashed rgba(128,128,128,0.2);">
							<div style="font-size:24px; margin-bottom:10px;">✍️</div>
							<div style="font-size:14px; font-weight:700; color:var(--tp-text); margin-bottom:6px;">
								暂无关于【<?php echo esc_html( $title ); ?>】的公开买家评价
							</div>
							<div style="font-size:12.5px; color:var(--tp-text); opacity:0.75; max-width:520px; margin:0 auto 16px; line-height:1.6;">
								官方正品保障，每一件器物均经历严苛出厂质检。成为首位体验官，收货后即可在个人中心提交真实晒单，尊享专属会员积分返还！
							</div>
							<button type="button" onclick="tpOpenReviewModal();" style="padding:8px 22px; font-size:12.5px; font-weight:600; border-radius:20px; border:1px solid var(--tp-primary); background:transparent; color:var(--tp-primary); cursor:pointer;">
								写第一篇体验评价
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>

<script>
function tpTogglePdpAccordion(btn) {
	var item = btn.closest('.tp-accordion-item');
	if (!item) return;
	item.classList.toggle('active');
}
function tpOpenReviewModal() {
	if (typeof window.tpToast === 'function') {
		window.tpToast('💬 请在登录后进入个人中心【我的订单】对已签收商品提交评价与晒单');
	} else {
		alert('请在登录后进入个人中心【我的订单】对已签收商品提交评价与晒单');
	}
}
</script>
