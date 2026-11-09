<style id="tp-m-checkout-styles">
#tp-m-checkout-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.m-checkout-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端确认订单与结算视图 (Dark Luxury Mobile Checkout View)
 * 动态同步 session 购物车真实数据并完成真实落单
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$cart        = tp_cart_get();
$currency    = tp_opt( 'tp_currency', '$' );
$subtotal    = tp_cart_total();
$shipping    = function_exists( 'tp_get_shipping_fee' ) ? tp_get_shipping_fee( $subtotal ) : ( ( $subtotal >= 99.00 ) ? 0.00 : 12.00 );

// 真实动态获取可用优惠券与门槛校验
$active_coupons  = get_option( 'tp_marketing_coupons_list', array() );
$selected_cpn_id = '';
$coupon_disc     = 0.00;
$coupon_name     = '';

if ( ! empty( $active_coupons ) && is_array( $active_coupons ) ) {
    foreach ( $active_coupons as $acpn ) {
        if ( ( $acpn['status'] ?? 'active' ) !== 'active' ) continue;
        $min_sp = floatval( $acpn['min_spend'] ?? 0 );
        if ( $subtotal < $min_sp ) continue;

        $cpn_type    = $acpn['type'] ?? '满减券';
        $cpn_raw_val = floatval( $acpn['value'] ?? 0 );
        if ( '折扣券' === $cpn_type || 'discount' === $cpn_type ) {
            $rate = $cpn_raw_val <= 1.0 ? $cpn_raw_val : ( $cpn_raw_val / 10.0 );
            $coupon_disc = max( 0, $subtotal * ( 1.0 - $rate ) );
        } else {
            $coupon_disc = min( $subtotal, $cpn_raw_val );
        }
        $selected_cpn_id = $acpn['id'];
        $coupon_name     = $acpn['name'];
        break;
    }
}
$final_total = max( 0.00, $subtotal + $shipping - $coupon_disc );

// 真实动态获取收件人与配送地址
$curr_user = wp_get_current_user();
$init_name  = '';
$init_phone = '';
$init_email = '';
$init_addr  = '';
if ( is_user_logged_in() && $curr_user->ID ) {
    $init_name  = get_user_meta( $curr_user->ID, 'billing_first_name', true ) ?: ( $curr_user->display_name ?: $curr_user->user_login );
    $init_phone = get_user_meta( $curr_user->ID, 'billing_phone', true ) ?: get_user_meta( $curr_user->ID, '_tp_phone', true );
    $init_email = $curr_user->user_email;
    $init_addr  = get_user_meta( $curr_user->ID, 'billing_address_1', true ) ?: get_user_meta( $curr_user->ID, '_tp_address', true );
}
if ( empty( $init_name ) )  $init_name  = is_user_logged_in() ? $curr_user->display_name : '尊贵顾客';
if ( empty( $init_phone ) ) $init_phone = '13800000000';
if ( empty( $init_email ) ) $init_email = is_user_logged_in() ? $curr_user->user_email : 'customer@the-citizenry.com';
if ( empty( $init_addr ) )  $init_addr  = '上海市浦东新区张江高科园区张东路 1387 号 5 号楼 302 室';
?>
<div class="tp-m-container" id="tp-m-checkout-view" style="padding-bottom: calc(75px + env(safe-area-inset-bottom)); min-height: 100vh;">
    <!-- 顶部导航 -->
    <div style="position:sticky; top:0; z-index:100; background:var(--tp-bg-soft); border-bottom:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; padding:12px 16px;">
        <button type="button" onclick="window.history.back();" style="border:none; background:transparent; font-size:18px; color:var(--tp-text); cursor:pointer;">&larr;</button>
        <span style="font-size:15px; font-weight:700; color:var(--tp-text);">确认订单</span>
        <span style="width:20px;"></span>
    </div>

    <?php if ( empty( $cart ) ) : ?>
        <div style="padding:80px 20px; text-align:center; color:var(--tp-muted);">
            <div style="font-size:52px; margin-bottom:14px;">🛒</div>
            <div style="font-size:16px; font-weight:700; color:var(--tp-text); margin-bottom:6px;">购物车暂无结算商品</div>
            <div style="font-size:12px; opacity:0.8; margin-bottom:24px;">请先挑选中意的商品加入购物车再进行结算</div>
            <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" style="display:inline-block; background:var(--tp-primary); color:var(--tp-primary-text); padding:9px 26px; border-radius:20px; font-size:13px; font-weight:700; text-decoration:none; box-shadow:0 3px 10px rgba(var(--tp-primary-rgb),0.35);">
                前往挑选商品
            </a>
        </div>
    <?php else : ?>
        <!-- 1. 收货地址卡片 -->
        <div style="margin:10px 12px; background:var(--tp-bg-soft); border-radius:8px; padding:14px; border:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; cursor:pointer;" onclick="openMAddressDrawer();" title="修改收件人与配送地址">
            <div style="display:flex; gap:10px; align-items:center;">
                <div style="width:36px; height:36px; border-radius:50%; background:var(--tp-bg); color:var(--tp-primary); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; border:1px solid rgba(128,128,128,0.2);">📍</div>
                <div>
                    <div style="font-size:14px; font-weight:700; color:var(--tp-text);" id="m-card-name-phone">
                        <?php echo esc_html( $init_name ); ?> <span style="font-weight:normal; font-size:12px; color:#888; margin-left:6px;"><?php echo esc_html( function_exists( 'tp_mask_phone' ) ? tp_mask_phone( $init_phone ) : $init_phone ); ?></span>
                        <span style="background:rgba(var(--tp-primary-rgb),0.15); color:var(--tp-primary); font-size:9px; padding:1px 5px; border-radius:2px; font-weight:700; margin-left:6px; border:1px solid var(--tp-primary);">配送中</span>
                    </div>
                    <div style="font-size:12px; color:#aaa; margin-top:3px; line-height:1.4;" id="m-card-address"><?php echo esc_html( $init_addr ); ?></div>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:4px; color:var(--tp-primary); font-size:12px; font-weight:600;">
                <span>修改</span>
                <span style="font-size:14px;">&rsaquo;</span>
            </div>
        </div>

        <!-- 2. 商品明细卡片 -->
        <div style="margin:0 12px 12px; background:var(--tp-bg-soft); border-radius:8px; padding:14px; border:1px solid rgba(128,128,128,0.2);">
            <div style="font-size:13px; font-weight:700; color:var(--tp-text); margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                <span>🏪</span>
                <span><?php echo esc_html( tp_opt( 'tp_desktop_logo_text', 'THE CITIZENRY' ) ); ?> 官方旗舰店</span>
            </div>

            <div style="display:flex; flex-direction:column; gap:12px;">
                <?php foreach ( $cart as $id => $item ) :
                    $price = (float) get_post_meta( $id, '_tp_price', true );
                    if ( ! $price ) $price = 199.00;
                    $thumb = get_the_post_thumbnail_url( $id, 'thumbnail' ) ?: get_the_post_thumbnail_url( $id, 'medium' );
                    if ( ! $thumb ) $thumb = tp_opt( 'tp_logo' );
                ?>
                    <div style="display:flex; gap:10px; padding-bottom:12px; border-bottom:1px solid rgba(128,128,128,0.15);">
                        <img src="<?php echo esc_url( $thumb ); ?>" style="width:70px; height:70px; border-radius:6px; object-fit:cover; border:1px solid rgba(128,128,128,0.2);">
                        <div style="flex:1; display:flex; flex-direction:column; justify-content:space-between; min-width:0;">
                            <div style="font-size:13px; font-weight:600; color:var(--tp-text); line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                <?php echo esc_html( get_the_title( $id ) ); ?>
                            </div>
                            <div style="font-size:11px; color:#888;">工坊甄选 · 现货直发</div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="color:var(--tp-primary); font-size:15px; font-weight:700;"><?php echo esc_html( $currency . number_format( $price, 2 ) ); ?></span>
                                <span style="font-size:12px; color:#888;">&times; <?php echo esc_html( $item['qty'] ); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- 配送方式 -->
            <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; padding-top:10px;">
                <span style="color:#888;">配送服务</span>
                <span style="font-weight:600; color:var(--tp-text);">
                    顺丰特快 <?php echo ($shipping == 0) ? '<strong style="color:#10b981;">(免运费包邮)</strong>' : '<strong style="color:var(--tp-primary);">' . esc_html( $currency . '12.00' ) . '</strong>'; ?>
                </span>
            </div>
        </div>

        <!-- 3. 优惠券与买家留言 -->
        <div style="margin:0 12px 12px; background:var(--tp-bg-soft); border-radius:8px; padding:14px; border:1px solid rgba(128,128,128,0.2); display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;" title="优惠券抵扣">
                <span style="color:#ccc; font-weight:600;">优惠券抵扣</span>
                <div style="display:flex; align-items:center; gap:4px;">
                    <?php if ( $coupon_disc > 0 ) : ?>
                        <span style="background:rgba(var(--tp-primary-rgb),0.15); color:var(--tp-primary); font-size:11px; font-weight:700; padding:1px 6px; border-radius:2px; border:1px solid var(--tp-primary);">-<?php echo esc_html( $currency . number_format( $coupon_disc, 2 ) ); ?> (<?php echo esc_html( $coupon_name ); ?>)</span>
                    <?php else : ?>
                        <span style="color:#888; font-size:12px;">无可用优惠券</span>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; border-top:1px solid rgba(128,128,128,0.2); padding-top:10px;">
                <span style="color:#ccc;">买家留言</span>
                <input type="text" id="m-checkout-note-input" placeholder="选填，如定制包装或配送要求" oninput="syncMNote(this.value);" style="border:none; background:transparent; text-align:right; outline:none; font-size:12px; color:var(--tp-text); width:65%;">
            </div>
        </div>

        <!-- 4. 费用明细汇总 -->
        <div style="margin:0 12px 14px; background:var(--tp-bg-soft); border-radius:8px; padding:14px; border:1px solid rgba(128,128,128,0.2); font-size:12px; color:#888; line-height:1.8;">
            <div style="display:flex; justify-content:space-between;"><span>商品金额</span><span style="color:var(--tp-text); font-weight:600;"><?php echo esc_html( $currency . number_format( $subtotal, 2 ) ); ?></span></div>
            <div style="display:flex; justify-content:space-between;"><span>顺丰运费</span><span style="<?php echo ($shipping == 0 ? 'color:#10b981;' : 'color:var(--tp-text);'); ?> font-weight:600;"><?php echo ($shipping == 0) ? esc_html( $currency ) . '0.00 (包邮)' : esc_html( $currency ) . '12.00'; ?></span></div>
            <div style="display:flex; justify-content:space-between;"><span>优惠券立减</span><span style="color:var(--tp-primary); font-weight:600;">-<?php echo esc_html( $currency . number_format( $coupon_disc, 2 ) ); ?></span></div>
            <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:700; color:var(--tp-text); border-top:1px solid rgba(128,128,128,0.2); padding-top:8px; margin-top:4px;">
                <span>实付款</span>
                <span style="color:var(--tp-primary); font-size:17px;"><?php echo esc_html( $currency . number_format( $final_total, 2 ) ); ?></span>
            </div>
        </div>

        <!-- 底部固定提交订单栏 -->
        <div style="position:fixed; bottom:0; left:0; right:0; height:calc(54px + env(safe-area-inset-bottom)); padding-bottom:env(safe-area-inset-bottom); background:var(--tp-bg-soft); border-top:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; padding-left:16px; padding-right:16px; z-index:900;">
            <div style="font-size:12px; color:#888;">
                合计实付: <strong style="color:var(--tp-primary); font-size:18px;"><?php echo esc_html( $currency . number_format( $final_total, 2 ) ); ?></strong>
            </div>
            <button type="button" onclick="openMCashier();" style="background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:4px; padding:10px 24px; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(var(--tp-primary-rgb),0.35);">
                提交订单
            </button>
        </div>

        <!-- 移动端收银台弹窗 (Dark Luxury Cashier Modal) -->
        <div id="tp-m-cashier-overlay" class="tp-m-drawer-overlay" onclick="closeMCashier();">
            <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:85vh;">
                <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:14px; border-bottom:1px solid rgba(128,128,128,0.2);">
                    <div style="font-weight:700; font-size:15px; color:var(--tp-text);">收银台 (支付剩余时间 14:59)</div>
                    <button type="button" onclick="closeMCashier();" style="border:none; background:transparent; font-size:22px; color:#888; cursor:pointer;">&times;</button>
                </div>
                <div style="padding:14px 0;">
                    <div style="text-align:center; padding:10px 0 20px;">
                        <div style="font-size:12px; color:#888;">待支付总额</div>
                        <div style="font-size:32px; font-weight:800; color:var(--tp-primary); margin-top:4px;"><?php echo esc_html( $currency . number_format( $final_total, 2 ) ); ?></div>
                        <div style="font-size:10px; color:#666; margin-top:2px;">全球顺丰特快保价直达</div>
                    </div>

                    <!-- 动态支付方式选项 -->
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <?php
                        $pay_wechat_enable = tp_opt( 'tp_pay_wechat_enable', '1' );
                        $pay_alipay_enable = tp_opt( 'tp_pay_alipay_enable', '1' );
                        $pay_stripe_enable = tp_opt( 'tp_pay_stripe_enable', '1' );
                        $pay_paypal_enable = tp_opt( 'tp_pay_paypal_enable', '0' );
                        $pay_cod_enable    = tp_opt( 'tp_pay_cod_enable', '0' );
                        $pay_default       = tp_opt( 'tp_pay_default', 'stripe' );

                        $m_methods = array();
                        if ( $pay_stripe_enable ) {
                            $m_methods['stripe'] = array( 'icon' => '💳', 'title' => '国际信用卡 / Apple Pay', 'desc' => 'Stripe 快速安全支付' );
                        }
                        if ( $pay_wechat_enable ) {
                            $m_methods['wechat'] = array( 'icon' => '🟢', 'title' => '微信支付 (WeChat Pay)', 'desc' => '官方认证极速安全支付' );
                        }
                        if ( $pay_alipay_enable ) {
                            $m_methods['alipay'] = array( 'icon' => '🔷', 'title' => '支付宝 (Alipay)', 'desc' => '支持花呗与信用卡' );
                        }
                        if ( $pay_paypal_enable ) {
                            $m_methods['paypal'] = array( 'icon' => '🅿️', 'title' => 'PayPal', 'desc' => '全球快捷支付' );
                        }
                        if ( $pay_cod_enable ) {
                            $m_methods['cod'] = array( 'icon' => '📦', 'title' => tp_opt( 'tp_pay_cod_title', '货到付款 / 线下转账' ), 'desc' => '电汇或货到付款' );
                        }
                        if ( empty( $m_methods ) ) {
                            $m_methods['wechat'] = array( 'icon' => '🟢', 'title' => '微信支付', 'desc' => '官方认证安全支付' );
                            $m_methods['alipay'] = array( 'icon' => '🔷', 'title' => '支付宝', 'desc' => '支持花呗与信用卡' );
                        }

                        $is_first = true;
                        $first_method_key = 'stripe';
                        foreach ( $m_methods as $m_key => $m_data ) :
                            $m_checked = ( $m_key === $pay_default ) || ( ! isset( $m_methods[ $pay_default ] ) && $is_first );
                            if ( $is_first ) $first_method_key = $m_key;
                            $is_first = false;
                        ?>
                        <label style="background:var(--tp-bg-soft); border:<?php echo $m_checked ? '1.5px solid var(--tp-primary)' : '1px solid rgba(128,128,128,0.2)'; ?>; border-radius:6px; padding:12px; display:flex; justify-content:space-between; align-items:center; cursor:pointer;" class="tp-m-pay-label" data-method="<?php echo esc_attr( $m_key ); ?>">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <span style="font-size:22px;"><?php echo esc_html( $m_data['icon'] ); ?></span>
                                <div>
                                    <div style="font-weight:700; font-size:13px; color:var(--tp-text);"><?php echo esc_html( $m_data['title'] ); ?></div>
                                    <div style="font-size:10px; color:#888;"><?php echo esc_html( $m_data['desc'] ); ?></div>
                                </div>
                            </div>
                            <input type="radio" name="m_pay_radio" value="<?php echo esc_attr( $m_key ); ?>" <?php checked( $m_checked ); ?> onchange="setMPayMethod('<?php echo esc_attr( $m_key ); ?>');" style="accent-color:var(--tp-primary);">
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="padding-top:10px;">
                    <button type="button" onclick="confirmMCheckoutSubmit();" style="width:100%; height:46px; border-radius:4px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:15px; font-weight:700; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(var(--tp-primary-rgb),0.35);">
                        立即支付 <?php echo esc_html( $currency . number_format( $final_total, 2 ) ); ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- 移动端修改收货地址半屏抽屉 -->
        <div id="tp-m-address-overlay" class="tp-m-drawer-overlay" onclick="closeMAddressDrawer();">
            <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:85vh; padding:18px;">
                <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:12px; border-bottom:1px solid rgba(128,128,128,0.2); margin-bottom:16px;">
                    <div style="font-weight:700; font-size:15px; color:var(--tp-text);">填写与修改收件人信息</div>
                    <button type="button" onclick="closeMAddressDrawer();" style="border:none; background:transparent; font-size:22px; color:#888; cursor:pointer;">&times;</button>
                </div>
                <div style="display:flex; flex-direction:column; gap:12px;">
                    <div>
                        <label style="font-size:12px; color:#aaa; display:block; margin-bottom:4px;">收件人姓名 *</label>
                        <input type="text" id="m-edit-name" value="<?php echo esc_attr( $init_name ); ?>" style="width:100%; box-sizing:border-box; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:10px 12px; color:var(--tp-text); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label style="font-size:12px; color:#aaa; display:block; margin-bottom:4px;">联系电话 *</label>
                        <input type="tel" id="m-edit-phone" value="<?php echo esc_attr( $init_phone ); ?>" style="width:100%; box-sizing:border-box; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:10px 12px; color:var(--tp-text); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label style="font-size:12px; color:#aaa; display:block; margin-bottom:4px;">电子邮箱 (接收订单与发货通知) *</label>
                        <input type="email" id="m-edit-email" value="<?php echo esc_attr( $init_email ); ?>" style="width:100%; box-sizing:border-box; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:10px 12px; color:var(--tp-text); font-size:13px; outline:none;">
                    </div>
                    <div>
                        <label style="font-size:12px; color:#aaa; display:block; margin-bottom:4px;">详细收件地址 (省市区街道门牌) *</label>
                        <textarea id="m-edit-addr" rows="3" style="width:100%; box-sizing:border-box; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:10px 12px; color:var(--tp-text); font-size:13px; outline:none; resize:none;"><?php echo esc_textarea( $init_addr ); ?></textarea>
                    </div>
                    <button type="button" onclick="saveMAddress();" style="width:100%; height:44px; margin-top:8px; border-radius:6px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:14px; font-weight:700; border:none; cursor:pointer; box-shadow:0 3px 10px rgba(var(--tp-primary-rgb),0.35);">
                        保存并使用此地址
                    </button>
                </div>
            </div>
        </div>

        <!-- 真实结账提交表单 -->
        <form id="m-checkout-real-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:none;">
            <input type="hidden" name="action" value="tp_checkout">
            <?php wp_nonce_field( 'tp_checkout', 'tp_checkout_nonce' ); ?>
            <input type="hidden" name="tp_order_token" value="<?php echo esc_attr( uniqid( 'mtok_', true ) ); ?>">
            <input class="tp-hp" type="text" name="tp_website" value="" tabindex="-1" autocomplete="off">
            <input type="hidden" name="tp_name" id="m-form-name" value="<?php echo esc_attr( $init_name ); ?>">
            <input type="hidden" name="tp_phone" id="m-form-phone" value="<?php echo esc_attr( $init_phone ); ?>">
            <input type="hidden" name="tp_email" id="m-form-email" value="<?php echo esc_attr( $init_email ); ?>">
            <input type="hidden" name="tp_address" id="m-form-address" value="<?php echo esc_attr( $init_addr ); ?>">
            <input type="hidden" name="tp_coupon_id" id="m-form-coupon" value="<?php echo esc_attr( $selected_cpn_id ?: 'none' ); ?>">
            <input type="hidden" name="tp_note" id="m-form-note" value="">
            <input type="hidden" name="pay_method" id="m-form-pay-method" value="<?php echo esc_attr( isset( $m_methods[ $pay_default ] ) ? $pay_default : $first_method_key ); ?>">
        </form>
    <?php endif; ?>
</div>

<script>
function syncMNote(val) {
    var inp = document.getElementById('m-form-note');
    if (inp) inp.value = val;
}
function setMPayMethod(method) {
    var inp = document.getElementById('m-form-pay-method');
    if (inp) inp.value = method;
    document.querySelectorAll('.tp-m-pay-label').forEach(function(l) {
        if (l.getAttribute('data-method') === method) {
            l.style.border = '1.5px solid var(--tp-primary)';
        } else {
            l.style.border = '1px solid rgba(128,128,128,0.2)';
        }
    });
}

function openMCashier() {
    var overlay = document.getElementById('tp-m-cashier-overlay');
    if (overlay) overlay.classList.add('active');
}
function closeMCashier() {
    var overlay = document.getElementById('tp-m-cashier-overlay');
    if (overlay) overlay.classList.remove('active');
}

function openMAddressDrawer() {
    var overlay = document.getElementById('tp-m-address-overlay');
    if (overlay) overlay.classList.add('active');
}
function closeMAddressDrawer() {
    var overlay = document.getElementById('tp-m-address-overlay');
    if (overlay) overlay.classList.remove('active');
}
function saveMAddress() {
    var name = document.getElementById('m-edit-name').value.trim();
    var phone = document.getElementById('m-edit-phone').value.trim();
    var email = document.getElementById('m-edit-email').value.trim();
    var addr = document.getElementById('m-edit-addr').value.trim();

    if (!name || !phone || !addr) {
        tpMToast('⚠️ 请完整填写收件人姓名、联系电话与收货地址');
        return;
    }

    var cardNp = document.getElementById('m-card-name-phone');
    if (cardNp) {
        cardNp.innerHTML = escHtml(name) + ' <span style="font-weight:normal; font-size:12px; color:#888; margin-left:6px;">' + escHtml(phone) + '</span><span style="background:rgba(var(--tp-primary-rgb),0.15); color:var(--tp-primary); font-size:9px; padding:1px 5px; border-radius:2px; font-weight:700; margin-left:6px; border:1px solid var(--tp-primary);">配送中</span>';
    }
    var cardAddr = document.getElementById('m-card-address');
    if (cardAddr) cardAddr.innerText = addr;

    document.getElementById('m-form-name').value = name;
    document.getElementById('m-form-phone').value = phone;
    document.getElementById('m-form-email').value = email || 'customer@the-citizenry.com';
    document.getElementById('m-form-address').value = addr;

    closeMAddressDrawer();
    tpMToast('✓ 收货地址已更新');
}
function escHtml(str) {
    var p = document.createElement('p');
    p.textContent = str;
    return p.innerHTML;
}

var isMCheckoutSubmitting = false;
function confirmMCheckoutSubmit() {
    if (isMCheckoutSubmitting) return;
    var name = document.getElementById('m-form-name').value.trim();
    var phone = document.getElementById('m-form-phone').value.trim();
    var addr = document.getElementById('m-form-address').value.trim();

    if (!name || !phone || !addr) {
        tpMToast('⚠️ 请先完善收件人与收货地址');
        openMAddressDrawer();
        return;
    }

    isMCheckoutSubmitting = true;
    closeMCashier();
    tpMToast('⚡ 正在安全创建订单，请稍候...');
    setTimeout(function() {
        var form = document.getElementById('m-checkout-real-form');
        if (form) form.submit();
    }, 400);
}
</script>
