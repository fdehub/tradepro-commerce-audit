<?php
/**
 * TradePro 桌面端 (PC Web) 专属页脚组件
 * 包含：4 列桌面页脚 + 评论标章 + 顺丰/支付徽章 + 返回顶部
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<footer class="tp-footer" style="background-color: var(--tp-bg-soft); color: var(--tp-text); border-top: 1px solid #e2e8f0; padding: 40px 0 20px;">
    <style>
        .tp-footer .tp-footer-menu li a { color: #475569 !important; text-decoration: none; transition: color 0.2s; }
        .tp-footer .tp-footer-menu li a:hover { color: #0f172a !important; }
    </style>
    <div class="container" style="max-width: 1400px; margin: 0 auto; padding: 0 15px; position: relative;">
        <!-- Top Footer Grid (4 Columns) -->
        <div class="tp-footer-top" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin-bottom: 40px;">
            <div class="footer-col">
                <h4 style="color: var(--tp-primary); font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase;"><?php echo esc_html( tp_opt('tp_footer_col1_title', '我的账户') ); ?></h4>
                <?php if ( has_nav_menu( 'footer_1' ) ) : ?>
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer_1',
                        'container'      => false,
                        'menu_class'     => 'tp-footer-menu',
                    ) ); ?>
                <?php else : ?>
                    <ul class="tp-footer-menu">
                        <li><a href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>">会员中心 / 登录</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/?page_id=7&tab=orders' ) ); ?>">我的订单</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/?page_id=7&tab=favorites' ) ); ?>">我的心愿单</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/?page_id=9' ) ); ?>">我的购物车</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer-col">
                <h4 style="color: var(--tp-primary); font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase;"><?php echo esc_html( tp_opt('tp_footer_col2_title', '客户服务') ); ?></h4>
                <?php if ( has_nav_menu( 'footer_2' ) ) : ?>
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer_2',
                        'container'      => false,
                        'menu_class'     => 'tp-footer-menu',
                    ) ); ?>
                <?php else : ?>
                    <ul class="tp-footer-menu">
                        <li><a href="javascript:void(0);" onclick="toggleLiveChat();">在线客服咨询</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>">退换货政策</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>">配送与物流查询</a></li>
                        <li><a href="javascript:void(0);" onclick="toggleLiveChat();">联系我们</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer-col">
                <h4 style="color: var(--tp-primary); font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase;"><?php echo esc_html( tp_opt('tp_footer_col3_title', '关于我们') ); ?></h4>
                <?php if ( has_nav_menu( 'footer_3' ) ) : ?>
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer_3',
                        'container'      => false,
                        'menu_class'     => 'tp-footer-menu',
                    ) ); ?>
                <?php else : ?>
                    <ul class="tp-footer-menu">
                        <li><a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>">品牌故事</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>">✨ 种草社区</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>">隐私政策</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>">服务条款</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer-col">
                <h4 style="color: var(--tp-primary); font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase;">订阅电子报</h4>
                <p style="font-size: 12px; color: var(--tp-text); opacity: 0.7; margin-bottom: 10px;">订阅最新特惠资讯与专属优惠券：</p>
                <form style="display: flex; margin-bottom: 15px;" onsubmit="event.preventDefault(); tpToast('🎉 感谢订阅！专属新人特惠券【NEWVIP50】已激活，结算时立减 $50！', 'success'); this.reset();">
                    <input type="email" placeholder="输入您的邮箱地址" style="flex: 1; padding: 8px 12px; font-size: 12px; border: 1px solid rgba(128,128,128,0.4); background: transparent; color: var(--tp-text); outline: none; border-radius: 3px 0 0 3px;">
                    <button type="submit" style="background: var(--tp-primary); color: var(--tp-primary-text); border: none; padding: 0 15px; font-size: 12px; cursor: pointer; border-radius: 0 3px 3px 0;">订阅</button>
                </form>
            </div>
        </div>

        <!-- Bottom Footer (Copyright & Reviews) -->
        <div class="tp-footer-bottom" style="border-top: 1px solid rgba(128,128,128,0.2); padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
            <div class="bottom-left" style="flex: 1;">
                <div class="payment-methods" style="color: #888; font-size: 12px; margin-bottom: 5px;">
                    支持支付：微信支付 · 支付宝 · 顺丰货到付款 · 银联信用卡
                </div>
                <div class="copyright" style="color: #777; font-size: 11px; margin-top: 5px;">
                    &copy; <?php echo date('Y'); ?> <?php echo esc_html( tp_opt( 'tp_desktop_logo_text', 'SPICYLINGERIE' ) ); ?> 版权所有
                </div>
            </div>

            <div class="bottom-right" style="flex: 1; display: flex; justify-content: flex-end;">
                <?php
                $total_reviews_cnt = wp_count_comments()->approved;
                ?>
                <div class="reviews-badge" style="display: inline-flex; align-items: center; background-color: rgba(128,128,128,0.1); padding: 5px 10px; border-radius: 3px; border: 1px solid rgba(128,128,128,0.3); gap: 10px;">
                    <span class="rating" style="font-size: 16px; font-weight: bold; color: var(--tp-text);"><?php echo $total_reviews_cnt > 0 ? '5.0' : '5.0'; ?></span>
                    <div class="stars-reviews" style="display: flex; flex-direction: column;">
                        <div class="stars" style="color: #f39c12; font-size: 10px; letter-spacing: 1px;">
                            ★★★★★
                        </div>
                        <span class="reviews-count" style="font-size: 10px; color: #999;"><?php echo $total_reviews_cnt > 0 ? number_format($total_reviews_cnt) . ' 条买家评价' : '官方正品认证'; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
