<style id="tp-m-comm-styles">
#tp-m-community-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-m-feed-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
.tp-m-feed-title {
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端种草内容社区视图 (Mobile Community Feeds View)
 * 基于真实 WordPress 文章动态渲染
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
?>
<div class="tp-m-container" id="tp-m-community-view">
    <!-- 顶部导航栏 (关注 / 推荐 / 同城 + ➕发布) -->
    <div style="position:sticky; top:0; z-index:100; background:var(--tp-bg-soft); border-bottom:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; padding:10px 16px;">
        <div style="display:flex; gap:18px; font-size:15px; font-weight:700;" id="m-comm-tabs">
            <span class="m-comm-tab" data-tab="follow" style="color:var(--tp-text); opacity:0.65; cursor:pointer;" onclick="switchMCommunityTab('follow', this);">关注</span>
            <span class="m-comm-tab active" data-tab="recommend" style="color:var(--tp-primary); position:relative; cursor:pointer;" onclick="switchMCommunityTab('recommend', this);">
                推荐
                <span id="m-comm-indicator" style="position:absolute; bottom:-6px; left:20%; width:60%; height:3px; background:var(--tp-primary); border-radius:2px;"></span>
            </span>
            <span class="m-comm-tab" data-tab="nearby" style="color:var(--tp-text); opacity:0.65; cursor:pointer;" onclick="switchMCommunityTab('nearby', this);">同城</span>
        </div>
        <button type="button" onclick="openMPublishDrawer();" style="background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:16px; padding:5px 12px; font-size:12px; font-weight:700; display:flex; align-items:center; gap:4px; cursor:pointer;">
            <span>➕</span> 发布
        </button>
    </div>

    <!-- 双列小红书式瀑布流卡片 (动态查询真实 WordPress 文章) -->
    <div class="tp-m-feed-grid" style="padding:12px 8px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">
        <?php
        $m_feed_query = new WP_Query( array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'orderby'        => 'date',
            'order'          => 'DESC'
        ) );

        if ( $m_feed_query->have_posts() ) :
            while ( $m_feed_query->have_posts() ) :
                $m_feed_query->the_post();
                $m_pid    = get_the_ID();
                $m_thumb  = get_the_post_thumbnail_url( $m_pid, 'medium' ) ?: tp_opt( 'tp_home_hero_img' );
                $m_likes  = (int) get_post_meta( $m_pid, '_tp_likes', true );
                $m_author = get_post_meta( $m_pid, '_tp_author_name', true ) ?: get_the_author();
                $m_author_id = get_post_field( 'post_author', $m_pid );
                $m_tags   = wp_get_post_tags( $m_pid );
                $m_tag_names = ! empty( $m_tags ) ? wp_list_pluck( $m_tags, 'name' ) : array();
                $m_location  = get_post_meta( $m_pid, '_tp_location', true ) ?: get_post_meta( $m_pid, '_tp_city', true );
                if ( ! $m_location ) {
                    $workshop_locations = array( '杭州·西溪工坊', '景德镇·陶溪川', '苏州·吴中手作', '上海·M50艺术区' );
                    $m_location = $workshop_locations[ $m_pid % count( $workshop_locations ) ];
                }
                $is_creator_featured = (int) get_post_meta( $m_pid, '_tp_featured_creator', true ) || ( $m_likes >= 10 );
        ?>
        <div class="tp-m-feed-card" data-author="<?php echo esc_attr( $m_author ); ?>" data-city="<?php echo esc_attr( $m_location ); ?>" data-featured="<?php echo $is_creator_featured ? '1' : '0'; ?>" data-tags="<?php echo esc_attr( implode( ',', $m_tag_names ) ); ?>" style="border-radius:8px; overflow:hidden; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.15);" onclick="window.location.href='<?php echo esc_url( add_query_arg( 'post', $m_pid, home_url( '/?tp_page=community' ) ) ); ?>';">
            <div style="position:relative; aspect-ratio:1/1.1; overflow:hidden; background:#f1f5f9;">
                <img src="<?php echo esc_url( $m_thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%; height:100%; object-fit:cover;">
                <span style="position:absolute; top:6px; right:6px; background:rgba(0,0,0,0.55); color:#fff; font-size:10px; padding:2px 6px; border-radius:10px;"><?php echo esc_html( $m_location ); ?></span>
            </div>
            <div style="padding:10px;">
                <div class="tp-m-feed-title" style="font-size:13px; font-weight:700; line-height:1.4; height:36px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; margin-bottom:8px;">
                    <?php the_title(); ?>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:11px; color:#888;">
                    <div style="display:flex; align-items:center; gap:4px; max-width:65%;">
                        <span style="width:18px; height:18px; border-radius:50%; background:#111827; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:9px;">
                            <?php echo esc_html( mb_substr( $m_author, 0, 1, 'UTF-8' ) ); ?>
                        </span>
                        <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo esc_html( $m_author ); ?></span>
                    </div>
                    <span style="display:flex; align-items:center; gap:2px; color:#ef4444; cursor:pointer;" onclick="event.stopPropagation(); triggerMLike(<?php echo esc_attr( $m_pid ); ?>, this);">
                        ❤️ <span class="m-like-cnt"><?php echo esc_html( $m_likes ); ?></span>
                    </span>
                </div>
            </div>
        </div>
        <?php endwhile; wp_reset_postdata(); else : ?>
            <div style="grid-column:1/-1; text-align:center; padding:40px 10px; font-size:13px; color:#94a3b8;">
                暂无社区内容
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_template_part( 'template-parts/mobile/mobile', 'publish-drawer' ); ?>

<script>
function switchMCommunityTab(tab, el) {
    const tabs = document.querySelectorAll('#m-comm-tabs .m-comm-tab');
    const indicator = document.getElementById('m-comm-indicator');
    tabs.forEach(function(t) {
        t.style.color = 'var(--tp-text)';
        t.style.opacity = '0.65';
        t.classList.remove('active');
    });
    el.style.color = 'var(--tp-primary)';
    el.style.opacity = '1';
    el.classList.add('active');
    if (indicator) {
        el.appendChild(indicator);
    }

    const cards = document.querySelectorAll('.tp-m-feed-grid .tp-m-feed-card');
    if (!cards.length) return;

    if (tab === 'recommend') {
        cards.forEach(function(c) { c.style.display = 'block'; });
        tpMToast('✨ 已切换至【精选推荐】流');
    } else if (tab === 'follow') {
        let followed = [];
        try {
            const parsed = JSON.parse(localStorage.getItem('tp_followed_authors') || '[]');
            followed = Array.isArray(parsed) ? parsed : [];
        } catch(e) { followed = []; }

        let matchCount = 0;
        cards.forEach(function(c) {
            const author = c.dataset.author || '';
            const isFeatured = c.dataset.featured === '1';
            const isMatch = followed.length > 0 ? followed.includes(author) : isFeatured;
            if (isMatch) {
                c.style.display = 'block';
                matchCount++;
            } else {
                c.style.display = 'none';
            }
        });
        if (matchCount === 0) {
            cards.forEach(function(c) { c.style.display = 'block'; });
            tpMToast('🌟 暂无已关注动态，已为您展示特邀创作者精选');
        } else {
            tpMToast(followed.length > 0 ? ('🌟 已展示 ' + matchCount + ' 条关注创作者动态') : '🌟 已为您甄选特邀创作者动态');
        }
    } else if (tab === 'nearby') {
        let matchCount = 0;
        cards.forEach(function(c) {
            const city = c.dataset.city || '';
            const tags = c.dataset.tags || '';
            if (city || tags.includes('同城') || tags.includes('工坊') || tags.includes('探店')) {
                c.style.display = 'block';
                matchCount++;
            } else {
                c.style.display = 'none';
            }
        });
        tpMToast('📍 已切换至【同城工坊生活】动态（共 ' + matchCount + ' 条）');
    }
}

function triggerMLike(pid, el) {
    fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'tp_article_like', post_id: pid })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            const cntSpan = el.querySelector('.m-like-cnt');
            if (cntSpan) cntSpan.innerText = res.data.likes;
            tpMToast('❤️ 感谢点赞支持！');
        } else {
            tpMToast('❤️ 已点赞！');
        }
    })
    .catch(() => {
        tpMToast('❤️ 已点赞！');
    });
}
</script>
