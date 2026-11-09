<?php
/**
 * Category Specific Sidebar with Filters
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="ysw-search-vertical-filters" style="color: var(--tp-text); margin-bottom: 30px;">
	<!-- Color Filter (默认展开) -->
	<div class="inner-box filter" style="margin-bottom: 25px;">
		<div class="title" onclick="toggleFilter(this)" style="display: flex; justify-content: space-between; align-items: center; font-family: 'Source Sans Pro', sans-serif; font-size: 16px; font-weight: bold; margin-bottom: 15px; color: var(--tp-text); cursor: pointer;">
			颜色筛选: <span class="toggle-icon" style="color: var(--tp-primary); font-size: 14px;">&#9652;</span>
		</div>
		<div class="filter-container" style="display: block;">
			<ul class="filter-options" style="list-style: none; padding: 0; margin: 0;">
				<?php 
				$symbol = tp_opt( 'tp_currency', '$' );
				$colors = array(
					array('name' => '曜石黑 (Charcoal)', 'slug' => 'black', 'hex' => '#1a1a1a'),
					array('name' => '自然米白 (Natural Oat)', 'slug' => 'white', 'hex' => '#ece7de'),
					array('name' => '干枯玫瑰 (Terracotta)', 'slug' => 'rose', 'hex' => '#c48b71'),
					array('name' => '橄榄绿 (Olive Moss)', 'slug' => 'green', 'hex' => '#556b2f'),
					array('name' => '深邃原木 (Walnut)', 'slug' => 'walnut', 'hex' => '#5c4033'),
					array('name' => '浅沙灰 (Warm Sand)', 'slug' => 'sand', 'hex' => '#d2b48c'),
				);
				foreach($colors as $color): 
				?>
				<li style="margin-bottom: 12px;">
					<label class="tp-filter-label" onclick="tpApplySidebarFilter('color', '<?php echo esc_js($color['slug']); ?>', this)" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; width: 100%; user-select: none;">
						<div style="display: flex; align-items: center;">
							<span class="color-block-outer" style="display: inline-block; width: 16px; height: 16px; border: 1px solid rgba(128,128,128,0.4); margin-right: 10px; border-radius: 50%; flex-shrink: 0; padding: 1px; box-sizing: border-box;">
								<span class="color" style="display: block; width: 100%; height: 100%; border-radius: 50%; background: <?php echo esc_attr($color['hex']); ?>;"></span>
							</span>
							<span class="filter-name" style="font-size: 13px; font-family: 'Source Sans Pro', sans-serif;"><?php echo esc_html($color['name']); ?></span>
						</div>
						<span class="tp-custom-checkbox" style="display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border: 1.5px solid var(--tp-primary); border-radius: 3px; flex-shrink: 0; background: transparent; transition: all 0.2s;"></span>
					</label>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	
	<hr style="border-color: rgba(128,128,128,0.2); margin: 20px 0; border-width: 1px 0 0 0;">

	<!-- Size Filter (默认展开) -->
	<div class="inner-box filter" style="margin-bottom: 25px;">
		<div class="title" onclick="toggleFilter(this)" style="display: flex; justify-content: space-between; align-items: center; font-family: 'Source Sans Pro', sans-serif; font-size: 15px; font-weight: bold; margin-bottom: 15px; color: var(--tp-text); cursor: pointer;">
			尺码规格: <span class="toggle-icon" style="color: var(--tp-primary); font-size: 14px;">&#9652;</span>
		</div>
		<div class="filter-container" style="display: block;">
			<ul class="filter-options" style="list-style: none; padding: 0; margin: 0;">
				<?php 
				$sizes = array(
					array('name' => '标准款 (Standard / Queen)', 'slug' => 'queen'),
					array('name' => '豪华加阔版 (King / Large)', 'slug' => 'king'),
					array('name' => '高定定制尺寸 (Custom Made)', 'slug' => 'custom'),
					array('name' => '单人款 (Single / Twin)', 'slug' => 'single'),
					array('name' => '均码通用 (Free Size)', 'slug' => 'free'),
				);
				foreach($sizes as $size): 
				?>
				<li style="margin-bottom: 12px;">
					<label class="tp-filter-label" onclick="tpApplySidebarFilter('size', '<?php echo esc_js($size['slug']); ?>', this)" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; width: 100%; user-select: none;">
						<div style="display: flex; align-items: baseline;">
							<span class="filter-name" style="font-size: 13px; font-family: 'Source Sans Pro', sans-serif;"><?php echo esc_html($size['name']); ?></span>
						</div>
						<span class="tp-custom-checkbox" style="display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border: 1.5px solid var(--tp-primary); border-radius: 3px; flex-shrink: 0; background: transparent; transition: all 0.2s;"></span>
					</label>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<hr style="border-color: rgba(128,128,128,0.2); margin: 20px 0; border-width: 1px 0 0 0;">

	<!-- Price Filter (默认展开) -->
	<div class="inner-box filter" style="margin-bottom: 25px;">
		<div class="title" onclick="toggleFilter(this)" style="display: flex; justify-content: space-between; align-items: center; font-family: 'Source Sans Pro', sans-serif; font-size: 15px; font-weight: bold; margin-bottom: 15px; color: var(--tp-text); cursor: pointer;">
			价格区间: <span class="toggle-icon" style="color: var(--tp-primary); font-size: 14px;">&#9652;</span>
		</div>
		<div class="filter-container" style="display: block;">
			<ul class="filter-options" style="list-style: none; padding: 0; margin: 0;">
				<?php 
				$prices = array(
					array('name' => $symbol . '0 - ' . $symbol . '100 (入门轻奢)', 'slug' => '0-100', 'min' => 0, 'max' => 100),
					array('name' => $symbol . '100 - ' . $symbol . '300 (热卖精选)', 'slug' => '100-300', 'min' => 100, 'max' => 300),
					array('name' => $symbol . '300 - ' . $symbol . '800 (高端甄选)', 'slug' => '300-800', 'min' => 300, 'max' => 800),
					array('name' => $symbol . '800+ (奢华典藏)', 'slug' => '800-99999', 'min' => 800, 'max' => 99999),
				);
				foreach($prices as $price): 
				?>
				<li style="margin-bottom: 12px;">
					<label class="tp-filter-label" onclick="tpApplySidebarPriceFilter(<?php echo (float)$price['min']; ?>, <?php echo (float)$price['max']; ?>, this)" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; width: 100%; user-select: none;">
						<div style="display: flex; align-items: baseline;">
							<span class="filter-name" style="font-size: 13px; font-family: 'Source Sans Pro', sans-serif;"><?php echo esc_html($price['name']); ?></span>
						</div>
						<span class="tp-custom-checkbox" style="display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border: 1.5px solid var(--tp-primary); border-radius: 3px; flex-shrink: 0; background: transparent; transition: all 0.2s;"></span>
					</label>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</div>

<?php 
// Also load the FEATURED and TRENDING sections below the filters
get_template_part( 'template-parts/sidebar', 'left' ); 
?>

<script>
function toggleFilter(element) {
	var container = element.nextElementSibling;
	var icon = element.querySelector('.toggle-icon');
	if (container.style.display === "none") {
		container.style.display = "block";
		icon.innerHTML = "&#9652;"; // up arrow
	} else {
		container.style.display = "none";
		icon.innerHTML = "&#9662;"; // down arrow
	}
}

// 侧边栏复选框点击交互与商品卡片多维即时联动筛选
var tpActiveFilters = {
	color: [],
	size: [],
	priceMin: 0,
	priceMax: 999999
};

function tpTriggerSidebarFilter() {
	var cards = document.querySelectorAll('.category-grid .tp-card');
	if (!cards.length) return;

	var visibleCount = 0;
	cards.forEach(function(card) {
		var cColor = card.getAttribute('data-color') || '';
		var cSize  = card.getAttribute('data-size') || '';
		var cPrice = parseFloat(card.getAttribute('data-price')) || 0;

		var matchColor = (!tpActiveFilters.color.length) || (tpActiveFilters.color.indexOf(cColor) !== -1);
		var matchSize  = (!tpActiveFilters.size.length) || (tpActiveFilters.size.indexOf(cSize) !== -1);
		var matchPrice = (cPrice >= tpActiveFilters.priceMin && cPrice <= tpActiveFilters.priceMax);

		if (matchColor && matchSize && matchPrice) {
			card.style.display = '';
			visibleCount++;
		} else {
			card.style.display = 'none';
		}
	});

	var countEl = document.querySelector('.items-count');
	if (countEl) {
		countEl.textContent = '筛选结果: 共 ' + visibleCount + ' 件商品';
	}
}

function tpApplySidebarFilter(type, slug, labelEl) {
	var box = labelEl ? labelEl.querySelector('.tp-custom-checkbox') : null;
	var isChecked = box ? (box.getAttribute('data-checked') === '1') : (tpActiveFilters[type].indexOf(slug) !== -1);

	if (isChecked) {
		if (box) {
			box.removeAttribute('data-checked');
			box.style.background = 'transparent';
			box.innerHTML = '';
		}
		tpActiveFilters[type] = tpActiveFilters[type].filter(function(s) { return s !== slug; });
	} else {
		if (box) {
			box.setAttribute('data-checked', '1');
			box.style.background = 'var(--tp-primary)';
			box.innerHTML = '<span style="color:#fff; font-size:12px; font-weight:bold; line-height:1;">✓</span>';
		}
		if (tpActiveFilters[type].indexOf(slug) === -1) {
			tpActiveFilters[type].push(slug);
		}
	}
	tpTriggerSidebarFilter();
}

function tpApplySidebarPriceFilter(minPrice, maxPrice, labelEl) {
	var box = labelEl ? labelEl.querySelector('.tp-custom-checkbox') : null;
	var isChecked = box ? (box.getAttribute('data-checked') === '1') : (tpActiveFilters.priceMin === minPrice && tpActiveFilters.priceMax === maxPrice);
	
	// 单选重置其他价格框
	if (box) {
		document.querySelectorAll('.filter-container .tp-custom-checkbox').forEach(function(b) {
			if (b !== box && b.closest('.inner-box') && b.closest('.inner-box').querySelector('.title') && b.closest('.inner-box').querySelector('.title').textContent.indexOf('价格') !== -1) {
				b.removeAttribute('data-checked');
				b.style.background = 'transparent';
				b.innerHTML = '';
			}
		});
	}

	if (isChecked) {
		if (box) {
			box.removeAttribute('data-checked');
			box.style.background = 'transparent';
			box.innerHTML = '';
		}
		tpActiveFilters.priceMin = 0;
		tpActiveFilters.priceMax = 999999;
	} else {
		if (box) {
			box.setAttribute('data-checked', '1');
			box.style.background = 'var(--tp-primary)';
			box.innerHTML = '<span style="color:#fff; font-size:12px; font-weight:bold; line-height:1;">✓</span>';
		}
		tpActiveFilters.priceMin = minPrice;
		tpActiveFilters.priceMax = maxPrice;
	}
	tpTriggerSidebarFilter();
}
</script>
